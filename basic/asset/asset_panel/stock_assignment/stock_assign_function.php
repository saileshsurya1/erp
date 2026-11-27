<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../../approvalmatrixfunction.php');

if(isset($_POST['action'])) {
  //echo "<pre>"; print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/stock_assignment/stock_assign.php';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $stock_id       = $_POST['stock_assign_id'];
  $id             = $_POST['id'];
  $description    = $_POST['description']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $ip_addrs       = $_SERVER['REMOTE_ADDR'];
 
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
       $updstat = mysqli_query($con, "UPDATE `aset_stock_assaignment` SET `status`='1',`appr_status`='1',`stage` = '11' WHERE `asset_no`='$stock_id' AND `id`='$id'");


     $sql = mysqli_query($con, "INSERT INTO `aset_stock_assign_msg_dtls`(`stock_assign_id`, `approved_by`,`status`,`app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','1','1','0','$message','$stage_remarks','$approval_date','$ip_addrs')");


  }else{
    $payreq_status = 2;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $updstat = mysqli_query($con, "UPDATE `aset_stock_assaignment` SET  `stage` = '".$newstage."', `appr_status`='2' WHERE `asset_no`='$stock_id' AND `id`='$id'");

         
    $sql = mysqli_query($con, "INSERT INTO `aset_stock_assign_msg_dtls`(`stock_assign_id`, `approved_by`,`status`,`app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','1','2','$newstage','$message','$stage_remarks','$approval_date','$ip_addrs')");
  }
  if($updstat){
    $vendordetails = mysqli_query($con, "SELECT * FROM `aset_stock_assaignment` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($vendordetails);
      if($final_req->appr_status == 1){
          $sessionid = $_SESSION['ERP_SESS_ID'];
          $sessid = $_SESSION['ERP_SESS_ID'];
          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr = mysqli_query($con, $eqcr);
          $egqcr = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;
          $employeeid = $final_req->created_by;
          $last_id = $final_req->id;
          $qtr = mysqli_query($con, "SELECT x.*, y.* FROM  aset_stock_entry  x, aset_item_creation  y WHERE  x.auto_serial = '$stock_id' AND x.item_name = y.id");
          $fetch = mysqli_fetch_object($qtr);
        
          $msg1 = "Asset named ".$description." with asset no.".$stock_id." approved by ".$_SESSION['ERP_SESS_FULLNAME'];
         // sendWfnotification($con,$msg1,$last_id,"stock assignment",'','',$employeeid,"asset/asset_panel/stock_assign.php",$sessid);

         saveNotice($con, $last_id, "stock assign", '', "asset/asset_panel/stock_assignment/manage_stock_assign.php?id=" . $last_id . "&menuid=" . $menuid . "", '', $msg1, $employeeid, $sessionid, $approval_date);


      }elseif($final_req->appr_status == 2){
        $url = 'asset/asset_panel/stock_assignment/stock_assign.php';
        $menuid = getMenuById($con,$url);
        $sessid = $_SESSION['ERP_SESS_ID'];
        $sessionid      =  $final_req->created_by;
        $deptid = getdeptid($con,$sessionid);
        $status = $final_req->appr_status;
        $employeeid = getapprover($con,$menuid,$newstage,$status,'','',$deptid,'',$sessionid);
        $last_id = $final_req->id;
        $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $created_by = $egqcr->fullname;
        $description    = $_POST['description'];
        $stock_id       = $_POST['stock_assign_id'];

        $qtr = mysqli_query($con, "SELECT x.*, y.*, FROM  aset_stock_entry  x, aset_item_creation  y WHERE  x.auto_serial = '$stock_id' AND x.item_name = y.id");
        $fetch = mysqli_fetch_object($qtr);
      $msg1 =  "Asset named ".$description." with asset no. ".$stock_id." approved by ".$_SESSION['ERP_SESS_FULLNAME']." and waiting for approval in your side.";

       // sendWfnotification($con,$msg1,$last_id,"stock assignment",'','',$employeeid,"asset/asset_panel/stock_assign.php",$sessid);

      saveNotice($con, $last_id, "stock assign", '', "asset/asset_panel/stock_assignment/stock_assaign_view.php?aset_no=" . $stock_id . "&id=" . $last_id . "", '', $msg1, $employeeid, $sessionid, $approval_date);

    }
  echo 1;
  }
}


