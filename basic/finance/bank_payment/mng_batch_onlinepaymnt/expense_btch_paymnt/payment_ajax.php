<script>
    $(document).ready(function() {
        $('.parent-panel li a').click(function() {
            var parentThis = $(this),
                dataAttr = parentThis.data('attr').toLowerCase();

            $('.parent-panel li, .child-panel li').removeClass('active');
            parentThis.parent().addClass('active');

            $('.panel-body .child-panel').each(function() {
                var childPanel = $(this);
                if (childPanel.data('value').toLowerCase() === dataAttr) {
                    childPanel.slideToggle(1000, function() {
                        if (childPanel.css('display') === 'none') {
                            parentThis.parent().removeClass('active');
                            parentThis.children().removeClass('active');
                        }
                    });
                } else {
                    childPanel.slideUp();
                }
            });
        });
    });
    //================ For Expense Start====================
        //------- Individual checkbox selection limit 10 -------
        function onExpReqRowCheck(chk) {

            let checkedRows = $('.expreq-row-chk:checked');

            if (checkedRows.length > 10) {
                alert("Maximum 10 records can be selected.");
                chk.checked = false;
                return false;
            }

            // Update Select All checkbox state
            let totalRows = $('.expreq-row-chk:not(:disabled)').length;
            let totalChecked = $('.expreq-row-chk:checked').length;

            $('#selectAllExpReq').prop('checked', totalRows === totalChecked);
        }
        //------- Select All (Maximum 10) -------
        function toggleSelectAllExpReq(obj) {
            $('.expreq-row-chk').prop('checked', false);
            if ($(obj).is(':checked')) {
                let count = 0;
                $('.expreq-row-chk:not(:disabled)').each(function() {
                    if (count < 10) {
                        $(this).prop('checked', true);
                        count++;
                    }
                });

                if ($('.expreq-row-chk:not(:disabled)').length > 10) {
                    //alert("Only first 10 records can be selected.");
                }

            } else {
                $('.expreq-row-chk').prop('checked', false);
            }
        }
        
        let selectedExpenseData = {};

        function validateAndPrepareExpReqPayment() {
            let checkedRows = $('.expreq-row-chk:checked');
            if (checkedRows.length == 0) {
                alert('Please select at least one record.');
                return false;
            }
            if (checkedRows.length > 10) {
                alert('Maximum 10 records can be selected.');
                return false;
            }

            let orgId = '';
            let sameOrg = true;
            let ids = [];
            let reqNos = [];

            checkedRows.each(function(index){
                let currentOrgId = $(this).data('orgid');

                if(index == 0){
                    orgId = currentOrgId;
                }

                if(orgId != currentOrgId){
                    sameOrg = false;
                    return false;
                }

                ids.push($(this).data('mainid'));
                reqNos.push($(this).data('reqno'));
            });

            if(!sameOrg){
                alert('All selected records should belong to the same Organization.');
                return false;
            }

            // for sigle or multiple both case work
            selectedExpenseData = {
                ids: ids.join(','),       
                reqNos: reqNos.join(','), // for single: "E/PR9" | Multiple: "E/PR9,E/PR96"
                orgId: orgId,
                reqfor: 'Expense',
                mode: 'online'
            };

            paymentDetailsfunction(); 

            return true;
        }

        //------- Ajax page load for Expense Start -------
        // function fetch_bodyexpreq(current, start, pgNm) {
        //     var limit = $('#maxRows').val();
        //     var organisation = $('#organisation').val();
        //     var req_number = $('#req_number').val();
        //     var req_to = $('#req_to').val();
        //     var req_amount = $('#req_amount').val();
        //     var query = "<?php echo $query; ?>";
        //     if (pgNm == '') {
        //         //pgNm = "<?php //echo $_SESSION['pageName']; ?>";
        //         var pageformhidden = $("#hidenpageiname").val();
        //         pgNm = pageformhidden;
        //     }
        //     if (organisation != '') {
        //         query += " AND x.`prj_org_id` = '" + organisation + "' ";
        //     }
        //     if (req_number != '') {
        //         query += " AND x.req_no  Like '" + req_number + "' ";
        //     }
        //     if (req_to != '') {
        //         query += " AND x.req_for  ='" + req_to + "'";
        //     }
        //     if (req_amount != '') {
        //         query += " AND x.total_amount  ='" + req_amount + "'";
        //     }
        //     sortby = " ORDER BY `x`.`id` DESC ";
        //     query += sortby;
        //     console.log(query);
        //     $.ajax({
        //         url: "get_data_allpending.php",
        //         method: "POST",
        //         data: {
        //             query: query,
        //             page: current,
        //             limit: limit,
        //             pageName: pgNm,
        //             start: start,
        //         },
        //         beforeSend: function() {
        //             $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        //         },
        //         success: function(data) {
        //             var obj = jQuery.parseJSON(data);
        //             console.log(obj);
        //             $('#dk').html(obj['tbl']);
        //             $('#rows_count').html(obj['pgHtml']); 
        //             $('#hidenpageiname').val(obj['pagneNum']);
                    
                    
        //         }
        //     })
        // }


