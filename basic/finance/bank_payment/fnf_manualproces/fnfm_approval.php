<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once "../../../erp_reports/all_activity/function.php";
include_once('../../../approvalmatrixfunction.php');

////////////////////// Approval work  //////////////////////////////
$module          = "Finance";
$sub_module      = "Bank Payment";
$sub_sub_module  = "Manual Payment";
$sub_sub_module2 = "FNF Manual Payment Process";
$sessionid       = $_SESSION['ERP_SESS_ID'];
$lo_type         = isset($_POST['lo_type']) ? $_POST['lo_type'] : '';

if(isset($_POST['manualfnf_id'])) {
  $id              = $_POST['manualfnf_id'];
  $sql_fetch       = mysqli_query($con,"SELECT fs.*,x.emp, d.dept_name, l.lname, e.fullname AS emp_name, p.organisation, x.prj_id,x.subprj_id,x.department_id FROM fin_fnf x LEFT JOIN mstr_emp e ON x.emp = e.id LEFT JOIN hr_fnf_settlements fs ON x.emp = fs.emp_id LEFT JOIN hr_department d ON x.department_id = d.id LEFT JOIN hr_location l ON x.location_id = l.id LEFT JOIN prj_organisation p ON fs.organization_id = p.id WHERE fs.id = '$id'");
  $fetch           = mysqli_fetch_object($sql_fetch);
  $emp_name        = $fetch->emp_name;
  $project_id      = $fetch->prj_id;
  $subproj_id      = $fetch->subprj_id;
  $organization_id = $fetch->organization_id;
  $department_id   = $fetch->department_id;
  $emp_id          = $fetch->emp;
  $bank_attach     = $fetch->bank_attach;
  $final_amount    = $fetch->final_amount;
  
}

