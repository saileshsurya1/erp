<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = $id AND status='1'");
	        $row = mysqli_fetch_assoc($sql_fetchs);
	        
	    ?>

	  	<div class="form-group">
			<label for="site_name">Project ID</label>
			<input type="text" value="<?php echo $row['id'];?>">
		</div>

<?php } ?>


