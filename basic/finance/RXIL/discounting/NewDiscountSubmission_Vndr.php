<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ob_start();


header('Content-Type: application/json');

require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../workflownotif.php');
// require_once('../../../approvalmatrixfunction.php');
require_once('../../../erp_reports/all_activity/function.php');
require_once('../../payment/VendorPayreq/getdetailsonamnt.php');



// ======================================================
// COMMON FUNCTIONS
// ======================================================

function cleanNumber($value)
{
    return (float)str_replace(',', '', trim($value));
}

function cleanString($con, $value)
{
    return mysqli_real_escape_string($con, trim($value));
}

function requiredPost($key)
{
    return isset($_POST[$key]) && trim($_POST[$key]) !== '';
}

function validateArrayField($field)
{
    return isset($_POST[$field]) &&
        is_array($_POST[$field]) &&
        count($_POST[$field]) > 0;
}

function jsonResponse($status, $message, $extra = [])
{
    echo json_encode(array_merge([
        'status' => $status,
        'message' => $message
    ], $extra));

    exit;
}


// ======================================================
// SESSION VARIABLES
// ======================================================

$module          = "Finance";
$sub_module      = "Bill Discounting";
$sub_sub_module  = "Discounting";
$sub_sub_module2 = "Update Discounting";
$sts_dtls        = "Raised";

$createdDate     = date('Y-m-d');
$createdDateTime = date('Y-m-d H:i:s');

$user_ip         = $_SERVER['REMOTE_ADDR'];

$sessionid       = $_SESSION['ERP_SESS_ID'];
$Sessionname     = $_SESSION['ERP_SESS_FULLNAME'];

$url             = "finance/RXIL/discounting/pending_discounting.php";

$menuid          = getMenuById($con, $url);

$sessioniddeptid = getdeptid($con, $sessionid);


// ======================================================
// ACTION CHECK
// ======================================================

$action = $_POST['action'] ?? '';

if ($action != 'NewFinalInvoiceSubmitEntry') {

    jsonResponse('error', 'Invalid action.');
}


// ======================================================
// REQUIRED FIELD VALIDATION
// ======================================================

$requiredFields = [
    'organisation',
    'financer',
    'project',
    'subproject',
    'invoiceDetails',
    'inv_name',
    'req_amount',
    'credit_days'
];

foreach ($requiredFields as $field) {

    if (!requiredPost($field)) {

        jsonResponse(
            'error',
            ucfirst($field) . ' is required.'
        );
    }
}


// ======================================================
// ARRAY VALIDATION
// ======================================================

if (!validateArrayField('inv_no')) {
    jsonResponse('error', 'Invoice details missing.');
}

if (!validateArrayField('reqinvamount')) {
    jsonResponse('error', 'Invoice request amounts missing.');
}

if (!validateArrayField('jobodrNoSumry')) {
    jsonResponse('error', 'Job order summary missing.');
}


// ======================================================
// ARRAY COUNT VALIDATION
// ======================================================

$invoiceCount = count($_POST['inv_no']);

if ($invoiceCount != count($_POST['reqinvamount'])) {

    jsonResponse(
        'error',
        'Invoice data mismatch.'
    );
}


// ======================================================
// DUPLICATE INVOICE CHECK
// ======================================================

$duplicateCheck = array_count_values($_POST['inv_no']);

foreach ($duplicateCheck as $invoice => $count) {

    if ($count > 1) {

        jsonResponse(
            'error',
            'Duplicate invoice detected.'
        );
    }
}


// ======================================================
// INPUTS
// ======================================================
$limit           = mysqli_real_escape_string($con, str_replace(',', '', $_POST['limit']));
$limit_used      = mysqli_real_escape_string($con, str_replace(',', '', $_POST['limit_used']));
$limit_process   = mysqli_real_escape_string($con, str_replace(',', '', $_POST['limit_process']));
$limit_available = mysqli_real_escape_string($con, str_replace(',', '', $_POST['limit_available']));
$req_amount      = mysqli_real_escape_string($con, str_replace(',', '', $_POST['req_amount']));

$prjValue     =  mysqli_real_escape_string($con, str_replace(',', '', $_POST['subprj_value']));
$prjCreditLimitValue     =  mysqli_real_escape_string($con, str_replace(',', '', $_POST['SprjCrL']));
$prjDrCrBalance     =  mysqli_real_escape_string($con, str_replace(',', '', $_POST['sprjDRCRbalance']));
$prjInprocessValue     =  mysqli_real_escape_string($con, str_replace(',', '', $_POST['totInprcesAmntSubprjwise']));
$prjBalanceValue     =  mysqli_real_escape_string($con, str_replace(',', '', $_POST['subprj_Incvalue']));


