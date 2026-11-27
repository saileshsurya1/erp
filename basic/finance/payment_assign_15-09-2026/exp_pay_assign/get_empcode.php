<?php include("../../../config.php"); ?>
<?php
	if(isset($_POST['empnm'])) {

		$emplid = mysqli_real_escape_string($con, $_POST['empnm']);

	    //$sql = mysqli_query($con, "SELECT * FROM `hr_assign_department` WHERE `empname_id`= '$emplid'");
	    $sql = mysqli_query($con, "SELECT x.ref_id, x.position, x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 And y.id='$emplid' UNION SELECT x.ref_id, x.position, x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 And y.id='$emplid' ORDER BY id ASC");

	  if(mysqli_num_rows($sql) > 0) {
	    $fchecd = mysqli_fetch_object($sql);
	    echo $fchecd->employee_id;
	  }

	  else {
	  	echo "Employee Code Not Found";
	  }
	}
?>