<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once "../../erp_reports/all_activity/function.php";
include_once('../../approvalmatrixfunction.php');

////////////////////// Approval work  //////////////////////////////
$module          = "Finance";
$sub_module      = "Pettycash Account Mapping";
$sub_sub_module  = " ";
$sub_sub_module2 = " ";
$sessionid       = $_SESSION['ERP_SESS_ID'];
$lo_type         = isset($_POST['lo_type']) ? $_POST['lo_type'] : '';



if(isset($_POST['patty_id'])) {
  $id                 = $_POST['patty_id'];
  $sql_fetch          = mysqli_query($con,"SELECT x.*,fa.acc_operator,fa.oper_nam,fa.max_limit FROM fin_patty_cash x LEFT JOIN prj_organisation o ON x.org_id=o.id LEFT JOIN prj_project pr ON x.prj_id=pr.id LEFT JOIN prj_subproject sp ON x.subprj_id=sp.id LEFT JOIN fin_patty_cash_approval fa ON fa.patty_id=x.id AND fa.id=(SELECT MAX(id) FROM fin_patty_cash_approval WHERE patty_id=x.id) WHERE x.id='$id'");
  $fetch              = mysqli_fetch_object($sql_fetch);
  $organization_id    = $fetch->org_id;
  $created_by         = $fetch->created_by;
  $prj_id             = $fetch->prj_id;
  $subprj_id          = $fetch->subprj_id;
  $acc_operator       = $fetch->acc_operator;
  $oper_nam            = $fetch->oper_nam;
  $max_limit          = $fetch->maxtransit_limit;
  $unique_id          = $fetch->unique_id;
  $no_of_times       = $fetch->no_of_times;
  //echo $unique_id; exit();
  
}

