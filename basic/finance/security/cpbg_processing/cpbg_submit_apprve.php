<?php

require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
include_once('mng_cpbg_fuction.php');
date_default_timezone_set("Asia/Calcutta");
// used for all activity report Santosh
include_once("../../../erp_reports/all_activity/function.php");
$module          = "Finance";
$sub_module      = "All Security Type";
$sub_sub_module  = "CPBG";
$sub_sub_module2 = "View Approval CPBG Details";
$ip_address      = $_SERVER['REMOTE_ADDR'];
$sessionid       = $_SESSION['ERP_SESS_ID'];
// End
$sessionid = $_SESSION['ERP_SESS_ID'];
if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}

if ($action == 'approve') {
    $msg = $_POST['approve_rf'];
    $menuid = $_POST['menu_id'];
    $apval_status = $_POST['apval_status'];
    $created_by = $_POST['created_by'];
    $cpbg_id = $_POST['cpbg_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_POST['stage_no'];
    $created_at = date('Y-m-d H:i:s');
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $approvefin_cpbg_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_dtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $approvefin_cpbg_id . "' AND stage_no > '" . $stage_no . "' ORDER BY `stage_no` ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $approve_stage_no = $getstage_details->stage_no;
        $remark = getdynamicRemarks($con, $approvefin_cpbg_id, $approve_stage_no);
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
    $module_dtls = "finance/security/cpbg_processing/viewcpbg.php?id=" . $cpbg_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
    // End
    $main_table = "fin_cpbgdtls";
    $details_table = "fin_cpbg_enquiry_msgs";
    $approve = "status";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql = approval_details($con, $cpbg_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);
    if ($sql == '1') {
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $url = "finance/security/cpbg_processing/allcpbg.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `id` ='" . $cpbg_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->status;
        $stage_no = $rqt_red->stage_no;
        $created_by = $rqt_red->created_by;
        $request_amount = $rqt_red->cpbg_amnt;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $project_id = '';
        $subproj_id = '';
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
        saveNotice($con, $cpbg_id, "CPBG", $req_no, $url, $request_amount, $notificationmsg, $emp_id_dtls, $sessionid, $approval_date);
        if ($status == 2) {
            $notificationmsg = "CPBG Number : CPBG_" . $cpbg_id . " of Amount RS " . $request_amount . " is approved by approver :  " . $created_nm . " and is now pending for approval in your side"; //notification msg
            saveNotice($con, $cpbg_id, "CPBG", $req_no, $url, $request_amount, $notificationmsg, $emp_id_dtls, $sessionid, $approval_date);
        } else {
            $notificationmsg = "CPBG Number : CPBG_" . $cpbg_id . " of Amount RS " . $request_amount . " is approved by approver :  " . $created_nm . " "; //notification msg
            saveNotice($con, $cpbg_id, "CPBG", $req_no, $url, $request_amount, $notificationmsg, $created_by, $sessionid, $approval_date);
        }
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
    $cpbg_id = $_POST['cpbg_id'];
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
    $main_table = "fin_cpbgdtls";
    $details_table = "fin_cpbg_enquiry_msgs";
    $approve = "status";
    $updatestage_no = $stage_no;
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql = approval_details($con, $cpbg_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);
    if ($sql) {
        $url = "finance/security/cpbg_processing/allcpbg.php";
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `id` ='" . $cpbg_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->status;
        $stage_no = $rqt_red->stage_no;
        $created_by = $rqt_red->created_by;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $request_amount = $rqt_red->cpbg_amnt;
        $project_id = '';
        $subproj_id = '';
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
        $notificationmsg = "CPBG Number : CPBG_" . $cpbg_id . " of Amount RS " . $request_amount . " is rejected by approver :  " . $created_nm . ""; //notification msg
        saveNotice($con, $cpbg_id, "CPBG", $req_no, $url, $request_amount, $notificationmsg, $created_by, $sessionid, $approval_date);
        // All Activity Details Santosh
        $sts_dtls    = "Rejected";
        $module_dtls = "finance/security/cpbg_processing/viewcpbg.php?id=" . $cpbg_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        // End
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
    $cpbg_id = $_POST['cpbg_id'];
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
    $main_table = "fin_cpbgdtls";
    $details_table = "fin_cpbg_enquiry_msgs";
    $approve = "status";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql = hold_details($con, $cpbg_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address);
    if ($sql) {
        $url = "finance/security/cpbg_processing/allcpbg.php";
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `id` ='" . $cpbg_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->status;
        $stage_no = $rqt_red->stage_no;
        $created_by = $rqt_red->created_by;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $request_amount = $rqt_red->cpbg_amnt;
        $project_id = '';
        $subproj_id = '';
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
        $notificationmsg = "CPBG Number : CPBG_" . $cpbg_id . " of Amount RS " . $request_amount . " is holded by approver :  " . $created_nm . ""; //notification msg
        saveNotice($con, $cpbg_id, "CPBG", $req_no, $url, $request_amount, $notificationmsg, $created_by, $sessionid, $approval_date);
        // All Activity Details Santosh
        $sts_dtls    = "Hold";
        $module_dtls = "finance/security/cpbg_processing/viewcpbg.php?id=" . $cpbg_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid,  $sub_sub_module, $sub_sub_module2);
        // End
        echo 1;
    }
}


if ($action == 'release') {
    $msg = $_POST['release_rf'];
    $menuid = $_POST['menu_id'];
    $apval_status = $_POST['apval_status'];
    $created_by = $_POST['created_by'];
    $cpbg_id = $_POST['cpbg_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_POST['stage_no'];
    $total_aprv_stage = getTotalapprovalstage($con, $menuid);
    $created_at = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $remark = 'Released';
    $status = 7;
    $updatestage_no = $stage_no;
    $main_table = "fin_cpbgdtls";
    $details_table = "fin_cpbg_enquiry_msgs";
    $approve = "status";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql = release_details($con, $cpbg_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);
    if ($sql) {
        $url = "finance/security/cpbg_processing/allcpbg.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `id` ='" . $cpbg_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->status;
        $created_by = $rqt_red->created_by;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $request_amount = $rqt_red->cpbg_amnt;
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
        $notificationmsg = "CPBG Number : CPBG_" . $cpbg_id . " of Amount RS " . $request_amount . " is released by approver :  " . $created_nm . ""; //notification msg
        saveNotice($con, $cpbg_id, "CPBG", $req_no, $url, $request_amount, $notificationmsg, $created_by, $sessionid, $approval_date);
        // All Activity Details Santosh
        $sts_dtls    = "Released";
        $module_dtls = "finance/security/cpbg_processing/viewcpbg.php?id=" . $cpbg_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid,  $sub_sub_module, $sub_sub_module2);
        // End
        echo 1;
    }
}

if ($action == 'recheck') {
    $msg = $_POST['recheck_rf'];
    $menuid = $_POST['menu_id'];
    $created_by = $_POST['created_by'];
    $apval_status = $_POST['apval_status'];
    $cpbg_id = $_POST['cpbg_id'];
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
    $main_table = "fin_cpbgdtls";
    $details_table = "fin_cpbg_enquiry_msgs";
    $approve = "status";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql = recheck_details($con, $cpbg_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);

    if ($sql) {
        $url = "finance/security/cpbg_processing/allcpbg.php";
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `id` ='" . $cpbg_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->status;
        $created_by = $rqt_red->created_by;
        $request_amount = $rqt_red->cpbg_amnt;
        $stage_no = $rqt_red->stage_no;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $project_id = '';
        $subproj_id = '';
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
        $notificationmsg = "CPBG Number : CPBG_" . $cpbg_id . " of Amount RS " . $request_amount . " is rechecked by approver :  " . $created_nm . " "; //notification msg
        saveNotice($con, $cpbg_id, "CPBG", $req_no, $url, $request_amount, $notificationmsg, $created_by, $sessionid, $approval_date);
        // All Activity Details Santosh
        $sts_dtls    = "Rechecked";
        $module_dtls = "finance/security/cpbg_processing/viewcpbg.php?id=" . $cpbg_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        // End
        echo 1;
    }
}
