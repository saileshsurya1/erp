<script>
    //---For Edit time automatice page load according to project 
    <?php if (isset($_GET['id'])) { ?>
        /*$(document).ready(function(){
            loadSubProjectFinancials(); 
        });*/
    <?php } ?>
    //---For PROJECT changes
    function loadSubProjectFinancials(){
        Callreset('P1');
        var purpose = $("#purpose").val();
        if(purpose !='1'){
            var prjid = $("#prjct").val();
            var splrid = '';
        }else if(purpose =='1'){
            var prjid = $("#prjnm").val();
            
            var splrid = $("#splrnm").val();
        }
        //var prjid  = $("#prjctnm:visible").val();
        //var splrid = (purpose == '1') ? $("#splrnm").val() : '';
        
        //console.log("Captured Project ID:", prjid);
        var ajaxData = {
            action: 'getProjectReportValueNew',
            p_id: prjid
        };
        
        <?php if (isset($_GET['id'])) { ?>
            var pageType         = $('#pageType').val();
            var requestType      = $('#payreqfor').val();  
            var pageType_related = 'ChequeRed_EditTime';
        
            ajaxData.pageType         = pageType;
            ajaxData.payreqfor        = requestType;       
            ajaxData.pageType_related = pageType_related;
        <?php } ?>

        if (prjid != "") {
            // #CHANGED SPRJ-PRJ
            sessionStorage.removeItem("fin_payment_request_supplier_pr");
            sessionStorage.removeItem("fin_payment_request_supplier_transport");

            $.ajax({
                url: "<?php //echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                //url: "<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqRequest/project_crdit_Limt/getdetailsonamnt.php",
                data: ajaxData,
                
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
                    
                    $("#totsprjChqReqPendingAmount").val(parsedResponse.sprjChqReqPendingAmount);  //--Cheque pending
                    $("#totchequeReqAprved_but_NotSignChq").val(parsedResponse.totchequeReqAprved_but_NotSignChq); //--Cheque approved but not assign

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
            $("#totsprjChqReqPendingAmount").val('');  
            $("#totchequeReqAprved_but_NotSignChq").val('');
        }
    } 
    
    //-------------
    function extractDetails(usrtype, clickedInputField) {
        var VendorcrlimitID = $("#VendorcrlimitID").val();
        var jocrlimid = $("#jocrlimid").val();
        var vnd_id = $('#vendornm').val();
        var j_o_no = $('#jobodrnum').val();
        //var p_no = $('#prjnm').val();
        
        var purpose = $("#purpose").val();
        if(purpose !='1'){
            var p_no   = $("#prjct").val();
            var splrnm = '';
        }else{
            var p_no   = $("#prjnm").val();
            var splrnm = $("#splrnm").val();
        }
        
        var pageType    = $('#pageType').val();
        var requestType = $('#payreqfor').val();
        var pageType_related = 'ChequeRed_EditTime';

        var action    = "";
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

        } else if (clickedInputField == 'SubPrjCrlView') { //--Project Credit limit popup  ---also use cheque
            action = "SubPrjCrlView";
            variable1 = $('#SprjCrLId').val();
            variable2 = p_no;
            variable3 = $('#subPrj').val();

        } else if (clickedInputField == 'sprjDtlsview') { //--use cheque also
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
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            //url: "<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqRequest/project_crdit_Limt/getdetailsonamnt.php",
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
                pageType:pageType,
                requestType:requestType,
                pageType_related:pageType_related,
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
    
    //-------------
    function DetailsViewofThis(Types, category) {

        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        //var vnd_id = $('#vendornm').val();
        //var JoId = $('#jobodrnum').val();
        //var p_no = $('#prjnm').val();
        //var sp_no = $('#subPrj').val();
        
        var purpose = $("#purpose").val();
        if(purpose !='1'){
            var p_no   = $("#prjct").val();
            var splrnm = '';
        }else{
            var p_no   = $("#prjnm").val();
            var splrnm = $("#splrnm").val();
        }
        
        var pageType    = $('#pageType').val();
        var requestType = $('#payreqfor').val();
        var pageType_related = 'ChequeRed_EditTime';

        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            //url: "<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqRequest/project_crdit_Limt/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                suplir_id: splrnm,
                p_no: p_no,
                pageType:pageType,
                requestType:requestType,
                pageType_related:pageType_related,
            },
            success: function(res) {
                $("#invdtlmodbdy3").html(res);
            }
        });
    }
    
    //---For Reset 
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
            $("#totsprjChqReqPendingAmount").val('');  //--Cheque pending
            $("#totchequeReqAprved_but_NotSignChq").val(''); //--Cheque approved but not assign
        }
    }
    
</script>