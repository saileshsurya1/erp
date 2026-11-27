<script src="<?php echo SITE_URL; ?>/basic/finance/js/finance_payment.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.number/2.1.6/jquery.number.min.js"></script>

<script>
    $(document).ready(function() {
        $("#vendornm").change(function() {
            var vndrid = $(this).val();
            if (vndrid != "") {
                $.ajax({
                    url: "get_cr_prj_dtls.php",
                    data: {
                        vendornm: vndrid
                    },
                    type: 'POST',
                    success: function(response) {
                        var resp = JSON.parse(response);
                        var crditl = resp.crdtlmt; // 25-12-2023 Sreedhar
                        if (crditl == 'NA') crditl = 0;
                        $("#crlimitV").val(crditl);
                        crditl = parseFloat(crditl).toFixed(2);
                        if (parseFloat(crditl) > 0) {
                            crditl += ' Cr';
                        }
                        $("#crlimit").val(crditl); // added by Sreedhar Vendor part
                        $("#prjnm").html(resp.prjnames);
                        $("#crlimtid").val(resp.crdtlmtid); //sreedhar added part
                        $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype=' + "vendor" + '&id=' + vndrid + '&subtype=' + 2).fadeIn('fast');
                        vndnmchangfun();
                    }
                });
            } else {
                $("#crlimitV").val('');
                $("#crlimit").val('');
                $("#prjnm").html("<option value=''>Pick A Valid Vendor</option>");
            }
        });
    });
    /* FOR credit debit balance for all payment request for*/
    function creditdebitfunction(id, parameter) {
        //  document.getElementById('vbank').style.display = 'block';
        var transportid = id;
        var parameter = parameter;
        if (transportid != "" && parameter != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/get_credit_debit_balance.php",
                // url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/ajax_query.php",
                data: {
                    transportid: transportid,
                    parameter: parameter
                },
                type: 'POST',
                success: function(response) {
                    $("#dt_cr_bal").val(response);
                }
            });
        } else {
            $("#dt_cr_bal").html("");
        }
    }
    /* FOR credit debit balance for all payment request for*/
    /* GET all organisation details for all payment request */
    function showsupplierdetails(parameter) {
        var parameter = parameter;
        if (parameter == 'Supplier') {
            var requestid = $("#splrnm").val();
        } else if (parameter == 'Vendor') {
            var requestid = $("#vendornm").val();
        } else if (parameter == 'Transporter') {
            var requestid = $("#trnsprtnm").val();
        }
        if (requestid != '') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/get_credit_debit_details.php",
                data: {
                    requestid: requestid,
                    parameter: parameter
                },
                type: 'POST',
                success: function(response) {
                    // $('#myModal').modal('show');
                    response = JSON.parse(response);
                    $('#requester_name').text(response['requester_name']);
                    $('#opening_balance').text(response['opening_balance']);
                    $("#tabledetails").html(response['data']);
                }
            });
        }
    }
    /* GET all organisation details for all payment request End */
    //Get JO As Per Vendor Selection
    $("#prjnm").change(function() {
        var vndr = $("#vendornm").val();
        var prjid = $("#prjnm").val();
        if (prjid != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/get_jo_dtls.php",
                data: {
                    vendornm: vndr,
                    prjnm: prjid
                },
                type: 'POST',
                success: function(response) {
                    var resp = $.trim(response);
                    $("#jobodrnum").html(resp);
                }
            });
        } else {
            $("#jobodrnum").html("<option value=''>Pick A Valid Project</option>");
        }
    });
    //Get JO Value As Per JO Selection
    $("#jobodrnum").change(function() {
        showSbPrj();
    });

    function showSbPrj() {
        var joboid = $("#jobodrnum").val();
        if (joboid != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/get_joval.php",
                data: {
                    jobodrnum: joboid
                },
                type: 'POST',
                success: function(response) {
                    var response = $.trim(response);
                    var joval = response.split("#");
                    var xe = parseFloat(joval[0]).toFixed(2);
                    $("#jobodrval").val(xe);
                    // Fetch of Table
                    $.ajax({
                        url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/get_subprj.php",
                        <?php if (isset($_GET['prid'])) { ?>
                            data: {
                                jonum: joboid,
                                jo_unqcd: joval[1],
                                prqid: <?php echo $_GET['prid']; ?>
                            },
                        <?php } else { ?>
                            data: {
                                jonum: joboid,
                                jo_unqcd: joval[1],
                                joborder_type: joval[2]
                            },
                        <?php } ?>
                        type: 'POST',
                        success: function(resp) {
                            var resp = $.trim(resp);
                            $("#showSubPrj").html(resp);
                        }
                    });
                }
            });
        } else {
            $("#jobodrval").val("");
            $("#showSubPrj").html("");
        }
    }
