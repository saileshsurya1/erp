<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
$sessionid  = $_SESSION['ERP_SESS_ID'];
// ========================================
// Pending Count
// ========================================
$table             = 'fin_coll_stmt_map'; //main table name
$field             = 'apv_status'; //main table status name
$field2            = 'stage'; //main stage number name
$menuid            =  getMenuById($con, "finance/bank_payment/statement_mapping/pending_statement.php"); //menu id
$sub_prjvar        = 'subprj_id'; //sub project
$crt_empid         = 'created_by'; //created by
$historytable      = 'fin_coll_stmt_map_hstry'; //history table
$typefield         = 'type';
$dtlstable         = $historytable; // history table name
$dtlsrefidcol      = 'parent_id'; // history table parent id
$dtlsapprovercol   = 'approve_by'; //approver id column name
$dtlsstatuscol     = 'hstry_status'; // status column name from history table
$tblid             = 'id'; // primary key name of main table
$amntfield         = 'amount'; //amount column name in main table
$stageColNmHistory = 'hstry_stage'; //history table stage column name
$org               = 'org_id'; //organissation
$group_id_name     = 'group_id'; //group id column name in history table

$pending      = gettotal_pendingcount($con, $table, $field, $field2, $menuid_1, $sub_prjvar, $crt_empid, $historytable, $typefield, '1', $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org, $group_id_name);
$pendingcount = $pending[0];

