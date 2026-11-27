<?php //require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['message']) || isset($_POST['reject_id']))
{
	$reject_id = $_POST['reject_id'];
	$message  = $_POST['message'];
	$date = date('Y-m-d');
	$typeeee2 = $_POST['type2'];

    //echo $message;

	//if($_SESSION['ERP_SESS_ID'] == '216') {

    if($typeeee2 == 'old'){
    	$updateQry = "UPDATE hr_employee_service_register_increment SET inc_last_status_sadmin ='Admin Rejected', inc_sadmin_apprv_rjctn_msg='$message', inc_sadmin_apprv_rjctn_dt='$date', inc_final_status='Admin Rejected' WHERE emp_name='$reject_id'";
    	$sql_update = mysqli_query($con, $updateQry);
	}
	else if($typeeee2 == 'new'){
		$updateQry = "UPDATE hr_employee_service_register_increment SET inc_last_status_sadmin ='Admin Rejected', inc_sadmin_apprv_rjctn_msg='$message', inc_sadmin_apprv_rjctn_dt='$date', inc_final_status='Admin Rejected' WHERE ref_id='$reject_id'";
		$sql_update = mysqli_query($con, $updateQry);
	}

/*	if($typeeee2 == 'old'){
    	$updateQry = "UPDATE `hr_assignment_promotion_archive` SET 
    				`promotion_last_status_sadmin` ='Admin Rejected', 
    				`promotion_sadmin_apprv_rjctn_msg`='$message', 
    				`promotion_sadmin_apprv_rjctn_dt`='$date', 
    				`promotion_final_status`='Admin Rejected' 
    				WHERE employee_name='$reject_id'";
    	$sql_update = mysqli_query($con, $updateQry);
	}
	else if($typeeee2 == 'new'){
		$updateQry = "UPDATE `hr_assignment_promotion_archive` SET 
					`promotion_last_status_sadmin` ='Admin Rejected', 
					`promotion_sadmin_apprv_rjctn_msg`='$message', 
					`promotion_sadmin_apprv_rjctn_dt`='$date', 
					`promotion_final_status`='Admin Rejected' 
					WHERE promo_new_emp_id='$reject_id'";
		$sql_update = mysqli_query($con, $updateQry);
	}*/
	//}
}

