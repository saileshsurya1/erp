<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');

include_once("../../../erp_reports/all_activity/function.php");
$module          = "Finance";
$sub_module      = "Payment";
$sub_sub_module  = "Vendor Payment Request";

//======================================================================================
# Module Name: Finance Module
# Page Name: Transport invocie Entry Form
# Creation By: Sreedhar Panigrahi
# Modification Date: 03-10-2024 
# Database Tables: transport_actn_history,transport_details,transport_entry
//======================================================================================

$createdDate = date('Y-m-d');
$datetime = new DateTime();
$createdDateTime = $datetime->format('Y-m-d H:i:s');
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;
$sessionid = $_SESSION['ERP_SESS_ID'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];
$msg = '';
$url = 'finance/Pending_apvl_payReq/Vendor_payRequest.php';
$menuid = getMenuById($con, $url);
$sessioniddeptid = getdeptid($con, $sessionid);

/**
 * Reusable function for Recheck, Hold, and Release actions
 */
function handleApprovalProcess($con, $module, $sub_module, $sub_sub_module, $reqAmount, $main_table, $pay_request_id, $AllpayreTblId, $stageNo, $presentStatus, $remark, $messageField, $sessionid, $createdDateTime, $user_ip, $reqNo, $Sessionname, $CrbyId, $actionLabel)
{
    $descp = isset($_POST[$messageField]) ? mysqli_real_escape_string($con, $_POST[$messageField]) : '';

    $sqlCheck = mysqli_query($con, "SELECT current_aprvl_stage, payreq_status FROM $main_table WHERE id='$AllpayreTblId'");
    if (!$sqlCheck) throw new Exception(mysqli_error($con));
    $row = mysqli_fetch_object($sqlCheck);

    if ($row->payreq_status == $presentStatus && $row->current_aprvl_stage == $stageNo) {
        throw new Exception('Unable to process your request! Multiple submission not allowed.');
    }

    // Logic for Release (Status 95)
    if ($presentStatus == '95') {
        $presentStatusMntbl = ($stageNo != 0) ? 2 : 0;
    } else {
        $presentStatusMntbl = $presentStatus;
    }

    $querydt = mysqli_query($con, "UPDATE $main_table SET payreq_status='$presentStatusMntbl', current_aprvl_stage='$stageNo' WHERE id='$AllpayreTblId'");
    if (!$querydt) throw new Exception(mysqli_error($con));

    // FIXED: Added missing comma between $user_ip and '1'
    $insertHistory = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`, `group_id`) 
                      VALUES ('$pay_request_id', '$AllpayreTblId', '$descp', '$stageNo', '$remark', '$presentStatus', '$sessionid', '$createdDateTime', '$user_ip', '1')";

    if (!mysqli_query($con, $insertHistory)) {
        throw new Exception('Error inserting into History: ' . mysqli_error($con));
    }

    $last_HISiD = mysqli_insert_id($con);
    $notificationmsg = "Vendor Payment Request Having Request number : $reqNo is $actionLabel by: $Sessionname.";
    saveNotice($con, $last_HISiD, 'Vendor Payment', $reqNo, "finance/payment/VendorPayreq/VwvendorPayrqst.php?id=$pay_request_id&pvr=noti", $reqAmount, $notificationmsg, $CrbyId, $sessionid, $createdDateTime);

    $module_dtls = "finance/payment/VendorPayreq/VwvendorPayrqst.php?id=$pay_request_id&pvr=noti";
    storeAllActivity($con, $module, $sub_module, $module_dtls, $actionLabel, $user_ip, $sessionid, $sub_sub_module, "Vendor Payment Request");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType'])) {

    $formType = $_POST['formType'] ?? '';
    $common_required_fields = [
        'pay_request_id' => 'pay_request_id is Required',
        'formType' => 'formType is Required',
        'AllpayreTblId' => 'AllpayreTblId is Required'
    ];

    if (in_array($formType, ['ApproveSubmit', 'RecheckSubmit', 'HoldSubmit', 'ReleaseSubmit', 'CancelSubmit'])) {

        // Validate Required Fields
        foreach ($common_required_fields as $field => $label) {
            if (!isset($_POST[$field]) || $_POST[$field] === '') {
                echo json_encode(['status' => 'error', 'message' => "$label is missing in form submission."]);
                exit();
            }
        }

        $AllpayreTblId = mysqli_real_escape_string($con, $_POST['AllpayreTblId']);
        $pay_request_id_post = mysqli_real_escape_string($con, $_POST['pay_request_id']);

        mysqli_begin_transaction($con);

        try {
            $invQry = mysqli_query($con, "SELECT x.pay_request_id, x.organisation_id, x.payreq_by_id, x.pr_num, x.party_name, x.payreq_dt, x.project_id, x.sub_prj, x.payreq_amt, x.payreq_status, x.current_aprvl_stage FROM `fin_all_pay_request` x WHERE `id`='$AllpayreTblId'");
            if (!$invQry) throw new Exception(mysqli_error($con));
            $pmtData = mysqli_fetch_object($invQry);

            if (!$pmtData) throw new Exception("Request record not found.");

            $reqNo = $pmtData->pr_num;
            $pay_request_id = $pmtData->pay_request_id;
            $orgId = $pmtData->organisation_id;
            $CrbyId = $pmtData->payreq_by_id;
            $prjId = $pmtData->project_id;
            $sprjId = $pmtData->sub_prj;
            $stageNo = $pmtData->current_aprvl_stage;
            $status = $pmtData->payreq_status;
            $reqAmount = $pmtData->payreq_amt;
            $InvCreatordeptid = getdeptid($con, $CrbyId);

            $main_table = "fin_all_pay_request";
            $details_table = "fin_payreq_aprvl_msg";
            $refidcol = "allpayreqid";
            $approvercol = "stat_msg_by";
            $approve_field = "payreq_status";

            if (in_array($status, ['1', '6'])) {
                throw new Exception('Unable to process! Request is already Finalized or Cancelled.');
            }

            $group_idFrmHis = getDbResult($con, 'group_id', 'fin_payreq_aprvl_msg', "allpayreqid = '$AllpayreTblId' ORDER BY id DESC LIMIT 1");

            // Authorize User
            $approver = checkbutton($con, $menuid, $stageNo, $status, $prjId, $sprjId, $InvCreatordeptid, $reqAmount, 'fin_payreq_aprvl_msg', 'allpayreqid', $AllpayreTblId, 'stat_msg_by', 'payreq_status', $CrbyId, 'reqaprvstg', $orgId, 'group_id', $group_idFrmHis);
            $approvers_array = array_filter(explode(",", $approver));

            if (!in_array($sessionid, $approvers_array)) {
                throw new Exception('Not Authorized! Please refresh and check history.');
            }

            // Next Approval Details
            $resultdatas = getapprovaldetails($con, $menuid, $stageNo, $reqAmount, $AllpayreTblId, $status, $details_table, $refidcol, $approvercol, $approve_field, $prjId, $sprjId, $InvCreatordeptid, $CrbyId, $orgId, 'reqaprvstg', 'group_id', $group_idFrmHis);
            list($nstatus, $custage, $apstatus, $remark, $apprvstageno, $grpcheck_id) = $resultdatas;

            switch ($formType) {
                case 'ApproveSubmit':
                    $descp = mysqli_real_escape_string($con, $_POST['appr_msg'] ?? '');

                    // Anti-double submission check (3 mins)
                    $timeLimit = date("Y-m-d H:i:s", strtotime("-3 minutes"));
                    $checkHistory = mysqli_query($con, "SELECT id FROM $details_table WHERE $refidcol = '$AllpayreTblId' AND payreq_status = '$apstatus' AND stat_msg_by = '$sessionid' AND created_on >= '$timeLimit'");

                    if (mysqli_num_rows($checkHistory) > 0) {
                        throw new Exception('Duplicate approval within 3 minutes detected.');
                    }

                    $updateMain = mysqli_query($con, "UPDATE $main_table SET payreq_status='$nstatus', current_aprvl_stage='$custage' WHERE id='$AllpayreTblId'");
                    if (!$updateMain) throw new Exception("Main table update failed.");

                    // FIXED: Added missing comma before $grpcheck_id
                    $insertHistory = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`, `group_id`)  VALUES ('$pay_request_id', '$AllpayreTblId', '$descp', '$apprvstageno', '$remark', '$apstatus', '$sessionid', '$createdDateTime', '$user_ip', '$grpcheck_id')";

                    if (!mysqli_query($con, $insertHistory)) throw new Exception('History Insert Failed: ' . mysqli_error($con));

                    $last_HISiD = mysqli_insert_id($con);

                    if ($nstatus == '1') {
                        $notificationmsg = "Vendor Payment Request $reqNo Final Approved by: $Sessionname.";
                        saveNotice($con, $last_HISiD, 'Vendor Payment', $reqNo, "finance/payment/VendorPayreq/VwvendorPayrqst.php?id=$pay_request_id&pvr=noti", $reqAmount, $notificationmsg, $CrbyId, $sessionid, $createdDateTime);
                    } else {
                        $nextApprover = checkbutton($con, $menuid, $custage, $nstatus, $prjId, $sprjId, $InvCreatordeptid, $reqAmount, 'fin_payreq_aprvl_msg', 'allpayreqid', $AllpayreTblId, 'stat_msg_by', 'payreq_status', $CrbyId, 'reqaprvstg', $orgId, 'group_id', $grpcheck_id);
                        $approverarray = array_filter(array_map('trim', explode(',', $nextApprover)));
                        foreach ($approverarray as $approverValue) {
                            $notificationmsg = "Vendor Payment Request $reqNo Approved by $Sessionname. Pending your verification.";
                            saveNotice($con, $last_HISiD, 'Vendor Payment', $reqNo, "finance/payment/VendorPayreq/VwvendorPayrqst.php?id=$pay_request_id&pvr=noti", $reqAmount, $notificationmsg, $approverValue, $sessionid, $createdDateTime);
                        }
                    }

                    $module_dtls = "finance/payment/VendorPayreq/VwvendorPayrqst.php?id=$pay_request_id&pvr=noti";
                    storeAllActivity($con, $module, $sub_module, $module_dtls, 'Approved', $user_ip, $sessionid, $sub_sub_module, "Vendor Payment Request");
                    break;

                case 'CancelSubmit':
                    $presentStatus = 6;
                    $remark = "Rejected";
                    if (empty($_POST['cancel_rf'])) throw new Exception("Cancel Reason is required.");
                    $descp = mysqli_real_escape_string($con, $_POST['cancel_rf']);

                    mysqli_query($con, "UPDATE `$main_table` SET `payreq_status` = '$presentStatus' WHERE id = '$AllpayreTblId'");

                    // FIXED: Added missing comma before '1'
                    $insertHistory = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`, `group_id`) 
                                      VALUES ('$pay_request_id', '$AllpayreTblId', '$descp', '$stageNo', '$remark', '$presentStatus', '$sessionid', '$createdDateTime', '$user_ip', '1')";
                    mysqli_query($con, $insertHistory);

                    $last_HISiD = mysqli_insert_id($con);
                    saveNotice($con, $last_HISiD, 'Vendor Payment', $reqNo, "finance/payment/VendorPayreq/VwvendorPayrqst.php?id=$pay_request_id&pvr=noti", $reqAmount, "Request $reqNo Rejected by $Sessionname.", $CrbyId, $sessionid, $createdDateTime);

                    $module_dtls = "finance/payment/VendorPayreq/VwvendorPayrqst.php?id=$pay_request_id&pvr=noti";
                    storeAllActivity($con, $module, $sub_module, $module_dtls, 'Rejected', $user_ip, $sessionid, $sub_sub_module, "Vendor Payment Request");
                    break;

                case 'RecheckSubmit':
                    handleApprovalProcess($con, $module, $sub_module, $sub_sub_module, $reqAmount, $main_table, $pay_request_id, $AllpayreTblId, $stageNo, 3, "Rechecked", 'rechk_msg', $sessionid, $createdDateTime, $user_ip, $reqNo, $Sessionname, $CrbyId, 'Rechecked');
                    break;

                case 'HoldSubmit':
                    handleApprovalProcess($con, $module, $sub_module, $sub_sub_module, $reqAmount, $main_table, $pay_request_id, $AllpayreTblId, $stageNo, 4, "Holded", 'hold_msg', $sessionid, $createdDateTime, $user_ip, $reqNo, $Sessionname, $CrbyId, 'put on Hold');
                    break;

                case 'ReleaseSubmit':
                    handleApprovalProcess($con, $module, $sub_module, $sub_sub_module, $reqAmount, $main_table, $pay_request_id, $AllpayreTblId, $stageNo, 95, "Released", 'release_msg', $sessionid, $createdDateTime, $user_ip, $reqNo, $Sessionname, $CrbyId, 'Released');
                    break;
            }

            mysqli_commit($con);
            echo json_encode(['status' => 'success', 'message' => "Process $formType completed successfully."]);
        } catch (Exception $e) {
            mysqli_rollback($con);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid Request Type']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request Method']);
}
