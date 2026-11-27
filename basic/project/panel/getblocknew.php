<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT DISTINCT z.*  FROM `prj_order_add` x , `prj_order` y, `prj_block` z WHERE  x.bid = z.id AND y.project_name = $id AND x.unique_id = y.unique_id AND x.status='1' ");
	        
	    ?>

	  	<div class="form-group">
			<label for="bid">Block Name</label>
			<select name="bid" id="bid" class="form-control">
				<option value="">Select Block</option>
				<?php 
				while($fetchs = mysqli_fetch_assoc($sql_fetchs)){
				echo "<option value='" . $fetchs['id'] ."'>" . $fetchs['blockname']."</option>";
				}?>			
			</select>
		</div>

<?php } ?>


