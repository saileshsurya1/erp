<?php 
  include("../config.php");
  if(isset($_GET['prid'])) // Fetch query 
  {
    $prid = $_GET['prid'];
    $fthcln = mysqli_query($con,"SELECT * FROM `fin_payment_request_collection` WHERE `payreq_id`='$prid'");
    $clctnrow = mysqli_fetch_object($fthcln);
  }
?>

<!-- Start of Scripts -->
 <?php include("payment_includes/validationfunction.php"); ?>
  <!-- Form Validation -->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#paysbmt").click(function(){
        var dbtr_typ = $("#dbtr_typ").val();
        var client_nm = $("#client_nm").val();
        var rqst_amnt = $("#rqst_amnt").val();
        var reqmsg = $("#reqmsg").val();
        var numbers = /^[0-9]+\.?[0-9]*$/;
        if(dbtr_typ =='') {
          $("#dbtr_typmsg").html("! Select Debtor Type");
          $("#errordbtr_typ").show().delay(6000).fadeOut();
          $('#dbtr_typ').css("border","1px solid #ec1313");
          $('#dbtr_typ').focus();
          return false;
        }else if(client_nm =='') {
          $("#client_nmmsg").html("! Select Client Name");
          $("#errorclient_nm").show().delay(6000).fadeOut();
          $('#client_nm').css("border","1px solid #ec1313");
          $('#client_nm').focus();
          return false;
        }else if (rqst_amnt =='') {
          $("#rqst_amntmsg").html("! Provide Request Amount");
          $("#errorrqst_amnt").show().delay(6000).fadeOut();
          $('#rqst_amnt').css("border","1px solid #ec1313");
          $('#rqst_amnt').focus();
          return false;
        }else if (reqmsg =='') {
          $("#reqmsgmsg").html("! Provide Request Message");
          $("#errorreqmsg").show().delay(6000).fadeOut();
          $('#reqmsg').css("border","1px solid #ec1313");
          $('#reqmsg').focus();
          return false;
        }else {
          return true;
        }
      });
    });
  </script>
  <!-- End of Form Validation -->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#client_nm").change(function(){
        var client_nm = $("#client_nm").val();
        var dbtr_typ = $("#dbtr_typ").val();
        if (client_nm != "") {
          $('.getdetails').load('getbeneficiary_details.php?requesttype='+"collection"+'&id='+client_nm+'&subtype='+dbtr_typ).fadeIn('fast');
        }
      });
    });
  </script>
<!-- End of Scripts -->

<div class="row mt-2">
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
     <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Collection Payment Details</h4>
  </div>
  <div class="form-row">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="dbtr_typ">Debtor Type</label>
        <select class="form-control" name="dbtr_typ" id="dbtr_typ">
          <?php
            if (isset($_GET['prid'])) {
              $dtrid = $clctnrow->dbtr_typ;
              $gtdtrnm = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `id`='$dtrid'");
              $fthdtr = mysqli_fetch_object($gtdtrnm);
              echo "<option value='".$fthdtr->id."'>".$fthdtr->subtypenm."</option>";
            }
          ?>
          <option value="">--- Select Debtor Type ---</option>
          <?php
            $dbtrqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `undergrp`='Type' AND `grptypnm`='5' AND `status`='1'");
            while ($fthdbtr = mysqli_fetch_object($dbtrqr)) {
              echo "<option value='".$fthdbtr->id."'>".$fthdbtr->subtypenm."</option>";
            }
          ?>
        </select>
        <div class="col-md-12" id="errordbtr_typ" style="display:none;" align="center">
            <strong style="color:red;font-size: 14px;" id="dbtr_typmsg"></strong>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="client_nm">Client Name</label>
        <select class="form-control client_nm" name="client_nm" id="client_nm">
          <option value="">--- Select Client Name ---</option>
        </select>
      </div>
      <div class="col-md-12" id="errorclient_nm" style="display:none;" align="center">
            <strong style="color:red;font-size: 14px;" id="client_nmmsg"></strong>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="crdtbal">Debit/Credit Balanace</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="crdtbal" id="crdtbal" value="<?php if(isset($_GET['prid'])) { echo $clctnrow->crdtbal; } ?>" placeholder="9999.99" readonly>
        </div>
        <div class="col-md-12" id="errorcrdtbal" style="display:none;" align="center">
            <strong style="color:red;font-size: 14px;" id="crdtbalmsg"></strong>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="shwRAmt" style="display: none;">
      <div class="form-group">
        <label for="rqst_amnt">Request Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="rqst_amnt" id="rqst_amnt" value="<?php if(isset($_GET['prid'])) { echo $clctnrow->rqst_amnt; } ?>" placeholder="9999.99" autocomplete="off" onkeypress="return isNumber(event)">
        </div>
        <div class="col-md-12" id="errorrqst_amnt" style="display:none;" align="center">
            <strong style="color:red;font-size: 14px;" id="rqst_amntmsg"></strong>
        </div>
      </div>
    </div>
  </div>
  <div id="getdetails" class="getdetails"></div>
  <div class="clearfix"></div>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <div class="form-group">
        <label for="reqmsg" style="color: #d78b01;">Message</label>
        <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"><?php if (isset($_POST['prqid'])) { echo $clctnrow->reqmsg; } ?></textarea>
        <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
            <strong style="color:red;font-size: 14px;" id="reqmsgmsg"></strong>
        </div>
      </div>
    </div>

</div>
