<?php require_once('../../config.php'); ?>
<?php require_once('../../auth.php'); ?>
<?php include('../../workflownotif.php'); 

$org_id = $_POST['org'];
$location = $_POST['location'];
$dte  = date('Y-m-d'); 

$emp_list = mysqli_query($con,"SELECT z.lname,org.organisation,x.location_id,x.position,x.department_id,x.id as empID, y.fullname as name FROM hr_employee_service_register x, `mstr_emp` y,`hr_location` z,`prj_organisation` org WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.location_id = '$location' AND  x.org_nm = '$org_id' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` UNION (SELECT z.lname,org.organisation,x.location_id,x.position,x.department_id,x.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y,`hr_location` z,`prj_organisation` org WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` AND x.location_id = '$location' AND x.org_nm= '$org_id')");

$output = array();
$output2 = array();
while ($emp_data = mysqli_fetch_object($emp_list)) {
    $emp_list_rate_qry = mysqli_query($con,"SELECT * FROM `vw_food_rate_list` WHERE `emp_id`='$emp_data->empID' AND `organization`='$org_id' AND `location`='$location'  ORDER BY id DESC LIMIT 1");
    while($emp_list_rate = mysqli_fetch_object($emp_list_rate_qry)){
        $output2[] = array(
            'emp_id'  => $emp_list_rate->emp_id,
            'prev_rate'  => $emp_list_rate->prev_rate,
            'current_rate'  => $emp_list_rate->current_rate,
            'applicable_date'  => $emp_list_rate->applicable_date,
            );
    }
        $output[] = array(
        'name' => $emp_data->name,
        'emp_id' => $emp_data->empID,
        'designation'  => $emp_data->position,
        'organization_id'  => $org_id,
        'organization'  => $emp_data->organisation,
        'location_id'  => $location,
        'location'  => $emp_data->lname,
        // 'prev_rate'  => $output2->prev_rate,
        // 'current_rate'  => $output2->current_rate,
        
        );
    
        
    
}




$data = array();
$data['emp_list'] = $output;
$data['rate_list'] = $output2;
                echo json_encode($data);

               ?>
         