<?php 
require_once('../auth.php');
require_once('../config.php'); 
include_once('../workflownotif.php');
include 'set_status_approval_details.php';
date_default_timezone_set("Asia/Calcutta");
?>
<?php include_once('../approvalmatrixfunction.php'); ?>
<?php 
$sessionid = $_SESSION['ERP_SESS_ID'];
if (!empty($_POST['action'])) {
  $action = $_POST['action'];
  $mstr_status=$_POST['mstr_status'];
}
if ($action == 'approve') {
  $msg = $_REQUEST['approve_msg'];
  $f_id = $_REQUEST['f_id'];
  $menuid = $_REQUEST['menu_id'];
  $status = $_REQUEST['status'];
  $creator = $_REQUEST['creator'];
  
  $dept_id=getdeptid($con,$creator);

  $precustage = $_REQUEST['custage'];
  $stage_no = ($_REQUEST['custage']) + 1;



  $tot_stage=getTotalapprovalstage($con,$menuid,"","");


  $access_time = $_REQUEST['access_time'];
  $access_time_type = $_REQUEST['access_time_type'];

  $created_on = date('Y-m-d H:i:s');
  $sessionid = $_SESSION['ERP_SESS_ID'];

  $gettable = 'module_download_right_appr';
  $colfield1 = 'da_id';
  $colfield2 = 'action_by';
  $colfield3 = 'status';
  $refdata1 = $_GET['id'];
  
  if($dept_id!=""){
  $emp_ids = checkbutton($con,$menuid,$precustage,$status,"","",$dept_id,"",$gettable,$colfield1,$refdata1,$colfield2,$colfield3,$creat_by);

  if($emp_ids!=0){
  $emp_id_array=explode(",", $emp_ids);
  }else{
  $emp_id_array=array();
  }
  }else{
  $emp_ids=0;
  $emp_id_array=array();
  }
  
  $count_employee=count($emp_id_array);
  //exit;

  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $creatornm = $egqcr->fullname;

  $eqcr1 = "SELECT * FROM `mstr_emp` WHERE `id`=" . $creator . "";
  $efqcr1 = mysqli_query($con, $eqcr1);
  $egqcr1 = mysqli_fetch_object($efqcr1);
  $creatorname = $egqcr1->fullname;

  $approved_by=$sessionid;
  
  //print_r($emp_id_array);

  
$approve_date=date('Y-m-d H:i:s');
if($access_time_type==1){
$access_sec=($access_time*60)*60;
}else{
$access_sec=$access_time*60;
}

$approve_date_time=strtotime($approve_date);
$access_date_time=$approve_date_time+$access_sec;

$status_table="module_download_access";
$appr_dtl_table="module_download_right_appr";
$approve_culumn="approve_status";

if ($tot_stage == $stage_no) {
    $updt_status = $mstr_status;
    $set_string="";
} else if($tot_stage > $stage_no) {
  $updt_status = 2;
  $set_string="`act_by`='$sessionid',`stage_no`='$stage_no',`approve_date_time`='$approve_date_time',`access_date_time`='$access_date_time'";
}
$set_string="`act_by`='$sessionid',`stage_no`='$stage_no',`approve_date_time`='$approve_date_time',`access_date_time`='$access_date_time'";

$condition_string="`id` = '$f_id'";

$details_string="(action_by,message,da_id,status)VALUES('$sessionid','$msg','$f_id','1')";

$sql_query = Set_status_approval_details($con,$status_table,$appr_dtl_table,$approve_culumn,$updt_status,$set_string,$condition_string,$details_string,$sessionid);

  if ($sql_query==1) {
    for($i=0;$i<$count_employee;$i++){
      $count_employee=count($emp_id_array);
      if($count_employee>0){
          $notify_to_next_emp=$emp_id_array[$i];
        
      $notification = "Download Right Request from :  " . $creatorname . ""; //notification msg
      sendWfnotification($con, $notification, $f_id, "Download Right Approval", '', '', $notify_to_next_emp, "collection/unexe_dwnld_right.php?f_id=$f_id", $sessionid);
      }
    }

    $notificationmsg1 = "Download Right approved by approver :  " . $creatornm . ""; //notification msg
    sendWfnotification($con, $notificationmsg1, $f_id, "Download Right Approved", '', '', $creator, "collection/unexe_dwnld_right.php?f_id=$f_id", $sessionid);
    echo 1;
  }else{
    echo 2;
  }
}

