<?php
	//Include database connection details
	require_once('../config.php');
	require_once('checkauth.php');   //Auth key check exist or not

	$emp_expence_name = $_POST['emp_search_name'];

	//Authntetic user or not
	//$query="SELECT x.*,y.`fullname` FROM `mstr_emp_type` x,`mstr_emp` y WHERE x.`emp_id`=y.`id` and y.`fullname` like '$emp_expence_name%' ";
	$query="SELECT `id`, `fullname` FROM `mstr_emp` WHERE `fullname` like '$emp_expence_name%' ";
	$result=mysqli_query($con , $query);
	$response=array();
	$response1=array();
	if(mysqli_num_rows($result) > 0) 
	{	
			
			while($data = mysqli_fetch_array($result))
			{

			$empexp = array("ID" => $data['id'], "Empl_Name" =>$data['fullname']);
			
			
			array_push($response,$empexp);
		    }
		    $response1['status']='success';
		    $response1['emp_list']=$response;
				
	}
	else{
		$response1['status'] = 'failed';
		$response1['message'] = 'Employee Data not found';
	}
echo  json_encode($response1);


?>