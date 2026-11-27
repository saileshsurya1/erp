<?php
	//Include database connection details
	require_once('../config.php');
	require_once('checkauth.php');   //Auth key check exist or not

	$customer_name = $_POST['customer_name'];

	//Authntetic user or not
	$query="SELECT * FROM `fin_customers` WHERE cust_status='1' and `status`='1' and companynm like '$customer_name%' ";
	$result=mysqli_query($con , $query);
	$response=array();
	$response1=array();
	$response2=array();
	if(mysqli_num_rows($result) > 0) 
	{	
			$date=date('Y-m-d');
			//$name=array();
			while($data = mysqli_fetch_array($result))
			{

			
			
			$response['customer_name']= $data['companynm'];
			$response['email_id']=$data['cusmail'];
			$response['contact']=$data['workph'];
			$response['customer_id']=$data['id'];
			

			array_push($response2,$response);
		    }
		    $response1['status']='success';
		    $response1['customer_list']=$response2;
				
	}
	else{
		$response1['status'] = 'failed';
		$response1['message'] = 'Customer Data not found';
	}
echo  json_encode($response1);


?>