<?php
ob_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');
if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$query = isset($_GET['query']) ? urldecode($_GET['query']) : '';
$history = isset($_GET['history']) ? urldecode($_GET['history']) : '';
$get_details_query = isset($_GET['get_details_query']) ? urldecode($_GET['get_details_query']) : '';

if (empty($query)) {
    die("Invalid input.");
}
if (empty($history)) {
    die("Invalid input.");
}
$statement = mysqli_query($con, $query);
$history_statement = mysqli_query($con, $history);
$get_details_statement = mysqli_query($con, $get_details_query);
if (!$statement) {
    die("Error in query: " . mysqli_error($con));
}
if (!$history_statement) {
    die("Error in history query: " . mysqli_error($con));
}
if (!$get_details_statement) {
    die("Error in details query: " . mysqli_error($con));
}
$total_data = mysqli_num_rows($statement);
$row = mysqli_fetch_object($statement);
$mpdf = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');

header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h2 align="center">Employee Credit Limit Details</h2>');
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
                        <th>Request By</th>
                        <?php if ($row->type == 0) { ?>
                            <th>From Date</th>
                            <th>To Date (Expiry Date) </th>
                            <th>Employee Name</th>
                        <?php } ?>
                        <th>Created On</th>
                        <th>Message</th>
                        <th>Status</th>
                        <?php if ($row->type == 0) { ?>
                            <th>Requested Amount</th>
                            <th>Requested Amount (as per Indian currency )</th>
                        <?php }
                        if (!empty($row->attmt)) { ?>
                            <th>Attachment</th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($row->type == 0) {
                        $type = 'Individual Limit';
                    } else {
                        $type = 'Overall Limit';
                    }
                    $table = 'prj_credit_lmt_empl_approve';
                    $fieldname = 'prjm_id';
                    $refid = $row->id;
                    $getfield = "remark";
                    $statuscol = 'status';
                    /* function to get status */
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);
                    ?>
                    <tr>
                        <td><?= $type; ?></td>
                        <td><?= !empty($row->req_no) ? $row->req_no : 'Not Available'; ?></td>
                        <td><?= getAllemployeedetails($con, $row->created_by); ?></td>
                        <?php if ($row->type == 0) { ?>
                            <td><?= !empty($row->from_date) ? date("d-m-Y", strtotime($row->from_date)) : 'Not Available';?></td>
                            <td><?= !empty($row->to_date) ? date("d-m-Y", strtotime($row->to_date)) : 'Not Available'; ?></td>
                            <td><?= getAllemployeedetails($con, $row->emp_name_spcl); ?></td>
                        <?php } ?>
                        <td><?= date(getdateformat($con) . ' H:i:s', strtotime($row->created_on)); ?></td>
                        <td><?= $row->mymsg; ?></td>
                        <td><?= $status; ?></td>
                        <?php if ($row->type == 0) { ?>
                            <td><?= number_format($row->crdt_amt_spcl, 2); ?></td>
                            <td><?php $words = convertToIndianCurrency(abs($row->crdt_amt_spcl));
                                echo ucwords($words); ?>
                                Only.</td>
                        <?php }
                        if (!empty($row->attmt)) : ?>
                            <td>
                                <a href="uploads/<?= $row->attmt; ?>" target="_blank">
                                    <img src="uploads/<?= $row->attmt; ?>" height="60" alt="<?= $row->attmt; ?>">
                                </a>
                            </td>
                        <?php endif; ?>
                    </tr>
                </tbody>
            </table>
            <?php if ($row->type == 1) {
                $i = 1; ?>
                <table border="1">
                    <thead>
                        <tr class="color">
                            <th>Sl.NO</th>
                            <th>From Service Period</th>
                            <th>To Service Period</th>
                            <?php if ($row->ca_status == 0) { ?>
                                <th class="text-center">Request Amount</th>
                            <?php } else { ?>
                                <th class="text-center">Request Amount(In Percentage)</th>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= $i; ?></td>
                            <td><?= $row->s_period; ?></td>
                            <td><?= $row->s_age; ?></td>
                            <?php if ($row->ca_status == 0) { ?>
                                <td><?= number_format($row->crdt_amt_spcl, 2); ?></td>
                            <?php } else { ?>
                                <td><?= $row->crdt_amt_spcl; ?></td>
                            <?php } ?>
                        </tr>
                    </tbody>
                    <?php while ($get_details = mysqli_fetch_object($get_details_statement)) { ?>
                        <tbody>
                            <tr>
                                <td><?= ++$i; ?></td>
                                <td><?= $get_details->service_period; ?></td>
                                <td><?= $get_details->salary_percentage; ?></td>
                                <?php if ($get_details->ca_status == 0) { ?>
                                    <td><?= number_format($get_details->amt, 2); ?></td>
                                <?php } else { ?>
                                    <td><?= $get_details->amt; ?></td>
                                <?php } ?>
                            </tr>
                        </tbody>
                    <?php } ?>
                </table>
            <?php } ?>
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
                                    <td><?= !empty($row->remark) ? $row->remark : 'Not Available'; ?></td>
                                    <td><?= getAllemployeedetails($con, $row->approve_by) ?></td>
                                    <td><?= !empty($row->dtlmsg) ? $row->dtlmsg : 'Not Available'; ?></td>
                                    <td><?= !empty($row->approve_date) ? date("d-m-Y H:i:s", strtotime($row->approve_date)) : 'Not Available'; ?></td>
                                    <td><?= !empty($row->ip_address) ? $row->ip_address : 'Not Available'; ?></td>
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