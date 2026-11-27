<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_REQUEST['sp_id']) || isset($_REQUEST['proj_id']))
{
	$sub_prj_id = $_REQUEST['sp_id'];
	$prj_id = $_REQUEST['proj_id'];
	//echo $sub_prj_id;
	$result = mysqli_query($con,"SELECT z.* FROM prj_order x,`prj_order_details` y,fin_customers z WHERE x.project_name = '$prj_id' AND y.`sp_name` = '$sub_prj_id' AND x.`unique_id`  = y.`unique_id` AND z.id=x.client_name");//companynm
	$fetch_query = mysqli_fetch_object($result);
	
	if(isset($fetch_query->companynm)){
	echo $fetch_query->companynm.'*'.$fetch_query->biladd.'*'.$fetch_query->gstin.'*'.$fetch_query->pan.'*'.$fetch_query->cusmail.'*'.$fetch_query->mobileno.'*'.$fetch_query->shpstate;
}
}
?>