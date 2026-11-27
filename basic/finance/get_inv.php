<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php
$nms = $_REQUEST['nms'];

?>
<select name="invno" id="invno" class="form-control" onchange="getState(),getTbl(this.value , 1)">
<option value="">---Select---</option>
<?php 
  
$sqs = mysqli_query($con,"select * from fin_inv_proc_supplier where suplr_id='$nms' and status=3") or die(mysqli_error($con));
while($rp = mysqli_fetch_object($sqs))
	{
		$invid = $rp->id;
		$challan_no = $rp->challan_no;
	
	   ?>
	   <option value="<?php echo $invid; ?>"><?php echo $challan_no; ?></option>
	   <?php 
   }
?>

</select>
<input type="hidden" name="invval" id="invval" value="<?php echo $challan_no; ?>">

<script type="text/javascript">
$(function() {
$("#invno").chosen();
});
</script>











