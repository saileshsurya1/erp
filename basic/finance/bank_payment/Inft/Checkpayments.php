<?php
require_once('../../../auth.php');
require_once('../../../config.php');
global $con;
// Enable error reporting during debugging (optional)
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (isset($_POST['action']) && $_POST['action'] === 'checkPaymentStatus' && $_POST['reqfor'] !='HR') {

    // ✅ Ensure both required fields are present and not empty
    if (empty($_POST['rqNumber']) || empty($_POST['reqfor'])) {
        echo 'Error';
        exit;
    }

    $reqNumber = mysqli_real_escape_string($con, $_POST['rqNumber']);
    $reqfor    = mysqli_real_escape_string($con, $_POST['reqfor']);
    if($reqfor !='HR'){
        // Query
        $res = mysqli_query($con, "SELECT COUNT(id) AS cnt FROM fin_online_payment_details  WHERE request_number = '$reqNumber'   AND request_for = '$reqfor' ");
    
        if ($res && $row = mysqli_fetch_object($res)) {
            echo $row->cnt; // return 0 or >0
        } else {
            echo 'Error'; // Query failed or unexpected
        }  
    }
    
}else if($_POST['reqfor'] =='HR'){
    echo 0; // Invalid action
}else {
    echo 'Error'; //Invalid action
}
