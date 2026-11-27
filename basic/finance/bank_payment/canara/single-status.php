<?php

$url = "https://api.canarauat.bank.in/apib/single-status"; // 🔹 replace with actual API URL

// Request payload
$data = [
    "Request" => [
        "body" => [
            "encryptData" => [
                "Authorization" => "Basic U1lFREFQSUFVVEg6MmE4OGE5MWE5MmE2NGEx",
                "customerID"    => "13961989",
                "key"           => "",
                "userRefNo"     => "",
                "TrnType"       => "IMPS",
                "UTR"           => "516312881822"
            ]
        ]
    ]
];

// Initialize cURL
$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);

// Execute request
$response = curl_exec($ch);

// Error handling
if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
} else {
    echo "Response:\n";
    echo $response;
}

// Close cURL
curl_close($ch);
