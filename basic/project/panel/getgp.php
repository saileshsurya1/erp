<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$sid = $_POST['sub_id'];
	if(isset($_POST['p_id'])) { ?>



		<?php 

			$sqlp = mysqli_query($con,"SELECT y.* FROM `prj_order` x,`prj_order_details` y WHERE x.`project_name` = $id AND y.`sp_name` = $sid AND  x.`unique_id` = y.`unique_id` AND x.`status` = '1'");
			$ftcu = mysqli_fetch_object($sqlp);  
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT DISTINCT y.* FROM `prj_order_add` x, `prj_gpanchayat` y WHERE x.`unique_id` = $ftcu->unique_id AND x.`gid` = y.`id` AND y.`status` = '1'");
	        
	    ?>

			<option value="">Select Grama Panchayat</option>
				<?php while ($row = mysqli_fetch_object($sql_fetchs)) { ?>
					<?php echo "<option value='" . $row->id ."'>" . $row->gpname."</option>";
				} ?>		
<?php } ?>


