<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT DISTINCT y.* FROM `prj_vendor_assign` x , `prj_vendor` y, `prj_order` z WHERE z.project_name = $id AND z.id = x.project_id AND x.vendor_id = y.id AND x.status='1'");
	        
	    ?>

	  	<div class="form-group">
			<label for="vendor_name">Vendor Name</label>
			<select name="vendor_name" id="vendor_name" class="form-control">
				<option value="">Select Vendor Name</option>
				<?php while ($row = mysqli_fetch_array($sql_fetchs)) { ?>
					<?php echo "<option value='" . $row['id'] ."'>" . $row['vendor_name']."</option>";
				} ?>		
			</select>
		</div>

<?php } ?>


