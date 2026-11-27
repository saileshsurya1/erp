<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');

$query = $_GET['query'];
// echo "query = ".$query;
// die();
$result = mysqli_query($con,$query);

function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $returnfld = "Not Available";

    $sqlqry = mysqli_query($con, "SELECT $scrchfld FROM $table WHERE $tblcndtion='$srchcndtn'");

    if ($sqlqry && mysqli_num_rows($sqlqry) > 0) {
        $fetchs = mysqli_fetch_object($sqlqry);

        if (!empty($fetchs->$scrchfld)) {
            $returnfld = $fetchs->$scrchfld;
        }
    }

    return $returnfld;
}

function showValue($value)
{
    if (!isset($value) || $value === null || trim((string)$value) === '') {
        return "Not Available";
    }
    return $value;
}


// ── Date format from settings ─────────────────────────────────────────────────
$sql       = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE code = 'df' LIMIT 1");
$drRes1    = mysqli_fetch_object($sql);
$dateFormat= ($drRes1 && !empty($drRes1->value)) ? $drRes1->value : 'd-m-Y';

// ── Build CSV in memory (no temp file needed) ─────────────────────────────────
$filename = 'All_Import_Report_' . date('d-m-Y') . '.csv';

$file = fopen('php://output', 'w');

// BOM for Excel UTF-8
// fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

// Headers
$column_headers = [
    "Sl No", "Payment Mode", "Transac Type", "Transaction Date", "Transaction Date (Word)",
    "PMT/Ref Number", "Assign Request Number", "Import Request Number",
    "Bank Account Name", "Bank Account Number(Upload)", "Transac For", "Transac Amount",
    "Payee Name", "Description", "Reference", "Is Assign", "Pending With",
    "Organization", "Bank Name", "Alias Name", "Account Description",
    "Preview ID", "Entry ID", "Banking Import ID", "Fin Bank ID"
];
fputcsv($file, $column_headers);

// ── Rows ──────────────────────────────────────────────────────────────────────
$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    // Bank details
    $bankdetails = mysqli_fetch_object(mysqli_query($con,
        "SELECT nickname, bnkname AS aliasname FROM fin_bank WHERE id = '{$fetch->bnkname}'"
    ));
    $banknamdtls = mysqli_fetch_object(mysqli_query($con,
        "SELECT bankname FROM fin_bankname WHERE id = '{$bankdetails->nickname}'"
    ));
    $createdtls = mysqli_fetch_object(mysqli_query($con,
        "SELECT fullname FROM mstr_emp WHERE id = '{$fetch->created_by}'"
    ));

    $preview_id = $fetch->preview_id;
    $uploadbankacc_id = getDtls($con, 'bnkacc_id', 'fin_statement_preview', 'id', $preview_id) ?: '';
    $uploadbankacc_name = getDtls($con, 'accntnum', 'fin_bankaccount', 'id', $uploadbankacc_id) ?: 'Not Available';

    // Assign status
    $assignstatus = "Not Found";
    $pendingwith  = "Not Found";

    if ($fetch->pay_approval_stat == '0' && $fetch->pr_num == '') {
        $assignstatus = "Pending For Assign";
        $pendingwith  = "Pending With Sasmita And Deepak";
    } elseif ($fetch->pay_approval_stat == '0' && $fetch->pr_num != '') {
        $assignstatus = "Auto Assigned";
        $pendingwith  = "Pending With Sasmita And Deepak";
    } elseif ($fetch->pay_approval_stat == '1') {
        $assignstatus = "Initial Assign Completed";
        $pendingwith  = "Pending With Babaji Gouda";
    } elseif ($fetch->pay_approval_stat == '2' && $fetch->pmt_no != '' && $fetch->sec_apprv != '') {
        $assignstatus = "Fully Assigned";
        $pendingwith  = "Confirmation Done by Babaji Gouda";
    } elseif ($fetch->pay_approval_stat == '3') {
        $assignstatus = "Reject";
        $pendingwith  = "Reject";
    }

    // Date format
    $timestamp        = strtotime($fetch->transac_dt);
    $formattedDate    = date($dateFormat, $timestamp);
    $formattedDateWrd = date('d-M-Y', $timestamp);

    $paymentmode = !empty($fetch->payment_mode) ? $fetch->payment_mode : 'Not Available';
    $pmtnumber   = !empty($fetch->pmt_no)       ? $fetch->pmt_no       : 'Not Available';
    $accntnum    = "'" . $fetch->accntnum . "'"; // apostrophe to prevent Excel number format

    $data = [
            $i,
            showValue($paymentmode),
            showValue($fetch->transac_type),
            showValue($formattedDate),
            showValue($formattedDateWrd),
            showValue($pmtnumber),
            showValue($fetch->entryreq),
            showValue($fetch->pr_num),
            showValue($fetch->accnm),
            showValue($uploadbankacc_name),
            showValue($fetch->trnscto),
            showValue($fetch->transac_amt),
            showValue($fetch->payee_name),
            showValue($fetch->dscrptn),
            showValue($fetch->reference),
            showValue($assignstatus),
            showValue($pendingwith),
            showValue($fetch->organisation),
            showValue($banknamdtls->bankname ?? null),
            showValue($bankdetails->aliasname ?? null),
            showValue($fetch->accdesc),
            showValue($fetch->preview_id),
            showValue($fetch->entryid),
            showValue($fetch->id),
            showValue($fetch->bankacc_id)
        ];

    fputcsv($file, $data);
    $i++;
}

fclose($file);
$csvContent = ob_get_clean();

// ── FIX: Correct headers for download ────────────────────────────────────────
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . strlen($csvContent));
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

echo $csvContent;
exit();

// ── Helper functions ──────────────────────────────────────────────────────────
function numToWordsRec($number)
{
    $words = [
        0=>'Zero',1=>'One',2=>'Two',3=>'Three',4=>'Four',5=>'Five',
        6=>'Six',7=>'Seven',8=>'Eight',9=>'Nine',10=>'Ten',
        11=>'Eleven',12=>'Twelve',13=>'Thirteen',14=>'Fourteen',15=>'Fifteen',
        16=>'Sixteen',17=>'Seventeen',18=>'Eighteen',19=>'Nineteen',20=>'Twenty',
        30=>'Thirty',40=>'Forty',50=>'Fifty',60=>'Sixty',70=>'Seventy',
        80=>'Eighty',90=>'Ninety'
    ];
    if ($number < 20)      return $words[$number];
    if ($number < 100)     return $words[10 * floor($number/10)] . ($number%10>0 ? ' '.$words[$number%10] : '');
    if ($number < 1000)    return $words[floor($number/100)] . ' Hundred' . ($number%100>0 ? ' '.numToWordsRec($number%100) : '');
    if ($number < 100000)  return numToWordsRec(floor($number/1000)) . ' Thousand' . ($number%1000>0 ? ' '.numToWordsRec($number%1000) : '');
    if ($number < 10000000)return numToWordsRec(floor($number/100000)) . ' Lakh' . ($number%100000>0 ? ' '.numToWordsRec($number%100000) : '');
    return numToWordsRec(floor($number/10000000)) . ' Crore' . ($number%10000000>0 ? ' '.numToWordsRec($number%10000000) : '');
}

function amountInWordsINR($amount)
{
    $parts  = explode('.', number_format($amount, 2, '.', ''));
    $rupees = numToWordsRec((int)$parts[0]) . ' Rupees';
    $paisa  = (int)$parts[1] > 0 ? ' and ' . numToWordsRec((int)$parts[1]) . ' Paisa' : '';
    return $rupees . $paisa;
}
