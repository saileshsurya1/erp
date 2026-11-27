<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";

header('Content-Type: application/json');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
date_default_timezone_set('Asia/Kolkata');

$sessionid   = (int) ($_SESSION['ERP_SESS_ID'] ?? 0);
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'] ?? '';
$now         = date('Y-m-d H:i:s');
$ipaddress   = $_SERVER['REMOTE_ADDR'];
$tx          = false;
$debug       = true;   // true = show the real error message; set false after testing
$uploaded    = [];     // files saved in this request (deleted again if anything fails)
$old_files   = [];     // replaced files (deleted only after commit)

/* ---------- helper: save one uploaded file ---------- */
function saveFile($key, $dir, $allowed, &$uploaded)
{
    if (empty($_FILES[$key]['name'])) { return ''; }

    $err = $_FILES[$key]['error'];
    if ($err == UPLOAD_ERR_INI_SIZE || $err == UPLOAD_ERR_FORM_SIZE) { throw new Exception('File is larger than the allowed size.'); }
    if ($err != UPLOAD_ERR_OK) { throw new Exception('File upload failed. Please try again.'); }
    if ($_FILES[$key]['size'] > 5242880) { throw new Exception('File exceeds 5 MB.'); }

    $ext = strtolower(pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) { throw new Exception('Invalid file format. Allowed: ' . implode(', ', $allowed)); }
    if (!is_uploaded_file($_FILES[$key]['tmp_name'])) { throw new Exception('Invalid uploaded file.'); }

    $mimes = [
        'pdf'  => ['application/pdf'],
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png'  => ['image/png'],
        'doc'  => ['application/msword', 'application/x-ole-storage'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
        'xls'  => ['application/vnd.ms-excel', 'application/x-ole-storage'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip']
    ];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES[$key]['tmp_name']);
    if (!in_array($mime, $mimes[$ext], true)) { throw new Exception('File content does not match the file format.'); }

    $name = $key . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($_FILES[$key]['tmp_name'], $dir . $name)) { throw new Exception('Unable to save the file.'); }

    $uploaded[] = $dir . $name;
    return 'uploads/debtor_bank_details/' . $name;
}

/* ---------- helper: notify first stage approvers ---------- */
function notifyFirstStage($con, $menuid, $dept_id, $sessionid, $org_id, $request_id, $Sessionname, $now, $is_update)
{
    $employeeid = getapprover($con, $menuid, '0', '0', '', '', $dept_id, '', $sessionid, 'debtor_bank_details_history', 'dd_id', $request_id, 'status', 'stage_no', 'created_by', $org_id);
    if (!is_string($employeeid) || trim($employeeid) == '' || strpos($employeeid, 'Error') === 0) {
        throw new Exception('First-stage approver is not configured for your department. Please contact the administrator.');
    }
    $approvers = array_unique(array_filter(array_map('intval', explode(',', $employeeid))));
    if (empty($approvers)) {
        throw new Exception('No valid first-stage approver found. Please contact the administrator.');
    }

    $request_uid = 'DBD' . $request_id;
    $status_type = $is_update ? 'Updated' : 'Added';
    $notifLink   = "master_fin/customer/debtor_bank_details/approve_debtor_bank_details.php&request_id=$request_id&prv=notif";
    $notifText   = "Debtor Bank Details Change No: $request_uid $status_type By $Sessionname Pending for approval In First Stage";
    foreach ($approvers as $approver) {
        saveNotice($con, $request_id, 'Debtor Bank Details Change', '', $notifLink, '', $notifText, $approver, $sessionid, $now);
    }
}

