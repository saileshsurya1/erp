<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../../config.php';
include_once '../../../auth.php';
include_once '../../../approvalmatrixfunction.php'; // for getMenuById, getdeptid, getapprover, saveNotice
include_once('../../../workflownotif.php');

$data = json_decode(file_get_contents("php://input")); // decode as object

$response = array();
$required_fields = [
    'user_id', 'user_name', 'req_by_emp_code', 'req_for', 'req_for_emp_code',
    'dbtcdtblnc', 'crdlmt', 'available_bal', 'projectnmid', 'subproject',
    'bmsnm', 'deptid', 'purpose', 'organame', 'total_amount'
];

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

$createdby    = isset($data->user_id) ? $data->user_id : 0;
$fullname     = isset($data->user_name) ? $data->user_name : 'User';
$current_date = date("Y-m-d H:i:s");

$req_by_emp_code = isset($data->req_by_emp_code) ? $data->req_by_emp_code : 0;

if ($req_by_emp_code != 0) {

    $sql_emp_code = mysqli_query(
        $con,
        "SELECT emp_cre_id 
         FROM hr_assign_department 
         WHERE empname_id = '$req_by_emp_code' 
         LIMIT 1"
    );

    if ($sql_emp_code && mysqli_num_rows($sql_emp_code) > 0) {
        $rslt_emp_code = mysqli_fetch_object($sql_emp_code);
        $req_by_emp_code = (int) $rslt_emp_code->emp_cre_id;
    } else {
        $req_by_emp_code = 0;
    }

} else {
    $req_by_emp_code = 0;
}

if ($req_by_emp_code == 'NA') $req_by_emp_code = 0;

$req_for = isset($data->req_for) ? $data->req_for : '';
$req_for_emp_code = isset($data->req_for_emp_code) ? $data->req_for_emp_code : '0';
if ($req_for_emp_code == 'NA') $req_for_emp_code = 0;

$dbtcdtblnc   = isset($data->dbtcdtblnc) ? $data->dbtcdtblnc : '0';
$crdlmt       = isset($data->crdlmt) ? $data->crdlmt : '0';
$projectnmid  = isset($data->projectnmid) ? $data->projectnmid : 0;
$subproject   = isset($data->subproject) ? $data->subproject : 0;
$available_bal = isset($data->available_bal) ? $data->available_bal : '0';
$bmsnm        = isset($data->bmsnm) ? $data->bmsnm : '';
$deptid       = isset($data->deptid) ? $data->deptid : 0;
$purpose      = isset($data->purpose) ? $data->purpose : '';
$organame     = isset($data->organame) ? $data->organame : 0;
$total_amount = isset($data->total_amount) ? $data->total_amount : 0;
$pay_type     = 'Payment';

if ($crdlmt == 0 || $crdlmt == 'NA') {
    $response = [
        "status" => 400,
        "message" => "Credit limit cannot be 0 or NA"
    ];
    echo json_encode($response, JSON_PRETTY_PRINT);
    exit;
}

if ($available_bal < $total_amount) {
    $response = [
        "status" => 400,
        "message" => "Available balance ($available_bal) is less than total amount ($total_amount)"
    ];
    echo json_encode($response, JSON_PRETTY_PRINT);
    exit;
}

$prrecd = mysqli_query($con, "SELECT req_no FROM exp_payment_request WHERE status='1' ORDER BY id DESC LIMIT 1");
if (mysqli_num_rows($prrecd) > 0) {
    $rqnodata = mysqli_fetch_object($prrecd);
    $pr_reqno = $rqnodata->req_no;
    $get = explode("R", $pr_reqno);
    $incr = $get[1] + 1;
    $rqno = 'E/PR' . $incr;
} else {
    $rqno = 'E/PR1';
}


$cnt_stg_qr = mysqli_query($con, "SELECT id, pyrq_total_stage FROM exp_pyrq_payaprv_amount WHERE pyrq_maxamt >= $total_amount LIMIT 1");
if (mysqli_num_rows($cnt_stg_qr) > 0) {
    $totalstg = mysqli_fetch_object($cnt_stg_qr);
    $amtrng_id = $totalstg->id;
    $total_aprv_stg = $totalstg->pyrq_total_stage;

    $datamove = "INSERT INTO exp_payment_request (req_by, req_by_emp_code, req_no, req_time, req_for, req_for_emp_code, dr_cr_balnc, credit_limit, project_id, sub_project_id, bill_milestone, dept_id, purpose, total_amount, amt_range_id, ttl_stg, stg_count_progrs, nxt_aprvl_stage, is_approve_show, created_by, created_on, status, prj_org_id, pay_type, approved_by)VALUES ('$createdby', '$req_by_emp_code', '$rqno', '$current_date', '$req_for', '$req_for_emp_code', '$dbtcdtblnc', '$crdlmt', '$projectnmid', '$subproject', '$bmsnm', '$deptid', '$purpose', '$total_amount', '$amtrng_id', '$total_aprv_stg', '0', '1', '0', '$createdby', '$current_date', '1', '$organame', '$pay_type','0')";
    $dataquery = mysqli_query($con, $datamove);
    $last_id = mysqli_insert_id($con);

    if ($dataquery) {
        if (!empty($data->expenditure) && is_array($data->expenditure)) {
            foreach ($data->expenditure as $exp) {
                $amount = isset($exp->amount) ? floatval($exp->amount) : 0;
                $desc   = isset($exp->des) ? mysqli_real_escape_string($con, $exp->des) : '';

                if (!empty($desc) || $amount > 0) {
                    mysqli_query($con, "
                        INSERT INTO exp_expenditure (payreq_id, description, amount) 
                        VALUES ('$last_id', '$desc', '$amount')
                    ");
                }
            }
        }

        // history
        $message = "Payment Request: $rqno added successfully.";
        $history_query = "INSERT INTO exp_pyrq_aprvl_rcrd(exp_pyrq_id, aprvl_msg, hold_days, aprvr_id, created_on, action, aprvl_stg, hold_end_date, approve_status, ip_address)
            VALUES ('$last_id', '$message', '0', '$createdby', '$current_date', 'Request Raised', '0', '0000-00-00', '0', '" . getenv("REMOTE_ADDR") . "')";
        mysqli_query($con, $history_query);

        // notification
        $page_url = "expense/panel/payment_reqst_by_me/payreqbyme.php";
        $menuid = getMenuById($con, $page_url);
        $dept_id = getdeptid($con, $createdby);
        $employeeid = getapprover($con, $menuid, '0', '0', $projectnmid, $subproject, $dept_id, $total_amount, $createdby);
        $notmsg = "Payment Request no. $rqno of Rs.$total_amount Request by " . $fullname . " is awaiting for First Stage Approval";
        saveNotice($con, $last_id, "Expense Payment Request", $rqno, 'expense/panel/exp_payapproval.php', $total_amount, $notmsg, $employeeid, $createdby, $current_date);

        $response = array(
            "status" => 200,
            "message" => "Payment request added successfully"
        );
    } else {
        $response = array(
            "status" => 500,
            "message" => "Failed to insert payment request"
        );
    }
} else {
    $response = array(
        "status" => 400,
        "message" => "Total amount exceeds limit"
    );
}

echo json_encode($response, JSON_PRETTY_PRINT);
?>
