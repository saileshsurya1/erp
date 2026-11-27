<?php include("../../../config.php"); ?>
<?php
// Ensure the required variable is set
if (!isset($_GET['py_req_id'])) {
	echo "<p style='color: red;'>Error: Payment Request ID is missing.</p>";
	exit;
}
if (!isset($_GET['request_num'])) {
	echo "<p style='color: red;'>Error: Payment Request number is missing.</p>";
	exit;
} else {
	$request_no = $_GET['request_num'];
	// echo $request_no;
}
?>
<?php
$pr_id = $_GET['py_req_id'];
$loascqr = mysqli_query($con, "SELECT * FROM fin_loan_master where id = '$pr_id'");
$fthloas = mysqli_fetch_object($loascqr);
$sql1 = "SELECT * FROM fin_loan_emi_details WHERE flmreffno='$fthloas->reffno'";
$fetchemidetails = mysqli_query($con, $sql1);
$arrEMIDatas = mysqli_fetch_object($fetchemidetails);

$tenure = $arrEMIDatas->tenure;
$intrstrate = $arrEMIDatas->intrst_rate;
$emi_no = $arrEMIDatas->noofemi;
$emiamount = $arrEMIDatas->emi_amount;
?>
<style>
	tr.emi-row.partial-row {
    background-color: #fff3cd !important;
}
</style>
<div class="row" style="margin-top: 20px;">
	<center>
		<h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Loan Assignment</h4>
	</center>
	<div class="col-lg-12">
		<div class="col-lg-3">
			<div class="form-group">
				<label for="orga_name">Organization Name</label>
				<select class="form-control" name="loan_organization" id="loan_organization" readonly>
					<?php
					$sql1 = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE id='$fthloas->orgid'");
					$fthorg = mysqli_fetch_object($sql1);
					echo "<option value='" . $fthorg->id . "'>" . $fthorg->organisation . "</option>";
					?>
				</select>
			</div>
		</div>
		<!-- Santosh | 01-09-2026 -->
		<div class="col-lg-3">
			<div class="form-group">
				<label for="loan_prj">Project Name</label>
				<select class="form-control" name="loan_prj" id="loan_prj" readonly>
					<?php
					if (!empty($fthloas->prj_id)) {
						$sql1 = mysqli_query($con, "SELECT id, pname FROM prj_project WHERE id='$fthloas->prj_id'");

						if ($fthprj = mysqli_fetch_object($sql1)) {
							echo "<option value='{$fthprj->id}' selected>{$fthprj->pname}</option>";
						} else {
							echo "<option value=''>Not Available</option>";
						}
					} else {
						echo "<option value=''>Not Available</option>";
					}
					?>
				</select>
			</div>
		</div>
		<div class="col-lg-3">
			<div class="form-group">
				<label for="loan_subprj">Sub Project Name</label>
				<select class="form-control" name="loan_subprj" id="loan_subprj" readonly>
					<?php
					if (!empty($fthloas->subprj_id)) {
						$sql1 = mysqli_query($con, "SELECT id, spname FROM prj_subproject WHERE id='$fthloas->subprj_id'");

						if ($fthsubprj = mysqli_fetch_object($sql1)) {
							echo "<option value='{$fthsubprj->id}' selected>{$fthsubprj->spname}</option>";
						} else {
							echo "<option value=''>Not Available</option>";
						}
					} else {
						echo "<option value=''>Not Available</option>";
					}
					?>
				</select>
			</div>
		</div>
		<!-- End | Santosh -->
		<div class="col-lg-3">
			<div class="form-group">
				<label for="accno">Acc No.</label>
				<input type="text" class="form-control" name="account_no" id="account_no" value="<?php echo $fthloas->loan_accntno ?>" readonly>
			</div>
		</div>
		<div class="col-lg-3">
			<div class="form-group">
				<label for="instname">Loan Ref No.</label>
				<input type="text" class="form-control" name="refno" id="refno" value="<?php echo $fthloas->reffno ?>" readonly>
			</div>
		</div>
		<div class="col-lg-3">
			<div class="form-group">
				<label for="instname">Institution Name</label>
				<?php
				$sql =  mysqli_query($con, "SELECT nbfcname FROM fin_nbfc WHERE status='1' AND id='$fthloas->nbfcname'");
				$result = mysqli_fetch_object($sql);
				?>
				<input type="text" class="form-control" name="nbfcname" id="nbfcname" value="<?php echo $result->nbfcname ?>" readonly>
			</div>
		</div>
		<div class="col-lg-3">
			<div class="form-group">
				<label for="interest">Interest in %</label>
				<input type="text" class="form-control" name="interest" id="interest" value="<?php echo $intrstrate; ?>" readonly>
			</div>
		</div>
		<div class="col-lg-3">
			<div class="form-group">
				<label for="tenaure">Tenure (in years)</label>
				<input type="text" class="form-control" name="interest" id="interest" value="<?php echo $tenure; ?>" readonly>
			</div>
		</div>
		<div class="col-lg-3">
			<div class="form-group">
				<label for="emi_no">No. of EMI</label>
				<input type="text" class="form-control" name="interest" id="interest" value="<?php echo $emi_no; ?>" readonly>
			</div>
		</div>
	</div>
	<div class="col-lg-12" id="tblemi" style="margin-top: 10px;">
		<?php
		$loanamnt = $fthloas->loanamnt;
		$cnt = mysqli_num_rows($loascqr);
		if ($cnt > 0) {
			$sl = 1;

		?>
		<input type="hidden" name="loan_amount" id="loan_amount" value="<?= $loanamnt; ?>">
			<table class="table table-bordered table-condensed table-striped">
				<thead>
					<tr style="background-color:#00CC99; color:#FFF">
						<td class="text-center" colspan="10"> EMI Table </td>
					</tr>
					<tr>
						<th class="text-center">Sl No</th>
						<th class="text-center">Mode Of Payment</th>
						<th class="text-center">EMI Date</th>
						<th class="text-center">EMI Interest</th>
						<th class="text-center">EMI Principal</th>
						<th class="text-center">EMI Pending Amount</th>
						<th class="text-center">EMI Total Amount</th>
						<th class="text-center">Outstanding</th>
						<th class="text-center">Status</th>
						<th class="text-center"></th>
					</tr>
				</thead>
				<tbody>
					<tr style="display:none">
						<td colspan="5"></td>
						<td class="text-right"> <?php echo $loanamnt; ?> </td>
						<td colspan="2"></td>
					</tr>
					<?php
					$emi_ref  = mysqli_real_escape_string($con, $fthloas->reffno);
					$emiqry   = mysqli_query($con, "SELECT * FROM `fin_loan_emi_entry_details` WHERE `flmreffno`='$emi_ref' ORDER BY `emi_date` ASC, `id` ASC");
					$emi_rows = mysqli_num_rows($emiqry);

					if ($emi_rows == 0) {
						echo '<tr><td colspan="9" class="text-center" style="color:red;">No EMI details found for this loan.</td></tr>';
					}

					// "Outstanding" is the only value that is not stored in the table: loan amount minus the principal paid up to that EMI.
					$outstanding_run = (float)$loanamnt;
					$i = 0;
					while ($emirow = mysqli_fetch_object($emiqry)) {
						$i++;
						$LoanDate       = $emirow->emi_date;          // EMI Date
						$mnthlyintrst   = $emirow->interstamount;     // Interest   (as stored)
						$prncplamnt     = $emirow->principlamount;    // Principal  (as stored)
						$totalprnclamt  = $emirow->emi_amount;        // Total      (as stored)
						$emiamount_row  = $emirow->emi_amount;        // EMI amount (as stored)

						$prev_outstanding = $outstanding_run;         // outstanding before this EMI
						$outstanding_run  = round($outstanding_run - (float)$prncplamnt, 2);
						$outstandingamt   = sprintf('%.2f', $outstanding_run);
						
						$paidqry = mysqli_query($con, "
                                SELECT COALESCE(SUM(emi_interest),0) AS paid_interest,
                                       COALESCE(SUM(emi_principal),0) AS paid_principal
                                FROM fin_payment_entry_term_loan
                                WHERE loan_id='$emi_ref' AND emi_dt='$LoanDate' AND paid_status='1'
                            ");
						if (!$paidqry) { die("EMI payment lookup failed: " . mysqli_error($con)); }
                            $paidrow = mysqli_fetch_object($paidqry);
                            $paidInterest = round((float)$paidrow->paid_interest, 2);
                            $paidPrincipal = round((float)$paidrow->paid_principal, 2);
                            $remainingInterest = max(0, round((float)$mnthlyintrst - $paidInterest, 2));
                            $remainingPrincipal = max(0, round((float)$prncplamnt - $paidPrincipal, 2));
                            $pendingAmount = round($remainingInterest + $remainingPrincipal, 2);

							$partialOutstanding = round($prev_outstanding - $paidPrincipal, 2);
                            if ($remainingInterest == 0 && $remainingPrincipal == 0) {
                                $paidstatus = "Paid";
								$dynamic_status = "<span style='font-weight:bold;color:green'>$paidstatus</span>";
                                $chkst = "disabled";
                            } elseif ($paidInterest > 0 || $paidPrincipal > 0) {
                                $paidstatus = "Partial";
								$dynamic_status = "<span style='font-weight:bold;color:orange'>$paidstatus</span>";
                                $chkst = "";
                            } else {
                                $paidstatus = "Unpaid";
								$dynamic_status = "<span style='font-weight:bold;color:red'>$paidstatus</span>";
                                $chkst = "";
                            }
                            $isPartial = ($paidstatus === 'Partial');
							$displayOutstanding = $isPartial ? $partialOutstanding : $outstandingamt;
					?>
						<tr class="emi-row <?php echo ($paidstatus == 'Partial') ? 'partial-row' : ''; ?>" data-slno="<?php echo $i; ?>" data-prev="<?php echo sprintf('%.2f', $prev_outstanding); ?>" data-paid-principal="<?php echo number_format($paidPrincipal, 2, '.', ''); ?>">
							<td class="text-center"> <?php echo $i; ?> </td>
							<td class="text-center" style="white-space:nowrap;">
								<label style="font-weight:normal; margin:0 8px 0 0;">
									<input type="radio" class="emi-mode" name="emi_mode[<?php echo $i; ?>]" value="complete" <?php echo ($paidstatus === 'Unpaid') ? 'checked' : ''; ?> <?php echo ($paidstatus !== 'Unpaid') ? 'disabled' : ''; ?>> Complete
								</label>
								<label style="font-weight:normal; margin:0;">
									<input type="radio" class="emi-mode" name="emi_mode[<?php echo $i; ?>]" value="partial" <?php echo ($paidstatus === 'Partial') ? 'checked' : ''; ?> <?php echo ($paidstatus === 'Paid') ? 'disabled' : ''; ?>> Partial
								</label>
							</td>
							<!--EMI Date Block-->
							<td class="text-center">
								<?php echo $LoanDate;	?>
							</td>
							<!--Interest Block-->
							<td class="text-center">
								<input type="checkbox" class="emi-part emi-part-int" data-remaining="<?php echo number_format($remainingInterest, 2, '.', ''); ?>" <?php echo ($remainingInterest <= 0) ? 'disabled' : ''; ?> style="<?php echo $isPartial ? '' : 'display:none;'; ?>">
								<span class="emi-int"><?php echo $mnthlyintrst;	?></span>
							</td>
							<!--Principal Block-->
							<td class="text-center">
								<input type="checkbox" class="emi-part emi-part-prn" data-remaining="<?php echo number_format($remainingPrincipal, 2, '.', ''); ?>" <?php echo ($remainingPrincipal <= 0) ? 'disabled' : ''; ?> style="<?php echo $isPartial ? '' : 'display:none;'; ?>">
								<span class="emi-prn"><?php echo $prncplamnt; ?></span>
							</td>
							<!-- Pending Amount Block -->
							<td class="text-center">
								<span class="emi-pending">0.00</span>
							</td>
							<!--Total Block-->
							<td class="text-center">
								<span class="emi-total"><?php echo $totalprnclamt; ?></span>
							</td>
							<!--Outstanding Block-->
							<td class="text-center">
								<span class="emi-out"><?php echo $displayOutstanding; ?></span>
							</td>
							<td class="text-center">
								<?php echo $dynamic_status; ?>
							</td>
							<td>
								<input type='checkbox' name='chkemi[]' id='chkemi' <?php echo $chkst; ?> data-status="<?php echo $paidstatus; ?>" value="<?php echo $fthloas->reffno; ?>/<?php echo $LoanDate; ?>/<?php echo $emiamount_row; ?>/<?php echo $mnthlyintrst; ?>/<?php echo $prncplamnt; ?>/<?php echo $totalprnclamt; ?>/<?php echo $displayOutstanding; ?>">
							</td>
							
						</tr>
					<?php
					} ?>
				</tbody>
			</table>
		<?php	}	 ?>
		<table class="table table-bordered table-condensed">
			<tfoot>
				<tr>
					<input type="hidden" class="form-control" name="chkamt" id="chkamt" value="">
					<input type="hidden" class="form-control" name="demo" id="demo" value="">
					<td style="color:blue;" align="center" colspan="1">
						<label for="ltr_ctg_nm">Other :</label>
					</td>
					<td style="color:blue;" colspan="3">
						<select class="form-control" name="other_crg_emi" id="othres">
							<option value="">-- Select --</option>
							<?php
							$getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith`!=''");

							while ($fthhd = mysqli_fetch_object($getheadqr)) {
								echo "<option value='" . $fthhd->id . "'>" . $fthhd->subtypenm . "</option>";
							}
							?>
						</select>
					</td>

					<td style="color:blue;">
						<select class="form-control" name="other_chrg_adjst" id="othresAdjs">
							<option value="">-- Select Adjustment Other Amount --</option>
							<option value="adtn"> Addition </option>
							<option value="minus"> Minus </option>
							?>
						</select>
					</td>
					<td style="color:blue;" align="center">
						<input type="text" class="form-control persum" name="other_amt_emi" id="oth_amount" value="" placeholder="Charges">
					</td>
				</tr>
				<tr>
					<td style="color:blue;" align="center" colspan="1">
						<label for="ltr_ctg_nm">Total :</label>
					</td>
					<td style="color:blue;" align="center">
						<input type="text" class="form-control persum" name="total_amt" id="total_amt_emi" value="" placeholder="Total">
					</td>
				</tr>
			</tfoot>
		</table>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function() {
		$('#othres').select2();
		// Disable the 'Other Amount' field initially
		$('#oth_amount').prop('disabled', true);
		$('#othresAdjs').prop('disabled', true);
		// Enable 'Other Amount' field when a valid option is selected
		$('#othres').on('change', function() {
			if ($(this).val() === '') {
				$('#oth_amount').prop('disabled', true).val('');
				$('#othresAdjs').prop('disabled', true).val('');
				$("#oth_amount").val(0);
			} else {
				$('#oth_amount').prop('disabled', false);
				$('#othresAdjs').prop('disabled', false);
			}
		});
	});

	function emiNum(v) {
		var n = parseFloat(v);
		return isNaN(n) ? 0 : n;
	}

	function emiRound(n) {
		return Math.round(n * 100) / 100;
	}

	$('tr.emi-row').each(function() {
		var $tr = $(this);
		var $chk = $tr.find('input[name="chkemi[]"]');
		$chk.attr('data-orig', $chk.val());
		$tr.attr('data-orig-total', $tr.find('.emi-total').text());
		$tr.attr('data-orig-out', $tr.find('.emi-out').text());

		if ($chk.attr('data-status') === 'Partial') {
            emiRowCalc($tr);
        }
		// paid EMI : mode radios disabled, same as its tick box
		if ($chk.prop('disabled')) {
			$tr.find('.emi-mode').prop('disabled', true);
		}
		syncPartChoices($tr);
	});

	function syncPartChoices($tr) {
		var isPartial = $tr.find('.emi-mode:checked').val() === 'partial';
		$tr.find('.emi-part').each(function () {
			$(this).closest('.part-option').toggle(isPartial);
		});
		$tr.toggleClass('partial-row', $tr.find('input[name="chkemi[]"]').attr('data-status') === 'Partial');
	}

	
	
	function emiRowCalc($tr) {
        var $chk = $tr.find('input[name="chkemi[]"]');
        var partial = $tr.find('.emi-mode:checked').val() === 'partial';
        var intrRemaining = emiNum($tr.find('.emi-part-int').attr('data-remaining'));
        var prnRemaining = emiNum($tr.find('.emi-part-prn').attr('data-remaining'));

        if (!partial) {
            $tr.find('.emi-total').text($tr.attr('data-orig-total'));
            $tr.find('.emi-out').text($tr.attr('data-orig-out'));
            $tr.find('.emi-pending').text('0.00');
            $chk.val($chk.attr('data-orig'));
			syncPartChoices($tr);
            return;
        }

        var paidInt = $tr.find('.emi-part-int').is(':checked') ? intrRemaining : 0;
        var paidPrn = $tr.find('.emi-part-prn').is(':checked') ? prnRemaining : 0;
        var total = emiRound(paidInt + paidPrn);
        var prev = emiNum($tr.attr('data-prev'));
        var alreadyPaidPrincipal = emiNum($tr.attr('data-paid-principal'));

        // Deduct principal already saved in the database and newly selected principal.
        // If Principal is unchecked, paidPrn is zero, so no new principal is deducted.
        var outstanding = emiRound(prev - alreadyPaidPrincipal - paidPrn);
        var pending = emiRound((intrRemaining - paidInt) + (prnRemaining - paidPrn));
        $tr.find('.emi-total').text(total.toFixed(2));
        $tr.find('.emi-out').text(outstanding.toFixed(2));
        $tr.find('.emi-pending').text(pending.toFixed(2));
        var parts = $chk.attr('data-orig').split('/');
        $chk.val(parts[0] + '/' + parts[1] + '/' + total.toFixed(2) + '/' +
            paidInt.toFixed(2) + '/' + paidPrn.toFixed(2) + '/' +
            total.toFixed(2) + '/' + outstanding.toFixed(2));
		syncPartChoices($tr);
    }


	// Mode radio : Complete / Partial
	$('tr.emi-row .emi-mode').change(function() {
		var $tr = $(this).closest('tr');
		var partial = $(this).val() === 'partial';
		// interest / principal tick boxes are visible only in Partial mode
		 $tr.find('.emi-part:not(:disabled)').prop('checked', false);
        $tr.find('.emi-part').toggle(partial);
		syncPartChoices($tr);
		emiRowCalc($tr);
		emiCalcTotal(); 
	});

	// Partial : Interest / Principal tick box
	$('tr.emi-row .emi-part').change(function() {
		emiRowCalc($(this).closest('tr'));
		emiCalcTotal();
	});

	 $(document).on('change', 'input[name="chkemi[]"]', function () {
		var $tr = $(this).closest('tr');

		// When Partial mode is selected, Interest and/or Principal must be selected
		// before this EMI can be included in the assignment.
		if (this.checked && $tr.find('.emi-mode:checked').val() === 'partial' &&
			$tr.find('.emi-part-int:checked, .emi-part-prn:checked').length === 0) {
			this.checked = false;
			alert('EMI No. ' + $tr.data('slno') + ' is in Partial mode. Please select Interest / Principal before selecting this EMI.');
			emiCalcTotal();
			return;
		}

		var $all = $('input[name="chkemi[]"]:not(:disabled)');
		var idx = $all.index(this);
		if (this.checked) {
			var $missing = $all.slice(0, idx).filter(function () { return !this.checked; });
			if ($missing.length) {
				this.checked = false;
				alert('Please select the EMIs in sequence. EMI No. ' + $missing.first().closest('tr').data('slno') + ' must be selected first.');
			}
		} else {
			var $later = $all.slice(idx + 1).filter(':checked');
			if ($later.length) {
				this.checked = true;
				alert('Please un-select the later EMIs first (EMI No. ' + $later.last().closest('tr').data('slno') + ').');
			}
		}
		emiCalcTotal();
	});

	function emiValidateSelection() {
		var ok = true;
		$('input[name="chkemi[]"]:checked').each(function() {
			var $tr = $(this).closest('tr');
			if ($tr.find('.emi-mode:checked').val() === 'partial' && !$tr.find('.emi-part:checked').length) {
				alert('EMI No. ' + $tr.data('slno') + ' is Partial. Please tick Interest and/or Principal.');
				ok = false;
				return false;
			}
		});
		return ok;
	}

	function emiCalcTotal() {
		var emiTotal = 0;

		// Only selected EMI rows count
		$('input[name="chkemi[]"]:checked').each(function() {
			var parts = $(this).val().split('/');

			// Third value: EMI amount / partial paid total
			emiTotal += emiNum(parts[2]);
		});

		$('#chkamt').val(emiTotal.toFixed(2));

		var otherAmount = emiNum($('#oth_amount').val());
		var adjustment = $('#othresAdjs').val();

		// Apply Addition or Minus
		var finalAmount = emiTotal;

		if ($('#othres').val() !== '' && otherAmount > 0) {
			if (adjustment === 'adtn') {
				finalAmount += otherAmount;
			} else if (adjustment === 'minus') {
				finalAmount -= otherAmount;
			}
		}

		$('#total_amt_emi').val(finalAmount.toFixed(2));
	}

	// Recalculate when EMI selection changes
	$(document).on('change', 'input[name="chkemi[]"]', function() {
		emiCalcTotal();
	});

	// Recalculate when Addition / Minus changes
	$('#othresAdjs').on('change', function() {
		emiCalcTotal();
	});

	// Recalculate when amount is typed, pasted, or changed
	$('#oth_amount').on('input change keyup', function() {
		$('#demo').val($(this).val());
		emiCalcTotal();
	});

	// Recalculate when Other charge head changes
	$('#othres').on('change', function() {
		if ($(this).val() === '') {
			$('#oth_amount').val('').prop('disabled', true);
			$('#othresAdjs').val('').prop('disabled', true);
			$('#demo').val('');
		} else {
			$('#oth_amount').prop('disabled', false);
			$('#othresAdjs').prop('disabled', false);
		}

		emiCalcTotal();
	});

	// Initial calculation
	emiCalcTotal();
</script>