if ($action == 'reject') {
  $msg = $_REQUEST['reject_msg'];
  $f_id = $_REQUEST['f_id'];
  $menuid = $_REQUEST['menu_id'];
  $status = $_REQUEST['status'];

  $precustage = $_REQUEST['custage'];
  $stage_no = ($_REQUEST['custage']) + 1;

  $updt_status = $mstr_status;

  $result = mysqli_query($con, "SELECT * FROM `module_download_access` WHERE id = " . $f_id . "");
  $all_fetch = mysqli_fetch_object($result);
  $creator = $all_fetch->request_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $approver_nm = $egqcr->fullname;

  $eqcr1 = "SELECT * FROM `mstr_emp` WHERE `id`=" . $creator . "";
  $efqcr1 = mysqli_query($con, $eqcr1);
  $egqcr1 = mysqli_fetch_object($efqcr1);
  $creatorname = $egqcr1->fullname;

  $status_table="module_download_access";
  $appr_dtl_table="module_download_right_appr";
  $approve_culumn="approve_status";

  $set_string="`act_by`='$sessionid'";

  $condition_string="`id` = '$f_id'";

  $details_string="(action_by,da_id,message,status)VALUES('$sessionid','$f_id','$msg','6')";

  $sql_query = Set_status_approval_details($con,$status_table,$appr_dtl_table,$approve_culumn,$updt_status,$set_string,$condition_string,$details_string,$sessionid);
  
  if ($sql_query) {
    $notificationmsg = "Download Right Cancelled by :  " . $approver_nm . ""; //notification msg
    sendWfnotification($con, $notificationmsg, $f_id, "Download Right", '', '',  $creator, "collection/unexe_dwnld_right.php?f_id=$f_id", $sessionid);
    echo 1;
  }
}

if ($action == 'hold') {
  $msg = $_REQUEST['hold_msg'];
  $hold_days = $_REQUEST['hold_days'];
  $f_id = $_REQUEST['f_id'];
  $menuid = $_REQUEST['menu_id'];
  $status = $_REQUEST['status'];

  $precustage = $_REQUEST['custage'];
  $stage_no = ($_REQUEST['custage']) + 1;

  $updt_status = $mstr_status;

  $access_time = $_REQUEST['access_time'];
  $access_time_type = $_REQUEST['access_time_type'];

  $result = mysqli_query($con, "SELECT * FROM `module_download_access` WHERE id = " . $f_id . "");
  $all_fetch = mysqli_fetch_object($result);
  $creator = $all_fetch->request_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $approver_nm = $egqcr->fullname;

  $eqcr1 = "SELECT * FROM `mstr_emp` WHERE `id`=" . $creator . "";
  $efqcr1 = mysqli_query($con, $eqcr1);
  $egqcr1 = mysqli_fetch_object($efqcr1);
  $creatorname = $egqcr1->fullname;
  

  $status_table="module_download_access";
  $appr_dtl_table="module_download_right_appr";
  $hold_table="master_hold_details";
  $approve_culumn="approve_status";

  $set_string="`act_by`='$sessionid'";

  $condition_string="`id` = '$f_id'";

  $release_date=date('Y-m-d', strtotime("+".$hold_days." days"));

  $details_string="(status_table,table_id,hold_by,message,days,menuid,release_date,entry_date)VALUES('$status_table','$f_id','$sessionid','$msg','$hold_days','$menuid','$release_date','$entry_date')";

  $history_string="(action_by,da_id,message,status)VALUES('$sessionid','$f_id','$msg','4')";

  $sql_query = Set_status_hold_details($con,$status_table,$hold_table,$approve_culumn,$appr_dtl_table,$updt_status,$set_string,$condition_string,$details_string,$history_string,$sessionid);

  if ($sql_query==1) {
    $notificationmsg = "Download Right for unexecutive order value Hold by :  " . $approver_nm . ""; //notification msg
    sendWfnotification($con, $notificationmsg, $f_id, "Download Right", '', '',  $creator, "collection/unexe_dwnld_right.php?f_id=$f_id", $sessionid);
    echo 1;
  }else{
    echo 2;
  }
}