$organ_id     = cleanString($con, $_POST['organisation']);
$finacer_id   = cleanString($con, $_POST['financer']);
$prj_id       = cleanString($con, $_POST['project']);
$subprj_id    = cleanString($con, $_POST['subproject']);

$inv_type     = cleanString($con, $_POST['invoiceDetails']);
$vnderId      = cleanString($con, $_POST['inv_name']);

$description  = cleanString(
    $con,
    $_POST['description'] ?? ''
);

$credit_days  = (int)$_POST['credit_days'];

$req_amount   = cleanNumber($_POST['req_amount']);

$app_status   = '0';
$stage_no     = '0';
$approved_by  = '0';


// ======================================================
// NUMERIC VALIDATION
// ======================================================

if ($req_amount <= 0) {
    jsonResponse('error', 'Invalid request amount.');
}

if ($credit_days <= 0) {
    jsonResponse('error', 'Invalid credit days.');
}


// ======================================================
// FILE VALIDATION
// ======================================================

$uploaded_files = [];

$upload_dir = "bill_discount_uploads/";

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$allowedMimeTypes = [
    'image/jpeg',
    'image/png',
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/vnd.ms-excel',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
];

$maxFileSize = 2 * 1024 * 1024;

if (isset($_FILES['attach']['name'])) {

    foreach ($_FILES['attach']['name'] as $key => $fileName) {

        if (empty($fileName)) {
            continue;
        }

        if ($_FILES['attach']['error'][$key] !== 0) {
            jsonResponse('error', 'File upload error.');
        }

        if ($_FILES['attach']['size'][$key] > $maxFileSize) {
            jsonResponse('error', 'File exceeds 2MB.');
        }

        $tmpName = $_FILES['attach']['tmp_name'][$key];

        $mimeType = mime_content_type($tmpName);

        if (!in_array($mimeType, $allowedMimeTypes)) {
            jsonResponse('error', 'Invalid file type.');
        }

        $extension = pathinfo($fileName, PATHINFO_EXTENSION);

        $newFileName = time() . '_' . uniqid() . '.' . $extension;

        $destination = $upload_dir . $newFileName;

        if (!move_uploaded_file($tmpName, $destination)) {
            jsonResponse('error', 'File upload failed.');
        }

        $uploaded_files[] = $newFileName;
    }
}

$attachment_paths = implode(',', $uploaded_files);


// ======================================================
// START TRANSACTION
// ======================================================

mysqli_autocommit($con, false);

mysqli_begin_transaction($con);

