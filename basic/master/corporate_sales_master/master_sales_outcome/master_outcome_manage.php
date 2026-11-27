<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../../corporate_sales/commonFunction.php');
include_once('../../../approvalmatrixfunction.php');

if (isset($_POST['action']) && $_POST['action'] == "OutcomeList") {

    $limit = isset($_POST['limit']) ? intval($_POST['limit']) : 10;
    if ($limit <= 0) { $limit = 10; }

    $page = 1;
    if (isset($_POST['page']) && intval($_POST['page']) > 0) {
        $page = intval($_POST['page']);
    } else if (isset($_SESSION['pgNum']) && intval($_SESSION['pgNum']) > 0) {
        $page = intval($_SESSION['pgNum']);
    }

    $response = array();

    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;

    $from_date = isset($_POST['from_date']) ? trim($_POST['from_date']) : '';
    $to_date = isset($_POST['to_date']) ? trim($_POST['to_date']) : '';
    $oucome_id = isset($_POST['oucome_id']) ? intval($_POST['oucome_id']) : 0;
    $created_by = isset($_POST['created_by']) ? intval($_POST['created_by']) : 0;
    $searchall = isset($_POST['searchall']) ? trim($_POST['searchall']) : '';

    // Fixed column mappings to include explicit table alias 'o.'
    $allowed_columns = array(
        'x.id' => 'o.id',
        'x.position-name' => 'o.outcome_name',
        'x.create-by' => 'o.created_by',
        'x.created-date' => 'o.created_date',
        'x.updated-by' => 'o.created_date',
        'x.updated-date' => 'o.created_date'
    );

    $sort_column = isset($_POST['col']) ? trim($_POST['col']) : '';
    $sort_order = isset($_POST['ord']) ? strtolower(trim($_POST['ord'])) : 'desc';

    if (!in_array($sort_order, array('asc', 'desc'))) {
        $sort_order = 'desc';
    }

    if (isset($allowed_columns[$sort_column])) {
        $order_by = $allowed_columns[$sort_column] . " " . strtoupper($sort_order);
    } else {
        $order_by = "o.id DESC"; // Fixed ambiguous column issue
    }

    $where = " WHERE 1=1 ";

    if ($oucome_id != 0) {
        $where .= " AND o.id = '$oucome_id'";
    }

    if ($created_by != 0) {
        $where .= " AND o.created_by = '$created_by'";
    }

    if ($from_date != '' && $to_date != '') {
        $from_date_db = mysqli_real_escape_string($con, $from_date);
        $to_date_db = mysqli_real_escape_string($con, $to_date);
        $where .= " AND DATE(o.created_date) BETWEEN '$from_date_db' AND '$to_date_db'";
    } elseif ($from_date != '') {
        $from_date_db = mysqli_real_escape_string($con, $from_date);
        $where .= " AND DATE(o.created_date) >= '$from_date_db'";
    } elseif ($to_date != '') {
        $to_date_db = mysqli_real_escape_string($con, $to_date);
        $where .= " AND DATE(o.created_date) <= '$to_date_db'";
    }

    // FIX 1: Enclosed OR condition in parentheses
    if ($searchall != '') {
        $searchall_db = mysqli_real_escape_string($con, $searchall);
        $where .= " AND (o.outcome_name LIKE '%$searchall_db%' OR emp.fullname LIKE '%$searchall_db%')";
    }

    // FIX 2: Fixed table alias in ON condition (c.created_by changed to o.created_by)
    $countQuery = "SELECT COUNT(*) AS total FROM bidder_outcomemaster o LEFT JOIN mstr_emp emp ON o.created_by = emp.id $where";
    $countResult = mysqli_query($con, $countQuery);
    if (!$countResult) {
        echo json_encode(array("tbl" => '<tr><td colspan="5" style="color:red;"><center>Query Error: ' . mysqli_error($con) . '</center></td></tr>', "pgHtml" => "", "total" => 0));
        exit();
    }
    $countRow = mysqli_fetch_assoc($countResult);
    $total_data = intval($countRow['total']);
    $total_pages = ($total_data > 0) ? ceil($total_data / $limit) : 1;

    if ($page > $total_pages) {
        $page = $total_pages;
    }

    $start = ($page - 1) * $limit;
    if ($start < 0) { $start = 0; }

    // FIX 3: Fixed JOIN condition alias and explicit field selection
    $outcomeFetchsql = "SELECT o.*, emp.fullname FROM bidder_outcomemaster o LEFT JOIN mstr_emp emp ON o.created_by = emp.id $where ORDER BY $order_by LIMIT $start, $limit";
    $outcomePosition = mysqli_query($con, $outcomeFetchsql);
    if (!$outcomePosition) {
        echo json_encode(array("tbl" => '<tr><td colspan="5" style="color:red;"><center>Query Error: ' . mysqli_error($con) . '</center></td></tr>', "pgHtml" => "", "total" => 0));
        exit();
    }

    $output = "";
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchcat = mysqli_fetch_object($outcomePosition)) {
            $ocmast_id = $fetchcat->id;
            $outcome_name = $fetchcat->outcome_name;
            $created_bynm = getAllemployeedetails($con, $fetchcat->created_by);
            $created_date = date('d-m-Y H:i:s', strtotime($fetchcat->created_date));
            $updated_bynm = ($fetchcat->updated_by != 0) ? getAllemployeedetails($con, $fetchcat->updated_by) : 'N/A';
            $updated_date = !empty($fetchcat->updated_date) ? date('d-m-Y H:i:s', strtotime($fetchcat->updated_date)) : 'N/A';


            $output .= '
                <tr>
                    <td>' . $i++ . '</td>
                    <td><div class="company-name">' . htmlspecialchars($outcome_name) . '</div></td>
                    <td><span class="status-label status-active">' . $created_bynm . '</span></td>
                    <td><span class="status-label status-active">' . htmlspecialchars($created_date) . '</span></td>
                    <td><span class="status-label status-active">' . $updated_bynm . '</span></td>
                    <td><span class="status-label status-active">' . htmlspecialchars($updated_date) . '</span></td>
                    <td class="action-group d-flex">
                        <a href="master_outcome_view.php?ocmastid=' . intval($ocmast_id) . '"><button type="button" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button></a>
                        <a href="#">
                        <button type="button" title="Edit" class="btn btn-warning btn-xs mb-1 mr-1" onclick="EditMasterOutcome(\'' . intval($ocmast_id) . '\');"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                        </a>
                    </td>
                </tr>';
        }
    } else {
        $output .= '<tr><td colspan="5" style="color:red;"><center>Record Not Found</center></td></tr>';
    }

    $output1 = "";
    if ($total_data > 0) {
        $showing_start = $start + 1;
        $showing_end = min($start + $limit, $total_data);

        $string = "Showing $showing_start to $showing_end of $total_data entries";

        $output1 .= '
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                ' . $string . '
            </div>
            <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                <div class="pagination-container">
                    <nav>
                        <ul class="pagination">';

        $total_links = ceil($total_data / $limit);
        $previous_link = '';
        $next_link = '';
        $page_link = '';
        $page_array = array();

        if ($total_links > 4) {
            if ($page < 5) {
                for ($count = 1; $count <= 5 && $count <= $total_links; $count++) {
                    $page_array[] = $count;
                }
                if ($total_links > 5) {
                    $page_array[] = '...';
                    $page_array[] = $total_links;
                }
            } else {
                $end_limit = $total_links - 5;
                if ($page > $end_limit) {
                    $page_array[] = 1;
                    $page_array[] = '...';
                    for ($count = $end_limit; $count <= $total_links; $count++) {
                        if ($count >= 1) {
                            $page_array[] = $count;
                        }
                    }
                } else {
                    $page_array[] = 1;
                    $page_array[] = '...';
                    for ($count = $page - 1; $count <= $page + 1; $count++) {
                        if ($count > 1 && $count < $total_links) {
                            $page_array[] = $count;
                        }
                    }
                    $page_array[] = '...';
                    $page_array[] = $total_links;
                }
            }
        } else {
            for ($count = 1; $count <= $total_links; $count++) {
                $page_array[] = $count;
            }
        }

        for ($count = 0; $count < count($page_array); $count++) {
            if ($page == $page_array[$count]) {
                $page_link .= '
                    <li class="page-item active">
                        <a class="page-link" href="#" data-page="' . $page_array[$count] . '">
                            ' . $page_array[$count] . '
                            <span class="sr-only">(current)</span>
                        </a>
                    </li>';

                $previous_id = $page_array[$count] - 1;

                if ($previous_id > 0) {
                    $previous_link = '
                        <li class="page-item">
                            <a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">
                                Previous
                            </a>
                        </li>';
                } else {
                    $previous_link = '
                        <li class="page-item disabled">
                            <a class="page-link" href="#">Previous</a>
                        </li>';
                }

                $next_id = $page_array[$count] + 1;

                if ($next_id > $total_links) {
                    $next_link = '
                        <li class="page-item disabled">
                            <a class="page-link" href="#">Next</a>
                        </li>';
                } else {
                    $next_link = '
                        <li class="page-item">
                            <a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">
                                Next
                            </a>
                        </li>';
                }
            } else {
                if ($page_array[$count] == '...') {
                    $page_link .= '
                        <li class="page-item disabled">
                            <a class="page-link" href="#">...</a>
                        </li>';
                } else {
                    $page_link .= '
                        <li class="page-item">
                            <a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">
                                ' . $page_array[$count] . '
                            </a>
                        </li>';
                }
            }
        }

        $output1 .= $previous_link . $page_link . $next_link;

        $output1 .= '
                        </ul>
                    </nav>
                </div>
            </div>
        </div>';
    }

    header('Content-Type: application/json');
    echo json_encode(array("tbl" => $output, "pgHtml" => $output1, "total" => $total_data));
    exit();
}

