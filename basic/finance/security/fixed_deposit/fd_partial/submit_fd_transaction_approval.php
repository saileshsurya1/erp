<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');
include_once('../../../../workflownotif.php');
// error_reporting(E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR | E_PARSE);

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
include_once('../../../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Calcutta");
include_once("../../../../erp_reports/all_activity/function.php");

$module          = "Finance";
$sub_module      = "All Security Type";
$sub_sub_module  = "FD";
$sub_sub_module2 = "FD Partial Transaction";

$sessionid = $_SESSION['ERP_SESS_ID'];
$action = $_POST['action'] ?? '';
$trx_id = intval($_POST['parent_id'] ?? 0);
$menuid = intval($_POST['menu_id'] ?? 0);
$stage_no = intval($_POST['stage_no'] ?? 1);
$apval_status = intval($_POST['apval_status'] ?? 0);
$created_by = intval($_POST['created_by'] ?? 0);
$rate = floatval($_POST['req_amntt'] ?? 0);
$group_id = floatval($_POST['group_id'] ?? 1);
$created_at = date('Y-m-d H:i:s');
$sessionid = $_SESSION['ERP_SESS_ID'];
$ip_address = getUserIpAddr();

if ($trx_id <= 0) {
    echo 2;
    exit;
}

$trx_query = mysqli_query($con, "SELECT t.*, f.fd_amt, f.remaingfd_amt, f.orgnist, f.created_by as fd_created_by, f.fd_no as parent_fd_no FROM fin_fd_transactions t INNER JOIN fin_fddtls f ON f.id = t.parent_fd_id WHERE t.id = '$trx_id'");
$trx = mysqli_fetch_object($trx_query);
if (!$trx) {
    echo 2;
    exit;
}

$parent_fd_id = $trx->parent_fd_id;
$dept_id = getdeptid($con, $trx->created_by);
$amount = floatval($trx->requested_principal);
$orgn_id = $trx->orgnist;
$project_id = $trx->pr_id;
$subproj_id = $trx->spr_id;

$main_table = "fin_fd_transactions";
$details_table = "fin_fd_trans_enquiry_msgs";
$refidcol = "trans_id";
$approvercol = "created_by";
$statuscol = "check_status";
$stageNoCol = "stage_no";

$group_id_nm = 'group_id';
$where = "$refidcol = '$trx_id' ORDER BY `id` DESC LIMIT 1";
$group_id = getDbResult($con, $group_id_nm, $details_table, $where);

if ($action == 'Approve') {
    $msg = mysqli_real_escape_string($con, $_POST['Approve'] ?? 'Approved');

    $resultdatas = getapprovaldetails($con, $menuid, $stage_no, $amount, $trx_id, $apval_status, $details_table, $refidcol, $approvercol, $statuscol,$project_id, $subproj_id, $dept_id, $trx->created_by, $orgn_id, $stageNoCol,$group_id_nm,$group_id);

    if (is_array($resultdatas)) {
        $status = $resultdatas[0]; // main status (1=final approved, 0=in progress)
        $updatestage_no = $resultdatas[1]; // stage no for main table 
        $apstatus = $resultdatas[2]; //status for history table
        $remark = $resultdatas[3]; //remark for history table
        $apprvstageno = $resultdatas[4]; //stage no for history table
        $apprvgroupid = $resultdatas[5];//group id for history table
    }

    if ($status == 1) {
        $sts_dtls = "Final Approval";

        // Deduct from parent FD available principal upon FINAL approval
        $prev_avail = (isset($trx->remaingfd_amt) && $trx->remaingfd_amt !== null) ? floatval($trx->remaingfd_amt) : floatval($trx->fd_amt);
        if ($trx->interest_adjustment === 'balance_amount') {
            $new_avail = max(0, ($prev_avail - $amount) + floatval($trx->interest_received));
        } else {
            $new_avail = max(0, $prev_avail - $amount);
        }
        $new_avail_sql = number_format($new_avail, 2, '.', '');

        mysqli_query($con, "UPDATE `fin_fddtls` SET `remaingfd_amt` = '$new_avail_sql' WHERE `id` = '$parent_fd_id'");

        // If fully exhausted, update parent status to Cancelled (9) or Encashed (5)
        if ($new_avail <= 0) {
            $final_status = ($trx->trans_type == 'Cancellation') ? 9 : 5;
            mysqli_query($con, "UPDATE `fin_fddtls` SET `status` = '$final_status' WHERE `id` = '$parent_fd_id'");
        }

        // Update child transaction to Approved (1)
        mysqli_query($con, "UPDATE `fin_fd_transactions` SET `status` = '1', `stage_no` = '$updatestage_no', `balance_after_approval` = '$new_avail_sql', `approved_by` = '$sessionid', `approved_on` = '$created_at' WHERE `id` = '$trx_id'");
    } else {
        $sts_dtls = "Approved";
        mysqli_query($con, "UPDATE `fin_fd_transactions` SET `status` = '$status', `stage_no` = '$updatestage_no' WHERE `id` = '$trx_id'");
    }

    // Insert history message
    mysqli_query($con, "INSERT INTO `fin_fd_trans_enquiry_msgs` (`trans_id`, `parent_fd_id`, `message`, `remark`, `hold_days`, `hold_end_date`, `stage_no`, `check_status`, `created_by`, `created_on`, `ip_address`, `group_id`) 
        VALUES ('$trx_id', '$parent_fd_id', '$msg', '$remark', 0, NULL, '$updatestage_no', '$apstatus', '$sessionid', '$created_at', '$ip_address','$apprvgroupid')");

    // Activity logging
    $module_dtls = "finance/security/view_fd_transaction.php?id=" . $trx_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

    // Send notifications
    $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
    $emp_created = mysqli_fetch_object($emp_dtls);
    $approver_name = $emp_created ? $emp_created->fullname : 'Approver';

    if ($status == 1) {
        $notif_msg = "FD " . $trx->parent_fd_no . " child " . $trx->trans_type . " (" . $trx->trans_code . ") of ₹" . number_format($amount, 2) . " has received Final Approval by " . $approver_name . ".";
        sendWfnotification($con, $notif_msg, $trx_id, "FD", '1', $amount, $trx->created_by, "finance/security/view_fd_transaction.php?id=" . $trx_id, $sessionid);
    } else {
        $next_approvers = getapprover($con, $menuid, $updatestage_no, $status, $project_id, $subproj_id, $dept_id, $amount, $trx->created_by, $details_table, $refidcol, $trx_id, $statuscol, $stageNoCol, $approvercol, $orgn_id,$group_id_nm, $group_id);
        
        $notif_msg = "FD " . $trx->parent_fd_no . " child " . $trx->trans_type . " (" . $trx->trans_code . ") approved by " . $approver_name . ", waiting for next stage approval.";
        sendWfnotification($con, $notif_msg, $trx_id, "FD", '0', $amount, $next_approvers, "finance/security/view_fd_transaction.php?id=" . $trx_id, $sessionid);
    }

    echo 1;
    exit;
}

if ($action == 'Reject') {
    $msg = mysqli_real_escape_string($con, $_POST['Reject'] ?? 'Rejected');
    
    // Set status to 6 (Rejected) - parent FD balance remains unchanged!
    mysqli_query($con, "UPDATE `fin_fd_transactions` SET `status` = '6', `stage_no` = '$stage_no' WHERE `id` = '$trx_id'");

    mysqli_query($con, "INSERT INTO `fin_fd_trans_enquiry_msgs` (`trans_id`, `parent_fd_id`, `message`, `remark`, `hold_days`, `hold_end_date`, `stage_no`, `check_status`, `created_by`, `created_on`, `ip_address`, `group_id`) 
        VALUES ('$trx_id', '$parent_fd_id', '$msg', 'Rejected', 0, NULL, '$stage_no', 6, '$sessionid', '$created_at', '$ip_address', '$group_id')");

    $module_dtls = "finance/security/view_fd_transaction.php?id=" . $trx_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, "Rejected", $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

    $notif_msg = "FD " . $trx->parent_fd_no . " child " . $trx->trans_type . " (" . $trx->trans_code . ") has been REJECTED. Principal balance remains unchanged.";
    sendWfnotification($con, $notif_msg, $trx_id, "FD", '6', $amount, $trx->created_by, "finance/security/view_fd_transaction.php?id=" . $trx_id, $sessionid);

    echo 1;
    exit;
}

if ($action == 'Hold') {
    $msg = mysqli_real_escape_string($con, $_POST['Hold'] ?? 'On Hold');
    $hold_days = intval($_POST['hold_days'] ?? 0);
    $hold_end_date = ($hold_days > 0) ? date('Y-m-d', strtotime("+$hold_days days")) : null;
    $hold_end_sql = $hold_end_date ? "'$hold_end_date'" : "NULL";

    mysqli_query($con, "UPDATE `fin_fd_transactions` SET `status` = '4', `stage_no` = '$stage_no' WHERE `id` = '$trx_id'");

    mysqli_query($con, "INSERT INTO `fin_fd_trans_enquiry_msgs` (`trans_id`, `parent_fd_id`, `message`, `remark`, `hold_days`, `hold_end_date`, `stage_no`, `check_status`, `created_by`, `created_on`, `ip_address`, `group_id`) 
        VALUES ('$trx_id', '$parent_fd_id', '$msg', 'Hold', '$hold_days', $hold_end_sql, '$stage_no', 4, '$sessionid', '$created_at', '$ip_address','$group_id')");

    $module_dtls = "finance/security/view_fd_transaction.php?id=" . $trx_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, "Hold", $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

    echo 1;
    exit;
}

if ($action == 'Recheck') {
    $msg = mysqli_real_escape_string($con, $_POST['Recheck'] ?? 'Recheck Requested');

    mysqli_query($con, "UPDATE `fin_fd_transactions` SET `status` = '3', `stage_no` = 0 WHERE `id` = '$trx_id'");

    mysqli_query($con, "INSERT INTO `fin_fd_trans_enquiry_msgs` (`trans_id`, `parent_fd_id`, `message`, `remark`, `hold_days`, `hold_end_date`, `stage_no`, `check_status`, `created_by`, `created_on`, `ip_address`, `group_id`) 
        VALUES ('$trx_id', '$parent_fd_id', '$msg', 'Recheck', 0, NULL, 0, 3, '$sessionid', '$created_at', '$ip_address', '$group_id')");

    $module_dtls = "finance/security/view_fd_transaction.php?id=" . $trx_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, "Recheck", $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

    echo 1;
    exit;
}

if($action == 'Release'){
    $msg = mysqli_real_escape_string($con, $_POST['Release'] ?? 'Release Requested');

        if($stage_no ==0){
            $result = "UPDATE `fin_fd_transactions` SET `status`='0', stage_no='$stage_no' WHERE id = " . $trx_id . "";
        }else{
            $result = "UPDATE `fin_fd_transactions` SET `status`='2' WHERE id = " . $trx_id . "";	
        }
        $sqldt = mysqli_query($con, $result);
        if($sqldt){
            if($stage_no ==0){

                $sql="INSERT INTO `fin_fd_trans_enquiry_msgs`( `trans_id`, `parent_fd_id`, `message`,`hold_days`, `created_on`, `created_by`, `remark`, `stage_no`,`hold_end_date`, `check_status`,`group_id`,`ip_address`) VALUES('$trx_id','$parent_fd_id','$msg','0','$created_at','$sessionid','$remark','$stage_no','0000-00-00','95','$group_id','$ip_address')";

            }else{
                $sql="INSERT INTO `fin_fd_trans_enquiry_msgs`( `trans_id`, `parent_fd_id`, `message`,`hold_days`, `created_on`, `created_by`, `remark`, `stage_no`,`hold_end_date`, `check_status`,`group_id`,`ip_address`) VALUES('$trx_id','$parent_fd_id','$msg','0','$created_at','$sessionid','$remark','$stage_no','0000-00-00','95','$group_id','$ip_address')";

            }
            $sql_query = mysqli_query($con, $sql);
            if($sql_query){
                $expnmsg_sql=  "UPDATE fin_fd_trans_enquiry_msgs SET check_status ='96'  WHERE trans_id = '".$trx_id."' AND check_status= 4";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);
                if($sql_query5){
                    $module_dtls = "finance/security/view_fd_transaction.php?id=" . $trx_id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, "Recheck", $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
                    echo 1;
                    exit;
                }
            }
        }
}

echo 2;


function getUserIpAddr(){
    if(!empty($_SERVER['HTTP_CLIENT_IP'])){
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }else{
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}