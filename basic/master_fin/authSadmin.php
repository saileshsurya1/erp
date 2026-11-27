<?php

	$emplyID = array("1","2","83","215","216","219","68","174","197","190","175","26","30","53","16","278","279","280","8","43","13","14","23","20","87","197","6","287"); // Setting Up the user id's who gonna access this.

	if (!(in_array($_SESSION['ERP_SESS_ID'], $emplyID))) {

?>

<script type="text/javascript">window.location="../accessdenied.php";</script>

<?php
		exit();
	}
?>