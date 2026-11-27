<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
include_once('functions.php');
$sessionid  = $_SESSION['ERP_SESS_ID'];
$tab        = $_POST['tab'] ?? 'all';
$status_list_query = mysqli_query($con, "SELECT COUNT(id) AS all_rows,
        COUNT(CASE WHEN apv_status = '1' THEN id END) AS approve_rows,
        COUNT(CASE WHEN apv_status = '4' THEN id END) AS hold_rows,
        COUNT(CASE WHEN apv_status = '3' THEN id END) AS recheck_rows,
        COUNT(CASE WHEN apv_status in('0','2') THEN id END) AS pending_rows,
        COUNT(CASE WHEN apv_status = '6' THEN id END) AS reject_rows
    FROM fin_coll_stmt_map
    WHERE created_by = '$sessionid'");

$status_list_result = mysqli_fetch_object($status_list_query);

// for destroy sessions
if (!empty($_POST['reset'])) {
    unset($_SESSION['pg_my_collection_statement']);
    exit;
}
?>
<title>My Collection Statement : Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-4 col-sm-12 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <li class="<?= ($tab == 'all' || $tab == '') ? 'active' : '' ?>">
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
                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1">My Collection Statement</h4>
                            <div class="marquee">
                                <p class="mb-0 text-danger">My Collection Statement My Collection Statement
                                </p>
                            </div>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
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
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="from_date" class="form-control fields"
                                                            id="from_date" title="From Date"
                                                            onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="to_date" class="form-control fields"
                                                            id="to_date" title="To Date" onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="requestNo" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Request No</option>
                                                            <?php
                                                            // $reqno_query = mysqli_query($con, "SELECT DISTINCT req_no FROM `fin_coll_stmt_map` where created_by = '$sessionid' ORDER BY id ASC");
                                                            // while ($row = mysqli_fetch_object($reqno_query)) {
                                                            //     echo "<option value='" . $row->req_no . "'>" . $row->req_no . "</option>";
                                                            // }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="subtype" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select SubType</option>
                                                            <?php
                                                            // $type_query = mysqli_query($con, "SELECT DISTINCT sub_type FROM `fin_coll_stmt_map` where created_by = '$sessionid' ORDER BY id ASC");
                                                            // while ($row = mysqli_fetch_object($type_query)) {
                                                            //     echo "<option value='" . $row->sub_type . "'>" . $row->sub_type . "</option>";
                                                            // }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="benenm" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Beneficiary Name</option>
                                                            <?php
                                                            // $subtypeBene_query = mysqli_query($con, "SELECT DISTINCT beneficiary_nm FROM `fin_coll_stmt_map` WHERE created_by = '$sessionid' ORDER BY beneficiary_nm ASC");
                                                            // while ($row = mysqli_fetch_object($subtypeBene_query)) {
                                                            //     if (!empty($row->beneficiary_nm)) {
                                                            //         echo "<option value='" . htmlspecialchars($row->beneficiary_nm) . "'>" . htmlspecialchars($row->beneficiary_nm) . "</option>";
                                                            //     }
                                                            // }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="accountNum" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Account Number</option>
                                                            <?php
                                                            // $accunt_query = mysqli_query($con, "SELECT DISTINCT x.acct_number_id , y.account_no FROM fin_coll_stmt_map x LEFT JOIN fin_beneficiary_accuntdtls y ON y.id = x.acct_number_id ORDER BY account_no");
                                                            // while ($row = mysqli_fetch_object($accunt_query)) {
                                                            //     if (!empty($row->account_no)) {
                                                            //         echo "<option value='" . $row->acct_number_id . "'>" . $row->account_no . "</option>";
                                                            //     }
                                                            // }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="amount" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Amount</option>
                                                            <?php
                                                            // $amount_query = mysqli_query($con, "SELECT DISTINCT amount FROM `fin_coll_stmt_map` WHERE created_by = '$sessionid' ORDER BY amount ASC");
                                                            // while ($row = mysqli_fetch_object($amount_query)) {
                                                            //     if (!empty($row->amount)) {
                                                            //         echo "<option value='" . $row->amount . "'>" . $row->amount . "</option>";
                                                            //     }
                                                            // }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="created_by" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Created By</option>
                                                            <?php
                                                            // $reqno_query = mysqli_query($con, "SELECT DISTINCT created_by FROM `fin_coll_stmt_map` where created_by = '$sessionid' ORDER BY created_by ASC");
                                                            // while ($row = mysqli_fetch_object($reqno_query)) {
                                                            //     echo "<option value='" . $row->created_by . "'>" . getAllemployeedetails($con, $row->created_by) . "</option>";
                                                            // }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="text" id="search" placeholder="Search.." class="form-control fields" onkeyup="load_data()">
                                                        <span class="input-group-btn">
                                                            <a class="btn btn-primary"><i
                                                                    class="fa-solid fa-magnifying-glass"></i>
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4"></div>
                                                <div class="col-lg-1 col-md-6 col-sm-6 col-xs-6">
                                                    <div class="Form-group mb-1">
                                                        <select class="form-control fields" id="maxRows" name="maxRows" onchange="load_data()">
                                                            <option value="10" <?= ($_SESSION['pg_my_collection_statement'] == '10') ? 'selected' : '' ?>>10</option>
                                                            <option value="25" <?= ($_SESSION['pg_my_collection_statement'] == '25') ? 'selected' : '' ?>>25</option>
                                                            <option value="50" <?= ($_SESSION['pg_my_collection_statement'] == '50') ? 'selected' : '' ?>>50</option>
                                                            <option value="100" <?= ($_SESSION['pg_my_collection_statement'] == '100') ? 'selected' : '' ?>>100</option>
                                                            <option value="200" <?= ($_SESSION['pg_my_collection_statement'] == '200') ? 'selected' : '' ?>>200</option>
                                                            <option value="5000" <?= ($_SESSION['pg_my_collection_statement'] == '5000') ? 'selected' : '' ?>>Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-6 col-sm-6 col-xs-6">
                                                    <div class="pull-right">
                                                        <a class="btn btn-bitbucket mr-2 pull-left" id="reset"><i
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
                                                    <th class="text-center sorting" id="sl_no">Sl No.</th>
                                                    <th class="text-center sorting" id="req_no">Request No.</th>
                                                    <th class="text-center sorting" id="sub_type">SubType</th>
                                                    <th class="text-center sorting" id="beneficiary_name">Beneficiary Name</th>
                                                    <th class="text-center sorting" id="account_num">Account Number</th>
                                                    <th class="text-center sorting" id="txn_date">Transaction Date</th>
                                                    <th class="text-center sorting" id="pstd_date">Payment Date</th>
                                                    <th class="text-center sorting" id="txn_desc">Narrative</th>
                                                    <th class="text-center sorting" id="txn_id">Customer Reference No.</th>
                                                    <th class="text-center sorting" id="cheque_no">Cheque No.</th>
                                                    <th class="text-center sorting" id="txn_type">Transaction Type</th>
                                                    <th class="text-center sorting" id="debit_amt">Debit</th>
                                                    <th class="text-center sorting" id="credit_amt">Credit</th>
                                                    <th class="text-center sorting" id="txn_balance">Running Balance</th>
                                                    <th class="text-center sorting" id="fullname">Created By</th>
                                                    <th class="text-center sorting" id="crtd_on">Created On</th>
                                                    <th class="text-center sorting" id="apv_status">Status</th>
                                                    <th class="text-center sorting" id="status_details">Status Details</th>
                                                    <th class="text-center sorting" id="stage_remark">Stage Remark</th>
                                                    <th class="text-center sorting" id="operations">Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // ====================== Get Subtype Column Names ==========================
                                                $subtypeResult = mysqli_query($con, "SELECT DISTINCT fgs.id, fgs.lnkwith, fgs.col_nm FROM fin_coll_stmt_map AS fcsm INNER JOIN fin_grouping_subtype AS fgs ON fgs.id = fcsm.sub_type");

                                                if (!$subtypeResult) {
                                                    die("Subtype query failed: " . mysqli_error($con));
                                                }

                                                // ========================= Dynamic JOINs ============================

                                                $dynamicJoins = [];
                                                $beneficiaryCases = [];

                                                while ($subtypeRow = mysqli_fetch_assoc($subtypeResult)) {

                                                    $subtypeId = (int)$subtypeRow['id'];

                                                    $tableName  = trim($subtypeRow['lnkwith']);
                                                    $columnName = trim($subtypeRow['col_nm']);

                                                    // Create a unique alias for every subtype
                                                    $tableAlias = "bene_" . $subtypeId;

                                                    // Dynamic JOIN
                                                    $dynamicJoins[] = "LEFT JOIN `$tableName` `$tableAlias` ON `$tableAlias`.`id` = x.`beneficiary_id`";

                                                    // Select beneficiary name according to subtype
                                                    $beneficiaryCases[] = "WHEN x.`sub_type` = '$subtypeId' THEN `$tableAlias`.`$columnName`";
                                                }
                                                $beneficiaryCaseSql = implode(' ', $beneficiaryCases);
                                                $dynamicJoinSql = implode(' ', $dynamicJoins);

                                                $query = "SELECT x.id, x.req_no, x.bnk_stmt_id, x.sub_type, z.subtypenm, x.beneficiary_id, x.account_num, CASE $beneficiaryCaseSql ELSE '' END AS beneficiary_name, x.txn_id, x.txn_date, x.pstd_date, x.txn_type, x.cheque_no, x.credit_amt, x.debit_amt, x.txn_balance, x.txn_desc, x.created_on, x.created_by, x.stage, x.apv_status, x.org_id, x.prj_id, x.subprj_id, x.type, m.fullname AS created_by_name FROM `fin_coll_stmt_map` x LEFT JOIN `fin_grouping_subtype` z ON z.id = x.sub_type $dynamicJoinSql LEFT JOIN `mstr_emp` m ON m.id = x.created_by WHERE x.created_by = '$sessionid'";

                                                $queries = [
                                                    'pending'  => " AND x.apv_status in ('0','2')",
                                                    'approved' => " AND x.apv_status = '1'",
                                                    'hold'     => " AND x.apv_status = '4'",
                                                    'recheck'  => " AND x.apv_status = '3'",
                                                    'reject'   => " AND x.apv_status = '6'"
                                                ];
                                                if (isset($queries[$tab])) {
                                                    $query .= $queries[$tab];
                                                } else {
                                                    $statusResult = mysqli_query($con, "SELECT DISTINCT apv_status FROM fin_coll_stmt_map");
                                                    $statusList = [];

                                                    while ($row = mysqli_fetch_object($statusResult)) {
                                                        $statusList[] = $row->apv_status;
                                                    }

                                                    if (!empty($statusList)) {
                                                        $inClause = "'" . implode("','", $statusList) . "'";
                                                        $query .= " AND x.apv_status IN ($inClause)";
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                        
                                    </div><div id="rows_count"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- Bulk Import -->
<div class="modal fade" id="exampleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-info bulk-head-color">
                <h5 class="modal-title">
                    <i class="fas fa-file-upload mr-2"></i> Bulk Import
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </h5>
            </div>

            <!-- Body -->
            <div class="modal-body">

                <form method="post" enctype="multipart/form-data">

                    <!-- File Upload -->
                    <div class="form-group">
                        <label for="bulk_excel"><b>Upload Bank Details</b></label>

                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="bulk_excel" accept=".xls">
                            <label class="custom-file-label" for="bulk_excel">Choose file...</label>
                        </div>

                        <!-- Error -->
                        <span class="text-danger d-none" id="bulkError_msg"></span>
                    </div>

                    <!-- Info Box -->
                    <div class="alert alert-info small">
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>Important:</strong><br>
                        • Only <b>.xls</b> files allowed<br>
                        • Follow the sample file format
                    </div>

                    <!-- Sample Download -->
                    <div class="mb-3 text-center">
                        <a href="virtual_account_bulk.xls" class="btn btn-link fw-bold">
                            ⬇ Download Sample Excel
                        </a>
                    </div>

                </form>
            </div>

            <!-- Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-dismiss="modal">
                    Cancel
                </button>

                <button type="button" class="btn btn-primary px-4" id="bulk_submit">
                    <i class="fas fa-upload mr-1"></i> Upload
                </button>
            </div>

        </div>
    </div>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    // All Activity
    var sub_sub_module2 = "My Virtual Account Addition";
    var module_dtls = "master_fin/virtual_account_addition/my_virtual_account.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    var activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";

    $(document).ready(function() {
        $(".fields").each(function() {
            const id = $(this).attr('id');
            const tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
            const key = 'my_collection_statement_' + tab + '_' + id;
            const storedVal = sessionStorage.getItem(key);
            if (storedVal) {
                if ($(this).hasClass('select2')) {
                    $(this).val(storedVal).trigger('change');
                } else {
                    $(this).val(storedVal);
                }
            }
        });
        var tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        var page_current = 'my_collection_statement_' + tab;
        var currentPage = sessionStorage.getItem(page_current) || 0;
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
            const key = 'my_collection_statement_' + tab + '_' + id;

            if (val !== '') {
                sessionStorage.setItem(key, val);
            } else {
                sessionStorage.removeItem(key);
            }
        });
    });
</script>
<!-- Load data -->
<script src="<?php echo SITE_URL; ?>/basic/finance/bank_payment/collection/Common_JS/function.js"></script>
<script>
    // Global Query 
    var globalQuery = '';
    var pageName = 'My_Collection_Statement';

    function load_data(current, start) {
        var tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        var page_current = 'my_collection_statement_' + tab;
        sessionStorage.setItem(page_current, current);
        var limit = $('#maxRows').val();
        var query = "<?php echo $query; ?>";

        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var req_no = $('#requestNo').val();
        var subtype = $('#subtype').val();
        var benenm = $('#benenm').val();
        var accountNum = $('#accountNum').val();
        var amount = $('#amount').val();
        var created_by = $('#created_by').val();
        var search = $('#search').val().trim();

        if (from_date !== '' && to_date !== '') {
            query += ` AND DATE(x.created_on) BETWEEN '${from_date}' AND '${to_date}'`;
        }

        query += addFilter('x.req_no', req_no);
        query += addFilter('x.subtype', subtype);
        query += addFilter('x.beneficiary_nm', benenm);
        query += addFilter('x.acct_number_id', accountNum);
        query += addFilter('x.amount', amount);
        query += addFilter('x.created_by', created_by);

        if (search !== '') {

            query += ` AND (x.req_no LIKE '%${search}%' OR y.account_no LIKE '%${search}%' OR x.beneficiary_nm LIKE '%${search}%' OR x.sub_type LIKE '%${search}%' OR x.amount LIKE '%${search}%' OR x.trans_type LIKE '%${search}%' OR m.fullname LIKE '%${search}%' OR DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%${search}%' OR DATE_FORMAT(x.created_on, '%d-%m-%Y') LIKE '%${search}%')`;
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
            sortby = " ORDER BY x.`id` DESC";
        }
        if (field) {
            query += sorting(field);
        }

        query += sortby;
        globalQuery = query;
        // console.log(query)
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/collection/get_statement.php",
            method: "POST",
            data: {
                query,
                page: current,
                limit: limit,
                pageName: pageName,
                start: start
            },
            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                if (
                    (typeof obj === 'object' && obj.status == 'session_expired') ||
                    (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
                ) {
                    window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                    return;
                }
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                applyColumnVisibility();
            }
        })
    }

    const excel_url = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/collection/collection_statement_excel.php";
    const excel_name = 'my_collection_statement' + '_excel_' + Date.now() + '.csv';
    const allExcel_name = 'my_collection_statement' + '_allexcel_' + Date.now() + '.csv';
    const pdf_url = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/collection/collection_statement_pdf.php";
    const tab = '';
</script>
<script src="<?php echo SITE_URL; ?>/basic/finance/bank_payment/collection/Common_JS/filter.js"></script>