<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$s_id = $_POST['sid'];
	if(isset($_POST['p_id'])) { ?>

	  	<!-- <div class="form-group">
			<label for="bid">Block Name</label>
			<select name="bid" id="bid" class="form-control"> -->
				<option value="">Select Block</option>
					<?php  
						$selb = "SELECT DISTINCT a.`blockname`, a.`id` as blid FROM `prj_order` x, `prj_project` y, `prj_supervisor_assign` z, `prj_block` a, `prj_order_add` b  WHERE x.`project_name` = $id AND z.`company_supervisor` = $s_id AND z.`project_id` = x.`id` AND x.`unique_id` = b.`unique_id` AND b.`bid` = a.`id`";
						$resb = mysqli_query($con,$selb);
						while($rowb = mysqli_fetch_array($resb)){
							echo "<option value='" . $rowb['blid'] ."'>" . $rowb['blockname']."</option>";
						}
					?>
			<!-- </select>
		</div> -->

<?php } ?>


