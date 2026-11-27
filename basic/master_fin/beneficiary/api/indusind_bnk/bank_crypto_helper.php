<?php
/**
 * bank_crypto_helper.php
 * ---------------------------------------------------------
 * Common AES-256-GCM encrypt/decrypt + hash helpers.
 * ---------------------------------------------------------
 */
//===== Encrypt function 
function encryptPayload($plainText, $key, $iv)
{
    $tag = '';

    $cipherText = openssl_encrypt(
        $plainText,
        'aes-256-gcm',
        $key,
        OPENSSL_RAW_DATA,
        $iv,
        $tag
    );

    if ($cipherText === false) {
        throw new Exception('Encryption failed');
    }

    // Append tag with ciphertext
    return base64_encode($cipherText . $tag);
}

//===== Decrypt function 
function decryptPayload($encryptedText, $key, $iv)
{
    $decoded = base64_decode($encryptedText);

    $tag = substr($decoded, -16);
    $cipherText = substr($decoded, 0, -16);

    return openssl_decrypt(
        $cipherText,
        'aes-256-gcm',
        $key,
        OPENSSL_RAW_DATA,
        $iv,
        $tag
    );
}


function requestHashOf($innerDataJson, $hexKey)
{
    return base64_encode(hash_hmac('sha256', $innerDataJson, $hexKey, true));
}


/**
 * Calls the bank API using an organization's config array
 * for a beneficiary list, then returns the decoded and
 * decrypted response.
 *
 * $apiUrl can be either the beneficiaryrequest or
 * beneficiaryenquiry endpoint, making this function reusable
 * for both.
 */
//========== bene request Time call 
function callBankApi($apiUrl, $finalPayload, $orgCfg)
{
    $headers = [
        "Content-type: application/json",
        "IBL-Client-Id: {$orgCfg['client_id']}",
        "IBL-Client-Secret: {$orgCfg['client_secret']}",
    ];
 
    $ch = curl_init($apiUrl);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $finalPayload,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_TIMEOUT        => 30,
    ]);
 
    $response  = curl_exec($ch);
    $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
 
    return [
        'http_code'  => $httpCode,
        'curl_error' => $curlError,
        'raw'        => $response,
    ];
}

//========= Bene enquiry time  call api 
function callBank_enquiry_Api($apiUrl, $finalPayload, $orgCfg)
{
    $headers = [
        "Content-Type: application/json",
        "IBL-Client-Id: {$orgCfg['client_id']}",
        "IBL-Client-Secret: {$orgCfg['client_secret']}",
    ];

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $apiUrl,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $finalPayload,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_FRESH_CONNECT  => true, // It will establish a dynamic HTTP session for each organization
        CURLOPT_FORBID_REUSE   => true, // he connection will be closed after every request to avoid header mixing.
    ]);

    $response  = curl_exec($ch);
    $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    return [
        'http_code'  => $httpCode,
        'curl_error' => $curlError,
        'raw'        => $response,
    ];
}

//===== Bind params without hand-counting the type string
function bindStatementParams($stmt, $paramsWithTypes)
{
    $types  = '';
    $values = [];
 
    foreach ($paramsWithTypes as $pair) {
        $types    .= $pair[0];
        $values[]  = $pair[1];
    }
 
    $bindArgs   = [];
    $bindArgs[] = $types;
    foreach ($values as $key => $value) {
        $bindArgs[] = &$values[$key];
    }
 
    return call_user_func_array([$stmt, 'bind_param'], $bindArgs);
}

//========== Unique Number-Only BenCode Generator Function (Max 15 digits)
function generateUniqueBenCode($con, $orgId) {
    $isUnique = false;
    $benCode = '';

    while (!$isUnique) {
        $timestampPart = substr((string)(microtime(true) * 10000), -6); // Last 6 digits of timestamp
        $randPart      = mt_rand(10, 99); // 2-digit random number
        
        // Format: BEN + orgId + timestamp + random
        $benCode = 'BEN' . $orgId . $timestampPart . $randPart;
        
        // Strict 15 characters limit safety
        $benCode = substr($benCode, 0, 15);

        // Check in database
        $checkStmt = mysqli_prepare($con, "SELECT COUNT(*) FROM `fin_beneficiary_bencode_details` WHERE `BenCode` = ?");
        mysqli_stmt_bind_param($checkStmt, 's', $benCode);
        mysqli_stmt_execute($checkStmt);
        $count = 0;
        mysqli_stmt_bind_result($checkStmt, $count);
        mysqli_stmt_fetch($checkStmt);
        mysqli_stmt_close($checkStmt);

        if ($count == 0) {
            $isUnique = true; 
        }
    }

    return $benCode;
}