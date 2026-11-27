<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
$sessionid = $_SESSION['ERP_SESS_ID'];
$fbeneficiary = $_GET['beneficiary_nm'] ?? '';
$faccount_type = $_GET['accunt_type'] ?? '';
$fbank_name = $_GET['banknm'] ?? '';
$fcreated_by = $_GET['created_by'] ?? '';
$fstatus = $_GET['status'] ?? '';
$faccount_no = $_GET['account_no'] ?? '';
$ffdate  = !empty($_GET['fdate']) ? $_GET['fdate'] : date('Y-01-01');
$ftodate = !empty($_GET['edate']) ? $_GET['edate'] : date('Y-12-31');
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
   Per-user counts (scoped to created_by = sessionid)
   ========================================================== */
$r_all = mysqli_query($con, "SELECT COUNT(*) AS c FROM `fin_beneficiary_accuntdtls` WHERE `entry_stats`='1' AND `created_by`='$sessionid'");
$all_count = ($r_all && ($_r = mysqli_fetch_object($r_all))) ? (int)$_r->c : 0;

$r_pen = mysqli_query($con, "SELECT COUNT(*) AS c FROM `fin_beneficiary_accuntdtls` WHERE `entry_stats`='1' AND `created_by`='$sessionid' AND `apvl_status` IN ('0','2')");
$my_pending_count = ($r_pen && ($_r = mysqli_fetch_object($r_pen))) ? (int)$_r->c : 0;

$r_apv = mysqli_query($con, "SELECT COUNT(*) AS c FROM `fin_beneficiary_accuntdtls` WHERE `entry_stats`='1' AND `created_by`='$sessionid' AND `apvl_status`='1'");
$approved_count = ($r_apv && ($_r = mysqli_fetch_object($r_apv))) ? (int)$_r->c : 0;

$r_hold = mysqli_query($con, "SELECT COUNT(*) AS c FROM `fin_beneficiary_accuntdtls` WHERE `entry_stats`='1' AND `created_by`='$sessionid' AND `apvl_status`='4'");
$hold_count = ($r_hold && ($_r = mysqli_fetch_object($r_hold))) ? (int)$_r->c : 0;

$r_rel = mysqli_query($con, "SELECT COUNT(*) AS c FROM `fin_beneficiary_accuntdtls` WHERE `entry_stats`='1' AND `created_by`='$sessionid' AND `apvl_status`='5'");
$release_count = ($r_rel && ($_r = mysqli_fetch_object($r_rel))) ? (int)$_r->c : 0;

$r_rej = mysqli_query($con, "SELECT COUNT(*) AS c FROM `fin_beneficiary_accuntdtls` WHERE `entry_stats`='1' AND `created_by`='$sessionid' AND `apvl_status`='6'");
$reject_count = ($r_rej && ($_r = mysqli_fetch_object($r_rej))) ? (int)$_r->c : 0;

$r_rch = mysqli_query($con, "SELECT COUNT(*) AS c FROM `fin_beneficiary_accuntdtls` WHERE `entry_stats`='1' AND `created_by`='$sessionid' AND `apvl_status`='3'");
$recheck_count = ($r_rch && ($_r = mysqli_fetch_object($r_rch))) ? (int)$_r->c : 0;

/* ==========================================================
   Base query per tab
   ========================================================== */
$base_sel = "x.id, x.subtype, x.beneficiary_nm, x.accunt_type, x.account_no,
             x.banknm, x.branchnam, x.domtic_ifsc, x.swift_code, x.apvl_status,
             x.stage_no, x.created_by, x.creation_on, x.benecode, x.from_where,
             x.api_message, x.import_type, x.bulk_beneficiary_nm_un, x.import_id,
             x.org_id, x.prj_id, x.subprj_id, y.subtypenm, z.fullname";
$base_from = " FROM `fin_beneficiary_accuntdtls` x
               LEFT JOIN `fin_grouping_subtype` y ON x.subtype = y.id
               LEFT JOIN `mstr_emp` z ON x.created_by = z.id
               WHERE x.entry_stats='1' AND x.created_by='$sessionid' ";

