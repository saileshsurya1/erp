<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<?php include("../config.php"); ?>

<?php
// ---start  by puja 

  $bimpid = $_GET['bimpid'];

  $pay_orgnstn = $_GET['pay_orgnstn'];

  // ---end  by puja 
  if(isset($_GET['prid'])) // Fetch query 
  {
    $prid = $_GET['prid'];
    $fthow = mysqli_query($con,"SELECT * FROM `fin_payment_request_others` WHERE `payreq_id`='$prid'");
    $orow = mysqli_fetch_object($fthow);
  }
?>

<!-- Start of Scripts -->
  <!-- Form Validation -->
  <script type="text/javascript">
  	$(document).ready(function(){
      
      $("#paysbmt").click(function(){
        
        var othrhd = $("#othrhd").val();
        var particlr = $("#particlr").val();

        // Checking for Blank Fields.

        if(othrhd =='') {
          $('#payreqfor').css("border","1px solid #D3D3D3");

          $('#othrhd').css("border","2px solid #ec1313");
          alert("Select Head");
          $('#othrhd').focus();
          return false;
        }

       /* else if (particlr =='') {
          $('#payreqfor, #othrhd').css("border","1px solid #D3D3D3");

          $('#particlr').css("border","2px solid #ec1313");
          alert("Select The Particular Name");
          $('#particlr').focus();
          return false;
        }*/

        else {
        	return true;
        }
      });
    });
  </script>
  <!-- End of Form Validation -->

 <script>

    $(document).ready(function () {

       $('#othrhd,#particlr,#proj_id,#subproj_id,#unitnm_id,#transctn_for_othr').select2({

        sortField: 'text'

      });

    });

  </script>


  <!-- Get Bank/NBFC/Others As Per Loan Account Number Selection -->
  <script type="text/javascript">
    function getPrtclr() {
      var headdid = $("#othrhd").val();
      if (headdid != "") {
        $.ajax({
          url:"get_prtclr.php",
          data:{othrhead:headdid},
          type:'POST',
          success:function(response) {
            var rslt = $.trim(response);
            $("#particlr").html(rslt);
          }
        });
      }
      else {
        $("#particlr").html("<option value=''>Pick A Valid Head</option>");
      }
    }

    $(document).ready(function(){
      $("#othrhd").change(function(){
        getPrtclr();
         get_prjdtls();
      });
    });

  <?php // if(isset($_GET['prid'])) { ?>
    // $(document).ready(function(){
    //   getPrtclr();
    // });
  <?php // } ?>
  </script>
    <script>
    $(function(){
      $('#showresco_dtls').hide();
      $('#trans_for').hide();
      $('#transctn_for_othr,#othrhd').change(function(){
        if($('#othrhd').val() == '12'){
          $('#trans_for').show();
          if($('#transctn_for_othr').val() == 'RESCO'){
            $('#showresco_dtls').show();
          }
          if($('#transctn_for_othr').val() == 'EPC'){
            $('#showresco_dtls').hide();
          }
        }else{
          $('#trans_for').hide();
          $('#showresco_dtls').hide();
        }
      }); 
    });
  </script>

  <script>

    function get_prjdtls(){   ///get project

      var particlr = $('#particlr').val();

      var org_nm = $('#org_nm').val();

      if(particlr !=''){

        $.ajax({

          url : 'payment_assign/get_prj_subprj_unt_othrpayasgn.php',

          data: {action:"show_prjdtls", particlr:particlr,org_nm:org_nm},

          type:'POST',

          success:function(response){

            var resp = $.trim(response);

            $('#proj_id').html(resp);

          }

        });

        get_subprjdtls();

      }

      else{

        $('#proj_id').html("<option value=''>--SELECT PROJECT--</option>");

        $('#subproj_id').html("<option value=''>--Select Sub Project--</option>");

        $('#unitnm_id').html('<option value="">-- Select UNIT Name --</option>');

      }

    }

    function get_subprjdtls(){   ///get sub project

      var project_id = $('#proj_id').val();

      var particlr = $('#particlr').val();

      if(project_id!='' && particlr !=''){

        $.ajax({

          url : 'payment_assign/get_prj_subprj_unt_othrpayasgn.php',

          data: {action:"show_subprjdtls", project_id:project_id, particlr:particlr},

          type:'POST',

          success:function(result){

            var resp = $.trim(result);

            $('#subproj_id').html(resp);

          }

        });

        get_untnmdtls();

      }else{

        $('#subproj_id').html("<option value=''>--Select Sub Project--</option>");

        $('#unitnm_id').html('<option value="">-- Select UNIT Name --</option>');

      }

    }

    function get_untnmdtls(){   ///get unit name

      var project_id = $('#proj_id').val();

      var subproj_id = $('#subproj_id').val();

      if(project_id!='' && subproj_id !=''){

        $.ajax({

          url : 'payment_assign/get_prj_subprj_unt_othrpayasgn.php',

          data: {action:"show_unitdtls", project_id:project_id, subproj_id:subproj_id},

          type:'POST',

          success:function(result){

            var resp = $.trim(result);

            $('#unitnm_id').html(resp);

          }

        });

      }else{

        $('#unitnm_id').html('<option value="">-- Select UNIT Name --</option>');

      }

    }

  </script>

  <!-- End of Get Bank/NBFC/Others As Per Loan Account Number Selection -->
