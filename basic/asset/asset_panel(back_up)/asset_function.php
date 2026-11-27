<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../approvalmatrixfunction.php');

if(isset($_REQUEST['itemsbmt'])) {
//echo "<pre>"; print_r($_REQUEST); exit;
  $name = $_REQUEST['item_name'];
  $matid = $_REQUEST['itemname'];
  $UOM = $_REQUEST['itemno'];
  $HSN = $_REQUEST['itemcode'];
  $subtype = $_REQUEST['itemtype'];
  $consumable = $_REQUEST['consumable'];
  $description = $_REQUEST['itemdesc'];
  $asset_type = $_REQUEST['usertype'];
  $created_by = $_SESSION['ERP_SESS_ID'];
  if ($asset_type == 'Admin') {
    $asset_code = $_REQUEST['asetcode'];
  } else {
    $asset_code = 'Not given';
  }
  $inrtqry = "INSERT INTO `aset_item_creation` (`name`, `UOM`, `hsn`, `sub_type`,`consumable`,`description`,`asset_type`,`asset_code`,`prj_matid`,`stage`,`status`,`created_by`) VALUES ('$name', '$UOM','$HSN','$subtype','$consumable', '$description','$asset_type','$asset_code', '$matid','0','0','$created_by')";
  //echo $inrtqry; exit;
  $sqlqry = mysqli_query($con, $inrtqry); 
  $last_id = mysqli_insert_id($con);
  $category = count($_REQUEST['category']); 
  for ($i = 0; $i < $category; $i++) {
    $k = $i + 1;
    // $k;
    $category_item = mysqli_real_escape_string($con, $_REQUEST['category'][$i]);
    if ($category_item != '') {
      if (isset($_REQUEST['sub_category' . $k])) {
        $subcategory = count($_REQUEST['subcategory' . $k]);
        for ($j = 0; $j < $subcategory; $j++) {


          $subcategory_item = mysqli_real_escape_string($con, $_REQUEST['subcategory' . $k][$j]);

          if ($subcategory_item != '') {
            $category_insert = mysqli_query($con, "INSERT INTO `asset_category` (`asset_id`, `category`, `sub_category`,`status`) VALUES ('$last_id ','$category_item', '$subcategory_item','1')");
          }
        }
      } else {
        $category_insert = mysqli_query($con, "INSERT INTO `asset_category` (`asset_id`, `category`,`status`) VALUES ('$last_id ','$category_item','1')");
      }
    }
  }
  
  if ($sqlqry) {
    //echo "<script>alert(1)</script>";
         //=========Work Flow Notification============
    $created_on = date('Y-m-d H:i:s');
    $page_url = "assets/asset_panel/listing.php";
    $menuid = getMenuById($con,$page_url);
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

     $stage_no = 0;
     $status = 0;
     $deptid = getdeptid($con,$sessionid);
     $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
     $notificationmsg = "Asset is Created  by :  " . $created_by . " and pending for 1st stage Approval in your side. "; //notification msg

     sendWfnotification($con, $notificationmsg, $last_id, "Asset", '', '',  $reciever, "assets/asset_panel/listing.php?id=" . $last_id . "&menuid=" . $menuid . "", $sessionid);
     //saveNotice($con, $tar_id, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
     //=========Work Flow Notification============
     
      echo "<script>alert('Asset notification send Successfully.');window.location.replace('add_asset_item.php');</script>";
     exit();
    }
}
         
          ////////////////////// Approval work for aset item details //////////////////////////////

