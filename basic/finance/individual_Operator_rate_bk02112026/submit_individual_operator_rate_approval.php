<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
date_default_timezone_set('Asia/Calcutta');
include_once("../../erp_reports/all_activity/function.php");

$sessionid = $_SESSION['ERP_SESS_ID'] ?? 0;
$action = $_POST['action'] ?? '';
$rate_id = intval($_POST['parent_id'] ?? 0);

if ($rate_id <= 0 || $sessionid <= 0) {
    echo 2;
    exit;
}

$req_sql = mysqli_query($con, "SELECT * FROM fin_individual_operator_rate WHERE id = '$rate_id' LIMIT 1");
$req = mysqli_fetch_object($req_sql);
if (!$req) {
    echo 2;
    exit;
}

$menuid = getMenuById($con, 'finance/individual_Operator_rate/Pending_individual_Operator_rate.php');
$created_by = $req->created_by;
$dept_id = getdeptid($con, $created_by);
$amount = $req->optrrate;
$project_id = $req->projectid;
$subproj_id = $req->subprojectid;
$orgn_id = $req->organisation_id;
$stage_no = $req->aprvl_stage_no;
$apval_status = $req->aprvstatus;
$details_table = 'fin_individual_operator_rate_approval_details';
$main_table = 'fin_individual_operator_rate';
$refidcol = 'rate_req_id';
$approvercol = 'approvedby';
$statuscol = 'approvalstatus';
$stageNoCol = 'stage_no';
$group_id_nm = 'group_id';
$where = "$refidcol = '$rate_id' ORDER BY `id` DESC LIMIT 1";
$group_id = getDbResult($con, $group_id_nm, $details_table, $where);
$ip_address = getUserIpAddr();
$module_dtls = "finance/individual_Operator_rate/view_individual_operator_rate.php?id=" . $rate_id;

if ($action == 'Approve') {
    $msg = mysqli_real_escape_string($con, $_POST['Approve'] ?? 'Approved');
    $resultdatas = getapprovaldetails(
        $con,
        $menuid,
        $stage_no,
        $amount,
        $rate_id,
        $apval_status,
        $details_table,
        $refidcol,
        $approvercol,
        $statuscol,
        $project_id,
        $subproj_id,
        $dept_id,
        $created_by,
        $orgn_id,
        $stageNoCol,
        $group_id_nm,
        $group_id
    );

    if (!is_array($resultdatas)) {
        echo 2;
        exit;
    }

    $status = $resultdatas[0]; // main status (1=final approved, 0=in progress)
    $updatestage_no = $resultdatas[1]; // stage no for main table
    $apstatus = $resultdatas[2]; //status for history table
    $remark = $resultdatas[3]; //remark for history table
    $apprvstageno = $resultdatas[4]; //stage no for history table
    $apprvgroupid = $resultdatas[5]; //group id for history table

    $sts_dtls = ($status == 1) ? "Final Approval" : "Approved";

    $update_sql = mysqli_query($con, "UPDATE `$main_table` SET `aprvstatus` = '$status', `aprvl_stage_no` = '$updatestage_no' WHERE `id` = '$rate_id'");
    if (!$update_sql) {
        echo 2;
        exit;
    }

    $insert_sql = mysqli_query($con, "INSERT INTO `$details_table` (`rate_req_id`, `hold_days`, `hold_end_date`, `approvalstatus`, `stage_no`, `group_id`, `approvedby`, `remark`, `aprvl_msg`, `created_on`, `ip_address`) VALUES ('$rate_id', '0', '0000-00-00 00:00:00', '$apstatus', '$apprvstageno', '$apprvgroupid', '$sessionid', '$remark', '$msg', NOW(), '$ip_address')");
    if (!$insert_sql) {
        echo 2;
        exit;
    }

    // Activity logging
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

    // Send notifications
    $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
    $emp_created = mysqli_fetch_object($emp_dtls);
    $approver_name = $emp_created ? $emp_created->fullname : 'Approver';

    if ($status == 1) {
        $update_sql = mysqli_query($con, "UPDATE `$main_table` SET `status` = '1' WHERE `id` = '$rate_id'");
        $notif_msg = "Individual Operator Rate request #" . $rate_id . " of ₹" . number_format($amount, 2) . " has received Final Approval by " . $approver_name . ".";
        sendWfnotification($con, $notif_msg, $rate_id, "Individual Operator Rate", '1', $amount, $created_by, $module_dtls, $sessionid);
    } else {
        $next_approvers = getapprover($con, $menuid, $updatestage_no, $status, $project_id, $subproj_id, $dept_id, $amount, $created_by, $details_table, $refidcol, $rate_id, $statuscol, $stageNoCol, $approvercol, $orgn_id, $group_id_nm, $group_id);

        $notif_msg = "Individual Operator Rate request #" . $rate_id . " approved by " . $approver_name . ", waiting for next stage approval.";
        sendWfnotification($con, $notif_msg, $rate_id, "Individual Operator Rate", '0', $amount, $next_approvers, $module_dtls, $sessionid);
    }

    echo 1;
    exit;
}

