<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<?php include("../config.php"); ?>

<?php
  // if(isset($_GET['prid'])) // Fetch query 
  // {
  //   $prid = $_GET['prid'];
  //   $fthvndr = mysqli_query($con,"SELECT * FROM `fin_payment_request_vendor` WHERE `payreq_id`='$prid'");
  //   $vrow = mysqli_fetch_object($fthvndr);
  // }
?>

<!-- Start of Scripts -->
  <!-- Form Validation -->
  <!-- <script type="text/javascript">
    $(document).ready(function(){

      $("#paysbmt").click(function(){
        
        var vendornm = $("#vendornm").val();
        var prjnm = $("#prjnm").val();
        var jobodrnum = $("#jobodrnum").val();

        // Checking for Blank Fields.
        var numbers = /^[0-9]+\.?[0-9]*$/;

        if(vendornm =='') {

          $('#vendornm').css("border","2px solid #ec1313");
          alert("Pick The Vendor Name");
          $('#vendornm').focus();
          return false;
        }

        else if (prjnm =='') {
          $('#vendornm').css("border","1px solid #D3D3D3");

          $('#prjnm').css("border","2px solid #ec1313");
          alert("Pick A Project Name");
          $('#prjnm').focus();
          return false;
        }

        else if (jobodrnum =='') {
          $('#vendornm').css("border","1px solid #D3D3D3");

          $('#jobodrnum').css("border","2px solid #ec1313");
          alert("Pick A Job Order Number");
          $('#jobodrnum').focus();
          return false;
        }

        else {
          return true;
        }
      });
    });
  </script> -->
  <!-- End of Form Validation -->

  <!-- <script>
    $(document).ready(function () {
      $('#vndrnm').selectize({
        sortField: 'text'
      });
    });
  </script> -->

  <!-- Get project Details As Per Vendor Selection -->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#vndrnm").change(function(){
        var vndrid = $(this).val();
        if (vndrid != "") {
          $.ajax({
            url:"prj_for_payasgn.php",
            data:{vndrnm:vndrid},
            type:'POST',
            success:function(response) {
              var resp = JSON.parse(response);

              $("#prjct_name").html(resp.prjnames);
            }
          });
        }
        else {
          $("#prjct_name").html("<option value=''>Pick A Valid Vendor</option>");
        }
      });
    });
  </script>
  <!-- End of Get project Details As Per Vendor Selection -->

  <!-- Get JO As Per Project Selection -->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#prjct_name").change(function(){
        var vndr = $("#vndrnm").val();
        var prjid = $("#prjct_name").val();
        if (prjid != "") {
          $.ajax({
            url:"jo_for_payasgn.php",
            data:{vndrnm:vndr,prjct_name:prjid},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#jobodr_num").html(resp);
            }
          });
        }
        else {
          $("#jobodr_num").html("<option value=''>Pick A Valid Project</option>");
        }
      });
    });
  </script>
  <!-- End of Get JO As Per Project Selection -->

  <!-- Get JO Value & Sub-Project As Per JO Selection -->
  <script type="text/javascript">
    function showSbPrj() {
      var joboid = $("#jobodr_num").val();
      if (joboid != "") {
        $.ajax({
          url:"joval_for_payasgn.php",
          data:{jobodr_num:joboid},
          type:'POST',
          success:function(response) {
            var response = $.trim(response);
            var joval = response.split("#");

            $("#jobodr_val").val(joval[0]);

            // Fetch of Table
            $.ajax({
              url:"subprj_for_payasgn.php",
              data:{jonum:joboid,jo_unqcd:joval[1]},
              type:'POST',
              success:function(resp) {
                var resp = $.trim(resp);
                $("#showSubPrj").html(resp);
              }
            });
          }
        });
      }
      else {
        $("#jobodr_val").val("");
        $("#showSubPrj").html("");
      }
    }
  </script>

  <script>
    $(document).ready(function(){
      $("#jobodr_num").change(function(){
        showSbPrj();
      });
    });
  </script>
  <!-- End of Get JO Value & Sub-Project As Per JO Selection -->

