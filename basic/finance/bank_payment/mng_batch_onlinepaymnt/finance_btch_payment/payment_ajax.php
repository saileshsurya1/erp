<script>

    function updateFinanceFilters(pgNm) {
        $.ajax({
            url: "get_filter_options.php", 
            method: "POST",
            data: { action: pgNm },
            success: function(data) {
                const options = JSON.parse(data);
                $('#req_no_fin').html(options.req_nos);
                $('#req_amount_fin').html(options.amounts);
                
                // Re-initialize select2 
                $('.select2').select2();
            }
        });
    }
     function fetch_bodyFin(current, start, pgNm) {
        // alert("aaaaaaaaaaaaaaaaaaaaaaa"); return false();
        const limit = $('#maxRowsFin').val();
        const organisation = $('#organisation_fin').val();
        const req_no       = $('#req_no_fin').val();
        const req_amount   = $('#req_amount_fin').val();
        
        const pageformhidden = $("#hidenpageiname").val();
        if (arguments.length > 2 && pgNm !== '' && pgNm !== null) {
            updateFinanceFilters(pgNm);
        }
        //pgNm = pgNm || pageformhidden; 

        const activeTab = pgNm || pageformhidden; // Default to hidden page name if not provided

        console.log("Page Name:", pgNm);
        console.log("Organisation:", organisation);

        let baseQuery = `
        SELECT x.*, x.id AS reqid, y.fullname, z.*, s.organisation
        FROM fin_payment_request x
        JOIN mstr_emp y ON x.reqbyid = y.id
        JOIN fin_all_pay_request z ON x.id = z.pay_request_id
        LEFT JOIN prj_organisation s ON s.id = z.organisation_id
        WHERE x.status = '1' 
        AND z.payreq_status = '1' 
        AND z.payment_status = '0' 
        AND z.bank_payment_sts = '0' 
        AND z.payreq_dt >= '2025-01-01'
        AND NOT EXISTS (
            SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num
        )
    `;

        // Apply condition based on page name
        if (activeTab === 'sup') {
            baseQuery += " AND z.request_for = 'Supplier'";
            if (organisation!='') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }
        } else if (activeTab === 'vend') {
            baseQuery += " AND z.request_for = 'Vendor'";
            if (organisation!='') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }

        } else if (activeTab === 'trans') {
            baseQuery += " AND z.request_for = 'Transporter'";
            if (organisation!='') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }
        } else if (activeTab === 'othr') {
            baseQuery += " AND z.request_for = 'Others'";
            if (organisation!='') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }
        } else if (activeTab === 'ren') {
            // Different query structure for rentals
            baseQuery = `SELECT u.rnt_rqst_num, u.rnt_code, u.client, u.payreq_id, u.id AS rentdetailsid,u.payment_status, t.id AS rentid, s.organisation, t.type, t.purpose,t.ttl_rate AS totalratereq, u.rate AS particularrate, a.pname, b.spname,q.fullname, z.payreq_dt, z.request_for FROM fin_payment_request_rent_details u
            LEFT JOIN fin_payment_request_rent t ON t.id = u.last_rnt_req_id
            LEFT JOIN fin_all_pay_request z ON t.payreq_id = z.pay_request_id
            LEFT JOIN prj_organisation s ON s.id = t.org_id
            LEFT JOIN prj_project a ON u.p_id = a.id
            LEFT JOIN prj_subproject b ON u.sp_id = b.id
            LEFT JOIN mstr_emp q ON q.id = z.payreq_by_id
            WHERE u.payment_status = '0' 
            AND z.payreq_status = '1' 
            AND u.rnt_bank_payment_sts = '0' 
            AND z.payreq_dt > '2025-01-01'`;
            
            if (organisation!='') {
                baseQuery += ` AND t.org_id = '${organisation}'`;
            }
            if (req_no != '') baseQuery += ` AND u.rnt_rqst_num = '${req_no}'`;
            if (req_amount != '') baseQuery += ` AND u.rate = '${req_amount}'`;
            baseQuery += ` AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rnt_rqst_num )`;
            
        } else if (activeTab === 'optr') {
            baseQuery = `SELECT u.rqstno,u.pay_request_id, u.id AS optrdetails_mainId, u.payment_status, u.rqst_amount, t.id AS optr_payid, o.organisation, m.fullname, p.pname, sp.spname,z.payreq_dt, z.request_for, z.pr_num, optr.id AS optrmstrId, optr.operatorname, optr.operatorid FROM prj_optr_payrqst u 
            LEFT JOIN fin_payment_request t ON t.id = u.pay_request_id 
            LEFT JOIN fin_all_pay_request z ON t.id = z.pay_request_id 
            LEFT JOIN prj_optr_master optr ON u.operatorid = optr.operatorid 
            LEFT JOIN prj_organisation o ON o.id = z.organisation_id
            LEFT JOIN mstr_emp m ON t.reqbyid = m.id
            LEFT JOIN prj_project p ON u.projectid = p.id
            LEFT JOIN prj_subproject sp ON u.subprojectid = sp.id
            WHERE u.payment_status = '0' AND z.payreq_status = '1' AND u.opr_bank_payment_sts = '0' AND z.payreq_dt > '2025-01-01'`;
            
            if (organisation!='') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no != '') baseQuery += ` AND u.rqstno = '${req_no}'`;
            if (req_amount != '') baseQuery += ` AND u.rqst_amount = '${req_amount}'`;
            
            baseQuery += `AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rqstno)`;
            
        } else if (activeTab === 'supTra') {
            baseQuery = ` SELECT x.*, x.id AS reqid, y.fullname, z.*, s.organisation FROM fin_payment_request x JOIN mstr_emp y ON x.reqbyid = y.id JOIN fin_all_pay_request z ON x.id = z.pay_request_id LEFT JOIN prj_organisation s ON s.id = z.organisation_id WHERE x.status = '1'  AND z.payreq_status = '1'  AND z.payment_status = '2'   AND z.payreq_dt >= '2025-01-01' AND z.request_for = 'Supplier' AND  EXISTS ( SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num )  `;

            if (organisation != '') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }

            baseQuery += " AND z.pay_request_id IN ('17290','17291','17279') ";
        }

        baseQuery += " ORDER BY z.id DESC"; // Ensure consistent ordering

        console.log("Generated Query:", baseQuery);

        $.ajax({
            url: "get_data_allpending.php",
            method: "POST",
            data: {
                query: baseQuery,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
            },
            beforeSend: function() {
                $('tbody').html(`
                <div id="preloader-background">
                    <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                    <svg id="centre-logo" width="0.833in" height="0.931in">
                        <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                    </svg>
                </div>
            `);
            },
            // success: function(data) {
            //     console.log(obj.tbl);
            //     const obj = JSON.parse(data);
            //     $('#fintbody').html(obj.tbl);
            //     $('#rows_countfin').html(obj.pgHtml);
            //     $('#hidenpageiname').val(obj.pagneNum);
            // }
            success:function(data){

    console.log(data);

    var obj = JSON.parse(data);

    console.log(obj.tbl);

    $("#fintbody").html(obj.tbl);

    console.log($("#fintbody").html());

}
        });
    }

    function fetch_bodyFin(current, start, pgNm) {
        const limit = $('#maxRowsFin').val();
        const organisation = $('#organisation_fin').val();
        const req_no       = $('#req_no_fin').val();
        const req_amount   = $('#req_amount_fin').val();
        
        const pageformhidden = $("#hidenpageiname").val();
        if (arguments.length > 2 && pgNm !== '' && pgNm !== null) {
            updateFinanceFilters(pgNm);
        }
        //pgNm = pgNm || pageformhidden; 

        const activeTab = pgNm || pageformhidden; // Default to hidden page name if not provided

        console.log("Page Name:", pgNm);
        console.log("Organisation:", organisation);

        let baseQuery = `
        SELECT x.*, x.id AS reqid, y.fullname, z.*, s.organisation
        FROM fin_payment_request x
        JOIN mstr_emp y ON x.reqbyid = y.id
        JOIN fin_all_pay_request z ON x.id = z.pay_request_id
        LEFT JOIN prj_organisation s ON s.id = z.organisation_id
        WHERE x.status = '1' 
        AND z.payreq_status = '1' 
        AND z.payment_status = '0' 
        AND z.bank_payment_sts = '0' 
        AND z.payreq_dt >= '2025-01-01'
        AND NOT EXISTS (
            SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num
        )
    `;

        // Apply condition based on page name
        if (activeTab === 'sup') {
            baseQuery += " AND z.request_for = 'Supplier'";
            if (organisation!='') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }
        } else if (activeTab === 'vend') {
            baseQuery += " AND z.request_for = 'Vendor'";
            if (organisation!='') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }

        } else if (activeTab === 'trans') {
            baseQuery += " AND z.request_for = 'Transporter'";
            if (organisation!='') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }
        } else if (activeTab === 'othr') {
            baseQuery += " AND z.request_for = 'Others'";
            if (organisation!='') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }
        } else if (activeTab === 'ren') {
            // Different query structure for rentals
            baseQuery = `SELECT u.rnt_rqst_num, u.rnt_code, u.client, u.payreq_id, u.id AS rentdetailsid,u.payment_status, t.id AS rentid, s.organisation, t.type, t.purpose,t.ttl_rate AS totalratereq, u.rate AS particularrate, a.pname, b.spname,q.fullname, z.payreq_dt, z.request_for FROM fin_payment_request_rent_details u
            LEFT JOIN fin_payment_request_rent t ON t.id = u.last_rnt_req_id
            LEFT JOIN fin_all_pay_request z ON t.payreq_id = z.pay_request_id
            LEFT JOIN prj_organisation s ON s.id = t.org_id
            LEFT JOIN prj_project a ON u.p_id = a.id
            LEFT JOIN prj_subproject b ON u.sp_id = b.id
            LEFT JOIN mstr_emp q ON q.id = z.payreq_by_id
            WHERE u.payment_status = '0' 
            AND z.payreq_status = '1' 
            AND u.rnt_bank_payment_sts = '0' 
            AND z.payreq_dt > '2025-01-01'`;
            
            if (organisation!='') {
                baseQuery += ` AND t.org_id = '${organisation}'`;
            }
            if (req_no != '') baseQuery += ` AND u.rnt_rqst_num = '${req_no}'`;
            if (req_amount != '') baseQuery += ` AND u.rate = '${req_amount}'`;
            baseQuery += ` AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rnt_rqst_num )`;
            
        } else if (activeTab === 'optr') {
            baseQuery = `SELECT u.rqstno,u.pay_request_id, u.id AS optrdetails_mainId, u.payment_status, u.rqst_amount, t.id AS optr_payid, o.organisation, m.fullname, p.pname, sp.spname,z.payreq_dt, z.request_for, z.pr_num, optr.id AS optrmstrId, optr.operatorname, optr.operatorid FROM prj_optr_payrqst u 
            LEFT JOIN fin_payment_request t ON t.id = u.pay_request_id 
            LEFT JOIN fin_all_pay_request z ON t.id = z.pay_request_id 
            LEFT JOIN prj_optr_master optr ON u.operatorid = optr.operatorid 
            LEFT JOIN prj_organisation o ON o.id = z.organisation_id
            LEFT JOIN mstr_emp m ON t.reqbyid = m.id
            LEFT JOIN prj_project p ON u.projectid = p.id
            LEFT JOIN prj_subproject sp ON u.subprojectid = sp.id
            WHERE u.payment_status = '0' AND z.payreq_status = '1' AND u.opr_bank_payment_sts = '0' AND z.payreq_dt > '2025-01-01'`;
            
            if (organisation!='') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no != '') baseQuery += ` AND u.rqstno = '${req_no}'`;
            if (req_amount != '') baseQuery += ` AND u.rqst_amount = '${req_amount}'`;
            
            baseQuery += `AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rqstno)`;
            
        } else if (activeTab === 'supTra') {
            baseQuery = ` SELECT x.*, x.id AS reqid, y.fullname, z.*, s.organisation FROM fin_payment_request x JOIN mstr_emp y ON x.reqbyid = y.id JOIN fin_all_pay_request z ON x.id = z.pay_request_id LEFT JOIN prj_organisation s ON s.id = z.organisation_id WHERE x.status = '1'  AND z.payreq_status = '1'  AND z.payment_status = '2'   AND z.payreq_dt >= '2025-01-01' AND z.request_for = 'Supplier' AND  EXISTS ( SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num )  `;

            if (organisation != '') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }

            baseQuery += " AND z.pay_request_id IN ('17290','17291','17279') ";
        }

        baseQuery += " ORDER BY z.id DESC"; // Ensure consistent ordering

        console.log("Generated Query:", baseQuery);

        $.ajax({
            url: "get_data_allpending.php",
            method: "POST",
            data: {
                query: baseQuery,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
            },
            beforeSend: function() {
                $('tbody').html(`
                <div id="preloader-background">
                    <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                    <svg id="centre-logo" width="0.833in" height="0.931in">
                        <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                    </svg>
                </div>
            `);
            },
            // success: function(data) {
            //     console.log(obj.tbl);
            //     const obj = JSON.parse(data);
            //     $('#fintbody').html(obj.tbl);
            //     $('#rows_countfin').html(obj.pgHtml);
            //     $('#hidenpageiname').val(obj.pagneNum);
            // }
            success:function(data){

    console.log(data);

    var obj = JSON.parse(data);

    console.log(obj.tbl);

    $("#fintbody").html(obj.tbl);

    console.log($("#fintbody").html());

}
        });
    }
