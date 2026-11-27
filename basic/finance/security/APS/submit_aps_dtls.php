<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
require('../../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Calcutta");
require('sbmt_aps_func.php');
// used for all activity report Santosh
include_once("../../../erp_reports/all_activity/function.php");
$module          = "Finance";
$sub_module      = "All Security Type";
$sub_sub_module  = "APS";
$sub_sub_module2 = "APS Details";
$ip_address      = $_SERVER['REMOTE_ADDR'];
$sessionid       = $_SESSION['ERP_SESS_ID'];
// End
$sessionid = $_SESSION['ERP_SESS_ID'];
date_default_timezone_set('Asia/Kolkata');
$datetime = date('Y-m-d H:i:s');
if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}
//$apval_status = isset($apval_status) ? $apval_status : 0;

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
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $ip_address = getUserIpAddr();
    $approveparent_id = $getrecid->id;
    $aps_id = $_POST['id'];

    if ($cashstatus == '0') {
        $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $approve_stage_no = $getstage_details->stage_no;
        $remark = getdynamicRemarks($con, $approveparent_id, $approve_stage_no);
    }
    if ($approve_stage_no == 0) {
        $status = 1;
        $updatestage_no = 11;
        // All Activity Details Santosh
        $sts_dtls    = "Final Approval";
        // End
    } else {
        $status = 2;
        $updatestage_no = $approve_stage_no;
        // All Activity Details Santosh
        $sts_dtls    = "Approved";
        // End
    }
    // All Activity Details Santosh
    $module_dtls = "finance/security/APS/viewaps.php?id=" . $parent_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
    // End

    $main_table = "fin_apsdtls";
    $details_table = "fin_aps_enquiry_msgs";
    $approve = "status";
    $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);


    if ($sql) {

        $menuurl = "finance/security/APS/allaps.php";
        $menuid = getMenuById($con, $menuurl);
        $rqt_dtls = mysqli_query($con, "SELECT `id`,`status`,`created_by`,`aps_amnt` FROM `fin_apsdtls` WHERE `id` ='" . $parent_id . "'");
        $rqt_red = mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->status;
        $created_by = $rqt_red->created_by;
        $amount = $rqt_red->aps_amnt;
        $aps_no = "aps" . $rqt_red->id;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $last_id = $parent_id;
        $project_id = '';
        $subproj_id = '';
        $emp_id_dtls = getapprover($con, $menuid, $updatestage_no, $status, $project_id, $subproj_id, $deptid, $amount, $created_by);
        $req_no = '';

        //$notificationmsg = "APS No: ". $aps_no ."  approved by approver :  " . $created_nm . "Now Waiting For Your Approval"; //notification msg
        //sendWfnotification($con, $notificationmsg, $last_id, "FD", '0', $amount, $emp_id_dtls, "finance/security/allfd.php", $sessionid);
        //   saveNotice($con, $last_id, "APS", '0', $menuurl, $amount, $notificationmsg, $emp_id_dtls, $_SESSION['ERP_SESS_ID'], $datetime);
        //   echo 1; 



        $notificationmsg = "APS Number : APS_" . $aps_id . " of Amount RS " . $amount . " is approved by approver :  " . $created_nm . " and is pending for approval in your side"; //notification msg

        saveNotice($con, $aps_id, "APS", $req_no, $menuurl, $amount, $notificationmsg, $emp_id_dtls, $sessionid, $approval_date);
        if ($status == 2) {
            saveNotice($con, $aps_id, "APS", $req_no, $menuurl, $amount, $notificationmsg, $emp_id_dtls, $sessionid, $created_at);
        } else {
            $notificationmsg = "APS Number : APS_" . $aps_id . "of Amount RS" . $amount . " is approved by approver :  " . $created_nm . ""; //notification msg
            saveNotice($con, $aps_id, "EMD", $req_no, $menuurl, $amount, $notificationmsg, $created_by, $sessionid, $created_at);
        }
        echo 1;
    } else if ($sql == '2') {
        echo 2;
    }
}

