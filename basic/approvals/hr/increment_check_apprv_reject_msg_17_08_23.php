<?php //require_once('../auth.php'); ?>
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
    	$sql_update = mysqli_query($con, "UPDATE hr_employee_service_register_increment SET inc_last_status_hr ='HR Rejected', inc_hr_apprv_rjctn_msg='$message', inc_hr_apprv_rjctn_dt='$date', inc_final_status='HR Rejected' WHERE emp_name='$reject_id'");
    }
    else if($typeeee == 'new'){
		$sql_update = mysqli_query($con, "UPDATE hr_employee_service_register_increment SET inc_last_status_hr ='HR Rejected', inc_hr_apprv_rjctn_msg='$message', inc_hr_apprv_rjctn_dt='$date', inc_final_status='HR Rejected' WHERE ref_id='$reject_id'");
	}
/*
	if($typeeee == 'old'){
		$updateQry = "UPDATE `hr_assignment_promotion_archive` SET
					  `promotion_last_updt_dt` = '$datep',
					  `promotion_last_status_hr` = 'HR Rejected',
					  `promotion_final_status` = 'HR Rejected',
					  `promotion_hr_apprv_rjctn_dt` = '$datep',
					  `promotion_hr_apprv_rjctn_msg` = '$message'
					   WHERE employee_name='$reject_id'";
    	$sql_update = mysqli_query($con, $updateQry);
    }
    else if($typeeee == 'new'){
    	$updateQry = "UPDATE `hr_assignment_promotion_archive` SET 
    				  `promotion_last_updt_dt` = '$date',
					  `promotion_last_status_hr` = 'HR Rejected',
					  `promotion_final_status` = 'HR Rejected',
					  `promotion_hr_apprv_rjctn_dt` = '$date',
					  `promotion_hr_apprv_rjctn_msg` = '$message'
    				  WHERE promo_new_emp_id='$reject_id'";
		$sql_update = mysqli_query($con, $updateQry);
	}*/
	//}
}

