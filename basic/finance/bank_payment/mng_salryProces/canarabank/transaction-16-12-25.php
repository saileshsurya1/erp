<?php
    require_once('../../../../config.php');

    $current_date = date('d-m-Y');
    
    $ENCRYPTION_KEY = hex2bin('2457bf1dc01659e2cd0af14dced615376aaab76f40c0e89d641421f807112b84');
    $CIPHER_METHOD  = 'AES-256-CBC';
    
    $apiUsername   = "SYEDAPIAUTH";           
    $loginPassword = "2a88a91a92a64a1";  
    $txnPassword   = "2a88a91a92a64a1a1a3";
    $ACTUAL_CLIENT_ID = "tl8HLgWqkum182kfAG1ePr8MrSGXSlTw";
    $ACTUAL_CLIENT_SECRET = "exDcOAbbxzV9cFC3nbzc1GFcvhWx0rsQ";
    $interaction_id = "adeafda208f7e119663e5cb46f2267c0791e11715f8beaacfa50ba2c04779e57";
    
    //=== Encrypts data using AES-256-CBC ===
    function encryptPayload($data) {
        global $ENCRYPTION_KEY, $CIPHER_METHOD; 
        $key = $ENCRYPTION_KEY;
        
        $ivLength = openssl_cipher_iv_length($CIPHER_METHOD);
        $iv = openssl_random_pseudo_bytes($ivLength);
        
        $encrypted = openssl_encrypt($data, $CIPHER_METHOD, $key, OPENSSL_RAW_DATA, $iv);
        
        return base64_encode($iv . $encrypted);
    }
    
    function decryptToken($encryptedToken) {
        global $ENCRYPTION_KEY, $CIPHER_METHOD;
        $key = $ENCRYPTION_KEY;
        
        $data = base64_decode($encryptedToken);
        $ivLength = openssl_cipher_iv_length($CIPHER_METHOD);
        
        if (strlen($data) < $ivLength) { return null; } 
        
        $iv = substr($data, 0, $ivLength);
        $ciphertext = substr($data, $ivLength);
        
        return openssl_decrypt($ciphertext, $CIPHER_METHOD, $key, OPENSSL_RAW_DATA, $iv);
    }
    
    //-----------Authorization Start-----------
    $encryptedLoginPass = encryptPayload($loginPassword);

    //Combine Username + Colon + Encrypted Password
    $combinedAuth = $apiUsername . ":" . $encryptedLoginPass;
    
    //Convert to Base64 
    $finalAuthString = base64_encode($combinedAuth);
    
    //txnPassword
    $encryptedTxnPass = encryptPayload($txnPassword);
    
    //-----------Authorization End -----------
    
	$rowData = [
		"Authorization"  => $finalAuthString,  
        "txnPassword"    => $encryptedTxnPass,
		"srcAcctNumber"  => "1228201003092",
		"destAcctNumber" => "9833111000032",
		"customerID"     => "13961989",
		"txnAmount"      => "50001.23",
		"benefName"      => "Aktar",
		"userRefNo"      => "paysprint789562"
	];

	$payloadString = json_encode($rowData);
    $encryptedToken = encryptPayload($payloadString); 
    $ddd = decryptToken($encryptedToken); 
    print_r($ddd); exit;

	$value =  [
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
	
	$url = "https://uat-apibanking.canarabank.in/uat/apib/payment/neft"; 

    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($curl, CURLOPT_POST, TRUE);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $finalJsonPayload);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array(
        'x-client-id:' . $ACTUAL_CLIENT_ID, 
        'x-client-secret:' .$ACTUAL_CLIENT_SECRET,
        'x-api-interaction-id:' .$interaction_id,
        'x-timestamp: ' . gmdate("Y-m-d\TH:i:s\Z"),
        'Content-Type: application/json'
    ));
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
    
    $response = curl_exec($curl);
    
    if ($response === false) {
        echo 'Curl error: ' . curl_error($curl);
    } else {
        echo "<hr><strong>Response:</strong><br><pre>" . htmlspecialchars($response) . "</pre>";
    }
    curl_close($curl);


	/*$url = "https://uat-apibanking.canarabank.in/uat/apib/payment/neft"; 

    $curl = curl_init($url);
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
	curl_setopt($curl, CURLOPT_POST, TRUE);
	curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
	curl_setopt($curl, CURLOPT_HTTPHEADER, array(
		'x-client-id:',
		'x-client-secret:',
		'x-api-interaction-id':,
		'x-timestamp:',
		'Content-Type: application/json'
	));
	curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
	curl_setopt($curl, CURLOPT_VERBOSE, true);
	// Execute request
	$response = json_decode(curl_exec($curl));
	if ($response === false) {
		echo 'Curl error: ' . curl_error($curl);
	} else {
		echo "Response: " . $response;
	}
	curl_close($curl);
	echo $json;*/


?>
    
