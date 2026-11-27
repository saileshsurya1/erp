<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); 

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
?>                         
<?php

if(isset($_REQUEST['docid']) && isset($_REQUEST['sectype']) && isset($_REQUEST['rowid']) && isset($_REQUEST['organisation']))
{
	$docid = $_REQUEST['docid'];
	$secrytpe = $_REQUEST['sectype'];
	$id = $_REQUEST['rowid'];
	$organisation = $_REQUEST['organisation'];
	if($secrytpe == 'FD'){
		$table = 'fin_fddtls';
		// echo "SELECT * FROM `fin_fddtls` WHERE `id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1')  `status`='1' AND `remaingfd_amt` != '0.00' AND `orgnist`='$organisation' AND `is_renew` = '0' ORDER BY `id` DESC";
		$sqs = mysqli_query($con,"SELECT * FROM `fin_fddtls` WHERE   `status`='1' AND `remaingfd_amt` != '0.00' AND `orgnist`='$organisation' AND `is_renew` = '0' ORDER BY `id` DESC") or die(mysqli_error($con));
	}
	if($secrytpe == 'BG'){
		$table = 'fin_bgdtls';
		$tdatel= date('Y-m-d');
		$sqs = mysqli_query($con,"SELECT * FROM `fin_bgdtls` WHERE `bgexpr_dt` > '$tdatel' AND `status`='1' AND `orgnstion`='$organisation' ORDER BY `id` DESC") or die(mysqli_error($con));
	}
?>
	<td>
		<div class="loadsub1">
			<select name="doc_no[]" id="doc_no" class="form-control doc_no" required onchange="docnochange(this.value,'<?php echo $secrytpe;?>','<?php echo $id;?>','<?php echo $organisation;?>')">
				<option value="">---Select---</option>
				<?php while($details = mysqli_fetch_array($sqs)){
					if($secrytpe == 'FD'){
						$id = $details['id'];
						$name = $details['fd_no'];
					}
					if($secrytpe == 'BG'){
						$id = $details['id'];
						$name = $details['bgdoc_no'];
					}
				?>
				<option value="<?php echo $details['id']; ?>"<?php if($id == $docid){echo "selected";}?>><?php echo $name; ?></option>
				<?php }?>
			</select>
		</div>
	</td>

	<?php 
	$sqss = mysqli_query($con,"select * from ".$table." where id = ".$docid) or die(mysqli_error($con));
	while($detailss = mysqli_fetch_array($sqss))
	{
		if($secrytpe == 'FD'){
			$amount = $detailss['fd_amt'];
			$fdusedamnt = $detailss['fdusd_amt'];
			$remaingamount = $detailss['remaingfd_amt'];
			$fdexpr_date = $detailss['fdexpr_date'];
			$bankname = $detailss['fd_banknm'];
			$bankifsc = $detailss['bank_ifsc'];
			$attach = $detailss['fd_attch'];
		}
		if($secrytpe == 'BG'){
			$amount = $detailss['bg_amnt'];
			$remaingamount = $detailss['bg_amnt'];
			$fdexpr_date = $detailss['bgexpr_dt'];
			$bankname = $detailss['bg_bnknm'];
			$bankifsc = '';
			$attach = $detailss['bg_attch'];
		}
		?>

		<td><input type="text" name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" required readonly value="<?php echo $amount;?>"></td>

		<td><input type="text" name="amtfd_used[]" id="amtfd_used" class="form-control" readonly value="<?php echo $fdusedamnt;?>"></td>

		<td><input type="text" name="fdremnamt[]" id="fdremnamt" class="form-control" required readonly value="<?php echo $remaingamount;?>"></td>

		<td><input type="text" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" placeholder="Amount Used" autocomplete="off" required></td>

		<td><input type="text" name="ramtfd_emd[]" id="ramtfd_emd" class="form-control" placeholder="Remaining Amount" autocomplete="off" readonly></td>

		<td><input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control" placeholder="Expiry Date" autocomplete="off" required value="<?php echo $fdexpr_date;?>" readonly></td>
		
		<td><input type="text" name="bank_name[]" id="bank_name" class="form-control" placeholder="Bank Name" autocomplete="off" required value="<?php echo $bankname;?>" readonly></td>
		
		<td><input type="text" name="bank_ifsc[]" id="bank_ifsc" class="form-control" placeholder="Bank IFSC" autocomplete="off" required value="<?php echo $bankifsc;?>" readonly></td>
		
		<td><input type="text" name="status[]" id="status" class="form-control" placeholder="Status" autocomplete="off" value="<?php if($detailss['status'] = 1){echo "Live";}else{echo "Closed";}?>" required readonly></td>
		
		<td><input type="text" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" required value="<?php echo $attach;?>" readonly></td>
	<?php
	}
}?>