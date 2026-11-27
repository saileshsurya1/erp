<script>
    // status check for indusind Bank
    function checkstatusfunctionPettyCash(iblrefno, customer_id, reqfor = '') {
        if (customer_id === '53036446') {
            $.ajax({
                type: 'POST',
                url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/Api/gettransactionresponse.php",
                data: {
                    iblrefno: iblrefno,
                    customer_id: customer_id
                },
                cache: false,
                beforeSend: function() {
                    $('.loader').show(); // Show loader before request
                },
                success: function(response) {
                    $('.loader').hide(); // Hide loader once response is received
                    try {
                        var data = JSON.parse(response);
                        if (data['IBLREFNO']) {
                            updateTransactionStatusPettyCash(data, reqfor);

                        } else {
                            //showAlert("Invalid transaction response.");
                            toastr.warning('Invalid transaction response.', 'Warning', {
                                timeOut: 2000,
                                closeButton: true
                            });
                        }
                    } catch (error) {
                        //showAlert("Error processing response.");
                        toastr.error('Error processing response.', 'Error', {
                            timeOut: 2000,
                            closeButton: true
                        });
                    }
                },
                error: function() {
                    $('.loader').hide();
                    //showAlert("Failed to connect to server.");
                    toastr.error('Failed to connect to server.', 'Error', {
                        timeOut: 2000,
                        closeButton: true
                    });

                }
            });
        } else {
            alert('Please pass a valid customer ID.');
        }
    }
    // Function to update transaction status without reloading the page for indusind bank
    function updateTransactionStatusPettyCash(data, reqfor = '') {
        let base_url = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/patty_cash/payment_online_update.php";
        $.ajax({
            url: base_url,
            type: "POST",
            data: {
                IBLREFNO: data.IBLREFNO,
                CUSTOMERREFNO: data.CUSTOMERREFNO,
                STATUSCODE: data.STATUSCODE,
                STATUSDESC: data.STATUSDESC,
                parameter: 'updatestatus',
            },
            success: function(response) {
                if (response == '1') {
                    //showAlert("Operation successful!", "success");
                    // $("#transaction_" + data.IBLREFNO).fadeOut(500, function () {
                    //     $(this).remove(); // Completely remove the row from the DOM
                    // });
                    const toast = toastr.success('Operation successful for IBLRefNo : ' + data.IBLREFNO, 'Success', {
                        timeOut: 0,
                        extendedTimeOut: 0,
                        tapToDismiss: false
                    });

                    // Attach click event on entire toast div
                    setTimeout(function() {
                        toast.on('click', function() {
                            $("#transaction_" + data.IBLREFNO).fadeOut(500, function() {
                                $(this).remove(); // Remove row only when toast is closed by click
                            });
                            toast.remove(); // Also remove the toast itself if desired
                        });
                    }, 100);

                } else if (response == '5') {
                    //showAlert("Pending For Authorization!", "success");
                    // $("#transaction_" + data.IBLREFNO).fadeOut(500, function () {
                    //     $(this).remove(); // Completely remove the row from the DOM
                    // });
                    const toast1 = toastr.info('Pending For Authorization for IBLRefNo : ' + data.IBLREFNO, 'Info', {
                        timeOut: 0,
                        extendedTimeOut: 0,
                        tapToDismiss: false
                    });
                    // Attach click event on entire toast div
                    setTimeout(function() {
                        toast1.on('click', function() {
                            $("#transaction_" + data.IBLREFNO).fadeOut(500, function() {
                                $(this).remove(); // Remove row only when toast is closed by click
                            });
                            toast1.remove(); // Also remove the toast itself if desired
                        });
                    }, 100);
                } else {
                    //showAlert("Operation failed. Please try again.", "error");
                    toastr.error('Operation failed. Please try again.', 'Error', {
                        timeOut: 2000,
                        closeButton: true
                    });
                }
            }
        });
    }



    // status check for petty cash Axis Bank
    function pettyCashAxisStatusFunction(customer_refnum, rowid) {
        console.log(customer_refnum + ' ' + rowid);

        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/axisbank/get-status.php",
            data: {
                customer_refnum: customer_refnum,
                rowid: rowid
            },
            cache: false,
            beforeSend: function() {
                $('.loader').show();
            },
            success: function(response) {
                $('.loader').hide();
                try {
                    var responseData = JSON.parse(response);
                    var encryptedBody = responseData['GetStatusResponse']['GetStatusResponseBodyEncrypted'];
                    $.ajax({
                        type: 'POST',
                        url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/axisbank/decrypt_axis_response.php",
                        data: {
                            encryptedData: encryptedBody
                        },
                        success: function(decryptedResponse) {
                            try {
                                var result = JSON.parse(decryptedResponse);
                                // alert(JSON.stringify(result)); // for debugging

                                if (result.status === 'S' &&
                                    result.data &&
                                    result.data.CUR_TXN_ENQ &&
                                    result.data.CUR_TXN_ENQ.length > 0) {
                                    var txn = result.data.CUR_TXN_ENQ[0];

                                    // Prepare data for update
                                    var updateData = {
                                        IBLREFNO: txn.utrNo,
                                        CUSTOMERREFNO: txn.crn,
                                        STATUSCODE: txn.transactionStatus,
                                        STATUSDESC: txn.statusDescription,
                                        ROWID: rowid,
                                        BATCHNUMBER: txn.batchNo,
                                        RESPONSEDATE: txn.processingDate,
                                    };
                                    updateaxisTransactionStatusPettyCash(updateData);
                                } else {
                                    toastr.warning('No transaction data found.', 'Warning', {
                                        timeOut: 3000,
                                        closeButton: true
                                    });
                                }

                            } catch (err) {
                                toastr.error('Invalid decrypted response format.', 'Error');
                            }
                        },
                        error: function() {
                            toastr.error('Failed to decrypt data.', 'Error');
                        }
                    });
                } catch (error) {
                    toastr.error('Invalid API response.', 'Error');
                }
            },
            error: function() {
                $('.loader').hide();
                toastr.error('Failed to connect to server.', 'Error', {
                    timeOut: 2000,
                    closeButton: true
                });
            }
        });
    }


    // Function to update transaction status without reloading the page for Axis bank
    function updateaxisTransactionStatusPettyCash(data) {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/patty_cash/payment_online_update_axis.php",
            type: "POST",
            data: {
                IBLREFNO: data.IBLREFNO,
                CUSTOMERREFNO: data.CUSTOMERREFNO,
                STATUSCODE: data.STATUSCODE,
                STATUSDESC: data.STATUSDESC,
                parameter: 'updatestatusaxis',
                ROWID: data.ROWID,
                BATCHNUMBER: data.BATCHNUMBER,
                RESPONSEDATE: data.RESPONSEDATE
            },
            success: function(response) {
                if (response == '1') {
                    const toast = toastr.success('Operation successful for CUSTOMER REF NO : ' + data.CUSTOMERREFNO, 'Success', {
                        timeOut: 0,
                        extendedTimeOut: 0,
                        tapToDismiss: false
                    });
                    // Attach click event on entire toast div
                    setTimeout(function() {
                        toast.on('click', function(event) {
                            event.preventDefault(); // Prevent default link behavior
                            event.stopPropagation(); // Stop the event from bubbling up

                            $(".transaction_" + data.ROWID).fadeOut(500, function() {
                                $(this).remove(); // Remove row
                            });
                            toast.remove(); // Remove the toast 
                        });
                    }, 100);

                } else if (response == 'only_update_main_table') {
                    if (data.STATUSCODE === 'PENDING' && <?php echo $_SESSION['ERP_SESS_ID']; ?> == 42) {
                        // Show message without removing the row
                        toastr.warning('Still Pending for Authorization for CUSTOMER REF NO : ' + data.CUSTOMERREFNO, 'Info', {
                            timeOut: 0,
                            extendedTimeOut: 0,
                            tapToDismiss: true
                        });
                    } else {
                        const toast1 = toastr.info('Status Updated for CUSTOMER REF NO : ' + data.CUSTOMERREFNO, 'Info', {
                            timeOut: 0,
                            extendedTimeOut: 0,
                            tapToDismiss: false
                        });
                        setTimeout(function() {
                            toast1.on('click', function() {
                                $(".transaction_" + data.ROWID).fadeOut(500, function() {
                                    $(this).remove(); // Remove row only when toast is closed by click
                                });
                                toast1.remove();
                            });
                        }, 100);
                    }
                } else if (response == '5') {
                    const toast1 = toastr.info('Pending For Authorization', 'Info', {
                        timeOut: 0,
                        extendedTimeOut: 0,
                        tapToDismiss: false
                    });
                    // Attach click event on entire toast div
                    setTimeout(function() {
                        toast1.on('click', function() {
                            $(".transaction_" + data.ROWID).fadeOut(500, function() {
                                $(this).remove(); // Remove row only when toast is closed by click
                            });
                            toast1.remove(); // Also remove the toast itself if desired
                        });
                    }, 100);
                } else {
                    //showAlert("Operation failed. Please try again.", "error");
                    toastr.error(response, 'Error', {
                        timeOut: 2000,
                        closeButton: true
                    });
                }
            }
        });
    }



    //========= Check Status For Canara Bank for Petty Cash
    function checkCanara_statusfunctionPettyCash(customer_refnum, batchReqst_Id, external_ref_no, IBLRefNo, transaction_date, rowid, reqfor = '') {
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/canara/UAT/single-status.php",
            data: {
                customer_refnum: customer_refnum,
                batchReqst_Id: batchReqst_Id,
                external_ref_no: external_ref_no,
                IBLRefNo: IBLRefNo,
                transaction_date: transaction_date,
                reqfor: reqfor,
                rowid: rowid
            },
            cache: false,
            beforeSend: function() {
                $('.loader').show();
            },
            success: function(response) {
                $('.loader').hide();
                try {
                    var data = JSON.parse(response);
                    if (data && data.Response && data.Response.status && data.Response.status.result === "SUCCESSFUL") {
                        updateCanara_TransactionStatusPettyCash(data, rowid, batchReqst_Id, IBLRefNo, reqfor);

                    } else {
                        //showAlert("Invalid transaction response.");
                        toastr.warning('Invalid transaction response.', 'Warning', {
                            timeOut: 2000,
                            closeButton: true
                        });
                    }
                } catch (error) {
                    //showAlert("Error processing response.");
                    toastr.error('Error processing response.', 'Error', {
                        timeOut: 2000,
                        closeButton: true
                    });
                }
            },
            error: function() {
                $('.loader').hide();
                toastr.error('Failed to connect to server.', 'Error', {
                    timeOut: 2000,
                    closeButton: true
                });
            }
        });

    }

    //======== Update Canara Transaction
    function updateCanara_TransactionStatusPettyCash(data, rowid, batchReqstMain_Id, IBLRefNo, reqfor) {
        //-- extract data from Bank response
        var encryptData = data.Response.body.encryptData;

        var batchRequestId = encryptData.batchRequestId;
        var batchStatus = encryptData.batchStatus;
        var TotAmt = encryptData.TotAmt;
        var TxnCnt = encryptData.TxnCnt;
        var Initiated_By = encryptData.Initiated_By;
        var Initiated_Date = encryptData.Initiated_Date;
        var Approved_By = encryptData.Approved_By || '';
        var Approved_Date = encryptData.Approved_Date || '';

        //-- Array list of Transactions
        var txList = encryptData.bulkResponse.bulkRefDet;

        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/patty_cash/payment_online_canara_ledgerLink.php",
            data: {
                action: "ledger_link_Data",
                batchRequestId: batchRequestId,
                rowid: rowid,
                batchReqstMain_Id: batchReqstMain_Id,
                IBLRefNo: IBLRefNo,
                batchStatus: batchStatus,
                TotAmt: TotAmt,
                TxnCnt: TxnCnt,
                Initiated_By: Initiated_By,
                Initiated_Date: Initiated_Date,
                Approved_By: Approved_By,
                Approved_Date: Approved_Date,
                reqfor: reqfor,
                rawResponse: JSON.stringify(data), // send all decrypted response JSON string formate
                transactions: JSON.stringify(txList) //-- Array to JSON string 
            },
            dataType: 'json',
            beforeSend: function() {
                $('.loader').show();
            },
            success: function(res) {
                $('.loader').hide();

                if (res.status === 'success') {
                    const toast = toastr.success(res.message || 'Ledger & DB updated successfully!', 'Success', {
                        timeOut: 0,
                        extendedTimeOut: 0,
                        tapToDismiss: false
                    });


                    //Hide/remove the specific row when the toast notification is clicked.
                    setTimeout(function() {
                        toast.on('click', function() {
                            // If the row's HTML ID is in the `#row_` or `#transaction_` format, use the row ID.
                            $("#row_" + rowid).add("#transaction_" + batchRequestId).fadeOut(500, function() {
                                $(this).remove();
                            });
                            toast.remove();
                        });
                    }, 100);
                    // Attach click event on entire toast div
                    /* setTimeout(function() {
                        toast.on('click', function() {
                            $("#transaction_" + batchRequestId).fadeOut(500, function() {
                                $(this).remove(); // Remove row only when toast is closed by click
                            });
                            toast.remove(); // Also remove the toast itself if desired
                        });
                    }, 100); */

                } else {
                    toastr.error(res.message || 'Failed to update ledger records.', 'Error', {
                        timeOut: 2000,
                        closeButton: true
                    });
                    //toastr.warning(res.message || 'Failed to update ledger records.', 'Warning');
                }
            },
            error: function(xhr, status, error) {
                $('.loader').hide();
                toastr.error('Error connecting to update_ledger_db.php', 'Error');
            }
        });
    }


    //=======Check Sataus for BOB  of Petty Cash
    function checkBobstatusfunctionPettyCash(customer_refnum, transaction_date, rowid, reqfor = '') {
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/bobbank/get_status.php",
            data: {
                customer_refnum: customer_refnum,
                transaction_date: transaction_date,
                rowid: rowid
            },
            dataType: 'json',
            cache: false,
            beforeSend: function() {
                $('.loader').show();
            },
            success: function(result) {
                $('.loader').hide();

                console.log(result);
                var updateData = {
                    rowid: rowid,
                    dateTime: result.dateTime,
                    debitAccount: result.debitAccount,
                    beneId: result.beneId,
                    otherEnrichment5: result.otherEnrichment5,
                    errorCode: result.errorCode,
                    otherEnrichment3: result.otherEnrichment3,
                    otherEnrichment4: result.otherEnrichment4,
                    beneAddress: result.beneAddress,
                    beneBankDetails: result.beneBankDetails,
                    paymentType: result.paymentType,
                    ddNo: result.ddNo,
                    beneName: result.beneName,
                    benebankIFSC: result.benebankIFSC,
                    valDate: result.valDate,
                    bankRef: result.bankRef,
                    additionalInfo5: result.additionalInfo5,
                    additionalInfo4: result.additionalInfo4,
                    additionalInfo3: result.additionalInfo3,
                    additionalInfo2: result.additionalInfo2,
                    statusDesc: result.statusDesc,
                    additionalInfo1: result.additionalInfo1,
                    errorDesc: result.errorDesc,
                    accName: result.accName,
                    drAmt: result.drAmt,
                    crditAccount: result.crditAccount,
                    cmsRef: result.cmsRef,
                    debitNarratation: result.debitNarratation,
                    otherEnrichment1: result.otherEnrichment1,
                    otherEnrichment2: result.otherEnrichment2,
                    clientCode: result.clientCode,
                    custRef: result.custRef,
                    status: result.status,
                };
                if (result.status === 'S') {
                    //toastr.success('Transaction Successful');
                    updatebobTransactionStatusPettyCash(updateData, reqfor);

                } else if (result.status === 'F' || result.status === 'R') {
                    //toastr.error(result.statusDesc || 'Transaction Failed');
                    updatebobTransactionStatusPettyCash(updateData, reqfor);
                } else {
                    toastr.warning('Unknown status');
                }
            },
            error: function() {
                $('.loader').hide();
                toastr.error('Failed to connect to server.', 'Error');
            }
        });
    }

    //====== Function to update transaction status without reloading the page for BOB bank
    function updatebobTransactionStatusPettyCash(updateData, reqfor = '') {

        let base_url = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/patty_cash/payment_online_bob_update.php";

        $.ajax({
            url: base_url,
            type: "POST",
            data: {
                rowid: updateData.rowid,
                dateTime: updateData.dateTime,
                debitAccount: updateData.debitAccount,
                beneId: updateData.beneId,
                otherEnrichment5: updateData.otherEnrichment5,
                errorCode: updateData.errorCode,
                otherEnrichment3: updateData.otherEnrichment3,
                otherEnrichment4: updateData.otherEnrichment4,
                beneAddress: updateData.beneAddress,
                beneBankDetails: updateData.beneBankDetails,
                paymentType: updateData.paymentType,
                ddNo: updateData.ddNo,
                beneName: updateData.beneName,
                benebankIFSC: updateData.benebankIFSC,
                valDate: updateData.valDate,
                bankRef: updateData.bankRef,
                additionalInfo5: updateData.additionalInfo5,
                additionalInfo4: updateData.additionalInfo4,
                additionalInfo3: updateData.additionalInfo3,
                additionalInfo2: updateData.additionalInfo2,
                statusDesc: updateData.statusDesc,
                additionalInfo1: updateData.additionalInfo1,
                errorDesc: updateData.errorDesc,
                accName: updateData.accName,
                drAmt: updateData.drAmt,
                crditAccount: updateData.crditAccount,
                cmsRef: updateData.cmsRef,
                debitNarratation: updateData.debitNarratation,
                otherEnrichment1: updateData.otherEnrichment1,
                otherEnrichment2: updateData.otherEnrichment2,
                clientCode: updateData.clientCode,
                custRef: updateData.custRef,
                status: updateData.status,
                parameter: 'updatestatus_Bob',
            },
            success: function(response) {
                if (response == '1') {
                    const toast = toastr.success('Operation successful for CUSTOMER REF NO : ' + updateData.custRef, 'Success', {
                        timeOut: 0,
                        extendedTimeOut: 0,
                        tapToDismiss: false
                    });
                    // Attach click event on entire toast div
                    setTimeout(function() {
                        toast.on('click', function(event) {
                            event.preventDefault(); // Prevent default link behavior
                            event.stopPropagation(); // Stop the event from bubbling up

                            $(".transaction_" + updateData.rowid).fadeOut(500, function() {
                                $(this).remove(); // Remove row
                            });
                            toast.remove(); // Remove the toast 
                        });
                    }, 100);

                } else if (response == '2') {
                    const toast = toastr.error('Operation Not successful for CUSTOMER REF NO : ' + updateData.custRef, 'Error', {
                        timeOut: 0,
                        extendedTimeOut: 0,
                        tapToDismiss: false
                    });
                    // Attach click event on entire toast div
                    setTimeout(function() {
                        toast.on('click', function(event) {
                            event.preventDefault(); // Prevent default link behavior
                            event.stopPropagation(); // Stop the event from bubbling up

                            $(".transaction_" + updateData.rowid).fadeOut(500, function() {
                                $(this).remove(); // Remove row
                            });
                            toast.remove(); // Remove the toast 
                        });
                    }, 100);

                } else {
                    //showAlert("Operation failed. Please try again.", "error");
                    toastr.error(response, 'Error', {
                        timeOut: 2000,
                        closeButton: true
                    });
                }
            }
        });
    }
</script>