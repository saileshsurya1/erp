<?php include("../config.php"); ?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'GST') {
      $pid = $row->id;
      $fthgsts = mysqli_query($con, "SELECT * FROM `fin_payment_entry_gst` WHERE `payent_id`='$pid'");
      $gstrow = mysqli_fetch_object($fthgsts);
      // $gstin = $gstrow->gstnum; 
    }
  }
  // else
  // {
  //   $peid = 0;
  //   $gstin = 0;
  // }
?>

<!-- Start of Scripts -->
  <!-- Form Validation -->
  <script type="text/javascript">
    $(document).ready(function(){
          
      $("#paysbmt").click(function(){
          
        var gstinno = $("#gstinno").val();

        // Checking for Blank Fields.

        if(gstinno =='') {
          $('#gstinno').css("border","2px solid #ec1313");
          alert("Select GSTIN No.");
          $('#gstinno').focus();
          return false;
        }

        else {
          return true;
        }
      });
    });
  </script>
  <!-- End of Form Validation -->

  <!-- Get GSTIN No. As Per Organisation Selection -->
  <script type="text/javascript">
    $(document).ready(function(){
      var ogrnstn = $("#orgnsn_name").val();
      if (ogrnstn != "") {
        $.ajax({
          url:"get_gst.php",
          data:{orgnsn_name:ogrnstn,peid:<?php echo $peid; ?>,bimpid:<?php echo $_GET['bimpid']; ?>,gstin:<?php echo $gstin; ?>},
          type:'POST',
          success:function(result) {
            var ops = $.trim(result);
            $("#gstinno").html(ops);
          }
        });
      }
    });
  </script>

  <script type="text/javascript">
    $(document).ready(function(){
      $("#orgnsn_name").change(function(){
        var orgid = $(this).val();
        if (orgid != "") {
          $.ajax({
            url:"get_gst.php",
            data:{orgnsn_name:orgid,peid:<?php echo $peid; ?>,bimpid:<?php echo $_GET['bimpid']; ?>,gstin:<?php echo $gstin; ?>},
            type:'POST',
            success:function(resp) {
              var res = $.trim(resp);
              $("#gstinno").html(res);
            }
          });
        }
      });
    });
  </script>
  <!-- End of Get GSTIN No. As Per Organisation Selection -->

  <!-- Get State Name As Per GSTIN No. Selection -->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#gstinno").change(function(){
        var gstin = $(this).val();
        if (gstin != "") {
          $.ajax({
            url:"get_state.php",
            data:{gstinno:gstin},
            type:'POST',
            success:function(response) {
              var rslt = $.trim(response);
              document.getElementById("state_nm").value = rslt;
            }
          });
        }
        else {
          document.getElementById("state_nm").value = '';
        }
      });
    });
  </script>
  <!-- End of Get State Name As Per GSTIN No. Selection -->
<!-- End of Scripts -->

<div class="row" style="margin-top: 65px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">GST Payment Details</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">  
        <label for="organisation">Organisation</label>
        <select class="form-control" name="organisation" id="organisation" readonly>
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $orgid = $gstrow->organisation;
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
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="state_nm">State</label>
        <select class="form-control" name="state_nm" id="state_nm" readonly>
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $stateid = $gstrow->state_nm;
              $gtsnm = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stateid'");
              $fthsnm = mysqli_fetch_object($gtsnm);

              echo "<option value='".$fthsnm->id."'>".$fthsnm->sname."</option>";
            }
          ?>
          <!-- <option value="">--- Select State ---</option> -->
          <?php
            // $stateqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1' ORDER BY `sname` ASC");
            // while ($fthstate = mysqli_fetch_object($stateqr)) {
            //   echo "<option value='".$fthstate->id."'>".$fthstate->sname."</option>";
            // }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="gstnum">GSTIN No</label>
        <input type="text" name="gstnum" id="gstnum" class="form-control" placeholder="GSTIN" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $gstrow->gstnum; } ?>" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="gst_req_amt">Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="gst_req_amt" id="gst_req_amt" value="<?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $gstrow->gst_req_amt; } ?>" placeholder="9999.99" autocomplete="off" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="fromdate">From Date</label>
        <div class='input-group date' id='datetimepicker1'>
          <input type="text" name="fromdate" id="fromdate" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $gstrow->fromdate; } ?>" autocomplete="off" readonly>
          <span class="input-group-addon">
            <span class="glyphicon glyphicon-calendar"></span>
          </span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="todate">To Date</label>
        <div class='input-group date' id='datetimepicker2'>
          <input type="text" name="todate" id="todate" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $gstrow->todate; } ?>" autocomplete="off" readonly>
          <span class="input-group-addon">
            <span class="glyphicon glyphicon-calendar"></span>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>