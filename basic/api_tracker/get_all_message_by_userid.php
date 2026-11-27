<?php
	//Include database connection details
	require_once('../config.php');
	require_once('checkauth.php');   //Auth key check exist or not
	require_once('functions.php'); //function for global access


	$thread_id = $_POST['thread_id'];
	$user_id = $_POST['user_id'];

   $date=date('Y-m-d');
	//Authntetic user or not
	$query="SELECT * FROM `api_user_messages` WHERE  `thread_id`='$thread_id'  and `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	$response1=array();
	$response2=array();
	if(mysqli_num_rows($result) > 0) 
	{	
			
			//$name=array();
			while($data = mysqli_fetch_array($result))
			{
			
			$response['time']=date('h:i A d M Y',strtotime($data['created_on']));
			$response['message']=$data['message'];
			$response['sender_id']=$data['sender_id'];
			
			$response['attachment']=$data['attachment'];
			if($data['sender_id']==$user_id)
			{
				$response['type']=1;
			}
			else{
				$response['type']=2;
			}
			
			

			array_push($response2,$response);
		    }
		    //Update read status while api execute
		    $query2="UPDATE `api_user_messages` SET  `read_status`='1' WHERE `sender_id`!='$user_id' and `thread_id`='$thread_id'";
		    $result2=mysqli_query($con , $query2);
		    

		    $response1['status']='success';
		    $response1['message_list']=$response2;
				
	}
	else{
		$response1['status'] = 'failed';
		$response1['message'] = 'User Message list  Data not found';
	}
echo  json_encode($response1);


?>