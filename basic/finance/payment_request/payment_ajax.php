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

<!--Supplier start-->
<script>
    $(document).ready(function () {
      $('#splrnm').selectize({
        sortField: 'text'
      });
    });
  </script>

  <!-- Get Cr Limit & Project As Per Supplier Selection -->
  <script type="text/javascript">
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

    $(document).ready(function(){
      $("#splrnm").change(function(){
        getCrPrj();
      });
    });

  <?php // if(isset($_GET['prid'])) { ?>
    // $(document).ready(function(){
    //   getCrPrj();
    // });
  <?php // } ?>
  </script>
  <!-- End of Get Cr Limit & Project As Per Supplier Selection -->

  <!-- Get PO As Per Project Selection -->
  <script type="text/javascript">
    $(document).ready(function(){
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
    });
  </script>
  <!-- End of Get PO As Per Project Selection -->

  <!-- Get PO Details As Per PO No. Selection -->
  <script type="text/javascript">
    $(document).ready(function(){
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
              
              document.getElementById("poamt").value = poinfo[0];
              document.getElementById("podt").value = poinfo[1];
              document.getElementById("trnsprtamt").value = poinfo[2];
              document.getElementById("inspcamt").value = poinfo[3];
            }
          });
        }
        else {
          $("#poamt").val("");
          $("#podt").val("");
          $("#trnsprtamt").val("");
          $("#inspcamt").val("");
        }
      });
    });
  </script>
  <!-- End of Get PO Details As Per PO No. Selection -->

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

    $(document).ready(function(){
      $("#po_num").change(function(){
        showPR();
      });
    });

  <?php if (isset($_GET['prid'])) { ?>
    $(document).ready(function(){
      showPR();
    });
  <?php } ?>
  </script>