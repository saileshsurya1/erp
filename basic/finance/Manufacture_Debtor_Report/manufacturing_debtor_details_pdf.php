<?php 
    if (ob_get_level()) {
        ob_end_clean();
    }
    ob_start();
    require_once('../../auth.php');
    require_once('../../config.php'); 
    include_once('../../mpdf/mpdf/vendor/autoload.php');
    require_once(__DIR__ . '/../dbFunctions.php');
    require_once(__DIR__ . '/manufacturing_debtor_calculation_ajax.php');
    
    //echo "Abhilash";die();
    // ini_set('display_errors', 1);
    // error_reporting(E_ALL);

    function getInprocessDetailRowsForPdf($con, $cust_id)
    {
        $cust_id = (int)$cust_id;
        $rows = [];
        $sql = "SELECT 
                    s.so_id AS do_id,
                    l.so_no,
                    c.companynm,
                    DATE_FORMAT(l.created_on, '%d-%m-%Y') AS created_on,
                    SUM((s.qty_apprv - IFNULL(di.total_dispatch,0)) * (s.tat_amt / s.qty_apprv)) AS pending_amount
                FROM dd_crmwtp_soitems s
                INNER JOIN dd_crmwtp_solist l ON l.id = s.so_id
                LEFT JOIN fin_customers c ON c.id = l.customer_id AND c.status = '1' AND c.cust_status = '1'
                LEFT JOIN (
                SELECT di.do_id, di.material_id, SUM(di.dispatch_qty) AS total_dispatch
                FROM dd_crmwtp_dispatch_items di
                JOIN dd_crmwtp_dispatch_details d ON di.dispatch_id = d.id
                WHERE d.dispatch_status = 1
                GROUP BY di.do_id, di.material_id
                ) di ON s.so_id = di.do_id AND s.material_id = di.material_id
                WHERE l.customer_id = $cust_id
                AND l.so_status IN (1,0)
                AND s.qty_apprv > 0
                AND (s.qty_apprv - IFNULL(di.total_dispatch,0)) > 0
                GROUP BY s.so_id, l.so_no, c.companynm, l.created_on
                ORDER BY s.so_id DESC";
        $result = mysqli_query($con, $sql);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            mysqli_free_result($result);
        }
        return $rows;
    }

    $cust_id = isset($_REQUEST['cust_id']) ? (int)$_REQUEST['cust_id'] : 0;
    if ($cust_id <= 0) {
        ob_end_clean();
        header('Content-Type: text/plain');
        echo 'Invalid Request';
        exit();
    }

    $fetchSql = mysqli_query($con, "SELECT id, companynm FROM fin_customers WHERE id='$cust_id' LIMIT 1");
    $row = $fetchSql ? mysqli_fetch_object($fetchSql) : null;
    $customer_name = $row->companynm ?? '';

    $creditLimitDetails = getDebtorCreditLimitDetails($con, $cust_id);
    $creditLimit = (float)($creditLimitDetails['amount'] ?? 0);
    $drCrBalance = getDebitCreditBalanceValue($con, $cust_id);
    $inprocessAmount = getInprocessAmountValue($con, $cust_id);
    $customerBalance = ($creditLimit + $drCrBalance) - $inprocessAmount;

    $fromDate = isset($_REQUEST['from_date']) ? $_REQUEST['from_date'] : '';
    $toDate = isset($_REQUEST['to_date']) ? $_REQUEST['to_date'] : '';

    if (!$fromDate || !$toDate) {
        $toDate = date('Y-m-d');
        $fromDate = date('Y-m-d', strtotime('-30 days'));
    }

    $db = new Dbfunctions($con);
    $ledgerResponse = json_decode($db->getLedgerstatement($fromDate, $toDate, 1000, $cust_id), true);
    $fromdate = $ledgerResponse['fromdate'] ?? date('d-m-Y', strtotime($fromDate));
    $todate = $ledgerResponse['todate'] ?? date('d-m-Y', strtotime($toDate));
    $organisation = $ledgerResponse['organisation'] ?? 'All';
    $openingBalance = $ledgerResponse['ob'] ?? '0.00';
    $ledgerRows = isset($ledgerResponse['filter_ledg_array']) && is_array($ledgerResponse['filter_ledg_array']) ? $ledgerResponse['filter_ledg_array'] : [];

    $inprocessRows = getInprocessDetailRowsForPdf($con, $cust_id);

    $html = '<h2>Manufacturing Debtor Details</h2>';
    $html .= '<table class="summary-table">';
    $html .= '<tr>';
    $html .= '<td><strong>Customer Name</strong><br>' . htmlspecialchars($customer_name) . '</td>';
    $html .= '<td><strong>Credit Limit</strong><br>' . number_format($creditLimit, 2) . ' Cr</td>';
    $html .= '<td><strong>Debit/Credit Balance</strong><br>' . formatDrCrValue($drCrBalance) . '</td>';
    $html .= '<td><strong>Inprocess Amount</strong><br>' . number_format($inprocessAmount, 2) . ' Dr</td>';
    $html .= '<td><strong>Customer Balance</strong><br>' . formatCustomerBalanceValue($customerBalance) . '</td>';
    $html .= '</tr>';
    $html .= '</table>';

    $html .= '<h3>Debit/Credit Balance</h3>';
    $html .= '<table>';
    $html .= '<thead>';
    $html .= '<tr class="section-meta">';
    $html .= '<td colspan="4"><strong>Customer Name :</strong> ' . htmlspecialchars($customer_name) . '<br><strong>Organisation :</strong> ' . htmlspecialchars($organisation) . '</td>';
    $html .= '<td colspan="3"><strong>Period :</strong> ' . $fromdate . ' to ' . $todate . '<br><strong>Opening Balance :</strong> &#8377;' . $openingBalance . '</td>';
    $html .= '</tr>';
    $html .= '<tr>';
    $html .= '<th>S/N</th>';
    $html .= '<th>Date</th>';
    $html .= '<th>Referance</th>';
    $html .= '<th>Particulars</th>';
    $html .= '<th>Dr.</th>';
    $html .= '<th>Cr.</th>';
    $html .= '<th>Balance</th>';
    $html .= '</tr>';
    $html .= '</thead>';
    $html .= '<tbody>';

    if (!empty($ledgerRows)) {
        $sl = 1;
        foreach ($ledgerRows as $ledgerRow) {
            $createddate = !empty($ledgerRow['createddate']) ? date('d-m-Y', strtotime($ledgerRow['createddate'])) : '';
            $reference = $ledgerRow['particulars'] ?? '';
            $particulars = $ledgerRow['invoice_no'] ?? '';
            $dr = (float)($ledgerRow['dr'] ?? 0);
            $cr = (float)($ledgerRow['cr'] ?? 0);
            $balance = (float)($ledgerRow['bal'] ?? 0);

            $html .= '<tr>';
            $html .= '<td align="center">' . $sl++ . '</td>';
            $html .= '<td align="center">' . $createddate . '</td>';
            $html .= '<td align="center">' . htmlspecialchars($reference) . '</td>';
            $html .= '<td align="center">' . htmlspecialchars($particulars) . '</td>';
            $html .= '<td align="right">&#8377;' . number_format($dr, 2) . '</td>';
            $html .= '<td align="right">&#8377;' . number_format($cr, 2) . '</td>';
            $html .= '<td align="right">&#8377;' . number_format($balance, 2) . '</td>';
            $html .= '</tr>';
        }
    } else {
        $html .= '<tr><td colspan="7" style="text-align:center;">No transaction found</td></tr>';
    }

    $html .= '</tbody></table>';

    $html .= '<h3>Inprocess Amount (Debtor)</h3>';
    $html .= '<table>';
    $html .= '<thead>';
    $html .= '<tr>';
    $html .= '<th>S/N</th>';
    $html .= '<th>DO No</th>';
    $html .= '<th>Customer Name</th>';
    $html .= '<th>Created On</th>';
    $html .= '<th>Amount</th>';
    $html .= '</tr>';
    $html .= '</thead>';
    $html .= '<tbody>';

    $inprocessTotal = 0;
    if (!empty($inprocessRows)) {
        $sl = 1;
        foreach ($inprocessRows as $inprocessRow) {
            $amount = (float)($inprocessRow['pending_amount'] ?? 0);
            $inprocessTotal += $amount;

            $html .= '<tr>';
            $html .= '<td align="center">' . $sl++ . '</td>';
            $html .= '<td align="center">' . htmlspecialchars($inprocessRow['so_no'] ?? '') . '</td>';
            $html .= '<td align="center">' . htmlspecialchars($inprocessRow['companynm'] ?? $customer_name) . '</td>';
            $html .= '<td align="center">' . htmlspecialchars($inprocessRow['created_on'] ?? '') . '</td>';
            $html .= '<td align="right">&#8377;' . number_format($amount, 2) . '</td>';
            $html .= '</tr>';
        }
    } else {
        $html .= '<tr><td colspan="5" style="text-align:center;">No records found</td></tr>';
    }

    $html .= '<tr class="total-row">';
    $html .= '<td colspan="4" align="right"><strong>Total</strong></td>';
    $html .= '<td align="right"><strong>&#8377;' . number_format(!empty($inprocessRows) ? $inprocessTotal : $inprocessAmount, 2) . '</strong></td>';
    $html .= '</tr>';
    $html .= '</tbody></table>';
    $html .= '<div style="margin-top: 30px; text-align: center; font-size: 9px; color: #666; border-top: 1px solid #ccc; padding-top: 10px;">';
    $html .= 'Downloaded On: ' . date('d-m-Y H:i:s');
    $html .= '</div>';

    ob_end_clean();

    try {
        // mPDF v7/v8 (Composer/PSR-4) — class is \Mpdf\Mpdf and takes a config ARRAY
        $mpdf = new \Mpdf\Mpdf([
            'mode'              => 'c',
            'format'            => 'A4-L',
            'default_font_size' => 0,
            'default_font'      => 'Arial',
            'margin_left'       => 10,
            'margin_right'      => 10,
            'margin_top'        => 10,
            'margin_bottom'     => 10,
            'margin_header'     => 9,
            'margin_footer'     => 9,
            'orientation'       => 'L',
        ]);

        $mpdf->SetDisplayMode('fullpage');
        $mpdf->SetFooter('{PAGENO}');

        $customCss = '
            body {
                font-family: Arial, sans-serif;
                font-size: 10px;
            }
            h2, h3 {
                text-align: center;
                margin-bottom: 12px;
                color: #333;
            }
            table {
                width: 100%;
                border: 1px solid black;
                border-collapse: collapse;
                margin-top: 10px;
                margin-bottom: 16px;
            }
            th, td {
                border: 1px solid black;
                padding: 6px;
                font-size: 9px;
            }
            th {
                background-color: #d9e7f0;
                color: #333;
                font-weight: bold;
                text-align: center;
            }
            .summary-table td {
                width: 20%;
                vertical-align: top;
            }
            .section-meta td {
                background-color: #fff8dc;
            }
            .total-row td {
                background-color: #f5f5f5;
                font-weight: bold;
            }
        ';

        $mpdf->WriteHTML($customCss, \Mpdf\HTMLParserMode::HEADER_CSS);
        $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
        $mpdf->Output('Manufacturing_Debtor_Details_' . $cust_id . '.pdf', \Mpdf\Output\Destination::DOWNLOAD);
    } catch (\Mpdf\MpdfException $e) {
        ob_end_clean();
        header('Content-Type: text/plain');
        echo 'mPDF Error: ' . $e->getMessage();
    } catch (\Exception $e) {
        ob_end_clean();
        header('Content-Type: text/plain');
        echo 'Error generating PDF: ' . $e->getMessage();
    }

    exit();
?>