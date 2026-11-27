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
  $url            = 'master_hr/holidays/pending_common_holiday.php?lo_type=pending';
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
     $updstat = mysqli_query($con, "UPDATE `hr_holidays` SET `comm_stage` = '11',`comm_app_status`='1',`comm_action_by` = '$action_by' WHERE `id`='$id'");

      $check_uni = mysqli_query($con, "SELECT unique_id FROM hr_holidays WHERE id = '$id'");
      $check_uni_fetch   = mysqli_fetch_object($check_uni);
      $uni_child =$check_uni_fetch->unique_id;
     
      $update_status_child = mysqli_query($con, "UPDATE `hr_common_holidays` SET  `status`='1' WHERE unique_id = '$uni_child'");

     $sql = mysqli_query($con, "INSERT INTO `hr_common_holidays_history`(`lo_id`, `action_by`,`app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`,`ip_add`) VALUES ('$id','$action_by','1','0','$message','$stage_remarks','$approval_date','$ip_address')");


  }else{
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $payreq_status = 2;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $updstat = mysqli_query($con, "UPDATE `hr_holidays` SET  `comm_stage`= '".$newstage."', `comm_app_status`='2',`comm_action_by` = '$action_by' WHERE `id`='$id'");
         
    $sql = mysqli_query($con, "INSERT INTO `hr_common_holidays_history`(`lo_id`, `action_by`,`app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`,`ip_add`) VALUES ('$id','$action_by','1','$newstage','$message','$stage_remarks','$approval_date','$ip_address')");

  }
  if($updstat){
    $vendordetails = mysqli_query($con, "SELECT * FROM `hr_holidays` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($vendordetails);
      if($final_req->comm_app_status == 1){
          $sessionid = $_SESSION['ERP_SESS_ID'];
          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr = mysqli_query($con, $eqcr);
          $egqcr = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;
          $employeeid = $final_req->comm_created_by;
         $last_id = $final_req->id;
         $notificationmsg = " Common Holidays Request Approved By ".$_SESSION['ERP_SESS_FULLNAME'];
        saveNotice($con, $last_id,"Common Holiday list", '', "master_hr/holidays/user_common_holiday.php?lo_type=user_approve", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
      }elseif($final_req->comm_app_status == 2){
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $url = 'master_hr/holidays/pending_common_holiday.php?lo_type=pending';
        $sessionid =  $final_req->comm_created_by;
        $deptid = getdeptid($con,$sessionid);
        $menuid = getMenuById($con,$url);
        $status = $final_req->comm_app_status;
        // $employeeid = getapprover($con,$menuid,$newstage,$status);
        $employeeid = getapprover($con,$menuid,$newstage,$status,'','',$deptid,'',$sessionid);
        $last_id = $final_req->id;
        $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $created_by = $egqcr->fullname;
        $notificationmsg = " Common Holidays Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
       saveNotice($con, $last_id,"Common Holiday list", '', "master_hr/holidays/pending_common_holiday.php?lo_type=pending", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
    }
  }
}

if(isset($_POST['actionrecheck'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'master_hr/holidays/pending_common_holiday.php?lo_type=pending';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['lo_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_holidays WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->comm_stage;
  $creator         = $stage_no_res->comm_created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `hr_holidays` SET  `comm_app_status`='3' ,`comm_action_by` = '$action_by' WHERE id = '$id'");
  
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sql = mysqli_query($con, "INSERT INTO `hr_common_holidays_history`(`lo_id`, `action_by`,`app_status`, `stage_no`, `msg`,`created_on`,`ip_add`) VALUES ('$id','$action_by','3','$stageNo','$message','$approval_date','$ip_address')");
  
  if($sql) {
    $locdetails = mysqli_query($con, "SELECT * FROM `hr_common_holidays_history` WHERE `lo_id` = '".$id."'");
    $final_req = mysqli_fetch_object($locdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->action_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_holidays` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->comm_created_by;//created by this person
    $notificationmsg = " Common Holiday list rechecked  by :  " . $created_by ; //notification msg
    saveNotice($con, $last_id,"Common Holiday list", '', "master_hr/holidays/user_common_holiday.php?lo_type=user_recheck", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    } 
}




if(isset($_POST['actioncancel'])) {
  // echo "<pre>";print_r($_POST); exit;
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'master_hr/holidays/pending_common_holiday.php?lo_type=pending';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['lo_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_holidays WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->comm_stage; 
  $creator         = $stage_no_res->comm_created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $update_stage_no = mysqli_query($con, "UPDATE `hr_holidays` SET  `comm_app_status`='6' ,`comm_action_by` = '$action_by' WHERE id = '$id'");

  $uni_child =$stage_no_res->unique_id;
  $update_status_child = mysqli_query($con, "UPDATE `hr_common_holidays` SET  `status`='6' WHERE unique_id = '$uni_child'");

  $sql = mysqli_query($con, "INSERT INTO `hr_common_holidays_history`(`lo_id`, `action_by`, `app_status`, `stage_no`, `msg`,`created_on`,`ip_add`) VALUES ('$id','$action_by','6','$stageNo','$message','$approval_date','$ip_address')");
  
  if($sql) {
    $locdetails = mysqli_query($con, "SELECT * FROM `hr_common_holidays_history` WHERE `lo_id` = '".$id."'");
    $final_req = mysqli_fetch_object($locdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->action_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_holidays` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->comm_created_by;//created by this person

    $notificationmsg = "Common Holiday list is cancelled by :  " . $created_by ; //notification msg
    saveNotice($con, $last_id,"Common Holiday list", '', "master_hr/holidays/user_common_holiday.php?lo_type=user_reject", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    } 
}




if(isset($_POST['actionhold'])) {
  //echo "<pre>";print_r($_POST); exit;
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'master_hr/holidays/pending_common_holiday.php?lo_type=pending';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['lo_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_holidays WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->comm_stage;
  $creator         = $stage_no_res->comm_created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `hr_holidays` SET  `comm_app_status`='4' ,`comm_action_by` = '$action_by' WHERE id = '$id'");

  
  $sql = mysqli_query($con, "INSERT INTO `hr_common_holidays_history`(`lo_id`, `action_by`, `app_status`, `stage_no`, `msg`,`created_on`,`ip_add`) VALUES ('$id','$action_by','4','$stageNo','$message','$approval_date','$ip_address')");


  
  if($sql) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $locdetails = mysqli_query($con, "SELECT * FROM `hr_common_holidays_history` WHERE `lo_id` = '".$id."' AND `app_status` = '4'");
    $final_req = mysqli_fetch_object($locdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->action_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_holidays` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->comm_created_by;//created by this person
    $notificationmsg = "Common Holiday list is hold by :  " . $created_by ; //notification msg
    saveNotice($con, $last_id,"Common Holiday list", '', "master_hr/holidays/user_common_holiday.php?lo_type=user_hold", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
     
    } 
}                 

?>
