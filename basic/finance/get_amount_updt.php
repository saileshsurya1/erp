<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php
$vl = $_REQUEST['vl'];


	$sql_fetchs = mysqli_query($con, "SELECT * FROM prj_po_order WHERE id='$vl'");
	   
		while ($rowm = mysqli_fetch_object($sql_fetchs))
			{ 
		      $total_sum_all = $rowm->total_sum_all; 
		    }

?>
<input type="text" readonly name="amnt[]" id="amnt" class="form-control" value="<?php echo $total_sum_all; ?>">
<script>
getValues();
</script>