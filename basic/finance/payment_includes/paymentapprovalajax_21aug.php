<?php 
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../workflownotif.php');include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

if ($_POST['action'] == 'approved') {
   $payreqid = $_POST['rowid'];//request id fin_all_pay_request (id)
   $allpayreqid = $_POST['payrequestid'];//payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
   $reqaprvlmsg =$_POST['reqaprvlmsg'];
   $approvedstage = $_POST['approvedstage'];
   $ttlaprvstg = $_POST['totalstage'];
   $requestfor = $_POST['requestfor'];
   $stat_msg_by = $_SESSION['ERP_SESS_ID'];
   $currentstageno = $_POST['stageno']; // current stage
   $created_on = date('Y-m-d H:i:s');
   $parallel_stage =  $_POST['parallel_stage'];
   $parallel_approver_id = $_POST['parallel_approver_id'];
   $menuid = $_POST['menuid'];
   $cashstatus = Checkcashstatus($con,$menuid);// to get financial status
   $recordetails = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
   $getrecid = mysqli_fetch_object($recordetails);
   $parent_id = $getrecid->id;
   if($cashstatus == '0'){
	   	$approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '".$parent_id."' AND stage_no > '".$currentstageno."' ORDER BY stage_no ASC LIMIT 1");
      $num_rows = mysqli_num_rows($approval_sqrydtls);
      if($num_rows > 0){
        $getstage_details=mysqli_fetch_object($approval_sqrydtls);
        $appro_stage_no = $getstage_details->stage_no; // get approval stage number 
      }else{
        $appro_stage_no = '0';
      }
   }elseif($cashstatus == '1'){
   		$amount_fatch = mysqli_query($con,"SELECT * FROM fin_all_pay_request WHERE `id`='$allpayreqid'");
		  $amount_data = $getapproval=mysqli_fetch_object($amount_fatch);
   }
   if ($appro_stage_no == 0) {
        $payreq_status = 1;
        $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage` = '11',`payreq_status`='".$payreq_status."' WHERE `pay_request_id`='$allpayreqid'");
	   	  $final_ap_date = mysqli_query($con, "UPDATE `fin_payment_request` SET `final_approved_date`='$created_on' WHERE `id`='$payreqid'");
    }else{
        $payreq_status = 2;
        $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET  `current_aprvl_stage` = '".$appro_stage_no."', `payreq_status`='".$payreq_status."' WHERE `pay_request_id`='$allpayreqid'");
    }
    if($updstat){
    	$requestdetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '".$allpayreqid."'");
  	 	$requestrecord = mysqli_fetch_object($requestdetails);
  	 	$final_req_amt = $requestrecord->payreq_amt;
  	 	$paystatus = $requestamount->payreq_status;
  	 	if($requestfor == 'Vendor'){
  	 		//tds calculation 
  	         $tds_cent = mysqli_real_escape_string($con, $_POST['tds_cent']);
  	         $tds_val = mysqli_real_escape_string($con, $_POST['tds_val']);
  	         $payable_amt = mysqli_real_escape_string($con, $_POST['payable_amt']);
  	         $fnlamtqr = mysqli_query($con, "UPDATE `fin_payment_request_vendor_subprj` SET `tds_cent`='$tds_cent', `tds_val`='$tds_val', `payable_amt`='$payable_amt' WHERE `payreqid`='$allpayreqid'");
  	        //tds calculation 
  	 	}
	 	 if($paystatus == '1'){
	 		  $employeeid = $requestrecord->payreq_by_id;
            $last_id = $requestrecord->payreq_id;
            $notificationmsg = "Payment Request for Supplier having Request Amount of: RS ".$final_req_amt." Approved By ".$_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$employeeid,"finance/payment/mngmypayreq.php",'');
	 	  }elseif($paystatus == 2){
     		if($requestfor == 'Vendor'){
              $url = 'finance/payapproval_vendor.php';
           }elseif($requestfor == 'Supplier'){
              $url = 'finance/payapproval_supplier.php';
           }elseif($requestfor == 'Transporter'){
              $url = 'finance/payapproval_transporter.php';
           }elseif($requestfor == 'Rent'){
              $url = 'finance/payapproval_rent.php';
           }elseif($requestfor == 'Others'){
              $url = 'finance/payapproval_others.php';
           }elseif($requestfor == 'GST'){
              $url = 'finance/payapproval_gst.php';
           }elseif($requestfor == 'Withdraw'){
              $url = 'finance/payapproval_withdraw.php';
           }elseif($requestfor == 'Collection'){
              $url = 'finance/payapproval_collection.php';
           }elseif($requestfor == 'Operator'){
              $url = 'finance/payapproval_operator.php';
           }
            $menuid = getMenuById($con,$url);
            $stat = $requestrecord->payreq_status;
            $requestid = $requestrecord->payreq_by_id;
            $deptdetails = mysqli_query($con, "SELECT x.department_id as department_id, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='".$_SESSION['ERP_SESS_ID']. "' UNION (SELECT x.department_id as department_id, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='".$_SESSION['id']. "')");
            $deptdetailstail = mysqli_fetch_object($deptdetails);
            $deptid = $deptdetailstail->department_id;
            $employeeid = getapprover($con,$menuid,$stage_ap,$stat,'','',$deptid,$final_req_amt);
            $last_id = $requestrecord->payreq_id;
        	$notificationmsg = "Payment Request for Supplier having Request Amount of: RS ".$final_req_amt." Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
            sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$employeeid,"finance/payapproval_supplier.php",'');
     	}
      $stage_remarks = getdynamicRemarks($con,$parent_id,$appro_stage_no);// Get Dynamic Remark
     	$detailssql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$currentstageno','$stage_remarks','$payreq_status','$stat_msg_by', '$created_on')");
     	if($detailssql){
     		echo 1;
     	}
    }
}

if ($_POST['action'] == 'hold') {
    $payreqid = $_POST['rowid'];//request id fin_all_pay_request (id)
    $allpayreqid = $_POST['payrequestid'];//payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg =$_POST['reqaprvlmsg'];
    $approvedstage = $_POST['approvedstage'];
    $ttlaprvstg = $_POST['totalstage'];
    $requestfor = $_POST['requestfor'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
	  $payreq_status = 4;
		$fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='4' WHERE `pay_request_id`='".$allpayreqid."'");
    if($fnlstat){
      $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$currentstageno','Hold','$payreq_status','$stat_msg_by', '$created_on')");
      $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$allpayreqid."' AND `payreq_status` = '4'");
      $final_req = mysqli_fetch_object($supplierdetails);
      $last_id = $final_req->payreqid;
      $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");
      $empdtls = mysqli_fetch_object($empdetails);
      $empname = $empdtls->fullname;//Action Done by this person
      $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$allpayreqid."'");
      $requestby = mysqli_fetch_object($requestbydtls);
      $requestbyid = $requestby->payreq_by_id;//created by this person
      /*notification */
      if($requestfor == "Supplier") {
        $notificationmsg = "Payment Request for Supplier having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
        sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
      }elseif($requestfor == "Vendor") {
        $notificationmsg = "Payment Request for Vendor having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
        sendWfnotification($con,$notificationmsg,$last_id,"Vendor",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
      }elseif ($requestfor == "Transporter") {
        $notificationmsg ="Payment Request for Transport having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
        sendWfnotification($con,$notificationmsg,$last_id,"Transporter",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
      }elseif ($requestfor == "Collection") {
        $notificationmsg ="Payment Request for Collection having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
        sendWfnotification($con,$notificationmsg,$last_id,"Collection",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
      }elseif ($reqfor == "Withdraw") {
        $notificationmsg ="Payment Request for Withdraw having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
        sendWfnotification($con,$notificationmsg,$last_id,"Withdraw",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
      }elseif ($reqfor == "GST") {
        $notificationmsg ="Payment Request for GST having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
        sendWfnotification($con,$notificationmsg,$last_id,"GST",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
      }elseif ($reqfor == "Others") {
        $notificationmsg ="Payment Request for Others having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
        sendWfnotification($con,$notificationmsg,$last_id,"Others",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
      }elseif ($reqfor == "Rent") {
        $notificationmsg ="Payment Request for Rent having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
        sendWfnotification($con,$notificationmsg,$last_id,"Rent",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
      }
      /*notification */
    }
    echo 1;
}
if ($_POST['action'] == 'reject') {
   $payreqid = $_POST['rowid'];//row id
   $allpayreqid = $_POST['payrequestid'];//request id
   $reqaprvlmsg =$_POST['reqaprvlmsg'];
   $approvedstage = $_POST['approvedstage'];
   $ttlaprvstg = $_POST['totalstage'];
   $requestfor = $_POST['requestfor'];
   $stat_msg_by = $_SESSION['ERP_SESS_ID'];
   $created_on = date('Y-m-d H:i:s');
   $payreq_status = 6;
   $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`payreq_status`, `stat_msg_by`, `created_on`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$approvedstage','$payreq_status','$stat_msg_by', '$created_on')");
   if($sql) {
   		$gtpnm = mysqli_query($con, "SELECT * FROM `fin_all_pay_request`WHERE `pay_request_id`='$allpayreqid'");
		$fthpnm = mysqli_fetch_object($gtpnm);
		if($requestfor == 'Vendor'){
	       $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='".$payreq_status."' WHERE `pay_request_id`='$allpayreqid'");
	       $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_vendor` SET `status`='".$payreq_status."' WHERE `payreq_id`='$fthpnm->pay_request_id'");
	       $fnlstat2 = mysqli_query($con, "UPDATE `fin_payment_request_vendor_subprj` SET `status`='".$payreq_status."' WHERE `payreqid`='$fthpnm->pay_request_id'");
	       /*notification*/
	       $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$allpayreqid."' AND `payreq_status` = '6'");
	       $final_req = mysqli_fetch_object($supplierdetails);
	       $last_id = $final_req->payreqid;
	       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");
	       $empdtls = mysqli_fetch_object($empdetails);
	       $empname = $empdtls->fullname;//Action Done by this person
	       $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$allpayreqid."'");
	       $requestby = mysqli_fetch_object($requestbydtls);
	       $requestbyid = $requestby->payreq_by_id;//created by this person
	       $notificationmsg = "Payment Request for Vendor having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;
	       sendWfnotification($con,$notificationmsg,$last_id,"Vendor",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
	       echo 1;
	   	}
	   	if($requestfor == 'Supplier'){
	   		$fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `pay_request_id`='$allpayreqid'");
   
             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_supplier` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
   
             $fnlstat2 = mysqli_query($con, "UPDATE `fin_payment_request_supplier_pr` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
   
             $fnlstat3 = mysqli_query($con, "UPDATE `fin_payment_request_supplier_transport` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
   
             /*notification*/
   
               $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$allpayreqid."' AND `payreq_status` = '6'");
   
               $final_req = mysqli_fetch_object($supplierdetails);
   
               $last_id = $final_req->payreqid;
   
               $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");
   
               $empdtls = mysqli_fetch_object($empdetails);
   
               $empname = $empdtls->fullname;//Action Done by this person
   
               $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$allpayreqid."'");
   
               $requestby = mysqli_fetch_object($requestbydtls);
   
               $requestbyid = $requestby->payreq_by_id;//created by this person
   
               $notificationmsg = "Payment Request for Supplier having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;
   
               sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
               echo 1;
	   	}
	   	if($requestfor == 'Rent'){
	   		$fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `pay_request_id`='$allpayreqid'");
   
             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_rent` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
   
             $fnlstat2 = mysqli_query($con, "UPDATE `fin_payment_request_rent_details` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
   
             /*notification*/
   
               $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$allpayreqid."' AND `payreq_status` = '6'");
   
               $final_req = mysqli_fetch_object($supplierdetails);
   
               $last_id = $final_req->payreqid;
   
               $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");
   
               $empdtls = mysqli_fetch_object($empdetails);
   
               $empname = $empdtls->fullname;//Action Done by this person
   
               $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$allpayreqid."'");
   
               $requestby = mysqli_fetch_object($requestbydtls);
   
               $requestbyid = $requestby->payreq_by_id;//created by this person
   
               $notificationmsg = "Payment Request for Rent having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;
   
               sendWfnotification($con,$notificationmsg,$last_id,"Rent",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
   
             /*notification*/
             echo 1;
	   	}
	   	if($requestfor == 'GST'){
	   		$fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `pay_request_id`='$allpayreqid'");
   			$fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_gst` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
   			 $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$allpayreqid."' AND `payreq_status` = '6'");
   
               $final_req = mysqli_fetch_object($supplierdetails);
   
               $last_id = $final_req->payreqid;
   
               $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");
   
               $empdtls = mysqli_fetch_object($empdetails);
   
               $empname = $empdtls->fullname;//Action Done by this person
   
               $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$allpayreqid."'");
   
               $requestby = mysqli_fetch_object($requestbydtls);
   
               $requestbyid = $requestby->payreq_by_id;//created by this person
   
               $notificationmsg = "Payment Request for GST having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;
   
               sendWfnotification($con,$notificationmsg,$last_id,"GST",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');echo 1;
	   	}
	   	if($requestfor == 'Withdraw'){
	   		 $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `pay_request_id`='$allpayreqid'");
   
             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_withdraw` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
   
             /*notification*/
   
               $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$allpayreqid."' AND `payreq_status` = '6'");
   
               $final_req = mysqli_fetch_object($supplierdetails);
   
               $last_id = $final_req->payreqid;
   
               $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");
   
               $empdtls = mysqli_fetch_object($empdetails);
   
               $empname = $empdtls->fullname;//Action Done by this person
   
               $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$allpayreqid."'");
   
               $requestby = mysqli_fetch_object($requestbydtls);
   
               $requestbyid = $requestby->payreq_by_id;//created by this person
   
               $notificationmsg = "Payment Request for Withdraw having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;
   
               sendWfnotification($con,$notificationmsg,$last_id,"Withdraw",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');echo 1;
	   	}
	    if($requestfor == 'Collection'){
	   		$fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `pay_request_id`='$allpayreqid'");
   
             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_collection` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
   
              /*notification*/
   
               $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$allpayreqid."' AND `payreq_status` = '6'");
   
               $final_req = mysqli_fetch_object($supplierdetails);
   
               $last_id = $final_req->payreqid;
   
               $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");
   
               $empdtls = mysqli_fetch_object($empdetails);
   
               $empname = $empdtls->fullname;//Action Done by this person
   
               $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$allpayreqid."'");
   
               $requestby = mysqli_fetch_object($requestbydtls);
   
               $requestbyid = $requestby->payreq_by_id;//created by this person
   
               $notificationmsg = "Payment Request for Collection having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;
   
               sendWfnotification($con,$notificationmsg,$last_id,"Collection",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
   
               /*notification*/ 
               echo 1;
	    }
	    if($requestfor == 'Others'){
	   		$fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `pay_request_id`='$allpayreqid'");
   
             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_others` SET `status`='6' WHERE `payreq_id`='$allpayreqid'");
             /*notification*/
   
               $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$allpayreqid."' AND `payreq_status` = '6'");
   
               $final_req = mysqli_fetch_object($supplierdetails);
   
               $last_id = $final_req->payreqid;
   
               $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");
   
               $empdtls = mysqli_fetch_object($empdetails);
   
               $empname = $empdtls->fullname;//Action Done by this person
   
               $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$allpayreqid."'");
   
               $requestby = mysqli_fetch_object($requestbydtls);
   
               $requestbyid = $requestby->payreq_by_id;//created by this person
   
               $notificationmsg = "Payment Request for Others having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;
   
               sendWfnotification($con,$notificationmsg,$last_id,"Others",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
   
               /*notification*/
               echo 1;
	    }
	    if($requestfor == 'Transporter'){
	   		$fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `pay_request_id`='$allpayreqid'");
             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_transporter` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
   
              /*notification*/
   
               $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$allpayreqid."' AND `payreq_status` = '6'");
   
               $final_req = mysqli_fetch_object($supplierdetails);
   
               $last_id = $final_req->payreqid;
   
               $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");
   
               $empdtls = mysqli_fetch_object($empdetails);
   
               $empname = $empdtls->fullname;//Action Done by this person
   
               $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$allpayreqid."'");
   
               $requestby = mysqli_fetch_object($requestbydtls);
   
               $requestbyid = $requestby->payreq_by_id;//created by this person
   
               $notificationmsg = "Payment Request for Transporter having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;
   
               sendWfnotification($con,$notificationmsg,$last_id,"Transporter",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
   
               /*notification*/
               echo 1;
	    }
   }
}
if ($_POST['action'] == 'release') {
   $payrowid = $_POST['rowid'];//row id
   $payrequestid = $_POST['payrequestid'];//request id
   $reqaprvlmsg =$_POST['reqaprvlmsg'];
   $approvedstage = $_POST['approvedstage'];
   $ttlaprvstg = $_POST['totalstage'];
   $requestfor = $_POST['requestfor'];
   $stat_msg_by = $_SESSION['ERP_SESS_ID'];
   $created_on = date('Y-m-d H:i:s');
   if ($ttlaprvstg == $approvedstage) {
    	$payreq_status = 1;
    }else{
    	$payreq_status = 2;
    }
   $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`payreq_status`, `stat_msg_by`, `created_on`) VALUES ('$payrequestid', '$payrowid', '$reqaprvlmsg', '$approvedstage','$payreq_status','$stat_msg_by', '$created_on')");
    if($sql){
	   	$newnxtstg = $approvedstage + 1;
	    if ($ttlaprvstg == $approvedstage) {
	    	$payreq_status = 1;
	        $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage`='$approvedstage', `nxt_aprvl_stage`='$newnxtstg',`payreq_status`='".$payreq_status."' WHERE `pay_request_id`='".$payrequestid."'");
	    }else{
	    	$payreq_status = 2;
	       $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage`='$approvedstage', `nxt_aprvl_stage`='$newnxtstg', `payreq_status`='".$payreq_status."' WHERE `pay_request_id`='".$payrequestid."'");
	    }
	    $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '4'");
        $final_req = mysqli_fetch_object($supplierdetails);
        $last_id = $final_req->payreqid;
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname;//Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payrequestid."'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id;//created by this person
        /*notification */
        if($requestfor == "Supplier") {
          $notificationmsg = "Payment Request for Supplier having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
      	sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
        }elseif($requestfor == "Vendor") {
          $notificationmsg = "Payment Request for Vendor having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
        sendWfnotification($con,$notificationmsg,$last_id,"Vendor",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
        }elseif ($requestfor == "Transporter") {
          $notificationmsg ="Payment Request for Transport having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
        sendWfnotification($con,$notificationmsg,$last_id,"Transporter",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
        }elseif ($requestfor == "Collection") {
        $notificationmsg ="Payment Request for Collection having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
        sendWfnotification($con,$notificationmsg,$last_id,"Collection",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
    	}elseif ($reqfor == "Withdraw") {
            $notificationmsg ="Payment Request for Withdraw having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
            sendWfnotification($con,$notificationmsg,$last_id,"Withdraw",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
        }elseif ($reqfor == "GST") {
            $notificationmsg ="Payment Request for GST having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
            sendWfnotification($con,$notificationmsg,$last_id,"GST",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
        }elseif ($reqfor == "Others") {
            $notificationmsg ="Payment Request for Others having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
            sendWfnotification($con,$notificationmsg,$last_id,"Others",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
        }elseif ($reqfor == "Rent") {
            $notificationmsg ="Payment Request for Rent having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
            sendWfnotification($con,$notificationmsg,$last_id,"Rent",'','',$requestbyid,"finance/payment/mngmypayreq.php",'');
        }
        /*notification */
        echo 1;
    }
}
?>