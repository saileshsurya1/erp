<?php
// require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../dbFunctions.php');
$db = new dbFunctions($con);

$sessionid = $_SESSION['ERP_SESS_ID'];

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Sanitize inputs to prevent SQL Injection
$payreqId = mysqli_real_escape_string($con, $_GET['py_req_id']);
$request_no = mysqli_real_escape_string($con, $_GET['request_num']);

// Date function
function DateFormat($date, $type) {
    $dateTime = ($type == '1') ? 'd-m-Y h:i:s A' : 'd-m-Y';
    return !empty($date) ? date($dateTime, strtotime($date)) : 'Not Available';
}

$sql = "SELECT x.id as payreqId, x.reqbyid, x.payreqfor, x.created_on, y.id as allpayId, 
            y.organisation_id, y.pr_num, y.payreq_amt, y.current_aprvl_stage, y.payreq_status, 
            z.organisation, m.fullname, y.bank_payment_sts, y.payment_status 
        FROM `fin_payment_request` x 
        INNER JOIN fin_all_pay_request y ON (x.id = y.pay_request_id) 
        INNER JOIN prj_organisation z ON (y.organisation_id = z.id) 
        INNER JOIN mstr_emp m ON (m.id = x.reqbyid) 
        WHERE x.payreqfor IN ('Rent', 'Advance Rent') AND x.id = '$payreqId'";

$mainSql = mysqli_query($con, $sql);

if ($mainSql && mysqli_num_rows($mainSql) > 0) {
    $mainPayRow = mysqli_fetch_assoc($mainSql);

    $payreqId         = $mainPayRow['payreqId'];
    $payreqfor        = $mainPayRow['payreqfor'];
    $organisation_id  = $mainPayRow['organisation_id'];
    $pr_num           = $mainPayRow['pr_num'];
    $payreq_amt       = $mainPayRow['payreq_amt'];
    $organisation     = $mainPayRow['organisation'];
} else {
    echo "<script>alert('No Data Found for ID: $payreqId'); history.back();</script>";
    exit;
}

$rentPaydetlsArray = [];

