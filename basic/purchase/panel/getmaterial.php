<?php include("../../config.php"); ?>
<?php
	
	$id = $_POST['s_id'];
	//$sid = $_POST['site_id'];
	//$count = $_POST['rid'];
	if(isset($_POST['s_id'])) { ?>

		<div class="col-lg-12"><br>
			<fieldset>
						<legend><h5><b>Material Consumption</b></h5></legend>
					</fieldset>
						<table class="table table-bordered table-hover">
	                        <thead>
	                          <tr>
	                            <th>Sl. No</th>
	                            <th>Material Name</th>
	                            <th>Consumption Cat</th>
	                            <th>UOM</th>                            
	                            <th>Quantity Planned</th>
	                            <th>Quantity Actual</th>
	                            <th>Damaged</th>
	                            <th>Variation</th>
	                            <th>Variation Value</th>
	                          </tr>
	                        </thead>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.* FROM `prj_material_info` x , `prj_material` y WHERE x.sub_work = $id AND x.material_name = y.id AND x.status='1'");

	        $i=1;
	        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
	        
	    ?>
		
		<tbody>
	        <tr>
	            <td><?php echo $i; ?></td>
	            <td><b>
	            	<input type="text" name="material_name[]" id="material_name" class="form-control" value="<?php echo $fetchs->material_name; ?>" readonly required>
	            </b></td><td><b>
	            	<input type="text" name="consumption[]" id="consumption" class="form-control" value="<?php echo $fetchs->consumption; ?>" readonly required>
	            </b></td>
	            <td><b>
	            	<input type="text" name="uom[]" id="uom" class="form-control" value="<?php echo $fetchs->uom; ?>" readonly required>
	            </b></td>                                  
	            <td><b>
	            	<input type="text" name="quantity[]" id="quantity" class="form-control" value="<?php echo number_format($fetchs->qty); ?>" readonly required>
	            </b></td>
	            <td><b>
	            	<input type="text" name="quantity_actual[]" id="quantity_actual" class="form-control" required>
	            </b></td>
	            <td>
	            	<input type="text" name="damaged[]" id="damaged" class="form-control" placeholder="Enter Use Material Quantity" required>
	            </td>
	            <td>
	            	<input type="text" name="variation[]" id="variation" class="form-control" placeholder="Enter Damage Material Quantity" required>
	            </td>
	            <td>
	            	<input type="text" name="variation_value[]" id="variation_value" class="form-control" placeholder="Enter Total Consumption Quantity" required>
	            </td>
	        </tr>
	    </tbody>
	                        <?php
	                            $i++; 
	                            } 
	                        ?>
                        </table>
					</div>

<?php } ?>


