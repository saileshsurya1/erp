<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$s_id = $_POST['sid'];
	$sp_id = $_POST['sp_id'];
	if(isset($_POST['p_id'])) { ?>

	  	<!-- <div class="form-group">
			<label for="bid">Block Name</label>
			<select name="bid" id="bid" class="form-control"> -->

				<?php
					$qry = mysqli_query($con,"SELECT DISTINCT x.unique_id FROM `prj_order` x, `prj_order_details` y, `prj_order_add` z, `prj_village` a  WHERE x.`project_name` = $id AND x.unique_id = y.unique_id AND y.sp_name = $sp_id");
					$ftc_unq = mysqli_fetch_object($qry); 
				?>
				<option value="">Select Block</option>
					<?php  
						$selb = "SELECT DISTINCT a.`blockname`, a.`id` as blid FROM `prj_block` a, `prj_order_add` b  WHERE  b.`unique_id` = $ftc_unq->unique_id AND b.`bid` = a.`id`";
						$resb = mysqli_query($con,$selb);
						while($rowb = mysqli_fetch_array($resb)){
							echo "<option value='" . $rowb['blid'] ."'>" . $rowb['blockname']."</option>";
						}
					?>
			<!-- </select>
		</div> -->

<?php } ?>


