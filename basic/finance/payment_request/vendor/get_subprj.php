<?php include("../../../config.php"); ?>
<style>
   .field_mandatory{
   color:red;
   }
</style>
<?php
   if(isset($_POST['prqid'])) // Fetch query 
   
   {
   
     $prqid = $_POST['prqid'];
   
     $fchsubprj = mysqli_query($con,"SELECT x.payreq_id, x.reqmsg, y.* FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y WHERE x.`id`=y.`vndr_req_id` AND x.`payreq_id`='$prqid'");
   
   
   
     $vsprow = mysqli_fetch_object($fchsubprj);
   
   }
   
   ?>
<!-- Form Validation -->
<script type="text/javascript">
   $(document).ready(function(){
   
   	//Form Validation
   
      $("#paysbmt").click(function(){ 
   
        var subprjid = $("#subprjid").val();
   
        var bmsid = $("#bmsid").val();
   
        var req_amt = $("#req_amt").val();
   
        //var rate_contract_qty = $("#rate_contract_qty").val();
   
        var numbers = /^[0-9]+\.?[0-9]*$/;
   
        var reqmsg = $("#reqmsg").val();
   
        if(subprjid =='') {
   
          $("#subprjidmsg").html("! Pick Sub-Project");
   
          $("#errorsubprjid").show().delay(6000).fadeOut();
   
          $('#subprjid').css("border","1px solid #ec1313");
   
          $('#subprjid').focus();
   
          return false;
   
        }else if (bmsid =='') {
   
         	$("#bmsidmsg").html("! Pick The BMS Name");
   
          $("#errorbmsid").show().delay(6000).fadeOut();
   
          $('#bmsid').css("border","1px solid #ec1313");
   
          $('#bmsid').focus();
   
          return false;
   
        }
   
        /*else if (rate_contract_qty =='') {
   
         	$("#rate_contract_qtymsg").html("! Provide accurate quantiy");
   
          $("#errorrate_contract_qty").show().delay(6000).fadeOut();
   
          $('#rate_contract_qty').css("border","1px solid #ec1313");
   
          $('#rate_contract_qty').focus();
   
          return false; 
   
        }*/
   
        else if (req_amt =='' || req_amt == '0.00') {
   
          $("#req_amtmsg").html("! Provide The Request Amount");
   
          $("#errorreq_amt").show().delay(6000).fadeOut();
   
          $('#req_amt').css("border","1px solid #ec1313");
   
          $('#req_amt').focus();
   
          return false;
   
        }else if (reqmsg =='') {
   
          $("#reqmsgmsg").html("! Provide Message");
   
          $("#errorreqmsg").show().delay(6000).fadeOut();
   
          $('#reqmsg').css("border","1px solid #ec1313");
   
          $('#reqmsg').focus();
   
          return false;
   
        }else {
   
        	return true;
   
        }
   
      });
   
      //End of Form Validation
   
      //Get BMS Details As Per Sub-Project Selection 
   
      $("#subprjid").change(function(){
   
        var spid = $(this).val();
   
        if (spid != "") {
   
          $.ajax({
   
            url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/get_bms_dtls.php",
   
            data:{subprjid:spid, joucd:<?php echo $_POST['jo_unqcd']; ?>},
   
            type:'POST',
   
            success:function(response) {
   
              var resp = $.trim(response);
   
              $("#bmsid").html(resp);
   
            }
   
          });
   
        }
   
        else {
   
          $("#bmsid").html("<option value=''>-BMS-</option>");
   
          $("#work_desc").val('');
   
          $("#subprj_val").val('');
   
          $("#inprocess_amount").val('');
   
          $("#amt_paid").val('');
   
          $("#remain_bal").val('');
   
          //$("#rate_contract_qty").val('');
   
        }
   
      });
   
      //Get BMS Value As Per BMS Selection 
   
      $("#bmsid").change(function(){
   
      	var subprj = $("#subprjid").val();
   
        var blngmsid = $("#bmsid").val();
   
        var jobodrnum = $("#jobodrnum").val();
   
        if (subprj != "" && blngmsid != "") {
   
          $.ajax({
   
            url:"<?php echo SITE_URL; ?>/basic/finance/payment_request/vendor/get_bms_val.php",
   
            data:{subprjid:subprj, bmsid:blngmsid,jobodrnum:jobodrnum,joucd:<?php echo $_POST['jo_unqcd']; ?>},
   
            type:'POST',
   
            success:function(response) {
              var resp = $.trim(response);
              var workval = resp.split("#");
              $("#work_desc").val(workval[0]);
   
              $("#subprj_val").val(workval[1]);
   
              $("#inprocess_amount").val(workval[2]);
   
              $("#amt_paid").val(workval[3]);
   
              $("#remain_bal").val(workval[4]);
   
              //$("#avrate_contract_qty").val(workval[4]);
   
            }
   
          });
   
        }
   
        else {
   
          $("#work_desc").val('');
   
          $("#subprj_val").val('');
   
          $("#inprocess_amount").val('');
   
          $("#amt_paid").val('');
   
          $("#remain_bal").val('');
   
          //$("#avrate_contract_qty").val('');
   
        }
   
      });
   
    });
   
   function getvendorrequest(){
   
    	var remain_bal = $("#remain_bal").val();
   
    	var req_amt = $("#req_amt").val();
   
      if(Number(req_amt) > Number(remain_bal)){
   
        $("#req_amt").val("");
   
        $("#req_amtmsg").html("! Request Amount Should be Less Than Or Equal To Balance fees");
   
        $("#errorreq_amt").show().delay(6000).fadeOut();
   
        $('#req_amt').css("border","1px solid #ec1313");
   
        $('#req_amt').focus();
   
        return false;
   
      }
   
    }
   
