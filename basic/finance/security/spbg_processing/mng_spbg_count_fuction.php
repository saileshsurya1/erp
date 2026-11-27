<?php
require_once('../../../config.php');

function checkspbgcount($con, $sessionid, $status)
{
    $apprvdcount = mysqli_query($con, "SELECT x.`id`, x.`created_by`, x.`status`, m.fullname FROM `fin_spbgdtls` x INNER JOIN `mstr_emp` m WHERE x.`created_by` = m.`id` AND x.`status`='" . $status . "' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`id` ASC ");
    $apprvcount = mysqli_num_rows($apprvdcount);
    return $apprvcount;
}
function checkspbgholdcount($con, $sessionid, $status)
{
    $holdcount = mysqli_query($con, "SELECT a.`id`, a.`status`, a.`created_by`, d.`id`, d.`check_status`, e.`fullname` as raiser, emp.fullname as approver 
    FROM fin_spbgdtls as a 
    LEFT JOIN fin_spbg_enquiry_msgs as d on a.id = d.spbg_id 
    LEFT JOIN mstr_emp as e on e.id = a.`created_by` 
    LEFT JOIN mstr_emp as emp on emp.id = d.`created_by` 
    WHERE a.`status` = '" . $status . "'  AND d.`check_status` = '" . $status . "' AND d.`created_by` ='" . $sessionid . "' GROUP BY a.`id` ");
    $hldcount = mysqli_num_rows($holdcount);
    return $hldcount;
}
function allspbgcount($con)
{
    $detailscount = mysqli_query($con, "SELECT x.`id`, x.`created_by`, m.fullname FROM `fin_spbgdtls` x INNER JOIN `mstr_emp` m WHERE x.`created_by` = m.`id`");
    $allcount = mysqli_num_rows($detailscount);
    return $allcount;
}

function approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address)
{
    $created_on = date('Y-m-d H:i:s');
    if ($main_table != "" && $approve != "") {
        $result = "UPDATE `$main_table` SET `$approve`='" . $status . "', stage_no='" . $updatestage_no . "' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $result);
    }
    $sql = "INSERT INTO `$details_table`( `spbg_id`, `message`, `created_on`, `created_by`, `remarks`, `stage_no`, `check_status`, `ip_address`) VALUES('$parent_id', '$msg', '$created_on', '$sessionid', '$remark', '$updatestage_no', '$status', '$ip_address')";
    $sql_query = mysqli_query($con, $sql);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}

function hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address)
{
    $created_on = date('Y-m-d H:i:s');
    if ($main_table != "" && $approve != "") {
        if ($status == 4) {
            $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
            $sqldt = mysqli_query($con, $result);
        }
    }
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    $sql = "INSERT INTO `$details_table`( `spbg_id`, `message`, `hold_days`, `created_on`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `check_status`, `ip_address`) VALUES('$parent_id', '$msg', '$hold_days', '$created_on', '$hold_end_date', '$sessionid', '$remark', '$updatestage_no', '$status', '$ip_address')";
    $sql_query = mysqli_query($con, $sql);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
function release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address)
{
    $created_on = date('Y-m-d H:i:s');
    if ($updatestage_no == 0) {
        $result = "UPDATE `$main_table` SET `$approve`='0', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
    } else {
        $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $parent_id . "";
    }
    $sqldt = mysqli_query($con, $result);
    $sql = "INSERT INTO `$details_table`( `spbg_id`, `message`, `created_on`, `created_by`, `remarks`, `stage_no`, `check_status`, `ip_address`) VALUES('$parent_id', '$msg', '$created_on', '$sessionid', '$remark', '$updatestage_no', '$status', '$ip_address')";
    $sql_query = mysqli_query($con, $sql);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
function recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address)
{
    $created_on = date('Y-m-d H:i:s');
    $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
    $sqldt = mysqli_query($con, $result);
    $sql = "INSERT INTO `$details_table`(`spbg_id`, `message`, `created_on`, `created_by`, `remarks`, `stage_no`, `check_status`, `ip_address`) VALUES('$parent_id', '$msg', '$created_on', '$sessionid', '$remark', '$updatestage_no', '$status', '$ip_address')";
    $sql_query = mysqli_query($con, $sql);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
