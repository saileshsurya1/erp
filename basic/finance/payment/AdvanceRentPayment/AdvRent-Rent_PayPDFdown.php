<?php
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Helper Functions ---

function shownamefromidAlt($con, $fieldname, $table, $where, $order = '', $limit = '')
{
    $clean_field = mysqli_real_escape_string($con, $fieldname);
    $qry = "SELECT $clean_field FROM $table WHERE $where $order $limit";
    $result = $con->query($qry);
    if ($result && $row = $result->fetch_assoc()) {
        return $row[$clean_field];
    }
    return '';
}


function formatIndianCurrencySP($amount, $style = '0')
{
    $amount = number_format((float)$amount, 2, '.', '');
    $parts = explode('.', $amount);
    $whole = $parts[0];
    $decimal = isset($parts[1]) ? '.' . $parts[1] : '.00';

    $lastThree = substr($whole, -3);
    $rest = substr($whole, 0, -3);
    if ($rest != '') {
        $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        $formatted = $rest . ',' . $lastThree;
    } else {
        $formatted = $lastThree;
    }
    return ($style == '1' ? '₹ ' : '') . $formatted . $decimal;
}

function AmountInWords($number)
{
    $decimal = round($number - ($no = floor($number)), 2) * 100;
    $hundred = null;
    $digits_length = strlen($no);
    $i = 0;
    $str = array();
    $words = array(
        0 => '',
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
    $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
    while ($i < $digits_length) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += ($divider == 10) ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str[] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural . ' ' . $hundred : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural . ' ' . $hundred;
        } else $str[] = null;
    }
    $Rupees = implode('', array_reverse($str));
    $paise = ($decimal > 0) ? "and " . ($words[$decimal / 10 * 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
    return ($Rupees ? $Rupees . 'Rupees ' : '') . $paise . " Only";
}

function DateFormate($date, $type = '0')
{
    if (empty($date) || $date == '0000-00-00') return 'Not Available';
    return date(($type == '1' ? 'd-m-Y h:i:s A' : 'd-m-Y'), strtotime($date));
}


$sessionid = $_SESSION['ERP_SESS_ID'];
$payreqId = isset($_GET['id']) ? mysqli_real_escape_string($con, $_GET['id']) : die("Access Denied");

$sql = "SELECT x.id as payreqId, x.reqbyid, x.payreqfor, x.created_on, y.id as allpayId, y.organisation_id, y.pr_num, y.payreq_amt, y.current_aprvl_stage, y.payreq_status, z.organisation, m.fullname 
        FROM `fin_payment_request` x 
        INNER JOIN fin_all_pay_request y ON (x.id = y.pay_request_id) 
        INNER JOIN prj_organisation z ON (y.organisation_id = z.id) 
        INNER JOIN mstr_emp m ON (m.id = x.reqbyid) 
        WHERE x.payreqfor IN ('Rent', 'Advance Rent') AND x.id = '$payreqId'";

$mainSql = mysqli_query($con, $sql);
$mainPayRow = mysqli_fetch_assoc($mainSql) ?: die("Data not found");

// Map variables
extract($mainPayRow);
$created_on_fmt = DateFormate($created_on, 1);
$rentPaydetlsArray = [];

if ($payreqfor == 'Advance Rent') {
    $url = "finance/payment/AdvanceRentPayment/pendingAdvanceRent_payRequest.php";
    $subQueryStr = "SELECT x.*, y.*, a.pname, b.spname, c.companynm, r.month  FROM `fin_payment_request_Advance_rent` x  INNER JOIN fin_payment_request_Advance_rentdtls y ON (x.id = y.AdvnceRentPay)  INNER JOIN prj_creditor c ON (c.id = x.rentVendor AND c.group_subtype='73')  INNER JOIN prj_project a ON (a.id = y.prjId)  INNER JOIN prj_subproject b ON (b.id = y.sprjId)  INNER JOIN rent_emi_details r ON (r.id = y.rentEmiDtlsId)  WHERE x.payreqid = '$payreqId'";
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
        $monthName = DateTime::createFromFormat('!m', $row['month'])->format('F');
        $row['monthName'] = $monthName;
        $row['balanceAmont'] = $row['TotalEmiAmount'] - ($row['paidAmount'] + $row['inpAmount']);
        $row['paytypeNm'] = ($row['paymentType'] == 1) ? 'Full' : 'Partial';
        $rentPaydetlsArray[] = $row;
    }
} else {
    $url = "finance/payapproval_rent.php";
}

$menuid = getMenuById($con, $url);
$CreatorDptId = getdeptid($con, $reqbyid);
$statusNM = ($payreq_status == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'payreqid', $payreqId, 'stage_remark', 'payreq_status');

// Approval Data
if ($payreq_status == 0 || $payreq_status == 2) {
    $group_idFrmHis = shownamefromidAlt($con, 'group_id', 'fin_payreq_aprvl_msg', "payreqid = '$payreqId'", ' ORDER BY id DESC', ' LIMIT 1');
    $data_status = payliststatuswith($con, $menuid, $current_aprvl_stage, $payreq_status, '', '', $CreatorDptId, $payreq_amt, $reqbyid, 'fin_payreq_aprvl_msg', 'payreqid', 'stat_msg_by', 'payreq_status', 'id', $payreqId, 'reqaprvstg', $organisation_id, 'group_id', $group_idFrmHis, 'fin_all_pay_request', 'payreq_status', 'current_aprvl_stage');
} else {
    $data_status = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $payreqId, $payreq_status, 'stat_msg_by', 'payreq_status');
}
$parallel_stageremark = getapprovalremark($con, $menuid, 'fin_payreq_aprvl_msg', $payreqId, $current_aprvl_stage, 'payreqid', 'reqaprvstg', 'payreq_status', $payreq_amt);


