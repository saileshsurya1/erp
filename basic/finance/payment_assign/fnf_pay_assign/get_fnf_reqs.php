<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

if (isset($_GET['trans_to']) && isset($_GET['organisation_id'])) {
    $trans_to = $_GET['trans_to'];
    $orga_id = mysqli_real_escape_string($con, $_GET['organisation_id']);

    // Query adjusted to your specific table structure
    $query = "SELECT
            h.id,
            h.settlement_unique_id AS pr_num ,emp_id,final_amount
          FROM hr_fnf_settlements h
          WHERE h.organization_id = '$orga_id'
            AND h.settlement_app_status = '1'
            AND h.payment_status != '2'
            AND h.banking_status = '1'
            AND NOT EXISTS (
                SELECT 1
                FROM fin_payment_entry f
                WHERE TRIM(f.preqnum) = TRIM(h.settlement_unique_id))";

    $result = mysqli_query($con, $query);
    $response = [];

    if ($result) {
        while ($row = mysqli_fetch_object($result)) {  
            
            $reqForName = getAllemployeedetails($con, $row->emp_id,1);
            if (empty($reqForName)) {
                $reqForName = "Not Available";
            }

            // Attach the resolved values
            $row->req_for_name   = $reqForName;
            $row->total_amount   = $row->final_amount;
            $row->pay_request_id = $row->pr_num;
            
            
            $response[] = $row;
        }
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>