</script>
<!-- End of Get BMS Value As Per BMS Selection -->
<!-- End of Payable Amount Calculation -->
<div class="col-lg-12">
   <legend>
      <h6><strong style="color: #2bc59b;">Sub Project Details</strong></h6>
   </legend>
   <div class="table-responsive">
      <table class="table table-bordered">
         <thead>
            <tr>
               <th>Sub Project <span class="field_mandatory">*</span></th>
               <th>BMS <span class="field_mandatory">*</span></th>
               <th>Work Desc (Alias)</th>
               <th>Value</th>
               <th>Inprocess Amount</th>
               <th>Paid</th>
               <?php //if($_POST['joborder_type'] == '2'){?>
               <!-- <th>Available Amount</th>
                  <th>Amount</th> -->
               <?php //} ?>
               <th>Balance</th>
               <th>Request Amount</th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td>
                  <select class="form-control" name="subprjid" id="subprjid">
                     <?php 
                        if (isset($_POST['prqid'])) {
                        
                        	$sprjid = $vsprow->subprjid;
                        
                        	$getsp = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$sprjid'");
                        
                        	$fchsp = mysqli_fetch_object($getsp);
                        
                        	echo "<option value='".$vsprow->subprjid."'>".$fchsp->spname."</option>";
                        
                        }
                        
                        ?>
                     <option value="">-Sub-Project-</option>
                     <?php
                        if(isset($_POST['jonum']) && isset($_POST['jo_unqcd'])) {
                        
                        
                        
                        	$jouc = mysqli_real_escape_string($con, $_POST['jo_unqcd']);
                        
                        
                        
                        	$spqr = mysqli_query($con, "SELECT * FROM `prj_joborder_req_dtls` WHERE `uniqcode`='$jouc' GROUP BY `sub_proj_id`");
                        
                        	if (mysqli_num_rows($spqr) > 0) {
                        
                        		while ($getsp = mysqli_fetch_object($spqr)) {
                        
                        			$spid = $getsp->sub_proj_id;
                        
                        			$spnmqr = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$spid'");
                        
                        			$getspnm = mysqli_fetch_object($spnmqr);
                        
                        			echo "<option Value='".$spid."'>".$getspnm->spname."</option>";
                        
                        		}
                        
                        	}
                        
                        	else {
                        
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
                        
                        	echo "<option value='".$vsprow->bmsid."'>".$fchbms->sub_bms."</option>";
                        
                        }
                        
                        ?>
                     <option value="">-BMS-</option>
                  </select>
                  <div class="col-md-12" id="errorbmsid" style="display:none;" align="center">
                     <strong style="color:red;font-size: 11px;" id="bmsidmsg"></strong>
                  </div>
               </td>
               <td>
                  <input type="text" class="form-control" name="work_desc" id="work_desc" placeholder="Work Description" value="<?php if (isset($_POST['prqid'])) { echo $vsprow->work_desc; } ?>" readonly>
               </td>
               <td>
                  <div class="input-group">
                     <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                     <input type="text" class="form-control" name="subprj_val" id="subprj_val" value="<?php if (isset($_POST['prqid'])) { echo $vsprow->subprj_val; } ?>" placeholder="Sub-Project Value" readonly>
                  </div>
               </td>
               <td>
                  <div class="input-group">
                     <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                     <input type="text" class="form-control" name="inprocess_amount" id="inprocess_amount" placeholder="Inprocess Amount" value="" readonly>
                  </div>
               </td>
               <td>
                  <div class="input-group">
                     <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                     <input type="text" class="form-control" name="amt_paid" id="amt_paid" placeholder="Total Amount paid" value="<?php if (isset($_POST['prqid'])) { echo $vsprow->amt_paid; } ?>" readonly>
                  </div>
               </td>
               <?php //if($_POST['joborder_type'] == '2'){ // As per sushant sir instruction 03 nov 2022?>
               <!-- <td>
                  <div class="input-group">
                  
                    <input type="text" class="form-control" name="avrate_contract_qty" id="avrate_contract_qty" value="" readonly>
                  
                  </div>
                  
                  </td>
                  
                  <td>
                  
                  <div class="input-group">
                  
                    <input type="text" class="form-control" name="rate_contract_qty" id="rate_contract_qty" placeholder="Enter Amount" value="" onblur="getrarecontractvalue()" autocomplete="off">
                  
                  </div>
                  
                  <div class="col-md-12" id="errorrate_contract_qty" style="display:none;" align="center">
                  
                     <strong style="color:red;font-size: 10px;" id="rate_contract_qtymsg"></strong>
                  
                  </div>
                  
                  </td> -->
               <?php //} ?>
               <td>
                  <div class="input-group">
                     <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                     <input type="text" class="form-control" name="remain_bal" id="remain_bal" placeholder="Remaining Balance" value="<?php if (isset($_POST['prqid'])) { echo $vsprow->remain_bal; } ?>" readonly>
                  </div>
               </td>
               <?php if($_POST['joborder_type'] != '2'){?>
               <td>
                  <div class="input-group">
                     <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                     <input type="text" class="form-control" name="req_amt" id="req_amt" value="<?php if (isset($_POST['prqid'])) { echo $vsprow->req_amt; } else { echo '0.00'; } ?>" placeholder="Request Amount" onblur="getvendorrequest()" autocomplete="off">
                  </div>
                  <div class="col-md-12" id="errorreq_amt" style="display:none;" align="center">
                     <strong style="color:red;font-size: 11px;" id="req_amtmsg"></strong>
                  </div>
               </td>
               <?php }else{?>
               <td>
                  <div class="input-group">
                     <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                     <input type="text" class="form-control" name="req_amt" id="req_amt" value="<?php if (isset($_POST['prqid'])) { echo $vsprow->req_amt; } else { echo '0.00'; } ?>" placeholder="Request Amount" autocomplete="off">
                  </div>
                  <div class="col-md-12" id="errorreq_amt" style="display:none;" align="center">
                     <strong style="color:red;font-size: 11px;" id="req_amtmsg"></strong>
                  </div>
               </td>
               <?php }?>
            </tr>
            <!-- TDS Deduction can be given by Finance only -->
            <!-- <tr>
               <th colspan="5">TDS Deduction</th>
               
               <td>
               
               	<div class="input-group">
               
                      <input type="number" name="tds_cent" id="tds_cent" class="form-control" onkeyup="payReq()" value="<?php // if (isset($_POST['prqid'])) { echo $vsprow->tds_cent; } else { echo ''; } ?>" placeholder="99.99" autocomplete="off">
               
                      <span class="input-group-addon"><i class="fa fa-percent"></i></span>
               
                    </div>
               
               </td>
               
               <td>
               
               	<div class="input-group">
               
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
               
                    <input type="text" class="form-control" name="tds_val" id="tds_val" value="<?php // if (isset($_POST['prqid'])) { echo $vsprow->tds_val; } else { echo '0.00'; } ?>" placeholder="Total TDS Value" readonly>
               
                  </div>
               
               </td>
               
               </tr>
               
               <tr>
               
               <th colspan="6">Payable Amount</th>
               
               <td>
               
               	<div class="input-group">
               
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
               
                    <input type="text" class="form-control" name="payable_amt" id="payable_amt" value="<?php // if (isset($_POST['prqid'])) { echo $vsprow->payable_amt; } else { echo '0.00'; } ?>" placeholder="Final Payable Amount" readonly>
               
                  </div>
               
               </td>
               
               </tr> -->
         </tbody>
      </table>
   </div>
</div>
<div class="col-lg-12">
   <div class="col-lg-12">
      <div class="form-group">
         <label for="reqmsg" style="color: #d78b01;">Message <span class="field_mandatory">*</span></label>
         <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"><?php if (isset($_POST['prqid'])) { echo $vsprow->reqmsg; } ?></textarea>
      </div>
      <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
         <strong style="color:red;font-size: 10px;" id="reqmsgmsg"></strong>
      </div>
   </div>
</div>