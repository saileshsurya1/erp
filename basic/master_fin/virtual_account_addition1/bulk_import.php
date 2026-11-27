<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../workflownotif.php');
require_once('../../approvalmatrixfunction.php');
include_once("../beneficiary/excelwriter.inc.php");
include_once('../beneficiary/excelreader.php');
include_once('functions.php');
$created_by      = $_SESSION['ERP_SESS_ID'];
$created_by_name = $_SESSION['ERP_SESS_FULLNAME'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['created_by'] == $created_by) {
        $action = $_POST['action'] ?? '';
        list($org_id, $prj_id, $subprj_id) = getPrjSubprj($con, $created_by);
        $created_on       = date('Y-m-d H:i:s');

        if ($action === 'bulk_import') {

            try {

                // ================== FILE VALIDATION ==================
                if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] === UPLOAD_ERR_NO_FILE) {
                    throw new Exception('File is required.');
                }

                $file     = $_FILES["excel_file"]["name"];
                $file_tmp = $_FILES["excel_file"]["tmp_name"];
                $file_ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

                $allowed_ext = ['xls'];

                if (!in_array($file_ext, $allowed_ext)) {
                    throw new Exception('Only .xls files allowed.');
                }

                // ================== UPLOAD FOLDER ==================
                $upload_dir = __DIR__ . "/bulkExcel_upload/";

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                $sanitized_file = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $file);
                $upload_path = $upload_dir . $sanitized_file;


                // ================== DUPLICATE FILE CHECK ==================
                $checkFile = mysqli_query($con, "SELECT 1 FROM fin_bulk_virtual_bene_files WHERE file_name = '" . mysqli_real_escape_string($con, $sanitized_file) . "' LIMIT 1");
                if (mysqli_num_rows($checkFile) > 0) {
                    throw new Exception('File with the same name already exists. Please rename your file and try again.');
                }

                // ================== MOVE FILE ==================
                if (!move_uploaded_file($file_tmp, $upload_path)) {
                    throw new Exception('File upload failed');
                }

                if (!file_exists($upload_path)) {
                    throw new Exception("Uploaded file not found.");
                }

                if (!is_readable($upload_path)) {
                    throw new Exception("Uploaded file is not readable.");
                }

                if (filesize($upload_path) == 0) {
                    throw new Exception("Uploaded file is empty.");
                }

                // ================== READ EXCEL ==================
                try {
                    $data = new Spreadsheet_Excel_Reader($upload_path);
                    if (empty($data->sheets)) {
                        throw new Exception("Excel file is not readable. Please use the sample file format.");
                    }
                } catch (Exception $e) {
                    throw new Exception("Invalid Excel format. Please download the sample file and upload again.");
                }

                $sheet_index = 0;
                $rows = $data->rowcount($sheet_index);
                $cols = $data->colcount($sheet_index);

                // ================== HEADER VALIDATION ==================
                $expectedHeaders = [
                    1 => "SubType",
                    2 => "Beneficiary",
                    3 => "Beneficiary Name",
                    4 => "Bank Name",
                    5 => "Account Number",
                    6 => "Virtual Account Number",
                    7 => "Remarks"
                ];

                foreach ($expectedHeaders as $col => $header) {

                    $value = trim($data->val(1, $col, $sheet_index));

                    if (strcasecmp($value, $header) !== 0) {
                        unlink($upload_path);
                        throw new Exception("Invalid header in column $col");
                    }
                }

                // ================== VALIDATION LOOP ==================
                $invalid = 0;
                $errors = [];
                $seenAccounts = [];
                $validRows = [];

                for ($i = 2; $i <= $rows; $i++) {

                    // skip empty row
                    $rowEmpty = true;
                    for ($col = 1; $col <= $cols; $col++) {
                        if (trim($data->val($i, $col, $sheet_index)) !== '') {
                            $rowEmpty = false;
                            break;
                        }
                    }
                    if ($rowEmpty) continue;

                    // values
                    $subtype_raw      = trim($data->val($i, 1, $sheet_index));
                    $beneficiary_raw  = trim($data->val($i, 2, $sheet_index));
                    $beneficiary_name = trim($data->val($i, 3, $sheet_index));
                    $bank_name        = trim($data->val($i, 4, $sheet_index));
                    $account_no       = trim($data->val($i, 5, $sheet_index));
                    $virtual_accunt   = trim($data->val($i, 6, $sheet_index));
                    $remarks          = trim($data->val($i, 7, $sheet_index));

                    $subtype        = preg_replace('/[^0-9]/', '', $subtype_raw);
                    $beneficiary_id = preg_replace('/[^0-9]/', '', $beneficiary_raw);
                    $bank_id        = preg_replace('/[^0-9]/', '', $bank_name);

                    // ================== REQUIRED CHECK ==================
                    $missing = [];

                    if ($subtype === '')          $missing[] = 'SubType';
                    if ($beneficiary_raw === '')  $missing[] = 'Beneficiary';
                    if ($beneficiary_name === '') $missing[] = 'Beneficiary Name';
                    if ($bank_name === '')        $missing[] = 'Bank Name';
                    if ($account_no === '')       $missing[] = 'Account Number';
                    if ($virtual_accunt === '')   $missing[] = 'Virtual Account Number';
                    if ($remarks === '')          $missing[] = 'Remarks';

                    if (!empty($missing)) {
                        $invalid++;
                        $errors[] = "Row $i: Missing - " . implode(', ', $missing);
                        continue;
                    }

                    // ================= Bank Name Check || Using Bank Id ======================
                    $bank_chk = mysqli_query($con, "SELECT id FROM fin_bankname WHERE status = 1 AND id='$bank_id'");
                    if (!$bank_chk || mysqli_num_rows($bank_chk) < 1) {
                        $invalid++;
                        $errors[] = "Row $i: Invalid Bank Name (Bank ID not found)";
                        continue;
                    }

                    // ================= Account Number Check || Using Account Number =================
                    $accunt_chk = mysqli_query($con, "SELECT id FROM fin_bank WHERE accnum = '$account_no' AND status = '1'");
                    if (!$accunt_chk || mysqli_num_rows($accunt_chk) < 1) {
                        $invalid++;
                        $errors[] = "Row $i: Invalid Account Number (not found in system)";
                        continue;
                    }

                    // ================= Account Number Check || Using account number and bank id =================
                    $bankAccunt_chk = mysqli_query($con, "SELECT id FROM fin_bank WHERE accnum = '$account_no' AND nickname = '$bank_id' AND status = '1' LIMIT 1");
                    $finBnkAcunt_no = mysqli_fetch_object($bankAccunt_chk);
                    if (!$bankAccunt_chk || mysqli_num_rows($bankAccunt_chk) < 1) {
                        $invalid++;
                        $errors[] = "Row $i: Account '$account_no' is not linked to Bank '$bank_name'";
                        continue;
                    }

                    // =========== PREFIX ============
                    $prfx_chk = mysqli_query($con, "SELECT prefix FROM fin_beneficiary_virtual_prefixdtls WHERE bankid = '$bank_id' AND accuntno_id = '$finBnkAcunt_no->id' AND status = 1 LIMIT 1");

                    if (!$prfx_chk) {
                        throw new Exception("Prefix Query Failed : " . mysqli_error($con));
                    }

                    if (mysqli_num_rows($prfx_chk) < 1) {
                        $invalid++;
                        $errors[] = "Row $i: No active prefix found for Account '$account_no'";
                        continue;
                    }

                    $prfx_object = mysqli_fetch_object($prfx_chk);
                    $prefix = trim($prfx_object->prefix);

                    if (strpos($virtual_accunt, $prfx_object->prefix) !== 0) {
                        $invalid++;
                        $errors[] = "Row $i: Virtual Account Number '$virtual_accunt' must start with prefix : " . $prfx_object->prefix;
                        continue;
                    }

                    // ================= Account Number vs Finance Account Number =================
                    $fin_account = mysqli_query($con, "SELECT accntnum FROM fin_bankaccount WHERE bnkname = '$finBnkAcunt_no->id' LIMIT 1");
                    $fin_account_no = mysqli_fetch_object($fin_account);
                    if ($fin_account_no->accntnum != $account_no) {
                        $invalid++;
                        $errors[] = "Row $i: Account Number & Financial Account Number should be same!";
                        continue;
                    }

                    // ================== DUPLICATE IN FILE ==================
                    if (in_array($virtual_accunt, $seenAccounts)) {
                        $invalid++;
                        $errors[] = "Row $i: Duplicate virtual account number in file";
                        continue;
                    }
                    $seenAccounts[] = $virtual_accunt;

                    // ================== ACCOUNT VALIDATION ==================
                    if (preg_match('/\s/', $virtual_accunt)) {
                        throw new Exception("Row $i: Spaces are not allowed in account number");
                    }

                    // ================== ACCOUNT VALIDATION ==================
                    if (strlen($virtual_accunt) < 9) {
                        $invalid++;
                        $errors[] = "Row $i: Account number must be at least 9 digits long.";
                        continue;
                    }

                    // ================== DB DUPLICATE ==================
                    $chk = mysqli_query($con, "SELECT id FROM fin_beneficiary_virtual_accuntdtls WHERE account_no='$virtual_accunt' AND accuntNo_id = '$finBnkAcunt_no->id' AND apvl_status!='6'");

                    if (mysqli_num_rows($chk) > 0) {
                        $invalid++;
                        $errors[] = "Row $i: Virtual account number already exists";
                        continue;
                    }

                    // ================== SUBTYPE VALIDATION ==================
                    $subtype_chk = mysqli_query($con, "SELECT id, lnkwith, col_nm, col_active, col_approval FROM fin_grouping_subtype WHERE id = '$subtype' AND lnkwith IS NOT NULL AND lnkwith != 'Indivisual'");

                    if (mysqli_num_rows($subtype_chk) == 0) {
                        $invalid++;
                        $errors[] = "Row $i: Invalid SubType";
                        continue;
                    }

                    $subType_object = mysqli_fetch_object($subtype_chk);

                    $beneficiary_chk = bulkBeneficiaryBySubtype($con, $subType_object->lnkwith, $subType_object->col_nm, $subType_object->col_active, $subType_object->col_approval, $beneficiary_id, $beneficiary_name);

                    if ($beneficiary_chk === false) {

                        $invalid++;
                        $errors[] = "Row $i: Beneficiary invalid";
                        continue;
                    } elseif ($beneficiary_chk === "Blocked") {

                        $invalid++;
                        $errors[] = "Row $i: Beneficiary is blocked";
                        continue;
                    } elseif ($beneficiary_chk === "Blacklisted") {

                        $invalid++;
                        $errors[] = "Row $i: Beneficiary is blacklisted";
                        continue;
                    }

                    // ================== STORE VALID ROW ==================
                    $validRows[] = [
                        'subtype'         => $subtype,
                        'beneficiary_id'  => $beneficiary_id,
                        'beneficiary_nm'  => $beneficiary_name,
                        'bank_id'         => $bank_id,
                        'account_no'      => $finBnkAcunt_no->id,
                        'virtual_accunt'  => $virtual_accunt,
                        'remarks'         => $remarks
                    ];
                }

                // ================== STOP IF ERROR ==================
                if ($invalid > 0) {
                    if (file_exists($upload_path)) unlink($upload_path);
                    throw new Exception(implode(" | ", $errors));
                }

                // ================== INSERT DATA ==================
                mysqli_begin_transaction($con);

                // =========================
                // Insert Bulk File
                // =========================
                $saveFile = mysqli_query($con, "INSERT INTO fin_bulk_virtual_bene_files (file_name, uploaded_by, uploaded_on)VALUES ('$sanitized_file', '$created_by', '$created_on')");
                if (!$saveFile) {
                    unlink($upload_path);
                    throw new Exception('Failed to save file name in DB: ' . mysqli_error($con));
                }

                foreach ($validRows as $row) {

                    // =========================
                    // Main Table Insert
                    // =========================
                    $insqry = mysqli_query($con, "INSERT INTO fin_beneficiary_virtual_accuntdtls (subtype,beneficiary_id, beneficiary_nm, banknm, accuntNo_id, account_no, org_id, prj_id, subprj_id, created_by,creation_on, apvl_status, stage_no,import_type) VALUES('{$row['subtype']}','{$row['beneficiary_id']}','{$row['beneficiary_nm']}','{$row['bank_id']}','{$row['account_no']}','{$row['virtual_accunt']}','$org_id','$prj_id','$subprj_id','$created_by','$created_on','0','0','1')");

                    if (!$insqry) {
                        throw new Exception("Insert failed: " . mysqli_error($con));
                    }

                    $last_id = mysqli_insert_id($con);

                    // =========================
                    // REQUEST NUMBER
                    // =========================
                    $req_no = 'VA_' . $last_id;
                    $update_reqNo = mysqli_query($con, "UPDATE fin_beneficiary_virtual_accuntdtls SET req_no='$req_no' WHERE id='$last_id'");

                    if (!$update_reqNo) {
                        throw new Exception("Failed to update request number: " . mysqli_error($con));
                    }

                    // =========================
                    // HISTORY + NOTIFICATION
                    // =========================
                    $ip = $_SERVER['REMOTE_ADDR'];

                    $history_query = mysqli_query($con, "INSERT INTO fin_beneficiary_virtual_accunt_apvl (benficary_acunt_id, aprvl_stage, aprvl_id, msg, ip_address, remarks, act_status, hold_days,hold_end_date,updated_on,group_id)VALUES ('$last_id','0','$created_by','{$row['remarks']}','$ip','Request Raised','0','0','0000-00-00','$created_on','1')");

                    if (!$history_query) {
                        throw new Exception("Failed to insert history: " . mysqli_error($con));
                    }

                    $menuurl = "master_fin/virtual_account_addition/pending_virtual_account.php";
                    $menuid  = getMenuById($con, $menuurl);
                    $dept_id = getdeptid($con, $created_by);

                    $employeeid = getapprover($con, $menuid, 0, 0, $prj_id, $subprj_id, $dept_id, '', $created_by);

                    $notmsg = "Virtual Account Request $req_no added by $created_by_name is pending for approval";

                    saveNotice($con, $last_id, "Virtual Account", '0', $menuurl, '', $notmsg, $employeeid, $created_by, $created_on);
                }

                mysqli_commit($con);

                echo json_encode([
                    'status' => 'success',
                    'message' => 'Bulk import completed successfully'
                ]);
                exit;
            } catch (Exception $e) {

                mysqli_rollback($con);

                if (file_exists($upload_path)) unlink($upload_path);

                echo json_encode([
                    'status' => 'error',
                    'message' => $e->getMessage()
                ]);
                exit;
            }
        }
    }
}
