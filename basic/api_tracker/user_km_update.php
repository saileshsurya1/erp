<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not
	require_once('functions.php'); 

	$date=date('Y-m-d');
	 $user_id = $_POST['user_id'];
	 $token = $_POST['token'];

	 
	
	  $total_km = getTotalDistance($con,$user_id,$date);//$_POST['total_km'];
	
	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	if(mysqli_num_rows($result) > 0) 
	{
		
		$created_on=date('Y-m-d H:i:s');

		$query_chk="SELECT * FROM `api_user_punchin` WHERE  `user_id`='$user_id' and `date`='$date' ";
		$result_chk=mysqli_query($con , $query_chk);
		if(mysqli_num_rows($result_chk) > 0) 
		{
			$row_chk=mysqli_fetch_object($result_chk);
			$query2="UPDATE   `api_user_punchin` SET `total_km`='$total_km' WHERE  `user_id`='$user_id' and `date`='$date' ";
		   $result2=mysqli_query($con , $query2);
		   
		   if($result2)
		   {
		   		if( $total_km>50 and $row_chk->alert_status==0 )//$user_id=='415' and
		   		{
		   			$msg="You have Crossed 50 KM above";
		   			$title=getEmployeeName($con,$user_id);
		   			send_distance_alert($token,$msg,$title);
		   			$query3="UPDATE   `api_user_punchin` SET `alert_status`='1' WHERE  `user_id`='$user_id' and `date`='$date' ";
		  			 $result3=mysqli_query($con , $query3);
		   		}
			$response['status'] = 'success';
			$response['total_km'] = $total_km;
			$response['message'] = 'KM details Update successfully';
			}
			else{
				$response['status'] = 'failed';
				$response['total_km'] = 0;
			   $response['message'] = 'Query error!!';
			}

		}
		else{
		
		    $response['status'] = 'failed';
		    $response['total_km'] = 0;
			$response['message'] = 'No punchin details found!!';
		}

	}
	else{
		$response['status'] = 'failed';
		$response['total_km'] = 0;
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);
?>
