<?php 
require_once('../auth.php');
require_once('../config.php'); 
require_once('function.php'); 

$uniqidz = $_GET['uniqidz'];
$trsm = $_GET['trsm'];
$tprsm = $_GET['tprsm'];
$trspamntm = $_GET['trspamntm'];
?>		
<script>
	$(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".aptbl"); //Fields wrapper
    var add_button      = $(".addrem"); //Add button ID
   	
	
	//var dataId = $(this).attr("data-id");
	
	var vendnm = $("#vendnm").val();

	
    var k = 1; //initlal text box count
    var x = 1; //initlal text box count
    var y = 1; //initlal text box count
 
    $(add_button).click(function(e){ //on add input button click
	//$('#loadsub').load('get_subproj.php?vendnm='+vndr+'&jrqid='+vvvs+'&prid='+pr_id).fadeIn('fast');
        e.preventDefault();
		
		var jobordr = $("#jobordr").val();
        if(k < max_fields){ //max input box allowed
  
      
		$(wrapper).append('<tr id="demo"><td><div class="loadsub'+x+'"><select name="subproj[]" id="subproj" class="form-control" onchange="getbm(this.value,'+x+')"><option value="">---Select---</option></select></div></td><td><div class="loadbm'+y+'"><input type="text" name="bmv[]" id="bmv" class="form-control"></div></td><td><div class="loadwork'+y+'"><input type="text" name="wnm[]" id="wnm" class="form-control"></div></td><td> <input type="text" name="qty[]" id="qty" class="form-control" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></td><td> <input type="text" name="rt[]" id="rt" class="form-control" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></td><td> <input type="text" name="amnt[]" id="amnt" class="form-control"></td> <td><select name="igst[]" id="igst" class="form-control" <?php echo $csgt; ?> onchange="getgValues()"> <option value="">Select</option> <?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)) { $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; $intstrate = (int)($intstrate); ?> <option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option> <?php } ?> </select> </td><input type="hidden" name="igstamnt[]" id="igstamnt" <?php echo $csgt; ?> class="form-control"><td> <select name="cgst[]" id="cgst" class="form-control" <?php echo $igt; ?> onchange="getgValues()"> <option value="">Select</option> <?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)) { $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; ?> <option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option> <?php } ?> 	</select> </td> <input type="hidden" name="cgstamnt[]" id="cgstamnt" <?php echo $igt; ?> class="form-control"> <td> <select name="sgst[]" id="sgst" class="form-control" <?php echo $igt; ?> onchange="getgValues()"> <option value="">Select</option> <?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)) { $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; ?> <option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option> <?php } ?> </select> </td> <input type="hidden" name="sgstamnt[]" id="sgstamnt" <?php echo $igt; ?> class="form-control"><td><input type="text" name="gstamnt[]" id="gstamnt" class="form-control" style="pointer-events:none;" readonly></td> <td><input type="text" name="totalamnt[]" id="totalamnt" class="form-control" readonly></td><td><button class="btn btn-xs btn-danger remove_field" style="margin-top: 5px;">X</button></td></tr>');
		    

		getSubProj(jobordr,x);
		
		   //getbm(sbpjvl,x);
		
		
            x++; //text box increment
            y++; //text box increment
            k++; //text box increment
			
		
		
        
		  
		}
else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}
	
    });
	
	    $(wrapper).on("click",".remove_field", function(e){ 
        e.preventDefault(); 
		//$(this).parent().remove(); 
		$(this).closest('tr').remove();
		k--;
		x--; //text box increment
            y--; //text box increment
      });
	  

});
	
