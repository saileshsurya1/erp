<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../approvalmatrixfunction.php'); /// dynamic approval
$sessionid = $_SESSION['ERP_SESS_ID'];

$menulink_url = "master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
$menuid = getMenuById($con, $menulink_url);

/* ==========================================================
   Common metadata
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
   Matrix-aware pending count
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

/* ==========================================================
   Tab counts
   ========================================================== */
$r_all  = mysqli_query($con, "SELECT COUNT(*) AS c FROM `fin_beneficiary_accuntdtls` WHERE `entry_stats`='1'");
$all_count = ($r_all && ($_r = mysqli_fetch_object($r_all))) ? (int)$_r->c : 0;

$r_apv  = mysqli_query($con, "SELECT COUNT(*) AS c FROM `fin_beneficiary_accuntdtls` WHERE `entry_stats`='1' AND `apvl_status`='1'");
$approved_count = ($r_apv && ($_r = mysqli_fetch_object($r_apv))) ? (int)$_r->c : 0;

$r_hold = mysqli_query($con, "SELECT COUNT(*) AS c FROM `fin_beneficiary_accuntdtls` WHERE `entry_stats`='1' AND `apvl_status`='4'");
$hold_count = ($r_hold && ($_r = mysqli_fetch_object($r_hold))) ? (int)$_r->c : 0;

$r_rel  = mysqli_query($con, "SELECT COUNT(*) AS c FROM `fin_beneficiary_accuntdtls` WHERE `entry_stats`='1' AND `apvl_status`='5'");
$release_count = ($r_rel && ($_r = mysqli_fetch_object($r_rel))) ? (int)$_r->c : 0;

$r_rej  = mysqli_query($con, "SELECT COUNT(*) AS c FROM `fin_beneficiary_accuntdtls` WHERE `entry_stats`='1' AND `apvl_status`='6'");
$reject_count = ($r_rej && ($_r = mysqli_fetch_object($r_rej))) ? (int)$_r->c : 0;

$r_rch  = mysqli_query($con, "SELECT COUNT(*) AS c FROM `fin_beneficiary_accuntdtls` WHERE `entry_stats`='1' AND `apvl_status`='3' AND `created_by`='$sessionid'");
$recheck_count = ($r_rch && ($_r = mysqli_fetch_object($r_rch))) ? (int)$_r->c : 0;

/* ==========================================================
   Base queries per tab (consumed by AJAX)
   ========================================================== */
$base_sel  = "x.id, x.subtype, x.beneficiary_nm, x.accunt_type, x.account_no,
              x.banknm, x.branchnam, x.domtic_ifsc, x.swift_code, x.apvl_status,
              x.stage_no, x.created_by, x.creation_on, x.benecode, x.from_where,
              x.api_message, x.import_type, x.bulk_beneficiary_nm_un, x.import_id,
              x.org_id, x.prj_id, x.subprj_id, y.subtypenm, z.fullname AS creator_fullname";
$base_from = " FROM `fin_beneficiary_accuntdtls` x
               INNER JOIN `mstr_emp` z ON x.`created_by` = z.`id`
               LEFT JOIN `fin_grouping_subtype` y ON x.`subtype` = y.`id`
               WHERE x.`entry_stats`='1' ";

$ben_type    = $_GET['ben_type']    ?? '';
$fcreated_by = $_GET['created_by']  ?? '';
$fstatus     = $_GET['status']      ?? '';
$fsubtyp_id  = $_GET['subtyp_id']   ?? '';
$fbenef_id   = $_GET['benificry_id'] ?? '';
$faccunt_typ = $_GET['accunt_type'] ?? '';
$fbnk_nm     = $_GET['bnk_nm']      ?? '';
$faacct_no   = $_GET['account_no']  ?? '';
$faltbsurch  = $_GET['altbsurch']   ?? '';

