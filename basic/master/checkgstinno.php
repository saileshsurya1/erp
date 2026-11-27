<?php include("../config.php"); ?>

<?php
	if(isset($_POST['gstin'])) {
		$gstin = $_POST['gstin'];
		
	  	$sql = "SELECT x.* FROM `prj_supplier` x WHERE x.`status` = '1' AND x.`sup_tin_no`='$gstin'  ";
		$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
		$num=mysqli_num_rows($res);
		if($num>0)
		{
			echo '1';
			
		}
		else{
			echo '0';
		}
		
		
	  
	}
?>