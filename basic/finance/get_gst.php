<?php include("../config.php"); ?>

<?php
  if (isset($_POST['orgnsn_name'])) {

  	if (isset($_POST['bimpid']) && isset($_POST['peid']) && isset($_POST['gstin']) && $_POST['peid'] != 0 && $_POST['gstin'] != 0) {
  		$gstid = $_POST['gstin'];
	    $gtgst = mysqli_query($con, "SELECT * FROM `pur_address` WHERE `id`='$gstid'");
	    $fthgst = mysqli_fetch_object($gtgst);

	    echo "<option value='".$fthgst->id."'>".$fthgst->gst_no."</option>";
  	}

    $orgid = mysqli_real_escape_string($con, $_POST['orgnsn_name']);
		$gstqr = mysqli_query($con, "SELECT * FROM `pur_address` WHERE `org_id`='$orgid' AND `status`='1'");
		if (mysqli_num_rows($gstqr) > 0) {
			echo "<option value=''>--- Pick GSTIN No. ---</option>";
			while ($fthgst = mysqli_fetch_object($gstqr)) {
				echo "<option value='".$fthgst->id."'>".$fthgst->gst_no."</option>";
			}
		}
  }

?>