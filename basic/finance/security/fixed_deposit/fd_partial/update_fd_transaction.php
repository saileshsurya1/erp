<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');
include_once('../../../../approvalmatrixfunction.php');
include_once('../../../../workflownotif.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: fd_transactions_register.php');
    exit;
}

$trx_id = intval($_POST['id'] ?? 0);
$sessionid = intval($_SESSION['ERP_SESS_ID']);
$session_name = $_SESSION['ERP_SESS_FULLNAME'] ?? 'User';
$created_at = date('Y-m-d H:i:s');
$trx_query = mysqli_query($con, "SELECT t.*, f.fd_no AS parent_fd_no, f.orgnist FROM fin_fd_transactions t INNER JOIN fin_fddtls f ON f.id = t.parent_fd_id WHERE t.id = '$trx_id' AND t.created_by = '$sessionid' AND t.status IN ('0', '3')");
$trx = $trx_query ? mysqli_fetch_object($trx_query) : null;
if (!$trx) {
    die('Transaction not found or it is no longer editable.');
}

$requested_principal = round((float) ($_POST['requested_principal'] ?? 0), 2);
$interest_received = round((float) ($_POST['interest_received'] ?? 0), 2);
$interest_adjustment = in_array($_POST['interest_adjustment'] ?? '', ['balance_amount', 'cancellation_amount']) ? $_POST['interest_adjustment'] : '';
$payment_reference = mysqli_real_escape_string($con, trim($_POST['payment_reference'] ?? ''));
$reason = trim($_POST['reason'] ?? '');
$available_principal = (float) $trx->available_principal;

$pr_id = intval($_POST['pr_id'] ?? $trx->pr_id);
$spr_id = intval($_POST['spr_id'] ?? $trx->spr_id);

// sailesh start 25-09-2026
$other_charges = intval($_POST['other_charges'] ?? 0);
if ($other_charges <= 0) {
    die('Please select Other Charges.');
}
// 25-09-2026 end

if ($requested_principal <= 0 || $requested_principal > $available_principal || $interest_received < 0 || empty($interest_adjustment) || $reason === '') {
    die('Invalid transaction values. Please check the principal, interest, adjustment method, and reason.');
}

$reason_sql = mysqli_real_escape_string($con, $reason);

if ($interest_adjustment === 'balance_amount') {
    // Interest is credited/adjusted against the remaining balance amount
    $total_settlement = $requested_principal;
    $balance_after = ($available_principal - $requested_principal) + $interest_received;
} else {
    // cancellation_amount: Interest is paid along with cancellation / encashment
    $total_settlement = $requested_principal + $interest_received;
    $balance_after = $available_principal - $requested_principal;
}

$is_partial = $requested_principal < $available_principal ? 1 : 0;
$ip_address = mysqli_real_escape_string($con, $_SERVER['REMOTE_ADDR'] ?? '');

$newFileName = $trx->attachment;
if (!empty($_FILES['attachment']['name'])) {
    $ext = pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION);
    $newFileName = uniqid('img_') . '.' . $ext;
    move_uploaded_file(
        $_FILES['attachment']['tmp_name'],
        '../../../uploads/' . $newFileName
    );
}
$newFileName_sql = mysqli_real_escape_string($con, $newFileName);

mysqli_begin_transaction($con);
// sailesh start 25-09-2026
$update = mysqli_query($con, "UPDATE fin_fd_transactions SET 
    pr_id = '$pr_id', 
    spr_id = '$spr_id', 
    requested_principal = '$requested_principal', 
    other_charges_id = '$other_charges', 
    interest_received = '$interest_received', 
    interest_adjustment = '$interest_adjustment', 
    total_settlement_amt = '$total_settlement', 
    balance_after_approval = '$balance_after', 
    is_partial = '$is_partial', 
    payment_reference = '$payment_reference', 
    reason = '$reason_sql', 
    attachment = '$newFileName_sql',
    status = '0', 
    stage_no = '0', 
    approved_by = NULL, 
    approved_on = NULL 
    WHERE id = '$trx_id' AND created_by = '$sessionid' AND status IN ('0', '3')");
// 25-09-2026 end
    $expnmsg_sql=  "UPDATE fin_fd_trans_enquiry_msgs SET check_status ='94'  WHERE trans_id = '".$trx_id."'";
    $sql_query5 = mysqli_query($con, $expnmsg_sql);
$history = mysqli_query($con, "INSERT INTO fin_fd_trans_enquiry_msgs 
    (trans_id, parent_fd_id, message, remark, hold_days, hold_end_date, stage_no, check_status, created_by, created_on, ip_address, group_id) 
    VALUES ('$trx_id', '{$trx->parent_fd_id}', '$reason_sql', 'Transaction Request Updated', 0, NULL, 0, 0, '$sessionid', '$created_at', '$ip_address', '1')");

if ($update && $history) {
    mysqli_commit($con);

    // Trigger workflow notification
    $menuurl = 'finance/security/allfd.php';
    $menuid = getMenuById($con, $menuurl);
    $approver_emp = getapprover($con, $menuid, 1, 0, '', '', getdeptid($con, $sessionid), $requested_principal, $sessionid, 'fin_fd_trans_enquiry_msgs', 'trans_id', $trx_id, 'check_status', 'stage_no', 'created_by', $trx->orgnist);
    $notif_target = !empty($approver_emp) ? $approver_emp : $sessionid;
    $notificationmsg = "FD " . $trx->parent_fd_no . " " . $trx->trans_type . " Request (" . $trx->trans_code . ") updated to ₹" . number_format($requested_principal, 2) . " by " . $session_name . " waiting for approval.";
    sendWfnotification($con, $notificationmsg, $trx_id, "FD", '0', $requested_principal, $notif_target, "finance/security/fixed_deposit/fd_partial/view_fd_transaction.php?id=" . $trx_id, $sessionid);

    header('Location: view_fd_transaction.php?id=' . $trx_id . '&msg=' . urlencode('Transaction updated successfully and submitted for approval.'));
    exit;
} else {
    mysqli_rollback($con);
    die('Unable to update transaction: ' . mysqli_error($con));
}
