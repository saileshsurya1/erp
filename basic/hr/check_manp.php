<?php include("../config.php"); ?>

<?php

	if(isset($_POST['employee_id'])) {

		$emp = $_POST['employee_id'];

	  	$sql = "SELECT x.*,y.dept_name,z.fullname,a.lname FROM `hr_assign_department` x, hr_department y, mstr_emp z, hr_location a WHERE x.`empname_id`= '$emp' AND x.reporting_id=z.id AND x.costcenter_id=a.id AND x.department_id = y.id AND x.status='1' ";

	

		$res = mysqli_query($con, $sql);



	  	if(mysqli_num_rows($res) > 0) {

		    while($row = mysqli_fetch_object($res)) {

		     	echo $row->dept_name.'*'.$row->fullname.'*'.$row->lname.'*'.$row->department_id.'*'.$row->reporting_id.'*'.$row->costcenter_id;

		    }

		} 

	}



	

?>


<?php

	if(isset($_POST['emp_id'])) {

		$emp = $_POST['emp_id'];

	  	$sql = "SELECT x.*,y.dept_name,z.fullname,a.lname FROM `hr_assign_department` x, hr_department y, mstr_emp z, hr_location a WHERE x.`empname_id`= '$emp' AND x.reporting_id=z.id AND x.costcenter_id=a.id AND x.department_id	=y.id AND x.status='1' ";

	

		$res = mysqli_query($con, $sql);



	  	if(mysqli_num_rows($res) > 0) {

		    while($row = mysqli_fetch_object($res)) {

		     	echo $row->dept_name.'*'.$row->fullname.'*'.$row->lname.'*'.$row->department_id.'*'.$row->reporting_id.'*'.$row->costcenter_id;

		    }

		} 

	}



	

?>

