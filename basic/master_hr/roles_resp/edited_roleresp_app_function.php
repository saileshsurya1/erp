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
  $url            = 'master_hr/roles_resp/pending_roles_resp.php?lo_type=pending';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = $_POST['msg'];
  $unique        = $_POST['unique'];
  $edit_id        = $_POST['edit_id'];
  $id             = $_POST['role_id']; 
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
     $updstat = mysqli_query($con, "UPDATE `hr_emp_role_editted` SET `stage` = '11',`app_status`='1',`action_by` = '$action_by' WHERE `id`='$id'");

      $update_status_child = mysqli_query($con, "UPDATE `hr_emp_role_details` SET  `app_status`='1' WHERE unique_id = '$unique' AND edit_id ='$edit_id'");

     $sql = mysqli_query($con, "INSERT INTO `hr_emp_role_history`(`role_edited`,`unique_id`,`edit_id`, `action_by`,`app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`,`ip_add`) VALUES ('$id','$unique','$edit_id','$action_by','1','0','$message','$stage_remarks','$approval_date','$ip_address')");

     $fetchchk = mysqli_query($con, "SELECT prj_id,sub_prj,org_id,bu_name,edit_id,action_by FROM `hr_emp_role_editted` WHERE unique_id = '$unique' AND edit_id ='$edit_id' AND app_status =1");
      $upfetch = mysqli_fetch_object($fetchchk);
      $prj =$upfetch->prj_id;
      $sub_prj =$upfetch->sub_prj;
      $org =$upfetch->org_id;
      $bu_unit =$upfetch->bu_name;
      $act_by=$upfetch->action_by;

     $sql_update = mysqli_query($con,"UPDATE hr_emp_role SET prj_id = '$prj',sub_prj = '$sub_prj',org_id = '$org',bu_name = '$bu_unit',edit_id ='$edit_id',action_by ='$act_by' WHERE unique_id = '$unique'");

  }else{
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $payreq_status = 2;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $updstat = mysqli_query($con, "UPDATE `hr_emp_role_editted` SET  `stage`= '".$newstage."', `app_status`='2',`action_by` = '$action_by' WHERE `id`='$id'");
         
    $sql = mysqli_query($con, "INSERT INTO `hr_emp_role_history`(`role_edited`,`unique_id`,`edit_id`, `action_by`,`app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`,`ip_add`) VALUES ('$id','$unique','$edit_id','$action_by','1','$newstage','$message','$stage_remarks','$approval_date','$ip_address')");

  }
  if($updstat){
    $vendordetails = mysqli_query($con, "SELECT * FROM `hr_emp_role_editted` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($vendordetails);
      if($final_req->app_status == 1){
          $sessionid = $_SESSION['ERP_SESS_ID'];
          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr = mysqli_query($con, $eqcr);
          $egqcr = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;
          $employeeid = $final_req->created_by;
         $last_id = $final_req->id;
         $notificationmsg = " Roles AND Responsibility  Request" .$unique."is Approved By ".$_SESSION['ERP_SESS_FULLNAME'];
        saveNotice($con, $last_id,"Roles AND Responsibility list", '', "master_hr/roles_resp/user_edited_roles_resp.php?lo_type=user_approve", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
      }elseif($final_req->app_status == 2){
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $url = 'master_hr/roles_resp/pending_roles_resp.php?lo_type=pending';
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
        $notificationmsg = " Roles AND Responsibility".$unique."is Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
       saveNotice($con, $last_id,"Roles AND Responsibility list", '', "master_hr/roles_resp/pending_edited_roles_resp.php?lo_type=pending", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
    }
  }
}

if(isset($_POST['actionrecheck'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'master_hr/roles_resp/pending_roles_resp.php?lo_type=pending';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['role_id']; 
  $unique        = $_POST['unique'];
  $edit_id        = $_POST['edit_id'];
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_emp_role_editted WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `hr_emp_role_editted` SET  `app_status`='3' ,`action_by` = '$action_by' WHERE id = '$id'");
  
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sql = mysqli_query($con, "INSERT INTO `hr_emp_role_history`(`role_edited`,`unique_id`,`edit_id`, `action_by`,`app_status`, `stage_no`, `msg`,`created_on`,`ip_add`, `stage_remark`) VALUES ('$id','$unique','$edit_id','$action_by','3','$stageNo','$message','$approval_date','$ip_address','Rechecked')");
  
  if($sql) {
    $locdetails = mysqli_query($con, "SELECT * FROM `hr_emp_role_history` WHERE `role_edited` = '".$id."'");
    $final_req = mysqli_fetch_object($locdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->action_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_emp_role_editted` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $notificationmsg = " Roles AND Responsibility ".$unique."is rechecked  by :  " . $created_by ; //notification msg
    saveNotice($con, $last_id,"Roles AND Responsibility list", '', "master_hr/roles_resp/user_edited_roles_resp.php?lo_type=user_recheck", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    } 
}




if(isset($_POST['actioncancel'])) {
  // echo "<pre>";print_r($_POST); exit;
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'master_hr/roles_resp/pending_roles_resp.php?lo_type=pending';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['role_id']; 
  $unique        = $_POST['unique'];
  $edit_id        = $_POST['edit_id'];
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_emp_role_editted WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage; 
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $update_stage_no = mysqli_query($con, "UPDATE `hr_emp_role_editted` SET  `app_status`='6' ,`action_by` = '$action_by' WHERE id = '$id'");

  $update_status_child = mysqli_query($con, "UPDATE `hr_emp_role_details` SET  `app_status`='6' WHERE unique_id = '$unique' AND edit_id ='$edit_id'");

  $sql = mysqli_query($con, "INSERT INTO `hr_emp_role_history`(`role_edited`,`unique_id`,`edit_id`, `action_by`, `app_status`, `stage_no`, `msg`,`created_on`,`ip_add`, `stage_remark`) VALUES ('$id','$unique','$edit_id','$action_by','6','$stageNo','$message','$approval_date','$ip_address','Rejected')");
  
  if($sql) {
    $locdetails = mysqli_query($con, "SELECT * FROM `hr_emp_role_history` WHERE `role_edited` = '".$id."'");
    $final_req = mysqli_fetch_object($locdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->action_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_emp_role_editted` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person

    $notificationmsg = "Roles AND Responsibility".$unique." is cancelled by :  " . $created_by ; //notification msg
    saveNotice($con, $last_id,"Roles AND Responsibility list", '', "master_hr/roles_resp/user_edited_roles_resp.php?lo_type=user_reject", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    } 
}




if(isset($_POST['actionhold'])) {
  //echo "<pre>";print_r($_POST); exit;
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'master_hr/roles_resp/pending_roles_resp.php?lo_type=pending';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['role_id'];
  $unique        = $_POST['unique'];
  $edit_id        = $_POST['edit_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_emp_role_editted WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `hr_emp_role_editted` SET  `app_status`='4' ,`action_by` = '$action_by' WHERE id = '$id'");

  
  $sql = mysqli_query($con, "INSERT INTO `hr_emp_role_history`(`role_edited`,`unique_id`,`edit_id`, `action_by`, `app_status`, `stage_no`, `msg`,`created_on`,`ip_add`, `stage_remark`) VALUES ('$id','$unique','$edit_id','$action_by','4','$stageNo','$message','$approval_date','$ip_address','Hold')");


  
  if($sql) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $locdetails = mysqli_query($con, "SELECT * FROM `hr_emp_role_history` WHERE `role_edited` = '".$id."' AND `app_status` = '4'");
    $final_req = mysqli_fetch_object($locdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->action_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_emp_role_editted` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $notificationmsg = "Roles AND Responsibility".$unique." is hold by :  " . $created_by ; //notification msg
    saveNotice($con, $last_id,"Roles AND Responsibility list", '', "master_hr/roles_resp/user_edited_roles_resp.php?lo_type=user_hold", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
     
    } 
}                 

?>
