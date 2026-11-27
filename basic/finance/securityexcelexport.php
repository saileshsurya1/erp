<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: excelexport.php
# About Page: This page is used for Excel download for Finance Reports.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2021-10-12
# Modification By: Sandeep Kumar Jena
# Modification Date: 2022-01-17
# Linked Page(s): finreport.php, dbFunctions.php, etc
# Database Tables: fin_customers, credit_notes, crmwtp_dispatch_details, etc
//======================================================================================
// print_r($_POST);exit();
header("Cache-Control: no-cache, must-revalidate");
header("Content-type: application/x-msdownload");
header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/x-msexcel');
require_once('../auth.php');
require_once('../config.php');
include "securityFunctions.php";
$db = new Dbfunctions($con);

if(isset($_POST['action']) && $_POST['action']=="fddetails"){
    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts=date("Y-m-d",strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts=date("Y-m-d",strtotime($todate));
    $orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
    $custqry=$db->getRecordsfromDatabase("*","fin_fddtls","`orgnist` = $orgns AND `status` = '1'","id ASC","");
    $credcnt=$custqry->num_rows;
    $filename="FD_Details".time().".xls";
    header("Content-Disposition: attachment; filename=$filename"); 
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    ?>
    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
        <thead>
            <tr><td colspan='16' align='center'><strong>Financial Security Report</strong></td></tr>
            <tr>
                <td colspan='3'>
                    <strong>Period : </strong><?=$fmdate?> to <?=$todate?><br>
                    <strong>Organisation : </strong><?=$orgnname?>
                </td>
            </tr>
            <tr class="info">
                <th align='center'>SL.</th>
                <th align='center'>Department</th>
                <th align='center'>State</th>
                <th align='center'>In Shape Of</th>
                <th align='center'>Security Number</th>
                <th align='center'>Security Amount</th>
                <th align='center'>FD NO.Against BG</th>
                <th align='center'>Bank Name</th>
                <th align='center'>Prepare Date</th>
                <th align='center'>Expire Date</th>
                <th align='center'>Expire Claim Date</th>
                <th align='center'>Cancelled Date</th>
                <th align='center'>Remarks</th>
                <th align='center'>Amendment Date</th>
                <th align='center'>Returned Amount</th>
                <th align='center'>Returned Credit Dt</th>
            </tr>
        </thead>
        <tbody>
            <?php

            if(count($custqry)>0){
                $sl=0;
                $all_dr=0;
                $all_cr=0;
                $all_bal=0;
                foreach ($custqry as $key => $custrec) {
                    $department = 'Not Available';
                    $state = 'Not Available';
                    $amount = $fetch->fd_amt;
                    $fdamount = '';
                    $bankname = $fetch->fd_banknm;
                    $preparedate = $fetch->fd_date;
                    $expirydate = $fetch->fdexpr_date;
                    $securitynum = $fetch->fd_no;
                    $sl++;
                    ?>
                    <tr>
                        <td align="center"><?=$sl?></td>
                        <td align="center"><?=$department?></td>
                        <td><?=$state?></td>
                        <td><?="FD"?></td>
                        <td><?=$securitynum?></td>
                        <td><?=$amount?></td>
                        <td><?=$fdamount?></td>
                        <td><?=$bankname?></td>
                        <td><?=$preparedate?></td>
                        <td><?=$expirydate?></td>
                        <td><?=$amount?></td>
                        <td><?=$amount?></td>
                        <td><?=$amount?></td>
                        <td align="right"></td>
                        <td align="right"></td>
                        <td align="right"></td>
                    </tr>                    
                    <?php
                }
                ?>
            <?php }else{ ?>
                <tr>
                    <td colspan="13" align="center"><strong style="color:red;">! No Record</strong></td>
                    <td align="right">0.00</td>
                    <td align="right">0.00</td>
                    <td align="right"><?=$ob?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php
}
else if(isset($_POST['action']) && $_POST['action']=="bgdetails"){
    $orgns = $_REQUEST['organisation_id'];
    $from_date = $_REQUEST['frm_date'];
    //$fdts=date("Y-m-d",strtotime($fdts));
    $to_date = $_REQUEST['t_date'];
    //$tdts=date("Y-m-d",strtotime($tdts));
    $cust_id = $_REQUEST['c_id'];
    //==============use function=========
        $en_ledgdtls=$db->getSupplierLedgerstatement($from_date,$to_date,$orgns,$cust_id);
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

    $supplier_address=$db->shownamefromidAlt("supplier_address","prj_supplier","id=$cust_id");

    $filename="FD_Details".time().".xls";
    header("Content-Disposition: attachment; filename=$filename"); 
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    ?>
    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
        <thead>
            <tr><td colspan='7' align='center'><strong>Supplier's Ledger</strong></td></tr>
            <tr>
                <td colspan='4'>
                    <strong>Supplier Details : </strong><br><?=$companynm?><br><?=$supplier_address?>
                </td>
                <td colspan='3'>
                    <strong>Organisation : </strong><?=$organisation?><br>
                    <strong>Period : </strong><?=$fromdate?> to <?=$todate?><br>
                    <?php if(isset($ob)){ ?><strong>Opening Balance : </strong>&#8377;<?=$ob?><?php } ?>
                </td>
            </tr>
            <tr class="info">
                <th style="text-align: center;">S/N</th>
                <th style="text-align: center;">Date</th>
                <th>Reference</th>
                <th>Particulars</th>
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
                    $sl++;
                    ?>
                    
                    <tr>
                        <td align="center"><?=$sl?></td>
                        <td align="center"><?=$createddate?></td>
                        <td><?=$reference?></td>
                        <td><?=$particular_name?></td>
                        <td align="right"><?=$dr?></td>
                        <td align="right"><?=$cr?></td>
                        <td align="right"><?=$bal?></td>
                    </tr>                    
                    <?php
                }
                $all_dr=number_format((float)$all_dr, 2, '.', '');
                $all_cr=number_format((float)$all_cr, 2, '.', '');
                $all_bal=number_format((float)$all_bal, 2, '.', '');
                ?>
                <tr>
                    <td align="right" colspan="4"><strong>TOTAL</strong></td>
                    <td align="right"><?=$all_dr?></td>
                    <td align="right"><?=$all_cr?></td>
                    <td align="right"><?=$bal?></td>
                </tr>
            <?php }else{ ?>
                <tr>
                    <td colspan="4" align="center"><strong style="color:red;">! No Transactions</strong></td>
                    <td align="right">0.00</td>
                    <td align="right">0.00</td>
                    <td align="right"><?=$ob?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php
}
else if(isset($_POST['action']) && $_POST['action']=="dddetails"){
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

    $custqry=$db->getRecordsfromDatabase("id,companynm,cstmrtype,gstin,workph","fin_customers","group_type=5 $typstmt $idstmt AND group_subtype=11 AND id IN(SELECT a.customer FROM crmwtp_dispatch_details a RIGHT JOIN crmwtp_po_details b ON a.so_no=b.ref_id WHERE a.invoice_no!='' AND a.dispatch_status=3 AND b.organisation=$orgns 
        UNION 
        SELECT seltypname FROM fin_opening_balance WHERE opnbalfor='Manufacture Debtors' AND orgnsn=$orgns
        UNION 
        SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=11
        UNION 
        SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=11 AND b.org_id=$orgns
        UNION 
        SELECT e.clientnm FROM fin_payment_entry_collection e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.trnscto='Collection' AND f.pay_approval_stat='2' AND e.debtor_typ=11
        UNION 
        SELECT e.particlr FROM fin_payment_entry_others e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.trnscto='Others' AND f.pay_approval_stat='2' AND e.othrhd=11
    )","","");
    $credcnt=$custqry->num_rows;
    $filename="cust_list".time().".xls";
    header("Content-Disposition: attachment; filename=$filename"); 
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    ?>
    <table class="table table-hover table-bordered" id="mdfr" width="100%">
        <thead>
            <tr>
                <td colspan="8" align="center"><strong>Manufacture Debtors Finance Report</strong></td>
            </tr>
            <tr>
                <td colspan="4" align="center">
                    <strong>Period : </strong><?=$fmdate?> to <?=$todate?>
                </td>
                <td colspan="4" align="center">
                    <strong>Organisation : </strong><?=$orgnname?>
                </td>
            </tr>
            <tr class="info">
                <th>S/N</th>
                <th>Customer/ Company Name</th>
                <th>Type</th>
                <th>GSTIN</th>
                <!-- <th>Phone No</th> -->
                <th style="text-align: right;">Opening Balance</th>
                <th style="text-align: right;">Total Debit</th>
                <th style="text-align: right;">Total Credit</th>
                <th style="text-align: right;">Closing Balance</th>
            </tr>
        </thead>
        <tbody>
            <?php

            if($credcnt>0){
                $sl=0;
                $all_obamnt=0;
                $all_dramnt=0;
                $all_cramnt=0;
                $all_cbamnt=0;
                while($custrec=$custqry->fetch_assoc()){
                    $id=$custrec['id'];
                    $en_ledgdtls=$db->getLedgerstatement($fdts,$tdts,$orgns,$id);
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

                    $companynm=$custrec['companynm'];
                    $cstmrtype=$custrec['cstmrtype'];
                    $workph=$custrec['workph'];
                    $gstin=$custrec['gstin'];
                    $all_cbamnt+=$balance=$opnbalamt+$totcredamnt-$totdebamnt;
                    $totdebamnt=number_format((float)$totdebamnt, 2, '.', '');
                    $totcredamnt=number_format((float)$totcredamnt, 2, '.', '');
                    $balance=number_format((float)$balance, 2, '.', '');                    
                    $sl++;
                    ?>
                    
                    <tr>
                        <td><?=$sl?></td>
                        <td><a onclick="showledger(<?=$id?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?=$companynm?></a></td>
                        <td><?=$cstmrtype?></td>
                        <td><?=$gstin?></td>
                        <!-- <td><?=$workph?></td> -->
                        <td align="right"><?=$opnbalamt?></td>
                        <td align="right"><?=$totdebamnt?></td>
                        <td align="right"><?=$totcredamnt?></td>
                        <td align="right"><?=$balance?></td>
                    </tr>
                    <?php
                    
                }
                $all_obamnt=number_format((float)$all_obamnt, 2, '.', '');
                $all_dramnt=number_format((float)$all_dramnt, 2, '.', '');
                $all_cramnt=number_format((float)$all_cramnt, 2, '.', '');
                $all_cbamnt=number_format((float)$all_cbamnt, 2, '.', '');
                ?>
                <tr>
                    <td colspan="4" align="right"><strong>Total</strong></td>
                    <td align="right"><strong><?=$all_obamnt?></strong></td>
                    <td align="right"><strong><?=$all_dramnt?></strong></td>
                    <td align="right"><strong><?=$all_cramnt?></strong></td>
                    <td align="right"><strong><?=$all_cbamnt?></strong></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php
}
?>
