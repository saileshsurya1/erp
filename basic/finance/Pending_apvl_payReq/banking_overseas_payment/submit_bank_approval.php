<?php
require_once('../../../config.php');
require_once('../../../auth.php');

include_once('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
// include_once("../../../../erp_reports/all_activity/function.php");
include('functions.php');

$response = [];
// For Insert Page
$approvers = getPaymentApprovers($con);

$first       = explode(",", $approvers['first_approver']);
$second      = explode(",", $approvers['sec_approver']);
$third       = explode(",", $approvers['third_approver']);
$repay_apprv = explode(",", $approvers['repayment_apprv']);

$session_id      = $_SESSION['ERP_SESS_ID'];
$form_session    = $_POST['form_session_id'] ?? '';
$approval_type   = $_POST['approval_type'] ?? '';
$approval_status = $_POST['approval_status'] ?? '';

/* Check logged-in approver */
$isApprover = (in_array($session_id, $first) ||
    in_array($session_id, $second) ||
    in_array($session_id, $third) ||
    in_array($session_id, $repay_apprv)
);

if (!$isApprover || $session_id != $form_session) {
    echo json_encode([
        'status' => 'error',
        'message' => 'You are not authorized to process this payment.'
    ]);
    exit;
}

$payreq_id = isset($_POST['payreq_id']) ? (int)$_POST['payreq_id'] : 0;

if ($payreq_id <= 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid payment request.'
    ]);
    exit;
}

$apprvstg = isset($_POST['approval_status']) ? trim($_POST['approval_status']) : '';

if ($apprvstg === '') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing approval status'
    ]);
    exit;
}

