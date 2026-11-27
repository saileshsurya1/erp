<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php

if(isset($_POST['message']) || isset($_POST['reject_id'])){

	$reject_id = $_POST['reject_id'];

	//echo $reject_id;

	$typeeee2= $_POST['type2'];

	$message  = $_POST['message'];

	$date = date('Y-m-d');

    //echo $message;

	//if($_SESSION['ERP_SESS_ID'] == '216') {

    if($typeeee2 == 'old'){

    $sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_demo_promot SET promo_last_status_sadmin ='Admin Rejected', promo_sadmin_apprv_rjctn_msg='$message', promo_sadmin_apprv_rjctn_dt='$date', promo_final_status='Admin Rejected' WHERE emp_name='$reject_id'");

	if($sql_update){

	    $sql_update21 = mysqli_query($con,"UPDATE hr_employee_service_register SET promo_sadmin_apprv_rjctn_dt = '$date' WHERE emp_name='$reject_id'");

	}

	} 

	else if($typeeee2 == 'new'){

	$sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_demo_promot SET promo_last_status_sadmin ='Admin Rejected', promo_sadmin_apprv_rjctn_msg='$message', promo_sadmin_apprv_rjctn_dt='$date', promo_final_status='Admin Rejected' WHERE ref_id='$reject_id'");	

	if($sql_update){

		$sql_update21 = mysqli_query($con,"UPDATE hr_employee_service_register SET promo_sadmin_apprv_rjctn_dt = '$date' WHERE ref_id='$reject_id'");

	}

	}

//}

}



