<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../workflownotif.php');
require_once('../../approvalmatrixfunction.php');
$empid = $_SESSION['ERP_SESS_ID'];
$empfull_name = $_SESSION['ERP_SESS_FULLNAME'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] === UPLOAD_ERR_NO_FILE) {
        echo json_encode(['status' => 'error', 'message' => 'File is required.']);
        exit;
    }
    include_once("excelwriter.inc.php");
    $file = $_FILES["excel_file"]["name"];
    $file_tmp = $_FILES["excel_file"]["tmp_name"];
    $file_ext = pathinfo($file, PATHINFO_EXTENSION);
    $allowed_ext = ['xls'];

    if (!in_array(strtolower($file_ext), $allowed_ext)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid file type. Only .xls files are allowed.']);
        exit;
    } else {
        $upload_dir = __DIR__ . "/excel_upload/";
        if (!is_dir($upload_dir)) {
            // Create the directory with proper permissions
            mkdir($upload_dir, 0777, true);
        }
        $sanitized_file = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $file);
        $upload_path = "excel_upload/" . $sanitized_file;
        // Check if same file name already exists in DB
        $checkFile = mysqli_query($con, "SELECT id FROM fin_bulk_bene_files WHERE file_name = '" . mysqli_real_escape_string($con, $sanitized_file) . "' LIMIT 1");
        if (mysqli_num_rows($checkFile) > 0) {
            echo json_encode(['status' => 'error', 'message' => 'File with the same name already exists. Please rename your file and try again.']);
            exit;
        }
        if (move_uploaded_file($file_tmp, $upload_path)) {
            // === Insert only file name into DB ===
            $uploaded_by = $empid; // logged in employee id
            $uploaded_on = date('Y-m-d H:i:s');

            include_once('excelreader.php');
            $data = new Spreadsheet_Excel_Reader($upload_path);
            $rows = $data->rowcount($sheet_index = 0);
            $cols = $data->colcount($sheet_index = 0);

            // ==== Header validation ====
            $expectedHeaders = [
                1 => "SubType",
                2 => "Beneficiary",
                3 => "Beneficiary Name",
                4 => "Account Type",
                5 => "Account Number",
                6 => "Bank Name",
                7 => "Branch Name",
                8 => "IFSC/SWIFT Code",
                9 => "Remarks"
            ];
            foreach ($expectedHeaders as $colIndex => $expectedValue) {
                $actualValue = trim($data->val(1, $colIndex, $sheet_index));
                if (strcasecmp($actualValue, $expectedValue) !== 0) {
                    unlink($upload_path);
                    echo json_encode([
                        'status' => 'error',
                        'message' => "Invalid header in column $colIndex. Expected '$expectedValue' but found '$actualValue'."
                    ]);
                    exit;
                }
            }
            $invalid = 0;
            $error_details = [];
            $seenAccounts = [];
            $validRows = []; // 
            for ($i = 2; $i <= $rows; $i++) {
                $rowEmpty = true;
                for ($col = 1; $col <= $cols; $col++) {
                    if (trim($data->val($i, $col, $sheet_index)) !== '') {
                        $rowEmpty = false;
                        break;
                    }
                }
                if ($rowEmpty) continue;

                // Map values
                $subtype_raw     = trim($data->val($i, 1, $sheet_index));
                $beneficiary_raw = trim($data->val($i, 2, $sheet_index));
                $beneficiary_name = trim($data->val($i, 3, $sheet_index));
                $accunt_type     = trim($data->val($i, 4, $sheet_index));
                $account_no      = trim($data->val($i, 5, $sheet_index));
                $banknm          = trim($data->val($i, 6, $sheet_index));
                $branchnam       = trim($data->val($i, 7, $sheet_index));
                $ifsc_swift      = trim($data->val($i, 8, $sheet_index));
                $remarks         = trim($data->val($i, 9, $sheet_index));

                // === Transform subtype & beneficiary ===
                $subtype        = preg_replace('/[^0-9]/', '', $subtype_raw);

                // ===== VALIDATIONS =====
                if (
                    $subtype === '' || $beneficiary_nm === '' || $beneficiary_name === '' || $accunt_type === '' || $account_no === '' ||
                    $banknm === '' || $branchnam === '' || $ifsc_swift === '' || $remarks === ''
                ) {
                    $invalid++;
                    $error_details[] = "Row $i: One or more required fields are blank.";
                    continue;
                }

                // Account Type check
                if ($accunt_type !== "Domestic" && $accunt_type !== "International") {
                    $invalid++;
                    $error_details[] = "Row $i: Invalid Account Type '$accunt_type'. Allowed: Domestic or International.";
                    continue;
                }
                // === Validation: Duplicate account within same Excel ===
                if (in_array($account_no, $seenAccounts)) {
                    $invalid++;
                    $error_details[] = "Row $i: Account number $account_no is duplicated in the uploaded file.";
                    continue;
                }
                $seenAccounts[] = $account_no;
                $domtic_ifsc = '';
                $swift_code  = '';
                // IFSC/SWIFT validation
                if ($accunt_type === "Domestic") {
                    if (!preg_match("/^[A-Z]{4}0[A-Z0-9]{6}$/", $ifsc_swift)) {
                        $invalid++;
                        $error_details[] = "Row $i: Invalid IFSC Code '$ifsc_swift'.";
                        continue;
                    }
                    $domtic_ifsc = $ifsc_swift;
                } else {
                    if (!preg_match("/^[A-Z]{4}[A-Z]{2}[A-Z0-9]{2}([A-Z0-9]{3})?$/", $ifsc_swift)) {
                        $invalid++;
                        $error_details[] = "Row $i: Invalid SWIFT Code '$ifsc_swift'.";
                        continue;
                    }
                    $swift_code = $ifsc_swift;
                }

                // Account number digits only
                if (!ctype_digit($account_no)) {
                    $invalid++;
                    $error_details[] = "Row $i: Account number must contain only digits.";
                    continue;
                }

                // Subtype validation
                $subtype_chk = mysqli_query($con, "SELECT id, lnkwith,col_nm FROM fin_grouping_subtype WHERE id = '$subtype' AND lnkwith IS NOT NULL AND lnkwith != 'Indivisual'");
                if (mysqli_num_rows($subtype_chk) == 0) {
                    $invalid++;
                    $error_details[] = "Row $i: SubType $subtype_raw is invalid.";
                    continue;
                }
                $rlt_subtype_chk = mysqli_fetch_object($subtype_chk);
                if ($rlt_subtype_chk->lnkwith == 'mstr_emp') {
                    $beneficiary_nm = ltrim(preg_replace('/\D/', '', $beneficiary_raw), '0');
                } else {
                    $beneficiary_nm = preg_replace('/[^0-9]/', '', $beneficiary_raw);
                }
                // Beneficiary validation
                $beneChk1 = mysqli_query($con, "SELECT id FROM $rlt_subtype_chk->lnkwith WHERE id = '$beneficiary_nm'");
                if (mysqli_num_rows($beneChk1) == 0) {
                    $invalid++;
                    $error_details[] = "Row $i: Beneficiary $beneficiary_raw  is invalid.";
                    continue;
                }
                $beneChk2 = mysqli_query($con, "SELECT id FROM $rlt_subtype_chk->lnkwith WHERE id = '$beneficiary_nm' AND $rlt_subtype_chk->col_nm = '$beneficiary_name'");
                if (mysqli_num_rows($beneChk2) == 0) {
                    $invalid++;
                    $error_details[] = "Row $i: Beneficiary Name $beneficiary_name is invalid.";
                    continue;
                }

                // Duplicate account check
                $chkAcc = mysqli_query($con, "SELECT id FROM fin_beneficiary_accuntdtls WHERE account_no = '$account_no'");
                if (mysqli_num_rows($chkAcc) > 0) {
                    $invalid++;
                    $error_details[] = "Row $i: Account number $account_no already exists.";
                    continue;
                }
            }
            if ($invalid > 0) {
                unlink($upload_path);
                echo json_encode(['status' => 'error', 'message' => implode(" | ", $error_details)]);
                exit;
            } else {
                mysqli_begin_transaction($con);
                try {
                    $saveFile = mysqli_query($con, "INSERT INTO fin_bulk_bene_files (file_name, uploaded_by, uploaded_on)VALUES ('$sanitized_file', '$uploaded_by', '$uploaded_on')");
                    if (!$saveFile) {
                        unlink($upload_path);
                        throw new Exception('Failed to save file name in DB: ' . mysqli_error($con));
                    }
                    $last_import_id = mysqli_insert_id($con);
                    for ($i = 2; $i <= $rows; $i++) {
                        $rowEmpty = true;
                        for ($col = 1; $col <= $cols; $col++) {
                            if (trim($data->val($i, $col, $sheet_index)) !== '') {
                                $rowEmpty = false;
                                break;
                            }
                        }
                        if ($rowEmpty) continue;

                        // Map values
                        $subtype_raw     = trim($data->val($i, 1, $sheet_index));
                        $beneficiary_raw = trim($data->val($i, 2, $sheet_index));
                        $beneficiary_name = trim($data->val($i, 3, $sheet_index));
                        $accunt_type     = trim($data->val($i, 4, $sheet_index));
                        $account_no      = trim($data->val($i, 5, $sheet_index));
                        $banknm          = trim($data->val($i, 6, $sheet_index));
                        $branchnam       = trim($data->val($i, 7, $sheet_index));
                        $ifsc_swift      = trim($data->val($i, 8, $sheet_index));
                        $remarks         = trim($data->val($i, 9, $sheet_index));

                        // === Transform subtype & beneficiary ===
                        $subtype        = preg_replace('/[^0-9]/', '', $subtype_raw);
                        $created_byid = $empid;
                        $creation_on = date('Y-m-d');
                        $bnkdtls_attch = '';
                        $bhimscrnshot_attch = '';
                        $subtype_chk = mysqli_query($con, "SELECT id, lnkwith,col_nm FROM fin_grouping_subtype WHERE id = '$subtype' AND lnkwith IS NOT NULL AND lnkwith != 'Indivisual'");
                        $rlt_subtype_chk = mysqli_fetch_object($subtype_chk);
                        if ($rlt_subtype_chk->lnkwith == 'mstr_emp') {
                            $beneficiary_nm = ltrim(preg_replace('/\D/', '', $beneficiary_raw), '0');
                        } else {
                            $beneficiary_nm = preg_replace('/[^0-9]/', '', $beneficiary_raw);
                        }
                        if ($accunt_type === "Domestic") {
                            $domtic_ifsc = $ifsc_swift;
                            $swift_code = '';
                        } else {
                            $domtic_ifsc = '';
                            $swift_code = $ifsc_swift;
                        }
                        // Insert
                        $insqry = mysqli_query($con, "INSERT INTO fin_beneficiary_accuntdtls (`subtype`, `beneficiary_nm`, `accunt_type`, `account_no`, `banknm`, `branchnam`, `domtic_ifsc`, `swift_code`, `bnkdtls_attch`, `bhimscrnshot_attch`,`reqmsg`, `created_by`, `creation_on`, `primry_ac_stus`, `apvl_status`,`stage_no`,`import_id`,`import_type`,`bulk_subtype_un`,`bulk_beneficiary_nm_un`) VALUES ('$subtype', '$beneficiary_nm', '$accunt_type', '$account_no', '$banknm', '$branchnam','$domtic_ifsc', '$swift_code', '$bnkdtls_attch', '$bhimscrnshot_attch','$remarks', '$created_byid', '$creation_on', '0', '0','0','$last_import_id','1','$subtype_raw','$beneficiary_raw')");
                        if (!$insqry) {
                            unlink($upload_path);
                            throw new Exception("Row $i: Insert failed for $account_no" . mysqli_error($con));
                        }
                        $last_id = mysqli_insert_id($con);
                        // Approval history
                        $ip_address = $_SERVER['REMOTE_ADDR'];
                        $created_at = date('Y-m-d H:i:s');
                        $sessionid = $empid;
                        $message = "Beneficiary Account $account_no Added Successfully";
                        $query1 = mysqli_query($con, "INSERT INTO fin_beneficiary_accunt_apvl (`benficary_acunt_id`, `aprvl_stage`, `aprvl_id`, `apvl_attch`, `msg`, `ip_address`, `created_at`, `created_time`, `created_by`, `remarks`,`act_status`, `updated_on`)VALUES ('$last_id','0','$sessionid','Not Available','$message','$ip_address','$created_at',CURTIME(),'$sessionid','Raised','0','$created_at')");
                        if (!$query1) {
                            unlink($upload_path);
                            throw new Exception("Row $i: Approval history insert failed for $account_no");
                        }
                        // Workflow notification
                        $deptid = getdeptid($con, $empid);
                        $url = 'master_fin/beneficiary/beneficiary_acuntlist.php';
                        $menuid = getMenuById($con, $url);
                        $stage_no = 0;
                        $status = 0;
                        $employeeid = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '', $empid);
                        $notificationmsg = "New Beneficiary Account $account_no is created by $empfull_name and pending for Approval.";
                        sendWfnotification($con, $notificationmsg, $last_id, "Beneficiary", '', '', $employeeid, $url, $sessionid);
                    }
                        mysqli_commit($con);
                        echo json_encode(['status' => 'success', 'message' => 'Beneficiaries imported successfully.']);
                        exit;
                } catch (Exception $e) {
                    mysqli_rollback($con);
                    unlink($upload_path);
                    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
                    exit;
                }
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => "File Upload Failed"]);
            exit;
        }
    }
}
