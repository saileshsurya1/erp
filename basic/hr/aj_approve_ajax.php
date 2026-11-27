<?php require_once('../auth.php'); ?>

<!--  <?php //require_once('../check.php'); ?> -->

<?php require_once('../config.php'); ?>

<?php 
    $approval = $_POST['approval'];
    $stage = $_POST['stage'];

if($approval == 3 OR $approval == 2){
    $id=$_POST['id'];

    $approval = $_POST['approval'];

    $message = $_POST['message'];

    $created_on = date('Y-m-d H:i:s');

    $user_id = $_SESSION['ERP_SESS_ID'];

    $dept_qry = mysqli_query($con,"SELECT * FROM hr_job_description WHERE jrno =".$id);
	$dept_ftch = mysqli_fetch_object($dept_qry);
	$status_stage1 = $dept_ftch->stage_approve; 
	$status_stage = $dept_ftch->apprv_status; 
	if($status_stage1 == 0){
		$stage = 1;
	}else if($status_stage1 == 1){
		$stage = 2;
	}
	
    $upqry=mysqli_query($con, "UPDATE hr_job_description SET status_for_approve = '$approval' WHERE jrno=".$id);
	$query1="INSERT INTO hr_jd_action_msg (jd_id,message,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id','$stage')";
    $sql = mysqli_query($con , $query1);

}
if($stage == 1){
    $id=$_POST['id'];

    $message = $_POST['message'];

    $created_on = date('Y-m-d H:i:s');

    $user_id = $_SESSION['ERP_SESS_ID'];

    $dept_qry = mysqli_query($con,"SELECT * FROM hr_job_description WHERE jrno =".$id);
	$dept_ftch = mysqli_fetch_object($dept_qry);
	$status_stage1 = $dept_ftch->stage_approve; 
	$status_stage = $dept_ftch->apprv_status; 
	if($status_stage1 == 0){
		$stage = 1;
	}else if($status_stage1 == 1){
		$stage = 2;
	}

    $upqry=mysqli_query($con, "UPDATE hr_job_description SET stage_approve = '1' WHERE jrno=".$id);
	$query1="INSERT INTO hr_jd_action_msg (jd_id,message,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id','$stage')";
$sql = mysqli_query($con , $query1);

}
if($stage == 2){
    $id=$_POST['id'];

    $message = $_POST['message'];

    $created_on = date('Y-m-d H:i:s');

    $user_id = $_SESSION['ERP_SESS_ID'];

    $dept_qry = mysqli_query($con,"SELECT * FROM hr_job_description WHERE jrno =".$id);
	$dept_ftch = mysqli_fetch_object($dept_qry);
	$status_stage1 = $dept_ftch->stage_approve; 
	$status_stage = $dept_ftch->apprv_status; 
	if($status_stage1 == 0){
		$stage = 1;
	}else if($status_stage1 == 1){
		$stage = 2;
	}

    $upqry=mysqli_query($con, "UPDATE hr_job_description SET status_for_approve = '$approval',stage_approve = '2' WHERE jrno=".$id);
	$query1="INSERT INTO hr_jd_action_msg (jd_id,message,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id','$stage')";
$sql = mysqli_query($con , $query1);

if($upqry){

    $upsql = mysqli_query($con, "UPDATE `hr_manpower_requisition` SET `is_job_des_added`='Completed' WHERE jrno=".$id);

}

}





?>

<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: aj_approve_ajax.php
            # About Page: .
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 19/11/22

            # Modification By: 
            # Modification Date: 
            # Linked Page(s): 
            # Database Tables: hr_job_description,hr_jd_action_msg,hr_manpower_requisition
          
        -->