</script>
<!--Vendor End-->

<!--Supplier Section ajax file-->
<script type="text/javascript">
    //Get Cr Limit & Project As Per Supplier Selection 
    function getCrPrj() {
        var splrid = $("#splrnm").val();
        if (splrid != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/supplier/get_crlmt_prj.php",
                data: {
                    sup_id: splrid
                },
                type: 'POST',
                success: function(response) {
                    var res = JSON.parse(response);
                    $("#crlim").val(res.crdtlmt);
                    $("#prjctnm").html(res.prjnames);
                    $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype=' + "supplier" + '&id=' + splrid + '&subtype=' + 1).fadeIn('fast');
                }
            });
        } else {
            $("#crlim").val('');
            $("#prjctnm").html("<option value=''>Pick A Valid Supplier</option>");
        }
    }
    //Get PO As Per Project Selection
    $("#prjctnm").change(function() {
        var prjid = $(this).val();
        var splrid = $("#splrnm").val();

        if (prjid != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/supplier/get_po.php",
                data: {
                    prjj: prjid,
                    supl: splrid
                },
                type: 'POST',
                success: function(response) {
                    var resp = $.trim(response);
                    $("#po_num").html(resp);
                }
            });
        } else {
            $("#po_num").html("<option value=''>No PO Found</option>");
        }
    });
    //Get PO Details As Per PO No. Selection
    /* dont remove
    $("#po_num").change(function(){
      var ponm = $(this).val();
      if (ponm != "") {
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/supplier/get_po.php",
          data:{ponum:ponm},
          type:'POST',
          success:function(result) {
            var rslt = $.trim(result);
            var poinfo = rslt.split("#");
            if(poinfo[4] == '' || poinfo[4] == 'INR'){
              var currency =  'Rs';
            }else if(poinfo[4] == 'USD'){
              var currency =  '$';
            }else if(poinfo[4] == 'EURO'){
              var currency = '€';
            }else if(poinfo[4] == 'GBP'){
              var currency = '£';
            }else if(poinfo[4] == 'CNY'){
              var currency = '¥';
            }
            document.getElementById("organname").value = poinfo[4];
            document.getElementById("poamt").value = poinfo[0];
            document.getElementById("podt").value = poinfo[1];
            document.getElementById("trnsprtamt").value = poinfo[2];
            document.getElementById("inspcamt").value = poinfo[3];
            $(".currencycls").html(currency);
          }
        });
      }else {
        $("#poamt").val("");
        $("#podt").val("");
        $("#trnsprtamt").val("");
        $("#inspcamt").val("");
      }
    });*/
    $("#po_num").change(function() {
        var ponm = $(this).val();
        if (ponm != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplier/get_po.php",
                data: {
                    ponum: ponm
                },
                type: 'POST',
                success: function(result) {
                    var rslt = $.trim(result);
                    var poinfo = rslt.split("#");
                    document.getElementById("podt").value = poinfo[1]; //po date
                    document.getElementById("poamt").value = poinfo[0]; //po total amount
                    //document.getElementById("trnsprtamt").value = poinfo[2];//po transport amount
                    //document.getElementById("inspcamt").value = poinfo[3];//po inspection amount
                    document.getElementById("chequeamt").value = poinfo[4]; //po cheque amount
                    document.getElementById("lcamt").value = poinfo[5]; //po LC amount
                    document.getElementById("creditamt").value = poinfo[6]; //po request amount
                    document.getElementById("organname").value = poinfo[8];
                    if (poinfo[7] == '' || poinfo[7] == 'INR') {
                        var currency = 'Rs';
                    } else if (poinfo[7] == 'USD') {
                        var currency = '$';
                    } else if (poinfo[7] == 'EURO') {
                        var currency = '€';
                    } else if (poinfo[7] == 'GBP') {
                        var currency = '£';
                    } else if (poinfo[7] == 'CNY') {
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
<script type="text/javascript">
    function showPR() {
        var ponmbr = $("#po_num").val();
        if (ponmbr != "") {
            $.ajax({
                <?php if (isset($_GET['prid'])) { ?>
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/supplier/updt_pr_dtls.php",
                    data: {
                        prqid: <?php echo $_GET['prid']; ?>
                    },
                <?php } else { ?>
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/supplier/get_pr_dtls.php",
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
        });
    <?php } ?>
</script>
<!-- Transporter -->

<script type="text/javascript">
    /*$(document).ready(function(){

      $("#prjid").change(function(){

        var prjctid = $(this).val();

        if (prjctid != "") {

          $.ajax({

            url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/transporter/get_subprj_po_dtls.php",

            data:{prjid:prjctid},

            type:'POST',

            success:function(response) {

              var resp = JSON.parse(response);

              $("#subprj_id").html(resp.subprjs);

              $("#bms_id").html(resp.tbms);

              $("#po_no").html(resp.pos);

            }

          });

        }

        else {

          $("#subprj_id").html("<option value=''>Pick A Valid Project</option>");

          $("#bms_id").html("<option value=''>Pick A Valid Project</option>");

          $("#po_no").html("<option value=''>Pick A Valid Project</option>");

        }

      });

    });*/
    $(document).ready(function() {
        $("#prjid").change(function() {
            var prjctid = $(this).val();
            if (prjctid != "") {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/transporter/get_subprj_po_dtls.php",
                    data: {
                        prjid: prjctid
                    },
                    type: 'POST',
                    success: function(response) {
                        var resp = JSON.parse(response);
                        $("#subprj_id").html(resp.subprjs);
                        $("#po_no").html(resp.pos);
                    }
                });
            } else {
                $("#subprj_id").html("<option value=''>Pick A Valid Project</option>");
                $("#po_no").html("<option value=''>Pick A Valid Project</option>");
            }
        });
        $("#subprj_id").change(function() {
            var subprj_id = $(this).val();
            if (subprj_id != "") {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/transporter/get_subprj_po_dtls.php",
                    data: {
                        subprj_id: subprj_id
                    },
                    type: 'POST',
                    success: function(response) {
                        var resp = JSON.parse(response);
                        $("#bms_id").html(resp.tbms);
                    }
                });
            } else {
                $("#bms_id").html("<option value='NA'>NA</option>");
            }
        });
    });
</script>
<script type="text/javascript">
    function calc() {
        var distance = 0;
        var weight = 0;
        var total_amt = 0;
        var adv_cent = 0;
        var rate_per_km = 0;
        var rate_per_kg = 0;
        var adv_amt = 0;
        var remain_amt = 0;

        distance = Number($("#distance").val());
        weight = Number($("#mat_weight").val());
        total_amt = Number($("#amount").val());
        adv_cent = Number($("#adv_cent").val());

        rate_per_km = (total_amt / distance).toFixed(2);
        rate_per_kg = (total_amt / weight).toFixed(2);
        adv_amt = ((total_amt * adv_cent) / 100).toFixed(2);
        remain_amt = (total_amt - adv_amt).toFixed(2);

        $("#rate_per_km").val(parseFloat(rate_per_km));
        $("#rate_per_kg").val(parseFloat(rate_per_kg));
        $("#adv_amnt").val(parseFloat(adv_amt));
        $("#final_amnt").val(parseFloat(remain_amt));
    }
</script>
<script>
    $("#trnsprtnm").change(function() {
        var trnsid = $(this).val();
        $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype=' + "transporter" + '&id=' + trnsid + '&subtype=' + 3).fadeIn('fast');
    });
</script>
<!--End Transporter -->
<!-- GST START -->

<script>
    //Get Cr limit & project Details As Per Vendor Selection
    function getGST() {
        var orgnstn = $("#orgnstn").val();
        var statenm = $("#statenm").val();
        if (orgnstn != "" && statenm != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/GST/get_gstno.php",
                data: {
                    orgid: orgnstn,
                    stateid: statenm
                },
                type: 'POST',
                success: function(response) {
                    var resp = $.trim(response);
                    $("#gstin").val(resp);
                }
            });
        } else {
            $("#gstin").val("");
        }
    }
    $(function() {
        $('#datetimepicker1, #datetimepicker2').datetimepicker({
            format: 'YYYY-MM-DD',
        });
    });
    /* Gst payment request section  End*/
</script>
<!--END GST-->
<!--Start Collection -->

<script type="text/javascript">
    $(document).ready(function() {
        $("#client_nm").change(function() {
            var client_nm = $("#client_nm").val();
            var dbtr_typ = $("#dbtr_typ").val();
            if (client_nm != "") {
                $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype=' + "collection" + '&id=' + client_nm + '&subtype=' + dbtr_typ).fadeIn('fast');
            }
        });
    });

    $("#dbtr_typ").change(function() {
        getClients();
    });

    function getClients() {
        var dbtrid = $("#dbtr_typ").val();
        if (dbtrid != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/collection/get_clients.php",
                <?php if (isset($_GET['prid'])) { ?>
                    data: {
                        dbtr_typ: dbtrid,
                        clnt: '<?php echo $clctnrow->client_nm; ?>'
                    },
                <?php } else { ?>
                    data: {
                        dbtr_typ: dbtrid,
                        clnt: ''
                    },
                <?php } ?>
                type: 'POST',
                success: function(response) {
                    var resp = $.trim(response);
                    $("#client_nm").html(resp);
                }
            });
            $("#shwRAmt").show();
        } else {
            $("#client_nm").html("<option value=''>Select Valid Debtor</option>");
            $("#showTbl").hide();
            $("#shwRAmt").hide();
        }
    }
