<?php 
    if (ob_get_level()) {
        ob_end_clean();
    }
    ob_start();
    require_once('../../auth.php');
    require_once('../../config.php'); 
    include_once('../../mpdf/mpdf/vendor/autoload.php');
    require_once(__DIR__ . '/manufacturing_debtor_calculation_ajax.php');

    // ini_set('display_errors', 1);
    // error_reporting(E_ALL);

    $wherecon  = "";
    $havingcon = "";
    $havingArr = [];
        
    $orgid     = isset($_REQUEST['orgid']) ? $_REQUEST['orgid'] : '';
    $prjId     = isset($_REQUEST['prjId']) ? $_REQUEST['prjId'] : '';
    $prj_type  = isset($_REQUEST['prj_type']) ? $_REQUEST['prj_type'] : '';
    $prj_val   = isset($_REQUEST['prj_val']) ? $_REQUEST['prj_val'] : '';
    $prj_crdit = isset($_REQUEST['prj_crdit']) ? $_REQUEST['prj_crdit'] : '';
    $from_dt   = isset($_REQUEST['from_dt']) ? $_REQUEST['from_dt'] : '';
    $to_dt     = isset($_REQUEST['to_dt']) ? $_REQUEST['to_dt'] : '';
    $searchall = isset($_REQUEST['searchall']) ? trim($_REQUEST['searchall']) : '';

    // Treat literal "undefined" strings (sent by JS when a field is missing) as empty
    if ($prj_type === 'undefined') $prj_type = '';
    if ($prj_val === 'undefined')  $prj_val  = '';
    if ($prj_crdit === 'undefined') $prj_crdit = '';

    if ($orgid != ""){
        $wherecon .= " AND fob.`orgnsn`='$orgid' ";
    }
    if ($prjId != ""){
        $wherecon .= " AND fob.`prj_name`='$prjId' ";
    }
    if ($prj_type != ""){
        $wherecon .= " AND p.`ptype`='$prj_type' ";
    }
    if ($prj_val != "") {
        $havingArr[] = "opnbalamt = '$prj_val'";
    }
    if ($prj_crdit != "") {
        $havingArr[] = "total_credit = '$prj_crdit'";
    }

    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt)) . " 00:00:00";
        $tdt = date('Y-m-d', strtotime($to_dt)) . " 23:59:59";
        $wherecon .= " AND fob.created_on BETWEEN '$fdt' AND '$tdt' ";
    } else if ($from_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt)) . " 00:00:00";
        $wherecon .= " AND fob.created_on >= '$fdt' ";
    } else if ($to_dt != '') {
        $tdt = date('Y-m-d', strtotime($to_dt)) . " 23:59:59";
        $wherecon .= " AND fob.created_on <= '$tdt' ";
    }

    if ($searchall != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date !== false) {
                $searchall1 = $date->format('Y-m-d');
                $wherecon .= " AND (date(fob.created_on) = '" . $searchall1 . "') ";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            $clean_search = str_replace(',', '', $searchall);
            if (is_numeric($clean_search)) {
                $havingArr[] = "(
                    opnbalamt = '$clean_search' OR
                    total_credit = '$clean_search' OR
                    total_debit = '$clean_search'
                )";
            } else {
                $wherecon .= " AND (
                    p.`pname` LIKE '%$searchall%' OR
                    fc.`companynm` LIKE '%$searchall%' OR
                    fgs.`subtypenm` LIKE '%$searchall%' OR
                    o.`organisation` LIKE '%$searchall%'
                )";
            }
        }
    }

    if (!empty($havingArr)) {
        $havingcon = " HAVING " . implode(" AND ", $havingArr);
    }

    $test = "SELECT 
                fc.`id` AS customer_id,
                COALESCE(o.`organisation`, '') AS organisation,
                COALESCE(p.`pname`, '') AS prj_nm,
                COALESCE(fc.`companynm`, '') AS customer_nm,
                COALESCE(fgs.`subtypenm`, '') AS ptype,
                fob.`created_on`
            FROM `fin_customers` fc
            INNER JOIN `fin_opening_balance` fob ON fob.`seltypname` = fc.`id` AND fob.`status` = '1'
            LEFT JOIN `prj_organisation` o ON o.`id` = fob.`orgnsn`
            LEFT JOIN `prj_project` p ON p.`id` = fob.`prj_name`
            LEFT JOIN `fin_grouping_subtype` fgs ON fgs.`id` = fc.`group_subtype`
            LEFT JOIN `adjustment_entry_details` aed ON aed.`nm` = CONCAT(fob.`id`, '') AND aed.`status` = 1
            WHERE fc.`cust_status` = '1' AND fc.`group_subtype` = 11 $wherecon
            GROUP BY fc.`id`, fc.`companynm`, fc.`group_subtype`, fgs.`subtypenm`, o.`organisation`, p.`pname`, fob.`created_on`
            $havingcon
            ORDER BY fc.`id` DESC";

    $result = mysqli_query($con, $test);

    if ($result === false) {
        ob_end_clean();
        header('Content-Type: text/plain');
        echo 'Query Error: ' . mysqli_error($con);
        exit();
    }

    $total_data = mysqli_num_rows($result);
    
    $html = '
    <h2> Manufacturing Debtor Report</h2>
    
    <table> 
        <thead>
            <tr>
                <th>Sl. No.</th>
                <th>Organization</th>
                <th>Project Name</th>
                <th>Customer Name</th>
                <th>Type</th>
                <th>Debtor Credit Limit</th>
                <th>Debit Credit Balance</th>
                <th>Inprocess Amount (Debtor)</th>
                <th>Customer Balance</th>
            </tr>
        </thead>
        <tbody>';
        
    if ($total_data > 0) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {
            $customer_id = $fetch->customer_id;
            $orgNm = $fetch->organisation;
            $prj_nm = $fetch->prj_nm;
            $customer_nm = $fetch->customer_nm;
            $ptype = $fetch->ptype;

            $creditLimitDetails = getDebtorCreditLimitDetails($con, $customer_id); // from manufacturing_debtor_calculation_ajax.php
            $creditLimit = (float)($creditLimitDetails['amount'] ?? 0);

            $drCrBalance = getDebitCreditBalanceValue($con, $customer_id); // from manufacturing_debtor_calculation_ajax.php
            $inprocessAmount = getInprocessAmountValue($con, $customer_id); // from manufacturing_debtor_calculation_ajax.php
            $customerBalance = ($creditLimit + $drCrBalance) - $inprocessAmount;
            $customerBalanceText = formatCustomerBalanceValue($customerBalance); // from manufacturing_debtor_calculation_ajax.php
            
            $html .= '<tr>
                <td>' . $i . '</td>
                <td>' . htmlspecialchars($orgNm) . '</td>
                <td>' . htmlspecialchars($prj_nm) . '</td>
                <td>' . htmlspecialchars($customer_nm) . '</td>
                <td>' . htmlspecialchars($ptype) . '</td>
                <td>' . number_format($creditLimit, 2) . ' Cr</td>
                <td>' . formatDrCrValue($drCrBalance) . '</td>
                <td>' . number_format($inprocessAmount, 2) . ' Dr</td>
                <td>' . $customerBalanceText . '</td>
            </tr>';
            
            $i++;
        }
    } else {
        $html .= '<tr><td colspan="9" style="text-align:center;">No records found</td></tr>';
    }
    
    $html .= '</tbody></table>';
    ob_end_clean();
    
    try {
        // mPDF v7/v8 (Composer/PSR-4) — class is \Mpdf\Mpdf and takes a config ARRAY,
        // not the old comma-separated positional arguments.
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
            }
            h2 {
                text-align: center;
                margin-bottom: 20px;
                color: #333;
            }
            table {
                width: 100%;
                border: 1px solid black;
                border-collapse: collapse;
                margin-top: 10px;
            }
            th, td {
                border: 1px solid black;
                padding: 5px;
                font-size: 9px;
            }
            th {
                background-color: #d9e7f0;
                color: #333;
                font-weight: bold;
            }
            tr:nth-child(even) {
                background-color: #f2f2f2;
            }
        ';
        
        $mpdf->WriteHTML($customCss, \Mpdf\HTMLParserMode::HEADER_CSS);
        $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
        $mpdf->Output('Manufacturing_Debtor_Report.pdf', \Mpdf\Output\Destination::DOWNLOAD);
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