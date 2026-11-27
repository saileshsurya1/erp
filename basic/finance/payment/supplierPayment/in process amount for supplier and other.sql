in process amount for supplier and other.
==============================================
$sql = " SELECT x.id AS EntId,  $paid_amount_column AS PaidAmnt,   y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$suplr_id'  AND y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat NOT IN ('3', '6') GROUP BY y.id";

// Calculate for 'Supplier'
$supplierAmounts = calculateAssignedAmounts('fin_payment_entry_supplier', 'suplrnm', $suplr_id, 'Supplier', 'r.transac_amt', '', $con);

// Calculate for 'Others' (Work Supplier)
$otherAmounts = calculateAssignedAmounts('fin_payment_entry_others', 'particlr', $suplr_id, 'Others', 'x.paid_othr_amt', "AND x.othrhd='1'", $con);

From This function this two will returns.
--------------------------------------------
'TotPendingPayReq' => 0, //# Total Pending  Request ( !=6, !=1)
'TotApprovePayReq' => 0,    //# Total Approve Payment Request  (=1)
===============================================

// Adjustment Entry Part = Work Supplier (Debits)
$sqAdjustmentReq = mysqli_query($con, "SELECT SUM(a.dbt) AS sum_for_pending FROM adjustment_entry_details a  INNER JOIN adjustment_entry b ON b.id = a.adj_id  WHERE a.inv_typ = '1' AND a.dc_typ = '1' AND a.nm = '$suplr_id'  AND b.status NOT IN ('1', '6')  GROUP BY a.nm");
$variablesSplrFiltr['ReqPendingAmountAdj']
================================================

// Journal Expense Request Part = Work Supplier
$sqJrnalExpReq = mysqli_query($con, "SELECT SUM(a.amount) AS sum_for_pending  FROM exp_journal_expenditure a  INNER JOIN exp_journal_entry b ON b.id = a.journal_id  WHERE a.expense_reasons = '1'  AND a.expense_reasons_subgroup = '$suplr_id'  AND b.finl_aprvl IN ('0', '3','9')  GROUP BY a.expense_reasons_subgroup");
$variablesSplrFiltr['ReqPendingAmountJrnlExp']

Total Inprocess calculation
-----------------------------------------
$variablesSplrFiltr['TotInprocss4Supplier'] = number_format((float)$variablesSplrFiltr['TotPendingPayReq'] +(float)$variablesSplrFiltr['TotPendingPayAssign'] +(float)$variablesSplrFiltr['ReqPendingAmountAdj'] +(float)$variablesSplrFiltr['ReqPendingAmountJrnlExp'] +(float)$variablesSplrFiltr['TotPending4BankImport'] +(float)$variablesSplrFiltr['DirectDebitPendingPay'],2,'.','');

=================================================
Modal Datapage query
=================================================

PR0243-S  == Payment Request Pending (Supplier)
PA01-S  ==   Payment Assignment Pending (Supplier)
PBNK-S  == Banking Import Pending (Supplier)
JEPR03-S  == Jounranal Expense Request Pending (Jounrla Expense)
ADI03-S  ==  Adjustment  Request Pending (Adjustment)
DDP-S  == Direct Debit payment Pending (PO with Ledger)

