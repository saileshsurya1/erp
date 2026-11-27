<?php
// ob_start();
// error_reporting(0);

require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once "../../../erp_reports/all_activity/function.php";
include_once('../../../approvalmatrixfunction.php');

////////////////////// Approval work  //////////////////////////////
$module          = "Finance";
$sub_module      = "Payment";
$sub_sub_module  = "PettyCash Request";
$sub_sub_module2 = " ";
$sessionid       = $_SESSION['ERP_SESS_ID'];
$lo_type         = isset($_POST['lo_type']) ? $_POST['lo_type'] : '';



if(isset($_POST['patty_pay_id'])) {
  $id                 = $_POST['patty_pay_id'];
  $sql_fetch          = mysqli_query($con,"SELECT x.* FROM fin_patty_cash_request x LEFT JOIN prj_organisation o ON x.org_id=o.id LEFT JOIN prj_project pr ON x.prj_id=pr.id LEFT JOIN prj_subproject sp ON x.subprj_id=sp.id  WHERE x.id='$id'");
  $fetch              = mysqli_fetch_object($sql_fetch);
  $organization_id    = $fetch->org_id;
  $created_by         = $fetch->created_by;
  $prj_id             = $fetch->prj_id;
  $subprj_id          = $fetch->subprj_id;
  $unique_id          = $fetch->unique_id;


  $history_fornid = "patty_pay_id";     
  $details_table  = "fin_patty_cash_request_approval";
  $group_id_nm    = "group_id";
  $where          = "$history_fornid = '$id' ORDER BY id DESC LIMIT 1";
  $group_id       = getDbResult($con, $group_id_nm, $details_table, $where);
  

  //echo $unique_id; exit();
  
  
}

