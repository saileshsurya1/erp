<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT * FROM `prj_manpower_tow`  WHERE `project_id` = '$id' AND `status` = '1'");
	        
	    ?>
				<option value="">Select Sub Work</option>
				<?php while ($row = mysqli_fetch_array($sql_fetchs)) { ?>
					<?php echo "<option value='" . $row['id'] ."'>" . $row['type_of_work']."</option>";
				} ?>		
			 
		
<?php } ?>


