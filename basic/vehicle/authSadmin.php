<?php

	

$emplyID = array("1","2","219","215","216","19","83","6","74"); // Setting Up the user id's who gonna access this.



if (!(in_array($_SESSION['ERP_SESS_ID'], $emplyID))) {



	?>

	<script type="text/javascript">window.location="../accessdenied.php";</script>

<?php

		exit();

	}

?>