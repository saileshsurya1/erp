<?php 
require_once('../../../auth.php');
require_once('../../../config.php');

if (isset($_GET['trans_to']) && isset($_GET['organisation_id'])) {
    $trans_to = $_GET['trans_to'];
    $orga_id = $_GET['organisation_id'];
    
    $query = "SELECT x.pay_request_id, x.pr_num,x.party_name, x.payreq_amt AS total_amount FROM `fin_all_pay_request` x WHERE x.`payreq_status` = '1' AND x.`payment_status` = '0' AND x.`bank_payment_sts` = '1' AND x.`request_for` = '$trans_to' AND x.`organisation_id` = '$orga_id' AND (`currency`='INR' OR `currency`= '' OR `currency` IS NULL) ";
    $result = mysqli_query($con, $query);
    $response = [];
    while ($row = mysqli_fetch_object($result)) {
        
        // rani 23-11-2026
        $supplierName = 'Not Available';
        if (!empty($row->party_name)) {
            $sid = mysqli_real_escape_string($con, $row->party_name);
            $sq  = mysqli_query($con,
                "SELECT supplier_name FROM prj_supplier WHERE id = '$sid'");
            if ($sq && mysqli_num_rows($sq) > 0) {
                $s = mysqli_fetch_object($sq);
                $supplierName = $s->supplier_name;
            }
        }

        $row->req_for_name = $supplierName;
        
        $response[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>