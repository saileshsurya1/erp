<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../approvalmatrixfunction.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

$sessionid = (int)$_SESSION['ERP_SESS_ID'];

$menulink_url = 'master/work_master/work_master_aprvl_list.php';
$menuid = getMenuById($con, $menulink_url);

$val_tab_list = isset($_GET['tab_list']) ? $_GET['tab_list'] : '';

$active_all = ($val_tab_list == '') ? 'active' : '';
$active_pending = ($val_tab_list == 'pending_tab') ? 'active' : '';
$active_approved = ($val_tab_list == 'approval_tab') ? 'active' : '';
$active_recheck = ($val_tab_list == 'recheck_tab') ? 'active' : '';
$active_reject = ($val_tab_list == 'reject_tab') ? 'active' : '';
$active_hold = ($val_tab_list == 'hold_tab') ? 'active' : '';

function workMasterCount($con, $statusCondition = '')
{
    $sql = "SELECT COUNT(*) AS total FROM prj_work_master x WHERE 1=1 $statusCondition";
    $result = mysqli_query($con, $sql);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return (int)($row['total'] ?? 0);
    }

    return 0;
}

$all_count = workMasterCount($con);
$pending_count = workMasterCount($con, "AND x.status IN ('0','2')");
$approved_count = workMasterCount($con, "AND x.status = '1'");
$recheck_count = workMasterCount($con, "AND x.status = '3'");
$hold_count = workMasterCount($con, "AND x.status = '4'");
$reject_count = workMasterCount($con, "AND x.status = '6'");
?>

<title>Virtual Material All List</title>

<style>
.toggles {
    display: flex;
    flex-direction: column;
    position: absolute;
    background: #efefef;
    min-width: 200px;
    padding: 10px 20px;
    border-radius: 10px;
    right: 0;
    box-shadow: 0 10px 20px -10px rgba(0,0,0,.1);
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

.table_column_filter .toggles input {
    margin: 0 10px 0 0;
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
    overflow-y: auto;
}

.pagination > li {
    float: left;
    list-style-type: none;
    cursor: pointer;
}

#listing_tableID th,
#listing_tableID td {
    vertical-align: middle;
}

/* Keep record count on the left and pagination controls on the right. */
#rows_count > div {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    width: 100%;
    gap: 12px;
}

#rows_count ul.pagination {
    display: flex;
    justify-content: flex-end;
    margin: 0 0 8px auto !important;
    padding-left: 0;
    white-space: nowrap;
}

#listing_tableID .btn-view-dark {
    background: #003366 !important;
    border-color: #003366 !important;
    color: #fff !important;
}

/* Centered Work Master loader */
#preloader-background {
    position: relative;
    width: 100%;
    min-height: 130px;
    display: flex;
    justify-content: center;
    align-items: center;
}

#listing_tableID tbody .loader-cell {
    text-align: center !important;
    vertical-align: middle !important;
    padding: 25px !important;
}

#listing_tableID tbody #circle-loader {
    width: 70px;
    height: 70px;
    border: 7px solid #e0e0e0;
    border-top: 7px solid #003366;
    border-radius: 50%;
    animation: workmaster-spin 0.8s linear infinite;
    margin: 0 auto;
}

#listing_tableID tbody #centre-logo {
    position: absolute;
    width: 50px;
    height: 50px;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}


@keyframes workmaster-spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

