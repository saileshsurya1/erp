
<?php include("../../config.php"); ?>
<?php
// $id = $_POST['s_id'];
$pid = $_POST['pid'];
$sid = $_POST['sp_id'];
if(isset($_POST['pid'])) { ?>
	<!--<legend><h5>Materials Per Unit Site:</h5></legend> -->
	<!-- <div class="col-lg-6">
		<div class="form-group">
			<?php
				//$sel = "SELECT * from `prj_site_assign` WHERE project_id = $pid AND  status= '1'";
				//$res = mysqli_query($con,$sel); 
			?>
			<label for="site_name">Site Name</label>
			<select name="site_name" id="site_name" class="form-control">
				<option value="">Select Site Name</option>
					<?php// while ($row = mysqli_fetch_array($res)) { 
						//echo "<option value='" . $row['id'] ."'>" . $row['site_name']."</option>";
					//} ?>
			</select>
		</div>
	</div> -->
	
  <div class="col-lg-12"><br><br>
						<table class="table table-bordered table-hover">
	                        <thead>
	                          <tr>
	                            <th>Sl. No</th>
	                            <th>Material Name</th>
	                            <th>UOM</th>
	                            <th>Supplier</th>
	                            <th>Sub Work</th>
	                            <th>Quantity</th>
	                            <th>Issue Quantity</th>
	                          </tr>
	                        </thead>

	                        <?php   
	                          
	                          	$sql_fetchs = mysqli_query($con,"SELECT x.*,y.material_name,z.supplier_name,a.type_of_work FROM `prj_material_info` x, `prj_material` y , `prj_supplier` z, `prj_manpower_tow` a, `prj_order` b, `prj_order_details` c WHERE b.project_name= '$pid' AND b.`id` = x.`project_id` AND b.`unique_id` = c.`unique_id` AND c.`sp_name` = $sid AND x.material_name = y.id AND x.supplier = z.id AND x.sub_work = a.id");
	                          	$i = 1;
	                          		// $fetchs = mysqli_fetch_object($sql_fetchs);
								$count = mysqli_num_rows($sql_fetchs);
								
								if($count > 0) {
								
	                          	while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
	                        ?>
	                   
	                            <tbody>
	                                <tr>
	                                  <td><?php echo $i; ?></td>
	                                  <td><input type="text" name="material_name[]" id="material_name" class="form-control" value="<?php echo $fetchs->material_name; ?>" readonly></td>
	                                  <td><input type="text" name="uom[]" id="uom" class="form-control" value="<?php echo $fetchs->uom; ?>" readonly></td>
	                                  <td><input type="text" name="supplier[]" id="supplier" class="form-control" value="<?php echo $fetchs->supplier_name; ?>" readonly></td>
	                                  <td><input type="text" name="sub_work[]" id="sub_work" class="form-control" value="<?php echo $fetchs->type_of_work; ?>" readonly></td>
	                                  <td><b><input type="text" name="quantity[]" id="quantity" class="form-control" value="<?php echo number_format($fetchs->qty); ?>" readonly></b></td>
	                                  <td><input type="text" name="req_qty[]" id="req_qty" class="form-control" placeholder="Enter Issue Quantity" required></td>
	                                </tr>
	                            </tbody>
	                        <?php
	                            $i++; 
	                            } } else {
	                        ?>
							
							<tbody>
	                            <tr>
	                               <td colspan="7" align="center">No Data Found...</td>
	                            </tr>
	                        </tbody>
							
								<?php } ?>
                        </table>
					</div>
	<?php } ?>
