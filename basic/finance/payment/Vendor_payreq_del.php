<?php
include("../../config.php");
require_once('../../config.php');
include("payment_ajax.php");
$type = $_GET['type'];
?>
<script src="<?php echo SITE_URL; ?>/basic/finance/js/finance_payment.js"></script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<style>
   .field_mandatory {
      color: red;
   }
</style>
<script type="text/javascript">
   $(document).ready(function() {
      $("#paysbmt").click(function() {
         var vendornm = $("#vendornm").val();
         var prjnm = $("#prjnm").val();
         var jobodrnum = $("#jobodrnum").val();
         var subprjid = $("#subprjid").val();
         var bmsid = $("#bmsid").val();
         var reqmsg = $("#reqmsg").val();
         var numbers = /^[0-9]+\.?[0-9]*$/;
         var reqamnt = $("#req_amt").val();

         var jobal = $("#amtpend").val();
         var vendbal = $("#balance_vend").val();
         if (vendornm == '') {
            $("#vendornmmsg").html("! Pick The Vendor Name");
            $("#errorvendornm").show().delay(6000).fadeOut();
            $('#vendornm').delay(1000).css("border", "1px solid #ec1313");
            $('#vendornm').focus();
            return false;
         } else if (prjnm == '') {
            $("#prjnmmsg").html("! Pick A Project Name");
            $("#errorprjnm").show().delay(6000).fadeOut();
            $('#prjnm').css("border", "1px solid #ec1313");
            $('#prjnm').focus();
            return false;
         } else if (jobodrnum == '') {
            $("#jobodrnummsg").html("! Pick A Job Order Number");
            $("#errorjobodrnum").show().delay(6000).fadeOut();
            $('#jobodrnum').css("border", "1px solid #ec1313");
            $('#jobodrnum').focus();
            return false;
         } else if (subprjid == '') {
            $("#subprjidmsg").html("! Pick A Sub Project");
            $("#errorsubprjid").show().delay(6000).fadeOut();
            $('#subprjid').css("border", "1px solid #ec1313");
            $('#subprjid').focus();
            return false;
         } else if (bmsid == '') {
            $("#bmsidmsg").html("! Pick A BMS");
            $("#errorbmsid").show().delay(6000).fadeOut();
            $('#bmsid').css("border", "1px solid #ec1313");
            $('#bmsid').focus();
            return false;
         } else if (reqmsg == '') {
            $("#req_vendormsg").html("! Message Requerd");
            $("#errorreq_msg").show().delay(6000).fadeOut();
            $('#reqmsg').delay(2000).css("border", "1px solid #ec1313");
            $('#reqmsg').focus();
            return false;
         } else {
            reqamnt= parseFloat(reqamnt);
            jobal= parseFloat(jobal);
            vendbal= parseFloat(vendbal);
            console.log(typeof(reqamnt));
            console.log(typeof(jobal));
            console.log(typeof(vendbal));
            // return false;
            if (reqamnt <= jobal) {
               if (reqamnt <= vendbal) {
                  return true;
               } else {
                 
                  $("#req_amtmsg").html("! Request amount is Greater than Vendor Balance");
                  $("#errorreq_amt").show().delay(6000).fadeOut();
                  return false;
               }
            } else {
               $("#req_amtmsg").html("! Request amount is Greater than Job Order Balance");
               $("#errorreq_amt").show().delay(6000).fadeOut();
               return false;
            }

         }
      });
   });
</script>
<script>
   $(document).ready(function() {
      $('.select2').select2();
   });
