<?php

// include('function.php');
function SoapCall($headers, $PostParam)
{
    // Make sure to use the correct URL based on your environment (UAT or PROD)
    $url = "https://indusapi.indusind.com/indusapi/prod/domesticpayservice";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // Set to 0 for local testing, 1 for production
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $PostParam);
    $response = curl_exec($ch);
    curl_close($ch);

    if ($response === false) {
        return "cURL Error: " . curl_error($ch);
    }

    $xml = preg_replace("/(<\/?)(\w+):([^>]*>)/", '$1$2$3', $response);
    $xml = simplexml_load_string($xml);
    $json = json_encode($xml);
    return json_decode($json, true);
}

$accountNo = $_POST['account_no'] ?? '650014137098';
$customerId = '33437458';
$userId = 'tejasi';

// XML Payload strictly 
$XMLParam = '
    <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:tem="http://tempuri.org/">
    <soapenv:Header/>
    <soapenv:Body>
        <tem:GetAccBalance>
            <!--Optional:-->
            <tem:strInput><![CDATA[<CustomerBalEnq><CustomerID>' . $customerId . '</CustomerID><UserID>' . $userId . '</UserID><AccountNumber>' . $accountNo . '</AccountNumber></CustomerBalEnq>]]></tem:strInput>
        </tem:GetAccBalance>
    </soapenv:Body>
    </soapenv:Envelope>
    ';

// CORRECTED HEADERS: Changed IBL-Client-Id to X-IBM-Client-Id
$headers = array(
    "X-IBM-Client-Id: 63aeb4f8517f90fb428d251e372afe40",
    "X-IBM-Client-Secret: 64f2e568f16f098b861c3d6a06cb94b6",
    "SoapAction: http://tempuri.org/IDomesticPayService/GetAccBalance",
    "Content-Type: text/xml; charset=utf-8",
);

$res = SoapCall($headers, $XMLParam);

echo "<pre>";
if (isset($res['sBody']['GetAccBalanceResponse']['GetAccBalanceResult'])) {
    $cdataResult = $res['sBody']['GetAccBalanceResponse']['GetAccBalanceResult'];
    
    // $p = xml_parser_create();
    // xml_parse_into_struct($p, $cdataResult, $vals, $index);
    // xml_parser_free($p);

    // Parse the inner XML string returned inside the CDATA block
    $parsedResult = simplexml_load_string($cdataResult);
    
    // Check if the response code is Success ('R000')
    if ((string)$parsedResult->RespCode === 'R000') {
        
        // Extract the actual account balance keys
        $availableBalance = (string)$parsedResult->Accounts->AccDtls->AvailableBalance;
        $clearBalance = (string)$parsedResult->Accounts->AccDtls->ClearBalance;
        $accountName = (string)$parsedResult->Accounts->AccDtls->AccountName;
        
        // echo "Account Name: " . $accountName . "\n";
        // echo "Available Balance: " . $availableBalance . "\n";
        // echo "Clear Balance: " . $clearBalance . "\n\n";
        
        echo "--- Full JSON Response ---\n";
        echo json_encode($parsedResult, JSON_PRETTY_PRINT);
        
    } else {
        echo "API Returned Error: " . (string)$parsedResult->RespDesc . "\n";
        echo json_encode($parsedResult, JSON_PRETTY_PRINT);
    }

} else {
    // Output full response to debug API gateway errors (like 401 Unauthorized)
    print_r($res);
}
echo "</pre>";