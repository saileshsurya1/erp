<?php
require_once('../../../auth.php'); 
require_once('../../../config.php'); 
include_once('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";   
include('../../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");

$module          = "Finance";
$sub_module      = "Payment";
$sub_sub_module  = "Single Statement Upload";
$sub_sub_module2 = "N/A";
$sessionid       = $_SESSION['ERP_SESS_ID'];
header('Content-Type: application/json');

try {

mysqli_begin_transaction($con);

$uploadFile = '';
if (!empty($_FILES['uploadFile']['name'])) {
    $fileName = basename($_FILES['uploadFile']['name']);
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $allowedExcelExt = ['xls', 'xlsx'];
    if (!in_array($fileExt, $allowedExcelExt)) {
        throw new Exception('Only Excel files (.xls, .xlsx) are allowed.');
    }

    $targetDir = "uploads/excel/";
    if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

    $newFileName = time() . '_' . preg_replace('/[^A-Za-z0-9_\.-]/', '_', $fileName);
    $targetFile = $targetDir . $newFileName;

    if (move_uploaded_file($_FILES['uploadFile']['tmp_name'], $targetFile)) {
        $uploadFile = $newFileName;
    } else {
        throw new Exception('Excel upload failed.');
    }
} else {
    throw new Exception('No Excel file uploaded.');
}

if (!isset($_POST['excel_data']) || empty($_POST['excel_data'])) {
    throw new Exception('No Excel data received.');
}

$organization      = isset($_POST['organization']) ? $_POST['organization'] : '';
$project_id        = isset($_POST['project']) ? $_POST['project'] : '';
$subproject_id     = isset($_POST['subproject']) ? $_POST['subproject'] : '';
$bank_account_name = isset($_POST['bank_account_name']) ? $_POST['bank_account_name'] : '';
$account_number    = isset($_POST['account_number']) ? $_POST['account_number'] : '';
$created_by        = $_SESSION['ERP_SESS_ID'];

$excel_data = json_decode($_POST['excel_data'], true);
if (!is_array($excel_data) || empty($excel_data)) {
    throw new Exception('Invalid Excel data format.');
}

$inserted = 0;

/* STEP 1: Insert Main Record Once */
$sql_main = "INSERT INTO single_statement_main_details 
(organization_id, bank_account_name, from_account_number, project_id, subproject_id, upload_file, bulk_import, created_by, created_on) 
VALUES ('$organization','$bank_account_name','$account_number', '$project_id', '$subproject_id', '$uploadFile', '2', '$created_by', NOW())";

if (!mysqli_query($con, $sql_main)) {
    throw new Exception('Main table insert failed: ' . mysqli_error($con));
}

$parent_id = mysqli_insert_id($con); 

foreach ($excel_data as $index => $row) {

    $transaction_date_raw = mysqli_real_escape_string($con, $row['transaction date']);
    $utr_number           = mysqli_real_escape_string($con, $row['reference']);
    $to_account_number    = mysqli_real_escape_string($con, $row['account no']);
    $amount_type          = mysqli_real_escape_string($con, ucfirst(strtolower($row['amount type'])));
    $amount               = mysqli_real_escape_string($con, $row['amount']);
    $description          = mysqli_real_escape_string($con, $row['description']);
    $payee_name           = mysqli_real_escape_string($con, trim($row['payee name']));
    $closing_balance      = mysqli_real_escape_string($con, isset($row['closing balance']) ? trim($row['closing balance']) : '0');
    $duplicate_type       = isset($row['duplicate_type'])? (int)$row['duplicate_type']: 0;

    if (is_numeric($transaction_date_raw)) {
        $unix_date = ($transaction_date_raw - 25569) * 86400;
        $transaction_date = gmdate('Y-m-d H:i:s', $unix_date);
        if (substr($transaction_date, 11) == '00:00:00') {
            $transaction_date = gmdate('Y-m-d', $unix_date) . ' ' . date('H:i:s');
        }
    } else {
        $timestamp = strtotime($transaction_date_raw);
        $transaction_date = $timestamp ? date('Y-m-d H:i:s', $timestamp) : null;
        if ($transaction_date && substr($transaction_date, 11) == '00:00:00') {
            $transaction_date = date('Y-m-d', $timestamp) . ' ' . date('H:i:s');
        }
    }
    
    /* ================= Duplicate Transaction Validation ================= */
        // $transaction_date_only = date('Y-m-d', strtotime($transaction_date));
        // $excelDescription      = trim($description);

        // $check_txn = "SELECT d.id, d.description
        //     FROM single_statement_details d
        //     INNER JOIN single_statement_main_details m ON d.parent_id = m.id
        //     WHERE
        //         DATE(d.transaction_date) = '$transaction_date_only'
        //         AND d.utr_number = '$utr_number'
        //         AND d.amount = '$amount'
        //         AND d.amount_type = '$amount_type'
        //         AND LOWER(TRIM(d.account_number)) = LOWER(TRIM('$account_number'))
        //         AND m.bank_statement_app_status != 6";

        // $txn_res = mysqli_query($con, $check_txn);

        // if (!$txn_res) {
        //     throw new Exception(mysqli_error($con));
        // }

        // while ($dbRow = mysqli_fetch_assoc($txn_res)) {
        //     $dbDescription = trim($dbRow['description']);

        //     // ---------------- Case 1 : Both descriptions blank ----------------
        //     if ($dbDescription === '' && $excelDescription === '') {
        //         throw new Exception(
        //             "Row " . ($index + 2) .
        //             ": Duplicate Transaction. Same From Account Number (" . $account_number .
        //             "), Transaction Date, Amount, Amount Type and Reference already exist in the database with blank Description."
        //         );
        //     }

        //     // ---------------- Case 2 : One description blank ----------------
        //     if (
        //         ($dbDescription === '' && $excelDescription !== '') ||
        //         ($dbDescription !== '' && $excelDescription === '')
        //     ) {
        //         throw new Exception(
        //             "Row " . ($index + 2) .
        //             ": Description Required. Another transaction already exists with the same From Account Number (" . $account_number .
        //             "), Transaction Date, Amount, Amount Type and Reference. One record contains Description while the other does not."
        //         );
        //     }

        //     // ---------------- Case 3 : Same description ----------------
        //     if (
        //         $dbDescription !== '' &&
        //         $excelDescription !== '' &&
        //         strtoupper($dbDescription) === strtoupper($excelDescription)
        //     ) {
        //         throw new Exception(
        //             "Row " . ($index + 2) .
        //             ": Duplicate Transaction. Same From Account Number (" . $account_number .
        //             "), Transaction Date, Amount, Amount Type, Reference and Description already exist in the database."
        //         );
        //     }                
        // }

    //* ================= End Duplicate Transaction Validation ================= */
    //*************************************************** */
    $sql_detail = "INSERT INTO single_statement_details (parent_id, bank_account_name, utr_number, transaction_date, account_number, to_account_number, amount_type, amount, payee_name, description, closing_balance, duplicate_type, created_by, created_on) 
        VALUES 
        ('$parent_id', '$bank_account_name', '$utr_number', '$transaction_date', '$account_number', '$to_account_number', '$amount_type', '$amount', '$payee_name','$description','$closing_balance',  '$duplicate_type','$created_by', NOW())";

    if (mysqli_query($con, $sql_detail)) {
        $sin_detail_id = mysqli_insert_id($con);
        $unique_id     = 'SBU-' . str_pad($sin_detail_id, 3, '0', STR_PAD_LEFT);

        mysqli_query($con,"UPDATE single_statement_details SET single_bank_unique_id='$unique_id' WHERE id='$sin_detail_id'");
        $inserted++;

    } else {
        throw new Exception("Row " . ($index + 2) . ": " . mysqli_error($con));
    }
}
/* === Workflow / Notification Logic === */
$created_on   = date('Y-m-d H:i:s');
$page_url     = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending";
$menuid       = getMenuById($con, $page_url);
$sessionid    = $_SESSION['ERP_SESS_ID'];
$stat         = 0;
$stage_no     = 0;                          
$datefomat    = date('Y-m-d H:i:s'); 
$table        = "single_statement_details_history";
$fieldname    = "single_statement_id";
$refid        = $parent_id;
$refcolmn     = "appr_status";
$getfield     = "stage_remark";
$empid        = $created_by;
$deptid       = getdeptid($con, $empid);       
$approver_array  = array();
$project_id      = $project_id;
$subproj_id      = $subproject_id;
$organization_id = $organization;
$request_amount  = $amount;
$hstg_nm         = "stage_no";
$dtlsapprovercol = "act_prsn";

$group_id_nm = "group_id";
$where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
$group_id    = getDbResult($con, $group_id_nm, $table, $where);

$employeeid      = getapprover($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$deptid,$request_amount,$empid,$table,$fieldname,$refid,$refcolmn,$hstg_nm,$dtlsapprovercol,$organization_id,$group_id_nm,$group_id);
$notificationmsg = "Bank statement upload request for (Reference Number: ".$utr_number.") Created By ".$_SESSION['ERP_SESS_FULLNAME']." is Waiting for 1st Stage Approval on your side.";
$ip_address      = $_SERVER['REMOTE_ADDR'];

mysqli_query($con, "UPDATE `single_statement_main_details` SET `bank_statemen_stage_no` = '0', `bank_statement_app_status` = '0' WHERE `id`='$parent_id'");
mysqli_query($con, "INSERT INTO `single_statement_details_history`
    (`single_statement_id`, `act_prsn`, `appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`, `ip_add`,`group_id`) 
    VALUES ('$parent_id', '$sessionid', '0', '0', '', 'Raised', '$created_on', '$ip_address','1')");            
saveNotice($con, $parent_id, "Bank statement Details", '',"finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);

$sts_dtls = "Raised"; 
$module_dtls = "finance/payment/single_bank_upload/bank_upload_view.php?id=" . $parent_id;
storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

mysqli_commit($con);
echo json_encode(['status' => 'success','message' => "$inserted record(s) inserted successfully."]);

} catch (Exception $e) {
    mysqli_rollback($con);
    echo json_encode(['status' => 'error','message' => $e->getMessage()]);

}
?>