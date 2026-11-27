<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');

$sessionid  = $_SESSION['ERP_SESS_ID'];
$tab        = $_POST['tab'] ?? 'all';

$status_list_query = mysqli_query($con, "SELECT COUNT(id) AS all_rows,
        COUNT(CASE WHEN apv_status = '1' THEN id END) AS approve_rows,
        COUNT(CASE WHEN apv_status = '4' THEN id END) AS hold_rows,
        COUNT(CASE WHEN apv_status = '3' THEN id END) AS recheck_rows,
        COUNT(CASE WHEN apv_status in('0','2') THEN id END) AS pending_rows,
        COUNT(CASE WHEN apv_status = '6' THEN id END) AS reject_rows
    FROM fin_optr_credit_limit");

$status_list_result = mysqli_fetch_object($status_list_query);

// for destroy sessions
if (!empty($_POST['reset'])) {
    unset($_SESSION['pg_all_bg']);
    exit;
}
?>
<title>All Credit Limit : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/security/bg/css/bg_style.css" rel="stylesheet">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                <h4 class="alert-success my-1 p-1 text-center"> <b>All Credit Limit</b>
                </h4>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-6 col-md-5 col-sm-12 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <li class="<?= ($tab == 'all') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('all')">
                                        All <span class="badge"><?= $status_list_result->all_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'pending') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('pending')">
                                        Pending <span class="badge"><?= $status_list_result->pending_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'approved') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('approved')">
                                        Approved <span class="badge"><?= $status_list_result->approve_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'hold') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('hold')">
                                        Hold <span class="badge"><?= $status_list_result->hold_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'recheck') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('recheck')">
                                        Recheck <span class="badge"><?= $status_list_result->recheck_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'reject') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('reject')">
                                        Reject <span class="badge"><?= $status_list_result->reject_rows; ?></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class=" col-lg-6 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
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
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-2">
                        <div class="tab-content p-0">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading p-1">
                                    <div class="row">
                                        <div class="form-row">
                                            <!-- From Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <input type="date" id="from_date" class="form-control fields" title="From Date" onkeydown="return false" onpaste="return false" onchange="load_data('', 0)">
                                                </div>
                                            </div>

                                            <!-- To Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <input type="date" id="to_date" class="form-control fields" title="To Date" onkeydown="return false" onpaste="return false" onchange="load_data('', 0)">
                                                </div>
                                            </div>

                                            <!-- Operator Name -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2 fields" id="req_no" onchange="load_data('', 0)">
                                                        <option value="">Select Request Number</option>
                                                        <?php
                                                        $fetchemp = mysqli_query($con, "SELECT DISTINCT req_no FROM fin_optr_credit_limit ORDER BY req_no");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->req_no; ?>"><?php echo $fetchemprs->req_no; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Operator Name -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2 fields" id="optr_id" onchange="load_data('', 0)">
                                                        <option value="">Select Operator</option>
                                                        <?php
                                                        $fetchemp = mysqli_query($con, "SELECT DISTINCT optr_id, optr_nm FROM fin_optr_credit_limit ORDER BY optr_nm");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->optr_id; ?>"><?php echo $fetchemprs->optr_nm; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Organisation -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select name="org_id" class="form-control select2 fields" id="org_id" onchange="load_data('', 0)">
                                                        <option value="">Select Organisation</option>
                                                        <?php
                                                        $fetchemp = mysqli_query($con, "SELECT DISTINCT f.org_id, m.organisation FROM fin_optr_credit_limit AS f INNER JOIN prj_organisation AS m ON f.org_id = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->org_id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Project -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select name="prj_id" class="form-control select2 fields" id="prj_id" onchange="load_data('', 0)">
                                                        <option value="">Select Project</option>
                                                        <?php
                                                        $fetchemp = mysqli_query($con, "SELECT DISTINCT f.prj_id, m.pname FROM fin_optr_credit_limit AS f INNER JOIN prj_project AS m ON f.prj_id = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->prj_id; ?>"><?php echo $fetchemprs->pname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Subproject -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select name="subprj_id" class="form-control select2 fields" id="subprj_id" onchange="load_data('', 0)">
                                                        <option value="">Select Subproject</option>
                                                        <?php
                                                        $fetchemp = mysqli_query($con, "SELECT DISTINCT f.subprj_id, m.spname FROM fin_optr_credit_limit AS f INNER JOIN prj_subproject AS m ON f.subprj_id = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->subprj_id; ?>"><?php echo $fetchemprs->spname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Amount -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select name="amount" class="form-control select2 fields" id="amount" onchange="load_data('', 0)">
                                                        <option value="">Select Amount</option>
                                                        <?php
                                                        $fetchemp = mysqli_query($con, "SELECT DISTINCT amount FROM fin_optr_credit_limit ORDER BY amount");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->amount; ?>"><?php echo $fetchemprs->amount; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Created By -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2 fields" id="created_by" onchange="load_data('', 0)">
                                                        <option value="">Select Created By</option>
                                                        <?php
                                                        echo getallEmployeeselectOption($con); 
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Search -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group input-group mb-1">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control fields" placeholder="Search.." onblur="load_data('', 0)">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="button" onclick="load_data('', 0)">
                                                            <i class="fa-solid fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Records Per Page -->
                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select class="form-control fields select2" name="state" id="maxRows" onchange="load_data()">
                                                        <option value="10" <?php if (($_SESSION['pg_my_ocl'] ?? '') == '10') echo "selected"; ?>>10</option>
                                                        <option value="25" <?php if (($_SESSION['pg_my_ocl'] ?? '') == '25') echo "selected"; ?>>25</option>
                                                        <option value="50" <?php if (($_SESSION['pg_my_ocl'] ?? '') == '50') echo "selected"; ?>>50</option>
                                                        <option value="100" <?php if (($_SESSION['pg_my_ocl'] ?? '') == '100') echo "selected"; ?>>100</option>
                                                        <option value="200" <?php if (($_SESSION['pg_my_ocl'] ?? '') == '200') echo "selected"; ?>>200</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Reset and Column Filter -->
                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-6">
                                                <div class="pull-right">
                                                    <a class="btn btn-bitbucket mr-2 pull-left" id="reset">
                                                        <i class="fa-duotone fa-arrows-rotate"></i>
                                                    </a>
                                                    <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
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
                                    </div>
                                </div>
                                <div class="panel-body p-1">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id='listing_tableID1'>
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th class="text-center">Sl No.</th>
                                                    <th class="text-center sorting" data-field="req_no">Request No.</th>
                                                    <th class="text-center sorting" data-field="optr_nm">Operator Name</th>
                                                    <th class="text-center sorting" data-field="orgn">Organisation</th>
                                                    <th class="text-center sorting" data-field="pname">Project</th>
                                                    <th class="text-center sorting" data-field="spname">Sub Project</th>
                                                    <th class="text-center sorting" data-field="from_date">From Date</th>
                                                    <th class="text-center sorting" data-field="to_date">To Date</th>
                                                    <th class="text-center sorting" data-field="amount">Amount</th>
                                                    <th class="text-center sorting" data-field="created_by_nm">Created By</th>
                                                    <th class="text-center sorting" data-field="created_on">Created On</th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center">Status Details</th>
                                                    <?php
                                                    $histrytable   = "fin_optr_credit_limit_history";
                                                    $history_stage = "stage";
                                                    echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
                                                    ?>
                                                    <th class="text-center">Stage Remark</th>
                                                    <th class="text-center">Operations</th>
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
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    let logo_url = "<?php echo SITE_URL; ?>/basic/settings/images/logo2.png";

    // All Activity
    let sub_sub_module = "Operator Credit Limit";
    let sub_sub_module2 = "All Credit Limit";
    let module_dtls = "finance/CreditLimit/operator_credit_limit/all_credit_limit.php";
    let sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    let ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    let activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";


    $(document).ready(function() {
        $(".fields").each(function() {
            const id = $(this).attr('id');
            const tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
            const key = 'all_bg_' + tab + '_' + id;
            const storedVal = sessionStorage.getItem(key);
            if (storedVal) {
                if ($(this).hasClass('select2')) {
                    $(this).val(storedVal).trigger('change');
                } else {
                    $(this).val(storedVal);
                }
            }
        });
        let tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        let page_current = 'all_bg_' + tab;
        let currentPage = sessionStorage.getItem(page_current) || 0;
        load_data(currentPage, 0);


        $('#from_date').on('change', function() {
            $('#to_date').attr('min', $(this).val());
        });
        $('#to_date').on('change', function() {
            $('#from_date').attr('max', $(this).val());
        });
        $(".fields").on('change keyup', function() {
            const id = $(this).attr('id');
            const val = $(this).val();
            const tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
            const key = 'all_bg_' + tab + '_' + id;

            if (val !== '') {
                sessionStorage.setItem(key, val);
            } else {
                sessionStorage.removeItem(key);
            }
        });
    });
</script>
<script src="<?php echo SITE_URL; ?>/basic/finance/security/bg/js/functions.js"></script>
<script src="<?php echo SITE_URL; ?>/basic/finance/security/bg/js/filter.js"></script>
<script>
    // Global Query 
    let tab = '';
    let globalQuery = '';
    let pageName = 'All_Credit_Limit';

    function load_data(current, start) {
        tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        let page_current = 'all_ocl_' + tab;
        sessionStorage.setItem(page_current, current);
        let limit = $('#maxRows').val();
        let query = "";

        let from_date = $('#from_date').val();
        let to_date = $('#to_date').val();
        let req_no = $('#req_no').val();
        let optr_id = $('#optr_id').val();
        let org_id = $('#org_id').val();
        let prj_id = $('#prj_id').val();
        let subprj_id = $('#subprj_id').val();
        let amount = $('#amount').val();
        let created_by = $('#created_by').val();
        let altbsurch = $('#altbsurch').val().trim();

        if (from_date !== '' && to_date !== '') {
            query += ` AND DATE(x.created_on) >= '${from_date}' AND DATE(x.created_on) <= '${to_date}'`;
        } else if (from_date !== '') {
            query += ` AND DATE(x.created_on) >= '${from_date}'`;
        } else if (to_date !== '') {
            query += ` AND DATE(x.created_on) <= '${to_date}'`;
        }

        query += addFilter('x.req_no', req_no);
        query += addFilter('x.optr_id', optr_id);
        query += addFilter('x.org_id', org_id);
        query += addFilter('x.prj_id', prj_id);
        query += addFilter('x.subprj_id', subprj_id);
        query += addFilter('x.amount', amount);
        query += addFilter('x.created_by', created_by);

        if (altbsurch !== '') {
            query += ` AND (
                x.req_no LIKE '${altbsurch}%'
                OR x.optr_nm LIKE '${altbsurch}%'
                OR x.amount LIKE '${altbsurch}%'
                OR DATE_FORMAT(x.from_date, '%d-%m-%Y') LIKE '${altbsurch}%'
                OR DATE_FORMAT(x.to_date, '%d-%m-%Y') LIKE '${altbsurch}%'
                OR x.amount LIKE '${altbsurch}%'
                OR DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '${altbsurch}%'
                OR x.orgn LIKE '${altbsurch}%'
                OR x.pname LIKE '${altbsurch}%'
                OR x.spname LIKE '${altbsurch}%'
                OR x.created_by_nm LIKE '${altbsurch}%'
            )`;
        }

        let ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").data('field');
        descsortfield = $(".desc").data('field');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY x.`id` DESC";
        }

        if (field) {
            query += sorting(field);
        }

        query += sortby;
        globalQuery = query;

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/operator_credit_limit/ajax/ocl_list_ajax.php",
            method: "POST",
            data: {
                query: query,
                tab: tab,
                page: current,
                limit: limit,
                pageName: pageName,
                start: start
            },
            beforeSend: function() {
                showBGSkeleton(limit, 17);
            },
            success: function(data) {
                let obj = typeof data === 'string' ? JSON.parse(data) : data;
                if (obj.status == 'session_expired') {
                    window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                    return;
                }
                let rows = '';

                if (obj.tbl.length > 0) {
                    obj.tbl.forEach((row, index) => {
                        rows += `<tr>
                                    <td class="text-center">${index + 1}</td>
                                    <td class="text-center">${row.req_no ?? 'Not Available'}</td>
                                    <td class="text-center">${row.optr_nm ?? 'Not Available'}</td>
                                    <td class="text-center">${row.orgn ?? 'Not Available'}</td>
                                    <td class="text-center">${row.pname ?? 'Not Available'}</td>
                                    <td class="text-center">${row.spname ?? 'Not Available'}</td>
                                    <td>${row.from_date ?? ''}</td>
                                    <td>${row.to_date ?? ''}</td>
                                    <td class="text-center">${row.amount ?? 'Not Available'}</td>
                                    <td class="text-center">${row.raiser ?? ''}</td>
                                    <td class="text-center">${row.created_on ?? 'Not Available'}</td>
                                    <td class="text-center">
                                        <span class="badgepending" style="${row.style} padding:3px; display:inline-block;">
                                            ${row.status}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span style="${row.stage_clr}">${row.data}</span>
                                    </td>
                                    ${row.delay_td ?? ''}
                                    <td><span style="color:red;">${row.stg_remark ?? ''}</span></td>
                                    <td class="text-center">
                                        <a href="credit_limit_view.php?id=${encodeURIComponent(row.id)}&pageName=${encodeURIComponent(pageName)}&tab=${encodeURIComponent(tab)}" class="btn btn-success btn-xs mb-1 mr-1">
                                            <i class="fa-solid fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>`;
                    });
                } else {
                    rows = `<tr>
                                        <td colspan="17" class="text-center" style="color: red;">No Records Found</td>
                                    </tr>`;
                }
                $('tbody').html(rows);
                $('#rows_count').html(obj.pgHtml);
                applyColumnVisibility();
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);

                $('tbody').html(`
                <tr>
                    <td colspan="17" class="text-center text-danger">
                        Failed to load data.
                    </td>
                </tr>
            `);
            },
            complete: function() {
                $('#preloader-background').remove();
            }
        });
    }

    const excel_url = "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/operator_credit_limit/ajax/ocl_excel_allexcel_ajax.php";
    const excel_name = 'all_ocl_excel_' + Date.now() + '.csv';
    const allExcel_name = 'all_ocl_allexcel_' + Date.now() + '.csv';
    const pdf_url = "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/operator_credit_limit/ajax/ocl_pdf_ajax.php";
</script>