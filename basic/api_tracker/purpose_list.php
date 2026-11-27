<?php
	//Include database connection details
	require_once('../config.php');
	require_once('checkauth.php');   //Auth key check exist or not



	$query_chk="SELECT * FROM `api_purpose` WHERE `status`='1'";
	$result_chk=mysqli_query($con , $query_chk);
	$response=array();
	$result=array();
	if(mysqli_num_rows($result_chk) > 0) 
	{
		while($data = mysqli_fetch_array($result_chk))
		{
		$result['purpose']=$data['purpose'];
		$result['id']=$data['id'];
		array_push($response,$result);
		}

		//$response['status'] = 'success';
		//$response['message'] = 'Profile details fetch successfully';
	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'No Data not found';
	}
echo  json_encode($response);
?>