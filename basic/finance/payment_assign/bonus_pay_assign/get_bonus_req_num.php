<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

if (isset($_GET['trans_to']) && isset($_GET['organisation_id'])) {
    $trans_to = $_GET['trans_to'];
    $orga_id = $_GET['organisation_id'];
    
    //$sql = "SELECT x.`emp_sl_id` AS pr_num FROM `hr_bonus_emp_list` x JOIN `hr_bonus_request` y ON x.`ebr_id`=y.`id` WHERE y.`org_id`='$orga_id' AND y.`b_status`='1' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` fpe WHERE fpe.preqnum = x.emp_sl_id AND fpe.`pay_approval_stat` NOT IN ('3','6') AND fpe.trnscto='$trans_to' )";
    $sql = "SELECT x.`emp_sl_id` AS pr_num, x.emp_id, x.bns_amt AS total_amount FROM `hr_bonus_emp_list` x JOIN `hr_bonus_request` y ON x.`ebr_id`=y.`id` WHERE y.`org_id`='$orga_id' AND y.`b_status`='1' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` fpe WHERE fpe.preqnum = x.emp_sl_id AND fpe.`pay_approval_stat` NOT IN ('3','6')) AND x.`emp_sl_id` IS NOT NULL ";
    $result = mysqli_query($con, $sql);
    $response = [];
    while ($row = mysqli_fetch_object($result)) {  
        
         //25-11-2026 rani 
        $reqForName = getAllemployeedetails($con, $row->emp_id,1);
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

