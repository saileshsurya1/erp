<?php include("../../config.php"); ?>
<?php
	$pid = $_POST['prj'];
	$vid = $_POST['vl_id'];
	if(isset($_POST['vl_id'])) { ?>



		<?php 

			$sqlp = mysqli_query($con,"SELECT y.`fullname`,y.`id` FROM `prj_order` a,`prj_site_assign` x,`mstr_emp` y WHERE x.`vid` = $vid AND x.`project_id` = a.`id` AND a.`project_name` = $pid AND x.`site_incharge` = y.`id` AND x.`status` = '1'");
			$ftcu = mysqli_fetch_object($sqlp); 

		?>

			<div class="form-group">
				<label for="site_engnr">Site Engineer Name</label>
				<input type="text" name="site_engnr[]" id="site_engnr" class="form-control" placeholder="Enter Site Engineer Name" required readonly value="<?php echo $ftcu->fullname; ?>">

				<input type="hidden" name="site_engnr_id[]" id="site_engnr_id" class="form-control" placeholder="Enter Site Engineer Name" required readonly value="<?php echo $ftcu->id; ?>">
			</div>
	                          
	    <?php    }
	    ?>



