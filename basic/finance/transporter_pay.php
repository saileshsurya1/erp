<?php include("../config.php"); ?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Transporter') {
      $pid = $row->id;
      $fthtrns = mysqli_query($con,"SELECT * FROM `fin_payment_entry_transporter` WHERE `payent_id`='$pid'");
      $trnspe = mysqli_fetch_object($fthtrns);
    }
  }
?>

<!-- Start of Scripts -->
  <!-- Form Validation -->
  <script type="text/javascript">
  	$(document).ready(function(){
      
      $("#paysbmt").click(function(){
        
        var trnsprtr_name = $("#trnsprtr_name").val();

        // Checking for Blank Fields.
        var numbers = /^[0-9]+\.?[0-9]*$/;

        if(trnsprtr_name =='') {
          $('#trnsprtr_name').css("border","2px solid #ec1313");
          alert("Pick The Transporter Name");
          $('#trnsprtr_name').focus();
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
	<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Transporter Payment Details</h4></center>
	<div class="col-lg-12">
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="trnsprtrnm">Transporter Name</label>
        <select class="form-control" name="trnsprtrnm" id="trnsprtrnm" readonly>
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $trnsprtid = $trnspe->trnsprtrnm;
              $gttnm = mysqli_query($con, "SELECT * FROM `prj_transport` WHERE `id`='$trnsprtid'");
              $fthtnm = mysqli_fetch_object($gttnm);

              echo "<option value='".$trnspe->trnsprtrnm."'>".$fthtnm->transport_name."</option>";
            }
          ?>
          <!-- <option value="">--- Select Transporter Name ---</option> -->
          <?php
            // $vndrqr = mysqli_query($con, "SELECT * FROM `prj_transport` WHERE `status`='1' ORDER BY `transport_name` ASC");
            // while ($fthvndr = mysqli_fetch_object($vndrqr)) {
            //   echo "<option value='".$fthvndr->id."'>".$fthvndr->transport_name."</option>";
            // }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="prjctnm">Project Name</label>
        <select class="form-control" name="prjctnm" id="prjctnm" readonly>
        <?php
          if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
            $prjid = $trnspe->prjctnm;
            $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjid'");
            $fthpnm = mysqli_fetch_object($gtpnm);

            echo "<option value='".$trnspe->prjctnm."'>".$fthpnm->pname."</option>";
          }
        ?>
          <!-- <option value="">--- Select Project ---</option> -->
        <?php
          // $prjqr = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `status`='1'");
          // while ($prjnm = mysqli_fetch_object($prjqr)) {
          //   echo "<option value='$prjnm->id'>".$prjnm->pname."</option>";
          // }
        ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="subprjnm">Sub Project Name</label>
        <select class="form-control" name="subprjnm" id="subprjnm" readonly>
        <?php
          if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
            $spid = $trnspe->subprjnm;
            $spqr = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$spid'");
            $sprjnm = mysqli_fetch_object($spqr);
            echo "<option value='".$trnspe->subprjnm."'>".$sprjnm->spname."</option>";
          }
        ?>
          <!-- <option value="">--- Select Sub Project ---</option> -->
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="bmsnm">Billing Milestone</label>
        <select class="form-control" name="bmsnm" id="bmsnm" readonly>
        <?php
          if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
            $bmsid = $trnspe->bmsnm;
            $blmsqr = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE `id`='$bmsid'");
            $bmsnm = mysqli_fetch_object($blmsqr);
            echo "<option value='".$trnspe->bmsnm."'>".$bmsnm->sub_bms."</option>";
          }
        ?>
          <!-- <option value="">--- Select BMS ---</option> -->
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="ponum">PO Number</label>
        <select class="form-control" name="ponum" id="ponum" readonly>
        <?php
          if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
            $poid = $trnspe->ponum;
            $po_qr = mysqli_query($con, "SELECT * FROM `prj_po_order` WHERE `po_no`='$poid'");
            $ponm = mysqli_fetch_object($po_qr);
            echo "<option value='".$trnspe->ponum."'>".$ponm->po_no."</option>";
          }
        ?>
          <!-- <option value="">--- Select PO Number ---</option> -->
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="place_from">Place From</label>
        <input type="text" name="place_from" id="place_from" class="form-control" placeholder="Source Place" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $trnspe->place_from; } ?>" autocomplete="off" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="place_to">Place To</label>
        <input type="text" name="place_to" id="place_to" class="form-control" placeholder="Destination Place" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $trnspe->place_to; } ?>" autocomplete="off" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="distance">Distance</label>
        <div class="input-group">
          <input type="text" name="distance" id="distance" class="form-control" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $trnspe->distance; } ?>" placeholder="99.99" autocomplete="off" readonly>
          <span class="input-group-addon" style="font-weight: bold;">kms</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="material_nm">Material</label>
        <input type="text" name="material_nm" id="material_nm" class="form-control" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $trnspe->material_nm; } ?>" placeholder="Material Name" autocomplete="off" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="mtrl_weight">Material Weight</label>
        <div class="input-group">
          <input type="text" name="mtrl_weight" id="mtrl_weight" class="form-control" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $trnspe->mtrl_weight; } ?>" placeholder="Weight in KG" autocomplete="off" readonly>
          <span class="input-group-addon" style="font-weight: bold;">kgs</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="service_typ">Service Type</label>
        <select class="form-control" name="service_typ" id="service_typ" readonly>
        <?php
          if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
            echo "<option value='".$trnspe->service_typ."'>".$trnspe->service_typ."</option>";
          }
        ?>
          <!-- <option value="">--- Select Type of Service ---</option>
          <option value="Full Truck">Full Truck</option>
          <option value="Part Load">Part Load</option>
          <option value="Sharing">Sharing</option> -->
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="lry_model">Lorry Model</label>
        <input type="text" name="lry_model" id="lry_model" class="form-control" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $trnspe->lry_model; } ?>" placeholder="Model Name" autocomplete="off" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="dala_typ">Dala Type</label>
        <input type="text" name="dala_typ" id="dala_typ" class="form-control" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $trnspe->dala_typ; } ?>" placeholder="Type of Dala" autocomplete="off" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="carrycap">Carrying Capacity</label>
        <div class="input-group">
          <input type="text" name="carrycap" id="carrycap" class="form-control" autocomplete="off" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $trnspe->carrycap; } ?>" placeholder="Carrying Capacity in KG" readonly>
          <span class="input-group-addon" style="font-weight: bold;">kgs</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="totalamnt">Total Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="totalamnt" id="totalamnt" value="<?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $trnspe->totalamnt; } ?>" placeholder="9999.99" autocomplete="off" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="rateper_km">Rate Per KM</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" name="rateper_km" id="rateper_km" class="form-control" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $trnspe->rateper_km; } ?>" placeholder="Rate/km" readonly>
          <span class="input-group-addon" style="font-weight: bold;">/km</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="rateper_kg">Rate Per KG</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" name="rateper_kg" id="rateper_kg" class="form-control" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $trnspe->rateper_kg; } ?>" placeholder="Rate/kg" readonly>
          <span class="input-group-addon" style="font-weight: bold;">/kg</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="adv_prcnt">Advance Percentage</label>
        <div class="input-group">
          <input type="text" name="adv_prcnt" id="adv_prcnt" class="form-control" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $trnspe->adv_prcnt; } ?>" placeholder="99.99" autocomplete="off" readonly>
          <span class="input-group-addon"><i class="fa fa-percent"></i></span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="adv_amt">Advance Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="adv_amt" id="adv_amt" value="<?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $trnspe->adv_amt; } ?>" placeholder="9999.99" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="final_amnt">Final Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="final_amnt" id="final_amnt" value="<?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $trnspe->final_amnt; } ?>" placeholder="9999.99" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="trns_req_amt">Request Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="trns_req_amt" id="trns_req_amt" value="<?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $trnspe->trns_req_amt; } ?>" placeholder="9999.99" autocomplete="off" readonly>
        </div>
      </div>
    </div>
	</div>
</div>