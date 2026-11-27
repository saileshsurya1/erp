<?php
	// This Authencication is for SUPER ADMIN user but on this project nowhere use of it.
	
	// Here ERP_SESS_ID=1 means Super Admin
	if((($_SESSION['ERP_SESS_ID']!='1') && ($_SESSION['ERP_SESS_ID']!='2')) && ($_SESSION['ERP_SESS_USERTYPE']=='1')) {
	//	header("location:accessdenied.php");
	?>
	<script type="text/javascript">window.location="accessdenied.php";</script>
<?php
		exit();
	}
?>