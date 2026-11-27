<?php
require_once('../../../config.php');

$project_id = mysqli_real_escape_string($con, $_POST['project_id']);
$subproject_id = mysqli_real_escape_string($con, $_POST['subproject_id']);
$employee_id = mysqli_real_escape_string($con, $_POST['employee_id']);
$current_id = isset($_POST['current_id']) ? mysqli_real_escape_string($con, $_POST['current_id']) : 0;

// Check if this combination already exists (excluding current record in edit mode)
$check_sql = "SELECT COUNT(*) as count FROM `main_comp_assignment` 
              WHERE `prj_id` = '$project_id' 
              AND `subprj_id` = '$subproject_id' 
              AND `assign_to` = '$employee_id'
              AND `status` != '3'";  // Assuming status 3 means deleted/cancelled

if($current_id > 0) {
    $check_sql .= " AND `id` != '$current_id'";
}

$result = mysqli_query($con, $check_sql);
$row = mysqli_fetch_assoc($result);

$response = array('exists' => ($row['count'] > 0));
echo json_encode($response);
?>