if ($action == 'release') {
  $msg = $_REQUEST['relmsg'];
  //$hold_days = $_REQUEST['hold_days'];
  $f_id = $_REQUEST['f_id'];
  $menuid = $_REQUEST['menu_id'];
  $status = $_REQUEST['status'];

  $precustage = $_REQUEST['custage'];
  $stage_no = ($_REQUEST['custage']) + 1;

  $result = mysqli_query($con, "SELECT * FROM `module_download_access` WHERE id = " . $f_id . "");
  $all_fetch = mysqli_fetch_object($result);
  $creator = $all_fetch->request_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $approver_nm = $egqcr->fullname;

  $eqcr1 = "SELECT * FROM `mstr_emp` WHERE `id`=" . $creator . "";
  $efqcr1 = mysqli_query($con, $eqcr1);
  $egqcr1 = mysqli_fetch_object($efqcr1);
  $creatorname = $egqcr1->fullname;

  $status_table="module_download_access";
  $appr_dtl_table="module_download_right_appr";
  $hold_table="master_hold_details";
  $approve_culumn="approve_status";

  $set_string="`act_by`='$sessionid'";

  $condition_string="`id` = '$f_id'";

  $history_string="(action_by,da_id,message,status)VALUES('$sessionid','$f_id','$msg','0')";

  $sql_query = Set_status_release_details($con,$f_id,$status_table,$hold_table,$approve_culumn,$appr_dtl_table,$updt_status,$set_string,$condition_string,$history_string,$sessionid);

  if ($sql_query==1) {
    $notificationmsg = "Download Right for unexecutive order value Released by :  " . $approver_nm . ""; //notification msg
    sendWfnotification($con, $notificationmsg, $f_id, "Download Right", '', '',  $creator, "collection/unexe_dwnld_right.php?f_id=$f_id", $sessionid);
    echo 1;
  }else{
    echo 2;
  }
}
if ($action == 'intimation') {
  $msg = $_REQUEST['intimation_msg'];
  $f_id = $_REQUEST['f_id'];
  $menuid = $_REQUEST['menu_id'];

  $access_time = $_REQUEST['access_time'];
  $access_time_type = $_REQUEST['access_time_type'];

  $result = mysqli_query($con, "SELECT * FROM `module_download_access` WHERE id = " . $f_id . "");
  $all_fetch = mysqli_fetch_object($result);
  $creator = $all_fetch->request_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $approver_nm = $egqcr->fullname;

  $eqcr1 = "SELECT * FROM `mstr_emp` WHERE `id`=" . $creator . "";
  $efqcr1 = mysqli_query($con, $eqcr1);
  $egqcr1 = mysqli_fetch_object($efqcr1);
  $creatorname = $egqcr1->fullname;

  $query1="INSERT INTO module_download_right_appr (action_by,da_id,message,status)VALUES('$sessionid','$f_id','$msg','7')";
  $sql_query = mysqli_query($con, $query1);

  $status_table="module_download_access";
  $appr_dtl_table="module_download_right_appr";
  $intimation_table="master_intimation_details";
  //$approve_culumn="approve_status";

  $sql_query = Set_status_intimation_details($con,$f_id,$status_table,$intimation_table,$sessionid,$menuid,$msg);
  if ($sql_query==1) {
    $notificationmsg = "Download Right for unexecutive order value Intimation by :  " . $approver_nm . ""; //notification msg
    sendWfnotification($con, $notificationmsg, $f_id, "Download Right", '', '',  $creator, "collection/unexe_dwnld_right.php?f_id=$f_id", $sessionid);
    echo 1;
  }else{
    echo 2;
  }
}

