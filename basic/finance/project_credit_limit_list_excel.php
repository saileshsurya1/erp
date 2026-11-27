<?php 
    ob_start();
    $filename = "Project_Capitalization_Report.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv");
    header("Pragma: no-cache");
    header("Expires: 0");

    require_once('../auth.php');
    require_once('../config.php'); 

    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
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

    // ---- Dr/Cr formatting helper ----
    function formatDRCR($val) {
        $val = (float)$val;
        return number_format(abs($val), 2) . ($val < 0 ? ' Dr' : ($val > 0 ? ' Cr' : ''));
    }

    error_reporting(E_ALL);
    $output = fopen('php://output', 'w');
    $lineData = ["Sl. No.","Project Name","Project Type","Organization","Project Value","Project Credit Limit","Opening Balance","Total Amount Paid","Total Collection","Closing Balance"];
    fputcsv($output, $lineData);
    
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $wherecon   = "";
    $wherecon1  = "";
    $havingcon  = "";
    $havingArr  = [];
        
    $orgid     = $_POST['orgid'];
    $prjId     = $_POST['prjId'];
    $prj_type  = $_POST['prj_type'];
    
    $from_dt   = $_POST['from_dt'];
    $to_dt     = $_POST['to_dt'];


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

    // ===== For getting Inprocess Amount,Total Amount Paid, Total Collection, Debit/Credit Balance, Limit Available =====
    function getProjectCalculatedValues($prj_id, $from_dt, $to_dt) {
        $url_data = SITE_URL . '/basic/finance/getcrdrbalance.php';
        
        $post_data = http_build_query([
            'action' => 'getProjectReportValueNew',
            'p_id'   => $prj_id,
            'from_dt' => $from_dt,
            'to_dt' => $to_dt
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
                'totalPaid'             => (float)($parsed['totals']['A_ApprovedAssignment'] ?? 0),
                'totalCollection'       => (float)($parsed['ProjectDtls']['totalCollAmt'] ?? 0),
                'balance_raw'           => (float)($parsed['totals']['sprjWiseDRCRBalance'] ?? 0),
                'balance_sw'            => $parsed['totals']['sprjWiseDRCRBalance_sw']  ?? ''
            ];
        }

        // Return empty defaults if API fails
        return [
            'totalPaid'             => 0,
            'totalCollection'       => 0,
            'balance_raw'           => 0,
            'balance_sw'            => '',
        ];
    }

    $test = "SELECT p.`id` AS prj_id, p.`pname`, p.`ptype`,p.`ptype_org`, p.`created_on`, o.`id` AS org_id, COALESCE(o.organisation, '') AS organisation, pv.`id` AS valuation_id, SUM(pv.project_value) AS total_projectval, COALESCE(pcrl.credit_amount, 0) AS proj_credit_amount FROM `prj_project` p 
        LEFT JOIN `prj_organisation` o ON o.id = NULLIF(p.ptype_org, '') 
        LEFT JOIN `prj_valuation` pv ON pv.`project_id` = p.`id` 
        LEFT JOIN `project_cr_limit` pcrl ON pcrl.id = ( SELECT pc2.id FROM project_cr_limit pc2 WHERE pc2.project_id = p.id AND pc2.status = 1 AND pc2.credit_type = '1' AND CURDATE() BETWEEN pc2.form_date AND pc2.exp_date  ORDER BY pc2.exp_date DESC LIMIT 1 )
        WHERE p.`status` ='1' $wherecon GROUP BY p.id  ORDER BY p.`id` DESC ";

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

            // ---- Opening Balance: 2000-01-01 se (from_dt - 1 day) tak ----
            $openingBalance = 0;
            $openingBalance_sw = '0.00';
            if (!empty($from_dt)) {
                $openingToDt = date('Y-m-d', strtotime($from_dt . ' -1 day'));
                $openingCalc = getProjectCalculatedValues($prj_id, '2000-01-01', $openingToDt);
                $openingBalance = $openingCalc['balance_raw'];
                $openingBalance_sw = formatDRCR($openingBalance);
            }

            // ---- Period calculation (from_dt to to_dt) ----
            $calc = getProjectCalculatedValues($prj_id, $from_dt, $to_dt);
            
            $totalPaid = $calc['totalPaid'];
            
            //---- Total Collection            
            $totalCollection = $calc['totalCollection'];

            // ---- Closing Balance = Opening + Credit(Collection) - Debit(Paid) ----
            // $closingBalance = $totalCollection - $totalPaid;
            // $DRCRbalance_sw = formatDRCR($closingBalance);
            $DRCRbalance_sw = $calc['balance_sw'];
            
            
            $lineData = [$i, $prj_nm, $ptype, $orgNm, $total_projectval, $proj_credit_amount, $openingBalance_sw, $totalPaid, $totalCollection, $DRCRbalance_sw];

        
            fputcsv($output, $lineData);
            $i++;

        }
    }
    fclose($output);
    ob_end_flush();
    exit();
?>