if(isset($_POST['aprv_msg']) || isset($_POST['aprv_id']))
{
	$aprv_id = $_POST['aprv_id'];

	//echo $reject_id;

	$aprv_type2 = $_POST['apprv_type2'];

	$aprv_msg = $_POST['aprv_msg'];

	$date = date('Y-m-d');

	$created_on = date('Y-m-d H:i:s');

    //echo $message;

	//if($_SESSION['ERP_SESS_ID'] == '216') {

	//insertion into archive table

    //$sql1 = mysqli_query($con, "SELECT `ref_id` FROM hr_employee_service_register_increment WHERE id='$aprv_id'");

	//$res1 = mysqli_fetch_object($sql1);

	if($aprv_type2 == 'old')
	{
	

		$sql2 = "INSERT INTO hr_assignment_promotion_archive (row_id, employee_name, promo_new_emp_id, department, designation, dept_head, location, ctc, consolidated_or_not, pf, esi, from_dt, created_on, status, promotion_last_updt_dt, promotion_last_status_hr, promotion_last_status_sadmin, promotion_final_status, promotion_hr_apprv_rjctn_dt, promotion_sadmin_apprv_rjctn_dt, promotion_hr_apprv_rjctn_msg, promotion_sadmin_apprv_rjctn_msg, inc_number_of_increment, inc_increment, inc_present_ctc, basic, hra, ca, ma, gross,form_type,lst_applied_month,loc_change,desig_change,dept_change,org_change)
				SELECT  id, emp_name, '0', department_id, position, dept_head, location_id, total_ctc , consolidated_or_not, pf, esi, inc_frm_dt, '$created_on', '1', inc_last_updt_dt, inc_last_status_hr, inc_last_status_sadmin, inc_final_status, inc_hr_apprv_rjctn_dt, inc_sadmin_apprv_rjctn_dt, inc_hr_apprv_rjctn_msg, inc_sadmin_apprv_rjctn_msg, inc_number_of_increment, inc_increment, inc_present_ctc, basic, hra, ca, ma, gross,'I','','','','',''
				FROM    hr_employee_service_register
				WHERE   emp_name = '$aprv_id'";

		$qry_exec1 = mysqli_query($con, $sql2);
	
	}

  	else if($aprv_type2 == 'new'){


		$sql3 = "INSERT INTO hr_assignment_promotion_archive (row_id, employee_name, promo_new_emp_id, department, designation, dept_head, location, ctc,consolidated_or_not, pf, esi, from_dt, created_on, status, promotion_last_updt_dt, promotion_last_status_hr, promotion_last_status_sadmin, promotion_final_status, promotion_hr_apprv_rjctn_dt, promotion_sadmin_apprv_rjctn_dt, promotion_hr_apprv_rjctn_msg, promotion_sadmin_apprv_rjctn_msg, inc_number_of_increment, inc_increment, inc_present_ctc, basic, hra, ca, ma, gross,form_type,lst_applied_month,loc_change,desig_change,dept_change,org_change)
				SELECT  id, '0', ref_id, department_id, position, dept_head, location_id,total_ctc , consolidated_or_not, pf, esi, inc_frm_dt, '$created_on', '1', inc_last_updt_dt, inc_last_status_hr, inc_last_status_sadmin, inc_final_status, inc_hr_apprv_rjctn_dt, inc_sadmin_apprv_rjctn_dt, inc_hr_apprv_rjctn_msg, inc_sadmin_apprv_rjctn_msg, inc_number_of_increment, inc_increment, inc_present_ctc, basic, hra, ca, ma, gross,'I','','','','',''
				FROM    hr_employee_service_register
				WHERE   ref_id = '$aprv_id'";

		$qry_exec2 = mysqli_query($con,$sql3);
	
	}

	  
	//insertion into archive table	

    if($aprv_type2 == 'old'){
    	$get_qry = mysqli_query($con, "SELECT `inc_number_of_increment`, `inc_present_ctc`,`inc_increment` FROM `hr_employee_service_register_increment` WHERE emp_name='$aprv_id';");
	}
	else if($aprv_type2 == 'new'){
		$get_qry = mysqli_query($con, "SELECT `inc_number_of_increment`, `inc_present_ctc`,`inc_increment` FROM `hr_employee_service_register_increment` WHERE ref_id='$aprv_id';");	
	}

	$get_res = mysqli_fetch_object($get_qry);

	$val = $get_res->inc_number_of_increment;

	//echo $val;

	$get_val = $val+1;

	//echo $get_val;

	//$sql_update1 = mysqli_query($con,"UPDATE promo_number_of_promotion SET promo_number_of_promotion ='$get_val' WHERE id='$aprv_id'");
    $pincvl = $get_res->inc_increment;
	$present_ctc = $get_res->inc_present_ctc;
	$pctc = ($present_ctc-$pincvl);

    if($aprv_type2 == 'old'){
    	$sql_update = mysqli_query($con, "UPDATE hr_employee_service_register_increment SET inc_last_status_sadmin ='Admin Approved', inc_sadmin_apprv_rjctn_msg='$aprv_msg', inc_sadmin_apprv_rjctn_dt='$date', inc_number_of_increment ='$get_val', inc_final_status='Admin Approved', total_ctc='$pctc' WHERE emp_name='$aprv_id'");
	}
	else if($aprv_type2 == 'new'){
	$sql_update = mysqli_query($con, "UPDATE hr_employee_service_register_increment SET inc_last_status_sadmin ='Admin Approved', inc_sadmin_apprv_rjctn_msg='$aprv_msg', inc_sadmin_apprv_rjctn_dt='$date', inc_number_of_increment ='$get_val', inc_final_status='Admin Approved', total_ctc='$pctc' WHERE ref_id='$aprv_id'");
	}

	if($sql_update)
	{
		//update no of promotion on approval start///////

		/*$get_qry = mysqli_query($con,"SELECT `promo_number_of_promotion` FROM `hr_employee_service_register_demo_promot` WHERE id='$aprv_id' order by `id` DESC limit 1;");

		$get_res = mysqli_fetch_object($get_qry);

		$val = $get_res->promo_number_of_promotion;

		$get_val = $val+1;

		echo $get_val;

		$sql_update = mysqli_query($con,"UPDATE promo_number_of_promotion SET promo_number_of_promotion ='$get_val' WHERE id='$aprv_id'");*/

		//update no of promotion on approval end/////////


		if($aprv_type2 == 'old'){
			$selct_qry = mysqli_query($con, "SELECT * FROM `hr_employee_service_register_increment` WHERE emp_name='$aprv_id'");
		}
		else if($aprv_type2 == 'new'){
			$selct_qry = mysqli_query($con, "SELECT * FROM `hr_employee_service_register_increment` WHERE ref_id='$aprv_id'");	
		}


		$ftch = mysqli_fetch_object($selct_qry);
		$emp_code = $ftch->employee_id;
		$joining_dt = $ftch->date_of_joining;

		//$lv_start = $ftch->lv_start_dt;

		//$lv_balance = $ftch->lv_blnc;

		//$assgn_dtnm = $ftch->entrydt;

		//$grade = $ftch->grade;

		$dept_id = $ftch->department_id;
		$designtion = $ftch->position;
		$dept_head = $ftch->dept_head;
		$location = $ftch->location_id;
		$ctc = $ftch->total_ctc;
		$conso = $ftch->consolidated_or_not;
		$pf_applicability = $ftch->pf;

		$esi_applicability = $ftch->esi;
		$from_dt = $ftch->inc_frm_dt;
		$inc_last_status_hr = $ftch->inc_last_status_hr;
		$inc_last_updt_dt = $ftch->inc_last_updt_dt;
		$inc_hr_apprv_rjctn_msg = $ftch->inc_hr_apprv_rjctn_msg;
		$apprv_dt = $ftch->inc_hr_apprv_rjctn_dt;
		$inc_last_status_sadmin = $ftch->inc_last_status_sadmin;

		$inc_sadmin_apprv_rjctn_dt = $ftch->inc_sadmin_apprv_rjctn_dt;

		$inc_sadmin_apprv_rjctn_msg = $ftch->inc_sadmin_apprv_rjctn_msg;

		$inc_increment = $ftch->inc_increment;
		$totalctc = $ftch->total_ctc;
	    $inc_present_ctc = ($totalctc+$inc_increment);
		//echo $ctc;

		//update salary details...start...

		$basic = $ftch->basic;
		$hra = $ftch->hra;
		$ca = $ftch->ca;
		$ma = $ftch->ma;
		$gross = $ftch->gross;

		$inc_number_of_increment = $ftch->inc_number_of_increment;

		//update salary details...end...

		if($aprv_type2 == 'old'){
		      
        //Fetching service register data to compare changes.
        $ftchsrvcrcdold = mysqli_query($con, "SELECT `location_id`,`position`,`department_id`,`org_nm` FROM `hr_employee_service_register` WHERE `emp_name`=".$aprv_id );
        
        $ftchsrvcrcdoldrs = mysqli_fetch_object($ftchsrvcrcdold);
        //Check for location change..
        if($ftchsrvcrcdoldrs->location_id == $location)
        {
            $lchange = 'no';
        }
        else
        {
            $lchange = 'yes';
        }
        //Check for designation change..
        if($ftchsrvcrcdoldrs->position == $designtion)
        {
            $desigchange = 'no';
        }
        else
        {
            $desigchange = 'yes';
        }
        //Check for department change..
        if($ftchsrvcrcdoldrs->department_id == $dept_id)
        {
            $deptchange = 'no';
        }
        else
        {
            $deptchange = 'yes';
        }
        //Check for organisation change..
        if($ftchsrvcrcdoldrs->org_nm == $org_name)
        {
            $orgchange = 'no';
        }
        else
        {
            $orgchange = 'yes';
        }
        
        //Update history tables for common data....
        $uphisold = mysqli_query($con, "UPDATE `hr_assignment_promotion_archive` SET `inc_present_ctc `='$inc_present_ctc',`form_type`= 'I', `lst_applied_month`= '$from_dt', `loc_change`= '$lchange', `desig_change`='$desigchange', `dept_change`='$deptchange', `org_change`='$orgchange'  WHERE `id`=".$lstinsid);
        
       
		$upsql = mysqli_query($con, "UPDATE `hr_employee_service_register` SET `total_ctc`='$inc_present_ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `inc_last_status_hr` = '$inc_last_status_hr', `inc_last_updt_dt`='$inc_last_updt_dt', `inc_hr_apprv_rjctn_msg`='$inc_hr_apprv_rjctn_msg', `inc_hr_apprv_rjctn_dt`='$apprv_dt', `inc_last_status_sadmin` = '$inc_last_status_sadmin', `inc_sadmin_apprv_rjctn_dt`='$inc_sadmin_apprv_rjctn_dt', `inc_sadmin_apprv_rjctn_msg`='$inc_sadmin_apprv_rjctn_msg', `inc_frm_dt`='$from_dt', `inc_number_of_increment`='$inc_number_of_increment', `inc_increment`='$inc_increment', `inc_present_ctc`='$inc_present_ctc', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross'  WHERE `emp_name`=".$aprv_id);
		}
		else if($aprv_type2 == 'new'){
		      
        //Fetching service register data to compare changes.
        $ftchsrvcrcdnew = mysqli_query($con, "SELECT `location_id`,`position`,`department_id`,`org_nm` FROM `hr_employee_service_register` WHERE `ref_id`=".$aprv_id);
        
        $ftchsrvcrcdnewrs = mysqli_fetch_object($ftchsrvcrcdnew);
        //Check for location change..
        if($ftchsrvcrcdnewrs->location_id == $location)
        {
            $lchange = 'no';
        }
        else
        {
            $lchange = 'yes';
        }
        //Check for designation change..
        if($ftchsrvcrcdnewrs->position == $designtion)
        {
            $desigchange = 'no';
        }
        else
        {
            $desigchange = 'yes';
        }
        //Check for department change..
        if($ftchsrvcrcdnewrs->department_id == $dept_id)
        {
            $deptchange = 'no';
        }
        else
        {
            $deptchange = 'yes';
        }
        //Check for organisation change..
        if($ftchsrvcrcdnewrs->org_nm == $org_name)
        {
            $orgchange = 'no';
        }
        else
        {
            $orgchange = 'yes';
        }
        
        //Update history tables for common data....
        $uphisnew = mysqli_query($con, "UPDATE `hr_assignment_promotion_archive` SET `inc_present_ctc `='$inc_present_ctc',`form_type`= 'I', `lst_applied_month`= '$from_dt', `loc_change`= '$lchange', `desig_change`='$desigchange', `dept_change`='$deptchange', `org_change`='$orgchange'  WHERE `id`=".$lstinsid);
      
       
		$upsql = mysqli_query($con, "UPDATE `hr_employee_service_register` SET `total_ctc`='$inc_present_ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `inc_last_status_hr` = '$inc_last_status_hr', `inc_last_updt_dt`='$inc_last_updt_dt', `inc_hr_apprv_rjctn_msg`='$inc_hr_apprv_rjctn_msg', `inc_hr_apprv_rjctn_dt`='$apprv_dt', `inc_last_status_sadmin` = '$inc_last_status_sadmin', `inc_sadmin_apprv_rjctn_dt`='$inc_sadmin_apprv_rjctn_dt', `inc_sadmin_apprv_rjctn_msg`='$inc_sadmin_apprv_rjctn_msg', `inc_frm_dt`='$from_dt', `inc_number_of_increment`='$inc_number_of_increment', `inc_increment`='$inc_increment', `inc_present_ctc`='$inc_present_ctc', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross'  WHERE `ref_id`=".$aprv_id);
		}

		if($upsql){
			if($aprv_type2 == 'old'){
				$upsql2 = mysqli_query($con, "UPDATE `hr_employee_service_register_demo` SET `total_ctc`='$inc_present_ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `emp_name`=".$aprv_id );
				$upsql3 = mysqli_query($con, "UPDATE `hr_employee_service_register_demo_promot` SET `total_ctc`='$inc_present_ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `emp_name`=".$aprv_id );
				$upsql4 = mysqli_query($con, "UPDATE `hr_employee_service_register_demo_transfer` SET `total_ctc`='$inc_present_ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `emp_name`=".$aprv_id );
        	}
			else if($aprv_type2 == 'new'){
				$upsql2 = mysqli_query($con, "UPDATE `hr_employee_service_register_demo` SET `total_ctc`='$inc_present_ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `ref_id`=".$aprv_id );
				$upsql3 = mysqli_query($con, "UPDATE `hr_employee_service_register_demo_promot` SET `total_ctc`='$inc_present_ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `ref_id`=".$aprv_id );	
				$upsql4 = mysqli_query($con, "UPDATE `hr_employee_service_register_demo_transfer` SET `total_ctc`='$inc_present_ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `ref_id`=".$aprv_id );
			}
		}
	}
//}
}?>