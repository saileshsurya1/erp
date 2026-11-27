<?php
require_once('../../../../config.php');

//=============== Get Details from batch request id and external referance no =============
if (!isset($_POST['pay_details'])) {
    echo json_encode(['result' => '2', 'msg' => 'No data received']);
    exit;
}

$payload = json_decode($_POST['pay_details'], true);
$BatchRequestID  = $payload['BatchRequestID'] ?? '';
$ExternalReferenceNo = $payload['ExternalReferenceNo'] ?? '';


// ================= CONFIGURATION ================= 
// user name and password for our source account for production will be shared by bank.
//for uat user name : SYEDAPIAUTH ,password 
//$API_USERNAME   = "SYEDAPIAUTH";
//$LOGIN_PASSWORD = "HelloW#2025@";
$CLIENT_ID      = "tl8HLgWqkum182kfAG1ePr8MrSGXSlTw";
$CLIENT_SECRET  = "exDcOAbbxzV9cFC3nbzc1GFcvhWx0rsQ";
$SOURCE_IP      = "103.174.103.186";

// Bank's symmetric key (64 hex chars = 32 bytes = 256 bits)
$BANK_KEY_HEX   = "adeafda208f7e119663e5cb46f2267c0791e11715f8beaacfa50ba2c04779e57";

// SSL Certificate paths
$PRIVATE_KEY_PATH = __DIR__ . '/private_key.pem';
$PUBLIC_CERT_PATH = __DIR__ . '/public_cert.crt';

// ================= Base64 URL encoding
function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

// =================Base64 URL decoding
function base64url_decode($data) {
    return base64_decode(strtr($data, '-_', '+/'));
}

// =================encrypting individual passwords
function encryptPassword($password, $encryptionKey) {
    // The key should be exactly 16 bytes for AES-128
    $key = substr(hex2bin(str_pad($encryptionKey, 32, '0')), 0, 16);
    $iv = str_repeat("\0", 16); 
    
    $encrypted = openssl_encrypt($password,'aes-128-cbc',$key,OPENSSL_RAW_DATA,$iv);
    
    // Return as hex string (like the bank's example: "2a88a91a92a64a1")
    return bin2hex($encrypted);
}

// ================= AES Key Wrap (A256KW) - RFC 3394
function aes_key_wrap($kek, $plaintext) {
    $n = strlen($plaintext) / 8;
    $A = "\xA6\xA6\xA6\xA6\xA6\xA6\xA6\xA6";
    $R = array();
    for ($i = 1; $i <= $n; $i++) {
        $R[$i] = substr($plaintext, ($i - 1) * 8, 8);
    }
    
    for ($j = 0; $j <= 5; $j++) {
        for ($i = 1; $i <= $n; $i++) {
            $t = ($n * $j) + $i;
            $B = openssl_encrypt($A . $R[$i], 'aes-256-ecb', $kek, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING);
            $A = substr($B, 0, 8);
            
            for ($k = 7; $k >= 0; $k--) {
                $A[$k] = chr(ord($A[$k]) ^ (($t >> (8 * (7 - $k))) & 0xFF));
            }
            
            $R[$i] = substr($B, 8, 8);
        }
    }
    
    $C = $A;
    for ($i = 1; $i <= $n; $i++) {
        $C .= $R[$i];
    }
    
    return $C;
}

// ================= AES Key Unwrap (A256KW) - RFC 3394
function aes_key_unwrap($kek, $ciphertext) {
    $n = (strlen($ciphertext) / 8) - 1;
    $A = substr($ciphertext, 0, 8);
    $R = array();
    
    for ($i = 1; $i <= $n; $i++) {
        $R[$i] = substr($ciphertext, $i * 8, 8);
    }
    
    for ($j = 5; $j >= 0; $j--) {
        for ($i = $n; $i >= 1; $i--) {
            $t = ($n * $j) + $i;
            $A_xor = $A;
            
            for ($k = 7; $k >= 0; $k--) {
                $A_xor[$k] = chr(ord($A_xor[$k]) ^ (($t >> (8 * (7 - $k))) & 0xFF));
            }
            
            $B = openssl_decrypt($A_xor . $R[$i], 'aes-256-ecb', $kek, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING);
            $A = substr($B, 0, 8);
            $R[$i] = substr($B, 8, 8);
        }
    }
    
    $default_iv = "\xA6\xA6\xA6\xA6\xA6\xA6\xA6\xA6";
    if ($A !== $default_iv) {
        return false;
    }
    
    $plaintext = '';
    for ($i = 1; $i <= $n; $i++) {
        $plaintext .= $R[$i];
    }
    
    return $plaintext;
}

