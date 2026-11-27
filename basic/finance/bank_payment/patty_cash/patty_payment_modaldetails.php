<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('payfunction.php');
global $con;
//shiva code 
error_reporting(E_ALL);
ini_set('display_errors', 0);
if (session_id() == "") {
    session_start();
}
$sessionEmployeeId = isset($_SESSION['ERP_SESS_ID'])
    ? trim($_SESSION['ERP_SESS_ID'])
    : '';
// end 
$paymentid = $_POST['paymentid']; // for expense row id, for finanace req id
$suppliername = $_POST['suppliername'];
$requestamount = $_POST['requestamount'];
$accountnumber = $_POST['accountnumber'];
$bnkifsc = $_POST['bnkifsc'];
$bnkbranch = $_POST['bnkbranch'];
$bnkname = $_POST['bankname'];
$tablename = $_POST['tablename'];
$modulename = $_POST['modulename'];
$benecode = $_POST['benecode'];
$bene_id = $_POST['bene_id'];
$subtype = $_POST['Subtypid'];
$orgId = $_POST['orgId'];
$orgName = $_POST['orgName'];
// echo $modulename;

// Code for petty cash ===========
if ($modulename == 'petty_cash') {
    // Bibhu
    // query for get request number
    $recorddetails = mysqli_query($con, "SELECT created_on,created_by,unique_id FROM `" . $tablename . "` WHERE `id`='" . $paymentid . "'");
    $recorddata = mysqli_fetch_object($recorddetails);
    $req_no = $recorddata->unique_id;
} else {
    $req_no = '';
}

// to get Bank account Name & ID
if (!empty($orgId) && !empty($orgName)) {
    $sql = mysqli_query($con, "SELECT a.type_name, b.id as bankid, b.accnm FROM `fin_dyanamic_maping` a LEFT JOIN fin_bankaccount b ON (a.typeto_name = b.id) WHERE a.type_name = '" . $orgId . "'");
    $fetch = mysqli_fetch_object($sql);
    $bankId = $fetch->bankid ?: '';
    $bankName = $fetch->accnm ?: 'N/A';
    // echo json_encode($fetch);
} else {
    $bankId =  '';
    $bankName = '';
    echo 'Organisation Id Can not be null';
}

// To get Account Number with minimum balance
if ($bankId != '' && $bankName != '') {
    $sql = mysqli_query($con, "SELECT a.id,a.employee_id,a.type_name, b.id as bankid, b.accnm as bankname, a.ac_no, a.chest_balance FROM `fin_dyanamic_maping` a LEFT JOIN fin_bankaccount b ON (a.typeto_name = b.id) WHERE a.typeto_name ='$bankId'");
    $fetch = mysqli_fetch_object($sql);
    $bankAccNumber = $fetch->ac_no ?? '';
    $minimumBalance = $fetch->chest_balance ?? '';
    $employeeIds = $fetch->employee_id ?? '';
} else {
    $bankAccNumber = '';
    $minimumBalance = 0;
}


$details = array(
    'main_reqId'     => $paymentid, // request id
    'emp_id'         => $bene_id, // bene id
    'req_number'     => $req_no,  // request number
    'emp_Name'       => '', // not mandatory (request by name)
    'benifisryNm'    => $suppliername, // bene name
    'requestamount'  => $requestamount,
    'benecode'       => $benecode, // benecode (now only axis)
    'account_number' => $accountnumber, // bene accountnumber
    'bank_name'      => $bnkname, // bene bank name
    'ifsc'           => $bnkifsc, // bene accountnumber
    'branch_name'    => $bnkbranch, // bene branch name
    'subtype'        => $subtype // sub type id
);

