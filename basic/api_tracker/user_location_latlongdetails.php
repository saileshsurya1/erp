<?php
	//Include database connection details
	require_once('../config.php');
	require_once('checkauth.php');   //Auth key check exist or not

	$user_id = $_POST['user_id'];

	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	if(mysqli_num_rows($result) > 0) 
	{	
			$date=date('Y-m-d');
			$data = mysqli_fetch_assoc($result);

			$query_loc="SELECT * FROM `api_user_location` WHERE `user_id`='$user_id' AND `date`='$date' AND  `status`='1' order by id desc LIMIT 1";
			$result_loc=mysqli_query($con , $query_loc);
			$data_loc = mysqli_fetch_assoc($result_loc);

			$query_punchloc="SELECT * FROM `api_user_punchin` WHERE `user_id`='$user_id' AND `date`='$date' AND  `status`='1' order by id ASC LIMIT 1";
			$result_punchloc=mysqli_query($con , $query_punchloc);
			$data_punchloc = mysqli_fetch_assoc($result_punchloc);
			
			$response['end_lat']=$data_loc['latitude'];
			$response['end_long']=$data_loc['longitude'];
			$response['end_time']=date('h:i A', strtotime($data_loc['created_on']));
			$response['start_lat']=$data_punchloc['punchin_lat'];
			$response['start_long']=$data_punchloc['punchin_long'];
			$response['start_time']=date('h:i A', strtotime($data_punchloc['created_on']));



		    $response['status']='success';
		    $response['message'] = 'Location details fetch successfully';


			
	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User Data not found';
	}
echo  json_encode($response);
?>