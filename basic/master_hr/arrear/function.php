<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../approvalmatrixfunction.php');

if (isset($_POST['submit'])) {
 // print_r($_POST);exit;
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $url = "master_hr/arrear/arrear_list.php";
  $menuid = getMenuById($con,$url);// provide menu id
  //print_r($menuid);exit;
  $adate = str_replace('/', '-', $_POST["from_date"]);
  $applicableDate = date("Y-m-d", strtotime($adate));
  $bdate = str_replace('/', '-', $_POST["from_date"]);
  $approvalDate = date("Y-m-d", strtotime($bdate));
  $arrear_id              = $_POST['arrear'];
  $approved_id            = $_POST['approved_id'];
  $description            = $_POST['desc'];
  $remark                 = $_POST['myCheck'];
  $arrear_calculation_id  = $_POST['arr_c'];
  $created_on             = date("Y-m-d H:i:s");
  $approval_date          = $approvalDate;
  $applicable_date        = $applicableDate;
  $status                 = $_POST['status'];
  $stage_no               = $_POST['stage_no'];
  $created_by             = $sessionid;
  
  $sql="INSERT INTO `hr_arrear_mstr`(`arrear_id`, `arrear_calculation_id`, `approved_id`, `description`, `remark`, `created_by`, `created_on`, `approval_date`, `applicable_date`, `stage_no`, `status`) VALUES ('$arrear_id','$arrear_calculation_id','$approved_id','$description','$remark','$sessionid','$created_on','$approval_date','$applicable_date','0','0')";
  
  $result = mysqli_query($con,$sql);
  $last_id = $con->insert_id;

  if ($result) {
    //echo "<script>alert(1)</script>";
         //=========Work Flow Notification============
    $created_on = date('Y-m-d H:i:s');
    $page_url = "hr/arrear/arrear_list.php";
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

     $stage_no = 0;
     $status = 0;
     $deptid = getdeptid($con,$sessionid);
     $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
     $notificationmsg = "Arrear is Created  by :  " . $created_by . " and pending for Approval in your side. "; //notification msg

     sendWfnotification($con, $notificationmsg, $last_id, "HR", '', '',  $reciever, "hr/arrear/arrear_list.php?id=" . $last_id . "&menuid=" . $menuid . "", $sessionid);
     //saveNotice($con, $tar_id, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
     //=========Work Flow Notification============
     echo "<script>window.location.replace('arrear_list.php');</script>";
     
     exit();
    }
  }
  
///////////////////////////////////APPROVAL STARTS HERE///////////////////////////////////////////////

if(isset($_POST['action'])) {
  $id             = $_POST['arrear_id'];
  $reqaprvlmsg    =$_POST['msg'];
  $menuid         = $_POST['menu_id'];
  $status         = $_POST['status'];
  $stageno         = $_POST['stageno'];
  $approval_date  = date("Y-m-d H:i:s");
  $approved_by    = $_SESSION['ERP_SESS_ID'];
  
  $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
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
  print_r($stage_count);exit;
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
     $updstat = mysqli_query($con, "UPDATE `hr_arrear_mstr` SET `stage_no` = '11',`status`='1' ,`approval_date`='$approval_date' WHERE `id`='$id'");
     
     $sql = mysqli_query($con, "INSERT INTO `hr_arrear_mstr_dtls` (`arrear_mstr_id`, `message`, `stage_no`, `remarks`, `approved_status`, `approval_date`, `approved_by`,`emp_name`) VALUES ('$id', '$reqaprvlmsg', '$newstage', '$stage_remarks', '1', '$approval_date', '$approved_by', '$approved_by')");

// $final_ap_date = mysqli_query($con, "UPDATE `fin_payment_request` SET `final_approved_date`='$created_on' WHERE `id`='$payreqid'");

	}else{
    $updstat = mysqli_query($con, "UPDATE `hr_arrear_mstr` SET  `stage_no` = '".$newstage."', `status`='2' WHERE `id`='$id'");
         
    $sql = mysqli_query($con, "INSERT INTO `hr_arrear_mstr_dtls` (`arrear_mstr_id`, `message`, `stage_no`, `remarks`, `approved_status`, `approval_date`, `approved_by`,`emp_name`) VALUES ('$id', '$reqaprvlmsg', '$newstage', '$stage_remarks', '2', '$approval_date', '$approved_by', '$approved_by')");
  }
  if($updstat){
    $vendordetails = mysqli_query($con, "SELECT * FROM `hr_arrear_mstr` WHERE `id` = '".$id."'");
	  $final_req = mysqli_fetch_object($vendordetails);
	     	if($final_req->status == 1){
	     		 $employeeid = $final_req->created_by;
	         $last_id = $final_req->id;
	         $notificationmsg = "Arrear Request Approved By ".$_SESSION['ERP_SESS_FULLNAME'];
	         sendWfnotification($con,$notificationmsg,$last_id,"Arrear",'','',$employeeid,"hr/arrear/arrear_list.php",'');
	     	}elseif($final_req->status == 2){
          $url    = "master_hr/arrear/arrear_list.php";
          $menuid = getMenuById($con,$url);
          $status = $final_req->status;
          $employeeid = getapprover($con,$menuid,$newstage,$status);
          $last_id = $final_req->id;
        	$notificationmsg = "Arrear Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
         sendWfnotification($con,$notificationmsg,$last_id,"Arrear",'','',$employeeid,"hr/arrear/arrear_list.php",'');
     	}
	  echo 1;
  	}
}

