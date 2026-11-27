<?php include("../config.php"); ?>

<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: get_sub_project.php <self page name>
# About Page: This page is used for fetch sub project in addtow.php page.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-07-20

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-10

# Linked Page(s): get_sub_project.php
# Database Tables: prj_manpower_tow, prj_bms_supply_mstr, prj_bms_work_mstr

-->

<link rel="stylesheet" href="../project/panel/chosen/chosen.css">

<?php
	if(isset($_POST['prid'])) {
		$prj = $_POST['prid'];
	  	$sql = "SELECT * FROM `prj_subproject` WHERE `pid` = $prj";
	  	$res = mysqli_query($con, $sql); ?>
	  	<label for="sproject_id">Sub Project Name</label>
	  	<select name="sproject_id[]" id="sproject_id" data-placeholder="Choose a Sub Project..." class="chosen-select form-control" multiple>
	  <?php	if(mysqli_num_rows($res) > 0) {
	    	
	    	while($row = mysqli_fetch_object($res)) {
	      		echo "<option value='".$row->id."'>".$row->spname."</option>";
	    	}
	  	} ?>
	  </select>
<?php	} 
?>


<script src="../project/panel/chosen/chosen.jquery.js" type="text/javascript"></script>
<!-- init.js called after the DOM load -->
<script src="../project/panel/chosen/init.js" type="text/javascript" charset="utf-8"></script>
