<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$sid = $_POST['sp_id'];
	$po_n = $_POST['po_n'];
	if(isset($_POST['p_id'])) { ?>

		<?php
			$sel = "SELECT y.* from `prj_quotation_material` x, `prj_material` y, `prj_po_order` z WHERE z.`prj_id` = $id AND z.`sp_id` = $sid AND z.`po_no` = $po_n AND x.`unique_id` = z.`unique_id` AND x.`matid` = y.`id` AND x.`status`= '1' ORDER BY `material_name` ASC";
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


