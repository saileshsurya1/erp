<?php
include_once("../mpdf/mpdf/vendor/autoload.php");
require_once('../auth.php');
require_once('../config.php');

$fdt = $_GET['fromdt'] ?? '';
$tdt = $_GET['todt'] ?? '';

$whr = '';
$msg = '';

if (!empty($fdt) && !empty($tdt)) {
    $fmfd = date("Y-m-d", strtotime($fdt));
    $fmtd = date("Y-m-d", strtotime($tdt));

    $whr .= " AND x.entrydate BETWEEN '$fmfd' AND '$fmtd'";
    $msg = "Displaying Data Of From Date : ($fmfd) To : ($fmtd)";
} else {
    $msg = "Displaying All Date Record";
}

$msgg = '
<html>
<head>
<style>
table, td, th{
    border:0.1mm solid #c6bcbc;
    border-collapse:collapse;
    padding:5px;
    font-size:12px;
}
table{
    table-layout:fixed;
    width:100%;
}
table td{
    word-wrap:break-word;
    overflow-wrap:break-word;
}
</style>
</head>
<body style="font-family:Helvetica, Arial, sans-serif;">
';

$msgg .= '
<table align="center">
    <thead>
        <tr>
            <td colspan="7" align="center">
                <h3>Cheque Request Report</h3>
                <h4>' . $msg . '</h4>
            </td>
        </tr>
        <tr>
            <th>Sl.No.</th>
            <th>Date</th>
            <th>Cheque Request No.</th>
            <th>Purpose</th>
            <th>Cheque Type</th>
            <th>Amount</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
';

$sql = "
SELECT
    x.*,
    y.fullname
FROM chq_rqentry x
INNER JOIN mstr_emp y ON x.enteredby = y.id
WHERE 1=1
$whr
ORDER BY x.id DESC
";

$result = mysqli_query($con, $sql);

if (!$result) {
    die(mysqli_error($con));
}

$st = 1;

while ($fetch = mysqli_fetch_object($result)) {

    if ($fetch->propstyp == '1') {

        $a = "SUPPLY";

    } else {

        switch ($fetch->prpsnm) {

            case 0:
                $a = "OTHERS(SPECIFY DETAILS)";
                break;

            case 2:
                $a = "Insurance";
                break;

            case 3:
                $a = "Finance";
                break;

            case 4:
                $a = "New Account Opening";
                break;

            case 5:
                $a = "For Unsecured Loan";
                break;

            case 6:
                $a = "DD";
                break;

            case 7:
                $a = "FD";
                break;

            case 8:
                $a = "Vendor";
                break;

            case 9:
                $a = "Transporter";
                break;

            case 10:
                $a = "Employee";
                break;

            default:
                $a = "";
        }
    }

    if ($fetch->holdstatus == '1') {

        $b = "On Hold";

    } else {

        switch ($fetch->aprvl_status) {

            case '0':
                $b = "Raised";
                break;

            case '1':
                $b = "Passed";
                break;

            case '2':
                $b = "Approved";
                break;

            case '3':
                $b = "Released";
                break;

            case '4':
                $b = "Cancel";
                break;

            default:
                $b = "";
        }
    }

    $msgg .= '
    <tr>
        <td>' . $st . '</td>
        <td>' . htmlspecialchars($fetch->entrydate) . '</td>
        <td>' . htmlspecialchars($fetch->chquniqnm) . '</td>
        <td>' . htmlspecialchars($a) . '</td>
        <td>' . htmlspecialchars($fetch->chqtyp) . '</td>
        <td align="right">' . number_format((float)$fetch->amount, 2) . '</td>
        <td>' . htmlspecialchars($b) . '</td>
    </tr>
    ';

    $st++;
}

$msgg .= '
    </tbody>
</table>
</body>
</html>
';

$pdfname = "Cheque_request_report_" . time() . ".pdf";

try {

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'margin_left' => 15,
        'margin_right' => 15,
        'margin_top' => 16,
        'margin_bottom' => 16,
        'margin_header' => 9,
        'margin_footer' => 9,
        'orientation' => 'P'
    ]);

    $mpdf->WriteHTML($msgg);

    if (ob_get_length()) {
        ob_end_clean();
    }

    $mpdf->Output($pdfname, 'D');

} catch (\Mpdf\MpdfException $e) {

    echo "PDF Error : " . $e->getMessage();
    exit;
}
?>