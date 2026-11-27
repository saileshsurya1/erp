<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT DISTINCT  z.*  FROM `prj_order_add` x , `prj_order` y, `prj_district` z WHERE x.unique_id =y.unique_id AND  x.did = z.id AND y.project_name = $id AND x.status='1' ");
	        
	    ?>

	  	<div class="form-group">
			<label for="district">District Name</label>
			<select name="district" id="district" class="form-control">
				<option value="">Select District</option>
				<?php 
				while($fetchs = mysqli_fetch_assoc($sql_fetchs)){
				echo "<option value='" . $fetchs['id'] ."'>" . $fetchs['distname']."</option>";
				}?>			
			</select>
		</div>

<?php } ?>
