<?php
header('Content-Type: application/json');

require_once('../../../config.php');

$trans_to        = $_GET['trans_to'] ?? '';
$organisation_id = $_GET['organisation_id'] ?? '';

if (isset($trans_to) && $trans_to == 'Overseas_Supplier' && isset($organisation_id)) {

    $query = mysqli_query($con, "SELECT pay_request_id, pr_num ,party_name, payreq_amt AS total_amount 
    FROM `fin_all_pay_request` WHERE `payreq_status`='1' AND `payment_status`='0' AND `bank_payment_sts`='1' AND `request_for`='Supplier' AND `organisation_id`='$organisation_id' AND `currency`!='INR' AND  `currency`!='' AND `currency` IS NOT NULL");

    $response = [];

    if ($query) {
        while ($row = mysqli_fetch_object($query)) {
            
            // rani 23-11-2026
            $supplierName = 'Not Available';
            if (!empty($row->party_name)) {
                $sid = mysqli_real_escape_string($con, $row->party_name);
                $sq  = mysqli_query($con,
                    "SELECT supplier_name FROM prj_supplier WHERE id = '$sid'");
                if ($sq && mysqli_num_rows($sq) > 0) {
                    $s = mysqli_fetch_object($sq);
                    $supplierName = "(ErpSup_" . $sid . " - " . $s->supplier_name . ")";
                }
            }

            $row->req_for_name = $supplierName;
            
            $response[] = $row;
        }
    }

    echo json_encode($response);
    exit;
}

echo json_encode([]);
exit;
?>