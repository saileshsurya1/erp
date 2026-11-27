<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<?php include("../config.php"); ?>

<?php
  if(isset($_GET['prid'])) // Fetch query 
  {
    $prid = $_GET['prid'];
    $fthow = mysqli_query($con,"SELECT * FROM `fin_payment_request_withdraw` WHERE `payreq_id`='$prid'");
    $ownrow = mysqli_fetch_object($fthow);
  }
?>

<!-- Start of Scripts -->
  <!-- Form Validation -->
  <script type="text/javascript">
  	$(document).ready(function(){

      $("#paysbmt").click(function(){
        
        var drwrnm = $("#drwrnm").val();
        var req_amnt = $("#req_amnt").val();

        // Checking for Blank Fields.
        var numbers = /^[0-9]+\.?[0-9]*$/;

        if(drwrnm =='') {
          $('#payreqfor').css("border","1px solid #D3D3D3");

          $('#drwrnm').css("border","2px solid #ec1313");
          alert("Select Owner's Name");
          $('#drwrnm').focus();
          return false;
        }

        else if(req_amnt =='') {
          $('#payreqfor, #drwrnm').css("border","1px solid #D3D3D3");

          $('#req_amnt').css("border","2px solid #ec1313");
          alert("Kindly Provide Request Amount");
          $('#req_amnt').focus();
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
      $('#drwrnm').selectize({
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
        <label for="drwrnm">Name</label>
        <select class="form-control" name="drwrnm" id="drwrnm">
          <?php
            if (isset($_GET['prid'])) {
              $onrid = $ownrow->drwrnm;
              $gtonrnm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$onrid'");
              $fthonr = mysqli_fetch_object($gtonrnm);

              echo "<option value='".$fthonr->id."'>".$fthonr->fullname."</option>";
            }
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
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="req_amnt">Request Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="req_amnt" id="req_amnt" value="<?php if(isset($_GET['prid'])) { echo $ownrow->req_amnt; } ?>" placeholder="9999.99" autocomplete="off">
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="form-group">
        <label for="reqmsg" style="color: #d78b01;">Message</label>
        <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="4" style="resize: none;"><?php if (isset($_POST['prqid'])) { echo $ownrow->reqmsg; } ?></textarea>
      </div>
    </div>
  </div>
</div>