<?php include("../config.php"); ?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Vendor') {
      $pid = $row->id;
      $fthvndr = mysqli_query($con,"SELECT * FROM `fin_payment_entry_vendor` WHERE `payent_id`='$pid'");
      $vndrpe = mysqli_fetch_object($fthvndr);
    }
  }
?>

<!-- Start of Scripts -->
  <!-- Form Validation -->
  <script type="text/javascript">
  	$(document).ready(function(){
      
      $("#paysbmt").click(function(){
        
        var vndrnm = $("#vndrnm").val();

        // Checking for Blank Fields.
        var numbers = /^[0-9]+\.?[0-9]*$/;

        if(vndrnm =='') {

          $('#vndrnm').css("border","2px solid #ec1313");
          alert("Pick The Vendor Name");
          $('#vndrnm').focus();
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

<div class="row" style="margin-top: 65px;">
	<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Vendor Payment Details</h4></center>
	<div class="col-lg-12">
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
			<div class="form-group">
        <label for="vndrnm">Vendor Name</label>
        <select class="form-control" name="vndrnm" id="vndrnm" readonly>
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $vndrid = $vndrpe->vndrnm;
              $gtvnm = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `id`='$vndrid'");
              $fthvnm = mysqli_fetch_object($gtvnm);

              echo "<option value='".$fthvnm->id."'>".$fthvnm->vendor_name."</option>";
             }
          ?>
        	<!-- <option value="">--- Vendor Name ---</option> -->
        	<?php
        		// $vndrqr = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `status`='1' ORDER BY `vendor_name` asc");
        		// while ($fthvndr = mysqli_fetch_object($vndrqr)) {
        		// 	echo "<option value='".$fthvndr->id."'>".$fthvndr->vendor_name."</option>";
        		// }
        	?>
        </select>
      </div>
		</div>
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
			<div class="form-group">
				<label for="prjct_name">Project Name</label>
        <select class="form-control" name="prjct_name" id="prjct_name" readonly>
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $prjid = $vndrpe->prjct_name;
              $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjid'");
              $fthpnm = mysqli_fetch_object($gtpnm);

              echo "<option value='".$fthpnm->id."'>".$fthpnm->pname."</option>";
             }
          ?>
        </select>
			</div>
		</div>
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
			<div class="form-group">
				<label for="jobodr_num">Job Order Number</label>
        <select class="form-control" name="jobodr_num" id="jobodr_num" readonly>
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              echo "<option value='".$vndrpe->jobodr_num."'>".$vndrpe->jobodr_num."</option>";
            }
          ?>
        </select>
			</div>
		</div>
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
			<div class="form-group">
				<label for="jobodr_val">Job Order Value</label>
				<div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
					<input type="text" class="form-control" name="jobodr_val" id="jobodr_val" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $vndrpe->jobodr_val; } ?>" placeholder="Job Order Amount" readonly>
        </div>
			</div>
		</div>
	</div>

  <div class="col-lg-12" style="margin-top: 20px;">
    <div class="col-lg-12">
      <legend><h6><strong style="color: #2bc59b;">Sub Project Details</strong></h6></legend>
      <div class="table-responsive">
        <table class="table table-bordered table-responsive">
          <thead>
            <tr>
              <th>Sub Project</th>
              <th>BMS</th>
              <th>Work Desc (Alias)</th>
              <th>Value</th> 
              <!--<th>Paid</th>
              <th>Balance</th> -->
              <th>Request Amounts</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <select class="form-control" name="subprjct_nm" id="subprjct_nm" readonly>
                  <?php
                    if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
                      $sbprjid = $vndrpe->subprjct_nm;
                      $gtspnm = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$sbprjid'");
                      $fthspnm = mysqli_fetch_object($gtspnm);

                      echo "<option value='".$fthspnm->id."'>".$fthspnm->spname."</option>";
                     }
                  ?>
                </select>
              </td>
              <td>
                <select class="form-control" name="bmsnm" id="bmsnm" readonly>
                  <?php
                    if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
                      $bmsid = $vndrpe->bmsnm;
                      $gtbmsnm = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE `id`='$bmsid'");
                      $fthbms = mysqli_fetch_object($gtbmsnm);

                      echo "<option value='".$fthbms->id."'>".$fthbms->sub_bms."</option>";
                     }
                  ?>
                </select>
              </td>
              <td>
                <input type="text" class="form-control" name="wrk_dscrptn" id="wrk_dscrptn" value="<?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $vndrpe->wrk_dscrptn; } ?>" placeholder="Work Description" readonly>
              </td>
              <td>
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="subprjct_val" id="subprjct_val" class="form-control" placeholder="9999.99" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $vndrpe->subprjct_val; } ?>" readonly>
                </div>
              </td>
              <td>
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" class="form-control" name="rqst_amt" id="rqst_amt" placeholder="9999.99" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $vndrpe->rqst_amt; } ?>" readonly>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
