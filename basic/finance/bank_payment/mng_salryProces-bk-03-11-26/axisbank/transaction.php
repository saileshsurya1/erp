<?php 
    require_once('../../../../config.php');
    
    function encrypt($data, $key){
        $key = hex2bin($key);
        $method = 'AES-128-CBC';
        $iv_size = openssl_cipher_iv_length($method);
        $iv = openssl_random_pseudo_bytes($iv_size);
        $blocksize = 16;
        $pad = $blocksize - (strlen($data) % $blocksize);
        $data = $data . str_repeat(chr($pad), $pad);
        return base64_encode($iv . openssl_encrypt(pad_zero($data), $method, $key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv));
    }
    
    function pad_zero($data){
        $len = 16;
        if (strlen($data) % $len) {
            $padLength = $len - strlen($data) % $len;
            $data .= str_repeat("\0", $padLength);
        }
        return $data;
    }
    
    function generateRandomString($length = 20) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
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
    
    //$key = '008F54958FC90AB02D0BE6EA146AF8D5'; // production key
    $key = '008F54958FC90AB02D0BE6EA146AF8D5'; 
    
    if (!isset($_POST['pay_details'])) {
        echo json_encode(['status' => 'error', 'message' => 'Missing pay_details data']);
        exit;
    }
    
    $data = json_decode($_POST['pay_details'], true);
    if (!$data) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid JSON payload']);
        exit;
    }
    
    // Extract top-level fields
    $channelId       = $data['channelId'] ?? '';
    $corpCode        = $data['corpCode'] ?? '';
    $orgId           = $data['orgId'] ?? '';
    $corp_banknameId = $data['corp_banknameId'] ?? '';
    $corp_bankNm     = $data['corp_bankNm'] ?? '';
    $corpAccNum      = $data['corpAccNum'] ?? '';
    $transfer_type   = $data['transfer_type'] ?? '';
    $transactiondate = $data['transactiondate'] ?? '';
    $beneAcType      = $data['beneAcType'] ?? '';
    $beneCity        = $data['beneCity'] ?? '';
    $beneState       = $data['beneState'] ?? '';
    $benePincode     = $data['benePincode'] ?? '';
    $txnType         = $data['txnType'] ?? '';
    $valuedate       = date('Y-m-d');
    $date            = date('Y-m-d');
    //- Details array
    $details = $data['details'] ?? [];
    $all_results = [];
    $i= 1;
    if (!empty($details)) {
        foreach ($details as $txn) {
            $beneName     = $txn['tobeneficiary'];
            $txnAmount    = $txn['request_amount'];
            $beneAccNum   = $txn['to_account'];
            $beneBankName = $txn['to_bank_name'];
            $beneIfscCode = $txn['to_ifsc'];
            $custUniqRef  = $txn['custUniqRef'];
            $txnPaymode   = $txn['txnPaymode'];
            $beneLEI      = $txn['beneLEI'];
            $beneCode     = $txn['benecode'];
            $lastinsertid = $txn['insert_id'];
            $recordid     = $txn['recordid'];
            if($txnPaymode == 'NE'){
                $senderToReceiverInfo = 'NEFT  TRANSACTION';
            }elseif($txnPaymode == 'RT'){
                $senderToReceiverInfo = 'RTGS TEST TRANSACTION';
            }
            //------------------------------------------------------
            $checksum = 'redynesc587443243'. $i;
            $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '".$checksum."',`last_updated` = '".$date."', `customer_refnum` = '".$custUniqRef."', `beneLE` = '".$beneLEI."', `transaction_date` = '".$transactiondate."' WHERE `id` = '".$lastinsertid."' AND `request_num` = '".$recordid."'");
            if ($allpayupqr) {
                $all_results[] = [
                    'status' => 'success',
                    'recordid' => $recordid,
                    'custUniqRef' => $custUniqRef,
                    'message' => "Updated Successfully"
                ];
            } else {
                $all_results[] = [
                    'status' => 'error',
                    'recordid' => $recordid,
                    'custUniqRef' => $custUniqRef,
                    'message' => mysqli_error($con)
                ];
            }
            //---------------------------------------------
            
            /*$transactionpayment = $channelId.$corpCode.$txnPaymode.$custUniqRef.$corpAccNum.$valuedate.$txnAmount.$beneLEI.$beneName.$beneCode.$beneAccNum.$beneAcType.$beneCity.$beneState.$benePincode.$beneIfscCode.$beneBankName.$txnType.$senderToReceiverInfo;
            $checksum = md5($transactionpayment);
            
            $value = '{"channelId": "'.$channelId.'","corpCode": "'.$corpCode.'","paymentDetails": [{"txnPaymode": "'.$txnPaymode.'","custUniqRef": "'.$custUniqRef.'","corpAccNum": "'.$corpAccNum.'","valueDate": "'.$valuedate.'","txnAmount": "'.$txnAmount.'","beneLEI": "'.$beneLEI.'","beneName": "'.$beneName.'","beneCode": "'.$beneCode.'","beneAccNum": "'.$beneAccNum.'","beneAcType": "'.$beneAcType.'","beneCity": "'.$beneCity.'","beneState": "'.$beneState.'","benePincode": "'.$benePincode.'","beneIfscCode": "'.$beneIfscCode.'","beneBankName": "'.$beneBankName.'","txnType": "'.$txnType.'","invoiceDetails": [{"invoiceAmount": "","invoiceNumber": "","invoiceDate": "","cashDiscount": "","tax": "","netAmount": ""}],"senderToReceiverInfo": "'.$senderToReceiverInfo.'"}],"checksum": "'.$checksum.'"}';
            
            $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '".$checksum."',`last_updated` = '".$date."', `customer_refnum` = '".$custUniqRef."', `beneLE` = '".$beneLEI."', `transaction_date` = '".$transactiondate."' WHERE `id` = '".$lastinsertid."' AND `request_num` = '".$recordid."'");
            
            if (!$allpayupqr) {
                echo "MySQL Error: " . mysqli_error($con);
            } else {
                $encryptValue = encrypt($value, $key);
                $decryptedData = decrypt($encryptValue, $key);
                $data = json_encode(array(
                  "TransferPaymentRequest" => array(
                      "SubHeader" => array(
                          "requestUUID" => "erpsurya1",
                          "serviceRequestId" => "OpenAPI",
                          "serviceRequestVersion" => "1.0",
                          "channelId" => "SURYAMIPL"
                      ),
                      "TransferPaymentRequestBodyEncrypted" => $encryptValue
                  )
                ));
            
                // Initialize cURL session
                //$url = 'https://saksham.axisbank.co.in/gateway/api/txb/v1/payments/transfer-payment';
                $url = 'https://saksham.axis.bank.in/gateway/api/txb/v1/payments/transfer-payment';
                $curl = curl_init();
                curl_setopt($curl, CURLOPT_URL, $url);
                curl_setopt($curl,CURLOPT_SSLCERTTYPE,"PEM");
                curl_setopt($curl, CURLOPT_SSLCERT, "erpsurya.co.in_key.pem");  
                curl_setopt($curl, CURLOPT_SSLCERTPASSWD, 'SURYAMKEY'); 
              
                //   curl_setopt($curl, CURLOPT_HTTPHEADER, array(
                //       'Content-Type: application/json',
                //       'X-IBM-Client-Id: ed877bdf6e3800361352b08c6b278fce',
                //       'X-IBM-Client-Secret: 7a7b81e8c7953d7227870bd1a96d9739'
                //     ));
                curl_setopt($curl, CURLOPT_HTTPHEADER, array(
                  'Content-Type: application/json',
                  'X-IBM-Client-Id: 0ed1aca960ff350c1daa1b6f87a0dd7c',
                  'X-IBM-Client-Secret: 23ba23daaab3813f403a1afa995f19d7'
                ));
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
                curl_setopt($curl, CURLOPT_POST, TRUE);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
                curl_setopt($curl, CURLOPT_VERBOSE, true);
              
                // Execute cURL request
                $response = curl_exec($curl);
                
                if ($response === false) {
                    $all_results[] = [
                        'status' => 'error',
                        'recordid' => $recordid,
                        'custUniqRef' => $custUniqRef,
                        'message' => $error
                    ];
                } else {
                    $all_results[] = [
                        'status' => 'success',
                        'recordid' => $recordid,
                        'custUniqRef' => $custUniqRef,
                        'response' => $response
                    ];
                }
                // Close cURL session
                curl_close($curl);
            }*/

        }
    }
    // Send all responses together
    echo json_encode([
        'status' => 'completed',
        'results' => $all_results
    ]);
    exit;
?>