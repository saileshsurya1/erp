<?php include("../../config.php"); ?>
<?php
$id = $_POST['site_id'];
$prj = $_POST['prj'];
if(isset($_POST['prj'])) { ?>
	<legend><h5>Material Details:</h5></legend>
  <div class="col-lg-12"><br><br>
  	<?php   
	                          
	    $sql_fetchs = mysqli_query($con,"SELECT x.qty,x.tech_spec,y.material_name,y.uom,z.supplier_name,a.type_of_work FROM `prj_material_info` x, `prj_material` y , `prj_supplier` z, `prj_manpower_tow` a, `prj_order` b, `prj_project` c WHERE x.project_id = b.id AND b.project_name = $prj AND b.project_name=c.id AND  x.sub_id = $id AND x.material_name = y.id AND x.supplier = z.id AND x.sub_work = a.id");
	    $i = 1;
	    // $fetchs = mysqli_fetch_object($sql_fetchs);

	    $detail = mysqli_num_rows($sql_fetchs);
	    //echo $detail;
	    if($detail > 0){ ?>
						<table class="table table-bordered table-hover">
	                        <thead>
	                          <tr>
	                            <th>Sl. No</th>
	                            <th>Sub Work</th>
	                            <th>Material Name</th>
	                            <th>UOM</th>
	                            <th>Supplier</th>                            
	                            <th>Quantity</th>
	                            <th>Tech Specs</th>
	                            <th>Use Material Qty</th>
	                            <th>Damage Material Qty</th>
	                            <th>Total Consumption Qty</th>
	                          </tr>
	                        </thead>

	                        <?php
	                          	while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
	                        
	                        ?>
	                   
	                            <tbody>
	                                <tr>
	                                  <td><?php echo $i; ?></td>
	                                  <td><b><input type="text" name="sub_work[]" id="sub_work" class="form-control" value="<?php echo $fetchs->type_of_work; ?>" readonly></b></td>
	                                  <td><b><input type="text" name="material_name[]" id="material_name" class="form-control" value="<?php echo $fetchs->material_name; ?>" readonly></b></td>
	                                  <td><b><input type="text" name="uom[]" id="uom" class="form-control" value="<?php echo $fetchs->uom; ?>" readonly></b></td>
	                                  <td><b><input type="text" name="supplier[]" id="supplier" class="form-control" value="<?php echo $fetchs->supplier_name; ?>" readonly></b></td>                                  
	                                  <td><b><input type="text" name="quantity[]" id="quantity" class="form-control" value="<?php echo number_format($fetchs->qty); ?>" readonly></b></td>
	                                  <td><b><input type="text" name="tech_spec[]" id="tech_spec" class="form-control" value="<?php echo $fetchs->tech_spec; ?>" readonly></b></td>
	                                  <td><input type="text" name="use_material_qty[]" id="use_material_qty" class="form-control" placeholder="Enter Use Material Quantity" required></td>
	                                  <td><input type="text" name="damage_material_qty[]" id="damage_material_qty" class="form-control" placeholder="Enter Damage Material Quantity" required></td>
	                                  <td><input type="text" name="total_consumption_qty[]" id="total_consumption_qty" class="form-control" placeholder="Enter Total Consumption Quantity" required></td>
	                                </tr>
	                            </tbody>
	                        <?php
	                            $i++; 
	                            } }else{
	                        ?>
	                        <tr>
	                        	<td colspan="10"><center><b>NO RECORDS FOUND</b></center></td>
	                        </tr>
							
						<?php } ?>

                        </table>
					</div>
	<?php } ?>
