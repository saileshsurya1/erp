<?php 
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
$ip_address = $_SERVER['REMOTE_ADDR'];
if ($_POST['action'] == 'approved') {
   $id = $_POST['id'];

   $manpid = $_POST['manpid'];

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

   $newstage = $getapproval_emp->stage_no;
    
   $remarksdetails = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '".$newstage."'"); 

	$stageremarks=mysqli_fetch_object($remarksdetails);

	$stage_remarks = $stageremarks->remarks;
    
    	if ($stage_count == '0') {
           $updstat = mysqli_query($con, "UPDATE `hr_job_description` SET `stage_approve` = '$stage_count',`status_for_approve`='1',`approve_by` = '$stat_msg_by' WHERE `unique_id`='$id'");
           
           $upmanp = mysqli_query($con, "UPDATE `hr_manpower_requisition` SET `is_job_des_added` = 'Completed' WHERE `id`='$manpid'");

           $sql = mysqli_query($con, "INSERT INTO `hr_jd_action_msg` (`jd_id`, `message`, `message_by`, `created_on`,`stage`,`approval_status`,`status`,`stage_remark`,`ip_address`) VALUES ('$id', '$reqaprvlmsg', '$stat_msg_by', '$created_on','$stage_count','1','1','$stage_remarks','$ip_address')");
		}else{
            $updstat = mysqli_query($con, "UPDATE `hr_job_description` SET  `stage_approve` = '".$newstage."', `status_for_approve`='2',`approve_by` = '$stat_msg_by' WHERE `unique_id`='$id'");
           
            $sql = mysqli_query($con, "INSERT INTO `hr_jd_action_msg` (`jd_id`, `message`, `message_by`, `created_on`,`stage`,`approval_status`,`status`,`stage_remark`,`ip_address`) VALUES ('$id', '$reqaprvlmsg','$stat_msg_by','$created_on','$stage_count', '2','1','$stage_remarks','$ip_address')");
        }
        //workflow notification.......
	   if($updstat){
	            $vendordetails = mysqli_query($con, "SELECT * FROM `hr_job_description` WHERE `unique_id` = '".$id."'");

		     	$final_req = mysqli_fetch_object($vendordetails);

		     	if($final_req->status_for_approve == 1){

                $sessionid = $_SESSION['ERP_SESS_ID'];
                $approval_date = date("Y-m-d H:i:s");
                $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
                $efqcr = mysqli_query($con, $eqcr);
                $egqcr = mysqli_fetch_object($efqcr);
                $created_by = $egqcr->fullname;             
                $employeeid = $final_req->created_by;
                $url = 'hr/JD/manage_jd.php';
                $menuid = getMenuById($con, $url);
                $last_id = $final_req->id;
                // $reciever = getapprover($con, $menuid, $final_req->aprove_stage, $final_req->apprv_status, '', '', $deptid, '',$apprvrqry->req_meb_id);
                $notificationmsg = "JD Process Approved By ".$_SESSION['ERP_SESS_FULLNAME'];

                saveNotice($con, $last_id,"JD Process", '', "hr/JD/manage_jd.php", '', $notificationmsg, $employeeid, $sessionid, $approval_date);

		     	}elseif($final_req->status_for_approve == 2){

                $last_ins_id = $final_req->id;
                $created_on = date('Y-m-d H:i:s');
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $url = 'hr/JD/manage_jd.php';
                $menuid = getMenuById($con, $url);
                $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$sessionid'");
                $fetch = mysqli_fetch_object($qry);
                $created_by = $fetch->fullname;
                $deptid = getdeptid($con, $sessionid);
                $reciever = getapprover($con, $menuid, $final_req->stage_approve, $final_req->status_for_approve, '', '', $deptid, '',$sessionid);
                $notificationmsg = "JD Process is Approved  by :  " . $created_by . " and is pending for Next stage approval from your side"; 
                //notification msg
                saveNotice($con, $last_ins_id,"JD Process", '', "hr/JD/pending_jd.php", '', $notificationmsg, $reciever, $sessionid, $created_on);

		     	}

    	}

}

