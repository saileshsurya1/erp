<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../approvalmatrixfunction.php'); /// dynamic approval
$sessionid = $_SESSION['ERP_SESS_ID'];

$fbeneficiary  = $_GET['beneficiary_nm'] ?? '';
$faccount_type = $_GET['accunt_type']    ?? '';
$fbank_name    = $_GET['banknm']         ?? '';
$fcreated_by   = $_GET['created_by']     ?? '';
$fsubtyp_id    = $_GET['subtyp_id']      ?? '';
$ffdate  = !empty($_GET['fdate']) ? $_GET['fdate'] : date('Y-01-01');
$ftodate = !empty($_GET['edate']) ? $_GET['edate'] : date('Y-12-31');
$faltbsurch    = $_GET['altbsurch']      ?? '';
$faccount_no   = $_GET['account_no']     ?? '';

$menulink_url = "master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
$menuid = getMenuById($con, $menulink_url);

/* ==========================================================
   Beneficiary metadata
   ========================================================== */
$maintable         = "fin_beneficiary_accuntdtls";
$histrytable       = "fin_beneficiary_accunt_apvl";
$status_col        = "apvl_status";
$stage_col         = "stage_no";
$created_by_col    = "created_by";
$main_tbl_id       = "id";
$subprj_column     = "subprj_id";
$main_amount_col   = "";
$main_orgn_col     = "org_id";

$dtlstable         = "fin_beneficiary_accunt_apvl";
$dtlsrefidcol      = "benficary_acunt_id";
$dtlsapprovercol   = "aprvl_id";
$dtlsstatuscol     = "act_status";
$stageColNmHistory = "aprvl_stage";
$group_id_nm       = "group_id";

/* ==========================================================
   Matrix-aware PENDING count (status 0 / 2)
   ========================================================== */
$pending_count = gettotal_pendingcount(
    $con,
    $maintable,
    $status_col,
    $stage_col,
    $menuid,
    $subprj_column,
    $created_by_col,
    $histrytable,
    "",
    "",
    $dtlstable,
    $dtlsrefidcol,
    $dtlsapprovercol,
    $dtlsstatuscol,
    $main_tbl_id,
    $main_amount_col,
    $stageColNmHistory,
    $main_orgn_col,
    $group_id_nm
);
$pcount = (!empty($pending_count[0]) && $pending_count[0] > 0) ? $pending_count[0] : 0;

