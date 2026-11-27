<?php
require_once('../../../config.php');
include('repayment_functions.php');
header('Content-Type: application/json');

if (!isset($_POST['request_no']) || !isset($_POST['request_for'])) {
    echo json_encode(['error' => 'Missing parameters']);
    exit;
}

$request_no = mysqli_real_escape_string($con, $_POST['request_no']);
$request_for = mysqli_real_escape_string($con, $_POST['request_for']);

// Define party type to table/column map
$creditorMapping = [
    'Supplier'    => ['table' => 'prj_supplier',   'column' => 'supplier_name'],
    'Vendor'      => ['table' => 'prj_vendor',     'column' => 'vendor_name'],
    'Transporter' => ['table' => 'prj_transport',  'column' => 'transport_name'],
    'Others'      => ['table' => 'prj_creditor',   'column' => 'companynm'],
    'Rent'        => ['table' => 'prj_creditor',   'column' => 'companynm'],
    'GST'         => ['table' => 'prj_creditor',   'column' => 'companynm'],
    'Withdraw'    => ['table' => 'prj_creditor',   'column' => 'companynm'],
    'Collection'  => ['table' => 'prj_creditor',   'column' => 'companynm'],
    'Operator'    => ['table' => 'prj_creditor',   'column' => 'companynm'],
    'Charity'     => ['table' => 'prj_creditor',   'column' => 'companynm']
];

if (!array_key_exists($request_for, $creditorMapping)) {
    echo json_encode(['error' => 'Invalid request_for value']);
    exit;
}

$creditorTable = $creditorMapping[$request_for]['table'];
$creditorColumn = $creditorMapping[$request_for]['column'];

$query = "SELECT a.*, a.id AS ordr_pmnt_id, a.payreq_dt, a.payreq_amt, c.fullname AS reqst_to, c.id AS reqst_to_id, d.`id` as payEntid, e.transac_dt AS assign_dt, e.transac_amt AS assign_amnt, f.accnm AS bnk_accntnm, f.id AS bnk_accntnm_id, h.pname AS prjct_name, h.id AS project_id, i.spname AS sprjct_name, i.id AS subproject_id, cred.$creditorColumn AS creditr_nm, cred.id AS creditr_nm_Id, o.organisation AS org_name, o.id AS orgn_id FROM fin_all_pay_request a LEFT JOIN fin_payment_entry d ON a.pr_num = d.preqnum LEFT JOIN fin_banking_imports e ON d.bnkimprt_id = e.id LEFT JOIN fin_bankaccount f ON d.bankacc_id = f.id LEFT JOIN mstr_emp c ON c.id = a.payreq_by_id LEFT JOIN $creditorTable cred ON cred.id = a.party_name LEFT JOIN prj_project h ON h.id = a.project_id LEFT JOIN prj_subproject i ON i.id = a.sub_prj LEFT JOIN prj_organisation o ON o.id = a.organisation_id WHERE d.`id` = '$request_no' AND a.`request_for` = '$request_for' LIMIT 1";

$result = mysqli_query($con, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode(['error' => 'No data found for selected request']);
    exit;
}
$row = mysqli_fetch_assoc($result);

// Convert amount to words
$p_amount = preg_replace("/[^0-9.]/", "", $row['payreq_amt']);
$amountinwords = convertToIndianCurrency((float)$p_amount);
$reqst_amnt_wrds = '₹' . $row['payreq_amt'] . ' (' . $amountinwords . ' Only /-)';

$a_amount = preg_replace("/[^0-9.]/", "", $row['assign_amnt']);
$amountinwords = convertToIndianCurrency((float)$a_amount);
$assign_amnt_wrds = '₹' . $row['assign_amnt'] . ' (' . $amountinwords . ' Only /-)';

$response = [
    'reqst_to'        => isset($row['reqst_to'])        ? $row['reqst_to']        : 'Not Available',
    'reqst_to_id'     => isset($row['reqst_to_id'])     ? $row['reqst_to_id']     : 0,
    'reqst_amnt_wrds' => isset($reqst_amnt_wrds)        ? $reqst_amnt_wrds        : 'Not Available',
    'project_id'      => isset($row['project_id'])      ? $row['project_id']      : 0,
    'prjct_name'      => isset($row['prjct_name'])      ? $row['prjct_name']      : 'Not Available',
    'subproject_id'   => isset($row['subproject_id'])   ? $row['subproject_id']   : 0,
    'sprjct_name'     => isset($row['sprjct_name'])     ? $row['sprjct_name']     : 'Not Available',
    'orgn_id'         => isset($row['orgn_id'])         ? $row['orgn_id']         : 0,
    'org_name'        => isset($row['org_name'])        ? $row['org_name']        : 'Not Available',
    'ordr_pmnt_id'    => isset($row['ordr_pmnt_id'])    ? $row['ordr_pmnt_id']    : 0,
    'order_num'       => isset($row['order_num'])       ? $row['order_num']       : 'Not Available',
    'payreq_dt'       => isset($row['payreq_dt'])       ? $row['payreq_dt']       : 'Not Available',
    'creditr_nm'      => isset($row['creditr_nm'])      ? $row['creditr_nm']      : 'Not Available',
    'creditr_nm_Id'   => isset($row['creditr_nm_Id'])   ? $row['creditr_nm_Id']   : 0,
    'payreq_amt'      => isset($row['payreq_amt'])      ? $row['payreq_amt']      : 'Not Available',
    'assign_dt'       => isset($row['assign_dt'])       ? $row['assign_dt']       : 'Not Available',
    'assign_amnt'     => isset($row['assign_amnt'])     ? $row['assign_amnt']     : 'Not Available',
    'assign_amnt_wrds' => isset($assign_amnt_wrds)       ? $assign_amnt_wrds       : 'Not Available',
    'bnk_accntnm'     => isset($row['bnk_accntnm'])     ? $row['bnk_accntnm']     : 'Not Available',
    'bnk_accntnm_id'  => isset($row['bnk_accntnm_id'])  ? $row['bnk_accntnm_id']  : 0
];

echo json_encode($response);
mysqli_close($con);
