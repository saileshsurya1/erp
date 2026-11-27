<script>
    $(document).ready(function() {
        $("#vendornm").change(function() {
            var vndrid = $(this).val();
            vendorChangFun(vndrid);
        });
        $("#prjnm").change(function() { // This is i am getting subprojet based on the project
            var vndr = $("#vendornm").val();
            var prjid = $("#prjnm").val();
            prjChangeFun(vndr, prjid);
        });
        $("#subPrj").change(function() {
            var vndr = $("#vendornm").val();
            var Suproject_id = $("#subPrj").val();
            var project_id = $("#prjnm").val();
            subprjChangeFun(vndr, Suproject_id, project_id);
        });

        $('#jobodrval').on('click', function(event) {
            // Prevent the default behavior of the input field
            event.preventDefault();
            var joNo = $("#jobodrnum").val();
            // Check if joNo is empty
            if (joNo !== '') {
                // Proceed to show the modal
                $("#invdtlmodbdy").html('Your Request is in the way. Please wait....');
                $("#invdtlmodhead").html('Your Request is in the way. Please wait....');

                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment_includes/joborder_details.php",
                    data: {
                        jobid: joNo
                    },
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                    },
                    cache: false,
                    success: function(html) {
                        $("#Loader").html('');
                        $("#invdtlmodhead").empty().html('Job Order Details');
                        $("#invdtlmodbdy").empty().html(html);
                        $("#myModal2").modal('show'); // Show the modal
                    },
                });
            } else {
                alert('Please Select Job Order Number 1st... !');
                $("#invdtlmodbdy").html('Invalid Request');
                $("#invdtlmodhead").html('Please Select Job Order Number first');
                $('#myModal2').modal('hide'); // Close the modal if it's open
            }
        });
        $('#joCashValue').on('click', function(event) {
            // Prevent the default behavior of the input field
            event.preventDefault();
            var joNo = $("#jobodrnum").val();
            // Check if joNo is empty
            if (joNo !== '') {
                // Proceed to show the modal
                $("#invdtlmodbdy").html('Your Request is in the way. Please wait....');
                $("#invdtlmodhead").html('Your Request is in the way. Please wait....');

                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                    data: {
                        action:'JoValueClassfificatoin',
                        joNo: joNo,
                        joValue: $("#jobodrval").val(),
                    },
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                    },
                    cache: false,
                    success: function(html) {
                        $("#Loader").html('');
                        $("#invdtlmodhead").empty().html('Job Order Value Classification Details');
                        $("#invdtlmodbdy").empty().html(html);
                        $("#myModal2").modal('show'); // Show the modal
                    },
                });
            } else {
                alert('Please Select Job Order Number 1st... !');
                $("#invdtlmodbdy").html('Invalid Request');
                $("#invdtlmodhead").html('Please Select Job Order Number first');
                $('#myModal2').modal('hide'); // Close the modal if it's open
            }
        });

        // BMS modal code

    });

    function extractInteger(input) {
        const result = input.match(/\d+/);
        return result ? result[0] : ''; // Return the first match or an empty string if none found
    }

    function vendorChangFun(vndrid) {
        Callreset('V1');
        if (vndrid != "") {
            $.ajax({ //This part will return the project list and vendor Credit Limit
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'getProject&value',
                    vendornm: vndrid,
                    pageType: $("#EditpageId").val(),
                },
                type: 'POST',
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                success: function(response) {
                    $("#Loader").html('');
                    var resp = JSON.parse(response);
                    var crditl = resp.crdtlmt;
                    if (crditl == 'NA') crditl = 0;
                    if (parseFloat(crditl) > 0) {
                        crditl = parseFloat(crditl).toFixed(2);
                        crditl += ' Cr';
                    }
                    $("#vndCrlimitValue").val(crditl);
                    $("#VendorcrlimitID").val(resp.crdtlmtid);

                    $("#prjnm").html(resp.prjnames);
                    $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype=' + "vendor" + '&id=' + vndrid + '&subtype=' + 2).fadeIn('fast');
                    $("#subPrj").html("<option value=''> --- Select Sub-Project --- </option>");
                }
            });

            $.ajax({ // This part will return you the Inpgoregss amount vendor basis and Debit credit balance
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'totalamtreqVendorBasis',
                    vnd_id: vndrid,
                    pageType: $("#EditpageId").val(),
                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                type: 'POST',
                success: function(response) {
                    $("#Loader").html('');
                    var parsedResponse = JSON.parse(response);
                    var DirectDebitPendingPay = parsedResponse.DirectDebitPendingPay; // Direct Debit Payment JO with Ledger & Ledger
                    var ReqPendingAmountAdj = parsedResponse.ReqPendingAmountAdj; // Adjustment Entry Pending (Work Vendor)
                    var ReqPendingAmountJrnlExp = parsedResponse.ReqPendingAmountJrnlExp; // Journal Expense Payment Pending (Work Vendor)
                    var TotPendingPayReq = parsedResponse.TotPendingPayReq; // Payment request pending (Vendor & Work Vendor)
                    var TotPendingPayAssign = parsedResponse.TotPendingPayAssign; // Payment Assignment Pending (Vendor & Work Vendor)
                    var TotPending4BankImport = parsedResponse.TotPending4BankImport; // Pending for banking Import (Approved PayReq - Assign Approved Payments)
                    var debitCrdit = parsedResponse.debitCrdit; // Overall Debit Credit balance (payments & Invoices for the Vendor)
                    var TotInprocss4Vendor = parsedResponse.TotInprocss4Vendor; // (PaymentReq Pending + Assignment Pending)
                    var VendBalance = parsedResponse.VendBalance; // (PaymentReq Pending + Assignment Pending)

                    var vnd_cr_limit = $("#vndCrlimitValue").val();

                    vend_balance = Number(vnd_cr_limit) + Number(VendBalance);
                    if (debitCrdit == 0) {
                        debitCreditFrmted = parseFloat(debitCrdit).toFixed(2); // No prefix for 0
                    } else if (debitCrdit > 0) {

                        debitCrdit = parseFloat(debitCrdit).toFixed(2); // Format to 2 decimal places
                        debitCreditFrmted = debitCrdit + ' Cr'; // Append 'Cr' for positive balance
                    } else {
                        debitCreditFrmted = Math.abs(debitCrdit); // Absolute value for negative numbers
                        debitCreditFrmted = parseFloat(debitCreditFrmted).toFixed(2); // Format to 2 decimal places
                        debitCreditFrmted += ' Dr'; // Append 'Dr' for negative balance
                    }

                    if (TotInprocss4Vendor == 0) {
                        TotInprocss4Vendor = parseFloat(TotInprocss4Vendor).toFixed(2);
                    } else {
                        let suffix2 = ' Dr';
                        TotInprocss4Vendor = parseFloat(TotInprocss4Vendor).toFixed(2) + suffix2;
                    }

                    $("#dt_cr_bal").val(debitCreditFrmted);
                    $("#vdt_cr_bal").val(debitCrdit);
                    $("#totInprocessVend").val(TotInprocss4Vendor);
                    $("#pendingtoApprove").val(TotPendingPayReq);
                    $("#pendingtoAsign").val(TotPendingPayAssign);
                    $("#bankimport").val(TotPending4BankImport);
                    $("#AdjPending").val(ReqPendingAmountAdj);
                    $("#JrnlExpPending").val(ReqPendingAmountJrnlExp);
                    $("#directDbitJoL").val(DirectDebitPendingPay);

                    $("#balance_vend").val(vend_balance);
                    let formattedBalance = Math.abs(vend_balance); // Absolute value for balance
                    formattedBalance = parseFloat(formattedBalance).toFixed(2); // Format to 2 decimal places
                    let suffix = vend_balance < 0 ? ' Dr' : ' Cr'; // Add suffix based on balance
                    formattedBalance += vend_balance === 0 ? '' : suffix; // No suffix if balance is 0
                    $("#balance_vend_Sw").val(formattedBalance);
                }
            })



        } else {
            $("#VendorcrlimitID").val('');
            $("#vndCrlimitValue").val('');
            $("#ptype").val('');
            $("#prjnm").html("<option value=''> --- Select Project --- </option>");
            $("#subPrj").html("<option value=''> --- Select Sub-Project --- </option>");
        }
    }

    function prjChangeFun(vndr, prjid) {
        Callreset('P1')
        if (prjid != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'Get_Subprojects',
                    prjnm: prjid,
                    pageType: $("#EditpageId").val(),
                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                type: 'POST',
                success: function(response) {
                    $("#Loader").html('');
                    var data = JSON.parse(response);
                    $("#subPrj").html(data.options);
                    $("#ptype").val(data.ptype);
                    // $("#org_name_id").val(data.OrgId);
                }
            });

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'getProjectReportValueNew',
                    p_id: prjid,
                    pageType: $("#EditpageId").val(),
                    requestType: 'Vendor'
                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                type: 'POST',
                success: function(response) {
                    $("#Loader").html('');

                    // Parse the JSON response
                    var parsedResponse = JSON.parse(response);

                    // ==========================================
                    // 1. PROJECT DETAILS (From ProjectDtls array)
                    // ==========================================
                    $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
                    $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
                    $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
                    $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);

                    // ==========================================
                    // 2. THE MAIN TOTALS (From totals array)
                    // ==========================================
                    // Your A, B, C, D metrics
                    $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
                    $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                    $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
                    $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026
                    $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                    $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);

                    // The Overall Balances
                    $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
                    $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);

                    // The Dr/Cr Balances
                    $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
                    $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);

                    // Total Paid Amount (Mapped to our new G_ApprovedAssignment variable)
                    $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);

                    // ==========================================
                    // 3. DEBUG LEDGER SAVING (For Note 2!)
                    // ==========================================
                    // Instead of just saving the supplier arrays, we now save the ENTIRE debug ledger 
                    // to sessionStorage. This way, when the user clicks on A, B, C, or D, you can 
                    // easily pull this data to show them the exact Request IDs in your HTML modal/table!
                    sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                }
            });
        } else {
            $("#org_name_id").val('');
            $("#subPrj").html('<option value=""> --- Select Sub-Project --- </option>');
            $("#subprj_value").val('');
            $("#SprjCrL").val('');
            $("#SprjCrLId").val('');
            $("#BalanceAmountSubprj").val('');
            $("#sprjReqApvAmount").val('');
            $("#sprjReqPendingAmount").val('');
            $("#jobodrnum").html('<option value=""> --- Select Job Order --- </option>');
            $("#jobCrlimit").val('');
            $("#jobodrval").val('');
            $("#joCashValue").val('');
            $("#workval").val('');
            $("#invcval").val('');
            $("#prosAmnt").val('');
            $("#paidamt").val('');
            $("#amtpend").val('');
            $("#ptype").val('');
        }
    }

    function subprjChangeFun(vndr, Suproject_id, project_id) {
        Callreset('S1')
        if (Suproject_id != "") {

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'get_Jo_list',
                    Sp_id: Suproject_id,
                    p_id: project_id,
                    v_id: vndr,
                    pageType: $("#EditpageId").val(),
                },
                type: 'POST',
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                success: function(response) {
                    $("#Loader").html('');
                    $("#jobodrnum").html(response); // Append options
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error: ', status, error);
                }
            });

        } else {
            Callreset('S1')
        }
    }

    function extractDetails(usrtype, clickedInputField) {
        var VendorcrlimitID = $("#VendorcrlimitID").val();
        var jocrlimid = $("#jocrlimid").val();
        var vnd_id = $('#vendornm').val();
        var j_o_no = $('#jobodrnum').val();
        var p_no = $('#prjnm').val();

        var action = "";
        var variable1 = '';
        var variable2 = '';
        var variable3 = '';
        var variable4 = '';
        var variable5 = '';
        var variable7 = '';
        var variable6 = '';

        if (clickedInputField != 'getSubdetails') {
            $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        } else {
            $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        }

        if (clickedInputField === 'Vcrlimit') {
            action = "crlDtlsSri";
            variable1 = VendorcrlimitID;

        } else if (clickedInputField === 'invcval') {
            action = "vendinvoices";
            variable1 = vnd_id;
            variable2 = j_o_no;
            variable3 = p_no;

        } else if (clickedInputField == 'jobCrlimit') {
            action = "crlDtlsSri";
            variable1 = jocrlimid;

        } else if (clickedInputField == 'jobodervalue') {
            action = "jobodervalue";
            variable1 = vnd_id;
            variable2 = j_o_no;

        } else if (clickedInputField == 'SubPrjCrlView') {
            action = "SubPrjCrlView";
            variable1 = $('#SprjCrLId').val();
            variable2 = p_no;
            variable3 = $('#subPrj').val();

        } else if (clickedInputField == 'sprjDtlsview') {
            action = "sprjDtlsview";
            variable1 = p_no;
            
            variable3 = $("#totInprcesAmntSubprjwise").val();
            variable4 = $("#totPenPayreqSubprjWise").val();
            variable5 = $("#totPenPayAsignSubprjWise").val();
            variable6 = $("#totPenBankImpSubprjWise").val();
            variable2 = $('#H_PendingChequeEntry').val();
            variable7 = $('#I_ApprovedChequeEntryNotIssued').val();

        } else if (clickedInputField == 'sprjDRCRDtlsview') {
            action = "sprjDRCRDtlsview";
            variable1 = p_no;
            variable2 = $('#subPrj').val();
            variable3 = $('#sprjOveralCollection').val(); //this varible name are not realted to it's name
            variable4 = $('#sprjDRCRbalance').val(); //this varible name are not realted to it's name
            variable5 = $('#sprjOveralPaidAmount').val(); //this varible name are not realted to it's name            

        } else if (clickedInputField == 'getSubdetails') {
            action = "getSubdetails";
            variable1 = p_no;
            variable2 = $('#subPrj').val();
            variable3 = usrtype;
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: action,
                variable1: variable1,
                variable2: variable2,
                variable3: variable3,
                variable4: variable4,
                variable5: variable5,
                variable6: variable6,
                variable7: variable7,
                pageType: $("#EditpageId").val(),
                requestType: 'Vendor'
            },

            success: function(res) {
                if (clickedInputField == 'getSubdetails') {
                    $("#invdtlmodhead3").html("Details view ");
                    $("#invdtlmodbdy3").empty().html(res);
                } else {
                    $("#invdtlmodbdy").empty().html(res);
                    if (clickedInputField == "Vcrlimit") {
                        $("#invdtlmodhead").html('Vendor Credit Limit Details');
                    } else if (clickedInputField == "jobCrlimit") {
                        $("#invdtlmodhead").html('Job Order Credit Limit Details');
                    } else if (clickedInputField == "SubPrjCrlView") {
                        $("#invdtlmodhead").html('Sub-Project Credit Limit Details');
                    } else if (clickedInputField == "sprjDtlsview") {
                        $("#invdtlmodhead").html("Details view of Sub-Project's  Inprocess Amount ");
                    } else if (clickedInputField == 'jobodervalue') {
                        $("#invdtlmodhead").html('Job Oder Details View ');
                    } else if (clickedInputField == 'sprjDRCRDtlsview') {
                        $("#invdtlmodhead").html('Project & Sub-project Wise Debit / Credit Balance ');
                    } else if (clickedInputField == 'invcval') {
                        $("#invdtlmodhead").html('Approved Vendor Invoice Details ');
                    }
                }

            }
        });
    }

    function extractDetails2(button) {
        var invid = $(button).siblings('.inv_id').val();

        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'vendInvDtls',
                invid: invid,
                pageType: $("#EditpageId").val(),
            },
            success: function(res) {
                $("#invdtlmodbdy3").empty().html(res);

            }
        });
    }

    function ImpsDetailsModal(usrtype, clickedInputField) {

        $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var j_o_no = $('#jobodrnum').val();
        var vnd_id = $('#vendornm').val();
        var resButNotApprv = '';
        var penToAssign = '';
        var totInprocessAmount = '';
        var penToBankingImport = '';
        var adjEntry = $("#AdjPending").val();
        var JournalExp = $("#JrnlExpPending").val();
        var variable1 = '';
        var variable2 = '';
        var variable3 = '';

        if (clickedInputField == 'vendorWiseDetails') {
            action = "vendorWiseDetails";
            resButNotApprv = $("#pendingtoApprove").val();
            penToAssign = $("#pendingtoAsign").val();
            totInprocessAmount = $("#totInprocessVend").val();
            penToBankingImport = $("#bankimport").val();
            variable1 = adjEntry;
            variable2 = JournalExp;
            variable3 = $("#directDbitJoL").val();
            $("#invdtlmodhead").html('Total Inprocess Amount Details');
        } else if (clickedInputField == 'JoWiseDetailsView') {
            action = "JoWiseDetailsView";
            resButNotApprv = $("#JoWisPayrqPen").val(); // Total Payment request pending Jo wise
            penToAssign = $("#JoWisPayAssignPen").val(); // Total amount Assignment Pending Jo wise
            penToBankingImport = $("#bnkingImpPending").val(); // Banking import pending jo wise
            totInprocessAmount = $("#prosAmnt").val(); // Total inprocess amount Jo Wise
            variable2 = $("#directDbitJo").val(); // Total pending direct debit payment amount Jo Wise
            variable3 = $("#discountingJo").val(); // Total pending Discounting payment amount Jo Wise
            $("#invdtlmodhead").html('Job Order Wise:Total In-process Amount');
            
        } else if (clickedInputField == 'bmsWiseDetails') {
            action = "bmsWiseDetails";

            resButNotApprv = $("#totalPendingAmount").val(); // bms wise request pending amount
            penToBankingImport = $("#bankingImportPending").val(); // bms wise banking import pending amount
            penToAssign = $("#AssignPendingAmount").val(); // bms wise Assign pending amount
            totInprocessAmount = $("#inprocess_amount").val(); // bms wise total in_process amount
            variable1 = $("#work_desc").val(); // Selected work name  
            variable2 = $("#subprjid").val(); // selected subproject id
            $("#invdtlmodhead").html('BMS Wise: Total Inprocess Amount Details');
        }

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: action,
                vnd_id: vnd_id,
                j_o_no: j_o_no,
                resButNotApprv: resButNotApprv,
                penToAssign: penToAssign,
                penToBankingImport: penToBankingImport,
                totInprocessAmount: totInprocessAmount,
                variable1: variable1,
                variable2: variable2,
                variable3: variable3,
                pageType: $("#EditpageId").val(),
            },
            success: function(res) {
                $("#invdtlmodbdy").html(res);
            }
        });
    }

    function DetailsViewofThis(Types, category) {


        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var vnd_id = $('#vendornm').val();
        var JoId = $('#jobodrnum').val();
        var p_no = $('#prjnm').val();
        var sp_no = $('#subPrj').val();
        var bmsid = '';
        if ($('#bmsid').length) {
            bmsid = $('#bmsid').val();
        }

        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                p_no: p_no,
                sp_no: sp_no,
                vnd_id: vnd_id,
                JoId: JoId,
                bmsid: bmsid,
                pageType: $("#EditpageId").val(),
                requestType:'Vendor',
            },
            success: function(res) {
                $("#invdtlmodbdy3").html(res);
            }
        });
    }

    function showvendorledger() {
        var vnd_id = $('#vendornm').val();
        $("#invdtlmodhead").html("Please Wait for a While...");
        $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: "showvendorledgerstmt",
                cust_id: vnd_id,
                pageType: $("#EditpageId").val(),
            },
            success: function(res) {
                $("#invdtlmodhead").html("Vendor Ledger Statement");
                $("#invdtlmodbdy").html(res);
            }
        });
    }

    function getJODetails(J_o_no, p_id, Sp_id, v_id) {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            data: {
                action: 'jo_details',
                j_no: J_o_no,
                p_id: p_id,
                Sp_id: Sp_id,
                v_id: v_id,
                pageType: $("#EditpageId").val(),
            },
            type: 'POST',
            success: function(response) {
                var resp = JSON.parse(response);
                $("#jobodrval").val(resp.jobOrderValue);
                $("#joCashValue").val(resp.jobOrderCashValue);
                var uniCode = resp.uniCode;
                var joborder_type = resp.joborder_type;
                $("#org_name_id").val(resp.orgId);
                
                getbmsdetails(J_o_no, uniCode, p_id, Sp_id, v_id, joborder_type);
            }
        });
    }

    function getbmsdetails(J_o_no, uniCode, p_id, Sp_id, v_id, joborder_type) {
        var EditpageId = $("#EditpageId").val();
        // alert(EditpageId)
        getJODetailsAmount(J_o_no, uniCode, p_id, Sp_id, v_id, joborder_type)
        if (J_o_no != "" && uniCode != "" && joborder_type != "" && Sp_id != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/get_subprj.php",
                data: {
                    action: 'get_bmsDetails',
                    jonum: J_o_no,
                    Sp_id: Sp_id,
                    jo_unqcd: uniCode,
                    joborder_type: joborder_type,
                    pageType: EditpageId,
                },
                type: 'POST',
                success: function(resp) {
                    var resp = $.trim(resp);

                    $("#showSubPrj").html(resp);

                }
            });
        } else {
            $("#showSubPrj").html("");
        }
    }

    function getJODetailsAmount(J_o_no, uniCode, p_id, Sp_id, v_id, joborder_type) {
        var type = $('#emergency').val();
        if (J_o_no != '') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'inv_amnt',
                    j_o_no: J_o_no,
                    p_no: p_id,
                    vnd_id: v_id,
                    joborder_type: joborder_type,
                    pageType: $("#EditpageId").val(),
                },
                type: 'POST',
                 success: function(response) {
                    var parsedResponse = JSON.parse(response);

                    // Assigning parsed values and ensuring default values for null cases
                    var value1 = parsedResponse.value1 || 0; // Default to 0 if null
                    var value3 = parseFloat(parsedResponse.value3) || 0; // Ensure value is a number, default to 0
                    var value4 = parsedResponse.value4; // JO Credit limit ID
                    var value5 = parseFloat(parsedResponse.value5) || 0; // Default to 0 if null
                    var value6 = parseFloat(parsedResponse.value6) || 0; // Default to 0 if null
                    var value7 = parseFloat(parsedResponse.value7) || 0; // Default to 0 if null
                    var value8 = parseFloat(parsedResponse.value8) || 0; // Default to 0 if null
                    var value90 = parseFloat(parsedResponse.value90) || 0; // Ensure it's a number
                    
                    var directDbitJo = parseFloat(parsedResponse.directDbitJo) || 0; // Ensure it's a number
                    var AssignPendingAmountVenJob = parseFloat(parsedResponse.AssignPendingAmountVenJob) || 0;
                    var JObReqPendingAmountV = parseFloat(parsedResponse.JObReqPendingAmountV) || 0;
                    
                    var disReqPending = parseFloat(parsedResponse.DisCounintgReqPending) //// Total Discounting  request pending Jo wise <!--- Only Open for Cash and trade Combine --->
                    
                    
                    var AlertType = parsedResponse.JoCreditLimitAlert;
                    
                    if(AlertType =='1'){
                        alert('This Job Order Number is already canceled or a cancellation has been requested. In this case, the job order credit limit will automatically be considered as zero (0).');
                    }

                    // Setting values in the input fields
                    $("#invcval").val(value1); // Vendor invoice value based on JO
                    $("#jobCrlimit").val(value3.toFixed(2)); // Job order credit limit
                    $("#jocrlimid").val(value4); // Jo Crlimit id
                    $("#workval").val(value5.toFixed(2)); // Job work value
                    $("#JoWisPayrqPen").val(JObReqPendingAmountV.toFixed(2)); // Total Payment request pending Jo wise
                    $("#JoWisPayAssignPen").val(AssignPendingAmountVenJob.toFixed(2)); // Total amount Assignment Pending Jo wise
                    $("#prosAmnt").val(value6.toFixed(2)); // Total in-process amount Job order wise
                    $("#paidamt").val(value7.toFixed(2)); // Total paid amount Job order wise
                    $("#directDbitJo").val(directDbitJo.toFixed(2)); // Total paid amount Job order wise
                    $("#bnkingImpPending").val(value90.toFixed(2)); // Banking import pending JO basis
                    
                    $("#discountingJo").val(disReqPending.toFixed(2)); // Total Discounting  request pending Jo wise

                    var JOValue = parseFloat($("#jobodrval").val()) || 0; // Ensure JOValue is a number
                    var joCashValue = parseFloat($("#joCashValue").val()) || 0; // Ensure JO Cash value is a number
                    var joBalanceChcek = JOValue;  // Replace with  joCashValue if it only check cash if need combine then JOValue
                    // Calculating balance
                    if (type == '1') {
                        var jobalance = joBalanceChcek - (value6 + value7);
                        $("#amtpend").val(jobalance.toFixed(2)); // Balance amount Job Order wise (#Eligible Amount to raise)
                        if (jobalance < 0) {
                            jobalance = Math.abs(jobalance).toFixed(2); // Format to 2 decimal places
                            jobalance += ' Dr'; // Append Dr for negative values
                        } else if (jobalance > 0) {
                            jobalance = jobalance.toFixed(2); // Format to 2 decimal places
                            jobalance += ' Cr'; // Append Cr for positive values
                        } else {
                            jobalance = jobalance.toFixed(2); // Format to 2 decimal places if zero
                        }
                        // Setting formatted jobalance
                        $("#amtpend_Sw").val(jobalance); // Balance amount Job Order wise (#Eligible Amount to raise)
                    } else if (type != '1' && joBalanceChcek < value8) {
                        var jobalance = joBalanceChcek - (value6 + value7);
                        $("#amtpend").val(jobalance.toFixed(2)); // Balance amount Job Order wise (#Eligible Amount to raise)
                        if (jobalance < 0) {
                            jobalance = Math.abs(jobalance).toFixed(2); // Format to 2 decimal places
                            jobalance += ' Dr'; // Append Dr for negative values
                        } else if (jobalance > 0) {
                            jobalance = jobalance.toFixed(2); // Format to 2 decimal places
                            jobalance += ' Cr'; // Append Cr for positive values
                        } else {
                            jobalance = jobalance.toFixed(2); // Format to 2 decimal places if zero
                        }
                        // Setting formatted jobalance
                        $("#amtpend_Sw").val(jobalance); // Balance amount Job Order wise (#Eligible Amount to raise)
                    } else {
                        $("#amtpend").val(value8.toFixed(2)); // Balance amount Job Order wise (#Eligible Amount to raise)

                        if (value8 < 0) {
                            value8 = Math.abs(value8).toFixed(2); // Format to 2 decimal places
                            value8 += ' Dr'; // Append Dr for negative values
                        } else if (value8 > 0) {
                            value8 = value8.toFixed(2); // Format to 2 decimal places
                            value8 += ' Cr'; // Append Cr for positive values
                        } else {
                            value8 = value8.toFixed(2); // Format to 2 decimal places if zero
                        }
                        // Setting formatted value8
                        $("#amtpend_Sw").val(value8); // Balance amount Job Order wise (#Eligible Amount to raise)
                    }
                }
            })
        } else {
            Callreset('J1')
        }
    }

    function gtinamnt() {
        var j_o_no = $('#jobodrnum').val();
        var p_no = $('#prjnm').val();
        var Suproject_id = $("#subPrj").val();
        var vnd_id = $('#vendornm').val();
        getJODetails(j_o_no, p_no, Suproject_id, vnd_id);
    }

    function Callreset(Stype) {
        if (Stype == 'V1') {
            $("#VendorcrlimitID").val('');
            $("#vndCrlimitValue").val('');
            $("#dt_cr_bal").val('');
            $("#prjnm").html("<option value=''> --- Select Project --- </option>");
            $("#org_name_id").val('');
            $("#subPrj").html("<option value=''> --- Select Sub-Project --- </option>");
            $("#subPrj").html('<option value=""> --- Select Sub-Project --- </option>');
            $("#totInprocessVend").val('');
            $("#pendingtoAsign").val('');
            $("#pendingtoApprove").val('');
            $("#balance_vend").val('');
            $("#balance_vend_Sw").val('');
            $("#subprj_value").val('');
            $("#sprjDRCRbalance").val('');
            $("#sprjDRCRbalance_sw").val('');
            $("#SprjCrL").val('');
            $("#ptype").val('');
            $("#BalanceAmountSubprj").val('');
            $("#sprjOveralPaidAmount").val('');
            $("#sprjReqApvAmount").val('');
            $("#sprjReqPendingAmount").val('');
            $("#subprj_Incvalue").val('');
            $("#subprj_Incvalue_SW").val('');
            $("#jobodrnum").html('<option value=""> --- Select Job Order --- </option>');
            $("#jobCrlimit").val('');
            $("#jobodrval").val('');
            $("#joCashValue").val('');
            $("#workval").val('');
            $("#invcval").val('');
            $("#prosAmnt").val('');
            $("#paidamt").val('');
            $("#amtpend").val('');
            $("#amtpend_Sw").val('');
            $("#showSubPrj").html("");
            $("#sprjOveralCollection").val("");
            $("#totInprcesAmntSubprjwise").val("");
            $("#totPenPayreqSubprjWise").val("");
            $("#totPenPayAsignSubprjWise").val("");
            $("#totPenBankImpSubprjWise").val("");
        } else if (Stype == 'P1') {
            $("#org_name_id").val('');
            $("#subPrj").html('<option value=""> --- Select Sub-Project --- </option>');
            $("#subprj_value").val('');
            $("#SprjCrL").val('');
            $("#sprjDRCRbalance").val('');
            $("#sprjDRCRbalance_sw").val('');
            $("#BalanceAmountSubprj").val('');
            $("#sprjOveralPaidAmount").val('');
            $("#sprjReqApvAmount").val('');
            $("#subprj_Incvalue").val('');
            $("#subprj_Incvalue_SW").val('');
            $("#ptype").val('');
            $("#sprjReqPendingAmount").val('');
            $("#jobodrnum").html('<option value=""> --- Select Job Order --- </option>');
            $("#jobCrlimit").val('');
            $("#jobodrval").val('');
            $("#joCashValue").val('');
            $("#workval").val('');
            $("#invcval").val('');
            $("#prosAmnt").val('');
            $("#paidamt").val('');
            $("#amtpend").val('');
            $("#amtpend_Sw").val('');
            $("#showSubPrj").html("");
            $("#sprjOveralCollection").val("");
            $("#totInprcesAmntSubprjwise").val("");
            $("#totPenPayreqSubprjWise").val("");
            $("#totPenPayAsignSubprjWise").val("");
            $("#totPenBankImpSubprjWise").val("");
        } else if (Stype == 'S1') {
            // $("#subprj_value").val('');
            // $("#SprjCrL").val('');
            // $("#sprjDRCRbalance").val('');
            // $("#sprjDRCRbalance_sw").val('');
            // $("#BalanceAmountSubprj").val('');
            // $("#sprjOveralPaidAmount").val('');
            // $("#sprjReqApvAmount").val('');
            // $("#sprjReqPendingAmount").val('');
            // $("#subprj_Incvalue").val('');
            // $("#subprj_Incvalue_SW").val('');
            $("#jobodrnum").html('<option value=""> --- Select Job Order --- </option>');
            $("#jobCrlimit").val('');
            $("#jobodrval").val('');
            $("#joCashValue").val('');
            $("#workval").val('');
            $("#invcval").val('');
            $("#prosAmnt").val('');
            $("#paidamt").val('');
            $("#amtpend").val('');
            $("#amtpend_Sw").val('');
            $("#showSubPrj").html("");
            // $("#sprjOveralCollection").val("");
            // $("#totInprcesAmntSubprjwise").val("");
            // $("#totPenPayreqSubprjWise").val("");
            // $("#totPenPayAsignSubprjWise").val("");
            // $("#totPenBankImpSubprjWise").val("");
        } else if (Stype == 'J1') {
            $("#showSubPrj").html('');
            $("#amtpend").val('');
            $("#amtpend_Sw").val('');
            $("#paidamt").val('');
            $("#prosAmnt").val('');
            $("#invcval").val('');
            $("#workval").val('');
            $("#jobodrval").val('');
            $("#joCashValue").val('');
            $("#jobCrlimit").val('');
        }
    }

    function ExcelDownlod_getSubdetails2(subAction, vnd_id, JoId, prjnm, subPrj, bmsid) {
        if (subAction) {
            var url = `VndpreqExlDownlod4modalData.php?action=ExcelDownlod_getSubdetails2&caltype=${subAction}&vnd_id=${vnd_id}&JoId=${JoId}&prjnm=${prjnm}&subPrj=${subPrj}&bmsid=${bmsid}`;
            window.open(url, '_blank'); // Open in a new tab
        } else {
            alert('In valid Request ! Try Agai by closing the modal');
        }
    }


    function ExcelDownlod_getSubdetails(Type, prjId, subPrjId) {
        if (Type && prjId) { //&& subPrjId
            var EditpageId = $("#EditpageId").val();
            var url = `VndpreqExlDownlod4modalData.php?action=ExcelDownlod_getSubdetails&caltype=${Type}&prjId=${prjId}&pageType=${EditpageId}&subPrjId=${subPrjId}`;
            window.open(url, '_blank'); // Open in a new tab
        } else {
            alert('Invalid Request! Try again by closing the modal.');
        }
    }
</script>