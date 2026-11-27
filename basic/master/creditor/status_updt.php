<?php
function Set_status_details($con, $history_table_fk_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg, $remarks, $type, $ip_address)
{
    $entry_date = date('Y-m-d H:i:s');
    if ($status_table != "" && $approve_culumn != "") {
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='" . $nstatus . "', stage_no='" . $stage_no . "' WHERE id = " . $history_table_fk_id . "";
        $sqldt = mysqli_query($con, $querydt);
    }
    $query1 = "INSERT INTO `$appr_dtl_table` (`parent_id`,`message`,`created_at`,`created_by`,`remarks`,`stage_no`,`act_status`,`type`,`table_name`, `ip_address`)VALUES('$history_table_fk_id', '$msg', '$entry_date', '$sessionid', '$remarks', '$stage_no','$nstatus', '$type', '$status_table', '$ip_address')";
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}

function Set_status_hold_details($con, $history_table_fk_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $hold_days, $hold_end_date, $msg, $remarks, $type, $ip_address)
{
    $entry_date = date('Y-m-d H:i:s');
    if ($status_table != "" && $approve_culumn != "") {
        if ($nstatus == 4) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage_no='$stage_no' WHERE id = " . $history_table_fk_id . "";
            $sqldt = mysqli_query($con, $querydt);
        }
    }
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    $query1 = "INSERT INTO `$appr_dtl_table` (`parent_id`, `message`, `hold_days`, `created_at`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `act_status`, `type`, `table_name`, `ip_address`) VALUES ('$history_table_fk_id', '$msg', '$hold_days', '$entry_date', '$hold_end_date', '$sessionid', '$remarks', '$stage_no','$nstatus','$type','$status_table', '$ip_address')";
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
function Set_status_release_details($con, $history_table_fk_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg, $remarks, $type, $ip_address)
{
    $entry_date = date('Y-m-d H:i:s');
    if ($stage_no == 0) {
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='0',`stage_no`='$stage_no' WHERE id = " . $history_table_fk_id . "";
    } else {
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='2' WHERE id = " . $history_table_fk_id . "";
    }
    $sqldt = mysqli_query($con, $querydt);
    if (!$sqldt) {
        return 2;
    }
    $query1 = "INSERT INTO `$appr_dtl_table` (`parent_id`,`message`,`created_at`,`created_by`,`remarks`,`stage_no`,`act_status`,`type`,`table_name`, `ip_address`)VALUES('$history_table_fk_id', '$msg', '$entry_date', '$sessionid', '$remarks', '$stage_no', '$nstatus', '$type', '$status_table', '$ip_address')";
    $sql_query = mysqli_query($con, $query1);
    if (!$sql_query) {
        return 2;
    }

    //Santosh
    $query2 = mysqli_query($con, "UPDATE `$appr_dtl_table` SET `act_status`='96' WHERE `parent_id`='$history_table_fk_id' AND `act_status`='4'");

    if (!$query2) {
        return 2;
    }

    return 1;
}
function Set_status_recheck_details($con, $history_table_fk_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg, $remarks, $type, $ip_address)
{
    $entry_date = date('Y-m-d H:i:s');
    $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',`stage_no`='$stage_no' WHERE id = " . $history_table_fk_id . "";
    $sqldt = mysqli_query($con, $querydt);
    $query1 = "INSERT INTO `$appr_dtl_table` (`parent_id`,`message`,`created_at`,`created_by`,`remarks`,`stage_no`,`act_status`,`type`,`table_name`, `ip_address`)VALUES('$history_table_fk_id', '$msg', '$entry_date', '$sessionid', '$remarks', '$stage_no', $nstatus, '$type', '$status_table', '$ip_address')";
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
