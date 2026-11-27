<?php 

require_once('../../config.php'); 
require_once('../../auth.php'); 

$output = array();
$total_record = count($_POST['allchkbtn']);
for ($i=0; $i < $total_record; $i++) { 
    $emp_id  = $_POST['emp_id'][$i];
    $location  =  $_POST['location'][$i];
    $organization  =  $_POST['organization'][$i];



$c = "SELECT z.lname, org.organisation, x.location_id, x.position, x.department_id, x.id as empID, y.fullname as name, sec.id as second_id, sec.* FROM `fin_food_expense_details_prev` sec, `fin_food_expense_details` frst, `hr_employee_service_register` x, `mstr_emp` y, `hr_location` z, `prj_organisation` org WHERE frst.id = sec.food_rate_id AND sec.emp_id = y.id AND sec.food_rate_id = frst.id AND sec.emp_id = '$emp_id' AND frst.location = '$location' AND frst.organization = '$organization' AND ref_id = 0 AND x.emp_name = y.id AND y.status = '1' AND x.location_id = '$location' AND x.org_nm = '$organization' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` ORDER BY second_id DESC limit 1 UNION ( SELECT z.lname, org.organisation, x.location_id, x.position, x.department_id, x.id as empID, y.fullname as name, sec.id as second_id, sec.* FROM `fin_food_expense_details_prev` sec, `fin_food_expense_details` frst, `hr_employee_service_register` x, `mstr_emp` y, `hr_location` z, `prj_organisation` org WHERE frst.id = sec.food_rate_id AND sec.emp_id = y.id AND sec.food_rate_id = frst.id AND sec.emp_id = '$emp_id' AND frst.location = '$location' AND frst.organization = '$organization' AND ref_id = 0 AND x.emp_name = y.id AND y.status = '1' AND x.location_id = '$location' AND x.org_nm = '$organization' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` ORDER BY second_id DESC limit 1)
";
    $query = mysqli_query($con, "SELECT z.lname, org.organisation, x.location_id, x.position, x.department_id, x.id as empID, y.fullname as name, sec.id as second_id, sec.* FROM `fin_food_expense_details_prev` sec, `fin_food_expense_details` frst, `hr_employee_service_register` x, `mstr_emp` y, `hr_location` z, `prj_organisation` org WHERE frst.id = sec.food_rate_id AND sec.emp_id = y.id AND sec.food_rate_id = frst.id AND sec.emp_id = '$emp_id' AND frst.location = '$location' AND frst.organization = '$organization' AND ref_id = 0 AND x.emp_name = y.id AND y.status = '1' AND x.location_id = '$location' AND x.org_nm = '$organization' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` ORDER BY second_id DESC limit 1 UNION ( SELECT z.lname, org.organisation, x.location_id, x.position, x.department_id, x.id as empID, y.fullname as name, sec.id as second_id, sec.* FROM `fin_food_expense_details_prev` sec, `fin_food_expense_details` frst, `hr_employee_service_register` x, `mstr_emp` y, `hr_location` z, `prj_organisation` org WHERE frst.id = sec.food_rate_id AND sec.emp_id = y.id AND sec.food_rate_id = frst.id AND sec.emp_id = '$emp_id' AND frst.location = '$location' AND frst.organization = '$organization' AND ref_id = 0 AND x.emp_name = y.id AND y.status = '1' AND x.location_id = '$location' AND x.org_nm = '$organization' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` ORDER BY second_id DESC limit 1)
  ");
    while($row = mysqli_fetch_object($query)) {
        $output[] = array(
            'name' => $row->name,
            'emp_id' => $row->empID,
            'designation'  => $row->position,
            'organization_id'  => $org_id,
            'organization'  => $row->organisation,
            'location_id'  => $location,
            'location'  => $row->lname,
            'prev_rate'  => $row->prev_rate,
            'current_rate'  => $row->current_rate
        );
    }
}


echo json_encode($c);

?>