</script>

<!--END Collection -->
<!-- Start Rent -->
<script>
    <?php if (!isset($_GET['prid'])) { ?>
        $(document).ready(function() {
            $("#org_id").change(function() {
                if ($(this).val() != '') {
                    $('#year').attr('disabled', false);
                    $('#month').attr('disabled', false);
                    $('#type').attr('disabled', false);
                    $('#purpose').attr('disabled', false);
                }
            })
        })
    <?php } else { ?>
        $(document).ready(function() {
            $('#year').attr('disabled', false);
            $('#purpose').attr('disabled', false);
            $('#type').attr('disabled', false);
            $('#month').attr('disabled', false);
        })
    <?php } ?>
</script>
<script>
    //serach option in select box
    <?php if (!isset($_GET['prid'])) { ?>
        $(document).ready(function() {
            $(".rentdetails").change(function() {
                if ($(this).val() != '') {
                    var org = $("#org_id").val();
                    var yr = $("#year").val();
                    var mnth = $("#month").val();
                    var typ = $("#type").val();
                    var prps = $("#purpose").val();
                    if (org != '' && yr != '' && mnth != '' && typ != '' && prps != '') {
                        $.ajax({
                            url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/rent/get_rnt_pymnt_rqst.php",
                            data: {
                                org_id: org,
                                yr_nm: yr,
                                mnth_nm: mnth,
                                type: typ,
                                purpose: prps
                            },
                            type: 'POST',
                            success: function(response) {
                                var resp = $.trim(response);
                                $("#rent_bind").html(resp);
                            }
                        })
                    }
                } else {
                    $("#rent_bind").html('');
                }
            });
            $('#month').change(function() {
                var monthnum = $("#month").val() - 1;
                var monthname = getMonthName(monthnum);
                $("#rent_month_dtls").show();
                $("#rentmonth").val(monthname);
            });

            function getMonthName(monthNumber) { // Function used to get month name from number
                const date = new Date();
                date.setMonth(monthNumber - 1);

                return date.toLocaleString('en-US', {
                    month: 'long'
                });
            }
        });
    <?php } ?>
