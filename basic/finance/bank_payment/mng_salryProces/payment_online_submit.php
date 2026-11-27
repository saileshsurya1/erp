<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('payfunction.php');
date_default_timezone_set("Asia/Calcutta"); //- for time zone

$session_id = $_SESSION['ERP_SESS_ID'] ?? '0';
$created_on = date('Y-m-d H:i:s');

// Safely retrieve POST variables
$pay_details_post = $_POST['pay_details'] ?? '{}';
$payload    = json_decode($pay_details_post, true);
$action     = $_POST['action'] ?? '';

$data = array();

global $con;

function sanitize($con, $value)
{
    return mysqli_real_escape_string($con, $value);
}

if ($action === 'payment_onlineSubmit' && isset($payload['mode']) && $payload['mode'] === 'online') {

    // Sanitize basic payload variables
    $orgId          = sanitize($con, $payload['orgId'] ?? '');
    $debit_bankname = sanitize($con, $payload['debit_bankname'] ?? '');
    $debitaccount   = sanitize($con, $payload['debitaccount'] ?? '');
    $transfer_type  = sanitize($con, $payload['transfer_type'] ?? '');
    $tablename      = sanitize($con, $payload['tablename'] ?? '');
    $modulename     = sanitize($con, $payload['modulename'] ?? '');
    $mode           = sanitize($con, $payload['mode'] ?? '');
    $remarks        = sanitize($con, $payload['remarks'] ?? '');

    $details        = $payload['details'] ?? [];

    if (empty($details)) {
        echo json_encode(['result' => '2', 'message' => 'No details provided']);
        exit;
    }

    //-- for single / aur multiple check
    if (isset($details['main_reqId']) || !isset($details[0])) {
        $details = [$details];
    }
    // Selected IDs
    $ids = array_column($details, 'main_reqId');
    $ids = array_map('intval', $ids);
    if (empty($ids)) {
        echo json_encode(['result'  => '2', 'message' => 'No valid IDs found']);
        exit;
    }
    $idList = implode(',', $ids);
    $expectedCount = count($ids);

    if (in_array($debitaccount, ['259692205054', '650014140074', '650014137098'])) {
        $customer_id = '53036446';
    } else {
        $customer_id = '0';
    }

    $request_for   = 'HR';
    $req_type      = "3";
    $insertDetails = [];

    mysqli_begin_transaction($con);

    try {
        // Module or Request type wise column name define 
        $moduleConfig = [
            'HR'                 => ['id_col' => 'id',             'status_col' => 'payment_status'],
            'Arrear_Assignment'  => ['id_col' => 'id',             'status_col' => 'payment_status'],
            'finance'            => ['id_col' => 'pay_request_id', 'status_col' => 'payment_status'],
            'expense'            => ['id_col' => 'id',             'status_col' => 'payment_status'],
            'Expense'            => ['id_col' => 'id',             'status_col' => 'payment_status'],
            'rent'               => ['id_col' => 'id',             'status_col' => 'payment_status'],
            'operator'           => ['id_col' => 'id',             'status_col' => 'payment_status'],
        ];

        //---- Check Module Name valid OR not
        if (!array_key_exists($modulename, $moduleConfig)) {
            throw new Exception("Invalid module name: " . htmlspecialchars($modulename));
        }

        //  pick Respective columns
        $columnName    = $moduleConfig[$modulename]['id_col'];
        $status_column = $moduleConfig[$modulename]['status_col'];

        //-- Update query
        $updateStatus = mysqli_query($con, "UPDATE `$tablename` SET `$status_column` = '2' WHERE `$columnName` IN ($idList)");

        if (!$updateStatus) {
            throw new Exception(mysqli_error($con));
        }

        // all rows update or not 
        if (mysqli_affected_rows($con) != $expectedCount) {
            throw new Exception('Some records were not updated. e.g: ' . mysqli_error($con) . 'Expected: ' . $expectedCount . ', Affected: ' . mysqli_affected_rows($con) . ' for IDs: ' . $idList);
        }

        foreach ($details as $payment) {
            // Sanitize loop variables
            $paymentid      = sanitize($con, $payment['main_reqId'] ?? '');
            $emp_id         = sanitize($con, $payment['emp_id'] ?? '');
            $emp_fullname   = sanitize($con, $payment['emp_fullname'] ?? '');
            $request_amount = sanitize($con, $payment['net_pay'] ?? '0');
            $benecode       = sanitize($con, $payment['benecode'] ?? '');
            $account_number = sanitize($con, $payment['account_number'] ?? '');
            $bank_name      = sanitize($con, $payment['bank_name'] ?? '');
            $ifsc           = sanitize($con, $payment['ifsc'] ?? '');
            $branch_name    = sanitize($con, $payment['branch_name'] ?? '');
            $subtype        = sanitize($con, $payment['subtype'] ?? '');

            // Fetch record details safely
            $recorddetails = mysqli_query($con, "SELECT x.req_id, x.net_pay, x.id, p.created_on, p.id AS unique_id FROM `" . $tablename . "` x INNER JOIN hr_employee_salary_processing p ON p.id = x.unique_id WHERE x.`id`='" . $paymentid . "'");

            if (!$recorddetails || mysqli_num_rows($recorddetails) === 0) {
                throw new Exception("Record not found for payment ID: $paymentid");
            }

            $recorddata = mysqli_fetch_object($recorddetails);
            $req_no       = $recorddata->req_id;
            $request_date = $recorddata->created_on;
            $request_by   = $session_id;

            // Insert into fin_online_payment_details
            $insert_query = "INSERT INTO `fin_online_payment_details`
                (`request_num`, `request_number`, `request_for`, `request_date`, `request_amount`, `request_by`, `bene_ficiary_name`, `bene_ficiary_account_number`, `bene_ficiary_IFSC_code`, `debit_account`, `customer_id`, `customer_refnum`, `organisation_id`, `pending_status`, `pending_code`, `transaction_date`, `IBLRefNo`, `last_updated`, `makerid`, `checkid`, `payment_mode`, `mode_of_payment`, `status_code`, `status_description`, `benecode`, `payment_by`, `remark`) 
                VALUES 
                ('$paymentid','$req_no','$request_for','$request_date','$request_amount','$request_by','$emp_fullname','$account_number','$ifsc','$debitaccount','$customer_id','','$orgId','','','','','','','','$transfer_type','$mode','','','$benecode','$session_id','$remarks')";

            $splrinqr = mysqli_query($con, $insert_query);

            if (!$splrinqr) {
                throw new Exception("Failed to insert payment details for employee: $emp_fullname");
            }

            $lastinsertid = mysqli_insert_id($con);


            // Insert into approval trail
            $trail_msg = sanitize($con, "Online payment for Demant Account ($debitaccount)");
            $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('$req_type','$paymentid','','$debit_bankname','$session_id','$trail_msg','$modulename','$created_on')");

            if (!$trail_entry) {
                throw new Exception("Failed to insert approval trail. Error: " . mysqli_error($con));
            }

            // Record success data
            $insertDetails[] = [
                'insert_id'      => $lastinsertid,
                'payment_id'     => $paymentid,
                'req_no'         => $req_no,
                'emp_id'         => $emp_id,
                'emp_fullname'   => $emp_fullname,
                'amount'         => $request_amount,
                'benecode'       => $benecode,
                'to_account'     => $account_number,
                'to_bank_name'   => $bank_name,
                'to_ifsc'        => $ifsc,
                'to_branch_name' => $branch_name,
                'to_subtype'     => $subtype,
            ];
        }

        mysqli_commit($con);
        $data['result'] = '1';
        $data['message'] = 'Payment details inserted successfully';
        $data['inserted_records'] = $insertDetails;
    } catch (Exception $th) {
        mysqli_rollback($con);
        $data['result'] = '2';
        $data['message'] = 'Error: ' . $th->getMessage();
    }

    // Only echo ONCE at the very end
    echo json_encode($data);
    exit;
}