if(isset($_POST['actionrecheck'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID'];
  $url            = "master_hr/arrear/arrear_list.php";
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['arrear_id'];
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_arrear_mstr WHERE id = '$id'");
  $stage_no_res = mysqli_fetch_object($check_stage_no);
  $stageNo = $stage_no_res->stage_no;

  $creator = $stage_no_res->created_by;

  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `hr_arrear_mstr` SET  `status`='3' WHERE id = '$id'");
  
  $sql="INSERT INTO `hr_arrear_mstr_dtls`(`arrear_mstr_id`, `message`, `stage_no`, `approved_status`, `approval_date`, `emp_name`) VALUES ('$id','$message','$stageNo','3','$approval_date','$sessionid')";

  $result = mysqli_query($con,$sql);
  
  if($result) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_arrear_mstr_dtls` WHERE `arrear_mstr_id` = '".$id."' AND `status` = '3'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_arrear_mstr` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $notificationmsg = "Arrear is rechecked  by :  " . $created_by ; //notification msg
    sendWfnotification($con,$notificationmsg,$last_id,"Arrear",'','',$requestbyid,"hr/arrear/arrear_list.php",'');

     echo 1;
    } 
}
if(isset($_POST['actioncancel'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID'];
  $id      = $_POST['arrear_id'];
  $message        = $_POST['msg'];
  $menuid         = $_POST['menu_id'];
  $status         = $_POST['status'];
  $stageno        = $_POST['stageno']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];

  $update_stage_no = mysqli_query($con, "UPDATE `hr_arrear_mstr` SET `status`='6' WHERE id = '$id'");
  
  $sql="INSERT INTO `hr_arrear_mstr_dtls`(`arrear_mstr_id`, `message`, `stage_no`, `approved_status`, `approval_date`,`emp_name`) VALUES ('$id','$message','$stageno','6','$approval_date','$emp_name')";

  $result = mysqli_query($con,$sql);
  $last_id = $con->insert_id;
    if($result) {
      $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_arrear_mstr_dtls` WHERE `arrear_mstr_id` = '".$id."' AND `status` = '6'");
      $final_req = mysqli_fetch_object($supplierdetails);
      $last_id = $final_req->id;
      $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
      $efqcr = mysqli_query($con, $eqcr);
      $egqcr = mysqli_fetch_object($efqcr);
      $created_by = $egqcr->fullname;
      $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
      $empdtls = mysqli_fetch_object($empdetails);
      $empname = $empdtls->fullname;//Action Done by this person
      $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_arrear_mstr` WHERE `id`='".$id."'");
      $requestby = mysqli_fetch_object($requestbydtls);
      $requestbyid = $requestby->created_by;//created by this person
      $notificationmsg = "Arrear is rechecked  by :  " . $created_by ; //notification msg
       sendWfnotification($con,$notificationmsg,$last_id,"arrear",'','',$requestbyid,"hr/arrear/arrear_list.php",'');

       echo 1; 
      }  
}if(isset($_POST['actionhold'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID'];
  $message        = $_POST['msg'];
  $id           = $_POST['arrear_id'];
  $status         = $_POST['status'];
  $stageno         = $_POST['stageno'];
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];

  $sql="INSERT INTO `hr_arrear_mstr_dtls`(`arrear_mstr_id`, `message`, `stage_no`, `approved_status`, `approval_date`,`emp_name`) VALUES ('$id','$message','$stageno','4','$approval_date','$emp_name')";
  $result = mysqli_query($con,$sql);
  if($result) {
		$fnlstat = mysqli_query($con, "UPDATE `hr_arrear_mstr` SET `status`='4' WHERE `id`='".$id."'");
    $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_arrear_mstr_dtls` WHERE `arrear_id` = '".$id."' AND `status` = '4'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_arrear_mstr` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    /*notification */
    $notificationmsg = "Arrear is rechecked  by :  " . $created_by ; //notification msg
	  sendWfnotification($con,$notificationmsg,$last_id,"Arrear",'','',$requestbyid,"hr/arrear/arrear_view.php",'');  
    }  
}
 ?>