<?php
 
require_once('../../config.php');


$filename = 'final.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","Transaction Date","PR No","Payee Name","Account No", "Transaction Type","Deposits","Withdrawals","Running Balance");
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
    $dates .="  AND DATE(y.`transac_dt`) BETWEEN '$date1' AND '$date2' ";
}else if($date1){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $dates .="  AND DATE(y.`transac_dt`) = '$date1' ";
}else if($date2){
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(y.`transac_dt`) = '$date2' ";
}else{
    $dates = "";
}

$search .= " AND  (y.`transac_amt` LIKE '%$altbsurch%'  OR y.`transac_type` LIKE '%$altbsurch%' OR y.`payee_name` LIKE '%$altbsurch%' OR y.`transac_dt` LIKE '%$altbsurch%' OR y.`account_num` LIKE '%$altbsurch%') ";
$search2 .= " AND  y.`payee_name` LIKE '%$payee_name%'  AND y.`account_num` LIKE '%$account_num%' AND  y.`transac_type` LIKE '%$transac_type%' ";
// CONDITION
//for normal


   $result = mysqli_query($con, "SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* , b.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z,`fin_bankaccount` b WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='2' AND z.`status`='1' AND z.`bnkacc_id`='$id' AND b.`id`='$id'  $search $search2 $dates ORDER BY y.`transac_dt` ASC");   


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
        $amt = "RS " . $fetch->transac_amt;
        $amt2 = "RS " . "0.00";
    } else {
        $amt = "RS " . "0.00";
        $amt2 = "RS " . $fetch->transac_amt;
    }
    if ($fetch->transac_type == "Credit") {
        $open_bal = $fetch->accamount;

        $curr_amt = $open_bal + $fetch->transac_amt; 
        $open_bal = number_format($curr_amt,2); 
        
        }
        else {
        $open_bal = $fetch->accamount;
        $curr_amt = $open_bal - $fetch->transac_amt; 
        $open_bal = number_format($curr_amt,2); 
        
    }

    $data = array($i,$tdt,$prnum,$pynm,$accnum,$trtype,$amt,$amt2,$open_bal);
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
