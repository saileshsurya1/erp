<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../approvalmatrixfunction.php');


if(isset($_POST['action'])) {
 // echo "<pre>"; print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/maintenance_list.php';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['maintain_id'];
  $approval_date  = date("Y-m-d H:i:s");
  $date           = date('Y-m-d ');
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $asset_no       = $_POST['aset_id'];
  $total_cost     = $_POST['estimated_cost'];
  $hid_no         = $_POST['hid_no'];
  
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
     $updstat = mysqli_query($con, "UPDATE `aset_req_details` SET `stage_no` = '11',`appr_status`='1',`total_amount`='$total_cost' WHERE `id`='$id'");

     $sql = mysqli_query($con, "INSERT INTO `aset_req_to`(`req_id`, `req_by`, `req_to`, `date`, `status`, `app_status`, `stage_no`, `stage_remark`,`message`) VALUES ('$id', '$emp_name','0', '$approval_date','0','1','0','$stage_remarks','$message')");

  }else{
    $payreq_status = 2;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $updstat = mysqli_query($con, "UPDATE `aset_req_details` SET  `stage_no` = '".$newstage."', `appr_status`='2',`total_amount`='$total_cost' WHERE `id`='$id'");

    $sql = mysqli_query($con, "INSERT INTO `aset_req_to`(`req_id`, `req_by`, `req_to`, `date`, `status`, `app_status`, `stage_no`, `stage_remark`,`message`) VALUES ('$id', '$emp_name','0', '$approval_date','0','2','$newstage','$stage_remarks','$message')");
  }
  if($updstat){
    $vendordetails = mysqli_query($con, "SELECT * FROM `aset_req_details` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($vendordetails);
      if($final_req->appr_status == 1){
          $sessionid = $_SESSION['ERP_SESS_ID'];
          
          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $final_req->created_by . "";
          $efqcr = mysqli_query($con, $eqcr);
          $egqcr = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;
          $sessid = $_SESSION['ERP_SESS_ID'];
          $employeeid = $final_req->req_by;
          $last_id = $final_req->id;
        
         $notificationmsg = "In Maintenance Request with asset no. ".$asset_no." is raised by ".$created_by." with amount ".$total_cost." is approved by ".$_SESSION['ERP_SESS_FULLNAME']."";
       
         // sendWfnotification($con,$notificationmsg,$last_id,"Asset",'','',$employeeid,"asset/asset_panel/maintenance_list.php",$sessid);

         saveNotice($con, $last_id,"Maintenance Request", '', "asset/asset_panel/maintenance_list.php?id=" . $last_id . "&menuid=" . $menuid . "", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
    
      }elseif($final_req->appr_status == 2){
        $url = 'asset/asset_panel/maintenance_list.php';
        $menuid = getMenuById($con,$url);
        $status = $final_req->appr_status;
        $sessid = $_SESSION['ERP_SESS_ID'];
        $sessionid      =  $final_req->req_by;
        $deptid = getdeptid($con,$sessionid);
        //$employeeid = getapprover($con,$menuid,$newstage,$status);
        //$employeeid = getapprover($con,$menuid,$newstage,$status,'','',$deptid,'');
        $employeeid = getapprover($con,$menuid,$newstage,$status,'','',$deptid,'',$sessionid);
        $last_id = $final_req->id;
        $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $created_by = $egqcr->fullname;

        $notificationmsg = "In Maintenance Request with asset no. ".$asset_no." is raised by ".$created_by." with amount ".$total_cost." is approved by ".$_SESSION['ERP_SESS_FULLNAME']." and pending for approval in your side";

       // sendWfnotification($con,$notificationmsg,$last_id,"Maintenance request",'','',$employeeid,"asset/asset_panel/maintenance_appr.php", $sessid);

        saveNotice($con, $last_id,"Maintenance Request", '', "asset/asset_panel/maintenance_view.php?id=" . $last_id . "&a_id=" . $hid_no . "", '', $notificationmsg, $employeeid, $sessionid, $approval_date);


    }
  echo 1;
  }
}

if(isset($_POST['actioncancel'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/maintenance_list.php';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['maintain_id'];
  $approval_date  = date("Y-m-d H:i:s");
  $date           = date('Y-m-d ');
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $asset_no       = $_POST['aset_id'];
  $total_cost     = $_POST['amount'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_req_details WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage_no;
 //echo $fId= $stage_no_res->id; exit;  
  $creator         = $stage_no_res->req_by;
  //$last_id = $con->insert_id; 
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `aset_req_details` SET  `appr_status`='6' WHERE id = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `aset_req_to`(`req_id`, `req_by`, `req_to`, `date`, `status`, `app_status`, `stage_no`, `stage_remark`,`message`) VALUES ('$id', '$emp_name','0', '$approval_date','0','6','$stageNo','$stage_remarks','$message')");

  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_req_to` WHERE `req_id` = '".$id."' AND `app_status` = '6'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_req_details` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->req_by;//created by this person
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $requestbyid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

    $notificationmsg = "In Maintenance Request with asset no. ".$asset_no." is raised by ".$created_by." with amount ".$total_cost." is cancelled by ".$_SESSION['ERP_SESS_FULLNAME']."";

     // sendWfnotification($con,$notificationmsg,$last_id,"Maintenance",'','',$requestbyid,"asset/asset_panel/maintenance_list.php",$sessionid);

    saveNotice($con, $last_id,"Maintenance Request", '', "asset/asset_panel/maintenance_list.php", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
     
    } 
}

if(isset($_POST['actionhold'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/maintenance_list.php';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['maintain_id'];
  $approval_date  = date("Y-m-d H:i:s");
  $date           = date('Y-m-d ');
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $asset_no       = $_POST['aset_id'];
  $total_cost     = $_POST['amount'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_req_details WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage_no;
 //echo $fId= $stage_no_res->id; exit;  
  $creator         = $stage_no_res->req_by;
  //$last_id = $con->insert_id; 
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `aset_req_details` SET  `appr_status`='4' WHERE id = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `aset_req_to`(`req_id`, `req_by`, `req_to`, `date`, `status`, `app_status`, `stage_no`, `stage_remark`,`message`) VALUES ('$id', '$emp_name','0', '$approval_date','0','4','$stageNo','$stage_remarks','$message')");

  //$result = mysqli_query($con,$sql);
  
  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_req_to` WHERE `req_id` = '".$id."' AND `app_status` = '4'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_req_details` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->req_by;//created by this person
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $requestbyid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

    $notificationmsg = "In Maintenance Request with asset no. ".$asset_no." is raised by ".$created_by." with amount ".$total_cost." is hold by ".$_SESSION['ERP_SESS_FULLNAME']."";

     // sendWfnotification($con,$notificationmsg,$last_id,"Maintenance Request",'','',$requestbyid,"asset/asset_panel/maintenance_appr.php", $sessionid);

     saveNotice($con, $last_id,"Maintenance Request", '', "asset/asset_panel/maintenance_list.php", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    } 
}

if(isset($_POST['actionrecheck'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/maintenance_list.php';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['maintain_id'];
  $approval_date  = date("Y-m-d H:i:s");
  $date           = date('Y-m-d ');
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $asset_no       = $_POST['aset_id'];
  $total_cost     = $_POST['amount'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_req_details WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage_no;
  $creator         = $stage_no_res->req_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_req_details` SET  `appr_status`='3' WHERE id = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `aset_req_to`(`req_id`, `req_by`, `req_to`, `date`, `status`, `app_status`, `stage_no`, `stage_remark`,`message`) VALUES ('$id', '$emp_name','0', '$approval_date','0','3','$stageNo','$stage_remarks','$message')");

  //$result = mysqli_query($con,$sql);
  
  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_req_to` WHERE `req_id` = '".$id."' AND `app_status` = '3'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_req_details` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->req_by;//created by this person
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $requestbyid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

    $notificationmsg = "In Maintenance Request with asset no. ".$asset_no." is raised by ".$created_by." with amount ".$total_cost." is recheck by ".$_SESSION['ERP_SESS_FULLNAME']."";
    
    // sendWfnotification($con,$notificationmsg,$last_id,"Maintenance Request",'','',$requestbyid,"asset/asset_panel/maintenance_appr.php", $sessionid);

     saveNotice($con, $last_id,"Maintenance Request", '', "asset/asset_panel/maintenance_appr.php?mainten_type=recheck", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
     echo 1;
    } 
}
?>