<?php require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include_once("../../../erp_reports/all_activity/function.php");

//For approve action

if ($_POST['action'] == 'approved') {
    $rowid       = $_POST['rowid']; //request id fin_all_pay_request (id)
    $payreqid    = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $requestfor  = $_POST['requestfor'];

    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on  = date('Y-m-d H:i:s');
    $ipaddress   = $_SERVER['REMOTE_ADDR'];

    $menuid         = $_POST['menuid'];
    $stageno        = $_POST['stageno']; // current stage
    $status         = $_POST['status'];  // current status
    $request_amount = $_POST['request_amount'];

    $main_table    = "fin_all_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $hstatus       = "payreq_status";
    $refidcol      = "payreqid"; // parent id coulmn name in approval details table
    $approvercol   = "stat_msg_by"; // approved by column name in approval details table

    $requestdetails = mysqli_query($con, "SELECT payreq_amt, payreq_by_id, payreq_status, project_id,sub_prj,pr_num,organisation_id FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $payreqid . "'");
    $requestrecord  = mysqli_fetch_object($requestdetails);

    $final_req_amt  = $requestrecord->payreq_amt;
    $requestid      = $requestrecord->payreq_by_id;
    $paystatus      = $requestrecord->payreq_status;

    $project_id     = $requestrecord->project_id;
    $subproj_id     = $requestrecord->sub_prj;
    $org_id         = $requestrecord->organisation_id;
    $reqst_num      = $requestrecord->pr_num;
    $dept_id        = getdeptid($con, $stat_msg_by);

    $stage_no_name = "reqaprvstg";
    $group_id_name = 'group_id';
    $where         = "payreqid = '$payreqid' ORDER BY `id` DESC LIMIT 1";
    $groupid       = getDbResult($con, $group_id_name, $details_table, $where);

    $resultdatas  = getapprovaldetails($con, $menuid, $stageno, $request_amount, $payreqid, $status, $details_table, $refidcol, $approvercol, $hstatus, $project_id, $subproj_id, $dept_id, $stat_msg_by, $org_id, $stage_no_name, $group_id_name, $groupid);

    list($nstatus, $custage, $apstatus, $remark, $apprvstageno, $group_id) = $resultdatas; //status  for main table // stage no for main table //status for history table  //remark for history table  //stage no for history table // Group id

    $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage` = '" . $custage . "',`payreq_status`='" . $nstatus . "' WHERE `pay_request_id`='" . $payreqid . "'");

    if ($updstat) {

        //========================= 
        //         Activity
        // =========================
        $module          = "Finance";
        $sub_module      = "Payment";
        $sub_sub_module  = "My Payment Request";
        $sub_sub_module2 = "View Collection Payment Request Details";
        $module_dtls     = "finance/payment/collectionPayment/collection_view.php?id=" . $payreqid;

        if ($paystatus == '1') {
            $notificationmsg = "Payment Request for Collection having Request No. "  . $reqst_num . "  Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $rowid, "Payment Request", '', '', $requestid, "finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php", '');

            $sts_dtls        = "Final Approval"; // put action status details
        } elseif ($paystatus == '2') {
            $url             = 'finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php';
            $menuid          = getMenuById($con, $url);
            $deptid          = getdeptid($con, $requestid);
            $employeeid      = getapprover($con, $menuid, $apprvstageno, $paystatus, $project_id, $subproj_id, $deptid, $final_req_amt, $requestid);
            $notificationmsg = "Payment Request for Collection having Request No. "  . $reqst_num . "  Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $employeeid, "finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php", '');

            $sts_dtls        = "Approved"; // put action status details
        }
        $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $stat_msg_by, $sub_sub_module, $sub_sub_module2);

        $detailssql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$payreqid', '$rowid', '$reqaprvlmsg', '$apprvstageno','$remark','$apstatus','$stat_msg_by', '$created_on','$ipaddress','$group_id')");

        if ($detailssql) {
            echo 1;
        }
    }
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

    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['request_amount'];

    $group_id_name = 'group_id';
    $where         = "payreqid = '$payreqid' ORDER BY `id` DESC LIMIT 1";
    $groupid       = getDbResult($con, $group_id_name, "fin_payreq_aprvl_msg", $where);

    $payreq_status = 6;

    $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `pay_request_id`='$allpayreqid'");
    if ($fnlstat) {

        //========================= 
        //         Activity
        // =========================
        $module          = "Finance";
        $sub_module      = "Payment";
        $sub_sub_module  = "My Payment Request";
        $sub_sub_module2 = "View Collection Payment Request Details";
        $module_dtls     = "finance/payment/collectionPayment/collection_view.php?id=" . $payreqid;
        $sts_dtls        = "Rejected"; // put action status details
        $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $stat_msg_by, $sub_sub_module, $sub_sub_module2);


        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$stageno','Reject','$payreq_status','$stat_msg_by', '$created_on','$ipaddress','$groupid')");
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='" . $allpayreqid . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        $reqst_num = $requestby->pr_num;
        /*notification */
        $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_collection` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
        $notificationmsg = "Payment Request for Collection having Request No. "  . $reqst_num . "  Amount: RS " . $requestby->payreq_amt . " is Rejected by " . $empname;
        sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        /*notification */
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

    $payreq_status = 3;

    $group_id_name = 'group_id';
    $where         = "payreqid = '$payreqid' ORDER BY `id` DESC LIMIT 1";
    $groupid       = getDbResult($con, $group_id_name, "fin_payreq_aprvl_msg", $where);

    $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='3' WHERE `pay_request_id`='$allpayreqid'");
    if ($fnlstat) {
        //========================= 
        //         Activity
        // =========================
        $module          = "Finance";
        $sub_module      = "Payment";
        $sub_sub_module  = "My Payment Request";
        $sub_sub_module2 = "View Collection Payment Request Details";
        $module_dtls     = "finance/payment/collectionPayment/collection_view.php?id=" . $payreqid;
        $sts_dtls        = "Rechecked"; // put action status details
        $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $stat_msg_by, $sub_sub_module, $sub_sub_module2);

        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$stageno','Recheck','$payreq_status','$stat_msg_by', '$created_on','$ipaddress','$groupid')");
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='" . $allpayreqid . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        $reqst_num = $requestby->pr_num;
        /*notification */
        $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_collection` SET `status`='3' WHERE `payreq_id`='" . $allpayreqid . "'");
        $notificationmsg = "Payment Request for Collection having Request No. "  . $reqst_num . "  Amount: RS " . $requestby->payreq_amt . " is Rechecked by " . $empname;
        sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        /*notification */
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

    $payreq_status = 4;

    $group_id_name = 'group_id';
    $where         = "payreqid = '$payreqid' ORDER BY `id` DESC LIMIT 1";
    $groupid       = getDbResult($con, $group_id_name, "fin_payreq_aprvl_msg", $where);

    $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='4' WHERE `pay_request_id`='" . $allpayreqid . "'");
    if ($fnlstat) {
        //========================= 
        //         Activity
        // =========================
        $module          = "Finance";
        $sub_module      = "Payment";
        $sub_sub_module  = "My Payment Request";
        $sub_sub_module2 = "View Collection Payment Request Details";
        $module_dtls     = "finance/payment/collectionPayment/collection_view.php?id=" . $payreqid;
        $sts_dtls        = "Hold"; // put action status details
        $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $stat_msg_by, $sub_sub_module, $sub_sub_module2);

        $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`,`hold_days`,`hold_end_date`, `created_on`,`ipaddress`,`group_id`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$stageno','Hold','$payreq_status','$stat_msg_by','$hold_days','$hold_end_date', '$created_on','$ipaddress','$groupid')");
        $transporterdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '" . $allpayreqid . "' AND `payreq_status` = '4'");
        $final_req = mysqli_fetch_object($transporterdetails);
        $last_id = $final_req->payreqid;
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='" . $final_req->stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='" . $allpayreqid . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        $reqst_num = $requestby->pr_num;
        /*notification */
        $notificationmsg = "Payment Request for Collection having Request No. "  . $reqst_num . "  Amount: RS " . $requestby->payreq_amt . " is Hold by " . $empname;
        sendWfnotification($con, $notificationmsg, $last_id, "Payment Request", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        /*notification */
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


    $main_table = "fin_all_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $approve = "payreq_status";
    $refidcol = "payreqid"; // parent id coulmn name in approval details table
    $approvercol = "stat_msg_by"; // approved by column name in approval details table

    $group_id_name = 'group_id';
    $where         = "payreqid = '$payreqid' ORDER BY `id` DESC LIMIT 1";
    $groupid       = getDbResult($con, $group_id_name, "fin_payreq_aprvl_msg", $where);

    if ($stageno == 0) {
        $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage` = '" . $stageno . "',`payreq_status`='0' WHERE `pay_request_id`='" . $payreqid . "'");
    } else {
        $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='2' WHERE `pay_request_id`='" . $payreqid . "'");
    }

    if ($updstat) {

        //========================= 
        //         Activity
        // =========================
        $module          = "Finance";
        $sub_module      = "Payment";
        $sub_sub_module  = "My Payment Request";
        $sub_sub_module2 = "View Collection Payment Request Details";
        $module_dtls     = "finance/payment/collectionPayment/collection_view.php?id=" . $payreqid;
        $sts_dtls        = "Released"; // put action status details
        $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $stat_msg_by, $sub_sub_module, $sub_sub_module2);

        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $payreqid . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $final_req_amt = $requestrecord->payreq_amt;
        $requestid = $requestrecord->payreq_by_id;
        $paystatus = $requestrecord->payreq_status;
        $reqst_num = $requestrecord->pr_num;
        if ($paystatus == '1') {
            $notificationmsg = "Payment Request for Collection having Request Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestid, "finance/payment/mngmypayreq.php", '');
        } elseif ($paystatus == '0' || $paystatus == '2') {
            // $url = 'finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php';
            // $menuid = getMenuById($con, $url);
            // $deptid = getdeptid($con, $requestid);
            // $employeeid = getapprover($con, $menuid, $stageno, $paystatus, '', '', $deptid, $final_req_amt, $requestid);
            $notificationmsg = "Payment Request for Collection having Request No. "  . $reqst_num . "  Amount of: RS " . $final_req_amt . " Release By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestid, "finance/payment/mngmypayreq.php", '');
        }
        $detailssql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$payreqid', '$rowid', '$reqaprvlmsg', '$stageno','Release','95','$stat_msg_by', '$created_on','$ipaddress','$groupid')");
        if ($detailssql) {
            $expnmsg_sql =  "UPDATE $details_table SET payreq_status ='96'  WHERE payreqid = '" . $payreqid . "' AND payreq_status= '4' ";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            echo 1;
        }
    }
}

if (isset($_POST['dbtr_typ'])) {
    $dbtrtype = mysqli_real_escape_string($con, $_POST['dbtr_typ']);
    $partynm = 'companynm';
    $pancol = 'pan';
    $tancol = 'tan';
    $lnkwith = 'fin_customers';
    echo getDebtorTypeDetails($con, $partynm, $pancol, $tancol, $lnkwith, $dbtrtype);
}
?>
<?php
// for details of pan,department of party name
function getDebtorTypeDetails($con, $partyColumn, $panColumn, $tanColumn, $lnkwith, $dbtrtype = '')
{
    $options = '<option value="">---- Select Employee ----</option>';

    $table = mysqli_real_escape_string($con, $lnkwith);

    $query_str = "SELECT id, `$partyColumn`, `$panColumn`, `$tanColumn`, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt FROM `$table` WHERE `status`='1'";

    if ($dbtrtype) {
        $query_str .= " AND group_subtype='" . mysqli_real_escape_string($con, $dbtrtype) . "'";
    }

    $query = mysqli_query($con, $query_str);

    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $pan = '';
            if ($row['pan_or_tan_prefer'] == 0) {
                $pan = $row[$panColumn];
            } elseif ($row['pan_or_tan_prefer'] == 1) {
                $pan = $row[$tanColumn];
            }

            // Get state name
            $state = '';
            $getstate = mysqli_query($con, "SELECT sname FROM prj_state WHERE id='" . mysqli_real_escape_string($con, $row['supplyplace']) . "'");
            if ($statede = $getstate->fetch_object()) {
                $state = $statede->sname;
            }

            $phone = htmlspecialchars($row['bilphone']);
            $depart = htmlspecialchars($row['dprtmnt']);
            $partyName = htmlspecialchars($row[$partyColumn]);

            $optionName = $partyName . ' (' . htmlspecialchars($pan) . ', ' . htmlspecialchars($state) . ', ' . $phone . ', ' . htmlspecialchars($depart) . ')';

            $options .= '<option value="' . htmlspecialchars($row['id']) . '">' . $optionName . '</option>';
        }
    }

    return $options;
}
?>