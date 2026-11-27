<script src="<?php echo SITE_URL; ?>/basic/finance/js/finance_splr_pymnt.js"></script>
<!--Supplier Section ajax file-->
<script>
    //Get Cr Limit & Project As Per Supplier Selection  old
    function getCrPrj() {
        var splrid = $("#splrnm").val();
        if (splrid != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/get_splrcrlmt_prj.php",
                data: {
                    sup_id: splrid
                },
                type: 'POST',
                success: function(response) {
                    var res = JSON.parse(response);
                    var suplramnt = res.suplramntcrltm;
                    $("#Suplrcrlim").val(res.suplramntcrltm);
                    suplramnt += ' Cr ';
                    $("#crlim").val(suplramnt);
                    $("#suplr_ovralid").val(res.suplr_ovralid);
                    $("#prjctnm").html(res.prjnames);
                    $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/getbeneficiary_details.php?requesttype=' + "supplier" + '&id=' + splrid + '&subtype=' + 1).fadeIn('fast');

                }
            });
        } else {
            $("#crlim").val('');
            $("#Suplrcrlim").val('');
            $('.getdetails').hide();
            /*$("#prjctnm").html("<option value=''>Pick A Valid Supplier</option>");
            $('#suplr_dcbal').val('');
            $('#dcbal').val('');
            $('#inprocessAmntS').val('');
            $('#pendingtoAsign').val('');
            $('#bankimport').val(''); //- total approved payment assign
            $('#pendingtoApprove').val('');*/
        }
    }
</script>
<script>
    $(document).ready(function() {
        $('#splrnm').change(function() {
            Reset();
            suplr_amountFun();
        });
    });
    $(document).ready(function() {
        var splr_id = $("#splr_nm").val();
        if (splr_id) {
            $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/getbeneficiary_details.php?requesttype=' + "supplier" + '&id=' + splr_id + '&subtype=' + 1).fadeIn('fast');
        } else {
            $('.getdetails').hide();
        }

    });

    function suplr_amountFun() {
        var suplr_id = $('#splrnm').val();
        var allreq_suplr_id = $('#allreq_suplr_id').val();
        //alert(allreq_suplr_id);
        if (suplr_id != '') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data_edit.php",
                data: {
                    action: "suplrAmountdtls",
                    suplr_id: suplr_id,
                    allreq_suplr_id: allreq_suplr_id
                },
                type: "POST",
                success: function(response) {
                    var data = JSON.parse(response);
                    var suplr_dr_crVal1 = data.suplr_dr_crVal1;
                    var suplr_dr_crVal2 = data.suplr_dr_crVal2;
                    var supplrBalance = data.SuplrBalance;

                    $('#dcbal').val(data.debitCrdit);
                    $('#suplr_dcbal').val(suplr_dr_crVal2);
                    $('#inprocessAmntS').val(data.TotInprocss4Supplier);
                    $('#inpamS').val(data.TotInprocss4Supplier);
                    $('#pendingtoAsign').val(data.TotPendingPayAssign);
                    $('#bankimport').val(data.TotPending4BankImport); //- total approved payment assign
                    $('#pendingtoApprove').val(data.TotPendingPayReq);
                    $('#chqReqapvednotcncl').val(data.chqReqapvednotcncl);
                    var ReqPendingAmountAdj = parseFloat(data.ReqPendingAmountAdj) || 0;
                    var ReqPendingAmountJrnlExp = parseFloat(data.ReqPendingAmountJrnlExp) || 0;
                    var DirectDebitPendingPay = parseFloat(data.DirectDebitPendingPay) || 0;

                    $("#adjPen").val(ReqPendingAmountAdj);
                    $("#jrnlExpPen").val(ReqPendingAmountJrnlExp);
                    $("#DirDbPen").val(DirectDebitPendingPay);

                    var x = parseFloat($("#Suplrcrlim").val().replace(/,/g, '')) || 0;
                    var y = parseFloat($("#dcbal").val().replace(/,/g, '')) || 0;
                    var z = parseFloat($("#inpamS").val().replace(/,/g, '')) || 0;
                    //alert (z);
                    var balnceAmntSuplr = x + y - z;
                    balnceAmntSuplr = balnceAmntSuplr.toFixed(2);
                    $("#balnceAmntSuplr").val(balnceAmntSuplr);
                }
            });
        }
    }
