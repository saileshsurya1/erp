<?php include("../../config.php"); ?>
<?php
	$id = $_POST['v_id'];
	if(isset($_POST['v_id'])) { ?>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT x.`habitatname`  FROM `prj_order_add` x , `prj_order` y WHERE x.`unique_id` =y.`unique_id` AND x.`vid` = $id AND x.`status`='1' ");
	        $fetchs = mysqli_fetch_assoc($sql_fetchs);
	    ?>

	  	<div class="form-group">
			<label for="habitat">Habitat Name</label>
			
			<!-- <input type="text" name="habitat" id="habitat" class="form-control" value="<?php //echo $fetchs['habitatname']; ?>" readonly> -->

			<select name="habitat" id="habitat" class="form-control">
				<option value="">Select Habitat</option>
				<?php 
					while($fetchs = mysqli_fetch_assoc($sql_fetchs)){
						echo "<option value='" . $fetchs['habitatname'] ."'>" . $fetchs['habitatname']."</option>";
					}
				?>			
			</select>
		</div>

<?php } ?>


