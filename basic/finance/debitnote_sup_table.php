<?php 
require_once('../auth.php');
require_once('../config.php'); 

$invno = $_GET['invno'];
$qrrr1 = mysqli_query($con,"select count(id) as cnt from debitnote_supplier where invno=$invno AND status!=2 LIMIT 1") or die(mysqli_error($con));
$qrrrecc = mysqli_fetch_object($qrrr1);
$is_debitnote_pending = $qrrrecc->cnt;
?>

<div class="col-lg-12">
	<div class="table-responsive">
		<table id="aptbl" width="100%" class="table table-bordered" border="1">
			<tr>
				<th width="5%" style="text-align:center;">S/N</th>
				<th width="17%" style="text-align:center;">PARTICULLARS</th>
				<th width="9%" style="text-align:center;">UOM</th>
				<th width="9%" style="text-align:center;">HSN</th>
				<th width="7%" style="text-align:center;">QTY</th>
				<th width="7%" style="text-align:center;">RATE</th>
				<th width="7%" style="text-align:center;">RETURNED</th>
				<th width="7%" style="text-align:center;">AMOUNT</th>
				<th width="7%" style="text-align:center;">IGST</th>
				<th width="7%" style="text-align:center;">CGST</th>
				<th width="8%" style="text-align:center;">SGST</th>
				<th width="10%" style="text-align:center;">TOTAL</th>
			</tr>
			<?php 
			$cnt = 0;
			$sqq = mysqli_query($con,"select * from fin_inv_proc_meterial where inv_supplier_id='$invno' and qty_billed > '0'") or die(mysqli_error($con));
			while($row = mysqli_fetch_object($sqq)){
				$cnt ++;
				$idm = $row->id;
				$inv_supplier_id = $row->inv_supplier_id;
				$descp = $row->descp;
				$descp = mysqli_real_escape_string($con, $descp);
				$hsn = $row->hsn;
				$uom = $row->uom;

				//$ret_qty=$db->shownamefromidAlt("SUM(returns)","debitnote_supplier_list","debitnote_id IN(SELECT id FROM debitnote_supplier WHERE invno=$invno AND status=2) AND Particullars='$descp'");
				$qrr2 = mysqli_query($con,"select sum(returns) as returns from debitnote_supplier_list where debitnote_id in(select id from debitnote_supplier where invno=$invno and status=2) and Particullars='$descp'") or die(mysqli_error($con));
				$qrrec = mysqli_fetch_object($qrr2);
				$ret_qty=$qrrec->returns;

				$qty_billed = $row->qty_billed-$ret_qty;
				$rate = $row->rate;
				$total = $row->total;
				$igst = $row->igst;
				$cgst = $row->cgst;
				$sgst = $row->sgst;
				$totl = $row->totl;
				?>
				<tr> 
					<td>
					<input type="text" name="sl" id="sl" readonly class="form-control" value="<?php echo $cnt; ?>">
					</td>

					<td>
					<input type="text" name="Particullars[]" id="Particullars" readonly class="form-control" value="<?php echo $descp; ?>">
					</td>

					<td>
					<input type="text" name="uom[]" id="uom" value="<?php echo $uom; ?>" readonly class="form-control" >
					</td>

					<td>
					<input type="text" name="hsn[]" id="hsn" value="<?php echo $hsn; ?>" readonly class="form-control" >
					</td>

					<td>
					<input type="text" name="qty[]" id="qty" class="form-control qty" readonly required value="<?php echo $qty_billed; ?>">
					</td> 

					<td>
					<input type="text" name="rt[]" id="rt" class="form-control" readonly required value="<?php echo $rate; ?>">
					</td>

					<td>
					<input type="text" name="return[]" id="return" class="form-control return" value="0" onkeyup="getValues2(this)" onkeypress="return event.charCode >= 46 && event.charCode <= 57">
					</td>
					<td>
					<input type="text" name="amnt[]" id="amnt" class="form-control" readonly>
					</td>
					<td>
					<input type="text" name="igst[]" id="igst" readonly class="form-control" value="<?php echo $igst; ?>%">
					<input type="hidden" name="igstamnt[]" id="igstamnt" class="form-control">
					</td>
					<td>
					<input type="text" name="cgst[]" id="cgst" readonly class="form-control" value="<?php echo $cgst; ?>%">
					<input type="hidden" name="cgstamnt[]" id="cgstamnt" class="form-control">
					</td>
					<td>
					<input type="text" name="sgst[]" id="sgst" readonly class="form-control" value="<?php echo $sgst; ?>%">
					<input type="hidden" name="sgstamnt[]" id="sgstamnt" class="form-control">
					<input type="hidden" name="gstamnt[]" id="gstamnt" class="form-control">
					</td>
					<td>
					<input type="text" name="totalamnt[]" id="totalamnt" class="form-control" readonly>
					</td>
				</tr>
				<?php
			}

			if($cnt>0 && $is_debitnote_pending==0){ ?>
				<tr>
					<td colspan="11" align="right">
						<b>GRAND TOTAL</b>
					</td>
					<td align="right">
						<input type="text" readonly style="text-align: right;" class="form-control" name="tam" id="tam">
					</td>
				</tr>

				<tr>
					<td colspan="12">
						<div class="form-group">
							<label for="descpp">Narration</label>
							<textarea name="descpp" id="descpp" class="form-control"></textarea>
						</div>
					</td>
				</tr>

				<tr>
					<td colspan="12">
						<div class="col-lg-12">
							<div class="col-lg-10">
								<div class="col-lg-12" id="errordiv" style="display:none;" align="center">
									<strong style="color:red;font-size: 14px;" id="errormsg"></strong>
								</div>
							</div>
							<div class="col-lg-2" align="right">
								<input type="submit" name="submit" id="submit" value="SUBMIT" class="btn btn-success mr-2" style="font-weight: 600;">
							</div>
						</div>
					</td>
				</tr>
			<?php }else if($is_debitnote_pending>0){ ?>
				<tr>
					<td colspan="12" align="center">
						<strong style="color:brown;">! Previous Debit Notes are Pending.</strong>
					</td>
				</tr>
			<?php } ?>

		</table>
		<!-- <table width="100%" class="table table-bordered" border="1">
			<tr>
				<td style="text-align:right;width:280px;">
					<b>GRAND TOTAL :</b>
				</td>
				<td style="text-align:right;width:10px;">
					<div>
					<input type="text" readonly style="text-align: right;" class="form-control" name="tam" id="tam">
					</div>
				</td>
			</tr>
		</table> -->
	</div>
