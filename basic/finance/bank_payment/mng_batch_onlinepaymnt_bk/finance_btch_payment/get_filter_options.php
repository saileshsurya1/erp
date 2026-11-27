<?php
 require_once('../../../../auth.php'); 
    require_once('../../../../config.php'); 

$action = $_POST['action'];
$req_nos = '<option value="">Select Request No.</option>';
$amounts = '<option value="">Select Request Amount</option>';

$query = "";

//=================== Query selection logic based on Tab
if (in_array($action, ['sup', 'vend', 'trans', 'othr'])) {
    $request_for = '';
    if($action == 'sup') $request_for = 'Supplier';
    if($action == 'vend') $request_for = 'Vendor';
    if($action == 'trans') $request_for = 'Transporter';
    if($action == 'othr') $request_for = 'Others';
    
    $query = "SELECT DISTINCT z.`pr_num`, z.`payreq_amt` FROM fin_payment_request x JOIN fin_all_pay_request z ON x.id = z.pay_request_id WHERE x.status = '1' AND z.payreq_status = '1' 
        AND z.payment_status = '0' AND z.bank_payment_sts = '0' AND z.payreq_dt >= '2025-01-01' AND z.request_for = '$request_for' AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num)";

} else if ($action == 'supTra') {
    $query = "SELECT DISTINCT z.`pr_num`, z.`payreq_amt` FROM `fin_payment_request` x JOIN fin_all_pay_request z ON x.id = z.pay_request_id WHERE x.status = '1'  AND z.payreq_status = '1'  AND z.payment_status = '2' AND z.payreq_dt >= '2025-01-01' AND z.request_for = 'Supplier' AND  EXISTS ( SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num ) AND z.pay_request_id IN ('17290','17291','17279')";

} else if ($action == 'optr') {
    $query = "SELECT DISTINCT u.rqstno AS pr_num, u.rqst_amount AS payreq_amt FROM `prj_optr_payrqst` u 
            LEFT JOIN `fin_payment_request` t ON t.id = u.pay_request_id 
            LEFT JOIN `fin_all_pay_request` z ON t.id = z.pay_request_id 
            LEFT JOIN `prj_optr_master` optr ON u.operatorid = optr.operatorid 
            WHERE u.payment_status = '0' AND z.payreq_status = '1' AND u.opr_bank_payment_sts = '0' AND z.payreq_dt > '2025-01-01' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rqstno)";
}else if ($action == 'ren') {
    $query ="SELECT u.rnt_rqst_num AS pr_num, u.rate AS payreq_amt FROM `fin_payment_request_rent_details` u
            LEFT JOIN `fin_payment_request_rent` t ON t.id = u.last_rnt_req_id
            LEFT JOIN `fin_all_pay_request` z ON t.payreq_id = z.pay_request_id
            WHERE u.payment_status = '0' AND z.payreq_status = '1' AND u.rnt_bank_payment_sts = '0' AND z.payreq_dt > '2025-01-01' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` p WHERE p.preqnum = u.rnt_rqst_num )";
} 

if ($query != "") {
    $res = mysqli_query($con, $query);
    $temp_amounts = [];

    while ($row = mysqli_fetch_object($res)) {
        if (!empty($row->pr_num)) {
            $req_nos .= '<option value="'.$row->pr_num.'">'.$row->pr_num.'</option>';
        }
        if (!empty($row->payreq_amt) && !in_array($row->payreq_amt, $temp_amounts)) {
            $temp_amounts[] = $row->payreq_amt;
            $amounts .= '<option value="'.$row->payreq_amt.'">'.$row->payreq_amt.'</option>';
        }
    }
}

echo json_encode(['req_nos' => $req_nos, 'amounts' => $amounts]);
?>
