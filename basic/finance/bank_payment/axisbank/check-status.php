    <?php
        function encrypt($data, $key)
        {
          $key = hex2bin($key);
          $method = 'AES-128-CBC';
          $iv_size = openssl_cipher_iv_length($method);
          $iv = openssl_random_pseudo_bytes($iv_size);
          $blocksize = 16;
          $pad = $blocksize - (strlen($data) % $blocksize);
          $data = $data . str_repeat(chr($pad), $pad);
          return base64_encode($iv . openssl_encrypt(pad_zero($data), $method, $key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv));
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
        function pad_zero($data)
        {
          $len = 16;
          if (strlen($data) % $len) {
            $padLength = $len - strlen($data) % $len;
            $data .= str_repeat("\0", $padLength);
          }
          return $data;
        }
        $key = '008F54958FC90AB02D0BE6EA146AF8D5'; 
        $channelId = "SURYAMIPL";
        $corpCode = "SURYAM";
        $customer_refnum = 'NEFTTESTTXNS8392';
        $checkstatus = $channelId.$corpCode.$customer_refnum;
        $checksum = md5($checkstatus);
        $value = '{"channelId": "'.$channelId.'","corpCode": "'.$corpCode.'","crn": "'.$customer_refnum.'","checksum": "'.$checksum.'"}';
        $encryptValue = encrypt($value, $key);
        $decryptedData = decrypt($encryptValue, $key);
        $data = json_encode(array(
                  "GetStatusRequest" => array(
                      "SubHeader" => array(
                          "requestUUID" => "erpsurya1",
                          "serviceRequestId" => "OpenAPI",
                          "serviceRequestVersion" => "1.0",
                          "channelId" => "SURYAMIPL"
                      ),
                      "GetStatusRequestBodyEncrypted" => $encryptValue
                  )
                ));
        // Initialize cURL session
        $url = 'https://saksham.axisbank.co.in/gateway/api/txb/v1/acct-recon/get-status';
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl,CURLOPT_SSLCERTTYPE,"PEM");
        curl_setopt($curl, CURLOPT_SSLCERT, "erpsurya.co.in_key.pem");  
        curl_setopt($curl, CURLOPT_SSLCERTPASSWD, 'SURYAMKEY'); 
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
          'Content-Type: application/json',
          'X-IBM-Client-Id: 09b22e21ffc55c8164f2f724d037d3b5',
          'X-IBM-Client-Secret: 3baaea241b19725b02453018069a08bc'
        ));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($curl, CURLOPT_POST, TRUE);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curl, CURLOPT_VERBOSE, true);
      
        // Execute cURL request
        $response = curl_exec($curl);
    
        if ($response === false) {
            echo 'Curl error: ' . curl_error($curl);
        } else {
          print_r($response);
            
        }
        // Close cURL session
        curl_close($curl);
?>
