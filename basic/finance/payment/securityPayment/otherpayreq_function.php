<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
error_reporting(E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR | E_PARSE);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

// Your code goes here...
include('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";


$module = "Finance";
$sub_module = "Payment";
$sub_sub_module = "Payment Approvals";
$sub_sub_sub_module = "Security";
?>
<?php
//For approve action


if ($_POST['action'] == 'approved') {
    $rowid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $payreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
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

    $main_table = "fin_all_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $approve = "payreq_status";
    $refidcol = "payreqid"; // parent id coulmn name in approval details table
    $approvercol = "stat_msg_by"; // approved by column name in approval details table
    $stageNoCol = "reqaprvstg";

    $group_id_nm = "group_id";
    $where = "$refidcol = '$rowid' ORDER BY `id` DESC LIMIT 1";
    $group_id = getDbResult($con, $group_id_nm, $details_table, $where);

    $resultdatas = getapprovaldetails($con, $menuid, $stageno, $request_amount, $payreqid, $status, $details_table, $refidcol, $approvercol, $approve, $project_id, $subproj_id, $dept_id, $reqby_id, $orgn_id, $stageNoCol, $group_id_nm, $group_id);
    //print_r($resultdatas);
    $nstatus = $resultdatas[0]; //status  for main table
    $custage = $resultdatas[1]; // stage no for main table
    $apstatus = $resultdatas[2]; //status for history table
    $remark = $resultdatas[3]; //remark for history table
    $apprvstageno = $resultdatas[4]; //stage no for history table
    $apprvgroupid = $resultdatas[5]; //group id for history table

    $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage` = '" . $custage . "',`payreq_status`='" . $nstatus . "' WHERE `pay_request_id`='" . $payreqid . "'");
    $requestdetails = mysqli_query($con, "SELECT payreq_amt,payreq_by_id,payreq_status,project_id,sub_prj,pr_num,organisation_id,emergency_pay FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $payreqid . "'");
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
    $employeeid = ($nstatus == 1) ? $requestrecord->payreq_by_id : getapprover($con, $menuid, $apprvstageno, $paystatus, $project_id, $subproj_id, $deptid, $final_req_amt, $requestid, $details_table, $refidcol, $rowid, $approve, $stageNoCol,$approvercol, $orgn_id, 'group_id', $group_id);

    if ($nstatus == 1) {
        // update query for normalpay bypass online payment 17.10.2025
        if ($emergency_pay != 1) {
            $banking_st_update = mysqli_query($con, "INSERT INTO fin_all_payment_finapprv(req_type,payreq_id,stg_no,bank_id,apprv_by,apprv_msg,reqstfor,created_on) VALUES ('1','$payreqid','$apprvstageno','','$stat_msg_by','Normal payment(Directly Assign)','$requestfor','$created_on')");
            if ($banking_st_update) {
                $bank_sts_update = mysqli_query($con, "UPDATE fin_all_pay_request SET bank_payment_sts='1' WHERE pay_request_id='$payreqid'");
            }
        }
        // insert query for pfr
        // insert query for pfr #Sreedhar Section
        $sql = mysqli_query($con, "SELECT x.id, x.oreqnum, x.res_person, x.pfr_comp_time, y.payreq_by_id FROM fin_payment_request_others x INNER JOIN fin_all_pay_request y ON (x.payreq_id = y.pay_request_id) WHERE x.payreq_id='" . $payreqid . "'");

        if ($sql && mysqli_num_rows($sql) > 0) {
            $data = mysqli_fetch_object($sql);
            $otherid = $data->id;
            $oreqnum = $data->oreqnum;
            $res_person = $data->res_person;
            $pfr_comp_time = $data->pfr_comp_time;
            $payreq_by_id = $data->payreq_by_id;
        }

        $sqlcheck = mysqli_query($con, "SELECT fin_oth_req_id FROM pfr WHERE fin_oth_req_id = '$otherid'");
        $row = mysqli_num_rows($sqlcheck);
        if ($row == 0) {
            $sql39 = mysqli_query($con, "INSERT INTO pfr(pr_num, res_person, fin_oth_req_id, amnt_asign, pfr_created_dt, status) VALUES ('$oreqnum', '$res_person', '$otherid', '$request_amount', '$created_on', '1')");
        }

        $date1 = new DateTime(date('Y-m-d', strtotime($pfr_comp_time)));
        $date2 = new DateTime(date('Y-m-d', strtotime($created_on)));

        $interval = $date1->diff($date2);
        $No_of_ReplyDays = $interval->format('%a');
        if ($No_of_ReplyDays == 0) $No_of_ReplyDays = 1;


        $sqlcheck = mysqli_query($con, "SELECT request_noId FROM mstr_au_hi_pfr WHERE request_noId = '$otherid'");
        $row = mysqli_num_rows($sqlcheck);
        if ($row == 0) {
            $sql3934 = mysqli_query($con, "INSERT INTO `mstr_au_hi_pfr`(`request_type`, `request_No`, `request_noId`, `responsible_person`, `req_Created_dt`, `req_Due_dt`, `Reply_days`, `created_by`, `status`, `LatestActionDt`) VALUES ('PFR','$oreqnum','$otherid','$res_person','$created_on','$pfr_comp_time','$No_of_ReplyDays','$payreq_by_id','0','$created_on')");
            $lastInsrtId = mysqli_insert_id($con);

            $sql3987 = mysqli_query($con, "INSERT INTO `mstr_au_hi_pfr_hist`(`referance_id`, `createdBy`, `createdOn`, `req_Due_dt`, `Reply_days`, `descp`, `ip_address`) VALUES ('$lastInsrtId','$payreq_by_id','$created_on','$pfr_comp_time','$No_of_ReplyDays','Request Created','$ipaddress')");
            // insert query for pfr #Sreedhar Section End hear ---------

        }


        // update query for fin_payment_request
        $updpayreq = mysqli_query($con, "UPDATE `fin_payment_request` SET `final_approved_date` = '" . $created_on . "' WHERE `id`='" . $payreqid . "'");
        $sts_dtls = "Final Approved"; // put action status details
        $module_dtls = "finance/payment/securityPayment/security_payreq_view.php?id=" . $payreqid;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqby_id, $sub_sub_module, $sub_sub_sub_module);
        $notificationmsg = "Payment Request for Security having Request No. "  . $reqst_num . "  Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
    } else {
        $sts_dtls = "Approved"; // put action status details
        $module_dtls = "finance/payment/securityPayment/security_payreq_view.php?id=" . $payreqid;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqby_id, $sub_sub_module, $sub_sub_sub_module);
        $notificationmsg = "Payment Request for Security having Request No. "  . $reqst_num . "  Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
    }
    $detailssql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$payreqid', '$rowid', '$reqaprvlmsg', '$apprvstageno','$remark','$apstatus','$stat_msg_by', '$created_on','$ipaddress','$apprvgroupid')");
    sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', $final_req_amt, $employeeid, "finance/Pending_apvl_payReq/Security_pending_apvl/Security_payRequest.php", '');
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

    $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `pay_request_id`='$allpayreqid'");
    if ($fnlstat) {
        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$stageno','Reject','$payreq_status','$stat_msg_by', '$created_on','$ipaddress','$group_id')");
        $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT payreq_by_id,pr_num,payreq_amt FROM `fin_all_pay_request` WHERE `pay_request_id`='" . $allpayreqid . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        $reqst_num = $requestby->pr_num;
        /*notification */
        $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_others` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
        $notificationmsg = "Payment Request for Security having Request No. "  . $reqst_num . "  Amount: RS " . $requestby->payreq_amt . " is Rejected by " . $empname;
        sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        /*notification */
        $sts_dtls = "Reject"; // put action status details
        $module_dtls = "finance/payment/securityPayment/security_payreq_view.php?id=" . $payreqid;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqby_id, $sub_sub_module, $sub_sub_sub_module);
    }
    echo 1;
}

