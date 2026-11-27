<?php 
  include("../../config.php"); 
  require_once('../../config.php'); 
  include("payment_ajax.php");
  $type = $_GET['type'];
  ?>
  <!-- script and css for search select box -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<script>
    $(document).ready(function () {
      $('#trnsprtnm, #prjid,#dbtr_typ,#splrnm,#vendornm,#orgnstn,#statenm,#othrhead,#org_id').selectize({
        sortField: 'text'
      });
    });
</script>
<style>
.field_mandatory{
  color:red;
}
  </style>
<!-- end -->
<!-- Start of Scripts Form Validation-->
<script type="text/javascript">
    $(document).ready(function(){
      $("#paysbmt").click(function(){
        <?php if($type == 'Vendor'){?>
        var vendornm = $("#vendornm").val();
        var prjnm = $("#prjnm").val();
        var jobodrnum = $("#jobodrnum").val();
        var subprjid = $("#subprjid").val();
        var bmsid = $("#bmsid").val();
        var reqmsg = $("#reqmsg").val();
        <?php }else if($type == 'charity'){?>
        var org_id = $("#org_id").val();
        <?php }else if($type == 'Supplier'){ ?>
        var splrnm = $("#splrnm").val();
        var prjctnm = $("#prjctnm").val();
        var po_num = $("#po_num").val();
        var reqmsg = $("#reqmsg").val();
        <?php } ?>
        var numbers = /^[0-9]+\.?[0-9]*$/;
        <?php if($type == 'Vendor'){?>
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
        }else if (subprjid =='') {
          $("#subprjidmsg").html("! Pick A Sub Project");
          $("#errorsubprjid").show().delay(6000).fadeOut();
          $('#subprjid').css("border","1px solid #ec1313");
          $('#subprjid').focus();
          return false;
        }else if (bmsid =='') {
          $("#bmsidmsg").html("! Pick A BMS");
          $("#errorbmsid").show().delay(6000).fadeOut();
          $('#bmsid').css("border","1px solid #ec1313");
          $('#bmsid').focus();
          return false;
        }else if (reqmsg =='') {
          $("#req_vendormsg").html("! Message Requerd");
          $("#errorreq_msg").show().delay(6000).fadeOut();
          $('#reqmsg').css("border","1px solid #ec1313");
          $('#reqmsg').focus();
          return false;
        }
        <?php }else if($type == 'charity'){ ?>
          if(org_id =='') {
          $("#org_idmsg").html("! Pick The Organisation Name");
          $("#errororg_id").show().delay(6000).fadeOut();
          $('#org_id').css("border","1px solid #ec1313");
          $('#org_id').focus();
          return false;
        }
          <?php }else if($type == 'Supplier'){ ?>
          
            if(splrnm =='') {
          $("#splrnmmsg").html("! Please Select The Supplier Name");
          $("#errorsplrnm").show().delay(6000).fadeOut();
          $('#splrnm').css("border","1px solid #ec1313");
          $('#splrnm').focus();
          return false;
        }else if (prjctnm =='') {
          $("#prjctnmmsg").html("! Please Select Project Name");
          $("#errorprjctnm").show().delay(6000).fadeOut();
          $('#prjctnm').css("border","1px solid #ec1313");
          $('#prjctnm').focus();
          return false;
        }else if (po_num =='') {
          $("#po_nummsg").html("! Please Select Project Name");
          $("#errorpo_num").show().delay(6000).fadeOut();
          $('#po_num').css("border","1px solid #ec1313");
          $('#po_num').focus();
          return false;
        }
          <?php } ?>
        else {
          return true;
        }
      });
    });
  </script>
  <!-- End of Form Validation -->
  <?php