if ($action == 'Reject') {
    $msg = mysqli_real_escape_string($con, $_POST['Reject'] ?? 'Rejected');
    $update_sql = mysqli_query($con, "UPDATE `$main_table` SET `aprvstatus` = '6', `aprvl_stage_no` = '$stage_no' WHERE `id` = '$rate_id'");
    if (!$update_sql) {
        echo 2;
        exit;
    }

    $insert_sql = mysqli_query($con, "INSERT INTO `$details_table` (`rate_req_id`, `hold_days`, `hold_end_date`, `approvalstatus`, `stage_no`, `group_id`, `approvedby`, `remark`, `aprvl_msg`, `created_on`, `ip_address`) VALUES ('$rate_id', '0', '0000-00-00 00:00:00', '6', '$stage_no', '$group_id', '$sessionid', 'Reject', '$msg', NOW(), '$ip_address')");
    if (!$insert_sql) {
        echo 2;
        exit;
    }

    storeAllActivity($con, $module, $sub_module, $module_dtls, "Rejected", $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

    $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
    $emp_created = mysqli_fetch_object($emp_dtls);
    $approver_name = $emp_created ? $emp_created->fullname : 'Approver';
    $notif_msg = "Individual Operator Rate request #" . $rate_id . " has been Rejected by " . $approver_name . ".";
    sendWfnotification($con, $notif_msg, $rate_id, "Individual Operator Rate", '6', $amount, $created_by, $module_dtls, $sessionid);

    echo 1;
    exit;
}

if ($action == 'Hold') {
    $msg = mysqli_real_escape_string($con, $_POST['Hold'] ?? 'On Hold');
    $hold_days = max(0, intval($_POST['hold_days'] ?? 0));
    $hold_end_date = $hold_days > 0 ? date('Y-m-d', strtotime("+$hold_days days")) : '0000-00-00';

    $update_sql = mysqli_query($con, "UPDATE `$main_table` SET `aprvstatus` = '4', `aprvl_stage_no` = '$stage_no' WHERE `id` = '$rate_id'");
    if (!$update_sql) {
        echo 2;
        exit;
    }

    $insert_sql = mysqli_query($con, "INSERT INTO `$details_table` (`rate_req_id`, `hold_days`, `hold_end_date`, `approvalstatus`, `stage_no`, `group_id`, `approvedby`, `remark`, `aprvl_msg`, `created_on`, `ip_address`) VALUES ('$rate_id', '$hold_days', '$hold_end_date', '4', '$stage_no', '$group_id', '$sessionid', 'Hold', '$msg', NOW(), '$ip_address')");
    if (!$insert_sql) {
        echo 2;
        exit;
    }

    storeAllActivity($con, $module, $sub_module, $module_dtls, "On Hold", $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

    $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
    $emp_created = mysqli_fetch_object($emp_dtls);
    $approver_name = $emp_created ? $emp_created->fullname : 'Approver';
    $notif_msg = "Individual Operator Rate request #" . $rate_id . " has been Hold by " . $approver_name . ".";
    sendWfnotification($con, $notif_msg, $rate_id, "Individual Operator Rate", '6', $amount, $created_by, $module_dtls, $sessionid);

    echo 1;
    exit;
}

if ($action == 'Recheck') {
    $msg = mysqli_real_escape_string($con, $_POST['Recheck'] ?? 'Recheck Requested');
    $update_sql = mysqli_query($con, "UPDATE `$main_table` SET `aprvstatus` = '3', `aprvl_stage_no` = '0' WHERE `id` = '$rate_id'");
    if (!$update_sql) {
        echo 2;
        exit;
    }

    $insert_sql = mysqli_query($con, "INSERT INTO `$details_table` (`rate_req_id`, `hold_days`, `hold_end_date`, `approvalstatus`, `stage_no`, `group_id`, `approvedby`, `remark`, `aprvl_msg`, `created_on`, `ip_address`) VALUES ('$rate_id', '0', '0000-00-00 00:00:00', '3', '0', '$group_id', '$sessionid', 'Recheck', '$msg', NOW(), '$ip_address')");
    if (!$insert_sql) {
        echo 2;
        exit;
    }

    storeAllActivity($con, $module, $sub_module, $module_dtls, "Recheck Requested", $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

    $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
    $emp_created = mysqli_fetch_object($emp_dtls);
    $approver_name = $emp_created ? $emp_created->fullname : 'Approver';
    $notif_msg = "Individual Operator Rate request #" . $rate_id . " has been Recheck by " . $approver_name . ".";
    sendWfnotification($con, $notif_msg, $rate_id, "Individual Operator Rate", '6', $amount, $created_by, $module_dtls, $sessionid);

    echo 1;
    exit;
}

if ($action == 'Release') {
    $msg = mysqli_real_escape_string($con, $_POST['Release'] ?? 'Release Requested');
    $release_status = ($stage_no == 0) ? '0' : '2';

    $update_sql = mysqli_query($con, "UPDATE `$main_table` SET `aprvstatus` = '$release_status', `aprvl_stage_no` = '$stage_no' WHERE `id` = '$rate_id'");
    if (!$update_sql) {
        echo 2;
        exit;
    }

    $insert_sql = mysqli_query($con, "INSERT INTO `$details_table` (`rate_req_id`, `hold_days`, `hold_end_date`, `approvalstatus`, `stage_no`, `group_id`, `approvedby`, `remark`, `aprvl_msg`, `created_on`, `ip_address`) VALUES ('$rate_id', '0', '0000-00-00 00:00:00', '95', '$stage_no', '$group_id', '$sessionid', 'Release', '$msg', NOW(), '$ip_address')");
    if (!$insert_sql) {
        echo 2;
        exit;
    }

    mysqli_query($con, "UPDATE `$details_table` SET `approvalstatus` = '96' WHERE `rate_req_id` = '$rate_id' AND `approvalstatus` = '4'");

    storeAllActivity($con, $module, $sub_module, $module_dtls, "Released", $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

    $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
    $emp_created = mysqli_fetch_object($emp_dtls);
    $approver_name = $emp_created ? $emp_created->fullname : 'Approver';
    $notif_msg = "Individual Operator Rate request #" . $rate_id . " has been Release by " . $approver_name . ".";
    sendWfnotification($con, $notif_msg, $rate_id, "Individual Operator Rate", '6', $amount, $created_by, $module_dtls, $sessionid);

    echo 1;
    exit;
}

echo 2;

function getUserIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    return $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
}