</script>
<script>
    <?php if (isset($_GET['prid'])) { ?>
        /*$(document).ready(function () {
          $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/rent/updt_rnt_pymnt_rqst.php",
            data:{prqid:<?php echo $_GET['prid']; ?>,tl_rt:<?php echo $srow->ttl_rate; ?>},
            type:'POST',
            success:function(response){
              var resp = $.trim(response);
              $("#rent_bind").html(resp);
            }
          })
        })*/
    <?php } ?>
</script>
<!-- End Rent -->
<!-- Start Others -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#prtclr").change(function() {
            var prtclr = $("#prtclr").val();
            var othrhead = $("#othrhead").val();
            if (prtclr != "") {
                $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype=' + "collection" + '&id=' + prtclr + '&subtype=' + othrhead).fadeIn('fast');
            }
        });
    });

    function getPrtclr() {
        var headdid = $("#othrhead").val();
        if (headdid != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/others/get_prtclr.php",
                data: {
                    othrhead: headdid
                },
                type: 'POST',
                success: function(response) {
                    var rslt = $.trim(response);
                    $("#prtclr").html(rslt);
                }
            });
        } else {
            $("#prtclr").html("<option value=''>Pick A Valid Head</option>");
        }
    }

    $(document).ready(function() {
        $("#othrhead").change(function() {
            getPrtclr();
        });
    });
