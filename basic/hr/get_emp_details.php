<?php
require_once('../config.php');

 if (isset($_POST["location"])) {
   
     $loc=$_POST['location'];
     

   $result = mysqli_query($con,"SELECT * FROM hr_location WHERE id = '$loc'");
    while ($row = mysqli_fetch_assoc($result)) {
        $loc_type = $row['loc_type'];
        echo '<option value="'.$loc_type.'">'.$loc_type.'</option>';
    }
}

 if (isset($_POST["department"])) {
   
     $dept=$_POST['department'];
     
     
     
    $result = mysqli_query($con,"SELECT m.fullname, m.id FROM `mstr_emp` m, hr_employee_service_register e WHERE e.`ref_id` = 0 AND e.`emp_name` = m.`id` AND e.department_id='$dept' AND e.hierarchy_level = '1' UNION ALL SELECT m.fullname, m.id FROM `mstr_emp` m, hr_employee_service_register e WHERE e.`ref_id` <> 0 AND m.`mstr_ref_id` = e.`ref_id` AND e.department_id='$dept' AND e.hierarchy_level = '1'");
   
    while ($row = mysqli_fetch_assoc($result)) {
        $dh_id = $row['id'];
        $dh_name = $row['fullname'];
        echo '<option value="'.$dh_id.'">'.$dh_name.'</option>';
    }
}

	?>
	