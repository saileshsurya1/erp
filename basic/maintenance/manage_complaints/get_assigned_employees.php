<?php
require_once('../../auth.php');
require_once('../../config.php');

$response = array();

if(isset($_POST['project_id']) && isset($_POST['subproject_id'])) {
    $project_id = mysqli_real_escape_string($con, $_POST['project_id']);
    $subproject_id = mysqli_real_escape_string($con, $_POST['subproject_id']);
    
    // Get assigned employees from main_comp_assignment table
    $query = "SELECT DISTINCT 
                m.assign_to as emp_id,
                e.fullname as emp_name,
                s.contact_no
              FROM main_comp_assignment m
              LEFT JOIN mstr_emp e ON m.assign_to = e.id
              LEFT JOIN hr_employee_service_register s ON (
                  (s.ref_id = 0 AND s.emp_name = e.id) OR 
                  (s.ref_id <> 0 AND e.mstr_ref_id = s.ref_id)
              )
              WHERE m.prj_id = '$project_id' 
              AND m.subprj_id = '$subproject_id' 
              AND m.status = '1'
              AND e.status = '1'
              ORDER BY e.fullname ASC";
    
    $result = mysqli_query($con, $query);
    
    if($result && mysqli_num_rows($result) > 0) {
        $employees = array();
        
        while($row = mysqli_fetch_assoc($result)) {
            $employees[] = array(
                'emp_id' => $row['emp_id'],
                'emp_name' => $row['emp_name'],
                'contact_no' => $row['contact_no'] ? $row['contact_no'] : 'N/A'
            );
        }
        
        $response['status'] = 'success';
        $response['message'] = 'Employees found';
        $response['employees'] = $employees;
    } else {
        $response['status'] = 'error';
        $response['message'] = 'No assigned employees found for the selected Project and Sub Project. Please complete the CMC Complaint Assignment first.';
        $response['employees'] = array();
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request';
    $response['employees'] = array();
}

header('Content-Type: application/json');
echo json_encode($response);
?>