<?php if ($subAction == 'PR0243-S') {

    $sql34Supplier = mysqli_query($con, "SELECT x.id,x.pr_num,x.payreq_dt,x.payreq_amt,x.request_for,o.organisation, mstr.fullname,a.prjctnm,p.pname FROM fin_all_pay_request x LEFT JOIN fin_payment_request y ON y.id = x.pay_request_id LEFT JOIN fin_payment_request_supplier a ON a.payreq_id = x.pay_request_id LEFT JOIN prj_supplier z ON x.party_name = z.id LEFT JOIN prj_organisation o ON o.id = x.organisation_id LEFT JOIN mstr_emp mstr ON mstr.id = x.payreq_by_id INNER JOIN prj_project p ON p.id = a.prjctnm WHERE x.payreq_status NOT IN ('1','6') AND  x.request_for LIKE 'Supplier' AND x.party_name = '$suplirid' $extraCondition ");

    $sql34Other = mysqli_query($con, "SELECT y.payreq_id, x.request_for, y.oreqnum, y.prjid, y.subprj_id, y.prtclr, x.payreq_dt, x.payreq_amt, x.payreq_status, x.payreq_by_id, m.fullname FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_others` y ON y.payreq_id = x.pay_request_id INNER JOIN mstr_emp m ON (m.id = x.payreq_by_id) WHERE x.payreq_status NOT IN ('1','6') AND  x.request_for LIKE 'Others' AND y.`othrhead` = '1' AND y.prtclr='$suplirid' ");  // mapping done from request

<?php
} else if ($subAction == 'PA01-S') { ?>


                $sql = " SELECT x.id AS EntId,  x.$paid_amount_column AS PaidAmnt,   y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,x.other_charges_id,x.other_charge_amt,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate, y.payee_nm  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$suplirid'  AND y.trnscto = '$request_for' $adionlCondition AND y.trnsc_type = 'Debit'  AND y.pay_approval_stat IN ('0', '1')";
        }
