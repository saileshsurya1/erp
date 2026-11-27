<?php include("../../config.php"); ?>
<?php
	$id = $_POST['vnid'];
	if(isset($_POST['vnid'])) { ?>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT * FROM `prj_vendor` WHERE `id` = $id ");
	        $ftchv = mysqli_fetch_object($sql_fetchs);
	        
	    ?>

	  	<div class="col-lg-2">
			<div class="form-group">
				<label for="ven_mob">Mobile No</label>
				<input type="number" name="ven_mob" id="ven_mob" class="form-control" placeholder="Enter Mobile No" value="<?php echo $ftchv->vendor_contact; ?>">
			</div>
		</div>
		<div class="col-lg-3">
			<div class="form-group">
				<label for="ven_gst">GST No</label>
				<input type="text" name="ven_gst" id="ven_gst" class="form-control" placeholder="Enter GST No">
			</div>
		</div>
		<div class="col-lg-2">
			<div class="form-group">
				<label for="ven_pan">PAN No</label>
				<input type="text" name="ven_pan" id="ven_pan" class="form-control" placeholder="Enter PAN No" value="<?php echo $ftchv->vendor_pan; ?>">
			</div>
		</div><br><br><br><br><br>
		<div class="col-lg-3">
			<div class="form-group">
				<label for="ven_accnt">Bank Account No</label>
				<input type="text" name="ven_accnt" id="ven_accnt" class="form-control" placeholder="Enter Bank Account No" value="<?php echo $ftchv->vendor_account; ?>">
			</div>
		</div>
		<div class="col-lg-3">
			<div class="form-group">
				<label for="ven_bnknm">Bank Name</label>
				<input type="text" name="ven_bnknm" id="ven_bnknm" class="form-control" placeholder="Enter Bank Name" value="<?php echo $ftchv->vendor_bank; ?>">
			</div>
		</div>
		<div class="col-lg-3">
			<div class="form-group">
				<label for="ven_ifsc">IFSC Code</label>
				<input type="text" name="ven_ifsc" id="ven_ifsc" class="form-control" placeholder="Enter IFSC Code" value="<?php echo $ftchv->vendor_ifsc; ?>">
			</div>
		</div>
		<div class="col-lg-3">
			<div class="form-group">
				<label for="ven_addrs">Vendor Address</label>
				<textarea name="ven_addrs" id="ven_addrs" class="form-control" placeholder="Enter Vendor Address"><?php echo $ftchv->vendor_address; ?></textarea>
			</div>
		</div>

<?php } ?>


