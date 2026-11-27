<?php
include("../../../config.php");
include("../../../auth.php");
include('../../../approvalmatrixfunction.php');
include "../../dbFunctions.php";
include_once("../mpdf/mpdf.php");
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

$db = new Dbfunctions($con);

$empid = $_SESSION['ERP_SESS_ID'];
$action = $_POST['action'];

setlocale(LC_NUMERIC, 'en_IN');

function breakLineWithSpace($text)
{
    $textWithSpaces = str_replace('#', ' ', $text);
    return nl2br($textWithSpaces); // Using nl2br to preserve new lines in HTML
}
function breakLineWithSpaceByCount($text, $count)
{
    $textWithSpaces = chunk_split($text, $count, ' ');
    return nl2br(trim($textWithSpaces)); // Trim to avoid trailing spaces/newlines
}

function formatIndianCurrencySP($amount, $style)
{
    $amount = number_format($amount, 2, '.', '');

    // Split into the whole number and decimal parts
    $parts = explode('.', $amount);
    $wholeNumber = $parts[0];
    $decimalPart = isset($parts[1]) ? '.' . $parts[1] : '';

    // Format the digits according to Indian grouping system
    $lastThreeDigits = substr($wholeNumber, -3);
    $remainingDigits = substr($wholeNumber, 0, -3);
    if ($remainingDigits != '') {
        $remainingDigits = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remainingDigits);
        $formattedAmount = $remainingDigits . ',' . $lastThreeDigits;
    } else {
        $formattedAmount = $lastThreeDigits;
    }
    if ($style == '1') {
        return '₹ ' . $formattedAmount . $decimalPart;
    } else {
        return 'NA';
    }
}

function getTransporterBalanceAmnt($cust_id, $orgns = 1000)
{
    global $db;

    $todate = date("d-m-Y");

    // Get ledger statement
    $en_ledgdtls = $db->getTrnsprtrLedgerstatement('01-01-2000', $todate, $orgns, $cust_id);

    $ledgdtls = json_decode($en_ledgdtls, true);

    // Default balance
    $bal = 0.00;

    // Check ledger data exists
    if (!empty($ledgdtls['filter_ledg_array'])) {

        $filter_ledg_array = $ledgdtls['filter_ledg_array'];

        // Get last balance value
        $last_record = end($filter_ledg_array);

        if (isset($last_record['bal'])) {
            $bal = $last_record['bal'];
        }
    } else {

        // If no transaction then opening balance
        if (isset($ledgdtls['ob'])) {
            $bal = $ledgdtls['ob'];
        }
    }

    return number_format((float)$bal, 2, '.', '');
}

