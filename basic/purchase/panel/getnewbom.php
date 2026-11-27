<?php include("../../config.php"); ?>

<?php
$id = $_POST['sub_id'];
$pid = $_POST['pid'];
//$count = $_POST['row_count'];
//echo $count;
if(isset($_POST['sub_id'])) { ?>
<h5 style="text-decoration: underline;margin-left: 10px;">Material Details</h5>
<div class="col-lg-12" style="margin-bottom: 10px;">
  	<?php   
	                          
	    $sql_fetchs = mysqli_query($con,"SELECT x.qty,y.material_name FROM `prj_material_info` x, `prj_material` y , `prj_order` m WHERE x.sub_work = $id AND m.project_name= $pid AND m.id = x.project_id AND x.material_name = y.id");
	   // $i = 1;
	                          		// $fetchs = mysqli_fetch_object($sql_fetchs);

	    while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
	?>
  	
	  	<div class="col-lg-3">
	  		<label for="material_name">Material Name</label>
	  		<input type="text" name="material_name[]" id="material_name" class="form-control" value="<?php echo $fetchs->material_name; ?>"readonly>
	  	</div>
	  	<div class="col-lg-3">
	  		<label for="quantity">Quantity</label>
	  		<input type="text" name="matquantity[]" id="matquantity" class="form-control" value="<?php echo number_format($fetchs->qty); ?>">
	  	</div>
						
	<?php
	   // $i++; 
	       } 
	?>
                        
</div>
	<?php } ?>
