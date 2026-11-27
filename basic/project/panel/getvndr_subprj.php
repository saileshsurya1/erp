<?php include("../../config.php"); ?>
<link rel="stylesheet" href="chosen/chosen.css">
	<?php
	if(isset($_POST['prid'])) {
		$prj = $_POST['prid'];
	  	$sql = "SELECT * FROM `prj_subproject` WHERE `pid` = '$prj' and  status='1'";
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