<?php include("../../config.php"); ?>

<html>
<head>
	<link href='../../js/jquery-ui.css' rel='stylesheet' type='text/css'>
    <script src='../../js/jquery.min.js' type='text/javascript'></script>
    <script src='../../js/jquery-ui.js' type='text/javascript'></script>
    <script src='../../js/script.js' type='text/javascript'></script>
</head>

<body>
	
	<?php
		$id = $_POST['mat_id'];
		if(isset($_POST['mat_id'])) {

			$new = mysqli_query($con, "SELECT x.id as mid, y.*, z.supplier_name FROM `prj_material` x, `prj_material_info` y, `prj_supplier` z WHERE y.`material_name` = $id AND y.`material_name` = x.`id` AND y.`supplier` = z.`id` AND y.`status` = '1' ");
			$fetchs = mysqli_fetch_object($new);
	?>

	                        	<input type="hidden" name="m_id" id="m_id" value="<?php echo $fetchs->mid;  ?>">
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="UOM">UOM</label>
	                        			<input type="text" name="uom[]" id="uom" class="form-control" value="<?php echo $fetchs->uom; ?>" readonly required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="supplier_name">Supplier Name</label>
	                        			<input type="text" name="supplier_name[]" id="supplier_name" class="form-control" value="<?php echo $fetchs->supplier_name; ?>" readonly required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="rate">Rate</label>
	                        			<input type="text" name="rate[]" id="rate" class="form-control" value="<?php echo $fetchs->per_pc; ?>" readonly required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="project_qty">Project Quantity</label>
	                        			<input type="text" name="project_qty[]" id="project_qty" class="form-control" value="<?php echo $fetchs->qty; ?>" readonly required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="specs">Specs</label>
	                        			<input type="text" name="specs[]" id="specs" class="form-control" value="<?php echo $fetchs->tech_spec; ?>" readonly required>
	                        		</div>
	                        	</div>
	                        	
	                        <?php
		                             
		                        }
		                    ?>

		                       
</body>	                  
</html>