<?php 
require_once('../config.php');

require_once('../auth.php');

include_once('../workflownotif.php');

include('../approvalmatrixfunction.php');

if ($_POST['action'] == 'approved') {

   // echo "<pre>";print_r($_POST);echo "</pre>";exit();

   $id = $_POST['id'];//payment request id

   $reqaprvlmsg =$_POST['reqaprvlmsg'];

   $status = $_POST['status'];

   $stat_msg_by = $_SESSION['ERP_SESS_ID'];

   $stageno = $_POST['stageno'];

   $created_on = date('Y-m-d H:i:s');

   $menuid = $_POST['menuid'];

   $session_id = $_POST['sessid'];

   $unique_id = rand(10000, 99999);

   $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");

   $getapproval=mysqli_fetch_object($approval_sqry);

   $parent_id = $getapproval->id;

   $financial_status = $getapproval->financial_status;

   $cash_range = $getapproval->cash_range_req;

   if($financial_status == '0'){

	   $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");

	   $stage_count = mysqli_num_rows($approval_sqrydtls); 
	   $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);

   }
   else if($financial_status == '1' && $cash_range == '1')
    {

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
           $updstat = mysqli_query($con, "UPDATE `hr_manpower_requisition` SET `aprove_stage` = '$stage_count',`apprv_status`='1',`approve_by` = '$stat_msg_by' WHERE `id`='$id'");
           
           $sql = mysqli_query($con, "INSERT INTO `hr_manpowerreq_message` (`manpwr_id`, `unique_id`, `approval_status`, `stage`,`massages`,`created_on`,`message_by`,`status`) VALUES ('$id', '$unique_id', '1', '$stage_count','$reqaprvlmsg','$created_on', '$stat_msg_by','1')");
		}else{
           $updstat = mysqli_query($con, "UPDATE `hr_manpower_requisition` SET  `aprove_stage` = '".$newstage."', `apprv_status`='2',`approve_by` = '$stat_msg_by' WHERE `id`='$id'");
           
             $sql = mysqli_query($con, "INSERT INTO `hr_manpowerreq_message` (`manpwr_id`, `unique_id`, `approval_status`, `stage`,`massages`,`created_on`,`message_by`,`status`) VALUES ('$id', '$unique_id','2','$newstage',  '$reqaprvlmsg', '$created_on','$stat_msg_by', '1')");
        }
        //workflow notification.......
	        if($updstat){
	            $vendordetails = mysqli_query($con, "SELECT * FROM `hr_manpower_requisition` WHERE `id` = '".$id."'");

		     	$final_req = mysqli_fetch_object($vendordetails);

		     	if($final_req->apprv_status == 1){

		     		$employeeid = $final_req->message_by;

		            $last_id = $final_req->id;

		            $notificationmsg = "Manpower Requisition Approved By ".$_SESSION['ERP_SESS_FULLNAME'];

		            sendWfnotification($con,$notificationmsg,$last_id,"Manpower Requisition",'','',$employeeid,"hr/managemanpower_approvallist_new.php",'');

		     	}elseif($final_req->apprv_status == 2){

		     		$url = 'hr/managemanpower_approvallist_new.php';

		            $menuid = getMenuById($con,$url);

		            $status = $final_req->apprv_status;

		            $employeeid = getapprover($con,$menuid,$newstage,$status);

		            $last_id = $final_req->id;

	            	$notificationmsg = "Manpower Requisition Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";

		            sendWfnotification($con,$notificationmsg,$last_id,"Manpower Requisition",'','',$employeeid,"hr/managemanpower_approvallist_new.php",'');

		     	}

		     	echo 1;


    	}

}

