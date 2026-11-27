<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$s_id = $_POST['sid'];
	$sp_id = $_POST['sp_id'];
	if(isset($_POST['p_id'])) { ?>

	  	<!-- <div class="form-group">
			<label for="district">District Name</label>
			<select name="district" id="district" class="form-control"> -->

				<?php
					$qry = mysqli_query($con,"SELECT DISTINCT x.unique_id FROM `prj_order` x, `prj_order_details` y, `prj_order_add` z, `prj_village` a  WHERE x.`project_name` = $id AND x.unique_id = y.unique_id AND y.sp_name = $sp_id");
					$ftc_unq = mysqli_fetch_object($qry); 
				?>
				<option value="">Select District</option>
					<?php
						$seld = "SELECT DISTINCT a.`distname`, a.`id` as diid FROM `prj_order_add` x, `prj_district` a WHERE x.`unique_id` = $ftc_unq->unique_id AND x.`did` = a.`id`";
						$resd = mysqli_query($con,$seld);
						while($rowd = mysqli_fetch_array($resd)){  
							echo "<option value='" . $rowd['diid'] ."'>" . $rowd['distname']."</option>";
						}
					?>
			<!-- </select>
		</div> -->

<?php } ?>