// added shiva 
    function fetch_bodyexpreq(current, start, pgNm) {

    var limit = $('#maxRows').val();
    var organisation = $('#organisation').val();
    var req_number = $('#req_number').val();
    var req_to = $('#req_to').val();
    var req_amount = $('#req_amount').val();

    var query = "<?php echo $query; ?>";

    if (pgNm == '') {
        pgNm = $("#hidenpageiname").val();
    }

    if (organisation != '') {
        query += " AND x.prj_org_id='" + organisation + "'";
    }

    if (req_number != '') {
        query += " AND x.req_no LIKE '%" + req_number + "%'";
    }

    if (req_to != '') {
        query += " AND x.req_for='" + req_to + "'";
    }

    if (req_amount != '') {
        query += " AND x.total_amount='" + req_amount + "'";
    }

    query += " ORDER BY x.id DESC";

    console.log("Query :", query);

    $.ajax({
        url: "get_data_allpending.php",
        type: "POST",
        dataType: "json",

        data: {
            query: query,
            page: current,
            limit: limit,
            pageName: pgNm,
            start: start
        },

        beforeSend: function () {

            $("#dk").html("<tr><td colspan='16' class='text-center'>Loading...</td></tr>");

        },

        success: function (obj) {

            console.log("Response :", obj);

            if (obj.tbl !== undefined) {
                $("#dk").html(obj.tbl);
                $("#rows_count").html(obj.pgHtml);
                $("#hidenpageiname").val(obj.pagneNum);

                console.log("Inserted Successfully");
            } else {
                console.log("tbl not found", obj);
            }

        },

        error: function(xhr){

            console.log("AJAX ERROR");
            console.log(xhr.responseText);

        }

    });

}
                
        //------- For all Request type (Expense)check -------
        function paymentDetailsfunction() {
            var action_data = '';
            if(selectedExpenseData.reqfor == "Expense"){
                action_data = "show_details_Expense";
            }
            $.ajax({
                type: 'POST',
                url: 'Checkpayments.php',
                data: {
                    action: 'checkPaymentStatus',
                    rqNumbers: selectedExpenseData.reqNos, 
                    reqfor: selectedExpenseData.reqfor
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'paid') {
                        $('#payment_request_details').modal('show');
                        // for show paid numbers to comma (,) 
                        var paidList = response.paidNumbers.join(', ');

                        $("#payment_request_details .payment_details_body").html(
                            "<center><h4 class='text-warning' style='padding: 20px;'>This payment request is already paid!<br><br>" +
                            "Request No: <b style='color: #d9534f;'>" + paidList + "</b><br><br>" +
                            "Please check the report and refresh the page.</h4></center>"
                        );
                        return; 
                    }
                    // If it not getting any paid then it work normal process
                    $.ajax({
                        type: 'POST',
                        url: 'requestdetails.php',
                        data: {
                            action: action_data,
                            req_ids: selectedExpenseData.ids,
                            reqNos: selectedExpenseData.reqNos,
                            orgId: selectedExpenseData.orgId,
                            reqfor: selectedExpenseData.reqfor,
                            mode: selectedExpenseData.mode
                        },
                        success: function(html) {
                            $('#payment_request_details').modal('show');
                            $('#payment_request_details .payment_details_body').html(html);
                        },
                        error: function() {
                            $('#payment_request_details').modal('show');
                            $("#payment_request_details .payment_details_body").html(
                                "<h4 class='text-danger'>Error loading payment details. Please try again.</h4>"
                            );
                        }
                    });
                },
                error: function() {
                    //alert('Unable to verify payment status. Please try again.');
                    $('#payment_request_details').modal('show');
                    $("#payment_request_details .payment_details_body").html(
                        "<center><h4 class='text-danger'>Request failed. Please check your network or contact support.</h4><center>"
                    );
                }
            });
        }
        
        //----For All TYpe paginations
        function navPage(current, pgname) {
            $('li.page-item').removeClass('active');
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            if (pgname == 'expreq') {
                fetch_bodyexpreq(current, '', pgname);
            } else if (pgname == 'sup' || pgname == 'vend' || pgname == 'trans' || pgname == 'othr' || pgname == 'ren' || pgname == 'optr') {
                fetch_bodyFin(current, '', pgname);
            } else if (pgname == 'hrreq') {
                fetch_bodyhrreq(current, '', pgname);
            } else if (pgname == 'aprexpreq') {
                fetch_aprvexpreq(current, '', pgname);
            } else if (pgname == 'apvsup' || pgname == 'apvvend' || pgname == 'apvtrans' || pgname == 'apvothr' || pgname == 'apvren') {
                fetch_aprvFin(current, '', pgname);
            } else if (pgname == 'apvhrreq') {
                fetch_aprvhrreq(current, '', pgname);
            }
        }
    //================ For Expense end====================
