<?php
require_once('../../../config.php'); 

function Set_status_details($con, $crt_court_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg, $remarks, $ip_address, $deviceID)
{
    $entry_date = date('Y-m-d H:i:s');
    if ($status_table != "" && $approve_culumn != "") {
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage_no='$stage_no' WHERE id = " . $crt_court_id . "";
        $sqldt = mysqli_query($con, $querydt);
    }
    $query1 = "INSERT INTO `$appr_dtl_table` (`crt_court_id`,`message`,`created_on`,`created_by`,`remarks`,`stage_no`,`check_status`, `ip_address`, `device_id`)VALUES('$crt_court_id', '$msg', '$entry_date', '$sessionid', '$remarks', '$stage_no', '$nstatus', '$ip_address', '$deviceID')";
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
function Set_status_hold_details($con, $crt_court_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $hold_days, $hold_end_date, $msg, $remarks, $ip_address, $deviceID)
{
    $entry_date = date('Y-m-d H:i:s');
    if ($status_table != "" && $approve_culumn != "") {
        if ($nstatus == 4) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage_no='$stage_no' WHERE id = " . $crt_court_id . "";
            $sqldt = mysqli_query($con, $querydt);
        }
    }
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    $query1 = "INSERT INTO `$appr_dtl_table` (`crt_court_id`, `message`, `hold_days`, `created_on`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `check_status`, `ip_address`, `device_id`) VALUES ('$crt_court_id', '$msg', '$hold_days', '$entry_date', '$hold_end_date', '$sessionid', '$remarks', '$stage_no','$nstatus', '$ip_address', '$deviceID')";
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
function Set_status_release_details($con, $crt_court_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg, $remarks, $ip_address, $deviceID)
{
    $entry_date = date('Y-m-d H:i:s');
    if ($stage_no == 0) {
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='0',`stage_no`='$stage_no' WHERE id = " . $crt_court_id . "";
    } else {
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='2' WHERE id = " . $crt_court_id . "";
    }
    $sqldt = mysqli_query($con, $querydt);
    $query1 = "INSERT INTO `$appr_dtl_table` (`crt_court_id`,`message`,`created_on`,`created_by`,`remarks`,`stage_no`,`check_status`, `ip_address`, `device_id`)VALUES('$crt_court_id', '$msg', '$entry_date', '$sessionid', '$remarks', '$stage_no', '$nstatus', '$ip_address', '$deviceID')";
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
function Set_status_recheck_details($con, $crt_court_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg, $remarks, $ip_address, $deviceID)
{
    $entry_date = date('Y-m-d H:i:s');
    $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage_no='$stage_no' WHERE id = " . $crt_court_id . "";
    $sqldt = mysqli_query($con, $querydt);
    $query1 = "INSERT INTO `$appr_dtl_table` (`crt_court_id`,`message`,`created_on`,`created_by`,`remarks`,`stage_no`,`check_status`, `ip_address`, `device_id`)VALUES('$crt_court_id', '$msg', '$entry_date', '$sessionid', '$remarks', '$stage_no', $nstatus, '$ip_address', '$deviceID')";
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
