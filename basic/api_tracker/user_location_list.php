<?php
	//Include database connection details
	require_once('../config.php');
	require_once('checkauth.php');   //Auth key check exist or not

	$user_id = $_POST['user_id'];
	$date=date('Y-m-d');
	//Authntetic user or not
	$query="SELECT * FROM `api_user_location` WHERE user_id='$user_id' and `date`='$date' and `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	$response1=array();
	if(mysqli_num_rows($result) > 0) 
	{	
			
			//$name=array();
			while($data = mysqli_fetch_array($result))
			{

			
			
			$response['latitude']= $data['latitude'];
			$response['longitude']=$data['longitude'];
			//$response['loc_id']=$data['id'];
			

			array_push($response1,$response);
		    }
				
	}
	else{
		$response1['status'] = 'failed';
		$response1['message'] = 'User location  Data not found';
	}
echo  json_encode($response1);


?>