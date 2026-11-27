<?php

	$empID = array("1","2","219","215","216","6","42","74","16","175","8"); // Setting Up the user id's who gonna access this.

	if (!(in_array($_SESSION['ERP_SESS_ID'], $empID))) {
	//	header("location:accessdenied.php");

?>

<script type="text/javascript">window.location="../accessdenied.php";</script>

<?php
		exit();
	}
?>