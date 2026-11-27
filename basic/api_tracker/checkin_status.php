<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not
	require_once('functions.php'); //function for global access


	$user_id = $_POST['user_id'];
	$visit_id = $_POST['visit_id'];

	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	if(mysqli_num_rows($result) > 0) 
	{
		$date=date('Y-m-d');
		$query_chk="SELECT * FROM `api_user_visit` WHERE `date`='$date' AND `user_id`='$user_id' and `id`='$visit_id' ";
		$result_chk=mysqli_query($con , $query_chk);
		if(mysqli_num_rows($result_chk) > 0) 
		{
		$query2="SELECT * FROM   `api_user_visit` WHERE  `date`='$date' AND `user_id`='$user_id' and `id`='$visit_id'";
		$result2=mysqli_query($con , $query2);
		$data = mysqli_fetch_assoc($result2);

		 $response['visit_intime'] = date('h:i A', strtotime($data['start_time']));
		 $response['visit_outtime'] = date('h:i A' ,strtotime($data['end_time']));
		 $response['checkin_status'] = $data['checkin_status'];
		 $response['customer_name']=getCustomerName($con,$data['customer_id']);
		 $response['status'] = 'success';
		 $response['message'] = 'Check-in status fetch successfully';
		}
		else{
			$response['status'] = 'success';
			$response['checkin_status'] = 0;
			$response['customer_name']=null;
			$response['visit_intime'] = null;
		    $response['visit_outtime'] = null;
			$response['message'] = 'User have no punching time';
		}

	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);
?>