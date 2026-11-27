<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../approvalmatrixfunction.php');

$sessionid = (int)$_SESSION['ERP_SESS_ID'];

$menulink_url = 'master/work_master/work_master_aprvl_list.php';
$menuid = (int)getMenuById($con, $menulink_url);

error_log("Work Master Approval Menu ID: " . $menuid);
$val_tab_list = $_GET['tab_list'] ?? '';


$active_pending  = ($val_tab_list === 'pending_tab') ? 'active' : '';
$active_recheck  = ($val_tab_list === 'recheck_tab') ? 'active' : '';
$active_reject   = ($val_tab_list === 'reject_tab') ? 'active' : '';

if (!function_exists('wmEsc')) {
    function wmEsc($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

/*
 * Organisation dropdown:
 * Load every named organisation from prj_organisation.
 * No user, project, approval-status, or mapping restriction is applied here.
 */
$orgOptions = [];

$orgSql = "
    SELECT id, organisation
    FROM prj_organisation
    WHERE organisation IS NOT NULL
      AND TRIM(organisation) <> ''
    ORDER BY organisation ASC
";

$orgResult = mysqli_query($con, $orgSql);

if ($orgResult) {
    while ($org = mysqli_fetch_assoc($orgResult)) {
        $orgOptions[] = $org;
    }
} else {
    error_log('Work Master organisation dropdown query failed: ' . mysqli_error($con));
}

/* Work Master Unique ID dropdown */
$uniqueOptions = [];

$uniqueSql = "
    SELECT DISTINCT unique_id
    FROM prj_work_master
    WHERE unique_id IS NOT NULL
      AND unique_id <> ''
    ORDER BY unique_id DESC
";

$uniqueResult = mysqli_query($con, $uniqueSql);

if ($uniqueResult) {
    while ($item = mysqli_fetch_assoc($uniqueResult)) {
        $uniqueOptions[] = $item['unique_id'];
    }
}


/*
 * Count Hold, Recheck and Reject records using the SAME dynamic approver
 * logic used by work_master_aprvl_list_ajax.php.
 */

if (!function_exists('wmResolveSpGroupId')) {
    function wmResolveSpGroupId($con, $menuId, $stageNo, $historyGroupId)
    {
        $historyGroupId = (int)$historyGroupId;
        if ($historyGroupId > 0) {
            return $historyGroupId;
        }

        $menuId = (int)$menuId;
        $stageNo = (int)$stageNo;
        if ($menuId <= 0) {
            return 0;
        }

        $matrixStmt = mysqli_prepare(
            $con,
            "SELECT id FROM module_approval_matrix WHERE menu_id = ? LIMIT 1"
        );
        mysqli_stmt_bind_param($matrixStmt, 'i', $menuId);
        mysqli_stmt_execute($matrixStmt);
        $matrixResult = mysqli_stmt_get_result($matrixStmt);
        $matrix = mysqli_fetch_assoc($matrixResult);
        mysqli_stmt_close($matrixStmt);

        if (!$matrix) {
            return 0;
        }

        $parentId = (int)$matrix['id'];

        $detailStmt = mysqli_prepare($con, "
            SELECT id, emp_type, is_parallel
            FROM module_approval_matrix_details
            WHERE parent_id = ? AND stage_no > ?
            ORDER BY stage_no ASC
            LIMIT 1
        ");
        mysqli_stmt_bind_param($detailStmt, 'ii', $parentId, $stageNo);
        mysqli_stmt_execute($detailStmt);
        $detailResult = mysqli_stmt_get_result($detailStmt);
        $detail = mysqli_fetch_assoc($detailResult);
        mysqli_stmt_close($detailStmt);

        if (!$detail) {
            $initialStmt = mysqli_prepare($con, "
                SELECT id, emp_type, is_parallel
                FROM module_approval_matrix_details
                WHERE parent_id = ? AND stage_no = 0
                ORDER BY id ASC
                LIMIT 1
            ");
            mysqli_stmt_bind_param($initialStmt, 'i', $parentId);
            mysqli_stmt_execute($initialStmt);
            $initialResult = mysqli_stmt_get_result($initialStmt);
            $detail = mysqli_fetch_assoc($initialResult);
            mysqli_stmt_close($initialStmt);
        }

        if (
            !$detail ||
            strtoupper((string)$detail['emp_type']) !== 'SP' ||
            (int)$detail['is_parallel'] !== 3
        ) {
            return 0;
        }

        $detailId = (int)$detail['id'];
        $groupStmt = mysqli_prepare($con, "
            SELECT MIN(group_id) AS first_group_id
            FROM module_approval_matrix_sp_details
            WHERE parent_id = ?
        ");
        mysqli_stmt_bind_param($groupStmt, 'i', $detailId);
        mysqli_stmt_execute($groupStmt);
        $groupResult = mysqli_stmt_get_result($groupStmt);
        $groupRow = mysqli_fetch_assoc($groupResult);
        mysqli_stmt_close($groupStmt);

        return (int)($groupRow['first_group_id'] ?? 0);
    }
}

$pendingCount = 0;
$recheckCount = 0;
$rejectCount = 0;

$countSql = "
    SELECT id, project_id, org_id, stage, status, created_by
    FROM prj_work_master
    WHERE status IN ('0', '2', '3', '6')
";

$countResult = mysqli_query($con, $countSql);

if ($countResult) {
    while ($countRow = mysqli_fetch_assoc($countResult)) {
        $recordId = (int)$countRow['id'];
        $recordProjectId = (int)$countRow['project_id'];
        $recordOrgId = (int)$countRow['org_id'];
        $recordStage = (int)$countRow['stage'];
        $recordStatus = (string)$countRow['status'];
        $recordCreatedBy = (int)$countRow['created_by'];

        $recordDepartmentId = (int)getdeptid($con, $recordCreatedBy);

        // Get the latest approval-history group for this record.
        $groupId = 0;
        $groupStmt = mysqli_prepare($con, "
            SELECT group_id
            FROM project_work_master_history
            WHERE work_master_id = ?
            ORDER BY id DESC
            LIMIT 1
        ");
        mysqli_stmt_bind_param($groupStmt, 'i', $recordId);
        mysqli_stmt_execute($groupStmt);
        $groupResult = mysqli_stmt_get_result($groupStmt);
        $groupRow = mysqli_fetch_assoc($groupResult);

        if ($groupRow && $groupRow['group_id'] !== null) {
            $groupId = (int)$groupRow['group_id'];
        }
        mysqli_stmt_close($groupStmt);

        // Match the SP group resolution used in the AJAX listing.
        $groupId = wmResolveSpGroupId(
            $con,
            $menuid,
            $recordStage,
            $groupId
        );

        // Use the same dynamic approver function and arguments as AJAX.
        $approverDetails = getapprover(
            $con,
            $menuid,
            $recordStage,
            $recordStatus,
            $recordProjectId,
            0,
            $recordDepartmentId,
            0,
            $recordCreatedBy,
            'project_work_master_history',
            'work_master_id',
            $recordId,
            'status',
            'stage',
            'action_by',
            $recordOrgId,
            'group_id',
            $groupId
        );

        $approverValues = is_array($approverDetails)
            ? $approverDetails
            : explode(',', (string)$approverDetails);

        $approverIds = array_map('intval', $approverValues);

        if (in_array($sessionid, $approverIds, true)) {
            if ($recordStatus === '0' || $recordStatus === '2') {
                $pendingCount++;
            } elseif ($recordStatus === '3') {
                $recheckCount++;
            } elseif ($recordStatus === '6') {
                $rejectCount++;
            }
        }
    }
} else {
    error_log('Work Master tab count query failed: ' . mysqli_error($con));
}

?>

<title>Work Master Approval List</title>

<style type="text/css">
    .toggles {
        display: flex;
        flex-direction: column;
        position: absolute;
        background: #efefef;
        min-width: 200px;
        padding: 10px 20px;
        border-radius: 10px;
        right: 0;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
    }

    .table_column_filter {
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
        position: absolute;
        z-index: 9999;
        display: none;
    }

    .table_column_filter.open {
        display: block;
    }

    #listing_tableID th.actv,
    #listing_tableID td.actv {
        display: table-cell;
    }

    .table_column_filter .toggles input {
        margin: 0;
        margin-right: 10px;
    }

    .table_column_filter .toggles span {
        font-size: 12px;
    }

    .dropdown-filter-dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-filter-icon:hover {
        cursor: pointer;
    }

    .checkbox-container {
        max-height: 400px;
        overflow-y: scroll;
    }

    .dropdown-filter-content {
        display: none;
        position: absolute;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 1;
        padding: 5px;
        top: 26px;
    }

    .dropdown-filter-content div {
        margin: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-sort {
        padding-top: 5px;
        padding-bottom: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-sort:hover {
        background-color: #e1e5e7;
        cursor: pointer;
    }

    .dropdown-filter-content div.dropdown-filter-sort span {
        margin: 5px;
        color: #000;
    }

    .pagination > li {
        float: left;
        list-style-type: none;
        cursor: pointer;
    }

    @media (min-width: 320px) and (max-width: 480px) {
        #listing_tableID thead {
            position: sticky;
            top: 0;
            z-index: 999;
            background: #f9f9f9;
        }

        .top-sec {
            margin-top: 30%;
        }
    }

    .side {
        display: flex;
        justify-content: flex-end;
    }

    th#act {
        width: 7%;
    }

    /* Status colours matching the Virtual Material All List */
    .wm-status-badge {
        display: inline-block;
        min-width: 100px;
        padding: 4px 10px;
        border-radius: 4px;
        text-align: center;
        font-weight: 600;
        border: 1px solid transparent;
        white-space: nowrap;
    }
    .wm-status-pending { background:#fff0d6; color:#d98200; border-color:#f0a000; }
    .wm-status-approved { background:#dff5d8; color:#159400; border-color:#38b000; }
    .wm-status-recheck { background:#fff0d6; color:#d98200; border-color:#f0a000; }
    .wm-status-hold { background:#f0efff; color:#655cff; border-color:#756bff; }
    .wm-status-rejected { background:#ffe3e3; color:#c62828; border-color:#e53935; }
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center">
                    Work Master Approval List
                </h4>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12">

                <div class="panel tabbed-panel panel-info mt-1">

                    <div class="panel-heading clearfix p-0">

                        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                            
<ul class="nav nav-tabs" id="tab">

    <li class="<?php echo $active_pending; ?>">
        <a href="work_master_aprvl_list.php?tab_list=pending_tab">
            Pending
            <span class="badge">
                <?php echo $pendingCount; ?>
            </span>
        </a>
    </li>

    <li class="<?php echo $active_recheck; ?>">
        <a href="work_master_aprvl_list.php?tab_list=recheck_tab">
            Recheck
            <span class="badge">
                <?php echo $recheckCount; ?>
            </span>
        </a>
    </li>

    <li class="<?php echo $active_reject; ?>">
        <a href="work_master_aprvl_list.php?tab_list=reject_tab">
            Reject
            <span class="badge">
                <?php echo $rejectCount; ?>
            </span>
        </a>
    </li>

</ul>

<input type="hidden"
       name="menuid"
       id="menuid"
       value="<?php echo (int)$menuid; ?>">

                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <span>
                                    <a class="btn btn-social-icon"
                                       data-toggle="tooltip"
                                       title="Download PDF"
                                       onclick="download_excelpdf(1);">
                                        <i class="fa-solid fa-file-pdf" style="color:#c12f2f;"></i>
                                    </a>

                                    <a class="btn btn-social-icon"
                                       data-toggle="tooltip"
                                       title="Download Excel"
                                       onclick="download_excelpdf(2);">
                                        <i class="fa-sharp fa-solid fa-file-excel fa-lg"
                                           style="color:#28c76f;"></i>
                                    </a>

                                    <a class="btn btn-social-icon"
                                       data-toggle="tooltip"
                                       title="Download Excel All"
                                       onclick="download_excelpdf(3);">
                                        <i class="fa-sharp fa-solid fa-file-excel fa-lg"
                                           style="color:#28c76f;"></i>
                                    </a>
                                </span>
                            </div>
                        </div>

                    </div>

                    <div class="tab-content">
                        <div class="panel-heading clearfix p-0">

                            <div class="form-row">

                                <!-- From Date -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="date" id="from_date" class="form-control"
                                               onchange="load_data(1,0);" title="From Date">
                                    </div>
                                </div>

                                <!-- To Date -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="date" id="to_date" class="form-control"
                                               onchange="load_data(1,0);" title="To Date">
                                    </div>
                                </div>

                                <!-- Organisation -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="organisation" class="form-control select2">
                                            <option value="">--Select Organisation--</option>
                                            <?php foreach ($orgOptions as $org) { ?>
                                                <option value="<?php echo (int)$org['id']; ?>">
                                                    <?php echo wmEsc($org['organisation']); ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Project -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="project" class="form-control select2">
                                            <option value="">--Select Project--</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Unique ID -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="uid" class="form-control select2"
                                                onchange="load_data(1,0);">
                                            <option value="">--Select Unique ID--</option>
                                            <?php foreach ($uniqueOptions as $uniqueId) { ?>
                                                <option value="<?php echo wmEsc($uniqueId); ?>">
                                                    <?php echo wmEsc($uniqueId); ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Created By -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="createby" class="form-control select2"
                                                onchange="load_data(1,0);">
                                            <option value="">--Select Created By--</option>
                                            <?php echo getallEmployeeselectOption($con); ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="sts" class="form-control select2"
                                                onchange="load_data(1,0);">
                                            <option value="">--Select Status--</option>
                                            <option value="0">Pending</option>
                                            <option value="1">Approved</option>
                                            <option value="3">Recheck</option>
                                            <option value="4">Hold</option>
                                            <option value="6">Rejected</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Search -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="input-group mb-1 custom-search-form">
                                        <input type="text" class="form-control"
                                               id="search_input_all"
                                               onkeyup="load_data(1,0);"
                                               placeholder="Search..."
                                               autocomplete="off">
                                        <span class="input-group-btn">
                                            <button class="btn btn-primary" type="button"
                                                    onclick="load_data(1,0);">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>

                                <!-- Records per page -->
                                <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                    <div class="num_rows mb-1">
                                        <select class="form-control select2" id="maxRows"
                                                onchange="load_data(1,0);">
                                            <option value="10" selected>10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="200">200</option>
                                            <option value="500">ALL (Max 500)</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Refresh and column filter -->
                                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-4">
                                    <div class="pull-right">
                                        <a class="btn btn-bitbucket mr-2 pull-left" id="refresh"
                                           onclick="window.location.reload();" title="Refresh">
                                            <i class="fa-duotone fa-arrows-rotate"></i>
                                        </a>

                                        <span class="pull-left table_filtericon"
                                              style="width:fit-content;margin-left:auto;display:block;"
                                              data-toggle="dropdown" aria-haspopup="true"
                                              aria-expanded="false">
                                            <i class="fa fa-filter btn btn-success form-control"
                                               aria-hidden="true"></i>
                                        </span>

                                        <div class="table_column_filter">
                                            <div class="toggles">
                                                <label>
                                                    <input type="checkbox" value="all" checked>
                                                    <span>All</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0" id="resultDetails">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="tab-info-1">

                                <div class="table-responsive">
                                    <table class="table table-bordered w-100"
                                           id="listing_tableID">

                                        <thead class="bg-dark">
                                            <tr>
                                                <th id="wm.id" class="text-center sorting">Sl.NO</th>
                                                <th id="wm.unique_id" class="text-center sorting">Unique ID</th>
                                                <th id="p.project_name" class="text-center sorting">Project Name</th>
                                                <th id="o.organisation" class="text-center sorting">Organisation Name</th>
                                                <th id="e.emp_name" class="text-center sorting">Created By</th>
                                                <th id="wm.status" class="text-center sorting">Status</th>
                                                <th id="wm.created_on" class="text-center sorting">Creation On</th>
                                                <th id="pending_with" class="text-center">Pending With</th>
                                                <th id="wm.remark" class="text-center">Stage Remark</th>
                                                <th id="act" class="text-center">Operations</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr>
                                                <td colspan="10" class="text-center">
                                                    Loading records...
                                                </td>
                                            </tr>
                                        </tbody>

                                        <input type="hidden" id="col" value="">
                                        <input type="hidden" id="ord" value="desc">

                                    </table>
                                </div>

                            </div>
                        </div>

                        <div id="rows_count"></div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>

<script>
$(document).ready(function () {

    // Pagination returned by AJAX is replaced dynamically; delegate the click.
    $('#rows_count').on('click', 'a[data-page]', function (e) {
        e.preventDefault();
        var page = parseInt($(this).attr('data-page'), 10);
        if (!isNaN(page) && page > 0) {
            load_data(page, 0);
        }
    });

    $('[data-toggle="tooltip"]').tooltip();

    // Ensure Organisation has an active Select2 search box.
    // Some common header scripts initialize every .select2 control with
    // search hidden for short lists, so reinitialize this dropdown explicitly.
    const $organisation = $('#organisation');
    if ($organisation.length && $.fn.select2) {
        if ($organisation.hasClass('select2-hidden-accessible')) {
            $organisation.select2('destroy');
        }
        $organisation.select2({
            width: '100%',
            minimumResultsForSearch: 0,
            placeholder: '--Select Organisation--',
            allowClear: true
        });
    }


    /* Build column chooser */
    let columnNames = $('#listing_tableID thead th').map(function () {
        return $(this).text().trim();
    }).get();

    let $toggles = $('.table_column_filter .toggles');

    columnNames.forEach(function (name) {
        $toggles.append(
            $('<label>').append(
                $('<input type="checkbox" checked>').val(name),
                $('<span>').text(name)
            )
        );
    });

    function saveVisibleColumns() {
        let visible = $toggles.find('input:checked').map(function () {
            return $(this).val();
        }).get();

        sessionStorage.setItem('wm_visible_col', JSON.stringify(visible));
    }

    window.applyWorkMasterColumnVisibility = function () {
        let saved = JSON.parse(
            sessionStorage.getItem('wm_visible_col') || 'null'
        );

        if (!saved) {
            $('#listing_tableID th, #listing_tableID td').show();
            return;
        }

        columnNames.forEach(function (name, index) {
            let visible = saved.includes(name);

            $('#listing_tableID tr').each(function () {
                $(this).children().eq(index).toggle(visible);
            });

            $toggles.find('input').filter(function () {
                return $(this).val() === name;
            }).prop('checked', visible);
        });
    };

    $toggles.on('change', 'input', function () {
        let value = $(this).val();
        let checked = $(this).is(':checked');

        if (value === 'all') {
            $toggles.find('input').prop('checked', checked);
            $('#listing_tableID th, #listing_tableID td').toggle(checked);
        } else {
            let index = columnNames.indexOf(value);

            $('#listing_tableID tr').each(function () {
                $(this).children().eq(index).toggle(checked);
            });

            let allChecked = true;

            $toggles.find('input').not('[value="all"]').each(function () {
                if (!$(this).is(':checked')) {
                    allChecked = false;
                }
            });

            $toggles.find('input[value="all"]').prop('checked', allChecked);
        }

        saveVisibleColumns();
    });

    $('.table_filtericon').on('click', function () {
        $('.table_column_filter').toggleClass('open');
    });

    $('#refresh').on('click', function () {
        sessionStorage.removeItem('wm_visible_col');
    });

    /* Sorting */
    $('#listing_tableID thead').on('click', 'th.sorting', function () {
        let col = $(this).attr('id');
        let ord = $('#ord').val() === 'asc' ? 'desc' : 'asc';

        if ($('#col').val() !== col) {
            ord = 'asc';
        }

        $('#col').val(col);
        $('#ord').val(ord);

        $('#listing_tableID th').removeClass('asc desc');
        $(this).addClass(ord);

        load_data('', 0);
    });

    load_data('', 0);
});

/* Load projects for selected organisation */
function load_projects() {
    const orgId = $('#organisation').val() || '';
    const $project = $('#project');

    if (!orgId) {
        $project.html('<option value="">--Select Project--</option>');
        if ($project.hasClass('select2-hidden-accessible')) {
            $project.trigger('change.select2');
        }
        load_data('', 0);
        return;
    }

    $project.html('<option value="">Loading projects...</option>');
    if ($project.hasClass('select2-hidden-accessible')) {
        $project.trigger('change.select2');
    }

    $.ajax({
        url: 'work_master_aprvl_list_ajax.php',
        type: 'POST',
        dataType: 'html',
        cache: false,
        data: {
            action: 'load_projects',
            organisation: orgId
        },
        success: function (html) {
            $project.html(html);
            if ($project.hasClass('select2-hidden-accessible')) {
                $project.trigger('change.select2');
            }
            load_data('', 0);
        },
        error: function (xhr) {
            console.error('Project dropdown error:', xhr.status, xhr.responseText);
            $project.html('<option value="">Unable to load projects</option>');
            if ($project.hasClass('select2-hidden-accessible')) {
                $project.trigger('change.select2');
            }
        }
    });
}

// Organisation selection must refresh both the dependent Project dropdown
// and the Work Master records. Select2 also emits the normal change event.
$(document).off('change.workMasterOrg', '#organisation')
    .on('change.workMasterOrg', '#organisation', function () {
        const $project = $('#project');
        $project.val('');
        if ($project.hasClass('select2-hidden-accessible')) {
            $project.trigger('change.select2');
        }
        load_projects();
    });

/* Load Work Master records */
function load_data(current = '', start = 0) {

    let limit = parseInt($('#maxRows').val(), 10) || 10;

    let tabList = <?php echo json_encode($val_tab_list === '' ? 'all' : $val_tab_list); ?>;

    $.ajax({
        url: 'work_master_aprvl_list_ajax.php',
        method: 'POST',
        dataType: 'json',
        cache: false,

        data: {
            action: 'mtrl_all',
            page: current || 1,
            start: start,
            limit: limit,

            organisation: $('#organisation').val(),
            project: $('#project').val(),
            uid: $('#uid').val(),
            createby: $('#createby').val(),

            sts: $('#sts').val(),
            from_dt: $('#from_date').val(),
            to_dt: $('#to_date').val(),

            searchall: $('#search_input_all').val(),
            tab_listdata: tabList,

            menuid: $('#menuid').val(),
            col: $('#col').val(),
            ord: $('#ord').val()
        },

        beforeSend: function () {
            $('#listing_tableID tbody').html(
                '<tr><td colspan="10" class="text-center">Loading records...</td></tr>'
            );
        },

        success: function (response) {

            if (!response || response.success === false) {
                const message = response && response.message
                    ? response.message
                    : 'Unable to load records. Please check the AJAX response.';

                $('#listing_tableID tbody').html(
                    '<tr><td colspan="10" class="text-center"></td></tr>'
                );
                $('#listing_tableID tbody td').text(message);
                $('#rows_count').empty();
                console.error('Work Master AJAX:', message);
                return;
            }

            $('#listing_tableID tbody').html(response.tbl || '<tr><td colspan="10" class="text-center">No records found.</td></tr>');
            $('#rows_count').html(response.pgHtml || '');

            if (typeof window.applyWorkMasterColumnVisibility === 'function') {
                window.applyWorkMasterColumnVisibility();
            }
        },

        error: function (xhr, textStatus, errorThrown) {
            console.error('Work Master AJAX error:', textStatus, errorThrown, xhr.responseText);

            $('#listing_tableID tbody').html(
                '<tr><td colspan="10" class="text-center"></td></tr>'
            );
            $('#listing_tableID tbody td').text(
                'Error loading records. Check work_master_aprvl_list_ajax.php and the browser console.'
            );
            $('#rows_count').empty();
        }
    });
}

/* Pagination navigation compatibility */
function navPage(page) {
    page = parseInt(page, 10) || 1;
    if (page < 1) page = 1;
    load_data(page, 0);
}

/* Export buttons */
function download_excelpdf(option) {

    let params = new URLSearchParams({
        action: 'work_master_aprvl',
        organisation: $('#organisation').val() || '',
        project: $('#project').val() || '',
        uid: $('#uid').val() || '',
        createby: $('#createby').val() || '',
        sts: $('#sts').val() || '',
        searchall: $('#search_input_all').val() || '',
        from_dt: $('#from_date').val() || '',
        to_dt: $('#to_date').val() || '',
        tab_listdata: <?php echo json_encode($val_tab_list); ?>,
        menuid: $('#menuid').val() || ''
    });

    let file = '';

    if (option === 1) {
        file = 'work_master_aprvl_pdf.php';
    } else if (option === 2) {
        file = 'work_master_aprvl_excel.php';
    } else if (option === 3) {
        file = 'work_master_aprvl_alexcel.php';
    }

    if (file) {
        window.location.href = file + '?' + params.toString();
    }
}
</script>
