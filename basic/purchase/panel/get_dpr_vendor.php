<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$s_id = $_POST['sid'];
	if(isset($_POST['p_id'])) { ?>

	  	<!-- <div class="form-group">
			<label for="vendor_name">Vendor Name</label>
			<select name="vendor_name[]" id="vendor_name" class="form-control"> -->
				<option value="">Select Vendor</option>
					<?php  
						$selb = "SELECT DISTINCT b.`vendor_name`,b.`id` as veid FROM `prj_order` x, `prj_supervisor_assign` z, `prj_vendor_assign` a, `prj_vendor` b, `prj_order_details` c WHERE x.`project_name` = $id AND x.`unique_id` = c.`unique_id` AND  c.`sp_name` = $s_id AND z.`project_id` = x.`id` AND x.`id` = a.`project_id` AND a.`vendor_id` = b.`id`";
						$resb = mysqli_query($con,$selb);
						while($rowb = mysqli_fetch_array($resb)){
							echo "<option value='" . $rowb['veid'] ."'>" . $rowb['vendor_name']."</option>";
						}
					?>
			<!-- </select>
		</div> -->

<?php } ?>


