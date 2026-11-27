<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['message']) || isset($_POST['reject_id'])){
	//echo "helooooooooooo smithh!!!!!!!!";
	$reject_id = $_POST['reject_id'];
	//echo $reject_id;
	$message  = $_POST['message'];
	$date = date('Y-m-d');
	$typeeee= $_POST['type'];
    //echo $typeeee;
	//echo $reject_id;
	//echo $message;
	//if($_SESSION['ERP_SESS_ID'] == '216') {
		
    if($typeeee == "old"){
    $sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_demo SET apprv_rcnt_status ='Rejected', apprv_rejct_msg='$message', apprv_rcnt_dt='$date' WHERE emp_name='$reject_id'");
    
	if($sql_update){
	    $sql_update21 = mysqli_query($con,"UPDATE hr_employee_service_register SET apprv_rcnt_dt = '$date' WHERE emp_name='$reject_id'");
	}
   //echo "UPDATE hr_employee_service_register_demo SET apprv_rcnt_status ='Rejected', apprv_rejct_msg='$message', apprv_rcnt_dt='$date' WHERE emp_name='$reject_id'";
}
else if($typeeee == "new"){
	$sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_demo SET apprv_rcnt_status ='Rejected', apprv_rejct_msg='$message', apprv_rcnt_dt='$date' WHERE ref_id='$reject_id'");
	
	if($sql_update){
	   $sql_update21 = mysqli_query($con,"UPDATE hr_employee_service_register SET apprv_rcnt_dt = '$date' WHERE ref_id='$reject_id'");
	}
	//echo "UPDATE hr_employee_service_register_demo SET apprv_rcnt_status ='Rejected', apprv_rejct_msg='$message', apprv_rcnt_dt='$date' WHERE ref_id='$reject_id'";
}
}
if(isset($_POST['aprv_msg']) || isset($_POST['aprv_id'])){
	$aprv_id = $_POST['aprv_id'];
	$aprv_type= $_POST['apprv_type'];
	$entry_dt = $_POST['edate'];
	$lv_blnc = $_POST['lblnc'];
	//echo $entry_dt;
	$aprv_msg  = $_POST['aprv_msg'];
	$date = date('Y-m-d');
	$created_on = date('Y-m-d H:i:s');
    //echo $message;
	//if($_SESSION['ERP_SESS_ID'] == '216') {
		
	//insertion into archive table start
    //$sql1 = mysqli_query($con, "SELECT `ref_id` FROM hr_employee_service_register_demo WHERE id='$aprv_id'");
	  //$res1 = mysqli_fetch_object($sql1);
	  if($aprv_type == 'new'){
		 
		$sql_update21 = mysqli_query($con,"UPDATE hr_employee_service_register SET apprv_rcnt_dt = '$date' WHERE ref_id='$aprv_id'");
		
		if($sql_update21){
			$sql2 = "INSERT INTO hr_assignment_leave_archive (row_id, employee_name, new_emp_id, joining_date, emp_code, leave_strt_dt, leave_balance, entry_date, recent_apprv_status, apprv_rcnt_date, department, designation, dept_head, location, ctc, consolidated_or_not, pf_applicability, esi_applicability, created_on, status, last_updated_date, apprv_rejct_remark_msg, vrtcle_hd, basic, hra, ca, ma, gross)
			SELECT  id, '0',ref_id, date_of_joining, employee_id, lv_start_dt, lv_blnc, entrydt, apprv_rcnt_status, apprv_rcnt_dt, department_id, position, dept_head, location_id, total_ctc, consolidated_or_not, pf, esi, '$created_on', '1', last_updated_dt, apprv_rejct_msg, vertical_head, basic, hra, ca, ma, gross
			FROM    hr_employee_service_register
			WHERE   ref_id = '$aprv_id'"; 
			$qry_exec1 = mysqli_query($con,$sql2);
		}
	  }
	  else if($aprv_type == 'old') {
		$sql_update21 = mysqli_query($con,"UPDATE hr_employee_service_register SET apprv_rcnt_dt = '$date' WHERE emp_name='$aprv_id'");
		if($sql_update21){
			
		$sql3 = "INSERT INTO hr_assignment_leave_archive (row_id, employee_name, new_emp_id, joining_date, emp_code, leave_strt_dt, leave_balance, entry_date, recent_apprv_status, apprv_rcnt_date, department, designation, dept_head, location, ctc, consolidated_or_not, pf_applicability, esi_applicability, created_on, status, last_updated_date, apprv_rejct_remark_msg, vrtcle_hd, basic, hra, ca, ma, gross)
		SELECT  id, emp_name, '0', date_of_joining, employee_id, lv_start_dt, lv_blnc, entrydt, apprv_rcnt_status, apprv_rcnt_dt, department_id, position, dept_head, location_id, total_ctc, consolidated_or_not, pf, esi, '$created_on', '1', last_updated_dt, apprv_rejct_msg, vertical_head, basic, hra, ca, ma, gross
		FROM    hr_employee_service_register
		WHERE   emp_name = '$aprv_id'";
		$qry_exec2 = mysqli_query($con,$sql3);
		
		}
		
	  }
//inserting data into hr_add_monthly_leave...e.g(updation date, leave available, ob, cb)---start--- 
if($aprv_type == 'old'){
$s1_empid = mysqli_query($con, "SELECT `id` FROM `hr_employee_service_register` WHERE `emp_name`='$aprv_id'");
} else if($aprv_type == 'new'){
$s1_empid = mysqli_query($con, "SELECT `id` FROM `hr_employee_service_register` WHERE `ref_id`='$aprv_id'");	
}
$gt_empid = mysqli_fetch_object($s1_empid);
$gt_empid_val = $gt_empid->id;
$created_on = date("Y-m-d h:i:s");
//
if(isset($qry_exec1)|| isset($qry_exec2)){
$chkqry = mysqli_query($con,"SELECT COUNT(*) as cntdata FROM `hr_add_monthly_leave` WHERE emp_id='$gt_empid_val'");
 $ftchdta = mysqli_fetch_object($chkqry); 
 $cntres = $ftchdta->cntdata;
if($cntres == '0'){ 
$insrt_qry = mysqli_query($con, "INSERT INTO `hr_add_monthly_leave` (`emp_id`, `per_month_1st_date`, `leave_per_month`, `status`, `created_on`, `monthly_ob`, `monthly_cb`) VALUES ('$gt_empid_val', '$entry_dt', '0', '1', '$created_on', '$lv_blnc', '0')"); 
}
}
//inserting data into hr_add_monthly_leave...e.g(updation date, leave available, ob, cb)---end---
 
//insertion into archive table end
    if($aprv_type == 'old'){
    $sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_demo SET apprv_rcnt_status ='Approved', apprv_rejct_msg='$aprv_msg', apprv_rcnt_dt='$date' WHERE emp_name='$aprv_id'");
	} else if($aprv_type == 'new'){
	$sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_demo SET apprv_rcnt_status ='Approved', apprv_rejct_msg='$aprv_msg', apprv_rcnt_dt='$date' WHERE ref_id='$aprv_id'");
	}
	
	if($sql_update){
	  if($aprv_type == 'old'){	
	  $selct_qry = mysqli_query($con, "SELECT * FROM `hr_employee_service_register_demo`  WHERE emp_name='$aprv_id'");
	  }else if($aprv_type == 'new'){
	  $selct_qry = mysqli_query($con, "SELECT * FROM `hr_employee_service_register_demo`  WHERE ref_id='$aprv_id'");	  
	  }
	
	$ftch = mysqli_fetch_object($selct_qry);
	
	$emp_code = $ftch->employee_id;
	
	$joining_dt = $ftch->date_of_joining;
	
	$lv_start = $ftch->lv_start_dt;
	
	$lv_balance = $ftch->lv_blnc;
	
	$assgn_dtnm = $ftch->entrydt;
	
	//$grade = $ftch->grade;
	
	$dept_id = $ftch->department_id;
	
	$designtion = $ftch->position;
	
	$dept_head = $ftch->dept_head;
	
	$location = $ftch->location_id;
	
	$ctc = $ftch->total_ctc;
	
	$conso = $ftch->consolidated_or_not;
	
	$pf_applicability = $ftch->pf;
	
	$esi_applicability = $ftch->esi;
	
	$apprv_rcnt_status = $ftch->apprv_rcnt_status;
	
	$last_updated_dt = $ftch->last_updated_dt;
	
	$apprv_rjct_msg = $ftch->apprv_rejct_msg;
	
	$apprv_dt = $ftch->apprv_rcnt_dt;
	
	$v_head = $ftch->vrticl_hd;
	
	$basic = $ftch->basic;
	
	$hra = $ftch->hra;
	
	$ca = $ftch->ca;
	
	$ma = $ftch->ma;
	
	$gross = $ftch->gross;
	
	//echo $ctc;
	if($aprv_type == 'new'){
	$upsql = mysqli_query($con, "UPDATE `hr_employee_service_register` SET `employee_id`= '$emp_code', `date_of_joining`= '$joining_dt', `lv_start_dt`= '$lv_start', `lv_blnc`= '$lv_balance', `entrydt`= '$assgn_dtnm', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `apprv_rcnt_status` = '$apprv_rcnt_status', `last_updated_dt`='$last_updated_dt', `apprv_rejct_msg`='$apprv_rjct_msg', `apprv_rcnt_dt`='$apprv_dt', `vertical_head`='$v_head', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `ref_id`=".$aprv_id);
	} else if($aprv_type == 'old'){
	$upsql = mysqli_query($con, "UPDATE `hr_employee_service_register` SET `employee_id`= '$emp_code', `date_of_joining`= '$joining_dt', `lv_start_dt`= '$lv_start', `lv_blnc`= '$lv_balance', `entrydt`= '$assgn_dtnm', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `apprv_rcnt_status` = '$apprv_rcnt_status', `last_updated_dt`='$last_updated_dt', `apprv_rejct_msg`='$apprv_rjct_msg', `apprv_rcnt_dt`='$apprv_dt', `vertical_head`='$v_head', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `emp_name`=".$aprv_id);	
	//echo "UPDATE `hr_employee_service_register` SET `employee_id`= '$emp_code', `date_of_joining`= '$joining_dt', `lv_start_dt`= '$lv_start', `lv_blnc`= '$lv_balance', `entrydt`= '$assgn_dtnm', `grade`= '$grade', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `apprv_rcnt_status` = '$apprv_rcnt_status', `last_updated_dt`='$last_updated_dt', `apprv_rejct_msg`='$apprv_rjct_msg', `apprv_rcnt_dt`='$apprv_dt', `vertical_head`='$v_head', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `emp_name`=".$aprv_id;
	}
	
	
	if($upsql){
		if($aprv_type == 'new'){ 
		$upsql2 = mysqli_query($con, "UPDATE `hr_employee_service_register_demo_promot` SET `employee_id`= '$emp_code', `date_of_joining`= '$joining_dt', `lv_start_dt`= '$lv_start', `lv_blnc`= '$lv_balance', `entrydt`= '$assgn_dtnm', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `apprv_rcnt_status` = '$apprv_rcnt_status', `last_updated_dt`='$last_updated_dt', `apprv_rejct_msg`='$apprv_rjct_msg', `apprv_rcnt_dt`='$apprv_dt', `vert_head`='$v_head', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `ref_id`=".$aprv_id);
		
		$upsql3 = mysqli_query($con, "UPDATE `hr_employee_service_register_increment` SET `employee_id`= '$emp_code', `date_of_joining`= '$joining_dt', `lv_start_dt`= '$lv_start', `lv_blnc`= '$lv_balance', `entrydt`= '$assgn_dtnm', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `apprv_rcnt_status` = '$apprv_rcnt_status', `last_updated_dt`='$last_updated_dt', `apprv_rejct_msg`='$apprv_rjct_msg', `apprv_rcnt_dt`='$apprv_dt', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `ref_id`=".$aprv_id);
		
		$upsql4 = mysqli_query($con, "UPDATE `hr_employee_service_register_demo_transfer` SET `employee_id`= '$emp_code', `date_of_joining`= '$joining_dt', `lv_start_dt`= '$lv_start', `lv_blnc`= '$lv_balance', `entrydt`= '$assgn_dtnm', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `apprv_rcnt_status` = '$apprv_rcnt_status', `last_updated_dt`='$last_updated_dt', `apprv_rejct_msg`='$apprv_rjct_msg', `apprv_rcnt_dt`='$apprv_dt', `vert_head`='$v_head', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `ref_id`=".$aprv_id);

		}else if($aprv_type == 'old'){
		$upsql2 = mysqli_query($con, "UPDATE `hr_employee_service_register_demo_promot` SET `employee_id`= '$emp_code', `date_of_joining`= '$joining_dt', `lv_start_dt`= '$lv_start', `lv_blnc`= '$lv_balance', `entrydt`= '$assgn_dtnm', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `apprv_rcnt_status` = '$apprv_rcnt_status', `last_updated_dt`='$last_updated_dt', `apprv_rejct_msg`='$apprv_rjct_msg', `apprv_rcnt_dt`='$apprv_dt', `vert_head`='$v_head', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `emp_name`=".$aprv_id);
		
		$upsql3 = mysqli_query($con, "UPDATE `hr_employee_service_register_increment` SET `employee_id`= '$emp_code', `date_of_joining`= '$joining_dt', `lv_start_dt`= '$lv_start', `lv_blnc`= '$lv_balance', `entrydt`= '$assgn_dtnm', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `apprv_rcnt_status` = '$apprv_rcnt_status', `last_updated_dt`='$last_updated_dt', `apprv_rejct_msg`='$apprv_rjct_msg', `apprv_rcnt_dt`='$apprv_dt', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `emp_name`=".$aprv_id);	
		
		$upsql4 = mysqli_query($con, "UPDATE `hr_employee_service_register_demo_transfer` SET `employee_id`= '$emp_code', `date_of_joining`= '$joining_dt', `lv_start_dt`= '$lv_start', `lv_blnc`= '$lv_balance', `entrydt`= '$assgn_dtnm', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `apprv_rcnt_status` = '$apprv_rcnt_status', `last_updated_dt`='$last_updated_dt', `apprv_rejct_msg`='$apprv_rjct_msg', `apprv_rcnt_dt`='$apprv_dt', `vert_head`='$v_head', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `emp_name`=".$aprv_id);
		}
	}
	
	//echo "UPDATE `hr_employee_service_register` SET `employee_id`= '$emp_code', `date_of_joining`= '$joining_dt', `lv_start_dt`= '$lv_start', `lv_blnc`= '$lv_balance', `entrydt`= '$assgn_dtnm', `grade`= '$grade', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `apprv_rcnt_status` = '$apprv_rcnt_status', `last_updated_dt`='$last_updated_dt', `apprv_rejct_msg`='$apprv_rejct_msg' WHERE `id`=".$aprv_id;
	}
//}
}

?>