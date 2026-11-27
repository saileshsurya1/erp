<?php
	//Include database connection details
	require_once('../config.php');
	require_once('checkauth.php');   //Auth key check exist or not
	require_once('functions.php');


	$user_id = $_POST['user_id'];

	$query_chk="SELECT * FROM `api_user_message_thread` WHERE (sender_id='$user_id' OR receiver_id='$user_id')  and  `status`='1'";
	$result_chk=mysqli_query($con , $query_chk);
	$response=array();
	$response1=array();
	$result=array();
	$date=date('Y-m-d');
	if(mysqli_num_rows($result_chk) > 0) 
	{
		while($data = mysqli_fetch_array($result_chk))
		{
		$result['thread_id']=$data['id'];
		$result['receiver_id']= ($user_id == $data['sender_id']) ? $data['receiver_id'] : $data['sender_id'];
		$result['receiver_name']=($user_id == $data['sender_id']) ?getEmployeeName($con,$data['receiver_id']):getEmployeeName($con,$data['sender_id']);
		$empid=($user_id == $data['sender_id']) ? $data['receiver_id'] : $data['sender_id'];

		//Employee image
		$query_chk1="SELECT * FROM `api_user_profile_details` WHERE  `emp_id`='".$empid."' ";
		$result_chk1=mysqli_query($con , $query_chk1);
		$data_chk1 = mysqli_fetch_assoc($result_chk1);
		$output_basefile=($data_chk1['photo'])?'https://erpsurya.co.in/basic/api_tracker/emp_image/'.$data_chk1['photo']:null;
		$result['img'] = $output_basefile;
		$result['token'] = ($data_chk1['device_token'])?$data_chk1['device_token']:null;

		//Last user message details
		$query_chk2="SELECT * FROM `api_user_messages` WHERE  `thread_id`='".$data['id']."' order by id desc LIMIT 1 ";
		$result_chk2=mysqli_query($con , $query_chk2);
		$data_chk2 = mysqli_fetch_assoc($result_chk2);

		if(date('Y-m-d',strtotime($data_chk2['created_on']))==$date)
		{
			$result['datetime']=($data_chk2['created_on'])? date('h:i A',strtotime($data_chk2['created_on'])):'';
		}
		else{
			$result['datetime']=($data_chk2['created_on'])?date('Y-m-d',strtotime($data_chk2['created_on'])):'';
		}
		
		$result['message']=($data_chk2['message'])?$data_chk2['message']:'';
		$result['read_status']=($data_chk2['read_status']!='')?$data_chk2['read_status']:'';
		


		array_push($response,$result);
		}
		$response1['user_list']=$response;
		$response1['status'] = 'success';
		$response1['message'] = 'Message details list fetch successfully';
	}
	else{
		$response1['status'] = 'failed';
		$response1['message'] = 'No Data not found';
	}
echo  json_encode($response1);
?>