if ($_POST['action'] == 'hold') {
   $id = $_POST['id'];//payment request id

   $reqaprvlmsg =$_POST['reqaprvlmsg'];

   $unique_id = rand(10000,99999);

   $status = $_POST['status'];

   $stat_msg_by = $_SESSION['ERP_SESS_ID'];

   $session_id = $_POST['sessid'];

   $stageno = $_POST['stageno'];

   $created_on = date('Y-m-d H:i:s');

   $menuid = $_POST['menuid'];
    
      $sql = mysqli_query($con, "INSERT INTO `hr_manpowerreq_message` (`manpwr_id`, `unique_id`, `approval_status`, `stage`,`massages`,`created_on`,`message_by`,`status`) VALUES ('$id', '$unique_id','4','$stageno', '$reqaprvlmsg', '$created_on','$stat_msg_by', '1')");
      
      if($sql) {

		$fnlstat = mysqli_query($con, "UPDATE `hr_manpower_requisition` SET `apprv_status` ='4',`approve_by` = '$stat_msg_by' WHERE `id`='".$id."'");

        $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_manpowerreq_message` WHERE `manpwr_id` = '".$id."' AND `approval_status` = '4'");

        $final_req = mysqli_fetch_object($supplierdetails);

        $last_id = $final_req->id;

        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->message_by."'");

        $empdtls = mysqli_fetch_object($empdetails);

        $empname = $empdtls->fullname;//Action Done by this person

        $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_manpower_requisition` WHERE `pay_request_id`='".$id."'");

        $requestby = mysqli_fetch_object($requestbydtls);

        $requestbyid = $requestby->payreq_by_id;//created by this person

        /*notification */

        	$notificationmsg = "Manpower Recruitment is Hold by ".$empname;

			sendWfnotification($con,$notificationmsg,$last_id,"Manpower Requisition",'','',$requestbyid,"hr/managemanpower_approvallist_new.php",'');
    }

}
if ($_POST['action'] == 'reject') {
    // echo "<pre>";print_r($_POST);exit();
   $id = $_POST['id'];//payment request id

   $reqaprvlmsg =$_POST['reqaprvlmsg'];

   $unique_id = rand(10000,99999);

   $status = $_POST['status'];

   $stat_msg_by = $_SESSION['ERP_SESS_ID'];

   $session_id = $_POST['sessid'];

   $stageno = $_POST['stageno'];

   $dateTime = new DateTime();

   $created_on = date('Y-m-d H:i:s');

   $menuid = $_POST['menuid'];

   $payreq_status = 6;
   
   $fnlstat = mysqli_query($con, "UPDATE `hr_manpower_requisition` SET `apprv_status` ='6',`approve_by` = '$stat_msg_by' WHERE `id`='$id'");

    $sql = mysqli_query($con, "INSERT INTO `hr_manpowerreq_message` (`manpwr_id`, `unique_id`, `approval_status`, `stage`,`massages`,`created_on`,`message_by`,`status`) VALUES ('$id', '$unique_id','6','$stageno',  '$reqaprvlmsg', '$created_on','$stat_msg_by', '1')");

   if($sql) {

	       /*notification*/

	       $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_manpowerreq_message` WHERE `manpwr_id` = '".$id."' AND `apprv_status` = '6'");

	       $final_req = mysqli_fetch_object($supplierdetails);

	       $last_id = $final_req->id;

	       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->message_by."'");

	       $empdtls = mysqli_fetch_object($empdetails);

	       $empname = $empdtls->fullname;//Action Done by this person

	       $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_manpower_requisition` WHERE `id`='".$id."'");

	       $requestby = mysqli_fetch_object($requestbydtls);

	       $requestbyid = $requestby->message_by;//created by this person

	       $notificationmsg = "Manpower Recruitment is Rejected by ".$empname;

	       sendWfnotification($con,$notificationmsg,$last_id,"Manpower Requisition",'','',$requestbyid,"hr/managemanpower_approvallist_new.php",'');

	       echo 1;

	   	}


}
if ($_POST['action'] == 'recheck') {

   $id = $_POST['id'];//payment request id

   $reqaprvlmsg =$_POST['reqaprvlmsg'];

   $unique_id = rand(10000,99999);

   $status = $_POST['status'];

   $stat_msg_by = $_SESSION['ERP_SESS_ID'];

   $stageno = $_POST['stageno'];

   $session_id = $_POST['sessid'];

   $created_on = date('Y-m-d H:i:s');

   $menuid = $_POST['menuid'];

   $payreq_status = 3;
   
   $fnlstat = mysqli_query($con, "UPDATE `hr_manpower_requisition` SET `apprv_status` ='3',`approve_by` = '$stat_msg_by' WHERE `id`='$id'");

    $sql = mysqli_query($con, "INSERT INTO `hr_manpowerreq_message` (`manpwr_id`, `unique_id`, `approval_status`, `stage`,`massages`,`created_on`,`message_by`,`status`) VALUES ('$id', '$unique_id','3','$newstage',  '$reqaprvlmsg', '$created_on','$stat_msg_by', '1')");

   if($sql) {

	       /*notification*/

	       $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_manpowerreq_message` WHERE `manpwr_id` = '".$id."' AND `apprv_status` = '3'");

	       $final_req = mysqli_fetch_object($supplierdetails);

	       $last_id = $final_req->id;

	       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->message_by."'");

	       $empdtls = mysqli_fetch_object($empdetails);

	       $empname = $empdtls->fullname;//Action Done by this person

	       $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_manpower_requisition` WHERE `id`='".$id."'");

	       $requestby = mysqli_fetch_object($requestbydtls);

	       $requestbyid = $requestby->message_by;//created by this person

	       $notificationmsg = "Manpower Requisition is Recheck by ".$empname;

	       sendWfnotification($con,$notificationmsg,$last_id,"Manpower Requisition",'','',$requestbyid,"hr/managemanpower_approvallist_new.php",'');

	       echo 1;

	   	}


}

?>