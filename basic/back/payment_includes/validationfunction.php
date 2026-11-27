<!-- script and css for search select box -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<script>
    $(document).ready(function () {
      $('#trnsprtnm, #prjid,#dbtr_typ,#splrnm,#vendornm,#orgnstn,#statenm,#othrhead,#org_id').selectize({
        sortField: 'text'
      });
    });
</script>
<!-- end -->
<script type="text/javascript">
	// function for numeric and decimal valution.
	function isNumber(evt) {
	    var charCode = (evt.which) ? evt.which : evt.keyCode;
	    if (charCode != 46 && charCode > 31 
	      && (charCode < 48 || charCode > 57))
	       return false;

	    return true;
	}
	// function for only alphabate
	function alphaOnly(event) {
	  var key = event.keyCode;
	  return ((key >= 65 && key <= 90) || key == 8);
	};
    /* Supplier payment request section */
    /* Supplier payment request section  End*/
    /* Vendor payment request section */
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
                $('.getdetails').load('getbeneficiary_details.php?requesttype='+"vendor"+'&id='+vndrid+'&subtype='+2).fadeIn('fast');
              }
            });
          }
          else {
            $("#crlimit").val('');
            $("#prjnm").html("<option value=''>Pick A Valid Vendor</option>");
          }
        });
    });
    //Get JO As Per Vendor Selection
    $("#prjnm").change(function(){
        var vndr = $("#vendornm").val();
        var prjid = $("#prjnm").val();
        if (prjid != "") {
          $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/finance/get_jo_dtls.php",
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
    //Payable Amount Calculation
    function showSbPrj() {
      var joboid = $("#jobodrnum").val();
      if (joboid != "") {
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/finance/get_joval.php",
          data:{jobodrnum:joboid},
          type:'POST',
          success:function(response) {
            var response = $.trim(response);
            var joval = response.split("#");
            $("#jobodrval").val(joval[0]);
            // Fetch of Table
            $.ajax({
              url:"<?php echo SITE_URL; ?>/basic/finance/get_subprj.php",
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
    //rate contract quantity
    function getrarecontractvalue(){
        $qty = $("#rate_contract_qty").val();
        $subprj_val = $("#subprj_val").val();
        $inprocess_amount = $("#inprocess_amount").val();
        $remaibalance = $subprj_val - $inprocess_amount;
        $totalbalance = $qty * $remaibalance;
        var subprj = $("#subprjid").val();
        var bmsid = $("#bmsid").val();
        var joborder = $("#jobodrnum").val();
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/finance/get_joborderqty.php",
          data:{subprj:subprj,bmsid:bmsid,joborder:joborder},
          type:'POST',
          success:function(response) {
            if($qty > response && response != 0){
                /*$('#avrate_contract_qty').val(response);*/
                $("#rate_contract_qty").val("");
                $("#rate_contract_qtymsg").html("!Provide accurate quantiy");
                $("#errorrate_contract_qty").show().delay(6000).fadeOut();
                $('#rate_contract_qty').css("border","1px solid #ec1313");
                $('#rate_contract_qty').focus();
                return false; 
            }else if(response == 0){
                /*$('#avrate_contract_qty').val(response);*/
                $("#rate_contract_qty").val("");
                $("#rate_contract_qtymsg").html("! Can't raise request for excess quantity");
                $("#errorrate_contract_qty").show().delay(6000).fadeOut();
                $('#rate_contract_qty').css("border","1px solid #ec1313");
                return false;
            }else{
              $('#avrate_contract_qty').val(response);
              $("#remain_bal").val($totalbalance);
            }
          }
        }); 
    }
     function calculation() {
           var ttl_tds = 0;
           var fnl_payamt = 0;
           var subprj_val = $("#spval").val();
           var reqamt = $("#reqamt").val();
           var tds_cent = $("#tds_cent").val();
           ttl_tds = ((reqamt * tds_cent)/100).toFixed(2);
           fnl_payamt = (reqamt - ttl_tds).toFixed(2);
           if (parseInt(fnl_payamt) > parseInt(reqamt)) {
             alert('Enter Valid TDS Deduction Percentage');
             $("#tds_cent").val('');
             $("#tds_val").val('');
             $("#payable_amt").val('');
           }else {
             $("#tds_val").val(ttl_tds);
             $("#payable_amt").val(fnl_payamt);
           }
         }
    /* Vendor payment request section  End*/
    /* Withdraw payment request section */
    /* Withdraw payment request section  End*/
    /* Gst payment request section */
    //Get Cr limit & project Details As Per Vendor Selection
    function getGST() {
      var orgnstn = $("#orgnstn").val();
      var statenm = $("#statenm").val();
      if (orgnstn != "" && statenm != "") {
        $.ajax({
          url:"get_gstno.php",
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
    /* Collection payment request section */
    /* Collection payment request section End */
    /* Other payment request section */
    /* Other payment request section End */
  //Get Bank/NBFC/Others As Per Loan Account Number Selection
  function getPrtclr() {
      var headdid = $("#othrhead").val();
      if (headdid != "") {
        $.ajax({
          url:"get_prtclr.php",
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

    //Get Cr limit & project Details As Per Vendor Selection
    $("#prjid").change(function(){
        var prjctid = $(this).val();
        if (prjctid != "") {
          $.ajax({
            url:"get_subprj_po_dtls.php",
            data:{prjid:prjctid},
            type:'POST',
            success:function(response) {
              var resp = JSON.parse(response);
              $("#subprj_id").html(resp.subprjs);
            }
          });
        }
        else {
          $("#subprj_id").html("<option value=''>Pick A Valid Project</option>");
        }
      });
  //Get clients As Per Debtor Selection
  $("#dbtr_typ").change(function(){
    getClients();
  });
  function getClients() {
    var dbtrid = $("#dbtr_typ").val();
    if (dbtrid != "") {
      $.ajax({
        url:"get_clients.php",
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
      /*if (dbtrid == "12") {
        $("#showTbl").show();
        $("#shwRAmt").hide();
      }
      else {
        $("#showTbl").hide();
        $("#shwRAmt").show();
      }*/
    }
    else {
      $("#client_nm").html("<option value=''>Select Valid Debtor</option>");
      $("#showTbl").hide();
      $("#shwRAmt").hide();
    }
  }
  <?php if (isset($_GET['prid'])) { ?>
    $(document).ready(function(){
      getClients();
    });
  <?php } ?>
  //End of Get clients As Per Debtor Selection
    /* FOR credit debit balance for all payment request for*/
	  function creditdebitfunction(id,parameter){
      var transportid = id;
      var parameter = parameter;
      if (transportid != "" && parameter != "") {
          $.ajax({
              url:"get_credit_debit_balance.php",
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
                url:"get_credit_debit_details.php",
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
    //Get Cr limit & project Details As Per Vendor Selection
    //Get Cr Limit & Project As Per Supplier Selection
    $("#splrnm").change(function(){
      getCrPrj();
    });
    function getCrPrj() {
      var splrid = $("#splrnm").val();
      if (splrid != "") {
        $.ajax({
          url:"get_crlmt_prj.php",
          data:{sup_id:splrid},
          type:'POST',
          success:function(response) {
            var res = JSON.parse(response);
            $("#crlim").val(res.crdtlmt);
            $("#prjctnm").html(res.prjnames);
          }
        });
      }
      else {
        $("#crlim").val('');
        $("#prjctnm").html("<option value=''>Pick A Valid Supplier</option>");
      }
    }
    //Get PO As Per Project Selection in supplier section
    $("#prjctnm").change(function(){
        var prjid = $(this).val();
        var splrid = $("#splrnm").val();

        if (prjid != "") {
          $.ajax({
            url:"get_po.php",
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
    //Get PO Details As Per PO No. Selection  in supplier section
    $("#po_num").change(function(){
        var ponm = $(this).val();

        if (ponm != "") {
          $.ajax({
            url:"get_po.php",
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
    //Get PRs As Per PO Selection in supplier section
    $("#po_num").change(function(){
      showPR();
    });
    function showPR() {
      var ponmbr = $("#po_num").val();
      if (ponmbr != "") {
        $.ajax({
          <?php if(isset($_GET['prid'])) { ?>            
            url:"updt_pr_dtls.php",
            data:{prqid:<?php echo $_GET['prid']; ?>},
          <?php } else{ ?>
            url:"get_pr_dtls.php",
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
  //Start of Calculations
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