// ================= Encrypt data using JWE with A256KW + A128CBC-HS256 
function encryptJWE($payload, $kek_hex) {
    $kek = hex2bin($kek_hex);
    $cek = openssl_random_pseudo_bytes(32);
    $wrapped_cek = aes_key_wrap($kek, $cek);
    
    $header = json_encode([
        'alg' => 'A256KW',
        'enc' => 'A128CBC-HS256',
        'zip' => 'DEF'
    ]);
    $encoded_header = base64url_encode($header);
    
    $compressed_payload = gzdeflate($payload, 9);
    $iv = openssl_random_pseudo_bytes(16);
    
    $mac_key = substr($cek, 0, 16);
    $enc_key = substr($cek, 16, 16);
    
    $ciphertext = openssl_encrypt(
        $compressed_payload,
        'aes-128-cbc',
        $enc_key,
        OPENSSL_RAW_DATA,
        $iv
    );
    
    $aad = $encoded_header;
    $al = pack('N2', 0, strlen($aad) * 8);
    $mac_input = $aad . $iv . $ciphertext . $al;
    $mac = hash_hmac('sha256', $mac_input, $mac_key, true);
    $auth_tag = substr($mac, 0, 16);
    
    $jwe = $encoded_header . '.' .
           base64url_encode($wrapped_cek) . '.' .
           base64url_encode($iv) . '.' .
           base64url_encode($ciphertext) . '.' .
           base64url_encode($auth_tag);
    
    return $jwe;
}

// ================= Decrypt JWE token 
function decryptJWE($jwe, $kek_hex) {
    $kek = hex2bin($kek_hex);
    $parts = explode('.', $jwe);
    
    if (count($parts) !== 5) {
        return false;
    }
    
    list($encoded_header, $encoded_wrapped_cek, $encoded_iv, $encoded_ciphertext, $encoded_tag) = $parts;
    
    $header = json_decode(base64url_decode($encoded_header), true);
    $wrapped_cek = base64url_decode($encoded_wrapped_cek);
    $iv = base64url_decode($encoded_iv);
    $ciphertext = base64url_decode($encoded_ciphertext);
    $auth_tag = base64url_decode($encoded_tag);
    
    $cek = aes_key_unwrap($kek, $wrapped_cek);
    if ($cek === false) {
        return false;
    }
    
    $mac_key = substr($cek, 0, 16);
    $enc_key = substr($cek, 16, 16);
    
    $aad = $encoded_header;
    $al = pack('N2', 0, strlen($aad) * 8);
    $mac_input = $aad . $iv . $ciphertext . $al;
    $mac = hash_hmac('sha256', $mac_input, $mac_key, true);
    $computed_tag = substr($mac, 0, 16);
    
    if (!hash_equals($computed_tag, $auth_tag)) {
        return false;
    }
    
    $compressed_payload = openssl_decrypt(
        $ciphertext,
        'aes-128-cbc',
        $enc_key,
        OPENSSL_RAW_DATA,
        $iv
    );
    
    if ($compressed_payload === false) {
        return false;
    }
    
    if (isset($header['zip']) && $header['zip'] === 'DEF') {
        $payload = gzinflate($compressed_payload);
    } else {
        $payload = $compressed_payload;
    }
    
    return $payload;
}

// ================= Generate RSA-SHA256 digital signature 
function generateSignature($data, $privateKeyPath) {
    if (!file_exists($privateKeyPath)) {
        die("Private key not found at $privateKeyPath");
    }
    
    $privateKey = openssl_pkey_get_private(file_get_contents($privateKeyPath));
    if (!$privateKey) {
        die("Failed to load private key: " . openssl_error_string());
    }
    
    openssl_sign($data, $signature, $privateKey, OPENSSL_ALGO_SHA256);
    openssl_free_key($privateKey);
    
    return base64_encode($signature);
}

// =================  Get the encryption key (first 25 chars of BANK_KEY_HEX)
$encryptionKey = substr($BANK_KEY_HEX, 0, 25);

// =================  Encrypt passwords using simple encryption (NOT JWE)
//$encryptedLoginPassword = encryptJWE($LOGIN_PASSWORD, $encryptionKey);
$encryptedLoginPassword = "56a56a59a59a58a58";

//================ Combine Username and the Encrypted Password with a colon
$authValue = "Basic ".base64_encode($API_USERNAME . ":" . $encryptedLoginPassword);
$innerData = [
    "Authorization"  => "Basic NTc1MTAzNzlNOjJhODhhOTFhOTJhNjRhMQ==",
    "TFAPassword"     => "234322408844044445487",
    "customerID"     => "57510379",
    "BatchRequestID"     => "BATCH20260627152042753",
    //"BatchRequestID"     => $BatchRequestID,
];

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
    die("JWE encryption test: FAILED\n");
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

