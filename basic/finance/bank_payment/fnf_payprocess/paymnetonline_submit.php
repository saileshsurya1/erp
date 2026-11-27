<?php
	require_once('../../../auth.php');
	require_once('../../../config.php');
	$data = array();
	//include('function.php');
	if(isset($_POST['orgnist']) && $_POST['mode'] == 'online'){
		$orgnist      = $_POST['orgnist'];
		$bankname     = $_POST['bankname']; 
		$debitaccount = $_POST['debitaccount'];
		if($debitaccount == '259692205054' || $debitaccount == '650014140074' || $debitaccount == '650014137098'){
			//$customerid = $_POST['customerid'];
			$customerid = '53036446';
		}else{
			$customerid = '0';
		}
		//$customerid = $_POST['customerid'];
		/*$customerid = '53036446';*/
		$tobeneficiary = $_POST['tobeneficiary'];
		$toamount    = $_POST['toamount'];
		$transfer_type= $_POST['transfer_type'];
		$toaccnumber = $_POST['toaccnumber'];
		$toifsc      = $_POST['toifsc'];
		$parameter   = $_POST['parameter'];
		$paymentid   = mysqli_real_escape_string($con, $_POST['paymentid']);
		$tablename   = $_POST['tablename'];
		$modulename  = $_POST['modulename'];
		$benecode    = $_POST['benecode'];
		$created_on  = date('Y-m-d H:i:s');
		$remark      = $_POST['remark'];

		
		//$recorddetails = mysqli_query($con, "SELECT created_on,created_by,settlement_unique_id FROM `".$tablename."` WHERE `id`='".$paymentid."'");
		$recorddetails = mysqli_query($con, "SELECT created_on,created_by,settlement_unique_id FROM `hr_fnf_settlements` WHERE `id`='".$paymentid."'");
		$recorddata = mysqli_fetch_object($recorddetails);
		$reqfor     = 'FNF';
		$request_date  = explode(' ', $recorddata->created_on)[0];
		$request_amount= $toamount;
		$request_by = $recorddata->created_by;
		$req_no = $recorddata->settlement_unique_id;
		
		$req_type = "6"; 
		 
		$empid = $_SESSION['ERP_SESS_ID'];

		$allpayupqr = mysqli_query($con, "UPDATE `hr_fnf_settlements` SET `payment_status`='2',`payment_type` = '1' WHERE `id`='$paymentid'");

		$splrinqr = mysqli_query($con, "INSERT INTO `fin_online_payment_details` (`request_num`,`request_number`,`request_for`, `request_date`, `request_amount`, `request_by`, `bene_ficiary_name`, `bene_ficiary_account_number`,`bene_ficiary_IFSC_code`, `debit_account`, `customer_id`,`customer_refnum`,`organisation_id`, `pending_status`,`pending_code`,`IBLRefNo`,`last_updated`,`payment_mode`,`benecode`,`payment_by`,`remark`) VALUES ('$paymentid','$req_no','$reqfor','$request_date','$request_amount','$request_by','$tobeneficiary', '$toaccnumber','$toifsc','$debitaccount', '$customerid','','$orgnist', '', '','','','$transfer_type','$benecode','$empid','$remark')");

		
		$data = array();
		if($splrinqr){
		$lastinsertid = mysqli_insert_id($con);

		//$allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='2' AND  payment_type = '1' WHERE `id`='$paymentid'");
		$trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('$req_type','$paymentid','0','$bankname','$empid','Online payment for Demant Account ($debitaccount)','$reqfor','$created_on')"); // insert into history table
		if($allpayupqr){
			$data['result'] = '1';
			$data['insertid'] =  $lastinsertid;
			echo json_encode($data);
		}else{
			$data['result'] = '2';
			echo json_encode($data);
		} 
		}else{
			$data['result'] = '2';
			echo json_encode($data);
		}
	}  
?>