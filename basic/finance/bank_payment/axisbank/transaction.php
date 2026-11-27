<?php
require_once('../../../config.php');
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

function generateRandomString($length = 20)
{
  $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
  $charactersLength = strlen($characters);
  $randomString = '';
  for ($i = 0; $i < $length; $i++) {
    $randomString .= $characters[rand(0, $charactersLength - 1)];
  }
  return $randomString;
}
function decrypt($data, $key)
{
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
$channelId = $_POST['channelId'];
$corpCode = $_POST['corpCode'];
$txnPaymode = $_POST['txnPaymode'];
$custUniqRef = $_POST['custUniqRef'];
$corpAccNum = $_POST['corpAccNum'];
$transactiondate = $_POST['transactiondate'];
$txnAmount = $_POST['txnAmount'];
$beneLEI = $_POST['beneLEI'];
$beneName = $_POST['beneName'];
$beneCode = $_POST['beneCode'];
$beneAccNum = $_POST['beneAccNum'];
$beneAcType = $_POST['beneAcType'];
$beneCity = $_POST['beneCity'] ? $_POST['beneCity'] : '';
$beneState = $_POST['beneState'] ? $_POST['beneState'] : '';
$benePincode = $_POST['benePincode'] ? $_POST['benePincode'] : '';
$beneIfscCode = $_POST['beneIfscCode'];
$beneBankName = $_POST['beneBankName'];
$txnType = $_POST['txnType'];
$lastinsertid = $_POST['lastid'];
$recordid = $_POST['recordid'];
$valuedate = date('Y-m-d');
if ($txnPaymode == 'NE') {
  $senderToReceiverInfo = 'NEFT  TRANSACTION';
} elseif ($txnPaymode == 'RT') {
  $senderToReceiverInfo = 'RTGS TEST TRANSACTION';
}
$transactionpayment = $channelId . $corpCode . $txnPaymode . $custUniqRef . $corpAccNum . $valuedate . $txnAmount . $beneLEI . $beneName . $beneCode . $beneAccNum . $beneAcType . $beneCity . $beneState . $benePincode . $beneIfscCode . $beneBankName . $txnType . $senderToReceiverInfo;
$checksum = md5($transactionpayment);

$value = '{"channelId": "' . $channelId . '","corpCode": "' . $corpCode . '","paymentDetails": [{"txnPaymode": "' . $txnPaymode . '","custUniqRef": "' . $custUniqRef . '","corpAccNum": "' . $corpAccNum . '","valueDate": "' . $valuedate . '","txnAmount": "' . $txnAmount . '","beneLEI": "' . $beneLEI . '","beneName": "' . $beneName . '","beneCode": "' . $beneCode . '","beneAccNum": "' . $beneAccNum . '","beneAcType": "' . $beneAcType . '","beneCity": "' . $beneCity . '","beneState": "' . $beneState . '","benePincode": "' . $benePincode . '","beneIfscCode": "' . $beneIfscCode . '","beneBankName": "' . $beneBankName . '","txnType": "' . $txnType . '","invoiceDetails": [{"invoiceAmount": "","invoiceNumber": "","invoiceDate": "","cashDiscount": "","tax": "","netAmount": ""}],"senderToReceiverInfo": "' . $senderToReceiverInfo . '"}],"checksum": "' . $checksum . '"}';

$date = date('Y-m-d');

$allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '" . $checksum . "',`last_updated` = '" . $date . "', `customer_refnum` = '" . $custUniqRef . "', `beneLE` = '" . $beneLEI . "', `transaction_date` = '" . $transactiondate . "' WHERE `id` = '" . $lastinsertid . "' AND `request_num` = '" . $recordid . "'");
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
  $url = 'https://saksham.axisbank.co.in/gateway/api/txb/v1/payments/transfer-payment';
  // $url = 'https://saksham.axis.bank.in/gateway/api/txb/v1/payments/transfer-payment';
  $curl = curl_init();
  curl_setopt($curl, CURLOPT_URL, $url);
  curl_setopt($curl, CURLOPT_SSLCERTTYPE, "PEM");
  curl_setopt($curl, CURLOPT_SSLCERT, "erpsurya.co.in_key.pem");
  curl_setopt($curl, CURLOPT_SSLCERTPASSWD, 'SURYAMKEY');

  //   curl_setopt($curl, CURLOPT_HTTPHEADER, array(
  //       'Content-Type: application/json',
  //       'X-IBM-Client-Id: ed877bdf6e3800361352b08c6b278fce',
  //       'X-IBM-Client-Secret: 7a7b81e8c7953d7227870bd1a96d9739'
  //     ));
  /*curl_setopt($curl, CURLOPT_HTTPHEADER, array(
          'Content-Type: application/json',
          'X-IBM-Client-Id: 0ed1aca960ff350c1daa1b6f87a0dd7c',
          'X-IBM-Client-Secret: 23ba23daaab3813f403a1afa995f19d7'
        )); 2025 access*/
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
    echo json_encode($response);
  }
  // Close cURL session
  curl_close($curl);
}
