<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once('set_policy_status_updt.php');
date_default_timezone_set("Asia/Calcutta");
?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}

// $module = "Master Data";
// $sub_module = "General";
// $sub_sub_module = "Policy";
// $module_dtls ="master/master_policy/view_policy.php?id=$lstinst_id";

// for approve
if ($action == 'approve') {
    $msg = $_REQUEST['appr_msg'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $policy_id = $_REQUEST['policy_id'];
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
        $appro_stage_no = $getstage_details->stage_no; // get approval stage number 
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
    $main_table = "fin_policy_details";
    $history_table = "fin_policy_history_details";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
    $deviceID = md5($ipAddress . $userAgent);

    $sql_query = Set_status_details($con, $policy_id, $approve_culumn, $main_table, $history_table, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $deviceID);
    if ($sql_query) {
        $url = "master/master_policy/policy_approval.php?policy_type=pending";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT id, `status`, `policy`, `created_by`, `stage_no` FROM `fin_policy_details` WHERE `id` = '" . $policy_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $status = $requestrecord->status;
        $stage_no = $requestrecord->stage_no;
        $policy_no = $requestrecord->policy;
        $createdby = $requestrecord->created_by;
        $refdata1 = $requestrecord->id;
        $emp_dt = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $createdby);
        $emp_created1 = mysqli_fetch_object($emp_dt);
        $created_nm1 = $emp_created1->fullname;
        $deptid = getdeptid($con, $createdby);
        $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '', $createdby);
        $approver_ids = explode(',', $emp_id_dtls);
        $project_id = '';
        $subproj_id = '';
        $request_amount = '';
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        if ($status == 1) {
            $notificationmsg = "Policy number : " . $policy_no . " requested by :  " . $created_nm1 . " has been approved by: " . $created_nm . " ";
            saveNotice($con, $refdata1, "Policy Types", $policy_no, $url, '', $notificationmsg, $createdby, $sessionid, $approval_date);
        } else {
            $notificationmsg = "Policy number : " . $policy_no . " requested by :  " . $created_nm1 . " is approved by approver: " . $created_nm . " Now waiting for the next approval. It is pending on your side.";
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $refdata1, "Policy Types", $policy_no, $url, '', $notificationmsg, $approver_id, $sessionid, $approval_date);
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
    $policy_id = $_REQUEST['policy_id'];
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
    $main_table = "fin_policy_details";
    $history_table = "fin_policy_history_details";
    $updatestage_no = $stage_no;
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
    $deviceID = md5($ipAddress . $userAgent);

    $sql_query = Set_status_details($con, $policy_id, $approve_culumn, $main_table, $history_table, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $deviceID);
    if ($sql_query) {
        $url = "master/master_policy/policy_approval.php?policy_type=pending";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT id, `status`, `policy`, `created_by`, `stage_no` FROM `fin_policy_details` WHERE `id` = '" . $policy_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $status = $requestrecord->status;
        $stage_no = $requestrecord->stage_no;
        $policy_no = $requestrecord->policy;
        $createdby = $requestrecord->created_by;
        $refdata1 = $requestrecord->id;
        $emp_dt = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $createdby);
        $emp_created1 = mysqli_fetch_object($emp_dt);
        $created_nm1 = $emp_created1->fullname;
        $deptid = getdeptid($con, $createdby);
        $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $gettable = 'prj_penalty_history_dtls';
        $colfield1 = 'penalty_id';
        $historytb_apvlid = 'created_by';
        $historytable_apvl_status = 'check_status';
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '', $createdby);
        $approver_ids = explode(',', $emp_id_dtls);
        $request_amount = '';
        $approval_date = date("Y-m-d H:i:s");

        $notificationmsg = "Policy number : " . $policy_no . " requested by " . $created_nm1 . " is Rejected by approver :  " . $created_nm . ""; //notification msg
        saveNotice($con, $refdata1, "Policy number", $policy_no, $url, '', $notificationmsg, $createdby, $sessionid, $approval_date);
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
    $policy_id = $_REQUEST['policy_id'];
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
    $main_table = "fin_policy_details";
    $history_table = "fin_policy_history_details";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
    $deviceID = md5($ipAddress . $userAgent);

    $sql_query = Set_status_hold_details($con, $policy_id, $approve_culumn, $main_table, $history_table, $status, $updatestage_no, $sessionid, $hold_days, $hold_end_date, $msg, $remarks, $ip_address, $deviceID);
    if ($sql_query) {
        $url = "master/master_policy/policy_approval.php?policy_type=pending";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT id, `status`, `policy`, `created_by`, `stage_no` FROM `fin_policy_details` WHERE `id` = '" . $policy_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $status = $requestrecord->status;
        $stage_no = $requestrecord->stage_no;
        $policy_no = $requestrecord->policy;
        $createdby = $requestrecord->created_by;
        $refdata1 = $requestrecord->id;
        $emp_dt = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $createdby);
        $emp_created1 = mysqli_fetch_object($emp_dt);
        $created_nm1 = $emp_created1->fullname;
        $deptid = getdeptid($con, $createdby);
        $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $gettable = 'prj_penalty_history_dtls';
        $colfield1 = 'penalty_id';
        $historytb_apvlid = 'created_by';
        $historytable_apvl_status = 'check_status';
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '', $createdby);
        $approver_ids = explode(',', $emp_id_dtls);
        $request_amount = '';
        $approval_date = date("Y-m-d H:i:s");
        $notificationmsg = "Policy number : " . $policy_no . " requested by " . $created_nm1 . " is Holded by approver :  " . $created_nm . ""; //notification msg
        saveNotice($con, $refdata1, "Policy number", $policy_no, $url, '', $notificationmsg, $createdby, $sessionid, $approval_date);
        echo 1;
    }
}

