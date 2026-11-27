<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$s_id = $_POST['sid'];
	if(isset($_POST['p_id'])) { ?>

	  	<!-- <div class="form-group">
			<label for="site_name">Site Name</label>
			<select name="site_name" id="site_name" class="form-control"> -->
				<option value="">Select Site Name</option>
					<?php  
						$selb = "SELECT DISTINCT a.`site_name`, a.`id` as site_id FROM `prj_order` x, `prj_project` y, `prj_manpower_person_assign` z, `prj_site_assign` a WHERE x.`project_name` = $id AND z.`company_supervisor` = $s_id AND z.`project_id` = x.`id` AND x.`id` = a.`project_id`";
						$resb = mysqli_query($con,$selb);
						while($rowb = mysqli_fetch_array($resb)){
							echo "<option value='" . $rowb['site_id'] ."'>" . $rowb['site_name']."</option>";
						}
					?>
			<!-- </select>
		</div> -->

<?php } ?>


