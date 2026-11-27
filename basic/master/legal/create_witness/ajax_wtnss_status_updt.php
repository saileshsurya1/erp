<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
include_once('set_wtnss_status_updt.php');
date_default_timezone_set("Asia/Calcutta");
?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}

// for approve
if ($action == 'approve') {
    $msg = $_REQUEST['appr_msg'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $crt_wtnss_id = $_REQUEST['crt_wtnss_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_sqrydtls);
        $appro_stage_no = $getstage_details->stage_no; // get approval stage Name 
        $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no); // Get Dynamic Remark
    }
    if ($appro_stage_no == 0) {
        $status = 1;
        $updatestage_no = 11;
    } else {
        $status = 2;
        $updatestage_no = $appro_stage_no;
    }
    $approve_culumn = "status";
    $main_table = "leg_crt_witness";
    $history_table = "leg_crt_wtnss_history_dtls";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
    $deviceID = md5($ipAddress . $userAgent);

    $sql_query = Set_status_details($con, $crt_wtnss_id, $approve_culumn, $main_table, $history_table, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $deviceID);

    if ($sql_query) {
        $url = "master/legal/create_witness/wtnss_apprvl.php?wtness_type=pending";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT `id`, `created_by`, `created_on`, `status`, `stage_no` FROM `leg_crt_witness` WHERE `id` = '" . $crt_wtnss_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status1 = $rqt_red->status;
        $stage_no1 = $rqt_red->stage_no;
        $refdata1 = $rqt_red->id;
        $createdby = $rqt_red->created_by;
        $rqt_dtls1 = mysqli_query($con, "SELECT `wtnss_name` FROM leg_crt_witness_dtls WHERE `wtnss_dtls_id` = '" . $crt_wtnss_id . "' ");
        $rqt_red1 =  mysqli_fetch_object($rqt_dtls1);
        $req_name = $rqt_red1->wtnss_name;
        
        $emp_dt = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $createdby);
        $emp_created1 = mysqli_fetch_object($emp_dt);
        $created_nm1 = $emp_created1->fullname;

        $deptid = getdeptid($con, $createdby);
        $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        
        $gettable = 'leg_crt_wtnss_history_dtls';
        $colfield1 = 'crt_wtnss_id';
        $historytb_apvlid = 'created_by';
        $historytable_apvl_status = 'check_status';
        $approval_date = date("Y-m-d H:i:s");

        $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, '', '', $deptid, '', $createdby);
        $approver_ids = explode(',', $emp_id_dtls);

        if ($status1 == 1) {
            $raiser_notification_msg = "Your Witness Name :" . $req_name . " has been approved by " . $created_nm . ".";
            saveNotice($con, $refdata1, " Witness Name", $req_name, $url, '', $raiser_notification_msg, $createdby, $sessionid, $approval_date);
        } else {
            $notificationmsg = "New Witness Name :" . $req_name . " is approved by approver: " . $created_nm . " Now waiting for the next approval. It is pending on your side.";
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $refdata1, " Witness Name", $req_name, $url, '', $notificationmsg, $approver_id, $sessionid, $approval_date);
            }
        }
        echo 1;
    }
}