if ($action == 'query') {
  $msg = $_REQUEST['query_msg'];
  $f_id = $_REQUEST['f_id'];
  $menuid = $_REQUEST['menu_id'];

  $access_time = $_REQUEST['access_time'];
  $access_time_type = $_REQUEST['access_time_type'];

  $result = mysqli_query($con, "SELECT * FROM `module_download_access` WHERE id = " . $f_id . "");
  $all_fetch = mysqli_fetch_object($result);
  $creator = $all_fetch->request_by;
  $query_to[]=$creator;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $approver_nm = $egqcr->fullname;

  $eqcr1 = "SELECT * FROM `mstr_emp` WHERE `id`=" . $creator . "";
  $efqcr1 = mysqli_query($con, $eqcr1);
  $egqcr1 = mysqli_fetch_object($efqcr1);
  $creatorname = $egqcr1->fullname;


  // $querydt = "UPDATE `module_download_access` SET `approve_status`='4',`currentapprovalstage`='$stage_no',`act_by`='$sessionid' WHERE id = " . $f_id . "";
  // $sqldt = mysqli_query($con, $querydt);
  $query_id="";
  $query1="INSERT INTO module_download_right_appr (action_by,da_id,message,status)VALUES('$sessionid','$f_id','$msg','8')";
  $sql_query = mysqli_query($con, $query1);

  $status_table="module_download_access";
  $appr_dtl_table="module_download_right_appr";
  $query_table="master_query_details";
  //$approve_culumn="approve_status";

  $sql_query = Set_status_query_details($con,$f_id,$status_table,$query_table,$sessionid,$menuid,$msg,$query_to,$query_id);
  if ($sql_query==1) {
    $notificationmsg = "Download Right for unexecutive order value Query by :  " . $approver_nm . ""; //notification msg
    sendWfnotification($con, $notificationmsg, $f_id, "Download Right", '', '',  $creator, "collection/unexe_dwnld_right.php?f_id=$f_id", $sessionid);
    echo 1;
  }else{
    echo 2;
  }
}

if ($action == 'query_reply') {
  $query_id = $_REQUEST['query_id'];
  $sl_id = $_REQUEST['sl_id'];
  $msg = $_REQUEST['query_msg'.$sl_id];
  $f_id = $_REQUEST['f_id'];
  $menuid = $_REQUEST['menu_id'];
  

  //$access_time = $_REQUEST['access_time'];
  //$access_time_type = $_REQUEST['access_time_type'];
  $result3 = mysqli_query($con, "SELECT * FROM `master_query_details` WHERE id = " . $query_id . "");
  $all_fetch3 = mysqli_fetch_object($result3);
  $query_by = $all_fetch3->query_by;

  $result = mysqli_query($con, "SELECT * FROM `module_download_access` WHERE id = " . $f_id . "");
  $all_fetch = mysqli_fetch_object($result);
  $creator = $all_fetch->request_by;
  if($creator!=$sessionid){
  $query_to[]=$creator;
  }else{
  $query_to[]=$query_by;
  }
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $approver_nm = $egqcr->fullname;

  $eqcr1 = "SELECT * FROM `mstr_emp` WHERE `id`=" . $creator . "";
  $efqcr1 = mysqli_query($con, $eqcr1);
  $egqcr1 = mysqli_fetch_object($efqcr1);
  $creatorname = $egqcr1->fullname;


  // $querydt = "UPDATE `module_download_access` SET `approve_status`='4',`currentapprovalstage`='$stage_no',`act_by`='$sessionid' WHERE id = " . $f_id . "";
  // $sqldt = mysqli_query($con, $querydt);

  $query1="INSERT INTO module_download_right_appr (action_by,da_id,message,status)VALUES('$sessionid','$f_id','$msg','8')";
  $sql_query = mysqli_query($con, $query1);

  $status_table="module_download_access";
  $appr_dtl_table="module_download_right_appr";
  $query_table="master_query_details";
  //$approve_culumn="approve_status";
  
  $sql_query = Set_status_query_details($con,$f_id,$status_table,$query_table,$sessionid,$menuid,$msg,$query_to,$query_id);
  
  if ($sql_query==1) {
    $notificationmsg = "Download Right for unexecutive order value Query by :  " . $approver_nm . ""; //notification msg
    sendWfnotification($con, $notificationmsg, $f_id, "Download Right", '', '',  $creator, "collection/unexe_dwnld_right.php?f_id=$f_id", $sessionid);
    echo 1;
  }else{
    echo 2;
  }
}



