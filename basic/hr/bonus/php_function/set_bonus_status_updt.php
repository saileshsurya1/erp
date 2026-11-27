<?php
function Set_status_details($con, $bns_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg,$remarks)
{
    $ip_addr = $_SERVER['REMOTE_ADDR'];
    $entry_date = date('Y-m-d H:i:s');

    $sqlqry = mysqli_query($con, "SELECT * FROM hr_bonus WHERE id='$bns_id'");
    $rows = mysqli_fetch_object($sqlqry);
    $b_type = $rows->b_type;
    $b_on = $rows->b_on;
    $b_mode = $rows->b_mode;
    $applicable = $rows->applicable;
    $b_per = $rows->b_per;
    $based_on = $rows->based_on;

    if ($status_table != "" && $approve_culumn != "") {
        if ($nstatus == 1 || $nstatus == 2 ) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage_no='$stage_no' WHERE id = " . $bns_id . "";
            $sqldt = mysqli_query($con, $querydt);
        } else if($nstatus == 6) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage_no='$stage_no' WHERE id = " . $bns_id . "";
            $sqldt = mysqli_query($con, $querydt);
        } 
    }
    $query1 = "INSERT INTO `$appr_dtl_table` (`bns_id`,`bh_type`,`bh_on`,`bh_mode`,`bh_applicable`,`bh_per`,`bh_based_on`,`reason`,`action_on`,`action_by`,`remarks`,`stage_no`,`act_status`,`ip_addr`)VALUES('$bns_id', '$b_type', '$b_on', '$b_mode', '$applicable', '$b_per', '$based_on', '$msg', '$entry_date', '$sessionid', '$remarks', '$stage_no', '$nstatus', '$ip_addr')";
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
function Set_status_recheck_details($con, $bns_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg,$remarks)
{
    $ip_addr = $_SERVER['REMOTE_ADDR'];
    $sqlqry = mysqli_query($con, "SELECT * FROM hr_bonus WHERE id='$bns_id'");
    $rows = mysqli_fetch_object($sqlqry);
    $b_type = $rows->b_type;
    $b_on = $rows->b_on;
    $b_mode = $rows->b_mode;
    $applicable = $rows->applicable;
    $b_per = $rows->b_per;
    $based_on = $rows->based_on;

    $entry_date = date('Y-m-d H:i:s');
    $entry_time = date('H:i:s'); 
    if ($status_table != "" && $approve_culumn != "") {
        if($nstatus == 3) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage_no='$stage_no' WHERE id = " . $bns_id . "";
            $sqldt = mysqli_query($con, $querydt);
        } 
    }
        $query1 = "INSERT INTO `$appr_dtl_table` (`bns_id`,`bh_type`,`bh_on`,`bh_mode`,`bh_applicable`,`bh_per`,`bh_based_on`,`reason`,`action_on`,`action_by`,`remarks`,`stage_no`,`act_status`,`ip_addr`)VALUES('$bns_id', '$b_type', '$b_on', '$b_mode', '$applicable', '$b_per', '$based_on', '$msg', '$entry_date', '$sessionid', '$remarks', '$stage_no', '$nstatus', '$ip_addr')";

        $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}

//****************************************

function Set_status_hold_details($con, $bns_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid,$hold_days,$msg,$remarks)
{
    $ip_addr = $_SERVER['REMOTE_ADDR'];
    $sqlqry = mysqli_query($con, "SELECT * FROM hr_bonus WHERE id='$bns_id'");
    $rows = mysqli_fetch_object($sqlqry);
    $b_type = $rows->b_type;
    $b_on = $rows->b_on;
    $b_mode = $rows->b_mode;
    $applicable = $rows->applicable;
    $b_per = $rows->b_per;
    $based_on = $rows->based_on;

    $entry_date = date('Y-m-d H:i:s');
    $entry_time = date('H:i:s'); 
    if ($status_table != "" && $approve_culumn != "") {
        /*if ($nstatus == 1 || $nstatus == 2 ) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage_no='$stage_no' WHERE id = " . $fin_cust_id . "";
            $sqldt = mysqli_query($con, $querydt);
        } else */
        if($nstatus == 4) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage_no='$stage_no' WHERE id = " . $bns_id . "";
            $sqldt = mysqli_query($con, $querydt);
        } 
    }
    $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
    $query1 = "INSERT INTO `$appr_dtl_table` (`bns_id`,`bh_type`,`bh_on`,`bh_mode`,`bh_applicable`,`bh_per`,`bh_based_on`,`reason`,`action_on`,`action_by`,`remarks`,`stage_no`,`bh_hold_day`,`bh_hold_end_day`,`act_status`,`ip_addr`)VALUES('$bns_id', '$b_type', '$b_on', '$b_mode', '$applicable', '$b_per', '$based_on', '$msg', '$entry_date', '$sessionid', '$remarks', '$stage_no', '$hold_days', '$hold_end_date', '$nstatus', '$ip_addr')";

    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}

//*********************************

function Set_status_release_details($con, $bns_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg,$remarks)
{
    $ip_addr = $_SERVER['REMOTE_ADDR'];
    $sqlqry = mysqli_query($con, "SELECT * FROM hr_bonus WHERE id='$bns_id'");
    $rows = mysqli_fetch_object($sqlqry);
    $b_type = $rows->b_type;
    $b_on = $rows->b_on;
    $b_mode = $rows->b_mode;
    $applicable = $rows->applicable;
    $b_per = $rows->b_per;
    $based_on = $rows->based_on;

    $entry_date = date('Y-m-d H:i:s');
    $entry_time = date('H:i:s'); 
    if($stage_no==0){
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='0',`stage_no`='$stage_no' WHERE id = " . $bns_id . "";
    }else{
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='2' WHERE id = " . $bns_id . "";	
    }
    $sqldt = mysqli_query($con, $querydt);

    $query1 = "INSERT INTO `$appr_dtl_table` (`bns_id`,`message`,`created_at`,`created_time`,`created_by`,`remarks`,`stage_no`,`act_status`)VALUES('$bns_id', '$msg', '$entry_date', '$entry_time', '$sessionid', '$remarks', '$stage_no', '$nstatus')";

    $query1 = "INSERT INTO `$appr_dtl_table` (`bns_id`,`bh_type`,`bh_on`,`bh_mode`,`bh_applicable`,`bh_per`,`bh_based_on`,`reason`,`action_on`,`action_by`,`remarks`,`stage_no`,`act_status`,`ip_addr`)VALUES('$bns_id', '$b_type', '$b_on', '$b_mode', '$applicable', '$b_per', '$based_on', '$msg', '$entry_date', '$sessionid', '$remarks', '$stage_no', '$nstatus', '$ip_addr')";
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
