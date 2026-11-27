<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../approvalmatrixfunction.php');
         
          ////////////////////// Approval work for aset item details //////////////////////////////
if(isset($_POST['action'])) {
   // echo"<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/asset_field_appr.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['feild_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $val            = $_POST['val']; 
  $stageno        = $_POST['stageno'];
  $approval_sqry  = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
  $getapproval=mysqli_fetch_object($approval_sqry);
  $parent_id = $getapproval->id;
  $financial_status = $getapproval->financial_status;
  $cash_range = $getapproval->cash_range_req;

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

        $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);
    }

    $newstage = $getapproval_emp->stage_no;//stage number
    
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
       $updstat = mysqli_query($con, "UPDATE `aset_feild_entry` SET `stage` = '11',`status`='1',`created_by`='$sessionid' WHERE sub_type_id = '$id' AND `id`='$val'");
       
       $sql = mysqli_query($con, "INSERT INTO `aset_feild_msg_dtls`(`feild_id`,`feild_subtype_id`,`msg_by`,`stage`, `status`, `app_status`,`stage_no`, `msg`, `stage_remark`,`created_on`, `emp_name`, `feild_msg`)VALUES ('$val','$id','$emp_name','0', '1', '1','$newstage', '$message', '$stage_remarks','$approval_date', '$emp_name','')");
    } else {
       $payreq_status = 2;
       $sessionid = $_SESSION['ERP_SESS_ID'];
       $updstat = mysqli_query($con, "UPDATE `aset_feild_entry` SET  `stage` = '".$newstage."', `status`='2',`created_by`='$sessionid' WHERE sub_type_id = '$id' AND `id`='$val'");
       
        $sql = mysqli_query($con, "INSERT INTO `aset_feild_msg_dtls`(`feild_id`,`feild_subtype_id`,`msg_by`,`stage`, `status`, `app_status`,`stage_no`, `msg`, `stage_remark`,`created_on`, `emp_name`, `feild_msg`)VALUES ('$val','$id','$emp_name','0', '1', '2','$newstage', '$message', '$stage_remarks','$approval_date', '$emp_name','')");
    }
    
    if($updstat){
        $vendordetails = mysqli_query($con, "SELECT * FROM `aset_feild_entry` WHERE sub_type_id = '$id' AND `id`='$val'");

        $final_req = mysqli_fetch_object($vendordetails);

        if($final_req->status == 1){
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
            $efqcr = mysqli_query($con, $eqcr);
            $egqcr = mysqli_fetch_object($efqcr);
            $created_by = $egqcr->fullname;
            $employeeid = $final_req->created_by;

            $last_id = $final_req->id;

            $notificationmsg = "Asset field Request Approved By ".$_SESSION['ERP_SESS_FULLNAME'];

            sendWfnotification($con,$notificationmsg,$last_id,"Asset field",'','',$employeeid,"asset/asset/asset_panel/asset_field_appr.php",'');
            
        }elseif($final_req->status == 2){
            $url = 'asset/asset_panel/asset_field_appr.php';

            $menuid = getMenuById($con,$url);

            $status = $final_req->status;

            $employeeid = getapprover($con,$menuid,$newstage,$status);

            $last_id = $final_req->id;
            $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
            $efqcr = mysqli_query($con, $eqcr);
            $egqcr = mysqli_fetch_object($efqcr);
            $created_by = $egqcr->fullname;

            $notificationmsg = "Asset field is Approved  by :  " . $_SESSION['ERP_SESS_FULLNAME'] . " and pending for Approval in your side. "; //notification msg


            sendWfnotification($con,$notificationmsg,$last_id,"Asset field",'','',$employeeid,"asset/asset_panel/asset_field_appr.php",'');
        }
            echo 1;
    }
}
if(isset($_POST['actioncancel'])) {
    //echo"<pre>";print_r($_SESSION['ERP_SESS_ID']); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/asset_field_appr.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['feild_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $val            = $_POST['val']; 
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$id' AND id='$val'");
  $stage_no_res = mysqli_fetch_object($check_stage_no);
  $stageNo = $stage_no_res->stage;
 //echo $fId= $stage_no_res->id; exit;  
  $creator = $stage_no_res->created_by;
  $last_id = $con->insert_id; 
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_feild_entry` SET `status`='6' WHERE sub_type_id = '$id' AND `id`='$val'");
  
  $sql = mysqli_query($con, "INSERT INTO `aset_feild_msg_dtls`(`feild_id`,`feild_subtype_id`,`msg_by`, `stage`, `status`, `app_status`, `stage_no`, `msg`,`stage_remark`, `created_on`, `emp_name`, `feild_msg`) VALUES ('$val','$id','$emp_name','0','6','6','$stageNo','$message','Reject','$approval_date','$emp_name','')");

  $result = mysqli_query($con,$sql);
  
  if($result) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_feild_msg_dtls` WHERE `feild_id` = '".$id."' AND `status` = '6'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_feild_entry` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $notificationmsg = "Asset Field is hold  by :  " . $created_by ; //notification msg
    sendWfnotification($con,$notificationmsg,$last_id,"Asset Field",'','',$requestbyid,"asset/asset_panel/asset_field_appr.php",'');

     echo 1;
    } 
}
 if(isset($_POST['actionhold'])) {
    //echo"<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/asset_field_appr.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['feild_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $val            = $_POST['val']; 
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$id'");
  $stage_no_res = mysqli_fetch_object($check_stage_no);
  $stageNo = $stage_no_res->stage;
  $creator = $stage_no_res->created_by;
  $last_id = $con->insert_id; 
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_feild_entry` SET `status`='4' WHERE sub_type_id = '$id' AND `id`='$val'");
  
  $sql = mysqli_query($con, "INSERT INTO `aset_feild_msg_dtls`(`feild_id`,`feild_subtype_id`,`msg_by`, `stage`, `status`, `app_status`, `stage_no`, `msg`,`stage_remark`, `created_on`, `emp_name`, `feild_msg`) VALUES ('$val','$id','$emp_name','0','4','4','$stageNo','$message','Hold','$approval_date','$emp_name','')");

  $result = mysqli_query($con,$sql);
  
  if($result) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_feild_msg_dtls` WHERE `feild_id` = '".$id."' AND `status` = '4'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_feild_entry` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
     //notification msg
    sendWfnotification($con,$notificationmsg,$last_id,"Asset Field",'','',$requestbyid,"asset/asset_panel/asset_field_appr.php",'');

     echo 1;
    } 
}
if(isset($_POST['actionrchk'])) {
    //echo"<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/asset_field_appr.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['feild_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $val            = $_POST['val']; 
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$id'");
  $stage_no_res = mysqli_fetch_object($check_stage_no);
  $stageNo = $stage_no_res->stage;
 //echo $fId= $stage_no_res->id; exit;  
  $creator = $stage_no_res->created_by;
  $last_id = $con->insert_id; 
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_feild_entry` SET `status`='3' WHERE sub_type_id = '$id' AND `id`='$val'");
  
  $sql = mysqli_query($con, "INSERT INTO `aset_feild_msg_dtls`(`feild_id`,`feild_subtype_id`,`msg_by`, `stage`, `status`, `app_status`, `stage_no`, `msg`,`stage_remark`, `created_on`, `emp_name`, `feild_msg`) VALUES ('$val','$id','$emp_name','0','3','3','$stageNo','$message','Recheck','$approval_date','$emp_name','')");

  $result = mysqli_query($con,$sql);
  
  if($result) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_feild_msg_dtls` WHERE `feild_id` = '".$id."' AND `status` = '3'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_feild_entry` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $notificationmsg = "Asset Field is rechecked  by :  " . $created_by ; //notification msg
    sendWfnotification($con,$notificationmsg,$last_id,"Asset Field",'','',$requestbyid,"asset/asset_panel/asset_field_appr.php",'');

     echo 1;
    } 
}             

?>
