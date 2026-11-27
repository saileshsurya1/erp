<?php

//for all
function allcount($con)
{
    $detailscount = mysqli_query($con, "SELECT `id` FROM `rent_approval` WHERE 1=1");
    return mysqli_num_rows($detailscount);
}
function checkpmntcountAll($con, $status)
{
    $result = mysqli_query($con, "SELECT `id` FROM `rent_approval` WHERE `check_status` = '$status'");
    return mysqli_num_rows($result);
}
function checkcreateholdcountAll($con, $sessionid, $status)
{
    $holdcount = mysqli_query($con, "SELECT x.id FROM rent_approval x WHERE x.check_status = '$status' ");
    return mysqli_num_rows($holdcount);
}

//for user
function myallcount($con, $sessionid, $status = '10')
{
    $detailscount = mysqli_query($con, "SELECT `id` FROM `rent_approval` WHERE `id` != '' ");
    return mysqli_num_rows($detailscount);
}
function checkmypmntcount($con, $sessionid, $status)
{
    $apprvdcount = mysqli_query($con, "SELECT `id` FROM `rent_approval` WHERE `check_status`='" . $status . "' AND `req_no_rt_by`= '" . $sessionid . "' ");
    return mysqli_num_rows($apprvdcount);
}

// Pending tab count: list ra logic sathire mil (check_status 0 or 2 + approver stage condition)
function checkmypmntpendingcount($con, $sessionid)
{
    $menuid = getMenuById($con, "basic/rent/rent_approval/approve_rent_apprvl.php?rent_type=pending");
    $stats = "(x.`check_status` = '0' OR x.`check_status` = '2')";
    $query = "SELECT x.`id` FROM `rent_approval` x WHERE $stats";

    $sql = "select m.is_parallel, m.stage_no, m.min_amt, m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
    $res = mysqli_query($con, $sql);
    $stage_details = $res ? mysqli_fetch_object($res) : null;
    if ($stage_details && $stage_details->stage_no == 0) {
        $prllel_id = $stage_details->is_parallel;
        if ($prllel_id == '1' || $prllel_id == '2' || $prllel_id == '3') {
            $totalapprovalstage = getTotalapprovalstage($con, $menuid, $stage_details->min_amt, $stage_details->max_amt);
            $stagevalue = $totalapprovalstage - 1;
            $query .= " AND x.`stage_no` <= '" . $stagevalue . "'";
        }
    }
    $result = mysqli_query($con, $query);
    return $result ? mysqli_num_rows($result) : 0;
}

// Hold tab count: list ra logic sathire mil (rent_apprvl_stgs re ei user hold karichi)
function checkmypmntholdcount($con, $sessionid, $status)
{
    $holdcount = mysqli_query($con, "SELECT x.id FROM rent_approval x INNER JOIN rent_apprvl_stgs h ON x.id = h.rent_req_id WHERE h.check_status = '$status' AND x.check_status = '$status' AND h.approved_by = '$sessionid' ");
    return mysqli_num_rows($holdcount);
}

//for approver
function checkapprvlholdcount($con, $sessionid, $status)
{
    $holdcount = mysqli_query($con, "SELECT h.rent_req_id FROM rent_apprvl_stgs h INNER JOIN rent_approval x ON h.rent_req_id = x.id WHERE h.check_status = '$status' AND h.approved_by = '$sessionid' AND x.check_status = '$status' ");
    return mysqli_num_rows($holdcount);
}