if(isset($_POST['actioncancel'])) {
    //echo"<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/stock_assignment/stock_assign.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $stock_id       = $_POST['stock_assign_id'];
  $description    = $_POST['description'];
  $id             = $_POST['id'];
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $ip_addrs       = $_SERVER['REMOTE_ADDR'];
  
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_stock_assaignment WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_stock_assaignment` SET `status`='0',`appr_status`='6' WHERE id = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `aset_stock_assign_msg_dtls`(`stock_assign_id`, `approved_by`, `status`,`app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','1','6','$stageNo','$message','$stage_remarks','$approval_date','$ip_addrs')");

  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_stock_assign_msg_dtls` WHERE `stock_assign_id` = '".$id."' AND `app_status` = '6'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->approved_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_stock_assaignment` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    
      $qtr = mysqli_query($con, "SELECT x.*, y.*, FROM  aset_stock_entry  x, aset_item_creation  y WHERE  x.auto_serial = '$stock_id' AND x.item_name = y.id");
        $fetch = mysqli_fetch_object($qtr);
    $notificationmsg = "Asset named ".$description." with asset no. ".$stock_id." cancelled by ".$_SESSION['ERP_SESS_FULLNAME']."" ; //notification msg

    // sendWfnotification($con,$notificationmsg,$last_id,"stock assignment",'','',$requestbyid,"asset/asset_panel/manage_stock_assign.php",$sessionid);

    saveNotice($con, $last_id, "stock assign", '', "asset/asset_panel/stock_assignment/manage_stock_assign.php", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

     echo 1;
    } 
}


if(isset($_POST['actionhold'])) {
    //echo"<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/stock_assignment/stock_assign.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $stock_id       = $_POST['stock_assign_id'];
  $description    = $_POST['description'];
  $id             = $_POST['id'];
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $ip_addrs       = $_SERVER['REMOTE_ADDR'];
 
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_stock_assaignment WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_stock_assaignment` SET `appr_status`='4' WHERE id = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `aset_stock_assign_msg_dtls`(`stock_assign_id`, `approved_by`, `status`,`app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','1','4','$stageNo','$message','$stage_remarks','$approval_date','$ip_addrs')");

  $result = mysqli_query($con,$sql);
  
  if($sql) {
     $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_stock_assign_msg_dtls` WHERE `stock_assign_id` = '".$id."' AND `app_status` = '4'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->approved_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_stock_assaignment` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    
      $qtr = mysqli_query($con, "SELECT x.*, y.*, FROM  aset_stock_entry  x, aset_item_creation  y WHERE  x.auto_serial = '$stock_id' AND x.item_name = y.id");
        $fetch = mysqli_fetch_object($qtr);
    $notificationmsg = "Asset named ".$description." with asset no. ".$stock_id." hold by ".$_SESSION['ERP_SESS_FULLNAME']."" ; //notification msg

    // sendWfnotification($con,$notificationmsg,$last_id,"stock assignment",'','',$requestbyid,"asset/asset_panel/stock_assign.php",$sessionid);

    saveNotice($con, $last_id, "stock assign", '', "asset/asset_panel/stock_assignment/stock_assign.php?stocasgn_type=hold", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

     echo 1;
    } 
}


if(isset($_POST['actionrecheck'])) {
    //echo"<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/stock_assignment/stock_assign.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $stock_id       = $_POST['stock_assign_id'];
  $description    = $_POST['description'];
  $id             = $_POST['id'];
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $ip_addrs       = $_SERVER['REMOTE_ADDR'];
 
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_stock_assaignment WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $creator         = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_stock_assaignment` SET `appr_status`='3' WHERE id = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `aset_stock_assign_msg_dtls`(`stock_assign_id`, `approved_by`, `status`,`app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','1','3','$stageNo','$message','$stage_remarks','$approval_date','$ip_addrs')");

  $result = mysqli_query($con,$sql);
  
  if($sql) {
     $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_stock_assign_msg_dtls` WHERE `stock_assign_id` = '".$id."' AND `app_status` = '3'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->approved_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_stock_assaignment` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    
      $qtr = mysqli_query($con, "SELECT x.*, y.*, FROM  aset_stock_entry  x, aset_item_creation  y WHERE  x.auto_serial = '$stock_id' AND x.item_name = y.id");
        $fetch = mysqli_fetch_object($qtr);
    $notificationmsg = "Asset named ".$description." with asset no. ".$stock_id." rechecked by ".$_SESSION['ERP_SESS_FULLNAME']."" ; //notification msg

    // sendWfnotification($con,$notificationmsg,$last_id,"stock assignment",'','',$requestbyid,"asset/asset_panel/stock_assign.php",$sessionid);

    saveNotice($con, $last_id, "stock assign", '', "asset/asset_panel/stock_assignment/stock_assign.php?stocasgn_type=recheck", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

     echo 1;
    } 
}
?>