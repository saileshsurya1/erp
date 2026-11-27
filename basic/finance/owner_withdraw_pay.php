<?php include("../config.php"); ?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Withdraw') {
      $pid = $row->id;
      $fthownms = mysqli_query($con, "SELECT * FROM `fin_payment_entry_owner_withdraw` WHERE `payent_id`='$pid'");
      $ownpe = mysqli_fetch_object($fthownms);
    }
  }
?>

<!-- Start of Scripts -->
  <!-- Form Validation -->
  <script type="text/javascript">
  	$(document).ready(function(){
      
      $("#paysbmt").click(function(){
        var owname = $("#owname").val();

        // Checking for Blank Fields.
        if(owname =='') {
          $('#owname').css("border","2px solid #ec1313");
          alert("Select Name");
          $('#owname').focus();
          return false;
        }

        else {
        	return true;
        }
      });
    });
  </script>
  <!-- End of Form Validation -->
<!-- End of Scripts -->

<div class="row" style="margin-top: 20px;">
	<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Withdraw Payment Details</h4></center>
	<div class="col-lg-12">
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="wdrawer_nm">Drawer Name</label>
        <select class="form-control" name="wdrawer_nm" id="wdrawer_nm" readonly>
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $onrid = $ownpe->wdrawer_nm;
              $gtonrnm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$onrid'");
              $fthonr = mysqli_fetch_object($gtonrnm);

              echo "<option value='".$fthonr->id."'>".$fthonr->fullname."</option>";
            }
          ?>
          <!-- <option value="">--- Select Name ---</option> -->
          <?php
            // $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
            // while ($fthemp = mysqli_fetch_object($empqr)) {
            //   echo "<option value='".$fthemp->id."'>".$fthemp->fullname."</option>";
            // }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="withdrw_req_amt">Request Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="withdrw_req_amt" id="withdrw_req_amt" value="<?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $ownpe->withdrw_req_amt; } ?>" placeholder="9999.99" autocomplete="off" readonly>
        </div>
      </div>
    </div>
	</div>
</div>