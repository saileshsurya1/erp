<?php
header('Content-Type: application/json');

require_once('../../config.php');
require_once('../../auth.php');
include_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include_once("../../erp_reports/all_activity/function.php");
include('functions.php');

$response = [];
// For Insert Page
if ($_SESSION['ERP_SESS_ID'] == $_POST['created_by']) {

    $module         = "Master Data";
    $sub_module     = "Finance";
    $sub_sub_module = "Virtual Account Addition";
    $created_on     = date('Y-m-d H:i:s');

    if (!empty($_POST['action']) && $_POST['action'] == 'submit') {
        try {
            mysqli_begin_transaction($con);

            /* INPUT Varaibles Sanitisation */
            $created_by       = mysqli_real_escape_string($con, $_POST['created_by'] ?? '');
            $created_by_name  = mysqli_real_escape_string($con, $_POST['created_by_name'] ?? '');
            $subtype_id       = mysqli_real_escape_string($con, $_POST['subtype_id'] ?? '');

            $beneficiary      = mysqli_real_escape_string($con, $_POST['beneficiary'] ?? '');
            $beneficiary_name = mysqli_real_escape_string($con, $_POST['beneficiary_nm'] ?? '');

            $accunt_typ       = mysqli_real_escape_string($con, $_POST['accunt_typ'] ?? '');
            $accunt_name      = mysqli_real_escape_string($con, $_POST['accunt_name'] ?? '');
            $accunt_no        = mysqli_real_escape_string($con, $_POST['accunt_no'] ?? '');

            $bank_name        = mysqli_real_escape_string($con, $_POST['bnknm'] ?? '');
            $branch_name      = mysqli_real_escape_string($con, $_POST['branchnam'] ?? '');
            $ifsc             = mysqli_real_escape_string($con, $_POST['ifsc'] ?? '');

            $virtualAccount_no = mysqli_real_escape_string($con, $_POST['virtualAccount_no'] ?? '');
            $re_vrtualAcunt_no = mysqli_real_escape_string($con, $_POST['reenter_virtualAccount_no'] ?? '');
            $msg               = mysqli_real_escape_string($con, $_POST['msg'] ?? '');

            /* VALIDATION */
            $requiredFields = [
                'Created By'                    => $created_by,
                'Subtype'                       => $subtype_id,
                'Beneficiary'                   => $beneficiary,
                'Beneficiary Name'              => $beneficiary_name,
                'Account Type'                  => $accunt_typ,
                'Account Name'                  => $accunt_name,
                'Account Number'                => $accunt_no,
                'Bank Name'                     => $bank_name,
                'Branch Name'                   => $branch_name,
                'IFSC'                          => $ifsc,
                'Created Date'                  => $created_on,
                'Virtual Account Number'        => $virtualAccount_no,
                'Re-enter Virtual Account Number' => $re_vrtualAcunt_no,
                'Message'                       => $msg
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

            /* ORG, PRJ, SUBPRJ based on created_by */
            list($org_id, $prj_id, $subprj_id) = getPrjSubprj($con, $created_by);

            /* Validation || Account Number */
            if (empty($virtualAccount_no) || strlen($virtualAccount_no) < 9) {
                throw new Exception("Invalid Virtual Account Number");
            }

            if (preg_match('/\s/', $virtualAccount_no)) {
                throw new Exception("Spaces are not allowed in account number");
            }

            if ($virtualAccount_no != $re_vrtualAcunt_no) {
                throw new Exception("Virtual Account number and Re-enter Virtual account number do not match!");
            }

            /* ACCOUNT TYPE VALIDATION */
            if (!in_array($accunt_typ, ['1', '2'], true)) {
                throw new Exception("Invalid Account Type.");
            }

            /* ACCOUNT NAME + ACCOUNT NUMBER VALIDATION */
            if (!checkBankAccountExists($con, $accunt_name, $accunt_no)) {
                throw new Exception("Account Name and Account Number do not match.");
            }

            /* FILE VALIDATION */
            $allowedExt  = ['jpg', 'jpeg', 'png'];
            $allowedMime = ['image/jpeg', 'image/png'];

            if (!isset($_FILES['attmt']) || $_FILES['attmt']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("Attachment required");
            }

            $uploadPath = __DIR__ . '/images/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            /* PROCESS FILES */
            $attmt = processFile($_FILES['attmt'], 'attmt_', $uploadPath, $allowedExt, $allowedMime);

            /* DUPLICATE CHECK */
            $check = mysqli_query($con, "SELECT 1 FROM fin_beneficiary_virtual_accuntdtls WHERE account_no='$virtualAccount_no' AND accnm = '$accunt_name' AND apvl_status!='6'");
            if (mysqli_num_rows($check) > 0) {
                throw new Exception("Account already exists");
            }

            /* MAIN INSERT */
            $insert = mysqli_query($con, "INSERT INTO fin_beneficiary_virtual_accuntdtls (subtype, beneficiary_id, beneficiary_nm, acc_typ, accnm, acc_num, account_no, attmt, org_id, prj_id, subprj_id, created_by, creation_on, apvl_status, stage_no) VALUES ('$subtype_id','$beneficiary','$beneficiary_name','$accunt_typ','$accunt_name','$accunt_no','$virtualAccount_no','$attmt','$org_id', '$prj_id', '$subprj_id','$created_by','$created_on','0','0')");

            if (!$insert) {
                throw new Exception("Main Query Failed: " . mysqli_error($con));
            }

            $last_id = mysqli_insert_id($con);

            /* REQUEST NUMBER */
            $req_no = 'VA_' . $last_id;
            $update_reqNo = mysqli_query($con, "UPDATE fin_beneficiary_virtual_accuntdtls SET req_no='$req_no' WHERE id='$last_id'");

            if (!$update_reqNo) {
                throw new Exception("Failed to update request number: " . mysqli_error($con));
            }

            /* HISTORY */
            $ip = $_SERVER['REMOTE_ADDR'];

            $history_query = mysqli_query($con, "INSERT INTO fin_beneficiary_virtual_accunt_apvl (benficary_acunt_id, aprvl_stage, aprvl_id, msg, ip_address, remarks, act_status, hold_days,hold_end_date,group_id,updated_on)VALUES ('$last_id','0','$created_by','$msg','$ip','Request Raised','0','0','0000-00-00','1','$created_on')");

            if (!$history_query) {
                throw new Exception("Failed to insert history: " . mysqli_error($con));
            }

            /* Notification Variables And Function */
            $menuurl = "master_fin/virtual_account_addition/pending_virtual_account.php";
            $menuid  = getMenuById($con, $menuurl);
            $dept_id = getdeptid($con, $created_by);

            $employeeid  = getapprover($con, $menuid, 0, 0, $prj_id, $subprj_id, $dept_id, '', $created_by, 'fin_beneficiary_virtual_accunt_apvl', 'benficary_acunt_id', $last_id, 'act_status', 'aprvl_stage', 'aprvl_id', $org_id, 'group_id', '1');
            $notmsg      = "Virtual Account Request $req_no added by $created_by_name is pending for approval";
            saveNotice($con, $last_id, "Virtual Account", '0', $menuurl, '', $notmsg, $employeeid, $created_by, $created_on);

            /* Activity */
            $sub_sub_module2 = "Add Virtual Account";
            $sts_dtls        = "Raised"; // put action status details
            $module_dtls     = "master_fin/virtual_account_addition/view_virtual_account.php?id=" . $last_id;
            $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip, $created_by, $sub_sub_module, $sub_sub_module2);

            if (!$storeActivity) {
                throw new Exception("Failed To Raise Activity : " . mysqli_error($con));
            }

            /* COMMIT */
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

            /* INPUT Varaibles Sanitisation */
            $id               = $_POST['id'];
            $created_by       = mysqli_real_escape_string($con, $_POST['created_by'] ?? '');
            $created_by_name  = mysqli_real_escape_string($con, $_POST['created_by_name'] ?? '');

            $subtype_id       = mysqli_real_escape_string($con, $_POST['subtype_id'] ?? '');
            $beneficiary      = mysqli_real_escape_string($con, $_POST['beneficiary'] ?? '');
            $beneficiary_name = mysqli_real_escape_string($con, $_POST['beneficiary_nm'] ?? '');

            $accunt_typ       = mysqli_real_escape_string($con, $_POST['accunt_typ'] ?? '');
            $accunt_name      = mysqli_real_escape_string($con, $_POST['accunt_name'] ?? '');
            $accunt_no        = mysqli_real_escape_string($con, $_POST['accunt_no'] ?? '');

            $bank_name        = mysqli_real_escape_string($con, $_POST['bnknm'] ?? '');
            $branch_name      = mysqli_real_escape_string($con, $_POST['branchnam'] ?? '');
            $ifsc             = mysqli_real_escape_string($con, $_POST['ifsc'] ?? '');

            $virtualAccount_no = mysqli_real_escape_string($con, $_POST['virtualAccount_no'] ?? '');
            $re_vrtualAcunt_no = mysqli_real_escape_string($con, $_POST['reenter_virtualAccount_no'] ?? '');
            $msg               = mysqli_real_escape_string($con, $_POST['msg'] ?? '');

            /* VALIDATION */
            $requiredFields = [
                'ID'                            => $id,
                'Created By'                    => $created_by,
                'Subtype'                       => $subtype_id,
                'Beneficiary'                   => $beneficiary,
                'Beneficiary Name'              => $beneficiary_name,
                'Account Type'                  => $accunt_typ,
                'Account Name'                  => $accunt_name,
                'Account Number'                => $accunt_no,
                'Bank Name'                     => $bank_name,
                'Branch Name'                   => $branch_name,
                'IFSC'                          => $ifsc,
                'Virtual Account Number'        => $virtualAccount_no,
                'Re-enter Virtual Account Number' => $re_vrtualAcunt_no,
                'Message'                       => $msg
            ];

            $missingFields = [];

            foreach ($requiredFields as $fieldName => $value) {

                if (trim($value) === '') {
                    $missingFields[] = $fieldName;
                }
            }

            if (!empty($missingFields)) {

                throw new Exception(
                    "Missing fields: " . implode(', ', $missingFields)
                );
            }

            /* Validation || Account Number */
            if (empty($virtualAccount_no) || strlen($virtualAccount_no) < 9) {
                throw new Exception("Invalid Virtual Account Number");
            }

            if (preg_match('/\s/', $virtualAccount_no)) {
                throw new Exception("Spaces are not allowed in account number");
            }

            if ($virtualAccount_no != $re_vrtualAcunt_no) {
                throw new Exception("Virtual Account number and Re-enter Virtual account number do not match!");
            }

            /* ACCOUNT TYPE VALIDATION */
            if (!in_array($accunt_typ, ['1', '2'], true)) {
                throw new Exception("Invalid Account Type.");
            }

            /* ACCOUNT NAME + ACCOUNT NUMBER VALIDATION */
            if (!checkBankAccountExists($con, $accunt_name, $accunt_no)) {
                throw new Exception("Account Name and Account Number do not match.");
            }

            /* ORG, PRJ, SUBPRJ based on created_by */
            list($org_id, $prj_id, $subprj_id) = getPrjSubprj($con, $created_by);

            /* FILE HANDLING */
            $allowedExt  = ['jpg', 'jpeg', 'png'];
            $allowedMime = ['image/jpeg', 'image/png'];

            $old_attach      = mysqli_real_escape_string($con, $_POST['old_attach'] ?? '');            // old Attchment 
            $newFileUploaded = isset($_FILES['attmt']) && $_FILES['attmt']['error'] === UPLOAD_ERR_OK; // new Attchment

            if (!$newFileUploaded && empty($old_attach)) {
                throw new Exception("Attachment required");
            }

            $uploadPath = __DIR__ . '/images/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if ($newFileUploaded) {

                // Upload new attachment
                $attmt = processFile($_FILES['attmt'], 'attmt_', $uploadPath, $allowedExt, $allowedMime);

                // Remove old attachment after new file is uploaded
                if (!empty($old_attach)) {
                    $oldFilePath = $uploadPath . basename($old_attach);
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
            } else {
                $attmt = $old_attach;
            }

            /* STATUS CHECK */
            $check_status = mysqli_query($con, "SELECT apvl_status FROM fin_beneficiary_virtual_accuntdtls WHERE id='$id'");
            $fetch_status = mysqli_fetch_object($check_status);

            if (in_array($fetch_status->apvl_status, ['1', '2', '4', '6'])) {
                throw new Exception("Record cannot be updated");
            }

            /* DUPLICATE ACCOUNT CHECK */
            $check = mysqli_query($con, "SELECT 1 FROM fin_beneficiary_virtual_accuntdtls WHERE account_no='$virtualAccount_no' AND accnm = '$accunt_name' AND apvl_status!='6' AND id != '$id'");
            if (mysqli_num_rows($check) > 0) {
                throw new Exception("Account already exists");
            }

            /* MAIN UPDATE */
            $main_query = mysqli_query($con, "UPDATE fin_beneficiary_virtual_accuntdtls SET subtype='$subtype_id', beneficiary_id='$beneficiary', beneficiary_nm='$beneficiary_name', acc_typ='$accunt_typ', accnm='$accunt_name', acc_num='$accunt_no', account_no='$virtualAccount_no', attmt='$attmt', apvl_status='0', stage_no='0' WHERE id='$id'");

            if (!$main_query) {
                throw new Exception("Update Main Query Failed" . mysqli_error($con));
            }

            /* HISTORY UPDATE */
            $hist_status = mysqli_query($con, "UPDATE fin_beneficiary_virtual_accunt_apvl SET act_status='94' WHERE benficary_acunt_id='$id'");

            if (!$hist_status) {
                throw new Exception("Update History Status Query Failed" . mysqli_error($con));
            }

            $ip = $_SERVER['REMOTE_ADDR'];

            $history_query = mysqli_query($con, "INSERT INTO fin_beneficiary_virtual_accunt_apvl (benficary_acunt_id, aprvl_stage, aprvl_id, msg, ip_address, remarks, act_status, hold_days, hold_end_date, group_id, updated_on) VALUES ('$id','0','$created_by','$msg','$ip','Request Updated','0','0','0000-00-00','1','$created_on')");

            if (!$history_query) {
                throw new Exception("Update History Query Failed" . mysqli_error($con));
            }

            /* Notification Variables And Function */
            $menuurl = "master_fin/virtual_account_addition/pending_virtual_account.php";
            $menuid  = getMenuById($con, $menuurl);
            $dept_id = getdeptid($con, $created_by);

            $employeeid  = getapprover($con, $menuid, 0, 0, $prj_id, $subprj_id, $dept_id, '', $created_by,  'fin_beneficiary_virtual_accunt_apvl', 'benficary_acunt_id', $id, 'act_status', 'aprvl_stage', 'aprvl_id', $org_id, 'group_id', '1');
            $notmsg      = "Virtual Account Request VA_" . $id . " added by " . $created_by_name . " is pending for approval";
            saveNotice($con, $id, "Virtual Account", '0', $menuurl, '', $notmsg, $employeeid, $created_by, $created_on);

            /* Activity */
            $sub_sub_module2 = "Edit Virtual Account";
            $sts_dtls        = "Updated"; // put action status details
            $module_dtls     = "master_fin/virtual_account_addition/view_virtual_account.php?id=" . $id;
            $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip, $created_by, $sub_sub_module, $sub_sub_module2);

            if (!$storeActivity) {
                throw new Exception("Failed To Raise Activity : " . mysqli_error($con));
            }

            /* Commit */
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
