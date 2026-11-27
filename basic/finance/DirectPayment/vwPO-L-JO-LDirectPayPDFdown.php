<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');


if (session_id() == "") {
    session_start();
}

function shownamefromidAlt($con, $fieldname, $table, $where)
{
    $qry = "SELECT $fieldname FROM $table WHERE $where ";
    $result = $con->query($qry);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $fieldname = $row[$fieldname];
        }
        return $fieldname;
    }
}
function formatIndianCurrencySP($amount, $style)
{
    $amount = number_format($amount, 2, '.', '');

    // Split into the whole number and decimal parts
    $parts = explode('.', $amount);
    $wholeNumber = $parts[0];
    $decimalPart = isset($parts[1]) ? '.' . $parts[1] : '';

    // Format the digits according to Indian grouping system
    $lastThreeDigits = substr($wholeNumber, -3);
    $remainingDigits = substr($wholeNumber, 0, -3);

    if ($remainingDigits != '') {
        $remainingDigits = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remainingDigits);
        $formattedAmount = $remainingDigits . ',' . $lastThreeDigits;
    } else {
        $formattedAmount = $lastThreeDigits;
    }
    if ($style == '1') {
        return '₹ ' . $formattedAmount . $decimalPart;
    } else {
        return $formattedAmount . $decimalPart;
    }
}

