<?php

    ob_start();

    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    include_once("../../../mpdf/mpdf/vendor/autoload.php");
    include('functions.php');

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    try {

        // ==============================================
        // =============== MPDF START ===================
        // ==============================================
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'c', 
            'format' => 'A4', // Note: Make sure your layout targeting '7' uses a valid string format like 'A4'
            'default_font_size' => 15, 
            'default_font' => 'Arial',
            'margin_left' => 15, 
            'margin_right' => 15, 
            'margin_top' => 16, 
            'margin_bottom' => 16, 
            'margin_header' => 9, 
            'margin_footer' => 9, 
            'orientation' => 'P'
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

        $session_id = $_SESSION['ERP_SESS_ID'] ?? '';

        if (empty($session_id)) {
            throw new Exception("Session expired. Please login again.");
        }

        $query = $_POST['query'] ?? '';

        if (empty($query)) {
            throw new Exception("Query not found.");
        }

        $statement = mysqli_query($con, $query);

        if (!$statement) {
            throw new Exception(
                "Database query failed: " . mysqli_error($con)
            );
        }

        $total_data = mysqli_num_rows($statement);

        function getBankData($con, $fetch)
        {
            $txnDate  = date(getdateformat($con) . ' H:i:s', strtotime(safe($fetch->txn_datetime)));
            $pstdDate = date(getdateformat($con) . ' H:i:s', strtotime(safe($fetch->pstd_date)));
            $txnDesc  = safe($fetch->txn_desc);

            $txnId    = safe($fetch->txn_id);
            $chequeNo = safe($fetch->cheque_no);
            $txnType  = safe($fetch->txn_type_nm);

            $creditAmt  = safe($fetch->credit_amt);
            $debitAmt   = safe($fetch->debit_amt);
            $txnBalance = safe($fetch->txn_bal);


            return [
                'txnDate'    => $txnDate,
                'pstdDate'   => $pstdDate,
                'txnDesc'    => $txnDesc,
                'txnId'      => $txnId,
                'chequeNo'   => $chequeNo,
                'txnType'    => $txnType,
                'creditAmt'  => $creditAmt,
                'debitAmt'   => $debitAmt,
                'txnBalance' => $txnBalance
            ];
        }

        ob_start();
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
                                <th>Transaction Date</th>
                                <th>Payment Date</th>
                                <th>Narrative</th>
                                <th>Customer Reference No.</th>
                                <th>Cheque No.</th>
                                <th>Transaction Type</th>
                                <th>Credit</th>
                                <th>Debit</th>
                                <th>Running Balance</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                                if ($total_data > 0) :
                                    $j = 1;
                                    while ($fetch = mysqli_fetch_object($statement)) :
                                        $fetch_data = getBankData($con, $fetch);
                            ?>
                            <tr>
                                <td><?php echo $j ?></td>
                                <td><?php echo $fetch_data['txnDate'] ?></td>
                                <td><?php echo $fetch_data['pstdDate'] ?></td>
                                <td><?php echo $fetch_data['txnDesc'] ?></td>
                                <td><?php echo $fetch_data['txnId'] ?></td>
                                <td><?php echo $fetch_data['chequeNo'] ?></td>
                                <td><?php echo $fetch_data['txnType'] ?> </td>
                                <td><?php echo $fetch_data['debitAmt'] ?></td>
                                <td><?php echo $fetch_data['creditAmt'] ?></td>
                                <td><?php echo $fetch_data['txnBalance'] ?> </td>
                            </tr>

                            <?php $j++; endwhile; else : ?>
                                <tr><td colspan="10" style="color:red;">No Records Found</td></tr>
                            <?php endif; ?>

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
                $filename = 'collection_statement_' . date('dmYHis') . '.pdf';
                $mpdf->Output($filename, 'D');
            exit;

    } catch (Throwable $e) {

        echo json_encode([
            'status'  => 'error',
            'message' => $e->getMessage()
        ]);

        exit;
    }