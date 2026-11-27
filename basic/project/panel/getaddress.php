<?php include("../../config.php"); ?>
<?php
	
	if(isset($_POST['bill_id'])) { 
	$bid = $_POST['bill_id'];	         
	        $sql_fetchs = mysqli_query($con,"SELECT address FROM `pur_address` WHERE `id` = '$bid' AND `status`='1' ");
	        $fetchs = mysqli_fetch_object($sql_fetchs); ?>


	        <div class="col-lg-3">
				<div class="form-group">
	                <label for="billing_address">Billing Address</label>
	                <textarea name="billing_address" id="billing_address" cols="20" class="form-control" readonly><?php echo $fetchs->address; ?></textarea>
	            </div>
	        </div>
	      

<?php } 
?>

<?php
	
	if(isset($_POST['ship_id'])) { 
		    $sid = $_POST['ship_id'];     
	        $sql_fetchs = mysqli_query($con,"SELECT address FROM `pur_address` WHERE `id` = '$sid' AND `status`='1' ");
	        $fetchs = mysqli_fetch_object($sql_fetchs); ?>


	        <div class="col-lg-3">
				<div class="form-group">
	                <label for="shipping_address">Shipping Address</label>
	                <textarea name="shipping_address" id="shipping_address" cols="20" class="form-control" readonly><?php echo $fetchs->address; ?></textarea>
	            </div>
	        </div>
	      

<?php } 
?>