// for reject
if ($action == 'reject') {
    $msg = $_REQUEST['rejct_msg'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $crt_wtnss_id = $_REQUEST['crt_wtnss_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'Reject';
    $status = 6;
    $approve_culumn = "status";
    $main_table = "leg_crt_witness";
    $history_table = "leg_crt_wtnss_history_dtls";
    $updatestage_no = $stage_no;
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
    $deviceID = md5($ipAddress . $userAgent);

    $sql_query = Set_status_details($con, $crt_wtnss_id, $approve_culumn, $main_table, $history_table, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $deviceID);
    if ($sql_query) {
        $url = "master/legal/create_witness/wtnss_apprvl.php?wtness_type=pending";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT `id`, `created_by`, `created_on`, `status`, `stage_no` FROM `leg_crt_witness` WHERE `id` = '" . $crt_wtnss_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status1 = $rqt_red->status;
        $stage_no1 = $rqt_red->stage_no;
        $refdata1 = $rqt_red->id;
        $createdby = $rqt_red->created_by;
        $rqt_dtls1 = mysqli_query($con, "SELECT `wtnss_name` FROM leg_crt_witness_dtls WHERE `wtnss_dtls_id` = '" . $crt_wtnss_id . "' ");
        $rqt_red1 =  mysqli_fetch_object($rqt_dtls1);
        $req_name = $rqt_red1->wtnss_name;
        $emp_dt = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $createdby);
        $emp_created1 = mysqli_fetch_object($emp_dt);
        $created_nm1 = $emp_created1->fullname;

        $deptid = getdeptid($con, $createdby);
        $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $gettable = 'leg_crt_wtnss_history_dtls';
        $colfield1 = 'crt_wtnss_id';
        $historytb_apvlid = 'created_by';
        $historytable_apvl_status = 'check_status';
        $approval_date = date("Y-m-d H:i:s");

        $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, '', '', $deptid, '', $createdby);
        $notificationmsg = "Witness Name : " . $req_name . " is Rejected by approver :  " . $created_nm . ""; //notification msg
        saveNotice($con, $refdata1, "Witness Name", $req_name, $url, '', $notificationmsg, $createdby, $sessionid, $approval_date);
        echo 1;
    }
}

//for hold
if ($action == 'hold') {
    $msg = $_REQUEST['hold_msg'];
    $hold_days = $_REQUEST['hold_days'];
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $crt_wtnss_id = $_REQUEST['crt_wtnss_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'Hold';
    $status = 4;
    $updatestage_no = $stage_no;
    $approve_culumn = "status";
    $main_table = "leg_crt_witness";
    $history_table = "leg_crt_wtnss_history_dtls";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
    $deviceID = md5($ipAddress . $userAgent);

    $sql_query = Set_status_hold_details($con, $crt_wtnss_id, $approve_culumn, $main_table, $history_table, $status, $updatestage_no, $sessionid, $hold_days, $hold_end_date, $msg, $remarks, $ip_address, $deviceID);
    if ($sql_query) {
        $url = "master/legal/create_witness/wtnss_apprvl.php?wtness_type=pending";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT `id`, `created_by`, `created_on`, `status`, `stage_no` FROM `leg_crt_witness` WHERE `id` = '" . $crt_wtnss_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status1 = $rqt_red->status;
        $stage_no1 = $rqt_red->stage_no;
        $refdata1 = $rqt_red->id;
        $createdby = $rqt_red->created_by;
        $rqt_dtls1 = mysqli_query($con, "SELECT `wtnss_name` FROM leg_crt_witness_dtls WHERE `wtnss_dtls_id` = '" . $crt_wtnss_id . "' ");
        $rqt_red1 =  mysqli_fetch_object($rqt_dtls1);
        $req_name = $rqt_red1->wtnss_name;

        $deptid = getdeptid($con, $createdby);
        $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $gettable = 'leg_crt_wtnss_history_dtls';
        $colfield1 = 'crt_wtnss_id';
        $historytb_apvlid = 'created_by';
        $historytable_apvl_status = 'check_status';
        $approval_date = date("Y-m-d H:i:s");

        $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, '', '', $deptid, '', $createdby);
        $notificationmsg = "Witness Name : " . $req_name . " is Holded by approver :  " . $created_nm . ""; //notification msg
        saveNotice($con, $refdata1, "Witness Name", $req_name, $url, '', $notificationmsg, $createdby, $sessionid, $approval_date);
        echo 1;
    }
}

