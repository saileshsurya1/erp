<?php
require_once('../auth.php');
require_once('../config.php');


if(isset($_REQUEST['billfrm_id'])){
	
 $billfrm_id = $_REQUEST['billfrm_id'];
 $organisation_id = $_REQUEST['org_id'];
$sql = mysqli_query($con,"SELECT gst_no FROM pur_address WHERE org_id='$organisation_id' AND sid='$billfrm_id'");
$cnt = mysqli_num_rows($sql);
if($cnt > 0){
	$fetch = mysqli_fetch_object($sql);
		echo $fetch->gst_no;

	}



}
?>