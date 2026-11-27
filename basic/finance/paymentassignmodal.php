<?php 
  include("../config.php");
  if(isset($_POST['bankimportid']) && $_POST['bankimportid'] !=''){
    $bimpid = $_POST['bankimportid'];
    $dtlsqr = mysqli_query($con, "SELECT x.*,y.* FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND x.`id`='$bimpid' AND y.`status`='1'");
    $fthimps = mysqli_fetch_object($dtlsqr);
    //organisation section
    $orgnid = $fthimps->orgnstn_id;
    $orgqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$orgnid'");
    $fthorg = mysqli_fetch_object($orgqr);
    //bank details
    $bnkaccid = $fthimps->bnkacc_id;
    $bnkqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `id`='$bnkaccid'");
    $fthbacc = mysqli_fetch_object($bnkqr);
  }
?>
<script type="text/javascript">
    $("#trnscto").change(function() {
       var trnscto = $("#trnscto").val();
       var trnsctn_typ = $("#trnsc_type").val(); //transaction type like credit or debit
       var paidamt = $("#paidamt").val(); //payment amount
       var pay_bnkacc = $("#pay_bnkacc").val(); //bank account id
       var pay_orgnstn = $("#pay_orgnstn").val(); //Organisation
       var bankiportid = $("#bimpid").val(); //bank file import id
        if(trnscto == "vendor" || trnscto == "supplier" || trnscto == "transporter" || trnscto == "gst" || trnscto == "withdraw" || trnscto == "collection" || trnscto == "expense" || trnscto == "rent" || trnscto == "dd" || trnscto == "fd" || trnscto == "cheque" || trnscto == "salary_advance" || trnscto == "loan_advance" || trnscto == "loan_assignment" || trnscto == "lc_processing" || trnscto == "salary_processing" || trnscto == "bank_transfer" || trnscto == "operator") {
          $.ajax({
               url:"payassign_ajaxpage.php",
               data:{trnscto:trnscto,trnsctn_typ:trnsctn_typ,paidamt:paidamt,pay_bnkacc:pay_bnkacc,pay_orgnstn:pay_orgnstn,bankiportid:bankiportid},
               type:'POST',
               success:function(response) {
                  var resp = $.trim(response);
                  $("#showPForm").html(resp);
               },
              error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
              }
          });
        }
    });
    // payment submit section
    $('#payasgn').click(function(e) { 
      var pay_orgnstn = $("#pay_orgnstn").val();
      var trnscto = $("#trnscto").val();
      if(pay_orgnstn == ''){
          $("#pay_orgnstnmsg").html("! Please Select Tender");
          $("#errorpay_orgnstn").show().delay(2000).fadeOut();
          $('#pay_orgnstn').css("border","1px solid #ec1313");
          $('#pay_orgnstn').focus();
          return false;
      }else if(trnscto == '') {
         $('#orgnsn_name').css("border","1px solid #D3D3D3");
         $('#trnscto').css("border","2px solid #ec1313");
         alert("Select Transaction To");
         $('#trnscto').focus();
         return false;
      }else if(trnscto != ''){
        if(trnscto == 'supplier'){
          var suplrnm = $("#suplrnm").val();
          var prj_name = $("#prj_name").val();
          var ponum = $("#ponum").val();
          if(suplrnm =='') {
            $('#payreqfor').css("border","1px solid #D3D3D3");
            $('#suplrnm').css("border","2px solid #ec1313");
            alert("Pick The Supplier Name");
            $('#suplrnm').focus();
            return false;
          }else if (prj_name =='') {
            $('#payreqfor, #suplrnm').css("border","1px solid #D3D3D3");
            $('#prj_name').css("border","2px solid #ec1313");
            alert("Select Project Name");
            $('#prj_name').focus();
            return false;
          }else if (ponum =='') {
            $('#payreqfor, #suplrnm, #prj_name').css("border","1px solid #D3D3D3");
            $('#ponum').css("border","2px solid #ec1313");
            alert("Select PO Number");
            $('#ponum').focus();
            return false;
          }else {
            $.ajax({
               url:"payassign_submitpage.php",
               data:$("#paymentassignform").serialize(),//all form data
               type:'POST',
               success:function(response) {
                  if(response == 1){
                    alert('success');
                    location.reload();
                  }else if(response == 2){
                    alert('error');
                    location.reload();
                  }
               },
              error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
              }
            });
          }
        }else if(trnscto == 'vendor'){
          var vendornm = $("#vndrnm").val();
          var prjnm = $("#prjct_name").val();
          var jobodrnum = $("#jobodr_num").val();
          if(vendornm =='') {
            $('#vndrnm').css("border","2px solid #ec1313");
            alert("Pick The Vendor Name");
            $('#vndrnm').focus();
            return false;
          }else if (prjnm =='') {
            $('#vndrnm').css("border","1px solid #D3D3D3");
            $('#prjct_name').css("border","2px solid #ec1313");
            alert("Pick A Project Name");
            $('#prjct_name').focus();
            return false;
          }else if (jobodrnum =='') {
            $('#vndrnm').css("border","1px solid #D3D3D3");
            $('#jobodr_num').css("border","2px solid #ec1313");
            alert("Pick A Job Order Number");
            $('#jobodr_num').focus();
            return false;
          }else {
            $.ajax({
               url:"payassign_submitpage.php",
               data:$("#paymentassignform").serialize(),
               type:'POST',
               success:function(response) {
                  if(response == 1){
                    alert('success');
                    location.reload();
                  }else if(response == 2){
                    alert('error');
                    location.reload();
                  }
               },
              error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
              }
            });
          }
        }else if(trnscto == 'transporter'){
          var trnsprtrnm = $("#trnsprtrnm").val();
          var prjctnm = $("#prjctnm").val();
          var place_from = $("#place_from").val();
          var place_to = $("#place_to").val();
          var distance = $("#distance").val();
          var material_nm = $("#material_nm").val();
          var mtrl_weight = $("#mtrl_weight").val();
          var service_typ = $("#service_typ").val();
          var lry_model = $("#lry_model").val();
          var carrycap = $("#carrycap").val();
          var totalamnt = $("#totalamnt").val();
          if(trnsprtrnm =='') {
            $('#payreqfor').css("border","1px solid #D3D3D3");
            $('#trnsprtrnm').css("border","2px solid #ec1313");
            alert("Pick The Transporter Name");
            $('#trnsprtrnm').focus();
            return false;
          }else if (prjctnm =='') {
            $('#payreqfor, #trnsprtrnm').css("border","1px solid #D3D3D3");
            $('#prjctnm').css("border","2px solid #ec1313");
            alert("Pick A Project Name");
            $('#prjctnm').focus();
            return false;
          }else if (place_from =='') {
            $('#payreqfor, #trnsprtrnm, #prjctnm').css("border","1px solid #D3D3D3");
            $('#place_from').css("border","2px solid #ec1313");
            alert("Mention The Source Place Name");
            $('#place_from').focus();
            return false;
          }else if (place_to =='') {
            $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from').css("border","1px solid #D3D3D3");
            $('#place_to').css("border","2px solid #ec1313");
            alert("Mention The Destination Place Name");
            $('#place_to').focus();
            return false;
          }else if (distance =='') {
            $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to').css("border","1px solid #D3D3D3");
            $('#distance').css("border","2px solid #ec1313");
            alert("Mention Total distance");
            $('#distance').focus();
            return false;
          }else if (material_nm =='') {
            $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance').css("border","1px solid #D3D3D3");
            $('#material_nm').css("border","2px solid #ec1313");
            alert("Mention The material_nm Name");
            $('#material_nm').focus();
            return false;
          }else if (mtrl_weight =='') {
            $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance, #material_nm').css("border","1px solid #D3D3D3");
            $('#mtrl_weight').css("border","2px solid #ec1313");
            alert("Provide material_nm Weight");
            $('#mtrl_weight').focus();
            return false;
          }else if (service_typ =='') {
            $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance, #material_nm, #mtrl_weight').css("border","1px solid #D3D3D3");
            $('#service_typ').css("border","2px solid #ec1313");
            alert("Select Service Type");
            $('#service_typ').focus();
            return false;
          }else if (lry_model =='') {
            $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance, #material_nm, #mtrl_weight, #service_typ').css("border","1px solid #D3D3D3");
            $('#lry_model').css("border","2px solid #ec1313");
            alert("Mention The Lorry Model");
            $('#lry_model').focus();
            return false;
          }else if (carrycap =='') {
            $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance, #material_nm, #mtrl_weight, #service_typ, #lry_model').css("border","1px solid #D3D3D3");
            $('#carrycap').css("border","2px solid #ec1313");
            alert("Mention The Lorry Carrying Capacity");
            $('#carrycap').focus();
            return false;
          }else if (totalamnt =='') {
            $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance, #material_nm, #mtrl_weight, #service_typ, #lry_model, #carrycap').css("border","1px solid #D3D3D3");
            $('#totalamnt').css("border","2px solid #ec1313");
            alert("Mention The Total totalamnt");
            $('#totalamnt').focus();
            return false;
          }else if (adv_prcnt =='') {
            $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance, #material_nm, #mtrl_weight, #service_typ, #lry_model, #carrycap, #totalamnt').css("border","1px solid #D3D3D3");
            $('#adv_prcnt').css("border","2px solid #ec1313");
            alert("Mention The Advance Percentage");
            $('#adv_prcnt').focus();
            return false;
          }else if (trns_req_amt =='') {
            $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance, #material_nm, #mtrl_weight, #service_typ, #lry_model, #carrycap, #totalamnt, #adv_prcnt').css("border","1px solid #D3D3D3");
            $('#trns_req_amt').css("border","2px solid #ec1313");
            alert("Mention The Request totalamnt");
            $('#trns_req_amt').focus();
            return false;
          }else {
            $.ajax({
               url:"payassign_submitpage.php",
               data:$("#paymentassignform").serialize(),
               type:'POST',
               success:function(response) {
                  if(response == 1){
                    alert('success');
                    location.reload();
                  }else if(response == 2){
                    alert('error');
                    location.reload();
                  }
               },
              error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
              }
            });
          }
        }else if(trnscto == 'gst'){
            var organisation = $("#organisation").val();
            var state_nm = $("#state_nm").val();
            var gstnum = $("#gstnum").val();
            var fromdate = $("#fromdate").val();
            var todate = $("#todate").val();
            if(organisation =='') {
              $('#payreqfor').css("border","1px solid #D3D3D3");
              $('#organisation').css("border","2px solid #ec1313");
              alert("Select Organisation");
              $('#organisation').focus();
              return false;
            }else if(state_nm =='') {
                $('#payreqfor, #organisation').css("border","1px solid #D3D3D3");
              $('#state_nm').css("border","2px solid #ec1313");
              alert("Select State");
              $('#state_nm').focus();
              return false;
            }else if(gstnum =='') {
                $('#payreqfor, #organisation, #state_nm').css("border","1px solid #D3D3D3");
                $('#gstnum').css("border","2px solid #ec1313");
                alert("GST Can't Be Blank");
                $('#gstnum').focus();
                return false;
            }else if(fromdate =='') {
                $('#payreqfor, #organisation, #state_nm, #gstnum').css("border","1px solid #D3D3D3");
                $('#fromdate').css("border","2px solid #ec1313");
                alert("Pick The From Date");
                $('#fromdate').focus();
                return false;
            }else if(todate =='') {
                $('#payreqfor, #organisation, #state_nm, #gstnum, #fromdate').css("border","1px solid #D3D3D3");
                $('#todate').css("border","2px solid #ec1313");
                alert("Pick The To Date");
                $('#todate').focus();
                return false;
            }else {
                $.ajax({
                   url:"payassign_submitpage.php",
                   data:$("#paymentassignform").serialize(),
                   type:'POST',
                   success:function(response) {
                      if(response == 1){
                        alert('success');
                        location.reload();
                      }else if(response == 2){
                        alert('error');
                        location.reload();
                      }
                   },
                  error: function(jqXHR, textStatus, errorThrown) {
                     console.log(textStatus, errorThrown);
                  }
                });
            }
        }else if(trnscto == 'withdraw'){
          var wdrawer_nm = $("#wdrawer_nm").val();
          if(wdrawer_nm =='') {
            $('#payreqfor').css("border","1px solid #D3D3D3");
            $('#wdrawer_nm').css("border","2px solid #ec1313");
            alert("Select Owner's Name");
            $('#wdrawer_nm').focus();
            return false;
          }else {
            $.ajax({
               url:"payassign_submitpage.php",
               data:$("#paymentassignform").serialize(),
               type:'POST',
               success:function(response) {
                  if(response == 1){
                    alert('success');
                    location.reload();
                  }else if(response == 2){
                    alert('error');
                    location.reload();
                  }
               },
              error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
              }
            });
          }
        }
      }else if(trnscto == 'collection'){
        var debtor_typ = $("#debtor_typ").val();
        var clientnm = $("#clientnm").val();
        if(debtor_typ =='') {
          $('#payreqfor').css("border","1px solid #D3D3D3");
          $('#debtor_typ').css("border","2px solid #ec1313");
          alert("Select Debtor Type");
          $('#debtor_typ').focus();
          return false;
        }else if(clientnm =='') {
          $('#payreqfor, #debtor_typ').css("border","1px solid #D3D3D3");
          $('#clientnm').css("border","2px solid #ec1313");
          alert("Select Client Name");
          $('#clientnm').focus();
          return false;
        }else {
          $.ajax({
               url:"payassign_submitpage.php",
               data:$("#paymentassignform").serialize(),
               type:'POST',
               success:function(response) {
                  if(response == 1){
                    alert('success');
                    location.reload();
                  }else if(response == 2){
                    alert('error');
                    location.reload();
                  }
               },
              error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
              }
            });
        }
      }else if(trnscto == 'expense'){
         var expns_for = $("#expns_for").val();
        if(expns_for =='') {
          $('#expns_for').css("border","2px solid #ec1313");
          alert("Select Employee Name");
          $('#expns_for').focus();
          return false;
        }else {
            $.ajax({
               url:"payassign_submitpage.php",
               data:$("#paymentassignform").serialize(),
               type:'POST',
               success:function(response) {
                  if(response == 1){
                    alert('success');
                    location.reload();
                  }else if(response == 2){
                    alert('error');
                    location.reload();
                  }
               },
              error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
              }
            });
        }
      }else if(trnscto == 'rent'){
        var org_id = $("#org_id").val();
        var year = $("#year").val();
        var month = $("#month").val();
        var type = $("#type").val();
        var purpose = $("#purpose").val();
        if(org_id == ''){
            $('#org_id').css("border","2px solid #ec1313");
            alert("Select Organization.");
            $('#org_id').focus();
            return false;
        }else if(year == ''){
            $('#year').css("border","2px solid #ec1313");
            alert("Select Year.");
            $('#year').focus();
            return false;
        }else if(month == ''){
            $('#month').css("border","2px solid #ec1313");
            alert("Select Month.");
            $('#month').focus();
            return false;
        }else if(type == ""){
            $('#type').css("border","2px solid #ec1313");
            alert("Select Rent Type.");
            $('#type').focus();
            return false;
        }else if(purpose == ""){
            $('#purpose').css("border","2px solid #ec1313");
            alert("Select Purpose Of Use.");
            $('#purpose').focus();
            return false;
        }else {
          $.ajax({
               url:"payassign_submitpage.php",
               data:$("#paymentassignform").serialize(),
               type:'POST',
               success:function(response) {
                  if(response == 1){
                    alert('success');
                    location.reload();
                  }else if(response == 2){
                    alert('error');
                    location.reload();
                  }
               },
              error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
              }
            });
        }
      }else if(trnscto == 'dd'){
        var ddno = $("#ddno").val();
        var ddexprsn = $("#ddexprsn").val();
        var ddbenificiary = $("#ddbenificiary").val();
        var ddmessage = $("#ddmessage").val();
        if(ddno == '') {
            $('#ddno').css("border","2px solid #ec1313");
            alert("Select DD No.");
            $('#ddno').focus();
            return false;
        }else if(ddexprsn == '') {
           $('#ddexprsn').css("border","2px solid #ec1313");
           alert("Select Expense Reasons");
           $('#ddexprsn').focus();
           return false;
        }else if(ddbenificiary == '') {
           $('#ddbenificiary').css("border","2px solid #ec1313");
           alert("Select Benificiary");
           $('#ddbenificiary').focus();
           return false;
        }else if(ddmessage == '') {
           $('#ddmessage').css("border","2px solid #ec1313");
           alert("Enter Message");
           $('#ddmessage').focus();
           return false;
        }else{
            $.ajax({
               url:"payassign_submitpage.php",
               data:$("#paymentassignform").serialize(),
               type:'POST',
               success:function(response) {
                  if(response == 1){
                    alert('success');
                    location.reload();
                  }else if(response == 2){
                    alert('error');
                    location.reload();
                  }
               },
              error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
              }
            });
        }
      }else if(trnscto == 'fd'){
        var fdno = $("#fdno").val();
        var fdpurpose = $("#fdpurpose").val();
        var fdmessage = $("#fdmessage").val();
        if(fdno == '') {
           $('#fdno').css("border","2px solid #ec1313");
           alert("Select FD No.");
           $('#fdno').focus();
           return false;
        }else if(fdpurpose == '') {
           $('#fdpurpose').css("border","2px solid #ec1313");
           alert("Select Purpose");
           $('#fdpurpose').focus();
           return false;
        }else if(fdmessage == '') {
           $('#fdmessage').css("border","2px solid #ec1313");
           alert("Enter Message");
           $('#fdmessage').focus();
           return false;
        }else{
            $.ajax({
               url:"payassign_submitpage.php",
               data:$("#paymentassignform").serialize(),
               type:'POST',
               success:function(response) {
                  if(response == 1){
                    alert('success');
                    location.reload();
                  }else if(response == 2){
                    alert('error');
                    location.reload();
                  }
               },
              error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
              }
            });
        }
    }else if(trnscto == 'Cheque'){
        var chqno = $("#chqno").val();
        var chqclient = $("#chqclient").val();
        var chqmessage = $("#chqmessage").val();
        if(chqno == '') {
           $('#chqno').css("border","2px solid #ec1313");
           alert("Select Cheque No.");
           $('#chqno').focus();
           return false;
        }else if(chqclient == '') {
           $('#chqclient').css("border","2px solid #ec1313");
           alert("Select Client");
           $('#chqclient').focus();
           return false;
        }else if(chqmessage == '') {
           $('#chqmessage').css("border","2px solid #ec1313");
           alert("Enter Message");
           $('#chqmessage').focus();
           return false;
        }else{
            $.ajax({
               url:"payassign_submitpage.php",
               data:$("#paymentassignform").serialize(),
               type:'POST',
               success:function(response) {
                  if(response == 1){
                    alert('success');
                    location.reload();
                  }else if(response == 2){
                    alert('error');
                    location.reload();
                  }
               },
              error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
              }
            });
        }
    }
    });