if ($_POST['action'] == 'reject') {
    // echo "<pre>";print_r($_POST);exit();
   $id = $_POST['id'];//payment request id

   $manpid = $_POST['manpid'];

   $reqaprvlmsg =$_POST['reqaprvlmsg'];

   $status = $_POST['status'];

   $stat_msg_by = $_SESSION['ERP_SESS_ID'];

   $session_id = $_POST['sessid'];

   $stageno = $_POST['stageno'];

   $dateTime = new DateTime();

   $created_on = date('Y-m-d H:i:s');

   $menuid = $_POST['menuid'];

   $payreq_status = 6;
   
   $fnlstat = mysqli_query($con, "UPDATE `hr_job_description` SET `status_for_approve` ='6',`approve_by` = '$stat_msg_by' WHERE `unique_id`='$id'");

		$sql = mysqli_query($con, "INSERT INTO `hr_jd_action_msg` (`jd_id`, `message`, `message_by`, `created_on`,`stage`,`approval_status`,`status`,`stage_remark`,`ip_address`) VALUES ('$id', '$reqaprvlmsg','$stat_msg_by','$created_on','$stageno', '6','1','Rejected','$ip_address')");

      $upmanp = mysqli_query($con, "UPDATE `hr_manpower_requisition` SET `is_job_des_added` = 'Cancelled' WHERE `id`='$manpid'");

   if($sql) {

	       /*notification*/

          $sessionid = $_SESSION['ERP_SESS_ID'];
          $date = date('Y-m-d H:i:s');
          $url = 'hr/JD/manage_jd.php';
          $menuid = getMenuById($con, $url);
          $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_jd_action_msg` WHERE `jd_id` = '".$id."' AND `approval_status` = '6'");
          $final_req = mysqli_fetch_object($supplierdetails);
          $last_id = $final_req->id;
          $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$sessionid."'");
          $empdtls = mysqli_fetch_object($empdetails);
          $created_by = $empdtls->fullname;//Action Done by this person
          $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_job_description` WHERE `unique_id`='".$id."'");
          $requestby = mysqli_fetch_object($requestbydtls);
          $requestbyid = $requestby->created_by;//created by this person
          $notificationmsg = "JD Process is Rejected by ".$created_by;

          saveNotice($con, $last_id,"JD Process", '', "hr/JD/manage_jd.php", '', $notificationmsg, $requestbyid, $sessionid, $date);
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
   
   $fnlstat = mysqli_query($con, "UPDATE `hr_job_description` SET `status_for_approve` ='3',`approve_by` = '$stat_msg_by' WHERE `unique_id`='$id'");

	$sql = mysqli_query($con, "INSERT INTO `hr_jd_action_msg` (`jd_id`, `message`, `message_by`, `created_on`,`stage`,`approval_status`,`status`,`stage_remark`,`ip_address`) VALUES ('$id', '$reqaprvlmsg','$stat_msg_by','$created_on','$stageno', '3','1','Recheck Request','$ip_address')");

   if($sql) {

       /*notification*/

          $sessionid = $_SESSION['ERP_SESS_ID'];
          $date = date('Y-m-d H:i:s');
          $url = 'hr/JD/manage_jd.php';
          $menuid = getMenuById($con, $url);
          $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_jd_action_msg` WHERE `jd_id` = '".$id."' AND `approval_status` = '3'");
          $final_req = mysqli_fetch_object($supplierdetails);
          $last_id = $final_req->id;
          $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$sessionid."'");
          $empdtls = mysqli_fetch_object($empdetails);
          $created_by = $empdtls->fullname;//Action Done by this person
          $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_job_description` WHERE `unique_id`='".$id."'");
          $requestby = mysqli_fetch_object($requestbydtls);
          $requestbyid = $requestby->created_by;//created by this person
          $notificationmsg = "JD Process is Rechecked by ".$created_by;

          saveNotice($con, $last_id,"JD Process", '', "hr/JD/manage_jd.php", '', $notificationmsg, $requestbyid, $sessionid, $date);
          echo 1;

   	}
}

if ($_POST['action'] == 'hold') {

   $id = $_POST['id'];//payment request id

   $reqaprvlmsg =$_POST['reqaprvlmsg'];

   $status = $_POST['status'];

   $stat_msg_by = $_SESSION['ERP_SESS_ID'];

   $stageno = $_POST['stageno'];

   $session_id = $_POST['sessid'];

   $created_on = date('Y-m-d H:i:s');

   $menuid = $_POST['menuid'];

   $payreq_status = 3;
   
   $fnlstat = mysqli_query($con, "UPDATE `hr_job_description` SET `status_for_approve` ='4',`approve_by` = '$stat_msg_by' WHERE `unique_id`='$id'");

   $sql = mysqli_query($con, "INSERT INTO `hr_jd_action_msg` (`jd_id`, `message`, `message_by`, `created_on`,`stage`,`approval_status`,`status`,`stage_remark`,`ip_address`) VALUES ('$id', '$reqaprvlmsg','$stat_msg_by','$created_on','$stageno', '4','1','Hold','$ip_address')");

   if($sql) {

       /*notification*/

       $sessionid = $_SESSION['ERP_SESS_ID'];
          $date = date('Y-m-d H:i:s');
          $url = 'hr/JD/manage_jd.php';
          $menuid = getMenuById($con, $url);
          $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_jd_action_msg` WHERE `jd_id` = '".$id."' AND `approval_status` = '3'");
          $final_req = mysqli_fetch_object($supplierdetails);
          $last_id = $final_req->id;
          $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$sessionid."'");
          $empdtls = mysqli_fetch_object($empdetails);
          $created_by = $empdtls->fullname;//Action Done by this person
          $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_job_description` WHERE `unique_id`='".$id."'");
          $requestby = mysqli_fetch_object($requestbydtls);
          $requestbyid = $requestby->created_by;//created by this person
          $notificationmsg = "JD Process is Hold by ".$created_by;

          saveNotice($con, $last_id,"JD Process", '', "hr/JD/manage_jd.php", '', $notificationmsg, $requestbyid, $sessionid, $date);
          echo 1;

      }
}
?>