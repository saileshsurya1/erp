<?php include("../../../config.php"); ?>
<style>
   .field_mandatory {
      color: red;
   }
</style>
<?php
if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
   $editPageId = $_POST['pageType'];
} else {
   $editPageId = '';  // While edit hear in this varible id will get eidt page id
}
?>
<!-- Form Validation -->
<script type="text/javascript">
   $(document).ready(function() {


      $("#subprjid").change(function() {
         var spid = $(this).val();
         if (spid != "") {
            $.ajax({
               url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/get_bms_dtls.php",
               data: {
                  subprjid: spid,
                  joucd: <?php echo $_POST['jo_unqcd']; ?>,
                  jotype: <?php echo $_POST['joborder_type']; ?>,
               },

               type: 'POST',
               success: function(response) {
                  var resp = $.trim(response);
                  $("#bmsid").html(resp);
               }
            });
         } else {
            $("#bmsid").html("<option value=''>-BMS-</option>");
            $("#work_desc").val('');
            $("#bmsValue").val('');
            $("#inprocess_amount").val('');
            $("#amt_paid").val('');
            $("#remain_bal").val('');
         }
      });

      //Get BMS Value As Per BMS Selection 
      $("#bmsid").change(function() {
         var subprj = $("#subprjid").val();
         var blngmsid = $("#bmsid").val();
         var jobodrnum = $("#jobodrnum").val();
         if (subprj != "" && blngmsid != "") {
            $.ajax({
               url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
               data: {
                  action: 'BMSvalueWithDetils',
                  subprjid: subprj,
                  bmsid: blngmsid,
                  jobodrnum: jobodrnum,
                  joucd: '<?php echo $_POST['jo_unqcd']; ?>',
                  pageType: '<?php echo $editPageId; ?>',
               },

               type: 'POST',
               success: function(response) {
                  var resp = $.trim(response);
                  var workval = resp.split("#");
                  $("#work_desc").val(workval[0]);
                  $("#bmsValue").val(workval[1]);
                  $("#inprocess_amount").val(workval[2]);
                  $("#amt_paid").val(workval[3]);
                  $("#remain_bal").val(workval[4]);
                  //   for the Modal View 
                  $("#totalPendingAmount").val(workval[5]);
                  $("#AssignPendingAmount").val(workval[6]);
                  $("#bankingImportPending").val(workval[7]);
               }
            });
         } else {
            $("#work_desc").val('');
            $("#bmsValue").val('');
            $("#inprocess_amount").val('');
            $("#amt_paid").val('');
            $("#remain_bal").val('');
            //$("#avrate_contract_qty").val('');
         }

      });

   });

   function getvendorrequest() {
      var remain_bal = $("#remain_bal").val();
      var req_amt = $("#req_amt").val();
      if (Number(req_amt) > Number(remain_bal)) {
         //   $("#req_amt").val(""); commented by Sreedhar 25-12-2023
         $("#req_amtmsg").html("! Request Amount Should be Less Than Or Equal To Balance fees");
         $("#errorreq_amt").show().delay(6000).fadeOut();
         $('#req_amt').css("border", "1px solid #ec1313");
         $('#req_amt').focus();
         return false;
      }
   }


   function validateNumber() {
      var inputField = document.getElementById("req_amt");
      var value = inputField.value.trim();

      // Check if the value is a valid integer or decimal number
      if (!/^\d*\.?\d+$/.test(value)) {
         inputField.value = ""; // Clear the field if it's not a valid number
      }
   }
