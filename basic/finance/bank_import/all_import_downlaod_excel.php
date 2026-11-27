<?php
require_once('../../config.php');
$filename = 'all_import_downlaod_excel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Slno", "Payment Mode", "Transac Type", "Transaction Date", "Transaction Date", "PMT/Ref Number", "Assign Request Number", "Import Request Number", "Bank Account Name", "Bank Account Number", "Transac For", "Transac Amount", "Payee Name", "Description", "Reference", "Is Assign", "Pending With", "Organization", "Bank Name", "Alias Name", "Account Description", "Preview ID", "Entry ID", "Banking Import ID", "Fin Bank ID");
fputcsv($file, $column_headers);
$btnid = $_GET['btnid'];
$today = date("Y-m-d");
$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$req_no = $_GET['req_no'];
$accnt_no = $_GET['account_no'];
$tranc_type =  $_GET['tranc_type'];
$payee_nm = $_GET['payee_nm'];
$reference = $_GET['reference'];
$orgnisation =  $_GET['orgnisation'];
$altbsurch = $_GET['altbsurch'];

if ($date1 != '' && $date2 != '') {
  $date1 = date("Y-m-d", strtotime($_GET['from_date']));
  $date2 = date("Y-m-d", strtotime($_GET['to_date']));
  $dates .= " AND CAST(x.`transac_dt` AS DATE) >= '$date1' AND CAST(x.`transac_dt` AS DATE) <= '$date2' ";
} else if ($date1) {
  $date1 = date("Y-m-d", strtotime($_GET['from_date']));
  $dates .= "  AND DATE(x.`transac_dt`) = '$date1' ";
} else if ($date2) {
  $date2 = date("Y-m-d", strtotime($_GET['to_date']));
  $dates .= "  AND DATE(x.`transac_dt`) = '$date2' ";
} else {
  $dates = "";
}

$search .= " AND  x.`pr_num` LIKE '%$req_no%'  AND z.`accntnum` LIKE '%$accnt_no%' AND x.`transac_type` LIKE '%$tranc_type%' AND y.`orgnsn_name` LIKE '%$orgnisation%' AND x.`payee_name` LIKE '%$payee_nm%' AND x.`reference` LIKE '%$reference%'  ";

$search_2 .= " AND  (x.`pr_num` LIKE '%$altbsurch%'  OR x.`transac_type` LIKE '%$altbsurch%' OR x.`payee_name` LIKE '%$altbsurch%' OR x.`reference` LIKE '%$altbsurch%' OR z.`accntnum` LIKE '%$altbsurch%' OR q.`organisation` LIKE '%$altbsurch%' OR z.`accnm` LIKE '%$altbsurch%' OR x.`transac_dt` LIKE '%$altbsurch%' ) ";