//for release
if ($action == 'release') {
    $msg = $_REQUEST['release_msg'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $crt_wtnss_id = $_REQUEST['crt_wtnss_id'];
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'Released';
    $status = 7;
    $updatestage_no = $stage_no;
    $approve_culumn = "status";
    $main_table = "leg_crt_witness";
    $history_table = "leg_crt_wtnss_history_dtls";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
    $deviceID = md5($ipAddress . $userAgent);

    $sql_query = Set_status_release_details($con, $crt_wtnss_id, $approve_culumn, $main_table, $history_table, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $deviceID);
    if ($sql_query) {
        $url = "master/legal/create_witness/wtnss_apprvl.php?wtness_type=pending";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT `id`, `created_by`, `created_on`, `status`, `stage_no` FROM `leg_crt_witness` WHERE `id` = '" . $crt_wtnss_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status1 = $rqt_red->status;
        $stage_no1 = $rqt_red->stage_no;
        $refdata1 = $rqt_red->id;
        $createdby = $rqt_red->created_by;
        $rqt_dtls1 = mysqli_query($con, "SELECT `wtnss_name` FROM leg_crt_witness_dtls WHERE `wtnss_dtls_id` = '" . $crt_wtnss_id . "' ");
        $rqt_red1 =  mysqli_fetch_object($rqt_dtls1);
        $req_name = $rqt_red1->wtnss_name;

        $deptid = getdeptid($con, $createdby);
        $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $gettable = 'leg_crt_wtnss_history_dtls';
        $colfield1 = 'crt_wtnss_id';
        $historytb_apvlid = 'created_by';
        $historytable_apvl_status = 'check_status';
        $approval_date = date("Y-m-d H:i:s");

        $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, '', '', $deptid, '', $createdby);
        //$employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $sessionid);
        $notificationmsg = "Witness Name : " . $req_name . " requested by " . $created_nm1 . " is Release by approver :  " . $created_nm . ""; //notification msg
        saveNotice($con, $refdata1, "Witness Name", $req_name, $url, '', $notificationmsg, $createdby, $sessionid, $approval_date);
        echo 1;
    }
}

//for recheck
if ($action == 'recheck') {
    $msg = $_REQUEST['rechk_msg'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $crt_wtnss_id = $_REQUEST['crt_wtnss_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'Recheck';
    $status = 3;
    $updatestage_no = 0;
    $approve_culumn = "status";
    $main_table = "leg_crt_witness";
    $history_table = "leg_crt_wtnss_history_dtls";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
    $deviceID = md5($ipAddress . $userAgent);

    $sql_query = Set_status_recheck_details($con, $crt_wtnss_id, $approve_culumn, $main_table, $history_table, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $deviceID);
    if ($sql_query) {
        $url = "master/legal/create_witness/my_wtnss_lists.php?wtness_type=recheck";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT `id`, `created_by`, `created_on`, `status`, `stage_no` FROM `leg_crt_witness` WHERE `id` = '" . $crt_wtnss_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status1 = $rqt_red->status;
        $stage_no1 = $rqt_red->stage_no;
        $refdata1 = $rqt_red->id;
        $createdby = $rqt_red->created_by;
        $rqt_dtls1 = mysqli_query($con, "SELECT `wtnss_name` FROM leg_crt_witness_dtls WHERE `wtnss_dtls_id` = '" . $crt_wtnss_id . "' ");
        $rqt_red1 =  mysqli_fetch_object($rqt_dtls1);
        $req_name = $rqt_red1->wtnss_name;

        $deptid = getdeptid($con, $createdby);
        $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $gettable = 'leg_crt_wtnss_history_dtls';
        $colfield1 = 'crt_wtnss_id';
        $historytb_apvlid = 'created_by';
        $historytable_apvl_status = 'check_status';
        $approval_date = date("Y-m-d H:i:s");

        $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, '', '', $deptid, '', $createdby);
        $notificationmsg = "Witness Name : " . $req_name . " requested by " . $created_nm1 . " is Rechecked by approver :  " . $created_nm . ""; //notification msg
        saveNotice($con, $refdata1, "Witness Name", $req_name, $url, '', $notificationmsg, $createdby, $sessionid, $approval_date);
        echo 1;
    }
}
