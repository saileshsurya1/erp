<?php
    require_once('../../../config.php');
    $iv = "cM5ApI1nitVect0r";
     function encrypt($data, $key, $iv) {
    $plaintext = $data;

    $key = substr($key, 0, 32); 
    $iv = substr($iv, 0, 16);   

    
    $ciphertext = openssl_encrypt(
        $plaintext, 
        'AES-256-CBC', 
        $key, 
        OPENSSL_RAW_DATA, 
        $iv
    );

    $result = base64_encode($ciphertext);

    return $result;
  }

function decrypt($data, $key, $iv) {
  
  $key = substr($key, 0, 32); 
  
  $iv  = substr($iv, 0, 16);  

  $decoded = base64_decode($data);

  $decrypted = openssl_decrypt(
      $decoded,
      'AES-256-CBC',
      $key,
      OPENSSL_RAW_DATA,
      $iv
  );

  return $decrypted;
}


function calculateCheckSum($content) {
  $checkSumVal = "";
  try {
    $hashBytes = hash('sha256', $content, true); // true = raw binary output
    $sb = "";

    for ($i = 0; $i < strlen($hashBytes); $i++) {
      $sb .= substr(strval(dechex((ord($hashBytes[$i]) & 0xff) + 0x100)), 1);
    }

    $checkSumVal = $sb;
  } catch (Exception $e) {
    echo "Exception in calculateCheckSum: " . $e->getMessage();
  }

  return $checkSumVal;
}

    // To trim post value
    function clean($data) {
        return trim(htmlspecialchars($data, ENT_QUOTES, 'UTF-8'));
    }
    
    //INPUT VALUE 
    $secretKey = "FFNDEMi8VJgYWk3zXm9hMsyp0Wh3yedG";
    $custTxnRef = clean($_POST['custTxnRef'] ?? '');
    $beneAccNo = clean($_POST['beneAccNo']);
    $beneID = clean($_POST['beneID']);
    $beneName = clean($_POST['beneName']);
    $beneAddr1 = clean($_POST['beneAddr1']);
    $beneAddr2 = clean($_POST['beneAddr2']);
    $beneAddr3 = $_POST['beneAddr3'];
    $IFSC = clean($_POST['IFSC']);
    $valueDate = $_POST['valueDate'];
    $txnDate = $_POST['txnDate'];
    $tranAmount = isset($_POST['tranAmount']) ? $_POST['tranAmount'] : 0;
    $tranAmount = number_format((float)$tranAmount, 2, '.', '');
    $remitInfo1 = clean($_POST['remitInfo1']);
    $paymentType = $_POST['paymentType'];
    $beneAccType = $_POST['beneAccType'];
    $remarks = $_POST['remarks'];
    $beneMail = $_POST['beneMail'];
    $beneMobile = $_POST['beneMobile'];
    $enrichment1 = $_POST['enrichment1'];
    $enrichment2 = $_POST['enrichment2'];
    $enrichment3 = $_POST['enrichment3'];
    $enrichment4 = $_POST['enrichment4'];
    $enrichment5 = $_POST['enrichment5'];
    $reservedfield1 = $_POST['reservedfield1'];
    $reservedfield2 = $_POST['reservedfield2'];
    $reservedfield3 = $_POST['reservedfield3'];
    $reservedfield4 = $_POST['reservedfield4'];
    $reservedfield5 = $_POST['reservedfield5'];
    $debitAcNo = clean($_POST['debitAcNo']);
    $isSubmbr = $_POST['isSubmbr'];
    $submbr_Rmtr_Name = $_POST['submbr_Rmtr_Name'];
    $submbr_Rmtr_Acctype = $_POST['submbr_Rmtr_Acctype'];
    $submbr_Rmtr_Purpcd = $_POST['submbr_Rmtr_Purpcd'];
    $submbr_Rmtr_Accno = $_POST['submbr_Rmtr_Accno'];
    $submbr_Rmtr_Addfld = $_POST['submbr_Rmtr_Addfld'];
    $invDtlReq = $_POST['invDtlReq'];
    $invAmount = $_POST['invAmount'];
    $invDate = $_POST['invDate'];
    $invDesc = $_POST['invDesc'];
    $invNumber = $_POST['invNumber'];
    $payAmount = $_POST['payAmount'];
    $additionalInvInfo = $_POST['additionalInvInfo'];
    $digiSign = $_POST['digiSign'];
    $digiSign2 = $_POST['digiSign2'];
    $digiSign3 = $_POST['digiSign3'];
    $beneCode = $_POST['beneCode'];
    $lastid= $_POST['lastid'];
    $recordid = $_POST['recordid'];
    $clientCode = 'SURYAINT';
    $ipAddress = '103.224.109.109';
    $port = '4443';

    // DATA USE 
    $value = '{"custTxnRef":"'.$custTxnRef.'","beneAccNo":"'.$beneAccNo.'","beneID":"'.$beneID.'","beneName":"'.$beneName.'","beneAddr1":"'.$beneAddr1.'","beneAddr2":"'.$beneAddr2.'","beneAddr3":"'.$beneAddr3.'","IFSC":"'.$IFSC.'","valueDate":"'.$valueDate.'","txnDate":"'.$txnDate.'","tranAmount":"'.$tranAmount.'","remitInfo1":"'.$remitInfo1.'","paymentType":"'.$paymentType.'","beneAccType":"'.$beneAccType.'","remarks":"'.$remarks.'","beneMail":"'.$beneMail.'","beneMobile":"'.$beneMobile.'","enrichment1":"'.$enrichment1.'","enrichment2":"'.$enrichment2.'","enrichment3":"'.$enrichment3.'","enrichment4":"'.$enrichment4.'","enrichment5":"'.$enrichment5.'","reservedfield1":"'.$reservedfield1.'","reservedfield2":"'.$reservedfield2.'","reservedfield3":"'.$reservedfield3.'","reservedfield4":"'.$reservedfield4.'","reservedfield5":"'.$reservedfield5.'","debitAcNo":"'.$debitAcNo.'","isSubmbr":"'.$isSubmbr.'","submbr_Rmtr_Name":"'.$submbr_Rmtr_Name.'","submbr_Rmtr_Acctype":"'.$submbr_Rmtr_Acctype.'","submbr_Rmtr_Purpcd":"'.$submbr_Rmtr_Purpcd.'","submbr_Rmtr_Accno":"'.$submbr_Rmtr_Accno.'","submbr_Rmtr_Addfld":"'.$submbr_Rmtr_Addfld.'","invDtlReq":"N"}';
    
    
    $refVal = ltrim($value,"{");
    $refVal = rtrim($refVal,"}");
    $encrypted = encrypt($refVal, $secretKey, $iv);// ENCRYPT THE VALUE
    $decrypted = decrypt($encrypted, $secretKey, $iv);
    $checkSum = calculateCheckSum($refVal);//CHECKSUM GENERATE
    
    $data = '{"paymentTxnReq": "'.$encrypted.'","checksum":"'.$checkSum.'"}';
    $date = date('Y-m-d');
    $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '',`last_updated` = '" . $date . "', `customer_refnum` = '" . $custTxnRef . "', `beneLE` = '', `transaction_date` = '" . $valueDate . "' WHERE `id` = '" . $lastid . "' AND `request_num` = '" . $recordid . "'");
    if (!$allpayupqr) {
        echo "MySQL Error: " . mysqli_error($con);
    } else {
        // CURL OPERATION 
        $url = 'https://api.barodadiginext.com:4443/olive/publisher/paymentTxn';
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($curl, CURLOPT_POST, TRUE);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'ClientCode: ' . $clientCode,
            'IP_Address: ' . $ipAddress,
            'port: ' . $port
        ));
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_VERBOSE, true);
        // Execute request
        $response = json_decode(curl_exec($curl));
        if ($response === false) {
            echo 'Curl error: ' . curl_error($curl);
        } else {
            //echo "Response: " . $response;
        }
        curl_close($curl);
        $resp = $response->paymentTxnResp;
        $decrypted1 = decrypt($resp, $secretKey, $iv);
        $json = '{' . $decrypted1 . '}'; 
        echo $json;
    }
    
