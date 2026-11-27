<?php 
    if (ob_get_level()) {
        ob_end_clean();
    }
    ob_start();
    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    include_once("../../../mpdf/mpdf/mpdf.php");
    require_once('calculation_ajax.php');
    
    // Disable error display to prevent output corruption
    ini_set('display_errors', 0);
    error_reporting(0);
    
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
    
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $wherecon   = "";
    $wherecon1  = "";
    $havingcon  = "";
    $havingArr  = [];
        
    $orgid     = $_REQUEST['orgid'];
    $prjId     = $_REQUEST['prjId'];
    $prj_type  = $_REQUEST['prj_type'];
    $prj_val   = $_REQUEST['prj_val'];
    $prj_crdit = $_REQUEST['prj_crdit'];
    $from_dt   = $_REQUEST['from_dt'];
    $to_dt     = $_REQUEST['to_dt'];
    $searchall = trim($_REQUEST['searchall']);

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
    $col = $_REQUEST['col'];
    $ord = $_REQUEST['ord'];
    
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
        WHERE p.`status` ='1' $wherecon GROUP BY p.id $havingcon ORDER BY p.`id` DESC";

    $result = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result);
    
    $html = '
    <h2> Project Capitalization Report</h2>
    
    <table> 
        <thead>
            <tr>
                <th>Sl. No.</th>
                <th>Organization</th>
                <th>Project Name</th>
                <th>Project Type</th>
                <th>Project Value</th>
                <th>Creation Date</th>
                <th>Duration</th>
                <th>Project Credit Limit</th>
                <th>Inprocess Amount</th>
                <th>Total Amount Paid</th>
                <th>Total Collection</th>
                <th>Debit/Credit Balance</th>
                <th>Limit Available</th>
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
            
            // ---- for all calculation amount ----
            $calc = getProjectCalculatedValues($prj_id);
            
            $totalPaid = $calc['totalPaid'];
            
            //---- Total Collection            
            $totalCollection = $calc['totalCollection'];
        
            $DRCRbalance_sw = $calc['balance_sw'];
            
            $total_inprocessAmnt = $calc['total_inprocessAmnt'];

            $total_limitAvail_Amnt = $calc['total_limitAvail_Amnt'];
            
            $html .= '<tr>
                <td>' . $i . '</td>
                <td>' . $orgNm . '</td>
                <td>' . $prj_nm . '</td>
                <td>' . $ptype . '</td>
                <td>' . $total_projectval . '</td>
                <td>' . $created_on . '</td>
                <td>' . $duratin_ago . '</td>
                <td>' . $proj_credit_amount . '</td>
                <td>' . $total_inprocessAmnt . '</td>
                <td>' . $totalPaid . '</td>
                <td>' . $totalCollection . '</td>
                <td>' . $DRCRbalance_sw . '</td>
                <td>' . $total_limitAvail_Amnt . '</td>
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
        $mpdf = new mPDF('c', 'A4-L', 0, 'Arial', 10, 10, 10, 10, 9, 9, 'L');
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
        
        $mpdf->Output('Project_Capitalization_Report.pdf', 'D');
        
    } catch (Exception $e) {
        // If PDF generation fails, output error
        header('Content-Type: text/plain');
        echo 'Error generating PDF: ' . $e->getMessage();
    }
    
    exit();
?>