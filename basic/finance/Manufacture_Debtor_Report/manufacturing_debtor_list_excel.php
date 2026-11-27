<?php 
    ob_start();
    $filename = "Manufacturing_Debtor_Report.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv");
    header("Pragma: no-cache");
    header("Expires: 0");

    require_once('../../auth.php');
    require_once('../../config.php'); 
    require_once(__DIR__ . '/manufacturing_debtor_calculation_ajax.php');

    $output = fopen('php://output', 'w');
    $lineData = ["Sl. No.","Organization","Project Name","Customer Name","Type","Debtor Credit Limit","Debit Credit Balance","Inprocess Amount (Debtor)","Customer Balance"];
    fputcsv($output, $lineData);
    
    $wherecon  = "";
    $havingcon = "";
    $havingArr = [];
        
    $orgid     = isset($_POST['orgid']) ? $_POST['orgid'] : '';
    $prjId     = isset($_POST['prjId']) ? $_POST['prjId'] : '';
    $prj_type  = isset($_POST['prj_type']) ? $_POST['prj_type'] : '';
    $prj_val   = isset($_POST['prj_val']) ? $_POST['prj_val'] : '';
    $prj_crdit = isset($_POST['prj_crdit']) ? $_POST['prj_crdit'] : '';
    $from_dt   = isset($_POST['from_dt']) ? $_POST['from_dt'] : '';
    $to_dt     = isset($_POST['to_dt']) ? $_POST['to_dt'] : '';
    $searchall = isset($_POST['searchall']) ? trim($_POST['searchall']) : '';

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
    $total_data = $result ? mysqli_num_rows($result) : 0;

    if ($total_data > 0) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {
            $customer_id = $fetch->customer_id;
            $orgNm = $fetch->organisation;
            $prj_nm = $fetch->prj_nm;
            $customer_nm = $fetch->customer_nm;
            $ptype = $fetch->ptype;
            $creditLimitDetails = getDebtorCreditLimitDetails($con, $customer_id);// from manufacturing_debtor_ajax.php page
            $creditLimit = (float)($creditLimitDetails['amount'] ?? 0);
            $drCrBalance = getDebitCreditBalanceValue($con, $customer_id);// from manufacturing_debtor_ajax.php page
            $inprocessAmount = getInprocessAmountValue($con, $customer_id);// from manufacturing_debtor_ajax.php page
            $customerBalance = ($creditLimit + $drCrBalance) - $inprocessAmount;
            $customerBalanceText = formatCustomerBalanceValue($customerBalance);// from manufacturing_debtor_ajax.php page

            $lineData = [$i, $orgNm, $prj_nm, $customer_nm, $ptype, number_format($creditLimit, 2) . ' Cr', formatDrCrValue($drCrBalance), number_format($inprocessAmount, 2) . ' Dr', $customerBalanceText];
            fputcsv($output, $lineData);
            $i++;
        }
    }

    fclose($output);
    ob_end_flush();
    exit();
?>