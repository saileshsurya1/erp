<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

$filename = 'view_Payment_Reassign.csv';
$file = fopen($filename, 'w');

$column_headers = array("Request Date", "Employee Code", "Payment Request For", "Request Number", "Request To", "Request Amount", "Project Name", "Sub Project Name", "Organization Name", "Order Number", "Assign Date", "Bank Account Name", "Assign Amount", "Created By", "Created On", "Message");
fputcsv($file, $column_headers);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die('Invalid ID');
}

$sql = mysqli_query($con, "SELECT x.`id`, x.`created_on`, x.`emp_code`, x.`request_for`, x.`request_no`, x.`reqst_amnt`, x.`assgn_dt`, x.`assgn_amnt`, x.`message`, x.`prjct_id`, x.`sbprjct_id`, x.`org_id`, x.`stage_no`, x.`approve_status`, x.`request_by`, a.`payreq_dt`, a.`payreq_amt`, a.`order_num`, c.`fullname`, d.`attachment`, f.`accnm`, h.`pname`, i.`spname`, s.`supplier_name`, v.`vendor_name`, t.`transport_name`, cr.`companynm`, o.`organisation` FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` AS s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` AS v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` AS t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` AS cr ON x.`reqst_prsn_id` = cr.`id` LEFT JOIN `fin_paymnt_reassgn_docs` AS d ON x.`id` = d.`pmnt_id` WHERE x.`id`= '$id' ORDER BY x.`id` DESC");
$fetch = mysqli_fetch_object($sql);

$dts = $fetch->created_on;
$datefomat = getdateformat($con); //D-M-Y
$dtsl = date($datefomat, strtotime($dts));
$dtntm = explode(" ", $dts);
if (!empty($dts)) {
    $rqst_dt =  $dtsl . " " . $dtntm[1];
} else {
    $rqst_dt = "Not Available";
}

$asndt = $fetch->assgn_dt;
if (!empty($dt) && $dt !== '0000-00-00') {
    $datefomat = getdateformat($con); // e.g., D-M-Y
    $assgndts = date($datefomat, strtotime($asndt));
} else {
    $assgndts = "Not Available";
}

$paydt = $fetch->payreq_dt;
if (!empty($paydt) && $paydt !== '0000-00-00') {
    $datefomat = getdateformat($con); // e.g., D-M-Y
    $payrqstdt = date($datefomat, strtotime($paydt));
} else {
    $payrqstdt = "Not Available";
}

if (!empty($fetch->request_for)) {
    if ($fetch->request_for == 'Supplier') {
        $pmnt_to = $fetch->supplier_name;
    } elseif ($fetch->request_for == 'Vendor') {
        $pmnt_to = $fetch->vendor_name;
    } elseif ($fetch->request_for == 'Transporter') {
        $pmnt_to = $fetch->transport_name;
    } else {
        $pmnt_to = $fetch->companynm;
    }
} else {
    $pmnt_to = "Not Available";
}
$amount = preg_replace("/[^0-9.]/", "", $fetch->reqst_amnt);
$amountinwords = convertToIndianCurrency((float)$amount);
$reqst_amnt_wrds = 'Rs' . $fetch->reqst_amnt . ' (' . $amountinwords . ' Only /-)';

$amount1 = preg_replace("/[^0-9.]/", "", $fetch->assgn_amnt);
$amountinwords1 = convertToIndianCurrency((float)$amount1);
$assgn_amnt_wrds = 'Rs' . $fetch->assgn_amnt . ' (' . $amountinwords1 . ' Only /-)';

if ($fetch) {
    $data = array($rqst_dt, $fetch->emp_code, $fetch->request_for, $fetch->request_no, $pmnt_to, $reqst_amnt_wrds, $fetch->pname, $fetch->spname, $fetch->organisation, $fetch->order_num, $assgndts, "=\"" . $fetch->accnm . "\"", $assgn_amnt_wrds, getAllemployeedetails($con, $fetch->request_by, true), $payrqstdt, $fetch->message);
    fputcsv($file, $data);
} else {
    die('No data found for the provided ID.');
}

fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: text/csv");
readfile($filename);
unlink($filename);
exit();
