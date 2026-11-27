<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not

	$user_id = $_POST['user_id'];
	$punch_in = $_POST['punch_in'];
	$punchin_address = $_POST['punchin_address'];
	$punchin_lat = $_POST['punchin_lat'];
	$punchin_long = $_POST['punchin_long'];
	$token = $_POST['token'];

	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	if(mysqli_num_rows($result) > 0) 
	{
		$date=date('Y-m-d');
		$created_on=date('Y-m-d H:i:s');
		$query_chk="SELECT * FROM `api_user_punchin` WHERE `date`='$date' AND `user_id`='$user_id' ";
		$result_chk=mysqli_query($con , $query_chk);
		if(mysqli_num_rows($result_chk) > 0) 
		{
			$data = mysqli_fetch_assoc($result_chk);
			/*$query2="UPDATE  `api_user_punchin` SET `punch_in`='$punch_in',`punchin_address`='$punchin_address',`punchin_lat`='$punchin_lat',`punchin_long`='$punchin_long', `status`='1',`punch_out`='',`punchout_address`='',`punchout_lat`='',`punchout_long`='' WHERE `date`='$date' AND `user_id`='$user_id'";
			$result2=mysqli_query($con , $query2);

			$response['punch_intime'] = date('h:i A d M Y', strtotime($punch_in));
		    $response['status'] = 'success';
			$response['message'] = 'Punch in successful';*/

			$response['punch_intime'] = date('h:i A d M Y', strtotime($data['punch_in']));
			$response['status'] = 'failed';
			$response['message'] = 'Already Punched in!!';
		}
		else{
		$query2="INSERT INTO  `api_user_punchin` SET `date`='$date', `user_id`='$user_id',`punch_in`='$punch_in',`punchin_address`='$punchin_address',`punchin_lat`='$punchin_lat',`punchin_long`='$punchin_long', `status`='1'";
		$result2=mysqli_query($con , $query2);

		//Update Device token if not exist

			$query_chk2="SELECT * FROM `api_user_profile_details` WHERE  `emp_id`='$user_id' ";
			$result_chk2=mysqli_query($con , $query_chk2);
			if(mysqli_num_rows($result_chk2) > 0) 
			{
		       $query23="UPDATE   `api_user_profile_details` SET `device_token`='$token' WHERE  `emp_id`='$user_id' ";
			   $result23=mysqli_query($con , $query23);

			}
			else{
			$query23="INSERT INTO  `api_user_profile_details` SET  `emp_id`='$user_id',`device_token`='$token',`status`='1',`created_on`='$created_on'";
			$result23=mysqli_query($con , $query23);

			}
			//End Update device token

			//Update punch-in time in hr attendance

	       $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$user_id'");
	        $res = mysqli_fetch_object($qry);
	        $m_ref = $res->mstr_ref_id;
	        if($m_ref == 0){
	         $ftchmstrdata = mysqli_query($con,"SELECT z.loc_type FROM mstr_emp x, hr_employee_service_register y,hr_location z WHERE x.id=y.emp_name AND x.id='$user_id' AND z.id=y.location_id and z.status='1'");
	           } else {
	           $ftchmstrdata = mysqli_query($con,"SELECT  z.loc_type FROM mstr_emp x, hr_employee_service_register y,hr_location z WHERE x.mstr_ref_id=y.ref_id AND y.ref_id='$m_ref' AND z.id=y.location_id and z.status='1'");
	                                                               
	            }
	        $afmstrdata =mysqli_fetch_object($ftchmstrdata);
	        if($afmstrdata->loc_type!='office')
	        { 
				$query3="UPDATE  `hr_attendance_mstr` SET `f_in_time`='$punch_in', `in_status`='1',`in_app_status`='1' WHERE `pdate`='$date' AND `mstr_emp_id`='$user_id'  AND `status`='1'";
				$result3=mysqli_query($con , $query3);
			}

			


		    $response['punch_intime'] = date('h:i A d M Y', strtotime($punch_in));
		    $response['status'] = 'success';
			$response['message'] = 'Punch in successful';
		}

	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);
?>