require_once '../../../new_header.php';
?>
<title>Outcome Master: Suryam Group</title>
<style>
#listing_reqtab .table-responsive{
    overflow-x: unset;
}
#mstrOutcomeTable thead{
    position: sticky !important;
    top: 50px;
    z-index: 999;
    background: #f9f9f9;
}
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center">Outcome Master </h4>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info mt-1">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                            <ul class="nav nav-tabs">
                                <li class="active">
                                    <a href="master_outcome_manage.php">ALL
                                        <span id="all_tab" class="badge badge-light">0</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <span>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" onclick="download_excelpdf(2)"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <a href="master_outcome_add.php" class="bg-primary btn btn-sm"><i class="fa-solid fa-plus"></i> Add Outcome </a>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content">
                        <div class="panel-heading clearfix p-0">
                            <div class="form-row">
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="date" name="from_date" class="form-control" id="from_date" value="">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="date" name="to_date" class="form-control" id="to_date" value="">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="oucome_id" id="oucome_id" class="form-control select2">
                                            <option value="">--Select Outcome--</option>
                                            <?php getDropdownOptions($con, "", "bidder_outcomemaster", "id", "outcome_name", ""); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="created_by" id="created_by" class="form-control select2">
                                            <option value=""> --- Select Created By --- </option>
                                            <?php echo getallEmployeeselectOption($con); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="input-group mb-1 custom-search-form">
                                        <input type="text" class="form-control" id="search_input_all" value="" placeholder="Search by Outcome..." autocomplete="off">
                                        <span class="input-group-btn">
                                            <button class="btn btn-primary" type="button" onclick="load_data('',0);">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                    <div class="num_rows mb-1">
                                        <select class="form-control select2" name="limit" id="maxRows">
                                            <option value="10" selected>10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="200">200</option>
                                            <option value="500">ALL (Max 500)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="pull-right">
                                        <a class="btn btn-bitbucket mr-2 pull-left" id="refresh" href="javascript:void(0)" onclick="resetFilters();">
                                            <i class="fa-duotone fa-arrows-rotate"></i>
                                        </a>
                                        <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                        </span>
                                        <div class="table_column_filter">
                                            <div class="toggles">
                                                <label>
                                                    <input type="checkbox" value="all"><span>All</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div id="listing_reqtab">
                            <div class="table-responsive">
                                <table class="table table-erp" id="mstrOutcomeTable">
                                <thead class="bg-dark">
                                        <tr>
                                            <th id="x.id" class="text-center sorting" width="45">Sl No.</th>
                                            <th id="x.position-name" class="text-center sorting">Outcome Name</th>
                                            <th id="x.create-by" class="text-center sorting">Created By</th>
                                            <th id="x.created-date" class="text-center sorting">Created On</th>
                                            <th id="x.update-by" class="text-center sorting">Updated By</th>
                                            <th id="x.update-date" class="text-center sorting">Updated On</th>
                                            <th class="text-center" width="115">Action</th>
                                            <input type="hidden" id="col" name="col" value="">
                                            <input type="hidden" id="ord" name="ord" value="desc">
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                            <div id="rows_count"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../../new_footer.php'); ?>

