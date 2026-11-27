<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../../config.php';
include_once '../../../auth.php';
include_once '../../../approvalmatrixfunction.php';
include_once '../../../workflownotif.php';

$data = json_decode(file_get_contents("php://input")); // decode as object
$response = array();

// ---------------- Required fields ----------------
$required_fields = ['id', 'user_id', 'user_name', 'req_by_emp_code', 'req_for', 'req_for_emp_code','dbtcdtblnc', 'crdlmt', 'available_bal', 'projectnmid','deptid', 'purpose', 'organame', 'total_amount'];

$missing_fields = [];
foreach ($required_fields as $field) {
    if (!isset($data->$field) || $data->$field === '' || $data->$field === null) {
        $missing_fields[] = $field;
    }
}
if (!empty($missing_fields)) {
    $response = [
        "status" => 400,
        "message" => "Missing or empty required fields: " . implode(', ', $missing_fields)
    ];
    echo json_encode($response, JSON_PRETTY_PRINT);
    exit;
}

// ---------------- Input variables ----------------
$id           = $data->id;
$createdby    = $data->user_id;
$fullname     = $data->user_name;
$current_date = date("Y-m-d H:i:s");

$req_by_emp_code  = ($data->req_by_emp_code == 'NA') ? 0 : $data->req_by_emp_code;
$req_for          = $data->req_for;
$req_for_emp_code = ($data->req_for_emp_code == 'NA') ? 0 : $data->req_for_emp_code;

$dbtcdtblnc   = $data->dbtcdtblnc ?: '0';
$crdlmt       = $data->crdlmt ?: '0';
$projectnmid  = $data->projectnmid ?: 0;
$subproject   = $data->subproject ?: 0;
$available_bal = $data->available_bal ?: '0';
$bmsnm        = $data->bmsnm ?: '';
$deptid       = $data->deptid ?: 0;
$purpose      = $data->purpose ?: '';
$organame     = $data->organame ?: 0;
$total_amount = $data->total_amount ?: 0;
$pay_type     = 'Payment';

if ($crdlmt == 0 || $crdlmt == 'NA') {
    echo json_encode(["status" => 400, "message" => "Credit limit cannot be 0 or NA"], JSON_PRETTY_PRINT);
    exit;
}
if ($available_bal < $total_amount) {
    echo json_encode(["status" => 400, "message" => "Available balance ($available_bal) is less than total amount ($total_amount)"], JSON_PRETTY_PRINT);
    exit;
}

$rqno = "Unknown";
$fetch_req_no_query = mysqli_query($con, "SELECT req_no FROM exp_payment_request WHERE id = '$id'");
if ($fetch_req_no_query && mysqli_num_rows($fetch_req_no_query) > 0) {
    $expenseid = mysqli_fetch_object($fetch_req_no_query);
    $rqno = $expenseid->req_no;
}

$cnt_stg_qr = mysqli_query($con, "SELECT id, pyrq_total_stage FROM exp_pyrq_payaprv_amount WHERE pyrq_maxamt >= $total_amount LIMIT 1");
if (mysqli_num_rows($cnt_stg_qr) > 0) {
    $totalstg       = mysqli_fetch_object($cnt_stg_qr);
    $amtrng_id      = $totalstg->id;
    $total_aprv_stg = $totalstg->pyrq_total_stage;

    $update_sql = "UPDATE exp_payment_request SET 
        dr_cr_balnc = '$dbtcdtblnc',
        credit_limit = '$crdlmt',
        project_id = '$projectnmid',
        sub_project_id = '$subproject',
        bill_milestone = '$bmsnm',
        purpose = '$purpose',
        total_amount = '$total_amount',
        ttl_stg = '$total_aprv_stg',
        stg_count_progrs = '0',
        is_approve_show = '0',
        amt_range_id = '$amtrng_id',
        pay_type = '$pay_type',
        approved_by = '0'
        WHERE id = '$id'";

    $update_qry = mysqli_query($con, $update_sql);

    if ($update_qry) {
        mysqli_query($con, "DELETE FROM exp_expenditure WHERE payreq_id = '$id'");
        
        if (!empty($data->expenditure) && is_array($data->expenditure)) {
            foreach ($data->expenditure as $exp) {
                $amount = isset($exp->amount) ? floatval($exp->amount) : 0;
                $desc   = isset($exp->des) ? mysqli_real_escape_string($con, $exp->des) : '';

                if (!empty($desc) || $amount > 0) {
                    mysqli_query($con, "
                        INSERT INTO exp_expenditure (payreq_id, description, amount) 
                        VALUES ('$id', '$desc', '$amount')
                    ");
                }
            }
        }

        //  history
        $message = "Payment Request $rqno updated successfully.";
        $history_sql = "INSERT INTO exp_pyrq_aprvl_rcrd(exp_pyrq_id, aprvl_msg, hold_days, aprvr_id, created_on, action, aprvl_stg, hold_end_date, approve_status, ip_address)
            VALUES ('$id', '$message', '0', '$createdby', '$current_date', 'Updated', '0', '0000-00-00', '0', '" . getenv("REMOTE_ADDR") . "')";
        mysqli_query($con, $history_sql);

        //  notification
        $page_url   = "expense/panel/payment_reqst_by_me/payreqbyme.php";
        $menuid     = getMenuById($con, $page_url);
        $dept_id    = getdeptid($con, $createdby);
        $employeeid = getapprover($con, $menuid, '0', '0', $projectnmid, $subproject, $dept_id, $total_amount, $createdby);
        $notmsg     = "Payment Request no. $rqno of Rs.$total_amount updated by $fullname is awaiting for First Stage Approval";
        saveNotice($con, $id, "Expense Payment Request", $rqno, 'expense/panel/exp_payapproval.php', $total_amount, $notmsg, $employeeid, $createdby, $current_date);

        $response = [
            "status" => 200,
            "message" => "Payment request updated successfully"
        ];
    } else {
        $response = [
            "status" => 500,
            "message" => "Failed to update payment request: " . mysqli_error($con)
        ];
    }
} else {
    $response = [
        "status" => 400,
        "message" => "Total amount exceeds limit"
    ];
}

echo json_encode($response, JSON_PRETTY_PRINT);
?>
