<?php require_once('../../config.php');
// $i=1;
for($i=1;$i<=30;$i++){
	  $date="2023-04-".$i;
	$selectqry=mysqli_query($con,"SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='19' AND x.location_id=z.id AND z.loc_type='project' UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='19' AND x.location_id=z.id AND z.loc_type='project')");
	   while ($egq = mysqli_fetch_object($selectqry)){
         $empid=$egq->empID;
	   	$findsts=mysqli_query($con,"SELECT * FROM resco_dpr WHERE status='1' AND adminId='$empid' AND rdate='$date'");
	   	$getsts=mysqli_fetch_object($findsts);
	   	$gtsatatus=$getsts->status;
	   	if ($gtsatatus==1) {
	   	       $sss = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `in_status`='1' , `in_app_status`='1' , `out_status`='1' , `out_app_status`='1' WHERE mstr_emp_id='$empid' AND pdate='$date' ");

	   	}
	}
}
?>