//For recheck action
if ($_POST['action'] == 'recheck') {
    $payreqid = $_POST['rowid']; //row id
    $allpayreqid = $_POST['payrequestid']; //request id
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

    $main_table = "fin_all_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $approve = "payreq_status";
    $refidcol = "allpayreqid"; // parent id coulmn name in approval details table
    $approvercol = "stat_msg_by"; // approved by column name in approval details table

    $payreq_status = 3;

    $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage` = '" . $stageno . "',`payreq_status`='3' WHERE `pay_request_id`='$allpayreqid'");
    if ($fnlstat) {
        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$stageno','Recheck','$payreq_status','$stat_msg_by', '$created_on','$ipaddress','$group_id')");
        $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT payreq_by_id,pr_num,payreq_amt FROM `fin_all_pay_request` WHERE `pay_request_id`='" . $allpayreqid . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        $reqst_num = $requestby->pr_num;
        /*notification */
        $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_others` SET `status`='3' WHERE `payreq_id`='" . $allpayreqid . "'");
        $notificationmsg = "Payment Request for Security having Request No. "  . $reqst_num . "  Amount: RS " . $requestby->payreq_amt . " is Rechecked by " . $empname;
        sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        /*notification */

        $sts_dtls = "Recheck"; // put action status details
        $module_dtls = "finance/payment/securityPayment/security_payreq_view.php?id=" . $payreqid;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqby_id, $sub_sub_module, $sub_sub_sub_module);
    }
    echo 1;
}