// ====================================
// Hold Recheck Count
// ====================================
// $status_list_query = mysqli_query($con, "SELECT COUNT(CASE WHEN x.apv_status = '4' and z.hstry_status='4' THEN x.id END) AS hold_rows,
//         COUNT(CASE WHEN x.apv_status = '3' and z.hstry_status='3' THEN x.id END) AS recheck_rows FROM fin_coll_stmt_map x inner join fin_coll_stmt_map_hstry z on (x.id = z.parent_id AND x.stage = z.hstry_stage) WHERE z.approve_by = '$sessionid'");
// $status_list_result = mysqli_fetch_object($status_list_query);
$status_list_query = mysqli_query($con, "SELECT COUNT(id) AS all_rows,
        COUNT(CASE WHEN apv_status = '1' THEN id END) AS approve_rows,
        COUNT(CASE WHEN apv_status = '4' THEN id END) AS hold_rows,
        COUNT(CASE WHEN apv_status = '3' THEN id END) AS recheck_rows,
        COUNT(CASE WHEN apv_status in('0','2') THEN id END) AS pending_rows,
        COUNT(CASE WHEN apv_status = '6' THEN id END) AS reject_rows
    FROM fin_coll_stmt_map
    WHERE created_by = '$sessionid'");

$status_list_result = mysqli_fetch_object($status_list_query);

// ========================================
// Tab
// ========================================
$tab = $_POST['tab'] ?? 'pending';
?>
<title>Pending Collection Statement : Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <li class="<?= ($tab == 'pending') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('pending')">
                                        Pending <span class="badge"><?= $status_list_result->pending_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'hold') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('hold')">
                                        Hold <span class="badge"><?php echo $status_list_result->hold_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'recheck') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('recheck')">
                                        Recheck <span class="badge"><?php echo $status_list_result->recheck_rows; ?></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">Pending Collection Statement</h4>
                            <div class="marquee">
                                <p class="mb-0 text-danger">Pending Collection Statement Pending Collection Statement</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <!-- <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                                    title="Download PDF"><i class="fa-solid fa-file-pdf"
                                        style="color: #c12f2f;"></i></a>
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download All Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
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
                                                            $reqno_query = mysqli_query($con, "SELECT DISTINCT req_no FROM `fin_coll_stmt_map` where created_by = '$sessionid' ORDER BY id ASC");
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
                                                            <?php
                                                            $sub_type_query = mysqli_query($con,"SELECT DISTINCT  x.sub_type, y.subtypenm FROM fin_coll_stmt_map x LEFT JOIN fin_grouping_subtype y ON y.id = x.sub_type WHERE x.created_by = '$sessionid' ORDER BY y.subtypenm ASC");
                                                            while ($row = mysqli_fetch_object($sub_type_query)) {
                                                                echo '<option value="' . htmlspecialchars($row->sub_type) . '">'
                                                                    . htmlspecialchars($row->subtypenm)
                                                                    . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <!-- <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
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
                                                </div> -->
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="accountNum" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Account Number</option>
                                                            <?php
                                                            $bf_account_num_query = mysqli_query($con, "SELECT DISTINCT bf_account_num FROM `fin_coll_stmt_map` where created_by = '$sessionid' ORDER BY id ASC");
                                                            while ($row = mysqli_fetch_object($bf_account_num_query)) {
                                                                echo "<option value='" . $row->bf_account_num . "'>" . $row->bf_account_num . "</option>";
                                                            }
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
                                                            $amount_query = mysqli_query($con, "SELECT DISTINCT txn_amt FROM `fin_coll_stmt_map` WHERE created_by = '$sessionid' ORDER BY txn_amt ASC");
                                                            while ($row = mysqli_fetch_object($amount_query)) {
                                                                if (!empty($row->txn_amt)) {
                                                                    echo "<option value='" . $row->txn_amt . "'>" . $row->txn_amt . "</option>";
                                                                }
                                                            }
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
                                                            $reqno_query = mysqli_query($con, "SELECT DISTINCT created_by FROM `fin_coll_stmt_map` where created_by = '$sessionid' ORDER BY created_by ASC");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
                                                                echo "<option value='" . $row->created_by . "'>" . getAllemployeedetails($con, $row->created_by) . "</option>";
                                                            }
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
                                                            <option value="10" <?= ($_SESSION['pg_pending_collection_statement'] == '10') ? 'selected' : '' ?>>10</option>
                                                            <option value="25" <?= ($_SESSION['pg_pending_collection_statement'] == '25') ? 'selected' : '' ?>>25</option>
                                                            <option value="50" <?= ($_SESSION['pg_pending_collection_statement'] == '50') ? 'selected' : '' ?>>50</option>
                                                            <option value="100" <?= ($_SESSION['pg_pending_collection_statement'] == '100') ? 'selected' : '' ?>>100</option>
                                                            <option value="200" <?= ($_SESSION['pg_pending_collection_statement'] == '200') ? 'selected' : '' ?>>200</option>
                                                            <option value="5000" <?= ($_SESSION['pg_pending_collection_statement'] == '5000') ? 'selected' : '' ?>>Show ALL Rows</option>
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
                                                    <th class="text-center sorting" id="org">Organisation</th>
                                                    <th class="text-center sorting" id="prj">Project</th>
                                                    <th class="text-center sorting" id="subprj">Sub-project</th>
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

                                                $query = "SELECT x.id, x.req_no, x.bnk_stmt_id, x.sub_type, y.subtypenm, x.beneficiary_id, x.account_num, CASE $beneficiaryCaseSql ELSE '' END AS beneficiary_name, x.txn_id, x.txn_date, x.pstd_date, x.txn_type, x.cheque_no, CASE WHEN UPPER(x.txn_type) = 'DEBIT' THEN txn_amt ELSE '0.00' END AS debit_amt, CASE WHEN UPPER(x.txn_type) = 'CREDIT' THEN txn_amt ELSE '0.00' END AS credit_amt, x.txn_balance, x.txn_desc, x.created_on, x.created_by, x.stage, x.apv_status, x.org_id, x.prj_id, x.subprj_id, x.type, m.fullname AS created_by_name, o.organisation, p.pname, sp.spname FROM `fin_coll_stmt_map` x LEFT JOIN `fin_grouping_subtype` y ON y.id = x.sub_type $dynamicJoinSql LEFT JOIN `mstr_emp` m ON m.id = x.created_by LEFT JOIN `prj_organisation` o ON o.id = x.org_id LEFT JOIN `prj_project` p ON p.id = x.prj_id LEFT JOIN `prj_subproject` sp ON sp.id = x.subprj_id";

                                                // $query = "SELECT x.id, x.req_no, x.bnk_stmt_id, x.sub_type, x.beneficiary_id, x.account_num, x.txn_id, x.txn_date, x.pstd_date, x.txn_type, x.cheque_no, CASE WHEN UPPER(x.txn_type) = 'DEBIT' THEN txn_amt ELSE '0.00' END AS debit_amt, CASE WHEN UPPER(x.txn_type) = 'CREDIT' THEN txn_amt ELSE '0.00' END AS credit_amt, x.txn_balance, x.txn_desc, x.created_on, x.created_by, x.stage, x.apv_status, x.org_id, x.prj_id, x.subprj_id, x.type, m.fullname AS created_by_name, o.organisation, p.pname, sp.spname FROM `fin_coll_stmt_map` x $dynamicJoinSql LEFT JOIN `mstr_emp` m ON m.id = x.created_by LEFT JOIN `prj_organisation` o ON o.id = x.org_id LEFT JOIN `prj_project` p ON p.id = x.prj_id LEFT JOIN `prj_subproject` sp ON sp.id = x.subprj_id WHERE x.created_by = '$sessionid'";



                                                $queries = [
                                                    'pending'         => " WHERE x.apv_status IN ('0', '2') AND x.type = '1'",
                                                    'hold'    => " INNER JOIN fin_coll_stmt_map_hstry z ON (x.id = z.parent_id AND x.stage = z.hstry_stage) WHERE x.apv_status = '4' AND z.hstry_status = '4' AND z.approve_by = '$sessionid'",
                                                    'recheck' => " INNER JOIN fin_coll_stmt_map_hstry z ON (x.id = z.parent_id AND x.stage = z.hstry_stage) WHERE x.apv_status = '3' AND z.hstry_status = '3' AND z.approve_by = '$sessionid'"
                                                ];
                                                if (isset($queries[$tab])) {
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
<?php require_once('../../../new_footer.php'); ?>
<!-- Filtration -->
<script>
    // All Activity
    var sub_sub_module2 = "Pending Collection Statement";
    var module_dtls = "finance/bank_payment/statement_mapping/pending_statement.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    var activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";

    $(document).ready(function() {
        $(".fields").each(function() {
            const id = $(this).attr('id');
            const tab = '<?= ($tab == '') ? 'pending' : $tab; ?>';
            const key = 'pending_collection_statement_' + tab + '_' + id;
            const storedVal = sessionStorage.getItem(key);
            if (storedVal) {
                if ($(this).hasClass('select2')) {
                    $(this).val(storedVal).trigger('change');
                } else {
                    $(this).val(storedVal);
                }
            }
        });
        var tab = '<?= ($tab == '') ? 'pending' : $tab; ?>';
        var page_current = 'pending_collection_statement_' + tab;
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
            const tab = '<?= ($tab == '') ? 'pending' : $tab; ?>';
            const key = 'pending_collection_statement_' + tab + '_' + id;

            if (val !== '') {
                sessionStorage.setItem(key, val);
            } else {
                sessionStorage.removeItem(key);
            }
        });
    });
