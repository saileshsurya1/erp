<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../approvalmatrixfunction.php');

if(isset($_REQUEST['itemsbmt'])) {
  $name         = $_REQUEST['item_name'];
  $matid        = $_REQUEST['itemname'];
  $UOM          = $_REQUEST['itemno'];
  $HSN          = $_REQUEST['itemcode'];
  $subtype      = $_REQUEST['itemtype'];
  $consumable   = $_REQUEST['consumable'];
  $description  = $_REQUEST['itemdesc'];
  $asset_type   = $_REQUEST['usertype'];
  $created_by   = $_SESSION['ERP_SESS_ID'];
  $itemmsg      = $_REQUEST['itemmsg'];
  $id               = $_POST['aset_id'];
  $reqaprvlmsg      = $_POST['itemmsg'];
 // $itemmsg          = $_POST['itemmsg'];
  $menuid           = $_POST['menu_id'];
  $status           = $_POST['status'];
  $stageno          = $_POST['stageno'];
  $created_on    = date("Y-m-d H:i:s");
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];
  if ($asset_type == 'Admin') {
    $asset_code = $_REQUEST['asetcode'];
  } else {
    $asset_code = '';
  }
  $inrtqry = "INSERT INTO `aset_item_creation`(`name`, `UOM`, `hsn`, `sub_type`, `consumable`, `description`, `asset_type`, `asset_code`, `prj_matid`, `status`,`aprvl_stage`, `reason`,`created_by`, `created_on`) VALUES ('$name', '$UOM','$HSN','$subtype','$consumable', '$description','$asset_type','$asset_code', '$matid','0','0','$itemmsg','$created_by','$created_on')";
  
  $sqlqry = mysqli_query($con, $inrtqry);
  $last_id = mysqli_insert_id($con);

  $query2 = "INSERT INTO `aset_item_msg_dtls`(`aset_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$last_id', '$created_by', '0', '0', '0','$itemmsg', '','$created_on','$ip_addrs')";

  $result2 = mysqli_query($con, $query2);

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
         //=========Work Flow Notification============

    $created_on = date('Y-m-d H:i:s');
    $page_url = "asset/asset_panel/asset_listing.php";
    $menuid = getMenuById($con,$page_url);
    $sessionid      = $_SESSION['ERP_SESS_ID'];
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    //$employeeid = $final_req->created_by;

     $stage_no = 0;
     $status = 0;
     $sessionid      = $_SESSION['ERP_SESS_ID'];
     $deptid = getdeptid($con,$sessionid);
     $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
     // $sqlqry = mysqli_multi_query($con, $inrtqry);  
     //$last_id = mysqli_insert_id($con);
     $qry = mysqli_query($con,"SELECT subtypenm FROM fin_grouping_subtype WHERE id = $subtype");
     $qry1 = mysqli_fetch_object($qry);
     $sub = $qry1->subtypenm;
     
     $notificationmsg = "Item named ".$name. " Under Sub Type " .$sub." is created by ".$created_by." under item details is waiting for approval in your side.";
     
     saveNotice($con, $last_id,"Item Details", '', "asset/asset_panel/asset_item_creation_view.php?id=" . $last_id . "&menuid=" . $menuid . "", '', $notificationmsg, $reciever, $sessionid, $created_on);

     //=========Work Flow Notification============
     
      echo "<script>alert('Item added Successfully.');window.location.replace('add_asset_item.php');</script>";
    }
}
         
          ////////////////////// Approval work for aset item details //////////////////////////////

