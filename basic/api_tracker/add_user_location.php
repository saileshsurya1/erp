<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not
	require_once('functions.php');

	$user_id = $_POST['user_id'];
	$latitude = $_POST['latitude'];
	$longitude = $_POST['longitude'];
	$address = $_POST['address'];
	
	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	if(mysqli_num_rows($result) > 0) 
	{
		$date=date('Y-m-d');
		$created_on=date('Y-m-d H:i:s');
		$query_chk="SELECT * FROM `api_user_location` WHERE `date`='$date' AND `user_id`='$user_id' and `latitude`='$latitude' and `longitude`='$longitude' order by id desc LIMIT 1 ";
		$result_chk=mysqli_query($con , $query_chk);
		
		if(mysqli_num_rows($result_chk) > 0) 
		{
			$data_chk = mysqli_fetch_array($result_chk);
			$query_chk2="SELECT * FROM `api_user_punchin` WHERE `date`='$date' AND `user_id`='$user_id' and `status`='1' ";
				$result_chk2=mysqli_query($con , $query_chk2);
			if(mysqli_num_rows($result_chk2) > 0) 
			{
				$data_chk2 = mysqli_fetch_array($result_chk2);

			$time_taken=DateDiffInterval($data_chk['created_on'],$created_on,'M');
				if($time_taken>15)
				{
					$unplanned_address='';//geolocationaddress($latitude,$longitude);
				}
				else{
					$unplanned_address='';
				}
			$query2="UPDATE  `api_user_location` SET `end_time`='$created_on',`time_taken`='$time_taken' WHERE `date`='$date' AND `user_id`='$user_id' and `latitude`='$latitude' and `longitude`='$longitude' and `id`='".$data_chk['id']."'";
				$result2=mysqli_query($con , $query2);
			}

			$response['status'] = 'failed';
			//$response['total_km'] = $data_chk2['total_km'];
			$response['message'] = 'Already Location added!!';
		}
		else{
			if($latitude!='0.0' and $longitude!='0.0')
			{
				$query_chk2="SELECT * FROM `api_user_punchin` WHERE `date`='$date' AND `user_id`='$user_id' and `status`='1' ";
				$result_chk2=mysqli_query($con , $query_chk2);
				if(mysqli_num_rows($result_chk2) > 0) 
				{
					$data_chk2 = mysqli_fetch_array($result_chk2);

					$query_chk3="SELECT * FROM `api_user_location` WHERE `date`='$date' AND `user_id`='$user_id'  order by id desc LIMIT 1 ";
					$result_chk3=mysqli_query($con , $query_chk3);
					$data_chk3 = mysqli_fetch_array($result_chk3);
					$diifdistance=distancemtr($data_chk3['latitude'],$data_chk3['longitude'],$latitude,$longitude,'k');
					if($data_chk3['time_taken']>15)
					{
						$unplanned_address='';//geolocationaddress($data_chk3['latitude'],$data_chk3['longitude']);
					}
					else{
						$unplanned_address='';
					}
					

					if($diifdistance>0.1)
					{

					$query2="INSERT INTO  `api_user_location` SET `date`='$date', `user_id`='$user_id',`latitude`='$latitude',`longitude`='$longitude',`unplannedstop_address`='$address',`created_on`='$created_on', `status`='1'";
					$result2=mysqli_query($con , $query2);

						$response['status'] = 'success';
						//$response['total_km'] = $data_chk2['total_km'];
						$response['message'] = 'User loaction added  successfully';
					}
					else{
						$time_taken=DateDiffInterval($data_chk3['created_on'],$created_on,'M');
						$query2="UPDATE  `api_user_location` SET `end_time`='$created_on',`time_taken`='$time_taken'WHERE `date`='$date' AND `user_id`='$user_id' AND  `id`='".$data_chk3['id']."'";
							$result2=mysqli_query($con , $query2);

						$response['status'] = 'failed';
						//$response['total_km'] = $data_chk2['total_km'];
						$response['message'] = 'User Location value is not  grater than 100mtr.';
					}
				}
				else{
					$response['status'] = 'failed';
					//$response['total_km'] = 0;
					$response['message'] = 'User Didnot punched-in or punched-out.';
				}
			}
			else{
				$response['status'] = 'failed';
				//$response['total_km'] = 0;
				$response['message'] = 'User Location value is null.';

			}



		    
		}

	}
	else{
		$response['status'] = 'failed';
		//$response['total_km'] = 0;
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);


?>