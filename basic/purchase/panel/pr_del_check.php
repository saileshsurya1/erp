<?php include("../../config.php"); ?>

<?php if(isset($_POST['pr_del'])){

	$pr_del_no = $_POST['pr_del'];
	$u_id = $_POST['unq_id'];


	$del_qry = mysqli_query($con,"DELETE FROM `prj_quote_material_vitual_table` WHERE `unique_id`=".$u_id." AND `pr_no`='$pr_del_no'  ");



 }?>