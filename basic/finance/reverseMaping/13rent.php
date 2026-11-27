<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ==========================================
// IMPORTANT: Update this path to your actual DB config!
// ==========================================
require_once('../../config.php'); 
// Assuming $con is established in config.php

$results = null;
$errorMsg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_logic'])) {
    $clientId = $_POST['client_id'] ?? '';
    $rentEmiCode = $_POST['rent_emi_code'] ?? '';
    $rentEmicodeId = $_POST['rent_emi_id'] ?? '';

    try {
        // Execute the exact function!
        $results = getInvoiceAndJoAmountsCashWise($con, $clientId, $rentEmiCode, $rentEmicodeId);
    } catch (Exception $e) {
        $errorMsg = $e->getMessage();
    }
}

// ==========================================
// THE OPTIMIZED FUNCTION (With Query Logging!)
// ==========================================
function getInvoiceAndJoAmountsCashWise($con, $clientId, $rentEmiCode, $rentEmicodeId, $pageType = '', $RevmapeditId = '')
{
    // INITIALIZE THE MASTER DEBUG LEDGER FIRST (So we can log queries immediately)
    $debug_ledger = [
        'Queries_Executed' => [], // <-- NEW: Logs all SQL queries
        'B_PendingRequests_Details' => ['RentPay' => [], 'ARentPay' => [], 'Others' => []],
        'C_PendingBankingImport_Details' => ['RentPay' => [], 'ARentPay' => [], 'Others' => []],
        'D_PendingAssignment_Details' => ['RentPay' => [], 'ARentPay' => [], 'Others' => []]
    ];

    $clientId = mysqli_real_escape_string($con, $clientId);
    $extraConditionRevmap = ($RevmapeditId != '') ? " AND x.id !='" . mysqli_real_escape_string($con, $RevmapeditId) . "' " : '';
    $extraCondition = ($pageType != '') ? " AND x.pay_request_id !='" . mysqli_real_escape_string($con, $pageType) . "' " : '';

    if (!empty($rentEmiCode) && is_numeric($rentEmiCode) && empty($rentEmicodeId)) {
        $rentEmicodeId = $rentEmiCode;
        $rentEmiCode = ''; 
    }

    // Step 1: Resolve the Code
    if (empty($rentEmiCode)) {
        if (!empty($rentEmicodeId)) {
            $rentEmicodeId = mysqli_real_escape_string($con, $rentEmicodeId);
            $resolveSql = "SELECT rent_emi_code FROM rent_emi_details WHERE id = '$rentEmicodeId' LIMIT 1";
            $debug_ledger['Queries_Executed']['1_Resolve_EMI_Code'] = $resolveSql; // Log it!
            
            $resolveQry = mysqli_query($con, $resolveSql);
            if (!$resolveQry || mysqli_num_rows($resolveQry) === 0) throw new Exception('Invalid EMI reference ID: ' . $rentEmicodeId);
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
    $emiValSql = "SELECT tot_EMI_Value FROM rent_emi_details WHERE rent_emi_code = '$rentEmiCode' LIMIT 1";
    $debug_ledger['Queries_Executed']['2_Fetch_Total_EMI'] = $emiValSql; // Log it!
    
    $emiValQry = mysqli_query($con, $emiValSql);
    if (!$emiValQry || mysqli_num_rows($emiValQry) === 0) throw new Exception('No EMI found for EMI Code: ' . $rentEmiCode);
    $rowVal = mysqli_fetch_assoc($emiValQry);
    $totalEmiValue = (float)$rowVal['tot_EMI_Value'];

    $RentEmiReqPendingAmount = 0.0;       
    $AssignPendingAmountRnetEMi = 0.0;  
    $AssignApvAmountRnetEMi = 0.0;      
    $DirectDebitPInprocessJO = 0.0;     
    $sumtot = 0; $jocrlim = 0; $jocrlimid = 0; $avwrkval = 0; $joAlert = '0';

    $CHoldingPen = []; 

    // 4A: RentPay
    $reqQuery = "SELECT x.pay_request_id, x.pr_num, x.payreq_dt, x.payreq_status, y.rate as payreq_amt FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_rent_details` y ON y.payreq_id = x.pay_request_id WHERE x.request_for LIKE 'Rent' AND y.rent_emi_code = '$rentEmiCode' AND y.client='$clientId' AND x.payreq_status !='6' $extraCondition";
    $debug_ledger['Queries_Executed']['3_Fetch_Rent_Requests'] = $reqQuery; // Log it!
    
    $result = mysqli_query($con, $reqQuery);
    if ($result) {
        while ($res = mysqli_fetch_object($result)) {
            $amt = (float)$res->payreq_amt;
            $log_data = ['pay_request_id' => $res->pay_request_id, 'pr_num' => $res->pr_num, 'amount' => $amt, 'date' => $res->payreq_dt, 'status_code' => $res->payreq_status];
            if ($res->payreq_status != '1') {
                $RentEmiReqPendingAmount += $amt;
                $debug_ledger['B_PendingRequests_Details']['RentPay'][] = $log_data;
            } else if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01') {
                $CHoldingPen[] = ['sector' => 'RentPay', 'id' => $res->pay_request_id, 'num' => $res->pr_num, 'amt' => $amt, 'log_data' => $log_data];
            }
        }
    }

    // 4B: ARentPay
    $reqQueryAdv = "SELECT x.pay_request_id, x.pr_num, x.payreq_dt, x.payreq_status, y.reqAmount as payreq_amt FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_Advance_rentdtls` y ON y.allpayid = x.id WHERE x.request_for LIKE 'Advance Rent' AND y.rentEmiCode = '$rentEmiCode' AND x.party_name='$clientId' AND x.payreq_status !='6' $extraCondition";
    $debug_ledger['Queries_Executed']['4_Fetch_Advance_Rent_Requests'] = $reqQueryAdv; // Log it!
    
    $resultAdv = mysqli_query($con, $reqQueryAdv);
    if ($resultAdv) {
        while ($res = mysqli_fetch_object($resultAdv)) {
            $amt = (float)$res->payreq_amt;
            $log_data = ['pay_request_id' => $res->pay_request_id, 'pr_num' => $res->pr_num, 'amount' => $amt, 'date' => $res->payreq_dt, 'status_code' => $res->payreq_status];
            if ($res->payreq_status != '1') {
                $RentEmiReqPendingAmount += $amt;
                $debug_ledger['B_PendingRequests_Details']['ARentPay'][] = $log_data;
            } else if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01') {
                $CHoldingPen[] = ['sector' => 'ARentPay', 'id' => $res->pay_request_id, 'num' => $res->pr_num, 'amt' => $amt, 'log_data' => $log_data];
            }
        }
    }

    // 5: Others (RevMap)
    $revMapQ = "SELECT z.pay_request_id, z.pr_num, z.payreq_dt, z.payreq_status, r.mapping_amount as payreq_amt FROM fin_reversMapping_dtlsp r INNER JOIN `fin_reversMappingsp` x ON (x.id = r.revmapid) INNER JOIN fin_payment_request_others y ON (x.otherPayid = y.id) INNER JOIN fin_all_pay_request z ON (z.pay_request_id = y.payreq_id) WHERE x.isRequired = '1' AND x.othrhead = '73' AND x.status != '6' AND z.payreq_status ='1' AND r.mapto_no = '$rentEmiCode' AND r.client='$clientId' $extraConditionRevmap";
    $debug_ledger['Queries_Executed']['5_Fetch_RevMap_Others_Requests'] = $revMapQ; // Log it!
    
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

    // 6A: Rent Assignments
    $qAssignV = "SELECT x.id AS EntId, x.preqnum, x.pay_approval_stat, r.transac_dt, y.pay_rqst_id, ry.rate FROM fin_payment_entry_rent y INNER JOIN fin_payment_entry x ON x.id = y.payent_id INNER JOIN fin_banking_imports r ON r.id = x.bnkimprt_id INNER JOIN `fin_all_pay_request` rx ON (rx.pay_request_id = y.pay_rqst_id) INNER JOIN `fin_payment_request_rent_details` ry ON ry.payreq_id = rx.pay_request_id WHERE x.trnscto IN ('Rent', 'Advance Rent') AND y.client='$clientId' AND x.trnsc_type = 'Debit' AND x.pay_approval_stat NOT IN ('3', '6') AND ry.rent_emi_code = '$rentEmiCode'";
    $debug_ledger['Queries_Executed']['6_Fetch_Rent_Assignments'] = $qAssignV; // Log it!
    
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

    // 6B: Others Assignments
    $qAssignO = "SELECT x.id AS EntId, x.preqnum, x.pay_approval_stat, r.transac_dt, y.pay_rqst_id FROM fin_payment_entry_others y INNER JOIN fin_payment_entry x ON x.id = y.payent_id INNER JOIN fin_banking_imports r ON r.id = x.bnkimprt_id WHERE y.particlr = '$clientId' AND x.trnscto = 'Others' AND x.trnsc_type = 'Debit' AND y.othrhd = '73' AND x.pay_approval_stat NOT IN ('3', '6')";
    $debug_ledger['Queries_Executed']['7_Fetch_Others_Assignments'] = $qAssignO; // Log it!
    
    $resAssignO = mysqli_query($con, $qAssignO);
    if ($resAssignO) {
        // Initialize an array just for the inner loop queries so it doesn't get too messy
        $debug_ledger['Queries_Executed']['8_InnerLoop_RevMap_Checks'] = []; 

        while ($res = mysqli_fetch_object($resAssignO)) {
            $sqlCheckRevmapStr = "SELECT a.id, r.mapping_amount FROM fin_reversMappingsp a INNER JOIN fin_payment_request_others y ON a.otherPayid = y.id INNER JOIN fin_all_pay_request z ON z.pay_request_id = y.payreq_id INNER JOIN fin_reversMapping_dtlsp r ON (a.id = r.revmapid) WHERE a.status != '6' AND a.othrhead = '73' AND a.prtclrId = '$clientId' AND r.mapto_no = '$rentEmiCode' AND (a.pr_num = '{$res->preqnum}' OR z.pay_request_id = '{$res->pay_rqst_id}') $extraConditionRevmap";
            
            // Log this inner query
            $debug_ledger['Queries_Executed']['8_InnerLoop_RevMap_Checks'][] = $sqlCheckRevmapStr;

            $sqlCheckRevmap = mysqli_query($con, $sqlCheckRevmapStr);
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

    // Step C: Bank Import Pending
    $TotPendingBnkImprt = 0.0;
    foreach ($CHoldingPen as $pending) {
        $TotPendingBnkImprt += $pending['amt'];
        $debug_ledger['C_PendingBankingImport_Details'][$pending['sector']][] = $pending['log_data'];
    }

    $TotRntCodeWiseImpsAmnt = $TotPendingBnkImprt + $AssignPendingAmountRnetEMi + $RentEmiReqPendingAmount + $DirectDebitPInprocessJO;
    $balanceamntRentEmiWise = $totalEmiValue - ($TotRntCodeWiseImpsAmnt + $AssignApvAmountRnetEMi);

    return [
        'totalEmiValue' => $totalEmiValue,
        'TotRntCodeWiseImpsAmnt' => $TotRntCodeWiseImpsAmnt,
        'AssignApvAmountRnetEMi' => $AssignApvAmountRnetEMi,
        'balanceamntRentEmiWise' => $balanceamntRentEmiWise,
        'TotPendingBnkImprt' => $TotPendingBnkImprt,
        'AssignPendingAmountRnetEMi' => $AssignPendingAmountRnetEMi,
        'RentEmiReqPendingAmount' => $RentEmiReqPendingAmount,
        'debug_ledger' => $debug_ledger 
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent EMI Logic Debugger</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; padding-bottom: 50px; }
        .card { box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .val-display { font-size: 1.5rem; font-weight: bold; }
        .text-success-dark { color: #198754; }
        .text-danger-dark { color: #dc3545; }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4 text-center">🏦 Rent EMI Financial Debugger</h2>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Test Inputs</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <input type="hidden" name="test_logic" value="1">
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Client ID (Required)</label>
                        <input type="text" class="form-control" name="client_id" value="<?php echo htmlspecialchars($_POST['client_id'] ?? ''); ?>" required placeholder="e.g. 52">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Rent EMI Code</label>
                        <input type="text" class="form-control" name="rent_emi_code" value="<?php echo htmlspecialchars($_POST['rent_emi_code'] ?? ''); ?>" placeholder="e.g. RNT/48_01/05/20...">
                        <small class="text-muted">String format</small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Rent EMI ID</label>
                        <input type="text" class="form-control" name="rent_emi_id" value="<?php echo htmlspecialchars($_POST['rent_emi_id'] ?? ''); ?>" placeholder="e.g. 5253">
                        <small class="text-muted">Used if Code is blank</small>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark w-100 fw-bold">Execute & Calculate</button>
            </form>
        </div>
    </div>

    <?php if ($errorMsg): ?>
        <div class="alert alert-danger shadow-sm">
            <h5 class="alert-heading">⚠️ Execution Error</h5>
            <p class="mb-0"><?php echo htmlspecialchars($errorMsg); ?></p>
        </div>
    <?php endif; ?>

    <?php if ($results): ?>
        
        <div class="row">
            <div class="col-md-12">
                <div class="card border-dark">
                    <div class="card-header bg-dark text-white"><h5 class="mb-0">Final Financial Balances</h5></div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <p class="text-muted mb-1">Total EMI Value</p>
                                <p class="val-display text-primary">₹<?php echo number_format($results['totalEmiValue'], 2); ?></p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-muted mb-1">Total In-Process Amount</p>
                                <p class="val-display text-warning">₹<?php echo number_format($results['TotRntCodeWiseImpsAmnt'], 2); ?></p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-muted mb-1">Approved Assignments [G]</p>
                                <p class="val-display text-success-dark">₹<?php echo number_format($results['AssignApvAmountRnetEMi'], 2); ?></p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-muted mb-1">Final Balance Available</p>
                                <p class="val-display text-danger-dark">₹<?php echo number_format($results['balanceamntRentEmiWise'], 2); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-secondary text-white"><h5 class="mb-0">In-Process Breakdown Details</h5></div>
                    <div class="card-body">
                        <table class="table table-bordered text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>[B] Pending Requests</th>
                                    <th>[C] Bank Import Pending</th>
                                    <th>[D] Pending Assignments</th>
                                    <th>Total (Matches In-Process above)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>₹<?php echo number_format($results['RentEmiReqPendingAmount'], 2); ?></td>
                                    <td>₹<?php echo number_format($results['TotPendingBnkImprt'], 2); ?></td>
                                    <td>₹<?php echo number_format($results['AssignPendingAmountRnetEMi'], 2); ?></td>
                                    <td class="fw-bold bg-light">₹<?php echo number_format($results['TotRntCodeWiseImpsAmnt'], 2); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-info text-dark"><h5 class="mb-0">Raw Debug Ledger & SQL Queries (The Proof)</h5></div>
            <div class="card-body bg-light">
                <p class="text-muted small">Scroll through this JSON to see exactly which SQL queries were executed and which Request IDs were pulled!</p>
                <pre style="max-height: 600px; overflow-y: auto; background: #2b2b2b; color: #a9b7c6; padding: 15px; border-radius: 5px;">
<?php echo json_encode($results['debug_ledger'], JSON_PRETTY_PRINT); ?>
                </pre>
            </div>
        </div>

    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>