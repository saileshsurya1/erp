<?php include("../config.php"); ?>

<?php

	if(isset($_POST['employee_id'])) {

		$emp = $_POST['employee_id'];

	  	$sql = "SELECT x.*,y.dept_name,a.lname FROM `hr_assign_department` x , hr_department y,hr_location a  WHERE `empname_id`= '$emp' AND x.costcenter_id=a.id AND x.department_id=y.id AND x.status='1' ";

	

		$res = mysqli_query($con, $sql);



	  	if(mysqli_num_rows($res) > 0) {

		    while($row = mysqli_fetch_object($res)) {

		     	echo $row->current_salary.'-'.$row->dept_name.'-'.$row->lname;

		    }

		} 

	}



	

?>


