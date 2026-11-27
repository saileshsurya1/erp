<?php
require_once('../../../../config.php');
require_once('../../../../auth.php');
require_once(__DIR__ . '/bank_crypto_helper.php');
$ORG_CONFIG = require __DIR__ . '/indus_config.php';

date_default_timezone_set("Asia/Calcutta");

ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error_log.txt');
error_reporting(E_ALL);

header('Content-Type: application/json');

const BANK_BATCH_BENE_URL = 'https://indusapiuat.indusind.bank.in/indusapi-np/uat/batch/beneficiaryrequest/V1';

//========== Custom Logging Helper Function
function writeLog($status, $orgId, $orgName, $batchId, $statusCode, $message, $extraDetails = [])
{
    $logFile = __DIR__ . '/indus_bene_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    
    $logContent = "--------------------------------------------------------\n";
    $logContent .= "[$timestamp] STATUS: [$status]\n";
    $logContent .= "Org ID     : $orgId ($orgName)\n";
    $logContent .= "Batch ID   : $batchId\n";
    $logContent .= "Status Code: $statusCode\n";
    $logContent .= "Description: $message\n";

    if (!empty($extraDetails)) {
        $logContent .= "Details : " . json_encode($extraDetails, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n";
    }
    $logContent .= "--------------------------------------------------------\n\n";

    file_put_contents($logFile, $logContent, FILE_APPEND | LOCK_EX);
}

//======= For any Issue 
function respond($arr)
{
    echo json_encode($arr);
    exit;
}

//=================== Read input ============
$session_id   = $_SESSION['ERP_SESS_ID'];
$mainId       = isset($_POST['main_id']) ? (int) $_POST['main_id'] : 0;
$beneId       = trim($_POST['beneficiaryId'] ?? '');
$subtypeId    = trim($_POST['subtype_id'] ?? '');
$beneAccNum   = trim($_POST['beneficiaryaccountno'] ?? '');
$beneIfscCode = trim($_POST['beneficiaryifsc'] ?? '');
$beneBankName = trim($_POST['bankname'] ?? '');

if (!$mainId || $beneId === '' || $subtypeId === '' || $beneAccNum === '' || $beneIfscCode === '') {
    respond(['success' => false, 'message' => 'Missing required parameters.']);
}

//== Beneficiary name
$stmt = mysqli_prepare($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id` = ?");
mysqli_stmt_bind_param($stmt, 's', $subtypeId);
mysqli_stmt_execute($stmt);
$subtypeRow = mysqli_stmt_get_result($stmt)->fetch_object();
mysqli_stmt_close($stmt);

if (!$subtypeRow || empty($subtypeRow->lnkwith) || empty($subtypeRow->col_nm)) {
    respond(['success' => false, 'message' => 'Unable to resolve subtype configuration.']);
}

// Table/column names 
$lnkwithSafe = $subtypeRow->lnkwith;
$colNmSafe   = $subtypeRow->col_nm;

$stmt = mysqli_prepare($con, "SELECT $colNmSafe AS bene_name FROM $lnkwithSafe WHERE `id` = ?");
mysqli_stmt_bind_param($stmt, 's', $beneId);
mysqli_stmt_execute($stmt);
$beneRow = mysqli_stmt_get_result($stmt)->fetch_object();
mysqli_stmt_close($stmt);

$beneName = $beneRow->bene_name ?? '';
if ($beneName === '') {
    respond(['success' => false, 'message' => 'Beneficiary name could not be resolved.']);
}
//===== Column name
$insertColumns = [
    'bene_req_id', 'org_id', 'org_name', 'demant_account', 'BatchId',
    'BenCode', 'subtype_id','BenName', 'Bene_id', 'BenIFSC', 'BenAcctNo', 'BatchRefNo',
    'BeneCount', 'StatusCode', 'StatusDesc', 'MakerId', 
    'CustId', 'response_payload', 'enquiry_status', 'created_by',
];
//--'CheckerId',

$insertSql = "INSERT INTO `fin_beneficiary_bencode_details` (`" . implode('`, `', $insertColumns) . "`, `created_date`) VALUES (" . implode(', ', array_fill(0, count($insertColumns), '?')) . ", NOW())";

$insertStmt = mysqli_prepare($con, $insertSql);
if (!$insertStmt) {
    respond(['success' => false, 'message' => 'DB prepare failed: ' . mysqli_error($con)]);
}

//======Loop through every organisation, register the beneficiary, log it.
$results = [];

foreach ($ORG_CONFIG as $orgId => $org) {

    /* $key = hex2bin($org['hex_key']);
    $iv  = hex2bin($org['hex_iv']); */

    $rawKey = $org['hex_key'] ?? '';
    $rawIv  = $org['hex_iv'] ?? '';
    $orgName= $org['org_name'] ?? 'Unknown Org';

    if (!ctype_xdigit($rawKey) || strlen($rawKey) % 2 !== 0) {
        $msg = "Invalid hex_key configuration (len=" . strlen($rawKey) . ")";
        writeLog('FAILED', $orgId, $orgName, 'N/A', 'CONFIG_ERR', $msg);
        continue;
    }
    if (!ctype_xdigit($rawIv) || strlen($rawIv) % 2 !== 0) {
        $msg = "Invalid hex_iv configuration (len=" . strlen($rawIv) . ")";
        writeLog('FAILED', $orgId, $orgName, 'N/A', 'CONFIG_ERR', $msg);
        continue;
    }

    $key = hex2bin($rawKey);
    $iv  = hex2bin($rawIv);

    $batchId = 'BATCH' . $orgId . date('YmdHis') . rand(100, 999);
    //$benCode = 'BENE' . $orgId . date('ymdHis') . rand(100, 999);
    // --- Function Call for Unique BenCode  ---
    $benCode = generateUniqueBenCode($con, $orgId);
    
    $multiPayReq = [
        'MultiBeneReq' => [
            'Header' => [
                'BatchId'    => $batchId,
                'BatchCount' => 1,
                'MakerId'    => $org['maker_id'],
                'CheckerId'  => $org['checker_id'],
                'CustId'     => $org['cust_id'],
            ],
            'Body' => [
                'BeneList' => [[
                    'ReqMode'   => 'A',
                    'TranType'  => 'IMPS,NEFT,RTGS',
                    'BenCode'   => $benCode,
                    'BenName'   => $beneName,
                    'BenIFSC'   => $beneIfscCode,
                    'BenAcctNo' => $beneAccNum,
                    'IblAcctNo' => '',
                    'BenEmail'  => '',
                    'BenMobile' => '',
                    'Reserve1'  => '',
                    'Reserve2'  => '',
                    'Reserve3'  => '',
                ]],
            ],
        ],
    ];

    $innerDataJson = json_encode($multiPayReq);
    /* echo "<h2>Plain JSON Sent</h2>";
        echo "<pre>";
        echo json_encode(
            json_decode($innerDataJson,true),
            JSON_PRETTY_PRINT
        );
        echo "</pre>"; */

    $encryptedData = encryptPayload($innerDataJson, $key, $iv);
    /* echo "<h1>ENCRYPTED DATA</h1>";
    echo $encryptedData;
    echo "<br><br>"; */

    $decencResult = decryptPayload($encryptedData, $key, $iv);

    /* echo "<h1>DECRYPTED DATA</h1>";
    echo $decencResult;

    echo "<br><br>"; */

    //$requestHash   = requestHashOf($innerDataJson, $org['hex_key']);
    $requestHash = base64_encode(hash_hmac('sha256',$innerDataJson,$org['hex_key'],true) );

    $finalPayload = json_encode([
        'RequestMsg'  => $encryptedData,
        'RequestHash' => $requestHash,
    ]);

    $apiResult = callBankApi(BANK_BATCH_BENE_URL, $finalPayload, $org);

    $statusCode = 'ERR';
    $statusDesc = '';
    $bankRefNo  = '';
    $beneCount  = 0;
    $decrypted  = null;

    if ($apiResult['raw'] === false) {
        $statusCode = 'CURL_ERR';
        $statusDesc = 'CURL error: ' . $apiResult['curl_error'];
    } else {
        $resArray = json_decode($apiResult['raw'], true);

        if (isset($resArray['responseMsg'])) {
            $decrypted = decryptPayload($resArray['responseMsg'], $key, $iv);

            $localResponseHash = ($decrypted !== false) ? base64_encode(hash_hmac('sha256',$decrypted,$org['hex_key'],true) ) : null;
            //$localResponseHash = base64_encode(hash_hmac('sha256', $decrypted, $org['hex_key'], true));
            
            $hashMatched = $decrypted !== false && isset($resArray['responseHash']) && hash_equals($resArray['responseHash'], $localResponseHash);

            if ($hashMatched) {
                $decodedResp = json_decode($decrypted, true);
                $statusCode  = $decodedResp['StatusCode'] ?? 'UNKNOWN';
                $statusDesc  = $decodedResp['StatusDesc'] ?? '';
                $bankRefNo   = $decodedResp['BatchRefNo'] ?? '';
                $beneCount   = $decodedResp['BeneCount'] ?? '';
            } else {
                $statusCode = 'HASH_ERR';
                $statusDesc = 'Response hash verification failed.';
            }
        } else {
            $statusCode = 'HTTP_' . ($apiResult['http_code'] ?? 'ERR');
            $statusDesc = 'Unexpected bank response (HTTP ' . $apiResult['http_code'] . ').';
        }
    } 

    //-----STatic
    //$decodedResp = json_decode($decrypted, true);
    // $statusCode  = "R000" ?? 'UNKNOWN';
    // $statusDesc  = "fgdfgfd dgf";
    // $bankRefNo   = "3746383943" . $benCode;
    // $beneCount   = '1';
    $isSuccess = ($statusCode === 'R000');
    //- 2-PENDING ,4-FAILED
    $enquiryStatus = ($statusCode === 'R000') ? '2' : '4';

    //========= Logging Execution Status in File
    $logStatusType = $isSuccess ? 'SUCCESS' : 'FAILED';
    writeLog(
        $logStatusType,
        $orgId,
        $org['org_name'],
        $batchId,
        $statusCode,
        $statusDesc,
        [
            'BenCode'    => $benCode,
            'BenName'    => $beneName,
            'BankRefNo'  => $bankRefNo,
            'Response'   => $decrypted ? json_decode($decrypted, true) : $apiResult['raw']
        ]
    );

    bindStatementParams($insertStmt, [
        'bene_req_id'      => ['i', $mainId],
        'org_id'           => ['i', $orgId],
        'org_name'         => ['s', $org['org_name']],
        'demant_account'   => ['s', $org['demant_account'] ?? ''],
        'BatchId'          => ['s', $batchId],
        'BenCode'          => ['s', $benCode],
        'subtype_id'       => ['i', $subtypeId],
        'BenName'          => ['s', $beneName],
        'Bene_id'          => ['s', $beneId],
        'BenIFSC'          => ['s', $beneIfscCode],
        'BenAcctNo'        => ['s', $beneAccNum],
        'BatchRefNo'       => ['s', $bankRefNo],
        'BeneCount'        => ['i', $beneCount],
        'StatusCode'       => ['s', $statusCode],
        'StatusDesc'       => ['s', $statusDesc],
        'MakerId'          => ['s', $org['maker_id']],
        'CustId'           => ['s', $org['cust_id']],
        'response_payload' => ['s', $decrypted],
        'enquiry_status'   => ['s', $enquiryStatus],
        'created_by'       => ['s', $session_id],
    ]);
    //--'CheckerId'        => ['s', $org['checker_id']],
    mysqli_stmt_execute($insertStmt);
    $detailId = mysqli_insert_id($con);

    $results[] = [
        'insrt_id'    => $detailId,
        'org_id'      => $orgId,
        'org_name'    => $org['org_name'],
        'cust_id'     => $org['cust_id'],
        'batch_id'    => $batchId,
        'ben_code'    => $benCode,
        'bank_ref_no' => $bankRefNo,
        'bene_count'  => $beneCount,
        'status_code' => $statusCode,
        'status_desc' => $statusDesc,
        'success'     => $isSuccess,
    ];
}

mysqli_stmt_close($insertStmt);

respond([
    'success' => true,
    'main_id' => $mainId,
    'results' => $results,
]);