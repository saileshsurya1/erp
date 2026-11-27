<?php
	//Include database connection details
	require_once('../config.php');
	require_once('checkauth.php');   //Auth key check exist or not

	require_once('functions.php'); 

	$user_id = $_POST['user_id'];

	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	if(mysqli_num_rows($result) > 0) 
	{	
			$data = mysqli_fetch_assoc($result);
			
			$name=preg_split("/\s+(?=\S*+$)/",$data['fullname']);
			$response['first_name']=$name['0'];
			$response['last_name']=$name['1'];
			$response['designation']=$data['designation'];
			$response['email_id']=getEmailID($con,$user_id);//$data['uemail'];  changed to service register table
			$response['contact']=$data['contact'];

			$query_chk="SELECT * FROM `api_user_profile_details` WHERE  `emp_id`='$user_id' ";
			$result_chk=mysqli_query($con , $query_chk);
			$data_chk = mysqli_fetch_assoc($result_chk);
			$output_basefile=($data_chk['photo'])?$data_chk['photo']:null;
			$response['img'] = $output_basefile;
			$response['report_to'] =getEmployeeName($con,$data_chk['report_to']);
			$response['report_id'] =$data_chk['report_to'];
			$response['emp_type'] = $data_chk['emp_type'];//getEmpStatusName($con,$data_chk['emp_type']);
			$response['user_role']=$data['utype'];

			$response['status'] = 'success';
			$response['message'] = 'Profile details fetch successfully';
			
	}
	else{
		$response['status'] = 'failed';
		$response['message'] = 'User Data not found';
	}
echo  json_encode($response);
?>