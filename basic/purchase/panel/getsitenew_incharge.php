<?php include("../../config.php"); ?>
<?php
	$id = $_GET['s_id'];
	$pid = $_GET['pid'];
	if(isset($_GET['s_id'])) {   
	                          
	    $sql_fetchs = mysqli_query($con,"SELECT x.* FROM `prj_site_assign` x, `prj_order` y WHERE x.`site_name` = '$id' AND y.`project_name` = $pid AND y.`id` = x.`project_id` AND x.`status`='1' ");
	        $fetchs = mysqli_fetch_object($sql_fetchs);

	    echo  $fetchs->site_incharge;
} ?>
