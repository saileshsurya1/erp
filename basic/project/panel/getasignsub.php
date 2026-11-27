
<?php include("../../config.php"); ?>


	<?php
	if(isset($_POST['prid'])) {
		$prj = $_POST['prid'];
	  	$sql = "SELECT * FROM `prj_subproject` WHERE `pid` = $prj AND status='1'";
	  	$res = mysqli_query($con, $sql);
	  	if(mysqli_num_rows($res) > 0) {
	    	echo "<option value=''>Select Sub-Project</option>";
	    	while($row = mysqli_fetch_object($res)) {
	      		echo "<option value='".$row->id."'>".$row->spname."</option>";
	    	}
	  	}
	} 
?>