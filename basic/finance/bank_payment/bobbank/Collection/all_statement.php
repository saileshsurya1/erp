<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');

// Load config.php first, then set the error log so all errors from this page are saved in mapping_error.log.
// require_once __DIR__ . '/Erro_Log/error_config.php';
// setErrorLog('mapping_error.log');

require_once('../../../../approvalmatrixfunction.php');
require_once('../../../../new_header.php');
include_once('functions.php');

$sessionid  = $_SESSION['ERP_SESS_ID'];
$tab        = $_POST['tab'] ?? 'all';

$status_list_query = mysqli_query($con, "SELECT COUNT(id) AS all_rows,
        COUNT(CASE WHEN apv_status = 1 THEN id END) AS approve_rows,
        COUNT(CASE WHEN apv_status = 4 THEN id END) AS hold_rows,
        COUNT(CASE WHEN apv_status = 3 THEN id END) AS recheck_rows,
        COUNT(CASE WHEN apv_status in(0,2) THEN id END) AS pending_rows,
        COUNT(CASE WHEN apv_status = 6 THEN id END) AS reject_rows
    FROM fin_coll_stmt_map");

$status_list_result = mysqli_fetch_object($status_list_query);

// for destroy sessions
if (!empty($_POST['reset'])) {
    unset($_SESSION['pg_all_collection_statement']);
    exit;
}
$dynamicData        = getDynamicBeneficiaryJoins($con);
$beneficiaryCaseSql = $dynamicData['beneficiaryCaseSql'];
$dynamicJoinSql     = $dynamicData['dynamicJoinSql'];
?>
<title>All Collection Statement : Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12 pull-left px-2">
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
                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1">All Collection Statements</h4>
                            <div class="marquee">
                                <p class="mb-0 text-danger">All Collection Statements All Collection Statements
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
                                                            $reqno_query = mysqli_query($con, "SELECT DISTINCT req_no FROM `fin_coll_stmt_map` ORDER BY id ASC");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
                                                                echo "<option value='" . $row->req_no . "'>" . $row->req_no . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="subtype" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select SubType</option>
                                                            <option value="1">Supplier</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="beneNm" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Beneficiary Name</option>
                                                            <?php
                                                            $subtypeBene_query = mysqli_query($con, "SELECT DISTINCT x.beneficiary_id, CASE $beneficiaryCaseSql ELSE '' END AS beneficiary_name FROM `fin_coll_stmt_map` x $dynamicJoinSql ORDER BY beneficiary_name ASC");
                                                            while ($row = mysqli_fetch_object($subtypeBene_query)) {
                                                                if (!empty($row->beneficiary_name)) {
                                                                    echo "<option value='" . $row->beneficiary_id . "'>" . htmlspecialchars($row->beneficiary_name) . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="accuntNum" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Account Number</option>
                                                            <?php
                                                            $account_num_query = mysqli_query($con, "SELECT DISTINCT account_num FROM `fin_coll_stmt_map` ORDER BY id ASC");
                                                            while ($row = mysqli_fetch_object($account_num_query)) {
                                                                echo "<option value='" . $row->account_num . "'>" . $row->account_num . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="Org" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Organisation</option>
                                                            <?php
                                                            $org_query = mysqli_query($con, "SELECT DISTINCT x.org_id, o.organisation FROM `fin_coll_stmt_map` x LEFT JOIN `prj_organisation` o ON o.id = x.org_id ORDER BY o.organisation ASC");
                                                            while ($row = mysqli_fetch_object($org_query)) {
                                                                echo "<option value='" . $row->org_id . "'>" . $row->organisation . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="Prj" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Project</option>
                                                            <?php
                                                            $prj_query = mysqli_query($con, "SELECT DISTINCT x.prj_id, p.pname FROM `fin_coll_stmt_map` x LEFT JOIN `prj_project` p ON p.id = x.prj_id ORDER BY p.pname ASC");
                                                            while ($row = mysqli_fetch_object($prj_query)) {
                                                                echo "<option value='" . $row->prj_id . "'>" . $row->pname . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="Subprj" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Sub Project</option>
                                                            <?php
                                                            $subprj_query = mysqli_query($con, "SELECT DISTINCT x.subprj_id, sp.spname FROM `fin_coll_stmt_map` x LEFT JOIN `prj_subproject` sp ON sp.id = x.subprj_id ORDER BY sp.spname ASC");
                                                            while ($row = mysqli_fetch_object($subprj_query)) {
                                                                echo "<option value='" . $row->subprj_id . "'>" . $row->spname . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="txnId" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Customer Reference No.</option>
                                                            <?php
                                                            $txn_id_query = mysqli_query($con, "SELECT DISTINCT txn_id FROM `fin_coll_stmt_map` ORDER BY txn_id ASC");
                                                            while ($row = mysqli_fetch_object($txn_id_query)) {
                                                                if (!empty($row->txn_id)) {
                                                                    echo "<option value='" . $row->txn_id . "'>" . $row->txn_id . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Cheque Number -->
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="chequeNo" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">-- Select Cheque No -- </option>
                                                            <?php
                                                            $chequeNo_qry = mysqli_query($con, "SELECT DISTINCT cheque_no FROM `fin_coll_stmt_map` ORDER BY cheque_no ASC");
                                                            while ($chequeNo = mysqli_fetch_object($chequeNo_qry)) {
                                                                echo '<option value="' . $chequeNo->cheque_no . '">' . $chequeNo->cheque_no . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Transaction Type -->
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="txnType" class="form-control select2 fields" onchange="load_data()">
                                                            <option value="">-- Transaction Type --</option>
                                                            <option value="Credit">Credit</option>
                                                            <option value="Debit">Debit</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="created_by" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Created By</option>
                                                            <?php
                                                            $createdby_query = mysqli_query($con, "SELECT DISTINCT created_by FROM `fin_coll_stmt_map` ORDER BY created_by ASC");
                                                            while ($row = mysqli_fetch_object($createdby_query)) {
                                                                echo "<option value='" . $row->created_by . "'>" . getAllemployeedetails($con, $row->created_by) . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="text" id="search" placeholder="Search.." class="form-control fields" onblur="load_data()">
                                                        <span class="input-group-btn">
                                                            <a class="btn btn-primary"><i
                                                                    class="fa-solid fa-magnifying-glass"></i>
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="Form-group mb-1">
                                                        <select class="form-control fields" id="maxRows" name="maxRows" onchange="load_data()">
                                                            <option value="10" <?= ($_SESSION['pg_all_collection_statement'] == '10') ? 'selected' : '' ?>>10</option>
                                                            <option value="25" <?= ($_SESSION['pg_all_collection_statement'] == '25') ? 'selected' : '' ?>>25</option>
                                                            <option value="50" <?= ($_SESSION['pg_all_collection_statement'] == '50') ? 'selected' : '' ?>>50</option>
                                                            <option value="100" <?= ($_SESSION['pg_all_collection_statement'] == '100') ? 'selected' : '' ?>>100</option>
                                                            <option value="200" <?= ($_SESSION['pg_all_collection_statement'] == '200') ? 'selected' : '' ?>>200</option>
                                                            <option value="5000" <?= ($_SESSION['pg_all_collection_statement'] == '5000') ? 'selected' : '' ?>>Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-4 col-sm-6 col-xs-6">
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
                                                    <th class="text-center">Sl No.</th>
                                                    <th class="text-center sorting" data-field="x.req_no">Request No.</th>
                                                    <th class="text-center sorting" data-field="z.subtypenm">SubType</th>
                                                    <th class="text-center sorting" data-field="beneficiary_name">Beneficiary Name</th>
                                                    <th class="text-center sorting" data-field="x.account_num">Account Number</th>
                                                    <th class="text-center sorting" data-field="o.organisation">Organisation</th>
                                                    <th class="text-center sorting" data-field="p.pname">Project</th>
                                                    <th class="text-center sorting" data-field="sp.spname">Sub-project</th>
                                                    <th class="text-center sorting" data-field="x.txn_date">Transaction Date</th>
                                                    <th class="text-center sorting" data-field="x.pstd_date">Payment Date</th>
                                                    <th class="text-center sorting" data-field="x.txn_desc">Narrative</th>
                                                    <th class="text-center sorting" data-field="x.txn_id">Customer Reference No.</th>
                                                    <th class="text-center sorting" data-field="x.cheque_no">Cheque No.</th>
                                                    <th class="text-center sorting" data-field="x.txn_type">Transaction Type</th>
                                                    <th class="text-center sorting" data-field="debit_amt">Debit</th>
                                                    <th class="text-center sorting" data-field="credit_amt">Credit</th>
                                                    <th class="text-center sorting" data-field="x.txn_balance">Running Balance</th>
                                                    <th class="text-center sorting" data-field="m.fullname">Created By</th>
                                                    <th class="text-center sorting" data-field="x.created_on">Created On</th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center">Status Details</th>
                                                    <th class="text-center">Stage Remark</th>
                                                    <th class="text-center">Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = "SELECT x.id, x.req_no, x.bnk_stmt_id, x.sub_type, x.beneficiary_id, x.account_num, CASE $beneficiaryCaseSql ELSE '' END AS beneficiary_name, x.txn_id, x.txn_date, x.pstd_date, x.txn_type, x.cheque_no, CASE WHEN UPPER(x.txn_type) = 'DEBIT' THEN txn_amt ELSE '0.00' END AS debit_amt, CASE WHEN UPPER(x.txn_type) = 'CREDIT' THEN txn_amt ELSE '0.00' END AS credit_amt, x.txn_balance, x.txn_desc, x.created_on, x.created_by, x.stage, x.apv_status, x.org_id, x.prj_id, x.subprj_id, x.type, m.fullname AS created_by_name, o.organisation, p.pname, sp.spname FROM `fin_coll_stmt_map` x $dynamicJoinSql LEFT JOIN `mstr_emp` m ON m.id = x.created_by LEFT JOIN `prj_organisation` o ON o.id = x.org_id LEFT JOIN `prj_project` p ON p.id = x.prj_id LEFT JOIN `prj_subproject` sp ON sp.id = x.subprj_id";
                                                $queries = [
                                                    'pending'  => " WHERE x.apv_status IN (0,2)",
                                                    'approved' => " WHERE x.apv_status = 1",
                                                    'hold'     => " WHERE x.apv_status = 4",
                                                    'recheck'  => " WHERE x.apv_status = 3",
                                                    'reject'   => " WHERE x.apv_status = 6"
                                                ];

                                                // status filter
                                                if ($tab == '' || $tab == 'all') {

                                                    $statusResult = mysqli_query($con, "SELECT DISTINCT apv_status FROM fin_coll_stmt_map");
                                                    $statusList = [];

                                                    while ($row = mysqli_fetch_object($statusResult)) {
                                                        $statusList[] = $row->apv_status;
                                                    }

                                                    if (!empty($statusList)) {
                                                        $inClause = "'" . implode("','", $statusList) . "'";
                                                        $query .= " WHERE x.apv_status IN ($inClause)";
                                                    }
                                                } elseif (isset($queries[$tab])) {
                                                    $query .= $queries[$tab];
                                                }

                                                ?>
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
<?php require_once('../../../../new_footer.php'); ?>
<script>
    logo_url = "<?php echo SITE_URL; ?>/basic/settings/images/logo2.png";

    // All Activity
    var sub_sub_module = "Mapping Statement";
    var sub_sub_module2 = "All Collection Statements";
    var module_dtls = "finance/bank_payment/bobbank/Collection/all_statement.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    var activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";

    $(document).ready(function() {
        $(".fields").each(function() {
            const id = $(this).attr('id');
            const tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
            const key = 'all_collection_statement_' + tab + '_' + id;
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
        var page_current = 'all_collection_statement_' + tab;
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
            const key = 'all_collection_statement_' + tab + '_' + id;

            if (val !== '') {
                sessionStorage.setItem(key, val);
            } else {
                sessionStorage.removeItem(key);
            }
        });
    });
</script>
<script src="<?php echo SITE_URL; ?>/basic/finance/bank_payment/bobbank/Collection/Common_JS/function.js"></script>
<script src="<?php echo SITE_URL; ?>/basic/finance/bank_payment/bobbank/Collection/Common_JS/filter.js"></script>
<script>
    // Global Query 
    var globalQuery = '';
    var pageName = 'All_Collection_Statement';

    function load_data(current, start) {
        var tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        var page_current = 'all_collection_statement_' + tab;
        sessionStorage.setItem(page_current, current);
        var limit = $('#maxRows').val();
        var query = "<?php echo $query; ?>";
        const beneficiaryCaseSql = "<?php echo $beneficiaryCaseSql; ?>";

        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var req_no = $('#requestNo').val();
        var subtype = $('#subtype').val();
        var bene_nm = $('#beneNm').val();
        var account_num = $('#accuntNum').val();
        var org_id = $('#Org').val();
        var prj_id = $('#Prj').val();
        var subprj_id = $('#Subprj').val();
        var txn_id = $('#txnId').val();
        var cheque_no = $('#chequeNo').val();
        var txn_type = $('#txnType').val();
        var created_by = $('#created_by').val();
        var search = $('#search').val().trim();

        if (from_date !== '' && to_date !== '') {
            query += ` AND DATE(x.txn_date) BETWEEN '${from_date}' AND '${to_date}'`;
        }

        query += addFilter('x.req_no', req_no);
        query += addFilter('x.sub_type', subtype);
        query += addFilter('x.beneficiary_id', bene_nm);
        query += addFilter('x.account_num', account_num);
        query += addFilter('x.org_id', org_id);
        query += addFilter('x.prj_id', prj_id);
        query += addFilter('x.subprj_id', subprj_id);
        query += addFilter('x.txn_id', txn_id);
        query += addFilter('x.cheque_no', cheque_no);
        query += addFilter('x.txn_type', txn_type);
        query += addFilter('x.created_by', created_by);

        if (search !== '') {
            query += ` AND (
                x.req_no LIKE '%${search}%'
                OR (CASE ${beneficiaryCaseSql} ELSE '' END) LIKE '%${search}%'
                OR x.account_num LIKE '%${search}%'
                OR o.organisation LIKE '%${search}%'
                OR p.pname LIKE '%${search}%'
                OR sp.spname LIKE '%${search}%'
                OR x.txn_date LIKE '%${search}%'
                OR x.pstd_date LIKE '%${search}%'
                OR x.txn_desc LIKE '%${search}%'
                OR x.txn_id LIKE '%${search}%'
                OR x.cheque_no LIKE '%${search}%'
                OR x.txn_type LIKE '%${search}%'
                OR x.txn_balance LIKE '%${search}%'
                OR x.created_on LIKE '%${search}%'
            )`;
        }

        var ascsortfield, ascsortfield, sortby, field = '';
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
        // console.log(query)
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/bobbank/Collection/get_statement.php",
            method: "POST",
            data: {
                query: query,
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
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);

                $('tbody').html(`
                <tr>
                    <td colspan="20" class="text-center text-danger">
                        Failed to load data.
                    </td>
                </tr>
            `);

            },

            complete: function() {
                // Always runs, success or error
                $('#preloader-background').remove();
            }
        })
    }

    const excel_url = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/bobbank/Collection/collection_statement_excel.php";
    const excel_name = 'all_collection_statement_excel_' + Date.now() + '.csv';
    const allExcel_name = 'all_collection_statement_allexcel_' + Date.now() + '.csv';
    const pdf_url = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/bobbank/Collection/collection_statement_pdf.php";
    const tab = '';
</script>