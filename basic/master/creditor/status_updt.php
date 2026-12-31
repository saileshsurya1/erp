<?php
function Set_status_details($con, $history_table_fk_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg, $remarks, $type, $ip_address, $apstatus, $apprvstageno, $group_id)
{
    $entry_date = date('Y-m-d H:i:s');
    $history_table_fk_id = intval($history_table_fk_id);
    $sessionid = intval($sessionid);
    $msg_esc = mysqli_real_escape_string($con, (string)$msg);
    $remarks_esc = mysqli_real_escape_string($con, (string)$remarks);
    $type_esc = mysqli_real_escape_string($con, (string)$type);
    $ip_esc = mysqli_real_escape_string($con, (string)$ip_address);
    $hist_status = ($apstatus !== null && $apstatus !== '') ? mysqli_real_escape_string($con, (string)$apstatus) : mysqli_real_escape_string($con, (string)$nstatus);
    $hist_stage = ($apprvstageno !== null && $apprvstageno !== '') ? mysqli_real_escape_string($con, (string)$apprvstageno) : mysqli_real_escape_string($con, (string)$stage_no);
    $nstatus_esc = mysqli_real_escape_string($con, (string)$nstatus);
    $stage_esc = mysqli_real_escape_string($con, (string)$stage_no);

    if ($status_table != "" && $approve_culumn != "") {
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='" . $nstatus_esc . "', stage_no='" . $stage_esc . "' WHERE id = " . $history_table_fk_id;
        $sqldt = mysqli_query($con, $querydt);
        if (!$sqldt) {
            return 2;
        }
    }

   
    $group_id_val = intval($group_id);
    $query1 = "INSERT INTO `$appr_dtl_table` (`parent_id`,`message`,`created_at`,`created_by`,`remarks`,`stage_no`,`act_status`,`type`,`table_name`, `ip_address`, `group_id`)VALUES('$history_table_fk_id', '$msg_esc', '$entry_date', '$sessionid', '$remarks_esc', '$hist_stage','$hist_status', '$type_esc', '$status_table', '$ip_esc', '$group_id_val')";
    
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}

function Set_status_hold_details($con, $history_table_fk_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $hold_days, $hold_end_date, $msg, $remarks, $type, $ip_address, $group_id)
{
    $entry_date = date('Y-m-d H:i:s');
    $history_table_fk_id = intval($history_table_fk_id);
    $sessionid = intval($sessionid);
    $hold_days = intval($hold_days);
    $msg_esc = mysqli_real_escape_string($con, (string)$msg);
    $remarks_esc = mysqli_real_escape_string($con, (string)$remarks);
    $type_esc = mysqli_real_escape_string($con, (string)$type);
    $ip_esc = mysqli_real_escape_string($con, (string)$ip_address);
    $nstatus_esc = mysqli_real_escape_string($con, (string)$nstatus);
    $stage_esc = mysqli_real_escape_string($con, (string)$stage_no);

    if ($status_table != "" && $approve_culumn != "") {
        if ($nstatus == 4) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus_esc',stage_no='$stage_esc' WHERE id = " . $history_table_fk_id;
            $sqldt = mysqli_query($con, $querydt);
            if (!$sqldt) {
                return 2;
            }
        }
    }
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    
    $group_id_val = intval($group_id);
    $query1 = "INSERT INTO `$appr_dtl_table` (`parent_id`, `message`, `hold_days`, `created_at`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `act_status`, `type`, `table_name`, `ip_address`, `group_id`) VALUES ('$history_table_fk_id', '$msg_esc', '$hold_days', '$entry_date', '$hold_end_date', '$sessionid', '$remarks_esc', '$stage_esc','$nstatus_esc','$type_esc','$status_table', '$ip_esc', '$group_id_val')";
   
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
function Set_status_release_details($con, $history_table_fk_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg, $remarks, $type, $ip_address, $group_id)
{
    $entry_date = date('Y-m-d H:i:s');
    $history_table_fk_id = intval($history_table_fk_id);
    $sessionid = intval($sessionid);
    $msg_esc = mysqli_real_escape_string($con, (string)$msg);
    $remarks_esc = mysqli_real_escape_string($con, (string)$remarks);
    $type_esc = mysqli_real_escape_string($con, (string)$type);
    $ip_esc = mysqli_real_escape_string($con, (string)$ip_address);
    $nstatus_esc = mysqli_real_escape_string($con, (string)$nstatus);
    $stage_esc = mysqli_real_escape_string($con, (string)$stage_no);

    if ($stage_no == 0) {
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='0',`stage_no`='$stage_esc' WHERE id = " . $history_table_fk_id;
    } else {
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='2' WHERE id = " . $history_table_fk_id;
    }
    $sqldt = mysqli_query($con, $querydt);
    if (!$sqldt) {
        return 2;
    }
    $group_id_val = intval($group_id);
    $query1 = "INSERT INTO `$appr_dtl_table` (`parent_id`,`message`,`created_at`,`created_by`,`remarks`,`stage_no`,`act_status`,`type`,`table_name`, `ip_address`, `group_id`)VALUES('$history_table_fk_id', '$msg_esc', '$entry_date', '$sessionid', '$remarks_esc', '$stage_esc', '$nstatus_esc', '$type_esc', '$status_table', '$ip_esc', '$group_id_val')";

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
function Set_status_recheck_details($con, $history_table_fk_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg, $remarks, $type, $ip_address, $group_id)
{
    $entry_date = date('Y-m-d H:i:s');
    $history_table_fk_id = intval($history_table_fk_id);
    $sessionid = intval($sessionid);
    $msg_esc = mysqli_real_escape_string($con, (string)$msg);
    $remarks_esc = mysqli_real_escape_string($con, (string)$remarks);
    $type_esc = mysqli_real_escape_string($con, (string)$type);
    $ip_esc = mysqli_real_escape_string($con, (string)$ip_address);
    $nstatus_esc = mysqli_real_escape_string($con, (string)$nstatus);
    $stage_esc = mysqli_real_escape_string($con, (string)$stage_no);

    $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus_esc',`stage_no`='$stage_esc' WHERE id = " . $history_table_fk_id;
    $sqldt = mysqli_query($con, $querydt);
    if (!$sqldt) {
        return 2;
    }

    $group_id_val = intval($group_id);
    $query1 = "INSERT INTO `$appr_dtl_table` (`parent_id`,`message`,`created_at`,`created_by`,`remarks`,`stage_no`,`act_status`,`type`,`table_name`, `ip_address`, `group_id`)VALUES('$history_table_fk_id', '$msg_esc', '$entry_date', '$sessionid', '$remarks_esc', '$stage_esc', '$nstatus_esc', '$type_esc', '$status_table', '$ip_esc', '$group_id_val')";

    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
//  end sailesh 21-12-26
