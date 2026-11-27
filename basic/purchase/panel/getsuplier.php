<?php include("../../config.php"); ?>
<?php
	$id = $_POST['itid'];
	if(isset($_POST['itid'])) { ?>
		<?php
			$sel = "SELECT supplier_name from `prj_requisition_bom` WHERE `material_name` = $id AND `status`= '1'";
			$res = mysqli_query($con,$sel); 
			$ftch = mysqli_fetch_object($res);
		?>
	  	
			<label for="suplr_name">Supplier</label>
			<input type="text" name="suplr_name[]" id="suplr_name" class="form-control" value="<?php echo $ftch->supplier_name; ?>" readonly>
		
<?php } ?>