/* Default from/to date = current year (used for pre-filling the inputs) */
$default_fdate = !empty($_GET['from_date']) ? $_GET['from_date'] : date('Y-01-01');
$default_tdate = !empty($_GET['to_date'])   ? $_GET['to_date']   : date('Y-12-31');

if ($ben_type == 'approve')      $result1 = "SELECT $base_sel $base_from AND x.apvl_status='1'";
else if ($ben_type == 'pending') $result1 = "SELECT $base_sel $base_from AND (x.apvl_status='2' OR x.apvl_status='0')";
else if ($ben_type == 'hold')    $result1 = "SELECT $base_sel $base_from AND x.apvl_status='4'";
else if ($ben_type == 'release') $result1 = "SELECT $base_sel $base_from AND x.apvl_status='5'";
else if ($ben_type == 'reject')  $result1 = "SELECT $base_sel $base_from AND x.apvl_status='6'";
else if ($ben_type == 'recheck') $result1 = "SELECT $base_sel $base_from AND x.apvl_status='3' AND x.created_by='$sessionid'";
else                             $result1 = "SELECT $base_sel $base_from";
?>
<title>Beneficiary Account List : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/grouping/css/common_css.css" rel="stylesheet">

<script>
  /* ---------------------------------------------------------
     Populate Beneficiary dropdown based on selected SubType
     --------------------------------------------------------- */
  function getBeneficiarydtls() {
    var subtyp_id = $('#subtyp_id').val();
    var prev_benef = $('#benificry_id').val(); /* preserve current selection */
    if (subtyp_id != '') {
      $.ajax({
        url: 'get_beneficiarydtls.php',
        data: {
          action: "beneficiary_filter",
          subtyp_id: subtyp_id
        },
        type: 'POST',
        success: function(response) {
          $("#benificry_id").html($.trim(response));
          if (prev_benef) $("#benificry_id").val(prev_benef);
        },
        error: function(xhr, status, err) {
          console.error('getBeneficiarydtls error:', err, xhr.responseText);
        }
      });
    } else {
      $("#benificry_id").html("<option value=''>Select Beneficiary</option>");
    }
  }

  /* ---------------------------------------------------------
     Populate Account Number dropdown based on selected SubType
     --------------------------------------------------------- */
  function getAccountdtls() {
    var subtyp_id = $('#subtyp_id').val();
    var prev_acct = $('#account_no').val(); /* preserve current selection */
    if (subtyp_id != '') {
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
</script>

<div id="page-wrapper">
  <section class="top-sec" id="pageContent">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 class="alert-success my-1 p-1 text-center">Beneficiary Account List</h4>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
        <div class="panel tabbed-panel panel-info">
          <div class="panel-heading clearfix p-0">

            <!-- TABS -->
            <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12 pull-left px-2">
              <?php
              $atv    = ($ben_type == '')        ? 'active' : '';
              $aatv   = ($ben_type == 'approve') ? 'active' : '';
              $patv   = ($ben_type == 'pending') ? 'active' : '';
              $hatv   = ($ben_type == 'hold')    ? 'active' : '';
              $relatv = ($ben_type == 'release') ? 'active' : '';
              $ratv   = ($ben_type == 'reject')  ? 'active' : '';
              $reatv  = ($ben_type == 'recheck') ? 'active' : '';
              ?>
              <ul class="nav nav-tabs">
                <li class="<?= $atv ?>"><a href="beneficiary_acuntlist.php">All <span class="badge"><?= $all_count ?></span></a></li>
                <li class="<?= $aatv ?>"><a href="beneficiary_acuntlist.php?ben_type=approve">Approved <span class="badge"><?= $approved_count ?></span></a></li>
                <li class="<?= $patv ?>"><a href="beneficiary_acuntlist.php?ben_type=pending">Pending <span class="badge"><?= $pcount ?></span></a></li>
                <li class="<?= $hatv ?>"><a href="beneficiary_acuntlist.php?ben_type=hold">Hold <span class="badge"><?= $hold_count ?></span></a></li>
                <li class="<?= $relatv ?>"><a href="beneficiary_acuntlist.php?ben_type=release">Release <span class="badge"><?= $release_count ?></span></a></li>
                <li class="<?= $ratv ?>"><a href="beneficiary_acuntlist.php?ben_type=reject">Reject <span class="badge"><?= $reject_count ?></span></a></li>
                <li class="<?= $reatv ?>"><a href="beneficiary_acuntlist.php?ben_type=recheck">Recheck <span class="badge"><?= $recheck_count ?></span></a></li>
              </ul>
            </div>

            <input type="hidden" name="ben_type" id="ben_type" value="<?= $ben_type ?>">
            <input type="hidden" name="menuid" id="menuid" value="<?= $menuid ?>">

            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
              <div class="list_icon text-right mt-1">
                <a class="btn btn-social-icon" onclick="downloadpdf_bene(<?= $sessionid ?>)" target="_blank" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color:#c12f2f;"></i></a>
                <a class="btn btn-social-icon" onclick="downloadexcel_all(<?= $sessionid ?>)" title="Download Excel All"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i></a>
                <a class="btn btn-social-icon" onclick="downloadexcel(<?= $sessionid ?>)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i></a>
              </div>
            </div>
          </div>

          <div class="panel-body p-0">
            <div class="tab-content">
              <div class="tab-pane fade active in">
                <!-- FILTER -->
                <div class="panel-heading">
                  <div class="row">
                    <form method="get" action="">
                      <div class="form-row">

                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1 mb-1">
                          <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date"
                            value="<?= htmlspecialchars($default_fdate) ?>" onchange="load_data('', 0)" />
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1 mb-1">
                          <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date"
                            value="<?= htmlspecialchars($default_tdate) ?>" onchange="load_data('', 0)" />
                        </div>

                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1 mb-1">
                          <select name="subtyp_id" id="subtyp_id" class="form-control select2"
                            onchange="load_data('', 0); getBeneficiarydtls(); getAccountdtls();">
                            <option value="">Select SubType</option>
                            <?php
                            $q = mysqli_query($con, "SELECT DISTINCT x.subtype, y.subtypenm FROM fin_beneficiary_accuntdtls x LEFT JOIN fin_grouping_subtype y ON x.subtype=y.id WHERE x.entry_stats='1' ORDER BY y.subtypenm");
                            while ($f = mysqli_fetch_object($q)) {
                              $sel = ($fsubtyp_id == $f->subtype) ? 'selected' : '';
                              echo '<option value="' . $f->subtype . '" ' . $sel . '>' . htmlspecialchars($f->subtypenm, ENT_QUOTES, 'UTF-8') . '</option>';
                            }
                            ?>
                          </select>
                        </div>

                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1 mb-1">
                          <select name="benificry_id" id="benificry_id" class="form-control select2" onchange="load_data('', 0)">
                            <option value="">Select Beneficiary</option>
                          </select>
                        </div>

                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1 mb-1">
                          <select name="accunt_type" id="accunt_type" class="form-control select2" onchange="load_data('', 0)">
                            <option value="">Select Account Type</option>
                            <option value="Domestic" <?= ($faccunt_typ == 'Domestic')      ? 'selected' : '' ?>>Domestic</option>
                            <option value="International" <?= ($faccunt_typ == 'International') ? 'selected' : '' ?>>International</option>
                          </select>
                        </div>

                        <!-- Account Number -->
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1 mb-1">
                          <select name="account_no" id="account_no" class="form-control select2" onchange="load_data('', 0)">
                            <option value="">Select Account Number</option>
                            <?php
                            $subtype_cond = ($fsubtyp_id !== '') ? " AND subtype='" . (int)$fsubtyp_id . "'" : '';
                            $qacc = mysqli_query(
                              $con,
                              "SELECT DISTINCT account_no
                               FROM fin_beneficiary_accuntdtls
                               WHERE entry_stats='1' AND account_no <> '' $subtype_cond
                               ORDER BY account_no"
                            );
                            while ($ac = mysqli_fetch_object($qacc)) {
                              $sel = ($faacct_no === $ac->account_no) ? 'selected' : '';
                              echo '<option value="' . htmlspecialchars($ac->account_no, ENT_QUOTES, 'UTF-8') . '" ' . $sel . '>'
                                . htmlspecialchars($ac->account_no, ENT_QUOTES, 'UTF-8')
                                . '</option>';
                            }
                            ?>
                          </select>
                        </div>

                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-2 mb-1">
                          <select name="bnk_nm" id="bnk_nm" class="form-control select2" onchange="load_data('', 0)">
                            <option value="">Select Bank Name</option>
                            <?php
                            $q = mysqli_query($con, "SELECT DISTINCT banknm FROM fin_beneficiary_accuntdtls WHERE banknm!='' ORDER BY banknm");
                            while ($f = mysqli_fetch_object($q)) {
                              $sel = ($fbnk_nm == $f->banknm) ? 'selected' : '';
                              echo '<option value="' . htmlspecialchars($f->banknm, ENT_QUOTES, 'UTF-8') . '" ' . $sel . '>' . htmlspecialchars($f->banknm, ENT_QUOTES, 'UTF-8') . '</option>';
                            }
                            ?>
                          </select>
                        </div>

                        <!-- Created By -->
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-2 mb-1">
                          <select name="created_by" id="created_by" class="form-control select2" onchange="load_data('', 0)">
                            <option value="">Select Created By</option>
                            <?php
                            $q = mysqli_query($con, "SELECT DISTINCT x.created_by AS cid, z.fullname
                                                     FROM fin_beneficiary_accuntdtls x
                                                     INNER JOIN mstr_emp z ON x.created_by = z.id
                                                     WHERE x.entry_stats='1' ORDER BY z.fullname");
                            while ($f = mysqli_fetch_object($q)) {
                              $sel = ($fcreated_by == $f->cid) ? 'selected' : '';
                              echo '<option value="' . $f->cid . '" ' . $sel . '>' . htmlspecialchars($f->fullname, ENT_QUOTES, 'UTF-8') . '</option>';
                            }
                            ?>
                          </select>
                        </div>

                        <!-- Status -->
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-2 mb-1">
                          <select name="status" id="status" class="form-control select2" onchange="load_data('', 0)">
                            <option value="">Select Status</option>
                            <option value="0" <?= ($fstatus === '0') ? 'selected' : '' ?>>Request Raised</option>
                            <option value="1" <?= ($fstatus === '1') ? 'selected' : '' ?>>Approved</option>
                            <option value="2" <?= ($fstatus === '2') ? 'selected' : '' ?>>Pending</option>
                            <option value="3" <?= ($fstatus === '3') ? 'selected' : '' ?>>Recheck</option>
                            <option value="4" <?= ($fstatus === '4') ? 'selected' : '' ?>>Hold</option>
                            <option value="5" <?= ($fstatus === '5') ? 'selected' : '' ?>>Release</option>
                            <option value="6" <?= ($fstatus === '6') ? 'selected' : '' ?>>Reject</option>
                          </select>
                        </div>

                        <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 mt-2 mb-1">
                          <div class="form-group input-group mb-1">
                            <input type="text" id="altbsurch" class="form-control"
                              placeholder="Search.. (beneficiary name / account no / benecode / IFSC / SWIFT / emp code / DD-MM-YYYY)"
                              onkeyup="load_data('', 0)"
                              value="<?= htmlspecialchars($faltbsurch, ENT_QUOTES, 'UTF-8') ?>">
                            <span class="input-group-btn">
                              <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i></button>
                            </span>
                          </div>
                        </div>
                        <div class="col-lg-1 col-md-2 col-sm-2 col-xs-5 mt-2 mb-1">
                          <select class="form-control" id="maxRows" onchange="load_data(1,'','')">
                            <option value="10" <?= (($_SESSION['maxRow'] ?? '') == '10'  ? 'selected' : '') ?>>10</option>
                            <option value="25" <?= (($_SESSION['maxRow'] ?? '') == '25'  ? 'selected' : '') ?>>25</option>
                            <option value="50" <?= (($_SESSION['maxRow'] ?? '') == '50'  ? 'selected' : '') ?>>50</option>
                            <option value="100" <?= (($_SESSION['maxRow'] ?? '') == '100' ? 'selected' : '') ?>>100</option>
                            <option value="200" <?= (($_SESSION['maxRow'] ?? '') == '200' ? 'selected' : '') ?>>200</option>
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
                        <div class="col-lg-1 col-md-1 col-sm-2 col-xs-3 mt-2 mb-1">
                          <input type="button" value="Clear" class="btn btn-success form-control" onclick="srclear()">
                        </div>
                      </div>
                    </form>
                  </div>
                </div>

                <!-- TABLE -->
                <div class="table-responsive">
                  <table class="table table-striped table-bordered table-hover w-100" id="pro_id" style="overflow-x:auto;">
                    <thead class="bg-dark" style="position: sticky; top:0; z-index:1;">
                      <tr>
                        <th class="text-center sorting">Sl No.</th>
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

                        <?php echo getApprover_delay_dynamic_th($con, $histrytable, $stageColNmHistory); ?>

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

    <!-- Bulk Import Modal -->
    <div class="modal fade" id="uploadForm" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-3 border-0">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title fw-bold">Bulk Import</h5>
            <button type="button" class="btn-close btn-close-white pull-right" data-dismiss="modal"></button>
          </div>
          <form id="excelUploadForm" enctype="multipart/form-data">
            <div class="modal-body">
              <div class="form-group mb-3">
                <label class="fw-semibold">Select Excel File:</label>
                <input type="file" name="excel_file" id="excel_file" class="form-control border-primary" accept=".xls">
                <small class="text-muted">Allowed: .xls</small>
              </div>
              <div class="mb-3 text-center"><a href="sample_bene_bulk.xls" class="btn btn-link fw-bold">Download Sample</a></div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-success fw-bold px-4" id="uploadBtn">Upload</button>
              <button type="button" class="btn btn-outline-secondary fw-bold px-4" data-dismiss="modal">Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>

<?php
require_once('mng_benecode/function_ajax.php');
require_once('../../new_footer.php');
?>
<script src="../js/metisMenu.min.js"></script>
<script src="../js/startmin.js"></script>
<script>
  var module = "Master Data";
  var sub_module = "Finance";
  var sub_sub_module = "Beneficiary Addition";
  var sub_sub_module2 = "Beneficiary Account List";
  var module_dtls = "master_fin/beneficiary_new/beneficiary_acuntlist.php";
  var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
  var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";

  /* ==========================================================
     Escape helper — prevents a single quote in a filter from
     breaking the generated SQL string (belt-and-braces only;
     real protection must live in benificiary_list_ajax.php).
     ========================================================== */
  function esc(v) {
    if (v === null || v === undefined) return '';
    return String(v).replace(/'/g, "''");
  }

  $(document).ready(function() {
    let isUploading = false;
    $('#uploadForm').on('hide.bs.modal', function(e) {
      if (isUploading) {
        alert("Upload in progress.");
        e.preventDefault();
        return false;
      }
    });
    $('#uploadForm').on('hidden.bs.modal', function() {
      $("#excelUploadForm")[0].reset();
    });
    $("#excelUploadForm").on("submit", function(e) {
      e.preventDefault();
      var fd = new FormData(this);
      isUploading = true;
      $("#uploadBtn").prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i> Uploading...');
      $.ajax({
        url: "ajaxbulkimportbenef.php",
        type: "POST",
        data: fd,
        processData: false,
        contentType: false,
        success: function(response) {
          if (response && response.startsWith("{")) {
            var r = JSON.parse(response);
            if (r.status === "success") {
              alert(r.message);
              window.location.reload();
            } else alert("Error: " + r.message);
          } else alert("Unexpected: " + response);
          $("#excelUploadForm")[0].reset();
        },
        error: function(xhr, status, error) {
          alert("Upload failed: " + error);
          $("#excelUploadForm")[0].reset();
        },
        complete: function() {
          isUploading = false;
          $("#uploadBtn").prop("disabled", false).text("Upload");
        }
      });
    });

    /* If a SubType is already selected (reload / filter persistence),
       populate BOTH the Beneficiary and Account Number dropdowns. */
    if ($('#subtyp_id').val() != '') {
      getBeneficiarydtls();
      getAccountdtls();
    }

    /* Initial load — page 1, current-year default is already in the inputs */
    load_data(1, '');
  });

  function srclear() {
    $("#from_date").val("<?= date('Y-01-01') ?>");
    $("#to_date").val("<?= date('Y-12-31') ?>");
    $("#altbsurch").val("");
    $("#subtyp_id, #benificry_id, #account_no, #accunt_type, #bnk_nm, #created_by, #status").val("");
    load_data(1, '');
  }

  function load_data(current, start) {
    var limit = $('#maxRows').val();
    var ben_type = $('#ben_type').val();
    var query = <?php echo json_encode($result1); ?>;

    /* Normalise page / start */
    if (current === undefined || current === null || current === '' || current === 0) {
      current = 1;
    }
    if (start === undefined || start === null || start === '') {
      start = <?= json_encode($_SESSION['pgNum'] ?? 1) ?>;
    }

    /* filters */
    var fdt = $('#from_date').val(),
      tdt = $('#to_date').val(),
      subtyp = $('#subtyp_id').val(),
      benef = $('#benificry_id').val(),
      atype = $('#accunt_type').val(),
      acct = $('#account_no').val(),
      bnk = $('#bnk_nm').val(),
      srch = $('#altbsurch').val(),
      cby = $('#created_by').val(),
      sts = $('#status').val();

    /* Current-year default (if user clears both dates) */
    if (!fdt && !tdt) {
      fdt = "<?= date('Y-01-01') ?>";
      tdt = "<?= date('Y-12-31') ?>";
    }

    /* Detect once: is the master search itself a DD-MM-YYYY date?
       If yes, skip the range filter — the specific date is applied
       via the master-search block. */
    var isDateSearch = /^\d{2}-\d{2}-\d{4}$/.test(srch);

    if (!isDateSearch) {
      if (fdt && tdt) query += " AND CAST(x.creation_on AS DATE) BETWEEN '" + esc(fdt) + "' AND '" + esc(tdt) + "'";
      else if (fdt) query += " AND CAST(x.creation_on AS DATE) >= '" + esc(fdt) + "'";
      else if (tdt) query += " AND CAST(x.creation_on AS DATE) <= '" + esc(tdt) + "'";
    }

    if (subtyp != '') query += " AND x.subtype='" + esc(subtyp) + "'";
    if (benef != '') query += " AND x.beneficiary_nm='" + esc(benef) + "'";
    if (acct != '') query += " AND x.account_no='" + esc(acct) + "'";
    if (atype != '') query += " AND x.accunt_type='" + esc(atype) + "'";
    if (bnk != '') query += " AND x.banknm='" + esc(bnk) + "'";
    if (cby != '') query += " AND x.created_by='" + esc(cby) + "'";
    if (sts != '') query += " AND x.apvl_status='" + esc(sts) + "'";

    /* ---- MASTER SEARCH — benecode + IFSC/SWIFT + employee code
            + beneficiary name + DD-MM-YYYY date ---- */
    if (srch != '') {
      var s = esc(srch);
      var sl = String(srch).toLowerCase();

      /* Date expression — only when the input is DD-MM-YYYY */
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
        "SELECT 1 FROM hr_employee_service_register esr " +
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

    /* ---- pg_type mapping ---- */
    var pg_type = 'all';
    if (ben_type === 'approve') pg_type = 'approve';
    else if (ben_type === 'pending') pg_type = 'approve_pending_list';
    else if (ben_type === 'hold') pg_type = 'hold';
    else if (ben_type === 'release') pg_type = 'release';
    else if (ben_type === 'reject') pg_type = 'reject';
    else if (ben_type === 'recheck') pg_type = 'recheck';

    $.ajax({
      url: "benificiary_list_ajax.php",
      method: "POST",
      data: {
        query: query,
        page: current,
        limit: limit,
        pageNam: "beneficiary_acuntlist",
        start: start,
        pg_type: pg_type,
        menuid: <?= json_encode($menuid) ?>
      },
      beforeSend: function() {
        $('tbody').html(
          '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
        );
      },
      success: function(data) {
        var obj = JSON.parse(data);
        $('tbody').html(obj.tbl);
        $('#table_rows').html(obj.pgHtml);
      },
      error: function(x, s, e) {
        console.error('AJAX err', e, x.responseText);
      }
    });
  }

  function navPage(current) {
    load_data(current, '');
  }

  /* ---------- Export helpers ---------- */
  function _exportParams(empid) {
    return "&created_by=" + encodeURIComponent($('#created_by').val()) +
      "&status=" + encodeURIComponent($('#status').val()) +
      "&from_date=" + encodeURIComponent($('#from_date').val()) +
      "&to_date=" + encodeURIComponent($('#to_date').val()) +
      "&subtyp_id=" + encodeURIComponent($('#subtyp_id').val()) +
      "&account_no=" + encodeURIComponent($('#account_no').val()) +
      "&benificry_id=" + encodeURIComponent($('#benificry_id').val()) +
      "&accunt_type=" + encodeURIComponent($('#accunt_type').val()) +
      "&bnk_nm=" + encodeURIComponent($('#bnk_nm').val()) +
      "&empid=" + encodeURIComponent(empid) +
      "&altbsurch=" + encodeURIComponent($('#altbsurch').val());
  }

  function downloadexcel(empid) {
    window.location.replace("<?= SITE_URL ?>/basic/master_fin/beneficiary_new/benificiary_excel.php?page=all&delay=1&id=" +
      getTabId($('#ben_type').val()) + _exportParams(empid));
    allActivity('Excel Data');
  }
/* ============================================================
   Column visibility filter
   ============================================================ */
$(document).ready(function() {
    var tableSelector = '#pro_id';   // ← change per page:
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
        var value  = event.target.value;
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
            var idx = th.indexOf(value) + 1;   // th list is 1-based for nth-child
            $(tableSelector + ' td:nth-child(' + idx + '), '
              + tableSelector + ' th:nth-child(' + idx + ')').toggle();
        }
    }
    $form.on('change', toggleColumn);

    $(".table_filtericon").on("click", function() {
        $(".table_column_filter").toggleClass("open");
    });
});
  function downloadexcel_all(empid) {
    window.location.replace("<?= SITE_URL ?>/basic/master_fin/beneficiary_new/benificiary_excel_withallfields.php?page=all&id=" +
      getTabId($('#ben_type').val()) + _exportParams(empid));
    allActivity('All Excel Data');
  }

  function downloadpdf_bene(empid) {
    window.location.replace("<?= SITE_URL ?>/basic/master_fin/beneficiary_new/benificiary_pdf.php?id=" +
      getTabId($('#ben_type').val()) + _exportParams(empid));
    allActivity('PDF Data');
  }

  function getTabId(v) {
    if (v == '') return '10';
    if (v == 'approve') return 1;
    if (v == 'pending') return 0;
    if (v == 'hold') return 4;
    if (v == 'release') return 5;
    if (v == 'reject') return 6;
    if (v == 'recheck') return 3;
    return v;
  }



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
</body>

</html>