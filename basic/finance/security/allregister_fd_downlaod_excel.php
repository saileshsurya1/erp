<?php
require_once('../../config.php');


$filename = 'allregister_fd.csv';
$file = fopen($filename, 'w');
// sailesh start 25-09-2026
$column_headers = array("Slno","Unique FD ID","Organisation","CIF No/ CRN No","FD No.","FD Amount","Available Principal","Amount In Words","Bank Ac","Bank Name","Bank IFSC","FD Date","FD Exp Date","Auto Renew","Days","Annual Rate Of Interest","Interest Credit Frequency","Maturity Amount","Lien","Raised By","Status","Final Approved Date","Final Approver Name","Used At");
// 25-09-2026 end
fputcsv($file, $column_headers);

$btnid = $_GET['btnid'];
$today = date("Y-m-d");
$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$fd_no = $_GET['fd_no'];
$accnt_no = $_GET['account_no'];
$emp_name =  $_GET['emp_name'];
$bank_nm = $_GET['bank_nm'];
$orgnisation =  $_GET['orgnisation'];
$altbsurch = $_GET['altbsurch'];

if($date1 != '' && $date2 != ''){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .=" AND CAST(x.`fd_date` AS DATE) >= '$date1' AND CAST(x.`fdexpr_date` AS DATE) <= '$date2' ";
}else if($date1){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $dates .="  AND DATE(x.`fd_date`) = '$date1' ";
}else if($date2){
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(x.`fdexpr_date`) = '$date2' ";
}else{
    $dates = "";
}

$search .= " AND  x.`fd_no` LIKE '%$fd_no%'  AND x.`accntno` LIKE '%$accnt_no%' AND x.`created_by` LIKE '%$emp_name%' AND x.`fd_banknm` LIKE '%$bank_nm%' AND x.`orgnist` LIKE '%$orgnisation%'  ";

$search_2 .= " AND  (x.`fd_no` LIKE '%$altbsurch%'  OR x.`accntno` LIKE '%$altbsurch%' OR x.`fd_banknm` LIKE '%$altbsurch%' OR x.`fdexpr_date` LIKE '%$altbsurch%' OR x.`fd_date` LIKE '%$altbsurch%' OR x.`fd_amt` LIKE '%$altbsurch%'  OR x.`fd_lien` LIKE '%$altbsurch%' OR p.`organisation` LIKE '%$altbsurch%' OR m.`fullname` LIKE '%$altbsurch%') ";

// sailesh start 25-09-2026
if($btnid == 'live' || $btnid == ''){    
    $status2="Live"; 

    $result = mysqli_query($con, "SELECT DISTINCT x.`id`,x.`unique_fd_id`,x.`orgnist`,x.`accntno`,x.`bank_ifsc`,x.`fd_banknm`,x.`ciforcrn_no`,x.`fd_no`,x.`fd_amt`,x.`remaingfd_amt`,x.`fd_date`,x.`fdexpr_date`,x.`fd_days`,x.`instcrdfq`,x.`fb_rateint`,x.`matr_amt`,x.`autornw_fd`,x.`fd_lien`,x.`fd_attch`,x.`created_by`,x.`status`,x.`stage_no`, p.id as pid, p.organisation as pname,m.fullname as mname FROM `fin_fddtls` x INNER JOIN prj_organisation as p on x.orgnist = p.id INNER JOIN mstr_emp m ON x.created_by = m.id LEFT JOIN fin_fd_transactions t ON x.id = t.parent_fd_id WHERE x.`id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') AND x.`status`='1' AND x.`is_renew`='0' AND x.`fdexpr_date` > NOW() AND x.`id` NOT IN (SELECT parent_fd_id FROM fin_fd_transactions WHERE is_partial = '0' AND status = 1) $search $dates $search_2 ORDER BY x.`id` DESC");   
}else if($btnid == 'expiry'){
    $status2="Expiry"; 

    $result = mysqli_query($con, "SELECT DISTINCT x.`id`,x.`unique_fd_id`,x.`orgnist`,x.`accntno`,x.`bank_ifsc`,x.`fd_banknm`,x.`ciforcrn_no`,x.`fd_no`,x.`fd_amt`,x.`remaingfd_amt`,x.`fd_date`,x.`fdexpr_date`,x.`fd_days`,x.`instcrdfq`,x.`fb_rateint`,x.`matr_amt`,x.`autornw_fd`,x.`fd_lien`,x.`fd_attch`,x.`created_by`,x.`status`,x.`stage_no`, p.id as pid, p.organisation as pname,m.fullname as mname FROM `fin_fddtls` x INNER JOIN prj_organisation as p on x.orgnist = p.id INNER JOIN mstr_emp m ON x.created_by = m.id LEFT JOIN fin_fd_transactions t ON x.id = t.parent_fd_id WHERE x.`id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') AND (x.`status`='1' or x.`status`='5' or x.`status`='9') AND x.`is_renew`='0' AND x.`fdexpr_date` <= NOW() AND (t.is_partial IS NULL OR t.is_partial != '0') AND x.`id` NOT IN (SELECT parent_fd_id FROM fin_fd_transactions WHERE is_partial = '0' AND status = 1) AND x.`status` NOT IN ('5', '9') $search $dates $search_2 ORDER BY x.`id` DESC");
}else if($btnid == 'closed'){
    $status2="Closed"; 
    $result = mysqli_query($con, "SELECT DISTINCT x.`id`,x.`unique_fd_id`,x.`orgnist`,x.`accntno`,x.`bank_ifsc`,x.`fd_banknm`,x.`ciforcrn_no`,x.`fd_no`,x.`fd_amt`,x.`remaingfd_amt`,x.`fd_date`,x.`fdexpr_date`,x.`fd_days`,x.`instcrdfq`,x.`fb_rateint`,x.`matr_amt`,x.`autornw_fd`,x.`fd_lien`,x.`fd_attch`,x.`created_by`,x.`status`,x.`stage_no`, p.id as pid, p.organisation as pname,m.fullname as mname FROM `fin_fddtls` x INNER JOIN prj_organisation as p on x.orgnist = p.id INNER JOIN mstr_emp m ON x.created_by = m.id LEFT JOIN fin_fd_transactions t ON x.id = t.parent_fd_id WHERE ((x.`status`='5' or x.`status`='9') OR (t.id IS NOT NULL AND t.is_partial = '0' AND t.status = 1)) AND x.`is_renew`='0' $search $dates $search_2 ORDER BY x.`id` DESC");
}
// 25-09-2026 end

