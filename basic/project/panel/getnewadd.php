<?php include("../../config.php"); ?>
<?php
	$id = $_POST['subn_id'];
	$pid = $_POST['pid'];
	if(isset($_POST['subn_id'])) { 
		                  
	        $sql_fetchs = mysqli_query($con,"SELECT x.* FROM `prj_ppr_subwork` x, `prj_order` y WHERE x.`sub_work` = '$id' AND y.`project_name` = $pid AND y.`project_name` = x.`project_id` AND x.`status`='1'");
			$cnt = mysqli_num_rows($sql_fetchs);
			if($cnt > 0)
			{
	        $fetchs = mysqli_fetch_object($sql_fetchs);
	      
			echo $fetchs->days;
			}
			else
			{
				echo '0';
			}
			

} 
?>
