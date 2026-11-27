<?php
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Helper Functions ---

function shownamefromidAlt($con, $fieldname, $table, $where, $order = '', $limit = '') {
    $clean_field = mysqli_real_escape_string($con, $fieldname);
    $qry = "SELECT $clean_field FROM $table WHERE $where $order $limit";
    $result = $con->query($qry);
    if ($result && $row = $result->fetch_assoc()) {
        return $row[$clean_field];
    }
    return '';
}

function AmountInWords($number) {
    $decimal = round($number - ($no = floor($number)), 2) * 100;
    $hundred = null;
    $digits_length = strlen($no);
    $i = 0;
    $str = array();
    $words = array(
        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
        10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen', 19 => 'Nineteen',
        20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
    );
    $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
    while ($i < $digits_length) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += ($divider == 10) ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str [] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural . ' ' . $hundred : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural . ' ' . $hundred;
        } else $str[] = null;
    }
    $Rupees = implode('', array_reverse($str));
    $paise = ($decimal > 0) ? "and " . ($words[floor($decimal / 10) * 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
    return ($Rupees ? $Rupees . 'Rupees ' : '') . $paise . " Only";
}

function DateFormate($date, $type = '0') {
    if (empty($date) || $date == '0000-00-00') return 'Not Available';
    return date(($type == '1' ? 'd-m-Y h:i:s A' : 'd-m-Y'), strtotime($date));
}

// 1. Setup CSV Headers
header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=Payment_Request_Full_Details.csv");
header("Pragma: no-cache");
header("Expires: 0");

$output = fopen("php://output", "w");

// 2. Data Fetching
$sessionid = $_SESSION['ERP_SESS_ID'];
$payreqId = isset($_GET['id']) ? mysqli_real_escape_string($con, $_GET['id']) : die("Access Denied");

$sql = "SELECT x.id as payreqId, x.reqbyid, x.payreqfor, x.created_on, y.id as allpayId, y.organisation_id, y.pr_num, y.payreq_amt, y.current_aprvl_stage, y.payreq_status, z.organisation, m.fullname 
        FROM `fin_payment_request` x 
        INNER JOIN fin_all_pay_request y ON (x.id = y.pay_request_id) 
        INNER JOIN prj_organisation z ON (y.organisation_id = z.id) 
        INNER JOIN mstr_emp m ON (m.id = x.reqbyid) 
        WHERE x.id = '$payreqId'";

$mainSql = mysqli_query($con, $sql);
$mainPayRow = mysqli_fetch_assoc($mainSql) ?: die("Data not found");
extract($mainPayRow);

// Fetch Advance Rent Sub-Details
$rentPaydetlsArray = [];
if ($payreqfor == 'Advance Rent') {
    $subQueryStr = "SELECT x.*, y.*, a.pname, b.spname, c.companynm, r.month 
                    FROM `fin_payment_request_Advance_rent` x 
                    INNER JOIN fin_payment_request_Advance_rentdtls y ON (x.id = y.AdvnceRentPay) 
                    INNER JOIN prj_creditor c ON (c.id = x.rentVendor AND c.group_subtype='73') 
                    INNER JOIN prj_project a ON (a.id = y.prjId) 
                    INNER JOIN prj_subproject b ON (b.id = y.sprjId) 
                    INNER JOIN rent_emi_details r ON (r.id = y.rentEmiDtlsId) 
                    WHERE x.payreqid = '$payreqId'";
    $subDtlsquery = mysqli_query($con, $subQueryStr);
    $isFirst = true;
    while ($row = mysqli_fetch_assoc($subDtlsquery)) {
        if ($isFirst) {
            $paymentYear = $row['paymentYear'];
            $rentType = $row['rentType'];
            $rentPurpose = $row['rentPurpose'];
            $companynm = $row['companynm'];
            $isFirst = false;
        }
        $row['monthName'] = DateTime::createFromFormat('!m', $row['month'])->format('F');
        $row['balanceAmont'] = $row['TotalEmiAmount'] - ($row['paidAmount'] + $row['inpAmount']);
        $rentPaydetlsArray[] = $row;
    }
}

// Approval Matrix Logic
$url = ($payreqfor == 'Advance Rent') ? "finance/payment/AdvanceRentPayment/pendingAdvanceRent_payRequest.php" : "finance/payapproval_rent.php";
$menuid = getMenuById($con, $url);
$CreatorDptId = getdeptid($con, $reqbyid);
$statusNM = ($payreq_status == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'payreqid', $payreqId, 'stage_remark', 'payreq_status');
$parallel_stageremark = getapprovalremark($con, $menuid, 'fin_payreq_aprvl_msg', $payreqId, $current_aprvl_stage, 'payreqid', 'reqaprvstg', 'payreq_status', $payreq_amt);

// 3. START WRITING SECTIONS TO CSV

// --- SECTION 1: BASIC SUMMARY ---
fputcsv($output, array("PAYMENT REQUEST SUMMARY"));
fputcsv($output, array("Request No:", $pr_num, "Raised By:", $fullname));
fputcsv($output, array("Type:", $payreqfor, "Created On:", DateFormate($created_on, 1)));
fputcsv($output, array("Amount:", $payreq_amt, "Status:", $statusNM));
fputcsv($output, array("Organisation:", $organisation, "Vendor:", $companynm));
fputcsv($output, array("Rent Year:", $paymentYear, "Rent Type:", $rentType));
fputcsv($output, array("")); // Spacer

// --- SECTION 2: RENT DETAILS ---
if (!empty($rentPaydetlsArray)) {
    fputcsv($output, array("RENT REQUEST DETAILS"));
    fputcsv($output, array("Sl.", "Rent Code", "EMI Code", "Month", "Project", "Sub-Project", "EMI Amt", "Paid Amt", "In-Process", "Balance", "Req. Amt"));
    foreach ($rentPaydetlsArray as $idx => $row) {
        fputcsv($output, array(
            $idx + 1,
            $row['rentCode'],
            $row['rentEmiCode'],
            $row['monthName'],
            $row['pname'],
            $row['spname'],
            $row['TotalEmiAmount'],
            $row['paidAmount'],
            $row['inpAmount'],
            $row['balanceAmont'],
            $row['reqAmount']
        ));
    }
    fputcsv($output, array("", "", "", "", "", "", "", "", "Total:", $payreq_amt));
    fputcsv($output, array("Amount in Words:", AmountInWords($payreq_amt)));
    fputcsv($output, array("")); // Spacer
}

// --- SECTION 3: APPROVAL HISTORY TRAIL (MATCHING YOUR PDF) ---
fputcsv($output, array("APPROVAL HISTORY TRAIL"));
fputcsv($output, array("Sl.", "Action By", "Message/Remark", "Date & Time", "IP Address"));

$revmapHisTrail = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x INNER JOIN `mstr_emp` y ON x.`stat_msg_by`=y.`id` WHERE x.`payreqid`='$payreqId' ORDER BY x.id ASC");
$k = 1;
while ($rowH = mysqli_fetch_object($revmapHisTrail)) {
    fputcsv($output, array(
        $k++,
        $rowH->fullname,
        strip_tags($rowH->reqaprvlmsg), // Using strip_tags to remove HTML
        DateFormate($rowH->created_on, 1),
        $rowH->ipaddress
    ));
}

fclose($output);
exit();
?>