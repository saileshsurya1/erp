<?php
require_once('../../config.php');


$filename = 'allregister_dd.csv';
$file = fopen($filename, 'w');
$column_headers = array("Slno","Organisation","DD Date","DD Exp Date","DD No.","DD Amount","Amount In Words" ,"Beneficiary","Payable Branch","Bank Account No","Bank Name","Bank IFSC","CIF No/ CRN No","Purpose","Raised By","Status","Final Approved Date","Final Approver Name","Used At");
fputcsv($file, $column_headers);

$btnid = $_GET['btnid'];
$today = date("Y-m-d");
$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$dd_no = $_GET['dd_no'];
$accnt_no = $_GET['account_no'];
$emp_name =  $_GET['emp_name'];
$bank_nm = $_GET['bank_nm'];
$orgnisation =  $_GET['orgnisation'];
$altbsurch = $_GET['altbsurch'];

if($date1 != '' && $date2 != ''){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND CAST(x.`dd_date` AS DATE) >= '$date1' AND CAST(x.`ddexpr_date` AS DATE) <= '$date2' ";
                
}else if($date1){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $dates .="  AND DATE(x.`dd_date`) = '$date1' ";
}else if($date2){
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(x.`ddexpr_date`) = '$date2' ";
}else{
    $dates = "";
}

$search_2 .= " AND  (x.`dd_no` LIKE '%$altbsurch%'  OR x.`dd_accntno` LIKE '%$altbsurch%' OR x.`dd_banknm` LIKE '%$altbsurch%' OR x.`ddexpr_date` LIKE '%$altbsurch%' OR x.`dd_date` LIKE '%$altbsurch%' OR x.`dd_amt` LIKE '%$altbsurch%'  OR x.`benfry_dd` LIKE '%$altbsurch%' OR x.`pbranch_dd` LIKE '%$altbsurch%' OR p.`organisation` LIKE '%$altbsurch%' OR m.`fullname` LIKE '%$altbsurch%') ";

$search .= " AND  x.`dd_no` LIKE '%$dd_no%'  AND x.`dd_accntno` LIKE '%$accnt_no%' AND x.`created_by` LIKE '%$emp_name%' AND x.`dd_banknm` LIKE '%$bank_nm%' AND x.`orgns_dd` LIKE '%$orgnisation%'  ";

$tdatel= date('Y-m-d');
if($btnid == 'live' || $btnid == ''){    
    $status2="Live"; 
    $result = mysqli_query($con, "SELECT x.`id`,x.`orgns_dd`,x.`dd_date`,x.`ddexpr_date`,x.`dd_no`,x.`dd_amt`,x.`benfry_dd`,x.`pbranch_dd`,x.`dd_accntno`,x.`dd_banknm`,x.`dd_bnkifsc`,x.`dd_ciforcrno`,x.`purpose_dd`,x.`dd_attch`,x.`created_by`,x.`status`,x.`stage_no`, m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname FROM `fin_ddtls` x INNER JOIN mstr_emp as m on x.created_by = m.id INNER JOIN prj_organisation as p on x.orgns_dd = p.id  WHERE x.`status`='1'  AND x.`ddexpr_date` >= '$tdatel'  $search $dates $search_2  ORDER BY x.`id` DESC");   
}else if($btnid == 'closed'){
    $status2="Closed"; 
    $result = mysqli_query($con, "SELECT x.`id`,x.`orgns_dd`,x.`dd_date`,x.`ddexpr_date`,x.`dd_no`,x.`dd_amt`,x.`benfry_dd`,x.`pbranch_dd`,x.`dd_accntno`,x.`dd_banknm`,x.`dd_bnkifsc`,x.`dd_ciforcrno`,x.`purpose_dd`,x.`dd_attch`,x.`created_by`,x.`status`,x.`stage_no`, m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname FROM `fin_ddtls` x INNER JOIN mstr_emp as m on x.created_by = m.id INNER JOIN prj_organisation as p on x.orgns_dd = p.id WHERE ((x.`status`='1' and x.`ddexpr_date` < '$tdatel') or (x.`status`='5' or x.`status`='10' or x.`status`='11')) $search $dates $search_2  ORDER BY x.`id` DESC");
}


$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    if($fetch->status == 10){
        $status = "Cancel";
    } 
    else if($fetch->status == 5){ 
        $status = "Encashed";
    }else if($fetch->status == 2){
        $status = "Live";
    }

    $hstry_dd= mysqli_query($con, "SELECT  h.created_by as h_cby,h.created_on ,m.fullname as m_name FROM `fin_dd_enquiry_msgs` h INNER JOIN `mstr_emp` m ON h.`created_by` = m.`id`  WHERE h.`dd_id`='$fetch->id' AND h.`check_status`='1' ");
    $dd_hstry = mysqli_fetch_object($hstry_dd);
    if($dd_hstry != ''){
        $update_Date = $dd_hstry->created_on;
        $newDate = date("Y-m-d", strtotime($update_Date));
        $final_apr_name = $dd_hstry->m_name;
    }else{
        $newDate = "Not Available";
        $final_apr_name ="Not Available";
    }

    $used_dd= mysqli_query($con, "SELECT  u.secrettype , u.security_no FROM `fin_dd_useddetail` u  WHERE u.`dd_id`='$fetch->id' ");
    $demo = "";
    $total_used_dd = mysqli_num_rows($used_dd);
    if($total_used_dd > 0){
    while ($row = mysqli_fetch_assoc($used_dd)) {
        $used_at= $row["secrettype"]; 
        $security= $row["security_no"]; 
         $demo .=$used_at.'-'.$security.',';
    }
    }else{
        $demo = "Not used";
    }

    $slno =  $i;

    $org = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgns_dd'");
    $fetorg= mysqli_fetch_object($org);

    $ddorg = $fetorg->organisation;
    $dddate = $fetch->dd_date;
    $ddexpdt = $fetch->ddexpr_date;
    $ddno = "'".$fetch->dd_no."'";
    $ddamt = $fetch->dd_amt;
    $ddbnfcry = $fetch->benfry_dd ;
    $ddpaybrnch = $fetch->pbranch_dd ;
    $ddbaknm = $fetch->dd_banknm;
    $ddacn = "'".$fetch->dd_accntno."'";
    $ddifsc = "'".$fetch->dd_bnkifsc."'";
    $ddcif = "'".$fetch->dd_ciforcrno."'";
    $prps_dd = $fetch->purpose_dd;
    $inr_words = amountInWordsINR($fetch->dd_amt);
    $amnt_word = $inr_words." Only /-";

    $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
    $fetchemp = mysqli_fetch_object($sqlrby);
    $ddby = $fetchemp->fullname;
         
  
  
    
  $chst=$status2;
  $data = array($slno,$ddorg,$dddate,$ddexpdt,$ddno,$ddamt,$amnt_word,$ddbnfcry,$ddpaybrnch,$ddacn,$ddbaknm,$ddifsc,$ddcif,$prps_dd,$ddby,$chst,$newDate,$final_apr_name,$demo);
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

function numToWordsRec($number) {
    $words = array(
        0 => 'Zero', 1 => 'One', 2 => 'Two',
        3 => 'Three', 4 => 'Four', 5 => 'Five',
        6 => 'Six', 7 => 'Seven', 8 => 'Eight',
        9 => 'Nine', 10 => 'Ten', 11 => 'Eleven',
        12 => 'Twelve', 13 => 'Thirteen', 
        14 => 'Fourteen', 15 => 'Fifteen',
        16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
        19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
        40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
        70 => 'Seventy', 80 => 'Eighty',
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
  
function amountInWordsINR($amount) {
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
