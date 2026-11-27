<?php

	// Only used in `wreport.php` is only accessible for SUPER ADMIN user.



		$authID = array("1","2","215","216","219","74","82","83","52","72","548","18","19","53","16","90","17","8","6","294","295","296","42","74","175");



        if (!in_array($_SESSION['ERP_SESS_ID'], $authID)){

	?>

	<script type="text/javascript">window.location="../../accessdenied.php";</script>

<?php

		exit();

	}

?>