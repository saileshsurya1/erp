<?php
require_once('../auth.php');
require_once('../config.php');
require_once('function.php');
$igt = '';
$csgt = '';

// exit();

$gsttype = $_GET['gsttype'];
if ($gsttype != "") {
	if ($gsttype == 1) {
		$igt = 'disabled';
		$csgt = '';
	} else {
		$csgt = 'disabled';
		$igt = '';
	}
}

if (!isset($_GET['bst'])) {
	$bst = "";
} else {
	$bst = $_GET['bst'];
	$vendnm = $_GET['vendnm'];
} ?>

<div class="table-responsive">
	<table id="aptbl" class="table table-bordered table-hover" style="width:130%;max-width:130%;">
		<thead>
			<tr>
				<th style="width:15%">Sub Proj</th>
				<th style="width:6%">B.M.</th>
				<th style="width:12%">W.Name</th>
				<th style="width:7%">Qty</th>
				<th style="width:7%">Rate</th>
				<th style="width:8%">Amount</th>
				<th style="width:8%">IGST</th>
				<th style="width:8%">CGST</th>
				<th style="width:8%">SGST</th>
				<th style="width:8%">Gst Tot</th>
				<th style="width:8%">Total</th>
				<th style="width:5%">Action</th>
			</tr>
		</thead>
		<tbody>
			<tr class="acaclass">
				<td>
					<select name="subproj[]" class="subproj form-control  " required>
						<option value="">---Select---</option>
					</select>
				</td>
				<td>
					<select name="bm[]" class="bm form-control  " required>
						<option value="">---Select---</option>
					</select>
				</td>
				<td>
					<input type="text" name="wnm[]" readonly class="wnm form-control" required>
				</td>
				<td>
					<input type="text" name="qty[]" class="qty form-control nodrop" onkeypress="return isNumberKey(event,this)" required autocomplete="off" style="display: inline;">
					<div style="display:inline;" class="avlblqnty"></div>
				</td>
				<td>
					<input type="text" name="rt[]" class="rt form-control nodrop" required autocomplete="off">
					<input type="hidden" name="bmrate[]" class="bmrate">
				</td>
				<td><input type="text" readonly name="amnt[]" class="amnt form-control" required></td>
				<td>
					<select name="igst[]" class="igst form-control  " <?= $csgt; ?>>
						<option value="">Select</option>
						<?php $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con));
						while ($rsm = mysqli_fetch_array($sqs)) {
							$intstrate = $rsm['intstrate'];
							$gstslab = $rsm['gstslab'];
							$intstrate = (int)($intstrate);
						?><option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option><?php
																								} ?>
					</select>
					<input type="hidden" name="igstamnt[]" class="igstamnt form-control">
				</td>
				<td>
					<select name="cgst[]" class="cgst form-control  " <?= $igt; ?>>
						<option value="">Select</option>
						<?php $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con));
						while ($rsm = mysqli_fetch_array($sqs)) {
							$intstrate = $rsm['intstrate'];
							$gstslab = $rsm['gstslab'];
						?><option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option>
						<?php } ?>
					</select>
					<input type="hidden" name="cgstamnt[]" class="cgstamnt form-control">
				</td>

				<td>
					<select name="sgst[]" class="sgst form-control  " <?= $igt; ?>>
						<option value="">Select</option>
						<?php $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con));
						while ($rsm = mysqli_fetch_array($sqs)) {
							$intstrate = $rsm['intstrate'];
							$gstslab = $rsm['gstslab'];
						?><option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option>
						<?php } ?>
					</select>
					<input type="hidden" name="sgstamnt[]" class="sgstamnt form-control">
				</td>

				<td><input type="text" name="gstamnt[]" class="gstamnt form-control" style="pointer-events:none;" readonly required></td>
				<td>
					<input type="text" name="totalamnt[]" class="totalamnt form-control" style="pointer-events:none;" readonly required>
					<div style="display:inline;" class="avlblwrkval"></div>
				</td>
				<td class="change"><button type="button" class="btn btn-primary addmore"><i class="fa fa-plus" aria-hidden="true"></i></button></td>
			</tr>
		</tbody>
	</table>