if(isset($_POST['action'])) {
  mysqli_begin_transaction($con); 
  try {
      $sessionid      = $_SESSION['ERP_SESS_ID']; 
      $url            = 'finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=pending';
      $menuid         = $_POST['menu_id'];// provide menu id
      $id             = $_POST['manualfnf_id']; 
      $approval_date  = date("Y-m-d H:i:s");
      $approve_by     = $_SESSION['ERP_SESS_ID'];
      $stageno        = $_POST['stageno'];
      $ip_address     = $_SERVER['REMOTE_ADDR'];
      $message        = mysqli_real_escape_string($con, $_POST['msg']);
      $bank_name      = mysqli_real_escape_string($con, $_POST['bank_name_id']);
      $bank_accno     = mysqli_real_escape_string($con, $_POST['account_number']);
      $utr_no         = mysqli_real_escape_string($con, $_POST['utr_no']);

      $bank_attach = isset($_POST['old_attachment']) ? $_POST['old_attachment'] : "";
      if (empty($bank_attach)) {
        $files = glob(__DIR__ . "/uploads/*");
        foreach ($files as $file) {
          if (is_file($file)) {
              unlink($file);
          }
        }
      }

      if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0)  {
        $uploadDir = __DIR__ . "/uploads/";
        // create folder if not exists
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $fileName = time() . "_" . basename($_FILES['attachment']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $targetPath)) {
            $bank_attach = $fileName; // store only filename in DB
        } else {
            throw new Exception("File upload failed");
        }
      }

      // ***********************************************
        $id         = $_POST['manualfnf_id'];
        $sql_fetch  = mysqli_query($con,"SELECT fs.*, x.emp, d.dept_name, l.lname, e.fullname AS emp_name, p.organisation FROM fin_fnf x LEFT JOIN mstr_emp e ON x.emp = e.id LEFT JOIN hr_fnf_settlements fs ON x.emp = fs.emp_id LEFT JOIN hr_department d ON x.department_id = d.id LEFT JOIN hr_location l ON x.location_id = l.id LEFT JOIN prj_organisation p ON fs.organization_id = p.id WHERE fs.id = '$id'");
        $fetch      = mysqli_fetch_object($sql_fetch);

        $menuid            = $_POST['menu_id'];// provide menu id
        $stageno           = $_POST['stageno'];
        $status            = $_POST['status'];
        $creator           = $fetch->emp_id;
        $requestbyid       = $fetch->created_by;
        $deptid            = $department_id;
        $histrytable       = "fin_manualpro_fnf_approvalhis"; //- history table 
        $history_fornid    = "manualfnf_id";
        $histry_apvlid     = "act_prsn"; //= history table approve_status by id
        $histry_act_status = 'appr_status'; //= history table where approve_status status store
        $histry_remrk      = "stage_remark"; //history table 
        $stagenocol        = "stage_no"; //- history table stage no
        $main_table        = "manualfnf_id";
        $details_table     = "fin_manualpro_fnf_approvalhis";
        $approve           = "appr_status";
        $refidcol          = "manualfnf_id"; // parent id coulmn name in approval details table
        $approvercol       ="act_prsn";// approved by column name in approval details table
        $rate              = $fetch->final_amount;
        $project_id        = $project_id ;
        $subproj_id        = $subproj_id;

        $group_id_nm = "group_id";
        $where       = "$history_fornid = '$id' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $histrytable, $where);

        $resultdatas   = getapprovaldetails($con,$menuid,$stageno,$rate,$id,$status,$details_table,$refidcol,$approvercol, $approve, $project_id, $subproj_id, $deptid, $requestbyid , $organization_id, $stagenocol,  $group_id_nm, $group_id);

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
       
          $appupd = mysqli_query($con, "UPDATE hr_fnf_settlements SET 
            banking_status = '$nstatus',
            bank_approveby = '$sessionid',
            bank_stage     = '$custage',
            bank_remark    = '$message',
            utr_no         = '$utr_no',
            bank_attach    = '$bank_attach',
            bank_name      = '$bank_name',
            bank_accno     = '$bank_accno',
            payment_type   = '2'
         WHERE id = '$id'
        ");
        if(!$appupd){
            throw new Exception("Update failed: ".mysqli_error($con));
        }

        $sql   = mysqli_query($con, "INSERT INTO `fin_manualpro_fnf_approvalhis`(`manualfnf_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`group_id`) VALUES ('$id','$sessionid','$apstatus','$apprvstageno','$message','$remark','$approval_date','$ip_address','$group_id_app_value')");
        if(!$sql){
            throw new Exception("Update failed: ".mysqli_error($con));
        }
        $appupd          = 1;
        $check_stage_no1 = mysqli_query($con, "SELECT * FROM hr_fnf_settlements WHERE id = '$id'");
        $stage_no_res1   = mysqli_fetch_object($check_stage_no1);
        $app_status      = $stage_no_res1->banking_status;

    if ($appupd) {
        //-Notification --
      if ($nstatus ==1) {
          $sessionid   = $_SESSION['ERP_SESS_ID'];
          $eqcr        = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr       = mysqli_query($con, $eqcr);
          $egqcr       = mysqli_fetch_object($efqcr);
          $created_by  = $egqcr->fullname;
          $employeeid  = $stage_no_res1->created_by;
          $last_id     = $stage_no_res1->id;
       
          $notificationmsg = " FNF Request For EMP name (".$emp_name .") is Approved  By ".$_SESSION['ERP_SESS_FULLNAME'] ;
          saveNotice($con, $last_id,"fnf Request", '', "finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=$lo_type", '', $notificationmsg, $employeeid, $sessionid, $approval_date);

          $sts_dtls    = "Final Approval"; 
          $module_dtls = "hr/fnf/fnf_manage/fnf_view.php?id=" . $last_id;
          storeAllActivity($con, $module, $sub_module, $sub_sub_module, $sub_sub_module2, $module_dtls, $sts_dtls, $ip_address, $sessionid);

          ////////////////////////////////////
      } else {

          $sessionid       = $_SESSION['ERP_SESS_ID'];
          $url             = 'finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=pending';
          $sessionid       =  $stage_no_res1->created_by;
          $menuid          = getMenuById($con,$url);
          $status          = $stage_no_res1->banking_status;
          $stage_no        = $stage_no_res1->bank_stage;
          $table           = "fin_manualpro_fnf_approvalhis";
          $fieldname       = "manualfnf_id";
          $refid           = $id;
          $refcolmn        = "appr_status";
          $getfield        = "stage_remark";
          $empid           = $stage_no_res1->emp_id;
          $deptid          = $department_id;
          $approver_array  = array();
          $project_id      = $project_id;
          $subproj_id      = $subproj_id;
          $request_amount  = $final_amount;
          $hstg_nm         = "stage_no";
          $dtlsapprovercol = "act_prsn";

          $group_id_nm  = "group_id";
          $where        = "$fieldname = '$id' ORDER BY id DESC LIMIT 1";
          $group_id     = getDbResult($con, $group_id_nm, $table, $where);

          $action_button_show = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);

          $last_id    = $stage_no_res1->id;
          $eqcr       = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr      = mysqli_query($con, $eqcr);
          $egqcr      = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;

          $notificationmsg = "FNF FNF Manual Payment Process Request For EMP name (".$emp_name .") is Approved  By ".$_SESSION['ERP_SESS_FULLNAME'] ." is pending for Next stage approval on your side.";

          saveNotice($con, $last_id,"fnf Request", '', "finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=$lo_type", '', $notificationmsg, $action_button_show, $sessionid, $approval_date);
          $sts_dtls    = "Approved"; 
          $module_dtls = "hr/fnf/fnf_manage/fnf_view.php?id=" . $last_id;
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

if(isset($_POST['actionhold'])) {
  mysqli_begin_transaction($con);
  try{
    $ip_address     = $_SERVER['REMOTE_ADDR']; //-ip address
    $sessionid      = $_SESSION['ERP_SESS_ID']; 
    $url            = 'finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=pending';
    $menuid         = getMenuById($con,$url);// provide menu id
    $message            = mysqli_real_escape_string($con, $_POST['msg']);
    $id             = $_POST['manualfnf_id'];
    $hold_days      = intval($_POST['hold_days']);
    $approval_date  = date("Y-m-d H:i:s");
    $approve_by     = $_SESSION['ERP_SESS_ID'];
    $check_stage_no = mysqli_query($con, "SELECT * FROM hr_fnf_settlements WHERE id = '$id'");
    $stage_no_res   = mysqli_fetch_object($check_stage_no);
    $stageNo        = $stage_no_res->bank_stage;
    $creator        = $stage_no_res->created_by;
    $eqcr           = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
    $efqcr          = mysqli_query($con, $eqcr);
    $egqcr          = mysqli_fetch_object($efqcr);

    $update_stage_no = mysqli_query($con, "UPDATE `hr_fnf_settlements` SET  `banking_status`='4' ,`bank_approveby` = '$approve_by', bank_remark = '$message' WHERE id = '$id'");
    if(!$update_stage_no){
        throw new Exception("Update failed: ".mysqli_error($con));
    }
    $sql    = mysqli_query($con, "INSERT INTO `fin_manualpro_fnf_approvalhis`(`manualfnf_id`, `act_prsn`,`appr_status`, `stage_no`, `msg`,`act_time`,`ip_add`, `stage_remark`,`hold_days`,`group_id`) VALUES ('$id','$approve_by','4','$stageNo','$message','$approval_date','$ip_address','Hold','$hold_days','$group_id_app_value')");
    if(!$sql){
        throw new Exception("Insert failed: ".mysqli_error($con));
    }

    if($sql) {
      $sessionid       = $_SESSION['ERP_SESS_ID'];
      $locdetails      = mysqli_query($con, "SELECT * FROM `fin_manualpro_fnf_approvalhis` WHERE `manualfnf_id` = '".$id."' AND `appr_status` = '4'");
      $final_req       = mysqli_fetch_object($locdetails);
      $last_id         = $final_req->id; 
      $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
      $efqcr           = mysqli_query($con, $eqcr);
      $egqcr           = mysqli_fetch_object($efqcr);
      $created_by      = $egqcr->fullname;
      $empdetails      = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
      $empdtls         = mysqli_fetch_object($empdetails);
      $empname         = $empdtls->fullname;//Action Done by this person
      $requestbydtls   = mysqli_query($con, "SELECT * FROM `hr_fnf_settlements` WHERE `id` = '".$id."'");
      $requestby       = mysqli_fetch_object($requestbydtls);
      $requestbyid     = $requestby->created_by;//created by this person
      $notificationmsg = "FNF Manual Payment Process Request For EMP name (".$emp_name .") is Hold By ".$_SESSION['ERP_SESS_FULLNAME'] ; //notification msg
      saveNotice($con, $last_id,"fnf rate List", '', "finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

      $sts_dtls    = "Hold"; 
      $module_dtls = "hr/fnf/fnf_manage/fnf_view.php?id=" . $last_id;
      storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
      
      mysqli_commit($con);
      echo "HOLD";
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
    $url            = 'finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=pending';
    $menuid         = getMenuById($con, $url); // provide menu id
    $message            = mysqli_real_escape_string($con, $_POST['msg']);
    $id             = $_POST['manualfnf_id'];
    $approval_date  = date("Y-m-d  H:i:s");
    $approve_by     = $_SESSION['ERP_SESS_ID'];
    $check_stage_no = mysqli_query($con, "SELECT * FROM hr_fnf_settlements WHERE id = '$id'");
    $stage_no_res   = mysqli_fetch_object($check_stage_no);
    $stageNo        = $stage_no_res->bank_stage;
    $creator        = $stage_no_res->created_by;
    $eqcr           = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
    $efqcr          = mysqli_query($con, $eqcr);
    $egqcr          = mysqli_fetch_object($efqcr);

    if($stageNo ==0){
      $nstatus =0;
    }else{
      $nstatus =2;
    }
    $update_stage_no = mysqli_query($con, "UPDATE `hr_fnf_settlements`SET `banking_status`='$nstatus', `bank_approveby`='$approve_by', bank_remark = '$message' WHERE id='$id'");
    if (!$update_stage_no) {
        throw new Exception(mysqli_error($con));
    }
    $updateApproval =  mysqli_query($con, "UPDATE `fin_manualpro_fnf_approvalhis` SET appr_status='96' WHERE manualfnf_id ='$id' AND appr_status = 4");
    if (!$updateApproval) {
        throw new Exception(mysqli_error($con));
    }
    // Insert approval history with status 95 (Release action)
    $sql = mysqli_query($con, "INSERT INTO `fin_manualpro_fnf_approvalhis`
        (`manualfnf_id`, `act_prsn`, `appr_status`, `stage_no`, `msg`, `act_time`, `ip_add`, `stage_remark`,`group_id`)
        VALUES ('$id','$approve_by','95','$stageNo','$message','$approval_date','$ip_address','Released','$group_id_app_value')");
      if (!$sql) {
        throw new Exception(mysqli_error($con));
      }
    if ($sql) {
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $locdetails      = mysqli_query($con, "SELECT * FROM `fin_manualpro_fnf_approvalhis` WHERE `manualfnf_id` = '".$id."' AND `appr_status` = '4'");
        $final_req       = mysqli_fetch_object($locdetails);
        $last_id         = $final_req->id; 
        $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr           = mysqli_query($con, $eqcr);
        $egqcr           = mysqli_fetch_object($efqcr);
        $created_by      = $egqcr->fullname;
        $empdetails      = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->act_prsn."'");
        $empdtls         = mysqli_fetch_object($empdetails);
        $empname         = $empdtls->fullname;//Action Done by this person
        $requestbydtls   = mysqli_query($con, "SELECT * FROM `hr_fnf_settlements` WHERE `id` = '".$id."'");
        $requestby       = mysqli_fetch_object($requestbydtls);
        $requestbyid     = $requestby->created_by;
        $notificationmsg = "FNF Manual Payment Process Request For EMP name (".$emp_name .") is Released by ".$_SESSION['ERP_SESS_FULLNAME'] ; //notification msg
        saveNotice($con, $last_id,"fnf rate List", '', "finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

        $sts_dtls    = "Released"; 
        $module_dtls = "hr/fnf/fnf_manage/fnf_view.php?id=" . $last_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
    
       mysqli_commit($con);
        echo "RELEASED";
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
