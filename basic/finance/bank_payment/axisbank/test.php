<?php

    $post_data = '{"BeneficiaryRegistrationRequest":{"SubHeader":{"requestUUID":"erpsurya1","serviceRequestId":"OpenAPI","serviceRequestVersion":"1.0","channelId":"SURYAMIPL"},"BeneficiaryRegistrationRequestBodyEncrypted":"neSE8yt9YmeaqbBjF\/tYK+WQCje9Mrn1C+epVg+kxlsV\/Qn49lRtlg+iaZ\/RorpOFk8Fh7COl1NNB2+f35V3reSbXrKKawJEIwbqhl2LfLE3oxIGO6Yt57NXWA92Sp+nt0RXDFWEPz6HasAApiG61MO\/w7Si62Wd0YncTMOJCEFXoGI4Klv\/s3eH4OUyD614NVMjZDKy9Wz\/cVxoZ2G9zuZwOzOppq7RmTH8HifXUN8G9c7SRw5EkrLfAJag2lKeCBGT21+XgR5xZHdERlZHRoLJQMXc6RGZxk04tkeuQpUJo\/tWFI5XMVtPeCPXG8Xd8geIRADEzipnp4L9qEzaJM9zQxMdlnJRUtXkVAdE81xvtoK8SDJSojqTYa9f6OBJ\/5YMD4jcgOkZhwGss63ObyV2ESIWtQkDaa20XQgwu1BzUsMAqP161YG9jU8qMqbUoLrGNJCxs3LyLAURpn4rAtigAI57Y9Zm3RplsmnN97RJ9qMjneCzyi6wc2ASO40tpQiVvX8X8hVVJEwfFfAfz\/56K4eQRjwh+sOX13pPKkloirlAElnQOkMjXsimsRzUxgsu4vsOgH9br8wHq3XbKSwl5zL+wz9PTUc+7MSnFOg8D4nrhwdM746hoGSWJcKt"}}';

    $url = 'https://saksham.axisbank.co.in/gateway/api/txb/v1/payee-mgmt/beneficiary-registration';
    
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

