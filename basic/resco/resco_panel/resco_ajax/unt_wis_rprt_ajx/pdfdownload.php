<?php
//======================================================================================
# Module Name: RESCO Module
# Page Name: pdfdownload.php
# About Page: This page is used for PDF Download for WINT WISE Reports.
# Creation By: PUJA VERMA
# Creation Date: 2023-04-25
# Modification By: PUJA VERMA
# Modification Date: 2023-06-08
# Linked Page(s): unit_wise_report.php, dbFunctions.php, etc
# Database Tables: resco_bill_unitvalu_invice, resco_unitbill, fin_customers, fin_opening_balance, etc
//======================================================================================
//error_reporting(0);
//require_once('../../finance/html2pdf/html2pdf.class.php');
//require_once 'PHPMailer-master/class.phpmailer.php';

require_once('../../../../auth.php');
require_once('../../../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");
include "../../dbFunctions.php";
$db = new Dbfunctions($con);

//**********first page download*************//
if(isset($_POST['action']) && $_POST['action']=="allist_ledgr")
{
    //print_r($_POST); exit();
    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts=date("Y-m-d",strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts=date("Y-m-d",strtotime($todate));
    $custid = $_REQUEST['c_id'];
    if($custid>0){
        $idstmt1="AND a.grupbmsid='$custid'";
        $idstmt2="AND a.seltypname='$custid'";
        $idstmt4="AND b.unit_nmid='$custid'"; ///for collection  
        $idstmt5="AND b.unitnm_id='$custid'";  ///for collection others
        $idstmt6="AND c.unit='$custid'";  ///for collection others
    }
    else {
        $idstmt1="";
        $idstmt2="";
        $idstmt4="";
        $idstmt5="";
        $idstmt6="";  
    }
    //$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

    if($orgns==1000){
        $orgnname="All";
        $orgstmt1="";
        $orgstmt2="";
        $orgstmt6="";
        $orgstmt5="";
        
    }else{
        $orgstmt1=" AND org.id=$orgns"; 
        $orgstmt2=" AND a.orgnsn=$orgns";
        $orgstmt4="AND a.org_id=$orgns";
        $orgstmt6="AND a.orgnsn_name=$orgns";
        $orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
    }
    

    $ledgrres=mysqli_query($con, "SELECT * FROM (
        (SELECT 12 AS usertype, 1 AS type, a.id, b.id AS userid, b.unitname AS username, a.client_id, d.companynm AS client_nm, a.bil_invicnumbr AS invoice_no, NULL AS cr, a.total_value_amnt AS dr, a.bill_dat AS createddate, NULL AS invtype, NULL AS particulars FROM resco_bill_unitvalu_invice a 
            LEFT JOIN `resco_unitbill` b ON a.grupbmsid=b.id 
            LEFT JOIN `prj_project` prj ON (a.p_id=prj.id AND prj.ptype='RESCO') 
            LEFT JOIN `prj_organisation` org ON prj.ptype_org=org.id 
            LEFT JOIN `fin_customers` d ON d.id=a.client_id WHERE a.apval_status='1' $orgstmt1 $idstmt1)
        
        UNION ALL

        (SELECT 12 AS usertype, 5 AS type, a.id, c.unit AS userid, d.unitname AS username,b.nm, f.companynm AS client_nm, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ AS invtype, b.nm AS particulars FROM adjustment_entry a 
        RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id
        LEFT JOIN fin_customers f ON b.nm=f.id  
        LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id
        LEFT JOIN resco_unitbill d ON c.unit=d.id
        WHERE a.status=1 $orgstmt6 AND b.dc_typ=2 AND c.inv_typ=12 AND c.dc_typ=1 AND c.trans_for=2 $idstmt6)
        UNION ALL
        (SELECT 12 AS usertype, 5 AS type, a.id, c.unit AS userid, d.unitname AS username,b.nm, f.companynm AS client_nm, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ AS invtype, b.nm AS particulars FROM adjustment_entry a 
        RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id
        LEFT JOIN fin_customers f ON b.nm=f.id  
        LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id
        LEFT JOIN resco_unitbill d ON c.unit=d.id
        WHERE a.status=1 $orgstmt6 AND b.dc_typ=1 AND c.inv_typ=12 AND c.dc_typ=2 AND c.trans_for=2 $idstmt6)

        UNION ALL

        (SELECT 12 AS usertype, 6 AS type, a.id, d.id AS userid, d.unitname AS username,b.clientnm, f.companynm AS client_nm, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a 
        INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id 
        INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
        LEFT JOIN resco_bill_unitvalu_invice e ON (b.clientnm=e.client_id AND b.unit_nmid=e.grupbmsid)
        LEFT JOIN resco_unitbill d ON e.grupbmsid=d.id
        LEFT JOIN `fin_customers` f ON b.clientnm=f.id
        WHERE a.pay_approval_stat='2' $orgstmt5 AND d.id!='NULL' AND a.trnsc_type='Credit' AND b.debtor_typ='12' AND b.transaction_for='RESCO' $idstmt4 GROUP BY a.pmt_no)
        UNION ALL
        (SELECT 12 AS usertype, 6 AS type, a.id, d.id AS userid, d.unitname AS username,b.clientnm, f.companynm AS client_nm, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a 
        INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id 
        INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
        LEFT JOIN resco_bill_unitvalu_invice e ON (b.clientnm=e.client_id AND b.unit_nmid=e.grupbmsid)
        LEFT JOIN resco_unitbill d ON e.grupbmsid=d.id
        LEFT JOIN `fin_customers` f ON b.clientnm=f.id
        WHERE a.pay_approval_stat='2' $orgstmt5 AND d.id!='NULL' AND a.trnsc_type='Debit' AND b.debtor_typ='12' AND b.transaction_for='RESCO' $idstmt4 GROUP BY a.pmt_no)
        UNION ALL
        (SELECT 12 AS usertype, 6 AS type, a.id, d.id AS userid, d.unitname AS username,b.particlr, f.companynm AS client_nm, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a 
        INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
        LEFT JOIN resco_bill_unitvalu_invice e ON (b.particlr=e.client_id AND b.unitnm_id=e.grupbmsid)
        LEFT JOIN resco_unitbill d ON e.grupbmsid=d.id
        LEFT JOIN `fin_customers` f ON b.particlr=f.id
        WHERE a.pay_approval_stat='2' $orgstmt5 AND d.id!='NULL' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=12 AND b.transctn_for_othr='RESCO' $idstmt5 GROUP BY a.pmt_no)
        UNION ALL
        (SELECT 12 AS usertype, 6 AS type, a.id, d.id AS userid, d.unitname AS username,b.particlr, f.companynm AS client_nm, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a 
        INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id 
        INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
        LEFT JOIN resco_bill_unitvalu_invice e ON (b.particlr=e.client_id AND b.unitnm_id=e.grupbmsid)
        LEFT JOIN resco_unitbill d ON e.grupbmsid=d.id
        LEFT JOIN `fin_customers` f ON b.particlr=f.id
        WHERE a.pay_approval_stat='2' $orgstmt5 AND d.id!='NULL' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=12 AND b.transctn_for_othr='RESCO' $idstmt5 GROUP BY a.pmt_no)
        UNION ALL
        (SELECT 12 AS usertype, 7 AS type, a.id, a.seltypname AS userid, d.unitname AS username, NULL AS client_id, NULL AS client_nm, 'Opening Balance' AS invoice_no,
            CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
            CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
            a.opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM resco_opening_balance a LEFT JOIN resco_unitbill d ON d.id=a.seltypname WHERE a.status='1' $orgstmt2 AND a.opnbalfor=12 AND a.opnbal_date>='$fdts' $idstmt2)
    ) results
        ORDER BY username ASC");
        $credcnt = mysqli_num_rows($ledgrres);
        //exit();
        //echo 2121212;
        $finreport=array();
        while($ledgrrec=mysqli_fetch_assoc($ledgrres)){         
            $usertype=$ledgrrec['usertype'];
            $userid=$ledgrrec['userid'];
            $finreport[$usertype][$userid][]=$ledgrrec;
        }
    
    if($credcnt>0){
        $sl=0;
        $msgg='';
        $msgg.="
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
                $msgg.="
                <table align='center' style='background-color:#EFEFEF;'>
                    <thead>
                        <tr><td colspan='7' align='center'><strong>Unit Wise Report</strong></td></tr>
                        <tr>
                            <td colspan='3' align='center'>
                                <strong>Period : </strong>".$fmdate." to ".$todate."
                            </td>
                            <td colspan='4' align='center'>
                                <strong>Organisation : </strong>".$orgnname."
                            </td>
                        </tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th class='addrs'>Unit Name</th>
                            <th>Client Name</th>
                            <th class='alright'>Opening Balance</th>
                            <th class='alright'>Total Debit</th>
                            <th class='alright'>Total Credit</th>
                            <th class='alright'>Closing Balance</th>
                        </tr>
                    </thead>
                    <tbody>";
                        $sl=0;
                        $all_obamnt=0;
                        $all_dramnt=0;
                        $all_cramnt=0;
                        $all_cbamnt=0;
                        foreach ($finreport as $usrtyp => $usrtypdtl) {
                            foreach ($usrtypdtl as $usrid => $usrdtl) {
                                $sl++;
                                $tot_cr=0;
                                $tot_db=0;
                                if($orgns==1000){
                                    $opnbalamt=$db->shownamefromidAlt("opnbalamt","resco_opening_balance","seltypname=$usrid AND opnbalfor=12 AND opnbal_date<'$fdts'");
                                }else{
                                    $opnbalamt=$db->shownamefromidAlt("opnbalamt","resco_opening_balance","seltypname=$usrid AND opnbalfor=12 AND orgnsn=$orgns AND opnbal_date<'$fdts'");
                                }
                                if($opnbalamt=="")$opnbalamt=0;
                                $opening_balamnt=$opnbalamt;
                                foreach ($usrdtl as $usrrec) {
                                    //echo"<br><pre>";print_r($usrrec);echo"</pre>";exit();
                                    //==========conditions============
                                    $ledg=$usrrec;
                                    $adjid=$ledg['id'];
                                    $type=$ledg['type'];
                                    $userid=$ledg['userid'];
                                    $usrnm=$ledg['username'];
                                    $aeinvtyp=$ledg['invtype'];
                                    $aesupid=$ledg['particulars'];

                                    if($type==1)$client_nm=$ledg['client_nm'];

                                    //========for Adjustment entry========
                                    if($ledg['type']==5){
                                        if($ledg['dr']!=NULL){
                                            $dbcnt=$db->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=1");
                                            if($dbcnt>1){
                                                //$ledg['dr']=$this->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=12 AND nm=$cust_id");
                                                $ledg['dr']=$db->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=12 AND trans_for=2 AND unit=$usrid");
                                            }
                                        }
                                        else if($ledg['cr']!=NULL){
                                            $cdcnt=$db->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2");
                                            if($cdcnt>1){
                                                $ledg['cr']=$db->shownamefromidAlt("crdt","adjustment_entry_details","adj_id=$adjid AND dc_typ=2 AND inv_typ=12 AND trans_for=2 AND unit=$usrid");
                                            }
                                        }

                                        //particulars
                                        
                                        $subtypeqry=$db->getRecordsfromDatabase("subtypenm,lnkwith,col_nm","fin_grouping_subtype","id=$aeinvtyp","","");
                                        while($subtyperec=$subtypeqry->fetch_assoc()){
                                            $subtypenm=$subtyperec['subtypenm'];
                                            $subtypenm=ucwords(strtolower($subtypenm));
                                            $lnkwith=$subtyperec['lnkwith'];
                                            $col_nm=$subtyperec['col_nm'];
                                        }

                                        if($col_nm!='' && $lnkwith!=''){
                                            $supplier_name=$db->shownamefromidAlt($col_nm,$lnkwith,"id=$aesupid");
                                            $supplier_name=ucwords(strtolower($supplier_name));
                                        }else{
                                            $supplier_name='';
                                        }
                                        $ledg['particular_name']=$supplier_name;
                                    }
                                    else if($ledg['type']==6){
                                        $supplier_name=$db->shownamefromidAlt("accnm","fin_bankaccount","id=$aesupid");
                                        $ledg['particular_name']=$supplier_name;
                                    }
                                    //========for Adjustment entry========
                                        $dr=$ledg['dr'];
                                        $cr=$ledg['cr'];
                                        
                                        //=============from to date specific============
                                            if(strtotime($ledg['createddate'])>=strtotime($fdts) && strtotime($ledg['createddate'])<=strtotime($tdts)){
                                                $tot_db+=$dr;
                                                $tot_cr+=$cr;
                                            }
                                            else if(strtotime($ledg['createddate'])<strtotime($fdts)){
                                                $ledg['bal']=$opening_balamnt+$cr-$dr;
                                                $opening_balamnt=$ledg['bal'];
                                            }
                                        //=============from to date specific============
                                        unset($ledg);
                                    //==========conditions============
                                }

                                $closing_balance=$opening_balamnt+$tot_cr-$tot_db;

                                $finsummary[$usrtyp][$usrid]['username']=$usrnm;
                                $finsummary[$usrtyp][$usrid]['gstin']=$gstin;
                                $all_obamnt+=$finsummary[$usrtyp][$usrid]['ob']=$opening_balamnt;
                                $all_dramnt+=$finsummary[$usrtyp][$usrid]['dr']=$tot_db;
                                $all_cramnt+=$finsummary[$usrtyp][$usrid]['cr']=$tot_cr;
                                $all_cbamnt+=$finsummary[$usrtyp][$usrid]['cb']=$closing_balance;
                                //$finsummary[$usrtyp][$usrid]['createddate']=$createddate;
                                $opening_balamnt=number_format((float)$opening_balamnt, 2, '.', '');
                                $tot_db=number_format((float)$tot_db, 2, '.', '');
                                $tot_cr=number_format((float)$tot_cr, 2, '.', '');
                                $closing_balance=number_format((float)$closing_balance, 2, '.', '');
                                $msgg.="
                                <tr>
                                    <td align='center'>".$sl."</td>
                                    <td class='addrs'>".$usrnm."</td>
                                    <td>".$client_nm."</td>
                                    <td class='alright'><img src='../../imageall/rupee.png' height='7' class='rpimg'>".$opening_balamnt."</td>
                                    <td class='alright'><img src='../../imageall/rupee.png' height='7' class='rpimg'>".$tot_db."</td>
                                    <td class='alright'><img src='../../imageall/rupee.png' height='7' class='rpimg'>".$tot_cr."</td>
                                    <td class='alright'><img src='../../imageall/rupee.png' height='7' class='rpimg'>".$closing_balance."</td>
                                </tr>";
                            }
                        }
                        $all_obamnt=number_format((float)$all_obamnt, 2, '.', '');
                        $all_dramnt=number_format((float)$all_dramnt, 2, '.', '');
                        $all_cramnt=number_format((float)$all_cramnt, 2, '.', '');
                        $all_cbamnt=number_format((float)$all_cbamnt, 2, '.', '');
                        $msgg.="
                        <tr>
                            <td colspan='3' align='right'><strong>TOTAL</strong></td>
                            <td align='right'><img src='../../imageall/rupee.png' height='7' class='rpimg'><strong>".$all_obamnt."</strong></td>
                            <td align='right'><img src='../../imageall/rupee.png' height='7' class='rpimg'><strong>".$all_dramnt."</strong></td>
                            <td align='right'><img src='../../imageall/rupee.png' height='7' class='rpimg'><strong>".$all_cramnt."</strong></td>
                            <td align='right'><img src='../../imageall/rupee.png' height='7' class='rpimg'><strong>".$all_cbamnt."</strong></td>
                        </tr>
                    </tbody>
                </table>
            </body>
        </html>";
        //echo $msgg;exit();
        $pdfname="unitname_list".time();        
    }
}
//echo $msgg;
//echo $msgg;exit();

//**********second page download*************//
if(isset($_POST['action']) && $_POST['action']=="allist_ledgr2"){
    //print_r($_POST); exit();
    $usrtype = $_REQUEST['us_type'];  
    $orgns = $_REQUEST['organisation_id'];
    $from_date = $_REQUEST['frm_date'];
    //$fdts=date("Y-m-d",strtotime($from_date));
    $to_date = $_REQUEST['t_date'];
    //$tdts=date("Y-m-d",strtotime($to_date));
    $cust_id = $_REQUEST['c_id'];


    //==============use function=========
        $en_ledgdtls=$db->getEPCstatement($from_date,$to_date,$orgns,$cust_id);
        $ledgdtls=json_decode($en_ledgdtls,true);
        //print_r($en_ledgdtls); exit();
        $fromdate=$ledgdtls['fromdate'];
        $todate=$ledgdtls['todate'];
        $organisation=$ledgdtls['organisation'];
        $companynm=$ledgdtls['companynm'];
        $companynm=ucwords(strtolower($companynm));
        $ob=$ledgdtls['ob'];
        if(isset($ledgdtls['filter_ledg_array'])){
            $filter_ledg_array=$ledgdtls['filter_ledg_array'];      
        }
    //==============use function=========

    //$supplier_address=$db->shownamefromidAlt("vendor_address","prj_vendor","id=$cust_id");

    $sl=0;
    $msgg='';
    $msgg.="
    <html>
        <head>
            <style type='text/css'>
                table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
                .alright{text-align: right;}
                .addrs{width: 140px;word-wrap: break-word;vertical-align: top;}
                .addrs1{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs2{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs3{width: 350px;word-wrap: break-word;vertical-align: top;}
                .addrs4{width: 300px;word-wrap: break-word;vertical-align: top;}
                .rpimg{padding-top:2px;}
            </style>
        </head>
        <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
            $msgg.="
            <table align='center' style='background-color:#EFEFEF;width:650px;'>
                <thead>
                    <tr><td colspan='7' align='center'><strong>Unit Specific Resco Ledger Statement</strong></td></tr>
                    <tr>
                        <td colspan='4' class='addrs3'>
                            <strong>Unit Name : </strong>".$companynm."<br>
                             <strong>Organisation : </strong>".$organisation."<br>
                        </td>
                        <td colspan='3' class='addrs4'>
                           <strong>Period : </strong>".$fromdate." to ".$todate."<br>";
                            if(isset($ob)){
                                $msgg.="<strong>Opening Balance : </strong><img src='../../imageall/rupee.png' height='7' class='rpimg'>$ob";
                            }
                            $msgg.="
                        </td>
                    </tr>
                    <tr class='success'>
                        <th align='center'>S/N</th>
                        <th align='center'>Date</th>
                        <th class='addrs'>Particulars</th>
                        <th class='alright addrs2'>Dr.</th>
                        <th class='alright addrs2'>Cr.</th>
                        <th class='alright addrs2'>Balance</th>
                    </tr>
                </thead>
                <tbody>";
                    $all_dr=0;
                    $all_cr=0;
                    $all_bal=0;
                    if(count($filter_ledg_array)>0){
                        foreach ($filter_ledg_array as $key => $custrec) {
                            $type=$custrec['type'];
                            $id=$custrec['id'];
                            $invoice_no=$custrec['invoice_no'];
                            
                            $all_dr+=$dr=$custrec['dr'];
                            if($dr=="")$dr='0.00';
                            $all_cr+=$cr=$custrec['cr'];
                            if($cr=="")$cr='0.00';
                            $all_bal+=$bal=$custrec['bal'];
                            $bal=number_format((float)$bal, 2, '.', '');
                            $createddate=$custrec['createddate'];
                            $createddate=date("d-m-Y",strtotime($createddate));
                            $dr=number_format((float)$dr, 2, '.', '');
                            $cr=number_format((float)$cr, 2, '.', '');
                            $bal=number_format((float)$bal, 2, '.', '');
                            $sl++;
                            $msgg.="
                            <tr>
                                <td align='center'>".$sl."</td>
                                <td align='center'>".$createddate."</td>
                                <td class='addrs'>".$invoice_no."</td>
                                <td class='alright'><img src='../../imageall/rupee.png' height='7' class='rpimg'>".$dr."</td>
                                <td class='alright'><img src='../../imageall/rupee.png' height='7' class='rpimg'>".$cr."</td>
                                <td class='alright'><img src='../../imageall/rupee.png' height='7' class='rpimg'>".$bal."</td>
                            </tr>";
                        }
                        $all_dr=number_format((float)$all_dr, 2, '.', '');
                        $all_cr=number_format((float)$all_cr, 2, '.', '');
                        $all_bal=number_format((float)$all_bal, 2, '.', '');
                        $msgg.="
                            <tr>
                                <td class='alright' colspan='3'><strong>TOTAL</strong></td>
                                <td class='alright'><img src='../../imageall/rupee.png' height='7' class='rpimg'>".$all_dr."</td>
                                <td class='alright'><img src='../../imageall/rupee.png' height='7' class='rpimg'>".$all_cr."</td>
                                <td class='alright'><img src='../../imageall/rupee.png' height='7' class='rpimg'>".$bal."</td>
                            </tr>";
                    }else{
                        $msgg.="
                            <tr>
                                <td align='center' colspan='3'><strong style='color:red;'>! No Transactions</strong></td>
                                <td class='alright'><img src='../../imageall/rupee.png' height='7' class='rpimg'>0.00</td>
                                <td class='alright'><img src='../../imageall/rupee.png' height='7' class='rpimg'>0.00</td>
                                <td class='alright'><img src='../../imageall/rupee.png' height='7' class='rpimg'>".$ob."</td>
                            </tr>";
                    }
                    $msgg.="
                </tbody>
            </table>
        </body>
    </html>";
    //echo $msgg;exit();
    $pdfname=$companynm."_".time(); 
}
//**********last page download*************//
if(isset($_POST['action']) && $_POST['action']=="all_calcutndtls")
{
    //print_r($_POST);
    $usrtype = $_REQUEST['usrtype'];
    $type = $_REQUEST['type'];
    $actual_id = $_REQUEST['actual_id'];

    //echo"<br>actual_id=".$actual_id; exit();
    $get_bilinvc_dtls=$db->getRecordsfromDatabase("*","resco_bill_unitvalu_invice","id=$actual_id","","");
    $bil_invc_cnt=$get_bilinvc_dtls->num_rows;

    if($bil_invc_cnt>0)
    {
        //while($ftch_bilinvc=$get_bilinvc_dtls->fetch_assoc())
        //{
        $ftch_bilinvc=$get_bilinvc_dtls->fetch_object();
        $inveno=$ftch_bilinvc->bil_invicnumbr;
        $p_id=$ftch_bilinvc->p_id;
        $sub_id=$ftch_bilinvc->sub_id;
        $client_id=$ftch_bilinvc->client_id;
        $unt_id=$ftch_bilinvc->grupbmsid;
        $invice_dat=$ftch_bilinvc->bill_dat;
        $due_date= date('d-m-Y', strtotime($ftch_bilinvc->bill_dat. ' + 10 days'));
        
        //project name
        $prj_name = $db->shownamefromidAlt("pname","prj_project","id=$p_id");
        //orgnization id
        $to_org_id = $db->shownamefromidAlt("ptype_org","prj_project","id=$p_id");
        //orgnization name
        $organisation = $db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id"); 
        //sub project name
        $subprj_name=$db->shownamefromidAlt("spname","prj_subproject","id=$sub_id");

        //valuation state  
        $get_valstat = mysqli_query($con,"SELECT * FROM resco_valuation_add WHERE status='1' AND `org_nm`='".$to_org_id."' AND `project_id`='".$p_id."' AND `subproject_id`='".$sub_id."' AND apvl_status='1' ");

        $ftcho_valstat = mysqli_fetch_object($get_valstat);
        $state_id = $ftcho_valstat->state_nm;

        /// get Consigneer GST No and address
        $get_gstno = mysqli_query($con,"SELECT addrs_1,addrs_2,addrs_3,pin_code,gst_no FROM `pur_address` WHERE `sid`='".$state_id."'  AND `org_id`='".$to_org_id."' AND `addrss_type`='Billing Address' AND `status`='1' ");
        $ftch_gstno = mysqli_fetch_object($get_gstno);
        $consigneer_gstno = $ftch_gstno->gst_no;
        $consigneer_addrs_1 = $ftch_gstno->addrs_1;
        $consigneer_addrs_2 = $ftch_gstno->addrs_2;
        $consigneer_addrs_3 = $ftch_gstno->addrs_3;
        $consigneer_pin_code = $ftch_gstno->pin_code;
        
        /// get Consignee client NAME, GST NO details
        $consignee_dtls=mysqli_query($con, "SELECT prmcontnm,gstin FROM `fin_customers` WHERE id=$client_id");
        $ftch_consignee = $consignee_dtls->fetch_object();
        $consigne_clintnm = $ftch_consignee->prmcontnm;
        $consigne_gstno = $ftch_consignee->gstin;

        $get_untnm  = mysqli_query($con, "SELECT unitname, unt_address FROM `resco_unitbill` WHERE `id`= '".$unt_id."' ");
        $fetch_untnm = $get_untnm->fetch_object();
        $consigne_untnm = ucfirst(strtolower($fetch_untnm->unitname));
        $consigneer_addrs = $fetch_untnm->unt_address;

        ///get present, previouse, generation reading and date

        //$get_bildtls=$db->getRecordsfromDatabase("*","resco_bill_unitvalu","bil_invic_id=$actual_id","id DESC","1");
        $get_bildtls = mysqli_query($con, "SELECT *, SUM(plant_capcity) AS plnt_capcty FROM resco_bill_unitvalu WHERE `bil_invic_id`='".$actual_id."' AND `status`='1' ");
        $ftch_bildtls = $get_bildtls->fetch_object();
        $prev_dt_rd = $ftch_bildtls->prev_dt; 
        $bill_dt_rd = $ftch_bildtls->bill_dt;
        $total_presntrd = $ftch_bildtls->totl_presnt_rd;
        $total_genratn=  $ftch_bildtls->totl_genratn;
        $total_prevrd = $total_presntrd - $total_genratn;
        $total_plnt_capcty = ($ftch_bildtls->plnt_capcty !='') ? $ftch_bildtls->plnt_capcty : '0';
        //}

        //// Get calculation Details
        $get_flddtls=$db->getRecordsfromDatabase("*","resco_bill_unitvalu_calcutn","bil_invic_id_one=$actual_id","","");
        while($row=$get_flddtls->fetch_assoc()){
            $fild_cod[] = $row['fild_cod'];
            $caculatn_nm[] = $row['caculatn_nm'];
            $details_nm[] = $row['details_nm'];
            $rate_nm[] = $row['rate_nm'];
            $all_dataval[] = number_format((float)$row['totl_data_calcultn'], 2, '.', '');
        }

        $h_indx_fildcod = array_search("H",$fild_cod);
        $h_details_nm = $details_nm[$h_indx_fildcod];
        $h_fildcod_val = $all_dataval[$h_indx_fildcod];
        $h_fildcod_rate1 = $rate_nm[$h_indx_fildcod];

        $paymnt_befordue_dt = $all_dataval[5];
        $paymnt_aftrdue_dt = $all_dataval[6];
       
    }

    $msgg.="
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
                $msgg.="
                <table align='center' style='width:650px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <tr>
                        <td><strong>Project: </strong> ".$prj_name."</td>
                        <td><strong>Sub Project: </strong> ".$subprj_name."</td>
                    </tr>
                    <tr>
                        <td colspan='2'>
                            <strong><center>".$organisation."</center></strong>
                            <p style='text-align: center;'>
                                $consigneer_addrs_1
                                $consigneer_addrs_2
                                $consigneer_addrs_3
                                $consigneer_pin_code
                            </p>
                        </td>
                    </tr>
                </table>";
                $msgg.="
                <table align='center' style='width:650px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <tr>
                        <td style='width: 25%'>
                            <strong>Consigneer </strong><br>
                            <strong>".$organisation."</strong><br>
                            <strong>Address: </strong>
                            ".$consigneer_addrs_1."
                            ".$consigneer_addrs_2."
                            ".$consigneer_addrs_3."
                            ".$consigneer_pin_code."
                            <br>
                            <strong>GSTIN No. : </strong> ".$consigneer_gstno."
                        </td>
                        <td style='width: 25%'>
                            <strong>Consignee</strong><br>
                            <strong>Client Name : </strong> ".$consigne_clintnm."<br>
                            <strong>Unit Name : </strong> ".$consigne_untnm."<br>
                            <strong>Address : </strong> ".$consigneer_addrs."<br>
                            <strong>GSTIN No. : </strong> ".$consigne_gstno."
                        </td>
                        <td style='width: 25%'>
                            <strong>Invoice No : </strong> ".$inveno."<br>
                            <strong>Invoice Date : </strong> ".date('d-m-Y',strtotime($invice_dat))."<br>
                            <strong>Due Date : </strong> ".$due_date."<br>
                            <strong>Before Due Date : </strong> ". $paymnt_befordue_dt."<br>
                            <strong>After Due Date : </strong> ".$paymnt_aftrdue_dt."
                        </td>
                    </tr>
                </table>";
                $msgg.="
                <table align='center' style='width:650px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <tr>
                        <td colspan='2'>
                            <table class='table table-hover table-bordered'>
                                
                                <tr>
                                    <td>Product</td>
                                    <td>Solar Electricity Charge</td>
                                </tr>
                                <tr>
                                    <td>Plant Capacity</td>
                                    <td> ".$total_plnt_capcty." KWP</td>
                                </tr>
                                <tr>
                                    <td>Previous Reading</td>
                                    <td>".$total_prevrd."</td>
                                </tr>
                                <tr>
                                    <td>Previous Reading Date</td>
                                    <td>".$prev_dt_rd."</td>
                                </tr>
                                <tr>
                                    <td>Present Reading</td>
                                    <td>".$total_presntrd."</td>
                                </tr>
                                <tr>
                                    <td>Present Reading Date</td>
                                    <td>".$bill_dt_rd."</td>
                                </tr>
                                <tr>
                                    <td>Energy Used (Kwh)</td>
                                    <td>".$total_genratn."</td>
                                </tr>
                                <tr>
                                    <td>Tariff (Rs./Kwh)</td>
                                    <td>". round(($all_dataval[0]), 2)."</td>
                                </tr>
                                <tr>
                                    <td>Gross Amount</td>
                                    <td><span class=''>Rs.</span> ".$all_dataval[2]."</td>
                                </tr>
                                
                            </table>
                        </td>
                        <td colspan='2'>
                            <table class='table table-hover table-bordered'>";
                                
                                $j=0;
                                $get_flddtls=$db->getRecordsfromDatabase("*","resco_bill_unitvalu_calcutn","bil_invic_id_one=$actual_id","","");
                                //echo $get_flddtls;
                                while($row_data=$get_flddtls->fetch_assoc())
                                {
                                    $j++;
                                    $details_nm_data = $row_data['details_nm'];
                                    $rate_nm_data = ( ($row_data['rate_nm']) ) ? ' @ '. $row_data['rate_nm'] . ' % ' : '';
                                    $all_dataval_data = number_format((float)$row_data['totl_data_calcultn'], 2, '.', '');
                                
                                    if($j==4)
                                    {
                                        $get_roundoff2=fmod($all_dataval_data, 1); 
                                        $get_roundoff = number_format((float)$get_roundoff2, 2, '.', '');
                                        $totl_vlu = (round($all_dataval_data));
                                       
                                        $msgg.="
                                            <tr>
                                                <td>".$details_nm_data."</td>
                                                <td><span class=''>Rs.</span> ".$all_dataval_data."</td>
                                            </tr>
                                            <tr>
                                                <td>Round Off </td>
                                                <td><span class=''>Rs.</span> ".$get_roundoff ."</td>
                                            </tr>
                                            <tr>
                                                <td><b>Total</b></td>
                                                <td><span class=''>Rs.</span> ".$totl_vlu ."</td>
                                            </tr>";
                                     
                                    }
                                    if($j>4)
                                    {
                                        
                                        $msgg.="<tr>
                                            <td>". $details_nm_data . $rate_nm_data ."</td>
                                            <td><span class=''>Rs.</span>".$all_dataval_data."</td>
                                        </tr>";
                                        
                                    }
                                }
                                
                                $msgg.="        
                            </table> 
                        </td>
                    </tr> 
                </table>
                
                <table align='center' style='width:650px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <tr>
                        <td><span style='font-weight: 600;'>AMOUNT IN WORDS </span>: ".AmountInWords($totl_vlu)."</td>
                    </tr>
                    <tr>
                        <td style='font-weight: 600;'>Our bank Details : A/c No. 1122566321155, IFSC Code: SBIN0004553, State bank of india, Lewis Road, BBSR</td>
                    </tr>
                </table>
            </body>
        </html>";
        //echo $msgg;
        $pdfname=$inveno.'_'.time(); 
}

//*****************payment page download************//
if(isset($_POST['action']) && $_POST['action']=="pmtdtl")
{
    //print_r($_POST); exit();
    $pmtid = $_REQUEST['pmtid'];

    $trnscto=$db->shownamefromidAlt("trnscto","fin_payment_entry","id=$pmtid");

    if($trnscto=='Others'){

        $pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS suplrnm,a.preqnum AS ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=12","","");

    }

    else if($trnscto=='Collection'){

        //$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.clientnm AS suplrnm,a.preqnum AS ponum, d.upload_by, d.upload_dt, c.pr_num, c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.debtor_typ=12","","");
        $pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.clientnm AS suplrnm,a.preqnum AS ponum, d.upload_by, d.upload_dt, c.pr_num, c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.debtor_typ=12","",""); 
 
    }
    
    //$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.suplrnm,b.ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");

    //$crednoteqry=$db->getRecordsfromDatabase("*","fin_payment_entry","id=$pmtid","","");

    $pdtcnt=mysqli_num_rows($pdtlqry);
     
    if($pdtcnt>0)
    {

        while($pdtlrec=$pdtlqry->fetch_assoc())
        {

            //echo"<pre>";print_r($pdtlrec);echo"</pre>";

            $orgnsn_name=$pdtlrec['orgnsn_name'];

            $bankacc_id=$pdtlrec['bankacc_id'];

            $suplrnm=$pdtlrec['suplrnm'];

            $ponum=$pdtlrec['ponum'];

            $upload_by=$pdtlrec['upload_by'];

            $upload_dt=$pdtlrec['upload_dt'];

            $pr_num=$pdtlrec['pr_num'];

            $account_num=$pdtlrec['account_num'];

            $transac_type=$pdtlrec['transac_type'];

            $transac_amt=$pdtlrec['transac_amt'];

            $transac_dt=$pdtlrec['transac_dt'];

            $payee_name=$pdtlrec['payee_name'];

            $reference=$pdtlrec['pmt_no'];

            $dscrptn=$pdtlrec['dscrptn'];

            $transac_dt=date("d-m-Y",strtotime($transac_dt));

            $upload_dt=date("d-m-Y",strtotime($upload_dt));



            $accnm=$db->shownamefromidAlt("accnm","fin_bankaccount","id=$bankacc_id");

            $organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgnsn_name");

            $supplier_name=$db->shownamefromidAlt("companynm","fin_customers","id=$suplrnm");

            $fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$upload_by");

        }



        $msgg.="

        <html>

            <head>

                <style type='text/css'>

                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:8px;font-size:12px;}

                    .alright{text-align: right;}

                    .addrs{width: 340px;word-wrap: break-word;vertical-align: top;}

                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}

                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}

                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}

                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}

                    .rpimg{padding-top:2px;}

                </style>

            </head>

            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";

                $msgg.="

                <table align='center' style='width:680px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>

                    <thead>

                        <tr><td colspan='2' align='center'><strong>Payment Details</strong></td></tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td class='addrs'>

                                <strong>Reference No : </strong>$reference<br>

                                <strong>PO No : </strong>$ponum<br>

                                <strong>PR No : </strong>$pr_num<br>

                                <strong>Transaction Type : </strong>$transac_type<br>

                                <strong>Transaction Amount : </strong>$transac_amt<br>

                                <strong>Transaction Date : </strong>$transac_dt<br>

                                <strong>Description : </strong>$dscrptn<br>                        

                            </td>

                            <td class='addrs'>

                                <strong>Organisation : </strong>$organisation<br>

                                <strong>Supplier Name : </strong>$supplier_name<br>

                                <strong>Payee Name : </strong>$payee_name<br>

                                <strong>Bank Name : </strong>$accnm<br>                        

                                <strong>Account No : </strong>$account_num<br>

                                <strong>Statement Uploaded On : </strong>$upload_dt<br>

                                <strong>Statement Uploaded By : </strong>$fullname<br>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </body>

        </html>";

        //echo $msgg;exit();



        $pdfname="Debtr_pmt_".$pmtid;

        

    }
    else{
        $msgg.="

        <html>

            <head>

                <style type='text/css'>

                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:8px;font-size:12px;}

                    .alright{text-align: right;}

                    .addrs{width: 340px;word-wrap: break-word;vertical-align: top;}

                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}

                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}

                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}

                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}

                    .rpimg{padding-top:2px;}

                </style>

            </head>

            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";

                $msgg.="

                <table align='center' style='width:680px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>

                    <thead>

                        <tr><td colspan='2' align='center'><strong>Payment Details</strong></td></tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td colspan='2' align='center'> NO Record Found</td>

                        </tr>

                    </tbody>

                </table>

            </body>

        </html>";
        $pdfname="Debtr_pmt_".$pmtid;
    }

}
///******adjustment entry details download**********//
else if(isset($_POST['action']) && $_POST['action']=="suppadjdtl"){

    $adjid = $_REQUEST['adjid'];

    //$dispatchid = $_REQUEST['dispatchid'];

    $creditqry=$db->getRecordsfromDatabase("*","adjustment_entry_details","adj_id=$adjid","","");

    $crednoteqry=$db->getRecordsfromDatabase("*","adjustment_entry","id=$adjid","","");

    $credcnt=$creditqry->num_rows;



    if($credcnt>0){

        while($crenoterec=$crednoteqry->fetch_assoc()){

            $adj_no=$crenoterec['adj_no'];

            if($adj_no=="")$cnno="XXXXXXXXXXXX";

            else $cnno=$adj_no;         

            $enterby=$crenoterec['enterby'];

            $org_id=$crenoterec['org_id'];

            $organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$org_id");

            $descp=$crenoterec['descp'];

            $status=$crenoterec['status'];

            $entry_date=$crenoterec['entry_date'];

            $format_entry_date=date("d M Y",strtotime($entry_date));            

            

            if($status==1){

                $stname="Approved";

                $ststyle="success";

            }else if($status==0){

                $stname="! Pending";

                $ststyle="warning";

            }

        }



        $msgg.="

        <html>

            <head>

                <style type='text/css'>

                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}

                    .alright{text-align: right;}

                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}

                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}

                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}

                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}

                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}

                    .rpimg{padding-top:2px;}

                </style>

            </head>

            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";

                $msgg.="

                <table align='center' style='width:650px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>

                    <thead>

                        <tr><td colspan='5' align='center'><strong>Adjustment Entry Details</strong></td></tr>

                        <tr>

                            <td colspan='5' style='width:650px;'>

                                <table style='width:650px;'>

                                    <tr>

                                        <td style='width:325px;'>

                                            <strong>Reference No : </strong>".$cnno."<br>

                                            <strong>Entry Date : </strong>".$format_entry_date."<br>

                                            <strong>Entered By : </strong>".$enterby."

                                        </td>

                                        <td style='width:325px;'>

                                            <strong>Organisation : </strong>".$organisation."

                                        </td>

                                    </tr>

                                </table>

                            </td>                     

                        </tr>

                        <tr><td colspan='5' align='center'><strong>Transaction Details</strong></td></tr>

                        <tr class='success'>

                            <td style='width:20px;'>S/N</td>

                            <td style='width:330px;'>Name</td>

                            <td style='width:140px;' >Head</td>

                            <td style='width:80px;' class='alright'>Debit</td>

                            <td style='width:80px;' class='alright'>Credit</td>

                        </tr>

                    </thead>

                    <tbody>";

                        $sl = 0;

                        $tot_dbt=0;

                        $tot_cdt=0;



                        if($credcnt>0){

                            //$tot_amnt=0;

                            while($creditrec=$creditqry->fetch_assoc()){

                                //$id=$creditrec['id'];

                                $inv_typ=$creditrec['inv_typ'];

                                $nm=$creditrec['nm'];

                                $tot_dbt+=$dbt=$creditrec['dbt'];

                                $tot_cdt+=$crdt=$creditrec['crdt'];

                                //echo"<br>inv_typ=".$inv_typ;

                                $subtypeqry=$db->getRecordsfromDatabase("subtypenm,lnkwith,col_nm","fin_grouping_subtype","id=$inv_typ","","");

                                while($subtyperec=$subtypeqry->fetch_assoc()){

                                    $subtypenm=$subtyperec['subtypenm'];

                                    $subtypenm=ucwords(strtolower($subtypenm));

                                    $lnkwith=$subtyperec['lnkwith'];

                                    $col_nm=$subtyperec['col_nm'];

                                }



                                if($col_nm!='' && $lnkwith!=''){

                                    $supplier_name=$db->shownamefromidAlt($col_nm,$lnkwith,"id=$nm");

                                    $nm = $supplier_name=ucwords(strtolower($supplier_name));

                                }else{

                                    $nm = $supplier_name='';

                                }
                                
                                $trans_for1 = $creditrec['trans_for'];
                                if($inv_typ==12 && $trans_for1 == 2){
                                   $trans_for = 'RESCO';
                                   $prj = $creditrec['prj'];
                                   $subprj = $creditrec['subprj'];
                                   $unit = $creditrec['unit'];
                                   /* get project name*/
                                   $project_name=$db->shownamefromidAlt("pname","prj_project","id=$prj");

                                   /* get sub project name*/
                                   $sub_prjname=$db->shownamefromidAlt("spname","prj_subproject","id=$subprj");

                                   /* get unit name*/
                                   $unit_name=$db->shownamefromidAlt("unitname","resco_unitbill","id=$unit");

                                   $nm = $supplier_name." (Client),<br>".$trans_for." (Type),<br>".$project_name." (Project),<br>".$sub_prjname." (Subproject),<br><b>".$unit_name." (Unit)</b>";
                                   
                                }else if($inv_typ==12 && $trans_for1 == 1){
                                   $trans_for = 'EPC';
                                   $nm = $supplier_name." (Client),<br>".$trans_for." (Type)";
                                }else $nm = $supplier_name;
                                



                                //$tot_amnt+=$amount=$creditrec['amount'];

                                $dbt=number_format((float)$dbt, 2, '.', '');

                                $crdt=number_format((float)$crdt, 2, '.', '');

                                $sl++;

                                $msgg.="<tr>

                                            <td style='width:20px;'>".$sl."</td>

                                            <td style='width:330px;'>".$nm."</td>

                                            <td style='width:140px;'>".$subtypenm."</td>

                                            <td class='alright' style='width:80px;'><img src='../../imageall/rupee.png' height='7' class='rpimg'>".$dbt."</td>

                                            <td class='alright' style='width:80px;'><img src='../../imageall/rupee.png' height='7' class='rpimg'>".$crdt."</td>

                                        </tr>";

                            }

                            $tot_dbt=number_format((float)$tot_dbt, 2, '.', '');

                            $tot_cdt=number_format((float)$tot_cdt, 2, '.', '');

                            $msgg.="<tr>

                                        <td colspan='3' class='alright'><strong>Total</strong></td>

                                        <td class='alright'><strong><img src='../../imageall/rupee.png' height='7' class='rpimg'>".$tot_dbt."</strong></td>

                                        <td class='alright'><strong><img src='../../imageall/rupee.png' height='7' class='rpimg'>".$tot_cdt."</strong></td>

                                    </tr>";

                        }else{

                            $msgg.="

                            <tr>

                                <td colspan='5' align='center'>

                                    <strong style='color:red;'>! No Record Found</strong>

                                </td>

                            </tr>";

                        }

                        $msgg.="

                    </tbody>

                </table>

            </body>

        </html>";

        //echo $msgg;exit();



        if($cnno=="")$pdfname="supp_adj_".$adjid;

        else $pdfname=$cnno;

        

    }

}

