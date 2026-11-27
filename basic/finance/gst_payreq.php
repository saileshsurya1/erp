<?php 
  include("../config.php");
  if(isset($_GET['prid'])) // Fetch query 
  {
    $prid = $_GET['prid'];
    $fthgst = mysqli_query($con,"SELECT * FROM `fin_payment_request_gst` WHERE `payreq_id`='$prid'");
    $gstrow = mysqli_fetch_object($fthgst);
  }
?>
<?php include("payment_includes/validationfunction.php"); ?>
<!-- Start of Scripts -->
  <!-- Form Validation -->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#paysbmt").click(function(){
        var orgnstn = $("#orgnstn").val();
        var statenm = $("#statenm").val();
        var gstin = $("#gstin").val();
        var amnt = $("#amnt").val();
        var fromdt = $("#fromdt").val();
        var todt = $("#todt").val();
        var reqmsg = $("#reqmsg").val();
        var numbers = /^[0-9]+\.?[0-9]*$/;
        if(orgnstn =='') {
          $("#orgnstnmsg").html("! Select Organisation");
          $("#errororgnstn").show().delay(6000).fadeOut();
          $('#orgnstn').css("border","1px solid #ec1313");
          $('#orgnstn').focus();
          return false;
        }else if(statenm =='') {
          $("#statenmmsg").html("! Select State");
          $("#errorstatenm").show().delay(6000).fadeOut();
          $('#statenm').css("border","1px solid #ec1313");
          $('#statenm').focus();
          return false;
        }else if(gstin =='') {
          $("#gstinmsg").html("! GST Can't Be Blank");
          $("#errorgstin").show().delay(6000).fadeOut();
          $('#gstin').css("border","1px solid #ec1313");
          $('#gstin').focus();
          return false;
        }else if(amnt =='') {
          $("#amntmsg").html("! Provide The Final Request Amount");
          $("#erroramnt").show().delay(6000).fadeOut();
          $('#amnt').css("border","1px solid #ec1313");
          $('#amnt').focus();
          return false;
        }else if(fromdt =='') {
          $("#fromdtmsg").html("! Pick The From Date");
          $("#errorfromdt").show().delay(6000).fadeOut();
          $('#fromdt').css("border","1px solid #ec1313");
          $('#fromdt').focus();
          return false;
        }else if(todt =='') {
          $("#todtmsg").html("! Pick The To Date");
          $("#errortodt").show().delay(6000).fadeOut();
          $('#todt').css("border","1px solid #ec1313");
          $('#todt').focus();
          return false;
        }else if(Date.parse(fromdt) > Date.parse(todt)){
            $("#todtmsg").html("! To Date Should be greater than Form Date");
            $("#errortodt").show().delay(6000).fadeOut();
            $('#todt').css("border","1px solid #ec1313");
            $('#todt').focus();
            return false;
        }else if(reqmsg =='') {
          $("#reqmsgmsg").html("! Please enter Reqquest Message");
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

<!-- End of Scripts -->

<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">GST Payment Details</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="orgnstn">Organisation</label>
        <select class="form-control" name="orgnstn" id="orgnstn" onchange="getGST()">
          <?php
            if (isset($_GET['prid'])) {
              $orgid = $gstrow->orgnstn;
              $gtorgnm = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$orgid'");
              $fthorgnm = mysqli_fetch_object($gtorgnm);

              echo "<option value='".$fthorgnm->id."'>".$fthorgnm->organisation."</option>";
            }
          ?>
          <option value="">--- Select Organisation ---</option>
          <?php
            $orgqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1' ORDER BY `organisation` ASC");
            while ($fthorg = mysqli_fetch_object($orgqr)) {
              echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
            }
          ?>
        </select>
      </div>
      <div class="col-md-12" id="errororgnstn" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="orgnstnmsg"></span>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="statenm">State</label>
        <select class="form-control" name="statenm" id="statenm" onchange="getGST()">
          <?php
            if (isset($_GET['prid'])) {
              $stateid = $gstrow->statenm;
              $gtsnm = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stateid'");
              $fthsnm = mysqli_fetch_object($gtsnm);

              echo "<option value='".$fthsnm->id."'>".$fthsnm->sname."</option>";
            }
          ?>
          <option value="">--- Select State ---</option>
          <?php
            $stateqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1' ORDER BY `sname` ASC");
            while ($fthstate = mysqli_fetch_object($stateqr)) {
              echo "<option value='".$fthstate->id."'>".$fthstate->sname."</option>";
            }
          ?>
        </select>
      </div>
      <div class="col-md-12" id="errorstatenm" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="statenmmsg"></span>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="gstin">GSTIN No</label>
        <input type="text" name="gstin" id="gstin" class="form-control" placeholder="GSTIN" value="<?php if (isset($_GET['prid'])) { echo $gstrow->gstin; } ?>" readonly>
      </div>
      <div class="col-md-12" id="errorgstin" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="gstinmsg"></span>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="amnt">Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="amnt" id="amnt" value="<?php if(isset($_GET['prid'])) { echo $gstrow->amnt; } ?>" placeholder="9999.99" autocomplete="off" onkeypress="return isNumber(event)">
        </div>
        <div class="col-md-12" id="erroramnt" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="amntmsg"></span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="fromdt">From Date</label>
        <div class='input-group date' id='datetimepicker1'>
          <input type="text" name="fromdt" id="fromdt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['prid'])) { echo $gstrow->fromdt; } ?>" autocomplete="off">
          <span class="input-group-addon">
            <span class="glyphicon glyphicon-calendar"></span>
          </span>
        </div>
        <div class="col-md-12" id="errorfromdt" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="fromdtmsg"></span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="todt">To Date</label>
        <div class='input-group date' id='datetimepicker2'>
          <input type="text" name="todt" id="todt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['prid'])) { echo $gstrow->todt; } ?>" autocomplete="off">
          <span class="input-group-addon">
            <span class="glyphicon glyphicon-calendar"></span>
          </span>
        </div>
        <div class="col-md-12" id="errortodt" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="todtmsg"></span>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="form-group">
        <label for="reqmsg" style="color: #d78b01;">Message</label>
        <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="4" style="resize: none;"><?php if (isset($_POST['prqid'])) { echo $gstrow->reqmsg; } ?></textarea>
      </div>
      <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="reqmsgmsg"></span>
      </div>
    </div>
  </div>
</div>