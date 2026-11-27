<?php

	$auth_key = $_POST['auth_key'];

	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `auth_key`='$auth_key' AND  `status`='1'";
	
	$result=mysqli_query($con , $query);
	if(mysqli_num_rows($result) == 0) 
	{
			http_response_code(401);
			$response['status'] = 'failed';
			$response['message'] = 'User Authentication failed';
			echo  json_encode($response);
			exit();
	}

?>