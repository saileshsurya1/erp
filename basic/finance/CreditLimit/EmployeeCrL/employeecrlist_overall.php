<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>My Credit Limit Overall: Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<?php
$status_list_query = mysqli_query($con, "SELECT COUNT(id) AS all_rows,
        COUNT(CASE WHEN apv_status = 1 THEN id END) AS approve_rows,
        COUNT(CASE WHEN apv_status in(0,2) THEN id END) AS pending_rows,
        COUNT(CASE WHEN apv_status = 4 THEN id END) AS hold_rows,
        COUNT(CASE WHEN apv_status = 3 THEN id END) AS recheck_rows,
        COUNT(CASE WHEN apv_status = 6 THEN id END) AS reject_rows
    FROM prj_credit_lmt_empl
    WHERE type = '1' AND created_by = '$sessionid'");

$status_list_result = mysqli_fetch_object($status_list_query);
?>
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <input type="hidden" name="pg_type" id="pg_type"
                                value="<?php echo $_GET['tab'];
                                        $tab = $_GET['tab']; ?>">
                            <ul class="nav nav-tabs">
                                <li class="<?php if ($tab == 'all' || $tab == '') echo 'active'; ?>">
                                    <a href="employeecrlist_overall.php?tab=all">All <span
                                            class="badge"><?= $status_list_result->all_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'approved') ? 'active' : '' ?>">
                                    <a href="employeecrlist_overall.php?tab=approved">Approved <span
                                            class="badge"><?= $status_list_result->approve_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'pending') ? 'active' : '' ?>">
                                    <a href="employeecrlist_overall.php?tab=pending">Pending <span
                                            class="badge"><?= $status_list_result->pending_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'hold') ? 'active' : '' ?>">
                                    <a href="employeecrlist_overall.php?tab=hold">Hold <span
                                            class="badge"><?= $status_list_result->hold_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'recheck') ? 'active' : '' ?>">
                                    <a href="employeecrlist_overall.php?tab=recheck">Recheck <span
                                            class="badge"><?= $status_list_result->recheck_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'reject') ? 'active' : '' ?>">
                                    <a href="employeecrlist_overall.php?tab=reject">Reject <span
                                            class="badge"><?= $status_list_result->reject_rows; ?></span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">My Credit Limit Overall</h5>
                            <marquee>
                                <p class="mb-0 text-danger">My Credit Limit Overall My Credit Limit Overall</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-5 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                                    title="Download PDF"><i class="fa-solid fa-file-pdf"
                                        style="color: #c12f2f;"></i></a>
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download All Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <?php if ($_SESSION['ERP_SESS_ID'] != '1025') { ?>
                                    <a href="credit_limit_req_emp_overall.php" class="btn btn-primary btn-xs fw-bolder">Raise Request(For Overall)</a><?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-2">
                        <div class="tab-content p-0">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading p-1">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="from_date" class="form-control"
                                                            id="from_date" title="From Date"
                                                            onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="to_date" class="form-control"
                                                            id="to_date" title="To Date" onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select id="requestNo" class="form-control select2"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Request No</option>
                                                            <?php
                                                            $reqno_query = mysqli_query($con, "SELECT req_no FROM `prj_credit_lmt_empl` WHERE type='1' AND `status`='1'");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
                                                                echo "<option value='" . $row->req_no . "'>" . $row->req_no . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select id="fsp" class="form-control select2"
                                                            onChange="load_data('', 0)">
                                                            <option value="">From Service Period</option>
                                                            <?php
                                                            $reqno_query = mysqli_query($con, "SELECT distinct(s_period) FROM `prj_credit_lmt_empl` WHERE type='1' AND `status`='1'");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
                                                                echo "<option value='" . $row->s_period . "'>" . $row->s_period . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select id="tsp" class="form-control select2"
                                                            onChange="load_data('', 0)">
                                                            <option value="">To Service Period</option>
                                                            <?php
                                                            $reqno_query = mysqli_query($con, "SELECT distinct(s_age) FROM `prj_credit_lmt_empl` WHERE type='1' AND `status`='1'");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
                                                                echo "<option value='" . $row->s_age . "'>" . $row->s_age . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select id="crdt_lmt" class="form-control select2"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Credit Limit</option>
                                                            <?php
                                                            $creditLimit_query = mysqli_query($con, "SELECT distinct crdt_amt_spcl FROM `prj_credit_lmt_empl` WHERE type='1' AND `status`='1'");
                                                            while ($row = mysqli_fetch_object($creditLimit_query)) {
                                                                echo "<option value='" . $row->crdt_amt_spcl . "'>" . $row->crdt_amt_spcl . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select id="created_by" class="form-control select2"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Created By</option>
                                                            <?php
                                                            $created_by_query = mysqli_query($con, "SELECT distinct created_by FROM `prj_credit_lmt_empl` WHERE `type`='1' AND `status`='1'");
                                                            while ($row = mysqli_fetch_object($created_by_query)) {
                                                                echo "<option value='" . $row->created_by . "'>" . getAllemployeedetails($con, $row->created_by) . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select class="form-control select2" id="status"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Status</option>
                                                            <option value="0">Pending</option>
                                                            <option value="1">Approved</option>
                                                            <option value="4">Hold</option>
                                                            <option value="3">Recheck</option>
                                                            <option value="6">Reject</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="text" id="search" placeholder="Search.." class="form-control" onkeyup="this.value = this.value.replace(/^\s+|\s+$/g, '')">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary" type="button"><i
                                                                    class="fa-duotone fa-magnifying-glass"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4"></div>
                                                <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                                    <div class="Form-group mb-1">
                                                        <select class="form-control" id="maxRows" name="maxRows" onchange="load_data()">
                                                            <option value="10" <?= ($_SESSION['pg_my'] == '10') ? 'selected' : '' ?>>10</option>
                                                            <option value="25" <?= ($_SESSION['pg_my'] == '25') ? 'selected' : '' ?>>25</option>
                                                            <option value="50" <?= ($_SESSION['pg_my'] == '50') ? 'selected' : '' ?>>50</option>
                                                            <option value="100" <?= ($_SESSION['pg_my'] == '100') ? 'selected' : '' ?>>100</option>
                                                            <option value="200" <?= ($_SESSION['pg_my'] == '200') ? 'selected' : '' ?>>200</option>
                                                            <option value="5000" <?= ($_SESSION['pg_my'] == '5000') ? 'selected' : '' ?>>Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-4 col-xs-5">
                                                    <div class="pull-right">
                                                        <a class="btn btn-bitbucket mr-2 pull-left"
                                                            onClick="window.location.reload();"><i
                                                                class="fa-duotone fa-arrows-rotate"></i></a>
                                                        <span class="pull-left table_filtericon"
                                                            style="width: fit-content; margin-left: auto; display: block;"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            <i class="fa fa-filter btn btn-success form-control"
                                                                aria-hidden="true"></i>
                                                        </span>
                                                        <div class="table_column_filter">
                                                            <div class="toggles">
                                                                <label>
                                                                    <input type="checkbox" value="all">
                                                                    <span>All</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="panel-body p-1">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover w-100"
                                            id="listing_tableID1">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th class="sorting" id="sl_no">Sl No</th>
                                                    <th class="text-center sorting" id="req_no">Request No</th>
                                                    <th class="text-center sorting" id="from_sp">From Service Period</th>
                                                    <th class="text-center sorting" id="to_sp">To Service Period</th>
                                                    <th class="text-center sorting" id="crdt_lmt">Credit Limit</th>
                                                    <th class="text-center sorting" id="crt_by">Created By</th>
                                                    <th class="text-center sorting" id="crt_on">Created On</th>
                                                    <th class="text-center sorting" id="stus">Status</th>
                                                    <th class="text-center sorting" id="stus_dtls">Status Details</th>
                                                    <th class="text-center sorting" id="stg_mrk">Stage Remark</th>
                                                    <th class="text-center sorting" id="oprtns">Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = "SELECT x.*, y1.fullname AS created_by_name FROM prj_credit_lmt_empl x INNER JOIN mstr_emp y1 ON x.created_by = y1.id WHERE x.status = '1' AND x.type = '1'";
                                                if ($tab == 'all' || $tab == '') {
                                                    $query .= " AND x.created_by = '$sessionid'";
                                                } else if ($tab == 'pending') {
                                                    $query .= " AND x.apv_status in (0,2) AND x.created_by = '$sessionid'";
                                                } else if ($tab == 'approved') {
                                                    $query .= " AND x.apv_status = '1' AND x.created_by = '$sessionid'";
                                                } else if ($tab == 'hold') {
                                                    $query .= " AND x.apv_status = '4' AND x.created_by = '$sessionid'";
                                                } else if ($tab == 'recheck') {
                                                    $query .= " AND x.apv_status = '3' AND x.created_by = '$sessionid'";
                                                } else if ($tab == 'reject') {
                                                    $query .= " AND x.apv_status = '6' AND x.created_by = '$sessionid'";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                        <div id="rows_count"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    // For Filtration Santosh 12/07/2025 
    // Start
    //GET ALL COLUMN NAMES
    let th = $('#listing_tableID1 th').map(function() {
        return $(this).text();
    }).get();
    // APPEND COLUMN NAMES TO FILTER
    $('.table_column_filter .toggles').append(
        $.map(th, function(ele) {
            return `<label>
                                <input type="checkbox" value="${ele}">
                                <span>${ele}</span>
                            </label>`;
        }).join('')
    );
    // CHECK ALL CHECKBOXES WHEN PAGE LOAD
    $('.table_column_filter .toggles :checkbox').prop('checked', true);
    let $form = $('.table_column_filter .toggles :checkbox');

    function toggleColumn(event) {
        let value = event.target.value;
        let status = event.target.checked;
        // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
        if (value == 'all') {
            if (status) {
                $('#listing_tableID1 td, #listing_tableID1 th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
                $('#listing_tableID1 td, #listing_tableID1 th').hide();
                $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('#listing_tableID1 td, #listing_tableID1 th').toggle(status);
        } else {
            $('#listing_tableID1 td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID1 th:nth-child(' + (th
                .indexOf(
                    value) + 1) + ')').toggle();
        }
    }
    $form.on('change', toggleColumn);
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    // End
    // For Date Santosh 29/07/2025
    $(function() {
        $('#from_date').on('change', function() {
            var from = $(this).val();
            $('#to_date').attr('min', from);
        });

        $('#to_date').on('change', function() {
            var to = $(this).val();
            $('#from_date').attr('max', to);
        });

        $('#search').on('keyup', function() {
            var search = $(this).val();
            if (search.length >= 3 || search.length == 0) {
                load_data('', 0);
            }
        });
    });
    // Global Query 
    var globalQuery = '';
    var page_name = '';

    function load_data(current, start) {
        sessionStorage.setItem("all_empcrloverall", current);
        var limit = $('#maxRows').val();
        var pageName = "Employee Credit Limit";
        page_name = pageName;
        var query = "<?php echo $query; ?>";

        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var req_no = $('#requestNo').val();
        var fsp = $('#fsp').val();
        var tsp = $('#tsp').val();
        var crdt_lmt = $('#crdt_lmt').val();
        var created_by = $('#created_by').val();
        var status = $('#status').val();
        var allsearch = $('#search').val();

        if (from_date !== '' && to_date !== '') {
            query += " AND DATE(x.`created_on`) BETWEEN '" + from_date + "' AND '" + to_date + "'";
        }
        if (req_no !== '') {
            query += " AND x.`req_no` = '" + req_no + "'";
        }
        if (fsp !== '') {
            query += " AND x.`s_period` = '" + fsp + "'";
        }
        if (tsp !== '') {
            query += " AND x.`s_age` = '" + tsp + "'";
        }
        if (crdt_lmt !== '') {
            query += " AND x.`crdt_amt_spcl` = '" + crdt_lmt + "'";
        }
        if (created_by !== '') {
            query += " AND x.`created_by` = '" + created_by + "'";
        }
        if (status !== '') {
            query += " AND x.`apv_status` = '" + status + "'";
        }
        if (allsearch !== '') {
            let date_seacrh = dateFunction(allsearch);

            query += " AND (" +
                "y1.`fullname` LIKE '%" + allsearch + "%' OR " +
                "x.`req_no` LIKE '%" + allsearch + "%' OR " +
                "x.`s_period` LIKE '%" + allsearch + "%' OR " +
                "x.`s_age` LIKE '%" + allsearch + "%' OR " +
                "x.crdt_amt_spcl LIKE '%" + allsearch + "%' OR " +
                "x.`created_on` LIKE '%" + date_seacrh + "%'" + ")";
        }

        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY `id` DESC";
        }

        if (field == 'sl_no') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'req_no') {
            query += " ORDER BY x.`req_no` ";
        }
        if (field == 'from_sp') {
            query += " ORDER BY x.`s_period` ";
        }
        if (field == 'to_sp') {
            query += " ORDER BY x.`s_age` ";
        }
        if (field == 'crdt_lmt') {
            query += " ORDER BY x.`crdt_amt_spcl`*1 ";
        }
        if (field == 'crt_by') {
            query += " ORDER BY y1.`fullname` ";
        }
        if (field == 'crt_on') {
            query += " ORDER BY x.`created_on` ";
        }
        if (field == 'type') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'stus') {
            query += " ORDER BY x.`apv_status` ";
        }
        if (field == 'stus_dtls') {
            query += " ORDER BY x.`stage_no` ";
        }
        if (field == 'stg_mrk') {
            query += " ORDER BY x.`req_no` ";
        }
        if (field == 'oprtns') {
            query += " ORDER BY x.`id` ";
        }

        query += sortby;
        globalQuery = query;
        // alert(query)
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/EmployeeCrL/get_employeecrl_overall_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pageName,
                start: start,
            },
            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        })
    }
    var curent = sessionStorage.getItem("all_empcrloverall");
    if (curent) {
        load_data(curent);
    } else {
        load_data();
    }
    // For Pagination Santosh 10/07/2025
    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $('#listing_tableID1 th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID1 th').removeClass('desc');
            $('#listing_tableID1 th').removeClass('asc');
            $(this).addClass('asc');

        } else {
            $('#listing_tableID1 th').removeClass('desc');
            $('#listing_tableID1 th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });

    var module = "Finance";
    var sub_module = "Credit Limit";
    var sub_sub_module = "Employee Credit Limit";
    var sub_sub_module2 = "Overall Credit Limit";
    var module_dtls = "finance/CreditLimit/EmployeeCrL/employeecrlist_overall.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";

    function downloadexcel() {
        var query = globalQuery;

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/EmployeeCrL/employeecrl_overall_excel.php",
            method: "POST",
            data: {
                query: query,
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'my_credit_limit_overall_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
        allActivity('Excel Data');
    }

    function downloadexcel_all() {
        var query = globalQuery;

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/EmployeeCrL/employeecrl_overall_all_excel.php",
            method: "POST",
            data: {
                query: query,
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'my_credit_limit_overall_allExcel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
        allActivity('All Excel Data');
    }

    function downloadpdf() {
        const query = globalQuery;
        const pageName = page_name;

        const $form = $('<form>', {
            action: 'employeecrl_overall_pdf.php',
            method: 'POST',
            target: '_blank'
        });

        $('<input>', {
            type: 'hidden',
            name: 'query',
            value: query
        }).appendTo($form);

        $('<input>', {
            type: 'hidden',
            name: 'pageName',
            value: pageName
        }).appendTo($form);

        $('body').append($form);
        $form.submit();
        $form.remove();
        allActivity('PDF Data');
    }

    function dateFunction(dateInput) {
        if (!/^\d{1,2}-\d{1,2}-\d{4}/.test(dateInput)) return dateInput;
        const [d, m, y, time = ''] = dateInput.replace(/\s+/, ' ').split(/[-\s]/);
        return `${y}-${m}-${d}${time ? ' ' + time : ''}`;
    }
    
    // AJAX function to all activity
    function allActivity(action) {
        $.ajax({
            url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
            method: 'POST',
            data: {
                module: module,
                sub_module: sub_module,
                sub_sub_module: sub_sub_module,
                sub_sub_module2: sub_sub_module2,
                sts_dtls: action,
                module_dtls: module_dtls,
                ip_address: ip_address,
                sessionid: sessionid
            },
            success: function(response) {
                console.log('All Activity:', response);
            },
            error: function(xhr, status, error) {
                console.error('Error in All Activity AJAX request:', error);
            }
        });
    }
</script>