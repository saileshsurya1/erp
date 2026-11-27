<?php
require_once('../../config.php');
require_once('RentEmiFinanceService.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<style>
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

    .step-in {
        animation: stepIn 0.5s ease-out forwards;
    }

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
</style>
<script>
    $(document).ready(function() {
        $('.tot').on('click', function() {
            $('thead.43 tr:not(.tot)').each(function(index) {
                $(this).css('animation-delay', (index + 1) * 0.1 + 's').addClass('step-in');
            });
            setTimeout(function() {
                $('thead.43 tr').removeClass('step-in').css('animation-delay', '');
            }, 1000);
        });
    });
</script>
<?php
/* =========================================================
   AJAX: Fetch In-Process Breakdown Details
========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getInProcessBreakdown') {

    $owner_id = $_POST['owner_id'] ?? '';
    $rent_emi_code = $_POST['rent_emi_code'] ?? '';
    $rent_emi_id = $_POST['rent_emi_id'] ?? '';
    $edit_id = $_POST['edit_id'] ?? '';

    // Fetch the calculated results
    $results = getInvoiceAndJoAmountsCashWise($con, $owner_id, $rent_emi_code, $rent_emi_id, $edit_id, ''); ?>


    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-12 m-0">
                    <table class="table m-0">
                        <tr class="text-center">
                            <td colspan="2">
                                <label class="text-danger"> Total Blocked Amount (Rent EMI Basis)</label>
                            </td>
                        </tr>
                        <tr style="color:black">
                            <td>
                                <strong>Rent EMI Code:- <?php echo htmlspecialchars($rent_emi_code); ?></strong><br>
                                <p>Client ID:- <?php echo htmlspecialchars($results['RentVendorName']); ?></p>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgerstmtdiv">
            <table class="table table-hover table-bordered" id="example92" style="margin-bottom: 0px;" width="100%">
                <thead class="43">

                    <tr onclick="DetailsViewofThisRent('<?php echo $owner_id; ?>','Pending Rent Request', 'PR01-RENT', '<?php echo htmlspecialchars($rent_emi_code); ?>')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 1 </th>
                        <th> Pending Rent Requests </th>
                        <th style="text-align: right;"><?php echo number_format($results['PendingRentAmount'], 2); ?></th>
                    </tr>

                    <tr onclick="DetailsViewofThisRent('<?php echo $owner_id; ?>','Pending Advance Rent Request', 'PR02-ARENT', '<?php echo htmlspecialchars($rent_emi_code); ?>')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 2 </th>
                        <th> Pending Advance Rent Requests </th>
                        <th style="text-align: right;"><?php echo number_format($results['PendingAdvRentAmount'], 2); ?></th>
                    </tr>

                    <tr onclick="DetailsViewofThisRent('<?php echo $owner_id; ?>','Pending Banking Import', 'PBNK-RENT', '<?php echo htmlspecialchars($rent_emi_code); ?>')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 3 </th>
                        <th> Total Request Amount pending for Banking Import </th>
                        <th style="text-align: right;"><?php echo number_format($results['TotPendingBnkImprt'], 2); ?></th>
                    </tr>

                    <tr onclick="DetailsViewofThisRent('<?php echo $owner_id; ?>','Pending Payment Assign', 'PA01-RENT', '<?php echo htmlspecialchars($rent_emi_code); ?>')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 4 </th>
                        <th> Total Pending Amount For Assignments </th>
                        <th style="text-align: right;"><?php echo number_format($results['AssignPendingAmountRnetEMi'], 2); ?></th>
                    </tr>

                    <tr class="tot" style="background-color: #f0f8ff !important;">
                        <th class="text-right text-danger" colspan="2">Total In-Process Amount</th>
                        <th class="text-danger text-right"><?php echo number_format($results['TotRntCodeWiseImpsAmnt'], 2); ?></th>
                    </tr>

                </thead>
            </table>
        </div>
    </div>

<?php
    exit;
}  else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getSpecificBreakdownDetails') {

    $clientId = mysqli_real_escape_string($con, $_POST['owner_id'] ?? '');
    $rentEmiCode = mysqli_real_escape_string($con, $_POST['rent_emi_code'] ?? '');
    $type = $_POST['type'] ?? '';

    $html = '<table class="table table-striped table-bordered text-center table-sm">';

    // --------------------------------------------------
    // TYPE 1: Pending Rent Requests (Unapproved)
    // --------------------------------------------------
    if ($type === 'PR01-RENT') {
        $html .= '<thead class="bg-primary text-white"><tr><th>Sl. No.</th><th>Request No</th><th>Request For</th><th>Date</th><th>Request by</th><th>Amount</th></tr></thead><tbody>';

        $sql = "SELECT x.pr_num, x.payreq_dt, y.rate as payreq_amt, z.fullname, x.request_for
                FROM `fin_all_pay_request` x 
                INNER JOIN `fin_payment_request_rent_details` y ON y.payreq_id = x.pay_request_id 
                LEFT JOIN mstr_emp z ON (z.id = x.payreq_by_id)
                WHERE x.request_for LIKE 'Rent' AND y.rent_emi_code = '$rentEmiCode' AND y.client='$clientId' 
                AND x.payreq_status NOT IN ('1', '6')";

        $res = mysqli_query($con, $sql);
        $total = 0;
        $sl = 1;

        if ($res && mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_object($res)) {
                $amt = (float)$row->payreq_amt;
                $total += $amt;
                
                $num = empty($row->pr_num) ? 'Not Available' : htmlspecialchars($row->pr_num);
                $request_for = empty($row->request_for) ? 'Not Available' : htmlspecialchars($row->request_for);
                $createdBynm = empty($row->fullname) ? 'Not Available' : htmlspecialchars($row->fullname);
                $date = (empty($row->payreq_dt) || $row->payreq_dt == '0000-00-00') ? 'Not Available' : date('d-m-Y', strtotime($row->payreq_dt));
                
                $html .= "<tr>
                            <td>{$sl}</td>
                            <td>{$num}</td>
                            <td>{$request_for}</td>
                            <td>{$date}</td>
                            <td>{$createdBynm}</td>
                            <td class='text-danger fw-bold'>₹" . number_format($amt, 2) . "</td>
                          </tr>";
                $sl++;
            }
        } else {
            $html .= "<tr><td colspan='6' class='text-muted'>No pending records found.</td></tr>";
        }
        $html .= "</tbody><tfoot class='table-light'><tr><th colspan='5' class='text-right'>Total</th><th class='text-danger fs-5'>₹" . number_format($total, 2) . "</th></tr></tfoot>";
    }

    // --------------------------------------------------
    // TYPE 2: Pending Advance Rent Requests (Unapproved)
    // --------------------------------------------------
    elseif ($type === 'PR02-ARENT') {
        $html .= '<thead class="bg-primary text-white"><tr><th>Sl. No.</th><th>Request No</th><th>Request For</th><th>Date</th><th>Request by</th><th>Amount</th></tr></thead><tbody>';

        $sql = "SELECT x.pr_num, x.payreq_dt, y.reqAmount as payreq_amt, z.fullname, x.request_for
                FROM `fin_all_pay_request` x 
                INNER JOIN `fin_payment_request_Advance_rentdtls` y ON y.allpayid = x.id 
                LEFT JOIN mstr_emp z ON (z.id = x.payreq_by_id)
                WHERE x.request_for LIKE 'Advance Rent' AND y.rentEmiCode = '$rentEmiCode' AND x.party_name='$clientId' 
                AND x.payreq_status NOT IN ('1', '6')";

        $res = mysqli_query($con, $sql);
        $total = 0;
        $sl = 1;

        if ($res && mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_object($res)) {
                $amt = (float)$row->payreq_amt;
                $total += $amt;
                
                $num = empty($row->pr_num) ? 'Not Available' : htmlspecialchars($row->pr_num);
                $request_for = empty($row->request_for) ? 'Not Available' : htmlspecialchars($row->request_for);
                $createdBynm = empty($row->fullname) ? 'Not Available' : htmlspecialchars($row->fullname);
                $date = (empty($row->payreq_dt) || $row->payreq_dt == '0000-00-00') ? 'Not Available' : date('d-m-Y', strtotime($row->payreq_dt));
                
                $html .= "<tr>
                            <td>{$sl}</td>
                            <td>{$num}</td>
                            <td>{$request_for}</td>
                            <td>{$date}</td>
                            <td>{$createdBynm}</td>
                            <td class='text-danger fw-bold'>₹" . number_format($amt, 2) . "</td>
                          </tr>";
                $sl++;
            }
        } else {
            $html .= "<tr><td colspan='6' class='text-muted'>No pending records found.</td></tr>";
        }
        $html .= "</tbody><tfoot class='table-light'><tr><th colspan='5' class='text-right'>Total</th><th class='text-danger fs-5'>₹" . number_format($total, 2) . "</th></tr></tfoot>";
    }

    // --------------------------------------------------
    // TYPE 4: Pending Assignments (Unapproved Entries)
    // --------------------------------------------------
    elseif ($type === 'PA01-RENT') {
        $html .= '<thead class="bg-primary text-white"><tr><th>Sl. No.</th><th>Sector</th><th>Entry ID</th><th>Request No</th><th>Date</th><th>Amount</th></tr></thead><tbody>';
        $total = 0;
        $sl = 1;
        $hasData = false;

        // 1. Rent Assignments (Status 0 or 1)
        $qAssignV = "SELECT x.id AS EntId, x.preqnum, x.pmt_no, x.trnscto, r.transac_dt, ry.rate 
                     FROM fin_payment_entry_rent y 
                     INNER JOIN fin_payment_entry x ON x.id = y.payent_id 
                     INNER JOIN fin_banking_imports r ON r.id = x.bnkimprt_id 
                     INNER JOIN `fin_all_pay_request` rx ON (rx.pay_request_id = y.pay_rqst_id) 
                     INNER JOIN `fin_payment_request_rent_details` ry ON ry.payreq_id = rx.pay_request_id  
                     WHERE x.trnscto IN ('Rent', 'Advance Rent') AND y.client='$clientId' AND x.trnsc_type = 'Debit' 
                     AND x.pay_approval_stat IN ('0', '1') AND ry.rent_emi_code = '$rentEmiCode'";
        $resV = mysqli_query($con, $qAssignV);
        if ($resV) {
            while ($row = mysqli_fetch_object($resV)) {
                $hasData = true;
                $amt = (float)$row->rate;
                $total += $amt;
                $date = (empty($row->transac_dt) || $row->transac_dt == '0000-00-00') ? 'Not Available' : date('d-m-Y', strtotime($row->transac_dt));
                $html .= "<tr><td>{$sl}</td><td>Rent Pay</td><td>{$row->EntId}</td><td>{$row->preqnum}</td><td>{$date}</td><td class='text-primary fw-bold'>₹" . number_format($amt, 2) . "</td></tr>";
                $sl++;
            }
        }

        // 2. RevMap Assignments (Status 0 or 1)
        $qAssignO = "SELECT x.id AS EntId, x.preqnum, x.pmt_no, x.trnscto, r.transac_dt, z.pay_request_id 
                     FROM fin_payment_entry_others y 
                     INNER JOIN fin_payment_entry x ON x.id = y.payent_id 
                     INNER JOIN fin_banking_imports r ON r.id = x.bnkimprt_id 
                     INNER JOIN fin_payment_request_others py ON py.id = y.pay_rqst_id
                     INNER JOIN fin_all_pay_request z ON z.pay_request_id = py.payreq_id
                     WHERE y.particlr = '$clientId' AND x.trnscto = 'Others' AND x.trnsc_type = 'Debit' 
                     AND y.othrhd = '73' AND x.pay_approval_stat IN ('0', '1')";
        $resO = mysqli_query($con, $qAssignO);
        if ($resO) {
            while ($row = mysqli_fetch_object($resO)) {
                // Check mapping match
                $sqlCheck = mysqli_query($con, "SELECT r.mapping_amount FROM fin_reversMappingsp a INNER JOIN fin_reversMapping_dtlsp r ON a.id = r.revmapid WHERE a.status != '6' AND a.othrhead = '73' AND a.prtclrId = '$clientId' AND r.mapto_no = '$rentEmiCode' AND (a.pr_num = '{$row->preqnum}' OR a.otherPayid = '{$row->pay_request_id}') LIMIT 1");
                if (mysqli_num_rows($sqlCheck) > 0) {
                    $hasData = true;
                    $mapping_amount = (float)mysqli_fetch_object($sqlCheck)->mapping_amount;
                    $total += $mapping_amount;
                    $date = (empty($row->transac_dt) || $row->transac_dt == '0000-00-00') ? 'Not Available' : date('d-m-Y', strtotime($row->transac_dt));
                    $html .= "<tr><td>{$sl}</td><td>Others</td><td>{$row->EntId}</td><td>{$row->preqnum}</td><td>{$date}</td><td class='text-primary fw-bold'>₹" . number_format($mapping_amount, 2) . "</td></tr>";
                    $sl++;
                }
            }
        }

        if (!$hasData) {
            $html .= "<tr><td colspan='6' class='text-muted'>No pending assignments found.</td></tr>";
        }
        $html .= "</tbody><tfoot class='table-light'><tr><th colspan='5' class='text-right'>Total</th><th class='text-primary fs-5'>₹" . number_format($total, 2) . "</th></tr></tfoot>";
    }

    // --------------------------------------------------
    // TYPE 3: Banking Import Pending (The Holding Pen)
    // --------------------------------------------------
    elseif ($type === 'PBNK-RENT') {
        $html .= '<thead class="bg-primary text-white"><tr><th>Sl. No.</th><th>Payment Type</th><th>PR ID</th><th>Request No</th><th>Amount</th></tr></thead><tbody>';

        $CHoldingPen = [];
        $total = 0;
        $sl = 1;

        // Load Approved Rent
        $qRent = "SELECT x.pay_request_id, x.pr_num, y.rate as amt FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_rent_details` y ON y.payreq_id = x.pay_request_id WHERE x.request_for LIKE 'Rent' AND y.rent_emi_code = '$rentEmiCode' AND y.client='$clientId' AND x.payreq_status ='1' AND x.payreq_dt > '2024-01-01'";
        $rRent = mysqli_query($con, $qRent);
        while ($r = mysqli_fetch_object($rRent)) {
            $CHoldingPen[] = ['sector' => 'RentPay', 'id' => $r->pay_request_id, 'num' => $r->pr_num, 'amt' => (float)$r->amt];
        }

        // Load Approved Adv Rent
        $qAdv = "SELECT x.pay_request_id, x.pr_num, y.reqAmount as amt FROM `fin_all_pay_request` x INNER JOIN fin_payment_request_Advance_rent z ON (z.allpayid = x.id) INNER JOIN `fin_payment_request_Advance_rentdtls` y ON y.allpayid = x.id WHERE x.request_for LIKE 'Advance Rent' AND y.rentEmiCode = '$rentEmiCode' AND z.rentVendor='$clientId' AND x.payreq_status ='1' AND x.payreq_dt > '2024-01-01'";
        $rAdv = mysqli_query($con, $qAdv);
        while ($r = mysqli_fetch_object($rAdv)) {
            $CHoldingPen[] = ['sector' => 'ARentPay', 'id' => $r->pay_request_id, 'num' => $r->pr_num, 'amt' => (float)$r->amt];
        }

        // Load Approved RevMap
        $qRev = "SELECT z.pay_request_id, z.pr_num, r.mapping_amount as amt FROM fin_reversMapping_dtlsp r INNER JOIN `fin_reversMappingsp` x ON (x.id = r.revmapid) INNER JOIN fin_payment_request_others y ON (x.otherPayid = y.id) INNER JOIN fin_all_pay_request z ON (z.pay_request_id = y.payreq_id) WHERE x.isRequired = '1' AND x.othrhead = '73' AND x.status != '6' AND z.payreq_status ='1' AND z.payreq_dt > '2024-01-01' AND r.mapto_no = '$rentEmiCode' AND y.prtclr='$clientId'";
        $rRev = mysqli_query($con, $qRev);
        while ($r = mysqli_fetch_object($rRev)) {
            $CHoldingPen[] = ['sector' => 'Others', 'id' => $r->pay_request_id, 'num' => $r->pr_num, 'amt' => (float)$r->amt];
        }

        // Remove Assigned
        $qAssign = "SELECT x.preqnum, y.pay_rqst_id FROM fin_payment_entry_rent y INNER JOIN fin_payment_entry x ON x.id = y.payent_id INNER JOIN `fin_all_pay_request` rx ON rx.pay_request_id = y.pay_rqst_id INNER JOIN `fin_payment_request_rent_details` ry ON ry.payreq_id = rx.pay_request_id WHERE x.trnscto IN ('Rent', 'Advance Rent') AND y.client='$clientId' AND x.trnsc_type = 'Debit' AND x.pay_approval_stat NOT IN ('3', '6') AND ry.rent_emi_code = '$rentEmiCode'";
        $rAss = mysqli_query($con, $qAssign);
        while ($r = mysqli_fetch_object($rAss)) {
            foreach ($CHoldingPen as $key => $pending) {
                if ((!empty($r->preqnum) && $pending['num'] == $r->preqnum) || (!empty($r->pay_rqst_id) && $pending['id'] == $r->pay_rqst_id)) {
                    unset($CHoldingPen[$key]);
                    break;
                }
            }
        }

        // Output remaining
        if (empty($CHoldingPen)) {
            $html .= "<tr><td colspan='5' class='text-muted'>No banking import records pending.</td></tr>";
        } else {
            foreach ($CHoldingPen as $row) {
                $total += $row['amt'];
                $num = empty($row['num']) ? 'Not Available' : htmlspecialchars($row['num']);
                $html .= "<tr>
                            <td>{$sl}</td>
                            <td>{$row['sector']}</td>
                            <td>{$row['id']}</td>
                            <td>{$num}</td>
                            <td class='text-warning fw-bold'>₹" . number_format($row['amt'], 2) . "</td>
                          </tr>";
                $sl++;
            }
        }
        $html .= "</tbody><tfoot class='table-light'><tr><th colspan='4' class='text-right'>Total</th><th class='text-warning fs-5'>₹" . number_format($total, 2) . "</th></tr></tfoot>";
    }

    $html .= '</table>';
    echo $html;
    exit;
}