<?php 
require_once('../../config.php'); 

function checkpolicycount($con,$sessionid,$status){
	$apprvdcount = mysqli_query($con, "SELECT x.`id`, x.`policy`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.`description`, x.`stage_no`, x.`status`, y.fullname as raiser FROM `fin_policy_details` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='".$status."' AND x.`created_by`= '" .$sessionid. "' ORDER BY x.`id` ASC ");
    $apprvcount = mysqli_num_rows($apprvdcount);
    return $apprvcount;
}

function checkpolicyholdcount($con,$sessionid,$status){
	$holdcount = mysqli_query($con, "SELECT a.`id`, a.`status`, d.`created_by`, d.`check_status`, y.`fullname` as raiser, emp.`fullname` as approver 
    FROM `fin_policy_details` as a 
    LEFT JOIN `fin_policy_history_details` as d on a.`id` = d.`policy_id`
    LEFT JOIN `mstr_emp` as y on y.`id` = a.`created_by` 
    LEFT JOIN `mstr_emp` as emp on emp.`id` = d.`created_by` 
    WHERE a.`status` = '".$status."' AND d.`check_status` = '".$status."' AND d.`created_by` ='" . $sessionid . "' ORDER BY a.`id` ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}
function allcount($con){
	$detailscount = mysqli_query($con, "SELECT x.`id`, x.`policy`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.`description`, x.`stage_no`, x.`status`, y.fullname as raiser FROM `fin_policy_details` x,`mstr_emp` y WHERE x.`created_by`=y.`id` ORDER BY x.`id` ASC ");
    $allcount = mysqli_num_rows($detailscount);
    return $allcount;
}
function myallcount($con,$sessionid){
	$detailscount = mysqli_query($con, "SELECT x.`id`, x.`policy`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.`description`, x.`stage_no`, x.`status`, y.fullname as raiser FROM `fin_policy_details` x,`mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`created_by`= '" . $sessionid . "'  ORDER BY x.`id` ASC ");
    $allcount = mysqli_num_rows($detailscount);
    return $allcount;
}

function checkpolicyapprovalholdcount($con,$sessionid,$status){
	$holdcount = mysqli_query($con, "SELECT a.`id`, a.`status`, d.`created_by`, d.`check_status`, y.`fullname` as raiser, emp.`fullname` as approver 
    FROM `fin_policy_details` as a 
    LEFT JOIN `fin_policy_history_details` as d on a.`id` = d.`policy_id`
    LEFT JOIN `mstr_emp` as y on y.`id` = a.`created_by` 
    LEFT JOIN `mstr_emp` as emp on emp.`id` = d.`created_by` 
    WHERE a.`status` = '".$status."' AND d.`check_status` = '".$status."' AND d.`created_by` ='" . $sessionid . "' ORDER BY a.`id` ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}
?>