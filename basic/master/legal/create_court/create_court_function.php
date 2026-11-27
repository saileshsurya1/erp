<?php 
require_once('../../../config.php'); 

function checkcreatecountAll($con,$sessionid,$status){
    //echo "SELECT DISTINCT x.*, y.fullname as raiser FROM `leg_create_court` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='".$status."' ORDER BY x.`id` ASC";
	$apprvdcount = mysqli_query($con, "SELECT DISTINCT x.*, y.fullname as raiser FROM `leg_create_court` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='".$status."' ORDER BY x.`id` ASC ");
    $apprvcount = mysqli_num_rows($apprvdcount);
    return $apprvcount;
}

function checkcreatecount($con,$sessionid,$status){
	$apprvdcount = mysqli_query($con, "SELECT DISTINCT x.*, y.fullname as raiser FROM `leg_create_court` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='".$status."' AND x.`created_by`= '" .$sessionid. "' ORDER BY x.`id` ASC ");
    $apprvcount = mysqli_num_rows($apprvdcount);
    return $apprvcount;
}
function checkcreateholdcountAll($con,$sessionid,$status){
	$holdcount = mysqli_query($con, "SELECT DISTINCT a.`id`, a.`status`, a.`created_by`, d.`created_by`, d.`crt_court_id`, d.`check_status`, y.`fullname` as raiser 
    FROM `leg_create_court` as a 
    LEFT JOIN `leg_create_court_history_dtls` as d on a.`id` = d.`crt_court_id`
    LEFT JOIN `mstr_emp` as y on y.`id` = a.`created_by` 
    LEFT JOIN `mstr_emp` as emp on emp.`id` = d.`created_by` 
    WHERE a.`status` = '".$status."' AND d.`check_status` = '".$status."' ORDER BY a.`id` ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}
function checkcreateholdcount($con,$sessionid,$status){
	$holdcount1 = mysqli_query($con, "SELECT DISTINCT a.`id`, a.`status`, a.`created_by` AS main_created_by, d.`created_by` AS history_created_by, d.`crt_court_id`, d.`check_status`, y.`fullname` AS raiser FROM `leg_create_court` AS a LEFT JOIN `leg_create_court_history_dtls` AS d ON a.`id` = d.`crt_court_id` LEFT JOIN `mstr_emp` AS y ON y.`id` = a.`created_by` LEFT JOIN `mstr_emp` AS emp ON emp.`id` = d.`created_by` WHERE a.`created_by` = '" . $sessionid . "' AND a.`status` = '" . $status . "' AND d.`check_status` = '" . $status . "' ORDER BY a.`id` ");
    $apprvcount1 = mysqli_num_rows($holdcount1);
    return $apprvcount1;
}
function allcount($con){
	$detailscount = mysqli_query($con, "SELECT DISTINCT x.*, y.fullname as raiser FROM `leg_create_court` x,`mstr_emp` y WHERE x.`created_by`=y.`id` ORDER BY x.`id` DESC ");
    $allcount = mysqli_num_rows($detailscount);
    return $allcount;
}
function myallcount($con,$sessionid){
	$detailscount = mysqli_query($con, "SELECT DISTINCT x.*, y.fullname as raiser FROM `leg_create_court` x,`mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`created_by`= '" . $sessionid . "'  ORDER BY x.`id` ASC ");
    $allcount = mysqli_num_rows($detailscount);
    return $allcount;
}

function checkcreateapprovalholdcount($con,$sessionid,$status){
	$holdcount = mysqli_query($con, "SELECT DISTINCT a.`id`, a.`status`, d.`created_by`, d.`crt_court_id`, d.`check_status`, y.`fullname` as raiser, emp.`fullname` as approver 
    FROM `leg_create_court` as a 
    LEFT JOIN `leg_create_court_history_dtls` as d on a.`id` = d.`crt_court_id`
    LEFT JOIN `mstr_emp` as y on y.`id` = a.`created_by` 
    LEFT JOIN `mstr_emp` as emp on emp.`id` = d.`created_by` 
    WHERE a.`status` = '".$status."' AND d.`check_status` = '".$status."' AND d.`created_by` ='" . $sessionid . "' ORDER BY a.`id` ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}
?>