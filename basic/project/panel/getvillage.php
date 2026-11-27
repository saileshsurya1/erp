<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT x.* , y.*,  z.*  FROM `prj_order_details` x , `prj_order` y, `prj_village` z, `prj_order_add` a WHERE x.unique_id =y.unique_id AND  a.vid = z.id AND y.project_name = $id AND x.status='1' ");
	        $fetchs = mysqli_fetch_assoc($sql_fetchs);
	    ?>

	  	<div class="form-group">
			<label for="vid">Village Name</label>
			<select name="vid" id="vid" class="form-control" readonly>
				<?php echo "<option value='" . $fetchs['id'] ."'>" . $fetchs['villagename']."</option>";?>			
			</select>
		</div>

<?php } ?>


