<?php include("../../config.php"); ?>
<?php
$id = $_POST['p_id'];
if(isset($_POST['p_id'])) { ?>
	<legend><h5>Materials Issue For Site:</h5></legend>
  <div class="col-lg-12"><br><br>
						<table class="table table-bordered table-hover">
	                        <thead>
	                          <tr>
	                            <th>Sl. No</th>
	                            <th>Site Name</th>
	                            <th>Block Name</th>
	                            <th>Grama Panchayat</th>
	                            <th>Village</th>
	                            <!-- <th>Sub Work</th> -->
	                            <th>Select</th>
	                            <th>Already Issued Qty</th>
	                            <th>Balance Qty</th>
	                          </tr>
	                        </thead>

	                        <?php   
	                          
	                          	$sql_fetchs = mysqli_query($con,"SELECT DISTINCT x.site_name, y.blockname,z.gpname,a.villagename FROM `prj_site_assign` x, `prj_block` y, `prj_gpanchayat` z, `prj_village` a, `prj_order` c WHERE x.project_id = c.id AND c.project_name = $id AND x.bid = y.id AND x.gid = z.id AND x.vid = a.id AND x.`status` ='1' ");
	                          	$i = 1;
	                          		// $fetchs = mysqli_fetch_object($sql_fetchs);

	                          	while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
	                        ?>
	                   
	                            <tbody>
	                                <tr>
	                                  <td><?php echo $i; ?></td>
	                                  <td><input type="text" name="site[]" id="site" class="form-control" value="<?php echo $fetchs->site_name; ?>" readonly></td>
	                                  <td><input type="text" name="block[]" id="block" class="form-control" value="<?php echo $fetchs->blockname; ?>" readonly></td>
	                                  <td><input type="text" name="gpname[]" id="gpname" class="form-control" value="<?php echo $fetchs->gpname; ?>" readonly></td>
	                                  <td><input type="text" name="village[]" id="village" class="form-control" value="<?php echo $fetchs->villagename; ?>" readonly></td>
	                                  <!-- <td><input type="text" name="sub_work[]" id="sub_work" class="form-control" value="<?php //echo $fetchs->type_of_work; ?>" readonly></td> -->
	                                  <td><b><input type="text" name="select_detail[]" id="select_detail" class="form-control" required></b></td>
	                                  <td><b><input type="text" name="already_issued_qty[]" id="already_issued_qty" class="form-control" required></b></td>
	                                  <td><b><input type="text" name="balance_qty[]" id="balance_qty" class="form-control" required></b></td>
	                                </tr>
	                            </tbody>
	                        <?php
	                            $i++; 
	                            } 
	                        ?>
                        </table>
					</div>
	<?php } ?>