//$ch = curl_init("https://api.canarauat.bank.in/uat/apib/payment/single-payment");
$ch = curl_init("https://uat-apibanking.canarabank.in/v1/batch/batch-initiation");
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
    echo json_encode(['result' => 0, 'status' => 'curl_error', 'message'=> "CURL Error: $curlError", 'http_code'=> $httpCode, 'raw'=> null ]);
    exit;
}

//echo "Raw Response:\n$response\n\n";
$resArray = json_decode($response, true);

$outerApiResult = $resArray['Response']['body']['result'] ?? null;

if (isset($resArray['Response']['body']['encryptData'])) {

    $encryptData = $resArray['Response']['body']['encryptData'];

    if (is_string($encryptData)) {
        $decrypted    = decryptJWE($encryptData, $BANK_KEY_HEX);
        $responseData = $decrypted ? json_decode($decrypted, true) : null;
    } else {
        $responseData = $encryptData; // already plain array (error case Wise Status/Desc)
    }

    if ($responseData === null) {
        echo json_encode([
            'result' => 0,
            'status' => 'Decrypt_failed',
            'message' => 'Failed to decrypt bank response',
            'http_code' => $httpCode,
            'api_result'=> $outerApiResult,
            'raw' => $resArray
        ]);
        exit;
    }

    // ---- bank side error status (Status/Desc format) ----
    if (isset($responseData['Status']) || isset($responseData['Desc'])) {
        echo json_encode([
            'result'    => 2,
            'status'    => 'Bank_rejected',
            'message'   => $responseData['Desc'] ?? 'Bank returned an error',
            'bank_status_code' => $responseData['Status'] ?? null,
            'http_code' => $httpCode,
            'api_result'=> $outerApiResult,
            'raw'       => $responseData
        ]);
        exit;
    }

    // ---- SUCCESS ----
    $referenceNumber  = $responseData['referenceNumber'] ?? null;
    $BatchRequestID   = $responseData['BatchRequestID'] ?? null;
    $inner            = $responseData['response'] ?? [];
    $batchReferenceNo = $inner['batchReferenceNo'] ?? null;
    $rdesc            = $inner['result']['rdesc'] ?? null;
    $TRANSACTION_REF_NO= $inner['TRANSACTION_REF_NO'] ?? null;

    echo json_encode([
        'result'           => 1,
        'status'           => 'SUCCESSFUL',
        'message'          => $rdesc ?? 'Batch initiated successfully',
        'referenceNumber'  => $referenceNumber,
        'BatchRequestID_initiation'=> $BatchRequestID,
        'batchReferenceNo' => $batchReferenceNo,
        'TRANSACTION_REF_NO'=> $TRANSACTION_REF_NO,
        'http_code'        => $httpCode,
        'api_result' => $outerApiResult,
        'raw' => $responseData
    ]);
    exit;

} elseif (isset($resArray['errorCode']) || isset($resArray['ErrorCode'])) {
    $errorCode = $resArray['errorCode'] ?? $resArray['ErrorCode'];
    $errorMsg  = $resArray['errorMessage'] ?? $resArray['ErrorMessage'] ?? 'Unknown error';

    echo json_encode([
        'result'    => 0,
        'status'    => 'Api_error',
        'message'   => "Error $errorCode: $errorMsg",
        'http_code' => $httpCode,
        'api_result'=> $outerApiResult,
        'raw'       => $resArray
    ]);
    exit;

} else {
    echo json_encode([
        'result'    => 0,
        'status'    => 'Unexpected',
        'message'   => 'Unexpected response from bank',
        'http_code' => $httpCode,
        'api_result'=> $outerApiResult,
        'raw'       => $resArray
    ]);
    exit;
}


//----------- UAT ---------
/* if (isset($resArray['Response']['body']['encryptData'])) {
    $decrypted = decryptJWE($resArray['Response']['body']['encryptData'], $BANK_KEY_HEX);
    
    if ($decrypted) {
        echo "Decrypted Response:\n";
        $responseData = json_decode($decrypted, true);
        print_r($responseData);
        
        if (isset($responseData['metadata']['status']['code']) && 
            $responseData['metadata']['status']['code'] == '200') {
            echo "\nTRANSACTION SUCCESSFUL!\n";
            if (isset($responseData['utr'])) {
                echo "UTR: " . $responseData['utr'] . "\n";
            }
        }
    } else {
        echo "Failed to decrypt response\n";
    }
} elseif (isset($resArray['errorCode']) || isset($resArray['ErrorCode'])) {
    $errorCode = $resArray['errorCode'] ?? $resArray['ErrorCode'];
    $errorMsg = $resArray['errorMessage'] ?? $resArray['ErrorMessage'] ?? 'Unknown';
    
    echo "ERROR\n";
    echo "Code: $errorCode\n";
    echo "Message: $errorMsg\n";
} else {
    echo "Unexpected response\n";
    print_r($resArray);
} */
?>