if(isset($_POST['action'])) {
  //echo "<pre>"; print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/asset_listing.php';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['aset_id'];
  $itemsub        = $_POST['itemsub']; 
  $name           = $_REQUEST['item_name'];
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];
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
     $updstat = mysqli_query($con, "UPDATE `aset_item_creation` SET `aprvl_stage` = '11',`status`='1' WHERE `id`='$id'");

    $sql = mysqli_query($con, "INSERT INTO `aset_item_msg_dtls`(`aset_id`, `approved_by`, `status`, `app_status`,`stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','1','1','0','$message','$stage_remarks','$approval_date','$ip_addrs')");

  }else{
    $payreq_status = 2;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $updstat = mysqli_query($con, "UPDATE `aset_item_creation` SET  `aprvl_stage` = '".$newstage."', `status`='2' WHERE `id`='$id'");

    $sql = mysqli_query($con, "INSERT INTO `aset_item_msg_dtls`(`aset_id`, `approved_by`, `status`, `app_status`,`stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','1','2','$newstage','$message','$stage_remarks','$approval_date','$ip_addrs')");
  }
  if($updstat){
    $vendordetails = mysqli_query($con, "SELECT * FROM `aset_item_creation` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($vendordetails);

      if($final_req->status == 1){
          $sessionid = $_SESSION['ERP_SESS_ID'];
          $approval_date = date("Y-m-d H:i:s");
          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr = mysqli_query($con, $eqcr);
          $egqcr = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;
          $employeeid = $final_req->created_by;
          $last_id = $final_req->id;
          $notificationmsg = "Item named ".$name. " Under Sub Type " .$itemsub. " is Approved by " .$_SESSION['ERP_SESS_FULLNAME'];

         saveNotice($con, $last_id,"Item Details", '', "asset/asset_panel/add_asset_item.php?id=" . $last_id . "&menuid=" . $menuid . "", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
      }else if($final_req->status == 2){
        $url = 'asset/asset_panel/asset_listing.php';
        $menuid = getMenuById($con,$url);
        $status = $final_req->status;
        $sessid = $_SESSION['ERP_SESS_ID'];
        $sessionid      =  $final_req->created_by;
        $deptid = getdeptid($con,$sessionid);
        $employeeid = getapprover($con,$menuid,$newstage,$status,'','',$deptid,'',$sessionid);
        $last_id = $final_req->id;
        $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $created_by = $egqcr->fullname;

        $notificationmsg = "Item named ".$name. " Under Sub Type " .$itemsub. " is Approved by " .$_SESSION['ERP_SESS_FULLNAME']." under item details waiting for approval in your side.";

        saveNotice($con, $last_id,"Item Details", '', "asset/asset_panel/asset_item_creation_view.php?id=" . $last_id . "&menuid=" . $menuid . "", '', $notificationmsg, $employeeid, $sessid, $approval_date);

    }
  echo 1;
  }
}
if(isset($_POST['actionrecheck'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/asset_listing.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['aset_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $itemsub    = $_POST['itemsub']; 
  $name         = $_REQUEST['item_name'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_item_creation WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->aprvl_stage;
  $creator         = $stage_no_res->created_by;
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_item_creation` SET  `status`='3' WHERE id = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `aset_item_msg_dtls`(`aset_id`, `approved_by`, `status`, `app_status`,`stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','0','3','$stageNo','$message','','$approval_date','$ip_addrs')");

  
  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_item_msg_dtls` WHERE `aset_id` = '".$id."' AND `app_status` = '3'");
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
    
    $notificationmsg = "Item named ".$name. " Under Sub Type " .$itemsub. " is Rechecked by ".$_SESSION['ERP_SESS_FULLNAME'];

    saveNotice($con, $last_id,"Item Details", '', "asset/asset_panel/asset_listing.php?item_type=recheck", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);


     echo 1;
    } 
}
if(isset($_POST['actioncancel'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/asset_listing.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['aset_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $itemsub    = $_POST['itemsub']; 
  $name         = $_REQUEST['item_name'];
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_item_creation WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->aprvl_stage;
 //echo $fId= $stage_no_res->id; exit;  
  $creator         = $stage_no_res->created_by;
  //$last_id = $con->insert_id; 
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `aset_item_creation` SET  `status`='6' WHERE id = '$id'");
  
  $sql = mysqli_query($con, "INSERT INTO `aset_item_msg_dtls`(`aset_id`, `approved_by`, `status`, `app_status`,`stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','0','6','$stageNo','$message','','$approval_date','$ip_addrs')");

  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_item_msg_dtls` WHERE `aset_id` = '".$id."' AND `app_status` = '6'");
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

    $notificationmsg = "Item named ".$name. " Under Sub Type " .$itemsub." is Cancelled by ".$_SESSION['ERP_SESS_FULLNAME'];

    saveNotice($con, $last_id,"Item Details", '', "asset/asset_panel/add_asset_item.php", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
     
    } 
}
if(isset($_POST['actionhold'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/asset_listing.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['aset_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $itemsub    = $_POST['itemsub']; 
  $name         = $_REQUEST['item_name'];
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_item_creation WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->aprvl_stage;
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `aset_item_creation` SET  `status`='4' WHERE id = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `aset_item_msg_dtls`(`aset_id`, `approved_by`, `status`, `app_status`,`stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','0','4','$stageNo','$message','','$approval_date','$ip_addrs')");

  
  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_item_msg_dtls` WHERE `aset_id` = '".$id."' AND `app_status` = '4'");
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

    $notificationmsg = "Item named ".$name. " Under Sub Type " .$itemsub." is hold by ".$_SESSION['ERP_SESS_FULLNAME'];

    saveNotice($con, $last_id,"Item Details", '', "asset/asset_panel/add_asset_item.php", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    } 
}                 

?>
