<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../fetch_payee_fun.php');



if (isset($_GET['trans_to']) && isset($_GET['organisation_id'])) {
    $trans_to = $_GET['trans_to'];
    $orga_id = $_GET['organisation_id'];
    // $query = "SELECT id as pay_request_id,discount_req_no as pr_num FROM fin_rxil_discounting  WHERE status = '1' AND organ_id = '$orga_id'";
    // $query = "SELECT frd.id AS pay_request_id, frd.discount_req_no AS pr_num FROM fin_rxil_discounting frd LEFT JOIN fin_payment_entry fpe ON frd.discount_req_no = fpe.preqnum WHERE frd.status = '1' AND frd.organ_id = '$orga_id' AND (fpe.preqnum IS NULL OR fpe.pay_approval_stat = '3')";

    $query = "SELECT bnk.request_no AS pay_request_id, frd.discount_req_no AS pr_num,frd.invoice_type ,frd.invoice_name ,frd.request_amount AS total_amount FROM fin_rxil_discounting frd LEFT JOIN fin_payment_entry fpe ON frd.discount_req_no = fpe.preqnum LEFT JOIN fin_rxil_bankerupdate bnk ON frd.id = bnk.request_no WHERE bnk.status = '1' AND frd.organ_id = '$orga_id' AND (fpe.preqnum IS NULL OR fpe.pay_approval_stat = '3')";
    
    //$query = "SELECT x.`id` AS pay_request_id, x.`discount_req_no` AS pr_num FROM `fin_rxil_discounting` x WHERE x.`organ_id`='$orga_id' AND x.`status`='1' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` fpe WHERE fpe.preqnum = x.discount_req_no AND fpe.`pay_approval_stat` NOT IN ('3','6')) ";

    $result = mysqli_query($con, $query);
    $response = [];
    while ($row = mysqli_fetch_object($result)) {  
        
        // fetch payee details 24-11-2026
        $reqForName = getpartynmFromotherhead($con,$row->invoice_type, $row->invoice_name);
        if (empty($reqForName)) {
            $reqForName = "Not Available";
        }
        $row->req_for_name = $reqForName;
        
        $response[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}


if(isset($_POST['prj'])) {
$prj_id = $_POST['prj'];
$sql = "SELECT * from `prj_subproject` where status='1' AND `pid`=".$prj_id."";
$res = mysqli_query($con, $sql);
 echo '<option value="">--Select Sub Project--</option>';
    while($row = mysqli_fetch_object($res)) {
        if(mysqli_num_rows($res) > 0) {
           echo '<option value="'. $row->id . '">'.$row->spname.'</option>';
        }
    }
}
?>