<?php
	//Include database connection details
	require_once('../config.php');

	$ch = curl_init();
	$json = file_get_contents("php://input");
	$encodeddt=json_decode($json);
 	$auth_key = $encodeddt->auth_key;
	require_once('checkautharr.php');   //Auth key check exist or not

	$user_id = $encodeddt->user_id;
	$prj_nm = $encodeddt->projectnm;
	$sub_prj_nm = $encodeddt->subproject;
	$exp_reason = $encodeddt->exp_reason;
	$exp_reasons_subgroup = $encodeddt->exp_reasons_subgroup;

	if ($exp_reasons_subgroup=="NA") {
		$exp_rsn_subgroup="";
	}else{
		$exp_rsn_subgroup=$exp_reasons_subgroup;
	}

	$query="SELECT j.`id`,j.`ref_no`,j.`employee_name`,j.`project`,j.`subproject`,j.`dt`,j.`finl_aprvl`,j.`organisation`,b.id AS expdid,b.`journal_id`,b.`amount`,b.`expense_reasons`,b.`expense_reasons_subgroup`,b.`exp_dt` FROM `exp_journal_entry` j, `exp_journal_expenditure` b WHERE j.`id`=b.`journal_id` AND j.`status`='1' AND j.`employee_name`='$user_id' AND j.`project`='$prj_nm' AND j.`subproject`='$sub_prj_nm' AND b.`expense_reasons`='$exp_reason' AND b.`expense_reasons_subgroup`='$exp_rsn_subgroup'";
	$result=mysqli_query($con , $query);
	$response=array();
	$response1=array();
	if(mysqli_num_rows($result) > 0) 
	{	
		$date=date('Y-m-d');
		while($data = mysqli_fetch_array($result))
		{
			$response['id']= $data['id'];
			$response['ref_no']= $data['ref_no'];
			$response['amount']=$data['amount'];
			$response['dt']=$data['dt'];
			$records[] = $response;
	    }
	      /*$response1['status'] = 'success';
	      $response1["message"]= $records;	*/

	      $response1['status'] = 'success';
	      $response1["expenses"]= $records;
	}
	else{
		$response1['status'] = 'failed';
		$response1['message'] = 'User Data not found';
	}
echo  json_encode($response1);
?>