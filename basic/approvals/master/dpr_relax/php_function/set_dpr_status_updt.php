<?php
function set_dpr_status_details($con, $dpr_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg, $remarks)
{
    include_once('../../../approvalmatrixfunction.php');
    $ip_addr = $_SERVER['REMOTE_ADDR'];
    $entry_date = date('Y-m-d H:i:s');

    $sqlqry = mysqli_query($con, "SELECT * FROM $status_table WHERE id='$dpr_id'");
    $rows = mysqli_fetch_object($sqlqry);
    if($status_table=='hr_dpr_emp_main'){
        $reqNoVls = $rows->request_no;
        $from_date = $rows->from_date;
        $last_relaxation_date = $rows->last_relaxation_date;
    }else{
        $reqNoVls = $rows->cancel_request_no;
    }
    
    $created_by = $rows->created_by;

    if ($status_table != "" && $approve_culumn != "") {
        if ($nstatus == 1 || $nstatus == 2 ) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage='$stage_no' WHERE id = " . $dpr_id . "";
            $sqldt = mysqli_query($con, $querydt);
            $notificationmsg = "DPR Relax request no : ".$reqNoVls." is pending for approve on your site.";
            $pageUrl = "master_hr/dpr_relax/dpr_emp_all_list.php";
        } else if($nstatus == 6) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage='$stage_no' WHERE id = " . $dpr_id . "";
            $sqldt = mysqli_query($con, $querydt);
            $notificationmsg = "DPR Relax request no : ".$reqNoVls." is rejected on your site.";
            $pageUrl = "master_hr/dpr_relax/dpr_emp_all_list.php";
        } 
    }
    if($status_table=='hr_dpr_emp_main'){
        $query1 = "INSERT INTO `$appr_dtl_table` (`main_dpr_id`, `request_no`, `from_date`, `last_relaxation_date`, `status`, `stage`, `reason`, `created_by`, `action_by`, `remarks`, `ip_addr`)VALUES('$dpr_id', '$reqNoVls', '$from_date', '$last_relaxation_date', '$nstatus', '$stage_no', '$msg', '$created_by', '$sessionid', '$remarks', '$ip_addr')";
    }else{
        $query1 = "INSERT INTO `$appr_dtl_table` (`cancel_dpr_id`, `request_no`, `status`, `stage`, `reason`, `created_by`, `action_by`, `remarks`, `ip_addr`)VALUES('$dpr_id', '$reqNoVls', '$nstatus', '$stage_no', '$msg', '$created_by', '$sessionid', '$remarks', '$ip_addr')";
    }
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        //--------Notification
        $created_on = date('Y-m-d H:i:s');
        $url = 'hr/dpr_relax/dpr_emp_all_list.php';
        $menuid = getMenuById($con, $url);
        $emp_id = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $emp_id);
        $reciever = getapprover($con, $menuid, $stage_no, $nstatus, '', '', $deptid, '', $emp_id);
        // $notificationmsg = "Bonus request no : ".$reqNoVls." is pending for approve on your site.";
        saveNotice($con, $dpr_id, "DPR Relax Request", '0', $pageUrl, '0', $notificationmsg, $reciever, $emp_id, $created_on);
        //--------/Notification
        return 1;
    } else {
        return 2;
    }
}
function set_dpr_status_recheck_details($con, $dpr_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg,$remarks)
{
    include_once('../../../approvalmatrixfunction.php');
    $ip_addr = $_SERVER['REMOTE_ADDR'];
    $sqlqry = mysqli_query($con, "SELECT * FROM $status_table WHERE id='$dpr_id'");
    $rows = mysqli_fetch_object($sqlqry);
    if($status_table=='hr_dpr_emp_main'){
        $reqNoVls = $rows->request_no;
        $from_date = $rows->from_date;
        $last_relaxation_date = $rows->last_relaxation_date;
    }else{
        $reqNoVls = $rows->cancel_request_no;
    }
    $created_by = $rows->created_by;

    $entry_date = date('Y-m-d H:i:s');
    if ($status_table != "" && $approve_culumn != "") {
        if($nstatus == 3) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage='$stage_no' WHERE id = " . $dpr_id . "";
            $sqldt = mysqli_query($con, $querydt);
        } 
    }
    
    if($status_table=='hr_dpr_emp_main'){
        $query1 = "INSERT INTO `$appr_dtl_table` (`main_dpr_id`, `request_no`, `from_date`, `last_relaxation_date`, `status`, `stage`, `reason`, `created_by`, `action_by`, `remarks`, `ip_addr`)VALUES('$dpr_id', '$reqNoVls', '$from_date', '$last_relaxation_date', '$nstatus', '$stage_no', '$msg', '$created_by', '$sessionid', '$remarks', '$ip_addr')";
    }else{
        $query1 = "INSERT INTO `$appr_dtl_table` (`cancel_dpr_id`, `request_no`, `status`, `stage`, `reason`, `created_by`, `action_by`, `remarks`, `ip_addr`)VALUES('$dpr_id', '$reqNoVls', '$nstatus', '$stage_no', '$msg', '$created_by', '$sessionid', '$remarks', '$ip_addr')";
    }
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        //--------Notification
        $created_on = date('Y-m-d H:i:s');
        $url = 'master_hr/dpr_relax/dpr_emp_all_list.php';
        $menuid = getMenuById($con, $url);
        $emp_id = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $emp_id);
        $reciever = getapprover($con, $menuid, $stage_no, $nstatus, '', '', $deptid, '', $emp_id);
        $notificationmsg = "DPR Relax request no : ".$reqNoVls." is pending for approve on your site.";
        saveNotice($con, $dpr_id, "DPR Relax Request", '0', $url, '0', $notificationmsg, $reciever, $emp_id, $created_on);
        //--------/Notification
        return 1;
    } else {
        return 2;
    }
}
function set_dpr_status_hold_details($con, $dpr_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid,$hold_days,$msg,$remarks)
{
    $ip_addr = $_SERVER['REMOTE_ADDR'];
    $sqlqry = mysqli_query($con, "SELECT * FROM $status_table WHERE id='$dpr_id'");
    $rows = mysqli_fetch_object($sqlqry);
    if($status_table=='hr_dpr_emp_main'){
        $reqNoVls = $rows->request_no;
        $from_date = $rows->from_date;
        $last_relaxation_date = $rows->last_relaxation_date;
    }else{
        $reqNoVls = $rows->cancel_request_no;
    }
    $created_by = $rows->created_by;

    $entry_date = date('Y-m-d H:i:s');
    $entry_time = date('H:i:s'); 
    if ($status_table != "" && $approve_culumn != "") {
        if($nstatus == 4) {
            $querydt = "UPDATE `$status_table` SET `$approve_culumn`='$nstatus',stage='$stage_no' WHERE id = " . $dpr_id . "";
            $sqldt = mysqli_query($con, $querydt);
        } 
    }
    $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
    
    if($status_table=='hr_dpr_emp_main'){
        $query1 = "INSERT INTO `$appr_dtl_table` (`main_dpr_id`, `request_no`, `from_date`, `last_relaxation_date`, `status`, `stage`, `reason`, `created_by`, `action_by`, `remarks`, `ip_addr`)VALUES('$dpr_id', '$reqNoVls', '$from_date', '$last_relaxation_date', '$nstatus', '$stage_no', '$msg', '$created_by', '$sessionid', '$remarks', '$ip_addr')";
    }else{
        $query1 = "INSERT INTO `$appr_dtl_table` (`cancel_dpr_id`, `request_no`, `status`, `stage`, `reason`, `created_by`, `action_by`, `remarks`, `ip_addr`)VALUES('$dpr_id', '$reqNoVls', '$nstatus', '$stage_no', '$msg', '$created_by', '$sessionid', '$remarks', '$ip_addr')";
    }
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        $created_on = date('Y-m-d H:i:s');
        $url = 'master_hr/dpr_relax/dpr_emp_all_list.php';
        $menuid = getMenuById($con, $url);
        $emp_id = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $emp_id);
        $reciever = getapprover($con, $menuid, $stage_no, $nstatus, '', '', $deptid, '', $emp_id);
        $notificationmsg = "DPR Relax request no : ".$reqNoVls." is pending for approve on your site.";
        saveNotice($con, $dpr_id, "DPR Relax Request", '0', $url, '0', $notificationmsg, $reciever, $emp_id, $created_on);
        return 1;
    } else {
        return 2;
    }
}
function set_dpr_status_release_details($con, $dpr_id, $approve_culumn, $status_table, $appr_dtl_table, $nstatus, $stage_no, $sessionid, $msg,$remarks)
{
    $ip_addr = $_SERVER['REMOTE_ADDR'];
    $sqlqry = mysqli_query($con, "SELECT * FROM $status_table WHERE id='$dpr_id'");
    $rows = mysqli_fetch_object($sqlqry);
    if($status_table=='hr_dpr_emp_main'){
        $reqNoVls = $rows->request_no;
        $from_date = $rows->from_date;
        $last_relaxation_date = $rows->last_relaxation_date;
    }else{
        $reqNoVls = $rows->cancel_request_no;
    }
    $created_by = $rows->created_by;

    $entry_date = date('Y-m-d H:i:s');
    if($stage_no==0){
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='0',`stage`='$stage_no' WHERE id = " . $dpr_id . "";
    }else{
        $querydt = "UPDATE `$status_table` SET `$approve_culumn`='2' WHERE id = " . $dpr_id . "";   
    }
    $sqldt = mysqli_query($con, $querydt);
    
    if($status_table=='hr_dpr_emp_main'){
        $query1 = "INSERT INTO `$appr_dtl_table` (`main_dpr_id`, `request_no`, `from_date`, `last_relaxation_date`, `status`, `stage`, `reason`, `created_by`, `action_by`, `remarks`, `ip_addr`)VALUES('$dpr_id', '$reqNoVls', '$from_date', '$last_relaxation_date', '$nstatus', '$stage_no', '$msg', '$created_by', '$sessionid', '$remarks', '$ip_addr')";
    }else{
        $query1 = "INSERT INTO `$appr_dtl_table` (`cancel_dpr_id`, `request_no`, `status`, `stage`, `reason`, `created_by`, `action_by`, `remarks`, `ip_addr`)VALUES('$dpr_id', '$reqNoVls', '$nstatus', '$stage_no', '$msg', '$created_by', '$sessionid', '$remarks', '$ip_addr')";
    }
    $sql_query = mysqli_query($con, $query1);
    if ($sql_query) {
        $created_on = date('Y-m-d H:i:s');
        $url = 'master_hr/dpr_relax/dpr_emp_all_list.php';
        $menuid = getMenuById($con, $url);
        $emp_id = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $emp_id);
        $reciever = getapprover($con, $menuid, $stage_no, $nstatus, '', '', $deptid, '', $emp_id);
        $notificationmsg = "DPR Relax request no : ".$reqNoVls." is pending for approve on your site.";
        saveNotice($con, $dpr_id, "DPR Relax Request", '0', $url, '0', $notificationmsg, $reciever, $emp_id, $created_on);
        return 1;
    } else {
        return 2;
    }
}


?>