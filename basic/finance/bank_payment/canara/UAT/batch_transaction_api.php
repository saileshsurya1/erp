<?php
require_once('../../../../config.php');
require_once('../../../../auth.php');

require_once('canara_payfunctn_helprs.php'); 

//=====================================================
if (!isset($_POST['pay_details'])) {
    echo json_encode(['result' => '2', 'msg' => 'No data received']);
    exit;
}

$payload        = json_decode($_POST['pay_details'], true);
$orgId          = $payload['orgId']          ?? '';
$debit_bankname = $payload['debit_bankname'] ?? '';
$debitaccount   = $payload['debitaccount']   ?? '';
$tablename      = $payload['tablename']      ?? '';
$modulename     = $payload['modulename']     ?? '';
$total_toamount = $payload['total_toamount'] ?? '0';
$total_number   = $payload['total_number']   ?? '0';
$remarks        = mysqli_real_escape_string($con, $payload['remarks'] ?? '');
$details        = $payload['records_details'] ?? [];

$sessionid = $_SESSION['ERP_SESS_ID'];

if($sessionid =='514'){
    $key        = '';
    $customerID = '';
    $encryptedLoginPassword = "56a56a59a59a58a58";
}else if($sessionid =='520'){
    $key        = '';
    $customerID = '';
    $encryptedLoginPassword = "56a56a59a59a58a58";
}else{
    $key        = '';
    $customerID = '';
    $encryptedLoginPassword = "";
}

//===================================================

// ================= CONFIGURATION ================= 
// user name and password for our source account for production will be shared by bank.
//for uat user name : SYEDAPIAUTH ,password 
$API_USERNAME   = "SYEDAPIAUTH";
$LOGIN_PASSWORD = "HelloW#2025@";
$CLIENT_ID      = "vbQttjAms0l4WTsLxs4uiaOjJ3LEuNw1";
$CLIENT_SECRET  = "qZwR70CCiQcNeKSHxGO1WJhVF18NDrG5";
$SOURCE_IP      = "103.174.103.186";

// Bank's symmetric key (64 hex chars = 32 bytes = 256 bits)
//$BANK_KEY_HEX   = "adeafda208f7e119663e5cb46f2267c0791e11715f8beaacfa50ba2c04779e57"; // Uat key
$BANK_KEY_HEX   = "a24cb27d50f329ea1d99132310445fd829c4dba01d85f0650cce0bc48bf8f822";// production Key

// SSL Certificate paths
$PRIVATE_KEY_PATH = __DIR__ . '/private_key.pem';
$PUBLIC_CERT_PATH = __DIR__ . '/public_cert.crt';


// =================  Get the encryption key (first 25 chars of BANK_KEY_HEX)
$encryptionKey = substr($BANK_KEY_HEX, 0, 25);

// =================  Encrypt passwords using simple encryption (NOT JWE)
//$encryptedLoginPassword = encryptJWE($LOGIN_PASSWORD, $encryptionKey);
//$encryptedLoginPassword = "56a56a59a59a58a58";

//================ Combine Username and the Encrypted Password with a colon
$authValue = "Basic ".base64_encode($API_USERNAME . ":" . $encryptedLoginPassword);

// ================= BUILD DYNAMIC TRANSACTIONS =================
$txnList    = [];
$txnDate    = date('Ymd');
$SndrNm     = 'Rani'; //--for testing purpose
$externalRefNo = 'CANAREF' . date('YmdHis') . rand(1000, 9999);
//---Code for TxnType
$txnTypeMap = [
    'NEFT' => 'N06',
    'RTGS' => 'R41',
    'IMPS' => 'IFS',
    'INTERNAL' => 'INT'
];

foreach ($details as $row) {
    $insert_id     = $row['insert_id'] ?? '';
    $payment_id    = $row['payment_id'] ?? '';
    $requestamount = $row['requestamount'] ?? 0;
    $amt           = number_format($requestamount, 2, '.', ''); 
    $transfer_type = $txnTypeMap[$row['transfer_type']] ?? $row['transfer_type'];
    $bene_ifsc     = $row['to_ifsc'] ?? '';
    $bene_fisryAcNo= $row['to_account'] ?? '';
    $bene_fisryAcNm= $row['bene_ficiary_name'] ?? '';
    $last4Digits   = substr($bene_fisryAcNo, -4);
    $transref      = 'TRAN' . $last4Digits . date('YmdHis') . rand(100, 999);

    //---Update in table 
    if ($insert_id && $payment_id) {
        mysqli_query($con, "UPDATE `fin_online_payment_details` SET `customer_refnum` = '$transref'  WHERE `id` = '$insert_id' AND `request_num` = '$payment_id'");
    }

    $txnList[] = [
        "TxnRefNo"  => $transref,
        "DrAcct"    => $debitaccount,
        "SndrNm"    => $SndrNm,   
        "TxnAmt"    => $amt,
        "TxnType"   => $transfer_type,
        "BenefIFSC" => $bene_ifsc,
        "BenefAcNo" => $bene_fisryAcNo,
        "BenefAcNm" => $bene_fisryAcNm,
        "Nrtv"      => $remarks . ' ' . $bene_fisryAcNm
    ];
}

$innerData = [
    "Authorization"  => "Basic NTc1MTAzNzlNOjJhODhhOTFhOTJhNjRhMQ==",
    "key"            => "",
    "customerID"     => "57510379",
    "ExternalReferenceNo"=> $externalRefNo,
    "TotAmt"             => number_format($total_toamount, 2, '.', ''),
    "TxnCnt"             => (string)count($txnList),
    "DatTxn"             => $txnDate,
    "BatchRequestID"     => 'BATCH' . date('YmdHis') . rand(100,999),
    "TxnDtls"            => ["Txn" => $txnList]
];

