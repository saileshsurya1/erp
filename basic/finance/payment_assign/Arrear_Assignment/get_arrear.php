<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

$org_no = $_GET['organisation_id'];

$query = "SELECT y.unique_id AS pay_request_id,y.req_id AS pr_num,y.employ_id ,y.emp_id , y.net_pay AS total_amount FROM `hr_employee_salary_arrear_processing` x INNER JOIN hr_employee_salary_arrear_report y ON x.id = y.unique_id WHERE x.`f_appr` = '3' AND x.`org_nm` = '$org_no' AND y.`payment_status` = '0' ";
$result = mysqli_query($con, $query);
$response = [];
while ($row = mysqli_fetch_object($result)) {
    
    // rani 25-11-2026
    $reqForName = getAllemployeedetails($con, $row->emp_id,1);
    if (empty($reqForName)) {
        $reqForName = "Not Available";
    }
    $row->req_for_name   = $reqForName;
    
    $response[] = $row;
}
header('Content-Type: application/json');
echo json_encode($response);
exit;
?>