</script>
<script>
    function alertfunction() {
        e.preventDefault();
        $('#paymentalertmodal').modal('show');
    }

    //Used to generate benecode 
    function generateBene(accountno, ifsc, banknm, beneID, subtype) {
        if (!accountno || accountno.trim() === "" || !ifsc || ifsc.trim() === "" || !banknm || banknm.trim() === "" || !beneID || beneID.trim() === "" || !subtype || subtype.trim() === "") {
            alert("Missing required details! Please check Account no, IFSC, bank name or subtype.");
            return false; 
        }
        $.ajax({
            url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/axisbnkbeneficiaryadd.php',
            type: 'POST',
            data: {
                subtype: subtype,
                beneficiaryId: beneID,
                beneficiaryaccountno: accountno,
                beneficiaryifsc: ifsc,
                bankname: banknm
            },
            success: function(firstResponse) {
                if (firstResponse == 1) {
                    // If Axis API success, then call approval AJAX
                    alert('success');
                    $('#payment_request_details').modal('hide');
                } else if (firstResponse == 2) {
                    alert('Please Try Again! Record is not updated');
                }
            },
            error: function(xhr, status, error) {
                $('#responseerror').append('<br>Axis API call error: ' + error);
                $('#submit').prop('disabled', false).text('Submit');
            }
        });
    }
</script>
<script>
    function paymentfunction(payDetails, orgId, modulename, tablename, event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        if (!confirm("Are you sure you want to process these payments?")) {
            return; 
        }

        // If confirmed, now open the modal manually
        $('#paymentopenmodal').modal('show');
        let payload = {  
            mode: "online",
            orgId:orgId, 
            tablename:tablename, 
            modulename:modulename,           
            details: payDetails 
        };

        $.ajax({
            url: "payment_modaldetails.php",
            type: "POST",
            data: { pay_details: JSON.stringify(payload) },
            cache: false,
            beforeSend: function() {
                $('.loader').show(); 
            },
            success: function(response) {
                $('#payment_request_details').modal('hide');
                $('#paymentopenmodal').modal('show');
                $("#paymentopenmodal").find(".paymentmodal-body").empty();
                $("#paymentopenmodal").find(".paymentmodal-body").append(response);
                /* if (response.status === "success") {
                    $("#paymentopenmodal .modal-body").html("<p class='text-success'>Payment processed successfully!</p>");
                } else {
                    $("#paymentopenmodal .modal-body").html("<p class='text-danger'>Error: " + response.message + "</p>");
                } */
            },
            error: function() {
                $("#paymentopenmodal .modal-body").html("<p class='text-danger'>Something went wrong while processing the payment.</p>");
            }
        });
    }
