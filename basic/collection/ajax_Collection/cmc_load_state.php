<?php
require_once('../../auth.php');
require_once('../../config.php');

$state_array=array();

$sub_prj_id = $_REQUEST['sp_id'];
$prj_id = $_REQUEST['proj_id'];

$selected = '';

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

