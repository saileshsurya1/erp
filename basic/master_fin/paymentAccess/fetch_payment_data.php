<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include('../../workflownotif.php');
    include('../../approvalmatrixfunction.php');
    include "Rentfunctions.php";

    $id = $_GET['id'];
    // Fetch payment data by ID
    $fetchQuery = "SELECT `payment`, `employees`, `type` FROM `fin_payment_access` WHERE `id`='$id'";
    $fetchResult = mysqli_query($con, $fetchQuery);
    if (!$fetchResult) {
        echo json_encode(array('error' => 'Error fetching payment data: ' . mysqli_error($con)));
        exit;
    }
    $paymentData = mysqli_fetch_assoc($fetchResult);
    // Return the payment data in JSON format
    echo json_encode($paymentData);
?>
