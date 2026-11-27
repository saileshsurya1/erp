<?php
require_once('../../auth.php');
require_once('../../config.php');

$state_array=array();

$sub_prj_id = $_REQUEST['sp_id'];
$prj_id = $_REQUEST['proj_id'];

$selected = '';

/*$prj_order = mysqli_query($con,"SELECT  x.orgn_name 
				FROM prj_order AS x
				LEFT JOIN `prj_order_details` AS y ON x.`unique_id` = y.`unique_id`
				WHERE x.project_name = '".$prj_id."' AND y.`sp_name` = '".$sub_prj_id."' ");
$fetch_prj_order = mysqli_fetch_object($prj_order);*/

$check_org = mysqli_query($con, "SELECT id,ptype_org FROM `prj_project` WHERE id='".$_REQUEST['proj_id']."' AND ptype_org!='' ");
$res_check_org = mysqli_fetch_object($check_org);

$sql = mysqli_query($con,"SELECT x.*, y.sname 
					FROM pur_address x
					LEFT JOIN prj_state y ON  x.sid=y.id 
					WHERE x.addrss_type='Billing Address' AND x.org_id='".$res_check_org->ptype_org."' ");
if($sql->num_rows > 0)
{
	while ( $fetch_sql = mysqli_fetch_object($sql) ) 
	{ 

		if ( $_REQUEST['edit_id']!='' ) 
		{	
			if(isset($_REQUEST['bill_type']) && $_REQUEST['bill_type']=='EI'){
			$sql_udpt = mysqli_query($con,"SELECT billing_from FROM prj_billprint_ei  WHERE  id='".$_REQUEST['edit_id']."' ");
			}else{
				$sql_udpt = mysqli_query($con,"SELECT billing_from FROM prj_billprint  WHERE  id='".$_REQUEST['edit_id']."' ");	
			}
			$fetch_updt = mysqli_fetch_object($sql_udpt);

			$selected = ($fetch_sql->sid == $fetch_updt->billing_from) ? 'selected' : '';
		}

 		$state_array[]=array(
 			"state_id"	=> $fetch_sql->sid,
 			"state_name"	=> $fetch_sql->sname,
 			"selected_opt"	=> $selected,
 		);

	} 
}
else 
{  
	$state_array[]=array(
		"state_id"	=> '',
		"state_name"	=> 'NO DATA FOUND',
		"selected_opt"	=> '',
 	);
} 
echo json_encode($state_array);
?>

