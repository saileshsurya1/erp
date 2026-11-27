<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('function.php'); ?>
<?php 
$sql = mysqli_query($con,"select sum(unit_price) as uprc , sum(total_amnt) as totamnt , sum(gst_val) as gst , sum(tot_val) as tot from prj_joborder_req where status=0") or die(mysqli_error($con));
 

while($row = mysqli_fetch_object($sql))
{
	$uprc = $row->uprc;
	$totamnt = $row->totamnt;
	$gst = $row->gst;
	$tot = $row->tot;
	
	//$bms = getDtls($con,'type_of_work','prj_manpower_tow','id',$bm);
}
?>
<script>
		  
</script>

				             <div class="col-lg-3" style="text-align:left;">
							 <div class="form-group">
							 <label><b>Total</b></label>
							 </div>
							 </div>

							 <div class="col-lg-2" style="text-align:center;">
							 <div class="form-group">
							 
							</div>
							</div>
							
							
							<div class="col-lg-1" style="text-align:center;">
							<div class="form-group">
							
							</div>
							</div>
							
							
							<div class="col-lg-1" style="text-align:center;">
							<div class="form-group">
							
							</div>
							</div>
							
							
							<div class="col-lg-1" style="text-align:center;">
							<div class="form-group">
							<label><b><?php echo $uprc; ?></b></label>
							</div>
							</div>
							
							
							<div class="col-lg-1" style="text-align:center;">
							<div class="form-group">
							<label><b><?php echo $totamnt; ?></b></label>
							</div>
							</div>
							
							
							<div class="col-lg-1" style="text-align:center;">
							<div class="form-group">
							
							</div>
							</div>
							
							<div class="col-lg-1" style="text-align:center;">
							<div class="form-group">
							 <label><b><?php echo $gst; ?></b></label>
							</div>
							</div>
							
							<div class="col-lg-1" style="text-align:center;">
							<div class="form-group">
							<label><b><?php echo $tot; ?></b></label>
							</div>
							</div>



							
							
							