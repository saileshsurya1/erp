<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<?php include("../config.php"); ?>

<?php
  // if(isset($_GET['prid'])) // Fetch query 
  // {
  //   $prid = $_GET['prid'];
  //   $fthow = mysqli_query($con,"SELECT * FROM `fin_payment_request_withdraw` WHERE `payreq_id`='$prid'");
  //   $ownrow = mysqli_fetch_object($fthow);
  // }
?>

<!-- Start of Scripts -->
  <!-- Form Validation -->
  <script type="text/javascript">
    $(document).ready(function(){

      $("#paysbmt").click(function(){
        
        var wdrawer_nm = $("#wdrawer_nm").val();

        // Checking for Blank Fields.
        var numbers = /^[0-9]+\.?[0-9]*$/;

        if(wdrawer_nm =='') {
          $('#payreqfor').css("border","1px solid #D3D3D3");

          $('#wdrawer_nm').css("border","2px solid #ec1313");
          alert("Select Owner's Name");
          $('#wdrawer_nm').focus();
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
      $('#wdrawer_nm').selectize({
        sortField: 'text'
      });
    });
  </script>

<!-- End of Scripts -->

<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Withdraw Payment Details</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="wdrawer_nm">Name</label>
        <select class="form-control" name="wdrawer_nm" id="wdrawer_nm">
          <?php
            // if (isset($_GET['prid'])) {
            //   $onrid = $ownrow->wdrawer_nm;
            //   $gtonrnm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$onrid'");
            //   $fthonr = mysqli_fetch_object($gtonrnm);

            //   echo "<option value='".$fthonr->id."'>".$fthonr->fullname."</option>";
            // }
          ?>
          <option value="">--- Select Name ---</option>
          <?php
            $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
            while ($fthemp = mysqli_fetch_object($empqr)) {
              echo "<option value='".$fthemp->id."'>".$fthemp->fullname."</option>";
            }
          ?>
        </select>
      </div>
    </div>
    <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="withdrw_req_amt">Request Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="withdrw_req_amt" id="withdrw_req_amt" placeholder="9999.99" autocomplete="off" readonly>
        </div>
      </div>
    </div> -->
  </div>
</div>