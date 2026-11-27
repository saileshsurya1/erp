<?php
require_once('../../auth.php');
require_once('../../config.php');
include "securityfunctions.php";
$db = new securityfunctions($con);
include('../../workflownotif.php');
error_reporting(E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR | E_PARSE);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
include('../../approvalmatrixfunction.php');
?>
<?php require_once '../../new_header.php' ?>
<title>Register FD Details: Suryam Group</title>
<style>
    .panel-info {
        border-color: #5cb85c;
    }

    .panel-info>.panel-heading {
        background-color: #5cb85c;
        border-color: #5cb85c;
        color: white;
    }

    .panel-success {
        border-color: #5cb85c;
    }

    .panel-success>.panel-heading {
        background-color: #5cb85c;
        border-color: #5cb85c;
        color: white;
    }

    .form-group input[readonly] {
        background-color: #f5f5f5;
        cursor: not-allowed;
    }

    .form-group.has-focus label {
        font-weight: bold;
        color: #5cb85c;
    }

    .interest-breakdown {
        background-color: #f9f9f9;
        border-left: 4px solid #5cb85c;
        padding: 10px;
        margin: 10px 0;
        border-radius: 4px;
    }

    .interest-breakdown-item {
        display: flex;
        justify-content: space-between;
        padding: 5px 0;
        border-bottom: 1px solid #e0e0e0;
    }

    .interest-breakdown-item:last-child {
        border-bottom: none;
        font-weight: bold;
        padding-top: 10px;
    }

    .btn-group-custom {
        margin-top: 15px;
    }

    .required-field {
        color: red;
    }
</style>
<?php
$history = "-1";
?>

<?php
$ip = $_SERVER['REMOTE_ADDR'];

function resolveFdProjectContext($con, $fd_row, $posted_project_id, $posted_subproject_id)
{
    $org_id = intval($fd_row->orgnist);
    $project_id = intval($posted_project_id ?: ($fd_row->prj_id ?? 0));
    $subproject_id = intval($posted_subproject_id ?: ($fd_row->sprj_id ?? 0));

    if ($project_id > 0) {
        $project_query = mysqli_query($con, "SELECT id FROM prj_project WHERE id = '$project_id' AND status = '1' AND (ptype_org = '$org_id' OR LOWER(ptype) = 'corporate')");
        if (!$project_query || mysqli_num_rows($project_query) === 0) {
            $project_id = 0;
        }
    }

    if ($subproject_id > 0 && $project_id > 0) {
        $subproject_query = mysqli_query($con, "SELECT id FROM prj_subproject WHERE id = '$subproject_id' AND pid = '$project_id' AND status = '1'");
        if (!$subproject_query || mysqli_num_rows($subproject_query) === 0) {
            $subproject_id = 0;
        }
    } else {
        $subproject_id = 0;
    }

    return array($org_id, $project_id, $subproject_id);
}