function onExpReqRowCheck(chk) {

            let checkedRows = $('.finance-row-chk:checked');

            // alert(checkedRows);

            if (checkedRows.length > 10) {
                alert("Maximum 10 records can be selected.");
                chk.checked = false;
                return false;
            }

            // Update Select All checkbox state
            let totalRows = $('.finance-row-chk:not(:disabled)').length;
            let totalChecked = $('.finance-row-chk:checked').length;
            $('#selectAllExpReq').prop('checked', totalRows === totalChecked);
        }


        function toggleSelectAllExpReq(obj) {
            $('.finance-row-chk').prop('checked', false);
            if ($(obj).is(':checked')) {
                let count = 0;
                $('.finance-row-chk:not(:disabled)').each(function() {
                    if (count < 10) {
                        $(this).prop('checked', true);
                        count++;
                    }
                });

                if ($('.finance-row-chk:not(:disabled)').length > 10) {
                    //alert("Only first 10 records can be selected.");
                }

            } else {
                $('.finance-row-chk').prop('checked', false);
            }
        }


        function validateAndPrepareExpReqPayment() {
            // alert("hiiiiiiiiiiiii");
            let checkedRows = $('.finance-row-chk:checked');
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
            let fin_all_pay_ids = [];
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
                fin_all_pay_ids.push($(this).data('fin_all_pay_id'));
                reqNos.push($(this).data('reqno'));
            });

            if(!sameOrg){
                alert('All selected records should belong to the same Organization.');
                return false;
            }

            // for sigle or multiple both case work
            selectedFinanceData = {
                ids: ids.join(','),       
                fin_all_pay_ids: fin_all_pay_ids.join(','),       
                reqNos: reqNos.join(','), // for single: "E/PR9" | Multiple: "E/PR9,E/PR96"
                orgId: orgId,
                reqfor: 'Supplier',
                mode: 'online'
            };

            paymentDetailsfunction(); 

            return true;
        }


        function paymentDetailsfunction() {
            var action_data = '';
            if(selectedFinanceData.reqfor == "Supplier"){
                action_data = "show_details_Finance";
            }
            $.ajax({
                type: 'POST',
                url: 'Checkpayments.php',
                data: {
                    action: 'checkPaymentStatus',
                    rqNumbers: selectedFinanceData.reqNos, 
                    reqfor: selectedFinanceData.reqfor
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
                            req_ids: selectedFinanceData.ids,
                            finpay_ids: selectedFinanceData.fin_all_pay_ids,
                            reqNos: selectedFinanceData.reqNos,
                            orgId: selectedFinanceData.orgId,
                            reqfor: selectedFinanceData.reqfor,
                            mode: selectedFinanceData.mode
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

        function paymentfunction(payDetails, orgId, modulename, tablename, event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        if (!confirm("Are you sure you want to process these payments?")) {
            return; 
        }


        // alert(payDetails);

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
            url:      "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/finance_btch_payment/payment_online_canara_update.php",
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