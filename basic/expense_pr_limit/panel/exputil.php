<?php

//======================================================================================
# Module Name: Finance Module
# Page Name: util.php
# About Page: This page is used for Functionalities of Finance Reports.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2021-10-12
# Modification By: Sandeep Kumar Jena
# Modification Date: 2022-01-17
# Linked Page(s): finreport.php, dbFunctions.php, etc
# Database Tables: fin_customers, credit_notes, crmwtp_dispatch_details, etc
//======================================================================================

//=======functions for manufacture debtors and supplier financial report.

require_once('../../auth.php');
require_once('../../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);

//print_r($_POST);

$action=$_REQUEST['action'];
if($action=="getcustomer"){
	if(isset($_GET['org'])){
		$org = $_GET['org'];
		$hed = $_GET['hed'];
		$orgm = "AND c.organisation =$org";	
	}else{
		$orgm = "";	
		$hed = "";	
	}
	?>
	<script type="text/javascript">
		if ( window.history.replaceState ){
		    window.history.replaceState( null, null, window.location.href );
		}
		function getCustomerDetail(){
			$("#orgdtls").hide();
			$("#errordiv").hide();
			$('#loadtb').html("");
			var org=$("#org").val();
			var nm=$("#nm").val();
			$('#custdtldiv').load('util.php?action=getcustdtl&nm='+nm+'&org='+org).fadeIn('fast');
		}
		/*function getInvoice(){
			$("#errordiv").hide();
			$('#loadtb').html("");
			var org=$("#org").val();
			var nm=$("#nm").val();
			var hed=$("#hed").val();
			//var nms = document.getElementById('nm').value;		
		  	$('#loadinv').load('util.php?action=getinv&org='+org+'&hed='+hed+'&nms='+nm).fadeIn('fast');
		}*/
		function getMaterialDetails(val){
			var orgid=$("#org").val();
			$("#errordiv").hide();
			if(val!=''){			
				$('#loadtb').load('util.php?action=getmatdtl&invno='+val).fadeIn('fast');
				$('#orgdtls').load('util.php?action=getorgdtl&invno='+val+'&orgid='+orgid).fadeIn('fast');
				//$("#orgdtls").append('util.php?action=getorgdtl&invno='+val+'&orgid='+orgid);
				//$('#orgdtls').append($('<div id="orggdiv">').load('util.php?action=getorgdtl&invno='+val+'&orgid='+orgid));			
			}else{
				$("#loadtb").hide();
				$("#orgdtls").hide();
			}
		}
		

		$(function () {
	        $('#ddt').datetimepicker({format:'YYYY-MM-DD'});
	    });

	</script>

	<?php
	//for crm wtp
	$sss=$db->getRecordsfromDatabase("a.id,a.companynm","fin_customers a LEFT JOIN crmwtp_dispatch_details b ON a.id=b.customer LEFT JOIN crmwtp_po_details c ON a.id=c.customer","b.dispatch_status=3 AND b.invoice_no!='' AND a.group_type=5 AND a.group_subtype=$hed $orgm GROUP BY a.id","","");
	?>

	<div class="col-md-12" >
		<div class="col-md-3">
			<div class="form-group">
				<label for="nm">Customer/Company</label>
				<!-- <select name="nm" id="nm" class="form-control" onchange="getState(),getInvoice()"> -->
				<select name="nm" id="nm" class="form-control" onchange="getCustomerDetail()">
					<option value="">Select Customer/Company</option>
					<?php while($rs = $sss->fetch_object()){
						$idk = $rs->id;
						$custcompname = $rs->companynm;
						?>
						<option value="<?php echo $idk; ?>"><?php echo $custcompname; ?></option>
						<?php 
					} ?>
				</select>
			</div>
		</div> 
		<div class="col-md-5" id="custdtldiv" style="padding:0px;display:none;"></div>
	</div>
								
	<div class="col-md-12">
		<div id="loadtb"></div>
	</div>
	<script type="text/javascript">
		$(function() {
			$("#nm").chosen();
			$("#invno").chosen();
		});
	</script>
	<?php
}
else if($action=="getcustdtl"){
	$nm = $_REQUEST['nm'];
	$org = $_REQUEST['org'];

	//$supid = $_REQUEST['nm'];
	$ssw=$db->getRecordsfromDatabase("a.bilstate,a.gstin,a.biladd,a.bilcity,b.sname","fin_customers a LEFT JOIN prj_state b ON a.bilstate=b.id","a.id=$nm","","");
	while($rrw = $ssw->fetch_object()){ 
	   $bilstate = $rrw->bilstate;
	   $sname = $rrw->sname;
	   $gstin = $rrw->gstin;
	}

	?>
	<div class="col-md-4" style="padding:0px;">
		<div class="form-group">
			<label for="st">Customer State</label>
			<input type="text" name="st" id="st" value="<?=$sname?>" class="form-control" readonly>
		</div>
	</div> 
	<div class="col-md-4" style="padding-right:0px;">
		<div class="form-group">
			<label for="st">GST No.</label>
			<input type="text" name="custgst" id="custgst" value="<?=$gstin?>" class="form-control" readonly>
		</div>
	</div>
	<div class="col-md-4">
		<div class="form-group">
			<label for="invno">Invoice</label>
			<!-- <div id="loadinv"> -->
			<select name="invno" id="invno" class="form-control" onchange="getMaterialDetails(this.value)">
				<option value="">Select Invoice</option>
				<?php
				$sqs=$db->getRecordsfromDatabase("a.id,a.invoice_no,a.challan_no","crmwtp_dispatch_details a LEFT JOIN crmwtp_po_details b ON a.so_no=b.ref_id","a.customer='$nm' AND a.dispatch_status=3 AND a.invoice_no!='' AND b.organisation =$org GROUP BY a.id","","");
				while($rp = $sqs->fetch_object()){
					$invid = $rp->id;
					//$challan_no = $rp->challan_no;
					$invoice_no = $rp->invoice_no;
				   	?>
				   	<option value="<?php echo $invid; ?>"><?php echo $invoice_no; ?></option>
				   	<?php 
			   	} ?>
			</select>
			<!-- </div> -->
		</div>
	</div>
	<?php
}
else if($action=="getmatdtl"){
	$invno = $_GET['invno'];
	$is_creditnote_pending=$db->shownamefromidAlt("id","credit_notes","dispatch_id=$invno AND (status=-1 OR status=2) LIMIT 1");
	//$po_id = $_GET['po_id'];
	?>
	<div class="col-md-12">
		<div class="table-responsive">
			<table id="aptbl" width="100%" class="table table-bordered" border="1">
				<tr class="info">
					<th width="5%" style="text-align:center;">SL.</th>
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
				$tot_qnt=0;
				$po_id=$db->shownamefromidAlt("po_id","crmwtp_solist","id IN(SELECT do_id FROM crmwtp_dispatch_details WHERE id=$invno)");
				$sqq=$db->getRecordsfromDatabase("a.*,b.model_name","crmwtp_po_items a LEFT JOIN crmwtp_product_details b ON a.material_id=b.id","a.po_id='$po_id'","","");
				while($row = $sqq->fetch_object()){
					$cnt ++;
					$idm = $row->id;
					$material_id = $row->material_id;
					$ret_qty=$db->shownamefromidAlt("SUM(ret_qty)","credit_notes_items","creditnote_id IN(SELECT id FROM credit_notes WHERE dispatch_id=$invno AND status=1) AND mat_id=$material_id");

					//$inv_supplier_id = $row->inv_supplier_id;
					$descp = $row->model_name;
					$hsn = $row->hsn;
					$uom = $row->uom;
					$qty_billed = $row->qty-$ret_qty;
					$tot_qnt+=$qty_billed;
					if($qty_billed==0)$retqtystyle="readonly";
					else $retqtystyle="";
					$rate = $row->rate;
					$total = $row->amount;
					$igst = $row->igst;
					$cgst = $row->cgst;
					$sgst = $row->sgst;
					$totl = $row->total_amt;
					?>
					<tr> 
						<td>
							<input type="text" name="sl" id="sl" readonly class="form-control" value="<?php echo $cnt; ?>">
						</td>

						<td>
							<input type="text" readonly class="form-control" value="<?php echo $descp; ?>">
							<input type="hidden" name="Particullars[]" id="Particullars" value="<?=$material_id?>">
						</td>

						<td>
							<input type="text" name="uom[]" value="<?=$uom?>" readonly class="form-control uom" >
						</td>

						<td>
							<input type="text" name="hsn[]" value="<?=$hsn?>" readonly class="form-control hsn" >
						</td>

						<td>
							<input type="text" name="qty[]" class="form-control qty" readonly required value="<?=$qty_billed?>">
						</td> 

						<td>
							<input type="text" name="rt[]" class="form-control rt" readonly required value="<?=$rate?>">
						</td>

						<td>
							<input type="text" name="return[]" <?=$retqtystyle?> class="form-control return" value="0" onkeyup="getValues2(this)" onkeypress="return event.charCode >= 46 && event.charCode <= 57">
						</td>
						<td>
							<input type="text" name="amnt[]" class="form-control amnt" readonly>
						</td>
						<td>
							<input type="text" name="igst[]" readonly class="form-control igst" value="<?php echo $igst; ?>">
							<input type="hidden" name="igstamnt[]" class="form-control">
						</td>
						<td>
							<input type="text" name="cgst[]" readonly class="form-control cgst" value="<?php echo $cgst; ?>">
							<input type="hidden" name="cgstamnt[]" class="form-control">
						</td>
						<td>
							<input type="text" name="sgst[]" readonly class="form-control sgst" value="<?php echo $sgst; ?>">
							<input type="hidden" name="sgstamnt[]" class="form-control">
							<input type="hidden" name="gstamnt[]" class="form-control">
						</td>
						<td>
							<input type="text" name="totalamnt[]" class="form-control totalamnt" readonly>
						</td>
					</tr>
					<?php
				}
				?>
				<?php if($tot_qnt>0 && $is_creditnote_pending==""){ ?>
					<!-- <table width="100%" class="table table-bordered" border="1"> -->
						<tr>
							<td colspan="11" align="right" style="padding-top: 15px;"><strong>GRAND TOTAL</strong></td>
							<td align="right">
								<input type="text" readonly class="form-control" name="tam" id="tam">
							</td>
						</tr>
						<tr>
							<td colspan="12">
								<div class="form-group">
									<label for="descpp">Narration.</label>
									<textarea name="descpp" id="descpp" class="form-control" ></textarea>
								</div>
							</td>
						</tr>
						<tr>
							<td colspan="12" align="right">
								<div class="form-group">
									<input type="submit" name="submit" id="submit" value="SUBMIT" class="btn btn-primary btn-md mr-2" style="font-weight: 600;">
								</div>
							</td>
						</tr>
					<!-- </table> -->
				<?php }else if($is_creditnote_pending>0){ ?>
					<!-- <table width="100%" class="table table-bordered" border="1"> -->
						<tr>
							<td colspan="12" align="center">
								<strong style="color:brown;">! Previous Credit Notes are Pending.</strong>
							</td>
						</tr>
					<!-- </table> -->
				<?php } ?>
			</table>
			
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
					if(returns > 0 && igval > 0){
						obj[i].value = igval; 
					}
					else{
						obj[i].value = 0;
					}
				}
				if(obj[i].name == "cgstamnt[]"){
					var cgval = (parseFloat(amnts) * parseFloat(cgsts))/100;
					if(returns > 0 && cgval > 0){
						obj[i].value = cgval; 
					}else{
						obj[i].value = 0;
					}
				}

				if(obj[i].name == "sgstamnt[]"){
					var sgval = (parseFloat(amnts) * parseFloat(sgsts))/100;
					if(returns > 0 && sgval > 0){
						obj[i].value = sgval; 
					}else{
						obj[i].value = 0;
					}
				}

				if(obj[i].name == "gstamnt[]"){
					var gsttot = (parseFloat(igval) + parseFloat(cgval) + parseFloat(sgval));
					if(returns > 0 && gsttot > 0){
						obj[i].value = gsttot; 
					}
					else{
						obj[i].value = 0;
					}
				}
				if(obj[i].name == "totalamnt[]"){
					var gdtot = (parseFloat(gsttot) + parseFloat(amnts));
					if(returns > 0 && gdtot > 0){
						obj[i].value = gdtot.toFixed(2); 
						tams += gdtot;
					}else{
						obj[i].value = 0;
					}
				}
			}
			document.getElementById('tam').value = Math.ceil(tams).toFixed(2);

			//tams = tams + gdtot;
			//document.getElementById('tam').value = tams;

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
				var isqntydefined=0;
				var isretqntinvalid=0;

				if(org ==''){
					$("#errormsg").html("! Please Select Organization");
					$("#errordiv").show();
					$("#org").focus();
					return false;
				}else if(ddt ==''){
					$("#errormsg").html("! Please Select Date");
					$("#errordiv").show();
					$("#ddt").focus();
					return false;
				}else if(hed ==''){
					$("#errormsg").html("! Please Select Head");
					$("#errordiv").show();
					$("#hed").focus();
					return false;
				}else if(hed!=11){
					$("#errormsg").html("! This Head is Under maintenance. Please Select another Head.");
					$("#errordiv").show();
					$("#hed").focus();
					return false;
				}else if(nm ==''){
					$("#errormsg").html("! Please Select Customer/Company");
					$("#errordiv").show();
					$("#nm").focus();
					return false;
				}else if(invno ==''){
					$("#errormsg").html("! Please Select Invoice");
					$("#errordiv").show();
					$("#invno").focus();
					return false;
				}else if(st ==''){
					$("#errormsg").html("! Please Select State Name");
					$("#errordiv").show();
					$("#st").focus();
					return false;
				}

				$(".return").each(function (item) {
					var leftqty=$(this).parent().parent().find('input.qty').val();
					if($(this).val()>0){
						isqntydefined=isqntydefined+1;
					}
					if(leftqty < Number($(this).val())){
						$(this).focus();
						isretqntinvalid=isretqntinvalid+1;
					}
		        });

		        if(isqntydefined==0 || isretqntinvalid>0){
		        	$("#errormsg").html("! Please Enter a Valid Quantity to be Returned");
		        	$("#errordiv").show();
		        	//$(this).focus();
		        	return false;
		        }else if(descpp ==''){
					$("#errormsg").html("! Please Enter Narration");
					$("#errordiv").show();
					$("#descpp").focus();
					return false;
				}else{
					return true;
				}
			});
		});


	</script>

	<?php
}
else if($action=="getorgdtl"){
	$despatchid = $_GET['invno'];
	$orgid = $_GET['orgid'];
	$po_id=$db->shownamefromidAlt("po_id","crmwtp_solist","id IN(SELECT do_id FROM crmwtp_dispatch_details WHERE id=$despatchid)");
	$company_address=$db->shownamefromidAlt("company_address","crmwtp_po_details","id=$po_id");
	$compdtlqry=$db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no","pur_address","id=$company_address AND org_id=$orgid AND addrss_type='Billing Address'","","");
	while($compdtlrec=$compdtlqry->fetch_assoc()){
		$sid=$compdtlrec['sid'];
		$addrs_1=$compdtlrec['addrs_1'];
		$addrs_2=$compdtlrec['addrs_2'];
		$addrs_3=$compdtlrec['addrs_3'];
		$gst_no=$compdtlrec['gst_no'];
	}
	$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");

	?>
	<div class="col-md-5" style="padding: 0px;">
		<div class="form-group">
			<label for="orgstate">Organisation State</label>
			<input type="text" class="form-control" readonly value="<?=$orgstatename?>">
			<input type="hidden" name="compaddrid" value="<?=$company_address?>">
		</div>
	</div>
	<div class="col-md-5" style="padding-right: 0px;">
		<div class="form-group">
			<label for="orgstate">Organisation GST No.</label>
			<input type="text" class="form-control" readonly value="<?=$gst_no?>">
		</div>
	</div>
	<?php
}
else if($action=="creditnotedtl"){
	$credid = $_REQUEST['credid'];
	$srch_head = $_REQUEST['srch_head'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry=$db->getRecordsfromDatabase("*","credit_notes_items","creditnote_id=$credid","id DESC","");
	$crednoteqry=$db->getRecordsfromDatabase("*","credit_notes","id=$credid","","");
	$credcnt=$creditqry->num_rows;

	if($credcnt>0){
    	while($crenoterec=$crednoteqry->fetch_assoc()){
    		$dispatchid=$crenoterec['dispatch_id'];
    		$cust_id=$crenoterec['cust_id'];
    		$creditnote_no=$crenoterec['creditnote_no'];
    		if($creditnote_no=="")$cnno="XXXXXXXXXXXX";
    		else $cnno=$creditnote_no;
    		$total_amt=$crenoterec['total_amt'];
    		$total_amt_frmt=number_format((float)$total_amt, 2, '.', '');
    		$narration=$crenoterec['narration'];
    		$narr2=$crenoterec['narr2'];
    		$narr3=$crenoterec['narr3'];
    		$return_date=$crenoterec['return_date'];
    		$to_org_id=$crenoterec['to_org_id'];
    		$head_id=$crenoterec['head_id'];
    		$status=$crenoterec['status'];
    		$created_by=$crenoterec['created_by'];
    		$format_return_date=date("d M Y",strtotime($return_date));
    		if($status==1){
    			$stname="Finally Approved";
    			$ststyle="success";
    		}else if($status==2){
    			$stname="Initially Approved";
    			$ststyle="success";
    		}else if($status==-1){
    			$stname="! Pending";
    			$ststyle="warning";    			
    		}else{
    			$stname="! Cancelled";
    			$ststyle="danger";
    		}

    		$do_id=$db->shownamefromidAlt("do_id","crmwtp_dispatch_details","id=$dispatchid");
    		$po_id=$db->shownamefromidAlt("po_id","crmwtp_solist","id=$do_id");
    		$company_address=$db->shownamefromidAlt("company_address","crmwtp_po_details","id=$po_id");
    		$compdtlqry=$db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no","pur_address","id=$company_address AND org_id=$to_org_id AND addrss_type='Billing Address'","","");
    		while($compdtlrec=$compdtlqry->fetch_assoc()){
    			$sid=$compdtlrec['sid'];
    			$addrs_1=$compdtlrec['addrs_1'];
    			$addrs_2=$compdtlrec['addrs_2'];
    			$addrs_3=$compdtlrec['addrs_3'];
    			$gst_no=$compdtlrec['gst_no'];
    		}
    		$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");

    		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
    		$invoice_no=$db->shownamefromidAlt("invoice_no","crmwtp_dispatch_details","id=$dispatchid");
    		$challan_no=$db->shownamefromidAlt("challan_no","crmwtp_dispatch_details","id=$dispatchid");
    		$custdtlqry=$db->getRecordsfromDatabase("companynm,bilstate,gstin,biladd,bilcity,bilzip,bilcntry","fin_customers","id=$cust_id","","");
    		while($custdtlrec=$custdtlqry->fetch_assoc()){
    			$companynm=$custdtlrec['companynm'];
    			$bilstate=$custdtlrec['bilstate'];
    			$gstin=$custdtlrec['gstin'];
    			$biladd=$custdtlrec['biladd'];
    			$bilcity=$custdtlrec['bilcity'];
    			$bilzip=$custdtlrec['bilzip'];
    			$bilcntry=$custdtlrec['bilcntry'];
    		}
    		$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
    		$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$head_id");
    	}
    } ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload.php">
    				<input type="hidden" name="action" value="cn_detail">
    				<input type="hidden" name="credid" value="<?=$credid?>">
    				<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="cn_detail">
    				<input type="hidden" name="credid" value="<?=$credid?>">
    				<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="3"><strong>Credit Note Details</strong></td></tr>
				<tr>
					<td>
						<strong>Credit Note No : </strong><?=$cnno?><br>
						<strong>Head : </strong><?=$subtypenm?><br>
						<strong>Invoice No : </strong><?=$invoice_no?><br>
						<strong>Challan No : </strong><?=$challan_no?><br>
						<strong>Return Date : </strong><?=$format_return_date?><br>
						<strong>Entered By : </strong><?=$fullname?><br>
					</td>
					<td>
						<strong>Organisation</strong><br>
						<?=$organisation?><br><?=$addrs_1?><br>
						<?=$addrs_2?><br><?=$addrs_3?>, <?=$orgstatename?><br>
						<strong>GST No : </strong><?=$gst_no?>
					</td>
					<td>
						<strong>Customer/Company</strong><br>
						<?=$companynm?><br><?=$biladd?><br>
						<?=$bilcity?>-<?=$bilzip?><br>
						<?=$custstname?>, <?=$bilcntry?><br>
						<strong>GST No : </strong><?=$gstin?>
					</td>
					
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="15%" align="center">Particulars</th>
						<th width="8%" align="center">HSN</th>
						<th width="8%" class="alright">Quantity Returned</th>
						<th width="6%" align="center">UOM</th>
						<th width="8%" class="alright">Rate per Quantity</th>
						<th width="10%" class="alright">Taxable Value</th>
						<th width="10%" class="alright">IGST</th>
						<th width="10%" class="alright">CGST</th>
						<th width="10%" class="alright">SGST</th>
						<th width="10%" class="alright">Amount</th>
					</tr>
				</thead>
				<tbody>	
					<?php 
					$sl = 0;
					$tot_qnt=0;

					if($credcnt>0){
						$tot_taxable=0;
						$tot_igst=0;
						$tot_cgst=0;
						$tot_sgst=0;
				    	while($creditrec=$creditqry->fetch_assoc()){
				    		$id=$creditrec['id'];
				    		$creditnote_id=$creditrec['creditnote_id'];
				    		$mat_id=$creditrec['mat_id'];
				    		$model_name=$db->shownamefromidAlt("model_name","crmwtp_product_details","id=$mat_id");
				    		
				    		$uom=$db->shownamefromidAlt("uom","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
				    		$hsn=$db->shownamefromidAlt("hsn","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
				    		//$rate=$db->shownamefromidAlt("rate","crmwtp_po_items","id=$po_id");
				    		$ret_qty=$creditrec['ret_qty'];
				    		$rate_per_qty=$creditrec['rate_per_qty'];
				    		$tot_taxable+=$ret_qty_amt=$creditrec['ret_qty_amt'];
				    		$igst=$creditrec['igst'];
				    		if($igst>0){
				    			$igst_amnt=($igst/100)*$ret_qty_amt;
				    			$tot_igst+=$igst_amnt=number_format((float)$igst_amnt, 2, '.', '');
				    		}else $igst_amnt='0.00';
				    		$cgst=$creditrec['cgst'];
				    		if($cgst>0){
				    			$cgst_amnt=($cgst/100)*$ret_qty_amt;
				    			$tot_cgst+=$cgst_amnt=number_format((float)$cgst_amnt, 2, '.', '');
				    		}else $cgst_amnt='0.00';
				    		$sgst=$creditrec['sgst'];
				    		if($sgst>0){
				    			$sgst_amnt=($sgst/100)*$ret_qty_amt;
				    			$tot_sgst+=$sgst_amnt=number_format((float)$sgst_amnt, 2, '.', '');
				    		}else $sgst_amnt='0.00';
				    		$total=$creditrec['total'];
				    		$tot_qnt+=$total;
				    		$sl++;
				    		?>
				    		<tr>
				    			<td><?=$sl?></td>
				    			<td><?=$model_name?></td>
				    			<td><?=$hsn?></td>
				    			<td class="alright"><?=$ret_qty?></td>
				    			<td><?=$uom?></td>
				    			<td class="alright">&#8377;<?=$rate_per_qty?></td>
				    			<td class="alright">&#8377;<?=$ret_qty_amt?></td>
				    			<td class="alright">
				    				&#8377;<?php if($igst>0)echo $igst_amnt."<br>@".(int)$igst."%";
				    				else echo $igst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($cgst>0)echo $cgst_amnt."<br>@".(int)$cgst."%";
				    				else echo $cgst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($sgst>0)echo $sgst_amnt."<br>@".(int)$sgst."%";
				    				else echo $sgst; ?>
				    			</td>
				    			<td class="alright">&#8377;<?=$total?></td>
				    		</tr>
				    		<?php
				    	}
				    	$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
				    	$tot_taxable=number_format((float)$tot_taxable, 2, '.', '');
				    	$tot_igst=number_format((float)$tot_igst, 2, '.', '');
				    	$tot_cgst=number_format((float)$tot_cgst, 2, '.', '');
				    	$tot_sgst=number_format((float)$tot_sgst, 2, '.', '');
				    	$tot_qnt_frmt=number_format((float)$tot_qnt, 2, '.', '');
				    	$tot_gst=number_format((float)$tot_gst, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="6" class="alright"><strong>Total</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_igst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_cgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_sgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10" class="alright"><strong>Total Taxable</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10" class="alright"><strong>Total GST</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_gst?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10" class="alright"><strong>Total Amount</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="11"><strong>Narration : </strong><?=$narration?></td>
				    	</tr>
				    	<?php if($status==1){ ?>
				    		<tr>
				    			<td colspan="11"><strong>Narration 2 : </strong><?=$narr2?></td>
				    		</tr>
				    		<tr>
				    			<td colspan="11"><strong>Narration 3 : </strong><?=$narr3?></td>
				    		</tr>
				    	<?php }else if($status==2){ ?>
				    		<tr>
				    			<td colspan="11"><strong>Narration 2 : </strong><?=$narr2?></td>
				    		</tr>
				    	<?php } ?>
				    	<tr>
				    		<td colspan="11">
				    			<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
				    			  	<strong><?=$stname?></strong>
				    			</div>
				    		</td>
				    	</tr>

		    	    	<?php if($status==-1){ ?>
		    		    	<tr class="noprint">
		    		    		<td colspan="11">
		    		    			<form name="apprform" method="POST">
		    		    				<div class="form-group">
		    		    					<label for="narr2">Narration 2</label>
		    		    					<textarea name="narr2" id="narr2" class="form-control"></textarea>
		    		    				</div>
		    		    				<div class="form-group" style="padding:0px;">
		    		    					<div class="col-md-8">
		    		    						<div id="errordiv" style="display:none;">
		    			    						<strong style="color:red;font-size: 12px;" id="errormsg"></strong>
		    			    					</div>
		    		    					</div>
		    		    					<div class="col-md-2" align="right" style="padding: 0px;">
		    			    					<input type="button" class="btn btn-danger" style="font-weight:600;" name="approveDN" value="Cancel" onclick="approveCreditnote(<?=$credid?>,<?=$srch_head?>,<?=$status?>,3)">
		    			    				</div>
		    		    					<div class="col-md-2" align="right" style="padding: 0px;">
		    			    					<input type="button" class="btn btn-success" style="font-weight:600;" name="approveDN" value="Initial Approve" onclick="approveCreditnote(<?=$credid?>,<?=$srch_head?>,<?=$status?>,2)">
		    			    				</div>
		    		    				</div>
		    		    			</form>					    			
		    		    		</td>
		    		    	</tr>
		    	    	<?php }
		    	    	else if($status==2){ ?>
		    		    	<tr class="noprint">
		    		    		<td colspan="11">
		    		    			<form name="apprform" method="POST">
		    		    				<div class="form-group">
		    		    					<label for="narr2">Narration 3</label>
		    		    					<textarea name="narr3" id="narr3" class="form-control"></textarea>
		    		    				</div>
		    		    				<div class="form-group" style="padding:0px;">
		    		    					<div class="col-md-8">
		    		    						<div id="errordiv" style="display:none;">
		    			    						<strong style="color:red;font-size: 12px;" id="errormsg"></strong>
		    			    					</div>
		    		    					</div>					    					
		    		    					<div class="col-md-2" align="right" style="padding: 0px;">
		    			    					<input type="button" class="btn btn-danger" style="font-weight:600;" name="approveDN" value="Cancel" onclick="approveCreditnote(<?=$credid?>,<?=$srch_head?>,<?=$status?>,3)">
		    			    				</div>
		    		    					<div class="col-md-2" align="right" style="padding: 0px;">
		    			    					<input type="button" class="btn btn-success" style="font-weight:600;" name="approveDN" value="Final Approve" onclick="approveCreditnote(<?=$credid?>,<?=$srch_head?>,<?=$status?>,1)">
		    			    				</div>
		    		    				</div>
		    		    			</form>					    			
		    		    		</td>
		    		    	</tr>
		    	    	<?php }
				    }else{ ?>
				    	<tr>
				    		<td colspan="11" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php } ?>
			    </tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}

		function approveCreditnote(crdid,srch_head,custs,sts){
			var narr='';
			if(custs==-1)narr=$("#narr2").val();
			else if(custs==2)narr=$("#narr3").val();
			var ststxt='';
			if(custs==-1 && narr==""){
				$("#errormsg").html("! Narration 2 Required");
				$("#errordiv").show();
				$("#narr2").focus();
				return false;
			}else if(custs==2 && narr==""){
				$("#errormsg").html("! Narration 3 Required");
				$("#errordiv").show();
				$("#narr3").focus();
				return false;
			}else{
				$("#errormsg").html("");
				$("#errordiv").hide();
				if(sts==2)ststxt="Initially Approve";
				else if(sts==1)ststxt="Finally Approve";
				else if(sts==3)ststxt="Cancel";
				var isconfirm=confirm("Are you sure to "+ststxt+" the Credit Note ?");
				if(isconfirm==true){
					$.ajax({
						url: "util.php",
						type: "POST",
						data: {action : "CdnApproval",crdid:crdid,srch_head:srch_head,narr:narr,custs:custs,sts:sts},
						success: function(res){
						    $(".modal-body").html(res);
						}
					});
				}	
			}			
		}
	</script>
	<?php
}
else if($action=="CdnApproval"){
	$crdid = $_REQUEST['crdid'];
	$custs = $_REQUEST['custs'];
	$sts = $_REQUEST['sts'];
	$narr = $_REQUEST['narr'];

	//============Approval=============
	$dbdate=$db->shownamefromidAlt("return_date","credit_notes","id=$crdid");
	$dbyear=date("Y",strtotime($dbdate));
	if($custs==2 && $sts==1){ //final approve
		//========
		$creditnocount=$db->shownamefromidAlt("COUNT(creditnote_no)","credit_notes","creditnote_no IS NOT NULL AND creditnote_no!='' AND status=1 AND YEAR(return_date)=$dbyear");
		$nextcreditnocount=$creditnocount+1;
		$updtpost['creditnote_no']="CRN".date("y",strtotime($dbdate)).sprintf('%06d', $nextcreditnocount);
		$updtpost['narr3']=$narr;
		//========
	}else if($custs==2 && $sts==3){ //cancelled in final stage
		$updtpost['narr3'] = $narr;
	}else{
		$updtpost['narr2'] = $narr;
	}
	
	//$updatepost['narr2'] = $_REQUEST['narr2'];
	$updtpost['status'] = $sts;//Approved or cancelled
	$updtpost['approved_by'] = $_SESSION['ERP_SESS_ID'];
	$updtpost['updated'] = date("Y-m-d H:i:s");
	$updateqry=$db->updaterecord($updtpost,"credit_notes","id=$crdid");
	//============Approval=============

	$srch_head = $_REQUEST['srch_head'];
	if($srch_head==11)$usertype_name="Manufacture Debtors";

	$creditqry=$db->getRecordsfromDatabase("*","credit_notes_items","creditnote_id=$crdid","id DESC","");
	$crednoteqry=$db->getRecordsfromDatabase("*","credit_notes","id=$crdid","","");
	$credcnt=$creditqry->num_rows;
	if($credcnt>0){
    	while($crenoterec=$crednoteqry->fetch_assoc()){
    		$dispatchid=$crenoterec['dispatch_id'];
    		$cust_id=$crenoterec['cust_id'];
    		$creditnote_no=$crenoterec['creditnote_no'];
    		if($creditnote_no=="")$cnno="XXXXXXXXXXXX";
    		else $cnno=$creditnote_no;
    		$total_amt=$crenoterec['total_amt'];
    		$total_amt_frmt=number_format((float)$total_amt, 2, '.', '');
    		$narration=$crenoterec['narration'];
    		$narr2=$crenoterec['narr2'];
    		$narr3=$crenoterec['narr3'];
    		$return_date=$crenoterec['return_date'];
    		$to_org_id=$crenoterec['to_org_id'];
    		$head_id=$crenoterec['head_id'];
    		$status=$crenoterec['status'];
    		$created_by=$crenoterec['created_by'];
    		$format_return_date=date("d M Y",strtotime($return_date));
    		if($status==1){
    			$stname="Finally Approved";
    			$ststyle="success";
    		}else if($status==2){
    			$stname="Initially Approved";
    			$ststyle="success";
    		}else if($status==-1){
    			$stname="! Pending";
    			$ststyle="warning";    			
    		}else{
    			$stname="! Cancelled";
    			$ststyle="danger";
    		}

    		$do_id=$db->shownamefromidAlt("do_id","crmwtp_dispatch_details","id=$dispatchid");
    		$po_id=$db->shownamefromidAlt("po_id","crmwtp_solist","id=$do_id");
    		$company_address=$db->shownamefromidAlt("company_address","crmwtp_po_details","id=$po_id");
    		$compdtlqry=$db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no","pur_address","id=$company_address AND org_id=$to_org_id AND addrss_type='Billing Address'","","");
    		while($compdtlrec=$compdtlqry->fetch_assoc()){
    			$sid=$compdtlrec['sid'];
    			$addrs_1=$compdtlrec['addrs_1'];
    			$addrs_2=$compdtlrec['addrs_2'];
    			$addrs_3=$compdtlrec['addrs_3'];
    			$gst_no=$compdtlrec['gst_no'];
    		}
    		$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");

    		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
    		$invoice_no=$db->shownamefromidAlt("invoice_no","crmwtp_dispatch_details","id=$dispatchid");
    		$challan_no=$db->shownamefromidAlt("challan_no","crmwtp_dispatch_details","id=$dispatchid");
    		$custdtlqry=$db->getRecordsfromDatabase("companynm,bilstate,gstin,biladd,bilcity,bilzip,bilcntry","fin_customers","id=$cust_id","","");
    		while($custdtlrec=$custdtlqry->fetch_assoc()){
    			$companynm=$custdtlrec['companynm'];
    			$bilstate=$custdtlrec['bilstate'];
    			$gstin=$custdtlrec['gstin'];
    			$biladd=$custdtlrec['biladd'];
    			$bilcity=$custdtlrec['bilcity'];
    			$bilzip=$custdtlrec['bilzip'];
    			$bilcntry=$custdtlrec['bilcntry'];
    		}
    		$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
    		$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$head_id");
    	}
    } ?>    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload.php">
    				<input type="hidden" name="action" value="cn_detail">
    				<input type="hidden" name="credid" value="<?=$credid?>">
    				<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="cn_detail">
    				<input type="hidden" name="credid" value="<?=$credid?>">
    				<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="3"><strong>Credit Note Details</strong></td></tr>
				<tr>
					<td>
						<strong>Credit Note No : </strong><?=$cnno?><br>
						<strong>Head : </strong><?=$subtypenm?><br>
						<strong>Invoice No : </strong><?=$invoice_no?><br>
						<strong>Challan No : </strong><?=$challan_no?><br>
						<strong>Return Date : </strong><?=$format_return_date?><br>
						<strong>Entered By : </strong><?=$fullname?><br>
					</td>
					<td>
						<strong>Organisation</strong><br>
						<?=$organisation?><br><?=$addrs_1?><br>
						<?=$addrs_2?><br><?=$addrs_3?>, <?=$orgstatename?><br>
						<strong>GST No : </strong><?=$gst_no?>
					</td>
					<td>
						<strong>Customer/Company</strong><br>
						<?=$companynm?><br><?=$biladd?><br>
						<?=$bilcity?>-<?=$bilzip?><br>
						<?=$custstname?>, <?=$bilcntry?><br>
						<strong>GST No : </strong><?=$gstin?>
					</td>
					
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="15%" align="center">Particulars</th>
						<th width="8%" align="center">HSN</th>
						<th width="8%" class="alright">Quantity Returned</th>
						<th width="6%" align="center">UOM</th>
						<th width="8%" class="alright">Rate per Quantity</th>
						<th width="10%" class="alright">Taxable Value</th>
						<th width="10%" class="alright">IGST</th>
						<th width="10%" class="alright">CGST</th>
						<th width="10%" class="alright">SGST</th>
						<th width="10%" class="alright">Amount</th>
					</tr>
				</thead>
				<tbody>	
					<?php 
					$sl = 0;
					$tot_qnt=0;

					if($credcnt>0){
						$tot_taxable=0;
						$tot_igst=0;
						$tot_cgst=0;
						$tot_sgst=0;
				    	while($creditrec=$creditqry->fetch_assoc()){
				    		$id=$creditrec['id'];
				    		$creditnote_id=$creditrec['creditnote_id'];
				    		$mat_id=$creditrec['mat_id'];
				    		$model_name=$db->shownamefromidAlt("model_name","crmwtp_product_details","id=$mat_id");
				    		
				    		$uom=$db->shownamefromidAlt("uom","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
				    		$hsn=$db->shownamefromidAlt("hsn","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
				    		//$rate=$db->shownamefromidAlt("rate","crmwtp_po_items","id=$po_id");
				    		$ret_qty=$creditrec['ret_qty'];
				    		$rate_per_qty=$creditrec['rate_per_qty'];
				    		$tot_taxable+=$ret_qty_amt=$creditrec['ret_qty_amt'];
				    		$igst=$creditrec['igst'];
				    		if($igst>0){
				    			$igst_amnt=($igst/100)*$ret_qty_amt;
				    			$tot_igst+=$igst_amnt=number_format((float)$igst_amnt, 2, '.', '');
				    		}else $igst_amnt='0.00';
				    		$cgst=$creditrec['cgst'];
				    		if($cgst>0){
				    			$cgst_amnt=($cgst/100)*$ret_qty_amt;
				    			$tot_cgst+=$cgst_amnt=number_format((float)$cgst_amnt, 2, '.', '');
				    		}else $cgst_amnt='0.00';
				    		$sgst=$creditrec['sgst'];
				    		if($sgst>0){
				    			$sgst_amnt=($sgst/100)*$ret_qty_amt;
				    			$tot_sgst+=$sgst_amnt=number_format((float)$sgst_amnt, 2, '.', '');
				    		}else $sgst_amnt='0.00';
				    		$total=$creditrec['total'];
				    		$tot_qnt+=$total;
				    		$sl++;
				    		?>
				    		<tr>
				    			<td><?=$sl?></td>
				    			<td><?=$model_name?></td>
				    			<td><?=$hsn?></td>
				    			<td class="alright"><?=$ret_qty?></td>
				    			<td><?=$uom?></td>
				    			<td class="alright">&#8377;<?=$rate_per_qty?></td>
				    			<td class="alright">&#8377;<?=$ret_qty_amt?></td>
				    			<td class="alright">
				    				&#8377;<?php if($igst>0)echo $igst_amnt."<br>@".(int)$igst."%";
				    				else echo $igst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($cgst>0)echo $cgst_amnt."<br>@".(int)$cgst."%";
				    				else echo $cgst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($sgst>0)echo $sgst_amnt."<br>@".(int)$sgst."%";
				    				else echo $sgst; ?>
				    			</td>
				    			<td class="alright">&#8377;<?=$total?></td>
				    		</tr>
				    		<?php
				    	}
				    	$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
				    	$tot_taxable=number_format((float)$tot_taxable, 2, '.', '');
				    	$tot_igst=number_format((float)$tot_igst, 2, '.', '');
				    	$tot_cgst=number_format((float)$tot_cgst, 2, '.', '');
				    	$tot_sgst=number_format((float)$tot_sgst, 2, '.', '');
				    	$tot_qnt_frmt=number_format((float)$tot_qnt, 2, '.', '');
				    	$tot_gst=number_format((float)$tot_gst, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="6" class="alright"><strong>Total</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_igst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_cgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_sgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10" class="alright"><strong>Total Taxable</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10" class="alright"><strong>Total GST</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_gst?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10" class="alright"><strong>Total Amount</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="11"><strong>Narration : </strong><?=$narration?></td>
				    	</tr>
				    	<?php if($status==1){ ?>
				    		<tr>
				    			<td colspan="11"><strong>Narration 2 : </strong><?=$narr2?></td>
				    		</tr>
				    		<tr>
				    			<td colspan="11"><strong>Narration 3 : </strong><?=$narr3?></td>
				    		</tr>
				    	<?php }else if($status==2){ ?>
				    		<tr>
				    			<td colspan="11"><strong>Narration 2 : </strong><?=$narr2?></td>
				    		</tr>
				    	<?php } ?>
				    	<tr>
				    		<td colspan="11">
				    			<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
				    			  	<strong><?=$stname?></strong>
				    			</div>
				    		</td>
				    	</tr>

		    	    	<?php if($status==-1){ ?>
		    		    	<tr class="noprint">
		    		    		<td colspan="11">
		    		    			<form name="apprform" method="POST">
		    		    				<div class="form-group">
		    		    					<label for="narr2">Narration 2</label>
		    		    					<textarea name="narr2" id="narr2" class="form-control"></textarea>
		    		    				</div>
		    		    				<div class="form-group" style="padding:0px;">
		    		    					<div class="col-md-8">
		    		    						<div id="errordiv" style="display:none;">
		    			    						<strong style="color:red;font-size: 12px;" id="errormsg"></strong>
		    			    					</div>
		    		    					</div>
		    		    					<div class="col-md-2" align="right" style="padding: 0px;">
		    			    					<input type="button" class="btn btn-danger" style="font-weight:600;" name="approveDN" value="Cancel" onclick="approveCreditnote(<?=$crdid?>,<?=$srch_head?>,<?=$status?>,3)">
		    			    				</div>
		    		    					<div class="col-md-2" align="right" style="padding: 0px;">
		    			    					<input type="button" class="btn btn-success" style="font-weight:600;" name="approveDN" value="Initial Approve" onclick="approveCreditnote(<?=$crdid?>,<?=$srch_head?>,<?=$status?>,2)">
		    			    				</div>
		    		    				</div>
		    		    			</form>					    			
		    		    		</td>
		    		    	</tr>
		    	    	<?php }
		    	    	else if($status==2){ ?>
		    		    	<tr class="noprint">
		    		    		<td colspan="11">
		    		    			<form name="apprform" method="POST">
		    		    				<div class="form-group">
		    		    					<label for="narr2">Narration 3</label>
		    		    					<textarea name="narr3" id="narr3" class="form-control"></textarea>
		    		    				</div>
		    		    				<div class="form-group" style="padding:0px;">
		    		    					<div class="col-md-8">
		    		    						<div id="errordiv" style="display:none;">
		    			    						<strong style="color:red;font-size: 12px;" id="errormsg"></strong>
		    			    					</div>
		    		    					</div>					    					
		    		    					<div class="col-md-2" align="right" style="padding: 0px;">
		    			    					<input type="button" class="btn btn-danger" style="font-weight:600;" name="approveDN" value="Cancel" onclick="approveCreditnote(<?=$crdid?>,<?=$srch_head?>,<?=$status?>,3)">
		    			    				</div>
		    		    					<div class="col-md-2" align="right" style="padding: 0px;">
		    			    					<input type="button" class="btn btn-success" style="font-weight:600;" name="approveDN" value="Final Approve" onclick="approveCreditnote(<?=$crdid?>,<?=$srch_head?>,<?=$status?>,1)">
		    			    				</div>
		    		    				</div>
		    		    			</form>					    			
		    		    		</td>
		    		    	</tr>
		    	    	<?php }
				    }else{ ?>
				    	<tr>
				    		<td colspan="11" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php } ?>
			    </tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}

		function approveCreditnote(crdid,srch_head,custs,sts){
			var narr='';
			if(custs==-1)narr=$("#narr2").val();
			else if(custs==2)narr=$("#narr3").val();
			var ststxt='';
			if(custs==-1 && narr==""){
				$("#errormsg").html("! Narration 2 Required");
				$("#errordiv").show();
				$("#narr2").focus();
				return false;
			}else if(custs==2 && narr==""){
				$("#errormsg").html("! Narration 3 Required");
				$("#errordiv").show();
				$("#narr3").focus();
				return false;
			}else{
				$("#errormsg").html("");
				$("#errordiv").hide();
				if(sts==2)ststxt="Initially Approve";
				else if(sts==1)ststxt="Finally Approve";
				else if(sts==3)ststxt="Cancel";
				var isconfirm=confirm("Are you sure to "+ststxt+" the Credit Note ?");
				if(isconfirm==true){
					$.ajax({
						url: "util.php",
						type: "POST",
						data: {action : "CdnApproval",crdid:crdid,srch_head:srch_head,narr:narr,custs:custs,sts:sts},
						success: function(res){
						    $(".modal-body").html(res);
						}
					});
				}	
			}			
		}

		$('#myModal').on('hide.bs.modal', function () {
		  	//hidden.bs.modal
		  	location.reload();
		});
	</script>
	<?php
}
else if($action=="invoicedtl"){
	$dispatchid = $_REQUEST['invid'];
	$disquery=$db->getRecordsfromDatabase("*","crmwtp_dispatch_details","id=$dispatchid","","");
	$disitmqry=$db->getRecordsfromDatabase("material_id,dispatch_qty","crmwtp_dispatch_items","dispatch_id=$dispatchid","id DESC","");
	$disitemcnt=$disitmqry->num_rows;
	if($disitemcnt>0){
    	while($disrec=$disquery->fetch_assoc()){
    		$cust_id=$disrec['customer'];
    		$do_id=$disrec['do_id'];
    		$so_no=$disrec['so_no'];
    		$invoice_no=$disrec['invoice_no'];
    		$invoice_date=$disrec['invoice_date'];
    		$format_invoice_date=date("d M Y",strtotime($invoice_date));
    		$challan_no=$disrec['challan_no'];
    		$challan_date=$disrec['challan_date'];
    		$format_challan_date=date("d M Y",strtotime($challan_date));
    		$total_amt=$disrec['challan_amount'];
    		$total_amt_frmt=number_format((float)$total_amt, 2, '.', '');

    		$transporter=$disrec['transporter'];
    		$lr_no=$disrec['lr_no'];
    		$vehicle_no=$disrec['vehicle_no'];
    		$mode=$disrec['mode'];
    		$driver_name=$disrec['driver_name'];
    		$driver_contno=$disrec['driver_contno'];

    		$status=$disrec['dispatch_status'];//3:Factory Approval
    		$created_by=$disrec['created_by'];
    		$approved_by_id=$disrec['approved_by_id'];
    		if($status==3){
    			$stname="Both Finance & Factory Approved";
    			$ststyle="success";
    		}else if($status==2){
    			$stname="! Cancelled";
    			$ststyle="danger";
    		}else{
    			$stname="Only Finance Approved";
    			$ststyle="warning";
    		}

    		$po_id=$db->shownamefromidAlt("po_id","crmwtp_solist","id=$do_id");
    		$company_address=$db->shownamefromidAlt("company_address","crmwtp_po_details","id=$po_id");
    		$head_id=$db->shownamefromidAlt("subtype","crmwtp_po_details","id=$po_id");
    		$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$head_id");
    		$to_org_id=$db->shownamefromidAlt("organisation","crmwtp_po_details","id=$po_id");
    		$compdtlqry=$db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no","pur_address","id=$company_address AND org_id=$to_org_id AND addrss_type='Billing Address'","","");
    		while($compdtlrec=$compdtlqry->fetch_assoc()){
    			$sid=$compdtlrec['sid'];
    			$addrs_1=$compdtlrec['addrs_1'];
    			$addrs_2=$compdtlrec['addrs_2'];
    			$addrs_3=$compdtlrec['addrs_3'];
    			$gst_no=$compdtlrec['gst_no'];
    		}
    		$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");

    		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
    		$custdtlqry=$db->getRecordsfromDatabase("companynm,bilstate,gstin,biladd,bilcity,bilzip,bilcntry","fin_customers","id=$cust_id","","");
    		while($custdtlrec=$custdtlqry->fetch_assoc()){
    			$companynm=$custdtlrec['companynm'];
    			$bilstate=$custdtlrec['bilstate'];
    			$gstin=$custdtlrec['gstin'];
    			$biladd=$custdtlrec['biladd'];
    			$bilcity=$custdtlrec['bilcity'];
    			$bilzip=$custdtlrec['bilzip'];
    			$bilcntry=$custdtlrec['bilcntry'];
    		}
    		$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
    		
    	}
    } ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload.php">
    				<input type="hidden" name="action" value="inv_detail">
    				<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="inv_detail">
    				<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="4"><strong>Dispatch Details</strong></td></tr>
				<tr>
					<td>
						<!-- <strong>Head : </strong><?=$subtypenm?><br> -->
						<strong>Invoice No : </strong><?=$invoice_no?><br>
						<strong>Challan No : </strong><?=$challan_no?><br>
						<strong>SO No : </strong><?=$so_no?><br>
						<strong>Invoice Date : </strong><?=$format_invoice_date?><br>
						<strong>Challan Date : </strong><?=$format_challan_date?><br>
						<strong>Entered By : </strong><?=$fullname?>
					</td>
					<td>
						<strong>Transporter : </strong><?=$transporter?><br>
						<strong>LR No : </strong><?=$lr_no?><br>
						<strong>Vehicle No : </strong><?=$vehicle_no?><br>
						<strong>Mode : </strong><?=$mode?><br>
						<strong>Driver Name : </strong><?=$driver_name?><br>
						<strong>Driver No : </strong><?=$driver_contno?>
					</td>
					<td>
						<strong>Organisation</strong><br>
						<?=$organisation?><br><?=$addrs_1?><br>
						<?=$addrs_2?><br><?=$addrs_3?>, <?=$orgstatename?><br>
						<strong>GST No : </strong><?=$gst_no?>
					</td>
					<td>
						<strong>Customer/Company</strong><br>
						<?=$companynm?><br><?=$biladd?><br>
						<?=$bilcity?>-<?=$bilzip?><br>
						<?=$custstname?>, <?=$bilcntry?><br>
						<strong>GST No : </strong><?=$gstin?>
					</td>
					
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="15%" align="center">Particulars</th>
						<th width="8%" align="center">HSN</th>
						<th width="8%" class="alright">Quantity Returned</th>
						<th width="6%" align="center">UOM</th>
						<th width="8%" class="alright">Rate per Quantity</th>
						<th width="10%" class="alright">Taxable Value</th>
						<th width="10%" class="alright">IGST</th>
						<th width="10%" class="alright">CGST</th>
						<th width="10%" class="alright">SGST</th>
						<th width="10%" class="alright">Amount</th>
					</tr>
				</thead>
				<tbody>	
					<?php 
					$sl = 0;
					$tot_qnt=0;

					if($disitemcnt>0){
						$tot_taxable=0;
						$tot_igst=0;
						$tot_cgst=0;
						$tot_sgst=0;
				    	while($disitemrec=$disitmqry->fetch_assoc()){
				    		//$id=$disitemrec['id'];
				    		//$creditnote_id=$disitemrec['creditnote_id'];
				    		$mat_id=$disitemrec['material_id'];
				    		$model_name=$db->shownamefromidAlt("model_name","crmwtp_product_details","id=$mat_id");
				    		$dispqnty=$disitemrec['dispatch_qty'];

				    		$itmdtlqry=$db->getRecordsfromDatabase("uom,hsn,rate,igst,cgst,sgst","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id","","");
				    		while($itmdtlrec=$itmdtlqry->fetch_assoc()){
				    			$uom=$itmdtlrec['uom'];
				    			$hsn=$itmdtlrec['hsn'];
				    			$rate_per_qty=$itmdtlrec['rate'];
				    			$igst=$itmdtlrec['igst'];
				    			$cgst=$itmdtlrec['cgst'];
				    			$sgst=$itmdtlrec['sgst'];
				    		}

				    		$tot_taxable+=$disp_qty_amt=$rate_per_qty*$dispqnty;

				    		//$igst=$disitemrec['igst'];
				    		if($igst>0){
				    			$igst_amnt=($igst/100)*$disp_qty_amt;
				    			$tot_igst+=$igst_amnt=number_format((float)$igst_amnt, 2, '.', '');
				    		}else $igst_amnt='0.00';
				    		//$cgst=$disitemrec['cgst'];
				    		if($cgst>0){
				    			$cgst_amnt=($cgst/100)*$disp_qty_amt;
				    			$tot_cgst+=$cgst_amnt=number_format((float)$cgst_amnt, 2, '.', '');
				    		}else $cgst_amnt='0.00';
				    		//$sgst=$disitemrec['sgst'];
				    		if($sgst>0){
				    			$sgst_amnt=($sgst/100)*$disp_qty_amt;
				    			$tot_sgst+=$sgst_amnt=number_format((float)$sgst_amnt, 2, '.', '');
				    		}else $sgst_amnt='0.00';
				    		$tottax=$igst_amnt+$cgst_amnt+$sgst_amnt;
				    		$total=$disp_qty_amt+$tottax;
				    		$total=number_format((float)$total, 2, '.', '');
				    		$tot_qnt+=$total;
				    		$sl++;
				    		?>
				    		<tr>
				    			<td><?=$sl?></td>
				    			<td><?=$model_name?></td>
				    			<td><?=$hsn?></td>
				    			<td class="alright"><?=$dispqnty?></td>
				    			<td><?=$uom?></td>
				    			<td class="alright">&#8377;<?=$rate_per_qty?></td>
				    			<td class="alright">&#8377;<?=$disp_qty_amt?></td>
				    			<td class="alright">
				    				&#8377;<?php if($igst>0)echo $igst_amnt."<br>@".(int)$igst."%";
				    				else echo $igst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($cgst>0)echo $cgst_amnt."<br>@".(int)$cgst."%";
				    				else echo $cgst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($sgst>0)echo $sgst_amnt."<br>@".(int)$sgst."%";
				    				else echo $sgst; ?>
				    			</td>
				    			<td class="alright">&#8377;<?=$total?></td>
				    		</tr>
				    		<?php
				    	}
				    	$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
				    	$tot_taxable=number_format((float)$tot_taxable, 2, '.', '');
				    	$tot_igst=number_format((float)$tot_igst, 2, '.', '');
				    	$tot_cgst=number_format((float)$tot_cgst, 2, '.', '');
				    	$tot_sgst=number_format((float)$tot_sgst, 2, '.', '');
				    	$tot_qnt_frmt=number_format((float)$tot_qnt, 2, '.', '');
				    	$tot_gst=number_format((float)$tot_gst, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="6" class="alright"><strong>Total</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_igst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_cgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_sgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10" class="alright"><strong>Total Taxable</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10" class="alright"><strong>Total GST</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_gst?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10" class="alright"><strong>Total Amount</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="11">
				    			<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
				    			  	<strong><?=$stname?></strong>
				    			</div>
				    		</td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="11" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php } ?>
			    </tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}
	</script>
	<?php
}
else if($action=="epcinvoicedtl"){
	$dispatchid = $_REQUEST['invid'];
	$unique_id=$db->shownamefromidAlt("unique_id","prj_billprint","id=$dispatchid");

	$disquery=$db->getRecordsfromDatabase("*","prj_billprint","id=$dispatchid","","");
	$disitmqry=$db->getRecordsfromDatabase("bms_desc,total_unit,rate,igst,cgst,sgst,gst_val,amount","prj_amt_details","unique_id=$unique_id","id ASC","");
	$disitemcnt=$disitmqry->num_rows;
	if($disitemcnt>0){
    	while($disrec=$disquery->fetch_assoc()){
    		$client_name=$disrec['client_name'];
    		$orgn=$disrec['orgn'];
    		$billing_from=$disrec['billing_from'];
    		$invoice_no=$disrec['inv_no'];
    		$invoice_date=$disrec['ins_date'];
    		$format_invoice_date=date("d M Y",strtotime($invoice_date));
    		$status=$disrec['second_approve_status'];
    		$created_by=$disrec['prprd_by_id'];
    		if($status==1){
    			$stname="Final Approved";
    			$ststyle="success";
    		}else{
    			$stname="Pending";
    			$ststyle="warning";
    		}
    		$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=12");
    		$compdtlqry=$db->getRecordsfromDatabase("addrs_1,addrs_2,addrs_3,gst_no","pur_address","org_id=$orgn AND addrss_type='Billing Address' AND sid=$billing_from","","");
    		while($compdtlrec=$compdtlqry->fetch_assoc()){
    			$addrs_1=$compdtlrec['addrs_1'];
    			$addrs_2=$compdtlrec['addrs_2'];
    			$addrs_3=$compdtlrec['addrs_3'];
    			$gst_no=$compdtlrec['gst_no'];
    		}

    		$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$billing_from");

    		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
    		$custdtlqry=$db->getRecordsfromDatabase("companynm,bilstate,gstin,biladd,bilcity,bilzip,bilcntry","fin_customers","companynm='$client_name'","","");
    		while($custdtlrec=$custdtlqry->fetch_assoc()){
    			$companynm=$custdtlrec['companynm'];
    			$bilstate=$custdtlrec['bilstate'];
    			$gstin=$custdtlrec['gstin'];
    			$biladd=$custdtlrec['biladd'];
    			$bilcity=$custdtlrec['bilcity'];
    			$bilzip=$custdtlrec['bilzip'];
    			$bilcntry=$custdtlrec['bilcntry'];
    		}
    		$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgn");
    		
    	}
    } ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload.php">
    				<input type="hidden" name="action" value="epcinvdetail">
    				<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="epcinvdetail">
    				<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    <style type="text/css">
    	.fixdd{width: 33%;word-wrap: break-word;vertical-align: top;}
    </style>
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="3"><strong>Dispatch Details</strong></td></tr>
				<tr>
					<td>
						<strong>Head : </strong><?=$subtypenm?><br>
						<strong>Invoice No : </strong><?=$invoice_no?><br>
						<strong>Invoice Date : </strong><?=$format_invoice_date?><br>
						<strong>Entered By : </strong><?=$fullname?>
					</td>
					<td class="fixdd">
						<strong>Organisation</strong><br>
						<?=$organisation?><br><?=$addrs_1?><br>
						<?=$addrs_2?><br><?=$addrs_3?>, <?=$orgstatename?><br>
						<strong>GST No : </strong><?=$gst_no?>
					</td>
					<td class="fixdd">
						<strong>Customer/Company</strong><br>
						<?=$companynm?><br><?=$biladd?><br>
						<?=$bilcity?>-<?=$bilzip?><br>
						<?=$custstname?>, <?=$bilcntry?><br>
						<strong>GST No : </strong><?=$gstin?>
					</td>
					
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="20%" align="center">Particulars</th>
						<th width="8%" class="alright">Quantity</th>
						<th width="8%" class="alright">Rate per Quantity</th>
						<th width="11%" class="alright">Taxable Value</th>
						<th width="11%" class="alright">IGST</th>
						<th width="11%" class="alright">CGST</th>
						<th width="11%" class="alright">SGST</th>
						<th width="15%" class="alright">Amount</th>
					</tr>
				</thead>
				<tbody>	
					<?php 
					$sl = 0;
					$tot_qnt=0;
					if($disitemcnt>0){
						$tot_taxable=0;
						$tot_igst=0;
						$tot_cgst=0;
						$tot_sgst=0;
				    	while($disitemrec=$disitmqry->fetch_assoc()){
				    		$model_name=$disitemrec['bms_desc'];
				    		$dispqnty=$disitemrec['total_unit'];
			    			$uom=$disitemrec['uom'];
			    			$hsn=$disitemrec['hsn'];
			    			$rate_per_qty=$disitemrec['rate'];
			    			$igst=$disitemrec['igst'];
			    			$cgst=$disitemrec['cgst'];
			    			$sgst=$disitemrec['sgst'];
			    			$tottax=$disitemrec['gst_val'];
			    			$total=$disitemrec['amount'];
				    		$tot_taxable+=$disp_qty_amt=$rate_per_qty*$dispqnty;
				    		if($igst>0){
				    			$igst_amnt=($igst/100)*$disp_qty_amt;
				    			$tot_igst+=$igst_amnt=number_format((float)$igst_amnt, 2, '.', '');
				    		}else $igst_amnt='0.00';
				    		if($cgst>0){
				    			$cgst_amnt=($cgst/100)*$disp_qty_amt;
				    			$tot_cgst+=$cgst_amnt=number_format((float)$cgst_amnt, 2, '.', '');
				    		}else $cgst_amnt='0.00';
				    		if($sgst>0){
				    			$sgst_amnt=($sgst/100)*$disp_qty_amt;
				    			$tot_sgst+=$sgst_amnt=number_format((float)$sgst_amnt, 2, '.', '');
				    		}else $sgst_amnt='0.00';
				    		$total=number_format((float)$total, 2, '.', '');
				    		$tot_qnt+=$total;
				    		$sl++;
				    		?>
				    		<tr>
				    			<td><?=$sl?></td>
				    			<td><?=$model_name?></td>
				    			<td class="alright"><?=$dispqnty?></td>
				    			<td class="alright">&#8377;<?=$rate_per_qty?></td>
				    			<td class="alright">&#8377;<?=$disp_qty_amt?></td>
				    			<td class="alright">
				    				&#8377;<?php if($igst>0)echo $igst_amnt."<br>@".(int)$igst."%";
				    				else echo $igst_amnt; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($cgst>0)echo $cgst_amnt."<br>@".(int)$cgst."%";
				    				else echo $cgst_amnt; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($sgst>0)echo $sgst_amnt."<br>@".(int)$sgst."%";
				    				else echo $sgst_amnt; ?>
				    			</td>
				    			<td class="alright">&#8377;<?=$total?></td>
				    		</tr>
				    		<?php
				    	}
				    	$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
				    	$tot_taxable=number_format((float)$tot_taxable, 2, '.', '');
				    	$tot_igst=number_format((float)$tot_igst, 2, '.', '');
				    	$tot_cgst=number_format((float)$tot_cgst, 2, '.', '');
				    	$tot_sgst=number_format((float)$tot_sgst, 2, '.', '');
				    	$tot_qnt_frmt=number_format((float)$tot_qnt, 2, '.', '');
				    	$tot_gst=number_format((float)$tot_gst, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="4" class="alright"><strong>Total</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_igst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_cgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_sgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="8" class="alright"><strong>Total Taxable</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="8" class="alright"><strong>Total GST</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_gst?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="8" class="alright"><strong>Total Amount</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="9">
				    			<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
				    			  	<strong><?=$stname?></strong>
				    			</div>
				    		</td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="9" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php } ?>
			    </tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}
	</script>
	<?php
}
else if($action=="custlist4ledger"){
	//print_r($_REQUEST);
	$cstmrtype = $_REQUEST['cstmrtype'];
	$custid = $_REQUEST['custid'];
	$orgns = $_REQUEST['orgns'];
	$fmdate = $_REQUEST['fdts'];
	$fdts=date("Y-m-d",strtotime($fmdate));
	$todate = $_REQUEST['tdts'];
	$tdts=date("Y-m-d",strtotime($todate));
	if(isset($cstmrtype) && $cstmrtype!="")$typstmt="AND cstmrtype='$cstmrtype'";
	else $typstmt="";
	if(isset($custid) && $custid!="")$idstmt="AND id=$custid";
	else $idstmt="";
	$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

	$custqry=$db->getRecordsfromDatabase("id,companynm,cstmrtype,gstin,workph","fin_customers","group_type=5 $idstmt $typstmt AND group_subtype=11 AND id IN(SELECT a.customer FROM crmwtp_dispatch_details a RIGHT JOIN crmwtp_po_details b ON a.so_no=b.ref_id WHERE a.invoice_no!='' AND a.dispatch_status=3 AND b.organisation=$orgns 
		UNION 
		SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=11 AND orgnsn=$orgns
		UNION 
		SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=11
		UNION 
		SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=11 AND b.org_id=$orgns
		UNION 
		SELECT e.clientnm FROM fin_payment_entry_collection e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.trnscto='Collection' AND f.pay_approval_stat='2' AND e.debtor_typ=11
		UNION 
		SELECT e.particlr FROM fin_payment_entry_others e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.trnscto='Others' AND f.pay_approval_stat='2' AND e.othrhd=11
	)","companynm ASC","");
	$credcnt=$custqry->num_rows;
	?>
	<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
		<form id="cfr_frm" method="POST" action="cust_ledg_stmt.php">
			<input type="hidden" id="from_date" name="from_date" value="<?=$fdts?>">
			<input type="hidden" id="to_date" name="to_date" value="<?=$tdts?>">
			<input type="hidden" id="orgns" name="orgns" value="<?=$orgns?>">
			<input type="hidden" id="cust_id" name="cust_id">
		</form>

		<form method="POST" id="excelpdfrm2">
			<input type="hidden" name="action" value="custledgstmt">
			<input type="hidden" id="organisation_id2" name="organisation_id" value="">
			<input type="hidden" id="frm_date2" name="frm_date" value="">
			<input type="hidden" id="t_date2" name="t_date" value="">
			<input type="hidden" id="c_id2" name="c_id" value="">
		</form>

		<script type="text/javascript">//$('#mdfr').DataTable();</script>
		<table class="table table-hover table-bordered" id="mdfr" width="100%">
		    <thead>
		    	<tr>
		    	    <td colspan="4" align="center">
		    	        <strong>Period : </strong><?=$fmdate?> to <?=$todate?>
		    	    </td>
		    	    <td colspan="4" align="center">
		    	        <strong>Organisation : </strong><?=$orgnname?>
		    	    </td>
		    	</tr>
				<tr class="info">
					<th>S/N</th>
					<th>Customer/ Company Name</th>
					<th>Type</th>
					<th>GSTIN</th>
					<!-- <th>Phone No</th> -->
					<th style="text-align: right;">Opening Balance</th>
					<th style="text-align: right;">Total Debit</th>
					<th style="text-align: right;">Total Credit</th>
					<th style="text-align: right;">Closing Balance</th>
				</tr>
		    </thead>
		    <tbody>
				<?php

				if($credcnt>0){
					$sl=0;
					$all_obamnt=0;
					$all_dramnt=0;
					$all_cramnt=0;
					$all_cbamnt=0;
			    	while($custrec=$custqry->fetch_assoc()){
			    		$id=$custrec['id'];
			    		$en_ledgdtls=$db->getLedgerstatement($fdts,$tdts,$orgns,$id);
			    		$ledgdtls=json_decode($en_ledgdtls,true);
			    		$all_obamnt+=$opnbalamt=$ledgdtls['ob'];
			    		//echo"<br>opnbalamt=".$opnbalamt;exit();
			    		
			    		$totdebamnt=0;
			    		$totcredamnt=0;
			    		if(isset($ledgdtls['filter_ledg_array'])){
			    			$filter_ledg_array=$ledgdtls['filter_ledg_array'];
			    			foreach($filter_ledg_array as $fla){
			    				$totdebamnt+=$fla['dr'];
			    				$totcredamnt+=$fla['cr'];
			    			}
			    		}
				    	
				    	$all_dramnt+=$totdebamnt;
				    	$all_cramnt+=$totcredamnt;	

			    		$companynm=$custrec['companynm'];
			    		$companynm=ucwords(strtolower($companynm));
			    		$cstmrtype=$custrec['cstmrtype'];
			    		$workph=$custrec['workph'];
			    		$gstin=$custrec['gstin'];
			    		//$opnbalamt=$db->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$id AND opnbalfor='Manufacture Debtors' AND orgnsn=$orgns");
			    		// $totdebamnt=$db->shownamefromidAlt("SUM(a.challan_amount)","crmwtp_dispatch_details a RIGHT JOIN crmwtp_po_details b ON a.so_no=b.ref_id","a.customer=$id AND a.invoice_date BETWEEN '$fdts' AND '$tdts' AND b.organisation=$orgns");
			    		// $totcredamnt=$db->shownamefromidAlt("SUM(total_amt)","credit_notes","cust_id=$id AND return_date BETWEEN '$fdts' AND '$tdts' AND to_org_id=$orgns");
			    		// if($opnbalamt=="")$opnbalamt='0.00';
			    		// if($totdebamnt=="")$totdebamnt='0.00';
			    		// if($totcredamnt=="")$totcredamnt='0.00';
			    		$all_cbamnt+=$balance=$opnbalamt+$totcredamnt-$totdebamnt;
			    		$totdebamnt=number_format((float)$totdebamnt, 2, '.', '');
			    		$totcredamnt=number_format((float)$totcredamnt, 2, '.', '');
			    		$balance=number_format((float)$balance, 2, '.', '');			    		
			    		$sl++;
			    		?>
			    		<tr>
			    			<td><?=$sl?></td>
			    			<td><a onclick="showledger(<?=$id?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?=$companynm?></a></td>
			    			<td><?=$cstmrtype?></td>
			    			<td><?=$gstin?></td>
			    			<!-- <td><?=$workph?></td> -->
			    			<td align="right">&#8377;<?=$opnbalamt?></td>
			    			<td align="right">&#8377;<?=$totdebamnt?></td>
			    			<td align="right">&#8377;<?=$totcredamnt?></td>
			    			<td align="right">&#8377;<?=$balance?></td>
			    		</tr>
			    		<?php
			    		
			    	}
			    	$all_obamnt=number_format((float)$all_obamnt, 2, '.', '');
			    	$all_dramnt=number_format((float)$all_dramnt, 2, '.', '');
			    	$all_cramnt=number_format((float)$all_cramnt, 2, '.', '');
			    	$all_cbamnt=number_format((float)$all_cbamnt, 2, '.', '');
			    	?>
			    	<tr>
			    		<td colspan="4" align="right"><strong>TOTAL</strong></td>
			    		<td align="right">&#8377;<strong><?=$all_obamnt?></strong></td>
			    		<td align="right">&#8377;<strong><?=$all_dramnt?></strong></td>
			    		<td align="right">&#8377;<strong><?=$all_cramnt?></strong></td>
			    		<td align="right">&#8377;<strong><?=$all_cbamnt?></strong></td>
			    	</tr>
			    <?php } ?>
			</tbody>
		</table>
	</div>
	<?php
}
else if($action=="custoptions"){
	$cstmrtype = $_REQUEST['cstmrtype'];
	$custid = $_REQUEST['custid'];
	$orgns = $_REQUEST['orgns'];
	$fdts = $_REQUEST['fdts'];
	$fdts=date("Y-m-d",strtotime($fdts));
	$tdts = $_REQUEST['tdts'];
	$tdts=date("Y-m-d",strtotime($tdts));
	if($cstmrtype!="")$typstmt="AND cstmrtype='$cstmrtype'";
	else $typstmt="";
	$custqry=$db->getRecordsfromDatabase("id,companynm","fin_customers","group_type=5 $typstmt AND group_subtype=11 AND id IN(SELECT a.customer FROM crmwtp_dispatch_details a RIGHT JOIN crmwtp_po_details b ON a.so_no=b.ref_id WHERE a.invoice_no!='' AND a.dispatch_status=3 AND b.organisation=$orgns 
		UNION 
		SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=11 AND orgnsn=$orgns
		UNION 
		SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=11
		UNION 
		SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=11 AND b.org_id=$orgns
		UNION 
		SELECT e.clientnm FROM fin_payment_entry_collection e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.trnscto='Collection' AND f.pay_approval_stat='2' AND e.debtor_typ=11
		UNION 
		SELECT e.particlr FROM fin_payment_entry_others e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.trnscto='Others' AND f.pay_approval_stat='2' AND e.othrhd=11
	)","companynm ASC","");
	$credcnt=$custqry->num_rows;

	if($credcnt>0){
		?>
		<select name="custid" id="custid" class="form-control" onchange="userfilter()">
			<option value="">Select Customer</option><?php
			$sl=0;
	    	while($custrec=$custqry->fetch_assoc()){
	    		$id=$custrec['id'];
	    		$companynm=$custrec['companynm'];
	    		$companynm=ucwords(strtolower($companynm));
	    		if($custid==$id)$sell="selected";
	    		else $sell="";
	    		?>
	    		<option value="<?=$id?>" <?=$sell?>><?=$companynm?></option>
	    		<?php
	    	}
    	?></select><?php
    }
}
else if($action=="epccustoptions"){
	//$cstmrtype = $_REQUEST['cstmrtype'];
	//$custid = $_REQUEST['custid'];
	$orgns = $_REQUEST['orgns'];
	//$fdts = $_REQUEST['fdts'];
	//$fdts=date("Y-m-d",strtotime($fdts));
	//$tdts = $_REQUEST['tdts'];
	//$tdts=date("Y-m-d",strtotime($tdts));
	//if($cstmrtype!="")$typstmt="AND cstmrtype='$cstmrtype'";
	//else $typstmt="";

	$custqry=$db->getRecordsfromDatabase("id,companynm","fin_customers","group_type=5 AND group_subtype=12 AND (id IN(		 
			SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=12 AND orgnsn=$orgns
			UNION 
			SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=12
			UNION 
			SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=12 AND b.org_id=$orgns
			UNION 
			SELECT e.clientnm FROM fin_payment_entry_collection e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.trnscto='Collection' AND f.pay_approval_stat='2' AND e.debtor_typ=12
			UNION 
			SELECT e.particlr FROM fin_payment_entry_others e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.trnscto='Others' AND f.pay_approval_stat='2' AND e.othrhd=12
			) OR companynm IN(
			SELECT client_name FROM prj_billprint WHERE first_approve_status='1' AND second_approve_status='1' AND client_name!='' AND orgn=$orgns)
		)","companynm ASC","");
	$credcnt=$custqry->num_rows;

	if($credcnt>0){
		?>
		<select name="custid" id="custid" class="form-control" onchange="userfilter()">
			<option value="">Select Customer</option><?php
			$sl=0;
	    	while($custrec=$custqry->fetch_assoc()){
	    		$id=$custrec['id'];
	    		$companynm=$custrec['companynm'];
	    		$companynm=ucwords(strtolower($companynm));
	    		if($custid==$id)$sell="selected";
	    		else $sell="";
	    		?>
	    		<option value="<?=$id?>" <?=$sell?>><?=$companynm?></option>
	    		<?php
	    	}
    	?></select><?php
    }
}
else if($action=="expdtl"){
	$ustype = $_REQUEST['ustype'];
	$expid = $_REQUEST['expid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry=$db->getRecordsfromDatabase("*","exp_journal_expenditure","journal_id=$expid","","");
	$crednoteqry=$db->getRecordsfromDatabase("*","exp_journal_entry","id=$expid","","");
	$credcnt=$creditqry->num_rows;

	if($credcnt>0){
    	while($crenoterec=$crednoteqry->fetch_assoc()){
    		$exp_no=$crenoterec['ref_no'];
    		if($exp_no=="")$cnno="XXXXXXXXXXXX";
    		else $cnno=$exp_no;    		
    		$exp_shtno=$crenoterec['shtno'];
    		$exp_for_id=$crenoterec['employee_name'];
    		$narration=$crenoterec['msg'];
    		$return_date=$crenoterec['dt'];
    		$to_org_id=$crenoterec['organisation'];
    		$projectid=$crenoterec['project'];
    		//$subproject=$crenoterec['subproject'];
    		$status=$crenoterec['finl_aprvl'];
    		$created_by=$crenoterec['entered_by'];
    		$format_return_date=date("d M Y",strtotime($return_date));
    		if($status==1){
    			$stname="Approved";
    			$ststyle="success";
    		}else if($status==0){
    			$stname="! Pending";
    			$ststyle="warning";
    		}

    		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
    		$exp_for_empname=$db->shownamefromidAlt("fullname","mstr_emp","id=$exp_for_id");
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
    		$pname=$db->shownamefromidAlt("pname","prj_project","id=$projectid");
    	}
    } ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload.php">
    				<input type="hidden" name="action" value="suppexpdtl">
    				<input type="hidden" name="expid" value="<?=$expid?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="suppexpdtl">
    				<input type="hidden" name="expid" value="<?=$expid?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="2"><strong>Expense Details</strong></td></tr>
				<tr>
					<td>
						<strong>Reference No : </strong><?=$cnno?><br>
						<strong>Exp Sheet No : </strong><?=$exp_shtno?><br>
						<strong>Expense Date : </strong><?=$format_return_date?><br>
						<strong>Entered By : </strong><?=$fullname?><br>
					</td>
					<td>
						<strong>Organisation : </strong><?=$organisation?><br>
						<strong>Project : </strong><?=$pname?><br>
						<strong>Expense For : </strong><?=$exp_for_empname?>
					</td>					
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="80%" align="center">Manufacture Debtor</th>
						<th width="15%" class="alright">Amount</th>
					</tr>
				</thead>
				<tbody>	
					<?php 
					$sl = 0;
					$tot_qnt=0;

					if($credcnt>0){
						$tot_amnt=0;
				    	while($creditrec=$creditqry->fetch_assoc()){
				    		$id=$creditrec['id'];
				    		$expense_reasons=$creditrec['expense_reasons'];
				    		$suppid=$creditrec['expense_reasons_subgroup'];
				    		$supplier_name=$db->shownamefromidAlt("companynm","fin_customers","id=$suppid");
				    		$tot_amnt+=$amount=$creditrec['amount'];
				    		$amount=number_format((float)$amount, 2, '.', '');
				    		$sl++;
				    		?>
				    		<tr>
				    			<td><?=$sl?></td>
				    			<td><?=$supplier_name?></td>
				    			<td class="alright">&#8377;<?=$amount?></td>
				    		</tr>
				    		<?php
				    	}
				    	//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
				    	$tot_amnt=number_format((float)$tot_amnt, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="2" class="alright"><strong>Total</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_amnt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="3"><strong>Narration : </strong><?=$narration?></td>
				    	</tr>
				    	<tr>
				    		<td colspan="3">
				    			<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
				    			  	<strong><?=$stname?></strong>
				    			</div>
				    		</td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="3" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php } ?>
			    </tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}
	</script>
	<?php
}
else if($action=="pmtdtl"){
	$ustype = $_REQUEST['ustype'];
	$pmtid = $_REQUEST['pmtid'];
	$trnscto=$db->shownamefromidAlt("trnscto","fin_payment_entry","id=$pmtid");
	if($trnscto=='Others'){
		$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS suplrnm,a.preqnum AS ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=$ustype","","");
	}
	else if($trnscto=='Collection'){
		$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.clientnm AS suplrnm,a.preqnum AS ponum, d.upload_by, d.upload_dt, c.pr_num, c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.debtor_typ=$ustype","","");
	}

	
	//$crednoteqry=$db->getRecordsfromDatabase("*","fin_payment_entry","id=$pmtid","","");
	$pdtcnt=$pdtlqry->num_rows;
	//echo"<br>pdtcnt=".$pdtcnt;
	if($pdtcnt>0){
    	while($pdtlrec=$pdtlqry->fetch_assoc()){
    		//echo"<pre>";print_r($pdtlrec);echo"</pre>";
    		$orgnsn_name=$pdtlrec['orgnsn_name'];
    		$bankacc_id=$pdtlrec['bankacc_id'];
    		$suplrnm=$pdtlrec['suplrnm'];
    		$ponum=$pdtlrec['ponum'];
    		$upload_by=$pdtlrec['upload_by'];
    		$upload_dt=$pdtlrec['upload_dt'];
    		$pr_num=$pdtlrec['pr_num'];
    		$account_num=$pdtlrec['account_num'];
    		$transac_type=$pdtlrec['transac_type'];
    		$transac_amt=$pdtlrec['transac_amt'];
    		$transac_dt=$pdtlrec['transac_dt'];
    		$payee_name=$pdtlrec['payee_name'];
    		$reference=$pdtlrec['pmt_no'];
    		$dscrptn=$pdtlrec['dscrptn'];
    		$transac_dt=date("d-m-Y",strtotime($transac_dt));
    		$upload_dt=date("d-m-Y",strtotime($upload_dt));

    		$accnm=$db->shownamefromidAlt("accnm","fin_bankaccount","id=$bankacc_id");
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgnsn_name");
    		$supplier_name=$db->shownamefromidAlt("companynm","fin_customers","id=$suplrnm");
    		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$upload_by");
    	}
    } ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload.php">
    				<input type="hidden" name="action" value="pmtdtl">
    				<input type="hidden" name="pmtid" value="<?=$pmtid?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="pmtdtl">
    				<input type="hidden" name="pmtid" value="<?=$pmtid?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="2"><strong>Payment Details</strong></td></tr>
				<tr>
					<td>
						<strong>Reference No : </strong><?=$reference?><br>
						<strong>PO No : </strong><?=$ponum?><br>
						<strong>PR No : </strong><?=$pr_num?><br>
						<strong>Transaction Type : </strong><?=$transac_type?><br>
						<strong>Transaction Amount : </strong><?=$transac_amt?><br>
						<strong>Transaction Date : </strong><?=$transac_dt?><br>
						<strong>Description : </strong><?=$dscrptn?><br>						
					</td>
					<td>
						<strong>Organisation : </strong><?=$organisation?><br>
						<strong>Supplier Name : </strong><?=$supplier_name?><br>
						<strong>Payee Name : </strong><?=$payee_name?><br>
						<strong>Bank Name : </strong><?=$accnm?><br>						
						<strong>Account No : </strong><?=$account_num?><br>
						<strong>Statement Uploaded On : </strong><?=$upload_dt?><br>
						<strong>Statement Uploaded By : </strong><?=$fullname?><br>
					</td>					
				</tr>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}
	</script>
	<?php
}
else if($action=="adjdtl"){
	$adjid = $_REQUEST['adjid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry=$db->getRecordsfromDatabase("*","adjustment_entry_details","adj_id=$adjid","","");
	$crednoteqry=$db->getRecordsfromDatabase("*","adjustment_entry","id=$adjid","","");
	$credcnt=$creditqry->num_rows;

	if($credcnt>0){
    	while($crenoterec=$crednoteqry->fetch_assoc()){
    		$adj_no=$crenoterec['adj_no'];
    		if($adj_no=="")$cnno="XXXXXXXXXXXX";
    		else $cnno=$adj_no;    		
    		$enterby=$crenoterec['enterby'];
    		$org_id=$crenoterec['org_id'];
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$org_id");
    		$descp=$crenoterec['descp'];
    		$status=$crenoterec['status'];
    		$entry_date=$crenoterec['entry_date'];
    		$format_entry_date=date("d M Y",strtotime($entry_date));    		
    		
    		if($status==1){
    			$stname="Approved";
    			$ststyle="success";
    		}else if($status==0){
    			$stname="! Pending";
    			$ststyle="warning";
    		}
    	}
    } ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload.php">
    				<input type="hidden" name="action" value="suppadjdtl">
    				<input type="hidden" name="adjid" value="<?=$adjid?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="suppadjdtl">
    				<input type="hidden" name="adjid" value="<?=$adjid?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="2"><strong>Adjustment Entry Details</strong></td></tr>
				<tr>
					<td>
						<strong>Ref No : </strong><?=$cnno?><br>
						<strong>Entry Date : </strong><?=$format_entry_date?><br>
						<strong>Entered By : </strong><?=$enterby?><br>
					</td>
					<td>
						<strong>Organisation : </strong><?=$organisation?><br>
					</td>					
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="45%">Name</th>
						<th width="30%" >Head</th>
						<th width="10%" class="alright">Debit</th>
						<th width="10%" class="alright">Credit</th>
					</tr>
				</thead>
				<tbody>	
					<?php 
					$sl = 0;
					$tot_dbt=0;
					$tot_cdt=0;

					if($credcnt>0){
						//$tot_amnt=0;
				    	while($creditrec=$creditqry->fetch_assoc()){
				    		//$id=$creditrec['id'];
				    		$inv_typ=$creditrec['inv_typ'];
				    		$nm=$creditrec['nm'];
				    		$tot_dbt+=$dbt=$creditrec['dbt'];
				    		$tot_cdt+=$crdt=$creditrec['crdt'];
				    		//echo"<br>inv_typ=".$inv_typ;
				    		$subtypeqry=$db->getRecordsfromDatabase("subtypenm,lnkwith,col_nm","fin_grouping_subtype","id=$inv_typ","","");
				    		while($subtyperec=$subtypeqry->fetch_assoc()){
				    			$subtypenm=$subtyperec['subtypenm'];
				    			$subtypenm=ucwords(strtolower($subtypenm));
				    			$lnkwith=$subtyperec['lnkwith'];
				    			$col_nm=$subtyperec['col_nm'];
				    		}

				    		if($col_nm!='' && $lnkwith!=''){
				    			$supplier_name=$db->shownamefromidAlt($col_nm,$lnkwith,"id=$nm");
				    			$supplier_name=ucwords(strtolower($supplier_name));
				    		}else{
				    			$supplier_name='';
				    		}
				    		

				    		//$tot_amnt+=$amount=$creditrec['amount'];
				    		$dbt=number_format((float)$dbt, 2, '.', '');
				    		$crdt=number_format((float)$crdt, 2, '.', '');
				    		$sl++;

				    		?>
				    		<tr>
				    			<td><?=$sl?></td>
				    			<td><?=$supplier_name?></td>
				    			<td><?=$subtypenm?></td>
				    			<td class="alright">&#8377;<?=$dbt?></td>
				    			<td class="alright">&#8377;<?=$crdt?></td>
				    		</tr>
				    		<?php
				    	}
				    	//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
				    	$tot_dbt=number_format((float)$tot_dbt, 2, '.', '');
				    	$tot_cdt=number_format((float)$tot_cdt, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="3" class="alright"><strong>Total</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_dbt?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_cdt?></strong></td>
				    	</tr>
				    	<tr class="noprint">
				    		<td colspan="5"><strong>Description : </strong><?=$descp?></td>
				    	</tr>
				    	<tr class="noprint">
				    		<td colspan="5">
				    			<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
				    			  	<strong><?=$stname?></strong>
				    			</div>
				    		</td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="5" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php } ?>
			    </tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}
	</script>
	<?php
}
else if($action=="showledgerstmt"){
	$from_date=$_POST['from_date'];
	$to_date=$_POST['to_date'];
	$orgns=$_POST['orgns'];
	$cust_id=$_POST['cust_id'];

	//==============use function=========
		$en_ledgdtls=$db->getLedgerstatement($from_date,$to_date,$orgns,$cust_id);
		$ledgdtls=json_decode($en_ledgdtls,true);
		$fromdate=$ledgdtls['fromdate'];
		$todate=$ledgdtls['todate'];
		$organisation=$ledgdtls['organisation'];
		$companynm=$ledgdtls['companynm'];
		$ob=$ledgdtls['ob'];
		if(isset($ledgdtls['filter_ledg_array'])){
			$filter_ledg_array=$ledgdtls['filter_ledg_array'];		
		}
	//==============use function=========
	?>
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-heading">
			<div class="row">
				<!-- <div class="col-md-5">
				    <strong>Customer Name : </strong><?=$companynm?><br>
					<strong>Organisation : </strong><?=$organisation?>
				</div>
				<div class="col-md-4">
				    <strong>Period : </strong><?=$fromdate?> to <?=$todate?><br>
					<?php if(isset($ob)){ ?><strong>Opening Balance : </strong>&#8377;<?=$ob?><?php } ?>
				</div> -->				
				<div class="col-md-9"><strong>Manufacture Debtor's Ledger</strong></div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1,11)">PDF</button>
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf2(2)">Excel</button>
				</div>
					
				<div class="col-md-1" align="right">
				    <button onclick="printlist('showledgerstmtdiv','Manufacture Debtors Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
				</div>
			</div>
		</div>
		<div class="panel-body" id="showledgerstmtdiv">
			<!-- <form id="cfr_frm" method="POST" action="cust_ledg_stmt.php">
				<input type="hidden" name="from_date" value="<?=$fdts?>">
				<input type="hidden" name="to_date" value="<?=$tdts?>">
				<input type="hidden" name="orgns" value="<?=$orgns?>">
				<input type="hidden" id="cust_id" name="cust_id">
			</form> -->
			<script type="text/javascript">
				/*$(document).ready(function() { 
					startclock ();
					$('#example2').DataTable();
				});*/
			</script>
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<tr class="warning">
			    		<td colspan="3">
			    			<strong>Customer Name : </strong><?=$companynm?><br>
							<strong>Organisation : </strong><?=$organisation?>
			    		</td>
			    		<td colspan="3">
			    			<strong>Period : </strong><?=$fromdate?> to <?=$todate?><br>
							<?php if(isset($ob)){ ?><strong>Opening Balance : </strong>&#8377;<?=$ob?><?php } ?>
			    		</td>
			    	</tr>
					<tr class="info">
						<th style="text-align: center;">S/N</th>
						<th style="text-align: center;">Date</th>
						<th style="text-align: center;">Particulars</th>
						<th style="text-align: right;">Dr.</th>
						<th style="text-align: right;">Cr.</th>
						<th style="text-align: right;">Balance</th>
					</tr>
			    </thead>
			    <tbody>
					<?php

					if(count($filter_ledg_array)>0){
						$sl=0;
						$all_dr=0;
						$all_cr=0;
						$all_bal=0;
				    	foreach ($filter_ledg_array as $key => $custrec) {
				    		$type=$custrec['type'];
				    		$id=$custrec['id'];
				    		$invoice_no=$custrec['invoice_no'];
				    		$all_dr+=$dr=$custrec['dr'];
				    		if($dr=="")$dr='0.00';
				    		$all_cr+=$cr=$custrec['cr'];
				    		if($cr=="")$cr='0.00';
				    		$all_bal+=$bal=$custrec['bal'];
				    		$bal=number_format((float)$bal, 2, '.', '');
				    		$createddate=$custrec['createddate'];
				    		$createddate=date("d-m-Y",strtotime($createddate));
				    		$sl++;
				    		if($type==7){ ?>
				    			<tr>
			    			<?php }else{ ?>
				    			<tr onclick="showInvDtls(11,<?=$type?>,<?=$id?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
				    		<?php } ?>
				    			<td align="center"><?=$sl?></td>
				    			<td align="center"><?=$createddate?></td>
				    			<td align="center"><?=$invoice_no?></td>
				    			<td align="right">&#8377;<?=$dr?></td>
				    			<td align="right">&#8377;<?=$cr?></td>
				    			<td align="right">&#8377;<?=$bal?></td>
				    		</tr>
				    		<?php
				    		
				    	}
				    	$all_dr=number_format((float)$all_dr, 2, '.', '');
				    	$all_cr=number_format((float)$all_cr, 2, '.', '');
				    	$all_bal=number_format((float)$all_bal, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="3" align="right"><strong>Total</strong></td>
				    		<td align="right">&#8377;<strong><?=$all_dr?></strong></td>
				    		<td align="right">&#8377;<strong><?=$all_cr?></strong></td>
				    		<td align="right">&#8377;<strong><?=$bal?></strong></td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="3" align="center"><strong style="color:red;">! No Transactions</strong></td>
				    		<td align="right">&#8377;0.00</td>
				    		<td align="right">&#8377;0.00</td>
				    		<td align="right">&#8377;<?=$ob?></td>
				    	</tr>
				    <?php } ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}
else if($action=="supplierlist4ledger"){
	//print_r($_REQUEST);
	$cstmrtype = $_REQUEST['cstmrtype'];
	$custid = $_REQUEST['custid'];
	$orgns = $_REQUEST['orgns'];
	$fmdate = $_REQUEST['fdts'];
	$fdts=date("Y-m-d",strtotime($fmdate));
	$todate = $_REQUEST['tdts'];
	$tdts=date("Y-m-d",strtotime($todate));
	if(isset($cstmrtype) && $cstmrtype!="")$typstmt="AND cstmrtype='$cstmrtype'";
	else $typstmt="";
	if(isset($custid) && $custid!="")$idstmt="AND id=$custid";
	else $idstmt="";
	$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

	$custqry=$db->getRecordsfromDatabase("id,supplier_name,cstmrtype,sup_tin_no,supplier_contact","prj_supplier","id IN(SELECT suplr_id FROM fin_inv_proc_supplier WHERE challan_no!='' AND status=3 AND org_id=$orgns 
		UNION 
		SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=1 AND orgnsn=$orgns 
		UNION 
		SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=1 AND b.org_id=$orgns 
		UNION 
		SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=1 
		UNION 
		SELECT e.suplrnm FROM fin_payment_entry_supplier e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND pay_approval_stat='2'
	) $idstmt $typstmt","supplier_name ASC","");
	$credcnt=$custqry->num_rows;
	?>
	<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
		<form id="cfr_frm" method="POST">
			<input type="hidden" id="from_date" name="from_date" value="<?=$fdts?>">
			<input type="hidden" id="to_date" name="to_date" value="<?=$tdts?>">
			<input type="hidden" id="orgns" name="orgns" value="<?=$orgns?>">
			<input type="hidden" id="cust_id" name="cust_id">
		</form>

		<form method="POST" id="excelpdfrm2">
			<input type="hidden" name="action" value="suppledgstmt">
			<input type="hidden" id="organisation_id2" name="organisation_id" value="">
			<input type="hidden" id="frm_date2" name="frm_date" value="">
			<input type="hidden" id="t_date2" name="t_date" value="">
			<input type="hidden" id="c_id2" name="c_id" value="">
		</form>

		<script type="text/javascript">//$('#mdfr').DataTable();</script>
		<table class="table table-hover table-bordered" id="mdfr" width="100%">
		    <thead>
		    	<tr>
		    	    <td colspan="4" align="center">
		    	        <strong>Period : </strong><?=$fmdate?> to <?=$todate?>
		    	    </td>
		    	    <td colspan="4" align="center">
		    	        <strong>Organisation : </strong><?=$orgnname?>
		    	    </td>
		    	</tr>
				<tr class="info">
					<th>S/N</th>
					<th>Supplier Name</th>
					<th>Type</th>
					<th>GSTIN</th>
					<!-- <th>Phone No</th> -->
					<th style="text-align: right;">Opening Balance</th>
					<th style="text-align: right;">Total Debit</th>
					<th style="text-align: right;">Total Credit</th>
					<th style="text-align: right;">Closing Balance</th>
				</tr>
		    </thead>
		    <tbody>
				<?php

				if($credcnt>0){
					$sl=0;
					$all_obamnt=0;
					$all_dramnt=0;
					$all_cramnt=0;
					$all_cbamnt=0;
			    	while($custrec=$custqry->fetch_assoc()){
			    		$id=$custrec['id'];
			    		$en_ledgdtls=$db->getSupplierLedgerstatement($fdts,$tdts,$orgns,$id);
			    		$ledgdtls=json_decode($en_ledgdtls,true);
			    		$all_obamnt+=$opnbalamt=$ledgdtls['ob'];
			    		//echo"<br>opnbalamt=".$opnbalamt;exit();
			    		
			    		$totdebamnt=0;
			    		$totcredamnt=0;
			    		if(isset($ledgdtls['filter_ledg_array'])){
			    			$filter_ledg_array=$ledgdtls['filter_ledg_array'];
			    			foreach($filter_ledg_array as $fla){
			    				$totdebamnt+=$fla['dr'];
			    				$totcredamnt+=$fla['cr'];
			    			}
			    		}

			    		$all_dramnt+=$totdebamnt;
			    		$all_cramnt+=$totcredamnt;
				    		

			    		$supplier_name=$custrec['supplier_name'];
			    		$supplier_name=ucwords(strtolower($supplier_name));
			    		$cstmrtype=$custrec['cstmrtype'];
			    		$supplier_contact=$custrec['supplier_contact'];
			    		$gstin=$custrec['sup_tin_no'];
			    		$all_cbamnt+=$balance=$opnbalamt+$totcredamnt-$totdebamnt;
			    		$totdebamnt=number_format((float)$totdebamnt, 2, '.', '');
			    		$totcredamnt=number_format((float)$totcredamnt, 2, '.', '');
			    		$balance=number_format((float)$balance, 2, '.', '');			    		
			    		$sl++;
			    		?>
			    		<tr>
			    			<td><?=$sl?></td>
			    			<td><a onclick="showsupplierledger(<?=$id?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?=$supplier_name?></a></td>
			    			<td><?=$cstmrtype?></td>
			    			<td><?=$gstin?></td>
			    			<!-- <td><?=$supplier_contact?></td> -->
			    			<td align="right">&#8377;<?=$opnbalamt?></td>
			    			<td align="right">&#8377;<?=$totdebamnt?></td>
			    			<td align="right">&#8377;<?=$totcredamnt?></td>
			    			<td align="right">&#8377;<?=$balance?></td>
			    		</tr>
			    		<?php
			    		
			    	}
			    	$all_obamnt=number_format((float)$all_obamnt, 2, '.', '');
			    	$all_dramnt=number_format((float)$all_dramnt, 2, '.', '');
			    	$all_cramnt=number_format((float)$all_cramnt, 2, '.', '');
			    	$all_cbamnt=number_format((float)$all_cbamnt, 2, '.', '');
			    	?>
			    	<tr>
			    		<td colspan="4" align="right"><strong>TOTAL</strong></td>
			    		<td align="right">&#8377;<strong><?=$all_obamnt?></strong></td>
			    		<td align="right">&#8377;<strong><?=$all_dramnt?></strong></td>
			    		<td align="right">&#8377;<strong><?=$all_cramnt?></strong></td>
			    		<td align="right">&#8377;<strong><?=$all_cbamnt?></strong></td>
			    	</tr>
			    <?php } ?>
			</tbody>
		</table>
	</div>
	<?php
}
else if($action=="showsupplierledgerstmt"){
	$from_date=$_POST['from_date'];
	$to_date=$_POST['to_date'];
	$orgns=$_POST['orgns'];
	$cust_id=$_POST['cust_id'];

	$fmfd=date("d-m-Y",strtotime($from_date));
	$fmtd=date("d-m-Y",strtotime($to_date));
	//echo"<br>from_date=".$from_date;
	//==============use function=========
		$en_ledgdtls=$db->getSupplierLedgerstatement($from_date,$to_date,$orgns,$cust_id);
		$ledgdtls=json_decode($en_ledgdtls,true);
		$fromdate=$ledgdtls['fromdate'];
		$todate=$ledgdtls['todate'];
		$organisation=$ledgdtls['organisation'];
		$companynm=$ledgdtls['companynm'];
		$ob=$ledgdtls['ob'];
		if(isset($ledgdtls['filter_ledg_array'])){
			$filter_ledg_array=$ledgdtls['filter_ledg_array'];	
		}
	//==============use function=========
	?>
	<!-- date picker -->
	<!-- <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
	<script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script> -->
	<!-- date picker -->
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-heading">
			<div class="row">
				<!-- <div class="col-lg-2">
					<div class="form-group">
						<input type="text" name="fdts" id="fdts" value="<?php echo $fmfd; ?>" class="form-control dtt2" readonly>
					</div>
				</div>
				<div class="col-lg-2">
					<div class="form-group">
						<input type="text" name="tdts" id="tdts" value="<?php echo $fmtd; ?>" class="form-control dtt2" readonly>
					</div>
				</div>	 -->		
				<div class="col-md-9">
					<strong><?=ucwords(strtolower($companynm))?> LEDGER</strong>
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1)">PDF</button>
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf2(2)">Excel</button>
				</div>
					
				<div class="col-md-1" align="right">
				    <button onclick="printlist('showledgerstmtdiv','Supplier Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
				</div>
			</div>
		</div>
		<div class="panel-body" id="showledgerstmtdiv">
			<!-- <form id="cfr_frm" method="POST" action="cust_ledg_stmt.php">
				<input type="hidden" name="from_date" value="<?=$fdts?>">
				<input type="hidden" name="to_date" value="<?=$tdts?>">
				<input type="hidden" name="orgns" value="<?=$orgns?>">
				<input type="hidden" id="cust_id" name="cust_id">
			</form> -->
			<script type="text/javascript">
				/*$(document).ready(function() { 
					startclock ();
					$('#example2').DataTable();
				});*/				
			</script>
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<tr class="warning">
			    		<td colspan="4">
			    			<strong>Customer Name : </strong><?=$companynm?><br>
							<strong>Organisation : </strong><?=$organisation?>
			    		</td>
			    		<td colspan="3">
			    			<strong>Period : </strong><?=$fromdate?> to <?=$todate?><br>
							<?php if(isset($ob)){ ?><strong>Opening Balance : </strong>&#8377;<?=$ob?><?php } ?>
			    		</td>
			    	</tr>
					<tr class="info">
						<th style="text-align: center;">S/N</th>
						<th style="text-align: center;">Date</th>
						<th style="text-align: center;">Reference</th>
						<th style="text-align: center;">Particulars</th>
						<th style="text-align: right;">Dr.</th>
						<th style="text-align: right;">Cr.</th>
						<th style="text-align: right;">Balance</th>
					</tr>
			    </thead>
			    <tbody>
					<?php

					if(count($filter_ledg_array)>0){
						$sl=0;
						$all_dr=0;
						$all_cr=0;
						$all_bal=0;
						//echo'<pre>';print_r($filter_ledg_array);
				    	foreach ($filter_ledg_array as $key => $custrec) {

				    		$type=$custrec['type'];
				    		$id=$custrec['id'];
				    		$invoice_no=$custrec['invoice_no'];

				    		if($type==2){
				    			$reference=$custrec['particular_name'];
				    			$particular_name=$invoice_no;
				    		}
				    		else if($type==6 || $type==5 || $type==3){
				    			$particular_name=$custrec['particular_name'];
				    			$reference=$invoice_no;
				    		}else{
				    			$particular_name=$invoice_no;
				    			$reference='';
				    		}
				    		
				    		$all_dr+=$dr=$custrec['dr'];
				    		if($dr=="")$dr='0.00';
				    		$all_cr+=$cr=$custrec['cr'];
				    		if($cr=="")$cr='0.00';
				    		$all_bal+=$bal=$custrec['bal'];
				    		$dr=number_format((float)$dr, 2, '.', '');
				    		$cr=number_format((float)$cr, 2, '.', '');
				    		$bal=number_format((float)$bal, 2, '.', '');
				    		$createddate=$custrec['createddate'];
				    		$createddate=date("d-m-Y",strtotime($createddate));
				    		$sl++;
				    		if($type==7){ ?>
				    			<tr>
			    			<?php }else{ ?>
				    			<tr onclick="showSuppInvDtls(<?=$type?>,<?=$id?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
				    		<?php } ?>
				    			<td align="center"><?=$sl?></td>
				    			<td align="center"><?=$createddate?></td>
				    			<td align="center"><?=$reference?></td>
				    			<td align="center"><?=$particular_name?></td>
				    			<td align="right">&#8377;<?=$dr?></td>
				    			<td align="right">&#8377;<?=$cr?></td>
				    			<td align="right">&#8377;<?=$bal?></td>
				    		</tr>
				    		<?php
				    		
				    	}
				    	$all_dr=number_format((float)$all_dr, 2, '.', '');
				    	$all_cr=number_format((float)$all_cr, 2, '.', '');
				    	$all_bal=number_format((float)$all_bal, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="4" align="right"><strong>Total</strong></td>
				    		<td align="right">&#8377;<strong><?=$all_dr?></strong></td>
				    		<td align="right">&#8377;<strong><?=$all_cr?></strong></td>
				    		<!-- <td align="right">&#8377;<strong><?=$all_bal?></strong></td> -->
				    		<td align="right">&#8377;<strong><?=$bal?></strong></td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="4" align="center"><strong style="color:red;">! No Transactions</strong></td>
				    		<td align="right">&#8377;0.00</td>
				    		<td align="right">&#8377;0.00</td>
				    		<td align="right">&#8377;<?=$ob?></td>
				    	</tr>
				    <?php } ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}
else if($action=="supplieroptions"){
	$cstmrtype = $_REQUEST['cstmrtype'];
	$custid = $_REQUEST['custid'];
	$orgns = $_REQUEST['orgns'];
	$fdts = $_REQUEST['fdts'];
	$fdts=date("Y-m-d",strtotime($fdts));
	$tdts = $_REQUEST['tdts'];
	$tdts=date("Y-m-d",strtotime($tdts));
	if($cstmrtype!="")$typstmt="AND cstmrtype='$cstmrtype'";
	else $typstmt="";
	//$custqry=$db->getRecordsfromDatabase("id,companynm","fin_customers","group_type=5 $typstmt AND group_subtype=11 AND id IN(SELECT a.customer FROM crmwtp_dispatch_details a RIGHT JOIN crmwtp_po_details b ON a.so_no=b.ref_id WHERE a.invoice_no!='' AND a.dispatch_status=3 AND b.organisation=$orgns UNION SELECT seltypname FROM fin_opening_balance WHERE opnbalfor='Manufacture Debtors' AND orgnsn=$orgns)","companynm ASC","");
	$custqry=$db->getRecordsfromDatabase("id,supplier_name,cstmrtype,sup_tin_no,supplier_contact","prj_supplier","id IN(SELECT suplr_id FROM fin_inv_proc_supplier WHERE challan_no!='' AND status=3 AND org_id=$orgns 
		UNION 
		SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=1 AND orgnsn=$orgns 
		UNION 
		SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=1 AND b.org_id=$orgns 
		UNION 
		SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=1 
		UNION 
		SELECT e.suplrnm FROM fin_payment_entry_supplier e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND pay_approval_stat='2'
	) $typstmt","supplier_name ASC","");
	$credcnt=$custqry->num_rows;

	if($credcnt>0){
		?>
		<select name="custid" id="custid" class="form-control" onchange="userfilter()">
			<option value="">Select Supplier</option><?php
			$sl=0;
	    	while($custrec=$custqry->fetch_assoc()){
	    		$id=$custrec['id'];
	    		$supplier_name=$custrec['supplier_name'];
	    		$supplier_name=ucwords(strtolower($supplier_name));
	    		if($custid==$id)$sell="selected";
	    		else $sell="";
	    		?>
	    		<option value="<?=$id?>" <?=$sell?>><?=$supplier_name?></option>
	    		<?php
	    	}
    	?></select><?php
    }
}
else if($action=="debitnotedtl"){
	$debid = $_REQUEST['debid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry=$db->getRecordsfromDatabase("*","debitnote_supplier_list","debitnote_id=$debid","id DESC","");
	$crednoteqry=$db->getRecordsfromDatabase("*","debitnote_supplier","id=$debid","","");
	$credcnt=$creditqry->num_rows;

	if($credcnt>0){
    	while($crenoterec=$crednoteqry->fetch_assoc()){
    		$dispatchid=$crenoterec['invno'];
    		$cust_id=$crenoterec['nm'];
    		$creditnote_no=$crenoterec['did'];
    		if($creditnote_no=="")$cnno="XXXXXXXXXXXX";
    		else $cnno=$creditnote_no;
    		//$total_amt=$crenoterec['total_amt'];
    		//$total_amt_frmt=number_format((float)$total_amt, 2, '.', '');
    		$narration=$crenoterec['descpp'];
    		$return_date=$crenoterec['ddt'];
    		$to_org_id=$crenoterec['org'];
    		$subtypenm=$crenoterec['hed'];
    		$status=$crenoterec['status'];
    		$created_by=$crenoterec['empcode'];
    		$format_return_date=date("d M Y",strtotime($return_date));
    		if($status==2){
    			$stname="Approved";
    			$ststyle="success";
    		}else if($status==1){
    			$stname="! Pending";
    			$ststyle="warning";
    		}

    		//$do_id=$db->shownamefromidAlt("do_id","crmwtp_dispatch_details","id=$dispatchid");
    		$po_no=$db->shownamefromidAlt("po_no","fin_inv_proc_supplier","id=$dispatchid");
    		//$company_address=$db->shownamefromidAlt("company_address","crmwtp_po_details","id=$po_id");
    		$compdtlqry=$db->getRecordsfromDatabase("x.supl_gst,x.supl_address,y.gst_no,y.addrs_1,y.addrs_2,y.addrs_3","prj_po_order x, pur_address y","x.bill_addrss_id = y.id AND x.po_no = '$po_no'","","");
    		while($compdtlrec=$compdtlqry->fetch_assoc()){
    			$supl_gst=$compdtlrec['supl_gst'];
    			$supl_address=$compdtlrec['supl_address'];
    			$org_gst=$compdtlrec['gst_no'];
    			$org_addrs_1=$compdtlrec['addrs_1'];
    			//$org_addrs_2=$compdtlrec['addrs_2'];
    			//$org_addrs_3=$compdtlrec['addrs_3'];
    		}
    		//$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");

    		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
    		$invoice_no=$db->shownamefromidAlt("challan_no","fin_inv_proc_supplier","id=$dispatchid");
    		$companynm=$db->shownamefromidAlt("supplier_name","prj_supplier","id=$cust_id");
    		//$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
    		//$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$head_id");
    	}
    } ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload.php">
    				<input type="hidden" name="action" value="dbn_detail">
    				<input type="hidden" name="debid" value="<?=$debid?>">
    				<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="dbn_detail">
    				<input type="hidden" name="debid" value="<?=$debid?>">
    				<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="3"><strong>Debit Note Details</strong></td></tr>
				<tr>
					<td>
						<strong>Debit Note No : </strong><?=$cnno?><br>
						<strong>Head : </strong><?=$subtypenm?><br>
						<strong>Invoice No : </strong><?=$invoice_no?><br>
						<strong>Return Date : </strong><?=$format_return_date?><br>
						<strong>Entered By : </strong><?=$fullname?><br>
					</td>
					<td>
						<strong>Organisation</strong><br>
						<?=$organisation?><br><?=$org_addrs_1?><br>
						<strong>GST No : </strong><?=$org_gst?>
					</td>
					<td>
						<strong>Supplier</strong><br>
						<?=$companynm?><br><?=$supl_address?><br>
						<strong>GST No : </strong><?=$supl_gst?>
					</td>
					
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="15%" align="center">Particulars</th>
						<th width="8%" align="center">HSN</th>
						<th width="8%" class="alright">Quantity Returned</th>
						<th width="6%" align="center">UOM</th>
						<th width="8%" class="alright">Rate per Quantity</th>
						<th width="10%" class="alright">Taxable Value</th>
						<th width="10%" class="alright">IGST</th>
						<th width="10%" class="alright">CGST</th>
						<th width="10%" class="alright">SGST</th>
						<th width="10%" class="alright">Amount</th>
					</tr>
				</thead>
				<tbody>	
					<?php 
					$sl = 0;
					$tot_qnt=0;

					if($credcnt>0){
						$tot_taxable=0;
						$tot_igst=0;
						$tot_cgst=0;
						$tot_sgst=0;
						$tot_gst=0;
				    	while($creditrec=$creditqry->fetch_assoc()){
				    		$id=$creditrec['id'];
				    		$model_name=$creditrec['Particullars'];
				    		$uom=$creditrec['uom'];
				    		$hsn=$creditrec['hsn'];
				    		$ret_qty=$creditrec['returns'];
				    		$rate_per_qty=$creditrec['rt'];
				    		$tot_taxable+=$ret_qty_amt=$creditrec['amnt'];
				    		$igst=$creditrec['igst'];
				    		$cgst=$creditrec['cgst'];
				    		$sgst=$creditrec['sgst'];
				    		$tot_igst+=$igst_amnt=$creditrec['igstamnt'];
				    		$tot_cgst+=$cgst_amnt=$creditrec['cgstamnt'];
				    		$tot_sgst+=$sgst_amnt=$creditrec['sgstamnt'];
				    		$tot_gst+=$creditrec['gstamnt'];
				    		$total=$creditrec['totalamnt'];
				    		$tot_qnt+=$total;
				    		$sl++;
				    		?>
				    		<tr>
				    			<td><?=$sl?></td>
				    			<td><?=$model_name?></td>
				    			<td><?=$hsn?></td>
				    			<td class="alright"><?=$ret_qty?></td>
				    			<td><?=$uom?></td>
				    			<td class="alright">&#8377;<?=$rate_per_qty?></td>
				    			<td class="alright">&#8377;<?=$ret_qty_amt?></td>
				    			<td class="alright">
				    				&#8377;<?php if($igst>0)echo $igst_amnt."<br>@".(int)$igst."%";
				    				else echo $igst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($cgst>0)echo $cgst_amnt."<br>@".(int)$cgst."%";
				    				else echo $cgst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($sgst>0)echo $sgst_amnt."<br>@".(int)$sgst."%";
				    				else echo $sgst; ?>
				    			</td>
				    			<td class="alright">&#8377;<?=$total?></td>
				    		</tr>
				    		<?php
				    	}
				    	//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
				    	$tot_taxable=number_format((float)$tot_taxable, 2, '.', '');
				    	$tot_igst=number_format((float)$tot_igst, 2, '.', '');
				    	$tot_cgst=number_format((float)$tot_cgst, 2, '.', '');
				    	$tot_sgst=number_format((float)$tot_sgst, 2, '.', '');
				    	$tot_qnt_frmt=number_format((float)$tot_qnt, 2, '.', '');
				    	$tot_gst=number_format((float)$tot_gst, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="6" class="alright"><strong>Total</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_igst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_cgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_sgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10" class="alright"><strong>Total Taxable</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10" class="alright"><strong>Total GST</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_gst?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10" class="alright"><strong>Total Amount</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="11"><strong>Narration : </strong><?=$narration?></td>
				    	</tr>
				    	<tr>
				    		<td colspan="11">
				    			<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
				    			  	<strong><?=$stname?></strong>
				    			</div>
				    		</td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="11" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php } ?>
			    </tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}
	</script>
	<?php
}
else if($action=="suppexpdtl"){
	$expid = $_REQUEST['expid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry=$db->getRecordsfromDatabase("*","exp_journal_expenditure","journal_id=$expid AND expense_reasons=1","","");
	$crednoteqry=$db->getRecordsfromDatabase("*","exp_journal_entry","id=$expid","","");
	$credcnt=$creditqry->num_rows;

	if($credcnt>0){
    	while($crenoterec=$crednoteqry->fetch_assoc()){
    		$exp_no=$crenoterec['ref_no'];
    		if($exp_no=="")$cnno="XXXXXXXXXXXX";
    		else $cnno=$exp_no;    		
    		$exp_shtno=$crenoterec['shtno'];
    		$exp_for_id=$crenoterec['employee_name'];
    		$narration=$crenoterec['msg'];
    		$return_date=$crenoterec['dt'];
    		$to_org_id=$crenoterec['organisation'];
    		$projectid=$crenoterec['project'];
    		//$subproject=$crenoterec['subproject'];
    		$status=$crenoterec['finl_aprvl'];
    		$created_by=$crenoterec['entered_by'];
    		$format_return_date=date("d M Y",strtotime($return_date));
    		if($status==1){
    			$stname="Approved";
    			$ststyle="success";
    		}else if($status==0){
    			$stname="! Pending";
    			$ststyle="warning";
    		}

    		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
    		$exp_for_empname=$db->shownamefromidAlt("fullname","mstr_emp","id=$exp_for_id");
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
    		$pname=$db->shownamefromidAlt("pname","prj_project","id=$projectid");
    	}
    } ?>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="2"><strong>Expense Details</strong></td></tr>
				<tr>
					<td>
						<strong>Reference No : </strong><?=$cnno?><br>
						<strong>Exp Sheet No : </strong><?=$exp_shtno?><br>
						<strong>Expense Date : </strong><?=$format_return_date?><br>
						<strong>Entered By : </strong><?=$fullname?><br>
					</td>
					<td>
						<strong>Organisation : </strong><?=$organisation?><br>
						<strong>Project : </strong><?=$pname?><br>
						<strong>Expense For : </strong><?=$exp_for_empname?>
					</td>					
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="80%" align="center">Supplier</th>
						<th width="15%" class="alright">Amount</th>
					</tr>
				</thead>
				<tbody>	
					<?php 
					$sl = 0;
					$tot_qnt=0;

					if($credcnt>0){
						$tot_amnt=0;
				    	while($creditrec=$creditqry->fetch_assoc()){
				    		$id=$creditrec['id'];
				    		$expense_reasons=$creditrec['expense_reasons'];
				    		$suppid=$creditrec['expense_reasons_subgroup'];
				    		$supplier_name=$db->shownamefromidAlt("supplier_name","prj_supplier","id=$suppid");
				    		$tot_amnt+=$amount=$creditrec['amount'];
				    		$amount=number_format((float)$amount, 2, '.', '');
				    		$sl++;
				    		?>
				    		<tr>
				    			<td><?=$sl?></td>
				    			<td><?=$supplier_name?></td>
				    			<td class="alright">&#8377;<?=$amount?></td>
				    		</tr>
				    		<?php
				    	}
				    	//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
				    	$tot_amnt=number_format((float)$tot_amnt, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="2" class="alright"><strong>Total</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_amnt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="3"><strong>Narration : </strong><?=$narration?></td>
				    	</tr>
				    	<tr>
				    		<td colspan="3">
				    			<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
				    			  	<strong><?=$stname?></strong>
				    			</div>
				    		</td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="3" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php } ?>
			    </tbody>
			</table>
		</div>
	</div>
	<?php
}
else if($action=="supppmtdtl"){
	$pmtid = $_REQUEST['pmtid'];
	$trnscto=$db->shownamefromidAlt("trnscto","fin_payment_entry","id=$pmtid");
	if($trnscto=='Others'){
		$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS suplrnm,a.preqnum AS ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=1","","");
	}
	else if($trnscto=='Supplier'){
		$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.suplrnm,b.ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");
	}

	
	//$crednoteqry=$db->getRecordsfromDatabase("*","fin_payment_entry","id=$pmtid","","");
	$pdtcnt=$pdtlqry->num_rows;
	if($pdtcnt>0){
    	while($pdtlrec=$pdtlqry->fetch_assoc()){
    		//echo"<pre>";print_r($pdtlrec);echo"</pre>";
    		$orgnsn_name=$pdtlrec['orgnsn_name'];
    		$bankacc_id=$pdtlrec['bankacc_id'];
    		$suplrnm=$pdtlrec['suplrnm'];
    		$ponum=$pdtlrec['ponum'];
    		$upload_by=$pdtlrec['upload_by'];
    		$upload_dt=$pdtlrec['upload_dt'];
    		$pr_num=$pdtlrec['pr_num'];
    		$account_num=$pdtlrec['account_num'];
    		$transac_type=$pdtlrec['transac_type'];
    		$transac_amt=$pdtlrec['transac_amt'];
    		$transac_dt=$pdtlrec['transac_dt'];
    		$payee_name=$pdtlrec['payee_name'];
    		$reference=$pdtlrec['pmt_no'];
    		$dscrptn=$pdtlrec['dscrptn'];
    		$transac_dt=date("d-m-Y",strtotime($transac_dt));
    		$upload_dt=date("d-m-Y",strtotime($upload_dt));

    		$accnm=$db->shownamefromidAlt("accnm","fin_bankaccount","id=$bankacc_id");
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgnsn_name");
    		$supplier_name=$db->shownamefromidAlt("supplier_name","prj_supplier","id=$suplrnm");
    		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$upload_by");
    	}
    } ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload.php">
    				<input type="hidden" name="action" value="supppmtdtl">
    				<input type="hidden" name="pmtid" value="<?=$pmtid?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="supppmtdtl">
    				<input type="hidden" name="pmtid" value="<?=$pmtid?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="2"><strong>Payment Details</strong></td></tr>
				<tr>
					<td>
						<strong>Reference No : </strong><?=$reference?><br>
						<strong>PO No : </strong><?=$ponum?><br>
						<strong>PR No : </strong><?=$pr_num?><br>
						<strong>Transaction Type : </strong><?=$transac_type?><br>
						<strong>Transaction Amount : </strong><?=$transac_amt?><br>
						<strong>Transaction Date : </strong><?=$transac_dt?><br>
						<strong>Description : </strong><?=$dscrptn?><br>						
					</td>
					<td>
						<strong>Organisation : </strong><?=$organisation?><br>
						<strong>Supplier Name : </strong><?=$supplier_name?><br>
						<strong>Payee Name : </strong><?=$payee_name?><br>
						<strong>Bank Name : </strong><?=$accnm?><br>						
						<strong>Account No : </strong><?=$account_num?><br>
						<strong>Statement Uploaded On : </strong><?=$upload_dt?><br>
						<strong>Statement Uploaded By : </strong><?=$fullname?><br>
					</td>					
				</tr>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}
	</script>
	<?php
}
else if($action=="suppadjdtl"){
	$adjid = $_REQUEST['adjid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry=$db->getRecordsfromDatabase("*","adjustment_entry_details","adj_id=$adjid","","");
	$crednoteqry=$db->getRecordsfromDatabase("*","adjustment_entry","id=$adjid","","");
	$credcnt=$creditqry->num_rows;

	if($credcnt>0){
    	while($crenoterec=$crednoteqry->fetch_assoc()){
    		$adj_no=$crenoterec['adj_no'];
    		if($adj_no=="")$cnno="XXXXXXXXXXXX";
    		else $cnno=$adj_no;    		
    		$enterby=$crenoterec['enterby'];
    		$org_id=$crenoterec['org_id'];
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$org_id");
    		$descp=$crenoterec['descp'];
    		$status=$crenoterec['status'];
    		$entry_date=$crenoterec['entry_date'];
    		$format_entry_date=date("d M Y",strtotime($entry_date));    		
    		
    		if($status==1){
    			$stname="Approved";
    			$ststyle="success";
    		}else if($status==0){
    			$stname="! Pending";
    			$ststyle="warning";
    		}
    	}
    } ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload.php">
    				<input type="hidden" name="action" value="suppadjdtl">
    				<input type="hidden" name="adjid" value="<?=$adjid?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="suppadjdtl">
    				<input type="hidden" name="adjid" value="<?=$adjid?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="2"><strong>Adjustment Entry Details</strong></td></tr>
				<tr>
					<td>
						<strong>Ref No : </strong><?=$cnno?><br>
						<strong>Entry Date : </strong><?=$format_entry_date?><br>
						<strong>Entered By : </strong><?=$enterby?><br>
					</td>
					<td>
						<strong>Organisation : </strong><?=$organisation?><br>
					</td>					
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="45%">Name</th>
						<th width="30%" >Head</th>
						<th width="10%" class="alright">Debit</th>
						<th width="10%" class="alright">Credit</th>
					</tr>
				</thead>
				<tbody>	
					<?php 
					$sl = 0;
					$tot_dbt=0;
					$tot_cdt=0;

					if($credcnt>0){
						//$tot_amnt=0;
				    	while($creditrec=$creditqry->fetch_assoc()){
				    		//$id=$creditrec['id'];
				    		$inv_typ=$creditrec['inv_typ'];
				    		$nm=$creditrec['nm'];
				    		$tot_dbt+=$dbt=$creditrec['dbt'];
				    		$tot_cdt+=$crdt=$creditrec['crdt'];
				    		//echo"<br>inv_typ=".$inv_typ;
				    		$subtypeqry=$db->getRecordsfromDatabase("subtypenm,lnkwith,col_nm","fin_grouping_subtype","id=$inv_typ","","");
				    		while($subtyperec=$subtypeqry->fetch_assoc()){
				    			$subtypenm=$subtyperec['subtypenm'];
				    			$subtypenm=ucwords(strtolower($subtypenm));
				    			$lnkwith=$subtyperec['lnkwith'];
				    			$col_nm=$subtyperec['col_nm'];
				    		}

				    		if($col_nm!='' && $lnkwith!=''){
				    			$supplier_name=$db->shownamefromidAlt($col_nm,$lnkwith,"id=$nm");
				    			$supplier_name=ucwords(strtolower($supplier_name));
				    		}else{
				    			$supplier_name='';
				    		}
				    		

				    		//$tot_amnt+=$amount=$creditrec['amount'];
				    		$dbt=number_format((float)$dbt, 2, '.', '');
				    		$crdt=number_format((float)$crdt, 2, '.', '');
				    		$sl++;

				    		?>
				    		<tr>
				    			<td><?=$sl?></td>
				    			<td><?=$supplier_name?></td>
				    			<td><?=$subtypenm?></td>
				    			<td class="alright">&#8377;<?=$dbt?></td>
				    			<td class="alright">&#8377;<?=$crdt?></td>
				    		</tr>
				    		<?php
				    	}
				    	//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
				    	$tot_dbt=number_format((float)$tot_dbt, 2, '.', '');
				    	$tot_cdt=number_format((float)$tot_cdt, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="3" class="alright"><strong>Total</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_dbt?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_cdt?></strong></td>
				    	</tr>
				    	<tr class="noprint">
				    		<td colspan="5"><strong>Description : </strong><?=$descp?></td>
				    	</tr>
				    	<tr class="noprint">
				    		<td colspan="5">
				    			<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
				    			  	<strong><?=$stname?></strong>
				    			</div>
				    		</td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="5" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php } ?>
			    </tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}
	</script>
	<?php
}
else if($action=="suppInvDtls"){
	$dispatchid = $_REQUEST['invid'];
	$is_tcs=$db->shownamefromidAlt("is_tcs","fin_inv_proc_supplier","id=$dispatchid");
	if($is_tcs==1)$billed_tcs=$db->shownamefromidAlt("billed_tcs","fin_inv_proc_supplier_tcs","sup_id=$dispatchid");
	else $billed_tcs='0.00';
	// echo"<br>is_tcs=".$is_tcs;
	// echo"<br>billed_tcs=".$billed_tcs;
	$disquery=$db->getRecordsfromDatabase("*","fin_inv_proc_supplier","id=$dispatchid","","");
	$disitmqry=$db->getRecordsfromDatabase("*","fin_inv_proc_meterial","inv_supplier_id=$dispatchid","id DESC","");
	$disitemcnt=$disitmqry->num_rows;
	if($disitemcnt>0){
    	while($disrec=$disquery->fetch_assoc()){
    		$suplr_id=$disrec['suplr_id'];
    		//$do_id=$disrec['do_id'];
    		$po_no=$disrec['po_no'];
    		$org_id=$disrec['org_id'];
    		$invoice_no=$disrec['challan_no'];
    		$invoice_date=$disrec['challan_dt'];
    		$format_invoice_date=date("d M Y",strtotime($invoice_date));
    		$status=$disrec['status'];//3:Final Approved
    		$created_by=$disrec['created_by'];
    		//$approved_by_id=$disrec['approved_by_id'];
    		if($status==3){
    			$stname="Final Approved";
    			$ststyle="success";
    		}else if($status==2){
    			$stname="! Cancelled";
    			$ststyle="danger";
    		}else{
    			$stname="Only Finance Approved";
    			$ststyle="warning";
    		}

    		//$po_no=$db->shownamefromidAlt("po_no","fin_inv_proc_supplier","id=$dispatchid");
    		//$company_address=$db->shownamefromidAlt("company_address","crmwtp_po_details","id=$po_id");
    		$compdtlqry=$db->getRecordsfromDatabase("x.supl_gst,x.supl_address,y.gst_no,y.addrs_1,y.addrs_2,y.addrs_3","prj_po_order x, pur_address y","x.bill_addrss_id = y.id AND x.po_no = '$po_no'","","");
    		while($compdtlrec=$compdtlqry->fetch_assoc()){
    			$supl_gst=$compdtlrec['supl_gst'];
    			$supl_address=$compdtlrec['supl_address'];
    			$org_gst=$compdtlrec['gst_no'];
    			$org_addrs_1=$compdtlrec['addrs_1'];
    			//$org_addrs_2=$compdtlrec['addrs_2'];
    			//$org_addrs_3=$compdtlrec['addrs_3'];
    		}

    		//$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");
    		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
    		$suppname=$db->shownamefromidAlt("supplier_name","prj_supplier","id=$suplr_id");
    		//$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$org_id");
    	}
    } ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload.php">
    				<input type="hidden" name="action" value="supp_inv_dtl">
    				<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="supp_inv_dtl">
    				<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="3"><strong>Dispatch Details</strong></td></tr>
				<tr>
					<td>
						<strong>Invoice No : </strong><?=$invoice_no?><br>
						<strong>PO No : </strong><?=$po_no?><br>
						<strong>Invoice Date : </strong><?=$format_invoice_date?><br>
						<strong>Entered By : </strong><?=$fullname?>
					</td>
					<!-- <td>
						<strong>Transporter : </strong><?=$transporter?><br>
						<strong>LR No : </strong><?=$lr_no?><br>
						<strong>Vehicle No : </strong><?=$vehicle_no?><br>
						<strong>Mode : </strong><?=$mode?><br>
						<strong>Driver Name : </strong><?=$driver_name?><br>
						<strong>Driver No : </strong><?=$driver_contno?>
					</td> -->
					<td>
						<strong>Organisation</strong><br>
						<?=$organisation?><br><?=$org_addrs_1?><br>
						<strong>GST No : </strong><?=$org_gst?>
					</td>
					<td>
						<strong>Supplier</strong><br>
						<?=$suppname?><br><?=$supl_address?><br>
						<strong>GST No : </strong><?=$supl_gst?>
					</td>
					
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="15%" align="center">Particulars</th>
						<th width="8%" align="center">HSN</th>
						<th width="8%" class="alright">Quantity</th>
						<th width="6%" align="center">UOM</th>
						<th width="8%" class="alright">Rate per Quantity</th>
						<th width="10%" class="alright">Taxable Value</th>
						<th width="10%" class="alright">IGST</th>
						<th width="10%" class="alright">CGST</th>
						<th width="10%" class="alright">SGST</th>
						<th width="10%" class="alright">Amount</th>
					</tr>
				</thead>
				<tbody>	
					<?php 
					$sl = 0;
					$tot_inv_val=0;

					if($disitemcnt>0){
						$tot_taxable=0;
						$tot_igst=0;
						$tot_cgst=0;
						$tot_sgst=0;
						$tot_gst=0;
				    	while($disitemrec=$disitmqry->fetch_assoc()){
				    		//$id=$disitemrec['id'];
				    		//$creditnote_id=$disitemrec['creditnote_id'];
				    		//$mat_id=$disitemrec['material_id'];
				    		$model_name=$disitemrec['descp'];
				    		//$model_name=$db->shownamefromidAlt("model_name","crmwtp_product_details","id=$mat_id");
				    		$dispqnty=$disitemrec['qty_billed'];
				    		$uom=$disitemrec['uom'];
				    		$hsn=$disitemrec['hsn'];
				    		$rate_per_qty=$disitemrec['rate'];
				    		$igst=$disitemrec['igst'];
				    		$cgst=$disitemrec['cgst'];
				    		$sgst=$disitemrec['sgst'];
				    		$tot_taxable+=$disp_qty_amt=$disitemrec['total'];

				    		$tot_igst+=$igst_amnt=$disitemrec['igstamnt'];
				    		$tot_cgst+=$cgst_amnt=$disitemrec['cgstamnt'];
				    		$tot_sgst+=$sgst_amnt=$disitemrec['sgstamnt'];
				    		$tot_gst+=$disitemrec['gstamnt'];
				    		$total=$disitemrec['totl'];

				    		//$tottax=$igst_amnt+$cgst_amnt+$sgst_amnt;
				    		//$total=$disp_qty_amt+$tottax;
				    		$total=number_format((float)$total, 2, '.', '');
				    		$tot_inv_val+=$total;
				    		$sl++;
				    		?>
				    		<tr>
				    			<td><?=$sl?></td>
				    			<td><?=$model_name?></td>
				    			<td><?=$hsn?></td>
				    			<td class="alright"><?=$dispqnty?></td>
				    			<td><?=$uom?></td>
				    			<td class="alright">&#8377;<?=$rate_per_qty?></td>
				    			<td class="alright">&#8377;<?=$disp_qty_amt?></td>
				    			<td class="alright">
				    				&#8377;<?php if($igst>0)echo $igst_amnt."<br>@".(int)$igst."%";else echo $igst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($cgst>0)echo $cgst_amnt."<br>@".(int)$cgst."%";else echo $cgst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($sgst>0)echo $sgst_amnt."<br>@".(int)$sgst."%";else echo $sgst; ?>
				    			</td>
				    			<td class="alright">&#8377;<?=$total?></td>
				    		</tr>
				    		<?php
				    	}
				    	//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
				    	$tot_taxable=number_format((float)$tot_taxable, 2, '.', '');
				    	$tot_igst=number_format((float)$tot_igst, 2, '.', '');
				    	$tot_cgst=number_format((float)$tot_cgst, 2, '.', '');
				    	$tot_sgst=number_format((float)$tot_sgst, 2, '.', '');
				    	$billed_tcs=number_format((float)$billed_tcs, 2, '.', '');
				    	$tot_qnt_frmt=number_format((float)$tot_inv_val, 2, '.', '');
				    	$tot_inv_val+=$billed_tcs;
				    	$tot_qnt_frmt2=number_format((float)$tot_inv_val, 2, '.', '');
				    	$tot_gst=number_format((float)$tot_gst, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="6" class="alright"><strong>Total</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_igst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_cgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_sgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10" class="alright"><strong>Total Taxable</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10" class="alright"><strong>Total GST</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_gst?></strong></td>
				    	</tr>
				    	<?php if($is_tcs>0){ ?>
					    	<tr>
					    		<td colspan="10" class="alright"><strong>TCS</strong></td>
					    		<td class="alright"><strong>&#8377;<?=$billed_tcs?></strong></td>
					    	</tr>
					    <?php } ?>
				    	<tr>
				    		<td colspan="10" class="alright"><strong>Total Amount</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt2?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="11">
				    			<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
				    			  	<strong><?=$stname?></strong>
				    			</div>
				    		</td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="11" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php } ?>
			    </tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}
	</script>
	<?php
}
else if($action=="chk_adjentry"){
	$dbt_arr=array_filter($_POST['dbet']);
	$crd_arr=array_filter($_POST['crdt']);
	if(count($dbt_arr)>1 && count($crd_arr)>1){
		echo 2;
	}else echo 1;
	exit();
}
?>	











