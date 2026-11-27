<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<?php include("../config.php"); ?>

<?php
  if(isset($_GET['prid'])) // Fetch query 
  {
    $prid = $_GET['prid'];
    $fthtrns = mysqli_query($con,"SELECT * FROM `fin_payment_request_transporter` WHERE `payreq_id`='$prid'");
    $trow = mysqli_fetch_object($fthtrns);
  }
?>

<!-- Start of Scripts -->
  <!-- Form Validation -->
  <script type="text/javascript">
  	$(document).ready(function(){

      $("#paysbmt").click(function(){
        
        var trnsprtnm = $("#trnsprtnm").val();
        var prjid = $("#prjid").val();
        // var po_no = $("#po_no").val();
        var plc_from = $("#plc_from").val();
        var place_to = $("#place_to").val();
        var distance = $("#distance").val();
        var material = $("#material").val();
        var mat_weight = $("#mat_weight").val();
        var srvc_typ = $("#srvc_typ").val();
        var lorry_model = $("#lorry_model").val();
        var carry_cap = $("#carry_cap").val();
        var amount = $("#amount").val();
        var adv_cent = $("#adv_cent").val();
        var rqst_amnt = $("#rqst_amnt").val();

        // Checking for Blank Fields.
        var numbers = /^[0-9]+\.?[0-9]*$/;

        if(trnsprtnm =='') {
          $('#payreqfor').css("border","1px solid #D3D3D3");

          $('#trnsprtnm').css("border","2px solid #ec1313");
          alert("Pick The Transporter Name");
          $('#trnsprtnm').focus();
          return false;
        }

        else if (prjid =='') {
          $('#payreqfor, #trnsprtnm').css("border","1px solid #D3D3D3");

          $('#prjid').css("border","2px solid #ec1313");
          alert("Pick A Project Name");
          $('#prjid').focus();
          return false;
        }

        // else if (po_no =='') {
        //   $('#payreqfor, #trnsprtnm, #prjid').css("border","1px solid #D3D3D3");

        //   $('#po_no').css("border","2px solid #ec1313");
        //   alert("Select PO Number");
        //   $('#po_no').focus();
        //   return false;
        // }

        else if (plc_from =='') {
          $('#payreqfor, #trnsprtnm, #prjid').css("border","1px solid #D3D3D3");

          $('#plc_from').css("border","2px solid #ec1313");
          alert("Mention The Source Place Name");
          $('#plc_from').focus();
          return false;
        }

        else if (place_to =='') {
          $('#payreqfor, #trnsprtnm, #prjid, #plc_from').css("border","1px solid #D3D3D3");

          $('#place_to').css("border","2px solid #ec1313");
          alert("Mention The Destination Place Name");
          $('#place_to').focus();
          return false;
        }

        else if (distance =='') {
          $('#payreqfor, #trnsprtnm, #prjid, #plc_from, #place_to').css("border","1px solid #D3D3D3");

          $('#distance').css("border","2px solid #ec1313");
          alert("Mention Total Distance");
          $('#distance').focus();
          return false;
        }

        else if (material =='') {
          $('#payreqfor, #trnsprtnm, #prjid, #plc_from, #place_to, #distance').css("border","1px solid #D3D3D3");

          $('#material').css("border","2px solid #ec1313");
          alert("Mention The Material Name");
          $('#material').focus();
          return false;
        }

        else if (mat_weight =='') {
          $('#payreqfor, #trnsprtnm, #prjid, #plc_from, #place_to, #distance, #material').css("border","1px solid #D3D3D3");

          $('#mat_weight').css("border","2px solid #ec1313");
          alert("Provide Material Weight");
          $('#mat_weight').focus();
          return false;
        }

        else if (srvc_typ =='') {
          $('#payreqfor, #trnsprtnm, #prjid, #plc_from, #place_to, #distance, #material, #mat_weight').css("border","1px solid #D3D3D3");

          $('#srvc_typ').css("border","2px solid #ec1313");
          alert("Select Service Type");
          $('#srvc_typ').focus();
          return false;
        }

        else if (lorry_model =='') {
          $('#payreqfor, #trnsprtnm, #prjid, #plc_from, #place_to, #distance, #material, #mat_weight, #srvc_typ').css("border","1px solid #D3D3D3");

          $('#lorry_model').css("border","2px solid #ec1313");
          alert("Mention The Lorry Model");
          $('#lorry_model').focus();
          return false;
        }

        else if (carry_cap =='') {
          $('#payreqfor, #trnsprtnm, #prjid, #plc_from, #place_to, #distance, #material, #mat_weight, #srvc_typ, #lorry_model').css("border","1px solid #D3D3D3");

          $('#carry_cap').css("border","2px solid #ec1313");
          alert("Mention The Lorry Carrying Capacity");
          $('#carry_cap').focus();
          return false;
        }

        else if (amount =='') {
          $('#payreqfor, #trnsprtnm, #prjid, #plc_from, #place_to, #distance, #material, #mat_weight, #srvc_typ, #lorry_model, #carry_cap').css("border","1px solid #D3D3D3");

          $('#amount').css("border","2px solid #ec1313");
          alert("Mention The Total Amount");
          $('#amount').focus();
          return false;
        }

        else if (adv_cent =='') {
          $('#payreqfor, #trnsprtnm, #prjid, #plc_from, #place_to, #distance, #material, #mat_weight, #srvc_typ, #lorry_model, #carry_cap, #amount').css("border","1px solid #D3D3D3");

          $('#adv_cent').css("border","2px solid #ec1313");
          alert("Mention The Advance Percentage");
          $('#adv_cent').focus();
          return false;
        }

        else if (rqst_amnt =='') {
          $('#payreqfor, #trnsprtnm, #prjid, #plc_from, #place_to, #distance, #material, #mat_weight, #srvc_typ, #lorry_model, #carry_cap, #amount, #adv_cent').css("border","1px solid #D3D3D3");

          $('#rqst_amnt').css("border","2px solid #ec1313");
          alert("Mention The Request Amount");
          $('#rqst_amnt').focus();
          return false;
        }

        else {
        	return true;
        }
      });
      $("#trnsprtnm").change(function(){
        var trnsid = $(this).val();
        $('.getdetails').load('getbeneficiary_details.php?requesttype='+"transporter"+'&id='+trnsid+'&subtype='+3).fadeIn('fast');
      });
    });
  </script>
  <!-- End of Form Validation -->

  <script>
    $(document).ready(function () {
      $('#trnsprtnm, #prjid').selectize({
        sortField: 'text'
      });
    });
  </script>

  <!-- Get Cr limit & project Details As Per Vendor Selection -->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#prjid").change(function(){
        var prjctid = $(this).val();
        if (prjctid != "") {
          $.ajax({
            url:"get_subprj_po_dtls.php",
            data:{prjid:prjctid},
            type:'POST',
            success:function(response) {
              var resp = JSON.parse(response);

              $("#subprj_id").html(resp.subprjs);
              $("#bms_id").html(resp.tbms);
              $("#po_no").html(resp.pos);
            }
          });
        }
        else {
          $("#subprj_id").html("<option value=''>Pick A Valid Project</option>");
          $("#bms_id").html("<option value=''>Pick A Valid Project</option>");
          $("#po_no").html("<option value=''>Pick A Valid Project</option>");
        }
      });
    });
  </script>
  <!-- End of Get Cr limit & project Details As Per Vendor Selection -->

  <!-- Start of Calculations -->
  <script type="text/javascript">
    function calc() {
      var distance = 0;
      var weight = 0;
      var total_amt = 0;
      var adv_cent = 0;
      var rate_per_km = 0;
      var rate_per_kg = 0;
      var adv_amt = 0;
      var remain_amt = 0;

      distance = Number($("#distance").val());
      weight = Number($("#mat_weight").val());
      total_amt = Number($("#amount").val());
      adv_cent = Number($("#adv_cent").val());

      rate_per_km = (total_amt / distance).toFixed(2);
      rate_per_kg = (total_amt / weight).toFixed(2);
      adv_amt = ((total_amt * adv_cent) / 100).toFixed(2);
      remain_amt = (total_amt - adv_amt).toFixed(2);

      $("#rate_per_km").val(parseFloat(rate_per_km));
      $("#rate_per_kg").val(parseFloat(rate_per_kg));
      $("#adv_amnt").val(parseFloat(adv_amt));
      $("#final_amnt").val(parseFloat(remain_amt));
    }
  </script>
  <!-- End of Calculations -->

