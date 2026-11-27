<?php
	//Include database connection details
	require_once('../config.php');

	 //print_r($_POST);exit();
	require_once('checkauth.php');   //Auth key check exist or not

	require_once('functions.php'); 


	$user_id = $_POST['user_id'];

	//Authntetic user or not
	$query="SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND  `status`='1'";
	$result=mysqli_query($con , $query);
	$response=array();
	$response1=array();
	$response2=array();
	$response3=array();
	if(mysqli_num_rows($result) > 0) 
	{	
			$date=date('Y-m-d');
			$data = mysqli_fetch_assoc($result);

			/*$query_loc="SELECT * FROM `api_user_location` WHERE `user_id`='$user_id' AND `date`='$date' AND  `status`='1' order by id desc LIMIT 1";
			$result_loc=mysqli_query($con , $query_loc);
			$data_loc = mysqli_fetch_assoc($result_loc);

			$query_punchloc="SELECT * FROM `api_user_location` WHERE `user_id`='$user_id' AND `date`='$date' AND  `status`='1' order by id ASC LIMIT 1";
			$result_punchloc=mysqli_query($con , $query_punchloc);
			$data_punchloc = mysqli_fetch_assoc($result_punchloc);

			
			
			$name=preg_split("/\s+(?=\S*+$)/",$data['fullname']);
			$response3['first_name']=$name['0'];
			$response3['last_name']=$name['1'];
			$response3['designation']=$data['designation'];
			
			$response3['email_id']=$data['uemail'];
			$response3['contact']=$data['contact'];
			$response3['current_lat']=$data_loc['latitude'];
			$response3['current_long']=$data_loc['longitude'];
			$response3['current_time']=date('h:i A', strtotime($data_loc['created_on']));
			$response3['punch_lat']=$data_punchloc['latitude'];
			$response3['punch_long']=$data_punchloc['longitude'];
			$response3['punch_time']=date('h:i A', strtotime($data_punchloc['created_on']));

			$query_chk="SELECT * FROM `api_user_profile_details` WHERE  `emp_id`='$user_id' ";
			$result_chk=mysqli_query($con , $query_chk);
			$data_chk = mysqli_fetch_assoc($result_chk);
			$output_basefile=($data_chk['photo'])?'https://erpsurya.co.in/basic/api_tracker/emp_image/'.$data_chk['photo']:null;
			$response3['img'] = $output_basefile;
			$response3['report_to'] =getEmployeeName($con,$data_chk['report_to']);

			$response1['employee_details']=$response3;*/


			//$firstday = date('l - d/m/Y', strtotime("this week"));

			$monday = strtotime("last monday");
			$monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
			$sunday = strtotime(date("Y-m-d",$monday)." +6 days");
			$firstday = date("Y-m-d",$monday);
			$lastdate = date("Y-m-d",$sunday);
			//echo "Current week range from $this_week_sd to $this_week_ed ";
  
			//echo "First day of this week: ", $firstday; 
			while($firstday<=$lastdate)
			{

			$query_chk="SELECT * FROM `api_user_punchin` WHERE  `user_id`='$user_id' and `date`='$firstday' ";
			$result_chk=mysqli_query($con , $query_chk);
			$data_chk = mysqli_fetch_array($result_chk);

			$response['day']=date('D', strtotime($firstday));
			$response['km']= getTotalDistance($con,$user_id,$firstday);

			array_push($response2,$response);
			$firstday=date("Y-m-d",strtotime($firstday." +1 days"));

			}
			$response1['visitkm_details']=$response2;

		    $response1['status']='success';
		    $response1['message'] = 'Visit Km details fetch successfully';


			
	}
	else{
		$response1['status'] = 'failed';
		$response1['message'] = 'User Data not found';
	}
echo  json_encode($response1);
?>