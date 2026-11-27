<?php

$url = "https://indusapiuat.indusind.bank.in/indusapi-np/uat/batch/beneficiaryrequest/V1";

$clientId = "230454286cce895e369902f5967f48fa";
$clientSecret = "2dccbb88d77d8df2698250f6812e62e7";

$data = [
    "MultiBeneReq" => [
        "Header" => [
            "BatchId" => "BATCH855",
            "BatchCount" => "2",
            "MakerId" => "SMAKER",
            "CheckerId" => "Schecker",
            "CustId" => "30940094"
        ],
        "Body" => [
            "BeneList" => [
                [
                    "ReqMode" => "A",
                    "TranType" => "IMPS,NEFT,RTGS",
                    "BenCode" => "BT752",
                    "BenName" => "Amit Kumar",
                    "BenIFSC" => "SYNB0008538",
                    "BenAcctNo" => "88888455",
                    "IblAcctNo" => "",
                    "BenEmail" => "amita.kumar@indusind.com",
                    "BenMobile" => "639999512"
                ]
            ]
        ]
    ]
];

$jsonData = json_encode($data);

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $jsonData,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "client_id: $clientId",
        "client_secret: $clientSecret"
    ]
]);

$response = curl_exec($ch);

echo "<pre>";
print_r(json_decode($response, true));
echo "</pre>";

curl_close($ch);