$mpdf = new mPDF('c', 'A4', 9, 'Arial', 10, 10, 25, 15, 5, 5, 'L');
$mpdf->SetHTMLHeader('<h2 align="center">' . htmlspecialchars($payreqfor) . 'Payment Request</h2>');
$mpdf->setFooter('Page {PAGENO}');
$mpdf->SetWatermarkImage("https://erpsurya.co.in/basic/settings/images/logo2.png"); // Ensure this path is correct
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;

ob_start();
?>
<style>
    table {
        width: 100%;
        border-collapse: collapse;
        font-family: sans-serif;
        font-size: 11px;
        margin-bottom: 15px;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 6px;
    }

    th {
        background-color: #e3e3e3;
        font-weight: bold;
    }

    .header-label {
        color: #d9534f;
        font-weight: bold;
    }

    .section-title {
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 8px;
        border-bottom: 2px solid #333;
        display: inline-block;
    }
</style>

<div class="section-title" style="margin-top:0px; padding-top:0px">Payment Request Summary</div>
<table>
    <tr>
        <td width="50%" valign="top">
            <span class="header-label">Request No:</span> <?php echo $pr_num; ?><br>
            <span class="header-label">Type:</span> <?php echo $payreqfor; ?><br>
            <span class="header-label">Amount:</span> <?php echo formatIndianCurrencySP($payreq_amt); ?><br>
            <span class="header-label">Organisation:</span> <?php echo $organisation; ?><br>
            <span><strong>Vendor:</strong></span> <?php echo $companynm; ?><br>
            <span><strong>Type:</strong></span> <?php echo $rentType; ?><br>
            <span><strong>Purpose:</strong></span> <?php echo $rentPurpose; ?><br>
            <span><strong>Year:</strong></span> <?php echo $paymentYear; ?>
        </td>
        <td width="50%" valign="top">
            <span class="header-label">Created On:</span> <?php echo $created_on_fmt; ?><br>
            <span class="header-label">Raised By:</span> <?php echo $fullname; ?><br>
            <span class="header-label">Status:</span> <?php echo $statusNM; ?><br>
            <span class="header-label">Current Stage:</span> <?php echo $data_status . ' / ' . $parallel_stageremark; ?>
        </td>
    </tr>
</table>

<?php if (!empty($rentPaydetlsArray)): ?>
    <div class="section-title">Rent Request Details</div>
    <table>
        <thead>
            <tr>
                <th>Sl.</th>
                <th>Rent Code</th>
                <th>Month</th>
                <th>Project</th>
                <th> Sub-Project</th>
                <th>EMI Amt</th>
                <th>Paid</th>
                <th>In-Proc</th>
                <th>Balance</th>
                <th>Req. Amt</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rentPaydetlsArray as $idx => $row): ?>
                <tr>
                    <td align="center"><?php echo $idx + 1; ?></td>
                    <td align="center"><?php echo $row['rentCode']; ?></td>
                    <td align="center"><?php echo $row['monthName']; ?></td>
                    <td align="center"><?php echo $row['pname']; ?></td>
                    <td align="center"> <?php echo  $row['spname']; ?></td>
                    <td align="right"><?php echo formatIndianCurrencySP($row['TotalEmiAmount']); ?></td>
                    <td align="right"><?php echo formatIndianCurrencySP($row['paidAmount']); ?></td>
                    <td align="right"><?php echo formatIndianCurrencySP($row['inpAmount']); ?></td>
                    <td align="right"><?php echo formatIndianCurrencySP($row['balanceAmont']); ?></td>
                    <td align="right" style="font-weight:bold; color:red;"><?php echo formatIndianCurrencySP($row['reqAmount']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="9" align="right">Total Amount:</th>
                <th align="right"><?php echo formatIndianCurrencySP($payreq_amt); ?></th>
            </tr>
            <tr>
                <td colspan="10" align="right"><i><?php echo AmountInWords($payreq_amt); ?></i></td>
            </tr>
        </tfoot>
    </table>
<?php endif; ?>

<div class="section-title">Approval History Trail</div>
<table>
    <thead>
        <tr>
            <th>Sl.</th>
            <th>Action By</th>
            <th>Remark</th>
            <th>Date</th>
            <th>IP Address</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 1;
        $revmapHisTrail = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x INNER JOIN `mstr_emp` y ON x.`stat_msg_by`=y.`id` WHERE x.`payreqid`='$payreqId' ORDER BY x.id ASC");
        while ($rowH = mysqli_fetch_object($revmapHisTrail)): ?>
            <tr>
                <td align="center"><?php echo $i++; ?></td>
                <td><?php echo $rowH->fullname; ?></td>
                <td><?php echo $rowH->reqaprvlmsg; ?></td>
                <td align="center"><?php echo DateFormate($rowH->created_on, 1); ?></td>
                <td align="center" style="font-size:8px;"><?php echo $rowH->ipaddress; ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output("Payment_Request_" . $pr_num . ".pdf", 'd');
exit();
