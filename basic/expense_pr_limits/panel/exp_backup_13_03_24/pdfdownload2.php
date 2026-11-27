<?php
//======================================================================================
# Module Name: Expense Module
# Page Name: pdfdownload2.php
# About Page: This page is used for PDF Download for Finance Reports.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2021-12-17
# Modification By: Sandeep Kumar Jena
# Modification Date: 2022-01-18
# Linked Page(s): finreport.php, dbFunctions.php, etc
# Database Tables: fin_customers, credit_notes, crmwtp_dispatch_details, etc
//======================================================================================
error_reporting(0);
require_once('../../finance/html2pdf/html2pdf.class.php');
//require_once 'PHPMailer-master/class.phpmailer.php';
require_once('../../auth.php');
require_once('../../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);

if(isset($_POST['action']) && $_POST['action']=="userledgstmt"){
    $usrtype = $_REQUEST['us_type'];  
    $orgns = $_REQUEST['organisation_id'];
    $from_date = $_REQUEST['frm_date'];
    $to_date = $_REQUEST['t_date'];
    $cust_id = $_REQUEST['c_id'];
    if($usrtype==1)$user_type_name="Supplier";
    else if($usrtype==2){
        $user_type_name="Vendor";
        $user_address=$db->shownamefromidAlt("vendor_address","prj_vendor","id=$cust_id");
        $en_ledgdtls=$db->getVendorLedgerstatement($from_date,$to_date,$orgns,$cust_id);
    }
    else if($usrtype==3){
        $user_type_name="Transporter";
        $user_address=$db->shownamefromidAlt("transport_address","prj_transport","id=$cust_id");
        $en_ledgdtls=$db->getTrnsprtrLedgerstatement($from_date,$to_date,$orgns,$cust_id);
    }
    else if($usrtype==4){
        $user_type_name="Employee";
        $user_address=$db->shownamefromidAlt("addr","mstr_emp","id=$cust_id");
        $en_ledgdtls=$db->getEmpLedgerstatement($from_date,$to_date,$orgns,$cust_id);
    }
    else if($usrtype==11)$user_type_name="Customer";

    //==============use function=========
        //$en_ledgdtls=$db->getVendorLedgerstatement($from_date,$to_date,$orgns,$cust_id);
        $ledgdtls=json_decode($en_ledgdtls,true);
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
                    <tr><td colspan='7' align='center'><strong>$user_type_name Ledger</strong></td></tr>
                    <tr>
                        <td colspan='4' class='addrs3'>
                            <strong>$user_type_name Details : </strong><br>$companynm<br>$user_address
                        </td>
                        <td colspan='3' class='addrs4'>
                            <strong>Organisation : </strong>$organisation<br>
                            <strong>Period : </strong>$fromdate to $todate<br>";
                            if(isset($ob)){
                                $msgg.="<strong>Opening Balance : </strong><img src='images/rupee.png' height='7' class='rpimg'>$ob";
                            }
                            $msgg.="
                        </td>
                    </tr>
                    <tr class='success'>
                        <th align='center'>S/N</th>
                        <th align='center'>Date</th>
                        <th class='addrs1'>Reference</th>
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
                            if($type==2){
                                $reference=$custrec['particular_name'];
                                $particular_name=$invoice_no;
                            }
                            else if($type==6 || $type==5 || $type==3){
                                $particular_name=$custrec['particular_name'];
                                $reference=$invoice_no;
                            }
                            else if($usrtype==4 && $type==2){
                                $particular_name=$custrec['particular_name'];
                                $reference=$invoice_no;
                            }else{
                                $particular_name=$invoice_no;
                                $reference=$invoice_no;
                            }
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
                                <td align='center'>$sl</td>
                                <td align='center'>$createddate</td>
                                <td class='addrs1'>$reference</td>
                                <td class='addrs'>$particular_name</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$dr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$cr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$bal</td>
                            </tr>";
                        }
                        $all_dr=number_format((float)$all_dr, 2, '.', '');
                        $all_cr=number_format((float)$all_cr, 2, '.', '');
                        $all_bal=number_format((float)$all_bal, 2, '.', '');
                        $msgg.="
                            <tr>
                                <td class='alright' colspan='4'><strong>TOTAL</strong></td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$all_dr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$all_cr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$bal</td>
                            </tr>";
                    }else{
                        $msgg.="
                            <tr>
                                <td align='center' colspan='4'><strong style='color:red;'>! No Transactions</strong></td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>0.00</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>0.00</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$ob</td>
                            </tr>";
                    }
                    $msgg.="
                </tbody>
            </table>
        </body>
    </html>";
    //echo $msgg;exit();
    $pdfname=$user_type_name."_ledger_".time(); 
}
else if(isset($_POST['action']) && $_POST['action']=="vendlist4ledgr"){
    //$credid = $_POST['credid'];    
    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts=date("Y-m-d",strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts=date("Y-m-d",strtotime($todate));
    $orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

    $c_type = $_REQUEST['c_type'];
    $c_id = $_REQUEST['c_id'];
    if(isset($c_type) && $c_type!="")$typstmt="AND cstmrtype='$c_type'";
    else $typstmt="";
    if(isset($c_id) && $c_id!="")$idstmt="AND id=$c_id";
    else $idstmt="";

    // $custqry=$db->getRecordsfromDatabase("id,supplier_name,cstmrtype,sup_tin_no,supplier_contact","prj_supplier","id IN(SELECT suplr_id FROM fin_inv_proc_supplier WHERE challan_no!='' AND status=3 AND org_id=$orgns UNION SELECT seltypname FROM fin_opening_balance WHERE opnbalfor='Supplier' AND orgnsn=$orgns) $idstmt $typstmt","supplier_name ASC","");
    // $credcnt=$custqry->num_rows;

    $custqry=$db->getRecordsfromDatabase("id,vendor_name,cstmrtype,tin_no,vendor_contact","prj_vendor","id IN(SELECT vendornm FROM fin_voucher WHERE status=3 AND org=$orgns 
        UNION 
        SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=2 AND orgnsn=$orgns
        UNION 
        SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=2
        UNION 
        SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=2 AND b.org_id=$orgns
        UNION 
        SELECT e.vndrnm FROM fin_payment_entry_vendor e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND pay_approval_stat='2'
    ) $idstmt $typstmt","vendor_name ASC","");
    $credcnt=$custqry->num_rows;
    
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
                        <tr><td colspan='8' align='center'><strong>Vendor Finance Report</strong></td></tr>
                        <tr>
                            <td colspan='4' align='center'>
                                <strong>Period : </strong>$fmdate to $todate
                            </td>
                            <td colspan='4' align='center'>
                                <strong>Organisation : </strong>$orgnname
                            </td>
                        </tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th class='addrs'>Vendor Name</th>
                            <th>Type</th>
                            <th align='center'>GSTIN</th>
                            <th class='alright'>Opening Balance</th>
                            <th class='alright'>Total Debit</th>
                            <th class='alright'>Total Credit</th>
                            <th class='alright'>Closing Balance</th>
                        </tr>
                    </thead>
                    <tbody>";
                        $all_obamnt=0;
                        $all_dramnt=0;
                        $all_cramnt=0;
                        $all_cbamnt=0;
                        while($custrec=$custqry->fetch_assoc()){
                            $id=$custrec['id'];
                            $en_ledgdtls=$db->getVendorLedgerstatement($fdts,$tdts,$orgns,$id);
                            $ledgdtls=json_decode($en_ledgdtls,true);
                            $all_obamnt+=$opnbalamt=$ledgdtls['ob'];
                            //echo"<br>opnbalamt=".$opnbalamt;exit();
                            
                            $totdebamnt=0;
                            $totcredamnt=0;
                            if(isset($ledgdtls['filter_ledg_array'])){
                                $filter_ledg_array=$ledgdtls['filter_ledg_array'];
                                foreach($filter_ledg_array as $fla){
                                    $totdebamnt+=$fla['dr'];
                                    $totcredamnt+=$fla['cr'];
                                }
                            }
                            
                            $all_dramnt+=$totdebamnt;
                            $all_cramnt+=$totcredamnt;    

                            $vendor_name=$custrec['vendor_name'];
                            $vendor_name=ucwords(strtolower($vendor_name));
                            $cstmrtype=$custrec['cstmrtype'];
                            $vendor_contact=$custrec['vendor_contact'];
                            $gstin=$custrec['tin_no'];
                            $all_cbamnt+=$balance=$opnbalamt+$totcredamnt-$totdebamnt;
                            $totdebamnt=number_format((float)$totdebamnt, 2, '.', '');
                            $totcredamnt=number_format((float)$totcredamnt, 2, '.', '');
                            $balance=number_format((float)$balance, 2, '.', '');                        
                            $sl++;
                            $msgg.="
                            <tr>
                                <td align='center'>$sl</td>
                                <td class='addrs'>$vendor_name</td>
                                <td>$cstmrtype</td>
                                <td align='center'>$gstin</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$opnbalamt</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$totdebamnt</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$totcredamnt</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$balance</td>
                            </tr>";
                        }
                        $all_obamnt=number_format((float)$all_obamnt, 2, '.', '');
                        $all_dramnt=number_format((float)$all_dramnt, 2, '.', '');
                        $all_cramnt=number_format((float)$all_cramnt, 2, '.', '');
                        $all_cbamnt=number_format((float)$all_cbamnt, 2, '.', '');
                        $msgg.="
                        <tr>
                            <td colspan='4' align='right'><strong>TOTAL</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_obamnt</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_dramnt</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_cramnt</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_cbamnt</strong></td>
                        </tr>
                    </tbody>
                </table>
            </body>
        </html>";
        //echo $msgg;exit();
        $pdfname="vendor_list".time();        
    }
}
else if(isset($_POST['action']) && $_POST['action']=="translist4ledger"){
    //$credid = $_POST['credid'];    
    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts=date("Y-m-d",strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts=date("Y-m-d",strtotime($todate));
    $orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

    $c_type = $_REQUEST['c_type'];
    $c_id = $_REQUEST['c_id'];
    if(isset($c_type) && $c_type!="")$typstmt="AND cstmrtype='$c_type'";
    else $typstmt="";
    if(isset($c_id) && $c_id!="")$idstmt="AND id=$c_id";
    else $idstmt="";

    // $custqry=$db->getRecordsfromDatabase("id,supplier_name,cstmrtype,sup_tin_no,supplier_contact","prj_supplier","id IN(SELECT suplr_id FROM fin_inv_proc_supplier WHERE challan_no!='' AND status=3 AND org_id=$orgns UNION SELECT seltypname FROM fin_opening_balance WHERE opnbalfor='Supplier' AND orgnsn=$orgns) $idstmt $typstmt","supplier_name ASC","");
    // $credcnt=$custqry->num_rows;

    $custqry=$db->getRecordsfromDatabase("id,transport_name,cstmrtype,gstin,transport_contact","prj_transport","id IN(SELECT transporter FROM transport_entry WHERE status=3 AND org=$orgns 
        UNION 
        SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=3 AND orgnsn=$orgns
        UNION 
        SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=3
        UNION 
        SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=3 AND b.org_id=$orgns
        UNION 
        SELECT e.trnsprtrnm FROM fin_payment_entry_transporter e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND pay_approval_stat='2'
    ) $idstmt $typstmt","transport_name ASC","");
    $credcnt=$custqry->num_rows;
    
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
                        <tr><td colspan='8' align='center'><strong>Transporter Finance Report</strong></td></tr>
                        <tr>
                            <td colspan='4' align='center'>
                                <strong>Period : </strong>$fmdate to $todate
                            </td>
                            <td colspan='4' align='center'>
                                <strong>Organisation : </strong>$orgnname
                            </td>
                        </tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th class='addrs'>Transporter Name</th>
                            <th>Type</th>
                            <th align='center'>GSTIN</th>
                            <th class='alright'>Opening Balance</th>
                            <th class='alright'>Total Debit</th>
                            <th class='alright'>Total Credit</th>
                            <th class='alright'>Closing Balance</th>
                        </tr>
                    </thead>
                    <tbody>";
                        $all_obamnt=0;
                        $all_dramnt=0;
                        $all_cramnt=0;
                        $all_cbamnt=0;
                        while($custrec=$custqry->fetch_assoc()){
                            $id=$custrec['id'];
                            $en_ledgdtls=$db->getTrnsprtrLedgerstatement($fdts,$tdts,$orgns,$id);
                            $ledgdtls=json_decode($en_ledgdtls,true);
                            $all_obamnt+=$opnbalamt=$ledgdtls['ob'];
                            //echo"<br>opnbalamt=".$opnbalamt;exit();
                            
                            $totdebamnt=0;
                            $totcredamnt=0;
                            if(isset($ledgdtls['filter_ledg_array'])){
                                $filter_ledg_array=$ledgdtls['filter_ledg_array'];
                                foreach($filter_ledg_array as $fla){
                                    $totdebamnt+=$fla['dr'];
                                    $totcredamnt+=$fla['cr'];
                                }
                            }
                            
                            $all_dramnt+=$totdebamnt;
                            $all_cramnt+=$totcredamnt;    

                            $transport_name=$custrec['transport_name'];
                            $transport_name=ucwords(strtolower($transport_name));
                            $cstmrtype=$custrec['cstmrtype'];
                            $transport_contact=$custrec['transport_contact'];
                            $gstin=$custrec['gstin'];
                            $all_cbamnt+=$balance=$opnbalamt+$totcredamnt-$totdebamnt;
                            $totdebamnt=number_format((float)$totdebamnt, 2, '.', '');
                            $totcredamnt=number_format((float)$totcredamnt, 2, '.', '');
                            $balance=number_format((float)$balance, 2, '.', '');                        
                            $sl++;
                            $msgg.="
                            <tr>
                                <td align='center'>$sl</td>
                                <td class='addrs'>$transport_name</td>
                                <td>$cstmrtype</td>
                                <td align='center'>$gstin</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$opnbalamt</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$totdebamnt</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$totcredamnt</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$balance</td>
                            </tr>";
                        }
                        $all_obamnt=number_format((float)$all_obamnt, 2, '.', '');
                        $all_dramnt=number_format((float)$all_dramnt, 2, '.', '');
                        $all_cramnt=number_format((float)$all_cramnt, 2, '.', '');
                        $all_cbamnt=number_format((float)$all_cbamnt, 2, '.', '');
                        $msgg.="
                        <tr>
                            <td colspan='4' align='right'><strong>TOTAL</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_obamnt</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_dramnt</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_cramnt</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_cbamnt</strong></td>
                        </tr>
                    </tbody>
                </table>
            </body>
        </html>";
        //echo $msgg;exit();
        $pdfname="transporter_list".time();        
    }
}
else if(isset($_POST['action']) && $_POST['action']=="newemplist4ledgr"){
    //$credid = $_POST['credid'];    
    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts=date("Y-m-d",strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts=date("Y-m-d",strtotime($todate));
    $custid = $_REQUEST['c_id'];
    if($custid>0){
        $idstmt1="AND a.employee_name='$custid'";
        $idstmt2="AND a.expense_reasons_subgroup='$custid'";
        $idstmt3="AND nm='$custid'";
        $idstmt4="AND b.expns_for='$custid'";
        $idstmt5="AND b.particlr='$custid'";
        $idstmt6="AND a.seltypname='$custid'";
    }
    else {
        $idstmt1="";
        $idstmt2="";
        $idstmt3="";
        $idstmt4="";
        $idstmt5="";
        $idstmt6="";
    }
    //$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

    if($orgns==1000){
        $orgnname="All";
        $orgstmt="";
        $orgstmt1="";
        $orgstmt2="";
        $orgstmt3="";
        $orgstmt4="";
        $orgstmt5="";
        $orgstmt6="";
    }else{
        $orgstmt="AND a.org=$orgns";
        $orgstmt1="AND a.org_id=$orgns";
        $orgstmt2="AND b.organisation=$orgns";
        $orgstmt3="AND b.org_id=$orgns";
        $orgstmt4="AND a.orgnsn=$orgns";
        $orgstmt5="AND a.orgnsn_name=$orgns";
        $orgstmt6="AND a.organisation=$orgns";
        $orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
    }
    

    $ledgrres=mysqli_query($con,"SELECT * FROM (
            (SELECT 4 AS usertype, 1 AS type, a.id, a.employee_name AS userid, d.fullname AS username, d.contact, a.ref_no AS invoice_no, b.amount AS cr, NULL AS dr, b.exp_dt AS createddate 
            FROM exp_journal_entry a 
            RIGHT JOIN exp_journal_expenditure b ON a.id=b.journal_id
            LEFT JOIN mstr_emp d ON d.id=a.employee_name 
            WHERE a.apprvl_stg='6' AND a.finl_aprvl='1' $orgstmt6 $idstmt1)
            UNION ALL
            (SELECT 4 AS usertype, 2 AS type, b.id, a.expense_reasons_subgroup AS userid, d.fullname AS username, d.contact, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN mstr_emp d ON d.id=a.expense_reasons_subgroup WHERE b.apprvl_stg='6' AND b.finl_aprvl='1' AND a.expense_reasons=78 $orgstmt2 $idstmt2)
            UNION ALL
            (SELECT 4 AS usertype, 5 AS type, a.id, b.nm AS userid, d.fullname AS username, d.contact, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id LEFT JOIN mstr_emp d ON d.id=b.nm WHERE a.status=1 $orgstmt1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=78 AND dc_typ=1 $idstmt3))
            UNION ALL
            (SELECT 4 AS usertype, 5 AS type, a.id, b.nm AS userid, d.fullname AS username, d.contact, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id LEFT JOIN mstr_emp d ON d.id=b.nm WHERE a.status=1 $orgstmt1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=78 AND dc_typ=2 $idstmt3))
            UNION ALL
            (SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for AS userid, d.fullname AS username, d.contact, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Credit' $idstmt4)
            UNION ALL
            (SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for AS userid, d.fullname AS username, d.contact, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Debit' $idstmt4)
            UNION ALL
            (SELECT 4 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.fullname AS username, d.contact, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=78 $idstmt5)
            UNION ALL
            (SELECT 4 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.fullname AS username, d.contact, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=78 $idstmt5)
            UNION ALL
            (SELECT 4 AS usertype, 7 AS type, a.id, a.seltypname AS userid, d.fullname AS username, d.contact, 'Opening Balance' AS invoice_no,
                CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
                CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
                a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN mstr_emp d ON d.id=a.seltypname WHERE a.status='1' $orgstmt4 AND a.opnbalfor=78 AND a.opnbal_date>='$fdts' $idstmt6)
        ) results ORDER BY username ASC");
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
                        <tr><td colspan='7' align='center'><strong>Employee's Finance Report</strong></td></tr>
                        <tr>
                            <td colspan='3' align='center'>
                                <strong>Period : </strong>$fmdate to $todate
                            </td>
                            <td colspan='4' align='center'>
                                <strong>Organisation : </strong>$orgnname
                            </td>
                        </tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th class='addrs'>Employee Name</th>
                            <th>Contact</th>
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
                                    $opnbalamt=$db->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$usrid AND opnbalfor=78 AND opnbal_date<'$fdts'");
                                }else{
                                    $opnbalamt=$db->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$usrid AND opnbalfor=78 AND orgnsn=$orgns AND opnbal_date<'$fdts'");
                                }
                                if($opnbalamt=="")$opnbalamt=0;
                                $opening_balamnt=$opnbalamt;
                                foreach ($usrdtl as $usrrec) {
                                    //==========conditions============
                                        $ledg=$usrrec;
                                        $adjid=$ledg['id'];
                                        $usrnm=$ledg['username'];
                                        $contact=$ledg['contact'];
                                        //========for Adjustment entry========
                                        if($ledg['type']==5){
                                            if($ledg['dr']!=NULL){
                                                $dbcnt=$db->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=1");
                                                if($dbcnt>1){
                                                    $ledg['dr']=$db->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=78 AND nm=$usrid");
                                                }
                                            }
                                            else if($ledg['cr']!=NULL){
                                                $cdcnt=$db->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2");
                                                if($cdcnt>1){
                                                    $ledg['cr']=$db->shownamefromidAlt("crdt","adjustment_entry_details","adj_id=$adjid AND dc_typ=2 AND inv_typ=78 AND nm=$usrid");
                                                }
                                            }
                                        }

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
                                    <td align='center'>$sl</td>
                                    <td class='addrs'>$usrnm</td>
                                    <td>$contact</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$opening_balamnt</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$tot_db</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$tot_cr</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$closing_balance</td>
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
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_obamnt</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_dramnt</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_cramnt</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_cbamnt</strong></td>
                        </tr>
                    </tbody>
                </table>
            </body>
        </html>";
        //echo $msgg;exit();
        $pdfname="emp_list".time();        
    }
}
else if(isset($_POST['action']) && $_POST['action']=="emplist4ledgr"){
    //$credid = $_POST['credid'];    
    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts=date("Y-m-d",strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts=date("Y-m-d",strtotime($todate));
    //$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

    $c_type = $_REQUEST['c_type'];
    $c_id = $_REQUEST['c_id'];
    //if(isset($c_type) && $c_type!="")$typstmt="AND cstmrtype='$c_type'";
    //else $typstmt="";
    if(isset($c_id) && $c_id!="")$idstmt="AND id=$c_id";
    else $idstmt="";

    if($orgns==1000){
        $orgstmt1="";
        $orgstmt2="";
        $orgstmt6="";
        $orgstmt4="";
        $orgstmt5="";
        $orgnname="All";
    }else{
        $orgstmt1="AND b.org_id=$orgns";
        $orgstmt2="AND organisation=$orgns";
        $orgstmt4="AND orgnsn=$orgns";
        $orgstmt5="AND f.orgnsn_name=$orgns";
        $orgstmt6="AND d.organisation=$orgns";
        $orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
    }
    

    $custqry=$db->getRecordsfromDatabase("id,fullname,contact","mstr_emp","id IN(SELECT employee_name FROM exp_journal_entry WHERE apprvl_stg='6' AND finl_aprvl='1' $orgstmt2 
        UNION 
        SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=78 $orgstmt4
        UNION 
        SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' $orgstmt6 AND c.expense_reasons=78
        UNION 
        SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=78 $orgstmt1
        UNION 
        SELECT e.expns_for FROM fin_payment_entry_expense e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.trnscto='Expense' $orgstmt5 AND f.pay_approval_stat='2'
        UNION 
        SELECT e.particlr FROM fin_payment_entry_others e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.trnscto='Others' $orgstmt5 AND f.pay_approval_stat='2' AND e.othrhd=78
    ) $idstmt","fullname ASC","");

    $credcnt=$custqry->num_rows;
    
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
                        <tr><td colspan='7' align='center'><strong>Employee's Finance Report</strong></td></tr>
                        <tr>
                            <td colspan='3' align='center'>
                                <strong>Period : </strong>$fmdate to $todate
                            </td>
                            <td colspan='4' align='center'>
                                <strong>Organisation : </strong>$orgnname
                            </td>
                        </tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th class='addrs'>Employee Name</th>
                            <th>Contact</th>
                            <th class='alright'>Opening Balance</th>
                            <th class='alright'>Total Debit</th>
                            <th class='alright'>Total Credit</th>
                            <th class='alright'>Closing Balance</th>
                        </tr>
                    </thead>
                    <tbody>";
                        $all_obamnt=0;
                        $all_dramnt=0;
                        $all_cramnt=0;
                        $all_cbamnt=0;
                        while($custrec=$custqry->fetch_assoc()){
                            $id=$custrec['id'];
                            $en_ledgdtls=$db->getEmpLedgerstatement($fdts,$tdts,$orgns,$id);
                            $ledgdtls=json_decode($en_ledgdtls,true);
                            $all_obamnt+=$opnbalamt=$ledgdtls['ob'];
                            //echo"<br>opnbalamt=".$opnbalamt;exit();
                            
                            $totdebamnt=0;
                            $totcredamnt=0;
                            if(isset($ledgdtls['filter_ledg_array'])){
                                $filter_ledg_array=$ledgdtls['filter_ledg_array'];
                                foreach($filter_ledg_array as $fla){
                                    $totdebamnt+=$fla['dr'];
                                    $totcredamnt+=$fla['cr'];
                                }
                            }
                            
                            $all_dramnt+=$totdebamnt;
                            $all_cramnt+=$totcredamnt;    

                            $fullname=$custrec['fullname'];
                            $fullname=ucwords(strtolower($fullname));
                            //$cstmrtype=$custrec['cstmrtype'];
                            $contact=$custrec['contact'];
                            //$gstin=$custrec['gstin'];
                            $all_cbamnt+=$balance=$opnbalamt+$totcredamnt-$totdebamnt;
                            $totdebamnt=number_format((float)$totdebamnt, 2, '.', '');
                            $totcredamnt=number_format((float)$totcredamnt, 2, '.', '');
                            $balance=number_format((float)$balance, 2, '.', '');                        
                            $sl++;
                            $msgg.="
                            <tr>
                                <td align='center'>$sl</td>
                                <td class='addrs'>$fullname</td>
                                <td>$contact</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$opnbalamt</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$totdebamnt</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$totcredamnt</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$balance</td>
                            </tr>";
                        }
                        $all_obamnt=number_format((float)$all_obamnt, 2, '.', '');
                        $all_dramnt=number_format((float)$all_dramnt, 2, '.', '');
                        $all_cramnt=number_format((float)$all_cramnt, 2, '.', '');
                        $all_cbamnt=number_format((float)$all_cbamnt, 2, '.', '');
                        $msgg.="
                        <tr>
                            <td colspan='3' align='right'><strong>TOTAL</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_obamnt</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_dramnt</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_cramnt</strong></td>
                            <td align='right'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_cbamnt</strong></td>
                        </tr>
                    </tbody>
                </table>
            </body>
        </html>";
        //echo $msgg;exit();
        $pdfname="emp_list".time();        
    }
}
else if(isset($_POST['action']) && $_POST['action']=="vend_inv_dtl"){
    $dispatchid = $_REQUEST['dispatchid'];
    $usrtype = $_REQUEST['usrtype'];
    if($usrtype==1)$user_type_name="Supplier";
    else if($usrtype==2){ //Vendor
        $user_type_name="Vendor";
        $disquery=$db->getRecordsfromDatabase("vendornm AS user_id,billstate,org,invno,userdt AS inv_date,cdt AS entry_date,status,empcode AS created_by","fin_voucher","id=$dispatchid","","");
        $disitmqry=$db->getRecordsfromDatabase("a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totl AS tot_amt,b.spname AS mat_name","fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id","a.voucher_id=$dispatchid","a.id DESC","");
    }
    else if($usrtype==3){ //transporter
        $user_type_name="Transporter";
        $disquery=$db->getRecordsfromDatabase("transporter AS user_id,billstate,org,invno,userdate AS inv_date,cdat AS entry_date,status,empcode AS created_by,project,subproj,descpp,descp_commr,descp_fin","transport_entry","id=$dispatchid","","");
        $disitmqry=$db->getRecordsfromDatabase("a.hsn,a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totalamnt AS tot_amt,b.subtypenm AS mat_name","transport_details a LEFT JOIN fin_grouping_subtype b ON a.transportig_charg=b.id","a.trans_inv_id=$dispatchid","a.id DESC","");
    }
    else if($usrtype==4)$user_type_name="Employee";
    else if($usrtype==11)$user_type_name="Customer";
    //$is_tcs=$db->shownamefromidAlt("is_tcs","fin_inv_proc_supplier","id=$dispatchid");
    //if($is_tcs==1)$billed_tcs=$db->shownamefromidAlt("billed_tcs","fin_inv_proc_supplier_tcs","sup_id=$dispatchid");
    //else $billed_tcs='0.00';
    // echo"<br>is_tcs=".$is_tcs;
    // echo"<br>billed_tcs=".$billed_tcs;
    //$disquery=$db->getRecordsfromDatabase("*","fin_voucher","id=$dispatchid","","");
    //$disitmqry=$db->getRecordsfromDatabase("a.*,b.spname","fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id","voucher_id=$dispatchid","id DESC","");
    $disitemcnt=$disitmqry->num_rows;
    if($disitemcnt>0){
        while($disrec=$disquery->fetch_assoc()){
            //$user_id=$disrec['user_id'];
            //$joborder=$disrec['joborder'];
            //$projnm=$disrec['projnm'];
            $user_id=$disrec['user_id'];
            $billstate=$disrec['billstate'];
            $org_id=$disrec['org'];
            $invoice_no=$disrec['invno'];
            $invoice_date=$disrec['inv_date'];
            $cdt=$disrec['entry_date'];
            $format_entry_date=date("d M Y",strtotime($cdt));
            $format_invoice_date=date("d M Y",strtotime($invoice_date));
            $status=$disrec['status'];//3:Final Approved
            $created_by=$disrec['created_by'];
            //$approved_by_id=$disrec['approved_by_id'];
            if($status==3){
                $stname="Final Approved";
                $ststyle="success";
            }else{
                $stname="! Pending";
                $ststyle="danger";
            }

            $compdtlqry=$db->getRecordsfromDatabase("addrs_1,addrs_2,addrs_3,gst_no","pur_address","sid=$billstate AND org_id=$org_id AND addrss_type='Billing Address' AND status='1'","","");
            $orgadd=array();
            while($compdtlrec=$compdtlqry->fetch_assoc()){
                $org_gst=$compdtlrec['gst_no'];
                $orgadd[]=$compdtlrec['addrs_1'];
                $orgadd[]=$compdtlrec['addrs_2'];
                $orgadd[]=$compdtlrec['addrs_3'];
            }
            $orgadd=array_filter($orgadd);
            $orgaddress=implode(',', $orgadd);
            
            /*$compdtlqry2=$db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no","prj_vendor","id=$vendornm","","");
            while($compdtlrec2=$compdtlqry2->fetch_assoc()){
                $vendor_name=$compdtlrec2['vendor_name'];
                $vendor_address=$compdtlrec2['vendor_address'];
                $tin_no=$compdtlrec2['tin_no'];
            }*/

            if($usrtype==2){
                $compdtlqry2=$db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no","prj_vendor","id=$user_id","","");
                while($compdtlrec2=$compdtlqry2->fetch_assoc()){
                    $vendor_name=$compdtlrec2['vendor_name'];
                    $vendor_address=$compdtlrec2['vendor_address'];
                    $tin_no=$compdtlrec2['tin_no'];
                }
            }else if($usrtype==3){
                $compdtlqry2=$db->getRecordsfromDatabase("transport_name,gstin,transport_person,bilcity,transport_address","prj_transport","id=$user_id","","");
                while($compdtlrec2=$compdtlqry2->fetch_assoc()){
                    $vendor_name=$compdtlrec2['transport_name'];
                    $vendor_address=$compdtlrec2['transport_person'].'<br>'.$compdtlrec2['bilcity'].', '.$compdtlrec2['transport_address'];
                    $tin_no=$compdtlrec2['gstin'];
                }

                $project=$disrec['project'];
                $subproj=$disrec['subproj'];
                $descpp=$disrec['descpp'];
                $descp_commr=$disrec['descp_commr'];
                $descp_fin=$disrec['descp_fin'];
                //$pname=$db->shownamefromidAlt("pname","prj_project","id=$project");
                $sproname=$db->shownamefromidAlt("spname","prj_subproject","id=$subproj");
                $sproname=ucwords(strtolower($sproname));
                //$pname=ucwords(strtolower($pname));
            }

            //$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");
            $fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
            //$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
            $organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$org_id");
        }
        $msgg.="
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 190px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 210px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 50px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
                $msgg.="
                <table align='center' style='width:570px;background-color:#EFEFEF;'>
                    <thead>
                        <tr><td colspan='9' align='center'><strong>Invoice Details</strong></td></tr>
                        <tr>
                            <td colspan='3' class='addrs2'>
                                <strong>Invoice No : </strong>$invoice_no<br>
                                <strong>Invoice Date : </strong>$format_invoice_date<br>
                                <strong>Entered By : </strong>$fullname<br>
                                <strong>Entry Date : </strong>$format_entry_date
                            </td>
                            <td colspan='3' class='addrs2'>
                                <strong>Organisation</strong><br>
                                $organisation<br>$orgaddress<br>
                                <strong>GST No : </strong>$org_gst
                            </td>
                            <td colspan='3' class='addrs3'>
                                <strong>$user_type_name</strong><br>
                                $vendor_name<br>$vendor_address<br>
                                <strong>GST No : </strong>$tin_no
                            </td>                           
                        </tr>
                        <tr><td colspan='9' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th class='addrs4'>Particulars</th>
                            <th class='alright'>Quantity</th>
                            <th class='alright'>Rate per<br>Quantity</th>
                            <th class='alright'>Taxable Value</th>
                            <th class='alright'>IGST</th>
                            <th class='alright'>CGST</th>
                            <th class='alright'>SGST</th>
                            <th class='alright'>Amount</th>
                        </tr>
                    </thead>
                    <tbody>";
                        $sl = 0;
                        $tot_inv_val=0;

                        if($disitemcnt>0){
                            $tot_taxable=0;
                            $tot_igst=0;
                            $tot_cgst=0;
                            $tot_sgst=0;
                            $tot_gst=0;
                            while($disitemrec=$disitmqry->fetch_assoc()){
                                $spname=$disitemrec['mat_name'];
                                $spname=ucwords(strtolower($spname));
                                $dispqnty=$disitemrec['qty'];
                                //$uom=$disitemrec['uom'];
                                //$hsn=$disitemrec['hsn'];
                                $rate_per_qty=$disitemrec['rt'];
                                $igst=$disitemrec['igst'];
                                $cgst=$disitemrec['cgst'];
                                $sgst=$disitemrec['sgst'];
                                $tot_taxable+=$disp_qty_amt=$disitemrec['taxable_amt'];

                                $tot_igst+=$igst_amnt=$disitemrec['igstamnt'];
                                $tot_cgst+=$cgst_amnt=$disitemrec['cgstamnt'];
                                $tot_sgst+=$sgst_amnt=$disitemrec['sgstamnt'];
                                //$tot_gst+=$disitemrec['gstamnt'];
                                $total=$disitemrec['tot_amt'];

                                //$tottax=$igst_amnt+$cgst_amnt+$sgst_amnt;
                                //$total=$disp_qty_amt+$tottax;
                                $total=number_format((float)$total, 2, '.', '');
                                $tot_inv_val+=$total;
                                $sl++;
                                $msgg.="
                                <tr>
                                    <td align='center'>$sl</td>
                                    <td class='addrs4'>$spname</td>
                                    <td class='alright'>$dispqnty</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$rate_per_qty</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$disp_qty_amt</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
                                        if($igst>0)$msgg.=$igst_amnt.'<br>@'.(int)$igst.'%';
                                        else $msgg.=$igst;
                                    $msgg.="</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
                                        if($cgst>0)$msgg.=$cgst_amnt.'<br>@'.(int)$cgst.'%';
                                        else $msgg.=$cgst;
                                    $msgg.="</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
                                        if($sgst>0)$msgg.=$sgst_amnt.'<br>@'.(int)$sgst.'%';
                                        else $msgg.=$sgst;
                                    $msgg.="</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$total</td>
                                </tr>";
                            }
                            $tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
                            $tot_taxable=number_format((float)$tot_taxable, 2, '.', '');
                            $tot_igst=number_format((float)$tot_igst, 2, '.', '');
                            $tot_cgst=number_format((float)$tot_cgst, 2, '.', '');
                            $tot_sgst=number_format((float)$tot_sgst, 2, '.', '');
                            //$billed_tcs=number_format((float)$billed_tcs, 2, '.', '');
                            $tot_qnt_frmt=number_format((float)$tot_inv_val, 2, '.', '');
                            //$tot_inv_val+=$billed_tcs;
                            $tot_qnt_frmt2=number_format((float)$tot_inv_val, 2, '.', '');
                            $tot_gst=number_format((float)$tot_gst, 2, '.', '');
                            $msgg.="
                            <tr>
                                <td colspan='4' class='alright'><strong>Total</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_igst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_cgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_sgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='8' class='alright'><strong>Total Taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                            </tr>
                            <tr>
                                <td colspan='8' class='alright'><strong>Total GST</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_gst</strong></td>
                            </tr>";
                            if($is_tcs>0){
                                $msgg.="<tr>
                                    <td colspan='8' class='alright'><strong>TCS</strong></td>
                                    <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$billed_tcs</strong></td>
                                </tr>";
                            }
                            $msgg.="
                            <tr>
                                <td colspan='8' class='alright'><strong>Total Amount</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt2</strong></td>
                            </tr>
                            <tr>
                                <td colspan='9' class='alright' style='padding-top:10px;'><strong>For $organisation</strong>
                                    <div style='margin-bottom:80px;margin-top:10px;'></div>
                                    <div style='margin-bottom:10px;'></div>
                                    <p>Authorised Signatory</p>
                                </td>
                            </tr>";
                        }else{
                            $msgg.="
                            <tr>
                                <td colspan='9' align='center'>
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

        if($invoice_no=="")$pdfname="vendor_inv_".time();
        else $pdfname=$invoice_no;

        
    }
}
else if(isset($_POST['action']) && $_POST['action']=="vDbnDtl"){
    $debid = $_REQUEST['debid'];
    $usrtype = $_REQUEST['usrtype'];
    if($usrtype==1)$user_type_name="Supplier";
    else if($usrtype==2)$user_type_name="Vendor";
    else if($usrtype==3)$user_type_name="Transporter";
    else if($usrtype==4)$user_type_name="Employee";
    else if($usrtype==11)$user_type_name="Customer";
    //$dispatchid = $_REQUEST['dispatchid'];
    $creditqry=$db->getRecordsfromDatabase("*","debit_note_items","debitnote_id=$debid","id DESC","");
    $crednoteqry=$db->getRecordsfromDatabase("*","debit_notes","id=$debid","","");
    $credcnt=$creditqry->num_rows;

    if($credcnt>0){
        while($crenoterec=$crednoteqry->fetch_assoc()){
            $dispatchid=$crenoterec['inv_id'];
            //$billstate=$db->shownamefromidAlt("billstate","fin_voucher","id=$dispatchid");
            $cust_id=$crenoterec['user_id'];            
            $sub_prj_id=$crenoterec['sub_prj_id'];
            $creditnote_no=$crenoterec['debit_note_no'];
            if($creditnote_no=="")$cnno="XXXXXXXXXXXX";
            else $cnno=$creditnote_no;
            //$total_amt=$crenoterec['total_amt'];
            //$total_amt_frmt=number_format((float)$total_amt, 2, '.', '');
            $narration=$crenoterec['narration'];
            $return_date=$crenoterec['return_date'];
            $to_org_id=$crenoterec['org_id'];
            //$subtypenm=$crenoterec['user_type'];
            $status=$crenoterec['status'];
            $created_by=$crenoterec['created_by'];
            $format_return_date=date("d M Y",strtotime($return_date));
            if($status==1){
                $stname="Approved";
                $ststyle="success";
            }else if($status==0){
                $stname="! Pending";
                $ststyle="warning";
            }

            //==========address================
            if($usrtype==2){
                $compdtlqry2=$db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no,bilstate","prj_vendor","id=$cust_id","","");
                while($compdtlrec2=$compdtlqry2->fetch_assoc()){
                    //$user_sid=$compdtlrec2['bilstate'];
                    $user_name=$compdtlrec2['vendor_name'];
                    $user_address=$compdtlrec2['vendor_address'];
                    $gstin=$compdtlrec2['tin_no'];
                }
                $invoice_no=$db->shownamefromidAlt("invno","fin_voucher","id=$dispatchid");
                $billstate=$db->shownamefromidAlt("billstate","fin_voucher","id=$dispatchid");
            }
            else if($usrtype==3){
                $compdtlqry2=$db->getRecordsfromDatabase("transport_name,transport_address,gstin,bilstate","prj_transport","id=$cust_id","","");
                while($compdtlrec2=$compdtlqry2->fetch_assoc()){
                    //$user_sid=$compdtlrec2['bilstate'];
                    $user_name=$compdtlrec2['transport_name'];
                    $user_address=$compdtlrec2['transport_address'];
                    $gstin=$compdtlrec2['gstin'];
                }
                $invoice_no=$db->shownamefromidAlt("invno","transport_entry","id=$dispatchid");
                $billstate=$db->shownamefromidAlt("billstate","transport_entry","id=$dispatchid");
                //$prjname=$db->shownamefromidAlt("pname","prj_project","id=$prj_id");
                //$prjname=ucwords(strtolower($prjname));
                $subprjname=$db->shownamefromidAlt("spname","prj_subproject","id=$sub_prj_id");
                $subprjname=ucwords(strtolower($subprjname));
            }

            $compdtlqry=$db->getRecordsfromDatabase("addrs_1,addrs_2,addrs_3,gst_no","pur_address","sid=$billstate AND org_id=$to_org_id AND addrss_type='Billing Address' AND status='1'","","");
            $orgadd=array();
            while($compdtlrec=$compdtlqry->fetch_assoc()){
                $org_gst=$compdtlrec['gst_no'];
                $orgadd[]=$compdtlrec['addrs_1'];
                $orgadd[]=$compdtlrec['addrs_2'];
                $orgadd[]=$compdtlrec['addrs_3'];
            }
            $orgadd=array_filter($orgadd);
            $orgaddress=implode(',', $orgadd);
            
            // $compdtlqry2=$db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no","prj_vendor","id=$cust_id","","");
            // while($compdtlrec2=$compdtlqry2->fetch_assoc()){
            //     $vendor_name=$compdtlrec2['vendor_name'];
            //     $vendor_address=$compdtlrec2['vendor_address'];
            //     $tin_no=$compdtlrec2['tin_no'];
            // }
            // $vendor_name=ucwords(strtolower($vendor_name));
            // $vendor_address=ucwords(strtolower($vendor_address));
            //==========address================

            $fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
            //$invoice_no=$db->shownamefromidAlt("invno","fin_voucher","id=$dispatchid");
            $organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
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
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
                $msgg.="
                <table align='center' style='width:650px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='10' align='center'><strong>DEBIT NOTE</strong></td></tr>
                        <tr>
                            <td colspan='3' class='addrs2'>
                                <strong>Debit Note No : </strong>$cnno<br>
                                <strong>Head : </strong>$user_type_name<br>
                                <strong>Invoice No : </strong>$invoice_no<br>
                                <strong>Return Date : </strong>$format_return_date<br>
                                <strong>Entered By : </strong>$fullname<br>";
                            if($usrtype==3){ $msgg.="<strong>Sub Project : </strong>$subprjname"; }
                            $msgg.="</td>
                            <td colspan='3' class='addrs3'>
                                <strong>Organisation</strong><br>
                                $organisation<br>$orgaddress<br>
                                <strong>GST No : </strong>$org_gst
                            </td>
                            <td colspan='4' class='addrs2'>
                                <strong>$user_type_name</strong><br>
                                $user_name<br>$user_address<br>
                                <strong>GST No : </strong>$gstin
                            </td>                            
                        </tr>
                        <tr><td colspan='10' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>";
                            if($usrtype==2){
                                $msgg.="<th class='addrs4'>Sub Project</th>
                                        <th class='addrs4'>B.M</th>";
                            }else if($usrtype==3){
                                $msgg.="<th class='addrs3'>Transporting</th>
                                        <th>HSN</th>";
                            }
                            
                            $msgg.="<th class='alright'>Quantity<br>Returned</th>
                            <th class='alright'>Rate per<br>Quantity</th>
                            <th class='alright'>Taxable Value</th>
                            <th class='alright'>IGST</th>
                            <th class='alright'>CGST</th>
                            <th class='alright'>SGST</th>
                            <th class='alright'>Amount</th>
                        </tr>
                    </thead>
                    <tbody>";
                        $sl = 0;
                        $tot_qnt=0;

                        if($credcnt>0){
                            $tot_taxable=0;
                            $tot_igst=0;
                            $tot_cgst=0;
                            $tot_sgst=0;
                            $tot_gst=0;
                            while($creditrec=$creditqry->fetch_assoc()){
                                $id=$creditrec['id'];
                                $mat_id=$creditrec['mat_id'];
                                //$uom=$creditrec['uom'];
                                if($usrtype==2){
                                    $sub_mat_id=$creditrec['sub_mat_id'];
                                    $model_name=$db->shownamefromidAlt("spname","prj_subproject","id=$mat_id");
                                    $sub_model_name=$db->shownamefromidAlt("sub_bms","prj_sub_bms","id=$sub_mat_id");
                                }
                                if($usrtype==3){
                                    $model_name=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$mat_id");
                                    $hsn=$creditrec['hsn'];
                                }
                                $model_name=ucwords(strtolower($model_name));
                                $ret_qty=$creditrec['ret_qty'];
                                $rate_per_qty=$creditrec['rate_per_qty'];
                                $tot_taxable+=$ret_qty_amt=$creditrec['ret_qty_amt'];
                                $igst=$creditrec['igst'];
                                $cgst=$creditrec['cgst'];
                                $sgst=$creditrec['sgst'];
                                if($igst>0)$igst_amnt=$igst*$ret_qty_amt/100;
                                else $igst_amnt='0.00';
                                if($cgst>0)$cgst_amnt=$cgst*$ret_qty_amt/100;
                                else $cgst_amnt='0.00';
                                if($sgst>0)$sgst_amnt=$sgst*$ret_qty_amt/100;
                                else $sgst_amnt='0.00';
                                $igst_amnt=number_format((float)$igst_amnt, 2, '.', '');
                                $cgst_amnt=number_format((float)$cgst_amnt, 2, '.', '');
                                $sgst_amnt=number_format((float)$sgst_amnt, 2, '.', '');
                                $tot_igst+=$igst_amnt;
                                $tot_cgst+=$cgst_amnt;
                                $tot_sgst+=$sgst_amnt;
                                $total=$creditrec['total'];
                                $tot_qnt+=$total;
                                $sl++;
                                $msgg.="
                                <tr>
                                    <td align='center'>$sl</td>";
                                    if($usrtype==2){
                                        $msgg.="<td class='addrs4'>$model_name</td>
                                        <td class='addrs4'>$sub_model_name</td>";
                                    }else if($usrtype==3){
                                        $msgg.="<td class='addrs3'>$model_name</td>
                                        <td>$hsn</td>";
                                    }
                                    $msgg.="<td class='alright'>$ret_qty</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$rate_per_qty</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$ret_qty_amt</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
                                        if($igst>0)$msgg.=$igst_amnt.'<br>@'.(int)$igst.'%';
                                        else $msgg.=$igst;
                                    $msgg.="</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
                                        if($cgst>0)$msgg.=$cgst_amnt.'<br>@'.(int)$cgst.'%';
                                        else $msgg.=$cgst;
                                    $msgg.="</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
                                        if($sgst>0)$msgg.=$sgst_amnt.'<br>@'.(int)$sgst.'%';
                                        else $msgg.=$sgst;
                                    $msgg.="</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$total</td>
                                </tr>";
                            }
                            $tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
                            $tot_taxable=number_format((float)$tot_taxable, 2, '.', '');
                            $tot_igst=number_format((float)$tot_igst, 2, '.', '');
                            $tot_cgst=number_format((float)$tot_cgst, 2, '.', '');
                            $tot_sgst=number_format((float)$tot_sgst, 2, '.', '');
                            $tot_qnt_frmt=number_format((float)$tot_qnt, 2, '.', '');
                            $tot_gst=number_format((float)$tot_gst, 2, '.', '');
                            $msgg.="
                            <tr>
                                <td colspan='5' class='alright'><strong>Total</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_igst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_cgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_sgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='9' class='alright'><strong>Total Taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                            </tr>
                            <tr>
                                <td colspan='9' class='alright'><strong>Total GST</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_gst</strong></td>
                            </tr>
                            <tr>
                                <td colspan='9' class='alright'><strong>Total Amount</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='10' class='alright' style='padding-top:10px;'><strong>For $organisation</strong>
                                    <div style='margin-bottom:80px;margin-top:10px;'></div>
                                    <div style='margin-bottom:10px;'></div>
                                    <p>Authorised Signatory</p>
                                </td>
                            </tr>";
                        }else{
                            $msgg.="
                            <tr>
                                <td colspan='10' align='center'>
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

        if($creditnote_no=="")$pdfname=$user_type_name."_dbn_".$dispatchid.$cust_id;
        else $pdfname=$creditnote_no;

        
    }
}
else if(isset($_POST['action']) && $_POST['action']=="vendexpdtl"){
    $type = $_REQUEST['type'];
    $expid = $_REQUEST['expid'];
    $usrtype = $_REQUEST['usrtype'];
    if($usrtype==1)$user_type_name="Supplier";
    else if($usrtype==2)$user_type_name="Vendor";
    else if($usrtype==3)$user_type_name="Transporter";
    else if($usrtype==4)$user_type_name="Employee";
    else if($usrtype==11)$user_type_name="Customer";

    //if($usrtype==4)$typee="Invoice";
    //else $typee="Expense";
    if($usrtype==4 && $type==1)$typee="Invoice";
    else if($usrtype==4 && $type==2)$typee="Payment";
    else $typee="Expense";

    $creditqry=$db->getRecordsfromDatabase("*","exp_journal_expenditure","journal_id=$expid","","");
    $crednoteqry=$db->getRecordsfromDatabase("*","exp_journal_entry","id=$expid","","");
    $credcnt=$creditqry->num_rows;

    if($credcnt>0){
        while($crenoterec=$crednoteqry->fetch_assoc()){
            $exp_no=$crenoterec['ref_no'];
            if($exp_no=="")$cnno="XXXXXXXXXXXX";
            else $cnno=$exp_no;         
            $exp_shtno=$crenoterec['shtno'];
            $exp_for_id=$crenoterec['employee_name'];
            $narration=$crenoterec['msg'];
            $narration=ucfirst(strtolower($narration));
            $return_date=$crenoterec['dt'];
            $to_org_id=$crenoterec['organisation'];
            $projectid=$crenoterec['project'];
            //$subproject=$crenoterec['subproject'];
            $status=$crenoterec['finl_aprvl'];
            $created_by=$crenoterec['entered_by'];
            $format_return_date=date("d M Y",strtotime($return_date));
            if($status==1){
                $stname="Approved";
                $ststyle="success";
            }else if($status==0){
                $stname="! Pending";
                $ststyle="warning";
            }

            $fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
            $exp_for_empname=$db->shownamefromidAlt("fullname","mstr_emp","id=$exp_for_id");
            $organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
            $pname=$db->shownamefromidAlt("pname","prj_project","id=$projectid");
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
                        <tr><td colspan='3' align='center'><strong>$typee Details</strong></td></tr>
                        <tr>
                            <td colspan='3' style='width:650px;'>
                                <table>
                                    <tr>
                                        <td style='width:325px;'>
                                            <strong>Reference No : </strong>$cnno<br>
                                            <strong>Exp Sheet No : </strong>$exp_shtno<br>
                                            <strong>Expense Date : </strong>$format_return_date<br>
                                            <strong>Entered By : </strong>$fullname<br>
                                        </td>
                                        <td style='width:325px;'>
                                            <strong>Organisation : </strong>$organisation<br>
                                            <strong>Project : </strong>$pname<br>
                                            <strong>Expense For : </strong>$exp_for_empname
                                        </td>
                                    </tr>
                                </table>
                            </td>                     
                        </tr>
                        <tr><td colspan='3' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <td style='width:30px;'><strong>S/N</strong></td>
                            <td style='width:520px;'><strong>Expense Reason</strong></td>
                            <td class='alright' style='width:100px;'><strong>Amount</strong></td>
                        </tr>
                    </thead>
                    <tbody>";
                        $sl = 0;
                        $tot_qnt=0;

                        if($credcnt>0){
                            $tot_amnt=0;
                            while($creditrec=$creditqry->fetch_assoc()){
                                $id=$creditrec['id'];
                                $expense_reasons=$creditrec['expense_reasons'];
                                $suppid=$creditrec['expense_reasons_subgroup'];
                                //============updated code===========
                                $headname=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$expense_reasons");
                                $col_nm=$db->shownamefromidAlt("col_nm","fin_grouping_subtype","id=$expense_reasons");
                                if($col_nm!=""){
                                    $lnkwith=$db->shownamefromidAlt("lnkwith","fin_grouping_subtype","id=$expense_reasons");
                                    $user_name=$db->shownamefromidAlt($col_nm,$lnkwith,"id=$suppid");
                                }else{
                                    $user_name=$headname;
                                }
                                $user_name=ucwords(strtolower($user_name));                         
                                $headname=ucwords(strtolower($headname));                           
                                //============updated code===========

                                $tot_amnt+=$amount=$creditrec['amount'];
                                $amount=number_format((float)$amount, 2, '.', '');
                                $sl++;
                                $msgg.="<tr>
                                            <td style='width:30px;'>$sl</td>
                                            <td style='width:520px;'>$user_name ($headname)</td>
                                            <td class='alright' style='width:100px;'><img src='images/rupee.png' height='7' class='rpimg'>$amount</td>
                                        </tr>";
                            }
                            //$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
                            $tot_amnt=number_format((float)$tot_amnt, 2, '.', '');
                            $msgg.="<tr>
                                        <td colspan='2' class='alright'><strong>Total</strong></td>
                                        <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_amnt</strong></td>
                                    </tr>";
                        }else{
                            $msgg.="
                            <tr>
                                <td colspan='3' align='center'>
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

        if($exp_no=="")$pdfname=$user_type_name."_exp_".$expid;
        else $pdfname=$exp_no;
        
    }
}
else if(isset($_POST['action']) && $_POST['action']=="vendadjdtl"){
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
                                            <strong>Reference No : </strong>$cnno<br>
                                            <strong>Entry Date : </strong>$format_entry_date<br>
                                            <strong>Entered By : </strong>$enterby
                                        </td>
                                        <td style='width:325px;'>
                                            <strong>Organisation : </strong>$organisation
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
                                    $supplier_name=ucwords(strtolower($supplier_name));
                                }else{
                                    $supplier_name='';
                                }
                                

                                //$tot_amnt+=$amount=$creditrec['amount'];
                                $dbt=number_format((float)$dbt, 2, '.', '');
                                $crdt=number_format((float)$crdt, 2, '.', '');
                                $sl++;
                                $msgg.="<tr>
                                            <td style='width:20px;'>$sl</td>
                                            <td style='width:330px;'>$supplier_name</td>
                                            <td style='width:140px;'>$subtypenm</td>
                                            <td class='alright' style='width:80px;'><img src='images/rupee.png' height='7' class='rpimg'>$dbt</td>
                                            <td class='alright' style='width:80px;'><img src='images/rupee.png' height='7' class='rpimg'>$crdt</td>
                                        </tr>";
                            }
                            $tot_dbt=number_format((float)$tot_dbt, 2, '.', '');
                            $tot_cdt=number_format((float)$tot_cdt, 2, '.', '');
                            $msgg.="<tr>
                                        <td colspan='3' class='alright'><strong>Total</strong></td>
                                        <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_dbt</strong></td>
                                        <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_cdt</strong></td>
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
else if(isset($_POST['action']) && $_POST['action']=="vendpmtdtl"){
    $pmtid = $_REQUEST['pmtid'];
    $usrtype = $_REQUEST['usrtype'];
    $trnscto=$db->shownamefromidAlt("trnscto","fin_payment_entry","id=$pmtid");
    if($usrtype==1){
        $user_type_name="Supplier";
        $pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.suplrnm AS userid,b.ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");
    }
    else if($usrtype==2){ //vendor
        $user_type_name="Vendor";
        if($trnscto=='Others'){
            $pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=2","","");
        }
        else if($trnscto=='Vendor'){
            $pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.vndrnm AS userid,b.ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");
        }
        
    }else if($usrtype==3){ //transporter
        $user_type_name="Transporter";
        if($trnscto=='Others'){
            $pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=3","","");
        }
        else if($trnscto=='Transporter'){
            $pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.trnsprtrnm AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");
        }
    }else if($usrtype==4){
        $user_type_name="Employee";
        $trnscto=$db->shownamefromidAlt("trnscto","fin_payment_entry","id=$pmtid");
        if($trnscto=='Others'){
            $pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=78","","");
        }
        else if($trnscto=='Expense'){
            $pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.expns_for AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");
        }
        
    }
    //else if($usrtype==4)$user_type_name="Employee";
    else if($usrtype==11)$user_type_name="Customer";
    
    //$crednoteqry=$db->getRecordsfromDatabase("*","fin_payment_entry","id=$pmtid","","");
    $pdtcnt=$pdtlqry->num_rows;
    if($pdtcnt>0){
        while($pdtlrec=$pdtlqry->fetch_assoc()){
            //echo"<pre>";print_r($pdtlrec);echo"</pre>";
            $orgnsn_name=$pdtlrec['orgnsn_name'];
            $bankacc_id=$pdtlrec['bankacc_id'];
            $userid=$pdtlrec['userid'];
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
            if($usrtype==1)$user_name=$db->shownamefromidAlt("supplier_name","prj_supplier","id=$userid");
            if($usrtype==2)$user_name=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$userid");
            if($usrtype==3)$user_name=$db->shownamefromidAlt("transport_name","prj_transport","id=$userid");
            if($usrtype==4)$user_name=$db->shownamefromidAlt("fullname","mstr_emp","id=$userid");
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
                                <strong>$user_type_name Name : </strong>$user_name<br>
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

        $pdfname=$user_type_name."_pmt_".$pmtid;
        
    }
}

//echo $msgg;exit();

if(isset($msgg) && isset($pdfname)){
    try{
        
        //$html2pdf = new HTML2PDF('P', 'A4', 'en', true, 'UTF-8', array(5, 10, 0, 0));
        $html2pdf = new HTML2PDF('P', 'A4', 'en', true, 'UTF-8', array(5, 5, 5, 5));
        $html2pdf->setDefaultFont("dejavuserif");
        $html2pdf->setTestTdInOnePage(false);
        $html2pdf->pdf->SetDisplayMode('real','continuous');
        //$html2pdf->pdf->SetDisplayMode('fullpage');
        $html2pdf->writeHTML($msgg);
        $pdffilename = "$pdfname.pdf";
        ob_end_clean();
        //$pdffilepath="./".$pdffilename;
        //$html2pdf->Output($pdffilepath,'F');//Save in Local Server
        $html2pdf->Output($pdffilename,'D');//Download Without Saving.

    }catch(HTML2PDF_exception $e){ echo $e; exit; }
}
            
?>

