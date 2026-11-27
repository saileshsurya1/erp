<?php

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://sakshamuat.axisbank.co.in/gateway/api/txb/v1/payments/transfer-payment',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{"TransferPaymentRequest": {
 "SubHeader": {
 "requestUUID": "erpsurya1",
 "serviceRequestId": "OpenAPI",
 "serviceRequestVersion": "1.0",
 "channelId": "SURYAMIPL"
 },"TransferPaymentRequestBody": {
 "channelId": "SURYAMIPL",
 "corpCode": "DEMOCORP364",
 "paymentDetails": [
 {"txnPaymode": "NE",
 "custUniqRef": "NEFTTESTTXNS1",
 "corpAccNum": "917020068438686",
 "valueDate": "2024-01-11",
 "txnAmount": "8754125852",
 "beneLEI": "testbenewi",
 "beneName": "test benename",
 "beneCode": "195133",
 "beneAccNum": "1601909920",
 "beneAcType": "11",
 "beneAddr1": "",
 "beneAddr2": "",
 "beneAddr3": "",
 "beneCity": "MUMBAI",
 "beneState": "MAHARASHTRA",
 "benePincode": "400025",
 "beneIfscCode": "INDB0000028",
 "beneBankName": "INDUSIND BANK",
 "baseCode": "",
 "chequeNumber": "",
 "chequeDate": "",
 "payableLocation": "",
 "printLocation": "",
 "beneEmailAddr1": "INDUSIND BANK",
 "beneMobileNo": "02243253689I",
 "productCode": "",
 "txnType": "VEND",
 "invoiceDetails": [
 {"invoiceAmount": "200001",
 "invoiceNumber": "SI-000748517",
 "invoiceDate": "2022-10-03",
 "cashDiscount": "0.00",
 "tax": "0.00",
 "netAmount": "0.00",
 "invoiceInfo1": "",
 "invoiceInfo2": "",
 "invoiceInfo3": "",
 "invoiceInfo4": "",
 "invoiceInfo5": ""
 }],
 "enrichment1": "",
 "enrichment2": "",
 "enrichment3": "",
 "enrichment4": "",
 "enrichment5": "",
 "senderToReceiverInfo": "NEFT TEST TRANSACTION"
 }],
 "checksum": "6efc9cb4f1a5221491195a3cd646a82f"
 }}}
',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'X-IBM-Client-Id: d59b2f25c5d823cc7c856ae06ef2a7f9',
    'X-IBM-Client-Secret: 30036ca63c2ecc7101e897857d2c722a'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;