</div> 
<script>
	function getValues2(itm){
		var cu_retqty=$(itm).val();
		var cu_leftqty=$(itm).parent().parent().find('input.qty').val();
		if(Number(cu_retqty)>Number(cu_leftqty)){
			$("#errormsg").html("! Please Enter a Valid Quantity to be Returned.");
			$("#errordiv").show();
			$(itm).val(0);
			$(itm).focus();
		}else{
			$("#errormsg").html("");
			$("#errordiv").hide();
		}
		getValues(); 
	}

	function getValues() {

		var returns = 0;
		var rate = 0;
		var igsts = 0;
		var cgsts = 0;
		var sgsts = 0;
		var igval = 0;
		var cgval = 0;
		var sgval = 0;
		var gsttot = 0;
		var gdtot = 0;
		var amnts = 0;
		var tams = 0;

		var obj = document.getElementsByTagName("*");


		var tams = 0;

		for(var i=0; i<obj.length; i++) {

		if(obj[i].name == "rt[]"){
		var rate = obj[i].value;

		} 

		if(obj[i].name == "return[]"){ 
		var returns = obj[i].value;

		}



		if(obj[i].name == "amnt[]") {
		if(returns > 0 && rate > 0){
		obj[i].value = (returns*rate).toFixed(2);
		var amnts = obj[i].value;


		}
		else{
		obj[i].value = 0;
		}
		}

		if(obj[i].name == "igst[]"){ 
		var igsts = obj[i].value;  

		}

		if(obj[i].name == "cgst[]"){ 
		var cgsts = obj[i].value;  

		}  

		if(obj[i].name == "sgst[]"){ 
		var sgsts = obj[i].value;  

		}

		if(obj[i].name == "igstamnt[]"){ 

		var igval = (parseFloat(amnts) * parseFloat(igsts))/100;


		if(returns > 0 && igval > 0)
		{
		obj[i].value = igval; 
		}
		else
		{
		obj[i].value = 0;
		}

		}

		if(obj[i].name == "cgstamnt[]"){ 

		var cgval = (parseFloat(amnts) * parseFloat(cgsts))/100;

		if(returns > 0 && cgval > 0)
		{
		obj[i].value = cgval; 
		}
		else
		{
		obj[i].value = 0;
		}

		}

		if(obj[i].name == "sgstamnt[]"){ 

		var sgval = (parseFloat(amnts) * parseFloat(sgsts))/100;

		if(returns > 0 && sgval > 0)
		{
		obj[i].value = sgval; 
		}
		else
		{
		obj[i].value = 0;
		}

		}

		if(obj[i].name == "gstamnt[]"){ 

		var gsttot = (parseFloat(igval) + parseFloat(cgval) + parseFloat(sgval));

		if(returns > 0 && gsttot > 0)
		{
		obj[i].value = gsttot; 
		}
		else
		{
		obj[i].value = 0;
		}

		}

		if(obj[i].name == "totalamnt[]"){
			var gdtot = (parseFloat(gsttot) + parseFloat(amnts));
			if(returns > 0 && gdtot > 0){
				obj[i].value = gdtot; 
				tams += gdtot;
			}else{
				obj[i].value = 0;
			}
		}

		}

		document.getElementById('tam').value = Math.ceil(tams).toFixed(2);
	}

	$(document).ready(function(){
		$("#submit").click(function(){
			var org = $("#org").val();	
			var ddt = $("#ddt").val();	
			var hed = $("#hed").val();	
			var nm = $("#nm").val();	
			var st = $("#st").val();
			var invno = $("#invno").val();
			//var dtyp = $("#dtyp").val();
			var descpp = $("#descpp").val();
			var tam = $("#tam").val();

			if( org ==''){
			$('#org').css("border","2px solid #ec1313");
			alert("Select Organization ..........");
			$("#org").focus();
			return false;
			}			
			
			if( ddt ==''){
			$("#ddt").css("border","2px solid #ec1313");
			alert("Enter Date .........");
			$("#ddt").focus();
			return false;
			}
			
			if( hed ==''){
			$("#hed").css("border","2px solid #ec1313");
			alert("Select Head .........");
			$("#hed").focus();
			return false;
			}
			
			if( nm ==''){
			$("#nm").css("border","2px solid #ec1313");
			alert("Select Name .........");
			$("#nm").focus();
			return false;
			}	
			
			if( st ==''){
			$("#st").css("border","2px solid #ec1313");
			alert("Select State .........");
			$("#st").focus();
			return false;
			}
			
			
			if( invno ==''){
			$('#invno').css("border","2px solid #ec1313");
			alert("Please enter invoice no. ......");
			$("#invno").focus();
			return false;
			}
			
			if( descpp ==''){
				$("#errormsg").html("! Please Enter Narration.");
				$("#errordiv").show();
				$("#descpp").focus();
				return false;
			}else if(tam=='' || tam<1){
				$("#errormsg").html("! Please Enter a Valid Quantity to be Returned.");
				$("#errordiv").show();
				return false;
			}else{
				$("#errormsg").html("");
				$("#errordiv").hide();
				return true;
			}		

		});
	});
</script>