if ($action == 'audit') {
  $msg = $_REQUEST['audit_msg'];
  $f_id = $_REQUEST['f_id'];
  $menuid = $_REQUEST['menu_id'];

  $result = mysqli_query($con, "SELECT * FROM `module_download_access` WHERE id = " . $f_id . "");
  $all_fetch = mysqli_fetch_object($result);
  $creator = $all_fetch->request_by;
  $query_to[]=$creator;
  $emp_id1 = $_REQUEST['emp_id1'];
  $count_epm_id1=count($emp_id1);

  for($i=0;$i<$count_epm_id1;$i++){
    $query_to[]=$emp_id1[$i];
  }

  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $approver_nm = $egqcr->fullname;

  $eqcr1 = "SELECT * FROM `mstr_emp` WHERE `id`=" . $creator . "";
  $efqcr1 = mysqli_query($con, $eqcr1);
  $egqcr1 = mysqli_fetch_object($efqcr1);
  $creatorname = $egqcr1->fullname;


  // $querydt = "UPDATE `module_download_access` SET `approve_status`='4',`currentapprovalstage`='$stage_no',`act_by`='$sessionid' WHERE id = " . $f_id . "";
  // $sqldt = mysqli_query($con, $querydt);
  $query_id="";

  $status_table="module_download_access";
  $appr_dtl_table="module_download_right_appr";
  $audit_table="master_audit_details";
  //$approve_culumn="approve_status";

  $sql_query = Set_status_audit_details($con,$f_id,$status_table,$audit_table,$sessionid,$menuid,$msg,$query_to,$query_id);
  if ($sql_query==1) {

    for($a=0;$a<$count_epm_id1;$a++){
    
    $emp_id1=$query_to[$a];

    $notificationmsg = "Download Right for unexecutive order value Audit by :  " . $approver_nm . ""; //notification msg
    sendWfnotification($con, $notificationmsg, $f_id, "Download Right", '', '',  $emp_id1, "collection/unexe_dwnld_right.php?f_id=$f_id", $sessionid);
    }
    echo 1;
  }else{
    echo 2;
  }
}

if ($action == 'audit_reply') {
  $audit_id = $_REQUEST['audit_id'];
  $sl_id = $_REQUEST['sl_id'];
  $msg = $_REQUEST['audit_msg'.$sl_id];
  $f_id = $_REQUEST['f_id'];
  $menuid = $_REQUEST['reply_to'];
  $reply_to = $_REQUEST['reply_to'];
  

  //$access_time = $_REQUEST['access_time'];
  //$access_time_type = $_REQUEST['access_time_type'];
  $result3 = mysqli_query($con, "SELECT * FROM `master_audit_details` WHERE id = " . $audit_id . "");
  $all_fetch3 = mysqli_fetch_object($result3);
  $audit_by = $all_fetch3->audit_by;

  $result = mysqli_query($con, "SELECT * FROM `module_download_access` WHERE id = " . $f_id . "");
  $all_fetch = mysqli_fetch_object($result);
  $creator = $all_fetch->request_by;
  
  $audit_to[]=$reply_to;
  
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $approver_nm = $egqcr->fullname;

  $eqcr1 = "SELECT * FROM `mstr_emp` WHERE `id`=" . $creator . "";
  $efqcr1 = mysqli_query($con, $eqcr1);
  $egqcr1 = mysqli_fetch_object($efqcr1);
  $creatorname = $egqcr1->fullname;


  // $querydt = "UPDATE `module_download_access` SET `approve_status`='4',`currentapprovalstage`='$stage_no',`act_by`='$sessionid' WHERE id = " . $f_id . "";
  // $sqldt = mysqli_query($con, $querydt);

  //$query1="INSERT INTO module_download_right_appr (action_by,da_id,message,status)VALUES('$sessionid','$f_id','$msg','6')";
  //$sql_query = mysqli_query($con, $query1);

  $status_table="module_download_access";
  $appr_dtl_table="module_download_right_appr";
  $audit_table="master_audit_details";
  //$approve_culumn="approve_status";
  
  $sql_query = Set_status_audit_details($con,$f_id,$status_table,$audit_table,$sessionid,$menuid,$msg,$audit_to,$audit_id);
  
  if ($sql_query==1) {
    $notificationmsg = "Download Right for unexecutive order value Audit Reply by :  " . $approver_nm . ""; //notification msg
    sendWfnotification($con, $notificationmsg, $f_id, "Download Right", '', '',  $reply_to, "approvals/pendingapprovals.php", $sessionid);
    echo 1;
  }else{
    echo 2;
  }
}
?>