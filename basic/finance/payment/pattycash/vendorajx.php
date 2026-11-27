<!-- <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script> -->
<script>
    $(document).ready(function() {
        $("#credit_to").change(function() {
            var headName = $("#othrhead option:selected").text().trim();

            // Run only for WORK VENDOR
            if (headName !== "WORK VENDOR") {
                return;
            }
            var vndrid = $(this).val();
            if (vndrid !== "") {
                vendorChangFun(vndrid);
            }
            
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

    function vendorChangFun(vndrid) {
        Callreset('V1');
        if (vndrid != "") {
            $.ajax({ //This part will return the project list and vendor Credit Limit
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/function.php",
                data: {
                    action: 'getProject&value',
                    vendornm: vndrid
                },
                type: 'POST',
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                success: function(response) {
                    console.log(response)
                    $("#Loader").html('');
                    var resp = JSON.parse(response);
                    var crditl = resp.crdtlmt;
                    if (crditl == 'NA') crditl = 0;
                    var crditlSW = crditl;
                    if (parseFloat(crditl) > 0) {
                        crditl = parseFloat(crditl).toFixed(2);
                        crditlSW = crditl + ' Cr';
                    }

                    $("#vndCrlimitValue").val(crditl);
                    $("#vndCrlimitValueSW").val(crditlSW);
                    $("#VendorcrlimitID").val(resp.crdtlmtid);

                    $("#prjnm").html(resp.prjnames);
                    $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype=' + "vendor" + '&id=' + vndrid + '&subtype=' + 2).fadeIn('fast');
                    $("#subPrj").html("<option value=''> --- Select Sub-Project --- </option>");

                    $.ajax({ // This part will return you the Inpgoregss amount vendor basis and Debit credit balance
                        url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                        data: {
                            action: 'totalamtreqVendorBasis',
                            vnd_id: vndrid,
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
                }
            });



        } else {
            $("#VendorcrlimitID").val('');
            $("#vndCrlimitValue").val('');
            $("#vndCrlimitValueSW").val('');
            $("#ptype").val('');
            $("#prjnm").html("<option value=''> --- Select Project --- </option>");
            $("#subPrj").html("<option value=''> --- Select Sub-Project --- </option>");
        }
    }

    function extractDetails_vend(usrtype, clickedInputField) {
        var VendorcrlimitID = $("#VendorcrlimitID").val();
        //alert(VendorcrlimitID);
        var jocrlimid = $("#jocrlimid").val();
        var vnd_id = $('#credit_to').val();
        //alert(vnd_id);
        var j_o_no = $('#jobodrnum').val();
        var p_no = $('#prjnm').val();

       

        var action = "";
        var variable1 = '';
        var variable2 = '';
        var variable3 = '';
        var variable4 = '';
        var variable5 = '';
        var variable6 = '';
        var variable7 = '';

        if (clickedInputField != 'getSubdetails') {
            $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
        } else {
            $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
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
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/function.php",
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
                        $("#invdtlmodhead").html('Project Credit Limit Details');
                    } else if (clickedInputField == "sprjDtlsview") {
                        $("#invdtlmodhead").html("Details view of Project's  Inprocess Amount ");
                    } else if (clickedInputField == 'jobodervalue') {
                        $("#invdtlmodhead").html('Job Oder Details View ');
                    } else if (clickedInputField == 'sprjDRCRDtlsview') {
                        $("#invdtlmodhead").html('Project  Wise Debit / Credit Balance ');
                    } else if (clickedInputField == 'invcval') {
                        $("#invdtlmodhead").html('Approved Vendor Invoice Details ');
                    }
                }
                $("#myModal2").modal("show");
            }
        });
    }

    function ImpsDetailsModal(usrtype, clickedInputField) {
      
        $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var j_o_no = $('#jobodrnum').val();
        var vnd_id = $('#credit_to').val();
        //alert(vnd_id);
        var resButNotApprv = '';
        var penToAssign = '';
        var totInprocessAmount = '';
        var penToBankingImport = '';
        var adjEntry = $("#AdjPending").val();
        var JournalExp = $("#JrnlExpPending").val();
        var variable1 = '';
        var variable2 = '';
        var variable3 = '';

        if (clickedInputField = 'vendorWiseDetails') {
            action             = "vendorWiseDetails";
            resButNotApprv     = $("#pendingtoApprove").val();
            penToAssign        = $("#pendingtoAsign").val();
            totInprocessAmount = $("#totInprocessVend").val();
            penToBankingImport = $("#bankimport").val();
            variable1          = adjEntry;
            variable2          = JournalExp;
            variable3          = $("#directDbitJoL").val();
            $("#invdtlmodhead").html('Total Inprocess Amount Details');
        } else if (clickedInputField == 'JoWiseDetailsView') {
            action = "JoWiseDetailsView";
            resButNotApprv = $("#JoWisPayrqPen").val(); // Total Payment request pending Jo wise
            penToAssign = $("#JoWisPayAssignPen").val(); // Total amount Assignment Pending Jo wise
            penToBankingImport = $("#bnkingImpPending").val(); // Banking import pending jo wise
            totInprocessAmount = $("#prosAmnt").val(); // Total inprocess amount Jo Wise
            variable2 = $("#directDbitJo").val(); // Total pending direct debit payment amount Jo Wise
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
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/function.php",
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
            },
            success: function(res) {
                //alert(res);
                $("#invdtlmodbdy").html(res);
            }
        });
    }

    function DetailsViewofThis_ven(Types, category) {
        
        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var vnd_id = $('#credit_to').val();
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
            },
            success: function(res) {
                $("#invdtlmodbdy3").html(res);
            }
        });
    }

    function showvendorledger() {
        var vnd_id = $('#credit_to').val();
        //alert(vnd_id);
         $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: "showvendorledgerstmt",
                cust_id: vnd_id,
            },
            success: function(res) {
                $("#historyModalLabel").html("Vendor Ledger Statement");
                $("#historyModalBody").html(res);
                $("#historyModal").modal("show");

            }
        });
    }

    function Callreset(Stype) {
        if (Stype == 'V1') {
            $("#VendorcrlimitID").val('');
            $("#vndCrlimitValue").val('');
            $("#vndCrlimitValueSW").val('');
            $("#dt_cr_bal").val('');
            $("#prjnm").html("<option value=''> --- Select Project --- </option>");
            $("#org_name_id").val('');
            $("#Orgname").val('');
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
            $("#Orgname").val('');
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
</script>