// Vendor start
  if($type == 'Vendor'){

  if(isset($_GET['prid'])) // Fetch query 
  {
    $prid = $_GET['prid'];
    $fthvndr = mysqli_query($con,"SELECT * FROM `fin_payment_request_vendor` WHERE `payreq_id`='$prid'");
    $vrow = mysqli_fetch_object($fthvndr);
  }
?>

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
          <label for="vendornm">Vendor Name <span class="field_mandatory">*</span></label>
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
          <label for="prjnm">Project Name <span class="field_mandatory">*</span></label>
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
            <label for="jobodrnum">Job Order Number <span class="field_mandatory">*</span></label>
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

<!--                                                           Vendor End                                                                               -->
           <?php }else if($type == 'charity'){ ?> 

 <!--                                                         Charity Start                                                                              -->

            <div class="row" style="margin-top: 20px;">

<center>

  <h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Charity Payment Details</h4>

</center>

<div class="col-lg-12">

  <div class="col-lg-4">

    <div class="form-group">

      <label for="org_id">Name of Person/Organization<span style="color:red">*</span></label>

      <select name="org_id[]" class="form-control rentdetails" id="org_id">

        <?php if (isset($_GET['prid'])) {

          echo "<option value='" . $srow->org_id . "'>" . $srow->organisation . "</option>";



        }
        if (!isset($_GET['prid'])) { ?>

          <option value="">--Select--</option>

          <?php $orgn = mysqli_query($con, "SELECT p.*
                      FROM   prj_creditor p, fin_charity_details od
                      WHERE p.group_subtype='109' AND p.cred_status = '1' AND p.id = od.creditor_id AND od.status = 1 AND od.charity_type = 1 AND NOT EXISTS (SELECT * FROM fin_payment_request_charity ch WHERE od.creditor_id = ch.org_id);");

          while ($roworg = mysqli_fetch_object($orgn)) {

            echo "<option value='" . $roworg->id . "'>" . $roworg->companynm . "</option>";

          }
        } ?>

      </select>

      <div class="col-md-12" id="errororg_id" style="display:none;" align="center">

        <strong style="color:red;font-size: 14px;" id="org_idmsg"></strong>

      </div>

    </div>

  </div>

  <div class="col-lg-4">

    <label for="year">Select Date<span style="color:red">*</span></label>



    <input type="date" class="form-control rentdetails" name="year" id="year" disabled="">

    </select>

    <div class="col-md-12" id="erroryear" style="display:none;" align="center">

      <strong style="color:red;font-size: 14px;" id="yearmsg"></strong>

    </div>

  </div>




  <div class="col-md-12" id="errorrent_bind" style="display:none;" align="center">

  <strong style="color:red;font-size: 14px;" id="rent_bindmsg"></strong>

  </div>

  </br></br>

  <div class="col-lg-12" id="rent_bind"></div>

</div>
                                                         <!--Charity End-->


            <?php }else if($type == 'Supplier'){?>
                                                         <!--start Supplier-->

<!-- Supplier Form -->
<div class="row mt-2">
   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
       <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Supplier Payment Details</h4>
    </div>

<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
			<div class="form-group">
        <label for="splrnm">Supplier Name <span class="field_mandatory">*</span></label>
        <select class="form-control" name="splrnm" id="splrnm">
          <?php
            if (isset($_GET['prid'])) {
              $splid = $srow->splrnm;
              $gtsplm = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id`='$splid' ORDER BY `supplier_name` ASC");
              $fthsplm = mysqli_fetch_object($gtsplm);

              echo "<option value='".$fthsplm->id."'>".$fthsplm->supplier_name."</option>";
            }
          ?>
        	<option value="">--- Supplier Name ---</option>
        	<?php
        		$splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' ORDER BY `supplier_name` ASC");
        		while ($fthsplr = mysqli_fetch_object($splrqr)) {
        			echo "<option value='".$fthsplr->id."'>".$fthsplr->supplier_name."</option>";
        		}
        	?>
        </select>
      </div>
      <div class="col-md-12" id="errorsplrnm" style="display:none;" align="center">
          <strong style="color:red;font-size: 10px;" id="splrnmmsg"></strong>
      </div>
		</div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="dcbal">Debit/Credit Balance</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="dcbal" id="dcbal" value="<?php if(isset($_GET['prid'])) { echo $srow->dcbal; } ?>" placeholder="" autocomplete="off" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="crlim">Credit Limit</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="crlim" id="crlim" value="<?php if(isset($_GET['prid'])) { echo $srow->crlim; } ?>" placeholder="" autocomplete="off" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="prjctnm">Project Name <span class="field_mandatory">*</span></label>
        <select class="form-control" name="prjctnm" id="prjctnm">
        <?php
          if (isset($_GET['prid'])) {
            $prjid = $srow->prjctnm;
            $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjid'");
            $fthpnm = mysqli_fetch_object($gtpnm);

            echo "<option value='".$srow->prjctnm."'>".$fthpnm->pname."</option>";
          }
        ?>
          <option value="">--- Select Project ---</option>
        </select>
      </div>
      <div class="col-md-12" id="errorprjctnm" style="display:none;" align="center">
          <strong style="color:red;font-size: 10px;" id="prjctnmmsg"></strong>
      </div>
    </div>
    <div id="getdetails" class="getdetails"></div>
 </div>
 <div class="clearfix"></div>
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="po_num">PO Number <span class="field_mandatory">*</span></label>
        <select class="form-control" name="po_num" id="po_num">
        <?php 
          if (isset($_GET['prid'])) {
            echo "<option value='".$srow->po_num."'>".$srow->po_num."</option>";
          }
        ?>
          <option value="">--- Purchase Order ---</option>
        </select>
      </div>
      <div class="col-md-12" id="errorpo_num" style="display:none;" align="center">
          <strong style="color:red;font-size: 10px;" id="po_nummsg"></strong>
      </div>
    </div>
    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="podt">PO Date</label>
        <input type="text" name="podt" id="podt" class="form-control" value="<?php if(isset($_GET['prid'])) { echo $srow->podt; } ?>" placeholder="yyyy-mm-dd" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="poamt">PO Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="poamt" id="poamt" value="<?php if(isset($_GET['prid'])) { echo $srow->poamt; } ?>" placeholder="" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="trnsprtamt">Transportation Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="trnsprtamt" id="trnsprtamt" value="<?php if(isset($_GET['prid'])) { echo $srow->trnsprtamt; } ?>" placeholder="" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="inspcamt">Inspection Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="inspcamt" id="inspcamt" value="<?php if(isset($_GET['prid'])) { echo $srow->inspcamt; } ?>" placeholder="" readonly>
        </div>
      </div>
    </div>
    <div class="clearfix"></div>
    <div class="col-lg-12" id="prDtls"></div>
	</div>
</div>
<!-- End of Supplier Form -->
              <?php } ?>
         