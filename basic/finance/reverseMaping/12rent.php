<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ==========================================
// IMPORTANT: Update this path to your actual DB config!
// ==========================================
require_once('../../config.php'); 

$results = null;
$errorMsg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_logic'])) {
    $clientId = $_POST['client_id'] ?? '';
    $rentEmiCode = $_POST['rent_emi_code'] ?? '';
    $rentEmicodeId = $_POST['rent_emi_id'] ?? '';

    try {
        $results = getInvoiceAndJoAmountsCashWise($con, $clientId, $rentEmiCode, $rentEmicodeId);
    } catch (Exception $e) {
        $errorMsg = $e->getMessage();
    }
}

// ==========================================
// THE OPTIMIZED FUNCTION
// ==========================================
function getInvoiceAndJoAmountsCashWise($con, $clientId, $rentEmiCode, $rentEmicodeId, $pageType = '', $RevmapeditId = '')
{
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
            $resolveQry = mysqli_query($con, "SELECT rent_emi_code FROM rent_emi_details WHERE id = '$rentEmicodeId' LIMIT 1");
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
    $emiValQry = mysqli_query($con, "SELECT tot_EMI_Value FROM rent_emi_details WHERE rent_emi_code = '$rentEmiCode' LIMIT 1");
    if (!$emiValQry || mysqli_num_rows($emiValQry) === 0) throw new Exception('No EMI found for EMI Code: ' . $rentEmiCode);
    $rowVal = mysqli_fetch_assoc($emiValQry);
    $totalEmiValue = (float)$rowVal['tot_EMI_Value'];

    // Splitting Pending Requests into Rent and Advance Rent!
    $PendingRentAmount = 0.0;       
    $PendingAdvRentAmount = 0.0;       

    $AssignPendingAmountRnetEMi = 0.0;  
    $AssignApvAmountRnetEMi = 0.0;      
    $DirectDebitPInprocessJO = 0.0;     
    $sumtot = 0; $jocrlim = 0; $jocrlimid = 0; $avwrkval = 0; $joAlert = '0';

    $debug_ledger = [
        'Queries_Executed' => [], 
        'B_PendingRequests_Details' => ['RentPay' => [], 'ARentPay' => [], 'Others' => []],
        'C_PendingBankingImport_Details' => ['RentPay' => [], 'ARentPay' => [], 'Others' => []],
        'D_PendingAssignment_Details' => ['RentPay' => [], 'ARentPay' => [], 'Others' => []]
    ];
    $CHoldingPen = []; 

    // 4A: RentPay
    $reqQuery = "SELECT x.pay_request_id, x.pr_num, x.payreq_dt, x.payreq_status, y.rate as payreq_amt FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_rent_details` y ON y.payreq_id = x.pay_request_id WHERE x.request_for LIKE 'Rent' AND y.rent_emi_code = '$rentEmiCode' AND y.client='$clientId' AND x.payreq_status !='6' $extraCondition";
    $debug_ledger['Queries_Executed']['Fetch_Rent'] = $reqQuery;
    $result = mysqli_query($con, $reqQuery);
    if ($result) {
        while ($res = mysqli_fetch_object($result)) {
            $amt = (float)$res->payreq_amt;
            $log_data = ['pay_request_id' => $res->pay_request_id, 'pr_num' => $res->pr_num, 'amount' => $amt, 'date' => $res->payreq_dt, 'status_code' => $res->payreq_status];
            if ($res->payreq_status != '1') {
                $PendingRentAmount += $amt; // Split 1
                $debug_ledger['B_PendingRequests_Details']['RentPay'][] = $log_data;
            } else if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01') {
                $CHoldingPen[] = ['sector' => 'RentPay', 'id' => $res->pay_request_id, 'num' => $res->pr_num, 'amt' => $amt, 'log_data' => $log_data];
            }
        }
    }

    // 4B: ARentPay
    $reqQueryAdv = "SELECT x.pay_request_id, x.pr_num, x.payreq_dt, x.payreq_status, y.reqAmount as payreq_amt FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_Advance_rentdtls` y ON y.allpayid = x.id WHERE x.request_for LIKE 'Advance Rent' AND y.rentEmiCode = '$rentEmiCode' AND x.party_name='$clientId' AND x.payreq_status !='6' $extraCondition";
    $debug_ledger['Queries_Executed']['Fetch_AdvRent'] = $reqQueryAdv;
    $resultAdv = mysqli_query($con, $reqQueryAdv);
    if ($resultAdv) {
        while ($res = mysqli_fetch_object($resultAdv)) {
            $amt = (float)$res->payreq_amt;
            $log_data = ['pay_request_id' => $res->pay_request_id, 'pr_num' => $res->pr_num, 'amount' => $amt, 'date' => $res->payreq_dt, 'status_code' => $res->payreq_status];
            if ($res->payreq_status != '1') {
                $PendingAdvRentAmount += $amt; // Split 2
                $debug_ledger['B_PendingRequests_Details']['ARentPay'][] = $log_data;
            } else if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01') {
                $CHoldingPen[] = ['sector' => 'ARentPay', 'id' => $res->pay_request_id, 'num' => $res->pr_num, 'amt' => $amt, 'log_data' => $log_data];
            }
        }
    }

    // 5: Others (RevMap)
    $revMapQ = "SELECT z.pay_request_id, z.pr_num, z.payreq_dt, z.payreq_status, r.mapping_amount as payreq_amt FROM fin_reversMapping_dtlsp r INNER JOIN `fin_reversMappingsp` x ON (x.id = r.revmapid) INNER JOIN fin_payment_request_others y ON (x.otherPayid = y.id) INNER JOIN fin_all_pay_request z ON (z.pay_request_id = y.payreq_id) WHERE x.isRequired = '1' AND x.othrhead = '73' AND x.status != '6' AND z.payreq_status ='1' AND r.mapto_no = '$rentEmiCode' AND r.client='$clientId' $extraConditionRevmap";
    $debug_ledger['Queries_Executed']['Fetch_RevMap'] = $revMapQ;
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
    $debug_ledger['Queries_Executed']['Fetch_Rent_Assignments'] = $qAssignV;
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
    $debug_ledger['Queries_Executed']['Fetch_Others_Assignments'] = $qAssignO;
    $resAssignO = mysqli_query($con, $qAssignO);
    if ($resAssignO) {
        while ($res = mysqli_fetch_object($resAssignO)) {
            $sqlCheckRevmapStr = "SELECT a.id, r.mapping_amount FROM fin_reversMappingsp a INNER JOIN fin_payment_request_others y ON a.otherPayid = y.id INNER JOIN fin_all_pay_request z ON z.pay_request_id = y.payreq_id INNER JOIN fin_reversMapping_dtlsp r ON (a.id = r.revmapid) WHERE a.status != '6' AND a.othrhead = '73' AND a.prtclrId = '$clientId' AND r.mapto_no = '$rentEmiCode' AND (a.pr_num = '{$res->preqnum}' OR z.pay_request_id = '{$res->pay_rqst_id}') $extraConditionRevmap";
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

    $TotRntCodeWiseImpsAmnt = $TotPendingBnkImprt + $AssignPendingAmountRnetEMi + $PendingRentAmount + $PendingAdvRentAmount + $DirectDebitPInprocessJO;
    $balanceamntRentEmiWise = $totalEmiValue - ($TotRntCodeWiseImpsAmnt + $AssignApvAmountRnetEMi);

    return [
        'totalEmiValue' => $totalEmiValue,
        'TotRntCodeWiseImpsAmnt' => $TotRntCodeWiseImpsAmnt,
        'AssignApvAmountRnetEMi' => $AssignApvAmountRnetEMi,
        'balanceamntRentEmiWise' => $balanceamntRentEmiWise,
        'TotPendingBnkImprt' => $TotPendingBnkImprt,
        'AssignPendingAmountRnetEMi' => $AssignPendingAmountRnetEMi,
        'PendingRentAmount' => $PendingRentAmount,
        'PendingAdvRentAmount' => $PendingAdvRentAmount,
        'debug_ledger' => $debug_ledger 
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent EMI Drill-Down Debugger</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; padding-bottom: 50px; }
        .val-display { font-size: 1.5rem; font-weight: bold; }
        .cursor-pointer { cursor: pointer; transition: 0.2s; }
        .cursor-pointer:hover { transform: scale(1.02); box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
        .accordion-button:not(.collapsed) { background-color: #e9ecef; color: #000; font-weight: bold; }
        .table-mini th { font-size: 0.85rem; background: #343a40; color: #fff; }
        .table-mini td { font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4 text-center">🏦 Rent EMI Drill-Down Debugger</h2>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white"><h5 class="mb-0">Test Inputs</h5></div>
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
                        <input type="text" class="form-control" name="rent_emi_code" value="<?php echo htmlspecialchars($_POST['rent_emi_code'] ?? ''); ?>" placeholder="e.g. RNT/...">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Rent EMI ID</label>
                        <input type="text" class="form-control" name="rent_emi_id" value="<?php echo htmlspecialchars($_POST['rent_emi_id'] ?? ''); ?>" placeholder="e.g. 5253">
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
        <div class="row text-center mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-primary"><div class="card-body">
                    <p class="text-muted mb-1">Total EMI Value</p>
                    <p class="val-display text-primary">₹<?php echo number_format($results['totalEmiValue'], 2); ?></p>
                </div></div>
            </div>
            
            <div class="col-md-3">
                <div class="card shadow-sm border-warning cursor-pointer bg-warning text-dark" data-bs-toggle="modal" data-bs-target="#inProcessModal">
                    <div class="card-body">
                        <p class="mb-1 fw-bold">Total In-Process Amount</p>
                        <p class="val-display mb-0">₹<?php echo number_format($results['TotRntCodeWiseImpsAmnt'], 2); ?></p>
                        <small>👆 Click for Breakdown</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-success"><div class="card-body">
                    <p class="text-muted mb-1">Approved Assignments [G]</p>
                    <p class="val-display text-success">₹<?php echo number_format($results['AssignApvAmountRnetEMi'], 2); ?></p>
                </div></div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-danger"><div class="card-body">
                    <p class="text-muted mb-1">Final Balance Available</p>
                    <p class="val-display text-danger">₹<?php echo number_format($results['balanceamntRentEmiWise'], 2); ?></p>
                </div></div>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php if ($results): ?>
<div class="modal fade" id="inProcessModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title">🔍 Total In-Process Breakdown (₹<?php echo number_format($results['TotRntCodeWiseImpsAmnt'], 2); ?>)</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body bg-light">
        
        <div class="accordion shadow-sm" id="breakdownAccordion">
            
            <div class="accordion-item">
                <h2 class="accordion-header" id="headOne">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colOne">
                        1. Pending Rent Requests &nbsp; <span class="badge bg-danger ms-2">₹<?php echo number_format($results['PendingRentAmount'], 2); ?></span>
                    </button>
                </h2>
                <div id="colOne" class="accordion-collapse collapse" data-bs-parent="#breakdownAccordion">
                    <div class="accordion-body">
                        <table class="table table-mini table-striped table-hover mb-0">
                            <thead><tr><th>PR ID</th><th>Request No</th><th>Date</th><th>Amount</th></tr></thead>
                            <tbody>
                                <?php 
                                $data = $results['debug_ledger']['B_PendingRequests_Details']['RentPay'];
                                if(empty($data)) echo "<tr><td colspan='4' class='text-center text-muted'>No records found</td></tr>";
                                foreach($data as $row) {
                                    echo "<tr><td>{$row['pay_request_id']}</td><td>{$row['pr_num']}</td><td>{$row['date']}</td><td class='fw-bold text-danger'>₹{$row['amount']}</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colTwo">
                        2. Pending Advance Rent Requests &nbsp; <span class="badge bg-danger ms-2">₹<?php echo number_format($results['PendingAdvRentAmount'], 2); ?></span>
                    </button>
                </h2>
                <div id="colTwo" class="accordion-collapse collapse" data-bs-parent="#breakdownAccordion">
                    <div class="accordion-body">
                        <table class="table table-mini table-striped table-hover mb-0">
                            <thead><tr><th>PR ID</th><th>Request No</th><th>Date</th><th>Amount</th></tr></thead>
                            <tbody>
                                <?php 
                                $data = $results['debug_ledger']['B_PendingRequests_Details']['ARentPay'];
                                if(empty($data)) echo "<tr><td colspan='4' class='text-center text-muted'>No records found</td></tr>";
                                foreach($data as $row) {
                                    echo "<tr><td>{$row['pay_request_id']}</td><td>{$row['pr_num']}</td><td>{$row['date']}</td><td class='fw-bold text-danger'>₹{$row['amount']}</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colThree">
                        3. Pending Banking Import Amount &nbsp; <span class="badge bg-warning text-dark ms-2">₹<?php echo number_format($results['TotPendingBnkImprt'], 2); ?></span>
                    </button>
                </h2>
                <div id="colThree" class="accordion-collapse collapse" data-bs-parent="#breakdownAccordion">
                    <div class="accordion-body">
                        <table class="table table-mini table-striped table-hover mb-0">
                            <thead><tr><th>Sector</th><th>PR ID</th><th>Request No</th><th>Amount</th></tr></thead>
                            <tbody>
                                <?php 
                                $hasData = false;
                                foreach(['RentPay', 'ARentPay', 'Others'] as $sector) {
                                    $data = $results['debug_ledger']['C_PendingBankingImport_Details'][$sector];
                                    foreach($data as $row) {
                                        $hasData = true;
                                        $num = empty($row['pr_num']) ? 'N/A' : $row['pr_num'];
                                        echo "<tr><td>{$sector}</td><td>{$row['pay_request_id']}</td><td>{$num}</td><td class='fw-bold text-warning'>₹{$row['amount']}</td></tr>";
                                    }
                                }
                                if(!$hasData) echo "<tr><td colspan='4' class='text-center text-muted'>No records found in Holding Pen</td></tr>";
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headFour">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colFour">
                        4. Pending Assignment Amount &nbsp; <span class="badge bg-primary ms-2">₹<?php echo number_format($results['AssignPendingAmountRnetEMi'], 2); ?></span>
                    </button>
                </h2>
                <div id="colFour" class="accordion-collapse collapse" data-bs-parent="#breakdownAccordion">
                    <div class="accordion-body">
                        <table class="table table-mini table-striped table-hover mb-0">
                            <thead><tr><th>Sector</th><th>Entry ID</th><th>Request No</th><th>Date</th><th>Amount</th></tr></thead>
                            <tbody>
                                <?php 
                                $hasData = false;
                                foreach(['RentPay', 'Others'] as $sector) {
                                    $data = $results['debug_ledger']['D_PendingAssignment_Details'][$sector];
                                    foreach($data as $row) {
                                        $hasData = true;
                                        echo "<tr><td>{$sector}</td><td>{$row['entry_id']}</td><td>{$row['preqnum']}</td><td>{$row['date']}</td><td class='fw-bold text-primary'>₹{$row['amount']}</td></tr>";
                                    }
                                }
                                if(!$hasData) echo "<tr><td colspan='5' class='text-center text-muted'>No records found</td></tr>";
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div> </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close Breakdown</button>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>