if ($btnid == 'live' || $btnid == '') {

  //$result = mysqli_query($con, "SELECT x.*,y.*,z.*,q.`organisation` FROM fin_banking_imports x JOIN fin_payment_entry y ON x.id = y.bnkimprt_id JOIN fin_bankaccount z ON z.id = y.bankacc_id JOIN prj_organisation q ON q.id = y.orgnsn_name $search $dates $search_2 ORDER BY x.`id` DESC");
  $result = mysqli_query($con, "SELECT x.*,y.id AS entryid,  y.pmt_no,y.pay_approval_stat,y.trnscto,y.bankacc_id,y.sec_apprv,y.payment_mode,y.preqnum AS entryreq,q.organisation,  z.accnm,z.accntnum,z.bnkname,z.accdesc FROM fin_banking_imports x INNER JOIN fin_payment_entry y ON x.id = y.bnkimprt_id INNER JOIN fin_bankaccount z ON z.id = y.bankacc_id INNER JOIN prj_organisation q ON q.id = y.orgnsn_name $search $dates $search_2");
}
$total_results = mysqli_num_rows($result);
if ($total_results == 0) // Set For Record Not Found
{
  $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
  $bankdetails = mysqli_query($con, "SELECT `nickname`,`bnkname` As aliasname from `fin_bank` where id ='" . $fetch->bnkname . "'");
  $bankdtls = mysqli_fetch_object($bankdetails);
  $banknamdetails = mysqli_query($con, "SELECT `bankname` from `fin_bankname` where id ='" . $bankdtls->nickname . "'");
  $banknamdtls = mysqli_fetch_object($banknamdetails);
  $createdetails = mysqli_query($con, "SELECT `fullname` from `mstr_emp` where id ='" . $fetch->created_by . "'");
  $createdtls = mysqli_fetch_object($createdetails);
  if ($fetch->pay_approval_stat == 0) {
    $status = "Initial Stage";
  } elseif ($fetch->pay_approval_stat == 1) {
    $status = "Confirmation Stage";
  } elseif ($fetch->pay_approval_stat == 2) {
    $status = "Final Stage";
  } elseif ($fetch->pay_approval_stat == 3) {
    $status = "Reject";
  } else {
    $status = "Not Found";
  }
  $slno =  $i;
  $preview_id = $fetch->preview_id;
  $organisation = $fetch->organisation;
  $trnscto = $fetch->trnscto;
  $pr_num = $fetch->pr_num;
  $accnm = $fetch->accnm;
  $bankname = $banknamdtls->bankname;
  $aliasname = $bankdtls->aliasname;
  $accntnum = "'" . $fetch->accntnum . "'";
  $transac_dt = $fetch->transac_dt;
  $transac_type = $fetch->transac_type;
  $transac_amt = $fetch->transac_amt;
  $inr_words = amountInWordsINR($fetch->transac_amt);
  $amnt_word = $inr_words . " Only /-";
  $payee_nm = $fetch->payee_name;
  $dscrptn = $fetch->dscrptn;
  $reference = $fetch->reference;
  $accamount = $fetch->accamount;
  $update_amt = $fetch->update_amt;
  $accdesc = $fetch->accdesc;
  $fullname = $createdtls->fullname;
  $cdt = $fetch->created_on;
  $entryreq = $fetch->entryreq;
  if ($fetch->pay_approval_stat == '0' && $fetch->pr_num == '') {
    $status = "Initial Stage";
    $assignstatus = "Pending For Assign";
    $pendingwith = "Pending With Sasmita And Deepak";
    $color = 'Red';
  } elseif ($fetch->pay_approval_stat == '0' && $fetch->pr_num != '') {
    $assignstatus = "Auto Assiged";
    $pendingwith = "Pending With Sasmita And Deepak";
    $color = 'Red';
  } elseif ($fetch->pay_approval_stat == '1') {
    $assignstatus = "Initial Assign Completed";
    $pendingwith = "Pending With Babaji Gouda";
    $color = 'blue';
  } elseif ($fetch->pay_approval_stat == '2' && $fetch->pmt_no != '' && $fetch->sec_apprv != '') {
    $pendingwith = "Confirmation Done by Babaji Gouda";
    $assignstatus = "Fully Assigned";
    $color = 'green';
  } elseif ($fetch->pay_approval_stat == '3') {
    $pendingwith = "Reject";
    $assignstatus = "Reject";
    $color = 'Organge';
  } else {
    $assignstatus = "Not Found";
    $pendingwith = "Not Found";
  }
  $entryid = $fetch->entryid;
  $idd = $fetch->id;
  $bankacc_id = $fetch->bankacc_id;
  $paymentmode = !empty($fetch->payment_mode) ? $fetch->payment_mode : 'Not Available';
  $pmtnumber = !empty($fetch->pmt_no) ? $fetch->pmt_no : 'Not Available';


  $sql = mysqli_query($con, "SELECT value FROM `site_setting_tbl` WHERE code = 'df'");
  $drRes1 = mysqli_fetch_object($sql);
  $dateFromat = 'd-m-Y';
  if ($drRes1 && !empty($drRes1->value)) {
    $dateFromat = $drRes1->value;
  }
  $timestamp = strtotime($transac_dt);
  $formattedDate = date($dateFromat, $timestamp);
  $formattedDateWrd = date('d-M-Y', $timestamp);

  $data = array($slno, $paymentmode, $transac_type, $formattedDate,$formattedDateWrd, $pmtnumber, $entryreq, $pr_num, $accnm, $accntnum, $trnscto, $transac_amt, $payee_nm, $dscrptn, $reference, $assignstatus, $pendingwith, $organisation, $bankname, $aliasname, $accdesc, $preview_id, $entryid, $idd, $bankacc_id);
  fputcsv($file, $data);
  $i++;
}

fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);

// deleting file
unlink($filename);
exit();

//}
function numToWordsRec($number)
{
  $words = array(
    0 => 'Zero',
    1 => 'One',
    2 => 'Two',
    3 => 'Three',
    4 => 'Four',
    5 => 'Five',
    6 => 'Six',
    7 => 'Seven',
    8 => 'Eight',
    9 => 'Nine',
    10 => 'Ten',
    11 => 'Eleven',
    12 => 'Twelve',
    13 => 'Thirteen',
    14 => 'Fourteen',
    15 => 'Fifteen',
    16 => 'Sixteen',
    17 => 'Seventeen',
    18 => 'Eighteen',
    19 => 'Nineteen',
    20 => 'Twenty',
    30 => 'Thirty',
    40 => 'Forty',
    50 => 'Fifty',
    60 => 'Sixty',
    70 => 'Seventy',
    80 => 'Eighty',
    90 => 'Ninety'
  );

  if ($number < 20) {
    return $words[$number];
  }

  if ($number < 100) {
    return $words[10 * floor($number / 10)] .
      ($number % 10 > 0 ? ' ' . $words[$number % 10] : '');
  }

  if ($number < 1000) {
    return $words[floor($number / 100)] . ' Hundred'
      . ($number % 100 > 0 ? ' ' . numToWordsRec($number % 100) : '');
  }

  if ($number < 100000) { // Less than 1 lakh
    return numToWordsRec(floor($number / 1000)) .
      ' Thousand' . ($number % 1000 > 0 ? ' ' . numToWordsRec($number % 1000) : '');
  }

  if ($number < 10000000) { // Less than 1 crore
    return numToWordsRec(floor($number / 100000)) .
      ' Lakh' . ($number % 100000 > 0 ? ' ' . numToWordsRec($number % 100000) : '');
  }

  return numToWordsRec(floor($number / 10000000)) .
    ' Crore' . ($number % 10000000 > 0 ? ' ' . numToWordsRec($number % 10000000) : '');
}

function amountInWordsINR($amount)
{
  $amount_parts = explode('.', number_format($amount, 2, '.', ''));
  $rupees = (int)$amount_parts[0];
  $paisa = (int)$amount_parts[1];

  $rupees_part = numToWordsRec($rupees) . ' Rupees';
  $paisa_part = '';

  if ($paisa > 0) {
    $paisa_part = ' and ' . numToWordsRec($paisa) . ' Paisa';
  }

  return $rupees_part . $paisa_part;
}
