<?php
	//Include database connection details
	require_once('../config.php');
	require_once('checkauth.php');   //Auth key check exist or not

	require_once('functions.php'); 

	$empName = $_POST['empName'];
	$emp_status = $_POST['emp_status'];
	$date=date('Y-m-d');
	$cond='';
	if($empName)
	{
		$cond=" and e.`fullname` like '$empName%'";
	}
	if($emp_status=='Any')
	{
		$query3="SELECT *,e.id as eid FROM `mstr_emp` e WHERE   e.`status`='1' $cond";
	}
	elseif($emp_status=='In Metting')
	{
		 $query3="SELECT *,e.id as eid FROM `api_user_punchin` v, mstr_emp e,api_user_profile_details p WHERE e.`status`='1' and  v.`date`='$date' and e.id=v.user_id and p.emp_id=e.id and p.`emp_type`='In-meeting' $cond";
		//"SELECT * FROM `mstr_emp` WHERE   `status`='1' $cond";
	}
	elseif($emp_status=='In Office')
	{
		$query3="SELECT *,e.id as eid FROM `api_user_punchin` v, mstr_emp e,api_user_profile_details p WHERE e.`status`='1' and   v.`date`='$date' and e.id=v.user_id and p.emp_id=e.id and p.`emp_type`='In-office' $cond";
	}
	elseif($emp_status=='On Field')
	{
		$query3="SELECT *,e.id as eid FROM `api_user_punchin` v, mstr_emp e,api_user_profile_details p WHERE e.`status`='1' and   v.`date`='$date' and e.id=v.user_id and p.emp_id=e.id and p.`emp_type`='On-field' $cond";
	}
	elseif($emp_status=='Not Punched-In')
	{
		//$query="SELECT * FROM `mstr_emp` WHERE   `status`='1' $cond";
		$query3 =  "SELECT *,e.id as eid FROM  mstr_emp e WHERE e.`status`='1' and e.id NOT IN (SELECT user_id from api_user_punchin WHERE  `date`='$date' ) $cond ";
	}
	elseif($emp_status=='Punched-Out')
	{
		//$query="SELECT * FROM `mstr_emp` WHERE   `status`='1' $cond";
		$query3 =  "SELECT *,e.id as eid FROM `api_user_punchin` v, mstr_emp e WHERE  v.`date`='$date' and e.id=v.user_id and v.`status`='2' $cond ";
	}

//echo $query;

	//Authntetic user or not
	
	$result=mysqli_query($con , $query3);
	$response=array();
	$response1=array();
	if(mysqli_num_rows($result) > 0) 
	{	
			
			//$name=array();
			while($data = mysqli_fetch_array($result))
			{

				$query2="SELECT * FROM `api_user_punchin` WHERE `user_id`='".$data['eid']."' and  `date`='$date' and   `status`='1'";
				$result2=mysqli_query($con , $query2);
				$data2 = mysqli_fetch_assoc($result2);
			
			$name=preg_split("/\s+(?=\S*+$)/", $data['fullname']);
			//print_r($name);exit();
			$response['first_name']= ($name[0])?$name[0]:'';
			$response['last_name']= ($name[1])?$name[1]:'';
			$response['designation']=$data['designation'];
			$response['email_id']=$data['uemail'];
			$response['contact']=$data['contact'];
			$response['user_id']=$data['id'];
			$response['punch_in']=$data2['punch_in'];

			$query_chk="SELECT * FROM `api_user_profile_details` WHERE  `emp_id`='".$data['eid']."' ";
			$result_chk=mysqli_query($con , $query_chk);
			$data_chk = mysqli_fetch_assoc($result_chk);
			$output_basefile=($data_chk['photo'])?'https://erpsurya.co.in/basic/api_tracker/emp_image/'.$data_chk['photo']:null;
			$response['img'] = $output_basefile;
			$response['report_to'] = getEmployeeName($con,$data_chk['report_to']);
			$response['emp_type'] = $data_chk['emp_type'];
			
			

			array_push($response1,$response);
		    }
				
	}
	else{
		$response1['status'] = 'failed';
		$response1['message'] = 'User Data not found';
	}
echo  json_encode($response1);


?>