if(isset($_POST['action'])) {
  // print_r($_POST); exit;
  $id               = $_POST['aset_id'];
  $reqaprvlmsg      = $_POST['msg'];
  $menuid           = $_POST['menu_id'];
  $status           = $_POST['status'];
  $stageno          = $_POST['stageno'];
  $approval_date    = date("Y-m-d H:i:s");
  $approved_by      = $_SESSION['ERP_SESS_ID'];
  $approval_sqry    = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
  $getapproval      = mysqli_fetch_object($approval_sqry);
  $parent_id        = $getapproval->id;
  $financial_status = $getapproval->financial_status;
  $cash_range       = $getapproval->cash_range_req;
  
  if($financial_status == '0'){
   $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");
   $stage_count = mysqli_num_rows($approval_sqrydtls); 
   $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);

  }else if($financial_status == '1' && $cash_range == '1'){
  $amount_fatch = mysqli_query($con,"SELECT * FROM fin_all_pay_request WHERE `id`='$allpayreqid'");
  $amount_data = $getapproval=mysqli_fetch_object($amount_fatch);
  $request_amount = $amount_data->payreq_amt;
  $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");
  $stage_count = mysqli_num_rows($approval_sqrydtls); 
  //print_r($stage_count);exit;
  $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);
  }
$newstage = $getapproval_emp->stage_no;//stage number
$remarksdetails = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '".$newstage."'"); 
$stageremarks=mysqli_fetch_object($remarksdetails);
$stage_remarks = $stageremarks->remarks;
  if ($stage_count == 0) {

       $payreq_status = 1;

  }else{
      $payreq_status = 2;
  }
  if ($stage_count == '0') {
     $updstat = mysqli_query($con, "UPDATE `aset_item_creation` SET `stage` = '11',`status`='1' WHERE `id`='$id'");
     
     //$sql = mysqli_query($con, "INSERT INTO `hr_arrear_mstr_dtls` (`arrear_mstr_id`, `message`, `stage_no`, `remarks`, `approved_status`, `approval_date`, `approved_by`,`emp_name`) VALUES ('$id', '$reqaprvlmsg', '$newstage', '$stage_remarks', '1', '$approval_date', '$approved_by', '$approved_by')");
     $sql = mysqli_query($con, "INSERT INTO `aset_item_msg_dtls`(`aset_id`, `msg_by`, `app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`, `status`, `emp_name`) VALUES ('$id','$approved_by','1','$newstage','$reqaprvlmsg','$stage_remarks','$approval_date','','$approved_by')");

// $final_ap_date = mysqli_query($con, "UPDATE `fin_payment_request` SET `final_approved_date`='$created_on' WHERE `id`='$payreqid'");

  }else{
    $updstat = mysqli_query($con, "UPDATE `aset_item_creation` SET  `stage` = '".$newstage."', `status`='2' WHERE `id`='$id'");
         
    //$sql = mysqli_query($con, "INSERT INTO `hr_arrear_mstr_dtls` (`arrear_mstr_id`, `message`, `stage_no`, `remarks`, `approved_status`, `approval_date`, `approved_by`,`emp_name`) VALUES ('$id', '$reqaprvlmsg', '$newstage', '$stage_remarks', '2', '$approval_date', '$approved_by', '$approved_by')");
    $sql = mysqli_query($con, "INSERT INTO `aset_item_msg_dtls`(`aset_id`, `msg_by`, `app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`, `status`, `emp_name`) VALUES ('$id','$approved_by','2','$newstage','$reqaprvlmsg','$stage_remarks','$approval_date','','$approved_by')");
  }
  if($updstat){
    $vendordetails = mysqli_query($con, "SELECT * FROM `aset_item_creation` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($vendordetails);
      if($final_req->status == 1){
         $employeeid = $final_req->created_by;
         $last_id = $final_req->id;
         $notificationmsg = "Asset Request Approved By ".$_SESSION['ERP_SESS_FULLNAME'];
         sendWfnotification($con,$notificationmsg,$last_id,"Asset",'','',$employeeid,"assets/asset_panel/listing.php",'');
      }elseif($final_req->status == 2){
        $url = 'asset/asset_panel/asset_listing.php';
        $menuid = getMenuById($con,$url);
        $status = $final_req->status;
        $employeeid = getapprover($con,$menuid,$newstage,$status);
        $last_id = $final_req->id;
        $notificationmsg = "Asset is Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
       sendWfnotification($con,$notificationmsg,$last_id,"Asset",'','',$employeeid,"assets/asset_panel/listing.php",'');
    }
  echo 1;
  }
}

