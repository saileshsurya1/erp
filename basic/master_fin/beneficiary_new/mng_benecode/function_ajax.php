<script>
    //===========Enquiry Part of benecode start=====================
    function generateBene_batchindusind(beneficiaryId, beneficiaryaccountno, beneficiaryifsc, bankname, subtype_id, main_id) {
        if (!confirm('Are you sure you want to generate IndusInd Batch Beneficiary?')) {
            return false;
        }

        // ---- Show loading overlay ----
        if (typeof showLoadingOverlay === 'function') {
            showLoadingOverlay('Processing IndusInd beneficiary batch, please wait...');
        }

        $.ajax({
            url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/api/indusind_bnk/batch_beneficiary_multi.php',
            type: 'POST',
            data: {
                beneficiaryId: beneficiaryId,
                beneficiaryaccountno: beneficiaryaccountno,
                beneficiaryifsc: beneficiaryifsc,
                bankname: bankname,
                subtype_id: subtype_id,
                main_id: main_id
            },
            dataType: 'json',
            success: function(batchResponse) {
                if (typeof hideLoadingOverlay === 'function') {
                    hideLoadingOverlay();
                }

                //---Initial Validation 
                if (!batchResponse || !batchResponse.success) {
                    var failMsg = (batchResponse && batchResponse.message) ? batchResponse.message : 'Batch processing failed. Please try again.';
                    alert(failMsg);
                    window.location.reload();
                    return;
                }

                //--- Multi Org Batch Result Handling
                var results = batchResponse.results || [];
                var totalOrgs = results.length;
                var successCount = 0;
                var failDetails = [];

                results.forEach(function(item) {
                    if (item.success === true || item.status_code === 'R000') {
                        successCount++;
                    } else {
                        failDetails.push(item.org_name + ': ' + (item.status_desc || item.status_code));
                    }
                });

                //--- All Orgs Successful
                if (successCount === totalOrgs && totalOrgs > 0) {
                    alert('Success!\nBatch Beneficiary registered successfully for all organizations (' + successCount + '/' + totalOrgs + ').');
                    //reloadTableOrPage();
                    window.location.reload();

                //--- Partial Success
                } else if (successCount > 0) {
                    var partialMsg = 'Partial Success (' + successCount + '/' + totalOrgs + ').\n\nFailed:\n' + failDetails.join('\n');
                    alert(partialMsg);
                    //reloadTableOrPage();
                    window.location.reload();

                //--- All Failed
                } else {
                    var errorMsg = failDetails.length > 0 ? failDetails.join('\n') : 'All organization batch registrations failed.';
                    alert('Batch Registration Failed!\n\n' + errorMsg);
                }
            },
            error: function(xhr, status, error) {
                if (typeof hideLoadingOverlay === 'function') {
                    hideLoadingOverlay();
                }
                var errText = 'Server/Network Error: ' + (xhr.responseText || error);
                alert(errText);
                window.location.reload();
            }
        });

        // Helper to reload tab or whole page
        /* function reloadTableOrPage() {
            if (typeof getreqtablsdtls === 'function') {
                var activeTab = $('.nav-tabs .active a').attr('href') || 'all_tab';
                getreqtablsdtls(activeTab.replace('#', ''));
            } else {
                location.reload();
            }
        } */
    }
    //===========Enquiry Part of benecode end=======================
    //===========Enquiry Part of benecode============================
    //--- Global scope variable to temporarily hold payload data
    var pendingEnquiryData = null;

    function raiseEnquiryStatus(mainId, beneReqId, orgId, dematAccount, batchRefNo, benCode, issuccess) {
        //---Confirm dialog
        if (!confirm("Are you sure you want to raise the Enquiry Status for this record?")) {
            return false; // User clicked Cancel
        }
        //---Reset inputs & errors
        $('#enquiryRemark').val('');
        $('#remarkError').hide();

        //--Store row details temporarily
        pendingEnquiryData = {
            mainId: mainId,
            beneReqId: beneReqId,
            orgId: orgId,
            dematAccount: dematAccount,
            batchRefNo: batchRefNo,
            benCode: benCode,
            issuccess: issuccess
        };

        //--Show the modal
        $('#remarkModal').modal('show');
    }

    //--- Handle Modal Submit Button Click
    $('#btnSubmitEnquiry').on('click', function() {
        var remark = $.trim($('#enquiryRemark').val());

        //--- Validate Remark
        if (remark === '') {
            $('#remarkError').show();
            return false;
        }
        $('#remarkError').hide();

        //--- Hide Modal
        $('#remarkModal').modal('hide');

        //--- Build payload with the remark included
        var batchResults = [{
            insrt_id: pendingEnquiryData.mainId,
            org_id: pendingEnquiryData.orgId,
            demant_account: pendingEnquiryData.dematAccount,
            bank_ref_no: pendingEnquiryData.batchRefNo,
            ben_code: pendingEnquiryData.benCode,
            issuccess: pendingEnquiryData.issuccess,
            remark: remark // remark
        }];

        //--- Proceed with API AJAX Request
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/api/indusind_bnk/bene_enquiry_multi.php",
            method: "POST",
            dataType: "json",
            data: {
                main_id: pendingEnquiryData.beneReqId,
                batch_results: JSON.stringify(batchResults)
            },
            beforeSend: function() {
                showLoadingOverlay("Processing Enquiry Status... Please wait");
            },
            success: function(response) {
                hideLoadingOverlay();
                if (response.success) {
                    showResultAlert("Enquiry Status updated successfully!", function() {
                        //load_data('', 0); // Refresh table
                        window.location.reload();
                    });
                } else {
                    var errMsg = response.message || "Failed to process enquiry status.";
                    showResultAlert("<span style='color:red;'>Error: " + errMsg + "</span>");
                }
            },
            error: function(xhr, status, error) {
                hideLoadingOverlay();
                showResultAlert("<span style='color:red;'>API Call Failed! Please try again.</span>");
                console.error(xhr.responseText);
            }
        });
    }); 

    //------------backup-05-08-26-------------------------------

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