<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$s_id = $_POST['sid'];
	$hab_nm = $_POST['hab_nm'];
	$vlg = $_POST['vlg'];
	$vlg = $_POST['vlg'];
	$sub_work = $_POST['sub_work'];
	$vendor_id = $_POST['vendor_id'];

	if(isset($_POST['p_id'])) { ?>

	  	<!-- <div class="form-group">
			<label for="vendor_name">Vendor Name</label>
			<select name="vendor_name[]" id="vendor_name" class="form-control"> -->
				<option value="">Select JO</option>
					<?php  
						  $selb = "SELECT a.* FROM `prj_order` x, `prj_vendor_assign` a, `prj_vndr_all_assign` b, `prj_vendor` c,prj_vndr_bms_assign v WHERE a.`project_id` = x.`id` AND x.`project_name` = $id AND a.`unique_id` = b.`unique_id` AND b.`habitat` = '$hab_nm' AND a.`vendor_id` = c.`id` and a.`vendor_id`='$vendor_id'  and v.`bms`='$sub_work' and b.`habitat`=v.`habitat` ";

						$resb = mysqli_query($con,$selb);
						while($rowb = mysqli_fetch_array($resb)){
							echo "<option value='" . $rowb['vendor_jo'] ."'>" . $rowb['vendor_jo']."</option>";
						}
					?>
			<!-- </select>
		</div> -->

<?php } ?>


