<?php
include("../../../config.php");
require_once('../../../auth.php');
include "../../dbFunctions.php";
include('../../../approvalmatrixfunction.php');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
$db = new Dbfunctions($con);
setlocale(LC_NUMERIC, 'en_IN');

$sessionid = $_SESSION['ERP_SESS_ID'];
$action = $_REQUEST['action'];
//$usrtype = $_REQUEST['usrtype'];
//$p_no = $_POST['p_no'];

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

if ($action == "getSprj-Val_Crl") {
    // This Concept is Changed Previously this is based on the project and Subproject but Now as per ther requrment only Project wise is present
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = " AND x.pay_request_id !='$editpageId' ";
    } else {
        $extraCondition = '';
    }

    // Get POST parameters
    $p_id = $_POST['p_id'];
    $Sp_id = $_POST['Sp_id'] ?? '';

    // Initialize variables
    $variables = [
        'project_value' => 0,  // Project Value Sub-project wise
        'CrLimitID' => 0,      // Approved Project Crdit limit ID Sub-project Wise  
        'credit_amount' => 0,  //  Approved Proejct Credit Limit Amount Sub-project Wise

        'sprjReqApprovAmount' => 0, // Total  Approved Payment Request Amount (Vendor,Other, Transport, Suppllier,Rent,Expense By me, Lc, Cheq) with date >2024-01-01
        'sprjReqPendingAmount' => 0, // Total  Approved Payment Request Amount (Vendor,Other, Transport, Suppllier,Rent,Expense By me, Lc, Cheq)

        'sprjReqApvButNotAsignAmount' => 0, // Total Pending to assign Amount subprojec-filter basis ( Vendor,Other, Transport, Suppllier,Rent,Expense By me, Lc )
        'sprjReqBankingImpPending' => 0, // Request approved but banking import not done
        'TotImpsBalanceSubPrjBasis' => 0, // Subproject Wise In-process balance 

        'GrandTotSuprjBalance' => 0,   // Subproject wise balance after all calculation 

        'sprjWiseDRCRBalance' => 0, //  Subproject wise Debit /Credit Balance
        'sprjTotPaidBalance' => 0, // Sub-project wise total paid amount till now (Assign Approved =2)
        'totalCollAmt' => 0,    //  Subproject wise Collection Amount
    ];
    $AssignAllAmountSubprj = 0;
    $AssignPendingAmountSubprj = 0;
    $AssignApprovedAmountSubprj = 0;

    // Query for project valuation
    $squery = mysqli_query($con, "SELECT SUM(project_value) AS totProjectValue FROM `prj_valuation` WHERE `project_id` = '$p_id'  AND `approve_status` = 1 ORDER BY `project_id` DESC");
    if ($squery && mysqli_num_rows($squery) > 0) {
        $res = mysqli_fetch_object($squery);
        $variables['project_value'] = $res->totProjectValue;
    } else {
        $variables['project_value'] = '0.00';
    }

    // Query to get the Sub-project Wise credit Limit amount (Approved and Active)
    $squery2 = mysqli_query($con, "SELECT `id`, `credit_amount`,`credit_type` FROM `project_cr_limit` WHERE `status` = 1 AND `form_date` <= CURDATE() AND `exp_date` >= CURDATE()  AND `project_id` = '$p_id' ORDER BY `created_dt` DESC LIMIT 1");
    if ($squery2 && mysqli_num_rows($squery2) > 0) {
        $res = mysqli_fetch_object($squery2);
        $variables['credit_amount'] = $res->credit_amount;
        $variables['CrLimitID'] = $res->id;
        $variables['credit_type'] = $res->credit_type;
    } else {
        $variables['credit_amount'] = '0.00';
        $variables['credit_type'] = '';
    }

    if ($variables['project_value'] > 0 && $variables['credit_type'] == '3') { // This is implemented newly 02-03-2026 as If manully credit limit provided then after project value declare it will treated as Experied
        $variables['credit_amount'] = '0.000';
    }

    function calculateTotalAmounts($con, $Sp_id,  $p_id, $extraCondition)
    {
        $totalApprovedAmount = 0.0;
        $totalPendingAmount = 0.0;

        // Define the sectors with table and conditions
        $sectors = [
            'Vendor' => [
                'table' => 'fin_payment_request_vendor',
                'join' => 'INNER JOIN `fin_payment_request_vendor_subprj` z ON z.vndr_req_id = y.id AND z.payreqid = x.pay_request_id',
                'conditions' => " y.prjnm = '$p_id' ", //x.sub_prj = '$Sp_id' AND
                'amount_column' => 'x.payreq_amt'  // Default column for this sector
            ],
            'others' => [
                'table' => 'fin_payment_request_others',
                'conditions' => " y.prjid = '$p_id'",  //y.subprj_id = '$Sp_id' AND
                'amount_column' => 'x.payreq_amt'  // Default column for this sector
            ],
            'Transporter' => [
                'table' => 'fin_payment_request_transporter',
                'conditions' => " y.prjid = '$p_id' $extraCondition ",  //y.subprj_id = '$Sp_id' AND
                'amount_column' => 'x.payreq_amt'  // Default column for this sector
            ],
            'Supplier' => [
                'table' => 'fin_payment_request_supplier',
                'conditions' => "y.prjctnm = '$p_id' ", //AND y.sprjctnm = '$Sp_id'
                'amount_column' => 'y.ttl_reqamt'  // Corrected column for supplier sector
            ],
            'rent' => [
                'table' => 'fin_payment_request_rent',
                'join' => 'INNER JOIN fin_payment_request_rent_details z ON y.id = z.last_rnt_req_id AND y.payreq_id = z.payreq_id',
                'conditions' => "z.p_id = '$p_id' ", //AND z.sp_id = '$Sp_id'
                'amount_column' => 'z.rate'  // Corrected column for rent sector
            ]
        ];


        foreach ($sectors as $sector => $data) {


            $query = "SELECT {$data['amount_column']} AS amount, x.payreq_status, x.payreq_dt FROM `fin_all_pay_request` x INNER JOIN `{$data['table']}` y ON y.payreq_id = x.pay_request_id " . (isset($data['join']) ? $data['join'] : '') . " WHERE x.request_for LIKE '$sector' AND x.payreq_status !='6' AND " . $data['conditions']; // This extraCondition is only for while eidt so do not remove it (vendor only)
            //echo $query;echo "<hr>";
            $result = mysqli_query($con, $query);
            if ($result) {
                while ($res = mysqli_fetch_object($result)) {
                    // Add to approved amount (with date condition)
                    $dateObj = new DateTime($res->payreq_dt);
                    $comparisonDateObj = new DateTime('2024-01-01');
                    if ($res->payreq_status == '1' && ($dateObj > $comparisonDateObj) && $sector != 'Supplier') { // Supplier we did not consider becuase below is there seperatly
                        $totalApprovedAmount += $res->amount;
                    }
                    // Add to pending amount (without date condition)
                    if ($res->payreq_status != '1') {
                        $totalPendingAmount += $res->amount;
                    }
                }
            }
        }

        return [
            'totalApprovedAmount' => $totalApprovedAmount ?: '0.0',
            'totalPendingAmount' => $totalPendingAmount ?: '0.0',
        ];
    }
    // Call the function //###- Note:- This is returned Payment request of (vendor,others,Transporter,supplier,rent)
    $variablesSubprjFiltr = calculateTotalAmounts($con, $Sp_id, $p_id, $extraCondition);

    // Store the combined results in your variables
    $variables['sprjReqApprovAmount'] = $variablesSubprjFiltr['totalApprovedAmount'];
    $variables['sprjReqPendingAmount'] = $variablesSubprjFiltr['totalPendingAmount'];


    $sqExpBymeReq = mysqli_query($con, "SELECT a.total_amount,a.is_approve_show,a.req_no,a.created_on  FROM exp_payment_request a WHERE a.project_id='$p_id'  AND a.is_approve_show !='6'"); //AND a.sub_project_id='$Sp_id'
    $ExptotPendingReq = 0;
    $ExptotApproved = 0;
    if ($sqExpBymeReq) {
        while ($res = mysqli_fetch_object($sqExpBymeReq)) {
            $total_amount = $res->total_amount ?: '0.0';
            $is_approve_show = $res->is_approve_show;
            $created_on = $res->created_on;
            $dateObj = new DateTime($created_on);
            $comparisonDateObj = new DateTime('2024-01-01');
            if ($is_approve_show != '1') {   //  here not equal to 3 Menas Pending Status without date range 
                $ExptotPendingReq += $total_amount;
            }
            if ($is_approve_show == '1' && ($dateObj > $comparisonDateObj)) { //  here  equal to 3 Menas Approved Status With date range 
                $ExptotApproved += $total_amount;
            }
        }
    }




    $variables['sprjReqApprovAmount'] +=  ($ExptotApproved);  // This is total Approved Payment request (2024-01-01)  --- Subproject Filter 
    $variables['sprjReqPendingAmount'] += ($ExptotPendingReq); // This is total pending payment reqeust (2024-01-01)--- Subproject Filter


    // Below section for the Payment Assignment
    function calculateAssignedAmounts($table, $request_for, $paid_amount_column, $adionlCondition, $con)
    {
        $sql = " SELECT x.id AS EntId,  $paid_amount_column AS PaidAmnt, y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate,y.trnscto  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat NOT IN ('3', '6')";

        $sqAssignEnt = mysqli_query($con, $sql);

        $amounts = [
            'AssignPendingAmount' => 0.0,
            'AssignApprovedAmount' => 0.0,
            'AssignAllAmountWithDateRange' => 0.0,
        ];

        if ($sqAssignEnt) {
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
                $PaidAmnt = $res->PaidAmnt;
                $PayRequestNum = $res->PayRequestNum;
                $PayRequestId = $res->PayRequestId;
                $AssignStatus = $res->pay_approval_stat;
                $BankTranscDate = $res->BankTranscDate;

                // Add to pending by default, unless it is an approved record
                if ($AssignStatus == '0' || $AssignStatus == '1') {
                    $amounts['AssignPendingAmount'] += $PaidAmnt;
                }
                if ($AssignStatus == '2') {
                    $amounts['AssignApprovedAmount'] += $PaidAmnt;
                }
                // need changes here becuase here Expense payment not present in fin_all_pay_request 
                if ($BankTranscDate > '2024-01-01' && $request_for != 'Expense') {
                    // For approved payments, check if BankTranscDate and PayRequest conditions are met
                    if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                        $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '$PayRequestId' OR pr_num = '$PayRequestNum'";
                        $sqlCheckResult = mysqli_query($con, $sqlCheck);
                        if ($sqlCheckResult) {
                            while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                $payreq_dt = $resCheck->payreq_dt;
                                // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                                if ($payreq_dt > '2024-01-01') {
                                    $amounts['AssignAllAmountWithDateRange'] += $PaidAmnt;
                                }
                            }
                        }
                    }
                } else if ($BankTranscDate > '2024-01-01' && $request_for == 'Expense') {
                    if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                        $sqlCheck1 = "SELECT a.created_on AS payreq_dt FROM exp_payment_request a  WHERE a.id = '$PayRequestId' OR a.req_no = '$PayRequestNum'";
                        $sqlCheckResult1 = mysqli_query($con, $sqlCheck1);
                        if ($sqlCheckResult1) {
                            while ($resCheck = mysqli_fetch_object($sqlCheckResult1)) {
                                $payreq_dt1 = $resCheck->payreq_dt;
                                // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                                if ($payreq_dt1 > '2024-01-01') {
                                    $amounts['AssignAllAmountWithDateRange'] += $PaidAmnt;
                                }
                            }
                        }
                    }
                }
            }
        }
        return $amounts;
    }

    $vendorAssignment = calculateAssignedAmounts('fin_payment_entry_vendor', 'Vendor', 'r.transac_amt', " AND x.prjct_name ='$p_id'  ", $con); //AND x.subprjct_nm ='$Sp_id'
    $AssignAllAmountSubprj += $vendorAssignment['AssignAllAmountWithDateRange'];
    $AssignPendingAmountSubprj += $vendorAssignment['AssignPendingAmount'];
    $AssSpjV = $vendorAssignment['AssignPendingAmount'];
    $AssignApprovedAmountSubprj += $vendorAssignment['AssignApprovedAmount'];

    $OtherAssignment = calculateAssignedAmounts('fin_payment_entry_others', 'Others', 'r.transac_amt', " AND x.prj_name ='$p_id'  ", $con); //AND x.sprj_name ='$Sp_id'
    $AssignAllAmountSubprj += $OtherAssignment['AssignAllAmountWithDateRange'];
    $AssignPendingAmountSubprj += $OtherAssignment['AssignPendingAmount'];
    $AssSpjOth = $OtherAssignment['AssignPendingAmount'];
    $AssignApprovedAmountSubprj += $OtherAssignment['AssignApprovedAmount'];

    $TransAssignment = calculateAssignedAmounts('fin_payment_entry_transporter', 'Transporter', 'r.transac_amt', " AND x.prjctnm ='$p_id'  ", $con); //AND x.subprjnm ='$Sp_id'
    $AssignAllAmountSubprj += $TransAssignment['AssignAllAmountWithDateRange'];
    $AssignPendingAmountSubprj += $TransAssignment['AssignPendingAmount'];
    $AssSpjT = $TransAssignment['AssignPendingAmount'];
    $AssignApprovedAmountSubprj += $TransAssignment['AssignApprovedAmount'];

    // Supplier part Removed From here as the Supplier payment request have some different approach (One payment request having sub-payment child payments) #sree 14-02-2025

    $RentAssignment = calculateAssignedAmounts('fin_payment_entry_rent', 'Rent', 'r.transac_amt', " AND x.prjct ='$p_id' ", $con); //AND x.sub_prj ='$Sp_id'
    $AssignAllAmountSubprj += $RentAssignment['AssignAllAmountWithDateRange'];
    $AssignPendingAmountSubprj += $RentAssignment['AssignPendingAmount'];
    $AssSpjR = $RentAssignment['AssignPendingAmount'];
    $AssignApprovedAmountSubprj += $RentAssignment['AssignApprovedAmount'];

    $ExpBymeAssignment = calculateAssignedAmounts('fin_payment_entry_expense', 'Expense', 'r.transac_amt', " AND x.prjct ='$p_id'  ", $con); //AND x.sub_prjct ='$Sp_id'
    $AssignAllAmountSubprj += $ExpBymeAssignment['AssignAllAmountWithDateRange'];
    $AssignPendingAmountSubprj += $ExpBymeAssignment['AssignPendingAmount'];
    $AssSpjE = $ExpBymeAssignment['AssignPendingAmount'];
    $AssignApprovedAmountSubprj += $ExpBymeAssignment['AssignApprovedAmount'];

    // New Type of Supplier payment Reuqst Assign and banking import Checking #Sree 14-02-2025-----x-x-x-x-x-x-x-x--x-x-x-x--x-x-x-x--x
    $fin_payment_request_supplier_pr = []; // pending to banking import payment request ID's (payreq_id)
    $fin_payment_request_supplier_transport = []; // pending to banking import payment request ID's (payreq_id)
    $BankingImpPendingAmtSubprj = 0;

    $sqlReqSplr = mysqli_query($con, "SELECT x.pr_num AS mainPayreqNum, y.payreq_id, y.splrnm AS suplrNmid, y.prjctnm, y.sprjctnm, x.payreq_amt AS mainPayReqamnt, x.payreq_status, x.payreq_dt  FROM fin_all_pay_request x  INNER JOIN fin_payment_request_supplier y ON y.payreq_id = x.pay_request_id WHERE x.request_for LIKE 'Supplier'  AND x.payreq_status = '1'  AND y.prjctnm = '$p_id'  AND x.payreq_dt > '2024-01-01'  GROUP BY y.payreq_id "); //AND y.sprjctnm = '$Sp_id'

    // Check if any results exist
    if (mysqli_num_rows($sqlReqSplr) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqSplr)) {
            $mainPayreqNum = $fetchReq->mainPayreqNum;
            $payreq_id = $fetchReq->payreq_id;
            $mainPayReqamnt = $fetchReq->mainPayReqamnt;

            if ($payreq_id) {
                // Fetch supplier requests
                $sql_pr = mysqli_query($con, "SELECT payreq_id, sreqnum, po_num, subprjid, reqamt  FROM fin_payment_request_supplier_pr  WHERE payreq_id = '$payreq_id'  AND reqamt != '0' ");

                while ($fetch_pr = mysqli_fetch_array($sql_pr)) {
                    $sreqnum = $fetch_pr['sreqnum'];
                    $reqamt = $fetch_pr['reqamt'];

                    if (!empty($sreqnum) && $reqamt > 0) {
                        // Check if request is assigned
                        $sqlCheckAssign = mysqli_query($con, "SELECT 1 FROM fin_payment_entry x  INNER JOIN fin_payment_entry_supplier y ON x.id = y.payent_id  INNER JOIN fin_banking_imports b ON x.bnkimprt_id = b.id  WHERE x.preqnum = '$sreqnum'  AND x.pay_approval_stat NOT IN ('3','6')  AND x.trnsc_type ='Debit' LIMIT 1 ");

                        if (mysqli_num_rows($sqlCheckAssign) == 0) {
                            $BankingImpPendingAmtSubprj += $reqamt;
                            $fin_payment_request_supplier_pr[] = [
                                'reqNum' => $sreqnum,
                                'id' => $payreq_id,
                            ];
                        }
                    }
                }
                $sql_tr = mysqli_query($con, "SELECT payreq_id, streqnum, trans_req  FROM fin_payment_request_supplier_transport  WHERE trans_req != 0  AND payreq_id = '$payreq_id' ");
                while ($fetch_tr = mysqli_fetch_array($sql_tr)) {
                    $streqnum = $fetch_tr['streqnum'];
                    $trans_req = $fetch_tr['trans_req'];

                    if (!empty($streqnum) && $trans_req > 0) {
                        // Check if transport request is assigned
                        $sqlCheckAssign = mysqli_query($con, "SELECT 1 FROM fin_payment_entry x INNER JOIN fin_payment_entry_supplier y ON x.id = y.payent_id INNER JOIN fin_banking_imports b ON x.bnkimprt_id = b.id WHERE x.preqnum = '$streqnum' AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit' LIMIT 1 ");

                        if (mysqli_num_rows($sqlCheckAssign) == 0) {
                            $BankingImpPendingAmtSubprj += $trans_req;
                            $fin_payment_request_supplier_transport[] = [
                                'reqNum' => $streqnum,
                                'id' => $payreq_id,
                            ];
                        }
                    }
                }
            }
        }
    }


    $sqlAssignPenSplr = mysqli_query($con, "SELECT b.transac_amt, x.pay_approval_stat FROM fin_payment_entry x INNER JOIN fin_payment_entry_supplier y ON x.id = y.payent_id INNER JOIN fin_banking_imports b ON x.bnkimprt_id = b.id WHERE y.prj_name = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit'"); //AND y.subprjid = '$Sp_id'
    if (mysqli_num_rows($sqlAssignPenSplr) > 0) {
        while ($fetchAssign = mysqli_fetch_object($sqlAssignPenSplr)) {
            $transac_amt = $fetchAssign->transac_amt;
            $pay_approval_stat = $fetchAssign->pay_approval_stat;

            if ($pay_approval_stat == '0' || $pay_approval_stat == '1') {
                $AssignPendingAmountSubprj += $transac_amt;
                $AssSpjSu = $transac_amt;
            } else if ($pay_approval_stat == '2') {
                $AssignApprovedAmountSubprj += $transac_amt;
            }
        }
    }
    // End of new Supplier payment Request Assign and banking impoprt chekcing----------------x-x-x-x-x--x-x-x-x--x-x--x


    // LC PAYMENT ENTRY AND REQEUST START HEre
    $sqlAssignPenLCDiscount = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_lc y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND x.trnscto ='LC_Processing' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6')"); //AND y.subprjid = '$Sp_id'
    if (mysqli_num_rows($sqlAssignPenLCDiscount) > 0) {
        while ($fetchAssignLc = mysqli_fetch_object($sqlAssignPenLCDiscount)) {
            $transac_amt = $fetchAssignLc->transac_amt;
            $pay_approval_stat = $fetchAssignLc->pay_approval_stat;

            if ($pay_approval_stat == '0' || $pay_approval_stat == '1') {
                $AssignPendingAmountSubprj += $transac_amt;
            } else if ($pay_approval_stat == '2') {
                // $AssignApprovedAmountSubprj += $transac_amt;
            }
        }
    }

    $sqlReqLc = mysqli_query($con, "SELECT x.id,x.lcd_uniqueId,x.lc_no_id, x.created_dt,x.prj_id,x.subprj_id,x.totl_amt_discunt,x.aproval_status FROM `fin_lc_discunt` x WHERE x.aproval_status !='6' AND x.prj_id='$p_id'"); //AND y.sprjctnm = '$Sp_id'

    // Check if any results exist
    if (mysqli_num_rows($sqlReqLc) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqLc)) {
            $lcd_uniqueId = $fetchReq->lcd_uniqueId;
            $lc_no_id = $fetchReq->lc_no_id;
            $totl_amt_discunt = $fetchReq->totl_amt_discunt;
            $aproval_status = $fetchReq->aproval_status;
            $created_dt = $fetchReq->created_dt;
            if ($aproval_status != '1') {
                $variables['sprjReqPendingAmount'] += $totl_amt_discunt;
            } else if ($aproval_status == '1' && $lcd_uniqueId != '' && $created_dt > '2024-01-01') {

                $sqlCheckAssignLCD = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_lc y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6') AND x.preqnum = '$lcd_uniqueId'");

                if (mysqli_num_rows($sqlCheckAssignLCD) == 0) {
                    $BankingImpPendingAmtSubprj += $totl_amt_discunt;
                }
            }
        }
    }
    // LC PAYMENT ENTRY AND REQEUST END here

    // Cheq Assign request and Etnry start here
    $sqlReqChq = mysqli_query($con, "SELECT x.id as chqIssueEntryId, x.chqno as chqBokNoId,x.subprj_id, x.prj_id, x.reqno as chqReqEntid, x.amount as chqIssueAmount, x.created_on AS chqReqEntCretDt , y.no_ofchq, z.chquniqnm, x.approvestatus FROM `chqissueentry` x INNER JOIN chq_bkno_list y ON (x.chqno = y.id) INNER JOIN chq_rqentry z ON (x.reqno = z.id) WHERE x.approvestatus !='6' AND x.prj_id='$p_id'"); //AND y.sprjctnm = '$Sp_id'

    // Check if any results exist
    if (mysqli_num_rows($sqlReqChq) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqChq)) {
            $chqIssueEntryId = $fetchReq->chqIssueEntryId;
            $chqIssueAmount = $fetchReq->chqIssueAmount;
            $no_ofchq = $fetchReq->no_ofchq;
            $chquniqnm = $fetchReq->chquniqnm;
            $aproval_status = $fetchReq->approvestatus;
            $created_dt = $fetchReq->chqReqEntCretDt;

            if ($aproval_status != '1') {
                $variables['sprjReqPendingAmount'] += $chqIssueAmount;
            } else if ($aproval_status == '1' && $chqIssueEntryId != '' && $created_dt > '2024-01-01') {

                $sqlCheckAssignLCD = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.chqno, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_chq y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND x.trnscto ='Cheque' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6') AND y.chqno ='$chqIssueEntryId'");

                if (mysqli_num_rows($sqlCheckAssignLCD) == 0) {
                    $BankingImpPendingAmtSubprj += $totl_amt_discunt;
                }
            }
        }
    };

    $sqlAssignPenCheAssignEnt = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.chqno, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_chq y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND x.trnscto ='Cheque' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6')"); //AND y.subprjid = '$Sp_id'
    if (mysqli_num_rows($sqlAssignPenCheAssignEnt) > 0) {
        while ($fetchAssignLc = mysqli_fetch_object($sqlAssignPenCheAssignEnt)) {
            $transac_amt = $fetchAssignLc->transac_amt;
            $pay_approval_stat = $fetchAssignLc->pay_approval_stat;
            $chqissueEntid = $fetchAssignLc->chqno;

            if ($pay_approval_stat == '0' || $pay_approval_stat == '1') {
                $AssignPendingAmountSubprj += $transac_amt;
            } else if ($pay_approval_stat == '2') {
                // $AssignApprovedAmountSubprj += $transac_amt;
            }
        }
    }
    // Cheq Assign request and Etnry END here

    // Trade PAYMENT ENTRY AND REQEUST START here
    $sqlAssignPenLCDiscount = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_rxil y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND x.trnscto ='Bill_Discounting' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6')"); //AND y.subprjid = '$Sp_id'
    if (mysqli_num_rows($sqlAssignPenLCDiscount) > 0) {
        while ($fetchAssignLc = mysqli_fetch_object($sqlAssignPenLCDiscount)) {
            $transac_amt = $fetchAssignLc->transac_amt;
            $pay_approval_stat = $fetchAssignLc->pay_approval_stat;

            if ($pay_approval_stat == '0' || $pay_approval_stat == '1') {
                $AssignPendingAmountSubprj += $transac_amt;
            } else if ($pay_approval_stat == '2') {
                // $AssignApprovedAmountSubprj += $transac_amt;
            }
        }
    }

    $sqlReqLc = mysqli_query($con, "SELECT x.id,x.discount_req_no,x.finacer_id, x.created_on,x.prj_id,x.subprj_id,x.request_amount,x.status FROM `fin_rxil_discounting` x WHERE x.status !='6' AND x.prj_id='$p_id'"); //AND y.sprjctnm = '$Sp_id'

    // Check if any results exist
    if (mysqli_num_rows($sqlReqLc) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqLc)) {
            $rxild_uniqueId = $fetchReq->discount_req_no;
            //$lc_no_id = $fetchReq->finacer_id;
            $totl_amt_discunt = $fetchReq->request_amount;
            $aproval_status = $fetchReq->status;
            $created_dt = $fetchReq->created_on;
            if ($aproval_status != '1') {
                $variables['sprjReqPendingAmount'] += $totl_amt_discunt;
            } else if ($aproval_status == '1' && $rxild_uniqueId != '' && $created_dt > '2024-01-01') {

                $sqlCheckAssignLCD = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_rxil y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6') AND x.preqnum = '$rxild_uniqueId'");

                if (mysqli_num_rows($sqlCheckAssignLCD) == 0) {
                    $BankingImpPendingAmtSubprj += $totl_amt_discunt;
                }
            }
        }
    }
    // Trade PAYMENT ENTRY AND REQEUST END here


    $variables['sprjTotPaidBalance'] = $AssignApprovedAmountSubprj;

    // Calculate overall balances
    $variables['sprjReqApvButNotAsignAmount'] = $AssignPendingAmountSubprj;   // Pending to Assign

    $variables['sprjReqBankingImpPending'] = $variables['sprjReqApprovAmount'] - $AssignAllAmountSubprj;  // Banking Import Pending
    if ($variables['sprjReqBankingImpPending'] < 0) $variables['sprjReqBankingImpPending'] = 0;
    $variables['sprjReqBankingImpPending'] += $BankingImpPendingAmtSubprj; // Supplier payment Request banking import adding 

    $variables['TotImpsBalanceSubPrjBasis'] = $variables['sprjReqPendingAmount'] + $variables['sprjReqBankingImpPending'] + $variables['sprjReqApvButNotAsignAmount'];


    $sprjCrBalanceQ = mysqli_query($con, "SELECT SUM(a.tot_EI_amnt) as collection_amount FROM `prj_billprint_ei` a  WHERE a.EI_inv_no != '' AND a.approve_status = '7' AND a.billprint_type !='1'  AND a.project_id = '$p_id' "); //AND a.sp_id = '$Sp_id'

    if ($sprjCrBalanceQ) {
        $result = mysqli_fetch_object($sprjCrBalanceQ);  // Fetch the result directly as an object
        if ($result) {
            $variables['totalCollAmt'] = $result->collection_amount;  // Assign the collection amount to the variable
        } else {
            $variables['totalCollAmt'] = 0;  // In case no rows are returned, set to 0
        }
    } else {
        $variables['totalCollAmt'] = 0;
    }

    $sprjWiseDRCRBalance = ($variables['totalCollAmt'] - ($variables['sprjTotPaidBalance']));
    $variables['sprjWiseDRCRBalance'] = $sprjWiseDRCRBalance;
    $variables['sprjWiseDRCRBalance_sw'] = abs($sprjWiseDRCRBalance) . ($sprjWiseDRCRBalance < 0 ? ' Dr' : ($sprjWiseDRCRBalance > 0 ? ' Cr' : ''));

    $OverAllBalance = ($sprjWiseDRCRBalance - $variables['TotImpsBalanceSubPrjBasis']) + $variables['credit_amount'];
    // if ($OverAllBalance > $variables['project_value']) {
    //     $OverAllBalance =  $variables['project_value'];
    // }
    $variables['GrandTotSuprjBalance'] = $OverAllBalance;
    $variables['GrandTotSuprjBalance_SW'] = abs($OverAllBalance) . ($OverAllBalance < 0 ? ' Dr' : ($OverAllBalance > 0 ? ' Cr' : ''));

    $variables['fin_payment_request_supplier_pr'] = $fin_payment_request_supplier_pr; // Penidng banking import Array sending only for Suplr testing purpose
    $variables['fin_payment_request_supplier_transport'] = $fin_payment_request_supplier_transport; // Penidng banking import Array sending only for Suplr testing purpose

    // Return response
    $variables['AssSpjV']   = $AssSpjV;
    $variables['AssSpjOth'] = $AssSpjOth;
    $variables['AssSpjT']   = $AssSpjT;
    $variables['AssSpjR']   = $AssSpjR;
    $variables['AssSpjE']   = $AssSpjE;
    $variables['AssSpjSu']  = $AssSpjSu;
    echo json_encode($variables);
} else if ($action == "SubPrjCrlView") {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $cr_limit_id = $_POST['variable1'];
    $prjnmId = $_POST['variable2'];
    $subPrjId = $_POST['variable3'] ?? '';

    // Fetch project credit limit details
    $qry = mysqli_query($con, "SELECT * FROM `project_cr_limit` WHERE `id` = '$cr_limit_id'");
    $data = mysqli_fetch_object($qry);
    $rows = mysqli_num_rows($qry);
    if ($rows <= 0) {
        echo "<h3 class='text-center'>No data found</h3>";
    } else {
        $stageNo = $data->stageNo;
        $statusLi = $data->status;
        $created_by23 = $data->created_by;

        // Fetch project name
        // $subprjname = $db->shownamefromidAlt('spname', 'prj_subproject', "id=$data->sprjid");
        $project_name = $db->shownamefromidAlt('pname', 'prj_project', "id=$data->project_id");

        // Fetch history
        $qry_history = mysqli_query($con, "SELECT * FROM `project_cr_limit_history` WHERE `ref_id` = '$cr_limit_id'"); ?>
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-body" style="padding:16px 0px 0px 0px !important">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pb-1">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="project_name">Project Name</label>
                            <input type="text" id="project_name" name="project_name" class="form-control" value="<?php echo $project_name; ?>" readonly>
                        </div>
                    </div>
                    <!-- <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="project_name">Sub-Project Name</label>
                            <input type="text" id="Suproject_name" name="Suproject_name" class="form-control" value="<?php echo $subprjname; ?>" readonly>
                        </div>
                    </div> -->

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="prj_val">Project Value</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                <input type="text" id="prj_val" name="prj_val" class="form-control" value="<?php echo $data->Orginal_value; ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="credit_prcnt">Credit Percentage</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa-solid fa-percent"></i></span>
                                <input type="text" id="credit_prcnt" name="credit_prcnt" class="form-control" value="<?php echo $data->credit_prcnt; ?>%" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="credit_amount">Credit Limit Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                <input type="text" id="credit_amount" name="credit_amount" class="form-control" value="<?php echo $data->credit_amount; ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="stdate">From Date</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="stdate" name="stdate" class="form-control" value="<?php echo date('d-m-Y', strtotime($data->form_date)); ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="endate">To Date (Expiry Date)</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="endate" name="endate" class="form-control" value="<?php echo date('d-m-Y', strtotime($data->exp_date)); ?>" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-head  clearfix  bg-dark">
                <h5 class=" fw-bolder ml-1">Action History</h5>
            </div>
            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height: 187px; overflow-y: auto;">
                    <table id="approvalHistoryTable" class="table table-bordered">
                        <thead style="background-color:#eeeeee; position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th class="text-center">Sl. No</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Message</th>
                                <th class="text-center">Remark</th>
                                <th class="text-center">Approved By</th>
                                <th class="text-center">Approved Date</th>
                                <th class="text-center">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1;
                            while ($history = mysqli_fetch_object($qry_history)) {

                                $approve_by = $history->approve_by;
                                $fullanme = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=$approve_by");
                                $status = $history->status;
                                if ($status == 1) {
                                    $messg = "Finally Approved";
                                    $color = "Green";
                                } else if ($status == 0) {
                                    $messg =  "Pending";
                                    $color = "#ffb019";
                                } else if ($status == 6) {
                                    $messg = "Rejected";
                                    $color = "darkred";
                                } else if ($status == 4) {
                                    $messg = "Hold";
                                    $color = "#fb506e";
                                } else {
                                    $messg = "passed";
                                    $color = "darkblue";
                                }
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <td class="text-center" style="color:<?php echo $color; ?>"><b><i><?php echo $messg; ?></i></b></td>
                                    <td class="text-center"><?php echo $history->msg; ?></td>
                                    <td class="text-center"><?php echo $history->remark; ?></td>
                                    <td class="text-center"><?php echo $fullanme; ?></td>
                                    <td class="text-center"><?php echo date('d-m-Y', strtotime($history->approve_date)); ?></td>
                                    <td class="text-center"><?php echo $history->appv_ip; ?></td>
                                </tr>
                            <?php $i++;
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php
    }
} else if ($action == 'sprjDtlsview') {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $prjnm = $_POST['variable1'];
    $subPrj = $_POST['variable2'];

    $totInprcesAmntSubprjwise = $db->formatIndianCurrencySP($_POST['variable3'], '1');
    $totPenPayreqSubprjWise = $db->formatIndianCurrencySP($_POST['variable4'], '1');
    $totPenPayAsignSubprjWise = $db->formatIndianCurrencySP($_POST['variable5'], '1');
    $totPenBankImpSubprjWise = $db->formatIndianCurrencySP($_POST['variable6'], '1');

    $pname = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prjnm'");
    $re = mysqli_fetch_object($pname);
    $pname = $re->pname;
    $spname = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '$subPrj'");
    $re2 = mysqli_fetch_object($spname);
    $spname = $re2->spname;
    ?>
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
                                <label class="text-danger"> Total Blocked Amount Project Basis</label>
                                <br>
                                <lable class="text-danger">[Supplier, Vendor, Transporter, Other, Rent, Expense, LC Discounting, Cheque]</lable>
                            </td>
                        </tr>
                        <tr style="color:black">
                            <td>
                                <strong>Project Name:- <?php echo $pname; ?></strong><br>
                                <!-- <strong>Sub-Project Name:- <?php //echo $spname; 
                                                                ?></strong> <br> -->
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgerstmtdiv">
            <table class="table table-hover table-bordered" id="example62" style="margin-bottom: 0px;" width="100%">
                <thead class="43">

                    <tr onclick="DetailsViewofThis('Pending Payment Requests', 'PR0243-SP')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 1 </th>
                        <th> Total Pending Payment Request </th>
                        <th style="text-align: right;"><?php echo $totPenPayreqSubprjWise ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Banking Import', 'PBNK-SP')" class="tot" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 2 </th>
                        <th>Total Request Amount pending for Banking Import or Initial Assignment</th>
                        <th style="text-align: right;"><?php echo $totPenBankImpSubprjWise ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Assignment', 'PA01-SP')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 3 </th>
                        <th>Total Pending Amount For Final Approval (Final Assignment)</th>
                        <th style="text-align: right;"><?php echo $totPenPayAsignSubprjWise ?></th>
                    </tr>


                    <tr class="tot" style="background-color: #f0f8ff !important; cursor: pointer">
                        <th class="text-right text-danger" colspan="2">Grand Total In-process Amount </th>
                        <th class="text-danger text-right"><?php echo $totInprcesAmntSubprjwise ?></th>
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
} else if ($action == 'sprjDRCRDtlsview') {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $prjnm = $_POST['variable1'];
    $subPrj = $_POST['variable2'] ?? '';
    $sprjOveralCollection = $_POST['variable3'];
    $sprjDRCRbalance = $_POST['variable4'];
    $sprjOveralPaidAmount = $_POST['variable5'];

    $pname = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prjnm'");
    $re = mysqli_fetch_object($pname);
    $pname = $re->pname;
    $spname = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '$subPrj'");
    $re2 = mysqli_fetch_object($spname);
    $spname = $re2->spname; ?>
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
                        <tr style="color:black">
                            <td>
                                <strong>Project Name:- <?php echo $pname; ?></strong><br>
                                <!-- <strong>Sub-Project Name:- <?php //echo $spname; 
                                                                ?></strong> -->
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgerstmtdiv">
            <table class="table table-hover table-bordered" id="example022" style="margin-bottom: 0px;" width="100%">
                <thead class="43">
                    <tr onclick="extractDetails('sprjOveralPaidAmount', 'getSubdetails')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer">
                        <td class="text-center">1</td>
                        <td>Total Payment Paid Amount (Dr)</td>
                        <td style="text-align: right; color: black;">
                            <?php echo $db->formatIndianCurrencySP($sprjOveralPaidAmount, '1'); ?>
                        </td>

                    </tr>
                    <tr onclick="extractDetails('sprjOveralCollection', 'getSubdetails')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer">
                        <td class="text-center">2</td>
                        <td>Total Income Balance from Collection (Cr)</td>
                        <td style="text-align: right; color: black;">
                            <?php echo $db->formatIndianCurrencySP($sprjOveralCollection, '1'); ?>
                        </td>

                    </tr>
                    <tr class="tot" style="background-color: #f0f8ff !important; cursor: pointer">
                        <td colspan="2" class="tot text-right" style="cursor: pointer;">Overall Balance <?Php echo $sprjDRCRbalance >= 0 ? '(Cr)' : '(Dr)'; ?></td>
                        <td style="text-align: right; font-weight: bold; color: <?php echo $sprjDRCRbalance >= 0 ? 'green' : 'red'; ?>">
                            <?php echo $db->formatIndianCurrencySP($sprjDRCRbalance, '1'); ?>
                        </td>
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
} else if ($action == 'getSubdetails') { // Complet Done
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $prjnm = $_POST['variable1'];
    $subPrj = $_POST['variable2'] ?? '';
    $subdtlstype = $_POST['variable3'];

    $pname = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prjnm'");
    $re = mysqli_fetch_object($pname);
    $pname = $re->pname;

    // $spname = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '$subPrj'");
    // $re2 = mysqli_fetch_object($spname);
    // $spname = $re2->spname;

    $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'"); ?>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-12 m-0">
                    <table class="table m-0">
                        <tr style="color:black">
                            <td>
                                <strong>Project Name:- <?php echo $pname; ?></strong><br>
                                <!-- <strong>Sub-Project Name:- <?php //echo $spname; 
                                                                ?></strong> -->
                            </td>
                            <td>
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" onclick="ExcelDownlod_getSubdetails('<?php echo $subdtlstype; ?>',<?php echo $prjnm; ?>,<?php //echo $subPrj; 
                                                                                                                                                            ?>)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: red;"></i></a>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <style>
            #example962 tr td,
            #example962 tr th {
                vertical-align: middle;
            }

            #example962::-webkit-scrollbar {
                width: 8px;
            }

            #example962::-webkit-scrollbar-thumb {
                background: #89a8a8;
                border-radius: 5px;
            }

            #example962::-webkit-scrollbar-track {
                background: #dadada;
            }

            #example962 tr th {
                background-color: #dad9d1;
            }
        </style>
        <div class="panel-body p-0 table-responsive" id="showledgerstmtdiv" style="max-height: 550px; overflow-y: auto;">
            <?php if ($subdtlstype == 'sprjOveralPaidAmount') { // Total paid Amount Listing Subproject-Wise Filter 
            ?>
                <table class="table table-hover table-bordered" id="example962" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="vertical-align: middle;width:2%">Sl. No.</th>
                            <th class="text-center" style="vertical-align: middle;width:10%">Request For</th>
                            <th class="text-center" style="vertical-align: middle;width:8%">Request Number</th>
                            <th class="text-center" style="vertical-align: middle;width:8%">PMT Unique No.</th>
                            <th class="text-center" style="vertical-align: middle;width:20%">Payee Name</th>
                            <th class="text-center" style="vertical-align: middle;width:20%">Bank Transaction Ref.</th>
                            <th class="text-center" style="vertical-align: middle;width:12%">Bank Transaction Date</th>
                            <th class="text-center" style="vertical-align: middle;width:20%">Assign Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        function calculateAssignedAmounts($table, $request_for, $paid_amount_column, $adionlCondition, $con)
                        {
                            echo $sql = "SELECT x.id AS EntId, r.$paid_amount_column AS PaidAmnt, y.preqnum AS PayRequestNum, y.pay_approval_stat, y.trnscto, r.transac_dt AS BankTranscDate, y.pmt_no,r.reference ,y.payee_nm FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id  WHERE y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat ='2'";

                            $sqAssignEnt = mysqli_query($con, $sql);

                            $assignments = []; // Array to hold assignment data

                            if ($sqAssignEnt) {
                                while ($res = mysqli_fetch_object($sqAssignEnt)) {
                                    $PayAssignAmnt = $res->PaidAmnt;
                                    $assignments[] = [
                                        'PayAssignAmnt' => $PayAssignAmnt,
                                        'PayRequestNum' => $res->PayRequestNum,
                                        'BankTranscDate' => $res->BankTranscDate,
                                        'pmt_no' => $res->pmt_no,
                                        'reference' => $res->reference,
                                        'payee_nm' => $res->payee_nm,
                                    ];
                                }
                            }
                            return $assignments; // Return only assignments
                        }
                        $AssignAllAmountSubprj = 0;
                        $categories = [
                            ['table' => 'fin_payment_entry_vendor', 'request_for' => 'Vendor', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prjct_name ='$prjnm'  "], //AND x.subprjct_nm ='$subPrj'
                            ['table' => 'fin_payment_entry_others', 'request_for' => 'Others', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prj_name ='$prjnm'  "], //AND x.sprj_name ='$subPrj'
                            ['table' => 'fin_payment_entry_transporter', 'request_for' => 'Transporter', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prjctnm ='$prjnm'  "], //AND x.subprjnm ='$subPrj'
                            ['table' => 'fin_payment_entry_supplier', 'request_for' => 'Supplier', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prj_name ='$prjnm'  "], //AND x.subprjid ='$subPrj'
                            ['table' => 'fin_payment_entry_rent', 'request_for' => 'Rent', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prjct ='$prjnm'  "], //AND x.sub_prj ='$subPrj'
                            ['table' => 'fin_payment_entry_expense', 'request_for' => 'Expense', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prjct ='$prjnm' "], //AND x.sub_prjct ='$subPrj'
                        ];

                        $sl = 0;
                        foreach ($categories as $category) {
                            $assignments = calculateAssignedAmounts($category['table'], $category['request_for'], $category['paid_amount_column'], $category['condition'], $con);

                            foreach ($assignments as $assignment) {
                                $sl++;
                                $AssignAllAmountSubprj += $assignment['PayAssignAmnt'];
                                echo '<tr>
                                <td class="text-center">' . $sl . '</td>
                                <td class="text-center">' . $category['request_for'] . '</td>
                                <td class="text-center">' . breakLineWithSpace($assignment['PayRequestNum']) . '</td>
                                <td class="text-center">' . breakLineWithSpaceByCount($assignment['pmt_no'], 15) . '</td>
                                <td class="text-center">' . breakLineWithSpaceByCount($assignment['payee_nm'], 15) . '</td>
                                <td class="text-center">' . breakLineWithSpaceByCount($assignment['reference'], 25) . '</td>
                                <td class="text-center">' . date($dateFormat, strtotime($assignment['BankTranscDate'])) . '</td>
                                <td class="text-right">' . $db->formatIndianCurrencySP($assignment['PayAssignAmnt'], '1') . '</td>
                                </tr>';
                            }
                        }

                        $sqLCEnt = mysqli_query($con, "SELECT x.payent_id, x.lc_id, y.preqnum, y.trnscto, y.pay_approval_stat, z.transac_dt,y.pmt_no,z.reference ,x.total_amt,y.payee_nm  FROM fin_payment_entry y  INNER JOIN fin_payment_entry_lc x ON (y.id = x.payent_id)  INNER JOIN fin_banking_imports z ON (z.id = y.bnkimprt_id)  INNER JOIN fin_lcr a ON (y.preqnum = a.lcrno)  INNER JOIN fin_lcr_po_dtls b ON (a.id = b.lcr_id)  INNER JOIN prj_po_order c ON (b.po_no = c.id)  WHERE a.aprv_status = '3' AND y.pay_approval_stat ='2'  AND c.prj_id = '$prjnm'  AND y.trnsc_type ='Debit'"); //AND c.sp_id = '$subPrj'

                        if ($sqLCEnt) {
                            while ($res = mysqli_fetch_object($sqLCEnt)) {
                                $sl++; // Increment serial number for each LC entry
                                $PayAssignAmnt = $res->total_amt;
                                $PayRequestNum = $res->preqnum;
                                $request_for = $res->trnscto; // Assuming this is set correctly
                                $BankTranscDate = $res->transac_dt;
                                $pmt_no = $res->pmt_no;
                                $reference = $res->reference;
                                $payee_nm = $res->payee_nm;

                                echo '<tr>
                                    <td class="text-center">' . $sl . '</td>
                                    <td class="text-center">' . $request_for . '</td>
                                    <td class="text-center">' . breakLineWithSpace($PayRequestNum) . '</td>
                                    <td class="text-center">' . breakLineWithSpaceByCount($pmt_no, 15) . '</td>
                                    <td class="text-center">' . breakLineWithSpaceByCount($payee_nm, 15) . '</td>
                                    <td class="text-center">' . breakLineWithSpaceByCount($reference, 25) . '</td>
                                    <td class="text-center">' . date($dateFormat, strtotime($BankTranscDate)) . '</td>
                                    <td class="text-right">' . $db->formatIndianCurrencySP($PayAssignAmnt, '1') . '</td>
                                    </tr>';

                                // Update the total amount
                                $AssignAllAmountSubprj += $PayAssignAmnt; // If needed
                            }
                        }

                        // Cheque processing Payment Assignment Unable to find (There is no data present in table and no column referent present for filter sub-project wise & project wise)
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 1; background: #fff;">
                        <tr>
                            <th colspan="6" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="2" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($AssignAllAmountSubprj, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subdtlstype == 'sprjOveralCollection') { // Total Received Amount listing Subproject-Wise Filter (Collection) 
            ?>
                <table class="table table-hover table-bordered" id="example962" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center">Sl. No.</th>
                            <th class="text-center">Organisation </th>
                            <th class="text-center">EI Invoice No. </th>
                            <th class="text-center">EI Invoice Date</th>
                            <th class="text-center">Billing From</th>
                            <th class="text-center">Collection Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalCollection = 0;
                        $sl = 0;
                        $sqlcolldf = mysqli_query($con, "SELECT a.id,a.project_id,a.sp_id,a.client_id,a.org_id,a.billing_from,a.EI_inv_no,a.EI_invoice_date,a.tot_EI_amnt FROM `prj_billprint_ei` a  WHERE a.EI_inv_no != '' AND a.approve_status = '7' AND a.billprint_type !='1'  AND a.project_id = '$prjnm'"); //AND a.sp_id = '$subPrj'
                        if (mysqli_num_rows($sqlcolldf) > 0) {
                            while ($result24 = mysqli_fetch_assoc($sqlcolldf)) {
                                $sl++;
                                $org_id = $result24['org_id'];
                                $orgname = $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$org_id");
                                $EI_inv_no = $result24['EI_inv_no'];
                                $EI_invoice_date = $result24['EI_invoice_date'];
                                $billing_from = $result24['billing_from'];
                                $billing_from = $db->shownamefromidAlt('sname', 'prj_state', "id=$billing_from");
                                $coll_amount = $result24['tot_EI_amnt'];
                                $grandTotalCollection += $coll_amount; ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>
                                    <td class="text-center"><?php echo $orgname; ?></td>
                                    <td class="text-center"><?php echo $EI_inv_no; ?></td>
                                    <td class="text-center"><?php echo $EI_invoice_date; ?></td>
                                    <td class="text-center"><?php echo $billing_from; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($coll_amount, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' align='center'>No Record found </td><tr>";
                        } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalCollection, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } ?>
        </div>
    </div>
<?php
}


?>