<?php
	//Start session
	session_start();
	
	//Check whether the session variable ERP_SESS_ID is present or not
	if(!isset($_SESSION['ERP_SESS_ID']) || (trim($_SESSION['ERP_SESS_ID']) == '')) {
		header("location:../index.php?msg=3");
		exit();
	}
?>