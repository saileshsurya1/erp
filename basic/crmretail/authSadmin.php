<?php

	// Here crmretail_SESS_ID=1,2,42,219 means Super Admin
$emplyID = array("1","2","219","272","273","175","19","215","216","35","6","42","74","16","8","323","316","324","325","326","53","283","331","326","379","380","381","360","347","386","280","337","33","34","70","315");  // Setting Up the user id's who gonna access this.



if (!(in_array($_SESSION['ERP_SESS_ID'], $emplyID))) {

	//	header("location:accessdenied.php");

	?>

	<script type="text/javascript">window.location="../accessdenied.php";</script>

<?php

		exit();

	}

?>