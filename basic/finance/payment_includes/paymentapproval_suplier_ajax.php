<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
include_once "../../erp_reports/all_activity/function.php";


$module = "Finance";
$sub_module = "Payment";
$sub_sub_module = "Payment Approvals";
$sub_sub_sub_module = "Supplier";


if ($_POST['action'] == 'approved') {
    $rowid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $payreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = $_POST['reqaprvlmsg'];
    $requestfor = $_POST['requestfor'];

    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno'];
    $status = $_POST['status'];
    $request_amount = $_POST['request_amount'];
    
    $project_id = $_POST['project_id'];
    $subproj_id = $_POST['subproj_id'];
    $dept_id = $_POST['dept_id'];
    $reqby_id = $_POST['reqby_id'];
    $orgn_id = $_POST['orgn_id'];

    $main_table = "fin_all_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $approve = "payreq_status";
    $refidcol = "allpayreqid"; // parent id coulmn name in approval details table
    $approvercol ="stat_msg_by";// approved by column name in approval details table
    $stageNoCol = "reqaprvstg";

    mysqli_begin_transaction($con);  // Start transaction

    try {
        
        $group_id_nm = "group_id";
        $where = "$refidcol = '$rowid' ORDER BY `id` DESC LIMIT 1";
        $group_id = getDbResult($con,$group_id_nm , $details_table, $where);
        
        $resultdatas = getapprovaldetails($con,$menuid,$stageno,$request_amount,$rowid,$status,$details_table,$refidcol,$approvercol,$approve,$project_id, $subproj_id, $dept_id, $reqby_id, $orgn_id,$stageNoCol,$group_id_nm,$group_id);
        //print_r($resultdatas);exit;
        $nstatus = $resultdatas[0];//status  for main table
        $custage = $resultdatas[1];// stage no for main table
        $apstatus = $resultdatas[2];//status for history table
        $remark = $resultdatas[3];//remark for history table
        $apprvstageno = $resultdatas[4];//stage no for history table
        $apprvgroupid = $resultdatas[5];//group id for history table

        $updstat = mysqli_query($con, "UPDATE `$main_table` SET `current_aprvl_stage` = '$custage', `payreq_status` = '$nstatus' WHERE `pay_request_id` = '$payreqid'");
        if (!$updstat) throw new Exception("Failed to update main table");

        $requestdetails = mysqli_query($con, "SELECT * FROM `$main_table` WHERE `pay_request_id` = '$payreqid'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        if (!$requestrecord) throw new Exception("Request record not found");
        // update query for emergencypay
        $emergency_pay = $requestrecord->emergency_pay;
        $final_req_amt = $requestrecord->payreq_amt;
        $requestid = $requestrecord->payreq_by_id;
        $paystatus = $requestrecord->payreq_status;

        if ($paystatus == '1') {
            // Due to online payment it is commented on 20-09-2025
            // if ($emergency_pay == 1) {
            //     $banking_st_update = mysqli_query($con, "INSERT INTO fin_all_payment_finapprv(req_type,payreq_id,stg_no,bank_id,apprv_by,apprv_msg,reqstfor,created_on) VALUES ('1','$payreqid','$appro_stage_no','','$stat_msg_by','Emergency payment','$requestfor','$created_on')");
            //     if (!$banking_st_update) throw new Exception("Failed to insert emergency payment approval");

            //     $bank_sts_update = mysqli_query($con, "UPDATE `$main_table` SET bank_payment_sts='1' WHERE pay_request_id='$payreqid'");
            //     if (!$bank_sts_update) throw new Exception("Failed to update bank status");
            // }
            $sts_dtls = "Final Approved"; // put action status details
            $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $payreqid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);

            $notificationmsg = "Payment Request having Request Amount of: RS $final_req_amt Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $last_id, "Payment Request", '', '', $requestid, "finance/payment/mngmypayreq.php", '');

        } elseif ($paystatus == '2') {

            $deptid = getdeptid($con, $requestid);
            $employeeid = getapprover($con, $menuid, $apprvstageno, $paystatus, '', '', $deptid, $final_req_amt, $requestid);
            $notificationmsg = "Payment Request having Request Amount of: RS $final_req_amt Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $employeeid, $url, '');
            
            $sts_dtls = "Approved"; // put action status details
            $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $payreqid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
        }

        $detailssql = mysqli_query($con, "INSERT INTO `$details_table` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$payreqid', '$rowid', '$reqaprvlmsg', '$apprvstageno','$remark','$apstatus','$stat_msg_by', '$created_on','$ipaddress','$apprvgroupid')");
        if (!$detailssql) throw new Exception("Failed to insert approval details");

        mysqli_commit($con); // Everything succeeded
        echo 1;
    } catch (Exception $e) {
        mysqli_rollback($con); // Revert changes
        error_log("Approval Error: " . $e->getMessage()); // Optional: Log error
        echo json_encode([
            'status' => 0,
            'error' => $e->getMessage()
        ]);
    }
}

