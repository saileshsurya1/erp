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
            var adjPen  = $("#adjPen").val();
            var jrnlExpPen  = $("#jrnlExpPen").val();
            var DirDbPen  = $("#DirDbPen").val();
            var allreq_suplr_id = $('#allreq_suplr_id').val();
            $("#invdtlmodhead").html('Tottal Inprocess Amount Details');
            var adjPen  = $("#adjPen").val();
            var jrnlExpPen  = $("#jrnlExpPen").val();
            var DirDbPen  = $("#DirDbPen").val();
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
                variable1 : adjPen,
                variable2 : jrnlExpPen,
                variable3 : DirDbPen,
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

        $("#invdtlmodhead3").html(Types);
        $.ajax({
            //url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data_edit.php",
            url: "<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqRequest/project_crdit_Limt/suplr_relateAll_data_edit.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                suplir_id: splrnm,
                allreq_suplr_id: allreq_suplr_id,
                p_no: p_no,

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
    /*function Reset() {
        // $("#jobodrval").val('');
        // $("#jobCrlimit").val('');
        // $("#workval").val('');
        // $("#invcval").val('');
        // $("#paidamt").val('');
        // $("#amtpend").val('');
        // $("#iddsr").val('');
        // $("#jocrlimid").val('');
        // $("#prosAmnt").val('');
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
        // $("#splrnm").change(function() {
        //     $("#prjctnm").empty().append('<option value="">Choose Project First</option>');
        // })
    }*/
</script>
<script>
    /*$("#prjctnm").change(function() {
        Callreset('P1');
        var prjid = $(this).val();
        var splrid = $("#splrnm").val();
        var allreq_suplr_id = $('#allreq_suplr_id').val();
        
        if (prjid != "") {
            // #CHANGED SPRJ-PRJ
            sessionStorage.removeItem("fin_payment_request_supplier_pr");
            sessionStorage.removeItem("fin_payment_request_supplier_transport");

            $.ajax({
                //url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data_edit.php",
                url: "<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqRequest/project_crdit_Limt/suplr_relateAll_data_edit.php",
                data: {
                    action: 'getSprj-Val_Crl',
                    p_id: prjid,
                    allreq_suplr_id:allreq_suplr_id
                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                type: 'POST',
                success: function(response) {
                    // console.log(sessionStorage);
                    $("#Loader").html('');

                    var parsedResponse = JSON.parse(response);
                    $("#subprj_value").val(parsedResponse.project_value);
                    $("#SprjCrL").val(parsedResponse.credit_amount);
                    $("#SprjCrLId").val(parsedResponse.CrLimitID);


                    $("#totInprcesAmntSubprjwise").val(parsedResponse.TotImpsBalanceSubPrjBasis);
                    $("#totPenPayreqSubprjWise").val(parsedResponse.sprjReqPendingAmount);
                    $("#totPenPayAsignSubprjWise").val(parsedResponse.sprjReqApvButNotAsignAmount);
                    $("#totPenBankImpSubprjWise").val(parsedResponse.sprjReqBankingImpPending);

                    $("#subprj_Incvalue_SW").val(parsedResponse.GrandTotSuprjBalance_SW);
                    $("#subprj_Incvalue").val(parsedResponse.GrandTotSuprjBalance);
                    $("#sprjDRCRbalance_sw").val(parsedResponse.sprjWiseDRCRBalance_sw); /// this is totaal amoount (sum)  = (x - y)
                    $("#sprjDRCRbalance").val(parsedResponse.sprjWiseDRCRBalance); /// this is totaal amoount (sum)  = (x - y)
                    $("#sprjOveralCollection").val(parsedResponse.totalCollAmt); ///  This is the total Collection amount to the Subproject wise

                    $("#sprjOveralPaidAmount").val(parsedResponse.sprjTotPaidBalance); /// y 
                    
                    $("#totsprjChqReqPendingAmount").val(parsedResponse.sprjChqReqPendingAmount); 
                    $("#totchequeReqAprved_but_NotSignChq").val(parsedResponse.totchequeReqAprved_but_NotSignChq); 
                    //$("#totchequeAssignImport").val(parsedResponse.chequeAssignImport); 

                    sessionStorage.setItem("fin_payment_request_supplier_pr", JSON.stringify(parsedResponse.fin_payment_request_supplier_pr)); // Penidng banking import Array sending only for Suplr
                    sessionStorage.setItem("fin_payment_request_supplier_transport", JSON.stringify(parsedResponse.fin_payment_request_supplier_transport)); /// Penidng banking import Array sending only for Suplr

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
    });*/
    function loadSubProjectFinancials(){
        /*Callreset('P1');
        var prjid = $(this).val();
        var splrid = $("#splrnm").val();*/
        
        Callreset('P1');
        var purpose = $("#purpose").val();
        if(purpose !='1'){
            var prjid = $("#prjct").val();
            var splrid = '';
        }else{
            var prjid = $("#prjnm").val();
            var splrid = $("#splrnm").val();
        }
        var allreq_suplr_id = $('#allreq_suplr_id').val();
        
        if (prjid != "") {
            // #CHANGED SPRJ-PRJ
            sessionStorage.removeItem("fin_payment_request_supplier_pr");
            sessionStorage.removeItem("fin_payment_request_supplier_transport");

            $.ajax({
                //url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data_edit.php",
                url: "<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqRequest/project_crdit_Limt/suplr_relateAll_data_edit.php",
                data: {
                    action: 'getSprj-Val_Crl',
                    p_id: prjid,
                    allreq_suplr_id:allreq_suplr_id
                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                type: 'POST',
                success: function(response) {
                    // console.log(sessionStorage);
                    $("#Loader").html('');

                    var parsedResponse = JSON.parse(response);
                    $("#subprj_value").val(parsedResponse.project_value);
                    $("#SprjCrL").val(parsedResponse.credit_amount);
                    $("#SprjCrLId").val(parsedResponse.CrLimitID);


                    $("#totInprcesAmntSubprjwise").val(parsedResponse.TotImpsBalanceSubPrjBasis);
                    $("#totPenPayreqSubprjWise").val(parsedResponse.sprjReqPendingAmount);
                    $("#totPenPayAsignSubprjWise").val(parsedResponse.sprjReqApvButNotAsignAmount);
                    $("#totPenBankImpSubprjWise").val(parsedResponse.sprjReqBankingImpPending);

                    $("#subprj_Incvalue_SW").val(parsedResponse.GrandTotSuprjBalance_SW);
                    $("#subprj_Incvalue").val(parsedResponse.GrandTotSuprjBalance);
                    $("#sprjDRCRbalance_sw").val(parsedResponse.sprjWiseDRCRBalance_sw); /// this is totaal amoount (sum)  = (x - y)
                    $("#sprjDRCRbalance").val(parsedResponse.sprjWiseDRCRBalance); /// this is totaal amoount (sum)  = (x - y)
                    $("#sprjOveralCollection").val(parsedResponse.totalCollAmt); ///  This is the total Collection amount to the Subproject wise

                    $("#sprjOveralPaidAmount").val(parsedResponse.sprjTotPaidBalance); /// y 
                    
                    $("#totsprjChqReqPendingAmount").val(parsedResponse.sprjChqReqPendingAmount); 
                    $("#totchequeReqAprved_but_NotSignChq").val(parsedResponse.totchequeReqAprved_but_NotSignChq); 
                    //$("#totchequeAssignImport").val(parsedResponse.chequeAssignImport); 

                    sessionStorage.setItem("fin_payment_request_supplier_pr", JSON.stringify(parsedResponse.fin_payment_request_supplier_pr)); // Penidng banking import Array sending only for Suplr
                    sessionStorage.setItem("fin_payment_request_supplier_transport", JSON.stringify(parsedResponse.fin_payment_request_supplier_transport)); /// Penidng banking import Array sending only for Suplr

                }
            });
        } else {
            /*$("#po_num").html("<option value=''>No PO Found</option>");
            $("#poamt").val("");
            $("#podt").val("");
            $("#trnsprtamt").val("");
            $("#inspcamt").val("");
            $("#chequeamt").val("");
            $("#lcamt").val("");
            $("#creditamt").val("");
            $("#organname").val("");
            $("#prDtls").html('');*/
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
    
    <?php if (isset($_GET['id'])) { ?>
        $(document).ready(function(){
            loadSubProjectFinancials(); // ← function() wrapper hatao, seedha call karo
        });
    <?php } ?>
</script>
<!-- Get PRs As Per PO Selection -->
<script>
    <?php if (isset($_GET['edit_id'])) { ?>
        /*setTimeout(function() {
            var currentVal = $("#prjctnm").val();
            if (currentVal && currentVal != '') {
                // Sirf credit limit AJAX call karo
                // trigger('change') MAT karo — wo Callreset bhi chalata hai
                // jo subproject aur PO blank kar deta hai
                var prjctnm_val = $("#prjctnm").val();
                var allreq_suplr_id = $('#allreq_suplr_id').val();
    
                $.ajax({
                    //url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data_edit.php",
                    url: "<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqRequest/project_crdit_Limt/suplr_relateAll_data_edit.php",
                    data: {
                        action: 'getSprj-Val_Crl',
                        p_id: prjctnm_val,
                        allreq_suplr_id:allreq_suplr_id
                    },
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                    },
                    type: 'POST',
                    success: function(response) {
                        // console.log(sessionStorage);
                        $("#Loader").html('');

                        var parsedResponse = JSON.parse(response);
                        //alert(parsedResponse);exit;
                        $("#subprj_value").val(parsedResponse.project_value);
                        $("#SprjCrL").val(parsedResponse.credit_amount);
                        $("#SprjCrLId").val(parsedResponse.CrLimitID);


                        $("#totInprcesAmntSubprjwise").val(parsedResponse.TotImpsBalanceSubPrjBasis);
                        $("#totPenPayreqSubprjWise").val(parsedResponse.sprjReqPendingAmount);
                        $("#totPenPayAsignSubprjWise").val(parsedResponse.sprjReqApvButNotAsignAmount);
                        $("#totPenBankImpSubprjWise").val(parsedResponse.sprjReqBankingImpPending);

                        $("#subprj_Incvalue_SW").val(parsedResponse.GrandTotSuprjBalance_SW);
                        $("#subprj_Incvalue").val(parsedResponse.GrandTotSuprjBalance);
                        $("#sprjDRCRbalance_sw").val(parsedResponse.sprjWiseDRCRBalance_sw); /// this is totaal amoount (sum)  = (x - y)
                        $("#sprjDRCRbalance").val(parsedResponse.sprjWiseDRCRBalance); /// this is totaal amoount (sum)  = (x - y)
                        $("#sprjOveralCollection").val(parsedResponse.totalCollAmt); ///  This is the total Collection amount to the Subproject wise

                        $("#sprjOveralPaidAmount").val(parsedResponse.sprjTotPaidBalance); /// y 
                        
                        $("#totsprjChqReqPendingAmount").val(parsedResponse.sprjChqReqPendingAmount); 
                        $("#totchequeReqAprved_but_NotSignChq").val(parsedResponse.totchequeReqAprved_but_NotSignChq);
                        //$("#totchequeAssignImport").val(parsedResponse.chequeAssignImport);

                        sessionStorage.setItem("fin_payment_request_supplier_pr", JSON.stringify(parsedResponse.fin_payment_request_supplier_pr)); // Penidng banking import Array sending only for Suplr
                        sessionStorage.setItem("fin_payment_request_supplier_transport", JSON.stringify(parsedResponse.fin_payment_request_supplier_transport)); /// Penidng banking import Array sending only for Suplr

                    }
                });
            }
        }, 300);*/
    <?php } ?>
    <?php //if (isset($_GET['prid'])) { ?>
        /*$(document).ready(function() {
            showPR();
            var prjctnm_val = $("#prjctnm").val();
            var allreq_suplr_id = $('#allreq_suplr_id').val();
            if(prjctnm_val){
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data_edit.php",
                    data: {
                        action: 'getSprj-Val_Crl',
                        p_id: prjctnm_val,
                        allreq_suplr_id: allreq_suplr_id
                    },
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                    },
                    type: 'POST',
                    success: function(response) {
                        // console.log(sessionStorage);
                        $("#Loader").html('');

                        var parsedResponse = JSON.parse(response);
                        $("#subprj_value").val(parsedResponse.project_value);
                        $("#SprjCrL").val(parsedResponse.credit_amount);
                        $("#SprjCrLId").val(parsedResponse.CrLimitID);


                        $("#totInprcesAmntSubprjwise").val(parsedResponse.TotImpsBalanceSubPrjBasis);
                        $("#totPenPayreqSubprjWise").val(parsedResponse.sprjReqPendingAmount);
                        $("#totPenPayAsignSubprjWise").val(parsedResponse.sprjReqApvButNotAsignAmount);
                        $("#totPenBankImpSubprjWise").val(parsedResponse.sprjReqBankingImpPending);

                        $("#subprj_Incvalue_SW").val(parsedResponse.GrandTotSuprjBalance_SW);
                        $("#subprj_Incvalue").val(parsedResponse.GrandTotSuprjBalance);
                        $("#sprjDRCRbalance_sw").val(parsedResponse.sprjWiseDRCRBalance_sw); /// this is totaal amoount (sum)  = (x - y)
                        $("#sprjDRCRbalance").val(parsedResponse.sprjWiseDRCRBalance); /// this is totaal amoount (sum)  = (x - y)
                        $("#sprjOveralCollection").val(parsedResponse.totalCollAmt); ///  This is the total Collection amount to the Subproject wise

                        $("#sprjOveralPaidAmount").val(parsedResponse.sprjTotPaidBalance); /// y 

                        sessionStorage.setItem("fin_payment_request_supplier_pr", JSON.stringify(parsedResponse.fin_payment_request_supplier_pr)); // Penidng banking import Array sending only for Suplr
                        sessionStorage.setItem("fin_payment_request_supplier_transport", JSON.stringify(parsedResponse.fin_payment_request_supplier_transport)); /// Penidng banking import Array sending only for Suplr

                    }
                });
            }
        });*/
    <?php //} ?>

    /*function fetch_sup_data() {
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
    }*/

    function extractDetails(usrtype, clickedInputField) {
        var suppliercrlimitID = $("#suplr_ovralid").val();
        var jocrlimid = $("#jocrlimid").val();
        var allreq_suplr_id = $('#allreq_suplr_id').val();
        var splrnm = $('#splrnm').val();
        var j_o_no = $('#jobodrnum').val();
        var p_no = $('#prjctnm').val();

        var action = "";
        var variable1 = '';
        var variable2 = '';
        var variable3 = '';
        var variable4 = '';
        var variable5 = '';
        var variable6 = '';
        var variable7 = '';
        var variable8 = '';

        if (clickedInputField != 'getSubdetails') {
            $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        } else {
            $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        }

        if (clickedInputField === 'Vcrlimit') {
            action = "crlDtlsSri";
            variable1 = suppliercrlimitID;

        } else if (clickedInputField === 'invcval') {
            action = "vendinvoices";
            variable1 = splrnm;
            variable2 = j_o_no;
            variable3 = p_no;

        } else if (clickedInputField == 'jobCrlimit') {
            action = "crlDtlsSri";
            variable1 = jocrlimid;

        } else if (clickedInputField == 'jobodervalue') {
            action = "jobodervalue";
            variable1 = splrnm;
            variable2 = j_o_no;

        } else if (clickedInputField == 'SubPrjCrlView') {
            action = "SubPrjCrlView";
            variable1 = $('#SprjCrLId').val();
            variable2 = p_no;
            variable3 = $('#subPrj').val();

        } else if (clickedInputField == 'sprjDtlsview') {
            action = "sprjDtlsview";
            variable1 = p_no;
            variable2 = $('#subPrj').val();
            variable3 = $("#totInprcesAmntSubprjwise").val();
            variable4 = $("#totPenPayreqSubprjWise").val();
            variable5 = $("#totPenPayAsignSubprjWise").val();
            variable6 = $("#totPenBankImpSubprjWise").val();
            variable7 = $("#totsprjChqReqPendingAmount").val();
            variable8 = $("#totchequeReqAprved_but_NotSignChq").val();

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
            //url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data_edit.php",
            url: "<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqRequest/project_crdit_Limt/suplr_relateAll_data_edit.php",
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
                variable8: variable8,
                allreq_suplr_id: allreq_suplr_id,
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