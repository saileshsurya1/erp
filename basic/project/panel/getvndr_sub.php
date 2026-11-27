<?php include("../../config.php"); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: getvndr_sub.php <self page name>
# About Page: This page is used to fetch Subproject from rate_rqst.php as per the Project.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-11-20

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-12

# Linked Page(s): rate_rqst.php
# Database Tables: 

-->
<link rel="stylesheet" href="chosen/chosen.css">
	<?php
	if(isset($_POST['prid'])) {
		$prj = $_POST['prid'];
	  	$sql = "SELECT * FROM `prj_subproject` WHERE `pid` = $prj";
	  	$res = mysqli_query($con, $sql); ?>
	  	
	  	
	  <?php	if(mysqli_num_rows($res) > 0) {
	    	echo "<option value=''>------- Select --------</option>";
	    	while($row = mysqli_fetch_object($res)) {
	      		echo "<option value='".$row->id."'>".$row->spname."</option>";
	    	}
	  	} ?>
	  
<?php	} 
?>


<script src="chosen/chosen.jquery.js" type="text/javascript"></script>
<!-- init.js called after the DOM load -->
<script src="chosen/init.js" type="text/javascript" charset="utf-8"></script>