else if ($subAction == 'PBNK-S') {
    $sqlBnkimpSupplier = mysqli_query($con, "SELECT f.id, f.pay_request_id, f.pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.splrnm, m.fullname FROM fin_all_pay_request f LEFT JOIN fin_payment_request_supplier x ON f.pay_request_id = x.payreq_id LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id WHERE f.request_for LIKE '%Supplier%' AND f.payreq_status = '1' AND f.payreq_dt > '2024-01-01' AND x.splrnm = '$suplirid' AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_supplier b INNER JOIN fin_payment_entry u ON (u.id = b.payent_id) WHERE f.pay_request_id = b.pay_rqst_id AND u.trnsc_type ='Debit' AND u.pay_approval_stat NOT IN ('3','6')) ");

    $sqlBnkimpOthr = mysqli_query($con, "SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for, a.payreq_amt, a.payreq_status, b.id, b.othrhead, b.prtclr, b.reqst_amt as FromOthReqAmt, m.fullname FROM `fin_all_pay_request` a LEFT JOIN `fin_payment_request_others` b ON (a.pay_request_id = b.payreq_id) LEFT JOIN `mstr_emp` m ON (m.id= a.payreq_by_id) WHERE `request_for` LIKE 'Others' AND a.payreq_status = '1' AND a.payreq_dt > '2024-01-01' AND b.othrhead ='1' AND b.prtclr = '$suplirid' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_others y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)  WHERE a.pay_request_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') ");

<?php
} else if ($subAction == 'DDP-S') {?>
    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
        <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
            <tr class="bg-success" id="disp1">
                <th class="text-center" id="sl">Sl. No</th>
                <th class="text-center" id="RqTyp">Req. Type</th>
                <th class="text-center" id="RqNo">Req. No.</th>
                <th class="text-center" id="org">Organiation</th>
                <th class="text-center" id="pnm">Project</th>
                <th class="text-center" id="spnm">Sub-Project</th>
                <th class="text-center" id="">Particular</th>
                <th class="text-center" id="raAmnt">Req. Amount</th>
                <th class="text-center" id="crBy">Created By</th>
                <th class="text-center" id="crDt">Created Dt.</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $resultjurnl = mysqli_query($con, "SELECT x.id AS DirectId, x.*, a.fullname, b.organisation, c.pname, d.spname FROM `fin_direct_payments` x INNER JOIN mstr_emp a ON (x.createdBy = a.id) INNER JOIN prj_organisation b ON (x.orgId = b.id) INNER JOIN prj_project c ON (x.prjid = c.id) INNER JOIN prj_subproject d ON (x.sprjid= d.id) WHERE x.id IS NOT NULL AND x.status NOT IN ('1','6') AND paymentType_code IN('4','5') AND paymentLedgerTo_no ='" . $suplirid . "'  ORDER BY x.id DESC ");
            $d = 0;
            $totlmnt = 0;
            if (mysqli_num_rows($resultjurnl) > 0) {
                while ($fetchp = $resultjurnl->fetch_object()) {
                    $d++;
                    $paymentType = $fetchp->paymentType;
                    $CrbyId = $fetchp->createdBy;
                    $createdDt = $fetchp->createdDt;
                    $reqNo = $fetchp->reqNo;
                    $paymentTypTo_no = $fetchp->paymentTypTo_no;  // PO number or JO NUmber
                    $paymentLedgerTo = $fetchp->paymentLedgerTo;  // it will know tthat prj_venodr, prj_supplier
                    $paymentLedgerTo_no = $fetchp->paymentLedgerTo_no; // table id 
                    $paymentLdrHdId = $fetchp->paymentLdrHdId;
                    $paymentType_code = $fetchp->paymentType_code;
                    $reqAmount = $fetchp->reqAmount;
                    $status = $fetchp->status;
                    $stageNo = $fetchp->stageNo;
                    $fullname = $fetchp->fullname;
                    $organisation = $fetchp->organisation;
                    $pname = $fetchp->pname;
                    $spname = $fetchp->spname;
                    $headName = $db->shownamefromidAlt('subtypenm', 'fin_grouping_subtype', "id=$paymentLdrHdId");
                    $col_nm = $db->shownamefromidAlt('col_nm', 'fin_grouping_subtype', "id=$paymentLdrHdId");
                    $partcularNm = $db->shownamefromidAlt("$col_nm", "$paymentLedgerTo", "id=$paymentLedgerTo_no");

                    $created_on = date('d-m-Y H:i:s', strtotime($createdDt)); ?>
                    <tr>
                        <td class="text-center"><?php echo  $d; ?></td>
                        <td class="text-center"><?php echo  $paymentType; ?></td>
                        <td class="text-center"><?php echo  $reqNo; ?></td>
                        <td class="text-center"><?php echo  $organisation; ?></td>
                        <td class="text-center"><?php echo  $pname; ?></td>
                        <td class="text-center"><?php echo  $spname; ?></td>
                        <td class="text-center"><?php echo  $partcularNm; ?></td>
                        <td class="text-right"><?php echo  $db->formatIndianCurrencySP($reqAmount, 1); ?></td>
                        <td class="text-center"><?php echo  $fullname; ?></td>
                        <td class="text-center"><?php echo  $created_on; ?></td>
                    </tr>
                <?php
                    $totlmnt += $reqAmount;
                }
                ?>
            <?php
            } else {
                echo '<tr><td colspan="10" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
            }
            ?>
        </tbody>
        <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
            <tr>
                <th colspan="7" class="text-right" style="font-weight:bold;">Grand Total</th>
                <th colspan="3" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($totlmnt, '1'); ?></th>
            </tr>
        </tfoot>
    </table>
<?php } else if ($subAction == 'JEPR03-S') {
    $sql34Adj = mysqli_query($con, "SELECT b.ref_no,b.dt,b.organisation,b.total_amount, m.fullname,  a.amount AS sum_for_pendin FROM exp_journal_expenditure a INNER JOIN exp_journal_entry b ON b.id = a.journal_id INNER JOIN mstr_emp m ON (m.id = b.entered_by) WHERE a.expense_reasons = '1' AND a.expense_reasons_subgroup = '$suplirid' AND b.finl_aprvl IN ('0', '3','9')");
<?php
} else if ($subAction == 'ADI03-S') {
    $sql34Adj = mysqli_query($con, "SELECT b.adj_no,b.entry_date,b.enterby, a.dbt AS sum_for_pendin FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON b.id = a.adj_id WHERE a.inv_typ = '1' AND a.dc_typ = '1' AND a.nm = '$suplirid' AND b.status NOT IN ('1', '6') ");
<?php
} ?>

