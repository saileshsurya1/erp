<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not

	$user_id = $_POST['user_id'];
	$visit_id = $_POST['visit_id'];
	$customer_id = $_POST['customer_id'];
	$visit_rating = $_POST['visit_rating'];
	$visit_description = $_POST['visit_description'];
	$startdate = date('Y-m-d',strtotime($_POST['startdate']));
	$starttime = $_POST['starttime'];
	$endtime = $_POST['endtime'];
	$action_subject = $_POST['action_subject'];
	$action_description = $_POST['action_description'];
	$action_type = $_POST['action_type'];

	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	if(mysqli_num_rows($result) > 0) 
	{
		$date=date('Y-m-d');
		$created_on=date('Y-m-d H:i:s');
		$query_chk="SELECT * FROM `api_user_visit_outcome` WHERE `date`='$date' AND `user_id`='$user_id' and `visit_id`='$visit_id' and customer_id='$customer_id'";
		$result_chk=mysqli_query($con , $query_chk);
		if(mysqli_num_rows($result_chk) > 0) 
		{
			$response['status'] = 'failed';
			$response['message'] = 'Already visit outcome reported!!';
		}
		else{
		$query2="INSERT INTO  `api_user_visit_outcome` SET `date`='$date',`customer_id`='$customer_id',`visit_id`='$visit_id',`start_date`='$startdate', `user_id`='$user_id',`start_time`='$starttime',`end_time`='$endtime',`action_subject`='$action_subject',`action_description`='$action_description',`action_type`='$action_type',`visit_description`='$visit_description',`visit_rating`='$visit_rating',`created_on`='$created_on', `status`='1'";
		$result2=mysqli_query($con , $query2);



		    $response['status'] = 'success';
			$response['message'] = 'Visit outcome added  successfully';
		}

	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);
?>