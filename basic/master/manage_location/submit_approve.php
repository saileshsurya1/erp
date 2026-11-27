<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once('mng_loc_count_fuction.php');
include_once "../../erp_reports/all_activity/function.php";
date_default_timezone_set("Asia/Calcutta");
?>

<?php
    $ip_address=$_SERVER['REMOTE_ADDR'];
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $module="Project Master";
    $sub_module="State Master";
    if (!empty($_POST['action'])) {
        $action = $_POST['action'];
    }

    if($action=='approve'){
        $msg = $_REQUEST['approve_rf'];
        $parent_id = $_REQUEST['parent_id'];
        $apval_status = $_REQUEST['apval_status'];
        $created_by = $_REQUEST['created_by'];
        $stage_no = $_REQUEST['stage_no'];
        $url = 'master/manage_location/mngstate.php';
        $menuid = getMenuById($con, $url);
        $created_on = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $result = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='" . $parent_id . "'");
        $all_fetch = mysqli_fetch_object($result);
        $stat = $all_fetch->status;
        $stage_no = $all_fetch->stage_no;
        $request_amount = '';
        $resultdatas = getapprovaldetails($con,$menuid,$stage_no,$request_amount,$foodid,$status);
        $nstatus = $resultdatas[0];
        $custage = $resultdatas[1];
        $apstatus = $resultdatas[2];
        $remark = $resultdatas[3];
        $apprvstageno = $resultdatas[4];
        $hold_days = 0; 
        $hold_end_date = "0000-00-00";  
        $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $creatornm = $egqcr->fullname;
        $querydt = "UPDATE `prj_state` SET `status`='$nstatus',`stage_no` = '$custage' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $querydt);
        $query = "INSERT INTO `prj_state_history_details`(`parent_id`, `message`, `created_at`, `created_by`,`remark`,`stage_no`,`approve_status`,`hold_days`,`hold_end_date`) VALUES ('$parent_id','$msg','$created_on','$sessionid','$remark','$apprvstageno','$apstatus','$hold_days','$hold_end_date')";
        $sql = mysqli_query($con, $query);
          if ($sql) {
            $request = '';
            $deptid = getdeptid($con, $sessionid);
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '',$created_by);
            $notificationmsg = "New State approved by approver :  " . $creatornm . ""; //notification msg
            $req_no = $parent_id;
            $amount = '0';
             // sendWfnotification($con, $msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id)
            sendWfnotification($con, $notificationmsg,'0', "State", $req_no, $amount, $emp_id_dtls, "master/manage_location/mngstate.php?emp_type=pending",$sessionid);
            $module_dtls = "master/manage_location/view_state.php?id=" . $parent_id;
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
        $main_table = "prj_state";
        $details_table = "prj_state_history_details";
        $approve = "status";
        $sql=approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="master/manage_location/mngstate.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT * FROM `prj_state` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            $created_by = $rqt_red->created_by;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$created_by);
            $notificationmsg = "State reject by approver :  " . $created_nm . ""; //notification msg
            sendWfnotification($con, $notificationmsg,'0', "State", y'', ''_id_dtls, "master/manage_location/mngstate.php?emp_type=pending",$sessionid);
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
        $main_table = "prj_state";
        $details_table = "prj_state_history_details";
        $approve = "status";
        $sql=hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date);
        if($sql){
            $url ="master/manage_location/mngstate.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT * FROM `prj_state` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            $created_by = $rqt_red->created_by;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$created_by);
            $notificationmsg = "State hold by approver :  " . $created_nm . ""; //notification msg
            sendWfnotification($con, $notificationmsg, '', "State", '', '', $emp_id_dtls, "finance/payapproval_supplier.php", '');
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
        $main_table = "prj_state";
        $details_table = "prj_state_history_details";
        $approve = "status";
        $sql=release_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="master/manage_location/mngstate.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT * FROM `prj_state` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            $created_by = $rqt_red->created_by;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$created_by);
            $notificationmsg = "State release by approver :  " . $created_nm . ""; //notification msg
            sendWfnotification($con, $notificationmsg, '', "State", '', '', $emp_id_dtls, "finance/payapproval_supplier.php", '');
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
        $main_table = "prj_state";
        $details_table = "prj_state_history_details";
        $approve = "status";
        $sql=recheck_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="master/manage_location/mngstate.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT * FROM `prj_state` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            $created_by = $rqt_red->created_by;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$created_by);
            $notificationmsg = "State recheck by approver :  " . $created_nm . ""; //notification msg
            sendWfnotification($con, $notificationmsg, '', "State", '', '', $emp_id_dtls, "finance/payapproval_supplier.php", '');
            echo 1;
        }
    }
?>