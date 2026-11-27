<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once('approval_supplier.php');
//Rashmi's Activity start
include_once("../../erp_reports/all_activity/function.php");
$module          = "Master Data";
$sub_module      = "General";
$sub_sub_module  = "Manage Local Supplier";
$sub_sub_module2 = "Local Supplier Details";
$ip_address      = $_SERVER['REMOTE_ADDR'];
//Rashmi's Activity end
date_default_timezone_set("Asia/Calcutta");
?>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}


if ($action == 'approve') {
    $msg = $_REQUEST['approve_rf'];
    $menuid = $_REQUEST['menu_id'];
    $apval_status = $_REQUEST['apval_status'];
    $created_by = $_REQUEST['created_by'];
    $supplier_id = $_REQUEST['supplier_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_REQUEST['stage_no'];
    $total_aprv_stage = getTotalapprovalstage($con, $menuid);
    $created_at = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;

    if ($cashstatus == '0') {
        $approval_dtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $approve_stage_no = $getstage_details->stage_no;
        $remark = getdynamicRemarks($con, $parent_id, $approve_stage_no);
    }
    if ($approve_stage_no == 0) {
        $isapprove = 1;
        $updatestage_no = $stage_no + 1;
    } else {
        $isapprove = 2;
        $updatestage_no = $approve_stage_no;
    }
    $main_table = "fin_local_supplier";
    $details_table = "fin_local_supplier_history_details";
    $approve = "isapprove";
    $sql = approval_details($con, $supplier_id, $approve, $main_table, $details_table, $isapprove, $updatestage_no, $sessionid, $msg, $remark);
    if ($sql) {
        $url = "master_fin/manage_local_supplier/mnglclsuplr.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_local_supplier` WHERE `id` ='" . $supplier_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $isapprove = $rqt_red->isapprove;
        $created_by = $rqt_red->created_by;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $isapprove, '', '', $deptid, '', $created_by);
        $notificationmsg = "New local Supplier approved by approver :  " . $created_nm . ""; //notification msg
        sendWfnotification($con, $notificationmsg, '', "Supplier", '', '', $emp_id_dtls, "finance/payapproval_supplier.php", '');
        //Rashmi's Activity start
        $sts_dtls = "Approved";
        $module_dtls = "master_fin/manage_local_supplier/viewlocalsuplr.php?id=" . $supplier_id;
        if ($isapprove == 1) {
            $sts_dtls = "Final Approved";
        }
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        //Rashmi's Activity end
        echo 1;
    }
}


if ($action == 'reject') {
    $msg = $_REQUEST['cancel_rf'];
    $menuid = $_REQUEST['menu_id'];
    $apval_status = $_REQUEST['apval_status'];
    $created_by = $_REQUEST['created_by'];
    $supplier_id = $_REQUEST['supplier_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_REQUEST['stage_no'];
    $total_aprv_stage = getTotalapprovalstage($con, $menuid);
    $created_at = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;

    if ($cashstatus == '0') {
        $approval_dtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $approve_stage_no = $getstage_details->stage_no;
        $remark = 'Reject';
    }
    $isapprove = 6;
    $main_table = "fin_local_supplier";
    $details_table = "fin_local_supplier_history_details";
    $approve = "isapprove";
    $sql = approval_details($con, $supplier_id, $approve, $main_table, $details_table, $isapprove, $updatestage_no, $sessionid, $msg, $remark);
    if ($sql) {
        $url = "master_fin/manage_local_supplier/mnglclsuplr.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_local_supplier` WHERE `id` ='" . $supplier_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $isapprove = $rqt_red->isapprove;
        $created_by = $rqt_red->created_by;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $isapprove, '', '', $deptid, '', $created_by);
        $notificationmsg = "Supplier reject by approver :  " . $created_nm . "";
        sendWfnotification($con, $notificationmsg, '', "Supplier", '', '', $emp_id_dtls, "finance/payapproval_supplier.php", '');
        //Rashmi's Activity start
        $sts_dtls = "Rejected";
        $module_dtls = "master_fin/manage_local_supplier/viewlocalsuplr.php?id=" . $supplier_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        //Rashmi's Activity end
        echo 1;
    }
}


