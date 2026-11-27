<script src="<?php echo SITE_URL; ?>/basic/finance/js/finance_payment.js"></script>
<script>
  function getCrPrj() { // function working when supplier is changed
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
          document.getElementById("podt").value = poinfo[1];//po date
          document.getElementById("poamt").value = poinfo[0];//po total amount
          document.getElementById("trnsprtamt").value = poinfo[2];//po transport amount
          document.getElementById("inspcamt").value = poinfo[3];//po inspection amount
          document.getElementById("chequeamt").value = poinfo[4];//po cheque amount
          document.getElementById("lcamt").value = poinfo[5];//po LC amount
          document.getElementById("creditamt").value = poinfo[6];//po request amount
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

  // Get pr details as per supplier section 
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
          url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplier/get_pr_dtls.php",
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
  /*function getrequestvalue(id){
    var request = $("#reqamt"+id).val();
    var balance = $("#remain_bal"+id).val();
    if(Number(request) > Number(balance)) {
      $("#reqamt"+id).val("");
      alert("Request Amount Should be less or equal to balance amount");
      $("#reqamt"+id).css("border","1px solid #ec1313");
      $("#reqamt"+id).focus();
    }
  }*/
  /*function gettransvalue($value){
    var transbalance = $value;
    var trans_transport = $('#trans_req').val();
    if(Number(trans_transport) > Number(transbalance)) {
      $("#trans_req").val("");
      alert("Request Amount Should be less or equal to balance amount");
      $("#trans_req").css("border","1px solid #ec1313");
      $("#trans_req").focus();
    }
  }
  function getinspectionvalue($value){
    var inspectbalance = $value;
    var trans_inspection = $('#trans_inspection').val();
    if(Number(trans_inspection) > Number(inspectbalance)) {
      $("#trans_inspection").val("");
      alert("Request Amount Should be less or equal to balance amount");
      $("#trans_inspection").css("border","1px solid #ec1313");
      $("#trans_inspection").focus();
    }
  }*/
  //validation for 
  $("#paysbmt").click(function() {
    var reqamt = document.getElementsByName('reqamt[]');
    var balance = $('#balance').val();
    var trnsprtamt = $('#trnsprtamt').val();
    var inspcamt = $('#inspcamt').val();
    var trans_transport = $('#trans_req').val();
    var trans_inspection = $('#trans_inspection').val();
    var reqmsg = $('#reqmsg').val();
    var finalrequest = $('#final_req_amt').val();
    for (i = 0; i < reqamt.length; i++) {
      if (reqamt[i].value == "") {
        alert("Provide The Request Amount");
        reqamt[i].focus(); 
        return false;
      }
    } 
    if(Number(trans_transport) > Number(trnsprtamt)){
      $("#trans_reqmsg").html("!Transport Amount Should be Less Than Or Equal To Transport fees");
      $("#errortrans_req").show().delay(6000).fadeOut();
      $('#trans_req').css("border", "1px solid #ec1313");
      $("#trans_req").delay(5000).css("border", "1px solid #ccc");
      $('#trans_req').focus();
      return false;
    }else if(Number(trans_inspection) > Number(inspcamt)){
      $('#payreqfor').css("border","1px solid #D3D3D3");
      $('.t_ttl').css("border","2px solid #ec1313");
      alert("Request Amount Should be Less Than Or Equal To Inspection fees");
      $('.t_ttl').focus();
      return false;
    }else if(Number(finalrequest) > Number(balance) ){
      $("#final_req_amtmsg").html("!Final Request Amount Should Be Less Than Or Equal To PO Balance");
      $("#errorfinal_req_amt").show().delay(6000).fadeOut();
      $('#final_req_amt').css("border", "1px solid #ec1313");
      $("#final_req_amt").delay(5000).css("border", "1px solid #ccc");
      $('#final_req_amt').focus();
      //return false;
    }else if(reqmsg =='') {
      $("#reqmsgmsg").html("!Provide Some Message");
      $("#errorreqmsg").show().delay(6000).fadeOut();
      $('#reqmsg').css("border", "1px solid #ec1313");
      $("#reqmsg").delay(5000).css("border", "1px solid #ccc");
      $('#reqmsg').focus();
      return false;
    }else{
      return true;
    }
  });


  /* GET all organisation details for all payment request */
  /*function showsupplierdetails(parameter) {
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
  }*/
  /* GET all organisation details for all payment request End */










  /*//Get JO As Per Vendor Selection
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
          $("#jobodrval").val(joval[0]);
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
  }*/
</script>
<!--Vendor End-->

<!--Supplier Section ajax file-->
<script type="text/javascript">
  //Get Cr Limit & Project As Per Supplier Selection 
  
  
  
</script>
<!-- Get PRs As Per PO Selection -->
<script type="text/javascript">
  
  <?php if (isset($_GET['prid'])) { ?>
    $(document).ready(function() {
      showPR();
    });
  <?php } ?>
</script>
<!-- Transporter -->

<script type="text/javascript">
  /*$(document).ready(function() {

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

            $("#bms_id").html(resp.tbms);

            $("#po_no").html(resp.pos);

          }

        });

      } else {

        $("#subprj_id").html("<option value=''>Pick A Valid Project</option>");

        $("#bms_id").html("<option value=''>Pick A Valid Project</option>");

        $("#po_no").html("<option value=''>Pick A Valid Project</option>");

      }

    });

  });*/
</script>
<script type="text/javascript">
  /*function calc() {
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
  }*/
</script>
<script>
  /*$("#trnsprtnm").change(function() {
    var trnsid = $(this).val();
    $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype=' + "transporter" + '&id=' + trnsid + '&subtype=' + 3).fadeIn('fast');
  });*/
</script>
<!--End Transporter -->
<!-- GST START -->

<script>
  //Get Cr limit & project Details As Per Vendor Selection
  /*function getGST() {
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
  });*/
  /* Gst payment request section  End*/
</script>
<!--END GST-->
<!--Start Collection -->

<script type="text/javascript">
  /*$(document).ready(function() {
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
  }*/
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
    // $(document).ready(function() {
    //   $(".rentdetails").change(function() {
    //     if ($(this).val() != '') {
    //       var org = $("#org_id").val();
    //       var yr = $("#year").val();
    //       var mnth = $("#month").val();
    //       var typ = $("#type").val();
    //       var prps = $("#purpose").val();
    //       if (org != '' && yr != '' && mnth != '' && typ != '' && prps != '') {
    //         $.ajax({
    //           url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/rent/get_rnt_pymnt_rqst.php",
    //           data: {
    //             org_id: org,
    //             yr_nm: yr,
    //             mnth_nm: mnth,
    //             type: typ,
    //             purpose: prps
    //           },
    //           type: 'POST',
    //           success: function(response) {
    //             var resp = $.trim(response);
    //             $("#rent_bind").html(resp);
    //           }
    //         })
    //       }
    //     } else {
    //       $("#rent_bind").html('');
    //     }
    //   });
    //   $('#month').change(function() {
    //     var monthnum = $("#month").val() - 1;
    //     var monthname = getMonthName(monthnum);
    //     $("#rent_month_dtls").show();
    //     $("#rentmonth").val(monthname);
    //   });

    //   function getMonthName(monthNumber) { // Function used to get month name from number
    //     const date = new Date();
    //     date.setMonth(monthNumber - 1);

    //     return date.toLocaleString('en-US', {
    //       month: 'long'
    //     });
    //   }
    // });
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
    /*$("#prtclr").change(function() {
      var prtclr = $("#prtclr").val();
      var othrhead = $("#othrhead").val();
      if (prtclr != "") {
        $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype=' + "collection" + '&id=' + prtclr + '&subtype=' + othrhead).fadeIn('fast');
      }
    });*/
  });

  /*function getPrtclr() {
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
  });*/
