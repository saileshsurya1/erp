<?php
require_once('../../../../config.php');
ini_set("log_errors", 1);
ini_set("error_log", __DIR__ . "/error_log.txt");
error_reporting(E_ALL);
$encryptedData = "";
$decryptedData = "";
// $aesKey = "";
$CLIENT_ID      = "230454286cce895e369902f5967f48fa";
$CLIENT_SECRET  = "2dccbb88d77d8df2698250f6812e62e7";


$hexKey = "2192B39425BBD08B6E8E61C5D1F1BC9F428FC569FBC6F78C0BC48FCCDB0F42AE";
$hexIV  = "E1E592E87225847C11D948684F3B070D";

$key = hex2bin($hexKey);
$iv  = hex2bin($hexIV);

// SSL Certificate paths
// $PRIVATE_KEY_PATH = __DIR__ . '/private_key.pem';
// $PUBLIC_CERT_PATH = __DIR__ . '/public_cert.crt';

// =================encrypting individual passwords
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

$multiPayReq = [
    "multiPayReq" => [
        "header" => [
            "batchId" => "BATCH" . rand(1000, 9999),
            "batchCount"       => "3",
            "batchAmount"      => "2004000",
            "makerId"          => "SMAKER",
            "checkerId"        => "Schecker",
            "payMode"          => "",
            "custId"           => "30940094",
            "debitAcctNumber"  => "603014023791"
        ],

        "body" => [
            "payment" => [
                [
                    "tranType"     => "IMPS",
                    "custRefNo"    => "REF" . rand(1000, 9999),
                    "amount"       => 2000,
                    "debitAcctNo"  => "603014023791",
                    "valueDate"    => "",
                    "benCode"      => "BENECODE4036",
                    "benName"      => "Abhilash Das",
                    "benIFSC"      => "PUNB0024920",
                    "benAcctNo"    => "0249010307895",
                    "benEmail"     => "abhi.kumar@gmail.com",
                    "benMobile"    => "8520963215",
                    "reserve1"     => "",
                    "reserve2"     => "",
                    "reserve3"     => ""
                ],
                [
                    "tranType"     => "RTGS",
                    "custRefNo"    => "REF" . rand(1000, 9999),
                    "amount"       => 2000000,
                    "debitAcctNo"  => "603014023791",
                    "valueDate"    => "",
                    "benCode"      => "BENECODE8798",
                    "benName"      => "Puja Das",
                    "benIFSC"      => "BKID0005440",
                    "benAcctNo"    => "10760110072596",
                    "benEmail"     => "pujad.kumar1@gmail.com",
                    "benMobile"    => "5821596543",
                    "reserve1"     => "",
                    "reserve2"     => "",
                    "reserve3"     => ""
                ],
                [
                    "tranType"     => "NEFT",
                    "custRefNo"    => "REF" . rand(1000, 9999),
                    "amount"       => 2000,
                    "debitAcctNo"  => "603014023791",
                    "valueDate"    => "",
                    "benCode"      => "BENECODE3187",
                    "benName"      => "Satyajit Nayak",
                    "benIFSC"      => "BKID0005440",
                    "benAcctNo"    => "10890110072569",
                    "benEmail"     => "satya.kumar@gmail.com",
                    "benMobile"    => "9985966325",
                    "reserve1"     => "",
                    "reserve2"     => "",
                    "reserve3"     => ""
                ]
            ]
        ]
    ]
];

// ================= Convert to JSON 
$innerDataJson = json_encode($multiPayReq);

echo "<h2>Plain JSON Sent</h2>";
echo "<pre>";
echo json_encode(
    json_decode($innerDataJson,true),
    JSON_PRETTY_PRINT
);
echo "</pre>";

$encryptedData = encryptPayload($innerDataJson, $key, $iv);

echo "<h1>ENCRYPTED DATA</h1>";
echo $encryptedData;
echo "<br><br>";


$decencResult = decryptPayload($encryptedData, $key, $iv);

echo "<h1>DECRYPTED DATA</h1>";
echo $decencResult;

echo "<br><br>";

$requestHash = base64_encode(
    hash_hmac(
        'sha256',
        $innerDataJson,
        $hexKey,
        true
    )
);

// Final Payload as per Bank Documentation
$finalPayload = json_encode([
    "requestMsg"  => $encryptedData,
    "requestHash" => $requestHash
]);



$headers = [
    "Content-type: application/json",
    "IBL-Client-Id: $CLIENT_ID",
    "IBL-Client-Secret: $CLIENT_SECRET"
];


echo "<h2>FINAL PAYLOAD</h2>";
echo "<pre>";
print_r(json_decode($finalPayload, true));
echo "</pre>";
// ================= EXECUTE API CALL ================= 
//echo "=== CALLING BANK API ===\n";

//$ch = curl_init("https://api.canarauat.bank.in/uat/apib/payment/single-payment");
$ch = curl_init("https://indusapiuat.indusind.bank.in/indusapi-np/uat/batch/transactionposting/V1");

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $finalPayload,
    CURLOPT_HTTPHEADER => $headers,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);


echo "\n=== RESPONSE ===\n";
echo "HTTP Status: $httpCode\n\n";

if ($response === false) {
    die("CURL Error: $curlError\n");
}

echo "Raw Response:\n$response\n\n";
$resArray = json_decode($response, true);


if (isset($resArray['responseMsg'])) {

    $decrypted = decryptPayload(
        $resArray['responseMsg'],
        $key,
        $iv
    );

    // Verify Response Hash
    $localResponseHash = base64_encode(
        hash_hmac(
            'sha256',
            $decrypted,
            $hexKey,
            true
        )
    );

    echo "<h2>Response Hash Verification</h2>";

    if (
        isset($resArray['responseHash']) &&
        $localResponseHash === $resArray['responseHash']
    ) {
        echo "Hash Matched <br><br>";
    } else {
        echo "Hash Mismatch <br><br>";
    }

    echo "<h2>Decrypted Response</h2>";
    echo "<pre>";
    print_r(json_decode($decrypted, true));
    echo "</pre>";

} else {

    echo "Unexpected response";
    print_r($resArray);
}
?>