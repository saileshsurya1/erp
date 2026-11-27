<?php 
    include("../../../../config.php"); 
    require_once('../../../../config.php');
    include "../../../dbFunctions.php";

    $db = new Dbfunctions($con);
    setlocale(LC_NUMERIC, 'en_IN'); 

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $action = $_REQUEST['action'];
    $usrtype = $_REQUEST['usrtype'];

    if($action == "suplrAmountdtls"){
        $suplr_id = $_POST['suplr_id'];
        
        $year = date('Y');
        $curntym = $year . '-01-01';
        
        
        //=== Get the total amount of Other payment requests that are neither canceled nor approved

        $othrReqAmnt1 = mysqli_query($con, "SELECT sum(x.reqst_amt) as otherReq_amnt, x.prtclr FROM `fin_payment_request_others` x 
            LEFT JOIN fin_all_pay_request m ON m.pay_request_id=x.payreq_id 
            LEFT JOIN fin_payment_request z ON z.id = x.payreq_id 
            WHERE x.`othrhead` = 1 AND x.`prtclr` = '$suplr_id' AND m.payreq_status != '6' AND m.payreq_status != '1' AND z.`payreqdt` > '2024-01-01' ");  //- others suplier payment not request approved & not request cancle

        $othrReqAmnt10 = mysqli_query($con, "SELECT sum(x.reqst_amt) as otherReq_amntApvl, x.prtclr FROM `fin_payment_request_others` x 
            LEFT JOIN fin_all_pay_request m ON m.pay_request_id=x.payreq_id 
            LEFT JOIN fin_payment_request z ON z.id = x.payreq_id 
            WHERE x.`othrhead` = 1 AND x.`prtclr` = '$suplr_id'  AND m.payreq_status = '1' AND z.`payreqdt` > '2024-01-01' ");  //- others suplier payment request approved


        $othrAsignAmnt2 = mysqli_query($con, "SELECT x.particlr,sum(x.paid_othr_amt)as otherAsign_notpaid FROM `fin_payment_entry_others` x 
            LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
            LEFT JOIN `fin_banking_imports` r ON (y.bnkimprt_id = r.id) 
            WHERE x.`othrhd` = 1 AND x.particlr = '$suplr_id' AND y.pay_approval_stat IN ('0','1') AND r.transac_dt > '2024-01-01' "); //- this if approved but  payment assiegned pending (Other pay req ==  supplier) // Done Correctly 100% 

        $othrAsignAmnt20 = mysqli_query($con, "SELECT x.particlr,sum(x.paid_othr_amt)as otherAsignPaid FROM `fin_payment_entry_others` x 
            LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
            LEFT JOIN `fin_banking_imports` r ON (y.bnkimprt_id = r.id) 
            WHERE x.`othrhd` = 1 AND x.particlr = '$suplr_id' AND y.pay_approval_stat ='2'  AND r.transac_dt > '2024-01-01' "); //- this if approved but  payment assiegned also done means approved (Other pay req ==  supplier)

        // ----09-11-2024 for otherpayment request bankingimport pending fetching
        // $otherPaymentBankingImport = othrReqAmnt10-  (othrAsignAmnt20+othrAsignAmnt2)

        if(mysqli_num_rows($othrReqAmnt1) > 0){
            $ftch_othrReq = mysqli_fetch_object($othrReqAmnt1);
            //$othramntReq = $ftch_othrReq->otherReq_amnt;
            $othramntReq = ($ftch_othrReq->otherReq_amnt === null) ? '0.00' : $ftch_othrReq->otherReq_amnt;
        }else{
            $othramntReq = '0.00';
        }
        //--Other payment entry done but not paide means it is penging 
        if(mysqli_num_rows($othrAsignAmnt2) > 0){
            $ftch_othrAsign = mysqli_fetch_object($othrAsignAmnt2);
            //$othrAsignNotPaied = $ftch_othrAsign->otherAsign_notpaid;
            $othrAsignNotPaied = ($ftch_othrAsign->otherAsign_notpaid === null) ? '0.00' : $ftch_othrAsign->otherAsign_notpaid;
        }else{
            $othrAsignNotPaied = '0.00';
        }
        
        if(mysqli_num_rows($othrReqAmnt10) > 0){  //--Other payment request only approved
            $ftch_othrReqApvl = mysqli_fetch_object($othrReqAmnt10);
            //$othramntReqFinal = $ftch_othrReqApvl->otherReq_amntFinl;
            $othramntReqApvl = ($ftch_othrReqApvl->otherReq_amntApvl === null) ? '0.00' : $ftch_othrReqApvl->otherReq_amntApvl;
        }else{
            $othramntReqApvl = '0.00';
        }
        //---Other payment entry final approved means it is paid 
        if(mysqli_num_rows($othrAsignAmnt20) > 0){
            $ftch_othrAsignPaid = mysqli_fetch_object($othrAsignAmnt20);
            $othrAsignPaidFinl = ($ftch_othrAsignPaid->otherAsignPaid === null) ? '0.00' : $ftch_othrAsignPaid->otherAsignPaid;
        }else{
            $othrAsignPaidFinl = '0.00';
        }
        
        //other payment to bking import --new code implement 10-11-2024------
        $otherPaymentBankingImport = $othramntReqApvl - ($othrAsignPaidFinl+$othrAsignNotPaied);

        //===Get the total amount of supplier payment requests that are neither canceled nor approved
        
        $suplrReqAmnt3 = mysqli_query($con, "SELECT x.party_name, x.order_num,z.supplier_name, sum(x.payreq_amt) as suplrReq_amnt FROM fin_all_pay_request x 
            LEFT JOIN fin_payment_request y ON y.id = x.pay_request_id 
            LEFT JOIN prj_supplier z ON x.party_name = z.id 
            WHERE x.request_for = 'Supplier' AND x.payreq_status != '6' AND x.payreq_status != '1' AND x.party_name = '$suplr_id' AND y.payreqdt >'2024-01-01' "); //-not approved not cancel supplier payment request // Done Correctly 100% 

        $suplrReqAmnt4 = mysqli_query($con, "SELECT x.party_name, x.order_num,z.supplier_name, sum(x.payreq_amt) as suplrReq_amntApv FROM fin_all_pay_request x 
            LEFT JOIN fin_payment_request y ON y.id = x.pay_request_id 
            LEFT JOIN prj_supplier z ON x.party_name = z.id 
            WHERE x.request_for = 'Supplier' AND x.payreq_status = '1' AND x.party_name = '$suplr_id' AND y.payreqdt >'2024-01-01'"); //-only approved  supplier payment request // Done Correctly 100% 

        $suplrAsignAmnt5 = mysqli_query($con, "SELECT SUM(x.trns_paid_amnt) as splrNotPaied,SUM(x.pr_paid_amnt) as splrpaidNotPaied FROM `fin_payment_entry_supplier` x 
            LEFT JOIN `fin_payment_entry`y ON(y.id = x.payent_id) 
            LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
            WHERE x.suplrnm = '$suplr_id' AND y.pay_approval_stat IN ('0','1') AND r.transac_dt >'2024-01-01'"); //-supplier request approved and banking import also done but not paied // Done Correctly 100% 

        $suplrAsignAmnt6 = mysqli_query($con, "SELECT SUM(x.trns_paid_amnt) as splrPaiedApv,SUM(x.pr_paid_amnt) as splrpr_paid_amntApv FROM `fin_payment_entry_supplier` x 
            LEFT JOIN `fin_payment_entry`y ON(y.id = x.payent_id) 
            LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
            WHERE x.suplrnm = '$suplr_id' AND y.pay_approval_stat ='2' AND r.transac_dt >'2024-01-01'"); //-supplier request approved and payment also paid (pay assigned approved) // Done Correctly 100%  

        //$suplrImptAmnt = $suplrReqAmnt4 - ($suplrAsignAmnt5 + $suplrAsignAmnt6); // final approved but not done banking import so that absent in fin_paymnet entry table  //===note

        //====Adjustment entry work for supplier 
        //- a.inv_typ ='1' = material supplier
        //- a.dc_typ='1' = debit 
        //- b.status = 1 - not approved || b.status = 1 - not cancel 

        $adjsmntEntyAnmt7 =mysqli_query($con, "SELECT SUM(dbt) as totldebit FROM `adjustment_entry_details`a LEFT JOIN adjustment_entry b on (b.id=a.adj_id) 
            WHERE a.inv_typ ='1' AND b.status NOT IN('1','6') AND a.dc_typ='1' AND a.nm='$suplr_id' AND b.entry_date > '2024-01-01'"); 

        //=== Journal expence entry for supplier
        //-a.expense_reasons='1' = material supplier
        $jurnlexpnReq8 = mysqli_query($con, "SELECT SUM(a.amount) as totlamtJnrExpnce FROM `exp_journal_expenditure`a 
            LEFT JOIN `exp_journal_entry`b ON (b.id =a.journal_id) 
            WHERE a.expense_reasons='1' AND a.expense_reasons_subgroup = '$suplr_id' AND b.finl_aprvl NOT IN('1','2') AND a.exp_dt > '2024-01-01' "); // Journal expence entry not approved not cancel

        //=== cheque request and cheque entry
        //- aprvl_status = 2 - approved
        //- aprvl_status = 4 - cancel
        // -x.propstyp =1- type supply
        
        $chqReq9 = mysqli_query($con, "SELECT SUM(x.`amount`) as totlamtchqReq FROM `chq_rqentry` x LEFT JOIN `chq_rqentry_apnd` y ON (y.chq_rqentryid =x.id) WHERE x.propstyp='1' AND x.`prtynm` = '$suplr_id' AND x.`aprvl_status` NOT IN('2','4','3') AND x.`entrydate` > '2024-01-01' "); // cheque request not approved not cancel

        

        if(mysqli_num_rows($suplrReqAmnt3) > 0){  //-not approved not cancel supplier payment request
            $ftch_suplrReq3 = mysqli_fetch_object($suplrReqAmnt3);
            $suplramntReq = ($ftch_suplrReq3->suplrReq_amnt === null) ? '0.00' : $ftch_suplrReq3->suplrReq_amnt;
        }else{
            $suplramntReq = '0.00';
        }

        if(mysqli_num_rows($suplrReqAmnt4) > 0){  //-only approved  supplier payment request
            $ftch_suplrReq4 = mysqli_fetch_object($suplrReqAmnt4);
            $suplramntReq_Apv = ($ftch_suplrReq4->suplrReq_amntApv === null) ? '0.00' : $ftch_suplrReq4->suplrReq_amntApv;
        }else{
            $suplramntReq_Apv = '0.00';
        }

        if(mysqli_num_rows($suplrAsignAmnt5) > 0){  //-supplier payment not paied
            $ftch_suplrReq5 = mysqli_fetch_object($suplrAsignAmnt5);
            $splrNotPaied = ($ftch_suplrReq5->splrNotPaied === null) ? '0.00' : $ftch_suplrReq5->splrNotPaied;
            $splrpaidNotPaied = ($ftch_suplrReq5->splrpaidNotPaied === null) ? '0.00' : $ftch_suplrReq5->splrpaidNotPaied;
            $splrAsignNotPaied = $splrNotPaied + $splrpaidNotPaied;    // Done Correctly 100% 
        }else{
            $splrAsignNotPaied = '0.00';
        }

        if(mysqli_num_rows($suplrAsignAmnt6) > 0){  //-supplier payment (pay assigned approved) 
            $ftch_suplrReq6 = mysqli_fetch_object($suplrAsignAmnt6);
            $splrPaiedApv = ($ftch_suplrReq6->splrPaiedApv === null) ? '0.00' : $ftch_suplrReq6->splrPaiedApv;
            $splrpr_paid_amntApv = ($ftch_suplrReq6->splrpr_paid_amntApv === null) ? '0.00' : $ftch_suplrReq6->splrpr_paid_amntApv;
            $splrAsignPaiedFinl =  $splrPaiedApv + $splrpr_paid_amntApv; // Done Correctly 100% 
        }else{
            $splrAsignPaiedFinl = '0.00';
        }

        if(mysqli_num_rows($adjsmntEntyAnmt7) > 0){  //-adjestment entry
            $ftch_adjstEnty7 = mysqli_fetch_object($adjsmntEntyAnmt7);
            $adjstentyReq = ($ftch_adjstEnty7->totldebit === null) ? '0.00' : $ftch_adjstEnty7->totldebit;
        }else{
            $adjstentyReq = '0.00';
        }

        if(mysqli_num_rows($jurnlexpnReq8) > 0){  //-Journal expence entry
            $ftch_jurnlexpn8 = mysqli_fetch_object($jurnlexpnReq8);
            $jurnlexpnReq = ($ftch_jurnlexpn8->totlamtJnrExpnce === null) ? '0.00' : $ftch_jurnlexpn8->totlamtJnrExpnce;
        }else{
            $jurnlexpnReq = '0.00';
        }

        if(mysqli_num_rows($chqReq9) > 0){  //-cheque request 
            $ftch_chqReq9 = mysqli_fetch_object($chqReq9);
            $chequeReq = ($ftch_chqReq9->totlamtchqReq === null) ? '0.00' : $ftch_chqReq9->totlamtchqReq;
        }else{
            $chequeReq = '0.00';
        }
        //======================for cheque Entry only approved=====================
        //- x.`prps_rl_nm`='1' and AND x.`prps_typ`='1' - only for supplier 
        //- x.`approvestatus`='1' cheque entry live
        //-x.`recvdstatus`='2' cheque entry accept 
        //- If the cheque entry is live and the cheque entry is accepted, then the cheque entry has been finally approved
        $chqEntry10 = mysqli_query($con,"SELECT SUM(x.`amount`) AS totlChqEntryAmnt FROM `chqissueentry` x LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.id  WHERE x.`prps_rl_nm`='1' AND x.`prps_typ`='1' AND x.`party_rl_nm`='$suplr_id' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND x.entrydate > '2024-01-01' "); //- total cheque entry live and received amount  (only for supplier basis)
   
        $chqEntryAmnt ='0.00';
        if( $ftch_chqEnty10 = mysqli_fetch_object($chqEntry10) ) {
            $chqEntryAmnt = ($ftch_chqEnty10->totlChqEntryAmnt !== null) ? $ftch_chqEnty10->totlChqEntryAmnt : '0.00';
        }

        //******************************Cheque Import********************************************
        //===Cheque banking import also done but not paied (not final payment assign not approved and no cancle)
        /*$chqImprt11 = mysqli_query($con, "SELECT SUM(x.paid_amnt) as chqImprtNtPaied FROM `fin_payment_entry_chq` x 
        LEFT JOIN `fin_payment_entry`y ON(y.id = x.payent_id) 
        LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
        WHERE x.chqclient = '$suplr_id' AND y.pay_approval_stat !='3' AND r.transac_dt >'2024-01-01'"); */
        
        //---new code to get total import cheque payment entry amount 0,1 =pending and 2=approved 
        $chqImprt11 = mysqli_query($con, "SELECT SUM(x.paid_amnt) as chqImprtNtPaied FROM `fin_payment_entry_chq` x 
        LEFT JOIN `fin_payment_entry`y ON(y.id = x.payent_id) 
        LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
        WHERE x.chqclient = '$suplr_id' AND y.pay_approval_stat IN ('0','1','2') AND r.transac_dt >'2024-01-01'"); 
        $chqImprtNtPaied = '0.00';
        if( $ftch_chqimprt11 = mysqli_fetch_object($chqImprt11) ) {
            $chqImprtNtPaied = ($ftch_chqimprt11->chqImprtNtPaied === null) ? '0.00' : $ftch_chqimprt11->chqImprtNtPaied;
        }
        $chqImptAmnt = $chqEntryAmnt - $chqImprtNtPaied;
        //**********************************************************************************************

        //---------(===final Cheque payment assign  approved=== ) Cheque banking import also done and also paied 
        $chqAsign12 = mysqli_query($con, "SELECT SUM(x.paid_amnt) as chqAsignPaied FROM `fin_payment_entry_chq` x 
        LEFT JOIN `fin_payment_entry`y ON(y.id = x.payent_id) 
        LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
        WHERE x.chqclient = '$suplr_id' AND y.pay_approval_stat ='2' AND r.transac_dt >'2024-01-01'");
        
        $chqAsignPaied = '0.00';
        if( $ftch_chqAsign12 = mysqli_fetch_object($chqAsign12)) {
            $chqAsignPaied = ($ftch_chqAsign12->chqAsignPaied !== null) ? $ftch_chqAsign12->chqAsignPaied : '0.00';
        }
        
        // Check if there is a final Cheque payment Assign approved 
        if ($chqEntryAmnt !== '0.00' && $chqAsignPaied !== '0.00' && $chqEntryAmnt != $chqAsignPaied) {
            $chqAsignAmnt = $chqAsignPaied;
        }else{
            $chqAsignAmnt = '0.00';
        }

            
        



        //==========================LC Request and LC Entry amount================================
        //--------------LC Request only pending amount ---------------------------
        //- y.aprv_status=0 pending 
        //- y.aprv_status=1 1st Stage Approved pendig
        //- y.aprv_status=2 2nd Stage Approved pendig
        
        $lcReq13 = mysqli_query($con, "SELECT SUM(x.amnt) AS totlamntLcReq FROM `fin_lcr_po_dtls` x 
                    LEFT JOIN `fin_lcr` y ON x.`lcr_id`=y.`id`
                    WHERE y.`status`='1' AND y.`party`='$suplr_id' AND y.`purpose`='Supplier' AND y.aprv_status IN ('0','1','2') AND y.`lcrdt` > '2024-01-01'");
        
        if(mysqli_num_rows($lcReq13) > 0){  //-Lc request pending only
            $ftch_lcReq13 = mysqli_fetch_object($lcReq13);
            $lcReqamnt = ($ftch_lcReq13->totlamntLcReq === null) ? '0.00' : $ftch_lcReq13->totlamntLcReq;
        }else{
            $lcReqamnt = '0.00';
        }

        //----------------LC ENTRY only approval amount-------------------------
        $lcEnty14 = mysqli_query($con, "SELECT SUM(`amnt`) AS totlamntLcEnty FROM `fin_lce` WHERE `partyid`='$suplr_id' AND `aprv_status`='2' AND `dt` > '2024-01-01'");
        
        $lcEntryAmnt = '0.00';
        if( $ftch_lcEnty14 = mysqli_fetch_object($lcEnty14)){
            $lcEntryAmnt = ($ftch_lcEnty14->totlamntLcEnty !== null) ? $ftch_lcEnty14->totlamntLcEnty : '0.00' ;
        }
        
        //*************************************LC Import start**********************************************
        //---Lc banking import also done but not paied (not final payment assign not approved=2 and no cancle=3)

        /*$lcImprt14 = mysqli_query($con, "SELECT SUM(x.paid_amnt) as lcImprtNtPaied FROM `fin_payment_entry_lc` x 
        LEFT JOIN `fin_payment_entry`y ON(y.id = x.payent_id) 
        LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
        WHERE x.client_id = '$suplr_id' AND y.pay_approval_stat !='2' AND y.pay_approval_stat !='3' AND r.transac_dt >'2024-01-01'");*/

        //---new code to get total import LC payment entry amount 0,1 =pending and 2=approved 
        $lcImprt14 = mysqli_query($con, "SELECT SUM(x.paid_amnt) as lcImprtNtPaied FROM `fin_payment_entry_lc` x 
        LEFT JOIN `fin_payment_entry`y ON(y.id = x.payent_id) 
        LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
        WHERE x.client_id = '$suplr_id' AND y.pay_approval_stat IN('0','1','2') AND r.transac_dt >'2024-01-01'"); 
        $lcImprtNtPaied = '0.00';
        if( $ftch_lcImprt14 = mysqli_fetch_object($lcImprt14) ) {
            $lcImprtNtPaied = ($ftch_lcImprt14->lcImprtNtPaied === null) ? '0.00' : $ftch_lcImprt14->lcImprtNtPaied;
        }
        $lcImptAmnt = $lcEntryAmnt - $lcImprtNtPaied;
        ///***************************************LC Import end ******************************************

        //---(===LC final payment assign  approved=== ) Lc banking import also done and also paied 
        $lcAsign15 = mysqli_query($con, "SELECT SUM(x.paid_amnt) as lcAsignPaied FROM `fin_payment_entry_lc` x 
        LEFT JOIN `fin_payment_entry`y ON(y.id = x.payent_id) 
        LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
        WHERE x.client_id = '$suplr_id' AND y.pay_approval_stat ='2' AND r.transac_dt >'2024-01-01'");
        
        $lcAsignPaied = '0.00';
        if( $ftch_lcAsign15 = mysqli_fetch_object($lcAsign15) ) {
            $lcAsignPaied = ($ftch_lcAsign15->lcAsignPaied !== null) ? $ftch_lcAsign15->lcAsignPaied : '0.00';
        }

        // Check if there is a final Assign approved
        if ($lcEntryAmnt !== '0.00' && $lcAsignPaied !== '0.00' && $lcEntryAmnt != $lcAsignPaied) {
            $lcAsignAmnt = $lcAsignPaied;
        }else{
            $lcAsignAmnt = '0.00';
        }


        
        

        $suplrImptAmnt = $suplramntReq_Apv - ($splrAsignPaiedFinl + $splrAsignNotPaied); // final approved but not done banking import so that absent in fin_paymnet entry table 
        // $penToBankingImport = ($suplrImptAmnt + $chqImptAmnt + $lcImptAmnt  + $otherPaymentBankingImport); // -total banking import comment line as discussed with janmejaya

        //$totpendingtoAsign = ($othrAsignNotPaied + $splrAsignNotPaied + $chqAsignAmnt + $lcAsignAmnt); // total pending to asign  ===OLD CODE 
        // $totpendingtoAsign = ($othrAsignPaidFinl + $splrAsignPaiedFinl + $chqAsignAmnt + $lcAsignAmnt); // total pending to asign comment line as discussed with janmejaya

        // $totlApvlNotCnclSpl = ($othramntReq + $suplramntReq + $adjstentyReq + $jurnlexpnReq + $chequeReq + $lcReqamnt); // total raised for supplier comment line as discussed with janmejaya

        $penToBankingImport = ($suplrImptAmnt + $otherPaymentBankingImport); // -total banking import  // Done Correctly 100% 

        // $totpendingtoAsign = ($othrAsignPaidFinl + $splrAsignPaiedFinl ); // total pending to asign 
        $totpendingtoAsign = ($othrAsignNotPaied + $splrAsignNotPaied ); // total pending to asign  // Done Correctly 100% 

        $totlApvlNotCnclSpl = ($othramntReq + $suplramntReq + $adjstentyReq + $jurnlexpnReq ); // total raised for supplier

        $totraised = ($totlApvlNotCnclSpl + $totpendingtoAsign + $penToBankingImport);  // total pending for approve amount of supplier == inprocess ammount

        $totraised = number_format($totraised, 2, '.', '');
        $totpendingtoAsign = number_format($totpendingtoAsign, 2, '.', '');
        $penToBankingImport = number_format($penToBankingImport, 2, '.', '');
        $totlApvlNotCnclSpl = number_format($totlApvlNotCnclSpl, 2, '.', '');
        $chqReqapvednotcncl = number_format($chequeReq, 2, '.', '');
        
        
        
        $dr_cr_dtls=mysqli_query($con,"SELECT *,sum(dr) as totldr,sum(cr) as totlcr FROM (
            (SELECT 1 AS usertype, 1 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.challan_no AS invoice_no, 
                CASE WHEN a.is_tcs=1 THEN b.billed_tot 
                ELSE SUM(c.totl) 
                END AS cr, NULL AS dr, a.challan_dt AS createddate 
                FROM fin_inv_proc_supplier a 
                RIGHT JOIN fin_inv_proc_supplier_tcs b ON a.id=b.sup_id 
                RIGHT JOIN fin_inv_proc_meterial c ON a.id=c.inv_supplier_id
                LEFT JOIN prj_supplier d ON d.id=a.suplr_id 
                WHERE a.apv_status=1 AND a.challan_no!='' AND d.sup_status='1' AND a.suplr_id='$suplr_id' GROUP BY a.id)
            UNION ALL
            (SELECT 1 AS usertype, 2 AS type, b.id, b.user_id AS userid, d.supplier_name AS username, d.sup_tin_no, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id LEFT JOIN prj_supplier d ON d.id=b.user_id WHERE b.user_type=1 AND d.sup_status='1' AND b.user_id='$suplr_id' AND b.status=1 GROUP BY c.debitnote_id)
            UNION ALL
            (SELECT 1 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup AS userid, c.supplier_name AS username, c.sup_tin_no, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN prj_supplier c ON c.id=a.expense_reasons_subgroup WHERE  b.finl_aprvl='1' AND a.expense_reasons=1 AND c.sup_status='1' AND a.expense_reasons_subgroup='$suplr_id')
            UNION ALL
            (SELECT 1 AS usertype, 5 AS type, a.id, c.nm, d.supplier_name, d.sup_tin_no, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate FROM adjustment_entry a
            LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
            LEFT JOIN prj_supplier d ON c.nm=d.id  
            WHERE a.status=1 AND c.dc_typ=1 AND c.inv_typ=1 AND c.nm='$suplr_id')
            UNION ALL
            (SELECT 1 AS usertype, 5 AS type, a.id, c.nm, d.supplier_name, d.sup_tin_no, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a 
            LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
            LEFT JOIN prj_supplier d ON c.nm=d.id  
            WHERE a.status=1 AND c.dc_typ=2 AND c.inv_typ=1 AND c.nm='$suplr_id')
            UNION ALL
            (SELECT 1 AS usertype, 6 AS type, a.id, b.suplrnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON d.id=b.suplrnm WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnsc_type='Credit' AND b.suplrnm='$suplr_id')
            UNION ALL
            (SELECT 1 AS usertype, 6 AS type, a.id, b.suplrnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON d.id=b.suplrnm WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnsc_type='Debit' AND b.suplrnm='$suplr_id')
            UNION ALL
            (SELECT 1 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=1 AND b.particlr='$suplr_id')
            UNION ALL
            (SELECT 1 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=1 AND b.particlr='$suplr_id')
            UNION ALL
            (SELECT 1 AS usertype, 7 AS type, a.id, a.seltypname AS userid, c.supplier_name AS username, c.sup_tin_no, 'Opening Balance' AS invoice_no,
                CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
                CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
                a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN prj_supplier c ON c.id=a.seltypname WHERE a.status='1' AND c.sup_status='1' AND a.opnbalfor=1 AND a.seltypname='$suplr_id')
        ) results
        ORDER BY createddate ASC");
        $totlsDrCr = mysqli_num_rows($dr_cr_dtls);
        if($totlsDrCr > 0){
            while ($fetchs = mysqli_fetch_object($dr_cr_dtls)) {
                $dr = $fetchs->totldr;
                $cr = $fetchs->totlcr;
            }
            $balance1 = $cr - $dr;
            $balance2 = $balance1;
        } else {
            $balance2 = "0.00";
            $balance1 = "0.00";
        }
        $balance1 = number_format($balance1, 2, '.', '');
        if ($balance1 > 0) $balance1 .= ' Cr';
        else if ($balance1 < 0) $balance1 .= ' Dr';
        
        
        echo json_encode(array('suplr_dr_crVal1'=> $balance1, 'suplr_dr_crVal2' => $balance2, 'inprocessAmntS' => $totraised, 'totpendingtoAsign' => $totpendingtoAsign, 'penToBankingImport' => $penToBankingImport, 'pendingtoApprove' => $totlApvlNotCnclSpl, 'chqReqapvednotcncl' => $chqReqapvednotcncl));
    }
    //--Inprocess Amount Details of Supplier Payement request----
    else if ($action == "detailsView") {
        $totInprocessAmount = $_POST['totl_inpamntS'];
        $pendingtoAsign = $_POST['pendingtoAsign'];
        $pendingtoApprove = $_POST['pendingtoApprove'];
        $penToBankingImport = $_POST['penToBankingImport'];
        $suplir_id = $_POST['suplirid'];
        $getsplr = mysqli_query($con, "SELECT supplier_name,supplier_address FROM prj_supplier WHERE id = '$suplir_id'");
        $ftch_getsplr = mysqli_fetch_object($getsplr);
        $name = $ftch_getsplr->supplier_name;
        $supplier_address = $ftch_getsplr->supplier_address;
        ?>
        <div class="panel panel-info m-1">
            <div class="panel-heading p-1">
                <div class="row">
                    <div class="col-md-12 m-0">
                        <table class="table m-0">
                            <tr style="color:black">
                                <td>
                                    <strong>Supplier Name:- <?php echo $name; ?></strong><br>
                                    <p>Address:- <?php echo $supplier_address; ?></p>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="panel-body p-0" id="showledgerstmtdiv">

                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead>

                        <tr class="">
                            <th style="">Total Inprocess Amount pending for approve</th>
                            <th style="text-align: right;"><?php echo $pendingtoApprove ?></th>
                            <td>
                                <input type="button" class="form-control btn btn-info" value="Details" onclick="extractDetailsFor_InprocesAmntdtls('inprocessAmntPending', 'inprcesAmntAlldetails' ,'<?php echo $suplir_id;?>')" data-toggle="modal" data-target="#popupModal2">
                            </td>
                        </tr>
                        <tr>
                            <th style="">Total Inprocess Amount pending for Banking Import</th>
                            <th style="text-align: right;"><?php echo $penToBankingImport ?></th>
                            <td>
                                <input type="button" class="form-control btn btn-info" value="Details" onclick="extractDetailsFor_InprocesAmntdtls('inprocessAmntBnkImpt', 'inprcesAmntAllBnkImptdetails' ,'<?php echo $suplir_id;?>')" data-toggle="modal" data-target="#popupModal2">
                            </td>
                        </tr>
                        <tr class="">
                            <th style="">Total Approved Amount Pending For Assignment</th>
                            <th style="text-align: right;"><?php echo $pendingtoAsign ?></th>
                            <td>
                                <input type="button" class="form-control btn btn-info" value="Details" onclick="extractDetailsFor_InprocesAmntdtls('inprocessAmntFinlAsign', 'inprcesAmntAllFinlAsigndetails' ,'<?php echo $suplir_id;?>')" data-toggle="modal" data-target="#popupModal2">
                            </td>
                        </tr>
                        
                        <tr class="">
                            <th style="">Total Amount Requested for the Supplier</th>
                            <th style="text-align: right;"><?php echo $totInprocessAmount ?></th>
                            <td></td>
                        </tr>
                      </thead>
                </table>
            </div>
        </div>
        <?php
      
    }
    //--Get Supplier Overall credit limit details popup for Supplier Payement request ----
    else if ($action == "suplrCreditLimit_dtls") {
        $id = $_POST['suplirid'];
        if($id !=0){
            $sql_fetch = mysqli_query($con, "SELECT x.`id`,x.`unique_id`,x.`suplr_id`,x.`fromdt`,x.`todt_Expdt`,x.`suplr_amount`,x.`credit_type`, s.`supplier_name`,s.`supplier_address`,s.`sup_tin_no` FROM `prj_credit_lmt_suplr` x  
            LEFT JOIN `prj_supplier` s ON x.`suplr_id` = s.`id`
            WHERE x.`status`='1' AND x.`credit_type`='Overalllimt' AND x.`approve_status` ='1' AND x.id='$id' ");

            $fetch = mysqli_fetch_object($sql_fetch);
            $credit_type = $fetch->credit_type;
            if ($sql_fetch->num_rows > 0) { 
                ?>
                <div class="row" style="padding:5px 0px;">
                    <div class="col-md-12" style="padding:0px;">
                        <div class="col-md-12 col-xs-12" align="right" style="padding-left:0px;">
                            <button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
                        </div>
                    </div>
                </div>

                <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
                    <style type="text/css">
                        .addrs {
                            width: 33%;
                            word-wrap: break-word;
                            vertical-align: top;
                        }
                    </style>
                    <div class="panel-body" style="padding:5px;">
                        <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                            <div class="table-responsive">
                                <thead>
                                    <tr class="success">
                                        <th>
                                            <strong>Supplier Name: </strong>
                                            <?php
                                            echo " " . $fetch->supplier_name . "</br>";
                                            echo " Address. :- " . $fetch->supplier_address . "</br>";
                                            echo " GST No. :- " . $fetch->sup_tin_no . "</br>";
                                             
                                            ?>
                                        </th>
                                        <td class="addrs">
                                            <strong>Credit Limit Amount :</strong>
                                            <?php
                                            echo "<b><i style='color:red'>" . $fetch->suplr_amount . "</i></b>"; ?>
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>Approval Trail</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <thead>
                                                            <tr class="bg-success" id="disp1">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Status</th>
                                                                <th>Action By</th>
                                                                <th>IP Address</th>
                                                                <th>Date Time</th>
                                                                <th>Message</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $resultapp = mysqli_query($con,"SELECT x.*,m.`fullname` FROM `prj_credit_lmt_suplr_approve` x LEFT JOIN `mstr_emp` m ON x.`approve_by`= m.`id` WHERE x.`prjm_id` ='$id' ORDER BY `id` DESC");
                                                            $a=0;
                                                            while($ftchappv = $resultapp->fetch_object()){
                                                                $a++;
                                                                $emp_name =  $ftchappv->fullname;
                                                                $stats = $ftchappv->status;
                                                                $remark = $ftchappv->remark;
                                                                $ip_address = $ftchappv->ip_address;
                                                                $message_all = $ftchappv->dtlmsg;
                                                                if($remark !=''){
                                                                    $remark_stat = $remark;
                                                                }else{
                                                                    //status ==0 Raised,status ==2 Approved,status ==3 Recheck,status ==1 Passed,status ==4 Rejected
                                                                    if($ftchappv->status == '0'){
                                                                        $remark_stat = "<b style='color:orange;'>Raised</b>";
                                                                    }
                                                                    if($ftchappv->status == '2'){
                                                                        $remark_stat = "<b style='color:green;'>Approve</b>";
                                                                    }
                                                                    if($ftchappv->status == '3'){
                                                                        $remark_stat = "<b style='color:red;'>Recheck</b>";
                                                                    }
                                                                    if($ftchappv->status == '1'){
                                                                        $remark_stat = "<b style='color:blue;'>Passed</b>";
                                                                    }
                                                                    if($ftchappv->status == '4'){
                                                                        $remark_stat = "<b style='color:red;'>Rejected</b>";
                                                                    }
                                                                }
                                                                ?>
                                                                <tr>
                                                                    <td><?php echo $a; ?></td>
                                                                    <td><b><i><?php echo $remark_stat; ?></i></b></td>
                                                                    <td><?php echo $emp_name;?></td>
                                                                    <td><?php echo $ip_address;?></td>
                                                                    <td><?php echo date('d-m-Y h:i:s A', strtotime($ftchappv->approve_date)); ?></td>
                                                                    <td><?php echo $message_all;?></td>
                                                                </tr>
                                                                <?php
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </div>             
                        </table>
                    </div>
                </div>
                    
                <script type="text/javascript">
                    function printit() {
                        var divToPrint = document.getElementById('divtoprint');
                        var newWin = window.open('', 'Print-Window');
                        newWin.document.open();
                        newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
                        newWin.document.close();
                        setTimeout(function() {
                              newWin.close();
                        }, 10);
                    }
                </script>
                <?php
            }else{
                ?>
                <table style="width: 100%;margin:3px">
                    <tr>
                        <td align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
                </table>
                <?php
            }

        }else{
            ?>
            <table style="width: 100%;margin:3px">
                <tr>
                    <td align="center">
                        <strong style="color:red;">! No Record Found</strong>
                    </td>
                </tr>
            </table>
            <?php
        }
        
    }

    //-- Total Inprocess Amount pending for approve Extra details
    else if ($action == "inprcesAmntAlldetails"  && $usrtype=="inprocessAmntPending") {

        $suplirid = $_POST['suplir_id'];
        if($suplirid !=0){
            $amnt = $_POST['amnt'];

            $sql_fetch = mysqli_query($con, "SELECT `supplier_name`,`supplier_address`,`sup_tin_no` FROM `prj_supplier` WHERE id='$suplirid' ");

            $fetch = mysqli_fetch_object($sql_fetch);
            if ($sql_fetch->num_rows > 0) { 
                ?>
                <!-- <div class="row" style="padding:5px 0px;">
                    <div class="col-md-12" style="padding:0px;">
                        <div class="col-md-12 col-xs-12" align="right" style="padding-left:0px;">
                            <button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
                        </div>
                    </div>
                </div> -->

                <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
                    <style type="text/css">
                        .addrs {
                            width: 33%;
                            word-wrap: break-word;
                            vertical-align: top;
                        }
                    </style>
                    <div class="panel-body" style="padding:5px;">
                        <div class="table-responsive">
                            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                            
                                <thead>
                                    <tr class="success">
                                        <th>
                                            <strong>Supplier Name: </strong>
                                            <?php
                                            echo " " . $fetch->supplier_name . "</br>";
                                            echo " Address. :- " . $fetch->supplier_address . "</br>";
                                            echo " GST No. :- " . $fetch->sup_tin_no . "</br>";
                                             
                                            ?>
                                        </th>
                                        <td class="addrs">
                                            <strong>Total Inprocess Amount pending for approve :</strong>
                                            <?php
                                            echo "<b><i style='color:red'>" . $amnt . "</i></b>"; ?>
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!--for others pending start--->
                                    <tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>Others Payment Request Pending Amount</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <thead>
                                                            <tr class="bg-success" id="disp1">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Request No.</th>
                                                                <th>Organisation </th>
                                                                <th>Project Name </th>
                                                                <th>Sub Project Name </th>
                                                                <th>Head </th>
                                                                <th>PFR Responsible Person</th>
                                                                <th>PFR Completetion Date</th>
                                                                <th>Request Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $resultothr = mysqli_query($con,"SELECT x.oreqnum,x.reqst_amt, x.othrhead,x.pfr_comp_time,mstr.fullname,o.organisation,p.pname,s.spname,m.pr_num FROM `fin_payment_request_others` x 
                                                                LEFT JOIN fin_all_pay_request m ON m.pay_request_id=x.payreq_id 
                                                                LEFT JOIN fin_payment_request z ON z.id = x.payreq_id 
                                                                LEFT JOIN mstr_emp mstr ON mstr.id = x.res_person 
                                                                INNER JOIN prj_organisation o ON o.id = m.organisation_id 
                                                                INNER JOIN prj_project p ON p.id = x.prjid 
                                                                INNER JOIN prj_subproject s ON s.id = x.subprj_id 
                                                                WHERE x.`othrhead` = 1 AND x.`prtclr` = '$suplirid' AND m.payreq_status != '6' AND m.payreq_status != '1' AND z.`payreqdt` > '2024-01-01' ORDER BY x.`id` DESC");
                                                            $a=0;
                                                            $totlmnt = 0;
                                                            if(mysqli_num_rows($resultothr) > 0){
                                                                while($ftch_othr = $resultothr->fetch_object()){
                                                                    $a++;
                                                                    $reqNo =  $ftch_othr->pr_num;
                                                                    $reqst_amt =  $ftch_othr->reqst_amt;
                                                                    $othrhead =  ($ftch_othr->othrhead ==1) ? 'MATERIAL SUPPLIER' : '';
                                                                    $org_name =  $ftch_othr->organisation;
                                                                    $emp_name =  $ftch_othr->fullname;
                                                                    $prj_nm =  $ftch_othr->pname;
                                                                    $subprj_nm = $ftch_othr->spname;
                                                                    $pfr_comp_time = date('d-m-Y h:i:s A', strtotime($ftch_othr->pfr_comp_time));
                                                                    
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $a; ?></td>
                                                                        <td><?php echo $reqNo;?></td>
                                                                        <td><?php echo $org_name; ?></td>
                                                                        <td><?php echo $prj_nm;?></td>
                                                                        <td><?php echo $subprj_nm;?></td>
                                                                        <td><?php echo $othrhead;?></td>
                                                                        <td><?php echo $emp_name;?></td>
                                                                        <td><?php echo $pfr_comp_time; ?></td>
                                                                        <td><?php echo $reqst_amt;?></td>
                                                                    </tr>
                                                                    <?php
                                                                    $totlmnt += $reqst_amt;
                                                                }
                                                                ?>
                                                                <tr>
                                                                    <td colspan="8">Total</td>
                                                                    <td><b><i style='color:green'><?php echo number_format($totlmnt, 2, '.', '');;?></i></b> </td>
                                                                    
                                                                </tr>
                                                                <?php
                                                            }else{
                                                                echo '<tr><td colspan="9" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                    <!--for others pending end--->
                                    <!---for Supplier pending start---->
                                    <tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>Supplier Payment Request Pending Amount</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <thead>
                                                            <tr class="bg-success" id="disp1">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Request No.</th>
                                                                <th>Organisation </th>
                                                                <th>Project Name </th>
                                                                <th>Request For </th>
                                                                <th>Request Person</th>
                                                                <th>Payment Request Date</th>
                                                                <th>Request Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $resultsplr = mysqli_query($con,"SELECT x.id,x.pr_num,x.payreq_dt,x.payreq_amt,x.request_for,o.organisation, mstr.fullname,a.prjctnm,p.pname FROM fin_all_pay_request x 
                                                                LEFT JOIN fin_payment_request y ON y.id = x.pay_request_id 
                                                                LEFT JOIN fin_payment_request_supplier a ON a.payreq_id = x.pay_request_id 
                                                                LEFT JOIN prj_supplier z ON x.party_name = z.id 
                                                                LEFT JOIN prj_organisation o ON o.id = x.organisation_id 
                                                                LEFT JOIN mstr_emp mstr ON mstr.id = x.payreq_by_id 
                                                                INNER JOIN prj_project p ON p.id = a.prjctnm 
                                                                WHERE x.request_for = 'Supplier' AND x.payreq_status != '6' AND x.payreq_status != '1' AND x.party_name = '$suplirid' AND y.payreqdt >'2024-01-01' ORDER BY x.`id` DESC");
                                                            $b=0;
                                                            $totlmnt = 0;
                                                            if(mysqli_num_rows($resultsplr) > 0){
                                                                while($ftch_splr = $resultsplr->fetch_object()){
                                                                    $b++;
                                                                    $reqNo =  $ftch_splr->pr_num;
                                                                    $payreq_amt =  $ftch_splr->payreq_amt;
                                                                    $request_for =  $ftch_splr->request_for;
                                                                    $org_name =  $ftch_splr->organisation;
                                                                    $emp_name =  $ftch_splr->fullname;
                                                                    $prj_nm =  $ftch_splr->pname;
                                                                    $payreq_dt = date('d-m-Y h:i:s A', strtotime($ftch_splr->payreq_dt));
                                                                    
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $b; ?></td>
                                                                        <td><?php echo $reqNo;?></td>
                                                                        <td><?php echo $org_name; ?></td>
                                                                        <td><?php echo $prj_nm;?></td>
                                                                        <td><?php echo $request_for;?></td>
                                                                        <td><?php echo $emp_name;?></td>
                                                                        <td><?php echo $payreq_dt; ?></td>
                                                                        <td><?php echo $payreq_amt;?></td>
                                                                    </tr>
                                                                    <?php
                                                                    $totlmnt += $payreq_amt;
                                                                }
                                                                ?>
                                                                <tr>
                                                                    <td colspan="7">Total</td>
                                                                    <td><b><i style='color:green'><?php echo number_format($totlmnt, 2, '.', '');;?></i></b> </td>
                                                                    
                                                                </tr>
                                                                <?php
                                                            }else{
                                                                echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                    <!---for Supplier pending end---->
                                    <!---for Adjustment Entry pending start---->
                                    <tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>Adjustment Entry Pending Amount</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <thead>
                                                            <tr class="bg-success" id="disp1">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Adjustment No.</th>
                                                                <th>Organisation </th>
                                                                <th>Project Name </th>
                                                                <th>Invoice Type </th>
                                                                <th> Type </th>
                                                                <th>Request Person</th>
                                                                <th>Entry Date</th>
                                                                <th>Request Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $resultadj = mysqli_query($con,"SELECT a.id,a.dbt,a.inv_typ,a.dc_typ,b.adj_no,b.entry_date,o.organisation, mstr.fullname,p.pname FROM `adjustment_entry_details`a 
                                                            LEFT JOIN adjustment_entry b on (b.id=a.adj_id) 
                                                            LEFT JOIN prj_organisation o ON o.id = b.org_id
                                                            LEFT JOIN prj_project p ON p.id = a.prj
                                                            LEFT JOIN mstr_emp mstr ON mstr.id = a.created_by 
                                                            WHERE a.inv_typ ='1' AND b.status NOT IN ('1','6') AND a.dc_typ='1' AND a.nm='$suplirid' AND b.entry_date > '2024-01-01' ORDER BY a.`id` DESC");
                                                            $c=0;
                                                            $totlmnt = 0;
                                                            if(mysqli_num_rows($resultadj) > 0){
                                                                while($ftch_adj = $resultadj->fetch_object()){
                                                                    $c++;
                                                                    $adj_no =  $ftch_adj->adj_no;
                                                                    $dbt =  $ftch_adj->dbt;
                                                                    $inv_typ =  ($ftch_adj->inv_typ ==1) ? 'Material Supplier' :'';
                                                                    $dc_typ =  ($ftch_adj->dc_typ ==1) ? 'Debit' :'';
                                                                    $org_name =  $ftch_adj->organisation;
                                                                    $emp_name =  $ftch_adj->fullname;
                                                                    $prj_nm =  $ftch_adj->pname;
                                                                    $entry_date = date('d-m-Y h:i:s A', strtotime($ftch_adj->entry_date));
                                                                    
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $c; ?></td>
                                                                        <td><?php echo $adj_no;?></td>
                                                                        <td><?php echo $org_name; ?></td>
                                                                        <td><?php echo $prj_nm;?></td>
                                                                        <td><?php echo $inv_typ;?></td>
                                                                        <td><?php echo $dc_typ;?></td>
                                                                        <td><?php echo $emp_name;?></td>
                                                                        <td><?php echo $entry_date; ?></td>
                                                                        <td><?php echo $dbt;?></td>
                                                                    </tr>
                                                                    <?php
                                                                    $totlmnt += $dbt;
                                                                }
                                                                ?>
                                                                <tr>
                                                                    <td colspan="8">Total</td>
                                                                    <td><b><i style='color:green'><?php echo number_format($totlmnt, 2, '.', '');;?></i></b> </td>
                                                                </tr>
                                                                <?php
                                                            }else{
                                                                echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                    <!---for Adjustment Entry pending end---->
                                    <!---for Journal expence entry pending start---->
                                    <tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>Journal expence Pending Amount</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <thead>
                                                            <tr class="bg-success" id="disp1">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Referance No.</th>
                                                                <th>Organisation </th>
                                                                <th>Project Name </th>
                                                                <th>Sub Project Name </th>
                                                                <th> Type </th>
                                                                <th>Request Person</th>
                                                                <th>Expiry Date</th>
                                                                <th>Request Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $resultjurnl = mysqli_query($con,"SELECT a.id,a.amount,a.expense_reasons,a.exp_dt,b.ref_no,b.organisation,mstr.fullname,o.organisation,p.pname,s.spname FROM `exp_journal_expenditure`a 
                                                                LEFT JOIN `exp_journal_entry`b ON (b.id =a.journal_id) 
                                                                INNER JOIN mstr_emp mstr ON mstr.id = b.entered_by 
                                                                INNER JOIN prj_organisation o ON o.id = b.organisation 
                                                                INNER JOIN prj_project p ON p.id = b.project 
                                                                INNER JOIN prj_subproject s ON s.id = b.subproject 
                                                                WHERE a.expense_reasons='1' AND a.expense_reasons_subgroup = '$suplirid' AND b.finl_aprvl NOT IN('1','2') AND a.exp_dt > '2024-01-01' ORDER BY a.`id` DESC");
                                                            $d=0;
                                                            $totlmnt = 0;
                                                            if(mysqli_num_rows($resultjurnl) > 0){
                                                                while($ftch_jurnl = $resultjurnl->fetch_object()){
                                                                    $d++;
                                                                    $ref_no =  $ftch_jurnl->ref_no;
                                                                    $amount =  $ftch_jurnl->amount;
                                                                    $expense_reasons =  ($ftch_jurnl->expense_reasons ==1) ? 'Material Supplier' :'';
                                                                    $org_name =  $ftch_jurnl->organisation;
                                                                    $emp_name =  $ftch_jurnl->fullname;
                                                                    $prj_nm =  $ftch_jurnl->pname;
                                                                    $subprj_nm =  $ftch_jurnl->spname;
                                                                    $exp_dt = date('d-m-Y h:i:s A', strtotime($ftch_jurnl->exp_dt));
                                                                    
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $d; ?></td>
                                                                        <td><?php echo $ref_no;?></td>
                                                                        <td><?php echo $org_name; ?></td>
                                                                        <td><?php echo $prj_nm;?></td>
                                                                        <td><?php echo $subprj_nm;?></td>
                                                                        <td><?php echo $expense_reasons;?></td>
                                                                        <td><?php echo $emp_name;?></td>
                                                                        <td><?php echo $exp_dt; ?></td>
                                                                        <td><?php echo $amount;?></td>
                                                                    </tr>
                                                                    <?php
                                                                    $totlmnt +=$amount;
                                                                }
                                                                ?>
                                                                <tr>
                                                                    <td colspan="8">Total</td>
                                                                    <td><b><i style='color:green'><?php echo number_format($totlmnt, 2, '.', '');;?></i></b> </td>
                                                                </tr>
                                                                <?php
                                                            }else{
                                                                echo '<tr><td colspan="9" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                    <!---for Journal expence entry pending end---->
                                    <!---for Cheque Request pending start---->
                                    <!---<tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>Cheque Request Pending Amount</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <thead>
                                                            <tr class="bg-success" id="disp1">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Cheque No.</th>
                                                                <th>Organisation </th>
                                                                <th>Project Name </th>
                                                                <th>Cheque Type </th>
                                                                <th> Purpose  </th>
                                                                <th>Request Person</th>
                                                                <th>Entry Date</th>
                                                                <th>Request Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $resultchq = mysqli_query($con,"SELECT x.`id`,x.chquniqnm,x.`amount`,x.`chqtyp`,x.`propstyp`,x.`entrydate`,y.project,mstr.fullname,o.organisation,p.pname FROM `chq_rqentry` x 
                                                                LEFT JOIN `chq_rqentry_apnd` y ON (y.chq_rqentryid =x.id) 
                                                                INNER JOIN mstr_emp mstr ON mstr.id = x.enteredby
                                                                INNER JOIN prj_organisation o ON o.id = x.organisation
                                                                INNER JOIN prj_project p ON p.id = y.project 
                                                                WHERE x.propstyp='1' AND x.`prtynm` = '$suplirid' AND x.`aprvl_status` NOT IN('2','4','3') AND x.`entrydate` > '2024-01-01'  ORDER BY x.`id` DESC");
                                                            $e=0;
                                                            $totlmnt = 0;
                                                            if(mysqli_num_rows($resultchq) > 0){
                                                                while($ftch_chq = $resultchq->fetch_object()){
                                                                    $e++;
                                                                    $chquniqnm =  $ftch_chq->chquniqnm;
                                                                    $amount =  $ftch_chq->amount;
                                                                    $propstyp =  ($ftch_chq->propstyp ==1) ? 'Supply' :'';
                                                                    $org_name =  $ftch_chq->organisation;
                                                                    $emp_name =  $ftch_chq->fullname;
                                                                    $prj_nm =  $ftch_chq->pname;
                                                                    $chqtyp =  $ftch_chq->chqtyp;
                                                                    $entrydate = date('d-m-Y h:i:s A', strtotime($ftch_chq->entrydate));
                                                                    
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $e; ?></td>
                                                                        <td><?php echo $chquniqnm;?></td>
                                                                        <td><?php echo $org_name; ?></td>
                                                                        <td><?php echo $prj_nm;?></td>
                                                                        <td><?php echo $chqtyp;?></td>
                                                                        <td><?php echo $propstyp;?></td>
                                                                        <td><?php echo $emp_name;?></td>
                                                                        <td><?php echo $entrydate; ?></td>
                                                                        <td><?php echo $amount;?></td>
                                                                    </tr>
                                                                    <?php
                                                                    $totlmnt +=$amount;
                                                                }
                                                                ?>
                                                                <tr>
                                                                    <td colspan="8">Total</td>
                                                                    <td><b><i style='color:green'><?php echo number_format($totlmnt, 2, '.', '');;?></i></b> </td>
                                                                </tr>
                                                                <?php
                                                            }else{
                                                                echo '<tr><td colspan="9" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>---->
                                    <!---for Cheque Request pending start---->
                                    <!---for LC Request pending start---->
                                     <!---<tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>LC Request Pending Amount</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <thead>
                                                            <tr class="bg-success" id="disp1">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Lc No.</th>
                                                                <th>Organisation </th>
                                                                <th>Project Name </th>
                                                                <th> Purpose  </th>
                                                                <th>Request Person</th>
                                                                <th>Entry Date</th>
                                                                <th>Request Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $resultlc = mysqli_query($con,"SELECT x.`id`, x.`purpose`, x.`lcrno`, x.`lcrdt`, y.`organisation`, a.`pname`, c.`fullname` 
                                                                FROM `fin_lcr` x
                                                                LEFT JOIN `prj_organisation` y ON x.`org`=y.`id`
                                                                LEFT JOIN `prj_project` a ON x.`pr_id`=a.`id`
                                                                LEFT JOIN `mstr_emp` c ON x.`enter_by`=c.`id`
                                                                WHERE x.`status`='1' AND x.`party`='$suplirid' AND x.`purpose`='Supplier' AND x.aprv_status IN ('0','1','2') AND x.`lcrdt` > '2024-01-01' ORDER BY x.`id` DESC");
                                                            $f=0;
                                                            $totlmnt = 0;
                                                            if(mysqli_num_rows($resultlc) > 0){
                                                                while($ftch_lc = $resultlc->fetch_object()){
                                                                    $f++;
                                                                    $ids =  $ftch_lc->id;
                                                                    $lcrno =  $ftch_lc->lcrno;
                                                                    $purpose =  $ftch_lc->purpose;
                                                                    $org_name =  $ftch_lc->organisation;
                                                                    $emp_name =  $ftch_lc->fullname;
                                                                    $prj_nm =  $ftch_lc->pname;
                                                                    $lcrdt = date('d-m-Y h:i:s A', strtotime($ftch_lc->lcrdt));
                                                                    $lc_reqAmnt = mysqli_query($con,"SELECT SUM(amnt) as amnt FROM `fin_lcr_po_dtls` WHERE `lcr_id`='".$ids."' "); 
                                                                    $ftch_lc_reqAmnt=mysqli_fetch_object($lc_reqAmnt);
                                                                    $amount = $ftch_lc_reqAmnt->amnt;
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $f; ?></td>
                                                                        <td><?php echo $lcrno;?></td>
                                                                        <td><?php echo $org_name; ?></td>
                                                                        <td><?php echo $prj_nm;?></td>
                                                                        <td><?php echo $purpose;?></td>
                                                                        <td><?php echo $emp_name;?></td>
                                                                        <td><?php echo $lcrdt; ?></td>
                                                                        <td><?php echo $amount;?></td>
                                                                    </tr>
                                                                    <?php
                                                                    $totlmnt +=$amount;
                                                                }
                                                                ?>
                                                                <tr>
                                                                    <td colspan="7">Total</td>
                                                                    <td><b><i style='color:green'><?php echo number_format($totlmnt, 2, '.', '');;?></i></b> </td>
                                                                </tr>
                                                                <?php
                                                            }else{
                                                                echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>---->
                                    <!---for LC Request pending start---->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                    
                <script type="text/javascript">
                    function printit() {
                        var divToPrint = document.getElementById('divtoprint');
                        var newWin = window.open('', 'Print-Window');
                        newWin.document.open();
                        newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
                        newWin.document.close();
                        setTimeout(function() {
                              newWin.close();
                        }, 10);
                    }
                </script>
                <?php
            }else{
                ?>
                <table style="width: 100%;margin:3px">
                    <tr>
                        <td align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
                </table>
                <?php
            }

        }else{
            ?>
            <table style="width: 100%;margin:3px">
                <tr>
                    <td align="center">
                        <strong style="color:red;">! No Record Found</strong>
                    </td>
                </tr>
            </table>
            <?php
        }

    }
    
    //-- Total Inprocess Amount pending for Banking Import
    else if ($action == "inprcesAmntAllBnkImptdetails"  && $usrtype=="inprocessAmntBnkImpt") {
        $suplirid = $_POST['suplir_id'];
        if($suplirid !=0){
            $amnt = $_POST['amnt'];

            $sql_fetch = mysqli_query($con, "SELECT `supplier_name`,`supplier_address`,`sup_tin_no` FROM `prj_supplier` WHERE id='$suplirid' ");

            $fetch = mysqli_fetch_object($sql_fetch);
            if ($sql_fetch->num_rows > 0) { 
                ?>
                <!-- <div class="row" style="padding:5px 0px;">
                    <div class="col-md-12" style="padding:0px;">
                        <div class="col-md-12 col-xs-12" align="right" style="padding-left:0px;">
                            <button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
                        </div>
                    </div>
                </div> -->

                <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
                    <style type="text/css">
                        .addrs {
                            width: 33%;
                            word-wrap: break-word;
                            vertical-align: top;
                        }
                    </style>
                    <div class="panel-body" style="padding:5px;">
                        <div class="table-responsive">
                            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                            
                                <thead>
                                    <tr class="success">
                                        <th>
                                            <strong>Supplier Name: </strong>
                                            <?php
                                            echo " " . $fetch->supplier_name . "</br>";
                                            echo " Address. :- " . $fetch->supplier_address . "</br>";
                                            echo " GST No. :- " . $fetch->sup_tin_no . "</br>";
                                             
                                            ?>
                                        </th>
                                        <td class="addrs">
                                            <strong>Total Inprocess Amount pending for Banking Import :</strong>
                                            <?php
                                            echo "<b><i style='color:#0772cd'>" . $amnt . "</i></b>"; ?>
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!---for Other Payment Request start---->
                                    <tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>Others Payment Request Amount</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <thead>
                                                            <tr class="bg-success" id="disp1">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Request No.</th>
                                                                <th>sOrganisation </th>
                                                                <th>Project Name </th>
                                                                <th>Sub Project Name </th>
                                                                <th>Head </th>
                                                                <th>PFR Responsible Person</th>
                                                                <th>PFR Completetion Date</th>
                                                                <th>Request Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $resultothr = mysqli_query($con,"SELECT x.oreqnum,x.reqst_amt, x.othrhead,x.pfr_comp_time,mstr.fullname,o.organisation,p.pname,s.spname,m.pr_num FROM `fin_payment_request_others` x 
                                                                LEFT JOIN fin_all_pay_request m ON m.pay_request_id=x.payreq_id 
                                                                LEFT JOIN fin_payment_request z ON z.id = x.payreq_id 
                                                                LEFT JOIN mstr_emp mstr ON mstr.id = x.res_person 
                                                                INNER JOIN prj_organisation o ON o.id = m.organisation_id 
                                                                INNER JOIN prj_project p ON p.id = x.prjid 
                                                                INNER JOIN prj_subproject s ON s.id = x.subprj_id 
                                                                WHERE x.`othrhead` = '1' AND x.`prtclr` = '$suplirid' AND m.payreq_status = '1' AND z.`payreqdt` > '2024-01-01' ORDER BY x.`id` DESC");
                                                            $a=0;
                                                            $othrReqstImportAmnt = 0;
                                                            if(mysqli_num_rows($resultothr) > 0){
                                                                while($ftch_othr = $resultothr->fetch_object()){
                                                                    $a++;
                                                                    $reqNo =  $ftch_othr->pr_num;
                                                                    $reqst_amt =  $ftch_othr->reqst_amt;
                                                                    $othrhead =  ($ftch_othr->othrhead ==1) ? 'MATERIAL SUPPLIER' : '';
                                                                    $org_name =  $ftch_othr->organisation;
                                                                    $emp_name =  $ftch_othr->fullname;
                                                                    $prj_nm =  $ftch_othr->pname;
                                                                    $subprj_nm = $ftch_othr->spname;
                                                                    $pfr_comp_time = date('d-m-Y h:i:s A', strtotime($ftch_othr->pfr_comp_time));
                                                                    
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $a; ?></td>
                                                                        <td><?php echo $reqNo;?></td>
                                                                        <td><?php echo $org_name; ?></td>
                                                                        <td><?php echo $prj_nm;?></td>
                                                                        <td><?php echo $subprj_nm;?></td>
                                                                        <td><?php echo $othrhead;?></td>
                                                                        <td><?php echo $emp_name;?></td>
                                                                        <td><?php echo $pfr_comp_time; ?></td>
                                                                        <td><?php echo $reqst_amt;?></td>
                                                                    </tr>
                                                                    <?php
                                                                    $othrReqstImportAmnt += $reqst_amt;
                                                                }
                                                                ?>
                                                                <tr>
                                                                    <td colspan="8">Total</td>
                                                                    <td><b><i style='color:green'><?php echo number_format($othrReqstImportAmnt, 2, '.', '');;?></i></b> </td>
                                                                    
                                                                </tr>
                                                                <?php
                                                            }else{
                                                                echo '<tr><td colspan="9" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                    <!---for Other Payment Request end---->
                                    <!---for Other Payment Entry start---->
                                    <tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>Others Payment Entry Amount</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <thead>
                                                            <tr class="bg-success" id="disp1">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Request No.</th>
                                                                <th>Organisation </th>
                                                                <th>Project Name </th>
                                                                <th>Sub Project Name </th>
                                                                <th>Head </th>
                                                                <th>Status </th>
                                                                <th>Transanction Date</th>
                                                                <th>Paid Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            /*$resultothr = mysqli_query($con,"SELECT x.id,x.paid_othr_amt,x.othrhd,y.trnscto,r.transac_dt,f.pr_num,o.organisation,p.pname,s.spname FROM `fin_payment_entry_others` x 
                                                                LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                LEFT JOIN `fin_banking_imports` r ON (y.bnkimprt_id = r.id) 
                                                                LEFT JOIN fin_all_pay_request f ON x.pay_rqst_id = f.pay_request_id
                                                                LEFT JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                LEFT JOIN prj_project p ON p.id = x.prj_name 
                                                                LEFT JOIN prj_subproject s ON s.id = x.sprj_name 
                                                                WHERE x.`othrhd` = 1 AND x.particlr = '$suplirid' AND y.pay_approval_stat !='3' AND y.pay_approval_stat !='2' AND r.transac_dt > '2024-01-01' ORDER BY x.`id` DESC");*/

                                                            //-- new code---10-11-2024--
                                                            $resultothr = mysqli_query($con,"SELECT x.id,x.paid_othr_amt,x.othrhd,y.trnscto,r.transac_dt,y.preqnum,y.pay_approval_stat,o.organisation,p.pname,s.spname FROM `fin_payment_entry_others` x 
                                                                LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                LEFT JOIN `fin_banking_imports` r ON (y.bnkimprt_id = r.id)
                                                                LEFT JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                LEFT JOIN prj_project p ON p.id = x.prj_name 
                                                                LEFT JOIN prj_subproject s ON s.id = x.sprj_name 
                                                                WHERE x.`othrhd` = 1 AND x.particlr = '$suplirid' AND y.pay_approval_stat IN ('0','1') AND r.transac_dt > '2024-01-01' ORDER BY x.`id` DESC");
                                                            $a=0;
                                                            $othrPayEntryImportamnt = 0;
                                                            if(mysqli_num_rows($resultothr) > 0){
                                                                while($ftch_othr = $resultothr->fetch_object()){
                                                                    $a++;
                                                                    $reqNo =  $ftch_othr->preqnum;
                                                                    $paid_othr_amt =  $ftch_othr->paid_othr_amt;
                                                                    $othrhd =  ($ftch_othr->othrhd ==1) ? 'MATERIAL SUPPLIER' : '';
                                                                    $org_name =  $ftch_othr->organisation;
                                                                    $prj_nm =  $ftch_othr->pname;
                                                                    $subprj_nm = $ftch_othr->spname;
                                                                    $transac_dt = date('d-m-Y h:i:s A', strtotime($ftch_othr->transac_dt));
                                                                    $pay_apvl_stat = $ftch_Spayenty->pay_approval_stat;
                                                                    if($pay_apvl_stat == '1'){
                                                                        $stus_msg = 'Confirmation Stage';
                                                                    } else if($pay_apvl_stat == '0'){
                                                                        $stus_msg = 'Initial stage';
                                                                    } else if($pay_apvl_stat == '2'){
                                                                        $stus_msg = 'Final Approved';
                                                                    }else{
                                                                        $stus_msg = 'Not Available';
                                                                    }
                                                                    
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $a; ?></td>
                                                                        <td><?php echo $reqNo;?></td>
                                                                        <td><?php echo $org_name; ?></td>
                                                                        <td><?php echo $prj_nm;?></td>
                                                                        <td><?php echo $subprj_nm;?></td>
                                                                        <td><?php echo $othrhd;?></td>
                                                                        <td><?php echo $stus_msg;?></td>
                                                                        <td><?php echo $transac_dt; ?></td>
                                                                        <td><?php echo $paid_othr_amt;?></td>
                                                                    </tr>
                                                                    <?php
                                                                    $othrPayEntryImportamnt += $paid_othr_amt;
                                                                }
                                                                ?>
                                                                <tr>
                                                                    <td colspan="8">Total</td>
                                                                    <td><b><i style='color:green'><?php echo number_format($othrPayEntryImportamnt, 2, '.', '');;?></i></b> </td>
                                                                    
                                                                </tr>
                                                                <?php
                                                            }else{
                                                                echo '<tr><td colspan="9" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                            }
                                                            $totlOthrPayReqImpt = $othrReqstImportAmnt - $othrPayEntryImportamnt;
                                                            echo '<tr>
                                                                    <td colspan="7"></td>
                                                                    <td><b>Total Other Payment Banking Import Amount</b></td>
                                                                    <td><b><i style="color:#0772cd">'.number_format($totlOthrPayReqImpt, 2, '.', '').'</i></b> </td>
                                                                </tr>';
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                    <!-- <tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>Other Payment Banking Import Amount</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <?php
                                                        //=====for Other payment request only approved====
                                                        //-- m.payreq_status ='1' - approval 
                                                        $othrReqAmnt10 = mysqli_query($con, "SELECT sum(x.reqst_amt) as otherReq_amntApvl, x.prtclr FROM `fin_payment_request_others` x 
                                                            LEFT JOIN fin_all_pay_request m ON m.pay_request_id=x.payreq_id 
                                                            LEFT JOIN fin_payment_request z ON z.id = x.payreq_id 
                                                            WHERE x.`othrhead` = 1 AND x.`prtclr` = '$suplirid'  AND m.payreq_status = '1' AND z.`payreqdt` > '2024-01-01' ");
                                                        $otherPaymntAmntFinl = '0.00';
                                                        if( $ftch_othrReqAmnt10 = mysqli_fetch_object($othrReqAmnt10)){
                                                            $otherPaymntAmntFinl = ($ftch_othrReqAmnt10->otherReq_amntApvl === null) ? '0.00' : $ftch_othrReqAmnt10->otherReq_amntApvl;
                                                        }

                                                        //---Other payment entry Import( )
                                                        
                                                        $otherImprt14 = mysqli_query($con, "SELECT x.particlr,sum(x.paid_othr_amt)as otherImprtNtPaied  FROM `fin_payment_entry_others` x 
                                                            LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                            LEFT JOIN `fin_banking_imports` r ON (y.bnkimprt_id = r.id) 
                                                            WHERE x.`othrhd` = 1 AND x.particlr = '$suplirid' AND y.pay_approval_stat IN ('0','1','2') AND r.transac_dt > '2024-01-01' ");
                                                        $otherImptAmnt ='0.00';
                                                        if( $ftch_otherImprt14 = mysqli_fetch_object($otherImprt14)) {
                                                            $otherImptAmnt = ($ftch_otherImprt14->otherImprtNtPaied === null) ? '0.00' : $ftch_otherImprt14->otherImprtNtPaied;
                                                        }


                                                        $totlotherImportAmount = ($otherPaymntAmntFinl - $otherImptAmnt);

                                                        
                                                        ?>
                                                        <tr>
                                                            <td colspan="7">Total Other Payment Banking Import Amount</td>
                                                            <td><b><i style='color:#0772cd'><?php echo number_format($totlotherImportAmount, 2, '.', '');?></i></b> </td>
                                                        </tr>
                                                            
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr> -->
                                    <!---for Other Payment Entry end---->
                                    <!---for Supplier Payment Request Banking Import start---->
                                    <tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>Supplier Payment Request </strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <thead>
                                                            <tr class="bg-success" id="disp1">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Request No.</th>
                                                                <th>Organisation </th>
                                                                <th>Project Name </th>
                                                                <th>Request For </th>
                                                                <th>Request Person</th>
                                                                <th>Payment Request Date</th>
                                                                <th>Request Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $resultsplr = mysqli_query($con,"SELECT x.id,x.pr_num,x.payreq_dt,x.payreq_amt,x.request_for,o.organisation, mstr.fullname,a.prjctnm,p.pname FROM fin_all_pay_request x 
                                                                LEFT JOIN fin_payment_request y ON y.id = x.pay_request_id 
                                                                LEFT JOIN fin_payment_request_supplier a ON a.payreq_id = x.pay_request_id 
                                                                LEFT JOIN prj_supplier z ON x.party_name = z.id 
                                                                LEFT JOIN prj_organisation o ON o.id = x.organisation_id 
                                                                LEFT JOIN mstr_emp mstr ON mstr.id = x.payreq_by_id 
                                                                INNER JOIN prj_project p ON p.id = a.prjctnm 
                                                                WHERE x.request_for = 'Supplier' AND x.payreq_status = '1' AND x.party_name = '$suplirid' AND y.payreqdt >'2024-01-01' ORDER BY x.`id` DESC");
                                                            $a=0;
                                                            $splrPayReqImptAmnt = 0;
                                                            if(mysqli_num_rows($resultsplr) > 0){
                                                                while($ftch_splr = $resultsplr->fetch_object()){
                                                                    $a++;
                                                                    $reqNo =  $ftch_splr->pr_num;
                                                                    $payreq_amt =  $ftch_splr->payreq_amt;
                                                                    $request_for =  $ftch_splr->request_for;
                                                                    $org_name =  $ftch_splr->organisation;
                                                                    $emp_name =  $ftch_splr->fullname;
                                                                    $prj_nm =  $ftch_splr->pname;
                                                                    $payreq_dt = date('d-m-Y h:i:s A', strtotime($ftch_splr->payreq_dt));
                                                                    
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $a; ?></td>
                                                                        <td><?php echo $reqNo;?></td>
                                                                        <td><?php echo $org_name; ?></td>
                                                                        <td><?php echo $prj_nm;?></td>
                                                                        <td><?php echo $request_for;?></td>
                                                                        <td><?php echo $emp_name;?></td>
                                                                        <td><?php echo $payreq_dt; ?></td>
                                                                        <td><b><i style='color:green'><?php echo $payreq_amt;?></i></b></td>
                                                                    </tr>
                                                                    <?php
                                                                    $splrPayReqImptAmnt +=$payreq_amt;
                                                                }
                                                                ?>
                                                                <tr>
                                                                    <td colspan="7">Total</td>
                                                                    <td><b><i style='color:red'><?php echo number_format($splrPayReqImptAmnt, 2, '.', '');?></i></b> </td>
                                                                </tr>
                                                                <?php
                                                            }else{
                                                                echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                    <!---for Supplier Payment Request Banking Import end---->
                                    <!---for Supplier Payment Entry Banking Import start---->
                                    <tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>Supplier Payment Entry </strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <thead>
                                                            <tr class="bg-success" id="disp1">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Request No.</th>
                                                                <th>Organisation </th>
                                                                <th>Project Name </th>
                                                                <th>Request For </th>
                                                                <th>Status</th>
                                                                <th>Transaction date</th>
                                                                <th>Request Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            /*$resultSpayenty = mysqli_query($con,"SELECT x.id, x.trns_paid_amnt,y.trnscto,r.transac_dt,f.pr_num,o.organisation,p.pname FROM `fin_payment_entry_supplier` x 
                                                                LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
                                                                LEFT JOIN fin_all_pay_request f ON x.pay_rqst_id = f.pay_request_id
                                                                LEFT JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                LEFT JOIN prj_project p ON p.id = x.prj_name 
                                                                WHERE x.suplrnm = '$suplirid' AND y.pay_approval_stat ='2' AND r.transac_dt >'2024-01-01' ORDER BY x.`id` DESC");*/
                                                            //--------------09-11-2024---------------
                                                            $resultSpayenty = mysqli_query($con,"SELECT x.id,x.pr_paid_amnt, x.trns_rqst_amt,y.trnscto,y.preqnum,y.pay_approval_stat,r.transac_dt,o.organisation,p.pname FROM `fin_payment_entry_supplier` x 
                                                                LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
                                                                LEFT JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                LEFT JOIN prj_project p ON p.id = x.prj_name 
                                                                WHERE x.suplrnm = '$suplirid' AND y.pay_approval_stat IN ('1','0','2') AND r.transac_dt >'2024-01-01' ORDER BY x.`id` DESC");

                                                            //-- fin_payment_entry TABALE REQUEST NO. 

                                                            $b=0;
                                                            $splrPayEntyImptAmnt = 0;
                                                            $trns_paid_amnt = 0;
                                                            if(mysqli_num_rows($resultSpayenty) > 0){
                                                                while($ftch_Spayenty = $resultSpayenty->fetch_object()){
                                                                    $b++;
                                                                    $reqNo = $ftch_Spayenty->preqnum;
                                                                    $trns_pid_amnt =  $ftch_Spayenty->trns_paid_amnt;
                                                                    $pr_paid_amnt =  $ftch_Spayenty->pr_paid_amnt;
                                                                    $trns_paid_amnt = $trns_pid_amnt + $pr_paid_amnt;
                                                                    $trnscto =  $ftch_Spayenty->trnscto;
                                                                    $org_name =  $ftch_Spayenty->organisation;
                                                                    $prj_nm =  $ftch_Spayenty->pname;
                                                                    $payreq_dt = date('d-m-Y h:i:s A', strtotime($ftch_Spayenty->payreq_dt));
                                                                    $pay_approval_stat = $ftch_Spayenty->pay_approval_stat;
                                                                    if($pay_approval_stat == '1'){
                                                                        $sts_msg = 'Confirmation Stage';
                                                                    } else if($pay_approval_stat == '0'){
                                                                        $sts_msg = 'Initial stage';
                                                                    } else if($pay_approval_stat == '2'){
                                                                        $sts_msg = 'Final Approved';
                                                                    }else{
                                                                        $sts_msg = 'Not Available';
                                                                    }

                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $b; ?></td>
                                                                        <td><?php echo $reqNo;?></td>
                                                                        <td><?php echo $org_name; ?></td>
                                                                        <td><?php echo $prj_nm;?></td>
                                                                        <td><?php echo $trnscto;?></td>
                                                                        <td><?php echo $sts_msg;?></td>
                                                                        <td><?php echo $payreq_dt; ?></td>
                                                                        <td><b><i style='color:green'><?php echo $trns_paid_amnt;?></i></b></td>
                                                                    </tr>
                                                                    <?php
                                                                    $splrPayEntyImptAmnt +=$trns_paid_amnt;
                                                                }
                                                                ?>
                                                                <tr>
                                                                    <td colspan="7">Total</td>
                                                                    <td><b><i style='color:red'><?php echo number_format($splrPayEntyImptAmnt, 2, '.', '');;?></i></b> </td>
                                                                </tr>
                                                                <?php
                                                            }else{
                                                                echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                            }
                                                            $totlsuplrPayReqImpt = $splrPayReqImptAmnt - $splrPayEntyImptAmnt;
                                                            echo '<tr>
                                                                    <td colspan="6"></td>
                                                                    <td><b>Total Supplier Payment Banking Import Amount</b></td>
                                                                    <td><b><i style="color:#0772cd">'.number_format($totlsuplrPayReqImpt, 2, '.', '').'</i></b> </td>
                                                                </tr>';
                                                            ?>
                                                        </tbody>
                                                    </table>

                                                    <!-- SELECT (x.reqst_amt) as otherReq_amnt, x.prtclr FROM `fin_payment_request_others` x 
                                                    LEFT JOIN fin_all_pay_request m ON m.pay_request_id=x.payreq_id 
                                                    LEFT JOIN fin_payment_request z ON z.id = x.payreq_id 
                                                    WHERE x.`othrhead` = 1 AND x.`prtclr` = '$suplr_id'  AND m.payreq_status = '1' AND z.`payreqdt` > '2024-01-01'  -->

                                                    <!-- SELECT x.particlr,sum(x.paid_othr_amt)as otherAsign_notpaid FROM `fin_payment_entry_others` x 
                                                    LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                    LEFT JOIN `fin_banking_imports` r ON (y.bnkimprt_id = r.id) 
                                                    WHERE x.`othrhd` = 1 AND x.particlr = '$suplr_id' AND y.pay_approval_stat IN ('0','1','2')  AND r.transac_dt > '2024-01-01' -->
                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                    <!---for Supplier Payment Entry Banking Import end---->
                                    <!===========Cheque all condition Related Data Import start==========>
                                        <?php
                                        //=====for cheque Entry only approved ====
                                        //- x.`prps_rl_nm`='1' and AND x.`prps_typ`='1' - only for supplier 
                                        //- x.`approvestatus`='1' cheque entry live
                                        //-x.`recvdstatus`='2' cheque entry accept 

                                        $chqEntry10 = mysqli_query($con,"SELECT SUM(x.`amount`) AS totlChqEntryAmnt FROM `chqissueentry` x LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.id  WHERE x.`prps_rl_nm`='1' AND x.`prps_typ`='1' AND x.`party_rl_nm`='$suplirid' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND x.entrydate > '2024-01-01' "); //- total cheque entry live and received amount  (only for supplier basis)
                                        $chqEntyAmnt = '0.00';

                                        if ($ftch_chqEnty10 = mysqli_fetch_object($chqEntry10)) {
                                            $chqEntyAmnt = ($ftch_chqEnty10->totlChqEntryAmnt !== null) ? $ftch_chqEnty10->totlChqEntryAmnt : '0.00';
                                        }

                                        //---total cheque payment entry import pending
                                        //-y.pay_approval_stat =3 cancle
                                        //-y.pay_approval_stat =0,1 pending
                                        //-y.pay_approval_stat =2 approved

                                        // $chqImprt11 = mysqli_query($con, "SELECT SUM(x.paid_amnt) as chqImprtNtPaied FROM `fin_payment_entry_chq` x 
                                        //     LEFT JOIN `fin_payment_entry`y ON(y.id = x.payent_id) 
                                        //     LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
                                        //     WHERE x.chqclient = '$suplirid' AND y.pay_approval_stat NOT IN ('3') AND r.transac_dt >'2024-01-01'"); 

                                        //- new code -10-11-2024--
                                        $chqImprt11 = mysqli_query($con, "SELECT SUM(x.paid_amnt) as chqImprtNtPaied FROM `fin_payment_entry_chq` x 
                                            LEFT JOIN `fin_payment_entry`y ON(y.id = x.payent_id) 
                                            LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
                                            WHERE x.chqclient = '$suplirid' AND y.pay_approval_stat IN ('0','1','2') AND r.transac_dt >'2024-01-01'");
                                        $chqImprtAmnt = '0.00';
                                        if($ftch_chqimprt11 = mysqli_fetch_object($chqImprt11) ){

                                            $chqImprtAmnt = ($ftch_chqimprt11->chqImprtNtPaied !== null) ? $ftch_chqimprt11->chqImprtNtPaied : '0.00';
                                        }
                                        ?>
                                        <!---for Cheque Entry amount start---->
                                        <!---<tr>
                                            <td colspan="2" class="p-0">
                                                <div class="panel panel-default p-0">
                                                    <div class="panel-heading"><strong>Cheque Entry Amount</strong></div>
                                                    <div class="panel-body p-0 m-1">
                                                        <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                            <thead>
                                                                <tr class="bg-success" id="disp1">
                                                                    <th style="width: 73px;">Sl.NO</th>
                                                                    <th>Cheque Request No.</th>
                                                                    <th>Cheque No.</th>
                                                                    <th>Organisation </th>
                                                                    <th>CHQ Type </th>
                                                                    <th>Purpose </th>
                                                                    <th>Party / Client</th>
                                                                    <th>Payment Req Person</th>
                                                                    <th>Payment Req Date</th>
                                                                    <th>Request Amount</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $chqEntryAmntData = 0;
                                                                if($chqEntyAmnt != $chqImprtAmnt){
                                                                    $resultchqEnty = mysqli_query($con,"SELECT x.*,x.created_on ,x.prps_rl_nm,x.chqtyp,x.entrydate,x.`amount` ,y.chquniqnm,z.organisation,n.no_ofchq,m.fullname,s.supplier_name FROM `chqissueentry` x 
                                                                        LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.id  
                                                                        LEFT JOIN `prj_supplier` s ON x.`party_rl_nm`=x.id  
                                                                        LEFT JOIN `prj_organisation` z ON x.`organisation`=z.id
                                                                        LEFT JOIN `chq_bkno_list` n ON x.`chqno`=n.id   
                                                                        LEFT JOIN `mstr_emp` m ON x.`created_by`=m.id   
                                                                        WHERE x.`prps_rl_nm`='1' AND x.`prps_typ`='1' AND x.`party_rl_nm`='$suplirid' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND x.entrydate > '2024-01-01' ");
                                                                    $a=0;
                                                                    if(mysqli_num_rows($resultchqEnty) > 0){
                                                                        while($ftch_chq = $resultchqEnty->fetch_object()){
                                                                            $a++;
                                                                            $reqNo =  $ftch_chq->chquniqnm;
                                                                            $chqNo =  $ftch_chq->no_ofchq;
                                                                            $chqtyp =  $ftch_chq->chqtyp;
                                                                            $purpos =  ($ftch_chq->prps_rl_nm ==1) ? 'SUPPLY' : '';
                                                                            $org_name =  $ftch_chq->organisation;
                                                                            $emp_name =  $ftch_chq->fullname;
                                                                            $prty_clintNm =  $ftch_chq->supplier_name;
                                                                            $entryAmount =  $ftch_chq->amount;
                                                                            
                                                                            $created_on = date('d-m-Y h:i:s A', strtotime($ftch_chq->created_on));
                                                                           
                                                                            ?>
                                                                            <tr>
                                                                                <td><?php echo $a; ?></td>
                                                                                <td><?php echo $reqNo;?></td>
                                                                                <td><?php echo $chqNo;?></td>
                                                                                <td><?php echo $org_name; ?></td>
                                                                                <td><?php echo $chqtyp;?></td>
                                                                                <td><?php echo $purpos;?></td>
                                                                                <td><?php echo $prty_clintNm;?></td>
                                                                                <td><?php echo $emp_name;?></td>
                                                                                <td><?php echo $created_on; ?></td>
                                                                                <td><b><i style='color:green'><?php echo $entryAmount;?></i></b></td>
                                                                            </tr>
                                                                            <?php
                                                                            $chqEntryAmntData += $entryAmount;
                                                                        }
                                                                        ?>
                                                                        <tr>
                                                                            <td colspan="9">Total</td>
                                                                            <td><b><i style='color:red'><?php echo number_format($chqEntryAmntData, 2, '.', '');;?></i></b> </td>
                                                                            
                                                                        </tr>
                                                                        <?php
                                                                    }else{
                                                                        echo '<tr><td colspan="9" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                                    }
                                                                }else{
                                                                    echo '<tr><td colspan="9" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                                }
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>
                                            </td>
                                        </tr>---->
                                        <!---for Cheque Entry amount end---->
                                        <!---for Cheque Payment Entry start---->
                                        <!---<tr>
                                            <td colspan="2" class="p-0">
                                                <div class="panel panel-default p-0">
                                                    <div class="panel-heading"><strong>Cheque Payment Entry Amount</strong></div>
                                                    <div class="panel-body p-0 m-1">
                                                        <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                            <thead>
                                                                <tr class="bg-success" id="disp1">
                                                                    <th style="width: 73px;">Sl.NO</th>
                                                                    <th>Cheque Request No.</th>
                                                                    <th>Cheque No.</th>
                                                                    <th>Payment Request No.</th>
                                                                    <th>Organisation </th>
                                                                    <th>Cheque Type</th>
                                                                    <th>Transaction Date</th>
                                                                    <th>Transaction Amount</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $chqPaymntAmntData = 0;
                                                                if($chqEntyAmnt != $chqImprtAmnt){
                                                                    // $resultchqpay = mysqli_query($con,"SELECT x.id, x.paid_amnt,y.trnscto,r.transac_dt,f.pr_num,o.organisation,c.chqno,c.chqtyp,d.chquniqnm FROM `fin_payment_entry_chq` x 
                                                                    //     LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                    //     LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
                                                                    //     LEFT JOIN fin_all_pay_request f ON x.pay_rqst_id = f.pay_request_id
                                                                    //     LEFT JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                    //     LEFT JOIN chqissueentry c ON c.id = x.chqno
                                                                    //     INNER JOIN chq_rqentry d ON d.id = c.reqno
                                                                    //     WHERE x.chqclient = '$suplirid' AND y.pay_approval_stat IN ('0','1','2') AND r.transac_dt >'2024-01-01' ORDER BY x.id DESC");

                                                                    ///--new query 13-11-2024 ------
                                                                    $resultchqpay = mysqli_query($con,"SELECT x.id, x.paid_amnt,y.trnscto,r.transac_dt,y.preqnum,o.organisation,c.chqno,c.chqtyp,d.chquniqnm FROM `fin_payment_entry_chq` x 
                                                                        LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                        LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
                                                                        LEFT JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                        LEFT JOIN chqissueentry c ON c.id = x.chqno
                                                                        INNER JOIN chq_rqentry d ON d.id = c.reqno
                                                                        WHERE x.chqclient = '$suplirid' AND y.pay_approval_stat IN ('0','1','2') AND r.transac_dt >'2024-01-01' ORDER BY x.id DESC");
                                                                    $c=0;
                                                                    if(mysqli_num_rows($resultchqpay) > 0){
                                                                        while($ftchChqpay = $resultchqpay->fetch_object()){
                                                                            $c++;
                                                                            $chqreqNo =  $ftchChqpay->chquniqnm;
                                                                            $chqno =  $ftchChqpay->chqno;
                                                                            //$reqNo =  $ftchChqpay->pr_num;
                                                                            $reqNo =  $ftchChqpay->preqnum;
                                                                            $paid_amnt =  $ftchChqpay->paid_amnt;
                                                                            $chqtyp =  $ftchChqpay->chqtyp;
                                                                            $org_name =  $ftchChqpay->organisation;
                                                                            $transac_dt = date('d-m-Y h:i:s A', strtotime($ftchChqpay->transac_dt));
                                                                            
                                                                            ?>
                                                                            <tr>
                                                                                <td><?php echo $c; ?></td>
                                                                                <td><?php echo $chqreqNo;?></td>
                                                                                <td><?php echo $chqno;?></td>
                                                                                <td><?php echo $reqNo;?></td>
                                                                                <td><?php echo $org_name; ?></td>
                                                                                <td><?php echo $chqtyp;?></td>
                                                                                <td><?php echo $transac_dt; ?></td>
                                                                                <td><b><i style='color:green'><?php echo $paid_amnt;?></i></b></td>
                                                                            </tr>
                                                                            <?php
                                                                            $chqPaymntAmntData +=$paid_amnt;
                                                                        }
                                                                        ?>
                                                                        <tr>
                                                                            <td colspan="7">Total</td>
                                                                            <td><b><i style='color:red'><?php echo number_format($chqPaymntAmntData, 2, '.', '');;?></i></b> </td>
                                                                        </tr>
                                                                        <?php
                                                                    }else{
                                                                        echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                                    }
                                                                    
                                                                }else{
                                                                    echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Cheque Payment Entory Data</strong></td></tr>';
                                                                } 
                                                                $totlChequePayImptData = $chqEntryAmntData - $chqPaymntAmntData;
                                                                echo '<tr>
                                                                        <td colspan="6"></td>
                                                                        <td><b>Total Cheque Payment Banking Import Amount</b></td>
                                                                        <td><b><i style="color:#0772cd">'.number_format($totlChequePayImptData, 2, '.', '').'</i></b> </td>
                                                                    </tr>'; 
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>
                                            </td>
                                        </tr>---->
                                        <!---for Cheque Payment Entry end---->
                                    <!---<!===========Cheque all condition Related Data Import start==========>
                                    <!===========LC all condition Related Data Import start==========>---->
                                        <?php
                                        //--------LC ENTRY only approval amount-------
                                        $lcEnty14 = mysqli_query($con, "SELECT SUM(`amnt`) AS totlamntLcEnty FROM `fin_lce` WHERE `partyid`='$suplirid' AND `aprv_status`='2' AND `dt` > '2024-01-01'");
                                        
                                        $lcEntryAmnt = '0.00';
                                        if( $ftch_lcEnty14 = mysqli_fetch_object($lcEnty14)){
                                            $lcEntryAmnt = ($ftch_lcEnty14->totlamntLcEnty !== null) ? $ftch_lcEnty14->totlamntLcEnty : '0.00' ;
                                        }

                                        //---new code to get total import LC payment entry amount 0,1 =pending and 2=approved 
                                        $lcImprt14 = mysqli_query($con, "SELECT SUM(x.paid_amnt) as lcImprtNtPaied FROM `fin_payment_entry_lc` x 
                                        LEFT JOIN `fin_payment_entry`y ON(y.id = x.payent_id) 
                                        LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
                                        WHERE x.client_id = '$suplirid' AND y.pay_approval_stat IN('0','1','2') AND r.transac_dt >'2024-01-01'"); 
                                        $lcPaymntAmnt = '0.00';
                                        if( $ftch_lcImprt14 = mysqli_fetch_object($lcImprt14) ) {
                                            $lcPaymntAmnt = ($ftch_lcImprt14->lcImprtNtPaied === null) ? '0.00' : $ftch_lcImprt14->lcImprtNtPaied;
                                        }
                                        ?>
                                        <!---for LC Entry amount start---->
                                        <!---<tr>
                                            <td colspan="2" class="p-0">
                                                <div class="panel panel-default p-0">
                                                    <div class="panel-heading"><strong>LC Entry Amount</strong></div>
                                                    <div class="panel-body p-0 m-1">
                                                        <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                            <thead>
                                                                <tr class="bg-success" id="disp1">
                                                                    <th style="width: 73px;">Sl.NO</th>
                                                                    <th>Lc Request No.</th>
                                                                    <th>LC Number</th>
                                                                    <th>Organisation </th>
                                                                    <th>Client </th>
                                                                    <th>Payment Req Person</th>
                                                                    <th>Payment Req Date</th>
                                                                    <th>Request Amount</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $lcEntryAmntData = 0;
                                                                if($lcEntryAmnt != $lcPaymntAmnt){
                                                                    // $resultLcEnty = mysqli_query($con,"SELECT x.*,x.created_on ,x.prps_rl_nm,x.chqtyp,x.entrydate,x.`amount` ,y.chquniqnm,z.organisation,n.no_ofchq,m.fullname,s.supplier_name FROM `chqissueentry` x 
                                                                    //     LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.id  
                                                                    //     LEFT JOIN `prj_supplier` s ON x.`party_rl_nm`=x.id  
                                                                    //     LEFT JOIN `prj_organisation` z ON x.`organisation`=z.id
                                                                    //     LEFT JOIN `chq_bkno_list` n ON x.`chqno`=n.id   
                                                                    //     LEFT JOIN `mstr_emp` m ON x.`created_by`=m.id   
                                                                    //     WHERE x.`prps_rl_nm`='1' AND x.`prps_typ`='1' AND x.`party_rl_nm`='$suplirid' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND x.entrydate > '2024-01-01' ");


                                                                    $resultLcEnty = mysqli_query($con,"SELECT x.id,x.partyid, x.lcnum,x.amnt,y.`organisation`, z.`supplier_name`, a.`lcrno`, m.`fullname`,x.created_on,x.`dt` FROM `fin_lce` x 
                                                                        LEFT JOIN `fin_lcr` a ON x.`lcrreqnum`=a.`id` 
                                                                        LEFT JOIN `prj_supplier` z ON x.`partyid`=z.`id` 
                                                                        LEFT JOIN `prj_organisation` y ON x.`orgid`=y.`id` 
                                                                        LEFT JOIN `mstr_emp` m ON x.`created_by`= m.`id` 
                                                                        WHERE x.`status`='1' AND x.`aprv_status`='2' AND x.`partyid`='$suplirid' AND x.`dt` > '2024-01-01'");
                                                                    $d=0;
                                                                    if(mysqli_num_rows($resultLcEnty) > 0){
                                                                        while($ftch_lc = $resultLcEnty->fetch_object()){
                                                                            $d++;
                                                                            $lcReqNo =  $ftch_lc->lcrno;
                                                                            $lcNo =  $ftch_lc->lcnum;
                                                                            $org_name =  $ftch_lc->organisation;
                                                                            $emp_name =  $ftch_lc->fullname;
                                                                            $clintNm =  $ftch_lc->supplier_name;
                                                                            $entryAmount =  $ftch_lc->amnt;
                                                                            
                                                                            $created_on = date('d-m-Y h:i:s A', strtotime($ftch_lc->created_on));
                                                                           
                                                                            ?>
                                                                            <tr>
                                                                                <td><?php echo $d; ?></td>
                                                                                <td><?php echo $lcReqNo;?></td>
                                                                                <td><?php echo $lcNo;?></td>
                                                                                <td><?php echo $org_name; ?></td>
                                                                                <td><?php echo $clintNm;?></td>
                                                                                <td><?php echo $emp_name;?></td>
                                                                                <td><?php echo $created_on; ?></td>
                                                                                <td><b><i style='color:green'><?php echo $entryAmount;?></i></b></td>
                                                                            </tr>
                                                                            <?php
                                                                            $lcEntryAmntData += $entryAmount;
                                                                        }
                                                                        ?>
                                                                        <tr>
                                                                            <td colspan="7">Total</td>
                                                                            <td><b><i style='color:red'><?php echo number_format($lcEntryAmntData, 2, '.', '');;?></i></b> </td>
                                                                            
                                                                        </tr>
                                                                        <?php
                                                                    }else{
                                                                        echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                                    }
                                                                }else{
                                                                    echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                                }
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>
                                            </td>
                                        </tr>---->
                                        <!---for LC Entry amount end---->
                                        <!---for LC Payment Entry amount start---->
                                        <!---<tr>
                                            <td colspan="2" class="p-0">
                                                <div class="panel panel-default p-0">
                                                    <div class="panel-heading"><strong>LC Payment Entry Amount</strong></div>
                                                    <div class="panel-body p-0 m-1">
                                                        <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                            <thead>
                                                                <tr class="bg-success" id="disp1">
                                                                    <th style="width: 73px;">Sl.NO</th>
                                                                    <th>Lc Request No.</th>
                                                                    <th>Lc No.</th>
                                                                    <th>Payment Request No.</th>
                                                                    <th>Organisation </th>
                                                                    <th>Type</th>
                                                                    <th>Transaction Date</th>
                                                                    <th>Transaction Amount</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                // Check if there is a discrepancy and fetch payment details if needed
                                                                $lcPaymntEntryAmntData = 0;
                                                                if($lcEntryAmnt != $lcPaymntAmnt){

                                                                    $resultLcpay = mysqli_query($con,"SELECT x.id, x.total_amt, x.transc_dt, y.preqnum, y.trnscto,o.organisation,lce.lcnum,l.lcrno FROM `fin_payment_entry_lc` x 
                                                                        LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                        LEFT JOIN `fin_banking_imports` r ON (y.bnkimprt_id = r.id)
                                                                        INNER JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                        INNER JOIN `fin_lce` lce ON (x.lc_id = lce.id)
                                                                        INNER JOIN `fin_lcr` l ON (lce.lcrreqnum = l.id) 
                                                                        WHERE x.client_id = '$suplirid' AND y.pay_approval_stat IN ('0','1','2') AND r.transac_dt >'2024-01-01' ORDER BY x.id DESC");
                                                                    $e=0;
                                                                    if(mysqli_num_rows($resultLcpay) > 0){
                                                                        while($ftchLcpay = $resultLcpay->fetch_object()){
                                                                            $e++;
                                                                            $lcReqNo =  $ftchLcpay->lcrno;
                                                                            $lcno =  $ftchLcpay->lcnum;
                                                                            $reqNo =  $ftchLcpay->preqnum;
                                                                            $total_amt =  $ftchLcpay->total_amt;
                                                                            $trnscto =  $ftchLcpay->trnscto;
                                                                            $org_name =  $ftchLcpay->organisation;
                                                                            $transc_dt = date('d-m-Y h:i:s A', strtotime($ftchLcpay->transc_dt));
                                                                            
                                                                            ?>
                                                                            <tr>
                                                                                <td><?php echo $e; ?></td>
                                                                                <td><?php echo $lcReqNo;?></td>
                                                                                <td><?php echo $lcno;?></td>
                                                                                <td><?php echo $reqNo;?></td>
                                                                                <td><?php echo $org_name; ?></td>
                                                                                <td><?php echo $chqtyp;?></td>
                                                                                <td><?php echo $transc_dt; ?></td>
                                                                                <td><b><i style='color:green'><?php echo $total_amt;?></i></b></td>
                                                                            </tr>
                                                                            <?php
                                                                            $lcPaymntEntryAmntData +=$total_amt;
                                                                        }
                                                                        ?>
                                                                        <tr>
                                                                            <td colspan="7">Total</td>
                                                                            <td><b><i style='color:red'><?php echo number_format($lcPaymntEntryAmntData, 2, '.', '');;?></i></b> </td>
                                                                        </tr>
                                                                        <?php
                                                                    }else{
                                                                        echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                                    }
                                                                }else{
                                                                    echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No LC Payment Assign </strong></td></tr>';
                                                                }

                                                                $totlLCPayImptData = $lcEntryAmntData - $lcPaymntEntryAmntData;
                                                                echo '<tr>
                                                                        <td colspan="6"></td>
                                                                        <td><b>Total LC Payment Banking Import Amount</b></td>
                                                                        <td><b><i style="color:#0772cd">'.number_format($totlLCPayImptData, 2, '.', '').'</i></b> </td>
                                                                    </tr>';
                                                                
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>
                                            </td>
                                        </tr>---->
                                        <!---for LC Payment Entry amount end---->
                                        <!-- <tr>
                                            <td colspan="2" class="p-0">
                                                <div class="panel panel-default p-0">
                                                    <div class="panel-heading"><strong>LC Payment Banking Import Amount</strong></div>
                                                    <div class="panel-body p-0 m-1">
                                                        <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                            <?php
                                                            //=====for LC Entry only approved====
                                                            //-- `aprv_status`='2' - approval 
                                                            $lcEnty14 = mysqli_query($con, "SELECT SUM(`amnt`) AS totlamntLcEnty FROM `fin_lce` WHERE `partyid`='$suplirid' AND `aprv_status`='2' AND `dt` > '2024-01-01'");
                                                            $lcEntyAmnt = '0.00';
                                                            if( $ftch_lcEnty14 = mysqli_fetch_object($lcEnty14)){
                                                                $lcEntyAmnt = ($ftch_lcEnty14->totlamntLcEnty !== null) ? '0.00' : $ftch_lcEnty14->totlamntLcEnty;
                                                            }

                                                            //---LC payment Import( Only include LC payment assignment data that is not rejected)
                                                            // $lcImprt14 = mysqli_query($con, "SELECT SUM(x.paid_amnt) as lcImprtNtPaied FROM `fin_payment_entry_lc` x 
                                                            //     LEFT JOIN `fin_payment_entry`y ON(y.id = x.payent_id) 
                                                            //     LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
                                                            //     WHERE x.client_id = '$suplirid' AND y.pay_approval_stat !='3' AND r.transac_dt >'2024-01-01'"); 

                                                            //---new code 10-11-2024--
                                                            $lcImprt14 = mysqli_query($con, "SELECT SUM(x.paid_amnt) as lcImprtNtPaied FROM `fin_payment_entry_lc` x 
                                                                LEFT JOIN `fin_payment_entry`y ON(y.id = x.payent_id) 
                                                                LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
                                                                WHERE x.client_id = '$suplirid' AND y.pay_approval_stat IN ('0','1','2') AND r.transac_dt >'2024-01-01'");
                                                            $lcImptAmnt ='0.00';
                                                            if( $ftch_lcImprt14 = mysqli_fetch_object($lcImprt14)) {
                                                                $lcImptAmnt = ($ftch_lcImprt14->lcAsignPaied !== null) ? '0.00' : $ftch_lcImprt14->lcAsignPaied;
                                                            }


                                                            $totlLcImportAmount = ($lcEntyAmnt - $lcImptAmnt);

                                                            
                                                            ?>
                                                            <tr>
                                                                <td colspan="7">Total LC Payment Banking Import Amount</td>
                                                                <td><b><i style='color:#0772cd'><?php echo number_format($totlLcImportAmount, 2, '.', '');;?></i></b> </td>
                                                            </tr>
                                                                
                                                        </table>
                                                    </div>

                                                </div>
                                            </td>
                                        </tr> -->
                                    
                                   <!--- <!===========LC all condition Related Data Import end==========>---->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                    
                <script type="text/javascript">
                    function printit() {
                        var divToPrint = document.getElementById('divtoprint');
                        var newWin = window.open('', 'Print-Window');
                        newWin.document.open();
                        newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
                        newWin.document.close();
                        setTimeout(function() {
                              newWin.close();
                        }, 10);
                    }
                </script>

                <?php
            }else{
                ?>
                <table style="width: 100%;margin:3px">
                    <tr>
                        <td align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
                </table>
                <?php
            }

        }else{
            ?>
            <table style="width: 100%;margin:3px">
                <tr>
                    <td align="center">
                        <strong style="color:red;">! No Record Found</strong>
                    </td>
                </tr>
            </table>
            <?php
        }
    }
    
    //---Total Approved Amount Pending for Final Assign
    else if ($action == "inprcesAmntAllFinlAsigndetails"  && $usrtype=="inprocessAmntFinlAsign") {

        $suplirid = $_POST['suplir_id'];

        if($suplirid !=0){
            $amnt = $_POST['amnt'];

            $sql_fetch = mysqli_query($con, "SELECT `supplier_name`,`supplier_address`,`sup_tin_no` FROM `prj_supplier` WHERE id='$suplirid' ");

            $fetch = mysqli_fetch_object($sql_fetch);
            if ($sql_fetch->num_rows > 0) { 
                ?>
                <!-- <div class="row" style="padding:5px 0px;">
                    <div class="col-md-12" style="padding:0px;">
                        <div class="col-md-12 col-xs-12" align="right" style="padding-left:0px;">
                            <button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
                        </div>
                    </div>
                </div> -->

                <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
                    <style type="text/css">
                        .addrs {
                            width: 33%;
                            word-wrap: break-word;
                            vertical-align: top;
                        }
                    </style>
                    <div class="panel-body" style="padding:5px;">
                        <div class="table-responsive">
                            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                            
                                <thead>
                                    <tr class="success">
                                        <th>
                                            <strong>Supplier Name: </strong>
                                            <?php
                                            echo " " . $fetch->supplier_name . "</br>";
                                            echo " Address. :- " . $fetch->supplier_address . "</br>";
                                            echo " GST No. :- " . $fetch->sup_tin_no . "</br>";
                                             
                                            ?>
                                        </th>
                                        <td class="addrs">
                                            <strong>Total Approved Amount Pending For Assignment :</strong>
                                            <?php
                                            echo "<b><i style='color:red'>" . $amnt . "</i></b>"; ?>
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!--for others payement assign start--->
                                    <tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>Others Payment Assign Amount</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <thead>
                                                            <tr class="bg-success" id="disp1">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Request No.</th>
                                                                <th>Organisation </th>
                                                                <th>Project Name </th>
                                                                <th>Sub Project Name </th>
                                                                <th>Head </th>
                                                                <th>Transanction Date</th>
                                                                <th>Paid Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            /*$resultothr = mysqli_query($con,"SELECT x.id,x.paid_othr_amt,x.othrhd,y.trnscto,r.transac_dt,f.pr_num,o.organisation,p.pname,s.spname FROM `fin_payment_entry_others` x 
                                                                LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                LEFT JOIN `fin_banking_imports` r ON (y.bnkimprt_id = r.id) 
                                                                LEFT JOIN fin_all_pay_request f ON x.pay_rqst_id = f.pay_request_id
                                                                LEFT JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                LEFT JOIN prj_project p ON p.id = x.prj_name 
                                                                LEFT JOIN prj_subproject s ON s.id = x.sprj_name 
                                                                WHERE x.`othrhd` = 1 AND x.particlr = '$suplirid' AND y.pay_approval_stat !='3' AND y.pay_approval_stat !='2' AND r.transac_dt > '2024-01-01' ORDER BY x.`id` DESC");*/

                                                            //-- new code---10-11-2024--
                                                            $resultothr = mysqli_query($con,"SELECT x.id,x.paid_othr_amt,x.othrhd,y.trnscto,r.transac_dt,y.preqnum,o.organisation,p.pname,s.spname FROM `fin_payment_entry_others` x 
                                                                LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                LEFT JOIN `fin_banking_imports` r ON (y.bnkimprt_id = r.id)
                                                                LEFT JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                LEFT JOIN prj_project p ON p.id = x.prj_name 
                                                                LEFT JOIN prj_subproject s ON s.id = x.sprj_name 
                                                                WHERE x.`othrhd` = 1 AND x.particlr = '$suplirid' AND y.pay_approval_stat IN ('0','1') AND r.transac_dt > '2024-01-01' ORDER BY x.`id` DESC");
                                                            $a=0;
                                                            $totlOthrAsignamnt = 0;
                                                            if(mysqli_num_rows($resultothr) > 0){
                                                                while($ftch_othr = $resultothr->fetch_object()){
                                                                    $a++;
                                                                    $reqNo =  $ftch_othr->preqnum;
                                                                    $paid_othr_amt =  $ftch_othr->paid_othr_amt;
                                                                    $othrhd =  ($ftch_othr->othrhd ==1) ? 'MATERIAL SUPPLIER' : '';
                                                                    $org_name =  $ftch_othr->organisation;
                                                                    $prj_nm =  $ftch_othr->pname;
                                                                    $subprj_nm = $ftch_othr->spname;
                                                                    $transac_dt = date('d-m-Y h:i:s A', strtotime($ftch_othr->transac_dt));
                                                                    
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $a; ?></td>
                                                                        <td><?php echo $reqNo;?></td>
                                                                        <td><?php echo $org_name; ?></td>
                                                                        <td><?php echo $prj_nm;?></td>
                                                                        <td><?php echo $subprj_nm;?></td>
                                                                        <td><?php echo $othrhd;?></td>
                                                                        <td><?php echo $transac_dt; ?></td>
                                                                        <td><?php echo $paid_othr_amt;?></td>
                                                                    </tr>
                                                                    <?php
                                                                    $totlOthrAsignamnt += $paid_othr_amt;
                                                                }
                                                                ?>
                                                                <tr>
                                                                    <td colspan="7">Total</td>
                                                                    <td><b><i style='color:green'><?php echo number_format($totlOthrAsignamnt, 2, '.', '');;?></i></b> </td>
                                                                    
                                                                </tr>
                                                                <?php
                                                            }else{
                                                                echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                    <!--for others payement assign end--->
                                    <!---for Supplier Payment Entry Assign start---->
                                    <tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>Supplier Payment Entry Assign Amount</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <thead>
                                                            <tr class="bg-success" id="disp1">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Request No.</th>
                                                                <th>Organisation </th>
                                                                <th>Project Name </th>
                                                                <th>Request For </th>
                                                                <th>Status </th>
                                                                <th>Transaction date</th>
                                                                <th>Request Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            /*$resultSpayenty = mysqli_query($con,"SELECT x.id, x.trns_paid_amnt,y.trnscto,r.transac_dt,f.pr_num,o.organisation,p.pname FROM `fin_payment_entry_supplier` x 
                                                                LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
                                                                LEFT JOIN fin_all_pay_request f ON x.pay_rqst_id = f.pay_request_id
                                                                LEFT JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                LEFT JOIN prj_project p ON p.id = x.prj_name 
                                                                WHERE x.suplrnm = '$suplirid' AND y.pay_approval_stat !='2' AND y.pay_approval_stat !='3' AND r.transac_dt >'2024-01-01' ORDER BY x.`id` DESC");*/
                                                            //-- new code -10-11-2024---
                                                            $resultSpayenty = mysqli_query($con,"SELECT x.id, x.trns_paid_amnt,y.trnscto,r.transac_dt,y.preqnum,y.pay_approval_stat,o.organisation,p.pname FROM `fin_payment_entry_supplier` x 
                                                                LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id)
                                                                LEFT JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                LEFT JOIN prj_project p ON p.id = x.prj_name 
                                                                WHERE x.suplrnm = '$suplirid' AND y.pay_approval_stat IN ('0','1') AND r.transac_dt >'2024-01-01' ORDER BY x.`id` DESC");
                                                            $b=0;
                                                            $splrPayEntyAsignAmnt = 0;
                                                            if(mysqli_num_rows($resultSpayenty) > 0){
                                                                while($ftch_Spayenty = $resultSpayenty->fetch_object()){
                                                                    $b++;
                                                                    $reqNo =  $ftch_Spayenty->preqnum;
                                                                    $trns_paid_amnt =  $ftch_Spayenty->trns_paid_amnt;
                                                                    $trnscto =  $ftch_Spayenty->trnscto;
                                                                    $org_name =  $ftch_Spayenty->organisation;
                                                                    $prj_nm =  $ftch_Spayenty->pname;
                                                                    $payreq_dt = date('d-m-Y h:i:s A', strtotime($ftch_Spayenty->payreq_dt));
                                                                    $pay_approval_stat = $ftch_Spayenty->pay_approval_stat;
                                                                    if($pay_approval_stat == '1'){
                                                                        $sts_msg = 'Confirmation Stage';
                                                                    } else if($pay_approval_stat == '0'){
                                                                        $sts_msg = 'Initial stage';
                                                                    } else if($pay_approval_stat == '2'){
                                                                        $sts_msg = 'Final Approved';
                                                                    }else{
                                                                        $sts_msg = 'Not Available';
                                                                    }
                                                                    
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $b; ?></td>
                                                                        <td><?php echo $reqNo;?></td>
                                                                        <td><?php echo $org_name; ?></td>
                                                                        <td><?php echo $prj_nm;?></td>
                                                                        <td><?php echo $trnscto;?></td>
                                                                        <td><?php echo $sts_msg;?></td>
                                                                        <td><?php echo $payreq_dt; ?></td>
                                                                        <td><b><i style='color:green'><?php echo $trns_paid_amnt;?></i></b></td>
                                                                    </tr>
                                                                    <?php
                                                                    $splrPayEntyAsignAmnt +=$trns_paid_amnt;
                                                                }
                                                                ?>
                                                                <tr>
                                                                    <td colspan="7">Total</td>
                                                                    <td><b><i style='color:red'><?php echo number_format($splrPayEntyAsignAmnt, 2, '.', '');;?></i></b> </td>
                                                                </tr>
                                                                <?php
                                                            }else{
                                                                echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                            }
                                                            
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                    <!---for Supplier Payment Entry Assign end---->
                                    <!---for Cheque Entry start---->
                                    <!---<tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>Cheque Entry Amount</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <?php
                                                        //=====for cheque Entry ====
                                                        //- x.`prps_rl_nm`='1' and AND x.`prps_typ`='1' - only for supplier 
                                                        //- x.`approvestatus`='1' cheque entry live
                                                        //-x.`recvdstatus`='2' cheque entry accept 
                                                        //- If the cheque entry is live and the cheque entry is accepted, then the cheque entry has been finally approved

                                                        $geyChqEntry = mysqli_query($con,"SELECT SUM(x.`amount`) AS totlChqEntryAmnt FROM `chqissueentry` x LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.id  WHERE x.`prps_rl_nm`='1' AND x.`prps_typ`='1' AND x.`party_rl_nm`='$suplirid' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND x.entrydate > '2024-01-01' "); //- total cheque entry live and received amount  (only for supplier basis)
                                                        $chqEntyAmnt_total = '0.00';

                                                        if ($ftch_chqEnty = mysqli_fetch_object($geyChqEntry)) {
                                                            $chqEntyAmnt_total = ($ftch_chqEnty->totlChqEntryAmnt !== null) ? $ftch_chqEnty->totlChqEntryAmnt : '0.00';
                                                        } 

                                                        ?>
                                                        <tr>
                                                            <td>Total Cheque Entry Amount</td>
                                                            <td><b><i style='color:red'><?php echo number_format($chqEntyAmnt_total, 2, '.', '');;?></i></b> </td>
                                                        </tr>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>---->
                                    <!---for Cheque Entry end---->
                                    <!---for Cheque Payment Assign start---->
                                    <!---<tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>Cheque Payment Assign Amount</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <thead>
                                                            <tr class="bg-success" id="disp1">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Cheque Request No.</th>
                                                                <th>Cheque No.</th>
                                                                <th>Payment Request No.</th>
                                                                <th>Organisation </th>
                                                                <th>Cheque Type</th>
                                                                <th>Transaction Date</th>
                                                                <th>Transaction Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            //=====for cheque Entry ====
                                                            //- x.`prps_rl_nm`='1' and AND x.`prps_typ`='1' - only for supplier 
                                                            //- x.`approvestatus`='1' cheque entry live
                                                            //-x.`recvdstatus`='2' cheque entry accept 
                                                            //- If the cheque entry is live and the cheque entry is accepted, then the cheque entry has been finally approved

                                                            $chqEntry10 = mysqli_query($con,"SELECT SUM(x.`amount`) AS totlChqEntryAmnt FROM `chqissueentry` x LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.id  WHERE x.`prps_rl_nm`='1' AND x.`prps_typ`='1' AND x.`party_rl_nm`='$suplirid' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND x.entrydate > '2024-01-01' "); //- total cheque entry live and received amount  (only for supplier basis)
                                                            $chqEntyAmnt = '0.00';

                                                            if ($ftch_chqEnty10 = mysqli_fetch_object($chqEntry10)) {
                                                                $chqEntyAmnt = ($ftch_chqEnty10->totlChqEntryAmnt !== null) ? $ftch_chqEnty10->totlChqEntryAmnt : '0.00';
                                                            }  


                                                            //--cheque entry payment assign 
                                                            $chqAsign12 = mysqli_query($con, "SELECT SUM(x.paid_amnt) as chqAsignPaied FROM `fin_payment_entry_chq` x 
                                                            LEFT JOIN `fin_payment_entry`y ON(y.id = x.payent_id) 
                                                            LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
                                                            WHERE x.chqclient = '$suplirid' AND y.pay_approval_stat NOT IN ('2','3') AND r.transac_dt >'2024-01-01'");

                                                            $chqAsignPaied = '0.00'; 
                                                            if ($ftch_chqAsign12 = mysqli_fetch_object($chqAsign12)) {
                                                                $chqAsignPaied = ($ftch_chqAsign12->chqAsignPaied !== null) ? $ftch_chqAsign12->chqAsignPaied : '0.00';
                                                            }


                                                            if($chqEntyAmnt !== '0.00' && $chqAsignPaied !== '0.00' && $chqEntyAmnt != $chqAsignPaied){


                                                                $resultchqpay = mysqli_query($con,"SELECT x.id, x.paid_amnt,y.trnscto,r.transac_dt,f.pr_num,o.organisation,c.chqno,c.chqtyp,d.chquniqnm FROM `fin_payment_entry_chq` x 
                                                                    LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                    LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
                                                                    LEFT JOIN fin_all_pay_request f ON x.pay_rqst_id = f.pay_request_id
                                                                    LEFT JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                    LEFT JOIN chqissueentry c ON c.id = x.chqno
                                                                    INNER JOIN chq_rqentry d ON d.id = c.reqno
                                                                    WHERE x.chqclient = '$suplirid' AND y.pay_approval_stat NOT IN ('2','3') AND r.transac_dt >'2024-01-01' ORDER BY x.id DESC");
                                                                $c=0;
                                                                $chqPayAsignAmnt = 0;
                                                                if(mysqli_num_rows($resultchqpay) > 0){
                                                                    while($ftchChqpay = $resultchqpay->fetch_object()){
                                                                        $c++;
                                                                        $chqreqNo =  $ftchChqpay->chquniqnm;
                                                                        $chqno =  $ftchChqpay->chqno;
                                                                        $reqNo =  $ftchChqpay->pr_num;
                                                                        $paid_amnt =  $ftchChqpay->paid_amnt;
                                                                        $chqtyp =  $ftchChqpay->chqtyp;
                                                                        $org_name =  $ftchChqpay->organisation;
                                                                        $transac_dt = date('d-m-Y h:i:s A', strtotime($ftchChqpay->transac_dt));
                                                                        
                                                                        ?>
                                                                        <tr>
                                                                            <td><?php echo $c; ?></td>
                                                                            <td><?php echo $chqreqNo;?></td>
                                                                            <td><?php echo $chqno;?></td>
                                                                            <td><?php echo $reqNo;?></td>
                                                                            <td><?php echo $org_name; ?></td>
                                                                            <td><?php echo $chqtyp;?></td>
                                                                            <td><?php echo $transac_dt; ?></td>
                                                                            <td><b><i style='color:green'><?php echo $paid_amnt;?></i></b></td>
                                                                        </tr>
                                                                        <?php
                                                                        $chqPayAsignAmnt +=$paid_amnt;
                                                                    }
                                                                    ?>
                                                                    <tr>
                                                                        <td colspan="7">Total</td>
                                                                        <td><b><i style='color:red'><?php echo number_format($chqPayAsignAmnt, 2, '.', '');;?></i></b> </td>
                                                                    </tr>
                                                                    <?php
                                                                }else{
                                                                    echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                                }
                                                                
                                                            }else{
                                                                echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Cheque Payment Assign</strong></td></tr>';
                                                            }  
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>---->
                                    <!---for Cheque Payment Assign end---->
                                    <!---for LC Entry start---->
                                    <!---<tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>LC Entry Amount</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <?php
                                                        //=====for LC Entry only approved====
                                                        //-- `aprv_status`='2' - approval 
                                                        $getlcEnty = mysqli_query($con, "SELECT SUM(`amnt`) AS totlamntLcEnty FROM `fin_lce` WHERE `partyid`='$suplirid' AND `aprv_status`='2' AND `dt` > '2024-01-01'");
                                                        $lcEntyAmnt_total = '0.00';
                                                        if( $ftch_lcEnty = mysqli_fetch_object($getlcEnty)){
                                                            $lcEntyAmnt_total = ($ftch_lcEnty->totlamntLcEnty !== null) ? '0.00' : $ftch_lcEnty->totlamntLcEnty;
                                                        }

                                                        ?>
                                                        <tr>
                                                            <td>Total LC Entry Amount</td>
                                                            <td><b><i style='color:red'><?php echo number_format($lcEntyAmnt_total, 2, '.', '');;?></i></b> </td>
                                                        </tr>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>---->
                                    <!---for LC Entry end---->
                                    <!---for LC Payment Assign start---->
                                    <!---<tr>
                                        <td colspan="2" class="p-0">
                                            <div class="panel panel-default p-0">
                                                <div class="panel-heading"><strong>LC Payment Assign Amount</strong></div>
                                                <div class="panel-body p-0 m-1">
                                                    <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                        <thead>
                                                            <tr class="bg-success" id="disp1">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Lc Request No.</th>
                                                                <th>Lc No.</th>
                                                                <th>Payment Request No.</th>
                                                                <th>Organisation </th>
                                                                <th>Type</th>
                                                                <th>Transaction Date</th>
                                                                <th>Transaction Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            //=====for LC Entry only approved====
                                                            //-- `aprv_status`='2' - approval 
                                                            $lcEnty14 = mysqli_query($con, "SELECT SUM(`amnt`) AS totlamntLcEnty FROM `fin_lce` WHERE `partyid`='$suplirid' AND `aprv_status`='2' AND `dt` > '2024-01-01'");
                                                            $lcEntyAmnt = '0.00';
                                                            if( $ftch_lcEnty14 = mysqli_fetch_object($lcEnty14)){
                                                                $lcEntyAmnt = ($ftch_lcEnty14->totlamntLcEnty !== null) ? '0.00' : $ftch_lcEnty14->totlamntLcEnty;
                                                            }

                                                            //---Lc Assign (final payment assign  approved )
                                                            $lcAsign15 = mysqli_query($con, "SELECT SUM(x.paid_amnt) as lcAsignPaied FROM `fin_payment_entry_lc` x 
                                                                LEFT JOIN `fin_payment_entry`y ON(y.id = x.payent_id) 
                                                                LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
                                                                WHERE x.client_id = '$suplirid' AND y.pay_approval_stat NOT IN ('2','3') AND r.transac_dt >'2024-01-01'"); 
                                                            $lcAsignPaied ='0.00';
                                                            if( $ftch_lcAsign15 = mysqli_fetch_object($lcAsign15)) {
                                                                $lcAsignPaied = ($ftch_lcAsign15->lcAsignPaied !== null) ? '0.00' : $ftch_lcAsign15->lcAsignPaied;
                                                            }
                                                            
                                                            // Check if there is a discrepancy and fetch payment details if needed
                                                            if ($lcEntyAmnt !== '0.00' && $lcAsignPaied !== '0.00' && $lcEntyAmnt != $lcAsignPaied) {

                                                                $resultLcpay = mysqli_query($con,"SELECT x.id, x.total_amt, x.transc_dt, y.preqnum, y.trnscto,o.organisation,lce.lcnum,l.lcrno FROM `fin_payment_entry_lc` x 
                                                                    LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                    LEFT JOIN `fin_banking_imports` r ON (y.bnkimprt_id = r.id)
                                                                    INNER JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                    INNER JOIN `fin_lce` lce ON (x.lc_id = lce.id)
                                                                    INNER JOIN `fin_lcr` l ON (lce.lcrreqnum = l.id) 
                                                                    WHERE x.client_id = '$suplirid' AND y.pay_approval_stat NOT IN ('2','3') AND r.transac_dt >'2024-01-01' ORDER BY x.id DESC");
                                                                $d=0;
                                                                $lcPayAsignAmnt = 0;
                                                                if(mysqli_num_rows($resultLcpay) > 0){
                                                                    while($ftchLcpay = $resultLcpay->fetch_object()){
                                                                        $d++;
                                                                        $lcReqNo =  $ftchLcpay->lcrno;
                                                                        $lcno =  $ftchLcpay->lcnum;
                                                                        $reqNo =  $ftchLcpay->preqnum;
                                                                        $total_amt =  $ftchLcpay->total_amt;
                                                                        $trnscto =  $ftchLcpay->trnscto;
                                                                        $org_name =  $ftchLcpay->organisation;
                                                                        $transc_dt = date('d-m-Y h:i:s A', strtotime($ftchLcpay->transc_dt));
                                                                        
                                                                        ?>
                                                                        <tr>
                                                                            <td><?php echo $d; ?></td>
                                                                            <td><?php echo $lcReqNo;?></td>
                                                                            <td><?php echo $lcno;?></td>
                                                                            <td><?php echo $reqNo;?></td>
                                                                            <td><?php echo $org_name; ?></td>
                                                                            <td><?php echo $chqtyp;?></td>
                                                                            <td><?php echo $transc_dt; ?></td>
                                                                            <td><b><i style='color:green'><?php echo $total_amt;?></i></b></td>
                                                                        </tr>
                                                                        <?php
                                                                        $lcPayAsignAmnt +=$total_amt;
                                                                    }
                                                                    ?>
                                                                    <tr>
                                                                        <td colspan="7">Total</td>
                                                                        <td><b><i style='color:red'><?php echo number_format($lcPayAsignAmnt, 2, '.', '');;?></i></b> </td>
                                                                    </tr>
                                                                    <?php
                                                                }else{
                                                                    echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                                }
                                                            }else{
                                                                echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No LC Payment Assign </strong></td></tr>';
                                                            }
                                                            
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>---->
                                    <!---for LC Payment Assign end---->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                    
                <script type="text/javascript">
                    function printit() {
                        var divToPrint = document.getElementById('divtoprint');
                        var newWin = window.open('', 'Print-Window');
                        newWin.document.open();
                        newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
                        newWin.document.close();
                        setTimeout(function() {
                              newWin.close();
                        }, 10);
                    }
                </script>
                <?php
            }else{
                ?>
                <table style="width: 100%;margin:3px">
                    <tr>
                        <td align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
                </table>
                <?php
            }

        }else{
            ?>
            <table style="width: 100%;margin:3px">
                <tr>
                    <td align="center">
                        <strong style="color:red;">! No Record Found</strong>
                    </td>
                </tr>
            </table>
            <?php
        }
    }

    //--- Get debit credit Balance of Supplier amount-----////
    else if ($action == "showsupplierledgerstmt") {
        $orgns = 1000;
        $cust_id = $_POST['cust_id'];
        $to_date =  date("d-m-Y");
        //echo $cust_id;exit();

        //==============use function=========
        $en_ledgdtls=$db->getSupplierLedgerstatement('01-01-2000',$to_date,$orgns,$cust_id);
        $ledgdtls=json_decode($en_ledgdtls,true);
        //echo"<pre>";print_r($ledgdtls);echo"</pre>"; exit();
        // $fromdate=$ledgdtls['fromdate'];
        // $todate=$ledgdtls['todate'];
        $organisation=$ledgdtls['organisation'];
        $companynm=$ledgdtls['companynm'];
        $ob=$ledgdtls['ob'];
        if(isset($ledgdtls['filter_ledg_array'])){
            $filter_ledg_array=$ledgdtls['filter_ledg_array'];      
        }
        ?>
        <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
            <div class="panel-heading">
                <div class="row">    
                    <div class="col-md-9">
                        <strong><?=ucwords(strtolower($companynm))?> LEDGER</strong>
                    </div>
                    <!-- <div class="col-md-1" align="right">
                        <button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1,1)">PDF</button>
                    </div>
                    <div class="col-md-1" align="right">
                        <button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf2(2)">Excel</button>
                    </div>
                        
                    <div class="col-md-1" align="right">
                        <button onclick="printlist('showledgerstmtdiv','Supplier Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
                    </div> -->
                </div>
            </div>
            <div class="panel-body" id="showledgerstmtdiv">
                
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead>
                        <tr class="warning">
                            <td colspan="4">
                                <strong>Customer Name : </strong><?=$companynm?><br>
                                <strong>Organisation : </strong><?=$organisation?>
                            </td>
                            <td colspan="4">
                                <?php if(isset($ob)){ ?>
                                    <strong>Opening Balance : </strong>&#8377;<?=$ob?> <?php if($ob<0)echo"Dr.";else if($ob>0)echo"Cr."; ?>
                                <?php } ?>
                            </td>
                        </tr>
                        <tr class="info">
                            <th style="text-align: center;">S/N</th>
                            <th style="text-align: center;">Date</th>
                            <th style="text-align: center;">Reference</th>
                            <th style="text-align: center;">Particulars</th>
                            <th style="text-align: right;">Dr.</th>
                            <th style="text-align: right;">Cr.</th>
                            <th style="text-align: right;">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        if(count($filter_ledg_array)>0){
                            $sl=0;
                            $all_dr=0;
                            $all_cr=0;
                            $all_bal=0;
                            //echo'<pre>';print_r($filter_ledg_array);
                            foreach ($filter_ledg_array as $key => $custrec) {

                                $type=$custrec['type'];
                                $id=$custrec['id'];
                                $invoice_no=$custrec['invoice_no'];

                                if($type==1){
                                    $reference=$invoice_no;
                                    $particular_name="Purchase";
                                }else if($type==2){
                                    $dn_type=$custrec['invtype'];
                                    $reference=$custrec['particular_name'];
                                    $particular_name="$invoice_no";
                                }
                                else if($type==6){
                                    $particular_name="Bank Payment";
                                    $reference=$invoice_no;
                                }
                                else if($type==5 || $type==3){
                                    $particular_name=$custrec['particular_name'];
                                    $reference=$invoice_no;
                                }else{
                                    $particular_name=$invoice_no;
                                    $reference='';
                                }
                                
                                $all_dr+=$dr=$custrec['dr'];
                                if($dr=="")$dr='0.00';
                                $all_cr+=$cr=$custrec['cr'];
                                if($cr=="")$cr='0.00';
                                $all_bal+=$bal=$custrec['bal'];
                                $dr=number_format((float)$dr, 2, '.', '');
                                $cr=number_format((float)$cr, 2, '.', '');
                                $bal=number_format((float)$bal, 2, '.', '');
                                $createddate=$custrec['createddate'];
                                $createddate=date("d-m-Y",strtotime($createddate));
                                $sl++;
                                if($type==7){ ?>
                                    <tr>
                                <?php }else{ ?>
                                    <!-- <tr onclick="showSuppInvDtls(<?=$type?>,<?=$id?>,<?=$dn_type?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2"> -->
                                    <tr style="cursor: pointer;">
                                <?php } ?>
                                    <td align="center"><?=$sl?></td>
                                    <td align="center"><?=$createddate?></td>
                                    <td align="center"><?=$reference?></td>
                                    <td align="center"><?=$particular_name?></td>
                                    <td align="right">&#8377;<?=$dr?></td>
                                    <td align="right">&#8377;<?=$cr?></td>
                                    <td align="right">&#8377;<?=$bal?></td>
                                </tr>
                                <?php
                                
                            }
                            $all_dr=number_format((float)$all_dr, 2, '.', '');
                            $all_cr=number_format((float)$all_cr, 2, '.', '');
                            $all_bal=number_format((float)$all_bal, 2, '.', '');
                            ?>
                            <tr>
                                <td colspan="4" align="right"><strong>Total</strong></td>
                                <td align="right">&#8377;<strong><?=$all_dr?></strong></td>
                                <td align="right">&#8377;<strong><?=$all_cr?></strong></td>
                                <!-- <td align="right">&#8377;<strong><?=$all_bal?></strong></td> -->
                                <td align="right">&#8377;<strong><?=$bal?> <?php if($bal<0)echo"Dr.";else if($bal>0)echo"Cr."; ?></strong></td>
                            </tr>
                        <?php }else{ ?>
                            <tr>
                                <td colspan="4" align="center"><strong style="color:red;">! No Transactions</strong></td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;<?=$ob?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
    } 
   
?>