<script>
    $("#credit_to").change(function() {
      var headName = $("#othrhead option:selected").text().trim();

      // Run only for TRANSPORTER
      if (headName !== "TRANSPORTER") {
          return;
      }

      trnsport_amountFun();
      var trnsid = $(this).val();
      //alert("trnsid");
      if (trnsid) {
        $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/get_subprj_po_dtls.php",
          data: {
            trns_id: trnsid
          },
          type: 'POST',
          success: function(response) {
          //console.log(response);
            var res = JSON.parse(response);

            var trnscramnt = res.tcrltm;
            if (!trnscramnt || trnscramnt === "null") {
              trnscramnt = "0.00";
            }
            $("#Trnsprtcrlim").val(trnscramnt);

            var displayAmount = trnscramnt + " Cr";
            $("#crlim_tr").val(displayAmount);
            $("#trnsid").val(res.tid ? res.tid : 0);
          }
        });
      } else {
        $("#crlim_tr").val('');
        $("#Trnsprtcrlim").val('');
        $("#trnsid").val('');
      }
    });

    function trnsport_amountFun() {
        var trnsprtnm = $('#credit_to').val();
        var editid = $('#editid').val();
        if (trnsprtnm != '') {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/gettransportledger.php",
            data: {
            action: "trnsprtAmountdtls",
            trnsprtid: trnsprtnm,
            pageType: editid
            },
            type: "POST",
            success: function(response) {
            //console.log(response);
              var data = JSON.parse(response);
              var Trnsprt_dr_crVal1 = data.Trnsprt_dr_crVal1;
              var Trnsprt_dr_crVal2 = data.Trnsprt_dr_crVal2;
              var trnsportBalance = data.TransporterBalance;

              var ReqPendingAmountAdj = parseFloat(data.ReqPendingAmountAdj) || 0;
              var ReqPendingAmountJrnlExp = parseFloat(data.ReqPendingAmountJrnlExp) || 0;
              var DirectDebitPendingPay = parseFloat(data.DirectDebitPendingPay) || 0;

              var debitCrdit = parseFloat(data.debitCrdit) || 0;
              $('#trandt_cr_bal').val(debitCrdit < 0 ? Math.abs(debitCrdit).toFixed(2) + " Dr": debitCrdit > 0 ? debitCrdit.toFixed(2) + " Cr": "0.00");

              $('#trandt_cr_bal').val(data.debitCrdit);
              $('#trnsprt_dcbal').val(Trnsprt_dr_crVal2);

              var inprocessAmntT = parseFloat(data.TotInprocss4Transporter) || 0;
              $('#inprocessAmntT').val(inprocessAmntT < 0 ? Math.abs(inprocessAmntT).toFixed(2) + " Dr": inprocessAmntT > 0 ? inprocessAmntT.toFixed(2) + " Cr": "0.00");

              $('#inpamST').val(data.TotInprocss4Transporter);
              $('#pendingtoAsignT').val(data.TotPendingPayAssign);
              $('#bankimportT').val(data.TotPending4BankImport); //- total approved payment assign
              $('#pendingtoApproveT').val(data.TotPendingPayReq);
              $('#chqReqapvednotcnclT').val(data.chqReqapvednotcncl);

              var x = parseFloat($("#Trnsprtcrlim").val().replace(/,/g, '')) || 0;
              var y = parseFloat(trnsportBalance) || 0;

              $("#adjPenT").val(ReqPendingAmountAdj);
              $("#jrnlExpPenT").val(ReqPendingAmountJrnlExp);
              $("#DirDbPenT").val(DirectDebitPendingPay);

              balnceAmntTrnsprt = parseFloat(balnceAmntTrnsprt) || 0;
              $("#balnceAmntTrnsprt").val(balnceAmntTrnsprt < 0 ? Math.abs(balnceAmntTrnsprt).toFixed(2) + " Dr": balnceAmntTrnsprt > 0 ? balnceAmntTrnsprt.toFixed(2) + " Cr" : "0.00");
            }
        });
        }
    }

    function detialmodels(usrtype, clickedInputField) {
        $("#invdtlmodhead").html("Please Wait for a While...");
        $("#invdtlmodbdy").html('<p style="text-align:center;padding:20px;">Loading...</p>');

        if (clickedInputField == 'trnsCreditLimit_dtls') {
        var action = "trnsCreditLimit_dtls";
        var trnsprtid = $('#trnsid').val();
        $("#invdtlmodhead").html("Transporter Credit Limit");
        } else if (clickedInputField == 'detailsView') {
        action = "detailsView";
        var trnsprtid = $('#credit_to').val();
        var totl_inpamntS = $('#inpamST').val();
        var pendingtoAsign = $('#pendingtoAsignT').val();
        var pendingtoApprove = $('#pendingtoApproveT').val();
        var penToBankingImport = $('#bankimportT').val();
        var chqReqapvednotcncl = $('#chqReqapvednotcnclT').val();
        var editid = $('#editid').val();

        var adjPen = $("#adjPenT").val();
        var jrnlExpPen = $("#jrnlExpPenT").val();
        var DirDbPen = $("#DirDbPenT").val();

        $("#invdtlmodhead").html('Tottal Inprocess Amount Details');
        }

        //(action);

        $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/gettransportledger.php",
        type: "POST",
        data: {
            action: action,
            trnsprtid: trnsprtid,
            usrtype: usrtype,
            totl_inpamntS: totl_inpamntS,
            pendingtoAsign: pendingtoAsign,
            pendingtoApprove: pendingtoApprove,
            penToBankingImport: penToBankingImport,
            chqReqapvednotcncl: chqReqapvednotcncl,
            variable1: adjPen,
            variable2: jrnlExpPen,
            variable3: DirDbPen,
            pageType: editid

        },
        success: function(res) {
            $("#invdtlmodbdy").html(res);
        },
        error: function(xhr, status, err) {
            $("#invdtlmodbdy").html("<p style='color:red;padding:15px;'>Error loading data. Please try again.</p>");
        }
        });
    }

    function showtransporterledger() {
        var trans_id = $('#credit_to').val();
        $("#invdtlmodhead").html("Please Wait for a While...");
        $("#invdtlmodbdy").html('<p style="text-align:center;padding:20px;">Loading...</p>');
        $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/gettransportledger.php",
        type: "POST",
        data: {
            action: "showtransporterledgerstmt",
            cust_id: trans_id,
        },
        success: function(res) {
            $("#invdtlmodhead").html("Transporter Ledger Statement");
            $("#invdtlmodbdy").html(res);
        }
        });
    }

    

</script>