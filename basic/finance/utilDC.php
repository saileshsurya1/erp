<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);
$sessionid = $_SESSION['ERP_SESS_ID'];
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

$action = $_REQUEST['action'];

if ($action == "directCustomerOpt") {
    $sqlQuery = $db->getRecordsfromDatabase("id,pri_cnt_name", "tbl_dc_customer", "status='1'", "pri_cnt_name ASC", ""); ?>
    <select name="directCustid" id="directCustid" class="form-control select2 companynm" onchange="userfilter()">
        <option value="">Select Name</option>
        <?php $sl = 0;
        while ($rowData = $sqlQuery->fetch_assoc()) {
            $id = $rowData['id'];
            $pri_cnt_name = $rowData['pri_cnt_name'];
            $pri_cnt_name = ucwords(strtolower($pri_cnt_name));
        ?>
            <option value="<?php echo $id; ?>"><?php echo $pri_cnt_name; ?></option>
        <?php } ?>
    </select>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
<?php
} else if ($action == "DirectCustList4ledger") {

    $orgns = $_REQUEST['orgns'];
    $custid = $_REQUEST['custid'] ?? '';
    $fmdate = $_REQUEST['fdts'];
    $fdts = date("Y-m-d", strtotime($fmdate));
    $todate = $_REQUEST['tdts'];
    $tdts = date("Y-m-d", strtotime($todate));


    $billingOrgFilter = $orgns == 1000 ? "" : " AND x.orgn_name='$orgns'";
    $OthPayOrgFilter = $orgns == 1000 ? "" : " AND a.orgnsn_name='$orgns'";


    $NameFilter = $custid != '' ? " AND x.id = '$custid'" : "";


    $query = " SELECT x.id as companynmid, x.pri_cnt_name as companynm, x.gstin, IF(x.pan_or_tan_prefer = 1, x.tan, x.pan) AS panTanNumber, x.pan_tan_attachment FROM tbl_dc_customer x WHERE x.status = '1' $NameFilter  ORDER BY x.pri_cnt_name ASC";

    $result = mysqli_query($con, $query); ?>
    <div class="panel-body" id="custlist4ledgerdiv" style="padding: 0.6px; max-height:480px; overflow:auto;">
        <table id="mdfr" class="table table-striped table-bordered table-hover" style="margin-bottom: 0px !important;padding:0px">
            <thead class="bg-dark" style="position: sticky; top: -5px; z-index: 1;">
                <tr>
                    <td colspan="4" align="center">
                        <strong>Period: </strong><?php echo $fmdate; ?> to <?php echo $todate; ?>
                        <input type='hidden' class='from_date' id="from_date" value="<?php echo $fdts ?>">
                        <input type='hidden' class='to_date' id="to_date" value="<?php echo $todate ?>">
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

                    // Query for transactions within the selected date range

                    $transactionQuery = "(SELECT 'Billing' AS Type, x.id AS Reference, 1 AS TrnsType, x.created_on AS TrnsDAte, y.total_amnt AS DebitAmount, NULL AS CreditAmount FROM tbl_dc_cast_billing x  INNER JOIN tbl_dc_cast_billing_mtrl y ON x.id = y.billing_id   WHERE x.status = '1' AND x.cstmr_name = '$companynmid' AND DATE(x.created_on) BETWEEN '$fdts' AND '$tdts' $billingOrgFilter) 

                    UNION ALL  (SELECT 'Direct Customer Payment' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, c.transac_amt AS DebitAmount, c.transac_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_dir_cstmr b ON a.id = b.payent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.expns_for = '$companynmid' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $OthPayOrgFilter) ";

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
                    $openingBalanceQuery = "(SELECT 'Billing' AS Type, x.id AS Reference, 1 AS TrnsType, x.created_on AS TrnsDAte, y.total_amnt AS DebitAmount, NULL AS CreditAmount FROM tbl_dc_cast_billing x  INNER JOIN tbl_dc_cast_billing_mtrl y ON x.id = y.billing_id   WHERE x.status = '1' AND x.cstmr_name = '$companynmid' AND DATE(x.created_on) < '$fdts'   $billingOrgFilter) 

                    UNION ALL  (SELECT 'Direct Customer Payment' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, c.transac_amt AS DebitAmount, c.transac_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_dir_cstmr b ON a.id = b.payent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.expns_for = '$companynmid' AND DATE(c.transac_dt) < '$fdts'   $OthPayOrgFilter) ";

                    $openingResult = mysqli_query($con, $openingBalanceQuery);

                    $openingDebit = $openingCredit = 0;

                    while ($openingRow = mysqli_fetch_object($openingResult)) {
                        if ($openingRow->TrnsType == 1) {
                            $openingDebit += $openingRow->DebitAmount;
                        } else {
                            $openingCredit += $openingRow->CreditAmount;
                        }
                    }
                    $GroupSubtypeNm = 'Direct Customer'; // As there is no group type name declared
                    $OpeningBalance = $openingCredit - $openingDebit;
                    $ClosingBalance = $OpeningBalance + $CreditAmount - $DebitAmount;


                    $otherPan = $row->panTanNumber;
                    $pan_attach = $row->pan_tan_attachment;


                    if (empty($otherPan)) $otherPan = 'Not Available';

                    // Accumulate totals
                    $totalOpeningBalance += $OpeningBalance;
                    $totalDebitAmount += $DebitAmount;
                    $totalCreditAmount += $CreditAmount;
                    $totalClosingBalance += $ClosingBalance; ?>

                    <tr onclick="ShowReportDirectCostmer('<?php echo $companynmid; ?>','<?php echo $orgns; ?>','<?php echo $row->companynm; ?>','<?php echo $OpeningBalance; ?>')" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal">
                        <td><?php echo $i; ?></td>
                        <td><?php echo $row->companynm; ?></td>
                        <td><?php echo $GroupSubtypeNm; ?></td>
                        <td><?php if ($row->gstin == '') echo '<p style="color:red">Not Available</p>';
                            else echo $row->gstin; ?></td>
                        <td>
                            <?php if (!empty($pan_attach)) { ?>
                                <a href="fileDownloader.php?action=PanDownload&file=<?php echo urlencode($pan_attach); ?>&pan=<?php echo urlencode($otherPan); ?>&loc=1" target="_blank">
                                    <i class="fa-solid fa-download"></i> <?php echo $otherPan; ?>
                                </a>
                            <?php } else {
                                echo '<p style="color:red">' . $otherPan . '</p>';
                            } ?>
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
} else if ($action == "ShowReportDirectCostmer") {

    $CompnyId  = $_POST['CompnyId'];
    $from_date  = $_POST['from_date'];
    $to_date  = $_POST['to_date'];
    $orgns  = $_POST['orgns'];
    $CompNm  = $_POST['CompNm'];
    $openingBlnc  = $_POST['openingBlnc'];
    if ($orgns == '1000') {
        $orgNmae  = 'All';
    } else $orgNmae =  $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$orgns");

    $billingOrgFilter = $orgns == 1000 ? "" : " AND x.orgn_name='$orgns'";
    $OthPayOrgFilter = $orgns == 1000 ? "" : " AND a.orgnsn_name='$orgns'";


    $fdts = date("Y-m-d", strtotime($from_date));
    $tdts = date("Y-m-d", strtotime($to_date)); ?>

    <div class="panel panel-info" style="margin-bottom: 0px;">
        <div class="panel-heading">
            <div class="row">

                <div class="col-md-10">
                    <strong><?php echo ucwords(strtolower($CompNm)); ?> LEDGER</strong>
                </div>

                <div class="col-md-1" align="right">
                    <button type="submit" class="btn btn-warning" style="font-weight:600" onclick="GetReportDirectCoExcelDtls('<?php echo $CompnyId; ?>','<?php echo $CompNm; ?>','<?php echo $openingBlnc; ?>')">Excel</button>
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
                    $transactionQuery = "(SELECT x.id, 'Billing' AS Type, x.id AS Reference, 1 AS TrnsType, x.created_on AS TrnsDAte, y.total_amnt AS DebitAmount, NULL AS CreditAmount FROM tbl_dc_cast_billing x  INNER JOIN tbl_dc_cast_billing_mtrl y ON x.id = y.billing_id   WHERE x.status = '1' AND x.cstmr_name = '$CompnyId' AND DATE(x.created_on) BETWEEN '$fdts' AND '$tdts'  $billingOrgFilter) 

                    UNION ALL  (SELECT a.id, 'Direct Customer' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, c.transac_amt AS DebitAmount, c.transac_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_dir_cstmr b ON a.id = b.payent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.expns_for = '$CompnyId' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts'  $OthPayOrgFilter) ";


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

                            if ($Type == 'Billing') { ?>
                                <tr onclick="DirectCosmBilling('<?php echo $id; ?>','<?php echo $Type; ?>')" style="cursor: pointer;">
                                <?php } else if ($Type == 'Direct Customer') { ?>
                                <tr onclick="paymentAssignmentNewView('<?php echo $id; ?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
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
} else if ($action == "GetReportDirectCoExcelDtls") {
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

    $billingOrgFilter = $orgns == 1000 ? "" : " AND x.orgn_name='$orgns'";
    $OthPayOrgFilter = $orgns == 1000 ? "" : " AND a.orgnsn_name='$orgns'";

    $fdts = date("Y-m-d", strtotime($from_date));
    $tdts = date("Y-m-d", strtotime($to_date));

    $sanitizedCompNm = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $CompNm);

    $filename = "Other_Subgroup_Report_{$sanitizedCompNm}.csv";

    header('Content-Type: text/csv');
    header("Content-Disposition: attachment;filename=\"$filename\"");

    $output = fopen('php://output', 'w');

    fputcsv($output, ['Name', $CompNm, 'Organisation', $orgNmae, 'Period', $from_date . ' - ' . $to_date, 'Opening Balance', $openingBlnc]);
    fputcsv($output, ['Sl. No.', 'Type', 'Date', 'Reference', 'Dr.', 'Cr.', 'Balance']);

    $transactionQuery = "(SELECT x.id, 'Billing' AS Type, x.id AS Reference, 1 AS TrnsType, x.created_on AS TrnsDAte, y.total_amnt AS DebitAmount, NULL AS CreditAmount FROM tbl_dc_cast_billing x  INNER JOIN tbl_dc_cast_billing_mtrl y ON x.id = y.billing_id   WHERE x.status = '1' AND x.cstmr_name = '$CompnyId' AND DATE(x.created_on) BETWEEN '$fdts' AND '$tdts'  $billingOrgFilter) 

    UNION ALL  (SELECT a.id, 'Direct Customer' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, c.transac_amt AS DebitAmount, c.transac_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_dir_cstmr b ON a.id = b.payent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.expns_for = '$CompnyId' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts'  $OthPayOrgFilter) ";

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
} else if ($action == "GetReportAllDirectCosExcel") {


    $orgns = $_REQUEST['organisation_id'];
    $custid = $_REQUEST['c_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts = date("Y-m-d", strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts = date("Y-m-d", strtotime($todate));


    $billingOrgFilter = $orgns == 1000 ? "" : " AND x.orgn_name='$orgns'";
    $OthPayOrgFilter = $orgns == 1000 ? "" : " AND a.orgnsn_name='$orgns'";

    $NameFilter = $custid != '' ? " AND p.id = '$custid'" : "";


    $query = " SELECT x.id as companynmid, x.pri_cnt_name as companynm, x.gstin, IF(x.pan_or_tan_prefer = 1, x.tan, x.pan) AS panTanNumber, x.pan_tan_attachment FROM tbl_dc_customer x WHERE x.status = '1' $NameFilter  ORDER BY x.pri_cnt_name ASC";

    $result = mysqli_query($con, $query);

    // Prepare CSV
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="Other_Subgroup_Report.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['S/N', 'Name', 'Head', 'GSTIN', "PAN", 'Opening Balance', 'Total Debit', 'Total Credit', 'Closing Balance']);

    $i = 0;
    while ($row = mysqli_fetch_object($result)) {
        $i++;
        $companynmid = $row->companynmid;

        // Query for transactions within the selected date range

        $transactionQuery = "(SELECT 'Billing' AS Type, x.id AS Reference, 1 AS TrnsType, x.created_on AS TrnsDAte, y.total_amnt AS DebitAmount, NULL AS CreditAmount FROM tbl_dc_cast_billing x  INNER JOIN tbl_dc_cast_billing_mtrl y ON x.id = y.billing_id   WHERE x.status = '1' AND x.cstmr_name = '$companynmid' AND DATE(x.created_on) BETWEEN '$fdts' AND '$tdts' $billingOrgFilter) 

        UNION ALL  (SELECT 'Direct Customer Payment' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, c.transac_amt AS DebitAmount, c.transac_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_dir_cstmr b ON a.id = b.payent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.expns_for = '$companynmid' AND DATE(c.transac_dt) BETWEEN '$fdts' AND '$tdts' $OthPayOrgFilter) ";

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
        $openingBalanceQuery = "(SELECT 'Billing' AS Type, x.id AS Reference, 1 AS TrnsType, x.created_on AS TrnsDAte, y.total_amnt AS DebitAmount, NULL AS CreditAmount FROM tbl_dc_cast_billing x  INNER JOIN tbl_dc_cast_billing_mtrl y ON x.id = y.billing_id   WHERE x.status = '1' AND x.cstmr_name = '$companynmid' AND DATE(x.created_on) < '$fdts' $billingOrgFilter) 

                    UNION ALL  (SELECT 'Direct Customer Payment' AS Type, a.pmt_no AS Reference, CASE WHEN a.trnsc_type = 'Debit' THEN 1 ELSE 2 END AS TrnsType, c.transac_dt AS TrnsDAte, c.transac_amt AS DebitAmount, c.transac_amt AS CreditAmount  FROM fin_payment_entry a   INNER JOIN fin_payment_entry_dir_cstmr b ON a.id = b.payent_id   INNER JOIN fin_banking_imports c ON c.id = a.bnkimprt_id   WHERE a.pay_approval_stat = '2' AND b.expns_for = '$companynmid' AND DATE(c.transac_dt) < '$fdts' $OthPayOrgFilter) ";

        $openingResult = mysqli_query($con, $openingBalanceQuery);

        $openingDebit = $openingCredit = 0;

        while ($openingRow = mysqli_fetch_object($openingResult)) {
            if ($openingRow->TrnsType == 1) {
                $openingDebit += $openingRow->DebitAmount;
            } else {
                $openingCredit += $openingRow->CreditAmount;
            }
        }
        $GroupSubtypeNm = 'Direct Customer'; // As there is no group type name declared
        $OpeningBalance = $openingCredit - $openingDebit;
        $ClosingBalance = $OpeningBalance + $CreditAmount - $DebitAmount;


        $otherPan = $row->panTanNumber;
        $pan_attach = $row->pan_tan_attachment;

        if (empty($otherPan)) $otherPan = 'Not Available';

        fputcsv($output, [
            $i,
            $row->companynm,
            $otherPan,
            number_format($OpeningBalance, 2),
            number_format($DebitAmount, 2),
            number_format($CreditAmount, 2),
            number_format($ClosingBalance, 2)
        ]);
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