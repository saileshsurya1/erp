<?php 
$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://saksham.axisbank.co.in/gateway/api/txb/v1/payee-mgmt/beneficiary-registration',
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
                                "BeneficiaryRegistrationRequestBodyEncrypted":"9xfY/aFtZNx64JDyK0ouzUBoaXBml5U/vnYVwdaVtWB0PiReyMfhXLLbqCYxU6RTSE08lnO+Ew1GaDKN+PI4GZDdFrUOfkysJD0wAJPA03BqruMZdjLh08CnpKewS2lP4JQ84ZaqZAlrNzf93U8xR9neBz39ccE3pAst0KJj8BTgV+62RhKbPL8JhcGIYHbsDi6MiwJGlzzW3wSBih00Nmyn8nYd2MKvIkG6ZX3/hHVUI6SDN8ulQ6xsyQKkEJQCnl+wHsFRe3n53l5imHjun+9e5fR+0P+F2T7D5lgeiWRArW0JHBJAKgK4WgySYpPQbwLZMtTUadWRvErfjfIrhllLCMI566I3U/o0/ay8W50q2prGyygw/FpeCY//DrMumvGqxQqzlYaaejj6JK8DSfts+aS6UyGsTzrrfWxow5vDhAF2faTiDNOXz7EkLm4GA8wnCgeNUn3FVHIfyCscqjMIz5WBBC9J2WncURSXq/N3F0L2Mn1ywRyAz5FAQLVf+1cCNSIStHz5fo3ibIYF1jC5K9FptW3fbqAKWyH7db01FlfDQugnsQknK0jnNX1i2tSf3RJDfBAYPSbKJf34Xo/LPrY3PkySGi5vpjPuoYxmNk0y5+r5JlC8Qu3rDgJxMQc7ZUTaM9jVJl61y2bnxA=="
                            }
                        }',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'X-IBM-Client-Id: ed877bdf6e3800361352b08c6b278fce',
    'X-IBM-Client-Secret: 7a7b81e8c7953d7227870bd1a96d9739'
  ),
  CURLOPT_SSL_VERIFYPEER => true,  // Enable SSL peer verification
  CURLOPT_SSL_VERIFYHOST => 2,    // Enable SSL host verification
  CURLOPT_SSLVERSION => CURL_SSLVERSION_TLSv1_2, // Force use of TLS 1.2
  CURLOPT_VERBOSE => true  // Enable verbose output
));

$response = curl_exec($curl);

if ($response === false) {
    echo 'Curl error: ' . curl_error($curl);
} else {
    echo $response;
}

curl_close($curl);
?>
