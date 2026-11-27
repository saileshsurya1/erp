<?php 
require_once('../../auth.php');
require_once('../../config.php');

    $accnum = mysqli_real_escape_string($con, $_POST['selectedAccount']);
    $sql = mysqli_query($con,"SELECT * FROM `fin_dyanamic_payment_mode` WHERE `status`='1'");

    $payment_modes = [];
    while ($row = mysqli_fetch_assoc($sql)) {
       $payment_modes[] = $row; // Store each mode in an array
    }
    echo json_encode($payment_modes); // Return JSON response
    ?>

                