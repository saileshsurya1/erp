<?php include("../../config.php"); ?>
<?php
	$po = $_POST['po_num'];
	if(isset($_POST['po_num'])) {   
	                          
	    $sql_fetchs = mysqli_query($con,"SELECT z.`pname`,z.`id` FROM `prj_po_order` x, `prj_project` z WHERE x.`po_no` = $po AND x.`prj_id` = z.`id` AND x.`status`='1'");

	    while($fetchs = mysqli_fetch_object($sql_fetchs)){
	    	echo '<option value="">Select Cost Centre</option>';
	        echo '<option value="'. $fetchs->id . '">' . $fetchs->pname .'</option>';
	    }    
	} 
?>