if(isset($_POST['aprv_msg']) || isset($_POST['aprv_id'])){

	$aprv_id = $_POST['aprv_id'];

	//echo $reject_id;

	$aprv_type2= $_POST['apprv_type2'];

	//echo $aprv_type2;

	$aprv_msg  = $_POST['aprv_msg'];

	$date = date('Y-m-d');

	$created_on = date('Y-m-d H:i:s');

    //echo $message;

	//if($_SESSION['ERP_SESS_ID'] == '216') {

		

	//insertion into archive table.......start

     //$sql1 = mysqli_query($con, "SELECT `ref_id` FROM hr_employee_service_register_demo_promot WHERE id='$aprv_id'");

	  //$res1 = mysqli_fetch_object($sql1);

	  if($aprv_type2 == 'old'){

		

		$sql_update22 = mysqli_query($con,"UPDATE hr_employee_service_register SET promo_sadmin_apprv_rjctn_dt = '$date' WHERE emp_name='$aprv_id'");

			//echo "UPDATE hr_employee_service_register SET promo_sadmin_apprv_rjctn_dt = '$date' WHERE emp_name='$aprv_id'";

			

			if($sql_update22){

				

			$sql2 = "INSERT INTO hr_assignment_promotion_archive(row_id, employee_name, promo_new_emp_id, department, designation, dept_head, location, consolidated_or_not, pf, esi, from_dt, created_on, status, promotion_last_updt_dt, promotion_last_status_hr, promotion_last_status_sadmin, promotion_final_status, promotion_hr_apprv_rjctn_dt, promotion_sadmin_apprv_rjctn_dt, promotion_hr_apprv_rjctn_msg, promotion_sadmin_apprv_rjctn_msg, vertical_hd, org_nm)

			SELECT  id, emp_name, '0', department_id, position, dept_head, location_id, consolidated_or_not, pf, esi, promotion_frm_dt, '$created_on', '1', promo_last_updt_dt, promo_last_status_hr, promo_last_status_sadmin, promo_final_status, promo_hr_apprv_rjctn_dt, promo_sadmin_apprv_rjctn_dt, promo_hr_apprv_rjctn_msg, promo_sadmin_apprv_rjctn_msg, vertical_head, org_nm

			FROM    hr_employee_service_register

			WHERE   emp_name = '$aprv_id'";

			$qry_exec1 = mysqli_query($con,$sql2);

			/*echo "INSERT INTO hr_assignment_promotion_archive (row_id, employee_name, promo_new_emp_id, department, designation, dept_head, location, consolidated_or_not, pf, esi, from_dt, created_on, status, promotion_last_updt_dt, promotion_last_status_hr, promotion_last_status_sadmin, promotion_final_status, promotion_hr_apprv_rjctn_dt, promotion_sadmin_apprv_rjctn_dt, promotion_hr_apprv_rjctn_msg, promotion_sadmin_apprv_rjctn_msg, vertical_hd, org_nm)

			SELECT  id, emp_name, '0', department_id, position, dept_head, location_id, consolidated_or_not, pf, esi, promotion_frm_dt, '$created_on', '1', promo_last_updt_dt, promo_last_status_hr, promo_last_status_sadmin, promo_final_status, promo_hr_apprv_rjctn_dt, promo_sadmin_apprv_rjctn_dt, promo_hr_apprv_rjctn_msg, promo_sadmin_apprv_rjctn_msg, vertical_head, org_nm

			FROM    hr_employee_service_register

			WHERE   emp_name = '$aprv_id'";*/

			}

		

	  }

	  else if($aprv_type2 == 'new') {

		

		$sql_update22 = mysqli_query($con,"UPDATE hr_employee_service_register SET promo_sadmin_apprv_rjctn_dt = '$date' WHERE ref_id='$aprv_id'");



			if($sql_update22){	

			$sql3 = "INSERT INTO hr_assignment_promotion_archive (row_id, employee_name, promo_new_emp_id, department, designation, dept_head, location, consolidated_or_not, pf, esi, from_dt, created_on, status, promotion_last_updt_dt, promotion_last_status_hr, promotion_last_status_sadmin, promotion_final_status, promotion_hr_apprv_rjctn_dt, promotion_sadmin_apprv_rjctn_dt, promotion_hr_apprv_rjctn_msg, promotion_sadmin_apprv_rjctn_msg, vertical_hd, org_nm)

			SELECT  id, '0', ref_id, department_id, position, dept_head, location_id, consolidated_or_not, pf, esi, promotion_frm_dt, '$created_on', '1', promo_last_updt_dt, promo_last_status_hr, promo_last_status_sadmin, promo_final_status, promo_hr_apprv_rjctn_dt, promo_sadmin_apprv_rjctn_dt, promo_hr_apprv_rjctn_msg, promo_sadmin_apprv_rjctn_msg, vertical_head, org_nm

			FROM    hr_employee_service_register

			WHERE   ref_id = '$aprv_id'";

			$qry_exec2 = mysqli_query($con,$sql3);

			}

		

	  }

	  

//insertion into archive table......end

	

    if($aprv_type2 == 'old'){

    $get_qry = mysqli_query($con,"SELECT `promo_number_of_promotion` FROM `hr_employee_service_register_demo_promot` WHERE emp_name='$aprv_id';");

	} else if($aprv_type2 == 'new'){

	$get_qry = mysqli_query($con,"SELECT `promo_number_of_promotion` FROM `hr_employee_service_register_demo_promot` WHERE ref_id='$aprv_id';");	

	}

	$get_res = mysqli_fetch_object($get_qry);

	$val = $get_res->promo_number_of_promotion;

	//echo $val;

	$get_val = $val+1;

	//echo $get_val;

	//$sql_update1 = mysqli_query($con,"UPDATE promo_number_of_promotion SET promo_number_of_promotion ='$get_val' WHERE id='$aprv_id'");

    if($aprv_type2 == 'old'){

    $sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_demo_promot SET promo_last_status_sadmin ='Admin Approved', promo_sadmin_apprv_rjctn_msg='$aprv_msg', promo_sadmin_apprv_rjctn_dt='$date', promo_number_of_promotion ='$get_val', promo_final_status='Admin Approved' WHERE emp_name='$aprv_id'");

	} else if($aprv_type2 == 'new'){

	$sql_update = mysqli_query($con,"UPDATE hr_employee_service_register_demo_promot SET promo_last_status_sadmin ='Admin Approved', promo_sadmin_apprv_rjctn_msg='$aprv_msg', promo_sadmin_apprv_rjctn_dt='$date', promo_number_of_promotion ='$get_val', promo_final_status='Admin Approved' WHERE ref_id='$aprv_id'");	

	}

	 if($sql_update){

		 

		 

	//update no of promotion on approval start///////

	

	/*$get_qry = mysqli_query($con,"SELECT `promo_number_of_promotion` FROM `hr_employee_service_register_demo_promot` WHERE id='$aprv_id' order by `id` DESC limit 1;");

	$get_res = mysqli_fetch_object($get_qry);

	$val = $get_res->promo_number_of_promotion;

	$get_val = $val+1;

	echo $get_val;

	$sql_update = mysqli_query($con,"UPDATE promo_number_of_promotion SET promo_number_of_promotion ='$get_val' WHERE id='$aprv_id'");*/

	

	//update no of promotion on approval end/////////



	if($aprv_type2 == 'old'){

	$selct_qry = mysqli_query($con, "SELECT * FROM `hr_employee_service_register_demo_promot`  WHERE emp_name='$aprv_id'");

	

	} else if($aprv_type2 == 'new'){

		

	$selct_qry = mysqli_query($con, "SELECT * FROM `hr_employee_service_register_demo_promot`  WHERE ref_id='$aprv_id'");	

	}

	//echo "SELECT * FROM `hr_employee_service_register_demo_promot`  WHERE id='$aprv_id';";

	

	$ftch = mysqli_fetch_object($selct_qry);

	

	$emp_code = $ftch->employee_id;

	

	$joining_dt = $ftch->date_of_joining;

	

	//$lv_start = $ftch->lv_start_dt;

	

	//$lv_balance = $ftch->lv_blnc;

	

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

	

	$from_dt = $ftch->promotion_frm_dt;

	

	$promo_last_status_hr = $ftch->promo_last_status_hr;

	

	$promo_last_updt_dt = $ftch->promo_last_updt_dt;

	

	$promo_hr_apprv_rjctn_msg = $ftch->promo_hr_apprv_rjctn_msg;

	

	$apprv_dt = $ftch->promo_hr_apprv_rjctn_dt;

	

	$promo_last_status_sadmin = $ftch->promo_last_status_sadmin;

	

	$promo_sadmin_apprv_rjctn_dt = $ftch->promo_sadmin_apprv_rjctn_dt;

	

	$promo_sadmin_apprv_rjctn_msg = $ftch->promo_sadmin_apprv_rjctn_msg;

	

	$vertical_hdd = $ftch->vert_head;

	

	$org_name = $ftch->org_nm;

	//echo $ctc;

	

	if($aprv_type2 == 'old'){

	$upsql = mysqli_query($con, "UPDATE `hr_employee_service_register` SET `employee_id`= '$emp_code', `date_of_joining`= '$joining_dt', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `promo_last_status_hr` = '$promo_last_status_hr', `promo_last_updt_dt`='$promo_last_updt_dt', `promo_hr_apprv_rjctn_msg`='$promo_hr_apprv_rjctn_msg', `promo_hr_apprv_rjctn_dt`='$apprv_dt', `promo_last_status_sadmin` = '$promo_last_status_sadmin', `promo_sadmin_apprv_rjctn_dt`='$promo_sadmin_apprv_rjctn_dt', `promo_sadmin_apprv_rjctn_msg`='$promo_sadmin_apprv_rjctn_msg', `promotion_frm_dt`='$from_dt', `vertical_head`='$vertical_hdd', `org_nm`='$org_name'  WHERE `emp_name`=".$aprv_id );

	} else if($aprv_type2 == 'new'){

	$upsql = mysqli_query($con, "UPDATE `hr_employee_service_register` SET `employee_id`= '$emp_code', `date_of_joining`= '$joining_dt', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `promo_last_status_hr` = '$promo_last_status_hr', `promo_last_updt_dt`='$promo_last_updt_dt', `promo_hr_apprv_rjctn_msg`='$promo_hr_apprv_rjctn_msg', `promo_hr_apprv_rjctn_dt`='$apprv_dt', `promo_last_status_sadmin` = '$promo_last_status_sadmin', `promo_sadmin_apprv_rjctn_dt`='$promo_sadmin_apprv_rjctn_dt', `promo_sadmin_apprv_rjctn_msg`='$promo_sadmin_apprv_rjctn_msg', `promotion_frm_dt`='$from_dt', `vertical_head`='$vertical_hdd', `org_nm`='$org_name'  WHERE `ref_id`=".$aprv_id );	

	}

	if($upsql){

		if($aprv_type2 == 'old'){

			

		$upsql2 = mysqli_query($con, "UPDATE `hr_employee_service_register_demo` SET `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `vrticl_hd`='$vertical_hdd', `org_nm`='$org_name' WHERE `emp_name`=".$aprv_id);

		

		$upsql3 = mysqli_query($con, "UPDATE `hr_employee_service_register_increment` SET `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `vrticl_hd`='$vertical_hdd', `org_nm`='$org_name' WHERE `emp_name`=".$aprv_id);

		} else if($aprv_type2 == 'new'){

			

		$upsql2 = mysqli_query($con, "UPDATE `hr_employee_service_register_demo` SET `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability' WHERE `ref_id`=".$aprv_id);

		

		$upsql3 = mysqli_query($con, "UPDATE `hr_employee_service_register_increment` SET `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability' WHERE `ref_id`=".$aprv_id);	

		}

	}

	if($aprv_type2 == 'old'){



          $qrey1 = mysqli_query($con, "SELECT id FROM hr_employee_service_register WHERE emp_name='$aprv_id'");

          $relt1 = mysqli_fetch_object($qrey1); 

          $emply_id = $relt1->id;          

        

        } else if($aprv_type2 == 'new'){

          $qrey2 = mysqli_query($con, "SELECT id FROM hr_employee_service_register WHERE ref_id='$aprv_id'");

          $relt2 = mysqli_fetch_object($qrey2);

         $emply_id = $relt2->id;         

         

        }

	

	$result = mysqli_query($con, "DELETE FROM `master_emp_mnu_access` WHERE `emp_id` = '$emply_id'");

	

	}

//}

}



?>