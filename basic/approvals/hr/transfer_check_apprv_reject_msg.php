<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['message']) || isset($_POST['reject_id']))
{
	$reject_id = $_POST['reject_id'];

	//echo $reject_id;

	$message = $_POST['message'];

	$date = date('Y-m-d');

	$typeeee = $_POST['type'];

    //echo $message;

	//if($_SESSION['ERP_SESS_ID'] == '216') {

    if($typeeee == 'old'){

    	$sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_demo_transfer SET transfer_last_status_hr ='HR Rejected', transfer_hr_apprv_rjctn_msg='$message', transfer_hr_apprv_rjctn_dt='$date', transfer_final_status='HR Rejected' WHERE emp_name='$reject_id'");

		if($sql_update){
		    $sql_update21 = mysqli_query($con,"UPDATE hr_employee_service_register SET transfer_hr_apprv_rjctn_dt = '$date' WHERE emp_name='$reject_id'");
		}
	} 

	else if($typeeee == 'new'){

		$sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_demo_transfer SET transfer_last_status_hr ='HR Rejected', transfer_hr_apprv_rjctn_msg='$message', transfer_hr_apprv_rjctn_dt='$date', transfer_final_status='HR Rejected' WHERE ref_id='$reject_id'");	

		if($sql_update){

			$sql_update21 = mysqli_query($con,"UPDATE hr_employee_service_register SET transfer_hr_apprv_rjctn_dt = '$date' WHERE ref_id='$reject_id'");	
		}
	}

//}

}

if(isset($_POST['aprv_msg']) || isset($_POST['aprv_id']))
{

	$aprv_id = $_POST['aprv_id'];

	//echo $reject_id;

	$aprv_type= $_POST['apprv_type'];

	$aprv_msg  = $_POST['aprv_msg'];

	$date = date('Y-m-d');

	$created_on = date('Y-m-d H:i:s');

    //echo $message;

	//if($_SESSION['ERP_SESS_ID'] == '216') {

		

	

    if($aprv_type == 'old'){

		$sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_demo_transfer SET transfer_last_status_hr ='HR Approved', transfer_hr_apprv_rjctn_msg='$aprv_msg', transfer_hr_apprv_rjctn_dt='$date', transfer_final_status='HR Approved', transfer_last_status_sadmin = 'Pending' WHERE emp_name='$aprv_id'");

		if($sql_update){

			$sql_update22 = mysqli_query($con,"UPDATE hr_employee_service_register SET transfer_hr_apprv_rjctn_dt = '$date' WHERE emp_name='$aprv_id'");

		}

	}

	else if($aprv_type == 'new'){

		$sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_demo_transfer SET transfer_last_status_hr ='HR Approved', transfer_hr_apprv_rjctn_msg='$aprv_msg', transfer_hr_apprv_rjctn_dt='$date', transfer_final_status='HR Approved', transfer_last_status_sadmin = 'Pending' WHERE ref_id='$aprv_id'");	

		if($sql_update){

			$sql_update22 = mysqli_query($con,"UPDATE hr_employee_service_register SET transfer_hr_apprv_rjctn_dt = '$date' WHERE ref_id='$aprv_id'");

		}

	}

	

//}

}





?>