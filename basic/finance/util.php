<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFunctions.php";

// ini_set('display_errors', 1);
//  ini_set('display_startup_errors', 1);
//  error_reporting(E_ALL);
 
$db = new Dbfunctions($con);
$empid = $_SESSION['ERP_SESS_ID'];
//print_r($_POST);
$getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  code= 'df'");
$getdate = mysqli_fetch_assoc($getdateformatdetails);
$SiteDateFrmt = $getdate['value'];
$action = $_REQUEST['action'];

$lnkwith = 'fin_customers';
$Debtors = $db->getSubtypeIds($lnkwith);

if ($action == "getcustomer") {
	if (isset($_GET['org'])) {
		$org = $_GET['org'];
		$hed = $_GET['hed'];
		$orgm = "AND c.organisation =$org";
	} else {
		$orgm = "";
		$hed = "";
	} ?>
	<script type="text/javascript">
		if (window.history.replaceState) {
			window.history.replaceState(null, null, window.location.href);
		}

		function getCustomerDetail() {
			$("#orgdtls").hide();
			$("#errordiv").hide();
			$('#loadtb').html("");
			var org = $("#org").val();
			var nm = $("#nm").val();
			$('#custdtldiv').load('util.php?action=getcustdtl&nm=' + nm + '&org=' + org).fadeIn('fast');
		}

		function getMaterialDetails(val) {
			var orgid = $("#org").val();
			$("#errordiv").hide();
			var cn_type = $("#cn_type").val();
			if (val != '') {
				$('#loadtb').load('util.php?action=getmatdtl&invno=' + val + '&cn_type=' + cn_type).fadeIn('fast');
				$('#orgdtls').load('util.php?action=getorgdtl&invno=' + val + '&orgid=' + orgid).fadeIn('fast');
				//$("#orgdtls").append('util.php?action=getorgdtl&invno='+val+'&orgid='+orgid);
				//$('#orgdtls').append($('<div id="orggdiv">').load('util.php?action=getorgdtl&invno='+val+'&orgid='+orgid));			
			} else {
				$("#loadtb").hide();
				$("#orgdtls").hide();
			}
		}


		$(function() {
			$('#ddt').datetimepicker({
				format: 'YYYY-MM-DD'
			});
		});
	</script>

	<?php
	//for crm wtp
	$sss = $db->getRecordsfromDatabase("a.id,a.companynm", "fin_customers a LEFT JOIN dd_crmwtp_dispatch_details b ON a.id=b.customer LEFT JOIN dd_crmwtp_po_details c ON a.id=c.customer", "b.dispatch_status='1' AND b.invoice_no!='' AND b.so_no=c.ref_id AND a.group_type=5 AND a.group_subtype=$hed $orgm GROUP BY a.id", "", "");
	?>

	<div class="col-md-12">
		<div class="col-md-3">
			<div class="form-group">
				<label for="nm">Customer/Company</label>
				<!-- <select name="nm" id="nm" class="form-control" onchange="getState(),getInvoice()"> -->
				<select name="nm" id="nm" class="form-control" onchange="getCustomerDetail()">
					<option value="">Select Customer/Company</option>
					<?php while ($rs = $sss->fetch_object()) {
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
} else if ($action == "getcustdtl") {
	$nm = $_REQUEST['nm'];
	$org = $_REQUEST['org'];

	//$supid = $_REQUEST['nm'];
	$ssw = $db->getRecordsfromDatabase("a.bilstate,a.gstin,a.biladd,a.bilcity,b.sname", "fin_customers a LEFT JOIN prj_state b ON a.bilstate=b.id", "a.id=$nm", "", "");
	while ($rrw = $ssw->fetch_object()) {
		$bilstate = $rrw->bilstate;
		$sname = $rrw->sname;
		$gstin = $rrw->gstin;
	} ?>
	<div class="col-md-4" style="padding:0px;">
		<div class="form-group">
			<label for="st">Customer State</label>
			<input type="text" name="st" id="st" value="<?= $sname ?>" class="form-control" readonly>
		</div>
	</div>
	<div class="col-md-4" style="padding-right:0px;">
		<div class="form-group">
			<label for="st">GST No.</label>
			<input type="text" name="custgst" id="custgst" value="<?= $gstin ?>" class="form-control" readonly>
		</div>
	</div>
	<div class="col-md-4">
		<div class="form-group">
			<label for="invno">Invoice</label>
			<!-- <div id="loadinv"> -->
			<select name="invno" id="invno" class="form-control" onchange="getMaterialDetails(this.value)">
				<option value="">Select Invoice</option>
				<?php
				$sqs = $db->getRecordsfromDatabase("a.id,a.invoice_no,a.challan_no", "dd_crmwtp_dispatch_details a LEFT JOIN dd_crmwtp_po_details b ON a.so_no=b.ref_id", "a.customer='$nm' AND a.dispatch_status='1' AND a.invoice_no!='' AND b.organisation =$org GROUP BY a.id", "", "");
				while ($rp = $sqs->fetch_object()) {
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
} else if ($action == "getmatdtl") {
	$invno = $_GET['invno'];
	$cn_type = $_GET['cn_type'];
	$colspn = 12;
	if ($cn_type == 3) $colspn -= 5;
	$is_creditnote_pending = $db->shownamefromidAlt("id", "credit_notes", "dispatch_id=$invno AND (status=-1 OR status=2) LIMIT 1");
	//$po_id = $_GET['po_id']; ?>
	<div class="col-md-12">
		<div class="table-responsive">
			<table id="aptbl" width="100%" class="table table-bordered" border="1">
				<tr class="info">
					<?php if ($cn_type == 3) { ?>
						<th width="22%" style="text-align:center;">PARTICULARS</th>
						<th width="5%" style="text-align:center;">HSN</th>
					<?php } else { ?>
						<th width="5%" style="text-align:center;">SL.</th>
						<th width="17%" style="text-align:center;">PARTICULLARS</th>
						<th width="9%" style="text-align:center;">UOM</th>
						<th width="9%" style="text-align:center;">HSN</th>
						<th width="7%" style="text-align:center;">QTY</th>
						<th width="7%" style="text-align:center;">RATE</th>
						<?php if ($cn_type == 1) { ?>
							<th width="7%" style="text-align:center;">RETURNED</th>
						<?php } else if ($cn_type == 2) { ?>
							<th width="7%" style="text-align:center;">RATE DIFF</th>
					<?php }
					} ?>

					<th width="7%" style="text-align:center;">AMOUNT</th>
					<th width="7%" style="text-align:center;">IGST %</th>
					<th width="7%" style="text-align:center;">CGST %</th>
					<th width="8%" style="text-align:center;">SGST %</th>
					<th width="10%" style="text-align:center;">TOTAL</th>
				</tr>
				<?php
				$po_id = $db->shownamefromidAlt("po_id", "dd_crmwtp_solist", "id IN(SELECT do_id FROM dd_crmwtp_dispatch_details WHERE id=$invno)");
				if ($cn_type == 3) {
					//$sqq=$db->getRecordsfromDatabase("a.*,b.model_name","crmwtp_po_items a LEFT JOIN crmwtp_product_details b ON a.material_id=b.id","a.po_id='$po_id'","","");
					$igst = $db->shownamefromidAlt("igst", "dd_crmwtp_po_items", "a.po_id='$po_id' LIMIT 1");
					if ($igst > 0) $gsttype = 1;
					else $gsttype = 2;
					if ($gsttype != "") {
						if ($gsttype == 1) {
							$igt = 'disabled';
							$csgt = '';
						} else {
							$csgt = 'disabled';
							$igt = '';
						}
					}
					$tot_qnt = 1; ?>
					<td>
						<select class="form-control" name="Particullars" id="Particullars">
							<option value="">Select Discount Head</option>
							<?php
							$getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype WHERE status='1' AND lnkwith LIKE '%Indivisual%'");
							while ($fthbms = mysqli_fetch_object($getbmsqr)) {
								$subtypenm = $fthbms->subtypenm;
								$subtypenm = ucwords(strtolower($subtypenm)); ?>
								<option value="<?php echo $fthbms->id; ?>"><?= $subtypenm ?></option>
							<?php } ?>
						</select>
					</td>
					<td><input type="text" name="hsn" class="form-control"></td>
					<td><input type="text" name="amnt" id="amnt" class="form-control" onkeyup="getcashdscntval()"></td>
					<td>
						<select name="igst" id="igst" class="form-control" <?= $csgt; ?> onchange="getcashdscntval()">
							<option value="">Select</option>
							<?php $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con));
							while ($rsm = mysqli_fetch_array($sqs)) {
								$intstrate = $rsm['intstrate'];
								$gstslab = $rsm['gstslab'];
								$intstrate = (int)($intstrate);
							?><option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option><?php
																									} ?>
						</select>
						<input type="hidden" name="igstamnt" id="igstamnt" class="form-control">
					</td>
					<td>
						<select name="cgst" id="cgst" class="form-control" <?= $igt; ?> onchange="autosgst(),getcashdscntval()">
							<option value="">Select</option>
							<?php $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con));
							while ($rsm = mysqli_fetch_array($sqs)) {
								$intstrate = $rsm['intstrate'];
								$gstslab = $rsm['gstslab'];
							?><option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option>
							<?php } ?>
						</select>
						<input type="hidden" name="cgstamnt" id="cgstamnt" class="form-control">
					</td>
					<td>
						<select name="sgst" id="sgst" class="form-control" <?= $igt; ?> readonly style="pointer-events: none;">
							<option value="">Select</option>
							<?php $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con));
							while ($rsm = mysqli_fetch_array($sqs)) {
								$intstrate = $rsm['intstrate'];
								$gstslab = $rsm['gstslab'];
							?><option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option>
							<?php } ?>
						</select>
						<input type="hidden" name="sgstamnt" id="sgstamnt" class="form-control">
						<input type="hidden" name="gstamnt" id="gstamnt" class="form-control">
					</td>
					<td><input type="text" name="totalamnt" id="totalamnt" class="form-control" readonly></td>
					<?php } else {
					$cnt = 0;
					$tot_qnt = 0;

					$sqq = $db->getRecordsfromDatabase("a.*,b.model_name", "dd_crmwtp_po_items a LEFT JOIN crmwtp_product_details b ON a.material_id=b.id", "a.po_id='$po_id'", "", "");
					while ($row = $sqq->fetch_object()) {
						$cnt++;
						$idm = $row->id;
						$material_id = $row->material_id;
						$ret_qty = $db->shownamefromidAlt("SUM(ret_qty)", "credit_notes_items", "creditnote_id IN(SELECT id FROM credit_notes WHERE dispatch_id=$invno AND status=1) AND mat_id=$material_id");

						//$inv_supplier_id = $row->inv_supplier_id;
						$descp = $row->model_name;
						$hsn = $row->hsn;
						$uom = $row->uom;
						$qty_billed = $row->qty - $ret_qty;
						$tot_qnt += $qty_billed;
						if ($qty_billed == 0) $retqtystyle = "readonly";
						else $retqtystyle = "";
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
								<input type="hidden" name="Particullars[]" id="Particullars" value="<?= $material_id ?>">
							</td>

							<td>
								<input type="text" name="uom[]" value="<?= $uom ?>" readonly class="form-control uom">
							</td>

							<td>
								<input type="text" name="hsn[]" value="<?= $hsn ?>" readonly class="form-control hsn">
							</td>

							<td>
								<input type="text" name="qty[]" class="form-control qty" readonly required value="<?= $qty_billed ?>">
							</td>

							<td>
								<input type="text" name="rt[]" class="form-control rt" readonly required value="<?= $rate ?>">
							</td>

							<?php if ($cn_type == 1) { ?>
								<td>
									<input type="text" name="return[]" <?= $retqtystyle ?> class="form-control return" value="0" onkeyup="getValues2(this)" onkeypress="return event.charCode >= 46 && event.charCode <= 57">
								</td>
							<?php } else if ($cn_type == 2) { ?>
								<td>
									<input type="text" name="rt_diff[]" <?= $retqtystyle ?> class="form-control rt_diff" value="0" onkeyup="getRtDiffValues()" onkeypress="return event.charCode >= 46 && event.charCode <= 57">
								</td>
							<?php } ?>

							<!-- <td>
								<input type="text" name="return[]" <?= $retqtystyle ?> class="form-control return" value="0" onkeyup="getValues2(this)" onkeypress="return event.charCode >= 46 && event.charCode <= 57">
							</td> -->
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
				}
				?>
				<?php if ($tot_qnt > 0 && $is_creditnote_pending == "") { ?>
					<!-- <table width="100%" class="table table-bordered" border="1"> -->
					<tr>
						<td colspan="<?= $colspn - 1 ?>" align="right" style="padding-top: 15px;"><strong>GRAND TOTAL</strong></td>
						<td align="right">
							<input type="text" readonly class="form-control" name="tam" id="tam">
						</td>
					</tr>
					<tr>
						<td colspan="<?= $colspn ?>">
							<div class="form-group">
								<label for="descpp">Narration.</label>
								<textarea name="descpp" id="descpp" class="form-control"></textarea>
							</div>
						</td>
					</tr>
					<tr>
						<td colspan="<?= $colspn ?>" align="right">
							<div class="form-group">
								<input type="submit" name="submit" id="submit" value="SUBMIT" class="btn btn-primary btn-md mr-2" style="font-weight: 600;">
							</div>
						</td>
					</tr>
					<!-- </table> -->
				<?php } else if ($is_creditnote_pending > 0) { ?>
					<!-- <table width="100%" class="table table-bordered" border="1"> -->
					<tr>
						<td colspan="<?= $colspn ?>" align="center">
							<strong style="color:brown;">! Previous Credit Notes are Pending.</strong>
						</td>
					</tr>
					<!-- </table> -->
				<?php } ?>
			</table>

		</div>
	</div>
	<script>
		function getValues2(itm) {
			var cu_retqty = $(itm).val();
			var cu_leftqty = $(itm).parent().parent().find('input.qty').val();
			if (Number(cu_retqty) > Number(cu_leftqty)) {
				$("#errormsg").html("! Please Enter a Valid Quantity to be Returned.");
				$("#errordiv").show();
				$(itm).val(0);
				$(itm).focus();
			} else {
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
			for (var i = 0; i < obj.length; i++) {
				if (obj[i].name == "rt[]") {
					var rate = obj[i].value;
				}

				if (obj[i].name == "return[]") {
					var returns = obj[i].value;
				}

				if (obj[i].name == "amnt[]") {
					if (returns > 0 && rate > 0) {
						obj[i].value = (returns * rate).toFixed(2);
						var amnts = obj[i].value;
					} else {
						obj[i].value = 0;
					}
				}

				if (obj[i].name == "igst[]") {
					var igsts = obj[i].value;
				}

				if (obj[i].name == "cgst[]") {
					var cgsts = obj[i].value;
				}

				if (obj[i].name == "sgst[]") {
					var sgsts = obj[i].value;
				}
				if (obj[i].name == "igstamnt[]") {
					var igval = (parseFloat(amnts) * parseFloat(igsts)) / 100;
					if (returns > 0 && igval > 0) {
						obj[i].value = igval;
					} else {
						obj[i].value = 0;
					}
				}
				if (obj[i].name == "cgstamnt[]") {
					var cgval = (parseFloat(amnts) * parseFloat(cgsts)) / 100;
					if (returns > 0 && cgval > 0) {
						obj[i].value = cgval;
					} else {
						obj[i].value = 0;
					}
				}

				if (obj[i].name == "sgstamnt[]") {
					var sgval = (parseFloat(amnts) * parseFloat(sgsts)) / 100;
					if (returns > 0 && sgval > 0) {
						obj[i].value = sgval;
					} else {
						obj[i].value = 0;
					}
				}

				if (obj[i].name == "gstamnt[]") {
					var gsttot = (parseFloat(igval) + parseFloat(cgval) + parseFloat(sgval));
					if (returns > 0 && gsttot > 0) {
						obj[i].value = gsttot;
					} else {
						obj[i].value = 0;
					}
				}
				if (obj[i].name == "totalamnt[]") {
					var gdtot = (parseFloat(gsttot) + parseFloat(amnts));
					if (returns > 0 && gdtot > 0) {
						obj[i].value = gdtot.toFixed(2);
						tams += gdtot;
					} else {
						obj[i].value = 0;
					}
				}
			}
			//document.getElementById('tam').value = Math.ceil(tams).toFixed(2);
			document.getElementById('tam').value = tams.toFixed(2);

			//tams = tams + gdtot;
			//document.getElementById('tam').value = tams;

		}

		function getRtDiffValues() {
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
			for (var i = 0; i < obj.length; i++) {
				if (obj[i].name == "rt_diff[]") {
					var rate = obj[i].value;
				}

				if (obj[i].name == "qty[]") {
					var returns = obj[i].value;
				}

				if (obj[i].name == "amnt[]") {
					if (returns > 0 && rate > 0) {
						obj[i].value = (returns * rate).toFixed(2);
						var amnts = obj[i].value;
					} else {
						obj[i].value = amnts = 0;
					}
				}

				if (obj[i].name == "igst[]") {
					var igsts = obj[i].value;
				}

				if (obj[i].name == "cgst[]") {
					var cgsts = obj[i].value;
				}

				if (obj[i].name == "sgst[]") {
					var sgsts = obj[i].value;
				}
				if (obj[i].name == "igstamnt[]") {
					var igval = (parseFloat(amnts) * parseFloat(igsts)) / 100;
					if (returns > 0 && igval > 0) {
						obj[i].value = igval;
					} else {
						obj[i].value = 0;
					}
				}
				if (obj[i].name == "cgstamnt[]") {
					var cgval = (parseFloat(amnts) * parseFloat(cgsts)) / 100;
					if (returns > 0 && cgval > 0) {
						obj[i].value = cgval;
					} else {
						obj[i].value = 0;
					}
				}

				if (obj[i].name == "sgstamnt[]") {
					var sgval = (parseFloat(amnts) * parseFloat(sgsts)) / 100;
					if (returns > 0 && sgval > 0) {
						obj[i].value = sgval;
					} else {
						obj[i].value = 0;
					}
				}

				if (obj[i].name == "gstamnt[]") {
					var gsttot = (parseFloat(igval) + parseFloat(cgval) + parseFloat(sgval));
					if (returns > 0 && gsttot > 0) {
						obj[i].value = gsttot;
					} else {
						obj[i].value = 0;
					}
				}
				if (obj[i].name == "totalamnt[]") {
					var gdtot = (parseFloat(gsttot) + parseFloat(amnts));
					if (returns > 0 && gdtot > 0) {
						obj[i].value = gdtot.toFixed(2);
						tams += gdtot;
					} else {
						obj[i].value = 0;
					}
				}
			}
			document.getElementById('tam').value = tams.toFixed(2);

			//tams = tams + gdtot;
			//document.getElementById('tam').value = tams;

		}

		function getcashdscntval() {
			//debugger
			var amnt = $("#amnt").val();
			var igst = $("#igst").val();
			var cgst = $("#cgst").val();
			var sgst = $("#sgst").val();
			var gstamt = 0;
			var totamnt = 0;
			if (igst > 0) {
				gstamt = (parseFloat(igst) * parseFloat(amnt)) / 100;
				$("#igstamnt").val(gstamt);
			} else if (cgst > 0) {
				gstamt = ((parseFloat(cgst) * parseFloat(amnt)) / 100) * 2;
				$("#cgstamnt").val(gstamt);
				$("#sgstamnt").val(gstamt);
			}

			$("#gstamnt").val(gstamt);
			//console.log("gstamt="+gstamt);
			totamnt = parseFloat(amnt) + parseFloat(gstamt);
			$("#totalamnt").val(totamnt.toFixed(2));
			$("#tam").val(totamnt.toFixed(2));
		}

		function autosgst() {
			var cgst = $("#cgst").val();
			$("#sgst").val(cgst);
		}

		$(document).ready(function() {
			$("#submit").click(function() {
				//debugger
				var cn_type = $("#cn_type").val();
				var org = $("#org").val();
				var ddt = $("#ddt").val();
				var hed = $("#hed").val();
				var nm = $("#nm").val();
				var st = $("#st").val();
				var invno = $("#invno").val();
				//var dtyp = $("#dtyp").val();
				var descpp = $("#descpp").val();
				var isqntydefined = 0;
				var isretqntinvalid = 0;
				var isrtdiffdefined = 0;
				var isrtdiffinvalid = 0;

				if (cn_type == '') {
					$("#errormsg").html("! Please Select Type");
					$("#errordiv").show();
					$("#cn_type").focus();
					return false;
				} else if (org == '') {
					$("#errormsg").html("! Please Select Organization");
					$("#errordiv").show();
					$("#org").focus();
					return false;
				} else if (ddt == '') {
					$("#errormsg").html("! Please Select Date");
					$("#errordiv").show();
					$("#ddt").focus();
					return false;
				} else if (hed == '') {
					$("#errormsg").html("! Please Select Head");
					$("#errordiv").show();
					$("#hed").focus();
					return false;
				} else if (hed != 11) {
					$("#errormsg").html("! This Head is Under maintenance. Please Select another Head.");
					$("#errordiv").show();
					$("#hed").focus();
					return false;
				} else if (nm == '') {
					$("#errormsg").html("! Please Select Customer/Company");
					$("#errordiv").show();
					$("#nm").focus();
					return false;
				} else if (invno == '') {
					$("#errormsg").html("! Please Select Invoice");
					$("#errordiv").show();
					$("#invno").focus();
					return false;
				} else if (st == '') {
					$("#errormsg").html("! Please Select State Name");
					$("#errordiv").show();
					$("#st").focus();
					return false;
				}

				if (cn_type == 1) {
					$(".return").each(function(item) {
						var leftqty = $(this).parent().parent().find('input.qty').val();
						if ($(this).val() > 0) {
							isqntydefined = isqntydefined + 1;
						} else {
							$(this).focus();
						}
						if (leftqty < Number($(this).val())) {
							$(this).focus();
							isretqntinvalid = isretqntinvalid + 1;
						}
					});
				} else if (cn_type == 2) { //rate diff
					$(".rt_diff").each(function(item) {
						var rt = $(this).parent().parent().find('input.rt').val();
						if ($(this).val() > 0) {
							isrtdiffdefined = isrtdiffdefined + 1;
						} else {
							$(this).focus();
						}
						if (rt <= Number($(this).val())) {
							$(this).focus();
							isrtdiffinvalid = isrtdiffinvalid + 1;
						}
					});
				} else if (cn_type == 3) { //cash discount
					var Particullars = $("#Particullars").val();
					var amnt = $("#amnt").val();
					// var iscashdispartempty=0;
					// var iscashdisamtempty=0;
					if (Particullars == "") {
						//iscashdispartempty=iscashdispartempty+1;
						$("#Particullars").focus();
						$("#errormsg").html("! Please Select Particulars");
						$("#errordiv").show();
						return false;
					} else if (amnt == "" || amnt == 0) {
						//iscashdisamtempty=iscashdisamtempty+1;
						$("#amnt").focus();
						$("#errormsg").html("! Please Enter a Valid Amount.");
						$("#errordiv").show();
						return false;
					}
				}

				if (cn_type == 1 && (isqntydefined == 0 || isretqntinvalid > 0)) {
					$("#errormsg").html("! Please Enter a Valid Quantity to be Returned");
					$("#errordiv").show();
					//$(this).focus();
					return false;
				} else if (cn_type == 2 && (isrtdiffdefined == 0 || isrtdiffinvalid > 0)) {
					$("#errormsg").html("! Please Enter a Valid Rate Difference.");
					$("#errordiv").show();
					//$(this).focus();
					return false;
				} else if (descpp == '') {
					$("#errormsg").html("! Please Enter Narration");
					$("#errordiv").show();
					$("#descpp").focus();
					return false;
				} else {
					return true;
				}
			});
		});
	</script>

<?php
} else if ($action == "getorgdtl") {
	$despatchid = $_GET['invno'];
	$orgid = $_GET['orgid'];
	$po_id = $db->shownamefromidAlt("po_id", "dd_crmwtp_solist", "id IN(SELECT do_id FROM dd_crmwtp_dispatch_details WHERE id=$despatchid)");
	$company_address = $db->shownamefromidAlt("company_address", "dd_crmwtp_po_details", "id=$po_id");
	$compdtlqry = $db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "id=$company_address AND org_id=$orgid AND addrss_type='Billing Address'", "", "");
	while ($compdtlrec = $compdtlqry->fetch_assoc()) {
		$sid = $compdtlrec['sid'];
		$addrs_1 = $compdtlrec['addrs_1'];
		$addrs_2 = $compdtlrec['addrs_2'];
		$addrs_3 = $compdtlrec['addrs_3'];
		$gst_no = $compdtlrec['gst_no'];
	}
	$orgstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$sid");

	?>
	<div class="col-md-5" style="padding: 0px;">
		<div class="form-group">
			<label for="orgstate">Organisation State</label>
			<input type="text" class="form-control" readonly value="<?= $orgstatename ?>">
			<input type="hidden" name="compaddrid" value="<?= $company_address ?>">
		</div>
	</div>
	<div class="col-md-5" style="padding-right: 0px;">
		<div class="form-group">
			<label for="orgstate">Organisation GST No.</label>
			<input type="text" class="form-control" readonly value="<?= $gst_no ?>">
		</div>
	</div>
<?php
} else if ($action == "creditnotedtl") {
	$credid = $_REQUEST['credid'];
	$srch_head = $_REQUEST['srch_head'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry = $db->getRecordsfromDatabase("*", "credit_notes_items", "creditnote_id=$credid", "id DESC", "");
	$crednoteqry = $db->getRecordsfromDatabase("*", "credit_notes", "id=$credid", "", "");
	$credcnt = $creditqry->num_rows;

	if ($credcnt > 0) {
		while ($crenoterec = $crednoteqry->fetch_assoc()) {
			$dispatchid = $crenoterec['dispatch_id'];
			$cust_id = $crenoterec['cust_id'];
			$cn_type = $crenoterec['cn_type'];
			if ($cn_type == 1) $cntpe = "Quantity Return";
			else if ($cn_type == 2) $cntpe = "Rate difference";
			else if ($cn_type == 3) $cntpe = "Cash Discount";
			$creditnote_no = $crenoterec['creditnote_no'];
			if ($creditnote_no == "") $cnno = "XXXXXXXXXXXX";
			else $cnno = $creditnote_no;
			$total_amt = $crenoterec['total_amt'];
			$total_amt_frmt = number_format((float)$total_amt, 2, '.', '');
			$narration = $crenoterec['narration'];
			$narr2 = $crenoterec['narr2'];
			$narr3 = $crenoterec['narr3'];
			$return_date = $crenoterec['return_date'];
			$to_org_id = $crenoterec['to_org_id'];
			$head_id = $crenoterec['head_id'];
			$status = $crenoterec['status'];
			$created_by = $crenoterec['created_by'];
			$format_return_date = date("d M Y", strtotime($return_date));
			if ($status == 1) {
				$stname = "Finally Approved";
				$ststyle = "success";
			} else if ($status == 2) {
				$stname = "Initially Approved";
				$ststyle = "success";
			} else if ($status == -1) {
				$stname = "! Pending";
				$ststyle = "warning";
			} else {
				$stname = "! Cancelled";
				$ststyle = "danger";
			}
			$do_id = $db->shownamefromidAlt("do_id", "dd_crmwtp_dispatch_details", "id=$dispatchid");
			$po_id = $db->shownamefromidAlt("po_id", "dd_crmwtp_solist", "id=$do_id");
			$company_address = $db->shownamefromidAlt("company_address", "dd_crmwtp_po_details", "id=$po_id");
			$compdtlqry = $db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "id=$company_address AND org_id=$to_org_id AND addrss_type='Billing Address'", "", "");
			while ($compdtlrec = $compdtlqry->fetch_assoc()) {
				$sid = $compdtlrec['sid'];
				$addrs_1 = $compdtlrec['addrs_1'];
				$addrs_2 = $compdtlrec['addrs_2'];
				$addrs_3 = $compdtlrec['addrs_3'];
				$gst_no = $compdtlrec['gst_no'];
			}
			$orgstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$sid");

			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
			$invoice_no = $db->shownamefromidAlt("invoice_no", "dd_crmwtp_dispatch_details", "id=$dispatchid");
			$challan_no = $db->shownamefromidAlt("challan_no", "dd_crmwtp_dispatch_details", "id=$dispatchid");
			$custdtlqry = $db->getRecordsfromDatabase("companynm,bilstate,gstin,biladd,bilcity,bilzip,bilcntry", "fin_customers", "id=$cust_id", "", "");
			while ($custdtlrec = $custdtlqry->fetch_assoc()) {
				$companynm = $custdtlrec['companynm'];
				$bilstate = $custdtlrec['bilstate'];
				$gstin = $custdtlrec['gstin'];
				$biladd = $custdtlrec['biladd'];
				$bilcity = $custdtlrec['bilcity'];
				$bilzip = $custdtlrec['bilzip'];
				$bilcntry = $custdtlrec['bilcntry'];
			}
			$custstname = $db->shownamefromidAlt("sname", "crmwtp_state", "id=$bilstate");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
			$subtypenm = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$head_id");
		}
	} ?>

	<div class="row" style="padding:5px 0px;">
		<div class="col-md-12" style="padding:0px;">

			<div class="col-md-9" align="right">
				<form method="POST" action="pdfdownload.php">
					<input type="hidden" name="action" value="cn_detail">
					<input type="hidden" name="credid" value="<?= $credid ?>">
					<input type="hidden" name="cn_type" value="<?= $cn_type ?>">
					<input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
					<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
				</form>
			</div>
			<div class="col-md-2" align="right">
				<form method="POST" action="excelexport.php">
					<input type="hidden" name="action" value="cn_detail">
					<input type="hidden" name="credid" value="<?= $credid ?>">
					<input type="hidden" name="cn_type" value="<?= $cn_type ?>">
					<input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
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
				<tr>
					<td colspan="3"><strong>Credit Note (<?= $cntpe ?>)</strong></td>
				</tr>
				<tr>
					<td>
						<strong>Credit Note No : </strong><?= $cnno ?><br>
						<strong>Head : </strong><?= $subtypenm ?><br>
						<strong>Invoice No : </strong><?= $invoice_no ?><br>
						<strong>Challan No : </strong><?= $challan_no ?><br>
						<strong>Return Date : </strong><?= $format_return_date ?><br>
						<strong>Entered By : </strong><?= $fullname ?><br>
					</td>
					<td>
						<strong>Organisation</strong><br>
						<?= $organisation ?><br><?= $addrs_1 ?><br>
						<?= $addrs_2 ?><br><?= $addrs_3 ?>, <?= $orgstatename ?><br>
						<strong>GST No : </strong><?= $gst_no ?>
					</td>
					<td>
						<strong>Customer/Company</strong><br>
						<?= $companynm ?><br><?= $biladd ?><br>
						<?= $bilcity ?>-<?= $bilzip ?><br>
						<?= $custstname ?>, <?= $bilcntry ?><br>
						<strong>GST No : </strong><?= $gstin ?>
					</td>

				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<?php if ($cn_type == 3) { ?>
							<th width="20%" align="center">Particulars</th>
							<th width="8%" align="center">HSN</th>
						<?php } else { ?>
							<th width="5%" align="center">S/N</th>
							<th width="15%" align="center">Particulars</th>
							<th width="8%" align="center">HSN</th>
							<?php if ($cn_type == 1) { ?>
								<th width="8%" class="alright">Qty Return</th>
								<th width="6%" align="center">UOM</th>
								<th width="8%" class="alright">Rate per Qty</th>
							<?php } else if ($cn_type == 2) { ?>
								<th width="8%" class="alright">Qty</th>
								<th width="6%" align="center">UOM</th>
								<th width="8%" class="alright">Rate Diff</th>
						<?php }
						} ?>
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
					$tot_qnt = 0;
					$colsppn = 11;
					if ($cn_type == 3) $colsppn -= 4;

					if ($credcnt > 0) {
						$tot_taxable = 0;
						$tot_igst = 0;
						$tot_cgst = 0;
						$tot_sgst = 0;
						while ($creditrec = $creditqry->fetch_assoc()) {
							$id = $creditrec['id'];
							$creditnote_id = $creditrec['creditnote_id'];
							$mat_id = $creditrec['mat_id'];
							if ($cn_type == 3) {
								//$colsppn-=4;
								$model_name = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$mat_id");
								$hsn = $creditrec['hsn'];
							} else {
								$model_name = $db->shownamefromidAlt("model_name", "crmwtp_product_details", "id=$mat_id");
								$uom = $db->shownamefromidAlt("uom", "dd_crmwtp_po_items", "po_id=$po_id AND material_id=$mat_id");
								$hsn = $db->shownamefromidAlt("hsn", "dd_crmwtp_po_items", "po_id=$po_id AND material_id=$mat_id");
								if ($cn_type == 1) {
									$ret_qty = $creditrec['ret_qty'];
									$rate_per_qty = $creditrec['rate_per_qty'];
								} else if ($cn_type == 2) {
									$qty = $creditrec['qty'];
									$rt_diff = $creditrec['rt_diff'];
								}
							}

							$tot_taxable += $ret_qty_amt = $creditrec['ret_qty_amt'];
							$igst = $creditrec['igst'];
							if ($igst > 0) {
								$igst_amnt = ($igst / 100) * $ret_qty_amt;
								$tot_igst += $igst_amnt = number_format((float)$igst_amnt, 2, '.', '');
							} else $igst_amnt = '0.00';
							$cgst = $creditrec['cgst'];
							if ($cgst > 0) {
								$cgst_amnt = ($cgst / 100) * $ret_qty_amt;
								$tot_cgst += $cgst_amnt = number_format((float)$cgst_amnt, 2, '.', '');
							} else $cgst_amnt = '0.00';
							$sgst = $creditrec['sgst'];
							if ($sgst > 0) {
								$sgst_amnt = ($sgst / 100) * $ret_qty_amt;
								$tot_sgst += $sgst_amnt = number_format((float)$sgst_amnt, 2, '.', '');
							} else $sgst_amnt = '0.00';
							$total = $creditrec['total'];
							$tot_qnt += $total;
							$sl++; ?>
							<tr>
								<?php if ($cn_type == 3) { ?>
									<td><?= $model_name ?></td>
									<td><?= $hsn ?></td>
								<?php } else { ?>
									<td><?= $sl ?></td>
									<td><?= $model_name ?></td>
									<td><?= $hsn ?></td>
									<?php if ($cn_type == 1) { ?>
										<td class="alright"><?= $ret_qty ?></td>
										<td><?= $uom ?></td>
										<td class="alright">&#8377;<?= $rate_per_qty ?></td>
									<?php } else if ($cn_type == 2) { ?>
										<td class="alright"><?= $qty ?></td>
										<td><?= $uom ?></td>
										<td class="alright">&#8377;<?= $rt_diff ?></td>
								<?php }
								} ?>
								<td class="alright">&#8377;<?= $ret_qty_amt ?></td>
								<td class="alright">
									&#8377;<?php if ($igst > 0) echo $igst_amnt . "<br>@" . (int)$igst . "%";
											else echo $igst; ?>
								</td>
								<td class="alright">
									&#8377;<?php if ($cgst > 0) echo $cgst_amnt . "<br>@" . (int)$cgst . "%";
											else echo $cgst; ?>
								</td>
								<td class="alright">
									&#8377;<?php if ($sgst > 0) echo $sgst_amnt . "<br>@" . (int)$sgst . "%";
											else echo $sgst; ?>
								</td>
								<td class="alright">&#8377;<?= $total ?></td>
							</tr>
						<?php
						}
						$tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
						$tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
						$tot_igst = number_format((float)$tot_igst, 2, '.', '');
						$tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
						$tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
						$tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
						$tot_gst = number_format((float)$tot_gst, 2, '.', '');
						?>
						<tr>
							<td colspan="<?= $colsppn - 5 ?>" class="alright"><strong>Total</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_taxable ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_igst ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_cgst ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_sgst ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_qnt_frmt ?></strong></td>
						</tr>
						<tr>
							<td colspan="<?= $colsppn - 1 ?>" class="alright"><strong>Total Taxable</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_taxable ?></strong></td>
						</tr>
						<tr>
							<td colspan="<?= $colsppn - 1 ?>" class="alright"><strong>Total GST</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_gst ?></strong></td>
						</tr>
						<tr>
							<td colspan="<?= $colsppn - 1 ?>" class="alright"><strong>Total Amount</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_qnt_frmt ?></strong></td>
						</tr>
						<tr>
							<td colspan="<?= $colsppn ?>"><strong>Narration : </strong><?= $narration ?></td>
						</tr>
						<?php if ($status == 1) { ?>
							<tr>
								<td colspan="<?= $colsppn ?>"><strong>Narration 2 : </strong><?= $narr2 ?></td>
							</tr>
							<tr>
								<td colspan="<?= $colsppn ?>"><strong>Narration 3 : </strong><?= $narr3 ?></td>
							</tr>
						<?php } else if ($status == 2) { ?>
							<tr>
								<td colspan="<?= $colsppn ?>"><strong>Narration 2 : </strong><?= $narr2 ?></td>
							</tr>
						<?php } ?>
						<tr>
							<td colspan="<?= $colsppn ?>">
								<div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
									<strong><?= $stname ?></strong>
								</div>
							</td>
						</tr>

						<?php if ($status == -1) { ?>
							<tr class="noprint">
								<td colspan="<?= $colsppn ?>">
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
												<input type="button" class="btn btn-danger" style="font-weight:600;" name="approveDN" value="Cancel" onclick="approveCreditnote(<?= $credid ?>,<?= $srch_head ?>,<?= $status ?>,3)">
											</div>
											<div class="col-md-2" align="right" style="padding: 0px;">
												<input type="button" class="btn btn-success" style="font-weight:600;" name="approveDN" value="Initial Approve" onclick="approveCreditnote(<?= $credid ?>,<?= $srch_head ?>,<?= $status ?>,2)">
											</div>
										</div>
									</form>
								</td>
							</tr>
						<?php } else if ($status == 2) { ?>
							<tr class="noprint">
								<td colspan="<?= $colsppn ?>">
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
												<input type="button" class="btn btn-danger" style="font-weight:600;" name="approveDN" value="Cancel" onclick="approveCreditnote(<?= $credid ?>,<?= $srch_head ?>,<?= $status ?>,3)">
											</div>
											<div class="col-md-2" align="right" style="padding: 0px;">
												<input type="button" class="btn btn-success" style="font-weight:600;" name="approveDN" value="Final Approve" onclick="approveCreditnote(<?= $credid ?>,<?= $srch_head ?>,<?= $status ?>,1)">
											</div>
										</div>
									</form>
								</td>
							</tr>
						<?php }
					} else { ?>
						<tr>
							<td colspan="<?= $colsppn ?>" align="center">
								<strong style="color:red;">! No Record Found</strong>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit() {
			var divToPrint = document.getElementById('divtoprint');
			var newWin = window.open('', 'Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
			newWin.document.close();
			setTimeout(function() {
				newWin.close();
			}, 10);
		}

		function approveCreditnote(crdid, srch_head, custs, sts) {
			var narr = '';
			if (custs == -1) narr = $("#narr2").val();
			else if (custs == 2) narr = $("#narr3").val();
			var ststxt = '';
			if (custs == -1 && narr == "") {
				$("#errormsg").html("! Narration 2 Required");
				$("#errordiv").show();
				$("#narr2").focus();
				return false;
			} else if (custs == 2 && narr == "") {
				$("#errormsg").html("! Narration 3 Required");
				$("#errordiv").show();
				$("#narr3").focus();
				return false;
			} else {
				$("#errormsg").html("");
				$("#errordiv").hide();
				if (sts == 2) ststxt = "Initially Approve";
				else if (sts == 1) ststxt = "Finally Approve";
				else if (sts == 3) ststxt = "Cancel";
				var isconfirm = confirm("Are you sure to " + ststxt + " the Credit Note ?");
				if (isconfirm == true) {
					$.ajax({
						url: "util.php",
						type: "POST",
						data: {
							action: "CdnApproval",
							crdid: crdid,
							srch_head: srch_head,
							narr: narr,
							custs: custs,
							sts: sts
						},
						success: function(res) {
							$(".modal-body").html(res);
						}
					});
				}
			}
		}
	</script>
<?php
} else if ($action == "CdnApproval") {
	$crdid = $_REQUEST['crdid'];
	$custs = $_REQUEST['custs'];
	$sts = $_REQUEST['sts'];
	$narr = $_REQUEST['narr'];

	include('../workflownotif.php');

	//============Approval=============
	$created_by = $db->shownamefromidAlt("created_by", "credit_notes", "id=$crdid");
	$dbdate = $db->shownamefromidAlt("return_date", "credit_notes", "id=$crdid");
	$dbyear = date("Y", strtotime($dbdate));
	if ($custs == 2 && $sts == 1) { //final approve
		$creditnocount = $db->shownamefromidAlt("COUNT(creditnote_no)", "credit_notes", "creditnote_no IS NOT NULL AND creditnote_no!='' AND status=1 AND YEAR(return_date)=$dbyear");
		$nextcreditnocount = $creditnocount + 1;
		$credno = $updtpost['creditnote_no'] = "CRN" . date("y", strtotime($dbdate)) . sprintf('%06d', $nextcreditnocount);
		$updtpost['narr3'] = $narr;
		$updtpost['approved_by'] = $_SESSION['ERP_SESS_ID'];
		$updtpost['updated'] = date("Y-m-d H:i:s");

		//=========Work Flow Notification============
		$created_on = date('Y-m-d H:i:s');
		$page_url = "finance/credit_note_dtl.php?credid=$crdid";
		$type_name = "Credit Note";
		$msg = $type_name . " $credno is Finally Approved.";
		$apprv_id = $created_by;
		saveNotice($con, $crdid, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
		//=========Work Flow Notification============
	} else if ($custs == 2 && $sts == 3) { //cancelled in final stage
		$updtpost['narr3'] = $narr;
		$updtpost['approved_by'] = $_SESSION['ERP_SESS_ID'];
		$updtpost['updated'] = date("Y-m-d H:i:s");

		//=========Work Flow Notification============
		$created_on = date('Y-m-d H:i:s');
		$page_url = "finance/credit_note_dtl.php?credid=$crdid";
		$type_name = "Credit Note";
		$msg = $type_name . " is Cancelled.";
		$apprv_id = $created_by;
		saveNotice($con, $crdid, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
		//=========Work Flow Notification============
	} else if ($custs == -1 && $sts == 2) {
		$updtpost['narr2'] = $narr;
		$updtpost['ini_app_by'] = $_SESSION['ERP_SESS_ID'];
		$updtpost['ini_app_dt'] = date("Y-m-d H:i:s");
		//=========Work Flow Notification============
		$created_on = date('Y-m-d H:i:s');
		$page_url = "finance/credit_note_dtl.php?credid=$crdid";
		$type_name = "Credit Note";
		$msg = $type_name . " is Pending for Final Approval";
		$apprv_id = "584"; //prabodh
		saveNotice($con, $crdid, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
		//=========Work Flow Notification============
	} else if ($custs == -1 && $sts == 3) {
		$updtpost['narr2'] = $narr;
		$updtpost['ini_app_by'] = $_SESSION['ERP_SESS_ID'];
		$updtpost['ini_app_dt'] = date("Y-m-d H:i:s");
		//=========Work Flow Notification============
		$created_on = date('Y-m-d H:i:s');
		$page_url = "finance/credit_note_dtl.php?credid=$crdid";
		$type_name = "Credit Note";
		$msg = $type_name . " is Cancelled";
		$apprv_id = $created_by;
		saveNotice($con, $crdid, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
		//=========Work Flow Notification============
	}
	//$updatepost['narr2'] = $_REQUEST['narr2'];
	$updtpost['status'] = $sts; //Approved or cancelled
	$updateqry = $db->updaterecord($updtpost, "credit_notes", "id=$crdid");
	//============Approval=============
} else if ($action == "invoicedtl") {
	$dispatchid = $_REQUEST['invid'];
	$disquery = $db->getRecordsfromDatabase("*", "dd_crmwtp_dispatch_details", "id=$dispatchid", "", "");
	$disitmqry = $db->getRecordsfromDatabase("material_id,dispatch_qty", "dd_crmwtp_dispatch_items", "dispatch_id=$dispatchid", "id DESC", "");
	$disitemcnt = $disitmqry->num_rows;
	if ($disitemcnt > 0) {
		while ($disrec = $disquery->fetch_assoc()) {
			$cust_id = $disrec['customer'];
			$do_id = $disrec['do_id'];
			$so_no = $disrec['so_no'];
			$invoice_no = $disrec['invoice_no'];
			$invoice_date = $disrec['invoice_date'];
			$format_invoice_date = date("d M Y", strtotime($invoice_date));
			$challan_no = $disrec['challan_no'];
			$challan_date = $disrec['challan_date'];
			$format_challan_date = date("d M Y", strtotime($challan_date));
			$total_amt = $disrec['challan_amount'];
			$total_amt_frmt = number_format((float)$total_amt, 2, '.', '');

			$transporter = $disrec['transporter'];
			$lr_no = $disrec['lr_no'];
			$vehicle_no = $disrec['vehicle_no'];
			$mode = $disrec['mode'];
			$driver_name = $disrec['driver_name'];
			$driver_contno = $disrec['driver_contno'];

			$status = $disrec['dispatch_status']; //3:Factory Approval
			$created_by = $disrec['created_by'];
			$approved_by_id = $disrec['approved_by_id'];
			if ($status == 1) {
				$stname = "Final Approved (Both Finance & Factory Approved)";
				$ststyle = "success";
			} else if ($status == 2) {
				$stname = "! Pending";
				$ststyle = "danger";
			}

			$po_id = $db->shownamefromidAlt("po_id", "dd_crmwtp_solist", "id=$do_id");
			$company_address = $db->shownamefromidAlt("company_address", "dd_crmwtp_po_details", "id=$po_id");
			$head_id = $db->shownamefromidAlt("subtype", "dd_crmwtp_po_details", "id=$po_id");
			$subtypenm = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$head_id");
			$to_org_id = $db->shownamefromidAlt("organisation", "dd_crmwtp_po_details", "id=$po_id");
			$compdtlqry = $db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "id=$company_address AND org_id=$to_org_id AND addrss_type='Billing Address'", "", "");
			while ($compdtlrec = $compdtlqry->fetch_assoc()) {
				$sid = $compdtlrec['sid'];
				$addrs_1 = $compdtlrec['addrs_1'];
				$addrs_2 = $compdtlrec['addrs_2'];
				$addrs_3 = $compdtlrec['addrs_3'];
				$gst_no = $compdtlrec['gst_no'];
			}
			$orgstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$sid");

			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
			$custdtlqry = $db->getRecordsfromDatabase("companynm,bilstate,gstin,biladd,bilcity,bilzip,bilcntry", "fin_customers", "id=$cust_id", "", "");
			while ($custdtlrec = $custdtlqry->fetch_assoc()) {
				$companynm = $custdtlrec['companynm'];
				$bilstate = $custdtlrec['bilstate'];
				$gstin = $custdtlrec['gstin'];
				$biladd = $custdtlrec['biladd'];
				$bilcity = $custdtlrec['bilcity'];
				$bilzip = $custdtlrec['bilzip'];
				$bilcntry = $custdtlrec['bilcntry'];
			}
			$custstname = $db->shownamefromidAlt("sname", "crmwtp_state", "id=$bilstate");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
		}
	} ?>

	<div class="row" style="padding:5px 0px;">
		<div class="col-md-12" style="padding:0px;">
			<!-- <div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?= $stname ?></strong>
    		</div> -->
			<div class="col-md-9" align="right">
				<form method="POST" action="pdfdownload.php">
					<input type="hidden" name="action" value="inv_detail">
					<input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
					<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
				</form>
			</div>
			<div class="col-md-2" align="right">
				<form method="POST" action="excelexport.php">
					<input type="hidden" name="action" value="inv_detail">
					<input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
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
				<tr>
					<td colspan="4"><strong>Dispatch Details</strong></td>
				</tr>
				<tr>
					<td>
						<!-- <strong>Head : </strong><?= $subtypenm ?><br> -->
						<strong>Invoice No : </strong><?= $invoice_no ?><br>
						<strong>Challan No : </strong><?= $challan_no ?><br>
						<strong>SO No : </strong><?= $so_no ?><br>
						<strong>Invoice Date : </strong><?= $format_invoice_date ?><br>
						<strong>Challan Date : </strong><?= $format_challan_date ?><br>
						<strong>Entered By : </strong><?= $fullname ?>
					</td>
					<td>
						<strong>Transporter : </strong><?= $transporter ?><br>
						<strong>LR No : </strong><?= $lr_no ?><br>
						<strong>Vehicle No : </strong><?= $vehicle_no ?><br>
						<strong>Mode : </strong><?= $mode ?><br>
						<strong>Driver Name : </strong><?= $driver_name ?><br>
						<strong>Driver No : </strong><?= $driver_contno ?>
					</td>
					<td>
						<strong>Organisation</strong><br>
						<?= $organisation ?><br><?= $addrs_1 ?><br>
						<?= $addrs_2 ?><br><?= $addrs_3 ?>, <?= $orgstatename ?><br>
						<strong>GST No : </strong><?= $gst_no ?>
					</td>
					<td>
						<strong>Customer/Company</strong><br>
						<?= $companynm ?><br><?= $biladd ?><br>
						<?= $bilcity ?>-<?= $bilzip ?><br>
						<?= $custstname ?>, <?= $bilcntry ?><br>
						<strong>GST No : </strong><?= $gstin ?>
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
					$tot_qnt = 0;

					if ($disitemcnt > 0) {
						$tot_taxable = 0;
						$tot_igst = 0;
						$tot_cgst = 0;
						$tot_sgst = 0;
						while ($disitemrec = $disitmqry->fetch_assoc()) {
							//$id=$disitemrec['id'];
							//$creditnote_id=$disitemrec['creditnote_id'];
							$mat_id = $disitemrec['material_id'];
							$model_name = $db->shownamefromidAlt("model_name", "crmwtp_product_details", "id=$mat_id");
							$dispqnty = $disitemrec['dispatch_qty'];

							$itmdtlqry = $db->getRecordsfromDatabase("uom,hsn,rate,igst,cgst,sgst", "dd_crmwtp_po_items", "po_id=$po_id AND material_id=$mat_id", "", "");
							while ($itmdtlrec = $itmdtlqry->fetch_assoc()) {
								$uom = $itmdtlrec['uom'];
								$hsn = $itmdtlrec['hsn'];
								$rate_per_qty = $itmdtlrec['rate'];
								$igst = $itmdtlrec['igst'];
								$cgst = $itmdtlrec['cgst'];
								$sgst = $itmdtlrec['sgst'];
							}

							$tot_taxable += $disp_qty_amt = $rate_per_qty * $dispqnty;

							//$igst=$disitemrec['igst'];
							if ($igst > 0) {
								$igst_amnt = ($igst / 100) * $disp_qty_amt;
								$tot_igst += $igst_amnt = number_format((float)$igst_amnt, 2, '.', '');
							} else $igst_amnt = '0.00';
							//$cgst=$disitemrec['cgst'];
							if ($cgst > 0) {
								$cgst_amnt = ($cgst / 100) * $disp_qty_amt;
								$tot_cgst += $cgst_amnt = number_format((float)$cgst_amnt, 2, '.', '');
							} else $cgst_amnt = '0.00';
							//$sgst=$disitemrec['sgst'];
							if ($sgst > 0) {
								$sgst_amnt = ($sgst / 100) * $disp_qty_amt;
								$tot_sgst += $sgst_amnt = number_format((float)$sgst_amnt, 2, '.', '');
							} else $sgst_amnt = '0.00';
							$tottax = $igst_amnt + $cgst_amnt + $sgst_amnt;
							$total = $disp_qty_amt + $tottax;
							$total = number_format((float)$total, 2, '.', '');
							$tot_qnt += $total;
							$sl++;
					?>
							<tr>
								<td><?= $sl ?></td>
								<td><?= $model_name ?></td>
								<td><?= $hsn ?></td>
								<td class="alright"><?= $dispqnty ?></td>
								<td><?= $uom ?></td>
								<td class="alright">&#8377;<?= $rate_per_qty ?></td>
								<td class="alright">&#8377;<?= $disp_qty_amt ?></td>
								<td class="alright">
									&#8377;<?php if ($igst > 0) echo $igst_amnt . "<br>@" . (int)$igst . "%";
											else echo $igst; ?>
								</td>
								<td class="alright">
									&#8377;<?php if ($cgst > 0) echo $cgst_amnt . "<br>@" . (int)$cgst . "%";
											else echo $cgst; ?>
								</td>
								<td class="alright">
									&#8377;<?php if ($sgst > 0) echo $sgst_amnt . "<br>@" . (int)$sgst . "%";
											else echo $sgst; ?>
								</td>
								<td class="alright">&#8377;<?= $total ?></td>
							</tr>
						<?php
						}
						$tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
						$tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
						$tot_igst = number_format((float)$tot_igst, 2, '.', '');
						$tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
						$tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
						$tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
						$tot_gst = number_format((float)$tot_gst, 2, '.', '');
						?>
						<tr>
							<td colspan="6" class="alright"><strong>Total</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_taxable ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_igst ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_cgst ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_sgst ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_qnt_frmt ?></strong></td>
						</tr>
						<tr>
							<td colspan="10" class="alright"><strong>Total Taxable</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_taxable ?></strong></td>
						</tr>
						<tr>
							<td colspan="10" class="alright"><strong>Total GST</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_gst ?></strong></td>
						</tr>
						<tr>
							<td colspan="10" class="alright"><strong>Total Amount</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_qnt_frmt ?></strong></td>
						</tr>
						<tr>
							<td colspan="11">
								<div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
									<strong><?= $stname ?></strong>
								</div>
							</td>
						</tr>
					<?php } else { ?>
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
		function printit() {
			var divToPrint = document.getElementById('divtoprint');
			var newWin = window.open('', 'Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
			newWin.document.close();
			setTimeout(function() {
				newWin.close();
			}, 10);
		}
	</script>
<?php
} else if ($action == "epcinvoicedtl") {
	$dispatchid = $_REQUEST['invid'];
	$unique_id = $db->shownamefromidAlt("unique_id", "prj_billprint", "id=$dispatchid");

	$disquery = $db->getRecordsfromDatabase("*", "prj_billprint", "id=$dispatchid", "", "");
	$disitmqry = $db->getRecordsfromDatabase("bms_desc,total_unit,rate,igst,cgst,sgst,gst_val,amount", "prj_amt_details", "unique_id=$unique_id", "id ASC", "");
	$disitemcnt = $disitmqry->num_rows;
	if ($disitemcnt > 0) {
		while ($disrec = $disquery->fetch_assoc()) {
			$client_name = $disrec['client_name'];
			$orgn = $disrec['orgn'];
			$billing_from = $disrec['billing_from'];
			$invoice_no = $disrec['inv_no'];
			$invoice_date = $disrec['ins_date'];
			$format_invoice_date = date("d M Y", strtotime($invoice_date));
			$status = $disrec['second_approve_status'];
			$created_by = $disrec['prprd_by_id'];
			if ($status == 1) {
				$stname = "Final Approved";
				$ststyle = "success";
			} else {
				$stname = "Pending";
				$ststyle = "warning";
			}
			$subtypenm = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=12");
			$compdtlqry = $db->getRecordsfromDatabase("addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "org_id=$orgn AND addrss_type='Billing Address' AND sid=$billing_from", "", "");
			while ($compdtlrec = $compdtlqry->fetch_assoc()) {
				$addrs_1 = $compdtlrec['addrs_1'];
				$addrs_2 = $compdtlrec['addrs_2'];
				$addrs_3 = $compdtlrec['addrs_3'];
				$gst_no = $compdtlrec['gst_no'];
			}

			$orgstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$billing_from");

			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
			$custdtlqry = $db->getRecordsfromDatabase("companynm,bilstate,gstin,biladd,bilcity,bilzip,bilcntry", "fin_customers", "companynm='$client_name'", "", "");
			while ($custdtlrec = $custdtlqry->fetch_assoc()) {
				$companynm = $custdtlrec['companynm'];
				$bilstate = $custdtlrec['bilstate'];
				$gstin = $custdtlrec['gstin'];
				$biladd = $custdtlrec['biladd'];
				$bilcity = $custdtlrec['bilcity'];
				$bilzip = $custdtlrec['bilzip'];
				$bilcntry = $custdtlrec['bilcntry'];
			}
			$custstname = $db->shownamefromidAlt("sname", "crmwtp_state", "id=$bilstate");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgn");
		}
	} ?>

	<div class="row" style="padding:5px 0px;">
		<div class="col-md-12" style="padding:0px;">
			<!-- <div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?= $stname ?></strong>
    		</div> -->
			<div class="col-md-9" align="right">
				<form method="POST" action="pdfdownload.php">
					<input type="hidden" name="action" value="epcinvdetail">
					<input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
					<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
				</form>
			</div>
			<div class="col-md-2" align="right">
				<form method="POST" action="excelexport.php">
					<input type="hidden" name="action" value="epcinvdetail">
					<input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
					<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
				</form>
			</div>
			<div class="col-md-1" align="right" style="padding-left:0px;">
				<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
			</div>
		</div>
	</div>
	<style type="text/css">
		.fixdd {
			width: 33%;
			word-wrap: break-word;
			vertical-align: top;
		}
	</style>
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr>
					<td colspan="3"><strong>Dispatch Details</strong></td>
				</tr>
				<tr>
					<td>
						<strong>Head : </strong><?= $subtypenm ?><br>
						<strong>Invoice No : </strong><?= $invoice_no ?><br>
						<strong>Invoice Date : </strong><?= $format_invoice_date ?><br>
						<strong>Entered By : </strong><?= $fullname ?>
					</td>
					<td class="fixdd">
						<strong>Organisation</strong><br>
						<?= $organisation ?><br><?= $addrs_1 ?><br>
						<?= $addrs_2 ?><br><?= $addrs_3 ?>, <?= $orgstatename ?><br>
						<strong>GST No : </strong><?= $gst_no ?>
					</td>
					<td class="fixdd">
						<strong>Customer/Company</strong><br>
						<?= $companynm ?><br><?= $biladd ?><br>
						<?= $bilcity ?>-<?= $bilzip ?><br>
						<?= $custstname ?>, <?= $bilcntry ?><br>
						<strong>GST No : </strong><?= $gstin ?>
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
					$tot_qnt = 0;
					if ($disitemcnt > 0) {
						$tot_taxable = 0;
						$tot_igst = 0;
						$tot_cgst = 0;
						$tot_sgst = 0;
						while ($disitemrec = $disitmqry->fetch_assoc()) {
							$model_name = $disitemrec['bms_desc'];
							$dispqnty = $disitemrec['total_unit'];
							$uom = $disitemrec['uom'];
							$hsn = $disitemrec['hsn'];
							$rate_per_qty = $disitemrec['rate'];
							$igst = $disitemrec['igst'];
							$cgst = $disitemrec['cgst'];
							$sgst = $disitemrec['sgst'];
							$tottax = $disitemrec['gst_val'];
							$total = $disitemrec['amount'];
							$tot_taxable += $disp_qty_amt = $rate_per_qty * $dispqnty;
							if ($igst > 0) {
								$igst_amnt = ($igst / 100) * $disp_qty_amt;
								$tot_igst += $igst_amnt = number_format((float)$igst_amnt, 2, '.', '');
							} else $igst_amnt = '0.00';
							if ($cgst > 0) {
								$cgst_amnt = ($cgst / 100) * $disp_qty_amt;
								$tot_cgst += $cgst_amnt = number_format((float)$cgst_amnt, 2, '.', '');
							} else $cgst_amnt = '0.00';
							if ($sgst > 0) {
								$sgst_amnt = ($sgst / 100) * $disp_qty_amt;
								$tot_sgst += $sgst_amnt = number_format((float)$sgst_amnt, 2, '.', '');
							} else $sgst_amnt = '0.00';
							$total = number_format((float)$total, 2, '.', '');
							$tot_qnt += $total;
							$sl++;
					?>
							<tr>
								<td><?= $sl ?></td>
								<td><?= $model_name ?></td>
								<td class="alright"><?= $dispqnty ?></td>
								<td class="alright">&#8377;<?= $rate_per_qty ?></td>
								<td class="alright">&#8377;<?= $disp_qty_amt ?></td>
								<td class="alright">
									&#8377;<?php if ($igst > 0) echo $igst_amnt . "<br>@" . (int)$igst . "%";
											else echo $igst_amnt; ?>
								</td>
								<td class="alright">
									&#8377;<?php if ($cgst > 0) echo $cgst_amnt . "<br>@" . (int)$cgst . "%";
											else echo $cgst_amnt; ?>
								</td>
								<td class="alright">
									&#8377;<?php if ($sgst > 0) echo $sgst_amnt . "<br>@" . (int)$sgst . "%";
											else echo $sgst_amnt; ?>
								</td>
								<td class="alright">&#8377;<?= $total ?></td>
							</tr>
						<?php
						}
						$tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
						$tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
						$tot_igst = number_format((float)$tot_igst, 2, '.', '');
						$tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
						$tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
						$tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
						$tot_gst = number_format((float)$tot_gst, 2, '.', '');
						?>
						<tr>
							<td colspan="4" class="alright"><strong>Total</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_taxable ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_igst ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_cgst ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_sgst ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_qnt_frmt ?></strong></td>
						</tr>
						<tr>
							<td colspan="8" class="alright"><strong>Total Taxable</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_taxable ?></strong></td>
						</tr>
						<tr>
							<td colspan="8" class="alright"><strong>Total GST</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_gst ?></strong></td>
						</tr>
						<tr>
							<td colspan="8" class="alright"><strong>Total Amount</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_qnt_frmt ?></strong></td>
						</tr>
						<tr>
							<td colspan="9">
								<div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
									<strong><?= $stname ?></strong>
								</div>
							</td>
						</tr>
					<?php } else { ?>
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
		function printit() {
			var divToPrint = document.getElementById('divtoprint');
			var newWin = window.open('', 'Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
			newWin.document.close();
			setTimeout(function() {
				newWin.close();
			}, 10);
		}
	</script>
<?php
} else if ($action == "custlist4ledger") { // Updated 19-02-2026

    $orgns  = $_REQUEST['orgns'] ?? '';
    $custid = $_REQUEST['custid'] ?? '';
    $fmdate = $_REQUEST['fdts'] ?? '';
    $todate = $_REQUEST['tdts'] ?? '';

    $fdts = date("Y-m-d", strtotime($fmdate));
    $tdts = date("Y-m-d", strtotime($todate));

    $usertype   = 11; // Manufacture Debtor
    $usrtyp     = 11; // Used in finsummary array
    $finsummary = array();

    /* ================= CUSTOMER FILTER ================= */

    if ($custid !== '' && is_numeric($custid)) {
        $custid = (int)$custid;

        $idstmt   = " AND a.customer = $custid ";
        $idstmt2  = " AND b.cust_id = $custid ";
        $idstmt3  = " AND a.expense_reasons_subgroup = $custid ";
        $idstmt4  = " AND c.nm = $custid ";
        $idstmt5  = " AND b.clientnm = $custid ";
        $idstmt6  = " AND b.particlr = $custid ";
        $idstmt7  = " AND a.seltypname = $custid ";
        $idstmt77 = " AND a.penalty_hldr_name = '$custid' ";
        $idstmt66 = " AND b.payment_creditor = '$custid' ";
        $idstmt87 = " AND a.penalty_hldr_name = '$custid' ";
        $idstmt99 = " AND x.paymentLedgerTo_no = '$custid' ";
    } else {
        $idstmt   = "";
        $idstmt2  = "";
        $idstmt3  = "";
        $idstmt4  = "";
        $idstmt5  = "";
        $idstmt6  = "";
        $idstmt7  = "";
        $idstmt77 = "";
        $idstmt66 = "";
        $idstmt87 = "";
        $idstmt99 = "";
    }

    /* ================= ORGANISATION FILTER ================= */

    if ($orgns == 1000) {
        $orgnname  = "All";
        $orgstmt   = "";
        $orgstmt1  = "";
        $orgstmt2  = "";
        $orgstmt3  = "";
        $orgstmt4  = "";
        $orgstmt5  = "";
        $orgstmt6  = "";
        $orgstmt7  = "";
        $orgstmt8  = "";
        $orgstmt9  = "";
        $orgstmt77 = "";
        $orgstmt66 = "";
        $orgstmt87 = "";
        $orgstmt99 = "";
    } else {
        $orgns = (int)$orgns;

        $orgstmt   = " AND a.org = $orgns ";
        $orgstmt1  = " AND a.org_id = $orgns ";
        $orgstmt2  = " AND b.organisation = $orgns ";
        $orgstmt3  = " AND b.org_id = $orgns ";
        $orgstmt4  = " AND a.orgnsn = $orgns ";
        $orgstmt5  = " AND a.orgnsn_name = $orgns ";
        $orgstmt6  = " AND a.organisation = $orgns ";
        $orgstmt7  = " AND c.organisation = $orgns ";
        $orgstmt8  = " AND b.to_org_id = $orgns ";
        $orgstmt9  = " AND a.orgn = $orgns ";
        $orgstmt99 = " AND x.orgId = '$orgns' ";
        $orgstmt66 = " AND b.org_id = '$orgns' ";
        $orgstmt77 = " AND a.organization_name = '$orgns' ";
        $orgstmt87 = " AND a.organization_name = '$orgns' ";

        $orgnname = $db->shownamefromidAlt(
            "organisation",
            "prj_organisation",
            "id = $orgns"
        );
    }

    /* ================= LEDGER QUERY ================= */

    $ledgerSql = "SELECT * FROM ( 
            (SELECT 11 AS usertype, 1 AS type, a.id, a.customer AS userid, d.companynm AS username, d.gstin AS gstin, a.invoice_no, NULL AS cr, a.challan_amount AS dr, a.invoice_date AS createddate FROM dd_crmwtp_dispatch_details a RIGHT JOIN dd_crmwtp_po_details c ON a.so_no = c.ref_id LEFT JOIN fin_customers d ON d.id = a.customer WHERE a.invoice_no != '' AND d.cust_status = '1' AND a.dispatch_status = '1' $orgstmt7 $idstmt )

            UNION ALL

            (SELECT 11 AS usertype, 1 AS type, a.id, a.customer AS userid, d.companynm AS username, d.gstin AS gstin, a.invoice_no, NULL AS cr, a.challan_amount AS dr, a.invoice_date AS createddate FROM factorycrm_dd_crmwtp_dispatch_details a RIGHT JOIN factorycrm_dd_crmwtp_po_details c ON a.so_no = c.ref_id LEFT JOIN fin_customers d ON d.id = a.customer WHERE a.invoice_no != '' AND d.cust_status = '1' AND a.dispatch_status = '1' $orgstmt7 $idstmt )

            UNION ALL

            (SELECT 11 AS usertype, 2 AS type, b.id, b.cust_id AS userid, d.companynm AS username, d.gstin AS gstin, b.creditnote_no AS invoice_no, b.total_amt AS cr, NULL AS dr, b.return_date AS createddate FROM credit_notes b LEFT JOIN fin_customers d ON d.id = b.cust_id WHERE b.status = '1' AND d.cust_status = '1' $orgstmt8 $idstmt2 )

            UNION ALL

            (SELECT 11 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup AS userid, d.companynm AS username, d.gstin AS gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id = b.id LEFT JOIN fin_customers d ON d.id = a.expense_reasons_subgroup WHERE b.apprvl_stg = '6' AND d.cust_status = '1' AND b.finl_aprvl = '1' AND a.expense_reasons IN($Debtors) $orgstmt2 $idstmt3 )

            UNION ALL

            (SELECT 11 AS usertype, 90 AS type, x.id, x.paymentLedgerTo_no AS userid, d.companynm AS username, d.gstin AS gstin, x.reqNo AS invoice_no, NULL AS cr, x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM fin_direct_payments x INNER JOIN fin_customers d ON x.paymentLedgerTo_no = d.id WHERE x.paymentLdrHdId IN($Debtors) AND x.status = '1' AND x.paymentType_code IN ('5') $orgstmt99 $idstmt99 )

            UNION ALL

            (SELECT 11 AS usertype, 5 AS type, a.id, c.nm AS userid, d.companynm AS username, d.gstin AS gstin, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id LEFT JOIN fin_customers d ON c.nm = d.id WHERE a.status = 1 $orgstmt1 AND c.dc_typ = 1 AND c.inv_typ IN($Debtors) $idstmt4 )

            UNION ALL

            (SELECT 11 AS usertype, 5 AS type, a.id, c.nm AS userid, d.companynm AS username, d.gstin AS gstin, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id LEFT JOIN fin_customers d ON c.nm = d.id WHERE a.status = 1 $orgstmt1 AND c.dc_typ = 2 AND c.inv_typ IN($Debtors) $idstmt4 )

            UNION ALL

            (SELECT 11 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.clientnm WHERE a.pay_approval_stat = '2' AND d.cust_status = '1' $orgstmt5 $idstmt5 AND a.trnsc_type = 'Credit' AND b.debtor_typ IN ($Debtors) )

            UNION ALL

            (SELECT 11 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.clientnm WHERE a.pay_approval_stat = '2' AND d.cust_status = '1' $orgstmt5 $idstmt5 AND a.trnsc_type = 'Debit' AND b.debtor_typ IN ($Debtors) )

            UNION ALL

            (SELECT 11 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.particlr WHERE a.pay_approval_stat = '2' AND d.cust_status = '1' $orgstmt5 $idstmt6 AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd IN ($Debtors) )

            UNION ALL

            (SELECT 11 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.particlr WHERE a.pay_approval_stat = '2' AND d.cust_status = '1' $orgstmt5 $idstmt6 AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd IN ($Debtors) )

            UNION ALL

            (SELECT 11 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.payment_creditor WHERE a.pay_approval_stat = '2' AND d.cust_status = '1' $orgstmt66 $idstmt66 AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Credit' AND b.head_id IN ($Debtors) )

            UNION ALL

            (SELECT 11 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.payment_creditor WHERE a.pay_approval_stat = '2' AND d.cust_status = '1' $orgstmt66 $idstmt66 AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Debit' AND b.head_id IN ($Debtors) )

            UNION ALL

            (SELECT 11 AS usertype, 35 AS type, a.id, a.penalty_hldr_name AS userid, d.companynm AS username, d.gstin AS gstin, a.request_no AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE a.status = '1' AND d.cust_status = '1' $idstmt77 $orgstmt77 AND a.party_name IN($Debtors) )

            UNION ALL

            (SELECT 11 AS usertype, 45 AS type, f.id, a.penalty_hldr_name AS userid, d.companynm AS username, d.gstin AS gstin, f.pnlty_rqst_no AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name IN($Debtors) LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE f.status = '1' AND d.cust_status = '1' $idstmt87 $orgstmt87 )

            UNION ALL

            (SELECT 11 AS usertype, 7 AS type, a.id, a.seltypname AS userid, d.companynm AS username, d.gstin AS gstin, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN fin_customers d ON d.id = a.seltypname WHERE a.status = '1' AND d.cust_status = '1' $orgstmt4 $idstmt7 AND a.opnbalfor IN($Debtors) AND a.opnbal_date >= '$fdts' )
        ) results
        WHERE userid IS NOT NULL
        AND userid != ''
        ORDER BY createddate ASC ";

    $ledgrres = mysqli_query($con, $ledgerSql);

    if (!$ledgrres) {
        die("Ledger Query Error: " . mysqli_error($con));
    }

    $credcnt   = mysqli_num_rows($ledgrres);
    $finreport = array();

    while ($ledgrrec = mysqli_fetch_assoc($ledgrres)) {
        $username = ucwords(strtolower(trim($ledgrrec['username'] ?? '')));
        $userid   = $ledgrrec['userid'] ?? '';

        if ($username !== '' && $userid !== '') {
            $finreport[$userid]['username'] = $username;
            $finreport[$userid]['records'][] = $ledgrrec;
        }
    }

    ksort($finreport);
    ?>
    <div class="panel-body" id="custlist4ledgerdiv" style="padding:5px; max-height:420px; overflow:auto;">

        <form id="cfr_frm" method="POST">
            <input type="hidden" id="from_date" name="from_date" value="<?= $fdts ?>">
            <input type="hidden" id="to_date" name="to_date" value="<?= $tdts ?>">
            <input type="hidden" id="orgns" name="orgns" value="<?= $orgns ?>">
            <input type="hidden" id="cust_id" name="cust_id">
        </form>

        <form method="POST" id="excelpdfrm2">
            <input type="hidden" name="action" value="custledgstmt">
            <input type="hidden" id="us_type" name="us_type" value="<?= $usertype ?>">
            <input type="hidden" id="organisation_id2" name="organisation_id" value="">
            <input type="hidden" id="frm_date2" name="frm_date" value="">
            <input type="hidden" id="t_date2" name="t_date" value="">
            <input type="hidden" id="c_id2" name="c_id" value="">
        </form>

        <table class="table table-hover table-bordered" id="mdfr" width="100%">
            <thead>
                <tr>
                    <td colspan="4" align="center">
                        <strong>Period:</strong> <?= htmlspecialchars($fmdate) ?> to <?= htmlspecialchars($todate) ?>
                    </td>
                    <td colspan="5" align="center">
                        <strong>Organisation:</strong> <?= htmlspecialchars($orgnname) ?>
                    </td>
                </tr>
                <tr class="info">
                    <th style="text-align:center;">S/N</th>
                    <th style="text-align:center;">Name</th>
                    <th style="text-align:center;">Head</th>
                    <th style="text-align:center;">GSTIN</th>
                    <th style="text-align:center;">PAN</th>
                    <th style="text-align:right;">Opening Balance</th>
                    <th style="text-align:right;">Total Debit</th>
                    <th style="text-align:right;">Total Credit</th>
                    <th style="text-align:right;">Closing Balance</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $sl          = 0;
                $all_obamnt  = 0;
                $all_dramnt  = 0;
                $all_cramnt  = 0;
                $all_cbamnt  = 0;
                $hdname      = "Manufacture Debtor";

                foreach ($finreport as $usrid => $customerData) {

                    $usrid = (int)$usrid;

                    if ($usrid <= 0) {
                        continue;
                    }

                    $usrnm  = $customerData['username'];
                    $usrdtl = $customerData['records'];

                    $sl++;
                    $tot_cr = 0;
                    $tot_db = 0;

                    if ($orgns == 1000) {
                        $openingCondition = "
                        seltypname = $usrid
                        AND opnbalfor = $usertype
                        AND opnbal_date < '$fdts'
                    ";
                    } else {
                        $openingCondition = "
                        seltypname = $usrid
                        AND opnbalfor = $usertype
                        AND orgnsn = $orgns
                        AND opnbal_date < '$fdts'
                    ";
                    }

                    $opnbalamt = $db->shownamefromidAlt(
                        "opnbalamt",
                        "fin_opening_balance",
                        $openingCondition
                    );

                    if ($opnbalamt === '' || $opnbalamt === null) {
                        $opnbalamt = 0;
                    }

                    $opening_balamnt = (float)$opnbalamt;
                    $gstin = '<p style="color:red">Not Available</p>';

                    foreach ($usrdtl as $usrrec) {

                        $ledg  = $usrrec;
                        $adjid = (int)$ledg['id'];

                        if (!empty($ledg['gstin'])) {
                            $gstin = htmlspecialchars($ledg['gstin']);
                        }

                        if ($ledg['type'] == 5) {

                            if ($ledg['dr'] !== null) {
                                $dbcnt = $db->shownamefromidAlt(
                                    "COUNT(id)",
                                    "adjustment_entry_details",
                                    "adj_id = $adjid AND dc_typ = 1"
                                );

                                if ($dbcnt > 1) {
                                    $ledg['dr'] = $db->shownamefromidAlt(
                                        "dbt",
                                        "adjustment_entry_details",
                                        "adj_id = $adjid
                                     AND dc_typ = 1
                                     AND inv_typ = $usertype
                                     AND nm = $usrid"
                                    );
                                }
                            }

                            if ($ledg['cr'] !== null) {
                                $cdcnt = $db->shownamefromidAlt(
                                    "COUNT(id)",
                                    "adjustment_entry_details",
                                    "adj_id = $adjid AND dc_typ = 2"
                                );

                                if ($cdcnt > 1) {
                                    $ledg['cr'] = $db->shownamefromidAlt(
                                        "crdt",
                                        "adjustment_entry_details",
                                        "adj_id = $adjid
                                     AND dc_typ = 2
                                     AND inv_typ = $usertype
                                     AND nm = $usrid"
                                    );
                                }
                            }
                        }

                        $dr = (float)($ledg['dr'] ?? 0);
                        $cr = (float)($ledg['cr'] ?? 0);

                        if (
                            strtotime($ledg['createddate']) >= strtotime($fdts) &&
                            strtotime($ledg['createddate']) <= strtotime($tdts)
                        ) {
                            $tot_db += $dr;
                            $tot_cr += $cr;
                        } elseif (strtotime($ledg['createddate']) < strtotime($fdts)) {
                            $opening_balamnt = $opening_balamnt + $cr - $dr;
                        }
                    }

                    $closing_balance = $opening_balamnt + $tot_cr - $tot_db;

                    /* ================= PAN / TAN DETAILS ================= */

                    $CustmerPan = "Not Available";
                    $pan_attach = "";

                    $custqry2 = mysqli_query(
                        $con,
                        "SELECT pan, tan, pan_attach, pan_or_tan_prefer
                     FROM fin_customers
                     WHERE id = '$usrid'
                     LIMIT 1"
                    );

                    if ($custqry2 && mysqli_num_rows($custqry2) > 0) {

                        $row2 = mysqli_fetch_assoc($custqry2);

                        $pan_or_tan_prefer = $row2['pan_or_tan_prefer'] ?? '';
                        $tan               = $row2['tan'] ?? '';
                        $pan_attach        = $row2['pan_attach'] ?? '';
                        $pan               = $row2['pan'] ?? '';

                        if ($pan_or_tan_prefer == '0') {
                            $CustmerPan = $pan;
                        } else {
                            $CustmerPan = $tan;
                        }

                        if (empty($CustmerPan)) {
                            $CustmerPan = "Not Available";
                        }
                    }

                    $finsummary[$usrtyp][$usrid]['username'] = $usrnm;
                    $finsummary[$usrtyp][$usrid]['gstin']    = $gstin;
                    $finsummary[$usrtyp][$usrid]['ob']       = $opening_balamnt;
                    $finsummary[$usrtyp][$usrid]['dr']       = $tot_db;
                    $finsummary[$usrtyp][$usrid]['cr']       = $tot_cr;
                    $finsummary[$usrtyp][$usrid]['cb']       = $closing_balance;

                    $all_obamnt += $opening_balamnt;
                    $all_dramnt += $tot_db;
                    $all_cramnt += $tot_cr;
                    $all_cbamnt += $closing_balance;

                    $displayOpening = number_format($opening_balamnt, 2, '.', '');
                    $displayDebit   = number_format($tot_db, 2, '.', '');
                    $displayCredit  = number_format($tot_cr, 2, '.', '');
                    $displayClosing = number_format($closing_balance, 2, '.', '');
                ?>
                    <tr>
                        <td><?= $sl ?></td>

                        <td>
                            <a onclick="showledger(<?= $usrid ?>)"
                                style="text-decoration:none; cursor:pointer;"
                                data-toggle="modal"
                                data-target="#myModal">
                                <?= htmlspecialchars($usrnm) ?>
                            </a>
                        </td>

                        <td><?= $hdname ?></td>
                        <td><?= $gstin ?></td>

                        <td>
                            <?php if (!empty($pan_attach)) { ?>
                                <a href="fileDownloader.php?action=PanDownload&file=<?= urlencode($pan_attach) ?>&pan=<?= urlencode($CustmerPan) ?>&loc=2"
                                    target="_blank">
                                    <i class="fa-solid fa-download"></i>
                                    <?= htmlspecialchars($CustmerPan) ?>
                                </a>
                            <?php } else { ?>
                                <p style="color:red; margin:0;">
                                    <?= htmlspecialchars($CustmerPan) ?>
                                </p>
                            <?php } ?>
                        </td>

                        <td align="right">&#8377;<?= $displayOpening ?></td>
                        <td align="right">&#8377;<?= $displayDebit ?></td>
                        <td align="right">&#8377;<?= $displayCredit ?></td>
                        <td align="right">&#8377;<?= $displayClosing ?></td>
                    </tr>
                <?php
                }

                if ($credcnt > 0) {
                    $all_obamnt = number_format($all_obamnt, 2, '.', '');
                    $all_dramnt = number_format($all_dramnt, 2, '.', '');
                    $all_cramnt = number_format($all_cramnt, 2, '.', '');
                    $all_cbamnt = number_format($all_cbamnt, 2, '.', '');
                ?>
                    <tr>
                        <td colspan="5" align="right"><strong>TOTAL</strong></td>
                        <td align="right">&#8377;<strong><?= $all_obamnt ?></strong></td>
                        <td align="right">&#8377;<strong><?= $all_dramnt ?></strong></td>
                        <td align="right">&#8377;<strong><?= $all_cramnt ?></strong></td>
                        <td align="right">&#8377;<strong><?= $all_cbamnt ?></strong></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
<?php
} else if($action=="custoptions"){
	$custqry=$db->getRecordsfromDatabase("id,companynm","fin_customers","cust_status='1'","companynm ASC","");
	$credcnt=$custqry->num_rows;

	if($credcnt>0){
		?>
		<select name="custid" id="custid" class="form-control select2" onchange="userfilter()">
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
    	?></select>
    	<script type="text/javascript">
			$(document).ready(function() { 
				$('.select2').select2();
			});
		</script>
    	<?php
    }
} else if($action=="epccustoptions"){

	$custqry=$db->getRecordsfromDatabase("id,companynm","fin_customers","group_type=5 AND group_subtype=12 AND cust_status='1'","companynm ASC","");
	$credcnt=$custqry->num_rows;
	if($credcnt>0){
		?>
		<select name="custid" id="custid" class="form-control select2" onchange="userfilter()">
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
    	?></select>
    	<script type="text/javascript">
			$(document).ready(function() { 
				$('.select2').select2();
			});
		</script>
    	<?php
    }
} else if ($action == "expdtl") {
	$ustype = $_REQUEST['ustype'];
	$expid = $_REQUEST['expid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry = $db->getRecordsfromDatabase("*", "exp_journal_expenditure", "journal_id=$expid", "", "");
	$crednoteqry = $db->getRecordsfromDatabase("*", "exp_journal_entry", "id=$expid", "", "");
	$credcnt = $creditqry->num_rows;

	if ($credcnt > 0) {
		while ($crenoterec = $crednoteqry->fetch_assoc()) {
			$exp_no = $crenoterec['ref_no'];
			if ($exp_no == "") $cnno = "XXXXXXXXXXXX";
			else $cnno = $exp_no;
			$exp_shtno = $crenoterec['shtno'];
			$exp_for_id = $crenoterec['employee_name'];
			$narration = $crenoterec['msg'];
			$to_org_id = $crenoterec['organisation'];
			$projectid = $crenoterec['project'];
			//$subproject=$crenoterec['subproject'];
			$status = $crenoterec['finl_aprvl'];
			$created_by = $crenoterec['entered_by'];

			if ($status == 1) {
				$stname = "Approved";
				$ststyle = "success";
			} else if ($status == 0) {
				$stname = "! Pending";
				$ststyle = "warning";
			}

			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
			$exp_for_empname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$exp_for_id");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
			$pname = $db->shownamefromidAlt("pname", "prj_project", "id=$projectid");
		}
	} ?>

	<div class="row" style="padding:5px 0px;">
		<div class="col-md-12" style="padding:0px;">
			<!-- <div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?= $stname ?></strong>
    		</div> -->
			<div class="col-md-9" align="right">
				<form method="POST" action="pdfdownload.php">
					<input type="hidden" name="action" value="suppexpdtl">
					<input type="hidden" name="expid" value="<?= $expid ?>">
					<!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
					<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
				</form>
			</div>
			<div class="col-md-2" align="right">
				<form method="POST" action="excelexport.php">
					<input type="hidden" name="action" value="suppexpdtl">
					<input type="hidden" name="expid" value="<?= $expid ?>">
					<!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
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
				<tr>
					<td colspan="2"><strong>Expense Details</strong></td>
				</tr>
				<tr>
					<td>
						<strong>Reference No : </strong><?= $cnno ?><br>
						<strong>Exp Sheet No : </strong><?= $exp_shtno ?><br>
						<!-- <strong>Expense Date : </strong><?= $format_return_date ?><br> -->
						<strong>Entered By : </strong><?= $fullname ?><br>
					</td>
					<td>
						<strong>Organisation : </strong><?= $organisation ?><br>
						<strong>Project : </strong><?= $pname ?><br>
						<strong>Expense For : </strong><?= $exp_for_empname ?>
					</td>
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="70%" align="center">Manufacture Debtor</th>
						<th width="10%" align="center">Expense Date</th>
						<th width="15%" class="alright">Amount</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$sl = 0;
					$tot_qnt = 0;

					if ($credcnt > 0) {
						$tot_amnt = 0;
						while ($creditrec = $creditqry->fetch_assoc()) {
							$id = $creditrec['id'];
							$expense_reasons = $creditrec['expense_reasons'];
							$suppid = $creditrec['expense_reasons_subgroup'];

							$return_date = $creditrec['exp_dt'];
							$format_return_date = date("d M Y", strtotime($return_date));

							$supplier_name = $db->shownamefromidAlt("companynm", "fin_customers", "id=$suppid");
							$tot_amnt += $amount = $creditrec['amount'];
							$amount = number_format((float)$amount, 2, '.', '');
							$sl++;
					?>
							<tr>
								<td><?= $sl ?></td>
								<td><?= $supplier_name ?></td>
								<td><?= $format_return_date ?></td>
								<td class="alright">&#8377;<?= $amount ?></td>
							</tr>
						<?php
						}
						//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
						$tot_amnt = number_format((float)$tot_amnt, 2, '.', '');
						?>
						<tr>
							<td colspan="3" class="alright"><strong>Total</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_amnt ?></strong></td>
						</tr>
						<tr>
							<td colspan="4"><strong>Narration : </strong><?= $narration ?></td>
						</tr>
						<tr>
							<td colspan="4">
								<div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
									<strong><?= $stname ?></strong>
								</div>
							</td>
						</tr>
					<?php } else { ?>
						<tr>
							<td colspan="4" align="center">
								<strong style="color:red;">! No Record Found</strong>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit() {
			var divToPrint = document.getElementById('divtoprint');
			var newWin = window.open('', 'Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
			newWin.document.close();
			setTimeout(function() {
				newWin.close();
			}, 10);
		}
	</script>
<?php
} else if ($action == "pmtdtl") {
	$ustype = $_REQUEST['ustype'];
	$pmtid = $_REQUEST['pmtid'];
	$trnscto = $db->shownamefromidAlt("trnscto", "fin_payment_entry", "id=$pmtid");
	if ($trnscto == 'Others') {
		$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS suplrnm,a.preqnum AS ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=$ustype", "", "");
	} else if ($trnscto == 'Collection') {
		$pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.clientnm AS suplrnm,a.preqnum AS ponum, d.upload_by, d.upload_dt, c.pr_num, c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.debtor_typ=$ustype", "", "");
	}


	//$crednoteqry=$db->getRecordsfromDatabase("*","fin_payment_entry","id=$pmtid","","");
	$pdtcnt = $pdtlqry->num_rows;
	//echo"<br>pdtcnt=".$pdtcnt;
	if ($pdtcnt > 0) {
		while ($pdtlrec = $pdtlqry->fetch_assoc()) {
			//echo"<pre>";print_r($pdtlrec);echo"</pre>";
			$orgnsn_name = $pdtlrec['orgnsn_name'];
			$bankacc_id = $pdtlrec['bankacc_id'];
			$suplrnm = $pdtlrec['suplrnm'];
			$ponum = $pdtlrec['ponum'];
			$upload_by = $pdtlrec['upload_by'];
			$upload_dt = $pdtlrec['upload_dt'];
			$pr_num = $pdtlrec['pr_num'];
			$account_num = $pdtlrec['account_num'];
			$transac_type = $pdtlrec['transac_type'];
			$transac_amt = $pdtlrec['transac_amt'];
			$transac_dt = $pdtlrec['transac_dt'];
			$payee_name = $pdtlrec['payee_name'];
			$reference = $pdtlrec['pmt_no'];
			$dscrptn = $pdtlrec['dscrptn'];
			$transac_dt = date("d-m-Y", strtotime($transac_dt));
			$upload_dt = date("d-m-Y", strtotime($upload_dt));

			$accnm = $db->shownamefromidAlt("accnm", "fin_bankaccount", "id=$bankacc_id");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgnsn_name");
			$supplier_name = $db->shownamefromidAlt("companynm", "fin_customers", "id=$suplrnm");
			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$upload_by");
		}
	} ?>

	<div class="row" style="padding:5px 0px;">
		<div class="col-md-12" style="padding:0px;">
			<!-- <div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?= $stname ?></strong>
    		</div> -->
			<div class="col-md-9" align="right">
				<form method="POST" action="pdfdownload.php">
					<input type="hidden" name="action" value="pmtdtl">
					<input type="hidden" name="pmtid" value="<?= $pmtid ?>">
					<!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
					<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
				</form>
			</div>
			<div class="col-md-2" align="right">
				<form method="POST" action="excelexport.php">
					<input type="hidden" name="action" value="pmtdtl">
					<input type="hidden" name="pmtid" value="<?= $pmtid ?>">
					<!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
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
				<tr>
					<td colspan="2"><strong>Payment Details</strong></td>
				</tr>
				<tr>
					<td>
						<strong>Reference No : </strong><?= $reference ?><br>
						<strong>PO Number : </strong><?= $ponum ?><br>
						<strong>PR Number : </strong><?= $pr_num ?><br>
						<strong>Transaction Type : </strong><?= $transac_type ?><br>
						<strong>Transaction Amount : </strong><?= $transac_amt ?><br>
						<strong>Transaction Date : </strong><?= $transac_dt ?><br>
						<strong>Description : </strong><?= $dscrptn ?><br>
					</td>
					<td>
						<strong>Organisation : </strong><?= $organisation ?><br>
						<strong>Supplier Name : </strong><?= $supplier_name ?><br>
						<strong>Payee Name : </strong><?= $payee_name ?><br>
						<strong>Bank Name : </strong><?= $accnm ?><br>
						<strong>Account No : </strong><?= $account_num ?><br>
						<strong>Statement Uploaded On : </strong><?= $upload_dt ?><br>
						<strong>Statement Uploaded By : </strong><?= $fullname ?><br>
					</td>
				</tr>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit() {
			var divToPrint = document.getElementById('divtoprint');
			var newWin = window.open('', 'Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
			newWin.document.close();
			setTimeout(function() {
				newWin.close();
			}, 10);
		}
	</script>
<?php
} else if ($action == "adjdtl") {
	$adjid = $_REQUEST['adjid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry = $db->getRecordsfromDatabase("*", "adjustment_entry_details", "adj_id=$adjid", "", "");
	$crednoteqry = $db->getRecordsfromDatabase("*", "adjustment_entry", "id=$adjid", "", "");
	$credcnt = $creditqry->num_rows;

	if ($credcnt > 0) {
		while ($crenoterec = $crednoteqry->fetch_assoc()) {
			$adj_no = $crenoterec['adj_no'];
			if ($adj_no == "") $cnno = "XXXXXXXXXXXX";
			else $cnno = $adj_no;
			$enterby = $crenoterec['enterby'];
			$org_id = $crenoterec['org_id'];
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
			//$descp=$crenoterec['descp']; // this is not used after 2nd stage work compelted in Adjustment entry
			$status = $crenoterec['status'];
			$entry_date = $crenoterec['entry_date'];
			$format_entry_date = date("d M Y", strtotime($entry_date));

			if ($status == 1) {
				$stname = "Approved";
				$ststyle = "success";
			} else if ($status == 0) {
				$stname = "! Pending";
				$ststyle = "warning";
			}
		}
	} ?>

	<div class="row" style="padding:5px 0px;">
		<div class="col-md-12" style="padding:0px;">
			<!-- <div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?= $stname ?></strong>
    		</div> -->
			<div class="col-md-9" align="right">
				<form method="POST" action="pdfdownload.php">
					<input type="hidden" name="action" value="suppadjdtl">
					<input type="hidden" name="adjid" value="<?= $adjid ?>">
					<!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
					<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
				</form>
			</div>
			<div class="col-md-2" align="right">
				<form method="POST" action="excelexport.php">
					<input type="hidden" name="action" value="suppadjdtl">
					<input type="hidden" name="adjid" value="<?= $adjid ?>">
					<!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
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
				<tr>
					<td colspan="2"><strong>Adjustment Entry Details</strong></td>
				</tr>
				<tr>
					<td>
						<strong>Ref No : </strong><?= $cnno ?><br>
						<strong>Entry Date : </strong><?= $format_entry_date ?><br>
						<strong>Entered By : </strong><?= $enterby ?><br>
					</td>
					<td>
						<strong>Organisation : </strong><?= $organisation ?><br>
					</td>
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="45%">Name</th>
						<th width="30%">Head</th>
						<th width="10%" class="alright">Debit</th>
						<th width="10%" class="alright">Credit</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$sl = 0;
					$tot_dbt = 0;
					$tot_cdt = 0;

					if ($credcnt > 0) {
						//$tot_amnt=0;
						while ($creditrec = $creditqry->fetch_assoc()) {
							//$id=$creditrec['id'];
							$inv_typ = $creditrec['inv_typ'];
							$nm = $creditrec['nm'];
							$tot_dbt += $dbt = $creditrec['dbt'];
							$tot_cdt += $crdt = $creditrec['crdt'];
							//echo"<br>inv_typ=".$inv_typ;
							$subtypeqry = $db->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$inv_typ", "", "");
							while ($subtyperec = $subtypeqry->fetch_assoc()) {
								$subtypenm = $subtyperec['subtypenm'];
								$subtypenm = ucwords(strtolower($subtypenm));
								$lnkwith = $subtyperec['lnkwith'];
								$col_nm = $subtyperec['col_nm'];
							}

							if ($col_nm != '' && $lnkwith != '') {
								$supplier_name = $db->shownamefromidAlt($col_nm, $lnkwith, "id=$nm");
								$supplier_name = ucwords(strtolower($supplier_name));
							} else {
								$supplier_name = '';
							}


							//$tot_amnt+=$amount=$creditrec['amount'];
							$dbt = number_format((float)$dbt, 2, '.', '');
							$crdt = number_format((float)$crdt, 2, '.', '');
							$sl++;

					?>
							<tr>
								<td><?= $sl ?></td>
								<td><?= $supplier_name ?></td>
								<td><?= $subtypenm ?></td>
								<td class="alright">&#8377;<?= $dbt ?></td>
								<td class="alright">&#8377;<?= $crdt ?></td>
							</tr>
						<?php
						}
						//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
						$tot_dbt = number_format((float)$tot_dbt, 2, '.', '');
						$tot_cdt = number_format((float)$tot_cdt, 2, '.', '');
						?>
						<tr>
							<td colspan="3" class="alright"><strong>Total</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_dbt ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_cdt ?></strong></td>
						</tr>
						<tr class="noprint">
							<td colspan="5">
								<div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
									<strong><?= $stname ?></strong>
								</div>
							</td>
						</tr>
					<?php } else { ?>
						<tr>
							<td colspan="5" align="center">
								<strong style="color:red;">! No Record Found</strong>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
			<?php
			$checkHistory  = $db->noofRecordcheck('id', 'adjustment_actn_history', "adj_id=$adjid");
			if ($checkHistory != 0) { ?>
				<div class="panel panel-default" style="margin-bottom: 10px !important;">
					<div class="panel-heading" style="background-color: #e1e0d1;">
						<h5 class="p-0 m-0">Action History</h5>
					</div>
					<div class="panel-body p-1">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive">
							<table class="table table-striped table-hover table-bordered" style="margin-bottom: 0px;">
								<thead>
									<tr style="background-color: gainsboro;">
										<th class="text-center align-middle">Status</th>
										<th class="text-center align-middle">By</th>
										<th class="text-center align-middle">Message/ Instruction</th>
										<th class="text-center align-middle">Date</th>
										<th class="text-center align-middle">Time</th>
										<th class="text-center align-middle">IP Address</th>
									</tr>
								</thead>
								<tbody>
									<?php $getbmsqr = mysqli_query($con, "SELECT b.*, a.fullname FROM adjustment_actn_history b LEFT JOIN mstr_emp a ON a.id=b.CreatedBy WHERE b.adj_id=$adjid");
									while ($fthbms = mysqli_fetch_object($getbmsqr)) {
										$remark = $fthbms->remark;
										$fullname = $fthbms->fullname;
										$descp = $fthbms->descp;
										$appv_ips = $fthbms->ip_address;
										$statusAk = $fthbms->status;
										$cret_date = date($SiteDateFrmt, strtotime($fthbms->createdDt));
										$cret_time = date("H:i a", strtotime($fthbms->createdDt));
										$SpStatusFun  = $db->getStsandStsdtlsStyle($statusAk);
										$detststyle = $SpStatusFun['detststyle'];
									?>
										<tr>
											<td class="text-center align-middle <?php echo $detststyle; ?>"><?php echo $remark; ?></td>
											<td class="text-center align-middle"><?php echo $fullname; ?></td>
											<td class="text-center align-middle"><?php echo $descp; ?></td>
											<td class="text-center align-middle"><?php echo $cret_date; ?></td>
											<td class="text-center align-middle"><?php echo $cret_time; ?></td>
											<td class="text-center align-middle"><?php echo $appv_ips; ?></td>
										</tr>
									<?php } ?>
								</tbody>
							</table>
						</div>

					</div>
				</div>
			<?php
			} else {
				$result3 = mysqli_query($con, "SELECT descp,approved_by,approval_desc,approval_date,in_app_date,in_app_desc,in_app_by FROM adjustment_entry WHERE id='$adjid'");
				while ($fetchp3 = mysqli_fetch_object($result3)) {

					$Raiserdescp = $fetchp3->descp;
					$approved_by = $fetchp3->approved_by;
					$approval_desc = $fetchp3->approval_desc;
					$approval_date = $fetchp3->approval_date;
					$fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $approved_by");
					if ($status == 0) $status_name = "<strong style='color:orange;'>Pending</strong>";
					else if ($status == 2) {
						$status_name = "<strong style='color:yellowgreen;'>Initially Approved</strong>";
						$approval_desc = $fetchp3->in_app_desc;
						$fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $fetchp3->in_app_by");
						$approval_date = $fetchp3->in_app_date;
					} else if ($status == 1) {
						$status_name = "<strong style='color:green;'>Approved</strong>";
						//$status_name="<strong style='color:yellowgreen;'>Initially Approved</strong>";
						$in_approval_desc = $fetchp3->in_app_desc;
						$in_fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $fetchp3->in_app_by");
						$in_approval_date = $fetchp3->in_app_date;
					} else if ($status == 6) {
						$status_name = "<strong style='color:red;'>Cancelled</strong>";
						if ($fetchp3->approved_by == '' || $fetchp3->approved_by == NULL) {
							$approval_desc = $fetchp3->in_app_desc;
							$fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $fetchp3->in_app_by");
							$approval_date = $fetchp3->in_app_date;
						}
					}
				} ?>
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12">
								<div class="form-group">
									<strong>Creator Description : <?= $in_fullname ?> on <?= $Raiserdescp ?></strong>.
								</div>
							</div>
							<?php
							if ($status == 1) { ?>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<label for="dtt">Initial Approval Description : </label>
										<?= $in_approval_desc ?>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<strong>Initially Approved By <?= $in_fullname ?> on <?= $in_approval_date ?></strong>.
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<label for="dtt">Approval Description : </label>
										<?= $approval_desc ?>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<strong>Approved By <?= $fullname ?> on <?= $approval_date ?></strong>.
									</div>
								</div>
							<?php } else if ($status == 2) { ?>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<label for="dtt">Initial Approval Description : </label>
										<?= $approval_desc ?>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<strong>Initially Approved By <?= $fullname ?> on <?= $approval_date ?></strong>.
									</div>
								</div>
							<?php } else if ($status == 6) { ?>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<label for="dtt">Cancel Description : </label>
										<?= $approval_desc ?>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<strong>Cancelled By <?= $fullname ?> on <?= $approval_date ?></strong>.
									</div>
								</div>
							<?php }
							?>
						</div>
					</div>
				</div>
			<?php
			} ?>
		</div>
	</div>
	<script type="text/javascript">
		function printit() {
			var divToPrint = document.getElementById('divtoprint');
			var newWin = window.open('', 'Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
			newWin.document.close();
			setTimeout(function() {
				newWin.close();
			}, 10);
		}
	</script>
<?php
} else if ($action == "showledgerstmt") {
	$from_date = $_POST['from_date'];
	$to_date = $_POST['to_date'];
	$orgns = $_POST['orgns'];
	$cust_id = $_POST['cust_id'];

	//==============use function=========
	$en_ledgdtls = $db->getLedgerstatement($from_date, $to_date, $orgns, $cust_id);
	$ledgdtls = json_decode($en_ledgdtls, true);
	$fromdate = $ledgdtls['fromdate'];
	$todate = $ledgdtls['todate'];
	$organisation = $ledgdtls['organisation'];
	$companynm = $ledgdtls['companynm'];
	$ob = $ledgdtls['ob'];
	if (isset($ledgdtls['filter_ledg_array'])) {
		$filter_ledg_array = $ledgdtls['filter_ledg_array'];
	}?>
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-heading">
			<div class="row">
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

			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
				<thead>
					<tr class="warning">
						<td colspan="4">
							<strong>Customer Name : </strong><?= $companynm ?><br>
							<strong>Organisation : </strong><?= $organisation ?>
						</td>
						<td colspan="3">
							<strong>Period : </strong><?= $fromdate ?> to <?= $todate ?><br>
							<?php if (isset($ob)) { ?><strong>Opening Balance : </strong>&#8377;<?= $ob ?><?php } ?>
						</td>
					</tr>
					<tr class="info">
						<th style="text-align: center;">S/N</th>
						<th style="text-align: center;">Date</th>
						<th style="text-align: center;">Referance</th>
						<th style="text-align: center;">Particulars</th>
						<th style="text-align: right;">Dr.</th>
						<th style="text-align: right;">Cr.</th>
						<th style="text-align: right;">Balance</th>
					</tr>
				</thead>
				<tbody>
					<?php
                    $filter_ledg_array = $filter_ledg_array ?? [];
					if (count($filter_ledg_array) > 0) {
						$sl = 0;
						$all_dr = 0;
						$all_cr = 0;
						$all_bal = 0;
						foreach ($filter_ledg_array as $key => $custrec) {
							$type = $custrec['type'];
							$cn_type = '';
							if ($type == 2) $cn_type = $custrec['invtype'];
							$id = $custrec['id'];
							$invoice_no = $custrec['invoice_no'];
							$particulars = $custrec['particulars'];
							$all_dr += $dr = $custrec['dr'];
							if ($dr == "") $dr = '0.00';
							$all_cr += $cr = $custrec['cr'];
							if ($cr == "") $cr = '0.00';
							$all_bal += $bal = $custrec['bal'];
							$bal = number_format((float)$bal, 2, '.', '');
							$createddate = $custrec['createddate'];
							$createddate = date("d-m-Y", strtotime($createddate));
							$sl++;
							if ($type == 7) { ?>
								<tr>
								<?php } else if($custrec['particulars'] == 'Factory CRMWTP'){?>
                                <tr onclick="window.open('../Factory_CRM/panel/do_factory/view_dispatch_details.php?view_id=<?php echo (int)$id; ?>', '_blank');" style="cursor: pointer;">								
                                <?php } else { ?>
								<tr onclick="showInvDtls(11,<?php echo $type; ?>,<?php echo $id; ?>,'<?php echo $cn_type; ?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
								<?php } ?>
								<td align="center"><?php echo $sl; ?></td>
								<td align="center"><?php echo $createddate; ?></td>
								<td align="center"><?php echo $particulars; ?></td>
								<td align="center"><?php echo $invoice_no; ?></td>
								<td align="right">&#8377;<?= $dr ?></td>
								<td align="right">&#8377;<?= $cr ?></td>
								<td align="right">&#8377;<?= $bal ?></td>
								</tr>
							<?php

						}
						$all_dr = number_format((float)$all_dr, 2, '.', '');
						$all_cr = number_format((float)$all_cr, 2, '.', '');
						$all_bal = number_format((float)$all_bal, 2, '.', '');
							?>
							<tr>
								<td colspan="4" align="right"><strong>Total</strong></td>
								<td align="right">&#8377;<strong><?= $all_dr ?></strong></td>
								<td align="right">&#8377;<strong><?= $all_cr ?></strong></td>
								<td align="right">&#8377;<strong><?= $bal ?></strong></td>
							</tr>
						<?php } else { ?>
							<tr>
								<td colspan="4" align="center"><strong style="color:red;">! No Transactions</strong></td>
								<td align="right">&#8377;0.00</td>
								<td align="right">&#8377;0.00</td>
								<td align="right">&#8377;<?= $ob ?></td>
							</tr>
						<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
<?php
}

// ---19-02-2026 Changed Sreedhar Updated
else if ($action == "supplierlist4ledger") {
	$orgns = $_REQUEST['orgns'];
	$custid = $_REQUEST['custid'] ?? '';
	$fmdate = $_REQUEST['fdts'];
	$fdts = date("Y-m-d", strtotime($fmdate));
	$todate = $_REQUEST['tdts'];
	$tdts = date("Y-m-d", strtotime($todate));

    if(isset($custid) && $custid!=""){
		$idstmt="AND a.suplr_id=$custid";
		$idstmt2="AND b.user_id=$custid";
		$idstmt3="AND a.expense_reasons_subgroup=$custid";
		$idstmt4="AND c.nm=$custid";
		$idstmt5="AND b.suplrnm=$custid";
		$idstmt6="AND b.particlr=$custid";
		$idstmt7="AND a.seltypname=$custid";
		$idstmt66 = " AND b.payment_creditor = '$custid' ";
		$idstmt99 = " AND a.suplr_id = '$custid' ";
		$idstmt88 = " AND c.invoice_name = '$custid' "; 
		$idstmt55 = " AND a.paymentLedgerTo_no = '$custid' "; 
		$idstmt77 = " AND a.penalty_hldr_name = '$custid' "; 
		$idstmt87 = " AND a.penalty_hldr_name = '$custid' "; 
		$idstmt33 = " AND b.chqclient = '$custid' "; 
		$idstmt15 = " AND b.clientnm = '$custid' "; 
	}
	else{ 
		$idstmt="";
		$idstmt2="";
		$idstmt3="";
		$idstmt4="";
		$idstmt5="";
		$idstmt6="";
		$idstmt7="";
		$idstmt66 = "";
		$idstmt99 = "";
		$idstmt88 = "";
		$idstmt55 = "";
		$idstmt77 = "";
		$idstmt87 = "";
		$idstmt33 = "";
		$idstmt15 = "";
	}
	//$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

	if($orgns==1000){
		$orgnname="All";
		$orgstmt="";
		$orgstmt1="";
		$orgstmt2="";
		$orgstmt3="";
		$orgstmt4="";
		$orgstmt5="";
		
		$orgstmt66 = "";
		$orgstmt99 = "";
		$orgstmt88 = "";
		$orgstmt55 = "";
		$orgstmt77 = "";
		$orgstmt87 = "";
	}else{
		$orgstmt="AND a.org=$orgns";
		$orgstmt1="AND a.org_id=$orgns";
		$orgstmt2="AND b.organisation=$orgns";
		$orgstmt3="AND b.org_id=$orgns";
		$orgstmt4="AND a.orgnsn=$orgns";
		$orgstmt5="AND a.orgnsn_name=$orgns";
	
		$orgstmt66 = " AND b.org_id= '$orgns'";
		$orgstmt99 = " AND a.org_id= '$orgns'";
		$orgstmt88 = " AND b.organ_id= '$orgns'";
		$orgstmt55 = " AND a.orgId= '$orgns'";
		$orgstmt77 = "AND a.organization_name= '$orgns'";
		$orgstmt87 = "AND a.organization_name= '$orgns'";
		
        $orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	}

	//==========details===============
	// This query is commented becuase of Sushant told to chagne supplier invoice billed value to Actual value  (02-01-2025 ) #sreedhar ------------------------
    
	$ledgrres=mysqli_query($con,"SELECT * FROM (
    	(SELECT 1 AS usertype, 1 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.challan_no AS invoice_no, 	
            b.actl_tot AS cr, NULL AS dr, DATE_FORMAT(a.challan_dt, '%Y-%m-%d') AS createddate 
         FROM fin_inv_proc_supplier a 
         RIGHT JOIN fin_inv_proc_supplier_tcs b ON a.id=b.sup_id 
         RIGHT JOIN fin_inv_proc_meterial c ON a.id=c.inv_supplier_id 
         LEFT JOIN prj_supplier d ON d.id=a.suplr_id 
         WHERE a.apv_status='1' AND a.challan_no!='' AND d.sup_status='1' $orgstmt1 $idstmt GROUP BY a.id)
    	
        UNION ALL
    	
    	(SELECT 1 AS usertype, 1 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.invNo AS invoice_no, 
            a.totinvoiceAmnt AS cr, NULL AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate 
         FROM fin_inv_proc_supplier_SHMRN a 
         LEFT JOIN prj_supplier d ON (a.suplr_id = d.id) 
         WHERE a.status ='1' $orgstmt1 $idstmt)

		UNION ALL	
    	(SELECT 99 AS usertype, 90 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.lcd_uniqueId AS invoice_no, NULL AS cr, a.totl_amt_discunt AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate  FROM `fin_lc_discunt` a  LEFT JOIN `prj_supplier` d ON a.`suplr_id` = d.`id`  WHERE a.aproval_status = '1'  AND a.partyType ='1' $idstmt99 $orgstmt99)
    	
        UNION ALL
    	(SELECT 1 AS usertype, 2 AS type, b.id, b.user_id AS userid, d.supplier_name AS username, d.sup_tin_no, b.debit_note_no AS invoice_no, 
            NULL AS cr, b.total_amt AS dr, DATE_FORMAT(b.return_date, '%Y-%m-%d') AS createddate 
         FROM debit_notes b 
         RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id 
         LEFT JOIN prj_supplier d ON d.id=b.user_id 
         WHERE b.user_type=1 AND d.sup_status='1' $orgstmt3 $idstmt2 AND b.status=1 GROUP BY c.debitnote_id)
    
    	UNION ALL
    
    	(SELECT 1 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup AS userid, c.supplier_name AS username, c.sup_tin_no, b.ref_no AS invoice_no, 
            NULL AS cr, a.amount AS dr, DATE_FORMAT(a.exp_dt, '%Y-%m-%d') AS createddate 
         FROM exp_journal_expenditure a 
         LEFT JOIN exp_journal_entry b ON a.journal_id=b.id 
         LEFT JOIN prj_supplier c ON c.id=a.expense_reasons_subgroup 
         WHERE b.finl_aprvl='1' AND a.expense_reasons=1 AND c.sup_status='1' $orgstmt2 $idstmt3)
    
    	UNION ALL
    
    	(SELECT 1 AS usertype, 5 AS type, a.id, c.nm, d.supplier_name, d.sup_tin_no, a.adj_no AS invoice_no, 
            NULL AS cr, c.dbt AS dr, DATE_FORMAT(a.entry_date, '%Y-%m-%d') AS createddate 
         FROM adjustment_entry a
         LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
         LEFT JOIN prj_supplier d ON c.nm=d.id  
         WHERE a.status=1 $orgstmt1 AND c.dc_typ=1 AND c.inv_typ=1 $idstmt4)
    
    	UNION ALL
    
    	(SELECT 1 AS usertype, 5 AS type, a.id, c.nm, d.supplier_name, d.sup_tin_no, a.adj_no AS invoice_no, 
            c.crdt AS cr, NULL AS dr, DATE_FORMAT(a.entry_date, '%Y-%m-%d') AS createddate 
         FROM adjustment_entry a 
         LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
         LEFT JOIN prj_supplier d ON c.nm=d.id  
         WHERE a.status=1 $orgstmt1 AND c.dc_typ=2 AND c.inv_typ=1 $idstmt4)
    
    	UNION ALL
    
    	(SELECT 1 AS usertype, 6 AS type, a.id, b.suplrnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, 
            c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
         FROM fin_payment_entry a 
         INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id 
         INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
         LEFT JOIN prj_supplier d ON d.id=b.suplrnm 
         WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnsc_type='Credit' $idstmt5 GROUP BY b.payent_id)
    
    	UNION ALL
    
    	(SELECT 1 AS usertype, 6 AS type, a.id, b.suplrnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, 
            NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
         FROM fin_payment_entry a 
         INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id 
         INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
         LEFT JOIN prj_supplier d ON d.id=b.suplrnm 
         WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnsc_type='Debit' $idstmt5 GROUP BY b.payent_id)
    
    	UNION ALL
    
    	(SELECT 1 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, 
            c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
         FROM fin_payment_entry a 
         INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id 
         INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
         LEFT JOIN prj_supplier d ON d.id=b.particlr 
         WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=1 $idstmt6)
    
    	UNION ALL
    
    	(SELECT 1 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, 
            NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
         FROM fin_payment_entry a 
         INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id 
         INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
         LEFT JOIN prj_supplier d ON d.id=b.particlr 
         WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=1 $idstmt6)
         
        UNION ALL

        (SELECT 1 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_supplier d ON d.id = b.clientnm  WHERE a.pay_approval_stat = '2' AND d.sup_status = '1' $orgstmt5 $idstmt15 AND a.trnsc_type = 'Credit' AND b.debtor_typ='1' )

        UNION ALL

        (SELECT 1 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id  LEFT JOIN prj_supplier d ON d.id = b.clientnm WHERE a.pay_approval_stat = '2' AND d.sup_status = '1' $orgstmt5 $idstmt15 AND a.trnsc_type = 'Debit' AND b.debtor_typ='1' )

		-- Newlyadded belows all
		UNION ALL
		(SELECT 66 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_supplier d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('1') $orgstmt66 $idstmt66)

    	UNION ALL
    	(SELECT 66 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('1') $orgstmt66 $idstmt66)
		
        UNION ALL
		(SELECT 33 AS usertype, 30 AS type, a.id, b.chqclient AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_supplier d ON (d.id = b.chqclient) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Credit' $orgstmt5 $idstmt33)

    	UNION ALL
    	(SELECT 33 AS usertype, 30 AS type, a.id, b.chqclient AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON (d.id = b.chqclient) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Debit' $orgstmt5 $idstmt33)


        UNION ALL 
        (SELECT 88 AS usertype, 80 AS type, a.id, c.invoice_name AS userid, d.supplier_name AS username, d.sup_tin_no,  b.discount_req_no as invoice_no, NULL AS cr, c.amount AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate  FROM fin_rxil_bankerupdate a  INNER JOIN fin_rxil_discounting b ON a.request_no = b.id  INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id  INNER JOIN prj_supplier d ON d.id = c.invoice_name  WHERE a.status = '1' AND c.invoice_type='1' $idstmt88 $orgstmt88)
    
    	UNION ALL
    	(SELECT 55 AS usertype, 50 AS type, a.id,a.paymentLedgerTo_no AS userid, d.supplier_name AS username, d.sup_tin_no,a.reqNo AS invoice_no, NULL AS cr, a.reqAmount AS dr, DATE_FORMAT(a.createdDt, '%Y-%m-%d') AS createddate FROM fin_direct_payments a INNER JOIN prj_supplier d ON (a.paymentLedgerTo_no = d.id) WHERE a.paymentLdrHdId='1' AND  a.paymentType_code IN ('2','5') AND a.status='1' $idstmt55 $orgstmt55)
    	
    	UNION ALL
    	(SELECT 75 AS usertype, 35 AS type, a.id, a.`penalty_hldr_name` AS userid, d.`supplier_name` AS `username`, d.`sup_tin_no`, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a INNER JOIN prj_supplier d ON (a.penalty_hldr_name = d.id) WHERE a.status='1' AND a.party_name='1' $idstmt77 $orgstmt77)
    	
    	UNION ALL
    	(SELECT 87 AS usertype, 45 AS type, f.`id`, a.`penalty_hldr_name` AS userid, d.`supplier_name` AS username, d.`sup_tin_no`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '1' INNER JOIN prj_supplier d ON a.penalty_hldr_name = d.id WHERE f.status='1' $idstmt87 $orgstmt87)
    	
    	UNION ALL
    
    	(SELECT 1 AS usertype, 7 AS type, a.id, a.seltypname AS userid, c.supplier_name AS username, c.sup_tin_no, 'Opening Balance' AS invoice_no,
    		CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
    		CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
    		DATE_FORMAT(a.opnbal_date, '%Y-%m-%d') AS createddate 
         FROM fin_opening_balance a 
         LEFT JOIN prj_supplier c ON c.id=a.seltypname 
         WHERE a.status='1' AND c.sup_status='1' $orgstmt4 AND a.opnbalfor=1 AND a.opnbal_date>='$fdts' $idstmt7)
    ) results
    ORDER BY createddate ASC");


	$credcnt = mysqli_num_rows($ledgrres);
	$finreport = array();
	while ($ledgrrec = mysqli_fetch_assoc($ledgrres)) {
		$usertype = $ledgrrec['usertype'];
		$username = ucwords(strtolower(trim($ledgrrec['username'])));
		if ($username != "") $finreport[$username][] = $ledgrrec;
	}

	ksort($finreport);

	//==========details===============	?>
	<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
		<form id="cfr_frm" method="POST">
			<input type="hidden" id="from_date" name="from_date" value="<?= $fdts ?>">
			<input type="hidden" id="to_date" name="to_date" value="<?= $tdts ?>">
			<input type="hidden" id="orgns" name="orgns" value="<?= $orgns ?>">
			<input type="hidden" id="cust_id" name="cust_id">
		</form>

		<form method="POST" id="excelpdfrm2">
			<!-- <input type="hidden" name="action" value="userledgstmt"> -->
			<input type="hidden" name="action" value="suppledgstmt">
			<input type="hidden" id="us_type" name="us_type" value="<?= $usertype ?>">
			<input type="hidden" id="organisation_id2" name="organisation_id" value="">
			<input type="hidden" id="frm_date2" name="frm_date" value="">
			<input type="hidden" id="t_date2" name="t_date" value="">
			<input type="hidden" id="c_id2" name="c_id" value="">
		</form>

		<script type="text/javascript">
			//$('#mdfr').DataTable();
		</script>
		<table class="table table-hover table-bordered" id="mdfr" width="100%">
			<thead>
				<tr>
					<td colspan="4" align="center">
						<strong>Period : </strong><?= $fmdate ?> to <?= $todate ?>
					</td>
					<td colspan="4" align="center">
						<strong>Organisation : </strong><?= $orgnname ?>
					</td>
				</tr>
				<tr class="info">
					<th style="text-align: center !important;">S/N</th>
					<th style="text-align: center !important;">Name</th>
					<th style="text-align: center !important;">Head</th>
					<th style="text-align: center !important;">GSTIN</th>
					<th style="text-align: center !important;">PAN</th>
					<th style="text-align: right;">Opening Balance</th>
					<th style="text-align: right;">Total Debit</th>
					<th style="text-align: right;">Total Credit</th>
					<th style="text-align: right;">Closing Balance</th>
				</tr>
			</thead>
			<tbody>
				<?php
				//=========supplier report==========
				$sl = 0;
				$all_obamnt = 0;
				$all_dramnt = 0;
				$all_cramnt = 0;
				$all_cbamnt = 0;
				$usrtyp = 1;
				foreach ($finreport as $usrnm => $usrdtl) {

					$usrid = $usrdtl[0]['userid'];
					$utype = $usrtyp;
					$hdname = "Supplier";

					$sl++;
					$tot_cr = 0;
					$tot_db = 0;
					if ($orgns == 1000) {
						$opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND opnbal_date<='$fdts'");
					} else {
						$opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND orgnsn=$orgns AND opnbal_date<='$fdts'");
					}
					if ($opnbalamt == "") $opnbalamt = 0;
					$opening_balamnt = $opnbalamt;
					foreach ($usrdtl as $usrrec) {
						//echo"<br>usrdtl=".$usrrec['id'];

						//==========conditions============
						$ledg = $usrrec;
						$adjid = $ledg['id'];
						$gstin = $ledg['gstin'];
						if ($ledg['type'] == 5) {
							if ($ledg['dr'] != NULL) {
								$dbcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
								if ($dbcnt > 1) {
									$ledg['dr'] = $db->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$utype AND nm=$usrid");
								}
							} else if ($ledg['cr'] != NULL) {
								$cdcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
								if ($cdcnt > 1) {
									$ledg['cr'] = $db->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$utype AND nm=$usrid");
								}
							}
						}

						$dr = $ledg['dr'];
						$cr = $ledg['cr'];

						//=============from to date specific============
						if (strtotime($ledg['createddate']) >= strtotime($fdts) && strtotime($ledg['createddate']) <= strtotime($tdts)) {
							$tot_db += $dr;
							$tot_cr += $cr;
						} else if (strtotime($ledg['createddate']) < strtotime($fdts)) {
							$ledg['bal'] = $opening_balamnt + $cr - $dr;
							$opening_balamnt = $ledg['bal'];
						}
						//=============from to date specific============
						unset($ledg);
						//==========conditions============
					}

					$closing_balance = $opening_balamnt + $tot_cr - $tot_db;

					$all_obamnt += $opening_balamnt;
					$all_dramnt += $tot_db;
					$all_cramnt += $tot_cr;
					$all_cbamnt += $closing_balance;

					$opening_balamnt = number_format((float)$opening_balamnt, 2, '.', '');
					$tot_db = number_format((float)$tot_db, 2, '.', '');
					$tot_cr = number_format((float)$tot_cr, 2, '.', '');
					$closing_balance = number_format((float)$closing_balance, 2, '.', '');
					// 09-04-2025 #change Sreedhar
					$custqry = mysqli_query($con, "SELECT   x.id AS splrrid, x.supplier_name, x.supplier_pan,x.pan_attach, IFNULL(y.sname, 'NA') AS state_name, x.sup_status FROM prj_supplier x   LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' ORDER BY x.supplier_name ASC ") or die(mysqli_error($con));
					while ($custrec = mysqli_fetch_assoc($custqry)) {
						$id = $custrec['splrrid'];
						$supplier_name = ucwords(strtolower($custrec['supplier_name']));
						$supplier_pan = strtoupper($custrec['supplier_pan']);
						$supplier_panAttch = $custrec['pan_attach'];
						$state_name = ucwords(strtolower($custrec['state_name']));
						$status = $custrec['sup_status'];
                        if (empty($supplier_pan)) $supplier_pan = 'Not Available';
						if ($status == 1) {
							// $status_text = "<span style='color:blue;'>[Active/Verified]</span>";
							$status_text = "";
						} else {
							$status_text = "-<span style='color:red;'>[Inactive/Not Verified]</span>";
						}

						$display_text = "$supplier_name ($supplier_pan), $state_name $status_text";
					} ?>
					<tr>
						<td><?= $sl ?></td>
						<td><a onclick="showsupplierledger(<?php echo $usrid; ?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?php echo $display_text; ?></a></td>
						<td><?php echo $hdname; ?></td>
						<td><?php echo $gstin; ?></td>
                        <td align='center'>
                            <?php if (!empty($supplier_panAttch)){?>
                            <a href="fileDownloader.php?action=PanDownload&file=<?php echo urlencode($supplier_panAttch); ?>&pan=<?php echo urlencode($supplier_pan); ?>&loc=1" target="_blank">
                                <i class="fa-solid fa-download"></i> <?php echo $supplier_pan; ?>
                            </a>
                            <?php } else {echo '<p style="color:red">'.$supplier_pan.'</p>';}?>
                        </td>						
                        <td align="right">&#8377;<?php echo $opening_balamnt; ?></td>
						<td align="right">&#8377;<?php echo $tot_db; ?></td>
						<td align="right">&#8377;<?php echo $tot_cr; ?></td>
						<td align="right">&#8377;<?php echo $closing_balance; ?></td>
					</tr>
				<?php
					//}
				}
				if ($credcnt > 0) {
					$all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
					$all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
					$all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
					$all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
				?>
					<tr>
						<td colspan="5" align="right"><strong>TOTAL</strong></td>
						<td align="right">&#8377;<strong><?php echo $all_obamnt; ?></strong></td>
						<td align="right">&#8377;<strong><?php echo $all_dramnt; ?></strong></td>
						<td align="right">&#8377;<strong><?php echo $all_cramnt; ?></strong></td>
						<td align="right">&#8377;<strong><?php echo $all_cbamnt; ?></strong></td>
					</tr>
				<?php
				}
				//exit();
				//=========supplier report==========
				?>
			</tbody>
		</table>
	</div>
<?php
} else if ($action == "showsupplierledgerstmt") {
	$from_date = $_POST['from_date'];
	$to_date = $_POST['to_date'];
	$orgns = $_POST['orgns'];
	$cust_id = $_POST['cust_id'];

	$fmfd = date("d-m-Y", strtotime($from_date));
	$fmtd = date("d-m-Y", strtotime($to_date));
	//echo"<br>from_date=".$from_date;
	//==============use function=========
	$en_ledgdtls = $db->getSupplierLedgerstatement($from_date, $to_date, $orgns, $cust_id);
	$ledgdtls = json_decode($en_ledgdtls, true);
	$fromdate = $ledgdtls['fromdate'];
	$todate = $ledgdtls['todate'];
	$organisation = $ledgdtls['organisation'];
	$companynm = $ledgdtls['companynm'];
	$ob = $ledgdtls['ob'];
	if (isset($ledgdtls['filter_ledg_array'])) {
		$filter_ledg_array = $ledgdtls['filter_ledg_array'];
	}
	//==============use function=========
	// 09-04-2025 #change Sreedhar
	$custqry = mysqli_query($con, "SELECT   x.id AS splrrid, x.supplier_name, x.supplier_pan, IFNULL(y.sname, 'NA') AS state_name, x.sup_status FROM prj_supplier x   LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$cust_id' ORDER BY x.supplier_name ASC ") or die(mysqli_error($con));
	while ($custrec = mysqli_fetch_assoc($custqry)) {
		$id = $custrec['splrrid'];
		$supplier_name = ucwords(strtolower($custrec['supplier_name']));
		$supplier_pan = strtoupper($custrec['supplier_pan']);
		$state_name = ucwords(strtolower($custrec['state_name']));
		$status = $custrec['sup_status'];

		if ($status == 1) {
			// $status_text = "<span style='color:blue;'>[Active/Verified]</span>";
			$status_text = "";
		} else {
			$status_text = "-<span style='color:red;'>[Inactive/Not Verified]</span>";
		}

		$display_text = "$supplier_name ($supplier_pan), $state_name $status_text";
	}	?>
	<!-- date picker -->
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-heading">
			<div class="row">
				<div class="col-md-9">
					<strong><?= ucwords(strtolower($companynm)) ?> LEDGER</strong>
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1,1)">PDF</button>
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
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
				<thead>
					<tr class="warning">
			    		<td colspan="4">
			    			<strong>Customer Name : </strong><?php echo $display_text;?><br>
							<strong>Organisation : </strong><?php echo $organisation;?>
			    		</td>
			    		<td colspan="3">
			    			<strong>Period : </strong><?=$fromdate?> to <?=$todate?><br>
							<?php if(isset($ob)){ ?>
								<strong>Opening Balance : </strong>&#8377;<?=$ob?> <?php if($ob<0)echo"Dr.";else if($ob>0)echo"Cr."; ?>
							<?php } ?>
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
                    $filter_ledg_array = $filter_ledg_array ?? [];
					if(count($filter_ledg_array)>0){
						$sl=0;
						$all_dr=0;
						$all_cr=0;
						$all_bal=0;
						//echo'<pre>';print_r($filter_ledg_array);
				    	foreach ($filter_ledg_array as $key => $custrec) {

				    		$invtype=$custrec['invtype'];
				    		$type=$custrec['type'];
				    		$id=$custrec['id'];
				    		$invoice_no=$custrec['invoice_no'];
                            
                            $dn_type ='';
				    		if($type==1){
				    			$reference=$invoice_no;
				    			$particular_name="Purchase";
				    		} else if($type==2){
				    			$dn_type=$custrec['invtype'];
				    			$reference=$custrec['particular_name'];
				    			$particular_name="$invoice_no";
				    		} else if($type==60){
				    			$reference=$invoice_no;
				    			$particular_name="Bank Payment (Petty Cash)";
				    		}else if($type==30){
				    			$reference=$invoice_no;
				    			$particular_name="Bank Payment (Cheque)";
				    		} else if($type==90){
				    			$reference=$invoice_no;
				    			$particular_name="LC Discounting";
				    		} else if($type==80){
				    			$reference=$invoice_no;
				    			$particular_name="Bill Discounting";
				    		} else if($type==50){
				    			$reference=$invoice_no;
				    			$particular_name="Direct Debit Payment";
				    		} else if($type==6){
				    			$particular_name="Bank Payment";
				    			$reference=$invoice_no;
				    		} else if($type==56){
				    			$particular_name=$invtype;
				    			$reference=$invoice_no;
				    		} else if($type==5 || $type==3){
				    			$particular_name=$custrec['particular_name'];
				    			$reference=$invoice_no;
				    		} else{
				    			$particular_name=$invoice_no;
				    			$reference=$invtype;
				    		}

							if($particular_name == ''){
								$particular_name = '<p class="text-danger">Not Avilable</p>';
							}
							if($reference == ''){
								$reference = '<p class="text-danger">Not Avilable</p>';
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
				    			<tr onclick="showSuppInvDtls(<?=$type?>,<?=$id?>,<?=$dn_type?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
				    		<?php } ?>
				    			<td align="center"><?php echo $sl;?></td>
				    			<td align="center"><?php echo $createddate;?></td>
				    			<td align="center"><?php echo $reference;?></td>
				    			<td align="center"><?php echo $particular_name;?></td>
				    			<td align="right">&#8377;<?php echo $dr;?></td>
				    			<td align="right">&#8377;<?php echo $cr;?></td>
				    			<td align="right">&#8377;<?php echo $bal;?></td>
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
				    		<td align="right">&#8377;<strong><?=$bal?> <?php if($bal<0)echo"Dr.";else if($bal>0)echo"Cr."; ?></strong></td>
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
} else if ($action == "supplieroptions") { # 09-04-2025 #Change Sreedhar
	$custqry = mysqli_query($con, "SELECT   x.id AS splrrid, x.supplier_name, x.supplier_pan, IFNULL(y.sname, 'NA') AS state_name, x.sup_status FROM prj_supplier x   LEFT JOIN prj_state y ON x.bilstate = y.id   ORDER BY x.supplier_name ASC ") or die(mysqli_error($con)); ?>

	<select name="custid" id="custid" class="form-control select2" onchange="userfilter()">
		<option value="">Select Supplier</option>
		<?php
		while ($custrec = mysqli_fetch_assoc($custqry)) {
			$id = $custrec['splrrid'];
			$supplier_name = ucwords(strtolower($custrec['supplier_name']));
			$supplier_pan = strtoupper($custrec['supplier_pan']);
			$state_name = ucwords(strtolower($custrec['state_name']));
			$status = $custrec['sup_status'];
			if ($status == 1) {
				// $status_text = "<span style='color:blue;'>[Active/Verified]</span>";
				$status_text = "";
			} else {
				$status_text = "-<span style='color:red;'>[Inactive/Not Verified]</span>";
			}
			$display_text = "$supplier_name ($supplier_pan), $state_name, $status_text";
			$sell = ($custid == $id) ? "selected" : "";
		?>
			<option value="<?php echo $id; ?>" <?php echo $sell; ?>><?php echo $display_text; ?></option>
		<?php } ?>
	</select>


	<script type="text/javascript">
		$(document).ready(function() {
			$('#custid').select2({
				escapeMarkup: function(markup) {
					return markup; // Allow HTML rendering
				}
			});
		});
	</script>
<?php
}
// ---22-09-2025 Changed Sreedhar Updated

else if ($action == "debitnotedtl") {
	$debid = $_REQUEST['debid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry = $db->getRecordsfromDatabase("*", "debitnote_supplier_list", "debitnote_id=$debid", "id DESC", "");
	$crednoteqry = $db->getRecordsfromDatabase("*", "debitnote_supplier", "id=$debid", "", "");
	$credcnt = $creditqry->num_rows;

	if ($credcnt > 0) {
		while ($crenoterec = $crednoteqry->fetch_assoc()) {
			$dispatchid = $crenoterec['invno'];
			$cust_id = $crenoterec['nm'];
			$creditnote_no = $crenoterec['did'];
			if ($creditnote_no == "") $cnno = "XXXXXXXXXXXX";
			else $cnno = $creditnote_no;
			//$total_amt=$crenoterec['total_amt'];
			//$total_amt_frmt=number_format((float)$total_amt, 2, '.', '');
			$narration = $crenoterec['descpp'];
			$return_date = $crenoterec['ddt'];
			$to_org_id = $crenoterec['org'];
			$subtypenm = $crenoterec['hed'];
			$status = $crenoterec['status'];
			$created_by = $crenoterec['empcode'];
			$format_return_date = date("d M Y", strtotime($return_date));
			if ($status == 2) {
				$stname = "Approved";
				$ststyle = "success";
			} else if ($status == 1) {
				$stname = "! Pending";
				$ststyle = "warning";
			}

			//$do_id=$db->shownamefromidAlt("do_id","dd_crmwtp_dispatch_details","id=$dispatchid");
			$po_no = $db->shownamefromidAlt("po_no", "fin_inv_proc_supplier", "id=$dispatchid");
			//$company_address=$db->shownamefromidAlt("company_address","dd_crmwtp_po_details","id=$po_id");
			$compdtlqry = $db->getRecordsfromDatabase("x.supl_gst,x.supl_address,y.gst_no,y.addrs_1,y.addrs_2,y.addrs_3", "prj_po_order x, pur_address y", "x.bill_addrss_id = y.id AND x.po_no = '$po_no'", "", "");
			while ($compdtlrec = $compdtlqry->fetch_assoc()) {
				$supl_gst = $compdtlrec['supl_gst'];
				$supl_address = $compdtlrec['supl_address'];
				$org_gst = $compdtlrec['gst_no'];
				$org_addrs_1 = $compdtlrec['addrs_1'];
				//$org_addrs_2=$compdtlrec['addrs_2'];
				//$org_addrs_3=$compdtlrec['addrs_3'];
			}
			//$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");

			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
			$invoice_no = $db->shownamefromidAlt("challan_no", "fin_inv_proc_supplier", "id=$dispatchid");
			$companynm = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$cust_id");
			//$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
			//$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$head_id");
		}
	} ?>

	<div class="row" style="padding:5px 0px;">
		<div class="col-md-12" style="padding:0px;">
			<!-- <div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?= $stname ?></strong>
    		</div> -->
			<div class="col-md-9" align="right">
				<form method="POST" action="pdfdownload.php">
					<input type="hidden" name="action" value="dbn_detail">
					<input type="hidden" name="debid" value="<?= $debid ?>">
					<input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
					<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
				</form>
			</div>
			<div class="col-md-2" align="right">
				<form method="POST" action="excelexport.php">
					<input type="hidden" name="action" value="dbn_detail">
					<input type="hidden" name="debid" value="<?= $debid ?>">
					<input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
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
				<tr>
					<td colspan="3"><strong>Debit Note Details</strong></td>
				</tr>
				<tr>
					<td>
						<strong>Debit Note No : </strong><?= $cnno ?><br>
						<strong>Head : </strong><?= $subtypenm ?><br>
						<strong>Invoice No : </strong><?= $invoice_no ?><br>
						<strong>Return Date : </strong><?= $format_return_date ?><br>
						<strong>Entered By : </strong><?= $fullname ?><br>
					</td>
					<td>
						<strong>Organisation</strong><br>
						<?= $organisation ?><br><?= $org_addrs_1 ?><br>
						<strong>GST No : </strong><?= $org_gst ?>
					</td>
					<td>
						<strong>Supplier</strong><br>
						<?= $companynm ?><br><?= $supl_address ?><br>
						<strong>GST No : </strong><?= $supl_gst ?>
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
					$tot_qnt = 0;

					if ($credcnt > 0) {
						$tot_taxable = 0;
						$tot_igst = 0;
						$tot_cgst = 0;
						$tot_sgst = 0;
						$tot_gst = 0;
						while ($creditrec = $creditqry->fetch_assoc()) {
							$id = $creditrec['id'];
							$model_name = $creditrec['Particullars'];
							$uom = $creditrec['uom'];
							$hsn = $creditrec['hsn'];
							$ret_qty = $creditrec['returns'];
							$rate_per_qty = $creditrec['rt'];
							$tot_taxable += $ret_qty_amt = $creditrec['amnt'];
							$igst = $creditrec['igst'];
							$cgst = $creditrec['cgst'];
							$sgst = $creditrec['sgst'];
							$tot_igst += $igst_amnt = $creditrec['igstamnt'];
							$tot_cgst += $cgst_amnt = $creditrec['cgstamnt'];
							$tot_sgst += $sgst_amnt = $creditrec['sgstamnt'];
							$tot_gst += $creditrec['gstamnt'];
							$total = $creditrec['totalamnt'];
							$tot_qnt += $total;
							$sl++;
					?>
							<tr>
								<td><?= $sl ?></td>
								<td><?= $model_name ?></td>
								<td><?= $hsn ?></td>
								<td class="alright"><?= $ret_qty ?></td>
								<td><?= $uom ?></td>
								<td class="alright">&#8377;<?= $rate_per_qty ?></td>
								<td class="alright">&#8377;<?= $ret_qty_amt ?></td>
								<td class="alright">
									&#8377;<?php if ($igst > 0) echo $igst_amnt . "<br>@" . (int)$igst . "%";
											else echo $igst; ?>
								</td>
								<td class="alright">
									&#8377;<?php if ($cgst > 0) echo $cgst_amnt . "<br>@" . (int)$cgst . "%";
											else echo $cgst; ?>
								</td>
								<td class="alright">
									&#8377;<?php if ($sgst > 0) echo $sgst_amnt . "<br>@" . (int)$sgst . "%";
											else echo $sgst; ?>
								</td>
								<td class="alright">&#8377;<?= $total ?></td>
							</tr>
						<?php
						}
						//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
						$tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
						$tot_igst = number_format((float)$tot_igst, 2, '.', '');
						$tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
						$tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
						$tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
						$tot_gst = number_format((float)$tot_gst, 2, '.', '');
						?>
						<tr>
							<td colspan="6" class="alright"><strong>Total</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_taxable ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_igst ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_cgst ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_sgst ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_qnt_frmt ?></strong></td>
						</tr>
						<tr>
							<td colspan="10" class="alright"><strong>Total Taxable</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_taxable ?></strong></td>
						</tr>
						<tr>
							<td colspan="10" class="alright"><strong>Total GST</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_gst ?></strong></td>
						</tr>
						<tr>
							<td colspan="10" class="alright"><strong>Total Amount</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_qnt_frmt ?></strong></td>
						</tr>
						<tr>
							<td colspan="11"><strong>Narration : </strong><?= $narration ?></td>
						</tr>
						<tr>
							<td colspan="11">
								<div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
									<strong><?= $stname ?></strong>
								</div>
							</td>
						</tr>
					<?php } else { ?>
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
		function printit() {
			var divToPrint = document.getElementById('divtoprint');
			var newWin = window.open('', 'Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
			newWin.document.close();
			setTimeout(function() {
				newWin.close();
			}, 10);
		}
	</script>
<?php
} else if ($action == "suppexpdtl") {
	$expid = $_REQUEST['expid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry = $db->getRecordsfromDatabase("*", "exp_journal_expenditure", "journal_id=$expid", "", "");
	$crednoteqry = $db->getRecordsfromDatabase("*", "exp_journal_entry", "id=$expid", "", "");
	$credcnt = $creditqry->num_rows;

	if ($credcnt > 0) {
		while ($crenoterec = $crednoteqry->fetch_assoc()) {
			$exp_no = $crenoterec['ref_no'];
			if ($exp_no == "") $cnno = "XXXXXXXXXXXX";
			else $cnno = $exp_no;
			$exp_shtno = $crenoterec['shtno'];
			$exp_for_id = $crenoterec['employee_name'];
			$narration = $crenoterec['msg'];
			//$return_date=$crenoterec['dt'];
			$to_org_id = $crenoterec['organisation'];
			$projectid = $crenoterec['project'];
			//$subproject=$crenoterec['subproject'];
			$status = $crenoterec['finl_aprvl'];
			$created_by = $crenoterec['entered_by'];
			//$format_return_date=date("d M Y",strtotime($return_date));
			if ($status == 1) {
				$stname = "Approved";
				$ststyle = "success";
			} else if ($status == 0) {
				$stname = "! Pending";
				$ststyle = "warning";
			}

			$fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
			$exp_for_empname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$exp_for_id");
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
			$pname = $db->shownamefromidAlt("pname", "prj_project", "id=$projectid");
		}
	} ?>

	<div class="row" style="padding:5px 0px;">
		<div class="col-md-12" style="padding:0px;">
			<!-- <div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?= $stname ?></strong>
    		</div> -->
			<div class="col-md-9" align="right">
				<form method="POST" action="pdfdownload.php">
					<input type="hidden" name="action" value="suppexpdtl">
					<input type="hidden" name="expid" value="<?= $expid ?>">
					<!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
					<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
				</form>
			</div>
			<div class="col-md-2" align="right">
				<form method="POST" action="excelexport.php">
					<input type="hidden" name="action" value="suppexpdtl">
					<input type="hidden" name="expid" value="<?= $expid ?>">
					<!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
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
				<tr>
					<td colspan="2"><strong>Expense Details</strong></td>
				</tr>
				<tr>
					<td>
						<strong>Reference No : </strong><?= $cnno ?><br>
						<strong>Exp Sheet No : </strong><?= $exp_shtno ?><br>
						<!-- <strong>Expense Date : </strong><?= $format_return_date ?><br> -->
						<strong>Entered By : </strong><?= $fullname ?><br>
					</td>
					<td>
						<strong>Organisation : </strong><?= $organisation ?><br>
						<strong>Project : </strong><?= $pname ?><br>
						<strong>Expense For : </strong><?= $exp_for_empname ?>
					</td>
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="70%" align="center">Supplier</th>
						<th width="10%" align="center">Expense Date</th>
						<th width="15%" class="alright">Amount</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$sl = 0;
					$tot_qnt = 0;

					if ($credcnt > 0) {
						$tot_amnt = 0;
						while ($creditrec = $creditqry->fetch_assoc()) {
							$id = $creditrec['id'];
							$expense_reasons = $creditrec['expense_reasons'];
							$return_date = $creditrec['exp_dt'];
							$format_return_date = date("d M Y", strtotime($return_date));
							$suppid = $creditrec['expense_reasons_subgroup'];
							$supplier_name = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$suppid");
							$tot_amnt += $amount = $creditrec['amount'];
							$amount = number_format((float)$amount, 2, '.', '');
							$sl++;
					?>
							<tr>
								<td><?= $sl ?></td>
								<td><?= $supplier_name ?></td>
								<td><?= $format_return_date ?></td>
								<td class="alright">&#8377;<?= $amount ?></td>
							</tr>
						<?php
						}
						//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
						$tot_amnt = number_format((float)$tot_amnt, 2, '.', '');
						?>
						<tr>
							<td colspan="3" class="alright"><strong>Total</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_amnt ?></strong></td>
						</tr>
						<tr>
							<td colspan="4"><strong>Narration : </strong><?= $narration ?></td>
						</tr>
						<tr>
							<td colspan="4">
								<div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
									<strong><?= $stname ?></strong>
								</div>
							</td>
						</tr>
					<?php } else { ?>
						<tr>
							<td colspan="4" align="center">
								<strong style="color:red;">! No Record Found</strong>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit() {
			var divToPrint = document.getElementById('divtoprint');
			var newWin = window.open('', 'Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
			newWin.document.close();
			setTimeout(function() {
				newWin.close();
			}, 10);
		}
	</script>
<?php
} else if ($action === "supppmtdtl") {
	$pmtid = $_REQUEST['pmtid'];
	$trnscto = $db->shownamefromidAlt("trnscto", "fin_payment_entry", "id=$pmtid");

	$lnkwith = 'prj_supplier';
	$matSupLierHead = $db->getSubtypeIds($lnkwith);

	if ($trnscto === 'Supplier') {
		$pdtlqry = $db->getRecordsfromDatabase("a.payment_mode,b.pay_rqst_id,a.orgnsn_name as OrgNmid,a.pmt_no,a.bankacc_id, b.suplrnm as SuplrNmId,b.prj_name as PrjNmid,b.subprj_nm as SprjNmid,b.ponum,b.pr_numbr, d.upload_by as upByid,d.upload_dt, c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid GROUP BY b.payent_id");
	} else if ($trnscto == 'Others') {
		$pdtlqry = $db->getRecordsfromDatabase("a.payment_mode,b.pay_rqst_id,a.orgnsn_name as OrgNmid,a.pmt_no,a.bankacc_id,b.particlr as SuplrNmId,b.prj_name as PrjNmid,b.sprj_name as SprjNmid,a.preqnum AS ponum,d.upload_by as upByid,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=1", "", "");
	} else if ($trnscto == 'Collection') {
		$pdtlqry = $db->getRecordsfromDatabase("a.payment_mode,b.pay_rqst_id,a.orgnsn_name as OrgNmid,a.pmt_no,a.bankacc_id,b.clientnm as SuplrNmId,b.prj_id as PrjNmid,b.subprj_id as SprjNmid,a.preqnum AS ponum,d.upload_by as upByid,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.debtor_typ IN ($matSupLierHead)", "", "");
	} else {
		echo  $trnscto . " - In Valid reqeust...";
		exit;
	}

	$DatabaseNotPresetMsgIssue = "<b class='text-danger'>Not Found</b>";
	$DataNotPesentMsg = "Not Available";

	if (!empty($pdtlqry)) {
		while ($pdtlrec = $pdtlqry->fetch_assoc()) {

			// Extract fields
			$payment_mode   = $pdtlrec['payment_mode'] ?? '';
			$pay_rqst_id    = $pdtlrec['pay_rqst_id'] ?? '';
			$OrgNmid       	= $pdtlrec['OrgNmid'] ?? '';
			$SuplrNmId     	= $pdtlrec['SuplrNmId'] ?? '';
			$PrjNmid       	= $pdtlrec['PrjNmid'] ?? '';
			$SprjNmid      	= $pdtlrec['SprjNmid'] ?? '';
			$upByid        	= $pdtlrec['upByid'] ?? "''";
			$ponum         	= $pdtlrec['ponum'] ?? '';
			$pr_numbr      	= $pdtlrec['pr_numbr'] ?? '';
			$preqnum      	= $pdtlrec['pr_numbr'] ?? '';
			$pmt_no        	= $pdtlrec['pmt_no'] ?? '';
			$upload_dt     	= !empty($pdtlrec['upload_dt']) ? date('d-m-Y', strtotime($pdtlrec['upload_dt'])) : $DatabaseNotPresetMsgIssue;
			$upByidfullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$upByid") ?? $DataNotPesentMsg;
			$bankacc_id    	= $pdtlrec['bankacc_id'] ?? "''";
			$accnm         	= $db->shownamefromidAlt("accnm", "fin_bankaccount", "id=$bankacc_id") ?? $DatabaseNotPresetMsgIssue;
			$reference     	= $pdtlrec['reference'] ?? '';
			$transac_type  	= $pdtlrec['transac_type'] ?? '';
			$transac_dt    	= !empty($pdtlrec['transac_dt']) ? date('d-m-Y', strtotime($pdtlrec['transac_dt'])) : $DatabaseNotPresetMsgIssue;
			$transac_amt   	= $pdtlrec['transac_amt'] ?? '';
			$paymentRqNo    = !empty($pdtlrec['pr_num'])  ? $pdtlrec['pr_num'] : $DataNotPesentMsg; 
			$payee_name    	= !empty($pdtlrec['payee_name'])  ? $pdtlrec['payee_name'] : $DataNotPesentMsg;
			$dscrptn       	= !empty($pdtlrec['dscrptn'])  ? $pdtlrec['dscrptn'] : $DataNotPesentMsg;

			// Names from IDs
			$organisation  = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$OrgNmid") ?? $DataNotPesentMsg;
			$supplier_name = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$SuplrNmId") ?? $DataNotPesentMsg;

			// Project and subproject names
			$projectName   = (!empty($PrjNmid) && $PrjNmid !== '0')
				? ($db->shownamefromidAlt("pname", "prj_project", "id=$PrjNmid") ?: $DataNotPesentMsg)
				: $DatabaseNotPresetMsgIssue;

			$SubprojectName = (!empty($SprjNmid) && $SprjNmid !== '0')
				? ($db->shownamefromidAlt("spname", "prj_subproject", "id=$SprjNmid") ?: $DataNotPesentMsg)
				: $DatabaseNotPresetMsgIssue;

			// Replace empty PO/PR numbers
			$ponum   = (!empty($ponum) && $ponum !== '0') ? $ponum : $DatabaseNotPresetMsgIssue;
			$pr_numbr = (!empty($pr_numbr) && $pr_numbr !== '0') ? $pr_numbr : $DatabaseNotPresetMsgIssue;
			if ($payment_mode == 'Online' || $payment_mode == 'online') {
				$sqlOn = mysqli_query($con, "SELECT `id`, `makerid`, `checkid`, `payment_by` FROM `fin_online_payment_details` WHERE request_number = '$preqnum' ORDER BY `fin_online_payment_details`.`id` DESC");
				$rowC = mysqli_num_rows($sqlOn);
				if ($rowC > 0) {
					while ($fetchOn = mysqli_fetch_object($sqlOn)) {

						$id = $fetchOn->id ? $fetchOn->id : '';  // Default to empty string if NULL
						$makerid = $fetchOn->makerid ? $fetchOn->makerid : '<font color="red">Not Available</font>';
						$checkid = $fetchOn->checkid ? $fetchOn->checkid : '<font color="red">Not Available</font>';
						$payment_by = $fetchOn->payment_by ? $fetchOn->payment_by : "''";
						$payment_by = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=$payment_by");
					}
				} else {
					$id = '';
					$makerid = '<font color="darkred">Request Number & data Not available</font>';
					$checkid = '<font color="darkred">Request Number & data Not available</font>';
					$payment_by = '<font color="darkred">Reqeust Number & data Not available</font>';
				}
				$paymentMode  = 'Online';
			} else {
				$paymentMode  = 'Manually/Offline';
			}
		}
	} ?>

	<div class="row" style="padding:5px 0px;">
		<div class="col-md-12" style="padding:0px;">
			<div class="col-md-9" align="right">
				<form method="POST" action="pdfdownload.php">
					<input type="hidden" name="action" value="supppmtdtl">
					<input type="hidden" name="pmtid" value="<?php echo $pmtid; ?>">
					<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
				</form>
			</div>
			<div class="col-md-2" align="right">
				<form method="POST" action="excelexport.php">
					<input type="hidden" name="action" value="supppmtdtl">
					<input type="hidden" name="pmtid" value="<?php echo $pmtid; ?>">
					<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
				</form>
			</div>
			<div class="col-md-1" align="right" style="padding-left:0px;">
				<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
			</div>
		</div>
	</div>

	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr class="bg-dark">
					<td colspan="2"><strong>Payment Assignment Details</strong></td>
				</tr>
				<tr>
					<td>
						<strong>Payment Ref : </strong><?php echo $pmt_no; ?><br>
						<?php
						if ($payment_mode == 'Online' || $payment_mode == 'online') { ?>
							<strong>Payment By : </strong><?php echo $payment_by; ?><br>
						<?php
						} else { ?>
							<strong>Statement Uploaded On : </strong><?php echo $upload_dt; ?><br>
							<strong>Statement Uploaded By : </strong><?php echo $upByidfullname; ?><br>
						<?php
						}
						?>
						<strong>Bank Name : </strong><?php echo $accnm; ?><br>
						<strong>Reference : </strong><?php echo $reference; ?><br>
						<strong>Transaction Type : </strong><?php echo $transac_type; ?><br>
						<strong>Transaction Date : </strong><?php echo $transac_dt; ?><br>
						<strong>Transaction Amount : </strong><?php echo $transac_amt; ?><br>

					</td>
					<td>
						<strong>Payment Requst No : </strong><?php echo $paymentRqNo; ?><br>
						<strong>Organisation : </strong><?php echo $organisation; ?><br>
						<strong>Supplier Name : </strong><?php echo $supplier_name; ?><br>
						<strong>Project : </strong><?php echo $projectName; ?><br>
						<strong>Sub Project : </strong><?php echo $SubprojectName; ?><br>
						<?php
						if ($trnscto == 'Supplier') { ?>
							<strong>PO Number : </strong><?php echo $ponum; ?><br>
							<strong>PR Number : </strong><?php echo $pr_numbr; ?><br>
						<?php } ?>

						<strong>Payee Name : </strong><?php echo $payee_name; ?><br>
						<strong>Description : </strong><?php echo $dscrptn; ?><br>
					</td>
				</tr>
			</table>
			<?php if ($trnscto === 'Others' || $trnscto === 'Supplier') {?>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr class="bg-success">
					<td colspan="2"><strong>Payment Request Details</strong></td>
				</tr>
				<?php
				if ($trnscto === 'Others') {
					if (!empty($paymentRqNo) || !empty($pay_rqst_id)) {
						$query = "SELECT a.payreq_id, a.oreqnum, a.othrhead, a.prjid, a.subprj_id, a.prtclr, a.reqst_amt, b.organisation_id, b.payreq_dt, b.payreq_status FROM fin_payment_request_others a INNER JOIN fin_all_pay_request b ON a.payreq_id = b.pay_request_id WHERE (a.oreqnum = '$paymentRqNo' OR a.payreq_id = '$pay_rqst_id') AND b.payreq_status = '1' ";
						$sqlgetr = mysqli_query($con, $query);

						if ($sqlgetr && mysqli_num_rows($sqlgetr) > 0) {
							while ($fetchData = mysqli_fetch_assoc($sqlgetr)) {
								$pay_request_id   = $fetchData['payreq_id'];
								$organisation_id  = $fetchData['organisation_id'];
								$pr_num1          = $fetchData['oreqnum'];
								$payreq_dt1       = !empty($fetchData['payreq_dt']) ? date('d-m-Y', strtotime($fetchData['payreq_dt'])) : '<font color="red">Not Available</font>';
								$payreq_status    = $fetchData['payreq_status'];
								$payreq_amt       = $fetchData['reqst_amt'];
								$prjnm            = $fetchData['prjid'];
								$subprjid         = $fetchData['subprj_id'];
								$othrhead         = $fetchData['othrhead'];
								$prtclr           = $fetchData['prtclr'];

								// Organisation
								$orgName = (!empty($organisation_id) && $organisation_id != '0')	? $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$organisation_id")	: '<font color="red">Not Available</font>';

								// Project
								$prjNm = (!empty($prjnm) && $prjnm != '0')	? $db->shownamefromidAlt('pname', 'prj_project', "id=$prjnm")	: '<font color="red">Not Available</font>';

								// Sub-project (fixed table name)
								$spjName = (!empty($subprjid) && $subprjid != '0')	? $db->shownamefromidAlt('spname', 'prj_subproject', "id=$subprjid")	: '<font color="red">Not Available</font>';

								// Head Group & Category Name
								if (!empty($prtclr) && $prtclr != '0' && !empty($othrhead) && $othrhead != '0') {
									$HeadGropup = $db->shownamefromidAlt('subtypenm', 'fin_grouping_subtype', "lnkwith !='Indivisual' AND lnkwith !='' AND id='$othrhead'");

									$sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$othrhead'");

									if ($sql && mysqli_num_rows($sql) > 0) {
										$res = mysqli_fetch_object($sql);
										$lnkwith = $res->lnkwith;
										$col_nm  = $res->col_nm;

										if (!empty($col_nm) && ($lnkwith != 'Individual' || $lnkwith != '')) {
											$allowedHeads = [1, 2, 3, 10, 38, 65, 66, 67, 78];
											$where = in_array($othrhead, $allowedHeads) ? "" : " AND group_subtype='$othrhead' ";

											$qury = mysqli_query($con, "SELECT `id`, `$col_nm` FROM `$lnkwith` WHERE id ='$prtclr' $where");

											$HeadName = ($qury && mysqli_num_rows($qury) > 0)
												? mysqli_fetch_object($qury)->$col_nm
												: '<font color="red">Not Available</font>';
										} else {
											$HeadName = '<font color="red">Not Available</font>';
										}
									} else {
										$HeadName = 'Invalid Other Head';
									}
								} else {
									$HeadGropup = '<font color="red">Not Available</font>';
									$HeadName   = '<font color="red">Not Available</font>';
								} ?>
								<tr style="background-color: #eaefe8c4;">
									<td>
										<strong>Request Number:</strong> <?php echo $pr_num1; ?><br>
										<strong>Request Date:</strong> <?php echo $payreq_dt1; ?><br>
										<strong>Organisation:</strong> <?php echo $orgName; ?><br>
										<strong>Project:</strong> <?php echo $prjNm; ?><br>
										<strong>Sub-project:</strong> <?php echo $spjName; ?><br>
									</td>
									<td>
										<strong>Head Group Name:</strong> <?php echo $HeadGropup; ?><br>
										<strong>Category Name:</strong> <?php echo $HeadName; ?><br>
										<strong>Request Amount:</strong> <?php echo $payreq_amt; ?><br>
										<strong class="text-primary">Request Status:</strong>
										<?php
										$statusLabels = [
											'1' => 'Approved',
											'0' => 'Pending',
											'2' => 'Pending',
											'3' => 'Rechecked',
											'4' => 'Hold',
											'6' => 'Rejected'
										];
										echo $statusLabels[$payreq_status] ?? 'Unknown';
										?><br>
									</td>
								</tr>
							<?php
							}
						} else {
							echo "<tr style='background-color: #ffb4a7c4;'><td colspan='2' class='text-center'>Request Details Not Available</td></tr>";
						}
					} else {
						echo "<tr style='background-color: #ffb4a7c4;'><td colspan='2' class='text-center text-danger'>This Payment Assignment did without a Request Number Or Request Number Not Available</td></tr>";
					}
				} else if ($trnscto === 'Supplier') {
					if (!empty($paymentRqNo) || !empty($pay_rqst_id)) {
						$query = "SELECT s.supplier_name,a.id as allpayid,a.pay_request_id, a.organisation_id, a.pr_num,a.payreq_dt, a.payreq_amt, b.splrnm, b.po_num, c.prnum, b.prjctnm, b.sprjctnm, x.pname, y.spname,z.organisation, f.fullname, a.payreq_status FROM fin_all_pay_request a INNER JOIN fin_payment_request_supplier b ON (a.pay_request_id = b.payreq_id) INNER JOIN fin_payment_request_supplier_pr c ON (a.pay_request_id = c.payreq_id) LEFT JOIN prj_project x ON (b.prjctnm = x.id) LEFT JOIN prj_subproject y ON (b.sprjctnm = y.id) LEFT JOIN prj_organisation z ON (a.organisation_id = z.id) LEFT JOIN prj_supplier s ON (b.splrnm = s.id) LEFT JOIN mstr_emp f ON (a.payreq_by_id = f.id) WHERE (a.pr_num = '$paymentRqNo' OR a.pay_request_id = '$pay_rqst_id') AND a.payreq_status = '1' GROUP BY a.pay_request_id";
						$sqlgetr = mysqli_query($con, $query);

						if ($sqlgetr && mysqli_num_rows($sqlgetr) > 0) {
							while ($fetchData = mysqli_fetch_assoc($sqlgetr)) {
								$supplier_name = $fetchData['supplier_name'];
								$pr_num = $fetchData['pr_num'];
								$payreq_dt =  date('d-m-Y', strtotime($fetchData['payreq_dt']));
								$payreq_amt = $fetchData['payreq_amt'];
								$po_num = $fetchData['po_num'];
								$prnum = $fetchData['prnum'];
								$pname = $fetchData['pname'];
								$spname = $fetchData['spname'];
								$reqeustBynm = $fetchData['fullname'];
								$payreq_status = $fetchData['payreq_status'];
								$organisation = $fetchData['organisation']; ?>
								<tr style="background-color: #eaefe8c4;">
									<td>
										<strong>Request Number:</strong> <?php echo $pr_num; ?><br>
										<strong>Request Date:</strong> <?php echo $payreq_dt; ?><br>
										<strong>Reqeust By:</strong> <?php echo $reqeustBynm; ?><br>
										<strong>Supplier Name:</strong> <?php echo $supplier_name; ?><br>
										<strong>Organisation:</strong> <?php echo $organisation; ?><br>
										<strong>Project:</strong> <?php echo $pname; ?><br>
										<strong>Sub-project:</strong> <?php echo $spname; ?><br>
									</td>
									<td>
										<strong>PO Number:</strong> <?php echo $po_num; ?><br>
										<strong>PR Number:</strong> <?php echo $prnum; ?><br>
										<strong>Total Request Amount:</strong> <?php echo $payreq_amt; ?><br>
										<strong class="text-primary">Request Status:</strong>
										<?php
										$statusLabels = [
											'1' => 'Approved',
											'0' => 'Pending',
											'2' => 'Pending',
											'3' => 'Rechecked',
											'4' => 'Hold',
											'6' => 'Rejected'
										];
										echo $statusLabels[$payreq_status] ?? 'In-valid';
										?><br>
									</td>
								</tr>
					<?php
							}
						} else {
							echo "<tr style='background-color: #ffb4a7c4;'><td colspan='2' class='text-center'>Request Details Not Available</td></tr>";
						}
					} else {
						echo "<tr style='background-color: #ffb4a7c4;'><td colspan='2' class='text-center text-danger'>This Payment Assignment did without a Request Number Or Request Number Not Available</td></tr>";
					}
					?>

				<?php } else {
					echo "<tr style='background-color: #ffb4a7c4;'><td colspan='2' class='text-center text-danger'>In valid request/td></tr>";
				} ?>
			</table>
			<?php }?>


		</div>
	</div>

	<script type="text/javascript">
		function printit() {
			var divToPrint = document.getElementById('divtoprint');
			var newWin = window.open('', 'Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
			newWin.document.close();
			setTimeout(function() {
				newWin.close();
			}, 10);
		}
	</script>

<?php
} else if ($action == "suppadjdtl") {
	$adjid = $_REQUEST['adjid'];
	//$dispatchid = $_REQUEST['dispatchid'];
	$creditqry = $db->getRecordsfromDatabase("*", "adjustment_entry_details", "adj_id=$adjid", "", "");
	$crednoteqry = $db->getRecordsfromDatabase("*", "adjustment_entry", "id=$adjid", "", "");
	$credcnt = $creditqry->num_rows;

	if ($credcnt > 0) {
		while ($crenoterec = $crednoteqry->fetch_assoc()) {
			$adj_no = $crenoterec['adj_no'];
			if ($adj_no == "") $cnno = "XXXXXXXXXXXX";
			else $cnno = $adj_no;
			$enterby = $crenoterec['enterby'];
			$org_id = $crenoterec['org_id'];
			$organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
			//$descp=$crenoterec['descp'];
			$status = $crenoterec['status'];
			$entry_date = $crenoterec['entry_date'];
			$format_entry_date = date("d M Y", strtotime($entry_date));

			if ($status == 1) {
				$stname = "Approved";
				$ststyle = "success";
			} else if ($status == 0) {
				$stname = "! Pending";
				$ststyle = "warning";
			}
		}
	} ?>

	<div class="row" style="padding:5px 0px;">
		<div class="col-md-12" style="padding:0px;">
			<div class="col-md-9" align="right">
				<form method="POST" action="pdfdownload.php">
					<input type="hidden" name="action" value="suppadjdtl">
					<input type="hidden" name="adjid" value="<?= $adjid ?>">
					<!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
					<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
				</form>
			</div>
			<div class="col-md-2" align="right">
				<form method="POST" action="excelexport.php">
					<input type="hidden" name="action" value="suppadjdtl">
					<input type="hidden" name="adjid" value="<?= $adjid ?>">
					<!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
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
				<tr>
					<td colspan="2"><strong>Adjustment Entry Details</strong></td>
				</tr>
				<tr>
					<td>
						<strong>Ref No : </strong><?= $cnno ?><br>
						<strong>Entry Date : </strong><?= $format_entry_date ?><br>
						<strong>Entered By : </strong><?= $enterby ?><br>
					</td>
					<td>
						<strong>Organisation : </strong><?= $organisation ?><br>
					</td>
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="45%">Name</th>
						<th width="30%">Head</th>
						<th width="10%" class="alright">Debit</th>
						<th width="10%" class="alright">Credit</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$sl = 0;
					$tot_dbt = 0;
					$tot_cdt = 0;

					if ($credcnt > 0) {
						//$tot_amnt=0;
						while ($creditrec = $creditqry->fetch_assoc()) {
							//$id=$creditrec['id'];
							$inv_typ = $creditrec['inv_typ'];
							$nm = $creditrec['nm'];
							$tot_dbt += $dbt = $creditrec['dbt'];
							$tot_cdt += $crdt = $creditrec['crdt'];
							//echo"<br>inv_typ=".$inv_typ;
							$subtypeqry = $db->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$inv_typ", "", "");
							while ($subtyperec = $subtypeqry->fetch_assoc()) {
								$subtypenm = $subtyperec['subtypenm'];
								$subtypenm = ucwords(strtolower($subtypenm));
								$lnkwith = $subtyperec['lnkwith'];
								$col_nm = $subtyperec['col_nm'];
							}

							if ($col_nm != '' && $lnkwith != '') {
								$supplier_name = $db->shownamefromidAlt($col_nm, $lnkwith, "id=$nm");
								$supplier_name = ucwords(strtolower($supplier_name));
							} else {
								$supplier_name = '';
							}


							//$tot_amnt+=$amount=$creditrec['amount'];
							$dbt = number_format((float)$dbt, 2, '.', '');
							$crdt = number_format((float)$crdt, 2, '.', '');
							$sl++;

					?>
							<tr>
								<td><?= $sl ?></td>
								<td><?= $supplier_name ?></td>
								<td><?= $subtypenm ?></td>
								<td class="alright">&#8377;<?= $dbt ?></td>
								<td class="alright">&#8377;<?= $crdt ?></td>
							</tr>
						<?php
						}
						//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
						$tot_dbt = number_format((float)$tot_dbt, 2, '.', '');
						$tot_cdt = number_format((float)$tot_cdt, 2, '.', '');
						?>
						<tr>
							<td colspan="3" class="alright"><strong>Total</strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_dbt ?></strong></td>
							<td class="alright"><strong>&#8377;<?= $tot_cdt ?></strong></td>
						</tr>
						<tr class="noprint">
							<td colspan="5">
								<div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
									<strong><?= $stname ?></strong>
								</div>
							</td>
						</tr>
					<?php } else { ?>
						<tr>
							<td colspan="5" align="center">
								<strong style="color:red;">! No Record Found</strong>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
			<?php
			$checkHistory  = $db->noofRecordcheck('id', 'adjustment_actn_history', "adj_id=$adjid");
			if ($checkHistory != 0) { ?>
				<div class="panel panel-default" style="margin-bottom: 10px !important;">
					<div class="panel-heading" style="background-color: #e1e0d1;">
						<h5 class="p-0 m-0">Action History</h5>
					</div>
					<div class="panel-body p-1">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive">
							<table class="table table-striped table-hover table-bordered" style="margin-bottom: 0px;">
								<thead>
									<tr style="background-color: gainsboro;">
										<th class="text-center align-middle">Status</th>
										<th class="text-center align-middle">By</th>
										<th class="text-center align-middle">Message/ Instruction</th>
										<th class="text-center align-middle">Date</th>
										<th class="text-center align-middle">Time</th>
										<th class="text-center align-middle">IP Address</th>
									</tr>
								</thead>
								<tbody>
									<?php $getbmsqr = mysqli_query($con, "SELECT b.*, a.fullname FROM adjustment_actn_history b LEFT JOIN mstr_emp a ON a.id=b.CreatedBy WHERE b.adj_id=$adjid");
									while ($fthbms = mysqli_fetch_object($getbmsqr)) {
										$remark = $fthbms->remark;
										$fullname = $fthbms->fullname;
										$descp = $fthbms->descp;
										$appv_ips = $fthbms->ip_address;
										$statusAk = $fthbms->status;
										$cret_date = date($SiteDateFrmt, strtotime($fthbms->createdDt));
										$cret_time = date("H:i a", strtotime($fthbms->createdDt));
										$SpStatusFun  = $db->getStsandStsdtlsStyle($statusAk);
										$detststyle = $SpStatusFun['detststyle'];
									?>
										<tr>
											<td class="text-center align-middle <?php echo $detststyle; ?>"><?php echo $remark; ?></td>
											<td class="text-center align-middle"><?php echo $fullname; ?></td>
											<td class="text-center align-middle"><?php echo $descp; ?></td>
											<td class="text-center align-middle"><?php echo $cret_date; ?></td>
											<td class="text-center align-middle"><?php echo $cret_time; ?></td>
											<td class="text-center align-middle"><?php echo $appv_ips; ?></td>
										</tr>
									<?php } ?>
								</tbody>
							</table>
						</div>

					</div>
				</div>
			<?php
			} else {
				$result3 = mysqli_query($con, "SELECT descp,approved_by,approval_desc,approval_date,in_app_date,in_app_desc,in_app_by FROM adjustment_entry WHERE id='$adjid'");
				while ($fetchp3 = mysqli_fetch_object($result3)) {

					$Raiserdescp = $fetchp3->descp;
					$approved_by = $fetchp3->approved_by;
					$approval_desc = $fetchp3->approval_desc;
					$approval_date = $fetchp3->approval_date;
					$fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $approved_by");
					if ($status == 0) $status_name = "<strong style='color:orange;'>Pending</strong>";
					else if ($status == 2) {
						$status_name = "<strong style='color:yellowgreen;'>Initially Approved</strong>";
						$approval_desc = $fetchp3->in_app_desc;
						$fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $fetchp3->in_app_by");
						$approval_date = $fetchp3->in_app_date;
					} else if ($status == 1) {
						$status_name = "<strong style='color:green;'>Approved</strong>";
						//$status_name="<strong style='color:yellowgreen;'>Initially Approved</strong>";
						$in_approval_desc = $fetchp3->in_app_desc;
						$in_fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $fetchp3->in_app_by");
						$in_approval_date = $fetchp3->in_app_date;
					} else if ($status == 6) {
						$status_name = "<strong style='color:red;'>Cancelled</strong>";
						if ($fetchp3->approved_by == '' || $fetchp3->approved_by == NULL) {
							$approval_desc = $fetchp3->in_app_desc;
							$fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $fetchp3->in_app_by");
							$approval_date = $fetchp3->in_app_date;
						}
					}
				} ?>
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12">
								<div class="form-group">
									<strong>Creator Description : <?= $in_fullname ?> on <?= $Raiserdescp ?></strong>.
								</div>
							</div>
							<?php
							if ($status == 1) { ?>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<label for="dtt">Initial Approval Description : </label>
										<?= $in_approval_desc ?>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<strong>Initially Approved By <?= $in_fullname ?> on <?= $in_approval_date ?></strong>.
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<label for="dtt">Approval Description : </label>
										<?= $approval_desc ?>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<strong>Approved By <?= $fullname ?> on <?= $approval_date ?></strong>.
									</div>
								</div>
							<?php } else if ($status == 2) { ?>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<label for="dtt">Initial Approval Description : </label>
										<?= $approval_desc ?>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<strong>Initially Approved By <?= $fullname ?> on <?= $approval_date ?></strong>.
									</div>
								</div>
							<?php } else if ($status == 6) { ?>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<label for="dtt">Cancel Description : </label>
										<?= $approval_desc ?>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12">
									<div class="form-group">
										<strong>Cancelled By <?= $fullname ?> on <?= $approval_date ?></strong>.
									</div>
								</div>
							<?php }
							?>
						</div>
					</div>
				</div>
			<?php
			} ?>
		</div>
	</div>
	<script type="text/javascript">
		function printit() {
			var divToPrint = document.getElementById('divtoprint');
			var newWin = window.open('', 'Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
			newWin.document.close();
			setTimeout(function() {
				newWin.close();
			}, 10);
		}
	</script>
<?php
} else if ($action == "suppInvDtls") {
	#Sree for Sushant  on (02-01-2025) change to Billed_value to---------- all place to Actual _value and tcs also same changed to billed to Actual 

	$dispatchid = $_REQUEST['invid']; ?>

	<div class="row" style="padding:5px 0px;">
		<div class="col-md-12" style="padding:0px;">
			<!-- <div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?= $stname ?></strong>
    		</div> -->
			<div class="col-md-9" align="right">
				<form method="POST" action="pdfdownload.php">
					<input type="hidden" name="action" value="supp_inv_dtl">
					<input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
					<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
				</form>
			</div>
			<div class="col-md-2" align="right">
				<form method="POST" action="excelexport.php">
					<input type="hidden" name="action" value="supp_inv_dtl">
					<input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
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
			<?php
			$result = mysqli_query($con, "SELECT * FROM `fin_inv_proc_supplier` WHERE `id`='$dispatchid'");
			while ($fet = mysqli_fetch_object($result)) {
				$mymrn = $fet->mrnid;
				$idp = $fet->id;
				$org_id = $fet->org_id;
				$invno = $fet->challan_no;
				$po_no = $fet->po_no;
				$userdt = $fet->created_on;
				$suplr_id = $fet->suplr_id;
				$challan_dt = $fet->challan_dt;
				$dispatch_dt = $fet->dispatch_dt;
				$is_tcs = $fet->is_tcs;
				$subtypes = $fet->subtypes;
				$tcstot = $fet->tcstot;
				$tcsprcnt = $fet->tcsprcnt;
				$created = $fet->created_by;
				$old_crname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=$created");

				$status = $fet->status;
				$descp_commer = $fet->descp_for_commercial;
				$descp_finance = $fet->descp_for_finance;
				$modify_dt_commer = $fet->descp_commer_dt;
				$modify_dt_financ = $fet->descp_finance_dt;
				$modify_by_finance = $fet->modify_by_finance;
				$old_crname2 = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=$modify_by_finance");
				$voucher_doc = $fet->voucher_doc;

				$supplier_name = "";
				$results = mysqli_query($con, "SELECT * FROM prj_supplier WHERE id = '$suplr_id' AND status='1'");
				while ($fets = mysqli_fetch_object($results)) {
					$supplier_name = $fets->supplier_name;
				}

				$orgs = "";
				$ors = mysqli_query($con, "SELECT * FROM prj_organisation WHERE id = '$org_id' AND status='1'");
				while ($fr = mysqli_fetch_object($ors)) {
					$orgs = $fr->organisation;
				}
			}
			?>
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12">
					<div class="panel-body p-2">
						<div class="col-lg-12">
							<div class="form-group" style="text-align:center;margin-bottom:30px;">
								<font size="4"><b><?php echo $supplier_name; ?></b></font>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<div class="form-group">
								<label for="invtype">Invoice Type: </label>
								<?php echo "Supplier"; ?>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<div class="form-group">
								<label for="invno">Invoice No. : </label>
								<?php echo $invno; ?>
							</div>
						</div>
						<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
							<div class="form-group">
								<label for="invno">PO Number. : </label>
								<?php echo $po_no; ?>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<div class="form-group">
								<label for="cdt">Invoice Date: </label>
								<?php echo date('d-m-Y', strtotime($challan_dt)); ?>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<div class="form-group">
								<label for="cdt">Initial Date: </label>
								<?php echo date('d-m-Y', strtotime($dispatch_dt)); ?>
							</div>
						</div>
						<?php if ($status == 2) { ?>
							<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="joborder">Commercial Date: </label>
									<?php echo date('d-m-Y', strtotime($modify_dt_commer)); ?>
								</div>
							</div>
						<?php } else if ($status == 3) { ?>
							<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="joborder">Commercial Date: </label>
									<?php echo date('d-m-Y', strtotime($modify_dt_commer)); ?>
								</div>
							</div>
							<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
								<div class="form-group">
									<label for="joborder">Finance Date: </label>
									<?php echo date('d-m-Y', strtotime($modify_dt_financ)); ?>
								</div>
							</div>
						<?php } ?>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="panel-heading bg-dark">
						<h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Voucher Details:</h5>
					</div>
					<div class="panel-body p-1">
						<div class="table-responsive ">
							<table class="table table-bordered table-hover">
								<thead>
									<tr id="disp">
										<th>Sl</th>
										<th>Type</th>
										<th>Description</th>
										<th>HSN</th>
										<th>UOM</th>
										<th>QTY Billed</th>
										<th>QTY Actual</th>
										<th>Rate</th>
										<th>Amount</th>
										<th>IGST (%)</th>
										<th>CGST (%)</th>
										<th>SGST (%)</th>
										<th>GST Amount</th>
										<th>Total</th>
									</tr>
								</thead>
								<?php
								$i = 1;
								$gsttot = 0;
								$totam = 0;
								$totacttotal = 0;
								$totactgst = 0;
								$totls = 0;
								$igst = 0;
								$cgst = 0;
								$sgst = 0;
								$qbilled_val = 0;
								$qbilled_vals = 0;
								$qactual_val = 0;
								$qactual_vals = 0;
								$qbilled_gst = 0;
								$qbilled_gsts = 0;
								$qactual_gsts = 0;
								$gstotls = 0;
								$otherdeduction = 0;

								$sql = mysqli_query($con, "select * from fin_inv_proc_meterial where status='1' and inv_supplier_id='$idp' and qty_billed > '0'") or die(mysqli_error($con));
								while ($row = mysqli_fetch_object($sql)) {
									$rcid = $row->id;
									$descp = $row->descp;
									$type  = $row->type;
									$hsn = $row->hsn;
									$uom = $row->uom;
									$qty_billed = $row->qty_billed;
									$qty_actual = $row->qty_actual;
									$rate = $row->rate;
									$total = $row->total;
									$acttotal = $qty_actual * $rate;
									$totacttotal += $acttotal;
									$igst = $row->igst;
									$cgst = $row->cgst;
									$sgst = $row->sgst;
									$igstamnt = $row->igstamnt;
									$cgstamnt = $row->cgstamnt;
									$sgstamnt = $row->sgstamnt;
									//$gstamnt = $row->gstamnt;   
									$gstamntw = $row->gstamnt;
									$totl = $row->totl;

									if ($igst > 0) {
										$totgst = $acttotal * $igst / 100;
									} else if ($cgst > 0 && $sgst > 0) {
										$totgst = $acttotal * ($cgst + $sgst) / 100;
									} else $totgst = 0;

									$totactgst += $totgst;

									if (is_numeric($descp)) {

										$sqlq = mysqli_query($con, "select * from fin_grouping_subtype where status='1' and id='$descp'") or die(mysqli_error($con));
										while ($rowq = mysqli_fetch_object($sqlq)) {
											$descp = $rowq->subtypenm;
										}
									}

									$gstamnt = $igstamnt + $cgstamnt + $sgstamnt;
									$gst_rate = $igst + $cgst + $sgst;
									if ($type == 0) {
										if ($igst != 0 || $cgst != 0 || $sgst != 0) {
											$totam -= $total;
											$totls -= $totl;
											$gstotls -= $gstamntw;
										} else {
											$otherdeduction += $total;
										}
									} else if ($type == 1) {
										$gstotls += $gstamntw;
										$totam += $total;
										$totls += $totl;
									} else {
										$gstotls += $gstamntw;
										$totam += $total;
										$totls += $totl;
									}



								?>
									<tbody>
										<tr>
											<td><?php echo $i; ?></td>
											<td><?php if ($type == 1) {
													echo 'CR';
												} else if ($type == 0) {
													echo 'DR';
												}; ?></td>
											<td><?php echo $descp; ?></td>
											<td><?php echo $hsn; ?></td>
											<td><?php echo $uom; ?></td>
											<td><?php echo $qty_billed; ?></td>
											<td><?php echo $qty_actual; ?></td>
											<td><?php echo $rate; ?></td>
											<td><?php echo $total; ?></td>
											<td><?php echo $igst; ?></td>
											<td><?php echo $cgst; ?></td>
											<td><?php echo $sgst; ?></td>
											<td><?php echo $gstamnt; ?></td>
											<td><?php echo $totl; ?></td>
										</tr>
									</tbody>
								<?php
									$i++;
								}

								$netactualtotl = $totacttotal + $totactgst;

								$totls -= $otherdeduction;
								?>
								<tr>
									<td style="text-align:right;" colspan="8"><b>Total Amount :- </b></td>
									<td style="text-align:left;" colspan="1"><?php echo number_format($totam, 2); ?></td>
									<td style="text-align:right;" colspan="3"><b>Grand Total & GST Total :- </b></td>
									<td style="text-align:left;" colspan="1"><?php echo number_format($gstotls, 2); ?></td>
									<td style="text-align:left;" colspan=""><?php echo number_format($totls, 2); ?></td>
								</tr>
							</table>
						</div>
					</div>

					<div class="clearfix"></div>
					<table class="table table-bordered" border="1">
						<tr>
							<td>
								<div class="row">
									<div class="form-group">
										<div class="col-sm-6">
											<div class="input-group">
												<b>Is TCS Applicable : </b>
												<b><?php if ($is_tcs == '1') {
														echo 'Yes';
													} else {
														echo 'No';
													} ?></b>
											</div>
										</div>
										<div class="col-sm-6">
											<div class="input-group">
												<?php
												$filpath = "../purchase/panel/mrn_acceptance_attachment/";
												if ($voucher_doc != '' && file_exists($filpath . $voucher_doc)) {
												?>
													<input type="hidden" name="voucher_doc" value="<?= $voucher_doc ?>">
													<strong>Attachment : </strong> <a href="<?= $filpath . $voucher_doc ?>" target="_blank" style="font-weight: 600;text-decoration: none;color: brown;"> Voucher</a>
												<?php
												} ?>
											</div>
										</div>
									</div>
								</div>
							</td>
						</tr>
					</table>

					<?php
					if ($is_tcs == '1') {
					?>
						<table id="tcstable" class="table table-bordered" border="1" style="pointer-events:none;">
							<tr class="text-center">
								<td>
									<b>
										<?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1' and id='$subtypes'");
										while ($fthbms = mysqli_fetch_object($getbmsqr)) {
											echo $fthbms->subtypenm;
										}
										?>
									</b>
								</td>
								<td>
									<b>TCS Percentage : <?= $tcsprcnt ?> </b>
								</td>
								<td>
									<b>TCS Value : <?php echo $tcstot; ?> </b>
								</td>
							</tr>
						</table>
					<?php
					}

					?>
					<?php
					$billed_val = 0;
					$billed_gst = 0;
					$billed_tcs = 0;
					$billed_tot = 0;
					$actl_val = 0;
					$actl_gst = 0;
					$actl_tcs = 0;
					$actl_tot = 0;
					$diff_val = 0;
					$diff_gst = 0;
					$diff_tcs = 0;
					$diff_tot = 0;
					$sqz = mysqli_query($con, "select * from fin_inv_proc_supplier_tcs where status='1' and sup_id='$idp'") or die(mysqli_error($con));
					while ($rz = mysqli_fetch_object($sqz)) {


						$billed_val = $rz->billed_val;
						$billed_gst = $rz->billed_gst;
						$billed_tcs = $rz->billed_tcs;
						$billed_tot = $rz->billed_tot;
						$actl_val = $rz->actl_val;
						$actl_gst = $rz->actl_gst;
						$actl_tcs = $rz->actl_tcs;
						$actl_tot = $rz->actl_tot;
						$diff_val = $rz->diff_val;
						$diff_gst = $rz->diff_gst;
						$diff_tcs = $rz->diff_tcs;
						$diff_tot = $rz->diff_tot;
					}

					?>
					</table>

				</div>

				<div class="col-lg-12 col-md-12 col-sm-12">
					<table class="table table-bordered " border="1">
						<tr style="background-color:#A5918C;" class="text-center">
							<th></th>
							<th>Value</th>
							<th>GST</th>
							<?php
							if ($is_tcs == '1') {
							?>
								<th>TCS</th>
							<?php
							}
							?>
							<th>Total</th>
						</tr>
						<!-- updated -->
						<tr class="text-center">
							<td><b>Billed</b></td>
							<td><?php echo number_format($billed_val, 2); ?></td>
							<td><?php echo number_format($billed_gst, 2); ?></td>
							<?php if ($is_tcs == '1') {
								// $totls+=$billed_tcs;
							?>
								<td><?php echo number_format($billed_tcs, 2); ?></td>
							<?php } ?>
							<td><?php echo number_format($billed_tot, 2); ?></td>
						</tr>
						<tr class="text-center">
							<td><b>Actual</b></td>
							<td><?php echo number_format($actl_val, 2); ?></td>
							<td><?php echo number_format($actl_gst, 2); ?></td>
							<?php if ($is_tcs == '1') {
								// $netactualtotl+=$actl_tcs;
							?>
								<td><?php echo number_format($actl_tcs, 2); ?></td>
							<?php } ?>
							<td><?php echo number_format($actl_tot, 2); ?></td>
						</tr>

						<tr class="text-center">
							<td><b>Difference</b></td>
							<td><?php echo number_format($diff_val, 2); ?></td>
							<td><?php echo number_format($diff_gst, 2); ?></td>
							<?php if ($is_tcs == '1') { ?>
								<td><?php echo number_format($diff_tcs, 2); ?></td>
							<?php } ?>
							<td><?php echo number_format($diff_tot, 2); ?></td>
						</tr>
					</table>
				</div>

				<!-- //------------Sreedhar New Code for the approval msg history--------------- -->
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="panel-heading bg-dark">
						<h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval History:</h5>
					</div>
					<div class="panel-body p-1">
						<div class="table-responsive" style="height:200px">
							<table class="table table-striped table-bordered table-hover">
								<thead>
									<tr class="bg-success">
										<th style="width: 73px;">Sl.NO</th>
										<th>Status</th>
										<th>By</th>
										<th>Date</th>
										<th>Remark</th>
										<th>Message</th>
									</tr>
								</thead>
								<?php  //------------Sreedhar New Code for the approval msg history---------------
								$sl = 1;
								if ($descp_commer != '') {
								?>
									<tbody>
										<tr>
											<td><?php echo $sl; ?></td>
											<td>Request Raised</td>
											<td><?php echo $old_crname; ?></td>
											<td><?php echo $modify_dt_commer; ?></td>
											<td>-----</td>
											<td><?php echo $descp_commer; ?></td>
										</tr>
									<?php }
								if ($descp_finance != '') {
									?>
									<tbody>
										<tr>
											<td><?php echo $sl; ?></td>
											<td>Approved</td>
											<td><?php echo $old_crname2; ?></td>
											<td><?php echo $modify_dt_financ; ?></td>
											<td>-----</td>
											<td><?php echo $descp_finance; ?></td>
										</tr>
									<?php }
								$getbmsqr = mysqli_query($con, "SELECT b.*, a.fullname FROM fin_inv_proc_supplier_history b LEFT JOIN mstr_emp a ON a.id=b.created_by WHERE b.fin_inv_sup_id='$dispatchid' AND b.mrn_id = '$mymrn' ORDER BY b.id ASC");
								$sl = 0;
								while ($row4 = mysqli_fetch_assoc($getbmsqr)) {
									$message = $row4['message'];
									$created_at = $row4['created_at'];
									$created_by =  $row4['created_by'];
									$remarks = $row4['remarks'];
									$act_status = $row4['act_status'];
									if ($act_status == 1) {
										$messg = "Finally Approved";
										$color = "Green";
									} else if ($act_status == 0) {
										$messg =  "Raised";
										$color = "#ffb019";
									} else if ($act_status == 3) {
										$messg = "Recheked";
										$color = "darkred";
									} else if ($act_status == 4) {
										$messg = "Hold";
										$color = "#fb506e";
									} else {
										$messg = "passed";
										$color = "darkblue";
									}
									$sl++;
									?>
									<tbody>
										<tr>
											<td><?php echo $sl; ?></td>
											<td style="color:<?= $color ?>"><b><i><?php echo $messg; ?></i></b></td>
											<td><?php echo $created_by = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=$created_by"); ?></td>
											<td><?php echo $created_at; ?></td>
											<td><?php echo $remarks; ?></td>
											<td><?php echo $message; ?></td>
										</tr>
									<?php } ?>
									</tbody>
							</table>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
	<script type="text/javascript">
		function printit() {
			var divToPrint = document.getElementById('divtoprint');
			var newWin = window.open('', 'Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
			newWin.document.close();
			setTimeout(function() {
				newWin.close();
			}, 10);
		}
	</script>
<?php
} else if ($action == "chk_adjentry") {
	$dbt_arr = array_filter($_POST['dbet']);
	$crd_arr = array_filter($_POST['crdt']);
	if (count($dbt_arr) > 1 && count($crd_arr) > 1) {
		echo 2;
	} else echo 1;
	exit();
}
//======================================================================================
# Module Name: Finance Module
# Page Name: util.php
# About Page: This page is used for Functionalities of Finance Reports.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2021-10-12
# Modification By: Sandeep Kumar Jena
# Modification Date: 2022-01-17
# Linked Page(s): finreport.php, dbFunctions.php, etc
# Database Tables: fin_customers, credit_notes, dd_crmwtp_dispatch_details, etc
//======================================================================================

//=======functions for manufacture debtors and supplier financial report.
?>