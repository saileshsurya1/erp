<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once('mng_loc_count_fuction.php');
date_default_timezone_set("Asia/Calcutta");

//Rashmi's Activity Start
include('../../erp_reports/all_activity/function.php');
$module          = "Master Data";
$sub_module      = "Finance";
$sub_sub_module  = "Manage Bank";
$sub_sub_module2 = "Bank Details";
$sessionid = $_SESSION['ERP_SESS_ID'];
$ip_address = $_SERVER['REMOTE_ADDR'];
//Rashmi's Activity End
?>

<?php

    $sessionid = $_SESSION['ERP_SESS_ID'];    
    if (!empty($_POST['action'])) {
        $action = $_POST['action'];
    }
   
    if($action=='approve'){        
        // echo "<pre>"; print_r($_POST);exit;
        $msg = $_POST['approve_rf'];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];        
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $created_at = date('Y-m-d H:i:s');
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
        $main_table = "fin_bankname";
        $details_table = "fin_bank_history_details";
        $approve = "status";
        $sql=approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql == '1'){
            $url ="master_fin/manageBank/mng_bankname.php";
            $menuid = getMenuById($con, $url);      
            $rqt_dtls = mysqli_query($con,"SELECT * FROM `fin_bankname` WHERE `id` ='" .$parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            $stage_no = $rqt_red->stage_no;            
            $created_by = $rqt_red->created_by;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$created_by);
            $notificationmsg = "New Bank name approved by approver :  " . $created_nm . ""; //notification msg
            sendWfnotification($con, $notificationmsg, '', "bankname", '', '', $emp_id_dtls, "master_fin/manageBank/mng_bankname.php", '');
            //Rashmi's Activity Start
            if ($status == 1) {
                $sts_dtls = "Final Approved";
            } else {
                $sts_dtls = "Approved";
            }
            $module_dtls = "master_fin/manageBank/view_bankname.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            //Rashmi's Activity End
            echo 1;
        }else if($sql == '2'){
            echo 2;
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
        /*if ($cashstatus == '0'){
            $approval_dtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_dtls);
            $approve_stage_no = $getstage_details->stage_no; 
            $remark = 'Reject'; // Get Dynamic Remark
        }*/
        $remark = 'Reject'; 
        $status=6;
        $updatestage_no = "0";
        $main_table = "fin_bankname";
        $details_table = "fin_bank_history_details";
        $approve = "status";
        $sql=approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);        
        if($sql){

            $url ="master_fin/manageBank/mng_bankname.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT * FROM `fin_bankname` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            $stage_no = $rqt_red->stage_no;
            $created_by = $rqt_red->created_by;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$created_by);
            $notificationmsg = "Bank Name reject by approver :  " . $created_nm . ""; //notification msg
            sendWfnotification($con, $notificationmsg, '', "bankname", '', '', $emp_id_dtls, "master_fin/manageBank/mng_bankname.php", '');
            //Rashmi's Activity Start
            $sts_dtls = "Rejected";
            $module_dtls = "master_fin/manageBank/view_bankname.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            //Rashmi's Activity End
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
        $main_table = "fin_bankname";
        $details_table = "fin_bank_history_details";
        $approve = "status";
        $sql=hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date);
        if($sql){
            $url ="master_fin/manageBank/mng_bankname.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT * FROM `fin_bankname` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            $stage_no = $rqt_red->stage_no;
            $created_by = $rqt_red->created_by;
            
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$created_by);
            $notificationmsg = "Bank Name hold by approver :  " . $created_nm . ""; //notification msg
            sendWfnotification($con, $notificationmsg, '', "bankname", '', '', $emp_id_dtls, "master_fin/manageBank/mng_bankname.php", '');
            //Rashmi's Activity Start
            $sts_dtls = "Hold";
            $module_dtls = "master_fin/manageBank/view_bankname.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            //Rashmi's Activity End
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
        $main_table = "fin_bankname";
        $details_table = "fin_bank_history_details";
        $approve = "status";
        $sql=release_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="master_fin/manageBank/mng_bankname.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT * FROM `fin_bankname` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            $created_by = $rqt_red->created_by;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$created_by);
            $notificationmsg = "Bank Name release by approver :  " . $created_nm . ""; //notification msg
            sendWfnotification($con, $notificationmsg, '', "bankname", '', '', $emp_id_dtls, "master_fin/manageBank/mng_bankname.php", '');
            //Rashmi's Activity Start
            $sts_dtls = "Released";
            $module_dtls = "master_fin/manageBank/view_bankname.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            //Rashmi's Activity End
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
        $main_table = "fin_bankname";
        $details_table = "fin_bank_history_details";
        $approve = "status";
        $sql=recheck_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        
        if($sql){
            $url ="master_fin/manageBank/mng_bankname.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT * FROM `fin_bankname` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->status;
            // $stage_no = $rqt_red->stage_no
            $created_by = $rqt_red->created_by;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$created_by);
            $notificationmsg = "Bank Name recheck by approver :  " . $created_nm . ""; //notification msg
            sendWfnotification($con, $notificationmsg, '', "Bankname", '', '', $emp_id_dtls, "master_fin/manageBank/mng_bankname.php", '');
            //Rashmi's Activity Start
            $sts_dtls = "Rechecked";
            $module_dtls = "master_fin/manageBank/view_bankname.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            //Rashmi's Activity End
            echo 1;
        }
    }
?>