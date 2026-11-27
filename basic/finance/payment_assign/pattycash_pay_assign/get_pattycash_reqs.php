<?php 
require_once('../../../auth.php');
require_once('../../../config.php');

if (isset($_GET['trans_to']) && isset($_GET['organisation_id'])) {
    $trans_to = $_GET['trans_to'];
    $orga_id = mysqli_real_escape_string($con, $_GET['organisation_id']);

    // Query adjusted to your specific table structure
    $query = "SELECT 
                id AS pay_request_id, 
                unique_id AS pr_num 
              FROM fin_patty_cash_request x 
              WHERE org_id = '$orga_id' 
              AND patty_pay_appr_status = '1'AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` fpe WHERE fpe.preqnum = x.unique_id AND fpe.`pay_approval_stat` NOT IN ('3','6'))";

    $result = mysqli_query($con, $query);
    $response = [];

    if ($result) {
        while ($row = mysqli_fetch_object($result)) {  
            $response[] = $row;
        }
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>