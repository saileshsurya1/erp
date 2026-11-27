<?php

require_once('../../config.php');


$filename = 'pay_over_view_initial.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","Transaction Date","PR No","Payee Name","Account No", "Transaction Type","Deposits","Withdrawals");
fputcsv($file, $column_headers);

$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$payee_name = $_GET['payee_name'];
$account_num = $_GET['account_num'];
$transac_type =  $_GET['transac_type'];
$altbsurch = $_GET['altbsurch'];
$id = $_GET['bankaccid'];

if($date1 != '' && $date2 != ''){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(x.`transac_dt`) BETWEEN '$date1' AND '$date2' ";
}else if($date1){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $dates .="  AND DATE(x.`transac_dt`) = '$date1' ";
}else if($date2){
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(x.`transac_dt`) = '$date2' ";
}else{
    $dates = "";
}


$search .= " AND  (x.`transac_amt` LIKE '%$altbsurch%'  OR x.`transac_type` LIKE '%$altbsurch%' OR x.`payee_name` LIKE '%$altbsurch%' OR x.`transac_dt` LIKE '%$altbsurch%' OR x.`account_num` LIKE '%$altbsurch%') ";
$search2 .= " AND  x.`payee_name` LIKE '%$payee_name%'  AND x.`account_num` LIKE '%$account_num%' AND  x.`transac_type` LIKE '%$transac_type%' ";
// CONDITION
//for normal

   $result = mysqli_query($con, "SELECT x.*, x.id as paymntid, y.*, y.id as stmntid FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND y.`status`='1' AND y.`bnkacc_id`='$id' AND x.`is_pay_aprvd`='0' $dates $search $search2 ORDER BY x.`transac_dt` ASC");   


$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    $tdt = $fetch->transac_dt ? $fetch->transac_dt : "Not Given";
    $prnum = $fetch->pr_num ? $fetch->pr_num : "Not Given";
    $pynm = $fetch->payee_name ? $fetch->payee_name : "Not Given";
    $accnum = $fetch->account_num ? $fetch->account_num : "Not Given";
    $trtype = $fetch->transac_type ? $fetch->transac_type : "Not Given";
    if ($fetch->transac_type == "Credit") {
        $amt = $fetch->transac_amt;
        $amt2 =  "0.00";
    } else {
        $amt = "0.00";
        $amt2 = $fetch->transac_amt;
    }

    $data = array($i,$tdt,$prnum,$pynm,$accnum,$trtype,$amt,$amt2);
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
