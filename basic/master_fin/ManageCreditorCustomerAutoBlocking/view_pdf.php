<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');
if (session_id() == "") {
    session_start();
}
$sessionid    = $_SESSION['ERP_SESS_ID'];
$query        = isset($_GET['query']) ? urldecode($_GET['query']) : '';
$history      = isset($_GET['history']) ? urldecode($_GET['history']) : '';
$history_link = isset($_GET['history_link']) ? urldecode($_GET['history_link']) : '';
if (empty($query)) {
    die("Invalid input.");
}
if (empty($history)) {
    die("Invalid input.");
}
$statement              = mysqli_query($con, $query);
$history_statement      = mysqli_query($con, $history);
$history_link_statement = mysqli_query($con, $history_link);
$archive_history        = mysqli_query($con, $_GET['archive_history']);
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
$mpdf->SetHTMLHeader('<h4 align="center">Creditor & Customer Auto-Blocking Details</h4>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage(SITE_URL . '/basic/master_fin/Manage_Customer_Blocking/123.jpg');
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
ob_start();
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    h4 {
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
<?php
$table       = 'fin_creditor_customer_auto_blocking_history';
$fieldname   = 'parent_id';
$refid       = $row->id;
$getfield    = "sts_remark";
$statuscol   = 'status';
$status      = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

$head_name = [
    1 => 'Supplier',
    2 => 'Vendor',
    3 => 'Transport',
    4 => 'Creditor',
    5 => 'Customer'
];
?>
<div id="page_print">
    <div id="print_body">
        <div class="bold">Request Details :
            <div class="full_page">
                <table border="1">
                    <thead>
                        <tr class="color">
                            <th>Request No</th>
                            <th>Head</th>
                            <th>Time Set (Days)</th>
                            <th>Request By</th>
                            <th>Created On</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= $row->req_no; ?></td>
                            <td><?= $head_name[$row->head]; ?></td>
                            <td><?= htmlspecialchars($row->no_of_days); ?></td>
                            <td><?= getAllemployeedetails($con, $row->created_by, 1); ?></td>
                            <td><?= date('d-m-Y H:i:s', strtotime($row->created_on)); ?></td>
                            <td><?= $status; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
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
                                    <td><?= getAllemployeedetails($con, $row->approve_by, 1); ?></td>
                                    <td><?= $row->msg; ?></td>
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
        <?php if (mysqli_num_rows($archive_history) > 0): ?>
            <div class="bold" id="stat"> Archived Trail :
                <div class="full_page">
                    <table border="1">
                        <thead>
                            <tr class="color">
                                <th>Sl.NO</th>
                                <th class="text-center">Request No.</th>
                                <th class="text-center">Head</th>
                                <th class="text-center">Time Set (Days)</th>
                                <th class="text-center">Action By</th>
                                <th class="text-center">Action Date</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1;
                            while ($row = mysqli_fetch_object($archive_history)) : ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= $row->req_no; ?></td>
                                    <td><?= $head_name[$row->head]; ?></td>
                                    <td><?= $row->no_of_days; ?></td>
                                    <td><?= getAllemployeedetails($con, $row->created_by, 1); ?></td>
                                    <td><?= date(getdateformat($con) . ' H:i:s', strtotime($row->created_on)); ?></td>
                                    <td><?= "Archived"; ?></td>
                                </tr>
                                <?php
                                $query = "SELECT sts_remark, msg, approve_date, approve_by, appv_ip FROM fin_creditor_customer_auto_blocking_history  WHERE parent_id = '$row->id' ORDER BY id DESC";
                                $result = mysqli_query($con, $query);
                                if (mysqli_num_rows($result) > 0) :
                                    $a = 1;
                                ?>
                                    <tr class="color">
                                        <td></td>
                                        <td>Sl.NO</td>
                                        <td>Remark</td>
                                        <td>Message</td>
                                        <td>Approved Date</td>
                                        <td>Approved By</td>
                                        <td>IP Address</td>
                                    </tr>
                                    <?php while ($row1 = mysqli_fetch_object($result)) : ?>
                                        <tr>
                                            <td></td>
                                            <td><?= $a++; ?></td>
                                            <td><?= $row1->sts_remark; ?></td>
                                            <td><?= $row1->msg; ?></td>
                                            <td><?= date(getdateformat($con) . ' H:i:s', strtotime($row1->approve_date)); ?></td>
                                            <td><?= getAllemployeedetails($con, $row1->approve_by, 1); ?></td>
                                            <td><?= $row1->appv_ip; ?></td>
                                        </tr>
                                    <?php endwhile; ?>

                                <?php endif; ?>

                            <?php endwhile; ?>

                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Creditor_blocking_Report.pdf', 'D');
exit();
?>