if ($action == "showtransporterledgerstmt") {
    $orgns = 1000;
    $cust_id = $_POST['cust_id'];
    $todate =  date("d-m-Y");
    //==============use function=========
    $en_ledgdtls = $db->getTrnsprtrLedgerstatement('01-01-2000', $todate, $orgns, $cust_id);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $organisation = $ledgdtls['organisation'];
    $companynm = $ledgdtls['companynm'];
    $ob = $ledgdtls['ob'];
    if (isset($ledgdtls['filter_ledg_array'])) {
        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    } ?>
    <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
        <div class="panel-heading">
            <div class="row">

                <div class="col-md-9">
                    <strong><?= ucwords(strtolower($companynm)) ?> LEDGER</strong>
                </div>
            </div>
        </div>
        <div class="panel-body" id="showledgerstmtdiv">

            <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                <thead>
                    <tr class="warning">
                        <td colspan="4">
                            <strong>Transporter Name : </strong><?= $companynm ?><br>
                            <strong>Organisation : </strong><?= $organisation ?>
                        </td>
                        <td colspan="4">
                            <?php if (isset($ob)) { ?><strong>Opening Balance : </strong>&#8377;<?= $ob ?><?php } ?>
                        </td>
                    </tr>
                    <tr class="info">
                        <th style="text-align: center;">S/N</th>
                        <th style="text-align: center;">Type</th>
                        <th style="text-align: center;">Date</th>
                        <th style="text-align: center;">Reference</th>
                        <th style="text-align: center;">Particulars</th>
                        <th style="text-align: center;">Dr.</th>
                        <th style="text-align: center;">Cr.</th>
                        <th style="text-align: center;">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    if (!empty($filter_ledg_array)) {
                        $sl = 0;
                        $all_dr = 0;
                        $all_cr = 0;
                        $all_bal = 0;
                        //echo'<pre>';print_r($filter_ledg_array);

                        foreach ($filter_ledg_array as $key => $custrec) {

                            $type = $custrec['type'];
                            $id = $custrec['id'];
                            $invoice_no = $custrec['invoice_no'];


                            if ($type == 1) {
                                $ttypename = "Bill";
                                $particular_name = $invoice_no;
                                $reference = '';
                            } else if ($type == 2) {

                                $reference = $custrec['particular_name'];
                                $dn_type = $custrec['invtype'];
                                if ($dn_type == 1) $dbtpe = "Quantity Return";
                                else if ($dn_type == 2) $dbtpe = "Rate difference";
                                else if ($dn_type == 3) $dbtpe = "Cash Discount";
                                $ttypename = "Debit Note (" . $dbtpe . ")";
                                $particular_name = $invoice_no;
                            } else if ($type == 4) {
                                $ttypename = "Bill Tds";
                                $particular_name = $custrec['particulars'];
                                $reference = $invoice_no;
                            } else if ($type == 6) {
                                $ttypename = "Payment";
                                $particular_name = $custrec['particular_name'];
                                $reference = $invoice_no;
                            } else if ($type == 5) {
                                $ttypename = "Adj. Entry";
                                $particular_name = $custrec['particular_name'];
                                $reference = $invoice_no;
                            } else if ($type == 3) {
                                $ttypename = "Expense";
                                $particular_name = $custrec['particular_name'];
                                $reference = $invoice_no;
                            } else {
                                $particular_name = $invoice_no;
                                $reference = '';
                                $ttypename = "---";
                            }

                            $all_dr += $dr = $custrec['dr'];
                            if ($dr == "") $dr = '0.00';
                            $all_cr += $cr = $custrec['cr'];
                            if ($cr == "") $cr = '0.00';
                            $all_bal += $bal = $custrec['bal'];
                            $dr = number_format((float)$dr, 2, '.', '');
                            $cr = number_format((float)$cr, 2, '.', '');
                            $bal = number_format((float)$bal, 2, '.', '');
                            $createddate = $custrec['createddate'];
                            $createddate = date("d-m-Y", strtotime($createddate));
                            $sl++;
                            if ($type == 7) { ?>
                                <tr>
                                <?php } else { ?>
                                <tr style="cursor: pointer;">
                                <?php } ?>
                                <td align="center"><?= $sl ?></td>
                                <td align="center"><?= $ttypename ?></td>
                                <td align="center"><?= $createddate ?></td>
                                <td align="center"><?= $reference ?></td>
                                <td align="center"><?= $particular_name ?></td>
                                <td align="right">&#8377;<?= $dr ?></td>
                                <td align="right">&#8377;<?= $cr ?></td>
                                <td align="right">&#8377;<?= $bal ?></td>
                                </tr>
                            <?php

                        }
                        $all_dr = number_format((float)$all_dr, 2, '.', '');
                        $all_cr = number_format((float)$all_cr, 2, '.', '');
                        $all_bal = number_format((float)$all_bal, 2, '.', '');
                            ?>
                            <tr>
                                <td colspan="5" align="right"><strong>Total</strong></td>
                                <td align="right">&#8377;<strong><?= $all_dr ?></strong></td>
                                <td align="right">&#8377;<strong><?= $all_cr ?></strong></td>
                                <!-- <td align="right">&#8377;<strong><?= $all_bal ?></strong></td> -->
                                <td align="right">&#8377;<strong><?= $bal ?></strong></td>
                            </tr>
                        <?php } else { ?>
                            <tr>
                                <td colspan="5" align="center"><strong style="color:red;">! No Transactions</strong></td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;<?= $ob ?></td>
                            </tr>
                        <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php
} else if ($action == "trnsCreditLimit_dtls") {
    $id = $_POST['trnsprtid'];
    if ($id != 0) {
        $sql_fetch = mysqli_query($con, "SELECT x.`id`,x.`unique_id`,x.`transport_id`,x.`fromdt`,x.`exp_dt`,x.`trnsprt_crdt_lmt_amnt`, s.`transport_name`,s.`transport_address`,s.`gstin` FROM `fin_transport_credit_lmt` x  
            LEFT JOIN `prj_transport` s ON x.`transport_id` = s.`id`
            WHERE x.`status`='1' AND x.`approve_status` ='1' AND x.id='$id' ");

        $fetch = mysqli_fetch_object($sql_fetch);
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
                                        <strong>Transporter Name: </strong>
                                        <?php
                                        echo " " . $fetch->transport_name . "</br>";
                                        echo " Address. :- " . $fetch->transport_address . "</br>";
                                        echo " GST No. :- " . $fetch->gstin . "</br>";

                                        ?>
                                    </th>
                                    <td class="addrs">
                                        <strong>Credit Limit Amount :</strong>
                                        <?php
                                        echo "<b><i style='color:red'>" . $fetch->trnsprt_crdt_lmt_amnt . "</i></b>"; ?>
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
                                                        $resultapp = mysqli_query($con, "SELECT x.*,m.`fullname` FROM `fin_transport_credit_lmt_histry` x LEFT JOIN `mstr_emp` m ON x.`approve_by`= m.`id` WHERE x.`trnsprt_crdt_lmt_id` ='$id' ORDER BY `id` DESC");
                                                        $a = 0;
                                                        while ($ftchappv = $resultapp->fetch_object()) {
                                                            $a++;
                                                            $emp_name =  $ftchappv->fullname;
                                                            $stats = $ftchappv->aprv_status;
                                                            $remark = $ftchappv->remark;
                                                            $ip_address = $ftchappv->ip_address;
                                                            $message_all = $ftchappv->message;
                                                            if ($remark != '') {
                                                                $remark_stat = $remark;
                                                            } else {
                                                                //status ==0 Raised,status ==2 Approved,status ==3 Recheck,status ==1 Passed,status ==4 Rejected
                                                                if ($ftchappv->aprv_status == '0') {
                                                                    $remark_stat = "<b style='color:orange;'>Raised</b>";
                                                                }
                                                                if ($ftchappv->aprv_status == '2') {
                                                                    $remark_stat = "<b style='color:green;'>Pending</b>";
                                                                }
                                                                if ($ftchappv->aprv_status == '3') {
                                                                    $remark_stat = "<b style='color:red;'>Recheck</b>";
                                                                }
                                                                if ($ftchappv->aprv_status == '1') {
                                                                    $remark_stat = "<b style='color:blue;'>Approve</b>";
                                                                }
                                                                if ($ftchappv->aprv_status == '4') {
                                                                    $remark_stat = "<b style='color:red;'>Hold</b>";
                                                                }
                                                                if ($ftchappv->aprv_status == '6') {
                                                                    $remark_stat = "<b style='color:red;'>Reject</b>";
                                                                }
                                                            }
                                                        ?>
                                                            <tr>
                                                                <td><?php echo $a; ?></td>
                                                                <td><b><i><?php echo $remark_stat; ?></i></b></td>
                                                                <td><?php echo $emp_name; ?></td>
                                                                <td><?php echo $ip_address; ?></td>
                                                                <td><?php echo date('d-m-Y h:i:s A', strtotime($ftchappv->created_on)); ?></td>
                                                                <td><?php echo $message_all; ?></td>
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
        } else {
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
    } else { ?>
        <table style="width: 100%;margin:3px">
            <tr>
                <td align="center">
                    <strong style="color:red;">! No Record Found</strong>
                </td>
            </tr>
        </table>
    <?php }
} else if ($action == "trnsprtAmountdtls") {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  AND x.pay_request_id !='$editpageId'  ";
    } else {
        $extraCondition = '';
    }
    $trnsprtid = $_POST['trnsprtid'];

    $variablesSplrFiltr = [
        'ReqApvAmountOth' => 0,
        'ReqPendingAmountOth' => 0,
        'ReqApvAmountV' => 0,
        'ReqPendingAmountV' => 0,

        'AssignAllAmountTransporter' => 0,
        'AssignPendingAmountOth' => 0,
        'AssignAllAmountOth' => 0,
        'AssignPendingAmountTransporter' => 0,

        'ReqApvAmountAdj' => 0,  // Adjustment Approve
        'ReqPendingAmountAdj' => 0, // Adjustment Pending

        'ReqApvAmountJrnlExp' => 0,  // Journal Expense Approve
        'ReqPendingAmountJrnlExp' => 0, // JOurnal Expense Pending

        'TotPendingPayReq' => 0, //# Total Pending  Request ( !=6, !=1)
        'TotApprovePayReq' => 0,    //# Total Approve Payment Request  (=1)

        'TotAllPayAssign' => 0,
        'TotPendingPayAssign' => 0,

        'DirectDebitPendingPay' => 0,

        'TotPending4BankImport' => 0,  //Banking import Not Done(Pending)
        'TotInprocss4Transporter' => 0,  //Total Inprocess Amount Transporter Wise


        'debitCrdit' => 0,
        'debitCreditFrmted' => 0,
    ];

    function calculateTotalAmounts($con, $trnsprtid, $extraCondition)
    {
        $totalApprovedAmount = 0.0;
        $totalPendingAmount = 0.0;
        // Array to loop over both "Transporter" and "Others" types
        $requestTypes = [
            ['type' => 'transporter', 'column' => 'trnsprtnm', 'additional' => " $extraCondition "],
            ['type' => 'others', 'column' => 'prtclr', 'additional' => " AND y.`othrhead` = '1'"]
        ];
        foreach ($requestTypes as $request) {
            $query = "SELECT x.payreq_dt, x.payreq_status, x.payreq_amt  FROM `fin_all_pay_request` x  INNER JOIN `fin_payment_request_{$request['type']}` y ON y.payreq_id = x.pay_request_id  WHERE x.request_for LIKE '{$request['type']}'  AND y.{$request['column']} = '$trnsprtid' AND x.payreq_status !='6' {$request['additional']} ";    // This is the Dyanamic SQL query Generation for What you provide it will generate
            // echo $query; echo "<hr>";
            $result = mysqli_query($con, $query);
            if ($result) {
                while ($res = mysqli_fetch_object($result)) {
                    // Add to approved amount (with date condition)
                    if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01') {
                        $totalApprovedAmount += $res->payreq_amt;
                    }
                    // Add to pending amount (without date condition)
                    if ($res->payreq_status != '1') {
                        $totalPendingAmount += $res->payreq_amt;
                    }
                }
            }
        }
        return [
            'totalApprovedAmount' => $totalApprovedAmount ?: '0.0',
            'totalPendingAmount' => $totalPendingAmount ?: '0.0',
        ];
    }

    $totalAmounts = calculateTotalAmounts($con, $trnsprtid, $extraCondition);    // Call the function to get total approved and pending amounts
    // Store the combined results in your variables
    $variablesSplrFiltr['TotApprovePayReq'] = $totalAmounts['totalApprovedAmount'];
    $variablesSplrFiltr['TotPendingPayReq'] = $totalAmounts['totalPendingAmount'];

    // Payment Assignment Part  = Other && Transporter
    function calculateAssignedAmounts($table, $col_name, $trnsprtid, $request_for, $paid_amount_column, $adionlCondition, $con)
    {
        $sql = " SELECT x.id AS EntId,  $paid_amount_column AS PaidAmnt,   y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$trnsprtid'  AND y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat NOT IN ('3', '6') GROUP BY y.id";
        // echo $sql; echo "<hr>";
        $sqAssignEnt = mysqli_query($con, $sql);

        $amounts = [
            'AssignAllAmount' => 0.0,
            'AssignPendingAmount' => 0.0
        ];
        $PaidAmnt = 0;
        if ($sqAssignEnt) {
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
                $PaidAmnt = $res->PaidAmnt;
                $PayRequestNum = $res->PayRequestNum;
                $PayRequestId = $res->PayRequestId;
                $AssignStatus = $res->pay_approval_stat;
                $BankTranscDate = $res->BankTranscDate;

                // Add to pending by default, unless it is an approved record
                if ($AssignStatus != '2') {
                    $amounts['AssignPendingAmount'] += $PaidAmnt;
                }
                if ($BankTranscDate > '2024-01-01') {
                    // For approved payments, check if BankTranscDate and PayRequest conditions are met
                    if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                        $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '$PayRequestId' AND payreq_status = '1'";
                        $sqlCheckResult = mysqli_query($con, $sqlCheck);
                        if ($sqlCheckResult) {
                            while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                $payreq_dt = $resCheck->payreq_dt;
                                // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                                if ($payreq_dt > '2024-01-01') {
                                    $amounts['AssignAllAmount'] += $PaidAmnt;
                                }
                            }
                        }
                    }
                }
            }
        }
        return $amounts;
    }
    // Calculate for 'Transporter'
    $transporterAmounts = calculateAssignedAmounts('fin_payment_entry_transporter', 'trnsprtrnm', $trnsprtid, 'Transporter', 'r.transac_amt', '', $con);
    $variablesSplrFiltr['AssignAllAmountTransporter'] = $transporterAmounts['AssignAllAmount'];
    $variablesSplrFiltr['AssignPendingAmountTransporter'] = $transporterAmounts['AssignPendingAmount'];

    // Calculate for 'Others' (Work Transporter)
    $otherAmounts = calculateAssignedAmounts('fin_payment_entry_others', 'particlr', $trnsprtid, 'Others', 'x.paid_othr_amt', "AND x.othrhd='1'", $con);
    $variablesSplrFiltr['AssignAllAmountOth'] = $otherAmounts['AssignAllAmount'];
    $variablesSplrFiltr['AssignPendingAmountOth'] = $otherAmounts['AssignPendingAmount'];


    // Adjustment Entry Part = Work Transporter (Debits)
    $sqAdjustmentReq = mysqli_query($con, "SELECT SUM(a.dbt) AS sum_for_pending FROM adjustment_entry_details a  INNER JOIN adjustment_entry b ON b.id = a.adj_id  WHERE a.inv_typ = '1' AND a.dc_typ = '1' AND a.nm = '$trnsprtid'  AND b.status NOT IN ('1', '6')  GROUP BY a.nm");

    if ($sqAdjustmentReq) {
        $res = mysqli_fetch_object($sqAdjustmentReq);
        $variablesSplrFiltr['ReqPendingAmountAdj'] = ($res && isset($res->sum_for_pending)) ? $res->sum_for_pending : '0.0';
    } else {
        $variablesSplrFiltr['ReqPendingAmountAdj'] = '0.0'; // Default in case of error
    }

    // Journal Expense Request Part = Work Transporter
    $sqJrnalExpReq = mysqli_query($con, "SELECT SUM(a.amount) AS sum_for_pending  FROM exp_journal_expenditure a  INNER JOIN exp_journal_entry b ON b.id = a.journal_id  WHERE a.expense_reasons = '1'  AND a.expense_reasons_subgroup = '$trnsprtid'  AND b.finl_aprvl IN ('0', '3','9')  GROUP BY a.expense_reasons_subgroup");

    if ($sqJrnalExpReq) {
        $res = mysqli_fetch_object($sqJrnalExpReq);
        $variablesSplrFiltr['ReqPendingAmountJrnlExp'] = ($res && isset($res->sum_for_pending)) ? $res->sum_for_pending : '0.0';
    } else {
        $variablesSplrFiltr['ReqPendingAmountJrnlExp'] = '0.0'; // Default in case of error
    }

    //Direct debti payments
    $DirectDebitPOInvproc = mysqli_query($con, "SELECT SUM(reqAmount) as reqAmount FROM `fin_direct_payments` WHERE  paymentLedgerTo_no='$trnsprtid' AND paymentType_code IN ('2','5') AND status NOT IN ('1','6') ");  // direct debit Payments ONly PO with Leadger 
    $directDebitPO = mysqli_fetch_object($DirectDebitPOInvproc);
    $DirectDebitPInprocess = (float)($directDebitPO->reqAmount ? $directDebitPO->reqAmount : 0); // Sreedhar Direct debit JO 02-07-2025
    $variablesSplrFiltr['DirectDebitPendingPay'] = $DirectDebitPInprocess;


    $variablesSplrFiltr['TotPendingPayAssign'] = ($variablesSplrFiltr['AssignPendingAmountOth'] + $variablesSplrFiltr['AssignPendingAmountTransporter']); //# Total Pending Payment Assign (=0,=1) 
    $variablesSplrFiltr['TotAllPayAssign'] = ($variablesSplrFiltr['AssignAllAmountOth'] + $variablesSplrFiltr['AssignAllAmountTransporter']); //# Total Approve Payment Assign (=2) 

    $variablesSplrFiltr['TotPending4BankImport'] = number_format((float)($variablesSplrFiltr['TotApprovePayReq'] - (float)$variablesSplrFiltr['TotAllPayAssign']), 2, '.', ''); //# Total Pending Banking Import Not done 
    if ($variablesSplrFiltr['TotPending4BankImport'] < 0) $variablesSplrFiltr['TotPending4BankImport'] = 0;    // As per Sushant if Banking Import is negetive then it will be Reassign Zero. 

    $variablesSplrFiltr['TotInprocss4Transporter'] = number_format((float)$variablesSplrFiltr['TotPendingPayReq'] + (float)$variablesSplrFiltr['TotPendingPayAssign'] + (float)$variablesSplrFiltr['ReqPendingAmountAdj'] + (float)$variablesSplrFiltr['ReqPendingAmountJrnlExp'] + (float)$variablesSplrFiltr['TotPending4BankImport'] + (float)$variablesSplrFiltr['DirectDebitPendingPay'], 2, '.', '');


    $trnsprtid = mysqli_real_escape_string($con, $_POST['trnsprtid']);

    $dr_cr_dtls = mysqli_query($con, "SELECT *,sum(dr) as totldr,sum(cr) as totlcr FROM (
            (SELECT 1 AS usertype, 1 AS type, a.id, a.transporter AS userid, d.transport_name AS username, d.gstin AS gstin, a.invno AS invoice_no, 
                SUM(c.totalamnt) AS cr, NULL AS dr, a.cdat AS createddate 
                FROM transport_entry a 
                RIGHT JOIN transport_details c ON a.id=c.trans_inv_id
                LEFT JOIN prj_transport d ON d.id=a.transporter 
                WHERE a.status=1 AND a.invno!='' AND d.status='1' AND a.transporter='$trnsprtid' GROUP BY a.id)
            UNION ALL
            (SELECT 1 AS usertype, 2 AS type, b.id, b.user_id AS userid, d.transport_name AS username, d.gstin, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id LEFT JOIN prj_transport d ON d.id=b.user_id WHERE b.user_type=1 AND d.status='1' AND b.user_id='$trnsprtid' AND b.status=1 GROUP BY c.debitnote_id)
            UNION ALL
            (SELECT 1 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup AS userid, c.transport_name AS username, c.gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN prj_transport c ON c.id=a.expense_reasons_subgroup WHERE  b.finl_aprvl='1' AND a.expense_reasons=1 AND c.status='1' AND a.expense_reasons_subgroup='$trnsprtid')
            UNION ALL
            (SELECT 1 AS usertype, 5 AS type, a.id, c.nm, d.transport_name, d.gstin, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate FROM adjustment_entry a
            LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
            LEFT JOIN prj_transport d ON c.nm=d.id  
            WHERE a.status=1 AND c.dc_typ=1 AND c.inv_typ=1 AND c.nm='$trnsprtid')
            UNION ALL
            (SELECT 1 AS usertype, 5 AS type, a.id, c.nm, d.transport_name, d.gstin, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a 
            LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
            LEFT JOIN prj_transport d ON c.nm=d.id  
            WHERE a.status=1 AND c.dc_typ=2 AND c.inv_typ=1 AND c.nm='$trnsprtid')
            UNION ALL
            (SELECT 1 AS usertype, 6 AS type, a.id, b.trnsprtrnm AS userid, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_transport d ON d.id=b.trnsprtrnm WHERE a.pay_approval_stat='2' AND d.status='1' AND a.trnsc_type='Credit' AND b.trnsprtrnm='$trnsprtid' GROUP BY b.payent_id)
            UNION ALL
            (SELECT 1 AS usertype, 6 AS type, a.id, b.trnsprtrnm AS userid, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_transport d ON d.id=b.trnsprtrnm WHERE a.pay_approval_stat='2' AND d.status='1' AND a.trnsc_type='Debit' AND b.trnsprtrnm='$trnsprtid' GROUP BY b.payent_id)
            UNION ALL
            (SELECT 1 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_transport d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.status='1' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=1 AND b.particlr='$trnsprtid')
            UNION ALL
            (SELECT 1 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_transport d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.status='1' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=1 AND b.particlr='$trnsprtid')
            UNION ALL
            (SELECT 1 AS usertype, 7 AS type, a.id, a.seltypname AS userid, c.transport_name AS username, c.gstin, 'Opening Balance' AS invoice_no,
                CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
                CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
                a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN prj_transport c ON c.id=a.seltypname WHERE a.status='1' AND c.status='1' AND a.opnbalfor=1 AND a.seltypname='$trnsprtid')
        ) results
        ORDER BY createddate ASC");
    $totlsDrCr = mysqli_num_rows($dr_cr_dtls);
    if ($totlsDrCr > 0) {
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
    $balance1_numeric = (float)$balance1; // Save numeric value BEFORE adding label

    if ($balance1 > 0) $balance1 .= ' Cr';
    else if ($balance1 < 0) $balance1 .= ' Dr';

    $orgns = 1000;
    $balance_amnt_ledger = getTransporterBalanceAmnt($trnsprtid, $orgns);

    // Use $balance1_numeric here instead of $balance1
    // $TransporterBalance = number_format(
    //     ($balance1_numeric - (float)$variablesSplrFiltr['TotInprocss4Transporter']),
    //     2,
    //     '.',
    //     ''
    // );

    $TransporterBalance = number_format(
        ($balance_amnt_ledger - (float)$variablesSplrFiltr['TotInprocss4Transporter']),
        2,
        '.',
        ''
    );

    $variablesSplrFiltr['TransporterBalance'] = $TransporterBalance;
    //$variablesSplrFiltr['debitCrdit'] = number_format($balance1_numeric, 2, '.', '');
    $variablesSplrFiltr['debitCrdit'] = number_format($balance_amnt_ledger, 2, '.', '');
    echo json_encode($variablesSplrFiltr);
} else if ($action == "detailsView") {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }
    $trnsprtid = $_POST['trnsprtid'];
    $resButNotApprv = $_POST['pendingtoApprove'];
    $penToAssign = $_POST['pendingtoAsign'];
    $totPenJrnlExpEnty = $_POST['variable2'];
    $totPenAdjEntry = $_POST['variable1'];
    $penToBankingImport = $_POST['penToBankingImport'];
    $totInprocessAmount = $_POST['totl_inpamntS'];
    $DirectDebitPendingSuplr = $_POST['variable3'];

    $resButNotApprv = $db->formatIndianCurrencySP($resButNotApprv, '1');
    $penToAssign = $db->formatIndianCurrencySP($penToAssign, '1');
    $totPenJrnlExpEnty = $db->formatIndianCurrencySP($totPenJrnlExpEnty, '1');
    $totPenAdjEntry = $db->formatIndianCurrencySP($totPenAdjEntry, '1');
    $penToBankingImport = $db->formatIndianCurrencySP($penToBankingImport, '1');
    $totInprocessAmount = $db->formatIndianCurrencySP($totInprocessAmount, '1');
    $DirectDebitPendingSuplr = $db->formatIndianCurrencySP($DirectDebitPendingSuplr, '1');

    $getsplr = mysqli_query($con, "SELECT transport_name,transport_address FROM prj_transport WHERE id = '$trnsprtid'");
    $ftch_getsplr = mysqli_fetch_object($getsplr);
    $name = $ftch_getsplr->transport_name;
    $supplier_address = $ftch_getsplr->transport_address; ?>
    <style>
        /* Define the step-in animation */
        @keyframes stepIn {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Animation class */
        .step-in {
            animation: stepIn 0.5s ease-out forwards;
        }

        /* Delay each row */
        .step-in:nth-of-type(1) {
            animation-delay: 0.1s;
        }

        .step-in:nth-of-type(2) {
            animation-delay: 0.2s;
        }

        .step-in:nth-of-type(3) {
            animation-delay: 0.3s;
        }

        .step-in:nth-of-type(4) {
            animation-delay: 0.4s;
        }

        .step-in:nth-of-type(5) {
            animation-delay: 0.5s;
        }

        /* Add more nth-of-type if you have more rows */
    </style>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-12 m-0">
                    <table class="table m-0">
                        <tr class="text-center">
                            <td colspan="2">
                                <label class="text-danger"> Total Blocked Amount Transport Basis</label>
                            </td>
                        </tr>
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

            <table class="table table-hover table-bordered" id="example92" style="margin-bottom: 0px;" width="100%">
                <thead class="43">

                    <tr onclick="DetailsViewofThis('Pending Payment Requests', 'PR0243-S')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 1 </th>
                        <th> Total Pending Payment Request </th>
                        <th style="text-align: right;"><?php echo $resButNotApprv ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Journal Expense', 'JEPR03-S')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 2 </th>
                        <th> Pending Journal Expense Request </th>
                        <th style="text-align: right;"><?php echo $totPenJrnlExpEnty ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Adjustment Invoice', 'ADI03-S')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 3 </th>
                        <th> Pending Adjustment Invoice (Dr) Request </th>
                        <th style="text-align: right;"><?php echo $totPenAdjEntry ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Banking Import', 'PBNK-S')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 4 </th>
                        <th> Total Request Amount pending for Banking Import</th>
                        <th style="text-align: right;"><?php echo $penToBankingImport ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Payment Assign', 'PA01-S')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 5 </th>
                        <th>Total Pending Amount For Assignments</th>
                        <th style="text-align: right;"><?php echo $penToAssign ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Direct Debit Pending Payment', 'DDP-S')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 6 </th>
                        <th>Total Direct Debit Pending Payment</th>
                        <th style="text-align: right;"><?php echo $DirectDebitPendingSuplr ?></th>
                    </tr>

                    <tr class="tot" style="background-color: #f0f8ff !important;cursor: pointer;">
                        <th class="text-right text-danger" colspan="2">Grand Total for the Supplier</th>
                        <th class="text-danger text-right"><?php echo $totInprocessAmount ?></th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            // On click of the .tot row
            $('.tot').on('click', function() {
                // Add the step-in class to all rows in the thead except the tot row
                $('thead.43 tr:not(.tot)').each(function(index) {
                    $(this).css('animation-delay', (index + 1) * 0.1 + 's').addClass('step-in');
                });

                // Optionally, remove the step-in class after animation ends
                setTimeout(function() {
                    $('thead.43 tr').removeClass('step-in').css('animation-delay', '');
                }, 1000); // Duration should match the total animation time
            });
        });
    </script>
