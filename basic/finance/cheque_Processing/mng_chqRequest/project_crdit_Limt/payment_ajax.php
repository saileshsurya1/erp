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
                    
                    $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry);  //--Cheque pending
                    $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //--Cheque approved but not assign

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
            $("#H_PendingChequeEntry").val('');  
            $("#I_ApprovedChequeEntryNotIssued").val('');
        }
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