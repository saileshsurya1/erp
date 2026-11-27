<?php



	

$emplyID = array("1", "2", "24", "219","90","215","312","216","6","42","74","16","175","8","303","449","460","535"); // Setting Up the user id's who gonna access this.







if (!(in_array($_SESSION['ERP_SESS_ID'], $emplyID))) {







	?>



	<script type="text/javascript">window.location="../accessdenied.php";</script>



<?php



		exit();



	}



?>