</script>
<?php
if ($type == 'Vendor') {
   if (isset($_GET['prid'])) // Fetch query 
   {
      $prid = $_GET['prid'];
      $fthvndr = mysqli_query($con, "SELECT * FROM `fin_payment_request_vendor` WHERE `payreq_id`='$prid'");
      $vrow = mysqli_fetch_object($fthvndr);
   }
   if (isset($_GET['prid'])) { ?>
      <script>
         $(document).ready(function() {
            showSbPrj();
         });
      </script>
   <?php } ?>
   <div class="row mt-2">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Vendor Payment Details</h4>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="vendornm">Vendor Name <span class="field_mandatory">*</span></label>
               <select class="form-control select2" name="vendornm" id="vendornm" >
                  <?php
                  if (isset($_GET['prid'])) {
                     $vndrid = $vrow->vendornm;
                     $gtvnm = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `id`='$vndrid'");
                     $fthvnm = mysqli_fetch_object($gtvnm);

                     echo "<option value='" . $vrow->vendornm . "'>" . $fthvnm->vendor_name . "</option>";
                  }
                  ?>
                  <option value="">--- Select Vendor Name ---</option>
                  <?php
                  $vndrqr = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `status`='1' ORDER BY `vendor_name` asc");
                  while ($fthvndr = mysqli_fetch_object($vndrqr)) {
                     echo "<option value='" . $fthvndr->id . "'>" . $fthvndr->vendor_name . "</option>";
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
               <label for="crlimit"> Vendor Credit Limit</label>  
               <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="crlimit" id="crlimit" class="form-control" onclick="detialSripopup(1, 'crlimit')" placeholder="Vendor Credit limit" value="<?php if (isset($_GET['prid'])) {echo $vrow->crlimit; } ?>" data-toggle="modal" data-target="#myModal2" readonly>
                  <input type="hidden" name="crlimitV" id="crlimitV" value="<?php if (isset($_GET['prid'])) {echo $vrow->crlimit; } ?>">
               </div>
            </div>
         </div>
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="dtcrbal">Debit/Credit Balance</label>
               <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <!-- <input type="text" name="dt_cr_bal" id="dt_cr_bal" class="form-control" data-toggle="modal" data-target="#myModal" placeholder="0.00" value="<?php if (isset($_GET['prid'])) {echo $vrow->dtcrbal;} ?>" readonly onclick="showvendorledger()"> -->
                  <input type="text" name="dt_cr_bal" id="dt_cr_bal" class="form-control"  placeholder="0.00" value="<?php if (isset($_GET['prid'])) {echo $vrow->dtcrbal;} ?>" readonly >
                  <input type="hidden" name="dtcrbal" id="vdt_cr_bal" value="">
               </div>
            </div>
         </div>
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="totvendorpaid">Inprocess Amount (Vendor) </label>
               <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" class="form-control" name="totIn-processVend" id="totInprocessVend" onclick="ImpsDetailsModal('', 'vendorWiseDetails')" data-toggle="modal" data-target="#myModal2" placeholder="0.00" readonly>
                  <input type="hidden" class="form-control" name="pendingtoApprove" id="pendingtoApprove" placeholder="Raised  but not approved" readonly>
                  <input type="hidden" class="form-control" name="pendingtoAsign" id="pendingtoAsign" placeholder="apprv but not paied" readonly>
                  <input type="hidden" name="bankimport" id="bankimport" value="">
                  <input type="hidden" name="AdjPending" id="AdjPending" value="">
                  <input type="hidden" name="JrnlExpPending" id="JrnlExpPending" value=""> 
               </div>
            </div>
         </div>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="totvendorpaid">Balance (Vendor) </label>
               <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="hidden" class="form-control" name="balance_vend" id="balance_vend" placeholder="0.00" readonly>
                  <input type="text" class="form-control" name="balance_vend_Sw" id="balance_vend_Sw" placeholder="0.00" readonly>
               </div>
               <div class="col-md-12" id="errorvendbal" style="display:none;" align="center">
                  <strong style="color:red;font-size: 10px;" id="vendbalmmsg"></strong>
               </div>
            </div>
         </div>
         <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12" style="padding-top: 27px;">
               <label for="note" style="color:red"> ** Note :</label>
               <label for=""> Vendor Balance = </label> <label style="color:darkred"> ( </label>  <label style="color: #1cbb0e;"> ( </label> Vendor_Credit_Limit <label style="color:red"> + </label> Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Vendor_inprocess_Amount <label style="color: #1cbb0e;"> ) </label>  <label style="color:darkred"> ) </label>
         </div>
      </div>
      <div id="getdetails" class="getdetails"></div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="prjnm">Project Name <span class="field_mandatory">*</span></label>
               <select class="form-control select2" name="prjnm" id="prjnm">
                  <?php
                  if (isset($_GET['prid'])) {
                     $prjid = $vrow->prjnm;
                     $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjid'");
                     $fthpnm = mysqli_fetch_object($gtpnm);

                     echo "<option value='" . $vrow->prjnm . "'>" . $fthpnm->pname . "</option>";
                  }
                  ?>
                  <option value="">--- Select Project ---</option>
               </select>
               <div class="col-md-12" id="errorprjnm" style="display:none;" align="center">
                  <strong style="color:red;font-size: 10px;" id="prjnmmsg"></strong>
               </div>
            </div>
         </div>
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="jobodrnum">Job Order Number <span class="field_mandatory">*</span></label>
               <select class="form-control select2" name="jobodrnum" id="jobodrnum" onchange="gtinamnt()"> <!--Sreedhar update for Workupdate venodr / 8-11-2023 --->
                  <?php
                  if (isset($_GET['prid'])) {
                     echo "<option value='" . $vrow->jobodrnum . "'>" . $vrow->jobodrnum . "</option>";
                  }
                  ?>
                  <option value="">--- Select Job Order ---</option>
               </select>
               <div class="col-md-12" id="errorjobodrnum" style="display:none;" align="center">
                  <strong style="color:red;font-size: 10px;" id="jobodrnummsg"></strong>
               </div>
            </div>
         </div>
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12"><!-- Sreedhar added this one new part as per requirent modification -->
            <div class="form-group">
               <label for="jobCrlimit">Job Order Credit Limit :</label>
               <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" class="form-control" name="jobCrlimit" id="jobCrlimit" onclick="detialSripopup(2, 'jobCrlimit')" value="<?php if (isset($_GET['prid'])) {echo $vrow->job_crlimit; } ?>" placeholder="Job Order Amount" data-toggle="modal" data-target="#myModal2" readonly>
               </div>
            </div>
         </div>
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="jobodrval">Job Order Value</label>
               <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <!-- <input type="text" class="form-control" name="jobodrval" id="jobodrval" onclick="detialSripopup('', 'jobodervalue')" data-toggle="modal" data-target="#myModal2" value="<?php if (isset($_GET['prid'])) {echo $vrow->jobodrval;} ?>" placeholder="Job Order Amount" readonly> -->
                  <input type="text" class="form-control" name="jobodrval" id="jobodrval"   value="<?php if (isset($_GET['prid'])) {echo $vrow->jobodrval;} ?>" placeholder="Job Order Amount" readonly>
                  <input type="hidden" name="jocrlimid" id="jocrlimid">
               </div>
            </div>
         </div>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="workval">Work Value</label>
               <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="workval" id="workval" class="form-control" placeholder="0.00" value="<?php if (isset($_GET['prid'])) {echo $vrow->workval;} ?>" readonly>
               </div>
            </div>
         </div>
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="invcval">Invoice Value</label>
               <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="invcval" id="invcval" class="form-control" placeholder="Invoice Value" onclick="detialSripopup(2, 'invcval')" value="<?php if (isset($_GET['prid'])) { echo $vrow->invcval; } ?>" data-toggle="modal" data-target="#myModal2" readonly>
               </div>
            </div>
         </div>
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="prosAmnt">Inprocess Amount (Job Order)</label>
               <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="prosAmnt" id="prosAmnt" class="form-control" placeholder="Payment Processed" onclick="ImpsDetailsModal('', 'JoWiseDetailsView')" value="" data-toggle="modal" data-target="#myModal2" placeholder="0.00" readonly>
                  <input type="hidden" name="bnkingImpPending" id="bnkingImpPending">
                  <input type="hidden" name="JoWisPayrqPen" id="JoWisPayrqPen">
                  <input type="hidden" name="JoWisPayAssignPen" id="JoWisPayAssignPen">
               </div>
            </div>
         </div>
         <?php include("popupfordetilsview.php"); // new code by Sreedhar start form hear for work update realted work 9-11-23 
         ?>
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="paidamt">Paid amount against(Job Order)</label>
               <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="paidamt" id="paidamt" class="form-control" value="<?php if (isset($_GET['prid'])) {
                                                                                                echo $vrow->paidamt;
                                                                                             } ?>" placeholder="0.00" readonly>
               </div>
            </div>
         </div>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="amtpend">Balance (Job Order)</label>
               <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="amtpend_Sw" id="amtpend_Sw" class="form-control" value="<?php if (isset($_GET['prid'])) { echo $vrow->amtpend; } ?>" placeholder="0.00" readonly>
                  <input type="hidden" name="amtpend" id="amtpend">
               </div>
               <div class="col-md-12" id="errorjobl" style="display:none;" align="center">
                  <strong style="color:red;font-size: 10px;" id="jobalnmmsg"></strong>
               </div>
            </div>
         </div>
         <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12" style="padding-top: 27px;">
               <label for="note" style="color:red"> ** Note :</label>
               <label for=""> Job Order Balance = </label> <label style="color:darkred"> ( </label>  <label style="color: #1cbb0e;"> ( </label> JO_Credit_Limit <label style="color:red"> + </label> Invoice_Value <label style="color: #1cbb0e;"> ) </label>  <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> JO_Inprocess_Amount <label style="color:red"> + </label> JO_Paid_Amount  <label style="color: #1cbb0e;"> ) </label>  <label style="color:darkred"> ) </label> 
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
      <?php } ?>

      <?php if(isset($_GET['prid'])){ ?><script>$(document).ready(function(){  vndnmchangfun(); gtinamnt();});</script>"; <?php } ?>
      