</script>
<!-- End of Get BMS Value As Per BMS Selection -->
<!-- End of Payable Amount Calculation -->
<div class="col-lg-12">

   <h6 style="color: #2bc59b;">BMS Details Sub Project Wise :</h6>
   <div class="table-responsive">
      <table class="table table-bordered">
         <thead class="bg-primary">
            <tr>
               <th class="text-center">Sub Project <span class="field_mandatory">*</span></th>
               <th class="text-center">BMS <span class="field_mandatory">*</span></th>
               <th class="text-center">Work Desc (Alias)</th>
               <th class="text-center">BMS Value</th>
               <th class="text-center">Inprocess Amount</th>
               <th class="text-center">Paid</th>
               <th class="text-center">Balance</th>
               <th class="text-center">Request Amount</th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td>
                  <select class="form-control" name="subprjid" id="subprjid">

                     <option value="">-Sub-Project-</option>
                     <?php
                     if (isset($_POST['jonum']) && isset($_POST['jo_unqcd'])) {

                        $jouc = mysqli_real_escape_string($con, $_POST['jo_unqcd']);
                        $Sp_id = mysqli_real_escape_string($con, $_POST['Sp_id']);

                        $spqr = mysqli_query($con, "SELECT a.sub_proj_id,a.uniqcode,b.spname FROM `prj_joborder_req_dtls` a INNER JOIN `prj_subproject` b ON (a.sub_proj_id = b.id) WHERE a.`uniqcode`='$jouc' AND a.sub_proj_id='$Sp_id' GROUP BY a.`sub_proj_id` ");

                        if (mysqli_num_rows($spqr) > 0) {
                           while ($getsp = mysqli_fetch_object($spqr)) {
                              $spid = $getsp->sub_proj_id;
                              $spname = $getsp->spname;
                              echo "<option Value='" . $spid . "'>" . $spname . "</option>";
                           }
                        } else {
                           echo "<option value=''>No Records Found</option>";
                        }
                     }

                     ?>
                  </select>
                  <div class="col-md-12" id="errorsubprjid" style="display:none;" align="center">
                     <strong style="color:red;font-size: 11px;" id="subprjidmsg"></strong>
                  </div>
               </td>
               <td>
                  <select class="form-control" name="bmsid" id="bmsid">
                     <?php
                     if (isset($_POST['prqid'])) {
                        $bmsid = $vsprow->bmsid;
                        $getbms = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE `id`='$bmsid'");
                        $fchbms = mysqli_fetch_object($getbms);
                        echo "<option value='" . $vsprow->bmsid . "'>" . $fchbms->sub_bms . "</option>";
                     }

                     ?>
                     <option value="">-BMS-</option>
                  </select>
                  <div class="col-md-12" id="errorbmsid" style="display:none;" align="center">
                     <strong style="color:red;font-size: 11px;" id="bmsidmsg"></strong>
                  </div>
               </td>
               <td>
                  <input type="text" class="form-control" name="work_desc" id="work_desc" placeholder="Work Description" value="" readonly>
               </td>
               <td>
                  <div class="input-group">
                     <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                     <input type="text" class="form-control" name="bmsValue" id="bmsValue" value="" placeholder="Sub-Project Value" readonly>
                  </div>
               </td>
               <td>
                  <div class="input-group">
                     <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                     <input type="text" class="form-control" name="inprocess_amount" id="inprocess_amount" placeholder="Inprocess Amount" onclick="ImpsDetailsModal('', 'bmsWiseDetails')" data-toggle="modal" data-target="#myModal2" value="" readonly>
                     <input type="hidden" class="form-control" name="totalPendingAmount" id="totalPendingAmount" value="" readonly>
                     <input type="hidden" class="form-control" name="AssignPendingAmount" id="AssignPendingAmount" value="" readonly>
                     <input type="hidden" class="form-control" name="bankingImportPending" id="bankingImportPending" value="" readonly>
                  </div>
               </td>
               <td>
                  <div class="input-group">
                     <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                     <input type="text" class="form-control" name="amt_paid" id="amt_paid" placeholder="Total Amount paid" value="" readonly>
                  </div>
               </td>

               <td>
                  <div class="input-group">
                     <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                     <input type="text" class="form-control" name="remain_bal" id="remain_bal" placeholder="Remaining Balance" value="" readonly>
                  </div>
               </td>
               <?php if ($_POST['joborder_type'] != '2') { ?>
                  <td>
                     <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control" name="req_amt" id="req_amt" value="" placeholder="Request Amount" onblur="getvendorrequest(), validateNumber()" autocomplete="off">
                     </div>
                     <div class="col-md-12" id="errorreq_amt" style="display:none;" align="center">
                        <strong style="color:red;font-size: 11px;" id="req_amtmsg"></strong>
                     </div>
                  </td>
               <?php } else { ?>
                  <td>
                     <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control" name="req_amt" id="req_amt" value="" placeholder="Request Amount" autocomplete="off" onblur="validateNumber()">
                     </div>
                     <div class="col-md-12" id="errorreq_amt" style="display:none;" align="center">
                        <strong style="color:red;font-size: 11px;" id="req_amtmsg"></strong>
                     </div>
                  </td>
               <?php } ?>
            </tr>

         </tbody>
      </table>
   </div>
</div>
<div class="col-lg-12">
   <div class="form-group">
      <label for="reqmsg" style="color: #d78b01;">Message <span class="field_mandatory">*</span></label>
      <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"></textarea>
   </div>
   <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
      <strong style="color:red;font-size: 10px;" id="reqmsgmsg"></strong>
   </div>
</div>
<?php if ($editPageId != '') { ?>

<?php } ?>