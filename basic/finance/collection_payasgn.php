<?php 

  include("../config.php"); 



  // ---start  by puja 

  $bimpid = $_GET['bimpid'];

  $pay_orgnstn = $_GET['pay_orgnstn'];

?>



  <!-- Start of Scripts -->



  <script>

    $(document).ready(function () {

      $('#prj_id,#subprj_id,#unit_nmid').select2({

        sortField: 'text'

      });

    });

  </script>

  <!---end  by puja -->



<!-- Start of Scripts -->

  <!-- Form Validation -->

  <script type="text/javascript">

    $(document).ready(function(){



      $("#paysbmt").click(function(){

        

        var debtor_typ = $("#debtor_typ").val();

        var clientnm = $("#clientnm").val();

        // var col_req_amt = $("#col_req_amt").val();



        // Checking for Blank Fields.

        var numbers = /^[0-9]+\.?[0-9]*$/;



        if(debtor_typ =='') {

          $('#payreqfor').css("border","1px solid #D3D3D3");



          $('#debtor_typ').css("border","2px solid #ec1313");

          alert("Select Debtor Type");

          $('#debtor_typ').focus();

          return false;

        }



        else if(clientnm =='') {

          $('#payreqfor, #debtor_typ').css("border","1px solid #D3D3D3");



          $('#clientnm').css("border","2px solid #ec1313");

          alert("Select Client Name");

          $('#clientnm').focus();

          return false;

        }



        // else if (col_req_amt =='') {

        //   $('#payreqfor, #debtor_typ, #clientnm').css("border","1px solid #D3D3D3");



        //   $('#col_req_amt').css("border","2px solid #ec1313");

        //   alert("Provide Request Amount");

        //   $('#col_req_amt').focus();

        //   return false;

        // }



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



  <!-- Get clients As Per Debtor Selection -->

  <script type="text/javascript">

    function getClients() {

      var dbtrid = $("#debtor_typ").val();

      if (dbtrid != "") {

        $.ajax({

          url:"clients_for_payasgn.php",

          data:{debtor_typ:dbtrid,clnt:''},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            $("#clientnm").html(resp);

          }

        });

      }

      else {

        $("#clientnm").html("<option value=''>Select Valid Debtor</option>");

        // $("#showTbl").hide();

        // $("#shwRAmt").hide();

      }

    }



    $(document).ready(function(){

      $("#debtor_typ").change(function(){

        getClients();

        get_prjdtls(); //by puja

        get_subprjdtls(); //by puja

      });

    });

  </script>

  <!-- End of Get clients As Per Debtor Selection -->

 <!----coded by puja  29-05-23 start----->

  <script>
    $(function(){
      $('#showresco_dtls').hide();
      $('#trans_for').hide();
      $('#transaction_for,#debtor_typ').change(function(){
        if($('#debtor_typ').val() == '12'){
          $('#trans_for').show();
          if($('#transaction_for').val() == 'RESCO'){
            $('#showresco_dtls').show();
          }
          if($('#transaction_for').val() == 'EPC'){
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

      var client_id = $('#clientnm').val();

      var org_nm = $('#org_nm').val();

      if(client_id !=''){

        $.ajax({

          url : 'payment_assign/get_prj_subprj_unt_forpayasgn.php',

          data: {action:"show_prjdtls", client_id:client_id,org_nm:org_nm},

          type:'POST',

          success:function(response){

            var resp = $.trim(response);

            $('#prj_id').html(resp);

          }

        });

        get_subprjdtls();

      }

      else{

        $('#prj_id').html("<option value=''>--SELECT PROJECT--</option>");

        $('#subprj_id').html("<option value=''>--Select Sub Project--</option>");

        $('#unit_nmid').html('<option value="">-- Select UNIT Name --</option>');

      }

    }

    function get_subprjdtls(){   ///get sub project

      var project_id = $('#prj_id').val();

      var client_id = $('#clientnm').val();

      if(project_id!='' && client_id !=''){

        $.ajax({

          url : 'payment_assign/get_prj_subprj_unt_forpayasgn.php',

          data: {action:"show_subprjdtls", project_id:project_id, client_id:client_id},

          type:'POST',

          success:function(result){

            var resp = $.trim(result);

            $('#subprj_id').html(resp);

          }

        });

        get_untnmdtls();

      }else{

        $('#subprj_id').html("<option value=''>--Select Sub Project--</option>");

        $('#unit_nmid').html('<option value="">-- Select UNIT Name --</option>');

      }

    }

    function get_untnmdtls(){   ///get unit name

      var project_id = $('#prj_id').val();

      var subprj_id = $('#subprj_id').val();

      if(project_id!='' && subprj_id !=''){

        $.ajax({

          url : 'payment_assign/get_prj_subprj_unt_forpayasgn.php',

          data: {action:"show_unitdtls", project_id:project_id, subprj_id:subprj_id},

          type:'POST',

          success:function(result){

            var resp = $.trim(result);

            $('#unit_nmid').html(resp);

          }

        });

      }else{

        $('#unit_nmid').html('<option value="">-- Select UNIT Name --</option>');

      }

    }

  </script>

  <!-- End of Scripts -->

  <!----coded by puja  29-05-23 end----->



<div class="row" style="margin-top: 20px;">

  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Collection Payment Details</h4></center>

  <div class="col-lg-12">

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

      <div class="form-group">

        <label for="debtor_typ">Debtor Type</label>

        <select class="form-control" name="debtor_typ" id="debtor_typ">

          <?php

            if (isset($_GET['prid'])) {

              $dtrid = $clctnrow->debtor_typ;

              $gtdtrnm = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `id`='$dtrid'");

              $fthdtr = mysqli_fetch_object($gtdtrnm);

              echo "<option value='".$fthdtr->id."'>".$fthdtr->subtypenm."</option>";

            }

          ?>

          <option value="">--- Select Debtor Type ---</option>

          <?php

            $dbtrqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `undergrp`='Type' AND `grptypnm`='5' AND `status`='1'");

            while ($fthdbtr = mysqli_fetch_object($dbtrqr)) {

              echo "<option value='".$fthdbtr->id."'>".$fthdbtr->subtypenm."</option>";

            }

          ?>

        </select>

      </div>

    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

      <div class="form-group">

        <label for="clientnm">Client Name</label>

        <select class="form-control" name="clientnm" id="clientnm">

          <option value="">--- Select Client Name ---</option>

        </select>

      </div>

    </div>

    <!----coded by puja  29-05-23 start----->

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" id="trans_for">

      <div class="form-group">

        <label for="transaction_for">Transaction For</label>

        <select class="form-control" name="transaction_for" id="transaction_for">

          <option value="">--- Select ---</option>

          <option value="EPC">EPC</option>

          <option value="RESCO">RESCO</option>

        </select>

      </div>

    </div>

    <!----coded by puja  29-05-23 end----->

  </div>

  <!----coded by puja  29-05-23 start----->

  <div class="col-lg-12" id="showresco_dtls">

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

      <div class="form-group">

        <label for="prj_id">Project</label>

        <select class="form-control" name="prj_id" id="prj_id" onchange="get_subprjdtls();">

          <option value=''>--SELECT PROJECT--</option>

        

        </select>

      </div>

      <div class="col-md-12" id="errorprj" style="display:none;" align="center">

        <strong style="color:red;" id="prjmsg"></strong> 

      </div>

    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

      <div class="form-group">

        <label for="subprj_id">Sub Project</label>

        <select class="form-control" name="subprj_id" id="subprj_id" onchange="get_untnmdtls();">

          <option value="">-- Select Sub Project--</option>

          

        </select>

      </div>

      <div class="col-md-12" id="errorsubp" style="display:none;" align="center">

        <strong style="color:red;" id="subpmsg"></strong> 

      </div>

    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

      <div class="form-group">

        <label for="unit_nmid">UNIT Name</label>

        <select class="form-control" name="unit_nmid" id="unit_nmid">

          <option value="">-- Select UNIT Name --</option>

          

        </select>

      </div>

      <div class="col-md-12" id="errorunt" style="display:none;" align="center">

        <strong style="color:red;" id="untmsg"></strong>

      </div>

    </div>

  </div>

  <!----coded by puja  29-05-23 end----->

</div>