if(isset($_POST['action'])) {
//    echo "<pre>"; print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
  $menuid         = getMenuById($con, $url);
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = mysqli_real_escape_string($con, $_POST['msg']);
  $id             = $_POST['patty_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $approve_by     = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $ip_address     = $_SERVER['REMOTE_ADDR'];
  
  // ***********************************************
    $message           = mysqli_real_escape_string($con, $_POST['msg']);
    $id                = $_POST['patty_id'];
    $sql_fetch         = mysqli_query($con,"SELECT x.* FROM fin_patty_cash x LEFT JOIN prj_organisation p ON x.org_id = p.id  WHERE x.id = '$id'");
    $fetch             = mysqli_fetch_object($sql_fetch);
    $menuid            = $_POST['menu_id'];// provide menu id
    $stageno           = $_POST['stageno'];
    $status            = $_POST['status'];
    $requestbyid       = $fetch->created_by;
    $deptid            = getdeptid($con, $requestbyid); //department id
    $histrytable       = "fin_patty_cash_approval"; //- history table 
    $history_fornid    = "patty_id";
    $histry_apvlid     = "act_prsn"; //= history table approve_status by id
    $histry_act_status = 'appr_status'; //= history table where approve_status status store
    $histry_remrk      = "stage_remark"; //history table 
    $stagenocol        = "stage_no"; //- history table stage no

    $main_table     = "patty_id";
    $details_table  = "fin_patty_cash_approval";
    $approve        = "appr_status";
    $refidcol       = "patty_id"; // parent id coulmn name in approval details table
    $approvercol    = "act_prsn";// approved by column name in approval details table
    $rate           = $fetch->maxtransit_limit;
    $project_id     = $prj_id;
    $subproj_id     = $subprj_id;
    

    $group_id_nm = "group_id";
    $where = "$history_fornid = '$id' ORDER BY id DESC LIMIT 1";
    $group_id = getDbResult($con, $group_id_nm, $histrytable, $where);

    $resultdatas   = getapprovaldetails($con,$menuid,$stageno,$rate,$id,$status,$details_table,$refidcol,$approvercol, $approve, $project_id, $subproj_id, $deptid, $requestbyid , $organization_id, $stagenocol,  $group_id_nm, $group_id);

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


   // print_r($resultdatas);
           // echo "**1**". $menuid."**2**". $stageno."**3**". $status."**4**". $prj_id."**5**". $subprj_id."**6**". $dptid."**7**". $createdby_id."**8**"; exit();
    // echo "UPDATE `fin_manual_payment` SET `patty_appr_status` = '$nstatus', `patty_approve_by` = '$sessionid', `manual_stage_no`='$custage' WHERE `id` ='$id'";
    // exit();

    $appupd = mysqli_query($con, "UPDATE `fin_patty_cash` SET `patty_appr_status` = '$nstatus', `patty_approve_by` = '$sessionid', `patty_stage_no`='$custage' WHERE `id` ='$id'");
    
    $sql   = mysqli_query($con, "INSERT INTO `fin_patty_cash_approval`(`patty_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`acc_operator`,`oper_nam`,`max_limit`,`no_of_times`,`group_id`) VALUES ('$id','$sessionid','$apstatus','$apprvstageno','$message','$remark','$approval_date','$ip_address','$acc_operator','$oper_nam','$max_limit','$no_of_times','$group_id_app_value')");

    

    $appupd          = 1;
    $check_stage_no1 = mysqli_query($con, "SELECT * FROM fin_patty_cash WHERE id = '$id'");
    $stage_no_res1   = mysqli_fetch_object($check_stage_no1);
    $app_status      = $stage_no_res1->patty_appr_status;

    if ($appupd) {
      if ($nstatus ==1) {
          $sessionid   = $_SESSION['ERP_SESS_ID'];
          $eqcr        = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr       = mysqli_query($con, $eqcr);
          $egqcr       = mysqli_fetch_object($efqcr);
          $created_by  = $egqcr->fullname;
          $employeeid  = $stage_no_res1->created_by;
          $last_id     = $stage_no_res1->id;
          $action_status = 1; 
          $action_by     = $created_by;

          $historyQry = "INSERT INTO fin_pattycash_status_histry (patty_id, active_status, action_by, action_time, ip_address)
              VALUES
              ('$id', '$action_status', '$sessionid', NOW(), '$ip_address')";

          if (!mysqli_query($con, $historyQry)) {
              throw new Exception('History insert failed: ' . mysqli_error($con));
          }

          /* ---------- UPDATE MAIN TABLE ---------- */
          $updateQry = "UPDATE fin_patty_cash SET active_status = '1' WHERE id = '$id'";

          if (!mysqli_query($con, $updateQry)) {
              throw new Exception('Main table update failed: ' . mysqli_error($con));
          }
          
          
          $notificationmsg = "Petty Cash Account Statement Upload For (Unique Id: ".$unique_id.") is Approved  By ".$_SESSION['ERP_SESS_FULLNAME'] ;
          saveNotice($con, $last_id,"Petty Cash Account Statement rate List", '', "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=$lo_type", '', $notificationmsg, $employeeid, $sessionid, $approval_date);

          $sts_dtls    = "Final Approval"; 
          $module_dtls = "finance/patty_acc_mapping/patty_view.php?id=" . $id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);


      } else {

          $sessionid = $_SESSION['ERP_SESS_ID'];
          $url       = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
          $menuid    = getMenuById($con, $url);
          $sessionid =  $stage_no_res1->created_by;
          $deptid    = getdeptid($con,$sessionid);
          $menuid    = getMenuById($con,$url);
          $status    = $stage_no_res1->patty_appr_status;
          $stage_no  = $stage_no_res1->patty_stage_no;
          $table     = "fin_patty_cash_approval";
          $fieldname = "patty_id";
          $refid     = $id;
          $refcolmn  = "appr_status";
          $getfield  = "stage_remark";
          $approver_array  = array();
          $project_id      = $prj_id;
          $subproj_id      = $subprj_id;
          $request_amount  = $fetch->maxtransit_limit;
          $hstg_nm         = "stage_no";
          $dtlsapprovercol = "act_prsn";

          $group_id_nm = "group_id";
          $where = "$fieldname = '$id' ORDER BY id DESC LIMIT 1";
          $group_id = getDbResult($con, $group_id_nm, $table, $where);
          
          $action_button_show = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
            
          $last_id    = $stage_no_res1->id;
          $eqcr       = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr      = mysqli_query($con, $eqcr);
          $egqcr      = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;

          $notificationmsg = "Petty Cash Account Statement Upload For (Unique Id: ".$unique_id.") is Approved  By ".$_SESSION['ERP_SESS_FULLNAME'] ." is pending for Next stage approval on your side.";
          saveNotice($con, $last_id,"Petty Cash Account Statement rate List", '', "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=$lo_type", '', $notificationmsg, $action_button_show, $sessionid, $approval_date);

          $sts_dtls    = "Approved"; 
          $module_dtls = "finance/patty_acc_mapping/patty_view.php?id=" . $id;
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
  $url            = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
  $menuid         = getMenuById($con, $url);
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con, $_POST['msg']);
  $id             = $_POST['patty_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $approve_by     = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM fin_patty_cash WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->patty_stage_no;
  $creator        = $stage_no_res->created_by;
  $eqcr           = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr          = mysqli_query($con, $eqcr);
  $egqcr          = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `fin_patty_cash` SET  `patty_appr_status`='3' ,`patty_approve_by` = '$approve_by' WHERE id = '$id'");
  
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sql        = mysqli_query($con, "INSERT INTO `fin_patty_cash_approval`(`patty_id`, `act_prsn`,`appr_status`, `stage_no`, `msg`,`act_time`,`ip_add`, `stage_remark`,`acc_operator`,`oper_nam`,`max_limit`,`no_of_times`,`group_id`) VALUES ('$id','$approve_by','3','$stageNo','$message','$approval_date','$ip_address','Recheck','$acc_operator','$oper_nam','$max_limit','$no_of_times','$group_id_app_value')");
  
  if($sql) {
    $locdetails      = mysqli_query($con, "SELECT * FROM `fin_patty_cash_approval` WHERE `patty_id` = '".$id."'");
    $final_req       = mysqli_fetch_object($locdetails);
    $last_id         = $final_req->id;
    $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr           = mysqli_query($con, $eqcr);
    $egqcr           = mysqli_fetch_object($efqcr);
    $created_by      = $egqcr->fullname;
    $empdetails      = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
    $empdtls         = mysqli_fetch_object($empdetails);
    $empname         = $empdtls->fullname;//Action Done by this person
    $requestbydtls   = mysqli_query($con, "SELECT * FROM `fin_patty_cash` WHERE `id` = '".$id."'");
    $requestby       = mysqli_fetch_object($requestbydtls);
    $requestbyid     = $requestby->created_by;//created by this person
    $notificationmsg = "Petty Cash Account Statement Upload For (Unique Id: ".$unique_id.") is Rechecked  By ".$_SESSION['ERP_SESS_FULLNAME'] ; //notification msg
    saveNotice($con, $last_id,"Petty Cash Account Statement rate List", '', "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    $sts_dtls    = "Recheck"; 
    $module_dtls = "finance/patty_acc_mapping/patty_view.php?id=" . $id;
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
  $url             = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
  $menuid          = getMenuById($con, $url);
  $menuid          = getMenuById($con,$url);// provide menu id
  $message         = mysqli_real_escape_string($con, $_POST['msg']);
  $id              = $_POST['patty_id']; 
  $approval_date   = date("Y-m-d H:i:s");
  $approve_by      = $_SESSION['ERP_SESS_ID'];
  $check_stage_no  = mysqli_query($con, "SELECT * FROM fin_patty_cash WHERE id = '$id'");
  $stage_no_res    = mysqli_fetch_object($check_stage_no);
  $stageNo         = $stage_no_res->patty_stage_no; 
  $creator         = $stage_no_res->created_by;
  $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr           = mysqli_query($con, $eqcr);
  $egqcr           = mysqli_fetch_object($efqcr);
  $update_stage_no = mysqli_query($con, "UPDATE `fin_patty_cash` SET  `patty_appr_status`='6',`patty_approve_by` = '$approve_by' WHERE id = '$id'");
  
 
  $sql = mysqli_query($con, "INSERT INTO `fin_patty_cash_approval`(`patty_id`, `act_prsn`,`appr_status`, `stage_no`, `msg`,`act_time`,`ip_add`, `stage_remark`,`acc_operator`,`oper_nam`,`max_limit`,`no_of_times`,`group_id`) VALUES ('$id','$approve_by','6','$stageNo','$message','$approval_date','$ip_address','Reject','$acc_operator','$oper_nam','$max_limit','$no_of_times','$group_id_app_value')");
  
  if($sql) {
    $locdetails    = mysqli_query($con, "SELECT * FROM `fin_patty_cash_approval` WHERE `patty_id` = '".$id."'");
    $final_req     = mysqli_fetch_object($locdetails);
    $last_id       = $final_req->id; 
    $eqcr          = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr         = mysqli_query($con, $eqcr);
    $egqcr         = mysqli_fetch_object($efqcr);
    $created_by    = $egqcr->fullname;
    $empdetails    = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
    $empdtls       = mysqli_fetch_object($empdetails);
    $empname       = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_patty_cash` WHERE `id` = '".$id."'");
    $requestby     = mysqli_fetch_object($requestbydtls);
    $requestbyid   = $requestby->created_by;//created by this person

    $notificationmsg = "Petty Cash Account Statement Upload For (Unique Id: ".$unique_id.") is Rejected  By ".$_SESSION['ERP_SESS_FULLNAME'] ;
    saveNotice($con, $last_id,"Petty Cash Account Statement rate List", '', "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    $sts_dtls    = "Reject"; 
    $module_dtls = "finance/patty_acc_mapping/patty_view.php?id=" . $id;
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
  $url             = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con, $_POST['msg']);
  $id             = $_POST['patty_id'];
  $hold_days      = intval($_POST['hold_days']);
  $approval_date  = date("Y-m-d H:i:s");
  $approve_by     = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM fin_patty_cash WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->patty_stage_no;
  $creator        = $stage_no_res->created_by;
  $eqcr           = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr          = mysqli_query($con, $eqcr);
  $egqcr          = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `fin_patty_cash` SET  `patty_appr_status`='4' ,`patty_approve_by` = '$approve_by' WHERE id = '$id'");
  $sql    = mysqli_query($con, "INSERT INTO `fin_patty_cash_approval`(`patty_id`, `act_prsn`,`appr_status`, `stage_no`, `msg`,`act_time`,`ip_add`, `stage_remark`,`hold_days`,`acc_operator`,`oper_nam`,`max_limit`,`no_of_times`,`group_id`) VALUES ('$id','$approve_by','4','$stageNo','$message','$approval_date','$ip_address','Hold','$hold_days','$acc_operator','$oper_nam','$max_limit','$no_of_times','$group_id_app_value')");


  if($sql) {
    $sessionid       = $_SESSION['ERP_SESS_ID'];
    $locdetails      = mysqli_query($con, "SELECT * FROM `fin_patty_cash_approval` WHERE `patty_id` = '".$id."' AND `appr_status` = '4'");
    $final_req       = mysqli_fetch_object($locdetails);
    $last_id         = $final_req->id; 
    $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr           = mysqli_query($con, $eqcr);
    $egqcr           = mysqli_fetch_object($efqcr);
    $created_by      = $egqcr->fullname;
    $empdetails      = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
    $empdtls         = mysqli_fetch_object($empdetails);
    $empname         = $empdtls->fullname;//Action Done by this person
    $requestbydtls   = mysqli_query($con, "SELECT * FROM `fin_patty_cash` WHERE `id` = '".$id."'");
    $requestby       = mysqli_fetch_object($requestbydtls);
    $requestbyid     = $requestby->created_by;//created by this person
    $notificationmsg = "Petty Cash Account Statement For (Unique Id: ".$unique_id.") is Hold By ".$_SESSION['ERP_SESS_FULLNAME'] ; //notification msg
    saveNotice($con, $last_id,"Petty Cash Account Statement rate List", '', "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    $sts_dtls    = "Hold"; 
    $module_dtls = "finance/patty_acc_mapping/patty_view.php?id=" . $id;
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
    $url            = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
    $menuid         = getMenuById($con, $url); // provide menu id
    $message        = mysqli_real_escape_string($con, $_POST['msg']);
    $id             = $_POST['patty_id'];
    $approval_date  = date("Y-m-d  H:i:s");
    $approve_by     = $_SESSION['ERP_SESS_ID'];
    $check_stage_no = mysqli_query($con, "SELECT * FROM fin_patty_cash WHERE id = '$id'");
    $stage_no_res   = mysqli_fetch_object($check_stage_no);
    $stageNo        = $stage_no_res->patty_stage_no;
    $creator        = $stage_no_res->created_by;
    $eqcr           = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
    $efqcr          = mysqli_query($con, $eqcr);
    $egqcr          = mysqli_fetch_object($efqcr);

    if($stageNo ==0){
      $nstatus =0;
    }else{
      $nstatus =2;
    }


    $update_stage_no = mysqli_query($con, "UPDATE `fin_patty_cash`SET `patty_appr_status`='$nstatus', `patty_approve_by`='$approve_by' WHERE id='$id'");
    
    mysqli_query($con, "UPDATE `fin_patty_cash_approval` SET appr_status='96' WHERE patty_id='$id' AND appr_status = 4");

    // Insert approval history with status 95 (Release action)
    $sql = mysqli_query($con, "INSERT INTO `fin_patty_cash_approval`
        (`patty_id`, `act_prsn`, `appr_status`, `stage_no`, `msg`, `act_time`, `ip_add`, `stage_remark`,`acc_operator`,`oper_nam`,`max_limit`,`no_of_times`,`group_id`)
        VALUES ('$id','$approve_by','95','$stageNo','$message','$approval_date','$ip_address','Released','$acc_operator','$oper_nam','$max_limit','$no_of_times','$group_id_app_value')");

    if ($sql) {
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $locdetails      = mysqli_query($con, "SELECT * FROM `fin_patty_cash_approval` WHERE `patty_id` = '".$id."' AND `appr_status` = '4'");
        $final_req       = mysqli_fetch_object($locdetails);
        $last_id         = $final_req->id; 
        $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr           = mysqli_query($con, $eqcr);
        $egqcr           = mysqli_fetch_object($efqcr);
        $created_by      = $egqcr->fullname;
        $empdetails      = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
        $empdtls         = mysqli_fetch_object($empdetails);
        $empname         = $empdtls->fullname;//Action Done by this person
        $requestbydtls   = mysqli_query($con, "SELECT * FROM `fin_patty_cash` WHERE `id` = '".$id."'");
        $requestby       = mysqli_fetch_object($requestbydtls);
        $requestbyid     = $requestby->created_by;
        $notificationmsg = "Petty Cash Account Statement Upload For (Unique Id: ".$unique_id.") is Released by ".$_SESSION['ERP_SESS_FULLNAME'] ; //notification msg
        saveNotice($con, $last_id,"Petty Cash Account Statement rate List", '', "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

        $sts_dtls    = "Released"; 
        $module_dtls = "finance/patty_acc_mapping/patty_view.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
   
      echo "Release"; 
      exit();
    }else {
      echo "FAILED";
      exit();
    }
    
}

?>
