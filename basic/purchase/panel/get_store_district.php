<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	if(isset($_POST['p_id'])) { ?>

	  	<!-- <div class="form-group">
			<label for="district">District Name</label>
			<select name="district" id="district" class="form-control"> -->
				<option value="">Select District</option>
					<?php
						$seld = "SELECT DISTINCT a.`distname`, a.`id` as diid FROM `prj_order` x, `prj_district` a, `prj_order_add` b  WHERE x.`project_name` = $id AND x.`unique_id` = b.`unique_id` AND b.`did` = a.`id`";
						$resd = mysqli_query($con,$seld);
						while($rowd = mysqli_fetch_array($resd)){  
							echo "<option value='" . $rowd['diid'] ."'>" . $rowd['distname']."</option>";
						}
					?>
			<!-- </select>
		</div> -->

<?php } ?>


