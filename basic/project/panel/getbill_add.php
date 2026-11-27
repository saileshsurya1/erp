<?php include("../../config.php"); ?>
<?php
	$bid = $_POST['bill_id'];
	if(isset($_POST['bill_id'])) { 
		         
	        $sql_fetchs = mysqli_query($con,"SELECT address FROM `pur_address` WHERE `id` = '$bid' AND `status`='1' ");
	        $fetchs = mysqli_fetch_object($sql_fetchs); ?>


	        <div class="col-lg-3">
				<div class="form-group">
	                <label for="billing_address">Billing Address</label>
	                <textarea name="billing_address" id="billing_address" cols="30" rows="10" class="form-control"><?php echo $fetchs->address; ?></textarea>
	            </div>
	        </div>
	      

<?php } 
?>
