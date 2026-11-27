<?php
require_once('../../config.php');

$vendor_id = isset($_GET['id']) ? mysqli_real_escape_string($con, $_GET['id']) : '';
$action = isset($_GET['action']) ? $_GET['action'] : '';

if (empty($vendor_id)) {
    die("Invalid Vendor ID");
}

$message = '';
if ($action == 'enable') {
    $login_stat = 1;
    $query = "UPDATE `prj_vendor` SET `login_stat` = '$login_stat' WHERE `id` = '$vendor_id'";
    $message = "Login has been enabled successfully.";
} elseif ($action == 'disable') {
    $login_stat = 0; // Disable login
    $query = "UPDATE `prj_vendor` SET `login_stat` = '$login_stat' WHERE `id` = '$vendor_id'";
    $message = "Login has been disabled successfully.";
} elseif ($action == 'generate') {
    $login_id = time();
    $raw_password = 'password';
    $login_pass = hash_hmac('sha512', $raw_password, 'surya');
    $login_stat = 1;
    $query = "UPDATE `prj_vendor` SET `login_id` = '$login_id', `login_pass` = '$login_pass', `login_stat` = '$login_stat' WHERE `id` = '$vendor_id'";
    
    // refresh code
    $menu_qry = mysqli_query($con,"SELECT * FROM `tbl_vendor_menulist`");
    $menu_ft = mysqli_fetch_all($menu_qry, MYSQLI_ASSOC);


    $dept_qry = mysqli_query($con,"SELECT * FROM `prj_vendor` WHERE `status` = '1'");
    $dept_ft = mysqli_fetch_all($dept_qry, MYSQLI_ASSOC);

    $createdOn = date('Y-m-d H:i:s');

    foreach($dept_ft as $vendor){
        foreach($menu_ft as $menu){

        $sql = "SELECT COUNT(menu_acc_id) AS Count FROM tbl_vendor_menu_acc 
        WHERE menu_id = '".$menu['id']."' AND vendor_id = '".$vendor['id']."'";
        $qry = mysqli_query($con,$sql);
        $fetch = mysqli_fetch_object($qry);
        echo $fetch->Count;
        if($fetch->Count == 0){

            echo $insertSql = "INSERT INTO `tbl_vendor_menu_acc`(`menu_id`, `vendor_id`, `accessType`, `created_on`, `created_by`) 
            VALUES ('".$menu['id']."','".$vendor['id']."','no','".$createdOn."','605')";
            echo '<br>';
            mysqli_query($con, $insertSql);
        }
        }
    }
    //refresh code end
    
    
    $message = "Login ID and Password have been generated successfully.";
}elseif ($action == 'reset') {
    $raw_password1 = 'password';
    $login_pass1 = hash_hmac('sha512', $raw_password1, 'surya');
    $query = "UPDATE `prj_vendor` SET  `login_pass` = '$login_pass1' WHERE `id` = '$vendor_id'";
    $message = "Login ID and Password have been reset successfully.";
} else {
    die("Invalid action");
}

if (mysqli_query($con, $query)) {
    echo "<script>alert('$message'); window.location.href='mng_crdtr_vendor.php';</script>";
} else {
    $error_message = "Failed to update: " . mysqli_error($con);
    echo "<script>alert('$error_message'); window.location.href='mng_crdtr_vendor.php';</script>";
}
?>