//For Hold action
if ($_POST['action'] == 'hold') {
    $payreqid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $allpayreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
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

    $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='4' WHERE `pay_request_id`='" . $allpayreqid . "'");
    if ($fnlstat) {
        $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`,`hold_days`,`hold_end_date`, `created_on`,`ipaddress`,`group_id`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$stageno','Hold','$payreq_status','$stat_msg_by','$hold_days','$hold_end_date', '$created_on','$ipaddress','$group_id')");
        $transporterdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '" . $allpayreqid . "' AND `payreq_status` = '4'");
        $final_req = mysqli_fetch_object($transporterdetails);
        $last_id = $final_req->payreqid;
        $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='" . $final_req->stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT payreq_by_id,pr_num,payreq_amt FROM `fin_all_pay_request` WHERE `pay_request_id`='" . $allpayreqid . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        $reqst_num = $requestby->pr_num;
        /*notification */
        $notificationmsg = "Payment Request for Security having Request No. "  . $reqst_num . "  Amount: RS " . $requestby->payreq_amt . " is Hold by " . $empname;
        sendWfnotification($con, $notificationmsg, $last_id, "Payment Request", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        /*notification */
        $sts_dtls = "Hold"; // put action status details
        $module_dtls = "finance/payment/securityPayment/security_payreq_view.php?id=" . $payreqid;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqby_id, $sub_sub_module, $sub_sub_sub_module);
    }
    echo 1;
}

//for release action
if ($_POST['action'] == 'release') {
    $rowid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $payreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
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


    $main_table = "fin_all_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $approve = "payreq_status";
    $refidcol = "payreqid"; // parent id coulmn name in approval details table
    $approvercol = "stat_msg_by"; // approved by column name in approval details table
    $reqby_id = $_POST['reqby_id'];

    if ($stageno == 0) {
        $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage` = '" . $stageno . "',`payreq_status`='0' WHERE `pay_request_id`='" . $payreqid . "'");
    } else {
        $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='2' WHERE `pay_request_id`='" . $payreqid . "'");
    }

    if ($updstat) {
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $payreqid . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $final_req_amt = $requestrecord->payreq_amt;
        $requestid = $requestrecord->payreq_by_id;
        $paystatus = $requestrecord->payreq_status;
        $reqst_num = $requestrecord->pr_num;
        if ($paystatus == '1') {
            $notificationmsg = "Payment Request for Security having Request Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestid, "finance/payment/mngmypayreq.php", '');
        } elseif ($paystatus == '0' || $paystatus == '2') {
            $notificationmsg = "Payment Request for Security having Request No. "  . $reqst_num . "  Amount of: RS " . $final_req_amt . " Release By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestid, "finance/payment/mngmypayreq.php", '');
        }
        $detailssql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$payreqid', '$rowid', '$reqaprvlmsg', '$stageno','Release','95','$stat_msg_by', '$created_on','$ipaddress','$group_id')");
        if ($detailssql) {
            $expnmsg_sql =  "UPDATE $details_table SET payreq_status ='96'  WHERE payreqid = '" . $payreqid . "' AND payreq_status= '4' ";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            $sts_dtls = "Release"; // put action status details
            $module_dtls = "finance/payment/securityPayment/security_payreq_view.php?id=" . $payreqid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqby_id, $sub_sub_module, $sub_sub_sub_module);
            echo 1;
        }
    }
}


