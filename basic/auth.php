<?php require_once("config.php");
//Start session
date_default_timezone_set('Asia/Kolkata');
session_start();

//require_once("check.php");	

// Sreedhar New 
if (!isset($_SESSION['ERP_SESS_ID']) || trim($_SESSION['ERP_SESS_ID']) == '') {

    // Check if the request is an AJAX call
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        http_response_code(401);
        die(json_encode(["error" => "session_expired"]));
    }

    // Normal page load, redirect to login
    header("location:" . SITE_URL . "/index.php?msg=3");
    exit();
}

// Check for HTTP_REFERER for basic security
if (!isset($_SERVER['HTTP_REFERER'])) {
    header("location:" . SITE_URL . "/basic/accessdenied.php");
    exit();
}


//Check whether the session variable ERP_SESS_ID is present or not
if (!isset($_SESSION['ERP_SESS_ID']) || (trim($_SESSION['ERP_SESS_ID']) == '')) {

    if (
        !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest'
    ) {
        echo json_encode([
            "status" => "session_expired"
        ]);
        exit();
    }
    header("location:" . SITE_URL . "/index.php?msg=3");
    exit();
}

if (!isset($_SERVER['HTTP_REFERER'])) {
    // unset($_SESSION['ERP_SESS_ID']);
    // unset($_SESSION['ERP_SESS_USER']);
    // unset($_SESSION['ERP_SESS_USERTYPE']);
    // session_destroy();
    // redirect them to your desired location
    header("location:" . SITE_URL . "/basic/accessdenied.php");
    // 	echo "<script>window.location.href='".SITE_URL."/basic/accessdenied.php';</script>";
    exit();
}
