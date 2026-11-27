<script src="<?php echo SITE_URL; ?>/basic/finance/js/finance_payment.js"></script>
<script>
    $(document).ready(function(){
        $("#vendornm").change(function(){
          var vndrid = $(this).val();
          if (vndrid != "") {
            $.ajax({
              url:"get_cr_prj_dtls.php",
              data:{vendornm:vndrid},
              type:'POST',
              success:function(response) {
                var resp = JSON.parse(response);
                $("#crlimit").val(resp.crdtlmt);
                $("#prjnm").html(resp.prjnames);
                $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype='+"vendor"+'&id='+vndrid+'&subtype='+2).fadeIn('fast');
              }
            });
          }
          else {
            $("#crlimit").val('');
            $("#prjnm").html("<option value=''>Pick A Valid Vendor</option>");
          }
        });
    });
  /* FOR credit debit balance for all payment request for*/
  function creditdebitfunction(id,parameter){
    //  document.getElementById('vbank').style.display = 'block';
      var transportid = id;
      var parameter = parameter;
      if (transportid != "" && parameter != "") {
          $.ajax({
              url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/get_credit_debit_balance.php",
              // url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/ajax_query.php",
              data:{transportid:transportid,parameter:parameter},
              type:'POST',
              success:function(response) {
                  $("#dt_cr_bal").val(response);
              }
          });
      }else {
        $("#dt_cr_bal").html("");
      }
    }
    /* FOR credit debit balance for all payment request for*/
  /* GET all organisation details for all payment request */
  function showsupplierdetails(parameter){
      var parameter = parameter;
      if(parameter == 'Supplier'){
        var requestid = $("#splrnm").val();
      }else if(parameter == 'Vendor'){
        var requestid = $("#vendornm").val();
      }else if(parameter == 'Transporter'){
        var requestid = $("#trnsprtnm").val();
      }
        if(requestid != ''){
            $.ajax({
                url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/get_credit_debit_details.php",
                data:{requestid:requestid,parameter:parameter},
                type:'POST',
                success:function(response) {
                    $('#myModal').modal('show');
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
      $("#prjnm").change(function(){
        var vndr = $("#vendornm").val();
        var prjid = $("#prjnm").val();
        if (prjid != "") {
          $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/get_jo_dtls.php",
            data:{vendornm:vndr,prjnm:prjid},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#jobodrnum").html(resp);
            }
          });
        }
        else {
          $("#jobodrnum").html("<option value=''>Pick A Valid Project</option>");
        }
    });
    //Get JO Value As Per JO Selection
    $("#jobodrnum").change(function(){
      showSbPrj();
    });
    function showSbPrj() {
      var joboid = $("#jobodrnum").val();
      if (joboid != "") {
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/get_joval.php",
          data:{jobodrnum:joboid},
          type:'POST',
          success:function(response) {
            var response = $.trim(response);
            var joval = response.split("#");
            $("#jobodrval").val(joval[0]);
            // Fetch of Table
            $.ajax({
              url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/get_subprj.php",
            <?php if(isset($_GET['prid'])) { ?>
              data:{jonum:joboid,jo_unqcd:joval[1],prqid:<?php echo $_GET['prid']; ?>},
            <?php } else{ ?>
              data:{jonum:joboid,jo_unqcd:joval[1],joborder_type:joval[2]},
            <?php } ?>
              type:'POST',
              success:function(resp) {
                var resp = $.trim(resp);
                $("#showSubPrj").html(resp);
              }
            });
          }
        });
      }
      else {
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
        url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/supplier/get_crlmt_prj.php",
        data:{sup_id:splrid},
        type:'POST',
        success:function(response) {
          var res = JSON.parse(response);
          $("#crlim").val(res.crdtlmt);
          $("#prjctnm").html(res.prjnames);
          $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype='+"supplier"+'&id='+splrid+'&subtype='+1).fadeIn('fast');
        }
      });
    }
    else {
      $("#crlim").val('');
      $("#prjctnm").html("<option value=''>Pick A Valid Supplier</option>");
    }
  }
  //Get PO As Per Project Selection
  $("#prjctnm").change(function(){
    var prjid = $(this).val();
    var splrid = $("#splrnm").val();

    if (prjid != "") {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/supplier/get_po.php",
        data:{prjj:prjid,supl:splrid},
        type:'POST',
        success:function(response) {
          var resp = $.trim(response);
          $("#po_num").html(resp);
        }
      });
    }
    else {
      $("#po_num").html("<option value=''>No PO Found</option>");
    }
  });
  //Get PO Details As Per PO No. Selection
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
          document.getElementById("organname").value = poinfo[5];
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
  });
