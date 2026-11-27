<?php

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://sakshamuat.axisbank.co.in/gateway/api/txb/v1/payee-mgmt/beneficiary-registration',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
 "BeneficiaryRegistrationRequest": {
 "SubHeader": {
 "requestUUID": "erpsurya1",
 "serviceRequestId": "OpenAPI",
 "serviceRequestVersion": "1.0",
 "channelId": "SURYAMIPL"
 },
 "BeneficiaryRegistrationRequestBodyEncrypted":
"CgiKc+XEUEgDyJhQpL+6ks8SDtiyykccZO8qa86kUO1VwEcy497zU/7Q+cLeUPMG0Od/DcsAHqpZUY4x80ImbV/XFOBd8jLbXy8Adyses0VLSSF2a7T53beFDZS68cW75eoGt0WSDncWiNyl1RkSvpDT6EPa4e2Nyyg4PSWGUAC42NiVLh8wSeuAMNEuPWONjJGHMvXGPzQSAa33s/9sbkLnvF67PwevltkwqiSVS/onM64OWqsrKHcG+pJsjFDY2AbAS75NwtfjbgDLACuCBYccAetScKnNgjVRMmPOEtacxJZ4vCjWREBEzGrkkqfph0Zc+Yk5fFa56tLleb0xzOfe5yUXrOmPPyHrdideW0XREbQvx/Vs41S3DzgyG5dqYQPo4ncQ7kn6pSd9gChcQFsgS8rHjEdUKJWKvUd5bVFlPEuz48e1rVRuXv5c1mgIINmdaFrk82G5lfkVaf2+7P444IKk+pY/Vt0n+CEp+7NY94M8OYvpZD5d9VeFb8R11AKCPyaxkM1Bc42lGRlib0HPyodFXNDQrrG4yb3cxzglBU/kokyx8fE3B0ujyBsbQgbFeGILzO58rDa5LQNwSrShZEx1jG3WSli5q7KCuGe+zj/KabGxLv7TR5koODN+Kc44vWF7tS699p8Syb/lgg=="
 }
}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'X-IBM-Client-Id: d59b2f25c5d823cc7c856ae06ef2a7f9',
    'X-IBM-Client-Secret: 30036ca63c2ecc7101e897857d2c722a'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;
echo 62;