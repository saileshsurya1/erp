<?php
	//Include database connection details
	require_once('../config.php');
	require_once('checkauth.php');   //Auth key check exist or not
	$expid = $_POST['expid'];
	$iniexpid = $_POST['iniexpid'];

	$getmaindata=mysqli_query($con,"SELECT `journal_id`,`amount` from `exp_journal_expenditure` WHERE id='$expid'");
	$getdata = mysqli_fetch_object($getmaindata);
	$journal_id = $getdata->journal_id;
	$amount = $getdata->amount;

	$getamount=mysqli_query($con,"SELECT `id`,`total_amount` from `exp_journal_entry` WHERE id='$journal_id'");
	$getamountdata=mysqli_fetch_object($getamount);
	$total_amount = $getamountdata->total_amount;
	$deduct_amount = $total_amount - $amount;

	$sqlupdt=mysqli_query($con,"DELETE FROM `exp_journal_expenditure` WHERE id='$expid'");
	$sqlupdt=mysqli_query($con,"DELETE FROM `exp_journal_expenditure_orginal` WHERE id='$iniexpid'");
	if($sqlupdt)
	{
		$amntupdt=mysqli_query($con,"UPDATE `exp_journal_entry` SET `total_amount`='$deduct_amount' WHERE id='$journal_id'");

		$response['status'] = 'success';
		$response['message'] = 'Expense deleted ';	
	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'Expense deleted failed';	
	}
echo  json_encode($response);
?>