<?php

    $post_data = '{
        "GetAccountBalanceRequest": {
            "SubHeader": {
                "requestUUID": "erpsurya1",
                "serviceRequestId": "OpenAPI",
                "serviceRequestVersion": "1.0",
                "channelId": "SURYAMIPL"
            },
            "GetAccountBalanceRequestBodyEncrypted":"Su2d7XFBQH5nuUsFDKgwTcnN+kyF98Ght3ZQjA1bok51KoW8Fst76cGaLKCpheiKJ2RI3wqMAM4unorOmJX+stzGEwjLcukGqIfSjzpP+gv5WtNm41xcoOtRyzx/QeM00Ld7x/rFR3if1ZFmwbMOeS+Xf/i7AMHCJ9zNHiDuLX79F9ukE3gqSQJlKsPEdx0i"
        }
    }';

    $url = 'https://saksham.axisbank.co.in/gateway/api/txb/v1/acct-recon/get-balance';
    
    $curl = curl_init();
    
    curl_setopt($curl, CURLOPT_URL, $url);
    
    curl_setopt($curl,CURLOPT_SSLCERTTYPE,"PEM");
    curl_setopt($curl, CURLOPT_SSLCERT, "erpsurya.co.in_key.pem");  
    curl_setopt($curl, CURLOPT_SSLCERTPASSWD, 'SURYAMKEY'); 
    
    curl_setopt($curl, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'X-IBM-Client-Id: ed877bdf6e3800361352b08c6b278fce',
        'X-IBM-Client-Secret: 7a7b81e8c7953d7227870bd1a96d9739'
      ));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($curl, CURLOPT_POST, TRUE);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $post_data);
    curl_setopt($curl, CURLOPT_VERBOSE, true);
    
    $response = curl_exec($curl);

    print_r($response);
   

curl_close($curl);

