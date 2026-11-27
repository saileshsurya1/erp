<?php 
    require_once('../../auth.php');
    require_once('../../config.php'); 
    require_once(__DIR__ . '/../dbFunctions.php');
    require_once(__DIR__ . '/manufacturing_debtor_calculation_ajax.php');

    // ini_set('display_errors', 1);
    // ini_set('display_startup_errors', 1);
    // error_reporting(E_ALL);

    function getInprocessDetailRowsForExcel($con, $cust_id)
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

    $inprocessRows = getInprocessDetailRowsForExcel($con, $cust_id);

    // Set headers for CSV download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="Manufacturing_Debtor_Details_' . $cust_id . '_' . date('Y-m-d') . '.csv"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');

    // Add BOM for UTF-8
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    // Write Debtor Summary
    fputcsv($output, ['MANUFACTURING DEBTOR DETAILS REPORT']);
    fputcsv($output, []);
    fputcsv($output, ['CUSTOMER INFORMATION']);
    fputcsv($output, ['Customer Name', $customer_name]);
    fputcsv($output, []);
    fputcsv($output, ['Credit Limit', number_format($creditLimit, 2) . ' Cr']);
    fputcsv($output, ['Debit/Credit Balance', formatDrCrValue($drCrBalance)]);
    fputcsv($output, ['Inprocess Amount', number_format($inprocessAmount, 2) . ' Dr']);
    fputcsv($output, ['Customer Balance', formatCustomerBalanceValue($customerBalance)]);
    fputcsv($output, []);

    // Write Ledger Statement
    fputcsv($output, ['DEBIT/CREDIT BALANCE DETAILS']);
    fputcsv($output, ['Customer Name', $customer_name]);
    fputcsv($output, ['Organisation', $organisation]);
    fputcsv($output, ['Period', $fromdate . ' to ' . $todate]);
    fputcsv($output, ['Opening Balance', $openingBalance]);
    fputcsv($output, []);

    $headers = ['S/N', 'Date', 'Reference', 'Particulars', 'Debit', 'Credit', 'Balance'];
    fputcsv($output, $headers);

    if (!empty($ledgerRows)) {
        $sl = 1;
        foreach ($ledgerRows as $ledgerRow) {
            $createddate = !empty($ledgerRow['createddate']) ? date('d-m-Y', strtotime($ledgerRow['createddate'])) : '';
            $reference = $ledgerRow['particulars'] ?? '';
            $particulars = $ledgerRow['invoice_no'] ?? '';
            $dr = (float)($ledgerRow['dr'] ?? 0);
            $cr = (float)($ledgerRow['cr'] ?? 0);
            $balance = (float)($ledgerRow['bal'] ?? 0);

            fputcsv($output, [
                $sl++,
                $createddate,
                $reference,
                $particulars,
                number_format($dr, 2),
                number_format($cr, 2),
                number_format($balance, 2)
            ]);
        }
    } else {
        fputcsv($output, ['No transaction found']);
    }
    fputcsv($output, []);

    // Write Inprocess Amount Details
    fputcsv($output, ['INPROCESS AMOUNT (DEBTOR) DETAILS']);
    fputcsv($output, []);

    $headers2 = ['S/N', 'DO Number', 'Customer Name', 'Created Date', 'Amount'];
    fputcsv($output, $headers2);

    $inprocessTotal = 0;
    if (!empty($inprocessRows)) {
        $sl = 1;
        foreach ($inprocessRows as $inprocessRow) {
            $amount = (float)($inprocessRow['pending_amount'] ?? 0);
            $inprocessTotal += $amount;

            fputcsv($output, [
                $sl++,
                $inprocessRow['so_no'] ?? '',
                $inprocessRow['companynm'] ?? $customer_name,
                $inprocessRow['created_on'] ?? '',
                number_format($amount, 2)
            ]);
        }
    } else {
        fputcsv($output, ['No records found']);
    }

    fputcsv($output, ['', '', '', 'TOTAL', number_format(!empty($inprocessRows) ? $inprocessTotal : $inprocessAmount, 2)]);
    fputcsv($output, []);
    fputcsv($output, ['Downloaded On: ' . date('d-m-Y H:i:s')]);

    fclose($output);
    exit();
?>