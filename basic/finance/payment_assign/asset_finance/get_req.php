<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

if (isset($_GET['trans_to']) && isset($_GET['organisation_id'])) {
    $trans_to = $_GET['trans_to'];
    $orga_id = $_GET['organisation_id'];
    
    $query = "SELECT h.id AS pay_request_id, h.astfinl_id AS pr_num, h.name_id , h.afl_amount AS total_amount FROM hr_assetfinance_request h WHERE h.status = '1' AND h.org_id = '$orga_id' AND h.f_appr = '4' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry fpe WHERE fpe.preqnum = h.astfinl_id AND fpe.pay_approval_stat != '3');";
    $result = mysqli_query($con, $query);
    $response = [];
    while ($row = mysqli_fetch_object($result)) {
        
        // rani 25-11-2026
        $reqForName = getAllemployeedetails($con, $row->name_id,1);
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