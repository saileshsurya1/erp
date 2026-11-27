<?php 
    require_once('../../../../config.php');
    include('../payfunction.php');
    
    if (isset($_POST['pay_details'])) {

        $payload = json_decode($_POST['pay_details'], true); 

        // individual fields details
        $orgId      = $payload['orgId'] ?? null;
        $tablename  = $payload['tablename'] ?? null;
        $modulename = $payload['modulename'] ?? null;
        $mode       = $payload['mode'] ?? null; 

        // The array of payment details
        $details = $payload['details'] ?? [];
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
                    <div class="panel-body" id="modal_body_errorshow">
                        <div class="form-group">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <input value="<?php echo $tablename ?>" id="tablename" name="tablename" type="hidden">
                                <input value="<?php echo $modulename ?>" id="modulename" name="modulename" type="hidden">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="enteredby">From Organisation <span class="field_mandatory">*</span></label>
                                        <select name="orgnist" id="orgnist" class="form-control select2" onchange="banklist()">
                                            <!-- <option value="">---Select---</option> -->
                                            <?php
                                            $sqlforg = mysqli_query($con, "SELECT DISTINCT b.id as orgid, b.organisation FROM `fin_dyanamic_maping` a LEFT JOIN prj_organisation b ON (a.type_name = b.id) AND a.type_name='$orgId' ");
                                            while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                echo "<option value='" . $fthorg->orgid . "' selected>" . $fthorg->organisation . "</option>";
                                            }
                                            ?>
                                        </select>          
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="org">From Bank <span class="field_mandatory">*</span></label>
                                            <select name="debit_bankname" id="debit_bankname" class="form-control select2" onchange="getDemantAcNo()">
                                                <option value="">---Select Bank Name</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="org">Demant Account <span class="field_mandatory">*</span></label>
                                            <select name="debitaccount" id="debitaccount" class="form-control select2">
                                                <option value="">---Select Demant Account</option>
                                            </select>
                                            <input class="form-control" value="" id="customerid" type="hidden">
                                        </div>
                                    </div>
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
                                        <th>Transform Type</th>
                                        <th>Minimum Amount</th>
                                        <th>Maximum Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i    = 1;
                                    $count= 1;
                                    $total_number = 0;
                                    $total_toamount = 0.00;
                                    foreach ($details as $payment) {
                                        $rowIndex       = $i;
                                        //---for expense row id, for finanace req id
                                        $paymentid      = $payment['main_reqId']; //--id of this table hr_employee_salary_report

                                        $emp_id         = $payment['emp_id'];
                                        $benecode       = $payment['benecode'];
                                        $benifisryNm    = $payment['benifisryNm'];
                                        $toamount       = $payment['requestamount'];
                                        $toaccnumber    = $payment['account_number'];
                                        $tobank_name    = $payment['bank_name'];
                                        $toifsc         = $payment['ifsc'];
                                        $tobranch_name  = $payment['branch_name'];
                                        $subtype        = $payment['subtype'];
                                        ?>
                                        <tr style="text-align: center;" data-row="<?php echo $rowIndex; ?>">
                                            <td><?php echo $rowIndex; ?></td>
                                            <td><?php echo $benifisryNm; ?></td>
                                            <td>
                                                <?php echo $toamount; ?>
                                                <input type="hidden" name="toamount[]" class="toamount" data-row="<?php echo $rowIndex; ?>" value="<?php echo $toamount; ?>">
                                            </td>
                                            <td><?php echo $toaccnumber; ?></td>
                                            <td><?php echo $toifsc; ?></td>
                                            <td>
                                                <div class="transfer-btn-group">
                                                    <input type="radio" name="transfer_type_<?php echo $rowIndex; ?>" 
                                                        id="neft_<?php echo $rowIndex; ?>" value="NEFT" checked
                                                        onchange="fetchMinMax(<?php echo $rowIndex; ?>)">
                                                    <label for="neft_<?php echo $rowIndex; ?>">NEFT</label>

                                                    <input type="radio" name="transfer_type_<?php echo $rowIndex; ?>" 
                                                        id="ift_<?php echo $rowIndex; ?>" value="IFT"
                                                        onchange="fetchMinMax(<?php echo $rowIndex; ?>)">
                                                    <label for="ift_<?php echo $rowIndex; ?>">IFT</label>

                                                    <input type="radio" name="transfer_type_<?php echo $rowIndex; ?>" 
                                                        id="imps_<?php echo $rowIndex; ?>" value="IMPS"
                                                        onchange="fetchMinMax(<?php echo $rowIndex; ?>)">
                                                    <label for="imps_<?php echo $rowIndex; ?>">IMPS</label>

                                                    <input type="radio" name="transfer_type_<?php echo $rowIndex; ?>" 
                                                        id="rtgs_<?php echo $rowIndex; ?>" value="RTGS"
                                                        onchange="fetchMinMax(<?php echo $rowIndex; ?>)">
                                                    <label for="rtgs_<?php echo $rowIndex; ?>">RTGS</label>
                                                </div>
                                            </td>
                                            <!-- <td>
                                                <div style="display:flex; gap:8px; justify-content:center; flex-wrap:wrap;">
                                                    <label><input type="radio" name="transfer_type_<?php echo $rowIndex; ?>" value="NEFT" checked
                                                        onchange="fetchMinMax(<?php echo $rowIndex; ?>)"> NEFT</label>
                                                    <label><input type="radio" name="transfer_type_<?php echo $rowIndex; ?>" value="IFTO"
                                                        onchange="fetchMinMax(<?php echo $rowIndex; ?>)"> IFT</label>
                                                    <label><input type="radio" name="transfer_type_<?php echo $rowIndex; ?>" value="IMPS"
                                                        onchange="fetchMinMax(<?php echo $rowIndex; ?>)"> IMPS</label>
                                                    <label><input type="radio" name="transfer_type_<?php echo $rowIndex; ?>" value="RTGS"
                                                        onchange="fetchMinMax(<?php echo $rowIndex; ?>)"> RTGS</label>
                                                </div>
                                            </td> -->
                                            <td>
                                                <input class="form-control min_amt" id="min_amt_<?php echo $rowIndex; ?>" data-row="<?php echo $rowIndex; ?>" readonly>
                                            </td>
                                            <td>
                                                <input class="form-control max_amt" id="max_amt_<?php echo $rowIndex; ?>" data-row="<?php echo $rowIndex; ?>" readonly>
                                            </td>
                                        </tr>
                                        <?php
                                        $i++;
                                        $total_number     =$count++; 
                                        $total_toamount += $toamount;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-xs-12">
                            <h5>Remark</h5>
                            <input type="hidden" class="form-control" id="total_toamount" value="<?php echo number_format($total_toamount, 2, '.', ''); ?>" readonly>
                            <input type="hidden" class="form-control" id="total_number" value="<?php echo $total_number; ?>" readonly>
                            <textarea class="form-control mb-2" id="remarks"></textarea>
                        </div>
                        <div class="col-xs-6">
                            <!-- <input type="button" value="proceed" class="form-control btn btn-sm btn-success proceedModal"> -->
                            <input type="button" value="Proceed" id="btn_normal_proceed" class="form-control btn btn-sm btn-success proceedModal">
                            <input type="button" value="Proceed Canara Bank" id="btn_canara_proceed" class="form-control btn btn-sm btn-primary proceedModal" style="display:none;">
                        </div>
                        <div class="col-xs-6">
                            <input type="submit" name="cancel" value="Cancel" class="form-control btn btn-sm btn-warning" data-dismiss="modal">
                        </div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>
            <!-- <div class="col-lg-1 col-md-1 col-sm-1"></div> -->
        </div>
        <?php
    }
    ?>
    <script>
        var canaraBankAccounts = ['22332431232', '7413761290'];
        function toggleProceedButton() {
            var selectedAccount = $.trim($('#debitaccount option:selected').val());

            if (!selectedAccount || selectedAccount == '') {
                $('#btn_normal_proceed').hide();
                $('#btn_canara_proceed').hide();
                return;
            }

            if (canaraBankAccounts.indexOf(selectedAccount) !== -1) {
                $('#btn_normal_proceed').hide();
                $('#btn_canara_proceed').show();
            } else {
                $('#btn_canara_proceed').hide();
                $('#btn_normal_proceed').show();
            }
        }
    </script>
    <script type="text/javascript">

        // ======= Fetch min/max per row when transfer type changes
        function fetchMinMax(rowIndex) {
            var orgid         = $("#orgnist").val();
            var bankid        = $('#debit_bankname').val();
            var debitacc      = $('#debitaccount').val();
            var transfer_type = $("input[name='transfer_type_" + rowIndex + "']:checked").val();

            // --- Don't fetch if bank or account not selected yet
            if (!bankid || !debitacc) {
                // Reset radio back to NEFT
                $("input[name='transfer_type_" + rowIndex + "'][value='NEFT']").prop('checked', true);
                return;
            }

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/ajax_get_list.php",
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
                    if (data && data.min_amt !== undefined && data.max_amt !== undefined) {
                        $("#min_amt_" + rowIndex).val(data.min_amt);
                        $("#max_amt_" + rowIndex).val(data.max_amt);
                    } else {
                        $("#min_amt_" + rowIndex).val('');
                        $("#max_amt_" + rowIndex).val('');
                    }
                },
                error: function() {
                    $("#min_amt_" + rowIndex).val('');
                    $("#max_amt_" + rowIndex).val('');
                }
            });
        }

        // --- When debit account changes, refresh ALL rows min/max
        $(document).on('change', '#debitaccount', function() {
            $('tr[data-row]').each(function() {
                var rowIndex = $(this).data('row');
                fetchMinMax(rowIndex);
            });

            toggleProceedButton();
        });
        ///////////////////////////////////////////////////////////////////////////////
        // ======= COMMON VALIDATION FUNCTION =======
        function runValidation() {
            var orgnist        = $('#orgnist').val();
            var debit_bankname = $('#debit_bankname').val();
            var debitaccount   = $('#debitaccount').val();
            var remarks        = $.trim($('#remarks').val());

            if (orgnist == '') {
                showError('Please Select Organisation Name', '#orgnist');
                return false;
            }
            if (debit_bankname == '') {
                showError('Please Select Bank Name', '#debit_bankname');
                return false;
            }
            if ($.trim(debitaccount) == '') {
                showError('Debit Account is Required', '#debitaccount');
                return false;
            }
            if (remarks == '') {
                showError('Remark Is Required', '#remarks');
                return false;
            }

            var validationPassed = true;
            var errorMsg         = '';

            $('tr[data-row]').each(function() {
                var rowIndex = $(this).data('row');
                var amtVal   = $.trim($(this).find('.toamount').val());
                var transfer = $("input[name='transfer_type_" + rowIndex + "']:checked").val();

                if (amtVal === '' || isNaN(parseFloat(amtVal))) {
                    errorMsg         = 'Row ' + rowIndex + ': Amount is blank or invalid.';
                    validationPassed = false;
                    return false;
                }

                var amt    = parseFloat(amtVal);
                // --- Min/Max empty check (not loaded yet)
                var minVal = $.trim($("#min_amt_" + rowIndex).val());
                var maxVal = $.trim($("#max_amt_" + rowIndex).val());

                if (minVal === '' || maxVal === '') {
                    errorMsg         = 'Row ' + rowIndex + ': Min/Max not loaded. Please choose Transfer Type first.';
                    validationPassed = false;
                    return false;
                }

                var min_amt = parseFloat(minVal);
                var max_amt = parseFloat(maxVal);
                // --- NaN safety check
                if (isNaN(min_amt) || isNaN(max_amt)) {
                    errorMsg         = 'Row ' + rowIndex + ': Min/Max amount value is invalid.';
                    validationPassed = false;
                    return false;
                }
                // --- Amount less than minimum
                if (amt < min_amt) {
                    errorMsg         = 'Row ' + rowIndex + ' (' + transfer + '): ₹' + amt.toFixed(2) + ' is less than min ₹' + min_amt.toFixed(2);
                    validationPassed = false;
                    return false;
                }
                // --- Amount greater than maximum
                if (amt > max_amt) {
                    errorMsg         = 'Row ' + rowIndex + ' (' + transfer + '): ₹' + amt.toFixed(2) + ' exceeds max ₹' + max_amt.toFixed(2);
                    validationPassed = false;
                    return false;
                }
            });

            if (!validationPassed) {
                $(".error").html(errorMsg).show().delay(5000).fadeOut();
                return false;
            }

            return true;
        }

        // ======= COMMON PAYLOAD BUILDER =======
        function buildPayload(mode) {
            var details = <?php echo json_encode($details); ?>;
            details.forEach(function(item, idx) {
                var rowIndex       = idx + 1;
                item.transfer_type = $("input[name='transfer_type_" + rowIndex + "']:checked").val();
                item.min_amt       = parseFloat($.trim($("#min_amt_" + rowIndex).val()));
                item.max_amt       = parseFloat($.trim($("#max_amt_" + rowIndex).val()));
            });

            return {
                //action:         "payment_onlineSubmit",
                orgId:          $('#orgnist').val(),
                debit_bankname: $('#debit_bankname').val(),
                debitaccount:   $('#debitaccount').val(),
                customerid:     $('#customerid').val(),
                tablename:      $('#tablename').val(),
                modulename:     $('#modulename').val(),
                total_toamount: $('#total_toamount').val(),
                total_number:   $('#total_number').val(),
                mode:           mode,
                details:        details,
                remarks:        $('#remarks').val(),
            };
        }

        // ======= COMMON SUCCESS HANDLER =======
        function handleAfterSubmit(response, payload) {
            var data = jQuery.parseJSON(response);
            if (data['result'] == '1') {
                var sendData = {
                    action:          "payment_onlineconfrmtn",
                    orgId:           payload.orgId,
                    debit_bankname:  payload.debit_bankname,
                    debitaccount:    payload.debitaccount,
                    customerid:      payload.customerid,
                    tablename:       payload.tablename,
                    modulename:      payload.modulename,
                    mode:            payload.mode,
                    remarks:         payload.remarks,
                    insertedRecords: data['inserted_records']
                };
                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/expense_btch_paymnt/payment_confirmationdetails.php",
                    data: { all_records: JSON.stringify(sendData) },
                    cache: false,
                    beforeSend: function() { $('.loader').show(); },
                    success: function(html) {
                        $('#paymentopenmodal').modal('hide');
                        $('#confirmationModal').modal('show');
                        $("#confirmationModal").find(".confirmationModal-body").empty().append(html);
                    }
                });
            } else if (data['result'] == '2') {
                $('#paymentopenmodal').modal('hide');
                alert('Payment unsuccessful. Please try again!');
            }
        }

        // ======= NORMAL PROCEED BUTTON =======
        $('#btn_normal_proceed').click(function() {
            if (!runValidation()) return false;

            var payload = buildPayload('online');

            $.ajax({
                type: 'POST',
                url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/expense_btch_paymnt/payment_online_submit.php",
                data: { pay_details: JSON.stringify(payload) },
                cache: false,
                beforeSend: function() {
                    $('#btn_normal_proceed').prop('disabled', true).val('Proceeding...');
                },
                success: function(response) {
                    handleAfterSubmit(response, payload);
                },
                complete: function() {
                    $('#btn_normal_proceed').prop('disabled', false).val('Proceed');
                }
            });
        });
  
        // ======= CANARA BANK PROCEED BUTTON =======
        //======================================================================================
        $('#btn_canara_proceed').click(function () {
            if (!runValidation()) return false;

            var payload = buildPayload('online');
            //---------- Update Status            
            $.ajax({
                type:     'POST',
                url:      "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/expense_btch_paymnt/payment_online_submit.php",
                data:     { action: 'update_status_details', pay_details: JSON.stringify(payload) },
                cache:    false,
                dataType: 'json',
                beforeSend: function () {
                    $('#btn_canara_proceed').prop('disabled', true).val('Processing...');
                    showLoadingOverlay('Updating payment status...');
                },
                success: function (updateRes) {

                    // SUCCESS CHECK
                    try {
                        if (!updateRes || updateRes.result != '1') {
                            throw new Error(updateRes.message || 'Status update failed.');
                        }
                    } catch (e) {
                        hideLoadingOverlay();
                        $(".error").html(e.message).show().delay(4000).fadeOut();
                        reloadPendingTable(); 
                        //$('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                        return;
                    }
                    var insertedDetails = updateRes.insertDetails || [];
                    var enrichedDetails = {
                        orgId:          payload.orgId,         
                        debit_bankname: payload.debit_bankname,
                        debitaccount:   payload.debitaccount,
                        customerid:     payload.customerid,
                        tablename:      payload.tablename,
                        modulename:     payload.modulename,
                        total_toamount: payload.total_toamount,
                        total_number:   payload.total_number,
                        mode:           payload.mode,          
                        remarks:        payload.remarks,
                        records_details:insertedDetails,
                    };
                    //------------- Canara Bank API Call
                    updateLoadingText('Connecting to Canara Bank...');
                    $.ajax({
                        type:     'POST',
                        url:      "<?php echo SITE_URL; ?>/basic/finance/bank_payment/canara/Production/batch_transaction_api.php",
                        data:     { pay_details: JSON.stringify(enrichedDetails) },
                        cache:    false,
                        dataType: 'json',
                        //timeout:  60000,
                        /* success: function(response) {
                            console.log(response);
                            alert(response);
                        }, */
                        success: function (batchData) {
                            try {
                                if (!batchData) {
                                    throw new Error('Empty response from Canara Bank.');
                                }
                                if (batchData.result != '1') {
                                    throw new Error(
                                        'Bank Error [' + (batchData.ErrorCode || 'N/A') + ']: ' +
                                        (batchData.message || 'Payment unsuccessful.')
                                    );
                                }
                            } catch (e) {
                                alert(e.message);
                                hideLoadingOverlay();
                                $('#paymentopenmodal').modal('hide');
                                reloadPendingTable(); 
                                return;
                                /* alert(e.message);
                                $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                                return; */
                            }
                            //---------- Insert Payment Details
                            var sendData = {
                                // enrichedDetails fields
                                orgId:           enrichedDetails.orgId,
                                debit_bankname:  enrichedDetails.debit_bankname,
                                debitaccount:    enrichedDetails.debitaccount,
                                customerid:      enrichedDetails.customerid,
                                tablename:       enrichedDetails.tablename,
                                modulename:      enrichedDetails.modulename,
                                total_toamount:  enrichedDetails.total_toamount,
                                total_number:    enrichedDetails.total_number,
                                mode:            enrichedDetails.mode,
                                remarks:         enrichedDetails.remarks,
                                insertedRecords: enrichedDetails.records_details, 
                                // batchData API response
                                BatchRequestID:      batchData.BatchRequestID || '',
                                ExternalReferenceNo: batchData.ExternalReferenceNo || '',
                                TotalRecords:        batchData.TotalRecords || '',
                                SumAmount:           batchData.SumAmount || '',
                                txnList:             batchData.txnList             || []   //all  TxnRefNo
                            };
                            $.ajax({
                                type:    'POST',
                                url:     "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/expense_btch_paymnt/payment_confirmationdetails.php",
                                data:    { action: "Batch_payment_onlineconfrmtn", all_records: JSON.stringify(sendData) },
                                cache:   false,
                                success: function (html) {
                                    try {
                                        if (!html || $.trim(html) === '') {
                                            throw new Error('Confirmation page returned empty.');
                                        }
                                        hideLoadingOverlay();
                                        $('#paymentopenmodal').modal('hide');   // payment modal hide
                                        $('#confirmationModal').modal('show');  // confirmation modal open
                                        $("#confirmationModal").find(".confirmationModal-body").empty().append(html);
                                    } catch (e) {
                                        hideLoadingOverlay();
                                        alert('Confirmation Error: ' + e.message);
                                        reloadPendingTable(); 
                                    }
                                },
                                error: function (xhr, status, err) {
                                    //hideLoadingOverlay();
                                    alert('Confirmation page failed!\nStatus: ' + status + '\nError: ' + err);
                                    reloadPendingTable(); 
                                }
                            });
                        },
                        error: function (xhr, status, err) {
                            //hideLoadingOverlay();
                            if (status === 'timeout') {
                                alert('Bank API Timeout! Bank server ne 60 seconds mein response nahi diya.\nPlease thodi der baad try karein.');
                            } else {
                                alert('Canara Bank API failed!\nStatus: ' + status + '\nError: ' + err + '\nResponse: ' + xhr.responseText);
                            }
                            //$('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                            reloadPendingTable(); 
                        }
                    });
                },
                error: function (xhr, status, err) {
                    //hideLoadingOverlay();
                    alert('Update Status failed!\nStatus: ' + status + '\nError: ' + err + '\nResponse: ' + xhr.responseText);
                    //$('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                    reloadPendingTable(); 
                }
            });
        });
        //======================================================================================
        /* $('#btn_canara_proceed').click(function() {
            if (!runValidation()) return false;

            var payload = buildPayload('canara_push');

            $.ajax({
                type: 'POST',
                url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/payment_canara_submit.php",
                data: { pay_details: JSON.stringify(payload) },
                cache: false,
                beforeSend: function() {
                    $('#btn_canara_proceed').prop('disabled', true).val('Processing...');
                },
                success: function(response) {
                    handleAfterSubmit(response, payload);
                },
                complete: function() {
                    $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                }
            }); 
        }); */

        // ======= Show Error =======
        function showError(msg, focusEl) {
            $(".error").html(msg).show().delay(3000).fadeOut();
            if (focusEl) {
                $(focusEl).css("border", "1px solid #ec1313").focus();
            }
        }

        // ======= Bank List =======
        function banklist() {
            var orgid = $("#orgnist").val();
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/ajax_get_list.php",
                method: "POST",
                data: { data: orgid, type: 'listing' },
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('#debit_bankname').html(obj['pgHtml']);
                    $('#debitaccount').html('<option value="">---Select Demant Account</option>');
                    $('.min_amt, .max_amt').val('');
                    $('#btn_normal_proceed').hide();
                    $('#btn_canara_proceed').hide();
                }
            });
        }

        // ======= Get Demant Account Number =======
        function getDemantAcNo() {
            var bankid = $('#debit_bankname').val();
            if (bankid != '') {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/ajax_get_list.php",
                    method: "POST",
                    data: { data: bankid, type: 'acno' },
                    success: function(data) {
                        var obj = jQuery.parseJSON(data);
                        $('#debitaccount').html(obj['pgHtml']);
                        $('#customerid').val('53036446');
                        $('.min_amt, .max_amt').val('');
                        toggleProceedButton(); // check after account loads
                    }
                });
            } else {
                $('#debitaccount').html('<option value="">---Select Demand Account</option>');
                $('.min_amt, .max_amt').val('');
                $('#btn_normal_proceed').hide();
                $('#btn_canara_proceed').hide();
            }
        }
        //////////////////////////////////////////////////////////////////////////////

        $(document).ready(function() {
            banklist();
            $('.select2').select2();
        });
        // ============================================================
        // Loading Overlay Helper Functions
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
            //$('#paymentopenmodal').modal('hide');
            //$('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
            fetch_bodyexpreq(1, '', 'expreq'); // only table reload
        }

    </script>