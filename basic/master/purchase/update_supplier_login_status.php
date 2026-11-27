<?php
require_once('../../config.php');

$supplier_id = isset($_GET['id']) ? mysqli_real_escape_string($con, $_GET['id']) : '';
$action = isset($_GET['action']) ? $_GET['action'] : '';

if (empty($supplier_id)) {
    die("Invalid Supplier ID");
}

$message = '';
if ($action == 'enable') {
    $login_stat = 1;
    $query = "UPDATE `pur_supplier` SET `login_stat` = '$login_stat' WHERE `id` = '$supplier_id'";
    $message = "Login has been enabled successfully.";
} elseif ($action == 'disable') {
    $login_stat = 0; // Disable login
    $query = "UPDATE `pur_supplier` SET `login_stat` = '$login_stat' WHERE `id` = '$supplier_id'";
    $message = "Login has been disabled successfully.";
} elseif ($action == 'generate') {
    //echo "hii";exit;
    $login_id = time();
    $raw_password = 'password';
    $login_pass = hash_hmac('sha512', $raw_password, 'surya');
    $login_stat = 1;
    $query = "UPDATE `pur_supplier` SET `login_id` = '$login_id', `login_pass` = '$login_pass', `login_stat` = '$login_stat' WHERE `id` = '$supplier_id'";
    
    
    
    
    $message = "Login ID and Password have been generated successfully.";
}elseif ($action == 'reset') {
    $raw_password1 = 'password';
    $login_pass1 = hash_hmac('sha512', $raw_password1, 'surya');
    $query = "UPDATE `pur_supplier` SET  `login_pass` = '$login_pass1' WHERE `id` = '$supplier_id'";
    $message = "Login ID and Password have been reset successfully.";
} else {
    die("Invalid action");
}

if (mysqli_query($con, $query)) {
    echo "<script>alert('$message'); window.location.href='mng_supplier.php';</script>";
} else {
    $error_message = "Failed to update: " . mysqli_error($con);
    echo "<script>alert('$error_message'); window.location.href='mng_supplier.php';</script>";
}
?>