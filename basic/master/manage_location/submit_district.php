<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../workflownotif.php');
    include_once('../../approvalmatrixfunction.php');
    include_once('mng_loc_count_fuction.php');
    date_default_timezone_set("Asia/Calcutta");
    include_once "../../erp_reports/all_activity/function.php";
?>

<?php
$ip_address=$_SERVER['REMOTE_ADDR'];
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $module="Project Master";
    $sub_module="District Master";
    if (!empty($_POST['action'])) {
        $action = $_POST['action'];
    }

    if($action=='approve'){
        $msg = $_POST['approve_rf'];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $total_aprv_stage = getTotalapprovalstage($con,$menuid); 
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;

        if ($cashstatus == '0'){
            $approval_dtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_dtls);
            $approve_stage_no = $getstage_details->stage_no; 
            $remark = getdynamicRemarks($con, $approveparent_id, $approve_stage_no);
        }
        if($approve_stage_no == 0){
            $status = 1;
            $updatestage_no = 11;
        }else {
            $status = 2;
            $updatestage_no = $approve_stage_no;
        }
        $main_table = "prj_district";
        $details_table = "prj_district_history_details";
        $approve = "status";
        $sql=approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="master/manage_location/mngdistrict.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT * FROM `prj_district` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            $created_by = $rqt_red->created_by;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$created_by);
            $notificationmsg = "New District approved by approver :  " . $created_nm . ""; //notification msg
            sendWfnotification($con, $notificationmsg, '', "District", '', '', $emp_id_dtls, "finance/payapproval_supplier.php", '');
             $module_dtls = "master/manage_location/view_district.php?id=" . $parent_id;
            $sts_dtls = "Approved"; // put action status details
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid);
            echo 1;
        }
    }

    if($action == 'reject'){
        $msg = $_POST['cancel_rf'];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $total_aprv_stage = getTotalapprovalstage($con,$menuid); 
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;
        $remark = 'Reject'; 
        $status=6;
        $main_table = "prj_district";
        $details_table = "prj_district_history_details";
        $approve = "status";
        $sql=approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="master/manage_location/mngdistrict.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT * FROM `prj_district` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            $created_by = $rqt_red->created_by;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$created_by);
            $notificationmsg = "District reject by approver :  " . $created_nm . ""; //notification msg
            sendWfnotification($con, $notificationmsg, '', "District", '', '', $emp_id_dtls, "finance/payapproval_supplier.php", '');
            $module_dtls = "master/manage_location/view_district.php?id=" . $parent_id;
            $sts_dtls = "Rejected"; // put action status details
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid);
            echo 1;
        }
    }

    if($action=='hold'){
        $msg = $_POST['hold_rf'];
        $hold_days = $_POST['hold_days'];
        $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $total_aprv_stage = getTotalapprovalstage($con,$menuid);
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;
    
        $remark = 'Hold';
        $status=4;
        $updatestage_no = $stage_no;
        $main_table = "prj_district";
        $details_table = "prj_district_history_details";
        $approve = "status";
        $sql=hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date);
        if($sql){
            $url ="master/manage_location/mngdistrict.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT * FROM `prj_district` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            $created_by = $rqt_red->created_by;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$created_by);
            $notificationmsg = "District hold by approver :  " . $created_nm . ""; //notification msg
            sendWfnotification($con, $notificationmsg, '', "District", '', '', $emp_id_dtls, "finance/payapproval_supplier.php", '');
            $module_dtls = "master/manage_location/view_district.php?id=" . $parent_id;
            $sts_dtls = "Hold"; // put action status details
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid);
            echo 1;
        }
    }

    if($action=='release'){
        $msg = $_POST['release_rf'];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $total_aprv_stage = getTotalapprovalstage($con,$menuid);
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;
        
        $remark = 'Released' ;
        $status=2;
        $updatestage_no = $stage_no;
        $main_table = "prj_district";
        $details_table = "prj_district_history_details";
        $approve = "status";
        $sql=release_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="master/manage_location/mngdistrict.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT * FROM `prj_district` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            $created_by = $rqt_red->created_by;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$created_by);
            $notificationmsg = "District release by approver :  " . $created_nm . ""; //notification msg
            sendWfnotification($con, $notificationmsg, '', "District", '', '', $emp_id_dtls, "finance/payapproval_supplier.php", '');
            $module_dtls = "master/manage_location/view_district.php?id=" . $parent_id;
            $sts_dtls = "Released"; // put action status details
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid);
            echo 1;
        }
    }

    if($action=='recheck'){
        $msg = $_POST['recheck_rf'];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $total_aprv_stage = getTotalapprovalstage($con,$menuid);
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;
        
        $remark = 'Recheck';
        $status=3;
        $updatestage_no = 0;
        $main_table = "prj_district";
        $details_table = "prj_district_history_details";
        $approve = "status";
        $sql=recheck_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="master/manage_location/mngdistrict.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT * FROM `prj_district` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            $created_by = $rqt_red->created_by;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$created_by);
            $notificationmsg = "District recheck by approver :  " . $created_nm . ""; //notification msg
            sendWfnotification($con, $notificationmsg, '', "District", '', '', $emp_id_dtls, "finance/payapproval_supplier.php", '');
            $module_dtls = "master/manage_location/view_district.php?id=" . $parent_id;
            $sts_dtls = "Rechecked"; // put action status details
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid);
            echo 1;
        }
    }
?>