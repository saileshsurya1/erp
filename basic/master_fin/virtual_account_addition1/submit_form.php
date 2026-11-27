<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once('../../config.php');
require_once('../../auth.php');
include_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include_once("../../erp_reports/all_activity/function.php");
include('functions.php');
include('Master_Prefix/VirtualAccountPrefix.php');

$response = [];
// For Insert Page
if ($_SESSION['ERP_SESS_ID'] == $_POST['created_by']) {
    $module         = "Master Data";
    $sub_module     = "Finance";
    $sub_sub_module = "Virtual Account Addition";
    if (!empty($_POST['action']) && $_POST['action'] == 'submit') {
        try {
            mysqli_begin_transaction($con);

            // =========================
            // 1. INPUT Varaibles Sanitisation
            // =========================
            $created_by        = mysqli_real_escape_string($con, $_POST['created_by'] ?? '');
            $created_by_name   = mysqli_real_escape_string($con, $_POST['created_by_name'] ?? '');
            $subtype_id        = mysqli_real_escape_string($con, $_POST['subtype_id'] ?? '');

            $beneficiary       = mysqli_real_escape_string($con, $_POST['beneficiary'] ?? '');
            $beneficiary_name  = mysqli_real_escape_string($con, $_POST['beneficiary_nm'] ?? '');
            $created_on        = date('Y-m-d H:i:s');
            $bank_name         = mysqli_real_escape_string($con, $_POST['bank_name'] ?? '');

            $accuntNo_id       = mysqli_real_escape_string($con, $_POST['accunt_no'] ?? '');
            $accunt_num        = mysqli_real_escape_string($con, $_POST['accunt_num'] ?? '');
            $finAccunt_num     = mysqli_real_escape_string($con, $_POST['finAccunt_num'] ?? '');

            $virtualAccount_no = mysqli_real_escape_string($con, $_POST['virtualAccount_no'] ?? '');
            $re_vrtualAcunt_no = mysqli_real_escape_string($con, $_POST['reenter_virtualAccount_no'] ?? '');
            $msg               = mysqli_real_escape_string($con, $_POST['msg'] ?? '');
            $prefix            = mysqli_real_escape_string($con, $_POST['prefix'] ?? '');

            // =========================
            // 2. VALIDATION
            // =========================
            $requiredFields = [
                'Created '                        => $created_by,
                'Subtype'                         => $subtype_id,
                'Beneficiary'                     => $beneficiary,
                'Beneficiary Name'                => $beneficiary_name,
                'Created Date'                    => $created_on,
                'Bank Name'                       => $bank_name,
                'Account Number'                  => $accuntNo_id,
                'Virtual Account Number'          => $virtualAccount_no,
                'Re-enter Virtual Account Number' => $re_vrtualAcunt_no,
                'Message'                         => $msg,
                'Prefix'                         => $prefix
            ];

            $missingFields = [];

            foreach ($requiredFields as $fieldName => $value) {
                if (empty($value)) {
                    $missingFields[] = $fieldName;
                }
            }

            if (!empty($missingFields)) {
                throw new Exception("Missing fields: " . implode(', ', $missingFields));
            }

            // =======================================
            // 3. ORG, PRJ, SUBPRJ based on created_by
            // =======================================
            list($org_id, $prj_id, $subprj_id) = getPrjSubprj($con, $created_by);

            // ===============================
            // 4. Validation || Account Number
            // ===============================
            if (empty($virtualAccount_no) || strlen($virtualAccount_no) < 9) {
                throw new Exception("Invalid Virtual Account Number");
            }

            if (preg_match('/\s/', $virtualAccount_no)) {
                throw new Exception("Spaces are not allowed in account number");
            }

            if ($virtualAccount_no != $re_vrtualAcunt_no) {
                throw new Exception("Virtual Account number and Re-enter Virtual account number do not match!");
            }

            if ($accunt_num != $finAccunt_num) {
                throw new Exception("Account Number & Financial Account Number should be same!");
            }

            if (strpos($virtualAccount_no, $prefix) !== 0) {
                throw new Exception("Virtual Account Number must start with prefix: " . $prefix);
            }

            // =========================
            // FILE VALIDATION
            // =========================
            $allowedExt  = ['jpg', 'jpeg', 'png'];
            $allowedMime = ['image/jpeg', 'image/png'];

            if (!isset($_FILES['attmt']) || $_FILES['attmt']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("Attachment required");
            }

            $uploadPath = __DIR__ . '/images/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // =========================
            // 5. PROCESS FILES
            // =========================
            $attmt = processFile($_FILES['attmt'], 'attmt_', $uploadPath, $allowedExt, $allowedMime);

            // =========================
            // 6. DUPLICATE CHECK
            // =========================
            $check = mysqli_query($con, "SELECT 1 FROM fin_beneficiary_virtual_accuntdtls WHERE account_no='$virtualAccount_no' AND accuntNo_id = '$accuntNo_id' AND apvl_status!='6'");
            if (mysqli_num_rows($check) > 0) {
                throw new Exception("Account already exists");
            }

            // =========================
            // 7. INSERT
            // =========================
            $insert = mysqli_query($con, "INSERT INTO fin_beneficiary_virtual_accuntdtls (subtype, beneficiary_id, beneficiary_nm, accuntNo_id,account_no, banknm, attmt, org_id, prj_id, subprj_id, created_by, creation_on, apvl_status, stage_no) VALUES ('$subtype_id','$beneficiary','$beneficiary_name','$accuntNo_id','$virtualAccount_no','$bank_name','$attmt','$org_id', '$prj_id', '$subprj_id','$created_by','$created_on','0','0')");

            if (!$insert) {
                throw new Exception("Main Query Failed: " . mysqli_error($con));
            }

            $last_id = mysqli_insert_id($con);

            // =========================
            // 8. REQUEST NUMBER
            // =========================
            $req_no = 'VA_' . $last_id;
            $update_reqNo = mysqli_query($con, "UPDATE fin_beneficiary_virtual_accuntdtls SET req_no='$req_no' WHERE id='$last_id'");

            if (!$update_reqNo) {
                throw new Exception("Failed to update request number: " . mysqli_error($con));
            }

            // =========================
            // 9. HISTORY 
            // =========================
            $ip = $_SERVER['REMOTE_ADDR'];

            $history_query = mysqli_query($con, "INSERT INTO fin_beneficiary_virtual_accunt_apvl (benficary_acunt_id, aprvl_stage, aprvl_id, msg, ip_address, remarks, act_status, hold_days,hold_end_date,group_id,updated_on)VALUES ('$last_id','0','$created_by','$msg','$ip','Request Raised','0','0','0000-00-00','1','$created_on')");

            if (!$history_query) {
                throw new Exception("Failed to insert history: " . mysqli_error($con));
            }

            // =========================
            // 10. Notification Variables And Function
            // =========================
            $menuurl = "master_fin/virtual_account_addition/pending_virtual_account.php";
            $menuid  = getMenuById($con, $menuurl);
            $dept_id = getdeptid($con, $created_by);

            $employeeid  = getapprover($con, $menuid, 0, 0, $prj_id, $subprj_id, $dept_id, '', $created_by);
            $notmsg      = "Virtual Account Request $req_no added by $created_by_name is pending for approval";
            saveNotice($con, $last_id, "Virtual Account", '0', $menuurl, '', $notmsg, $employeeid, $created_by, $created_on);

            // =========================
            // 11. Activity
            // =========================
            $sub_sub_module2 = "Add Virtual Account";
            $sts_dtls        = "Raised"; // put action status details
            $module_dtls     = "master_fin/virtual_account_addition/view_virtual_account.php?id=" . $last_id;
            $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip, $created_by, $sub_sub_module, $sub_sub_module2);

            if (!$storeActivity) {
                throw new Exception("Failed To Raise Activity : " . mysqli_error($con));
            }

            // =========================
            // 12. COMMIT
            // =========================
            mysqli_commit($con);
            $response = ["status" => "success", "req_no" => $req_no];
        } catch (Exception $e) {
            mysqli_rollback($con);
            $response = ["status" => "error", "message" => $e->getMessage()];
        }
    } // For Update Page
    else if (!empty($_POST['action']) && $_POST['action'] == 'update') {
        try {
            mysqli_begin_transaction($con);

            // =========================
            // 1. INPUT Varaibles Sanitisation
            // =========================
            $id                = $_POST['id'];
            $created_by        = mysqli_real_escape_string($con, $_POST['created_by'] ?? '');
            $created_by_name   = mysqli_real_escape_string($con, $_POST['created_by_name'] ?? '');
            $subtype_id        = mysqli_real_escape_string($con, $_POST['subtype_id'] ?? '');
            $beneficiary       = mysqli_real_escape_string($con, $_POST['beneficiary'] ?? '');
            $beneficiary_name  = mysqli_real_escape_string($con, $_POST['beneficiary_nm'] ?? '');
            $created_on        = date('Y-m-d H:i:s');
            $bank_name         = mysqli_real_escape_string($con, $_POST['bank_name'] ?? '');
            $accuntNo_id       = mysqli_real_escape_string($con, $_POST['accunt_no'] ?? '');
            $virtualAccount_no = mysqli_real_escape_string($con, $_POST['virtualAccount_no'] ?? '');
            $re_vrtualAcunt_no = mysqli_real_escape_string($con, $_POST['reenter_virtualAccount_no'] ?? '');
            $msg               = mysqli_real_escape_string($con, $_POST['msg'] ?? '');

            // =========================
            // 2. VALIDATION
            // =========================
            $requiredFields = [
                'Created '                        => $created_by,
                'Subtype'                         => $subtype_id,
                'Beneficiary'                     => $beneficiary,
                'Beneficiary Name'                => $beneficiary_name,
                'Created Date'                    => $created_on,
                'Bank Name'                       => $bank_name,
                'Account Number'                  => $accuntNo_id,
                'Virtual Account Number'          => $virtualAccount_no,
                'Re-enter Virtual Account Number' => $re_vrtualAcunt_no,
                'Message'                         => $msg
            ];

            $missingFields = [];

            foreach ($requiredFields as $fieldName => $value) {
                if (empty($value)) {
                    $missingFields[] = $fieldName;
                }
            }

            if (!empty($missingFields)) {
                throw new Exception("Missing fields: " . implode(', ', $missingFields));
            }

            // =======================================
            // 3. ORG, PRJ, SUBPRJ based on created_by
            // =======================================
            list($org_id, $prj_id, $subprj_id) = getPrjSubprj($con, $created_by);

            // ===============================
            // 4. Validation || Account Number
            // ===============================
            if (empty($virtualAccount_no) || strlen($virtualAccount_no) < 9) {
                throw new Exception("Invalid Virtual Account Number");
            }

            if (preg_match('/\s/', $virtualAccount_no)) {
                throw new Exception("Spaces are not allowed in account number");
            }

            if ($virtualAccount_no != $re_vrtualAcunt_no) {
                throw new Exception("Virtual Account number and Re-enter Virtual account number do not match!");
            }

            // =========================
            // 5. FILE HANDLING
            // =========================
            $allowedExt  = ['jpg', 'jpeg', 'png'];
            $allowedMime = ['image/jpeg', 'image/png'];

            $uploadPath = __DIR__ . '/images/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if ((!isset($_FILES['attmt']) || $_FILES['attmt']['error'] !== UPLOAD_ERR_OK) && empty($_POST['old_attach'])) {
                throw new Exception("Attachment is required");
            }

            $attmt = !empty($_POST['old_attach'])
                ? $_POST['old_attach']
                : processFile($_FILES['attmt'], 'attmt_', $uploadPath, $allowedExt, $allowedMime);

            // =========================
            // 6. STATUS CHECK
            // =========================
            $check_status = mysqli_query($con, "SELECT apvl_status FROM fin_beneficiary_virtual_accuntdtls WHERE id='$id'");
            $fetch_status = mysqli_fetch_object($check_status);

            if (in_array($fetch_status->apvl_status, ['1', '2', '4', '6'])) {
                throw new Exception("Record cannot be updated");
            }

            // =========================
            // 7. DUPLICATE ACCOUNT CHECK
            // =========================
            $check = mysqli_query($con, "SELECT 1 FROM fin_beneficiary_virtual_accuntdtls WHERE account_no='$virtualAccount_no' AND accuntNo_id = '$accuntNo_id' AND apvl_status!='6' AND id != '$id'");
            if (mysqli_num_rows($check) > 0) {
                throw new Exception("Account already exists");
            }

            // =========================
            // 8. MAIN UPDATE
            // =========================
            $main_query = mysqli_query($con, "UPDATE fin_beneficiary_virtual_accuntdtls SET subtype='$subtype_id', beneficiary_id='$beneficiary', beneficiary_nm='$beneficiary_name', accuntNo_id='$accuntNo_id', account_no='$virtualAccount_no', banknm='$bank_name', attmt='$attmt',apvl_status='0', stage_no='0' WHERE id='$id'");

            if (!$main_query) {
                throw new Exception("Update Main Query Failed" . mysqli_error($con));
            }

            // =========================
            // 9. HISTORY UPDATE
            // =========================
            $hist_status = mysqli_query($con, "UPDATE fin_beneficiary_virtual_accunt_apvl SET act_status='94' WHERE benficary_acunt_id='$id'");

            if (!$hist_status) {
                throw new Exception("Update History Status Query Failed" . mysqli_error($con));
            }

            $ip = $_SERVER['REMOTE_ADDR'];

            $history_query = mysqli_query($con, "INSERT INTO fin_beneficiary_virtual_accunt_apvl (benficary_acunt_id, aprvl_stage, aprvl_id, msg, ip_address, remarks, act_status, hold_days, hold_end_date, group_id, updated_on) VALUES ('$id','0','$created_by','$msg','$ip','Request Updated','0','0','0000-00-00','1','$created_on')");

            if (!$history_query) {
                throw new Exception("Update History Query Failed" . mysqli_error($con));
            }

            // =========================
            // 10. Notification Variables And Function
            // =========================
            $menuurl = "master_fin/virtual_account_addition/pending_virtual_account.php";
            $menuid  = getMenuById($con, $menuurl);
            $dept_id = getdeptid($con, $created_by);

            $employeeid  = getapprover($con, $menuid, 0, 0, $prj_id, $subprj_id, $dept_id, '', $created_by);
            $notmsg      = "Virtual Account Request VA_" . $id . " added by " . $created_by_name . " is pending for approval";
            saveNotice($con, $id, "Virtual Account", '0', $menuurl, '', $notmsg, $employeeid, $created_by, $created_on);

            // =========================
            // 11. Activity
            // =========================
            $sub_sub_module2 = "Edit Virtual Account";
            $sts_dtls        = "Updated"; // put action status details
            $module_dtls     = "master_fin/virtual_account_addition/view_virtual_account.php?id=" . $id;
            $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip, $created_by, $sub_sub_module, $sub_sub_module2);

            if (!$storeActivity) {
                throw new Exception("Failed To Raise Activity : " . mysqli_error($con));
            }

            // =========================
            // 12. Commit
            // =========================
            mysqli_commit($con);

            $response = ["status" => "update", "req_no" => "VA_$id"];
        } catch (Exception $e) {
            mysqli_rollback($con);

            $response = [
                "status" => "error",
                "message" => "Failed To Update Request",
                "error" => $e->getMessage()
            ];
        }
    } // For Prefix Create
    else if (!empty($_POST['action']) && $_POST['action'] == 'prefix_submit') {
        try {
            $prefixObj = new VirtualAccountPrefix($con);

            $response = $prefixObj->createPrefix($_POST);

            echo json_encode(
                $response
            );
            exit;
        } catch (Exception $e) {

            echo json_encode([
                "status" => "error",
                "message" => $e->getMessage()
            ]);
            exit;
        }
    } else {
        $response = [
            "status" => "error",
            "message" => "Invalid input data",
        ];
    }
} else {
    $response = [
        "status"  => "error",
        "message" => "Invalid action"
    ];
}
echo json_encode($response);