</script>
<script>
    function detialmodels(usrtype, clickedInputField) {
        $("#invdtlmodbdy").html("");
        $("#invdtlmodhead").html("Supplier Invoice Details");
        var action = "";
        var variable1 = '';
        var variable2 = '';
        var variable3 = '';
        var splrnm = $('#splrnm').val();
        var allreq_suplr_id = $('#allreq_suplr_id').val();
        if (clickedInputField == 'detailsView') {
            action = "detailsView";
            var suplirid = splrnm;
            var totl_inpamntS = $('#inpamS').val();
            var pendingtoAsign = $('#pendingtoAsign').val();
            var pendingtoApprove = $('#pendingtoApprove').val();
            var penToBankingImport = $('#bankimport').val();
            var chqReqapvednotcncl = $('#chqReqapvednotcncl').val();
            var adjPen = $("#adjPen").val();
            var jrnlExpPen = $("#jrnlExpPen").val();
            var DirDbPen = $("#DirDbPen").val();
            var allreq_suplr_id = $('#allreq_suplr_id').val();
            $("#invdtlmodhead").html('Tottal Inprocess Amount Details');
            var adjPen = $("#adjPen").val();
            var jrnlExpPen = $("#jrnlExpPen").val();
            var DirDbPen = $("#DirDbPen").val();
        } else if (clickedInputField == 'suplrCreditLimit_dtls') {
            action = "suplrCreditLimit_dtls";
            var suplirid = $('#suplr_ovralid').val();
            $("#invdtlmodhead").html('Supplier Credit Limit Details');
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data_edit.php",
            type: "POST",
            data: {
                action: action,
                suplirid: suplirid,
                totl_inpamntS: totl_inpamntS,
                usrtype: usrtype,
                pendingtoAsign: pendingtoAsign,
                pendingtoApprove: pendingtoApprove,
                penToBankingImport: penToBankingImport,
                chqReqapvednotcncl: chqReqapvednotcncl,
                variable1: adjPen,
                variable2: jrnlExpPen,
                variable3: DirDbPen,
                allreq_suplr_id: allreq_suplr_id
            },
            success: function(res) {
                $("#invdtlmodbdy").html(res);
            }
        });
    }

    function DetailsViewofThis(Types, category) {


        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var splrnm = $('#splrnm').val();
        var allreq_suplr_id = $('#allreq_suplr_id').val();
        var p_no = $('#prjctnm').val();
        //alert(splrnm);
        if (
    category == 'PR0243-SP' || 
    category == 'CR0999-SP' || 
    category == 'CR01-SP' || 
    category == 'PBNK-SP' || 
    category == 'PA01-SP'
    ) {
        var URL = "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php";
    } else {
        var URL = "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php";
    }

        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: URL,
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                suplir_id: splrnm,
                pageType: allreq_suplr_id,
                p_no: p_no,
                requestType: "Supplier",

            },
            success: function(res) {
                $("#invdtlmodbdy3").html(res);
            }
        });
    }

    //-- inprocess amount pending for approval
    function extractDetailsFor_InprocesAmntdtls(usrtype, action, suplir_id) {
        var amnt = '';
        var allreq_suplr_id = $('#allreq_suplr_id').val();
        $("#invdtlmodhead_dtls").html('Supplier Payment Inprocess Amount Details');
        if (action == "inprcesAmntAlldetails" && usrtype == "inprocessAmntPending") {
            amnt = $('#pendingtoApprove').val();
        }
        if (action == "inprcesAmntAllBnkImptdetails" && usrtype == "inprocessAmntBnkImpt") {
            amnt = $('#bankimport').val();
        }
        if (action == "inprcesAmntAllFinlAsigndetails" && usrtype == "inprocessAmntFinlAsign") {
            amnt = $('#pendingtoAsign').val();
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data_edit.php",
            type: "POST",
            data: {
                action: action,
                suplir_id: suplir_id,
                usrtype: usrtype,
                amnt: amnt,
                allreq_suplr_id: allreq_suplr_id
            },
            success: function(res) {
                $("#invdtlmodbdy_dtls").html(res);
            }
        });
    }


    //-- for reset all 
    function Reset() {
        /*$("#jobodrval").val('');
        $("#jobCrlimit").val('');
        $("#workval").val('');
        $("#invcval").val('');
        $("#paidamt").val('');
        $("#amtpend").val('');
        $("#iddsr").val('');
        $("#jocrlimid").val('');
        $("#prosAmnt").val('');*/
        //$("#prjctnm").empty().append('<option value="">Choose Project First</option>');
        $("#prjctnm").html("<option value=''>Pick A Valid Project</option>");
        $("#subproject").html("<option value=''>Pick A Valid Sub Project</option>");
        $('#suplr_dcbal').val('');
        $('#dcbal').val('');
        $('#inpamS').val('');
        $('#inprocessAmntS').val('');
        $('#pendingtoAsign').val('');
        $('#bankimport').val(''); //- total approved payment assign
        $('#pendingtoApprove').val('');
        $("#balnceAmntSuplr").val('');
        $("#prDtls").html('');
        $("#po_num").html("<option value=''>--- Select Po ---</option>");
        $("#poamt").val("");
        $("#podt").val("");
        $("#trnsprtamt").val("");
        $("#inspcamt").val("");
        $("#chequeamt").val("");
        $("#lcamt").val("");
        $("#creditamt").val("");
        $("#organname").val("");
        $("#subprj_value").val('');
        $("#SprjCrL").val('');
        $("#sprjDRCRbalance_sw").val('');
        $("#sprjDRCRbalance").val('');
        $("#sprjOveralCollection").val('');
        $("#sprjOveralPaidAmount").val('');
        $("#totInprcesAmntSubprjwise").val('');
        $("#totPenPayreqSubprjWise").val('');
        $("#totPenPayAsignSubprjWise").val('');
        $("#totPenBankImpSubprjWise").val('');
        $("#subprj_Incvalue_SW").val('');
        $("#subprj_Incvalue").val('');
        /*$("#splrnm").change(function() {
            $("#prjctnm").empty().append('<option value="">Choose Project First</option>');
        })*/
    }
