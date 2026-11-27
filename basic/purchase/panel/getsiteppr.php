<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT * FROM `prj_site_assign` WHERE project_id = $id AND status='1'");
	        
	    ?>

	  	<div class="form-group">
			<label for="site_name">Site Name</label>
			<select name="site_name" id="site_name" class="form-control">
				<option value="0">Select Site Name</option>
				<?php while ($row = mysqli_fetch_array($sql_fetchs)) { ?>
					<?php echo "<option value='" . $row['id'] ."'>" . $row['site_name']."</option>";
				} ?>		
			</select>
		</div>

<?php } ?>


