<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$s_id = $_POST['sid'];
	$sp_id = $_POST['sp_id'];
	if(isset($_POST['p_id'])) { ?>

	  	<!-- <div class="form-group">
			<label for="gid">Gram Panchayat</label>
			<select name="gid" id="gid" class="form-control"> -->

				<?php
					$qry = mysqli_query($con,"SELECT DISTINCT x.unique_id FROM `prj_order` x, `prj_order_details` y, `prj_order_add` z, `prj_village` a  WHERE x.`project_name` = $id AND x.unique_id = y.unique_id AND y.sp_name = $sp_id");
					$ftc_unq = mysqli_fetch_object($qry); 
				?>
				<option value="">Select Grampanchayat</option>
					<?php  
						$selb = "SELECT DISTINCT a.`gpname`, a.`id` as gpid FROM `prj_gpanchayat` a, `prj_order_add` b  WHERE b.`unique_id` = $ftc_unq->unique_id AND b.`gid` = a.`id`";
						$resb = mysqli_query($con,$selb);
						while($rowb = mysqli_fetch_array($resb)){
							echo "<option value='" . $rowb['gpid'] ."'>" . $rowb['gpname']."</option>";
						}
					?>
			<!-- </select>
		</div> -->

<?php } ?>


