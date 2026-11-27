<?php include("../../config.php"); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: getbm_mat.php <self page name>
# About Page: This page is used to fetch BMS from material_request.php as per the Project and Subproject.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-11-20

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-12

# Linked Page(s): 
# Database Tables: 

-->
<?php
if(isset($_POST['prid'])) {
	$prid = $_POST['prid'];
  $sp_id = $_POST['sp_id'];

  $sql = "SELECT * from `prj_sub_bms` where `project_id`=$prid AND bms_type = 'Work' AND FIND_IN_SET($sp_id,`sproject_id`) ";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>Select Billing Milestone</option>";
    while($row = mysqli_fetch_object($res)) {
    	if($row->alias_name != ''){
      		echo "<option value='".$row->id."'>".$row->alias_name."</option>";
      	}
    }
  }
} 
?>