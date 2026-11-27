<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$sid = $_POST['sub_id'];
	if(isset($_POST['p_id'])) { ?>



		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT x.* FROM `prj_sub_bms` x WHERE x.`project_id` = $id AND bms_type = 'Work' ");
	        
	    ?>

			<option value="">Select Sub Work</option>
				<?php while ($row = mysqli_fetch_array($sql_fetchs)) { ?>
					<?php echo "<option value='" . $row['id'] ."'>" . $row['sub_bms']."</option>";
				} ?>		
<?php } ?>


