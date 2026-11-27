<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not
		require_once('functions.php'); //function for global access


	$user_id = $_POST['user_id'];

	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	if(mysqli_num_rows($result) > 0) 
	{
		$query3="SELECT * FROM `mstr_emp` WHERE  `id`='$user_id' ";
		$result3=mysqli_query($con , $query3);
		$data3 = mysqli_fetch_assoc($result3);

		$date=date('Y-m-d');
		$query_chk="SELECT * FROM `api_user_punchin` WHERE `date`='$date' AND `user_id`='$user_id' ";
		$result_chk=mysqli_query($con , $query_chk);
		if(mysqli_num_rows($result_chk) > 0) 
		{
			$query34="SELECT * FROM `api_user_visit` WHERE `start_date`='$date' and `user_id`='$user_id' and `checkin_status`='1'  and `status`='1'";
			$result34=mysqli_query($con , $query34);
			$data34 = mysqli_fetch_assoc($result34);

		$query2="SELECT * FROM   `api_user_punchin` WHERE  `date`='$date' AND `user_id`='$user_id'";
		$result2=mysqli_query($con , $query2);
		$data = mysqli_fetch_assoc($result2);



		 $response['punch_intime'] = date('h:i A d M Y', strtotime($data['punch_in']));
		 $response['punch_outtime'] = date('h:i A d M Y' ,strtotime($data['punch_out']));
		 $response['status_punch_intime'] = date('Y-m-d h:i:s', strtotime($data['punch_in']));
		 $response['punch_status'] = $data['status'];
		 $response['work_status'] = $data['work_status'];
		 $response['checkin_status'] = $data34['checkin_status'];
		 $response['visit_id'] = $data34['id'];
		 $response['start_time']=date('h:i A',strtotime($data34['start_time']));
		 $response['end_time']=date('h:i A',strtotime($data34['end_time']));
		 $response['customer_name']=getCustomerName($con,$data34['customer_id']);
		 $response['status'] = 'success';
		$response['message'] = 'Punching status fetch successfully';
		}
		else{
			$response['status'] = 'success';
			$response['punch_status'] = 0;
			$response['work_status'] = 2;
			$response['checkin_status'] = 0;
		    $response['visit_id'] = null;
			$response['punch_intime'] = null;
		    $response['punch_outtime'] = null;
		    $response['start_time']=null;
			$response['end_time']=null;
			$response['customer_name']=null;
		    $response['status_punch_intime'] = '';
			$response['message'] = 'User have no punching time';
		}
		$emparrID = array("1", "2","215","272","273","42","219","19","74","6","323","16","175","70","13","316","33","352","14","397","315","90","346","392","393","227","415","337","174","84");
			if (in_array($user_id, $emparrID)) {
			  $roletype=1;//Team leader
			}
			else{
				$roletype=2;//Normal user
			}
			$response['role_type'] = $roletype;

	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User id doesnot exist';
	}	

echo  json_encode($response);
?>