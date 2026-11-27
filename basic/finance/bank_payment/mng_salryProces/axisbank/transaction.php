<?php
require_once('../../../../config.php');

global $con;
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

// Ensure strict JSON header
header('Content-Type: application/json');

if (!isset($_POST['pay_details'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing pay_details data']);
    exit;
}

$data = json_decode($_POST['pay_details'], true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON payload: ' . json_last_error_msg()]);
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

// Verify encryption key exists (Assuming it's defined in an included config file)
if (!isset($key)) {
    // $key = 'YOUR_SECRET_KEY'; // Uncomment and define this if it's missing!
}

$details = $data['details'] ?? [];
$all_results = [];
$i = 1;

$logFile = 'debug_bob_log.txt';

if (!empty($details)) {
    foreach ($details as $txn) {
        try {
            $beneName     = $txn['tobeneficiary'] ?? '';
            $txnAmount    = $txn['request_amount'] ?? '';
            $beneAccNum   = $txn['to_account'] ?? '';
            $beneBankName = $txn['to_bank_name'] ?? '';
            $beneIfscCode = $txn['to_ifsc'] ?? '';
            $custUniqRef  = $txn['custUniqRef'] ?? '';
            $txnPaymode   = $txn['txnPaymode'] ?? '';
            $beneLEI      = $txn['beneLEI'] ?? '';
            $beneCode     = $txn['benecode'] ?? '';
            $lastinsertid = $txn['insert_id'] ?? '';
            $recordid     = $txn['recordid'] ?? '';

            $senderToReceiverInfo = '';
            if ($txnPaymode == 'NE') {
                $senderToReceiverInfo = 'NEFT  TRANSACTION';
            } elseif ($txnPaymode == 'RT') {
                $senderToReceiverInfo = 'RTGS TEST TRANSACTION';
            }

            //--------------------------  LOCAL TESTING SECTION ----------------------------
            // $checksum = 'redynesc587443243' . $i;
            // $allpayupqr = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '" . $checksum . "',`last_updated` = '" . $date . "', `customer_refnum` = '" . $custUniqRef . "', `beneLE` = '" . $beneLEI . "', `transaction_date` = '" . $transactiondate . "' WHERE `id` = '" . $lastinsertid . "' AND `request_num` = '" . $recordid . "'");


            // if ($allpayupqr) {
            //     $all_results[] = [
            //         'status' => 'success',
            //         'recordid' => $recordid,
            //         'custUniqRef' => $custUniqRef,
            //         'message' => "Updated Successfully"
            //     ];
            // } else {
            //     $all_results[] = [
            //         'status' => 'error',
            //         'recordid' => $recordid,
            //         'custUniqRef' => $custUniqRef,
            //         'message' => mysqli_error($con)
            //     ];
            // }


            //================================//
            // Transaction payload construction 
            // Dynamic Payload for each transaction and production
            $transactionpayment = $channelId . $corpCode . $txnPaymode . $custUniqRef . $corpAccNum . $valuedate . $txnAmount . $beneLEI . $beneName . $beneCode . $beneAccNum . $beneAcType . $beneCity . $beneState . $benePincode . $beneIfscCode . $beneBankName . $txnType . $senderToReceiverInfo;
            $checksum = md5($transactionpayment);

            $value = '{"channelId": "' . $channelId . '","corpCode": "' . $corpCode . '","paymentDetails": [{"txnPaymode": "' . $txnPaymode . '","custUniqRef": "' . $custUniqRef . '","corpAccNum": "' . $corpAccNum . '","valueDate": "' . $valuedate . '","txnAmount": "' . $txnAmount . '","beneLEI": "' . $beneLEI . '","beneName": "' . $beneName . '","beneCode": "' . $beneCode . '","beneAccNum": "' . $beneAccNum . '","beneAcType": "' . $beneAcType . '","beneCity": "' . $beneCity . '","beneState": "' . $beneState . '","benePincode": "' . $benePincode . '","beneIfscCode": "' . $beneIfscCode . '","beneBankName": "' . $beneBankName . '","txnType": "' . $txnType . '","invoiceDetails": [{"invoiceAmount": "","invoiceNumber": "","invoiceDate": "","cashDiscount": "","tax": "","netAmount": ""}],"senderToReceiverInfo": "' . $senderToReceiverInfo . '"}],"checksum": "' . $checksum . '"}';

            $update_query = "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '$checksum', `last_updated` = '$date', `customer_refnum` = '$custUniqRef', `beneLE` = '$beneLEI', `transaction_date` = '$transactiondate' WHERE `id` = '$lastinsertid' AND `request_num` = '$recordid'";

            $allpayupqr = mysqli_query($con, $update_query);

            if (!$allpayupqr) {
                // DO NOT echo here. Throw an exception so it is caught and appended to $all_results
                throw new Exception("Database Update Failed: " . mysqli_error($con));
            }

            if (!isset($key)) {
                throw new Exception("Encryption key is not defined.");
            }

            if (!function_exists('encrypt')) {
                throw new Exception("Encrypt function is missing.");
            }

            $encryptValue = encrypt($value, $key);

            $payloadData = json_encode(array(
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

            $url = 'https://saksham.axisbank.co.in/gateway/api/txb/v1/payments/transfer-payment';
            $curl = curl_init();

            // Set up a temporary memory stream to capture verbose cURL logs
            $verboseLogStream = fopen('php://temp', 'w+');

            curl_setopt_array($curl, array(
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $payloadData,
                CURLOPT_SSLCERTTYPE => "PEM",
                CURLOPT_SSLCERT => "erpsurya.co.in_key.pem",
                CURLOPT_SSLCERTPASSWD => "SURYAMKEY",
                CURLOPT_SSL_VERIFYPEER => false, // Ensure you revert to TRUE in production
                CURLOPT_VERBOSE => true,
                CURLOPT_STDERR => $verboseLogStream, // Pipe verbose output to our stream
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'X-IBM-Client-Id: 09b22e21ffc55c8164f2f724d037d3b5',
                    'X-IBM-Client-Secret: 3baaea241b19725b02453018069a08bc'
                )
            ));

            $response = curl_exec($curl);
            $http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $curl_error = curl_error($curl);

            // Read the verbose log from the stream
            rewind($verboseLogStream);
            $verboseLog = stream_get_contents($verboseLogStream);
            fclose($verboseLogStream);
            curl_close($curl);

            // Log Transaction (optional but highly recommended for debugging)
            $logEntry = "--- RECORD: $recordid ---\nPAYLOAD: $payloadData\nRESPONSE: $response\nCURL_ERR: $curl_error\n\n";
            file_put_contents($logFile, $logEntry, FILE_APPEND);

            if ($response === false) {
                throw new Exception("cURL Error: " . $curl_error . " | HTTP Status: " . $http_status . " | Log: " . $verboseLog);
            }

            // Attempt to decode the bank's response so it appears nicely in your frontend console
            $decodedResponse = json_decode($response, true);

            $all_results[] = [
                'status'      => 'success',
                'recordid'    => $recordid,
                'custUniqRef' => $custUniqRef,
                'http_status' => $http_status,
                'response'    => $decodedResponse !== null ? $decodedResponse : $response
            ];
        } catch (Exception $e) {
            $all_results[] = [
                'status'      => 'error',
                'recordid'    => $recordid ?? 'unknown',
                'custUniqRef' => $custUniqRef ?? 'unknown',
                'message'     => $e->getMessage()
            ];
        }
    }
}

// Return the final aggregated payload
echo json_encode(['status' => 'completed', 'results' => $all_results]);
exit;
