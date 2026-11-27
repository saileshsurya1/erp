<?php
ob_start();
require_once('../../../../config.php');

// Load config.php first, then set the error log so all errors from this page are saved in mapping_error.log.
require_once __DIR__ . '/Erro_Log/error_config.php';
setErrorLog('mapping_error.log');

include_once('../../../../approvalmatrixfunction.php');
include_once("../../../../mpdf/mpdf/vendor/autoload.php");
include('functions.php');

if (session_id() == "") {
    session_start();
}
$sessionid    = $_SESSION['ERP_SESS_ID'];

try {

    // ==============================================
    // =============== MPDF START ===================
    // ==============================================
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'c',
        'format' => 'A4',
        'orientation' => 'P',
        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 16,
        'margin_bottom' => 16,
        'margin_header' => 8,
        'margin_footer' => 8,
        'default_font' => 'Arial',
        'default_font_size' => 9,
    ]);

    $mpdf->SetHTMLHeader('<div style="text-align: center; color: #8B0000; font-size: 16px; font-weight: bold;">Collection Statement Mapping Details</div>');
    $mpdf->SetFooter('<div style="text-align: center; font-size: 9px;">Page {PAGENO}</div>');

    $watermarkPath = '123.jpg';
    if (file_exists($watermarkPath)) {
        $mpdf->SetWatermarkImage($watermarkPath, 0.15, 'F');
        $mpdf->showWatermarkImage = true;
        $mpdf->watermarkImgBehind = true;
    } else {
        throw new Exception(
            "Watermark image not found: " . $watermarkPath
        );
    }
    // ==============================================
    // =============== MPDF END =====================
    // ==============================================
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
    // Status
    // ====================================================
    $table     = 'fin_coll_stmt_map_hstry';
    $fieldname = 'parent_id';
    $refid     = $row->id;
    $getfield  = "sts_remark";
    $statuscol = 'hstry_status';
    /* function to get status */
    $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $subTypeMap = getSubTypeMap();
    $sub_type   = safe($subTypeMap[$row->sub_type]['type'] ?? '');
?>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: darkred;
            margin: 12px 0 6px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
        }

        .label {
            width: 28%;
            background: #b0ccc9;
            font-weight: bold;
        }

        .value {
            width: 22%;
        }

        .header {
            background: #b0ccc9;
            font-weight: bold;
            text-align: center;
        }
    </style>

    <div id="page_print">

        <div class="section-title">Request Details</div>

        <table>
            <tr>
                <td class="label">Request No.</td>
                <td class="value"><?php echo safe($row->req_no); ?></td>

                <td class="label">SubType</td>
                <td class="value"><?php echo safe($sub_type); ?></td>
            </tr>

            <tr>
                <td class="label">Beneficiary Name</td>
                <td class="value"><?php echo safe($row->beneficiary_name); ?></td>

                <td class="label">Account Number</td>
                <td class="value"><?php echo safe($row->account_num); ?></td>
            </tr>

            <tr>
                <td class="label">Transaction Date</td>
                <td class="value"><?php echo formatDateTime($row->txn_date, getdateformat($con) . ' H:i:s'); ?></td>

                <td class="label">Payment Date</td>
                <td class="value"><?php echo formatDateTime($row->pstd_date, getdateformat($con) . ' H:i:s'); ?></td>
            </tr>

            <tr>
                <td class="label">Narrative</td>
                <td colspan="3"><?php echo safe($row->txn_desc); ?></td>
            </tr>

            <tr>
                <td class="label">Customer Reference No.</td>
                <td><?php echo safe($row->txn_id); ?></td>

                <td class="label">Cheque No.</td>
                <td><?php echo safe($row->cheque_no); ?></td>
            </tr>

            <tr>
                <td class="label">Transaction Type</td>
                <td><?php echo safe($row->txn_type); ?></td>

                <td class="label">Message</td>
                <td><?php echo safe($row->msg); ?></td>
            </tr>

            <tr>
                <td class="label">Debit Amount</td>
                <td><?php echo safe($row->debit_amt); ?></td>

                <td class="label">Credit Amount</td>
                <td><?php echo safe($row->credit_amt); ?></td>
            </tr>

            <tr>
                <td class="label">Running Balance</td>
                <td><?php echo safe($row->txn_balance); ?></td>

                <td class="label">Status</td>
                <td><?php echo safe($status); ?></td>
            </tr>

            <tr>
                <td class="label">Created By</td>
                <td>
                    <?php
                    echo !empty($row->created_by)
                        ? htmlspecialchars(getAllemployeedetails($con, $row->created_by, 1))
                        : 'Not Available';
                    ?>
                </td>

                <td class="label">Created On</td>
                <td><?php echo formatDateTime($row->created_on, getdateformat($con) . ' H:i:s'); ?></td>
            </tr>
        </table>

        <br>

        <div class="section-title">Approval Trail</div>

        <table>
            <thead>
                <tr class="header">
                    <th>Sl.No.</th>
                    <th>Status</th>
                    <th>Action By</th>
                    <th>Message</th>
                    <th>Trail Date & Time</th>
                    <th>IP Address</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $i = 1;

                if (mysqli_num_rows($history_statement) > 0) {

                    while ($history = mysqli_fetch_object($history_statement)) {
                ?>

                        <tr>
                            <td><?php echo $i++; ?></td>

                            <td><?php echo safe($history->sts_remark); ?></td>

                            <td><?php echo getAllemployeedetails($con, $history->approve_by, 1); ?></td>

                            <td><?php echo safe($history->msg); ?></td>

                            <td><?php echo formatDateTime($history->approve_date, getdateformat($con) . ' H:i:s'); ?></td>

                            <td><?php echo safe($history->appv_ip); ?></td>
                        </tr>

                    <?php
                    }
                } else {
                    ?>

                    <tr>
                        <td colspan="6" style="text-align:center;color:red;">
                            No Records Found
                        </td>
                    </tr>

                <?php
                }
                ?>

            </tbody>
        </table>

    </div>
<?php

    $html = ob_get_clean();
    $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');

    $mpdf->WriteHTML($html);
    $filename = 'Collection_Statement_View_' . date('dmYHis') . '.pdf';
    $mpdf->Output($filename, 'D');
    exit;
} catch (Throwable $e) {

    echo json_encode([
        'status'  => 'error',
        'message' => $e->getMessage()
    ]);

    exit;
}
?>