<?php include("../config.php"); ?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Supplier') {
      $pid = $row->id;
      $fthsplr = mysqli_query($con,"SELECT * FROM `fin_payment_entry_supplier` WHERE `payent_id`='$pid'");
      $splrpe = mysqli_fetch_object($fthsplr);
    }
  }
?>

<!-- Start of Scripts -->
  <!-- Form Validation -->
  <script type="text/javascript">
  	$(document).ready(function(){
    
      $("#paysbmt").click(function() {
      
        var suplrnm = $("#suplrnm").val();

        // Checking for Blank Fields
        if(suplrnm =='') {
          $('#suplrnm').css("border","2px solid #ec1313");
          alert("Pick The Supplier Name");
          $('#suplrnm').focus();
          return false;
        }

        else {
        	return true;
        }
      });
    });
  </script>
  <!-- End of Form Validation -->
  
  <!-- Get PO As Per Supplier Selection -->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#suplrnm").change(function(){
        var splrid = $(this).val();
        if (splrid != "") {
          $.ajax({
            url:"get_po.php",
            data:{suplrnm:splrid},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#po_num").html(resp);
            }
          });
        }
      });
    });
  </script>
  <!-- End of Get PO As Per Supplier Selection -->
<!-- End of Scripts -->

<!-- Supplier Form -->
<div class="row" style="margin-top: 30px;">
	<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Supplier Payment Details</h4></center>
	<div class="col-lg-12">
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
			<div class="form-group">
        <label for="suplrnm">Supplier Name</label>
        <select class="form-control" name="suplrnm" id="suplrnm" readonly>
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $splid = $splrpe->suplrnm;
              $gtsplm = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id`='$splid'");
              $fthsplm = mysqli_fetch_object($gtsplm);

              echo "<option value='".$fthsplm->id."'>".$fthsplm->supplier_name."</option>";
            }
          ?>
        	<!-- <option value="">--- Supplier Name ---</option> -->
        	<?php
        		// $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' ORDER BY `supplier_name` ASC");
        		// while ($fthsplr = mysqli_fetch_object($splrqr)) {
        		// 	echo "<option value='".$fthsplr->id."'>".$fthsplr->supplier_name."</option>";
        		// }
        	?>
        </select>
      </div>
		</div>
    <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <label for="drcrbal">Debit/Credit Balance</label>
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
        <input type="text" class="form-control" name="drcrbal" id="drcrbal" placeholder="9999.99" autocomplete="off">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <label for="crlmt">Credit Limit</label>
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
        <input type="text" class="form-control" name="crlmt" id="crlmt" placeholder="9999.99" autocomplete="off">
      </div>
    </div> -->
    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
      <label for="prj_name">Project Name</label>
      <select class="form-control" name="prj_name" id="prj_name" readonly>
        <?php
          if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
            $prjid = $splrpe->prj_name;
            $gtprj = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjid'");
            $fthprjct = mysqli_fetch_object($gtprj);

            echo "<option value='".$fthprjct->id."'>".$fthprjct->pname."</option>";
          }
        ?>
        <!-- <option value="">--- Select Project ---</option> -->
      </select>
    </div>
		<div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
			<div class="form-group">
				<label for="ponum">PO Number</label>
        <input type="text" class="form-control" name="ponum" id="ponum" value="<?php echo $splrpe->ponum; ?>" placeholder="PO Number" readonly>
			</div>
		</div>
    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="podate">PO Date</label>
        <input type="text" name="podate" id="podate" class="form-control" value="<?php echo $splrpe->podate; ?>" placeholder="yyyy-mm-dd" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <label for="poamnt">PO Amount</label>
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
        <input type="text" class="form-control" name="poamnt" id="poamnt" value="<?php echo $splrpe->poamnt; ?>" placeholder="9999.99" autocomplete="off" readonly>
      </div>
    </div>
    <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <label for="trns_amt">Transportation Amount</label>
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
        <input type="text" class="form-control" name="trns_amt" id="trns_amt" placeholder="9999.99" autocomplete="off" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <label for="inspc_amt">Inspection Amount</label>
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
        <input type="text" class="form-control" name="inspc_amt" id="inspc_amt" placeholder="9999.99" autocomplete="off" readonly>
      </div>
    </div> -->
	</div>

  <?php if ($splrpe->pr_numbr != '') { ?>
  <div class="col-lg-12" style="margin-top: 20px;">
    <div class="col-lg-12">
      <legend><h6><strong style="color: #2bc59b;">PR Details</strong></h6></legend>
      <div class="table-responsive">
        <table class="table table-bordered table-responsive">
          <thead>
            <tr>
              <th>PR No.</th>
              <th>Sub Project</th>
              <th>BMS</th>
              <th>PR Amount</th>
              <th>Request Amount</th>
              <th>Paid Amount</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><input type="text" class="form-control" name="pr_numbr" id="pr_numbr" value="<?php echo $splrpe->pr_numbr; ?>" placeholder="PR No." readonly></td>
              <td><input type="text" class="form-control" name="subprj_nm" id="subprj_nm" value="<?php echo $splrpe->subprj_nm; ?>" placeholder="Sub Project Name" readonly></td>
              <td><input type="text" class="form-control" name="bms_name" id="bms_name" value="<?php echo $splrpe->bms_name; ?>" placeholder="BMS Name" readonly></td>
              <td>
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="pramnt" id="pramnt" class="form-control" placeholder="9999.99" value="<?php echo $splrpe->pramnt; ?>" readonly>
                </div>
              </td>
              <td>
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" class="form-control" name="pr_request_amt" id="pr_request_amt" placeholder="9999.99" value="<?php echo $splrpe->pr_request_amt; ?>" readonly>
                </div>
              </td>
              <td>
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" class="form-control" name="pr_paid_amnt" id="pr_paid_amnt" placeholder="9999.99" value="<?php echo $splrpe->pr_paid_amnt; ?>" readonly>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <?php } ?>

  <div class="col-lg-12" style="margin-top: 10px;">
    <?php if ($splrpe->trnsrsn != '') { ?>
    <div class="col-lg-12 col-md-8 col-sm-8">
      <legend><h6><strong style="color: #2bc59b;">Transportation Details</strong></h6></legend>
      <div class="table-responsive">
        <table class="table table-bordered table-responsive">
          <thead>
            <tr>
              <th>Transportation Reason</th>
              <th>Request Amount</th>
              <th>Paid Amount</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><input type="text" class="form-control" name="trnsrsn" id="trnsrsn" placeholder="Transportation Reason" readonly></td>
              <td>
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="trns_rqst_amt" id="trns_rqst_amt" class="form-control" placeholder="9999.99" value="<?php echo $splrpe->trns_rqst_amt; ?>" readonly>
                </div>
              </td>
              <td>
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="trns_paid_amnt" id="trns_paid_amnt" class="form-control" placeholder="9999.99" value="<?php echo $splrpe->trns_paid_amnt; ?>" readonly>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <?php } ?>
  </div>
</div>
<!-- End of Supplier Form -->