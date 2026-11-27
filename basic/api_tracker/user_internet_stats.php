<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not
	require_once('functions.php');


	$user_id = $_POST['user_id'];
	$start_time = $_POST['start_time'];
	$end_time = $_POST['end_time'];
	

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
			
			
		//Live Internet track
			if($start_time!='' and $end_time!='')
			{

				$query_chk2="SELECT * FROM `api_user_internet_status` WHERE `date`='$date' AND `user_id`='$user_id' AND `created_on`='$start_time' ORDER BY id DESC LIMIT 1 ";
				$result_chk2=mysqli_query($con , $query_chk2);
				if(mysqli_num_rows($result_chk2) > 0) 
				{
					$data_chk2 = mysqli_fetch_array($result_chk2);
					if($data_chk2['ended_on']!=$end_time)
					{
						$time_gap=DateDiffInterval($data_chk2['created_on'],$end_time,'M');

						$query2="UPDATE   `api_user_internet_status` SET `ended_on`='$end_time',`time_gap`='$time_gap' WHERE `date`='$date' AND `user_id`='$user_id' AND `created_on`='$start_time' and `id`='".$data_chk2['id']."' ";
				   		$result2=mysqli_query($con , $query2);

				   		$response['status'] = 'success';
						$response['message'] = 'Internet Status Updated successfully.';
					}
					else{
						$response['status'] = 'failed';
			    		$response['message'] = 'Internet status already exist';
					}
					

					
				}
				else{
				$time_gap=DateDiffInterval($start_time,$end_time,'M');
				$query2="INSERT INTO  `api_user_internet_status` SET `date`='$date', `user_id`='$user_id',`created_on`='$start_time',`ended_on`='$end_time',`time_gap`='$time_gap' , `status`='1'";
				$result2=mysqli_query($con , $query2);

					$response['status'] = 'success';
					$response['message'] = 'Internet Status enter successful';

				   
				}
			}
			else{
					$response['status'] = 'failed';
					$response['message'] = 'Starttime/Endtime not found for entry';
				}
			//Live Internet track end
		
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