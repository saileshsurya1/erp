<?php include("../../config.php"); ?>
<?php
	$id = $_POST['vendor_id'];
	$p_id = $_POST['prj'];
	//echo $p_id;
	if(isset($_POST['vendor_id'])) { ?>

	  	<!-- <div class="form-group">
			<label for="bid">Block Name</label>
			<select name="bid" id="bid" class="form-control"> -->
				<option value="">Select Site Name</option>
					<?php  
						$selb = "SELECT y.`site_name` from `prj_order` x, `prj_site_assign` y WHERE y.`vendor_id` = $id AND x.`id` = $p_id AND x.`id` = y.`project_id` AND y.`status`= '1'";
									
						$resb = mysqli_query($con,$selb);
						while($rowb = mysqli_fetch_array($resb)){
							echo "<option value='" . $rowb['site_name'] ."'>" . $rowb['site_name']."</option>";
						}
					?>
			<!-- </select>
		</div> -->

<?php } ?>


