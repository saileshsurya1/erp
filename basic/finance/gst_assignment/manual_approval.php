<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include_once "../../erp_reports/all_activity/function.php";
include_once('../../approvalmatrixfunction.php');

////////////////////// Approval work  //////////////////////////////
$module          = "Finance";
$sub_module      = "Gst Input Output Upload";
$sub_sub_module  = "N/A";
$sub_sub_module2 = "N/A";
$sessionid       = $_SESSION['ERP_SESS_ID'];
$lo_type         = isset($_POST['lo_type']) ? $_POST['lo_type'] : '';



if(isset($_POST['gst_manual_id'])) {
  $id              = $_POST['gst_manual_id'];
  $sql_fetch       = mysqli_query($con,"SELECT x.*, x.id as gst_manual_id  FROM fin_manual_erpgst x WHERE x.id = '$id'");
  $fetch           = mysqli_fetch_object($sql_fetch);
  $project_id      = $fetch->project_id;
  $subproj_id      = $fetch->subproject_id;
  $organization_id = $fetch->org_id;
  $req_no          = $fetch->req_no;

}

if(isset($_POST['action'])) {
  mysqli_begin_transaction($con); 
    try {
      $sessionid      = $_SESSION['ERP_SESS_ID']; 
      $url            = "finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
      $menuid         = $_POST['menu_id'];// provide menu id
      $message        = mysqli_real_escape_string($con, $_POST['msg']);
      $id             = $_POST['gst_manual_id']; 
      $approval_date  = date("Y-m-d H:i:s");
      $approve_by     = $_SESSION['ERP_SESS_ID'];
      $stageno        = $_POST['stageno'];
      $ip_address     = $_SERVER['REMOTE_ADDR'];
     // ***********************************************
      $message        = mysqli_real_escape_string($con, $_POST['msg']);
      $id             = $_POST['gst_manual_id'];

      $sql_fetch = mysqli_query($con,"SELECT x.*, o.organisation FROM fin_manual_erpgst x LEFT JOIN prj_organisation o ON x.org_id = o.id  WHERE x.id = '$id'");
      $fetch     = mysqli_fetch_object($sql_fetch);

      $menuid            = $_POST['menu_id'];// provide menu id
      $stageno           = $_POST['stageno'];
      $status            = $_POST['status'];
      $requestbyid       = $fetch->created_by;
      $deptid            = getdeptid($con, $requestbyid); //department id
      $histrytable       = "fin_manual_erpgst_histry"; //- history table 
      $history_fornid    = "gst_manual_id";
      $histry_apvlid     = "act_prsn"; //= history table approve_status by id
      $histry_act_status = 'appr_status'; //= history table where approve_status status store
      $histry_remrk      = "stage_remark"; //history table 
      $stagenocol        = "stage_no"; //- history table stage no
      $main_table        = "gst_manual_id";
      $details_table     = "fin_manual_erpgst_histry";
      $approve           = "appr_status";
      $refidcol          = "gst_manual_id"; // parent id coulmn name in approval details table
      $approvercol       = "act_prsn";// approved by column name in approval details table
      $rate              = '';
      $project_id        = $fetch->project_id;
      $subproj_id        = $fetch->subproject_id;
      
      $group_id_nm       = "group_id";
      $where             = "$history_fornid = '$id' ORDER BY id DESC LIMIT 1";
      $group_id          = getDbResult($con, $group_id_nm, $histrytable, $where);

      $resultdatas      = getapprovaldetails($con,$menuid,$stageno,$rate,$id,$status,$details_table,$refidcol,$approvercol, $approve, $project_id, $subproj_id, $deptid, $requestbyid , $organization_id, $stagenocol,  $group_id_nm, $group_id);

      // print_r($resultdatas);
      $nstatus      = $resultdatas[0];//status  for main table 
      $custage      = $resultdatas[1];// stage no for main table 
      $apstatus     = $resultdatas[2];//status for history table
      $remark       = $resultdatas[3];//remark for history table
      $apprvstageno = $resultdatas[4];//stage no for history table
      $group_id_app_value = $resultdatas[5];//stage no for history table
      
      if($stageno ==0 && $status == 4){
        $nstatus =0;
      }else if($stageno !=0 && $status == 4){
        $nstatus =2;
      }
      //checkDuplicateAction($con, $id, $sessionid, $fetch);

        /******************************************************** */
        if (in_array($fetch->manual_gst_appr_status, ['1','6','3','4'])) {
          throw new Exception('Unable to process your request! Multiple submission not allowed.');
        }

        $timeLimit = date("Y-m-d H:i:s", strtotime("-10 minutes"));

        $checkHistory = mysqli_query($con, "SELECT id FROM $details_table  WHERE $refidcol = '$id' AND appr_status = '$apstatus' AND $stagenocol = '$apprvstageno' AND $approvercol = '$sessionid' AND act_time >= '$timeLimit' LIMIT 1");

        if (mysqli_num_rows($checkHistory) > 0) {
            throw new Exception("Duplicate approval within 10 minutes not allowed.");
        }
      /********************************************************/
   
      $appupd  = mysqli_query($con, "UPDATE `fin_manual_erpgst` SET `manual_gst_appr_status` = '$nstatus', `manual_gst_approveby` = '$sessionid', `manual_gst_stageno`='$custage' WHERE `id` ='$id'");
      
      if(!$appupd){
          throw new Exception("Update failed");
      }

      $sql    = mysqli_query($con, "INSERT INTO `fin_manual_erpgst_histry`(`gst_manual_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`group_id`) VALUES ('$id','$sessionid','$apstatus','$apprvstageno','$message','$remark','$approval_date','$ip_address','$group_id_app_value')");
      if(!$sql){
          throw new Exception("Insert failed");
      }
      $appupd           = 1;
      $check_stage_no1  = mysqli_query($con, "SELECT * FROM fin_manual_erpgst WHERE id = '$id'");
      $stage_no_res1    = mysqli_fetch_object($check_stage_no1);
      $app_status       = $stage_no_res1->manual_gst_appr_status;

        if ($appupd) {
            //-Notification --
          if ($nstatus ==1) {
              $sessionid       = $_SESSION['ERP_SESS_ID'];
              $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
              $efqcr           = mysqli_query($con, $eqcr);
              $egqcr           = mysqli_fetch_object($efqcr);
              $created_by      = $egqcr->fullname;
              $employeeid      = $stage_no_res1->created_by;
              $last_id         = $stage_no_res1->id;          
              $notificationmsg = "Gst Manual Assignment Upload For (Request Number: ".$req_no.") is Approved  By ".$_SESSION['ERP_SESS_FULLNAME'] ;
              saveNotice($con, $last_id,"Gst  Manual Assignment Upload Request", '', "finance/gst_assignment/all_gstmanual_list.php?lo_type=my", '', $notificationmsg, $employeeid, $sessionid, $approval_date);

              $sts_dtls    = "Final Approval"; 
              $module_dtls = "finance/gst_assignment/gstmanual_view.php?id=" . $id;
              storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

          } else {

              $sessionid       = $_SESSION['ERP_SESS_ID'];
              $url             = "finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
              $sessionid       =  $stage_no_res1->created_by;
              $menuid          = getMenuById($con,$url);
              $status          = $stage_no_res1->manual_gst_appr_status;
              $stage_no        = $stage_no_res1->manual_gst_stageno;
              $table           = "fin_manual_erpgst_histry";
              $fieldname       = "gst_manual_id";
              $refid           = $id;
              $refcolmn        = "appr_status";
              $getfield        = "stage_remark";
              $empid           = $stage_no_res1->created_by;
              $deptid          = getdeptid($con, $empid);
              $approver_array  = array();
              $project_id      = $project_id;
              $subproj_id      = $subproj_id;
              $request_amount  = '';
              $hstg_nm         = "stage_no";
              $dtlsapprovercol = "act_prsn";

              $group_id_nm     = "group_id";
              $where           = "$history_fornid = '$id' ORDER BY id DESC LIMIT 1";
              $group_id        = getDbResult($con, $group_id_nm, $histrytable, $where);

              $action_button_show = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
            
              
              $last_id    = $stage_no_res1->id;
              $eqcr       = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
              $efqcr      = mysqli_query($con, $eqcr);
              $egqcr      = mysqli_fetch_object($efqcr);
              $created_by = $egqcr->fullname;

              $notificationmsg = "Gst Manual Assignment Upload For (Request Number: ".$req_no.") is Approved  By ".$_SESSION['ERP_SESS_FULLNAME'] ." is pending for Next stage approval on your side.";

              saveNotice($con, $last_id,"Gst Manual Assignment Upload Request", '', "finance/gst_assignment/all_gstmanual_list.php?lo_type=$lo_type", '', $notificationmsg, $action_button_show, $sessionid, $approval_date);
              $sts_dtls    = "Approved"; 
              $module_dtls = "finance/gst_assignment/gstmanual_view.php?id=" . $id;
              storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

          }
          mysqli_commit($con);
          echo "APPROVED"; 
          exit();

        } else {
          throw new Exception("Process failed");
        }
    }catch (Exception $e) {
      mysqli_rollback($con);
      echo $e->getMessage(); 
      exit();
    }
}