</script>
<!-- End Others -->
<!--Start Charity-->
<script>
    <?php if (!isset($_GET['prid'])) { ?>

        $(document).ready(function() {

            $("#org_id").change(function() {

                if ($(this).val() != '') {

                    $('#year').attr('disabled', false);

                }

            })

        })

    <?php } else { ?>

        $(document).ready(function() {

            $('#year').attr('disabled', false);

        })

    <?php } ?>
</script>

<script>
    //serach option in select box

    <?php if (!isset($_GET['prid'])) { ?>

        $(document).ready(function() {

            $("#year").change(function() {

                if ($(this).val() != '') {

                    var org = $("#org_id").val();

                    var yr = $("#year").val();

                    if (org != '' && yr != '') {

                        $.ajax({

                            url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/charity/get_charity_pymnt_rqst.php",

                            data: {
                                org_id: org,
                                yr: yr
                            },

                            type: 'POST',

                            success: function(response) {

                                var resp = $.trim(response);

                                $("#charity_bind").html(resp);

                            }

                        })

                    }

                } else {

                    $("#charity_bind").html('');

                }

            });

        });

    <?php } ?>
</script>
<!-- Charity End -->
<script>
    //<!-- sreedhar for vendor payment request 7-12-23 -->
    $(document).ready(function() {
        $("#prjnm").change(function() {
            resetsr();
        });
        $("#vendornm").change(function() {
            var id = $(this).val();
            resetsr();
            // creditdebitfunction_v(id,'Vendor')
        })
    })

    function vndnmchangfun() {
        var vnd_id = $('#vendornm').val();
        var vnd_cr_limit = $("#crlimitV").val();
        var vend_balance = 0;
        var debitCreditFrmted = 0

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/getdetailsonamnt.php",
            data: {
                action: 'totalamtreqVendorBasis',
                vnd_id: vnd_id,
            },
            type: 'POST',

            success: function(response) {
                var parsedResponse = JSON.parse(response);
                var ReqPendingAmountAdj = parsedResponse.ReqPendingAmountAdj; // Adjustment Entry Pending (Work Vendor)
                var ReqPendingAmountJrnlExp = parsedResponse.ReqPendingAmountJrnlExp; // Journal Expense Payment Pending (Work Vendor)
                var TotPendingPayReq = parsedResponse.TotPendingPayReq; // Payment request pending (Vendor & Work Vendor)
                var TotPendingPayAssign = parsedResponse.TotPendingPayAssign; // Payment Assignment Pending (Vendor & Work Vendor)
                var TotPending4BankImport = parsedResponse.TotPending4BankImport; // Pending for banking Import (Approved PayReq - Assign Approved Payments)
                var debitCrdit = parsedResponse.debitCrdit; // Overall Debit Credit balance (payments & Invoices for the Vendor)
                var TotInprocss4Vendor = parsedResponse.TotInprocss4Vendor; // (PaymentReq Pending + Assignment Pending)
                var VendBalance = parsedResponse.VendBalance; // (PaymentReq Pending + Assignment Pending)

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

                if(TotInprocss4Vendor == 0){
                    TotInprocss4Vendor = parseFloat(TotInprocss4Vendor).toFixed(2);
                }else {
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

                // Handling vendor balance display
                $("#balance_vend").val(vend_balance);
                let formattedBalance = Math.abs(vend_balance); // Absolute value for balance
                formattedBalance = parseFloat(formattedBalance).toFixed(2); // Format to 2 decimal places
                let suffix = vend_balance < 0 ? ' Dr' : ' Cr'; // Add suffix based on balance
                formattedBalance += vend_balance === 0 ? '' : suffix; // No suffix if balance is 0
                $("#balance_vend_Sw").val(formattedBalance);
            }

        })
    }

    function gtinamnt() {
        showSbPrj();
        var j_o_no = $('#jobodrnum').val();
        var p_no = $('#prjnm').val();
        var vnd_id = $('#vendornm').val();
        // alert(vnd_id);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/getdetailsonamnt.php",
            data: {
                action: 'inv_amnt',
                j_o_no: j_o_no,
                p_no: p_no,
                vnd_id: vnd_id,
            },
            type: 'POST',
            success: function(response) {
                var parsedResponse = JSON.parse(response);
                
                
                var value1 = parsedResponse.value1 || 0; // Default to 0 if null
                var value3 = parseFloat(parsedResponse.value3) || 0; // Ensure value is a number, default to 0
                var value4 = parsedResponse.value4; // JO Credit limit ID
                var value5 = parseFloat(parsedResponse.value5) || 0; // Default to 0 if null
                var value6 = parseFloat(parsedResponse.value6) || 0; // Default to 0 if null
                var value7 = parseFloat(parsedResponse.value7) || 0; // Default to 0 if null
                var value8 = parseFloat(parsedResponse.value8) || 0; // Default to 0 if null
                var value90 = parseFloat(parsedResponse.value90) || 0; // Ensure it's a number
                var AssignPendingAmountVenJob = parseFloat(parsedResponse.AssignPendingAmountVenJob) || 0;
                var JObReqPendingAmountV = parseFloat(parsedResponse.JObReqPendingAmountV) || 0;

                // // Assigning parsed values
                // var value1 = parsedResponse.value1;
                // var value3 = parseFloat(parsedResponse.value3).toFixed(2); // Always format to 2 decimal places
                // var value4 = parsedResponse.value4;
                // var value5 = parsedResponse.value5;
                // var value6 = parseFloat(parsedResponse.value6); // Keep as a number for calculations
                // var value7 = parseFloat(parsedResponse.value7); // Keep as a number for calculations
                // var value8 = parseFloat(parsedResponse.value8); // Keep as a number for further checks
                // var value90 = parseFloat(parsedResponse.value90).toFixed(2);
                // var AssignPendingAmountVenJob = parseFloat(parsedResponse.AssignPendingAmountVenJob).toFixed(2);
                // var JObReqPendingAmountV = parseFloat(parsedResponse.JObReqPendingAmountV).toFixed(2);

                // Setting values in the input fields
                $("#invcval").val(value1); // Vendor invoice value based on JO
                $("#jobCrlimit").val(value3); // Job order credit limit
                $("#jocrlimid").val(value4); // Jo Crlimit id
                $("#workval").val(value5); // Job work value
                $("#JoWisPayrqPen").val(JObReqPendingAmountV); // Total Payment request pending Jo wise
                $("#JoWisPayAssignPen").val(AssignPendingAmountVenJob); // Total amount Assignment Pending Jo wise
                $("#prosAmnt").val(value6.toFixed(2)); // Total in-process amount Job order wise
                $("#paidamt").val(value7.toFixed(2)); // Total paid amount Job order wise
                $("#bnkingImpPending").val(value90); // Banking import pending JO basis
                $("#amtpend").val(value8); // Balance amount Job Order wise (#Elegible Amount to raise)
                if (value8 < 0) {
                    value8 = Math.abs(value8).toFixed(2); // Format to 2 decimal places
                    value8 = value8 + ' Dr'; // Append Dr for negative values
                } else if (value8 > 0) {
                    value8 = value8.toFixed(2); // Format to 2 decimal places
                    value8 = value8 + ' Cr'; // Append Cr for positive values
                } else {
                    value8 = value8.toFixed(2); // Format to 2 decimal places if zero
                }
                // Setting formatted value8
                $("#amtpend_Sw").val(value8); // Balance amount Job Order wise (#Eligible Amount to raise)
            }

        })
    }

    function detialSripopup2(button) {
        var invid = $(button).siblings('.inv_id').val();
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/getdetailsonamnt.php",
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
        $("#invdtlmodbdy").html("");

        var j_o_no = $('#jobodrnum').val();
        var vnd_id = $('#vendornm').val();
        var resButNotApprv = ''
        var penToAssign = ''
        var totInprocessAmount = ''
        var penToBankingImport = ''
        var adjEntry = $("#AdjPending").val();
        var JournalExp = $("#JrnlExpPending").val();

        if (clickedInputField == 'vendorWiseDetails') {
            action = "vendorWiseDetails";
            resButNotApprv = $("#pendingtoApprove").val();
            penToAssign = $("#pendingtoAsign").val();
            totInprocessAmount = $("#totInprocessVend").val();
            penToBankingImport = $("#bankimport").val();
            variable1 = adjEntry;
            variable2 = JournalExp;
            $("#invdtlmodhead").html('Total Inprocess Amount Details');
        } else if (clickedInputField == 'JoWiseDetailsView') {
            action = "JoWiseDetailsView";
            resButNotApprv = $("#JoWisPayrqPen").val(); // Total Payment request pending Jo wise
            penToAssign = $("#JoWisPayAssignPen").val(); // Total amount Assignment Pending Jo wise
            penToBankingImport = $("#bnkingImpPending").val(); // Banking import pending jo wise
            totInprocessAmount = $("#prosAmnt").val(); // Total inprocess amount Jo Wise
            $("#invdtlmodhead").html('Job Order Wise:Total In-process Amount');
        }

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/getdetailsonamnt.php",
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

    function detialSripopup(usrtype, clickedInputField) {
        $("#invdtlmodbdy").html("");
        $("#invdtlmodhead").html("Vendor Invoice Details");
        var action = "";
        var ids = "";
        // var joborderid = $("#iddsr").val(); 
        var crlimtid = $("#crlimtid").val();
        var jocrlimid = $("#jocrlimid").val();
        var j_o_no = $('#jobodrnum').val();
        var vnd_id = $('#vendornm').val();
        var p_no = $('#prjnm').val();
        var extraSend = '';
        if (clickedInputField === 'crlimit') {
            action = "crlDtlsSri";
            ids = crlimtid;
        } else if (clickedInputField === 'invcval') {
            action = "vendinvoices";
            ids = vnd_id;
        } else if (clickedInputField == 'jobCrlimit') {
            action = "crlDtlsSri";
            ids = jocrlimid;
        } else if (clickedInputField == 'totprosamnt') {
            action = "dtlsprsamnt";
            ids = vnd_id;
            usrtype = j_o_no;
            $("#invdtlmodhead").html('Job Order :Total Processed Amount');
        } else if (clickedInputField == 'jobodervalue') {
            action = "jobodervalue";
            ids = vnd_id;
            $("#invdtlmodhead").html('Job Oder Details View ');
        } else if (clickedInputField == 'deatilsview') {
            action = "deatilsview";
            ids = $('#inpamV').val();
            p_no = $('#pendingtoAsign').val();
            j_o_no = $('#pendingtoApprove').val();
            usrtype = $('#vendornm').val();
            extraSend = $('#bankimport').val();

            $("#invdtlmodhead").html('Tottal Inprocess Amount Details');
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: action,
                invid: ids,
                usrtype: usrtype,
                p_no: p_no,
                j_o_no: j_o_no,
                extraSend: extraSend
            },
            success: function(res) {
                $("#invdtlmodbdy").html(res);
                if (action == "crlDtlsSri") {
                    $("#invdtlmodhead").html('Vendor Credit Limit Details');
                }
            }
        });
    }

    function resetsr() {
        $("#jobodrval").val('');
        $("#jobCrlimit").val('');
        $("#workval").val('');
        $("#invcval").val('');
        $("#paidamt").val('');
        $("#amtpend").val('');
        $("#amtpend_Sw").val('');
        $("#iddsr").val('');
        $("#jocrlimid").val('');
        $("#prosAmnt").val('');
        $("#jobodrnum").empty().append('<option value="">Choose Project First</option>');
        $("#vendornm").change(function() {
            $("#jobodrnum").empty().append('<option value="">Choose Project First</option>');
        })
    }

    function showvendorledger() {
        var vnd_id = $('#vendornm').val();
        $.ajax({
            url: "getdetailsonamnt.php",
            type: "POST",
            data: {
                action: "showvendorledgerstmt",
                cust_id: vnd_id,
            },
            success: function(res) {
                alert(res);
                $(".modal-title").html("Vendor Ledger Statement");
                $(".modal-body").html(res);
            }
        });
    }
</script><!--- end of chnaged code of sreedhar for the vendor payment request edit and entery both are hear---->