<?php

} else if ($action == "DetailsViewofThis") {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  AND x.pay_request_id !='$editpageId'  ";
        $transport_extraCondition = "  AND a.pay_request_id !='$editpageId'  ";
    } else {
        $extraCondition = '';
        $transport_extraCondition  = '';
    }

    if (isset($_POST['revmapEditId']) && $_POST['revmapEditId'] != '') { // this is only used for the Reversemapping while edit 
        $editpageId = mysqli_real_escape_string($con, $_POST['revmapEditId']);
        $extraConditionRevmap  = " AND x.id !='$editpageId' ";
    } else {
        $extraConditionRevmap = '';
    }

    $subAction = isset($_POST['subAction']) ? $_POST['subAction'] : null;
    $trnsprt_id = isset($_POST['trnsprt_id']) ? $_POST['trnsprt_id'] : null;
    $prjnm = isset($_POST['p_no']) ? $_POST['p_no'] : null;
    //$subPrj = isset($_POST['sp_no']) ? $_POST['sp_no'] : null;

    $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'");
    $transport_name = $db->shownamefromidAlt("transport_name", "prj_transport", "id='$trnsprt_id'");
    $transport_address = $db->shownamefromidAlt("transport_address", "prj_transport", "id='$trnsprt_id'");
    $gstin = $db->shownamefromidAlt("gstin", "prj_transport", "id='$trnsprt_id'"); ?>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-10 m-0">
                    <?php if ($subAction == 'PR0243-SP' || $subAction == 'PA01-SP' || $subAction == 'PBNK-SP') {
                        echo "Project Wise In-Process Amount Details";
                    } else if ($subAction == 'PR0243-SP' || $subAction == 'PA01-SP' || $subAction == 'PBNK-SP') {
                        echo "Project Wise In-Process Amount Details";
                    } else {
                        echo "Transport Wise In-Process Amount Details";
                    } ?>
                </div>
            </div>
        </div>
        <style>
            /* Ensure table has a defined height for scrolling */
            #example2 {
                max-height: 400px;
                overflow-y: auto;
            }

            /* Sticky header for #example2 */
            #example2 thead th {
                position: sticky;
                top: 0;
                background-color: #f8f9fa;
                color: #000;
                z-index: 1;
                border-bottom: 2px solid #ddd;
                padding: 8px;
            }

            /* Apply styles only to #example2 */
            #example2 tr td,
            #example2 tr th {
                vertical-align: middle;
            }

            #example2::-webkit-scrollbar {
                width: 8px;
            }

            #example2::-webkit-scrollbar-thumb {
                background: #89a8a8;
                border-radius: 5px;
            }

            #example2::-webkit-scrollbar-track {
                background: #dadada;
            }

            #example2 tr th {
                background-color: #dad9d1;
            }

            hr {
                border-top: 2px dashed darkgreen !important;
            }
        </style>
        <script>
            $(document).ready(function() {
                function breakLineWithSpace(text) {
                    length = 20;
                    let result = [];
                    for (let i = 0; i < text.length; i += length) {
                        result.push(text.substring(i, i + length));
                    }
                    return result.join('<br>'); // Using <br> to create line breaks in HTML
                }
            })
        </script>
        <!--
        PR0243-S  == Payment Request Pending (Tranport)
        PA01-S  ==   Payment Assignment Pending (Tranport)
        PBNK-S  == Banking Import Pending (Tranport)
        JEPR03-S  == Jounranal Expense Request Pending (Jounrla Expense)
        ADI03-S  ==  Adjustment  Request Pending (Adjustment)
        DDP-S  == Direct Debit payment Pending (PO with Ledger)
        PR0243-SP  == Payment Request Pending (Sub-project)
        PA01-SP  == Payment Assignment Pending (Sub-Project)
        PBNK-SP  == Banking Import Pending (Sub-project)
          -->
        <div class="panel-body p-0" id="showledgerstmtdiv" style="max-height: 550px; overflow-y: auto;">
            <?php if ($subAction == 'PR0243-S') {

                $sql34Transport = mysqli_query($con, "SELECT x.id,x.pr_num,x.payreq_dt,x.payreq_amt,x.request_for,o.organisation, mstr.fullname,a.prjid,p.pname FROM fin_all_pay_request x LEFT JOIN fin_payment_request y ON y.id = x.pay_request_id LEFT JOIN fin_payment_request_transporter a ON a.payreq_id = x.pay_request_id LEFT JOIN prj_transport z ON x.party_name = z.id LEFT JOIN prj_organisation o ON o.id = x.organisation_id LEFT JOIN mstr_emp mstr ON mstr.id = x.payreq_by_id INNER JOIN prj_project p ON p.id = a.prjid WHERE x.payreq_status NOT IN ('1','6') AND  x.request_for LIKE 'Transporter' AND x.party_name = '$trnsprt_id' $extraCondition ");

                $sql34Other = mysqli_query($con, "SELECT y.payreq_id, x.request_for, y.oreqnum, y.prjid, y.subprj_id, y.prtclr, x.payreq_dt, x.payreq_amt, x.payreq_status, x.payreq_by_id, m.fullname FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_others` y ON y.payreq_id = x.pay_request_id INNER JOIN mstr_emp m ON (m.id = x.payreq_by_id) WHERE x.payreq_status NOT IN ('1','6') AND  x.request_for LIKE 'Others' AND y.`othrhead` = '1' AND y.prtclr='$trnsprt_id' ");  // mapping done from request

                if (!$sql34Transport || !$sql34Other) {
                    die("Query failed: " . mysqli_error($con));
                } ?>
                <table class="table table-hover table-bordered submodal" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request For</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        $sl = 0;
                        function generateRows($queryResult, $dateFormat, &$grandTotalPayReq, &$db, $transport_name, &$sl)
                        { // Pass by reference
                            while ($row = mysqli_fetch_object($queryResult)) {
                                $sl++;
                                $request_for = $row->request_for;
                                $payreqnum = isset($row->pr_num) ? $row->pr_num : (isset($row->oreqnum) ? $row->oreqnum : $row->pr_num);
                                $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
                                $payreq_amt = isset($row->subprjWiseReqAmnt) ? $row->subprjWiseReqAmnt : $row->payreq_amt;
                                $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq
                                $payreq_by = $row->fullname;

                        ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>
                                    <td class="text-center"><?php echo $request_for; ?></td>
                                    <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                    <td class="text-left"><?php echo $transport_name; ?></td>
                                    <td class="text-center"><?php echo $payreq_dt; ?></td>
                                    <td class="text-left"><?php echo $payreq_by; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        }
                        generateRows($sql34Transport, $dateFormat, $grandTotalPayReq, $db, $transport_name, $sl); // Pass reference
                        generateRows($sql34Other, $dateFormat, $grandTotalPayReq, $db, $transport_name, $sl);  // Pass reference
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="2" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'PA01-S') { ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request For</th>
                            <th class="text-center" style="background-color:#dad9d1;">Assign Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Other Charge Reason</th>
                            <th class="text-center" style="background-color:#dad9d1;">Other Charge Amount</th>
                            <th class="text-center" style="background-color:#dad9d1;">Status</th>
                            <th class="text-center" style="background-color:#dad9d1;">Assign Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        $sl = 0;
                        function calculateAssignedAmounts($table, $col_name, $trnsprt_id, $request_for, $paid_amount_column, $adionlCondition, $con, &$sl, &$grandTotalPayReq, &$dateFormat, &$db)
                        {
                            $sql = " SELECT x.id AS EntId,  x.$paid_amount_column AS PaidAmnt,   y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,x.other_charges_id,x.other_charge_amt,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate, y.payee_nm  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$trnsprt_id'  AND y.trnscto = '$request_for' $adionlCondition AND y.trnsc_type = 'Debit'  AND y.pay_approval_stat IN ('0', '1')";

                            $sqAssignEnt = mysqli_query($con, $sql);

                            if ($sqAssignEnt) {
                                while ($res = mysqli_fetch_object($sqAssignEnt)) {
                                    $sl++;
                                    $PaidAmnt = $res->PaidAmnt;
                                    $grandTotalPayReq += $PaidAmnt;
                                    $PayRequestNum = $res->PayRequestNum;
                                    $BankTranscDate = $res->BankTranscDate;
                                    $pay_approval_stat = $res->pay_approval_stat;
                                    $payee_nm = $res->payee_nm;
                                    $oth_chrg_amnt = $res->other_charge_amt;
                                    $oth_chrg_id = $res->other_charges_id;
                                    $subtyp_sql = "SELECT subtypenm FROM `fin_grouping_subtype` WHERE id = '$oth_chrg_id'";
                                    $subtype_res = mysqli_query($con, $subtyp_sql);
                                    $fetch_res = mysqli_fetch_object($subtype_res);

                                    //$oth_chrg_nm = $fetch_res->subtypenm;
                                    $oth_chrg_nm = ($fetch_res && isset($fetch_res->subtypenm)) ? $fetch_res->subtypenm : '---';

                                    if ($pay_approval_stat == '1') {
                                        $sts_msg = 'Pending for Confirm Assign';
                                    } else if ($pay_approval_stat == '0') {
                                        $sts_msg = 'Pending for Inistial Assign';
                                    }
                                    $BankTranscDate = date($dateFormat, strtotime($BankTranscDate));
                        ?>
                                    <tr>
                                        <td class="text-center"><?php echo $sl; ?></td>
                                        <td class="text-center"><?php echo $request_for; ?></td>
                                        <td class="text-center"><?php echo $PayRequestNum; ?></td>
                                        <td class="text-center"><?php echo $payee_nm; ?></td>
                                        <td class="text-center"><?php echo $BankTranscDate; ?></td>
                                        <td class="text-center"><?php echo $oth_chrg_nm; ?></td>
                                        <td class="text-center"><?php echo $oth_chrg_amnt; ?></td>
                                        <td class="text-center text-danger"><?php echo $sts_msg; ?></td>
                                        <td class="text-right"><?php echo $db->formatIndianCurrencySP($PaidAmnt, '1'); ?></td>
                                    </tr>
                        <?php
                                }
                            }
                        }

                        $TransportAmounts = calculateAssignedAmounts('fin_payment_entry_transporter', 'trnsprtrnm', $trnsprt_id, 'Transporter', 'paidamnt', '', $con, $sl, $grandTotalPayReq, $dateFormat, $db);
                        $otherAmounts = calculateAssignedAmounts('fin_payment_entry_others', 'particlr', $trnsprt_id, 'Others', 'paid_othr_amt', "AND x.othrhd='1'", $con, $sl, $grandTotalPayReq, $dateFormat, $db);

                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="7" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="4" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'PBNK-S') {
                $sqlBnkimpTransport = mysqli_query($con, "SELECT f.id, f.pay_request_id, f.pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.trnsprtnm, m.fullname FROM fin_all_pay_request f LEFT JOIN fin_payment_request_transporter x ON f.pay_request_id = x.payreq_id LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id WHERE f.request_for LIKE '%Transporter%' AND f.payreq_status = '1' AND f.payreq_dt > '2024-01-01' AND x.trnsprtnm = '$trnsprt_id' AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_transporter b INNER JOIN fin_payment_entry u ON (u.id = b.payent_id) WHERE f.pay_request_id = b.pay_rqst_id AND u.trnsc_type ='Debit' AND u.pay_approval_stat NOT IN ('3','6')) ");

                $sqlBnkimpOthr = mysqli_query($con, "SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for, a.payreq_amt, a.payreq_status, b.id, b.othrhead, b.prtclr, b.reqst_amt as FromOthReqAmt, m.fullname FROM `fin_all_pay_request` a LEFT JOIN `fin_payment_request_others` b ON (a.pay_request_id = b.payreq_id) LEFT JOIN `mstr_emp` m ON (m.id= a.payreq_by_id) WHERE `request_for` LIKE 'Others' AND a.payreq_status = '1' AND a.payreq_dt > '2024-01-01' AND b.othrhead ='1' AND b.prtclr = '$trnsprt_id' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_others y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)  WHERE a.pay_request_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') ");

                if (!$sqlBnkimpTransport && !$sqlBnkimpOthr) {
                    die("Query failed: " . mysqli_error($con));
                } ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request for</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        function generateRows($queryResult, $dateFormat, &$grandTotalPayReq, &$db, $transport_name)
                        { // Pass by reference
                            $sl = 0;
                            while ($row = mysqli_fetch_object($queryResult)) {
                                $sl++;
                                $request_for = $row->request_for;
                                $payreqnum = isset($row->pr_num) ? $row->pr_num : 'NA';
                                $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
                                $payreq_amt = $row->payreq_amt;
                                $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq
                                $payreq_by = $row->fullname;

                        ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>
                                    <td class="text-center"><?php echo $request_for; ?></td>
                                    <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                    <td class="text-center"><?php echo $transport_name; ?></td>
                                    <td class="text-center"><?php echo $payreq_dt; ?></td>
                                    <td class="text-left"><?php echo $payreq_by; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        }
                        generateRows($sqlBnkimpTransport, $dateFormat, $grandTotalPayReq, $db, $transport_name); // Pass reference
                        generateRows($sqlBnkimpOthr, $dateFormat, $grandTotalPayReq, $db, $transport_name);  // Pass reference
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="2" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'DDP-S') { ?>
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
                        $resultjurnl = mysqli_query($con, "SELECT x.id AS DirectId, x.*, a.fullname, b.organisation, c.pname, d.spname FROM `fin_direct_payments` x INNER JOIN mstr_emp a ON (x.createdBy = a.id) INNER JOIN prj_organisation b ON (x.orgId = b.id) INNER JOIN prj_project c ON (x.prjid = c.id) INNER JOIN prj_subproject d ON (x.sprjid= d.id) WHERE x.id IS NOT NULL AND x.status NOT IN ('1','6') AND paymentType_code IN('2','5') AND paymentLedgerTo_no ='" . $trnsprt_id . "'  ORDER BY x.id DESC ");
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
                $sql34Adj = mysqli_query($con, "SELECT b.ref_no,b.dt,b.organisation,b.total_amount, m.fullname,  a.amount AS sum_for_pendin FROM exp_journal_expenditure a INNER JOIN exp_journal_entry b ON b.id = a.journal_id INNER JOIN mstr_emp m ON (m.id = b.entered_by) WHERE a.expense_reasons = '1' AND a.expense_reasons_subgroup = '$trnsprt_id' AND b.finl_aprvl IN ('0', '3','9')");

                if (!$sql34Adj) {
                    die("Query failed: " . mysqli_error($con));
                } ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request For</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Expense Total Amt.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Work Vendor Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        $sl = 0;
                        while ($row = mysqli_fetch_object($sql34Adj)) {
                            $sl++;
                            $request_for = 'Journal Expense';
                            $payreqnum = $row->ref_no;
                            $payreq_dt = date($dateFormat, strtotime($row->dt));
                            $total_amount = $row->total_amount;
                            $workVendorReqAmt = $row->sum_for_pendin;
                            $grandTotalPayReq += $workVendorReqAmt; // This will now modify the global $grandTotalPayReq
                            $payreq_by = $row->fullname;

                        ?>
                            <tr>
                                <td class="text-center"><?php echo $sl; ?></td>
                                <td class="text-center"><?php echo $request_for; ?></td>
                                <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                <td class="text-center"><?php echo $payreq_dt; ?></td>
                                <td class="text-left"><?php echo $payreq_by; ?></td>
                                <td class="text-right"><?php echo $db->formatIndianCurrencySP($total_amount, '1'); ?></td>
                                <td class="text-right"><?php echo $db->formatIndianCurrencySP($workVendorReqAmt, '1'); ?></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="6" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'ADI03-S') {
                $sql34Adj = mysqli_query($con, "SELECT b.adj_no,b.entry_date,b.enterby, a.dbt AS sum_for_pendin FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON b.id = a.adj_id WHERE a.inv_typ = '1' AND a.dc_typ = '1' AND a.nm = '$trnsprt_id' AND b.status NOT IN ('1', '6') ");

                if (!$sql34Adj) {
                    die("Query failed: " . mysqli_error($con));
                } ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request For</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Work Vendor Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        $sl = 0;
                        while ($row = mysqli_fetch_object($sql34Adj)) {
                            $sl++;
                            $request_for = 'Adjustment Invoice';
                            $payreqnum = $row->adj_no;
                            $payreq_dt = date($dateFormat, strtotime($row->entry_date));
                            $workVendorReqAmt = $row->sum_for_pendin;
                            $grandTotalPayReq += $workVendorReqAmt; // This will now modify the global $grandTotalPayReq
                            $payreq_by = $row->enterby;

                        ?>
                            <tr>
                                <td class="text-center"><?php echo $sl; ?></td>
                                <td class="text-center"><?php echo $request_for; ?></td>
                                <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                <td class="text-center"><?php echo $payreq_dt; ?></td>
                                <td class="text-left"><?php echo $payreq_by; ?></td>
                                <td class="text-right"><?php echo $db->formatIndianCurrencySP($workVendorReqAmt, '1'); ?></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'PR0243-SP') {
                // Array to hold all results
                $combinedResults = [];

                // Define an array of queries and their respective source names
                $queries = [
                    "Vendor" => "SELECT x.payreq_id AS pmtRqId,z.request_for,z.pr_num AS ReqNumber, x.prjnm,y.subprjid, z.payreq_dt AS EntryDate, z.payreq_amt AS ReqAmount, z.payreq_status,z.payreq_by_id, m.fullname,vj.vendor_name AS pymmentTo FROM `fin_payment_request_vendor_subprj` y INNER JOIN fin_payment_request_vendor x ON x.id = y.vndr_req_id INNER JOIN fin_all_pay_request z ON x.payreq_id = z.pay_request_id LEFT JOIN mstr_emp m ON (m.id = z.payreq_by_id) LEFT JOIN prj_vendor vj ON (vj.id = x.vendornm) WHERE  x.prjnm = '$prjnm' AND z.payreq_status NOT IN ('1','6')  ", //y.subprjid='$subPrj' AND

                    "Other" => "SELECT y.payreq_id AS pmtRqId, x.request_for,x.pr_num AS ReqNumber, y.prjid, y.subprj_id, y.prtclr,y.othrhead, x.payreq_dt AS EntryDate, x.payreq_amt AS ReqAmount, x.payreq_status, x.payreq_by_id, m.fullname FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_others` y ON y.payreq_id = x.pay_request_id LEFT JOIN mstr_emp m ON (m.id = x.payreq_by_id) WHERE x.request_for LIKE 'Others'  AND y.prjid='$prjnm' AND x.payreq_status NOT IN ('1','6') ", //AND y.subprj_id = '$subPrj'

                    "Transporter" => "SELECT a.pay_request_id AS pmtRqId,a.request_for,a.pr_num AS ReqNumber, b.prjid, b.subprj_id,a.payreq_dt AS EntryDate,a.payreq_amt AS ReqAmount,a.payreq_status,a.payreq_by_id, m.fullname,tj.transport_name AS pymmentTo FROM fin_all_pay_request a INNER JOIN fin_payment_request_transporter b ON b.payreq_id = a.pay_request_id LEFT JOIN mstr_emp m ON (m.id = a.payreq_by_id) LEFT JOIN prj_transport tj ON (tj.id = b.trnsprtnm) WHERE a.payreq_status NOT IN ('1','6') AND b.prjid = '$prjnm' $transport_extraCondition", //AND b.subprj_id = '$subPrj'

                    "Supplier" => "SELECT b.payreq_id AS pmtRqId, c.request_for,c.pr_num AS ReqNumber,b.prjctnm, b.sprjctnm,c.payreq_dt AS EntryDate, c.payreq_amt AS ReqAmount, c.payreq_amt AS totReqAmnt, c.payreq_status,c.payreq_by_id, m.fullname,sj.supplier_name AS pymmentTo FROM  fin_all_pay_request c INNER JOIN fin_payment_request_supplier b ON b.payreq_id = c.pay_request_id LEFT JOIN mstr_emp m ON (m.id = c.payreq_by_id) LEFT JOIN prj_supplier sj ON (sj.id = b.splrnm) WHERE c.payreq_status NOT IN ('1','6') AND b.prjctnm = '$prjnm' ", //AND b.sprjctnm = '$subPrj'

                    "Rent" => "SELECT b.payreq_id AS pmtRqId,b.client, c.request_for,c.pr_num AS ReqNumber,b.p_id, b.sp_id,c.payreq_dt AS EntryDate,b.rate AS ReqAmount,c.payreq_status,c.payreq_by_id, m.fullname FROM fin_payment_request_rent a INNER JOIN fin_payment_request_rent_details b ON a.id = b.last_rnt_req_id AND a.payreq_id = b.payreq_id INNER JOIN fin_all_pay_request c ON a.payreq_id = c.pay_request_id LEFT JOIN mstr_emp m ON (m.id = c.payreq_by_id) WHERE c.payreq_status NOT IN ('1','6') AND b.p_id='$prjnm' ", //AND b.sp_id= '$subPrj'

                    "Expense" => "SELECT 'Expense' AS request_for, a.id AS pmtRqId, a.req_no AS ReqNumber, a.req_for AS pymmentTo, a.project_id, a.sub_project_id, a.is_approve_show, a.total_amount AS ReqAmount,a.req_by AS payreq_by_id,a.created_on AS EntryDate, m.fullname FROM exp_payment_request a LEFT JOIN mstr_emp m ON (m.id = a.req_by) WHERE a.is_approve_show NOT IN ('1','6') AND a.project_id='$prjnm' ", //AND a.sub_project_id= '$subPrj'


                    "Cheque" => "SELECT 'Cheque Assign Entry' AS request_for, x.id as pmtRqId, y.no_ofchq AS ReqNumber, x.amount as ReqAmount, x.created_by AS payreq_by_id, x.created_on  AS EntryDate,  m.fullname,z.propstyp,z.prpsnm,z.prpsother, n.supplier_name AS pymmentTo  FROM `chqissueentry` x INNER JOIN chq_bkno_list y ON (x.chqno = y.id) INNER JOIN chq_rqentry z ON (x.reqno = z.id) INNER JOIN mstr_emp m ON (x.created_by = m.id) INNER JOIN prj_supplier n ON n.id = z.prtynm WHERE x.approvestatus NOT IN ('1','6')  AND x.prj_id='$prjnm' ", //AND a.sub_project_id= '$subPrj'

                    "LCAssignment" => "SELECT 'LC Discounting' AS request_for, x.id as pmtRqId,   x.lcd_uniqueId  AS ReqNumber, y.supplier_name AS pymmentTo, x.totl_amt_discunt as ReqAmount, x.created_by AS payreq_by_id, x.created_dt  AS EntryDate, m.fullname   FROM `fin_lc_discunt` x INNER JOIN prj_supplier y ON (x.suplr_id = y.id) INNER JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.aproval_status  NOT IN ('1','6') AND x.prj_id='$prjnm'", //AND a.sub_project_id= '$subPrj'

                    "Bill_Discounting" => "SELECT 'Bill Discounting' AS request_for, x.id as pmtRqId,   x.discount_req_no  AS ReqNumber, y.companynm AS pymmentTo, x.request_amount as ReqAmount, x.created_by AS payreq_by_id, x.created_on  AS EntryDate, m.fullname   FROM `fin_rxil_discounting` x INNER JOIN prj_creditor y ON (x.finacer_id = y.id) INNER JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.status  NOT IN ('1','6') AND x.prj_id='$prjnm'", //AND a.sub_project_id= '$subPrj'

                ];

                // Execute each query and combine results
                foreach ($queries as $sourceName => $query) {
                    //echo $query;
                    $result = mysqli_query($con, $query);
                    if (!$result) {
                        die("Query failed: " . mysqli_error($con));
                    }

                    while ($row = mysqli_fetch_object($result)) {
                        $row->source_name = $sourceName; // Add source name for identification
                        $combinedResults[] = $row;
                    }
                }

                // Grand total variable
                $grandTotalPayReq = 0.00; ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request For</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sl = 0;
                        foreach ($combinedResults as $row) {
                            $sl++;
                            $pymmentTo = '----';
                            $payreq_id = $row->pmtRqId;
                            $payreqnum = $row->ReqNumber;
                            $EntryDate = date($dateFormat, strtotime($row->EntryDate));
                            $payreq_amt = $row->ReqAmount;

                            $grandTotalPayReq += $payreq_amt; // Update grand total
                            $payreq_by = $row->fullname;
                            $request_type = $row->request_for; // The column name might differ, ensure correct mapping
                            if (in_array($request_type, ['Vendor', 'Transporter', 'Supplier', 'LC Discounting', 'Bill Discounting'])) {
                                $pymmentTo = $row->pymmentTo;
                            } else if ($request_type == "Others") {

                                $prclrid = $row->prtclr;
                                if ($prclrid != 0) {
                                    $sql = mysqli_query($con, " SELECT `lnkwith`, `col_nm`  FROM `fin_grouping_subtype`  WHERE `id` = '$row->othrhead' ");

                                    if ($sql && mysqli_num_rows($sql) > 0) {
                                        $res = mysqli_fetch_object($sql);
                                        $lnkwith = $res->lnkwith;
                                        $col_nm = $res->col_nm;

                                        $gtprtclr = mysqli_query($con, " SELECT `id`, `$col_nm`  FROM `$lnkwith`  WHERE `id` = '$prclrid' ");

                                        if ($gtprtclr && mysqli_num_rows($gtprtclr) > 0) {
                                            $fthprtclr = mysqli_fetch_object($gtprtclr);
                                            $pymmentTo = $fthprtclr->$col_nm;
                                        } else {
                                            $pymmentTo = "Details Not Found";
                                        }
                                    } else {
                                        $pymmentTo = "Invalid Other Head Details";
                                    }
                                } else {
                                    $pymmentTo = "Not Available";
                                }
                            } else if ($request_type == "Expense" || $request_type == 'Journal Expense') {
                                $pymmentTo = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$row->pymmentTo");
                            } else if ($request_type == "Rent") {
                                $client = $row->client;
                                $pymmentTo = $db->shownamefromidAlt("companynm", "prj_creditor", "id='$client'");
                            } else if ($request_type == "Cheque") {
                                $propstyp = $row->propstyp;
                                $prpsnm = $row->prpsnm;

                                if ($propstyp == '1' && $prpsnm == '1') {
                                    $pymmentTo = $row->pymmentTo;
                                } else {
                                    $pymmentTo = $row->prpsother;
                                }
                            }
                        ?>
                            <tr>
                                <td class="text-center"><?php echo $sl; ?></td>
                                <td class="text-center"><?php echo $request_type; ?></td>
                                <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                <td class="text-left"><?php echo breakLineWithSpace($pymmentTo); ?></td>
                                <td class="text-center"><?php echo $EntryDate; ?></td>
                                <td class="text-left"><?php echo $payreq_by; ?></td>
                                <td class="text-right"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan='6' class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                        </tooft>
                </table>
            <?php
            } else if ($subAction == 'PA01-SP') {  ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Request For</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Assign to (Payee Name) </th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Assign Date</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Status</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Approval Status</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Status Details</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Assign Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        function calculateAssignedAmounts($table, $request_for, $paid_amount_column, $adionlCondition, $con)
                        {
                            $sql = "SELECT x.id AS EntId, x.$paid_amount_column AS PaidAmnt,y.id as payentid, y.preqnum AS PayRequestNum, y.pay_approval_stat, y.trnscto, r.transac_dt AS BankTranscDate , y.payee_nm,y.confirmation_status,y.confirmation_stage,y.frst_apprv FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id  WHERE y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat IN ('0', '1') ";

                            $sqAssignEnt = mysqli_query($con, $sql);

                            $assignments = []; // Array to hold assignment data

                            if ($sqAssignEnt) {
                                while ($res = mysqli_fetch_object($sqAssignEnt)) {
                                    $PayAssignAmnt = $res->PaidAmnt;
                                    $pay_approval_stat = $res->pay_approval_stat;
                                    $stat = $res->confirmation_status;
                                    $emplid = $res->frst_apprv;
                                    $url = "finance/bankassign/confirmation_approval.php";
                                    $menuid = getMenuById($con, $url);
                                    $deptid = getdeptid($con, $emplid);
                                    $stage_no = $res->confirmation_stage;
                                    $prjid = '';
                                    $sprjid = '';
                                    $request_amount = '';
                                    $dtlstable = "payment_assign_cnfm_htry"; // history table name
                                    $dtlsrefidcol = "parent_id"; // history table foreign key
                                    $getfield_id = "stat_msg_by"; // history table approval id store feild
                                    $dtlsstatuscol = "status"; // history table approval status
                                    $tblid = "id"; // primary key of main table
                                    $refid = $res->payentid;
                                    $stageColumnHistory = "aprvstg";
                                    $org_id = '';
                                    if ($stat == '0') {
                                        $status = 'Request Raised';
                                    } elseif ($stat != '1') {
                                        $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $res->payentid, 'stage_remark', 'status');
                                        $status = $status;
                                    } elseif ($stat == '1') {
                                        $status = 'Approved';
                                    }

                                    if ($stat == 0 || $stat == 2) {
                                        $sts_Dtls =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $emplid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                                    } else {
                                        $sts_Dtls = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $res->payentid, $stat, 'stat_msg_by');
                                    }
                                    $payee_nm = $res->payee_nm;
                                    if ($pay_approval_stat == '1') {
                                        $sts_msg = 'Pending for Final Assign';
                                    } else if ($pay_approval_stat == '0') {
                                        $sts_msg = 'Pending for Inistial Assign';
                                    }
                                    $assignments[] = [
                                        'PayAssignAmnt' => $PayAssignAmnt,
                                        'payee_nm' => $payee_nm,
                                        'PayRequestNum' => $res->PayRequestNum ? $res->PayRequestNum : 'Not Available',
                                        'BankTranscDate' => $res->BankTranscDate,
                                        'sts_msg' => $sts_msg,
                                        'sts_Dtls' => $sts_Dtls,
                                        'status' => $status,
                                    ];
                                }
                            }
                            return $assignments; // Return only assignments
                        }
                        $AssignAllAmountSubprj = 0;
                        $categories = [
                            ['table' => 'fin_payment_entry_vendor', 'request_for' => 'Vendor', 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prjct_name ='$prjnm'  "], //AND x.subprjct_nm ='$subPrj'
                            ['table' => 'fin_payment_entry_others', 'request_for' => 'Others', 'paid_amount_column' => 'paid_othr_amt', 'condition' => " AND x.prj_name ='$prjnm'  "], //AND x.sprj_name ='$subPrj'
                            ['table' => 'fin_payment_entry_transporter', 'request_for' => 'Transporter', 'paid_amount_column' => 'paidamnt', 'condition' => " AND x.prjctnm ='$prjnm'  "], //AND x.subprjnm ='$subPrj'
                            ['table' => 'fin_payment_entry_supplier', 'request_for' => 'Supplier', 'paid_amount_column' => 'paid_amount', 'condition' => " AND x.prj_name ='$prjnm'  "], //AND x.subprjid ='$subPrj'
                            ['table' => 'fin_payment_entry_rent', 'request_for' => 'Rent', 'paid_amount_column' => 'paid_rent_amt', 'condition' => " AND x.prjct ='$prjnm'  "], //AND x.sub_prj ='$subPrj'
                            ['table' => 'fin_payment_entry_expense', 'request_for' => 'Expense', 'paid_amount_column' => 'paid_exp_amt', 'condition' => " AND x.prjct ='$prjnm'  "], //AND x.sub_prjct ='$subPrj'
                            ['table' => 'fin_payment_entry_lc', 'request_for' => 'LC_Processing', 'paid_amount_column' => 'total_amt', 'condition' => " AND x.prj_id ='$prjnm'  "], //AND x.sub_prjct ='$subPrj'
                            ['table' => 'fin_payment_entry_chq', 'request_for' => 'Cheque', 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prj_id ='$prjnm'  "], //AND x.sub_prjct ='$subPrj'
                            ['table' => 'fin_payment_entry_rxil', 'request_for' => 'Bill_Discounting', 'prjandsprj' => "x.prj_id AS PrjId, x.subprj_id AS SprjId", 'paid_amount_column' => 'total_amount', 'condition' => " AND x.prj_id ='$prjnm'"],
                        ];

                        $sl = 0;
                        foreach ($categories as $category) {
                            $assignments = calculateAssignedAmounts($category['table'], $category['request_for'], $category['paid_amount_column'], $category['condition'], $con);

                            foreach ($assignments as $assignment) {
                                $sl++;
                                $AssignAllAmountSubprj += $assignment['PayAssignAmnt'];

                                echo '<tr>
                                  <td class="text-center" style="vertical-align:middle">' . $sl . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . $category['request_for'] . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . breakLineWithSpace($assignment['PayRequestNum']) . '</td>
                                  <td class="text-left" style="vertical-align:middle">' . $assignment['payee_nm'] . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . date($dateFormat, strtotime($assignment['BankTranscDate'])) . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . $assignment['sts_msg'] . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . $assignment['status'] . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . $assignment['sts_Dtls'] . '</td>
                                  <td class="text-right" style="vertical-align:middle">' . $db->formatIndianCurrencySP($assignment['PayAssignAmnt'], '1') . '</td>
                                </tr>';
                            }
                        }

                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="7" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="3" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($AssignAllAmountSubprj, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'PBNK-SP') { // done only pending Excel

                $sqlBnkimpSplr_pr = mysqli_query($con, "SELECT b.request_for,a.payreq_id, a.sreqnum AS pr_num,b.pr_num as Mainpr_num,b.payreq_status, a.reqamt AS payreq_amt, z.supplier_name as pmtFor, b.payreq_dt,m.fullname, c.prjctnm, c.sprjctnm FROM fin_payment_request_supplier_pr a INNER JOIN fin_payment_request_supplier c ON (c.payreq_id = a.payreq_id) INNER JOIN fin_all_pay_request b ON (a.payreq_id = b.pay_request_id) LEFT JOIN prj_supplier z ON (z.id =b.party_name) LEFT JOIN mstr_emp m ON (m.id = b.payreq_by_id) WHERE a.reqamt != '0' AND b.payreq_status = '1' AND c.prjctnm = '$prjnm' AND b.payreq_dt > '2024-01-01'  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry x WHERE a.sreqnum = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_supplier y  INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)  WHERE a.payreq_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') "); //AND c.sprjctnm = '$subPrj'

                $sqlBnkimpSplr_tr = mysqli_query($con, "SELECT b.request_for,a.payreq_id, a.streqnum AS pr_num,b.pr_num as Mainpr_num,b.payreq_status, a.trans_req AS payreq_amt, z.supplier_name as pmtFor, b.payreq_dt,m.fullname, c.prjctnm, c.sprjctnm FROM fin_payment_request_supplier_transport a INNER JOIN fin_payment_request_supplier c ON (c.payreq_id = a.payreq_id) INNER JOIN fin_all_pay_request b ON (a.payreq_id = b.pay_request_id) LEFT JOIN prj_supplier z ON (z.id =b.party_name) LEFT JOIN mstr_emp m ON (m.id = b.payreq_by_id) WHERE a.trans_req != '0' AND b.payreq_status = '1' AND c.prjctnm = '$prjnm'  AND b.payreq_dt > '2024-01-01'  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry x WHERE a.streqnum = x.preqnum  AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_supplier y  INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)  WHERE a.payreq_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit')"); //AND c.sprjctnm = '$subPrj'

                $sqlBnkimpVendor = mysqli_query($con, "SELECT f.id, f.pay_request_id, f.pr_num AS pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.vendornm, m.fullname, v.vendor_name as pmtFor FROM fin_all_pay_request f INNER JOIN fin_payment_request_vendor x ON f.pay_request_id = x.payreq_id LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id LEFT JOIN prj_vendor v ON (v.id = x.vendornm) WHERE f.request_for LIKE '%Vendor%' AND f.payreq_status = '1' AND f.payreq_dt > '2024-01-01' AND f.project_id = '$prjnm'  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry a WHERE f.pr_num = a.preqnum AND a.pay_approval_stat NOT IN ('3','6') AND a.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_vendor b INNER JOIN fin_payment_entry u ON (u.id = b.payent_id) WHERE f.pay_request_id = b.pay_rqst_id  AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') "); //AND f.sub_prj = '$subPrj'

                $sqlBnkimpOthr = mysqli_query($con, "SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for, a.payreq_amt, a.payreq_status, b.id, b.othrhead, b.prtclr, b.reqst_amt as FromOthReqAmt, m.fullname FROM `fin_all_pay_request` a INNER JOIN `fin_payment_request_others` b ON (a.pay_request_id = b.payreq_id) LEFT JOIN `mstr_emp` m ON (m.id= a.payreq_by_id)  WHERE `request_for` LIKE 'Others' AND a.payreq_status = '1' AND b.prjid = '$prjnm'  AND a.payreq_dt > '2024-01-01' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_others y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)    WHERE a.pay_request_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') ");  // AND b.subprj_id = '$subPrj'

                $sqlBnkimpTrans =  mysqli_query($con, "SELECT a.pay_request_id AS pmtRqId,a.request_for,a.pr_num AS pr_num, b.prjid, b.subprj_id,a.payreq_dt AS payreq_dt,a.payreq_amt AS payreq_amt,a.payreq_status,a.payreq_by_id, m.fullname,tj.transport_name AS pmtFor FROM fin_all_pay_request a INNER JOIN fin_payment_request_transporter b ON b.payreq_id = a.pay_request_id LEFT JOIN mstr_emp m ON (m.id = a.payreq_by_id) LEFT JOIN prj_transport tj ON (tj.id = b.trnsprtnm) WHERE a.payreq_status='1' AND b.prjid = '$prjnm' AND a.payreq_dt > '2024-01-01' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_transporter y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)  WHERE a.pay_request_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit')"); // AND b.subprj_id = '$subPrj'

                $sqlBnkimpRent = mysqli_query($con, "SELECT b.payreq_id AS pmtRqId,b.client, c.request_for,c.pr_num AS pr_num,b.p_id, b.sp_id,c.payreq_dt AS payreq_dt,b.rate AS payreq_amt,c.payreq_status,c.payreq_by_id, m.fullname FROM fin_payment_request_rent a INNER JOIN fin_payment_request_rent_details b ON a.id = b.last_rnt_req_id AND a.payreq_id = b.payreq_id INNER JOIN fin_all_pay_request c ON a.payreq_id = c.pay_request_id LEFT JOIN mstr_emp m ON (m.id = c.payreq_by_id) WHERE c.payreq_status='1' AND b.p_id='$prjnm' AND c.payreq_dt > '2024-01-01'  AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE c.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_rent y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)   WHERE c.pay_request_id = y.pay_rqst_id  AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') "); //AND b.sp_id= '$subPrj'

                $sqlBnkimpExpense  = mysqli_query($con, "SELECT 'Expense' AS request_for, a.id AS pmtRqId, a.req_no AS pr_num, a.req_for AS pmtFor, a.project_id, a.sub_project_id, a.is_approve_show, a.total_amount AS payreq_amt,a.req_by AS payreq_by_id,a.created_on AS payreq_dt, m.fullname FROM exp_payment_request a LEFT JOIN mstr_emp m ON (m.id = a.req_by) WHERE a.is_approve_show ='1' AND a.project_id='$prjnm' AND a.created_on > '2024-01-01'  AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.req_no = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_expense y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)   WHERE a.id = y.pay_rqst_id  AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') "); //AND a.sub_project_id= '$subPrj'

                $sqlBnkimpLC_Discounting  = mysqli_query($con, "SELECT 'LC_Discounting' AS request_for, x.id AS pmtRqId, x.lcd_uniqueId AS pr_num, y.supplier_name AS pmtFor, x.id,x.lcd_uniqueId,x.lc_no_id, x.created_dt AS payreq_dt ,x.prj_id,x.subprj_id,x.totl_amt_discunt AS payreq_amt ,x.aproval_status, m.fullname FROM `fin_lc_discunt` x INNER JOIN prj_supplier y ON (x.suplr_id = y.id) INNER JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.aproval_status ='1' AND x.prj_id='$prjnm' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry u WHERE x.lcd_uniqueId = u.preqnum AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_lc y INNER JOIN fin_payment_entry v ON (v.id = y.payent_id)   WHERE x.id = y.pay_rqst_id  AND v.pay_approval_stat NOT IN ('3','6') AND v.trnsc_type ='Debit') "); //AND a.sub_project_id= '$subPrj'

                $sqlBnkimpCheque  = mysqli_query($con, "SELECT 'Cheque' AS request_for, x.id AS pmtRqId, z.chquniqnm AS pr_num,z.propstyp,z.prpsnm,z.prpsother, n.supplier_name AS pmtFor, x.id as chqIssueEntryId, x.chqno as chqBokNoId,x.subprj_id, x.prj_id, x.reqno as chqReqEntid, x.amount AS payreq_amt, x.created_on AS payreq_dt , y.no_ofchq, z.chquniqnm, x.approvestatus, m.fullname FROM `chqissueentry` x INNER JOIN chq_bkno_list y ON (x.chqno = y.id) INNER JOIN chq_rqentry z ON (x.reqno = z.id) INNER JOIN mstr_emp m ON (x.created_by = m.id) INNER JOIN prj_supplier n ON n.id = z.prtynm WHERE x.approvestatus ='1' AND x.prj_id='$prjnm'  AND NOT EXISTS( SELECT 1 FROM fin_payment_entry u WHERE z.chquniqnm = u.preqnum AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_chq t INNER JOIN fin_payment_entry v ON (v.id = t.payent_id)   WHERE x.id = t.chqno  AND v.pay_approval_stat NOT IN ('3','6') AND v.trnsc_type ='Debit') "); //AND a.sub_project_id= '$subPrj'

                $sqlBnkimpBillDiscount  = mysqli_query($con, "SELECT 'Bill Discount' AS request_for, x.id AS pmtRqId, x.discount_req_no AS pr_num, x.finacer_id AS pmtFor, x.request_amount AS payreq_amt, x.created_on AS payreq_dt, m.fullname,  FROM `fin_rxil_discounting` x  INNER JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.status ='1' AND x.prj_id='$prjnm'  AND NOT EXISTS( SELECT 1 FROM fin_payment_entry u WHERE x.discount_req_no = u.preqnum AND u.pay_approval_stat NOT IN ('3','6') AND u.trnscto='Bill_Discounting' AND u.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_rxil t INNER JOIN fin_payment_entry v ON (v.id = t.payent_id)   WHERE x.id = t.pay_rqst_id  AND v.pay_approval_stat NOT IN ('3','6') AND v.trnscto='Bill_Discounting' AND v.trnsc_type ='Debit') "); //AND a.sub_project_id= '$subPrj'




                if (!$sqlBnkimpSplr_pr && !$sqlBnkimpSplr_tr && !$sqlBnkimpVendor && !$sqlBnkimpOthr && !$sqlBnkimpTrans && !$sqlBnkimpRent && !$sqlBnkimpExpense && !$sqlBnkimpLC_Discounting && !$sqlBnkimpCheque && !$sqlBnkimpBillDiscount) {
                    die("Query failed: " . mysqli_error($con));
                } ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request for</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        $sl = 0;
                        function generateRows($con, $queryResult, $dateFormat, &$grandTotalPayReq, &$db, &$sl)
                        { // Pass by reference
                            while ($row = mysqli_fetch_object($queryResult)) {
                                $sl++;
                                $pmtFor = '---';
                                $request_for = $row->request_for;
                                if ($request_for == 'Supplier' || $request_for == 'Vendor' || $request_for == 'Transporter' || $request_for == 'LC_Discounting' || $request_for == 'Bill_Discounting') {
                                    $pmtFor = $row->pmtFor;
                                } else if ($request_for == "Expense") {
                                    $pmtFor = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$row->pmtFor");
                                } else if ($request_for == "Others") {
                                    $prclrid = $row->prtclr;
                                    if ($prclrid != 0) {
                                        $sql = mysqli_query($con, " SELECT `lnkwith`, `col_nm`  FROM `fin_grouping_subtype`  WHERE `id` = '$row->othrhead' ");
                                        if ($sql && mysqli_num_rows($sql) > 0) {
                                            $res = mysqli_fetch_object($sql);
                                            $lnkwith = $res->lnkwith;
                                            $col_nm = $res->col_nm;
                                            $gtprtclr = mysqli_query($con, " SELECT `id`, `$col_nm`  FROM `$lnkwith`  WHERE `id` = '$prclrid' ");
                                            if ($gtprtclr && mysqli_num_rows($gtprtclr) > 0) {
                                                $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                $pmtFor = $fthprtclr->$col_nm;
                                            } else {
                                                $pmtFor = "Details Not Found";
                                            }
                                        } else {
                                            $pmtFor = "Invalid Other Head Details";
                                        }
                                    } else {
                                        $pmtFor = "Not Available";
                                    }
                                } else if ($request_for == 'Cheque') {
                                    $propstyp = $row->propstyp;
                                    $prpsnm = $row->prpsnm;

                                    if ($propstyp == '1' && $prpsnm == '1') {
                                        $pmtFor = $row->pmtFor;
                                    } else {
                                        $pmtFor = $row->prpsother;
                                    }
                                } else if ($request_for == 'LC Entry') {
                                    $pmtFor = $row->purpose;
                                } else if ($request_for == 'Rent') {
                                    $client = $row->client;
                                    $pmtFor = $db->shownamefromidAlt("companynm", "prj_creditor", "id='$client'");
                                }

                                $payreqnum = isset($row->pr_num) ? $row->pr_num : 'NA';
                                $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
                                $payreq_amt = $row->payreq_amt;
                                $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq
                                $payreq_by = $row->fullname;

                        ?>
                                <tr>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $sl; ?></td>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $request_for; ?></td>
                                    <td class="text-center p-0 pt-1" style="vertical-align: middle;">
                                        <?php
                                        if ($request_for == 'Supplier') { ?>
                                            <label class="text-danger"><?php echo breakLineWithSpace($row->Mainpr_num); ?></label>
                                            <hr class="border border-danger border-2 opacity-50 p-0 b-0 mt-1">
                                        <?php }  ?>
                                        <?php echo breakLineWithSpace($payreqnum); ?>
                                    </td>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $pmtFor; ?></td>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $payreq_dt; ?></td>
                                    <td class="text-left" style="vertical-align: middle;"><?php echo $payreq_by; ?></td>
                                    <td class="text-right" style="vertical-align: middle;"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        }
                        generateRows($con, $sqlBnkimpSplr_pr, $dateFormat, $grandTotalPayReq, $db, $sl); // Pass reference
                        generateRows($con, $sqlBnkimpSplr_tr, $dateFormat, $grandTotalPayReq, $db, $sl); // Pass reference
                        generateRows($con, $sqlBnkimpVendor, $dateFormat, $grandTotalPayReq, $db, $sl); // Pass reference
                        generateRows($con, $sqlBnkimpOthr, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpTrans, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpRent, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpExpense, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpLC_Discounting, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpCheque, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpBillDiscount, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference

                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="2" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            }  ?>
        </div>
    </div>
<?php
} ?>