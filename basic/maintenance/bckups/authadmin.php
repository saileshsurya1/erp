<?php
// Please include this file in the top of the php script, which page is only accessible for ADMIN user.

	//Check whether the session variable ERP_SESS_USERTYPE is for ADMIN or NOT
	if(isset($_SESSION['ERP_SESS_USERTYPE']) && ($_SESSION['ERP_SESS_USERTYPE']!='1')) {
	//	header("location:accessdenied.php");
	?>
	<script type="text/javascript">window.location="accessdenied.php";</script>
<?php
		exit();
	}
?>