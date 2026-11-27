<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$sid = $_POST['sub_id'];
	if(isset($_POST['p_id'])) { ?>



		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT x.* FROM `prj_manpower_tow` x, `prj_order` y, `prj_order_details` z WHERE y.`project_name` = $id AND z.`sp_name` = $sid AND  x.`project_id` = y.`project_name` AND y.`unique_id` = z.`unique_id` AND x.`status` = '1'");
	        
	    ?>

			<option value="">Select Sub Work</option>
				<?php while ($row = mysqli_fetch_array($sql_fetchs)) { ?>
					<?php echo "<option value='" . $row['id'] ."'>" . $row['type_of_work']."</option>";
				} ?>		
<?php } ?>