</script>


			<div class="col-lg-12" style="padding:0px 20px;">
							<div class="table-responsive">
							<table width="100%" class="table table-bordered aptbl" border="1">
							<tr>
							<th width="8%">Sub Proj</th>
							<th width="8%">B.M.</th>
							<th width="8%">W.Name</th>
							<th width="7%">Qty</th>
							<th width="7%">Rate</th>
							<th width="7%">Amount</th>
							<th width="10%">IGST</th>						
							<th width="7%">CGST</th>							
							<th width="7%">SGST</th>
							<th width="7%">GST Amount</th>
							<th width="10%">Total</th>
							<!-- <th width="3%">Action</th> -->
							</tr>
							
							<?php
						    $amntt = 0;
						    $totalamnts = 0;
						    $gsttot = 0;
							$sq = mysqli_query($con,"select * from fin_voucher_details where voucher_uniqid='$uniqidz'") or die(mysqli_error($con));
							$totcnt = mysqli_num_rows($sq);

							for ($i=0; $i<$totcnt; $i++) {
							$fet = mysqli_fetch_object($sq);
							
							$subproj = $fet->subproj;
							$bm = $fet->bm;
							$wnm = $fet->wnm;
							$qty = $fet->qty;
							$rt = $fet->rt;
							$amnt = $fet->amnt;
							$igst = $fet->igst;
							$cgst = $fet->cgst;
							$sgst = $fet->sgst;
							$igstamnt = $fet->igstamnt;
							$cgstamnt = $fet->cgstamnt;
							$sgstamnt = $fet->sgstamnt;
							$totl = $fet->totl;
						    $amntt = $amntt + $amnt;
                            $totalamnts = $totalamnts + $totl;
							$gsttot = $igstamnt + $cgstamnt + $sgstamnt ;
							
							
							
							$abb = mysqli_query($con,"select * from prj_sub_bms where id='$bm'") or die(mysqli_error($con));
							while($rrs = mysqli_fetch_object($abb))
							{
								$bmname = $rrs->sub_bms;
							}

							$gsttot = number_format($gsttot, 2, ".", "");

							?>
			<tr>
			<td>
			
			<select name="subproj[]" id="subproj" class="form-control" style="pointer-events:none;" readonly >
			<option value="">---Select---</option>
			<?php 
			$mattswq = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `status`= '1'");
			while ($rowmswq = mysqli_fetch_object($mattswq))
			{ 
			$spid = $rowmswq->id;
			$spname = $rowmswq->spname;

			?>
			<option value="<?php echo $spid; ?>"<?php if($spid == $subproj){echo 'selected'; }?>><?php echo $spname; ?></option>
			<?php
			}
			?>
			</select>
			
			</td>
			
			
			<td>
			
		 <input type="text" name="bm[]" id="bm" required class="form-control" value="<?php echo $bmname; ?>" style="pointer-events:none;" readonly>
		
			</td>
			
			
			<input type="hidden" name="bmv[]" id="bmv" required class="form-control" value="<?php echo $bm; ?>">
			
			
			<td>
			
			<input type="text" name="wnm[]" id="wnm" required class="form-control" value="<?php echo $wnm; ?>" style="pointer-events:none;" readonly>
			
			</td>
			
			
            <td> 
	      <input type="text" name="qty[]" id="qty" required class="form-control" value="<?php echo $qty; ?>" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57" style="pointer-events:none;" readonly>
			</td>
			
			
			<td> 
			  <input type="text" name="rt[]" id="rt" required class="form-control" value="<?php echo $rt; ?>" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57" style="pointer-events:none;" readonly>
			</td>
			
			
			<td> 
			<input type="text" name="amnt[]" id="amnt" required class="form-control" value="<?php echo $amnt; ?>" style="pointer-events:none;" readonly>
			</td>
			
			<td>
				<select name="igst[]" id="igst" class="form-control" <?php echo $csgt; ?> onchange="getgValues()" style="pointer-events:none;" readonly>
					<option value="">Select</option>
					<?php 
					$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con));
					while($rsm = mysqli_fetch_array($sqs)){
						$intstrate = $rsm['intstrate'];					
						$gstslab = $rsm['gstslab'];
						$intstrate = (int)($intstrate);
						?>
						<option value="<?php echo $intstrate; ?>"<?php if($intstrate == $igst){echo 'selected'; }?>><?php echo $gstslab; ?></option>
					<?php } ?>
				</select>
				<input type="hidden" name="igstamnt[]" id="igstamnt" <?php echo $csgt; ?> class="form-control" value="<?php echo $igstamnt; ?>">
			</td>
			
			<td>
				<select name="cgst[]" id="cgst" class="form-control" <?php echo $igt; ?> onchange="getgValues()" style="pointer-events:none;" readonly>
					<option value="">Select</option>
					<?php 
					$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con));
					while($rsm = mysqli_fetch_array($sqs)){
						$intstrate = $rsm['intstrate'];
						$gstslab = $rsm['gstslab'];
						?>
						<option value="<?php echo $intstrate; ?>"<?php if($intstrate == $cgst){echo 'selected'; }?>><?php echo $gstslab; ?></option>
					<?php } ?>
				</select>
				<input type="hidden" name="cgstamnt[]" id="cgstamnt" <?php echo $igt; ?> class="form-control" value="<?php echo $cgstamnt; ?>">
			</td>
			
			<td>
				<select name="sgst[]" id="sgst" class="form-control" <?php echo $igt; ?> onchange="getgValues()" style="pointer-events:none;" readonly>
					<option value="">Select</option>
					<?php 
					$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con));
					while($rsm = mysqli_fetch_array($sqs)){
						$intstrate = $rsm['intstrate'];
						$gstslab = $rsm['gstslab'];
						?>
						<option value="<?php echo $intstrate; ?>"<?php if($intstrate == $sgst){echo 'selected'; }?>><?php echo $gstslab; ?></option>
					<?php } ?>
				</select>
			</td>
			<input type="hidden" name="sgstamnt[]" id="sgstamnt" <?php echo $igt; ?> class="form-control" value="<?php echo $sgstamnt; ?>">
			<td><input type="text" name="gstamnt[]" id="gstamnt" class="form-control" style="pointer-events:none;" value="<?php echo $gsttot; ?>" readonly></td>
			<td><input type="text" name="totalamnt[]" id="totalamnt" class="form-control" value="<?php echo $totl; ?>" style="pointer-events:none;" readonly></td>
			<!-- <td class="">
			</td> -->
			
							</tr>

						  <?php 
						  
					
							}
							$amntt = number_format($amntt, 2, ".", "");
							$totalamnts = number_format($totalamnts, 2, ".", "");
			
						   ?>
					</table>
							<table width="100%" class="table table-bordered" border="1">
							<tr>
							<td width="30" style="text-align:right;">Total Amount :</td>
							<td width="20"><div><input type="text" readonly style="text-align: right;" class="form-control" name="amt" id="amt" value="<?php echo $amntt; ?>"><input type="hidden" name="amtm" id="amtm" value="<?php echo $amntt; ?>"></div></td>
							<td width="30" style="text-align:right;">Grand Total :</td>
							<td width="20"><div><input type="text" readonly style="text-align: right;" class="form-control" name="tam" id="tam" value="<?php echo $totalamnts; ?>"><input type="hidden" name="tammm" id="tammm" value="<?php echo $totalamnts; ?>"></div></td>
							</tr>
							</table>
					</div>
					
					 </div>
					 
					 		<div class="col-lg-4" style="text-align:left;">
							 <div class="form-group">
							   <label for="attchfile">TDS</label>
							   
								<select name="trs" id="trs" class="form-control select2" onchange="tprsfunc()">
									<option value="">---Select---</option> 
									<?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'"); 
									while ($fthbms = mysqli_fetch_object($getbmsqr)){
										if($trsm==$fthbms->id)$selt="selected";
										else $selt="";  ?> 
										<option value="<?php echo $fthbms->id; ?>" <?php echo $selt; ?>><?php echo $fthbms->subtypenm; ?></option>
									<?php } ?> 
								</select>
								
								
							 </div>
							</div>
							<div class="col-lg-4"> 
							 <div class="form-group">
							   <label for="invno">TDS Percentage (%).</label>
						       <input type="text" name="tprs" id="tprs" class="form-control" autocomplete="off" onkeyup="checkper()"  onKeyPress="return isNumberKey(event)" value="<?php echo $tprsm; ?>">
							 </div>
							</div>
							
							<div class="col-lg-4">
							 <div class="form-group">
							   <label for="invno">Amount.</label>
						       <input type="text" name="trspamnt" id="trspamnt" class="form-control" readonly placeholder="00.00" value="<?php echo $trspamntm; ?>">
							 </div>
							</div>

							<script>
								$('.select2').select2();
								function tprsfunc(){
									$("#tprs").val("");
									$("#trspamnt").val("");
								}
							</script>