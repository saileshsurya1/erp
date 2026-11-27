<?php include("../config.php"); ?>
<?php
	if(isset($_POST['dprtmnt'])) {
		$department = $_POST['dprtmnt'];
	  	$sql = "SELECT * FROM `tend_department` WHERE `id`= '$department'";
	
		$res = mysqli_query($con, $sql);

	  	if(mysqli_num_rows($res) > 0) {
		    while($row = mysqli_fetch_object($res)) {
		     	echo $row->address.'*'.$row->contprsn.'*'.$row->contnum.'*'.$row->conmail;
		    }
		} 
	}

	else {
	 	header('location: addsearching.php');
	}
?>