//echo $msgg;exit();

// if(isset($msgg) && isset($pdfname)){
//     try{
        
//         //$html2pdf = new HTML2PDF('P', 'A4', 'en', true, 'UTF-8', array(5, 10, 0, 0));
//         $html2pdf = new HTML2PDF('P', 'A4', 'en', true, 'UTF-8', array(5, 5, 5, 5));
//         $html2pdf->setDefaultFont("dejavuserif");
//         $html2pdf->setTestTdInOnePage(false);
//         $html2pdf->pdf->SetDisplayMode('real','continuous');
//         //$html2pdf->pdf->SetDisplayMode('fullpage');
//         $html2pdf->writeHTML($msgg);
//         $pdffilename = "$pdfname.pdf";
//         ob_end_clean();
//         //$pdffilepath="./".$pdffilename;
//         //$html2pdf->Output($pdffilepath,'F');//Save in Local Server
//         $html2pdf->Output($pdffilename,'D');//Download Without Saving.

//     }catch(HTML2PDF_exception $e){ echo $e; exit; }
// }
if(isset($msgg) && isset($pdfname)){
    $mpdf = $mpdf = new mPDF('c',    // mode - default ''
     '',    // format - A4, for example, default ''
     0,     // font size - default 0
     '',    // default font family
     15,    // margin_left
     15,    // margin right
     16,    // margin top
     16,    // margin bottom
     9,     // margin header
     9,     // margin footer
     'P');  // L - landscape, P - portrait
    
    $mpdf->SetDisplayMode('fullpage');
    $mpdf->list_indent_first_level = 0; 

    //call watermark content and image
    $mpdf->SetWatermarkText('Surya International');
    $mpdf->showWatermarkText = true;
    $mpdf->watermarkTextAlpha = 0.1;
    $pdffilename = "$pdfname.pdf";
    $mpdf->WriteHTML($msgg);
    ob_end_clean();

    //$mpdf->Output($pdffilepath,'F');//Save in Local Server
    $mpdf->Output($pdffilename,'D');//Download Without Saving.
    //output in browser
    $mpdf->Output();
}           
?>

