<?php

require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once('mng_emd_count_fuction.php');
date_default_timezone_set("Asia/Calcutta");

$sessionid = $_SESSION['ERP_SESS_ID'];
if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}

if ($action == 'approve') {
    $msg = $_POST['approve_rf'];
    $menuid = $_POST['menu_id'];
    $apval_status = $_POST['apval_status'];
    $created_by = $_POST['created_by'];
    $emd_id = $_POST['emd_id'];
    $stage_no = $_POST['stage_no'];
    $created_at = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $main_table = "fin_emddtls";
    $details_table = "fin_emd_enquiry_msgs"; //details table name
    $refidcol = "emd_id"; // parent id coulmn name in approval details table
    $approvercol = "created_by"; // approved by column name in approval details table
    $statuscol = "check_status"; //status column name in approval details table 

    $result = mysqli_query($con, "SELECT * FROM fin_emddtls WHERE id='" . $emd_id . "'");
    $all_fetch = mysqli_fetch_object($result);
    $request_amount = $all_fetch->emd_amnt;
    
    $approve = "status";
    $stat = $all_fetch->status;
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $resultdatas = getapprovaldetails($con, $menuid, $stage_no, $request_amount, $emd_id, $apval_status, $details_table, $refidcol, $approvercol, $statuscol);
    $nstatus = $resultdatas[0]; //status  for main table 
    $custage = $resultdatas[1]; // stage no for main table 
    $apstatus = $resultdatas[2]; //status for history table
    $remark = $resultdatas[3]; //remark for history table
    $apprvstageno = $resultdatas[4]; //stage no for history table

    $querydt = "UPDATE fin_emddtls SET status='$nstatus', stage_no = '$custage' WHERE id = " . $emd_id . " ";
    $sqldt = mysqli_query($con, $querydt);

    $query = "INSERT INTO `fin_emd_enquiry_msgs`(`emd_id`, `message`, `remarks`, `check_status`, `stage_no`, `created_by`, `created_on`, `ip_address`) VALUES ('$emd_id', '$msg', '$remark', '$apstatus', '$apprvstageno', '$sessionid', '$created_at', '$ip_address')";
    $sql = mysqli_query($con, $query);
    if ($sql == '1') {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "finance/security/allemd.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id` ='" . $emd_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->status;
        $stage_no = $rqt_red->stage_no;
        $created_by = $rqt_red->created_by;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $project_id = '';
        $subproj_id = '';
        $request_amount = '';
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
        $notificationmsg = "EMD Number : EMD_" . $last_id . " of Amount RS " . $reqamount . " is approved by approver :  " . $created_nm . "Now Waiting For Next Approval"; //notification msg
        saveNotice($con, $emd_id, "EMD", $req_no, $url, $request_amount, $notificationmsg, $emp_id_dtls, $empid, $approval_date);
        echo 1;
    } else if ($sql == '2') {
        echo 2;
    }
}

if ($action == 'reject') {
    $msg = $_POST['cancel_rf'];
    $menuid = $_POST['menu_id'];
    $apval_status = $_POST['apval_status'];
    $created_by = $_POST['created_by'];
    $emd_id = $_POST['emd_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_POST['stage_no'];
    $total_aprv_stage = getTotalapprovalstage($con, $menuid);
    $created_at = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $remark = 'Reject';
    $status = 6;
    $main_table = "fin_emddtls";
    $details_table = "fin_emd_enquiry_msgs";
    $approve = "status";
    $updatestage_no = $stage_no;
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql = approval_details($con, $emd_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);
    if ($sql) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "finance/security/allemd.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id` ='" . $emd_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->status;
        $stage_no = $rqt_red->stage_no;
        $created_by = $rqt_red->created_by;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $project_id = '';
        $subproj_id = '';
        $request_amount = '';
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
        $notificationmsg = "EMD Number : EMD_" . $last_id . " of Amount RS " . $reqamount . " is rejected by approver :  " . $created_nm . ""; //notification msg
        saveNotice($con, $emd_id, "EMD", $req_no, $url, $request_amount, $notificationmsg, $emp_id_dtls, $empid, $approval_date);
        echo 1;
    }
}

