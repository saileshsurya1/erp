<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
$action =$_REQUEST['action'];

if ($action=="check_transctn_date") {
    $trans_to = $_GET['transaction_to'];
    $orga_id = $_GET['organisation_id'];
    $transaction_date = $_GET['transaction_date'];
    $sql = "SELECT hsr.req_id AS pr_num FROM hr_employee_salary_report hsr JOIN hr_employee_salary_processing hsp ON hsp.id = hsr.unique_id WHERE  hsr.org_nm = '$orga_id' AND hsp.created_on < '2024-04-01' AND (hsr.payment_status='0' OR hsr.payment_status IS NULL) AND hsp.status = '1' AND hsp.f_appr='3' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry fpe WHERE fpe.preqnum = hsr.req_id)";
    $result = mysqli_query($con, $sql);
    if (mysqli_num_rows($result) > 0) {
        echo 1;   // Record FOUND
    } else {
        echo 0;   // No record
    }
    exit;
}
//-- for salary processing only befor date 2024-04-01
if ($action=="payment_RequestNo") { 
    $trans_to = $_GET['trans_to'];
    $orga_id = $_GET['organisation_id'];
    $sql = "SELECT hsr.req_id AS pr_num FROM hr_employee_salary_report hsr JOIN hr_employee_salary_processing hsp ON hsp.id = hsr.unique_id WHERE  hsr.org_nm = '$orga_id' AND hsp.created_on < '2024-04-01' AND (hsr.payment_status='0' OR hsr.payment_status IS NULL) AND hsp.status = '1' AND hsp.f_appr='3' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry fpe WHERE fpe.preqnum = hsr.req_id);";
    $result = mysqli_query($con, $sql);
    $response = [];
    while ($row = mysqli_fetch_object($result)) {  
        $response[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>