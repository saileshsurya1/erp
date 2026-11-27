<?php

	// Only used in `wreport.php` is only accessible for SUPER ADMIN user.



		$authID = array("1","2","215","216","219","203","90","16","226","84","83","227","17","74","52","8","286","346","72");



        if (!in_array($_SESSION['ERP_SESS_ID'], $authID)){

	?>

	<script type="text/javascript">window.location="../../accessdenied.php";</script>

<?php

		exit();

	}

?>