<!-- End of Scripts -->

<div class="row mt-2">
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
     <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Transporter Payment Details</h4>
  </div>

	<div class="form-row">
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
			<div class="form-group">
        <label for="trnsprtnm">Transporter Name</label>
        <select class="form-control" name="trnsprtnm" id="trnsprtnm">
          <?php
            if (isset($_GET['prid'])) {
              $trnsprtid = $trow->trnsprtnm;
              $gttnm = mysqli_query($con, "SELECT * FROM `prj_transport` WHERE `id`='$trnsprtid'");
              $fthtnm = mysqli_fetch_object($gttnm);

              echo "<option value='".$trow->trnsprtnm."'>".$fthtnm->transport_name."</option>";
            }
          ?>
        	<option value="">--- Select Transporter Name ---</option>
        	<?php
        		$vndrqr = mysqli_query($con, "SELECT * FROM `prj_transport` WHERE `status`='1' ORDER BY `transport_name` ASC");
        		while ($fthvndr = mysqli_fetch_object($vndrqr)) {
        			echo "<option value='".$fthvndr->id."'>".$fthvndr->transport_name."</option>";
        		}
        	?>
        </select>
      </div>
		</div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="cr_lmt">Credit Limit</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" name="cr_lmt" id="cr_lmt" class="form-control" placeholder="9999.99" value="<?php if (isset($_GET['prid'])) { echo $trow->cr_lmt; } ?>" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="dt_cr_bal">Debit/Credit Balance</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" name="dt_cr_bal" id="dt_cr_bal" class="form-control" placeholder="9999.99" value="<?php if (isset($_GET['prid'])) { echo $trow->dt_cr_bal; } ?>" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="prjid">Project Name</label>
        <select class="form-control" name="prjid" id="prjid">
        <?php
          if (isset($_GET['prid'])) {
            $prjid = $trow->prjid;
            $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjid'");
            $fthpnm = mysqli_fetch_object($gtpnm);

            echo "<option value='".$trow->prjid."'>".$fthpnm->pname."</option>";
          }
        ?>
          <option value="">--- Select Project ---</option>
        <?php
          $prjqr = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `status`='1'");
          while ($prjnm = mysqli_fetch_object($prjqr)) {
            echo "<option value='$prjnm->id'>".$prjnm->pname."</option>";
          }
        ?>
        </select>
      </div>
    </div>
  </div>
  <div class="clearfix"></div>
  <div id="getdetails" class="getdetails"></div>
  <div class="form-row">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="subprj_id">Sub Project Name</label>
        <select class="form-control" name="subprj_id" id="subprj_id">
        <?php
          if (isset($_GET['prid'])) {
            $spid = $trow->subprj_id;
            $spqr = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$spid'");
            $sprjnm = mysqli_fetch_object($spqr);
            echo "<option value='".$trow->subprj_id."'>".$sprjnm->spname."</option>";
          }
        ?>
          <option value="">--- Select Sub Project ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="bms_id">Billing Milestone</label>
        <select class="form-control" name="bms_id" id="bms_id">
        <?php
          if (isset($_GET['prid'])) {
            $bmsid = $trow->bms_id;
            $blmsqr = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE `id`='$bmsid'");
            $bmsnm = mysqli_fetch_object($blmsqr);
            echo "<option value='".$trow->bms_id."'>".$bmsnm->sub_bms."</option>";
          }
        ?>
          <option value="">--- Select BMS ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="po_no">PO Number</label>
        <select class="form-control" name="po_no" id="po_no">
        <?php
          if (isset($_GET['prid'])) {
            $poid = $trow->po_no;
            $po_qr = mysqli_query($con, "SELECT * FROM `prj_po_order` WHERE `id`='$poid'");
            $ponm = mysqli_fetch_object($po_qr);
            echo "<option value='".$trow->po_no."'>".$ponm->po_no."</option>";
          }
        ?>
          <option value="">--- Select PO Number ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="plc_from">Place From</label>
        <input type="text" name="plc_from" id="plc_from" class="form-control" placeholder="Source Place" value="<?php if (isset($_GET['prid'])) { echo $trow->plc_from; } ?>" autocomplete="off">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="place_to">Place To</label>
        <input type="text" name="place_to" id="place_to" class="form-control" placeholder="Destination Place" value="<?php if (isset($_GET['prid'])) { echo $trow->place_to; } ?>" autocomplete="off">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="distance">Distance</label>
        <div class="input-group">
          <input type="text" name="distance" id="distance" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->distance; } ?>" placeholder="99.99" autocomplete="off" onkeyup="calc()">
          <span class="input-group-addon" style="font-weight: bold;">kms</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="material">Material</label>
        <input type="text" name="material" id="material" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->material; } ?>" placeholder="Material Name" autocomplete="off">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="mat_weight">Material Weight</label>
        <div class="input-group">
          <input type="text" name="mat_weight" id="mat_weight" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->mat_weight; } ?>" placeholder="Weight in KG" autocomplete="off" onkeyup="calc()">
          <span class="input-group-addon" style="font-weight: bold;">kgs</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="srvc_typ">Service Type</label>
        <select class="form-control" name="srvc_typ" id="srvc_typ">
        <?php
          if (isset($_GET['prid'])) {
            echo "<option value='".$trow->srvc_typ."'>".$trow->srvc_typ."</option>";
          }
        ?>
          <option value="">--- Select Type of Service ---</option>
          <option value="Full Truck">Full Truck</option>
          <option value="Part Load">Part Load</option>
          <option value="Sharing">Sharing</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="lorry_model">Lorry Model</label>
        <input type="text" name="lorry_model" id="lorry_model" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->lorry_model; } ?>" placeholder="Model Name" autocomplete="off">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="dala_type">Dala Type</label>
        <input type="text" name="dala_type" id="dala_type" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->dala_type; } ?>" placeholder="Type of Dala" autocomplete="off">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="carry_cap">Carrying Capacity</label>
        <div class="input-group">
          <input type="text" name="carry_cap" id="carry_cap" class="form-control" autocomplete="off" value="<?php if (isset($_GET['prid'])) { echo $trow->carry_cap; } ?>" placeholder="Carrying Capacity in KG">
          <span class="input-group-addon" style="font-weight: bold;">kgs</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="amount">Total Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="amount" id="amount" value="<?php if(isset($_GET['prid'])) { echo $trow->amount; } ?>" placeholder="9999.99" autocomplete="off" onkeyup="calc()">
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="rate_per_km">Rate Per KM</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" name="rate_per_km" id="rate_per_km" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->rate_per_km; } ?>" placeholder="Rate/km" readonly>
          <span class="input-group-addon" style="font-weight: bold;">/km</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="rate_per_kg">Rate Per KG</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" name="rate_per_kg" id="rate_per_kg" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->rate_per_kg; } ?>" placeholder="Rate/kg" readonly>
          <span class="input-group-addon" style="font-weight: bold;">/kg</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="adv_cent">Advance Percentage</label>
        <div class="input-group">
          <input type="text" name="adv_cent" id="adv_cent" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $trow->adv_cent; } ?>" placeholder="99.99" autocomplete="off" onkeyup="calc()">
          <span class="input-group-addon"><i class="fa fa-percent"></i></span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="adv_amnt">Advance Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="adv_amnt" id="adv_amnt" value="<?php if(isset($_GET['prid'])) { echo $trow->adv_amnt; } ?>" placeholder="9999.99" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="final_amnt">Final Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="final_amnt" id="final_amnt" value="<?php if(isset($_GET['prid'])) { echo $trow->final_amnt; } ?>" placeholder="9999.99" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="rqst_amnt">Request Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="rqst_amnt" id="rqst_amnt" value="<?php if(isset($_GET['prid'])) { echo $trow->rqst_amnt; } ?>" placeholder="9999.99" autocomplete="off">
        </div>
      </div>
    </div>

    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <div class="form-group">
        <label for="reqmsg" style="color: #d78b01;">Message</label>
        <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"><?php if (isset($_POST['prid'])) { echo $trow->reqmsg; } ?></textarea>
      </div>
    </div>
	</div>
</div>