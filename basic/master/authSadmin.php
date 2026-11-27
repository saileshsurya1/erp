<?php



	



$emplyID = array("1","2","215","216","219","203","90","16","226","84","83","227","74","82","52","72","548","18","19","53","6","42","74","175","8","483"); // Setting Up the user id's who gonna access this.







if (!(in_array($_SESSION['ERP_SESS_ID'], $emplyID))) {







	?>



	<script type="text/javascript">window.location="../accessdenied.php";</script>



<?php



		exit();



	}



?>