</script>
  <!-- Get PRs As Per PO Selection -->
  <script type="text/javascript">
    function showPR() {
      var ponmbr = $("#po_num").val();
      if (ponmbr != "") {
        $.ajax({
          <?php if(isset($_GET['prid'])) { ?>            
            url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/supplier/updt_pr_dtls.php",
            data:{prqid:<?php echo $_GET['prid']; ?>},
          <?php } else{ ?>
            url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/supplier/get_pr_dtls.php",
            data:{ponm:ponmbr},
          <?php } ?>
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#prDtls").html(resp);
          }
        });
      }
      else {
        $("#prDtls").html('');
      }
    }
  <?php if (isset($_GET['prid'])) { ?>
    $(document).ready(function(){
      showPR();
    });
  <?php } ?>
  </script>
    <!-- Transporter -->

<script type="text/javascript">

    $(document).ready(function(){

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
 $("#trnsprtnm").change(function(){
        var trnsid = $(this).val();
        $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype='+"transporter"+'&id='+trnsid+'&subtype='+3).fadeIn('fast');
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
          url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/GST/get_gstno.php",
          data:{orgid:orgnstn,stateid:statenm},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#gstin").val(resp);
          }
        });
      }
      else {
        $("#gstin").val("");
      }
    }
    $(function () {
      $('#datetimepicker1, #datetimepicker2').datetimepicker({
        format:'YYYY-MM-DD',
      });
    });
    /* Gst payment request section  End*/

</script>
<!--END GST-->
  <!--Start Collection --> 

  <script type="text/javascript">
    $(document).ready(function(){
      $("#client_nm").change(function(){
        var client_nm = $("#client_nm").val();
        var dbtr_typ = $("#dbtr_typ").val();
        if (client_nm != "") {
          $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype='+"collection"+'&id='+client_nm+'&subtype='+dbtr_typ).fadeIn('fast');
        }
      });
    });

    $("#dbtr_typ").change(function(){
    getClients();
  });
  function getClients() {
    var dbtrid = $("#dbtr_typ").val();
    if (dbtrid != "") {
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/collection/get_clients.php",
      <?php if (isset($_GET['prid'])) { ?>
        data:{dbtr_typ:dbtrid,clnt:'<?php echo $clctnrow->client_nm; ?>'},
      <?php } else { ?>
        data:{dbtr_typ:dbtrid,clnt:''},
      <?php } ?>
        type:'POST',
        success:function(response) {
          var resp = $.trim(response);
          $("#client_nm").html(resp);
        }
      });
      $("#shwRAmt").show();
    }
    else {
      $("#client_nm").html("<option value=''>Select Valid Debtor</option>");
      $("#showTbl").hide();
      $("#shwRAmt").hide();
    }
  }
  </script>

  <!--END Collection --> 
  <!-- Start Rent -->
<script>
    <?php if(!isset($_GET['prid'])) {?>
    $(document).ready(function(){
      $("#org_id").change(function(){
        if($(this).val() != ''){
          $('#year').attr('disabled', false);
          $('#month').attr('disabled', false);
          $('#type').attr('disabled', false);
          $('#purpose').attr('disabled', false);
        }
      })    
    })
    <?php } else { ?>
      $(document).ready(function(){
        $('#year').attr('disabled', false);
        $('#purpose').attr('disabled', false);
        $('#type').attr('disabled', false);
        $('#month').attr('disabled', false);
      })
    <?php } ?>
