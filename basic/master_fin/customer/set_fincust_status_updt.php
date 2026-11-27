<?php
function Set_status_details($con, $fin_cust_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg, $remarks, $ip_address)
{
    $entry_date = date('Y-m-d H:i:s');
    if ($status_table != "" && $approve_culumn != "") {
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage_no='$stage_no' WHERE id = " . $fin_cust_id . "";
        $sqldt = mysqli_query($con, $querydt);
    }
    $query1 = "INSERT INTO `$appr_dtl_table` (`fin_cust_id`,`message`,`created_at`,`created_by`,`remarks`,`stage_no`,`act_status`, `ip_address`)VALUES('$fin_cust_id', '$msg', '$entry_date', '$sessionid', '$remarks', '$stage_no', '$nstatus', '$ip_address')";
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
function Set_status_hold_details($con, $fin_cust_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $hold_days, $hold_end_date, $msg, $remarks, $ip_address)
{
    $entry_date = date('Y-m-d H:i:s');
    if ($status_table != "" && $approve_culumn != "") {
        if ($nstatus == 4) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage_no='$stage_no' WHERE id = " . $fin_cust_id . "";
            $sqldt = mysqli_query($con, $querydt);
        }
    }
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    $query1 = "INSERT INTO `$appr_dtl_table` (`fin_cust_id`, `message`, `hold_days`, `created_at`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `act_status`, `ip_address`) VALUES ('$fin_cust_id', '$msg', '$hold_days', '$entry_date', '$hold_end_date', '$sessionid', '$remarks', '$stage_no','$nstatus', '$ip_address')";
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
function Set_status_release_details($con, $fin_cust_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg, $remarks, $ip_address)
{
    $entry_date = date('Y-m-d H:i:s');
    if ($stage_no == 0) {
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='0',`stage_no`='$stage_no' WHERE id = " . $fin_cust_id . "";
    } else {
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='2' WHERE id = " . $fin_cust_id . "";
    }
    $sqldt = mysqli_query($con, $querydt);
    $query1 = "INSERT INTO `$appr_dtl_table` (`fin_cust_id`,`message`,`created_at`,`created_by`,`remarks`,`stage_no`,`act_status`, `ip_address`)VALUES('$fin_cust_id', '$msg', '$entry_date', '$sessionid', '$remarks', '$stage_no', '$nstatus', '$ip_address')";
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
function Set_status_recheck_details($con, $fin_cust_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg, $remarks, $ip_address)
{
    $entry_date = date('Y-m-d H:i:s');
    $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage_no='$stage_no' WHERE id = " . $fin_cust_id . "";
    $sqldt = mysqli_query($con, $querydt);
    $query1 = "INSERT INTO `$appr_dtl_table` (`fin_cust_id`,`message`,`created_at`,`created_by`,`remarks`,`stage_no`,`act_status`, `ip_address`)VALUES('$fin_cust_id', '$msg', '$entry_date', '$sessionid', '$remarks', '$stage_no', $nstatus, '$ip_address')";
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
