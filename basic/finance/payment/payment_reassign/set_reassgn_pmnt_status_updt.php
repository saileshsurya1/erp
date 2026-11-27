<?php
require_once('../../../config.php');

//dynamic appraval Functionality
function approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $hstatus, $hstage, $deviceID)
{
    $created_at = date('Y-m-d H:i:s');

    if ($main_table != "" && $approve != "") {
        $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $result);
        if ($sqldt) {

            $sql = "INSERT INTO `$details_table`(`payment_id`, `message`, `approve_by`, `created_on`, `check_status`, `stage_no`, `remarks`, `ip_address`, `device_id`) VALUES ('$parent_id','$msg','$sessionid','$created_at','$hstatus','$hstage','$remark','$ip_address', '$deviceID')";

            $sql_query = mysqli_query($con, $sql);
            if ($sql_query) {
                return 1;
            } else {
                return 2;
            }
        }
    }
}
function hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address, $deviceID)
{
    $created_at = date('Y-m-d H:i:s');
    if ($main_table != "" && $approve != "") {
        if ($status == 4) {
            $result = "UPDATE `$main_table` SET `$approve`='$status' WHERE id = " . $parent_id . "";
            $sqldt = mysqli_query($con, $result);
        }
    }
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));

    $sql = "INSERT INTO `$details_table`(`payment_id`, `message`, `hold_days`, `hold_end_date`, `approve_by`, `created_on`, `check_status`, `stage_no`, `remarks`, `ip_address`, `device_id`) VALUES ('$parent_id', '$msg', '$hold_days', '$hold_end_date', '$sessionid', '$created_at', '$status', '$updatestage_no', '$remark', '$ip_address', '$deviceID')";
    $sql_query = mysqli_query($con, $sql);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}

function release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel, $deviceID)
{
    $created_at = date('Y-m-d H:i:s');
    if ($updatestage_no == 0) {
        $result = "UPDATE `$main_table` SET `$approve`='0', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
    } else {
        $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $parent_id . "";
    }
    $sqldt = mysqli_query($con, $result);
    if ($sqldt) {
        if ($updatestage_no == 0) {
            if ($is_parallel == '1') {

                $sql = "INSERT INTO `$details_table`(`payment_id`, `message`, `hold_days`, `hold_end_date`, `approve_by`, `created_on`, `check_status`, `stage_no`, `remarks`, `ip_address`, `device_id`) VALUES ('$parent_id', '$msg', '0','0000-00-00', '$sessionid', '$created_at', '95', '$updatestage_no', '$remark', '$ip_address', '$deviceID')";
            } else {

                $sql = "INSERT INTO `$details_table`(`payment_id`, `message`, `hold_days`, `hold_end_date`, `approve_by`, `created_on`, `check_status`, `stage_no`, `remarks`, `ip_address`, `device_id`) VALUES ('$parent_id', '$msg', '0','0000-00-00', '$sessionid', '$created_at', '95', '$updatestage_no', '$remark', '$ip_address', '$deviceID')";
            }
        } else {
            if ($is_parallel == '1') {

                $sql = "INSERT INTO `$details_table`(`payment_id`, `message`, `hold_days`, `hold_end_date`, `approve_by`, `created_on`, `check_status`, `stage_no`, `remarks`, `ip_address`, `device_id`) VALUES ('$parent_id', '$msg', '0','0000-00-00', '$sessionid', '$created_at', '95', '$updatestage_no', '$remark', '$ip_address', '$deviceID')";
            } else {

                $sql = "INSERT INTO `$details_table`(`payment_id`, `message`, `hold_days`, `hold_end_date`, `approve_by`, `created_on`, `check_status`, `stage_no`, `remarks`, `ip_address`, `device_id`) VALUES ('$parent_id', '$msg', '0','0000-00-00', '$sessionid', '$created_at', '95', '$updatestage_no', '$remark', '$ip_address', '$deviceID')";
            }
        }
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            $expnmsg_sql =  "UPDATE $details_table SET `check_status` ='96'  WHERE `payment_id` = '" . $parent_id . "' AND `check_status`= 4";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            if ($sql_query5) {
                return 1;
            } else {
                return 2;
            }
        }
    }
}

function recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $deviceID)
{
    $created_at = date('Y-m-d H:i:s');
    $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
    $sqldt = mysqli_query($con, $result);

    $sql = "INSERT INTO `$details_table`(`payment_id`, `message`, `hold_days`, `hold_end_date`, `approve_by`, `created_on`, `check_status`, `stage_no`, `remarks`, `ip_address`, `device_id`) VALUES ('$parent_id', '$msg', '0','0000-00-00', '$sessionid', '$created_at', '$status', '$updatestage_no', '$remark', '$ip_address', '$deviceID')";

    $sql_query = mysqli_query($con, $sql);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}


function getStatusForActionValue($con, $actionValue, $stage_no)
{
    switch ($actionValue) {
        case 'Reject':
            return 6;
            break;
        case 'Release':
            return 2;
            break;
        case 'Recheck':
            return 3;
            break;
        case 'Hold':
            return 4;
            break;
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


