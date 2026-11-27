<!--<script src="<?php echo SITE_URL; ?>/basic/finance/js/finance_splr_pymnt.js"></script>-->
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
    /*$(document).ready(function() {
        $('#splrnm').change(function() {
            Reset();
            suplr_amountFun();
        });
    });
    $(document).ready(function() {
        var splr_id = $("#splr_nm").val();
        if(splr_id){
            $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/getbeneficiary_details.php?requesttype=' + "supplier" + '&id=' + splr_id + '&subtype=' + 1).fadeIn('fast');
        }else{
            $('.getdetails').hide();
        }

    });

    function suplr_amountFun() {
        var suplr_id = $('#splrnm').val();
        if (suplr_id != '') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php",
                data: {
                    action: "suplrAmountdtls",
                    suplr_id: suplr_id
                },
                type: "POST",
                success: function(response) {
                    var data = JSON.parse(response);
                    var suplr_dr_crVal1 = data.suplr_dr_crVal1;
                    var suplr_dr_crVal2 = data.suplr_dr_crVal2;
                    var supplrBalance = data.SuplrBalance;
                    //inprocessAmntS === TotInprocss4Supplier
                    // pendingtoAsign === TotPendingPayAssign
                    // pendingtoApprove === TotPendingPayReq
                    // bankimport ===  TotPending4BankImport
                    // inpamS === TotInprocss4Supplier
                    // chqReqapvednotcncl === 
                    //balnceAmntSuplr==== SuplrBalance
                    
                    var ReqPendingAmountAdj = parseFloat(data.ReqPendingAmountAdj) || 0 ;
                    var ReqPendingAmountJrnlExp = parseFloat(data.ReqPendingAmountJrnlExp) || 0 ;
                    var DirectDebitPendingPay = parseFloat(data.DirectDebitPendingPay) || 0 ;

                    $('#dcbal').val(data.debitCrdit);
                    $('#suplr_dcbal').val(suplr_dr_crVal2);
                    $('#inprocessAmntS').val(data.TotInprocss4Supplier);
                    $('#inpamS').val(data.TotInprocss4Supplier);
                    $('#pendingtoAsign').val(data.TotPendingPayAssign);
                    $('#bankimport').val(data.TotPending4BankImport); //- total approved payment assign
                    $('#pendingtoApprove').val(data.TotPendingPayReq);
                    $('#chqReqapvednotcncl').val(data.chqReqapvednotcncl);

                    var x = parseFloat($("#Suplrcrlim").val().replace(/,/g, '')) || 0;
                    var y = parseFloat(supplrBalance) || 0;
                    
                    $("#adjPen").val(ReqPendingAmountAdj);
                    $("#jrnlExpPen").val(ReqPendingAmountJrnlExp);
                    $("#DirDbPen").val(DirectDebitPendingPay);

                    
                    var balnceAmntSuplr = x + y;
                    balnceAmntSuplr = balnceAmntSuplr.toFixed(2);
                    $("#balnceAmntSuplr").val(balnceAmntSuplr);
                }
            });
        }
    }*/
</script>
<script>
    /*function detialmodels(usrtype, clickedInputField) {
        $("#invdtlmodbdy").html("");
        $("#invdtlmodhead").html("Supplier Invoice Details");
        var action = "";
        var variable1 = '';
        var variable2 = '';
        var variable3 = '';
        var splrnm = $('#splrnm').val();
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
            
            $("#invdtlmodhead").html('Tottal Inprocess Amount Details');
        } else if (clickedInputField == 'suplrCreditLimit_dtls') {
            action = "suplrCreditLimit_dtls";
            var suplirid = $('#suplr_ovralid').val();
            $("#invdtlmodhead").html('Supplier Credit Limit Details');
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php",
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
            },
            success: function(res) {
                $("#invdtlmodbdy").html(res);
            }
        });
    }*/
    
    function DetailsViewofThis(Types, category) {


        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var splrnm = $('#splrnm').val();
        var p_no = $('#prjctnm').val();
        //alert(splrnm);

        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqRequest/project_crdit_Limt/suplr_relateAll_data.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                suplir_id: splrnm,
                p_no: p_no,

            },
            success: function(res) {
                $("#invdtlmodbdy3").html(res);
            }
        });
    }

    //-- inprocess amount pending for approval
    /*function extractDetailsFor_InprocesAmntdtls(usrtype, action, suplir_id) {
        var amnt = '';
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
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php",
            type: "POST",
            data: {
                action: action,
                suplir_id: suplir_id,
                usrtype: usrtype,
                amnt: amnt
            },
            success: function(res) {
                $("#invdtlmodbdy_dtls").html(res);
            }
        });
    }


    //-- for reset all 
    function Reset() {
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
    }*/
</script>
<script>
    //=========== Get Project Credit limit project wise All Data
    $("#prjctnm").change(function() {
        Callreset('P1');
        var prjid = $(this).val();
        var splrid = $("#splrnm").val();

        if (prjid != "") {
            
            // #CHANGED SPRJ-PRJ
            sessionStorage.removeItem("fin_payment_request_supplier_pr");
            sessionStorage.removeItem("fin_payment_request_supplier_transport");

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqRequest/project_crdit_Limt/suplr_relateAll_data.php",
                data: {
                    action: 'getSprj-Val_Crl',
                    p_id: prjid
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
        } else {
            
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
</script>
<!-- Get PRs As Per PO Selection -->
<script>
    function extractDetails(usrtype, clickedInputField) {
        //var suppliercrlimitID = $("#suplr_ovralid").val();
        //var jocrlimid = $("#jocrlimid").val();
        //var splrnm = $('#splrnm').val();
        //var j_o_no = $('#jobodrnum').val();
        var p_no = $('#prjctnm').val();

        var action = "";
        var variable1 = '';
        var variable2 = '';
        var variable3 = '';
        var variable4 = '';
        var variable5 = '';
        var variable6 = '';

        if (clickedInputField != 'getSubdetails') {
            $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        } else {
            $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        }

        /*if (clickedInputField === 'Vcrlimit') {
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

        } else */
        if (clickedInputField == 'SubPrjCrlView') {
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
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php",
            type: "POST",
            data: {
                action: action,
                variable1: variable1,
                variable2: variable2,
                variable3: variable3,
                variable4: variable4,
                variable5: variable5,
                variable6: variable6,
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
                    } /*else if (clickedInputField == 'jobodervalue') {
                        $("#invdtlmodhead").html('Job Oder Details View ');
                    } else if (clickedInputField == 'sprjDRCRDtlsview') {
                        $("#invdtlmodhead").html('Project  Wise Debit / Credit Balance ');
                    } else if (clickedInputField == 'invcval') {
                        $("#invdtlmodhead").html('Approved Vendor Invoice Details ');
                    }*/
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
            //$("#subPrj").html('<option value=""> --- Select Sub-Project --- </option>');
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