try {
    if ($_SERVER['REQUEST_METHOD'] != 'POST') { throw new Exception('Invalid request method.'); }
    if ($sessionid <= 0) { throw new Exception('Your session has expired. Please login again.'); }

    $debtor_id = (int) ($_POST['debtor_id'] ?? 0);          // fin_customers.id = beneficiary_nm
    $message   = trim($_POST['message'] ?? '');
    $banks     = $_POST['bank'] ?? [];
    $edit_id   = (int) ($_POST['edit_id'] ?? 0);            // > 0 = editing an existing request
    $is_edit   = $edit_id > 0;

    if ($debtor_id <= 0) { throw new Exception('Please select a debtor.'); }
    if ($message == '') { throw new Exception('Message is required.'); }
    if (mb_strlen($message) > 1000) { throw new Exception('Message cannot be more than 1000 characters.'); }
    if (empty($banks) || !is_array($banks)) { throw new Exception('No bank details found.'); }

    // one request = one bank row, so in edit mode only the first row is used
    if ($is_edit) { $banks = array_slice($banks, 0, 1, true); }

    mysqli_begin_transaction($con);
    $tx = true;

    /* ---------- edit mode: must be yours, fresh (status 0 / stage 0) OR sent back for recheck (status 3) ---------- */
    $oldReq = null;
    if ($is_edit) {
        $chk = mysqli_query($con, "SELECT id, attachment, new_bnkdtls_attch, old_bnkdtls_attch FROM debtor_bank_details
            WHERE id = '$edit_id' AND debtor_id = '$debtor_id' AND created_by = '$sessionid'
            AND ((status = '0' AND stage_no = '0') OR status = '3') FOR UPDATE");
        $oldReq = mysqli_fetch_assoc($chk);
        if (!$oldReq) { throw new Exception('This request cannot be edited.'); }
    }

    /* ---------- another open request for the same debtor blocks a new one ---------- */
    // open = status 0 (pending) or 3 (sent back for recheck). Remove this block if you want several open requests per debtor.
    if (!$is_edit) {
        $dup = getDbResult($con, 'id', 'debtor_bank_details', "debtor_id = '$debtor_id' AND status IN ('0','3')");
        if (!empty($dup) && strpos((string) $dup, 'Error') !== 0) {
            throw new Exception('A bank details request is already open for this debtor.');
        }
    }

    // org / project / sub project of logged in user
    $orgArr     = getOrgPrjSubprj($con, $sessionid);
    $org_id     = (int) ($orgArr[0] ?? 0);
    $project_id = (int) ($orgArr[1] ?? 0);
    $subproj_id = (int) ($orgArr[2] ?? 0);

    // approval menu + department
    $menuurl = "master_fin/customer/debtor_bank_details/approve_debtor_bank_details.php";
    $menuid  = getMenuById($con, $menuurl);
    $dept_id = getdeptid($con, $sessionid);
    if (empty($menuid) || strpos((string) $menuid, 'Error') === 0) { throw new Exception('Approval menu is not configured. Please contact the administrator.'); }
    if (empty($dept_id) || strpos((string) $dept_id, 'Error') === 0) { throw new Exception('Your department is not set. Please contact the administrator.'); }

    // supporting document (optional)
    $dir = __DIR__ . '/uploads/debtor_bank_details/';
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) { throw new Exception('Unable to create the upload folder.'); }
    $msg_file = saveFile('attachment', $dir, ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx', 'xls', 'xlsx'], $uploaded);

    $msg        = mysqli_real_escape_string($con, $message);
    $hmsg       = mysqli_real_escape_string($con, mb_substr($message, 0, 250));
    $attachment = mysqli_real_escape_string($con, $msg_file);

    $count    = 0;
    $notified = [];

    foreach ($banks as $i => $b) {
        $ben_id = (int) ($b['id'] ?? 0);

        // ---- old values (existing master row) ----
        $q   = mysqli_query($con, "SELECT * FROM fin_beneficiary_accuntdtls WHERE id = '$ben_id' AND beneficiary_nm = '$debtor_id'");
        $old = mysqli_fetch_assoc($q);
        if (!$old) { continue; }

        $old_accunt_type  = mysqli_real_escape_string($con, (string) $old['accunt_type']);
        $old_account_no   = mysqli_real_escape_string($con, (string) $old['account_no']);
        $old_banknm       = mysqli_real_escape_string($con, (string) $old['banknm']);
        $old_branchnam    = mysqli_real_escape_string($con, (string) $old['branchnam']);
        $old_domtic_ifsc  = mysqli_real_escape_string($con, (string) $old['domtic_ifsc']);
        $old_swift_code   = mysqli_real_escape_string($con, (string) $old['swift_code']);
        $old_bnkdtls      = mysqli_real_escape_string($con, (string) $old['bnkdtls_attch']);
        $old_primary      = mysqli_real_escape_string($con, (string) $old['primry_ac_stus']);

        // ---- new values (from form) ----
        $new_accunt_type  = mysqli_real_escape_string($con, trim($b['accunt_type'] ?? ''));
        $new_account_no   = mysqli_real_escape_string($con, trim($b['account_no'] ?? ''));
        $new_banknm       = mysqli_real_escape_string($con, trim($b['banknm'] ?? ''));
        $new_branchnam    = mysqli_real_escape_string($con, trim($b['branchnam'] ?? ''));
        $new_domtic_ifsc  = mysqli_real_escape_string($con, strtoupper(trim($b['domtic_ifsc'] ?? '')));
        $new_swift_code   = mysqli_real_escape_string($con, trim($b['swift_code'] ?? ''));

        $file = saveFile('bnkdtls_attch_' . (int) $i, $dir, ['pdf', 'jpg', 'jpeg', 'png'], $uploaded);

        /* =====================================================================
           EDIT / RECHECK : update the same request, send it back to first stage
           ===================================================================== */
        if ($is_edit) {
            // keep the file already on the request if no new one was chosen
            $keep_file   = (string) $oldReq['new_bnkdtls_attch'];
            $new_bnkdtls = ($file != '') ? mysqli_real_escape_string($con, $file) : mysqli_real_escape_string($con, $keep_file);
            $att_set     = ($msg_file != '') ? ", attachment = '$attachment'" : '';

            mysqli_query($con, "UPDATE debtor_bank_details SET
                new_accunt_type = '$new_accunt_type', new_account_no = '$new_account_no', new_banknm = '$new_banknm', new_branchnam = '$new_branchnam',
                new_domtic_ifsc = '$new_domtic_ifsc', new_swift_code = '$new_swift_code', new_bnkdtls_attch = '$new_bnkdtls', msg = '$msg',
                project_id = '$project_id', subproj_id = '$subproj_id', org_id = '$org_id',
                status = '0', stage_no = '0' $att_set
                WHERE id = '$edit_id' AND created_by = '$sessionid' AND ((status = '0' AND stage_no = '0') OR status = '3')");

            // old files to remove after commit (never the master's own file)
            if ($file != '' && $keep_file != '' && $keep_file != (string) $oldReq['old_bnkdtls_attch'] && $keep_file != (string) $old['bnkdtls_attch']) {
                $old_files[] = $keep_file;
            }
            if ($msg_file != '' && !empty($oldReq['attachment'])) {
                $old_files[] = $oldReq['attachment'];
            }

            // same as debtor_details: earlier history rows go back to status 0 for the new round
            mysqli_query($con, "UPDATE debtor_bank_details_history SET status = '0' WHERE dd_id = '$edit_id'");

            mysqli_query($con, "INSERT INTO debtor_bank_details_history
                (dd_id, created_by, created_on, status, stage_no, msg, remark, ip_address, hold_days,
                 new_accunt_type, new_account_no, new_banknm, new_branchnam, new_domtic_ifsc, new_swift_code, new_bnkdtls_attch, new_primry_ac_stus)
                VALUES
                ('$edit_id', '$sessionid', '$now', '0', '0', '$hmsg', 'Updated and Request Raised', '$ipaddress', NULL,
                 '$new_accunt_type', '$new_account_no', '$new_banknm', '$new_branchnam', '$new_domtic_ifsc', '$new_swift_code', '$new_bnkdtls', '$old_primary')");

            notifyFirstStage($con, $menuid, $dept_id, $sessionid, $org_id, $edit_id, $Sessionname, $now, true);

            $notified[] = $edit_id;
            $count++;
            continue;
        }

        /* =====================================================================
           ADD : new request
           ===================================================================== */
        $new_bnkdtls = ($file != '') ? mysqli_real_escape_string($con, $file) : $old_bnkdtls;   // keep old file if none chosen

        mysqli_query($con, "INSERT INTO debtor_bank_details
            (req_no, debtor_id,
             old_accunt_type, old_account_no, old_banknm, old_branchnam, old_domtic_ifsc, old_swift_code, old_bnkdtls_attch,
             new_accunt_type, new_account_no, new_banknm, new_branchnam, new_domtic_ifsc, new_swift_code, new_bnkdtls_attch, new_primry_ac_stus,
             msg, attachment, project_id, subproj_id, org_id, created_by, created_date, status, stage_no)
            VALUES
            ('', '$debtor_id',
             '$old_accunt_type', '$old_account_no', '$old_banknm', '$old_branchnam', '$old_domtic_ifsc', '$old_swift_code', '$old_bnkdtls',
             '$new_accunt_type', '$new_account_no', '$new_banknm', '$new_branchnam', '$new_domtic_ifsc', '$new_swift_code', '$new_bnkdtls', '$old_primary',
             '$msg', '$attachment', '$project_id', '$subproj_id', '$org_id', '$sessionid', '$now', '0', '0')");
        $request_id = mysqli_insert_id($con);
        if ($request_id <= 0) { throw new Exception('Unable to generate the request number. Please try again.'); }

        $request_uid = 'DBD' . $request_id;
        mysqli_query($con, "UPDATE debtor_bank_details SET req_no = '$request_uid' WHERE id = '$request_id'");

        // ---- history insert (status 0, stage 0, remark) ----
        mysqli_query($con, "INSERT INTO debtor_bank_details_history
            (dd_id, created_by, created_on, status, stage_no, msg, remark, ip_address, hold_days,
             new_accunt_type, new_account_no, new_banknm, new_branchnam, new_domtic_ifsc, new_swift_code, new_bnkdtls_attch, new_primry_ac_stus)
            VALUES
            ('$request_id', '$sessionid', '$now', '0', '0', '$hmsg', 'Request Raised', '$ipaddress', NULL,
             '$new_accunt_type', '$new_account_no', '$new_banknm', '$new_branchnam', '$new_domtic_ifsc', '$new_swift_code', '$new_bnkdtls', '$old_primary')");

        // ---- first stage approver + notification ----
        notifyFirstStage($con, $menuid, $dept_id, $sessionid, $org_id, $request_id, $Sessionname, $now, false);

        $notified[] = $request_id;
        $count++;
    }

    if ($count == 0) { throw new Exception('Bank details not found for this debtor.'); }

    mysqli_commit($con);
    $tx = false;

    // remove replaced files only after the commit succeeded
    foreach ($old_files as $of) {
        if ($of != '' && strpos($of, 'uploads/debtor_bank_details/') === 0 && strpos($of, '..') === false && is_file(__DIR__ . '/' . $of)) {
            @unlink(__DIR__ . '/' . $of);
        }
    }

    $_SESSION['msg'] = $is_edit ? "Debtor Bank Details Request Updated Successfully" : "Debtor Bank Details Request Added Successfully";
    echo json_encode(['status' => 'success', 'message' => $_SESSION['msg'], 'request_id' => $notified[0], 'sts_dtls' => ($is_edit ? 'Update' : 'Raised')]);
    exit;

} catch (Throwable $e) {
    if ($tx) { mysqli_rollback($con); }
    foreach ($uploaded as $f) { if (is_file($f)) { @unlink($f); } }

    $known = ($e instanceof Exception) && !($e instanceof mysqli_sql_exception);
    if (!$known) {
        error_log('Debtor bank details error: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
        $_SESSION['errmsg'] = "Something Went Wrong.";
    }
    echo json_encode(['status' => 'error', 'message' => ($known || $debug) ? $e->getMessage() : 'Unexpected error while saving the request. Please try again or contact the administrator.']);
}
?>