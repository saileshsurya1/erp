<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once "../../../erp_reports/all_activity/function.php";
include_once('../../../approvalmatrixfunction.php');

////////////////////// Approval work  //////////////////////////////
$module          = "Finance";
$sub_module      = "Payment";
$sub_sub_module  = "Bank Statement Validation Upload";
$sub_sub_module2 = "";
$sessionid       = $_SESSION['ERP_SESS_ID'];
$lo_type         = isset($_POST['lo_type']) ? $_POST['lo_type'] : '';


if(isset($_POST['single_statement_id'])) {
  $id              = $_POST['single_statement_id'];
  $sql_fetch       = mysqli_query($con,"SELECT x.*, o.organisation,de.utr_number,p.pname,sp.spname FROM single_statement_main_details x LEFT JOIN single_statement_details de ON x.id = de.parent_id LEFT JOIN prj_organisation o ON x.organization_id = o.id LEFT JOIN prj_project p ON x.project_id = p.id LEFT JOIN  prj_subproject sp ON x.subproject_id = sp.id  WHERE x.id = '$id'");
  $fetch           = mysqli_fetch_object($sql_fetch);
  $project_id      = $fetch->project_id;
  $subproj_id      = $fetch->subproject_id;
  $organization_id = $fetch->organization_id;
  $utr_number      = $fetch->utr_number;

    
}

