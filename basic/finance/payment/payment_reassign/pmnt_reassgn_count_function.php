<?php

//for all
function allcount($con)
{
    $detailscount = mysqli_query($con, "SELECT `id` FROM `fin_payment_reassgn` WHERE 1=1");
    $apprvcount = mysqli_num_rows($detailscount);
    return $apprvcount;
}
function checkpmntcountAll($con, $status)
{
    $result = mysqli_query($con, "SELECT `id` FROM `fin_payment_reassgn` WHERE `approve_status` = '$status'");
    return mysqli_num_rows($result);
}
function checkcreateholdcountAll($con, $sessionid, $status)
{
    $holdcount = mysqli_query($con, "SELECT x.id FROM fin_payment_reassgn x WHERE x.approve_status = '$status' ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}

//for user
function myallcount($con, $sessionid)
{
    $detailscount = mysqli_query($con, "SELECT `id` FROM `fin_payment_reassgn` WHERE `request_by`= '" . $sessionid . "' ");
    $myallcount = mysqli_num_rows($detailscount);
    return $myallcount;
}
function checkmypmntcount($con, $sessionid, $status)
{
    $apprvdcount = mysqli_query($con, "SELECT `id` FROM `fin_payment_reassgn` WHERE `approve_status`='" . $status . "' AND `request_by`= '" . $sessionid . "' ");
    $apprvcount = mysqli_num_rows($apprvdcount);
    return $apprvcount;
}
function checkmypmntholdcount($con, $sessionid, $status)
{
    $holdcount = mysqli_query($con, "SELECT x.id FROM fin_payment_reassgn x WHERE x.approve_status = '$status' AND x.request_by = '$sessionid' ");
    return mysqli_num_rows($holdcount);
}
//for approver
function checkapprvlholdcount($con, $sessionid, $status)
{
    $holdcount = mysqli_query($con, "SELECT d.payment_id FROM fin_payment_reassgn_hstry_dtls d INNER JOIN fin_payment_reassgn x ON d.payment_id = x.id WHERE d.check_status = '$status' AND d.approve_by = '$sessionid' AND x.approve_status = '$status' ");
    return mysqli_num_rows($holdcount);
}
