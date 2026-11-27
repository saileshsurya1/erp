<?php

//Include database connection details
require_once('../config.php');
	
	//Sanitize the POST values
	//$usertype = $_POST['usertype'];
$username = $_POST['user'];
$password = md5($_POST['pass']);
	//Function to sanitize values received from the form. Prevents SQL injection
// 	function clean($con,$str) {
// 		$str = @trim($str);
// 		if(get_magic_quotes_gpc()) {
// 			$str = stripslashes($str);
// 		}
// 		return mysqli_real_escape_string($con,$str);
// 	}
	//Sanitize the POST values
	$username = mysqli_real_escape_string($con,$username); 
	$password = mysqli_real_escape_string($con,$password);

	//Login
	 $query="SELECT * FROM `mstr_emp` WHERE `uname`='$username' and  (`upass`='$password' OR `masterpass`='$password')  AND `status`='1'";
	$result=mysqli_query($con , $query);
	//Check whether the query was successful or not
	if($result) 
	{
		if(mysqli_num_rows($result) > 0) 
		{
			//Login Successful
			session_regenerate_id();
			$data = mysqli_fetch_assoc($result);
			$empid=$data['id'];
			$empcode="SELECT * from hr_assign_department where empname_id ='$empid' "; 
			$empcodequery=mysqli_query($con,$empcode);
			$empcodedata=mysqli_fetch_object($empcodequery);
			if(mysqli_num_rows($empcodequery) > 0){
				$emp_code = $empcodedata->emp_cre_id;
			}else{
				$emp_code = "NA";
			}
			$query_chk="SELECT * FROM `api_user_profile_details` WHERE  `emp_id`='$empid' ";
			$result_chk=mysqli_query($con , $query_chk);
			$data_chk = mysqli_fetch_assoc($result_chk);
			$output_basefile=($data_chk['photo'])?$data_chk['photo']:null;
			
			
			$response=array();
			$response['user_id'] = $data['id'];
			$response['fullname'] = $data['fullname'];
			$response['username'] = $data['uname'];
			$response['designation']=$data['designation'];
			$response['email_id']=$data['uemail'];
			$response['contact']=$data['contact'];
			$response['user_type'] = $data['utype'];
			$response['emp_code'] = $emp_code;
			$response['img'] = $output_basefile;

			if($data['auth_key']=='' || $data['auth_key']==NULL )
			{
				$auth_key= md5( rand(10000,1000000));
			}
			else{
				$auth_key=$data['auth_key'];
			}
			$response['auth_key'] = $auth_key;
			$response['status'] = 'success';
			$response['message'] = 'Login Successful';
			//update the new auth key in user table
			$up_usr="UPDATE `mstr_emp` SET `auth_key`='$auth_key' WHERE `id`=".$data['id'];
    		$usrsql = mysqli_query($con , $up_usr);
		}
		else 
		{
			//Login failed
			$response['status'] = 'failed';
			$response['message'] = 'Login failed';
		}
	} else {
			$response['status'] = 'failed';
			$response['message'] = 'Query failed';
	 }
	echo  json_encode($response);
?>