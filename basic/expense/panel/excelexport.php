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
require_once('../../auth.php');
require_once('../../config.php');
include "../../finance/dbFunctions.php";
$db = new Dbfunctions($con);

if (isset($_POST['action']) && $_POST['action'] == "custledgstmt") {
    $orgns = $_REQUEST['organisation_id'];
    $from_date = $_REQUEST['frm_date'];
    //$fdts=date("Y-m-d",strtotime($fdts));
    $to_date = $_REQUEST['t_date'];
    //$tdts=date("Y-m-d",strtotime($tdts));
    $cust_id = $_REQUEST['c_id'];
    //==============use function=========
    $en_ledgdtls = $db->getLedgerstatement($from_date, $to_date, $orgns, $cust_id);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $fromdate = $ledgdtls['fromdate'];
    $todate = $ledgdtls['todate'];
    $organisation = $ledgdtls['organisation'];
    $companynm = $ledgdtls['companynm'];
    $ob = $ledgdtls['ob'];
    if (isset($ledgdtls['filter_ledg_array'])) {
        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    }
    //==============use function=========
    $filename = "cust_ledger" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
?>
    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
        <thead>
            <tr>
                <td colspan='6' align='center'><strong>Manufacture Debtor's Ledger</strong></td>
            </tr>
            <tr>
                <td colspan='3'>
                    <strong>Customer Name : </strong><?= $companynm ?><br>
                    <strong>Organisation : </strong><?= $organisation ?>
                </td>
                <td colspan='3'>
                    <strong>Period : </strong><?= $fromdate ?> to <?= $todate ?><br>
                    <?php if (isset($ob)) { ?><strong>Opening Balance : </strong>&#8377;<?= $ob ?><?php } ?>
                </td>
            </tr>
            <tr class="info">
                <th style="text-align: center;">S/N</th>
                <th style="text-align: center;">Date</th>
                <th>Particulars</th>
                <th style="text-align: right;">Dr.</th>
                <th style="text-align: right;">Cr.</th>
                <th style="text-align: right;">Balance</th>
            </tr>
        </thead>
        <tbody>
            <?php

            if (count($filter_ledg_array) > 0) {
                $sl = 0;
                $all_dr = 0;
                $all_cr = 0;
                $all_bal = 0;
                foreach ($filter_ledg_array as $key => $custrec) {
                    $type = $custrec['type'];
                    $id = $custrec['id'];
                    $invoice_no = $custrec['invoice_no'];
                    $all_dr += $dr = $custrec['dr'];
                    if ($dr == "") $dr = '0.00';
                    $all_cr += $cr = $custrec['cr'];
                    if ($cr == "") $cr = '0.00';
                    $all_bal += $bal = $custrec['bal'];
                    $bal = number_format((float)$bal, 2, '.', '');

                    $createddate = $custrec['createddate'];
                    $createddate = date("d-m-Y", strtotime($createddate));
                    $sl++;
            ?>

                    <tr>
                        <td align="center"><?= $sl ?></td>
                        <td align="center"><?= $createddate ?></td>
                        <td>
                            <a onclick="showInvDtls(<?= $type ?>,<?= $id ?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal2"><?= $invoice_no ?></a>
                        </td>
                        <td align="right"><?= $dr ?></td>
                        <td align="right"><?= $cr ?></td>
                        <td align="right"><?= $bal ?></td>
                    </tr>
                <?php
                }
                $all_dr = number_format((float)$all_dr, 2, '.', '');
                $all_cr = number_format((float)$all_cr, 2, '.', '');
                $all_bal = number_format((float)$all_bal, 2, '.', '');
                ?>
                <tr>
                    <td align="right" colspan="3"><strong>TOTAL</strong></td>
                    <td align="right"><?= $all_dr ?></td>
                    <td align="right"><?= $all_cr ?></td>
                    <td align="right"><?= $bal ?></td>
                </tr>
            <?php } else { ?>
                <tr>
                    <td colspan="3" align="center"><strong style="color:red;">! No Transactions</strong></td>
                    <td align="right">0.00</td>
                    <td align="right">0.00</td>
                    <td align="right"><?= $ob ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php
} else if (isset($_POST['action']) && $_POST['action'] == "epcledgstmt") {
    $orgns = $_REQUEST['organisation_id'];
    $from_date = $_REQUEST['frm_date'];
    //$fdts=date("Y-m-d",strtotime($fdts));
    $to_date = $_REQUEST['t_date'];
    //$tdts=date("Y-m-d",strtotime($tdts));
    $cust_id = $_REQUEST['c_id'];
    //==============use function=========
    $en_ledgdtls = $db->getEPCstatement($from_date, $to_date, $orgns, $cust_id);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $fromdate = $ledgdtls['fromdate'];
    $todate = $ledgdtls['todate'];
    $organisation = $ledgdtls['organisation'];
    $companynm = $ledgdtls['companynm'];
    $ob = $ledgdtls['ob'];
    if (isset($ledgdtls['filter_ledg_array'])) {
        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    }
    //==============use function=========
    $filename = "epc_ledger" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
?>
    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
        <thead>
            <tr>
                <td colspan='6' align='center'><strong>EPC Debtor's Ledger</strong></td>
            </tr>
            <tr>
                <td colspan='3'>
                    <strong>Customer Name : </strong><?= $companynm ?><br>
                    <strong>Organisation : </strong><?= $organisation ?>
                </td>
                <td colspan='3'>
                    <strong>Period : </strong><?= $fromdate ?> to <?= $todate ?><br>
                    <?php if (isset($ob)) { ?><strong>Opening Balance : </strong>&#8377;<?= $ob ?><?php } ?>
                </td>
            </tr>
            <tr class="info">
                <th style="text-align: center;">S/N</th>
                <th style="text-align: center;">Date</th>
                <th>Particulars</th>
                <th style="text-align: right;">Dr.</th>
                <th style="text-align: right;">Cr.</th>
                <th style="text-align: right;">Balance</th>
            </tr>
        </thead>
        <tbody>
            <?php

            if (count($filter_ledg_array) > 0) {
                $sl = 0;
                $all_dr = 0;
                $all_cr = 0;
                $all_bal = 0;
                foreach ($filter_ledg_array as $key => $custrec) {
                    $type = $custrec['type'];
                    $id = $custrec['id'];
                    $invoice_no = $custrec['invoice_no'];
                    $all_dr += $dr = $custrec['dr'];
                    if ($dr == "") $dr = '0.00';
                    $all_cr += $cr = $custrec['cr'];
                    if ($cr == "") $cr = '0.00';
                    $all_bal += $bal = $custrec['bal'];
                    $bal = number_format((float)$bal, 2, '.', '');

                    $createddate = $custrec['createddate'];
                    $createddate = date("d-m-Y", strtotime($createddate));
                    $sl++; ?>

                    <tr>
                        <td align="center"><?= $sl ?></td>
                        <td align="center"><?= $createddate ?></td>
                        <td>
                            <a onclick="showInvDtls(<?= $type ?>,<?= $id ?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal2"><?= $invoice_no ?></a>
                        </td>
                        <td align="right"><?= $dr ?></td>
                        <td align="right"><?= $cr ?></td>
                        <td align="right"><?= $bal ?></td>
                    </tr>
                <?php
                }
                $all_dr = number_format((float)$all_dr, 2, '.', '');
                $all_cr = number_format((float)$all_cr, 2, '.', '');
                $all_bal = number_format((float)$all_bal, 2, '.', '');
                ?>
                <tr>
                    <td align="right" colspan="3"><strong>TOTAL</strong></td>
                    <td align="right"><?= $all_dr ?></td>
                    <td align="right"><?= $all_cr ?></td>
                    <td align="right"><?= $bal ?></td>
                </tr>
            <?php } else { ?>
                <tr>
                    <td colspan="3" align="center"><strong style="color:red;">! No Transactions</strong></td>
                    <td align="right">0.00</td>
                    <td align="right">0.00</td>
                    <td align="right"><?= $ob ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php
} else if (isset($_POST['action']) && $_POST['action'] == "suppledgstmt") {
    $orgns = $_REQUEST['organisation_id'];
    $from_date = $_REQUEST['frm_date'];
    //$fdts=date("Y-m-d",strtotime($fdts));
    $to_date = $_REQUEST['t_date'];
    //$tdts=date("Y-m-d",strtotime($tdts));
    $cust_id = $_REQUEST['c_id'];
    //==============use function=========
    $en_ledgdtls = $db->getSupplierLedgerstatement($from_date, $to_date, $orgns, $cust_id);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $fromdate = $ledgdtls['fromdate'];
    $todate = $ledgdtls['todate'];
    $organisation = $ledgdtls['organisation'];
    $companynm = $ledgdtls['companynm'];
    $companynm = ucwords(strtolower($companynm));
    $ob = $ledgdtls['ob'];
    if (isset($ledgdtls['filter_ledg_array'])) {
        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    }
    //==============use function=========

    $supplier_address = $db->shownamefromidAlt("supplier_address", "prj_supplier", "id=$cust_id");

    $filename = "supp_ledger" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
?>
    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
        <thead>
            <tr>
                <td colspan='7' align='center'><strong>Supplier's Ledger</strong></td>
            </tr>
            <tr>
                <td colspan='4'>
                    <strong>Supplier Details : </strong><br><?= $companynm ?><br><?= $supplier_address ?>
                </td>
                <td colspan='3'>
                    <strong>Organisation : </strong><?= $organisation ?><br>
                    <strong>Period : </strong><?= $fromdate ?> to <?= $todate ?><br>
                    <?php if (isset($ob)) { ?><strong>Opening Balance : </strong>&#8377;<?= $ob ?><?php } ?>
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

            if (count($filter_ledg_array) > 0) {
                $sl = 0;
                $all_dr = 0;
                $all_cr = 0;
                $all_bal = 0;
                foreach ($filter_ledg_array as $key => $custrec) {
                    $type = $custrec['type'];
                    $id = $custrec['id'];
                    $invoice_no = $custrec['invoice_no'];
                    if ($type == 1) {
                        $reference = $invoice_no;
                        $particular_name = "Purchase";
                    } else if ($type == 2) {
                        $reference = $custrec['particular_name'];
                        $particular_name = $invoice_no;
                    } else if ($type == 6) {
                        $particular_name = "Bank Payment";
                        $reference = $invoice_no;
                    } else if ($type == 5 || $type == 3) {
                        $particular_name = $custrec['particular_name'];
                        $reference = $invoice_no;
                    } else {
                        $particular_name = $invoice_no;
                        $reference = $invoice_no;
                    }
                    $all_dr += $dr = $custrec['dr'];
                    if ($dr == "") $dr = '0.00';
                    $all_cr += $cr = $custrec['cr'];
                    if ($cr == "") $cr = '0.00';
                    $all_bal += $bal = $custrec['bal'];
                    $bal = number_format((float)$bal, 2, '.', '');

                    $createddate = $custrec['createddate'];
                    $createddate = date("d-m-Y", strtotime($createddate));
                    $sl++;
            ?>

                    <tr>
                        <td align="center"><?= $sl ?></td>
                        <td align="center"><?= $createddate ?></td>
                        <td><?= $reference ?></td>
                        <td><?= $particular_name ?></td>
                        <td align="right"><?= $dr ?></td>
                        <td align="right"><?= $cr ?></td>
                        <td align="right"><?= $bal ?></td>
                    </tr>
                <?php
                }
                $all_dr = number_format((float)$all_dr, 2, '.', '');
                $all_cr = number_format((float)$all_cr, 2, '.', '');
                $all_bal = number_format((float)$all_bal, 2, '.', '');
                ?>
                <tr>
                    <td align="right" colspan="4"><strong>TOTAL</strong></td>
                    <td align="right"><?= $all_dr ?></td>
                    <td align="right"><?= $all_cr ?></td>
                    <td align="right"><?= $bal ?></td>
                </tr>
            <?php } else { ?>
                <tr>
                    <td colspan="4" align="center"><strong style="color:red;">! No Transactions</strong></td>
                    <td align="right">0.00</td>
                    <td align="right">0.00</td>
                    <td align="right"><?= $ob ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php
} else if (isset($_POST['action']) && $_POST['action'] == "custlist4ledgr") {
    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts = date("Y-m-d", strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts = date("Y-m-d", strtotime($todate));

    $orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");

    $c_type = $_REQUEST['c_type'];
    $c_id = $_REQUEST['c_id'];
    if (isset($c_type) && $c_type != "") $typstmt = "AND cstmrtype='$c_type'";
    else $typstmt = "";
    if (isset($c_id) && $c_id != "") $idstmt = "AND id=$c_id";
    else $idstmt = "";

    $custqry = $db->getRecordsfromDatabase("id,companynm,cstmrtype,gstin,workph", "fin_customers", "group_type=5 $typstmt $idstmt AND group_subtype=11 AND id IN(SELECT a.customer FROM crmwtp_dispatch_details a RIGHT JOIN crmwtp_po_details b ON a.so_no=b.ref_id WHERE a.invoice_no!='' AND a.dispatch_status=3 AND b.organisation=$orgns 
        UNION 
        SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=11 AND orgnsn=$orgns
        UNION 
        SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=11
        UNION 
        SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=11 AND b.org_id=$orgns
        UNION 
        SELECT e.clientnm FROM fin_payment_entry_collection e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.trnscto='Collection' AND f.pay_approval_stat='2' AND e.debtor_typ=11
        UNION 
        SELECT e.particlr FROM fin_payment_entry_others e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.trnscto='Others' AND f.pay_approval_stat='2' AND e.othrhd=11
    )", "", "");
    $credcnt = $custqry->num_rows;
    $filename = "cust_list" . time() . ".xls";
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
                    <strong>Period : </strong><?= $fmdate ?> to <?= $todate ?>
                </td>
                <td colspan="4" align="center">
                    <strong>Organisation : </strong><?= $orgnname ?>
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

            if ($credcnt > 0) {
                $sl = 0;
                $all_obamnt = 0;
                $all_dramnt = 0;
                $all_cramnt = 0;
                $all_cbamnt = 0;
                while ($custrec = $custqry->fetch_assoc()) {
                    $id = $custrec['id'];
                    $en_ledgdtls = $db->getLedgerstatement($fdts, $tdts, $orgns, $id);
                    $ledgdtls = json_decode($en_ledgdtls, true);
                    $all_obamnt += $opnbalamt = $ledgdtls['ob'];
                    //echo"<br>opnbalamt=".$opnbalamt;exit();

                    $totdebamnt = 0;
                    $totcredamnt = 0;
                    if (isset($ledgdtls['filter_ledg_array'])) {
                        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
                        foreach ($filter_ledg_array as $fla) {
                            $totdebamnt += $fla['dr'];
                            $totcredamnt += $fla['cr'];
                        }
                    }

                    $all_dramnt += $totdebamnt;
                    $all_cramnt += $totcredamnt;

                    $companynm = $custrec['companynm'];
                    $cstmrtype = $custrec['cstmrtype'];
                    $workph = $custrec['workph'];
                    $gstin = $custrec['gstin'];
                    $all_cbamnt += $balance = $opnbalamt + $totcredamnt - $totdebamnt;
                    $totdebamnt = number_format((float)$totdebamnt, 2, '.', '');
                    $totcredamnt = number_format((float)$totcredamnt, 2, '.', '');
                    $balance = number_format((float)$balance, 2, '.', '');
                    $sl++;
            ?>

                    <tr>
                        <td><?= $sl ?></td>
                        <td><a onclick="showledger(<?= $id ?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?= $companynm ?></a></td>
                        <td><?= $cstmrtype ?></td>
                        <td><?= $gstin ?></td>
                        <!-- <td><?= $workph ?></td> -->
                        <td align="right"><?= $opnbalamt ?></td>
                        <td align="right"><?= $totdebamnt ?></td>
                        <td align="right"><?= $totcredamnt ?></td>
                        <td align="right"><?= $balance ?></td>
                    </tr>
                <?php

                }
                $all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
                $all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
                $all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
                $all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
                ?>
                <tr>
                    <td colspan="4" align="right"><strong>Total</strong></td>
                    <td align="right"><strong><?= $all_obamnt ?></strong></td>
                    <td align="right"><strong><?= $all_dramnt ?></strong></td>
                    <td align="right"><strong><?= $all_cramnt ?></strong></td>
                    <td align="right"><strong><?= $all_cbamnt ?></strong></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php
} else if (isset($_POST['action']) && $_POST['action'] == "epclist4ledgr") {
    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts = date("Y-m-d", strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts = date("Y-m-d", strtotime($todate));

    $orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");

    $c_type = $_REQUEST['c_type'];
    $custid = $_REQUEST['c_id'];
    // if(isset($c_type) && $c_type!="")$typstmt="AND cstmrtype='$c_type'";
    // else $typstmt="";
    // if(isset($c_id) && $c_id!="")$idstmt="AND id=$c_id";
    // else $idstmt="";

    if (isset($custid) && $custid != "") {
        $idstmt = "AND seltypname=$custid";
        $idstmt2 = "AND c.expense_reasons_subgroup=$custid";
        $idstmt3 = "AND a.nm=$custid";
        $idstmt4 = "AND e.clientnm=$custid";
        $idstmt5 = "AND e.particlr=$custid";
        $idstmt6 = "AND client_name='$companynm'";
    } else {
        $idstmt = "";
        $idstmt2 = "";
        $idstmt3 = "";
        $idstmt4 = "";
        $idstmt5 = "";
        $idstmt6 = "";
    }

    $custqry = $db->getRecordsfromDatabase("id,companynm,cstmrtype,gstin,workph", "
    ", "group_type=5 AND group_subtype=12 AND (id IN(        
            SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=12 AND orgnsn=$orgns $idstmt
            UNION 
            SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=12 $idstmt2
            UNION 
            SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=12 AND b.org_id=$orgns $idstmt3
            UNION 
            SELECT e.clientnm FROM fin_payment_entry_collection e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.trnscto='Collection' AND f.pay_approval_stat='2' AND e.debtor_typ=12 $idstmt4
            UNION 
            SELECT e.particlr FROM fin_payment_entry_others e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.trnscto='Others' AND f.pay_approval_stat='2' AND e.othrhd=12 $idstmt5
            ) OR companynm IN(
            SELECT client_name FROM prj_billprint WHERE approve_status = '7' AND client_name!='' AND orgn=$orgns $idstmt6)
        )", "companynm ASC", "");

    $credcnt = $custqry->num_rows;
    $filename = "epc_list" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
?>
    <table class="table table-hover table-bordered" id="mdfr" width="100%">
        <thead>
            <tr>
                <td colspan="8" align="center"><strong>EPC Debtors Finance Report</strong></td>
            </tr>
            <tr>
                <td colspan="4" align="center">
                    <strong>Period : </strong><?= $fmdate ?> to <?= $todate ?>
                </td>
                <td colspan="4" align="center">
                    <strong>Organisation : </strong><?= $orgnname ?>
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

            if ($credcnt > 0) {
                $sl = 0;
                $all_obamnt = 0;
                $all_dramnt = 0;
                $all_cramnt = 0;
                $all_cbamnt = 0;
                while ($custrec = $custqry->fetch_assoc()) {
                    $id = $custrec['id'];
                    $en_ledgdtls = $db->getEPCstatement($fdts, $tdts, $orgns, $id);
                    $ledgdtls = json_decode($en_ledgdtls, true);
                    $all_obamnt += $opnbalamt = $ledgdtls['ob'];
                    //echo"<br>opnbalamt=".$opnbalamt;exit();

                    $totdebamnt = 0;
                    $totcredamnt = 0;
                    if (isset($ledgdtls['filter_ledg_array'])) {
                        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
                        foreach ($filter_ledg_array as $fla) {
                            $totdebamnt += $fla['dr'];
                            $totcredamnt += $fla['cr'];
                        }
                    }

                    $all_dramnt += $totdebamnt;
                    $all_cramnt += $totcredamnt;

                    $companynm = $custrec['companynm'];
                    $cstmrtype = $custrec['cstmrtype'];
                    $workph = $custrec['workph'];
                    $gstin = $custrec['gstin'];
                    $all_cbamnt += $balance = $opnbalamt + $totcredamnt - $totdebamnt;
                    $totdebamnt = number_format((float)$totdebamnt, 2, '.', '');
                    $totcredamnt = number_format((float)$totcredamnt, 2, '.', '');
                    $balance = number_format((float)$balance, 2, '.', '');
                    $sl++;
            ?>

                    <tr>
                        <td><?= $sl ?></td>
                        <td><?= $companynm ?></td>
                        <td><?= $cstmrtype ?></td>
                        <td><?= $gstin ?></td>
                        <!-- <td><?= $workph ?></td> -->
                        <td align="right"><?= $opnbalamt ?></td>
                        <td align="right"><?= $totdebamnt ?></td>
                        <td align="right"><?= $totcredamnt ?></td>
                        <td align="right"><?= $balance ?></td>
                    </tr>
                <?php

                }
                $all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
                $all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
                $all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
                $all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
                ?>
                <tr>
                    <td colspan="4" align="right"><strong>Total</strong></td>
                    <td align="right"><strong><?= $all_obamnt ?></strong></td>
                    <td align="right"><strong><?= $all_dramnt ?></strong></td>
                    <td align="right"><strong><?= $all_cramnt ?></strong></td>
                    <td align="right"><strong><?= $all_cbamnt ?></strong></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php
} else if (isset($_POST['action']) && $_POST['action'] == "supplist4ledgr") {

    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts = date("Y-m-d", strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts = date("Y-m-d", strtotime($todate));
    $orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
    $c_type = $_REQUEST['c_type'];
    $c_id = $_REQUEST['c_id'];
    if (isset($c_type) && $c_type != "") $typstmt = "AND cstmrtype='$c_type'";
    else $typstmt = "";
    if (isset($c_id) && $c_id != "") $idstmt = "AND id=$c_id";
    else $idstmt = "";



    $custqry = $db->getRecordsfromDatabase("id,supplier_name,cstmrtype,sup_tin_no,supplier_contact", "prj_supplier", "id IN(SELECT suplr_id FROM fin_inv_proc_supplier WHERE challan_no!='' AND apv_status=1 AND org_id=$orgns 
        UNION 
        SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=1 AND orgnsn=$orgns 
        UNION 
        SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=1 AND b.org_id=$orgns 
        UNION 
        SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=1 
        UNION 
        SELECT e.suplrnm FROM fin_payment_entry_supplier e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND pay_approval_stat='2'
    ) $idstmt $typstmt", "supplier_name ASC", "");
    $credcnt = $custqry->num_rows;
    $filename = "suplr_list" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
?>
    <table class="table table-hover table-bordered" id="mdfr" width="100%">
        <thead>
            <tr>
                <td colspan="8" align="center"><strong>Supplier's Finance Report</strong></td>
            </tr>
            <tr>
                <td colspan="4" align="center">
                    <strong>Period : </strong><?= $fmdate ?> to <?= $todate ?>
                </td>
                <td colspan="4" align="center">
                    <strong>Organisation : </strong><?= $orgnname ?>
                </td>
            </tr>
            <tr class="info">
                <th>S/N</th>
                <th>Supplier Name</th>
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

            if ($credcnt > 0) {
                $sl = 0;
                $all_obamnt = 0;
                $all_dramnt = 0;
                $all_cramnt = 0;
                $all_cbamnt = 0;
                while ($custrec = $custqry->fetch_assoc()) {
                    $id = $custrec['id'];
                    $en_ledgdtls = $db->getSupplierLedgerstatement($fdts, $tdts, $orgns, $id);
                    $ledgdtls = json_decode($en_ledgdtls, true);
                    $all_obamnt += $opnbalamt = $ledgdtls['ob'];
                    //echo"<br>opnbalamt=".$opnbalamt;exit();

                    $totdebamnt = 0;
                    $totcredamnt = 0;
                    if (isset($ledgdtls['filter_ledg_array'])) {
                        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
                        foreach ($filter_ledg_array as $fla) {
                            $totdebamnt += $fla['dr'];
                            $totcredamnt += $fla['cr'];
                        }
                    }

                    $all_dramnt += $totdebamnt;
                    $all_cramnt += $totcredamnt;

                    $supplier_name = $custrec['supplier_name'];
                    $supplier_name = ucwords(strtolower($supplier_name));
                    $cstmrtype = $custrec['cstmrtype'];
                    $supplier_contact = $custrec['supplier_contact'];
                    $gstin = $custrec['sup_tin_no'];
                    $all_cbamnt += $balance = $opnbalamt + $totcredamnt - $totdebamnt;
                    $totdebamnt = number_format((float)$totdebamnt, 2, '.', '');
                    $totcredamnt = number_format((float)$totcredamnt, 2, '.', '');
                    $balance = number_format((float)$balance, 2, '.', '');
                    $sl++;
            ?>
                    <tr>
                        <td><?= $sl ?></td>
                        <td><?= $supplier_name ?></td>
                        <td><?= $cstmrtype ?></td>
                        <td><?= $gstin ?></td>
                        <!-- <td><?= $supplier_contact ?></td> -->
                        <td align="right"><?= $opnbalamt ?></td>
                        <td align="right"><?= $totdebamnt ?></td>
                        <td align="right"><?= $totcredamnt ?></td>
                        <td align="right"><?= $balance ?></td>
                    </tr>
                <?php

                }
                $all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
                $all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
                $all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
                $all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
                ?>
                <tr>
                    <td colspan="4" align="right"><strong>TOTAL</strong></td>
                    <td align="right"><strong><?= $all_obamnt ?></strong></td>
                    <td align="right"><strong><?= $all_dramnt ?></strong></td>
                    <td align="right"><strong><?= $all_cramnt ?></strong></td>
                    <td align="right"><strong><?= $all_cbamnt ?></strong></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php
} else if (isset($_POST['action']) && $_POST['action'] == "inv_detail") {
    //$credid = $_POST['credid'];
    $dispatchid = $_POST['dispatchid'];
    $disquery = $db->getRecordsfromDatabase("*", "crmwtp_dispatch_details", "id=$dispatchid", "", "");
    $disitmqry = $db->getRecordsfromDatabase("material_id,dispatch_qty", "crmwtp_dispatch_items", "dispatch_id=$dispatchid", "id DESC", "");
    $disitemcnt = $disitmqry->num_rows;
    if ($disitemcnt > 0) {
        while ($disrec = $disquery->fetch_assoc()) {
            $cust_id = $disrec['customer'];
            $do_id = $disrec['do_id'];
            $so_no = $disrec['so_no'];
            $invoice_no = $disrec['invoice_no'];
            if ($invoice_no == "") $filename = "INV" . time() . ".xls";
            else $filename = $invoice_no . ".xls";
            header("Content-Disposition: attachment; filename=$filename");
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header("Expires: 0");

            $invoice_date = $disrec['invoice_date'];
            $format_invoice_date = date("d M Y", strtotime($invoice_date));
            $challan_no = $disrec['challan_no'];
            $challan_date = $disrec['challan_date'];
            $format_challan_date = date("d M Y", strtotime($challan_date));
            $total_amt = $disrec['challan_amount'];
            $total_amt_frmt = number_format((float)$total_amt, 2, '.', '');

            $transporter = $disrec['transporter'];
            $lr_no = $disrec['lr_no'];
            $vehicle_no = $disrec['vehicle_no'];
            $mode = $disrec['mode'];
            $driver_name = $disrec['driver_name'];
            $driver_contno = $disrec['driver_contno'];

            $status = $disrec['dispatch_status']; //3:Factory Approval
            $created_by = $disrec['created_by'];
            $approved_by_id = $disrec['approved_by_id'];
            if ($status == 3) {
                $stname = "Both Finance & Factory Approved";
                $ststyle = "success";
            } else if ($status == 2) {
                $stname = "! Cancelled";
                $ststyle = "danger";
            } else {
                $stname = "Only Finance Approved";
                $ststyle = "warning";
            }

            $po_id = $db->shownamefromidAlt("po_id", "crmwtp_solist", "id=$do_id");
            $company_address = $db->shownamefromidAlt("company_address", "crmwtp_po_details", "id=$po_id");
            $head_id = $db->shownamefromidAlt("subtype", "crmwtp_po_details", "id=$po_id");
            $subtypenm = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$head_id");
            $to_org_id = $db->shownamefromidAlt("organisation", "crmwtp_po_details", "id=$po_id");
            $compdtlqry = $db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "id=$company_address AND org_id=$to_org_id AND addrss_type='Billing Address'", "", "");
            while ($compdtlrec = $compdtlqry->fetch_assoc()) {
                $sid = $compdtlrec['sid'];
                $addrs_1 = $compdtlrec['addrs_1'];
                $addrs_2 = $compdtlrec['addrs_2'];
                $addrs_3 = $compdtlrec['addrs_3'];
                $gst_no = $compdtlrec['gst_no'];
            }
            $orgstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$sid");

            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            $custdtlqry = $db->getRecordsfromDatabase("companynm,bilstate,gstin,biladd,bilcity,bilzip,bilcntry", "fin_customers", "id=$cust_id", "", "");
            while ($custdtlrec = $custdtlqry->fetch_assoc()) {
                $companynm = $custdtlrec['companynm'];
                $bilstate = $custdtlrec['bilstate'];
                $gstin = $custdtlrec['gstin'];
                $biladd = $custdtlrec['biladd'];
                $bilcity = $custdtlrec['bilcity'];
                $bilzip = $custdtlrec['bilzip'];
                $bilcntry = $custdtlrec['bilcntry'];
            }
            $custstname = $db->shownamefromidAlt("sname", "crmwtp_state", "id=$bilstate");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
        } ?>
        <style type="text/css">
            table,
            td,
            th {
                border: 1px solid black;
                border-collapse: collapse;
                padding: 5px;
                font-size: 12px;
            }

            .alright {
                text-align: right;
            }
        </style>
        <table width="100%" class="table table-bordered">
            <tr>
                <td colspan="11" align="center"><strong>DISPATCH DETAILS</strong></td>
            </tr>
            <tr>
                <td colspan="3">
                    <strong>Invoice No : </strong><?= $invoice_no ?><br>
                    <strong>Challan No : </strong><?= $challan_no ?><br>
                    <strong>SO No : </strong><?= $so_no ?><br>
                    <strong>Invoice Date : </strong><?= $format_invoice_date ?><br>
                    <strong>Challan Date : </strong><?= $format_challan_date ?><br>
                    <strong>Entered By : </strong><?= $fullname ?>
                </td>
                <td colspan="3">
                    <strong>Transporter : </strong><?= $transporter ?><br>
                    <strong>LR No : </strong><?= $lr_no ?><br>
                    <strong>Vehicle No : </strong><?= $vehicle_no ?><br>
                    <strong>Mode : </strong><?= $mode ?><br>
                    <strong>Driver Name : </strong><?= $driver_name ?><br>
                    <strong>Driver No : </strong><?= $driver_contno ?>
                </td>
                <td colspan="2">
                    <strong>Organisation</strong><br>
                    <?= $organisation ?><br><?= $addrs_1 ?><br>
                    <?= $addrs_2 ?>, <?= $addrs_3 ?>, <?= $orgstatename ?><br>
                    <strong>GST No : </strong><?= $gst_no ?>
                </td>
                <td colspan="3">
                    <strong>Customer/Company</strong><br>
                    <?= $companynm ?><br><?= $biladd ?><br>
                    <?= $bilcity ?>-<?= $bilzip ?>, <?= $custstname ?>, <?= $bilcntry ?><br>
                    <strong>GST No : </strong><?= $gstin ?>
                </td>
            </tr>
        </table>
        <table width="100%" class="table table-bordered">
            <thead>
                <tr>
                    <td colspan="11" align="center"><strong>Transaction Details</strong></td>
                </tr>
                <tr class="success">
                    <th width="5%" align="center">S/N</th>
                    <th width="15%">Particulars</th>
                    <th width="8%">HSN</th>
                    <th width="8%" class="alright">Quantity Returned</th>
                    <th width="6%" align="center">UOM</th>
                    <th width="8%" class="alright">Rate per Quantity</th>
                    <th width="10%" class="alright">Taxable Value</th>
                    <th width="10%" class="alright">IGST</th>
                    <th width="10%" class="alright">CGST</th>
                    <th width="10%" class="alright">SGST</th>
                    <th width="10%" class="alright">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sl = 0;
                $tot_qnt = 0;

                if ($disitemcnt > 0) {
                    $tot_taxable = 0;
                    $tot_igst = 0;
                    $tot_cgst = 0;
                    $tot_sgst = 0;
                    while ($disitemrec = $disitmqry->fetch_assoc()) {
                        //$id=$disitemrec['id'];
                        //$creditnote_id=$disitemrec['creditnote_id'];
                        $mat_id = $disitemrec['material_id'];
                        $model_name = $db->shownamefromidAlt("model_name", "crmwtp_product_details", "id=$mat_id");
                        $dispqnty = $disitemrec['dispatch_qty'];

                        $itmdtlqry = $db->getRecordsfromDatabase("uom,hsn,rate,igst,cgst,sgst", "crmwtp_po_items", "po_id=$po_id AND material_id=$mat_id", "", "");
                        while ($itmdtlrec = $itmdtlqry->fetch_assoc()) {
                            $uom = $itmdtlrec['uom'];
                            $hsn = $itmdtlrec['hsn'];
                            $rate_per_qty = $itmdtlrec['rate'];
                            $igst = $itmdtlrec['igst'];
                            $cgst = $itmdtlrec['cgst'];
                            $sgst = $itmdtlrec['sgst'];
                        }

                        $tot_taxable += $disp_qty_amt = $rate_per_qty * $dispqnty;

                        //$igst=$disitemrec['igst'];
                        if ($igst > 0) {
                            $igst_amnt = ($igst / 100) * $disp_qty_amt;
                            $tot_igst += $igst_amnt = number_format((float)$igst_amnt, 2, '.', '');
                        } else $igst_amnt = '0.00';
                        //$cgst=$disitemrec['cgst'];
                        if ($cgst > 0) {
                            $cgst_amnt = ($cgst / 100) * $disp_qty_amt;
                            $tot_cgst += $cgst_amnt = number_format((float)$cgst_amnt, 2, '.', '');
                        } else $cgst_amnt = '0.00';
                        //$sgst=$disitemrec['sgst'];
                        if ($sgst > 0) {
                            $sgst_amnt = ($sgst / 100) * $disp_qty_amt;
                            $tot_sgst += $sgst_amnt = number_format((float)$sgst_amnt, 2, '.', '');
                        } else $sgst_amnt = '0.00';
                        $tottax = $igst_amnt + $cgst_amnt + $sgst_amnt;
                        $total = $disp_qty_amt + $tottax;
                        $total = number_format((float)$total, 2, '.', '');
                        $tot_qnt += $total;
                        $sl++;
                ?>
                        <tr>
                            <td><?= $sl ?></td>
                            <td><?= $model_name ?></td>
                            <td><?= $hsn ?></td>
                            <td class="alright"><?= $dispqnty ?></td>
                            <td><?= $uom ?></td>
                            <td class="alright"><?= $rate_per_qty ?></td>
                            <td class="alright"><?= $disp_qty_amt ?></td>
                            <td class="alright">
                                <?php if ($igst > 0) echo $igst_amnt . "<br>@" . (int)$igst . "%";
                                else echo $igst; ?>
                            </td>
                            <td class="alright">
                                <?php if ($cgst > 0) echo $cgst_amnt . "<br>@" . (int)$cgst . "%";
                                else echo $cgst; ?>
                            </td>
                            <td class="alright">
                                <?php if ($sgst > 0) echo $sgst_amnt . "<br>@" . (int)$sgst . "%";
                                else echo $sgst; ?>
                            </td>
                            <td class="alright"><?= $total ?></td>
                        </tr>
                    <?php
                    }
                    $tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
                    $tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
                    $tot_igst = number_format((float)$tot_igst, 2, '.', '');
                    $tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
                    $tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
                    $tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
                    $tot_gst = number_format((float)$tot_gst, 2, '.', '');
                    ?>
                    <tr>
                        <td colspan="6" class="alright"><strong>Total</strong></td>
                        <td class="alright"><strong><?= $tot_taxable ?></strong></td>
                        <td class="alright"><strong><?= $tot_igst ?></strong></td>
                        <td class="alright"><strong><?= $tot_cgst ?></strong></td>
                        <td class="alright"><strong><?= $tot_sgst ?></strong></td>
                        <td class="alright"><strong><?= $tot_qnt_frmt ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="10" class="alright"><strong>Total Taxable</strong></td>
                        <td class="alright"><strong><?= $tot_taxable ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="10" class="alright"><strong>Total GST</strong></td>
                        <td class="alright"><strong><?= $tot_gst ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="10" class="alright"><strong>Total Amount</strong></td>
                        <td class="alright"><strong><?= $tot_qnt_frmt ?></strong></td>
                    </tr>
                <?php } else { ?>
                    <tr>
                        <td colspan="11" align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    <?php
    }
} else if (isset($_POST['action']) && $_POST['action'] == "epcinvdetail") {
    $dispatchid = $_REQUEST['dispatchid'];
    $unique_id = $db->shownamefromidAlt("unique_id", "prj_billprint", "id=$dispatchid");
    $disquery = $db->getRecordsfromDatabase("*", "prj_billprint", "id=$dispatchid", "", "");
    $disitmqry = $db->getRecordsfromDatabase("bms_desc,total_unit,rate,igst,cgst,sgst,gst_val,amount", "prj_amt_details", "unique_id=$unique_id", "id ASC", "");
    $disitemcnt = $disitmqry->num_rows;
    if ($disitemcnt > 0) {
        while ($disrec = $disquery->fetch_assoc()) {
            $client_name = $disrec['client_name'];
            $orgn = $disrec['orgn'];
            $billing_from = $disrec['billing_from'];
            $invoice_no = $disrec['inv_no'];

            if ($invoice_no == "") $filename = "INV" . time() . ".xls";
            else $filename = $invoice_no . ".xls";
            header("Content-Disposition: attachment; filename=$filename");
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header("Expires: 0");

            $invoice_date = $disrec['ins_date'];
            $format_invoice_date = date("d M Y", strtotime($invoice_date));
            $status = $disrec['second_approve_status'];
            $created_by = $disrec['prprd_by_id'];
            if ($status == 1) {
                $stname = "Final Approved";
                $ststyle = "success";
            } else {
                $stname = "Pending";
                $ststyle = "warning";
            }
            $subtypenm = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=12");
            $compdtlqry = $db->getRecordsfromDatabase("addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "org_id=$orgn AND addrss_type='Billing Address' AND sid=$billing_from", "", "");
            while ($compdtlrec = $compdtlqry->fetch_assoc()) {
                $addrs_1 = $compdtlrec['addrs_1'];
                $addrs_2 = $compdtlrec['addrs_2'];
                $addrs_3 = $compdtlrec['addrs_3'];
                $gst_no = $compdtlrec['gst_no'];
            }

            $orgstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$billing_from");

            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            $custdtlqry = $db->getRecordsfromDatabase("companynm,bilstate,gstin,biladd,bilcity,bilzip,bilcntry", "fin_customers", "companynm='$client_name'", "", "");
            while ($custdtlrec = $custdtlqry->fetch_assoc()) {
                $companynm = $custdtlrec['companynm'];
                $bilstate = $custdtlrec['bilstate'];
                $gstin = $custdtlrec['gstin'];
                $biladd = $custdtlrec['biladd'];
                $bilcity = $custdtlrec['bilcity'];
                $bilzip = $custdtlrec['bilzip'];
                $bilcntry = $custdtlrec['bilcntry'];
            }
            $custstname = $db->shownamefromidAlt("sname", "crmwtp_state", "id=$bilstate");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgn");
        }
    } ?>
    <style type="text/css">
        table,
        td,
        th {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
            font-size: 12px;
        }

        .alright {
            text-align: right;
        }
    </style>
    <table width="100%" class="table table-bordered">
        <tr>
            <td colspan="9" align="center"><strong>INVOICE DETAILS</strong></td>
        </tr>
        <tr>
            <td colspan="3">
                <strong>Head : </strong><?= $subtypenm ?><br>
                <strong>Invoice No : </strong><?= $invoice_no ?><br>
                <strong>Invoice Date : </strong><?= $format_invoice_date ?><br>
                <strong>Entered By : </strong><?= $fullname ?>
            </td>
            <td colspan="3">
                <strong>Organisation</strong><br>
                <?= $organisation ?><br><?= $addrs_1 ?><br>
                <?= $addrs_2 ?><br><?= $addrs_3 ?>, <?= $orgstatename ?><br>
                <strong>GST No : </strong><?= $gst_no ?>
            </td>
            <td colspan="3">
                <strong>Customer/Company</strong><br>
                <?= $companynm ?><br><?= $biladd ?><br>
                <?= $bilcity ?>-<?= $bilzip ?><br>
                <?= $custstname ?>, <?= $bilcntry ?><br>
                <strong>GST No : </strong><?= $gstin ?>
            </td>
        </tr>
    </table>
    <table width="100%" class="table table-bordered">
        <thead>
            <tr>
                <td colspan="9" align="center"><strong>Transaction Details</strong></td>
            </tr>
            <tr class="success">
                <th width="5%" align="center">S/N</th>
                <th width="15%">Particulars</th>
                <th width="8%" class="alright">Quantity</th>
                <th width="8%" class="alright">Rate per Quantity</th>
                <th width="10%" class="alright">Taxable Value</th>
                <th width="10%" class="alright">IGST</th>
                <th width="10%" class="alright">CGST</th>
                <th width="10%" class="alright">SGST</th>
                <th width="10%" class="alright">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sl = 0;
            $tot_qnt = 0;
            if ($disitemcnt > 0) {
                $tot_taxable = 0;
                $tot_igst = 0;
                $tot_cgst = 0;
                $tot_sgst = 0;
                while ($disitemrec = $disitmqry->fetch_assoc()) {
                    $model_name = $disitemrec['bms_desc'];
                    $dispqnty = $disitemrec['total_unit'];
                    $uom = $disitemrec['uom'];
                    $hsn = $disitemrec['hsn'];
                    $rate_per_qty = $disitemrec['rate'];
                    $igst = $disitemrec['igst'];
                    $cgst = $disitemrec['cgst'];
                    $sgst = $disitemrec['sgst'];
                    $tottax = $disitemrec['gst_val'];
                    $total = $disitemrec['amount'];
                    $tot_taxable += $disp_qty_amt = $rate_per_qty * $dispqnty;
                    if ($igst > 0) {
                        $igst_amnt = ($igst / 100) * $disp_qty_amt;
                        $tot_igst += $igst_amnt = number_format((float)$igst_amnt, 2, '.', '');
                    } else $igst_amnt = '0.00';
                    if ($cgst > 0) {
                        $cgst_amnt = ($cgst / 100) * $disp_qty_amt;
                        $tot_cgst += $cgst_amnt = number_format((float)$cgst_amnt, 2, '.', '');
                    } else $cgst_amnt = '0.00';
                    if ($sgst > 0) {
                        $sgst_amnt = ($sgst / 100) * $disp_qty_amt;
                        $tot_sgst += $sgst_amnt = number_format((float)$sgst_amnt, 2, '.', '');
                    } else $sgst_amnt = '0.00';
                    $total = number_format((float)$total, 2, '.', '');
                    $tot_qnt += $total;
                    $sl++;
            ?>
                    <tr>
                        <td><?= $sl ?></td>
                        <td><?= $model_name ?></td>
                        <td class="alright"><?= $dispqnty ?></td>
                        <td class="alright"><?= $rate_per_qty ?></td>
                        <td class="alright"><?= $disp_qty_amt ?></td>
                        <td class="alright"><?= $igst_amnt ?></td>
                        <td class="alright"><?= $cgst_amnt ?></td>
                        <td class="alright"><?= $sgst_amnt ?></td>
                        <td class="alright"><?= $total ?></td>
                    </tr>
                <?php
                }
                $tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
                $tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
                $tot_igst = number_format((float)$tot_igst, 2, '.', '');
                $tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
                $tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
                $tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
                $tot_gst = number_format((float)$tot_gst, 2, '.', '');
                ?>
                <tr>
                    <td colspan="4" class="alright"><strong>Total</strong></td>
                    <td class="alright"><strong><?= $tot_taxable ?></strong></td>
                    <td class="alright"><strong><?= $tot_igst ?></strong></td>
                    <td class="alright"><strong><?= $tot_cgst ?></strong></td>
                    <td class="alright"><strong><?= $tot_sgst ?></strong></td>
                    <td class="alright"><strong><?= $tot_qnt_frmt ?></strong></td>
                </tr>
                <tr>
                    <td colspan="8" class="alright"><strong>Total Taxable</strong></td>
                    <td class="alright"><strong><?= $tot_taxable ?></strong></td>
                </tr>
                <tr>
                    <td colspan="8" class="alright"><strong>Total GST</strong></td>
                    <td class="alright"><strong><?= $tot_gst ?></strong></td>
                </tr>
                <tr>
                    <td colspan="8" class="alright"><strong>Total Amount</strong></td>
                    <td class="alright"><strong><?= $tot_qnt_frmt ?></strong></td>
                </tr>
            <?php } else { ?>
                <tr>
                    <td colspan="9" align="center">
                        <strong style="color:red;">! No Record Found</strong>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php
} else if (isset($_POST['action']) && $_POST['action'] == "supp_inv_dtl") {
    //$credid = $_POST['credid'];
    $dispatchid = $_POST['dispatchid'];

    $is_tcs = $db->shownamefromidAlt("is_tcs", "fin_inv_proc_supplier", "id=$dispatchid");
    if ($is_tcs == 1) $billed_tcs = $db->shownamefromidAlt("billed_tcs", "fin_inv_proc_supplier_tcs", "sup_id=$dispatchid");
    else $billed_tcs = '0.00';
    // echo"<br>is_tcs=".$is_tcs;
    // echo"<br>billed_tcs=".$billed_tcs;
    $disquery = $db->getRecordsfromDatabase("*", "fin_inv_proc_supplier", "id=$dispatchid", "", "");
    $disitmqry = $db->getRecordsfromDatabase("*", "fin_inv_proc_meterial", "inv_supplier_id=$dispatchid", "id DESC", "");
    $disitemcnt = $disitmqry->num_rows;
    if ($disitemcnt > 0) {
        while ($disrec = $disquery->fetch_assoc()) {
            $suplr_id = $disrec['suplr_id'];
            //$do_id=$disrec['do_id'];
            $po_no = $disrec['po_no'];
            $org_id = $disrec['org_id'];
            $invoice_no = $disrec['challan_no'];
            if ($invoice_no == "") $filename = "supp_inv_" . time() . ".xls";
            else $filename = $invoice_no . ".xls";
            header("Content-Disposition: attachment; filename=$filename");
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header("Expires: 0");

            $invoice_date = $disrec['challan_dt'];
            $format_invoice_date = date("d M Y", strtotime($invoice_date));
            $status = $disrec['status']; //3:Final Approved
            $created_by = $disrec['created_by'];
            //$approved_by_id=$disrec['approved_by_id'];
            if ($status == 3) {
                $stname = "Final Approved";
                $ststyle = "success";
            } else if ($status == 2) {
                $stname = "! Cancelled";
                $ststyle = "danger";
            } else {
                $stname = "Only Finance Approved";
                $ststyle = "warning";
            }

            //$po_no=$db->shownamefromidAlt("po_no","fin_inv_proc_supplier","id=$dispatchid");
            //$company_address=$db->shownamefromidAlt("company_address","crmwtp_po_details","id=$po_id");
            $compdtlqry = $db->getRecordsfromDatabase("x.supl_gst,x.supl_address,y.gst_no,y.addrs_1,y.addrs_2,y.addrs_3", "prj_po_order x, pur_address y", "x.bill_addrss_id = y.id AND x.po_no = '$po_no'", "", "");
            while ($compdtlrec = $compdtlqry->fetch_assoc()) {
                $supl_gst = $compdtlrec['supl_gst'];
                $supl_address = $compdtlrec['supl_address'];
                $org_gst = $compdtlrec['gst_no'];
                $org_addrs_1 = $compdtlrec['addrs_1'];
                //$org_addrs_2=$compdtlrec['addrs_2'];
                //$org_addrs_3=$compdtlrec['addrs_3'];
            }

            //$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");
            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            $suppname = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$suplr_id");
            //$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
        } ?>
        <style type="text/css">
            table,
            td,
            th {
                border: 1px solid black;
                border-collapse: collapse;
                padding: 5px;
                font-size: 12px;
            }

            .alright {
                text-align: right;
            }
        </style>
        <table width="100%" class="table table-bordered">
            <tr>
                <td colspan="11" align="center"><strong>DISPATCH DETAILS</strong></td>
            </tr>
            <tr>
                <td colspan='4'>
                    <strong>Invoice No : </strong><?= $invoice_no ?><br>
                    <strong>PO No : </strong><?= $po_no ?><br>
                    <strong>Invoice Date : </strong><?= $format_invoice_date ?><br>
                    <strong>Entered By : </strong><?= $fullname ?>
                </td>
                <!-- <td>
                    <strong>Transporter : </strong><?= $transporter ?><br>
                    <strong>LR No : </strong><?= $lr_no ?><br>
                    <strong>Vehicle No : </strong><?= $vehicle_no ?><br>
                    <strong>Mode : </strong><?= $mode ?><br>
                    <strong>Driver Name : </strong><?= $driver_name ?><br>
                    <strong>Driver No : </strong><?= $driver_contno ?>
                </td> -->
                <td colspan='3'>
                    <strong>Organisation</strong><br>
                    <?= $organisation ?><br><?= $org_addrs_1 ?><br>
                    <strong>GST No : </strong><?= $org_gst ?>
                </td>
                <td colspan='4'>
                    <strong>Supplier</strong><br>
                    <?= $suppname ?><br><?= $supl_address ?><br>
                    <strong>GST No : </strong><?= $supl_gst ?>
                </td>
            </tr>
        </table>
        <table width="100%" class="table table-bordered">
            <thead>
                <tr>
                    <td colspan="11" align="center"><strong>Transaction Details</strong></td>
                </tr>
                <tr class="success">
                    <th width="5%" align="center">S/N</th>
                    <th width="15%">Particulars</th>
                    <th width="8%">HSN</th>
                    <th width="8%" class="alright">Quantity</th>
                    <th width="6%" align="center">UOM</th>
                    <th width="8%" class="alright">Rate per Quantity</th>
                    <th width="10%" class="alright">Taxable Value</th>
                    <th width="10%" class="alright">IGST</th>
                    <th width="10%" class="alright">CGST</th>
                    <th width="10%" class="alright">SGST</th>
                    <th width="10%" class="alright">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sl = 0;
                $tot_inv_val = 0;

                if ($disitemcnt > 0) {
                    $tot_taxable = 0;
                    $tot_igst = 0;
                    $tot_cgst = 0;
                    $tot_sgst = 0;
                    $tot_gst = 0;
                    while ($disitemrec = $disitmqry->fetch_assoc()) {
                        //$id=$disitemrec['id'];
                        //$creditnote_id=$disitemrec['creditnote_id'];
                        //$mat_id=$disitemrec['material_id'];
                        $model_name = $disitemrec['descp'];
                        //$model_name=$db->shownamefromidAlt("model_name","crmwtp_product_details","id=$mat_id");
                        $dispqnty = $disitemrec['qty_billed'];
                        $uom = $disitemrec['uom'];
                        $hsn = $disitemrec['hsn'];
                        $rate_per_qty = $disitemrec['rate'];
                        $igst = $disitemrec['igst'];
                        $cgst = $disitemrec['cgst'];
                        $sgst = $disitemrec['sgst'];
                        $tot_taxable += $disp_qty_amt = $disitemrec['total'];

                        $tot_igst += $igst_amnt = $disitemrec['igstamnt'];
                        $tot_cgst += $cgst_amnt = $disitemrec['cgstamnt'];
                        $tot_sgst += $sgst_amnt = $disitemrec['sgstamnt'];
                        $tot_gst += $disitemrec['gstamnt'];
                        $total = $disitemrec['totl'];

                        //$tottax=$igst_amnt+$cgst_amnt+$sgst_amnt;
                        //$total=$disp_qty_amt+$tottax;
                        $total = number_format((float)$total, 2, '.', '');
                        $tot_inv_val += $total;
                        $sl++;
                ?>
                        <tr>
                            <td><?= $sl ?></td>
                            <td><?= $model_name ?></td>
                            <td><?= $hsn ?></td>
                            <td class="alright"><?= $dispqnty ?></td>
                            <td><?= $uom ?></td>
                            <td class="alright"><?= $rate_per_qty ?></td>
                            <td class="alright"><?= $disp_qty_amt ?></td>
                            <td class="alright">
                                <?php if ($igst > 0) echo $igst_amnt . "<br>@" . (int)$igst . "%";
                                else echo $igst; ?>
                            </td>
                            <td class="alright">
                                <?php if ($cgst > 0) echo $cgst_amnt . "<br>@" . (int)$cgst . "%";
                                else echo $cgst; ?>
                            </td>
                            <td class="alright">
                                <?php if ($sgst > 0) echo $sgst_amnt . "<br>@" . (int)$sgst . "%";
                                else echo $sgst; ?>
                            </td>
                            <td class="alright"><?= $total ?></td>
                        </tr>
                    <?php
                    }
                    $tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
                    $tot_igst = number_format((float)$tot_igst, 2, '.', '');
                    $tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
                    $tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
                    //$tot_inv_val+=$billed_tcs;
                    $billed_tcs = number_format((float)$billed_tcs, 2, '.', '');
                    $tot_qnt_frmt = number_format((float)$tot_inv_val, 2, '.', '');
                    $tot_inv_val += $billed_tcs;
                    $tot_qnt_frmt2 = number_format((float)$tot_inv_val, 2, '.', '');
                    $tot_gst = number_format((float)$tot_gst, 2, '.', '');
                    ?>
                    <tr>
                        <td colspan="6" class="alright"><strong>Total</strong></td>
                        <td class="alright"><strong><?= $tot_taxable ?></strong></td>
                        <td class="alright"><strong><?= $tot_igst ?></strong></td>
                        <td class="alright"><strong><?= $tot_cgst ?></strong></td>
                        <td class="alright"><strong><?= $tot_sgst ?></strong></td>
                        <td class="alright"><strong><?= $tot_qnt_frmt ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="10" class="alright"><strong>Total Taxable</strong></td>
                        <td class="alright"><strong><?= $tot_taxable ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="10" class="alright"><strong>Total GST</strong></td>
                        <td class="alright"><strong><?= $tot_gst ?></strong></td>
                    </tr>
                    <?php if ($is_tcs > 0) { ?>
                        <tr>
                            <td colspan="10" class="alright"><strong>TCS</strong></td>
                            <td class="alright"><strong><?= $billed_tcs ?></strong></td>
                        </tr>
                    <?php } ?>
                    <tr>
                        <td colspan="10" class="alright"><strong>Total Amount</strong></td>
                        <td class="alright"><strong><?= $tot_qnt_frmt2 ?></strong></td>
                    </tr>
                <?php } else { ?>
                    <tr>
                        <td colspan="11" align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    <?php
    }
} else if (isset($_POST['action']) && $_POST['action'] == "dbn_detail") {
    $debid = $_REQUEST['debid'];
    //$dispatchid = $_REQUEST['dispatchid'];
    $creditqry = $db->getRecordsfromDatabase("*", "debitnote_supplier_list", "debitnote_id=$debid", "id DESC", "");
    $crednoteqry = $db->getRecordsfromDatabase("*", "debitnote_supplier", "id=$debid", "", "");
    $credcnt = $creditqry->num_rows;

    if ($credcnt > 0) {
        while ($crenoterec = $crednoteqry->fetch_assoc()) {
            $dispatchid = $crenoterec['invno'];
            $cust_id = $crenoterec['nm'];
            $creditnote_no = $crenoterec['did'];

            if ($creditnote_no == "") $filename = "supp_dbn_" . $dispatchid . $cust_id . ".xls";
            else $filename = $creditnote_no . ".xls";
            header("Content-Disposition: attachment; filename=$filename");
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header("Expires: 0");

            if ($creditnote_no == "") $cnno = "XXXXXXXXXXXX";
            else $cnno = $creditnote_no;

            $narration = $crenoterec['descpp'];
            $return_date = $crenoterec['ddt'];
            $to_org_id = $crenoterec['org'];
            $subtypenm = $crenoterec['hed'];
            $status = $crenoterec['status'];
            $created_by = $crenoterec['empcode'];
            $format_return_date = date("d M Y", strtotime($return_date));
            if ($status == 2) {
                $stname = "Approved";
                $ststyle = "success";
            } else if ($status == 1) {
                $stname = "! Pending";
                $ststyle = "warning";
            }

            //$do_id=$db->shownamefromidAlt("do_id","crmwtp_dispatch_details","id=$dispatchid");
            $po_no = $db->shownamefromidAlt("po_no", "fin_inv_proc_supplier", "id=$dispatchid");
            //$company_address=$db->shownamefromidAlt("company_address","crmwtp_po_details","id=$po_id");
            $compdtlqry = $db->getRecordsfromDatabase("x.supl_gst,x.supl_address,y.gst_no,y.addrs_1,y.addrs_2,y.addrs_3", "prj_po_order x, pur_address y", "x.bill_addrss_id = y.id AND x.po_no = '$po_no'", "", "");
            while ($compdtlrec = $compdtlqry->fetch_assoc()) {
                $supl_gst = $compdtlrec['supl_gst'];
                $supl_address = $compdtlrec['supl_address'];
                $org_gst = $compdtlrec['gst_no'];
                $org_addrs_1 = $compdtlrec['addrs_1'];
                //$org_addrs_2=$compdtlrec['addrs_2'];
                //$org_addrs_3=$compdtlrec['addrs_3'];
            }
            //$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");

            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            $invoice_no = $db->shownamefromidAlt("challan_no", "fin_inv_proc_supplier", "id=$dispatchid");
            $companynm = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$cust_id");
            //$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
            //$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$head_id");
        } ?>
        <style type="text/css">
            table,
            td,
            th {
                border: 1px solid black;
                border-collapse: collapse;
                padding: 5px;
                font-size: 12px;
            }

            .alright {
                text-align: right;
            }
        </style>
        <table width="100%" class="table table-bordered">
            <tr>
                <td colspan="11" align="center"><strong>Debit Note</strong></td>
            </tr>
            <tr>
                <td colspan='3'>
                    <strong>Debit Note No : </strong><?= $cnno ?><br>
                    <strong>Head : </strong><?= $subtypenm ?><br>
                    <strong>Invoice No : </strong><?= $invoice_no ?><br>
                    <strong>Return Date : </strong><?= $format_return_date ?><br>
                    <strong>Entered By : </strong><?= $fullname ?><br>
                </td>
                <td colspan='4'>
                    <strong>Organisation</strong><br>
                    <?= $organisation ?><br><?= $org_addrs_1 ?><br>
                    <strong>GST No : </strong><?= $org_gst ?>
                </td>
                <td colspan='4'>
                    <strong>Supplier</strong><br>
                    <?= $companynm ?><br><?= $supl_address ?><br>
                    <strong>GST No : </strong><?= $supl_gst ?>
                </td>

            </tr>
        </table>
        <table width="100%" class="table table-bordered">
            <thead>
                <tr>
                    <td colspan="11" align="center"><strong>Transaction Details</strong></td>
                </tr>
                <tr class="success">
                    <th width="5%" align="center">S/N</th>
                    <th width="15%" align="center">Particulars</th>
                    <th width="8%" align="center">HSN</th>
                    <th width="8%" class="alright">Quantity Returned</th>
                    <th width="6%" align="center">UOM</th>
                    <th width="8%" class="alright">Rate per Quantity</th>
                    <th width="10%" class="alright">Taxable Value</th>
                    <th width="10%" class="alright">IGST</th>
                    <th width="10%" class="alright">CGST</th>
                    <th width="10%" class="alright">SGST</th>
                    <th width="10%" class="alright">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sl = 0;
                $tot_qnt = 0;

                if ($credcnt > 0) {
                    $tot_taxable = 0;
                    $tot_igst = 0;
                    $tot_cgst = 0;
                    $tot_sgst = 0;
                    $tot_gst = 0;
                    while ($creditrec = $creditqry->fetch_assoc()) {
                        $id = $creditrec['id'];
                        $model_name = $creditrec['Particullars'];
                        $uom = $creditrec['uom'];
                        $hsn = $creditrec['hsn'];
                        $ret_qty = $creditrec['returns'];
                        $rate_per_qty = $creditrec['rt'];
                        $tot_taxable += $ret_qty_amt = $creditrec['amnt'];
                        $igst = $creditrec['igst'];
                        $cgst = $creditrec['cgst'];
                        $sgst = $creditrec['sgst'];
                        $tot_igst += $igst_amnt = $creditrec['igstamnt'];
                        $tot_cgst += $cgst_amnt = $creditrec['cgstamnt'];
                        $tot_sgst += $sgst_amnt = $creditrec['sgstamnt'];
                        $tot_gst += $creditrec['gstamnt'];
                        $total = $creditrec['totalamnt'];
                        $tot_qnt += $total;
                        $sl++;
                ?>
                        <tr>
                            <td><?= $sl ?></td>
                            <td><?= $model_name ?></td>
                            <td><?= $hsn ?></td>
                            <td class="alright"><?= $ret_qty ?></td>
                            <td><?= $uom ?></td>
                            <td class="alright"><?= $rate_per_qty ?></td>
                            <td class="alright"><?= $ret_qty_amt ?></td>
                            <td class="alright">
                                <?php if ($igst > 0) echo $igst_amnt . "<br>@" . (int)$igst . "%";
                                else echo $igst; ?>
                            </td>
                            <td class="alright">
                                <?php if ($cgst > 0) echo $cgst_amnt . "<br>@" . (int)$cgst . "%";
                                else echo $cgst; ?>
                            </td>
                            <td class="alright">
                                <?php if ($sgst > 0) echo $sgst_amnt . "<br>@" . (int)$sgst . "%";
                                else echo $sgst; ?>
                            </td>
                            <td class="alright"><?= $total ?></td>
                        </tr>
                    <?php
                    }
                    //$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
                    $tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
                    $tot_igst = number_format((float)$tot_igst, 2, '.', '');
                    $tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
                    $tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
                    $tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
                    $tot_gst = number_format((float)$tot_gst, 2, '.', '');
                    ?>
                    <tr>
                        <td colspan="6" class="alright"><strong>Total</strong></td>
                        <td class="alright"><strong><?= $tot_taxable ?></strong></td>
                        <td class="alright"><strong><?= $tot_igst ?></strong></td>
                        <td class="alright"><strong><?= $tot_cgst ?></strong></td>
                        <td class="alright"><strong><?= $tot_sgst ?></strong></td>
                        <td class="alright"><strong><?= $tot_qnt_frmt ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="10" class="alright"><strong>Total Taxable</strong></td>
                        <td class="alright"><strong><?= $tot_taxable ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="10" class="alright"><strong>Total GST</strong></td>
                        <td class="alright"><strong><?= $tot_gst ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="10" class="alright"><strong>Total Amount</strong></td>
                        <td class="alright"><strong><?= $tot_qnt_frmt ?></strong></td>
                    </tr>
                <?php } else { ?>
                    <tr>
                        <td colspan="11" align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    <?php
    }
} else if (isset($_POST['action']) && $_POST['action'] == "suppexpdtl") {
    $expid = $_REQUEST['expid'];
    $creditqry = $db->getRecordsfromDatabase("*", "exp_journal_expenditure", "journal_id=$expid", "", "");
    $crednoteqry = $db->getRecordsfromDatabase("*", "exp_journal_entry", "id=$expid", "", "");
    $credcnt = $creditqry->num_rows;

    if ($credcnt > 0) {
        while ($crenoterec = $crednoteqry->fetch_assoc()) {
            $exp_no = $crenoterec['ref_no'];
            if ($exp_no == "") $cnno = "XXXXXXXXXXXX";
            else $cnno = $exp_no;
            if ($exp_no == "") $filename = "supp_exp_" . $expid . ".xls";
            else $filename = $exp_no . ".xls";
            header("Content-Disposition: attachment; filename=$filename");
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header("Expires: 0");

            $exp_shtno = $crenoterec['shtno'];
            $exp_for_id = $crenoterec['employee_name'];
            $narration = $crenoterec['msg'];
            $return_date = $crenoterec['dt'];
            $to_org_id = $crenoterec['organisation'];
            $projectid = $crenoterec['project'];
            //$subproject=$crenoterec['subproject'];
            $status = $crenoterec['finl_aprvl'];
            $created_by = $crenoterec['entered_by'];
            $format_return_date = date("d M Y", strtotime($return_date));
            if ($status == 1) {
                $stname = "Approved";
                $ststyle = "success";
            } else if ($status == 0) {
                $stname = "! Pending";
                $ststyle = "warning";
            }

            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            $exp_for_empname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$exp_for_id");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
            $pname = $db->shownamefromidAlt("pname", "prj_project", "id=$projectid");
        } ?>
        <style type="text/css">
            table,
            td,
            th {
                border: 1px solid black;
                border-collapse: collapse;
                padding: 5px;
                font-size: 12px;
            }

            .alright {
                text-align: right;
            }
        </style>
        <table width="100%" class="table table-bordered">
            <tr>
                <td colspan="3" align="center"><strong>Expense Details</strong></td>
            </tr>
            <tr>
                <td colspan="2">
                    <strong>Reference No : </strong><?= $cnno ?><br>
                    <strong>Exp Sheet No : </strong><?= $exp_shtno ?><br>
                    <strong>Expense Date : </strong><?= $format_return_date ?><br>
                    <strong>Entered By : </strong><?= $fullname ?><br>
                </td>
                <td>
                    <strong>Organisation : </strong><?= $organisation ?><br>
                    <strong>Project : </strong><?= $pname ?><br>
                    <strong>Expense For : </strong><?= $exp_for_empname ?>
                </td>
            </tr>
        </table>
        <table width="100%" class="table table-bordered">
            <thead>
                <tr>
                    <td colspan="3" align="center"><strong>Transaction Details</strong></td>
                </tr>
                <tr class="success">
                    <th width="5%" align="center">S/N</th>
                    <th width="80%" align="center">Supplier</th>
                    <th width="15%" class="alright">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sl = 0;
                $tot_qnt = 0;

                if ($credcnt > 0) {
                    $tot_amnt = 0;
                    while ($creditrec = $creditqry->fetch_assoc()) {
                        $id = $creditrec['id'];
                        $expense_reasons = $creditrec['expense_reasons'];
                        $suppid = $creditrec['expense_reasons_subgroup'];
                        $supplier_name = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$suppid");
                        $tot_amnt += $amount = $creditrec['amount'];
                        $amount = number_format((float)$amount, 2, '.', '');
                        $sl++;
                ?>
                        <tr>
                            <td><?= $sl ?></td>
                            <td><?= $supplier_name ?></td>
                            <td class="alright"><?= $amount ?></td>
                        </tr>
                    <?php
                    }
                    //$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
                    $tot_amnt = number_format((float)$tot_amnt, 2, '.', '');
                    ?>
                    <tr>
                        <td colspan="2" class="alright"><strong>Total</strong></td>
                        <td class="alright"><strong><?= $tot_amnt ?></strong></td>
                    </tr>
                <?php } else { ?>
                    <tr>
                        <td colspan="3" align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    <?php
    }
} else if (isset($_POST['action']) && $_POST['action'] == "suppadjdtl") {
    $adjid = $_REQUEST['adjid'];
    //$dispatchid = $_REQUEST['dispatchid'];
    $creditqry = $db->getRecordsfromDatabase("*", "adjustment_entry_details", "adj_id=$adjid", "", "");
    $crednoteqry = $db->getRecordsfromDatabase("*", "adjustment_entry", "id=$adjid", "", "");
    $credcnt = $creditqry->num_rows;

    if ($credcnt > 0) {
        while ($crenoterec = $crednoteqry->fetch_assoc()) {
            $adj_no = $crenoterec['adj_no'];
            if ($adj_no == "") $cnno = "XXXXXXXXXXXX";
            else $cnno = $adj_no;
            if ($adj_no == "") $filename = "supp_adj_" . $adjid . ".xls";
            else $filename = $adj_no . ".xls";
            header("Content-Disposition: attachment; filename=$filename");
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header("Expires: 0");

            $enterby = $crenoterec['enterby'];
            $org_id = $crenoterec['org_id'];
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
            $descp = $crenoterec['descp'];
            $status = $crenoterec['status'];
            $entry_date = $crenoterec['entry_date'];
            $format_entry_date = date("d M Y", strtotime($entry_date));

            if ($status == 1) {
                $stname = "Approved";
                $ststyle = "success";
            } else if ($status == 0) {
                $stname = "! Pending";
                $ststyle = "warning";
            }
        } ?>
        <style type="text/css">
            table,
            td,
            th {
                border: 1px solid black;
                border-collapse: collapse;
                padding: 5px;
                font-size: 12px;
            }

            .alright {
                text-align: right;
            }
        </style>
        <table width="100%" class="table table-bordered">
            <tr>
                <td colspan="5" align="center"><strong>Adjustment Entry Details</strong></td>
            </tr>
            <tr>
                <td colspan="3">
                    <strong>Reference No : </strong><?= $cnno ?><br>
                    <strong>Entry Date : </strong><?= $format_entry_date ?><br>
                    <strong>Entered By : </strong><?= $enterby ?>
                </td>
                <td colspan="2">
                    <strong>Organisation : </strong><?= $organisation ?>
                </td>
            </tr>
        </table>
        <table width="100%" class="table table-bordered">
            <thead>
                <tr>
                    <td colspan="3" align="center"><strong>Transaction Details</strong></td>
                </tr>
                <tr class="success">
                    <th width="5%" align="center">S/N</th>
                    <th width="45%">Name</th>
                    <th width="30%">Head</th>
                    <th width="10%" class="alright">Debit</th>
                    <th width="10%" class="alright">Credit</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sl = 0;
                $tot_dbt = 0;
                $tot_cdt = 0;

                if ($credcnt > 0) {
                    //$tot_amnt=0;
                    while ($creditrec = $creditqry->fetch_assoc()) {
                        //$id=$creditrec['id'];
                        $inv_typ = $creditrec['inv_typ'];
                        $nm = $creditrec['nm'];
                        $tot_dbt += $dbt = $creditrec['dbt'];
                        $tot_cdt += $crdt = $creditrec['crdt'];
                        //echo"<br>inv_typ=".$inv_typ;
                        $subtypeqry = $db->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$inv_typ", "", "");
                        while ($subtyperec = $subtypeqry->fetch_assoc()) {
                            $subtypenm = $subtyperec['subtypenm'];
                            $subtypenm = ucwords(strtolower($subtypenm));
                            $lnkwith = $subtyperec['lnkwith'];
                            $col_nm = $subtyperec['col_nm'];
                        }

                        if ($col_nm != '' && $lnkwith != '') {
                            $supplier_name = $db->shownamefromidAlt($col_nm, $lnkwith, "id=$nm");
                            $supplier_name = ucwords(strtolower($supplier_name));
                        } else {
                            $supplier_name = '';
                        }


                        //$tot_amnt+=$amount=$creditrec['amount'];
                        $dbt = number_format((float)$dbt, 2, '.', '');
                        $crdt = number_format((float)$crdt, 2, '.', '');
                        $sl++;

                ?>
                        <tr>
                            <td><?= $sl ?></td>
                            <td><?= $supplier_name ?></td>
                            <td><?= $subtypenm ?></td>
                            <td class="alright"><?= $dbt ?></td>
                            <td class="alright"><?= $crdt ?></td>
                        </tr>
                    <?php
                    }
                    //$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
                    $tot_dbt = number_format((float)$tot_dbt, 2, '.', '');
                    $tot_cdt = number_format((float)$tot_cdt, 2, '.', '');
                    ?>
                    <tr>
                        <td colspan="3" class="alright"><strong>Total</strong></td>
                        <td class="alright"><strong><?= $tot_dbt ?></strong></td>
                        <td class="alright"><strong><?= $tot_cdt ?></strong></td>
                    </tr>
                <?php } else { ?>
                    <tr>
                        <td colspan="3" align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    <?php
    }
} else if (isset($_POST['action']) && $_POST['action'] == "supppmtdtl") {
    $filename = "supp_pmt_" . $pmtid . ".xls";

    header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
    header("Expires: 0");

    $pmtid = $_REQUEST['pmtid'];
    $trnscto = $db->shownamefromidAlt("trnscto", "fin_payment_entry", "id=$pmtid");

    if ($trnscto === 'Supplier') {
        $pdtlqry = $db->getRecordsfromDatabase("a.payment_mode,b.pay_rqst_id,a.orgnsn_name as OrgNmid,a.pmt_no,a.bankacc_id, b.suplrnm as SuplrNmId,b.prj_name as PrjNmid,b.subprj_nm as SprjNmid,b.ponum,b.pr_numbr, d.upload_by as upByid,d.upload_dt, c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid");
    } else if ($trnscto == 'Others') {
        $pdtlqry = $db->getRecordsfromDatabase("a.payment_mode,b.pay_rqst_id,a.orgnsn_name as OrgNmid,a.pmt_no,a.bankacc_id,b.particlr as SuplrNmId,b.prj_name as PrjNmid,b.sprj_name as SprjNmid,a.preqnum AS ponum,d.upload_by as upByid,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=1", "", "");
    } else {
        echo "In Valid reqeust...";
        exit;
    }

    $pdtcnt = $pdtlqry->num_rows;
    $DatabaseNotPresetMsgIssue = "<b class='text-danger'>Not Found</b>";
    $DataNotPesentMsg = "Not Available";

    if (!empty($pdtlqry)) {
        while ($pdtlrec = $pdtlqry->fetch_assoc()) {

            // Extract fields
            $payment_mode   = $pdtlrec['payment_mode'] ?? '';
            $pay_rqst_id    = $pdtlrec['pay_rqst_id'] ?? '';
            $OrgNmid           = $pdtlrec['OrgNmid'] ?? '';
            $SuplrNmId         = $pdtlrec['SuplrNmId'] ?? '';
            $PrjNmid           = $pdtlrec['PrjNmid'] ?? '';
            $SprjNmid          = $pdtlrec['SprjNmid'] ?? '';
            $upByid            = $pdtlrec['upByid'] ?? '';
            $ponum             = $pdtlrec['ponum'] ?? '';
            $pr_numbr          = $pdtlrec['pr_numbr'] ?? '';
            $pmt_no            = $pdtlrec['pmt_no'] ?? '';
            $upload_dt         = !empty($pdtlrec['upload_dt']) ? date('d-m-Y', strtotime($pdtlrec['upload_dt'])) : $DatabaseNotPresetMsgIssue;
            $upByidfullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$upByid") ?? $DataNotPesentMsg;
            $bankacc_id        = $pdtlrec['bankacc_id'] ?? '';
            $accnm             = $db->shownamefromidAlt("accnm", "fin_bankaccount", "id=$bankacc_id") ?? $DatabaseNotPresetMsgIssue;
            $reference         = $pdtlrec['reference'] ?? '';
            $transac_type      = $pdtlrec['transac_type'] ?? '';
            $transac_dt        = !empty($pdtlrec['transac_dt']) ? date('d-m-Y', strtotime($pdtlrec['transac_dt'])) : $DatabaseNotPresetMsgIssue;
            $transac_amt       = $pdtlrec['transac_amt'] ?? '';
            $paymentRqNo    = $pdtlrec['pr_num'] ?? '';
            $payee_name        = $pdtlrec['payee_name'] ?? '';
            $dscrptn           = $pdtlrec['dscrptn'] ?? '';

            // Names from IDs
            $organisation  = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$OrgNmid") ?? $DataNotPesentMsg;
            $supplier_name = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$SuplrNmId") ?? $DataNotPesentMsg;

            // Project and subproject names
            $projectName   = (!empty($PrjNmid) && $PrjNmid !== '0')
                ? ($db->shownamefromidAlt("pname", "prj_project", "id=$PrjNmid") ?: $DataNotPesentMsg)
                : $DatabaseNotPresetMsgIssue;

            $SubprojectName = (!empty($SprjNmid) && $SprjNmid !== '0')
                ? ($db->shownamefromidAlt("spname", "prj_subproject", "id=$SprjNmid") ?: $DataNotPesentMsg)
                : $DatabaseNotPresetMsgIssue;

            // Replace empty PO/PR numbers
            $ponum   = (!empty($ponum) && $ponum !== '0') ? $ponum : $DatabaseNotPresetMsgIssue;
            $pr_numbr = (!empty($pr_numbr) && $pr_numbr !== '0') ? $pr_numbr : $DatabaseNotPresetMsgIssue;
            if ($payment_mode == 'Online' || $payment_mode == 'online') {
                $sqlOn = mysqli_query($con, "SELECT `id`, `makerid`, `checkid`, `payment_by` FROM `fin_online_payment_details` WHERE request_number = '$preqnum' ORDER BY `fin_online_payment_details`.`id` DESC");
                $rowC = mysqli_num_rows($sqlOn);
                if ($rowC > 0) {
                    while ($fetchOn = mysqli_fetch_object($sqlOn)) {

                        $id = $fetchOn->id ? $fetchOn->id : '';  // Default to empty string if NULL
                        $makerid = $fetchOn->makerid ? $fetchOn->makerid : '<font color="red">Not Available</font>';
                        $checkid = $fetchOn->checkid ? $fetchOn->checkid : '<font color="red">Not Available</font>';
                        $payment_by = $fetchOn->payment_by ? $fetchOn->payment_by : '';
                        $payment_by = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=$payment_by");
                    }
                } else {
                    $id = '';
                    $makerid = '<font color="darkred">Request Number & data Not available</font>';
                    $checkid = '<font color="darkred">Request Number & data Not available</font>';
                    $payment_by = '<font color="darkred">Reqeust Number & data Not available</font>';
                }
                $paymentMode  = 'Online';
            } else {
                $paymentMode  = 'Manually/Offline';
            }
        }
    } ?>
    <style type="text/css">
        table,
        td,
        th {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
            font-size: 12px;
        }

        .alright {
            text-align: right;
        }
    </style>
    <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
        <tr class="bg-dark">
            <td colspan="2"><strong>Payment Assignment Details</strong></td>
        </tr>
        <tr>
            <td>
                <strong>Payment Ref : </strong><?php echo $pmt_no; ?><br>
                <?php
                if ($payment_mode == 'Online' || $payment_mode == 'online') { ?>
                    <strong>Maker ID : </strong><?php echo $makerid; ?><br>
                    <strong>Checker ID : </strong><?php echo $checkid; ?><br>
                    <strong>Payment By : </strong><?php echo $payment_by; ?><br>
                <?php
                } else { ?>
                    <strong>Statement Uploaded On : </strong><?php echo $upload_dt; ?><br>
                    <strong>Statement Uploaded By : </strong><?php echo $upByidfullname; ?><br>
                <?php
                }
                ?>
                <strong>Bank Name : </strong><?php echo $accnm; ?><br>
                <strong>Reference : </strong><?php echo $reference; ?><br>
                <strong>Transaction Type : </strong><?php echo $transac_type; ?><br>
                <strong>Transaction Date : </strong><?php echo $transac_dt; ?><br>
                <strong>Transaction Amount : </strong><?php echo $transac_amt; ?><br>

            </td>
            <td>
                <strong>Payment Requst No : </strong><?php echo $paymentRqNo; ?><br>
                <strong>Organisation : </strong><?php echo $organisation; ?><br>
                <strong>Supplier Name : </strong><?php echo $supplier_name; ?><br>
                <strong>Project : </strong><?php echo $projectName; ?><br>
                <strong>Sub Project : </strong><?php echo $SubprojectName; ?><br>
                <?php
                if ($trnscto == 'Supplier') { ?>
                    <strong>PO Number : </strong><?php echo $ponum; ?><br>
                    <strong>PR Number : </strong><?php echo $pr_numbr; ?><br>
                <?php } ?>

                <strong>Payee Name : </strong><?php echo $payee_name; ?><br>
                <strong>Description : </strong><?php echo $dscrptn; ?><br>
            </td>
        </tr>
    </table>
    <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
        <tr class="bg-success">
            <td colspan="2"><strong>Payment Request Details</strong></td>
        </tr>
        <?php
        if ($trnscto === 'Others') {
            if (!empty($paymentRqNo) || !empty($pay_rqst_id)) {
                $query = "SELECT a.payreq_id, a.oreqnum, a.othrhead, a.prjid, a.subprj_id, a.prtclr, a.reqst_amt, b.organisation_id, b.payreq_dt, b.payreq_status FROM fin_payment_request_others a INNER JOIN fin_all_pay_request b ON a.payreq_id = b.pay_request_id WHERE (a.oreqnum = '$paymentRqNo' OR a.payreq_id = '$pay_rqst_id') AND b.payreq_status = '1' ";
                $sqlgetr = mysqli_query($con, $query);

                if ($sqlgetr && mysqli_num_rows($sqlgetr) > 0) {
                    while ($fetchData = mysqli_fetch_assoc($sqlgetr)) {
                        $pay_request_id   = $fetchData['payreq_id'];
                        $organisation_id  = $fetchData['organisation_id'];
                        $pr_num1          = $fetchData['oreqnum'];
                        $payreq_dt1       = !empty($fetchData['payreq_dt']) ? date('d-m-Y', strtotime($fetchData['payreq_dt'])) : '<font color="red">Not Available</font>';
                        $payreq_status    = $fetchData['payreq_status'];
                        $payreq_amt       = $fetchData['reqst_amt'];
                        $prjnm            = $fetchData['prjid'];
                        $subprjid         = $fetchData['subprj_id'];
                        $othrhead         = $fetchData['othrhead'];
                        $prtclr           = $fetchData['prtclr'];

                        // Organisation
                        $orgName = (!empty($organisation_id) && $organisation_id != '0')    ? $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$organisation_id")    : '<font color="red">Not Available</font>';

                        // Project
                        $prjNm = (!empty($prjnm) && $prjnm != '0')    ? $db->shownamefromidAlt('pname', 'prj_project', "id=$prjnm")    : '<font color="red">Not Available</font>';

                        // Sub-project (fixed table name)
                        $spjName = (!empty($subprjid) && $subprjid != '0')    ? $db->shownamefromidAlt('spname', 'prj_subproject', "id=$subprjid")    : '<font color="red">Not Available</font>';

                        // Head Group & Category Name
                        if (!empty($prtclr) && $prtclr != '0' && !empty($othrhead) && $othrhead != '0') {
                            $HeadGropup = $db->shownamefromidAlt('subtypenm', 'fin_grouping_subtype', "lnkwith !='Indivisual' AND lnkwith !='' AND id='$othrhead'");

                            $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$othrhead'");

                            if ($sql && mysqli_num_rows($sql) > 0) {
                                $res = mysqli_fetch_object($sql);
                                $lnkwith = $res->lnkwith;
                                $col_nm  = $res->col_nm;

                                if (!empty($col_nm) && ($lnkwith != 'Individual' || $lnkwith != '')) {
                                    $allowedHeads = [1, 2, 3, 10, 38, 65, 66, 67, 78];
                                    $where = in_array($othrhead, $allowedHeads) ? "" : " AND group_subtype='$othrhead' ";

                                    $qury = mysqli_query($con, "SELECT `id`, `$col_nm` FROM `$lnkwith` WHERE id ='$prtclr' $where");

                                    $HeadName = ($qury && mysqli_num_rows($qury) > 0)
                                        ? mysqli_fetch_object($qury)->$col_nm
                                        : '<font color="red">Not Available</font>';
                                } else {
                                    $HeadName = '<font color="red">Not Available</font>';
                                }
                            } else {
                                $HeadName = 'Invalid Other Head';
                            }
                        } else {
                            $HeadGropup = '<font color="red">Not Available</font>';
                            $HeadName   = '<font color="red">Not Available</font>';
                        } ?>
                        <tr style="background-color: #eaefe8c4;">
                            <td>
                                <strong>Request Number:</strong> <?php echo $pr_num1; ?><br>
                                <strong>Request Date:</strong> <?php echo $payreq_dt1; ?><br>
                                <strong>Organisation:</strong> <?php echo $orgName; ?><br>
                                <strong>Project:</strong> <?php echo $prjNm; ?><br>
                                <strong>Sub-project:</strong> <?php echo $spjName; ?><br>
                            </td>
                            <td>
                                <strong>Head Group Name:</strong> <?php echo $HeadGropup; ?><br>
                                <strong>Category Name:</strong> <?php echo $HeadName; ?><br>
                                <strong>Request Amount:</strong> <?php echo $payreq_amt; ?><br>
                                <strong class="text-primary">Request Status:</strong>
                                <?php
                                $statusLabels = [
                                    '1' => 'Approved',
                                    '0' => 'Pending',
                                    '2' => 'Pending',
                                    '3' => 'Rechecked',
                                    '4' => 'Hold',
                                    '6' => 'Rejected'
                                ];
                                echo $statusLabels[$payreq_status] ?? 'Unknown';
                                ?><br>
                            </td>
                        </tr>
                    <?php
                    }
                } else {
                    echo "<tr style='background-color: #ffb4a7c4;'><td colspan='2' class='text-center'>Request Details Not Available</td></tr>";
                }
            } else {
                echo "<tr style='background-color: #ffb4a7c4;'><td colspan='2' class='text-center text-danger'>This Payment Assignment did without a Request Number Or Request Number Not Available</td></tr>";
            }
        } else if ($trnscto === 'Supplier') {
            if (!empty($paymentRqNo) || !empty($pay_rqst_id)) {
                $query = "SELECT s.supplier_name,a.id as allpayid,a.pay_request_id, a.organisation_id, a.pr_num,a.payreq_dt, a.payreq_amt, b.splrnm, b.po_num, c.prnum, b.prjctnm, b.sprjctnm, x.pname, y.spname,z.organisation, f.fullname, a.payreq_status FROM fin_all_pay_request a INNER JOIN fin_payment_request_supplier b ON (a.pay_request_id = b.payreq_id) INNER JOIN fin_payment_request_supplier_pr c ON (a.pay_request_id = c.payreq_id) LEFT JOIN prj_project x ON (b.prjctnm = x.id) LEFT JOIN prj_subproject y ON (b.sprjctnm = y.id) LEFT JOIN prj_organisation z ON (a.organisation_id = z.id) LEFT JOIN prj_supplier s ON (b.splrnm = s.id) LEFT JOIN mstr_emp f ON (a.payreq_by_id = f.id) WHERE (a.pr_num = '$paymentRqNo' OR a.pay_request_id = '$pay_rqst_id') AND a.payreq_status = '1' GROUP BY a.pay_request_id";
                $sqlgetr = mysqli_query($con, $query);

                if ($sqlgetr && mysqli_num_rows($sqlgetr) > 0) {
                    while ($fetchData = mysqli_fetch_assoc($sqlgetr)) {
                        $supplier_name = $fetchData['supplier_name'];
                        $pr_num = $fetchData['pr_num'];
                        $payreq_dt =  date('d-m-Y', strtotime($fetchData['payreq_dt']));
                        $payreq_amt = $fetchData['payreq_amt'];
                        $po_num = $fetchData['po_num'];
                        $prnum = $fetchData['prnum'];
                        $pname = $fetchData['pname'];
                        $spname = $fetchData['spname'];
                        $reqeustBynm = $fetchData['fullname'];
                        $payreq_status = $fetchData['payreq_status'];
                        $organisation = $fetchData['organisation']; ?>
                        <tr style="background-color: #eaefe8c4;">
                            <td>
                                <strong>Request Number:</strong> <?php echo $pr_num; ?><br>
                                <strong>Request Date:</strong> <?php echo $payreq_dt; ?><br>
                                <strong>Reqeust By:</strong> <?php echo $reqeustBynm; ?><br>
                                <strong>Supplier Name:</strong> <?php echo $supplier_name; ?><br>
                                <strong>Organisation:</strong> <?php echo $organisation; ?><br>
                                <strong>Project:</strong> <?php echo $pname; ?><br>
                                <strong>Sub-project:</strong> <?php echo $spname; ?><br>
                            </td>
                            <td>
                                <strong>PO Number:</strong> <?php echo $po_num; ?><br>
                                <strong>PR Number:</strong> <?php echo $prnum; ?><br>
                                <strong>Total Request Amount:</strong> <?php echo $payreq_amt; ?><br>
                                <strong class="text-primary">Request Status:</strong>
                                <?php
                                $statusLabels = [
                                    '1' => 'Approved',
                                    '0' => 'Pending',
                                    '2' => 'Pending',
                                    '3' => 'Rechecked',
                                    '4' => 'Hold',
                                    '6' => 'Rejected'
                                ];
                                echo $statusLabels[$payreq_status] ?? 'In-valid';
                                ?><br>
                            </td>
                        </tr>
            <?php
                    }
                } else {
                    echo "<tr style='background-color: #ffb4a7c4;'><td colspan='2' class='text-center'>Request Details Not Available</td></tr>";
                }
            } else {
                echo "<tr style='background-color: #ffb4a7c4;'><td colspan='2' class='text-center text-danger'>This Payment Assignment did without a Request Number Or Request Number Not Available</td></tr>";
            }
            ?>

        <?php } else {
            echo "<tr style='background-color: #ffb4a7c4;'><td colspan='2' class='text-center text-danger'>In valid request/td></tr>";
        } ?>
    </table>
    <?
} else if (isset($_POST['action']) && $_POST['action'] == "epfesipmtdtl") {
    $pmtid = $_REQUEST['pmtid'];
    $type = $_REQUEST['type'];
    $pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,a.preqnum AS ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=$type", "", "");
    $pdtcnt = $pdtlqry->num_rows;
    if ($pdtcnt > 0) {
        $filename = "supp_pmt_" . time() . ".xls";
        header("Content-Disposition: attachment; filename=$filename");
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header("Expires: 0");
        while ($pdtlrec = $pdtlqry->fetch_assoc()) {
            $orgnsn_name = $pdtlrec['orgnsn_name'];
            $bankacc_id = $pdtlrec['bankacc_id'];
            //$suplrnm=$pdtlrec['suplrnm'];
            $ponum = $pdtlrec['ponum'];
            $upload_by = $pdtlrec['upload_by'];
            $upload_dt = $pdtlrec['upload_dt'];
            $pr_num = $pdtlrec['pr_num'];
            $account_num = $pdtlrec['account_num'];
            $transac_type = $pdtlrec['transac_type'];
            $transac_amt = $pdtlrec['transac_amt'];
            $transac_dt = $pdtlrec['transac_dt'];
            $payee_name = $pdtlrec['payee_name'];
            $reference = $pdtlrec['pmt_no'];
            $dscrptn = $pdtlrec['dscrptn'];
            $transac_dt = date("d-m-Y", strtotime($transac_dt));
            $upload_dt = date("d-m-Y", strtotime($upload_dt));

            $accnm = $db->shownamefromidAlt("accnm", "fin_bankaccount", "id=$bankacc_id");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgnsn_name");
            $subtypenm = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$type");
            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$upload_by");
        }
    ?>
        <style type="text/css">
            table,
            td,
            th {
                border: 1px solid black;
                border-collapse: collapse;
                padding: 5px;
                font-size: 12px;
            }

            .alright {
                text-align: right;
            }
        </style>
        <table width="60%" class="table table-bordered">
            <tr>
                <td colspan="2" align="center"><strong>Payment Details</strong></td>
            </tr>
            <tr>
                <td>
                    <strong>Reference No : </strong><?= $reference ?><br>
                    <strong>Head : </strong><?= $subtypenm ?><br>
                    <strong>Transaction Type : </strong><?= $transac_type ?><br>
                    <strong>Transaction Amount : </strong><?= $transac_amt ?><br>
                    <strong>Transaction Date : </strong><?= $transac_dt ?><br>
                    <strong>Description : </strong><?= $dscrptn ?><br>
                </td>
                <td>
                    <strong>Organisation : </strong><?= $organisation ?><br>
                    <strong>Payee Name : </strong><?= $payee_name ?><br>
                    <strong>Bank Name : </strong><?= $accnm ?><br>
                    <strong>Account No : </strong><?= $account_num ?><br>
                    <strong>Statement Uploaded On : </strong><?= $upload_dt ?><br>
                    <strong>Statement Uploaded By : </strong><?= $fullname ?><br>
                </td>
            </tr>
        </table>
    <?php
    }
} else if (isset($_POST['action']) && $_POST['action'] == "pmtdtl") {
    $pmtid = $_REQUEST['pmtid'];
    $trnscto = $db->shownamefromidAlt("trnscto", "fin_payment_entry", "id=$pmtid");
    if ($trnscto == 'Others') {
        $pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS suplrnm,a.preqnum AS ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=11", "", "");
    } else if ($trnscto == 'Collection') {
        $pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.clientnm AS suplrnm,a.preqnum AS ponum, d.upload_by, d.upload_dt, c.pr_num, c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.debtor_typ=11", "", "");
    }
    //$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.suplrnm,b.ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");
    //$crednoteqry=$db->getRecordsfromDatabase("*","fin_payment_entry","id=$pmtid","","");
    $pdtcnt = $pdtlqry->num_rows;
    if ($pdtcnt > 0) {
        $filename = "debtr_pmt_" . $pmtid . ".xls";
        header("Content-Disposition: attachment; filename=$filename");
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header("Expires: 0");
        while ($pdtlrec = $pdtlqry->fetch_assoc()) {
            $orgnsn_name = $pdtlrec['orgnsn_name'];
            $bankacc_id = $pdtlrec['bankacc_id'];
            $suplrnm = $pdtlrec['suplrnm'];
            $ponum = $pdtlrec['ponum'];
            $upload_by = $pdtlrec['upload_by'];
            $upload_dt = $pdtlrec['upload_dt'];
            $pr_num = $pdtlrec['pr_num'];
            $account_num = $pdtlrec['account_num'];
            $transac_type = $pdtlrec['transac_type'];
            $transac_amt = $pdtlrec['transac_amt'];
            $transac_dt = $pdtlrec['transac_dt'];
            $payee_name = $pdtlrec['payee_name'];
            $reference = $pdtlrec['pmt_no'];
            $dscrptn = $pdtlrec['dscrptn'];
            $transac_dt = date("d-m-Y", strtotime($transac_dt));
            $upload_dt = date("d-m-Y", strtotime($upload_dt));

            $accnm = $db->shownamefromidAlt("accnm", "fin_bankaccount", "id=$bankacc_id");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgnsn_name");
            $supplier_name = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$suplrnm");
            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$upload_by");
        }
    ?>
        <style type="text/css">
            table,
            td,
            th {
                border: 1px solid black;
                border-collapse: collapse;
                padding: 5px;
                font-size: 12px;
            }

            .alright {
                text-align: right;
            }
        </style>
        <table width="60%" class="table table-bordered">
            <tr>
                <td colspan="2" align="center"><strong>Payment Details</strong></td>
            </tr>
            <tr>
                <td>
                    <strong>Reference No : </strong><?= $reference ?><br>
                    <strong>PO No : </strong><?= $ponum ?><br>
                    <strong>PR No : </strong><?= $pr_num ?><br>
                    <strong>Transaction Type : </strong><?= $transac_type ?><br>
                    <strong>Transaction Amount : </strong><?= $transac_amt ?><br>
                    <strong>Transaction Date : </strong><?= $transac_dt ?><br>
                    <strong>Description : </strong><?= $dscrptn ?><br>
                </td>
                <td>
                    <strong>Organisation : </strong><?= $organisation ?><br>
                    <strong>Supplier Name : </strong><?= $supplier_name ?><br>
                    <strong>Payee Name : </strong><?= $payee_name ?><br>
                    <strong>Bank Name : </strong><?= $accnm ?><br>
                    <strong>Account No : </strong><?= $account_num ?><br>
                    <strong>Statement Uploaded On : </strong><?= $upload_dt ?><br>
                    <strong>Statement Uploaded By : </strong><?= $fullname ?><br>
                </td>
            </tr>
        </table>
    <?php
    }
} else if (isset($_POST['action']) && $_POST['action'] == "userledgstmt") {
    $usrtype = $_REQUEST['us_type'];
    $orgns = $_REQUEST['organisation_id'];
    $from_date = $_REQUEST['frm_date'];
    //$fdts=date("Y-m-d",strtotime($fdts));
    $to_date = $_REQUEST['t_date'];
    //$tdts=date("Y-m-d",strtotime($tdts));
    $cust_id = $_REQUEST['c_id'];

    $ttopColspan = 8;
    $theadColspan = 4;
    $tfootColspan = 5;

    if ($usrtype == 1) {
        $user_type_name = "Supplier";
        $user_address = $db->shownamefromidAlt("supplier_address", "prj_supplier", "id=$cust_id");
        $en_ledgdtls = $db->getSupplierLedgerstatement($from_date, $to_date, $orgns, $cust_id);
    } else if ($usrtype == 2) {
        $user_type_name = "Vendor";
        $user_address = $db->shownamefromidAlt("vendor_address", "prj_vendor", "id=$cust_id");
        $en_ledgdtls = $db->getVendorLedgerstatement($from_date, $to_date, $orgns, $cust_id);
        $ttopColspan = 5;
        $theadColspan = 10;
        $tfootColspan = 7;
    } else if ($usrtype == 3) {
        $user_type_name = "Transporter";
        $user_address = $db->shownamefromidAlt("transport_address", "prj_transport", "id=$cust_id");
        $en_ledgdtls = $db->getTrnsprtrLedgerstatement($from_date, $to_date, $orgns, $cust_id);
    } else if ($usrtype == 4) {
        $user_type_name = "Employee";
        $user_address = $db->shownamefromidAlt("addr", "mstr_emp", "id=$cust_id");
        $en_ledgdtls = $db->getEmpLedgerstatement($from_date, $to_date, $orgns, $cust_id);
    } else if ($usrtype == 11) $user_type_name = "Customer";

    //==============use function=========
    //$en_ledgdtls=$db->getTrnsprtrLedgerstatement($from_date,$to_date,$orgns,$cust_id);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $fromdate = $ledgdtls['fromdate'];
    $todate = $ledgdtls['todate'];
    $organisation = $ledgdtls['organisation'];
    $companynm = $ledgdtls['companynm'];
    $companynm = ucwords(strtolower($companynm));
    $ob = $ledgdtls['ob'];
    if (isset($ledgdtls['filter_ledg_array'])) {
        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    }
    //==============use function=========

    $filename = $user_type_name . "_ledger" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    ?>
    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
        <thead>
            <tr>
                <td colspan='<?php echo $ttopColspan; ?>' align='center'><strong><?= $user_type_name ?> Ledger</strong></td>
            </tr>
            <tr>
                <td colspan='<?php echo $theadColspan; ?>'>
                    <strong><?= $user_type_name ?> Details : </strong><br><?= $companynm ?><br><?= $user_address ?>
                </td>
                <td colspan='<?php echo $theadColspan; ?>'>
                    <strong>Organisation : </strong><?= $organisation ?><br>
                    <strong>Period : </strong><?= $fromdate ?> to <?= $todate ?><br>
                    <?php if (isset($ob)) { ?><strong>Opening Balance : </strong>&#8377;<?= $ob ?><?php } ?>
                </td>
            </tr>
            <tr class="info">
                <th style="text-align: center;">S/N</th>
                <th style="text-align: center;">Type</th>
                <th style="text-align: center;">Date</th>
                <th style="text-align: left;">Reference</th>
                <?php if ($usrtype == 2) {
                    echo "<th class='addrs'>Pay. Request No.</th><th class='addrs'>JO Number</th>";
                } ?>
                <th style="text-align: left;">Particulars</th>
                <?php if ($usrtype == 4) {
                    echo "<th class='text-align:center'>Final Approver</th>";
                    echo "<th class='text-align:center'>Final Approval Date</th>";
                } ?>
                <th style="text-align: right;">Dr.</th>
                <th style="text-align: right;">Cr.</th>
                <th style="text-align: right;">Balance</th>
            </tr>
        </thead>
        <tbody>
            <?php

            if (count($filter_ledg_array) > 0) {
                $sl = 0;
                $all_dr = 0;
                $all_cr = 0;
                $all_bal = 0;
                foreach ($filter_ledg_array as $key => $custrec) {
                    $type = $custrec['type'];
                    $id = $custrec['id'];
                    $invoice_no = $custrec['invoice_no'];
                    $JoId = $custrec['JoId'];

                    if($usrtype == '4'){
                        $DateAndApprovers = [];
                        if ($type == '1' || $type == '2') {
                            $DateAndApprovers = $db->getApproverAndApprovalDt('exp_journal_entry', $id);

                        } elseif ($type == '5') {
                            $DateAndApprovers = $db->getApproverAndApprovalDt('adjustment_entry', $id);

                        } elseif ($type == '6') {
                            $DateAndApprovers = $db->getApproverAndApprovalDt('fin_payment_entry', $id);
                        }

                        if (!empty($DateAndApprovers) && isset($DateAndApprovers[0], $DateAndApprovers[1])) {
                            $finalAppDt    = date('d-m-Y h:i:s a',strtotime($DateAndApprovers[0])); // approval date
                            $finalApprover = $DateAndApprovers[1]; // approver name
                        } else {
                            $finalAppDt    = '--';
                            $finalApprover = '--';
                        }
                    }
                    if ($usrtype == 2) {
                        if ($custrec['PmtReqNo'] != '') {
                            $PmtReqNo = $custrec['PmtReqNo'];
                        } else {
                            $PmtReqNo = '<font color="red">Not Available</font>';
                        }

                        if ($JoId != '000') {
                            if ($JoId != '' && $JoId != 00) {
                                $JobOrderNo = $db->shownamefromidAlt('jon', 'prj_joborder_req', "id='$JoId'");
                                $JobOrderNo = 'JO - ' . $JobOrderNo;
                            } else {
                                $JobOrderNo = '<font color="red">Not Available</font>';
                            }
                        } else if ($JoId == '000') {
                            $JobOrderNo = 'Not Used'; // This for when Jo number is not used in that section.
                        }
                    }

                    if ($type == 1) {
                        $ttypename = "Bill";
                        $particular_name = $invoice_no;
                        $reference = '';
                    } else if ($type == 2) {
                        $reference = $custrec['particular_name'];
                        $particular_name = $invoice_no;
                        $dn_type = $custrec['invtype'];
                        if ($dn_type == 1) $dbtpe = "Quantity Return";
                        else if ($dn_type == 2) $dbtpe = "Rate difference";
                        else if ($dn_type == 3) $dbtpe = "Cash Discount";
                        $ttypename = "Debit Note (" . $dbtpe . ")";
                    } else if ($type == 3) {
                        $ttypename = "Expense";
                        $particular_name = $custrec['particular_name'];
                        $reference = $invoice_no;
                    } else if ($type == 4) {
                        $ttypename = "Bill Tds";
                        $particular_name = $custrec['particulars'];
                        $reference = $invoice_no;
                    } else if ($type == 5) {
                        $ttypename = "Adj. Entry";
                        $particular_name = $custrec['particular_name'];
                        $reference = $invoice_no;
                    } else if ($type == 6) {
                        $ttypename = "Payment";
                        $particular_name = $custrec['particular_name'];
                        $reference = $invoice_no;
                    } else {
                        $particular_name = $invoice_no;
                        $reference = '';
                    }
                    $all_dr += $dr = $custrec['dr'];
                    if ($dr == "") $dr = '0.00';
                    $all_cr += $cr = $custrec['cr'];
                    if ($cr == "") $cr = '0.00';
                    $all_bal += $bal = $custrec['bal'];
                    $bal = number_format((float)$bal, 2, '.', '');

                    $createddate = $custrec['createddate'];
                    $createddate = date("d/m/Y", strtotime($createddate));
                    $sl++; ?>

                    <tr>
                        <td align="center"><?= $sl ?></td>
                        <td align="center"><?= $ttypename ?></td>
                        <td align="center"><?= $createddate ?></td>
                        <td align="left"><?= $reference ?></td>
                        <?php
                        if ($usrtype == 2) {
                            echo "<td align='center'>";
                            if ($type == 6) {
                                echo $PmtReqNo;
                            }
                            echo "</td>";
                            echo "<td align='center'> $JobOrderNo</td>";
                        } ?>
                        <td align="left"><?= $particular_name ?></td>
                        <?php if ($usrtype == 4) {
                            echo "<th class='text-align:center'>$finalApprover</th>";
                            echo "<th class='text-align:center'>$finalAppDt</th>";
                        } ?>
                        <td align="right"><?= $dr ?></td>
                        <td align="right"><?= $cr ?></td>
                        <td align="right"><?= $bal ?></td>
                    </tr>
                <?php
                }
                $all_dr = number_format((float)$all_dr, 2, '.', '');
                $all_cr = number_format((float)$all_cr, 2, '.', '');
                $all_bal = number_format((float)$all_bal, 2, '.', '');
                ?>
                <tr>
                    <td align="right" colspan="<?php echo $tfootColspan; ?>"><strong>TOTAL</strong></td>
                    <td align="right"><?= $all_dr ?></td>
                    <td align="right"><?= $all_cr ?></td>
                    <td align="right"><?= $bal ?></td>
                </tr>
            <?php } else { ?>
                <tr>
                    <td colspan="<?php echo $tfootColspan; ?>" align="center"><strong style="color:red;">! No Transactions</strong></td>
                    <td align="right">0.00</td>
                    <td align="right">0.00</td>
                    <td align="right"><?= $ob ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php
} else if (isset($_POST['action']) && $_POST['action'] == "tdslist4ledger") {
    $usrtype = $_REQUEST['us_type'];
    $orgns = $_REQUEST['organisation_id'];
    $fdts = $_REQUEST['frm_date'];
    $tdts = $_REQUEST['t_date'];
    $cust_id = $_REQUEST['c_id'];
    $fmdate = date("d-m-Y", strtotime($fdts));
    $todate = date("d-m-Y", strtotime($tdts));
    $orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
    if ($cust_id != "") $custstmt = "AND vendornm=$cust_id";
    else $custstmt = "";

    $custqry = $db->getRecordsfromDatabase("id,vendor_name,cstmrtype,tin_no,vendor_contact,vendor_pan", "prj_vendor", "id IN(SELECT vendornm FROM fin_voucher WHERE status=3 AND org=$orgns AND is_tds=1 $custstmt)", "vendor_name ASC", "");
    $credcnt = $custqry->num_rows;

    $filename = "tds_payable_fr_" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
?>
    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
        <thead>
            <tr>
                <td colspan='5' align='center'><strong>TDS Payable Finance Report</strong></td>
            </tr>
            <tr>
                <td colspan='3'>
                    <strong>Period : </strong><?= $fmdate ?> to <?= $todate ?>
                </td>
                <td colspan='2'>
                    <strong>Organisation : </strong><?= $orgnname ?>
                </td>
            </tr>
            <tr class="info">
                <th>S/N</th>
                <th>Vendor Name</th>
                <th>PAN No</th>
                <th>Section</th>
                <th style="text-align: right;width:10%;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($credcnt > 0) {
                $sl = 0;
                $all_tot_tds_amount = 0;
                while ($custrec = $custqry->fetch_assoc()) {
                    $id = $custrec['id'];
                    $vendor_name = $custrec['vendor_name'];
                    $vendor_name = ucwords(strtolower($vendor_name));
                    $vendor_pan = $custrec['vendor_pan'];

                    $en_ledgdtls = $db->getTDSVendLdgrStmt($fdts, $tdts, $orgns, $id);
                    $ledgdtls = json_decode($en_ledgdtls, true);
                    $filter_ledg_array = $ledgdtls['filter_ledg_array'][$id];
                    $cntsec = count($filter_ledg_array);
                    //echo'<pre>';print_r($filter_ledg_array);echo"</pre>";         
                    $sl++;
                    $ssl = 0;
                    foreach ($filter_ledg_array as $tdshdid => $invcsed) {
                        $sec_tds_amount = 0;
                        $netsec_tds_amount = 0;
                        foreach ($invcsed as $key => $invcs) {
                            $netsec_tds_amount += $sec_tds_amount = $invcs['tdsamnt'];
                            $all_tot_tds_amount += $sec_tds_amount;
                            $subtypenm = $invcs['subtypenm'];
                            $netsec_tds_amount = number_format((float)$netsec_tds_amount, 2, '.', '');
                        }
            ?>
                        <tr>
                            <?php if ($ssl == 0) { ?>
                                <td rowspan="<?= $cntsec ?>"><?= $sl ?></td>
                                <td rowspan="<?= $cntsec ?>"><?= $vendor_name ?></td>
                                <td rowspan="<?= $cntsec ?>"><?= $vendor_pan ?></td>
                            <?php } ?>
                            <td><?= $subtypenm ?></td>
                            <td align="right"><strong><?= $netsec_tds_amount ?></strong></td>
                        </tr>
                    <?php
                        $ssl++;
                    }
                }
                $all_tot_tds_amount = number_format((float)$all_tot_tds_amount, 2, '.', '');

                if ($cntsec > 0) { ?>
                    <tr>
                        <td colspan="4" align="right"><strong>TOTAL</strong></td>
                        <td align="right"><strong><?= $all_tot_tds_amount ?></strong></td>
                    </tr>
                <?php } else { ?>
                    <tr>
                        <td colspan="5" align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
            <?php }
            } ?>
        </tbody>
    </table>
<?php
} else if (isset($_POST['action']) && $_POST['action'] == "tdsreclist4ledger") {
    $usrtype = $_REQUEST['us_type'];
    $orgns = $_REQUEST['organisation_id'];
    $fdts = $_REQUEST['frm_date'];
    $tdts = $_REQUEST['t_date'];
    $cust_id = $_REQUEST['c_id'];
    $fmdate = date("d-m-Y", strtotime($fdts));
    $todate = date("d-m-Y", strtotime($tdts));
    $companynm = $db->shownamefromidAlt("companynm", "fin_customers", "id=$custid");
    $orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");

    if ($custid != "") $custstmt = "AND companynm='$companynm'";
    else $custstmt = "";

    $custqry = $db->getRecordsfromDatabase("id,companynm,cstmrtype,gstin,pan", "fin_customers", "companynm IN(SELECT a.client_name FROM prj_billprint a
    LEFT JOIN coll_collection b ON a.id=b.bill_id
    LEFT JOIN coll_cllt_deduction c ON c.unique_id=b.unique_id
    WHERE c.collt_deduction=59 AND a.approve_status = '7' AND a.orgn=$orgns) $custstmt", "companynm ASC", "");
    $credcnt = $custqry->num_rows;

    $filename = "tds_receivable_fr_" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
?>
    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
        <thead>
            <tr>
                <td colspan='5' align='center'><strong>TDS Receivable Finance Report</strong></td>
            </tr>
            <tr>
                <td colspan='3'>
                    <strong>Period : </strong><?= $fmdate ?> to <?= $todate ?>
                </td>
                <td colspan='2'>
                    <strong>Organisation : </strong><?= $orgnname ?>
                </td>
            </tr>
            <tr class="info">
                <th>S/N</th>
                <th>Customer Name</th>
                <th>PAN No</th>
                <th>Section</th>
                <th style="text-align: right;width:10%;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($credcnt > 0) {
                $sl = 0;
                $all_tot_tds_amount = 0;
                while ($custrec = $custqry->fetch_assoc()) {
                    $id = $custrec['id'];
                    $gstin = $custrec['gstin'];
                    $companynm = $custrec['companynm'];
                    $companynm = ucwords(strtolower($companynm));
                    $pan = $custrec['pan'];

                    $en_ledgdtls = $db->getTDSColLdgrStmt($fdts, $tdts, $orgns, $id);
                    $ledgdtls = json_decode($en_ledgdtls, true);
                    $filter_ledg_array = $ledgdtls['filter_ledg_array'][$id];
                    $cntsec = count($filter_ledg_array);
                    $sl++;
                    $ssl = 0;
                    foreach ($filter_ledg_array as $tdshdid => $invcsed) {
                        $sec_tds_amount = 0;
                        $netsec_tds_amount = 0;
                        foreach ($invcsed as $key => $invcs) {
                            $netsec_tds_amount += $sec_tds_amount = $invcs['tdsamnt'];
                            $all_tot_tds_amount += $sec_tds_amount;
                            $subtypenm = $invcs['subtypenm'];
                            $netsec_tds_amount = number_format((float)$netsec_tds_amount, 2, '.', '');
                        }
            ?>
                        <tr>
                            <?php if ($ssl == 0) { ?>
                                <td rowspan="<?= $cntsec ?>"><?= $sl ?></td>
                                <td rowspan="<?= $cntsec ?>"><?= $companynm ?></td>
                                <td rowspan="<?= $cntsec ?>"><?= $pan ?></td>
                            <?php } ?>
                            <td><?= $subtypenm ?></td>
                            <td align="right"><strong><?= $netsec_tds_amount ?></strong></td>
                        </tr>
                    <?php
                        $ssl++;
                    }
                }
                $all_tot_tds_amount = number_format((float)$all_tot_tds_amount, 2, '.', '');

                if ($cntsec > 0) { ?>
                    <tr>
                        <td colspan="4" align="right"><strong>TOTAL</strong></td>
                        <td align="right"><strong><?= $all_tot_tds_amount ?></strong></td>
                    </tr>
                <?php } else { ?>
                    <tr>
                        <td colspan="5" align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
            <?php }
            } ?>
        </tbody>
    </table>
<?php
} else if (isset($_POST['action']) && $_POST['action'] == "tdssallist4ledger") {
    $usrtype = $_REQUEST['us_type'];
    $orgns = $_REQUEST['organisation_id'];
    $fdts = $_REQUEST['frm_date'];
    $tdts = $_REQUEST['t_date'];
    $cust_id = $_REQUEST['c_id'];
    $fmdate = date("d-m-Y", strtotime($fdts));
    $todate = date("d-m-Y", strtotime($tdts));
    $companynm = $db->shownamefromidAlt("companynm", "fin_customers", "id=$custid");
    $orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");

    if ($custid != "") $custstmt = "AND a.id='$custid'";
    else $custstmt = "";

    $custqry = $db->getRecordsfromDatabase("a.id,a.fullname AS companynm,b.statutory_pan_no AS pan", "mstr_emp a LEFT JOIN hr_employee_service_register b ON a.id=b.emp_name", "a.id IN(SELECT emp_name FROM hr_employee_service_register WHERE id IN(SELECT emp_srvc_reg_id FROM hr_monthly_deduction WHERE appr_status='3' AND status='1' AND org_id=$orgns)) $custstmt", "a.fullname ASC", "");
    $credcnt = $custqry->num_rows;

    $filename = "tds_salary_fr_" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
?>
    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
        <thead>
            <tr>
                <td colspan='5' align='center'><strong>TDS on Salary Report</strong></td>
            </tr>
            <tr>
                <td colspan='3'>
                    <strong>Period : </strong><?= $fmdate ?> to <?= $todate ?>
                </td>
                <td colspan='2'>
                    <strong>Organisation : </strong><?= $orgnname ?>
                </td>
            </tr>
            <tr class="info">
                <th>S/N</th>
                <th>Employee Name</th>
                <th>PAN No</th>
                <th>Section</th>
                <th style="text-align: right;width:10%;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($credcnt > 0) {
                $sl = 0;
                $all_tot_tds_amount = 0;
                while ($custrec = $custqry->fetch_assoc()) {
                    $id = $custrec['id'];
                    //$gstin=$custrec['gstin'];
                    $companynm = $custrec['companynm'];
                    $companynm = ucwords(strtolower($companynm));
                    $pan = $custrec['pan'];

                    $en_ledgdtls = $db->getTDSSalLdgrStmt($fdts, $tdts, $orgns, $id);
                    $ledgdtls = json_decode($en_ledgdtls, true);
                    $filter_ledg_array = $ledgdtls['filter_ledg_array'][$id];
                    $cntsec = count($filter_ledg_array);
                    $sl++;
                    $ssl = 0;
                    foreach ($filter_ledg_array as $tdshdid => $invcsed) {
                        $sec_tds_amount = 0;
                        $netsec_tds_amount = 0;
                        foreach ($invcsed as $key => $invcs) {
                            $netsec_tds_amount += $sec_tds_amount = $invcs['tdsamnt'];
                            $all_tot_tds_amount += $sec_tds_amount;
                            $subtypenm = $invcs['subtypenm'];
                            $netsec_tds_amount = number_format((float)$netsec_tds_amount, 2, '.', '');
                        }
            ?>
                        <tr>
                            <?php if ($ssl == 0) { ?>
                                <td rowspan="<?= $cntsec ?>"><?= $sl ?></td>
                                <td rowspan="<?= $cntsec ?>"><?= $companynm ?></td>
                                <td rowspan="<?= $cntsec ?>"><?= $pan ?></td>
                            <?php } ?>
                            <td><?= $subtypenm ?></td>
                            <td align="right"><strong><?= $netsec_tds_amount ?></strong></td>
                        </tr>
                    <?php
                        $ssl++;
                    }
                }
                $all_tot_tds_amount = number_format((float)$all_tot_tds_amount, 2, '.', '');

                if ($cntsec > 0) { ?>
                    <tr>
                        <td colspan="4" align="right"><strong>TOTAL</strong></td>
                        <td align="right"><strong><?= $all_tot_tds_amount ?></strong></td>
                    </tr>
                <?php } else { ?>
                    <tr>
                        <td colspan="5" align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
            <?php }
            } ?>
        </tbody>
    </table>
<?php
} else if (isset($_POST['action']) && $_POST['action'] == "tdsinvlist") {
    $usrtype = $_REQUEST['us_type'];
    $orgns = $_REQUEST['organisation_id'];
    $vendid = $_REQUEST['vendid'];
    $from_date = $_REQUEST['frm_date'];
    $to_date = $_REQUEST['t_date'];
    $cust_id = $_REQUEST['c_id'];
    $secid = $_REQUEST['section_id'];
    $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
    $fromdate = date("d-m-Y", strtotime($from_date));
    $todate = date("d-m-Y", strtotime($to_date));

    //==============use function=========
    $en_ledgdtls = $db->getTDSVendLdgrStmt($from_date, $to_date, $orgns, $cust_id, $secid);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $filter_ledg_array = $ledgdtls['filter_ledg_array'][$cust_id];
    $vendor_name = $filter_ledg_array[$secid][0]['vendor_name'];
    $subtypenm = $filter_ledg_array[$secid][0]['subtypenm'];
    //echo"secid=".$secid;
    //echo'<pre>erere=';print_r($filter_ledg_array);echo"</pre>";exit();
    //==============use function=========
    $sl = 0;

    $filename = "tds_invlist_" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
?>
    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
        <thead>
            <tr>
                <td colspan='5' align='center'><strong>TDS Invoice List</strong></td>
            </tr>
            <tr>
                <td colspan='3'>
                    <strong>Organisation : </strong><?= $organisation ?><br>
                    <strong>Period : </strong><?= $fromdate ?> to <?= $todate ?>
                </td>
                <td colspan='2'>
                    <strong>Vendor : </strong><?= $vendor_name ?><br>
                    <strong>Section : </strong><?= $subtypenm ?>
                </td>
            </tr>
            <tr class="info">
                <th>S/N</th>
                <th>Date</th>
                <th>Invoice No.</th>
                <th style="text-align: right;">Invoice Amount</th>
                <th style="text-align: right;">TDS Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (count($filter_ledg_array[$secid]) > 0) {
                $sl = 0;
                $tot_tds_amount = 0;
                $tot_inv_amount = 0;
                foreach ($filter_ledg_array[$secid] as $keyy => $invcs) {
                    $invid = $invcs['id'];
                    $crtdt = $invcs['crtdt'];
                    $createddate = date("d-m-Y", strtotime($crtdt));
                    $invoice_no = $invcs['invoice_no'];
                    $tot_inv_amount += $invamnt = $invcs['invamnt'];
                    $tot_tds_amount += $sec_tds_amount = $invcs['tdsamnt'];
                    //$subtypenm=$invcs['subtypenm'];
                    $invamnt = number_format((float)$invamnt, 2, '.', '');
                    $sec_tds_amount = number_format((float)$sec_tds_amount, 2, '.', '');
                    $sl++;
            ?>
                    <tr onclick="showVendInvDtls(1,<?= $invid ?>,2)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
                        <td align="center"><?= $sl ?></td>
                        <td align="center"><?= $createddate ?></td>
                        <td align="center"><?= $invoice_no ?></td>
                        <td align="right"><?= $invamnt ?></td>
                        <td align="right"><?= $sec_tds_amount ?></td>
                    </tr>
                <?php

                }
                $tot_tds_amount = number_format((float)$tot_tds_amount, 2, '.', '');
                $tot_inv_amount = number_format((float)$tot_inv_amount, 2, '.', '');
                ?>
                <tr>
                    <td colspan="3" align="right"><strong>Total</strong></td>
                    <td align="right"><strong><?= $tot_inv_amount ?></strong></td>
                    <td align="right"><strong><?= $tot_tds_amount ?></strong></td>
                </tr>
            <?php } else { ?>
                <tr>
                    <td colspan="5" align="center"><strong style="color:red;">! No Records Found</strong></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php
} else if (isset($_POST['action']) && $_POST['action'] == "tdsinvlist2") {
    $usrtype = $_REQUEST['us_type'];
    $orgns = $_REQUEST['organisation_id'];
    $vendid = $_REQUEST['vendid'];
    $from_date = $_REQUEST['frm_date'];
    $to_date = $_REQUEST['t_date'];
    $cust_id = $_REQUEST['c_id'];
    $secid = $_REQUEST['section_id'];
    $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
    $fromdate = date("d-m-Y", strtotime($from_date));
    $todate = date("d-m-Y", strtotime($to_date));

    //==============use function=========
    $en_ledgdtls = $db->getTDSColLdgrStmt($from_date, $to_date, $orgns, $cust_id, $secid);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $filter_ledg_array = $ledgdtls['filter_ledg_array'][$cust_id];
    $client_name = $filter_ledg_array[$secid][0]['client_name'];
    $subtypenm = $filter_ledg_array[$secid][0]['subtypenm'];
    //echo"secid=".$secid;
    //echo'<pre>erere=';print_r($filter_ledg_array);echo"</pre>";exit();
    //==============use function=========
    $sl = 0;

    $filename = "tds_rcvinvlist_" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
?>
    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
        <thead>
            <tr>
                <td colspan='5' align='center'><strong>TDS Receivable Invoice List</strong></td>
            </tr>
            <tr>
                <td colspan='3'>
                    <strong>Organisation : </strong><?= $organisation ?><br>
                    <strong>Period : </strong><?= $fromdate ?> to <?= $todate ?>
                </td>
                <td colspan='2'>
                    <strong>Customer : </strong><?= $client_name ?><br>
                    <strong>Section : </strong><?= $subtypenm ?>
                </td>
            </tr>
            <tr class="info">
                <th>S/N</th>
                <th>Date</th>
                <th>Invoice No.</th>
                <th style="text-align: right;">Invoice Amount</th>
                <th style="text-align: right;">TDS Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (count($filter_ledg_array[$secid]) > 0) {
                $sl = 0;
                $tot_tds_amount = 0;
                $tot_inv_amount = 0;
                foreach ($filter_ledg_array[$secid] as $keyy => $invcs) {
                    $invid = $invcs['id'];
                    $crtdt = $invcs['crtdt'];
                    $createddate = date("d-m-Y", strtotime($crtdt));
                    $invoice_no = $invcs['invoice_no'];
                    $tot_inv_amount += $invamnt = $invcs['invamnt'];
                    $tot_tds_amount += $sec_tds_amount = $invcs['tdsamnt'];
                    //$subtypenm=$invcs['subtypenm'];
                    $invamnt = number_format((float)$invamnt, 2, '.', '');
                    $sec_tds_amount = number_format((float)$sec_tds_amount, 2, '.', '');
                    $sl++;
            ?>
                    <tr>
                        <td align="center"><?= $sl ?></td>
                        <td align="center"><?= $createddate ?></td>
                        <td align="center"><?= $invoice_no ?></td>
                        <td align="right"><?= $invamnt ?></td>
                        <td align="right"><?= $sec_tds_amount ?></td>
                    </tr>
                <?php

                }
                $tot_tds_amount = number_format((float)$tot_tds_amount, 2, '.', '');
                $tot_inv_amount = number_format((float)$tot_inv_amount, 2, '.', '');
                ?>
                <tr>
                    <td colspan="3" align="right"><strong>Total</strong></td>
                    <td align="right"><strong><?= $tot_inv_amount ?></strong></td>
                    <td align="right"><strong><?= $tot_tds_amount ?></strong></td>
                </tr>
            <?php } else { ?>
                <tr>
                    <td colspan="5" align="center"><strong style="color:red;">! No Records Found</strong></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php
} else if (isset($_POST['action']) && $_POST['action'] == "tdssallist") {
    $usrtype = $_REQUEST['us_type'];
    $orgns = $_REQUEST['organisation_id'];
    //$vendid = $_REQUEST['vendid'];
    $from_date = $_REQUEST['frm_date'];
    $to_date = $_REQUEST['t_date'];
    $cust_id = $_REQUEST['c_id'];
    $secid = $_REQUEST['section_id'];
    $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
    $fromdate = date("d-m-Y", strtotime($from_date));
    $todate = date("d-m-Y", strtotime($to_date));

    //==============use function=========
    $en_ledgdtls = $db->getTDSSalLdgrStmt($from_date, $to_date, $orgns, $cust_id, $secid);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $filter_ledg_array = $ledgdtls['filter_ledg_array'][$cust_id];
    $client_name = $filter_ledg_array[$secid][0]['client_name'];
    $subtypenm = $filter_ledg_array[$secid][0]['subtypenm'];
    //echo"secid=".$secid;
    //echo'<pre>erere=';print_r($filter_ledg_array);echo"</pre>";exit();
    //==============use function=========
    $sl = 0;

    $filename = "tds_sallist_" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
?>
    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
        <thead>
            <tr>
                <td colspan='5' align='center'><strong>TDS on Salary Details</strong></td>
            </tr>
            <tr>
                <td colspan='3'>
                    <strong>Organisation : </strong><?= $organisation ?><br>
                    <strong>Period : </strong><?= $fromdate ?> to <?= $todate ?>
                </td>
                <td colspan='2'>
                    <strong>Customer : </strong><?= $client_name ?><br>
                    <strong>Section : </strong><?= $subtypenm ?>
                </td>
            </tr>
            <tr class="info">
                <th>S/N</th>
                <th>Date</th>
                <th>Month/Year</th>
                <th style="text-align: right;">Salary</th>
                <th style="text-align: right;">TDS Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (count($filter_ledg_array[$secid]) > 0) {
                $sl = 0;
                $tot_tds_amount = 0;
                $totctc_amount = 0;
                foreach ($filter_ledg_array[$secid] as $keyy => $invcs) {
                    $invid = $invcs['id'];
                    $crtdt = $invcs['crtdt'];
                    $createddate = date("d-m-Y", strtotime($crtdt));
                    $month = $invcs['month'];
                    $monthyear = date("M/Y", strtotime($month . '-01'));
                    $totctc_amount += $ctcamnt = $invcs['ctcamnt'];
                    $tot_tds_amount += $sec_tds_amount = $invcs['tdsamnt'];
                    //$subtypenm=$invcs['subtypenm'];
                    $ctcamnt = number_format((float)$ctcamnt, 2, '.', '');
                    $sec_tds_amount = number_format((float)$sec_tds_amount, 2, '.', '');
                    $sl++;
            ?>
                    <tr>
                        <td align="center"><?= $sl ?></td>
                        <td align="center"><?= $createddate ?></td>
                        <td align="center"><?= $monthyear ?></td>
                        <td align="right"><?= $ctcamnt ?></td>
                        <td align="right"><?= $sec_tds_amount ?></td>
                    </tr>
                <?php

                }
                $tot_tds_amount = number_format((float)$tot_tds_amount, 2, '.', '');
                $totctc_amount = number_format((float)$totctc_amount, 2, '.', '');
                ?>
                <tr>
                    <td colspan="3" align="right"><strong>Total</strong></td>
                    <td align="right"><strong><?= $totctc_amount ?></strong></td>
                    <td align="right"><strong><?= $tot_tds_amount ?></strong></td>
                </tr>
            <?php } else { ?>
                <tr>
                    <td colspan="5" align="center"><strong style="color:red;">! No Records Found</strong></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php
} else if (isset($_POST['action']) && $_POST['action'] == "genledgstmt") {
    //$usrtype = $_REQUEST['us_type'];
    $orgns = $_REQUEST['organisation_id'];
    $from_date = $_REQUEST['frm_date'];
    //$fdts=date("Y-m-d",strtotime($fdts));
    $to_date = $_REQUEST['t_date'];
    //$tdts=date("Y-m-d",strtotime($tdts));
    $cust_id = $_REQUEST['c_id'];
    $user_type_name = "General";
    $en_ledgdtls = $db->getGeneralLedgerstatement($from_date, $to_date, $orgns, $cust_id);

    //==============use function=========
    //$en_ledgdtls=$db->getTrnsprtrLedgerstatement($from_date,$to_date,$orgns,$cust_id);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $fromdate = $ledgdtls['fromdate'];
    $todate = $ledgdtls['todate'];
    $organisation = $ledgdtls['organisation'];
    $companynm = $ledgdtls['companynm'];
    $companynm = ucwords(strtolower($companynm));
    $ob = $ledgdtls['ob'];
    if (isset($ledgdtls['filter_ledg_array'])) {
        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    }
    //==============use function=========

    $filename = $user_type_name . "_ledger" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
?>
    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
        <thead>
            <tr>
                <td colspan='7' align='center'><strong><?= $user_type_name ?> Ledger</strong></td>
            </tr>
            <tr>
                <td colspan='4'>
                    <strong><?= $user_type_name ?> Details : </strong><br><?= $companynm ?>
                </td>
                <td colspan='3'>
                    <strong>Organisation : </strong><?= $organisation ?><br>
                    <strong>Period : </strong><?= $fromdate ?> to <?= $todate ?><br>
                    <?php if (isset($ob)) { ?><strong>Opening Balance : </strong>&#8377;<?= $ob ?><?php } ?>
                </td>
            </tr>
            <tr class="info">
                <th style="text-align: center;">S/N</th>
                <th style="text-align: center;">Date</th>
                <th style="text-align: left;">Reference</th>
                <th style="text-align: left;">Particulars</th>
                <th style="text-align: right;">Dr.</th>
                <th style="text-align: right;">Cr.</th>
                <th style="text-align: right;">Balance</th>
            </tr>
        </thead>
        <tbody>
            <?php

            if (count($filter_ledg_array) > 0) {
                $sl = 0;
                $all_dr = 0;
                $all_cr = 0;
                $all_bal = 0;
                foreach ($filter_ledg_array as $key => $custrec) {
                    $type = $custrec['type'];
                    $id = $custrec['id'];
                    $invoice_no = $custrec['invoice_no'];

                    $particular_name = $invoice_no;
                    $reference = $invoice_no;

                    if ($type == 6 || $type == 5 || $type == 3 || $type == 10 || $type == 11 || $type == 12) {
                        $particular_name = $custrec['particular_name'];
                        $reference = $invoice_no;
                    } else {
                        $particular_name = $invoice_no;
                        $reference = '';
                    }
                    /*if($type==2){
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
                    }
                    else{
                       
                    }*/
                    $all_dr += $dr = $custrec['dr'];
                    if ($dr == "") $dr = '0.00';
                    $all_cr += $cr = $custrec['cr'];
                    if ($cr == "") $cr = '0.00';
                    $all_bal += $bal = $custrec['bal'];
                    $bal = number_format((float)$bal, 2, '.', '');

                    $createddate = $custrec['createddate'];
                    $createddate = date("d/m/Y", strtotime($createddate));
                    $sl++;
            ?>

                    <tr>
                        <td align="center"><?= $sl ?></td>
                        <td align="center"><?= $createddate ?></td>
                        <td align="left"><?= $reference ?></td>
                        <td align="left"><?= $particular_name ?></td>
                        <td align="right"><?= $dr ?></td>
                        <td align="right"><?= $cr ?></td>
                        <td align="right"><?= $bal ?></td>
                    </tr>
                <?php
                }
                $all_dr = number_format((float)$all_dr, 2, '.', '');
                $all_cr = number_format((float)$all_cr, 2, '.', '');
                $all_bal = number_format((float)$all_bal, 2, '.', '');
                ?>
                <tr>
                    <td align="right" colspan="4"><strong>TOTAL</strong></td>
                    <td align="right"><?= $all_dr ?></td>
                    <td align="right"><?= $all_cr ?></td>
                    <td align="right"><?= $bal ?></td>
                </tr>
            <?php } else { ?>
                <tr>
                    <td colspan="4" align="center"><strong style="color:red;">! No Transactions</strong></td>
                    <td align="right">0.00</td>
                    <td align="right">0.00</td>
                    <td align="right"><?= $ob ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php
} else if (isset($_POST['action']) && $_POST['action'] == "vendlist4ledgr") {
    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts = date("Y-m-d", strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts = date("Y-m-d", strtotime($todate));

    $orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");

    $c_type = $_REQUEST['c_type'];
    $c_id = $_REQUEST['c_id'];
    if (isset($c_type) && $c_type != "") $typstmt = "AND cstmrtype='$c_type'";
    else $typstmt = "";
    if (isset($c_id) && $c_id != "") $idstmt = "AND id=$c_id";
    else $idstmt = "";

    // $custqry=$db->getRecordsfromDatabase("id,supplier_name,cstmrtype,sup_tin_no,supplier_contact","prj_supplier","id IN(SELECT suplr_id FROM fin_inv_proc_supplier WHERE challan_no!='' AND status=3 AND org_id=$orgns UNION SELECT seltypname FROM fin_opening_balance WHERE opnbalfor='Supplier' AND orgnsn=$orgns) $idstmt $typstmt","supplier_name ASC","");
    // $credcnt=$custqry->num_rows;
    $custqry = $db->getRecordsfromDatabase("id,vendor_name,cstmrtype,tin_no,vendor_contact", "prj_vendor", "id IN(SELECT vendornm FROM fin_voucher WHERE status=3 AND org=$orgns 
        UNION 
        SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=2 AND orgnsn=$orgns
        UNION 
        SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=2
        UNION 
        SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=2 AND b.org_id=$orgns
        UNION 
        SELECT e.vndrnm FROM fin_payment_entry_vendor e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND pay_approval_stat='2'
    ) $idstmt $typstmt", "vendor_name ASC", "");
    $credcnt = $custqry->num_rows;
    $filename = "vendor_list" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
?>
    <table class="table table-hover table-bordered" id="mdfr" width="100%">
        <thead>
            <tr>
                <td colspan="8" align="center"><strong>Vendor Finance Report</strong></td>
            </tr>
            <tr>
                <td colspan="4" align="center">
                    <strong>Period : </strong><?= $fmdate ?> to <?= $todate ?>
                </td>
                <td colspan="4" align="center">
                    <strong>Organisation : </strong><?= $orgnname ?>
                </td>
            </tr>
            <tr class="info">
                <th>S/N</th>
                <th>Vendor Name</th>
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

            if ($credcnt > 0) {
                $sl = 0;
                $all_obamnt = 0;
                $all_dramnt = 0;
                $all_cramnt = 0;
                $all_cbamnt = 0;
                while ($custrec = $custqry->fetch_assoc()) {
                    $id = $custrec['id'];
                    $en_ledgdtls = $db->getVendorLedgerstatement($fdts, $tdts, $orgns, $id);
                    $ledgdtls = json_decode($en_ledgdtls, true);
                    $all_obamnt += $opnbalamt = $ledgdtls['ob'];
                    //echo"<br>opnbalamt=".$opnbalamt;exit();

                    $totdebamnt = 0;
                    $totcredamnt = 0;
                    if (isset($ledgdtls['filter_ledg_array'])) {
                        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
                        foreach ($filter_ledg_array as $fla) {
                            $totdebamnt += $fla['dr'];
                            $totcredamnt += $fla['cr'];
                        }
                    }

                    $all_dramnt += $totdebamnt;
                    $all_cramnt += $totcredamnt;

                    $vendor_name = $custrec['vendor_name'];
                    $vendor_name = ucwords(strtolower($vendor_name));
                    $cstmrtype = $custrec['cstmrtype'];
                    $vendor_contact = $custrec['vendor_contact'];
                    $gstin = $custrec['tin_no'];
                    $all_cbamnt += $balance = $opnbalamt + $totcredamnt - $totdebamnt;
                    $totdebamnt = number_format((float)$totdebamnt, 2, '.', '');
                    $totcredamnt = number_format((float)$totcredamnt, 2, '.', '');
                    $balance = number_format((float)$balance, 2, '.', '');
                    $sl++;
            ?>
                    <tr>
                        <td><?= $sl ?></td>
                        <td><?= $vendor_name ?></td>
                        <td><?= $cstmrtype ?></td>
                        <td><?= $gstin ?></td>
                        <!-- <td><?= $supplier_contact ?></td> -->
                        <td align="right"><?= $opnbalamt ?></td>
                        <td align="right"><?= $totdebamnt ?></td>
                        <td align="right"><?= $totcredamnt ?></td>
                        <td align="right"><?= $balance ?></td>
                    </tr>
                <?php

                }
                $all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
                $all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
                $all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
                $all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
                ?>
                <tr>
                    <td colspan="4" align="right"><strong>TOTAL</strong></td>
                    <td align="right"><strong><?= $all_obamnt ?></strong></td>
                    <td align="right"><strong><?= $all_dramnt ?></strong></td>
                    <td align="right"><strong><?= $all_cramnt ?></strong></td>
                    <td align="right"><strong><?= $all_cbamnt ?></strong></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php
} else if (isset($_POST['action']) && $_POST['action'] == "vend_inv_dtl") {
    $dispatchid = $_REQUEST['dispatchid'];
    $usrtype = $_REQUEST['usrtype'];
    if ($usrtype == 1) $user_type_name = "Supplier";
    else if ($usrtype == 2) { //Vendor
        $user_type_name = "Vendor";
        $disquery = $db->getRecordsfromDatabase("vendornm AS user_id,billstate,org,invno,userdt AS inv_date,cdt AS entry_date,status,empcode AS created_by,is_tds,trs,tprs,trspamnt", "fin_voucher", "id=$dispatchid", "", "");
        $disitmqry = $db->getRecordsfromDatabase("a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totl AS tot_amt,b.spname AS mat_name", "fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id", "a.voucher_id=$dispatchid", "a.id DESC", "");
    } else if ($usrtype == 3) { //transporter
        $user_type_name = "Transporter";
        $disquery = $db->getRecordsfromDatabase("transporter AS user_id,billstate,org,invno,userdate AS inv_date,cdat AS entry_date,status,empcode AS created_by,project,subproj,descpp,descp_commr,descp_fin", "transport_entry", "id=$dispatchid", "", "");
        $disitmqry = $db->getRecordsfromDatabase("a.hsn,a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totalamnt AS tot_amt,b.subtypenm AS mat_name", "transport_details a LEFT JOIN fin_grouping_subtype b ON a.transportig_charg=b.id", "a.trans_inv_id=$dispatchid", "a.id DESC", "");
    } else if ($usrtype == 4) $user_type_name = "Employee";
    else if ($usrtype == 11) $user_type_name = "Customer";
    //$is_tcs=$db->shownamefromidAlt("is_tcs","fin_inv_proc_supplier","id=$dispatchid");
    //if($is_tcs==1)$billed_tcs=$db->shownamefromidAlt("billed_tcs","fin_inv_proc_supplier_tcs","sup_id=$dispatchid");
    //else $billed_tcs='0.00';
    // echo"<br>is_tcs=".$is_tcs;
    // echo"<br>billed_tcs=".$billed_tcs;
    //$disquery=$db->getRecordsfromDatabase("*","fin_voucher","id=$dispatchid","","");
    //$disitmqry=$db->getRecordsfromDatabase("a.*,b.spname","fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id","voucher_id=$dispatchid","id DESC","");
    $disitemcnt = $disitmqry->num_rows;
    if ($disitemcnt > 0) {
        while ($disrec = $disquery->fetch_assoc()) {
            //$suplr_id=$disrec['suplr_id'];
            //$joborder=$disrec['joborder'];
            //$projnm=$disrec['projnm'];
            $user_id = $disrec['user_id'];
            $billstate = $disrec['billstate'];
            $org_id = $disrec['org'];
            $invoice_no = $disrec['invno'];
            if ($invoice_no == "") $filename = $user_type_name . "_inv_" . time() . ".xls";
            else $filename = $invoice_no . ".xls";
            header("Content-Disposition: attachment; filename=$filename");
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header("Expires: 0");
            $invoice_date = $disrec['inv_date'];
            $cdt = $disrec['entry_date'];
            $format_entry_date = date("d M Y", strtotime($cdt));
            $format_invoice_date = date("d M Y", strtotime($invoice_date));
            $status = $disrec['status']; //3:Final Approved
            $created_by = $disrec['created_by'];
            //$approved_by_id=$disrec['approved_by_id'];
            if ($status == 3) {
                $stname = "Final Approved";
                $ststyle = "success";
            } else {
                $stname = "! Pending";
                $ststyle = "danger";
            }

            $compdtlqry = $db->getRecordsfromDatabase("addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "sid=$billstate AND org_id=$org_id AND addrss_type='Billing Address' AND status='1'", "", "");
            $orgadd = array();
            while ($compdtlrec = $compdtlqry->fetch_assoc()) {
                $org_gst = $compdtlrec['gst_no'];
                $orgadd[] = $compdtlrec['addrs_1'];
                $orgadd[] = $compdtlrec['addrs_2'];
                $orgadd[] = $compdtlrec['addrs_3'];
            }
            $orgadd = array_filter($orgadd);
            $orgaddress = implode(',', $orgadd);

            if ($usrtype == 2) {
                $compdtlqry2 = $db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no", "prj_vendor", "id=$user_id", "", "");
                while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
                    $vendor_name = $compdtlrec2['vendor_name'];
                    $vendor_address = $compdtlrec2['vendor_address'];
                    $tin_no = $compdtlrec2['tin_no'];
                }

                $is_tds = $disrec['is_tds'];
                if ($is_tds == 1) {
                    $trs = $disrec['trs'];
                    $tprs = $disrec['tprs'];
                    $trspamnt = $disrec['trspamnt'];
                    $trspamnt = number_format((float)$trspamnt, 2, '.', '');
                    $subtypenm = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$trs");
                    $subtypenm = ucwords(strtolower($subtypenm));
                }
            } else if ($usrtype == 3) {
                $compdtlqry2 = $db->getRecordsfromDatabase("transport_name,gstin,transport_person,bilcity,transport_address", "prj_transport", "id=$user_id", "", "");
                while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
                    $vendor_name = $compdtlrec2['transport_name'];
                    $vendor_address = $compdtlrec2['transport_person'] . '<br>' . $compdtlrec2['bilcity'] . ', ' . $compdtlrec2['transport_address'];
                    $tin_no = $compdtlrec2['gstin'];
                }

                $project = $disrec['project'];
                $subproj = $disrec['subproj'];
                $descpp = $disrec['descpp'];
                $descp_commr = $disrec['descp_commr'];
                $descp_fin = $disrec['descp_fin'];
                //$pname=$db->shownamefromidAlt("pname","prj_project","id=$project");
                $sproname = $db->shownamefromidAlt("spname", "prj_subproject", "id=$subproj");
                $sproname = ucwords(strtolower($sproname));
                //$pname=ucwords(strtolower($pname));
            }

            /*$compdtlqry2=$db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no","prj_vendor","id=$vendornm","","");
            while($compdtlrec2=$compdtlqry2->fetch_assoc()){
                $vendor_name=$compdtlrec2['vendor_name'];
                $vendor_address=$compdtlrec2['vendor_address'];
                $tin_no=$compdtlrec2['tin_no'];
            }*/

            //$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");
            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            //$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
        } ?>
        <style type="text/css">
            table,
            td,
            th {
                border: 1px solid black;
                border-collapse: collapse;
                padding: 5px;
                font-size: 12px;
            }

            .alright {
                text-align: right;
            }
        </style>
        <table width="100%" class="table table-bordered">
            <tr>
                <td colspan="9" align="center"><strong>Invoice Details</strong></td>
            </tr>
            <tr>
                <td colspan='3'>
                    <strong>Invoice No : </strong><?= $invoice_no ?><br>
                    <strong>Invoice Date : </strong><?= $format_invoice_date ?><br>
                    <strong>Entered By : </strong><?= $fullname ?><br>
                    <strong>Entry Date : </strong><?= $format_entry_date ?>
                </td>
                <!-- <td>
                    <strong>Transporter : </strong><?= $transporter ?><br>
                    <strong>LR No : </strong><?= $lr_no ?><br>
                    <strong>Vehicle No : </strong><?= $vehicle_no ?><br>
                    <strong>Mode : </strong><?= $mode ?><br>
                    <strong>Driver Name : </strong><?= $driver_name ?><br>
                    <strong>Driver No : </strong><?= $driver_contno ?>
                </td> -->
                <td colspan='3'>
                    <strong>Organisation</strong><br>
                    <?= $organisation ?><br><?= $orgaddress ?><br>
                    <strong>GST No : </strong><?= $org_gst ?>
                </td>
                <td colspan='3'>
                    <strong><?= $user_type_name ?></strong><br>
                    <?= $vendor_name ?><br><?= $vendor_address ?><br>
                    <strong>GST No : </strong><?= $tin_no ?>
                </td>
            </tr>
        </table>
        <table width="100%" class="table table-bordered">
            <thead>
                <tr>
                    <td colspan="9" align="center"><strong>Transaction Details</strong></td>
                </tr>
                <tr class="success">
                    <th width="5%" align="center">S/N</th>
                    <th width="20%">Particulars</th>
                    <!-- <th width="8%">HSN</th> -->
                    <th width="8%" class="alright">Quantity</th>
                    <!-- <th width="6%" align="center">UOM</th> -->
                    <th width="10%" class="alright">Rate per Quantity</th>
                    <th width="12%" class="alright">Taxable Value</th>
                    <th width="11%" class="alright">IGST</th>
                    <th width="11%" class="alright">CGST</th>
                    <th width="11%" class="alright">SGST</th>
                    <th width="12%" class="alright">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sl = 0;
                $tot_inv_val = 0;

                if ($disitemcnt > 0) {
                    $tot_taxable = 0;
                    $tot_igst = 0;
                    $tot_cgst = 0;
                    $tot_sgst = 0;
                    $tot_gst = 0;
                    while ($disitemrec = $disitmqry->fetch_assoc()) {
                        $spname = $disitemrec['mat_name'];
                        $spname = ucwords(strtolower($spname));
                        $dispqnty = $disitemrec['qty'];
                        //$uom=$disitemrec['uom'];
                        //$hsn=$disitemrec['hsn'];
                        $rate_per_qty = $disitemrec['rt'];
                        $igst = $disitemrec['igst'];
                        $cgst = $disitemrec['cgst'];
                        $sgst = $disitemrec['sgst'];
                        $tot_taxable += $disp_qty_amt = $disitemrec['taxable_amt'];

                        $tot_igst += $igst_amnt = $disitemrec['igstamnt'];
                        $tot_cgst += $cgst_amnt = $disitemrec['cgstamnt'];
                        $tot_sgst += $sgst_amnt = $disitemrec['sgstamnt'];
                        //$tot_gst+=$disitemrec['gstamnt'];
                        $total = $disitemrec['tot_amt'];

                        //$tottax=$igst_amnt+$cgst_amnt+$sgst_amnt;
                        //$total=$disp_qty_amt+$tottax;
                        $total = number_format((float)$total, 2, '.', '');
                        $tot_inv_val += $total;
                        $sl++;
                ?>
                        <tr>
                            <td><?= $sl ?></td>
                            <td><?= $spname ?></td>
                            <td class="alright"><?= $dispqnty ?></td>
                            <td class="alright"><?= $rate_per_qty ?></td>
                            <td class="alright"><?= $disp_qty_amt ?></td>
                            <td class="alright">
                                <?php if ($igst > 0) echo $igst_amnt . "<br>@" . (int)$igst . "%";
                                else echo $igst; ?>
                            </td>
                            <td class="alright">
                                <?php if ($cgst > 0) echo $cgst_amnt . "<br>@" . (int)$cgst . "%";
                                else echo $cgst; ?>
                            </td>
                            <td class="alright">
                                <?php if ($sgst > 0) echo $sgst_amnt . "<br>@" . (int)$sgst . "%";
                                else echo $sgst; ?>
                            </td>
                            <td class="alright"><?= $total ?></td>
                        </tr>
                    <?php
                    }
                    $tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
                    $tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
                    $tot_igst = number_format((float)$tot_igst, 2, '.', '');
                    $tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
                    $tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
                    //$billed_tcs=number_format((float)$billed_tcs, 2, '.', '');
                    $tot_qnt_frmt = number_format((float)$tot_inv_val, 2, '.', '');
                    //$tot_inv_val+=$billed_tcs;
                    $tot_qnt_frmt2 = number_format((float)$tot_inv_val, 2, '.', '');
                    $tot_gst = number_format((float)$tot_gst, 2, '.', '');
                    ?>
                    <tr>
                        <td colspan="4" class="alright"><strong>Total</strong></td>
                        <td class="alright"><strong><?= $tot_taxable ?></strong></td>
                        <td class="alright"><strong><?= $tot_igst ?></strong></td>
                        <td class="alright"><strong><?= $tot_cgst ?></strong></td>
                        <td class="alright"><strong><?= $tot_sgst ?></strong></td>
                        <td class="alright"><strong><?= $tot_qnt_frmt ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="8" class="alright"><strong>Total Taxable</strong></td>
                        <td class="alright"><strong><?= $tot_taxable ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="8" class="alright"><strong>Total GST</strong></td>
                        <td class="alright"><strong><?= $tot_gst ?></strong></td>
                    </tr>
                    <?php if ($is_tcs > 0) { ?>
                        <tr>
                            <td colspan="8" class="alright"><strong>TCS</strong></td>
                            <td class="alright"><strong><?= $billed_tcs ?></strong></td>
                        </tr>
                    <?php } ?>
                    <tr>
                        <td colspan="8" class="alright"><strong>Total Amount</strong></td>
                        <td class="alright"><strong><?= $tot_qnt_frmt2 ?></strong></td>
                    </tr>
                    <?php if ($is_tds == 1) { ?>
                        <tr>
                            <td colspan="8" class="alright"><strong><?= $subtypenm ?> @ <?= $tprs ?> %</strong></td>
                            <td class="alright"><strong><?= $trspamnt ?></strong></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="9" align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    <?php
    }
} else if (isset($_POST['action']) && $_POST['action'] == "vendexpdtl") {
    $type = $_REQUEST['type'];
    $expid = $_REQUEST['expid'];
    $usrtype = $_REQUEST['usrtype'];
    if ($usrtype == 1) $user_type_name = "Supplier";
    else if ($usrtype == 2) $user_type_name = "Vendor";
    else if ($usrtype == 3) $user_type_name = "Transporter";
    else if ($usrtype == 4) $user_type_name = "Employee";
    else if ($usrtype == 11) $user_type_name = "Customer";

    if ($usrtype == 4 && $type == 1) $typee = "Invoice";
    else if ($usrtype == 4 && $type == 2) $typee = "Payment";
    else $typee = "Expense";

    $creditqry = $db->getRecordsfromDatabase("*", "exp_journal_expenditure", "journal_id=$expid", "", "");
    $crednoteqry = $db->getRecordsfromDatabase("*", "exp_journal_entry", "id=$expid", "", "");
    $credcnt = $creditqry->num_rows;

    if ($credcnt > 0) {
        while ($crenoterec = $crednoteqry->fetch_assoc()) {
            $exp_no = $crenoterec['ref_no'];
            if ($exp_no == "") $cnno = "XXXXXXXXXXXX";
            else $cnno = $exp_no;
            if ($exp_no == "") $filename = "vend_exp_" . $expid . ".xls";
            else $filename = $exp_no . ".xls";
            header("Content-Disposition: attachment; filename=$filename");
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header("Expires: 0");

            $exp_shtno = $crenoterec['shtno'];
            $exp_for_id = $crenoterec['employee_name'];
            $narration = $crenoterec['msg'];
            $narration = ucfirst(strtolower($narration));
            $return_date = $crenoterec['dt'];
            $to_org_id = $crenoterec['organisation'];
            $projectid = $crenoterec['project'];
            //$subproject=$crenoterec['subproject'];
            $status = $crenoterec['finl_aprvl'];
            $created_by = $crenoterec['entered_by'];
            $format_return_date = date("d M Y", strtotime($return_date));
            if ($status == 1) {
                $stname = "Approved";
                $ststyle = "success";
            } else if ($status == 0) {
                $stname = "! Pending";
                $ststyle = "warning";
            }

            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            $exp_for_empname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$exp_for_id");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
            $pname = $db->shownamefromidAlt("pname", "prj_project", "id=$projectid");
        } ?>
        <style type="text/css">
            table,
            td,
            th {
                border: 1px solid black;
                border-collapse: collapse;
                padding: 5px;
                font-size: 12px;
            }

            .alright {
                text-align: right;
            }
        </style>
        <table width="100%" class="table table-bordered">
            <tr>
                <td colspan="3" align="center"><strong><?= $typee ?> Details</strong></td>
            </tr>
            <tr>
                <td colspan="2">
                    <strong>Reference No : </strong><?= $cnno ?><br>
                    <strong>Exp Sheet No : </strong><?= $exp_shtno ?><br>
                    <strong>Expense Date : </strong><?= $format_return_date ?><br>
                    <strong>Entered By : </strong><?= $fullname ?><br>
                </td>
                <td>
                    <strong>Organisation : </strong><?= $organisation ?><br>
                    <strong>Project : </strong><?= $pname ?><br>
                    <strong>Expense For : </strong><?= $exp_for_empname ?>
                </td>
            </tr>
        </table>
        <table width="100%" class="table table-bordered">
            <thead>
                <tr>
                    <td colspan="3" align="center"><strong>Transaction Details</strong></td>
                </tr>
                <tr class="success">
                    <th width="5%" align="center">S/N</th>
                    <th width="80%">Expense Reason</th>
                    <th width="15%" class="alright">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sl = 0;
                $tot_qnt = 0;

                if ($credcnt > 0) {
                    $tot_amnt = 0;
                    while ($creditrec = $creditqry->fetch_assoc()) {
                        $id = $creditrec['id'];
                        $expense_reasons = $creditrec['expense_reasons'];
                        $suppid = $creditrec['expense_reasons_subgroup'];

                        //============updated code===========
                        $headname = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$expense_reasons");
                        $col_nm = $db->shownamefromidAlt("col_nm", "fin_grouping_subtype", "id=$expense_reasons");
                        if ($col_nm != "") {
                            $lnkwith = $db->shownamefromidAlt("lnkwith", "fin_grouping_subtype", "id=$expense_reasons");
                            $user_name = $db->shownamefromidAlt($col_nm, $lnkwith, "id=$suppid");
                        } else {
                            $user_name = $headname;
                        }
                        $user_name = ucwords(strtolower($user_name));
                        $headname = ucwords(strtolower($headname));
                        //============updated code===========

                        $tot_amnt += $amount = $creditrec['amount'];
                        $amount = number_format((float)$amount, 2, '.', '');
                        $sl++;
                ?>
                        <tr>
                            <td><?= $sl ?></td>
                            <td><?= $user_name . " (" . $headname . ")" ?></td>
                            <td class="alright"><?= $amount ?></td>
                        </tr>
                    <?php
                    }
                    //$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
                    $tot_amnt = number_format((float)$tot_amnt, 2, '.', '');
                    ?>
                    <tr>
                        <td colspan="2" class="alright"><strong>Total</strong></td>
                        <td class="alright"><strong><?= $tot_amnt ?></strong></td>
                    </tr>
                <?php } else { ?>
                    <tr>
                        <td colspan="3" align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    <?php
    }
} else if (isset($_POST['action']) && $_POST['action'] == "vendadjdtl") {
    $adjid = $_REQUEST['adjid'];
    //$dispatchid = $_REQUEST['dispatchid'];
    $creditqry = $db->getRecordsfromDatabase("*", "adjustment_entry_details", "adj_id=$adjid", "", "");
    $crednoteqry = $db->getRecordsfromDatabase("*", "adjustment_entry", "id=$adjid", "", "");
    $credcnt = $creditqry->num_rows;

    if ($credcnt > 0) {
        while ($crenoterec = $crednoteqry->fetch_assoc()) {
            $adj_no = $crenoterec['adj_no'];
            if ($adj_no == "") $cnno = "XXXXXXXXXXXX";
            else $cnno = $adj_no;
            if ($adj_no == "") $filename = "vend_adj_" . $adjid . ".xls";
            else $filename = $adj_no . ".xls";
            header("Content-Disposition: attachment; filename=$filename");
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header("Expires: 0");

            $enterby = $crenoterec['enterby'];
            $org_id = $crenoterec['org_id'];
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
            $descp = $crenoterec['descp'];
            $status = $crenoterec['status'];
            $entry_date = $crenoterec['entry_date'];
            $format_entry_date = date("d M Y", strtotime($entry_date));

            if ($status == 1) {
                $stname = "Approved";
                $ststyle = "success";
            } else if ($status == 0) {
                $stname = "! Pending";
                $ststyle = "warning";
            }
        } ?>
        <style type="text/css">
            table,
            td,
            th {
                border: 1px solid black;
                border-collapse: collapse;
                padding: 5px;
                font-size: 12px;
            }

            .alright {
                text-align: right;
            }
        </style>
        <table width="100%" class="table table-bordered">
            <tr>
                <td colspan="5" align="center"><strong>Adjustment Entry Details</strong></td>
            </tr>
            <tr>
                <td colspan="3">
                    <strong>Reference No : </strong><?= $cnno ?><br>
                    <strong>Entry Date : </strong><?= $format_entry_date ?><br>
                    <strong>Entered By : </strong><?= $enterby ?>
                </td>
                <td colspan="2">
                    <strong>Organisation : </strong><?= $organisation ?>
                </td>
            </tr>
        </table>
        <table width="100%" class="table table-bordered">
            <thead>
                <tr>
                    <td colspan="3" align="center"><strong>Transaction Details</strong></td>
                </tr>
                <tr class="success">
                    <th width="5%" align="center">S/N</th>
                    <th width="45%">Name</th>
                    <th width="30%">Head</th>
                    <th width="10%" class="alright">Debit</th>
                    <th width="10%" class="alright">Credit</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sl = 0;
                $tot_dbt = 0;
                $tot_cdt = 0;

                if ($credcnt > 0) {
                    //$tot_amnt=0;
                    while ($creditrec = $creditqry->fetch_assoc()) {
                        //$id=$creditrec['id'];
                        $inv_typ = $creditrec['inv_typ'];
                        $nm = $creditrec['nm'];
                        $tot_dbt += $dbt = $creditrec['dbt'];
                        $tot_cdt += $crdt = $creditrec['crdt'];
                        //echo"<br>inv_typ=".$inv_typ;
                        $subtypeqry = $db->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$inv_typ", "", "");
                        while ($subtyperec = $subtypeqry->fetch_assoc()) {
                            $subtypenm = $subtyperec['subtypenm'];
                            $subtypenm = ucwords(strtolower($subtypenm));
                            $lnkwith = $subtyperec['lnkwith'];
                            $col_nm = $subtyperec['col_nm'];
                        }

                        if ($col_nm != '' && $lnkwith != '') {
                            $supplier_name = $db->shownamefromidAlt($col_nm, $lnkwith, "id=$nm");
                            $supplier_name = ucwords(strtolower($supplier_name));
                        } else {
                            $supplier_name = '';
                        }


                        //$tot_amnt+=$amount=$creditrec['amount'];
                        $dbt = number_format((float)$dbt, 2, '.', '');
                        $crdt = number_format((float)$crdt, 2, '.', '');
                        $sl++;

                ?>
                        <tr>
                            <td><?= $sl ?></td>
                            <td><?= $supplier_name ?></td>
                            <td><?= $subtypenm ?></td>
                            <td class="alright"><?= $dbt ?></td>
                            <td class="alright"><?= $crdt ?></td>
                        </tr>
                    <?php
                    }
                    //$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
                    $tot_dbt = number_format((float)$tot_dbt, 2, '.', '');
                    $tot_cdt = number_format((float)$tot_cdt, 2, '.', '');
                    ?>
                    <tr>
                        <td colspan="3" class="alright"><strong>Total</strong></td>
                        <td class="alright"><strong><?= $tot_dbt ?></strong></td>
                        <td class="alright"><strong><?= $tot_cdt ?></strong></td>
                    </tr>
                <?php } else { ?>
                    <tr>
                        <td colspan="3" align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    <?php
    }
} else if (isset($_POST['action']) && $_POST['action'] == "vendpmtdtl") {
    $pmtid = $_REQUEST['pmtid'];
    $usrtype = $_REQUEST['usrtype']; //2:vendor
    $trnscto = $db->shownamefromidAlt("trnscto", "fin_payment_entry", "id=$pmtid");
    if ($usrtype == 1) {
        $user_type_name = "Supplier";
        if ($trnscto == 'Others') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=1", "", "");
        } else if ($trnscto == 'Supplier') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.suplrnm AS userid,b.ponum AS preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
        }
    } else if ($usrtype == 2) {
        $user_type_name = "Vendor";
        if ($trnscto == 'Others') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=2", "", "");
        } else if ($trnscto == 'Vendor') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,b.jobodr_num,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.vndrnm AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
        }
    } else if ($usrtype == 3) {
        $user_type_name = "Transporter";
        if ($trnscto == 'Others') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=3", "", "");
        } else if ($trnscto == 'Transporter') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.trnsprtrnm AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
        }
    } else if ($usrtype == 6) {
        $user_type_name = "GST";
        /*if($trnscto=='Others'){
      $pdtlqry=$db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=3","","");
    }
    else*/
        if ($trnscto == 'GST') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.gstnum AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_gst b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
        }
    } else if ($usrtype == 4) {
        $user_type_name = "Employee";
        if ($trnscto == 'Others') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=78", "", "");
        } else if ($trnscto == 'Expense') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.expns_for AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
        }
    } else if ($usrtype == 11) $user_type_name = "Customer";

    $pdtcnt = $pdtlqry->num_rows;


    //$crednoteqry=$db->getRecordsfromDatabase("*","fin_payment_entry","id=$pmtid","","");
    $pdtcnt = $pdtlqry->num_rows;
    if ($pdtcnt > 0) {
        $filename = "vend_pmt_" . $pmtid . ".xls";
        header("Content-Disposition: attachment; filename=$filename");
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header("Expires: 0");
        while ($pdtlrec = $pdtlqry->fetch_assoc()) {
            // echo"<pre>";print_r($pdtlrec);echo"</pre>";
            $paymentEntId = $pdtlrec['id'];
            $payment_mode = $pdtlrec['payment_mode'];
            $orgnsn_name = $pdtlrec['orgnsn_name'];
            $bankacc_id = $pdtlrec['bankacc_id'];
            $userid = $pdtlrec['userid'];
            $preqnum = $pdtlrec['preqnum'];
            $upload_by = $pdtlrec['upload_by'];
            $upload_dt = $pdtlrec['upload_dt'];
            $pr_num = $pdtlrec['pr_num'];
            $account_num = $pdtlrec['account_num'];
            $transac_type = $pdtlrec['transac_type'];
            $transac_amt = $pdtlrec['transac_amt'];
            $transac_dt = $pdtlrec['transac_dt'];
            $payee_name = $pdtlrec['payee_name'];
            $reference = $pdtlrec['pmt_no'];
            $dscrptn = $pdtlrec['dscrptn'];
            $transac_dt = date("d-m-Y", strtotime($transac_dt));
            $upload_dt = date("d-m-Y", strtotime($upload_dt));
            if ($trnscto == 'Vendor') {
                $jobodr_num = $pdtlrec['jobodr_num'];
            }

            $accnm = $db->shownamefromidAlt("accnm", "fin_bankaccount", "id=$bankacc_id");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgnsn_name");
            if ($usrtype == 1) $user_name = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$userid");
            if ($usrtype == 2) $user_name = $db->shownamefromidAlt("vendor_name", "prj_vendor", "id=$userid");
            if ($usrtype == 3) $user_name = $db->shownamefromidAlt("transport_name", "prj_transport", "id=$userid");
            if ($usrtype == 4) $user_name = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$userid");
            if ($usrtype == 6) $user_name = $userid;
            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$upload_by");
        }
        if ($payment_mode == 'Online' || $payment_mode == 'online') {
            $sqlOn = mysqli_query($con, "SELECT `id`, `makerid`, `checkid`, `payment_by` FROM `fin_online_payment_details` WHERE request_number = '$preqnum' ORDER BY `fin_online_payment_details`.`id` DESC");
            $rowC = mysqli_num_rows($sqlOn);
            if ($rowC > 0) {
                while ($fetchOn = mysqli_fetch_object($sqlOn)) {

                    $id = $fetchOn->id ? $fetchOn->id : '';  // Default to empty string if NULL
                    $makerid = $fetchOn->makerid ? $fetchOn->makerid : '<font color="red">Not Available</font>';
                    $checkid = $fetchOn->checkid ? $fetchOn->checkid : '<font color="red">Not Available</font>';
                    $payment_by = $fetchOn->payment_by ? $fetchOn->payment_by : '';
                    $payment_by = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=$payment_by");
                }
            } else {
                $id = '';
                $makerid = '<font color="darkred">Request Number & data Not available</font>';
                $checkid = '<font color="darkred">Request Number & data Not available</font>';
                $payment_by = '<font color="darkred">Reqeust Number & data Not available</font>';
            }
            $paymentMode  = 'Online';
        } else {
            $paymentMode  = 'Manually/Offline';
        }
    } ?>
    <style type="text/css">
        table,
        td,
        th {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
            font-size: 12px;
        }

        .alright {
            text-align: right;
        }
    </style>
    <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
        <tr>
            <td colspan="2" class="bg-danger"><strong>Payment Assignment Details</strong></td>
        </tr>
        <tr>
            <td>
                <strong>Reference No : </strong><?php echo $reference; ?><br>
                <strong>PR No : </strong><?php echo $preqnum; ?><br>
                <strong>Transaction Type : </strong><?php echo $transac_type; ?><br>
                <strong>Transaction Amount : </strong><?php echo $transac_amt; ?><br>
                <strong>Transaction Date : </strong><?php echo $transac_dt; ?><br>
                <strong class="text-danger">Payment Mode : <?php echo $paymentMode; ?><br> </strong>
                <strong>Description : </strong><?php echo $dscrptn; ?><br>
                <strong>Bank Name : </strong><?php echo $accnm; ?><br>
                <?php
                if ($payment_mode == 'Online' || $payment_mode == 'online') { ?>
                    <strong>Maker ID : </strong><?php echo $makerid; ?><br>
                    <strong>Checker ID : </strong><?php echo $checkid; ?><br>
                    <strong>Payment By : </strong><?php echo $payment_by; ?><br>
                <?php
                } else { ?>
                    <strong>Statement Uploaded On : </strong><?php echo $upload_dt; ?><br>
                    <strong>Statement Uploaded By : </strong><?php echo $fullname; ?><br>
                <?php
                }
                ?>
            </td>
            <td>
                <strong>Organisation : </strong><?php echo $organisation; ?><br>
                <strong><?php echo $user_type_name; ?> <?php if ($usrtype != 6) { ?>Name<?php } ?> : </strong><?php echo $user_name; ?><br>
                <strong>Payee Name : </strong><?php echo $payee_name; ?><br>
                <?php
                if ($usrtype == 2) {
                    $user_type_name = "Vendor";
                    if ($trnscto == 'Others') {

                        $sqlget = mysqli_query($con, "SELECT a.pay_rqst_id,a.othrhd,a.particlr,a.proj_id,a.subproj_id FROM `fin_payment_entry_others` a WHERE a.payent_id = '$paymentEntId'");
                        $rowGet = mysqli_num_rows($sqlget);
                        $pay_rqst_id = '';
                        if ($rowGet > 0) {
                            while ($fetchGet = mysqli_fetch_object($sqlget)) {
                                $pay_rqst_id = $fetchGet->pay_rqst_id;
                                $othrhd = $fetchGet->othrhd;
                                $particlr = $fetchGet->particlr;
                                $proj_id = $fetchGet->proj_id;
                                $subproj_id = $fetchGet->subproj_id;

                                if ($proj_id != '' && $proj_id != '0') {
                                    $pname = $db->shownamefromidAlt("pname", "prj_project", "id=$proj_id");
                                } else {
                                    $pname = '<font color="red">Not Available</font>';
                                }
                                if ($subproj_id != '' && $subproj_id != '0') {
                                    $spname = $db->shownamefromidAlt("spname", "prj_subproject", "id=$subproj_id");
                                } else {
                                    $spname = '<font color="red">Not Available</font>';
                                }

                                if (($particlr != '' && $particlr != '0') && ($othrhd != '' && $othrhd != '0')) {
                                    $HeadGropup = $db->shownamefromidAlt('subtypenm', 'fin_grouping_subtype', "lnkwith !='Indivisual' AND lnkwith !='' AND id='$othrhd'");

                                    $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$othrhd'");

                                    $col_nm = 'NA..';
                                    if ($sql && mysqli_num_rows($sql) > 0) {
                                        $res = mysqli_fetch_object($sql);
                                        $lnkwith = $res->lnkwith;
                                        $col_nm = $res->col_nm;

                                        if (!empty($col_nm) && ($lnkwith != 'Individual' || $lnkwith != '')) {
                                            $allowedHeads = [1, 2, 3, 10, 38, 65, 66, 67, 78];
                                            $where = in_array($othrhd, $allowedHeads) ? "" : " AND  group_subtype='$othrhd' ";

                                            $qury = mysqli_query($con, "SELECT `id`, `$col_nm` FROM `$lnkwith` WHERE id ='$particlr'  $where");

                                            if ($qury) {
                                                while ($row = mysqli_fetch_object($qury)) {
                                                    $HeadName = $row->$col_nm;
                                                }
                                            } else {
                                                $HeadName = 'Error..';
                                            }
                                        } else {
                                            $HeadName = '<font color="red">Not Available</font>';
                                        }
                                    } else {
                                        $HeadName = 'Invalid Other Head';
                                    }
                                } else {
                                    $HeadGropup = '<font color="red">Not Available</font>';
                                    $HeadName = '<font color="red">Not Available</font>';
                                }
                            }
                            echo "<strong>Project Name : </strong> $pname <br>";
                            echo "<strong>Sub-project Name : </strong> $spname <br>";
                            echo "<strong>Head Category : </strong> $HeadGropup <br>";
                            echo "<strong>Head Name : </strong> $HeadName <br>";
                        } else {
                            echo "<strong>Payment Details Not found o</strong>";
                            // If hear payment details are not found then in Detials table data is not present Issue in payment Assign part contact them.
                        }
                    } else if ($trnscto == 'Vendor') {
                        $sqlget = mysqli_query($con, "SELECT pay_rqst_id,prjct_name,jobodr_num,subprjct_nm,pay_rqst_id,bmsnm,wrk_dscrptn FROM fin_payment_entry_vendor WHERE payent_id = '$paymentEntId'");
                        $rowGet = mysqli_num_rows($sqlget);
                        $pay_rqst_id = '';
                        if ($rowGet > 0) {
                            while ($fetchGet = mysqli_fetch_object($sqlget)) {
                                $pay_rqst_id = $fetchGet->pay_rqst_id;
                                $prjct_name = $fetchGet->prjct_name;
                                $jobodr_num = $fetchGet->jobodr_num;
                                $subprjct_nm = $fetchGet->subprjct_nm;
                                $pay_rqst_id = $fetchGet->pay_rqst_id;
                                $bmsnmId = $fetchGet->bmsnm;
                                $wrk_dscrptn = $fetchGet->wrk_dscrptn;
                                if ($prjct_name != '' && $prjct_name != '0') {
                                    $pname = $db->shownamefromidAlt("pname", "prj_project", "id=$prjct_name");
                                } else {
                                    $pname = '<font color="red">Not Available</font>';
                                }
                                if ($subprjct_nm != '' && $subprjct_nm != '0') {
                                    $spname = $db->shownamefromidAlt("spname", "prj_subproject", "id=$subprjct_nm");
                                } else {
                                    $spname = '<font color="red">Not Available</font>';
                                }
                                if ($jobodr_num != '' && $jobodr_num != '0') {
                                    $JONo = 'JO - ' . $jobodr_num;
                                } else {
                                    $JONo = '<font color="red">Not Available</font>';
                                }
                                if ($bmsnmId != '' && $bmsnmId != '0') {
                                    $job_type = $db->shownamefromidAlt("joborder_type", "prj_joborder_req", "jon=$jobodr_num");

                                    if ($joborder_type == 1 || $joborder_type == 4 || $joborder_type == 5 || $joborder_type == 7) {
                                        $tablename = 'prj_sub_bms';
                                    } else {
                                        $tablename = 'prj_sub_bms_rate';
                                    }

                                    $bmsnmqr = mysqli_query($con, "SELECT sub_bms FROM `" . $tablename . "` WHERE `id`='$bmsnmId'");
                                    $rowcount = mysqli_num_rows($bmsnmqr);
                                    if ($rowcount > 0 && isset($bmsnmqr)) {
                                        $bmsnm = mysqli_fetch_object($bmsnmqr);

                                        if ($bmsnm->sub_bms != '') {
                                            $bmsNm =  $bmsnm->sub_bms;
                                        } else {
                                            $bmsNm =  "Name Not Available";
                                        }
                                    }
                                } else {
                                    $bmsNm = '<font color="red">Not Available</font>';
                                }
                                if ($wrk_dscrptn == '') {
                                    $wrk_dscrptn = '<font color="red">Not Available</font>';
                                }
                            }

                            echo "<strong>Project Name : </strong> $pname <br>";
                            echo "<strong>Sub-project Name : </strong> $spname <br>";
                            echo "<strong>Job Order Number : </strong> $JONo <br>";
                            echo "<strong>BMS Name : </strong> $bmsNm <br>";
                            echo "<strong>Work Description : </strong> $wrk_dscrptn <br>";
                        } else {
                            echo "<strong>Payment Details Not found v</strong>";
                            // If hear payment details are not found then in Detials table data is not present Issue in payment Assign part contact them.
                        }
                    }
                }
                ?>

            </td>
        </tr>

        <tr class="bg-primary">
            <td colspan="2"><strong>Payment Request Details</strong></td>
        </tr>

        <?php
        if ($trnscto == 'Others') { ?>
            <tr>
                <?php
                if (!empty($preqnum) || !empty($pay_rqst_id)) {
                    $query = "SELECT a.payreq_id,a.oreqnum,a.othrhead,a.prjid,a.subprj_id,a.prtclr,a.reqst_amt,b.organisation_id,b.payreq_dt,b.payreq_status FROM `fin_payment_request_others` a INNER JOIN fin_all_pay_request b ON (a.payreq_id = b.pay_request_id ) WHERE  (a.oreqnum = '$preqnum' OR a.payreq_id = '$pay_rqst_id')";

                    $sqlgetr = mysqli_query($con, $query);

                    if (mysqli_num_rows($sqlgetr) > 0) {
                        while ($fetchData = mysqli_fetch_assoc($sqlgetr)) {
                            $pay_request_id = $fetchData['payreq_id'];
                            $organisation_id = $fetchData['organisation_id'];
                            $pr_num1 = $fetchData['oreqnum'];
                            $payreq_dt1 = $fetchData['payreq_dt'];

                            $payreq_status = $fetchData['payreq_status'];
                            $payreq_amt = $fetchData['reqst_amt'];
                            $prjnm = $fetchData['prjid'];
                            $subprjid = $fetchData['subprj_id'];

                            $othrhead = $fetchData['othrhead'];
                            $prtclr = $fetchData['prtclr'];


                            $orgName = (!empty($organisation_id) && $organisation_id != '0')
                                ? $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$organisation_id")
                                : '<font color="red">Not Available</font>';

                            $prjNm = (!empty($prjnm) && $prjnm != '0')
                                ? $db->shownamefromidAlt('pname', 'prj_project', "id=$prjnm")
                                : '<font color="red">Not Available</font>';

                            $spjName = (!empty($subprjid) && $subprjid != '0')
                                ? $db->shownamefromidAlt('pname', 'prj_project', "id=$subprjid")
                                : '<font color="red">Not Available</font>';

                            if (($prtclr != '' && $prtclr != '0') && ($othrhead != '' && $othrhead != '0')) {
                                $HeadGropup = $db->shownamefromidAlt('subtypenm', 'fin_grouping_subtype', "lnkwith !='Indivisual' AND lnkwith !='' AND id='$othrhead'");

                                $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$othrhead'");

                                $col_nm = 'NA..';
                                if ($sql && mysqli_num_rows($sql) > 0) {
                                    $res = mysqli_fetch_object($sql);
                                    $lnkwith = $res->lnkwith;
                                    $col_nm = $res->col_nm;

                                    if (!empty($col_nm) && ($lnkwith != 'Individual' || $lnkwith != '')) {
                                        $allowedHeads = [1, 2, 3, 10, 38, 65, 66, 67, 78];
                                        $where = in_array($othrhead, $allowedHeads) ? "" : " AND  group_subtype='$othrhd' ";

                                        $qury = mysqli_query($con, "SELECT `id`, `$col_nm` FROM `$lnkwith` WHERE id ='$prtclr'  $where");

                                        if ($qury) {
                                            while ($row = mysqli_fetch_object($qury)) {
                                                $HeadName = $row->$col_nm;
                                            }
                                        } else {
                                            $HeadName = 'Error..';
                                        }
                                    } else {
                                        $HeadName = '<font color="red">Not Available</font>';
                                    }
                                } else {
                                    $HeadName = 'Invalid Other Head';
                                }
                            } else {
                                $HeadGropup = '<font color="red">Not Available</font>';
                                $HeadName = '<font color="red">Not Available</font>';
                            }


                ?>
                            <td>
                                <strong>Request Number:</strong> <?php echo $pr_num1; ?><br>
                                <strong>Request Date:</strong> <?php echo $payreq_dt1; ?><br>
                                <strong>Organisation:</strong> <?php echo $orgName; ?><br>
                                <strong>Project:</strong> <?php echo $prjNm; ?><br>
                                <strong>Sub-project:</strong> <?php echo $spjName; ?><br>
                            </td>
                            <td>
                                <strong>Head Group Name:</strong> <?php echo $HeadGropup; ?><br>
                                <strong>Category Name:</strong> <?php echo $HeadName; ?><br>

                                <strong>Request Amount:</strong> <?php echo $payreq_amt; ?><br>
                                <strong class="text-primary">Request Status:</strong>
                                <?php
                                if ($payreq_status == '1') {
                                    echo 'Approved';
                                } elseif ($payreq_status == '0' || $payreq_status == '2') {
                                    echo 'Pending';
                                } elseif ($payreq_status == '6') {
                                    echo 'Rejected';
                                } elseif ($payreq_status == '3') {
                                    echo 'Rechecked';
                                } elseif ($payreq_status == '4') {
                                    echo 'Hold';
                                } else {
                                    echo 'Unknown';
                                }
                                ?><br>

                            </td>
                <?php
                        }
                    } else {
                        echo "<td colspan='2' class='text-center'>Request Details Not Available</td>";
                    }
                } else {
                    echo "<td colspan='2' class='text-center text-danger'>Pyament Assignemnt RequestRequest Number Not Available</td>";
                }
                ?>
            </tr>

        <?php } else if ($trnscto == 'Vendor') { ?>
            <tr>
                <?php
                if (!empty($preqnum) || !empty($pay_rqst_id)) {
                    $query = "SELECT a.pay_request_id, a.organisation_id, a.pr_num, a.payreq_dt, 
                          b.vendornm, b.prjnm, b.jobodrnum, a.payreq_status,c.subprjid, c.bmsid, c.work_desc, a.payreq_amt  FROM fin_all_pay_request a INNER JOIN fin_payment_request_vendor b ON a.pay_request_id = b.payreq_id INNER JOIN fin_payment_request_vendor_subprj c ON a.pay_request_id = c.payreqid AND b.id = c.vndr_req_id WHERE  (a.pr_num = '$preqnum' OR a.pay_request_id = '$pay_rqst_id')";

                    $sqlgetr = mysqli_query($con, $query);

                    if (mysqli_num_rows($sqlgetr) > 0) {
                        while ($fetchData = mysqli_fetch_assoc($sqlgetr)) {
                            $pay_request_id = $fetchData['pay_request_id'];
                            $organisation_id = $fetchData['organisation_id'];
                            $pr_num1 = $fetchData['pr_num'];
                            $payreq_dt1 = $fetchData['payreq_dt'];
                            $vendornm = $fetchData['vendornm'];
                            $prjnm = $fetchData['prjnm'];
                            $jobodrnum = $fetchData['jobodrnum'];
                            $subprjid = $fetchData['subprjid'];
                            $bmsid = $fetchData['bmsid'];
                            $work_desc1 = $fetchData['work_desc'] ?: '<font color="red">Not Available</font>';
                            $payreq_amt = $fetchData['payreq_amt'];
                            $payreq_status = $fetchData['payreq_status'];

                            // Fetch organisation name
                            $orgName = (!empty($organisation_id) && $organisation_id != '0')
                                ? $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$organisation_id")
                                : '<font color="red">Not Available</font>';

                            // Fetch vendor name
                            $vendornmNm = (!empty($vendornm) && $vendornm != '0')
                                ? $db->shownamefromidAlt('vendor_name', 'prj_vendor', "id=$vendornm")
                                : '<font color="red">Not Available</font>';

                            // Fetch project name
                            $prjNm = (!empty($prjnm) && $prjnm != '0')
                                ? $db->shownamefromidAlt('pname', 'prj_project', "id=$prjnm")
                                : '<font color="red">Not Available</font>';

                            // Fetch sub-project name
                            $spjName = (!empty($subprjid) && $subprjid != '0') ? $db->shownamefromidAlt('spname', 'prj_subproject', "id=$subprjid") : '<font color="red">Not Available</font>';

                            // Fetch job order number
                            $JONo1 = (!empty($jobodrnum) && $jobodrnum != '0') ?  $JONo : '<font color="red">Not Available</font>';

                            // Fetch BMS name
                            $bmsNm1 = '<font color="red">Not Available</font>';
                            if (!empty($bmsid) && $bmsid != '0') {
                                $job_type = $db->shownamefromidAlt("joborder_type", "prj_joborder_req", "jon=$jobodrnum");
                                $tablename = in_array($job_type, [1, 4, 5, 7]) ? 'prj_sub_bms' : 'prj_sub_bms_rate';

                                $bmsnmqr = mysqli_query($con, "SELECT sub_bms FROM `$tablename` WHERE id='$bmsid'");
                                if ($bmsnmqr && ($bmsnm = mysqli_fetch_assoc($bmsnmqr))) {
                                    $bmsNm1 = !empty($bmsnm['sub_bms']) ? $bmsnm['sub_bms'] : 'Name Not Available';
                                }
                            } ?>
                            <td>
                                <strong>Request Number:</strong> <?php echo $pr_num1; ?><br>
                                <strong>Request Date:</strong> <?php echo $payreq_dt1; ?><br>
                                <strong>Organisation:</strong> <?php echo $orgName; ?><br>
                                <strong>Project:</strong> <?php echo $prjNm; ?><br>
                                <strong>Sub-project:</strong> <?php echo $spjName; ?><br>
                            </td>
                            <td>
                                <strong>Vendor Name:</strong> <?php echo $vendornmNm; ?><br>
                                <strong>Job Order Number:</strong> <?php echo $JONo1; ?><br>
                                <strong>BMS Name:</strong> <?php echo $bmsNm1; ?><br>
                                <strong>Work Description:</strong> <?php echo $work_desc1; ?><br>
                                <strong>Request Amount:</strong> <?php echo $payreq_amt; ?><br>
                                <strong class="text-primary">Request Status:</strong>
                                <?php
                                if ($payreq_status == '1') {
                                    echo 'Approved';
                                } elseif ($payreq_status == '0' || $payreq_status == '2') {
                                    echo 'Pending';
                                } elseif ($payreq_status == '6') {
                                    echo 'Rejected';
                                } elseif ($payreq_status == '3') {
                                    echo 'Rechecked';
                                } elseif ($payreq_status == '4') {
                                    echo 'Hold';
                                } else {
                                    echo 'Unknown';
                                }
                                ?><br>

                            </td>
                <?php
                        }
                    } else {
                        echo "<td colspan='2' class='text-center'>Request Details Not Available</td>";
                    }
                } else {
                    echo "<td colspan='2' class='text-center text-danger'>Pyament Assignemnt Request Number Not Available</td>";
                }
                ?>
            </tr>
        <?php } ?>

    </table>

    <?php

} else if (isset($_POST['action']) && $_POST['action'] == "vDbnDtl") {
    $debid = $_REQUEST['debid'];
    $dn_type = $_REQUEST['dn_type'];
    if ($dn_type == 1) $dbtpe = "Quantity Return";
    else if ($dn_type == 2) $dbtpe = "Rate difference";
    else if ($dn_type == 3) $dbtpe = "Cash Discount";
    $usrtype = $_REQUEST['usrtype'];
    if ($usrtype == 1) {
        $colsppn = 11;
        $colsppn2 = 4;
        $user_type_name = "Supplier";
    } else if ($usrtype == 2) {
        $colsppn = 10;
        $colsppn2 = 3;
        $user_type_name = "Vendor";
    } else if ($usrtype == 3) {
        $colsppn = 10;
        $colsppn2 = 3;
        $user_type_name = "Transporter";
    }


    //$dispatchid = $_REQUEST['dispatchid'];
    $creditqry = $db->getRecordsfromDatabase("*", "debit_note_items", "debitnote_id=$debid", "id ASC", "");
    $crednoteqry = $db->getRecordsfromDatabase("*", "debit_notes", "id=$debid", "", "");
    $credcnt = $creditqry->num_rows;

    if ($credcnt > 0) {
        while ($crenoterec = $crednoteqry->fetch_assoc()) {
            $inv_id = $crenoterec['inv_id'];
            $cn_no = $crenoterec['cn_no'];
            $cust_id = $crenoterec['user_id'];
            $prj_id = $crenoterec['prj_id'];
            $sub_prj_id = $crenoterec['sub_prj_id'];
            $creditnote_no = $crenoterec['debit_note_no'];
            if ($creditnote_no == "") $cnno = "XXXXXXXXXXXX";
            else $cnno = $creditnote_no;

            if ($creditnote_no == "") {
                $cnno = "XXXXXXXXXXXX";
                $filename = $user_type_name . "_dbn_" . $inv_id . $cust_id . ".xls";
            } else {
                $cnno = $creditnote_no;
                $filename = $creditnote_no . ".xls";
            }

            header("Content-Disposition: attachment; filename=$filename");
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header("Expires: 0");

            $total_amt = $crenoterec['total_amt'];
            $total_amt_frmt = number_format((float)$total_amt, 2, '.', '');
            $narration = $crenoterec['narration'];
            $narr2 = $crenoterec['narr2'];
            $narr3 = $crenoterec['narr3'];
            $return_date = $crenoterec['return_date'];
            $to_org_id = $crenoterec['org_id'];
            $head_id = $crenoterec['user_type'];
            $status = $crenoterec['status'];
            $created_by = $crenoterec['created_by'];
            $format_return_date = date("d M Y", strtotime($return_date));
            if ($status == 1) {
                $stname = "Finally Approved";
                $ststyle = "success";
            } else if ($status == 2) {
                $stname = "Initially Approved";
                $ststyle = "success";
            } else if ($status == -1) {
                $stname = "! Pending";
                $ststyle = "warning";
            } else {
                $stname = "! Cancelled";
                $ststyle = "danger";
            }

            //======================

            //==========address================
            if ($usrtype == 1) {
                $colsppn = 11;
                $colsppn2 = 4;
                $suppres = $db->getRecordsfromDatabase("supplier_name,supplier_address,sup_tin_no,bilstate", "prj_supplier", "id=$cust_id", "", "");
                while ($supprec = $suppres->fetch_assoc()) {
                    $user_sid = $supprec['bilstate'];
                    $user_name = $supprec['supplier_name'];
                    $user_address = $supprec['supplier_address'];
                    $gstin = $supprec['sup_tin_no'];
                }
                $invoice_no = $db->shownamefromidAlt("challan_no", "fin_inv_proc_supplier", "id=$inv_id");
                $po_no = $db->shownamefromidAlt("po_no", "fin_inv_proc_supplier", "id=$inv_id");
                $billstate = $db->shownamefromidAlt("sid", "pur_address", "id IN(SELECT bill_addrss_id FROM prj_po_order WHERE po_no = '$po_no')");
                //$billstate=$db->shownamefromidAlt("billstate","fin_voucher","id=$inv_id");
            } else if ($usrtype == 2) {
                $colsppn = 10;
                $colsppn2 = 3;
                $compdtlqry2 = $db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no,bilstate", "prj_vendor", "id=$cust_id", "", "");
                while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
                    //$user_sid=$compdtlrec2['bilstate'];
                    $user_name = $compdtlrec2['vendor_name'];
                    $user_address = $compdtlrec2['vendor_address'];
                    $gstin = $compdtlrec2['tin_no'];
                }
                $invoice_no = $db->shownamefromidAlt("invno", "fin_voucher", "id=$inv_id");
                $billstate = $db->shownamefromidAlt("billstate", "fin_voucher", "id=$inv_id");
            } else if ($usrtype == 3) {
                $colsppn = 10;
                $colsppn2 = 3;
                $compdtlqry2 = $db->getRecordsfromDatabase("transport_name,transport_address,gstin,bilstate", "prj_transport", "id=$cust_id", "", "");
                while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
                    //$user_sid=$compdtlrec2['bilstate'];
                    $user_name = $compdtlrec2['transport_name'];
                    $user_address = $compdtlrec2['transport_address'];
                    $gstin = $compdtlrec2['gstin'];
                }
                $invoice_no = $db->shownamefromidAlt("invno", "transport_entry", "id=$inv_id");
                $billstate = $db->shownamefromidAlt("billstate", "transport_entry", "id=$inv_id");
                //$prjname=$db->shownamefromidAlt("pname","prj_project","id=$prj_id");
                //$prjname=ucwords(strtolower($prjname));
                $subprjname = $db->shownamefromidAlt("spname", "prj_subproject", "id=$sub_prj_id");
                $subprjname = ucwords(strtolower($subprjname));
            }

            $compdtlqry = $db->getRecordsfromDatabase("addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "sid=$billstate AND org_id=$to_org_id AND addrss_type='Billing Address' AND status='1'", "", "");
            $orgadd = array();
            while ($compdtlrec = $compdtlqry->fetch_assoc()) {
                $org_gst = $compdtlrec['gst_no'];
                $orgadd[] = $compdtlrec['addrs_1'];
                $orgadd[] = $compdtlrec['addrs_2'];
                $orgadd[] = $compdtlrec['addrs_3'];
            }
            $orgadd = array_filter($orgadd);
            $orgaddress = implode(',', $orgadd);

            // $compdtlqry2=$db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no","prj_vendor","id=$cust_id","","");
            // while($compdtlrec2=$compdtlqry2->fetch_assoc()){
            //     $vendor_name=$compdtlrec2['vendor_name'];
            //     $vendor_address=$compdtlrec2['vendor_address'];
            //     $tin_no=$compdtlrec2['tin_no'];
            // }
            // $vendor_name=ucwords(strtolower($vendor_name));
            // $vendor_address=ucwords(strtolower($vendor_address));
            //==========address================

            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            //$invoice_no=$db->shownamefromidAlt("invno","fin_voucher","id=$dispatchid");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
        }

        if ($dn_type == 3) {
            $colsppn = 7;
            $colsppn2 = 1;
        }

    ?>
        <style type="text/css">
            table,
            td,
            th {
                border: 1px solid black;
                border-collapse: collapse;
                padding: 5px;
                font-size: 12px;
            }

            .alright {
                text-align: right;
            }
        </style>
        <table width="100%" class="table table-bordered">
            <tr>
                <td colspan="<?= $colsppn ?>" align="center"><strong>Debit Note (<?= $dbtpe ?>)</strong></td>
            </tr>
            <tr>
                <td colspan='<?= $colsppn2 ?>'>
                    <strong>Debit Note No : </strong><?= $cnno ?><br>
                    <strong>Credit Note No : </strong><?= $cn_no ?><br>
                    <strong>Debit Note Date : </strong><?= $format_return_date ?><br>
                    <strong>Invoice No : </strong><?= $invoice_no ?><br>
                    <strong>Head : </strong><?= $user_type_name ?><br>
                    <strong>Entered By : </strong><?= $fullname ?>
                    <?php if ($usrtype == 3) { ?><strong>Sub Project : </strong>$subprjname <?php } ?>
                </td>
                <td colspan='3'>
                    <strong>Organisation</strong><br>
                    <?= $organisation ?><br><?= $orgaddress ?><br>
                    <strong>GST No : </strong><?= $org_gst ?>
                </td>
                <td colspan='3'>
                    <strong><?= $user_type_name ?></strong><br>
                    <?= $user_name ?><br><?= $user_address ?><br>
                    <strong>GST No : </strong><?= $gstin ?>
                </td>

            </tr>
        </table>
        <table width="100%" class="table table-bordered">
            <thead>
                <tr>
                    <td colspan="<?= $colsppn ?>" align="center"><strong>Transaction Details</strong></td>
                </tr>
                <tr class="success">
                    <?php if ($dn_type == 3) { ?>
                        <th width="40%" align="center">Particulars</th>
                        <th width="10%" align="center">HSN</th>
                    <?php } else { ?>
                        <th width="5%" align="center">S/N</th>
                        <?php
                        if ($usrtype == 1) { ?>
                            <th width="15%" align="center">Particulars</th>
                            <th width="7%" align="center">HSN</th>
                            <th width="7%" align="center">UOM</th>
                        <?php } else if ($usrtype == 2) { ?>
                            <th width="15%" align="center">Sub Project</th>
                            <th width="14%" align="center">B.M.</th>
                        <?php } else if ($usrtype == 3) { ?>
                            <th width="20%" align="center">Transporting</th>
                            <th width="9%" align="center">HSN</th>
                        <?php }
                        if ($dn_type == 1) { ?>
                            <th width="8%" class="alright">Quantity Returned</th>
                            <th width="8%" class="alright">Rate per Quantity</th>
                        <?php } else if ($dn_type == 2) { ?>
                            <th width="8%" class="alright">Quantity</th>
                            <th width="8%" class="alright">Rate Difference</th>
                    <?php }
                    } ?>
                    <th width="10%" class="alright">Taxable Value</th>
                    <th width="10%" class="alright">IGST</th>
                    <th width="10%" class="alright">CGST</th>
                    <th width="10%" class="alright">SGST</th>
                    <th width="10%" class="alright">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sl = 0;
                $tot_qnt = 0;

                if ($credcnt > 0) {
                    $tot_taxable = 0;
                    $tot_igst = 0;
                    $tot_cgst = 0;
                    $tot_sgst = 0;
                    $tot_gst = 0;
                    while ($creditrec = $creditqry->fetch_assoc()) {
                        $id = $creditrec['id'];
                        $mat_id = $creditrec['mat_id'];
                        if ($dn_type == 3) {
                            $model_name = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$mat_id");
                            $hsn = $creditrec['hsn'];
                        } else {
                            if ($usrtype == 1) {
                                $model_name = $db->shownamefromidAlt("descp", "fin_inv_proc_meterial", "id=$mat_id");
                                $hsn = $creditrec['hsn'];
                                $uom = $creditrec['uom'];
                            } else if ($usrtype == 2) {
                                $sub_mat_id = $creditrec['sub_mat_id'];
                                $model_name = $db->shownamefromidAlt("spname", "prj_subproject", "id=$mat_id");
                                $sub_model_name = $db->shownamefromidAlt("sub_bms", "prj_sub_bms", "id=$sub_mat_id");
                            }
                            if ($usrtype == 3) {
                                $model_name = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$mat_id");
                                $hsn = $creditrec['hsn'];
                            }
                            if ($dn_type == 1) {
                                $ret_qty = $creditrec['ret_qty'];
                                $rate_per_qty = $creditrec['rate_per_qty'];
                            } else if ($dn_type == 2) {
                                $qty = $creditrec['qty'];
                                $rt_diff = $creditrec['rt_diff'];
                            }
                        }
                        $model_name = ucwords(strtolower($model_name));
                        $tot_taxable += $ret_qty_amt = $creditrec['ret_qty_amt'];
                        $igst = $creditrec['igst'];
                        $cgst = $creditrec['cgst'];
                        $sgst = $creditrec['sgst'];
                        if ($igst > 0) $igst_amnt = $igst * $ret_qty_amt / 100;
                        else $igst_amnt = '0.00';
                        if ($cgst > 0) $cgst_amnt = $cgst * $ret_qty_amt / 100;
                        else $cgst_amnt = '0.00';
                        if ($sgst > 0) $sgst_amnt = $sgst * $ret_qty_amt / 100;
                        else $sgst_amnt = '0.00';
                        $igst_amnt = number_format((float)$igst_amnt, 2, '.', '');
                        $cgst_amnt = number_format((float)$cgst_amnt, 2, '.', '');
                        $sgst_amnt = number_format((float)$sgst_amnt, 2, '.', '');
                        $tot_igst += $igst_amnt;
                        $tot_cgst += $cgst_amnt;
                        $tot_sgst += $sgst_amnt;
                        $total = $creditrec['total'];
                        $tot_qnt += $total;
                        $sl++;
                ?>
                        <tr>
                            <?php if ($dn_type == 3) { ?>
                                <td><?= $model_name ?></td>
                                <td><?= $hsn ?></td>
                            <?php } else { ?>
                                <td><?= $sl ?></td>
                                <td><?= $model_name ?></td>
                                <?php if ($usrtype == 1) { ?>
                                    <td><?= $hsn ?></td>
                                    <td><?= $uom ?></td>
                                <?php } else if ($usrtype == 2) { ?>
                                    <td><?= $sub_model_name ?></td>
                                <?php } else if ($usrtype == 3) { ?>
                                    <td><?= $hsn ?></td>
                                <?php }
                                if ($dn_type == 1) { ?>
                                    <td class="alright"><?= $ret_qty ?></td>
                                    <td class="alright"><?= $rate_per_qty ?></td>
                                <?php } else if ($dn_type == 2) { ?>
                                    <td class="alright"><?= $qty ?></td>
                                    <td class="alright"><?= $rt_diff ?></td>
                            <?php }
                            } ?>
                            <td class="alright"><?= $ret_qty_amt ?></td>
                            <td class="alright">
                                <?php if ($igst > 0) echo $igst_amnt . "<br>@" . (int)$igst . "%";
                                else echo $igst; ?>
                            </td>
                            <td class="alright">
                                <?php if ($cgst > 0) echo $cgst_amnt . "<br>@" . (int)$cgst . "%";
                                else echo $cgst; ?>
                            </td>
                            <td class="alright">
                                <?php if ($sgst > 0) echo $sgst_amnt . "<br>@" . (int)$sgst . "%";
                                else echo $sgst; ?>
                            </td>
                            <td class="alright"><?= $total ?></td>
                        </tr>
                    <?php
                    }
                    $tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
                    $tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
                    $tot_igst = number_format((float)$tot_igst, 2, '.', '');
                    $tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
                    $tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
                    $tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
                    $tot_gst = number_format((float)$tot_gst, 2, '.', '');
                    ?>
                    <tr>
                        <td colspan="<?= $colsppn - 5 ?>" class="alright"><strong>Total</strong></td>
                        <td class="alright"><strong><?= $tot_taxable ?></strong></td>
                        <td class="alright"><strong><?= $tot_igst ?></strong></td>
                        <td class="alright"><strong><?= $tot_cgst ?></strong></td>
                        <td class="alright"><strong><?= $tot_sgst ?></strong></td>
                        <td class="alright"><strong><?= $tot_qnt_frmt ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="<?= $colsppn - 1 ?>" class="alright"><strong>Total Taxable</strong></td>
                        <td class="alright"><strong><?= $tot_taxable ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="<?= $colsppn - 1 ?>" class="alright"><strong>Total GST</strong></td>
                        <td class="alright"><strong><?= $tot_gst ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="<?= $colsppn - 1 ?>" class="alright"><strong>Total Amount</strong></td>
                        <td class="alright"><strong><?= $tot_qnt_frmt ?></strong></td>
                    </tr>
                <?php } else { ?>
                    <tr>
                        <td colspan="<?= $colsppn ?>" align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    <?php
    }
} else if (isset($_POST['action']) && $_POST['action'] == "cn_detail") {
    $cn_type = $_POST['cn_type'];
    $credid = $_POST['credid'];
    $dispatchid = $_POST['dispatchid'];
    $colsppn = 11;
    $colsppn2 = 4;
    $colsppn3 = 2;
    $colsppn4 = 5;
    if ($cn_type == 1) $cntpe = "Quantity Return";
    else if ($cn_type == 2) $cntpe = "Rate difference";
    else if ($cn_type == 3) {
        $cntpe = "Cash Discount";
        $colsppn -= 4;
        $colsppn2 = 3;
        $colsppn3 = 2;
        $colsppn4 = 2;
    }
    $creditqry = $db->getRecordsfromDatabase("*", "credit_notes_items", "creditnote_id=$credid", "id DESC", "");
    $crednoteqry = $db->getRecordsfromDatabase("*", "credit_notes", "id=$credid", "", "");
    $credcnt = $creditqry->num_rows;

    if ($credcnt > 0) {
        while ($crenoterec = $crednoteqry->fetch_assoc()) {
            $cust_id = $crenoterec['cust_id'];
            $creditnote_no = $crenoterec['creditnote_no'];
            if ($creditnote_no == "") $filename = "CWCNP" . $dispatchid . $credid . ".xls";
            else $filename = $creditnote_no . ".xls";
            header("Content-Disposition: attachment; filename=$filename");
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header("Expires: 0");

            if ($creditnote_no == "") $cnno = "XXXXXXXXXXXX";
            else $cnno = $creditnote_no;

            $total_amt = $crenoterec['total_amt'];
            $total_amt_frmt = number_format((float)$total_amt, 2, '.', '');
            $narration = $crenoterec['narration'];
            $return_date = $crenoterec['return_date'];
            $to_org_id = $crenoterec['to_org_id'];
            $head_id = $crenoterec['head_id'];
            $status = $crenoterec['status'];
            $created_by = $crenoterec['created_by'];
            $format_return_date = date("d M Y", strtotime($return_date));
            if ($status == 1) {
                $stname = "Approved";
                $ststyle = "success";
            } else if ($status == 2) {
                $stname = "! Rejected";
                $ststyle = "danger";
            } else {
                $stname = "! Pending";
                $ststyle = "warning";
            }

            $do_id = $db->shownamefromidAlt("do_id", "crmwtp_dispatch_details", "id=$dispatchid");
            $po_id = $db->shownamefromidAlt("po_id", "crmwtp_solist", "id=$do_id");
            $company_address = $db->shownamefromidAlt("company_address", "crmwtp_po_details", "id=$po_id");
            $compdtlqry = $db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "id=$company_address AND org_id=$to_org_id AND addrss_type='Billing Address'", "", "");
            while ($compdtlrec = $compdtlqry->fetch_assoc()) {
                $sid = $compdtlrec['sid'];
                $addrs_1 = $compdtlrec['addrs_1'];
                $addrs_2 = $compdtlrec['addrs_2'];
                $addrs_3 = $compdtlrec['addrs_3'];
                $gst_no = $compdtlrec['gst_no'];
            }
            $orgstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$sid");

            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            $invoice_no = $db->shownamefromidAlt("invoice_no", "crmwtp_dispatch_details", "id=$dispatchid");
            $challan_no = $db->shownamefromidAlt("challan_no", "crmwtp_dispatch_details", "id=$dispatchid");
            $custdtlqry = $db->getRecordsfromDatabase("companynm,bilstate,gstin,biladd,bilcity,bilzip,bilcntry", "fin_customers", "id=$cust_id", "", "");
            while ($custdtlrec = $custdtlqry->fetch_assoc()) {
                $companynm = $custdtlrec['companynm'];
                $bilstate = $custdtlrec['bilstate'];
                $gstin = $custdtlrec['gstin'];
                $biladd = $custdtlrec['biladd'];
                $bilcity = $custdtlrec['bilcity'];
                $bilzip = $custdtlrec['bilzip'];
                $bilcntry = $custdtlrec['bilcntry'];
            }
            $custstname = $db->shownamefromidAlt("sname", "crmwtp_state", "id=$bilstate");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
            $subtypenm = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$head_id");
        } ?>
        <style type="text/css">
            table,
            td,
            th {
                border: 1px solid black;
                border-collapse: collapse;
                padding: 5px;
                font-size: 12px;
            }

            .alright {
                text-align: right;
            }
        </style>
        <table width="100%" class="table table-bordered">
            <tr>
                <td colspan="<?= $colsppn ?>" align="center"><strong>CREDIT NOTE (<?= $cntpe ?>)</strong></td>
            </tr>
            <tr>
                <td colspan="<?= $colsppn2 ?>">
                    <strong>Credit Note No : </strong><?= $cnno ?><br>
                    <strong>Invoice No : </strong><?= $invoice_no ?><br>
                    <strong>Challan No : </strong><?= $challan_no ?><br>
                    <strong>Return Date : </strong><?= $format_return_date ?><br>
                    <strong>Entered By : </strong><?= $fullname ?><br>
                </td>
                <td colspan="<?= $colsppn3 ?>">
                    <strong>Organisation</strong><br>
                    <?= $organisation ?><br><?= $addrs_1 ?><br>
                    <?= $addrs_2 ?>, <?= $addrs_3 ?>, <?= $orgstatename ?><br>
                    <strong>GST No : </strong><?= $gst_no ?>
                </td>
                <td colspan="<?= $colsppn4 ?>">
                    <strong>Customer/Company</strong><br>
                    <?= $companynm ?><br><?= $biladd ?><br>
                    <?= $bilcity ?>-<?= $bilzip ?>, <?= $custstname ?>, <?= $bilcntry ?><br>
                    <strong>GST No : </strong><?= $gstin ?>
                </td>

            </tr>
        </table>
        <table width="100%" class="table table-bordered">
            <thead>
                <tr>
                    <td colspan="<?= $colsppn ?>" align="center"><strong>Transaction Details</strong></td>
                </tr>
                <tr class="success">
                    <?php if ($cn_type == 3) { ?>
                        <th width="20%">Particulars</th>
                        <th width="8%">HSN</th>
                    <?php } else { ?>
                        <th width="5%" align="center">S/N</th>
                        <th width="15%">Particulars</th>
                        <th width="8%">HSN</th>
                        <?php if ($cn_type == 1) { ?>
                            <th width="8%" class="alright">Qty Return</th>
                            <th width="6%" align="center">UOM</th>
                            <th width="8%" class="alright">Rate per Qty</th>
                        <?php } else if ($cn_type == 2) { ?>
                            <th width="8%" class="alright">Qty</th>
                            <th width="6%" align="center">UOM</th>
                            <th width="8%" class="alright">Rate Diff</th>
                    <?php }
                    } ?>

                    <th width="10%" class="alright">Taxable Value</th>
                    <th width="10%" class="alright">IGST</th>
                    <th width="10%" class="alright">CGST</th>
                    <th width="10%" class="alright">SGST</th>
                    <th width="10%" class="alright">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sl = 0;
                $tot_qnt = 0;

                if ($credcnt > 0) {
                    $tot_taxable = 0;
                    $tot_igst = 0;
                    $tot_cgst = 0;
                    $tot_sgst = 0;
                    while ($creditrec = $creditqry->fetch_assoc()) {
                        $id = $creditrec['id'];
                        $creditnote_id = $creditrec['creditnote_id'];
                        $mat_id = $creditrec['mat_id'];
                        if ($cn_type == 3) {
                            //$colsppn-=4;
                            $model_name = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$mat_id");
                            $hsn = $creditrec['hsn'];
                        } else {
                            $model_name = $db->shownamefromidAlt("model_name", "crmwtp_product_details", "id=$mat_id");
                            $uom = $db->shownamefromidAlt("uom", "crmwtp_po_items", "po_id=$po_id AND material_id=$mat_id");
                            $hsn = $db->shownamefromidAlt("hsn", "crmwtp_po_items", "po_id=$po_id AND material_id=$mat_id");
                            if ($cn_type == 1) {
                                $ret_qty = $creditrec['ret_qty'];
                                $rate_per_qty = $creditrec['rate_per_qty'];
                            } else if ($cn_type == 2) {
                                $qty = $creditrec['qty'];
                                $rt_diff = $creditrec['rt_diff'];
                            }
                        }

                        //$model_name=$db->shownamefromidAlt("model_name","crmwtp_product_details","id=$mat_id");

                        //$uom=$db->shownamefromidAlt("uom","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
                        //$hsn=$db->shownamefromidAlt("hsn","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
                        //$rate=$db->shownamefromidAlt("rate","crmwtp_po_items","id=$po_id");
                        // $ret_qty=$creditrec['ret_qty'];
                        // $rate_per_qty=$creditrec['rate_per_qty'];
                        $tot_taxable += $ret_qty_amt = $creditrec['ret_qty_amt'];
                        $igst = $creditrec['igst'];
                        if ($igst > 0) {
                            $igst_amnt = ($igst / 100) * $ret_qty_amt;
                            $tot_igst += $igst_amnt = number_format((float)$igst_amnt, 2, '.', '');
                        } else $igst_amnt = '0.00';
                        $cgst = $creditrec['cgst'];
                        if ($cgst > 0) {
                            $cgst_amnt = ($cgst / 100) * $ret_qty_amt;
                            $tot_cgst += $cgst_amnt = number_format((float)$cgst_amnt, 2, '.', '');
                        } else $cgst_amnt = '0.00';
                        $sgst = $creditrec['sgst'];
                        if ($sgst > 0) {
                            $sgst_amnt = ($sgst / 100) * $ret_qty_amt;
                            $tot_sgst += $sgst_amnt = number_format((float)$sgst_amnt, 2, '.', '');
                        } else $sgst_amnt = '0.00';
                        $total = $creditrec['total'];
                        $tot_qnt += $total;
                        $sl++;
                ?>
                        <tr>
                            <?php if ($cn_type == 3) { ?>
                                <td><?= $model_name ?></td>
                                <td><?= $hsn ?></td>
                            <?php } else { ?>
                                <td><?= $sl ?></td>
                                <td><?= $model_name ?></td>
                                <td><?= $hsn ?></td>
                                <?php if ($cn_type == 1) { ?>
                                    <td class="alright"><?= $ret_qty ?></td>
                                    <td><?= $uom ?></td>
                                    <td class="alright"><?= $rate_per_qty ?></td>
                                <?php } else if ($cn_type == 2) { ?>
                                    <td class="alright"><?= $qty ?></td>
                                    <td><?= $uom ?></td>
                                    <td class="alright"><?= $rt_diff ?></td>
                            <?php }
                            } ?>
                            <td class="alright"><?= $ret_qty_amt ?></td>
                            <td class="alright">
                                <?php if ($igst > 0) echo $igst_amnt . "<br>@" . (int)$igst . "%";
                                else echo $igst; ?>
                            </td>
                            <td class="alright">
                                <?php if ($cgst > 0) echo $cgst_amnt . "<br>@" . (int)$cgst . "%";
                                else echo $cgst; ?>
                            </td>
                            <td class="alright">
                                <?php if ($sgst > 0) echo $sgst_amnt . "<br>@" . (int)$sgst . "%";
                                else echo $sgst; ?>
                            </td>
                            <td class="alright"><?= $total ?></td>
                        </tr>
                    <?php
                    }
                    $tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
                    $tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
                    $tot_igst = number_format((float)$tot_igst, 2, '.', '');
                    $tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
                    $tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
                    $tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
                    $tot_gst = number_format((float)$tot_gst, 2, '.', '');
                    ?>
                    <tr>
                        <td colspan="<?= $colsppn - 5 ?>" class="alright"><strong>Total</strong></td>
                        <td class="alright"><strong><?= $tot_taxable ?></strong></td>
                        <td class="alright"><strong><?= $tot_igst ?></strong></td>
                        <td class="alright"><strong><?= $tot_cgst ?></strong></td>
                        <td class="alright"><strong><?= $tot_sgst ?></strong></td>
                        <td class="alright"><strong><?= $tot_qnt_frmt ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="<?= $colsppn - 1 ?>" class="alright"><strong>Total Taxable</strong></td>
                        <td class="alright"><strong><?= $tot_taxable ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="<?= $colsppn - 1 ?>" class="alright"><strong>Total GST</strong></td>
                        <td class="alright"><strong><?= $tot_gst ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="<?= $colsppn - 1 ?>" class="alright"><strong>Total Amount</strong></td>
                        <td class="alright"><strong><?= $tot_qnt_frmt ?></strong></td>
                    </tr>
                <?php } else { ?>
                    <tr>
                        <td colspan="<?= $colsppn ?>" align="center">
                            <strong style="color:red;">! No Record Found</strong>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    <?php
    }
} else if (isset($_POST['action']) && $_POST['action'] == "gstinvlst") {
    $en_je_finv = $_POST['en_je_finv'];
    $fcyear = $_POST['fcyear'];
    $orgnname = $_POST['orgnname'];
    $orggst = $_POST['orggst'];
    $userstatename = $_POST['userstatename'];
    if ($userstatename == "") $userstatename = $_POST['userstname'];
    $en_ledgdtls = base64_decode($en_je_finv);
    $mothwise_gst_ledger = json_decode($en_ledgdtls, true);

    $filename = "gst_invlist.xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    ?>
    <table width="100%" class="table table-bordered">
        <thead>
            <tr class="danger">
                <td colspan="2" align="center">
                    <strong>Period : </strong><?= $fcyear ?>
                </td>
                <td colspan="4" align="center">
                    <strong>Organisation : </strong><?= $orgnname ?>
                </td>
                <td colspan="4" align="center">
                    <strong>State : </strong><?= $userstatename ?>
                </td>
                <td colspan="3" align="center">
                    <strong>GST No : </strong><?= $orggst ?>
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <strong>Input GST</strong>
                </td>
                <td colspan="11" align="center">
                </td>
            </tr>
            <tr class="success">
                <th>S/N</th>
                <th>Party/ Dept</th>
                <th>Type</th>
                <th>State</th>
                <th>GST</th>
                <th>Invoice No.</th>
                <th>Invoice Date.</th>
                <th style="text-align: right;">Invoice Value</th>
                <th style="text-align: right;">Basic Value</th>
                <th style="text-align: right;">CGST</th>
                <th style="text-align: right;">SGST</th>
                <th style="text-align: right;">IGST</th>
                <th style="text-align: right;">Total GST</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sl = 0;

            $all_invamnt = 0;
            $all_taxableamnt = 0;
            $all_totcgst = 0;
            $all_totsgst = 0;
            $all_totigst = 0;
            $all_totgst = 0;
            foreach ($mothwise_gst_ledger as $key => $dtls) {
                $type = $dtls['type'];
                if ($type == 1 || $type == 2 || $type == 3 || $type == 5) {
                    $id = $dtls['id'];
                    $username = $dtls['username'];
                    $username = ucwords(strtolower($username));
                    $bilstate = $dtls['bilstate'];
                    $billstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$bilstate");
                    $gstno = $dtls['gstno'];
                    $invoice_no = $dtls['invoice_no'];
                    $all_totgst += $ipgst = $dtls['ipgst'];
                    $all_invamnt += $invamnt = $dtls['invamnt'];
                    $createddate = $dtls['createddate'];
                    $invtype = $dtls['invtype'];
                    $all_taxableamnt += $taxableamnt = $dtls['taxableamnt'];
                    $all_totcgst += $totcgst = $dtls['totcgst'];
                    $all_totsgst += $totsgst = $dtls['totsgst'];
                    $all_totigst += $totigst = $dtls['totigst'];
                    //$all_totgst+=$totgst=$dtls['totgst'];

                    $ipgst = number_format((float)$ipgst, 2, '.', '');
                    $taxableamnt = number_format((float)$taxableamnt, 2, '.', '');
                    $totcgst = number_format((float)$totcgst, 2, '.', '');
                    $totsgst = number_format((float)$totsgst, 2, '.', '');
                    $totigst = number_format((float)$totigst, 2, '.', '');
                    $totgst = number_format((float)$totgst, 2, '.', '');

                    $sl++;
            ?>
                    <tr>
                        <td><?= $sl ?></td>
                        <td><?= $username ?></td>
                        <td><?= $invtype ?></td>
                        <td><?= $billstatename ?></td>
                        <td><?= $gstno ?></td>
                        <td><?= $invoice_no ?></td>
                        <td><?= $createddate ?></td>
                        <td align="right"><?= $invamnt ?></td>
                        <td align="right"><?= $taxableamnt ?></td>
                        <td align="right"><?= $totcgst ?></td>
                        <td align="right"><?= $totsgst ?></td>
                        <td align="right"><?= $totigst ?></td>
                        <td align="right"><?= $ipgst ?></td>
                    </tr>
                <?php
                }
            }
            if ($sl > 0) {
                $all_invamnt = number_format((float)$all_invamnt, 2, '.', '');
                $all_taxableamnt = number_format((float)$all_taxableamnt, 2, '.', '');
                $all_totcgst = number_format((float)$all_totcgst, 2, '.', '');
                $all_totsgst = number_format((float)$all_totsgst, 2, '.', '');
                $all_totigst = number_format((float)$all_totigst, 2, '.', '');
                $all_totgst = number_format((float)$all_totgst, 2, '.', '');
                ?>
                <tr>
                    <td colspan="7" align="right"><strong>TOTAL</strong></td>
                    <td align="right"><strong><?= $all_invamnt ?></strong></td>
                    <td align="right"><strong><?= $all_taxableamnt ?></strong></td>
                    <td align="right"><strong><?= $all_totcgst ?></strong></td>
                    <td align="right"><strong><?= $all_totsgst ?></strong></td>
                    <td align="right"><strong><?= $all_totigst ?></strong></td>
                    <td align="right"><strong><?= $all_totgst ?></strong></td>
                </tr>
            <?php } else { ?>
                <tr>
                    <td colspan="13" align="center" style="color: red;">! Record Not Found</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <table width="100%" class="table table-bordered">
        <thead>
            <tr>
                <td colspan="2" align="center">
                    <strong>Output GST</strong>
                </td>
                <td colspan="11" align="center"></td>
            </tr>
            <tr class="success">
                <th>S/N</th>
                <th>Party/ Dept</th>
                <th>Type</th>
                <th>State</th>
                <th>GST</th>
                <th>Invoice No.</th>
                <th>Invoice Date.</th>
                <th style="text-align: right;">Invoice Value</th>
                <th style="text-align: right;">Basic Value</th>
                <th style="text-align: right;">CGST</th>
                <th style="text-align: right;">SGST</th>
                <th style="text-align: right;">IGST</th>
                <th style="text-align: right;">Total GST</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sl2 = 0;

            $all_invamnt = 0;
            $all_taxableamnt = 0;
            $all_totcgst = 0;
            $all_totsgst = 0;
            $all_totigst = 0;
            $all_totgst = 0;
            foreach ($mothwise_gst_ledger as $key => $dtls) {
                $type = $dtls['type'];
                if ($type == 11) {
                    $id = $dtls['id'];
                    $invoice_no = $dtls['invoice_no'];
                    $username = $dtls['username'];
                    $username = ucwords(strtolower($username));
                    $bilstate = $dtls['bilstate'];
                    $billstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$bilstate");
                    $gstno = $dtls['gstno'];
                    $all_invamnt += $invamnt = $dtls['invamnt'];
                    $createddate = $dtls['createddate'];
                    $invtype = $dtls['invtype'];
                    $all_taxableamnt += $taxableamnt = $dtls['taxableamnt'];
                    $all_totcgst += $totcgst = $dtls['totcgst'];
                    $all_totsgst += $totsgst = $dtls['totsgst'];
                    $all_totigst += $totigst = $dtls['totigst'];
                    $all_totgst += $totgst = $dtls['totgst'];

                    $invamnt = number_format((float)$invamnt, 2, '.', '');
                    $taxableamnt = number_format((float)$taxableamnt, 2, '.', '');
                    $totcgst = number_format((float)$totcgst, 2, '.', '');
                    $totsgst = number_format((float)$totsgst, 2, '.', '');
                    $totigst = number_format((float)$totigst, 2, '.', '');
                    $totgst = number_format((float)$totgst, 2, '.', '');

                    $sl2++;
            ?>
                    <tr onclick="invdetails(<?= $id ?>,<?= $type ?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
                        <td><?= $sl2 ?></td>
                        <td><?= $username ?></td>
                        <td><?= $invtype ?></td>
                        <td><?= $billstatename ?></td>
                        <td><?= $gstno ?></td>
                        <td><?= $invoice_no ?></td>
                        <!-- <td><a onclick="showvendorledger(<?= $id ?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?= $vendor_name ?></a></td> -->
                        <td><?= $createddate ?></td>
                        <td align="right"><?= $invamnt ?></td>
                        <td align="right"><?= $taxableamnt ?></td>
                        <td align="right"><?= $totcgst ?></td>
                        <td align="right"><?= $totsgst ?></td>
                        <td align="right"><?= $totigst ?></td>
                        <td align="right"><?= $totgst ?></td>
                    </tr>
                <?php
                }
            }

            if ($sl2 > 0) {
                $all_invamnt = number_format((float)$all_invamnt, 2, '.', '');
                $all_taxableamnt = number_format((float)$all_taxableamnt, 2, '.', '');
                $all_totcgst = number_format((float)$all_totcgst, 2, '.', '');
                $all_totsgst = number_format((float)$all_totsgst, 2, '.', '');
                $all_totigst = number_format((float)$all_totigst, 2, '.', '');
                $all_totgst = number_format((float)$all_totgst, 2, '.', '');
                ?>
                <tr>
                    <td colspan="7" align="right"><strong>TOTAL</strong></td>
                    <td align="right"><strong><?= $all_invamnt ?></strong></td>
                    <td align="right"><strong><?= $all_taxableamnt ?></strong></td>
                    <td align="right"><strong><?= $all_totcgst ?></strong></td>
                    <td align="right"><strong><?= $all_totsgst ?></strong></td>
                    <td align="right"><strong><?= $all_totigst ?></strong></td>
                    <td align="right"><strong><?= $all_totgst ?></strong></td>
                </tr>
            <?php } else { ?>
                <tr>
                    <td colspan="13" align="center" style="color: red;">! Record Not Found</td>
                </tr>
            <?php }
            ?>
        </tbody>
    </table>

    <table class="table table-hover table-bordered" id="mdfr2" width="100%">
        <thead>
            <tr>
                <td colspan="2" align="center">
                    <strong>Payments</strong>
                </td>
                <td colspan="4" align="center"></td>
            </tr>
            <tr class="success">
                <th>S/N</th>
                <th>Type</th>
                <th>Reference</th>
                <th>Particulars</th>
                <th>Payment Date</th>
                <th style="text-align: right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php

            //if($credcnt>0){
            $sl2 = 0;

            $all_invamnt = 0;
            $all_taxableamnt = 0;
            $all_totcgst = 0;
            $all_totsgst = 0;
            $all_totigst = 0;
            $all_totgst = 0;
            foreach ($mothwise_gst_ledger as $key => $dtls) {
                $type = $dtls['type'];
                if ($type == 6) {
                    $id = $dtls['id'];
                    $invoice_no = $dtls['invoice_no'];
                    $username = $dtls['username'];
                    $username = ucwords(strtolower($username));
                    $bilstate = $dtls['bilstate'];
                    $billstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$bilstate");
                    $gstno = $dtls['gstno'];
                    $all_invamnt += $invamnt = $dtls['invamnt'];
                    $createddate = $dtls['createddate'];
                    $invtype = $dtls['invtype'];
                    $all_taxableamnt += $taxableamnt = $dtls['taxableamnt'];
                    $all_totgst += $totgst = $dtls['totgst'];

                    $invamnt = number_format((float)$invamnt, 2, '.', '');
                    $taxableamnt = number_format((float)$taxableamnt, 2, '.', '');
                    $totgst = number_format((float)$totgst, 2, '.', '');

                    $sl2++;
            ?>
                    <tr onclick="pmtdetails(<?= $id ?>,<?= $type ?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
                        <td><?= $sl2 ?></td>
                        <td><?= $invtype ?></td>
                        <td><?= $invoice_no ?></td>
                        <td><?= $username ?></td>
                        <td><?= $createddate ?></td>
                        <td align="right"><?= $invamnt ?></td>
                    </tr>
                <?php
                }
            }

            if ($sl2 > 0) {
                $all_invamnt = number_format((float)$all_invamnt, 2, '.', '');
                $all_taxableamnt = number_format((float)$all_taxableamnt, 2, '.', '');
                $all_totgst = number_format((float)$all_totgst, 2, '.', '');
                ?>
                <tr>
                    <td colspan="5" align="right"><strong>TOTAL</strong></td>
                    <td align="right"><strong><?= $all_totgst ?></strong></td>
                </tr>
            <?php } else { ?>
                <tr>
                    <td colspan="6" align="center" style="color: red;">! Record Not Found</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php
} else if (isset($_POST['action']) && $_POST['action'] == "gstlist4ledgr") {
    $en_en_ledgdtls = $_POST['en_en_ledgdtls'];
    $en_ledgdtls = base64_decode($en_en_ledgdtls);
    $ledgdtls = json_decode($en_ledgdtls, true);
    //echo'<pre>';print_r($ledgdtls);echo"</pre>";
    $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    $credcnt = count($filter_ledg_array);

    $orgnname = $_POST['orgnname'];
    $orggst = $_POST['orggst'];
    $userstatename = $_POST['userstatename'];

    $filename = "gst_report" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
?>
    <table width="100%" class="table table-bordered">
        <thead>
            <tr>
                <td colspan="3">
                    <strong>GST Finance Report</strong>
                </td>
                <td colspan="1">
                    <strong>Organisation : </strong><?= $orgnname ?>
                </td>
            </tr>
            <tr class="info">
                <th class="addrs1" style="text-align:center;">S/N</th>
                <th class="addrs2">State</th>
                <th class="addrs2">GST No.</th>
                <th class="addrs2" style="text-align: right;">Balance</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($credcnt > 0) {
                $sl = 0;
                $all_cumm = 0;
                foreach ($filter_ledg_array as $orggst => $invlist) {
                    $totcumm = 0;
                    foreach ($invlist as $invrec) {
                        $orgsid = $invrec['orgsid'];
                        $totcumm = $invrec['cumm'];
                    }
                    $all_cumm += $totcumm;
                    $en_invlist = json_encode($invlist);
                    $en_en_invlist = base64_encode($en_invlist);
                    if (isset($orgsid) && $orgsid > 0) $userstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$orgsid");
                    else $userstatename = '';
                    $totcumm = number_format((float)$totcumm, 2, '.', '');
                    $sl++;
            ?>
                    <tr>
                        <td><?= $sl ?></td>
                        <td><?= $userstatename ?></td>
                        <td><?= $orggst ?></td>
                        <td><?= $totcumm ?></td>
                    </tr>
            <?php
                }
            }
            $all_cumm = number_format((float)$all_cumm, 2, '.', '');
            ?>
            <tr>
                <td colspan="3" align="right"><strong>TOTAL</strong></td>
                <td align="right"><strong><?= $all_cumm ?></strong></td>
            </tr>
        </tbody>
    </table>
<?php
} else if (isset($_POST['action']) && $_POST['action'] == "gstmonthwiserpt") {
    $en_en_mothwise_gst_ledger = $_POST['encen_mothwise_gst_ledger'];
    $en_mothwise_gst_ledger = base64_decode($en_en_mothwise_gst_ledger);
    $mothwise_gst_ledger = json_decode($en_mothwise_gst_ledger, true);
    $orgnname = $_POST['orgnname'];
    $orggst = $_POST['orggst'];
    $userstatename = $_POST['userstatename'];
    $fcyear = $_POST['fcyear'];

    $filename = "gst_monthwise" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
?>
    <table class="table table-hover table-bordered" id="mdfr" width="100%">
        <thead>
            <tr>
                <td colspan="1" align="center">
                    <strong>Period : </strong><?= $fcyear ?>
                </td>
                <td colspan="2" align="center">
                    <strong>Organisation : </strong><?= $orgnname ?>
                </td>
                <td colspan="2" align="center">
                    <strong>State : </strong><?= $userstatename ?>
                </td>
                <td colspan="2" align="center">
                    <strong>GST No : </strong><?= $orggst ?>
                </td>
            </tr>
            <tr class="info">
                <th width="2%">S/N</th>
                <th width="10%">Month</th>
                <th width="16%" style="text-align: right;">Opening Balance</th>
                <th width="16%" style="text-align: right;">Input GST</th>
                <th width="16%" style="text-align: right;">Output GST</th>
                <th width="16%" style="text-align: right;">Payments</th>
                <th width="16%" style="text-align: right;">Cummulative</th>
            </tr>
        </thead>
        <tbody>
            <?php

            //if($credcnt>0){
            $sl = 0;

            $all_ipgst = 0;
            $all_opgst = 0;
            $all_cumm = 0;
            $cumm = '0.00';
            foreach ($mothwise_gst_ledger as $datekey => $finv) {

                if ($finv != '') {
                    $tot_ipgst = 0;
                    $tot_opgst = 0;
                    $tot_pmt = 0;
                    foreach ($finv as $key => $custrec) {
                        if ($custrec['type'] == 6) {
                            $tot_pmt += $custrec['ipgst'];
                        } else if ($custrec['type'] == 11) {
                            $tot_opgst += $custrec['opgst'];
                        } else {
                            $tot_ipgst += $custrec['ipgst'];
                        }
                    }
                    $all_ipgst += $tot_ipgst;
                    $all_opgst += $tot_opgst;
                    $all_pmt += $tot_pmt;
                    $cnt = count($finv);
                    $cumm = $finv[$cnt - 1]['cumm'];
                    $all_cumm += $cumm;
                } else {
                    $tot_ipgst = '';
                    $tot_opgst = '';
                    $tot_pmt = '';
                    //$cumm='';
                }

                if ($sl == 0) {
                    $obbb = $cumm + $tot_opgst - $tot_ipgst - $tot_pmt;
                }

                if ($tot_ipgst != '') $tot_ipgst = number_format((float)$tot_ipgst, 2, '.', '');
                if ($tot_opgst != '') $tot_opgst = number_format((float)$tot_opgst, 2, '.', '');
                if ($tot_pmt != '') $tot_pmt = number_format((float)$tot_pmt, 2, '.', '');
                if ($cumm != '') $cumm = number_format((float)$cumm, 2, '.', '');
                $sl++;
            ?>
                <tr>
                    <td align="center"><?= $sl ?></td>
                    <td><?= $datekey ?></td>
                    <td align="right"><?php if ($sl == 1) echo $obbb; ?></td>
                    <td align="right"><?php if ($tot_ipgst != '') echo $tot_ipgst;
                                        else echo '0.00'; ?></td>
                    <td align="right"><?php if ($tot_opgst != '') echo $tot_opgst;
                                        else echo '0.00'; ?></td>
                    <td align="right"><?php if ($tot_pmt != '') echo $tot_pmt;
                                        else echo '0.00'; ?></td>
                    <td align="right"><?php if ($cumm != '') echo $cumm;
                                        else echo '0.00'; ?></td>
                </tr>
            <?php

            } ?>
        </tbody>
    </table>
<?php
}

?>