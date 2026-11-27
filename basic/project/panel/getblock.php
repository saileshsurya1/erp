<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT x.* , y.*,  z.*  FROM `prj_order_add` x , `prj_order` y, `prj_block` z WHERE x.unique_id =y.unique_id AND  x.bid = z.id AND y.project_name = $id AND x.status='1' ");
	    ?>

	  	<div class="form-group">
			<label for="block">Block Name</label>
			<select name="block" id="block" class="form-control">
				<option value="">Select Block</option>
				<?php 
					while($fetchs = mysqli_fetch_assoc($sql_fetchs)){
						echo "<option value='" . $fetchs['id'] ."'>" . $fetchs['blockname']."</option>";
					}
				?>			
			</select>
		</div>

<?php } ?>


