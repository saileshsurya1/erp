<?php
require_once('../../../config.php');
include('payfunction.php');
error_reporting(E_ALL);
ini_set('display_errors', 0);
if (session_id() == "") {
    session_start();
}

global $con;

$sessionEmployeeId = isset($_SESSION['ERP_SESS_ID'])
    ? trim($_SESSION['ERP_SESS_ID'])
    : '';
if (isset($_POST['pay_details'])) {

    $payload = json_decode($_POST['pay_details'], true);

    // individual fields details
    $orgId = $payload['orgId'] ?? null;
    $tablename = $payload['tablename'] ?? null;
    $modulename = $payload['modulename'] ?? null;
    $mode = $payload['mode'] ?? null;

    // The array of payment details
    $details = $payload['details'] ?? [];
?>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-sm-12">
            <div class="panel panel-default">
                <div class="error text-center" style="color:red;font-size: 12px; font-weight: bold; padding-top: 5px;"></div>
                <div class="panel-heading">
                    <h5 class="fw-bolder m-0 text-center">Payment Modal</h5>
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">

                    <!-- Hidden field to ensure JS can find the session employee ID if you use it for Canara logic -->
                    <input type="hidden" id="session_employee_id" value="<?= htmlspecialchars($sessionEmployeeId); ?>">

                    <div class="form-group">
                        <label class="col-lg-4 mt-1">From Organisation </label>
                        <div class="col-lg-8 mb-1">
                            <input value="<?php echo $tablename ?>" id="tablename" name="tablename" type="hidden">
                            <input value="<?php echo $modulename ?>" id="modulename" name="modulename" type="hidden">
                            <select name="orgnist" id="orgnist" class="form-control select2" onchange="banklist()">
                                <?php
                                $sqlforg = mysqli_query($con, "SELECT DISTINCT b.id as orgid, b.organisation FROM `fin_dyanamic_maping` a LEFT JOIN prj_organisation b ON (a.type_name = b.id) AND a.type_name='$orgId' ");
                                while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                    echo "<option value='" . $fthorg->orgid . "' selected>" . $fthorg->organisation . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-lg-4 mt-1">From Bank</label>
                        <div class="col-lg-8 mb-1">
                            <select name="bankname" id="bankname" class="form-control select2" onchange="getDemantAcNo()">
                                <option value="">---Select Bank Name</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group" id="debitdetails">
                        <label class="col-lg-4 mt-1">Demant Account </label>
                        <div class="col-lg-8 mb-1" id="debitaccountdiv">
                            <select name="debitaccount" id="debitaccount" class="form-control select2">
                                <option value="">---Select Demant Account</option>
                            </select>
                            <input class="form-control" value="" id="customerid" type="hidden">
                        </div>
                        <input type="hidden" name="minmum_balance" id="minmum_balance" value="" class="form-control" readonly>
                    </div>

                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <h5>Transform Type</h5>
                        <div class="col-xs-3">
                            <input type="radio" name="transfer_type" value="NEFT" checked="">NEFT
                        </div>
                        <div class="col-xs-3">
                            <input type="radio" name="transfer_type" value="IFTO">IFT
                        </div>
                        <div class="col-xs-3">
                            <input type="radio" name="transfer_type" value="IMPS">IMPS
                        </div>
                        <div class="col-xs-3">
                            <input type="radio" name="transfer_type" value="RTGS">RTGS
                        </div>
                    </div><br />

                    <div class="col-xs-6">
                        <h5>Minimum Amount</h5>
                        <input class="form-control" id="min_amt" readonly>
                    </div>
                    <div class="col-xs-6">
                        <h5>Maximum Amount</h5>
                        <input class="form-control" id="max_amt" readonly>
                    </div>

                    <div class="clearfix"></div>
                    <h5 class="m-1"><b style="color: #2bc59b;">Details</b></h5>
                    <div class="table-responsive1">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sl. No.</th>
                                    <th>To</th>
                                    <th>Amount</th>
                                    <th>Account Number</th>
                                    <th>IFSC/SWIFT Code</th>
                                    <th>Bank Name</th>
                                    <th>Branch Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                $y = 1;
                                foreach ($details as $payment) {
                                    $paymentid      = $payment['main_reqId'];
                                    $emp_id         = $payment['emp_id'];
                                    $emp_fullname   = $payment['emp_fullname'];
                                    $net_pay        = $payment['net_pay'];
                                    $account_number = $payment['account_number'];
                                    $bank_name      = $payment['bank_name'];
                                    $ifsc           = $payment['ifsc'];
                                    $branch_name    = $payment['branch_name'];
                                ?>
                                    <tr style="text-align: center;">
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $emp_fullname; ?></td>
                                        <td>
                                            <?php echo $net_pay; ?>
                                            <input type="hidden" name="net_pay" id="net_pay<?php echo $y++; ?>" value="<?php echo $net_pay; ?>">
                                        </td>
                                        <td><?php echo $account_number; ?></td>
                                        <td><?php echo $ifsc; ?></td>
                                        <td><?php echo $bank_name; ?></td>
                                        <td><?php echo $branch_name; ?></td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="col-xs-12">
                        <h5>Remark</h5>
                        <textarea class="form-control mb-2" id="remarks"></textarea>
                    </div>

                    <div class="col-xs-6 mt-2">
                        <!-- Standard Proceed -->
                        <input type="button" value="Proceed" id="btn_normal_proceed" class="form-control btn btn-sm btn-success proceedModal" style="display:none;">
                        <!-- Canara Proceed -->
                        <input type="button" value="Proceed Canara Bank" id="btn_canara_proceed" class="form-control btn btn-sm btn-primary" style="display:none;">
                        <!-- Indusind Proceed -->
                        <input type="button" value="Proceed Indusind Bank" id="btn_indus_proceed" class="form-control btn btn-sm btn-primary" style="display:none;">

                        <!-- ANY OTHER BUTTON WILL GO THERE -->
                        <!-- end -->
                    </div>
                    <div class="col-xs-6 mt-2">
                        <input type="submit" name="cancel" value="Cancel" class="form-control btn btn-sm btn-warning" data-dismiss="modal">
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
}
?>

<script type="text/javascript">
    // ============================================================
    // Helper Functions
    // ============================================================
    function getTotalAmount() {
        var total = 0;
        $('input[name="net_pay"]').each(function() {
            total += parseFloat($(this).val()) || 0;
        });
        return total;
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

    // ============================================================
    // Init & Listeners
    // ============================================================
    $(document).ready(function() {
        $('.select2').select2();
        banklist();

        $('#bankname').on('change', function() {
            // getMinimumBalance();
        });
    });

    $(document).on('change', '#debitaccount', function() {
        $("#minmum_balance").val('');
        max_min_amt();
        toggleProceedButton();
        getMinimumBalance();
    });


    $(document).on('change', 'input[name="transfer_type"]', function() {
        var orgid = $.trim($("#orgnist").val());
        var bankid = $.trim($('#bankname').val());
        var debitacc = $.trim($('#debitaccount').val());

        if (orgid === '') {
            showError("Please select Organisation first!", "#orgnist");
            $('#orgnist').select2('open'); // Opens the select2 dropdown automatically
            return;
        }

        if (bankid === '') {
            showError("Please select Bank first!", "#bankname");
            $('#bankname').select2('open');
            return;
        }

        if (debitacc === '') {
            showError("Please select Debit Account first!", "#debitaccount");
            $('#debitaccount').select2('open');
            return;
        }

        max_min_amt();
        toggleProceedButton();
    });
    // ============================================================
    // Core AJAX Fetching
    // ============================================================
    function banklist() {
        $("#minmum_balance").val('');
        var orgid = $("#orgnist").val();

        if (!orgid) return;

        $.ajax({
            url: "ajax_get_list.php",
            method: "POST",
            data: {
                data: orgid,
                type: 'listing'
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                $('#bankname').html(obj['pgHtml']);
                $('.select2').select2();
            }
        });
    }

    function getDemantAcNo() {
        $("#minmum_balance").val('');
        var bankid = $('#bankname').val();
        window.debitEmployeeIds = {};

        $('.proceedModal').hide();
        $('#btn_canara_proceed').hide();
        $('#btn_indus_proceed').hide();

        if (bankid === '') {
            $('#debitaccountdiv').html('<select name="debitaccount" id="debitaccount" class="form-control select2"><option value="">--- Select Demant Account ---</option></select>');
            $('.select2').select2();
            return;
        }

        $.ajax({
            url: "ajax_get_list.php",
            method: "POST",
            data: {
                data: bankid,
                type: 'acno'
            },
            dataType: 'json',
            success: function(data) {
                if (!data || data.result != '1') {
                    $('.proceedModal').hide();
                    $('#btn_canara_proceed').hide();
                    $('#btn_indus_proceed').hide();
                    return;
                }
                window.debitEmployeeIds = data.employeeIds || {};
                $('#debitaccountdiv').html(data.pgHtml);
                $('.select2').select2();
                toggleProceedButton();
            },
            error: function() {
                window.debitEmployeeIds = {};
                $('.proceedModal').hide();
                $('#btn_canara_proceed').hide();
                $('#btn_indus_proceed').hide();
            }
        });
    }

    function max_min_amt() {
        var orgid = $("#orgnist").val();
        var bankid = $('#bankname').val();
        var debitacc = $('#debitaccount').val();
        var transfer_type = $("input[name='transfer_type']:checked").val();

        if (orgid === '' || bankid === '' || debitacc === '') return;

        $.ajax({
            url: "ajax_get_list.php",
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
            }
        });
    }

    function getMinimumBalance() {
        var bankid = $('#bankname').val();
        if (bankid === '') {
            $("#minmum_balance").val('');
            toggleProceedButton();
            return;
        }

        $.ajax({
            url: "ajax_get_list.php",
            method: "POST",
            data: {
                bankid: bankid,
                type: 'minimum_balance'
            },
            dataType: "json",
            success: function(data) {
                if (data.status == 1) {
                    var apiUrl, account;
                    var minBalance = parseFloat(data.min_balance) || 0;
                    var acNo = $('#debitaccount').val();

                    if (acNo == '259692205054' || acNo == '650014140074' || acNo == '650014137098') {
                        apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/Api/getbalance.php";
                        account = 'indus';
                    } else if (acNo == '920030057733759') {
                        apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/axisbank/get_balance.php";
                        account = 'axis';
                    } else if (acNo == '61500200000013' || acNo == '61500500000028') {
                        apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/bobbank/";
                        account = 'bob';
                    } else if (acNo == '120000122419' || acNo == '120001274405' || acNo == '125002084639') {
                        apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/canara/UAT/get_balance.php";
                        account = 'canara';
                    }

                    // Other banks can be added here with their respective API URLs and account Identifiers.

                    if (apiUrl) {
                        $.ajax({
                            url: apiUrl,
                            method: 'POST',
                            dataType: 'json',
                            data: {
                                account_no: acNo
                            },
                            success: function(resp) {
                                // console.log('MINIMUM BALANCE RESP: ', resp);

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
                                } else if (account == 'bob') {
                                    $("#minmum_balance").val(minBalance);
                                } else {
                                    $("#minmum_balance").val(minBalance);
                                }

                                toggleProceedButton();
                            },
                            error: function() {
                                // $("#minmum_balance").val('70000'); // For testing purposes, during error response, we can set default value to handle the UI flow.
                                $("#minmum_balance").val(minBalance);
                                toggleProceedButton();
                            }
                        });
                    } else {
                        $("#minmum_balance").val(minBalance);
                        toggleProceedButton();
                    }
                }
            }
        });
    }

    function checkMinimumBalance() {
        var minBalanceStr = $('#minmum_balance').val();
        if (minBalanceStr === '') return false;

        var minBalance = parseFloat(minBalanceStr) || 0;
        var reqAmnt = getTotalAmount();

        if (reqAmnt > 0) {
            if (minBalance <= 0) {
                $(".error").html('Insufficient Balance to Pay').show().delay(4000).fadeOut();
                return false;
            } else if (reqAmnt > minBalance) {
                var needBalance = reqAmnt - minBalance;
                $(".error").html('Need ₹' + needBalance.toFixed(2) + ' more Balance to Pay').show().delay(4000).fadeOut();
                return false;
            }
        }
        return true;
    }

    function toggleProceedButton() {
        console.log('--- toggleProceedButton START ---');

        var canaraBankAccounts = ['120000122419', '120001274405', '125002084639'];
        var indusBankAccounts = ['259692205054', '650014140074', '650014137098'];

        var selectedAccount = $.trim($('#debitaccount').val());
        var sessionEmployeeId = $.trim($('#session_employee_id').val());

        console.log('Selected Account:', selectedAccount);
        console.log('Session Employee ID:', sessionEmployeeId);

        var selectedEmployeeId = '';
        if (typeof window.debitEmployeeIds !== 'undefined' && window.debitEmployeeIds[selectedAccount]) {
            selectedEmployeeId = $.trim(window.debitEmployeeIds[selectedAccount]);
        }
        console.log('Authorized Employees for this Account:', selectedEmployeeId);

        // Hide both initially
        $('.proceedModal').hide();
        $('#btn_canara_proceed').hide();
        $('#btn_indus_proceed').hide();

        if (selectedAccount === '') {
            console.log('STOPPING: No account selected.');
            return;
        }

        if (sessionEmployeeId === '') {
            console.log('STOPPING: session_employee_id is empty! The hidden input has no value.');
            return; // Added this safety check
        }

        // Verify balance 
        if (!checkMinimumBalance()) {
            console.log('STOPPING: checkMinimumBalance() returned false.');
            return;
        }

        var employeeList = selectedEmployeeId.split(',').map(function(id) {
            return $.trim(id);
        }).filter(function(id) {
            return id !== '';
        });

        var employeeMatched = employeeList.indexOf(sessionEmployeeId) !== -1;
        console.log('Parsed Employee List Array:', employeeList);
        console.log('Is Session ID in the Array? (employeeMatched):', employeeMatched);

        if (canaraBankAccounts.indexOf(selectedAccount) !== -1) {
            console.log('Bank Type: CANARA');
            if (employeeMatched) {
                console.log('ACTION: Showing Canara Button');
                $('#btn_canara_proceed').show();
            } else {
                console.log('ACTION: Canara button stays hidden (Employee ID did not match).');
            }
            return;
        }

        // Will be used in future if Indusind bank has separete button logic. For now, it will fall back to the normal proceed button.

        // if (indusBankAccounts.indexOf(selectedAccount) !== -1) {
        //     console.log('Bank Type: indus');
        //     if (employeeMatched) {
        //         console.log('ACTION: Showing indus Button');
        //         $('#btn_indus_proceed').show();
        //     } else {
        //         console.log('ACTION: indus button stays hidden (Employee ID did not match).');
        //     }
        //     return;
        // }

        console.log('Bank Type: NORMAL');
        if (employeeMatched) {
            console.log('ACTION: Showing Normal Button');
            $('.proceedModal').show();
        } else {
            console.log('ACTION: Normal button stays hidden (Employee ID did not match).');
        }
    }

    // ============================================================
    // Submit Logic & Validation
    // ============================================================
    function buildPayload(mode) {
        var detailsArray = <?php echo json_encode($details); ?>;
        var totalAmount = getTotalAmount();
        console.log('TOTAL AMOUNT FOR PAYLOAD: ', totalAmount);

        return {
            orgId: $.trim($('#orgnist').val()),
            debit_bankname: $.trim($('#bankname').val()),
            debitaccount: $.trim($('#debitaccount').val()),
            customerid: $.trim($('#customerid').val()),
            tablename: $.trim($('#tablename').val()),
            modulename: $.trim($('#modulename').val()),
            requestamount: totalAmount,
            total_toamount: totalAmount,
            transfer_type: $("input[name='transfer_type']:checked").val() || '',
            min_amt: parseFloat($.trim($('#min_amt').val())) || 0,
            max_amt: parseFloat($.trim($('#max_amt').val())) || 0,
            remarks: $.trim($('#remarks').val()),
            benecode: "",
            total_number: detailsArray.length,
            mode: mode,
            details: detailsArray
        };
    }

    function runValidation() {
        var orgnist = $.trim($('#orgnist').val());
        var debit_bankname = $.trim($('#bankname').val());
        var debitaccount = $.trim($('#debitaccount').val());
        var remarks = $.trim($('#remarks').val());
        var transferType = $("input[name='transfer_type']:checked").val();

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
        if (!transferType) {
            showError('Please Select Transfer Type', false);
            return false;
        }

        var minVal = $.trim($('#min_amt').val());
        var maxVal = $.trim($('#max_amt').val());
        if (minVal === '' || maxVal === '') {
            showError('Min/Max amount not loaded. Please select Transfer Type.', false);
            return false;
        }

        var min_amt = parseFloat(minVal);
        var max_amt = parseFloat(maxVal);
        if (isNaN(min_amt) || isNaN(max_amt)) {
            showError('Min/Max amount value is invalid.', false);
            return false;
        }

        var outOfRange = false;
        $('input[name="net_pay"]').each(function() {
            var amt = parseFloat($(this).val());
            if (amt < min_amt || amt > max_amt) {
                outOfRange = true;
                return false;
            }
        });

        if (outOfRange) {
            showError('Some Amounts are not within the allowed range (₹' + min_amt + ' - ₹' + max_amt + ')', false);
            return false;
        }

        if (remarks === '') {
            showError('Remark Is Required', '#remarks');
            return false;
        }

        return true;
    }

    // --- 1. NORMAL PROCEED BUTTON ---
    $(".proceedModal").click(function() {
        if (!runValidation()) return false;

        var payload = buildPayload("online");

        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/payment_online_submit.php",
            data: {
                action: 'payment_onlineSubmit',
                pay_details: JSON.stringify(payload)
            },
            cache: false,
            beforeSend: function() {
                $(".proceedModal").prop("disabled", true).val("Proceeding...");
                $('.loader').show();
            },
            success: function(response) {
                var data = jQuery.parseJSON(response);
                if (data['result'] == '1') {
                    var insertedRecords = data['inserted_records'];

                    var sendData = {
                        orgId: payload.orgId,
                        debit_bankname: payload.debit_bankname,
                        debitaccount: payload.debitaccount,
                        customerid: payload.customerid,
                        transfer_type: payload.transfer_type,
                        tablename: payload.tablename,
                        modulename: payload.modulename,
                        requestamount: payload.requestamount,
                        total_number: payload.total_number,
                        mode: "online",
                        remarks: payload.remarks,
                        min_amt: payload.min_amt,
                        max_amt: payload.max_amt,
                        insertedRecords: insertedRecords
                    };

                    $.ajax({
                        type: 'POST',
                        url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/payment_confirmationdetails.php",
                        data: {
                            action: 'payment_onlineconfrmtn',
                            all_records: JSON.stringify(sendData)
                        },
                        cache: false,
                        success: function(html) {
                            $('#paymentopenmodal').modal('hide');
                            $('#confirmationModal').modal('show');
                            $("#confirmationModal").find(".confirmationModal-body").empty().append(html);
                        },
                    });
                } else if (data['result'] == '2') {
                    showError((data && data['message']) ? data['message'] : 'Status update failed.', false);
                    // $('#paymentopenmodal').modal('hide');
                    // alert('Please Try Again ! Payment is Unsuccessful');
                }
            },
            complete: function() {
                $(".proceedModal").prop("disabled", false).val("Proceed");
                $('.loader').hide();
            }
        });
    });

    // --- 2. CANARA BANK PROCEED BUTTON ---
    $(document).off('click', '#btn_canara_proceed');
    $(document).on('click', '#btn_canara_proceed', function(e) {
        e.preventDefault();
        e.stopImmediatePropagation();

        if (!runValidation()) return false;
        var payload = buildPayload('online');

        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/expense_btch_paymnt/payment_online_submit.php",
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
                console.log('Updated Response for batch payment: ', updateRes);

                if (!updateRes || updateRes.result != '1') {
                    hideLoadingOverlay();
                    showError((updateRes && updateRes.message) ? updateRes.message : 'Status update failed.', false);
                    $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                    return false;
                }

                var insertedDetails = updateRes.insertDetails || [];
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

                updateLoadingText('Connecting to Canara Bank...');

                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/canara/UAT/batch_transaction_api.php", // Production will use for the live environment instead of UAT
                    data: {
                        pay_details: JSON.stringify(enrichedDetails)
                    },
                    cache: false,
                    dataType: 'json',
                    success: function(batchData) {
                        if (!batchData || batchData.result != '1') {
                            var bankMsg = (batchData && batchData.message) ? batchData.message : 'Payment unsuccessful.';
                            alert('Bank Error [' + ((batchData && batchData.ErrorCode) ? batchData.ErrorCode : 'N/A') + ']: ' + bankMsg);
                            hideLoadingOverlay();
                            $('#paymentopenmodal').modal('hide');
                            $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                            return false;
                        }

                        var sendData = Object.assign({}, enrichedDetails, {
                            insertedRecords: enrichedDetails.records_details,
                            BatchRequestID: batchData.BatchRequestID || '',
                            ExternalReferenceNo: batchData.ExternalReferenceNo || '',
                            TotalRecords: batchData.TotalRecords || '',
                            SumAmount: batchData.SumAmount || '',
                            txnList: batchData.txnList || []
                        });

                        $.ajax({
                            type: 'POST',
                            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/payment_confirmationdetails.php",
                            data: {
                                action: 'Batch_payment_onlineconfrmtn',
                                all_records: JSON.stringify(sendData)
                            },
                            cache: false,
                            success: function(html) {
                                if (!html || $.trim(html) === '') {
                                    hideLoadingOverlay();
                                    alert('Confirmation page returned empty.');
                                    $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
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
                                $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                            }
                        });
                    },
                    error: function(xhr, status, err) {
                        hideLoadingOverlay();
                        alert((status === 'timeout') ? 'Bank API Timeout!' : 'Canara Bank API failed!\nStatus: ' + status + '\nError: ' + err);
                        $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                    }
                });
            },
            error: function(xhr, status, err) {
                hideLoadingOverlay();
                alert('Update Status failed!\nStatus: ' + status + '\nError: ' + err);
                $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
            }
        });
        return false;
    });

    // ============================================================
    // Loading Overlay Helpers
    // ============================================================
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
                            border:5px solid #e0e0e0; border-top:5px solid #1a6fc4;
                            border-radius:50%; animation:canara-spin 0.9s linear infinite;">
                        </div>
                        <div id="canara-loading-text" style="
                            font-size:15px; color:#333; font-weight:600; margin-bottom:8px;">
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
</script>