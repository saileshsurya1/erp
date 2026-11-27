<?php

	// Here CRMWTP_SESS_ID=1,2,42,219 means Super Admin
$emplyID = array("1","2","219","272","273","175","19","215","216","35","6","42","74","16","8","323","70","316","13","33","34","292","351","352","353","280","14","43","337","168","382","397","315");  // Setting Up the user id's who gonna access this.



if (!(in_array($_SESSION['ERP_SESS_ID'], $emplyID))) {

	//	header("location:accessdenied.php");

	?>

	<script type="text/javascript">window.location="../accessdenied.php";</script>

<?php

		exit();

	}

?>