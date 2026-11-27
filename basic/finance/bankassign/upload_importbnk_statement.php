<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../workflownotif.php');
require_once('../../approvalmatrixfunction.php');

$empid = $_SESSION['ERP_SESS_ID'];
$duplicate_confirmed = (isset($_POST['duplicate_confirmed']) &&$_POST['duplicate_confirmed'] === '1');
$db_duplicate_confirmed = (isset($_POST['db_duplicate_confirmed']) && $_POST['db_duplicate_confirmed'] === '1');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orgpdfrm     = mysqli_real_escape_string($con, $_POST['orgpdfrm']);
    $bnkaccnt     = mysqli_real_escape_string($con, $_POST['bnkaccnt']);
    $bnkaccntnum  = mysqli_real_escape_string($con, $_POST['bnkaccntnum']);
    $selected_bank_account = trim($bnkaccntnum); // rani 28-09-2026

    $created_on = date('Y-m-d H:i:s');
    // Excel Import Section
    include_once("../excelwriter.inc.php");
    $file     = $_FILES["importdoc"]["name"];
    $file_tmp = $_FILES["importdoc"]["tmp_name"];
    $file_ext = pathinfo($file, PATHINFO_EXTENSION);
    $allowed_ext = ['xls'];
    if (!in_array($file_ext, $allowed_ext)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid file type. Only .xls files are allowed.']);
        exit;
    } else {
        $sanitized_file = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $file);
        $upload_path = "../excel_upload/" . $sanitized_file;
        $checkFile = mysqli_query($con, "SELECT id FROM fin_statement_preview WHERE upload_file = '" . $sanitized_file . "'");
        if (mysqli_num_rows($checkFile) > 0) {
            echo json_encode(['status' => 'error', 'message' => 'File with the same name already exists. Please rename your file and try again.']);
            exit;
        }
        if (move_uploaded_file($file_tmp, $upload_path)) {
            include_once('../excelreaderUpload.php');
            $data = new Spreadsheet_Excel_Reader($upload_path);
            $rows = $data->rowcount($sheet_index = 0);  // Assuming you are reading from the first sheet
            $cols = $data->colcount($sheet_index = 0);
            
            // ========== EXCEL HEADER VALIDATION ========== Add by rani 
            $expected_headers = ['transaction date','payment request no.','account no.','amount type','amount','payee name', 'description','reference','closing balance'];
            $header_errors = [];

            // Check expected headers
            for ($c = 1; $c <= count($expected_headers); $c++) {
                $expected = $expected_headers[$c - 1];
                $actual = strtolower(trim((string)$data->val(1, $c, $sheet_index)));
                if ($actual !== $expected) {
                    $header_errors[] = [
                        'column'   => $c,'expected' => $expected,'actual'   => ($actual === '') ? 'Blank' : $actual
                    ];
                }
            }
            for ($c = count($expected_headers) + 1; $c <= $cols; $c++) {
                $extra_header = trim((string)$data->val(1, $c, $sheet_index));
                if ($extra_header !== '') {
                    $header_errors[] = [
                        'column'   => $c,'expected' => 'No extra column','actual'   => $extra_header
                    ];
                }
            }

            if (!empty($header_errors)) {
                if (file_exists($upload_path)) {
                    unlink($upload_path);
                }
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Excel header mismatch. Please correct the following columns.',
                    'header_errors' => $header_errors
                ]);
                exit;
            }

            // ========== END HEADER VALIDATION ==========
            // ========== CHECK BLANK EXCEL FILE ==========Add by rani 
            $hasData = false;
            for ($r = 2; $r <= $rows; $r++) {
                for ($c = 1; $c <= $cols; $c++) {
                    $cellValue = trim((string)$data->val($r, $c, $sheet_index));
                    if ($cellValue !== '') {
                        $hasData = true;
                        break 2;
                    }
                }
            }
            if (!$hasData) {
                if (file_exists($upload_path)) {
                    unlink($upload_path);
                }
                echo json_encode([
                    'status' => 'error',
                    'message' => 'The uploaded Excel file is blank. Please enter at least one transaction record.'
                ]);
                exit;
            }
            // ========== END BLANK EXCEL CHECK ==========
            $i    = 2;
            $invalid = 0;
            $err     = 0;
            $error_details = [];
            $reqnums       = []; // Array to store request numbers
            // Step 1: Collect all reqnum values in the $reqnums array
            while ($i <= $rows) {
                $reqnum = $data->val($i, 2, $sheet_index); // Assume the 2nd column contains reqnum
                if (!empty($reqnum)) {
                    $reqnums[] = $reqnum; // Store reqnum in the array
                }
                $i++;
            }
            // Step 2: Check for duplicate reqnum values in the array
            $reqnum_counts = array_count_values($reqnums); // Count occurrences of each reqnum
            $duplicate_reqnums = array_filter($reqnum_counts, function ($count) {
                return $count > 1; // Filter to keep only duplicates (where count > 1)
            });
            if (!empty($duplicate_reqnums)) {
                // Step 3: If duplicates are found, show an error and exit
                $duplicate_list = implode(", ", array_keys($duplicate_reqnums)); // List of duplicate reqnums
                unlink($upload_path);
                echo json_encode(['status' => 'error', 'message' => "Duplicate request numbers found: $duplicate_list"]);
                exit;
            }
            //------------------------------------------duplicate check in excel ----------------------
            // Check duplicate transactions inside Excel
                $duplicateKeys = [];
                $i = 2;

                while ($i <= $rows) {
                    $rowEmpty = true;
                    for ($col = 1; $col <= $cols; $col++) {
                        if (trim($data->val($i, $col, $sheet_index)) !== '') {
                            $rowEmpty = false;
                            break;
                        }
                    }
                    if ($rowEmpty) {
                        $i++;
                        continue;
                    }
                    // ========== MANDATORY FIELD VALIDATION ========== add by rani
                    $requiredFields = [1 => 'Transaction Date',4 => 'Amount Type', 5 => 'Amount', 6 => 'Payee Name',7 => 'Description',8 => 'Reference',9 => 'Closing Balance'];
                    $missingFields = [];

                    foreach ($requiredFields as $column => $fieldName) {
                        $cellValue = trim((string)$data->val($i, $column, $sheet_index));
                        if ($cellValue === '') {
                            $missingFields[] = $fieldName;
                        }
                    }

                    if (!empty($missingFields)) {
                        $invalid++;
                        $error_details[] = "Row $i: The following fields are mandatory: "
                            . implode(', ', $missingFields) . ".";

                        $i++;
                        continue;
                    }

                    // ========== END MANDATORY FIELD VALIDATION ==========
                    // ========== AMOUNT NUMERIC VALIDATION ==========add by rani

                    $amount_raw = trim((string)$data->val($i, 5, $sheet_index));
                    $amount_clean = str_replace([',', ' '], '', $amount_raw);

                    if (!preg_match('/^\d+(\.\d{1,2})?$/', $amount_clean)) {
                        $invalid++;
                        $error_details[] = "Row $i: Invalid Amount '$amount_raw'. Please enter a valid numeric Amount.";
                        $i++;
                        continue;
                    }

                    $reqamount = $amount_clean;
                    // ========== CLOSING BALANCE NUMERIC VALIDATION ==========add by rani

                    $closing_balance_raw = trim((string)$data->val($i, 9, $sheet_index));
                    if (!preg_match('/^-?\d+(\.\d+)?$/', $closing_balance_raw)) {
                        $invalid++;
                        $error_details[] = "Row $i: Invalid Closing Balance '$closing_balance_raw'. Please enter a valid numeric Closing Balance.";
                        $i++;
                        continue;
                    }
                    $closing_balance = $closing_balance_raw;

                    // ========== END CLOSING BALANCE VALIDATION ========== 
                    $transaction_date = trim($data->val($i, 1, $sheet_index)); // Date
                    $amount           = preg_replace('/[^\d.]/', '', $data->val($i, 5, $sheet_index)); // Amount
                    $reference        = trim($data->val($i, 8, $sheet_index)); // Reference No
                    $type             = strtoupper(trim($data->val($i, 4, $sheet_index))); // Debit/Credit
                    $description      = trim($data->val($i, 7, $sheet_index)); // Description
                    //======================= Restrict SIELZ in Description or Reference
                    $selected_bank_account = trim($bnkaccntnum);
                    $restricted_accounts = ['61500500000028','61500200000013'];

                    if (in_array($selected_bank_account, $restricted_accounts, true) && strtoupper(trim($type)) === 'CREDIT' &&
                        (stripos($description, 'SIELZ') !== false || stripos($reference, 'SIELZ') !== false)
                    ) {
                        $invalid++;
                        $error_details[] = "Row $i: 'SIELZ' is not allowed for Bank Account Number '$selected_bank_account'. Please remove this row and try again.";
                    }
                    
                    //====================Duplicate transaction====================================
                    $duplicateKeys = [];
                    $duplicateGroups = [];
                    $excelDuplicateCounts = [];

                    $sheet_index = 0;
                    for ($i = 2; $i <= $rows; $i++) {
                        $rowEmpty = true;
                        for ($col = 1; $col <= $cols; $col++) {
                            if (trim((string)$data->val($i, $col, $sheet_index)) !== '') {
                                $rowEmpty = false;
                                break;
                            }
                        }

                        if ($rowEmpty) {
                            continue;
                        }
                        $transaction_date = trim((string)$data->val($i, 1, $sheet_index));
                        $amount      = preg_replace('/[\s,]+/','',trim((string)$data->val($i, 5, $sheet_index)));
                        $reference   = trim((string)$data->val($i, 8, $sheet_index));
                        $type        = strtoupper(trim((string)$data->val($i, 4, $sheet_index)));
                        $description = trim((string)$data->val($i, 7, $sheet_index));

                        // Preserve your existing SIELZ restriction.
                        $restricted_accounts = ['61500500000028','61500200000013'];
                        if (
                            in_array(trim($bnkaccntnum), $restricted_accounts, true) &&
                            $type === 'CREDIT' &&
                            (stripos($description, 'SIELZ') !== false || stripos($reference, 'SIELZ') !== false)
                        ) {
                            $invalid++;
                            $error_details[] = "Row $i: 'SIELZ' is not allowed for Bank Account Number '" . trim($bnkaccntnum) . "'. Please remove this row and try again.";
                        }

                        $normalizedDate = strtolower(trim($transaction_date));

                        if (preg_match('/^(\d{2})-(\d{2})-(\d{4})$/', $transaction_date, $matches)
                            && checkdate((int)$matches[2], (int)$matches[1], (int)$matches[3])) {
                            $normalizedDate = $matches[3] . '-' . $matches[2] . '-' . $matches[1];
                        }
                        $normalizedAmount      = is_numeric($amount)? number_format((float)$amount, 2, '.', ''): $amount;
                        $normalizedDescription = strtolower(trim($description));
                        $normalizedReference   = strtolower(preg_replace('/\s+/', '', $reference));
                        $normalizedType        = strtolower(trim($type));
                        $duplicateKey         = json_encode([
                            trim($bnkaccntnum),$normalizedDate, $normalizedAmount, $normalizedType,$normalizedReference,$normalizedDescription
                        ]);

                        $excelDuplicateCounts[$duplicateKey] =
                            ($excelDuplicateCounts[$duplicateKey] ?? 0) + 1;

                        if (!isset($duplicateKeys[$duplicateKey])) {
                            $duplicateKeys[$duplicateKey] = [];
                            $duplicateGroups[$duplicateKey] = [
                                'date'       => $transaction_date,
                                'amount'     => $normalizedAmount,
                                'description'=> $description,
                                'reference'  => $reference,
                                'type'       => $type
                            ];
                        }
                        $duplicateKeys[$duplicateKey][] = $i;
                    }

                    // Collect ALL duplicate groups.
                    $allExcelDuplicates = [];
                    foreach ($duplicateKeys as $duplicateKey => $matchingRows) {
                        if (count($matchingRows) < 2) {
                            continue;
                        }
                        $details = $duplicateGroups[$duplicateKey];
                        $allExcelDuplicates[] = [
                            'rows'        => $matchingRows,
                            'date'        => $details['date'],
                            'amount'      => $details['amount'],
                            'description' => $details['description'],
                            'reference'   => $details['reference'],
                            'type'        => $details['type']
                        ];
                    }

                    // Return all duplicate groups in one response.
                    if (!$duplicate_confirmed && !empty($allExcelDuplicates)) {
                        if (isset($upload_path) && file_exists($upload_path)) {
                            unlink($upload_path);
                        }
                        echo json_encode([
                            'status'                => 'confirm_duplicate',
                            'duplicate_type'        => 'excel',
                            'duplicate_group_count' => count($allExcelDuplicates),
                            'duplicates'            => $allExcelDuplicates,
                            'message'               => count($allExcelDuplicates) . ' duplicate group(s) found in the Excel file.',
                            'confirm_text'          => 'Continue Anyway',
                            'cancel_text'           => 'Cancel Upload'
                        ]);
                        exit;
                    }
                   
                }

            ///-------------------------------------------------------------------------------
            // Step 4: Proceed with the rest of the validation and database insertion
            $i = 2; // Reset the row index to loop through the rows again
            while ($i <= $rows) {
                $rowEmpty = true;
                for ($col = 1; $col <= $cols; $col++) {
                    if (trim($data->val($i, $col, $sheet_index)) !== '') {
                        $rowEmpty = false;
                        break;
                    }
                }
                if ($rowEmpty) {
                    $i++;
                    continue;
                }
                //$transac_dt = date("Y-m-d", strtotime($data->val($i, 1, $sheet_index))); // Transaction Date
                $transaction_date_raw = trim($data->val($i, 1, $sheet_index));
                // Strict dd-mm-yyyy validation: only allow exactly two digits for day, two for month, four for year
                if (!preg_match('/^\d{2}-\d{2}-\d{4}$/', $transaction_date_raw)) {
                    $invalid++;
                    $error_details[] = "Row $i: Invalid date format '$transaction_date_raw'. Only dd-mm-yyyy is allowed.";
                    $i++;
                    continue;
                }
                // Now safely parse if it’s in correct format
                $transac_dt = date("Y-m-d", strtotime($transaction_date_raw));
                $reqnum     = $data->val($i, 2, $sheet_index); // Request Number
                // Convert the transaction date to a timestamp for comparison
                $cutoff_date      = strtotime("2024-01-01");
                $tran_type        = trim($data->val($i, 4, $sheet_index));
                $transactyp       = ucfirst(strtolower($tran_type));
                $req_str          = preg_replace('/[^a-z-\/ ]/i', '', $reqnum);
                $reqamount        = $data->val($i, 5, $sheet_index);
                $reqamount        = preg_replace('/[^\d.]/', '', $reqamount);
                $referencenumber  = $data->val($i, 8, $sheet_index);
                $transaction_date = $data->val($i, 1, $sheet_index);

                //==================rani========= Closing Balance - Excel Column =========================
                $closing_balance_raw = trim($data->val($i, 9, $sheet_index));
                if ($closing_balance_raw === '') {
                    $invalid++;
                    $error_details[] = "Row $i: Closing Balance is mandatory. Please enter the Closing Balance in Excel Column 9.";
                } elseif (!preg_match('/^-?\d+(\.\d+)?$/', $closing_balance_raw)) {
                    $invalid++;
                    $error_details[] = "Row $i: Invalid Closing Balance '$closing_balance_raw'. Please enter a valid numeric Closing Balance.";
                } else {
                    $closing_balance = $closing_balance_raw;
                }
                
                //================account number chcek in excel=====================
                // $restricted_credit_accounts = ['61500500000028','61500200000013'];
                // if (
                //     strtoupper($tran_type) === 'CREDIT' &&
                //     in_array(trim($bnkaccntnum), $restricted_credit_accounts, true)
                // ) {
                //     $invalid++;
                //     $error_details[] = "Row $i: Credit transaction is not allowed for Bank Account Number '$bnkaccntnum'.";
                // }
                //======================================================
                if ($reqnum != '') {
                    if ($req_str == "E/PR") {
                        $prnumqr = mysqli_query($con, "SELECT `id` FROM `exp_payment_request` WHERE `req_no` = '" . $reqnum . "' AND `is_approve_show`='1' AND bank_payment_sts = '1' AND `total_amount` = '" . $reqamount . "'");
                        $onlinepay = mysqli_query($con, "SELECT `id` FROM `exp_payment_request` WHERE `req_no` = '" . $reqnum . "' AND `payment_status`= '2'");
                    } elseif ($req_str == "SASHP/") {
                        $prnumqr = mysqli_query($con, "SELECT hr_employee_salary_processing.`f_appr`, hr_employee_salary_report.`unique_id`, hr_employee_salary_report.`req_id` FROM hr_employee_salary_processing JOIN hr_employee_salary_report ON hr_employee_salary_processing.`id` = hr_employee_salary_report.`unique_id` WHERE hr_employee_salary_processing.`f_appr` = '3' AND hr_employee_salary_report.`req_id` LIKE '%$reqnum%'");
                        $onlinepay = mysqli_query($con, "SELECT `id` FROM `hr_employee_salary_report` WHERE `req_no` = '" . $reqnum . "' AND `payment_status`='2'");
                    } elseif ($req_str == "CHQREQ-") {
                        $prnumqr = mysqli_query($con, "SELECT `id` FROM `chq_rqentry` x WHERE `chquniqnm` LIKE '%$reqnum%' AND x.`aprvl_status`='3' AND amount = '" . $reqamount . "' ");
                    } elseif ($req_str == "V/PR" || $req_str == "T/PR" || $req_str == "G/PR" || $req_str == "W/PR" || $req_str == "C/PR" || $req_str == "O/PR" || $req_str == "OP/PR" || $req_str == "CH/PR") {
                        $prnumqr = mysqli_query($con, "SELECT `id` FROM `fin_all_pay_request` WHERE `pr_num` = '" . $reqnum . "' AND payreq_status = '1' AND bank_payment_sts = '1'  AND `payreq_amt` = '" . $reqamount . "'");
                        $onlinepay = mysqli_query($con, "SELECT `id` FROM `fin_all_pay_request` WHERE `pr_num` = '" . $reqnum . "' AND `payment_status`='2'");
                    } elseif ($req_str == "R/PR") {
                        $prnumqr = mysqli_query($con, "SELECT frnt.`id` FROM `fin_all_pay_request` fall LEFT JOIN `fin_payment_request_rent_details` frnt ON fall.pay_request_id = frnt.payreq_id WHERE frnt.`rnt_rqst_num` = '" . $reqnum . "' AND fall.payreq_status = '1' AND frnt.rnt_bank_payment_sts = '1' AND frnt.`rate` = '" . $reqamount . "'");
                        $onlinepay = mysqli_query($con, "SELECT `id` FROM `fin_payment_request_rent_details` WHERE `rnt_rqst_num` = '" . $reqnum . "' AND `payment_status`='2'");
                    } elseif ($req_str == "S/PR" || $req_str == "ST/PR" || $req_str == "SPR/") {
                        $prnumqr = mysqli_query($con, "SELECT `id` FROM `fin_all_pay_request` WHERE `pr_num` LIKE '%$reqnum%' AND payreq_status = '1' AND bank_payment_sts = '1'  AND `payreq_amt` = '" . $reqamount . "'");
                        $onlinepay = mysqli_query($con, "SELECT `id` FROM `fin_all_pay_request` WHERE `pr_num` LIKE '%$reqnum%' AND `payment_status`='2'");
                    } elseif ($req_str == "DISCREQ") {
                        $prnumqr = mysqli_query($con, "SELECT frd.`id` FROM `fin_rxil_discounting` frd LEFT JOIN fin_rxil_bankerupdate bnk ON frd.id = bnk.request_no WHERE frd.status = '1' AND bnk.status = '1' AND frd.`discount_req_no` = '$reqnum' AND frd.request_amount = '" . $reqamount . "'");
                        $onlinepay = 0;
                    }elseif ($req_str == "B-O-") {
                        $prnumqr = mysqli_query($con, "SELECT x.id FROM `hr_bonus_emp_list` x INNER JOIN `hr_bonus_request` y ON x.`ebr_id`=y.`id` WHERE y.b_status='1' AND x.`emp_sl_id`='$reqnum' AND x.`bns_amt`='$reqamount'");
                        $onlinepay = mysqli_query($con, "SELECT `id` FROM `hr_bonus_emp_list` WHERE `emp_sl_id` = '" . $reqnum . "' AND `payment_status`='2'");
                    }elseif ($req_str == "FFS/") {
                        $prnumqr = mysqli_query($con, "SELECT ffs.id  FROM hr_fnf_settlements ffs  WHERE ffs.settlement_unique_id = '$reqnum'   AND ffs.settlement_app_status = '1'   AND ffs.final_amount = '$reqamount'   AND NOT EXISTS (SELECT 1  FROM fin_payment_entry f  WHERE f.preqnum = ffs.settlement_unique_id  AND f.preqnum != '')");
                        $onlinepay = 0;
                    }elseif ($req_str == "Pcash/") {
                        $prnumqr = mysqli_query($con, "SELECT pc.id  FROM fin_patty_cash_request pc  WHERE pc.unique_id = '$reqnum'   AND pc.patty_pay_appr_status = '1'   AND pc.req_amount = '$reqamount'   AND NOT EXISTS (SELECT 1  FROM fin_payment_entry f  WHERE f.preqnum = pc.unique_id  AND f.preqnum != '')");
                        $onlinepay = 0;
                    } else {
                        $invalid += 1;
                        $error_details[] = "Row $i: Request number '$reqnum' Is Invalid.";
                    }
                    if (mysqli_num_rows($prnumqr) == 0) {
                        $invalid += 1;
                        $error_details[] = "Row $i: Request number '$reqnum' does not exist or is not yet approved or amount is not matched with request amount. Please Check!";
                    } elseif (mysqli_num_rows($onlinepay) > 0) {
                        $invalid += 1;
                        $error_details[] = "Row $i: Online payment process initiated for Request Number '$reqnum'. Please Check!";
                    } else {
                        // $prere_check = mysqli_query($con, "SELECT t1.id AS detailsid,t1.preview_id,t2.id AS preid,t2.is_approved FROM fin_statement_details t1 JOIN fin_statement_preview t2 ON t1.preview_id = t2.id WHERE t2.is_approved != '2' AND t1.pr_num = '" . $reqnum . "'");
                        // $refer_check = mysqli_query($con, "SELECT t1.id AS detailsid,t1.preview_id,t2.id AS preid,t2.is_approved FROM fin_statement_details t1 JOIN fin_statement_preview t2 ON t1.preview_id = t2.id WHERE t2.is_approved != '2' AND t1.reference LIKE '" . $referencenumber . "' AND t1.transac_dt = '" . $transac_dt . "' AND t1.transac_amt = '" . $reqamount . "'");
                        $prere_check = mysqli_query($con, "SELECT t1.id AS detailsid,t1.preview_id,t2.id AS preid,t2.is_approved FROM fin_statement_details t1 JOIN fin_statement_preview t2 ON t1.preview_id = t2.id WHERE t2.is_approved NOT IN ('2','6') AND t1.pr_num = '" . $reqnum . "'");
                        $refer_check = mysqli_query($con, "SELECT t1.id AS detailsid,t1.preview_id,t2.id AS preid,t2.is_approved FROM fin_statement_details t1 JOIN fin_statement_preview t2 ON t1.preview_id = t2.id WHERE t2.is_approved NOT IN ('2','6') AND t1.reference = '" . $referencenumber . "' AND t1.transac_dt = '" . $transac_dt . "' AND t1.transac_amt = '" . $reqamount . "'");
                        if (mysqli_num_rows($prere_check) != 0) {
                            $invalid += 1;
                            $error_details[] = "Row $i: Request number '$reqnum' is already imported";
                        } 
                        // else if (mysqli_num_rows($refer_check) != 0) {
                        //     $invalid += 1;
                        //     //$error_details[] = "Row $i: Reference number '$referencenumber' is already imported And approved with same transaction date '$transac_dt' and same transaction amount '$reqamount'.";
                        // }
                        else {
                            $nmbr = preg_replace('/[^0-9]/', '', $reqnum); // Extracts integer numbers from a string
                            $req_str = preg_replace('/[^a-z-\/ ]/i', '', $reqnum); // Extracts string from another string contained with integer numbers

                            if ($nmbr == '' || $nmbr == '0') {
                                $err += 1;
                                $error_details[] = "Row $i: Request number '$reqnum' contains invalid numeric part.";
                            } else {
                                $req_format = array("S/PR", "ST/PR", "V/PR", "T/PR", "G/PR", "W/PR", "C/PR", "R/PR", "O/PR", "OP/PR", "E/PR", "SASHP/", "CHQREQ-", "DISCREQ","B-O-","Pcash/");
                                if (!in_array($req_str, $req_format)) {
                                    $err += 1;
                                    $error_details[] = "Row $i: Request number '$reqnum' has an invalid format.";
                                }
                            }
                        }
                    }
                } 
                elseif ($reqnum == '') {
                    $import_ref = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE `reference` LIKE '" . $referencenumber . "' AND transac_dt = '" . $transac_dt . "' AND transac_amt = '" . $reqamount . "' AND transac_type = '" . $transactyp . "' ");
                    $refer_check = mysqli_query($con, "SELECT t1.id AS detailsid,t1.preview_id,t2.id AS preid,t2.is_approved FROM fin_statement_details t1 JOIN fin_statement_preview t2 ON t1.preview_id = t2.id WHERE t2.is_approved NOT IN ('2','6') AND t1.reference LIKE '" . $referencenumber . "' AND t1.transac_dt = '" . $transac_dt . "' AND t1.transac_amt = '" . $reqamount . "' AND t1.transac_type = '" . $transactyp . "' ");
                    // if (mysqli_num_rows($refer_check) != 0) {
                    //     $invalid += 1;
                    //     $error_details[] = "Row $i: Reference number '" . $referencenumber . "' is already imported with same transaction date '$transac_dt' , same transaction amount '$reqamount' and same Amount Type '$transactyp'.Please change that";
                    // } else if (mysqli_num_rows($import_ref) != 0) {
                    //     $invalid += 1;
                    //     $error_details[] = "Row $i: Reference number '" . $referencenumber . "' is already Uploaded AND approved with same transaction date '$transac_dt' and same transaction amount '" . $reqamount . "' and same Amount Type '" . $transactyp . "' .";
                    // } 
                    // else {
                    //     $invalid = 0;
                    // }
                }
                if (!in_array(strtoupper($tran_type), ['DEBIT', 'CREDIT'])) {
                    $invalid += 1;
                    $error_details[] = "Transaction Type should be either DEBIT or CREDIT";
                }
                $i++;
            }
            if ($invalid > 0 || $err > 0) {
                $first_error_message = isset($error_details[0]) ? $error_details[0] : '';
                $escaped_error_message = addslashes($first_error_message);  // Escape quotes, backslashes for JS
                unlink($upload_path);
                echo json_encode(['status' => 'error', 'message' => "Sheet cannot be uploaded due to the following error: $escaped_error_message"]);
                exit;
            } else {
                // ================= DATABASE DUPLICATE CHECK =================
                $dbDuplicates = [];
                if (!$db_duplicate_confirmed) {
                        
                        $sheet_index = 0;
                        for ($i = 2; $i <= $rows; $i++) {
                            // Read transaction details from Excel.
                            $transaction_date = trim((string)$data->val($i, 1, $sheet_index));
                            $amountRaw        = $data->val($i, 5, $sheet_index);
                            $type             = trim((string)$data->val($i, 4, $sheet_index));
                            $description      = trim((string)$data->val($i, 7, $sheet_index));
                            $reference        = trim((string)$data->val($i, 8, $sheet_index));
                            $amount           = preg_replace('/[\s,]+/', '', trim((string)$amountRaw));

                            $innerTransDt = '';
                            $innerParts = explode('-', $transaction_date);
                            if (count($innerParts) === 3 &&
                                preg_match('/^\d{2}-\d{2}-\d{4}$/', $transaction_date) &&
                                checkdate((int)$innerParts[1], (int)$innerParts[0], (int)$innerParts[2])) {
                                $innerTransDt = $innerParts[2].'-'.$innerParts[1].'-'.$innerParts[0];
                            }

                            if ($innerTransDt  === '' || $amount === '') {
                                continue;
                            }
                            $accountEsc = mysqli_real_escape_string($con, $selected_bank_account);
                            $dateEsc    = mysqli_real_escape_string($con, $innerTransDt);
                            
                            $amountEsc  = mysqli_real_escape_string($con, $amount);
                            $typeEsc    = mysqli_real_escape_string($con, $type);
                            $refEsc     = mysqli_real_escape_string($con, $reference);
                            $descEsc    = mysqli_real_escape_string($con, $description);

            
                            $sql = "SELECT d.id
                                FROM fin_statement_details d
                                INNER JOIN fin_statement_preview p ON d.preview_id = p.id
                                WHERE p.bank_account_number = '$accountEsc'
                                AND d.transac_dt = '$dateEsc'
                                AND d.transac_amt = '$amountEsc'
                                AND LOWER(TRIM(d.transac_type)) = LOWER(TRIM('$typeEsc'))
                                AND LOWER(REPLACE(TRIM(d.reference), ' ', '')) = LOWER(REPLACE(TRIM('$refEsc'), ' ', ''))
                                AND LOWER(TRIM(d.dscrptn)) = LOWER(TRIM('$descEsc'))
                                AND p.is_approved NOT IN ('2', '6') ORDER BY d.id ASC";

                            $result = mysqli_query($con, $sql);
                            if (!$result) {
                                if (isset($upload_path) && file_exists($upload_path)) {
                                    unlink($upload_path);
                                }

                                echo json_encode([
                                    'status' => 'error',
                                    'message' => 'Unable to check duplicate transactions in the database.'
                                ]);
                                exit;
                            }

                            // Collect every matching database record.
                            while ($row = mysqli_fetch_assoc($result)) {
                                  error_log("Matched database ID: " . $row['id']);
                                $dbDuplicates[] = [
                                    'excel_row'  => $i,
                                    'database_id' => $row['id'],
                                    'date'        => $dateEsc,
                                    'amount'      => $amount,
                                    'description' => $description,
                                    'reference'   => $reference,
                                    'type'        => $type
                                ];
                            }
                        }

                        // Return all database duplicates in one response.
                        if (!empty($dbDuplicates)) {
                            if (isset($upload_path) && file_exists($upload_path)) {
                                unlink($upload_path);
                            }
                            echo json_encode([
                                'status'         => 'confirm_duplicate',
                                'duplicate_type' => 'database',
                                'duplicate_count'=> count($dbDuplicates),
                                'duplicates'     => $dbDuplicates,
                                'message'        => count($dbDuplicates) . ' matching transaction record(s) already exist in the database.',
                                'confirm_text'   => 'Continue Anyway',
                                'cancel_text'    => 'Cancel Upload'
                            ]);
                            exit;
                        }
                    }
                //================ DATABASE DUPLICATE STATUS CHECK =================
                // Begin Transaction
                mysqli_begin_transaction($con);
                try {
                    //$prvwqr = mysqli_query($con, "INSERT INTO `fin_statement_preview` (`orgnstn_id`, `bnkacc_id`, `upload_by`, `upload_dt`, `is_approved`, `status`,`upload_file`) VALUES ('$orgpdfrm', '$bnkaccnt', '$empid', '$created_on', '0', '1','$sanitized_file')");
                    $prvwqr = mysqli_query($con, "INSERT INTO `fin_statement_preview` (`orgnstn_id`, `bnkacc_id`, `bank_account_number`, `upload_by`, `upload_dt`, `is_approved`, `status`,`upload_file`) VALUES ('$orgpdfrm', '$bnkaccnt', '$selected_bank_account', '$empid', '$created_on', '0', '1','$sanitized_file')");
                    if (!$prvwqr) {
                        throw new Exception("Failed to insert into preview table.");
                    }
                    $prvw_last_id = mysqli_insert_id($con);
                    for ($r = 2; $r <= $rows; $r++) {
                        $rowEmpty = true;
                        for ($col = 1; $col <= $cols; $col++) {
                            if (trim($data->val($r, $col, $sheet_index)) !== '') {
                                $rowEmpty = false;
                                break;
                            }
                        }
                        if ($rowEmpty) {
                            continue;
                        }
                        //$transac_dt = date("Y-m-d", strtotime($data->val($r, 1, $sheet_index)));
                        $transaction_date_raw = trim($data->val($r, 1, $sheet_index));
                        // Now safely parse if it’s in correct format
                        $transac_dt  = date("Y-m-d", strtotime($transaction_date_raw));
                        $tmp_pr      = $data->val($r, 2, $sheet_index);
                        $pr_num      = ($tmp_pr != '') ? str_replace(" ", "", $tmp_pr) : $tmp_pr;
                        $account_num = $data->val($r, 3, $sheet_index);
                        $transactyp  = ucfirst(strtolower($data->val($r, 4, $sheet_index)));
                        $tramt       = $data->val($r, 5, $sheet_index);
                        
                        // Remove *, commas, spaces, and other unwanted characters
                        $transac_amt = preg_replace('/[^0-9.]/', '', trim((string)$tramt));
                        if ($transac_amt === '' || !is_numeric($transac_amt)) {
                            die("Invalid transaction amount in Excel row " . $r);
                        }
                        $trns_amt = mysqli_real_escape_string($con, $transac_amt);
                        
                        
                        if ($transactyp == "Credit") {
                            $transac_type = "Money In";
                        } elseif ($transactyp == "Debit") {
                            $transac_type = "Money Out";
                        }
                        $payee_name = $data->val($r, 6, $sheet_index);
                        $dscrptn    = $data->val($r, 7, $sheet_index);
                        $reference  = $data->val($r, 8, $sheet_index);

                        // rani closing balance 
                        $closing_balance = $data->val($r, 9, $sheet_index);
                        $closing_balance = preg_replace("/[^0-9.\-]/", "", $closing_balance);
                        // close 


                        $preview_id = mysqli_real_escape_string($con, addslashes($prvw_last_id));
                        $trans_dt   = mysqli_real_escape_string($con, addslashes($transac_dt));
                        $prnum      = mysqli_real_escape_string($con, addslashes($pr_num));
                        $accnum     = mysqli_real_escape_string($con, addslashes($account_num));
                        $trns_typ   = mysqli_real_escape_string($con, addslashes($transactyp));
                        $trns_amt   = mysqli_real_escape_string($con, addslashes($transac_amt));
                        $payeenm    = mysqli_real_escape_string($con, addslashes($payee_name));
                        $desc       = mysqli_real_escape_string($con, addslashes($dscrptn));
                        $refer      = mysqli_real_escape_string($con, addslashes($reference));
                        $closing_bal = mysqli_real_escape_string($con, addslashes($closing_balance)); //rani
                        
                        $dateParts = explode('-', $transaction_date_raw);
                        if (!preg_match('/^\d{2}-\d{2}-\d{4}$/', $transaction_date_raw) ||
                            !checkdate((int)$dateParts[1], (int)$dateParts[0], (int)$dateParts[2])
                        ) {
                            throw new Exception("Row $r: Invalid transaction date '$transaction_date_raw'. Expected dd-mm-yyyy.");
                        }
                        $trans_dt = $dateParts[2] . '-' . $dateParts[1] . '-' . $dateParts[0];

                        if (!empty($trans_dt) && isset($trans_dt) && $trans_dt != "1970-01-01" && $trans_dt != '' && $trns_typ != '' && $trns_amt != '' && $closing_bal != '') {

                            $normalizedDate        = trim($trans_dt);
                            $normalizedAmount      = number_format((float)str_replace([',', ' '], '', $trns_amt),2,'.', '');
                            $normalizedType        = strtolower(trim($transactyp));
                            $normalizedReference   = strtolower(preg_replace('/\s+/', '', $reference));
                            $normalizedDescription = strtolower(trim($dscrptn));
    
                            // Check whether this row is repeated in the uploaded Excel file
                            $currentKey = json_encode([trim($selected_bank_account),$normalizedDate,$normalizedAmount,$normalizedType,$normalizedReference,$normalizedDescription]);
                            $existsInExcel = (isset($excelDuplicateCounts[$currentKey]) &&$excelDuplicateCounts[$currentKey] > 1);
                            $accountEsc        = mysqli_real_escape_string($con,$selected_bank_account);
                            $dateEsc           = mysqli_real_escape_string($con, $trans_dt);
                            $amountEsc         = mysqli_real_escape_string($con, $trns_amt);
                            $typeEsc           = mysqli_real_escape_string($con, $transactyp);
                            $referenceEsc      = mysqli_real_escape_string($con, $reference);
                            $descriptionEsc    = mysqli_real_escape_string($con, $dscrptn);
                            $currentPreviewEsc = (int)$prvw_last_id;
                            $existsInDatabase  = false;
    
                            $dbCheckSql = "SELECT d.id
                                FROM fin_statement_details d
                                INNER JOIN fin_statement_preview p ON p.id = d.preview_id
                                WHERE p.bank_account_number = '$accountEsc'
                                AND p.id <> $currentPreviewEsc
                                AND d.transac_dt = '$dateEsc'
                                AND CAST(d.transac_amt AS DECIMAL(20,2)) = CAST('$amountEsc' AS DECIMAL(20,2))
                                AND LOWER(TRIM(d.transac_type)) = LOWER(TRIM('$typeEsc'))
                                AND LOWER(REPLACE(TRIM(d.reference), ' ', '')) = LOWER(REPLACE(TRIM('$referenceEsc'), ' ', ''))
                                AND LOWER(TRIM(d.dscrptn)) = LOWER(TRIM('$descriptionEsc'))
                                AND p.is_approved NOT IN ('2', '6') LIMIT 1";
    
                            $dbCheckResult = mysqli_query($con, $dbCheckSql);
                            if (!$dbCheckResult) {
                                throw new Exception(
                                    'Database duplicate check failed: ' . mysqli_error($con)
                                );
                            }
                            $existsInDatabase = mysqli_num_rows($dbCheckResult) > 0;
                            if ($existsInDatabase && $existsInExcel) {
                                $duplicate_type = '3';
                            } elseif ($existsInDatabase) {
                                $duplicate_type = '1';
                            } elseif ($existsInExcel) {
                                $duplicate_type = '2';
                            } else {
                                $duplicate_type = '0';
                            }
                            $duplicateTypeEsc = mysqli_real_escape_string($con,$duplicate_type);
    
                            /* ===== END DUPLICATE TYPE CHECK ===== */

                            $imprtqr = mysqli_query($con, "INSERT INTO `fin_statement_details` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`, `dscrptn`, `reference`, `closing_balance`,`duplicate_type`) VALUES ('$preview_id','$trans_dt','$prnum', '$accnum', '$trns_typ', '$trns_amt', '$payeenm', '$desc', '$refer', '$closing_bal','$duplicate_type')");
                            if (!$imprtqr) {
                                throw new Exception("Failed to insert into fin_statement_details table.");
                            }
                        }
                    }
                    $reqdt = date('Y-m-d H:i:s');
                    $ipaddress = $_SERVER['REMOTE_ADDR'];
                    $last_id = $prvw_last_id;
                    $msg_trans = "Statement imported successfully.";
                    $insertAprvlQry = "INSERT INTO `bnkimp_req_aprvl_msg`(`request_id`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `req_status`,`stat_msg_by`, `created_on`,`ipaddress`)
                VALUES('$last_id', '$msg_trans', '0', 'Raised', '0', '$empid','$reqdt','$ipaddress')";
                    if (!$insertAprvlQry) {
                        throw new Exception("Failed to insert into history table.");
                    }
                    $insertAprvl = mysqli_query($con, $insertAprvlQry);
                    $deptid      = getdeptid($con, $empid);
                    $url         = 'finance/bankassign/mngbankacc.php';
                    $menuid      = getMenuById($con, $url);
                    $stage_no    = 0;
                    $status      = 0;
                    $employeeid  = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '', $empid);
                    $notificationmsg = "Bank statement uploaded by " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_id, "Bank Import", '', '', $employeeid, "finance/bankassign/mngimprtstmnt.php", '');
                    mysqli_commit($con);
                    echo json_encode(['status' => 'success', 'message' => 'Bank statement uploaded successfully.']);
                    exit;
                } catch (Exception $e) {
                    mysqli_rollback($con);
                    $errorMessage = $e->getMessage();
                    // Duplicate confirmation required
                    if (strpos($errorMessage, 'CONFIRM_DUPLICATE:') === 0) {
                        echo json_encode([
                            'status' => 'confirm_duplicate',
                            'message' => substr(
                                $errorMessage,
                                strlen('CONFIRM_DUPLICATE:')
                            )
                        ]);

                        exit;
                    }
                    // Normal errors: clean up the uploaded file
                    if (isset($upload_path) && file_exists($upload_path)) {
                        unlink($upload_path);
                    }
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Transaction failed: ' . $errorMessage
                    ]);
                    exit;
                }
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => "File Upload Failed"]);
            exit;
        }
    }
}