</script>
<script>
    ///-----------------------------------------------------------
    /* function transactionfunction_canaraBnk(payDetails, event) {
        let payload = {
            orgId: "<?php echo $orgId; ?>",
            debit_banknameId: "<?php echo $debit_banknameId; ?>",
            debit_bankNm: "<?php echo $debit_bankNm; ?>",
            debitaccount: "<?php echo $debitaccount; ?>",
            transfer_type: "<?php echo $transfer_type; ?>",
            //customerid: "<?php //echo $customerid; ?>",
            currentdate: "<?php echo date('Y-m-d'); ?>",
            BatchRequestID: "<?php echo $BatchRequestID; ?>",
            ExternalReferenceNo: "<?php echo $ExternalReferenceNo; ?>",
            details: payDetails
        };

        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/canara/Production/batch_Initiation.php",
            data: { pay_details: JSON.stringify(payload) },
            cache: false,
            beforeSend: function() {
                $('.loader').show(); // Assuming that you have some loader defined
            },
            success: function(response){
                var data = jQuery.parseJSON(response);
                if (data['STATUSCODE'] == 'R000' && data['result'] == 1) {

                    //  each transaction if needed
                    if (data['transactions'] && data['transactions'].length > 0) {
                        $.each(data['transactions'], function(index, txn) {
                            // console.log("Record ID:", txn.recordid);
                            // console.log("Status:", txn.STATUS || txn.status);
                            // console.log("Error:", txn.error || "None");
                            // console.log("Customer Ref:", txn.customerrefnum); 
                        });
                    }

                    $.ajax({
                        url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/payment_online_update.php",
                        type: "POST",
                        data: {
                            action: "payment_updt_details",
                            transactions: JSON.stringify(data['transactions']) 
                        },
                        success: function (response) {
                            if (response == '1') {
                                alert('Payment status updated successfully.');
                            } else {
                                alert('Payment update failed.');
                            }
                            setTimeout(function () {
                                window.location.reload();
                            }, 1000);  
                        }
                    });
                }else if (data['STATUSCODE'] == 'R005') {
                    alert(data['message'] || 'No transactions processed, please try again!');
                }
            },
            error: function(xhr, status, error) {
                //$('.loader').hide();
                alert("AJAX Error: " + error);
            }
        });
    } */
    /* function transactionfunction_canaraBnk(payDetails, event) {
        let payload = {
            orgId: "<?php echo $orgId; ?>",
            debit_banknameId: "<?php echo $debit_banknameId; ?>",
            debit_bankNm: "<?php echo $debit_bankNm; ?>",
            debitaccount: "<?php echo $debitaccount; ?>",
            transfer_type: "<?php echo $transfer_type; ?>",
            currentdate: "<?php echo date('Y-m-d'); ?>",
            BatchRequestID: "<?php echo $BatchRequestID; ?>",
            ExternalReferenceNo: "<?php echo $ExternalReferenceNo; ?>",
            details: payDetails
        };

        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>//basic/finance/bank_payment/canara/Production/batch_Initiation.php",
            data: { pay_details: JSON.stringify(payload) },
            cache: false,
            beforeSend: function() {
                $('.loader').show(); // Assuming that you have some loader defined
            },
            success: function(response){
                var data = jQuery.parseJSON(response);
                alert(4);
                alert(response);
            },
            error: function(xhr, status, error) {
                //$('.loader').hide();
                alert("AJAX Error: " + error);
            }
        });
    } */ 
