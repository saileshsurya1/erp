<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not
	require_once('functions.php');


	$user_id = $_POST['user_id'];
	$token = $_POST['token'];
	$message = $_POST['message'];
	$thread_id = $_POST['thread_id'];
	
	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	if(mysqli_num_rows($result) > 0) 
	{
		$date=date('Y-m-d');
		$created_on=date('Y-m-d H:i:s');
		
		$query2="INSERT INTO  `api_user_messages` SET `thread_id`='$thread_id',`sender_id`='$user_id', `message`='$message',`created_on`='$created_on', `status`='1'";
		$result2=mysqli_query($con , $query2);

		$usertitle=getEmployeeName($con,$user_id);
		send_notification($token,$message,$usertitle);

		    $response['status'] = 'success';
			$response['message'] = 'Message send  successfully';

	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);
?>