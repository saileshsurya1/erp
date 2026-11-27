<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../approvalmatrixfunction.php');

// error_reporting(E_ALL);
//  ini_set('display_errors', 1);

$sessionid = (int)$_SESSION['ERP_SESS_ID'];

$menulink_url = 'master/work_master/work_master_aprvl_list.php';
$menuid = getMenuById($con, $menulink_url);

$val_tab_list = isset($_GET['tab_list']) ? $_GET['tab_list'] : '';

$tabClasses = [
    'all' => $val_tab_list === '' ? 'active' : '',
    'pending_tab' => $val_tab_list === 'pending_tab' ? 'active' : '',
    'approval_tab' => $val_tab_list === 'approval_tab' ? 'active' : '',
    'recheck_tab' => $val_tab_list === 'recheck_tab' ? 'active' : '',
    'hold_tab' => $val_tab_list === 'hold_tab' ? 'active' : '',
    'reject_tab' => $val_tab_list === 'reject_tab' ? 'active' : ''
];

function esc($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function getRequestCount($con, $sessionid, $status = null)
{
    if ($status === null) {
        $stmt = $con->prepare("
            SELECT COUNT(DISTINCT id) AS total
            FROM prj_work_master
            WHERE created_by = ?
        ");
        $stmt->bind_param('i', $sessionid);
    } else {
        $stmt = $con->prepare("
            SELECT COUNT(DISTINCT id) AS total
            FROM prj_work_master
            WHERE created_by = ?
              AND status = ?
        ");
        $stmt->bind_param('ii', $sessionid, $status);
    }

    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return (int)($result['total'] ?? 0);
}

function getPendingRequestCount($con, $sessionid)
{
    $stmt = $con->prepare("SELECT COUNT(DISTINCT id) AS total FROM prj_work_master WHERE created_by = ? AND status IN (0, 2)");
    $stmt->bind_param('i', $sessionid);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return (int)($result['total'] ?? 0);
}

$allCount = getRequestCount($con, $sessionid);
$pendingCount = getPendingRequestCount($con, $sessionid);
$approvedCount = getRequestCount($con, $sessionid, 1);
$recheckCount = getRequestCount($con, $sessionid, 3);
$holdCount = getRequestCount($con, $sessionid, 4);
$rejectedCount = getRequestCount($con, $sessionid, 6);

$materialQuery = mysqli_query($con, "
    SELECT p.id, p.pname
    FROM prj_project p
    ORDER BY p.pname ASC
");

$organisationQuery = mysqli_query($con, "
    SELECT id, organisation
    FROM prj_organisation
    ORDER BY organisation ASC
");

$uomQuery = mysqli_query($con, "
    SELECT DISTINCT uom
    FROM prj_work_material
    WHERE uom IS NOT NULL AND uom <> ''
    ORDER BY uom
");

$hsnQuery = mysqli_query($con, "
    SELECT DISTINCT hsn_code
    FROM prj_work_material
    WHERE hsn_code IS NOT NULL AND hsn_code <> ''
    ORDER BY hsn_code
");
?>

<title>Work Master List</title>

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
    position: absolute;
    z-index: 9999;
    display: none;
}
.table_column_filter.open {
    display: block;
}
.table_column_filter .toggles input {
    margin-right: 10px;
}
.table_column_filter .toggles span {
    font-size: 12px;
}
.pagination > li {
    float: left;
    list-style-type: none;
    cursor: pointer;
}
#listing_tableID th {
    white-space: nowrap;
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
                    Work Master List
                </h4>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="panel tabbed-panel panel-info mt-1">

                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                            <ul class="nav nav-tabs">
                                <li class="<?= $tabClasses['all'] ?>">
                                    <a href="virtual_mtrl_list.php">
                                        ALL <span class="badge badge-light"><?= $allCount ?></span>
                                    </a>
                                </li>
                                <li class="<?= $tabClasses['pending_tab'] ?>">
                                    <a href="virtual_mtrl_list.php?tab_list=pending_tab">
                                        Pending <span class="badge badge-light"><?= $pendingCount ?></span>
                                    </a>
                                </li>
                                <li class="<?= $tabClasses['approval_tab'] ?>">
                                    <a href="virtual_mtrl_list.php?tab_list=approval_tab">
                                        Approved <span class="badge badge-light"><?= $approvedCount ?></span>
                                    </a>
                                </li>
                                <li class="<?= $tabClasses['recheck_tab'] ?>">
                                    <a href="virtual_mtrl_list.php?tab_list=recheck_tab">
                                        Recheck <span class="badge badge-light"><?= $recheckCount ?></span>
                                    </a>
                                </li>
                                <li class="<?= $tabClasses['hold_tab'] ?>">
                                    <a href="virtual_mtrl_list.php?tab_list=hold_tab">
                                        Hold <span class="badge badge-light"><?= $holdCount ?></span>
                                    </a>
                                </li>
                                <li class="<?= $tabClasses['reject_tab'] ?>">
                                    <a href="virtual_mtrl_list.php?tab_list=reject_tab">
                                        Reject <span class="badge badge-light"><?= $rejectedCount ?></span>
                                    </a>
                                </li>
                            </ul>

                            <input type="hidden" id="menuid" value="<?= esc($menuid) ?>">
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a class="btn btn-social-icon" title="Download PDF"
                                   onclick="download_excelpdf(1)">
                                    <i class="fa-solid fa-file-pdf" style="color:#c12f2f;"></i>
                                </a>

                                <a class="btn btn-social-icon" title="Download Excel"
                                   onclick="download_excelpdf(2)">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i>
                                </a>

                                <a class="btn btn-social-icon" title="Download Excel All"
                                   onclick="download_excelpdf(3)">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i>
                                </a>

                                <a href="add_virtual_material.php"
                                   class="btn btn-primary btn-xs fw-bolder">
                                    Add Material
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="tab-content">
                        <div class="panel-heading clearfix p-0">
                            <div class="form-row wm-filter-row">

                                <!-- 1. From Date -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="date" id="from_date" class="form-control" title="From Date" aria-label="From Date">
                                    </div>
                                </div>

                                <!-- 2. To Date -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="date" id="to_date" class="form-control" title="To Date" aria-label="To Date">
                                    </div>
                                </div>

                                <!-- 3. Organisation -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="org_id" class="form-control select2">
                                            <option value="">--Select Organisation--</option>
                                            <?php
                                            if ($organisationQuery) {
                                                while ($orgRow = mysqli_fetch_assoc($organisationQuery)) {
                                            ?>
                                                <option value="<?= esc($orgRow['id']) ?>">
                                                    <?= esc($orgRow['organisation']) ?>
                                                </option>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- 4. Project -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="hsn" class="form-control select2">
                                            <option value="">--Select Project--</option>
                                            <?php
                                            if ($materialQuery) {
                                                while ($row = mysqli_fetch_assoc($materialQuery)) {
                                            ?>
                                                <option value="<?= esc($row['pname']) ?>">
                                                    <?= esc($row['pname']) ?>
                                                </option>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="createby" class="form-control select2">
                                            <option value="">--- Select Created By ---</option>
                                            <?= getallEmployeeselectOption($con) ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="sts" class="form-control select2">
                                            <option value="">All Status</option>
                                            <option value="0">Pending</option>
                                            <option value="1">Approved</option>
                                            <option value="6">Rejected</option>
                                            <option value="3">Recheck</option>
                                            <option value="4">Hold</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="input-group mb-1 custom-search-form">
                                        <input type="text"
                                               class="form-control"
                                               id="search_input_all"
                                               placeholder="Search..."
                                               autocomplete="off">

                                        <span class="input-group-btn">
                                            <button class="btn btn-primary"
                                                    type="button"
                                                    onclick="load_data('',0)">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>

                                <!-- Records per page dropdown (after Search) -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="page_limit" class="form-control" aria-label="Records per page" title="Records per page">
                                            <option value="10" selected>10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-4">
                                    <div class="pull-right">
                                        <a class="btn btn-bitbucket mr-2 pull-left"
                                           id="refresh"
                                           title="Refresh">
                                            <i class="fa-duotone fa-arrows-rotate"></i>
                                        </a>

                                        <span class="pull-left table_filtericon"
                                              style="width:fit-content;margin-left:auto;display:block;cursor:pointer;">
                                            <i class="fa fa-filter btn btn-success form-control"></i>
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
                                                <th id="x.project" class="text-center sorting">project</th>
                                                <th id="x.orgnisation" class="text-center sorting">orgnisation</th>
                                                <th id="x.created_by" class="text-center sorting">Created By</th>
                                                <th id="x.created_on" class="text-center sorting">Creation On</th>
                                                <th id="x.status" class="text-center sorting">Status</th>
                                                <!-- <th id="x.stage" class="text-center sorting">Stage</th> -->
                                                <th id="x.pending_with" class="text-center">Pending With</th>
                                                <th id="x.remark" class="text-center sorting"> Remark</th>
                                                <th id="x.operations" class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="10" class="text-center">Loading records...</td>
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
    const columnNames = $('#listing_tableID thead th').map(function () {
        return $(this).text().trim();
    }).get();

    $('.table_column_filter .toggles').append(
        columnNames.map(function (name) {
            const safeName = $('<div>').text(name).html();

            return '<label><input type="checkbox" value="' +
                safeName + '" checked><span>' +
                safeName + '</span></label>';
        }).join('')
    );

  // Open/close filter when clicking the filter icon
$('.table_filtericon').on('click', function (e) {
    e.stopPropagation();
    $('.table_column_filter').toggleClass('open');
});

// Close filter when clicking anywhere outside
$(document).on('click', function (e) {
    if (
        !$(e.target).closest('.table_column_filter').length &&
        !$(e.target).closest('.table_filtericon').length
    ) {
        $('.table_column_filter').removeClass('open');
    }
});

// Keep filter open while selecting columns
$('.table_column_filter').on('click', function (e) {
    e.stopPropagation();
});

    $('.table_column_filter').on('change', 'input[type="checkbox"]', function () {
        const value = $(this).val();
        const checked = $(this).prop('checked');

        if (value === 'all') {
            $('.table_column_filter input[type="checkbox"]').prop('checked', checked);
            $('#listing_tableID th, #listing_tableID td').toggle(checked);
        } else {
            const index = columnNames.indexOf(value) + 1;

            $('#listing_tableID th:nth-child(' + index + '), #listing_tableID td:nth-child(' + index + ')')
                .toggle(checked);

            const total = $('.table_column_filter input[type="checkbox"]')
                .not('[value="all"]').length;

            const selected = $('.table_column_filter input[type="checkbox"]:checked')
                .not('[value="all"]').length;

            $('.table_column_filter input[value="all"]').prop('checked', total === selected);
        }
    });

    $('#org_id, #hsn, #createby, #sts').on('change', function () {
        load_data('', 0);
    });

    // Date range filtering. Keep both selected values and prevent invalid ranges.
    function applyDateFilter(changedField) {
        const fromDate = $('#from_date').val();
        const toDate = $('#to_date').val();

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

    $('#from_date').on('change', function () {
        applyDateFilter('from');
    });

    $('#to_date').on('change', function () {
        applyDateFilter('to');
    });

    $('#search_input_all').on('keyup', function () {
        load_data('', 0);
    });

    // Change the number of records displayed per page.
    $('#page_limit').on('change', function () {
        load_data('', 0);
    });

    // Handle pagination links returned dynamically by the AJAX file.
    // Delegated binding is needed because #rows_count is refreshed after each request.
    $('#rows_count').on('click', 'a[data-page]', function (e) {
        e.preventDefault();

        const page = parseInt($(this).attr('data-page'), 10);
        if (!Number.isNaN(page) && page > 0) {
            navPage(page);
        }
    });

   $('#refresh').on('click', function () {
    $('#org_id, #hsn, #createby, #sts').val('').trigger('change.select2');

    $('#search_input_all').val('');
    $('#page_limit').val('10');
    $('#from_date, #to_date').val('').removeAttr('min max');
    $('#col').val('');
    $('#ord').val('desc');

    load_data('', 0);
});

    $('#listing_tableID th.sorting').on('click', function () {
        const col = $(this).attr('id');

        if (!col) {
            return;
        }

        const currentCol = $('#col').val();
        const currentOrd = $('#ord').val();
        const nextOrd = currentCol === col && currentOrd === 'asc' ? 'desc' : 'asc';

        $('#listing_tableID th').removeClass('asc desc');
        $(this).addClass(nextOrd);

        $('#col').val(col);
        $('#ord').val(nextOrd);

        load_data('', 0);
    });

    $('#listing_tableID').before(
        '<input type="hidden" id="col" value="">' +
        '<input type="hidden" id="ord" value="desc">'
    );

    load_data('', 0);
});

function load_data(current = '', start = 0) {
    const params = {
        action: 'mtrl_req',
        page: current,
        start: start,
        limit: parseInt($('#page_limit').val(), 10) || 10,
        material: $('#material').val() || '',
        sts: $('#sts').val() || '',
        uom: $('#uom').val() || '',
        org_id: $('#org_id').val() || '',
        project: $('#hsn').val() || '',
        from_dt: $('#from_date').val() || '',
        to_dt: $('#to_date').val() || '',
        createby: $('#createby').val() || '',
        searchall: $('#search_input_all').val() || '',
        col: $('#col').val() || '',
        ord: $('#ord').val() || 'desc',
        tab_listdata: <?= json_encode($val_tab_list) ?>,
        menuid: $('#menuid').val() || ''
    };

    if (params.tab_listdata === 'pending_tab') params.sts = '0';
    if (params.tab_listdata === 'approval_tab') params.sts = '1';
    if (params.tab_listdata === 'recheck_tab') params.sts = '3';
    if (params.tab_listdata === 'hold_tab') params.sts = '4';
    if (params.tab_listdata === 'reject_tab') params.sts = '6';

    $('#listing_tableID tbody').html(
        '<tr><td colspan="9" class="text-center">Loading records...</td></tr>'
    );

    $.ajax({
        url: 'virtual_mtrl_dashboard_ajax.php',
        type: 'POST',
        data: params,
        dataType: 'json',

        success: function (response) {
            if (response && response.success === false) {
                $('#listing_tableID tbody').html(
                    '<tr><td colspan="10" class="text-center text-danger">' +
                    $('<div>').text(response.message || 'Unable to load records.').html() +
                    '</td></tr>'
                );

                $('#rows_count').empty();
                return;
            }

            if (response && typeof response.tbl !== 'undefined') {
                $('#listing_tableID tbody').html(response.tbl);
                $('#rows_count').html(response.pgHtml || '');
                return;
            }

            $('#listing_tableID tbody').html(
                '<tr><td colspan="10" class="text-center">Unexpected response from the AJAX file.</td></tr>'
            );
        },

        error: function (xhr) {
            let message = 'Unable to load records. Check virtual_mtrl_dashboard_ajax.php.';

            try {
                const response = JSON.parse(xhr.responseText);

                if (response.message) {
                    message = response.message;
                }
            } catch (e) {}

            $('#listing_tableID tbody').html(
                '<tr><td colspan="10" class="text-center text-danger">' +
                $('<div>').text(message).html() +
                '</td></tr>'
            );

            console.error(xhr.responseText);
        }
    });
}

function navPage(current) {
    const page = parseInt(current, 10) || 1;
    load_data(page, 0);
}

function download_excelpdf(option) {
    const params = new URLSearchParams({
        action: 'mtrl_req',
        material: $('#material').val() || '',
        uom: $('#uom').val() || '',
        project: $('#hsn').val() || '',
        from_dt: $('#from_date').val() || '',
        to_dt: $('#to_date').val() || '',
        createby: $('#createby').val() || '',
        sts: $('#sts').val() || '',
        searchall: $('#search_input_all').val() || '',
        tab_listdata: <?= json_encode($val_tab_list) ?>,
        menuid: $('#menuid').val() || ''
    });

    if (option === 1) {
        window.location.href = 'mtrl_req_pdf_work_master.php?' + params.toString();
    } else if (option === 2) {
        window.location.href = 'mtrl_req_excel_work_master.php?' + params.toString();
    } else if (option === 3) {
        window.location.href = 'mtrl_req_allexcel_work_master.php?' + params.toString();
    }
}
</script>