</div>
<div>
	<table class="table mt-2 table-bordered table-hover">
		<tbody>
			<tr>
				<td colspan="2" style="text-align:right;width:43%"></td>
				<td style="text-align:right;width:14%"><strong>Total Amount :</strong></td>
				<td style="width:14%">
					<input type="text" readonly class="form-control" name="amt" id="amt">
				</td>
				<td colspan="2" style="text-align:right;width:14%"><strong>Grand Total :</strong></td>
				<td style="width:15%">
					<input type="text" readonly class="form-control" name="tam" id="tam">
				</td>
			</tr>
			<tr>
				<td colspan="2" style="width:43%"></td>
				<td colspan="3" style="width:32%">
					<select name="trs" id="trs" class="form-control  select2" onchange="tprsfunc()">
						<option value="">Select TDS</option>
						<?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'");
						while ($fthbms = mysqli_fetch_object($getbmsqr)) { ?>
							<option value="<?php echo $fthbms->id; ?>"><?php echo $fthbms->subtypenm; ?></option>
						<?php  } ?>
					</select>
				</td>
				<td style="width:15%">
					<input type="text" name="tprs" id="tprs" class="form-control" autocomplete="off" onkeyup="checkper()" placeholder="TDS Percentage" onkeypress="return isNumberKey2(event)">
				</td>
				<td style="width:10%">
					<input type="text" name="trspamnt" id="trspamnt" class="form-control" readonly placeholder="TDS Amount">
				</td>
			</tr>

		</tbody>

	</table>
</div>


