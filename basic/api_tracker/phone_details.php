<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not
	require_once('functions.php');


	$user_id = $_POST['user_id'];
	$batery_percent = $_POST['batery_percent'];
	$gps = $_POST['gps'];
	$network = $_POST['network'];
	$app_version = $_POST['app_version'];
	$android_version = $_POST['android_version'];
	$phone_model = $_POST['phone_model'];

	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	if(mysqli_num_rows($result) > 0) 
	{
		$date=date('Y-m-d');
		$created_on=date('Y-m-d H:i:s');
		$query_chk23="SELECT * FROM `api_user_punchin` WHERE `date`='$date' AND `user_id`='$user_id' and `status`='1' ";
			$result_chk23=mysqli_query($con , $query_chk23);
		if(mysqli_num_rows($result_chk23) > 0) 
		{
			
			$query_chk="SELECT * FROM `api_user_phone_details` WHERE `date`='$date' AND `user_id`='$user_id' ";
			$result_chk=mysqli_query($con , $query_chk);
			if(mysqli_num_rows($result_chk) > 0) 
			{
				$query2="UPDATE   `api_user_phone_details` SET `batery_percent`='$batery_percent',`gps`='$gps', `network`='$network',`app_version`='$app_version',`android_version`='$android_version',`phone_model`='$phone_model',`updated_on`='$created_on' WHERE `date`='$date' AND `user_id`='$user_id' ";
			   $result2=mysqli_query($con , $query2);

				$response['status'] = 'success';
				$response['message'] = 'Phone details Update successfully';
			}
			else{
			$query2="INSERT INTO  `api_user_phone_details` SET `date`='$date', `user_id`='$user_id',`batery_percent`='$batery_percent',`gps`='$gps', `network`='$network',`app_version`='$app_version',`android_version`='$android_version',`phone_model`='$phone_model',`status`='1'";
			$result2=mysqli_query($con , $query2);



			    $response['status'] = 'success';
				$response['message'] = 'Phone details enter successful';
			}
		//Live gps track
		

			$query_chk2="SELECT * FROM `api_user_gps_status` WHERE `date`='$date' AND `user_id`='$user_id' ORDER BY id DESC LIMIT 1 ";
			$result_chk2=mysqli_query($con , $query_chk2);
			if(mysqli_num_rows($result_chk2) > 0) 
			{
				$data_chk2 = mysqli_fetch_array($result_chk2);
				if($data_chk2['gps']==$gps)
				{
					$time_gap=DateDiffInterval($data_chk2['created_on'],$created_on,'M');

					$query2="UPDATE   `api_user_gps_status` SET `batery_percent`='$batery_percent',`gps`='$gps', `network`='$network' ,`ended_on`='$created_on',`time_gap`='$time_gap' WHERE `date`='$date' AND `user_id`='$user_id' and `id`='".$data_chk2['id']."' ";
			   		$result2=mysqli_query($con , $query2);
				}
				else{
					$query2="INSERT INTO  `api_user_gps_status` SET `date`='$date', `user_id`='$user_id',`batery_percent`='$batery_percent',`gps`='$gps', `network`='$network',`created_on`='$created_on',`status`='1'";
					$result2=mysqli_query($con , $query2);
				}
				

				
			}
			else{
			$query2="INSERT INTO  `api_user_gps_status` SET `date`='$date', `user_id`='$user_id',`batery_percent`='$batery_percent',`gps`='$gps', `network`='$network',`created_on`='$created_on',`status`='1'";
			$result2=mysqli_query($con , $query2);



			   
			}
			//Live gps track end
	    }
	    else{
	    	$response['status'] = 'failed';
		    $response['message'] = 'User must be punched-in';
	    }
		

	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);
?>