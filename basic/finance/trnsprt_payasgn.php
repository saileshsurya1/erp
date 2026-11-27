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
        
        var trnsprtrnm = $("#trnsprtrnm").val();
        var prjctnm = $("#prjctnm").val();
        // var ponum = $("#ponum").val();
        var place_from = $("#place_from").val();
        var place_to = $("#place_to").val();
        var distance = $("#distance").val();
        var material_nm = $("#material_nm").val();
        var mtrl_weight = $("#mtrl_weight").val();
        var service_typ = $("#service_typ").val();
        var lry_model = $("#lry_model").val();
        var carrycap = $("#carrycap").val();
        var totalamnt = $("#totalamnt").val();
        // var adv_prcnt = $("#adv_prcnt").val();
        // var trns_req_amt = $("#trns_req_amt").val();

        // Checking for Blank Fields.
        var numbers = /^[0-9]+\.?[0-9]*$/;

        if(trnsprtrnm =='') {
          $('#payreqfor').css("border","1px solid #D3D3D3");

          $('#trnsprtrnm').css("border","2px solid #ec1313");
          alert("Pick The Transporter Name");
          $('#trnsprtrnm').focus();
          return false;
        }

        else if (prjctnm =='') {
          $('#payreqfor, #trnsprtrnm').css("border","1px solid #D3D3D3");

          $('#prjctnm').css("border","2px solid #ec1313");
          alert("Pick A Project Name");
          $('#prjctnm').focus();
          return false;
        }

        // else if (ponum =='') {
        //   $('#payreqfor, #trnsprtrnm, #prjctnm').css("border","1px solid #D3D3D3");

        //   $('#ponum').css("border","2px solid #ec1313");
        //   alert("Select PO Number");
        //   $('#ponum').focus();
        //   return false;
        // }

        else if (place_from =='') {
          $('#payreqfor, #trnsprtrnm, #prjctnm').css("border","1px solid #D3D3D3");

          $('#place_from').css("border","2px solid #ec1313");
          alert("Mention The Source Place Name");
          $('#place_from').focus();
          return false;
        }

        else if (place_to =='') {
          $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from').css("border","1px solid #D3D3D3");

          $('#place_to').css("border","2px solid #ec1313");
          alert("Mention The Destination Place Name");
          $('#place_to').focus();
          return false;
        }

        else if (distance =='') {
          $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to').css("border","1px solid #D3D3D3");

          $('#distance').css("border","2px solid #ec1313");
          alert("Mention Total distance");
          $('#distance').focus();
          return false;
        }

        else if (material_nm =='') {
          $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance').css("border","1px solid #D3D3D3");

          $('#material_nm').css("border","2px solid #ec1313");
          alert("Mention The material_nm Name");
          $('#material_nm').focus();
          return false;
        }

        else if (mtrl_weight =='') {
          $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance, #material_nm').css("border","1px solid #D3D3D3");

          $('#mtrl_weight').css("border","2px solid #ec1313");
          alert("Provide material_nm Weight");
          $('#mtrl_weight').focus();
          return false;
        }

        else if (service_typ =='') {
          $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance, #material_nm, #mtrl_weight').css("border","1px solid #D3D3D3");

          $('#service_typ').css("border","2px solid #ec1313");
          alert("Select Service Type");
          $('#service_typ').focus();
          return false;
        }

        else if (lry_model =='') {
          $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance, #material_nm, #mtrl_weight, #service_typ').css("border","1px solid #D3D3D3");

          $('#lry_model').css("border","2px solid #ec1313");
          alert("Mention The Lorry Model");
          $('#lry_model').focus();
          return false;
        }

        else if (carrycap =='') {
          $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance, #material_nm, #mtrl_weight, #service_typ, #lry_model').css("border","1px solid #D3D3D3");

          $('#carrycap').css("border","2px solid #ec1313");
          alert("Mention The Lorry Carrying Capacity");
          $('#carrycap').focus();
          return false;
        }

        else if (totalamnt =='') {
          $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance, #material_nm, #mtrl_weight, #service_typ, #lry_model, #carrycap').css("border","1px solid #D3D3D3");

          $('#totalamnt').css("border","2px solid #ec1313");
          alert("Mention The Total totalamnt");
          $('#totalamnt').focus();
          return false;
        }

        else if (adv_prcnt =='') {
          $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance, #material_nm, #mtrl_weight, #service_typ, #lry_model, #carrycap, #totalamnt').css("border","1px solid #D3D3D3");

          $('#adv_prcnt').css("border","2px solid #ec1313");
          alert("Mention The Advance Percentage");
          $('#adv_prcnt').focus();
          return false;
        }

        else if (trns_req_amt =='') {
          $('#payreqfor, #trnsprtrnm, #prjctnm, #place_from, #place_to, #distance, #material_nm, #mtrl_weight, #service_typ, #lry_model, #carrycap, #totalamnt, #adv_prcnt').css("border","1px solid #D3D3D3");

          $('#trns_req_amt').css("border","2px solid #ec1313");
          alert("Mention The Request totalamnt");
          $('#trns_req_amt').focus();
          return false;
        }

        else {
          return true;
        }
      });
    });
  </script>
  <!-- End of Form Validation -->

  <!-- <script>
    $(document).ready(function () {
      $('#trnsprtrnm, #prjctnm').selectize({
        sortField: 'text'
      });
    });
  </script> -->

  <!-- Get Sub-Project, BMS & Po Number As Per Project Selection -->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#prjctnm").change(function(){
        var prjctid = $(this).val();
        if (prjctid != "") {
          $.ajax({
            url:"sp_bms_po_frpayasgn.php",
            data:{prjctnm:prjctid},
            type:'POST',
            success:function(response) {
              var resp = JSON.parse(response);

              $("#subprjnm").html(resp.subprjs);
              $("#bmsnm").html(resp.tbms);
              $("#ponum").html(resp.pos);
            }
          });
        }
        else {
          $("#subprjnm").html("<option value=''>Pick A Valid Project</option>");
          $("#bmsnm").html("<option value=''>Pick A Valid Project</option>");
          $("#ponum").html("<option value=''>Pick A Valid Project</option>");
        }
      });
    });
  </script>
  <!-- End of Get Sub-Project, BMS & Po Number As Per Project Selection -->

  <!-- Start of Calculations -->
  <script type="text/javascript">
    function calc() {
      var distance = 0;
      var weight = 0;
      var total_amt = 0;
      var adv_prcnt = 0;
      var rateper_km = 0;
      var rateper_kg = 0;
      var adv_amt = 0;
      var remain_amt = 0;

      distance = Number($("#distance").val());
      weight = Number($("#mtrl_weight").val());
      total_amt = Number($("#totalamnt").val());
      // adv_prcnt = Number($("#adv_prcnt").val());

      rateper_km = (total_amt / distance).toFixed(2);
      rateper_kg = (total_amt / weight).toFixed(2);
      // adv_amt = ((total_amt * adv_prcnt) / 100).toFixed(2);
      // remain_amt = (total_amt - adv_amt).toFixed(2);

      $("#rateper_km").val(parseFloat(rateper_km));
      $("#rateper_kg").val(parseFloat(rateper_kg));
      // $("#adv_amt").val(parseFloat(adv_amt));
      // $("#final_amnt").val(parseFloat(remain_amt));
    }
  </script>
  <!-- End of Calculations -->