$my_type = $_GET['my_type'] ?? '';
if ($my_type == 'pending')      $result1 = "SELECT $base_sel $base_from AND x.apvl_status IN ('0','2')";
else if ($my_type == 'approve') $result1 = "SELECT $base_sel $base_from AND x.apvl_status = '1'";
else if ($my_type == 'hold')    $result1 = "SELECT $base_sel $base_from AND x.apvl_status = '4'";
else if ($my_type == 'release') $result1 = "SELECT $base_sel $base_from AND x.apvl_status = '5'";
else if ($my_type == 'reject')  $result1 = "SELECT $base_sel $base_from AND x.apvl_status = '6'";
else if ($my_type == 'recheck') $result1 = "SELECT $base_sel $base_from AND x.apvl_status = '3'";
else                            $result1 = "SELECT $base_sel $base_from";
?>
<title>My Beneficiary Account List : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/grouping/css/common_css.css" rel="stylesheet">

<div id="page-wrapper">
  <section class="top-sec" id="pageContent">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 class="alert-success my-1 p-1 text-center">My Beneficiary Account List</h4>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
        <div class="panel tabbed-panel panel-info">
          <div class="panel-heading clearfix p-0">

            <!-- TABS -->
            <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12 pull-left px-2">
              <?php
              $atv    = ($my_type == '')        ? 'active' : '';
              $patv   = ($my_type == 'pending') ? 'active' : '';
              $aatv   = ($my_type == 'approve') ? 'active' : '';
              $hatv   = ($my_type == 'hold')    ? 'active' : '';
              $relatv = ($my_type == 'release') ? 'active' : '';
              $ratv   = ($my_type == 'reject')  ? 'active' : '';
              $reatv  = ($my_type == 'recheck') ? 'active' : '';
              ?>
              <ul class="nav nav-tabs">
                <li class="<?= $atv ?>"><a href="my_beneficiary_accountlist.php">All <span class="badge"><?= $all_count ?></span></a></li>
                <li class="<?= $patv ?>"><a href="my_beneficiary_accountlist.php?my_type=pending">Pending <span class="badge"><?= $my_pending_count ?></span></a></li>
                <li class="<?= $aatv ?>"><a href="my_beneficiary_accountlist.php?my_type=approve">Approved <span class="badge"><?= $approved_count ?></span></a></li>
                <li class="<?= $hatv ?>"><a href="my_beneficiary_accountlist.php?my_type=hold">Hold <span class="badge"><?= $hold_count ?></span></a></li>
                <li class="<?= $relatv ?>"><a href="my_beneficiary_accountlist.php?my_type=release">Release <span class="badge"><?= $release_count ?></span></a></li>
                <li class="<?= $ratv ?>"><a href="my_beneficiary_accountlist.php?my_type=reject">Reject <span class="badge"><?= $reject_count ?></span></a></li>
                <li class="<?= $reatv ?>"><a href="my_beneficiary_accountlist.php?my_type=recheck">Recheck <span class="badge"><?= $recheck_count ?></span></a></li>
              </ul>
            </div>

            <input type="hidden" name="my_type" id="my_type" value="<?= $my_type ?>">
            <input type="hidden" name="menuid" id="menuid" value="<?= $menuid ?>">



            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
              <div class="list_icon text-right mt-1">
                <a class="btn btn-social-icon" onclick="downloadpdf_bene(<?= $sessionid ?>)" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color:#c12f2f;"></i></a>
                <a class="btn btn-social-icon" onclick="downloadexcel_all(<?= $sessionid ?>)" title="Download Excel All"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i></a>
                <a class="btn btn-social-icon" onclick="downloadexcel(<?= $sessionid ?>)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i></a>
                <a href="addbeneficiary_accunt.php?menuid=<?= $menuid ?>" class="btn btn-primary btn-xs fw-bolder">Add</a>
                <a href="javascript:void(0);" class="btn btn-primary btn-xs fw-bolder" data-toggle="modal" data-target="#uploadForm">Bulk Import</a>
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
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                          <input type="date" name="fdate" class="form-control" id="fdate" placeholder="From Date"
                            value="<?= htmlspecialchars($ffdate, ENT_QUOTES, 'UTF-8') ?>"
                            oninput="load_data('', '')">
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                          <input type="date" name="edate" class="form-control" id="todate" placeholder="To Date"
                            value="<?= htmlspecialchars($ftodate, ENT_QUOTES, 'UTF-8') ?>"
                            oninput="load_data('', '')">
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                          <select name="subtyp_id" id="subtyp_id" class="form-control select2"
                            onchange="getBeneficiarydtls(); getAccountdtls(); load_data('', '')">
                            <option value="">Select SubType</option>
                            <?php
                            $q = mysqli_query($con, "SELECT DISTINCT x.subtype, y.subtypenm FROM fin_beneficiary_accuntdtls x LEFT JOIN fin_grouping_subtype y ON x.subtype=y.id WHERE x.created_by='$sessionid' AND x.entry_stats='1' ORDER BY y.subtypenm");
                            while ($f = mysqli_fetch_object($q)) {
                              $sel = ($fsubtyp_id == $f->subtype) ? 'selected' : '';
                              echo '<option value="' . $f->subtype . '" ' . $sel . '>' . htmlspecialchars($f->subtypenm, ENT_QUOTES, 'UTF-8') . '</option>';
                            }
                            ?>
                          </select>
                        </div>

                        <!-- Account Number -->
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                          <select name="account_no" id="account_no" class="form-control select2"
                            onchange="load_data('', '')">
                            <option value="">Select Account Number</option>
                            <?php
                            $subtype_cond = ($fsubtyp_id !== '') ? " AND subtype='" . (int)$fsubtyp_id . "'" : '';
                            $qacc = mysqli_query(
                              $con,
                              "SELECT DISTINCT account_no
       FROM fin_beneficiary_accuntdtls
       WHERE created_by='$sessionid'
         AND entry_stats='1'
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
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                          <select name="accunt_type" id="accunt_type" class="form-control select2" onchange="load_data('', '')">
                            <option value="">Select Account Type</option>
                            <option value="Domestic">Domestic</option>
                            <option value="International">International</option>
                          </select>
                        </div>
                        <!-- Beneficiary -->
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                          <select id="beneficiary_nm" class="form-control select2"
                            onchange="load_data('', '')">
                            <option value="">Select Beneficiary</option>
                            <?php
                            $bene_subtypes = mysqli_query($con, "
            SELECT DISTINCT s.id, s.subtypenm, s.lnkwith, s.col_nm
            FROM fin_grouping_subtype s
            INNER JOIN fin_beneficiary_accuntdtls x ON x.subtype = s.id
            WHERE x.created_by = '$sessionid'
              AND x.entry_stats = '1'
            ORDER BY s.subtypenm
        ");

                            while ($bs = mysqli_fetch_object($bene_subtypes)) {
                              $tableName = $bs->lnkwith;
                              $columnName = $bs->col_nm;

                              if (
                                !preg_match('/^[a-zA-Z0-9_]+$/', $tableName) ||
                                !preg_match('/^[a-zA-Z0-9_]+$/', $columnName)
                              ) {
                                continue;
                              }

                              $sid = (int)$bs->id;
                              $bene_result = mysqli_query($con, "
                SELECT DISTINCT b.id, b.`$columnName` AS beneficiary_label
                FROM `$tableName` b
                INNER JOIN fin_beneficiary_accuntdtls x
                    ON x.beneficiary_nm = b.id
                   AND x.subtype = '$sid'
                WHERE x.created_by = '$sessionid'
                  AND x.entry_stats = '1'
                ORDER BY b.`$columnName`
            ");

                              if ($bene_result) {
                                while ($bene = mysqli_fetch_object($bene_result)) {
                                  // Include subtype ID because beneficiary IDs may repeat across tables.
                                  $value = $sid . ':' . $bene->id;
                                  $selected = ($fbeneficiary == $value) ? 'selected' : '';
                                  $label = $bs->subtypenm . ' - ' . $bene->beneficiary_label;

                                  echo '<option value="' .
                                    htmlspecialchars($value, ENT_QUOTES, 'UTF-8') .
                                    '" ' . $selected . '>' .
                                    htmlspecialchars($label, ENT_QUOTES, 'UTF-8') .
                                    '</option>';
                                }
                              }
                            }
                            ?>
                          </select>
                        </div>

                        <!-- Bank Name -->
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-2 mb-1">
                          <select id="banknm" class="form-control select2"
                            onchange="load_data('', '')">
                            <option value="">Select Bank Name</option>
                            <?php
                            $banks = mysqli_query($con, "
                              SELECT DISTINCT banknm
                              FROM fin_beneficiary_accuntdtls
                              WHERE created_by = '$sessionid'
                                AND entry_stats = '1'
                                AND banknm <> ''
                              ORDER BY banknm
                          ");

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
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-2 mb-1">
                          <select id="created_by" class="form-control select2"
                            onchange="load_data('', '')">
                            <option value="">Select Created By</option>
                            <?php
                            $creators = mysqli_query($con, "
                                SELECT DISTINCT x.created_by, z.fullname
                                FROM fin_beneficiary_accuntdtls x
                                INNER JOIN mstr_emp z ON x.created_by = z.id
                                WHERE x.created_by = '$sessionid'
                                  AND x.entry_stats = '1'
                                ORDER BY z.fullname
                            ");

                            while ($creator = mysqli_fetch_object($creators)) {
                              $selected = ($fcreated_by == $creator->created_by) ? 'selected' : '';
                              echo '<option value="' . (int)$creator->created_by . '" ' .
                                $selected . '>' .
                                htmlspecialchars($creator->fullname, ENT_QUOTES, 'UTF-8') .
                                '</option>';
                            }
                            ?>
                          </select>
                        </div>

                        <!-- Status -->
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-2 mb-1">
                          <select id="status" class="form-control select2"
                            onchange="load_data('', '')">
                            <option value="">Select Status</option>
                            <?php
                            $statuses = [
                              '0' => 'Request Raised',
                              '1' => 'Approved',
                              '2' => 'Pending',
                              '3' => 'Recheck',
                              '4' => 'Hold',
                              '5' => 'Release',
                              '6' => 'Reject'
                            ];

                            foreach ($statuses as $value => $label) {
                              $selected = ((string)$fstatus === (string)$value) ? 'selected' : '';
                              echo '<option value="' . $value . '" ' . $selected . '>' .
                                $label . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-2 mb-1">
                          <div class="form-group input-group mb-1">
                            <input type="text" id="altbsurch" class="form-control" placeholder="Search" onkeyup="load_data('', '')">
                            <span class="input-group-btn">
                              <button class="btn btn-default" type="button" onClick="load_data('', '')"><i class="fa-duotone fa-magnifying-glass"></i></button>
                            </span>
                          </div>

                        </div>
                        <div class="col-lg-1 col-md-2 col-sm-2 col-xs-5 mt-2 mb-1">
                          <select class="form-control select2" id="maxRows" onchange="load_data(1,'')">
                            <option value="10" <?= (($_SESSION['maxRow'] ?? '') == '10'  ? 'selected' : '') ?>>10</option>
                            <option value="25" <?= (($_SESSION['maxRow'] ?? '') == '25'  ? 'selected' : '') ?>>25</option>
                            <option value="50" <?= (($_SESSION['maxRow'] ?? '') == '50'  ? 'selected' : '') ?>>50</option>
                            <option value="100" <?= (($_SESSION['maxRow'] ?? '') == '100' ? 'selected' : '') ?>>100</option>
                            <option value="200" <?= (($_SESSION['maxRow'] ?? '') == '200' ? 'selected' : '') ?>>200</option>
                          </select>
                        </div>


                        <!-- NEW: filter column (matches Vendor page layout) -->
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
                      </div>
                    </form>
                  </div>
                </div>

                <!-- TABLE — 18 columns, no delay -->
                <div class="table-responsive">
                  <table class="table table-striped table-bordered table-hover w-100" id="MyBeneLst">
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

<script>
  var module = "Master Data";
  var sub_module = "Finance";
  var sub_sub_module = "Beneficiary Addition";
  var sub_sub_module2 = "My Beneficiary Account List";
  var module_dtls = "master_fin/beneficiary_new/my_beneficiary_accountlist.php";
  var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
  var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";

  /* ---- Bulk Import ---- */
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
  });

  function esc(v) {
    if (v === null || v === undefined) return '';
    return String(v).replace(/'/g, "''");
  }

  /* ---------------------------------------------------------
     Populate Beneficiary dropdown for the selected SubType
     --------------------------------------------------------- */
  function getBeneficiarydtls() {
    var subtyp_id = $('#subtyp_id').val();
    var prev_benef = $('#beneficiary_nm').val();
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
          if (prev_benef && $("#beneficiary_nm option[value='" + prev_benef + "']").length) {
            $("#beneficiary_nm").val(prev_benef);
          }
        },
        error: function(xhr, status, err) {
          console.error('getBeneficiarydtls error:', err, xhr.responseText);
        }
      });
    } else {
      $("#beneficiary_nm").html("<option value=''>Select Beneficiary</option>");
    }
  }

  /* ---------------------------------------------------------
     Populate Account Number dropdown for the selected SubType
     --------------------------------------------------------- */
  function getAccountdtls() {
    var subtyp_id = $('#subtyp_id').val();
    var prev_acct = $('#account_no').val();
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
          if (prev_acct && $("#account_no option[value='" + prev_acct + "']").length) {
            $("#account_no").val(prev_acct);
          }
        },
        error: function(xhr, status, err) {
          console.error('getAccountdtls error:', err, xhr.responseText);
        }
      });
    } else {
      $("#account_no").html("<option value=''>Select Account Number</option>");
    }
  }
  /* ============================================================
     Column visibility filter
     ============================================================ */
  $(document).ready(function() {
    var tableSelector = '#MyBeneLst'; // ← change per page:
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
  /* ---- Data load ---- */
  function load_data(current, start) {
    var limit = $('#maxRows').val();
    var my_type = $('#my_type').val();
    var query = <?php echo json_encode($result1); ?>;

    if (start === "") start = "<?= $_SESSION['pgNum'] ?? 1 ?>";

    var fdt = $('#fdate').val(),
      tdt = $('#todate').val();
    var subtyp = $('#subtyp_id').val();
    var acct = $('#account_no').val();
    var atype = $('#accunt_type').val();
    var beneficiary = $('#beneficiary_nm').val();
    var bankName = $('#banknm').val();
    var createdBy = $('#created_by').val();
    var status = $('#status').val();
    var altbsurch = $('#altbsurch').val();


    var isDateSearchRange = /^\d{2}-\d{2}-\d{4}$/.test(altbsurch);

    if (!isDateSearchRange) {
      if (fdt && tdt) query += " AND CAST(x.creation_on AS DATE) BETWEEN '" + esc(fdt) + "' AND '" + esc(tdt) + "'";
      else if (fdt) query += " AND CAST(x.creation_on AS DATE) >= '" + esc(fdt) + "'";
      else if (tdt) query += " AND CAST(x.creation_on AS DATE) <= '" + esc(tdt) + "'";
    }
    if (subtyp != '') {
      query += " AND x.subtype = '" + subtyp + "'";
    }
    if (acct != '') {
      query += " AND x.account_no = '" + esc(acct) + "'";
    }
    if (atype != '') {
      query += " AND x.accunt_type = '" + atype + "'";
    }

    if (beneficiary != '') {
      var beneParts = beneficiary.split(':');
      if (beneParts.length === 2) {
        query += " AND x.subtype = '" + beneParts[0] +
          "' AND x.beneficiary_nm = '" + beneParts[1] + "'";
      }
    }

    if (bankName != '') {
      query += " AND x.banknm = '" + bankName.replace(/'/g, "''") + "'";
    }

    if (createdBy != '') {
      query += " AND x.created_by = '" + createdBy + "'";
    }

    if (status != '') {
      query += " AND x.apvl_status = '" + status + "'";
    }

    /* ---- MASTER SEARCH — benecode + IFSC/SWIFT + employee code
         + beneficiary name + DD-MM-YYYY date ---- */
    if (altbsurch != '') {
      var searchValue = esc(altbsurch);
      var sl = String(altbsurch).toLowerCase();

      /* DD-MM-YYYY date match */
      var isDateSearch = /^\d{2}-\d{2}-\d{4}$/.test(altbsurch);
      var dateExpr = isDateSearch ?
        "DATE_FORMAT(x.creation_on, '%d-%m-%Y') = '" + searchValue + "'" :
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
                    ?>.split('SEARCH').join(searchValue);

      query += " AND (" +
        "x.account_no LIKE '%" + searchValue + "%' " +
        "OR x.banknm LIKE '%" + searchValue + "%' " +
        "OR z.fullname LIKE '%" + searchValue + "%' " +
        "OR y.subtypenm LIKE '%" + searchValue + "%' " +
        "OR x.benecode LIKE '%" + searchValue + "%' " +
        "OR x.from_where LIKE '%" + searchValue + "%' " +
        "OR x.api_message LIKE '%" + searchValue + "%' " +
        "OR x.import_id LIKE '%" + searchValue + "%' " +
        "OR x.domtic_ifsc LIKE '%" + searchValue + "%' " +
        "OR x.swift_code LIKE '%" + searchValue + "%' " +
        "OR x.bulk_beneficiary_nm_un LIKE '%" + searchValue + "%' " +
        (beneOr ? "OR (" + beneOr + ") " : "") +
        (dateExpr ? "OR " + dateExpr + " " : "") +
        "OR EXISTS ( " +
        "SELECT 1 " +
        "FROM hr_employee_service_register esr " +
        "JOIN mstr_emp me ON (me.id = esr.emp_name AND esr.ref_id = 0) " +
        " OR (me.mstr_ref_id = esr.ref_id AND esr.ref_id <> 0) " +
        "WHERE me.id = x.beneficiary_nm " +
        "  AND esr.employee_id LIKE '%" + searchValue + "%' " +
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

    var pg_type = my_type ? my_type : 'all';

    $.ajax({
      url: "benificiary_list_ajax.php",
      method: "POST",
      data: {
        query: query,
        page: current,
        limit: limit,
        start: start,
        pageNam: 'my_beneficiary_accountlist',
        pg_type: pg_type,
        menuid: <?= json_encode($menuid) ?>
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
    load_data(current, '');
  }
  $(document).ready(function() {
    if ($('#subtyp_id').val() !== '') {
      getBeneficiarydtls();
      getAccountdtls();
    }
    load_data(1, '');
  });

  function downloadexcel(empid) {
    window.location.replace("<?= SITE_URL ?>/basic/master_fin/beneficiary_new/benificiary_excel.php?page=my&id=" + getTabId($('#my_type').val()) +
      "&from_date=" + $('#fdate').val() + "&to_date=" + $('#todate').val() +
      "&subtyp_id=" + $('#subtyp_id').val() + "&accunt_type=" + $('#accunt_type').val() +
      "&empid=" + empid + "&altbsurch=" + $('#altbsurch').val());
    allActivity('Excel Data');
  }

  function downloadexcel_all(empid) {
    window.location.replace("<?= SITE_URL ?>/basic/master_fin/beneficiary_new/benificiary_excel_withallfields.php?page=my&id=" + getTabId($('#my_type').val()) +
      "&from_date=" + $('#fdate').val() + "&to_date=" + $('#todate').val() +
      "&subtyp_id=" + $('#subtyp_id').val() + "&accunt_type=" + $('#accunt_type').val() +
      "&empid=" + empid + "&altbsurch=" + $('#altbsurch').val());
    allActivity('All Excel Data');
  }

  function downloadpdf_bene(empid) {
    window.location.replace("<?= SITE_URL ?>/basic/master_fin/beneficiary_new/benificiary_pdf.php?page=my&id=" + getTabId($('#my_type').val()) +
      "&from_date=" + $('#fdate').val() + "&to_date=" + $('#todate').val() +
      "&subtyp_id=" + $('#subtyp_id').val() + "&accunt_type=" + $('#accunt_type').val() +
      "&empid=" + empid + "&altbsurch=" + $('#altbsurch').val());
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
      url: '<?= SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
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
        console.error('Activity log error:', error);
      }
    });
  }
</script>
</body>

</html>