<?php // Test file by Sreedhar & Jitendra [do not delete]
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../workflownotif.php');
require_once('../../finance/dbFun.php');
$db = new Dbfun($con);

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$createdDate = date('Y-m-d');
$createdDateTime = date('Y-m-d H:i:s');
$user_ip = $_SERVER['REMOTE_ADDR'];
$sessionid = $_SESSION['ERP_SESS_ID'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];
$modify_by = $sessionid;



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'NewJournlExpEntry') {
    mysqli_begin_transaction($con);
    try {

        // Get Employee Data
        $empcode = "SELECT x.id AS empID,x.position as desig, y.fullname AS name,d.dept_name,x.employee_id  FROM hr_employee_service_register x  JOIN mstr_emp y ON x.emp_name = y.id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id = 0 AND y.status = '1' AND y.id = '$sessionid'  UNION  SELECT x.id AS empID,x.position as desig, x.emp_name AS name,d.dept_name,x.employee_id  FROM hr_employee_service_register x  JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id <> 0 AND y.status = '1' AND y.id = '$sessionid'";
        $empcodequery = mysqli_query($con, $empcode);
        $empcodedata = mysqli_fetch_object($empcodequery);
        $employee_id = $empcodedata ? $empcodedata->employee_id : 'NA';

        // Get Approval Details
        $res = mysqli_query($con, "SELECT prj_co,dept_head,emp_type FROM mstr_emp_type WHERE emp_id='$sessionid' AND status='1'");
        $apprvl_stg = '';
        $frstapprvr = '';
        $emp_type = '';
        if (mysqli_num_rows($res) > 0) {
            $row = mysqli_fetch_object($res);
            $prj_co = $row->prj_co;
            $dept_head = $row->dept_head;
            $emp_type = $row->emp_type;
            $frstapprvr = ($prj_co == 0) ? $dept_head : $prj_co;
        }
        $apprvl_stg = ($prj_co == 0) ? 2 : 1;


        $prjNm = $_POST['prjNm'] ?? '';
        $spjNm = $_POST['spjNm'] ?? '';
        $bmsnm = $_POST['bmsnm'] ?? '';
        $org = $_POST['org'] ?? '';
        $description = mysqli_real_escape_string($con, $_POST['description'] ?? '');
        $expenseTotalAmount = $_POST['expenseTotalAmount'] ?? 0;

        // === Validate required fields ===
        $missingFields = [];
        if ($emp_type == '') $missingFields[] = 'There is No employee Type is present';
        if (!$prjNm) $missingFields[] = 'Project Name';
        if (!$spjNm) $missingFields[] = 'Subproject Name';
        // if (!$bmsnm) $missingFields[] = 'Billing Milestone';
        if (!$org) $missingFields[] = 'Organisation';
        if (!$description) $missingFields[] = 'Description';
        if ($expenseTotalAmount <= 0) $missingFields[] = 'Expense Amount';
        if (!empty($missingFields)) {
            throw new Exception("Missing or invalid fields: " . implode(', ', $missingFields));
        }

        // === Insert into main journal entry ===
        $insertQuery = "INSERT INTO exp_journal_entry (entered_by, entered_by_empcode,emptype,empprjcord,empdepthd, employee_name, enteredfor_empcode, project, subproject, billing_milestone, dt, apprvl_stg, created_by, created_on, organisation, msg, is_new) VALUES ('$sessionid', '$employee_id','$emp_type','$prj_co','$dept_head', '$sessionid', '$employee_id', '$prjNm', '$spjNm', '$bmsnm', '$createdDate', '$apprvl_stg', '$sessionid', '$createdDateTime', '$org', '$description', 1)";
        if (!mysqli_query($con, $insertQuery)) {
            throw new Exception("Main entry insert failed: " . mysqli_error($con));
        }
        $last_insert_id = mysqli_insert_id($con);

        $ref_no = "Exp-$last_insert_id";
        if (!mysqli_query($con, "UPDATE exp_journal_entry SET ref_no = '$ref_no' WHERE id = '$last_insert_id'")) {
            throw new Exception("Ref update failed: " . mysqli_error($con));
        }

        // === Approval Log ===
        $approvalQuery = "INSERT INTO exp_journal_approval_new (jrnl_id, emp_type, aprvl_msg, aprvl_ip, aprvl_stg, action, aprvl_id, created_on) VALUES ('$last_insert_id', '$emp_type', '$description', '$user_ip', 0, 'Raised', '$sessionid', '$createdDateTime')";
        if (!mysqli_query($con, $approvalQuery)) {
            throw new Exception("Approval insert failed: " . mysqli_error($con));
        }


        $rowsInserted = 0;
        $expenseTotalAmountServrSideCount = 0;

        $expenseHead    = array_values($_POST['expenseHead']    ?? []);
        $expenseHeadSub = array_values($_POST['expenseHeadSub'] ?? []);
        $expenseDate    = array_values($_POST['expenseDate']    ?? []);
        $expenseRemark  = array_values($_POST['expenseRemark']  ?? []);
        $amount         = array_values($_POST['amount']         ?? []);

        // Also re-index the $_FILES array structure
        $attachments_name     = isset($_FILES['attachment']['name']) ? array_values($_FILES['attachment']['name']) : [];
        $attachments_tmp_name = isset($_FILES['attachment']['tmp_name']) ? array_values($_FILES['attachment']['tmp_name']) : [];
        $attachments_size     = isset($_FILES['attachment']['size']) ? array_values($_FILES['attachment']['size']) : [];

        foreach ($expenseHead as $index => $head) {
            $subHead = $expenseHeadSub[$index] ?? '';
            $date    = $expenseDate[$index] ?? '';
            $remark  = $expenseRemark[$index] ?? '';
            $remark  = mysqli_real_escape_string($con, $remark);
            $amt     = $amount[$index] ?? 0;

            if (!empty($date)) {
                $dateTime = DateTime::createFromFormat('d-m-Y', $date);
                $date = $dateTime ? $dateTime->format('Y-m-d') : '';
            }

            if (empty($head) || $subHead === '' || empty($date) || empty($remark) || $amt <= 0) {
                throw new Exception("Incomplete or invalid data found in one of the expense rows. Please check all fields."); //date - " . $date. ' head - ' . $head . ' subhead' . $subHead . ' remark - ' . $remark . ' amt - ' . $amt
            }


            $expInsert = "INSERT INTO exp_journal_expenditure (journal_id, amount, expense_reasons, expense_reasons_subgroup, exp_dt, remark) VALUES ('$last_insert_id', '$amt', '$head', '$subHead', '$date', '$remark')";
            if (!mysqli_query($con, $expInsert)) {
                throw new Exception("Expenditure insert failed: " . mysqli_error($con));
            }
            $expenditureId = mysqli_insert_id($con);

            $expOrgInsert = "INSERT INTO exp_journal_expenditure_orginal (journal_id, amount, expense_reasons, expense_reasons_subgroup, exp_dt, remark, created_on, created_by) VALUES ('$last_insert_id', '$amt', '$head', '$subHead', '$date', '$remark', '$createdDateTime', '$sessionid')";
            if (!mysqli_query($con, $expOrgInsert)) {
                throw new Exception("Original insert failed: " . mysqli_error($con));
            }
            $originalExpenditureId = mysqli_insert_id($con);
            // --- End of DB Insert Logic ---


            if (isset($attachments_name[$index]) && !empty($attachments_name[$index])) {

                $current_files = is_array($attachments_name[$index]) ? $attachments_name[$index] : [$attachments_name[$index]];
                $current_tmps  = is_array($attachments_tmp_name[$index]) ? $attachments_tmp_name[$index] : [$attachments_tmp_name[$index]];
                $current_sizes = is_array($attachments_size[$index]) ? $attachments_size[$index] : [$attachments_size[$index]];

                foreach ($current_files as $fKey => $fileName) {
                    $fileTmp  = $current_tmps[$fKey] ?? '';
                    $fileSize = $current_sizes[$fKey] ?? 0;

                    if (empty($fileName) || $fileSize <= 0) {
                        throw new Exception("Empty or invalid file at row $index, key $fKey");
                    }

                    // --- Your File Validation and Move Logic (No changes needed here) ---
                    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $allowedExts = ['pdf', 'jpg', 'jpeg', 'png'];
                    if (!in_array($ext, $allowedExts)) throw new Exception("Invalid file type ($fileName)");
                    if ($fileSize > 10 * 1024 * 1024) throw new Exception("File is too large ($fileName)");

                    $newfilename = "{$expenditureId}_" . uniqid() . "_{$fKey}.{$ext}";
                    $targetPath  = __DIR__ . "/Uploads/" . $newfilename;

                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                        // Your image compression logic can go here if needed
                    }

                    if (!move_uploaded_file($fileTmp, $targetPath)) {
                        throw new Exception("Failed to upload file ($fileName).");
                    }

                    $sql1 = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, attachment) VALUES ('$last_insert_id', '$expenditureId', '$newfilename')";
                    if (!mysqli_query($con, $sql1)) throw new Exception("Attachment DB insert failed: " . mysqli_error($con));

                    $sql2 = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, attachment) VALUES ('$last_insert_id', '$originalExpenditureId', '$newfilename')";
                    if (!mysqli_query($con, $sql2)) throw new Exception("Original attachment DB insert failed: " . mysqli_error($con));
                    // --- End of File Logic ---
                }
            }

            $rowsInserted++;
            $expenseTotalAmountServrSideCount += $amt;
        }

        if ($rowsInserted === 0) {
            throw new Exception("No valid expense rows were submitted.");
        }

        $updateJournalQuery = "UPDATE exp_journal_entry SET `total_amount`='$expenseTotalAmountServrSideCount' WHERE id='$last_insert_id'";
        if (!mysqli_query($con, $updateJournalQuery)) {
            throw new Exception("Failed to update the total amount.");
        }

        $notificationmsg = "The journal expense entry for Rs $expenseTotalAmountServrSideCount, with request number $ref_no has been created by $Sessionname and is pending verification.";
        saveNotice($con, $last_insert_id, 'Journal Expense', '', "expense/JournalExpense/vwJournlExpense.php?id=$last_insert_id&prv='notif'", '', $notificationmsg, $frstapprvr, $sessionid, $createdDateTime);

        mysqli_commit($con);
        echo json_encode(["success" => true, "message" => "Journal Entry Created: $ref_no"]);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(["success" => false, "error" => $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'ApproveSubmit') {

    $required_fields = [
        'jrnlExpentryId' => 'Journal Expense Primary Key',
        'appr_msg' => 'Approver Description',
    ];

    foreach ($required_fields as $field => $description) {
        if (!isset($_POST[$field]) || $_POST[$field] === '') {
            echo json_encode(['status' => 'error', 'message' => "$description is missing in form submission."]);
            exit();
        }
    }

    $jrnlExpentryId = $_POST['jrnlExpentryId'];
    $descp = mysqli_real_escape_string($con, $_POST['appr_msg']);

    // Fetch journal entry
    $result = mysqli_query($con, "SELECT * FROM exp_journal_entry WHERE status='1' AND id='$jrnlExpentryId' LIMIT 1");
    if (!$result || mysqli_num_rows($result) === 0) {
        echo json_encode(['status' => 'error', 'message' => "Invalid Journal Entry."]);
        exit();
    }
    $data = mysqli_fetch_object($result);

    // Determine commercial approval ID based on organisation
    $commempid = ($data->organisation == "5") ? ['740'] : ['536', '1215'];

    // Fetch employee hierarchy
    $empDetails  = $db->getEmployeeDetails($data->entered_by);
    $prj_co      = $empDetails['prj_co_id'];
    $dept_head   = $empDetails['dept_head_id'];
    $emp_type    = $empDetails['emp_type'];

    $prj_co_name    = $empDetails['prj_co_name'];
    $dept_head_name = $empDetails['dept_head_name'];
    $addemptype     = $empDetails['addemptype'];

    // FIRST APPROVER
    $frstapprvrid = ($emp_type == "0") ? $prj_co : null;

    // DEPT HEAD APPROVER (single or multiple)
    $sectapprvrid = [];
    if ($dept_head == '1') {
        // Multi dept-head approver
        $secsql = mysqli_query($con, "SELECT id FROM mstr_emp WHERE id IN ('1','42')");
        while ($tmp = mysqli_fetch_object($secsql)) {
            $sectapprvrid[] = $tmp->id;
        }
    } else {
        $sectapprvrid[] = $dept_head;
    }

    // Fetch current approval stage
    $nfetchqapprv = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$jrnlExpentryId' ORDER BY id DESC LIMIT 1"));

    $current_stage = $nfetchqapprv->aprvl_stg ?? "0";

    // Initialise variables
    $new_stage = null;
    $update_approval_table = false;
    $update_journal_entry = false;
    $do_final_processing = false;
    $status_type = "Approved";
    $totlamnt = $data->total_amount;


    if ($data->is_new == '1') {

        // ---- 1) First Approver (Project Coordinator)
        if ($current_stage == "0" && $emp_type == "0" && $frstapprvrid == $sessionid) {
            $new_stage = 1;
        } elseif ($current_stage == "1" && $emp_type == "0" && (in_array($sessionid, $sectapprvrid))) {
            $new_stage = 2;
        }

        // ---- 3) Dept Head Approval (emp_type = 1)
        elseif (($current_stage == "0" || $current_stage == "1") && $emp_type == "1" && in_array($sessionid, $sectapprvrid)) {
            $new_stage = 2;
        }

        // ---- 4) Committee Approval → Stage 9
        elseif ($current_stage == "2" && in_array($sessionid, $commempid)) {
            $new_stage = 9;
            $update_approval_table = true;
            $update_journal_entry = true;
            $status_type = "Initial Approved";
        }

        // ---- 5) Final Approval → IDs: 1, 895, 42
        elseif ($current_stage == "9" && in_array($sessionid, ['1', '895', '42'])) {
            $new_stage = 3;
            $update_approval_table = true;
            $update_journal_entry = true;
            $do_final_processing = true;
        }
    }


    $msg = "Approval Process failed Please it again or Contact Support team.";
    $inserted = false;

    if ($new_stage !== null) {
        mysqli_begin_transaction($con);

        try {
            // Insert approval
            mysqli_query($con, "INSERT INTO exp_journal_approval_new  (jrnl_id, emp_type, aprvl_msg, aprvl_ip, aprvl_stg, action, aprvl_id, created_on)  VALUES ('$jrnlExpentryId', '$emp_type', '$descp', '$user_ip', '$new_stage', 'Approved', '$sessionid', '$createdDateTime')");

            // Optional updates
            if ($new_stage == 9) {
                mysqli_query($con, "UPDATE exp_journal_approval SET  comm_emp_status='1', comm_emp_id='$sessionid', comm_emp_appv_dt='$createdDateTime',  comm_emp_apprv_rsn='$descp', comemp_ipaddr='$user_ip'  WHERE journal_id='$jrnlExpentryId' AND depthd_status='1' AND comm_emp_status='0'");

                mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='9' WHERE status='1' AND id='$jrnlExpentryId'");
            }

            if ($new_stage == 3) {
                mysqli_query($con, "UPDATE exp_journal_approval SET  final_apv_status='1', final_apv_id='$sessionid', final_apv_dt='$createdDateTime',  final_apv_msg='$descp', final_apv_ipadrs='$user_ip'  WHERE journal_id='$jrnlExpentryId' AND comm_emp_status='1'");

                mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='1' WHERE status='1' AND id='$jrnlExpentryId'");
            }

            // Final financial entry
            if ($do_final_processing) {
                $fetch = $data;
                $createdDateTime = $fetch->dt;
                $employee_name = $fetch->employee_name;
                $organisation = $fetch->organisation;
                $project = $fetch->project;
                $created_by = $fetch->created_by;
                $Reqst_created_on = $fetch->created_on;
                $subproject = $fetch->subproject;
                $enteredfor_empcode = $fetch->enteredfor_empcode;

                $exp_result = mysqli_query($con, "SELECT * FROM exp_journal_expenditure WHERE journal_id='$jrnlExpentryId'");
                while ($row = mysqli_fetch_object($exp_result)) {
                    $amount = $row->amount;
                    $expense_reason = $row->expense_reasons;
                    $expredt = $row->expense_reasons_subgroup;

                    mysqli_query($con, "INSERT INTO exp_employee_ledger 
                        (dt, empname, amount, amnttyp, tblnm, refid, org, projectnm, expense_reasons, expense_reasons_subgroup, created_by, created_on)
                        VALUES ('$createdDateTime', '$employee_name', '$amount', 'credit', 'exp_journal_entry', '$jrnlExpentryId', '$organisation', '$project', '$expense_reason', '$expredt', '$created_by', '$Reqst_created_on')");

                    mysqli_query($con, "INSERT INTO exp_head_stmt 
                        (refid, enteredfor, enteredfor_empcode, project, subproject, expense_reasons, dt, organisation, amount, amnttyp, tblnm, created_by, created_on)
                        VALUES ('$jrnlExpentryId', '$employee_name', '$enteredfor_empcode', '$project', '$subproject', '$expense_reason', '$createdDateTime', '$organisation', '$amount', 'credit', 'exp_journal_entry', '$created_by', '$Reqst_created_on')");
                }
            }

            // Notification
            $nfetchqapprv = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$jrnlExpentryId' ORDER BY id DESC LIMIT 1"));
            $current_stage = $nfetchqapprv->aprvl_stg ?? "0";
            if ($data->is_new == '1') {
                if ($current_stage == "0" && $emp_type == "0") {
                    $notify_to = $frstapprvrid;
                } else if ($current_stage == "1" && $emp_type == "0") {
                    $notify_to = $sectapprvrid;
                } else if ($current_stage == "0" && $emp_type == "1") {
                    $notify_to = $sectapprvrid;
                } else if ($current_stage == "1" && $emp_type == "1") {
                    $notify_to = $sectapprvrid;
                } else if ($current_stage == "2") {
                    $notify_to = $commempid;
                } else if ($current_stage == "9") {
                    $notify_to = ['1', '895'];
                } else if ($current_stage == "3") {
                    $notify_to = $data->created_by;
                }
            }
            $notificationmsg = "Expense no {$data->ref_no} of Rs.{$totlamnt} {$status_type} By {$_SESSION['ERP_SESS_FULLNAME']}, now this Expense entry request is Pending for Veriication from your Side";
            if (is_array($notify_to)) {
                foreach ($notify_to as $notifyUserId) {
                    saveNotice($con, $jrnlExpentryId, 'Journal Entry', "$data->ref_no", "expense/JournalExpense/vwJournalExpenseEntry.php?id=$jrnlExpentryId&prv=lst3", "$totlamnt", $notificationmsg, $notifyUserId, $sessionid, $createdDateTime);
                }
            } else {
                saveNotice($con, $jrnlExpentryId, 'Journal Entry', "$data->ref_no", "expense/JournalExpense/vwJournalExpenseEntry.php?id=$jrnlExpentryId&prv=lst3", "$totlamnt", $notificationmsg, $notify_to,  $sessionid, $createdDateTime);
            }


            mysqli_commit($con);
            $inserted = true;
            echo json_encode(['status' => 'success', 'message' => 'Journal Expense Approved Successfully.']);
        } catch (Exception $e) {
            mysqli_rollback($con);
            error_log("Approval Process failed Please it again or Contact Support team: " . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => 'Approval process failed:-- ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Approval process there is unable to process for This stage:--- ' . $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'RejectSubmit') {

    $required_fields = [
        'jrnlExpentryId' => 'Journal Expense ID',
        'cancel_rf'     => 'Rejection Message'
    ];

    foreach ($required_fields as $key => $label) {
        if (!isset($_POST[$key]) || trim($_POST[$key]) === '') {
            echo json_encode(['status' => 'error', 'message' => "$label is required."]);
            exit;
        }
    }

    $jrnlExpentryId = $_POST['jrnlExpentryId'];
    $reason = mysqli_real_escape_string($con, $_POST['cancel_rf']);

    // Fetch main journal entry
    $entry_res = mysqli_query($con, "SELECT * FROM exp_journal_entry WHERE status='1' AND id='$jrnlExpentryId' LIMIT 1");
    if (!$entry_res || mysqli_num_rows($entry_res) === 0) {
        echo json_encode(['status' => 'error', 'message' => "Invalid or inactive journal entry."]);
        exit;
    }

    $data = mysqli_fetch_object($entry_res);

    // Determine committee approvers
    $commempid = ($data->organisation == "5") ? ['740'] : ['536', '1215'];

    // Fetch employee hierarchy
    $empDetails = $db->getEmployeeDetails($data->entered_by);
    $emp_type   = $empDetails['emp_type'];
    $prj_co     = $empDetails['prj_co_id'];
    $dept_head  = $empDetails['dept_head_id'];

    // First Approver
    $frstapprvrid = ($emp_type == "0") ? $prj_co : null;

    // Dept Head Approver (single/multiple)
    $sectapprvrid = [];
    if ($dept_head == '1') {
        $secsql = mysqli_query($con, "SELECT id FROM mstr_emp WHERE id IN ('1','42')");
        while ($tmp = mysqli_fetch_object($secsql)) {
            $sectapprvrid[] = $tmp->id;
        }
    } else {
        $sectapprvrid[] = $dept_head;
    }

    $totlamnt = $data->total_amount;

    // Get latest approval stage
    $latest_apprvl = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM exp_journal_approval_new  WHERE jrnl_id='$jrnlExpentryId'  ORDER BY id DESC LIMIT 1"));
    $current_stage = $latest_apprvl->aprvl_stg ?? "0";

    $validRejection = false;

    if ($data->is_new == '1') {

        if ($current_stage == "0" && $emp_type == "0" && $frstapprvrid == $sessionid) {
            $validRejection = true;
        } elseif ($current_stage == "1" && $emp_type == "0" && in_array($sessionid, $sectapprvrid)) {
            $validRejection = true;
        } elseif (($current_stage == "0" || $current_stage == "1") && $emp_type == "1" && in_array($sessionid, $sectapprvrid)) {
            $validRejection = true;
        } elseif ($current_stage == "2" && in_array($sessionid, $commempid)) {
            $validRejection = true;
        } elseif ($current_stage == "9" && in_array($sessionid, ['1', '895', '42'])) {
            $validRejection = true;
        }
    }

    if (!$validRejection) {
        echo json_encode(['status' => 'error', 'message' => "You are not authorized to reject this journal entry at this stage."]);
        exit;
    }

    mysqli_begin_transaction($con);

    try {
        // Insert rejection
        mysqli_query($con, "INSERT INTO exp_journal_approval_new  (jrnl_id, emp_type, aprvl_msg, aprvl_ip, aprvl_stg, action, aprvl_id, created_on)  VALUES ('$jrnlExpentryId', '$emp_type', '$reason', '$user_ip', '88', 'Rejected', '$sessionid', '$createdDateTime')");

        // Update journal entry status
        mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='2' WHERE status='1' AND id='$jrnlExpentryId'");


        $notificationmsg = "Expense no {$data->ref_no} of Rs.{$totlamnt} Rejected By {$_SESSION['ERP_SESS_FULLNAME']}";
        saveNotice($con, $jrnlExpentryId, 'Journal Entry', "$data->ref_no", "expense/JournalExpense/vwJournalExpenseEntry.php?id=$jrnlExpentryId&prv=lst3", "$totlamnt", $notificationmsg, $data->created_by,  $sessionid, $createdDateTime);

        mysqli_commit($con);
        echo json_encode(['status' => 'success', 'message' => 'Journal Expense Rejected successfully.']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        error_log("Rejection failed: " . $e->getMessage());
        echo json_encode(['status' => 'error', 'message' => 'Approval process failed:-- ' . $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'RecheckSubmit') {

    $required_fields = [
        'jrnlExpentryId' => 'Journal Expense ID',
        'rechk_msg'     => 'Recheck Message'
    ];

    foreach ($required_fields as $key => $label) {
        if (!isset($_POST[$key]) || trim($_POST[$key]) === '') {
            echo json_encode(['status' => 'error', 'message' => "$label is required."]);
            exit;
        }
    }

    $jrnlExpentryId = $_POST['jrnlExpentryId'];
    $reason = mysqli_real_escape_string($con, $_POST['rechk_msg']);

    // Fetch main journal entry
    $entry_res = mysqli_query($con, "SELECT * FROM exp_journal_entry WHERE status='1' AND id='$jrnlExpentryId' LIMIT 1");
    if (!$entry_res || mysqli_num_rows($entry_res) === 0) {
        echo json_encode(['status' => 'error', 'message' => "Invalid or inactive journal entry."]);
        exit;
    }

    $data = mysqli_fetch_object($entry_res);

    // Committee approvers
    $commempid = ($data->organisation == "5") ? ['740'] : ['536', '1215'];

    // Get employee hierarchy
    $empDetails = $db->getEmployeeDetails($data->entered_by);
    $emp_type   = $empDetails['emp_type'];
    $prj_co     = $empDetails['prj_co_id'];
    $dept_head  = $empDetails['dept_head_id'];

    // First Approver
    $frstapprvrid = ($emp_type == "0") ? $prj_co : null;

    // Dept Head Approver (single or multi)
    $sectapprvrid = [];
    if ($dept_head == '1') {
        $secsql = mysqli_query($con, "SELECT id FROM mstr_emp WHERE id IN ('1','42')");
        while ($tmp = mysqli_fetch_object($secsql)) {
            $sectapprvrid[] = $tmp->id;
        }
    } else {
        $sectapprvrid[] = $dept_head;
    }

    $totlamnt = $data->total_amount;

    // Fetch latest stage
    $latest_apprvl = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM exp_journal_approval_new  WHERE jrnl_id='$jrnlExpentryId'  ORDER BY id DESC LIMIT 1"));
    $current_stage = $latest_apprvl->aprvl_stg ?? "0";

    $validRecheck = false;

    if ($data->is_new == '1') {
        if ($current_stage == "0" && $emp_type == "0" && $frstapprvrid == $sessionid) {
            $validRecheck = true;
        } elseif ($current_stage == "1" && $emp_type == "0" && in_array($sessionid, $sectapprvrid)) {
            $validRecheck = true;
        } elseif (($current_stage == "0" || $current_stage == "1")  && $emp_type == "1"  && in_array($sessionid, $sectapprvrid)) {
            $validRecheck = true;
        } elseif ($current_stage == "2" && in_array($sessionid, $commempid)) {
            $validRecheck = true;
        } elseif ($current_stage == "9" && in_array($sessionid, ['1', '895', '42'])) {
            $validRecheck = true;
        }
    }

    if (!$validRecheck) {
        echo json_encode(['status' => 'error', 'message' => "You are not authorized to recheck this journal entry at this stage."]);
        exit;
    }

    // Begin transaction
    mysqli_begin_transaction($con);

    try {
        // Insert into approval table as Recheck
        mysqli_query($con, "INSERT INTO exp_journal_approval_new (jrnl_id, emp_type, aprvl_msg, aprvl_ip, aprvl_stg, action, aprvl_id, created_on) VALUES ('$jrnlExpentryId', '$emp_type', '$reason', '$user_ip', '99', 'Recheck', '$sessionid', '$createdDateTime')");

        // Update journal entry status to Rechecked
        mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='3' WHERE status='1' AND id='$jrnlExpentryId'");

        $notificationmsg = "Expense no {$data->ref_no} of Rs.{$totlamnt} Rechecked By {$_SESSION['ERP_SESS_FULLNAME']}";
        saveNotice($con, $jrnlExpentryId, 'Journal Entry', "$data->ref_no", "expense/JournalExpense/vwJournalExpenseEntry.php?id=$jrnlExpentryId&prv=lst3", "$totlamnt", $notificationmsg, $data->created_by,  $sessionid, $createdDateTime);

        mysqli_commit($con);

        echo json_encode(['status' => 'success', 'message' => 'Journal Expense marked for recheck.']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        error_log("Recheck process failed: " . $e->getMessage());
        echo json_encode(['status' => 'error', 'message' => 'Approval process failed:-- ' . $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'UpdateWithApprove') {
    mysqli_begin_transaction($con); // Start transaction

    try {
        // Sanitize input
        $designation = $db->shownamefromidAlt("designation", "mstr_emp", "id =$sessionid");
        $totlamnt = mysqli_real_escape_string($con, $_POST['expenseTotalAmount']);
        $jrnlExpentryId = $_POST['jrnlExpentryId'];
        $descp = mysqli_real_escape_string($con, $_POST['Modiappr_msg']);

        // Validate required fields
        $required_fields = [
            'jrnlExpentryId' => 'Journal Expense Primary Key',
            'Modiappr_msg' => 'Approver Description',
        ];

        foreach ($required_fields as $field => $description) {
            if (empty($_POST[$field])) {
                throw new Exception("$description is missing in form submission.");
            }
        }

        // Insert journal history
        $insertJournalHistoryQuery = "INSERT INTO exp_jrnl_hstry (`journal_id`, `total_amount`, `modify_by`, `designation`, `updt_on`) VALUES ('$jrnlExpentryId', '$totlamnt', '$sessionid', '$designation', '$createdDateTime')";
        if (!mysqli_query($con, $insertJournalHistoryQuery)) {
            throw new Exception("Failed to insert into exp_jrnl_hstry.");
        }
        $last_id = mysqli_insert_id($con); // Get the last inserted ID for the journal history

        // Process expense rows
        $ExpanditureId = $_POST['ExpanditureId'] ?? [];
        $expenseHead = $_POST['expenseHead'] ?? [];
        $expenseHeadSub = $_POST['expenseHeadSub'] ?? [];
        $expenseDate = $_POST['expenseDate'] ?? [];
        $expenseRemark = $_POST['expenseRemark'] ?? [];
        $amount = $_POST['amount'] ?? [];
        $rowsInserted = 0;

        foreach ($expenseHead as $index => $head) {
            $ExpRowId = $ExpanditureId[$index] ?? '';
            $subHead = $expenseHeadSub[$index] ?? '';
            $date = $expenseDate[$index] ?? '';
            $remark = $expenseRemark[$index] ?? '';
            $remark  = mysqli_real_escape_string($con, $remark);
            $amt = $amount[$index] ?? 0;

            if (!empty($date)) {
                $dateTime = DateTime::createFromFormat('d-m-Y', $date);
                $date = $dateTime ? $dateTime->format('Y-m-d') : '';
            }

            // Validate row data
            if (empty($head) || $subHead === '' || empty($date) || empty($remark) || $amt <= 0) {
                throw new Exception("Invalid or missing input in row, Please check all fields. " . ($index + 1)); //date - " . $date. ' head - ' . $head . ' subhead' . $subHead . ' remark - ' . $remark . ' amt - ' . $amt
            }

            // Insert into exp_journal_append_hstry
            $insertAppendHistoryQuery = "INSERT INTO exp_journal_append_hstry (`jid`, `jrnl_hsty_id`, `exp_date`, `amnt`, `rsn`, `sub_rsn`) VALUES ('$jrnlExpentryId', '$last_id', '$date', '$amt', '$head', '$subHead')";
            if (!mysqli_query($con, $insertAppendHistoryQuery)) {
                throw new Exception("Failed to insert into exp_journal_append_hstry.");
            }

            // Update exp_journal_expenditure
            $updateExpenditureQuery = "UPDATE exp_journal_expenditure SET `amount`='$amt', `expense_reasons`='$head', `expense_reasons_subgroup`='$subHead', `exp_dt`='$date', `remark`='$remark' WHERE id='$ExpRowId' AND journal_id='$jrnlExpentryId'";
            if (!mysqli_query($con, $updateExpenditureQuery)) {
                throw new Exception("Failed to update exp_journal_expenditure.");
            }

            $rowsInserted++;
        }

        if ($rowsInserted === 0) {
            throw new Exception("No expenditure details were submitted.");
        }

        // Update exp_journal_entry total amount
        $updateJournalQuery = "UPDATE exp_journal_entry SET `total_amount`='$totlamnt' WHERE id='$jrnlExpentryId'";
        if (!mysqli_query($con, $updateJournalQuery)) {
            throw new Exception("Failed to update exp_journal_entry.");
        }

        // Get journal entry details
        $result = mysqli_query($con, "SELECT * FROM exp_journal_entry WHERE status='1' AND id='$jrnlExpentryId' LIMIT 1");
        if (!$result || mysqli_num_rows($result) === 0) {
            throw new Exception("Invalid Journal Entry.");
        }
        $data = mysqli_fetch_object($result);

        // Determine commercial approval ID based on organisation
        $commempid = ($data->organisation == "5") ? ['740'] : ['536', '1215'];

        // Fetch employee details
        $empDetails  = $db->getEmployeeDetails($data->entered_by);
        $prj_co      = $empDetails['prj_co_id'];
        $dept_head   = $empDetails['dept_head_id'];
        $emp_type    = $empDetails['emp_type'];

        // FIRST APPROVER
        $frstapprvrid = ($emp_type == "0") ? $prj_co : null;

        $sectapprvrid = [];
        if ($dept_head == '1') {
            $secsql = mysqli_query($con, "SELECT id FROM mstr_emp WHERE id IN ('1','42')");
            while ($tmp = mysqli_fetch_object($secsql)) {
                $sectapprvrid[] = $tmp->id;
            }
        } else {
            $sectapprvrid[] = $dept_head;
        }

        $approvalStageQuery = "SELECT * FROM exp_journal_approval_new  WHERE jrnl_id='$jrnlExpentryId'  ORDER BY id DESC LIMIT 1";

        $nfetchqapprv = mysqli_fetch_object(mysqli_query($con, $approvalStageQuery));
        $current_stage = $nfetchqapprv->aprvl_stg ?? "0";

        // Approval Flow Logic
        $new_stage = null;
        $update_approval_table = false;
        $update_journal_entry = false;
        $do_final_processing = false;
        $status_type = "Modified & Approved";

        if ($data->is_new == '1') {

            if ($current_stage == "0" && $emp_type == "0" && $frstapprvrid == $sessionid) {
                $new_stage = 1;
            } elseif ($current_stage == "1" && $emp_type == "0" && in_array($sessionid, $sectapprvrid)) {
                $new_stage = 2;
            } elseif (($current_stage == "0" || $current_stage == "1") && $emp_type == "1" && in_array($sessionid, $sectapprvrid)) {
                $new_stage = 2;
            } elseif ($current_stage == "2" && in_array($sessionid, $commempid)) {
                $new_stage = 9;
                $update_approval_table = true;
                $update_journal_entry = true;
            } elseif ($current_stage == "9" && in_array($sessionid, ['1', '895', '42'])) {
                $new_stage = 3;
                $update_approval_table = true;
                $update_journal_entry = true;
                $do_final_processing = true;
            }
        }

        if ($new_stage !== null) {
            // Insert into approval table
            $insertApprovalQuery = "INSERT INTO exp_journal_approval_new (jrnl_id, emp_type, aprvl_msg, aprvl_ip, aprvl_stg, action, aprvl_id, created_on) VALUES ('$jrnlExpentryId', '$emp_type', '$descp', '$user_ip', '$new_stage', '$status_type', '$sessionid', '$createdDateTime')";
            if (!mysqli_query($con, $insertApprovalQuery)) {
                throw new Exception("Failed to insert into exp_journal_approval_new.");
            }

            // Final processing if needed
            if ($do_final_processing) {
                $fetch = $data;
                $createdDateTime = $fetch->dt;
                $employee_name = $fetch->employee_name;
                $organisation = $fetch->organisation;
                $project = $fetch->project;
                $created_by = $fetch->created_by;
                $Reqst_created_on = $fetch->created_on;
                $subproject = $fetch->subproject;
                $enteredfor_empcode = $fetch->enteredfor_empcode;

                $exp_result = mysqli_query($con, "SELECT * FROM exp_journal_expenditure WHERE journal_id='$jrnlExpentryId'");
                while ($row = mysqli_fetch_object($exp_result)) {
                    $amount = $row->amount;
                    $expense_reason = $row->expense_reasons;
                    $expredt = $row->expense_reasons_subgroup;

                    mysqli_query($con, "INSERT INTO exp_employee_ledger (dt, empname, amount, amnttyp, tblnm, refid, org, projectnm, expense_reasons, expense_reasons_subgroup, created_by, created_on) VALUES ('$createdDateTime', '$employee_name', '$amount', 'credit', 'exp_journal_entry', '$jrnlExpentryId', '$organisation', '$project', '$expense_reason', '$expredt', '$created_by', '$Reqst_created_on')");

                    mysqli_query($con, "INSERT INTO exp_head_stmt (refid, enteredfor, enteredfor_empcode, project, subproject, expense_reasons, dt, organisation, amount, amnttyp, tblnm, created_by, created_on) VALUES ('$jrnlExpentryId', '$employee_name', '$enteredfor_empcode', '$project', '$subproject', '$expense_reason', '$createdDateTime', '$organisation', '$amount', 'credit', 'exp_journal_entry', '$created_by', '$Reqst_created_on')");
                }
            }

            // Notification
            $nfetchqapprv = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$jrnlExpentryId' ORDER BY id DESC LIMIT 1"));
            $current_stage = $nfetchqapprv->aprvl_stg ?? "0";
            if ($data->is_new == '1') {
                if ($current_stage == "0" && $emp_type == "0") {
                    $notify_to = $frstapprvrid;
                } else if ($current_stage == "1" && $emp_type == "0") {
                    $notify_to = $sectapprvrid;
                } else if ($current_stage == "0" && $emp_type == "1") {
                    $notify_to = $sectapprvrid;
                } else if ($current_stage == "1" && $emp_type == "1") {
                    $notify_to = $sectapprvrid;
                } else if ($current_stage == "2") {
                    $notify_to = $commempid;
                } else if ($current_stage == "9") {
                    $notify_to = ['1', '895'];
                } else if ($current_stage == "3") {
                    $notify_to = $data->created_by;
                }
            }
            $notificationmsg = "Expense no {$data->ref_no} of Rs.{$totlamnt} {$status_type} By {$_SESSION['ERP_SESS_FULLNAME']}, now this Expense entry request is Pending for Veriication from your Side";
            foreach ($notify_to as $notifyUserId) {
                saveNotice($con, $jrnlExpentryId, 'Journal Entry', "$data->ref_no", "expense/JournalExpense/vwJournalExpenseEntry.php?id=$jrnlExpentryId&prv=lst3", "$totlamnt", $notificationmsg, $notifyUserId, $sessionid, $createdDateTime);
            }

            mysqli_commit($con);
            echo json_encode(['status' => 'success', 'message' => 'Journal Expense modified & Approved successfully.']);
        } else {
            throw new Exception("Approval process failed. Invalid stage.");
        }
    } catch (Exception $e) {
        mysqli_rollback($con); // Rollback on error
        error_log("Transaction failed: " . $e->getMessage());
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . ($e->getMessage())]);
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['UpdateJournalEntryId']) && $_POST['formType'] === 'UpdateJournlExpEntry') {
    mysqli_begin_transaction($con);
    try {
        // Get Employee Data
        $UpdateJournalEntryId = (int)$_POST['UpdateJournalEntryId'] ?? '';
        if ($UpdateJournalEntryId) {
            $CreatedBy = $db->shownamefromidAlt("entered_by", "exp_journal_entry", "id =$UpdateJournalEntryId");
            if ($CreatedBy != $sessionid) {
                throw new Exception("You are not authorized to Update this Reqeust: " . mysqli_error($con));
            }
        }

        $empcode = "SELECT x.id AS empID,x.position as desig, y.fullname AS name,d.dept_name,x.employee_id  FROM hr_employee_service_register x  JOIN mstr_emp y ON x.emp_name = y.id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id = 0 AND y.status = '1' AND y.id = '$sessionid'  UNION  SELECT x.id AS empID,x.position as desig, x.emp_name AS name,d.dept_name,x.employee_id  FROM hr_employee_service_register x  JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id <> 0 AND y.status = '1' AND y.id = '$sessionid'";

        $empcodequery = mysqli_query($con, $empcode);
        $empcodedata = mysqli_fetch_object($empcodequery);
        $employee_id = $empcodedata ? $empcodedata->employee_id : 'NA';

        // Get Approval Details
        $res = mysqli_query($con, "SELECT prj_co,dept_head,emp_type FROM mstr_emp_type WHERE emp_id='$sessionid' AND status='1'");

        $apprvl_stg = '';
        $frstapprvr = '';
        $emp_type = '';
        $addemptype = 'NA';


        if (mysqli_num_rows($res) > 0) {
            $row = mysqli_fetch_object($res);
            $prj_co = $row->prj_co;
            $dept_head = $row->dept_head;
            $emp_type = $row->emp_type;
            $addemptype = $emp_type == '0' ? "Site Employee" : "Office Employee";
            $apprvl_stg = ($prj_co == 0) ? 2 : 1;
        }

        $frstapprvr = ($prj_co == 0) ? $dept_head : $prj_co;


        $ref_no = $_POST['refNo'] ?? '';
        $prjNm = $_POST['prjNm'] ?? '';
        $spjNm = $_POST['spjNm'] ?? '';
        $bmsnm = $_POST['bmsnm'] ?? '';
        $org = $_POST['org'] ?? '';
        $description = mysqli_real_escape_string($con, $_POST['description'] ?? '');
        $expenseTotalAmount = $_POST['expenseTotalAmount'] ?? 0;


        // === Validate required fields ===
        $missingFields = [];
        if ($emp_type == '') $missingFields[] = 'There is No employee Type is present';
        if (!$prjNm) $missingFields[] = 'Project Name';
        if (!$spjNm) $missingFields[] = 'Subproject Name';
        // if (!$bmsnm) $missingFields[] = 'Billing Milestone'; // BMS VALIDATION WILL NOT REQUIRED AS PER JANMAJAYA ON 17-11-2025
        if (!$org) $missingFields[] = 'Organisation';
        if (!$description) $missingFields[] = 'Description';
        if ($expenseTotalAmount <= 0) $missingFields[] = 'Expense Amount';
        if (!empty($missingFields)) {
            throw new Exception("Missing or invalid fields: " . implode(', ', $missingFields));
        }

        // === Insert into main journal entry ===
        $updateQuery = " UPDATE exp_journal_entry  SET  entered_by = '$sessionid', entered_by_empcode = '$employee_id', emptype = '$emp_type', empprjcord = '$prj_co', empdepthd = '$dept_head', employee_name = '$sessionid', enteredfor_empcode = '$employee_id', project = '$prjNm', subproject = '$spjNm', billing_milestone = '$bmsnm', dt = '$createdDate', apprvl_stg = '$apprvl_stg',  finl_aprvl='0', organisation = '$org', msg = '$description' WHERE id = '$UpdateJournalEntryId' "; // created_by = '$sessionid', created_on = '$createdDateTime',

        if (!mysqli_query($con, $updateQuery)) {
            throw new Exception("Main entry update failed: " . mysqli_error($con));
        }

        $last_insert_id = $UpdateJournalEntryId;


        // === Approval Log ===
        $approvalQuery = "INSERT INTO exp_journal_approval_new (jrnl_id, emp_type, aprvl_msg, aprvl_ip, aprvl_stg, action, aprvl_id, created_on) VALUES ('$last_insert_id', '$emp_type', '$description', '$user_ip', 0, 'Updated', '$sessionid', '$createdDateTime')";
        if (!mysqli_query($con, $approvalQuery)) {
            throw new Exception("Approval insert failed: " . mysqli_error($con));
        }

        // === Loop for each row ===
        $filesToDeleteid = [];
        $keptFilesid = [];

        // Step 1: Get all existing attachments for this journal (before delete)
        $res = mysqli_query($con, "SELECT id FROM exp_journal_attachment WHERE journal_id='$last_insert_id'");
        while ($row = mysqli_fetch_assoc($res)) {
            $filesToDeleteid[] = $row['id'];
        }

        // Step 2: Delete old expenditure + attachments (they will be reinserted if kept)
        $dlt1 = mysqli_query($con, "DELETE FROM exp_journal_expenditure WHERE journal_id='$last_insert_id'");
        if (!$dlt1) throw new Exception(mysqli_error($con));

        $dlt2 = mysqli_query($con, "DELETE FROM exp_journal_expenditure_orginal WHERE journal_id='$last_insert_id'");
        if (!$dlt2) throw new Exception(mysqli_error($con));

        $rowsInserted = 0;
        $expenseTotalAmountServrSideCount = 0;

        // Posted arrays
        $expenseHead     = $_POST['expenseHead']     ?? [];
        $expenseHeadSub  = $_POST['expenseHeadSub']  ?? [];
        $expenseDate     = $_POST['expenseDate']     ?? [];
        $expenseRemark   = $_POST['expenseRemark']   ?? [];
        $amount          = $_POST['amount']          ?? [];

        $exeistAttacment = $_POST['exeistAttacment'] ?? []; // old hidden values
        $removed_files   = $_POST['removed_files'] ?? []; // old hidden values

        foreach ($expenseHead as $index => $head) {
            $subHead = $expenseHeadSub[$index] ?? '';
            $date    = $expenseDate[$index] ?? '';
            $remark  = $expenseRemark[$index] ?? '';
            $remark  = mysqli_real_escape_string($con, $remark);
            $amt     = $amount[$index] ?? 0;

            if (!empty($date)) {
                $dateTime = DateTime::createFromFormat('d-m-Y', $date);
                $date = $dateTime ? $dateTime->format('Y-m-d') : '';
            }

            // Insert expenditure
            $expInsert = "INSERT INTO exp_journal_expenditure (journal_id, amount, expense_reasons, expense_reasons_subgroup, exp_dt, remark)  VALUES ('$last_insert_id', '$amt', '$head', '$subHead', '$date', '$remark')";
            if (!mysqli_query($con, $expInsert)) {
                throw new Exception("Expenditure insert failed: " . mysqli_error($con));
            }
            $expenditureId = mysqli_insert_id($con);

            // Insert original
            $expOrgInsert = "INSERT INTO exp_journal_expenditure_orginal  (journal_id, amount, expense_reasons, expense_reasons_subgroup, exp_dt, remark, created_on, created_by)  VALUES ('$last_insert_id', '$amt', '$head', '$subHead', '$date', '$remark', '$createdDateTime', '$sessionid')";
            if (!mysqli_query($con, $expOrgInsert)) {
                throw new Exception("Original insert failed: " . mysqli_error($con));
            }
            $originalExpenditureId = mysqli_insert_id($con);

            // Collect row attachments
            $existFiles  = $exeistAttacment[$index] ?? null;
            $removeFiles  = $removed_files[$index] ?? null;
            $newFiles    = $_FILES['attachment']['name'][$index + 1] ?? [];
            $newRowFiles = $_FILES['attachmentNEW']['name'][$index] ?? [];

            // CASE 1: Existing row + NO new files â†’ keep existing attachments
            if ($existFiles && empty(array_filter((array)$newFiles))) {

                // Normalize: always end up with an array of filenames
                if (is_array($existFiles)) {
                    $existArr = $existFiles; // already array
                } else {
                    $existArr = explode(',', $existFiles); // comma-separated fallback
                }

                if (is_array($removeFiles)) {
                    $reMovtArr = $removeFiles; // already array
                } else {
                    $reMovtArr = explode(',', $removeFiles); // comma-separated fallback
                }

                // ðŸ”¹ Remove all items in $reMovtArr from $existArr
                $finalArr = array_values(array_diff($existArr, $reMovtArr));
                if (empty($finalArr)) {
                    throw new Exception("This Existing row at index $index requires at least one attachment!");
                } else {
                    foreach ($finalArr as $existFile) {
                        $existFile = trim($existFile);
                        if ($existFile === '') continue; // skip blanks

                        // --- Keep track of old IDs (optional, if you need later cleanup) ---
                        $res = mysqli_query($con, "SELECT id FROM exp_journal_attachment  WHERE journal_id='$last_insert_id'  AND attachment='" . mysqli_real_escape_string($con, $existFile) . "'");
                        while ($row = mysqli_fetch_assoc($res)) {
                            $keptFilesid[] = $row['id'];
                        }

                        // --- Insert attachment (new expenditure) ---
                        $sql = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, attachment) VALUES ('$last_insert_id', '$expenditureId', '" . mysqli_real_escape_string($con, $existFile) . "')";
                        if (!mysqli_query($con, $sql)) {
                            throw new Exception("Attachment re-insert failed: " . mysqli_error($con));
                        }

                        // --- Insert attachment (original expenditure) ---
                        $sqlOrg = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, attachment) VALUES ('$last_insert_id', '$originalExpenditureId', '" . mysqli_real_escape_string($con, $existFile) . "')";
                        if (!mysqli_query($con, $sqlOrg)) {
                            throw new Exception("Attachment re-insert failed (original): " . mysqli_error($con));
                        }
                    }
                }
            }

            // CASE 2: Existing row + NEW files uploaded
            elseif (!empty(array_filter((array)$newFiles))) {

                // Normalize: always end up with an array of filenames
                if (is_array($existFiles)) {
                    $existArr = $existFiles; // already array
                } else {
                    $existArr = explode(',', $existFiles); // comma-separated fallback
                }

                if (is_array($removeFiles)) {
                    $reMovtArr = $removeFiles; // already array
                } else {
                    $reMovtArr = explode(',', $removeFiles); // comma-separated fallback
                }

                // ðŸ”¹ Remove all items in $reMovtArr from $existArr
                $finalArr = array_values(array_diff($existArr, $reMovtArr));


                foreach ($finalArr as $existFile) {
                    $existFile = trim($existFile);
                    if ($existFile === '') continue; // skip blanks

                    // --- Keep track of old IDs (optional, if you need later cleanup) ---
                    $res = mysqli_query($con, "SELECT id FROM exp_journal_attachment  WHERE journal_id='$last_insert_id'  AND attachment='" . mysqli_real_escape_string($con, $existFile) . "'");
                    while ($row = mysqli_fetch_assoc($res)) {
                        $keptFilesid[] = $row['id'];
                    }

                    // --- Insert attachment (new expenditure) ---
                    $sql = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, attachment) VALUES ('$last_insert_id', '$expenditureId', '" . mysqli_real_escape_string($con, $existFile) . "')";
                    if (!mysqli_query($con, $sql)) {
                        throw new Exception("Attachment re-insert failed: " . mysqli_error($con));
                    }

                    // --- Insert attachment (original expenditure) ---
                    $sqlOrg = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, attachment) VALUES ('$last_insert_id', '$originalExpenditureId', '" . mysqli_real_escape_string($con, $existFile) . "')";
                    if (!mysqli_query($con, $sqlOrg)) {
                        throw new Exception("Attachment re-insert failed (original): " . mysqli_error($con));
                    }
                }

                foreach ($_FILES['attachment']['name'][$index + 1] as $fKey => $fileName) {
                    if (empty($fileName)) continue;

                    $fileTmp = $_FILES['attachment']['tmp_name'][$index + 1][$fKey];
                    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $newfilename = uniqid("att_", true) . '.' . $ext;
                    $targetPath  = __DIR__ . "/Uploads/" . $newfilename;

                    $moved = false;
                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                        $image = ($ext === 'png') ? @imagecreatefrompng($fileTmp) : @imagecreatefromjpeg($fileTmp);
                        if ($image) {
                            $moved = imagejpeg($image, $targetPath, 70);
                            imagedestroy($image);
                        }
                    }
                    if ($moved === false) {
                        if (!@move_uploaded_file($fileTmp, $targetPath)) {
                            throw new Exception("File upload failed ($fileName)");
                        }
                    }

                    $sql = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, attachment)  VALUES ('$last_insert_id', '$expenditureId', '$newfilename')";
                    if (!mysqli_query($con, $sql)) {
                        throw new Exception("Attachment insert failed: " . mysqli_error($con));
                    }

                    $sqlOrg = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, attachment) 
                       VALUES ('$last_insert_id', '$originalExpenditureId', '$newfilename')";
                    if (!mysqli_query($con, $sqlOrg)) {
                        throw new Exception("Attachment insert failed (original): " . mysqli_error($con));
                    }

                    $keptFiles[] = $newfilename;
                }
            }

            // CASE 3: New appended row â†’ must upload attachmentNEW
            elseif (!empty(array_filter((array)$newRowFiles))) {
                foreach ($_FILES['attachmentNEW']['name'][$index] as $fKey => $fileName) {
                    if (empty($fileName)) continue;

                    $fileTmp = $_FILES['attachmentNEW']['tmp_name'][$index][$fKey];
                    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $newfilename = uniqid("att_", true) . '.' . $ext;
                    $targetPath  = __DIR__ . "/Uploads/" . $newfilename;

                    $moved = false;
                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                        $image = ($ext === 'png') ? @imagecreatefrompng($fileTmp) : @imagecreatefromjpeg($fileTmp);
                        if ($image) {
                            $moved = imagejpeg($image, $targetPath, 70);
                            imagedestroy($image);
                        }
                    }
                    if ($moved === false) {
                        if (!@move_uploaded_file($fileTmp, $targetPath)) {
                            throw new Exception("File upload failed ($fileName)");
                        }
                    }

                    $sql = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, attachment)  VALUES ('$last_insert_id', '$expenditureId', '$newfilename')";
                    if (!mysqli_query($con, $sql)) {
                        throw new Exception("Attachment insert failed (NEW row): " . mysqli_error($con));
                    }

                    $sqlOrg = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, attachment)  VALUES ('$last_insert_id', '$originalExpenditureId', '$newfilename')";
                    if (!mysqli_query($con, $sqlOrg)) {
                        throw new Exception("Attachment insert failed (NEW row original): " . mysqli_error($con));
                    }

                    $keptFiles[] = $newfilename;
                }
            }

            // CASE 4: New appended row but no attachment â†’ validation fail
            elseif (!isset($exeistAttacment[$index]) && empty(array_filter((array)$newRowFiles))) {
                throw new Exception("New row at index $index requires at least one attachment!");
            }

            $rowsInserted++;
            $expenseTotalAmountServrSideCount += $amt;
        }



        if ($rowsInserted === 0) {
            throw new Exception("No rows submitted");
        }

        $updateJournalQuery = "UPDATE exp_journal_entry SET `total_amount`='$expenseTotalAmountServrSideCount' WHERE id='$last_insert_id'";
        if (!mysqli_query($con, $updateJournalQuery)) {
            throw new Exception("Failed to update exp_journal_entry.");
        }


        // === Notification ===
        $notificationmsg = "The journal expense entry for Rs $expenseTotalAmountServrSideCount, with request number $ref_no has been Updated by $Sessionname and is pending verification.";
        saveNotice($con, $last_insert_id, 'Journal Expense', '', "expense/JournalExpense/vwJournlExpense.php?id=$last_insert_id&prv='notif'", '', $notificationmsg, $frstapprvr, $sessionid, $createdDateTime);

        mysqli_commit($con);

        $uploadDir = __DIR__ . "/Uploads/";
        $filesToDelete = array_unique($filesToDeleteid);
        $keptFiles     = array_unique($keptFilesid);
        $toDelete      = array_diff($filesToDelete, $keptFiles);

        foreach ($toDelete as $fileNameid) {
            $res = mysqli_query($con, "SELECT attachment FROM exp_journal_attachment WHERE id='$fileNameid' ");
            while ($row = mysqli_fetch_assoc($res)) {
                $fileName = $row['attachment'];

                $filePath = $uploadDir . $fileName;
                if (is_file($filePath)) {
                    @unlink($filePath);
                }
            }
        }

        echo json_encode(["success" => true, "message" => "Journal Entry Updated: $ref_no", "filesToDelete" => $filesToDelete, "keptFiles" => $keptFiles, "toDelete" => $toDelete]);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(["success" => false, "error" => $e->getMessage()]);
    }
}