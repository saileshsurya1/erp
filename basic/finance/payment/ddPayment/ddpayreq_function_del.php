<?php require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";


$module = "Finance";
$sub_module = "Payment";
$sub_sub_module = "Payment Approvals";
$sub_sub_sub_module = "DD";
?>
<?php
//For approve action


if ($_POST['action'] == 'approved') {
    $rowid = $_POST['rowid']; //request id fin_dd_pay_request (id)
    $payreqid = $_POST['payrequestid']; //payment request id fin_dd_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $requestfor = $_POST['requestfor'];

    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['request_amount'];

    $project_id = $_POST['project_id'];
    $subproj_id = $_POST['subproj_id'];
    $dept_id = $_POST['dept_id'];
    $reqby_id = $_POST['reqby_id'];
    $orgn_id = $_POST['orgn_id'];
    // Normalize IDs: ensure $rowid = fin_dd_pay_request.id and $payreqid = fin_dd_pay_request.pay_request_id
    $payreqid_safe = mysqli_real_escape_string($con, $payreqid);
    $rowid_safe = mysqli_real_escape_string($con, $rowid);
    $chk_pay = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE pay_request_id='" . $payreqid_safe . "'");
    if ($chk_pay && mysqli_num_rows($chk_pay) == 0) {
        $q = mysqli_query($con, "SELECT id, pay_request_id FROM fin_dd_pay_request WHERE id='" . $payreqid_safe . "'");
        if ($q && ($r = mysqli_fetch_object($q))) {
            $rowid = $r->id;
            $payreqid = $r->pay_request_id;
        }
    }
    $chk_row = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE id='" . $rowid_safe . "'");
    if ($chk_row && mysqli_num_rows($chk_row) == 0) {
        $q2 = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE pay_request_id='" . mysqli_real_escape_string($con, $payreqid) . "'");
        if ($q2 && ($r2 = mysqli_fetch_object($q2))) {
            $rowid = $r2->id;
        }
    }

    $main_table = "fin_dd_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $approve = "payreq_status";
    $refidcol = "payreqid"; // parent id coulmn name in approval details table
    $approvercol = "stat_msg_by"; // approved by column name in approval details table
    $stageNoCol = "reqaprvstg";

    $group_id_nm = "group_id";
    $where = "allpayreqid = '" . $rowid . "' ORDER BY `id` DESC LIMIT 1";
    $group_id = getDbResult($con, $group_id_nm, $details_table, $where);

    $resultdatas = getapprovaldetails($con, $menuid, $stageno, $request_amount, $payreqid, $status, $details_table, $refidcol, $approvercol, $approve, $project_id, $subproj_id, $dept_id, $reqby_id, $orgn_id, $stageNoCol, $group_id_nm, $group_id);

    $nstatus = $resultdatas[0]; //status  for main table
    $custage = $resultdatas[1]; // stage no for main table
    $apstatus = $resultdatas[2]; //status for history table
    $remark = $resultdatas[3]; //remark for history table
    $apprvstageno = $resultdatas[4]; //stage no for history table
    $apprvgroupid = $resultdatas[5]; //group id for history table

    $updstat = mysqli_query($con, "UPDATE `fin_dd_pay_request` SET `current_aprvl_stage` = '" . $custage . "',`payreq_status`='" . $nstatus . "' WHERE `pay_request_id`='" . $payreqid . "'");
    $requestdetails = mysqli_query($con, "SELECT payreq_amt,payreq_by_id,payreq_status,project_id,sub_prj,pr_num,organisation_id,emergency_pay FROM `fin_dd_pay_request` WHERE `pay_request_id` = '" . $payreqid . "'");
    $requestrecord = mysqli_fetch_object($requestdetails);
    $final_req_amt = $requestrecord->payreq_amt;
    $paystatus = $requestrecord->payreq_status;
    $project_id = $requestrecord->project_id;
    $subproj_id = $requestrecord->sub_prj;
    $reqst_num = $requestrecord->pr_num;
    $orgn_id = $requestrecord->organisation_id;
    $emergency_pay = $requestrecord->emergency_pay;
    $requestid = $requestrecord->payreq_by_id;
    $deptid = getdeptid($con, $requestid);
    $employeeid = ($nstatus == 1) ? $requestrecord->payreq_by_id : getapprover($con, $menuid, $apprvstageno, $paystatus, $project_id, $subproj_id, $deptid, $final_req_amt, $requestid, $orgn_id);

    if ($nstatus == 1) {
        // update query for normalpay bypass online payment 17.10.2025
        if ($emergency_pay != 1) {
            $banking_st_update = mysqli_query($con, "INSERT INTO fin_all_payment_finapprv(req_type,payreq_id,stg_no,bank_id,apprv_by,apprv_msg,reqstfor,created_on) VALUES ('1','$payreqid','$apprvstageno','','$stat_msg_by','Normal payment(Directly Assign)','$requestfor','$created_on')");
            if ($banking_st_update) {
                $bank_sts_update = mysqli_query($con, "UPDATE fin_dd_pay_request SET bank_payment_sts = '1', status = '1' WHERE pay_request_id='$payreqid'");
            }
        }
        // update query for fin_payment_request
        $updpayreq = mysqli_query($con, "UPDATE `fin_payment_request` SET `final_approved_date` = '" . $created_on . "' WHERE `id`='" . $payreqid . "'");
        $sts_dtls = "Final Approved"; // put action status details
        $module_dtls = "finance/payment/ddPayment/dd_payreq_view.php?id=" . $payreqid;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqby_id, $sub_sub_module, $sub_sub_sub_module);
        $notificationmsg = "Payment Request for DD having Request No. "  . $reqst_num . "  Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
    } else {
        $sts_dtls = "Approved"; // put action status details
        $module_dtls = "finance/payment/ddPayment/dd_payreq_view.php?id=" . $payreqid;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqby_id, $sub_sub_module, $sub_sub_sub_module);
        $notificationmsg = "Payment Request for DD having Request No. "  . $reqst_num . "  Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
    }
    $detailssql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$payreqid', '$rowid', '$reqaprvlmsg', '$apprvstageno','$remark','$apstatus','$stat_msg_by', '$created_on','$ipaddress','$apprvgroupid')");
    sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', $final_req_amt, $employeeid, "finance/Pending_apvl_payReq/DD_pending_apvl/DD_payRequest.php", '');
    echo ($detailssql) ? 1 : 0;
}
//For reject action
if ($_POST['action'] == 'reject') {
    $payreqid = $_POST['rowid']; //row id
    $allpayreqid = $_POST['payrequestid']; //request id
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $requestfor = $_POST['requestfor'];

    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $reqby_id = $_POST['reqby_id'];

    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['request_amount'];
    $group_id = $_POST['group_id'];

    $payreq_status = 6;
    // Normalize IDs: ensure $all_id is fin_dd_pay_request.id and $pay_id is fin_dd_pay_request.pay_request_id
    $all_id = $payreqid; // assume row id
    $pay_id = $allpayreqid; // assume pay_request_id
    $pay_id_safe = mysqli_real_escape_string($con, $pay_id);
    $all_id_safe = mysqli_real_escape_string($con, $all_id);
    $chk_pay2 = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE pay_request_id='" . $pay_id_safe . "'");
    if ($chk_pay2 && mysqli_num_rows($chk_pay2) == 0) {
        $q = mysqli_query($con, "SELECT id, pay_request_id FROM fin_dd_pay_request WHERE id='" . $pay_id_safe . "'");
        if ($q && ($r = mysqli_fetch_object($q))) {
            $all_id = $r->id;
            $pay_id = $r->pay_request_id;
        }
    }
    $chk_row2 = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE id='" . $all_id_safe . "'");
    if ($chk_row2 && mysqli_num_rows($chk_row2) == 0) {
        $q2 = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE pay_request_id='" . mysqli_real_escape_string($con, $pay_id) . "'");
        if ($q2 && ($r2 = mysqli_fetch_object($q2))) {
            $all_id = $r2->id;
        }
    }

    $fnlstat = mysqli_query($con, "UPDATE `fin_dd_pay_request` SET `payreq_status`='6' WHERE `pay_request_id`='" . $pay_id . "'");
    if ($fnlstat) {
        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('" . $pay_id . "', '" . $all_id . "', '$reqaprvlmsg', '$stageno','Reject','$payreq_status','$stat_msg_by', '$created_on','$ipaddress','$group_id')");
        $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT payreq_by_id,pr_num,payreq_amt FROM `fin_dd_pay_request` WHERE `pay_request_id`='" . $pay_id . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        $reqst_num = $requestby->pr_num;
        /*notification */
        $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_dd` SET `status`='6' WHERE `payreq_id`='" . $pay_id . "'");
        $notificationmsg = "Payment Request for DD having Request No. "  . $reqst_num . "  Amount: RS " . $requestby->payreq_amt . " is Rejected by " . $empname;
        sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        /*notification */
        $sts_dtls = "Reject"; // put action status details
        $module_dtls = "finance/payment/ddPayment/dd_payreq_view.php?id=" . $payreqid;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqby_id, $sub_sub_module, $sub_sub_sub_module);
    }
    echo 1;
}

//For recheck action
if ($_POST['action'] == 'recheck') {
    $payreqid = $_POST['rowid']; // may be all row id
    $allpayreqid = $_POST['payrequestid']; // may be pay_request_id
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $requestfor = $_POST['requestfor'];

    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['request_amount'];
    $group_id = $_POST['group_id'];
    $reqby_id = $_POST['reqby_id'];

    $main_table = "fin_dd_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $approve = "payreq_status";
    $refidcol = "allpayreqid"; // parent id coulmn name in approval details table
    $approvercol = "stat_msg_by"; // approved by column name in approval details table

    $payreq_status = 3;

    // Normalize IDs
    $all_id = $payreqid; // assume row id
    $pay_id = $allpayreqid; // assume pay_request_id
    $pay_id_safe = mysqli_real_escape_string($con, $pay_id);
    $all_id_safe = mysqli_real_escape_string($con, $all_id);
    $chk_pay3 = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE pay_request_id='" . $pay_id_safe . "'");
    if ($chk_pay3 && mysqli_num_rows($chk_pay3) == 0) {
        $q = mysqli_query($con, "SELECT id, pay_request_id FROM fin_dd_pay_request WHERE id='" . $pay_id_safe . "'");
        if ($q && ($r = mysqli_fetch_object($q))) {
            $all_id = $r->id;
            $pay_id = $r->pay_request_id;
        }
    }
    $chk_row3 = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE id='" . $all_id_safe . "'");
    if ($chk_row3 && mysqli_num_rows($chk_row3) == 0) {
        $q2 = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE pay_request_id='" . mysqli_real_escape_string($con, $pay_id) . "'");
        if ($q2 && ($r2 = mysqli_fetch_object($q2))) {
            $all_id = $r2->id;
        }
    }

    $fnlstat = mysqli_query($con, "UPDATE `fin_dd_pay_request` SET `current_aprvl_stage` = '" . $stageno . "',`payreq_status`='3' WHERE `pay_request_id`='" . $pay_id . "'");
    if ($fnlstat) {
        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('" . $pay_id . "', '" . $all_id . "', '$reqaprvlmsg', '$stageno','Recheck','$payreq_status','$stat_msg_by', '$created_on','$ipaddress','$group_id')");
        $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT payreq_by_id,pr_num,payreq_amt FROM `fin_dd_pay_request` WHERE `pay_request_id`='" . $pay_id . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        $reqst_num = $requestby->pr_num;
        /*notification */
        $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_dd` SET `status`='3' WHERE `payreq_id`='" . $pay_id . "'");
        $notificationmsg = "Payment Request for DD having Request No. "  . $reqst_num . "  Amount: RS " . $requestby->payreq_amt . " is Rechecked by " . $empname;
        sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        /*notification */

        $sts_dtls = "Recheck"; // put action status details
        $module_dtls = "finance/payment/ddPayment/dd_payreq_view.php?id=" . $payreqid;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqby_id, $sub_sub_module, $sub_sub_sub_module);
    }
    echo 1;
}

