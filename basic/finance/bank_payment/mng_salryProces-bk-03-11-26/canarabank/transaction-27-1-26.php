<?php
    require_once('../../../../config.php');

    $API_USERNAME     = "suryam.it";
    $LOGIN_PASSWORD   = "HelloW#2025@";
    $CLIENT_ID        = "tl8HLgWqkum182kfAG1ePr8MrSGXSlTw"; // x-client-id
    $CLIENT_SECRET    = "exDcOAbbxzV9cFC3nbzc1GFcvhWx0rsQ"; // x-Client-Secret

    $RAW_KEY_HEX      = 'adeafda208f7e119663e5cb46f2267c0791e11715f8beaacfa50ba2c04779e57';
    $ENCRYPTION_KEY   = substr(hex2bin($RAW_KEY_HEX), 0, 16); 
    $CIPHER_METHOD    = 'AES-128-CBC'; 

    //========== Encrypts data using AES-128-CBC
    function encryptPayload($data) {
        global $ENCRYPTION_KEY, $CIPHER_METHOD; 
        
        $ivLength = openssl_cipher_iv_length($CIPHER_METHOD);
        $iv = openssl_random_pseudo_bytes($ivLength);
        
        // Encrypt raw data
        $encrypted = openssl_encrypt($data, $CIPHER_METHOD, $ENCRYPTION_KEY, OPENSSL_RAW_DATA, $iv);
        
        // Return: Base64( IV + EncryptedData )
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

    $encryptedTxnPass = encryptPayload($LOGIN_PASSWORD);

    //======== Combine and Base64 Encode ========
    $combinedAuth = $API_USERNAME . ":" . $encryptedTxnPass;
    $finalAuthToken = base64_encode($combinedAuth);
    $authHeaderValue = "Basic " . $finalAuthToken;
    print_r($authHeaderValue); echo "<br>";

    $KEY_FIELD_VALUE = base64_encode($ENCRYPTION_KEY);
    echo $KEY_FIELD_VALUE;
    //exit;
    
    //========= Check Username pasword decode  Start ========
    /* $decodedString = base64_decode($finalAuthToken);
    echo "1. Decoded String: " . $decodedString . "<br>";

    //---Separate Username and Encrypted Password using the colon delimiter
    $parts = explode(':', $decodedString);
    if(count($parts) < 2) {
        echo "Error: Token format is invalid (No colon found)";
        exit;
    }
    $extractedUsername = $parts[0];
    $extractedEncryptedPass = $parts[1];
    echo "Extracted Username: " . $extractedUsername . "<br>";

    //---Decrypt JUST the password part
    $originalPassword = decryptToken($extractedEncryptedPass);

    echo "Decrypted Password: " . $originalPassword; */
    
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

    $jsonInnerData = json_encode($rowData, JSON_UNESCAPED_SLASHES);

    //print_r($jsonInnerData); exit;

    $encryptedString = encryptPayload($jsonInnerData);
    print_r($encryptedString); exit;
    
    $rr = decryptToken($encryptedString);
    
    print_r($rr); exit;

    $finalRequestStructure = [
        "Request" => [
            "body" => [
                "encryptData" => $encryptedString 
            ]
        ]
    ];

    $finalJsonToSend = json_encode($finalRequestStructure, JSON_UNESCAPED_SLASHES);
    print_r($finalJsonToSend); exit;

// Construct Payload
$data = [
    "Request" => [
        "body" => [
            "encryptData" => [
                "Authorization"  => "Basic " . $authString,
                "key"            => "anykeyasyouwish",      // Session/Hybrid key
                "customerID"     => "57510379",
                "srcAcctNumber"  => " 0402256027830",       // Leading space preserved from sample
                "txnPassword"    => "2a88a91a92a64a1a1a3",
                "branchCode"     => "402",
                "destAcctNumber" => "9833111000032",
                "ifscCode"       => "ICIC0000598",
                "txnAmount"      => "1.50",
                "benefName"      => "Beneficiary",
                "userRefNo"      => "TXN" . time(),         // Unique Reference
                "narration"      => "Remittance to Mr X",
                "valueDate"      => date('d-m-Y'),          // Format: 17-05-2024
                "TrnType"        => "NEFT"
            ]
        ]
    ]
];


$jsonPayload = json_encode($data, JSON_UNESCAPED_SLASHES);
print_r($jsonPayload);exit;

