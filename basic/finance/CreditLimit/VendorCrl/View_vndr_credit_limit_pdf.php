<?php
ob_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('function.php');
if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$query = isset($_GET['query']) ? urldecode($_GET['query']) : '';
$history = isset($_GET['history']) ? urldecode($_GET['history']) : '';

if (empty($query)) {
    die("Invalid input.");
}
if (empty($history)) {
    die("Invalid input.");
}
$statement = mysqli_query($con, $query);
$history_statement = mysqli_query($con, $history);

if (!$statement) {
    die("Error in query: " . mysqli_error($con));
}
if (!$history_statement) {
    die("Error in history query: " . mysqli_error($con));
}
$total_data = mysqli_num_rows($statement);
$row = mysqli_fetch_object($statement);

$mpdf = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h2 align="center">Vendor Overall Credit Limit Details</h2>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
ob_start();
?>
<style>
    h2 {
        color: darkred;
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

    .color {
        background-color: #b0ccc9ff;
    }

    .bold {
        font-weight: bold;
    }

    #stat {
        padding: 10px 0 0 0;
    }
</style>
<div id="page_print">
    <div id="print_body">
        <div class="bold">Request Details :</div>
        <div class="full_page">
            <table border="1">
                <thead>
                    <tr class="color">
                        <th>Type</th>
                        <th>Request No</th>
                        <th>Vendor Name</th>
                        <th>From Date</th>
                        <th>To Date (Expiry Date) </th>
                        <th>Request By</th>
                        <th>Created On</th>
                        <th>Status </th>
                        <th>Attachment </th>
                        <th>Requested Amount</th>
                        <th>Requested Amount (as per Indian currency )</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $table = 'prj_credit_lmt_vndr_approve';
                    $fieldname = 'prjm_id';
                    $refid = $row->id;
                    $getfield = "sts_remark";
                    $statuscol = 'status';
                    /* function to get status */
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);
                    ?>
                    <tr>
                        <td><?= $row->credit_type; ?></td>
                        <td><?= $row->req_no; ?></td>
                        <td><?= renderVendorOptions($con, $row->vndr_id, '', 'text'); ?></td>
                        <td><?= date('d-m-Y', strtotime($row->fromdt)); ?></td>
                        <td><?= date('d-m-Y', strtotime($row->todt_Expdt)) ?></td>
                        <td><?= getAllemployeedetails($con, $row->created_by); ?></td>
                        <td><?= date('d-m-Y H:i:s', strtotime($row->created_on)); ?></td>
                        <td><?= $status; ?></td>
                        <?php if (!empty($row->attmt)) : ?>
                            <td>
                                <a href="uploads/<?= $row->attmt; ?>" target="_blank">
                                    <img src="uploads/<?= $row->attmt; ?>" height="60" alt="<?= $row->attmt; ?>">
                                </a>
                            </td>
                        <?php endif; ?>
                        <td><?= $row->vendor_amount; ?></td>
                        <td><?php $words = convertToIndianCurrency(abs($row->vendor_amount));
                            echo ucwords($words); ?>
                            Only.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="bold" id="stat">Approval Trail :
            <div class="full_page">
                <table border="1">
                    <thead>
                        <tr class="color">
                            <th>Sl.NO</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Action By</th>
                            <th class="text-center">Message</th>
                            <th class="text-center">Trail Date and Time</th>
                            <th class="text-center">IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;
                        if (mysqli_num_rows($history_statement) > 0) {
                            while ($row = mysqli_fetch_object($history_statement)) { ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= $row->sts_remark; ?></td>
                                    <td><?= getAllemployeedetails($con, $row->approve_by); ?></td>
                                    <td><?= $row->dtlmsg; ?></td>
                                    <td><?= date('d-m-Y H:i:s', strtotime($row->approve_date)); ?></td>
                                    <td><?= $row->appv_ip; ?></td>
                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td>No Records Found</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Credit_Limit_Details_Report.pdf', 'D');
exit();
?>