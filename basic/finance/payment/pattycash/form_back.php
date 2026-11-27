<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');


// Only process POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize and fetch input
    $payment_type     = isset($_POST['payment_type']) ? (int)$_POST['payment_type'] : 0;
    $org_id           = isset($_POST['org_id']) ? (int)$_POST['org_id'] : 0;
    $prj_id           = isset($_POST['project']) ? (int)$_POST['project'] : 0;
    $sub_id           = isset($_POST['subproject']) ? (int)$_POST['subproject'] : 0;
    $head             = isset($_POST['othrhead']) ? (int)$_POST['othrhead'] : 0;
    $payment_creditor = isset($_POST['payment_creditor']) ? (int)$_POST['payment_creditor'] : 0;
    $patty_acc_number = isset($_POST['account_id']) ? mysqli_real_escape_string($con, $_POST['account_id']) : '';
    $patty_operator   = isset($_POST['patty_operator_id']) ? (int)$_POST['patty_operator_id'] : 0;
    $patty_maxlimit   = isset($_POST['max_limit']) ? (float)$_POST['max_limit'] : 0;
    $req_amount       = isset($_POST['reqAmnt']) ? (float)$_POST['reqAmnt'] : 0;
    $utr_no           = isset($_POST['utr_no']) ? mysqli_real_escape_string($con, $_POST['utr_no']) : '';
    $remark           = isset($_POST['remark']) ? mysqli_real_escape_string($con, $_POST['remark']) : '';
    $created_by       = $_SESSION['ERP_SESS_ID'];
    $payment_request_for = 'Patty_cash';



    // Set request_by and request_date directly
    $request_by   = $_SESSION['ERP_SESS_ID'];
    $request_date = date('Y-m-d');

    // Fetch employee code
    $emp_id = getemployeedetails($con, $_SESSION['ERP_SESS_ID']);
    if (preg_match('/^(.*?)\((.*?),(.*?),(.*?)\)$/', $emp_id, $matches)) {
        $employee_code = trim($matches[3]);
    } else {
        $employee_code = 'NA';
    }

    // Handle file uploads
    $uploadDir = '../../../uploads/';
    
    $payment_snap = '';
    if (!empty($_FILES['payment_snap']['name'])) {
        $payment_snap = 'uploads/' . time() . '_' . basename($_FILES['payment_snap']['name']);
        move_uploaded_file($_FILES['payment_snap']['tmp_name'], $uploadDir . basename($payment_snap));
    }

    $telegram_attachment = '';
    if (!empty($_FILES['telegram_attchment']['name'])) {
        $telegram_attachment = 'uploads/' . time() . '_' . basename($_FILES['telegram_attchment']['name']);
        move_uploaded_file($_FILES['telegram_attchment']['tmp_name'], $uploadDir . basename($telegram_attachment));
    }

    $other_attachment = '';
    if (!empty($_FILES['other_attchmnet']['name'])) {
        $other_attachment = 'uploads/' . time() . '_' . basename($_FILES['other_attchmnet']['name']);
        move_uploaded_file($_FILES['other_attchmnet']['tmp_name'], $uploadDir . basename($other_attachment));
    }

    // Insert query
    $sql = "INSERT INTO fin_payment_pattycash (
                payment_type, org_id, prj_id, sub_id, head,
                payment_creditor, patty_acc_number, patty_operator,
                patty_maxlimit, req_amount, utr_no,
                payment_snap, telegram_attchment, other_attchmnet,
                created_by, remark, request_by,request_date,employee_code,payment_request_for
            ) VALUES (
                '$payment_type', '$org_id', '$prj_id', '$sub_id', '$head',
                '$payment_creditor', '$patty_acc_number', '$patty_operator',
                '$patty_maxlimit', '$req_amount', '$utr_no',
                '$payment_snap', '$telegram_attachment', '$other_attachment',
                '$created_by', '$remark', '$request_by','$request_date', '$employee_code','$payment_request_for'
            )";

    if (mysqli_query($con, $sql)) {
        echo json_encode([
            "status" => "success",
            "message" => "Patty Cash Request Submitted Successfully!"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Database Error: " . mysqli_error($con)
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid Request Method"
    ]);
}
?>
