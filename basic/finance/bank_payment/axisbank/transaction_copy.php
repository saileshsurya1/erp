<?php

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://saksham.axisbank.co.in/gateway/api/txb/v1/payments/transfer-payment',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
    "TransferPaymentRequest": {
        "SubHeader": {
            "requestUUID": "erpsurya1",
            "serviceRequestId": "OpenAPI",
            "serviceRequestVersion": "1.0",
            "channelId": "SURYAMIPL"
        },
        "TransferPaymentRequestBodyEncrypted":"AGtE4Cc3wkWHB5lwh4jV/gBBESF242ZWJ/57iKsmX9ZeVUu2G4zrTRwMDRUWuauqlRzkgVBeiH2jkDtdBeUTGfbhg44bzkjouWuWRo0CmU3XfAS4OF/y2mFfSz3ViysdnZrJZfFBREVdWqtbYt2L1rOIHAhzw3xnFm2gGmw5X002AT4wzzahcC9fQbkQApv/NclIOxzq6hEoQwC6/80jixLb59vj+MdsEou0UYAK+Re398xxmpwdNTOn9bCLuVKuLEqsF9C7UHsGZZwoQFyhciqU3QRxsqbZ/i3e4ir22Odho1cASJag6KjCt+wMOOlVIEeOkPdGAj3wqNsKDbOJZgOCXDeK9wwSiWcz/tAGHtckUlovTLmXDIVWIo9BzJuu3P9HRCzBssade39hxwA6gO7WFGzgumrvig3UQgvr1bP+q2kE2X4H3zYC0d3SxS5bZXmGXgl7QkjkGhrCXo3uY2Yx4Tw7QVGU+xvZPJE7jkT1Hv6pqDMd1J4Vt4tdXlGfxqXdv7gSgFep9uvjAfuUcBpsYulZwzJMFo3f6o2X+/R2bj+1ifBZwasEmKMBKaosTnfR7/xMlyiDdbOCNk7SpqoiRp+ZC684k3yS/ZV/2SJCbC0ajGiZvbb+ye2nb907KOW5rjJtcl+3Y+dXpMEDuc8T6ARvwzDFehwrL0c4LfNuP2BQ/HwFtqKOP5roQMld42F+RpPvgxMkdNX12fCQRfGZbARbQyZ3n3LukdxsXWpZOAbvzIXDHfdzxDRmixw/gYNCyJ2NIp3F2rW++Mgj5xJNNn0vkuowh2uXknj+/BzV2gAMcejOt7WnWwEwKyMy+PW7ibddCP4Hbg2qoZ1WAm3VfjHreTdEK2dOGhY9mgwuB+pdMfW9W9u8CtRZknZ3rZZVBrRW7l3Ihalthb2rH4Q/bCrHjF+Ogzvs96iEk1qAENB8BgWRyzHcSdTJWXCz"  
    }
}
',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'X-IBM-Client-Id: ed877bdf6e3800361352b08c6b278fce',
    'X-IBM-Client-Secret: 7a7b81e8c7953d7227870bd1a96d9739'
  ),
));

$response = curl_exec($curl);

// Check for cURL errors
if(curl_error($curl)) {
    echo 'Curl error: ' . curl_error($curl);
} else {
    echo $response;
}

curl_close($curl);
