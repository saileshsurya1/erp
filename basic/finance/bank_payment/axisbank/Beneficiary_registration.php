<?php
$key = '008F54958FC90AB02D0BE6EA146AF8D5';

function encrypt($data, $key) {
    $key = hex2bin($key);
    $method = 'AES-128-CBC';
    $iv_size = openssl_cipher_iv_length($method);
    $iv = openssl_random_pseudo_bytes($iv_size);
    $data = pad_zero($data);
    $encrypted = openssl_encrypt($data, $method, $key, OPENSSL_RAW_DATA, $iv);
    return base64_encode($iv . $encrypted);
}

function pad_zero($data) {
    $len = 16;
    $padLength = $len - (strlen($data) % $len);
    return $data . str_repeat("\0", $padLength);
}

function decrypt($data, $key) {
    $key = hex2bin($key);
    $method = 'AES-128-CBC';
    $iv_size = openssl_cipher_iv_length($method);
    $data = base64_decode($data);
    $iv = substr($data, 0, $iv_size);
    $encryptedData = substr($data, $iv_size);
    $decryptedData = openssl_decrypt($encryptedData, $method, $key, OPENSSL_RAW_DATA, $iv);
    return rtrim($decryptedData, "\0");
}

$beneficiaryregistration = "SURYAMIPL9130200379751.08748598745985625624ERP879TRADEMARK INDIA REGISTRATION2221220940930430AUBL0002209AU Small Finance Bankorissa";
$checksum = md5($beneficiaryregistration);

$value = json_encode(array(
    "channelId" => "SURYAMIPL",
    "corpCode" => "SURYAM",
    "userId" => "913020037975",
    "beneinsert" => array(array(
        "apiVersion" => "1.0",
        "beneLEI" => "8748598745985625624",
        "beneCode" => "ERP879",
        "beneName" => "TRADEMARK INDIA REGISTRATION",
        "beneAccNum" => "2221220940930430",
        "beneIfscCode" => "AUBL0002209",
        "beneAcType" => "",
        "beneBankName" => "AU Small Finance Bank",
        "beneAddr1" => "",
        "beneAddr2" => "",
        "beneAddr3" => "",
        "beneCity" => "",
        "beneState" => "orissa",
        "benePincode" => "",
        "beneEmailAddr1" => "",
        "beneMobileNo" => ""
    )),
    "checksum" => $checksum
));

$encryptValue = encrypt($value, $key);
$decryptedData = decrypt($encryptValue, $key);
//echo "Decrypted Data: " . $decryptedData . "\n";

// Prepare the JSON data for cURL
$data = json_encode(array(
    "BeneficiaryRegistrationRequest" => array(
        "SubHeader" => array(
            "requestUUID" => "erpsurya1",
            "serviceRequestId" => "OpenAPI",
            "serviceRequestVersion" => "1.0",
            "channelId" => "SURYAMIPL"
        ),
        "BeneficiaryRegistrationRequestBodyEncrypted" => $encryptValue
    )
));
echo $data; // data for cURL

// Initialize cURL session
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://saksham.axisbank.co.in/gateway/api/txb/v1/payee-mgmt/beneficiary-registration',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $data,
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json',
        'X-IBM-Client-Id: 09b22e21ffc55c8164f2f724d037d3b5',
        'X-IBM-Client-Secret: 3baaea241b19725b02453018069a08bc'
    ),
    CURLOPT_SSLCERTTYPE => 'PEM',
    CURLOPT_SSLCERT => 'erpsurya.co.in_key.pem',
    CURLOPT_SSLCERTPASSWD => 'SURYAMKEY',
    //CURLOPT_CAINFO => 'ProdRoot_Cert.crt',
    //CURLOPT_SSLCERTTYPE => 'PEM',
    CURLOPT_SSL_VERIFYPEER => false,
    //CURLOPT_SSL_VERIFYHOST => 2,
    //CURLOPT_SSLVERSION => CURL_SSLVERSION_TLSv1_2,
    CURLOPT_VERBOSE => true
));

// Execute cURL request
$response = curl_exec($curl);

// Check for cURL errors
if ($response === false) {
    echo 'Curl error: ' . curl_error($curl);
} else {
    echo 'Response from API: ' . $response;
}

// Close cURL session
curl_close($curl);
?>
