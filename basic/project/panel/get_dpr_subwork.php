<?php include("../../config.php"); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: get_dpr_subwork.php <self page name>
# About Page: This page is used to fetch BMS from daily_progress_report.php as per the Project and Subproject.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-11-20

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-12

# Linked Page(s): 
# Database Tables: 

-->
<?php

	if(isset($_POST['p_id'])) { 
		$id = $_POST['p_id'];
		$s_id = $_POST['sid'];
		$sp_id = $_POST['sp_id'];
?>

  	<!-- <div class="form-group">
		<label for="sub_work">Sub Work</label> -->
		<!-- <select name="sub_work[]" id="sub_work" class="form-control"> -->
			<option value="">Select Sub Work</option>
			<?php 

				$selb = "SELECT DISTINCT b.`alias_name`, b.`sub_bms`, b.`id` as tid FROM `prj_order` x, `prj_manpower` y, `prj_supervisor_assign` z, `prj_sub_bms` b WHERE x.`project_name` = $id AND z.`company_supervisor` = $s_id AND y.`prj_id` = x.`id` AND y.`unique_id` = z.`unique_id` AND x.`project_name` = b.`project_id` AND b.`bms_type` = 'Work' AND FIND_IN_SET($sp_id,b.`sproject_id`) ";

				$resb = mysqli_query($con,$selb);

				while($rowb = mysqli_fetch_object($resb)){
					echo "<option value='" . $rowb->tid ."'>" . $rowb->alias_name."</option>";
				}
			?>
		<!-- </select> -->
	<!-- </div> -->

<?php } ?>


