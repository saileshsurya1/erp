<?php
require_once ('../../config.php');
require_once ('../../auth.php');
include_once ('../../workflownotif.php');
include ('../../approvalmatrixfunction.php');
$ip_address = $_SERVER['REMOTE_ADDR'];
if ($_POST['action'] == 'approved') {
    $id = $_POST['id'];
    $reqaprvlmsg = $_POST['reqaprvlmsg'];
    $status = $_POST['status'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $stageno = $_POST['stageno'];
    $created_on = date('Y-m-d H:i:s');
    $menuid = $_POST['menuid'];
    $device_id = $_POST['device_id'];
    $session_id = $_POST['sessid'];
    $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
    $getapproval = mysqli_fetch_object($approval_sqry);
    $parent_id = $getapproval->id;
    $financial_status = $getapproval->financial_status;
    $cash_range = $getapproval->cash_range_req;
    if ($financial_status == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");
        $stage_count = mysqli_num_rows($approval_sqrydtls);
        $getapproval_emp = mysqli_fetch_object($approval_sqrydtls);
    } else if ($financial_status == '1' && $cash_range == '1') {
        $amount_fatch = mysqli_query($con, "SELECT * FROM fin_all_pay_request WHERE `id`='$allpayreqid'");
        $amount_data = $getapproval = mysqli_fetch_object($amount_fatch);
        $request_amount = $amount_data->payreq_amt;
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");
        $stage_count = mysqli_num_rows($approval_sqrydtls);
        $getapproval_emp = mysqli_fetch_object($approval_sqrydtls);
    }
    $newstage = $getapproval_emp->stage_no;
    $remarksdetails = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '" . $newstage . "'");
    $stageremarks = mysqli_fetch_object($remarksdetails);
    $stage_remarks = $stageremarks->remarks;
    if ($stage_count == '0') {
        $updstat = mysqli_query($con, "UPDATE `master_meeting` SET `approval_stage` = '$stage_count',`approval_status`='1',`approved_by` = '$stat_msg_by' WHERE `meet_id`='$id'");

        $mdatedata = mysqli_fetch_object(mysqli_query($con, "SELECT `meet_date` FROM `master_meeting` WHERE `meet_id` = '" . $id . "'"));
        $newDate = date('md', strtotime($mdatedata->meet_date));

        $updmdate = mysqli_query($con, "UPDATE master_meeting_sl_no SET meet_sl_no = CONCAT( SUBSTRING(meet_sl_no, 1, LOCATE('XXXX', meet_sl_no) - 1), '$newDate', SUBSTRING(meet_sl_no, LOCATE('XXXX', meet_sl_no) + 4, LENGTH(meet_sl_no)) ) WHERE meet_sl_no LIKE '%XXXX%' AND meet_uid = '$id'");

        $sql = mysqli_query($con, "INSERT INTO `master_meeting_history` (`meet_main_id`,`action_by`,`message`,`stage_remark`,`approve_status`,`approve_stage`,`ip_address`,`device_id`,`created_on`,`status`) VALUES ('$id', '$stat_msg_by', '$reqaprvlmsg', '$stage_remarks','1','$stage_count', '$ip_address','$device_id','$created_on','1')");
    } else {
        $updstat = mysqli_query($con, "UPDATE `master_meeting` SET  `approval_stage` = '" . $newstage . "', `approval_status`='2',`approved_by` = '$stat_msg_by' WHERE `meet_id`='$id'");
        $sql = mysqli_query($con, "INSERT INTO `master_meeting_history` (`meet_main_id`,`action_by`,`message`,`stage_remark`,`approve_status`,`approve_stage`,`ip_address`,`device_id`,`created_on`,`status`) VALUES ('$id', '$stat_msg_by', '$reqaprvlmsg', '$stage_remarks','2','$newstage', '$ip_address','$device_id','$created_on','1')");
    }
    //workflow notification.......
    if ($updstat) {
        $vendordetails = mysqli_query($con, "SELECT * FROM `master_meeting` WHERE `meet_id` = '" . $id . "'");
        $final_req = mysqli_fetch_object($vendordetails);
        if ($final_req->approval_status == 1) {

            /*********** */
            /////////////
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $approval_date = date("Y-m-d H:i:s");
            $eqcr = "SELECT `fullname` FROM `mstr_emp` WHERE `id`= '$sessionid'";
            $efqcr = mysqli_query($con, $eqcr);
            $egqcr = mysqli_fetch_object($efqcr);
            $created_by = $egqcr->fullname;
            $employeeid = $final_req->created_by;
            $url = 'master/meeting/meeting_approval.php';
            $menuid = getMenuById($con, $url);
            $last_id = $final_req->id;
            $notificationmsg = "Meeting(".$id.") Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            saveNotice($con, $last_id, "Meeting", '', "master/meeting/all_meeting.php?meet_type=approve", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
            /*******************/
            ////////////

        } elseif ($final_req->approval_status == 2) {
            $vendordetails = mysqli_query($con, "SELECT * FROM `master_meeting` WHERE `meet_id` = '" . $id . "'");
            $final_req = mysqli_fetch_object($vendordetails);
            $last_ins_id = $final_req->id;
            $created_on = date('Y-m-d H:i:s');
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = 'master/meeting/meeting_approval.php';
            $menuid = getMenuById($con, $url);
            $qry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id` = '$sessionid'");
            $fetch = mysqli_fetch_object($qry);
            $created_by = $fetch->fullname;
            $deptid = getdeptid($con, $sessionid);
            $apprvrqry = mysqli_fetch_object(mysqli_query($con, "SELECT `created_by` FROM `master_meeting` WHERE `meet_id` = '$last_ins_id'"));
            $reciever = getapprover($con, $menuid, $final_req->approval_stage, $final_req->approval_status, '', '', $deptid, '', $sessionid);
            $notificationmsg = "New Meeting(".$id.") is Approved  by :  " . $created_by . " and is pending for Next stage approval from your side";
            //notification msg
            saveNotice($con, $last_ins_id, "Meeting", '', "master/meeting/meeting_approval.php", '', $notificationmsg, $reciever, $sessionid, $created_on);
            echo 1;
        }
    }
}
if ($_POST['action'] == 'hold') {
    $id = $_POST['id'];
    $reqaprvlmsg = $_POST['reqaprvlmsg'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $session_id = $_POST['sessid'];
    $stageno = $_POST['stageno'];
    $created_on = date('Y-m-d H:i:s');
    $menuid = $_POST['menuid'];
    $device_id = $_POST['device_id'];
    $sql = mysqli_query($con, "INSERT INTO `master_meeting_history` (`meet_main_id`,`action_by`,`message`,`stage_remark`,`approve_status`,`approve_stage`,`ip_address`,`device_id`,`created_on`,`status`) VALUES ('$id', '$stat_msg_by','$reqaprvlmsg','Hold', '4', '$stageno','$ip_address', '$device_id','$created_on','1')");
    if ($sql) {
        $fnlstat = mysqli_query($con, "UPDATE `master_meeting` SET `approval_status` ='4',`approved_by` = '$stat_msg_by' WHERE `meet_id`='" . $id . "'");
        /*notification*/
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $date = date('Y-m-d H:i:s');
        $url = 'master/meeting/meeting_approval.php';
        $menuid = getMenuById($con, $url);
        $supplierdetails = mysqli_query($con, "SELECT * FROM `master_meeting_history` WHERE `meet_main_id` = '" . $id . "'");
        $final_req = mysqli_fetch_object($supplierdetails);
        $last_id = $final_req->id;
        $empdetails = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='" . $sessionid . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $created_by = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `master_meeting` WHERE `meet_id`='" . $id . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->created_by; //created by this person
        $notificationmsg = "Meeting(".$id.") is Hold by " . $created_by;
        saveNotice($con, $last_id, "Meeting", '', "master/meeting/meeting_approval.php?meet_type=Hold", '', $notificationmsg, $requestbyid, $sessionid, $date);
        echo 1;
    }
}
if ($_POST['action'] == 'reject') {
    $id = $_POST['id'];
    $reqaprvlmsg = $_POST['reqaprvlmsg'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $session_id = $_POST['sessid'];
    $stageno = $_POST['stageno'];
    $dateTime = new DateTime();
    $created_on = date('Y-m-d H:i:s');
    $menuid = $_POST['menuid'];
    $device_id = $_POST['device_id'];
    $fnlstat = mysqli_query($con, "UPDATE `master_meeting` SET `approval_status` ='6',`approved_by` = '$stat_msg_by' WHERE `meet_id`='$id'");
    $sql = mysqli_query($con, "INSERT INTO `master_meeting_history` (`meet_main_id`,`action_by`,`message`,`stage_remark`,`approve_status`,`approve_stage`,`ip_address`,`device_id`,`created_on`,`status`) VALUES ('$id', '$stat_msg_by','$reqaprvlmsg','Rejected', '6', '$stageno','$ip_address', '$device_id','$created_on','1')");
    if ($sql) {
        /*notification*/
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $date = date('Y-m-d H:i:s');
        $url = 'master/meeting/meeting_approval.php';
        $menuid = getMenuById($con, $url);
        $supplierdetails = mysqli_query($con, "SELECT * FROM `master_meeting_history` WHERE `meet_main_id` = '" . $id . "'");
        $final_req = mysqli_fetch_object($supplierdetails);
        $last_id = $final_req->id;
        $empdetails = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='" . $sessionid . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $created_by = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `master_meeting` WHERE `meet_id`='" . $id . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->created_by; //created by this person
        $notificationmsg = "Meeting(".$id.") is Rejected by " . $created_by;
        saveNotice($con, $last_id, "Meeting", '', "master/meeting/meeting_approval.php?meet_type=Reject", '', $notificationmsg, $requestbyid, $sessionid, $date);
        echo 1;
    }
}
if ($_POST['action'] == 'recheck') {
    $id = $_POST['id'];
    $reqaprvlmsg = $_POST['reqaprvlmsg'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $stageno = $_POST['stageno'];
    $session_id = $_POST['sessid'];
    $created_on = date('Y-m-d H:i:s');
    $menuid = $_POST['menuid'];
    $device_id = $_POST['device_id'];
    $fnlstat = mysqli_query($con, "UPDATE `master_meeting` SET `approval_status` ='3',`approved_by` = '$stat_msg_by' WHERE `meet_id`='$id'");
    $sql = mysqli_query($con, "INSERT INTO `master_meeting_history` (`meet_main_id`,`action_by`,`message`,`stage_remark`,`approve_status`,`approve_stage`,`ip_address`,`device_id`,`created_on`,`status`) VALUES ('$id', '$stat_msg_by','$reqaprvlmsg','Rechecked', '3', '$stageno','$ip_address', '$device_id','$created_on','1')");
    if ($sql) {
        /*notification*/
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $date = date('Y-m-d H:i:s');
        $url = 'master/meeting/meeting_approval.php';
        $menuid = getMenuById($con, $url);
        $supplierdetails = mysqli_query($con, "SELECT * FROM `master_meeting_history` WHERE `meet_main_id` = '" . $id . "'");
        $final_req = mysqli_fetch_object($supplierdetails);
        $last_id = $final_req->id;
        $empdetails = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='" . $sessionid . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $created_by = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `master_meeting` WHERE `meet_id`='" . $id . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->created_by; //created by this person
        $notificationmsg = "Meeting(".$id.") is Recheck by " . $created_by;
        saveNotice($con, $last_id, "Meeting", '', "master/meeting/meeting_approval.php?meet_type=Recheck", '', $notificationmsg, $requestbyid, $sessionid, $date);
        echo 1;
    }
}
?>