<?php include("../config.php"); ?>

<?php

	if(isset($_POST['employee_id'])) {

		$emp = $_POST['employee_id'];

	  	$sql = "SELECT x.*,y.dept_name,z.fullname,z.designation,a.lname,b.pf_accnt,b.itax_pan,b.uan_no FROM `hr_assign_department` x, hr_department y, mstr_emp z, hr_location a,hr_employee_service_register b WHERE x.`empname_id`= '$emp' AND x.empname_id=b.employee_id AND x.empname_id=z.id AND x.costcenter_id=a.id AND x.department_id=y.id AND x.status='1' ";

	

		$res = mysqli_query($con, $sql);



	  	if(mysqli_num_rows($res) > 0) {

		    while($row = mysqli_fetch_object($res)) {

		     	echo $row->emp_cre_id.'*'.$row->itax_pan.'*'.$row->pf_accnt.'*'.$row->uan_no.'*'.$row->dept_name.'*'.$row->designation.'*'.$row->lname.'*'.$row->date_join;

		    }

		} 

	}



	

?>