if(isset($_POST['action'])) {
  mysqli_begin_transaction($con); 
    try {
      $sessionid      = $_SESSION['ERP_SESS_ID']; 
      $url            = 'finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending';
      $menuid         = $_POST['menu_id'];// provide menu id
      $message        = mysqli_real_escape_string($con, $_POST['msg']);
      $id             = $_POST['single_statement_id']; 
      $approval_date  = date("Y-m-d H:i:s");
      $approve_by     = $_SESSION['ERP_SESS_ID'];
      $stageno        = $_POST['stageno'];
      $ip_address     = $_SERVER['REMOTE_ADDR'];
     // ***********************************************
      $message        = mysqli_real_escape_string($con, $_POST['msg']);
      $id             = $_POST['single_statement_id'];

      $sql_fetch = mysqli_query($con,"SELECT x.*, o.organisation,p.pname,sp.spname FROM single_statement_main_details x LEFT JOIN prj_organisation o ON x.organization_id = o.id LEFT JOIN prj_project p ON x.project_id = p.id LEFT JOIN  prj_subproject sp ON x.subproject_id = sp.id  WHERE x.id = '$id'");
      $fetch     = mysqli_fetch_object($sql_fetch);

      $menuid            = $_POST['menu_id'];// provide menu id
      $stageno           = $_POST['stageno'];
      $status            = $_POST['status'];
      $requestbyid       = $fetch->created_by;
      $deptid            = getdeptid($con, $requestbyid); //department id
      $histrytable       = "single_statement_details_history"; //- history table 
      $history_fornid    = "single_statement_id";
      $histry_apvlid     = "act_prsn"; //= history table approve_status by id
      $histry_act_status = 'appr_status'; //= history table where approve_status status store
      $histry_remrk      = "stage_remark"; //history table 
      $stagenocol        = "stage_no"; //- history table stage no
      $main_table        = "single_statement_id";
      $details_table     = "single_statement_details_history";
      $approve           = "appr_status";
      $refidcol          = "single_statement_id"; // parent id coulmn name in approval details table
      $approvercol       = "act_prsn";// approved by column name in approval details table
      $rate              = $fetch->amount;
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
        if (in_array($fetch->bank_statement_app_status, ['1','6','3','4'])) {
          throw new Exception('Unable to process your request! Multiple submission not allowed.');
        }

        $timeLimit = date("Y-m-d H:i:s", strtotime("-10 minutes"));
        $checkHistory = mysqli_query($con, "SELECT id FROM $details_table  WHERE $refidcol = '$id' AND appr_status = '$apstatus' AND $stagenocol = '$apprvstageno' AND $approvercol = '$sessionid' AND act_time >= '$timeLimit' LIMIT 1");
        if (mysqli_num_rows($checkHistory) > 0) {
            throw new Exception("Duplicate approval within 10 minutes not allowed.");
        }
      /********************************************************/
   
      $appupd  = mysqli_query($con, "UPDATE `single_statement_main_details` SET `bank_statement_app_status` = '$nstatus', `bank_statemen_approve_by` = '$sessionid', `bank_statemen_stage_no`='$custage' WHERE `id` ='$id'");
      if(!$appupd){
          throw new Exception("Update failed");
      }

      $sql    = mysqli_query($con, "INSERT INTO `single_statement_details_history`(`single_statement_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`group_id`) VALUES ('$id','$sessionid','$apstatus','$apprvstageno','$message','$remark','$approval_date','$ip_address','$group_id_app_value')");
      if(!$sql){
          throw new Exception("Insert failed");
      }
      $appupd           = 1;
      $check_stage_no1  = mysqli_query($con, "SELECT * FROM single_statement_main_details WHERE id = '$id'");
      $stage_no_res1    = mysqli_fetch_object($check_stage_no1);
      $app_status       = $stage_no_res1->bank_statement_app_status;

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
              $utr_number_safe = mysqli_real_escape_string($con, $utr_number);

            //rani ===================================
            $checkDuplicate = mysqli_query($con, "SELECT `id` FROM `single_statement_details` WHERE `parent_id` = '" . (int)$id . "' AND `duplicate_type` != 0");
            if (!$checkDuplicate) {
                throw new Exception(
                    "Duplicate status/type check failed: " . mysqli_error($con)
                );
            }
            
            if (mysqli_num_rows($checkDuplicate) > 0) {

                // STEP 3: Insert duplicate fin_singdup_main_details
                $duplicatePreviewInsert = mysqli_query($con, "INSERT INTO `fin_singdup_main_details`
                    (`original_singleid`,`organization_id`,`project_id`,`subproject_id`,`bank_account_name`,`from_account_number`,`created_by`,`created_on`,`upload_file`)
                    SELECT `id`,`organization_id`,`project_id`,`subproject_id`,`bank_account_name`,`from_account_number`,`created_by`,`created_on`,`upload_file` FROM `single_statement_main_details`WHERE `id` = '" . (int)$id . "'");

                if (!$duplicatePreviewInsert) {
                    throw new Exception(
                        "Duplicate preview insert failed: " . mysqli_error($con)
                    );
                }

                $duplicateSingId = mysqli_insert_id($con);
                $dupUniqueId = 'SINDUP-' . str_pad($duplicateSingId, 3, '0', STR_PAD_LEFT);

                // Update the unique ID
                $updateDupUniqueId = mysqli_query($con, "UPDATE `fin_singdup_main_details`
                    SET `dup_req_no` = '" . mysqli_real_escape_string($con, $dupUniqueId) . "',  `dup_statement_appr_status` = '0', `dup_statement_stage_no` = '0'
                        WHERE `id` = '" . (int)$duplicateSingId . "'");
                if (!$updateDupUniqueId) {
                    throw new Exception(
                        "Duplicate unique ID update failed: " . mysqli_error($con)
                    );
                }

                $req_no = $dupUniqueId; 

               // STEP 1: insert in to fin_duplicate_statement_details
                $duplicateInsert = mysqli_query($con,"INSERT INTO `fin_singdup_statement_details`
                  (`singledup_id`,`transac_dt`,`to_account_number`,`amount_type`,`amount`,`payee_name`,`description`,`utr_number`,`closing_balance`,`duplicate_type`,`created_by`,`created_on`)
                  SELECT  " . (int)$duplicateSingId . ",`transaction_date`,`to_account_number`,`amount_type`,`amount`,`payee_name`,`description`,`utr_number`,`closing_balance`,`duplicate_type`,`created_by`,`created_on`
                  FROM `single_statement_details` WHERE `parent_id` = '" . (int)$id . "'
                  AND `duplicate_type` != 0"
                );
                if (!$duplicateInsert) {
                    throw new Exception("Duplicate statement insert failed: " . mysqli_error($con));
                }

                // STEP 4: Insert approval records into fin_duplicate_stat_details_approval.
                $ip_address = $_SERVER['REMOTE_ADDR'];
                $message    = "Duplicate Statement Raised Successfully";
              
                $approvalInsert = mysqli_query($con, "INSERT INTO `fin_singdup_stat_details_approval`(`sindup_stat_id`, `appr_status`,`stage_no`,`stage_remark`,`msg`,`act_prsn`,`act_time`,`ip_add`,`group_id`)
                    VALUES ('$duplicateSingId','0','0','Raised','$message','$sessionid','$approval_date','$ip_address','1')");  
                if (!$approvalInsert) {
                    throw new Exception(
                        "Duplicate approval insert failed: " . mysqli_error($con)
                    );
                }
                $duplast_id   = mysqli_insert_id($con);  
                $lo_type      = 'my'; 
  
                $notificationmsg = "Bank Statement Validation Duplicate Statement Upload For (Request No: ".$dupUniqueId.") is Raised  By ".$_SESSION['ERP_SESS_FULLNAME'] ." is Waiting for 1st Stage Approval on your side."; 
                saveNotice($con, $duplast_id,"Bank Statement Validation Duplicate Statement List", '', "finance/payment/single_bank_duplicate_statement/all_sinbank_duplicate_sts_list.php?lo_type=$lo_type", '', $notificationmsg, $employeeid, $sessionid, $approval_date);

            }

              $notificationmsg = "Bank Statement Validation Upload For for (Reference  Number: ".$utr_number_safe.") is Approved  By ".$_SESSION['ERP_SESS_FULLNAME'] ;
              saveNotice($con, $last_id,"Bank Statement Validation Request", '', "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=$lo_type", '', $notificationmsg, $employeeid, $sessionid, $approval_date);

              $sts_dtls    = "Final Approval"; 
              $module_dtls = "finance/payment/single_bank_upload/bank_upload_view.php?id=" . $id;
              storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
          } else {
              $sessionid       = $_SESSION['ERP_SESS_ID'];
              $url             = 'finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending';
              $sessionid       =  $stage_no_res1->created_by;
              $menuid          = getMenuById($con,$url);
              $status          = $stage_no_res1->bank_statement_app_status;
              $stage_no        = $stage_no_res1->bank_statemen_stage_no;
              $table           = "single_statement_details_history";
              $fieldname       = "single_statement_id";
              $refid           = $id;
              $refcolmn        = "appr_status";
              $getfield        = "stage_remark";
              $empid           = $stage_no_res1->created_by;
              $deptid          = getdeptid($con, $empid);
              $approver_array  = array();
              $project_id      = $project_id;
              $subproj_id      = $subproj_id;
              $request_amount  = $fetch->amount;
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
              $utr_number_safe = mysqli_real_escape_string($con, $utr_number);

              $notificationmsg = "Bank Statement Validation Upload  for (Reference  Number: ".$utr_number_safe.") is Approved  By ".$_SESSION['ERP_SESS_FULLNAME'] ." is pending for Next stage approval on your side.";
              saveNotice($con, $last_id,"Bank Statement Validation Request", '', "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=$lo_type", '', $notificationmsg, $action_button_show, $sessionid, $approval_date);
              
              $sts_dtls    = "Approved"; 
              $module_dtls = "finance/payment/single_bank_upload/bank_upload_view.php?id=" . $id;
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


if(isset($_POST['actioncancel'])) {
  mysqli_begin_transaction($con);

  try{
    $ip_address      = $_SERVER['REMOTE_ADDR']; //-ip address
    $sessionid       = $_SESSION['ERP_SESS_ID']; 
    $url             = 'finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending';
    $menuid          = getMenuById($con,$url);// provide menu id
    $message         = mysqli_real_escape_string($con, $_POST['msg']);
    $id              = $_POST['single_statement_id']; 
    $approval_date   = date("Y-m-d H:i:s");
    $approve_by      = $_SESSION['ERP_SESS_ID'];
    $check_stage_no  = mysqli_query($con, "SELECT * FROM single_statement_main_details WHERE id = '$id'");
    $stage_no_res    = mysqli_fetch_object($check_stage_no);
    $stageNo         = $stage_no_res->bank_statemen_stage_no; 
    $creator         = $stage_no_res->created_by;
    $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
    $efqcr           = mysqli_query($con, $eqcr);
    $egqcr           = mysqli_fetch_object($efqcr);
    //checkDuplicateAction($con, $id, $sessionid, $fetch);
   
    if (in_array($fetch->bank_statement_app_status, ['1','6','3','4'])) {
      throw new Exception('Unable to process your request! Multiple submission not allowed.');
    }

    $update_stage_no = mysqli_query($con, "UPDATE `single_statement_main_details` SET  `bank_statement_app_status`='6',`bank_statemen_approve_by` = '$approve_by' WHERE id = '$id'");
    if(!$update_stage_no){
        throw new Exception("Update Failed");
    }
    $sql = mysqli_query($con, "INSERT INTO `single_statement_details_history`(`single_statement_id`, `act_prsn`,`appr_status`, `stage_no`, `msg`,`act_time`,`ip_add`, `stage_remark`,`group_id`) VALUES ('$id','$approve_by','6','$stageNo','$message','$approval_date','$ip_address','Reject','$group_id_app_value')");
    if(!$sql){
        throw new Exception("Insert Failed");
    }
    if($sql) {
      $locdetails    = mysqli_query($con, "SELECT * FROM `single_statement_details_history` WHERE `single_statement_id` = '".$id."'");
      $final_req     = mysqli_fetch_object($locdetails);
      $last_id       = $final_req->id; 
      $eqcr          = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
      $efqcr         = mysqli_query($con, $eqcr);
      $egqcr         = mysqli_fetch_object($efqcr);
      $created_by    = $egqcr->fullname;
      $empdetails    = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
      $empdtls       = mysqli_fetch_object($empdetails);
      $empname       = $empdtls->fullname;//Action Done by this person
      $requestbydtls = mysqli_query($con, "SELECT * FROM `single_statement_main_details` WHERE `id` = '".$id."'");
      $requestby     = mysqli_fetch_object($requestbydtls);
      $requestbyid   = $requestby->created_by;//created by this person
      $utr_number_safe = mysqli_real_escape_string($con, $utr_number);

      $notificationmsg = "Bank Statement Validation Upload For (Reference  Number: ".$utr_number_safe.") is Rejected  By ".$_SESSION['ERP_SESS_FULLNAME'] ;
      saveNotice($con, $last_id,"Bank Statement Validation List", '', "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

      $sts_dtls    = "Reject"; 
      $module_dtls = "finance/payment/single_bank_upload/bank_upload_view.php?id=" . $id;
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
    $url            = 'finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending';
    $menuid         = getMenuById($con,$url);// provide menu id
    $message        = mysqli_real_escape_string($con, $_POST['msg']);
    $id             = $_POST['single_statement_id'];
    $hold_days      = intval($_POST['hold_days']);
    $approval_date  = date("Y-m-d H:i:s");
    $approve_by     = $_SESSION['ERP_SESS_ID'];
    $check_stage_no = mysqli_query($con, "SELECT * FROM single_statement_main_details WHERE id = '$id'");
    $stage_no_res   = mysqli_fetch_object($check_stage_no);
    $stageNo        = $stage_no_res->bank_statemen_stage_no;
    $creator        = $stage_no_res->created_by;
    $eqcr           = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
    $efqcr          = mysqli_query($con, $eqcr);
    $egqcr          = mysqli_fetch_object($efqcr);
    //checkDuplicateAction($con, $id, $sessionid, $fetch);
    
    if (in_array($fetch->bank_statement_app_status, ['1','6','3','4'])) {
      throw new Exception('Unable to process your request! Multiple submission not allowed.');
    }

    $update_stage_no = mysqli_query($con, "UPDATE `single_statement_main_details` SET  `bank_statement_app_status`='4' ,`bank_statemen_approve_by` = '$approve_by' WHERE id = '$id'");
    if(!$update_stage_no){
        throw new Exception("Update Failed");
    }
    $sql    = mysqli_query($con, "INSERT INTO `single_statement_details_history`(`single_statement_id`, `act_prsn`,`appr_status`, `stage_no`, `msg`,`act_time`,`ip_add`, `stage_remark`,`hold_days`,`group_id`) VALUES ('$id','$approve_by','4','$stageNo','$message','$approval_date','$ip_address','Hold','$hold_days','$group_id_app_value')");
    if(!$sql){
        throw new Exception("Insert Failed");
    }

    if($sql) {
      $sessionid       = $_SESSION['ERP_SESS_ID'];
      $locdetails      = mysqli_query($con, "SELECT * FROM `single_statement_details_history` WHERE `single_statement_id` = '".$id."' AND `appr_status` = '4'");
      $final_req       = mysqli_fetch_object($locdetails);
      $last_id         = $final_req->id; 
      $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
      $efqcr           = mysqli_query($con, $eqcr);
      $egqcr           = mysqli_fetch_object($efqcr);
      $created_by      = $egqcr->fullname;
      $empdetails      = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
      $empdtls         = mysqli_fetch_object($empdetails);
      $empname         = $empdtls->fullname;//Action Done by this person
      $requestbydtls   = mysqli_query($con, "SELECT * FROM `single_statement_main_details` WHERE `id` = '".$id."'");
      $requestby       = mysqli_fetch_object($requestbydtls);
      $requestbyid     = $requestby->created_by;//created by this person
      $utr_number_safe = mysqli_real_escape_string($con, $utr_number);


      $notificationmsg = "Bank Statement Validation Upload for (Reference  Number: ".$utr_number_safe.") is Hold By ".$_SESSION['ERP_SESS_FULLNAME'] ; //notification msg
      saveNotice($con, $last_id,"Bank Statement Validation List", '', "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

      $sts_dtls    = "Hold"; 
      $module_dtls = "finance/payment/single_bank_upload/bank_upload_view.php?id=" . $id;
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
      $url            = 'finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending';
      $menuid         = getMenuById($con, $url); // provide menu id
      $message        = mysqli_real_escape_string($con, $_POST['msg']);
      $id             = $_POST['single_statement_id'];
      $approval_date  = date("Y-m-d  H:i:s");
      $approve_by     = $_SESSION['ERP_SESS_ID'];
      $check_stage_no = mysqli_query($con, "SELECT * FROM single_statement_main_details WHERE id = '$id'");
      $stage_no_res   = mysqli_fetch_object($check_stage_no);
      $stageNo        = $stage_no_res->bank_statemen_stage_no;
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

    $update_stage_no = mysqli_query($con, "UPDATE `single_statement_main_details`SET `bank_statement_app_status`='$nstatus', `bank_statemen_approve_by`='$approve_by' WHERE id='$id'");
    if(!$update_stage_no){
          throw new Exception("Update Failed");
    }
    $updateHold = mysqli_query($con, "UPDATE `single_statement_details_history` SET appr_status='96' WHERE single_statement_id='$id' AND appr_status = 4");
    if(!$updateHold){
      throw new Exception("Hold Update Failed");
    }
    // Insert approval history with status 95 (Release action)
      $sql = mysqli_query($con, "INSERT INTO `single_statement_details_history`
        (`single_statement_id`, `act_prsn`, `appr_status`, `stage_no`, `msg`, `act_time`, `ip_add`, `stage_remark`,`group_id`)
        VALUES ('$id','$approve_by','95','$stageNo','$message','$approval_date','$ip_address','Released','$group_id_app_value')");
      if(!$sql){
          throw new Exception("Insert Failed");
      }
    if ($sql) {
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $locdetails      = mysqli_query($con, "SELECT * FROM `single_statement_details_history` WHERE `single_statement_id` = '".$id."' AND `appr_status` = '4'");
        $final_req       = mysqli_fetch_object($locdetails);
        $last_id         = $final_req->id; 
        $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr           = mysqli_query($con, $eqcr);
        $egqcr           = mysqli_fetch_object($efqcr);
        $created_by      = $egqcr->fullname;
        $empdetails      = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
        $empdtls         = mysqli_fetch_object($empdetails);
        $empname         = $empdtls->fullname;//Action Done by this person
        $requestbydtls   = mysqli_query($con, "SELECT * FROM `single_statement_main_details` WHERE `id` = '".$id."'");
        $requestby       = mysqli_fetch_object($requestbydtls);
        $requestbyid     = $requestby->created_by;
        $utr_number_safe = mysqli_real_escape_string($con, $utr_number);

        $notificationmsg = "Bank Statement Validation Upload for (Reference  Number: ".$utr_number_safe.") is Released by ".$_SESSION['ERP_SESS_FULLNAME'] ; //notification msg
        saveNotice($con, $last_id,"Bank Statement Validation List", '', "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

        $sts_dtls    = "Released"; 
        $module_dtls = "finance/payment/single_bank_upload/bank_upload_view.php?id=" . $id;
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
