<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT DISTINCT z.*  FROM `prj_order_add` x , `prj_order` y, `prj_village` z WHERE  x.vid = z.id AND y.project_name = $id AND x.unique_id = y.unique_id AND x.status='1' ");
	        
	    ?>

	  	<div class="form-group">
			<label for="vid">Village Name</label>
			<select name="vid" id="vid" class="form-control">
				<option value="">Select Village</option>
				<?php 
				while($fetchs = mysqli_fetch_assoc($sql_fetchs)){
				echo "<option value='" . $fetchs['id'] ."'>" . $fetchs['villagename']."</option>";
				}?>			
			</select>
		</div>

<?php } ?>


