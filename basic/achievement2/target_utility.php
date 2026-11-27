<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php

$action = $_POST['action'];
if (isset($action) && $action == "getempdata") {
    $empid = $_POST["empID"];

    $res1 = mysqli_query($con, "SELECT b.designation,b.fullname, a.department_id, a.position, a.location_id, c.dept_name,d.lname FROM hr_employee_service_register a, mstr_emp b, hr_department c, hr_location d WHERE (a.ref_id=0 AND a.emp_name='$empid' AND b.id='$empid' AND a.department_id=c.id AND a.location_id=d.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id AND b.id='$empid');");
    $row1 = mysqli_fetch_assoc($res1);



    echo json_encode($row1);



}
?>