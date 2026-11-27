<?php
require_once('../../auth.php');
require_once('../../config.php');
error_reporting(E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR | E_PARSE);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

// Your code goes here...
require_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include_once('functions.php');
$sessionid  = $_SESSION['ERP_SESS_ID'];

$tab        = $_POST['tab'] ?? 'all';
$status_list_query = mysqli_query($con, "SELECT COUNT(id) AS all_rows,
        COUNT(CASE WHEN apvl_status = '1' THEN id END) AS approve_rows,
        COUNT(CASE WHEN apvl_status = '4' THEN id END) AS hold_rows,
        COUNT(CASE WHEN apvl_status = '3' THEN id END) AS recheck_rows,
        COUNT(CASE WHEN apvl_status in('0','2') THEN id END) AS pending_rows,
        COUNT(CASE WHEN apvl_status = '6' THEN id END) AS reject_rows
    FROM fin_beneficiary_virtual_accuntdtls
    WHERE created_by = '$sessionid'");

$status_list_result = mysqli_fetch_object($status_list_query);

// for destroy sessions
if (!empty($_POST['reset'])) {
    unset($_SESSION['pg_my_creditor_blacklisting']);
    exit;
}
?>
<title>My Virtual Account Addition : Suryam Group</title>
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
                            <h4 class="fw-bolder m-0 pt-1">My Virtual Account Addition</h4>
                            <div class="marquee">
                                <p class="mb-0 text-danger">My Virtual Account Addition My Virtual Account Addition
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
                                <a href="add_virtual_account.php" class="btn btn-primary btn-xs fw-bolder">Raise</a>
                                <button type="button" class="btn btn-primary rounded-pill btn-xs shadow-sm" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-cloud-upload-alt mr-2"></i>Bulk Import</button>
                                <a href="SURYA_VIRTUAL_AC_PHASE.xlsx" class="btn btn-primary rounded-pill btn-xs shadow-sm" download>
                                    <i class="fas fa-file-excel mr-2"></i>Excel For Bank
                                </a>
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
                                                            $reqno_query = mysqli_query($con, "SELECT req_no FROM `fin_beneficiary_virtual_accuntdtls` where created_by = '$sessionid' ORDER BY id ASC");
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
                                                            $type_query = mysqli_query($con, "SELECT DISTINCT x.subtype,f.subtypenm FROM `fin_beneficiary_virtual_accuntdtls` x JOIN fin_grouping_subtype f on f.id = x.subtype where x.created_by = '$sessionid' ORDER BY f.subtypenm ASC");
                                                            while ($row = mysqli_fetch_object($type_query)) {
                                                                echo "<option value='" . $row->type . "'>" . $row->subtypenm . "</option>";
                                                            }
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
                                                            $subtypeBene_query = mysqli_query($con, "SELECT DISTINCT beneficiary_nm FROM `fin_beneficiary_virtual_accuntdtls` WHERE created_by = '$sessionid' ORDER BY beneficiary_nm ASC");
                                                            while ($row = mysqli_fetch_object($subtypeBene_query)) {
                                                                if (!empty($row->beneficiary_nm)) {
                                                                    echo "<option value='" . htmlspecialchars($row->beneficiary_nm) . "'>" . htmlspecialchars($row->beneficiary_nm) . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="bnknm" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Bank Name</option>
                                                            <?php
                                                            $banknm_query = mysqli_query($con, "SELECT DISTINCT x.banknm,y.bankname FROM `fin_beneficiary_virtual_accuntdtls` x JOIN fin_bankname y on y.id = x.banknm WHERE x.created_by = '$sessionid' ORDER BY y.bankname");
                                                            while ($row = mysqli_fetch_object($banknm_query)) {
                                                                if (!empty($row->bankname)) {
                                                                    echo "<option value='" . $row->banknm . "'>" . $row->bankname . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="acuntNum" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Account Number</option>
                                                            <?php
                                                            $accunt_query = mysqli_query($con, "SELECT DISTINCT x.accuntNo_id,y.accnum as account_no FROM  `fin_beneficiary_virtual_accuntdtls` x JOIN fin_bank y on y.id = x.accuntNo_id WHERE x.created_by = '$sessionid' ORDER BY account_no");
                                                            while ($row = mysqli_fetch_object($accunt_query)) {
                                                                if (!empty($row->account_no)) {
                                                                    echo "<option value='" . $row->accuntNo_id . "'>" . $row->account_no . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="finacuntNum" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Finance Account Number</option>
                                                            <?php
                                                            $finaccunt_query = mysqli_query($con, "SELECT DISTINCT y.accntnum as fin_account_no FROM `fin_beneficiary_virtual_accuntdtls` x JOIN fin_bankaccount y on y.bnkname = x.accuntNo_id WHERE x.created_by = '$sessionid' ORDER BY fin_account_no");
                                                            while ($row = mysqli_fetch_object($finaccunt_query)) {
                                                                if (!empty($row->fin_account_no)) {
                                                                    echo "<option value='" . $row->fin_account_no . "'>" . $row->fin_account_no . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="branchnm" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">Select Branch Name</option>
                                                            <?php
                                                            $branchnm_query = mysqli_query($con, "SELECT DISTINCT y.branch as branch_name FROM `fin_beneficiary_virtual_accuntdtls` x JOIN fin_bank y on y.id = x.accuntNo_id WHERE x.created_by = '$sessionid' ORDER BY branch_name");
                                                            while ($row = mysqli_fetch_object($branchnm_query)) {
                                                                if (!empty($row->branch_name)) {
                                                                    echo "<option value='" . $row->branch_name . "'>" . $row->branch_name . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="ifsc" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select IFSC Code</option>
                                                            <?php
                                                            $ifsc_query = mysqli_query($con, "SELECT DISTINCT y.ifsc FROM `fin_beneficiary_virtual_accuntdtls` x JOIN fin_bank y on y.id = x.accuntNo_id WHERE x.created_by = '$sessionid' ORDER BY ifsc");

                                                            while ($row = mysqli_fetch_object($ifsc_query)) {
                                                                if (!empty($row->ifsc)) {
                                                                    echo "<option value='" . $row->ifsc . "'>" . $row->ifsc . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="virtual_accunt" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Virtual Account Number</option>
                                                            <?php
                                                            $accuntNo_query = mysqli_query($con, "SELECT DISTINCT account_no FROM `fin_beneficiary_virtual_accuntdtls` where created_by = '$sessionid' ORDER BY account_no");
                                                            while ($row = mysqli_fetch_object($accuntNo_query)) {
                                                                echo "<option value='" . $row->account_no . "'>" . $row->account_no . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="blkImport" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">Select Bulk Import</option>
                                                            <option value='0'>No</option>
                                                            <option value='1'>Yes</option>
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
                                                <div class="col-lg-1 col-md-6 col-sm-6 col-xs-6">
                                                    <div class="Form-group mb-1">
                                                        <select class="form-control fields" id="maxRows" name="maxRows" onchange="load_data()">
                                                            <option value="10" <?= ($_SESSION['pg_my_virtual_account_addition'] == '10') ? 'selected' : '' ?>>10</option>
                                                            <option value="25" <?= ($_SESSION['pg_my_virtual_account_addition'] == '25') ? 'selected' : '' ?>>25</option>
                                                            <option value="50" <?= ($_SESSION['pg_my_virtual_account_addition'] == '50') ? 'selected' : '' ?>>50</option>
                                                            <option value="100" <?= ($_SESSION['pg_my_virtual_account_addition'] == '100') ? 'selected' : '' ?>>100</option>
                                                            <option value="200" <?= ($_SESSION['pg_my_virtual_account_addition'] == '200') ? 'selected' : '' ?>>200</option>
                                                            <option value="5000" <?= ($_SESSION['pg_my_virtual_account_addition'] == '5000') ? 'selected' : '' ?>>Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-6 col-sm-6 col-xs-12">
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
                                                    <th class="text-center sorting" id="req_no">Request No</th>
                                                    <th class="text-center sorting" id="subType">SubType</th>
                                                    <th class="text-center sorting" id="bene_nm">Beneficiary Name</th>
                                                    <th class="text-center sorting" id="bnk_nm">Bank Name</th>
                                                    <th class="text-center sorting" id="acunt_num">Account Number</th>
                                                    <th class="text-center sorting" id="fbAcunt_num">Finance Account Number</th>
                                                    <th class="text-center sorting" id="brnhch_nm">Branch Name</th>
                                                    <th class="text-center sorting" id="ifsc">IFSC Code</th>
                                                    <th class="text-center sorting" id="prfx">Prefix</th>
                                                    <th class="text-center sorting" id="vacunt_num">Virtual Account Number</th>
                                                    <th class="text-center sorting" id="blk_imprt">Bulk Import</th>
                                                    <th class="text-center sorting" id="fullname">Created By</th>
                                                    <th class="text-center sorting" id="crtd_on">Created On</th>
                                                    <th class="text-center sorting" id="stus">Status</th>
                                                    <th class="text-center sorting" id="stus_dtls">Status Details</th>
                                                    <th class="text-center sorting" id="stg_mrk">Stage Remark</th>
                                                    <th class="text-center sorting" id="oprtns">Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = "SELECT x.id, x.req_no, y.subtypenm AS subtype_name, x.beneficiary_nm, y.lnkwith as lnkwith, x.beneficiary_id as beneficiary_id, z.accnum AS finbnk_accunt, z.branch AS finbnk_brnch, z.ifsc AS finbnk_ifsc, a.accntnum AS finbnkacunt_num, x.account_no, b.bankname AS bank_name, m.fullname AS created_by_name, x.creation_on, x.created_by, x.stage_no, x.apvl_status, x.org_id, x.prj_id, x.subprj_id, x.import_type, p.prefix as prefix FROM fin_beneficiary_virtual_accuntdtls x LEFT JOIN fin_grouping_subtype y  ON y.id = x.subtype LEFT JOIN fin_bank z  ON z.id = x.accuntNo_id LEFT JOIN fin_bankaccount a ON a.id = (SELECT id FROM fin_bankaccount WHERE bnkname = z.id LIMIT 1) LEFT JOIN fin_bankname b ON b.id = x.banknm LEFT JOIN mstr_emp m ON m.id = x.created_by LEFT JOIN fin_beneficiary_virtual_prefixdtls p ON p.bankid = x.banknm AND p.accuntno_id = x.accuntNo_id AND p.status = 1 WHERE x.created_by = '$sessionid'";

                                                $queries = [
                                                    'pending'  => " AND x.apvl_status in ('0','2')",
                                                    'approved' => " AND x.apvl_status = '1'",
                                                    'hold'     => " AND x.apvl_status = '4'",
                                                    'recheck'  => " AND x.apvl_status = '3'",
                                                    'reject'   => " AND x.apvl_status = '6'"
                                                ];
                                                if (isset($queries[$tab])) {
                                                    $query .= $queries[$tab];
                                                } else {
                                                    $statusResult = mysqli_query($con, "SELECT DISTINCT apvl_status FROM fin_beneficiary_virtual_accuntdtls");
                                                    $statusList = [];

                                                    while ($row = mysqli_fetch_object($statusResult)) {
                                                        $statusList[] = $row->apvl_status;
                                                    }

                                                    if (!empty($statusList)) {
                                                        $inClause = "'" . implode("','", $statusList) . "'";
                                                        $query .= " AND x.apvl_status IN ($inClause)";
                                                    }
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

                        • Only <b>.xls</b> files are allowed<br>
                        • Use the provided sample file format only<br>
                        • Do not change column names, sequence, or structure<br>
                        • Fill only the required data fields<br>
                        • Save the file as <b>Excel 97–2003 Workbook (*.xls)</b><br>
                        • Do not upload <b>.xlsx</b>, renamed files, or corrupted files<br>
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
<?php require_once('../../new_footer.php'); ?>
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
            const key = 'my_virtual_account_addition_' + tab + '_' + id;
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
        var page_current = 'my_virtual_account_addition_' + tab;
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
            const key = 'my_virtual_account_addition_' + tab + '_' + id;

            if (val !== '') {
                sessionStorage.setItem(key, val);
            } else {
                sessionStorage.removeItem(key);
            }
        });
    });
</script>
<!-- Load data -->
<script src="<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/Common_JS/function.js"></script>
<script>
    // Global Query 
    var globalQuery = '';
    var pageName = 'My_Virtual_Account_Addition';

    function load_data(current, start) {
        var tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        var page_current = 'my_virtual_account_addition_' + tab;
        sessionStorage.setItem(page_current, current);
        var limit = $('#maxRows').val();
        var query = "<?php echo $query; ?>";

        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var req_no = $('#requestNo').val();
        var subtype = $('#subtype').val();
        var benenm = $('#benenm').val();
        var bnknm = $('#bnknm').val();
        var acuntNum = $('#acuntNum').val();
        var finacuntNum = $('#finacuntNum').val();
        var branchnm = $('#branchnm').val();
        var ifsc = $('#ifsc').val();
        var virtual_accunt = $('#virtual_accunt').val();
        var blkImport = $('#blkImport').val();
        var search = $('#search').val().trim();

        if (from_date !== '' && to_date !== '') {
            query += ` AND DATE(x.creation_on) BETWEEN '${from_date}' AND '${to_date}'`;
        }

        query += addFilter('x.req_no', req_no);
        query += addFilter('x.subtype', subtype);
        query += addFilter('x.beneficiary_nm', benenm);
        query += addFilter('x.banknm', bnknm);
        query += addFilter('x.accuntNo_id', acuntNum);
        query += addFilter('a.accntnum', finacuntNum);
        query += addFilter('z.branch', branchnm);
        query += addFilter('z.ifsc', ifsc);
        query += addFilter('x.account_no', virtual_accunt);
        query += addFilter('x.import_type', blkImport);

        if (search !== '') {

            const bulkSearch = bulkSearching(search);
            const isYesNo = ['yes', 'no'].includes(search.toLowerCase());

            query += ` AND (x.req_no LIKE '%${search}%' OR y.subtypenm LIKE '%${search}%' OR x.beneficiary_nm LIKE '%${search}%' OR x.account_no LIKE '%${search}%' OR z.accnum LIKE '%${search}%' OR z.ifsc LIKE '%${search}%'  OR z.branch LIKE '%${search}%' OR a.accntnum LIKE '%${search}%' OR b.bankname LIKE '%${search}%' ${isYesNo ? ` OR x.import_type = ${bulkSearch}` : ''} OR m.fullname LIKE '%${search}%' OR DATE_FORMAT(x.creation_on, '%d-%m-%Y %H:%i:%s') LIKE '%${search}%' OR DATE_FORMAT(x.creation_on, '%d-%m-%Y') LIKE '%${search}%')`;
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
            url: "<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/get_virtual_account.php",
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
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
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
        });
    }

    const excel_url = "<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/virtual_account_excel.php";
    const excel_name = 'my_virtual_account_addition' + '_excel_' + Date.now() + '.csv';
    const allExcel_name = 'my_virtual_account_addition' + '_allexcel_' + Date.now() + '.csv';
    const pdf_url = "<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/virtual_account_pdf.php";
    const tab = '';
</script>
<script src="<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/Common_JS/filter.js"></script>