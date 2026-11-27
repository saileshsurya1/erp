<?php require_once('../../../auth.php'); // this file is used to add fd details
?>
<?php require_once('../../../config.php'); ?>
<?php

if (isset($_REQUEST['docid']) && isset($_REQUEST['sectype']) && isset($_REQUEST['rowid']) && isset($_REQUEST['organisation'])) {
	$docid = $_REQUEST['docid'];
	$secrytpe = $_REQUEST['sectype'];
	$id = $_REQUEST['rowid'];
	$organisation = $_REQUEST['organisation'];
	if ($secrytpe == 'FD') {
		$tdatel = date('Y-m-d');
		$table = 'fin_fddtls';
		$sqs = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `fdexpr_date` > '$tdatel'  AND `status`='1' AND `orgnist`='$organisation' AND `remaingfd_amt` > 0 ORDER BY `id` DESC") or die(mysqli_error($con));
	} else if ($secrytpe == 'BG') {
		$table = 'fin_bgdtls';
		$tdatel = date('Y-m-d');
		$sqs = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `bgexpr_dt` > '$tdatel' AND `status`='1' AND `orgnstion`='$organisation' ORDER BY `id` DESC") or die(mysqli_error($con));
	} else if ($secrytpe == 'DD') {
		$table = 'fin_ddtls';
		$tdatel = date('Y-m-d');
		$sqs = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE '$tdatel' < `ddexpr_date` AND `status`='1'  AND `orgns_dd`='$organisation' ORDER BY `id` DESC");
	} else if ($secrytpe == 'EMD') {
		$table = 'fin_emddtls';
		$sqs = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE  `status`='1' AND `orgnstion`='$organisation' ORDER BY `id` DESC");
	} else if ($secrytpe == 'CPBG') {
		$table = 'fin_cpbgdtls';
		$sqs = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE  `status`='1'  AND `orgnstion`='$organisation' ORDER BY `id` DESC");
	} else if ($secrytpe == 'SPBG') {
		$tdatel = date('Y-m-d');
		$sqs = mysqli_query($con, "SELECT * FROM `fin_spbgdtls` WHERE  `status`='1' AND `orgnstion`='$organisation' ORDER BY `id` DESC");
	}
?>
	<td>
		<div class="loadsub1">
			<select name="doc_no[]" id="doc_no" class="form-control" required onchange="docnochange(this.value,'<?php echo $secrytpe; ?>','<?php echo $id; ?>','<?php echo $organisation; ?>')">
				<option value="">---Select---</option>
				<?php while ($details = mysqli_fetch_array($sqs)) {
					if ($secrytpe == 'FD') {
						$id = $details['id'];
						$name = $details['fd_no'];
					} else if ($secrytpe == 'BG') {
						$id = $details['id'];
						$name = $details['bgdoc_no'];
					} else if ($secrytpe == 'DD') {
						$id = $details['id'];
						$name = $details['dd_no'];
					} else if ($secrytpe == 'EMD') {
						$id = $details['id'];
						$name = 'EMD' . $id;
					} else if ($secrytpe == 'CPBG') {
						$id = $details['id'];
						$name = 'CPBG' . $id;
					}
				?>
					<option value="<?php echo $details['id']; ?>" <?php if ($id == $docid) {
																		echo "selected";
																	} ?>><?php echo $name; ?></option>
				<?php } ?>
			</select>
		</div>
	</td>
	<?php
	$sqss = mysqli_query($con, "select * from " . $table . " where id = " . $docid) or die(mysqli_error($con));
	while ($detailss = mysqli_fetch_array($sqss)) {
		if ($secrytpe == 'FD') {
			$amount = $detailss['fd_amt'];
			$remaingamount = $detailss['remaingfd_amt'];
			$fdexpr_date = $detailss['fdexpr_date'];
			$bankname = $detailss['fd_banknm'];
			$bankifsc = $detailss['bank_ifsc'];
			$attach = $detailss['fd_attch'];
		} else if ($secrytpe == 'BG') {
			$amount = $detailss['bg_amnt'];
			$remaingamount = $detailss['bg_amnt'];
			$fdexpr_date = $detailss['bgexpr_dt'];
			$bankname = $detailss['bg_bnknm'];
			$bankifsc = '';
			$attach = $detailss['bg_attch'];
		} else if ($secrytpe == 'DD') {
			$sqs1 = mysqli_query($con, "SELECT * FROM `fin_dd_useddetail` WHERE `status`='0' ORDER BY `id` DESC");
			$details1 = mysqli_fetch_array($sqs1);
			$amount = $detailss['dd_amt'];
			$remaingamount = $details1['remaing_fdamt'];
			$fdexpr_date = $detailss['ddexpr_date'];
			$bankname = $detailss['dd_banknm'];
			$bankifsc = $detailss['dd_bnkifsc'];
			$attach = $detailss['dd_attch'];
		} else if ($secrytpe == 'EMD') {
			$amount = $detailss['emd_amnt'];
			$remaingamount = $detailss['emd_amnt'];
			$fdexpr_date = '';
			$bankname = '';
			$bankifsc = '';
			$attach = '';
		} else if ($secrytpe == 'CPBG') {
			$amount = $detailss['cpbg_amnt'];
			$remaingamount = $detailss['cpbg_amnt'];
			$fdexpr_date = '';
			$bankname = '';
			$bankifsc = '';
			$attach = '';
		}
	?>
		<td>
			<div>
				<input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" required value="<?php echo $amount; ?>">
			</div>
		</td>
		<td>
			<div>
				<input type="text" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" placeholder="Amount Used" autocomplete="off" required>
			</div>
		</td>
		<td>
			<div>
				<input type="text" name="ramtfd_emd[]" id="ramtfd_emd" class="form-control" placeholder="Remaining Amount" autocomplete="off" required readonly value="<?php if ($remaingamount != '') {
																																											echo $remaingamount;
																																										} else {
																																											echo $amount;
																																										} ?>">
			</div>
		</td>
		<td>
			<div>
				<input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control" placeholder="Expiry Date" autocomplete="off" required value="<?php echo $fdexpr_date; ?>" readonly>
			</div>
		</td>
		<td>
			<div>
				<input type="text" name="bank_name[]" id="bank_name" class="form-control" placeholder="Bank Name" autocomplete="off" required value="<?php echo $bankname; ?>" readonly>
			</div>
		</td>
		<td>
			<div>
				<input type="text" name="bank_ifsc[]" id="bank_ifsc" class="form-control" placeholder="Bank IFSC" autocomplete="off" required value="<?php echo $bankifsc; ?>" readonly>
			</div>
		</td>
		<td>
			<div>
				<input type="text" name="status[]" id="status" class="form-control" placeholder="Status" autocomplete="off" value="<?php if ($detailss['status'] = 1) {
																																		echo "Live";
																																	} else {
																																		echo "Closed";
																																	} ?>" required readonly>
			</div>
		</td>
		<td>
			<div>
				<input type="text" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" required value="<?php echo $attach; ?>" readonly>
			</div>
		</td>
<?php }
} ?>