<?php
// Rent EMI Finance Service (OOP Version)
// Created by : Sreedhar Panigrahi
// Created Dt. : 03-01-2026

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

function getInvoiceAndJoAmountsCashWise($con, $clientId, $rentEmiCode, $rentEmicodeId, $pageType = '', $RevmapeditId = '')
{
    // 1. Sanitize Inputs
    $clientId = mysqli_real_escape_string($con, $clientId);

    $extraConditionRevmap = ($RevmapeditId != '') ? " AND x.id !='" . mysqli_real_escape_string($con, $RevmapeditId) . "' " : '';
    $extraCondition = ($pageType != '') ? " AND x.pay_request_id !='" . mysqli_real_escape_string($con, $pageType) . "' " : '';

    // =========================================================
    // RESOLVE RENT EMI CODE & FETCH TOTAL EMI VALUE
    // =========================================================

    // Step 1: Resolve the Code
    if (empty($rentEmiCode)) {
        if (!empty($rentEmicodeId)) {
            $rentEmicodeId = mysqli_real_escape_string($con, $rentEmicodeId);
            $resolveQry = mysqli_query($con, "SELECT rent_emi_code FROM rent_emi_details WHERE id = '$rentEmicodeId' LIMIT 1");

            if (!$resolveQry || mysqli_num_rows($resolveQry) === 0) {
                throw new Exception('Invalid EMI reference');
            }
            $row = mysqli_fetch_assoc($resolveQry);
            $rentEmiCode = mysqli_real_escape_string($con, $row['rent_emi_code']);
        } else {
            throw new Exception('No EMI reference provided');
        }
    } else {
        $rentEmiCode = mysqli_real_escape_string($con, $rentEmiCode);
    }

    // Step 2: Fetch the Total Value
    $totalEmiValue = 0.0;
    $emiValQry = mysqli_query($con, "SELECT tot_EMI_Value FROM rent_emi_details WHERE rent_emi_code = '$rentEmiCode' LIMIT 1");

    if (!$emiValQry || mysqli_num_rows($emiValQry) === 0) {
        throw new Exception('No EMI found for EMI Code: ' . $rentEmiCode);
    }

    $rowVal = mysqli_fetch_assoc($emiValQry);
    $totalEmiValue = (float)$rowVal['tot_EMI_Value'];

    $ClintNmquery = mysqli_query($con, "SELECT companynm FROM prj_creditor WHERE id = '$clientId' LIMIT 1");

    if (!$ClintNmquery || mysqli_num_rows($ClintNmquery) === 0) {
        throw new Exception('No Rent Verndor name found: ' . $clientId);
    }

    $rowVal1 = mysqli_fetch_assoc($ClintNmquery);
    $RentVendorName = $rowVal1['companynm'];

    // =========================================================
    // INITIALIZE VARIABLES (SPLIT INTO RENT & ADVANCE RENT)
    // =========================================================
    $PendingRentAmount = 0.0;           // <-- Split 1
    $PendingAdvRentAmount = 0.0;        // <-- Split 2
    $AssignPendingAmountRnetEMi = 0.0;  // [D]
    $AssignApvAmountRnetEMi = 0.0;      // [G]

    // INITIALIZE THE MASTER DEBUG LEDGER
    $debug_ledger = [
        'B_PendingRequests_Details' => ['RentPay' => [], 'ARentPay' => [], 'Others' => []],
        'C_PendingBankingImport_Details' => ['RentPay' => [], 'ARentPay' => [], 'Others' => []],
        'D_PendingAssignment_Details' => ['RentPay' => [], 'Others' => []]
    ];

    $CHoldingPen = []; // Internal array to cross-reference [C]

    // ---------------------------------------------------------
    // PART 4A: Payment Requests (RentPay)
    // ---------------------------------------------------------
    $reqQuery = "SELECT x.pay_request_id, x.pr_num, x.payreq_dt, x.payreq_status, y.rate as payreq_amt 
                 FROM `fin_all_pay_request` x 
                 INNER JOIN `fin_payment_request_rent_details` y ON y.payreq_id = x.pay_request_id 
                 WHERE x.request_for LIKE 'Rent' AND y.rent_emi_code = '$rentEmiCode' AND y.client='$clientId'  
                 AND x.payreq_status !='6' $extraCondition";
    $result = mysqli_query($con, $reqQuery);
    if ($result) {
        while ($res = mysqli_fetch_object($result)) {
            $amt = (float)$res->payreq_amt;
            $log_data = ['pay_request_id' => $res->pay_request_id, 'pr_num' => $res->pr_num, 'amount' => $amt, 'date' => $res->payreq_dt, 'status_code' => $res->payreq_status];

            if ($res->payreq_status != '1') {
                $PendingRentAmount += $amt; // <-- Tracked separately
                $debug_ledger['B_PendingRequests_Details']['RentPay'][] = $log_data;
            } else if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01') {
                $CHoldingPen[] = ['sector' => 'RentPay', 'id' => $res->pay_request_id, 'num' => $res->pr_num, 'amt' => $amt, 'log_data' => $log_data];
            }
        }
    }

    // ---------------------------------------------------------
    // PART 4B: Advance Payment Requests (ARentPay)
    // ---------------------------------------------------------
    $reqQueryAdv = "SELECT x.pay_request_id, x.pr_num, x.payreq_dt, x.payreq_status, y.reqAmount as payreq_amt 
                    FROM `fin_all_pay_request` x 
                    INNER JOIN `fin_payment_request_Advance_rentdtls` y ON y.allpayid = x.id 
                    WHERE x.request_for LIKE 'Advance Rent' AND y.rentEmiCode = '$rentEmiCode' AND x.party_name='$clientId'  
                    AND x.payreq_status !='6' $extraCondition";
    $resultAdv = mysqli_query($con, $reqQueryAdv);
    if ($resultAdv) {
        while ($res = mysqli_fetch_object($resultAdv)) {
            $amt = (float)$res->payreq_amt;
            $log_data = ['pay_request_id' => $res->pay_request_id, 'pr_num' => $res->pr_num, 'amount' => $amt, 'date' => $res->payreq_dt, 'status_code' => $res->payreq_status];

            if ($res->payreq_status != '1') {
                $PendingAdvRentAmount += $amt; // <-- Tracked separately
                $debug_ledger['B_PendingRequests_Details']['ARentPay'][] = $log_data;
            } else if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01') {
                $CHoldingPen[] = ['sector' => 'ARentPay', 'id' => $res->pay_request_id, 'num' => $res->pr_num, 'amt' => $amt, 'log_data' => $log_data];
            }
        }
    }

    // ---------------------------------------------------------
    // PART 5: Reverse Mapping Requests (Others)
    // ---------------------------------------------------------
    $revMapQ = "SELECT z.pay_request_id, z.pr_num, z.payreq_dt, z.payreq_status, r.mapping_amount as payreq_amt 
                FROM fin_reversMapping_dtlsp r  
                INNER JOIN `fin_reversMappingsp` x ON (x.id = r.revmapid) 
                INNER JOIN fin_payment_request_others y ON (x.otherPayid = y.id) 
                INNER JOIN fin_all_pay_request z ON (z.pay_request_id = y.payreq_id) 
                WHERE x.isRequired = '1' AND x.othrhead = '73' AND x.status != '6' 
                AND z.payreq_status ='1' AND r.mapto_no = '$rentEmiCode' AND x.prtclrId='$clientId' $extraConditionRevmap";
    $resultRevMap = mysqli_query($con, $revMapQ);
    if ($resultRevMap) {
        while ($res = mysqli_fetch_object($resultRevMap)) {
            $amt = (float)$res->payreq_amt;
            if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01') {
                $log_data = ['pay_request_id' => $res->pay_request_id, 'pr_num' => $res->pr_num, 'amount' => $amt, 'date' => $res->payreq_dt, 'status_code' => $res->payreq_status];
                $CHoldingPen[] = ['sector' => 'Others', 'id' => $res->pay_request_id, 'num' => $res->pr_num, 'amt' => $amt, 'log_data' => $log_data];
            }
        }
    }

    // ---------------------------------------------------------
    // PART 6: Process Assignments & Cross-Reference Holding Pen
    // ---------------------------------------------------------

    // 6A. Rent Assignments (Both standard Rent and Advance Rent)
    $qAssignV = "SELECT x.id AS EntId, x.preqnum, x.pay_approval_stat, r.transac_dt, y.pay_rqst_id, ry.rate 
                 FROM fin_payment_entry_rent y 
                 INNER JOIN fin_payment_entry x ON x.id = y.payent_id 
                 INNER JOIN fin_banking_imports r ON r.id = x.bnkimprt_id 
                 INNER JOIN `fin_all_pay_request` rx ON (rx.pay_request_id = y.pay_rqst_id) 
                 INNER JOIN `fin_payment_request_rent_details` ry ON ry.payreq_id = rx.pay_request_id  
                 WHERE x.trnscto IN ('Rent', 'Advance Rent') AND y.client='$clientId' AND x.trnsc_type = 'Debit' 
                 AND x.pay_approval_stat NOT IN ('3', '6') AND ry.rent_emi_code = '$rentEmiCode'";
    $resAssignV = mysqli_query($con, $qAssignV);
    if ($resAssignV) {
        while ($res = mysqli_fetch_object($resAssignV)) {
            $stat = $res->pay_approval_stat;
            $rate = (float)$res->rate;

            if ($stat == '0' || $stat == '1') {
                $AssignPendingAmountRnetEMi += $rate;
                $debug_ledger['D_PendingAssignment_Details']['RentPay'][] = ['entry_id' => $res->EntId, 'preqnum' => $res->preqnum, 'amount' => $rate, 'date' => $res->transac_dt, 'status' => 'Pending Assignment'];
            } else if ($stat == '2') {
                $AssignApvAmountRnetEMi += $rate;
            }

            foreach ($CHoldingPen as $key => $pending) {
                if ((!empty($res->preqnum) && $pending['num'] == $res->preqnum) || (!empty($res->pay_rqst_id) && $pending['id'] == $res->pay_rqst_id)) {
                    unset($CHoldingPen[$key]);
                    break;
                }
            }
        }
    }

    // 6B. Others (RevMap) Assignments
    $qAssignO = "SELECT x.id AS EntId, x.preqnum, x.pay_approval_stat, r.transac_dt, y.pay_rqst_id 
                 FROM fin_payment_entry_others y 
                 INNER JOIN fin_payment_entry x ON x.id = y.payent_id 
                 INNER JOIN fin_banking_imports r ON r.id = x.bnkimprt_id 
                 WHERE y.particlr = '$clientId' AND x.trnscto = 'Others' AND x.trnsc_type = 'Debit' 
                 AND y.othrhd = '73' AND x.pay_approval_stat NOT IN ('3', '6')";
    $resAssignO = mysqli_query($con, $qAssignO);
    if ($resAssignO) {
        while ($res = mysqli_fetch_object($resAssignO)) {

            $sqlCheckRevmap = mysqli_query($con, "SELECT a.id, r.mapping_amount 
                                                  FROM fin_reversMappingsp a 
                                                  INNER JOIN fin_payment_request_others y ON a.otherPayid = y.id 
                                                  INNER JOIN fin_all_pay_request z ON z.pay_request_id = y.payreq_id  
                                                  INNER JOIN fin_reversMapping_dtlsp r ON (a.id = r.revmapid)  
                                                  WHERE a.status != '6'  AND a.othrhead = '73' AND a.prtclrId = '$clientId' 
                                                  AND r.mapto_no = '$rentEmiCode' 
                                                  AND (a.pr_num = '{$res->preqnum}' OR z.pay_request_id = '{$res->pay_rqst_id}') $extraConditionRevmap");

            if (mysqli_num_rows($sqlCheckRevmap) > 0) {
                $reswe = mysqli_fetch_object($sqlCheckRevmap);
                $mapping_amount = (float)$reswe->mapping_amount;
                $stat = $res->pay_approval_stat;

                if ($stat == '0' || $stat == '1') {
                    $AssignPendingAmountRnetEMi += $mapping_amount;
                    $debug_ledger['D_PendingAssignment_Details']['Others'][] = ['entry_id' => $res->EntId, 'preqnum' => $res->preqnum, 'amount' => $mapping_amount, 'date' => $res->transac_dt, 'status' => 'Pending Assignment'];
                } else if ($stat == '2') {
                    $AssignApvAmountRnetEMi += $mapping_amount;
                }

                foreach ($CHoldingPen as $key => $pending) {
                    if ((!empty($res->preqnum) && $pending['num'] == $res->preqnum) || (!empty($res->pay_rqst_id) && $pending['id'] == $res->pay_rqst_id)) {
                        unset($CHoldingPen[$key]);
                        break;
                    }
                }
            }
        }
    }

    // =========================================================
    // FINAL STEP FOR C: Calculate True Bank Import Pending
    // =========================================================
    $TotPendingBnkImprt = 0.0;
    foreach ($CHoldingPen as $pending) {
        $TotPendingBnkImprt += $pending['amt'];
        $debug_ledger['C_PendingBankingImport_Details'][$pending['sector']][] = $pending['log_data'];
    }

    // ---------------------------------------------------------
    // PART 8: Final Calculations
    // ---------------------------------------------------------

    // Add both split variables together for the grand total
    $TotRntCodeWiseImpsAmnt = $TotPendingBnkImprt + $AssignPendingAmountRnetEMi + $PendingRentAmount + $PendingAdvRentAmount;
    $balanceamntRentEmiWise = $totalEmiValue - ($TotRntCodeWiseImpsAmnt + $AssignApvAmountRnetEMi);

    // Return the Complete Package! 
    return [
        'RentVendorName' => $RentVendorName,
        'totalEmiValue' => $totalEmiValue,
        'TotRntCodeWiseImpsAmnt' => $TotRntCodeWiseImpsAmnt,
        'AssignApvAmountRnetEMi' => $AssignApvAmountRnetEMi,
        'balanceamntRentEmiWise' => $balanceamntRentEmiWise,
        'TotPendingBnkImprt' => $TotPendingBnkImprt,
        'AssignPendingAmountRnetEMi' => $AssignPendingAmountRnetEMi,
        'PendingRentAmount' => $PendingRentAmount,       // <-- Returned for Drill-Down
        'PendingAdvRentAmount' => $PendingAdvRentAmount, // <-- Returned for Drill-Down
        'debug_ledger' => $debug_ledger
    ];
}
