<?php

require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once('mng_bg_count_fuction.php');
date_default_timezone_set("Asia/Calcutta");
// used for all activity report Santosh
include_once("../../erp_reports/all_activity/function.php");
$module          = "Finance";
$sub_module      = "All Security Type";
$sub_sub_module  = "BG";
$sub_sub_module2 = "BG Details";
$ip_address      = $_SERVER['REMOTE_ADDR'];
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
    $bg_id = $_POST['bg_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_POST['stage_no'];
    $created_on = date('Y-m-d H:i:s');
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $approvebg_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_dtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $approvebg_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $approve_stage_no = $getstage_details->stage_no;
        $remark = getdynamicRemarks($con, $approvebg_id, $approve_stage_no);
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
    $module_dtls = "finance/security/view_bg.php?id=" . $bg_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
    // End
    $main_table = "fin_bgdtls";
    $details_table = "fin_bg_enquiry_msgs";
    $approve = "status";
    $sql = approval_details($con, $bg_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);
    if ($sql == '1') {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "finance/security/allbg.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id` ='" . $bg_id . "'");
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
        $request_amount = $rqt_red->bg_amnt;
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
        $notificationmsg = $rqt_red->bg_bnknm . " BG Number:" . $rqt_red->bgdoc_no . "  of Amount RS " . $request_amount . "  approved by approver :  " . $created_nm . " and is pending in your side"; //notification msg
        saveNotice($con, $bg_id, "BG", $req_no, $url, $request_amount, $notificationmsg, $emp_id_dtls, $empid, $approval_date);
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
    $bg_id = $_POST['bg_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_POST['stage_no'];
    $total_aprv_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $remark = 'Reject';
    $status = 6;
    $main_table = "fin_bgdtls";
    $details_table = "fin_bg_enquiry_msgs";
    $approve = "status";
    $updatestage_no = $stage_no;
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql = approval_details($con, $bg_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);
    if ($sql) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "finance/security/allbg.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id` ='" . $bg_id . "'");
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
        $request_amount = $rqt_red->bg_amnt;
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
        $notificationmsg = $rqt_red->bg_bnknm . " BG Number:" . $rqt_red->bgdoc_no . "  of Amount RS " . $request_amount . " is rejected by approver :  " . $created_nm . " and is Solved
        in your side"; //notification msg
        saveNotice($con, $bg_id, "BG", $req_no, $url, $request_amount, $notificationmsg, $emp_id_dtls, $empid, $approval_date);
        // All Activity Details Santosh
        $sts_dtls    = "Rejected";
        $module_dtls = "finance/security/view_bg.php?id=" . $bg_id;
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
    $bg_id = $_POST['bg_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_POST['stage_no'];
    $total_aprv_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $remark = 'Hold';
    $status = 4;
    $updatestage_no = $stage_no;
    $main_table = "fin_bgdtls";
    $details_table = "fin_bg_enquiry_msgs";
    $approve = "status";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql = hold_details($con, $bg_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address);
    if ($sql) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "finance/security/allbg.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id` ='" . $bg_id . "'");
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
        $request_amount = $rqt_red->bg_amnt;
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
        $notificationmsg = $rqt_red->bg_bnknm . " BG Number:" . $rqt_red->bgdoc_no . "  of Amount RS " . $request_amount . " is holded by approver :  " . $created_nm . " and is pending in your side"; //notification msg
        saveNotice($con, $bg_id, "BG", $req_no, $url, $request_amount, $notificationmsg, $created_by, $empid, $approval_date);
        // All Activity Details Santosh
        $sts_dtls    = "Hold";
        $module_dtls = "finance/security/view_bg.php?id=" . $bg_id;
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
    $bg_id = $_POST['bg_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_POST['stage_no'];
    $total_aprv_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $remark = 'Released';
    $status = 2;
    $updatestage_no = $stage_no;
    $main_table = "fin_bgdtls";
    $details_table = "fin_bg_enquiry_msgs";
    $approve = "status";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql = release_details($con, $bg_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);
    if ($sql) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "finance/security/allbg.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id` ='" . $bg_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->status;
        $created_by = $rqt_red->created_by;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $project_id = '';
        $subproj_id = '';
        $request_amount = $rqt_red->bg_amnt;
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
        $notificationmsg = $rqt_red->bg_bnknm . " BG Number:" . $rqt_red->bgdoc_no . "  of Amount RS " . $request_amount . " is released by approver :  " . $created_nm . " and is pending in your side"; //notification msg
        saveNotice($con, $bg_id, "BG", $req_no, $url, $request_amount, $notificationmsg, $emp_id_dtls, $empid, $approval_date);
        // All Activity Details Santosh
        $sts_dtls    = "Released";
        $module_dtls = "finance/security/view_bg.php?id=" . $bg_id;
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
    $bg_id = $_POST['bg_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_POST['stage_no'];
    $total_aprv_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $remark = 'Recheck';
    $status = 3;
    $updatestage_no = 0;
    $main_table = "fin_bgdtls";
    $details_table = "fin_bg_enquiry_msgs";
    $approve = "status";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql = recheck_details($con, $bg_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);

    if ($sql) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "finance/security/allbg.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id` ='" . $bg_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $status = $rqt_red->status;
        $created_by = $rqt_red->created_by;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $project_id = '';
        $subproj_id = '';
        $request_amount = $rqt_red->bg_amnt;
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
        $notificationmsg = $rqt_red->bg_bnknm . " BG Number:" . $rqt_red->bgdoc_no . "  of Amount RS " . $request_amount . " is rechecked by approver :  " . $created_nm . " and is pending in your side"; //notification msg
        saveNotice($con, $bg_id, "BG", $req_no, $url, $request_amount, $notificationmsg, $emp_id_dtls, $empid, $approval_date);
        // All Activity Details Santosh
        $sts_dtls    = "Rechecked";
        $module_dtls = "finance/security/view_bg.php?id=" . $bg_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        // End
        echo 1;
    }
}