<!-- End of Scripts -->

<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Vendor Payment Details</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="vndrnm">Vendor Name</label>
        <select class="form-control" name="vndrnm" id="vndrnm">
          <option value="">--- Select Vendor Name ---</option>
          <?php
            $vndrqr = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `status`='1' ORDER BY `vendor_name` asc");
            while ($fthvndr = mysqli_fetch_object($vndrqr)) {
              echo "<option value='".$fthvndr->id."'>".$fthvndr->vendor_name."</option>";
            }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="prjct_name">Project Name</label>
        <select class="form-control" name="prjct_name" id="prjct_name">
          <option value="">--- Select Project ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="jobodr_num">Job Order Number</label>
        <select class="form-control" name="jobodr_num" id="jobodr_num">
          <option value="">--- Select Job Order ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="jobodr_val">Job Order Value</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="jobodr_val" id="jobodr_val" placeholder="Job Order Amount" readonly>
        </div>
      </div>
    </div>
    <div id="showSubPrj">
      
    </div>
  </div>

  <!-- <div class="col-lg-12" style="margin-top: 20px;">
    <legend><h6><strong style="color: #2bc59b;">Sub Project Details</strong></h6></legend>
    <div class="table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Sub Project</th>
            <th>BMS</th>
            <th>Work Desc (Alias)</th>
            <th>Value</th>
            <th>Request Amount</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              <select class="form-control" name="subprjct_nm" id="subprjct_nm">
              <?php 
                // if (isset($_POST['prqid'])) {
                //   $sprjid = $vsprow->subprjid;
                //   $getsp = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$sprjid'");
                //   $fchsp = mysqli_fetch_object($getsp);
                //   echo "<option value='".$vsprow->subprjid."'>".$fchsp->spname."</option>";
                // }
              ?>
                <option value="">-Sub-Project-</option>
              <?php
                // if(isset($_POST['jonum']) && isset($_POST['jo_unqcd'])) {

                //   $jouc = mysqli_real_escape_string($con, $_POST['jo_unqcd']);

                //   $spqr = mysqli_query($con, "SELECT * FROM `prj_joborder_req_dtls` WHERE `uniqcode`='$jouc' GROUP BY `sub_proj_id`");
                //   if (mysqli_num_rows($spqr) > 0) {
                //     while ($getsp = mysqli_fetch_object($spqr)) {
                //       $spid = $getsp->sub_proj_id;
                //       $spnmqr = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$spid'");
                //       $getspnm = mysqli_fetch_object($spnmqr);
                //       echo "<option Value='".$spid."'>".$getspnm->spname."</option>";
                //     }
                //   }
                //   else {
                //     echo "<option value=''>No Records Found</option>";
                //   }
                // }
              ?>
              </select>
            </td>
            <td>
              <select class="form-control" name="bmsnm" id="bmsnm">
              <?php 
                // if (isset($_POST['prqid'])) {
                //   $bmsid = $vsprow->bmsid;
                //   $getbms = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE `id`='$bmsid'");
                //   $fchbms = mysqli_fetch_object($getbms);
                //   echo "<option value='".$vsprow->bmsid."'>".$fchbms->sub_bms."</option>";
                // }
              ?>
                <option value="">-BMS-</option>
              </select>
            </td>
            <td>
              <input type="text" class="form-control" name="wrk_dscrptn" id="wrk_dscrptn" placeholder="Work Description" readonly>
            </td>
            <td>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control" name="subprjct_val" id="subprjct_val" placeholder="Sub-Project Value" readonly>
              </div>
            </td>
            <td>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="number" class="form-control" name="rqst_amt" id="rqst_amt" placeholder="Request Amount" readonly>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div> -->
</div>