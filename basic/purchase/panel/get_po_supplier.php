<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$sid = $_POST['sp_id'];
	$puro_id = $_POST['puro_id'];
	if(isset($_POST['puro_id'])) { 
                  
	    $sql_fetchl = mysqli_query($con,"SELECT supl_name FROM `prj_po_order` WHERE `prj_id`= $id AND `sp_id` = $sid AND `po_no`=$puro_id ");
	    $fetchl = mysqli_fetch_object($sql_fetchl);

	    echo $fetchl->supl_name;
			
} 
?>