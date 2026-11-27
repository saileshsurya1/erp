<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not

	$user_id = $_POST['user_id'];
	$customername = $_POST['customername'];
	$selectpurpose = $_POST['selectpurpose'];
	$startdate = date('Y-m-d',strtotime($_POST['startdate']));
	$starttime = date('H:i:s',strtotime($_POST['starttime']));
	$endtime = date('H:i:s',strtotime($_POST['endtime']));
	$lat = $_POST['lat'];
	$long = $_POST['long'];
	$subject = $_POST['subject'];
	$description = $_POST['description'];
	$address = $_POST['address'];
	$visit_id = $_POST['visit_id'];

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
		$query2="UPDATE `api_user_visit` SET `date`='$date',`customer_id`='$customername',`purpose_id`='$selectpurpose',`start_date`='$startdate', `user_id`='$user_id',`start_time`='$starttime',`end_time`='$endtime',`subject`='$subject',`description`='$description',`address`='$address',`lat`='$lat',`long`='$long',`visit_status`='1',`created_on`='$created_on', `status`='1' WHERE id='$visit_id'";
		$result2=mysqli_query($con , $query2);
		if($result2)
			{
			    $response['status'] = 'success';
				$response['message'] = 'Visit Updated  successfully';
			}
			else{
				$response['status'] = 'failed';
				$response['message'] = 'Visit Updated  failed';
			}
		//}

	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);
?>