<?php include("../../config.php"); ?>
<?php
	$pid = $_POST['prj'];
	$vid = $_POST['vl_id'];
	if(isset($_POST['vl_id'])) { ?>



		<?php 

			$sqlp = mysqli_query($con,"SELECT y.`vendor_name`,y.`id` FROM `prj_order` a,`prj_site_assign` x,`prj_vendor` y WHERE x.`vid` = $vid AND x.`project_id` = a.`id` AND a.`project_name` = $pid AND x.`vendor_id` = y.`id` AND x.`status` = '1'");
			$ftcu = mysqli_fetch_object($sqlp); 

		?>


			<div class="form-group">
				<label for="vndr_name">Vendor Name</label>
				<input type="text" name="vndr_name[]" id="vndr_name" class="form-control" placeholder="Enter Vendor Name" required readonly value="<?php echo $ftcu->vendor_name; ?>">

				<input type="hidden" name="vndr_id[]" id="vndr_id" class="form-control" placeholder="Enter Vendor Name" required readonly value="<?php echo $ftcu->id; ?>">
			</div>

	                          
	    <?php   }
	    ?>



