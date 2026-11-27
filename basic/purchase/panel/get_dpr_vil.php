<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$s_id = $_POST['sid'];
	if(isset($_POST['p_id'])) { ?>

	  	<!-- <div class="form-group">
			<label for="vid">Village Name</label>
			<select name="vid" id="vid" class="form-control"> -->
				<option value="">Select Village</option>
					<?php  
						$selb = "SELECT DISTINCT a.`villagename`, a.`id` as vlid FROM `prj_order` x, `prj_project` y, `prj_supervisor_assign` z, `prj_village` a, `prj_order_add` b  WHERE x.`project_name` = $id AND z.`company_supervisor` = $s_id AND z.`project_id` = x.`id` AND x.`unique_id` = b.`unique_id` AND b.`vid` = a.`id`";
						$resb = mysqli_query($con,$selb);
						while($rowb = mysqli_fetch_array($resb)){
							echo "<option value='" . $rowb['vlid'] ."'>" . $rowb['villagename']."</option>";
						}
					?>
			<!-- </select>
		</div> -->

<?php } ?>


