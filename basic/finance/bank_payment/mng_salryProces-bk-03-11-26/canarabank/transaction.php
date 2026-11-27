<?php
    require_once('../../../../config.php');

    $API_USERNAME     = "suryam.it";
    $LOGIN_PASSWORD   = "HelloW#2025@";
    $CLIENT_ID        = "tl8HLgWqkum182kfAG1ePr8MrSGXSlTw"; // x-client-id
    $CLIENT_SECRET    = "exDcOAbbxzV9cFC3nbzc1GFcvhWx0rsQ"; // x-Client-Secret

    $BANK_KEY_HEX = "adeafda208f7e119663e5cb46f2267c0791e11715f8beaacfa50ba2c04779e57";

    $ENCRYPTION_KEY = substr(hex2bin($BANK_KEY_HEX), 0, 16); // 16 bytes
    $CIPHER_METHOD = "AES-128-CBC";

    //--- Key ----
    $KEY_FIELD_VALUE = substr($BANK_KEY_HEX, 0, 25);
    
    $PRIVATE_KEY_PATH = __DIR__ . '/private_key.pem';
    $PUBLIC_CERT_PATH = __DIR__ . '/public_cert.crt';

    $SOURCE_IP        = "103.224.109.109";

    //========== Encrypts data using AES-128-CBC
    /* function encryptPayload($data) {
        global $ENCRYPTION_KEY, $CIPHER_METHOD; 
        
        $ivLength = openssl_cipher_iv_length($CIPHER_METHOD);
        $iv = openssl_random_pseudo_bytes($ivLength);
        
        // Encrypt raw data
        $encrypted = openssl_encrypt($data, $CIPHER_METHOD, $ENCRYPTION_KEY, OPENSSL_RAW_DATA, $iv);
        
        // Return: Base64( IV + EncryptedData )
        return base64_encode($iv . $encrypted);
    } */
    function encryptPayload($plainText) {
        global $ENCRYPTION_KEY, $CIPHER_METHOD;

        $iv = random_bytes(16);

        $encrypted = openssl_encrypt(
            $plainText,
            $CIPHER_METHOD,
            $ENCRYPTION_KEY,
            OPENSSL_RAW_DATA,
            $iv
        );

        if ($encrypted === false) {
            die("Encryption failed");
        }

        // base64( IV + encryptedData )
        return base64_encode($iv . $encrypted);
    }


    //========== Decrypts the token ==========
    function decryptToken($encryptedToken) {
        global $ENCRYPTION_KEY, $CIPHER_METHOD;
        
        $data = base64_decode($encryptedToken);
        $ivLength = openssl_cipher_iv_length($CIPHER_METHOD);
        
        if (strlen($data) < $ivLength) { return null; } 
        
        $iv = substr($data, 0, $ivLength);
        $ciphertext = substr($data, $ivLength);
        
        return openssl_decrypt($ciphertext, $CIPHER_METHOD, $ENCRYPTION_KEY, OPENSSL_RAW_DATA, $iv);
    }

    function generateSignature($payload, $keyPath) {
        $pkey = openssl_pkey_get_private(file_get_contents($keyPath));
        openssl_sign($payload, $signature, $pkey, OPENSSL_ALGO_SHA256);
        return base64_encode($signature);
    }

    function getPublicCertContent($certPath) {
        return str_replace(
            ["-----BEGIN CERTIFICATE-----", "-----END CERTIFICATE-----", "\n", "\r"],
            "",
            file_get_contents($certPath)
        );
    }
    
    //======== Combine and Base64 Encode ========
    
    $encryptedPassword = encryptPayload($LOGIN_PASSWORD);

    $decodedString = base64_encode($API_USERNAME . ":" . $encryptedPassword);

    $authHeaderValue = "Basic " . $decodedString;

    //---txnPassword also encrypted 
    $encryptedTxnPass = encryptPayload($LOGIN_PASSWORD); 

    //========= Check Username pasword decode  Start ========
    /* $decoded = base64_decode($decodedString);
    echo "1. Decoded String: " . $decoded . "<br>";

    //---Separate Username and Encrypted Password using the colon delimiter
    $parts = explode(':', $decoded);
    if(count($parts) < 2) {
        echo "Error: Token format is invalid (No colon found)";
        exit;
    }
    $extractedUsername = $parts[0];
    $extractedEncryptedPass = $parts[1];
    echo "Extracted Username: " . $extractedUsername . "<br>";

    //---Decrypt JUST the password part
    $originalPassword = decryptToken($extractedEncryptedPass);

    echo "Decrypted Password: " . $originalPassword; 
    exit; */
    
    //========= Check Username pasword decode  end ==========

    // ========= all data to array ==============
    $rowData = [
		"Authorization"  => $authHeaderValue,  
		"key"            => $KEY_FIELD_VALUE, 
        "customerID"     => "57510379", 
        "srcAcctNumber"  => "125002084639",
        "txnPassword"    => $encryptedTxnPass,
        "branchCode"     => "402",
		"destAcctNumber" => "9833111000032",
        "ifscCode"       => "ICIC0000598",
        "txnAmount"      => "1.23",
		"benefName"      => "Puja verma",
		"userRefNo"      => "TXN" . time(),
        "narration"      => "Remittance to Mr X",
        "valueDate"      => date('d-m-Y'),
        "TrnType"        => "NEFT"

	];

    // ================= ENCRYPT FULL BODY ================= 

    $plainJson     = json_encode($rowData, JSON_UNESCAPED_SLASHES);
    //print_r($plainJson);exit;
    $encryptedBody = encryptPayload($plainJson);

    $finalPayload = json_encode([
        "Request" => [
            "body" => [
                "encryptData" => $encryptedBody
            ]
        ]
    ]);

    //print_r($finalPayload);exit;

    // ================= SIGNATURE ================= 

    $signature = generateSignature($encryptedBody, $PRIVATE_KEY_PATH);

    //print_r($signature);exit;

    /* ================= HEADERS ================= */

    $headers = [
        "Content-Type: application/json",
        "x-client-id: $CLIENT_ID",
        "x-client-secret: $CLIENT_SECRET",
        "x-client-certificate: " . getPublicCertContent($PUBLIC_CERT_PATH),
        "x-api-interaction-id: " . uniqid(),
        "x-timestamp: " . gmdate("Y-m-d\TH:i:s\Z"),
        "x-signature: $signature",
        "x-source-ip: $SOURCE_IP"
    ];

    // ================= CURL ================= /

    $url = "https://uat-apibanking.canarabank.in/uat/apib/payment/neft";

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $finalPayload,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($response === false) {
        echo "CURL ERROR: " . curl_error($ch);
    } else {
        echo "HTTP CODE: $httpCode<br>";
        echo "<pre>$response</pre>";
    }

    curl_close($ch);



    

