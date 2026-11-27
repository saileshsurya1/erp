<?php include("../../config.php"); ?>
<?php
$id = $_GET['sub_id'];
$pid = $_GET['pid'];
$count = $_GET['row_count'];
if(isset($_GET['sub_id'])) { ?>
<h5 style="text-decoration: underline;margin-left: 10px;">Material Details</h5>
<div class="col-lg-12" style="margin-bottom: 10px;">
  	<?php   
	                          
	    $sql_fetchs = mysqli_query($con,"SELECT x.*,y.*,z.*,a.* FROM `prj_material_info` x, `prj_material` y , `prj_supplier` z, `prj_manpower_tow` a WHERE x.sub_work = $id AND x.project_id= $pid AND x.material_name = y.id AND x.supplier = z.id AND x.sub_work = a.id");
	   // $i = 1;
	                          		// $fetchs = mysqli_fetch_object($sql_fetchs);

	    while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
	?>
  	
	  	<div class="col-lg-3">
	  		<label for="material_name">Material Name</label>
	  		<input type="text" name="material_name<?php echo $count; ?>[]" id="material_name" class="form-control" value="<?php echo $fetchs->material_name; ?>"readonly>
	  	</div>
	  	<div class="col-lg-3">
	  		<label for="quantity">Quantity</label>
	  		<input type="text" name="matquantity<?php echo $count; ?>[]" id="matquantity" class="form-control" value="<?php echo number_format($fetchs->qty); ?>">
	  	</div>
						
	<?php
	   // $i++; 
	       } 
	?>
                        
</div>
	<?php } ?>
