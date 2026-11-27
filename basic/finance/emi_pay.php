<?php include("../config.php"); ?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'EMI') {
      $peuc = $row->unique_code;
      $fthemis = mysqli_query($con, "SELECT * FROM `fin_payment_entry_emi` WHERE `unq_code`='$peuc'");
      $emispe = mysqli_fetch_object($fthemis);
    }
  }
?>

<!-- Start of Scripts -->
  <!-- Form Validation -->
  <script type="text/javascript">
  	$(document).ready(function(){
        	
      $("#paysbmt").click(function(){
        	
        var loanaccno = $("#loanaccno").val();

        // Checking for Blank Fields.

        if(loanaccno =='') {
          $('#loanaccno').css("border","2px solid #ec1313");
          alert("Select Loan Account Number");
          $('#loanaccno').focus();
          return false;
        }

        else {
        	return true;
        }
      });
    });
  </script>
  <!-- End of Form Validation -->

  <!-- Get Bank/NBFC/Others As Per Loan Account Number Selection -->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#loanaccno").change(function(){
        var lacnid = $(this).val();
        if (lacnid != "") {
          $.ajax({
            url:"get_bnknbfc.php",
            data:{loanaccno:lacnid},
            type:'POST',
            success:function(response) {
              var rslt = $.trim(response);
              var res = rslt.split("#");
              document.getElementById("bknconm").value = res[0];
              document.getElementById("bnknbfco").value = res[1];
            }
          });
        }
      });
    });
  </script>
  <!-- End of Get Bank/NBFC/Others As Per Loan Account Number Selection -->
<!-- End of Scripts -->

<div class="row" style="margin-top: 65px;">
	<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">EMI Payment Details</h4></center>
	<div class="col-lg-12">
    <input type="hidden" name="unq_code" id="unq_code" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $row->unique_code; } ?>" readonly>
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
			<div class="form-group">
        <label for="loanaccno">Loan Account Number</label>
        <select class="form-control" name="loanaccno" id="loanaccno">
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $lnid = $emispe->loanaccno;
              $gtln = mysqli_query($con, "SELECT * FROM `fin_loan` WHERE `id`='$lnid'");
              $fthln = mysqli_fetch_object($gtln);

              echo "<option value='".$fthln->id."'>".$fthln->laccn."</option>";
            }
          ?>
        	<option value="">--- Select Loan Account Number ---</option>
        	<?php
        		$lanqr = mysqli_query($con, "SELECT * FROM `fin_loan` WHERE `status`='1'");
        		while ($fthlan = mysqli_fetch_object($lanqr)) {
        			echo "<option value='".$fthlan->id."'>".$fthlan->laccn."</option>";
        		}
        	?>
        </select>
      </div>
		</div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="display: none;">
      <div class="form-group">
        <label for="bknconm">Bank/NBFC/Others</label>
        <input type="text" class="form-control" name="bknconm" id="bknconm" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $emispe->bknconm; } ?>" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="bnknbfco">Issuing Bank/NBFC/Others</label>
        <input type="text" class="form-control" name="bnknbfco" id="bnknbfco" placeholder="Name of The Bank/NBFC/Others" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $emispe->bnknbfco; } ?>" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="reqprddt">Request Period</label>
        <div class='input-group date' id='datetimepicker1'>
          <input type="text" name="reqprddt" id="reqprddt" class="form-control" placeholder="yyyy-mm-dd" readonly>
          <span class="input-group-addon">
            <span class="glyphicon glyphicon-calendar"></span>
          </span>
        </div>
      </div>
    </div>
	</div>
</div>