<?php 
require_once('../../../auth.php');
require_once('../../../config.php');

if (isset($_GET['trans_to']) && isset($_GET['organisation_id'])) {
    $trans_to = $_GET['trans_to'];
    $orga_id = mysqli_real_escape_string($con, $_GET['organisation_id']);

    // Query adjusted to your specific table structure
    $query = "SELECT id, settlement_unique_id AS pr_num
          FROM hr_fnf_settlements
          WHERE organization_id = '$orga_id'
          AND settlement_app_status = '1'
          AND payment_status != '2'
          AND banking_status = '1'
          AND settlement_unique_id NOT IN (
              SELECT preqnum
              FROM fin_payment_entry
              WHERE preqnum IS NOT NULL)";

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