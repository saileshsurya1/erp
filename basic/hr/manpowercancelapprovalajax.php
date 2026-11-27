<?php 
require_once('../config.php');

require_once('../auth.php');

include_once('../workflownotif.php');

include('../approvalmatrixfunction.php');

if ($_POST['action'] == 'approved') {
	$id = $_POST['id'];//payment request id

	$reqaprvlmsg = $_POST['reqaprvlmsg'];

	$status = $_POST['status'];

	$stat_msg_by = $_SESSION['ERP_SESS_ID'];

	$stageno = $_POST['stageno'];

	$created_on = date('Y-m-d H:i:s');

	$menuid = $_POST['menuid'];

	$unique_id = rand(10000, 99999);

	$approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");

	$getapproval = mysqli_fetch_object($approval_sqry);

	$parent_id = $getapproval->id;

	$financial_status = $getapproval->financial_status;

	$cash_range = $getapproval->cash_range_req;

	if($financial_status == '0'){

		$approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");

		$stage_count = mysqli_num_rows($approval_sqrydtls); 
		
		$getapproval_emp=mysqli_fetch_object($approval_sqrydtls);
	}
	else if($financial_status == '1' && $cash_range == '1') {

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

		if ($stage_count == '0') {

			  $updstat = mysqli_query($con, "UPDATE `manpower_recruiter_assignment` SET `stage_no` = '1',`cancel_aprval_status`='1',`approve_by`=$stat_msg_by WHERE `manpwr_req_id`='$id'");
			  
			  $sql = mysqli_query($con, "INSERT INTO `mnpwr_recruiter_cancel_history` (`manpwr_req_assn_id`, `instruct_by`, `stage_no`, `approval_status`,`action_by`,`created_on`,`remarks`,`status`) VALUES ('$id', '$stat_msg_by', '1', '1','$stat_msg_by','$created_on','$reqaprvlmsg','1')");

		}else{
			  $updstat = mysqli_query($con, "UPDATE `manpower_recruiter_assignment` SET `stage_no` = '$newstage',`cancel_aprval_status`='2',`approve_by`=$stat_msg_by WHERE `manpwr_req_id`='$id'");
			  
				$sql = mysqli_query($con, "INSERT INTO `mnpwr_recruiter_cancel_history` (`manpwr_req_assn_id`, `instruct_by`, `stage_no`, `approval_status`,`action_by`,`created_on`,`remarks`,`status`) VALUES ('$id', '$stat_msg_by', '$newstage', '2','$stat_msg_by','$created_on','$reqaprvlmsg','1')");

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

		$fnlstat = mysqli_query($con, "UPDATE `manpower_recruiter_assignment` SET `cancel_aprval_status` ='4',`approve_by`=$stat_msg_by WHERE `manpwr_req_id`='".$id."'");
	 
		if ($fnlstat) {
			$sql = mysqli_query($con, "INSERT INTO `mnpwr_recruiter_cancel_history` (`manpwr_req_assn_id`, `instruct_by`, `stage_no`, `approval_status`,`action_by`,`created_on`,`remarks`,`status`) VALUES ('$id', '$stat_msg_by', '$stageno', '4','$stat_msg_by','$created_on','$reqaprvlmsg','1')");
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
	
	$fnlstat = mysqli_query($con, "UPDATE manpower_recruiter_assignment SET cancel_aprval_status='3',approve_by=$stat_msg_by WHERE manpwr_req_id='$id'");
	if ($fnlstat) {
		$qry = mysqli_query($con, "INSERT INTO `mnpwr_recruiter_cancel_history` (`manpwr_req_assn_id`, `instruct_by`, `stage_no`, `approval_status`,`action_by`,`created_on`,`remarks`,`status`) VALUES ('$id', '$stat_msg_by', '$stageno', '3','$stat_msg_by','$created_on','$reqaprvlmsg','1')");
	}

}

?>