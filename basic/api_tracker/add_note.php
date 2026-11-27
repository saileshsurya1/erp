<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not

	$user_id = $_POST['user_id'];
	$customer_id = $_POST['customer_id'];
	$note = $_POST['note'];
	
	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	if(mysqli_num_rows($result) > 0) 
	{
		$date=date('Y-m-d');
		$created_on=date('Y-m-d H:i:s');
		/*$query_chk="SELECT * FROM `api_user_visit` WHERE `date`='$date' AND `user_id`='$user_id' ";
		$result_chk=mysqli_query($con , $query_chk);
		if(mysqli_num_rows($result_chk) > 0) 
		{
			$response['status'] = 'failed';
			$response['message'] = 'Already Punched in!!';
		}
		else{*/
		$query2="INSERT INTO  `api_user_visit_note` SET `date`='$date', `user_id`='$user_id',`customer_id`='$customer_id',`note`='$note',`created_on`='$created_on', `status`='1'";
		$result2=mysqli_query($con , $query2);



		    $response['status'] = 'success';
			$response['message'] = 'User Notes added  successfully';
		//}

	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);
?>