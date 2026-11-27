<?php include("../config.php"); ?>
<?php
if(isset($_POST['dept']) && isset($_POST['emp_id'])){
	$a = $_POST['dept'];
	$b = $_POST['emp_id'];
	//echo $a;
$get_dta = mysqli_query($con,"SELECT m.fullname, e.emp_name FROM `mstr_emp` m, hr_employee_service_register e WHERE e.emp_name=m.id AND e.department_id='$a' AND e.hierarchy_level = '1'");	
//echo "SELECT m.fullname, e.emp_name FROM `mstr_emp` m, hr_employee_service_register e WHERE e.emp_name=m.id AND e.department_id='$a' AND e.hierarchy_level = 1";
if(mysqli_num_rows($get_dta) > 0) {
while($row = mysqli_fetch_object($get_dta)) {
$gt_res = $row->fullname;
$gt_id = $row->emp_name;
echo $gt_id.'*'.$gt_res;
}
}
}
?>