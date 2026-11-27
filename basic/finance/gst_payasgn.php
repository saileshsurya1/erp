<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<?php include("../config.php"); ?>

<?php
  // if(isset($_GET['prid'])) // Fetch query 
  // {
  //   $prid = $_GET['prid'];
  //   $fthgst = mysqli_query($con,"SELECT * FROM `fin_payment_request_gst` WHERE `payreq_id`='$prid'");
  //   $gstrow = mysqli_fetch_object($fthgst);
  // }
?>

<!-- Start of Scripts -->
  <!-- Form Validation -->
  <script type="text/javascript">
    $(document).ready(function(){

      $("#paysbmt").click(function(){
        
        var organisation = $("#organisation").val();
        var state_nm = $("#state_nm").val();
        var gstnum = $("#gstnum").val();
        // var amnt = $("#amnt").val();
        var fromdate = $("#fromdate").val();
        var todate = $("#todate").val();

        // Checking for Blank Fields.
        var numbers = /^[0-9]+\.?[0-9]*$/;

        if(organisation =='') {
          $('#payreqfor').css("border","1px solid #D3D3D3");

          $('#organisation').css("border","2px solid #ec1313");
          alert("Select Organisation");
          $('#organisation').focus();
          return false;
        }

        else if(state_nm =='') {
          $('#payreqfor, #organisation').css("border","1px solid #D3D3D3");

          $('#state_nm').css("border","2px solid #ec1313");
          alert("Select State");
          $('#state_nm').focus();
          return false;
        }

        else if(gstnum =='') {
          $('#payreqfor, #organisation, #state_nm').css("border","1px solid #D3D3D3");

          $('#gstnum').css("border","2px solid #ec1313");
          alert("GST Can't Be Blank");
          $('#gstnum').focus();
          return false;
        }

        else if(fromdate =='') {
          $('#payreqfor, #organisation, #state_nm, #gstnum').css("border","1px solid #D3D3D3");

          $('#fromdate').css("border","2px solid #ec1313");
          alert("Pick The From Date");
          $('#fromdate').focus();
          return false;
        }

        else if(todate =='') {
          $('#payreqfor, #organisation, #state_nm, #gstnum, #fromdate').css("border","1px solid #D3D3D3");

          $('#todate').css("border","2px solid #ec1313");
          alert("Pick The To Date");
          $('#todate').focus();
          return false;
        }

        else {
          return true;
        }
      });
    });
  </script>
  <!-- End of Form Validation -->

  <script>
    $(document).ready(function () {
      $('#organisation, #state_nm').selectize({
        sortField: 'text'
      });
    });
  </script>

  <!-- Get GST No. As Per Organisation & State Selection -->
  <script type="text/javascript">
    function getGST() {
      var organisation = $("#organisation").val();
      var state_nm = $("#state_nm").val();
      if (organisation != "" && state_nm != "") {
        $.ajax({
          url:"gst_for_payasgn.php",
          data:{org:organisation,state:state_nm},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#gstnum").val(resp);
          }
        });
      }
      else {
        $("#gstnum").val("");
      }
    }
  </script>
  <!-- End of Get GST No. As Per Organisation & State Selection -->

  <script>
    $(function () {
      $('#datetimepicker1, #datetimepicker2').datetimepicker({
        format:'YYYY-MM-DD',
      });
    });
  </script>

<!-- End of Scripts -->

<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">GST Payment Details</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="organisation">Organisation</label>
        <select class="form-control" name="organisation" id="organisation" onchange="getGST()">
          <?php
            // if (isset($_GET['prid'])) {
            //   $orgid = $gstrow->organisation;
            //   $gtorgnm = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$orgid'");
            //   $fthorgnm = mysqli_fetch_object($gtorgnm);

            //   echo "<option value='".$fthorgnm->id."'>".$fthorgnm->organisation."</option>";
            // }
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
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="state_nm">State</label>
        <select class="form-control" name="state_nm" id="state_nm" onchange="getGST()">
          <?php
            // if (isset($_GET['prid'])) {
            //   $stateid = $gstrow->state_nm;
            //   $gtsnm = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stateid'");
            //   $fthsnm = mysqli_fetch_object($gtsnm);

            //   echo "<option value='".$fthsnm->id."'>".$fthsnm->sname."</option>";
            // }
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
    </div>
    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="gstnum">GSTIN No</label>
        <input type="text" name="gstnum" id="gstnum" class="form-control" placeholder="GST Number" readonly>
      </div>
    </div>
    <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="gst_req_amt">Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="gst_req_amt" id="gst_req_amt" placeholder="9999.99" autocomplete="off" readonly>
        </div>
      </div>
    </div> -->
    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="fromdate">From Date</label>
        <div class='input-group date' id='datetimepicker1'>
          <input type="text" name="fromdate" id="fromdate" class="form-control" placeholder="yyyy-mm-dd" autocomplete="off">
          <span class="input-group-addon">
            <span class="glyphicon glyphicon-calendar"></span>
          </span>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="todate">To Date</label>
        <div class='input-group date' id='datetimepicker2'>
          <input type="text" name="todate" id="todate" class="form-control" placeholder="yyyy-mm-dd" autocomplete="off">
          <span class="input-group-addon">
            <span class="glyphicon glyphicon-calendar"></span>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>