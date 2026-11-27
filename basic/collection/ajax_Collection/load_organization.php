<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
$get_orgnization=array();

if( $_REQUEST['subprj_id']!='' && $_REQUEST['project_id']!='' && $_REQUEST['client_val']!='' && $_REQUEST['billing_from']!='' )
{
	$sub_prj_id = $_REQUEST['subprj_id'];
	$prj_id = $_REQUEST['project_id'];
	$client_id = $_REQUEST['client_val'];
	$billing_from = $_REQUEST['billing_from'];

	$result = mysqli_query($con,"SELECT DISTINCT project_id, sp_id, client_id, orgn FROM prj_billprint WHERE project_id = '".$prj_id."' AND sp_id = '".$sub_prj_id."' AND client_id = '".$client_id."' AND billing_from = '".$billing_from."' ");
	
	if ( $result->num_rows>0 ) 
	{
		while (	$fetch_query = mysqli_fetch_object($result)	) 
		{
			$organisation = mysqli_query($con, "SELECT id,organisation FROM `prj_organisation` WHERE id='".$fetch_query->orgn."' ");
		 	$result_organ = mysqli_fetch_object($organisation);
		 	
		  	$org_name= ($organisation->num_rows > 0) ? $result_organ->organisation : 'NA';

			$get_orgnization[]=array(
				"client_id"	=> $fetch_query->client_id, 
	 			"org_name"	=> $org_name,
	 			"org_id"	=> $fetch_query->orgn,
	 			"datay"	=> '1',
	 		);

		}
	}
	else
	{
		$get_orgnization[]=array(
	 			"datay"	=> '0',
	 		);
	}

}
echo json_encode($get_orgnization);
?>