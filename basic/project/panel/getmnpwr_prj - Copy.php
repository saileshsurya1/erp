<?php include("../../config.php"); ?>
<?php
	$id = $_POST['csv_id'];
	$p_id = $_POST['prj'];
	$cs = $_POST['cs_oldi'];
	
	
	if(isset($_POST['csv_id'])) { ?>

		<fieldset>
			<legend><h6><b>Project Details</b></h6></legend>
		</fieldset>
		<div class="table-responsive">
			<table class="table table-striped">
				<thead>
					<tr>
						<th>Sl. No</th>
						<th>Dist</th>
						<th>Block</th>
						<th>Gramapanchayat</th>
						<th>Village</th>
						<th>Habitat Name</th>

						<?php
							$qry = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = $id");
							$cnt = mysqli_num_rows($qry);
							
							$ftch = mysqli_fetch_object($qry);
						?>
						<th><?php echo $ftch->fullname; ?></th>

						<?php
						if(isset($cs)){
							$qry2 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = $cs");
							$cnt2 = mysqli_num_rows($qry2);
							
							$ftch2 = mysqli_fetch_object($qry2);
						?>
						<th><?php echo $ftch2->fullname; ?></th>
						<?php } ?>
					</tr>
				</thead>

				<tbody>
					
					<?php
						$qry1 = mysqli_query($con,"SELECT x.`project_name`, y.*, z.`distname`, a.`blockname`, b.`gpname`, c.`villagename` FROM `prj_order` x, `prj_order_add` y, `prj_district` z, `prj_block` a, `prj_gpanchayat` b, `prj_village` c WHERE x.`id` = $p_id AND x.`unique_id` = y.`unique_id` AND y.`did` = z.`id` AND y.`bid` = a.`id` AND y.`gid` = b.`id` AND y.`vid` = c.`id` AND x.`status` = '1' ");
						$i = 1;
						while($ftch1 = mysqli_fetch_object($qry1)){
					?>
					<tr>
						<td>
							<?php echo $i; ?>
							<input type="checkbox" name="choose_assign[]" id="choose_assign<?php echo $i; ?>" class="form-check-input" value="<?php echo $i; ?>">
						</td>
						<td>
							<?php echo $ftch1->distname; ?>
							<input type="hidden" name="did<?php echo $i; ?>" id="did" value="<?php echo $ftch1->did; ?>">
							</td>
						<td>
							<?php echo $ftch1->blockname; ?>
							<input type="hidden" name="bid<?php echo $i; ?>" id="bid" value="<?php echo $ftch1->bid; ?>">
							</td>
						<td>
							<?php echo $ftch1->gpname; ?>
							<input type="hidden" name="gid<?php echo $i; ?>" id="gid" value="<?php echo $ftch1->gid; ?>">
							</td>
						<td>
							<?php echo $ftch1->villagename; ?>
							<input type="hidden" name="vid<?php echo $i; ?>" id="vid" value="<?php echo $ftch1->vid; ?>">
							</td>
						<td>
							<?php echo $ftch1->habitatname; ?>
							<input type="hidden" name="habitat<?php echo $i; ?>" id="habitat" value="<?php echo $ftch1->habitatname; ?>">
						</td>

						<td>
							<input type="checkbox" name="bms_check<?php echo $i; ?>" id="bms_check<?php echo $i; ?>" value="<?php echo $i; ?>">
						</td>
						<?php if(isset($cs)){ ?>
						<td>
							<input type="checkbox" name="bms_check<?php echo $i; ?>" id="bms_check<?php echo $i; ?>" value="<?php echo $i; ?>">
						</td>
					<?php } ?>
						
						<?php $i++; } ?>
					</tr>
				</tbody>
			</table>
		</div>

<?php } ?>


