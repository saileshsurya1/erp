<?php 

require_once('config.php');
 if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header("location:".SITE_URL."/index.php");
    exit();
}


?>