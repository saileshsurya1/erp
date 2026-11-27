<?php
require_once('../auth.php'); 
require_once('../config.php');

$filename = 'final.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","Payment Mode","Payment Under Organisation","Payment Under Bank Account Name","Transaction Date","PR No","Pmt Number","Payee Name","Account No", "Transaction Type","Deposits","Withdrawals","Running Balance");
fputcsv($file, $column_headers);

$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$payee_name = $_GET['payee_name'];
$account_num = $_GET['account_num'];
$pmt_no = $_GET['pmt_no'];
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

//$search .= " AND  (y.`transac_amt` LIKE '%$altbsurch%'  OR y.`transac_type` LIKE '%$altbsurch%' OR y.`payee_name` LIKE '%$altbsurch%' OR y.`transac_dt` LIKE '%$altbsurch%' OR y.`account_num` LIKE '%$altbsurch%') ";
$search2 .= " AND  y.`payee_name` LIKE '%$payee_name%'  AND y.`account_num` LIKE '%$account_num%' AND x.`pmt_no` LIKE '%$pmt_no%'AND  y.`transac_type` LIKE '%$transac_type%' "; 
// CONDITION
//for normal
//$result = mysqli_query($con, "SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* , b.* ,a.organisation, m.id AS empid, m.fullname FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z,`fin_bankaccount` b, `mstr_emp` m, `prj_organisation` a WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='2' AND z.`status`='1' AND z.`bnkacc_id`='$id' AND z.`orgnstn_id`=a.id AND z.`upload_by`= m.id  AND b.`id`='$id' $search2 $dates ORDER BY y.`transac_dt` ASC"); 
$result = mysqli_query($con, "SELECT x.pmt_no, x.bnkimprt_id, x.id AS payentid, x.preqnum,x.orgnsn_name, x.payment_mode, y.pr_num, y.id AS bnkimpid, y.transac_dt, y.account_num, y.transac_type, y.transac_amt, y.payee_name, x.trnscto, b.accamount ,b.accnm,q.organisation FROM fin_payment_entry x JOIN fin_banking_imports y ON x.bnkimprt_id = y.id JOIN fin_bankaccount b ON x.bankacc_id = b.id JOIN prj_organisation q ON x.orgnsn_name = q.id WHERE x.pay_approval_stat = '2' AND x.status = '1' AND x.bankacc_id = '$id' $search2 $dates ORDER BY y.`transac_dt` ASC");  

$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    $tdt = $fetch->transac_dt ? $fetch->transac_dt : "Not Given";
    $prnum = $fetch->pr_num ? $fetch->pr_num : "Not Given";
    $pmt_no = $fetch->pmt_no ? $fetch->pmt_no : "Not Given";
    $pynm = $fetch->payee_name ? $fetch->payee_name : "Not Given";
    $accnum = $fetch->accntnum ? "'". $fetch->accntnum ."'" : "Not Given";
    $trtype = $fetch->transac_type ? $fetch->transac_type : "Not Given";
    $accnm = $fetch->accnm ? $fetch->accnm : "Not Given";
    $payment_mode = $fetch->payment_mode ? $fetch->payment_mode : "Not Given";
    $organisation = $fetch->organisation ? $fetch->organisation : "Not Given";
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

    $data = array($i,$payment_mode,$organisation,$accnm,$tdt,$prnum,$pmt_no,$pynm,$accnum,$trtype,$amt,$amt2,$open_bal);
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