<script>
$(function () {

    const css = `
        .page-header-erp{background:#fff;border:1px solid #ddd;padding:14px 18px;margin:15px 0;box-shadow:0 1px 3px rgba(0,0,0,.05)}
        .page-title{margin:0;font-size:20px;font-weight:600;color:#263238}
        .page-title i{color:#e66526;margin-right:8px}

        .btn-orange{background:#e66526;border-color:#e66526;color:#fff}
        .btn-orange:hover,.btn-orange:focus{background:#cf541b;border-color:#cf541b;color:#fff}

        .action-btn{
            width:28px;height:28px;padding:0;margin-right:2px;
            border-radius:3px;display:inline-flex;
            align-items:center;justify-content:center;font-size:11px
        }

        .btn-view{background:#eef4ff;color:#246bce;border:1px solid #d6e4ff}
        .btn-edit{background:#fff4e8;color:#e66526;border:1px solid #f5d8bd}
        .btn-delete{background:#fdeeee;color:#d32f2f;border:1px solid #f5cccc}

        .btn-view:hover{background:#246bce;color:#fff}
        .btn-edit:hover{background:#e66526;color:#fff}
        .btn-delete:hover{background:#d32f2f;color:#fff}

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

        /**.table_column_filter */
        .table_column_filter .toggles input {
            margin: 0;
            margin-right: 10px;
        }

        .table_column_filter .toggles span {
            font-size: 12px;
        }

        /*Deenabandhu*/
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
            padding-bottom: 5px;
            padding-top: 5px;
            padding-right: 5px;
            padding-left: 5px;
            top: 26px;
        }

        .dropdown-filter-content div {
            margin-top: 5px;
            margin-left: 5px;
            margin-right: 5px;
            margin-bottom: 5px;
        }

        .dropdown-filter-content div.dropdown-filter-search {
            margin-bottom: 10px;
            margin-top: 10px;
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
            margin-right: 5px;
            margin-left: 5px;
            margin-top: 5px;
            margin-bottom: 5px;
            color: #000000;
        }

        .pagination>li {
            float: left;
            list-style-type: none;
            cursor: pointer;
        }

        @media (min-width: 320px) and (max-width: 480px) {
            #listing_tableID thead {
                position: sticky;
                top: 0px;
                z-index: 999;
                background: #f9f9f9;
            }

            .top-sec {
                margin-top: 30%;
            }
        }
    `;

    $("<style>", { text: css }).appendTo("head");

    $('#from_date').on('change', function () {
        var from = $(this).val();
        $('#to_date').attr('min', from);
        load_data('', 0);
    });

    $('#to_date').on('change', function () {
        var to = $(this).val();
        $('#from_date').attr('max', to);
        load_data('', 0);
    });

    $('#oucome_id, #created_by').on('change', function () {
        load_data('', 0);
    });

    $('#maxRows').on('change', function () {
        load_data('', 0);
    });

    var searchTimer;
    $('#search_input_all').on('keyup', function (e) {
        if (e.key === 'Enter') {
            clearTimeout(searchTimer);
            load_data('', 0);
            return;
        }
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () { load_data('', 0); }, 500);
    });

    $('[data-toggle="tooltip"]').tooltip();

    load_data();
});
</script>

