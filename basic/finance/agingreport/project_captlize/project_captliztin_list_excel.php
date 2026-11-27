<?php 
    ob_start();
    $filename = "Project_Capitalization_Report.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv");
    header("Pragma: no-cache");
    header("Expires: 0");

    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    require_once('calculation_ajax.php'); 
    
    
    //============ get Date Function 
    function timeAgoFull($datetime){
        if (empty($datetime)) return '';

        $created = new DateTime($datetime);
        $now     = new DateTime();

        $diff = $created->diff($now);

        $result = [];

        if ($diff->y > 0) {
            $result[] = $diff->y . ' year' . ($diff->y > 1 ? 's' : '');
        }
        if ($diff->m > 0) {
            $result[] = $diff->m . ' month' . ($diff->m > 1 ? 's' : '');
        }
        if ($diff->d > 0) {
            $result[] = $diff->d . ' day' . ($diff->d > 1 ? 's' : '');
        }

        if (empty($result)) {
            return 'Today';
        }

        return implode(' ', $result) . ' ago';
    }
    

    error_reporting(E_ALL);
    $output = fopen('php://output', 'w');
    $lineData = ["Sl. No.","Organization","Project Name","Project Type","Project Value","Creation Date","Duration","Project Credit Limit","Inprocess Amount","Total Amount Paid","Total Collection","Debit/Credit Balance","Limit Available"];
    fputcsv($output, $lineData);
    
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $wherecon   = "";
    $wherecon1  = "";
    $havingcon  = "";
    $havingArr  = [];
        
    $orgid     = $_POST['orgid'];
    $prjId     = $_POST['prjId'];
    $prj_type  = $_POST['prj_type'];
    $prj_val   = $_POST['prj_val'];
    $prj_crdit = $_POST['prj_crdit'];
    $from_dt   = $_POST['from_dt'];
    $to_dt     = $_POST['to_dt'];
    $searchall = trim($_POST['searchall']);

    //--Orgnisation Name
    if ($orgid != ""){
        $wherecon .= " AND p.`ptype_org`='$orgid' ";
    }
    //--Project Name
    if ($prjId != ""){
        $wherecon .= " AND p.`id`='$prjId' ";
    }
    //-- Proect Type 
    if ($prj_type != ""){
        $wherecon .= " AND p.`ptype`='$prj_type' ";
    }
    //--Project value
    if ($prj_val != "") {
        $havingArr[] = "total_projectval = '$prj_val'";
    }
    
    //--Project Credit limit 
    if ($prj_crdit != "") {
        $havingArr[] = "proj_credit_amount = '$prj_crdit'";
    }
    
    //-- Date wise filter
    if ($from_dt != '' && $to_dt != '') {

        $fdt = date('Y-m-d', strtotime($from_dt)) . " 00:00:00";
        $tdt = date('Y-m-d', strtotime($to_dt)) . " 23:59:59";
        $wherecon .= " AND p.created_on BETWEEN '$fdt' AND '$tdt' ";
    
    } else if ($from_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt)) . " 00:00:00";
        $wherecon .= " AND p.created_on >= '$fdt' ";
    } else if ($to_dt != '') {
        $tdt = date('Y-m-d', strtotime($to_dt)) . " 23:59:59";
        $wherecon .= " AND p.created_on <= '$tdt' ";
    }

    //- for all search
    if ($searchall != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date !== false) {
                // Successfully parsed the date
                $searchall1 = $date->format('Y-m-d');
                $wherecon .= " AND (date(p.created_on) = '" . $searchall1 . "') ";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            $clean_search = str_replace(',', '', $searchall);
        
            if (is_numeric($clean_search)) {
                $havingArr[] = "(
                    total_projectval = '$clean_search' OR
                    proj_credit_amount = '$clean_search'
                )";
            } else {
                $wherecon .= " AND (
                    p.`pname` LIKE '%$searchall%' OR
                    p.`ptype` LIKE '%$searchall%' OR
                    o.organisation LIKE '%$searchall%'
                )";
            }
        }
    }
    //-- Build HAVING condition
    if (!empty($havingArr)) {
        $havingcon = " HAVING " . implode(" AND ", $havingArr);
    }      
    $col = $_POST['col'];
    $ord = $_POST['ord'];

    // ===== For getting Inprocess Amount,Total Amount Paid, Total Collection, Debit/Credit Balance, Limit Available =====
    function getProjectCalculatedValues($prj_id) {
        $url_data = SITE_URL . '/basic/finance/payment/VendorPayreq/getdetailsonamnt.php';
        
        $post_data = http_build_query([
            'action' => 'getProjectReportValueNew',
            'p_id'   => $prj_id,
        ]);

        $context = stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $post_data,
                'timeout' => 30,
            ]
        ]);

        $raw    = @file_get_contents($url_data, false, $context);
        $parsed = $raw ? @json_decode($raw, true) : null;

        if ($parsed) {
            return [
                'total_inprocessAmnt'   => $parsed['totals']['A_GrandTotalPending']    ?? '',
                'totalPaid'             => $parsed['totals']['G_ApprovedAssignment']    ?? '',
                'totalCollection'       => $parsed['ProjectDtls']['totalCollAmt']       ?? '',
                'balance_sw'            => $parsed['totals']['sprjWiseDRCRBalance_sw']  ?? '',
                'total_limitAvail_Amnt' => $parsed['totals']['GrandTotSuprjBalance_SW'] ?? '',
            ];
        }

        // Return empty defaults if API fails
        return [
            'total_inprocessAmnt'   => '',
            'totalPaid'             => '',
            'totalCollection'       => '',
            'balance_sw'            => '',
            'total_limitAvail_Amnt' => '',
        ];
    }

    $test = "SELECT p.`id` AS prj_id, p.`pname`, p.`ptype`,p.`ptype_org`, p.`created_on`, o.`id` AS org_id, COALESCE(o.organisation, '') AS organisation, pv.`id` AS valuation_id, SUM(pv.project_value) AS total_projectval, COALESCE(pcrl.credit_amount, 0) AS proj_credit_amount FROM `prj_project` p 
        LEFT JOIN `prj_organisation` o ON o.id = NULLIF(p.ptype_org, '') 
        LEFT JOIN `prj_valuation` pv ON pv.`project_id` = p.`id` 
        LEFT JOIN `project_cr_limit` pcrl ON pcrl.id = ( SELECT pc2.id FROM project_cr_limit pc2 WHERE pc2.project_id = p.id AND pc2.status = 1 AND pc2.credit_type = '1' AND CURDATE() BETWEEN pc2.form_date AND pc2.exp_date  ORDER BY pc2.exp_date DESC LIMIT 1 )
        WHERE p.`status` ='1' $wherecon GROUP BY p.id $havingcon ORDER BY p.`id` DESC ";

    $result = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result);

    if ($total_data > 0) {
        
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {
            $prj_id        = $fetch->prj_id;
            $prj_nm        = $fetch->pname;
            $org_id        = $fetch->org_id;
            $orgNm         = $fetch->organisation;
            $ptype         = $fetch->ptype;
            
            $total_projectval = !empty($fetch->total_projectval) ? (float)$fetch->total_projectval : 'Not available';
            $created_on    = !empty($fetch->created_on) ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '';
            $durtin_dt     = date('Y-m-d', strtotime($fetch->created_on));
            $duratin_ago   = timeAgoFull($durtin_dt);
            $proj_credit_amount = $fetch->proj_credit_amount;

            // ---- for all calculation amount ----
            $calc = getProjectCalculatedValues($prj_id);
            
            $totalPaid = $calc['totalPaid'];
            
            //---- Total Collection            
            $totalCollection = $calc['totalCollection'];
        
            $DRCRbalance_sw = $calc['balance_sw'];
            
            $total_inprocessAmnt = $calc['total_inprocessAmnt'];

            $total_limitAvail_Amnt = $calc['total_limitAvail_Amnt'];

            
            $lineData = [$i, $orgNm, $prj_nm, $ptype, $total_projectval, $created_on, $duratin_ago, $proj_credit_amount,$total_inprocessAmnt, $totalPaid,$totalCollection, $DRCRbalance_sw,$total_limitAvail_Amnt];

        
            fputcsv($output, $lineData);
            $i++;

        }
    }
    fclose($output);
    ob_end_flush();
    exit();
?>