if ($approval_type === 'first_approver' || $approval_type === 'other_approver') {

    $remark   = isset($_POST['remark']) ? trim($_POST['remark']) : '';

    if ($remark === '') {
        echo json_encode([
            'status' => 'error',
            'message' => 'Remark is required.'
        ]);
        exit;
    }

    /* First approver fields */
    if ($approval_type === 'first_approver') {

        $bankacc_id    = isset($_POST['accunt_name']) ? (int)$_POST['accunt_name'] : 0;
        $acc_num       = isset($_POST['acc_num']) ? trim($_POST['acc_num']) : '';
        $exchange_rate = isset($_POST['exchange_rate']) ? (float)$_POST['exchange_rate'] : 0;
        $req_amount    = isset($_POST['req_amount']) ? (float)$_POST['req_amount'] : 0;

        if ($bankacc_id <= 0) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Please select bank account.'
            ]);
            exit;
        }

        if ($acc_num === '') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Account number is required.'
            ]);
            exit;
        }

        if ($exchange_rate <= 0) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid exchange rate.'
            ]);
            exit;
        }

        if ($req_amount <= 0) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid request amount.'
            ]);
            exit;
        }

        if (!isset($_FILES['attachment']) || $_FILES['attachment']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Please upload an attachment.'
            ]);
            exit;
        }

        /* Calculate final amount on server */
        $final_amount = $exchange_rate * $req_amount;
    } else {

        /* Other approver does not need these fields */
        $bankacc_id    = 0;
        $acc_num       = '';
        $exchange_rate = 0;
        $req_amount    = 0;
        $final_amount  = 0;
    }

    /* Attachment is OPTIONAL */
    $file_name = '';
    $file_path = '';
    $compressed_path = '';

    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {

        $attachment = $_FILES['attachment'];

        $allowed_types = ['image/jpeg', 'image/png'];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $file_type = finfo_file($finfo, $attachment['tmp_name']);
        finfo_close($finfo);

        if (!in_array($file_type, $allowed_types, true)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Only JPG, JPEG and PNG files are allowed.'
            ]);
            exit;
        }

        if ($attachment['size'] > 3 * 1024 * 1024) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Attachment size must not exceed 3 MB.'
            ]);
            exit;
        }

        $upload_dir = __DIR__ . '/overseas_approval_upload/';

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $extension = strtolower(pathinfo($attachment['name'], PATHINFO_EXTENSION));
        $file_name = 'overseas_' . $payreq_id . '_' . time() . '_' . uniqid() . '.' . $extension;
        $file_path = $upload_dir . $file_name;

        if (!move_uploaded_file($attachment['tmp_name'], $file_path)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to upload attachment.'
            ]);
            exit;
        }

        $compressed_path = $upload_dir . 'compressed_' . $file_name;
        $compressed_path = compressFile($file_path, $compressed_path, $extension);

        if (!$compressed_path || !file_exists($compressed_path)) {
            if (file_exists($file_path)) {
                unlink($file_path);
            }

            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to compress attachment.'
            ]);
            exit;
        }

        if (file_exists($file_path)) {
            unlink($file_path);
        }

        $file_name = basename($compressed_path);
    }

    mysqli_begin_transaction($con);

    try {
        /* Get old request amount before updating supplier */
        $old_req_amount = 0;

        if ($apprvstg == '1') {
            $old_req_query = mysqli_query($con, "SELECT ttl_reqamt, final_req_amt FROM fin_payment_request_supplier WHERE payreq_id='$payreq_id'");

            if (!$old_req_query) {
                throw new Exception('Failed to fetch old request amount.');
            }

            $old_req_data = mysqli_fetch_object($old_req_query);

            if (!$old_req_data) {
                throw new Exception('Supplier payment request not found.');
            }

            $old_req_amount     = (float)$old_req_data->final_req_amt;
            // $old_trnsprt_amount = (float)$old_req_data->final_req_amt - (float)$old_req_data->ttl_reqamt;
            // $req_amount        += (float)$old_trnsprt_amount;
        }

        /* Insert approval record */
        $sql = "INSERT INTO fin_overseas_payment_approval (payreq_id, bankacc_id, acc_num, exchange_rate, req_amount, final_amount, old_req_amount, attachment, remark, created_on, updated_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)";

        $stmt = mysqli_prepare($con, $sql);

        if (!$stmt) {
            throw new Exception('Failed to prepare approval query.');
        }

        mysqli_stmt_bind_param($stmt, "iisddddssi", $payreq_id, $bankacc_id, $acc_num, $exchange_rate, $req_amount, $final_amount, $old_req_amount, $file_name, $remark, $session_id);

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception('Failed to insert approval record.');
        }

        mysqli_stmt_close($stmt);

        /* Update payment request */
        if (!mysqli_query($con, "UPDATE fin_all_pay_request SET bank_payment_sts='$apprvstg' WHERE pay_request_id='$payreq_id'")) {
            throw new Exception('Failed to update payment approval status.');
        }

        /* Update supplier request amount only on final approval */
        // if ($apprvstg == '1') {
        //     if (!mysqli_query($con, "UPDATE fin_payment_request_supplier SET final_req_amt='$req_amount' WHERE payreq_id='$payreq_id'")) {
        //         throw new Exception('Failed to update supplier request amount.');
        //     }
        // }

        mysqli_commit($con);

        $response = [
            'status' => 'success',
            'message' => 'Overseas payment approved successfully.'
        ];
    } catch (Exception $e) {

        mysqli_rollback($con);

        if (!empty($compressed_path) && file_exists($compressed_path)) {
            unlink($compressed_path);
        }

        if (!empty($file_path) && file_exists($file_path)) {
            unlink($file_path);
        }

        $response = [
            'status' => 'error',
            'message' => $e->getMessage()
        ];
    }
    // Reject
} elseif ($approval_type === 'repayment') {

    /* Check repayment approver */
    if (!in_array($session_id, $repay_apprv)) {
        echo json_encode(['status' => 'error', 'message' => 'You are not authorized for repayment approval.']);
        exit;
    }

    /* Check repayment status */
    $status_query = mysqli_query($con, "SELECT bank_payment_sts FROM fin_all_pay_request WHERE pay_request_id='$payreq_id'");
    $status_data = mysqli_fetch_object($status_query);

    if (!$status_data) {
        echo json_encode(['status' => 'error', 'message' => 'Payment request not found.']);
        exit;
    }

    if (!in_array($status_data->bank_payment_sts, ['4', '5', '6'])) {
        echo json_encode(['status' => 'error', 'message' => 'This payment request is not available for repayment approval.']);
        exit;
    }

    /* Remark is required */
    $remark = isset($_POST['remark']) ? trim($_POST['remark']) : '';

    if ($remark === '') {
        echo json_encode(['status' => 'error', 'message' => 'Remark is required.']);
        exit;
    }

    /* Attachment is optional */
    $file_name       = '';
    $file_path       = '';
    $compressed_path = '';

    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
        $attachment = $_FILES['attachment'];

        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $file_type = finfo_file($finfo, $attachment['tmp_name']);
        finfo_close($finfo);

        if (!in_array($file_type, $allowed_types, true)) {
            echo json_encode(['status' => 'error', 'message' => 'Only JPG, JPEG, PNG, GIF and WEBP images are allowed.']);
            exit;
        }

        if ($attachment['size'] > 5 * 1024 * 1024) {
            echo json_encode(['status' => 'error', 'message' => 'Attachment size must not exceed 5 MB.']);
            exit;
        }

        $upload_dir = __DIR__ . '/overseas_approval_upload/';

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $extension = strtolower(pathinfo($attachment['name'], PATHINFO_EXTENSION));

        $file_name = 'repayment_' . $payreq_id . '_' . time() . '_' . uniqid() . '.' . $extension;
        $file_path = $upload_dir . $file_name;

        if (!move_uploaded_file($attachment['tmp_name'], $file_path)) {
            echo json_encode(['status' => 'error', 'message' => 'Failed to upload attachment.']);
            exit;
        }

        $compressed_path = $upload_dir . 'compressed_' . $file_name;
        $compressed_path = compressFile($file_path, $compressed_path, $extension);

        if (!$compressed_path || !file_exists($compressed_path)) {
            if (file_exists($file_path)) {
                unlink($file_path);
            }

            echo json_encode(['status' => 'error', 'message' => 'Failed to compress attachment.']);
            exit;
        }

        if (file_exists($file_path)) {
            unlink($file_path);
        }

        $file_name = basename($compressed_path);
    }

    mysqli_begin_transaction($con);

    try {
        /* Insert repayment approval record */
        $sql = "INSERT INTO fin_overseas_payment_approval (payreq_id, bankacc_id, acc_num, exchange_rate, req_amount, final_amount, attachment, remark, created_on, updated_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)";

        $stmt = mysqli_prepare($con, $sql);

        if (!$stmt) {
            throw new Exception('Failed to prepare repayment approval query.');
        }

        $bankacc_id    = 0;
        $acc_num       = '';
        $exchange_rate = 0;
        $req_amount    = 0;
        $final_amount  = 0;

        mysqli_stmt_bind_param($stmt, "iisdddssi", $payreq_id, $bankacc_id, $acc_num, $exchange_rate, $req_amount, $final_amount, $file_name, $remark, $session_id);

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception('Failed to insert repayment approval record.');
        }

        mysqli_stmt_close($stmt);

        if (!mysqli_query($con, "UPDATE fin_all_pay_request SET bank_payment_sts='0' WHERE pay_request_id='$payreq_id'")) {
            throw new Exception('Failed to update repayment approval status.');
        }

        mysqli_commit($con);

        $response = ['status' => 'success', 'message' => 'Repayment approved successfully.'];
    } catch (Exception $e) {
        mysqli_rollback($con);

        if (!empty($compressed_path) && file_exists($compressed_path)) {
            unlink($compressed_path);
        }

        if (!empty($file_path) && file_exists($file_path)) {
            unlink($file_path);
        }

        $response = ['status' => 'error', 'message' => $e->getMessage()];
    }
} elseif ($approval_type === 'reject') {

    $remark = isset($_POST['remark']) ? trim($_POST['remark']) : '';

    if ($remark === '') {
        echo json_encode([
            'status' => 'error',
            'message' => 'Reject remark is required.'
        ]);
        exit;
    }

    mysqli_begin_transaction($con);

    try {

        /*
         * approval_status = 4
         */
        if ($approval_status == '4') {

            mysqli_query($con, "UPDATE fin_all_pay_request SET bank_payment_sts='$apprvstg', payreq_status='6' WHERE pay_request_id='$payreq_id'");
        } else {

            mysqli_query($con, "UPDATE fin_all_pay_request SET bank_payment_sts='0', payreq_status='1' WHERE pay_request_id='$payreq_id'");
        }

        mysqli_commit($con);

        $response = [
            'status' => 'success',
            'message' => 'Payment request rejected successfully.'
        ];
    } catch (Exception $e) {

        mysqli_rollback($con);

        $response = [
            'status' => 'error',
            'message' => $e->getMessage()
        ];
    }
} else {

    $response = [
        'status' => 'error',
        'message' => 'Invalid approval type.'
    ];
}

echo json_encode($response);