if(isset($_POST['actionrecheck'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID'];
  $url            = 'asset/asset_panel/asset_listing.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['aset_id'];
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_item_creation WHERE id = '$id'");
  $stage_no_res = mysqli_fetch_object($check_stage_no);
  $stageNo = $stage_no_res->stage;

  $creator = $stage_no_res->created_by;

  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_item_creation` SET  `status`='3' WHERE id = '$id'");
  
  //$sql="INSERT INTO `hr_arrear_mstr_dtls`(`arrear_mstr_id`, `message`, `stage_no`, `approved_status`, `approval_date`, `emp_name`) VALUES ('$id','$message','$stageNo','3','$approval_date','$sessionid')";

  $sql = mysqli_query($con, "INSERT INTO `aset_item_msg_dtls`(`aset_id`, `msg_by`, `app_status`, `stage_no`, `msg`,`created_on`, `status`, `emp_name`) VALUES ('$id','$emp_name','3','$stageNo','$message','$approval_date','3','$emp_name')");
  
  $result = mysqli_query($con,$sql);
  
  if($result) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_item_msg_dtls` WHERE `aset_id` = '".$id."' AND `status` = '3'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_item_creation` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $notificationmsg = "Asset is rechecked  by :  " . $created_by ; //notification msg
    sendWfnotification($con,$notificationmsg,$last_id,"Asset",'','',$requestbyid,"assets/aset_panel/listing.php",'');

     echo 1;
    } 
}
if(isset($_POST['actioncancel'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID'];
  $url            = 'asset/asset_panel/asset_listing.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['aset_id'];
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_item_creation WHERE id = '$id'");
  $stage_no_res = mysqli_fetch_object($check_stage_no);
  $stageNo = $stage_no_res->stage;

  $creator = $stage_no_res->created_by;

  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_item_creation` SET  `status`='6' WHERE id = '$id'");
  
  //$sql="INSERT INTO `hr_arrear_mstr_dtls`(`arrear_mstr_id`, `message`, `stage_no`, `approved_status`, `approval_date`, `emp_name`) VALUES ('$id','$message','$stageNo','3','$approval_date','$sessionid')";

  $sql = mysqli_query($con, "INSERT INTO `aset_item_msg_dtls`(`aset_id`, `msg_by`, `app_status`, `stage_no`, `msg`,`created_on`, `status`, `emp_name`) VALUES ('$id','$emp_name','6','$stageNo','$message','$approval_date','6','$emp_name')");
  
  $result = mysqli_query($con,$sql);
  
  if($result) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_item_msg_dtls` WHERE `aset_id` = '".$id."' AND `status` = '6'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_item_creation` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $notificationmsg = "Asset is cancelled  by :  " . $created_by ; //notification msg
    sendWfnotification($con,$notificationmsg,$last_id,"Asset",'','',$requestbyid,"assets/aset_panel/listing.php",'');

     echo 1;
    } 
}
if(isset($_POST['actionhold'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID'];
  $message        = $_POST['msg'];
  $id           = $_POST['aset_id'];
  $status         = $_POST['status'];
  $stageno         = $_POST['stageno'];
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];

  $sql = mysqli_query($con, "INSERT INTO `aset_item_msg_dtls`(`aset_id`, `msg_by`, `app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`, `status`, `emp_name`) VALUES ('$id','approved_by','4','$newstage','$reqaprvlmsg','$stage_remarks','$approval_date','','$approved_by')");

  $result = mysqli_query($con,$sql);
  if($result) {
    $fnlstat = mysqli_query($con, "UPDATE `aset_item_creation` SET `status`='4' WHERE `id`='".$id."'");
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_item_msg_details` WHERE `aset_id` = '".$id."' AND `status` = '4'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_item_creation` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    /*notification */
    $notificationmsg = "Asset is rechecked  by :  " . $created_by ; //notification msg
    sendWfnotification($con,$notificationmsg,$last_id,"Asset",'','',$requestbyid,"assets/asset_panel/listing.php",'');  
    }  
}                     

?>
