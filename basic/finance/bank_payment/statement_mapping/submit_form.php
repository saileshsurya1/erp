<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include_once("../../../erp_reports/all_activity/function.php");
include('functions.php');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
$response = [];
// For Insert Page
if ($_SESSION['ERP_SESS_ID'] == $_POST['created_by']) {
    $module         = "Finance";
    $sub_module     = "Collection Statement";

    $ip_address = getUserIpAddr();

    if (!empty($_POST['action']) && $_POST['action'] == 'submit') {


        // print_r($_POST); die();
        try {
            mysqli_begin_transaction($con);
            // =========================
            //   INPUT Varaibles Sanitisation
            // =========================
            $map_id          = mysqli_real_escape_string($con, $_POST['map_id'] ?? '');
            $created_by      = mysqli_real_escape_string($con, $_POST['created_by'] ?? '');
            $created_by_name = mysqli_real_escape_string($con, $_POST['created_by_name'] ?? '');
            $subtype         = mysqli_real_escape_string($con, $_POST['subtype'] ?? '');

            $beneficiary_id  = mysqli_real_escape_string($con, $_POST['beneficiary_id'] ?? '');
            // $account_num     = mysqli_real_escape_string($con, $_POST['account_num'] ?? '');
            $account_num     = mysqli_real_escape_string($con, $_POST['bf_accunt_num'] ?? '');
            $demat_acuntNo     = mysqli_real_escape_string($con, $_POST['demat_acuntNo_hid'] ?? '');
            $txn_id          = mysqli_real_escape_string($con, $_POST['txn_id'] ?? '');

            $txn_date        = mysqli_real_escape_string($con, date('Y-m-d H:i:s', strtotime($_POST['txn_date'])) ?? '');
            $pstd_date       = mysqli_real_escape_string($con, date('Y-m-d H:i:s', strtotime($_POST['pstd_date'])) ?? '');
            $txn_type        = mysqli_real_escape_string($con, $_POST['txn_type'] ?? '');

            $cheque_no       = mysqli_real_escape_string($con, $_POST['cheque_no'] ?? 'N/A');
            $credit_amt      = mysqli_real_escape_string($con, $_POST['credit_amt'] ?? '');
            $debit_amt       = mysqli_real_escape_string($con, $_POST['debit_amt'] ?? '');

            $txn_balance     = mysqli_real_escape_string($con, $_POST['txn_balance'] ?? '');
            $txn_desc        = mysqli_real_escape_string($con, $_POST['txn_desc'] ?? '');
            $msg = mysqli_real_escape_string($con, $_POST['msg'] ?? '');

            $org_id = mysqli_real_escape_string($con, $_POST['org_id'] ?? '');
            $prj_id = mysqli_real_escape_string($con, $_POST['prj_id'] ?? '');
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id'] ?? '');
            $txn_amt = mysqli_real_escape_string($con, $_POST['txn_amt'] ?? ''); 


// print_r($_POST); die();
            if ($cheque_no === '') {
                $cheque_no = 'N/A';
            }
            // =========================
            //      VALIDATION
            // =========================
            $requiredFields = [
                'Map Id'           => $map_id,
                'Created By'       => $created_by,
                'Subtype'          => $subtype,
                'Beneficiary ID'   => $beneficiary_id,
                'Account Number'   => $account_num,
                'Transaction ID'   => $txn_id,
                'Transaction Date' => $txn_date,
                'Payment Date'     => $pstd_date,
                'Transaction Type' => $txn_type,
                'Message'          => $msg
            ];

            // print_r($requiredFields); die();

            $missingFields = [];

            foreach ($requiredFields as $fieldName => $value) {
                if (empty($value)) {
                    $missingFields[] = $fieldName;
                }
            }

            if (!empty($missingFields)) {
                throw new Exception("Missing fields: " . implode(', ', $missingFields));
            }

            // =================== Duplicate Map Id Check ===================
            $duplicateData = checkDuplicateCollectionStatement($con, $map_id);
            if ($duplicateData) {
                throw new Exception("This bank statement is already mapped. " . "Request Number: " . $duplicateData['req_no']);
            }

            $chkAccunt = checkAccountNum($con, $subtype, $account_num);
            if (empty($chkAccunt)) {
                throw new Exception("Invalid Account Number");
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
            //      PROCESS FILES
            // =========================
            $attmt = processFile($_FILES['attmt'], 'attmt_', $uploadPath, $allowedExt, $allowedMime);

            // =========================
            //   UPDATE BANK STATEMENT  
            // =========================
            $update_isMap = mysqli_query($con, "UPDATE bank_account_statement SET is_map='1' WHERE id='$map_id'");
            if (!$update_isMap) {
                throw new Exception("Failed to update request number: " . mysqli_error($con));
            }

            // =========================
            //           INSERT
            // =========================
            //$insert = mysqli_query($con, "INSERT INTO fin_coll_stmt_map (bnk_stmt_id, sub_type, beneficiary_id, account_num, txn_id, txn_date, pstd_date, txn_type, cheque_no, credit_amt, debit_amt, txn_balance, txn_desc, msg, attmt, type, org_id, prj_id, subprj_id, created_by, apv_status, stage, status) VALUES ('$map_id','$subtype','$beneficiary_id','$account_num','$txn_id','$txn_date','$pstd_date','$txn_type','$cheque_no', '$credit_amt', '$debit_amt','$txn_balance','$txn_desc','$msg','$attmt','1','$org_id','$prj_id','$subprj_id','$created_by','0','0','1')");
            // $insert = mysqli_query($con, "INSERT INTO fin_coll_stmt_map (bnk_stmt_id, sub_type, beneficiary_id, account_num, txn_id, txn_date, pstd_date, txn_type, cheque_no, txn_amt, txn_balance, txn_desc, msg, attmt, type, org_id, prj_id, subprj_id, created_by, apv_status, stage, status) VALUES ('$map_id','$subtype','$beneficiary_id','61500500000028','$txn_id','$txn_date','$pstd_date','$txn_type','$cheque_no', '$txn_amt','$txn_balance','$txn_desc','$msg','$attmt','1','$org_id','$prj_id','$subprj_id','$created_by','0','0','1')");

            $insert = mysqli_query($con, "INSERT INTO fin_coll_stmt_map (bnk_stmt_id, sub_type, beneficiary_id, account_num, bf_account_num, txn_id, txn_date, pstd_date, txn_type, cheque_no, txn_amt, txn_balance, txn_desc, msg, attmt, type, org_id, prj_id, subprj_id, created_by, apv_status, stage, status) VALUES ('$map_id','$subtype','$beneficiary_id','$demat_acuntNo','$account_num','$txn_id','$txn_date','$pstd_date','$txn_type','$cheque_no', '$credit_amt','$txn_balance','$txn_desc','$msg','$attmt','1','$org_id','$prj_id','$subprj_id','$created_by','0','0','1')");
             // ALTER TABLE fin_coll_stmt_map ADD COLUMN bf_account_num VARCHAR(255) AFTER account_num;

            if (!$insert) {
                throw new Exception("Main Query Failed: " . mysqli_error($con));
            }

            $last_id = mysqli_insert_id($con);

            // =========================
            //      REQUEST NUMBER
            // =========================
            $req_no = 'CS_' . $last_id;
            $update_reqNo = mysqli_query($con, "UPDATE fin_coll_stmt_map SET req_no='$req_no' WHERE id='$last_id'");

            if (!$update_reqNo) {
                throw new Exception("Failed to update request number: " . mysqli_error($con));
            }

            $created_on = date('Y-m-d H:i:s');

            // =========================
            //       HISTORY 
            // =========================
            $history_query = mysqli_query($con, "INSERT INTO `fin_coll_stmt_map_hstry`(`parent_id`,`msg`,`sts_remark`,`approve_by`,`hstry_status`,`hstry_stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`,`group_id`) VALUES ('$last_id','$msg','Request Raised','$created_by','0','0','0','0000-00-00','$created_on', '$ip_address','1')");

            if (!$history_query) {
                throw new Exception("Failed to insert history: " . mysqli_error($con));
            }

            // =========================
            //  Notification Variables And Function
            // =========================
            $menuid  = getMenuById($con, "finance/bank_payment/statement_mapping/pending_statement.php");
            $dept_id = getdeptid($con, $created_by);

            $employeeid  = getapprover($con, $menuid, 0, 0, $prj_id, $subprj_id, $dept_id, '', $created_by);
            $notmsg      = "Collection statement $req_no added by $created_by_name is pending for approval";
            saveNotice($con, $last_id, "Collection statement", '0', $menuurl, '', $notmsg, $employeeid, $created_by, $created_on);

            // =========================
            //       Activity
            // =========================
            $sub_sub_module  = "Statement";
            $sub_sub_module2 = "Bank Statement Mapping";
            $sts_dtls        = "Raised"; // put action status details
            $module_dtls     = "finance/bank_payment/statement_mapping/view_collection_statement.php?id=" . $last_id;
            $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);

            if (!$storeActivity) {
                throw new Exception("Failed To Raise Activity : " . mysqli_error($con));
            }

            // =========================
            //       COMMIT
            // =========================
            mysqli_commit($con);
            $response = ["status" => "success", "req_no" => $req_no];
        } catch (Exception $e) {
            mysqli_rollback($con);
            $response = ["status" => "error", "message" => $e->getMessage()];
            error_log("Error in submit_form.php: " . $e->getMessage());
        }
    } // For Update Page
    else if (!empty($_POST['action']) && $_POST['action'] == 'update') {
        try {
            mysqli_begin_transaction($con);
            // =========================
            //   INPUT Varaibles Sanitisation
            // =========================
            $id              = mysqli_real_escape_string($con, $_POST['id'] ?? '');
            $map_id          = mysqli_real_escape_string($con, $_POST['map_id'] ?? '');
            $created_by      = mysqli_real_escape_string($con, $_POST['created_by'] ?? '');
            $created_by_name = mysqli_real_escape_string($con, $_POST['created_by_name'] ?? '');
            $subtype         = mysqli_real_escape_string($con, $_POST['subtype'] ?? '');

            $beneficiary_id  = mysqli_real_escape_string($con, $_POST['beneficiary_id'] ?? '');
            $account_num     = mysqli_real_escape_string($con, $_POST['bf_accunt_num'] ?? '');
            $txn_id          = mysqli_real_escape_string($con, $_POST['txn_id'] ?? '');

            $txn_date        = mysqli_real_escape_string($con, date('Y-m-d H:i:s', strtotime($_POST['txn_date'])) ?? '');
            $pstd_date       = mysqli_real_escape_string($con, date('Y-m-d H:i:s', strtotime($_POST['pstd_date'])) ?? '');
            $txn_type        = mysqli_real_escape_string($con, $_POST['txn_type'] ?? '');

            $cheque_no       = mysqli_real_escape_string($con, $_POST['cheque_no'] ?? 'N/A');
            $credit_amt      = mysqli_real_escape_string($con, $_POST['credit_amt'] ?? '');
            $debit_amt       = mysqli_real_escape_string($con, $_POST['debit_amt'] ?? '');

            $txn_balance     = mysqli_real_escape_string($con, $_POST['txn_balance'] ?? '');
            $txn_desc        = mysqli_real_escape_string($con, $_POST['txn_desc'] ?? '');
            $msg             = mysqli_real_escape_string($con, $_POST['msg'] ?? '');

            $org_id          = mysqli_real_escape_string($con, $_POST['org_id'] ?? '');
            $prj_id          = mysqli_real_escape_string($con, $_POST['prj_id'] ?? '');
            $subprj_id       = mysqli_real_escape_string($con, $_POST['subprj_id'] ?? '');

            if ($cheque_no === '') {
                $cheque_no = 'N/A';
            }

            // =========================
            //      VALIDATION
            // =========================
            $requiredFields = [
                'Map Id'           => $map_id,
                'Created By'       => $created_by,
                'Subtype'          => $subtype,
                'Beneficiary ID'   => $beneficiary_id,
                'Account Number'   => $account_num,
                'Transaction ID'   => $txn_id,
                'Transaction Date' => $txn_date,
                'Payment Date'     => $pstd_date,
                'Transaction Type' => $txn_type,
                'Message'          => $msg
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

            // =================== Duplicate Map Id Check ===================
            $duplicateData = checkDuplicateCollectionStatement($con, $map_id, $id);
            if ($duplicateData) {
                throw new Exception("This bank statement is already mapped. " . "Request Number: " . $duplicateData['req_no']);
            }

            // $chkAccunt = checkAccountNum($con, $subtype, $account_num);
            // if (empty($chkAccunt)) {
            //     throw new Exception("Invalid Account Number");
            // }

            // =========================
            // FILE VALIDATION
            // =========================
            $allowedExt  = ['jpg', 'jpeg', 'png'];
            $allowedMime = ['image/jpeg', 'image/png'];
            // echo $_POST['old_attach'];exit;
            if ((!isset($_FILES['attmt']) || $_FILES['attmt']['error'] !== UPLOAD_ERR_OK) && empty($_POST['old_attach'])) {
                throw new Exception("Attachment required");
            }

            $uploadPath = __DIR__ . '/images/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // =========================
            // 4. PROCESS FILES
            // =========================
            $attmt = !empty($_POST['old_attach'])
                ? mysqli_real_escape_string($con, $_POST['old_attach'])
                : processFile($_FILES['attmt'], 'attmt_', $uploadPath, $allowedExt, $allowedMime);

            // =========================
            // 8. MAIN UPDATE
            // =========================
            $main_query = mysqli_query($con, "UPDATE fin_coll_stmt_map SET acct_number_id = '$account_num_id', sub_type='$subtype', beneficiary_nm='$erp_bene_nm',amount = '$amount', type='$change_type', trans_type='$original_trnstype', attmt='$attmt',apv_status='0', stage='0' WHERE id='$id'");

            if (!$main_query) {
                throw new Exception("Update Main Query Failed " . mysqli_error($con));
            }

            // =========================
            // 9. HISTORY UPDATE & INSERT
            // =========================
            $hist_status = mysqli_query($con, "UPDATE fin_coll_stmt_map_hstry SET hstry_status='94' WHERE parent_id='$id'");

            if (!$hist_status) {
                throw new Exception("Update History Status Query Failed " . mysqli_error($con));
            }

            $history_query = mysqli_query($con, "INSERT INTO `fin_coll_stmt_map_hstry`(`parent_id`,`stmt_benenm`,`stmt_accunt_num`,`msg`,`sts_remark`,`approve_by`,`hstry_status`,`hstry_stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`,`group_id`) VALUES ('$id','$stmt_bene_nm','$stmt_accunt_num','$msg','Request Updated','$created_by','0','0','0','0000-00-00','$created_on', '$ip_address','1')");

            if (!$history_query) {
                throw new Exception("Update History Query Failed" . mysqli_error($con));
            }

            // =========================
            // 10. Notification Variables And Function
            // =========================
            $menuid  = getMenuById($con, $menuurl);
            $dept_id = getdeptid($con, $created_by);

            $employeeid  = getapprover($con, $menuid, 0, 0, $prj_id, $subprj_id, $dept_id, '', $created_by);
            $notmsg      = "Collection statement request CS_$id added by $created_by_name is pending for approval";
            saveNotice($con, $id, "Collection Statement", '0', $menuurl, '', $notmsg, $employeeid, $created_by, $created_on);

            // =========================
            // 11. Activity
            // =========================
            $sub_sub_module  = "Mapping Statement";
            $sub_sub_module2 = "Edit Bank Statement Mapping";
            $sts_dtls        = "Updated"; // put action status details
            $module_dtls     = "finance/bank_payment/statement_mapping/view_collection_statement.php?id=" . $id;
            $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip, $created_by, $sub_sub_module, $sub_sub_module2);

            if (!$storeActivity) {
                throw new Exception("Failed To Raise Activity : " . mysqli_error($con));
            }

            // =========================
            // 12. Commit
            // =========================
            mysqli_commit($con);

            $response = ["status" => "update", "req_no" => "CS_$id"];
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
