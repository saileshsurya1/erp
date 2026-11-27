<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";  
include('../../../workflownotif.php');


// error_reporting(E_ALL);
// ini_set('display_errors', 1);

$module          = "Finance";
$sub_module      = "Payment";
$sub_sub_module  = "PettyCash Request";
$sub_sub_module2 = " ";
$sessionid       = $_SESSION['ERP_SESS_ID'];

/* === DEFAULT RESPONSE === */
$responseStatus  = 'success';
$responseMessage = 'Petty Cash Request submitted successfully';
$main_id         = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* ================= INPUT ================= */
    $pattycash_reqfor = isset($_POST['pattycash_reqfor']) ? (int)$_POST['pattycash_reqfor'] : 0;
    $payment_type     = isset($_POST['payment_type']) ? (int)$_POST['payment_type'] : 0;
    $org_id           = isset($_POST['org_id']) ? (int)$_POST['org_id'] : 0;
    $prj_id           = isset($_POST['project']) ? (int)$_POST['project'] : 0;
    $sub_id           = isset($_POST['subproject']) ? (int)$_POST['subproject'] : 0;
    $head             = isset($_POST['othrhead']) ? (int)$_POST['othrhead'] : 0;
    $payment_creditor = isset($_POST['payment_creditor']) ? (int)$_POST['payment_creditor'] : 0;
    $patty_acc_number = isset($_POST['account_id']) ? mysqli_real_escape_string($con, $_POST['account_id']) : '';
    $patty_operator   = isset($_POST['patty_operator_id']) ? mysqli_real_escape_string($con, $_POST['patty_operator_id']): '';   
    $oper_nm          = isset($_POST['oper_name']) ? mysqli_real_escape_string($con, $_POST['oper_name']): '';    
    $patty_maxlimit   = isset($_POST['max_limit']) ? (float)$_POST['max_limit'] : 0;
    $req_amount       = isset($_POST['reqAmnt']) ? (float)$_POST['reqAmnt'] : 0;
    $remark_msg       = isset($_POST['remark']) ? mysqli_real_escape_string($con, $_POST['remark']) : '';
    $created_by       = $_SESSION['ERP_SESS_ID'];
    $available_balance = isset($_POST['available_balance']) ? (float)$_POST['available_balance']: 0;
    $approved_amount   = isset($_POST['approved_amount']) ? (float)$_POST['approved_amount']: 0;
    $expense_tgt_dt    = isset($_POST['expense_tgt_dt'])? mysqli_real_escape_string($con, $_POST['expense_tgt_dt']): '';

      $subprj_value    = mysqli_real_escape_string($con, $_POST['subprj_value']);
      $SprjCrL         = mysqli_real_escape_string($con, $_POST['SprjCrL']);
      $SprjCrLId       = mysqli_real_escape_string($con, $_POST['SprjCrLId']);
      $sprjDRCRbalance = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']);
      $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
      $subprj_Incvalue = str_replace(',', '', $_POST['subprj_Incvalue']);
      
    /* ================= BACKEND VALIDATION ================= */
    if ($org_id <= 0 || $prj_id <= 0 || $sub_id <= 0) {
        $msg = '';
        if ($org_id <= 0) {
            $msg = 'Please select an Organisation.';
        } elseif ($prj_id <= 0) {
            $msg = 'Please select a Project.';
        } elseif ($sub_id <= 0) { 
            $msg = 'Please select a Sub Project.';
        }

        echo json_encode([
            'status'  => 'error',
            'message' => $msg
        ]);
        exit;
    }
    /* ================= HEAD WISE FINANCIAL DETAILS ================= */

    $credit_limit     = 0;
    $drcr_balance     = 0;
    $inprocess_amount = 0;
    $balance_amount   = 0;

    if ($head == 1) { // Material Supplier
        $credit_limit     = isset($_POST['Suplrcrlim']) ? $_POST['Suplrcrlim'] : 0;
        $drcr_balance     = isset($_POST['suplr_dcbal']) ? $_POST['suplr_dcbal'] : 0;
        $inprocess_amount = isset($_POST['inpamS']) ? $_POST['inpamS'] : 0;
        $balance_amount   = isset($_POST['balnceAmntSuplr']) ? $_POST['balnceAmntSuplr'] : 0;

    } elseif ($head == 2) { // Work Vendor

        $credit_limit     = isset($_POST['vndCrlimitValue']) ? $_POST['vndCrlimitValue'] : 0;
        $drcr_balance     = isset($_POST['vdt_cr_bal']) ? $_POST['vdt_cr_bal'] : 0;
        $inprocess_amount = isset($_POST['totInprocessVend']) ? $_POST['totInprocessVend'] : 0;
        $balance_amount   = isset($_POST['balance_vend']) ? $_POST['balance_vend'] : 0;

    } elseif ($head == 3) { // Transporter

        $credit_limit     = isset($_POST['Trnsprtcrlim']) ? $_POST['Trnsprtcrlim'] : 0;
        $drcr_balance     = isset($_POST['trnsprt_dcbal']) ? $_POST['trnsprt_dcbal'] : 0;
        $inprocess_amount = isset($_POST['inpamST']) ? $_POST['inpamST'] : 0;
        $balance_amount   = isset($_POST['balnceAmntTrnsprt']) ? $_POST['balnceAmntTrnsprt'] : 0;

    } elseif ($head == 11 || $head == 12 || $head == 70) { // Debtors

        $credit_limit     = isset($_POST['crdlmt']) ? $_POST['crdlmt'] : 0;
        $drcr_balance     = isset($_POST['crdtbal']) ? $_POST['crdtbal'] : 0;
        $inprocess_amount = isset($_POST['inprsamt']) ? $_POST['inprsamt'] : 0;
        $balance_amount   = isset($_POST['blnce']) ? $_POST['blnce'] : 0;

    } elseif ($head == 38 || $head == 65 || $head == 66 || $head == 67 || $head == 78 || $head == 161) { // Salary Heads

        $credit_limit     = isset($_POST['crdlmt']) ? $_POST['crdlmt'] : 0;
        $drcr_balance     = isset($_POST['dbtcdtblnc']) ? $_POST['dbtcdtblnc'] : 0;
        $inprocess_amount = isset($_POST['inprogamnt']) ? $_POST['inprogamnt'] : 0;
        $balance_amount   = isset($_POST['avalamnt']) ? $_POST['avalamnt'] : 0;

    } else {

        $credit_limit     = 0;
        $drcr_balance     = 0;
        $inprocess_amount = 0;
        $balance_amount   = 0;
    }
    /* Remove comma from amount */
    $credit_limit     = str_replace(',', '', $credit_limit);
    $drcr_balance     = str_replace(',', '', $drcr_balance);
    $inprocess_amount = str_replace(',', '', $inprocess_amount);
    $balance_amount   = str_replace(',', '', $balance_amount);

    // Debit Balance Message
    if ($req_amount > (float)$drcr_balance) {
        $validation_msg_debit = "While the request processed the requested amount ($req_amount) exceeds the debit balance amount ($drcr_balance).";
    } else {
        $validation_msg_debit = "While the request processed the requested amount ($req_amount) does not exceed the debit balance amount ($drcr_balance).";
    }

    if ($req_amount > $subprj_Incvalue) {
        $validation_msg = "While the request processed the requested amount ($req_amount) exceeds the balance amount ($subprj_Incvalue). ";
    } else {
        $validation_msg = "While the request processed the requested amount ($req_amount) does not exceed the balance amount ($subprj_Incvalue). ";
    }

    $remark = $remark_msg . " | " . $validation_msg . " | " . $validation_msg_debit;

    /* ================= EMPLOYEE CODE ================= */
    $emp_id = getemployeedetails($con, $_SESSION['ERP_SESS_ID']);
    if (preg_match('/^(.*?)\((.*?),(.*?),(.*?)\)$/', $emp_id, $matches)) {
        $employee_code = trim($matches[3]);
    } else {
        $employee_code = 'NA';
    }
    /* ================= FILE UPLOAD ================= */
    $uploadDir = 'uploads/';
    $payment_snap = $telegram_attachment = $other_attachment = '';

    // if (!empty($_FILES['payment_snap']['name'])) {
    //     $payment_snap = time().'_'.basename($_FILES['payment_snap']['name']);
    //     move_uploaded_file($_FILES['payment_snap']['tmp_name'], $uploadDir.$payment_snap);
    // }

    if (!empty($_FILES['telegram_attchment']['name'])) {
        $telegram_attachment = time().'_'.basename($_FILES['telegram_attchment']['name']);
        move_uploaded_file($_FILES['telegram_attchment']['tmp_name'], $uploadDir.$telegram_attachment);
    }

    if (!empty($_FILES['other_attchmnet']['name'])) {
        $other_attachment = time().'_'.basename($_FILES['other_attchmnet']['name']);
        move_uploaded_file($_FILES['other_attchmnet']['tmp_name'], $uploadDir.$other_attachment);
    }
    $telegram_attachment = mysqli_real_escape_string($con, $telegram_attachment);
    $other_attachment = mysqli_real_escape_string($con, $other_attachment);
    /* ================= TRANSACTION START ================= */
    mysqli_begin_transaction($con);

    try {
        /* ================= MAIN INSERT ================= */
        $sql = "INSERT INTO fin_patty_cash_request (
                    payment_type, org_id, prj_id, subprj_id, head,
                    payment_creditor, patty_acc_number, patty_operator,acc_oper, approved_amount,
                    patty_maxlimit, req_amount,available_balance, inprocess_amount,
                     telegram_attchment, other_attchmnet,
                    created_by, remark, employee_code, payment_request_for,subprj_value,SprjCrL,SprjCrLId,sprjDRCRbalance,totInprcesAmntSubprjwise,subprj_Incvalue,
                    party_credit_limit, party_drcr_balance, party_inprocess_amount, party_balance,expense_tgt_dt
                ) VALUES (
                    '$payment_type', '$org_id', '$prj_id', '$sub_id', '$head',
                    '$payment_creditor', '$patty_acc_number', '$patty_operator','$oper_nm','$approved_amount',
                    '$patty_maxlimit', '$req_amount','$available_balance','$inprocess_amount',
                    '$telegram_attachment', '$other_attachment',
                    '$created_by', '$remark', '$employee_code', '$pattycash_reqfor','$subprj_value','$SprjCrL','$SprjCrLId','$sprjDRCRbalance','$totInprcesAmntSubprjwise','$subprj_Incvalue',
                    '$credit_limit', '$drcr_balance','$inprocess_amount','$balance_amount','$expense_tgt_dt'
                )";

        $result = mysqli_query($con, $sql);
        if (!$result) {
            throw new Exception('Insert failed: ' . mysqli_error($con));
        }

        $main_id = mysqli_insert_id($con);
        if ($main_id <= 0) {
            throw new Exception('Insert succeeded but ID not generated');
        }

        /* ================= UNIQUE ID ================= */
        $unique_id = 'Pcash/'.$main_id;
        mysqli_query($con, "UPDATE fin_patty_cash_request SET unique_id='$unique_id' WHERE id='$main_id'");

        /* ================= WORKFLOW ================= */
        $created_on      = date('Y-m-d H:i:s');
        $page_url        = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
        $menuid          = getMenuById($con, $page_url);
        $stat            = 0;
        $stage_no        = 0;
        $table           = "fin_patty_cash_request_approval";
        $fieldname       = "patty_pay_id";
        $refid           = $main_id;
        $refcolmn        = "appr_status";
        $empid           = $created_by;
        $deptid          = getdeptid($con, $empid);
        $project_id      = $prj_id;
        $subproj_id      = $sub_id;
        $organization_id = $org_id;
        $request_amount  = $req_amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";

        $group_q      = mysqli_query($con, "SELECT group_id FROM fin_patty_cash_request_approval WHERE id = '$refid'");
        $group_row    = mysqli_fetch_object($group_q);
        $group_id     = $group_row->group_id;
        $group_id_nm  = "group_id";

        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);

        $message         = $remark_msg;                 
        $notificationmsg = "Petty Cash Request Upload For (Request No: ".$unique_id.") Created By ".$_SESSION['ERP_SESS_FULLNAME']." is Waiting for 1st Stage Approval on your side.";
        $ip_address      = $_SERVER['REMOTE_ADDR'];

        $update_status = mysqli_query($con, "UPDATE fin_patty_cash_request SET patty_pay_stageno='0', patty_pay_appr_status='0' WHERE id='$main_id'");
        if (!$update_status) {
            throw new Exception('Failed to update approval status: ' . mysqli_error($con));
        }
        if (!mysqli_query($con, "INSERT INTO fin_patty_cash_request_approval (patty_pay_id, act_prsn, appr_status, stage_no, msg, stage_remark, act_time, ip_add,`group_id`)VALUES ('$main_id', '$sessionid', '0', '0', '$message', 'Raised','$created_on', '$ip_address','1')")) {

            $responseStatus  = 'error';
            $responseMessage = 'Approval table insert failed';
        }

        saveNotice($con, $main_id, "Petty Cash statement Details", '',"finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);
        $sts_dtls = "Raised";
        $module_dtls = "finance/payment/pattycash/patty_payment_view.php?id=" . $main_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);


        /* ================= COMMIT ================= */
        mysqli_commit($con);
        $responseStatus  = 'success';
        $responseMessage = 'Patty Cash request submitted successfully';

    } catch (Exception $e) {

        /* ================= ROLLBACK ================= */
        mysqli_rollback($con);
        $responseStatus  = 'error';
        $responseMessage = 'Transaction failed: '.$e->getMessage();
    }

} else {
    $responseStatus  = 'error';
    $responseMessage = 'Invalid Request Method';
}

/* ================= FINAL RESPONSE ================= */
echo json_encode([
    'status'  => $responseStatus,
    'message' => $responseMessage,
    'main_id' => ($responseStatus === 'success') ? $main_id : null
]);
exit;
?>
