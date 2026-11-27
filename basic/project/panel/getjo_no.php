<?php include("../../config.php"); ?>
	<?php
	if(isset($_POST['v_id'])) {
		$v_id = $_POST['v_id'];
	  	$sql = "SELECT * FROM `prj_joborder_req` WHERE `vendor` = $v_id";
	  	$res = mysqli_query($con, $sql);
	  	if(mysqli_num_rows($res) > 0) {
	    	echo "<option value=''>------- Select --------</option>";
	    	while($row = mysqli_fetch_object($res)) {
	      		echo "<option value='".$row->jon."'>".$row->jon."</option>";
	    	}
	  	}
	} 
?>

<?php
	if(isset($_POST['s_id'])) {
		$s_id = $_POST['s_id'];
	  	$sql = "SELECT * FROM `prj_po_order` WHERE `supl_name` = $s_id";
	  	$res = mysqli_query($con, $sql);
	  	if(mysqli_num_rows($res) > 0) {
	    	echo "<option value=''>------- Select --------</option>";
	    	while($row = mysqli_fetch_object($res)) {
	      		echo "<option value='".$row->po_no."'>".$row->po_no."</option>";
	    	}
	  	}
	} 
?>