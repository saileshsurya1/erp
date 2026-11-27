<?php require_once('../../auth.php');
require_once('../../config.php'); 
include_once('../../approvalmatrixfunction.php');
if (session_id() == ""){
      session_start(); 
    }
    ?>
<?php
if(isset($_POST['aprv_msg']) || isset($_POST['aprv_id'])){
	
	$message  = $_POST['aprv_msg'];
	
	$aprv_type = $_POST['apprv_type'];
    $aprv_id = $_POST['aprv_id'];
	$menuid = $_POST['menu_id'];
	$stage_no = $_POST['stage_no'];
	$sessionid = $_SESSION['ERP_SESS_ID'];
	$tot_stage = getTotalapprovalstage($con, $menuid);

	$pti_id = $_REQUEST['pti_id'];
    
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status

    $recordetails = mysqli_query($con, "SELECT * FROM `module_approval_matrix` WHERE `menu_id` = '$menuid'");

    $getrecid = mysqli_fetch_object($recordetails);

    $parent_id = $getrecid->id;

    if ($cashstatus == '0') {

        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM `module_approval_matrix_details` WHERE `parent_id` = '" . $parent_id . "' AND `stage_no` > '" . $stage_no . "' ORDER BY `stage_no` ASC LIMIT 1");

        $stagecount = mysqli_num_rows($approval_sqrydtls);

        $getstage_details = mysqli_fetch_object($approval_sqrydtls);

        

        $appro_stage_no = $getstage_details->stage_no; // get approval stage number 

       

    }

    if ($stagecount == 0) {

        $cust_status = 1;



        $updatestage_no = $stage_no + 1;

    $selct_qry = mysqli_query($con, "SELECT * FROM `hr_assignment_promotion_archive_new` WHERE `id` ='$pti_id' ORDER BY `id` DESC LIMIT 1");     
   $ftch = mysqli_fetch_object($selct_qry);

   $from_dt = $ftch->from_dt;

   $entry_date = date('Y-m-d');

   if(strtotime($from_dt)<=strtotime($entry_date)){
    
    $dept_id = $ftch->department;
    
    $designtion = $ftch->designation;
    
    $dept_head = $ftch->dept_head;
    
    $location = $ftch->location;
    
    $ctc = $ftch->inc_present_ctc;
    
    $conso = $ftch->consolidated_or_not;
    
    $pf_applicability = $ftch->pf;
    
    $esi_applicability = $ftch->esi;
    
    
    
    $inc_increment = $ftch->inc_increment;
   
    $org_name = $ftch->org_nm; 

    $vertical_hdd = $ftch->vertical_hd;

    $appointed_for = $ftch->loc_type;
    
    //update salary details...start...
    $basic = $ftch->basic;
    
    $hra = $ftch->hra;
    
    $ca = $ftch->ca;
    
    $ma = $ftch->ma;
    
    $gross = $ftch->gross; 

    $id = $ftch->row_id;   
    
    $prjid = $ftch->prj_id; 
    $subprjid = $ftch->subprj_id;
    $buid = $ftch->bu_id;
    $zoneid = $ftch->zone_id;
    $segmentid = $ftch->segment_id;
    
    //$upsql = mysqli_query($con, "UPDATE `hr_employee_service_register` SET `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `inc_frm_dt`='$from_dt', `inc_increment`='$inc_increment', `inc_present_ctc`='$ctc', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross', `vertical_head`='$vertical_hdd', `org_nm`='$org_name', `appointed_for` = '$appointed_for' WHERE `id`=".$id);
    
    if($aprv_type == 'old'){      
       
    $upsql = mysqli_query($con, "UPDATE `hr_employee_service_register` SET `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `inc_frm_dt`='$from_dt', `inc_increment`='$inc_increment', `inc_present_ctc`='$ctc', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross', `vertical_head`='$vertical_hdd', `org_nm`='$org_name', `appointed_for` = '$appointed_for', `prj_id`='$prjid', `subprj_id`='$subprjid', `bu_id`='$buid', `zone_id`='$zoneid', `segment_id`='$segmentid' WHERE `emp_name`=".$aprv_id);
    } else if($aprv_type == 'new'){  
        
    $upsql = mysqli_query($con, "UPDATE `hr_employee_service_register` SET `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `inc_frm_dt`='$from_dt', `inc_increment`='$inc_increment', `inc_present_ctc`='$ctc', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross', `vertical_head`='$vertical_hdd', `org_nm`='$org_name', `appointed_for` = '$appointed_for', `prj_id`='$prjid', `subprj_id`='$subprjid', `bu_id`='$buid', `zone_id`='$zoneid', `segment_id`='$segmentid' WHERE `ref_id`=".$aprv_id);
    }

    /*$chkexist1=mysqli_query($con,"SELECT `id` FROM `hr_attendance_mstr` WHERE `srvc_reg_id`='$id' AND `pdate`>='$from_dt'");
     $chkexistrw1 = mysqli_num_rows($chkexist1);     
     if($chkexistrw1>0)
     {
        $up_query = mysqli_query($con,"UPDATE `hr_attendance_mstr` SET `loc_id`='$location', `loc_type`='$appointed_for', `r_authority`='$dept_head', `dept`='$dept_id' WHERE `srvc_reg_id`='$id' AND `pdate`>='$from_dt'");
     }*/
    
}

    
       
        

    } else {

        $cust_status = 0;

       

        $updatestage_no = $appro_stage_no;

    }

     $remarks = getdynamicRemarks($con, $parent_id, $updatestage_no); // Get Dynamic Remark

    $act_status = 2;

    $approve_culumn = "status_action";

    $main_table = "hr_assignment_promotion_archive_new";

    $history_table = "hr_assignment_promotion_archive_history_details";

    $sql_query = Set_status_details($con, $approve_culumn, $main_table, $history_table, $cust_status, $updatestage_no, $sessionid, $message, $remarks, $pti_id,$act_status);

    if ($sql_query) {        

        echo 1;

    }
}

