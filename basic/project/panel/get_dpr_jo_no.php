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
						   $selb="SELECT prj_joborder_req.jon FROM prj_joborder_req
									  LEFT JOIN prj_joborder_req_dtls ON prj_joborder_req_dtls.uniqcode = prj_joborder_req.uniqval 
									  WHERE prj_joborder_req.proj_id= '$id' AND prj_joborder_req_dtls.bm='$sub_work' AND prj_joborder_req.jon !='0'";

						$resb = mysqli_query($con,$selb);
						while($rowb = mysqli_fetch_array($resb)){
							echo "<option value='" . $rowb['jon'] ."'>" . $rowb['jon']."</option>";
						}
					?>
			<!-- </select>
		</div> -->

<?php } ?>


