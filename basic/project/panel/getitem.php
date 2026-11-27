<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$sid = $_POST['sp_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php
			$sel = "SELECT y.* from `prj_requisition_bom` x, `prj_material` y, `prj_requisition` z, `prj_order` a WHERE x.`material_name` = y.`id` AND a.`project_name` = $id AND z.`sp_id` = $sid AND z.`project_name` = a.`id` AND x.`unique_id` = z.`unique_id` AND x.`status`= '1' ORDER BY `material_name` ASC";
			$res = mysqli_query($con,$sel); 
		?>

	  	<div class="form-group">
			<label for="item">Items</label>
			<select name="item[]" id="item" class="form-control">
				<option value="">Select Item</option>
				<?php while ($row = mysqli_fetch_array($res)) { 
					echo "<option value='" . $row['id'] ."'>" . $row['material_name']."</option>";
				} ?>		
			</select>
		</div>

<?php } ?>


