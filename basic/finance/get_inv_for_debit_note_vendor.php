<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php
$vendnm = $_REQUEST['vendnm'];

?>
	<select name="invno" id="invno" class="form-control" onchange="getst()">
	<option value="">---Select Invoice---</option>
	<?php 
	$getinv = mysqli_query($con,"select * from fin_voucher where vendornm='$vendnm'") or die(mysqli_error($con));
	while($invobj = mysqli_fetch_object($getinv))
	{
	$invnoid = $invobj->id;
	$invno = $invobj->invno;
	?>
	<option value="<?php echo $invno; ?>"><?php echo $invno; ?></option>
	<?php
	}
	?>
	</select>
	
	<script type="text/javascript">
	$(function() {
	$("#invno").chosen();
	});
	</script>