if ($action == 'hold') {
    $msg = $_POST['hold_rf'];
    $hold_days = $_POST['hold_days'];
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    $menuid = $_POST['menu_id'];
    $apval_status = $_POST['apval_status'];
    $created_by = $_POST['created_by'];
    $emd_id = $_POST['emd_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_POST['stage_no'];
    $total_aprv_stage = getTotalapprovalstage($con, $menuid);
    $created_at = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $remark = 'Hold';
    $status = 4;
    $updatestage_no = $stage_no;
    $main_table = "fin_emddtls";
    $details_table = "fin_emd_enquiry_msgs";
    $approve = "status";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql = hold_details($con, $emd_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address);
    if ($sql) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "finance/security/allemd.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id` ='" . $emd_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->status;
        $stage_no = $rqt_red->stage_no;
        $created_by = $rqt_red->created_by;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $project_id = '';
        $subproj_id = '';
        $request_amount = '';
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $notificationmsg = "EMD Number : EMD_" . $last_id . " of Amount RS " . $reqamount . "  holded by approver :  " . $created_nm . ""; //notification msg
        saveNotice($con, $emd_id, "EMD", $req_no, $url, $request_amount, $notificationmsg, $created_by, $empid, $approval_date);
        echo 1;
    }
}


if ($action == 'release') {
    $msg = $_POST['release_rf'];
    $menuid = $_POST['menu_id'];
    $apval_status = $_POST['apval_status'];
    $created_by = $_POST['created_by'];
    $emd_id = $_POST['emd_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_POST['stage_no'];
    $total_aprv_stage = getTotalapprovalstage($con, $menuid);
    $created_at = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $remark = 'Released';
    $status = 2;
    $updatestage_no = $stage_no;
    $main_table = "fin_emddtls";
    $details_table = "fin_emd_enquiry_msgs";
    $approve = "status";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql = release_details($con, $emd_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);
    if ($sql) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "finance/security/allemd.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id` ='" . $emd_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->status;
        $created_by = $rqt_red->created_by;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $project_id = '';
        $subproj_id = '';
        $request_amount = '';
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
        $notificationmsg = "EMD Number : EMD_" . $last_id . " of Amount RS " . $reqamount . "  released by approver :  " . $created_nm . ""; //notification msg
        saveNotice($con, $emd_id, "EMD", $req_no, $url, $request_amount, $notificationmsg, $emp_id_dtls, $empid, $approval_date);
        echo 1;
    }
}

if ($action == 'recheck') {
    $msg = $_POST['recheck_rf'];
    $menuid = $_POST['menu_id'];
    $created_by = $_POST['created_by'];
    $apval_status = $_POST['apval_status'];
    $emd_id = $_POST['emd_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_POST['stage_no'];
    $total_aprv_stage = getTotalapprovalstage($con, $menuid);
    $created_at = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $remark = 'Recheck';
    $status = 3;
    $updatestage_no = 0;
    $main_table = "fin_emddtls";
    $details_table = "fin_emd_enquiry_msgs";
    $approve = "status";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql = recheck_details($con, $emd_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);

    if ($sql) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "finance/security/allemd.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id` ='" . $emd_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->status;
        $created_by = $rqt_red->created_by;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $project_id = '';
        $subproj_id = '';
        $request_amount = '';
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
        $notificationmsg = "EMD Number : EMD_" . $last_id . " of Amount RS " . $reqamount . " is rechecked by approver :  " . $created_nm . ""; //notification msg
        saveNotice($con, $emd_id, "EMD", $req_no, $url, $request_amount, $notificationmsg, $emp_id_dtls, $empid, $approval_date);
        echo 1;
    }
}
