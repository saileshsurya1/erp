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
        //------- Process Payment Validation -------
        /* let selectedExpenseData = {};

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

            selectedExpenseData = {
                ids: ids,
                reqNos: reqNos,
                orgId: orgId,
                reqfor: 'Expense',
                mode: 'online'
            };

            paymentDetailsfunction(); //-- For show 

            return true;
        } */

        //------- Process Payment Validation -------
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
        function fetch_bodyexpreq(current, start, pgNm) {
            var limit = $('#maxRows').val();
            var organisation = $('#organisation').val();
            var req_number = $('#req_number').val();
            var req_to = $('#req_to').val();
            var req_amount = $('#req_amount').val();
            var query = "<?php echo $query; ?>";
            if (pgNm == '') {
                //pgNm = "<?php //echo $_SESSION['pageName']; ?>";
                var pageformhidden = $("#hidenpageiname").val();
                pgNm = pageformhidden;
            }
            if (organisation != '') {
                query += " AND x.`prj_org_id` = '" + organisation + "' ";
            }
            if (req_number != '') {
                query += " AND x.req_no  Like '" + req_number + "' ";
            }
            if (req_to != '') {
                query += " AND x.req_for  ='" + req_to + "'";
            }
            if (req_amount != '') {
                query += " AND x.total_amount  ='" + req_amount + "'";
            }
            sortby = " ORDER BY `x`.`id` DESC ";
            query += sortby;
            console.log(query);
            $.ajax({
                url: "get_data_allpending.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    pageName: pgNm,
                    start: start,
                },
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    console.log(obj);
                    $('#dk').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']); 
                    $('#hidenpageiname').val(obj['pagneNum']);
                    
                    
                }
            })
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
        /* function paymentDetailsfunction() {
            $.ajax({
                type: 'POST',
                url: 'Checkpayments.php',
                data: {
                    action: 'checkPaymentStatus',
                    rqNumbers: selectedExpenseData.reqNos,
                    reqfor: selectedExpenseData.reqfor
                },
                traditional: true,
                dataType: 'json',
                success: function(response) {
                    
                    $('#payment_request_details').modal('show');

                    if (response.status === 'paid') {
                        // 💡 Sabhi paid numbers ko comma (,) se alag karke dikhane ke liye
                        var paidList = response.paidNumbers.join(', ');

                        $("#payment_request_details .payment_details_body").html(
                            "<center><h4 class='text-warning' style='padding: 20px;'>This payment request is already paid!<br><br>" +
                            "Request No: <b style='color: #d9534f;'>" + paidList + "</b><br><br>" +
                            "Please check the report and refresh the page.</h4></center>"
                        );
                        return; 
                    }

                    // ✅ Agar koi paid nahi mila, toh normal process chalega
                    $.ajax({
                        type: 'POST',
                        url: 'requestdetails.php',
                        data: {
                            ids: selectedExpenseData.ids,
                            reqNos: selectedExpenseData.reqNos,
                            orgId: selectedExpenseData.orgId,
                            reqfor: selectedExpenseData.reqfor,
                            mode: selectedExpenseData.mode
                        },
                        traditional: true,
                        success: function(html) {
                            $('#payment_request_details .payment_details_body').html(html);
                        }
                    });
                },
                error: function() {
                    alert('Unable to verify payment status. Please try again.');
                }
            });
        } */
        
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