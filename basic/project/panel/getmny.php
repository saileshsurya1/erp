<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$sid = $_POST['sub_id'];
	$bmsi = $_POST['bm_id'];
	if(isset($_POST['bm_id'])) { ?>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT SUM(vendor_total) as vettl FROM `prj_bom_labour` x, `prj_order` y, `prj_order_details` z WHERE y.`project_name` = $id AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = $sid AND y.`id` = x.`project_id` AND x.`sub_work_lbr` = $bmsi");

	        $ftch = mysqli_fetch_object($sql_fetchs);
	        echo $ftch->vettl;

	        
} ?>


