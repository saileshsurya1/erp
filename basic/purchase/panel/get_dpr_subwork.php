<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$s_id = $_POST['sid'];
	if(isset($_POST['p_id'])) { ?>

	  	<!-- <div class="form-group">
			<label for="sub_work">Sub Work</label> -->
			<!-- <select name="sub_work[]" id="sub_work" class="form-control"> -->
				<option value="">Select Sub Work</option>
					<?php  
						$selb = "SELECT DISTINCT b.`type_of_work`, b.`id` as tid FROM `prj_order` x, `prj_supervisor_assign` z, `prj_manpower_tow` b WHERE x.`project_name` = $id AND z.`company_supervisor` = $s_id AND z.`project_id` = x.`id` AND x.`project_name` = b.`project_id`";
						$resb = mysqli_query($con,$selb);
						while($rowb = mysqli_fetch_array($resb)){
							echo "<option value='" . $rowb['tid'] ."'>" . $rowb['type_of_work']."</option>";
						}
					?>
			<!-- </select> -->
		<!-- </div> -->

<?php } ?>


