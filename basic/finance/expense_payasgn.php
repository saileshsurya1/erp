<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<?php include("../config.php"); ?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Employee') {
      $peuc = $row->unique_code;
      $fthemps = mysqli_query($con, "SELECT * FROM `fin_payment_entry_employee` WHERE `unq_code`='$peuc'");
      $empspe = mysqli_fetch_object($fthemps);
    }
  }
?>

<!-- Start of Scripts -->
  <script>
    $(document).ready(function () {
      $('#expns_for').selectize({
        sortField: 'text'
      });
    });
  </script>

  <!-- Form Validation -->
  <script type="text/javascript">
    $(document).ready(function(){
          
      $("#paysbmt").click(function(){
          
        var expns_for = $("#expns_for").val();

        // Checking for Blank Fields.
        var numbers = /^[0-9]+\.?[0-9]*$/;

        if(expns_for =='') {
          $('#expns_for').css("border","2px solid #ec1313");
          alert("Select Employee Name");
          $('#expns_for').focus();
          return false;
        }

        else {
          return true;
        }
      });
    });
  </script>
  <!-- End of Form Validation -->

  <!-- Get Employee Code As Per Employee Selection -->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#expns_for").change(function(){
        var emid = $("#expns_for").val();
        if (emid != "") {
          $.ajax({
            url:"get_empcode.php",
            data:{empnm:emid},
            type:'POST',
            success:function(response) {
              var rslt = $.trim(response);
              document.getElementById("exp_for_empcode").value = rslt;
            }
          });
        }
      });
    });
  </script>
  <!-- End of Get Employee Code As Per Employee Selection -->

  <!-- Get Sub-Project & BMS As Per Project Selection -->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#prjct").change(function(){
        var prjctid = $(this).val();
        if (prjctid != "") {
          $.ajax({
            url:"get_subprj_bms.php",
            data:{prjctnm:prjctid},
            type:'POST',
            success:function(response) {
              var resp = JSON.parse(response);

              $("#sub_prjct").html(resp.sbprjnm);
              $("#bmsnm").html(resp.blng_ms);
            }
          });
        }
        else {
          $("#sub_prjct").html("<option value=''>Pick A Valid Project</option>");
          $("#bmsnm").html("<option value=''>Pick A Valid Project</option>");
        }
      });    $(".expreqno").change(function(){        
        var expns_for = $("#expns_for").val();        
        var prjct = $("#prjct").val();        
        var sub_prjct = $("#sub_prjct").val();        
        var bmsnm = $("#bmsnm").val();        
        if (expns_for != "") {          
          $.ajax({            
            url:"get_exp_req.php",            
            data:{expns_for:expns_for,prjct:prjct,sub_prjct:sub_prjct,bmsnm:bmsnm},            
            type:'POST',            
            success:function(response) {              
              var resp = JSON.parse(response);              
              $("#expreqno").html(resp.expreq);            
            }          
          });        
        }        else {          
          $("#expreqno").html("<option value=''>No Result Found</option>");        
        }     
         });      
      $("#expreqno").change(function(){        
        var expreqno = $(this).val();        
        if (expreqno != "") {          
          $.ajax({            
            url:"get_exp_req.php",            
            data:{expreqno:expreqno},            
            type:'POST',           
             success:function(response) {              
              var rslt = $.trim(response);              
              document.getElementById("exp_req_amnt").value = rslt;
              document.getElementById("total_exp_charges").value = rslt;
            }          
          });        
        }        else {          
          $("#exp_req_amnt").html("<option value=''>Pick A Valid Project</option>");        
        }      
      });
    });
  </script>
  <script type="text/javascript">
  $(".cashsum").keyup(function(){   
      var totalsum= 0;
    $(".cashsum").each(function() 
    {
      totalsum += +$(this).val();
    });
    $("#total_exp_charges").val(totalsum);
  });
  </script>
  <!-- End of Sub-Project & BMS As Per Project Selection -->
<!-- End of Scripts -->

<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Expense Payment Details</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="expns_for">Expense for</label>
        <select class="form-control expreqno" name="expns_for" id="expns_for">
          <option value="">--- Employee Name ---</option>
          <?php
            $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
            while ($fthemp = mysqli_fetch_object($empqr)) {
              echo "<option value='".$fthemp->id."'>".$fthemp->fullname."</option>";
            }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="exp_for_empcode">Employee Code</label>
        <input type="text" class="form-control expreqno" name="exp_for_empcode" id="exp_for_empcode" placeholder="Unique Employee Code" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="prjct">Project</label>
        <select class="form-control expreqno" name="prjct" id="prjct">
          <option value="">--- Project Name ---</option>
          <?php
            $prjqr = mysqli_query($con, "SELECT * FROM `prj_project` ORDER BY `pname` ASC");
            while ($fthprj = mysqli_fetch_object($prjqr)) {
              echo "<option value='".$fthprj->id."'>".$fthprj->pname."</option>";
            }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="sub_prjct">Sub-Project</label>
        <select class="form-control expreqno" name="sub_prjct" id="sub_prjct">
          <option value="">--- Sub-Project Name ---</option>
        </select>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="bmsnm">Billing Milestone</label>
        <select class="form-control expreqno" name="bmsnm" id="bmsnm">
          <option value="">--- BMS Name ---</option>
        </select>
      </div>
    </div> 
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group"> 
        <label for="bmsnm">Request Number</label> 
        <select class="form-control" name="expreqno" id="expreqno">
          <option value="">--- request no. ---</option> 
        </select>
      </div>  
    </div>  
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">  
      <div class="form-group">     
        <label for="exp_req_amnt">Request Amount</label>
        <input type="text" class="form-control cashsum" name="exp_req_amnt" id="exp_req_amnt" placeholder="Request Amount" readonly>  
      </div>   
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">  
      <div class="form-group">     
        <label for="exp_req_amnt">Other Charges</label>
        <textarea class="form-control" name="othrchrg" id="othrchrg"></textarea>
      </div>   
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">  
      <div class="form-group">     
        <label for="exp_req_amnt">Other Amount</label>
        <input type="text" class="form-control cashsum" name="other_exp_charges" id="other_exp_charges" placeholder="Other Charges">  
      </div>   
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">  
      <div class="form-group">     
        <label for="exp_req_amnt">Total Amount</label>
        <input type="text" class="form-control" name="total_exp_charges" id="total_exp_charges" placeholder="Total Amount">  
      </div>   
    </div>
  </div>
</div>