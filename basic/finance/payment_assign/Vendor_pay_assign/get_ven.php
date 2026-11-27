<?php 
require_once('../../../auth.php');
require_once('../../../config.php');

if (isset($_GET['trans_to']) && isset($_GET['organisation_id'])) {
    $trans_to = $_GET['trans_to'];
    $orga_id = $_GET['organisation_id'];
    
    $query = "SELECT pay_request_id, pr_num ,fpr.party_name, fpr.payreq_amt AS total_amount
             FROM fin_all_pay_request fpr LEFT JOIN fin_payment_request_vendor y ON fpr.pay_request_id=y.payreq_id LEFT JOIN prj_joborder_req z ON y.jobodrnum=z.jon WHERE fpr.payreq_status = '1' AND fpr.payment_status = '0' AND fpr.bank_payment_sts = '1' AND fpr.request_for = '$trans_to' AND (fpr.organisation_id = '$orga_id' OR z.orgn = '$orga_id') AND NOT EXISTS (SELECT 1 FROM fin_payment_entry fpe WHERE fpe.preqnum = fpr.pr_num AND fpe.pay_approval_stat != '3');";
    $result = mysqli_query($con, $query);
    $response = [];
    while ($row = mysqli_fetch_object($result)) {
        
        // rani 24-11-2026
        $vendorName = 'Not Available';
        if (!empty($row->party_name)) {
            $sid = mysqli_real_escape_string($con, $row->party_name);
            $sq  = mysqli_query($con,
                "SELECT vendor_name FROM prj_vendor WHERE id = '$sid'");
            if ($sq && mysqli_num_rows($sq) > 0) {
                $s = mysqli_fetch_object($sq);
                $vendorName = $s->vendor_name;
            }
        }

        $row->req_for_name = $vendorName;
        
        $response[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>