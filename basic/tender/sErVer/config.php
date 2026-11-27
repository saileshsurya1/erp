<?php
	define('DB_HOST', 'localhost');
    define('DB_USER', 'erpsurya_mainten');
    define('DB_PASSWORD', 'kWxHV{_%(SXz');
    define('DB_DATABASE', 'erpsurya_maintenance');

	
	//Connect to mysql server
	$con = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);
	
	if(!$con) { die('Failed to connect to server: ' . mysql_error()); }
?>