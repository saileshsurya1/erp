<?php 
require_once('../../config.php');

function checkqualitycount($con,$sessionid,$status){
	$apprvdcount = mysqli_query($con, "SELECT x.`id`, x.`quality`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.`description`, x.`stage_no`, x.`status`, y.fullname as raiser FROM `fin_quality_details` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='".$status."' AND x.`created_by`= '" .$sessionid. "' ORDER BY x.`id` ASC ");
    $apprvcount = mysqli_num_rows($apprvdcount);
    return $apprvcount;
}

function checkqualityholdcount($con,$sessionid,$status){
	$holdcount = mysqli_query($con, "SELECT a.`id`, a.`created_by`, d.`id`, d.`created_by`, d.`check_status`, y.`fullname` as raiser, emp.`fullname` as approver FROM `fin_quality_details` as a LEFT JOIN `fin_quality_history_details` as d on a.`id` = d.`quality_id` LEFT JOIN `mstr_emp` as y on y.id = a.`created_by` LEFT JOIN `mstr_emp` as emp on emp.id = d.`created_by` WHERE a.`status` = '".$status."' AND d.`check_status` = '".$status."' AND a.`created_by` ='" . $sessionid . "' ORDER BY a.`id` ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}
function allcount($con){
	$detailscount = mysqli_query($con, "SELECT x.`id`, x.`quality`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.`description`, x.`stage_no`, x.`status`, y.fullname as raiser FROM `fin_quality_details` x,`mstr_emp` y WHERE x.`created_by`=y.`id` ORDER BY x.`id` ASC ");
    $allcount = mysqli_num_rows($detailscount);
    return $allcount;
}
function myallcount($con,$sessionid){
	$detailscount = mysqli_query($con, "SELECT x.`id`, x.`quality`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.`description`, x.`stage_no`, x.`status`, y.fullname as raiser FROM `fin_quality_details` x,`mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`created_by`= '" . $sessionid . "'  ORDER BY x.`id` ASC ");
    $allcount = mysqli_num_rows($detailscount);
    return $allcount;
}

function checkqualityapproveholdcount($con,$sessionid,$status){
	$holdcount = mysqli_query($con, "SELECT a.`id`, a.`created_by`, d.`id`, d.`created_by`, d.`check_status`, y.`fullname` as raiser, emp.`fullname` as approver FROM `fin_quality_details` as a LEFT JOIN `fin_quality_history_details` as d on a.`id` = d.`quality_id` LEFT JOIN `mstr_emp` as y on y.`id` = a.`created_by` LEFT JOIN `mstr_emp` as emp on emp.`id` = d.`created_by` WHERE a.`status` = '".$status."' AND d.`check_status` = '".$status."' AND d.`created_by` ='" . $sessionid . "' ORDER BY a.`id` ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}
?>