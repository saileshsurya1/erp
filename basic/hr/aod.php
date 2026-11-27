<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>
<?php 

if (isset($_POST['outduty'])){
  
    $p_name = $_POST['p_name'];

    // $cost_center = $_POST['cost_center'];

    $location_name = $_POST['location_name'];
	
	$department = $_POST['dept_name'];
	
	$dept_head = $_POST['dept_head'];
	
	$od_type = $_POST['od_type'];
	
	$whr_to_visit = mysqli_real_escape_string($con, $_POST['whr_to_visit']); 
	
	$work_detail = mysqli_real_escape_string($con, $_POST['work_detail']);

    $instructed_by = mysqli_real_escape_string($con, $_POST['instructed_by']);
	if($od_type == 'Onduty')
    {
        $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeondutyval']));
    }
    else if($od_type == 'Offduty')
    {
        $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeoffdutyval']));
    }
    else if($od_type == 'Outstation Duty')
    {
        $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeosval']));
    }
    else{
        $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeosval']));
    }
	
    if(isset($_POST['estout']))
    {
        $estout = date("Y-m-d H:i:s", strtotime($_POST['estout']));
    }
    else
    {
        $estout = '0000-00-00 00:00:00';
    }
    
	
	//$ofc_intime = $_POST['ofc_intime'];

    $outtime = '';
	
	$ofc_outtime = '';

    $duration = '';
	
	$authority_to_meet = mysqli_real_escape_string($con, $_POST['auth_person']);
	
	$addnl_cl = 'Pending';

    $od_status = 'Pending';
	
	//$tl_apprv_cl = 'Pending';
	
	//$hr_apprv_cl = 'Pending';
	
	//$cl_apprv_stus = 'Pending';
	
	$od_apprv_date = '';
	
	//$cl_tl_apprv_date = '';
	
	//$cl_hr_apprv_date = '';

    $created_on = date('Y-m-d H:i:s');
	
	$unique_id = date("Ymdhis");
    
	$emp_srvc_reg_id = $_POST['empsrvc_reg_id'];
	
	$ofc_intime = $_POST['ofc_batym'];

    $query = "INSERT INTO hr_outstation_duty(unique_id,emp_srvc_reg_id,p_name,location_id,dept_id,dept_head_id,od_type,whr_to_visit,work_detail,instructed_by,intime,ofc_intime,outtime,ofc_outtime,duration,auth_person,additional_cl,created_on,od_status,status,od_apprv_date,outtime_status,attendance_outtime,estimateouttime) VALUES('$unique_id','$emp_srvc_reg_id','$p_name','$location_name','$department','$dept_head','$od_type','$whr_to_visit','$work_detail','$instructed_by','$intime','$ofc_intime','$outtime','$ofc_outtime','$duration','$authority_to_meet','$addnl_cl','$created_on','$od_status','1','$od_apprv_date','','','$estout')";
    //echo "INSERT INTO hr_outstation_duty(unique_id,emp_srvc_reg_id,p_name,location_id,dept_id,dept_head_id,od_type,whr_to_visit,work_detail,instructed_by,intime,ofc_intime,outtime,ofc_outtime,duration,auth_person,additional_cl,created_on,od_status,status,od_apprv_date,outtime_status) VALUES('$unique_id','$emp_srvc_reg_id','$p_name','$location_name','$department','$dept_head','$od_type','$whr_to_visit','$work_detail','$instructed_by','$intime','$ofc_intime','$outtime','$ofc_outtime','$duration','$authority_to_meet','$addnl_cl','$created_on','$od_status','1','$od_apprv_date','')";
$sql = mysqli_query($con, $query);
    echo mysqli_error($con);

if($sql){
     //echo "<script>window.location.href = 'mngoutstation.php';</script>";

     //$msg="Out Station Duty Added Successfully."; 

}

else{
   // echo "<script>window.location.href = 'mngoutstation.php';</script>";
    //$msg = "Out Station Duty Already Addded.";

}


}
 

?>