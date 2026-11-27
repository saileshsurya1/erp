<?php 
  include("../config.php"); 
  if(isset($_GET['prid'])) // Fetch query 
  {
    $prid = $_GET['prid'];
    $fthvndr = mysqli_query($con,"SELECT * FROM `fin_payment_request_vendor` WHERE `payreq_id`='$prid'");
    $vrow = mysqli_fetch_object($fthvndr);
  }
?>
<?php include("payment_includes/validationfunction.php"); ?>
<!-- Start of Scripts Form Validation-->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#paysbmt").click(function(){ 
        var vendornm = $("#vendornm").val();
        var prjnm = $("#prjnm").val();
        var jobodrnum = $("#jobodrnum").val();
        // Checking for Blank Fields.
        var numbers = /^[0-9]+\.?[0-9]*$/;
        if(vendornm =='') {
          $("#vendornmmsg").html("! Pick The Vendor Name");
          $("#errorvendornm").show().delay(6000).fadeOut();
          $('#vendornm').css("border","1px solid #ec1313");
          $('#vendornm').focus();
          return false;
        }else if (prjnm =='') {
          $("#prjnmmsg").html("! Pick A Project Name");
          $("#errorprjnm").show().delay(6000).fadeOut();
          $('#prjnm').css("border","1px solid #ec1313");
          $('#prjnm').focus();
          return false;
        }else if (jobodrnum =='') {
          $("#jobodrnummsg").html("! Pick A Job Order Number");
          $("#errorjobodrnum").show().delay(6000).fadeOut();
          $('#jobodrnum').css("border","1px solid #ec1313");
          $('#jobodrnum').focus();
          return false;
        }else {
          return true;
        }
      });
    });
  </script>
  <!-- End of Form Validation -->
<?php if(isset($_GET['prid'])) { ?>
  <script>
    $(document).ready(function(){
      showSbPrj();
    });
  </script>
<?php } ?>
  <!-- End of Get JO Value As Per JO Selection -->

<!-- End of Scripts -->

<div class="row mt-2">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Vendor Payment Details</h4>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="vendornm">Vendor Name</label>
          <select class="form-control" name="vendornm" id="vendornm" onchange="creditdebitfunction($(this).val(),'Vendor')";>
            <?php
              if (isset($_GET['prid'])) {
                $vndrid = $vrow->vendornm;
                $gtvnm = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `id`='$vndrid'");
                $fthvnm = mysqli_fetch_object($gtvnm);

                echo "<option value='".$vrow->vendornm."'>".$fthvnm->vendor_name."</option>";
              }
            ?>
            <option value="">--- Select Vendor Name ---</option>
            <?php
              $vndrqr = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `status`='1' ORDER BY `vendor_name` asc");
              while ($fthvndr = mysqli_fetch_object($vndrqr)) {
                echo "<option value='".$fthvndr->id."'>".$fthvndr->vendor_name."</option>";
              }
            ?>
          </select>
          <div class="col-md-12" id="errorvendornm" style="display:none;" align="center">
            <strong style="color:red;font-size: 10px;" id="vendornmmsg"></strong>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="crlimit">Credit Limit</label>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" name="crlimit" id="crlimit" class="form-control" placeholder="9999.99" value="<?php if (isset($_GET['prid'])) { echo $vrow->crlimit; } ?>" readonly>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="dtcrbal">Debit/Credit Balance</label>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <!-- <input type="text" name="dtcrbal" id="dtcrbal" class="form-control" placeholder="9999.99" value="<?php //if (isset($_GET['prid'])) { echo $vrow->dtcrbal; } ?>" readonly> -->
            <input type="text" name="dt_cr_bal" id="dt_cr_bal" class="form-control" placeholder="9999.99" value="<?php if (isset($_GET['prid'])) { echo $vrow->dtcrbal; } ?>" readonly onclick="showsupplierdetails('Vendor')">
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="prjnm">Project Name</label>
          <select class="form-control" name="prjnm" id="prjnm">
              <?php
                if (isset($_GET['prid'])) {
                  $prjid = $vrow->prjnm;
                  $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjid'");
                  $fthpnm = mysqli_fetch_object($gtpnm);

                  echo "<option value='".$vrow->prjnm."'>".$fthpnm->pname."</option>";
                }
              ?>
              <option value="">--- Select Project ---</option>
          </select>
          <div class="col-md-12" id="errorprjnm" style="display:none;" align="center">
              <strong style="color:red;font-size: 10px;" id="prjnmmsg"></strong>
          </div>
        </div>
      </div>
      <div id="getdetails" class="getdetails"></div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="jobodrnum">Job Order Number</label>
            <select class="form-control" name="jobodrnum" id="jobodrnum">
            <?php
              if (isset($_GET['prid'])) {
                echo "<option value='".$vrow->jobodrnum."'>".$vrow->jobodrnum."</option>";
              }
            ?>
              <option value="">--- Select Job Order ---</option>
            </select>
            <div class="col-md-12" id="errorjobodrnum" style="display:none;" align="center">
                <strong style="color:red;font-size: 10px;" id="jobodrnummsg"></strong>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="jobodrval">Job Order Value</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
              <input type="text" class="form-control" name="jobodrval" id="jobodrval" value="<?php if (isset($_GET['prid'])) { echo $vrow->jobodrval; } ?>" placeholder="Job Order Amount" readonly>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="workval">Work Value</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
              <input type="text" name="workval" id="workval" class="form-control" placeholder="9999.99" value="<?php if (isset($_GET['prid'])) { echo $vrow->workval; } ?>" readonly>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="invcval">Invoice Value</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
              <input type="text" name="invcval" id="invcval" class="form-control" placeholder="9999.99" value="<?php if (isset($_GET['prid'])) { echo $vrow->invcval; } ?>" readonly>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="paidamt">Amount Paid</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
              <input type="text" name="paidamt" id="paidamt" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $vrow->paidamt; } ?>" placeholder="9999.99" readonly>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="amtpend">Amount Pending</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
              <input type="text" name="amtpend" id="amtpend" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $vrow->amtpend; } ?>" placeholder="9999.99" readonly>
            </div>
          </div>
        </div>
        <div id="showSubPrj"></div>
      </div>
</div>
<!-- modal type -->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Vendor Details</h4>
        </div>
        <div class="modal-body" style="padding-top:0px;">
            <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
                <div class="panel-body" id="showledgerstmtdiv">
                    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                       <thead>
                          <tr class="warning">
                             <td colspan="4">
                                <strong>Vendor Name : </strong><span id="requester_name"><span><br>
                                <strong>Organisation : </strong>ALL             
                             </td>
                             <td colspan="3">
                                <strong>Opening Balance : </strong>₹<span id="opening_balance"><span>             
                             </td>
                          </tr>
                          <tr class="info">
                             <th style="text-align: left;">S/N</th>
                             <th style="text-align: left;">Created Date</th>
                             <th style="text-align:left;">Invoice No</th>
                             <th style="text-align: left;">Organisation</th>
                             <th style="text-align: left;">Dr.</th>
                             <th style="text-align: left;">Cr.</th>
                          </tr>
                       </thead>
                       <tbody id="tabledetails">
                       </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
</div>