try {

    // ==================================================
    // GENERATE REQUEST NUMBER
    // ==================================================

    $qry = mysqli_query($con, "SELECT id  FROM fin_rxil_discounting  ORDER BY id DESC  LIMIT 1");

    if (!$qry) {
        throw new Exception(mysqli_error($con));
    }

    $fetch = mysqli_fetch_object($qry);

    $nextId = ($fetch) ? ($fetch->id + 1) : 1;

    $auto_ser = "DISCREQ00" . $nextId;


    // ==================================================
    // INSERT MASTER
    // ==================================================


    $insertMaster = " INSERT INTO fin_rxil_discounting ( discount_req_no, organ_id, finacer_id, prj_id, subprj_id, invoice_type, invoice_name, `limit`, `limit_used`, limit_process, limit_available, prjValue, prjCreditLimitValue, prjDrCrBalance, prjInprocessValue, prjBalanceValue, request_amount, credit_days, message, attachments, created_by, created_on, status, stage, approved_by ) VALUES ('$auto_ser', '$organ_id', '$finacer_id', '$prj_id', '$subprj_id', '$inv_type', '$vnderId', '$limit','$limit_used','$limit_process','$limit_available','$prjValue','$prjCreditLimitValue','$prjDrCrBalance','$prjInprocessValue', '$prjBalanceValue', '$req_amount', '$credit_days', '$description', '$attachment_paths', '$sessionid', '$createdDateTime', '$app_status', '$stage_no', '$approved_by' )";

    if (!mysqli_query($con, $insertMaster)) {
        throw new Exception('Master Insert Failed : ' . mysqli_error($con));
    }

    $last_id = mysqli_insert_id($con);


    // ==================================================
    // INVOICE PROCESSING
    // ==================================================

    $joArray = [];

    foreach ($_POST['inv_no'] as $key => $invNoid) {
        $invNoid = cleanString($con, $invNoid);
        $reqinvamount = cleanNumber(
            $_POST['reqinvamount'][$key]
        );

        if ($reqinvamount <= 0) {
            throw new Exception('Invalid invoice request amount.');
        }

        // ==============================================
        // LOCK ROW
        // ==============================================
        $lockQry = mysqli_query($con, " SELECT id FROM fin_voucher WHERE id='$invNoid' FOR UPDATE ");

        if (!$lockQry) {
            throw new Exception('Invoice lock failed.');
        }


        // ==============================================
        // GET INVOICE DETAILS
        // ==============================================

        $invoiceQry = mysqli_query($con, " SELECT x.invno, z.jon, z.id AS joborderNoId, x.joborder AS jonId FROM fin_voucher x INNER JOIN prj_joborder_req z ON x.joborder = z.id WHERE x.id='$invNoid' ");
        if (!$invoiceQry) {
            throw new Exception(mysqli_error($con));
        }

        if (mysqli_num_rows($invoiceQry) == 0) {
            throw new Exception('Invalid invoice.');
        }

        $invoiceData = mysqli_fetch_object($invoiceQry);

        $invoice_number = $invoiceData->invno;
        $joNumber       = $invoiceData->jon;
        $joborderNoId   = $invoiceData->joborderNoId;


        // ==============================================
        // FETCH LIVE BALANCE
        // ==============================================

        $balanceQry = mysqli_query(
            $con,
            "SELECT IFNULL(inv.invc_amount,0) AS invc_amount, IFNULL(proc.inprocessamount,0) AS inprocessamount, IFNULL(paid.paidAmount,0) AS paidAmount 
            FROM ( SELECT  SUM(x.totl) AS invc_amount FROM fin_voucher_details x INNER JOIN fin_voucher y  ON x.voucher_id=y.id  WHERE y.id='$invNoid' ) inv

            CROSS JOIN
            (SELECT SUM(x.amount) AS inprocessamount FROM fin_rxil_discounting_details x INNER JOIN fin_rxil_discounting y ON x.discounting_id=y.id WHERE x.invNo_id='$invNoid' AND y.status NOT IN ('1','6') ) proc

            CROSS JOIN
            (SELECT SUM(x.amount) AS paidAmount FROM fin_rxil_discounting_details x INNER JOIN fin_rxil_discounting y ON x.discounting_id=y.id WHERE x.invNo_id='$invNoid' AND y.status='1') paid "
        );

        if (!$balanceQry) {
            throw new Exception(mysqli_error($con));
        }

        $balanceData = mysqli_fetch_assoc($balanceQry);
        $invoiceAmount = (float)$balanceData['invc_amount'];
        $inProcessAmount = (float)$balanceData['inprocessamount'];
        $paidAmount = (float)$balanceData['paidAmount'];
        $availableAmount = $invoiceAmount - ($inProcessAmount + $paidAmount);


        // ==============================================
        // VALIDATION
        // ==============================================

        if ($reqinvamount > $availableAmount) {
            throw new Exception('Invoice balance exceeded : ' . $invoice_number);
        }


        // ==============================================
        // STORE JO WISE REQUEST AMOUNT
        // ==============================================
        if (!isset($joArray[$joNumber])) {
            $joArray[$joNumber] = 0;
        }

        $joArray[$joNumber] += $reqinvamount;


        // ==============================================
        // INSERT DETAILS
        // ==============================================

        $insertDetails = " INSERT INTO fin_rxil_discounting_details (  discounting_id,  invoice_type,  invoice_name,  invoice_no,  invNo_id,  amount,  total_amount,  invc_amount,  jo_no,  inprocessamount,  paidamount,  availableamount,  reqinvamount,  status ) VALUES (  '$last_id',  '$inv_type',  '$vnderId',  '$invoice_number',  '$invNoid',  '$reqinvamount',  '$reqinvamount',  '$invoiceAmount',  '$joNumber',  '$inProcessAmount',  '$paidAmount',  '$availableAmount',  '$reqinvamount',  '0' ) ";

        if (!mysqli_query($con, $insertDetails)) {

            throw new Exception(
                mysqli_error($con)
            );
        }
    }


    // ==================================================
    // JO VALIDATION + INSERT
    // ==================================================

    foreach ($_POST['jobodrNoSumry'] as $joborderNo) {

        $joborderNo = cleanString(
            $con,
            $joborderNo
        );

        $joWiseRequstAmount =
            $joArray[$joborderNo] ?? 0;

        $JoDetails =
            getJobOrderDetails(
                $con,
                $db,
                $joborderNo,
                $prj_id,
                $subprj_id,
                $vnderId
            );

        $JobOrderTradeAmount = $JoDetails['trade_amnt'] ?? 0;
        $JobOrderTotValue = $JoDetails['jobOrderValue'] ?? 0;
        $lc_amnt = $JoDetails['lc_amnt'] ?? 0;
        $chque_amnt = $JoDetails['chque_amnt'] ?? 0;
        $total_amnt = $JoDetails['total_amnt'] ?? 0;
        $jobOrderCashValue = $JoDetails['jobOrderCashValue'] ?? 0;


        // ==============================================
        // FETCH JO ID
        // ==============================================

        $joQry = mysqli_query($con, " SELECT id FROM prj_joborder_req WHERE jon='$joborderNo' ");

        if (!$joQry) {
            throw new Exception(mysqli_error($con));
        }

        $joFetch = mysqli_fetch_object($joQry);

        if (!$joFetch) {
            throw new Exception(
                'Invalid Job Order : ' .
                    $joborderNo
            );
        }

        $joborderNoId = $joFetch->id;


        // ==============================================
        // LIVE JO BALANCE
        // ==============================================

        $JoAmountDetils = getInvoiceAndJoAmountsTradeWise($con, $vnderId, $joborderNo, $prj_id, '');

        $joTotInvValue = $JoAmountDetils['value1'] ?? 0;
        $jocrlim = $JoAmountDetils['value3'] ?? 0;
        $TotJoWiseImpsAmnt = $JoAmountDetils['value6'] ?? 0;
        $AssignApvAmountVenJob = $JoAmountDetils['value7'] ?? 0;

        $balanceamntJoBasis = ($jocrlim + $joTotInvValue) - ($TotJoWiseImpsAmnt + $AssignApvAmountVenJob);


        // ==============================================
        // FINAL JO VALIDATION
        // ==============================================

        if (
            $joWiseRequstAmount >
            $balanceamntJoBasis
        ) {

            throw new Exception(
                'JO Balance exceeded : ' .
                    $joborderNo
            );
        }


        // ==============================================
        // INSERT JO DETAILS
        // ==============================================

        $insertJoDetails = " INSERT INTO fin_discounting_inp_dtls (  fromType,  dis_lc_id,  disc_type,  inp_type,  inp_type_no,  inp_type_no_id,  inp_type_no_totValue,  inp_type_no_TradeValue,  inp_type_no_LcValue,  inp_type_no_ChqValue,  inp_type_no_CashValue,  inp_type_no_OtherValue,  inp_type_no_inpAmount,  inp_type_no_PaidAmount,  inp_type_no_blnceAmount,  inp_type_no_ReqAmount ) VALUES (  '1',  '$last_id',  '$inv_type',  '2',  '$joborderNo',  '$joborderNoId',  '$JobOrderTotValue',  '$JobOrderTradeAmount',  '$lc_amnt',  '$chque_amnt',  '$jobOrderCashValue',  '$total_amnt',  '$TotJoWiseImpsAmnt',  '$AssignApvAmountVenJob',  '$balanceamntJoBasis',  '$joWiseRequstAmount' ) ";

        if (!mysqli_query($con, $insertJoDetails)) {

            throw new Exception(
                'JO Details Insert Failed : ' .
                    mysqli_error($con)
            );
        }
    }


    // ==================================================
    // HISTORY
    // ==================================================

    $historyQry = mysqli_query($con, " INSERT INTO fin_rxil_discounting_history ( discounting_id, approved_by, status, app_status, stage_no, message, stage_remark, created_on, ip_addrs ) VALUES ( '$last_id', '$sessionid', '0', '$app_status', '$stage_no', '$description', 'Request Raised', '$createdDateTime', '$user_ip' ) ");

    if (!$historyQry) {
        throw new Exception(mysqli_error($con));
    }


    // ==================================================
    // NOTIFICATION
    // ==================================================

    $histrytable       = "fin_rxil_discounting_history";
    $history_fornid    = "discounting_id";
    $histry_act_status = "app_status";
    $stagenocol        = "stage_no";
    $histry_apvlid     = "approved_by";

    $employeeid = getapprover($con, $menuid, $stage_no, $app_status, $prj_id, $subprj_id, $sessioniddeptid, $req_amount, $sessionid, $histrytable, $history_fornid, $last_id, $histry_act_status, $stagenocol, $histry_apvlid, $organ_id, 'group_id', '1');

    $approver_ids = explode(',', $employeeid);

    $notificationmsg = "RXIL Discounting Request No.- " . $auto_ser . " and Amount " . number_format($req_amount, 2) . " is Raised By " . $Sessionname . " and is Pending for Approval from your Side";


    foreach ($approver_ids as $approver_id) {
        $approver_id = trim($approver_id);
        if ($approver_id == '') {
            continue;
        }

        saveNotice($con, $last_id, "RXIL Discounting Request", "", $url, "", $notificationmsg, $approver_id, $sessionid, $createdDateTime);
    }


    // ==================================================
    // ACTIVITY LOG
    // ==================================================

    $module_dtls = "finance/RXIL/discounting/discounting_view.php?id=" . $last_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, $sub_sub_module2);


    // ==================================================
    // COMMIT
    // ==================================================

    mysqli_commit($con);

    jsonResponse(
        'success',
        'Discounting request submitted successfully.',
        [
            'discounting_id' => $last_id,
            'request_no' => $auto_ser
        ]
    );
} catch (Exception $e) {

    mysqli_rollback($con);

    jsonResponse(
        'error',
        $e->getMessage()
    );
}