// end 
?>
<div class="row">
    <!-- <div class="col-lg-1 col-md-1 col-sm-1"></div> -->
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-sm-12">
        <div class="panel panel-default">
            <div class="error text-center" style="color:red;font-size: 12px;"></div>
            <!-- <div class="panel-heading">
                <h5 class="fw-bolder m-0 text-center">Payment Modal</h5>
            </div> -->
            <!-- /.panel-heading -->
            <div class="panel-body">
                <div class="form-group">
                    <label class="col-lg-4 mt-1">From Organisation </label>
                    <div class="col-lg-8 mb-1">
                        <input value="<?php echo $paymentid ?>" id="paymentid" type="hidden">
                        <input value="<?php echo $tablename ?>" id="tablename" type="hidden">
                        <input value="<?php echo $modulename ?>" id="modulename" type="hidden">
                        <input value="<?php echo htmlspecialchars($sessionEmployeeId); ?>" id="session_employee_id" type="hidden">
                        <input type="hidden" name="orgnist" id="orgnist" value='<?= $orgId; ?>'>
                        <input type="text" name="orgName" id="orgName" class="form-control" readonly value='<?= $orgName ?? 'N/A'; ?>'>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-lg-4 mt-1">From Bank</label>
                    <div class="col-lg-8 mb-1" id="bankfiled">
                        <input type="text" class="form-control" value="<?= $bankName ?>" readonly>
                        <input type="hidden" name="bankname" id="bankname" class="form-control" value="<?= $bankId ?>">
                    </div>
                </div>
                <div class="form-group" id="debitdetails">
                    <label class="col-lg-4 mt-1">Demant Account </label>
                    <div class="col-lg-8 mb-1" id="debitaccountdiv">
                        <input type="text" name="debitaccount" id="debitaccount" value="<?= $bankAccNumber; ?>" class="form-control" readonly>
                        <input type="hidden" name="minmum_balance" id="minmum_balance" value="<?= $minimumBalance; ?>" class="form-control" readonly>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-lg-4 mt-1">To</label>
                    <div class="col-lg-8 mb-1">
                        <input class="form-control" type="text" value="<?php echo $suppliername; ?>" readonly id="tobeneficiary">
                        <input class="form-control" value="<?php echo $benecode; ?>" id="benecode" type="hidden">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-lg-4 mt-1">Request Amount</label>
                    <div class="col-lg-8 mb-1">
                        <input class="form-control" value="<?php echo $requestamount; ?>" readonly id="toamount">
                    </div>
                </div>

                <!-- Section: Transfer Type & Limits -->
                <div class="row mt-1">

                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <h5>Transform Type</h5>
                        <div class="col-xs-3">
                            <input type="radio" name="transfer_type" value="NEFT" onchange="fetchAmnt()" checked="">NEFT
                        </div>
                        <div class="col-xs-3">
                            <input type="radio" name="transfer_type" value="IFTO" onchange="fetchAmnt()">IFTO
                        </div>
                        <div class="col-xs-3">
                            <input type="radio" name="transfer_type" value="IMPS" onchange="fetchAmnt()">IMPS
                        </div>
                        <div class="col-xs-3">
                            <input type="radio" name="transfer_type" value="RTGS" onchange="fetchAmnt()">RTGS
                        </div>
                    </div></br>
                    <div class="col-md-3">
                        <h5>Min Amount</h5>
                        <input type="text" class="form-control" id="min_amt" readonly>
                    </div>
                    <div class="col-md-3">
                        <h5>Max Amount</h5>
                        <input type="text" class="form-control" id="max_amt" readonly>
                    </div>
                </div>

                <!-- Section: Beneficiary Bank Details -->
                <div class="row mt-1">
                    <div class="col-md-6 form-group mb-3">
                        <label class="control-label fw-bold">Account Number</label>
                        <input type="text" class="form-control" value="<?php echo $accountnumber; ?>" readonly id="toaccnumber">
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="control-label fw-bold">IFSC/SWIFT Code</label>
                        <input type="text" class="form-control" value="<?php echo $bnkifsc; ?>" readonly id="toifsc">
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="control-label fw-bold">Bank Name</label>
                        <input type="text" class="form-control" value="<?php echo $bnkname; ?>" readonly>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="control-label fw-bold">Branch Name</label>
                        <input type="text" class="form-control" value="<?php echo $bnkbranch; ?>" readonly>
                    </div>
                </div>

                <!-- Section: TDS Charges -->
                <div class="row align-items-end mt-1">
                    <div class="col-md-3 form-group mb-1">
                        <label>TDS Charges?</label><br>
                        <label class="radio-inline me-3">
                            <input type="radio" name="is_tds_charged" value="1" onchange="tdsDataToggle()"> Yes
                        </label>
                        <label class="radio-inline">
                            <input type="radio" name="is_tds_charged" value="0" onchange="tdsDataToggle()" checked> No
                        </label>
                    </div>
                    <div class="col-md-4 form-group mb-1 tdsDetailsDiv">
                        <label class="control-label">TDS Type</label>
                        <select id="tds_type_id" class="form-control select2">
                            <option value="" selected>Select TDS Type</option>
                            <?php
                            $qry = mysqli_query($con, 'SELECT `id`,`subtypenm` FROM `master_tds` WHERE `status` = 1 AND `aprvl_status` = 11 AND `stage` = 11 ORDER BY subtypenm ASC');
                            while ($row = mysqli_fetch_assoc($qry)) : ?>
                                <option value="<?= $row['id'] ?>"><?= $row['subtypenm'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-2 form-group mb-1 tdsDetailsDiv">
                        <label class="control-label">TDS (%)</label>
                        <input type="text" name="tds_percentage" id="tds_percentage" class="form-control" placeholder="0">
                    </div>
                    <div class="col-md-3 form-group mb-3 tdsDetailsDiv">
                        <label class="control-label"> Amount (After TDS)</label>
                        <input type="text" id="final_amount" class="form-control bg-light" readonly placeholder="0.00">
                        <input type="hidden" id="deducted_tds_amount" class="form-control bg-light" readonly>
                    </div>
                </div>

                <!-- Section: Remarks -->
                <div class="row">
                    <div class="col-md-12 form-group mb-4">
                        <label class="control-label fw-bold">Remark</label>
                        <textarea class="form-control" id="remarks" rows="2" placeholder="Enter transaction remarks..."></textarea>
                    </div>
                </div>

                <div class="col-xs-6">
                    <!--<input type="button" value="proceed" class="form-control btn btn-sm btn-success proceedModal">-->
                    <!-- shiva and puja code for canara -->
                    <input type="button" value="Proceed" id="btn_normal_proceed" class="form-control btn btn-sm btn-success proceedModal" style="display:none;">
                    <input type="button" value="Proceed Canara Bank" id="btn_canara_proceed" class="form-control btn btn-sm btn-primary" style="display:none;">
                    <!-- end -->
                </div>
                <div class="col-xs-6">
                    <!--<input type="submit" name="cancel" value="Cancel" class="form-control btn btn-sm btn-warning" data-dismiss="modal">-->
                    <!-- shiva  code for canara -->
                    <input type="button" name="cancel" value="Cancel" class="form-control btn btn-sm btn-warning" data-dismiss="modal">
                    <!-- end -->
                </div>
            </div>
            <!-- /.panel-body -->
        </div>
        <!-- /.panel -->
    </div>
    <!-- <div class="col-lg-1 col-md-1 col-sm-1"></div> -->
</div>
<!-- Modal -->

<script type="text/javascript">
    // Added for TDS Charge in 12-11-2026
    function tdsDataToggle() {
        var checkVal = document.querySelector('input[name="is_tds_charged"]:checked').value;

        if (checkVal == 1) {
            $('.tdsDetailsDiv').show();
        } else {
            $('.tdsDetailsDiv').hide();

            // Clear inputs and trigger 'change' so Select2 updates visually
            $('#tds_type_id').val('').trigger('change');
            $('#tds_percentage').val('');
            $('#final_amount').val('');
        }
    }

    $(document).ready(function() {

        $('#tds_percentage').on('input', function() {
            // Strip non-numeric and non-decimal characters instantly
            $(this).val($(this).val().replace(/[^0-9.]/g, ''));

            var tdsVal = $(this).val();

            // --- CODE: Restrict to maximum 2 decimal places ---
            if (tdsVal.includes('.')) {
                var parts = tdsVal.split('.');
                // If they type more than one decimal point (e.g., "1.2.3"), remove the extra ones
                if (parts.length > 2) {
                    tdsVal = parts[0] + '.' + parts.slice(1).join('').substring(0, 2);
                    $(this).val(tdsVal);
                }
                // If they type more than 2 digits after the decimal, chop off the rest
                else if (parts[1].length > 2) {
                    tdsVal = parts[0] + '.' + parts[1].substring(0, 2);
                    $(this).val(tdsVal);
                }
            }
            // ------------------------------------------------------

            // 1. If the input is completely empty OR just a decimal point (.), clear fields and stop
            if (tdsVal === '' || tdsVal === '.') {
                $('#final_amount').val('');
                $('#deducted_tds_amount').val('');
                return;
            }

            // Grab the static base amount from #toamount
            var baseAmount = parseFloat($('#toamount').val()) || 0;

            // --- Block TDS entry if base amount is missing or 0 ---
            if (baseAmount <= 0) {
                showError('Base amount is missing or zero. Cannot calculate TDS.', '#tds_percentage');
                $(this).val('');
                $('#final_amount').val('');
                $('#deducted_tds_amount').val('');
                return; // Stop the script entirely
            }

            // 2. Prevent leading zeros (allow decimals like "0.5")
            if (tdsVal.charAt(0) === '0') {
                if (tdsVal.length === 1 || (tdsVal.length > 1 && tdsVal.charAt(1) !== '.')) {
                    tdsVal = tdsVal.replace(/^0+/, '');
                    $(this).val(tdsVal);
                }
            }

            // Parse the value as a float
            var tdsPercent = parseFloat(tdsVal);

            // 3. Validate percentage (must not exceed 100)
            if (tdsPercent > 100) {
                showError('TDS Percentage cannot exceed 100.', '#tds_percentage');

                // Reset the TDS field
                $(this).val('');

                // Reset the fields back to blank
                $('#final_amount').val('');
                $('#deducted_tds_amount').val('');

            } else {
                // 4. Calculate the actual deducted value and the final amount
                // Note: Mathematical operators (* and -) restored here!
                var deductedValue = (baseAmount * tdsPercent) / 100;
                var finalAmount = baseAmount - deductedValue;

                // Output the calculated amounts into the respective fields (rounded to 2 decimals)
                $('#final_amount').val(finalAmount.toFixed(2));
                $('#deducted_tds_amount').val(deductedValue.toFixed(2));
            }
        });

        // Check when the user leaves the field (clicks away or presses Tab)
        $('#tds_percentage').on('blur', function() {
            var tdsVal = $(this).val();

            // If they left the field with only a standalone decimal point
            if (tdsVal === '.') {
                showError('Please enter a valid percentage number.', '#tds_percentage');

                // Clear the percentage field
                $(this).val('');

                // Clear the calculated fields
                $('#final_amount').val('');
                $('#deducted_tds_amount').val('');
            }
            // Optional UX improvement: If they typed ".5" and left, format it nicely to "0.5"
            else if (tdsVal.charAt(0) === '.' && tdsVal.length > 1) {
                $(this).val('0' + tdsVal);
            }
        });

    });

    $(".proceedModal").click(function() {

        if (!runValidation()) {
            return false;
        }

        var orgnist = $('#orgnist').val(); // selected organization
        var bankname = $('#bankname').val();
        var debitaccount = $('#debitaccount').val();
        var customerid = $('#customerid').val();
        var tobeneficiary = $('#tobeneficiary').val();
        var toamount = $('#toamount').val();
        var transfer_type = document.querySelector('input[name="transfer_type"]:checked').value;
        var toaccnumber = $('#toaccnumber').val();
        var toifsc = $('#toifsc').val();
        var toBankBranch = "<?= $bnkbranch; ?>";
        var toBankName = "<?= $bnkname; ?>";
        var parameter = 'online';
        var paymentid = $('#paymentid').val(); //record id
        var tablename = $('#tablename').val();
        var modulename = $('#modulename').val();
        var mode = 'online';
        var benecode = $('#benecode').val();
        var remark = $('#remarks').val();
        var min_amt = parseFloat($('#min_amt').val());
        var max_amt = parseFloat($('#max_amt').val());

        // Added in 12-11-2026 for TDS Calculation
        var tdsApplied = document.querySelector('input[name="is_tds_charged"]:checked').value;
        var tdsTypeId = $('#tds_type_id').val();
        var tdsPercentage = $('#tds_percentage').val();
        var deductedTdsAmt = $('#deducted_tds_amount').val(); // How much deducted from request amount 
        var finalAmount = $('#final_amount').val();


        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/patty_cash/patty_pay_online_submit.php",
            data: {
                orgnist: orgnist,
                bankname: bankname,
                debitaccount: debitaccount,
                tobeneficiary: tobeneficiary,
                toamount: toamount,
                transfer_type: transfer_type,
                toifsc: toifsc,
                toaccnumber: toaccnumber,
                customerid: customerid,
                parameter: parameter,
                paymentid: paymentid,
                tablename: tablename,
                modulename: modulename,
                mode: mode,
                benecode: benecode,
                remark: remark,

                tdsApplied: tdsApplied, // If Yes it contains 1 either 0
                tdsTypeId: tdsTypeId,
                tdsPercentage: tdsPercentage,
                deductedTdsAmt: deductedTdsAmt,
                finalAmount: finalAmount,
            },
            cache: false,
            beforeSend: function() {
                $(".proceedModal").prop("disabled", true).text("Proceeding...");
            },
            success: function(response) {
                // console.log('payment resp: ' + response);

                var data = (typeof response === "object") ? response : jQuery.parseJSON(response);
                if (data['result'] == '1') {
                    var lastinsertid = data['insertid'];
                    $.ajax({
                        type: 'POST',
                        url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/patty_cash/payment_confirmationdetails.php",
                        data: {
                            orgnist: orgnist,
                            bankname: bankname,
                            debitaccount: debitaccount,
                            tobeneficiary: tobeneficiary,
                            toamount: (tdsApplied == 1) ? finalAmount : toamount, // Updated on 12-11-2026
                            transfer_type: transfer_type,
                            toifsc: toifsc,
                            toaccnumber: toaccnumber,
                            toBankBranch: toBankBranch,
                            toBankName: toBankName,
                            customerid: customerid,
                            lastinsertid: lastinsertid,
                            paymentid: paymentid,
                            benecode: benecode,
                            remark: remark,
                            tablename: tablename,
                            modulename: modulename
                        },
                        cache: false,
                        beforeSend: function() {
                            $('.loader').show(); // Assuming that you have some loader defined
                        },
                        success: function(html) {
                            $('#paymentopenmodal').modal('hide');
                            $('#confirmationModal').modal('show');
                            $("#confirmationModal").find(".confirmationModal-body").empty();
                            $("#confirmationModal").find(".confirmationModal-body").append(html);
                        },
                    });
                } else if (data['result'] == '2') {
                    $(".error").html(data['msg']).show().delay(4000).fadeOut();
                    // $('#paymentopenmodal').modal('hide');
                    // alert('Please Try Again !Payment is Unsuccessful');
                }
            },
            complete: function() {
                $(".proceedModal").prop("disabled", false).text("Proceed");
            }
        });
    });

    function fetchAmnt() {
        max_min_amt();
        return;
    }

    // Check balance By Bibhu
    function checkMinimumBalance() {
        var minBalanceStr = $('#minmum_balance').val();

        // IF BALANCE IS NOT LOADED YET: Skip validation and keep buttons hidden
        if (minBalanceStr === '') {
            return false;
        }

        // Now that we know it has a value, parse it to a number
        var minBalance = parseFloat(minBalanceStr) || 0;
        var reqAmnt = parseFloat($('#toamount').val()) || 0;

        // Only validate if they typed an amount greater than 0
        if (reqAmnt > 0) {
            if (minBalance === 0) {
                $(".error").html('Insufficient Balance to Pay').show().delay(5000).fadeOut();
                return false; // Fails validation
            } else if (reqAmnt > minBalance) {
                var needBalance = reqAmnt - minBalance;
                $(".error").html('Need ' + needBalance.toFixed(2) + ' Balance to Pay').show().delay(5000).fadeOut();
                return false; // Fails validation
            }
        }

        return true; // Passes validation (balance is sufficient)
    }


    function getMinimumBalance() {
        var bankid = $('#bankname').val();

        // If no bank is selected, clear the balance and stop
        if (bankid === '') {
            $("#minmum_balance").val('');
            toggleProceedButton(); // Hides buttons if bank is cleared
            return;
        }

        $.ajax({
            url: "patty_get_list.php",
            method: "POST",
            data: {
                bankid: bankid,
                type: 'minimum_balance'
            },
            dataType: "json",
            success: function(data) {
                if (data.status == 1) {
                    var apiUrl;
                    var account;
                    var minBalance = parseFloat(data.min_balance) || 0;
                    var acNo = $('#debitaccount').val();

                    if (acNo == '259692205054' || acNo == '650014140074' || acNo == '650014137098' || acNo == '201002791761' || acNo == '255502112018') {
                        // Batch Accounts 201002791761 & 255502112018
                        // indus
                        apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/Api/getbalance.php";
                        account = 'indus';
                    } else if (acNo == '920030057733759') {
                        // Axis
                        apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/axisbank/get_balance.php";
                        account = 'axis';
                    } else if (acNo == '61500200000013' || acNo == '61500500000028') {
                        // BOB
                        apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/bobbank/";
                        account = 'bob';
                    } else if (acNo == '120000122419' || acNo == '120001274405' || acNo == '125002084639') {
                        // Canara
                        apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/canara/UAT/get_balance.php";
                        account = 'canara';
                    } else if (acNo == '409001644785') {
                        apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/rbl/UAT/RBL_account_balance.php";
                        account = 'rbl';
                    }

                    if (apiUrl) {
                        // Call bank API
                        $.ajax({
                            url: apiUrl,
                            method: 'POST',
                            dataType: 'json', // Ensure response is parsed as JSON
                            data: {
                                account_no: acNo,
                            },
                            success: function(resp) {
                                console.log('Account Balance response: ', resp);

                                if (account == 'indus' && resp.RespCode === 'R000') {
                                    var mnBlnc = parseFloat(resp.Accounts.AccDtls.AvailableBalance) || 0;
                                    if (mnBlnc == 0 || minBalance == 0) {
                                        $("#minmum_balance").val(mnBlnc);
                                    } else {
                                        $("#minmum_balance").val(mnBlnc - minBalance);
                                    }
                                } else if (account == 'axis' && resp.statusCode === 1) {
                                    var mnBlnc = parseFloat(resp.resBody.availBalance) || 0;
                                    if (mnBlnc == 0 || minBalance == 0) {
                                        $("#minmum_balance").val(mnBlnc);
                                    } else {
                                        $("#minmum_balance").val(mnBlnc - minBalance);
                                    }
                                } else if (account == 'canara' && resp.statusCode === 200) {
                                    var mnBlnc = parseFloat(resp.balAvailable) || 0;
                                    if (mnBlnc == 0 || minBalance == 0) {
                                        $("#minmum_balance").val(mnBlnc);
                                    } else {
                                        var actualBalance = mnBlnc - minBalance;
                                        // console.log('Actual Balance: ', actualBalance);
                                        $("#minmum_balance").val(actualBalance);
                                    }
                                } else if (account == 'rbl' && resp.status == 'SUCCESS') {
                                    var mnBlnc = parseFloat(resp.amountValue) || 0;
                                    if (mnBlnc == 0 || minBalance == 0) {
                                        $("#minmum_balance").val(mnBlnc);
                                    } else {
                                        var actualBalance = mnBlnc - minBalance;
                                        // console.log('Actual Balance: ', actualBalance);
                                        $("#minmum_balance").val(actualBalance);
                                    }
                                } else if (account == 'bob') {
                                    $("#minmum_balance").val(minBalance);
                                } else {
                                    $("#minmum_balance").val(minBalance);
                                }

                                // MOVED HERE: Trigger button logic only AFTER the API responds and sets the value
                                toggleProceedButton();
                            },
                            error: function() {
                                console.log("Failed to fetch live balance from Bank API");
                                // Fallback to database minimum balance if API fails
                                $("#minmum_balance").val(minBalance);
                                toggleProceedButton();
                            }
                        });
                    } else {
                        $("#minmum_balance").val(minBalance);
                        toggleProceedButton();
                    }
                } else {
                    console.log("Status not 1 from patty_get_list.php");
                }
            },
            error: function() {
                console.log("Failed to fetch minimum balance from DB");
            }
        });
    }

    function max_min_amt() {
        var orgid = $("#orgnist").val();
        var bankid = $('#bankname').val();
        var debitacc = $('#debitaccount').val();
        var transfer_type = $("input[name='transfer_type']:checked").val();
        $.ajax({
            url: "patty_get_list.php",
            method: "POST",
            data: {
                orgid: orgid,
                bankid: bankid,
                debitacc: debitacc,
                transfer_type: transfer_type,
                type: 'min_max_amt'
            },
            dataType: "json",
            success: function(data) {
                $("#min_amt").val(data.min_amt);
                $("#max_amt").val(data.max_amt);
                // $('.select2').select2();

            }
        })
    }

    $(document).ready(function() {
        $('.tdsDetailsDiv').hide();
        // Basic initialization
        $('#tds_type_id').select2({
            width: '100%', // Ensures it fits perfectly inside the Bootstrap column
            // placeholder: "Select TDS Type",

            // IMPORTANT: If this is inside a modal, uncomment the line below and replace with your modal's ID
            dropdownParent: $('#paymentopenmodal')
        });
        max_min_amt();
        // toggleProceedButton();
        getMinimumBalance();
    });


    function toggleProceedButton() {
        // for canara bank single payment
        var canaraBankAccounts = [
            '120000122419',
            '120001274405',
            '125002084639'
        ];

        // 1. Get the employee IDs directly from PHP as a string
        var selectedEmployeeId = "<?= is_array($employeeIds) ? implode(',', $employeeIds) : trim($employeeIds); ?>";

        var selectedAccount = $.trim($('#debitaccount').val());
        var sessionEmployeeId = $.trim($('#session_employee_id').val());

        // 2. Hide both buttons initially
        $('#btn_normal_proceed').hide();
        $('#btn_canara_proceed').hide();

        // 3. Stop if we don't have the required data
        if (selectedAccount === '' || sessionEmployeeId === '') {
            return;
        }

        // 4. CHECK MINIMUM BALANCE & REQUEST AMOUNT
        var hasEnoughBalance = checkMinimumBalance();

        // If the balance check returned false, stop the function right here.
        if (!hasEnoughBalance) {
            return;
        }
        // ==========================================

        // 5. Split the string into an array and check for a match
        var employeeList = selectedEmployeeId
            .split(',')
            .map(function(id) {
                return $.trim(id);
            })
            .filter(function(id) {
                return id !== '';
            });

        var employeeMatched = employeeList.indexOf(sessionEmployeeId) !== -1;

        console.log('Employee List:', employeeList);
        console.log('Session Employee:', sessionEmployeeId);
        console.log('Employee Matched:', employeeMatched);

        // 6. Determine which button to show
        if (canaraBankAccounts.indexOf(selectedAccount) !== -1) {
            // It IS a Canara bank account
            if (employeeMatched) {
                $('#btn_canara_proceed').show();
                console.log('Canara button SHOW');
            } else {
                console.log('Canara button HIDE - Employee Not Matched');
            }
            return; // Stop here so normal proceed doesn't run
        }

        // It is NOT a Canara bank account
        if (employeeMatched) {
            $('#btn_normal_proceed').show();
            console.log('Normal Proceed SHOW');
        } else {
            console.log('Normal Proceed HIDE - Employee Not Matched');
        }
    }

    function buildPayload(mode) {
        var details = <?php echo json_encode($details); ?>;

        // Added in 12-11-2026 for TDS Calculation
        var tdsApplied = document.querySelector('input[name="is_tds_charged"]:checked').value;
        var tdsTypeId = $('#tds_type_id').val();
        var tdsPercentage = $('#tds_percentage').val();
        // How much deducted from request amount 
        var deductedTdsAmt = parseFloat($.trim($('#deducted_tds_amount').val())) || 0;
        var finalAmount = parseFloat($.trim($('#final_amount').val())) || 0;

        if (!details || typeof details !== 'object') {
            details = {};
        }

        details.orgId = $.trim($('#orgnist').val());
        details.debit_bankname = $.trim($('#bankname').val());
        details.debitaccount = $.trim($('#debitaccount').val());
        details.customerid = $.trim($('#customerid').val());
        details.benecode = $.trim($('#benecode').val());

        details.transfer_type = $("input[name='transfer_type']:checked").val() || '';
        details.min_amt = parseFloat($.trim($('#min_amt').val())) || 0;
        details.max_amt = parseFloat($.trim($('#max_amt').val())) || 0;
        details.remarks = $.trim($('#remarks').val());

        // Added in 12-11-2026 for TDS Calculation
        details.tdsApplied = tdsApplied;
        details.tdsTypeId = tdsTypeId;
        details.tdsPercentage = tdsPercentage;
        // How much deducted from request amount 
        details.deductedTdsAmt = deductedTdsAmt;
        details.finalAmount = finalAmount;

        return {
            orgId: details.orgId,
            debit_bankname: details.debit_bankname,
            debitaccount: details.debitaccount,
            customerid: details.customerid,
            tablename: $.trim($('#tablename').val()),
            modulename: $.trim($('#modulename').val()),
            total_toamount: (tdsApplied == 1) ? finalAmount : $.trim($('#toamount').val()),
            benecode: details.benecode,
            total_number: "1",
            mode: mode,
            details: details,
            remarks: details.remarks
        };
    }

    function runValidation() {
        var orgnist = $.trim($('#orgnist').val());
        var debit_bankname = $.trim($('#bankname').val());
        var debitaccount = $.trim($('#debitaccount').val());
        var amountVal = $.trim($('#toamount').val());
        var remarks = $.trim($('#remarks').val());
        var transferType = $("input[name='transfer_type']:checked").val();

        // Added in 12-11-2026 For TDS Calculation By Bibhu
        var isTdsCharged = $("input[name='is_tds_charged']:checked").val();

        if (isTdsCharged == 1) {
            var tds_type_id = $.trim($('#tds_type_id').val());
            var tds_percentage = $.trim($('#tds_percentage').val());
            var final_amount = $.trim($('#final_amount').val());

            if (tds_type_id === '') {
                showError('Please Select a TDS Type', '#select2-tds_type_id-container');
                return false;
            }
            if (tds_percentage === '') {
                showError('TDS Percentage is required', '#tds_percentage');
                return false;
            }

            if (final_amount === '') {
                showError('Final Amount is required after TDS deduction', '#final_amount');
                return false;
            }
        }

        if (orgnist === '') {
            showError('Please Select Organisation Name', '#orgnist');
            return false;
        }
        if (debit_bankname === '') {
            showError('Please Select Bank Name', '#bankname');
            return false;
        }
        if (debitaccount === '') {
            showError('Debit Account is Required', '#debitaccount');
            return false;
        }
        if (amountVal === '' || isNaN(parseFloat(amountVal))) {
            showError('Amount is blank or invalid.', '#toamount');
            return false;
        }

        var amount = parseFloat(amountVal);
        if (!transferType) {
            $(".error").html('Please Select Transfer Type').show().delay(5000).fadeOut();
            return false;
        }
        var minVal = $.trim($('#min_amt').val());
        var maxVal = $.trim($('#max_amt').val());
        if (minVal === '' || maxVal === '') {
            $(".error").html('Min/Max amount not loaded. Please select Transfer Type.').show().delay(5000).fadeOut();
            return false;
        }
        var min_amt = parseFloat(minVal);
        var max_amt = parseFloat(maxVal);
        if (isNaN(min_amt) || isNaN(max_amt)) {
            $(".error").html('Min/Max amount value is invalid.').show().delay(5000).fadeOut();
            return false;
        }
        if (amount < min_amt) {
            $(".error").html(transferType + ': ₹' + amount.toFixed(2) + ' is less than minimum ₹' + min_amt.toFixed(2)).show().delay(5000).fadeOut();
            return false;
        }
        if (amount > max_amt) {
            $(".error").html(transferType + ': ₹' + amount.toFixed(2) + ' exceeds maximum ₹' + max_amt.toFixed(2)).show().delay(5000).fadeOut();
            return false;
        }
        if (remarks === '') {
            showError('Remark Is Required', '#remarks');
            return false;
        }
        return true;
    }

    function showError(msg, selector) {
        $(".error").html(msg).show().delay(4000).fadeOut();
        if (selector) {
            $(selector).css("border", "1px solid #ec1313").focus();
            setTimeout(function() {
                $(selector).css("border", "");
            }, 4000);
        }
    }

    // ======= CANARA BANK PROCEED BUTTON =======
    $(document).off('click', '#btn_canara_proceed');

    $(document).on('click', '#btn_canara_proceed', function(e) {
        e.preventDefault();
        e.stopImmediatePropagation();

        if (!runValidation()) {
            return false;
        }

        //-----BUILD PAYLOAD
        var payload = buildPayload('online');
        console.log('CANARA PAYLOAD:', payload);
        //-----UPDATE STATUS
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/patty_cash/payment_online_submit.php",
            data: {
                action: 'update_status_details',
                pay_details: JSON.stringify(payload)
            },
            cache: false,
            dataType: 'json',
            beforeSend: function() {
                $('#btn_canara_proceed').prop('disabled', true).val('Processing...');
                showLoadingOverlay('Updating payment status...');
            },
            success: function(updateRes) {
                console.log('UPDATE STATUS RESPONSE:', updateRes);
                //---STATUS CHECK
                if (!updateRes || updateRes.result != '1') {
                    hideLoadingOverlay();
                    var msg = (updateRes && updateRes.message) ? updateRes.message : 'Status update failed.';
                    $(".error").html(msg).show().delay(4000).fadeOut();
                    $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                    reloadPendingTable();
                    return false;
                }
                //---INSERTED DETAILS
                var insertedDetails = updateRes.insertDetails || [];
                //---ENRICHED DETAILS
                var enrichedDetails = {
                    orgId: payload.orgId,
                    debit_bankname: payload.debit_bankname,
                    debitaccount: payload.debitaccount,
                    customerid: payload.customerid,
                    tablename: payload.tablename,
                    modulename: payload.modulename,
                    total_toamount: payload.total_toamount,
                    total_number: payload.total_number,
                    mode: payload.mode,
                    benecode: payload.benecode,
                    remarks: payload.remarks,
                    records_details: insertedDetails
                };
                //--- CANARA BANK API
                updateLoadingText('Connecting to Canara Bank...');
                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/canara/UAT/batch_transaction_api.php",
                    data: {
                        pay_details: JSON.stringify(enrichedDetails)
                    },
                    cache: false,
                    dataType: 'json',
                    success: function(batchData) {
                        console.log('CANARA API RESPONSE:', batchData);
                        //--- BANK RESPONSE CHECK
                        if (!batchData || batchData.result != '1') {
                            var bankMsg = (batchData && batchData.message) ? batchData.message : 'Payment unsuccessful.';
                            alert('Bank Error [' + ((batchData && batchData.ErrorCode) ? batchData.ErrorCode : 'N/A') + ']: ' + bankMsg);
                            hideLoadingOverlay();
                            $('#paymentopenmodal').modal('hide');
                            $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                            reloadPendingTable();
                            return false;
                        }

                        //---- PAYMENT CONFIRMATION DATA
                        var sendData = {
                            orgId: enrichedDetails.orgId,
                            debit_bankname: enrichedDetails.debit_bankname,
                            debitaccount: enrichedDetails.debitaccount,
                            customerid: enrichedDetails.customerid,
                            tablename: enrichedDetails.tablename,
                            modulename: enrichedDetails.modulename,
                            total_toamount: enrichedDetails.total_toamount,
                            total_number: enrichedDetails.total_number,
                            mode: enrichedDetails.mode,
                            remarks: enrichedDetails.remarks,
                            benecode: enrichedDetails.benecode,
                            insertedRecords: enrichedDetails.records_details,
                            BatchRequestID: batchData.BatchRequestID || '',
                            ExternalReferenceNo: batchData.ExternalReferenceNo || '',
                            TotalRecords: batchData.TotalRecords || '',
                            SumAmount: batchData.SumAmount || '',
                            txnList: batchData.txnList || []
                        };

                        $.ajax({
                            type: 'POST',
                            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/patty_cash/payment_confirmationdetails.php",
                            data: {
                                action: 'Batch_payment_onlineconfrmtn',
                                all_records: JSON.stringify(sendData)
                            },
                            cache: false,
                            success: function(html) {
                                console.log('CONFIRMATION RESPONSE:', html);
                                if (!html || $.trim(html) === '') {
                                    hideLoadingOverlay();
                                    alert('Confirmation page returned empty.');
                                    $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                                    reloadPendingTable();
                                    return false;
                                }
                                hideLoadingOverlay();
                                $('#paymentopenmodal').modal('hide');
                                $('#confirmationModal').modal('show');
                                $("#confirmationModal").find(".confirmationModal-body").empty().append(html);
                                $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                            },
                            error: function(xhr, status, err) {
                                hideLoadingOverlay();
                                alert('Confirmation page failed!\nStatus: ' + status + '\nError: ' + err);
                                console.log(xhr.responseText);
                                $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                                reloadPendingTable();
                            }
                        });
                    },
                    error: function(xhr, status, err) {
                        hideLoadingOverlay();
                        if (status === 'timeout') {
                            alert('Bank API Timeout! The bank server did not respond within 60 seconds.');
                        } else {
                            alert('Canara Bank API failed!\nStatus: ' + status + '\nError: ' + err + '\nResponse: ' + xhr.responseText);
                        }
                        $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                        reloadPendingTable();
                    }
                });
            },
            error: function(xhr, status, err) {
                hideLoadingOverlay();
                alert('Update Status failed!\nStatus: ' + status + '\nError: ' + err + '\nResponse: ' + xhr.responseText);
                $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                reloadPendingTable();
            }
        });

        return false;
    });
    // end 

    // Loading Overlay Helper Functions
    function showLoadingOverlay(msg) {
        if ($('#canara-loading-overlay').length === 0) {
            $('body').append(`
                <div id="canara-loading-overlay" style="
                    position:fixed; top:0; left:0; width:100%; height:100%;
                    background:rgba(0,0,0,0.55); z-index:99999;
                    display:flex; flex-direction:column;
                    align-items:center; justify-content:center;">
                    <div style="
                        background:#fff; border-radius:10px;
                        padding:36px 48px; text-align:center;
                        box-shadow:0 4px 24px rgba(0,0,0,0.18); min-width:280px;">
                        <div id="canara-spinner" style="
                            width:48px; height:48px; margin:0 auto 18px;
                            border:5px solid #e0e0e0;
                            border-top:5px solid #1a6fc4;
                            border-radius:50%;
                            animation:canara-spin 0.9s linear infinite;">
                        </div>
                        <div id="canara-loading-text" style="
                            font-size:15px; color:#333;
                            font-weight:600; margin-bottom:8px;">
                            ${msg}
                        </div>
                        <div style="font-size:12px; color:#888; margin-top:4px;">
                            Please do not close or refresh this page
                        </div>
                    </div>
                </div>
                <style>
                    @keyframes canara-spin {
                        0%   { transform: rotate(0deg);   }
                        100% { transform: rotate(360deg); }
                    }
                </style>
            `);
        } else {
            $('#canara-loading-text').text(msg);
            $('#canara-loading-overlay').show();
        }
    }

    function updateLoadingText(msg) {
        $('#canara-loading-text').text(msg);
    }

    function hideLoadingOverlay() {
        $('#canara-loading-overlay').hide();
    }

    function reloadPendingTable() {
        window.addEventListener('load', function() {
            // reload pending table here
        });
    }
</script>