if ($action == 'hold') {
    $msg = $_REQUEST['hold_rf'];
    $hold_days = $_REQUEST['hold_days'];
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    $menuid = $_REQUEST['menu_id'];
    $apval_status = $_REQUEST['apval_status'];
    $created_by = $_REQUEST['created_by'];
    $supplier_id = $_REQUEST['supplier_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_REQUEST['stage_no'];
    $total_aprv_stage = getTotalapprovalstage($con, $menuid);
    $created_at = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_dtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $approve_stage_no = $getstage_details->stage_no;
        $remark = 'Hold';
    }
    $isapprove = 4;
    $updatestage_no = $stage_no;
    $main_table = "fin_local_supplier";
    $details_table = "fin_local_supplier_history_details";
    $approve = "isapprove";
    $sql = hold_details($con, $supplier_id, $approve, $main_table, $details_table, $isapprove, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date);
    if ($sql) {
        $url = "master_fin/manage_local_supplier/mnglclsuplr.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_local_supplier` WHERE `id` ='" . $supplier_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $isapprove = $rqt_red->isapprove;
        $created_by = $rqt_red->created_by;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $isapprove, '', '', $deptid, '', $created_by);
        $notificationmsg = "Supplier hold by approver :  " . $created_nm . "";
        sendWfnotification($con, $notificationmsg, '', "Supplier", '', '', $emp_id_dtls, "finance/payapproval_supplier.php", '');
        //Rashmi's Activity start
        $sts_dtls = "Hold";
        $module_dtls = "master_fin/manage_local_supplier/viewlocalsuplr.php?id=" . $supplier_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        //Rashmi's Activity end
        echo 1;
    }
}



if ($action == 'release') {
    $msg = $_REQUEST['release_rf'];
    $menuid = $_REQUEST['menu_id'];
    $apval_status = $_REQUEST['apval_status'];
    $created_by = $_REQUEST['created_by'];
    $supplier_id = $_REQUEST['supplier_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_REQUEST['stage_no'];
    $total_aprv_stage = getTotalapprovalstage($con, $menuid);
    $created_at = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_dtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $approve_stage_no = $getstage_details->stage_no;
        $remark =  'Released';
    }
    $isapprove = 2;
    $updatestage_no = $stage_no;
    $main_table = "fin_local_supplier";
    $details_table = "fin_local_supplier_history_details";
    $approve = "isapprove";
    $sql = release_details($con, $supplier_id, $approve, $main_table, $details_table, $isapprove, $updatestage_no, $sessionid, $msg, $remark);
    if ($sql) {
        $url = "master_fin/manage_local_supplier/mnglclsuplr.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_local_supplier` WHERE `id` ='" . $supplier_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $isapprove = $rqt_red->isapprove;
        $created_by = $rqt_red->created_by;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $isapprove, '', '', $deptid, '', $created_by);
        $notificationmsg = "Supplier release by approver :  " . $created_nm . ""; //notification msg
        sendWfnotification($con, $notificationmsg, '', "Supplier", '', '', $emp_id_dtls, "finance/payapproval_supplier.php", '');
        //Rashmi's Activity start
        $sts_dtls = "Released";
        $module_dtls = "master_fin/manage_local_supplier/viewlocalsuplr.php?id=" . $supplier_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        //Rashmi's Activity end
        echo 1;
    }
}


if ($action == 'recheck') {
    $msg = $_REQUEST['recheck_rf'];
    $menuid = $_REQUEST['menu_id'];
    $apval_status = $_REQUEST['apval_status'];
    $created_by = $_REQUEST['created_by'];
    $supplier_id = $_REQUEST['supplier_id'];
    $dept_id = getdeptid($con, $created_by);
    $stage_no = $_REQUEST['stage_no'];
    $total_aprv_stage = getTotalapprovalstage($con, $menuid);
    $created_at = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_dtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $approve_stage_no = $getstage_details->stage_no;
        $remark = 'Recheck';
    }
    $isapprove = 3;
    $updatestage_no = 0;
    $main_table = "fin_local_supplier";
    $details_table = "fin_local_supplier_history_details";
    $approve = "isapprove";
    $sql = recheck_details($con, $supplier_id, $approve, $main_table, $details_table, $isapprove, $updatestage_no, $sessionid, $msg, $remark);
    if ($sql) {
        $url = "master_fin/manage_local_supplier/mnglclsuplr.php";
        $menuid = getMenuById($con, $url);
        $rqt_dtls = mysqli_query($con, "SELECT * FROM `fin_local_supplier` WHERE `id` ='" . $supplier_id . "'");
        $rqt_red =  mysqli_fetch_object($rqt_dtls);
        $isapprove = $rqt_red->isapprove;
        $created_by = $rqt_red->created_by;
        $deptid = getdeptid($con, $created_by);
        $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $isapprove, '', '', $deptid, '', $created_by);
        $notificationmsg = "Supplier recheck by approver :  " . $created_nm . "";
        sendWfnotification($con, $notificationmsg, '', "Supplier", '', '', $emp_id_dtls, "finance/payapproval_supplier.php", '');
        //Rashmi's Activity start
        $sts_dtls = "Rechecked";
        $module_dtls = "master_fin/manage_local_supplier/viewlocalsuplr.php?id=" . $supplier_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        //Rashmi's Activity end
        echo 1;
    }
}
?>