<script>
$(document).ready(function () {
    let th = $('#mstrOutcomeTable th').map(function () {
        return $(this).text().trim();
    }).get();

    /* APPEND COLUMN NAMES */
    $('.table_column_filter .toggles').append(
        $.map(
            th,function (ele) {
                return `
                    <label>
                        <input type="checkbox" value="${ele}">
                        <span>${ele}</span>
                    </label>
                `;
            }
        ).join('')
    );
    function saveVisibleColumns() {
        let visible =
            $('.table_column_filter .toggles :checkbox:checked')
            .map(function () {return $(this).val();})
            .get();
        sessionStorage.setItem('visible_col',JSON.stringify(visible));
    }

    function applyColumnVisibility() {
        let savedColumns =
            JSON.parse(sessionStorage.getItem('visible_col') || 'null');

        if (!savedColumns) {
            $('.table_column_filter .toggles :checkbox')
                .prop('checked',true);
            return;
        }

        savedColumns = savedColumns.filter(col => col !== "all");

        let columns =$('#mstrOutcomeTable th')
            .map(function () {
                return $(this)
                    .text()
                    .trim();
            })
            .get();
        columns.forEach(function ( columnName,index) {
                let isVisible = savedColumns.includes(columnName);
                $('#mstrOutcomeTable td:nth-child(' + (index + 1) + '), #mstrOutcomeTable th:nth-child(' + (index + 1) +')' ).toggle( isVisible );
                $('.table_column_filter .toggles :checkbox[value="' + columnName + '"]').prop( 'checked', isVisible);
            }
        );
        $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', savedColumns.length === columns.length);
    }
    window.applyColumnVisibility = applyColumnVisibility;

    $('.table_column_filter .toggles')
        .on('change',':checkbox',function () {
                let value = this.value;
                let status = this.checked;
                if (value === 'all') {
                    $('#mstrOutcomeTable td, #mstrOutcomeTable th').toggle(status);
                    $('.table_column_filter .toggles :checkbox').prop('checked',status);
                } else {
                    let index = th.indexOf(value) + 1;
                    $('#mstrOutcomeTable td:nth-child(' + index + '), #mstrOutcomeTable th:nth-child(' + index + ')').toggle(status);
                    let allChecked = true;
                    $('.table_column_filter .toggles :checkbox')
                        .not('[value="all"]')
                        .each(function () {
                            if (!this.checked) {
                                allChecked = false;
                            }
                        });

                    $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked',allChecked);
                }
                saveVisibleColumns();
            }
        );
    applyColumnVisibility();

    $(".table_filtericon").on("click",function () {
            $(".table_column_filter").toggleClass("open");
        }
    );
});
</script>

