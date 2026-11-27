<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_REQUEST['sp_id']) || isset($_REQUEST['proj_id']))
{
	$sub_prj_id = $_REQUEST['sp_id'];
	$prj_id = $_REQUEST['proj_id'];
	//echo $sub_prj_id;

	$check_org = mysqli_query($con, "SELECT id,ptype_org FROM `prj_project` WHERE id='".$_REQUEST['proj_id']."' AND ptype_org!='' ");

	// if ($check_org->num_rows>0) {
		$res_check_org = mysqli_fetch_object($check_org);

		$organisation = mysqli_query($con, "SELECT id,organisation FROM `prj_organisation` WHERE id='".$res_check_org->ptype_org."' AND id!=0 ");
 		$result_organ = mysqli_fetch_object($organisation);

		$org_name = $org_name= ($result_organ->organisation!='') ? $result_organ->organisation : 'NA';
		$org_id = ($organisation->num_rows > 0) ? $result_organ->id : '';
		
		$result = mysqli_query($con,"SELECT z.*,  x.client_name FROM prj_order x,`prj_order_details` y,fin_customers z WHERE x.project_name = '$prj_id' AND y.`sp_name` = '$sub_prj_id' AND x.`unique_id`  = y.`unique_id` AND z.id=x.client_name");//companynm
		$fetch_query = mysqli_fetch_object($result);
		

		echo $fetch_query->companynm.'*'.$fetch_query->biladd.'*'.$fetch_query->gstin.'*'.$fetch_query->pan.'*'.$fetch_query->cusmail.'*'.$fetch_query->mobileno.'*'.$fetch_query->client_name.'*'.$org_name.'*'.$org_id;
	// }

}
?>