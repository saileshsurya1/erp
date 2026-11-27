<?php
require_once('../../auth.php');
require_once('../../config.php');
include "funcation_gen_ledg.php";
$db = new Dbfunctions($con);

// Read filters sent by the Excel button
$action    = isset($_GET['action']) ? $_GET['action'] : '';
$cust_id   = isset($_GET['cust_id']) ? (int)$_GET['cust_id'] : 0;
$orgns     = isset($_GET['orgns']) ? (int)$_GET['orgns'] : 0;
$p_id      = isset($_GET['p_id']) ? (int)$_GET['p_id'] : 0;
$sp_id     = isset($_GET['sp_id']) ? (int)$_GET['sp_id'] : 0;
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$to_date   = isset($_GET['to_date']) ? $_GET['to_date'] : '';

$allowedCategories = array('Salary', 'Arrear', 'Bonus', 'Adjustment', 'FNF');
$category = (isset($_GET['category']) && in_array($_GET['category'], $allowedCategories, true))
    ? $_GET['category'] : '';

if ($action != 'showvgeneralledgerstmt') {
    die('Invalid export request.');
}


// Get all ledger rows using the same function as the report page
$ledgerRows = $db->getSalaryWagesLedger(
    $from_date,
    $to_date,
    $orgns,
    $p_id,
    $sp_id,
    $category,
    $cust_id
);

if (!is_array($ledgerRows)) {
    $ledgerRows = array();
}

// Clear any buffered output before sending CSV headers
if (ob_get_length()) {
    ob_end_clean();
}

$fileName = 'Salary_Wages_General_Ledger_' . date('Ymd_His') . '.csv';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $fileName . '"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');

// UTF-8 BOM helps Excel display Odia/Unicode text correctly
fwrite($output, "\xEF\xBB\xBF");

// Report heading and selected filters
fputcsv($output, array('SALARY & WAGES - GENERAL LEDGER'));
fputcsv($output, array('From Date', $from_date, 'To Date', $to_date));
fputcsv($output, array()); // blank row

// Column headings
fputcsv($output, array(
    'S/N',
    'Request Date',
    'Transaction Date',
    'Head',
    'Organisation',
    'Project',
    'Sub-project',
    'Particulars',
    'Reference No.',
    'Dr.',
    'Cr.',
    'Closing Balance'
));

$sl = 0;
$balance = 0;
$totalDr = 0;
$totalCr = 0;

foreach ($ledgerRows as $row) {
    $sl++;

    $dr = isset($row['dr']) ? (float)$row['dr'] : 0;
    $cr = isset($row['cr']) ? (float)$row['cr'] : 0;

    $balance += ($cr - $dr);
    $totalDr += $dr;
    $totalCr += $cr;

    $requestDate = '';
    if (!empty($row['date'])) {
        $requestDate = date('d-m-Y', strtotime($row['date']));
    }
    $transDate = '';
    if (!empty($row['transaction_date'])) {
        $transDate = date('d-m-Y', strtotime($row['transaction_date']));
    }else{
        $transDate = "NA";
    }

    fputcsv($output, array(
        $sl,
        $requestDate,
        $transDate,
        isset($row['head']) ? $row['head'] : '',
        isset($row['org']) ? $row['org'] : '',
        isset($row['prj']) ? $row['prj'] : '',
        isset($row['sprj']) ? $row['sprj'] : '',
        isset($row['particulars']) ? $row['particulars'] : '',
        isset($row['ref']) ? $row['ref'] : '',
        indianCurrency($dr),
        indianCurrency($cr),
        indianCurrency($balance)
    ));
}

// Total row
fputcsv($output, array());
fputcsv($output, array(
    '', '', '', '', '', '', '', '', 'TOTAL',
    number_format($totalDr, 2, '.', ''),
    number_format($totalCr, 2, '.', ''),
    number_format($balance, 2, '.', '')
));

