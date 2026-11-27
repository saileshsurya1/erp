<?php
require_once('../auth.php');
require_once('../config.php');
include_once('../approvalmatrixfunction.php');
require_once('ledger_commonfunction.php');

set_time_limit(0);

$prj_id   = isset($_REQUEST['p_id']) ? (int)$_REQUEST['p_id'] : 0;
$fromdate = $_REQUEST['from_dt'] ?? '';
$todate   = $_REQUEST['to_dt'] ?? '';
$ob       = isset($_REQUEST['ob']) ? trim($_REQUEST['ob']) : '';

$fromObj = DateTime::createFromFormat('Y-m-d', $fromdate);
$toObj   = DateTime::createFromFormat('Y-m-d', $todate);
if (!$fromObj || !$toObj) {
    http_response_code(400);
    die('Invalid request.');
}

//Get  project name 
$p = mysqli_fetch_object(mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prj_id'"));
$projectNm = $p->pname ?? '';

try {
    $rows = getPrjLedgerRows($con, $prj_id, $fromdate, $todate);
} catch (Exception $e) {
    http_response_code(500);
    die('Database Error: ' . $e->getMessage());
}

/** stop Excel from treating text as a formula (= + - @) */
function ledgerCsvSafe($v)
{
    $v = (string)$v;
    if ($v !== '' && in_array($v[0], ['=', '+', '-', '@'], true)) {
        return "'" . $v;
    }
    return $v;
}

// make sure nothing printed by includes ends up in the output
while (ob_get_level()) {
    ob_end_clean();
}

$safeName = preg_replace('/[^A-Za-z0-9_-]+/', '_', $projectNm);
$filename = 'Projectwise_Ledger_Report.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel reads it correctly

// report header
fputcsv($out, ['Project Wise Ledger Statement']);
fputcsv($out, ['Project', ledgerCsvSafe($projectNm)]);
fputcsv($out, ['Period', $fromObj->format('d-m-Y') . ' to ' . $toObj->format('d-m-Y')]);
if ($ob !== '') {
    fputcsv($out, ['Opening Balance', ledgerCsvSafe($ob)]);
}
fputcsv($out, []);

// column headings
fputcsv($out, [
    'Sl No.', 'PMT No.', 'Transaction Date', 'Organisation', 'Sub-Project',
    'Credit To', 'Head', 'Instrument No.', 'Dr.', 'Cr.', 'Closing Balance'
]);

$sl = 1;
$grandDebit = 0;
$grandCredit = 0;

foreach ($rows as $r) {
    $d = ledgerResolveRow($con, $r);

    $grandDebit  += $r->debitVal;
    $grandCredit += $r->creditVal;

    fputcsv($out, [
        $sl++,
        ledgerCsvSafe($r->pmt_no ?? ''),
        date('d-m-Y', strtotime($r->transac_dt)),
        ledgerCsvSafe($d['org_name']),
        ledgerCsvSafe($d['sub_project']),
        ledgerCsvSafe($d['credit_to']),
        ledgerCsvSafe($d['head']),
        ledgerCsvSafe($d['inst_no']),
        $r->debitVal,
        $r->creditVal,
        ledgerDrCr($r->runBal),
    ]);
}

if (count($rows) > 0) {
    fputcsv($out, ['', '', '', '', '', '', '', 'Grand Total', $grandDebit, $grandCredit, ledgerDrCr($grandCredit - $grandDebit)]);
} else {
    fputcsv($out, ['No Record Found']);
}

fclose($out);
exit;