$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    $exp_date = date('Y-m-d');
// sailesh start 25-09-2026
	if($fetch->fdexpr_date <= $exp_date && $fetch->status == '1' && $fetch->status != '5' && $fetch->status != '9'){
		$status = "Expired";
	}else if($fetch->status == '5'){
		$status = "Encashed";
	}else if($fetch->status == '9'){
		$status = "Cancel";
	}else if($fetch->status == '1' && $fetch->fdexpr_date > $exp_date){
		$status = "Live";
	}else{
		$status = "Closed";
	}
// 25-09-2026 end

    if($fetch->fd_days){
        $fddays = $fetch->fd_days;
    }else if($fetch->fd_months){
        $fddays = $fetch->fd_months;
    }
    

    $slno =  $i;

    $org = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnist' AND `status` = '1'");
    $fetorg= mysqli_fetch_object($org);
    if($fetorg != ""){
        $orgn_name = $fetorg->organisation;
        
    }else{
        $orgn_name = "NOT AVAILABLE";
    }
    $hstry_fd= mysqli_query($con, "SELECT  h.created_by as h_cby,h.created_on ,m.fullname as m_name FROM `fin_fd_enquiry_msgs` h INNER JOIN `mstr_emp` m ON h.`created_by` = m.`id`  WHERE h.`fd_id`='$fetch->id' AND h.`check_status`='1' ");
    $fd_hstry = mysqli_fetch_object($hstry_fd);
    if($fd_hstry != ''){
        $update_Date = $fd_hstry->created_on;
        $newDate = date("Y-m-d", strtotime($update_Date));
        $final_apr_name = $fd_hstry->m_name;
    }else{
        $newDate = "Not Available";
        $final_apr_name ="Not Available";
    }

    $used_fd= mysqli_query($con, "SELECT  u.type,u.security_no FROM `fin_fd_useddetail` u INNER JOIN `fin_fddtls` f ON u.`fd_id` = f.`id`  WHERE u.`fd_id`='$fetch->id' ");
    $demo = "";
    $total_usedfd = mysqli_num_rows($used_fd);
    if($total_usedfd > 0){
    while ($row = mysqli_fetch_assoc($used_fd)) {
        $used_at= $row["type"]; 
        $security= $row["security_no"]; 
         $demo .=$used_at.'-'.$security.',';
    }
    }else{
        $demo = "Not Used";
    }
    
    $fdcif = "'".$fetch->ciforcrn_no."'";
    $fdno = "'".$fetch->fd_no."'";
    $fdamt = $fetch->fd_amt;
// sailesh start 25-09-2026
    $tot_approved_deductions = 0;
    $tot_interest_to_bal = 0;
    $calc_qry = mysqli_query($con, "SELECT 
        SUM(requested_principal) as tot_approved, 
        SUM(CASE WHEN interest_adjustment = 'balance_amount' THEN interest_received ELSE 0 END) as tot_interest_to_bal 
        FROM fin_fd_transactions WHERE parent_fd_id = '$fetch->id' AND status = 1");
    if ($calc_row = mysqli_fetch_object($calc_qry)) {
        $tot_approved_deductions = floatval($calc_row->tot_approved);
        $tot_interest_to_bal = floatval($calc_row->tot_interest_to_bal);
    }
    $avail_amt = floatval($fetch->fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
    if (isset($fetch->remaingfd_amt) && $fetch->remaingfd_amt !== null && $fetch->remaingfd_amt !== '' && $fetch->remaingfd_amt != 0) {
        $avail_amt = floatval($fetch->remaingfd_amt);
    }
    $unique_code = !empty($fetch->unique_fd_id) ? $fetch->unique_fd_id : ('FD/' . $fetch->id);
// 25-09-2026 end
    $inr_words = amountInWordsINR($fetch->fd_amt);
    $amnt_word = $inr_words." Only /-";
    $fdacn = "'".$fetch->accntno."'";
    $fdbaknm = $fetch->fd_banknm;
    $fdifsc = "'" .$fetch->bank_ifsc . "'";
    $fddate = $fetch->fd_date;
    $fdexpdt = $fetch->fdexpr_date;
    $fdrenew = $fetch->autornw_fd;
    $days =   $fddays; 
    $fdintr = $fetch->fb_rateint;
    $fdcrfr = $fetch->instcrdfq;
    $mtramt = $fetch->matr_amt;
    $fdln = $fetch->fd_lien;
    $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
    $fetchemp = mysqli_fetch_object($sqlrby);
    $fdby = $fetchemp->fullname;
    $chst=$status;


    
// sailesh start 25-09-2026
  $data = array($slno,$unique_code,$orgn_name,$fdcif,$fdno,$fdamt,$avail_amt,$amnt_word,$fdacn,$fdbaknm,$fdifsc,$fddate,$fdexpdt,$fdrenew,$days,$fdintr,$fdcrfr,$mtramt,$fdln,$fdby,$chst,$newDate,$final_apr_name,$demo);
// 25-09-2026 end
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

?>