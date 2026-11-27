<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<?php include("../config.php"); ?>

<?php
if (isset($_GET['prid'])) // Fetch query 
{
  $prid = $_GET['prid'];
  $fthow = mysqli_query($con, "SELECT * FROM `fin_payment_request_others` WHERE `payreq_id`='$prid'");
  $orow = mysqli_fetch_object($fthow);
}
?>

<!-- Start of Scripts -->
<!-- Form Validation -->
<script type="text/javascript">
  $(document).ready(function() {

    $("#paysbmt").click(function() {

      var othrhd = $("#othrhd").val();
      var particlr = $("#particlr").val();

      // Checking for Blank Fields.

      if (othrhd == '') {
        $('#payreqfor').css("border", "1px solid #D3D3D3");

        $('#othrhd').css("border", "2px solid #ec1313");
        alert("Select Head");
        $('#othrhd').focus();
        return false;
      } else if (particlr == '') {
        $('#payreqfor, #othrhd').css("border", "1px solid #D3D3D3");

        $('#particlr').css("border", "2px solid #ec1313");
        alert("Select The Particular Name");
        $('#particlr').focus();
        return false;
      } else {
        return true;
      }
    });
  });
</script>
<!-- End of Form Validation -->

<script>
  $(document).ready(function() {
    $('#othrhd').selectize({
      sortField: 'text'
    });
  });
</script>

<!-- Get Bank/NBFC/Others As Per Loan Account Number Selection -->
<script type="text/javascript">
  function getPrtclr() {
    var headdid = $("#othrhd").val();
    if (headdid !== "") {
      $.ajax({
        url: "get_prtclr.php",
        data: {
          othrhead: headdid
        },
        type: 'POST',
        dataType: 'json',
        success: function(response) {
          var options = response.selectfiled;
          $("#particlr").html(options);
          $("#linkwith").val(response.lnktype);
        },
      });
    } else {
      $("#particlr").html("<option value=''>Pick A Valid Head</option>");
    }

  }

  $(document).ready(function() {
    $("#othrhd").change(function() {
      getPrtclr();
    });
  });

  <?php
  ?>

  <?php
  ?>
</script>

<div class="row" style="margin-top: 30px;">
  <center>
    <h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Other Payment Details</h4>
  </center>
  <div class="col-lg-12">
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="othrhd">Head</label>
        <select class="form-control" name="othrhd" id="othrhd" required>
          <?php
          if (isset($_GET['prid'])) {
            $hdid = $orow->othrhead;
            $gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$hdid'");
            $fchhd = mysqli_fetch_object($gethdqr);
            echo "<option value='" . $fchhd->id . "'>" . $fchhd->subtypenm . "</option>";
          }
          ?>
          <option value="">-- Select Head --</option>
          <?php
          $getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1'");
          while ($fthhd = mysqli_fetch_object($getheadqr)) {
            echo "<option value='" . $fthhd->id . "'>" . $fthhd->subtypenm . "</option>";
          }
          ?>
        </select>
        <input type="hidden" id="linkwith" name="linkwith" value="" readonly> <!--- Sreedhar 20-02-2024--->
      </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="particlr">Particular</label>
        <select class="form-control" name="particlr" id="particlr" required>

          <option value="">-- Select Particular --</option>
        </select>
      </div>
    </div>

  </div>
</div>