// Updated Code block sreedhar below 28-07-2026
if (isset($_POST['othrhead'])) {

    $othrhead = mysqli_real_escape_string($con, $_POST['othrhead']);
    $subtype_query = mysqli_query($con, " SELECT lnkwith,col_nm FROM fin_grouping_subtype WHERE id='$othrhead' ");
    $subtype = mysqli_fetch_object($subtype_query);

    if (!$subtype) {
        echo '<option value="">Subtype not found</option>';
        exit;
    }

    $lnkwith = $subtype->lnkwith;
    $col_nm  = $subtype->col_nm;

    /*--------------------------------------------------
    GST SLAB
    ---------------------------------------------------*/
    if ($lnkwith == 'fin_gst_slab') {

        $sql = " SELECT id,`$col_nm` FROM `$lnkwith` WHERE status='1' ";
        $query = mysqli_query($con, $sql);
        $options = '<option value="">-- Select Party --</option>';
        while ($row = mysqli_fetch_assoc($query)) {
            $options .= "<option value='" . $row['id'] . "'>" . htmlspecialchars($row[$col_nm]) . "</option>";
        }
        echo $options;
        exit;
    }

    if ($lnkwith == 'mstr_emp') {
        echo getEmployeeselectOption($con);
        exit;
    }


    if ($lnkwith == 'prj_optr_master') {
        $sql = "SELECT m.id, m.operatorid, m.operatorname, b.pan FROM prj_optr_master m LEFT JOIN prj_optr_bankdetails b     ON b.optrid=m.operatorid WHERE m.status='1' ORDER BY m.operatorname ";
        // For debugging
        echo "<!-- " . $sql . " -->";
        $query = mysqli_query($con, $sql);
        if (!$query) {
            die(mysqli_error($con));
        }
        $options = '<option value="">-- Select Party --</option>';
        while ($row = mysqli_fetch_assoc($query)) {
            $partyName = htmlspecialchars($row['operatorname']);
            $pan = '';
            if (!empty($row['pan'])) {
                $decode = base64_decode($row['pan'], true);

                if ($decode !== false) {
                    $pan = $decode;
                } else {
                    $pan = $row['pan'];
                }
            }
            if ($pan != '') {
                $label = $partyName . " (PAN : " . $pan . ")";
            } else {
                $label = $partyName;
            }
            $options .= "<option value='" . $row['id'] . "'>" . $label . "</option>";
        }
        echo $options;
        exit;
    }


    $pan_col = '';
    $tan_col = '';
    $tin_col = '';

    $result = mysqli_query($con, "SHOW COLUMNS FROM `$lnkwith`");
    while ($col = mysqli_fetch_assoc($result)) {
        $field = strtolower($col['Field']);
        if (in_array($field, array('pan', 'supplier_pan', 'vendor_pan')) && empty($pan_col)) {
            $pan_col = $col['Field'];
        }

        if (in_array($field, array('tan', 'supplier_tan', 'tsnprt_tan', 'vendor_tan')) && empty($tan_col)) {
            $tan_col = $col['Field'];
        }

        if (in_array($field, array('gstin', 'sup_tin_no', 'tin_no')) && empty($tin_col)) {
            $tin_col = $col['Field'];
        }
    }

    if (empty($pan_col) || empty($tan_col)) {
        echo '<option value="">PAN/TAN columns not found</option>';
        exit;
    }

    $ids = array();

    $ids_query = mysqli_query($con, " SELECT id FROM fin_grouping_subtype WHERE col_nm LIKE '%$companynm%' ");

    while ($r = mysqli_fetch_assoc($ids_query)) {
        $ids[] = $r['id'];
    }

    $where = '';

    if (!empty($ids) && in_array($othrhead, $ids)) {
        $where = " AND group_subtype='$othrhead'";
    }
    
    $statusCondition = "status = '1'";

    if ($lnkwith == 'prj_supplier') {
        $statusCondition .= " AND sup_status = '1'";
    } elseif ($lnkwith == 'prj_vendor') {
        $statusCondition .= " AND vendor_status = '1'";
    } elseif ($lnkwith == 'prj_transport') {
        $statusCondition .= " AND tport_status = '1'";
    }

    $sql = "SELECT id, `$col_nm`, `$pan_col` AS pan, `$tan_col` AS tan, `$tin_col` AS tin, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt FROM `$lnkwith` WHERE $statusCondition $where ";

    // For debugging
    echo "<!-- " . $sql . " -->";

    $query = mysqli_query($con, $sql);

    if (!$query) {
        die(mysqli_error($con));
    }

    $options = '<option value="">-- Select Party --</option>';

    while ($row = mysqli_fetch_assoc($query)) {

        $partyName = htmlspecialchars($row[$col_nm]);
        $pan = ($row['pan_or_tan_prefer'] == 0) ? $row['pan'] : $row['tan'];
        $tin = htmlspecialchars($row['tin']);
        $state = '';
        $state_id = mysqli_real_escape_string($con, $row['supplyplace']);
        $state_query = mysqli_query($con, " SELECT sname FROM prj_state WHERE id='$state_id' ");

        if ($state_row = mysqli_fetch_assoc($state_query)) {
            $state = $state_row['sname'];
        }

        $phone = htmlspecialchars($row['bilphone']);
        $dept = htmlspecialchars($row['dprtmnt']);
        $label = "$partyName (PAN: $pan / TIN: $tin / State: $state / Phone: $phone / Dept: $dept)";
        $options .= "<option value='" . $row['id'] . "'>" . $label . "</option>";
    }

    echo $options;
}