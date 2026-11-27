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

try {

    // ==============================================
    // =============== MPDF START ===================
    // ==============================================
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'c',
        'format' => 'A4',
        'orientation' => 'L',
        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 16,
        'margin_bottom' => 16,
        'margin_header' => 8,
        'margin_footer' => 8,
        'default_font' => 'Arial',
        'default_font_size' => 9,
    ]);

    $mpdf->SetHTMLHeader('<div style="text-align: center; color: #8B0000; font-size: 16px; font-weight: bold;">Collection Statement Mapping Invoice</div>');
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
    // =============== MPDF END ===================
    // ==============================================
    $session_id    = $_SESSION['ERP_SESS_ID'];
    $query         = $_POST['query'] ?? '';
    $pageName      = $_POST['pageName'] ?? '';

    $pending_count = $_POST['pending_count'] ?? '';
    $statement     = mysqli_query($con, $query);
    $total_data    = mysqli_num_rows($statement);
    $tab           = mysqli_real_escape_string($con, $_POST['tab'] ?? '');

    $rows = [];
    if ($total_data > 0) {
        while ($fetch = mysqli_fetch_object($statement)) {
            if ($pageName == "Pending_Collection_Statement") {
                $row = getRowDataPending($con, $fetch, $session_id, $tab, '', true);
            } else {
                $row = getRowDataAllMy($con, $fetch, true);
            }
            if ($row) $rows[] = $row;
        }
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
            text-align: center;
        }

        th {
            background-color: #b0ccc9ff;
        }
    </style>
    <div id="page_print">
        <div id="print_body">
            <div class="full_page">
                <table border="1">
                    <thead>
                        <tr>
                            <th>Sl No.</th>
                            <th>Request No.</th>
                            <th>SubType</th>
                            <th>Beneficiary Name</th>
                            <th>Account Number</th>
                            <th>Organisation</th>
                            <th>Project</th>
                            <th>Sub-project</th>
                            <th>Transaction Date</th>
                            <th>Payment Date</th>
                            <th>Narrative</th>
                            <th>Customer Reference No.</th>
                            <th>Cheque No.</th>
                            <th>Transaction Type</th>
                            <th>Debit</th>
                            <th>Credit</th>
                            <th>Running Balance</th>
                            <th>Created By</th>
                            <th>Created On</th>
                            <th>Status</th>
                            <th>Status Details</th>
                            <th>Stage Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($rows)) {
                            $j = $start + 1;

                            foreach ($rows as $fetch_data) {
                                echo "<tr class='text-center'>
                                    <td>{$j}</td>
                                    <td>{$fetch_data['req_no']}</td>
                                    <td>{$fetch_data['sub_type']}</td>
                                    <td>{$fetch_data['beneficiary_nm']}</td>
                                    <td>{$fetch_data['account_num']}</td>
                                    <td>{$fetch_data['org_nm']}</td>
                                    <td>{$fetch_data['prj_nm']}</td>
                                    <td>{$fetch_data['subprj_nm']}</td>
                                    <td>{$fetch_data['txn_date']}</td>
                                    <td>{$fetch_data['pstd_date']}</td>
                                    <td>{$fetch_data['txn_desc']}</td>
                                    <td>{$fetch_data['txn_id']}</td>
                                    <td>{$fetch_data['cheque_no']}</td>
                                    <td>{$fetch_data['txn_type']}</td>
                                    <td>{$fetch_data['debit_amt']}</td>
                                    <td>{$fetch_data['credit_amt']}</td>
                                    <td>{$fetch_data['txn_balance']}</td>
                                    <td>{$fetch_data['created_by']}</td>
                                    <td>{$fetch_data['created_on']}</td>
                                    <td>{$fetch_data['status']}</td>
                                    <td>{$fetch_data['data']}</td>
                                    <td>{$fetch_data['remark']}</td>
                                </tr>";

                                $j++;
                            }
                        } else {
                            echo "<tr><td class='text-center' colspan='22' style='color:red;'>No Records Found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php
    $html = ob_get_clean();

    $html = mb_convert_encoding(
        $html,
        'UTF-8',
        'UTF-8'
    );

    $mpdf->WriteHTML($html);
    $filename = $pageName . '_' . date('dmYHis') . '.pdf';
    $mpdf->Output($filename, 'D');
    exit;
} catch (Throwable $e) {

    echo json_encode([
        'status'  => 'error',
        'message' => $e->getMessage()
    ]);

    exit;
}
