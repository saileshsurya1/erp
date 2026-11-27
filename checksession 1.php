<?php
//Check whether the session variable AMC_SESS_ID is present or not
	session_start();
	
	if(isset($_SESSION['ERP_SESS_ID']))
	{
		header("location:basic/index.php");
		exit();
	}
?>