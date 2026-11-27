<?php
require_once('../../../../config.php');
require_once('../../../../auth.php');
require_once(__DIR__ . '/bank_crypto_helper.php');
$ORG_CONFIG = require __DIR__ . '/indus_config.php';

date_default_timezone_set("Asia/Calcutta");

ini_set("log_errors", 1);
ini_set("error_log", __DIR__ . "/error_log.txt");
error_reporting(E_ALL);

header('Content-Type: application/json');

const BANK_ENQUIRY_URL = 'https://indusapiuat.indusind.bank.in/indusapi-np/uat/batch/beneficiaryenquiry/V1';

function respond($arr)
{
    echo json_encode($arr);
    exit;
}

//========== Custom Enquiry Logging Helper Function (Added BenCode)
function writeEnquiryLog($status, $orgId, $orgName, $bankRefNo, $benCode, $statusCode, $message, $extraDetails = [])
{
    $logFile = __DIR__ . '/indus_enquiry_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    
    $logContent = "------\n";
    $logContent .= "[$timestamp] ENQUIRY STATUS: [$status]\n";
    $logContent .= "Org ID      : $orgId ($orgName)\n";
    $logContent .= "Bank Ref No : $bankRefNo\n";
    $logContent .= "Bene Code   : $benCode\n";
    $logContent .= "Status Code : $statusCode\n";
    $logContent .= "Description : $message\n";

    if (!empty($extraDetails)) {
        $logContent .= "Details     : " . json_encode($extraDetails, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n";
    }
    $logContent .= "---\n\n";

    file_put_contents($logFile, $logContent, FILE_APPEND | LOCK_EX);
}

$beneReqId    = isset($_POST['main_id']) ? (int)$_POST['main_id'] : 0; // bene_req_id
$batchResults = json_decode($_POST['batch_results'] ?? '', true);

if (!$beneReqId) {
    respond(['success' => false, 'message' => 'Missing main_id (bene_req_id).']);
}

if (!is_array($batchResults) || empty($batchResults)) {
    respond(['success' => false, 'message' => 'No batch results received.']);
}

//---  Enable mysqli exception handling for safe rollback
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

//--- Start Database Transaction
mysqli_begin_transaction($con);

try {

    //--Upadate table
    $updateSql = "UPDATE `fin_beneficiary_bencode_details` SET `IblAcctNo` = ?, `StatusCode_enqry` = ?, `StatusDesc_enqry` = ?, `RefNo` = ?,  `IsBatch` = ?, `BeneCount_enqry` = ?,  `Error` = ?,  `response_api` = ?, `enquiry_status` = ?, `enquiry_remark` = ?,`enquiry_byId` = ?, `update_date` = NOW() WHERE `id` = ? AND `bene_req_id` = ?";

    $updateStmt = mysqli_prepare($con, $updateSql);
    if (!$updateStmt) {
        throw new Exception('DB prepare failed: ' . mysqli_error($con));
    }


    //-- Insert history table
    $historySql = "INSERT INTO `fin_beneficiary_bencode_details_histry`  (`bene_req_id`, `bene_code_reqId`, `message_dtls`, `BenCode`, `StatusCode`, `StatusDesc`, `response_api`, `action_by`, `action_date`, `ip_address`, `type`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?)";

    $historyStmt = mysqli_prepare($con, $historySql);
    if (!$historyStmt) {
        throw new Exception('DB prepare failed (HISTORY INSERT): ' . mysqli_error($con));
    }

    $finalResults = [];

    $session_id   = $_SESSION['ERP_SESS_ID'];
    $ipAddress    = $_SERVER['REMOTE_ADDR'] ?? '';
    $historyType  = 2; //--Enquiry time 

    foreach ($batchResults as $row) {

        $insrtId      = (int) ($row['insrt_id'] ?? 0);          // main id (fin_beneficiary_bencode_details.id)
        $orgId        = (int) ($row['org_id'] ?? 0);            // org_id
        $dmtAccount   = trim($row['demant_account'] ?? '');    // demant_account
        $bankRefNo    = $row['bank_ref_no'] ?? '';
        $benCode      = $row['ben_code'] ?? '';
        $remark       = $row['remark'] ?? '';
        $wasSuccess   = !empty($row['issuccess']);

        // --- STRICT ORG_ID + DEMAT ACCOUNT MATCHING LOGIC ---
        $orgName = 'N/A';
        $org     = null;
        if (isset($ORG_CONFIG[$orgId])) {
            $cfg = $ORG_CONFIG[$orgId];
            // both should be strictly match
            if (isset($cfg['demant_account']) && trim($cfg['demant_account']) === $dmtAccount) {
                $org = $cfg;
                $orgName = $cfg['org_name'] ?? 'N/A';
            }

            // Log Skipped Entry (with BenCode)
            /* writeEnquiryLog('SKIPPED', $orgId, $orgName, $bankRefNo, $benCode, 'N/A', 'N/A', [
                'insrt_id'       => $insrtId,
                'bene_req_id'    => $beneReqId,
                'demant_account' => $dmtAccount
            ]); */
        }

        // ---  Exact Match validation Check
        if (!$wasSuccess || $bankRefNo === '' || !$org) {
            $row['enquiry_status'] = 'SKIPPED';
            $row['enquiry_note']   = 'Batch step failed, missing reference no, or exact Org ID & Demat Account mismatch.';
            $finalResults[] = $row;
            continue;
        }

        $key = hex2bin($org['hex_key']);
        $iv  = hex2bin($org['hex_iv']);

        // fetch direct cust_id and checker_id from Config
        //$custId    = $org['cust_id'] ?? '';
        //$checkerId = $org['checker_id'] ?? '';
        
        /* $enquiryReq = [
            'Customerid' => $org['cust_id'],
            'RefNo'      => $bankRefNo,
            'IsBatch'    => 'Y',
        ]; */ 

        $multiPayReq = [
            'Customerid' => $org['cust_id'],
            'RefNo'      => $bankRefNo,
            //'RefNo'      => 'DJ3531072600182130',
            'IsBatch'    => 'Y',
        ];
        
        //$innerJson     = json_encode($enquiryReq);
        $innerDataJson = json_encode($multiPayReq);
        /* echo "<h2>PLAIN JSON </h2>";
        echo "<pre>";
        echo json_encode(
            json_decode($innerDataJson,true),
            JSON_PRETTY_PRINT
        );
        echo "</pre>";  */

        //$encryptedData = encryptPayload($innerJson, $key, $iv);
        $encryptedData = encryptPayload($innerDataJson, $key, $iv);
        /* echo "<h1>ENCRYPTED DATA</h1>";
        echo $encryptedData;
        echo "<br><br>"; */

        $decencResult = decryptPayload($encryptedData, $key, $iv);
        /* echo "<h1>DECRYPTED DATA</h1>";
        echo $decencResult;
        echo "<br><br>"; */

        //$requestHash   = requestHashOf($innerJson, $org['hex_key']);
        $requestHash = base64_encode( hash_hmac( 'sha256', $innerDataJson, $org['hex_key'], true ) );
        
        //--- Final Payload as per Bank Documentation
        $finalPayload = json_encode([
            'RequestMsg'  => $encryptedData,
            'RequestHash' => $requestHash,
        ]);

        /* echo "<h2>FINAL PAYLOAD</h2>";
        echo "<pre>";
        print_r(json_decode($finalPayload, true));
        echo "</pre>"; */

        sleep(2); // Delay before API call

        $apiResult = callBank_enquiry_Api(BANK_ENQUIRY_URL, $finalPayload, $org);

        // --- DEBUG PRINT START ---
        /* echo "<h2>Bank API Debug Output</h2>";
        echo "<p><strong>HTTP Status Code:</strong> " . ($apiResult['http_code'] ?? 'N/A') . "</p>";
        echo "<p><strong>cURL Error:</strong> " . (!empty($apiResult['curl_error']) ? $apiResult['curl_error'] : 'None') . "</p>";
        echo "<p><strong>Raw Response:</strong></p>";
        echo "<pre>" . htmlspecialchars($apiResult['raw'] ?? 'No response') . "</pre>";

        exit;  */// Stop execution to inspect output
        // --- DEBUG PRINT END ---

        $logStatusType = 'FAILED';
        $enquiryStatus = '4'; //-4-FAILED
        $enquiryNote   = '';
        $refNoResp     = $bankRefNo;
        $isBatchResp   = 'Y';
        $beneCountResp = 0;
        $iblAcctNo     = '';
        $statusCodeEnq = '';
        $statusDescEnq = '';
        $decrypted     = null;

        if ($apiResult['raw'] === false) {
            $enquiryNote = 'CURL error: ' . $apiResult['curl_error'];
        } else {
            $resArray = json_decode($apiResult['raw'], true);

            if (isset($resArray['responseMsg'])) {
                $decrypted = decryptPayload($resArray['responseMsg'], $key, $iv);
                /* echo "<pre>";
                    print_r(json_decode($decrypted, true));
                echo "</pre>"; exit; */
                
                // Verify Response Hash
                //$localResponseHash   = ($decrypted !== false) ? requestHashOf($decrypted, $org['hex_key']) : null;
                $localResponseHash = ($decrypted !== false) ? base64_encode(hash_hmac('sha256', $decrypted, $org['hex_key'], true)) : null;

                $hashMatched = $decrypted !== false && isset($resArray['responseHash']) && hash_equals($resArray['responseHash'], $localResponseHash);

                if ($hashMatched) {
                    $decoded = json_decode($decrypted, true);
                    /* echo "<h2>Decrypted Response</h2>";
                    echo "<pre>";
                    print_r(json_decode($decrypted, true));
                    echo "</pre>"; */

                    $header = $decoded['BeneResp']['Header'] ?? [];
                    $bene   = $decoded['BeneResp']['BeneList'][0] ?? [];

                    $refNoResp     = $header['RefNo'] ?? $bankRefNo;
                    $isBatchResp   = $header['IsBatch'] ?? 'Y';
                    $beneCountResp = (int) ($header['BeneCount'] ?? 0);
                    $errorMsg      = $header['Error'] ?? '';

                    $iblAcctNo     = $bene['IblAcctNo'] ?? '';
                    $statusCodeEnq = $bene['StatusCode'] ?? '';
                    $statusDescEnq = $bene['StatusDesc'] ?? '';
                    
                    // Bank returned a valid, hash-verified enquiry response.
                    //$enquiryStatus = ($errorMsg === '') ? 'DONE' : 'ERROR';
                    //$enquiryNote   = $errorMsg;

                    $logStatusType = ($errorMsg === '' && $beneCountResp > 0) ? 'DONE' : 'PENDING_OR_EMPTY';
                    $enquiryStatus = ($errorMsg === '' && $beneCountResp > 0) ? '1' : '3';
                    $enquiryNote   = $errorMsg !== '' ? $errorMsg : ($beneCountResp === 0 ? 'Batch empty or in-process.' : '');
                } else {
                    $enquiryNote = 'Response hash verification failed.';
                }
            } else {
                $enquiryNote = 'Unexpected response (HTTP ' . $apiResult['http_code'] . ').';
            }
        }

        // Log API Call Output 
        writeEnquiryLog($logStatusType, $orgId, $orgName, $bankRefNo, $benCode, $statusCodeEnq, $enquiryNote, [
            'insrt_id'           => $insrtId,
            'bene_req_id'        => $beneReqId,
            'http_code'          => $apiResult['http_code'] ?? 0,
            'status_desc_enq'    => $statusDescEnq,
            'ibl_acct_no'        => $statusDescEnq,
            'request_payload'    => $multiPayReq,
            'decrypted_response' => $decrypted ? json_decode($decrypted, true) : null
        ]);

        // --- DB UPDATE  ---
        mysqli_stmt_bind_param(
            $updateStmt,
            "sssssissssssi",
            $iblAcctNo,
            $statusCodeEnq,
            $statusDescEnq,
            $refNoResp,
            $isBatchResp,
            $beneCountResp,
            $enquiryNote,
            $decrypted,
            $enquiryStatus,
            $remark,
            $session_id,
            $insrtId,      // WHERE id = ?
            $beneReqId     // AND bene_req_id = ?
        );
        
        $executed = mysqli_stmt_execute($updateStmt);

        if (!$executed) {
            throw new Exception('Database execution failed for ID: ' . $insrtId);
        }

        // --- DB INSERT (History Table) ---
        mysqli_stmt_bind_param(
            $historyStmt,
            "iisssssisi",
            $beneReqId,       // bene_req_id
            $insrtId,         // bene_code_reqId (fin_beneficiary_bencode_details.id)
            $remark,         // message_dtls
            $benCode,         // BenCode
            $statusCodeEnq,   // StatusCode
            $statusDescEnq,   // StatusDesc
            $decrypted,       // response_api
            $session_id,      // action_by
            $ipAddress,       // ip_address
            $historyType      // type
        );

        $historyExecuted = mysqli_stmt_execute($historyStmt);

        if (!$historyExecuted) {
            throw new Exception('History insert failed for ID: ' . $insrtId);
        }

        //$row['enquiry_status']  = $enquiryStatus;
        $row['enquiry_status']  = $logStatusType;
        $row['enquiry_note']    = $enquiryNote;
        $row['status_code_enq'] = $statusCodeEnq;
        $row['status_desc_enq'] = $statusDescEnq;
        $row['enquiry_remark']  = $remark;
        $row['db_updated']      = $executed;

        $finalResults[] = $row;
    }

    mysqli_stmt_close($updateStmt);
    mysqli_stmt_close($historyStmt);

    // Commit Transaction
    mysqli_commit($con);

    respond([
        'success' => true,
        'main_id' => $beneReqId,
        'results' => $finalResults,
    ]);

} catch (Exception $e) {
    mysqli_rollback($con);
    // Log Global Exception Error
    writeEnquiryLog('TRANSACTION_FAILED', 0, 'GLOBAL', 'N/A', 'N/A', 'ERR500', $e->getMessage(), [
        'bene_req_id' => $beneReqId
    ]);
    respond([
        'success' => false,
        'message' => 'Transaction failed: ' . $e->getMessage()
    ]);
}
?>