</script>
<!-- End Others -->
<!--Start Charity-->
<!-- <script>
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
</script> -->

<!-- <script>
  //serach option in select box

  <?php if (!isset($_GET['prid'])) { ?>

    $(document).ready(function() {

      $(".rentdetails").change(function() {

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

                $("#rent_bind").html(resp);

              }

            })

          }

        } else {

          $("#rent_bind").html('');

        }

      });

    });

  <?php } ?>
</script>-->
<script>
  /*$(document).ready(function() {
    $("#prjnm").change(function() {
      resetsr();
    });
    $("#vendornm").change(function() {
      var id = $(this).val();
      resetsr();
      // creditdebitfunction_v(id,'Vendor')
      vndnmchangfun();
    })
  })


  function onlyforeditupdate() { // This is done on 
    var vndrid = $("#vendornm").val();
    if (vndrid != "") {
      $.ajax({
        url: "get_cr_prj_dtls.php",
        data: {
          vendornm: vndrid
        },
        type: 'POST',
        success: function(response) {
          var resp = JSON.parse(response);
          var crditl = resp.crdtlmt; //25-12-2023 Sreedhar
          $("#crlimitV").val(crditl);
          crditl += ' Cr';
          $("#crlimit").val(crditl); // added by Sreedhar Vendor part
          $("#crlimtid").val(resp.crdtlmtid); //sreedhar added part
          $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype=' + "vendor" + '&id=' + vndrid + '&subtype=' + 2).fadeIn('fast');
        }
      });
    }
  }

  function vndnmchangfun() {
    var vnd_id = $('#vendornm').val();
    // var isupdate = $("#isupdate").val();  // this is if there is edit was doing then value 1


    $.ajax({
      url: "<?php echo SITE_URL; ?>/basic/finance/payment/getdetailsonamnt.php",
      data: {
        action: 'totalamtreqVendorBasis',
        vnd_id: vnd_id,
      },
      type: 'POST',
      success: function(response) {
        var parsedResponse = JSON.parse(response);
        var totraised = parsedResponse.totraised;
        var totpenforAsign = parsedResponse.totpenforAsign;
        var totpendforapprv = parsedResponse.totpendforapprv;
        var penToBankingImport = parsedResponse.penToBankingImport;

        $("#inpamV").val(totraised); // total amount raised 
        $("#bankimport").val(penToBankingImport); // total amount raised 
        var value2 = parsedResponse.val2;
        var value1 = parsedResponse.val1;
        $("#dt_cr_bal").val(value1);
        $("#vdt_cr_bal").val(value2);

        // totraised += ' Dr';
        $("#totInprocessVend").val(totraised); // total amount raised 
        $("#pendingtoAsign").val(totpenforAsign); // raised req approve but pending to assiegn
        $("#pendingtoApprove").val(totpendforapprv); // pending for req raised approve

        var x = parseFloat($("#crlimitV").val().replace(/,/g, '')) || 0;
        var y = parseFloat($("#vdt_cr_bal").val().replace(/,/g, '')) || 0;
        var z = parseFloat($("#inpamV").val().replace(/,/g, '')) || 0;


        var sbal = x + y - z;
        // if(isupdate == 1){
        //   var reqamount = $("#reqamount").val();
        //   reqamount = parseFloat(reqamount);
        //   sbal = (sbal + reqamount);
        // }
        sbal = sbal.toFixed(2);
        $("#balance_vend").val(sbal);
        // alert(sbal);
      }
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
        $(".modal-title").html("Vendor Ledger Statement");
        $(".modal-body").html(res);
      }
    });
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
        var value1 = parsedResponse.value1;
        var value3 = parsedResponse.value3;
        var value4 = parsedResponse.value4;
        if (value4 == 0) {
          value4 = ''
        }
        var value5 = parsedResponse.value5;
        var value6 = parsedResponse.value6;
        var value7 = parsedResponse.value7;
        var value8 = parsedResponse.value8;
        var parsedValue1 = parseFloat(value1);
        var parsedValue3 = parseFloat(value3);
        var parsedValue6 = parseFloat(value6);
        var parsedValue7 = parseFloat(value7);
        $("#invcval").val(value1);
        $("#jobCrlimit").val(value3);
        $("#jocrlimid").val(value4);
        $("#workval").val(value5);
        $("#prosAmnt").val(value6);
        $("#paidamt").val(value7);
        $("#amtpend").val(value8);

        function convertToInteger(value) {
          return parseInt(parseFloat(value));
        }
        var floatValue1 = parseFloat(value1);
        var floatValue3 = parseFloat(value3);
        var floatValue6 = parseFloat(value6);
        var floatValue7 = parseFloat(value7);

        if (!isNaN(floatValue1) && !isNaN(floatValue3) && !isNaN(floatValue6) && !isNaN(floatValue7)) {
          var joBalance = (floatValue1 + floatValue3) - (floatValue6 + floatValue7);
          if (!isNaN(joBalance)) {
            joBalance = joBalance.toFixed(2);
            $("#amtpend").val(joBalance);
          } else {
            console.error("Error in calculating the balance.");
          }
        } else {
          console.error("One or more values are not valid numbers.");
        }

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
      ids = crlimtid; // credit limit id
      p_no = vnd_id; // vendor id
      alert(ids)

    } else if (clickedInputField === 'invcval') {
      action = "vendinvoices";
      ids = vnd_id;
    } else if (clickedInputField == 'jobCrlimit') {
      action = "crlDtlsSri";
      ids = jocrlimid;
      alert(ids)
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
    $("#iddsr").val('');
    $("#jocrlimid").val('');
    $("#prosAmnt").val('');
    $("#jobodrnum").empty().append('<option value="">Choose Project First</option>');
    $("#vendornm").change(function() {
      $("#jobodrnum").empty().append('<option value="">Choose Project First</option>');
    })
  }*/
</script> 