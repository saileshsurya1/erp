<script>   
    function transactionfunction_canaraBnk(payload) {
        console.log("Canara Full Payload:", payload);

        var missingFields = [];
        // Top-level checks
        if (!payload.BatchRequestID) missingFields.push("BatchRequestID");
        if (!payload.ExternalReferenceNo) missingFields.push("ExternalReferenceNo");
        if (!payload.orgId) missingFields.push("orgId");

        // Details array checks
        if (!payload.details || !Array.isArray(payload.details) || payload.details.length === 0) {
            missingFields.push("details array is missing or empty");
        } else {
            //show error when it ti blank 
            payload.details.forEach(function(item, index) {
            if (!item.recordid || item.recordid === '') {
                missingFields.push("details[" + index + "].recordid is blank");
            }
            if (!item.to_account || item.to_account === '') {
                missingFields.push("details[" + index + "].to_account is blank");
            }
            if (!item.request_amount || item.request_amount === '') {
                missingFields.push("details[" + index + "].request_amount is blank");
            }
            });
        }

        // it get error when  any value is missing 
        if (missingFields.length > 0) {
            console.error("Payload Validation Error:", missingFields);
            alert("Incomplete Data Found:\n- " + missingFields.join("\n- "));
            return;
        }

        // --- CONFIRMATION POPUP ---
        var totalAmount = payload.details.reduce(function(sum, row) {
            return sum + (parseFloat(row.request_amount) || 0);
        }, 0);

        var confirmMsg = "Are you sure you want to proceed with Canara Bank Batch Initiation?\n\n" +
                        "• Batch ID: " + payload.BatchRequestID + "\n" +
                        "• Batch ID: " + payload.ExternalReferenceNo + "\n" +
                        "• Total Records: " + payload.details.length + "\n" +
                        "• Total Amount: " + totalAmount;

        if (!confirm(confirmMsg)) {
            return; // User clicked "Cancel"
        }
        
        showLoadingOverlay('Connecting to Canara Bank Batch Initiation...');
        //-- Bank Batch Initiation Call
        $.ajax({
            type: 'POST',
            url : "<?php echo SITE_URL; ?>/basic/finance/bank_payment/canara/Production/batch_Initiation.php",
            data: { 
                pay_details: JSON.stringify(payload) 
            },
            cache: false,
            dataType: 'json',
            success: function (resp_initiation) {
                updateLoadingText('Saving bank response...');
                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/expense_btch_paymnt/payment_online_canara_update.php",
                    data: {
                        action: 'save_canara_bank_response',
                        bank_response: JSON.stringify(resp_initiation),
                        pay_details: JSON.stringify(payload)
                    },
                    cache: false,
                    dataType: 'json',
                    success: function (saveResp) {
                        hideLoadingOverlay();
                        $('#confirmationModal').modal('hide');

                        // Check if DB save failed
                        if (!saveResp || saveResp.result_data != 1) {
                            showResultAlert(
                            (saveResp && saveResp.message_data) ? saveResp.message_data : 'Database transaction failed.',
                            function () {
                                window.location.reload();
                            }
                            );
                            return;
                        }

                        // Bank result evaluation
                        var bankResult = parseInt(resp_initiation.result);
                        if (bankResult === 1) {
                            showResultAlert('<b>Payment Successful.</b><br><br>' + (resp_initiation.message || ''),
                            function () { window.location.reload(); } );
                        } else {
                            showResultAlert((resp_initiation && resp_initiation.message) ? resp_initiation.message : 'Bank returned an unexpected response.',
                            function () { window.location.reload(); } );
                        }
                    },
                    error: function () {
                        hideLoadingOverlay();
                        showResultAlert('Unable to save bank response in database.', function () {
                            window.location.reload();
                        });
                    }
                });
            },
            error: function (xhr, status, err) {
                hideLoadingOverlay();
                showResultAlert( 'Server error while contacting bank API.<br>Status: ' + status + '<br>Error: ' + err,
                    function () { window.location.reload(); } );
            }
        });
    }
    /* function transactionfunction_canaraBnk(payload) {
        console.log("Canara Payload:", payload);
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/expense_btch_paymnt/payment_online_canara_update.php",
            data: {
                action: 'canara_update_BatchIdStatus_dtls',
                updt_pay_details: JSON.stringify(payload)
            },
            cache: false,
            dataType: 'json',
            beforeSend: function () {
                $('#btn_canara_confirm_proceed').prop('disabled', true).text('Processing...');
                showLoadingOverlay('Updating BatchRequestID payment status...');
            },
            success: function (updateResponse) {
                try {
                    if (!updateResponse || updateResponse.result != '1' ) {
                        throw new Error( updateResponse.message || 'Status update failed.' );
                    }
                } catch (e) {
                    hideLoadingOverlay();
                    showResultAlert( e.message,
                        function () {
                            window.location.reload();
                        }
                    );
                    return;
                }
                //--- CANARA BATCH INITIATION
                updateLoadingText('Connecting to Canara Bank Batch Initiation...' );
                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/canara/Production/batch_Initiation.php",
                    data: { pay_details: JSON.stringify(payload) },
                    cache: false,
                    dataType: 'json',
                    success: function (resp_initiation) {
                        //---SAVE BANK RESPONSE
                        updateLoadingText( 'Saving bank response...' );
                        $.ajax({
                            type: 'POST',
                            url:"<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/expense_btch_paymnt/payment_online_canara_update.php",
                            data: {
                                action: 'save_canara_bank_response',
                                bank_response: JSON.stringify(resp_initiation),
                                pay_details: JSON.stringify(payload)
                            },
                            cache: false,
                            dataType: 'json',
                            success: function (saveResp) {
                                hideLoadingOverlay();
                                //---- DATABASE SAVE FAILED
                                if ( !saveResp || saveResp.result_data != 1 ) {
                                    $('#confirmationModal').modal('hide');
                                    showResultAlert( saveResp && saveResp.message_data ? saveResp.message_data : 'Database transaction failed.',
                                        function () {
                                            window.location.reload();
                                        }
                                    );
                                    return;
                                }
                                //------- BANK RESULT
                                var bankResult = parseInt( resp_initiation.result );
                                $('#confirmationModal').modal('hide');
                                if (bankResult === 1) {
                                    showResultAlert('<b>Payment Successful.</b><br><br>' + ( resp_initiation.message || '' ),
                                        function () {
                                            window.location.reload();
                                        }
                                    );

                                } else {
                                    showResultAlert(
                                        resp_initiation.message ||
                                        'Bank returned an unexpected response.',
                                        function () {
                                            window.location.reload();
                                        }
                                    );
                                }

                            },
                            error: function () {
                                hideLoadingOverlay();
                                showResultAlert('Unable to save bank response in database.',
                                    function () {
                                        window.location.reload();
                                    }
                                );
                            }
                        });
                    },
                    error: function (xhr, status, err) {
                        hideLoadingOverlay();
                        showResultAlert('Server error while contacting bank API. Please try again.',
                            function () {
                                window.location.reload();
                            }
                        );
                    }
                });
            },
            error: function (xhr, status, err) {
                hideLoadingOverlay();
                showResultAlert('Update Status failed!<br>' + 'Status: ' + status + '<br>Error: ' + err + '<br>Response: ' + xhr.responseText,
                    function () {
                        window.location.reload();
                    }
                );
            }
        });
    } */ 
    function showLoadingOverlay(msg) {
        if ($('#canara-loading-overlay').length === 0) {
            $('body').append(`
                <div id="canara-loading-overlay" style="position:fixed; top:0; left:0;width:100%;height:100%;background:rgba(0,0,0,0.55);z-index:99999;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                    <div style="background:#fff;border-radius:10px;padding:36px 48px; text-align:center;box-shadow:0 4px 24px rgba(0,0,0,0.18); min-width:280px;">
                        <div id="canara-spinner" style="width:48px;height:48px;margin:0 auto 18px;border:5px solid #e0e0e0;border-top:5px solid #1a6fc4;
                            border-radius:50%;animation:canara-spin 0.9s linear infinite;"></div>

                            <div id="canara-loading-text" style="font-size:15px;color:#333;font-weight:600;margin-bottom:8px;">${msg}</div>
                            <div style="font-size:12px;color:#888;margin-top:4px;">Please do not close or refresh this page
                        </div>
                    </div>
                </div>
                <style>
                    @keyframes canara-spin {
                        0% {
                            transform:rotate(0deg);
                        }
                        100% {
                            transform:rotate(360deg);
                        }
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
        fetch_bodyexpreq( 1, '', 'expreq' );
    }
    function showResultAlert(message, callback) {
        $('#resultAlertMsg').html(message);
        $('#resultAlertModal').modal('show');
        $('#resultAlertOkBtn') .off('click').on('click', function () {
            $('#resultAlertModal').modal('hide');
            if (typeof callback === 'function') {
                callback();
            }
        });
    }
</script>