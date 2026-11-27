<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";
?>
<?php

$module          = "Finance";
$sub_module      = "Payment";
$sub_sub_module  = "Transport Payment";
$sub_sub_module2 = " ";

//For approve action
if ($_POST['action'] == 'approved') {
    $rowid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $payreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = mysqli_real_escape_string($con,$_POST['reqaprvlmsg']);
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
    $reqby_id = $_POST['created_by'];
    $orgn_id = $_POST['orgn_id']; 
    $group_id_nm = $_POST['group_id_nm']; 
    $group_id = $_POST['group_id'];

    $main_table = "fin_all_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $approve = "payreq_status";
    $refidcol = "payreqid"; // parent id coulmn name in approval details table
    $approvercol ="stat_msg_by";// approved by column name in approval details table
    $stageNoCol    = "reqaprvstg";

    $resultdatas = getapprovaldetails($con,$menuid,$stageno,$request_amount,$payreqid,$status,$details_table,$refidcol,$approvercol,$approve,$project_id,$subproj_id,$dept_id,$reqby_id,$orgn_id,$stageNoCol,$group_id_nm, $group_id);

    $nstatus = $resultdatas[0];//status  for main table
    $custage = $resultdatas[1];// stage no for main table
    $apstatus = $resultdatas[2];//status for history table
    $remark = $resultdatas[3];//remark for history table
    $apprvstageno = $resultdatas[4];//stage no for history table
    $apprvgroupid = $resultdatas[5];

    $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage` = '" . $custage . "',`payreq_status`='" . $nstatus . "' WHERE `pay_request_id`='" . $payreqid . "'");

    if ($updstat) {
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $payreqid . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $final_req_amt = $requestrecord->payreq_amt;
        $requestid = $requestrecord->payreq_by_id;
        $paystatus = $requestrecord->payreq_status;
        $project_id = $requestrecord->project_id;
        $subproj_id = $requestrecord->sub_prj;
        $reqst_num = $requestrecord->pr_num;
        if ($paystatus == '1') {
            $notificationmsg = "Payment Request for Transporter having Request No. "  .$reqst_num . " Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $rowid, "Payment Request", '', '', $requestid, "finance/Pending_apvl_payReq/Transport_payRequest.php", '');
            $sts_dtls    = "Final Approval";
            $module_dtls = 'finance/CreditLimit/TransportCrL/transport_crdt_lmt_view.php?id=' . $id . '&pg_type=all';
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        } elseif ($paystatus == '2') {
            $url = 'finance/payapproval_transporter.php';
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $requestid);
            $employeeid = getapprover($con, $menuid, $apprvstageno, $paystatus, $project_id, $subproj_id, $deptid, $final_req_amt, $requestid);
            $notificationmsg = "Payment Request For Transporter having Request No. "  .$reqst_num . " Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $employeeid, "finance/Pending_apvl_payReq/Transport_payRequest.php", '');
            $sts_dtls    = "Approved";
            $module_dtls = 'finance/CreditLimit/TransportCrL/transport_crdt_lmt_view.php?id=' . $id . '&pg_type=' . $lo_type . '';
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        }
        $detailssql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$payreqid', '$rowid', '$reqaprvlmsg', '$apprvstageno','$remark','$apstatus','$stat_msg_by', '$created_on','$ipaddress','$apprvgroupid')");

        if ($detailssql) {
            echo 1;
        }
    }
}

//For reject action
if ($_POST['action'] == 'reject') {
    $payreqid = $_POST['rowid']; //row id
    $allpayreqid = $_POST['payrequestid']; //request id
    $reqaprvlmsg = mysqli_real_escape_string($con,$_POST['reqaprvlmsg']);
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
    $reqby_id = $_POST['created_by'];
    $orgn_id = $_POST['orgn_id']; 
    $group_id_nm = $_POST['group_id_nm']; 
    $group_id = $_POST['group_id'];

    $payreq_status = 6;

    $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `pay_request_id`='$allpayreqid'");
    if ($fnlstat) {
        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$stageno','Reject','$payreq_status','$stat_msg_by', '$created_on','$ipaddress','$group_id')");
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='" . $allpayreqid . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        $reqst_num = $requestby->pr_num;
        /*notification */
            $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_transporter` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $notificationmsg = "Payment Request for Transporter having Request No. "  .$reqst_num . " Amount: RS " . $requestby->payreq_amt . " is Rejected by " . $empname;
            sendWfnotification($con, $notificationmsg, $payreqid, "Transporter", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        /*notification */
    }
    echo 1;
}