<!-- End of Scripts -->

<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Transporter Payment Details</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="trnsprtrnm">Transporter Name</label>
        <select class="form-control" name="trnsprtrnm" id="trnsprtrnm">
          <?php
            if (isset($_GET['prid'])) {
              $trnsprtid = $trow->trnsprtrnm;
              $gttnm = mysqli_query($con, "SELECT * FROM `prj_transport` WHERE `id`='$trnsprtid'");
              $fthtnm = mysqli_fetch_object($gttnm);

              echo "<option value='".$trow->trnsprtrnm."'>".$fthtnm->transport_name."</option>";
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
    <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="cr_lmt">Credit Limit</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" name="cr_lmt" id="cr_lmt" class="form-control" placeholder="9999.99" value="<?php // if (isset($_GET['prid'])) { echo $trow->cr_lmt; } ?>" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="dt_cr_bal">Debit/Credit Balance</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" name="dt_cr_bal" id="dt_cr_bal" class="form-control" placeholder="9999.99" value="<?php // if (isset($_GET['prid'])) { echo $trow->dt_cr_bal; } ?>" readonly>
        </div>
      </div>
    </div> -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="prjctnm">Project Name</label>
        <select class="form-control" name="prjctnm" id="prjctnm">
        <?php
          // if (isset($_GET['prid'])) {
          //   $prjctnm = $trow->prjctnm;
          //   $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjctnm'");
          //   $fthpnm = mysqli_fetch_object($gtpnm);

          //   echo "<option value='".$trow->prjctnm."'>".$fthpnm->pname."</option>";
          // }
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
  <!-- </div>
  <div class="col-lg-12"> -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="subprjnm">Sub Project Name</label>
        <select class="form-control" name="subprjnm" id="subprjnm">
        <?php
          // if (isset($_GET['prid'])) {
          //   $spid = $trow->subprjnm;
          //   $spqr = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$spid'");
          //   $sprjnm = mysqli_fetch_object($spqr);
          //   echo "<option value='".$trow->subprjnm."'>".$sprjnm->spname."</option>";
          // }
        ?>
          <option value="">--- Select Sub Project ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="bmsnm">Billing Milestone</label>
        <select class="form-control" name="bmsnm" id="bmsnm">
        <?php
          // if (isset($_GET['prid'])) {
          //   $bmsid = $trow->bmsnm;
          //   $blmsqr = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE `id`='$bmsid'");
          //   $bmsnm = mysqli_fetch_object($blmsqr);
          //   echo "<option value='".$trow->bmsnm."'>".$bmsnm->sub_bms."</option>";
          // }
        ?>
          <option value="">--- Select BMS ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="ponum">PO Number</label>
        <select class="form-control" name="ponum" id="ponum">
        <?php
          // if (isset($_GET['prid'])) {
          //   $poid = $trow->ponum;
          //   $po_qr = mysqli_query($con, "SELECT * FROM `prj_po_order` WHERE `id`='$poid'");
          //   $ponm = mysqli_fetch_object($po_qr);
          //   echo "<option value='".$trow->ponum."'>".$ponm->ponum."</option>";
          // }
        ?>
          <option value="">--- Select PO Number ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="place_from">Place From</label>
        <input type="text" name="place_from" id="place_from" class="form-control" placeholder="Source Place" autocomplete="off">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="place_to">Place To</label>
        <input type="text" name="place_to" id="place_to" class="form-control" placeholder="Destination Place" autocomplete="off">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="distance">Distance</label>
        <div class="input-group">
          <input type="text" name="distance" id="distance" class="form-control" placeholder="99.99" autocomplete="off" onkeyup="calc()">
          <span class="input-group-addon" style="font-weight: bold;">kms</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="material_nm">material_nm</label>
        <input type="text" name="material_nm" id="material_nm" class="form-control" placeholder="material_nm Name" autocomplete="off">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="mtrl_weight">Material Weight</label>
        <div class="input-group">
          <input type="text" name="mtrl_weight" id="mtrl_weight" class="form-control" placeholder="Weight in KG" autocomplete="off" onkeyup="calc()">
          <span class="input-group-addon" style="font-weight: bold;">kgs</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="service_typ">Service Type</label>
        <select class="form-control" name="service_typ" id="service_typ">
        <?php
          // if (isset($_GET['prid'])) {
          //   echo "<option value='".$trow->service_typ."'>".$trow->service_typ."</option>";
          // }
        ?>
          <option value="">--- Select Type of Service ---</option>
          <option value="Full Truck">Full Truck</option>
          <option value="Part Load">Part Load</option>
          <option value="Sharing">Sharing</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="lry_model">Lorry Model</label>
        <input type="text" name="lry_model" id="lry_model" class="form-control" placeholder="Model Name" autocomplete="off">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="dala_typ">Dala Type</label>
        <input type="text" name="dala_typ" id="dala_typ" class="form-control" placeholder="Type of Dala" autocomplete="off">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="carrycap">Carrying Capacity</label>
        <div class="input-group">
          <input type="text" name="carrycap" id="carrycap" class="form-control" autocomplete="off" placeholder="Carrying Capacity in KG">
          <span class="input-group-addon" style="font-weight: bold;">kgs</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="totalamnt">Total Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="totalamnt" id="totalamnt" placeholder="9999.99" autocomplete="off" onkeyup="calc()">
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="rateper_km">Rate Per KM</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" name="rateper_km" id="rateper_km" class="form-control" placeholder="Rate/km" readonly>
          <span class="input-group-addon" style="font-weight: bold;">/km</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="rateper_kg">Rate Per KG</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" name="rateper_kg" id="rateper_kg" class="form-control" placeholder="Rate/kg" readonly>
          <span class="input-group-addon" style="font-weight: bold;">/kg</span>
        </div>
      </div>
    </div>
    <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="adv_prcnt">Advance Percentage</label>
        <div class="input-group">
          <input type="text" name="adv_prcnt" id="adv_prcnt" class="form-control" placeholder="99.99" autocomplete="off" onkeyup="calc()">
          <span class="input-group-addon"><i class="fa fa-percent"></i></span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="adv_amt">Advance totalamnt</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="adv_amt" id="adv_amt" placeholder="9999.99" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="final_amnt">Final totalamnt</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="final_amnt" id="final_amnt" placeholder="9999.99" readonly>
        </div>
      </div>
    </div> -->
    <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="trns_req_amt">Request totalamnt</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="trns_req_amt" id="trns_req_amt" placeholder="9999.99" autocomplete="off" readonly>
        </div>
      </div>
    </div> -->
  </div>
</div>