</script>
<script>
    $("#prjctnm").change(function() {
        Callreset('P1');
        var prjid = $(this).val();
        var splrid = $("#splrnm").val();

        if (prjid != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/get_po.php",
                type: "POST",
                data: {
                    prjj: prjid,
                    supl: splrid
                },
                dataType: "json",
                success: function(response) {
                    $("#po_num").html(response.po); // PO dropdown
                    $("#subproject").html(response.subproject); // Sub project dropdown

                    // reset fields
                    $("#poamt,#podt,#trnsprtamt,#inspcamt,#chequeamt,#lcamt,#creditamt,#organname").val("");
                    $("#prDtls").html('');
                }
            });
            // #CHANGED SPRJ-PRJ
            sessionStorage.removeItem("fin_payment_request_supplier_pr");
            sessionStorage.removeItem("fin_payment_request_supplier_transport");

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'getProjectReportValueNew',
                    p_id: prjid,
                    pageType: $("#allreq_suplr_id").val(),
                    requestType: "Supplier",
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
                    $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                    $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);
                    $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
                    $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026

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
            $("#po_num").html("<option value=''>No PO Found</option>");
            $("#poamt").val("");
            $("#podt").val("");
            $("#trnsprtamt").val("");
            $("#inspcamt").val("");
            $("#chequeamt").val("");
            $("#lcamt").val("");
            $("#creditamt").val("");
            $("#organname").val("");
            $("#prDtls").html('');
            $("#subprj_value").val('');
            $("#SprjCrL").val('');
            $("#sprjDRCRbalance_sw").val('');
            $("#sprjDRCRbalance").val('');
            $("#sprjOveralCollection").val('');
            $("#sprjOveralPaidAmount").val('');
            $("#totInprcesAmntSubprjwise").val('');
            $("#totPenPayreqSubprjWise").val('');
            $("#totPenPayAsignSubprjWise").val('');
            $("#totPenBankImpSubprjWise").val('');
            $("#subprj_Incvalue_SW").val('');
            $("#subprj_Incvalue").val('');
        }
    });

    ///-- get po details
    $("#po_num").change(function() {
        var ponm = $(this).val();
        if (ponm != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/get_po_amnt.php",
                data: {
                    ponum: ponm
                },
                type: 'POST',
                success: function(result) {
                    var rslt = $.trim(result);
                    var poinfo = rslt.split("#");
                    document.getElementById("poamt").value = poinfo[0]; //po total amount
                    document.getElementById("podt").value = poinfo[1]; //po date
                    //document.getElementById("trnsprtamt").value = poinfo[2];//po transport amount
                    //document.getElementById("inspcamt").value = poinfo[3];//po inspection amount
                    document.getElementById("organname").value = poinfo[4];
                    document.getElementById("lcamt").value = poinfo[5]; //po LC amount
                    document.getElementById("chequeamt").value = poinfo[6]; //po cheque amount
                    document.getElementById("creditamt").value = poinfo[7]; //po request amount

                    if (poinfo[8] == '' || poinfo[8] == 'INR') {
                        var currency = 'Rs';
                    } else if (poinfo[8] == 'USD') {
                        var currency = '$';
                    } else if (poinfo[8] == 'EURO') {
                        var currency = '€';
                    } else if (poinfo[8] == 'GBP') {
                        var currency = '£';
                    } else if (poinfo[8] == 'CNY') {
                        var currency = '¥';
                    }
                    $(".currencycls").html(currency);
                }
            });
        } else {
            $("#poamt").val("");
            $("#podt").val("");
            $("#trnsprtamt").val("");
            $("#inspcamt").val("");
            $("#chequeamt").val("");
            $("#lcamt").val("");
            $("#creditamt").val("");
            $("#organname").val("");
        }
    });
