<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);
$sessionid = $_SESSION['ERP_SESS_ID'];

ini_set('display_errors', 1);
 ini_set('display_startup_errors', 1);
 error_reporting(E_ALL);
 
$action = $_REQUEST['action'];

if ($action == "fingroupingheads") {?>
     <select name="OtherOption" id="OtherOption" class="form-control select2" onchange="LoadSuboption()">
        <option value="">Select Option</option>
        <?php
        $sqlquery = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype WHERE undergrp='Type' and grptypnm='3' and status='1' and lnkwith = 'prj_creditor' ");
        $sl = 0;
        while ($row = mysqli_fetch_object($sqlquery)) {
            $id = $row->id;
            $subtypenm = $row->subtypenm;
            $subtypenm = ucwords(strtolower($subtypenm)); ?>
            <option value="<?php echo $id; ?>"><?php echo  $subtypenm; ?></option>
        <?php } ?>

    </select>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
<?php
} else if ($action == "OtherSubOption") {
    $OtherOptionVal = $_REQUEST['OtherOptionVal'];
    $sqlQuery = $db->getRecordsfromDatabase("id,companynm", "prj_creditor", "group_subtype='$OtherOptionVal'", "companynm ASC", ""); ?>
    <select name="custid" id="custid" class="form-control select2 companynm" onchange="userfilter()">
        <option value="">Select Name</option>
        <?php $sl = 0;
        while ($rowData = $sqlQuery->fetch_assoc()) {
            $id = $rowData['id'];
            $companynm = $rowData['companynm'];
            $companynm = ucwords(strtolower($companynm));
        ?>
            <option value="<?php echo $id; ?>"><?php echo $companynm; ?></option>
        <?php } ?>
    </select>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
<?php
} else if ($action == "Otherlist4ledger") {
    $GrpFilter = $_REQUEST['GrpFilter'];
    $orgns = $_REQUEST['orgns'];
    $custid = $_REQUEST['custid'] ?? '';
    $fmdate = $_REQUEST['fdts'];
    $fdts = date("Y-m-d", strtotime($fmdate));
    $todate = $_REQUEST['tdts'];
    $tdts = date("Y-m-d", strtotime($todate));


    $DirctDPayOrgFilter = $orgns == 1000 ? "" : " AND x.orgId='$orgns'";
    $AdjOrgFilter = $orgns == 1000 ? "" : " AND a.org_id='$orgns'";
    $OthPayOrgFilter = $orgns == 1000 ? "" : " AND a.orgnsn_name='$orgns'";
    $pattyPayOrgFilter = $orgns == 1000 ? "" : " AND b.organ_id='$orgns'";
    $RentPayOrgFilter = $orgns == 1000 ? "" : " AND a.orgnsn_name='$orgns'";
    $JourExpPayOrgFilter = $orgns == 1000 ? "" : " AND a.organisation='$orgns'";
    $BnkrUpdateOrgFilter = $orgns == 1000 ? "" : " AND b.organ_id='$orgns'";
    $BillDiscountPayOrgFilter = $orgns == 1000 ? "" : " AND b.organ_id='$orgns'";
    $PenaltyOrgFilter = $orgns == 1000 ? "" : " AND a.organization_name = '$orgns'";
    $WaveoffOrgFilter = $orgns == 1000 ? "" : " AND a.organization_name = '$orgns'";

    $subtypenmiDFilter = $GrpFilter != '' ? " AND f.id = '$GrpFilter'" : "";
    $NameFilter = $custid != '' ? " AND p.id = '$custid'" : "";


    $query = " SELECT p.id AS companynmid, p.companynm, p.gstin, p.pan_or_tan_prefer, p.tan, p.pan_attach,p.pan, f.subtypenm, f.id AS subtypenmiD  FROM fin_grouping_subtype f INNER JOIN prj_creditor p ON p.group_subtype = f.id  WHERE f.undergrp LIKE 'Type' AND f.lnkwith LIKE 'prj_creditor' AND f.grptypnm = 3 AND p.status = '1' $subtypenmiDFilter $NameFilter  ORDER BY p.companynm ASC";

    $result = mysqli_query($con, $query); ?>
    <div class="panel-body" id="custlist4ledgerdiv" style="padding: 0.6px; max-height:480px; overflow:auto;">
        <table id="mdfr" class="table table-striped table-bordered table-hover" style="margin-bottom: 0px !important;padding:0px">
            <thead class="bg-dark" style="position: sticky; top: -5px; z-index: 1;">
                <tr>
                    <td colspan="4" align="center">
                        <strong>Period: </strong><?php echo $fmdate; ?> to <?php echo $todate; ?>
                    </td>
                    <td colspan="5" align="center">
                        <strong>Organisation: </strong><?php echo $orgns == 1000 ? "All" : $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$orgns"); ?>
                    </td>
                </tr>
                <tr class="info">
                    <th>S/N</th>
                    <th>Name</th>
                    <th>Head</th>
                    <th>GSTIN</th>
                    <th>PAN</th>
                    <th style="text-align: right;">Opening Balance</th>
                    <th style="text-align: right;">Total Debit</th>
                    <th style="text-align: right;">Total Credit</th>
                    <th style="text-align: right;">Closing Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $totalOpeningBalance = $totalDebitAmount = $totalCreditAmount = $totalClosingBalance = 0;

                while ($row = mysqli_fetch_object($result)) {
                    $i++;
                    $companynmid = $row->companynmid;
                    $group_subtype_id = $row->subtypenmiD;

                    // Query for transactions within the selected date range

                    $transactionQuery = "(SELECT 'Adjustment' AS Type, a.adj_no AS Reference, b.dc_typ AS TrnsType, a.entry_date AS TrnsDAte, b.dbt AS DebitAmount, b.crdt AS CreditAmount FROM adjustment_entry a  INNER JOIN adjustment_entry_details b ON a.id = b.adj_id   WHERE a.status = '1' AND b.inv_typ = '$group_subtype_id' AND b.nm = '$companynmid' AND DATE(a.entry_date) BETWEEN '$fdts' AND '$tdts' $AdjOrgFilter) 

                    UNION ALL  (SELECT 'Other Payment' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, b.paid_othr_amt AS DebitAmount, b.paid_othr_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.othrhd = '$group_subtype_id' AND b.particlr = '$companynmid' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $OthPayOrgFilter) 
                    
                    UNION ALL  (SELECT 'Petty Cash' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, c.transac_amt AS DebitAmount, c.transac_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.head_id = '$group_subtype_id' AND b.payment_creditor = '$companynmid' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $pattyPayOrgFilter) 
                    
                    UNION ALL 
                    (SELECT 'Debit Payment' AS type, x.reqNo AS Reference, '1' AS TrnsType, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS TrnsDAte, x.reqAmount AS DebitAmount, NULL AS CreditAmount FROM `fin_direct_payments` x  WHERE x.paymentLdrHdId='$group_subtype_id' AND  x.status='1' AND x.paymentType_code IN ('5') AND DATE(x.createdDt) BETWEEN '$fdts' AND '$tdts'  AND x.paymentLedgerTo_no='$companynmid'  $DirctDPayOrgFilter )

                    UNION ALL (SELECT 'Rent Payment' AS Type,a.pmt_no AS Reference,CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType,c.transac_dt AS TrnsDAte, b.paid_rent_amt AS DebitAmount, b.paid_rent_amt AS CreditAmount FROM fin_payment_entry a INNER JOIN fin_payment_entry_rent b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND 73 =$group_subtype_id AND b.client = '$companynmid' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $RentPayOrgFilter )

                    UNION ALL (SELECT 'Banker Update' AS Type, b.discount_req_no as Reference, 2 AS TrnsType, a.created_on AS TrnsDAte, 0 AS DebitAmount, a.value AS CreditAmount FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN prj_creditor c ON (a.financer_id = c.id) WHERE a.status = '1' AND a.financer_id = '$companynmid' AND c.group_subtype = '$group_subtype_id' AND DATE(a.created_on) BETWEEN '$fdts' AND '$tdts' $BnkrUpdateOrgFilter)

                    UNION ALL (SELECT 'Bill Discounting' AS Type,a.pmt_no AS Reference,CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType,c.transac_dt AS TrnsDAte, b.amount AS DebitAmount, b.amount AS CreditAmount FROM fin_payment_entry a INNER JOIN fin_payment_entry_rxil b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND 141 =$group_subtype_id AND b.financer_id = '$companynmid' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $BillDiscountPayOrgFilter )
                    
                    UNION ALL
                        (SELECT 'Penalty' AS Type, a.request_no AS Reference, 1 AS TrnsType, 
                        DATE_FORMAT(a.created_on, '%Y-%m-%d') AS TrnsDAte, 
                        a.total_pnlty_impse AS DebitAmount, 0 AS CreditAmount 
                        FROM prj_penalty_dtls a 
                        WHERE a.status='1' 
                        AND a.penalty_hldr_name = '$companynmid' 
                        AND a.party_name = '$group_subtype_id'
                        AND DATE(a.created_on) BETWEEN '$fdts' AND '$tdts' $PenaltyOrgFilter)

                    UNION ALL
                        (SELECT 'Waveoff' AS Type, f.pnlty_rqst_no AS Reference, 2 AS TrnsType, 
                        DATE_FORMAT(f.created_on, '%Y-%m-%d') AS TrnsDAte, 
                        0 AS DebitAmount, f.wvoff_rqst_amnt AS CreditAmount 
                        FROM prj_waveoff f 
                        INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id 
                        WHERE f.status='1' 
                        AND a.penalty_hldr_name = '$companynmid' 
                        AND a.party_name = '$group_subtype_id' 
                        AND DATE(f.created_on) BETWEEN '$fdts' AND '$tdts' $WaveoffOrgFilter)

                    UNION ALL (SELECT 'Journal Expense' AS Type, a.ref_no AS Reference, 1 AS TrnsType, a.dt AS TrnsDAte, b.amount AS DebitAmount, 0 AS CreditAmount  FROM exp_journal_entry a  INNER JOIN exp_journal_expenditure b ON a.id = b.journal_id  WHERE a.finl_aprvl = '1' AND b.expense_reasons = '$group_subtype_id' AND b.expense_reasons_subgroup = '$companynmid' AND DATE(a.dt) BETWEEN '$fdts' AND '$tdts' $JourExpPayOrgFilter)";

                    $transResult = mysqli_query($con, $transactionQuery);

                    $DebitAmount = $CreditAmount = 0;

                    while ($transRow = mysqli_fetch_object($transResult)) {
                        if ($transRow->TrnsType == 1) {
                            $DebitAmount += $transRow->DebitAmount;
                        } else {
                            $CreditAmount += $transRow->CreditAmount;
                        }
                    }

                    // Query for transactions before the selected date range to calculate Opening Balance
                    $openingBalanceQuery = "(SELECT 'Adjustment' AS Type, a.adj_no AS Reference, b.dc_typ AS TrnsType, a.entry_date AS TrnsDAte, b.dbt AS DebitAmount, b.crdt AS CreditAmount FROM adjustment_entry a  INNER JOIN adjustment_entry_details b ON a.id = b.adj_id   WHERE a.status = '1' AND b.inv_typ = '$group_subtype_id' AND b.nm = '$companynmid' AND DATE(a.entry_date) < '$fdts' $AdjOrgFilter) 

                    UNION ALL  (SELECT 'Other Payment' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, b.paid_othr_amt AS DebitAmount, b.paid_othr_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.othrhd = '$group_subtype_id' AND b.particlr = '$companynmid' AND DATE(c.transac_dt) < '$fdts' $OthPayOrgFilter) 

                    UNION ALL  (SELECT 'Petty Cash' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, c.transac_amt AS DebitAmount, c.transac_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.head_id = '$group_subtype_id' AND b.payment_creditor = '$companynmid' AND DATE(c.transac_dt) < '$fdts' $pattyPayOrgFilter) 

                    UNION ALL 
                    (SELECT 'Debit Payment' AS Type, x.reqNo AS Reference, '1' AS TrnsType, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS TrnsDAte, x.reqAmount AS DebitAmount, NULL AS CreditAmount FROM `fin_direct_payments` x  WHERE x.paymentLdrHdId='$group_subtype_id' AND  x.status='1' AND x.paymentType_code IN ('5') AND DATE(x.createdDt) < '$fdts'  AND x.paymentLedgerTo_no='$companynmid'  $DirctDPayOrgFilter )

                    UNION ALL (SELECT 'Rent Payment' AS Type,a.pmt_no AS Reference,CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType,c.transac_dt AS TrnsDAte, b.paid_rent_amt AS DebitAmount, b.paid_rent_amt AS CreditAmount FROM fin_payment_entry a INNER JOIN fin_payment_entry_rent b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND 73 =$group_subtype_id AND b.client = '$companynmid' AND DATE(c.transac_dt) < '$fdts' $RentPayOrgFilter )

                    UNION ALL (SELECT 'Banker Update' AS Type, b.discount_req_no as Reference, 2 AS TrnsType, a.created_on AS TrnsDAte,  0 AS DebitAmount,a.value AS CreditAmount FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN prj_creditor c ON (a.financer_id = c.id) WHERE a.status = '1' AND a.financer_id = '$companynmid' AND c.group_subtype = '$group_subtype_id' AND DATE(a.created_on) < '$fdts' $BnkrUpdateOrgFilter)

                    UNION ALL (SELECT 'Bill Discounting' AS Type,a.pmt_no AS Reference,CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType,c.transac_dt AS TrnsDAte, b.amount AS DebitAmount, b.amount AS CreditAmount FROM fin_payment_entry a INNER JOIN fin_payment_entry_rxil b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND 141 =$group_subtype_id AND b.financer_id = '$companynmid' AND DATE(c.transac_dt) < '$fdts' $BillDiscountPayOrgFilter )
                    
                    UNION ALL
                        (SELECT 'Penalty' AS Type, a.id AS Reference, 1 AS TrnsType, 
                        DATE_FORMAT(a.created_on, '%Y-%m-%d') AS TrnsDAte, 
                        a.total_pnlty_impse AS DebitAmount, 0 AS CreditAmount 
                        FROM prj_penalty_dtls a 
                        WHERE a.status='1' 
                        AND a.penalty_hldr_name = '$companynmid' 
                        AND a.party_name = '$group_subtype_id' 
                        AND DATE(a.created_on) < '$fdts' $PenaltyOrgFilter)
                    
                    UNION ALL
                        (SELECT 'Waveoff' AS Type, f.id AS Reference, 2 AS TrnsType, 
                        DATE_FORMAT(f.created_on, '%Y-%m-%d') AS TrnsDAte, 
                        0 AS DebitAmount, f.wvoff_rqst_amnt AS CreditAmount 
                        FROM prj_waveoff f 
                        INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id 
                        WHERE f.status='1' 
                        AND a.penalty_hldr_name = '$companynmid' 
                        AND a.party_name = '$group_subtype_id'  
                        AND DATE(f.created_on) < '$fdts' $WaveoffOrgFilter)

                    UNION ALL (SELECT 'Journal Expense' AS Type, a.ref_no AS Reference, 1 AS TrnsType, a.dt AS TrnsDAte, b.amount AS DebitAmount, 0 AS CreditAmount  FROM exp_journal_entry a  INNER JOIN exp_journal_expenditure b ON a.id = b.journal_id  WHERE a.finl_aprvl = '1' AND b.expense_reasons = '$group_subtype_id' AND b.expense_reasons_subgroup = '$companynmid' AND DATE(a.dt) < '$fdts' $JourExpPayOrgFilter)";

                    $openingResult = mysqli_query($con, $openingBalanceQuery);

                    $openingDebit = $openingCredit = 0;

                    while ($openingRow = mysqli_fetch_object($openingResult)) {
                        if ($openingRow->TrnsType == 1) {
                            $openingDebit += $openingRow->DebitAmount;
                        } else {
                            $openingCredit += $openingRow->CreditAmount;
                        }
                    }
                    $GroupSubtypeNm = ucwords(strtolower($row->subtypenm));
                    $OpeningBalance = $openingCredit - $openingDebit;
                    $ClosingBalance = $OpeningBalance + $CreditAmount - $DebitAmount;
                    
                    $pan_or_tan_prefer  = $row->pan_or_tan_prefer;
                    $tan                = $row->tan;
                    $pan_attach         = $row->pan_attach;
                    $pan                = $row->pan;
                    if($pan_or_tan_prefer =='0'){
                        $otherPan = $pan;
                    }else { $otherPan = $tan; }
                    
                    if (empty($otherPan)) $otherPan = 'Not Available';

                    // Accumulate totals
                    $totalOpeningBalance += $OpeningBalance;
                    $totalDebitAmount += $DebitAmount;
                    $totalCreditAmount += $CreditAmount;
                    $totalClosingBalance += $ClosingBalance; ?>

                    <tr onclick="ShowReportOther('<?php echo $group_subtype_id; ?>','<?php echo $companynmid; ?>','<?php echo $GroupSubtypeNm; ?>','<?php echo $row->companynm; ?>','<?php echo $OpeningBalance; ?>')" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal">
                        <td><?php echo $i; ?></td>
                        <td><?php echo $row->companynm; ?></td>
                        <td><?php echo $GroupSubtypeNm; ?></td>
                        <td><?php if($row->gstin == '') echo '<p style="color:red">Not Available</p>'; else echo $row->gstin; ?></td>
                        <td>
                            <?php if (!empty($pan_attach)){?>
                            <a href="fileDownloader.php?action=PanDownload&file=<?php echo urlencode($pan_attach); ?>&pan=<?php echo urlencode($otherPan); ?>&loc=1" target="_blank">
                                <i class="fa-solid fa-download"></i> <?php echo $otherPan; ?>
                            </a>
                            <?php } else {echo '<p style="color:red">'.$otherPan.'</p>';}?>
                        </td>
                        <td style="text-align: right;"><?php echo $db->formatIndianCurrencySP($OpeningBalance, '1'); ?></td>
                        <td style="text-align: right;"><?php echo $db->formatIndianCurrencySP($DebitAmount, '1'); ?></td>
                        <td style="text-align: right;"><?php echo $db->formatIndianCurrencySP($CreditAmount, '1'); ?></td>
                        <td style="text-align: right;"><?php echo $db->formatIndianCurrencySP($ClosingBalance, '1'); ?></td>
                    </tr>
                <?php } ?>
            </tbody>


            <tfoot class="bg-dark" style="position: sticky; bottom: -6px; z-index: 1; box-shadow: 0 -2px 8px 0px rgba(0, 0, 0, 0.2);" onclick="scrollToTop('mdfr')">
                <tr>
                    <th colspan="5" style="text-align: right;">Total</th>
                    <th style="text-align: right;"><?php echo $db->formatIndianCurrencySP($totalOpeningBalance, '1'); ?></th>
                    <th style="text-align: right;"><?php echo $db->formatIndianCurrencySP($totalDebitAmount, '1'); ?></th>
                    <th style="text-align: right;"><?php echo $db->formatIndianCurrencySP($totalCreditAmount, '1'); ?></th>
                    <th style="text-align: right;"><?php echo $db->formatIndianCurrencySP($totalClosingBalance, '1'); ?></th>
                </tr>
            </tfoot>

        </table>
    </div>
<?php
} else if ($action == "ShowReportOther") {

    $GrpheadId  = $_POST['GrpheadId'];
    $CompnyId  = $_POST['CompnyId'];
    $from_date  = $_POST['from_date'];
    $to_date  = $_POST['to_date'];
    $orgns  = $_POST['orgns'];
    $CompNm  = $_POST['CompNm'];
    $openingBlnc  = $_POST['openingBlnc'];
    if ($orgns == '1000') {
        $orgNmae  = 'All';
    } else $orgNmae =  $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$orgns");

    $AdjOrgFilter = $orgns == 1000 ? "" : " AND a.org_id='$orgns'";
    $DirctDPayOrgFilter = $orgns == 1000 ? "" : " AND x.orgId='$orgns'";
    $OthPayOrgFilter = $orgns == 1000 ? "" : " AND a.orgnsn_name='$orgns'";
     $pattyPayOrgFilter = $orgns == 1000 ? "" : " AND b.organ_id='$orgns'";
    $RentPayOrgFilter = $orgns == 1000 ? "" : " AND a.orgnsn_name='$orgns'";
    $JourExpPayOrgFilter = $orgns == 1000 ? "" : " AND a.organisation='$orgns'";
    $BnkrUpdateOrgFilter = $orgns == 1000 ? "" : " AND b.organ_id='$orgns'";
    $BillDiscountPayOrgFilter = $orgns == 1000 ? "" : " AND b.organ_id='$orgns'";
   $PenaltyOrgFilter = $orgns == 1000 ? "" : " AND a.organization_name = '$orgns'";
   $WaveoffOrgFilter = $orgns == 1000 ? "" : " AND a.organization_name = '$orgns'";

    $fdts = date("Y-m-d", strtotime($from_date));
    $tdts = date("Y-m-d", strtotime($to_date)); ?>

    <div class="panel panel-info" style="margin-bottom: 0px;">
        <div class="panel-heading">
            <div class="row">

                <div class="col-md-10">
                    <strong><?php echo ucwords(strtolower($CompNm)); ?> LEDGER</strong>
                </div>

                <div class="col-md-1" align="right">
                    <button type="submit" class="btn btn-warning" style="font-weight:600" onclick="GetReportOtherExcelDtls('<?php echo $GrpheadId; ?>','<?php echo $CompnyId; ?>','<?php echo $CompNm; ?>','<?php echo $openingBlnc; ?>')">Excel</button>
                </div>

                <div class="col-md-1" align="right">
                    <button onclick="printlist('showledgerstmtdiv','Vendor Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgerstmtdiv">

            <table class="table table-hover table-bordered" id="OtherReport" style="margin-bottom: 0px;" width="100%">
                <thead style="position: sticky; top: -5px; z-index: 1;">
                    <tr class="warning">
                        <td colspan="4">
                            <strong>Name : </strong><?php echo $CompNm; ?><br>
                            <strong>Organisation : </strong><?php echo $orgNmae; ?>
                        </td>
                        <td colspan="3">
                            <strong>Period : </strong><?php echo $from_date; ?> to <?php echo $to_date; ?><br>
                            <?php if (isset($openingBlnc)) { ?><strong>Opening Balance : </strong>&#8377;<?php echo $openingBlnc; ?><?php } ?>
                        </td>
                    </tr>
                    <tr class="info">
                        <th style="text-align: center;">S/N</th>
                        <th style="text-align: center;">Type</th>
                        <th style="text-align: center;">Date</th>
                        <th style="text-align: center;">Reference</th>
                        <th style="text-align: right;">Dr.</th>
                        <th style="text-align: right;">Cr.</th>
                        <th style="text-align: right;">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $transactionQuery = "(SELECT a.id, 'Adjustment' AS Type, a.adj_no AS Reference, b.dc_typ AS TrnsType, a.entry_date AS TrnsDAte, b.dbt AS DebitAmount, b.crdt AS CreditAmount FROM adjustment_entry a  INNER JOIN adjustment_entry_details b ON a.id = b.adj_id   WHERE a.status = '1' AND b.inv_typ = '$GrpheadId' AND b.nm = '$CompnyId' AND DATE(a.entry_date) BETWEEN '$fdts' AND '$tdts' $AdjOrgFilter) 

                    UNION ALL  (SELECT a.id, 'Other Payment' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, b.paid_othr_amt AS DebitAmount, b.paid_othr_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.othrhd = '$GrpheadId' AND b.particlr = '$CompnyId' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $OthPayOrgFilter) 

                    UNION ALL  (SELECT a.id,'Petty Cash' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, c.transac_amt AS DebitAmount, c.transac_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.head_id = '$GrpheadId' AND b.payment_creditor = '$CompnyId' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $pattyPayOrgFilter) 

                    UNION ALL 
                    (SELECT  x.id, 'Debit Payment' AS Type, x.reqNo AS Reference, '1' AS TrnsType, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS TrnsDAte, x.reqAmount AS DebitAmount, NULL AS CreditAmount FROM `fin_direct_payments` x  WHERE x.paymentLdrHdId='$GrpheadId' AND  x.status='1' AND x.paymentType_code IN ('5') AND DATE(x.createdDt) BETWEEN '$fdts' AND '$tdts'  AND x.paymentLedgerTo_no='$CompnyId'  $DirctDPayOrgFilter )

                    UNION ALL (SELECT a.id, 'Rent Payment' AS Type,a.pmt_no AS Reference,CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType,c.transac_dt AS TrnsDAte, b.paid_rent_amt AS DebitAmount, b.paid_rent_amt AS CreditAmount FROM fin_payment_entry a INNER JOIN fin_payment_entry_rent b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND 73 =$GrpheadId AND b.client = '$CompnyId' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $RentPayOrgFilter )

                    UNION ALL (SELECT a.id,  'Journal Expense' AS Type, a.ref_no AS Reference, 1 AS TrnsType, a.dt AS TrnsDAte, b.amount AS DebitAmount, b.amount AS CreditAmount  FROM exp_journal_entry a  INNER JOIN exp_journal_expenditure b ON a.id = b.journal_id  WHERE a.finl_aprvl = '1' AND b.expense_reasons = '$GrpheadId' AND b.expense_reasons_subgroup = '$CompnyId' AND DATE(a.dt) BETWEEN '$fdts' AND '$tdts' $JourExpPayOrgFilter)
                    
                    UNION ALL (SELECT a.id, 'Bill Discounting' AS Type,a.pmt_no AS Reference,CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType,c.transac_dt AS TrnsDAte, b.amount AS DebitAmount, b.amount AS CreditAmount FROM fin_payment_entry a INNER JOIN fin_payment_entry_rxil b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND 141 =$GrpheadId AND b.financer_id = '$CompnyId' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $BillDiscountPayOrgFilter )
                    
                    UNION ALL
                        (SELECT a.id, 'Penalty' AS Type, a.id AS Reference, 1 AS TrnsType, 
                        DATE_FORMAT(a.created_on, '%Y-%m-%d') AS TrnsDAte, 
                        a.total_pnlty_impse AS DebitAmount, 0 AS CreditAmount 
                        FROM prj_penalty_dtls a 
                        WHERE a.status='1' 
                        AND a.penalty_hldr_name = '$CompnyId' 
                        AND a.party_name = '$GrpheadId' 
                        AND DATE(a.created_on) BETWEEN '$fdts' AND '$tdts' $PenaltyOrgFilter)
                    
                    UNION ALL
                        (SELECT f.id, 'Waveoff' AS Type, f.id AS Reference, 2 AS TrnsType, 
                        DATE_FORMAT(f.created_on, '%Y-%m-%d') AS TrnsDAte, 
                        0 AS DebitAmount, f.wvoff_rqst_amnt AS CreditAmount 
                        FROM prj_waveoff f 
                        INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id 
                        WHERE f.status='1' 
                        AND a.penalty_hldr_name = '$CompnyId' 
                        AND a.party_name = '$GrpheadId' 
                        AND DATE(f.created_on) BETWEEN '$fdts' AND '$tdts' $WaveoffOrgFilter)
                    
                    UNION ALL (SELECT a.id, 'Banker Update' AS Type, b.discount_req_no as Reference, 2 AS TrnsType, a.created_on AS TrnsDAte,  0 AS DebitAmount,a.value AS CreditAmount FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN prj_creditor c ON (a.financer_id = c.id) WHERE a.status = '1' AND a.financer_id = '$CompnyId' AND c.group_subtype = '$GrpheadId' AND DATE(a.created_on) BETWEEN '$fdts' AND '$tdts' $BnkrUpdateOrgFilter)";


                    $transResult = mysqli_query($con, $transactionQuery);

                    $DebitAmount_total = $CreditAmount_total = 0;
                    $i = 0;
                    $RunningBalance = isset($openingBlnc) ? $openingBlnc : 0;

                    if (mysqli_num_rows($transResult) > 0) {
                        while ($transRow = mysqli_fetch_object($transResult)) {
                            $i++;
                            $id = $transRow->id;
                            $Type = $transRow->Type;
                            $Reference = $transRow->Reference;
                            $TrnsType = $transRow->TrnsType;
                            $TrnsDAte = $transRow->TrnsDAte;

                            $DebitAmount = $CreditAmount = 0;

                            if ($TrnsType == 1) {
                                $DebitAmount = $transRow->DebitAmount;
                                $DebitAmount_total += $DebitAmount;
                                $RunningBalance -= $DebitAmount;
                            } else {
                                $CreditAmount = $transRow->CreditAmount;
                                $CreditAmount_total += $CreditAmount;
                                $RunningBalance += $CreditAmount;
                            }

                            if ($Type == 'Banker Update') { ?>
                                <tr onclick="DiscountingReport('<?php echo $id; ?>','<?php echo $Type; ?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
                                <?php } else if ($Type == 'Bill Discounting') { ?>
                                <tr onclick="DiscountingPayAssignment('<?php echo $id; ?>','<?php echo $Type; ?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
                                <?php } else if ($Type == 'Debit Payment') { ?>
                                <tr onclick="DirectDebitPaymentPOLedger('<?php echo $id; ?>','<?php echo $Type; ?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
                                <?php } else if ($Type == 'Petty Cash') { ?>
                                <tr onclick="paymentAssignmentPettyCash('<?php echo $id; ?>','<?php echo $Type; ?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
                                <?php } else { ?>
                                <tr>
                                <?php } ?>
                                <td style="text-align: center;"><?php echo $i; ?></td>
                                <td style="text-align: center;"><?php echo $Type; ?></td>
                                <td style="text-align: center;"><?php echo date('d-m-Y', strtotime($TrnsDAte)); ?></td>
                                <td style="text-align: center;"><?php echo $Reference; ?></td>
                                <td style="text-align: right;"><?php echo $DebitAmount > 0 ? $db->formatIndianCurrencySP($DebitAmount, 1) : '-'; ?></td>
                                <td style="text-align: right;"><?php echo $CreditAmount > 0 ? $db->formatIndianCurrencySP($CreditAmount, 1) : '-'; ?></td>
                                <td style="text-align: right;"><?php echo $db->formatIndianCurrencySP($RunningBalance, 1); ?></td>
                                </tr>
                        <?php }
                    } else {
                        echo "<tr><td colspan='7' style='color:red;text-align:center'>No Transction Found</td></tr>";
                    } ?>
                </tbody>
                <tfoot class="bg-dark" style="position: sticky; bottom: -6px; z-index: 1; box-shadow: 0 -2px 8px 0px rgba(0, 0, 0, 0.2);" onclick="scrollToTop('OtherReport')">
                    <tr class="bg-dark text-white">
                        <th colspan="4" style="text-align: right;">Total</th>
                        <th style="text-align: right;"><?php echo $db->formatIndianCurrencySP($DebitAmount_total, 1); ?></th>
                        <th style="text-align: right;"><?php echo $db->formatIndianCurrencySP($CreditAmount_total, 1); ?></th>
                        <th style="text-align: right;"><?php echo $db->formatIndianCurrencySP($RunningBalance, 1); ?></th>
                    </tr>
                </tfoot>
            </table>

        </div>
    </div>

<?php
} else if ($action == "OtherAllsubgroupExcel") {
    $GrpFilter = $_REQUEST['OtherOption'];
    $orgns = $_REQUEST['orgns'];
    $custid = $_REQUEST['custid'];
    $fmdate = $_REQUEST['from_date'];
    $fdts = date("Y-m-d", strtotime($fmdate));
    $todate = $_REQUEST['to_date'];
    $tdts = date("Y-m-d", strtotime($todate));

    $AdjOrgFilter = $orgns == 1000 ? "" : " AND a.org_id='$orgns'";
    $DirctDPayOrgFilter = $orgns == 1000 ? "" : " AND x.orgId='$orgns'";
    $OthPayOrgFilter = $orgns == 1000 ? "" : " AND a.orgnsn_name='$orgns'";
    $pattyPayOrgFilter = $orgns == 1000 ? "" : " AND b.organ_id='$orgns'";
    $RentPayOrgFilter = $orgns == 1000 ? "" : " AND a.orgnsn_name='$orgns'";
    $JourExpPayOrgFilter = $orgns == 1000 ? "" : " AND a.organisation='$orgns'";
    $BnkrUpdateOrgFilter = $orgns == 1000 ? "" : " AND b.organ_id='$orgns'";
    $BillDiscountPayOrgFilter = $orgns == 1000 ? "" : " AND b.organ_id='$orgns'";

    $subtypenmiDFilter = $GrpFilter != '' ? " AND f.id = '$GrpFilter'" : "";
    $NameFilter = $custid != '' ? " AND p.id = '$custid'" : "";


    $query = " SELECT p.id AS companynmid, p.companynm, p.gstin, p.pan_or_tan_prefer, p.tan, p.pan_attach,p.pan, f.subtypenm, f.id AS subtypenmiD  FROM fin_grouping_subtype f INNER JOIN prj_creditor p ON p.group_subtype = f.id  WHERE f.undergrp LIKE 'Type' AND f.lnkwith LIKE 'prj_creditor' AND f.grptypnm = 3 AND p.status = '1' $subtypenmiDFilter $NameFilter  ORDER BY p.companynm ASC";

    $result = mysqli_query($con, $query);

    // Prepare CSV
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="Other_Subgroup_Report.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['S/N', 'Name', 'Head', 'GSTIN',"PAN", 'Opening Balance', 'Total Debit', 'Total Credit', 'Closing Balance']);

    $i = 0;
    while ($row = mysqli_fetch_object($result)) {
        $i++;
        $companynmid = $row->companynmid;
        $group_subtype_id = $row->subtypenmiD;

        // Transaction query and calculations
        $transactionQuery = "(SELECT 'Adjustment' AS Type, a.adj_no AS Reference, b.dc_typ AS TrnsType, a.entry_date AS TrnsDAte, b.dbt AS DebitAmount, b.crdt AS CreditAmount FROM adjustment_entry a  INNER JOIN adjustment_entry_details b ON a.id = b.adj_id   WHERE a.status = '1' AND b.inv_typ = '$group_subtype_id' AND b.nm = '$companynmid' AND DATE(a.entry_date) BETWEEN '$fdts' AND '$tdts' $AdjOrgFilter) 

        UNION ALL  (SELECT 'Other Payment' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, b.paid_othr_amt AS DebitAmount, b.paid_othr_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.othrhd = '$group_subtype_id' AND b.particlr = '$companynmid' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $OthPayOrgFilter) 

        UNION ALL  (SELECT 'Petty Cash' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, c.transac_amt AS DebitAmount, c.transac_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.head_id = '$group_subtype_id' AND b.payment_creditor = '$companynmid' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $pattyPayOrgFilter) 

        UNION ALL 
        (SELECT 'Debit Payment' AS type, x.reqNo AS Reference, '1' AS TrnsType, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS TrnsDAte, x.reqAmount AS DebitAmount, NULL AS CreditAmount FROM `fin_direct_payments` x  WHERE x.paymentLdrHdId='$group_subtype_id' AND  x.status='1' AND x.paymentType_code IN ('5') AND DATE(x.createdDt) BETWEEN '$fdts' AND '$tdts'  AND x.paymentLedgerTo_no='$companynmid'  $DirctDPayOrgFilter )

        UNION ALL (SELECT 'Rent Payment' AS Type,a.pmt_no AS Reference,CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType,c.transac_dt AS TrnsDAte, b.paid_rent_amt AS DebitAmount, b.paid_rent_amt AS CreditAmount FROM fin_payment_entry a INNER JOIN fin_payment_entry_rent b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND 73 =$group_subtype_id AND b.client = '$companynmid' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $RentPayOrgFilter )

        UNION ALL (SELECT 'Banker Update' AS Type, b.discount_req_no as Reference, 2 AS TrnsType, a.created_on AS TrnsDAte,  0 AS DebitAmount,a.value AS CreditAmount FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN prj_creditor c ON (a.financer_id = c.id) WHERE a.status = '1' AND a.financer_id = '$companynmid' AND c.group_subtype = '$group_subtype_id' AND DATE(a.created_on) BETWEEN '$fdts' AND '$tdts' $BnkrUpdateOrgFilter)

        UNION ALL (SELECT 'Bill Discounting' AS Type,a.pmt_no AS Reference,CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType,c.transac_dt AS TrnsDAte, b.amount AS DebitAmount, b.amount AS CreditAmount FROM fin_payment_entry a INNER JOIN fin_payment_entry_rxil b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND 141 =$group_subtype_id AND b.financer_id = '$companynmid' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $BillDiscountPayOrgFilter )

        UNION ALL (SELECT 'Journal Expense' AS Type, a.ref_no AS Reference, 1 AS TrnsType, a.dt AS TrnsDAte, b.amount AS DebitAmount, b.amount AS CreditAmount  FROM exp_journal_entry a  INNER JOIN exp_journal_expenditure b ON a.id = b.journal_id  WHERE a.finl_aprvl = '1' AND b.expense_reasons = '$group_subtype_id' AND b.expense_reasons_subgroup = '$companynmid' AND DATE(a.dt) BETWEEN '$fdts' AND '$tdts' $JourExpPayOrgFilter)";

        $transResult = mysqli_query($con, $transactionQuery);

        $DebitAmount = $CreditAmount = 0;
        while ($transRow = mysqli_fetch_object($transResult)) {
            if ($transRow->TrnsType == 1) {
                $DebitAmount += $transRow->DebitAmount;
            } else {
                $CreditAmount += $transRow->CreditAmount;
            }
        }

        $openingBalanceQuery = "(SELECT 'Adjustment' AS Type, a.adj_no AS Reference, b.dc_typ AS TrnsType, a.entry_date AS TrnsDAte, b.dbt AS DebitAmount, b.crdt AS CreditAmount FROM adjustment_entry a  INNER JOIN adjustment_entry_details b ON a.id = b.adj_id   WHERE a.status = '1' AND b.inv_typ = '$group_subtype_id' AND b.nm = '$companynmid' AND DATE(a.entry_date) < '$fdts' $AdjOrgFilter) 

        UNION ALL  (SELECT 'Other Payment' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, b.paid_othr_amt AS DebitAmount, b.paid_othr_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.othrhd = '$group_subtype_id' AND b.particlr = '$companynmid' AND DATE(c.transac_dt) < '$fdts' $OthPayOrgFilter) 

        UNION ALL  (SELECT 'Petty Cash' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, c.transac_amt AS DebitAmount, c.transac_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.head_id = '$group_subtype_id' AND b.payment_creditor = '$companynmid' AND DATE(c.transac_dt) < '$fdts' $pattyPayOrgFilter) 

        UNION ALL 
        (SELECT 'Debit Payment' AS type, x.reqNo AS Reference, '1' AS TrnsType, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS TrnsDAte, x.reqAmount AS DebitAmount, NULL AS CreditAmount FROM `fin_direct_payments` x  WHERE x.paymentLdrHdId='$group_subtype_id' AND  x.status='1' AND x.paymentType_code IN ('5') AND DATE(x.createdDt) < '$fdts'  AND x.paymentLedgerTo_no='$companynmid'  $DirctDPayOrgFilter )

        UNION ALL (SELECT 'Rent Payment' AS Type,a.pmt_no AS Reference,CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType,c.transac_dt AS TrnsDAte, b.paid_rent_amt AS DebitAmount, b.paid_rent_amt AS CreditAmount FROM fin_payment_entry a INNER JOIN fin_payment_entry_rent b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND 73 =$group_subtype_id AND b.client = '$companynmid' AND DATE(c.transac_dt) < '$fdts' $RentPayOrgFilter )

        UNION ALL (SELECT 'Banker Update' AS Type, b.discount_req_no as Reference, 2 AS TrnsType, a.created_on AS TrnsDAte,  0 AS DebitAmount,a.value AS CreditAmount FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN prj_creditor c ON (a.financer_id = c.id) WHERE a.status = '1' AND a.financer_id = '$companynmid' AND c.group_subtype = '$group_subtype_id' AND DATE(a.created_on) < '$fdts' $BnkrUpdateOrgFilter)

        UNION ALL (SELECT 'Bill Discounting' AS Type,a.pmt_no AS Reference,CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType,c.transac_dt AS TrnsDAte, b.amount AS DebitAmount, b.amount AS CreditAmount FROM fin_payment_entry a INNER JOIN fin_payment_entry_rxil b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND 141 =$group_subtype_id AND b.financer_id = '$companynmid' AND DATE(c.transac_dt) < '$fdts' $BillDiscountPayOrgFilter )

        UNION ALL (SELECT 'Journal Expense' AS Type, a.ref_no AS Reference, 1 AS TrnsType, a.dt AS TrnsDAte, b.amount AS DebitAmount, b.amount AS CreditAmount  FROM exp_journal_entry a  INNER JOIN exp_journal_expenditure b ON a.id = b.journal_id  WHERE a.finl_aprvl = '1' AND b.expense_reasons = '$group_subtype_id' AND b.expense_reasons_subgroup = '$companynmid' AND DATE(a.dt) < '$fdts' $JourExpPayOrgFilter)";

        $openingResult = mysqli_query($con, $openingBalanceQuery);

        $openingDebit = $openingCredit = 0;
        while ($openingRow = mysqli_fetch_object($openingResult)) {
            if ($openingRow->TrnsType == 1) {
                $openingDebit += $openingRow->DebitAmount;
            } else {
                $openingCredit += $openingRow->CreditAmount;
            }
        }

        $GroupSubtypeNm = ucwords(strtolower($row->subtypenm));
        $OpeningBalance = $openingCredit - $openingDebit;
        $ClosingBalance = $OpeningBalance + $CreditAmount - $DebitAmount;
        
        $pan_or_tan_prefer  = $row->pan_or_tan_prefer;
        $tan                = $row->tan;
        $pan_attach         = $row->pan_attach;
        $pan                = $row->pan;
        if($pan_or_tan_prefer =='0'){
            $otherPan = $pan;
        }else { $otherPan = $tan; }
        
        if (empty($otherPan)) $otherPan = 'Not Available';

        fputcsv($output, [
            $i,
            $row->companynm,
            $GroupSubtypeNm,
            $row->gstin,
            $otherPan,
            number_format($OpeningBalance, 2),
            number_format($DebitAmount, 2),
            number_format($CreditAmount, 2),
            number_format($ClosingBalance, 2)
        ]);
    }

    fclose($output);
    exit;
} else if ($action == "GetReportOtherExcelDtls") {
    // Fetching parameters from POST request
    $GrpheadId  = $_REQUEST['GrpheadId'];
    $CompnyId  = $_REQUEST['CompnyId'];
    $from_date  = $_REQUEST['from_date'];
    $to_date  = $_REQUEST['to_date'];
    $orgns  = $_REQUEST['orgns'];
    $CompNm  = $_REQUEST['CompNm'];
    $openingBlnc  = $_REQUEST['openingBlnc'];

    // Determine organization name
    if ($orgns == '1000') {
        $orgNmae  = 'All';
    } else {
        $orgNmae =  $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$orgns");
    }

    $AdjOrgFilter = $orgns == 1000 ? "" : " AND a.org_id='$orgns'";
    $DirctDPayOrgFilter = $orgns == 1000 ? "" : " AND x.orgId='$orgns'";
    $OthPayOrgFilter = $orgns == 1000 ? "" : " AND a.orgnsn_name='$orgns'";
    $pattyPayOrgFilter = $orgns == 1000 ? "" : " AND b.organ_id='$orgns'";
    $RentPayOrgFilter = $orgns == 1000 ? "" : " AND a.orgnsn_name='$orgns'";
    $JourExpPayOrgFilter = $orgns == 1000 ? "" : " AND a.organisation='$orgns'";
    $BnkrUpdateOrgFilter = $orgns == 1000 ? "" : " AND b.organ_id='$orgns'";
    $BillDiscountPayOrgFilter = $orgns == 1000 ? "" : " AND b.organ_id='$orgns'";
   $PenaltyOrgFilter = $orgns == 1000 ? "" : " AND a.organization_name = '$orgns'";
   $WaveoffOrgFilter = $orgns == 1000 ? "" : " AND a.organization_name = '$orgns'";

    $fdts = date("Y-m-d", strtotime($from_date));
    $tdts = date("Y-m-d", strtotime($to_date));

    $sanitizedCompNm = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $CompNm);

    $filename = "Other_Subgroup_Report_{$sanitizedCompNm}.csv";

    header('Content-Type: text/csv');
    header("Content-Disposition: attachment;filename=\"$filename\"");

    $output = fopen('php://output', 'w');

    fputcsv($output, ['Name', $CompNm, 'Organisation', $orgNmae, 'Period', $from_date . ' - ' . $to_date, 'Opening Balance', $openingBlnc]);
    fputcsv($output, ['Sl. No.', 'Type', 'Date', 'Reference', 'Dr.', 'Cr.', 'Balance']);

    $transactionQuery = "(SELECT 'Adjustment' AS Type, a.adj_no AS Reference, b.dc_typ AS TrnsType, a.entry_date AS TrnsDAte, b.dbt AS DebitAmount, b.crdt AS CreditAmount FROM adjustment_entry a  INNER JOIN adjustment_entry_details b ON a.id = b.adj_id   WHERE a.status = '1' AND b.inv_typ = '$GrpheadId' AND b.nm = '$CompnyId' AND DATE(a.entry_date) BETWEEN '$fdts' AND '$tdts' $AdjOrgFilter) 

    UNION ALL  (SELECT 'Other Payment' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, b.paid_othr_amt AS DebitAmount, b.paid_othr_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.othrhd = '$GrpheadId' AND b.particlr = '$CompnyId' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $OthPayOrgFilter) 

    UNION ALL  (SELECT 'Petty Cash' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, c.transac_amt AS DebitAmount, c.transac_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.head_id = '$GrpheadId' AND b.payment_creditor = '$CompnyId' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $pattyPayOrgFilter) 

    UNION ALL 
    (SELECT 'Debit Payment' AS type, x.reqNo AS Reference, '1' AS TrnsType, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS TrnsDAte, x.reqAmount AS DebitAmount, NULL AS CreditAmount FROM `fin_direct_payments` x  WHERE x.paymentLdrHdId='$GrpheadId' AND  x.status='1' AND x.paymentType_code IN ('5') AND DATE(x.createdDt) BETWEEN '$fdts' AND '$tdts'  AND x.paymentLedgerTo_no='$CompnyId'  $DirctDPayOrgFilter )

    UNION ALL (SELECT 'Rent Payment' AS Type,a.pmt_no AS Reference,CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType,c.transac_dt AS TrnsDAte, b.paid_rent_amt AS DebitAmount, b.paid_rent_amt AS CreditAmount FROM fin_payment_entry a INNER JOIN fin_payment_entry_rent b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND 73 =$GrpheadId AND b.client = '$CompnyId' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $RentPayOrgFilter )

    UNION ALL (SELECT 'Journal Expense' AS Type, a.ref_no AS Reference, 1 AS TrnsType, a.dt AS TrnsDAte, b.amount AS DebitAmount, b.amount AS CreditAmount  FROM exp_journal_entry a  INNER JOIN exp_journal_expenditure b ON a.id = b.journal_id  WHERE a.finl_aprvl = '1' AND b.expense_reasons = '$GrpheadId' AND b.expense_reasons_subgroup = '$CompnyId' AND DATE(a.dt) BETWEEN '$fdts' AND '$tdts' $JourExpPayOrgFilter)

    UNION ALL (SELECT 'Bill Discounting' AS Type,a.pmt_no AS Reference,CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType,c.transac_dt AS TrnsDAte, b.amount AS DebitAmount, b.amount AS CreditAmount FROM fin_payment_entry a INNER JOIN fin_payment_entry_rxil b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id WHERE a.pay_approval_stat = '2' AND 141 =$GrpheadId AND b.financer_id = '$CompnyId' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $BillDiscountPayOrgFilter )
    
    UNION ALL
        (SELECT a.id, 'Penalty' AS Type, a.id AS Reference, 1 AS TrnsType, 
        DATE_FORMAT(a.created_on, '%Y-%m-%d') AS TrnsDAte, 
        a.total_pnlty_impse AS DebitAmount, 0 AS CreditAmount 
        FROM prj_penalty_dtls a 
        WHERE a.status='1' 
        AND a.penalty_hldr_name = '$CompnyId' 
        AND a.party_name = '$GrpheadId' 
        AND DATE(a.created_on) BETWEEN '$fdts' AND '$tdts' $PenaltyOrgFilter)
        
    UNION ALL
        (SELECT f.id, 'Waveoff' AS Type, f.id AS Reference, 2 AS TrnsType, 
        DATE_FORMAT(f.created_on, '%Y-%m-%d') AS TrnsDAte, 
        0 AS DebitAmount, f.wvoff_rqst_amnt AS CreditAmount 
        FROM prj_waveoff f 
        INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id 
        WHERE f.status='1' 
        AND a.penalty_hldr_name = '$CompnyId' 
        AND a.party_name = '$GrpheadId'  
        AND DATE(f.created_on) BETWEEN '$fdts' AND '$tdts' $WaveoffOrgFilter)

    UNION ALL (SELECT 'Banker Update' AS Type, b.discount_req_no as Reference, 2 AS TrnsType, a.created_on AS TrnsDAte,  0 AS DebitAmount,a.value AS CreditAmount FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN prj_creditor c ON (a.financer_id = c.id) WHERE a.status = '1' AND a.financer_id = '$CompnyId' AND c.group_subtype = '$GrpheadId' AND DATE(a.created_on) BETWEEN '$fdts' AND '$tdts' $BnkrUpdateOrgFilter)";

    $transResult = mysqli_query($con, $transactionQuery);

    $DebitAmount_total = $CreditAmount_total = 0;
    $i = 0;
    $RunningBalance = isset($openingBlnc) ? $openingBlnc : 0;

    if (mysqli_num_rows($transResult) > 0) {
        while ($transRow = mysqli_fetch_object($transResult)) {
            $i++;
            $Type = $transRow->Type;
            $Reference = $transRow->Reference;
            $TrnsType = $transRow->TrnsType;
            $TrnsDAte = date('d-m-Y', strtotime($transRow->TrnsDAte));

            $DebitAmount = $transRow->DebitAmount;
            $CreditAmount = $transRow->CreditAmount;

            // Adjust running balance
            if ($TrnsType == 1) {
                $printCreditAmount = 0;
                $printDebitAmount = $DebitAmount;
                $RunningBalance -= $DebitAmount;
                $DebitAmount_total += $DebitAmount;
            } else {
                $printDebitAmount = 0;
                $printCreditAmount = $CreditAmount;
                $RunningBalance += $CreditAmount;
                $CreditAmount_total += $CreditAmount;
            }

            // Write transaction row
            fputcsv($output, [$i, $Type, $TrnsDAte, $Reference, number_format($printDebitAmount, 2), number_format($printCreditAmount, 2), number_format($RunningBalance, 2)]);
        }
    }

    fclose($output);
    exit;
}

?>
<script>
    function scrollToTop(tableId) {
        const table = document.querySelector(`#${tableId}`);
        if (table) {
            table.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        } else {
            console.error(`Table with ID ${tableId} not found`);
        }
    }
    $(document).ready(function() {
        $('#myModal').on('show.bs.modal', function() {
            $(this).removeAttr('aria-hidden');
        }).on('hide.bs.modal', function() {
            $(this).attr('aria-hidden', 'true');
        });

    })
</script>