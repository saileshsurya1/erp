<?php
    require_once('../../config.php');
    mysqli_report(MYSQLI_REPORT_OFF); // query fail hone par silent fatal crash na ho
    function gid_dm($con, $group_id) {
        if ($group_id === null || $group_id === '') {
            return 'NULL';
        }
        return "'" . mysqli_real_escape_string($con, $group_id) . "'";
    }

    // Approve / Reject dono ke liye use hota hai
    function approval_details_dm($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address,$hstatus,$hstage,$apprvgroupid){
        $created_at = date('Y-m-d H:i:s');
        $gid = gid_dm($con, $apprvgroupid);

        $result = "UPDATE `$main_table` SET `$approve`='" . mysqli_real_escape_string($con,$status) . "', `stage_no`='" . mysqli_real_escape_string($con,$updatestage_no) . "', `ip_address`='" . mysqli_real_escape_string($con,$ip_address) . "' WHERE id = " . (int)$parent_id;
        $sqldt = mysqli_query($con, $result);
        if (!$sqldt) { return false; }

        $sql = "INSERT INTO `$details_table`
                (`parent_id`,`message`,`hold_days`,`date`,`hold_end_date`,`approved_by`,`created_by`,`remark`,`stage_no`,`check_status`,`group_id`,`ip_address`,`status`)
                VALUES
                ('" . (int)$parent_id . "','" . mysqli_real_escape_string($con,$msg) . "','0','$created_at','$created_at','" . (int)$sessionid . "','" . (int)$sessionid . "','" . mysqli_real_escape_string($con,$remark) . "','" . mysqli_real_escape_string($con,$hstage) . "','" . mysqli_real_escape_string($con,$hstatus) . "',$gid,'" . mysqli_real_escape_string($con,$ip_address) . "','1')";

        $sql_query = mysqli_query($con, $sql);
        return $sql_query ? 1 : false;
    }

    function hold_details_dm($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$ip_address,$group_id){
        $created_at    = date('Y-m-d H:i:s');
        $hold_end_date = date('Y-m-d H:i:s', strtotime("+" . (int)$hold_days . " days"));
        $gid = gid_dm($con, $group_id);

        $result = "UPDATE `$main_table` SET `$approve`='" . mysqli_real_escape_string($con,$status) . "', `ip_address`='" . mysqli_real_escape_string($con,$ip_address) . "' WHERE id = " . (int)$parent_id;
        mysqli_query($con, $result);

        $sql = "INSERT INTO `$details_table`
                (`parent_id`,`stage_name`,`message`,`hold_days`,`date`,`hold_end_date`,`approved_by`,`created_by`,`remark`,`stage_no`,`check_status`,`group_id`,`ip_address`,`status`)
                VALUES
                ('" . (int)$parent_id . "','0','" . mysqli_real_escape_string($con,$msg) . "','" . (int)$hold_days . "','$created_at','$hold_end_date','" . (int)$sessionid . "','" . (int)$sessionid . "','" . mysqli_real_escape_string($con,$remark) . "','" . mysqli_real_escape_string($con,$updatestage_no) . "','" . mysqli_real_escape_string($con,$status) . "',$gid,'" . mysqli_real_escape_string($con,$ip_address) . "','1')";

        $sql_query = mysqli_query($con, $sql);
        return $sql_query ? 1 : false;
    }

    function release_details_dm($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address,$is_parallel,$group_id){
        $created_at = date('Y-m-d H:i:s');
        $gid = gid_dm($con, $group_id);

        if ($updatestage_no == 0) {
            $result = "UPDATE `$main_table` SET `$approve`='0', `stage_no`='" . (int)$updatestage_no . "', `ip_address`='" . mysqli_real_escape_string($con,$ip_address) . "' WHERE id = " . (int)$parent_id;
        } else {
            $result = "UPDATE `$main_table` SET `$approve`='2', `ip_address`='" . mysqli_real_escape_string($con,$ip_address) . "' WHERE id = " . (int)$parent_id;
        }
        $sqldt = mysqli_query($con, $result);
        if (!$sqldt) { return false; }

        $sql = "INSERT INTO `$details_table`
                (`parent_id`,`message`,`hold_days`,`date`,`hold_end_date`,`approved_by`,`created_by`,`remark`,`stage_no`,`check_status`,`group_id`,`ip_address`,`status`)
                VALUES
                ('" . (int)$parent_id . "','" . mysqli_real_escape_string($con,$msg) . "','0','$created_at','$created_at','" . (int)$sessionid . "','" . (int)$sessionid . "','" . mysqli_real_escape_string($con,$remark) . "','" . mysqli_real_escape_string($con,$updatestage_no) . "','95',$gid,'" . mysqli_real_escape_string($con,$ip_address) . "','1')";

        $sql_query = mysqli_query($con, $sql);
        if (!$sql_query) { return false; }

        $expnmsg_sql = "UPDATE `$details_table` SET `check_status`='96' WHERE `parent_id` = '" . (int)$parent_id . "' AND `check_status` = 4";
        mysqli_query($con, $expnmsg_sql);

        return 1;
    }

    function recheck_details_dm($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address,$group_id){
        $created_at = date('Y-m-d H:i:s');
        $gid = gid_dm($con, $group_id);

        $result = "UPDATE `$main_table` SET `$approve`='" . mysqli_real_escape_string($con,$status) . "', `stage_no`='" . (int)$updatestage_no . "', `ip_address`='" . mysqli_real_escape_string($con,$ip_address) . "' WHERE id = " . (int)$parent_id;
        mysqli_query($con, $result);

        $sql = "INSERT INTO `$details_table`
                (`parent_id`,`message`,`hold_days`,`date`,`hold_end_date`,`approved_by`,`created_by`,`remark`,`stage_no`,`check_status`,`group_id`,`ip_address`,`status`)
                VALUES
                ('" . (int)$parent_id . "','" . mysqli_real_escape_string($con,$msg) . "','0','$created_at','$created_at','" . (int)$sessionid . "','" . (int)$sessionid . "','" . mysqli_real_escape_string($con,$remark) . "','" . (int)$updatestage_no . "','" . mysqli_real_escape_string($con,$status) . "',$gid,'" . mysqli_real_escape_string($con,$ip_address) . "','1')";

        $sql_query = mysqli_query($con, $sql);
        return $sql_query ? 1 : false;
    }

    function getStatusForActionValueDM($con, $actionValue, $stage_no) {
        switch ($actionValue) {
            case 'Reject':  return 6;
            case 'Release': return 2;
            case 'Recheck': return 3;
            case 'Hold':    return 4;
            default:        return 0;
        }
    }

    function getUserIpAddrDM(){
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