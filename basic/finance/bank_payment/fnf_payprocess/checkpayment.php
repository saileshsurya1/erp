<?php
require_once('../../../auth.php');
require_once('../../../config.php');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
if (isset($_POST['action']) && $_POST['action'] === 'checkPaymentStatus') { 
    if (empty($_POST['rqNumber'])) {
        echo 'Error';
        exit;
    }

    $reqNumber = mysqli_real_escape_string($con, $_POST['rqNumber']);
    //echo"$reqNumber";exit();
    $res = mysqli_query($con, "SELECT COUNT(id) AS cnt FROM fin_online_payment_details WHERE request_number = '$reqNumber' ");
    if ($res && $row = mysqli_fetch_object($res)) {
        echo $row->cnt;
    } else {
        echo 'Error';
    }
} else {
    echo 'Error';
}