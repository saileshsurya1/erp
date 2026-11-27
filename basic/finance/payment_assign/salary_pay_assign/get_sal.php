<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

if (isset($_GET['trans_to']) && isset($_GET['organisation_id'])) {
    $trans_to = $_GET['trans_to'];
    $orga_id = $_GET['organisation_id'];
    
    $sql = "SELECT hsr.req_id AS pr_num ,hsr.emp_id , hsr.net_pay As total_amount
            FROM hr_employee_salary_report hsr JOIN hr_employee_salary_processing hsp ON hsp.id = hsr.unique_id WHERE  hsr.org_nm = '$orga_id' AND hsp.created_on > '2024-04-01' AND (hsr.payment_status='0' OR hsr.payment_status IS NULL) AND hsp.status = '1' AND hsp.f_appr='3' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry fpe WHERE fpe.preqnum = hsr.req_id);";
    $result = mysqli_query($con, $sql);
    $response = [];
    while ($row = mysqli_fetch_object($result)) {
        
        // 24-11-2026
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
}
?>