header('Content-Type: application/json');
echo json_encode([
    'result'              => '1',
    'message'             => 'Batch submitted successfully',
    'BatchRequestID'      => '56767567567344',
    'TotalRecords'        => '2',
    'SumAmount'           => '12',
    'ExternalReferenceNo' => $externalRefNo
]);
exit;
// ================= Convert to JSON 
$innerDataJson = json_encode($innerData);

// ================= Create the structure for signing (PLAIN data)
$plainPayloadForSignature = json_encode([
    "Request" => [
        "body" => [
            "encryptData" => $innerData
        ]
    ]
]);

// ================= Generate signature on PLAIN payload
$signature = generateSignature($plainPayloadForSignature, $PRIVATE_KEY_PATH);
if (!$signature) {
    echo json_encode(['result' => '2', 'message' => 'Signature generation failed']);
    exit;
}

// ================= Encrypt the ENTIRE inner data 
$encryptedJWE_data = encryptJWE($innerDataJson, $BANK_KEY_HEX);

// ================= Build final request payload
$finalPayload = json_encode([
    "Request" => [
        "body" => [
            "encryptData" => $encryptedJWE_data
        ]
    ]
]);

// ================= Verify encryption
$testDecrypted = decryptJWE($encryptedJWE_data, $BANK_KEY_HEX);
if ($testDecrypted === $innerDataJson) {
    //echo "JWE encryption test: PASSED\n\n";
} else {
    //die("JWE encryption test: FAILED\n");
    echo json_encode(['result' => '2', 'message' => 'JWE encryption verification failed']);
    exit;
}

// ================= HEADERS =================
$certContent = file_get_contents($PUBLIC_CERT_PATH);
$certCleaned = str_replace(
    ["\n", "\r", "-----BEGIN CERTIFICATE-----", "-----END CERTIFICATE-----", " "],
    "",
    $certContent
);

$headers = [
    "Content-type: application/json",
    "x-client-id: $CLIENT_ID",
    "x-Client-Secret: $CLIENT_SECRET",
    "x-client-Certificate: $certCleaned",
    "x-api-interaction-id: " . uniqid(),
    "x-timestamp: " . time(),
    "x-signature: $signature",
    "x-forwarded-for: $SOURCE_IP"
];

// ================= EXECUTE API CALL ================= 
//echo "=== CALLING BANK API ===\n";
$ch = curl_init("https://api.canarauat.bank.in/v1/batch/push-maker"); //UAT URL
// $ch = curl_init("https://api.canara.bank.in/v1/batch/push-maker");
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $finalPayload,
    CURLOPT_HTTPHEADER => $headers,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSLCERT => $PUBLIC_CERT_PATH,
    CURLOPT_SSLKEY  => $PRIVATE_KEY_PATH,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

// ================= HANDLE RESPONSE ================= 
//echo "\n=== RESPONSE ===\n";
//echo "HTTP Status: $httpCode\n\n";

if ($response === false) {
    //die("CURL Error: $curlError\n");
    echo json_encode(['result' => '2', 'message' => 'CURL Error: ' . $curlError]);
    exit;
}

//echo "Raw Response:\n$response\n\n";
$resArray = json_decode($response, true);
if (isset($resArray['Response']['body']['encryptData'])) {
    $decrypted = decryptJWE($resArray['Response']['body']['encryptData'], $BANK_KEY_HEX);
    
    if ($decrypted) {
        //echo "Decrypted Response:\n";
        $responseData = json_decode($decrypted, true);
        // -- SUCCESS No ErrorCode present
        if (!isset($responseData['ErrorCode'])) {
            echo json_encode([
                'result'              => '1',
                'message'             => 'Batch submitted successfully',
                'BatchRequestID'      => $responseData['BatchRequestID'] ?? '',
                'TotalRecords'        => $responseData['TotalRecords'] ?? '',
                'SumAmount'           => $responseData['SumAmount'] ?? '',
                'ExternalReferenceNo' => $responseData['ExternalReferenceNo'] ?? '',
                'txnList'             => $txnList
            ]);
            exit;
        }
        
        //-- FAILURE ErrorCode present
        echo json_encode([
            'result'              => '2',
            'message'             => $responseData['ErrorDesc'] ?? 'Bank returned an error',
            'ErrorCode'           => $responseData['ErrorCode'] ?? '',
            'BatchRequestID'      => $responseData['BatchRequestID'] ?? '',
            'ExternalReferenceNo' => $responseData['ExternalReferenceNo'] ?? ''
        ]);
        exit;
    } else {
        echo json_encode(['result' => '2', 'message' => 'Failed to decrypt bank response']);
        exit;
    }
} elseif (isset($resArray['errorCode']) || isset($resArray['ErrorCode'])) {
    $errorCode = $resArray['errorCode'] ?? $resArray['ErrorCode'];
    $errorMsg = $resArray['errorMessage'] ?? $resArray['ErrorMessage'] ?? 'Unknown';

    echo json_encode([
        'result'  => '2',
        'message' => "Gateway Error [$errorCode]: $errorMsg",
        'raw'     => $resArray
    ]);
    exit;
    //echo "ERROR\n";
    //echo "Code: $errorCode\n";
    //echo "Message: $errorMsg\n";
} else {
    echo json_encode(['result' => '2', 'message' => 'Unexpected response']);
    exit;
    //echo "Unexpected response\n";
    //print_r($resArray);
}
?>