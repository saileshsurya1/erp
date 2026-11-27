<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$s_id = $_POST['sid'];
	if(isset($_POST['p_id'])) { ?>

	  	<!-- <div class="form-group">
			<label for="gid">Gram Panchayat</label>
			<select name="gid" id="gid" class="form-control"> -->
				<option value="">Select Grampanchayat</option>
					<?php  
						$selb = "SELECT DISTINCT a.`gpname`, a.`id` as gpid FROM `prj_order` x, `prj_project` y, `prj_supervisor_assign` z, `prj_gpanchayat` a, `prj_order_add` b  WHERE x.`project_name` = $id AND z.`company_supervisor` = $s_id AND z.`project_id` = x.`id` AND x.`unique_id` = b.`unique_id` AND b.`gid` = a.`id`";
						$resb = mysqli_query($con,$selb);
						while($rowb = mysqli_fetch_array($resb)){
							echo "<option value='" . $rowb['gpid'] ."'>" . $rowb['gpname']."</option>";
						}
					?>
			<!-- </select>
		</div> -->

<?php } ?>


