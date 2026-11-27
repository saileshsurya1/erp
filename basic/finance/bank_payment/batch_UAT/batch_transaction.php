<?php

require 'vendor/autoload.php';

use Jose\Component\Core\AlgorithmManager;
use Jose\Component\Core\JWKFactory;
use Jose\Component\Encryption\Algorithm\ContentEncryption\A256GCM;
use Jose\Component\Encryption\Algorithm\KeyEncryption\A256KW;
use Jose\Component\Encryption\Algorithm\KeyEncryption\RSAOAEP256;
use Jose\Component\Encryption\Compression\CompressionMethodManager;
use Jose\Component\Encryption\Compression\Deflate;
use Jose\Component\Encryption\JWEBuilder;
use Jose\Component\Encryption\Serializer\CompactSerializer;

/*
|--------------------------------------------------------------------------
| Build Transaction Payload
|--------------------------------------------------------------------------
*/

$payload = [
    "Customerid" => "30940094",
    "TransactionType" => "IMPS",
    "CustomerRefNumber" => "TXN" . time(),

    // Add remaining fields exactly as defined
    // in IndusInd Technical API document
];

$jsonData = json_encode($payload);

/*
|--------------------------------------------------------------------------
| Generate AES Key
|--------------------------------------------------------------------------
*/

$aesKey = bin2hex(openssl_random_pseudo_bytes(32));

/*
|--------------------------------------------------------------------------
| Encrypt Payload
|--------------------------------------------------------------------------
*/

$keyEncryptionAlgorithmManager = new AlgorithmManager([
    new A256KW(),
]);

$contentEncryptionAlgorithmManager = new AlgorithmManager([
    new A256GCM(),
]);

$compressionMethodManager = new CompressionMethodManager([
    new Deflate(),
]);

$jweBuilder = new JWEBuilder(
    $keyEncryptionAlgorithmManager,
    $contentEncryptionAlgorithmManager,
    $compressionMethodManager
);

$symmetricKey = JWKFactory::createFromSecret($aesKey);

$jwe = $jweBuilder
    ->create()
    ->withPayload($jsonData)
    ->withSharedProtectedHeader([
        'alg' => 'A256KW',
        'enc' => 'A256GCM',
        'zip' => 'DEF'
    ])
    ->addRecipient($symmetricKey)
    ->build();

$serializer = new CompactSerializer();
$encData = $serializer->serialize($jwe, 0);

/*
|--------------------------------------------------------------------------
| Encrypt AES Key Using Bank Public Key
|--------------------------------------------------------------------------
*/

$rsaAlgManager = new AlgorithmManager([
    new RSAOAEP256(),
]);

$jweBuilder = new JWEBuilder(
    $rsaAlgManager,
    $contentEncryptionAlgorithmManager,
    $compressionMethodManager
);

$bankKey = JWKFactory::createFromKeyFile(
    './indusind-publickey.txt',
    '',
    ['use' => 'enc']
);

$jwe = $jweBuilder
    ->create()
    ->withPayload($aesKey)
    ->withSharedProtectedHeader([
        'alg' => 'RSA-OAEP-256',
        'enc' => 'A256GCM',
        'zip' => 'DEF'
    ])
    ->addRecipient($bankKey)
    ->build();

$encKey = $serializer->serialize($jwe, 0);

/*
|--------------------------------------------------------------------------
| Final Request
|--------------------------------------------------------------------------
*/

$requestBody = json_encode([
    'data' => $encData,
    'key'  => $encKey,
    'bit'  => 0
]);

/*
|--------------------------------------------------------------------------
| API Call
|--------------------------------------------------------------------------
*/

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://indusapiuat.indusind.bank.in/indusapi-np/uat/batch/transactionposting/V1',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $requestBody,
    CURLOPT_HTTPHEADER => [
        'IBL-Client-Id: 230454286cce895e369902f5967f48fa',
        'IBL-Client-Secret: 2dccbb88d77d8df2698250f6812e62e7',
        'Content-Type: application/json'
    ]
]);

$response = curl_exec($curl);
$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

if (curl_errno($curl)) {
    echo curl_error($curl);
}

curl_close($curl);

echo "HTTP Code: " . $httpCode . PHP_EOL;
echo $response;