if ($payreqfor == 'Advance Rent') {
    $subDtlsquery = mysqli_query($con, "SELECT x.id as AdrentPayid, x.rentVendor, x.paymentYear, x.rentType, x.rentPurpose, x.attachment, y.id as rentAdpayDtlsId, y.rentEmiDtlsId, y.rentCode, y.rentEmiCode, y.prjId, y.sprjId, y.TotalEmiAmount, y.paidAmount, y.inpAmount, y.paymentType, y.reqAmount, a.pname, b.spname, c.companynm, r.month 
        FROM `fin_payment_request_Advance_rent` x 
        INNER JOIN fin_payment_request_Advance_rentdtls y ON (x.id = y.AdvnceRentPay) 
        INNER JOIN prj_creditor c ON (c.id = x.rentVendor AND c.group_subtype='73') 
        INNER JOIN prj_project a ON (a.id = y.prjId) 
        INNER JOIN prj_subproject b ON (b.id = y.sprjId) 
        INNER JOIN rent_emi_details r ON (r.id = y.rentEmiDtlsId) 
        WHERE x.payreqid = '$payreqId'");

    if (mysqli_num_rows($subDtlsquery) > 0) {
        $isFirstRow = true;

        while ($row = mysqli_fetch_assoc($subDtlsquery)) {
            if ($isFirstRow) {
                $paymentYear  = $row['paymentYear'];
                $rentType     = $row['rentType'];
                $rentPurpose  = $row['rentPurpose'];
                $companynm    = $row['companynm'];
                $isFirstRow   = false;
            }

            $dateObj = DateTime::createFromFormat('!m', $row['month']);
            $monthName = $dateObj ? $dateObj->format('F') : 'Unknown';

            $balanceAmont = $row['TotalEmiAmount'] - ($row['paidAmount'] + $row['inpAmount']);
            $paytypeNm = ($row['paymentType'] == 1) ? 'Full' : 'Partial';

            $rentPaydetlsArray[] = [
                'rentCode'        => $row['rentCode'],
                'rentEmiCode'     => $row['rentEmiCode'],
                'monthName'       => $monthName,
                'TotalEmiAmount'  => $row['TotalEmiAmount'],
                'paidAmount'      => $row['paidAmount'],
                'inpAmount'       => $row['inpAmount'],
                'balanceAmont'    => $balanceAmont,
                'paytypeNm'       => $paytypeNm,
                'reqAmount'       => $row['reqAmount'],
                'pname'           => $row['pname'],
                'spname'          => $row['spname']
            ];
        }
    } else {
        echo "<script>alert('No Data Found for ID: $payreqId'); history.back();</script>";
        exit;
    }
}
?>

<div class="col-lg-12 col-sm-12">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <h4 class="alert-success p-3 fw-bolder text-center"> Advance Rent Payment Request </h4>
        </div>
    </div>
    
    <!-- Payment Request Details -->
    <div class="row">
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-heading bg-dark">
                <h5 class="fw-bolder m-0">
                    <i class="fa-duotone fa-rectangle-list fa-beat"></i> Payment Request Details
                </h5>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <label class="text-danger">Payment Request No: <?php echo $pr_num; ?></label>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <label>Payment Type: <?php echo $payreqfor; ?></label>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <label class="text-danger">Request Amount: <?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></label>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <label>Organisation Name: <?php echo $organisation; ?></label>
                        <input type="hidden" name="re_organization" id="re_organization" value="<?php echo $organisation_id; ?>" readonly>
                    </div>
                </div>

                <div class="row">
                    <?php if ($payreqfor == 'Advance Rent') { ?>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 text-danger"><label>Rent Vendor(Creditor) :</label> <?php echo $companynm; ?> </div>
                    <?php } else if ($payreqfor == 'Rent') { ?>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 text-danger"><label>Rent Month :</label> <?php echo isset($partcularNm) ? $partcularNm : ''; ?> </div>
                    <?php } ?>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <label>Rent Type: <?php echo isset($rentType) ? $rentType : ''; ?></label>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <label>Rent Purpose: <?php echo isset($rentPurpose) ? $rentPurpose : ''; ?></label>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <label>Rent Year:</label> <?php echo isset($paymentYear) ? $paymentYear : ''; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Request Details Report -->
    <div class="row">
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-heading bg-dark">
                <h5 class="fw-bolder m-0">
                    <i class="fa-duotone fa-rectangle-list fa-beat"></i> Payment Request Details Report
                </h5>
            </div>
            <div class="panel-body" style="padding: 5px;">
                <div class="table-responsive fixed-table-container ">
                    <table class="table table-bordered table-fixed thead" id="example23" style="margin-bottom: 0px;">
                        <?php if ($payreqfor == 'Advance Rent') { ?>
                            <thead>
                                <tr>
                                    <th class="bg-dark">✔</th>
                                    <th class="bg-dark">Rent Code</th>
                                    <th class="bg-dark">Rent EMI Code</th>
                                    <th class="bg-dark">Rent Month</th>
                                    <th class="bg-dark">Project</th>
                                    <th class="bg-dark">Sub Project</th>
                                    <th class="bg-dark">EMI Amount</th>
                                    <th class="bg-dark">Paid Amount</th>
                                    <th class="bg-dark">In-process Amount</th>
                                    <th class="bg-dark">Balance</th>
                                    <th class="bg-dark">Request Type</th>
                                    <th class="bg-dark">Request Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($rentPaydetlsArray as $rowData) { ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center"><?php echo $rowData['rentCode']; ?></td>
                                        <td class="text-center"><?php echo $rowData['rentEmiCode']; ?></td>
                                        <td class="text-center"><?php echo $rowData['monthName']; ?></td>
                                        <td class="text-center"><?php echo $rowData['pname']; ?></td>
                                        <td class="text-center"><?php echo $rowData['spname']; ?></td>
                                        <td class="text-center"><?php echo $db->formatIndianCurrencySP($rowData['TotalEmiAmount'], 1); ?></td>
                                        <td class="text-center"><?php echo $db->formatIndianCurrencySP($rowData['paidAmount'], 1); ?></td>
                                        <td class="text-center"><?php echo $db->formatIndianCurrencySP($rowData['inpAmount'], 1); ?></td>
                                        <td class="text-center"><?php echo $db->formatIndianCurrencySP($rowData['balanceAmont'], 1); ?></td>
                                        <td class="text-center"><?php echo $rowData['paytypeNm']; ?></td>
                                        <td class="text-center"><?php echo $db->formatIndianCurrencySP($rowData['reqAmount'], 1); ?></td>
                                    </tr>
                                <?php $i++; } ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td class="text-danger" colspan="10" style="text-align: right;"><label class="m-0 p-0"><?php echo $db->AmountInWords($payreq_amt) ?></label></td>
                                    <td class="text-danger" colspan="2" style="text-align: right;"><label class="m-0 p-0"><?php echo $db->formatIndianCurrencySP($payreq_amt, 1); ?></label></td>
                                </tr>
                            </tfoot>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Other Charges Table -->
    <table class="table table-bordered table-responsive">
        <thead>
            <th>Other Charges Reason</th>
            <th>Other Charges Amount</th>
            <th>Total Requested amount:</th>
        </thead>
        <tbody>
            <tr>
                <td>
                    <select class="form-control select2" name="other_reason" id="othres">
                        <option value="">---Select---</option>
                        <?php
                        $queryoth = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype WHERE lnkwith LIKE 'Indivisual'");
                        while ($other = mysqli_fetch_object($queryoth)) {
                            echo "<option value='{$other->id}'>" . $other->subtypenm . "</option>";
                        }
                        ?>
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control" name="other_amt" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1')" id="oth_amount">
                </td>
                <td>
                    <input type="text" class="form-control" id="rate_request_amount" readonly>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<script>
    $(document).ready(function() {
        $('#othres').select2();
        
        // Fix: Parse the string to a float so .toFixed() works properly
        var subtotal = parseFloat('<?php echo empty($payreq_amt) ? 0 : $payreq_amt; ?>') || 0.00;
        $("#rate_request_amount").val(subtotal.toFixed(2));
        
        // Disable the 'Other Amount' field initially
        $('#oth_amount').prop('disabled', true);

        $('#othres').on('change', function() {
            if ($(this).val() === '') {
                $('#oth_amount').prop('disabled', true).val('');
                calc();
            } else {
                $('#oth_amount').prop('disabled', false);
            }
        });

        // Function to calculate total
        function calc() {
            var othAmt = parseFloat($("#oth_amount").val()) || 0.00;
            var grandTotal = subtotal + othAmt;
            $("#rate_request_amount").val(grandTotal.toFixed(2));
        }

        // Trigger calc when 'Other Amount' is changed
        $('#oth_amount').on('input', calc);
    });
</script>