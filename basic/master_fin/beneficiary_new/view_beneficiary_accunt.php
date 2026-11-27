<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
require_once('../../workflownotif.php');
require_once('../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Calcutta");
$sessionid = $_SESSION['ERP_SESS_ID'];

error_reporting(E_ALL);

// Force errors to print to the screen
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
?>
<title>View Beneficiary Account Details : Suryam Group</title>
<?php
$history = "-1";

$id         = $_GET['id'];
$menu_id    = $_GET['menu_id'];
$totalstage = getTotalapprovalstage($con, $menu_id);

/* ---- Retrieve row ---- */
$query = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` 
    FROM `fin_beneficiary_accuntdtls` x 
    LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id 
    LEFT JOIN `mstr_emp` z ON x.created_by=z.id 
    WHERE x.`id`='$id'");
$fetch   = $query->fetch_object();
$main_id = $fetch->id;

$axisbnk_benecode   = !empty($fetch->benecode) ? $fetch->benecode : 'Not Available';
$bnkdtls_attch      = $fetch->bnkdtls_attch;
$bhimscrnshot_attch = $fetch->bhimscrnshot_attch;
$chqbook_attch_bene = $fetch->chqbook_attch;
$verifyStatus_bene  = $fetch->verifyStatus;
$verifyReason_bene  = $fetch->verifyReason;
$subtypenm          = $fetch->subtypenm;
$subtype_id         = $fetch->subtype;
$beneficiary_nmid   = $fetch->beneficiary_nm;
$created_by         = $fetch->created_by;

/* beneficiary name via polymorphic lnkwith */
$sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype_id'");
$res = mysqli_fetch_object($sql);
$lnkwith = $res->lnkwith;
$col_nm  = $res->col_nm;
if ($lnkwith == 'Indivisual') {
    $col_nm  = 'trnscto';
    $lnkwith = "fin_payment_entry";
}
$gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
$fthbnficiary = mysqli_fetch_object($gtbnficiary);
$benificiary_name = $fthbnficiary->$col_nm ?? 'Not Available';

$account_type = $fetch->accunt_type;
$account_no   = $fetch->account_no;
$banknm       = $fetch->banknm;
$branchnam    = $fetch->branchnam;

if ($fetch->accunt_type == 'Domestic') {
    $code      = $fetch->domtic_ifsc;
    $code_name = "IFSC Code";
}
if ($fetch->accunt_type == 'International') {
    $code      = $fetch->swift_code;
    $code_name = "SWIFT Code";
}

$raised_by_nm = !empty(getAllemployeedetails($con, $created_by, true)) ? getAllemployeedetails($con, $created_by, true) : "Not Available";
$created_on   = ($fetch->creation_on != '') ? date('d-m-Y H:i:s', strtotime($fetch->creation_on)) : '';

$deptid      = getdeptid($con, $created_by);
$stage_no    = $fetch->stage_no;
$apvl_status = $fetch->apvl_status;
$reqmsg      = $fetch->reqmsg;

/* ---- from_where ---- */
$from_where_data = $fetch->from_where;
$check_from = '';
if ($from_where_data == '1')      $check_from = 'Operator';
else if ($from_where_data == '2') $check_from = 'Supplier';
else if ($from_where_data == '4') $check_from = 'Vendor';
else if ($from_where_data == '5') $check_from = 'Transporter';
else if ($from_where_data == '6') $check_from = 'Hr';
else if ($from_where_data == '7') $check_from = 'Customer';
else if ($from_where_data == '8') $check_from = 'Others';
else                              $check_from = 'Direct Request';

$file       = $bnkdtls_attch;
$bhimfile   = $bhimscrnshot_attch;
$chqbook_final      = $chqbook_attch_bene;
$verifyStatus_final = $verifyStatus_bene;
$verifyReason_final = $verifyReason_bene;

if (in_array($from_where_data, ['2', '4', '5', '7', '8'])) {
    $sqlCreditor = mysqli_query($con, "SELECT `bnkdtls_attch`, `bhimscrnshot_attch`, `chqbook_attch`, `verifyStatus`, `verifyReason` 
        FROM `creditor_bank_details` 
        WHERE `parent_id`='$beneficiary_nmid' AND `subtype`='$subtype_id'");
    $fetchCreditor = mysqli_fetch_object($sqlCreditor);
    $file     = $fetchCreditor->bnkdtls_attch;
    $bhimfile = $fetchCreditor->bhimscrnshot_attch;

    if (in_array($from_where_data, ['2', '4', '5', '8'])) {
        $filePath     = SITE_URL . '/basic/master/customer_attach/bank_attach/' . $file;
        $bhimFilePath = SITE_URL . '/basic/master/customer_attach/bank_attach/' . $bhimfile;
        $chqbook_final      = '';
        $verifyStatus_final = '';
        $verifyReason_final = '';
        $chqbookFilePath    = '';
    } elseif ($from_where_data == '7') {
        $filePath     = SITE_URL . '/basic/master_fin/customer/Bank_Attach/' . $file;
        $bhimFilePath = SITE_URL . '/basic/master_fin/customer/Bank_Attach/' . $bhimfile;
        $chqbook_final      = $fetchCreditor->chqbook_attch;
        $verifyStatus_final = $fetchCreditor->verifyStatus;
        $verifyReason_final = $fetchCreditor->verifyReason;
        $chqbookFilePath    = SITE_URL . '/basic/master_fin/customer/chqbook_attachmnt/' . $chqbook_final;
    }
} else {
    $filePath         = 'images/bnkdtls_attch/' . $file;
    $bhimFilePath     = 'images/bhimscreenshot_attch/' . $bhimfile;
    $chqbookFilePath  = 'images/chqbook_attachmnt/' . $chqbook_final;
}

$extension        = strtolower(pathinfo($file, PATHINFO_EXTENSION));
$bhimExtension    = strtolower(pathinfo($bhimfile, PATHINFO_EXTENSION));
$chqbookExtension = strtolower(pathinfo($chqbook_final, PATHINFO_EXTENSION));
?>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center">View Beneficiary Account Details
                    <span class="float-right list_icon mt-1">
                        <?php
                        // Where to send the user back to
                        $ref = $_SERVER['HTTP_REFERER'] ?? '';

                        if (isset($_GET['types'])) {
                            // Opened from pending approvals → go back there
                            $backUrl = '../../approvals/pendingapprovals.php';
                        } else if (strpos($ref, 'pending_beneficiary_accountlist.php') !== false) {
                            $backUrl = 'pending_beneficiary_accountlist.php';
                        } else if (strpos($ref, 'my_beneficiary_accountlist.php') !== false) {
                            $backUrl = 'my_beneficiary_accountlist.php';
                        } else if (strpos($ref, 'beneficiary_acuntlist.php') !== false) {
                            $backUrl = 'beneficiary_acuntlist.php';
                        } else {
                            // Fallback: browser history back (works from anywhere)
                            $backUrl = 'javascript:history.back()';
                        }
                        ?>
                        <a href="<?php echo htmlspecialchars($backUrl); ?>">
                            <i class="fa-solid fa-square-left fa-2xl"></i>
                        </a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <legend>
                    <h5><b style="color: #148c98; margin-left: 20px;">Details</b></h5>
                </legend>

                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="form-group">
                        <label>Bank Details: </label>
                        <?php if ($extension == 'pdf') { ?>
                            <div class="">
                                <a href="<?= $filePath ?>" target="_blank"><img src="images/pdf_formate.svg" alt="PDF" width="100"></a>
                            </div>
                        <?php } else { ?>
                            <a href="<?= $filePath ?>" download><?= $filePath ?></a>
                            <div class="imgDiv">
                                <img src="<?= $filePath ?>" class="thumbnail ezoom" alt="Image" width="150" height="100" style="margin:0;">
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="form-group">
                        <label>Bhim Screenshot: </label>
                        <?php if ($bhimExtension == 'pdf') { ?>
                            <div class="">
                                <a href="<?= $bhimFilePath ?>" target="_blank"><img src="images/pdf_formate.svg" alt="PDF" width="100"></a>
                            </div>
                        <?php } else { ?>
                            <a href="<?= $bhimFilePath ?>" download><?= $bhimFilePath ?></a>
                            <div class="form-group mb-0 imgDiv">
                                <img src="<?= $bhimFilePath ?>" class="thumbnail ezoom" alt="Image" width="150" height="100" style="margin:0;">
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="form-group">
                        <label>Cheque Book Details: </label>
                        <?php if (!empty($chqbook_final)) { ?>
                            <?php if ($chqbookExtension == 'pdf') { ?>
                                <div class="">
                                    <a href="<?= $chqbookFilePath ?>" target="_blank"><img src="images/pdf_formate.svg" alt="PDF" width="100"></a>
                                </div>
                            <?php } else { ?>
                                <a href="<?= $chqbookFilePath ?>" download><?= $chqbook_final ?></a>
                                <div class="imgDiv">
                                    <img src="<?= $chqbookFilePath ?>" class="thumbnail ezoom" alt="Image" width="150" height="100" style="margin:0;">
                                </div>
                            <?php } ?>

                            <?php if ($verifyStatus_final == 1) { ?>
                                <span class="badge badge-success" data-toggle="tooltip" title="Verified" style="cursor:pointer;">✔ Verified</span>
                            <?php } elseif ($verifyStatus_final == 2) { ?>
                                <span class="badge badge-danger" data-toggle="tooltip" title="Unverified: <?= htmlspecialchars($verifyReason_final) ?>" style="cursor:pointer;">✘ Unverified</span>
                                <div><small class="text-danger"><?= htmlspecialchars($verifyReason_final) ?></small></div>
                            <?php } ?>
                        <?php } else { ?>
                            <span class="text-muted">Not Available</span>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="form-group"><label>SubType: </label> <?= $subtypenm ?></div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="form-group"><label>Beneficiary: </label> <?= $benificiary_name ?></div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="form-group"><label>Account Type: </label> <?= $account_type ?></div>
                </div>
            </div>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="form-group"><label>Account Number: </label> <?= $account_no ?></div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="form-group"><label>Bank Name: </label> <?= $banknm ?></div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="form-group"><label>Branch Name: </label> <?= $branchnam ?></div>
                </div>
            </div>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="form-group"><label><?= $code_name ?>: </label> <?= $code ?></div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="form-group"><label>Raised By: </label> <?= $raised_by_nm ?></div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="form-group"><label>Message/Remarks: </label> <?= $reqmsg ?></div>
                </div>
            </div>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="form-group">
                        <label>Where From: </label>
                        <span style="color:green;"><?= $check_from ?></span>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="form-group"><label>Benecode (Axis Bank): </label> <?= $axisbnk_benecode ?></div>
                </div>
                <?php if ($fetch->import_type == '1') {
                    $sqlImp    = mysqli_query($con, "SELECT file_name FROM fin_bulk_bene_files WHERE id = '$fetch->import_id'");
                    $ftcsqlImp = mysqli_fetch_object($sqlImp);
                ?>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <div class="form-group">
                            <label>Imported File: </label>
                            <a href="<?= SITE_URL ?>/basic/master_fin/beneficiary_new/excel_upload/<?= $ftcsqlImp->file_name ?>" download><?= $ftcsqlImp->file_name ?></a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <!-- ==================================================
             APPROVAL PANEL — matrix-aware
             ================================================== -->
        <?php
        $gettable   = 'fin_beneficiary_accunt_apvl';
        $colfield1  = 'benficary_acunt_id';
        $refdata1   = $main_id;
        $colfield2  = 'aprvl_id';
        $colfield3  = 'act_status';

        $grp_where = "$colfield1 = '$refdata1' ORDER BY id DESC LIMIT 1";
        $group_id  = getDbResult($con, 'group_id', $gettable, $grp_where);
        if (empty($group_id)) $group_id = 1;

      $approver = checkbutton(
    $con,
    $menu_id,                          // 2  menuid
    $stage_no,                         // 3  stage_no
    $apvl_status,                      // 4  status
    $fetch->prj_id    ?? '',           // 5  project_id
    $fetch->subprj_id ?? '',           // 6  subproj_id
    $deptid,                           // 7  dept_id
    '',                                // 8  request_amount
    $gettable,                         // 9  gettable (history table)
    $colfield1,                        // 10 colfield1 (FK in history)
    $refdata1,                         // 11 refdata1 (main table id)
    $colfield2,                        // 12 colfield2 (approver column in history)
    $colfield3,                        // 13 colfield3 (status column in history)
    $created_by,                       // 14 creat_by
    'aprvl_stage',                     // 15 stageColumnHistory
    $fetch->org_id ?? '',              // 16 orgn_id
    'group_id',                        // 17 group_id_nm
    $group_id                          // 18 group_id (numeric value)
);

        $approvers_array = array_filter(array_map('trim', explode(',', (string)$approver)));

        $is_current_approver = in_array((string)$sessionid, $approvers_array, true);
        $can_act_pending     = $is_current_approver && ($apvl_status == 0 || $apvl_status == 2);
        $can_act_hold        = ($apvl_status == 4);

        if ($can_act_pending || $can_act_hold) {
        ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                            <div class="nav nav-pills">
                                <?php if ($can_act_pending) { ?>
                                    <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab">Approve</a>
                                    <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab">Recheck</a>
                                    <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab">Hold</a>
                                    <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab">Reject</a>
                                <?php } else if ($can_act_hold) { ?>
                                    <a class="btn btn-success" href="#release-pills" role="button" data-toggle="tab">Release</a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-1">
                        <div class="tab-content p-0">

                            <?php if ($can_act_pending) { ?>

                                <!-- APPROVE -->
                                <div class="tab-pane fade active in" id="approvel-pills">
                                    <div class="row">
                                        <form method="post" enctype="multipart/form-data" id="approveformdata" name="approveformdata">
                                            <input type="hidden" name="main_id" value="<?= $main_id ?>">
                                            <input type="hidden" name="apvl_status" value="<?= $apvl_status ?>">
                                            <input type="hidden" name="menu_id" value="<?= $menu_id ?>">
                                            <input type="hidden" name="stage_no" value="<?= $stage_no ?>">
                                            <input type="hidden" name="creator" value="<?= $created_by ?>">
                                            <input type="hidden" name="group_id" value="<?= $group_id ?>">
                                            <input type="hidden" name="action" value="approval_btn">
                                            <?php
                                            if ($totalstage == $stage_no + 1) {
                                                echo '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" style="display:none">';
                                                $required = '';
                                            } else {
                                                echo '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">';
                                                $required = 'required';
                                            }
                                            ?>
                                            <div class="form-group">
                                                <label for="apvl_attch">Bank Details</label>
                                                <input type="file" name="apvl_attch" id="apvl_attch" class="form-control" accept=".jpg, .jpeg, .png" <?= $required ?>>
                                                <span style="font-size:10px;" class="text-primary">Only JPG, JPEG, PNG allowed.</span>
                                            </div>
                                    </div>
                                    <div class="col-lg-4 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="apvl_msg">Approver Reason</label>
                                            <textarea class="form-control" name="apvl_msg" id="apvl_msg" rows="3" style="resize:none;" required placeholder="Mention briefly why you want to Approve it"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                        <input type="submit" value="Submit" id="approve_Submit" name="approve_Submit" class="btn btn-success mr-2 mt-4">
                                    </div>
                                    </form>
                                </div>
                        </div>

                        <!-- RECHECK -->
                        <div class="tab-pane fade" id="recheck-pills">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="rechek_msg">Recheck Reason</label>
                                        <textarea class="form-control" name="rechek_msg" id="rechek_msg" rows="3" style="resize:none;" required placeholder="Mention briefly why you want to Recheck it"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                    <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-info mr-2 mt-4" onclick="actionbtn_function1('recheck_btn','<?= $main_id ?>','<?= $stage_no ?>','<?= $apvl_status ?>','<?= $menu_id ?>','<?= $created_by ?>')">
                                </div>
                            </div>
                        </div>

                        <!-- HOLD -->
                        <div class="tab-pane fade" id="hold-pills">
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group">
                                        <label for="hold_days">Hold Days</label>
                                        <input type="number" class="form-control" name="hold_days" id="hold_days" min="1">
                                        <div class="error-message" id="hold_days_error" style="color:red;display:none;">Please enter a valid number of days.</div>
                                    </div>
                                </div>
                                <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="hold_msg">Hold Reason</label>
                                        <textarea class="form-control" name="hold_msg" id="hold_msg" rows="3" style="resize:none;" required placeholder="Mention briefly why you want to Hold it"></textarea>
                                        <div class="error-message" id="hold_msg_error" style="color:red;display:none;">Please enter a message.</div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                    <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-warning mr-2 mt-4" onclick="actionbtn_function('hold_btn','<?= $main_id ?>','<?= $stage_no ?>','<?= $apvl_status ?>','<?= $menu_id ?>','<?= $created_by ?>')">
                                </div>
                            </div>
                        </div>

                        <!-- REJECT -->
                        <div class="tab-pane fade" id="reject-pills">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="cancel_msg">Reject Reason</label>
                                        <textarea class="form-control" name="cancel_msg" id="cancel_msg" rows="3" style="resize:none;" required placeholder="Mention briefly why you want to Reject it"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                    <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-danger mr-2 mt-4" onclick="actionbtn_function('reject_btn','<?= $main_id ?>','<?= $stage_no ?>','<?= $apvl_status ?>','<?= $menu_id ?>','<?= $created_by ?>')">
                                </div>
                            </div>
                        </div>

                    <?php } else if ($can_act_hold) { ?>

                        <!-- RELEASE -->
                        <div class="tab-pane fade active in" id="release-pills">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="release_msg">Release Reason</label>
                                        <textarea class="form-control" name="release_msg" id="release_msg" rows="3" style="resize:none;" required placeholder="Mention briefly why you want to Release it"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                    <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-success mr-2 mt-4" onclick="actionbtn_function('release_btn','<?= $main_id ?>','<?= $stage_no ?>','<?= $apvl_status ?>','<?= $menu_id ?>','<?= $created_by ?>')">
                                </div>
                            </div>
                        </div>

                    <?php } ?>

                    <strong style="color:red;" class="reqaprvlmsgmsg"></strong>
                    </div>
                </div>
            </div>
</div>
<?php } ?>
<!-- ==================================================
             APPROVAL PANEL END
             ================================================== -->

<!-- IndusInd Bank Benecode Details -->
<div class="row mb-3">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel panel-default" style="border:1px solid #e3e3e3; border-radius:4px; background-color:#fcfcfc;">
            <div class="panel-heading p-2" style="background-color:#fde2ca; border-bottom:1px solid #f3cbb0; color:#333;">
                <div class="row align-items-center">
                    <div class="col-md-6 col-sm-6 fw-bold style-header-title">
                        <i class="fa-solid fa-list-check me-1"></i> <b>IndusInd Bank Benecode Details</b>
                    </div>
                    <div class="col-md-6 col-sm-6 text-right text-end text-primary fw-bold" style="font-size:13px;">
                        <span>Benecode Status = Active / InActive</span>
                    </div>
                </div>
            </div>
            <div class="panel-body p-3">
                <div class="table-responsive" style="max-height:250px; border:1px solid #ddd;">
                    <table class="table table-bordered table-striped mb-0 text-center">
                        <thead style="background-color:#e9ecef; position:sticky; top:0; z-index:2;">
                            <tr>
                                <th>Sl. No.</th>
                                <th>Organisation</th>
                                <th>Demat Account No.</th>
                                <th>Batch Id</th>
                                <th>BeneCode</th>
                                <th>Beneficiary Account No.</th>
                                <th>IFSC/SWIFT Code</th>
                                <th>Batch Refence No.</th>
                                <th>Status Code</th>
                                <th>Status Desc</th>
                                <th>Request BY</th>
                                <th>Request Date</th>
                                <th>Enquiry Code</th>
                                <th>Enquiry Desc</th>
                                <th>Mapping Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $qry_dtls = mysqli_query($con, "SELECT x.`id`, x.`org_id`, x.`demant_account`, x.`BatchId`, x.`BenCode`, x.`BenAcctNo`, x.`BenIFSC`, x.`BatchRefNo`, x.`StatusCode`, x.`StatusDesc`, x.`StatusCode_enqry`, x.`StatusDesc_enqry`, x.`created_by`, x.`created_date`, o.`organisation` 
                                            FROM `fin_beneficiary_bencode_details` x 
                                            LEFT JOIN `prj_organisation` o ON x.`org_id` = o.`id` 
                                            WHERE x.`bene_req_id`='$main_id'");
                            if ($qry_dtls && mysqli_num_rows($qry_dtls) > 0) {
                                $sl = 0;
                                while ($row_dtls = mysqli_fetch_object($qry_dtls)) {
                                    $sl++;
                                    $insrtid          = $row_dtls->id;
                                    $org_nm           = $row_dtls->organisation;
                                    $org_id_row       = $row_dtls->org_id;
                                    $demant_account   = $row_dtls->demant_account;
                                    $BatchId          = $row_dtls->BatchId;
                                    $BenCode          = $row_dtls->BenCode;
                                    $BenAcctNo        = $row_dtls->BenAcctNo;
                                    $BenIFSC          = $row_dtls->BenIFSC;
                                    $BatchRefNo       = $row_dtls->BatchRefNo;
                                    $StatusCode       = $row_dtls->StatusCode;
                                    $StatusDesc       = $row_dtls->StatusDesc;
                                    $StatusCode_enqry = $row_dtls->StatusCode_enqry;
                                    $StatusDesc_enqry = $row_dtls->StatusDesc_enqry;
                                    $created_by_row   = $row_dtls->created_by;
                                    $createdNam       = getAllemployeedetails($con, $created_by_row);
                                    $created_date     = ($row_dtls->created_date != '') ? date('d-m-Y H:i:s', strtotime($row_dtls->created_date)) : '';

                                    $statusClass = ($StatusCode_enqry == 'A' && $StatusDesc_enqry == 'Active') ? 'text-success' : 'text-danger';
                                    if ($StatusCode_enqry == 'I' && $StatusDesc_enqry == 'InActive' && ($sessionid == '520' || $sessionid == '1')) {
                                        $check_inquiry = '<button type="button" class="btn btn-warning btn-xs mb-1" style="font-size:12px" onclick="raiseEnquiryStatus(' . $insrtid . ', ' . $main_id . ', ' . $org_id_row . ', \'' . $demant_account . '\', \'' . $BatchRefNo . '\', \'' . $BenCode . '\', \'' . $StatusCode . '\')">Active Enquiry Status</button>';
                                    } else {
                                        $check_inquiry = '';
                                    }
                            ?>
                                    <tr>
                                        <td><?= $sl ?></td>
                                        <td><?= $org_nm ?></td>
                                        <td><?= $demant_account ?></td>
                                        <td style="color:blue; font-weight:bold;"><?= $BatchId ?></td>
                                        <td style="color:maroon; font-weight:bold;"><?= $BenCode ?></td>
                                        <td><?= $BenAcctNo ?></td>
                                        <td><?= $BenIFSC ?></td>
                                        <td style="color:#6f42c1; font-weight:bold;"><?= $BatchRefNo ?></td>
                                        <td><?= $StatusCode ?></td>
                                        <td><?= $StatusDesc ?></td>
                                        <td><?= $createdNam ?></td>
                                        <td><?= $created_date ?></td>
                                        <td class="<?= $statusClass ?>"><?= $StatusCode_enqry ?></td>
                                        <td class="<?= $statusClass ?>"><?= $StatusDesc_enqry ?></td>
                                        <td><?= $check_inquiry ?></td>
                                    </tr>
                                <?php }
                            } else { ?>
                                <tr>
                                    <td colspan="15" style="color:#6f42c1; font-weight:bold; text-align:center;">No Record Found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- IndusInd Bank Benecode Details End -->

<!-- Approval Trail -->
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel panel-default">
            <div class="panel-heading bg-dark">
                <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Beneficiary Approved Trail:</h5>
            </div>
            <div class="panel-body">
                <div class="table-responsive" style="max-height:230px;">
                    <table class="table table-striped table-bordered table-hover" style="overflow-x:auto;">
                        <thead class="bg-dark" style="position:sticky; top:0; z-index:1;">
                            <tr class="bg-success">
                                <th style="width:73px;">Sl.NO</th>
                                <th>Approval Remark</th>
                                <th>Action By</th>
                                <th>Date</th>
                                <th>IP Address</th>
                                <th>Message</th>
                                <th>Attachment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sqlquery = mysqli_query($con, "SELECT x.*, y.`fullname` 
                                            FROM fin_beneficiary_accunt_apvl x 
                                            LEFT JOIN mstr_emp y ON x.`aprvl_id`=y.`id` 
                                            WHERE x.`benficary_acunt_id`='$main_id' 
                                            ORDER BY x.id DESC");
                            $i = 0;
                            while ($row = $sqlquery->fetch_object()) {
                                $i++;
                                $message    = $row->msg;
                                $ip_address = $row->ip_address;
                                $hisry_id   = $row->id;
                                $histry_img = $row->apvl_attch;
                                $created_at = ($row->created_at != '0000-00-00 00:00:00') ? $row->created_at : $row->updated_on;
                                $aprvl_by   = $row->fullname;

                                if ($row->remarks == '0') $remarks = 'Raised';
                                else                      $remarks = $row->remarks;
                            ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td><?= $remarks ?></td>
                                    <td><?= $aprvl_by ?></td>
                                    <td><?= $created_at ?></td>
                                    <td><?= $ip_address ?></td>
                                    <td><?= $message ?></td>
                                    <td>
                                        <?php if (!empty($histry_img) && $histry_img != 'Not Available') { ?>
                                            <a data-toggle="modal" data-target="#fstapvlExampleModal<?= $hisry_id ?>"><?= $histry_img ?></a>
                                        <?php } ?>
                                        <div class="modal fade" id="fstapvlExampleModal<?= $hisry_id ?>" tabindex="-1" role="dialog">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                        <h5 class="modal-title"><b>Approval Attachment</b></h5>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="text-center imgDiv">
                                                            <img src="images/approval_attch/<?= $histry_img ?>" class="rounded mx-auto d-block" height="220" width="220">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <a href="download_beneficry_img.php?id=<?= $hisry_id ?>&&download_fil_id=images/approval_attch/<?= $histry_img ?>">
                                                            <span class="btn btn-primary">Download</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Approval Trail End -->
</section>

<!-- Result Alert Modal -->
<div class="modal fade" id="resultAlertModal" tabindex="-1" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body text-center" id="resultAlertMsg" style="padding:30px; font-size:15px;"></div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary" id="resultAlertOkBtn">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Remark Modal -->
<div class="modal fade" id="remarkModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Raise Enquiry Remark</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="enquiryRemark">Enter Remark <span class="text-danger">*</span></label>
                    <textarea id="enquiryRemark" class="form-control" rows="3" placeholder="Type your remark here..."></textarea>
                    <small id="remarkError" class="text-danger" style="display:none;">Remark is required.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="btnSubmitEnquiry">Submit Enquiry</button>
            </div>
        </div>
    </div>
</div>
</div>

<?php
require_once('../../new_footer.php');
require_once('mng_benecode/function_ajax.php');

/* ---- Sentinel: -1 means "no next stage" ---- */
$appro_stage_no = -1;
$cashstatus   = Checkcashstatus($con, $menu_id);
$recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menu_id'");
if ($recordetails && $getrecid = mysqli_fetch_object($recordetails)) {
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $fetch->stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        if ($approval_sqrydtls && mysqli_num_rows($approval_sqrydtls) > 0) {
            $getstage_details = mysqli_fetch_object($approval_sqrydtls);
            $appro_stage_no   = (int)$getstage_details->stage_no;
        }
    }
}
?>

<script>
    $(document).ready(function() {
        ezoom.onInit($('.imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            }
        });
    });
</script>

<script>
    /* ---- Approve form submit ---- */
    var approveForm = document.getElementById('approveformdata');
    if (approveForm) {
        approveForm.addEventListener('submit', function(e) {
            e.preventDefault();
            $('#approve_Submit').prop('disabled', true).text('Processing...');

            /* Branch 1: bulk-import, stage 0, missing attachments */
            <?php if ($fetch->import_type == '1' && $stage_no == '0' && $apvl_status == '0' && $bnkdtls_attch == '' && $bhimscrnshot_attch == '') { ?>
                var beneficiaryId = "<?= $fetch->beneficiary_nm ?>";
                var beneficiaryaccountno = "<?= $fetch->account_no ?>";
                <?php if ($fetch->accunt_type == 'Domestic') { ?>
                    var beneficiaryifsc = "<?= $fetch->domtic_ifsc ?>";
                <?php } else { ?>
                    var beneficiaryifsc = "<?= $fetch->swift_code ?>";
                <?php } ?>
                var bankname = "<?= $fetch->banknm ?>";

                $.ajax({
                    url: '<?= SITE_URL ?>/basic/master_fin/beneficiary_new/axisbnkbeneficiaryadd.php',
                    type: 'POST',
                    data: {
                        beneficiaryId,
                        beneficiaryaccountno,
                        beneficiaryifsc,
                        bankname
                    },
                    success: function(firstResponse) {
                        if (firstResponse == 1) {
                            var formData = new FormData(document.getElementById('approveformdata'));
                            $.ajax({
                                url: "beneficiary_aprovalajx.php",
                                data: formData,
                                type: 'POST',
                                contentType: false,
                                processData: false,
                                success: function(data) {
                                    if (data == 1) {
                                        swal({
                                            title: 'Beneficiary Account',
                                            text: 'Successfully Approved!',
                                            type: 'success',
                                            timer: 500,
                                            showConfirmButton: true
                                        });
                                        setTimeout(function() {
                                            window.location.href = "<?= SITE_URL ?>/basic/master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
                                        }, 500);
                                    }
                                }
                            });
                        } else if (firstResponse == 2) {
                            alert('Please Try Again! Record is not updated');
                        }
                    }
                });

                /* Branch 2: normal, next stage exception */
            <?php } else if (($fetch->import_type == '0' || $fetch->import_type == '1') && $appro_stage_no === 0) { ?>
                var beneficiaryId = "<?= $fetch->beneficiary_nm ?>";
                var beneficiaryaccountno = "<?= $fetch->account_no ?>";
                <?php if ($fetch->accunt_type == 'Domestic') { ?>
                    var beneficiaryifsc = "<?= $fetch->domtic_ifsc ?>";
                <?php } else { ?>
                    var beneficiaryifsc = "<?= $fetch->swift_code ?>";
                <?php } ?>
                var bankname = "<?= $fetch->banknm ?>";
                var subtype_id = "<?= $fetch->subtype ?>";
                var main_id = "<?= (int)$_GET['id'] ?>";

                showLoadingOverlay('Processing beneficiary batch, please wait...');

                $.ajax({
                    url: '<?= SITE_URL ?>/basic/master_fin/beneficiary_new/api/indusind_bnk/batch_beneficiary_multi.php',
                    type: 'POST',
                    data: {
                        beneficiaryId,
                        beneficiaryaccountno,
                        beneficiaryifsc,
                        bankname,
                        subtype_id,
                        main_id
                    },
                    dataType: 'json',
                    success: function(batchResponse) {
                        if (!batchResponse.success) {
                            hideLoadingOverlay();
                            showResultAlert('Batch time getting error, please try again.');
                            return;
                        }
                        updateLoadingText('Finalizing approval, please wait...');
                        var formData = new FormData(document.getElementById('approveformdata'));
                        $.ajax({
                            url: "beneficiary_aprovalajx.php",
                            data: formData,
                            type: 'POST',
                            contentType: false,
                            processData: false,
                            success: function(data) {
                                if (data == 1) {
                                    swal({
                                        title: 'Beneficiary Account',
                                        text: 'Successfully Approved!',
                                        type: 'success',
                                        timer: 500,
                                        showConfirmButton: true
                                    });
                                    setTimeout(function() {
                                        window.location.href = "<?= SITE_URL ?>/basic/master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
                                    }, 500);
                                }
                            },
                            error: function(xhr, status, error) {
                                hideLoadingOverlay();
                                showResultAlert('Approval AJAX error: ' + error);
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        hideLoadingOverlay();
                        showResultAlert('Batch AJAX error: ' + error);
                    }
                });

                /* Branch 3: default */
            <?php } else { ?>
                var formData = new FormData(this);
                $.ajax({
                    url: "beneficiary_aprovalajx.php",
                    data: formData,
                    type: 'POST',
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        if (data == 1) {
                            swal({
                                title: 'Beneficiary Account',
                                text: 'Successfully Approved!',
                                type: 'success',
                                timer: 500,
                                showConfirmButton: true
                            });
                            setTimeout(function() {
                                window.location.href = "<?= SITE_URL ?>/basic/master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
                            }, 500);
                        }
                    }
                });
            <?php } ?>
        });
    }
</script>

<script>
    /* ---------- RECHECK ---------- */
    function actionbtn_function1(action, main_id, stage_no, apvl_status, menu_id, creator) {
        if (action !== 'recheck_btn') return;

        var rechek_msg = $("#rechek_msg").val();
        if (rechek_msg.trim() === '') {
            $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
            $(".reqaprvlmsgmsg").delay(4000).fadeOut();
            $('#rechek_msg').css("border", "1px solid #ec1313").focus();
            return false;
        }

        $.ajax({
            url: 'beneficiary_aprovalajx.php',
            data: {
                action: action,
                main_id: main_id,
                stage_no: stage_no,
                apvl_status: apvl_status,
                menu_id: menu_id,
                creator: creator,
                rechek_msg: rechek_msg
            },
            type: 'POST',
            success: function(response) {
                if (response == 1) {
                    swal({
                        title: 'Beneficiary Account!',
                        text: 'Successfully Rechecked!',
                        type: 'success',
                        confirmButtonColor: '#27934b',
                        confirmButtonText: 'Ok'
                    }, function() {
                        window.location.href = "<?= SITE_URL ?>/basic/master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
                    });
                }
            }
        });
    }

    /* ---------- HOLD / RELEASE / REJECT ---------- */
    function actionbtn_function(action, main_id, stage_no, apvl_status, menu_id, creator) {

        /* HOLD */
        if (action === 'hold_btn') {
            var hold_msg = $("#hold_msg").val();
            var hold_days = $("#hold_days").val();

            if (hold_days === '' || isNaN(hold_days) || parseInt(hold_days) <= 0) {
                $('#hold_days').addClass('is-invalid').focus();
                $('#hold_days_error').show();
                return false;
            }
            if (hold_msg.trim() === '') {
                $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                $('#hold_msg').css("border", "1px solid #ec1313").focus();
                return false;
            }

            $.ajax({
                url: 'beneficiary_aprovalajx.php',
                data: {
                    action: action,
                    main_id: main_id,
                    stage_no: stage_no,
                    apvl_status: apvl_status,
                    menu_id: menu_id,
                    creator: creator,
                    hold_msg: hold_msg,
                    hold_days: hold_days
                },
                type: 'POST',
                success: function(response) {
                    if (response == 1) {
                        swal({
                            title: 'Beneficiary Account!',
                            text: 'Successfully put on Hold!',
                            type: 'success',
                            confirmButtonColor: '#f0ad4e',
                            confirmButtonText: 'Ok'
                        }, function() {
                            window.location.href = "<?= SITE_URL ?>/basic/master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
                        });
                    }
                }
            });
            return;
        }

        /* RELEASE */
        if (action === 'release_btn') {
            var release_msg = $("#release_msg").val();
            if (release_msg.trim() === '') {
                $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                $('#release_msg').css("border", "1px solid #ec1313").focus();
                return false;
            }

            $.ajax({
                url: 'beneficiary_aprovalajx.php',
                data: {
                    action: action,
                    main_id: main_id,
                    stage_no: stage_no,
                    apvl_status: apvl_status,
                    menu_id: menu_id,
                    creator: creator,
                    release_msg: release_msg
                },
                type: 'POST',
                success: function(response) {
                    if (response == 1) {
                        swal({
                            title: 'Beneficiary Account!',
                            text: 'Successfully Released!',
                            type: 'success',
                            confirmButtonColor: '#27934b',
                            confirmButtonText: 'Ok'
                        }, function() {
                            window.location.href = "<?= SITE_URL ?>/basic/master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
                        });
                    }
                }
            });
            return;
        }

        /* REJECT */
        if (action === 'reject_btn') {
            var cancel_msg = $("#cancel_msg").val();
            if (cancel_msg.trim() === '') {
                $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                $('#cancel_msg').css("border", "1px solid #ec1313").focus();
                return false;
            }

            $.ajax({
                url: 'beneficiary_aprovalajx.php',
                data: {
                    action: action,
                    main_id: main_id,
                    stage_no: stage_no,
                    apvl_status: apvl_status,
                    menu_id: menu_id,
                    creator: creator,
                    cancel_msg: cancel_msg
                },
                type: 'POST',
                success: function(response) {
                    if (response == 1) {
                        swal({
                            title: 'Beneficiary Account!',
                            text: 'Successfully Rejected!',
                            type: 'success',
                            confirmButtonColor: '#f12525',
                            confirmButtonText: 'Ok'
                        }, function() {
                            window.location.href = "<?= SITE_URL ?>/basic/master_fin/beneficiary_new/pending_beneficiary_accountlist.php";
                        });
                    }
                }
            });
            return;
        }
    }

    /* ---------- Clear validation on input ---------- */
    $(document).ready(function() {
        $('textarea').on('input', function() {
            $(this).removeClass('is-invalid');
            $(this).next('.error-message').hide();
        });
        $('#hold_days').on('input', function() {
            $(this).removeClass('is-invalid');
            $('#hold_days_error').hide();
        });
    });
</script>