<!-- End of Scripts -->

<div class="row" style="margin-top: 30px;">

  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Other Payment Details</h4></center>

  <input type="hidden" name="org_nm" id="org_nm" value="<?php echo $pay_orgnstn; ?>"> <!-- by puja-->

  <div class="col-lg-12">

    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">

      <div class="form-group">

        <label for="othrhd">Head</label>

        <select class="form-control" name="othrhd" id="othrhd" required>

        <?php

          if (isset($_GET['prid'])) {

            $hdid = $orow->othrhead;

            $gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$hdid'");

            $fchhd = mysqli_fetch_object($gethdqr);

            echo "<option value='".$fchhd->id."'>".$fchhd->subtypenm."</option>";

          }

        ?>

          <option value="">-- Select Head --</option>

          <?php

            $getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1'");

            while ($fthhd = mysqli_fetch_object($getheadqr)) {

              echo "<option value='".$fthhd->id."'>".$fthhd->subtypenm."</option>";

            }

          ?>

        </select>

      </div>

      <div class="col-md-12" id="errorothrhd" style="display:none;" align="center">

        <strong style="color:red;" id="othrhdmsg"></strong> 

      </div>

    </div>

    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">

      <div class="form-group">

        <label for="particlr">Particular</label>

        <select class="form-control" name="particlr" id="particlr" required onchange="get_prjdtls();"> <!-- by puja-->

        <?php

          if (isset($_GET['prid'])) {

            $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$orow->othrhead'");

            $res = mysqli_fetch_object($sql);

            $lnkwith = $res->lnkwith;

            $col_nm = $res->col_nm;



            $prclrid = $orow->prtclr;

            $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");

            $fthprtclr = mysqli_fetch_object($gtprtclr);

            echo "<option value='".$fthprtclr->id."'>".$fthprtclr->$col_nm."</option>";

          }

        ?>

          <option value="">-- Select Particular --</option>

        </select>

      </div>

      <div class="col-md-12" id="errorparticlr" style="display:none;" align="center">

        <strong style="color:red;" id="particlrmsg"></strong> 

      </div>

    </div>

    <!-- <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">

      <div class="form-group">

        <label for="reqmsg">Message/Remarks</label>

        <textarea class="form-control" name="reqmsg" id="reqmsg" rows="3" placeholder="Any Remarks or Message" autocomplete="off" style="resize: none;"><?php // if (isset($_GET['prid'])) { echo $orow->reqmsg; } ?></textarea>

      </div>

    </div> -->

    <!---start Transaction For 30-5-23 by puja ---->

    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6" id="trans_for">

      <div class="form-group">

        <label for="transctn_for_othr">Transaction For</label>

        <select class="form-control" name="transctn_for_othr" id="transctn_for_othr">

          <option value="">--- Select ---</option>

          <option value="EPC">EPC</option>

          <option value="RESCO">RESCO</option>

        </select>

      </div>

      <div class="col-md-12" id="errortranstn_othr" style="display:none;" align="center">

        <strong style="color:red;" id="transtn_othrmsg"></strong> 

      </div>

    </div>

    <!---end Transaction For 30-5-23 by puja---->

  </div>

  <!---start resco details data 30-5-23 by puja---->

  <div class="col-lg-12" id="showresco_dtls">

    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">

      <div class="form-group">

        <label for="proj_id">Project</label>

        <select class="form-control" name="proj_id" id="proj_id" onchange="get_subprjdtls();">

          <option value=''>--SELECT PROJECT--</option>

        

        </select>

      </div>

      <div class="col-md-12" id="errorprj" style="display:none;" align="center">

        <strong style="color:red;" id="prjmsg"></strong> 

      </div>

    </div>

    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">

      <div class="form-group">

        <label for="subproj_id">Sub Project</label>

        <select class="form-control" name="subproj_id" id="subproj_id" onchange="get_untnmdtls();">

          <option value="">-- Select Sub Project--</option>

          

        </select>

      </div>

      <div class="col-md-12" id="errorsubp" style="display:none;" align="center">

        <strong style="color:red;" id="subpmsg"></strong> 

      </div>

    </div>

    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">

      <div class="form-group">

        <label for="unitnm_id">UNIT Name</label>

        <select class="form-control" name="unitnm_id" id="unitnm_id">

          <option value="">-- Select UNIT Name --</option>

          

        </select>

      </div>

      <div class="col-md-12" id="errorunt" style="display:none;" align="center">

        <strong style="color:red;" id="untmsg"></strong>

      </div>

    </div>

  </div>

  <!---end resco details data 30-5-23 by puja---->

</div>