<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not

	$user_id = $_POST['user_id'];
	$visit_id = $_POST['visit_id'];
	$date=date('Y-m-d');
	$created_on=date('Y-m-d H:i:s');
	
	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	if(mysqli_num_rows($result) > 0) 
	{
		$query_chk="SELECT * FROM `api_user_punchin` WHERE `date`='$date' AND `user_id`='$user_id' and status='1' ";
		$result_chk=mysqli_query($con , $query_chk);
		if(mysqli_num_rows($result_chk) > 0) 
		{
			$query_chk2="SELECT * FROM `api_user_visit` WHERE `date`='$date' AND `user_id`='$user_id' and `id`='$visit_id' and  `checkin_status`='1'";
			$result_chk2=mysqli_query($con , $query_chk2);
			if(mysqli_num_rows($result_chk2) ==1) 
			{
				$response['status'] = 'failed';
				$response['message'] = 'You have already Checked in another  visit!!Please check-out before check-in';
			}
			else{
			
				$query_chk="SELECT * FROM `api_user_visit` WHERE `date`='$date' AND `user_id`='$user_id' and `id`='$visit_id' and  `checkin_status`='0'";
				$result_chk=mysqli_query($con , $query_chk);
				if(mysqli_num_rows($result_chk) > 0) 
				{
					$query2="UPDATE `api_user_visit` SET `checkin_status`='1', `visit_status`='2',`checkin_time`='$created_on' WHERE `id`='$visit_id'";
				$result2=mysqli_query($con , $query2);

					$response['status'] = 'success';
					$response['message'] = 'User Checked in  successfully';
				}
				else{
				
				    $response['status'] = 'failed';
					$response['message'] = 'You have already completed the visit!!';
				}
			}
		}
		else{
				$response['status'] = 'failed';
				$response['message'] = 'You need to punch-in before check-in!!';
		}

	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);
?>