if(isset($_POST['action'])) {
//    echo "<pre>"; print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
  $menuid         = getMenuById($con, $url);
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = mysqli_real_escape_string($con, $_POST['msg']);
  $id             = $_POST['patty_pay_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $approve_by     = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $ip_address     = $_SERVER['REMOTE_ADDR'];
  
  // ***********************************************
    $message           = mysqli_real_escape_string($con, $_POST['msg']);
    $id                = $_POST['patty_pay_id'];
    $sql_fetch         = mysqli_query($con,"SELECT x.* FROM fin_patty_cash_request x LEFT JOIN prj_organisation p ON x.org_id = p.id  WHERE x.id = '$id'");
    $fetch             = mysqli_fetch_object($sql_fetch);
    $menuid            = $_POST['menu_id'];// provide menu id
    $stageno           = $_POST['stageno'];
    $status            = $_POST['status'];
    $requestbyid       = $fetch->created_by;
    $deptid            = getdeptid($con, $requestbyid); //department id
    $histrytable       = "fin_patty_cash_request_approval"; //- history table 
    $history_fornid    = "patty_pay_id";
    $histry_apvlid     = "act_prsn"; //= history table approve_status by id
    $histry_act_status = 'appr_status'; //= history table where approve_status status store
    $histry_remrk      = "stage_remark"; //history table 
    $stagenocol        = "stage_no"; //- history table stage no

    $main_table     = "patty_pay_id";
    $details_table  = "fin_patty_cash_request_approval";
    $approve        = "appr_status";
    $refidcol       = "patty_pay_id"; // parent id coulmn name in approval details table
    $approvercol    = "act_prsn";// approved by column name in approval details table
    $rate           = $fetch->req_amount;
    $project_id     = $fetch->prj_id;
    $subproj_id     = $fetch->subprj_id;
    

    $resultdatas   = getapprovaldetails($con,$menuid,$stageno,$rate,$id,$status,$details_table,$refidcol,$approvercol, $approve, $project_id, $subproj_id, $deptid, $requestbyid , $organization_id, $stagenocol, $group_id_nm, $group_id);

    // print_r($resultdatas);
    // exit();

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
     /******************************************************** */
    //Step 1: Check current status to prevent multiple submission

    if (in_array($fetch->patty_pay_appr_status, ['1','6','3','4'])) {
        throw new Exception('Unable to process your request! Multiple submission not allowed.');
    }

    $timeLimit = date("Y-m-d H:i:s", strtotime("-10 minutes"));

    $checkHistory = mysqli_query($con, "SELECT id FROM $details_table  WHERE $refidcol = '$id' AND appr_status = '$apstatus' AND $stagenocol = '$apprvstageno' AND $approvercol = '$sessionid' AND act_time >= '$timeLimit' LIMIT 1");

    if (mysqli_num_rows($checkHistory) > 0) {
        throw new Exception("Duplicate approval within 10 minutes not allowed.");
    }
   /********************************************************/
    $appupd = mysqli_query($con, "UPDATE `fin_patty_cash_request` SET `patty_pay_appr_status` = '$nstatus', `patty_pay_approve_by` = '$sessionid', `patty_pay_stageno`='$custage' WHERE `id` ='$id'");
    $sql   = mysqli_query($con, "INSERT INTO `fin_patty_cash_request_approval`(`patty_pay_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`group_id`) VALUES ('$id','$sessionid','$apstatus','$apprvstageno','$message','$remark','$approval_date','$ip_address','$group_id_app_value')");

    $appupd          = 1;
    $check_stage_no1 = mysqli_query($con, "SELECT * FROM fin_patty_cash_request WHERE id = '$id'");
    $stage_no_res1   = mysqli_fetch_object($check_stage_no1);
    $app_status      = $stage_no_res1->patty_pay_appr_status;


    if ($appupd) {
      if ($nstatus ==1) {

          // // Set inprocess amount to 0 when approved
          // $updateInprocessQuery = "UPDATE fin_patty_cash_request SET inprocess_amount = 0 WHERE id = '$id'";
          // mysqli_query($con, $updateInprocessQuery);

          $sessionid   = $_SESSION['ERP_SESS_ID'];
          $eqcr        = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr       = mysqli_query($con, $eqcr);
          $egqcr       = mysqli_fetch_object($efqcr);
          $created_by  = $egqcr->fullname;
          $employeeid  = $stage_no_res1->created_by;
          $last_id     = $stage_no_res1->id;
          
          
          $notificationmsg = "Petty Cash Request  Upload For (Unique Id: ".$unique_id.") is Approved  By ".$_SESSION['ERP_SESS_FULLNAME'] ;
          saveNotice($con, $last_id,"Petty Cash Account  rate List", '', "finance/payment/pattycash/pattycash_payment_list.php?lo_type=$lo_type", '', $notificationmsg, $employeeid, $sessionid, $approval_date);

          $sts_dtls    = "Final Approval"; 
          $module_dtls = "finance/payment/pattycash/patty_payment_view.php?id=" . $id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

          
      } else {

          $sessionid = $_SESSION['ERP_SESS_ID'];
          $url       = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
          $menuid    = getMenuById($con, $url);
          $sessionid =  $stage_no_res1->created_by;
          $deptid    = getdeptid($con,$sessionid);
          $menuid    = getMenuById($con,$url);
          $status    = $stage_no_res1->patty_pay_appr_status;
          $stage_no  = $stage_no_res1->patty_pay_stageno;
          $table     = "fin_patty_cash_request_approval";
          $fieldname = "patty_pay_id";
          $refid     = $id;
          $refcolmn  = "appr_status";
          $getfield  = "stage_remark";
          $approver_array  = array();
          $project_id      = '';
          $subproj_id      = '';
          $request_amount  = $fetch->req_amount;
          $hstg_nm         = "stage_no";
          $dtlsapprovercol = "act_prsn";

          $action_button_show = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
            
          $last_id    = $stage_no_res1->id;
          $eqcr       = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr      = mysqli_query($con, $eqcr);
          $egqcr      = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;

          $notificationmsg = "Petty Cash Request  Upload For (Unique Id: ".$unique_id.") is Approved  By ".$_SESSION['ERP_SESS_FULLNAME'] ." is pending for Next stage approval on your side.";
          saveNotice($con, $last_id,"Petty Cash Request  rate List", '', "finance/payment/pattycash/pattycash_payment_list.php?lo_type=$lo_type", '', $notificationmsg, $action_button_show, $sessionid, $approval_date);

          $sts_dtls    = "Approved"; 
          $module_dtls = "finance/payment/pattycash/patty_payment_view.php?id=" . $id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

      }

      echo "APPROVED"; 
      exit();
    }else {
      echo "FAILED"; 
      exit();
    }
}


if(isset($_POST['actionrecheck'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
  $menuid         = getMenuById($con, $url);
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con, $_POST['msg']);
  $id             = $_POST['patty_pay_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $approve_by     = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM fin_patty_cash_request WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->patty_pay_stageno;
  $creator        = $stage_no_res->created_by;
  $eqcr           = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr          = mysqli_query($con, $eqcr);
  $egqcr          = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `fin_patty_cash_request` SET  `patty_pay_appr_status`='3' ,`patty_pay_approve_by` = '$approve_by' WHERE id = '$id'");
  
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sql        = mysqli_query($con, "INSERT INTO `fin_patty_cash_request_approval`(`patty_pay_id`, `act_prsn`,`appr_status`, `stage_no`, `msg`,`act_time`,`ip_add`, `stage_remark`,`group_id`) VALUES ('$id','$approve_by','3','$stageNo','$message','$approval_date','$ip_address','Recheck','$group_id')");
  
  if($sql) {
    $locdetails      = mysqli_query($con, "SELECT * FROM `fin_patty_cash_request_approval` WHERE `patty_pay_id` = '".$id."'");
    $final_req       = mysqli_fetch_object($locdetails);
    $last_id         = $final_req->id;
    $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr           = mysqli_query($con, $eqcr);
    $egqcr           = mysqli_fetch_object($efqcr);
    $created_by      = $egqcr->fullname;
    $empdetails      = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
    $empdtls         = mysqli_fetch_object($empdetails);
    $empname         = $empdtls->fullname;//Action Done by this person
    $requestbydtls   = mysqli_query($con, "SELECT * FROM `fin_patty_cash_request` WHERE `id` = '".$id."'");
    $requestby       = mysqli_fetch_object($requestbydtls);
    $requestbyid     = $requestby->created_by;//created by this person
    $notificationmsg = "Petty Cash Request  Upload For (Unique Id: ".$unique_id.") is Rechecked  By ".$_SESSION['ERP_SESS_FULLNAME'] ; //notification msg
    saveNotice($con, $last_id,"Petty Cash Request  rate List", '', "finance/payment/pattycash/pattycash_payment_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    $sts_dtls    = "Recheck"; 
    $module_dtls = "finance/payment/pattycash/patty_payment_view.php?id=" . $id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);


    echo "RECHECKED"; 
    exit();
  }else {
    echo "FAILED";
    exit();
  }
}


if(isset($_POST['actioncancel'])) {
  // echo "<pre>";print_r($_POST); exit;
  $ip_address      = $_SERVER['REMOTE_ADDR']; //-ip address
  $sessionid       = $_SESSION['ERP_SESS_ID']; 
  $url             = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
  $menuid          = getMenuById($con, $url);
  $menuid          = getMenuById($con,$url);// provide menu id
  $message         = mysqli_real_escape_string($con, $_POST['msg']);
  $id              = $_POST['patty_pay_id']; 
  $approval_date   = date("Y-m-d H:i:s");
  $approve_by      = $_SESSION['ERP_SESS_ID'];
  $check_stage_no  = mysqli_query($con, "SELECT * FROM fin_patty_cash_request WHERE id = '$id'");
  $stage_no_res    = mysqli_fetch_object($check_stage_no);
  $stageNo         = $stage_no_res->patty_pay_stageno; 
  $creator         = $stage_no_res->created_by;
  $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr           = mysqli_query($con, $eqcr);
  $egqcr           = mysqli_fetch_object($efqcr);
  $update_stage_no = mysqli_query($con, "UPDATE `fin_patty_cash_request` SET  `patty_pay_appr_status`='6',`patty_pay_approve_by` = '$approve_by' WHERE id = '$id'");
 
  $sql = mysqli_query($con, "INSERT INTO `fin_patty_cash_request_approval`(`patty_pay_id`, `act_prsn`,`appr_status`, `stage_no`, `msg`,`act_time`,`ip_add`, `stage_remark`,`group_id`) VALUES ('$id','$approve_by','6','$stageNo','$message','$approval_date','$ip_address','Reject','$group_id')");

  
  
  if($sql) {
    $locdetails    = mysqli_query($con, "SELECT * FROM `fin_patty_cash_request_approval` WHERE `patty_pay_id` = '".$id."'");
    $final_req     = mysqli_fetch_object($locdetails);
    $last_id       = $final_req->id; 
    $eqcr          = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr         = mysqli_query($con, $eqcr);
    $egqcr         = mysqli_fetch_object($efqcr);
    $created_by    = $egqcr->fullname;
    $empdetails    = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
    $empdtls       = mysqli_fetch_object($empdetails);
    $empname       = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_patty_cash_request` WHERE `id` = '".$id."'");
    $requestby     = mysqli_fetch_object($requestbydtls);
    $requestbyid   = $requestby->created_by;//created by this person

    $notificationmsg = "Petty Cash Request Upload For (Unique Id: ".$unique_id.") is Rejected  By ".$_SESSION['ERP_SESS_FULLNAME'] ;
    saveNotice($con, $last_id,"Petty Cash Request rate List", '', "finance/payment/pattycash/pattycash_payment_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    $sts_dtls    = "Reject"; 
    $module_dtls = "finance/payment/pattycash/patty_payment_view.php?id=" . $id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);


     echo "CANCELLED"; 
     exit();
  } else {
    echo "FAILED";
    exit();
  }
}




if(isset($_POST['actionhold'])) {
  //echo "<pre>";print_r($_POST); exit;
  $ip_address     = $_SERVER['REMOTE_ADDR']; //-ip address
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con, $_POST['msg']);
  $id             = $_POST['patty_pay_id'];
  $hold_days      = intval($_POST['hold_days']);
  $approval_date  = date("Y-m-d H:i:s");
  $approve_by     = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM fin_patty_cash_request WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->patty_pay_stageno;
  $creator        = $stage_no_res->created_by;
  $eqcr           = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr          = mysqli_query($con, $eqcr);
  $egqcr          = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `fin_patty_cash_request` SET  `patty_pay_appr_status`='4' ,`patty_pay_approve_by` = '$approve_by' WHERE id = '$id'");
  $sql    = mysqli_query($con, "INSERT INTO `fin_patty_cash_request_approval`(`patty_pay_id`, `act_prsn`,`appr_status`, `stage_no`, `msg`,`act_time`,`ip_add`, `stage_remark`,`hold_days`,`group_id`) VALUES ('$id','$approve_by','4','$stageNo','$message','$approval_date','$ip_address','Hold','$hold_days','$group_id')");


  if($sql) {
    $sessionid       = $_SESSION['ERP_SESS_ID'];
    $locdetails      = mysqli_query($con, "SELECT * FROM `fin_patty_cash_request_approval` WHERE `patty_pay_id` = '".$id."' AND `appr_status` = '4'");
    $final_req       = mysqli_fetch_object($locdetails);
    $last_id         = $final_req->id; 
    $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr           = mysqli_query($con, $eqcr);
    $egqcr           = mysqli_fetch_object($efqcr);
    $created_by      = $egqcr->fullname;
    $empdetails      = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
    $empdtls         = mysqli_fetch_object($empdetails);
    $empname         = $empdtls->fullname;//Action Done by this person
    $requestbydtls   = mysqli_query($con, "SELECT * FROM `fin_patty_cash_request` WHERE `id` = '".$id."'");
    $requestby       = mysqli_fetch_object($requestbydtls);
    $requestbyid     = $requestby->created_by;//created by this person
    $notificationmsg = "Petty Cash Request For (Unique Id: ".$unique_id.") is Hold By ".$_SESSION['ERP_SESS_FULLNAME'] ; //notification msg
    saveNotice($con, $last_id,"Petty Cash Request rate List", '', "finance/payment/pattycash/pattycash_payment_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    $sts_dtls    = "Hold"; 
    $module_dtls = "finance/payment/pattycash/patty_payment_view.php?id=" . $id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

     
     echo "Hold"; 
     exit();
  } else {
    echo "FAILED";
    exit();
  }
}    

if (isset($_POST['actionrelease'])) {
    $ip_address     = $_SERVER['REMOTE_ADDR'];
    $sessionid      = $_SESSION['ERP_SESS_ID'];
    $url            = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
    $menuid         = getMenuById($con, $url); // provide menu id
    $message        = mysqli_real_escape_string($con, $_POST['msg']);
    $id             = $_POST['patty_pay_id'];
    $approval_date  = date("Y-m-d  H:i:s");
    $approve_by     = $_SESSION['ERP_SESS_ID'];
    $check_stage_no = mysqli_query($con, "SELECT * FROM fin_patty_cash_request WHERE id = '$id'");
    $stage_no_res   = mysqli_fetch_object($check_stage_no);
    $stageNo        = $stage_no_res->patty_pay_stageno;
    $creator        = $stage_no_res->created_by;
    $eqcr           = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
    $efqcr          = mysqli_query($con, $eqcr);
    $egqcr          = mysqli_fetch_object($efqcr);

    if($stageNo ==0){
      $nstatus =0;
    }else{
      $nstatus =2;
    }


    $update_stage_no = mysqli_query($con, "UPDATE `fin_patty_cash_request`SET `patty_pay_appr_status`='$nstatus', `patty_pay_approve_by`='$approve_by' WHERE id='$id'");
    
    mysqli_query($con, "UPDATE `fin_patty_cash_request_approval` SET appr_status='96' WHERE patty_pay_id='$id' AND appr_status = 4");

    // Insert approval history with status 95 (Release action)
    $sql = mysqli_query($con, "INSERT INTO `fin_patty_cash_request_approval`
        (`patty_pay_id`, `act_prsn`, `appr_status`, `stage_no`, `msg`, `act_time`, `ip_add`, `stage_remark`,`group_id`)
        VALUES ('$id','$approve_by','95','$stageNo','$message','$approval_date','$ip_address','Released','$group_id')");

    if ($sql) {
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $locdetails      = mysqli_query($con, "SELECT * FROM `fin_patty_cash_request_approval` WHERE `patty_pay_id` = '".$id."' AND `appr_status` = '4'");
        $final_req       = mysqli_fetch_object($locdetails);
        $last_id         = $final_req->id; 
        $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr           = mysqli_query($con, $eqcr);
        $egqcr           = mysqli_fetch_object($efqcr);
        $created_by      = $egqcr->fullname;
        $empdetails      = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
        $empdtls         = mysqli_fetch_object($empdetails);
        $empname         = $empdtls->fullname;//Action Done by this person
        $requestbydtls   = mysqli_query($con, "SELECT * FROM `fin_patty_cash_request` WHERE `id` = '".$id."'");
        $requestby       = mysqli_fetch_object($requestbydtls);
        $requestbyid     = $requestby->created_by;
        $notificationmsg = "Petty Cash Request Upload For (Unique Id: ".$unique_id.") is Released by ".$_SESSION['ERP_SESS_FULLNAME'] ; //notification msg
        saveNotice($con, $last_id,"Petty Cash Request rate List", '', "finance/payment/pattycash/pattycash_payment_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

        $sts_dtls    = "Released"; 
        $module_dtls = "finance/payment/pattycash/patty_payment_view.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

   
      echo "Release"; 
      exit();
    }else {
      echo "FAILED";
      exit();
    }
    
}

?>
