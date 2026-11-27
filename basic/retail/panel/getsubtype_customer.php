<?php include("../../config.php"); ?>

<?php
	if(isset($_POST['subtype'])) {
		$subtype = $_POST['subtype'];
	  	$sql = "SELECT x.* FROM `fin_customers` x WHERE x.`status` = '1' AND x.`cust_status`='1'  AND x.`group_subtype` = '$subtype' ";
		$res = mysqli_query($con, $sql);
		echo "<option value=''>--Select--</option>";
	  	if(mysqli_num_rows($res) > 0) {
		    while($row = mysqli_fetch_object($res)) {

		     	echo "<option value='".$row->id."'>".$row->companynm."</option>"; 

		    }
		} 
	}
?>