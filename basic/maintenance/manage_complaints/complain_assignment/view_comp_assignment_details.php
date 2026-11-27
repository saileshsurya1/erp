<?php
require_once('../../../auth.php');
require_once('../../../config.php');

// Dynamic approval Functionality

function hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address, $group_id = '',$main_approved_by) {
    $created_at = date('Y-m-d H:i:s');
    
    if ($main_table != "" && $approve != "") {
        if ($status == 4) {
            $result = "UPDATE `$main_table` SET `$approve`='$status',`$approved_by`='$sessionid' WHERE id = " . $parent_id;
            $sqldt = mysqli_query($con, $result);
        }
    }
    
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    
    $sql = "INSERT INTO `$details_table` (`assign_id`, `approve_by`,`dtlmsg`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`, `hold_days`, `hold_end_date`" . ($group_id != '' ? ", `group_id`" : "") . ") VALUES('$parent_id','$sessionid','$msg','$created_at','$status','$remark','$updatestage_no','$ip_address','$hold_days','$hold_end_date'" . ($group_id != '' ? ",'$group_id'" : "") . ")";
    
    $sql_query = mysqli_query($con, $sql);
    
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}

function release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel = 0, $group_id = '',$main_approved_by) {
    $created_at = date('Y-m-d H:i:s');
    
    if ($updatestage_no == 0) {
        $result = "UPDATE `$main_table` SET `$approve`='0', `apprv_stage`='$updatestage_no',`$approved_by`='$sessionid' WHERE id = " . $parent_id;
    } else {
        $result = "UPDATE `$main_table` SET `$approve`='2',`$approved_by`='$sessionid' WHERE id = " . $parent_id;
    }
    
    $sqldt = mysqli_query($con, $result);
    
    if ($sqldt) {
        $sql = "INSERT INTO `$details_table` (`assign_id`, `approve_by`,`dtlmsg`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`" . ($group_id != '' ? ", `group_id`" : "") . ") VALUES ('$parent_id','$sessionid','$msg','$created_at','95','$remark','$updatestage_no','$ip_address'" . ($group_id != '' ? ",'$group_id'" : "") . ")";
        
        $sql_query = mysqli_query($con, $sql);
        
        if ($sql_query) {
            $expnmsg_sql = "UPDATE `$details_table` SET `status`='96',`$approved_by`='$sessionid' WHERE `assign_id` = '" . $parent_id . "' AND `status`= '4'";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            
            if ($sql_query5) {
                return 1;
            } else {
                return 2;
            }
        }
    }
    
    return 2;
}

function recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $group_id = '',$main_approved_by) {
    $created_at = date('Y-m-d H:i:s');
    
    $result = "UPDATE `$main_table` SET `$approve`='$status', `apprv_stage`='$updatestage_no',`$approved_by`='$sessionid' WHERE id = " . $parent_id;
    $sqldt = mysqli_query($con, $result);
    
    if ($sqldt) {
        $sql = "INSERT INTO `$details_table` (`assign_id`, `approve_by`,`dtlmsg, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`" . ($group_id != '' ? ", `group_id`" : "") . ") VALUES ('$parent_id','$sessionid','$msg','$created_at','$status','$remark','$updatestage_no','$ip_address'" . ($group_id != '' ? ",'$group_id'" : "") . ")";
        
        $sql_query = mysqli_query($con, $sql);
        
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }
    
    return 2;
}

function getStatusForActionValue($con, $actionValue, $stage_no = '') {
    switch ($actionValue) {
        case 'Reject':
        case 'Rejected':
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

function getUserIpAddr() {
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