<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../approvalmatrixfunction.php');

          ////////////////////// Approval work for Manage Loction //////////////////////////////

if(isset($_POST['action'])) {
   // echo "<pre>"; print_r($_POST); exit;

  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'hr/leave/leave_cancel_list_all.php';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['lo_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $approval_sqry  = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
  $getapproval=mysqli_fetch_object($approval_sqry);
  $parent_id = $getapproval->id;
  $financial_status = $getapproval->financial_status;
  $cash_range = $getapproval->cash_range_req;

    if($financial_status == '0'){
       $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");
      
       $stage_count = mysqli_num_rows($approval_sqrydtls); 

       $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);
    } else if($financial_status == '1' && $cash_range == '1'){
        $amount_fatch = mysqli_query($con,"SELECT * FROM fin_all_pay_request WHERE `id`='$allpayreqid'");

        $amount_data = $getapproval=mysqli_fetch_object($amount_fatch);

        $request_amount = $amount_data->payreq_amt;

        $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");

        $stage_count = mysqli_num_rows($approval_sqrydtls); 

        $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);
    }

    $newstage = $getapproval_emp->stage_no;
    $remarksdetails = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '".$newstage."'"); 

    $stageremarks=mysqli_fetch_object($remarksdetails);

    $stage_remarks = $stageremarks->remarks;

    // if ($stage_count == 0) {
    //      $payreq_status = 1;
    // }else{
    //     $payreq_status = 2;
    // }
  if ($stage_count == '0') {
       $sessionid = $_SESSION['ERP_SESS_ID'];
       $payreq_status = 1;
       $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
     $updstat = mysqli_query($con, "UPDATE `hr_leave_cancel` SET `stage` = '11',`first_approve_status`='1',`appr_by` = '$action_by' WHERE `id`='$id'");
     $sql = mysqli_query($con, "INSERT INTO `hr_leave_cancel_history`(`lv_id`, `action_by`,`app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`,`ip_add`) VALUES ('$id','$action_by','1','0','$message','$stage_remarks','$approval_date','$ip_address')");

      $sql_date = mysqli_query($con, "SELECT unique_id, lv_app_req FROM `hr_leave_cancel` WHERE `id` = '".$id."'");
        $fetch_date = mysqli_fetch_object($sql_date);

        $cancel_dates = array();

        $sql_cl_applied = mysqli_query($con, "SELECT dated FROM hr_chk_lv_cancel WHERE unique_id='$fetch_date->unique_id'");
          while ($fetch_cl_applied = mysqli_fetch_object($sql_cl_applied)) {
              $cancel_dates[] = date('Y-m-d', strtotime($fetch_cl_applied->dated)); 
          }

        $sql_date1 = mysqli_query($con, "SELECT unique_id FROM `hr_leave_app` WHERE `req_no` = '$fetch_date->lv_app_req'");
        $fetch_date1 = mysqli_fetch_object($sql_date1);

        $sql_applied = mysqli_query($con, "SELECT dated FROM hr_chk_leave WHERE unique_id='$fetch_date1->unique_id'");
          while ($fetch_applied = mysqli_fetch_object($sql_applied)) {

              $sq_upt_cancel_status = mysqli_query($con,"UPDATE hr_chk_leave SET cancel_status='1' WHERE unique_id='$fetch_date1->unique_id' AND dated IN ('" . implode("','", $cancel_dates) . "')"); 
          }


  }else{
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $payreq_status = 2;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $updstat = mysqli_query($con, "UPDATE `hr_leave_cancel` SET  `stage` = '".$newstage."', `first_approve_status`='2' ,`appr_by` = '$action_by' WHERE `id`='$id'");
         
    $sql = mysqli_query($con, "INSERT INTO `hr_leave_cancel_history`(`lv_id`, `action_by`,`app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`,`ip_add`) VALUES ('$id','$action_by','1','$newstage','$message','$stage_remarks','$approval_date','$ip_address')");

  }
  if($updstat){
    $leave_all = mysqli_query($con, "SELECT * FROM `hr_leave_cancel` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($leave_all);
      if($final_req->first_approve_status == 1){
          $sessionid = $_SESSION['ERP_SESS_ID'];
          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr = mysqli_query($con, $eqcr);
          $egqcr = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;
          $employeeid = $final_req->created_by;
         $last_id = $final_req->id;
         $notificationmsg = " leave cancel Request ".$final_req->lv_app_req." is Approved By ".$_SESSION['ERP_SESS_FULLNAME'];
        saveNotice($con, $last_id,"leave cancel request", '', "hr/leave/leave_cnl_view.php?view_id=$last_id & req=$final_req->lv_app_req", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
      }elseif($final_req->first_approve_status == 2){
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $url = 'hr/leave/leave_cancel_list_all.php';
        $sessionid =  $final_req->created_by;
        $deptid = getdeptid($con,$sessionid);
        $menuid = getMenuById($con,$url);
        $status = $final_req->first_approve_status;
        // $employeeid = getapprover($con,$menuid,$newstage,$status);
        $employeeid = getapprover($con,$menuid,$newstage,$status,'','',$deptid,'',$sessionid);
        $last_id = $final_req->id;
        $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $created_by = $egqcr->fullname;
        $notificationmsg = "leave cancel ".$final_req->lv_app_req." is Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
       saveNotice($con, $last_id,"leave cancel request", '', "hr/leave/leave_cnl_view.php?view_id=$last_id & req=$final_req->lv_app_req", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
    }
  }
}

if(isset($_POST['actionrecheck'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'hr/leave/leave_cancel_list_all.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['lo_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_leave_cancel WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `hr_leave_cancel` SET  `first_approve_status`='3' ,`appr_by` = '$action_by' WHERE id = '$id'");
  
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sql = mysqli_query($con, "INSERT INTO `hr_leave_cancel_history`(`lv_id`, `action_by`,`app_status`, `stage_no`, `msg`,`created_on`,`ip_add`) VALUES ('$id','$action_by','3','$stageNo','$message','$approval_date','$ip_address')");
  
  if($sql) {
    $locdetails = mysqli_query($con, "SELECT * FROM `hr_leave_cancel` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($locdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->action_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_leave_cancel` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $notificationmsg = " leave cancel request ".$final_req->lv_app_req." is rechecked  by :  " . $created_by ; //notification msg
    saveNotice($con, $last_id,"leave cancel request", '', "hr/leave/leave_cnl_view.php?view_id=$last_id & req=$final_req->lv_app_req", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    } 
}




if(isset($_POST['actioncancel'])) {
  // echo "<pre>";print_r($_POST); exit;
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'hr/leave/leave_cancel_list_all.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['lo_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_leave_cancel WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage; 
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $update_stage_no = mysqli_query($con, "UPDATE `hr_leave_cancel` SET  `first_approve_status`='6' ,`appr_by` = '$action_by' WHERE id = '$id'");
  $sql = mysqli_query($con, "INSERT INTO `hr_leave_cancel_history`(`lv_id`, `action_by`, `app_status`, `stage_no`, `msg`,`created_on`,`ip_add`) VALUES ('$id','$action_by','6','$stageNo','$message','$approval_date','$ip_address')");
  
  if($sql) {
    $locdetails = mysqli_query($con, "SELECT * FROM `hr_leave_cancel` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($locdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->action_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_leave_cancel` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person

    $notificationmsg = "leave cancel request ".$final_req->lv_app_req." is cancelled by :  " . $created_by ; //notification msg
    saveNotice($con, $last_id,"leave cancel request", '', "hr/leave/leave_cnl_view.php?view_id=$last_id & req=$final_req->lv_app_req", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    } 
}




if(isset($_POST['actionhold'])) {
  //echo "<pre>";print_r($_POST); exit;
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'hr/leave/leave_cancel_list_all.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['lo_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_leave_cancel WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `hr_leave_cancel` SET  `first_approve_status`='4' ,`appr_by` = '$action_by' WHERE id = '$id'");

  
  $sql = mysqli_query($con, "INSERT INTO `hr_leave_cancel_history`(`lv_id`, `action_by`, `app_status`, `stage_no`, `msg`,`created_on`,`ip_add`) VALUES ('$id','$action_by','4','$stageNo','$message','$approval_date','$ip_address')");


  
  if($sql) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $locdetails = mysqli_query($con, "SELECT * FROM `hr_leave_cancel` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($locdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->action_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_leave_cancel` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $notificationmsg = "leave cancel request ".$final_req->lv_app_req." is hold by :  " . $created_by ; //notification msg
    saveNotice($con, $last_id,"leave cancel request", '', "hr/leave/leave_cnl_view.php?view_id=$last_id & req=$final_req->lv_app_req", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
     
    } 
}                 

?>
