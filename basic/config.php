<?php	
	error_reporting(0);
	ini_set('display_errors', 0);
	
	define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASSWORD', '');
    define('DB_DATABASE', 'erp');
    define('SITE_URL',"http://".$_SERVER['HTTP_HOST']."/erp");
	
	//Connect to mysql server
	$con = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);
	
	if(!$con) { die('Failed to connect to server: ' . mysqli_connect_error()); }
	
?>
