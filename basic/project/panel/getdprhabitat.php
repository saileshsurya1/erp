<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT DISTINCT x.habitatname  FROM `prj_order_add` x , `prj_order` y WHERE y.project_name = $id AND x.unique_id = y.unique_id AND x.status='1' ");
	        
	    ?>

	  	<div class="form-group">
			<label for="habitat">Habitat Name</label>
			<select name="habitat" id="habitat" class="form-control">
				<option value="">Select Habitat</option>
				<?php 
				while($fetchs = mysqli_fetch_assoc($sql_fetchs)){
				echo "<option value='" . $fetchs['habitatname'] ."'>" . $fetchs['habitatname']."</option>";
				}?>			
			</select>
		</div>

<?php } ?>


