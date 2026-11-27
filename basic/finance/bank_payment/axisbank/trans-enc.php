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

function pad_zero($data)
{
  $len = 16;
  if (strlen($data) % $len) {
    $padLength = $len - strlen($data) % $len;
    $data .= str_repeat("\0", $padLength);
  }
  return $data;
}

$key = '008F54958FC90AB02D0BE6EA146AF8D5'; // production key

// $value = '{"channelId":"SURYAMIPL","corpCode":"DEMOCORP364","paymentDetails":[{"txnPaymode":"NE","custUniqRef":"NEFTTESTTXNS1","corpAccNum":"917020068438686","valueDate":"2024-03-27","txnAmount":"52.36","beneLEI":"","beneName":"test_name","beneCode":"195133","beneAccNum":"1601909920","beneAcType":"11","beneAddr1":"","beneAddr2":"","beneAddr3":"","beneCity":"","beneState":"","benePincode":"","beneIfscCode":"INDB0000028","beneBankName":"INDUSIND BANK","baseCode":"","chequeNumber":"","chequeDate":"","payableLocation":"","printLocation":"","beneEmailAddr1":"","beneMobileNo":"","productCode":"","txnType":"VEND","invoiceDetails":[{"invoiceAmount":"100.05","invoiceNumber":"SI-000748517","invoiceDate":"2024-03-15","cashDiscount":"0.00","tax":"0.00","netAmount":"0.00","invoiceInfo1":"","invoiceInfo2":"","invoiceInfo3":"","invoiceInfo4":"","invoiceInfo5":""}],"enrichment1":"","enrichment2":"","enrichment3":"","enrichment4":"","enrichment5":"","senderToReceiverInfo":"NEFT TEST TRANSACTION"}],"checksum":"bb020cd86aa670b70783868112f9bb37"}';

//$value = '{"channelId":"SURYAMIPL","corpCode":"DEMOCORP364","paymentDetails":[{"txnPaymode":"NE","custUniqRef":"NEFTTESTTXNS1","corpAccNum":"917020068438686","valueDate":"2024-03-27","txnAmount":"52.36","beneLEI":"","beneName":"test_name","beneCode":"195133","beneAccNum":"1601909920","beneAcType":"11","beneAddr1":"","beneAddr2":"","beneAddr3":"","beneCity":"","beneState":"","benePincode":"","beneIfscCode":"INDB0000028","beneBankName":"INDUSIND BANK","baseCode":"","chequeNumber":"","chequeDate":"","payableLocation":"","printLocation":"","beneEmailAddr1":"","beneMobileNo":"","productCode":"","txnType":"VEND","invoiceDetails":[{"invoiceAmount":"","invoiceNumber":"","invoiceDate":"","cashDiscount":"","tax":"","netAmount":"","invoiceInfo1":"","invoiceInfo2":"","invoiceInfo3":"","invoiceInfo4":"","invoiceInfo5":""}],"enrichment1":"","enrichment2":"","enrichment3":"","enrichment4":"","enrichment5":"","senderToReceiverInfo":""}],"checksum":"31b30d7773f0e5787567754d57aa3a15"}';
//NEFT===========
$value = '{"channelId": "SURYAMIPL","corpCode": "SURYAM","paymentDetails": [{"txnPaymode": "NE","custUniqRef": "NEFTTESTTXNS1","corpAccNum": "920030057733759","valueDate": "2024-05-23","txnAmount": "1.00","beneLEI": "89745632145632145632","beneName": "Surya International Pvt Ltd","beneCode": "ERP4567","beneAccNum": "923030040060898","beneAcType": "11","beneCity": "","beneState": "","benePincode": "","beneIfscCode": "UTIB0001164","beneBankName": "Axis Bank","txnType": "VEND","invoiceDetails": [{"invoiceAmount": "","invoiceNumber": "","invoiceDate": "","cashDiscount": "","tax": "","netAmount": ""}],"senderToReceiverInfo": "NEFT  TRANSACTION"}],"checksum": "216ce1ada0addfd2b602b6f0f4959b39"}';

//RTGS========================
//$value = '{"channelId": "SURYAMIPL","corpCode": "DEMOCORP364","paymentDetails": [{"txnPaymode": "RT","custUniqRef": "RTGSTESTTRANSACTIONdd","corpAccNum": "913020037971325","valueDate": "2024-04-16","txnAmount": "500000000","beneLEI": "","beneName": "Sisirkumar","beneCode": "ERP20595","beneAccNum": "304956321562","beneAcType": "11","beneCity": "MUMBAI","beneState": "MAHARASHTRA","benePincode": "400102","beneIfscCode": "INDB000005986","beneBankName": "INDUSIND BANK","txnType": "VEND","invoiceDetails": [{"invoiceAmount": "4000.25","invoiceNumber": "SI-0007485176","invoiceDate": "2022-10-03","cashDiscount": "0.00","tax": "0.00","netAmount": "0.00"}],"senderToReceiverInfo": "RTGS TEST TRANSACTION"}],"checksum": "514f9c910f03cdc2a992de4d14028721"}';

echo $encryptValue = encrypt($value, $key);


