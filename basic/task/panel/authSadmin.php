<?php

	// Only used in `wreport.php` is only accessible for SUPER ADMIN user.



		$authID = array("1","2","215","216","219","8","83","6","42","74","16","84","175","18");



        if (!in_array($_SESSION['ERP_SESS_ID'], $authID)){

	?>

	<script type="text/javascript">window.location="../../accessdenied.php";</script>

<?php

		exit();

	}

?>