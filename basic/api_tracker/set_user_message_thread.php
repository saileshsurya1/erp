<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not
	require_once('functions.php');

	$sender_id = $_POST['sender_id'];
	$receiver_id = $_POST['receiver_id'];
	
	
	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$sender_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	if(mysqli_num_rows($result) > 0) 
	{
		$date=date('Y-m-d');
		$created_on=date('Y-m-d H:i:s');
		$query_chk="SELECT * FROM `api_user_message_thread` WHERE  (`sender_id`='$sender_id' and `receiver_id`='$receiver_id' ) or ( `sender_id`='$receiver_id' and `receiver_id`='$sender_id' ) and status=1  order by id desc LIMIT 1 ";
		$result_chk=mysqli_query($con , $query_chk);
		
		if(mysqli_num_rows($result_chk) > 0) 
		{

			$response['status'] = 'failed';
			$response['message'] = 'Already Message thread is exist!!';
		}
		else{
		
			$query2="INSERT INTO  `api_user_message_thread` SET `date`='$date', `sender_id`='$sender_id',`receiver_id`='$receiver_id',`created_date`='$created_on', `status`='1'";
			$result2=mysqli_query($con , $query2);

				$response['status'] = 'success';
				$response['message'] = 'User Message thread added  successfully';
					
			
		}

	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);


?>