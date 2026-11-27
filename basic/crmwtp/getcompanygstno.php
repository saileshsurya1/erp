<?php include("../config.php"); ?>

<?php
	if(isset($_POST['stateId'])) {
		$state_id = $_POST['stateId'];
        $company_id = $_POST['companyId'];
        $orgn = mysqli_query($con,"SELECT gst_no FROM pur_address WHERE org_id='$company_id' and sid = '$state_id' ");
		$row = mysqli_fetch_object($orgn);
		echo json_encode(array('gstno' => $row->gst_no,'status'=>'1'));
	}

?>