<?php
	//Include database connection details
	require_once('../config.php');
	require_once('checkauth.php');   //Auth key check exist or not
	require_once('functions.php'); //function for global access


	$user_id = $_POST['user_id'];
	$customer_id = $_POST['customer_id'];

   $date=date('Y-m-d');
	//Authntetic user or not
	$query="SELECT * FROM `api_user_visit_note` WHERE  `user_id`='$user_id' and `customer_id`='$customer_id' and `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	$response1=array();
	$response2=array();
	if(mysqli_num_rows($result) > 0) 
	{	
			
			//$name=array();
			while($data = mysqli_fetch_array($result))
			{

			
			
			$response['date']= $data['date'];
			$response['time']=date('h:i A',strtotime($data['created_on']));
			$response['note']=$data['note'];
			
			$response['note_id']=$data['id'];
			$response['customer_id']=$data['customer_id'];
			

			array_push($response2,$response);
		    }
		    $response1['status']='success';
		    $response1['note_list']=$response2;
				
	}
	else{
		$response1['status'] = 'failed';
		$response1['message'] = 'User Note visit  Data not found';
	}
echo  json_encode($response1);


?>