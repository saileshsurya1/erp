<?php

	

	//	header("location:accessdenied.php");

$emplyID = array("1", "2", "42","19" ,"219","33","215","216","6","42","74","276","16","175","8","24"); // Setting Up the user id's who gonna access this.



if (!(in_array($_SESSION['ERP_SESS_ID'], $emplyID))) {


	?>

	<script type="text/javascript">window.location="../accessdenied.php";</script>

<?php

		exit();

	}

?>