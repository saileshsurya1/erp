<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
if (isset($_GET['trans_to']) && isset($_GET['organisation_id'])) {
    $trans_to = $_GET['trans_to'];
    $orga_id = $_GET['organisation_id'];
    $query = "SELECT frnt.payreq_id AS pay_request_id, frnt.rnt_rqst_num AS pr_num FROM fin_all_pay_request fall LEFT JOIN fin_payment_request_rent_details frnt ON fall.pay_request_id = frnt.payreq_id  WHERE fall.payreq_status = '1' AND frnt.payment_status = '0' AND frnt.rnt_bank_payment_sts = '0' AND fall.request_for = '$trans_to' AND fall.organisation_id = '$orga_id'";
    $result = mysqli_query($con, $query);
    $response = [];
    while ($row = mysqli_fetch_object($result)) {  
        $response[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>