if(isset($_POST['message']) || isset($_POST['reject_id'])){
		
   
	
	$msg  = $_POST['message'];
	
	
	
    
    
	$menuid = $_REQUEST['menu_id'];

	$stage_no = $_REQUEST['stage_no'];

	$pti_id = $_REQUEST['pti_id'];

    $tot_stage = getTotalapprovalstage($con, $menuid);

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status

    $recordetails = mysqli_query($con, "SELECT * FROM `module_approval_matrix` WHERE `menu_id` = '$menuid'");

    $getrecid = mysqli_fetch_object($recordetails);

    $parent_id = $getrecid->id;

    if ($cashstatus == '0') {

        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM `module_approval_matrix_details` WHERE `parent_id` = '" . $parent_id . "' AND `stage_no` > '" . $stage_no . "' ORDER BY `stage_no` ASC LIMIT 1");

        $getstage_details = mysqli_fetch_object($approval_sqrydtls);

        $appro_stage_no = $getstage_details->stage_no; // get approval stage number 

        $remarks = 'Reject'; // Get Dynamic Remark

    }

    $cust_status = 6;

    $approve_culumn = "status_action";

    $main_table = "hr_assignment_promotion_archive_new";

    $history_table = "hr_assignment_promotion_archive_history_details";

    $sql_query = Set_status_details($con, $approve_culumn, $main_table, $history_table, $cust_status, $updatestage_no, $sessionid, $msg, $remarks, $pti_id,$cust_status);

    if ($sql_query) {        

        echo 1;

    }

}
function Set_status_details($con, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg,$remarks,$pti_id,$act_status)
{

    $entry_date = date('Y-m-d H:i:s');

    $entry_time = date('H:i:s');

    if ($status_table != "" && $approve_culumn != "") {

        

            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',`stage_no`='$stage_no' WHERE `id` = '" . $pti_id . "'";

            $sqldt = mysqli_query($con, $querydt);

        

    }

    $query1 = "INSERT INTO `$appr_dtl_table` (`message`,`created_at`,`created_by`,`remarks`,`pti_id`,`act_status`)VALUES( '$msg', '$entry_date',  '$sessionid', '$remarks', '$pti_id','$act_status')";

    $sql_query = mysqli_query($con, $query1);

    if ($sql_query) {

        return 1;

    } else {

        return 2;

    }

}

?>