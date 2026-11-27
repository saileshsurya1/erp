<?php 
    if (ob_get_level()) {
        ob_end_clean();
    }
    ob_start();
    require_once('../../auth.php');
    require_once('../../config.php'); 
    include_once("../../mpdf/mpdf/mpdf.php");
    
    // Disable error display to prevent output corruption
    ini_set('display_errors', 0);
    error_reporting(0);
    
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $wherecon = "";
    $havingcon = "";
        
    $pdate     = date('Y-m-d'); 
    $orgid     = $_REQUEST['orgid'];
    $acc_nm    = $_REQUEST['acc_nm'];
    $accNo     = $_REQUEST['accNo'];
    $bnkNm     = $_REQUEST['bnkNm'];
    $brnchNm   = $_REQUEST['brnchNm'];
    $acctyp    = $_REQUEST['acctyp'];
    $acc_amnt  = $_REQUEST['acc_amnt'];
    $from_dt   = $_REQUEST['from_dt'];
    $to_dt     = $_REQUEST['to_dt'];
    $searchall = trim($_REQUEST['searchall']);

    // Calculate total days between dates
    $date1 = new DateTime($from_dt);
    $date2 = new DateTime($to_dt);
    $total_days = $date2->diff($date1)->days + 1;

    //--Orgnisation Name
    if ($orgid != ""){
        $wherecon .= " AND x.`orgid`='$orgid' ";
    }
    //--Account Name
    if ($acc_nm != ""){
        $wherecon .= " AND x.`id`='$acc_nm' ";
    }
    //-- Account Number
    if ($accNo != ""){
        $wherecon .= " AND x.`accntnum`='$accNo' ";
    }
    //--Bank Name 
    if ($bnkNm != ""){
        $wherecon .= " AND x.`bnkname`='$bnkNm' ";
    }
    //-- Branch name 
    if ($brnchNm != "") {  
        $wherecon .= " AND ( (x.acc_type = '1' AND fb.branch = '$brnchNm') OR (x.acc_type = '2' AND wc.bnkloc = '$brnchNm') ) ";
    }
    //-- Account Type
    if ($acctyp != "") {  
        $wherecon .= " AND x.`acc_type` = '$acctyp' ";
    }
    //-- Account amount
    if ($acc_amnt != "") {  
        $wherecon .= " AND x.`accamount` = '$acc_amnt' ";
    }

    //-- Date wise filter
    if($from_dt !='' && $to_dt !=''){
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $date_filter .= " AND imp.`transac_dt` BETWEEN '".$fdt."' AND '".$tdt."' ";  
        $wherecon1 .= " imp.`transac_dt` BETWEEN '".$fdt."' AND '".$tdt."' ";  
    }

    //- for all search
    if ($searchall != '') {
        $clean_search = str_replace(',', '', $searchall);
        $havingcon = " HAVING (
            acctype LIKE '%$searchall%' OR
            branch_name LIKE '%$searchall%' OR
            bank_name LIKE '%$searchall%' OR
            accamount LIKE '%$searchall%' OR
            x.accnm LIKE '%$searchall%' OR 
            o.organisation LIKE '%$searchall%' OR 
            x.accntnum LIKE '%$searchall%' OR
            DATE_FORMAT(last_transctn_dt, '%Y-%m-%d') LIKE '%$searchall%' OR
            DATE_FORMAT(last_transctn_dt, '%d-%m-%Y') LIKE '%$searchall%' OR
            REPLACE(CAST(erp_upload_CB AS CHAR), ',', '') LIKE '%$clean_search%' OR
            REPLACE(CAST(total_credit AS CHAR), ',', '') LIKE '%$clean_search%' OR
            REPLACE(CAST(total_debit AS CHAR), ',', '') LIKE '%$clean_search%' OR
            mismatch_days_count LIKE '%$searchall%'
        ) ";
    }      
    $col = $_POST['col'];
    $ord = $_POST['ord'];


    $test = "SELECT x.`id`, x.`acc_type`, x.`bnkname` AS bnkid, x.`accnm`, x.`accntnum`, x.`accamount`, CASE 
                WHEN x.acc_type = '1' THEN fb.bnkname 
                WHEN x.acc_type = '2' THEN wc.alies_name
                ELSE 'Not Available'
            END AS bank_name,
            CASE 
                WHEN x.acc_type = '1' THEN fb.branch
                WHEN x.acc_type = '2' THEN wc.bnkloc
                ELSE 'Not Available'
            END AS branch_name,
            CASE 
                WHEN x.acc_type = '1' THEN 'Bank'
                WHEN x.acc_type = '2' THEN 'Working Capital'
                ELSE 'Not Available'
            END AS acctype, o.`organisation`, SUM(imp.transac_amt) AS erp_upload_CB, MAX(imp.transac_dt) AS last_transctn_dt,MAX(stmt.upload_dt) AS last_upload_dt,
            SUM(CASE WHEN imp.transac_type = 'credit' THEN imp.transac_amt ELSE 0 END) AS total_credit, SUM(CASE WHEN imp.transac_type = 'debit' THEN imp.transac_amt ELSE 0 END) AS total_debit, COUNT(DISTINCT CASE WHEN $wherecon1 THEN DATE(imp.transac_dt) 
            END) AS match_days_count, " . $total_days . " - COUNT(DISTINCT CASE WHEN $wherecon1 THEN DATE(imp.transac_dt) 
            END) AS mismatch_days_count  FROM `fin_bankaccount` x
            LEFT JOIN `prj_organisation` o ON o.`id` = x.`orgid`
            LEFT JOIN `fin_bank` fb ON fb.`id` = x.`bnkname` 
            LEFT JOIN `fin_work_capital` wc ON wc.`id` = x.`bnkname`   
            LEFT JOIN `fin_banking_imports` imp ON imp.`account_num` = x.`accntnum`
            INNER JOIN `fin_payment_entry` p ON (p.`bnkimprt_id` = imp.`id` AND p.`pay_approval_stat` NOT IN ('6','3'))
            LEFT JOIN `fin_statement_preview` stmt ON stmt.`id` = imp.`preview_id` WHERE x.`status`='1' $wherecon  $date_filter GROUP BY x.id  $havingcon ORDER BY x.`id` DESC ";

    $result = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result);
    
    $html = '
    <h2>Statement Upload & Assignment Dashboard</h2>
    
    <table> 
        <thead>
            <tr>
                <th>Sl. No.</th>
                <th>Account Name</th>
                <th>Account Number</th>
                <th>Bank</th>
                <th>Branch</th>
                <th>Organisation</th>
                <th>Account Type</th>
                <th>Account Amount</th>
                <th>Total CR Transaction</th>
                <th>Total DR Transaction</th>
                <th>Bank CB</th>
                <th>ERP Assigned CB</th>
                <th>ERP Uploaded CB</th>
                <th>Last Transaction Date</th>
                <th>Last Uploading Date</th>
                <th>Assignment Pending</th>
                <th>Working Day Missing</th>
            </tr>
        </thead>
        <tbody>';
        
    if ($total_data > 0) {
        
        $i = 1;
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {
            $main_id       = $fetch->id;
            $accnm         = $fetch->accnm;
            $orgNm         = $fetch->organisation;
            $accntnum      = $fetch->accntnum;
            $bank_name     = $fetch->bank_name;
            $branch_name   = $fetch->branch_name;
            $acctype       = $fetch->acctype;
            $accamount     = ($fetch->accamount!='') ? number_format($fetch->accamount, 2) : '0.00'; ;
            $total_credit  = number_format( $fetch->total_credit, 2);
            $total_debit   = number_format( $fetch->total_debit, 2);
            $erp_upload_CB = ($fetch->erp_upload_CB !='') ? number_format($fetch->erp_upload_CB, 2) : '0.00';

            //--
            $qry = mysqli_query($con, "SELECT SUM(y.transac_amt) AS transac_amt_Data FROM fin_payment_entry x JOIN fin_banking_imports y ON (x.bnkimprt_id = y.id ) JOIN fin_bankaccount b ON x.bankacc_id = b.id WHERE x.pay_approval_stat = '2' AND x.status = '1' AND x.bankacc_id = '$main_id' AND y.`transac_dt` BETWEEN '$from_dt' AND '$to_dt' ");
            $ftch_data = mysqli_fetch_object($qry);
            $transac_amt_Data = $ftch_data->transac_amt_Data;

            $erp_assigned_CB  = ($transac_amt_Data !='') ? number_format($transac_amt_Data, 2) : '0.00';
            $pending          = $fetch->erp_upload_CB - $transac_amt_Data;
            $assignment_pend  = number_format($pending, 2);
            $last_upload_dt   = ($fetch->last_upload_dt !='') ? date('d-m-Y',strtotime($fetch->last_upload_dt)) :''; 
            $last_transctn_dt = ($fetch->last_transctn_dt !='') ? date('d-m-Y',strtotime($fetch->last_transctn_dt)) :'';
            
            //$match_days = $fetch->match_days_count;
            $mismatch_days = ($fetch->mismatch_days_count =='1') ? $fetch->mismatch_days_count . ' day ' : $fetch->mismatch_days_count . ' days ';

			
			// Add row to HTML - ensure all values are set
            $html .= '<tr>
                <td>' . $i . '</td>
                <td>' . $accnm . '</td>
                <td>' . $accntnum . '</td>
                <td>' . $bank_name . '</td>
                <td>' . $branch_name . '</td>
                <td>' . $orgNm . '</td>
                <td>' . $acctype . '</td>
                <td>' . $accamount . '</td>
                <td>' . $total_credit . '</td>
                <td>' . $total_debit . '</td>
                <td></td>
                <td>' . $erp_assigned_CB . '</td>
                <td>' . $erp_upload_CB . '</td>
                <td>' . $last_transctn_dt . '</td>
                <td>' . $last_upload_dt . '</td>
                <td>' . $assignment_pend . '</td>
                <td>' . $mismatch_days . '</td>
                <td>' . $view_html . '</td>
            </tr>';
            
            $i++;
        }
    } else {
        $html .= '<tr><td colspan="17" style="text-align:center;">No records found</td></tr>';
    }
    
    $html .= '</tbody></table>';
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
        
        $mpdf->Output('Bank_Statement_Dasbord_List.pdf', 'D');
        
    } catch (Exception $e) {
        // If PDF generation fails, output error
        header('Content-Type: text/plain');
        echo 'Error generating PDF: ' . $e->getMessage();
    }
    
    exit();
?>