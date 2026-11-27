<?php
	//Include database connection details
	require_once('../config.php');
	require_once('checkauth.php');   //Auth key check exist or not
	require_once('functions.php'); //function for global access


	$user_id = $_POST['user_id'];

   $date=date('Y-m-d',strtotime($_POST['date']));
	//Authntetic user or not
	$query="SELECT * FROM `api_user_visit` WHERE `start_date`='$date' and `user_id`='$user_id'  and `status`='1' order by created_on ASC";
	$result=mysqli_query($con , $query);
	$response=array();
	$response1=array();
	$response2=array();
	if(mysqli_num_rows($result) > 0) 
	{	
			
			//$name=array();
			$i=1;
			while($data = mysqli_fetch_array($result))
			{

			
			
			$response['start_date']= date('d M Y', strtotime($data['start_date']));
			$response['start_time']=date('h:i A',strtotime($data['start_time']));
			$response['end_time']=date('h:i A',strtotime($data['end_time']));
			$response['subject']=$data['subject'];
			$response['description']=$data['description'];
			$response['address']=$data['address'];
			$response['lat']=$data['lat'];
			$response['long']=$data['long'];
			$response['customer_name']=getCustomerName($con,$data['customer_id']);
			$response['purpose']=getPurposeName($con,$data['purpose_id']);
			$response['purpose_id']=$data['purpose_id'];
			$response['checkin_status']=$data['checkin_status'];
			$response['visit_status']=$data['visit_status'];
			$response['visit_id']=$data['id'];
			$response['customer_id']=$data['customer_id'];
			$response['index']=$i;
			

			array_push($response2,$response);
			$i++;
		    }
		    $response1['status']='success';
		    $response1['visit_list']=array_reverse($response2);
				
	}
	else{
		$response1['status'] = 'failed';
		$response1['message'] = 'User Schedule visit  Data not found';
	}
echo  json_encode($response1);


?>