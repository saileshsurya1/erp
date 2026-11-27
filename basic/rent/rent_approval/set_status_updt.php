<?php
require_once(__DIR__ . '/../../config.php');

// dynamic approval functionality
function approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $hstatus, $hstage, $apprvgroupid)
{
    $created_at = date('Y-m-d H:i:s');

    if ($main_table != "" && $approve != "") {
        $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $result);

        if ($sqldt) {
            $sql = "INSERT INTO `$details_table`( `rent_req_id`,`message`, `hold_days`, `created_on`, `approved_by`, `remark`, `stage_no`,`hold_end_date`,`check_status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$hstage','0000-00-00','$hstatus','$apprvgroupid','$ip_address')";

            $sql_query = mysqli_query($con, $sql);
            return $sql_query ? 1 : 2;
        }
    }
    return 2;
}

function hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address, $group_id)
{
    $created_at = date('Y-m-d H:i:s');
    if ($main_table != "" && $approve != "") {
        if ($status == 4) {
            $result = "UPDATE `$main_table` SET `$approve`='$status' WHERE id = " . $parent_id . "";
            mysqli_query($con, $result);
        }
    }
    $hold_end_date = date('Y-m-d', strtotime("+" . (int) $hold_days . " days"));
    $sql = "INSERT INTO `$details_table`( `rent_req_id`,`stage_name`, `message`, `hold_days`, `created_on`, `approved_by`, `remark`, `stage_no`, `hold_end_date`, `check_status`,`group_id`,`ip_address`) VALUES('$parent_id','0','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status','$group_id','$ip_address')";
    $sql_query = mysqli_query($con, $sql);
    return $sql_query ? 1 : 2;
}

function release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel, $group_id)
{
    $created_at = date('Y-m-d H:i:s');
    if ($updatestage_no == 0) {
        $result = "UPDATE `$main_table` SET `$approve`='0', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
    } else {
        $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $parent_id . "";
    }
    $sqldt = mysqli_query($con, $result);
    if (!$sqldt) {
        return 2;
    }

    // release history row is marked 95 (same for parallel and normal stage)
    $sql = "INSERT INTO `$details_table`( `rent_req_id`, `message`,`hold_days`, `created_on`, `approved_by`, `remark`, `stage_no`,`hold_end_date`, `check_status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$group_id','$ip_address')";
    $sql_query = mysqli_query($con, $sql);
    if (!$sql_query) {
        return 2;
    }

    // old hold rows of this request are closed (4 -> 96)
    $expnmsg_sql = "UPDATE $details_table SET check_status ='96' WHERE rent_req_id = '" . $parent_id . "' AND check_status= 4";
    return mysqli_query($con, $expnmsg_sql) ? 1 : 2;
}

function recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $group_id)
{
    $created_at = date('Y-m-d H:i:s');
    $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
    if (!mysqli_query($con, $result)) {
        return 2;
    }
    $sql = "INSERT INTO `$details_table`(`rent_req_id`, `message`,`hold_days`, `created_on`, `approved_by`, `remark`, `stage_no`,`hold_end_date`, `check_status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','$status','$group_id','$ip_address')";
    $sql_query = mysqli_query($con, $sql);
    return $sql_query ? 1 : 2;
}

function getStatusForActionValue($con, $actionValue, $stage_no = null)
{
    switch ($actionValue) {
        case 'Reject':
            return 6;
        case 'Release':
            return 2;
        case 'Recheck':
            return 3;
        case 'Hold':
            return 4;
        default:
            return 0;
    }
}

function getUserIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}
?>