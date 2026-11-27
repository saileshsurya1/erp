<?php 

    if (ob_get_level()) {
        ob_end_clean();
    }
    ob_start();
    require_once('../auth.php');
    require_once('../config.php'); 
    //  ini_set('display_errors', 1);
    // error_reporting(E_ALL);
    include_once('../mpdf/mpdf/vendor/autoload.php');
    // require_once('calculation_ajax.php');
    
    // Disable error display to prevent output corruption
   
    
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
    
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $wherecon   = "";
    $wherecon1  = "";
    $havingcon  = "";
    $havingArr  = [];
        
    $orgid     = $_REQUEST['orgid'];
    $prjId     = $_REQUEST['prjId'];
    $prj_type  = $_REQUEST['prj_type'];
   
    $from_dt   = $_REQUEST['from_dt'];
    $to_dt     = $_REQUEST['to_dt'];
    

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
            'totalPaid'             => '',
            'totalCollection'       => '',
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
    
    $html = '
    <h2> Project Capitalization Report</h2>
    
    <table> 
        <thead>
            <tr>
                <th>Sl. No.</th>
                <th>Project Name</th>
                <th>Project Type</th>
                <th>Organization</th>
                <th>Project Value</th>
                <th>Opening Balance</th>
                <th>Total Amount Paid / Debit</th>
                <th>Total Collection / Credit</th>
                <th>Closing Balance</th>
            </tr>
        </thead>
        <tbody>';
        
    if ($total_data > 0) {
        
        $i = 1;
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
            
            $html .= '<tr>
                <td>' . $i . '</td>
                <td>' . $prj_nm . '</td>
                <td>' . $ptype . '</td>
                <td>' . $orgNm . '</td>
                <td>' . $total_projectval . '</td>
                <td>' . $openingBalance_sw . '</td>
                <td>' . $totalPaid . '</td>
                <td>' . $totalCollection . '</td>
                <td>' . $DRCRbalance_sw . '</td>
            </tr>';
            
            $i++;
        }
    } else {
        $html .= '<tr><td colspan="13" style="text-align:center;">No records found</td></tr>';
    }
    
    $html .= '</tbody></table>';
    //echo $html;exit;
    // Clear output buffer
    ob_end_clean();
    
    // Create PDF using mPDF
    try {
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
        $mpdf->setFooter('{PAGENO}');
        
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
        
        $mpdf->WriteHTML($customCss, 1);
        $mpdf->WriteHTML($html, 2);
        
        $mpdf->Output('Projectwise_ledger_Report.pdf', 'D');
        
    } catch (Exception $e) {
        // If PDF generation fails, output error
        header('Content-Type: text/plain');
        echo 'Error generating PDF: ' . $e->getMessage();
    }
    
    exit();
?>