</script>
<!-- Load Data -->
<script src="<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/Common_JS/function.js"></script>
<script>
    // Global Query 
    var globalQuery = '';
    var pageName = 'Pending_Collection_Statement';

    function load_data(current, start) {
        var tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        var page_current = 'pending_collection_statement_' + tab;
        sessionStorage.setItem(page_current, current);
        var limit = $('#maxRows').val();
        var query = "<?php echo $query; ?>";

        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var req_no = $('#requestNo').val();
        var subtype = $('#subtype').val();
        // var benenm = $('#benenm').val();
        var accountNum = $('#accountNum').val();
        var amount = $('#amount').val();
        var created_by = $('#created_by').val();
        var search = $('#search').val().trim();

        if (from_date !== '' && to_date !== '') {
            query += ` AND DATE(x.created_on) BETWEEN '${from_date}' AND '${to_date}'`;
        }

        query += addFilter('x.req_no', req_no);
        query += addFilter('x.sub_type', subtype);
        // query += addFilter('x.beneficiary_nm', benenm);
        query += addFilter('x.account_num', accountNum);
        query += addFilter('x.txn_amt', amount);
        query += addFilter('x.created_by', created_by);
        if (search !== '') {
            var safeSearch = search.replace(/'/g, "\\'");
            query += ` AND ( x.req_no LIKE '%${safeSearch}%' OR y.subtypenm LIKE '%${safeSearch}%' OR x.sub_type LIKE '%${safeSearch}%' OR x.account_num LIKE '%${safeSearch}%' OR x.txn_id LIKE '%${safeSearch}%' OR x.cheque_no LIKE '%${safeSearch}%' OR x.txn_type LIKE '%${safeSearch}%' OR x.txn_desc LIKE '%${safeSearch}%' OR x.txn_amt LIKE '%${safeSearch}%' OR x.txn_balance LIKE '%${safeSearch}%' OR m.fullname LIKE '%${safeSearch}%'  OR o.organisation LIKE '%${safeSearch}%' OR p.pname LIKE '%${safeSearch}%' OR sp.spname LIKE '%${safeSearch}%' OR DATE_FORMAT(x.txn_date, '%d-%m-%Y') LIKE '%${safeSearch}%' OR DATE_FORMAT(x.pstd_date, '%d-%m-%Y') LIKE '%${safeSearch}%' OR DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%${safeSearch}%' OR DATE_FORMAT(x.created_on, '%d-%m-%Y') LIKE '%${safeSearch}%')`;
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
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/get_pending_statement.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                tab: tab,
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
//     function load_data(current = 0, start = 0) {

//     var tab = '<?= ($tab == '') ? 'all' : $tab; ?>';

//     var page_current = 'pending_collection_statement_' + tab;
//     sessionStorage.setItem(page_current, current);

//     var limit = $('#maxRows').val();

//     // PHP query safely pass to JavaScript
//     var query = <?= json_encode($query) ?>;

//     var from_date  = $('#from_date').val();
//     var to_date    = $('#to_date').val();
//     var req_no     = $('#requestNo').val();
//     var subtype    = $('#subtype').val();
//     var benenm     = $('#benenm').val();
//     var accountNum = $('#accountNum').val();
//     var amount     = $('#amount').val();
//     var created_by = $('#created_by').val();
//     var search     = $('#search').val().trim();


//     /* ================= DATE FILTER ================= */

//     if (from_date !== '' && to_date !== '') {

//         query += ` AND DATE(x.created_on) BETWEEN '${from_date}' AND '${to_date}'`;

//     } else if (from_date !== '') {

//         query += ` AND DATE(x.created_on) >= '${from_date}'`;

//     } else if (to_date !== '') {

//         query += ` AND DATE(x.created_on) <= '${to_date}'`;

//     }


//     /* ================= DROPDOWN FILTER ================= */

//     // Request Number
//     query += addFilter('x.req_no', req_no);

//     // SubType
//     // Dropdown value = fin_grouping_subtype.id
//     query += addFilter('x.sub_type', subtype);

//     // Beneficiary Name
//     query += addFilter('x.beneficiary_nm', benenm);

//     // Account Number
//     query += addFilter('x.acct_number_id', accountNum);

//     // Amount
//     query += addFilter('x.amount', amount);

//     // Created By
//     query += addFilter('x.created_by', created_by);


//     /* ================= GLOBAL SEARCH ================= */

//     if (search !== '') {

//         var safeSearch = search.replace(/'/g, "\\'");

//         query += ` AND (

//             x.req_no LIKE '%${safeSearch}%'

//             OR y.subtypenm LIKE '%${safeSearch}%'

//             OR x.sub_type LIKE '%${safeSearch}%'

//             OR x.beneficiary_nm LIKE '%${safeSearch}%'

//             OR x.acct_number_id LIKE '%${safeSearch}%'

//             OR x.amount LIKE '%${safeSearch}%'

//             OR x.trans_type LIKE '%${safeSearch}%'

//             OR m.fullname LIKE '%${safeSearch}%'

//             OR DATE_FORMAT(
//                 x.created_on,
//                 '%d-%m-%Y %H:%i:%s'
//             ) LIKE '%${safeSearch}%'

//             OR DATE_FORMAT(
//                 x.created_on,
//                 '%d-%m-%Y'
//             ) LIKE '%${safeSearch}%'

//         )`;

//     }


//     /* ================= SORTING ================= */

//     var ascsortfield = $(".asc").attr('id');
//     var descsortfield = $(".desc").attr('id');

//     var sortby = "";
//     var field = "";

//     if (ascsortfield) {

//         sortby = " ASC";
//         field = ascsortfield;

//     } else if (descsortfield) {

//         sortby = " DESC";
//         field = descsortfield;

//     } else {

//         sortby = " ORDER BY x.id DESC";

//     }

//     if (field) {
//         query += sorting(field);
//     }

//     query += sortby;


//     /* ================= GLOBAL QUERY ================= */

//     globalQuery = query;

//     // Debug pain uncomment karipariba
//     // console.log(query);


//     /* ================= AJAX ================= */

//     $.ajax({

//         url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/get_pending_statement.php",

//         method: "POST",

//         data: {
//             query: query,
//             page: current,
//             limit: limit,
//             tab: tab,
//             pageName: pageName,
//             start: start
//         },

//         beforeSend: function() {

//             $('tbody').html(
//                 '<div id="preloader-background">' +
//                     '<div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>' +

//                     '<svg id="centre-logo" width="0.833in" height="0.931in">' +
//                         '<image ' +
//                             'x="0px" ' +
//                             'y="0px" ' +
//                             'width="70px" ' +
//                             'height="70px" ' +
//                             'xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png"' +
//                         '/>' +
//                     '</svg>' +

//                 '</div>'
//             );

//         },

//         success: function(data) {

//             try {

//                 var obj = jQuery.parseJSON(data);


//                 /* ===== SESSION EXPIRED ===== */

//                 if (
//                     (typeof obj === 'object' &&
//                      obj.status == 'session_expired') ||

//                     (typeof data === 'string' &&
//                      data.indexOf('"status":"session_expired"') !== -1)
//                 ) {

//                     window.location.href =
//                         '<?php echo SITE_URL; ?>/index.php?msg=3';

//                     return;
//                 }


//                 /* ===== LOAD TABLE ===== */

//                 $('tbody').html(obj.tbl);

//                 $('#rows_count').html(obj.pgHtml);

//                 applyColumnVisibility();


//             } catch (e) {

//                 console.log("JSON Parse Error:", e);
//                 console.log("Server Response:", data);

//                 $('tbody').html(
//                     '<tr>' +
//                         '<td colspan="23" class="text-center text-danger">' +
//                             'Error loading records' +
//                         '</td>' +
//                     '</tr>'
//                 );

//             }

//         },

//         error: function(xhr, status, error) {

//             console.log("AJAX Error:", error);
//             console.log("Status:", status);
//             console.log("Response:", xhr.responseText);

//         }

//     });
// }

    const excel_url = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/collection_statement_excel.php";
    const excel_name = 'pending_collection_statements' + '_excel_' + Date.now() + '.csv';
    const allExcel_name = 'pending_collection_statements' + '_allexcel_' + Date.now() + '.csv';
    const pdf_url = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/collection_statement_pdf.php";
    const tab = '';
</script>
<script src="<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/Common_JS/filter.js"></script>