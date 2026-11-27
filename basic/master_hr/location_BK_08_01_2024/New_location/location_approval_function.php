<?php
require_once('../auth.php');
require_once('../config.php');
include('../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../approvalmatrixfunction.php');


         
          ////////////////////// Approval work for Manage Loction //////////////////////////////

if(isset($_POST['action'])) {
   // echo "<pre>"; print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'master_hr/new_mngloc.php';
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
     $updstat = mysqli_query($con, "UPDATE `hr_location` SET `stage` = '11',`app_status`='1' WHERE `id`='$id'");
     $sql = mysqli_query($con, "INSERT INTO `hr_location_history`(`lo_id`, `action_by`,`app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`) VALUES ('$id','$action_by','1','0','$message','$stage_remarks','$approval_date')");


  }else{
    $payreq_status = 2;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $updstat = mysqli_query($con, "UPDATE `hr_location` SET  `stage` = '".$newstage."', `app_status`='2'WHERE `id`='$id'");
         
    $sql = mysqli_query($con, "INSERT INTO `hr_location_history`(`lo_id`, `action_by`,`app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`) VALUES ('$id','$action_by','1','$newstage','$message','$stage_remarks','$approval_date')");

  }
  if($updstat){
    $vendordetails = mysqli_query($con, "SELECT * FROM `hr_location` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($vendordetails);
      if($final_req->app_status == 1){
          $sessionid = $_SESSION['ERP_SESS_ID'];
          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr = mysqli_query($con, $eqcr);
          $egqcr = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;
          $employeeid = $final_req->created_by;
         $last_id = $final_req->id;
         $notificationmsg = " location Request Approved By ".$_SESSION['ERP_SESS_FULLNAME'];
         sendWfnotification($con,$notificationmsg,$last_id,"Manage Place",'','',$employeeid,"master_hr/new_mngloc.php",$sessionid);
      }elseif($final_req->app_status == 2){
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $url = 'master_hr/new_mngloc.php';
        $sessionid =  $final_req->created_by;
        $deptid = getdeptid($con,$sessionid);
        $menuid = getMenuById($con,$url);
        $status = $final_req->app_status;
        // $employeeid = getapprover($con,$menuid,$newstage,$status);
        $employeeid = getapprover($con,$menuid,$newstage,$status,'','',$deptid,'',$sessionid);
        $last_id = $final_req->id;
        $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $created_by = $egqcr->fullname;
        $notificationmsg = "Location Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
       sendWfnotification($con,$notificationmsg,$last_id,"Manage Place",'','',$employeeid,"master_hr/approval_mngloc.php",$sessionid);
    }
  }
}

if(isset($_POST['actionrecheck'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'master_hr/new_mngloc.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['lo_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_location WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `hr_location` SET  `app_status`='3' WHERE id = '$id'");
  
  
  $sql = mysqli_query($con, "INSERT INTO `hr_location_history`(`lo_id`, `action_by`,`app_status`, `stage_no`, `msg`,`created_on`) VALUES ('$id','$action_by','3','$stageNo','$message','$approval_date')");
  
  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_location_history` WHERE `lo_id` = '".$id."'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->action_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_location` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $notificationmsg = " Manage Place rechecked  by :  " . $created_by ; //notification msg
    sendWfnotification($con,$notificationmsg,$last_id,"Manage Place",'','',$requestbyid,"master_hr/approval_mngloc.php",$sessionid);

    } 
}




if(isset($_POST['actioncancel'])) {
  // echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'master_hr/new_mngloc.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['lo_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_location WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage; 
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $update_stage_no = mysqli_query($con, "UPDATE `hr_location` SET  `app_status`='6' WHERE id = '$id'");
  $sql = mysqli_query($con, "INSERT INTO `hr_location_history`(`lo_id`, `action_by`, `app_status`, `stage_no`, `msg`,`created_on`) VALUES ('$id','$action_by','6','$stageNo','$message','$approval_date')");
  
  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_location_history` WHERE `lo_id` = '".$id."'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->action_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_location` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person

    $notificationmsg = "Manage Place is cancelled by :  " . $created_by ; //notification msg
    sendWfnotification($con,$notificationmsg,$last_id,"Manage Place",'','',$requestbyid,"master_hr/approval_mngloc.php",$sessionid);

    } 
}




if(isset($_POST['actionhold'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'master_hr/new_mngloc.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['lo_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_location WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `hr_location` SET  `app_status`='4' WHERE id = '$id'");

  
  $sql = mysqli_query($con, "INSERT INTO `hr_location_history`(`lo_id`, `action_by`, `app_status`, `stage_no`, `msg`,`created_on`) VALUES ('$id','$action_by','4','$stageNo','$message','$approval_date')");


  
  if($sql) {
    $sessionid      = $_SESSION['ERP_SESS_ID'];
    $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_location_history` WHERE `lo_id` = '".$id."' AND `app_status` = '4'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->action_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_location` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $notificationmsg = "Manage Place is hold by :  " . $created_by ; //notification msg
    sendWfnotification($con,$notificationmsg,$last_id,"Manage Place",'','',$requestbyid,"master_hr/approval_mngloc.php",$sessionid);
     
    } 
}                 

?>
