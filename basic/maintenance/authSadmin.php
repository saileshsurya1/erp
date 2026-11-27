<?php

	// Here CRMWTP_SESS_ID=1,2,42,219 means Super Admin
	$emplyID = array("1","2","219","215","216","83","68","174","197","190","6","287","554","272","320","544","315","89","74","615","617","320"); // Setting Up the user id's who gonna access this.

	if (!(in_array($_SESSION['ERP_SESS_ID'], $emplyID))) {
	//	header("location:accessdenied.php");

?>

<script type="text/javascript">window.location="../accessdenied.php";</script>

<?php
		exit();
	}
?>