<script>
$('#mstrOutcomeTable th.sorting').on("click", function () {
    var current_col = $('#col').val();
    var current_ord = $('#ord').val();
    var clicked_col = $(this).attr("id");

    if (current_col !== clicked_col) {
        $('#mstrOutcomeTable th').removeClass('desc asc');
        $(this).addClass('asc');
        $('#col').val(clicked_col);
        $('#ord').val('asc');
    } else {
        if (current_ord === 'asc') {
            $('#mstrOutcomeTable th').removeClass('desc asc');
            $(this).addClass('desc');
            $('#ord').val('desc');
        } else {
            $('#mstrOutcomeTable th').removeClass('desc asc');
            $(this).addClass('asc');
            $('#ord').val('asc');
        }
    }

    load_data(1, 0);
});
</script>

<script>
function load_data(current='', start='') {
    var maxRows = $('#maxRows').val() || 10;

    $.ajax({
        url: "master_outcome_manage.php",
        type: "POST",
        data: {
            action: "OutcomeList",
            page: current,
            start: start,
            limit: maxRows,
            from_date: $('#from_date').val(),
            to_date: $('#to_date').val(),
            oucome_id: $('#oucome_id').val(),
            created_by: $('#created_by').val(),
            searchall: $.trim($('#search_input_all').val()),
            col: $('#col').val(),
            ord: $('#ord').val()
        },
        beforeSend: function () {
            $('#mstrOutcomeTable tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        },
        success: function (response) {
            var obj = typeof response === 'string' ? JSON.parse(response) : response;
            $('#mstrOutcomeTable tbody').html(obj.tbl);
            $('#rows_count').html(obj.pgHtml);
            $('#all_tab').text(obj.total);
        },
        error: function (xhr) {
            $('#mstrOutcomeTable tbody').html('<tr><td colspan="5" style="color:red;"><center>Unable to load records</center></td></tr>');
        }
    });
}

function resetFilters() {
    $('#from_date, #to_date, #search_input_all').val('');
    $('#oucome_id, #created_by').val('').trigger('change.select2');
    $('#maxRows').val('10').trigger('change.select2');
    $('#col').val('');
    $('#ord').val('desc');
    $('#mstrOutcomeTable th').removeClass('desc asc');
    load_data(1, 0);
}

function navPage(current) {
    var maxRows = parseInt($('#maxRows').val() || 10);
    load_data(current, (current - 1) * maxRows);
}

</script>

<script>
function EditMasterOutcome(ocmast_id) {
    window.location.href = "master_outcome_add.php?mastocid=" + ocmast_id;
}

function download_excelpdf(option) {
    var params = new URLSearchParams();
    params.set('oucome_id', $('#oucome_id').val());
    params.set('created_by', $('#created_by').val());
    params.set('from_date', $('#from_date').val());
    params.set('to_date', $('#to_date').val());
    params.set('searchall', $.trim($('#search_input_all').val()));

    if (option == 1) {
        params.set('action', 'outcome_all');
        window.location.replace("master_outcome_all_pdf.php?" + params.toString());
    }
    if (option == 2) {
        params.set('action', 'outcome_all');
        window.location.replace("master_outcome_all_excel.php?" + params.toString());
    }
}
</script>