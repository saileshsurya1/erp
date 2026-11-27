<?php
include("../../config.php");    

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $module      = $_POST['module'];
    $sub_module  = $_POST['sub_module'];
    
    $sub_sub_module  = isset($_POST['sub_sub_module'])  ? $_POST['sub_sub_module'] : null;
    $sub_sub_module2 = isset($_POST['sub_sub_module2']) ? $_POST['sub_sub_module2'] : null;

    $module_dtls = $_POST['module_dtls'];
    $sts_dtls    = $_POST['sts_dtls'];
    $ip_address  = $_POST['ip_address'];
    $sessionid   = $_POST['sessionid'];

    $sql = "INSERT INTO tbl_all_activity (emp_id, module, sub_module, sub_sub_module, sub_sub_module2, module_details, status_details, ip_address, status, created_on) 
            VALUES (
                '".mysqli_real_escape_string($con, $sessionid)."',
                '".mysqli_real_escape_string($con, $module)."',
                '".mysqli_real_escape_string($con, $sub_module)."',
                '".mysqli_real_escape_string($con, $sub_sub_module)."',
                '".mysqli_real_escape_string($con, $sub_sub_module2)."',
                '".mysqli_real_escape_string($con, $module_dtls)."',
                '".mysqli_real_escape_string($con, $sts_dtls)."',
                '".mysqli_real_escape_string($con, $ip_address)."',
                '1',
                NOW()
            )";

    if (mysqli_query($con, $sql)) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($con)]);
    }
    exit;
}

echo json_encode(["status" => "invalid_request"]);