if (isset($_POST['fcancel'])) {
    $parent_id = intval($_GET['id']);
    $sql_fd = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$parent_id'");
    $fd_row = mysqli_fetch_object($sql_fd);
    $created_at = date('Y-m-d H:i:s');

    // sailesh start 25-09-2026
    $tot_approved_deductions = 0;
    $tot_interest_to_bal = 0;
    $calc_qry = mysqli_query($con, "SELECT 
        SUM(requested_principal) as tot_approved, 
        SUM(CASE WHEN interest_adjustment = 'balance_amount' THEN interest_received ELSE 0 END) as tot_interest_to_bal 
        FROM fin_fd_transactions WHERE parent_fd_id = '$parent_id' AND status = 1");
    if ($calc_row = mysqli_fetch_object($calc_qry)) {
        $tot_approved_deductions = floatval($calc_row->tot_approved);
        $tot_interest_to_bal = floatval($calc_row->tot_interest_to_bal);
    }
    $cur_available = floatval($fd_row->fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
    if (isset($fd_row->remaingfd_amt) && $fd_row->remaingfd_amt !== null && $fd_row->remaingfd_amt !== '' && $fd_row->remaingfd_amt != 0) {
        $cur_available = floatval($fd_row->remaingfd_amt);
    }
    $avail_principal = $cur_available;

    $other_charges = intval($_POST['other_charges'] ?? 0);
    if ($other_charges <= 0) {
        $msg = "Error: Please select Other Charges.";
        echo "<script>alert('$msg'); window.history.back();</script>";
        exit;
    }
    // 25-09-2026 end
    $requested_principal = floatval($_POST['requested_principal'] ?? 0);
    $interest_received = !empty($_POST['interest_received']) ? floatval($_POST['interest_received']) : 0;
    $interest_adjustment = in_array($_POST['interest_adjustment'] ?? '', ['balance_amount', 'cancellation_amount']) ? $_POST['interest_adjustment'] : '';
    $payment_reference = mysqli_real_escape_string($con, $_POST['payment_ref'] ?? '');
    $reason = mysqli_real_escape_string($con, $_POST['cncl_res'] ?? '');
    list($org_id, $project_id, $subproject_id) = resolveFdProjectContext($con, $fd_row, $_POST['pr_id'] ?? 0, $_POST['spr_id'] ?? 0);

    if ($project_id <= 0) {
        $msg = "Error: Please select a valid project for this organisation.";
        echo "<script>alert('$msg'); window.history.back();</script>";
        exit;
    }

    if (empty($interest_adjustment)) {
        $msg = "Error: Please select a valid Interest Adjustment Method.";
        echo "<script>alert('$msg'); window.history.back();</script>";
        exit;
    }

    if ($requested_principal <= 0) {
        $msg = "Error: Proposed Partial Principal must be greater than zero.";
        echo "<script>alert('$msg'); window.history.back();</script>";
        exit;
    }
    if ($requested_principal > $avail_principal) {
        $msg = "Error: Proposed Principal (₹ " . number_format($requested_principal, 2) . ") exceeds Available Principal (₹ " . number_format($avail_principal, 2) . ").";
        echo "<script>alert('$msg'); window.history.back();</script>";
        exit;
    }
    if (empty(trim($reason))) {
        $msg = "Error: Cancellation reason is mandatory.";
        echo "<script>alert('$msg'); window.history.back();</script>";
        exit;
    }

    if ($interest_adjustment === 'balance_amount') {
        // Interest is credited to the remaining balance amount
        $total_settlement = $requested_principal;
        $balance_after_approval = ($avail_principal - $requested_principal) + $interest_received;
    } else {
        // cancellation_amount: Interest is paid along with cancellation
        $total_settlement = $requested_principal + $interest_received;
        $balance_after_approval = $avail_principal - $requested_principal;
    }
    $is_partial = ($requested_principal < $avail_principal) ? 1 : 0;

    $trans_code = 'CAN-' . date('Ymd') . '-' . rand(1000, 9999);
    $session_user = intval($_SESSION['ERP_SESS_ID']);
    $session_name = $_SESSION['ERP_SESS_FULLNAME'] ?? 'User';



    // Insert child transaction with status 0 (Pending) - main FD principal remains unchanged
    // sailesh start 25-09-2026
    $ins_trx = mysqli_query($con, "INSERT INTO `fin_fd_transactions` 
        (`trans_code`, `parent_fd_id`, `fd_no`, `org`, `pr_id`, `spr_id`, `trans_type`, `is_partial`, `available_principal`, `requested_principal`, `other_charges`, `interest_received`, `interest_adjustment`, `total_settlement_amt`, `balance_after_approval`, `payment_reference`, `reason`, `status`, `stage_no`, `created_by`, `created_on`, `ip_address`) 
        VALUES 
        ('$trans_code', '$parent_id', '{$fd_row->fd_no}', '$org_id', '$project_id', '$subproject_id', 'Cancellation', '$is_partial', '$avail_principal', '$requested_principal', '$other_charges', '$interest_received', '$interest_adjustment', '$total_settlement', '$balance_after_approval', '$payment_reference', '$reason', 0, 0, '$session_user', '$created_at', '$ip')");
    // 25-09-2026 end
    
    
        $newFileName = '';
        if (!empty($_FILES['attachment']['name'])) {
            $ext = pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION);
            $newFileName = uniqid('img_') . '.' . $ext;
            move_uploaded_file(
                $_FILES['attachment']['tmp_name'],
                '../uploads/' . $newFileName
            );
        }
    

    if ($ins_trx) {
        $trx_id = mysqli_insert_id($con);
        $updt_qry = "UPDATE `fin_fd_transactions` SET `attachment` = '$newFileName' WHERE `id` = '$trx_id'";
        mysqli_query($con, $updt_qry);
        mysqli_query($con, "INSERT INTO `fin_fd_trans_enquiry_msgs` 
            (`trans_id`, `parent_fd_id`, `message`, `remark`, `hold_days`, `hold_end_date`, `stage_no`, `check_status`, `created_by`, `created_on`, `ip_address`, `group_id`) 
            VALUES 
            ('$trx_id', '$parent_id', '$reason', 'Cancellation Request Submitted', 0, NULL, 0, 0, '$session_user', '$created_at', '$ip','1')");

        // Trigger workflow notification to approvers
        $menuurl = 'finance/security/allfd.php';
        $menuid = getMenuById($con, $menuurl);
        $approver_emp = getapprover($con, $menuid, 1, 0, '', '', getdeptid($con, $fd_row->created_by), $requested_principal, $fd_row->created_by, 'fin_fd_trans_enquiry_msgs', 'trans_id', $trx_id, 'check_status', 'stage_no', 'created_by', $fd_row->orgnist);

        $notif_target = !empty($approver_emp) ? $approver_emp : $fd_row->created_by;
        $notificationmsg = "FD " . $fd_row->fd_no . " Cancellation Request ($trans_code) of ₹" . number_format($requested_principal, 2) . " submitted by " . $session_name . " waiting for approval.";
        sendWfnotification($con, $notificationmsg, $trx_id, "FD", '0', $requested_principal, $notif_target, "finance/security/view_fd_transaction.php?id=" . $trx_id, $session_user);

        $msg = "FD Cancellation request ($trans_code) submitted successfully for approval.";
    } else {
        $msg = "Problem submitting FD Cancellation request: " . mysqli_error($con);
    }
    echo "<script>";
    echo "document.location='live_register.php?msg=" . urlencode($msg) . "'";
    echo "</script>";
    exit;
}
if (isset($_POST['encash'])) {

    $parent_id = intval($_GET['id']);
    $sql_fd = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$parent_id'");
    $fd_row = mysqli_fetch_object($sql_fd);
    $created_at = date('Y-m-d H:i:s');
    // sailesh start 25-09-2026
    $tot_approved_deductions = 0;
    $tot_interest_to_bal = 0;
    $calc_qry = mysqli_query($con, "SELECT 
        SUM(requested_principal) as tot_approved, 
        SUM(CASE WHEN interest_adjustment = 'balance_amount' THEN interest_received ELSE 0 END) as tot_interest_to_bal 
        FROM fin_fd_transactions WHERE parent_fd_id = '$parent_id' AND status = 1");
    if ($calc_row = mysqli_fetch_object($calc_qry)) {
        $tot_approved_deductions = floatval($calc_row->tot_approved);
        $tot_interest_to_bal = floatval($calc_row->tot_interest_to_bal);
    }
    $cur_available = floatval($fd_row->fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
    if (isset($fd_row->remaingfd_amt) && $fd_row->remaingfd_amt !== null && $fd_row->remaingfd_amt !== '' && $fd_row->remaingfd_amt != 0) {
        $cur_available = floatval($fd_row->remaingfd_amt);
    }
    $avail_principal = $cur_available;

    $other_charges = intval($_POST['other_charges'] ?? 0);
    if ($other_charges <= 0) {
        $msg = "Error: Please select Other Charges.";
        echo "<script>alert('$msg'); window.history.back();</script>";
        exit;
    }
    // 25-09-2026 end
    $requested_principal = floatval($_POST['requested_principal_encash'] ?? 0);
    $interest_received = !empty($_POST['interest_received_encash']) ? floatval($_POST['interest_received_encash']) : 0;
    $interest_adjustment = in_array($_POST['interest_adjustment_encash'] ?? '', ['balance_amount', 'cancellation_amount']) ? $_POST['interest_adjustment_encash'] : '';
    $payment_reference_encash = mysqli_real_escape_string($con, $_POST['payment_ref_encash'] ?? '');
    $reason = mysqli_real_escape_string($con, $_POST['encash_res'] ?? '');
    list($org_id, $project_id, $subproject_id) = resolveFdProjectContext($con, $fd_row, $_POST['pr_id_encash'] ?? 0, $_POST['spr_id_encash'] ?? 0);

    if ($project_id <= 0) {
        $msg = "Error: Please select a valid project for this organisation.";
        echo "<script>alert('$msg'); window.history.back();</script>";
        exit;
    }

    if (empty($interest_adjustment)) {
        $msg = "Error: Please select a valid Interest Adjustment Method.";
        echo "<script>alert('$msg'); window.history.back();</script>";
        exit;
    }

    if ($requested_principal <= 0) {
        $msg = "Error: Proposed Partial Principal must be greater than zero.";
        echo "<script>alert('$msg'); window.history.back();</script>";
        exit;
    }
    if ($requested_principal > $avail_principal) {
        $msg = "Error: Proposed Principal (₹ " . number_format($requested_principal, 2) . ") exceeds Available Principal (₹ " . number_format($avail_principal, 2) . ").";
        echo "<script>alert('$msg'); window.history.back();</script>";
        exit;
    }
    if (empty(trim($reason))) {
        $msg = "Error: Encashment reason is mandatory.";
        echo "<script>alert('$msg'); window.history.back();</script>";
        exit;
    }

    if ($interest_adjustment === 'balance_amount') {
        // Interest is credited to the remaining balance amount
        $total_settlement = $requested_principal;
        $balance_after_approval = ($avail_principal - $requested_principal) + $interest_received;
    } else {
        // cancellation_amount: Interest is paid along with encashment
        $total_settlement = $requested_principal + $interest_received;
        $balance_after_approval = $avail_principal - $requested_principal;
    }
    $is_partial = ($requested_principal < $avail_principal) ? 1 : 0;

    $trans_code = 'ENC-' . date('Ymd') . '-' . rand(1000, 9999);
    $session_user = intval($_SESSION['ERP_SESS_ID']);
    $session_name = $_SESSION['ERP_SESS_FULLNAME'] ?? 'User';

    // Insert child transaction with status 0 (Pending) - main FD principal remains unchanged
    // sailesh start 25-09-2026
    $ins_trx = mysqli_query($con, "INSERT INTO `fin_fd_transactions` 
        (`trans_code`, `parent_fd_id`, `fd_no`, `org`, `pr_id`, `spr_id`, `trans_type`, `is_partial`, `available_principal`, `requested_principal`, `other_charges`, `interest_received`, `interest_adjustment`, `total_settlement_amt`, `balance_after_approval`, `payment_reference`, `reason`, `status`, `stage_no`, `created_by`, `created_on`, `ip_address`) 
        VALUES 
        ('$trans_code', '$parent_id', '{$fd_row->fd_no}', '$org_id', '$project_id', '$subproject_id', 'Encashment', '$is_partial', '$avail_principal', '$requested_principal', '$other_charges', '$interest_received', '$interest_adjustment', '$total_settlement', '$balance_after_approval', '$payment_reference_encash', '$reason', 0, 0, '$session_user', '$created_at', '$ip')");
    // 25-09-2026 end

        $newFileName = '';
        if (!empty($_FILES['attachment']['name'])) {
            $ext = pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION);
            $newFileName = uniqid('img_') . '.' . $ext;
            move_uploaded_file(
                $_FILES['attachment']['tmp_name'],
                '../uploads/' . $newFileName
            );
        }

    if ($ins_trx) {
        $trx_id = mysqli_insert_id($con);
        $updt_qry = "UPDATE `fin_fd_transactions` SET `attachment` = '$newFileName' WHERE `id` = '$trx_id'";
        mysqli_query($con, $updt_qry);
        mysqli_query($con, "INSERT INTO `fin_fd_trans_enquiry_msgs` 
            (`trans_id`, `parent_fd_id`, `message`, `remark`, `hold_days`, `hold_end_date`, `stage_no`, `check_status`, `created_by`, `created_on`, `ip_address`, `group_id`) 
            VALUES 
            ('$trx_id', '$parent_id', '$reason', 'Encashment Request Submitted', 0, NULL, 0, 0, '$session_user', '$created_at', '$ip', '1')");

        // Trigger workflow notification to approvers
        $menuurl = 'finance/security/allfd.php';
        $menuid = getMenuById($con, $menuurl);
        $approver_emp = getapprover($con, $menuid, 1, 0, '', '', getdeptid($con, $fd_row->created_by), $requested_principal, $fd_row->created_by, 'fin_fd_trans_enquiry_msgs', 'trans_id', $trx_id, 'check_status', 'stage_no', 'created_by', $fd_row->orgnist);

        $notif_target = !empty($approver_emp) ? $approver_emp : $fd_row->created_by;
        $notificationmsg = "FD " . $fd_row->fd_no . " Encashment Request ($trans_code) of ₹" . number_format($requested_principal, 2) . " submitted by " . $session_name . " waiting for approval.";
        sendWfnotification($con, $notificationmsg, $trx_id, "FD", '0', $requested_principal, $notif_target, "finance/security/view_fd_transaction.php?id=" . $trx_id, $session_user);

        $msg = "FD Encashment request ($trans_code) submitted successfully for approval.";
    } else {
        $msg = "Problem submitting FD Encashment request: " . mysqli_error($con);
    }
    echo "<script>";
    echo "document.location='live_register.php?msg=" . urlencode($msg) . "'";
    echo "</script>";
    exit;
}
?>


<?php
$id = $_GET['id'];
$sql_fetch = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`=" . $id);
$fetch = mysqli_fetch_object($sql_fetch);
// sailesh start 25-09-2026
$tot_approved_deductions = 0;
$tot_interest_rcvd = 0;
$tot_interest_to_bal = 0;
$calc_qry = mysqli_query($con, "SELECT 
    SUM(requested_principal) as tot_approved, 
    SUM(interest_received) as tot_interest,
    SUM(CASE WHEN interest_adjustment = 'balance_amount' THEN interest_received ELSE 0 END) as tot_interest_to_bal 
    FROM fin_fd_transactions WHERE parent_fd_id = '$id' AND status = 1");
if ($calc_row = mysqli_fetch_object($calc_qry)) {
    $tot_approved_deductions = floatval($calc_row->tot_approved);
    $tot_interest_rcvd = floatval($calc_row->tot_interest);
    $tot_interest_to_bal = floatval($calc_row->tot_interest_to_bal);
}
$cur_available = floatval($fetch->fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
if (isset($fetch->remaingfd_amt) && $fetch->remaingfd_amt !== null && $fetch->remaingfd_amt !== '' && $fetch->remaingfd_amt != 0) {
    $cur_available = floatval($fetch->remaingfd_amt);
}
// 25-09-2026 end
$fd_no = $fetch->fd_no;
$fd_org_id = intval($fetch->orgnist);
$fd_project_id = intval($fetch->prj_id ?? 0);
$fd_subproject_id = intval($fetch->sprj_id ?? 0);
$fd_project_context_locked = ($fd_project_id > 0 && $fd_subproject_id > 0);
$fd_org_name = '';
$org_query = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id = '$fd_org_id'");
if ($org_row = mysqli_fetch_object($org_query)) {
    $fd_org_name = $org_row->organisation;
}
$fd_projects = array();
$project_query = mysqli_query($con, "SELECT id, pname, ptype FROM prj_project WHERE status = '1' AND (ptype_org = '$fd_org_id' OR LOWER(ptype) = 'corporate') ORDER BY pname ASC");
if ($project_query) {
    while ($project_row = mysqli_fetch_object($project_query)) {
        $fd_projects[] = $project_row;
    }
}
$fd_subprojects = array();
$subproject_query = mysqli_query($con, "SELECT id, pid, spname FROM prj_subproject WHERE status = '1' ORDER BY spname ASC");
if ($subproject_query) {
    while ($subproject_row = mysqli_fetch_object($subproject_query)) {
        $fd_subprojects[] = $subproject_row;
    }
}
?>
<div id="page-wrapper">

    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <h4 class="alert-success fw-bolder p-3 text-center">Register FD Details
                <span class="float-right list_icon mt-1">
                    <a href="fd_view_pdf.php?id=<?php echo $id; ?>" target="_blank" class="btn btn-danger btn-xs mr-2" style="color:white;"><i class="fa fa-file-pdf"></i> Download PDF</a>
                    <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                </span>
            </h4>
        </div>
    </div>
    <!-- /.row -->
    <div class="row">
        <!-- Body Starts Here -->

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <div class="form-row mt-1">
                    <div class="col-lg-12">
                        <?php if ($fetch->status == 8) { ?>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="rchrsn" style="text-decoration: underline;">Recheck Reason:
                                        </label>
                                        <?php echo "<font color='Tomato'><b>" . $fetch->fstgrchk_rsn . "</b></font>"; ?>
                                    </div>
                                </div>
                            </div>
                        <?php } else if ($fetch->status == 9) { ?>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="rchrsn">Recheck Reason: </label>
                                        <?php echo "<font color='Tomato'><b>" . $fetch->scnd_rechkres . "</b></font>"; ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        <?php if ($fetch->status == 6) { ?>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="rchrsn">Cancel Reason: </label>
                                        <?php echo "<font color='Tomato'><b>" . $fetch->fstg_cancelrsn . "</b></font>"; ?>
                                    </div>
                                </div>
                            </div>
                        <?php } elseif ($fetch->status == 7) { ?>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="rchrsn">Cancel Reason: </label>
                                        <?php echo "<font color='Tomato'><b>" . $fetch->scnd_cancelres . "</b></font>"; ?>
                                    </div>
                                </div>
                            </div>
                        <?php  } ?>

                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="orgn">Organisation: </label>
                                <?php $slctor = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnist'");
                                $fetorg = mysqli_fetch_object($slctor);

                                echo $fetorg->organisation;

                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="cifno">CIF No/ CRN No:</label>
                                <?php echo $fetch->ciforcrn_no; ?>
                            </div>
                        </div>
                        <!-- sailesh start 25-09-2026 -->
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="unique_fd_id">Unique FD ID:</label>
                                <b><?php echo !empty($fetch->unique_fd_id) ? htmlspecialchars($fetch->unique_fd_id) : ('FD/' . $fetch->id); ?></b>
                            </div>
                        </div>
                        <!-- 25-09-2026 end -->
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="fno">FD No:</label>
                                <?php echo $fetch->fd_no; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Account No:</label>
                                <?php echo $fetch->accntno; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Original FD Amount:</label>
                                ₹<?php echo number_format($fetch->fd_amt, 2); ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Current Available Principal:</label>
                                <!-- sailesh start 25-09-2026 -->
                                <b class="text-success" style="font-size:15px;">₹<?php echo number_format($cur_available, 2); ?></b>
                                <!-- 25-09-2026 end -->
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="flrn">Amount In Words:</label>
                                <?php
                                $amount = amountInWordsINR($fetch->fd_amt);
                                echo $amount . " Only /-"; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Bank Name:</label>
                                <?php echo $fetch->fd_banknm; ?>
                            </div>
                        </div>


                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Bank IFSC:</label>
                                <?php echo $fetch->bank_ifsc; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">FD Date:</label>
                                <?php
                                $fd_date = $fetch->fd_date;
                                $fd_datefomat = getdateformat($con); //D-M-Y
                                $fd_dt = date($fd_datefomat, strtotime($fd_date));
                                echo $fd_dt; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">FD Exp Date:</label>
                                <?php
                                $fdexp_date = $fetch->fdexpr_date;
                                $fdexp_datefomat = getdateformat($con); //D-M-Y
                                $fdexpr_date = date($fdexp_datefomat, strtotime($fdexp_date));
                                echo $fdexpr_date; ?>
                            </div>
                        </div>


                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Auto Renew:</label>
                                <?php echo $fetch->autornw_fd; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Days:
                                    <?php echo $fetch->fd_days;
                                    if ($fetch->fd_months != '') { ?> Months:
                                    <?php echo $fetch->fd_months;
                                    } ?></label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Annual Rate Of Interest:</label>
                                <?php echo $fetch->fb_rateint; ?>
                            </div>
                        </div>


                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="instcdf">Interest Credit Frequency:</label>
                                <?php echo $fetch->instcrdfq; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="fmta">Maturity Amount:</label>
                                <?php echo $fetch->matr_amt; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="flrn">Lien:</label>
                                <?php echo $fetch->fd_lien; ?>
                            </div>
                        </div>


                        <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="atch">Attachment:</label>
                                <strong><a style="text-decoration: none;"
                                        href="../dwnldfdatt.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->fd_attch; ?>"><?php echo $fetch->fd_attch; ?></a></strong>
                            </div>
                        </div> -->

                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="atch">Attachment:</label>
                                <strong>
                                    <?php

                                    $supported_image = array(
                                        'gif',
                                        'jpg',
                                        'jpeg',
                                        'png',
                                        'jfif'
                                    );

                                    $src_file_name = $fetch->fd_attch;
                                    $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                    if (in_array($ext, $supported_image)) {
                                        echo '<div class="form-group mb-0" id="imgDiv">
                                        <img src="../images/fdattch/' . $fetch->fd_attch . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                    } else {
                                        echo '<div class="form-group mb-0" id="imgDiv">
                                        <img src="../images/logo2.png" class="thumbnail" alt="Image" width="150" height="100" style="margin:0px">
                                        </div>';
                                    }


                                    ?>

                                </strong>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <?php if ($fetch->status == 5 || $fetch->status == 9) { ?>

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h5 class="fw-bolder border-bottom">Encashed Or Canceled FD:</h5>
                    <div class="form-row mt-1">
                        <div class="col-lg-12">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="flrn">Interest Recieved:</label>
                                    <?php echo $fetch->fd_intr_rcvd; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="flrn">Total Amount Recieved:</label>
                                    <?php echo $fetch->fd_amnt_rcvd; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="flrn">Reference:</label>
                                    <?php echo $fetch->fd_ref_dtls; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php } ?>



            <!-- Approval Trail -->
            <?php

            $get_fd_no = explode(" ", $fd_no);
            $Fd_Value = end($get_fd_no);

            $fdResult = mysqli_query($con, "SELECT `id`, `fd_no` FROM `fin_fddtls` WHERE `fd_no`  = '$Fd_Value' ORDER BY `id` DESC");

            if (mysqli_num_rows($fdResult) > 0) {

                while ($fdRow = mysqli_fetch_object($fdResult)) {
                    $id = $fdRow->id;
            ?>


                    <?php

                    $fdhistry = mysqli_query($con, "SELECT h.*, e.fullname FROM fin_fd_enquiry_msgs h LEFT JOIN mstr_emp e ON e.id = h.created_by WHERE h.fd_id = $id ORDER BY h.id DESC");

                    if (mysqli_num_rows($fdhistry) > 0) {
                    ?>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="panel panel-default">
                                <div class="panel-heading bg-dark">
                                    <h5 class="fw-bolder m-0">Approval Trail:</h5>
                                </div>
                                <div class="panel-body">
                                    <div class="panel-group" id="accordion">
                                        <div class="panel panel-default">
                                            <div class="panel-heading">
                                                <h4 class="panel-title">
                                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                                                        class="text-decoration-none"> <i
                                                            class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details
                                                        :</a>
                                                </h4>
                                            </div>
                                            <div id="collapseOne" class="panel-collapse collapse in">
                                                <div class="panel-body">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="table-responsive">
                                                            <table class="table table-striped table-bordered table-hover">
                                                                <thead class="bg-success">
                                                                    <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                                    <th class="text-center">Status</th>
                                                                    <th class="text-center">Action By</th>
                                                                    <th class="text-center">Message</th>
                                                                    <th class="text-center">Trail Date</th>
                                                                    <th class="text-center">IP Address</th>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    $i = 1;
                                                                    while ($row = mysqli_fetch_object($fdhistry)) {
                                                                        $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
                                                                        $employee = mysqli_fetch_object($employeeQuery);
                                                                    ?>
                                                                        <tr>
                                                                            <td class="text-center"><?php echo $i; ?></td>
                                                                            <td class="text-center"><?php echo $row->remark; ?>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <?php echo $employee->fullname; ?></td>
                                                                            <td class="text-center"><?php echo $row->message; ?>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <?php
                                                                                $created_on = $row->created_on;
                                                                                $con_datefomat = getdateformat($con); //D-M-Y
                                                                                $con_dt = date($con_datefomat, strtotime($created_on));
                                                                                $your_array = explode(" ", $created_on);
                                                                                ?>
                                                                                <?php echo $con_dt . " " . $your_array[1]; ?></td>
                                                                            <td class="text-center">
                                                                                <?php echo $row->ip_address; ?></td>
                                                                        </tr>
                                                                    <?php
                                                                        $i++;
                                                                    }
                                                                    ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

            <?php
                    } // history check
                } // fd loop
            } // fd check
            ?>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">Status:</h5>
                    </div>
                    <!-- .panel-heading -->
                    <div class="panel-body">
                        <div class="panel-group" id="accordion">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOn">Activation
                                            Status</a>
                                    </h4>
                                </div>
                                <div id="collapseOn" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        <div class="col-lg-12">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <label style="text-decoration: underline;">Activation
                                                    Status:</label>
                                                <div class="form-group">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr style="color: #900c09;">
                                                                <th>#</th>
                                                                <th>Start Date:</th>
                                                                <th>Expiry Date:</th>
                                                                <th>Created On:</th>
                                                            </tr>
                                                        </thead>
                                                        <?php
                                                        $sl = 1;
                                                        $fcrdlqury = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetch->id'");
                                                        $cntclm = mysqli_num_rows($fcrdlqury);
                                                        if ($cntclm > 0) {
                                                            while ($getcrdlmt = mysqli_fetch_object($fcrdlqury)) {
                                                                $con_datefomat = getdateformat($con); //D-M-Y
                                                        ?>
                                                                <tbody>
                                                                    <tr>
                                                                        <td><?php echo $sl; ?></td>
                                                                        <td>
                                                                            <?php
                                                                            $get_fddt_created_on = $getcrdlmt->fd_date;
                                                                            $con_fd_dt = date($con_datefomat, strtotime($get_fddt_created_on));
                                                                            $yours_fd_array = explode(" ", $get_fddt_created_on);
                                                                            ?>
                                                                            <?php echo $con_fd_dt . " " . $yours_fd_array[1]; ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php
                                                                            $get_fddt_exp_on = $getcrdlmt->fdexpr_date;
                                                                            $exp_fd_dt = date($con_datefomat, strtotime($get_fddt_exp_on));
                                                                            $yours_fdexp_array = explode(" ", $get_fddt_exp_on);
                                                                            ?>
                                                                            <?php echo $exp_fd_dt . " " . $yours_fdexp_array[1]; ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php
                                                                            $crd_created_on = $getcrdlmt->created_on;
                                                                            $con_crd_dt = date($con_datefomat, strtotime($crd_created_on));
                                                                            $yours_crd_array = explode(" ", $crd_created_on);
                                                                            ?>
                                                                            <?php echo $con_crd_dt . " " . $yours_crd_array[1]; ?>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            <?php $sl++;
                                                            }
                                                        } else { ?>
                                                            <tbody>
                                                                <tr>
                                                                    <td colspan="4" style="text-align: center;">
                                                                        <strong>No Records
                                                                            Found</strong>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        <?php } ?>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">Used
                                            Status</a>
                                    </h4>
                                </div>
                                <div id="collapseTwo" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <label>Used In</label>
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr style="color: #900c09;">
                                                            <th>#</th>
                                                            <th>Date:</th>
                                                            <th>Used In:</th>
                                                            <th>Used No.:</th>
                                                            <th>FD Amount:</th>
                                                            <th>Used Amount</th>
                                                            <th>Status:</th>
                                                        </tr>
                                                    </thead>
                                                    <?php
                                                    $sl = 1;

                                                    $slctbgu = mysqli_query($con, "SELECT * FROM `fin_fd_useddetail` WHERE `fd_id` ='" . $fetch->id . "' ");

                                                    $count_bg = mysqli_num_rows($slctbgu);

                                                    if ($count_bg > 0) {
                                                        while ($fetchbgap = mysqli_fetch_object($slctbgu)) {

                                                    ?>
                                                            <tbody>
                                                                <tr>
                                                                    <td><?php echo $sl; ?></td>
                                                                    <td>
                                                                        <strong>
                                                                            <?php
                                                                            $bgap_created_on = $fetchbgap->created_on;
                                                                            $con_datefomat = getdateformat($con); //D-M-Y
                                                                            $bgap_con_dt = date($con_datefomat, strtotime($bgap_created_on));
                                                                            $bgap_your_array = explode(" ", $bgap_con_dt);
                                                                            ?>
                                                                            <?php echo $bgap_con_dt . " " . $bgap_your_array[1]; ?>
                                                                        </strong>
                                                                    </td>
                                                                    <td><strong><?php echo $fetchbgap->secrettype; ?></strong>
                                                                    </td>
                                                                    <td><strong><?php echo $fetchbgap->security_no; ?></strong>
                                                                    </td>
                                                                    <td><strong><?php echo $fetchbgap->fd_amount ?></strong>
                                                                    </td>
                                                                    <td><strong><?php echo $fetchbgap->fd_usedamt; ?></strong>
                                                                    </td>
                                                                    </td>
                                                                    <td><?php
                                                                        if ($fetchbgap->status == 1) {
                                                                            echo "Approved";
                                                                        } elseif ($fetchbgap->status == 2) {
                                                                            echo "Released";
                                                                        }

                                                                        ?></td>
                                                                </tr>
                                                            </tbody>
                                                        <?php
                                                            $sl++;
                                                        }
                                                    } else { ?>
                                                        <tbody>
                                                            <tr>
                                                                <td colspan="7" style="text-align: center;">
                                                                    <strong>No Records
                                                                        Found</strong>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    <?php } ?>

                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Cancellation / Encashment Trail Section -->
            <?php
            $child_trx_qry = mysqli_query($con, "SELECT t.*, m.fullname as raised_by_name FROM fin_fd_transactions t LEFT JOIN mstr_emp m ON m.id = t.created_by WHERE t.parent_fd_id = '$id' ORDER BY t.id DESC");
            $has_child_trx = (mysqli_num_rows($child_trx_qry) > 0);

            // Calculate totals
            $tot_approved_deductions = 0;
            $tot_interest_rcvd = 0;
            $tot_interest_to_bal = 0;
            $calc_qry = mysqli_query($con, "SELECT 
                SUM(requested_principal) as tot_approved, 
                SUM(interest_received) as tot_interest,
                SUM(CASE WHEN interest_adjustment = 'balance_amount' THEN interest_received ELSE 0 END) as tot_interest_to_bal 
                FROM fin_fd_transactions WHERE parent_fd_id = '$id' AND status = 1");
            if ($calc_row = mysqli_fetch_object($calc_qry)) {
                $tot_approved_deductions = floatval($calc_row->tot_approved);
                $tot_interest_rcvd = floatval($calc_row->tot_interest);
                $tot_interest_to_bal = floatval($calc_row->tot_interest_to_bal);
            }
            $cur_available = floatval($fetch->fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
            if (isset($fetch->remaingfd_amt) && $fetch->remaingfd_amt !== null && $fetch->remaingfd_amt !== '' && $fetch->remaingfd_amt != 0) {
                $cur_available = floatval($fetch->remaingfd_amt);
            }
            ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
                <div class="panel panel-info">
                    <div class="panel-heading bg-primary text-white clearfix" style="background:#17a2b8; color:#fff;">
                        <h5 class="fw-bolder m-0 pull-left"><i class="fa fa-history"></i> Cancellation & Encashment Trail (Parent FD: <?php echo htmlspecialchars($fetch->fd_no); ?>)</h5>
                    </div>
                    <div class="panel-body">
                        <!-- Calculation Summary Cards -->
                        <div class="row mb-3">
                            <div class="col-md-3 col-sm-6 col-xs-12">
                                <div class="well well-sm text-center" style="background:#f4f6f9; border-left:4px solid #007bff;">
                                    <small class="text-muted text-uppercase">Original Principal</small>
                                    <h4 class="m-0 font-weight-bold">₹<?php echo number_format($fetch->fd_amt, 2); ?></h4>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-xs-12">
                                <div class="well well-sm text-center" style="background:#f4f6f9; border-left:4px solid #dc3545;">
                                    <small class="text-muted text-uppercase">Total Approved Deductions</small>
                                    <h4 class="m-0 font-weight-bold text-danger">₹<?php echo number_format($tot_approved_deductions, 2); ?></h4>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-xs-12">
                                <div class="well well-sm text-center" style="background:#f4f6f9; border-left:4px solid #28a745;">
                                    <small class="text-muted text-uppercase">Current Available Principal</small>
                                    <h4 class="m-0 font-weight-bold text-success">₹<?php echo number_format($cur_available, 2); ?></h4>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-xs-12">
                                <div class="well well-sm text-center" style="background:#f4f6f9; border-left:4px solid #ffc107;">
                                    <small class="text-muted text-uppercase">Total Interest Received</small>
                                    <h4 class="m-0 font-weight-bold text-warning">₹<?php echo number_format($tot_interest_rcvd, 2); ?></h4>
                                </div>
                            </div>
                        </div>

                        <!-- Child Transactions Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover mb-0">
                                <thead>
                                    <tr class="bg-dark text-white">
                                        <th class="text-center">#</th>
                                        <th class="text-center">Trx Code</th>
                                        <th class="text-center">Type</th>
                                        <th class="text-center">Requested Principal</th>
                                        <!-- sailesh start 25-09-2026 -->
                                        <th class="text-center">Other Charges</th>
                                        <!-- 25-09-2026 end -->
                                        <th class="text-center">Interest Rcvd</th>
                                        <th class="text-center">Interest Adjustment</th>
                                        <th class="text-center">Total Settlement</th>
                                        <th class="text-center">Reference No</th>
                                        <th class="text-center">Reason</th>
                                        <th class="text-center">Raised By / Date</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($has_child_trx) {
                                        $trx_i = 1;
                                        while ($trx = mysqli_fetch_object($child_trx_qry)) {
                                            $badge = 'label-warning';
                                            $st_name = 'Pending';
                                            if ($trx->status == 1) {
                                                $badge = 'label-success';
                                                $st_name = 'Approved';
                                            } else if ($trx->status == 6) {
                                                $badge = 'label-danger';
                                                $st_name = 'Rejected';
                                            } else if ($trx->status == 4) {
                                                $badge = 'label-info';
                                                $st_name = 'Hold';
                                            } else if ($trx->status == 3) {
                                                $badge = 'label-primary';
                                                $st_name = 'Recheck';
                                            }
                                            $adj_label = ($trx->interest_adjustment == 'cancellation_amount') ? 'Against Cancellation Amt' : 'Against Balance Amt';
                                    ?>
                                            <tr>
                                                <td class="text-center"><?php echo $trx_i++; ?></td>
                                                <td class="text-center"><b><?php echo htmlspecialchars($trx->trans_code ?? ('TRX-' . $trx->id)); ?></b></td>
                                                <td class="text-center"><span class="label <?php echo ($trx->trans_type == 'Cancellation') ? 'label-danger' : 'label-warning'; ?>"><?php echo $trx->trans_type; ?> (<?php echo ($trx->is_partial == 1) ? 'Partial' : 'Full'; ?>)</span></td>
                                                <td class="text-center">₹<?php echo number_format($trx->requested_principal, 2); ?></td>
                                                <!-- sailesh start 25-09-2026 -->
                                                <?php
                                                $oth_name = '-';
                                                if (!empty($trx->other_charges)) {
                                                    $oth_q = mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE id = '{$trx->other_charges}'");
                                                    if ($oth_row = mysqli_fetch_object($oth_q)) {
                                                        $oth_name = $oth_row->subtypenm;
                                                    }
                                                }
                                                ?>
                                                <td class="text-center"><?php echo htmlspecialchars($oth_name); ?></td>
                                                <!-- 25-09-2026 end -->
                                                <td class="text-center">₹<?php echo number_format($trx->interest_received, 2); ?></td>
                                                <td class="text-center"><?php echo $adj_label; ?></td>
                                                <td class="text-center font-weight-bold">₹<?php echo number_format($trx->total_settlement_amt, 2); ?></td>
                                                <td class="text-center"><?php echo htmlspecialchars($trx->payment_reference ?? 'N/A'); ?></td>
                                                <td class="text-center"><?php echo htmlspecialchars($trx->reason); ?></td>
                                                <td class="text-center"><?php echo htmlspecialchars($trx->raised_by_name ?? 'User'); ?><br><small><?php echo date('d-m-Y H:i', strtotime($trx->created_on)); ?></small></td>
                                                <td class="text-center"><span class="label <?php echo $badge; ?>"><?php echo $st_name; ?></span></td>
                                                <td class="text-center">
                                                    <a href="fixed_deposit/fd_partial/view_fd_transaction.php?id=<?php echo $trx->id; ?>" class="btn btn-xs btn-primary"><i class="fa fa-eye"></i> View</a>
                                                    <?php if (($trx->status == 0 || $trx->status == 3) && ($trx->created_by == $session_id || $session_id == 43 || $session_id == 802)) { ?>
                                                        <a href="fixed_deposit/fd_partial/edit_fd_transaction.php?id=<?php echo $trx->id; ?>" class="btn btn-xs btn-warning"><i class="fa fa-pencil"></i> Edit</a>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                            <!-- Approval Trail Accordion for this Child Transaction -->
                                            <?php
                                            $msg_qry = mysqli_query($con, "SELECT h.*, e.fullname FROM fin_fd_trans_enquiry_msgs h LEFT JOIN mstr_emp e ON e.id = h.created_by WHERE h.trans_id = '$trx->id' ORDER BY h.id ASC");
                                            if (mysqli_num_rows($msg_qry) > 0) {
                                            ?>
                                                <tr>
                                                    <td colspan="13" class="p-1 bg-light">
                                                        <details class="m-1">
                                                            <summary class="text-primary font-weight-bold" style="cursor:pointer;"><i class="fa fa-caret-right"></i> View Approval / Activity Trail for <?php echo htmlspecialchars($trx->trans_code ?? ('TRX-' . $trx->id)); ?></summary>
                                                            <table class="table table-bordered table-sm mt-2 mb-0 bg-white">
                                                                <thead>
                                                                    <tr class="info">
                                                                        <th style="width:50px;">#</th>
                                                                        <th>Status / Remark</th>
                                                                        <th>Action By</th>
                                                                        <th>Message</th>
                                                                        <th>Date & Time</th>
                                                                        <th>IP Address</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php $m_i = 1;
                                                                    while ($msg_row = mysqli_fetch_object($msg_qry)) { ?>
                                                                        <tr>
                                                                            <td><?php echo $m_i++; ?></td>
                                                                            <td><b><?php echo htmlspecialchars($msg_row->remark); ?></b></td>
                                                                            <td><?php echo htmlspecialchars($msg_row->fullname ?? 'Approver'); ?></td>
                                                                            <td><?php echo htmlspecialchars($msg_row->message); ?></td>
                                                                            <td><?php echo date('d-m-Y H:i', strtotime($msg_row->created_on)); ?></td>
                                                                            <td><?php echo htmlspecialchars($msg_row->ip_address); ?></td>
                                                                        </tr>
                                                                    <?php } ?>
                                                                </tbody>
                                                            </table>
                                                        </details>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        <?php }
                                    } else { ?>
                                        <tr>
                                            <td colspan="13" class="text-center text-muted p-3">No partial cancellation or encashment requests have been raised against this FD.</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons Section -->
            <?php
            $fdid = $_GET['id'];
            $slctrfd = mysqli_query($con, "SELECT * FROM `fin_fd_useddetail` WHERE `fd_id`='$fdid' AND `status`='1'");
            $cntrfd = mysqli_num_rows($slctrfd);

            // Check for pending child transactions
            $pending_trx_qry = mysqli_query($con, "SELECT id, trans_code, trans_type, requested_principal FROM fin_fd_transactions WHERE parent_fd_id = '$fdid' AND status = 0");
            $pending_count = mysqli_num_rows($pending_trx_qry);
            $pending_trx = ($pending_count > 0) ? mysqli_fetch_object($pending_trx_qry) : null;
            $session_id = intval($_SESSION['ERP_SESS_ID']);
            //echo $fetch->created_by;
            ?>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
                <?php if ($cntrfd > 0) { ?>
                    <div class="alert alert-warning">
                        <i class="fa fa-lock"></i> <strong>FD Locked:</strong> This FD is currently utilized in Bank Guarantee / Security. Cancellation and encashment are disabled until it is released.
                    </div>
                <?php } elseif ($pending_count > 0) { ?>
                    <div class="alert alert-info">
                        <i class="fa fa-clock-o"></i> <strong>Pending Approval Request:</strong> A child <b><?php echo $pending_trx->trans_type; ?></b> request (Code: <b><?php echo $pending_trx->trans_code; ?></b> for ₹<?php echo number_format($pending_trx->requested_principal, 2); ?>) is currently pending approval. Additional requests can be submitted once this pending request is completed.
                        <a href="fixed_deposit/fd_partial/view_fd_transaction.php?id=<?php echo $pending_trx->id; ?>" class="btn btn-xs btn-primary ml-2"><i class="fa fa-eye"></i> View Pending Request</a>
                        <?php if ($pending_trx->created_by == $session_id || $session_id == 43 || $session_id == 802) { ?>
                            <a href="fixed_deposit/fd_partial/edit_fd_transaction.php?id=<?php echo $pending_trx->id; ?>" class="btn btn-xs btn-warning ml-2"><i class="fa fa-pencil"></i> Edit Request</a>
                        <?php } ?>
                    </div>
                <?php } elseif ($cur_available <= 0 || $fetch->status == 9 || $fetch->status == 5) { ?>
                    <div class="alert alert-secondary text-center">
                        <i class="fa fa-check-circle"></i> <strong>Completed:</strong> This FD has zero remaining available balance and is fully processed.
                    </div>
                <?php } elseif ($fetch->status == 1 && $cur_available > 0 && ($fetch->created_by == $session_id || $session_id == '43' || $session_id == '802')) { ?>
                    <div class="text-right mb-3">
                        <button type="button" class="btn btn-primary" id="fdencash<?php echo $fetch->id; ?>" style="margin-right:10px;">
                            <i class="fa fa-money"></i> Request Partial / Full Encashment
                        </button>
                        <button type="button" class="btn btn-danger" id="rfdcancel<?php echo $fetch->id; ?>">
                            <i class="fa fa-ban"></i> Request Partial / Full Cancellation
                        </button>
                    </div>
                <?php } ?>
            </div>

            <script type="text/javascript">
                function filterFdSubprojects(projectId, subprojectId) {
                    var projectValue = jQuery('#' + projectId).val();
                    var subprojectSelect = jQuery('#' + subprojectId);
                    var selectedValue = subprojectSelect.val() || subprojectSelect.attr('data-selected');
                    var allSubprojectOptions = subprojectSelect.data('fd-subproject-options');

                    if (!allSubprojectOptions) {
                        allSubprojectOptions = subprojectSelect.find('option[data-project]').clone();
                        subprojectSelect.data('fd-subproject-options', allSubprojectOptions);
                    }

                    subprojectSelect.find('option[data-project]').remove();
                    if (projectValue !== '') {
                        allSubprojectOptions.each(function() {
                            if (jQuery(this).attr('data-project') === projectValue) {
                                subprojectSelect.append(jQuery(this).clone());
                            }
                        });
                    }

                    var selectedStillValid = subprojectSelect.find('option[value="' + selectedValue + '"]').length > 0;
                    subprojectSelect.val(selectedStillValid ? selectedValue : '').trigger('change');
                }

                jQuery(document).ready(function() {
                    filterFdSubprojects('cancel_project', 'cancel_subproject');
                    filterFdSubprojects('encash_project', 'encash_subproject');
                    jQuery('#rfdcancel<?php echo $fetch->id; ?>').on('click', function(event) {
                        jQuery('#cancelfd<?php echo $fetch->id; ?>').toggle('show');
                        jQuery('#enchasedfd<?php echo $fetch->id; ?>').hide();
                        calculateCancellation();
                    });
                    jQuery('#fdencash<?php echo $fetch->id; ?>').on('click', function(event) {
                        jQuery('#enchasedfd<?php echo $fetch->id; ?>').toggle('show');
                        jQuery('#cancelfd<?php echo $fetch->id; ?>').hide();
                        calculateEncashment();
                    });
                    jQuery('#requested_principal, #interest_received').on('input change keyup', calculateCancellation);
                    jQuery('#interest_adjustment').on('change', calculateCancellation);
                    jQuery('#requested_principal_encash, #interest_received_encash').on('input change keyup', calculateEncashment);
                    jQuery('#interest_adjustment_encash').on('change', calculateEncashment);
                });

                function calculateCancellation() {
                    var avail = parseFloat('<?php echo $cur_available; ?>') || 0;
                    var req = parseFloat(jQuery('#requested_principal').val()) || 0;
                    var intr = parseFloat(jQuery('#interest_received').val()) || 0;
                    var adj = jQuery('#interest_adjustment').val();
                    var hasError = false;

                    if (req > avail) {
                        jQuery('#req_principal_error').text('Proposed principal cannot exceed available principal of ₹' + avail.toFixed(2)).show();
                        hasError = true;
                    } else if (req <= 0) {
                        jQuery('#req_principal_error').text('Proposed principal must be greater than zero.').show();
                        hasError = true;
                    } else {
                        jQuery('#req_principal_error').hide();
                    }

                    if (intr < 0) {
                        hasError = true;
                    }

                    if (!adj) {
                        jQuery('#adj_cancel_error').text('Please select an adjustment method.').show();
                        hasError = true;
                    } else {
                        jQuery('#adj_cancel_error').hide();
                    }

                    jQuery('#fcancel_btn').prop('disabled', hasError);

                    var tot = 0;
                    var bal = 0;

                    if (adj === 'balance_amount') {
                        // Interest adjusted against remaining balance
                        tot = req;
                        bal = (avail - req) + intr;
                        jQuery('#cancel_total_settlement_note').text('Principal Only (Interest Adjusted in Balance)');
                        jQuery('#cancel_balance_after_note').text('Remaining Principal + Interest');
                    } else {
                        // Interest adjusted against cancellation amount
                        tot = req + intr;
                        bal = avail - req;
                        jQuery('#cancel_total_settlement_note').text('Principal + Interest');
                        jQuery('#cancel_balance_after_note').text('Remaining Principal');
                    }

                    jQuery('#cancellation_amount').val(tot.toFixed(2));
                    jQuery('#projected_balance').val(bal.toFixed(2));
                }

                function calculateEncashment() {
                    var avail = parseFloat('<?php echo $cur_available; ?>') || 0;
                    var req = parseFloat(jQuery('#requested_principal_encash').val()) || 0;
                    var intr = parseFloat(jQuery('#interest_received_encash').val()) || 0;
                    var adj = jQuery('#interest_adjustment_encash').val();
                    var hasError = false;

                    if (req > avail) {
                        jQuery('#req_encash_error').text('Proposed principal cannot exceed available principal of ₹' + avail.toFixed(2)).show();
                        hasError = true;
                    } else if (req <= 0) {
                        jQuery('#req_encash_error').text('Proposed principal must be greater than zero.').show();
                        hasError = true;
                    } else {
                        jQuery('#req_encash_error').hide();
                    }

                    if (intr < 0) {
                        hasError = true;
                    }

                    if (!adj) {
                        jQuery('#adj_encash_error').text('Please select an adjustment method.').show();
                        hasError = true;
                    } else {
                        jQuery('#adj_encash_error').hide();
                    }

                    jQuery('#encash_btn').prop('disabled', hasError);

                    var tot = 0;
                    var bal = 0;

                    if (adj === 'balance_amount') {
                        // Interest adjusted against remaining balance
                        tot = req;
                        bal = (avail - req) + intr;
                        jQuery('#encash_total_settlement_note').text('Principal Only (Interest Adjusted in Balance)');
                        jQuery('#encash_balance_after_note').text('Remaining Principal + Interest');
                    } else {
                        // Interest adjusted against encashment amount
                        tot = req + intr;
                        bal = avail - req;
                        jQuery('#encash_total_settlement_note').text('Principal + Interest');
                        jQuery('#encash_balance_after_note').text('Remaining Principal');
                    }

                    jQuery('#encashment_amount').val(tot.toFixed(2));
                    jQuery('#projected_balance_encash').val(bal.toFixed(2));
                }
            </script>
        </div>

        <!-- Cancellation Request Form -->
        <div id="cancelfd<?php echo $fetch->id; ?>" style="display: none; margin-top:10px;" class="col-lg-12">
            <form method="post" class="forms-sample" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-info" style="">
                            <div class="panel-heading" style="color:white;">
                                <h4 class="panel-title"><i class="fa fa-ban"></i> Request FD Cancellation (Parent FD: <?php echo htmlspecialchars($fetch->fd_no); ?>)</h4>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Organisation</label>
                                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($fd_org_name); ?>" readonly>
                                            <input type="hidden" name="org" value="<?php echo $fd_org_id; ?>">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="cancel_project">Project <span class="required-field">*</span></label>
                                            <select class="form-control select2" name="<?php echo $fd_project_context_locked ? '' : 'pr_id'; ?>" id="cancel_project" required onchange="filterFdSubprojects('cancel_project', 'cancel_subproject')" <?php echo $fd_project_context_locked ? 'disabled' : ''; ?>>
                                                <option value="">Select Project</option>
                                                <?php foreach ($fd_projects as $project_option) { ?>
                                                    <option value="<?php echo intval($project_option->id); ?>" <?php echo ($fd_project_id == $project_option->id) ? 'selected' : ''; ?>><?php echo htmlspecialchars($project_option->pname); ?><?php echo (strtolower($project_option->ptype) == 'corporate') ? ' (Corporate)' : ''; ?></option>
                                                <?php } ?>
                                            </select>
                                            <?php if ($fd_project_context_locked) { ?><input type="hidden" name="pr_id" value="<?php echo $fd_project_id; ?>"><?php } ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="cancel_subproject">Subproject</label>
                                            <select class="form-control select2" name="<?php echo $fd_project_context_locked ? '' : 'spr_id'; ?>" id="cancel_subproject" data-selected="<?php echo $fd_subproject_id; ?>" <?php echo $fd_project_context_locked ? 'disabled' : ''; ?>>
                                                <option value="">Select Subproject</option>
                                                <?php foreach ($fd_subprojects as $subproject_option) { ?>
                                                    <option value="<?php echo intval($subproject_option->id); ?>" data-project="<?php echo intval($subproject_option->pid); ?>" <?php echo ($fd_subproject_id == $subproject_option->id) ? 'selected' : ''; ?>><?php echo htmlspecialchars($subproject_option->spname); ?></option>
                                                <?php } ?>
                                            </select>
                                            <?php if ($fd_project_context_locked) { ?><input type="hidden" name="spr_id" value="<?php echo $fd_subproject_id; ?>"><?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>Current Available Principal (₹)</label>
                                            <input type="text" class="form-control" value="<?php echo number_format($cur_available, 2); ?>" readonly style="font-weight:bold; background:#e9ecef;">
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="requested_principal">Proposed Partial Principal <span class="required-field">*</span></label>
                                            <input type="number" class="form-control" name="requested_principal" id="requested_principal"
                                                step="0.01" min="0.01" max="<?php echo $cur_available; ?>" value="<?php echo $cur_available; ?>" required oninput="calculateCancellation()">
                                            <small class="text-muted">Max: ₹<?php echo number_format($cur_available, 2); ?></small>
                                            <div id="req_principal_error" style="color:red; display:none; font-size:12px;"></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="other_charges">Other Charges<span class="required-field">*</span></label>
                                            <select class="form-control select2" name="other_charges" id="other_charges" required ">
                                                <option value="">Select Other Charges</option>
                                                          <?php
                                                            $queryoth = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype WHERE lnkwith LIKE 'Indivisual'");
                                                            while ($other = mysqli_fetch_object($queryoth)) {
                                                                echo "<option value='$other->id'>" . $other->subtypenm . "</option>";
                                                            }
                                                           ?>
                                            </select>
                                            <div id="other_charges_error" style="color:red; display:none; font-size:12px; margin-top:3px;"></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="interest_received">Interest Received <span class="required-field">*</span></label>
                                            <input type="number" class="form-control" name="interest_received" id="interest_received"
                                                step="0.01" min="0" value="0.00" required oninput="calculateCancellation()">
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="interest_adjustment">Interest Adjustment Method <span class="required-field">*</span></label>
                                            <select class="form-control select2" name="interest_adjustment" id="interest_adjustment" required onchange="calculateCancellation()">
                                                
                                                <option value="balance_amount">Adjust Interest Against Balance Amount</option>
                                                <option value="cancellation_amount">Adjust Interest Against Cancellation Amount</option>
                                            </select>
                                            <div id="adj_cancel_error" style="color:red; display:none; font-size:12px; margin-top:3px;"></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label>Total Settlement Amount (₹)</label>
                                            <input type="text" class="form-control" name="cancellation_amount" id="cancellation_amount"
                                                value="<?php echo number_format($cur_available, 2, '.', ''); ?>" readonly style="font-weight:bold; background:#d4edda; color:#155724;">
                                            <small class="text-muted" id="cancel_total_settlement_note">Principal + Interest</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label>Balance After Approval (₹)</label>
                                            <input type="text" class="form-control" name="projected_balance" id="projected_balance"
                                                value="0.00" readonly style="font-weight:bold; background:#e2e3e5;">
                                            <small class="text-muted" id="cancel_balance_after_note">Remaining Principal</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label for="attachment">Attachment</label>
                                            <input type="file" class="form-control" name="attachment" id="attachment"
                                                placeholder="Attachment" >
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="payment_ref">Payment Reference / Cheque No.</label>
                                            <input type="text" class="form-control" name="payment_ref" id="payment_ref"
                                                placeholder="Enter bank reference or cheque number" maxlength="100">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="cncl_res" style="color: #de140e;">Cancellation Reason <span class="required-field">*</span></label>
                                            <textarea class="form-control" name="cncl_res" id="cncl_res" rows="3" style="resize: none;"
                                                required placeholder="State specific reason for cancellation request"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12" style="text-align: right; margin-top: 15px;">
                                        <button type="submit" name="fcancel" id="fcancel_btn" value="Submit"
                                            class="btn btn-danger mr-2" style="font-weight: bolder;">
                                            <i class="fa fa-paper-plane"></i> Submit Cancellation Request for Approval
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="jQuery('#cancelfd<?php echo $fetch->id; ?>').hide();">
                                            <i class="fa fa-times"></i> Close
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Encashment Request Form -->
        <div id="enchasedfd<?php echo $fetch->id; ?>" style="display: none; margin-top:10px;" class="col-lg-12">
            <form method="post" class="forms-sample" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-success">
                            <div class="panel-heading">
                                <h4 class="panel-title"><i class="fa fa-money"></i> Request FD Encashment (Parent FD: <?php echo htmlspecialchars($fetch->fd_no); ?>)</h4>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Organisation</label>
                                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($fd_org_name); ?>" readonly>
                                            <input type="hidden" name="org" value="<?php echo $fd_org_id; ?>">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="encash_project">Project <span class="required-field">*</span></label>
                                            <select class="form-control select2" name="<?php echo $fd_project_context_locked ? '' : 'pr_id_encash'; ?>" id="encash_project" required onchange="filterFdSubprojects('encash_project', 'encash_subproject')" <?php echo $fd_project_context_locked ? 'disabled' : ''; ?>>
                                                <option value="">Select Project</option>
                                                <?php foreach ($fd_projects as $project_option) { ?>
                                                    <option value="<?php echo intval($project_option->id); ?>" <?php echo ($fd_project_id == $project_option->id) ? 'selected' : ''; ?>><?php echo htmlspecialchars($project_option->pname); ?><?php echo (strtolower($project_option->ptype) == 'corporate') ? ' (Corporate)' : ''; ?></option>
                                                <?php } ?>
                                            </select>
                                            <?php if ($fd_project_context_locked) { ?><input type="hidden" name="pr_id_encash" value="<?php echo $fd_project_id; ?>"><?php } ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="encash_subproject">Subproject</label>
                                            <select class="form-control select2" name="<?php echo $fd_project_context_locked ? '' : 'spr_id_encash'; ?>" id="encash_subproject" data-selected="<?php echo $fd_subproject_id; ?>" <?php echo $fd_project_context_locked ? 'disabled' : ''; ?>>
                                                <option value="">Select Subproject</option>
                                                <?php foreach ($fd_subprojects as $subproject_option) { ?>
                                                    <option value="<?php echo intval($subproject_option->id); ?>" data-project="<?php echo intval($subproject_option->pid); ?>" <?php echo ($fd_subproject_id == $subproject_option->id) ? 'selected' : ''; ?>><?php echo htmlspecialchars($subproject_option->spname); ?></option>
                                                <?php } ?>
                                            </select>
                                            <?php if ($fd_project_context_locked) { ?><input type="hidden" name="spr_id_encash" value="<?php echo $fd_subproject_id; ?>"><?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>Current Available Principal (₹)</label>
                                            <input type="text" class="form-control" value="<?php echo number_format($cur_available, 2); ?>" readonly style="font-weight:bold; background:#e9ecef;">
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="requested_principal_encash">Proposed Partial Principal <span class="required-field">*</span></label>
                                            <input type="number" class="form-control" name="requested_principal_encash" id="requested_principal_encash"
                                                step="0.01" min="0.01" max="<?php echo $cur_available; ?>" value="<?php echo $cur_available; ?>" required oninput="calculateEncashment()">
                                            <small class="text-muted">Max: ₹<?php echo number_format($cur_available, 2); ?></small>
                                            <div id="req_encash_error" style="color:red; display:none; font-size:12px;"></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="other_charges">Other Charges<span class="required-field">*</span></label>
                                            <select class="form-control select2" name="other_charges" id="other_charges" required ">
                                                <option value="">Select Other Charges</option>
                                                          <?php
                                                            $queryoth = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype WHERE lnkwith LIKE 'Indivisual'");
                                                            while ($other = mysqli_fetch_object($queryoth)) {
                                                                echo "<option value='$other->id'>" . $other->subtypenm . "</option>";
                                                            }
                                                           ?>
                                            </select>
                                            <div id="other_charges_error" style="color:red; display:none; font-size:12px; margin-top:3px;"></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="interest_received_encash">Interest Received <span class="required-field">*</span></label>
                                            <input type="number" class="form-control" name="interest_received_encash" id="interest_received_encash"
                                                step="0.01" min="0" value="0.00" required oninput="calculateEncashment()">
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="interest_adjustment_encash">Interest Adjustment Method <span class="required-field">*</span></label>
                                            <select class="form-control select2" name="interest_adjustment_encash" id="interest_adjustment_encash" required onchange="calculateEncashment()">
                                                
                                                <option value="balance_amount">Adjust Interest Against Balance Amount</option>
                                                <option value="cancellation_amount">Adjust Interest Against Encashment Amount</option>
                                            </select>
                                            <div id="adj_encash_error" style="color:red; display:none; font-size:12px; margin-top:3px;"></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label>Total Settlement Amount (₹)</label>
                                            <input type="text" class="form-control" name="encashment_amount" id="encashment_amount"
                                                value="<?php echo number_format($cur_available, 2, '.', ''); ?>" readonly style="font-weight:bold; background:#d4edda; color:#155724;">
                                            <small class="text-muted" id="encash_total_settlement_note">Principal + Interest</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label>Balance After Approval (₹)</label>
                                            <input type="text" class="form-control" name="projected_balance_encash" id="projected_balance_encash"
                                                value="0.00" readonly style="font-weight:bold; background:#e2e3e5;">
                                            <small class="text-muted" id="encash_balance_after_note">Remaining Principal</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label for="attachment">Attachment</label>
                                            <input type="file" class="form-control" name="attachment" id="attachment"
                                                placeholder="Attachment" >
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="payment_ref_encash">Payment Reference / Cheque No.</label>
                                            <input type="text" class="form-control" name="payment_ref_encash" id="payment_ref_encash"
                                                placeholder="Enter bank reference or cheque number" maxlength="100">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="encash_res" style="color: #de140e;">Encashment Reason <span class="required-field">*</span></label>
                                            <textarea class="form-control" name="encash_res" id="encash_res" rows="3"
                                                style="resize: none;" required
                                                placeholder="State specific reason for encashment request"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12" style="text-align: right; margin-top: 15px;">
                                        <button type="submit" name="encash" id="encash_btn" value="Submit"
                                            class="btn btn-success mr-2" style="font-weight: bolder;">
                                            <i class="fa fa-paper-plane"></i> Submit Encashment Request for Approval
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="jQuery('#enchasedfd<?php echo $fetch->id; ?>').hide();">
                                            <i class="fa fa-times"></i> Close
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- //Body Ends Here -->
    </div>
    <!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
</div>
<script>
    $(document).ready(function() {
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });

    });
</script>
<?php

function numToWordsRec($number)
{
    $words = array(
        0 => 'Zero',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety'
    );

    if ($number < 20) {
        return $words[$number];
    }

    if ($number < 100) {
        return $words[10 * floor($number / 10)] .
            ($number % 10 > 0 ? ' ' . $words[$number % 10] : '');
    }

    if ($number < 1000) {
        return $words[floor($number / 100)] . ' Hundred'
            . ($number % 100 > 0 ? ' ' . numToWordsRec($number % 100) : '');
    }

    if ($number < 100000) { // Less than 1 lakh
        return numToWordsRec(floor($number / 1000)) .
            ' Thousand' . ($number % 1000 > 0 ? ' ' . numToWordsRec($number % 1000) : '');
    }

    if ($number < 10000000) { // Less than 1 crore
        return numToWordsRec(floor($number / 100000)) .
            ' Lakh' . ($number % 100000 > 0 ? ' ' . numToWordsRec($number % 100000) : '');
    }

    return numToWordsRec(floor($number / 10000000)) .
        ' Crore' . ($number % 10000000 > 0 ? ' ' . numToWordsRec($number % 10000000) : '');
}

function amountInWordsINR($amount)
{
    $amount_parts = explode('.', number_format($amount, 2, '.', ''));
    $rupees = (int)$amount_parts[0];
    $paisa = (int)$amount_parts[1];

    $rupees_part = numToWordsRec($rupees) . ' Rupees';
    $paisa_part = '';

    if ($paisa > 0) {
        $paisa_part = ' and ' . numToWordsRec($paisa) . ' Paisa';
    }

    return $rupees_part . $paisa_part;
}

?>