<?php
	// This Authencication is for SUPER ADMIN user but on this project nowhere use of it.

	// Here MAINTENANCE_SESS_ID=1 means Super Admin
	if((($_SESSION['MAINTENANCE_SESS_ID']!='1') && ($_SESSION['MAINTENANCE_SESS_ID']!='2')) && ($_SESSION['MAINTENANCE_SESS_USERTYPE']=='1')) {
	//	header("location:accessdenied.php");
	?>
	<script type="text/javascript">window.location="accessdenied.php";</script>
<?php
		exit();
	}
?>