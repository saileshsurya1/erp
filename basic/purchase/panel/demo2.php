<?php //require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
$result = mysqli_query($con,"SELECT * FROM `prj_mrn`");
        while($fetch = mysqli_fetch_object($result)){
			$id = $fetch->id;
			$ftqry = mysqli_query($con, "UPDATE `prj_mrn_material_received` SET `unique_id` = '".$id."' WHERE `unique_id` = ".$fetch->unique_id);
			$ftqry1 = mysqli_query($con, "UPDATE `prj_mrn_updates` SET `unique_id` = '".$id."' WHERE `unique_id` = ".$fetch->unique_id); 			
		}
?>