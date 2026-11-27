<?php
	//Start session
	session_start();
	
	//Unset the variables stored in session
	unset($_SESSION['ERP_SESS_ID']);
	unset($_SESSION['ERP_SESS_USER']);
	unset($_SESSION['ERP_SESS_USERTYPE']);
	
	session_destroy();
	
header("location:../index.php?msg=2");
?>