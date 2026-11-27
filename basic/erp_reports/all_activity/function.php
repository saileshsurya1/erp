<?php

// function storeAllActivity($con, $module, $sub_module, $sub_sub_module, $sub_sub_module2, $module_dtls, $sts_dtls, $ip_address, $created_by)
// {
//     $module = mysqli_real_escape_string($con, $module);
//     $sub_module = mysqli_real_escape_string($con, $sub_module);
//     $sub_sub_module = mysqli_real_escape_string($con, $sub_sub_module);
//     $sub_sub_module2 = mysqli_real_escape_string($con, $sub_sub_module2);
//     $activity = mysqli_real_escape_string($con, $module_dtls);
//     $timestamp = date('Y-m-d H:i:s');
//     $sql = "INSERT INTO tbl_all_activity (emp_id, module, sub_module, sub_sub_module, sub_sub_module2, module_details, status_details, ip_address, status, created_on) VALUES ('$created_by', '$module', '$sub_module', '$sub_sub_module', '$sub_sub_module2', '$activity', '$sts_dtls', '$ip_address', '1', '$timestamp')";
//     return mysqli_query($con, $sql);
// }

function storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module = null, $sub_sub_module2 = null)
{
    $module = mysqli_real_escape_string($con, $module);
    $sub_module = mysqli_real_escape_string($con, $sub_module);
    $module_dtls = mysqli_real_escape_string($con, $module_dtls);

    // Optional fields
    $sub_sub_module = $sub_sub_module !== null ? "'" . mysqli_real_escape_string($con, $sub_sub_module) . "'" : "NULL";
    $sub_sub_module2 = $sub_sub_module2 !== null ? "'" . mysqli_real_escape_string($con, $sub_sub_module2) . "'" : "NULL";
    $timestamp = date('Y-m-d H:i:s');

    $sql = "INSERT INTO tbl_all_activity (emp_id, module, sub_module, sub_sub_module, sub_sub_module2, module_details, status_details, ip_address, status, created_on) VALUES ('$created_by','$module','$sub_module',$sub_sub_module,$sub_sub_module2,'$module_dtls','$sts_dtls','$ip_address','1','$timestamp')";
    return mysqli_query($con, $sql);
}
