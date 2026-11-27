<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php   
	                 //echo $id;         
	        $sql_fetchs = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `pid` = $id AND `status`='1'");
	        
	    ?>
<option value="">Select Sub Project</option>
				<?php while ($row = mysqli_fetch_array($sql_fetchs)) { ?>
					
					<?php echo "<option value='" . $row['id'] ."'>" . $row['spname']."</option>";
				} ?>		

<?php } ?>