</script>
<!-- Get PRs As Per PO Selection -->
<script>
    function showPR() {
        var ponmbr = $("#po_num").val();
        if (ponmbr != "") {
            $.ajax({
                <?php if (isset($_GET['prid'])) { ?>
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/updt_pr_dtls.php",
                    data: {
                        prqid: <?php echo $_GET['prid']; ?>
                    },
                <?php } else { ?>
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/get_pr_dtls.php",
                    data: {
                        ponm: ponmbr
                    },
                <?php } ?>
                type: 'POST',
                success: function(response) {
                    var resp = $.trim(response);
                    $("#prDtls").html(resp);
                }
            });
        } else {
            $("#prDtls").html('');
        }
    }
    <?php if (isset($_GET['prid'])) { ?>
        $(document).ready(function() {
            showPR();
            var prjctnm_val = $("#prjctnm").val();
            var allreq_suplr_id = $('#allreq_suplr_id').val();
            if (prjctnm_val) {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                    data: {
                        action: 'getProjectReportValueNew',
                        p_id: prjctnm_val,
                        pageType: $("#allreq_suplr_id").val(),
                        requestType: "Supplier",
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
            }
        });
    <?php } ?>

    function fetch_sup_data() {
        var ponmbr = $("#po_num").val();
        if (ponmbr != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/get_pr_dtls.php",
                type: 'POST',
                data: {
                    ponm: ponmbr
                },
                success: function(response) {
                    var resp = $.trim(response);
                    $("#prDtls").html(resp);
                }
            });
        } else {
            $("#prDtls").html('');
        }
    }


    function showSupplierledger() {
        var splrnm_id = $('#splrnm').val();
        //alert(splrnm_id);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data_edit.php",
            type: "POST",
            data: {
                action: "showsupplierledgerstmt",
                cust_id: splrnm_id,
            },
            success: function(res) {
                $(".modal-title").html("Supplier Ledger Statement");
                $(".modal-body").html(res);
            }
        });
    }

    function extractDetails(usrtype, clickedInputField) {

        var allreq_suplr_id = $('#allreq_suplr_id').val();


        var p_no = $('#prjctnm').val();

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
            $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        } else {
            $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        }

        if (clickedInputField == 'SubPrjCrlView') {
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
                pageType: allreq_suplr_id,
                requestType: "Supplier",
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

            }
        });
    }

    // New code only for suplr request having the subproject id banking import pending list stored in sessionStorage
    function getSupplierPRArray() {
        return JSON.parse(sessionStorage.getItem("fin_payment_request_supplier_pr") || "[]");
    }

    function getSupplierTransportArray() {
        return JSON.parse(sessionStorage.getItem("fin_payment_request_supplier_transport") || "[]");
    }

    function Callreset(Stype) {
        if (Stype == 'P1') {
            $("#subPrj").html('<option value=""> --- Select Sub-Project --- </option>');
            $("#subprj_value").val('');
            $("#SprjCrL").val('');
            $("#sprjDRCRbalance_sw").val('');
            $("#sprjDRCRbalance").val('');
            $("#sprjOveralCollection").val('');
            $("#sprjOveralPaidAmount").val('');
            $("#totInprcesAmntSubprjwise").val('');
            $("#totPenPayreqSubprjWise").val('');
            $("#totPenPayAsignSubprjWise").val('');
            $("#totPenBankImpSubprjWise").val('');
            $("#subprj_Incvalue_SW").val('');
            $("#subprj_Incvalue").val('');
        }
    }
</script>