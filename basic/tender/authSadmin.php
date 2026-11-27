<?php

	// Here CRMWTP_SESS_ID=1,2,42,219 means Super Admin
	$emplyID = array("1","2","219","215","216","83","26","175","30","53","16","278","279","280","6","74","372","373","374","375","376","377","378"); // Setting Up the user id's who gonna access this.

	if (!(in_array($_SESSION['ERP_SESS_ID'], $emplyID))) {
	//	header("location:accessdenied.php");

?>

<script type="text/javascript">window.location="../accessdenied.php";</script>

<?php
		exit();
	}
?>