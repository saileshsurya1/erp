<!--<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>-->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // This is  Code started for the Work vendor Head (JO mapping Script)
    $(document).ready(function() {
        $('#jobodrval').on('click', function(event) {
            // Prevent the default behavior of the input field
            event.preventDefault();
            var joNo = $("#mappingTo_no").val();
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
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Job Order!',
                    text: 'Please select a Job Order Number first...',
                    timer: 3000,
                    showConfirmButton: false
                });
                $("#invdtlmodbdy").html('Invalid Request');
                $("#invdtlmodhead").html('Please Select Job Order Number first');
                $('#myModal2').modal('hide'); // Close the modal if it's open
            }
        });

    });

    function extractDetails(usrtype, clickedInputField) {
        var VendorcrlimitID = '';
        var jocrlimid = $("#jocrlimid").val();
        var vnd_id = $('#prtclrid').val();
        var j_o_no = $('#mappingTo_no').val();
        var p_no = $('#prjid').val();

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

        if (clickedInputField === 'invcval') {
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
            },
            success: function(res) {
                $("#invdtlmodbdy3").empty().html(res);

            }
        });
    }

    function ImpsDetailsModal(usrtype, clickedInputField) {

        $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var j_o_no = $('#mappingTo_no').val();
        var vnd_id = $('#prtclrid').val();
        var resButNotApprv = '0';
        var penToAssign = '0';
        var totInprocessAmount = '0';
        var penToBankingImport = '0';
        var adjEntry = $("#AdjPending").val();
        var JournalExp = $("#JrnlExpPending").val();
        var variable1 = '';
        var variable2 = '';

        if (clickedInputField == 'JoWiseDetailsView') {
            action = "JoWiseDetailsView";
            resButNotApprv = $("#JoWisPayrqPen").val(); // Total Payment request pending Jo wise
            penToAssign = $("#JoWisPayAssignPen").val(); // Total amount Assignment Pending Jo wise
            penToBankingImport = $("#bnkingImpPending").val(); // Banking import pending jo wise
            totInprocessAmount = $("#prosAmnt").val(); // Total inprocess amount Jo Wise
            variable2 = $("#directDbitJo").val(); // Total pending direct debit payment amount Jo Wise
            $("#invdtlmodhead").html('Job Order Wise:Total In-process Amount');
        }

        if (vnd_id != '' && j_o_no != '' && resButNotApprv != '' && penToAssign != '' && penToBankingImport != '' && totInprocessAmount != '') {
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
                },
                success: function(res) {
                    $("#invdtlmodbdy").html(res);
                }
            });
        }

    }

    function DetailsViewofThis(Types, category) {

        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var vnd_id = $('#prtclrid').val();
        var JoId = $('#mappingTo_no').val();
        var p_no = $('#prjid').val();
        var sp_no = $('#subPrj').val();
        var bmsid = '';
        if ($('#bmsid').length) {
            bmsid = $('#bmsid').val();
        }
        var revmapEditId = '';
        if ($('#revmapId').length) {
            revmapEditId = $('#revmapId').val();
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
                revmapEditId: revmapEditId,
            },
            success: function(res) {
                $("#invdtlmodbdy3").html(res);
            }
        });
    }

    function getJODetails(J_o_no, p_id, Sp_id, v_id,RevmapeditId) { // Cross verified #Sp
        if (J_o_no != '') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                type: 'POST',
                data: {
                    action: 'jo_details',
                    j_no: J_o_no,
                    p_id: p_id,
                    Sp_id: Sp_id,
                    v_id: v_id,
                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                success: function(response) {
                    var resp = JSON.parse(response);
                    $("#jobodrval").val(resp.jobOrderValue);
                    $("#joCashValue").val(resp.jobOrderCashValue);
                    var uniCode = resp.uniCode;
                    var joborder_type = resp.joborder_type;
                    // getbmsdetails(J_o_no, uniCode, p_id, Sp_id, v_id, joborder_type);
                    getJODetailsAmount(J_o_no, uniCode, p_id, Sp_id, v_id, joborder_type,RevmapeditId)
                }
            });
        }
    }

    function getJODetailsAmount(J_o_no, uniCode, p_id, Sp_id, v_id, joborder_type,RevmapeditId) { // Cross verified #Sp 
        if (J_o_no != '') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                type: 'POST',
                data: {
                    action: 'inv_amnt',
                    j_o_no: J_o_no,
                    p_no: p_id,
                    vnd_id: v_id,
                    joborder_type: joborder_type,
                    RevmapeditId :RevmapeditId,
                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                success: function(response) {
                    var parsedResponse = JSON.parse(response);
                    var value1 = parsedResponse.value1 || 0;
                    var value3 = parseFloat(parsedResponse.value3) || 0;
                    var value4 = parsedResponse.value4; // JO Credit limit ID
                    var value5 = parseFloat(parsedResponse.value5) || 0;
                    var value6 = parseFloat(parsedResponse.value6) || 0;
                    var value7 = parseFloat(parsedResponse.value7) || 0;
                    var value8 = parseFloat(parsedResponse.value8) || 0; // This is the Job order wise Acutal balance as per the Credit limit   
                    var value90 = parseFloat(parsedResponse.value90) || 0;
                    var directDbitJo = parseFloat(parsedResponse.directDbitJo) || 0; // Ensure it's a number
                    var AssignPendingAmountVenJob = parseFloat(parsedResponse.AssignPendingAmountVenJob) || 0;
                    var JObReqPendingAmountV = parseFloat(parsedResponse.JObReqPendingAmountV) || 0;


                    $("#invcval").val(value1); // Vendor invoice value based on JO
                    $("#jobCrlimit").val(value3.toFixed(2)); // Job order credit limit
                    $("#jocrlimid").val(value4); // Jo Crlimit id

                    $("#JoWisPayrqPen").val(JObReqPendingAmountV.toFixed(2)); // Total Payment request pending Jo wise
                    $("#JoWisPayAssignPen").val(AssignPendingAmountVenJob.toFixed(2)); // Total amount Assignment Pending Jo wise
                    $("#prosAmnt").val(value6.toFixed(2)); // Total in-process amount Job order wise
                    $("#paidamt").val(value7.toFixed(2)); // Total paid amount Job order wise
                    $("#directDbitJo").val(directDbitJo.toFixed(2)); // Total paid amount Job order wise
                    $("#bnkingImpPending").val(value90.toFixed(2)); // Banking import pending JO basis

                    var JOValue = parseFloat($("#jobodrval").val()) || 0; // Ensure JOValue is a number
                    var joCashValue = parseFloat($("#joCashValue").val()) || 0; // Ensure JO Cash value is a number


                    // Hear as per the Disscussion with Sushant sir on 22-04-2025 He said that in Reverse mapping Job order wise balance will not calculate on Credit limit it is only based on the Job order Value wise 
                    //# JO Value  - (Paid value + inprocess value )   = Balance

                    var jobalance = joCashValue - (value6 + value7);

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

                    $("#Loader").html('');
                }
            })
        }
    }

    function extractInteger(input) {
        const result = input.match(/\d+/);
        return result ? result[0] : ''; // Return the first match or an empty string if none found
    }

    function ExcelDownlod_getSubdetails(Type, prjId, subPrjId) {
        if (Type && prjId && subPrjId) {
            var url = `<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/VndpreqExlDownlod4modalData.php?action=ExcelDownlod_getSubdetails&caltype=${Type}&prjId=${prjId}&subPrjId=${subPrjId}`;
            window.open(url, '_blank'); // Open in a new tab
        } else {
            Swal.fire({
                icon: 'error',
                title: 'In valid Request !',
                text: 'Try Agai by closing the modal...',
                timer: 3000,
                showConfirmButton: false
            });
        }
    }

    function ExcelDownlod_getSubdetails2(subAction, vnd_id, JoId, prjid, subPrj, bmsid) {
        if (subAction) {
            var url = `<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/VndpreqExlDownlod4modalData.php?action=ExcelDownlod_getSubdetails2&caltype=${subAction}&vnd_id=${vnd_id}&JoId=${JoId}&prjid=${prjid}&subPrj=${subPrj}&bmsid=${bmsid}`;
            window.open(url, '_blank'); // Open in a new tab
        } else {
             Swal.fire({
                icon: 'error',
                title: 'In valid Request !',
                text: 'Try Agai by closing the modal...',
                timer: 3000,
                showConfirmButton: false
            });
        }
    }

    function gtinamnt(editId) { // Cross verified #Sp
        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
        var RevmapeditId = editId;
        var othrhead = $("#othrhead").val();
        var mappingTo_no = $('#mappingTo_no').val();

        if (othrhead == '2') {
            var p_no = $('#prjid').val();
            var Suproject_id = $("#subprj_id").val();
            var vnd_id = $('#prtclrid').val();
            if (mappingTo_no != '' && p_no != '' && Suproject_id != '' && vnd_id != '') {
                getJODetails(mappingTo_no, p_no, Suproject_id, vnd_id,RevmapeditId);
            } else {
                $("#jobodrval").val('');
                $("#jocrlimid").val('');
                $("#jobCrlimit").val('');
                $("#invcval").val('');
                $("#paidamt").val('');
                $("#JoWisPayAssignPen").val('');
                $("#JoWisPayrqPen").val('');
                $("#bnkingImpPending").val('');
                $("#prosAmnt").val('');
                $("#amtpend").val('');
                $("#amtpend_Sw").val('');
                $("#Loader").html('')
            }
        } else if (othrhead == '1') {
            if (mappingTo_no != '') {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/reverseMaping/revSmapingSubmission_hendlingSp.php",
                    type: 'POST',
                    data: {
                        action: 'fetchPODetailsAmont',
                        ponum: mappingTo_no,
                        RevmapeditId:RevmapeditId
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                    },
                    success: function(response) {
                        if (response.error) {
                             Swal.fire({
                                icon: 'error',
                                title: 'In valid Response !',
                                text: response.error,
                                timer: 3000,
                                showConfirmButton: true
                            });
                        } else {
                            console.log(response);

                            $("#poAmount").val(response.total_sum_all); // PO total amount
                            $("#poLCamount").val(response.lc_amnt); // LC amount
                            $("#poCheqAmount").val(response.chque_amnt); // corrected ID for Cheque amount
                            $("#poCash").val(response.po_cash_Amount); // Cash request amount

                            var poCashValue = parseFloat(response.po_cash_Amount) || 0;
                            var totPaidPO = parseFloat(response.paid_amt) || 0;
                            var totInpPO = parseFloat(response.inprocess_amt) || 0;
                            var poBalance = parseFloat(response.POCloseingBalance) || 0;

                            $("#totPaidPO").val(totPaidPO); // Total paid amount
                            $("#totInpPO").val(totInpPO); // In-process amount
                            $("#poBalance").val(poBalance); // Closing balance

                            $("#Loader").html('');
                        }
                    }

                });
            } else {
                $("#poAmount").val('0');
                $("#poLCamount").val('0');
                $("#poCheqAmount").val('0');
                $("#poCash").val('0');
                $("#totPaidPO").val('0');
                $("#totInpPO").val('0');
                $("#poBalance").val('0');
                $("#Loader").html('')
            }

        }

    }
</script>