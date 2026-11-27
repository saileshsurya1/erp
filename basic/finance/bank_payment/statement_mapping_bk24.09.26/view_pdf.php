<?php
ob_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include('functions.php');
if (session_id() == "") {
    session_start();
}
$sessionid    = $_SESSION['ERP_SESS_ID'];
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// ====================================================
// Fetching Records From Query
// ====================================================
$query        = isset($_GET['query']) ? urldecode($_GET['query']) : '';
$history      = isset($_GET['history']) ? urldecode($_GET['history']) : '';
if (empty($query)) {
    die("Invalid input.");
}
if (empty($history)) {
    die("Invalid input.");
}
$statement              = mysqli_query($con, $query);
$history_statement      = mysqli_query($con, $history);
if (!$statement) {
    die("Error in query: " . mysqli_error($con));
}
if (!$history_statement) {
    die("Error in history query: " . mysqli_error($con));
}
$total_data = mysqli_num_rows($statement);
$row        = mysqli_fetch_object($statement);

// ====================================================
// PDF RELETED 
// ====================================================
$mpdf       = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h4 align="center" class="bold">Collection Statement Details</h4>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
ob_start();

// ====================================================
// Status
// ====================================================
$table     = 'fin_coll_stmt_map_hstry';
$fieldname = 'parent_id';
$refid     = $row->id;
$getfield  = "sts_remark";
$statuscol = 'hstry_status';
/* function to get status */
$status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

// ====================================================
// IFSC OR SWIFT
// ====================================================
if (!empty($row->domtic_ifsc)) {
    $code = $row->domtic_ifsc . " (IFSC)";
} elseif (!empty($row->swift_code)) {
    $code = $row->swift_code . " (SWIFT)";
} else {
    $code = 'Not Available';
}
?>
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
<div id="page_print">
    <div id="print_body">
        <div class="bold">Request Details :
            <div class="full_page">
                <table border="1">
                    <thead>
                        <tr class="color">
                            <th>Request No</th>
                            <th>SubType</th>
                            <th>Erp Beneficiary Name</th>
                            <th>Beneficiary Account Number</th>
                            <th>Amount</th>
                            <th>Deposit / Withdrawal</th>
                            <th>Created By</th>
                            <th>Created On</th>
                            <th>Status</th>
                            <th>Attachment</th>
                            <th>Statement Beneficiary Name</th>
                            <th>Statement Account Number</th>

                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo safe($row->req_no); ?></td>
                            <td><?php echo safe($row->sub_type); ?></td>
                            <td><?php echo safe($row->beneficiary_nm); ?></td>
                            <td><?php echo safe($row->account_no); ?></td>
                            <td><?php echo safe($row->amount); ?></td>
                            <td><?php echo safe($row->trans_type); ?></td>
                            <td><?php echo !empty($row->created_by) ? htmlspecialchars(getAllemployeedetails($con, $row->created_by, 1)) : 'Not Available'; ?></td>
                            <td><?php echo safe(date(getdateformat($con) . ' H:i:s', strtotime($row->created_on))); ?></td>
                            <td><?php echo safe($status); ?></td>
                            <td>
                                <?php
                                $filename = $row->attmt ?? '';
                                if (!empty($filename)) {

                                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                                    $allowed = ['jpg', 'jpeg', 'png'];

                                    if (in_array($ext, $allowed)) {
                                        $safeFile = htmlspecialchars($filename, ENT_QUOTES, 'UTF-8');
                                ?>

                                        <a href="images/<?php echo $safeFile; ?>" target="_blank">
                                            <img src="images/<?php echo $safeFile; ?>"
                                                style="height:60px; width:auto;"
                                                alt="Attachment">
                                        </a>

                                <?php
                                    } else {
                                        echo '<span>Not an Image</span>';
                                    }
                                } else {
                                    echo '<span>Not Available</span>';
                                }
                                ?>
                            </td>
                            <td><?php echo safe($row->stmt_benenm); ?></td>
                            <td><?php echo safe($row->stmt_accunt_num); ?></td>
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
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo safe($row->sts_remark); ?></td>
                                    <td><?php echo getAllemployeedetails($con, $row->approve_by, 1); ?></td>
                                    <td><?php echo safe($row->msg); ?></td>
                                    <td><?php echo date(getdateformat($con) . ' H:i:s', strtotime(safe($row->approve_date))); ?></td>
                                    <td><?php echo safe($row->appv_ip); ?></td>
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
$mpdf->Output('virtual_account_ddition_report_' . date("dmYHis") . '.pdf', 'D');
exit();
?>