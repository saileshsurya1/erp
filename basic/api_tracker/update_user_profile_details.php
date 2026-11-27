<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not

	$cdate=date('Ymd');
	$user_id = $_POST['user_id'];
	$photo = $user_id.$cdate.'.jpg';
	 $base64_string = $_POST['base64_string'];
	$output_file='../tracker/api/dp/'.$photo;
	$output_basefile='https://dev-test-erp.co.in/basic/tracker/api/dp/'.$photo;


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
			$query2="UPDATE   `api_user_profile_details` SET `photo`='dp/".$photo."' WHERE  `emp_id`='$user_id' ";
		   $result2=mysqli_query($con , $query2);
		   file_put_contents($output_file, base64_decode($base64_string));
		   

			$response['img'] = $photo;
			$response['status'] = 'success';
			$response['message'] = 'Profile details Update successfully';

		}
		else{
		$query2="INSERT INTO  `api_user_profile_details` SET  `emp_id`='$user_id',`photo`='dp/".$photo."',`status`='1',`created_on`='$created_on'";
		$result2=mysqli_query($con , $query2);
		file_put_contents($output_file, base64_decode($base64_string));

			$response['img'] = $photo;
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