$qry3 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name LIMIT 10 OFFSET 1");
$i = 1;
while ($fetch = mysqli_fetch_array($qry3)) {
    $actionValue = $fetch['name'];

    if ($action == $actionValue) {

        $msg = $_POST[$actionValue];

        $menuurl = "finance/security/APS/allaps.php";

        $menuid = $_POST['menu_id'];
        $rqt_dtls = mysqli_query($con, "SELECT `id`,`status`,`created_by`,`aps_amnt` FROM `fin_apsdtls` WHERE `id` ='" . $parent_id . "'");
        $rqt_red = mysqli_fetch_object($rqt_dtls);


        $amount = $rqt_red->aps_amnt;



        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];
        $dept_id = getdeptid($con, $created_by);

        $sessionid = $_SESSION['ERP_SESS_ID'];

        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;

        $stage_no = $_POST['stage_no'];
        $created_at = date('Y-m-d H:i:s');

        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;
        $remark = $actionValue;
        $hold_days = $_POST['hold_days'];
        $ip_address = getUserIpAddr();
        $status = getStatusForActionValue($con, $actionValue);
        $main_table = "fin_apsdtls";
        $details_table = "fin_aps_enquiry_msgs";
        $approve = "status";
        $req_no = '';

        if ($status == 6) { // Reject
            $updatestage_no = $stage_no;
            $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);

            $notificationmsg = "APS Number : APS_" . $aps_id . " of Amount RS " . $amount . " is rejected by approver :  " . $created_nm . ""; //notification msg
            saveNotice($con, $aps_id, "APS", $req_no, $menuurl, $amount, $notificationmsg, $created_by, $sessionid, $created_at);
            // All Activity Details Santosh
            $sts_dtls    = "Rejected";
            // End
            echo 1;
        } elseif ($status == 2) { // Release
            $updatestage_no = $stage_no;
            $sql = release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);


            $notificationmsg = "APS Number : APS_" . $aps_id . " of Amount RS " . $amount . "  released by approver :  " . $created_nm . ""; //notification msg
            saveNotice($con, $aps_id, "APS", $req_no, $menuurl, $amount, $notificationmsg, $created_by, $sessionid, $created_at);
            // All Activity Details Santosh
            $sts_dtls    = "Released";
            // End
            echo 1;
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;
            $sql = recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);


            $notificationmsg = "APS Number : APS_" . $aps_id . " of Amount RS " . $amount . "  is rechecked by approver : " . $created_nm . ""; //notification msg
            saveNotice($con, $aps_id, "APS", $req_no, $menuurl, $amount, $notificationmsg, $created_by, $sessionid, $created_at);
            // All Activity Details Santosh
            $sts_dtls    = "Rechecked";
            // End
            echo 1;
        } elseif ($status == 4) { // Hold
            $updatestage_no = 0;
            $sql = hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address);

            $notificationmsg = "APS Number : APS_" . $aps_id . " of Amount RS " . $amount . "  holded by approver :  " . $created_nm . ""; //notification msg
            saveNotice($con, $aps_id, "APS", $req_no, $menuurl, $amount, $notificationmsg, $created_by, $sessionid, $created_at);
            // All Activity Details Santosh
            $sts_dtls    = "Hold";
            // End
            echo 1;
        }
        // All Activity Details Santosh
        $module_dtls = "finance/security/APS/viewaps.php?id=" . $parent_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        // End

        if ($sql == 1) {
            $menuurl = "finance/security/APS/allaps.php";
            $menuid = getMenuById($con, $menuurl);

            $rqt_dtls = mysqli_query($con, "SELECT `status`,`created_by`,`aps_amt`,`id` FROM `fin_apsdtls` WHERE `id` ='" . $parent_id . "'");
            //$sql_fetch = mysqli_query($con,"SELECT * FROM `fin_apsdtls` WHERE `id`=".$id);
            $rqt_red = mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            $amount = $rqt_red->aps_amnt;
            $created_by = $rqt_red->created_by;
            $aps_no = "aps" . $rqt_red->id;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $project_id = '';
            $subproj_id = '';
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $amount, $created_by);


            $notificationmsg = "APS No: " . $aps_no . " " . $actionValue . " by approver: " . $created_nm . ""; //notification msg
            // sendWfnotification($con, $notificationmsg, $parent_id, "FD", '0', $amount, $emp_id_dtls, "finance/security/allfd.php", $sessionid);
            saveNotice($con, $parent_id, "APS", '0', $menuurl, $amount, $notificationmsg, $created_by, $_SESSION['ERP_SESS_ID'], $datetime);
            echo 1;
        } else {
            echo 2;
        }
    }
}