if(isset($_POST['actionrecheck'])) {
  mysqli_begin_transaction($con);
  try{
    $sessionid      = $_SESSION['ERP_SESS_ID']; 
    $url            = "finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
    $menuid         = getMenuById($con,$url);// provide menu id
    $message        = mysqli_real_escape_string($con, $_POST['msg']);
    $id             = $_POST['gst_manual_id']; 
    $approval_date  = date("Y-m-d H:i:s");
    $approve_by     = $_SESSION['ERP_SESS_ID'];
    $check_stage_no = mysqli_query($con, "SELECT * FROM fin_manual_erpgst WHERE id = '$id'");
    $stage_no_res   = mysqli_fetch_object($check_stage_no);
    $stageNo        = $stage_no_res->manual_gst_stageno;
    $creator        = $stage_no_res->created_by;
    $eqcr           = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
    $efqcr          = mysqli_query($con, $eqcr);
    $egqcr          = mysqli_fetch_object($efqcr);
    //checkDuplicateAction($con, $id, $sessionid, $fetch);

    if (in_array($fetch->manual_gst_appr_status, ['1','6','3','4'])) {
      throw new Exception('Unable to process your request! Multiple submission not allowed.');
    }


    $update_stage_no = mysqli_query($con, "UPDATE `fin_manual_erpgst` SET  `manual_gst_appr_status`='3' ,`manual_gst_approveby` = '$approve_by' WHERE id = '$id'");
    if(!$update_stage_no){
        throw new Exception("Update Failed");
    }
    $ip_address      = $_SERVER['REMOTE_ADDR']; //-ip address
    $sql             = mysqli_query($con, "INSERT INTO `fin_manual_erpgst_histry`(`gst_manual_id`, `act_prsn`,`appr_status`, `stage_no`, `msg`,`act_time`,`ip_add`, `stage_remark`,`group_id`) VALUES ('$id','$approve_by','3','$stageNo','$message','$approval_date','$ip_address','Recheck','$group_id_app_value')");
    if(!$sql){
        throw new Exception("Insert Failed");
    }

    if($sql) {
    $locdetails      = mysqli_query($con, "SELECT * FROM `fin_manual_erpgst_histry` WHERE `gst_manual_id` = '".$id."'");
    $final_req       = mysqli_fetch_object($locdetails);
    $last_id         = $final_req->id;
    $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr           = mysqli_query($con, $eqcr);
    $egqcr           = mysqli_fetch_object($efqcr);
    $created_by      = $egqcr->fullname;
    $empdetails      = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
    $empdtls         = mysqli_fetch_object($empdetails);
    $empname         = $empdtls->fullname;
    $requestbydtls   = mysqli_query($con, "SELECT * FROM `fin_manual_erpgst` WHERE `id` = '".$id."'");
    $requestby       = mysqli_fetch_object($requestbydtls);
    $requestbyid     = $requestby->created_by;
    $notificationmsg = "Gst Manual Assignment Upload For (Request Number : ".$req_no.") is Rechecked  By ".$_SESSION['ERP_SESS_FULLNAME'] ; //notification msg
    saveNotice($con, $last_id,"Gst Manual Assignment Upload List", '', "finance/gst_assignment/all_gstmanual_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    $sts_dtls    = "Recheck"; 
    $module_dtls = "finance/gst_assignment/gstmanual_view.php?id=" . $id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
  
    mysqli_commit($con);
      echo "RECHECKED"; 
      exit();
    }else{
          throw new Exception("Process Failed");
    }
  }catch(Exception $e){
    mysqli_rollback($con);
    echo $e->getMessage(); 
    exit();
  }
}




if(isset($_POST['actioncancel'])) {
  mysqli_begin_transaction($con);

  try{
    $ip_address      = $_SERVER['REMOTE_ADDR']; //-ip address
    $sessionid       = $_SESSION['ERP_SESS_ID']; 
    $url             = "finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
    $menuid          = getMenuById($con,$url);// provide menu id
    $message         = mysqli_real_escape_string($con, $_POST['msg']);
    $id              = $_POST['gst_manual_id']; 
    $approval_date   = date("Y-m-d H:i:s");
    $approve_by      = $_SESSION['ERP_SESS_ID'];
    $check_stage_no  = mysqli_query($con, "SELECT * FROM fin_manual_erpgst WHERE id = '$id'");
    $stage_no_res    = mysqli_fetch_object($check_stage_no);
    $stageNo         = $stage_no_res->manual_gst_stageno; 
    $creator         = $stage_no_res->created_by;
    $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
    $efqcr           = mysqli_query($con, $eqcr);
    $egqcr           = mysqli_fetch_object($efqcr);
    //checkDuplicateAction($con, $id, $sessionid, $fetch);
   
    if (in_array($fetch->manual_gst_appr_status, ['1','6','3','4'])) {
      throw new Exception('Unable to process your request! Multiple submission not allowed.');
    }

    $update_stage_no = mysqli_query($con, "UPDATE `fin_manual_erpgst` SET  `manual_gst_appr_status`='6',`manual_gst_approveby` = '$approve_by' WHERE id = '$id'");
    if(!$update_stage_no){
        throw new Exception("Update Failed");
    }
    $sql = mysqli_query($con, "INSERT INTO `fin_manual_erpgst_histry`(`gst_manual_id`, `act_prsn`,`appr_status`, `stage_no`, `msg`,`act_time`,`ip_add`, `stage_remark`,`group_id`) VALUES ('$id','$approve_by','6','$stageNo','$message','$approval_date','$ip_address','Reject','$group_id_app_value')");
    if(!$sql){
        throw new Exception("Insert Failed");
    }
    if($sql) {
      $locdetails    = mysqli_query($con, "SELECT * FROM `fin_manual_erpgst_histry` WHERE `gst_manual_id` = '".$id."'");
      $final_req     = mysqli_fetch_object($locdetails);
      $last_id       = $final_req->id; 
      $eqcr          = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
      $efqcr         = mysqli_query($con, $eqcr);
      $egqcr         = mysqli_fetch_object($efqcr);
      $created_by    = $egqcr->fullname;
      $empdetails    = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
      $empdtls       = mysqli_fetch_object($empdetails);
      $empname       = $empdtls->fullname;//Action Done by this person
      $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_manual_erpgst` WHERE `id` = '".$id."'");
      $requestby     = mysqli_fetch_object($requestbydtls);
      $requestbyid   = $requestby->created_by;//created by this person

      $notificationmsg = "Gst Manual Assignment Upload For (Request Number: ".$req_no.") is Rejected  By ".$_SESSION['ERP_SESS_FULLNAME'] ;
      saveNotice($con, $last_id,"Gst Manual Assignment Upload List", '', "finance/gst_assignment/all_gstmanual_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

      $sts_dtls    = "Reject"; 
      $module_dtls = "finance/gst_assignment/gstmanual_view.php?id=" . $id;
      storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
      
        mysqli_commit($con);
        echo "CANCELLED";
        exit();

    }else{
        throw new Exception("Process Failed");
    }

  }catch(Exception $e){
      mysqli_rollback($con);
      echo $e->getMessage(); 
      exit();
  }
}




if(isset($_POST['actionhold'])) {
  mysqli_begin_transaction($con);
  try{
    $ip_address     = $_SERVER['REMOTE_ADDR']; //-ip address
    $sessionid      = $_SESSION['ERP_SESS_ID']; 
    $url            = "finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
    $menuid         = getMenuById($con,$url);// provide menu id
    $message        = mysqli_real_escape_string($con, $_POST['msg']);
    $id             = $_POST['gst_manual_id'];
    $hold_days      = intval($_POST['hold_days']);
    $approval_date  = date("Y-m-d H:i:s");
    $approve_by     = $_SESSION['ERP_SESS_ID'];
    $check_stage_no = mysqli_query($con, "SELECT * FROM fin_manual_erpgst WHERE id = '$id'");
    $stage_no_res   = mysqli_fetch_object($check_stage_no);
    $stageNo        = $stage_no_res->manual_gst_stageno;
    $creator        = $stage_no_res->created_by;
    $eqcr           = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
    $efqcr          = mysqli_query($con, $eqcr);
    $egqcr          = mysqli_fetch_object($efqcr);
    //checkDuplicateAction($con, $id, $sessionid, $fetch);
    
    if (in_array($fetch->manual_gst_appr_status, ['1','6','3','4'])) {
      throw new Exception('Unable to process your request! Multiple submission not allowed.');
    }

    $update_stage_no = mysqli_query($con, "UPDATE `fin_manual_erpgst` SET  `manual_gst_appr_status`='4' ,`manual_gst_approveby` = '$approve_by' WHERE id = '$id'");
    if(!$update_stage_no){
        throw new Exception("Update Failed");
    }
    $sql    = mysqli_query($con, "INSERT INTO `fin_manual_erpgst_histry`(`gst_manual_id`, `act_prsn`,`appr_status`, `stage_no`, `msg`,`act_time`,`ip_add`, `stage_remark`,`hold_days`,`group_id`) VALUES ('$id','$approve_by','4','$stageNo','$message','$approval_date','$ip_address','Hold','$hold_days','$group_id_app_value')");
    if(!$sql){
        throw new Exception("Insert Failed");
    }

    if($sql) {
      $sessionid       = $_SESSION['ERP_SESS_ID'];
      $locdetails      = mysqli_query($con, "SELECT * FROM `fin_manual_erpgst_histry` WHERE `gst_manual_id` = '".$id."' AND `appr_status` = '4'");
      $final_req       = mysqli_fetch_object($locdetails);
      $last_id         = $final_req->id; 
      $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
      $efqcr           = mysqli_query($con, $eqcr);
      $egqcr           = mysqli_fetch_object($efqcr);
      $created_by      = $egqcr->fullname;
      $empdetails      = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
      $empdtls         = mysqli_fetch_object($empdetails);
      $empname         = $empdtls->fullname;//Action Done by this person
      $requestbydtls   = mysqli_query($con, "SELECT * FROM `fin_manual_erpgst` WHERE `id` = '".$id."'");
      $requestby       = mysqli_fetch_object($requestbydtls);
      $requestbyid     = $requestby->created_by;//created by this person
      $notificationmsg = "Gst Manual Assignment Upload For (Request Number: ".$req_no.") is Hold By ".$_SESSION['ERP_SESS_FULLNAME'] ; //notification msg
      saveNotice($con, $last_id,"Gst Manual Assignment Upload List", '', "finance/gst_assignment/all_gstmanual_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

      $sts_dtls    = "Hold"; 
      $module_dtls = "finance/gst_assignment/gstmanual_view.php?id=" . $id;
      storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
      
      mysqli_commit($con);
        echo "Hold";
        exit();
    }else{
        throw new Exception("Process Failed");
    }
  }catch(Exception $e){
    mysqli_rollback($con);
    echo $e->getMessage();
    exit();
  }
}

if (isset($_POST['actionrelease'])) {
  mysqli_begin_transaction($con);
    try{
      $ip_address     = $_SERVER['REMOTE_ADDR'];
      $sessionid      = $_SESSION['ERP_SESS_ID'];
      $url            = "finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
      $menuid         = getMenuById($con, $url); // provide menu id
      $message        = mysqli_real_escape_string($con, $_POST['msg']);
      $id             = $_POST['gst_manual_id'];
      $approval_date  = date("Y-m-d  H:i:s");
      $approve_by     = $_SESSION['ERP_SESS_ID'];
      $check_stage_no = mysqli_query($con, "SELECT * FROM fin_manual_erpgst WHERE id = '$id'");
      $stage_no_res   = mysqli_fetch_object($check_stage_no);
      $stageNo        = $stage_no_res->manual_gst_stageno;
      $creator        = $stage_no_res->created_by;
      $eqcr           = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
      $efqcr          = mysqli_query($con, $eqcr);
      $egqcr          = mysqli_fetch_object($efqcr);

      if($stageNo ==0){
        $nstatus =0;
      }else{
        $nstatus =2;
      }
       //checkDuplicateAction($con, $id, $sessionid, $fetch);

    $update_stage_no = mysqli_query($con, "UPDATE `fin_manual_erpgst`SET `manual_gst_appr_status`='$nstatus', `manual_gst_approveby`='$approve_by' WHERE id='$id'");
    if(!$update_stage_no){
          throw new Exception("Update Failed");
    }
    $updateHold = mysqli_query($con, "UPDATE `fin_manual_erpgst_histry` SET appr_status='96' WHERE gst_manual_id='$id' AND appr_status = 4");
    if(!$updateHold){
      throw new Exception("Hold Update Failed");
    }
    // Insert approval history with status 95 (Release action)
      $sql = mysqli_query($con, "INSERT INTO `fin_manual_erpgst_histry`
        (`gst_manual_id`, `act_prsn`, `appr_status`, `stage_no`, `msg`, `act_time`, `ip_add`, `stage_remark`,`group_id`)
        VALUES ('$id','$approve_by','95','$stageNo','$message','$approval_date','$ip_address','Released','$group_id_app_value')");
      if(!$sql){
          throw new Exception("Insert Failed");
      }
    if ($sql) {
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $locdetails      = mysqli_query($con, "SELECT * FROM `fin_manual_erpgst_histry` WHERE `gst_manual_id` = '".$id."' AND `appr_status` = '4'");
        $final_req       = mysqli_fetch_object($locdetails);
        $last_id         = $final_req->id; 
        $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr           = mysqli_query($con, $eqcr);
        $egqcr           = mysqli_fetch_object($efqcr);
        $created_by      = $egqcr->fullname;
        $empdetails      = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
        $empdtls         = mysqli_fetch_object($empdetails);
        $empname         = $empdtls->fullname;//Action Done by this person
        $requestbydtls   = mysqli_query($con, "SELECT * FROM `fin_manual_erpgst` WHERE `id` = '".$id."'");
        $requestby       = mysqli_fetch_object($requestbydtls);
        $requestbyid     = $requestby->created_by;
        $notificationmsg = "Gst Manual Assignment Upload For (Request Number : ".$req_no.") is Released by ".$_SESSION['ERP_SESS_FULLNAME'] ; //notification msg
        saveNotice($con, $last_id,"Gst Manual Assignment Upload List", '', "finance/gst_assignment/all_gstmanual_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

        $sts_dtls    = "Released"; 
        $module_dtls = "finance/gst_assignment/gstmanual_view.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
      
      mysqli_commit($con);
        echo "Release";
        exit();
      }else{
          throw new Exception("Process Failed");
      }
    }catch(Exception $e){
      mysqli_rollback($con);
      echo $e->getMessage();
      exit();
    }
}

?>
