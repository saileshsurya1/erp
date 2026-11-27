<?php 
    ob_start();
    $filename = "Account_Wise_Dasbord_List.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv");
    header("Pragma: no-cache");
    header("Expires: 0");

    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php'); 
    
    error_reporting(E_ALL);
    $output = fopen('php://output', 'w');
    
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $wherecon = "";
    $date_filter= "";
    $havingcon  = "";
        
    $url    = "finance/bankassign/confirmation_approval.php";
    $menuid = getMenuById($con, $url);
    
    $pdate     = date('Y-m-d');  
    $accid     = $_POST['accid'];
    $accNo     = $_POST['accNo'];
    $trstnyp   = $_POST['trstnyp'];
    $impId     = $_POST['impId'];
    $from_dt   = $_POST['from_dt'];
    $to_dt     = $_POST['to_dt'];
    $searchall = trim($_POST['searchall']);

    // Calculate total days between dates
    $date1 = new DateTime($from_dt);
    $date2 = new DateTime($to_dt);
    $total_days = $date2->diff($date1)->days + 1;

    //--Import Id
    if ($impId != ""){
        $wherecon .= " AND imp.`id`='$impId' ";
    }
    //-- Transaction Type
    if ($trstnyp != ""){
        $wherecon .= " AND imp.`transac_type`='$trstnyp' ";
    }
    
    //-- Date wise filter
    if($from_dt !='' && $to_dt !=''){
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $date_filter .= " AND imp.`transac_dt` BETWEEN '".$fdt."' AND '".$tdt."' ";  
        $wherecon1 .= " imp.`transac_dt` BETWEEN '".$fdt."' AND '".$tdt."' ";  
    }else{
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $date_filter .= " AND imp.`transac_dt` BETWEEN '".$fdt."' AND '".$tdt."' ";
        $wherecon1 .= " imp.`transac_dt` BETWEEN '".$fdt."' AND '".$tdt."' ";
    }

    //- for all search
    if ($searchall != '') {
        $clean_search = str_replace(',', '', $searchall);
        $havingcon = " HAVING (
            imp.id LIKE '%$searchall%' OR
            imp.transac_type LIKE '%$searchall%' OR
            REPLACE(CAST(imp.transac_amt AS CHAR), ',', '') LIKE '%$clean_search%' OR
            DATE_FORMAT(imp.transac_dt, '%d-%m-%Y') LIKE '%$searchall%' OR 
            DATE_FORMAT(imp.transac_dt, '%Y-%m-%d') LIKE '%$searchall%'
        ) ";
    }      
    $col = $_POST['col'];
    $ord = $_POST['ord'];

    //-----------Only Get some bank related name details----------//
    $some_dtls = mysqli_query($con, "SELECT x.`id`, x.`acc_type`, x.`bnkname` AS bnkid, x.`accnm`, x.`accntnum`, x.`accamount`, CASE WHEN x.acc_type = '1' THEN fb.bnkname WHEN x.acc_type = '2' THEN wc.alies_name ELSE 'Not Available' END AS bank_name, CASE WHEN x.acc_type = '1' THEN fb.branch WHEN x.acc_type = '2' THEN wc.bnkloc ELSE 'Not Available' END AS branch_name, CASE WHEN x.acc_type = '1' THEN 'Bank' WHEN x.acc_type = '2' THEN 'Working Capital' ELSE 'Not Available' END AS acctype, o.`organisation` FROM `fin_bankaccount` x LEFT JOIN `fin_bank` fb ON fb.`id` = x.`bnkname` LEFT JOIN `fin_work_capital` wc ON wc.`id` = x.`bnkname` LEFT JOIN `prj_organisation` o ON o.`id` = x.`orgid` WHERE x.`status`='1' AND x.`id` = '$accid'" );
    $ftch_some_dtls = mysqli_fetch_object($some_dtls);
    $display_accnm           = $ftch_some_dtls->accnm;
    $display_accamount       = ($ftch_some_dtls->accamount!='') ?  number_format($ftch_some_dtls->accamount, 2) : '0.00';
    $display_bank_name       = $ftch_some_dtls->bank_name;
    $display_branch_name     = $ftch_some_dtls->branch_name;
    $display_acctype         = $ftch_some_dtls->acctype;
    $display_orgNm           = $ftch_some_dtls->organisation;
    $display_date            = $fdt.' To '.$tdt;
    
    //-----------Only display for main page start-----------------//
    $qryDtls = mysqli_query($con, "SELECT x.`id`, x.`accnm`, x.`accamount`, CASE WHEN x.acc_type = '1' THEN fb.bnkname WHEN x.acc_type = '2' THEN wc.alies_name ELSE 'Not Available' END AS bank_name, CASE WHEN x.acc_type = '1' THEN fb.branch WHEN x.acc_type = '2' THEN wc.bnkloc
                ELSE 'Not Available' END AS branch_name, CASE WHEN x.acc_type = '1' THEN 'Bank' WHEN x.acc_type = '2' THEN 'Working Capital' ELSE 'Not Available' END AS acctype, SUM(imp.transac_amt) AS display_erp_uploaded_cb, MAX(imp.transac_dt) AS last_transctn_dt,MAX(stmt.upload_dt) AS last_upload_dt, SUM(CASE WHEN imp.transac_type = 'credit' THEN imp.transac_amt ELSE 0 END) AS display_total_credit, SUM(CASE WHEN imp.transac_type = 'debit' THEN imp.transac_amt ELSE 0 END) AS display_total_debit, COUNT(DISTINCT CASE WHEN $wherecon1 THEN DATE(imp.transac_dt) END) AS match_days_count, " . $total_days . " - COUNT(DISTINCT CASE WHEN $wherecon1 THEN DATE(imp.transac_dt) 
        END) AS display_mismatch_days  FROM `fin_bankaccount` x 
        LEFT JOIN `fin_bank` fb ON fb.`id` = x.`bnkname` 
        LEFT JOIN `fin_work_capital` wc ON wc.`id` = x.`bnkname`   
        LEFT JOIN `fin_banking_imports` imp ON imp.`account_num` = x.`accntnum`
        INNER JOIN `fin_payment_entry` p ON (p.`bnkimprt_id` = imp.`id` AND p.`pay_approval_stat` NOT IN ('6','3'))
        LEFT JOIN `fin_statement_preview` stmt ON stmt.`id` = imp.`preview_id` WHERE x.`status`='1' AND x.`id`='$accid' $date_filter");
    $ftch_Dtls = mysqli_fetch_object($qryDtls);
    
    
    $Total_erp_uploaded_cb   = $ftch_Dtls->display_erp_uploaded_cb;
    $display_erp_uploaded_cb = ($Total_erp_uploaded_cb !='') ? number_format($Total_erp_uploaded_cb, 2) : '0.00';
    
    $display_total_credit    = ($ftch_Dtls->display_total_credit !='') ? number_format($ftch_Dtls->display_total_credit, 2) : '0.00';
    $display_total_debit     = ($ftch_Dtls->display_total_debit !='') ? number_format($ftch_Dtls->display_total_debit, 2) : '0.00';
    $display_mismatch_days   = ($ftch_Dtls->display_mismatch_days =='1') ? $ftch_Dtls->display_mismatch_days . ' day ' : $ftch_Dtls->display_mismatch_days . ' days ';
    //--ONLY Assigned Approved - 2
    $qryasign = mysqli_query($con, "SELECT SUM(imp.transac_amt) AS display_erp_assigned_cb FROM fin_payment_entry x JOIN fin_banking_imports imp ON (x.bnkimprt_id = imp.id ) JOIN fin_bankaccount b ON x.bankacc_id = b.id WHERE x.pay_approval_stat = '2' AND x.status = '1' AND x.bankacc_id='$accid' $date_filter");
    $ftch_asign = mysqli_fetch_object($qryasign);
    $Totl_erp_assigned_cb = $ftch_asign->display_erp_assigned_cb;

    $display_erp_assigned_cb = ($Totl_erp_assigned_cb !='') ? number_format($Totl_erp_assigned_cb, 2) : '0.00';
    $pending                 = $Total_erp_uploaded_cb - $Totl_erp_assigned_cb;
    $display_assignment_pending= number_format($pending, 2);
    //-----------------Only display for main page end--------------------//
    
    //================= Write Title
    fputcsv($output, ["Account Wise Statement"]);
    fputcsv($output, []); // Empty row
    
    //----------- Write Account Details Header Section
    fputcsv($output, ["Account Name:", $display_accnm, "", "Account Number:", $accNo]);
    fputcsv($output, ["Bank:", $display_bank_name, "", "Branch:", $display_branch_name]);
    fputcsv($output, ["Account Type:", $display_acctype, "", "Account Amount:", $display_accamount]);
    fputcsv($output, ["Total CR Transaction:", $display_total_credit, "", "Total DR Transaction:", $display_total_debit]);
    fputcsv($output, ["ERP Uploaded CB:", $display_erp_uploaded_cb, "", "ERP Assigned CB (Only Assigned Approved):", $display_erp_assigned_cb]);
    fputcsv($output, ["Assignment Pending:", $display_assignment_pending, "", "Working Day Missing:", $display_mismatch_days]);
    fputcsv($output, ["Organisation", $display_orgNm, "", "Date:", $display_date ]);
    
    fputcsv($output, []); // Empty row
    
    //----------------- Write Transaction Details Header
    $lineData = ["Sl. No.", "Import Id", "Transaction Date", "Transaction Type", "Transaction Amount", "Bank CB", "ERP Assigned CB", "ERP Uploaded CB", "Assigned Status", "Status Details"];
    fputcsv($output, $lineData);



    $test = "SELECT imp.id, imp.transac_type, imp.transac_amt, imp.transac_dt, imp.`transac_amt` AS erp_upload_CB, p.`id` AS payentid, p.`pay_approval_stat`, p.`bnkimprt_id`, stmt.`upload_dt`, p.`confirmation_stage`, p.`confirmation_status`, p.`frst_apprv`,COALESCE(fb.orgname, fwc.org_id) AS orgId FROM `fin_banking_imports` imp 
    INNER JOIN `fin_payment_entry` p ON (p.`bnkimprt_id` = imp.`id` AND p.`pay_approval_stat` NOT IN ('6','3'))
    LEFT JOIN `fin_statement_preview` stmt ON stmt.`id` = imp.`preview_id`
    LEFT JOIN fin_bankaccount ba ON ba.id ='$accid'
    LEFT JOIN fin_bank fb ON fb.id = ba.bnkname AND ba.acc_type = '1' 
    LEFT JOIN fin_work_capital fwc ON fwc.id = ba.bnkname AND ba.acc_type = '2' 
    LEFT JOIN prj_organisation org ON org.id = COALESCE(fb.orgname, fwc.org_id) 
    WHERE imp.account_num='$accNo' $wherecon $date_filter $havingcon ORDER BY imp.`id` DESC ";

    $result = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result);

    if ($total_data > 0) {
        
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {
            $main_id       = $fetch->id;
            $transac_type  = $fetch->transac_type;
            $TransAmnt     = $fetch->transac_amt;
            $transac_amt   = number_format( $fetch->transac_amt, 2);
            $erp_upload_CB = ($fetch->erp_upload_CB !='') ? number_format($fetch->erp_upload_CB, 2) : '0.00';

            //--ONLY Not Cancel 
            $qry = mysqli_query($con, "SELECT y.transac_amt AS transac_amt_Data  FROM fin_payment_entry x JOIN fin_banking_imports y ON (x.bnkimprt_id = y.id ) JOIN fin_bankaccount b ON x.bankacc_id = b.id WHERE x.pay_approval_stat != '6' AND x.status = '1' AND x.bnkimprt_id = '$main_id' AND x.bankacc_id='$accid' ");
            $ftch_data = mysqli_fetch_object($qry);
            $transac_amt_Data = $ftch_data->transac_amt_Data;

            $erp_assigned_CB  = ($transac_amt_Data !='') ? number_format($transac_amt_Data, 2) : '0.00';
            $transac_dt       = ($fetch->transac_dt !='') ? date('d-m-Y',strtotime($fetch->transac_dt)) :'';
            
            $payentid         = $fetch->payentid; 
            $orgId            = $fetch->orgId; 
            $pay_approval_stat= $fetch->pay_approval_stat; 
            $stage_no         = $fetch->confirmation_stage; //stage no 
            $stat             = $fetch->confirmation_status;
            $CrbyId           = $fetch->frst_apprv;
            $CreatorDptId     = getdeptid($con, $CrbyId);
            $project_id       = '';
            $subproj_id       = '';
            $data             = '';

            if($pay_approval_stat =='' || $pay_approval_stat=='NULL'){
                $statusNM   = 'Un-Assign';
            }elseif($pay_approval_stat =='1' && $stat=='0'){
                $statusNM   = 'Initiated';
            }else{
                $statusNM = ($stat == '0') ? 'Request Raised' : getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $payentid, 'stage_remark', 'status');

                if ($stat == 0 || $stat == 2) {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $CreatorDptId, $TransAmnt, $CrbyId, 'payment_assign_cnfm_htry', 'parent_id', 'stat_msg_by', 'status', 'id', $payentid, 'aprvstg', $orgId);
                } else {
                    $data = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $payentid, $stat, 'stat_msg_by', 'status');
                }
            }

            
            //$lineData = [$i, $display_accnm, $accNo, $display_bank_name, $display_branch_name, $display_acctype, $display_accamount, $display_total_credit, $display_total_debit, $display_erp_assigned_cb, $display_erp_uploaded_cb, $display_assignment_pending, $display_mismatch_days, $main_id, $transac_dt, $transac_type, $transac_amt, '', $erp_assigned_CB, $erp_upload_CB, $statusNM, $data];
            $lineData = [$i, $main_id, $transac_dt, $transac_type, $transac_amt, '', $erp_assigned_CB, $erp_upload_CB, $statusNM, $data];

        
            fputcsv($output, $lineData);
            $i++;

        }
    }
    fclose($output);
    ob_end_flush();
    exit();
?>