//for release
if ($action == 'release') {
    $msg = $_REQUEST['release_msg'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $policy_id = $_REQUEST['policy_id'];
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'released';
    $status = 2;
    $updatestage_no = $stage_no;
    $approve_culumn = "status";
    $main_table = "fin_policy_details";
    $history_table = "fin_policy_history_details";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
    $deviceID = md5($ipAddress . $userAgent);

    $sql_query = Set_status_release_details($con, $policy_id, $approve_culumn, $main_table, $history_table, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $deviceID);
    if ($sql_query) {
        $url = "master/master_policy/policy_approval.php?policy_type=pending";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT id, `status`, `policy`, `created_by`, `stage_no` FROM `fin_policy_details` WHERE `id` = '" . $policy_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $status = $requestrecord->status;
        $stage_no = $requestrecord->stage_no;
        $policy_no = $requestrecord->policy;
        $createdby = $requestrecord->created_by;
        $refdata1 = $requestrecord->id;
        $emp_dt = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $createdby);
        $emp_created1 = mysqli_fetch_object($emp_dt);
        $created_nm1 = $emp_created1->fullname;
        $deptid = getdeptid($con, $createdby);
        $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $gettable = 'prj_penalty_history_dtls';
        $colfield1 = 'penalty_id';
        $historytb_apvlid = 'created_by';
        $historytable_apvl_status = 'check_status';
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '', $createdby);
        $approver_ids = explode(',', $emp_id_dtls);
        $request_amount = '';
        $approval_date = date("Y-m-d H:i:s");
        $notificationmsg = "Policy number : " . $policy_no . " requested by " . $created_nm1 . " is Release by approver :  " . $created_nm . ""; //notification msg
        saveNotice($con, $refdata1, "Policy number", $policy_no, $url, '', $notificationmsg, $createdby, $sessionid, $approval_date);
        echo 1;
    }
}

//for recheck
if ($action == 'recheck') {
    $msg = $_REQUEST['rechk_msg'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $policy_id = $_REQUEST['policy_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'recheck';
    $status = 3;
    $updatestage_no = 0;
    $approve_culumn = "status";
    $main_table = "fin_policy_details";
    $history_table = "fin_policy_history_details";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
    $deviceID = md5($ipAddress . $userAgent);

    $sql_query = Set_status_recheck_details($con, $policy_id, $approve_culumn, $main_table, $history_table, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $deviceID);
    if ($sql_query) {
        $url = "master/master_policy/policy_approval.php?policy_type=pending";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT id, `status`, `policy`, `created_by`, `stage_no` FROM `fin_policy_details` WHERE `id` = '" . $policy_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $status = $requestrecord->status;
        $stage_no = $requestrecord->stage_no;
        $policy_no = $requestrecord->policy;
        $createdby = $requestrecord->created_by;
        $refdata1 = $requestrecord->id;
        $emp_dt = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $createdby);
        $emp_created1 = mysqli_fetch_object($emp_dt);
        $created_nm1 = $emp_created1->fullname;
        $deptid = getdeptid($con, $createdby);
        $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $gettable = 'prj_penalty_history_dtls';
        $colfield1 = 'penalty_id';
        $historytb_apvlid = 'created_by';
        $historytable_apvl_status = 'check_status';
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '', $createdby);
        $approver_ids = explode(',', $emp_id_dtls);
        $request_amount = '';
        $approval_date = date("Y-m-d H:i:s");
        $notificationmsg = "Policy number : " . $policy_no . " requested by " . $created_nm1 . " is Rechecked by approver :  " . $created_nm . ""; //notification msg
        saveNotice($con, $policy_id, "Policy Types", $policy_no, $url, $request_amount, $notificationmsg, $createdby, $sessionid, $approval_date);
        echo 1;
    }
}
