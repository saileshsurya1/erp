<?php include("../../config.php"); ?>
<?php
	$id = $_POST['s_id'];
	$pid = $_POST['pid'];
	if(isset($_POST['s_id'])) {   
	                          
	    $sql_fetchs = mysqli_query($con,"SELECT x.* FROM `prj_site_assign` x, `prj_order` y WHERE x.`id` = $id AND y.`project_name` = $pid AND y.`id` = x.`project_id` AND x.`status`='1' ");
	        $fetchs = mysqli_fetch_object($sql_fetchs);

	        echo  $fetchs->site_incharge;
} ?>
