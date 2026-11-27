<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not

	$user_id = $_POST['user_id'];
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
			
			
				$query3="SELECT * FROM `api_user_punchin` WHERE  `date`='$date' AND `user_id`='$user_id' ";
				$result3=mysqli_query($con , $query3);
				$data = mysqli_fetch_assoc($result3);
				if($data['work_status'] == 0) 
				{
					$query2="UPDATE `api_user_punchin` SET `work_status`='1' WHERE `date`='$date' AND `user_id`='$user_id'";
				    $result2=mysqli_query($con , $query2);

					$response['status'] = 'success';
					$response['work_status'] = 1;
					$response['message'] = 'Work status changed  successfully';
				}
				else{
					$query2="UPDATE `api_user_punchin` SET `work_status`='0' WHERE  `date`='$date' AND `user_id`='$user_id'";
				    $result2=mysqli_query($con , $query2);

				    $response['status'] = 'success';
				    $response['work_status'] = 0;
					$response['message'] = 'Work status changed  successfully';
				}
		}
		else{
				$response['status'] = 'success';
				$response['work_status'] = 2;
				$response['message'] = 'You need to punch-in before check-in!!';
		}

	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);
?>