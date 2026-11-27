<?php
require_once('../../../config.php');

function approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $hstatus, $hstage, $apprvgroupid, $req_parent_id)
{
    $created_at = date('Y-m-d H:i:s');
    if ($main_table != "" && $approve != "") {
        if ($status == 1) {
            $result = "UPDATE `$main_table` SET `$approve`='$status', current_aprvl_stage='$updatestage_no' , status = '1' WHERE id = " . $parent_id . "";
        } else {
            $result = "UPDATE `$main_table` SET `$approve`='$status', current_aprvl_stage='$updatestage_no' WHERE id = " . $parent_id . "";
        }

        $sqldt = mysqli_query($con, $result);

        if ($sqldt) {
            $sql = "INSERT INTO `$details_table`( `payreqid`,`allpayreqid`,`reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`payreq_status`,`group_id`,`ipaddress`) 
                VALUES('$req_parent_id','$parent_id','$msg','0','$created_at','$sessionid','$remark','$hstage','0000-00-00','$hstatus','$apprvgroupid','$ip_address')";

            $sql_query = mysqli_query($con, $sql);
            if ($sql_query) {
                return 1;
            } else {
                return 2;
            }
        }
    }
}
function hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address, $group_id, $req_parent_id)
{
    $created_at = date('Y-m-d H:i:s');
    if ($main_table != "" && $approve != "") {
        if ($status == 4) {
            $result = "UPDATE `$main_table` SET `$approve`='$status' WHERE id = " . $parent_id . "";
            $sqldt = mysqli_query($con, $result);
        }
    }
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    $sql = "INSERT INTO `$details_table`( `payreqid`,`allpayreqid`,`reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`payreq_status`,`group_id`,`ipaddress`) VALUES('$req_parent_id','$parent_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status','$group_id','$ip_address')";
    $sql_query = mysqli_query($con, $sql);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}

function release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel, $group_id, $req_parent_id)
{
    $created_at = date('Y-m-d H:i:s');
    if ($updatestage_no == 0) {
        $result = "UPDATE `$main_table` SET `$approve`='0', current_aprvl_stage='$updatestage_no' WHERE id = " . $parent_id . "";
    } else {
        $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $parent_id . "";
    }
    $sqldt = mysqli_query($con, $result);
    if ($sqldt) {
        $sql = "INSERT INTO `$details_table`(`payreqid`,`allpayreqid`,`reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`payreq_status`,`group_id`,`ipaddress`) VALUES('$req_parent_id','$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$group_id','$ip_address')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            $expnmsg_sql =  "UPDATE $details_table SET payreq_status ='96'  WHERE payreqid = '" . $req_parent_id . "' AND payreq_status= 4";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            if ($sql_query5) {
                return 1;
            } else {
                return 2;
            }
        }
    }
}

function recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $group_id, $req_parent_id)
{
    $created_at = date('Y-m-d H:i:s');
    $result = "UPDATE `$main_table` SET `$approve`='$status',current_aprvl_stage='$updatestage_no' WHERE id = " . $parent_id . "";
    $sqldt = mysqli_query($con, $result);
    $sql = "INSERT INTO `$details_table`(`payreqid`,`allpayreqid`,`reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`payreq_status`,`group_id`,`ipaddress`) VALUES('$req_parent_id','$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','$status','$group_id','$ip_address')";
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
