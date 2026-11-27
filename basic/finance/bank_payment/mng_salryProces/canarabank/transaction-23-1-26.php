<?php
    require_once('../../../../config.php');
    
    $apiUsername  = "SYEDAPIAUTH";            
    $loginPassword = "2a88a91a92a64a1";  
    $txnPassword  = "2a88a91a92a64a1a1a3"; 
    $ACTUAL_CLIENT_ID = "tl8HLgWqkum182kfAG1ePr8MrSGXSlTw";
    $ACTUAL_CLIENT_SECRET = "exDcOAbbxzV9cFC3nbzc1GFcvhWx0rsQ";
    $interaction_id = "adeafda208f7e119663e5cb46f2267c0791e11715f8beaacfa50ba2c04779e57";
    
    $ENCRYPTION_KEY_HEX = '2457bf1dc01659e2cd0af14dced615376aaab76f40c0e89d641421f807112b84';

    // --- CUSTOM CRYPTO FUNCTIONS ---
    
    function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    
    function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/'));
    }

    //------Manual AES Key Wrap (RFC 3394) - ENCRYPTION
    function aesKeyWrap_Manual($kek, $plaintext) {
        $iv = hex2bin('A6A6A6A6A6A6A6A6');
        $n = strlen($plaintext) / 8;
        $r = str_split($plaintext, 8);
        $a = $iv;
        $options = defined('OPENSSL_NO_PADDING') ? OPENSSL_NO_PADDING : OPENSSL_ZERO_PADDING;
    
        for ($j = 0; $j <= 5; $j++) {
            for ($i = 1; $i <= $n; $i++) {
                $input = $a . $r[$i - 1];
                $encrypted = openssl_encrypt($input, 'AES-256-ECB', $kek, OPENSSL_RAW_DATA | $options);
                $msb = substr($encrypted, 0, 8);
                $lsb = substr($encrypted, 8, 8);
                $t = $n * $j + $i;
                $tBin = pack('J', $t); 
                $a = $msb ^ $tBin;     
                $r[$i - 1] = $lsb;
            }
        }
        return $a . implode('', $r);
    }

    //--Manual AES Key Unwrap (RFC 3394) - DECRYPTION
    function aesKeyUnwrap_Manual($kek, $ciphertext) {
        $options = defined('OPENSSL_NO_PADDING') ? OPENSSL_NO_PADDING : OPENSSL_ZERO_PADDING;
        $blocks = str_split($ciphertext, 8);
        $a = $blocks[0]; 
        $r = array_slice($blocks, 1); 
        $n = count($r);
    
        for ($j = 5; $j >= 0; $j--) {
            for ($i = $n; $i >= 1; $i--) {
                $t = $n * $j + $i;
                $tBin = pack('J', $t);
                $b = $a ^ $tBin;
                $input = $b . $r[$i - 1];
                $decrypted = openssl_decrypt($input, 'AES-256-ECB', $kek, OPENSSL_RAW_DATA | $options);
                $a = substr($decrypted, 0, 8);
                $r[$i - 1] = substr($decrypted, 8, 8);
            }
        }
        if (bin2hex($a) !== 'a6a6a6a6a6a6a6a6') {
            throw new Exception("Key Unwrap Failed: Integrity Check Mismatch");
        }
        return implode('', $r);
    }

    //--Encrypt JWE
    function encryptJWE_Manual($payload, $sharedSecretHex) {
        $header = ['alg' => 'A256KW', 'enc' => 'A128CBC-HS256', 'zip' => 'DEF'];
        $encodedHeader = base64UrlEncode(json_encode($header));
        $kek = hex2bin($sharedSecretHex);
        $cek = openssl_random_pseudo_bytes(32); 
    
        $encryptedCek = aesKeyWrap_Manual($kek, $cek);
        $encodedEncryptedCek = base64UrlEncode($encryptedCek);
    
        $macKey = substr($cek, 0, 16);
        $encKey = substr($cek, 16, 16);
        $iv = openssl_random_pseudo_bytes(16);
        $encodedIv = base64UrlEncode($iv);
    
        $compressedPayload = gzdeflate($payload);
        $ciphertext = openssl_encrypt($compressedPayload, 'AES-128-CBC', $encKey, OPENSSL_RAW_DATA, $iv);
        $encodedCiphertext = base64UrlEncode($ciphertext);
    
        $aad = $encodedHeader;
        $al = pack('J', strlen($aad) * 8); 
        $hmacInput = $aad . $iv . $ciphertext . $al;
        $authTag = hash_hmac('sha256', $hmacInput, $macKey, true);
        $encodedAuthTag = base64UrlEncode(substr($authTag, 0, 16));
    
        return "$encodedHeader.$encodedEncryptedCek.$encodedIv.$encodedCiphertext.$encodedAuthTag";
    }

    //------Decrypt JWE
    function decryptJWE_Manual($token, $sharedSecretHex) {
        $parts = explode('.', $token);
        if (count($parts) !== 5) { throw new Exception("Invalid JWE format"); }
        
        list($encodedHeader, $encodedEncryptedKey, $encodedIv, $encodedCiphertext, $encodedAuthTag) = $parts;
        $header = json_decode(base64UrlDecode($encodedHeader), true);
        $encryptedKey = base64UrlDecode($encodedEncryptedKey);
        $iv = base64UrlDecode($encodedIv);
        $ciphertext = base64UrlDecode($encodedCiphertext);
        $authTag = base64UrlDecode($encodedAuthTag);
        $kek = hex2bin($sharedSecretHex);
    
        try {
            $cek = aesKeyUnwrap_Manual($kek, $encryptedKey);
        } catch (Exception $e) { throw new Exception("Failed to unwrap key: " . $e->getMessage()); }
    
        $macKey = substr($cek, 0, 16);
        $encKey = substr($cek, 16, 16);
    
        $aad = $encodedHeader;
        $al = pack('J', strlen($aad) * 8);
        $hmacInput = $aad . $iv . $ciphertext . $al;
        $calculatedAuthTag = hash_hmac('sha256', $hmacInput, $macKey, true);
        $calculatedAuthTag = substr($calculatedAuthTag, 0, 16);
    
        if (!hash_equals($authTag, $calculatedAuthTag)) { throw new Exception("Signature verification failed"); }
    
        $compressedPayload = openssl_decrypt($ciphertext, 'AES-128-CBC', $encKey, OPENSSL_RAW_DATA, $iv);
        if ($compressedPayload === false) { throw new Exception("Decryption failed"); }
    
        if (isset($header['zip']) && $header['zip'] === 'DEF') {
            $payload = gzinflate($compressedPayload);
        } else {
            $payload = $compressedPayload;
        }
        return $payload;
    }

   // --- EXECUTION START ---

    $finalAuthString = base64_encode($apiUsername . ":" . $loginPassword);
    $rowData = [
        "Authorization"  => "Basic" .$finalAuthString, 
        "txnPassword"    => $txnPassword, 
        "srcAcctNumber"  => "1228201003092",
        "destAcctNumber" => "9833111000032",
        "customerID"     => "13961989",
        "txnAmount"      => "50001.23",
        "benefName"      => "Aktar",
        "userRefNo"      => "paysprint789562"
    ];
    
    $payloadString = json_encode($rowData);

    //---Encrypt Token for echo
    //echo "<strong>Original Payload:</strong> " . $payloadString . "<br><br>";

    try {
        $encryptedToken = encryptJWE_Manual($payloadString, $ENCRYPTION_KEY_HEX);
        //echo "<strong>Generated JWE Token:</strong> <span style='word-break:break-all;'>" . $encryptedToken . "</span><br><br>";
    } catch (Exception $e) {
        die("Encryption Error: " . $e->getMessage());
    }

    //---Decrypt Verification (Self-Test)
    //echo "<h3> Decryption Verification</h3>";
    try {
        $decryptedPayload = decryptJWE_Manual($encryptedToken, $ENCRYPTION_KEY_HEX);
        //echo "<strong>Decrypted Successfully:</strong> " . $decryptedPayload . "<br>";
        
        // Compare
        /*if ($payloadString === $decryptedPayload) {
            echo "<span style='color:green; font-weight:bold;'>SUCCESS: Decrypted data matches Original data.</span><br>";
        } else {
            echo "<span style='color:red; font-weight:bold;'>ERROR: Data mismatch!</span><br>";
        }*/
    } catch (Exception $e) {
        echo "<span style='color:red;'>Decryption Error: " . $e->getMessage() . "</span><br>";
    }



    $current_date = date('d-m-Y'); 
  

    $requestData = [
        "Request" => [
            "body" => [
                "srcAccountDetails" => [
                    "identity"   => "B001",
                    "currency"   => "INR",
                    "branchCode" => "1228"
                ],
                "destAccountDetails" => [
                    "identity" => "B001",
                    "currency" => "INR"
                ],
                "txnCurrency" => "INR",
                "ifscCode"    => "HDFC0000792",
                "narration"   => "sprintneft22023",
                "paymentMode" => "N",
                "valueDate"   => $current_date, 
                "encryptData" => $encryptedToken
            ]
        ]
    ];

    $finalJsonPayload = json_encode($requestData);
    
    print_r($finalJsonPayload);
    $url = "https://uat-apibanking.canarabank.in/uat/apib/payment/neft"; 
    
    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($curl, CURLOPT_POST, TRUE);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $finalJsonPayload);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array(
        'x-client-id: ' . $ACTUAL_CLIENT_ID, 
        'x-client-secret: ' . $ACTUAL_CLIENT_SECRET,
        'x-api-interaction-id: ' . $interaction_id,
        'x-timestamp: ' . gmdate("Y-m-d\TH:i:s\Z"),
        'Content-Type: application/json'
    ));
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
    
    $response = curl_exec($curl);
    
    if ($response === false) {
        echo 'Curl error: ' . curl_error($curl);
    } else {
        echo "<strong>API Response:</strong><br><pre>" . htmlspecialchars($response) . "</pre>";
    }
    curl_close($curl);
?>