</script>
<script>//serach option in select box
    <?php if(!isset($_GET['prid'])) {?>
    $(document).ready(function () {
        $(".rentdetails").change(function(){
            if($(this).val() != ''){
                var org = $("#org_id").val();
                var yr = $("#year").val();
                var mnth = $("#month").val();
                var typ = $("#type").val();
                var prps = $("#purpose").val();
                if(org !='' && yr !='' && mnth !='' && typ !='' && prps !=''){
                    $.ajax({
                        url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/rent/get_rnt_pymnt_rqst.php",
                        data:{org_id:org,yr_nm:yr,mnth_nm:mnth,type:typ,purpose:prps},
                        type:'POST',
                        success:function(response){
                          var resp = $.trim(response);
                          $("#rent_bind").html(resp);
                        }
                    })
                }
            }else {
                $("#rent_bind").html('');
            }
        });
        $('#month').change(function(){
            var monthnum = $("#month").val()-1;
           var monthname = getMonthName(monthnum);
           $("#rent_month_dtls").show();
           $("#rentmonth").val(monthname);
        });
        function getMonthName(monthNumber) {// Function used to get month name from number
          const date = new Date();
          date.setMonth(monthNumber - 1);

          return date.toLocaleString('en-US', { month: 'long' });
        }
    });
    <?php } ?>
</script> 
<script>
    <?php if(isset($_GET['prid'])) {?>
      $(document).ready(function () {
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/rent/updt_rnt_pymnt_rqst.php",
          data:{prqid:<?php echo $_GET['prid']; ?>,tl_rt:<?php echo $srow->ttl_rate; ?>},
          type:'POST',
          success:function(response){
            var resp = $.trim(response);
            $("#rent_bind").html(resp);
          }
        })
      })
    <?php }?>
</script> 
<!-- End Rent -->
<!-- Start Others -->
<script type="text/javascript">
    $(document).ready(function(){
      $("#prtclr").change(function(){
        var prtclr = $("#prtclr").val();
        var othrhead = $("#othrhead").val();
        if (prtclr != "") {
          $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/getbeneficiary_details.php?requesttype='+"collection"+'&id='+prtclr+'&subtype='+othrhead).fadeIn('fast');
        }
      });
    });
    
     function getPrtclr() {
      var headdid = $("#othrhead").val();
      if (headdid != "") {
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/others/get_prtclr.php",
          data:{othrhead:headdid},
          type:'POST',
          success:function(response) {
            var rslt = $.trim(response);
            $("#prtclr").html(rslt);
          }
        });
      }
      else {
        $("#prtclr").html("<option value=''>Pick A Valid Head</option>");
      }
    }
    
    $(document).ready(function(){
      $("#othrhead").change(function(){
        getPrtclr();
      });
    });
  </script>
  <!-- End Others -->
  <!--Start Charity-->
   <script>

  <?php if (!isset($_GET['prid'])) { ?>

    $(document).ready(function () {

      $("#org_id").change(function () {

        if ($(this).val() != '') {

          $('#year').attr('disabled', false);

        }

      })

    })

  <?php } else { ?>

    $(document).ready(function () {

      $('#year').attr('disabled', false);

    })

  <?php } ?>

</script>

<script>//serach option in select box

  <?php if (!isset($_GET['prid'])) { ?>

    $(document).ready(function () {

      $(".rentdetails").change(function () {

        if ($(this).val() != '') {

          var org = $("#org_id").val();

          var yr = $("#year").val();

          if (org != '' && yr != '') {

            $.ajax({

              url: "<?php echo SITE_URL; ?>/basic/finance/payment_request/charity/get_charity_pymnt_rqst.php",

              data: { org_id: org, yr: yr },

              type: 'POST',

              success: function (response) {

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

</script>
<!-- Charity End -->