function AmountInWords($amount)
{
    $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;
    $amt_hundred = null;
    $count_length = strlen($num);
    $x = 0;
    $string = array();

    $change_words = array(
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

    $here_digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');

    while ($x < $count_length) {
        $get_divider = ($x == 2) ? 10 : 100;
        $amt_part = floor($num % $get_divider);   // ✅ renamed variable
        $num = floor($num / $get_divider);
        $x += ($get_divider == 10) ? 1 : 2;

        if ($amt_part) {
            $add_plural = (($counter = count($string)) && $amt_part > 9) ? 's' : null;
            $amt_hundred = ($counter == 1 && $string[0]) ? ' and ' : null;
            $string[] = ($amt_part < 21) ?
                $change_words[$amt_part] . ' ' . $here_digits[$counter] . $add_plural . ' ' . $amt_hundred
                : $change_words[floor($amt_part / 10) * 10] . ' ' . $change_words[$amt_part % 10] . ' ' . $here_digits[$counter] . $add_plural . ' ' . $amt_hundred;
        } else {
            $string[] = null;
        }
    }

    $implode_to_Rupees = implode('', array_reverse($string));

    // ✅ Paise conversion
    if ($amount_after_decimal > 0) {
        if ($amount_after_decimal < 21) {
            $get_paise = "And " . $change_words[$amount_after_decimal] . ' Paise';
        } else {
            $get_paise = "And " . $change_words[floor($amount_after_decimal / 10) * 10] . ' ' . $change_words[$amount_after_decimal % 10] . ' Paise';
        }
    } else {
        $get_paise = '';
    }

    return ($implode_to_Rupees ? trim($implode_to_Rupees) . ' Rupees ' : '') . $get_paise;
}


$sessionid = $_SESSION['ERP_SESS_ID'];

if (isset($_GET['id'])) {
    $directPayId = $_GET['id'];
} else {
    echo "<script>alert('Something Went Wrong please try after Some time or Contact Support Team !') history.back()</script>";
}


$vnqr = mysqli_query($con, " SELECT x.id AS DirectId, x.*, a.fullname, b.organisation, c.pname, d.spname FROM `fin_direct_payments` x INNER JOIN mstr_emp a ON (x.createdBy = a.id) INNER JOIN prj_organisation b ON (x.orgId = b.id) INNER JOIN prj_project c ON (x.prjid = c.id) INNER JOIN prj_subproject d ON (x.sprjid= d.id) WHERE x.id ='$directPayId'");

$fetchDirectPay = mysqli_fetch_object($vnqr);

$DirectId = $fetchDirectPay->DirectId;
$paymentType = $fetchDirectPay->paymentType;
$paymentType_code = $fetchDirectPay->paymentType_code;
$CrbyId = $fetchDirectPay->createdBy;
$createdDt = $fetchDirectPay->createdDt;
$reqNo = $fetchDirectPay->reqNo;
$orgId = $fetchDirectPay->orgId;
$prjId = $fetchDirectPay->prjId;
$sprjId = $fetchDirectPay->sprjId;
$attachment = $fetchDirectPay->attachment;
$paymentTypTo_no = $fetchDirectPay->paymentTypTo_no;  // PO number or JO NUmber

$paymentLdrHdId = $fetchDirectPay->paymentLdrHdId;  // it will know tthat prj_venodr, prj_supplier
$paymentLedgerTo = $fetchDirectPay->paymentLedgerTo;  // it will know tthat prj_venodr, prj_supplier
$paymentLedgerTo_no = $fetchDirectPay->paymentLedgerTo_no; // table id 

$reqAmount = $fetchDirectPay->reqAmount;
$status = $fetchDirectPay->status;
$stageNo = $fetchDirectPay->stageNo;

$fullname = $fetchDirectPay->fullname;
$organisation = $fetchDirectPay->organisation;
$pname = $fetchDirectPay->pname;
$spname = $fetchDirectPay->spname;
$CreatorDptId = getdeptid($con, $CrbyId);

$headName = shownamefromidAlt($con, 'subtypenm', 'fin_grouping_subtype', "id=$paymentLdrHdId");
$col_nm = shownamefromidAlt($con, 'col_nm', 'fin_grouping_subtype', "id=$paymentLdrHdId");
$partcularNm = shownamefromidAlt($con, "$col_nm", "$paymentLedgerTo", "id=$paymentLedgerTo_no");

if ($paymentType_code == '1' || $paymentType_code == '2') { // Not used this in feature may be reuired to use this 
    $paymentToNo = 'PO-' . $paymentTypTo_no;
} else if ($paymentType_code == '3' || $paymentType_code == '4') {
    $paymentToNo = 'JO-' . $paymentTypTo_no;
}

$url = "finance/DirectPayment/directPaylist.php";
$menuid = getMenuById($con, $url);
$deptid = getdeptid($con, $CrbyId);

$statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_direct_payments_his', 'directPayid', $DirectId, 'dynamicRemark', 'status');
if ($status == 0 || $status == 2) {
    $data =  payliststatuswith($con, $menuid, $stageNo, $status, $prjId, $sprjId, $CreatorDptId, $reqAmount, $CrbyId, 'fin_direct_payments_his', 'directPayid', 'createdBy', 'status', 'id', $DirectId, 'stageNo');
} else {
    $data = statuswithother($con, 'fin_direct_payments_his', 'directPayid', $DirectId, $status, 'createdBy', 'status');
}



// fetching part end hear

$mpdf = new mPDF('c', 'A4', 9, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader("<h2 align='center'> Direct " . $paymentType . " Payment Request </h2>");

$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
ob_start();

$url = "finance/supplierAll/Short_supply_supplier_entrylist.php";
$menuid = getMenuById($con, $url);
$SiteDateFrmt = getdateformat($con);
?>
<style>
    /* Updated CSS without variables */
    table {
        width: 100%;
    }

    th {
        background-color: #f9f9f9;
    }

    h2,
    h4 {
        color: darkred;
        padding: 2px;
    }

    h3 {
        padding: 2px;
    }



    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        border: 1px solid black;
        padding: 8px;
    }

    th {
        background-color: #d7d7d7;
    }
    
</style>

<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <h3 style="margin-bottom:8px;">Payment Request Details </h3>
            <table border="1" cellspacing="0" cellpadding="6" width="100%" style="border-collapse:collapse; font-size:12px;">
                <tr>
                    <td width="50%" valign="top" style="vertical-align:top;">
                        <strong>Payment Request No.:</strong> <?php echo $reqNo; ?><br>
                        <strong>Payment Type:</strong> <?php echo $paymentType; ?><br>
                        <strong>Request Amount:</strong> <?php echo formatIndianCurrencySP($reqAmount, ''); ?><br>
                        <strong>Request By:</strong> <?php echo $fullname; ?><br>
                        <strong>Created On:</strong> <?php echo date('d-m-Y h:i A', strtotime($createdDt)); ?><br>
                        <strong>Organisation Name:</strong> <?php echo $organisation; ?><br>

                    </td>
                    <td width="50%" valign="top" style="vertical-align:top;">
                        <strong>Project Name:</strong> <?php echo $pname; ?><br>
                        <strong>Sub-Project Name:</strong> <?php echo $spname; ?><br>
                        <strong>Head Name:</strong> <?php echo $headName; ?><br>
                        <strong style="color: red;">Payment To:</strong> <?php echo $partcularNm; ?><br>
                        <?php if ($paymentType_code == '5') {
                            $sqlDtls = mysqli_query($con, "SELECT y.fullname,x.pfr_comp_date FROM `fin_direct_payments_dtls` x INNER JOIN mstr_emp y ON(x.pfr_res_prsn = y.id) WHERE x.directPayid='$directPayId'");
                            $rowDtsl = mysqli_fetch_object($sqlDtls);
                            $responsiblePersion = $rowDtsl->fullname;
                            $pfr_comp_date = $rowDtsl->pfr_comp_date; ?>
                            <strong>Responsible Person:</strong> <?php echo $responsiblePersion; ?><br>
                            <strong>Transction Date:</strong> <?php echo date('d-m-Y', strtotime($pfr_comp_date)); ?><br>
                        <?php } ?>
                        <strong>Status:</strong> <?php echo $statusNM; ?><br>
                        <strong>Status Details:</strong> <?php echo $data; ?><br>
                    </td>
                </tr>
            </table>

            <h3 style="margin-top:15px;"> Payment Request Details Report</h3>

            <table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 11px; margin-top: 10px;">
                <?php if (in_array($paymentType_code, ['1', '2', '3', '4'])) { ?>
                    <thead>
                        <tr style="background:#333; color:#fff; text-align:center;">
                            <th>Sl.NO</th>
                            <th><?php echo $paymentType; ?> Number</th>
                            <th><?php echo $paymentType; ?> Cash Amount</th>
                            <th>In-process Amount</th>
                            <th>Paid Amount</th>
                            <th>Balance Amount</th>
                            <th>Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        $directPayDetilsQ = mysqli_query($con, "SELECT * FROM `fin_direct_payments_dtls` WHERE directPayid = '$DirectId'");
                        while ($row87 = mysqli_fetch_object($directPayDetilsQ)) {
                            $paymentTypTo_no_val = $row87->paymentTypTo_no_val;
                            $paymentTypTo_no_Inprocs = $row87->paymentTypTo_no_Inprocs;
                            $paymentTypTo_no_paid = $row87->paymentTypTo_no_paid;
                            $paymentTypTo_no_blnc = $row87->paymentTypTo_no_blnc;
                            $reqAmount = $row87->reqAmount; ?>
                            <tr>
                                <td style="text-align:center;"><?php echo $i; ?></td>
                                <td style="text-align:center;"><?php echo $paymentToNo; ?></td>
                                <td style="text-align:center;"><?php echo formatIndianCurrencySP($paymentTypTo_no_val, ''); ?></td>
                                <td style="text-align:center;"><?php echo formatIndianCurrencySP($paymentTypTo_no_Inprocs, ''); ?></td>
                                <td style="text-align:center;"><?php echo formatIndianCurrencySP($paymentTypTo_no_paid, ''); ?></td>
                                <td style="text-align:center;"><?php echo formatIndianCurrencySP($paymentTypTo_no_blnc, ''); ?></td>
                                <td style="text-align:center; color:red;"><?php echo formatIndianCurrencySP($reqAmount, ''); ?></td>
                            </tr>
                        <?php $i++;
                        } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="7" style="text-align: right; color:red; padding:0; margin:0;">
                                <label><?php echo AmountInWords($reqAmount); ?></label>
                            </td>
                        </tr>
                    </tfoot>
                <?php } else if ($paymentType_code == '5') { ?>
                    <thead>
                        <tr style="background:#333; color:#fff; text-align:center;">
                            <th>Sl.NO</th>
                            <th>Head Type</th>
                            <th><?php echo $paymentType; ?> Name</th>
                            <th>Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="text-align:center;"><?php echo 1; ?></td>
                            <td style="text-align:center;"><?php echo $headName; ?></td>
                            <td style="text-align:center;"><?php echo $partcularNm; ?></td>
                            <td style="text-align:center; color:red;"><?php echo formatIndianCurrencySP($reqAmount, ''); ?></td>
                        </tr>
                    </tbody>
                   <tfoot>
                        <tr>
                            <td colspan="4" style="text-align:right; color:red;">
                                <?php echo AmountInWords($reqAmount); ?>
                            </td>
                        </tr>
                    </tfoot>
                <?php }  ?>
            </table>

            <h4 style="margin-top:15px;">Approval Trail</h4>
            <table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 11px; margin-top: 10px;">
                <thead>
                    <tr style="background:#333; color:#fff; text-align:center;">
                        <th>Sl.NO</th>
                        <th>Stage Remark</th>
                        <th>Action By</th>
                        <th>Message/Instructions</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $revmapHisTrail = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_direct_payments_his` x, `mstr_emp` y WHERE x.`createdBy`=y.`id` AND x.`directPayid`='$DirectId' ORDER BY x.id DESC");
                    while ($row89 = mysqli_fetch_object($revmapHisTrail)) {
                        $approveTime = $row89->createdDt;
                        $newapproveTime = date('h:i A', strtotime($approveTime));
                        $newdate = date('d-m-Y', strtotime($approveTime));
                    ?>
                        <tr>
                            <td style="text-align:center;"><?php echo $i; ?></td>
                            <td style="text-align:center;"><?php echo $row89->dynamicRemark ? $row89->dynamicRemark : 'Not Available'; ?></td>
                            <td style="text-align:center;"><?php echo $row89->fullname; ?></td>
                            <td style="text-align:center;"><?php echo $row89->message; ?></td>
                            <td style="text-align:center;"><?php echo $newdate; ?></td>
                            <td style="text-align:center;"><?php echo $newapproveTime; ?></td>
                            <td style="text-align:center;"><?php echo $row89->ip_address; ?></td>
                        </tr>
                    <?php $i++;
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output("Direct Debit Payment reqeust--$reqNo" . '.pdf', 'd');
exit();
?>