// ---- Hold count ----
$hold_cn = mysqli_query($con, "
    SELECT COUNT(DISTINCT a.id) AS myhold_cn
    FROM fin_beneficiary_accuntdtls a
    INNER JOIN fin_beneficiary_accunt_apvl b
        ON a.id = b.benficary_acunt_id
    WHERE a.entry_stats = '1'
      AND a.apvl_status = '4'
      AND b.act_status = '4'
      AND b.created_by = '" . mysqli_real_escape_string($con, $sessionid) . "'
");

$tot_hold_cn = mysqli_fetch_object($hold_cn);
$hold_count = $tot_hold_cn ? (int)$tot_hold_cn->myhold_cn : 0;

/* ==========================================================
   RECHECK count (status 3, own records only)
   ========================================================== */
$recheck_count = 0;
$rch_q = mysqli_query($con, "SELECT COUNT(*) AS c
                             FROM `fin_beneficiary_accuntdtls`
                             WHERE `entry_stats`='1'
                               AND `apvl_status`='3'
                               AND `created_by`='" . (int)$sessionid . "'");
if ($rch_q && ($_r = mysqli_fetch_object($rch_q))) {
    $recheck_count = (int)$_r->c;
}
?>
<title>Pending Beneficiary Account List : Suryam Group</title>
<link rel="stylesheet" href="<?= SITE_URL ?>/basic/finance/VendorAll/custome_sty_Srp.css">
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center">Pending Beneficiary Account List</h4>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">

                        <!-- Tabs: Pending + Hold + Recheck -->
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <?php
                            $ptype = $_GET['ptype'] ?? 'pending';
                            $patv  = ($ptype == 'pending') ? 'active' : '';
                            $hatv  = ($ptype == 'hold')    ? 'active' : '';
                            $reatv = ($ptype == 'recheck') ? 'active' : '';
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="<?= $patv ?>">
                                    <a href="pending_beneficiary_accountlist.php?ptype=pending">Pending <span class="badge badge-pill badge-primary"><?= $pcount ?></span></a>
                                </li>
                                <li class="<?= $hatv ?>">
                                    <a href="pending_beneficiary_accountlist.php?ptype=hold">Hold <span class="badge badge-pill badge-primary"><?= $hold_count ?></span></a>
                                </li>
                                <li class="<?= $reatv ?>">
                                    <a href="pending_beneficiary_accountlist.php?ptype=recheck">Recheck <span class="badge badge-pill badge-primary"><?= $recheck_count ?></span></a>
                                </li>
                            </ul>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a class="btn btn-social-icon" onclick="downloadpdf_pending(<?= $sessionid ?>)" title="Download PDF">
                                    <i class="fa-solid fa-file-pdf" style="color:#c12f2f;"></i>
                                </a>
                                <a class="btn btn-social-icon" onclick="downloadexcel_all_pending(<?= $sessionid ?>)" title="Download Excel All Fields">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i>
                                </a>
                                <a class="btn btn-social-icon" onclick="downloadexcel_pending(<?= $sessionid ?>)" title="Download Excel">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <input type="date" name="fdate" class="form-control" id="fdate" placeholder="From Date"
                                                        value="<?= htmlspecialchars($ffdate, ENT_QUOTES, 'UTF-8') ?>"
                                                        oninput="load_data('', 0, '')">
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <input type="date" name="edate" class="form-control" id="todate" placeholder="To Date"
                                                        value="<?= htmlspecialchars($ftodate, ENT_QUOTES, 'UTF-8') ?>"
                                                        oninput="load_data('', 0, '')">
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <select name="subtyp_id" id="subtyp_id" class="form-control select2"
                                                        onchange="getBeneficiarydtls(); getAccountdtls(); load_data('', 0, '')">
                                                        <option value="">Select SubType</option>
                                                        <?php
                                                        $slctqry = mysqli_query($con, "SELECT DISTINCT x.subtype, y.subtypenm FROM fin_beneficiary_accuntdtls x LEFT JOIN fin_grouping_subtype y ON x.subtype=y.id WHERE x.apvl_status IN ('0','2','3','4') ORDER BY y.subtypenm ASC");
                                                        while ($f = mysqli_fetch_object($slctqry)) {
                                                            $sel = ($fsubtyp_id == $f->subtype) ? 'selected' : '';
                                                            echo '<option value="' . $f->subtype . '" ' . $sel . '>' . htmlspecialchars($f->subtypenm, ENT_QUOTES, 'UTF-8') . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <!-- Account Number -->
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <select name="account_no" id="account_no" class="form-control select2"
                                                        onchange="load_data('', 0, '')">
                                                        <option value="">Select Account Number</option>
                                                        <?php
                                                        $subtype_cond = ($fsubtyp_id !== '') ? " AND subtype='" . (int)$fsubtyp_id . "'" : '';
                                                        $qacc = mysqli_query(
                                                            $con,
                                                            "SELECT DISTINCT account_no
             FROM fin_beneficiary_accuntdtls
             WHERE entry_stats='1'
               AND apvl_status IN ('0','2','3','4')
               AND account_no <> '' $subtype_cond
             ORDER BY account_no"
                                                        );
                                                        while ($ac = mysqli_fetch_object($qacc)) {
                                                            $sel = ($faccount_no === $ac->account_no) ? 'selected' : '';
                                                            echo '<option value="' . htmlspecialchars($ac->account_no, ENT_QUOTES, 'UTF-8') . '" ' . $sel . '>'
                                                                . htmlspecialchars($ac->account_no, ENT_QUOTES, 'UTF-8')
                                                                . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <!-- Beneficiary -->
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <select name="beneficiary_nm" id="beneficiary_nm"
                                                        class="form-control select2"
                                                        onchange="load_data('', 0, '')">
                                                        <option value="">Select Beneficiary</option>
                                                        <?php
                                                        $bene_subtypes = mysqli_query(
                                                            $con,
                                                            "SELECT DISTINCT s.id, s.subtypenm, s.lnkwith, s.col_nm
             FROM fin_grouping_subtype s
             INNER JOIN fin_beneficiary_accuntdtls x ON x.subtype = s.id
             WHERE x.entry_stats = '1'
               AND x.apvl_status IN ('0','2','3','4')
             ORDER BY s.subtypenm ASC"
                                                        );

                                                        if ($bene_subtypes) {
                                                            while ($bs = mysqli_fetch_object($bene_subtypes)) {
                                                                $tableName  = $bs->lnkwith;
                                                                $columnName = $bs->col_nm;

                                                                if (
                                                                    !preg_match('/^[a-zA-Z0-9_]+$/', $tableName) ||
                                                                    !preg_match('/^[a-zA-Z0-9_]+$/', $columnName)
                                                                ) {
                                                                    continue;
                                                                }

                                                                $sid = (int)$bs->id;

                                                                $bene_sql = "
                    SELECT DISTINCT b.id, b.`$columnName` AS beneficiary_label
                    FROM `$tableName` b
                    INNER JOIN fin_beneficiary_accuntdtls x
                        ON x.beneficiary_nm = b.id
                       AND x.subtype = '$sid'
                    WHERE x.entry_stats = '1'
                      AND x.apvl_status IN ('0','2','3','4')
                    ORDER BY b.`$columnName` ASC
                ";

                                                                $bene_result = mysqli_query($con, $bene_sql);

                                                                if ($bene_result) {
                                                                    while ($bene = mysqli_fetch_object($bene_result)) {
                                                                        $selected = ($fbeneficiary == $bene->id) ? 'selected' : '';
                                                                        $label = $bs->subtypenm . ' - ' . $bene->beneficiary_label;

                                                                        echo '<option value="' . (int)$bene->id . '" ' . $selected . '>'
                                                                            . htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
                                                                            . '</option>';
                                                                    }
                                                                }
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>

                                                <!-- Account Type -->
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <select name="accunt_type" id="accunt_type"
                                                        class="form-control select2"
                                                        onchange="load_data('', 0, '')">
                                                        <option value="">Select Account Type</option>
                                                        <?php
                                                        $account_types = mysqli_query(
                                                            $con,
                                                            "SELECT DISTINCT accunt_type
                                                             FROM fin_beneficiary_accuntdtls
                                                             WHERE entry_stats = '1'
                                                               AND apvl_status IN ('0','2','3','4')
                                                               AND accunt_type <> ''
                                                             ORDER BY accunt_type ASC"
                                                        );

                                                        while ($at = mysqli_fetch_object($account_types)) {
                                                            $selected = ($faccount_type == $at->accunt_type) ? 'selected' : '';
                                                            echo '<option value="' .
                                                                htmlspecialchars($at->accunt_type, ENT_QUOTES, 'UTF-8') .
                                                                '" ' . $selected . '>' .
                                                                htmlspecialchars($at->accunt_type, ENT_QUOTES, 'UTF-8') .
                                                                '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>

                                                <!-- Bank Name -->
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-2">
                                                    <select name="banknm" id="banknm"
                                                        class="form-control select2"
                                                        onchange="load_data('', 0, '')">
                                                        <option value="">Select Bank Name</option>
                                                        <?php
                                                        $banks = mysqli_query(
                                                            $con,
                                                            "SELECT DISTINCT banknm
                                                             FROM fin_beneficiary_accuntdtls
                                                             WHERE entry_stats = '1'
                                                               AND apvl_status IN ('0','2','3','4')
                                                               AND banknm <> ''
                                                             ORDER BY banknm ASC"
                                                        );

                                                        while ($bank = mysqli_fetch_object($banks)) {
                                                            $selected = ($fbank_name == $bank->banknm) ? 'selected' : '';
                                                            echo '<option value="' .
                                                                htmlspecialchars($bank->banknm, ENT_QUOTES, 'UTF-8') .
                                                                '" ' . $selected . '>' .
                                                                htmlspecialchars($bank->banknm, ENT_QUOTES, 'UTF-8') .
                                                                '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>

                                                <!-- Created By -->
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-2">
                                                    <select name="created_by" id="created_by"
                                                        class="form-control select2"
                                                        onchange="load_data('', 0, '')">
                                                        <option value="">Select Created By</option>
                                                        <?php
                                                        $q = mysqli_query(
                                                            $con,
                                                            "SELECT DISTINCT x.created_by AS cid, z.fullname
                                                             FROM fin_beneficiary_accuntdtls x
                                                             INNER JOIN mstr_emp z ON x.created_by = z.id
                                                             WHERE x.entry_stats = '1'
                                                               AND x.apvl_status IN ('0','2','3','4')
                                                             ORDER BY z.fullname ASC"
                                                        );

                                                        while ($f = mysqli_fetch_object($q)) {
                                                            $sel = ($fcreated_by == $f->cid) ? 'selected' : '';
                                                            echo '<option value="' . (int)$f->cid . '" ' . $sel . '>' .
                                                                htmlspecialchars($f->fullname, ENT_QUOTES, 'UTF-8') .
                                                                '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>

                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-2">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search"
                                                            value="<?= htmlspecialchars($faltbsurch, ENT_QUOTES, 'UTF-8') ?>"
                                                            onkeyup="load_data('', 0, '')">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button" onClick="load_data('', 0, '')">
                                                                <i class="fa-duotone fa-magnifying-glass"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="col-lg-1 col-md-2 col-sm-2 col-xs-5 mt-2">
                                                    <select class="form-control" name="state" id="maxRows" onchange="load_data(1,'','')">
                                                        <option value="10" <?= (($_SESSION['maxRow'] ?? '') == '10') ? 'selected' : '' ?>>10</option>
                                                        <option value="25" <?= (($_SESSION['maxRow'] ?? '') == '25') ? 'selected' : '' ?>>25</option>
                                                        <option value="50" <?= (($_SESSION['maxRow'] ?? '') == '50') ? 'selected' : '' ?>>50</option>
                                                        <option value="100" <?= (($_SESSION['maxRow'] ?? '') == '100') ? 'selected' : '' ?>>100</option>
                                                        <option value="200" <?= (($_SESSION['maxRow'] ?? '') == '200') ? 'selected' : '' ?>>200</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-2 col-xs-12 mt-2 mb-1 d-flex justify-content-end align-items-center">
                                                    <div class="form-group mb-1">
                                                        <div class="dropdown">
                                                            <span class="table_filtericon mb-1" style="width: fit-content; display: block;"
                                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                                <div class="col-lg-1 col-md-1 col-sm-2 col-xs-3 mt-2">
                                                    <input type="button" value="Clear" class="btn btn-success form-control" onclick="srclear()">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100" id="PendingBeneLst">
                                        <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                            <tr>
                                                <th class="text-center">Sl No.</th>
                                                <th class="text-center">Beneficiary Name</th>
                                                <th class="text-center">Employee Code</th>
                                                <th class="text-center">SubType</th>
                                                <th class="text-center">Account Type</th>
                                                <th class="text-center">Account Number</th>
                                                <th class="text-center">Bank Name</th>
                                                <th class="text-center">IFSC/SWIFT</th>
                                                <th class="text-center">Branch Name</th>
                                                <th class="text-center">Benecode</th>
                                                <th class="text-center">From Where</th>
                                                <th class="text-center">Api Status</th>
                                                <th class="text-center">Bulk Import</th>
                                                <th class="text-center">Unique ID</th>
                                                <th class="text-center">Import ID</th>
                                                <th class="text-center">Created By</th>
                                                <th class="text-center">Created On</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Pending With</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                                    <div id="table_rows"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>

<script>
    /* ==========================================================
       Escape helper — prevents a single quote in a filter from
       breaking the generated SQL string (belt-and-braces only;
       real protection must live in benificiary_list_ajax.php).
       ========================================================== */
    function esc(v) {
        if (v === null || v === undefined) return '';
        return String(v).replace(/'/g, "''");
    }

    function getBeneficiarydtls() {
        var subtyp_id = $('#subtyp_id').val();
        var prev_benef = $('#beneficiary_nm').val(); /* preserve selection */
        if (subtyp_id !== '') {
            $.ajax({
                url: 'get_beneficiarydtls.php',
                data: {
                    action: "beneficiary_filter",
                    subtyp_id: subtyp_id
                },
                type: 'POST',
                success: function(response) {
                    $("#beneficiary_nm").html($.trim(response));
                    if (prev_benef) $("#beneficiary_nm").val(prev_benef);
                    load_data('', 0, '');
                },
                error: function(xhr, status, err) {
                    console.error('getBeneficiarydtls error:', err, xhr.responseText);
                }
            });
        } else {
            $("#beneficiary_nm").html("<option value=''>Select Beneficiary</option>");
            load_data('', 0, '');
        }
    }

    /* ---------------------------------------------------------
       Populate the Account Number dropdown for the selected SubType
       --------------------------------------------------------- */
    function getAccountdtls() {
        var subtyp_id = $('#subtyp_id').val();
        var prev_acct = $('#account_no').val(); /* preserve selection */
        if (subtyp_id !== '') {
            $.ajax({
                url: 'get_beneficiarydtls.php',
                data: {
                    action: "account_filter",
                    subtyp_id: subtyp_id
                },
                type: 'POST',
                success: function(response) {
                    $("#account_no").html($.trim(response));
                    if (prev_acct) $("#account_no").val(prev_acct);
                },
                error: function(xhr, status, err) {
                    console.error('getAccountdtls error:', err, xhr.responseText);
                }
            });
        } else {
            $("#account_no").html("<option value=''>Select Account Number</option>");
        }
    }

    function srclear() {
        $("#fdate").val("");
        $("#todate").val("");
        $("#altbsurch").val("");
        $("#subtyp_id, #beneficiary_nm, #account_no, #accunt_type, #banknm, #created_by").val("");
        load_data(1, '', '');
    }

    /* ==========================================================
       Main data loader
       ========================================================== */
    function load_data(current, start, caltype) {

        /* === Determine tab === */
        var ptype = "<?= ($_GET['ptype'] ?? 'pending') ?>";

        /* === Base query per tab === */
        /*  pending → status 0,2
            hold    → status 4
            recheck → status 3, created_by = current session user only  */
        var status_where;
        var pg_type_val;

        if (ptype === 'hold') {
            status_where = " AND x.apvl_status = '4'";
            pg_type_val = 'hold';
        } else if (ptype === 'recheck') {
            status_where = " AND x.apvl_status = '3' AND x.created_by = '" + <?= json_encode((int)$sessionid) ?> + "'";
            pg_type_val = 'recheck';
        } else {
            status_where = " AND x.apvl_status IN ('0','2')";
            pg_type_val = 'approve_pending_list';
        }

        var query = "SELECT x.id, x.subtype, x.beneficiary_nm, x.accunt_type, x.account_no, x.banknm, x.branchnam, x.domtic_ifsc, x.swift_code, x.apvl_status, x.stage_no, x.created_by, x.creation_on, " +
            "x.benecode, x.from_where, x.api_message, x.import_type, x.bulk_beneficiary_nm_un, x.import_id, x.org_id, x.prj_id, x.subprj_id, " +
            "y.subtypenm, z.fullname " +
            "FROM fin_beneficiary_accuntdtls x " +
            "LEFT JOIN fin_grouping_subtype y ON x.subtype = y.id " +
            "LEFT JOIN mstr_emp z ON x.created_by = z.id " +
            "WHERE x.entry_stats='1'" + status_where;

        var limit = $('#maxRows').val();

        /* Normalise page / start */
        if (current === undefined || current === null || current === '' || current === 0) {
            current = 1;
        }
        if (start === undefined || start === null || start === '') {
            start = <?= json_encode($_SESSION['pgNum'] ?? 1) ?>;
        }

        /* === Filters === */
        var fdt = $('#fdate').val();
        var tdt = $('#todate').val();
        var subtyp = $('#subtyp_id').val();
        var beneficiary = $('#beneficiary_nm').val();
        var acct = $('#account_no').val();
        var accountType = $('#accunt_type').val();
        var bankName = $('#banknm').val();
        var createdBy = $('#created_by').val();
        var altbsurch = $('#altbsurch').val();
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.creation_on AS DATE) >= '" + esc(fdt) + "' AND CAST(x.creation_on AS DATE) <= '" + esc(tdt) + "'";
        } else if (fdt != '') {
            query += " AND CAST(x.creation_on AS DATE) >= '" + esc(fdt) + "'";
        } else if (tdt != '') {
            query += " AND CAST(x.creation_on AS DATE) <= '" + esc(tdt) + "'";
        }
        if (subtyp != '') {
            query += " AND x.subtype = '" + esc(subtyp) + "'";
        }
        if (beneficiary != '') {
            query += " AND x.beneficiary_nm = '" + esc(beneficiary) + "'";
        }
        if (acct != '') {
            query += " AND x.account_no = '" + esc(acct) + "'";
        }
        if (accountType != '') {
            query += " AND x.accunt_type = '" + esc(accountType) + "'";
        }
        if (bankName != '') {
            query += " AND x.banknm = '" + esc(bankName) + "'";
        }
        if (createdBy != '') {
            query += " AND x.created_by = '" + esc(createdBy) + "'";
        }

        if (altbsurch != '') {
            var s = esc(altbsurch);
            var sl = String(altbsurch).toLowerCase();

            /* DD-MM-YYYY date expression — matched against creation_on */
            var isDateSearch = /^\d{2}-\d{2}-\d{4}$/.test(altbsurch);
            var dateExpr = isDateSearch ?
                "DATE_FORMAT(x.creation_on, '%d-%m-%Y') = '" + s + "'" :
                "";

            var beneOr = <?php
                            $ors = [];
                            $mq  = mysqli_query($con, "SELECT DISTINCT lnkwith, col_nm
                                           FROM fin_grouping_subtype
                                           WHERE lnkwith <> '' AND col_nm <> ''");
                            if ($mq) {
                                while ($p = mysqli_fetch_object($mq)) {
                                    if (!preg_match('/^[a-zA-Z0-9_]+$/', $p->lnkwith)) continue;
                                    if (!preg_match('/^[a-zA-Z0-9_]+$/', $p->col_nm))  continue;
                                    $ors[] = "EXISTS (SELECT 1 FROM {$p->lnkwith} b
                                          WHERE b.id = x.beneficiary_nm
                                            AND b.{$p->col_nm} LIKE '%SEARCH%')";
                                }
                            }
                            echo json_encode(implode(' OR ', $ors));
                            ?>.split('SEARCH').join(s);

            query += " AND (" +
                "x.account_no LIKE '%" + s + "%' " +
                "OR x.banknm LIKE '%" + s + "%' " +
                "OR z.fullname LIKE '%" + s + "%' " +
                "OR y.subtypenm LIKE '%" + s + "%' " +
                "OR x.benecode LIKE '%" + s + "%' " +
                "OR x.from_where LIKE '%" + s + "%' " +
                "OR x.api_message LIKE '%" + s + "%' " +
                "OR x.import_id LIKE '%" + s + "%' " +
                "OR x.bulk_beneficiary_nm_un LIKE '%" + s + "%' " +
                "OR x.domtic_ifsc LIKE '%" + s + "%' " +
                "OR x.swift_code LIKE '%" + s + "%' " +
                (beneOr ? "OR (" + beneOr + ") " : "") +
                (dateExpr ? "OR " + dateExpr + " " : "") +
                "OR EXISTS ( " +
                "SELECT 1 " +
                "FROM hr_employee_service_register esr " +
                "JOIN mstr_emp me ON (me.id = esr.emp_name AND esr.ref_id = 0) " +
                " OR (me.mstr_ref_id = esr.ref_id AND esr.ref_id <> 0) " +
                "WHERE me.id = x.beneficiary_nm " +
                "  AND esr.employee_id LIKE '%" + s + "%' " +
                ") " +
                ")";

            /* Pseudo employee-code prefixes */
            if (sl.indexOf('erpsup_') === 0) {
                var p1 = sl.substring(7);
                if (/^\d+$/.test(p1)) query += " AND x.beneficiary_nm = '" + p1 + "' AND y.lnkwith = 'prj_supplier'";
            } else if (sl.indexOf('erpven_') === 0) {
                var p2 = sl.substring(7);
                if (/^\d+$/.test(p2)) query += " AND x.beneficiary_nm = '" + p2 + "' AND y.lnkwith = 'prj_vendor'";
            } else if (sl.indexOf('erptra_') === 0) {
                var p3 = sl.substring(7);
                if (/^\d+$/.test(p3)) query += " AND x.beneficiary_nm = '" + p3 + "' AND y.lnkwith = 'prj_transport'";
            } else if (sl.indexOf('erpcus_') === 0) {
                var p4 = sl.substring(7);
                if (/^\d+$/.test(p4)) query += " AND x.beneficiary_nm = '" + p4 + "' AND y.lnkwith = 'fin_customers'";
            } else if (sl.indexOf('erpoth_') === 0) {
                var p5 = sl.substring(7);
                if (/^\d+$/.test(p5)) query += " AND x.beneficiary_nm = '" + p5 + "' AND y.lnkwith = 'prj_creditor'";
            }
        }

        query += " ORDER BY x.id DESC";

        /* === AJAX === */
        $.ajax({
            url: "benificiary_list_ajax.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                start: start,
                pageNam: 'pending_beneficiary_accountlist',
                pg_type: pg_type_val,
                menuid: <?= (int)$menuid ?>
            },
            beforeSend: function() {
                $('tbody').html('<div style="text-align:center;padding:20px;"><i class="fa fa-spinner fa-spin fa-2x"></i></div>');
            },
            success: function(data) {
                try {
                    var obj = JSON.parse(data);
                    $('tbody').html(obj.tbl);
                    $('#table_rows').html(obj.pgHtml);
                    if (obj.debug) console.log('DEBUG', obj.debug);
                } catch (e) {
                    console.error('Response not JSON:', data);
                }
            },
            error: function(xhr, status, err) {
                console.error('AJAX error:', err, xhr.responseText);
            }
        });
    }

    function navPage(current) {
        load_data(current, '', '');
    }

    $(document).ready(function() {

        if ($('#subtyp_id').val() !== '') {
            getBeneficiarydtls();
            getAccountdtls();
        }
        load_data(1, '', '');
    });

    function _pendingExportParams(empid) {
        return "&from_date=" + encodeURIComponent($('#fdate').val()) +
            "&to_date=" + encodeURIComponent($('#todate').val()) +
            "&subtyp_id=" + encodeURIComponent($('#subtyp_id').val()) +
            "&beneficiary_nm=" + encodeURIComponent($('#beneficiary_nm').val()) +
            "&account_no=" + encodeURIComponent($('#account_no').val()) +
            "&accunt_type=" + encodeURIComponent($('#accunt_type').val()) +
            "&banknm=" + encodeURIComponent($('#banknm').val()) +
            "&created_by=" + encodeURIComponent($('#created_by').val()) +
            "&altbsurch=" + encodeURIComponent($('#altbsurch').val()) +
            "&empid=" + encodeURIComponent(empid);
    }

    function _currentTabId() {
        var ptype = "<?= ($_GET['ptype'] ?? 'pending') ?>";
        if (ptype === 'hold') return 4;
        if (ptype === 'recheck') return 3;
        return 0; /* pending */
    }
    /* ============================================================
       Column visibility filter
       ============================================================ */
    $(document).ready(function() {
        var tableSelector = '#PendingBeneLst'; // ← change per page:
        //   My page:      '#MyBeneLst'
        //   Pending page: '#PendingBeneLst'

        var th = $(tableSelector + ' th').map(function() {
            return $(this).text().trim();
        }).get();

        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
                return `<label>
                      <input type="checkbox" value="${ele}">
                      <span>${ele}</span>
                    </label>`;
            }).join('')
        );

        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var $form = $('.table_column_filter .toggles :checkbox');

        function toggleColumn(event) {
            var value = event.target.value;
            var status = event.target.checked;

            if (value === 'all') {
                if (status) {
                    $(tableSelector + ' td, ' + tableSelector + ' th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $(tableSelector + ' td, ' + tableSelector + ' th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
            } else {
                var idx = th.indexOf(value) + 1; // th list is 1-based for nth-child
                $(tableSelector + ' td:nth-child(' + idx + '), ' +
                    tableSelector + ' th:nth-child(' + idx + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);

        $(".table_filtericon").on("click", function() {
            $(".table_column_filter").toggleClass("open");
        });
    });

    function downloadpdf_pending(empid) {
        var ptype = "<?= ($_GET['ptype'] ?? 'pending') ?>";
        if (ptype === 'hold') {
            alert('PDF export is not available on the Hold tab.');
            return;
        }
        window.location.replace("<?= SITE_URL ?>/basic/master_fin/beneficiary_new/benificiary_pdf.php?page=pending&id=" + _currentTabId() +
            _pendingExportParams(empid));
        allActivity('PDF Data');
    }

    function downloadexcel_pending(empid) {
        window.location.replace("<?= SITE_URL ?>/basic/master_fin/beneficiary_new/benificiary_excel.php?page=pending&id=" + _currentTabId() +
            _pendingExportParams(empid));
        allActivity('Excel Data');
    }

    function downloadexcel_all_pending(empid) {
        window.location.replace("<?= SITE_URL ?>/basic/master_fin/beneficiary_new/benificiary_excel_withallfields.php?page=pending&id=" + _currentTabId() +
            _pendingExportParams(empid));
        allActivity('All Excel Data');
    }

    /* ==========================================================
       Activity logger
       ========================================================== */
    var module = "Master Data";
    var sub_module = "Finance";
    var sub_sub_module = "Beneficiary Addition";
    var sub_sub_module2 = "Pending Beneficiary Account List";
    var module_dtls = "master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";

    function allActivity(action) {
        $.ajax({
            url: '<?= SITE_URL ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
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
                console.error('Activity error:', error);
            }
        });
    }
</script>
</body>

</html>