<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$createdDate = date('Y-m-d');
$createdDateTime = date('Y-m-d H:i:s');
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;
$sessionid = $_SESSION['ERP_SESS_ID'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];

$url = "finance/CreditLimit/ProjectCrL/projectCrList.php";
$menuid = getMenuById($con, $url);
$sessioniddeptid = getdeptid($con, $sessionid);

$response = ['status' => 'error', 'message' => 'Something went wrong'];


function sanitize_input($key)
{
    return isset($_POST[$key]) ? trim(htmlspecialchars($_POST[$key])) : '';
}
function sanitize_number($key)
{
    return isset($_POST[$key]) ? floatval($_POST[$key]) : 0;
}

function sanitize_int($key)
{
    return isset($_POST[$key]) ? intval($_POST[$key]) : 0;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'NewInvEntry') {

    try {
        $created_on = date('Y-m-d H:i:s');
        $random     = date("Ymdhis");
        $created_by = $_SESSION['ERP_SESS_ID'];
        $user_ip    = $_SERVER['REMOTE_ADDR'];

        // Always use your function
        $project_id      = sanitize_int('project_id');
        $Totprj_val      = sanitize_number('Totprj_val');
        $credit_prcntInp = sanitize_number('credit_prcntInp');
        $crLimitAmount   = sanitize_number('crLimitAmount');
        $mymsg           = sanitize_input('mymsg');
        $credit_type     = sanitize_input('credit_type');

        $stdate          = $_POST['stdate'];
        $endate          = $_POST['endate'];
        // Business rule validations
        if ($stdate > $endate) {
            throw new Exception("From Date cannot be greater than To Date.");
        }

        $Totprj_val        = trim($Totprj_val);
        $credit_prcntInp  = trim($credit_prcntInp);
        $crLimitAmount    = trim($crLimitAmount);

        /* 1. Required + numeric */
        foreach (
            [
                'Project Value' => $Totprj_val,
                'Credit %'      => $credit_prcntInp,
                'Credit Amount' => $crLimitAmount
            ] as $label => $value
        ) {
            if ($value === '' || !is_numeric($value)) {
                throw new Exception("$label must be a numeric value.");
            }
        }

        $Totprj_val      = (float)$Totprj_val;
        $credit_prcntInp = (float)$credit_prcntInp;
        $crLimitAmount   = (float)$crLimitAmount;

        if ($credit_type == '3') {
            if ($Totprj_val > 0) {
                if ($credit_prcntInp <= 0 || $credit_prcntInp > 100) {
                    throw new Exception("Project value is present. Please provide a credit percentage between 1 and 100.");
                }
                $crLimitAmount = ($Totprj_val * $credit_prcntInp) / 100;
            } else {
                if ($crLimitAmount <= 0) {
                    throw new Exception("Please enter a valid Credit Amount manually.");
                }
            }
        } else {
            if ($Totprj_val <= 0) {
                throw new Exception("Project value must be greater than 0 for this credit type.");
            }

            if ($credit_prcntInp <= 0 || $credit_prcntInp > 100) {
                throw new Exception("Credit percentage must be between 1 and 100.");
            }

            // Auto-calculate the amount based on percentage
            $calculatedAmount = ($Totprj_val * $credit_prcntInp) / 100;

            if ($calculatedAmount <= 0) {
                throw new Exception("Calculated credit amount must be greater than 0.");
            }

            if ($calculatedAmount > $Totprj_val) {
                throw new Exception("Credit amount cannot exceed the Project Value.");
            }

            $crLimitAmount = $calculatedAmount;
        }
        // Final assignment for your database insertion
        $finalCreditValue = $crLimitAmount;


        $project_value = 0;
        $squery = $con->query("SELECT SUM(project_value) AS totProjectValue  FROM `prj_valuation`  WHERE `project_id` = '$project_id' AND `approve_status` = '1'");
        if ($squery && $res = $squery->fetch_object()) {
            $project_value = (float)$res->totProjectValue;
        }

        if ($Totprj_val != $project_value) {
            throw new Exception("Submitted project value does not match with system records");
        }

        $sqlfetch = mysqli_query($con, "SELECT project_id, status  FROM project_cr_limit  WHERE project_id = '$project_id' AND status IN ('0','2','3','4') ");
        if (mysqli_num_rows($sqlfetch) > 0) {
            throw new Exception("Credit limit for this Project already exists in a pending stage.");
        }

        // Insert main record
        $qryvndr = mysqli_query($con, " INSERT INTO project_cr_limit (credit_type, req_no, project_id, Orginal_value, credit_prcnt, credit_amount, form_date, exp_date, status, stageNo, created_by, created_dt)  VALUES  ('$credit_type', '$random', '$project_id', '$Totprj_val', '$credit_prcntInp', '$crLimitAmount', '$stdate', '$endate', 0, 0, '$created_by', '$created_on')");
        if (!$qryvndr) {
            throw new Exception("Failed to insert into `project_cr_limit`.");
        }

        $last_id = mysqli_insert_id($con);

        // Insert history
        $squeryl = mysqli_query($con, " INSERT INTO project_cr_limit_history (ref_id, msg, remark, approve_by, approve_date, appv_ip)  VALUES  ('$last_id', '$mymsg', 'Raised', '$created_by', '$created_on', '$user_ip')");
        if (!$squeryl) {
            throw new Exception("Failed to insert into `project_cr_limit_history`.");
        }


        // Notification
        $status = 0;
        $stageNo = 0;
        $approver = checkbutton($con, $menuid, $stageNo, $status, $project_id, '', $sessioniddeptid, $crLimitAmount, 'project_cr_limit_history', 'ref_id', $last_id, 'approve_by', 'status', $sessionid, 'stageNo', '');

        $approverarray = array_filter(array_map('trim', explode(',', $approver)));
        foreach ($approverarray as $approverValue) {
            $notificationmsg = "Credit Limit for Project Created by " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for approval.";
            saveNotice($con, $cr_limit_id, 'Project Credit Limit', '', "finance/CreditLimit/ProjectCrL/ProjectCrLimitView.php?id=$last_id&prv=notif", $crLimitAmount, $notificationmsg, $approverValue, $sessionid, $updated_on);
        }

        // All Activity Details Santosh
        $module = "Finance";
        $sub_module = "Credit Limit";
        $sub_sub_module = "Project Credit Limit";
        $sub_sub_module2 = "Project Credit Limit Request";
        $sts_dtls = "Raised"; // put action status details
        $module_dtls = "finance/CreditLimit/ProjectCrL/ProjectCrLimitView.php?id=" . $last_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, $sub_sub_module2);
        // End Santosh

        echo json_encode(["status" => "success", "message" => "Credit limit created successfully."]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'UpdateInvEntry') {

    // ===== Input sanitization =====
    $cr_limit_id       = sanitize_int('cr_limit_id');
    $project_id        = sanitize_int('prjNm');
    $PrjTotValue       = sanitize_number('PrjTotValue');
    $credit_prcntInp   = sanitize_number('credit_prcntInp');
    $crLimitAmount     = sanitize_number('crLimitAmount');
    $userMessage       = sanitize_input('userMessage');
    $stdate            = sanitize_input('stdate');
    $endate            = sanitize_input('endate');
    $credit_type       = sanitize_input('credit_type');

    $errors = [];


    $PrjTotValue        = trim($PrjTotValue);
    $credit_prcntInp  = trim($credit_prcntInp);
    $crLimitAmount    = trim($crLimitAmount);

    /* 1. Required + numeric */
    foreach (
        [
            'Project Value' => $PrjTotValue,
            'Credit %'      => $credit_prcntInp,
            'Credit Amount' => $crLimitAmount
        ] as $label => $value
    ) {
        if ($value === '' || !is_numeric($value)) {
            throw new Exception("$label must be a numeric value.");
        }
    }

    /* --- Type Casting --- */
    $PrjTotValue      = (float)$PrjTotValue;
    $credit_prcntInp  = (float)$credit_prcntInp;
    $crLimitAmount    = (float)$crLimitAmount;
    $credit_type      = (int)$credit_type; // Ensure you are receiving this from POST

    if ($credit_type === 3) {
        if ($PrjTotValue > 0) {
            if ($credit_prcntInp <= 0 || $credit_prcntInp > 100) {
                throw new Exception("Project Value is present. Please provide a credit percentage (1-100%).");
            }
        } else {
            if ($crLimitAmount <= 0) {
                throw new Exception("No Project Value found. Please enter a valid Credit Amount manually.");
            }
        }
    } else {
        if ($PrjTotValue <= 0) {
            throw new Exception("Project Value must be greater than 0 for this credit type.");
        }

        if ($credit_prcntInp <= 0 || $credit_prcntInp > 100) {
            throw new Exception("Credit percentage must be between 1 and 100.");
        }

        $crLimitAmount = ($PrjTotValue * $credit_prcntInp) / 100;
        if ($crLimitAmount <= 0) {
            throw new Exception("Credit amount must be greater than 0.");
        }

        if ($crLimitAmount > ($PrjTotValue + 0.01)) { // Added small margin for float rounding
            throw new Exception("Credit amount cannot exceed the Project Value.");
        }
    }

    /* --- 3. System Record Verification --- */
    $project_value_system = 0;
    $squery = $con->query("SELECT SUM(project_value) AS totProjectValue FROM `prj_valuation` WHERE `project_id` = '$project_id' AND `approve_status` = '1'");

    if ($squery && $res = $squery->fetch_object()) {
        $project_value_system = (float)$res->totProjectValue;
    }

    // Only verify if project value is expected (PrjTotValue > 0)
    if ($PrjTotValue > 0 && abs($PrjTotValue - $project_value_system) > 0.01) {
        throw new Exception("The submitted Project Value ($PrjTotValue) does not match system records ($project_value_system).");
    }


    $requiredFields = [
        'cr_limit_id'     => 'Missing ID to update.',
        'project_id'      => 'Project ID is required.',
        // 'PrjTotValue'     => 'Project total value is required.',
        // 'credit_prcntInp' => 'Credit percentage is required.',
        'crLimitAmount'   => 'Credit amount is required.',
        'userMessage'     => 'Message is required.',
        'stdate'          => 'Start date is required.',
        'endate'          => 'End date is required.',
    ];

    foreach ($requiredFields as $field => $errorMsg) {
        if (empty($$field)) {
            $errors[$field] = $errorMsg;
        }
    }


    // ===== If any errors, stop here =====
    if (!empty($errors)) {
        echo json_encode(['status' => 'error', 'errors' => $errors]);
        exit;
    }

    // ===== Transaction Start =====
    $con->begin_transaction();
    try {
        $updated_by = $_SESSION['ERP_SESS_ID'] ?? 0;
        $updated_on = date('Y-m-d H:i:s');
        $user_ip    = $_SERVER['REMOTE_ADDR'];


        $project_value = 0;
        $squery = $con->query("SELECT SUM(project_value) AS totProjectValue  FROM `prj_valuation`  WHERE `project_id` = '$project_id' AND `approve_status` = '1'");
        if ($squery && $res = $squery->fetch_object()) {
            $project_value = (float)$res->totProjectValue;
        }

        if ($PrjTotValue != $project_value) {
            throw new Exception("Submitted project value does not match with system records");
        }

        // Update main record
        $updateSQL = "UPDATE `project_cr_limit`  SET `project_id` = '$project_id',  `Orginal_value`  = '$PrjTotValue',  `status` = 0,  `stageNo` = 0,  `credit_prcnt` = '$credit_prcntInp',  `credit_amount`  = '$crLimitAmount',  `form_date` = '$stdate',  `exp_date` = '$endate',  `created_by`  = '$updated_by',  `created_dt`= '$updated_on'  WHERE `id` = '$cr_limit_id'";
        if (!$con->query($updateSQL)) {
            throw new Exception("Main update failed: " . $con->error);
        }

        // Insert history record
        $remark = "Updated";
        $historySQL = "INSERT INTO `project_cr_limit_history` (`ref_id`, `msg`, `status`, `stage`, `remark`, `approve_by`, `approve_date`, `appv_ip`)  VALUES  ('$cr_limit_id', '$userMessage', '0', '0', '$remark', '$updated_by', '$updated_on', '$user_ip')";
        if (!$con->query($historySQL)) {
            throw new Exception("History insert failed: " . $con->error);
        }

        // ===== Approval Logic =====
        $status = 0;
        $stageNo = 0;
        $approver = checkbutton($con, $menuid, $stageNo, $status, $project_id, '', $sessioniddeptid, $crLimitAmount, 'project_cr_limit_history', 'ref_id', $cr_limit_id, 'approve_by', 'status', $sessionid, 'stageNo', '');

        $approverarray = array_filter(array_map('trim', explode(',', $approver)));
        foreach ($approverarray as $approverValue) {
            $notificationmsg = "Credit Limit for Project updated by " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for approval.";
            saveNotice($con, $cr_limit_id, 'Project Credit Limit', '', "finance/CreditLimit/ProjectCrL/ProjectCrLimitView.php?id=$cr_limit_id&prv=notif", $crLimitAmount, $notificationmsg, $approverValue, $sessionid, $updated_on);
        }

        // All Activity Details Santosh
        $module = "Finance";
        $sub_module = "Credit Limit";
        $sub_sub_module = "Project Credit Limit";
        $sub_sub_module2 = "Project Credit Limit Request Edit";
        $sts_dtls = "Updated"; // put action status details
        $module_dtls = "finance/CreditLimit/ProjectCrL/ProjectCrLimitView.php?id=" . $cr_limit_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, $sub_sub_module2);
        // End Santosh

        // ===== Commit =====
        $con->commit();
        echo json_encode(['status' => 'success', 'message' => 'Request updated successfully']);
    } catch (Exception $e) {
        $con->rollback();
        echo json_encode(['status' => 'error', 'message' => 'Transaction failed: ' . $e->getMessage()]);
    }
}
