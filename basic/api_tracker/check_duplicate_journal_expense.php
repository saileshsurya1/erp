<?php
	//Include database connection details
	require_once('../config.php');

	require_once('checkauth.php');   //Auth key check exist or not

	$response=array(); 
	$whr = ''; 
	$empnm =mysqli_real_escape_string($con , $_POST['empnm']); // Used only for map the data to whom the task given. empnm
	if( isset($_POST['projectnm'])){
        $projectnm = mysqli_real_escape_string($con , $_POST['projectnm']);
        if($projectnm!=''){
        	$whr.=" AND b.`project`='$projectnm'";
        }
    }
    if( isset($_POST['subproject'])){
        $subproject =mysqli_real_escape_string($con , $_POST['subproject']);
        if($subproject!=''){
        	$whr.=" AND b.`subproject`='$subproject'";
        }
    }
    if( isset($_POST['exp_dt'])){
        $exp_dt = mysqli_real_escape_string($con , $_POST['exp_dt']);
        if($exp_dt!=''){
        	$whr.=" AND `exp_dt`='$exp_dt'";
        }
    }
    if( isset($_POST['expresdt'])){
        $expresdt=mysqli_real_escape_string($con, $_POST['expresdt']);
        if($expresdt!=''){
        	$whr.=" AND `expense_reasons_subgroup`='$expresdt'";
        }
    }
	if( isset($_POST['expres'])){
        $expres =mysqli_real_escape_string($con, $_POST['expres']);
        if($expres!=''){
        	$whr.=" AND `expense_reasons`='$expres'";
        }
    }
	
	
		  
	$sql = mysqli_query($con,"SELECT u.*, b.* FROM `exp_journal_expenditure` u, `exp_journal_entry` b WHERE u.`journal_id` = b.`id` $whr  AND b.`employee_name`='$empnm'");
	$count = mysqli_num_rows($sql);

	if($count>0){

		$response['status'] = 'success';
		$response['message'] = "This expense is already exist";	   
	} else{
		http_response_code(204);
		$response['status'] = 'success';
		$response['message'] = "This expense is not exist";	
	} 

	echo  json_encode($response);
?>