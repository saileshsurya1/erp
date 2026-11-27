<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
$client_detail_arr=array();

if(isset($_REQUEST['sp_id']) || isset($_REQUEST['proj_id']))
{
	$sub_prj_id = $_REQUEST['sp_id'];
	$prj_id = $_REQUEST['proj_id'];

	$check_org = mysqli_query($con, "SELECT id,ptype_org FROM `prj_project` WHERE id='".$_REQUEST['proj_id']."' AND ptype_org!='' ");

	//if ($check_org->num_rows>0) {
		$res_check_org = mysqli_fetch_object($check_org);

		$organisation = mysqli_query($con, "SELECT id,organisation FROM `prj_organisation` WHERE id='".$res_check_org->ptype_org."' AND id!=0 ");
		$result_organ = mysqli_fetch_object($organisation);

		$org_name = $org_name= ($organisation->num_rows > 0) ? $result_organ->organisation : 'NA';
		$org_id = ($organisation->num_rows > 0) ? $result_organ->id : '';

		$result = mysqli_query($con,"SELECT z.*, x.client_name, x.pono 
				FROM prj_order AS x
				LEFT JOIN `prj_order_details` AS y ON x.`unique_id` = y.`unique_id`
				LEFT JOIN fin_customers AS z ON (z.id = x.client_name OR  z.companynm = x.client_name)
				WHERE x.project_name = '".$prj_id."' AND y.`sp_name` = '".$sub_prj_id."' ");//companynm*/

		$fetch_query = mysqli_fetch_object($result); 
		
		$client_detail_arr[]=array(
			"client_id"	=> $fetch_query->client_name, // from prj_order
 			"client_name"	=> $fetch_query->companynm,
 			"address"	=> $fetch_query->biladd,
 			"gst_no"	=> $fetch_query->gstin,
 			"pan_no"	=> $fetch_query->pan,
 			"email"	=> $fetch_query->cusmail,
 			"cell"	=> $fetch_query->mobileno,
 			"client_state"	=> $fetch_query->shpstate,
 			"org_name"	=> $org_name,
 			"org_id"	=> $org_id,
 			"work_ord_no"	=> $fetch_query->pono,
 			"datay"	=> '1',
 		);
		
	/*}else{
		$client_detail_arr[]=array(
		 			"datay"	=> '0',
				);
	}*/


}
echo json_encode($client_detail_arr);
?>