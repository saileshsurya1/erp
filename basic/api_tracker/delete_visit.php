<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not

	$user_id = $_POST['user_id'];
	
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
		$query2="UPDATE `api_user_visit` SET  `status`='0' WHERE id='$visit_id'";
		$result2=mysqli_query($con , $query2);
			if($result2)
			{
				$response['status'] = 'success';
				$response['message'] = 'Visit deleted  successfully';	
			}
			else{
				$response['status'] = 'failed';
				$response['message'] = 'Visit deleted  failed';	
			}


		    
		//}

	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);
?>