//For recheck action
if ($_POST['action'] == 'recheck') {
    $payreqid = $_POST['rowid']; //row id
    $allpayreqid = $_POST['payrequestid']; //request id
    $reqaprvlmsg = mysqli_real_escape_string($con,$_POST['reqaprvlmsg']);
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
    $reqby_id = $_POST['created_by'];
    $orgn_id = $_POST['orgn_id']; 
    $group_id_nm = $_POST['group_id_nm']; 
    $group_id = $_POST['group_id'];

    $payreq_status = 3;

    $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='3' WHERE `pay_request_id`='$allpayreqid'");
    if ($fnlstat) {
        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$stageno','Recheck','$payreq_status','$stat_msg_by', '$created_on','$ipaddress','$group_id')");
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='" . $allpayreqid . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        $reqst_num = $requestby->pr_num;
        /*notification */
            $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_transporter` SET `status`='3' WHERE `payreq_id`='" . $allpayreqid . "'");
            $notificationmsg = "Payment Request for Transporter having Request No. "  .$reqst_num . " Amount: RS " . $requestby->payreq_amt . " is Rechecked by " . $empname;
            sendWfnotification($con, $notificationmsg, $payreqid, "Transporter", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        /*notification */
    }
    echo 1;
}

//For Hold action
if ($_POST['action'] == 'hold') {
    $payreqid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $allpayreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = mysqli_real_escape_string($con,$_POST['reqaprvlmsg']);
    $requestfor = $_POST['requestfor'];
    $hold_days = $_POST['holdDays'];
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
    $reqby_id = $_POST['created_by'];
    $orgn_id = $_POST['orgn_id']; 
    $group_id_nm = $_POST['group_id_nm']; 
    $group_id = $_POST['group_id'];

    $payreq_status = 4;
    
    $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='4' WHERE `pay_request_id`='" . $allpayreqid . "'");
    if ($fnlstat) {
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`,`hold_days`,`hold_end_date`, `created_on`,`ipaddress`,`group_id`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$stageno','Hold','$payreq_status','$stat_msg_by','$hold_days','$hold_end_date', '$created_on','$ipaddress','$group_id')");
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
            $notificationmsg = "Payment Request for Transporter having Request No. "  .$reqst_num . " Amount: RS " . $requestby->payreq_amt . " is Hold by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Transporter", '', '', $requestbyid, "finance/Pending_apvl_payReq/Transport_payRequest.php?tab_type=hld", '');
        /*notification */
    }
    echo 1;
}

//for release action
if ($_POST['action'] == 'release') {
    $rowid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $payreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = mysqli_real_escape_string($con,$_POST['reqaprvlmsg']);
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
    $reqby_id = $_POST['created_by'];
    $orgn_id = $_POST['orgn_id']; 
    $group_id_nm = $_POST['group_id_nm']; 
    $group_id = $_POST['group_id'];

    $main_table = "fin_all_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $approve = "payreq_status";
    $refidcol = "payreqid"; // parent id coulmn name in approval details table
    $approvercol ="stat_msg_by";// approved by column name in approval details table

    if($stageno == 0){
        $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage` = '" . $stageno . "',`payreq_status`='0' WHERE `pay_request_id`='" . $payreqid . "'");
    }else{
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
            $notificationmsg = "Payment Request for Transporter having Request No. "  .$reqst_num . " Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $rowid, "Payment Request", '', '', $requestid, "finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php", '');

        } elseif ($paystatus == '2' || $paystatus == '0') {
            // $url = 'finance/payapproval_transporter.php';
            // $menuid = getMenuById($con, $url);
            // $deptid = getdeptid($con, $requestid);
            // $employeeid = getapprover($con, $menuid, $stageno, $paystatus, '', '', $deptid, $final_req_amt, $requestid);
            $notificationmsg = "Payment Request for Transporter having Request No. "  .$reqst_num . " Amount of: RS " . $final_req_amt . " Release By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $rowid, "Payment Request", '', '', $requestid, "finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php", '');
        }
        $detailssql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$payreqid', '$rowid', '$reqaprvlmsg', '$stageno','Release','95','$stat_msg_by', '$created_on','$ipaddress','$group_id')");
        if ($detailssql) {
            
            $expnmsg_sql=  "UPDATE $details_table SET payreq_status ='96'  WHERE payreqid = '".$payreqid."' AND payreq_status= '4' ";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            echo 1;
        }
    }
}
?>