<?php

	
$emplyID = array("1","2","219","215","216","24","6","8","83","281","42","74","16","175","355","389"); // Setting Up the user id's who gonna access this.



if (!(in_array($_SESSION['ERP_SESS_ID'], $emplyID))) {



	?>

	<script type="text/javascript">window.location="../accessdenied.php";</script>

<?php

		exit();

	}

?>