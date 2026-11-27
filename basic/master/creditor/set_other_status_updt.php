<?php
function Set_status_details($con, $prj_creditor_other_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg, $remarks)
{
    $entry_date = date('Y-m-d H:i:s');
    $entry_time = date('H:i:s');
    if ($status_table != "" && $approve_culumn != "") {
        if ($nstatus == 1 || $nstatus == 2 ) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage_no='$stage_no' WHERE id = " . $prj_creditor_other_id . "";
            $sqldt = mysqli_query($con, $querydt);
        } else if($nstatus == 6) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage_no='$stage_no' WHERE id = " . $prj_creditor_other_id . "";
            $sqldt = mysqli_query($con, $querydt);
        } 
    }
    $query1 = "INSERT INTO `$appr_dtl_table` (`prj_creditor_other_id`,`message`,`created_at`,`created_time`,`created_by`,`remarks`,`stage_no`,`act_status`)VALUES('$prj_creditor_other_id', '$msg', '$entry_date', '$entry_time', '$sessionid', '$remarks', '$stage_no','$nstatus')";
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
function Set_status_hold_details($con, $prj_creditor_other_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid,$hold_days,$hold_end_date, $msg,$remarks)
{
    $entry_date = date('Y-m-d H:i:s');
    $entry_time = date('H:i:s'); 
    if ($status_table != "" && $approve_culumn != "") {
        if($nstatus == 4) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage_no='$stage_no' WHERE id = " . $prj_creditor_other_id . "";
            $sqldt = mysqli_query($con, $querydt);
        } 
    }
    $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
    $query1 = "INSERT INTO `$appr_dtl_table` (`prj_creditor_other_id`, `message`, `hold_days`, `created_at`, `created_time`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `act_status`) VALUES ('$prj_creditor_other_id', '$msg', '$hold_days', '$entry_date', '$entry_time', '$hold_end_date', '$sessionid', '$remarks', '$stage_no','$nstatus')";
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
function Set_status_release_details($con, $prj_creditor_other_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg,$remarks)
{
    $entry_date = date('Y-m-d H:i:s');
    $entry_time = date('H:i:s'); 
    if($stage_no==0){
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='0',`stage_no`='$stage_no' WHERE id = " . $prj_creditor_other_id . "";
        }else{
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='2' WHERE id = " . $prj_creditor_other_id . "";	
        }
        $sqldt = mysqli_query($con, $querydt);
        $query1 = "INSERT INTO `$appr_dtl_table` (`prj_creditor_other_id`,`message`,`created_at`,`created_time`,`created_by`,`remarks`,`stage_no`,`act_status`)VALUES('$prj_creditor_other_id', '$msg', '$entry_date', '$entry_time', '$sessionid', '$remarks', '$stage_no', '$nstatus')";
        $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
function Set_status_recheck_details($con, $prj_creditor_other_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg,$remarks)
{
    $entry_date = date('Y-m-d H:i:s');
    $entry_time = date('H:i:s'); 
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',`stage_no`='$stage_no' WHERE id = " . $prj_creditor_other_id . "";
        $sqldt = mysqli_query($con, $querydt);
        $query1 = "INSERT INTO `$appr_dtl_table` (`prj_creditor_other_id`,`message`,`created_at`,`created_time`,`created_by`,`remarks`,`stage_no`,`act_status`)VALUES('$prj_creditor_other_id', '$msg', '$entry_date', '$entry_time', '$sessionid', '$remarks', '$stage_no', $nstatus)";
        $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}