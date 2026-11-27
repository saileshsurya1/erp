<?php

	//Start session

	session_start();

	include ("config.php");

	//Unset the variables stored in session

	unset($_SESSION['ERP_SESS_ID']);

	unset($_SESSION['ERP_SESS_USER']);

	unset($_SESSION['ERP_SESS_USERTYPE']);
    unset($_SESSION['scndPasswdAt']);
	

	session_destroy();

	

header("location:".SITE_URL."/index.php?msg=2");

?>