</script>
<div class="row" style="margin: 10px;">
   <!-- Body Starts Here -->
   <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
   <form name="form" method="post" class="forms-sample" style="margin-left: 5px;" id="paymentassignform">
    <input type="hidden" class="form-control" name="trnsc_type" id="trnsc_type" value="<?php echo $fthimps->transac_type;?>">
    <input type="hidden" class="form-control" name="bimpid" id="bimpid" value="<?php echo $bimpid;?>">
      <legend>
         <h5 style="color: #008787;">Uploaded Payment Details</h5>
      </legend>
      <fieldset>
         <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="display: none;">
               <div class="form-group">
                  <label for="stmnt_prvw">Statement Preview ID</label>
                  <input type="text" class="form-control" name="stmnt_prvw" id="stmnt_prvw" value="<?php echo $fthimps->preview_id;?>" readonly>
               </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="display: none;">
               <div class="form-group">
                  <label for="bankacc_id">Bank Account ID</label>
                  <input type="text" class="form-control" name="bankacc_id" id="bankacc_id" value="<?php echo $fthimps->bnkacc_id;?>" readonly>
               </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
               <div class="form-group">
                  <label for="preqnum">Payment Request No.</label>
                  <input type="text" class="form-control" name="preqnum" id="preqnum" value="<?php  echo $fthimps->pr_num;?>" readonly>
               </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="form-group">
                    <label for="pay_orgnstn">Payment Under Organisation</label>
                    <select class="form-control" name="pay_orgnstn" id="pay_orgnstn" readonly>
                        <?php echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";?>
                  </select>
                  <div class="col-md-6" id="errorpay_orgnstn" style="display:none;" align="center">
                     <strong style="color:red;font-size: 10px;" id="pay_orgnstnmsg"></strong>
                  </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
               <div class="form-group">
                    <label for="pay_bnkacc">Payment Under Bank Account</label>
                    <select class="form-control" name="pay_bnkacc" id="pay_bnkacc" readonly>
                    <?php echo "<option value='".$fthbacc->id."'>".$fthbacc->accnm."</option>";?>
                  </select>
               </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
               <div class="form-group">
                  <label for="trnsc_type">Payment Transaction Type</label>
                  <input type="text" class="form-control" name="trnsc_type" id="trnsc_type" value="<?php if (isset($_POST['bankimportid'])) { echo $fthimps->transac_type; } ?>" readonly>
               </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
               <div class="form-group">
                  <label for="trnscto">Transaction To/Type</label>
                  <select class="form-control" name="trnscto" id="trnscto">
                     <option value="">--- Select Transaction To/Type ---</option>
                     <option value="supplier">Supplier</option>
                     <option value="vendor">Vendor</option>
                     <option value="transporter">Transporter</option>
                     <option value="gst">GST</option>
                     <option value="withdraw">Withdraw</option>
                     <option value="collection">Collection</option>
                     <option value="expense">Expense</option>
                     <option value="rent">Rent</option>
                     <option value="dd">DD</option>
                     <option value="fd">FD</option>
                     <option value="cheque">Cheque</option>
                     <option value="salary_advance">Salary Advance</option>
                     <option value="loan_advance">Employee Loan Advance</option>
                     <option value="loan_assignment">Loan Assignment</option>
                     <option value="asset_finance">Asset Finance</option>
                     <option value="lc_processing">LC Processing</option>
                     <option value="salary_processing">Salary Processing</option>
                     <option value="bank_transfer">Bank Transfer</option>
                     <option value="operator">Operator Payment</option>
                     <option value="others">Others</option>
                  </select>
               </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
               <div class="form-group">
                  <label for="payee_nm">Payee Name</label>
                  <input type="text" class="form-control" name="payee_nm" id="payee_nm" value="<?php echo $fthimps->payee_name;?>" readonly>
               </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
               <div class="form-group">
                  <label for="paidamt">Paid/Approved Amount</label>
                  <div class="input-group">
                     <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                     <input type="text" class="form-control" name="paidamt" id="paidamt" value="<?php echo $fthimps->transac_amt; ?>" readonly>
                  </div>
               </div>
            </div>
         </div>
         <div id="showPForm">
         </div>
         <div class="row">
            <div class="col-lg-12">
               <div class="form-group">
                  <input type="button" name="payasgn" id="payasgn" value="ASSIGN" class="btn btn-success mr-2" style="margin-top: 15px; margin-bottom: 30px; float: right;">
               </div>
            </div>
         </div>
      </fieldset>
   </form>
   <!-- //Body Ends Here -->     
</div>
