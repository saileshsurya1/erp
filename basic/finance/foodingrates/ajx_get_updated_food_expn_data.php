<?php 

require_once('../../config.php'); 
require_once('../../auth.php'); 


$total_record = count($_POST['emp_id']);

$total_record2 = count($_POST['allchkbtn']);
for ($i=0; $i < $total_record; $i++) { 
    $emp_id  = $_POST['emp_id'][$i];
    $location  =  $_POST['location'][$i];
    $org_id  =  $_POST['organization'][$i];
$emp_list = mysqli_query($con,"SELECT z.lname,org.organisation,x.location_id,x.position,x.department_id,x.id as empID, y.fullname as name FROM hr_employee_service_register x, `mstr_emp` y,`hr_location` z,`prj_organisation` org WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.location_id = '$location' AND  x.org_nm = '$org_id' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` UNION (SELECT z.lname,org.organisation,x.location_id,x.position,x.department_id,x.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y,`hr_location` z,`prj_organisation` org WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` AND x.location_id = '$location' AND x.org_nm= '$org_id')");

$output2 = array();

while ($emp_data = mysqli_fetch_object($emp_list)) {
        
    $output2[] = array(
        'name' => $emp_data->name,
        'emp_id' => $emp_data->empID,
        'designation'  => $emp_data->position,
        'organization_id'  => $org_id,
        'organization'  => $emp_data->organisation,
        'location_id'  => $location,
        'location'  => $emp_data->lname,       
        );
}
}
for ($j=0; $j < $total_record; $j++) { 
    $emp_id  = $_POST['emp_id'][$j];
    $location  =  $_POST['location'][$j];
    $organization  =  $_POST['organization'][$j];
    $output = array();
    // $c = "SELECT sec.id as second_id, sec.*  FROM  fin_food_expense_details_prev sec, fin_food_expense_details frst WHERE frst.id = sec.food_rate_id AND sec.food_rate_id = frst.id AND sec.emp_id = '$emp_id' AND frst.location = '$location' AND frst.organization = '$organization' ORDER BY second_id DESC limit 1";
    $query = mysqli_query($con, "SELECT sec.id as second_id, sec.*  FROM  fin_food_expense_details_prev sec, fin_food_expense_details frst WHERE frst.id = sec.food_rate_id AND sec.food_rate_id = frst.id AND sec.emp_id = '$emp_id'  AND frst.location = '$location' AND frst.organization = '$organization' ORDER BY second_id DESC limit 1");
    while($row = mysqli_fetch_object($query)) {
        $output[] = array(            
            'prev_rate'  => $row->prev_rate,
            'current_rate'  => $row->current_rate
        );
    }
}

$response =  array('data1'=>$output2,'data2'=>$output);
echo json_encode($response);

?>