if(isset($_POST['aprv_msg']) || isset($_POST['aprv_id']))
{
	$aprv_id = $_POST['aprv_id'];

	//echo $reject_id;

	$aprv_msg = $_POST['aprv_msg'];
	$aprv_type = $_POST['apprv_type'];
	$date = date('Y-m-d');
	$created_on = date('Y-m-d H:i:s');
    //echo $message;

	//if($_SESSION['ERP_SESS_ID'] == '216') {

	//insertion into archive table

    /* $sql1 = mysqli_query($con, "SELECT `ref_id` FROM hr_employee_service_register_demo_promot WHERE id='$aprv_id'");

	  $res1 = mysqli_fetch_object($sql1);

	  if($res1->ref_id != 0){

		$sql2 = "INSERT INTO hr_assignment_promotion_archive (row_id, employee_name, grade, department, designation, dept_head, location, consolidated_or_not, from_dt, created_on, status, promotion_last_updt_dt, promotion_last_status_hr, promotion_last_status_sadmin, promotion_final_status, promotion_hr_apprv_rjctn_dt, promotion_sadmin_apprv_rjctn_dt, promotion_hr_apprv_rjctn_msg, promotion_sadmin_apprv_rjctn_msg)

		SELECT  id, (SELECT `id` FROM `mstr_emp` WHERE `mstr_ref_id`='$res1->ref_id'), grade, department_id, position, dept_head, location_id, consolidated_or_not, promotion_frm_dt, '$created_on', '1', promo_last_updt_dt, promo_last_status_hr, promo_last_status_sadmin, promo_final_status, promo_hr_apprv_rjctn_dt, promo_sadmin_apprv_rjctn_dt, promo_hr_apprv_rjctn_msg, promo_sadmin_apprv_rjctn_msg 

		FROM    hr_employee_service_register

		WHERE   id = '$aprv_id'"; 

		$qry_exec1 = mysqli_query($con,$sql2);

	  }

	  else {
		$sql3 = "INSERT INTO hr_assignment_promotion_archive (row_id, employee_name, grade, department, designation, dept_head, location, consolidated_or_not, from_dt, created_on, status, promotion_last_updt_dt, promotion_last_status_hr, promotion_last_status_sadmin, promotion_final_status, promotion_hr_apprv_rjctn_dt, promotion_sadmin_apprv_rjctn_dt, promotion_hr_apprv_rjctn_msg, promotion_sadmin_apprv_rjctn_msg)

		SELECT  id, emp_name, grade, department_id, position, dept_head, location_id, consolidated_or_not, promotion_frm_dt, '$created_on', '1', promo_last_updt_dt, promo_last_status_hr, promo_last_status_sadmin, promo_final_status, promo_hr_apprv_rjctn_dt, promo_sadmin_apprv_rjctn_dt, promo_hr_apprv_rjctn_msg, promo_sadmin_apprv_rjctn_msg

		FROM    hr_employee_service_register

		WHERE   id = '$aprv_id'";

		$qry_exec2 = mysqli_query($con,$sql3);

	  }*/

	//insertion into archive table	

    /*if($aprv_type == 'old'){ 
    	$sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_increment SET inc_last_status_hr ='HR Approved', inc_hr_apprv_rjctn_msg='$aprv_msg', inc_hr_apprv_rjctn_dt='$date', inc_final_status='HR Approved', inc_last_status_sadmin = 'Pending' WHERE emp_name='$aprv_id'");
	}
	else if($aprv_type == 'new'){
		$sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_increment SET inc_last_status_hr ='HR Approved', inc_hr_apprv_rjctn_msg='$aprv_msg', inc_hr_apprv_rjctn_dt='$date', inc_final_status='HR Approved', inc_last_status_sadmin = 'Pending' WHERE ref_id='$aprv_id'");	
	}*/


if($aprv_type == 'old'){ 
    $sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_increment SET inc_last_status_hr ='HR Approved', inc_hr_apprv_rjctn_msg='$aprv_msg', inc_hr_apprv_rjctn_dt='$date', inc_final_status='HR Approved', inc_last_status_sadmin = 'Pending' WHERE emp_name='$aprv_id'");
	} else if($aprv_type == 'new'){
	$sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_increment SET inc_last_status_hr ='HR Approved', inc_hr_apprv_rjctn_msg='$aprv_msg', inc_hr_apprv_rjctn_dt='$date', inc_final_status='HR Approved', inc_last_status_sadmin = 'Pending' WHERE ref_id='$aprv_id'");	
	}

	/*if($sql_update){

	$selct_qry = mysqli_query($con, "SELECT * FROM `hr_employee_service_register_demo_promot` WHERE id='$aprv_id'");

	echo "SELECT * FROM `hr_employee_service_register_demo_promot`  WHERE id='$aprv_id';";

	$ftch = mysqli_fetch_object($selct_qry);

	$emp_code = $ftch->employee_id;

	$joining_dt = $ftch->date_of_joining;

	//$lv_start = $ftch->lv_start_dt;

	//$lv_balance = $ftch->lv_blnc;

	$assgn_dtnm = $ftch->entrydt;

	$grade = $ftch->grade;

	$dept_id = $ftch->department_id;

	$designtion = $ftch->position;

	$dept_head = $ftch->dept_head;

	$location = $ftch->location_id;

	$ctc = $ftch->total_ctc;

	$conso = $ftch->consolidated_or_not;

	$pf_applicability = $ftch->pf;

	$esi_applicability = $ftch->esi;

	$promo_last_status_hr = $ftch->promo_last_status_hr;

	$promo_last_updt_dt = $ftch->promo_last_updt_dt;

	$promo_hr_apprv_rjctn_msg = $ftch->promo_hr_apprv_rjctn_msg;

	$apprv_dt = $ftch->promo_hr_apprv_rjctn_dt;

	//echo $ctc;

	$upsql = mysqli_query($con, "UPDATE `hr_employee_service_register` SET `employee_id`= '$emp_code', `date_of_joining`= '$joining_dt', `grade`= '$grade', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `promo_last_status_hr` = '$promo_last_status_hr', `promo_last_updt_dt`='$promo_last_updt_dt', `promo_hr_apprv_rjctn_msg`='$promo_hr_apprv_rjctn_msg', `promo_hr_apprv_rjctn_dt`='$apprv_dt' WHERE `id`=".$aprv_id );

	if($upsql){
		$upsql2 = mysqli_query($con, "UPDATE `hr_employee_service_register_demo_promot` SET `grade`= '$grade', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `promo_last_status_hr` = '$promo_last_status_hr', `promo_last_updt_dt`='$promo_last_updt_dt', `promo_hr_apprv_rjctn_msg`='$promo_hr_apprv_rjctn_msg', `promo_hr_apprv_rjctn_dt`='$apprv_dt' WHERE `id`=".$aprv_id );
	}

	}*/

//}
?>
	<script>
 
     window.location = "../../approvals/pendingapprovals.php";

    </script>
//}
<?php
}?>