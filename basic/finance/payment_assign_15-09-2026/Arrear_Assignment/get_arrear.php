<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
$org_no = $_GET['organisation_id'];
$query = "SELECT y.unique_id AS pay_request_id,y.req_id AS pr_num,y.employ_id FROM `hr_employee_salary_arrear_processing` x INNER JOIN hr_employee_salary_arrear_report y ON x.id = y.unique_id WHERE x.`f_appr` = '3' AND x.`org_nm` = '$org_no' ";
$result = mysqli_query($con, $query);
$response = [];
while ($row = mysqli_fetch_object($result)) {
    $response[] = $row;
}
header('Content-Type: application/json');
echo json_encode($response);
exit;
?>