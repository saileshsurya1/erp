<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";

header('Content-Type: application/json');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
date_default_timezone_set('Asia/Kolkata');

$sessionid =  ($_SESSION['ERP_SESS_ID'] ?? 0);
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'] ?? '';
$now = date('Y-m-d H:i:s');
$ipaddress = $_SERVER['REMOTE_ADDR'];
$tx = false;
$uploaded = [];
$old_files = [];

try {
    if ($_SERVER['REQUEST_METHOD'] != 'POST') {
        throw new Exception('Invalid request method.');
    }
    if ($sessionid <= 0) {
        throw new Exception('Your session has expired. Please login again.');
    }

    $request_id =  (int) ($_POST['request_id'] ?? 0);
    $is_edit = $request_id > 0;
    $debtor_id =  (int) ($_POST['debtor_id'] ?? 0); // fin_customers.id
    $type_txt = $_POST['change_type'] ?? '';
    $message = trim($_POST['message'] ?? '');
    $new_pan = strtoupper(trim($_POST['new_pan'] ?? ''));
    $new_gstin = strtoupper(trim($_POST['new_gstin'] ?? ''));

    $change_type = ['pan' => 1, 'gstin' => 2, 'both' => 3][$type_txt] ?? 0;
    $needPan = ($change_type == 1 || $change_type == 3);
    $needGst = ($change_type == 2 || $change_type == 3);

    /* ---------- Validation ---------- */
    if ($debtor_id <= 0) {
        throw new Exception('Please select a debtor.');
    }
    if ($change_type == 0) {
        throw new Exception('Please select PAN, GSTIN / UIN or Both.');
    }
    if ($needPan && !preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $new_pan)) {
        throw new Exception('Enter a valid PAN (e.g. ABCDE1234F).');
    }
    if ($needGst && !preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][0-9A-Z]Z[0-9A-Z]$/', $new_gstin)) {
        throw new Exception('Enter a valid GSTIN / UIN (15 characters).');
    }
    if ($message == '') {
        throw new Exception('Message is required.');
    }
    if (mb_strlen($message) > 1000) {
        throw new Exception('Message cannot be more than 1000 characters.');
    }

    if (!$needPan) {
        $new_pan = '';
    }
    if (!$needGst) {
        $new_gstin = '';
    }

    mysqli_begin_transaction($con);
    $tx = true;

    /* ---------- Old PAN / GSTIN from fin_customers (only these two) ---------- */
    $dwhere = "id = '$debtor_id' AND cust_status = 1";
    $old_pan = getDbResult($con, 'pan', 'fin_customers', $dwhere);
    $old_gstin = getDbResult($con, 'gstin', 'fin_customers', $dwhere);

    if ($old_pan === null) {
        throw new Exception('Selected debtor not found.');
    }
    if (strpos((string) $old_pan, 'Error In getDbResult') === 0) {
        throw new Exception('Unable to read the debtor details.');
    }

    $old_pan = mysqli_real_escape_string($con, $old_pan);
    $old_gstin = mysqli_real_escape_string($con, (string) $old_gstin);

    /* ---------- Organisation / Project / Sub project of the logged-in (created by) user ---------- */
    $orgArr = getOrgPrjSubprj($con, $sessionid);
    $org_id = (int) ($orgArr[0] ?? 0);
    $project_id = (int) ($orgArr[1] ?? 0);      // project id
    $subproj_id = (int) ($orgArr[2] ?? 0);   // sub project id

    // same rule as the debtor combo: any request that is not rejected (status 6) blocks a new one
    $dup = getDbResult($con, 'id', 'debtor_details', "debtor_id = '$debtor_id' AND status != '6' AND id <> '$request_id'");
    if (!empty($dup)) {
        throw new Exception('A request already exists for this debtor.');
    }

    $oldRow = null;
    if ($is_edit) { 
        // editable: fresh request (status 0, stage 0) OR sent back for recheck (status 3)
        $chk = mysqli_query($con, "SELECT id, pan_attachment, gstin_attachment, attachment FROM debtor_details WHERE id = '$request_id' AND created_by = '$sessionid' AND ((status = '0' AND stage_no = '0') OR status = '3') FOR UPDATE");
        $oldRow = mysqli_fetch_assoc($chk);
        if (!$oldRow) {
            throw new Exception('Request not found or it can no longer be edited.');
        }
    }

    $saved = ['pan_document' => '', 'gst_document' => '', 'attachment' => ''];
    $labels = ['pan_document' => 'PAN document', 'gst_document' => 'GST document', 'attachment' => 'Attachment'];
    $docExt = ['pdf', 'jpg', 'jpeg', 'png'];
    $exts = ['pan_document' => $docExt, 'gst_document' => $docExt, 'attachment' => ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx', 'xls', 'xlsx']];
    $mimes = [
        'pdf' => ['application/pdf'],
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
        'doc' => ['application/msword', 'application/x-ole-storage'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
        'xls' => ['application/vnd.ms-excel', 'application/x-ole-storage'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip']
    ];

    foreach ($saved as $key => $v) {
        if (($key == 'pan_document' && !$needPan) || ($key == 'gst_document' && !$needGst) || empty($_FILES[$key]['name'])) {
            continue;
        }

        $err = $_FILES[$key]['error'];
        if ($err == UPLOAD_ERR_INI_SIZE || $err == UPLOAD_ERR_FORM_SIZE) {
            throw new Exception($labels[$key] . ' is larger than the allowed size.');
        }
        if ($err != UPLOAD_ERR_OK) {
            throw new Exception($labels[$key] . ' upload failed. Please try again.');
        }
        if ($_FILES[$key]['size'] > 5242880) {
            throw new Exception($labels[$key] . ' exceeds 5 MB.');
        }

        $ext = strtolower(pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $exts[$key])) {
            throw new Exception('Invalid ' . $labels[$key] . ' format. Allowed: ' . implode(', ', $exts[$key]) . '.');
        }
        if (!is_uploaded_file($_FILES[$key]['tmp_name'])) {
            throw new Exception('Invalid uploaded file.');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES[$key]['tmp_name']);
        if (!in_array($mime, $mimes[$ext], true)) {
            throw new Exception($labels[$key] . ' content does not match the file format.');
        }

        $dir = __DIR__ . '/uploads/debtor_details/';
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
            throw new Exception('Unable to create the upload folder on the server.');
        }

        $filename = $key . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        if (!move_uploaded_file($_FILES[$key]['tmp_name'], $dir . $filename)) {
            throw new Exception('Unable to save the ' . $labels[$key] . ' on the server.');
        }

        $uploaded[] = $dir . $filename;
        $saved[$key] = 'uploads/debtor_details/' . $filename;
    }

    if ($needPan && $saved['pan_document'] == '' && (!$is_edit || empty($oldRow['pan_attachment']))) {
        throw new Exception('PAN supporting document is required.');
    }
    if ($needGst && $saved['gst_document'] == '' && (!$is_edit || empty($oldRow['gstin_attachment']))) {
        throw new Exception('GST supporting document is required.');
    }

    $msg = mysqli_real_escape_string($con, $message);
    $npan_val = $needPan ? "'" . mysqli_real_escape_string($con, $new_pan) . "'" : "NULL";
    $ngst_val = $needGst ? "'" . mysqli_real_escape_string($con, $new_gstin) . "'" : "NULL";
    $pan_att = $needPan ? "'" . mysqli_real_escape_string($con, $saved['pan_document']) . "'" : "NULL";
    $gst_att = $needGst ? "'" . mysqli_real_escape_string($con, $saved['gst_document']) . "'" : "NULL";
    $att_val = "'" . mysqli_real_escape_string($con, $saved['attachment']) . "'";

    /* ---------- Insert or update request ---------- */
    if ($is_edit) {

        $pan_set = $needPan ? ($saved['pan_document'] != '' ? "pan_attachment = $pan_att" : "pan_attachment = pan_attachment") : "pan_attachment = NULL";
        $gst_set = $needGst ? ($saved['gst_document'] != '' ? "gstin_attachment = $gst_att" : "gstin_attachment = gstin_attachment") : "gstin_attachment = NULL";
        $att_set = ($saved['attachment'] != '') ? ", attachment = $att_val" : '';

        mysqli_query($con, "UPDATE debtor_details SET debtor_id = '$debtor_id', change_type = '$change_type', old_pan = '$old_pan', old_gstin = '$old_gstin', pan_number = $npan_val, gstin_number = $ngst_val, $pan_set, $gst_set, msg = '$msg', project_id = '$project_id', subproj_id = '$subproj_id', org_id = '$org_id', status = '0', stage_no = '0' $att_set WHERE id = '$request_id'");

        if ($saved['pan_document'] != '' || !$needPan) {
            $old_files[] = $oldRow['pan_attachment'];
        }
        if ($saved['gst_document'] != '' || !$needGst) {
            $old_files[] = $oldRow['gstin_attachment'];
        }
        if ($saved['attachment'] != '') {
            $old_files[] = $oldRow['attachment'];
        }

        mysqli_query($con, "UPDATE debtor_details_history SET status = '0' WHERE dd_id = '$request_id'");
    } else {
        mysqli_query($con, "INSERT INTO debtor_details (debtor_id, change_type, old_pan, old_gstin, pan_number, gstin_number, pan_attachment, gstin_attachment, msg, attachment, project_id, subproj_id, org_id, created_by, created_date, status, stage_no) VALUES ('$debtor_id', '$change_type', '$old_pan', '$old_gstin', $npan_val, $ngst_val, $pan_att, $gst_att, '$msg', $att_val, '$project_id', '$subproj_id', '$org_id', '$sessionid', '$now', '0', '0')");

        $request_id = mysqli_insert_id($con);
        if ($request_id <= 0) {
            throw new Exception('Unable to generate the request number. Please try again.');
        }
    }

    $request_uid = 'DD' . $request_id;
    mysqli_query($con, "UPDATE debtor_details SET deb_req = '$request_uid' WHERE id = '$request_id'");

    $remark_sql = $is_edit ? 'Updated and Request Raised' : 'Request Raised';
    $hmsg = mysqli_real_escape_string($con, mb_substr($message, 0, 250));

    mysqli_query($con, "INSERT INTO debtor_details_history (dd_id, pan, gstin, created_by, created_on, status, stage_no, msg, remark, ip_address, hold_days) VALUES ('$request_id', $npan_val, $ngst_val, '$sessionid', '$now', '0', '0', '$hmsg', '$remark_sql', '$ipaddress', NULL)");

    $menuurl = "master_fin/customer/debtor_details/approve_debtor_details.php?type=pending";
    $menuid = getMenuById($con, $menuurl);
    $dept_id = getdeptid($con, $sessionid);

    if (empty($menuid) || strpos((string) $menuid, 'Error') === 0) {
        throw new Exception('Approval menu is not configured. Please contact the administrator.');
    }
    if (empty($dept_id) || strpos((string) $dept_id, 'Error') === 0) {
        throw new Exception('Your department is not set. Please contact the administrator.');
    }

    $employeeid = getapprover($con, $menuid, '0', '0', '', '', $dept_id, '', $sessionid, 'debtor_details_history', 'dd_id', $request_id, 'status', 'stage_no', 'created_by', $org_id);

    if (!is_string($employeeid) || trim($employeeid) == '' || strpos($employeeid, 'Error') === 0) {
        error_log('Debtor details: approver not configured | menuid=' . $menuid . ' | dept=' . $dept_id . ' | approver=' . var_export($employeeid, true));
        throw new Exception('First-stage approver is not configured for your department. Please contact the administrator.');
    }

    $approvers = array_unique(array_filter(array_map('intval', explode(',', $employeeid))));
    if (empty($approvers)) {
        throw new Exception('No valid first-stage approver found. Please contact the administrator.');
    }

    $notifLink = "master_fin/customer/debtor_details/approve_debtor_details.php?type=pending&request_id=$request_id&prv=notif";
    $status_type = $is_edit ? 'Update' : 'Added';
    $notifText = "Debtor Details Change No: " . $request_uid . " " . $status_type . " By " . $Sessionname . " Pending for approval In First Stage";

    foreach ($approvers as $approver) {
        saveNotice($con, $request_id, 'Debtor Details Change', '', $notifLink, '', $notifText, $approver, $sessionid, $now);
    }

    mysqli_commit($con);
    $tx = false;

    foreach ($old_files as $of) {
        if ($of != '' && strpos($of, 'uploads/debtor_details/') === 0 && strpos($of, '..') === false && is_file(__DIR__ . '/' . $of)) {
            @unlink(__DIR__ . '/' . $of);
        }
    }

    $_SESSION['msg'] = $is_edit ? "Debtor Details Update Successfully" : "Debtor Details Added Successfully";

    echo json_encode(['status' => 'success', 'message' => $_SESSION['msg'], 'request_id' => $request_id, 'sts_dtls' => ($is_edit ? 'Update' : 'Raised')]);
    exit;

} catch (Throwable $e) {
    if ($tx) {
        mysqli_rollback($con);
    }
    foreach ($uploaded as $f) {
        if (is_file($f)) {
            @unlink($f);
        }
    }

    // Show only known exception messages to the user; SQL/system errors go to the log only
    $known = ($e instanceof Exception) && !($e instanceof mysqli_sql_exception);
    if (!$known) {
        error_log('Debtor details error: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
        $_SESSION['errmsg'] = "Something Went Wrong.";
    }

    echo json_encode(['status' => 'error', 'message' => $known ? $e->getMessage() : 'Unexpected error while saving the request. Please try again or contact the administrator.']);
}
?>