//For Hold action
if ($_POST['action'] == 'hold') {
    $payreqid = $_POST['rowid']; // may be all row id
    $allpayreqid = $_POST['payrequestid']; // may be pay_request_id
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $requestfor = $_POST['requestfor'];

    $hold_days = $_POST['holdDays'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['request_amount'];
    $group_id = $_POST['group_id'];
    $reqby_id = $_POST['reqby_id'];


    $payreq_status = 4;

    // Normalize IDs
    $all_id = $payreqid; // assume row id
    $pay_id = $allpayreqid; // assume pay_request_id
    $pay_id_safe = mysqli_real_escape_string($con, $pay_id);
    $all_id_safe = mysqli_real_escape_string($con, $all_id);
    $chk_pay4 = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE pay_request_id='" . $pay_id_safe . "'");
    if ($chk_pay4 && mysqli_num_rows($chk_pay4) == 0) {
        $q = mysqli_query($con, "SELECT id, pay_request_id FROM fin_dd_pay_request WHERE id='" . $pay_id_safe . "'");
        if ($q && ($r = mysqli_fetch_object($q))) {
            $all_id = $r->id;
            $pay_id = $r->pay_request_id;
        }
    }
    $chk_row4 = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE id='" . $all_id_safe . "'");
    if ($chk_row4 && mysqli_num_rows($chk_row4) == 0) {
        $q2 = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE pay_request_id='" . mysqli_real_escape_string($con, $pay_id) . "'");
        if ($q2 && ($r2 = mysqli_fetch_object($q2))) {
            $all_id = $r2->id;
        }
    }

    $fnlstat = mysqli_query($con, "UPDATE `fin_dd_pay_request` SET `payreq_status`='4' WHERE `pay_request_id`='" . $pay_id . "'");
    if ($fnlstat) {
        $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`,`hold_days`,`hold_end_date`, `created_on`,`ipaddress`,`group_id`) VALUES ('" . $pay_id . "', '" . $all_id . "', '$reqaprvlmsg', '$stageno','Hold','$payreq_status','$stat_msg_by','$hold_days','$hold_end_date', '$created_on','$ipaddress','$group_id')");
        $transporterdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '" . $pay_id . "' AND `payreq_status` = '4'");
        $final_req = mysqli_fetch_object($transporterdetails);
        $last_id = $final_req->payreqid;
        $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='" . $final_req->stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT payreq_by_id,pr_num,payreq_amt FROM `fin_dd_pay_request` WHERE `pay_request_id`='" . $pay_id . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        $reqst_num = $requestby->pr_num;
        /*notification */
        $notificationmsg = "Payment Request for DD having Request No. "  . $reqst_num . "  Amount: RS " . $requestby->payreq_amt . " is Hold by " . $empname;
        sendWfnotification($con, $notificationmsg, $last_id, "Payment Request", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        /*notification */
        $sts_dtls = "Hold"; // put action status details
        $module_dtls = "finance/payment/ddPayment/dd_payreq_view.php?id=" . $payreqid;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqby_id, $sub_sub_module, $sub_sub_sub_module);
    }
    echo 1;
}

//for release action
if ($_POST['action'] == 'release') {
    $rowid = $_POST['rowid']; //request id fin_dd_pay_request (id)
    $payreqid = $_POST['payrequestid']; //payment request id fin_dd_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $requestfor = $_POST['requestfor'];

    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['request_amount'];
    $group_id = $_POST['group_id'];


    $main_table = "fin_dd_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $approve = "payreq_status";
    $refidcol = "payreqid"; // parent id coulmn name in approval details table
    $approvercol = "stat_msg_by"; // approved by column name in approval details table
    $reqby_id = $_POST['reqby_id'];

    // Normalize IDs: ensure $rowid = fin_dd_pay_request.id and $payreqid = fin_dd_pay_request.pay_request_id
    $payreqid_safe_r = mysqli_real_escape_string($con, $payreqid);
    $rowid_safe_r = mysqli_real_escape_string($con, $rowid);
    $chk_pay_r = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE pay_request_id='" . $payreqid_safe_r . "'");
    if ($chk_pay_r && mysqli_num_rows($chk_pay_r) == 0) {
        $q = mysqli_query($con, "SELECT id, pay_request_id FROM fin_dd_pay_request WHERE id='" . $payreqid_safe_r . "'");
        if ($q && ($r = mysqli_fetch_object($q))) {
            $rowid = $r->id;
            $payreqid = $r->pay_request_id;
        }
    }
    $chk_row_r = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE id='" . $rowid_safe_r . "'");
    if ($chk_row_r && mysqli_num_rows($chk_row_r) == 0) {
        $q2 = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE pay_request_id='" . mysqli_real_escape_string($con, $payreqid) . "'");
        if ($q2 && ($r2 = mysqli_fetch_object($q2))) {
            $rowid = $r2->id;
        }
    }

    if ($stageno == 0) {
        $updstat = mysqli_query($con, "UPDATE `fin_dd_pay_request` SET `current_aprvl_stage` = '" . $stageno . "',`payreq_status`='0' WHERE `pay_request_id`='" . $payreqid . "'");
    } else {
        $updstat = mysqli_query($con, "UPDATE `fin_dd_pay_request` SET `payreq_status`='2' WHERE `pay_request_id`='" . $payreqid . "'");
    }

    if ($updstat) {
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_dd_pay_request` WHERE `pay_request_id` = '" . $payreqid . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $final_req_amt = $requestrecord->payreq_amt;
        $requestid = $requestrecord->payreq_by_id;
        $paystatus = $requestrecord->payreq_status;
        $reqst_num = $requestrecord->pr_num;
        if ($paystatus == '1') {
            $notificationmsg = "Payment Request for DD having Request Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestid, "finance/payment/mngmypayreq.php", '');
        } elseif ($paystatus == '0' || $paystatus == '2') {
            $notificationmsg = "Payment Request for DD having Request No. "  . $reqst_num . "  Amount of: RS " . $final_req_amt . " Release By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestid, "finance/payment/mngmypayreq.php", '');
        }
        $detailssql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$payreqid', '$rowid', '$reqaprvlmsg', '$stageno','Release','95','$stat_msg_by', '$created_on','$ipaddress','$group_id')");
        if ($detailssql) {
            $expnmsg_sql =  "UPDATE $details_table SET payreq_status ='96'  WHERE payreqid = '" . $payreqid . "' AND payreq_status= '4' ";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            $sts_dtls = "Release"; // put action status details
            $module_dtls = "finance/payment/ddPayment/dd_payreq_view.php?id=" . $payreqid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqby_id, $sub_sub_module, $sub_sub_sub_module);
            echo 1;
        }
    }
}

?>
