<?php
require_once('../auth.php');
require_once('../config.php');
include('../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../approvalmatrixfunction.php');

          ////////////////////// Approval work for Manage Loction //////////////////////////////
if(isset($_POST['rfc_id'])) {
  $id  = $_POST['rfc_id'];
  $sql_fetch = mysqli_query($con,"SELECT * FROM `raise_format_control` WHERE `id`='$id'");
  $fetch=mysqli_fetch_object($sql_fetch);
  $project_id = $fetch->prj_id;
  $subproj_id = $fetch->sp_id;

  $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT mstr_type_value FROM `master_type_dtls` WHERE id = '$fetch->format_name'"));
  $fcn=$upfetch->mstr_type_value;
  $version_name = $fetch->version_name;
}

if(isset($_POST['action'])) {
   // echo "<pre>"; print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'mng_format_control/all_format_control_list.php?lo_type=pending';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = mysqli_real_escape_string($con, $_POST['msg']);
  $id             = $_POST['rfc_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $approve_by       = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $ip_address = $_SERVER['REMOTE_ADDR'];
  
  // ***********************************************
    $message        = mysqli_real_escape_string($con, $_POST['msg']);
    $id             = $_POST['rfc_id'];
    $menuid         = $_POST['menu_id'];// provide menu id
    $stageno        = $_POST['stageno'];
    $status = $_POST['status'];
    $creator = $fetch->created_by;
    $deptid = getdeptid($con, $creator); //department id
    //- status with
    $histrytable = "raise_format_control_history"; //- history table 
    $history_fornid = "rfc_id";
    //$maintbl_id = $main_id; // - main table id
    $histry_apvlid = "approve_by"; //= history table approve_status by id
    $histry_act_status = 'app_status'; //= history table where approve_status status store
    $histry_remrk = "stage_remark"; //history table 
    $stagenocol = "stage_no"; //- history table stage no

    $main_table = "raise_format_control";
    $details_table = "raise_format_control_history";
    $approve = "app_status";
    $refidcol = "rfc_id"; // parent id coulmn name in approval details table
    $approvercol ="approve_by";// approved by column name in approval details table
    $rate = '';
    $resultdatas = getapprovaldetails($con,$menuid,$stageno,$rate,$id,$status,$details_table,$refidcol,$approvercol,$approve);
    // print_r($resultdatas);
    $nstatus = $resultdatas[0];//status  for main table 
    $custage = $resultdatas[1];// stage no for main table 
    $apstatus = $resultdatas[2];//status for history table
    $remark = $resultdatas[3];//remark for history table
    $apprvstageno = $resultdatas[4];//stage no for history table
    
    if($stageno ==0 && $status == 4){
      $nstatus =0;
    }else if($stageno !=0 && $status == 4){
      $nstatus =2;
    }
    // print_r($resultdatas);
    // echo "**1**". $menuid."**2**". $stageno."**3**". $status."**4**". $prj_id."**5**". $subprj_id."**6**". $dptid."**7**". $createdby_id."**8**"; exit();
    $appupd = mysqli_query($con, "UPDATE `raise_format_control` SET `app_status` = '$nstatus', `approve_by` = '$sessionid', `stage`='$custage' WHERE `id` ='$id'");

    $sql = mysqli_query($con, "INSERT INTO `raise_format_control_history`(`rfc_id`,`approve_by`,`app_status`, `stage_no`, `dtlmsg`, `stage_remark`, `approve_date`,`ip_add`) VALUES ('$id','$sessionid','$apstatus','$apprvstageno','$message','$remark','$approval_date','$ip_address')");
    $appupd = 1;
    $check_stage_no1 = mysqli_query($con, "SELECT * FROM raise_format_control WHERE id = '$id'");
    $stage_no_res1   = mysqli_fetch_object($check_stage_no1);
    $app_status = $stage_no_res1->app_status;

    if ($appupd) {
        //-Notification --
      if ($nstatus ==1) {
          $sessionid = $_SESSION['ERP_SESS_ID'];
          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr = mysqli_query($con, $eqcr);
          $egqcr = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;
          $employeeid = $stage_no_res1->created_by;
          $last_id = $stage_no_res1->id;
          $projnm = $fetch->pname;
          $subprj_names = $fetch->spname; 
          $notificationmsg = "Format Name:- ". $fcn ."(".$version_name.") is Approved By ".$_SESSION['ERP_SESS_FULLNAME'];
          saveNotice($con, $last_id,"Format Control", '', "mng_format_control/all_format_control_list.php?lo_type=user_approve", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
      } else {

          $sessionid = $_SESSION['ERP_SESS_ID'];
          $url = 'mng_format_control/all_format_control_list.php?lo_type=pending';
          $sessionid =  $stage_no_res1->created_by;
          $deptid = getdeptid($con,$sessionid);
          $menuid = getMenuById($con,$url);
          $status = $stage_no_res1->app_status;
          $stage_no = $stage_no_res1->stage;
          $table = "raise_format_control_history";
          $fieldname = "rfc_id";
          $refid = $id;
          $refcolmn = "app_status";
          $getfield = "stage_remark";
          $empid = $stage_no_res1->created_by;
          $deptid = getdeptid($con, $empid);
          $approver_array = array();
          $project_id = $project_id;
          $subproj_id = $subproj_id;
          $request_amount ='';
          $hstg_nm = "stage_no";
          $dtlsapprovercol = "approve_by";

          $action_button_show = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol);
         
          $last_id = $stage_no_res1->id;
          $projnm = $fetch->pname;
          $subprj_names = $fetch->spname; 
          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr = mysqli_query($con, $eqcr);
          $egqcr = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;

          $notificationmsg = "Format Name:- ". $fcn ."(".$version_name.") is Approved By ".$_SESSION['ERP_SESS_FULLNAME'] ." is pending for Next stage approval on your side.";

          saveNotice($con, $last_id,"Format Control", '', "mng_format_control/all_format_control_list.php?lo_type=pending", '', $notificationmsg, $action_button_show, $sessionid, $approval_date);
      }   
    }

    // ***********************************************
}


if(isset($_POST['actionrecheck'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'mng_format_control/all_format_control_list.php?lo_type=pending';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con, $_POST['msg']);
  $id             = $_POST['rfc_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $approve_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM raise_format_control WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `raise_format_control` SET  `app_status`='3' ,`approve_by` = '$approve_by' WHERE id = '$id'");
  
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sql = mysqli_query($con, "INSERT INTO `raise_format_control_history`(`rfc_id`, `approve_by`,`app_status`, `stage_no`, `dtlmsg`,`approve_date`,`ip_add`, `stage_remark`) VALUES ('$id','$approve_by','3','$stageNo','$message','$approval_date','$ip_address','Recheck')");
  
  if($sql) {
    $locdetails = mysqli_query($con, "SELECT * FROM `raise_format_control_history` WHERE `rfc_id` = '".$id."'");
    $final_req = mysqli_fetch_object($locdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->approve_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `raise_format_control` WHERE `id` = '".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $projnm = $fetch->pname;
    $subprj_names = $fetch->spname; 
    $notificationmsg = "Format Name:- ". $fcn ."(".$version_name.") is Rechecked By ".$_SESSION['ERP_SESS_FULLNAME'];
    saveNotice($con, $last_id,"Format Control", '', "mng_format_control/all_format_control_list.php?lo_type=user_recheck", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    } 
}




if(isset($_POST['actioncancel'])) {
  // echo "<pre>";print_r($_POST); exit;
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'mng_format_control/all_format_control_list.php?lo_type=pending';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con, $_POST['msg']);
  $id             = $_POST['rfc_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $approve_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM raise_format_control WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage; 
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $update_stage_no = mysqli_query($con, "UPDATE `raise_format_control` SET  `app_status`='6' ,`approve_by` = '$approve_by' WHERE id = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `raise_format_control_history`(`rfc_id`, `approve_by`, `app_status`, `stage_no`, `dtlmsg`,`approve_date`,`ip_add`, `stage_remark`) VALUES ('$id','$approve_by','6','$stageNo','$message','$approval_date','$ip_address','Reject')");
  
  if($sql) {
    $locdetails = mysqli_query($con, "SELECT * FROM `raise_format_control_history` WHERE `rfc_id` = '".$id."'");
    $final_req = mysqli_fetch_object($locdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->approve_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `raise_format_control` WHERE `id` = '".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $projnm = $fetch->pname;
    $subprj_names = $fetch->spname; 

    $notificationmsg = "Format Name:- ". $fcn ."(".$version_name.") is Reject By ".$_SESSION['ERP_SESS_FULLNAME'];
    saveNotice($con, $last_id,"Format Control", '', "mng_format_control/all_format_control_list.php?lo_type=user_reject", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    } 
}




if(isset($_POST['actionhold'])) {
  //echo "<pre>";print_r($_POST); exit;
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'mng_format_control/all_format_control_list.php?lo_type=pending';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con, $_POST['msg']);
  $id             = $_POST['rfc_id'];
  $approval_date  = date("Y-m-d H:i:s");
  $approve_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con,"SELECT * FROM raise_format_control WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `raise_format_control` SET  `app_status`='4' ,`approve_by` = '$approve_by' WHERE id = '$id'");

  
  $sql = mysqli_query($con, "INSERT INTO `raise_format_control_history`(`rfc_id`, `approve_by`, `app_status`, `stage_no`, `dtlmsg`,`approve_date`,`ip_add`, `stage_remark`) VALUES ('$id','$approve_by','4','$stageNo','$message','$approval_date','$ip_address','Hold')");


  if($sql) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $locdetails = mysqli_query($con, "SELECT * FROM `raise_format_control_history` WHERE `rfc_id` = '".$id."' AND `app_status` = '4'");
    $final_req = mysqli_fetch_object($locdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->approve_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `raise_format_control` WHERE `id` = '".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $projnm = $fetch->pname;
    $subprj_names = $fetch->spname; 
    $notificationmsg = "Format Name:- ". $fcn ."(".$version_name.") is Hold By ".$_SESSION['ERP_SESS_FULLNAME'];
    saveNotice($con, $last_id,"Format Control", '', "mng_format_control/all_format_control_list.php?lo_type=user_hold", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
     
    } 
}                 

?>