if ($_POST['mode'] == 'offline') {
    $rowid = $_POST['id'];
    $tablename = $_POST['table'];
    $recorddetails = mysqli_query($con, "SELECT * FROM `" . $tablename . "` WHERE `id`='" . $rowid . "'");
    $recorddata = mysqli_fetch_object($recorddetails);
    $reqfor = $_POST['requestfor'];
    $request_date = $recorddata->created_on;
    $request_amount = $toamount ?? $recorddata->net_pay;
    $request_by = $recorddata->created_by;
    $req_for = $recorddata->req_for;
    $beneficiarydetails = mysqli_query($con, "SELECT x.`subtype`,x.`beneficiary_nm`,x.`account_no`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`swift_code`,x.`primry_ac_stus`,x.`apvl_status` FROM `fin_beneficiary_accuntdtls` x WHERE x.`beneficiary_nm`='" . $req_for . "' AND x.`primry_ac_stus` = '1' AND x.`apvl_status`='4' ");
    $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
    $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $beneficiarydtls->beneficiary_nm);
    $toaccnumber = $beneficiarydtls->account_no;
    $toifsc = $beneficiarydtls->toifsc;
    $toaccnumber = $beneficiarydtls->account_no;
    $mode = $_POST['mode'];
    $splrinqr = mysqli_query($con, "INSERT INTO `fin_online_payment_details` (`request_num`, `request_for`, `request_date`, `request_amount`, `request_by`, `bene_ficiary_name`, `bene_ficiary_account_number`,`bene_ficiary_IFSC_code`, `debit_account`, `customer_id`,`customer_refnum`,`organisation_id`, `pending_status`,`pending_code`,`IBLRefNo`,`last_updated`,`payment_mode`) VALUES ('$rowid','$reqfor','$request_date','$request_amount','$request_by','$emp_fullname', '$toaccnumber','$toifsc','', '','','', '', '','','','$mode')");
    if ($splrinqr) {
        $lastinsertid = mysqli_insert_id($con);
        $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='1' WHERE `id`='" . $rowid . "'");
        if ($allpayupqr) {
            echo '1';
        } else {
            echo '2';
        }
    } else {
        echo '2';
    }
}