<script>
	$(document).ready(function() {
		$('.select2').select2();
	})

	function isNumberKey(evt, element) {
		var charCode = (evt.which) ? evt.which : event.keyCode
		if (charCode > 31 && (charCode < 48 || charCode > 57) && !(charCode == 46 || charCode == 8))
			return false;
		else {
			var len = $(element).val().length;
			var index = $(element).val().indexOf('.');
			if (index > 0 && charCode == 46) {
				return false;
			}
			if (index > 0) {
				var CharAfterdot = (len + 1) - index;
				if (CharAfterdot > 60) {
					return false;
				}
			}

		}
		return true;
	}

	function isNumberKey2(evt) {
		var charCode = (evt.which) ? evt.which : event.keyCode;
		//if (charCode > 31 && (charCode < 48 || charCode > 57))//for disallowing Decimal
		if (charCode > 31 && (charCode != 46 && (charCode < 48 || charCode > 57))) //for allowing decimal
			return false;
		return true;
	}

	function tprsfunc() {
		$("#tprs").val("");
		$("#trspamnt").val("");
	}

	$(document).ready(function() {
		$(".addmore").unbind().click(function() { //for clicking only once
			var html = $(".acaclass").first().clone(true, true);
			$(html).find(".change").html('<button name="remove" class="btn btn-danger remove"><i class="fa fa-times" aria-hidden="true"></i></button>');
			$(html).find(".avlblwrkval").html('');
			$(html).find(".bm").html('<option value="">Select B.M</option>');
			resethtml(html);
			$(".acaclass").last().after(html);

		});

		$("body").on("click", ".remove", function() {
			var gsttype = '<?= $gsttype ?>';
			$(this).parents(".acaclass").remove();
			calculation(gsttype);
		});

		$('.nodrop').bind("cut copy paste drop", function(e) {
			e.preventDefault();
		});

		$(document).on('change', '.subproj', function() { //for dynamic
			var gsttype = '<?= $gsttype ?>';
			var subproelmt = $(this);
			var subprjid = $(this).val();
			var jobordrid = $("#jobordr").val();
			$.ajax({
				url: "util3.php",
				type: "POST",
				data: {
					action: "getbm",
					subprjid: subprjid,
					jobordrid: jobordrid
				},
				success: function(res) {
					subproelmt.closest("tr").find(".bm").html(res);
					resetmat(subproelmt);
					calculation(gsttype);
				}
			});
		});
		//$(document).on('change', '.bm', function() { //for dynamic //getting called multiple times
		$(".bm").unbind().change(function() { //for clicking only once
			var gsttype = '<?= $gsttype ?>';
			var bmelmt = $(this);
			var bm = $(this).val();
			if (bm != '') {
				var subproj = bmelmt.closest("tr").find(".subproj").val();
				//console.log(subprjid);
				var jobordrid = $("#jobordr").val();
				var pr_id = $("#pr_id").val();
				var jon = $("#jobordr").find('option:selected').text();
				$.ajax({
					url: "util3.php",
					type: "POST",
					data: {
						action: "getaliasnqnty",
						bm: bm,
						jobordrid: jobordrid,
						jon: jon,
						subproj: subproj,
						pr_id: pr_id
					},
					success: function(res) {
						var jsonarray = JSON.parse(res);
						var joborder_type = jsonarray["joborder_type"];
						var alias_name = jsonarray["alias_name"];
						var totqty = jsonarray["totqty"];
						var avwrkval = jsonarray["avwrkval"];
						var totwrkval = jsonarray["totwrkval"];
						var totvouchval = jsonarray["totvouchval"];
						$("#joborder_type").val(joborder_type);
						bmelmt.closest("tr").find(".wnm").val(alias_name);

						// console.log("bm="+bm);
						// console.log("jon="+jon);
						// console.log("subproj="+subproj);
						//console.log("totwrkval="+totwrkval);

						//=========Fixed Rate=======
						var unit_price = jsonarray["unit_price"];
						bmelmt.closest("tr").find('.rt').val(unit_price);
						bmelmt.closest("tr").find('.bmrate').val(unit_price);
						//bmelmt.closest("tr").find('.rt').attr('readonly', true);
						//=========Fixed Rate=======

						if (joborder_type != 2) {
							bmelmt.closest("tr").find('.avlblqnty').html("<strong>/ </strong><strong style='color:brown;' class='totqnty'>" + totqty + "</strong>");
							bmelmt.closest("tr").find('.avlblwrkval').html("<strong>/ </strong><strong style='color:green;' class='totavwkval'>" + avwrkval + "</strong> (" + totwrkval + "-" + totvouchval + ")");
							//bmelmt.closest("tr").find('.rt').val("");
							bmelmt.closest("tr").find('.igst').val("");
							bmelmt.closest("tr").find('.igstamnt').val(0);
							bmelmt.closest("tr").find('.cgst').val("");
							bmelmt.closest("tr").find('.cgstamnt').val(0);
							bmelmt.closest("tr").find('.sgst').val("");
							bmelmt.closest("tr").find('.sgstamnt').val(0);
						} else {
							bmelmt.closest("tr").find('.avlblqnty').html("");
							bmelmt.closest("tr").find('.avlblwrkval').html("<strong>/ </strong><strong style='color:brown;' class='totavwkval'>" + avwrkval + "</strong> (" + totwrkval + "-" + totvouchval + ")");
							var gst_percent = jsonarray["gst_percent"];
							if (gsttype == 1) {
								bmelmt.closest("tr").find('.igst').val(gst_percent);
								bmelmt.closest("tr").find('.igst').attr('readonly', true);
								bmelmt.closest("tr").find('.igst').css('pointer-events', 'none');
								bmelmt.closest("tr").find('.cgst').val("");
								bmelmt.closest("tr").find('.cgstamnt').val(0);
								bmelmt.closest("tr").find('.sgst').val("");
								bmelmt.closest("tr").find('.sgstamnt').val(0);
							} else if (gsttype == 2) {
								gst_percent = (parseFloat(gst_percent) / 2).toFixed(2);
								//alert(gst_percent);
								bmelmt.closest("tr").find('.cgst').val(gst_percent);
								bmelmt.closest("tr").find('.cgst').attr('readonly', true);
								bmelmt.closest("tr").find('.cgst').css('pointer-events', 'none');
								bmelmt.closest("tr").find('.sgst').val(gst_percent);
								bmelmt.closest("tr").find('.sgst').attr('readonly', true);
								bmelmt.closest("tr").find('.sgst').css('pointer-events', 'none');
								bmelmt.closest("tr").find('.igst').val("");
								bmelmt.closest("tr").find('.igstamnt').val(0);
							}
						}
						bmelmt.closest("tr").find('.qty').val("");
						//bmelmt.closest("tr").find('.rt').val("");
						bmelmt.closest("tr").find('.amnt').val("");
						// bmelmt.closest("tr").find('.igst').val("");
						// bmelmt.closest("tr").find('.igstamnt').val(0);
						// bmelmt.closest("tr").find('.cgst').val("");
						// bmelmt.closest("tr").find('.cgstamnt').val(0);
						// bmelmt.closest("tr").find('.sgst').val("");
						// bmelmt.closest("tr").find('.sgstamnt').val(0);
						bmelmt.closest("tr").find('.gstamnt').val("");
						bmelmt.closest("tr").find('.totalamnt').val("");
						//calculation(gsttype);
					}
				});
			} else {
				resetmat(bmelmt);
			}

			calculation(gsttype);

		});

		$(document).on('keyup', '.qty', function() { //for dynamic
			var gsttype = '<?= $gsttype ?>';
			calculation(gsttype);
		});
		$(document).on('keyup', '.rt', function(evt) { //for dynamic
			var gsttype = '<?= $gsttype ?>';
			calculation(gsttype);
		});
		$(document).on('change', '.igst', function() { //for dynamic
			var gsttype = '<?= $gsttype ?>';
			calculation(gsttype);
		});
		$(document).on('change', '.cgst', function() { //for dynamic
			var gsttype = '<?= $gsttype ?>';
			calculation(gsttype);
		});
		$(document).on('change', '.sgst', function() { //for dynamic
			var gsttype = '<?= $gsttype ?>';
			calculation(gsttype);
		});
	});

	function calculation(gsttype) {
		var totamnt = 0;
		var totamntincldgst = 0;
		$('.qty').each(function() {
			var qty = parseFloat($(this).val());
			var rt = parseFloat($(this).closest("tr").find(".rt").val());
			if (isNaN(qty)) qty = 0;
			if (isNaN(rt)) rt = 0;
			var amnt = parseFloat(qty * rt);
			$(this).closest("tr").find(".amnt").val(amnt.toFixed(2));
			totamnt += parseFloat(amnt);

			if (gsttype == 1) {
				var igst = parseFloat($(this).closest("tr").find(".igst").val());
				if (isNaN(igst)) igst = 0;
				var gstamnt = parseFloat(igst * amnt / 100);
				$(this).closest("tr").find(".igstamnt").val(gstamnt);
			} else {
				var cgst = parseFloat($(this).closest("tr").find(".cgst").val());
				if (isNaN(cgst)) cgst = 0;
				var sgst = parseFloat($(this).closest("tr").find(".sgst").val());
				if (isNaN(sgst)) sgst = 0;
				var cgstamnt = parseFloat(cgst * amnt / 100);
				var sgstamnt = parseFloat(sgst * amnt / 100);
				var gstamnt = parseFloat(cgstamnt) + parseFloat(sgstamnt);
				$(this).closest("tr").find(".cgstamnt").val(cgstamnt);
				$(this).closest("tr").find(".sgstamnt").val(sgstamnt);
			}
			$(this).closest("tr").find(".gstamnt").val(gstamnt.toFixed(2));
			var amntincldgst = parseFloat(amnt) + parseFloat(gstamnt);
			$(this).closest("tr").find(".totalamnt").val(amntincldgst.toFixed(2));
			totamntincldgst += parseFloat(amntincldgst);
			//sum += parseFloat($(this).text());  // Or this.innerHTML, this.innerText

			checkper();
		});

		$("#amt").val(totamnt.toFixed(2));
		$("#tam").val(totamntincldgst.toFixed(2));
	}

	function resetmat(elemnt) {
		//elemnt.closest("tr").find('.wnm').val("");
		elemnt.parent().parent().find('.wnm').val("");
		elemnt.parent().parent().find('.qty').val("");
		elemnt.parent().parent().find('.avlblqnty').html("");
		elemnt.parent().parent().find('.rt').val("");
		elemnt.parent().parent().find('.amnt').val("");
		elemnt.parent().parent().find('.igst').val("");
		elemnt.parent().parent().find('.igstamnt').val(0);
		elemnt.parent().parent().find('.cgst').val("");
		elemnt.parent().parent().find('.cgstamnt').val(0);
		elemnt.parent().parent().find('.sgst').val("");
		elemnt.parent().parent().find('.sgstamnt').val(0);
		elemnt.parent().parent().find('.gstamnt').val("");
		elemnt.parent().parent().find('.totalamnt').val("");
	}

	function resethtml(html) {
		//elemnt.closest("tr").find('.wnm').val("");
		$(html).find('.wnm').val("");
		$(html).find('.qty').val("");
		$(html).find('.avlblqnty').html("");
		$(html).find('.rt').val("");
		$(html).find('.amnt').val("");
		$(html).find('.igst').val("");
		$(html).find('.igstamnt').val(0);
		$(html).find('.cgst').val("");
		$(html).find('.cgstamnt').val(0);
		$(html).find('.sgst').val("");
		$(html).find('.sgstamnt').val(0);
		$(html).find('.gstamnt').val("");
		$(html).find('.totalamnt').val("");
	}
</script>