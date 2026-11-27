<?php
require_once('../../auth.php');
require_once('../../config.php');

if( isset($_REQUEST['billfrm_id']) )
{	
	$billfrm_id = $_REQUEST['billfrm_id'];
	$organisation_id = $_REQUEST['org_id'];
	$project_id = $_REQUEST['project_id'];
	$subproject_id = $_REQUEST['subproject_id'];
	
	$dlt_amt_dtls = $con->prepare("DELETE FROM prj_amt_details_temp WHERE project_id='".$project_id."' AND sub_proj_id='".$subproject_id."' AND billing_from='".$billfrm_id."'");

	$dlt_amt_dtls->execute();

	$dlt_amt_dtls1 = $con->prepare("DELETE FROM prj_billprint_request_temp WHERE project_id='".$project_id."' AND sub_proj_id='".$subproject_id."' AND billing_from='".$billfrm_id."'");

	$dlt_amt_dtls1->execute();

	

	$sql = mysqli_query($con,"SELECT gst_no FROM pur_address WHERE org_id='$organisation_id' AND sid='$billfrm_id'");
	if($sql->num_rows > 0)
	{
		$fetch = mysqli_fetch_object($sql);
		echo $fetch->gst_no;
	}

}
?>