<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not

	$user_id = $_POST['user_id'];
	$emp_type = $_POST['emp_type'];
	$report_to = $_POST['report_to'];
	


	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	if(mysqli_num_rows($result) > 0) 
	{
		$date=date('Y-m-d');
		$created_on=date('Y-m-d H:i:s');

		$query_chk="SELECT * FROM `api_user_profile_details` WHERE  `emp_id`='$user_id' ";
		$result_chk=mysqli_query($con , $query_chk);
		if(mysqli_num_rows($result_chk) > 0) 
		{
	       $query2="UPDATE   `api_user_profile_details` SET `emp_type`='$emp_type',`report_to`='$report_to' WHERE  `emp_id`='$user_id' ";
		   $result2=mysqli_query($con , $query2);
		   

			$response['status'] = 'success';
			$response['message'] = 'Profile details Update successfully';

		}
		else{
		$query2="INSERT INTO  `api_user_profile_details` SET  `emp_id`='$user_id',`emp_type`='$emp_type',`report_to`='$report_to',`status`='1',`created_on`='$created_on'";
		$result2=mysqli_query($con , $query2);

		    $response['status'] = 'success';
			$response['message'] = 'Profile details enter successful';
		}

	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);
?>