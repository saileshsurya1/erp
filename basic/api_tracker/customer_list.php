<?php
	//Include database connection details
	require_once('../config.php');
	require_once('checkauth.php');   //Auth key check exist or not


	//Authntetic user or not
	$query="SELECT * FROM `fin_customers` WHERE cust_status='1' and `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	$response1=array();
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
			

			array_push($response1,$response);
		    }
				
	}
	else{
		$response1['status'] = 'failed';
		$response1['message'] = 'User Data not found';
	}
echo  json_encode($response1);


?>