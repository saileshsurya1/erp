<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$s_id = $_POST['sid'];
	$hab_nm = $_POST['hab_nm'];
	$vlg = $_POST['vlg'];
	$sub_work = $_POST['sub_work'];

	if(isset($_POST['p_id'])) { ?>

	  	<!-- <div class="form-group">
			<label for="vendor_name">Vendor Name</label>
			<select name="vendor_name[]" id="vendor_name" class="form-control"> -->
				<option value="">Select Vendor</option>
					<?php  
						$selb = "SELECT c.* FROM `prj_order` x, `prj_vendor_assign` a, `prj_vndr_all_assign` b, `prj_vendor` c,prj_vndr_bms_assign v WHERE a.`project_id` = x.`id` AND x.`project_name` = $id AND a.`unique_id` = b.`unique_id` AND b.`habitat` = '$hab_nm' AND a.`vendor_id` = c.`id` and v.`unique_id`= a.`unique_id` and v.`bms`='$sub_work' and b.`habitat`=v.`habitat`";

						$resb = mysqli_query($con,$selb);
						while($rowb = mysqli_fetch_array($resb)){
							echo "<option value='" . $rowb['id'] ."'>" . $rowb['vendor_name']."</option>";
						}
					?>
			<!-- </select>
		</div> -->

<?php } ?>


