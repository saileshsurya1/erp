<?php 
    ob_start();
    $filename = "Bank_Statement_Dasbord_List.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv");
    header("Pragma: no-cache");
    header("Expires: 0");

    require_once('../../auth.php');
    require_once('../../config.php'); 
    

    error_reporting(E_ALL);
    $output = fopen('php://output', 'w');
    $lineData = ["Sl. No.","Account Name","Account Number","Bank","Branch", "Organisation", "Account Type","Account Amount","Total CR Transaction","Total DR Transaction","Bank CB","ERP Assigned CB","ERP Uploaded CB","Last Transaction Date","Last Uploading Date","Assignment Pending","Working Day Missing"];

    fputcsv($output, $lineData);
    
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $wherecon = "";
    $havingcon = "";
        
    $pdate     = date('Y-m-d');  
    $orgid     = $_POST['orgid'];
    $acc_nm    = $_POST['acc_nm'];
    $accNo     = $_POST['accNo'];
    $bnkNm     = $_POST['bnkNm'];
    $brnchNm   = $_POST['brnchNm'];
    $acctyp    = $_POST['acctyp'];
    $acc_amnt  = $_POST['acc_amnt'];
    $from_dt   = $_POST['from_dt'];
    $to_dt     = $_POST['to_dt'];
    $searchall = trim($_POST['searchall']);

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
            LEFT JOIN `fin_statement_preview` stmt ON stmt.`id` = imp.`preview_id` WHERE x.`status`='1' $wherecon $date_filter GROUP BY x.id  $havingcon ORDER BY x.`id` DESC ";

    $result = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result);

    if ($total_data > 0) {
        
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

            
            $lineData = [$i, $accnm, $accntnum, $bank_name, $branch_name, $orgNm, $acctype, $accamount, $total_credit, $total_debit, "", $erp_assigned_CB, $erp_upload_CB, $last_transctn_dt, $last_upload_dt, $assignment_pend, $mismatch_days];

        
            fputcsv($output, $lineData);
            $i++;

        }
    }
    fclose($output);
    ob_end_flush();
    exit();
?>