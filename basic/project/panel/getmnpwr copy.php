<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$sid = $_POST['sub_id'];
	$bmsi = $_POST['bm_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php                   
	        $sql_fetchs = mysqli_query($con,"SELECT a.* FROM `prj_manpower_work_assign` x, `prj_order` y, `prj_order_details` z, `prj_manpower` a WHERE y.`project_name` = $id AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = $sid AND y.`id` = x.`project_id` AND x.`type_of_work` = $bmsi AND x.`list_of_work` = a.`id` ");
	        
	    ?>

			<option value="">Select Manpower</option>
				<?php while ($row = mysqli_fetch_object($sql_fetchs)) { ?>
					<?php echo "<option value='" . $row->id ."'>" . $row->mname."</option>";
				} ?>		
<?php } ?>


