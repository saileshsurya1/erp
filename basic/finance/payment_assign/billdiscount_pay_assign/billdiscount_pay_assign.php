<?php
include("../../../config.php");

if (isset($_GET['request_num']) && strtoupper($_GET['trnsctyp']) != 'CREDIT') {
	$request_no = $_GET['request_num'];
	$pr_id = $_GET['py_req_id'];
	$biidiscqry = mysqli_query($con, "SELECT * FROM fin_rxil_discounting WHERE status = '1' AND discount_req_no = '" . mysqli_real_escape_string($con, $request_no) . "'");

	$fetch = mysqli_fetch_object($biidiscqry);

	$organqry = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE id = '$fetch->organ_id'");
	$fthorgan = mysqli_fetch_object($organqry);

	$financerqry = mysqli_query($con, "SELECT id,companynm FROM prj_creditor WHERE id = '$fetch->finacer_id'");
	$fthfinancer = mysqli_fetch_object($financerqry);

	$projectqry = mysqli_query($con, "SELECT id,pname FROM prj_project WHERE id = '$fetch->prj_id'");
	$fthproject = mysqli_fetch_object($projectqry);

	$subprjqry = mysqli_query($con, "SELECT id,spname FROM prj_subproject WHERE id = '$fetch->subprj_id'");
	$fthsubprj = mysqli_fetch_object($subprjqry);

	$nameqry = mysqli_query($con, "SELECT id,fullname FROM mstr_emp WHERE id = '$fetch->created_by'");
	$fthname = mysqli_fetch_object($nameqry);
?>
	<style>
		.select-readonly {
			pointer-events: none;
			/* disables clicking */
			background-color: #e9ecef;
			/* grey like readonly */
		}
	</style>
	<div class="row" style="margin-top: 20px;">
		<center>
			<h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Bill Discounting Payment Details</h4>
		</center>
		<div class="col-lg-12">
			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
				<div class="form-group">
					<label for="reqno">Request No</label>
					<select class="form-control" name="reqno" id="reqno" readonly>
						<option value="<?php echo $fetch->discount_req_no; ?>"><?php echo $fetch->discount_req_no; ?></option>
					</select>
					<?php
					if (!empty($_GET['py_req_id'])) {
					?>
						<input type="hidden" name="pay_rqst_id" value="<?php echo $_GET['py_req_id']; ?>">
					<?php
					} else {
					?>
						<input type="hidden" name="pay_rqst_id" value="<?php echo $fetch->id; ?>">
					<?php
					}
					?>
				</div>
			</div>
			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
				<div class="form-group">
					<label for="organisation">organisation</label>
					<select class="form-control" name="organ" id="organ" readonly>
						<option value="<?php echo $fthorgan->id; ?>"><?php echo $fthorgan->organisation; ?></option>
					</select>
				</div>
			</div>
			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
				<div class="form-group">
					<label for="podate">Trader</label>
					<select class="form-control" name="financer" id="financer" readonly>
						<option value="<?php echo $fthfinancer->id; ?>"><?php echo $fthfinancer->companynm; ?></option>
					</select>
				</div>
			</div>
			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
				<div class="form-group">
					<label for="podate">Project</label>
					<select class="form-control" name="project" id="project" readonly>
						<option value="<?php echo $fthproject->id; ?>"><?php echo $fthproject->pname; ?></option>
					</select>
				</div>
			</div>
			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
				<div class="form-group">
					<label for="podate">Sub Project</label>
					<select class="form-control" name="subprj" id="subprj" readonly>
						<option value="<?php echo $fthsubprj->id; ?>"><?php echo $fthsubprj->spname; ?></option>
					</select>
				</div>
			</div>
			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
				<div class="form-group">
					<label for="podate">Created By</label>
					<select class="form-control" name="fullname" id="fullname" readonly>
						<option value="<?php echo $fthname->id; ?>"><?php echo $fthname->fullname; ?></option>
					</select>
				</div>
			</div>
			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
				<div class="form-group">
					<label for="podate">Created On</label>
					<input type="text" name="creaton" id="creaton" value="<?php echo date('d-m-Y H:i:s', strtotime($fetch->created_on)); ?>" class="form-control" readonly>
				</div>
			</div>
			<?php
			//if(!isset($_GET['peid'])){
			?>
			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
				<div class="form-group">
					<label for="message">Message</label>
					<textarea name="description" id="description" class="form-control w-100" rows="2"></textarea>
				</div>
			</div>
			<div class="col-lg-12"></div>
			<?php
			//}
			?>
		</div>

		<div class="col-lg-12">
			<div class="col-lg-12">
				<legend>
					<h5><strong>Invoice Details</strong></h5>
				</legend>
				<div class="table-responsive">
					<table class="table table-bordered table-responsive">

						<?php
						$created_dt_data = date('Y-m-d', strtotime($fetch->created_on));
						$cutoff          = '2026-03-15';

						// santosh
						$invoice_type = '';
						//end 

						if ($created_dt_data < $cutoff) {
							$qry = mysqli_query($con, "SELECT * FROM fin_rxil_discounting_details WHERE discounting_id='$fetch->id'");

							$i = 1;
							$totalLimit = 0;

							while ($ftch = mysqli_fetch_object($qry)) {

								// santosh
								$invoice_type = $ftch->invoice_type;
								//end

								switch ($ftch->invoice_type) {
									case '1':
										$Type = "Supplier";
										break;

									case '2':
										$Type = "Vendor";
										break;

									case '3':
										$Type = "Transporter";
										break;

									default:
										$Type = "";
										break;
								}

								$invoice_name = "Not Found";
								$invoice_no   = "Not Found";

								if ($ftch->invoice_type == 1) {
									// Santosh comment it || y.id = '$ftch->invoice_no' || 04-11-2026
									$supplier_query = "SELECT  x.supplier_name AS name, y.challan_no FROM prj_supplier x JOIN fin_inv_proc_supplier y ON x.id = y.suplr_id JOIN fin_inv_proc_meterial z ON y.id = z.inv_supplier_id WHERE y.suplr_id = '$ftch->invoice_name' AND y.id = '$ftch->invoice_no' ORDER BY x.id ";

									// santosh
									$supplier_query = "SELECT  x.supplier_name AS name, y.challan_no FROM prj_supplier x JOIN fin_inv_proc_supplier y ON x.id = y.suplr_id JOIN fin_inv_proc_meterial z ON y.id = z.inv_supplier_id WHERE y.suplr_id = '$ftch->invoice_name' AND y.id = '$ftch->invoice_no' ORDER BY x.id ";

									$result = mysqli_query($con, $supplier_query);

									if ($row = mysqli_fetch_assoc($result)) {
										$invoice_name = $row['name'];
										$invoice_no   = $row['challan_no'];
									}
								} elseif ($ftch->invoice_type == 2) {

									$vendor_query = "SELECT  x.vendor_name AS name, y.invno FROM prj_vendor x JOIN fin_voucher y ON x.id = y.vendornm JOIN fin_voucher_details z ON y.id = z.voucher_id WHERE y.vendornm = '$ftch->invoice_name' AND y.id = '$ftch->invoice_no' GROUP BY x.vendor_name, y.invno ORDER BY x.id DESC ";

									$result = mysqli_query($con, $vendor_query);

									if ($row = mysqli_fetch_assoc($result)) {
										$invoice_name = $row['name'];
										$invoice_no   = $row['invno'];
									}
								} elseif ($ftch->invoice_type == 3) {

									$transporter_query = "SELECT  x.transport_name AS name, y.invno FROM prj_transport x JOIN transport_entry y ON x.id = y.transporter JOIN transport_details z ON y.id = z.trans_inv_id WHERE y.transporter = '$ftch->invoice_name' AND y.id = '$ftch->invoice_no' ORDER BY x.id DESC ";

									$result = mysqli_query($con, $transporter_query);

									if ($row = mysqli_fetch_assoc($result)) {
										$invoice_name = $row['name'];
										$invoice_no   = $row['invno'];
									}
								}

								$amount = $ftch->amount;
								$totalLimit += $amount; ?>

								<tr>

									<td class="text-center">
										<?php echo $i++; ?>
									</td>

									<td>
										<div class="form-group" style="width: 100%;">
											<select
												name="inv_type[]"
												id="inv_type_<?php echo $i; ?>"
												class="form-control inv_type invoice_type_data select2 <?php echo !empty($ftch->invoice_type) ? 'select-readonly' : ''; ?>"
												readonly>
												<option value="">Select</option>
												<option value="1" <?php echo ($ftch->invoice_type == 1) ? 'selected' : ''; ?>> Supplier </option>
												<option value="2" <?php echo ($ftch->invoice_type == 2) ? 'selected' : ''; ?>> Vendor </option>
												<option value="3" <?php echo ($ftch->invoice_type == 3) ? 'selected' : ''; ?>> Transporter </option>
											</select>
										</div>
									</td>

									<td>
										<div class="form-group" style="width: 100%;">
											<select
												name="inv_name[]"
												id="inv_name_<?php echo $i; ?>"
												class="form-control inv_name invoice_name_data select2 <?php echo !empty($ftch->invoice_name) ? 'select-readonly' : ''; ?>"
												readonly>
												<option value="<?php echo htmlspecialchars($ftch->invoice_name); ?>" selected>
													<?php echo htmlspecialchars($invoice_name); ?>
												</option>
											</select>
										</div>
									</td>

									<td>
										<div class="form-group" style="width: 100%;">
											<select
												name="inv_no[]"
												id="inv_no_<?php echo $i; ?>"
												class="form-control inv_no invoice_no_data select2 <?php echo !empty($ftch->invoice_no) ? 'select-readonly' : ''; ?>"
												readonly>
												<option value="<?php echo htmlspecialchars($ftch->invoice_no); ?>" selected>
													<?php echo htmlspecialchars($invoice_no); ?>
												</option>
											</select>
										</div>
									</td>
									<?php
									if ($ftch->invoice_type == 1) {
										// Currency: empty means INR (only supplier rows use a real currency)
										$row_currency = strtoupper(trim((string) ($ftch->currency ?? '')));
										if ($row_currency === '') {
											$row_currency = 'INR';
										}

										// Exchange rate: saved value with 2 decimals, INR = 1.00
										$row_rate = '';
										if ($row_currency === 'INR') {
											$row_rate = '1.00';
										} elseif (isset($ftch->exchange_rate) && (float) $ftch->exchange_rate > 0) {
											$row_rate = number_format((float) $ftch->exchange_rate, 2, '.', '');
										} ?>
										<td>
											<div class="form-group" style="width: 100%;">
												<input type="text" class="form-control currency_data" value="<?php echo htmlspecialchars($row_currency); ?>" disabled>
												<input type="hidden" name="currency[]" value="<?php echo htmlspecialchars($row_currency); ?>">
											</div>
										</td>

										<td>
											<div class="form-group" style="width: 100%;">
												<input type="number" step="0.01" min="0.01" name="exchange_rate[]" class="form-control exchange_rate_data" autocomplete="off"
													value="<?php echo htmlspecialchars($row_rate); ?>"
													<?php echo ($row_currency === 'INR') ? 'readonly' : 'required'; ?>>
											</div>
										</td>
									<?php } ?>
									<td>
										<div class="form-group" style="width: 100%;">
											<div class="input-group">
												<span class="input-group-addon">
													<i class="fa fa-rupee"></i>
												</span>
												<input type="text" name="amount[]" class="form-control amount amount_data" autocomplete="off" value="<?php echo $ftch->amount; ?>" readonly>
											</div>
										</div>
									</td>

								</tr>

							<?php
							}
							?>

							<?php
						} else {
							$qry = mysqli_query($con, "SELECT * FROM fin_rxil_discounting_details WHERE discounting_id='$fetch->id'");

							$i = 1;
							$totalLimit = 0;

							while ($ftch = mysqli_fetch_object($qry)) {

								// santosh
								$invoice_type = $ftch->invoice_type;
								//end

								switch ($ftch->invoice_type) {
									case '1':
										$Type = "Supplier";
										break;

									case '2':
										$Type = "Vendor";
										break;

									case '3':
										$Type = "Transporter";
										break;

									default:
										$Type = "";
										break;
								}

								$invoice_name = "Not Found";
								$invoice_no   = "Not Found";

								if ($ftch->invoice_type == 1) {

									// Santosh comment it || y.id = '$ftch->invoice_no' || 04-11-2026
									// $supplier_query = "SELECT  x.supplier_name AS name, y.challan_no, SUM(z.totl) AS total_amount FROM prj_supplier x JOIN fin_inv_proc_supplier y ON x.id = y.suplr_id JOIN fin_inv_proc_meterial z ON y.id = z.inv_supplier_id WHERE y.suplr_id = '$ftch->invoice_name' AND y.id = '$ftch->invoice_no' ORDER BY x.id ";

									// santosh
									$supplier_query = "SELECT  x.supplier_name AS name, y.challan_no, SUM(z.totl) AS total_amount FROM prj_supplier x JOIN fin_inv_proc_supplier y ON x.id = y.suplr_id JOIN fin_inv_proc_meterial z ON y.id = z.inv_supplier_id WHERE y.suplr_id = '$ftch->invoice_name' AND y.challan_no = '$ftch->invoice_no' ORDER BY x.id ";

									$result = mysqli_query($con, $supplier_query);

									if ($row = mysqli_fetch_assoc($result)) {
										$invoice_name = $row['name'];
										$invoice_no   = $row['challan_no'];
									}
								} elseif ($ftch->invoice_type == 2) {

									$vendor_query = " SELECT x.vendor_name AS name, y.invno, SUM(z.totl) AS total_amount FROM prj_vendor x JOIN fin_voucher y ON x.id = y.vendornm JOIN fin_voucher_details z  ON y.id = z.voucher_id WHERE y.vendornm = '$ftch->invoice_name' AND y.id = '$ftch->invoice_no' GROUP BY x.vendor_name, y.invno ORDER BY x.id DESC ";

									$result = mysqli_query($con, $vendor_query);

									if ($row = mysqli_fetch_assoc($result)) {
										$invoice_name = $row['name'];
										$invoice_no   = $row['invno'];
									}
								} elseif ($ftch->invoice_type == 3) {

									$transporter_query = "SELECT  x.transport_name AS name, y.invno, SUM(z.totalamnt) AS total_amount FROM prj_transport x JOIN transport_entry y ON x.id = y.transporter JOIN transport_details z ON y.id = z.trans_inv_id WHERE y.transporter = '$ftch->invoice_name' AND y.id = '$ftch->invoice_no' ORDER BY x.id DESC ";

									$result = mysqli_query($con, $transporter_query);

									if ($row = mysqli_fetch_assoc($result)) {
										$invoice_name = $row['name'];
										$invoice_no   = $row['invno'];
									}
								}

								$amount = $ftch->amount;
								$totalLimit += $amount; ?>

								<tr>

									<td class="text-center">
										<?php echo $i++; ?>
									</td>

									<td>
										<div class="form-group" style="width: 100%;">
											<select
												name="inv_type[]"
												id="inv_type_<?php echo $i; ?>"
												class="form-control inv_type invoice_type_data select2 <?php echo !empty($ftch->invoice_type) ? 'select-readonly' : ''; ?>"
												readonly>
												<option value="">Select</option>

												<option value="1" <?php echo ($ftch->invoice_type == 1) ? 'selected' : ''; ?>> Supplier </option>
												<option value="2" <?php echo ($ftch->invoice_type == 2) ? 'selected' : ''; ?>> Vendor </option>
												<option value="3" <?php echo ($ftch->invoice_type == 3) ? 'selected' : ''; ?>> Transporter </option>
											</select>
										</div>
									</td>

									<td>
										<div class="form-group" style="width: 100%;">
											<select
												name="inv_name[]"
												id="inv_name_<?php echo $i; ?>"
												class="form-control inv_name invoice_name_data select2 <?php echo !empty($ftch->invoice_name) ? 'select-readonly' : ''; ?>"
												readonly>
												<option value="<?php echo htmlspecialchars($ftch->invoice_name); ?>" selected>
													<?php echo htmlspecialchars($invoice_name); ?>
												</option>
											</select>
										</div>
									</td>

									<td>
										<div class="form-group" style="width: 100%;">
											<select
												name="inv_no[]"
												id="inv_no_<?php echo $i; ?>"
												class="form-control inv_no invoice_no_data select2 <?php echo !empty($ftch->invoice_no) ? 'select-readonly' : ''; ?>"
												readonly>
												<option value="<?php echo htmlspecialchars($ftch->invoice_no); ?>" selected>
													<?php echo htmlspecialchars($invoice_no); ?>
												</option>
											</select>
										</div>
									</td>

									<?php
									if ($ftch->invoice_type == 1) {
										// Currency: empty means INR (only supplier rows use a real currency)
										$row_currency = strtoupper(trim((string) ($ftch->currency ?? '')));
										if ($row_currency === '') {
											$row_currency = 'INR';
										}

										// Exchange rate: saved value with 2 decimals, INR = 1.00
										$row_rate = '';
										if ($row_currency === 'INR') {
											$row_rate = '1.00';
										} elseif (isset($ftch->exchange_rate) && (float) $ftch->exchange_rate > 0) {
											$row_rate = number_format((float) $ftch->exchange_rate, 2, '.', '');
										} ?>
										<td>
											<div class="form-group" style="width: 100%;">
												<input type="text" class="form-control currency_data" value="<?php echo htmlspecialchars($row_currency); ?>" disabled>
												<input type="hidden" name="currency[]" value="<?php echo htmlspecialchars($row_currency); ?>">
											</div>
										</td>

										<td>
											<div class="form-group" style="width: 100%;">
												<input type="number" step="0.01" min="0.01" name="exchange_rate[]" class="form-control exchange_rate_data" autocomplete="off"
													value="<?php echo htmlspecialchars($row_rate); ?>"
													<?php echo ($row_currency === 'INR') ? 'readonly' : 'required'; ?>>
											</div>
										</td>
									<?php } ?>

									<td>
										<div class="form-group" style="width: 100%;">
											<div class="input-group">
												<span class="input-group-addon">
													<i class="fa fa-rupee"></i>
												</span>
												<input type="text" name="amount[]" class="form-control amount amount_data" autocomplete="off" value="<?php echo $ftch->amount; ?>" readonly>
											</div>
										</div>
									</td>

								</tr>

						<?php
							}
						}
						?>

						<tbody>
							<?php
							if (!isset($_GET['peid'])) {
							?>
								<tr>
									<?php if ($invoice_type == 1) { ?>
										<td colspan="3"></td>
									<?php } ?>
									<td align="center" colspan="2">
										<label for="ltr_ctg_nm">Other :</label>
									</td>
									<td style="color:blue; text-align:center;">
										<select class="form-control select2" name="other_reason" id="other_reason" onchange="updateHiddenFields()">
											<option value="">Select</option>
											<?php
											$subtype_list = mysqli_query($con, "SELECT DISTINCT id, subtypenm FROM fin_grouping_subtype WHERE lnkwith='Indivisual' ORDER BY subtypenm ASC");

											while ($subtype = mysqli_fetch_object($subtype_list)) {
												echo "<option value='{$subtype->id}' data-name='{$subtype->subtypenm}'>{$subtype->subtypenm}</option>";
											}
											?>
										</select>
										<input type="hidden" name="other_reason_id" id="other_reason_id">
										<input type="hidden" name="other_reason_name" id="other_reason_name">
									</td>
									<?php if ($invoice_type != 1) { ?>
										<td></td>
									<?php } ?>
									<td style="color:blue;" align="center">
										<div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" name="other_ch" id="other_ch" class="form-control" onKeyPress="return validateNumber(event)" placeholder="amount"></div>
									</td>
								</tr>
							<?php
							}
							?>
							<tr>
								<?php if ($invoice_type == 1) { ?>
									<td colspan="2"></td>
								<?php } ?>
								<th colspan='4' class='fw-bolder text-right'>Total Requested amount</th>
								<th>
									<div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input class="form-control" type="text" name="total_amount" id="all_total" onkeyup="getTotal()" value="<?php echo $totalamount; ?>" readonly></div>
								</th>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
<?php
} else if (isset($_GET['orgnm'])) {
	$orgnm = $_GET['orgnm'];
?>
	<div class="row" style="margin-top: 20px;">
		<center>
			<h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Bill Discounting Payment Details</h4>
		</center>
		<div class="col-lg-12">
			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
				<div class="form-group">
					<label for="podate">Financer</label>
					<select class="form-control" name="financer" id="cr_financer">
						<option class="w3-opacity" value="">Select Financer</option>
						<?php
						$financer_list = mysqli_query($con, "SELECT DISTINCT id,companynm FROM prj_creditor WHERE group_subtype=141 ORDER BY `companynm` ASC");
						while ($financer = mysqli_fetch_object($financer_list)) {
							echo "<option value='{$financer->id}'>{$financer->companynm}</option>";
						}
						?>
					</select>
				</div>
			</div>
			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
				<div class="form-group">
					<label for="podate">Project</label>
					<select class="form-control select2" name="project" id="cr_proj">
						<option class="w3-opacity" value="">Select Project</option>
						<?php
						// $prj_list = mysqli_query($con, "SELECT DISTINCT id,pname FROM prj_project WHERE ptype_org=$orgnm ORDER BY `pname` ASC");
						$prj_list = mysqli_query($con, "SELECT DISTINCT id,pname FROM prj_project WHERE status='1' AND (ptype_org='$orgnm' OR ptype='Corporate') ORDER BY pname ASC");

						while ($project_nm = mysqli_fetch_object($prj_list)) {
							echo "<option value='{$project_nm->id}'>{$project_nm->pname}</option>";
						}
						?>
					</select>
				</div>
			</div>
			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
				<div class="form-group">
					<label for="podate">Sub Project</label>
					<select name="subprj" id="cr_subprj" class="form-control-select_subprj select2">
						<option value=""></option>
					</select>
				</div>
			</div>
			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
				<div class="form-group">
					<label for="message">Message</label>
					<textarea name="description" id="cr_description" class="form-control w-100" rows="2"></textarea>
				</div>
			</div>
			<div class="col-lg-12"></div>
		</div>
	</div>
<?php
}
?>
<script type="text/javascript">
	// santosh: total with exchange rate (invoice type 1 only)
	$(document).on('input keyup', '.exchange_rate_data', calcAllTotal);
	$(document).on('keyup input', '#other_ch', calcAllTotal);

	function calcAllTotal() {
		var total = 0;

		$('input[name="amount[]"]').each(function() {
			var row = $(this).closest('tr');
			var amount = parseFloat($(this).val()) || 0;

			if (row.find('.inv_type').val() == '1') {
				var rate = parseFloat(row.find('.exchange_rate_data').val());
				if (rate > 0) {
					amount = amount * rate;
				}
			}
			total += amount;
		});

		total += parseFloat($('#other_ch').val()) || 0;
		$('#all_total').val(total.toFixed(2));
	}

	// santosh: validate exchange rate on the field itself
	$(document).on('input blur', '.exchange_rate_data', function(e) {
		var input = $(this);
		var row = input.closest('tr');

		input.next('.rate_error').remove().end().css('border', '1px solid #ccc');

		if (row.find('.inv_type').val() != '1' ||
			($.trim(row.find('.currency_data').val()).toUpperCase() || 'INR') === 'INR') return;

		var rate = $.trim(input.val());

		if (e.type === 'input') {
			if (/^\d*\.\d{3,}$/.test(rate))
				input.val(rate.replace(/^(\d*\.\d{2}).*$/, '$1'));
			return;
		}

		var msg = (!rate || !(parseFloat(rate) > 0) || !/^\d+(\.\d{1,2})?$/.test(rate)) ?
			'Please enter a valid Exchange Rate.' :
			'';

		if (msg) {
			input.css('border', '1px solid red')
				.after('<small class="rate_error" style="color:red;display:block;">' + msg + '</small>');
		}
	});


	$(document).ready(function() {
		$('#cr_financer').select2({
			sortField: 'text',
			placeholder: '---Select Financer Name---',
			allowEmptyOption: false,
		});
		$('#cr_proj').select2({
			sortField: 'text',
			placeholder: '---Select Project Name---',
			allowEmptyOption: false,
		});
		$('#cr_subprj').select2({
			sortField: 'text',
		});
		$('#other_reason').select2({
			sortField: 'text',
		});
	});

	function validateNumber(event) {
		var key = window.event ? event.keyCode : event.which;
		if (event.keyCode === 8 || event.keyCode === 46) {
			return true;
		} else if (key < 48 || key > 57) {
			return false;
		} else {
			return true;
		}
	};

	//get sub project 
	$(document).ready(function() {
		$("#cr_proj").change(function() {
			getSubproject();
		});
	});

	function getSubproject() {
		var pname = $("#cr_proj").val().trim();

		if (pname !== "") {
			$.ajax({
				url: "billdiscount_pay_assign/get_data.php",
				type: "POST",
				data: {
					prj: pname
				},
				success: function(data) {
					$("#cr_subprj").html($.trim(data));
				},
				error: function(xhr, status, error) {
					console.error("AJAX Error:", status, error);
				}
			});
		}
	}

	//to calculate total requested amount
	function getTotal() {
		var inputs = document.getElementsByName('amount[]');
		var other_charge = document.getElementById('other_ch').value || 0;
		var total = 0;

		for (var i = 0; i < inputs.length; i++) {
			total += parseFloat(inputs[i].value) || 0;
		}
		total += parseFloat(other_charge) || 0;

		document.getElementById('all_total').value = total.toFixed(2);
	}
	document.getElementById('other_ch').addEventListener('input', getTotal);

	//getting both id and name of the other charge field
	function updateHiddenFields() {
		let select = document.getElementById("other_reason");
		let selectedOption = select.options[select.selectedIndex];

		document.getElementById("other_reason_id").value = selectedOption.value;
		document.getElementById("other_reason_name").value = selectedOption.getAttribute("data-name");
	}
</script>