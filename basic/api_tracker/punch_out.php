<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not
	require_once('functions.php');

	$user_id = $_POST['user_id'];
	$punch_out = $_POST['punch_out'];
	$punchout_address = $_POST['punchout_address'];
	$punchout_lat = $_POST['punchout_lat'];
	$punchout_long = $_POST['punchout_long'];

	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	if(mysqli_num_rows($result) > 0) 
	{

		$date=date('Y-m-d');
		$query_chk="SELECT * FROM `api_user_punchin` WHERE `date`='$date' AND `user_id`='$user_id' AND `status`='1'";
		$result_chk=mysqli_query($con , $query_chk);
		if(mysqli_num_rows($result_chk) > 0) 
		{
			$row_chk=mysqli_fetch_object($result_chk);
			$punchin_time=$row_chk->punch_in;
			$total_time_dur=DateDiffInterval($punchin_time,$punch_out,'M');

		$query2="UPDATE   `api_user_punchin` SET `punch_out`='$punch_out',`status`='2',`punchout_address`='$punchout_address',`punchout_lat`='$punchout_lat',`punchout_long`='$punchout_long' WHERE `date`='$date' AND `user_id`='$user_id' AND `status`='1'";
		$result2=mysqli_query($con , $query2);

		//Update punch-out time in hr attendance 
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

				$outtmr = new DateTime($punch_out);
	            $intmr = new DateTime($punchin_time);
	            $duration = $intmr ->diff($outtmr);
	            $durationr = $duration ->format('%h')." Hrs ".$duration->format('%i')." Min";

			$query3="UPDATE  `hr_attendance_mstr` SET `f_out_time`='$punch_out', `out_status`='1',`out_app_status`='1',`duration`='$durationr' WHERE `pdate`='$date' AND `mstr_emp_id`='$user_id'  AND `status`='1'";
			$result3=mysqli_query($con , $query3);
			}



		$response['punch_outtime'] = date('h:i A d M Y', strtotime($punch_out));
		$response['status'] = 'success';
		$response['message'] = 'Punch out successful';
		}
		else{
			$response['status'] = 'failed';
			$response['message'] = 'Already punched  out!!';
		}

	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);
?>