if ($_POST['action'] == 'hold') {
    $payreqid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $allpayreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = $_POST['reqaprvlmsg'];
    $requestfor = $_POST['requestfor'];

    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['request_amount'];
    $group_id = $_POST['group_id'];
    
    $payreq_status = 4;
    
    $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='4' WHERE `pay_request_id`='" . $allpayreqid . "'");
    if ($fnlstat) {
        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$stageno','Hold','$payreq_status','$stat_msg_by', '$created_on','$ipaddress','$group_id')");
        $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '" . $allpayreqid . "' AND `payreq_status` = '4'");
        $final_req = mysqli_fetch_object($supplierdetails);
        $last_id = $final_req->payreqid;
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='" . $final_req->stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='" . $allpayreqid . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        /*notification */
        if ($requestfor == "Supplier") {
            $notificationmsg = "Payment Request for Supplier having Request Amount: RS " . $requestby->payreq_amt . " is Hold by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Supplier", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
            $sts_dtls = "Hold"; // put action status details
            $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $payreqid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
        }
        /*notification */
    }
    echo 1;
}
if ($_POST['action'] == 'reject') {
    $payreqid = $_POST['rowid']; //row id
    $allpayreqid = $_POST['payrequestid']; //request id
    $reqaprvlmsg = $_POST['reqaprvlmsg'];
    $requestfor = $_POST['requestfor'];

    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['request_amount'];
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
        /*notification */
        if ($requestfor == "Supplier") {
            $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_supplier` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $fnlstat2 = mysqli_query($con, "UPDATE `fin_payment_request_supplier_pr` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $fnlstat3 = mysqli_query($con, "UPDATE `fin_payment_request_supplier_transport` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $notificationmsg = "Payment Request for Supplier having Request Amount: RS " . $requestby->payreq_amt . " is Rejected by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Supplier", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
            $sts_dtls = "Reject"; // put action status details
            $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $payreqid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
        }
        /*notification */
    }
    echo 1;
}
if ($_POST['action'] == 'release') {
    $rowid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $payreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = $_POST['reqaprvlmsg'];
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
    $refidcol = "allpayreqid"; // parent id coulmn name in approval details table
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

        if ($paystatus == '1') {
            $notificationmsg = "Payment Request having Request Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $last_id, "Payment Request", '', '', $requestid, "finance/payment/mngmypayreq.php", '');
        } elseif ($paystatus == '2') {
            if ($requestfor == 'Supplier') {
                $url = 'finance/payapproval_supplier.php';
            }
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $requestid);
            $employeeid = getapprover($con, $menuid, $stageno, $paystatus, '', '', $deptid, $final_req_amt, $requestid);
            $notificationmsg = "Payment Request having Request Amount of: RS " . $final_req_amt . " Release By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $employeeid, "$url", '');
            $sts_dtls = "Release"; // put action status details
            $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $payreqid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
        }
        $detailssql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$payreqid', '$rowid', '$reqaprvlmsg', '$stageno','Release','95','$stat_msg_by', '$created_on','$ipaddress','$group_id')");
        if ($detailssql) {
            $expnmsg_sql=  "UPDATE $details_table SET payreq_status ='96'  WHERE payreqid = '".$payreqid."' AND payreq_status= '4' ";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            echo 1;
        }
    }
}
if ($_POST['action'] == 'recheck') {
    $rowid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $payreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = $_POST['reqaprvlmsg'];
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
    $refidcol = "allpayreqid"; // parent id coulmn name in approval details table
    $approvercol ="stat_msg_by";// approved by column name in approval details table

    $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage` = '" . $stageno . "',`payreq_status`='3' WHERE `pay_request_id`='" . $payreqid . "'");


    if ($updstat) {
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $payreqid . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $final_req_amt = $requestrecord->payreq_amt;
        $requestid = $requestrecord->payreq_by_id;

        $detailssql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$payreqid', '$rowid', '$reqaprvlmsg', '$stageno','Recheck','3','$stat_msg_by', '$created_on','$ipaddress','$group_id')");
         $last_id = mysqli_insert_id($con);
        $notificationmsg = "Payment Request having Request Amount of: RS " . $final_req_amt . " Recheck By " . $_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con, $notificationmsg, $last_id, "Payment Request", '', '', $requestid, "finance/payment/mngmypayreq.php", '');
            $sts_dtls = "Recheck"; // put action status details
            $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $payreqid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
        echo 1;


    }
}