@media (min-width:320px) and (max-width:480px) {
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
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center">
                    Work Master All List
                </h4>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12">

                <div class="panel tabbed-panel panel-info mt-1">

                    <div class="panel-heading clearfix p-0">

                        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">

                            <ul class="nav nav-tabs">

                                <li class="<?php echo $active_all; ?>">
                                    <a href="virtual_mtrl_all_list.php">
                                        ALL
                                        <span class="badge badge-light"><?php echo $all_count; ?></span>
                                    </a>
                                </li>

                                <li class="<?php echo $active_pending; ?>">
                                    <a href="virtual_mtrl_all_list.php?tab_list=pending_tab">
                                        Pending
                                        <span class="badge badge-light"><?php echo $pending_count; ?></span>
                                    </a>
                                </li>

                                <li class="<?php echo $active_approved; ?>">
                                    <a href="virtual_mtrl_all_list.php?tab_list=approval_tab">
                                        Approved
                                        <span class="badge badge-light"><?php echo $approved_count; ?></span>
                                    </a>
                                </li>

                                <li class="<?php echo $active_recheck; ?>">
                                    <a href="virtual_mtrl_all_list.php?tab_list=recheck_tab">
                                        Recheck
                                        <span class="badge badge-light"><?php echo $recheck_count; ?></span>
                                    </a>
                                </li>

                                <li class="<?php echo $active_hold; ?>">
                                    <a href="virtual_mtrl_all_list.php?tab_list=hold_tab">
                                        Hold
                                        <span class="badge badge-light"><?php echo $hold_count; ?></span>
                                    </a>
                                </li>

                                <li class="<?php echo $active_reject; ?>">
                                    <a href="virtual_mtrl_all_list.php?tab_list=reject_tab">
                                        Reject
                                        <span class="badge badge-light"><?php echo $reject_count; ?></span>
                                    </a>
                                </li>

                            </ul>

                            <input type="hidden" id="menuid" name="menuid"
                                   value="<?php echo (int)$menuid; ?>">

                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">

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
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i>
                                </a>

                                <a class="btn btn-social-icon"
                                   data-toggle="tooltip"
                                   title="Download Excel All"
                                   onclick="download_excelpdf(3);">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i>
                                </a>

                            </div>
                        </div>

                    </div>

                    <div class="tab-content">
                        <div class="panel-heading clearfix p-0">

                            <div class="form-row wm-filter-row">

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="date" id="from_date" class="form-control" title="From Date" aria-label="From Date">
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="date" id="to_date" class="form-control" title="To Date" aria-label="To Date">
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="organisation_filter" name="organisation" class="form-control select2">
                                            <option value="">All Organisations</option>
                                            <?php
                                            $org_sql = "SELECT id, organisation FROM prj_organisation ORDER BY organisation";
                                            $org_result = mysqli_query($con, $org_sql);
                                            if ($org_result) {
                                                while ($org = mysqli_fetch_assoc($org_result)) {
                                                    echo '<option value="' . (int)$org['id'] . '">' .
                                                        htmlspecialchars($org['organisation'], ENT_QUOTES, 'UTF-8') .
                                                        '</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="project_filter" name="project" class="form-control select2">
                                            <option value="">All Projects</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="createby" name="createby" class="form-control select2">
                                            <option value="">All Created By</option>
                                            <?= getallEmployeeselectOption($con) ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="sts" name="sts" class="form-control select2">
                                            <option value="">All Status</option>
                                            <option value="2">Pending</option>
                                            <option value="1">Approved</option>
                                            <option value="6">Rejected</option>
                                            <option value="3">Recheck</option>
                                            <option value="4">Hold</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="input-group mb-1 custom-search-form">
                                        <input type="text" class="form-control" id="search_input_all"
                                               placeholder="Search..." autocomplete="off">
                                        <span class="input-group-btn">
                                            <button class="btn btn-primary" type="button" id="search_btn">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select class="form-control select2" id="maxRows" name="maxRows">
                                            <option value="10" selected>10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-6">
                                    <div class="pull-right">
                                        <a class="btn btn-bitbucket mr-2 pull-left" id="refresh" title="Refresh">
                                            <i class="fa-duotone fa-arrows-rotate"></i>
                                        </a>
                                        <span class="pull-left table_filtericon"
                                              style="width:fit-content;margin-left:auto;display:block;cursor:pointer;">
                                            <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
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
                                    <table class="table table-bordered w-100" id="listing_tableID">

                                        <thead class="bg-dark">
                                            <tr>
                                                <th id="x.id" class="text-center sorting">Sl.NO</th>
                                                <th id="x.unique_id" class="text-center sorting">Unique ID</th>
                                                <th id="p.project_name" class="text-center sorting">Project</th>
                                                <th id="o.organisation" class="text-center sorting">Organisation</th>
                                                <th id="emp.fullname" class="text-center sorting">Created By</th>
                                                <th id="x.status" class="text-center sorting">Status</th>
                                                <th id="x.created_on" class="text-center sorting">Created On</th>
                                                <th id="x.status" class="text-center sorting">Pending With</th>
                                                <th class="text-center">Remark</th>
                                                <th id="x.id" class="text-center">Operations</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr>
                                                <td colspan="10" class="text-center">
                                                    Loading records...
                                                </td>
                                            </tr>
                                        </tbody>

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

    if ($.fn.select2) {
        $('.select2').select2({
            width: '100%'
        });
    }

    $('#organisation_filter, #project_filter, #createby, #sts, #maxRows').on('change', function () {
        load_data('', 0);
    });

    function applyDateFilter(changedField) {
        var fromDate = $('#from_date').val();
        var toDate = $('#to_date').val();

        if (fromDate && toDate && fromDate > toDate) {
            alert('From Date cannot be later than To Date.');
            if (changedField === 'from') {
                $('#from_date').val('');
                $('#to_date').removeAttr('min');
            } else {
                $('#to_date').val('');
                $('#from_date').removeAttr('max');
            }
            return;
        }

        $('#to_date').attr('min', fromDate || '');
        $('#from_date').attr('max', toDate || '');
        load_data('', 0);
    }

    $('#from_date').on('change', function () { applyDateFilter('from'); });
    $('#to_date').on('change', function () { applyDateFilter('to'); });

    $('#search_btn').on('click', function () { load_data('', 0); });
    $('#search_input_all').on('keyup', function () { load_data('', 0); });

    var columnNames = $('#listing_tableID thead th').map(function () {
        return $(this).text().trim();
    }).get();

    $('.table_column_filter .toggles').append(
        $.map(columnNames, function (name) {
            var safeName = $('<div>').text(name).html();

            return '<label><input type="checkbox" value="' +
                safeName +
                '"><span>' + safeName +
                '</span></label>';
        }).join('')
    );

    function saveVisibleColumns() {
        var visible = $('.table_column_filter .toggles input:checked')
            .map(function () {
                return $(this).val();
            }).get();

        sessionStorage.setItem('virtual_visible_col', JSON.stringify(visible));
    }

    window.applyVirtualColumnVisibility = function () {

        var saved = JSON.parse(
            sessionStorage.getItem('virtual_visible_col') || 'null'
        );

        if (!saved) {
            $('#listing_tableID th, #listing_tableID td').show();
            $('.table_column_filter .toggles input').prop('checked', true);
            return;
        }

        saved = saved.filter(function (name) {
            return name !== 'all';
        });

        columnNames.forEach(function (name, index) {
            var visible = saved.indexOf(name) !== -1;

            $('#listing_tableID tr').each(function () {
                $(this).children().eq(index).toggle(visible);
            });

            $('.table_column_filter .toggles input')
                .filter(function () {
                    return $(this).val() === name;
                })
                .prop('checked', visible);
        });

        $('.table_column_filter .toggles input[value="all"]')
            .prop('checked', saved.length === columnNames.length);
    };

    $('.table_column_filter').on('change', 'input', function () {

        var value = $(this).val();
        var checked = $(this).is(':checked');

        if (value === 'all') {
            $('.table_column_filter .toggles input').prop('checked', checked);
            $('#listing_tableID th, #listing_tableID td').toggle(checked);
        } else {
            var index = columnNames.indexOf(value);

            $('#listing_tableID tr').each(function () {
                $(this).children().eq(index).toggle(checked);
            });

            var allChecked = true;

            $('.table_column_filter .toggles input').not('[value="all"]').each(function () {
                if (!$(this).is(':checked')) {
                    allChecked = false;
                }
            });

            $('.table_column_filter .toggles input[value="all"]')
                .prop('checked', allChecked);
        }

        saveVisibleColumns();
    });

    $('.table_filtericon').on('click', function () {
        $('.table_column_filter').toggleClass('open');
    });

    $('#refresh').on('click', function () {

        sessionStorage.removeItem('virtual_visible_col');

        $('#organisation_filter, #createby, #sts').val('').trigger('change.select2');

        $('#project_filter')
            .html('<option value="">All Projects</option>')
            .trigger('change.select2');

        $('#from_date, #to_date').val('').removeAttr('min max');
        $('#search_input_all').val('');
        $('#maxRows').val('10').trigger('change.select2');

        $('#col').val('');
        $('#ord').val('desc');

        load_data('', 0);
    });

    $('#listing_tableID').on('click', 'th.sorting', function () {

        var col = $(this).attr('id');
        var ord = $(this).hasClass('asc') ? 'desc' : 'asc';

        $('#listing_tableID th').removeClass('asc desc');
        $(this).addClass(ord);

        $('#col').val(col);
        $('#ord').val(ord);

        load_data('', 0);
    });

    load_data('', 0);
});

function load_data(current = '', start = '') {

    var limit = $('#maxRows').val() || 10;

    $.ajax({
        url: 'virtual_mtrl_all_list_ajax.php',
        method: 'POST',

        data: {
            action: 'mtrl_all',
            page: current,
            start: start,
            limit: limit,
            organisation: $('#organisation_filter').val(),
            project: $('#project_filter').val(),
            from_dt: $('#from_date').val() || '',
            to_dt: $('#to_date').val() || '',
            createby: $('#createby').val() || '',
            sts: $('#sts').val() || '',
            searchall: $('#search_input_all').val() || '',
            col: $('#col').val() || '',
            ord: $('#ord').val() || 'desc',
            tab_listdata: <?php echo json_encode($val_tab_list); ?>,
            menuid: $('#menuid').val()
        },

        beforeSend: function () {

            $('#listing_tableID tbody').html(
                '<tr>' +
                    '<td colspan="10" class="loader-cell">' +
                        '<div id="preloader-background">' +
                            '<div style="position:relative;width:45px;height:45px;">' +
                                '<div id="circle-loader"></div>' +
                                '<svg id="centre-logo" viewBox="0 0 70 70">' +
                                    '<image x="0" y="0" width="70" height="70" ' +
                                    'href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />' +
                                '</svg>' +
                            '</div>' +
                        '</div>' +
                        '<div>Loading records...</div>' +
                    '</td>' +
                '</tr>'
            );
        },

        success: function (response) {

            var obj;

            try {
                obj = typeof response === 'string'
                    ? JSON.parse(response)
                    : response;
            } catch (e) {
                console.error(response);

                $('#listing_tableID tbody').html(
                    '<tr><td colspan="10" class="text-danger text-center">' +
                    'Invalid server response.</td></tr>'
                );

                return;
            }

            $('#listing_tableID tbody').html(
                obj.tbl ||
                '<tr><td colspan="10" class="text-center">Record Not Found</td></tr>'
            );

            $('#rows_count').html(obj.pgHtml || '');

            if (typeof window.applyVirtualColumnVisibility === 'function') {
                window.applyVirtualColumnVisibility();
            }
        },

        error: function (xhr) {

            console.error(xhr.responseText);

            $('#listing_tableID tbody').html(
                '<tr><td colspan="10" class="text-danger text-center">' +
                'Unable to load records. Please check virtual_mtrl_all_list_ajax.php.' +
                '</td></tr>'
            );
        }
    });
}

function loadProjects() {

    $.ajax({
        url: 'virtual_mtrl_all_list_ajax.php',
        type: 'POST',
        dataType: 'json',

        data: {
            action: 'load_projects'
        },

        success: function (response) {

            var $project = $('#project_filter');

            $project.html('<option value="">All Projects</option>');

            if (response.success && Array.isArray(response.projects)) {

                $.each(response.projects, function (index, project) {

                    $project.append(
                        $('<option>', {
                            value: project.id,
                            text: project.project_name
                        })
                    );
                });
            }

            $project.trigger('change.select2');
        },

        error: function (xhr) {
            console.error(xhr.responseText);
            alert('Unable to load projects.');
        }
    });
}

loadProjects();

function navPage(page) {
    load_data(page, 0);
}

function download_excelpdf(option) {

    var params = new URLSearchParams({
        organisation: $('#organisation_filter').val() || '',
        project: $('#project_filter').val() || '',
        from_dt: $('#from_date').val() || '',
        to_dt: $('#to_date').val() || '',
        createby: $('#createby').val() || '',
        sts: $('#sts').val() || '',
        searchall: $('#search_input_all').val() || '',
        tab_listdata: <?php echo json_encode($val_tab_list); ?>,
        menuid: $('#menuid').val() || ''
    });

    if (option === 1) {

        window.location.href =
            'work_master_all_pdf.php?action=mtrl_all&' + params.toString();

        allActivity('PDF Data');

    } else if (option === 2) {

        window.location.href =
            'work_master_all_excel.php?action=mtrl_all&' + params.toString();

        allActivity('Excel Data');

    } else if (option === 3) {

        window.location.href =
            'work_master_all_excell.php?action=mtrl_al&' + params.toString();

        allActivity('Excel Data');
    }
}

function allActivity(action) {

    var tab = <?php echo json_encode($val_tab_list); ?>;

    var moduleDetails = 'master/manage_material/virtual_mtrl_all_list.php';

    if (tab) {
        moduleDetails += '?tab_list=' + encodeURIComponent(tab);
    }

    $.ajax({
        url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
        method: 'POST',

        data: {
            module: 'Master Data',
            sub_module: 'Project',
            sub_sub_module: 'Work Master',
            sub_sub_module2: 'Virtual Material All List',
            sts_dtls: action,
            module_dtls: moduleDetails,
            ip_address: <?php echo json_encode($_SERVER['REMOTE_ADDR'] ?? ''); ?>,
            sessionid: <?php echo $sessionid; ?>
        },

        error: function (xhr) {
            console.error('Activity logging failed:', xhr.responseText);
        }
    });
}
</script>
