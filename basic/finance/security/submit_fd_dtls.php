<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Calcutta");
include_once('sbmt_fd_dtls.php');
// used for all activity report Santosh
include_once("../../erp_reports/all_activity/function.php");
$module          = "Finance";
$sub_module      = "All Security Type";
$sub_sub_module  = "FD";
$sub_sub_module2 = "FD Details";
// End
?>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}
$appr_code = "";
if ($apval_status == 1) {
    $appr_code = "post";
} else {
    $appr_code = "during";
}

$qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name limit 1");

$fetch1 = mysqli_fetch_array($qry2);

if ($action == 'Approve') {

    $msg = $_POST[$fetch1['name']];
    $menuid = $_POST['menu_id'];
    $apval_status = $_POST['apval_status'];
    $created_by = $_POST['created_by'];
    $parent_id = $_POST['parent_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_POST['stage_no'];
    $created_at = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = getUserIpAddr();

    $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id` ='" . $parent_id . "'");
    $rqt_red = mysqli_fetch_object($rqt_dtls);
    $amount = $rqt_red->fd_amt;
    $fd_no = $rqt_red->fd_no;
    $orgn_id = $rqt_red->orgnist;

    $main_table = "fin_fddtls";
    $details_table = "fin_fd_enquiry_msgs";
    $refidcol = "fd_id";
    $approvercol = "created_by";
    $statuscol = "check_status";
    $stageNoCol = "stage_no";
    $approve = "status";

    $resultdatas = getapprovaldetails($con, $menuid, $stage_no, $amount, $parent_id, $apval_status, $details_table, $refidcol, $approvercol, $statuscol, '', '', $dept_id, $created_by, $orgn_id, $stageNoCol);

    if (is_array($resultdatas)) {
        $status = $resultdatas[0]; // main status
        $updatestage_no = $resultdatas[1]; // main stage
        $apstatus = $resultdatas[2]; // history check_status
        $remark = $resultdatas[3]; // history remark
        $apprvstageno = $resultdatas[4]; // history stage_no
    } else {
        $status = 1;
        $updatestage_no = 11;
        $apstatus = 1;
        $remark = "Approved";
        $apprvstageno = 11;
    }

    if ($status == 1) {
        $sts_dtls = "Final Approval";
        // Ensure remaining fd amount matches full amount upon final approval
        mysqli_query($con, "UPDATE `fin_fddtls` SET `remaingfd_amt` = `fd_amt` WHERE `id` = '$parent_id' AND (`remaingfd_amt` IS NULL OR `remaingfd_amt` = 0)");
    } else {
        $sts_dtls = "Approved";
    }

    // All Activity Details
    $module_dtls = "finance/security/viewfd.php?id=" . $parent_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

    $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);

    if ($sql) {
        $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $last_id = $parent_id;
        $project_id = '';
        $subproj_id = '';
        $emp_id_dtls = getapprover($con, $menuid, $updatestage_no, $status, $project_id, $subproj_id, $dept_id, $amount, $created_by, $details_table, $refidcol, $parent_id, $statuscol, $stageNoCol, $approvercol, $orgn_id);
        $notificationmsg = "FD No: " . $fd_no . " approved by approver: " . $created_nm . " Now Waiting For Approval";
        sendWfnotification($con, $notificationmsg, $last_id, "FD", '0', $amount, $emp_id_dtls, "finance/security/allfd.php", $sessionid);
        echo 1;
    } else {
        echo 2;
    }
}

$qry3 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name LIMIT 10 OFFSET 1");
$i = 1;

while ($fetch = mysqli_fetch_array($qry3)) {
    $actionValue = $fetch['name'];

    if ($action == $actionValue) {

        $msg = $_POST[$actionValue];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;
        $remark = $actionValue;
        $hold_days = $_POST['hold_days'];
        $ip_address = getUserIpAddr();
        $status = getStatusForActionValue($con, $actionValue);
        $main_table = "fin_fddtls";
        $details_table = "fin_fd_enquiry_msgs";
        $approve = "status";

        if ($status == 6) { // Reject
            $updatestage_no = $stage_no;
            $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);
            // All Activity Details Santosh
            $sts_dtls = "Rejected";
            // End
        } elseif ($status == 2) { // Release
            $updatestage_no = $stage_no;
            $sql = release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);
            // All Activity Details Santosh
            $sts_dtls = "Released";
            // End
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;
            $sql = recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);
            // All Activity Details Santosh
            $sts_dtls = "Rechecked";
            // End
        } elseif ($status == 4) { // Hold
            $updatestage_no = 0;
            $sql = hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address);
            // All Activity Details Santosh
            $sts_dtls = "Hold";
            // End
        }
        // All Activity Details Santosh
        $module_dtls = "finance/security/viewfd.php?id=" . $parent_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        // End

        if ($sql == 1) {
            $url = "finance/security/allfd.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con, "SELECT `status`,`created_by`,`fd_amt`,`fd_no` FROM `fin_fddtls` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            $amount = $rqt_red->fd_amt;
            $created_by = $rqt_red->created_by;
            $fd_no = $rqt_red->fd_no;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $project_id = '';
            $subproj_id = '';
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $amount, $created_by);
            $notificationmsg = "FD No: " . $fd_no . " " . $actionValue . " by approver: " . $created_nm . ""; //notification msg
            sendWfnotification($con, $notificationmsg, $parent_id, "FD", '0', $amount, $emp_id_dtls, "finance/security/allfd.php", $sessionid);
            echo 1;
        } else {
            echo 2;
        }
    }
}
?>