</script>
<script>
    // ======== Canara Bank Online Batch Payment (Confirmation part)======== 
    /*
    debitaccount : debitaccount account from which amount is deducted
    debit_banknameId : debit_banknameId bank name from which bank name amount is deducted
    customer_id :  Customer ID shared by company
    */
    let isProcessingPayment = false;

    $(document).off('click', '#btnConfirmPayment').on('click', '#btnConfirmPayment', function (e) {
        if (isProcessingPayment) return; // block re-entrant clicks
        isProcessingPayment = true;

        var payload = $(this).data('payload');
        transactionfunction_canaraBnk(payload, e);
    });
    function transactionfunction_canaraBnk(payload, event) {
        console.log(payload); 
        $.ajax({
            type:     'POST',
            url:      "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/expense_btch_paymnt/payment_online_canara_update.php",
            data:     { action: 'canara_update_BatchIdStatus_dtls', updt_pay_details: JSON.stringify(payload) },
            cache:    false,
            dataType: 'json',
            beforeSend: function () {
                $('#btnConfirmPayment').prop('disabled', true).val('Processing...');
                showLoadingOverlay('Updating BatchRequestID payment status...');
            },
            success: function (updateResponse) {
                try {
                    if (!updateResponse || updateResponse.result != '1') {
                        throw new Error(updateResponse.message || 'Status update failed.');
                    }
                } catch (e) {
                    hideLoadingOverlay();
                    showResultAlert(e.message, function () {
                        window.location.reload();
                    });
                    return;
                    //hideLoadingOverlay();
                    //$(".error").html(e.message).show().delay(4000).fadeOut();
                    //reloadPendingTable(); 
                    //$('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                    //return;
                }
                //------------- Canara Bank initiation API Call
                updateLoadingText('Connecting to Canara Bank Batch Initiation...');
                $.ajax({
                    type:     'POST',
                    url:      "<?php echo SITE_URL; ?>/basic/finance/bank_payment/canara/Production/batch_Initiation.php",
                    data:     { pay_details: JSON.stringify(payload) },
                    cache:    false,
                    dataType: 'json',
                    success: function (resp_initiation) {

                        // Always save bank response in DB (Success / Failed / Technical Error)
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

                                // ---- Database Save Failed
                                if (!saveResp || saveResp.result_data != 1) {
                                    $('#confirmationModal').modal('hide');
                                    showResultAlert(
                                        saveResp && saveResp.message_data ? saveResp.message_data : 'Database transaction failed.',
                                        function () { window.location.reload(); }
                                    );
                                    return;
                                }

                                var bankResult = parseInt(resp_initiation.result);
                                $('#confirmationModal').modal('hide');

                                if (bankResult === 1) {
                                    showResultAlert(
                                        '<b>Payment Successful.</b><br><br>' + (resp_initiation.message || ''),
                                        function () { window.location.reload(); }
                                    );
                                } else {
                                    showResultAlert(
                                        resp_initiation.message || 'Bank returned an unexpected response.',
                                        function () { window.location.reload(); }
                                    );
                                }
                            },
                            error: function () {
                                hideLoadingOverlay();
                                //$('#btnConfirmPayment').prop('disabled', false).val('Confirmation & proceed');
                                showResultAlert('Unable to save bank response in database.', function () {
                                    window.location.reload();
                                });
                            }
                        });

                    },
                    error: function (xhr, status, err) {
                        hideLoadingOverlay();
                        showResultAlert('Server error while contacting bank API. Please try again.', function () {
                            window.location.reload();
                        });
                        //reloadPendingTable();
                    } 
                });
            },
            error: function (xhr, status, err) {
                hideLoadingOverlay();
                showResultAlert(
                    'Update Status failed!<br>Status: ' + status + '<br>Error: ' + err + '<br>Response: ' + xhr.responseText,
                    function () {
                        window.location.reload();
                    }
                );
            }
        });
    }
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

    // ======== shows message, reloads page ONLY when user clicks OK
    function showResultAlert(message, callback) {
        $('#resultAlertMsg').html(message);
        $('#resultAlertModal').modal('show');

        $('#resultAlertOkBtn').off('click').on('click', function () {
            $('#resultAlertModal').modal('hide');
            if (typeof callback === 'function') callback();
        });
    }
</script>