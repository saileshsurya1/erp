<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../../approvalmatrixfunction.php');

  ////////////////////// Approval work for aset item details //////////////////////////////

if(isset($_POST['action'])) {
 // echo "<pre>"; print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/recovery/recovery_list.php';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $id             = $_POST['recovery_id'];
  $asset_no       = $_POST['asset_no']; 

  // $name           = $_REQUEST['item_name'];
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $ip_addrs = $_SERVER['REMOTE_ADDR'];   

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
     $updstat = mysqli_query($con, "UPDATE `aset_recovery` SET `stage_no` = '11',`appr_status`='1' WHERE `id`='$id'");
     $updstat = mysqli_query($con,"UPDATE `aset_stock_assaignment` SET `status`='0',`recovery_date`='$approval_date',`rcvry_sts`='0' WHERE `asset_no` = '$asset_no' ORDER BY id DESC LIMIT 1");

    $sql = mysqli_query($con, "INSERT INTO `aset_recovery_msg_dtls`( `recovery_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id', '$emp_name', '1', '1', '0','$message', '$stage_remarks','$approval_date','$ip_addrs')");

  }else{
    $payreq_status = 2;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $updstat = mysqli_query($con, "UPDATE `aset_recovery` SET  `stage_no` = '".$newstage."', `appr_status`='2' WHERE `id`='$id'");

    $sql = mysqli_query($con, "INSERT INTO `aset_recovery_msg_dtls`( `recovery_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id', '$emp_name', '1', '2', '$newstage','$message', '$stage_remarks','$approval_date','$ip_addrs')");
  }
  if($updstat){
    $vendordetails = mysqli_query($con, "SELECT id,appr_status,recovered_by FROM `aset_recovery` WHERE `id` = '".$id."'");

    $final_req = mysqli_fetch_object($vendordetails);
      if($final_req->appr_status == 1){
          $sessionid = $_SESSION['ERP_SESS_ID'];
          
          $eqcr = "SELECT id,fullname FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr = mysqli_query($con, $eqcr);
          $egqcr = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;
          $sessid = $_SESSION['ERP_SESS_ID'];
          $employeeid = $final_req->recovered_by;
          $asset_no       = $_POST['asset_no']; 
         $last_id = $final_req->id;
         $aset_qry = mysqli_query($con,"SELECT x.*,y.auto_serial as auto_serial,y.description,z.fullname FROM `aset_recovery` x, `aset_stock_entry` y,mstr_emp z WHERE x.`asset_no` = y.`auto_serial` AND x.asset_no = '$asset_no' AND x.recovered_from = z.id ORDER BY x.id DESC");
     
       $aset_name = mysqli_fetch_object($aset_qry);
        
        $notificationmsg = "Asset named ".$aset_name->description." recovered from ".$aset_name->fullname." is Approved by ".$_SESSION['ERP_SESS_FULLNAME'];

        saveNotice($con, $last_id, "Recovery", '', "asset/asset_panel/recovery/recovery_list.php?id=" . $last_id . "&menuid=" . $menuid . "", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
      }else if($final_req->appr_status == 2){
        $url = 'asset/asset_panel/recovery/recovery_list.php';
        $menuid = getMenuById($con,$url);
        $status = $final_req->appr_status;
        $sessid = $_SESSION['ERP_SESS_ID'];
        $sessionid      =  $final_req->recovered_by;
        $deptid = getdeptid($con,$sessionid);
        //$employeeid = getapprover($con,$menuid,$newstage,$status);
        //$employeeid = getapprover($con,$menuid,$newstage,$status,'','',$deptid,$sessionid);
        $employeeid = getapprover($con,$menuid,$newstage,$status,'','',$deptid,'',$sessionid);
        $last_id = $final_req->id;
        $eqcr = "SELECT id,fullname FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $created_by = $egqcr->fullname;
        $asset_no       = $_POST['asset_no'];
        $aset_qry = mysqli_query($con,"SELECT x.id,x.asset_no,x.recovered_from,y.auto_serial as auto_serial,y.description,z.fullname FROM `aset_recovery` x, `aset_stock_entry` y,mstr_emp z WHERE x.`asset_no` = y.`auto_serial` AND x.asset_no = '$asset_no' AND x.recovered_from = z.id ORDER BY x.id DESC");

       $aset_name = mysqli_fetch_object($aset_qry);
        
        $notificationmsg = "Asset named ".$aset_name->description." recovered from ".$aset_name->fullname." is recovered by ".$created_by." is Approved by ".$_SESSION['ERP_SESS_FULLNAME']." waiting for approval in your side.";
        
        saveNotice($con, $last_id, "Recovery", '', "asset/asset_panel/recovery/recovery_view.php?id=" . $last_id . "&menuid=" . $menuid . "", '', $notificationmsg, $employeeid, $sessionid, $approval_date);

    }
  echo 1;
  }
}
if(isset($_POST['actionrecheck'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/recovery/recovery_list.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $id             = $_POST['recovery_id']; 
  $asset_no       = $_POST['asset_no']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $description    = $_POST['itemdesc']; 
  $name           = $_REQUEST['item_name'];
  $ip_addrs       = $_SERVER['REMOTE_ADDR'];

  $check_stage_no = mysqli_query($con, "SELECT id,stage_no,recovered_by FROM aset_recovery WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage_no;
 //echo $fId= $stage_no_res->id; exit;  
  $creator         = $stage_no_res->recovered_by;
  //$last_id = $con->insert_id; 
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `aset_recovery` SET  `appr_status`='3' WHERE id = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `aset_recovery_msg_dtls`( `recovery_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','0','3','$stageNo','$message','','$approval_date','$ip_addrs')");

  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT id,approved_by FROM `aset_recovery_msg_dtls` WHERE `recovery_id` = '".$id."' AND `app_status` = '3'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT id,fullname FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='".$final_req->approved_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT id,recovered_by FROM `aset_recovery` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->recovered_by;//created by this person

    $aset_qry = mysqli_query($con,"SELECT x.id,x.asset_no,x.recovered_from,y.auto_serial as auto_serial,y.description,z.fullname FROM `aset_recovery` x, `aset_stock_entry` y,mstr_emp z WHERE x.`asset_no` = y.`auto_serial` AND x.asset_no = '$asset_no' AND x.recovered_from = z.id ORDER BY x.id DESC");
       $aset_name = mysqli_fetch_object($aset_qry);
        
    $notificationmsg = "Asset named ".$aset_name->description." recovered from ".$aset_name->fullname." is rechecked by ".$_SESSION['ERP_SESS_FULLNAME'];

    saveNotice($con, $last_id, "Recovery", '', "asset/asset_panel/recovery/recovery_appr.php?recov_type=recheck", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
     
    } 
}
if(isset($_POST['actioncancel'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/recovery/recovery_list.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $id             = $_POST['recovery_id']; 
  $asset_no       = $_POST['asset_no']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $description    = $_POST['itemdesc']; 
  $name           = $_REQUEST['item_name'];
  $ip_addrs       = $_SERVER['REMOTE_ADDR'];

  $check_stage_no = mysqli_query($con, "SELECT id,stage_no,recovered_by FROM aset_recovery WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage_no;
 //echo $fId= $stage_no_res->id; exit;  
  $creator         = $stage_no_res->recovered_by;
  //$last_id = $con->insert_id; 
  $eqcr = "SELECT id,fullname FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `aset_recovery` SET  `appr_status`='6' WHERE id = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `aset_recovery_msg_dtls`( `recovery_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','0','6','$stageNo','$message','','$approval_date','$ip_addrs')");

  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT id,approved_by FROM `aset_recovery_msg_dtls` WHERE `recovery_id` = '".$id."' AND `app_status` = '6'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT id,fullname FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='".$final_req->approved_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT id,recovered_by FROM `aset_recovery` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->recovered_by;//created by this person

    $aset_qry = mysqli_query($con,"SELECT x.id,x.asset_no,x.recovered_from,y.auto_serial as auto_serial,y.description,z.fullname FROM `aset_recovery` x, `aset_stock_entry` y,mstr_emp z WHERE x.`asset_no` = y.`auto_serial` AND x.asset_no = '$asset_no' AND x.recovered_from = z.id ORDER BY x.id DESC");
       $aset_name = mysqli_fetch_object($aset_qry);
        
    $notificationmsg = "Asset named ".$aset_name->description." recovered from ".$aset_name->fullname." is Cancelled by ".$_SESSION['ERP_SESS_FULLNAME'];

    saveNotice($con, $last_id, "Recovery", '', "asset/asset_panel/recovery/recovery_list.php", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
     
    } 
}
if(isset($_POST['actionhold'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/recovery/recovery_list.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $id             = $_POST['recovery_id']; 
  $asset_no       = $_POST['asset_no']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $description    = $_POST['itemdesc']; 
  $name           = $_REQUEST['item_name'];
  $ip_addrs       = $_SERVER['REMOTE_ADDR'];

  $check_stage_no = mysqli_query($con, "SELECT id,stage_no,recovered_by FROM aset_recovery WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage_no;
 //echo $fId= $stage_no_res->id; exit;  
  $creator         = $stage_no_res->recovered_by;
  //$last_id = $con->insert_id; 
  $eqcr = "SELECT id,fullname FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `aset_recovery` SET  `appr_status`='4' WHERE id = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `aset_recovery_msg_dtls`( `recovery_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','0','4','$stageNo','$message','','$approval_date','$ip_addrs')");

  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT id,approved_by FROM `aset_recovery_msg_dtls` WHERE `recovery_id` = '".$id."' AND `app_status` = '4'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT id,fullname FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='".$final_req->approved_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT id,recovered_by FROM `aset_recovery` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->recovered_by;//created by this person

    $aset_qry = mysqli_query($con,"SELECT x.id,x.asset_no,x.recovered_from,y.auto_serial as auto_serial,y.description,z.fullname FROM `aset_recovery` x, `aset_stock_entry` y,mstr_emp z WHERE x.`asset_no` = y.`auto_serial` AND x.asset_no = '$asset_no' AND x.recovered_from = z.id ORDER BY x.id DESC");
       $aset_name = mysqli_fetch_object($aset_qry);
        
    $notificationmsg = "Asset named ".$aset_name->description." recovered from ".$aset_name->fullname." is hold by ".$_SESSION['ERP_SESS_FULLNAME'];
        
    saveNotice($con, $last_id, "Recovery", '', "asset/asset_panel/recovery/recovery_list.php", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
     
    } 
}                

?>
