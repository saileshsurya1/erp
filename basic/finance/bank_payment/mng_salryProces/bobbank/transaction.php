<?php
require_once('../../../../config.php');
header('Content-Type: application/json'); // Ensure JSON response

$iv = "cM5ApI1nitVect0r";
global $con;

function encrypt($data, $key, $iv)
{
    $plaintext = $data;
    $key = substr($key, 0, 32);
    $iv = substr($iv, 0, 16);
    $ciphertext = openssl_encrypt($plaintext, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
    return base64_encode($ciphertext);
}

function decrypt($data, $key, $iv)
{
    $key = substr($key, 0, 32);
    $iv  = substr($iv, 0, 16);
    $decoded = base64_decode($data);
    return openssl_decrypt($decoded, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
}

function calculateCheckSum($content)
{
    $checkSumVal = "";
    try {
        $hashBytes = hash('sha256', $content, true);
        $sb = "";
        for ($i = 0; $i < strlen($hashBytes); $i++) {
            $sb .= substr(strval(dechex((ord($hashBytes[$i]) & 0xff) + 0x100)), 1);
        }
        $checkSumVal = $sb;
    } catch (Exception $e) {
        // Ignored for inline script
    }
    return $checkSumVal;
}

function clean($data)
{
    return trim(htmlspecialchars($data, ENT_QUOTES, 'UTF-8'));
}

// INPUT VALUE 
$secretKey = "FFNDEMi8VJgYWk3zXm9hMsyp0Wh3yedG";

if (!isset($_POST['pay_details'])) {
    echo json_encode(['status' => 'FAILED', 'message' => 'Missing pay_details data']);
    exit;
}

$data = json_decode($_POST['pay_details'], true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['status' => 'FAILED', 'message' => 'Invalid JSON payload']);
    exit;
}

// Extract top-level fields
$orgId           = $data['orgId'] ?? '';
$debit_banknameId = $data['corp_banknameId'] ?? '';
$debit_bankNm    = $data['corp_bankNm'] ?? '';
$debitAcNo       = $data['corpAccNum'] ?? '';
$transfer_type   = $data['transfer_type'] ?? '';
$remarks         = $data['remarks'] ?? '';
$valueDate       = isset($data['valueDate']) ? clean($data['valueDate']) : '';
$txnDate         = isset($data['txnDate']) ? clean($data['txnDate']) : '';
$beneID          = isset($data['beneID']) ? clean($data['beneID']) : '';
$beneAddr1       = isset($data['beneAddr1']) ? clean($data['beneAddr1']) : '';
$beneAddr2       = isset($data['beneAddr2']) ? clean($data['beneAddr2']) : '';
$beneAddr3       = isset($data['beneAddr3']) ? clean($data['beneAddr3']) : '';
$remitInfo1      = isset($data['remitInfo1']) ? clean($data['remitInfo1']) : '';
$beneAccType     = $data['beneAccType'] ?? '';
$beneMail        = $data['beneMail'] ?? '';
$beneMobile      = $data['beneMobile'] ?? '';
$enrichment1     = $data['enrichment1'] ?? '';
$enrichment2     = $data['enrichment2'] ?? '';
$enrichment3     = $data['enrichment3'] ?? '';
$enrichment4     = $data['enrichment4'] ?? '';
$enrichment5     = $data['enrichment5'] ?? '';
$reservedfield1  = $data['reservedfield1'] ?? '';
$reservedfield2  = $data['reservedfield2'] ?? '';
$reservedfield3  = $data['reservedfield3'] ?? '';
$reservedfield4  = $data['reservedfield4'] ?? '';
$reservedfield5  = $data['reservedfield5'] ?? '';

$submbr_Rmtr_Name   = $data['submbr_Rmtr_Name'] ?? '';
$submbr_Rmtr_Acctype = $data['submbr_Rmtr_Acctype'] ?? '';
$submbr_Rmtr_Purpcd = $data['submbr_Rmtr_Purpcd'] ?? '';
$submbr_Rmtr_Accno  = $data['submbr_Rmtr_Accno'] ?? '';
$submbr_Rmtr_Addfld = $data['submbr_Rmtr_Addfld'] ?? '';

$isSubmbr        = $data['isSubmbr'] ?? '';
$invDtlReq       = $data['invDtlReq'] ?? '';
$invAmount       = $data['invAmount'] ?? '';
$invDate         = $data['invDate'] ?? '';
$invDesc         = $data['invDesc'] ?? '';
$invNumber       = $data['invNumber'] ?? '';
$payAmount       = $data['payAmount'] ?? '';
$additionalInvInfo = $data['additionalInvInfo'] ?? '';

$digiSign        = $data['digiSign'] ?? '';
$digiSign2       = $data['digiSign2'] ?? '';
$digiSign3       = $data['digiSign3'] ?? '';

$clientCode = 'SURYAINT';
$ipAddress = '103.224.109.109';
$port      = '4443';
$date      = date('Y-m-d');

$success_records = [];
$failed_records  = [];
$details = $data['details'] ?? [];

$logFile = 'debug_bob_log.txt';

if (!empty($details)) {
    foreach ($details as $txn) {
        try {
            $beneName     = $txn['tobeneficiary'] ?? '';
            $tranAmount   = number_format((float)($txn['request_amount'] ?? 0), 2, '.', '');
            $beneAccNo    = $txn['to_account'] ?? '';
            $beneBankName = $txn['to_bank_name'] ?? '';
            $IFSC         = $txn['to_ifsc'] ?? '';
            $custTxnRef   = $txn['custUniqRef'] ?? '';
            $paymentType  = $txn['txnPaymode'] ?? '';
            $beneCode     = $txn['benecode'] ?? '';
            $lastid       = $txn['insert_id'] ?? '';
            $recordid     = $txn['recordid'] ?? '';

            // Update DB before sending
            $update_query = "UPDATE fin_online_payment_details SET IBLRefNo='', last_updated='$date', customer_refnum='$custTxnRef', beneLE='', transaction_date='$valueDate' WHERE id='$lastid' AND request_num='$recordid'";
            $allpayupqr = mysqli_query($con, $update_query);

            // if ($allpayupqr) {
            //     $final = [
            //         "status"      => "SUCCESS",
            //         "statusDesc"  => "Transaction completed successfully",
            //         "errorCode"   => "",
            //         "errorDesc"   => "",
            //         "cmsRef"      => "LOCAL123",
            //         "dateTime"    => date("Y-m-d H:i:s")
            //     ];
            //     $success_records[] = [
            //         "recordid"  => $recordid,
            //         "custRef"   => $custTxnRef,
            //         "cmsRef"    => $final["cmsRef"],
            //         "dateTime"  => $final["dateTime"],
            //         "statusDesc" => $final["statusDesc"],
            //         "errorDesc" => $final["errorDesc"],
            //         "errorCode" => $final["errorCode"],
            //         "clientCode" => $clientCode,
            //         "amount"    => $tranAmount
            //     ];
            // } else {
            //     $mysql_error = mysqli_error($con);

            //     $final = [
            //         "status"      => "FAILED",
            //         "statusDesc"  => "Transaction failed",
            //         "errorCode"   => "error_100",
            //         "errorDesc"   => $mysql_error ?: "Unknown DB error",
            //         "clientCode"  => $clientCode,
            //         "cmsRef"      => ""
            //     ];
            //     $failed_records[] = [
            //         "recordid"   => $recordid,
            //         "custRef"    => $custTxnRef,
            //         "amount"     => $tranAmount,
            //         "errorDesc"  => $final["errorDesc"],
            //         "errorCode"  => $final["errorCode"],
            //         "statusDesc" => $final["statusDesc"],
            //         "clientCode" => $clientCode,
            //         "cmsRef"     => $final["cmsRef"]
            //     ];
            // }



            if (!$allpayupqr) {
                throw new Exception("Database Update Failed: " . mysqli_error($con));
            }

            // Prepare Payload
            $value = '{"custTxnRef":"' . $custTxnRef . '","beneAccNo":"' . $beneAccNo . '","beneID":"' . $beneID . '","beneName":"' . $beneName . '","beneAddr1":"' . $beneAddr1 . '","beneAddr2":"' . $beneAddr2 . '","beneAddr3":"' . $beneAddr3 . '","IFSC":"' . $IFSC . '","valueDate":"' . $valueDate . '","txnDate":"' . $txnDate . '","tranAmount":"' . $tranAmount . '","remitInfo1":"' . $remitInfo1 . '","paymentType":"' . $paymentType . '","beneAccType":"' . $beneAccType . '","remarks":"' . $remarks . '","beneMail":"' . $beneMail . '","beneMobile":"' . $beneMobile . '","enrichment1":"' . $enrichment1 . '","enrichment2":"' . $enrichment2 . '","enrichment3":"' . $enrichment3 . '","enrichment4":"' . $enrichment4 . '","enrichment5":"' . $enrichment5 . '","reservedfield1":"' . $reservedfield1 . '","reservedfield2":"' . $reservedfield2 . '","reservedfield3":"' . $reservedfield3 . '","reservedfield4":"' . $reservedfield4 . '","reservedfield5":"' . $reservedfield5 . '","debitAcNo":"' . $debitAcNo . '","isSubmbr":"' . $isSubmbr . '","submbr_Rmtr_Name":"' . $submbr_Rmtr_Name . '","submbr_Rmtr_Acctype":"' . $submbr_Rmtr_Acctype . '","submbr_Rmtr_Purpcd":"' . $submbr_Rmtr_Purpcd . '","submbr_Rmtr_Accno":"' . $submbr_Rmtr_Accno . '","submbr_Rmtr_Addfld":"' . $submbr_Rmtr_Addfld . '","invDtlReq":"N"}';

            $refVal = trim($value, "{}");
            $encrypted = encrypt($refVal, $secretKey, $iv);
            $checkSum = calculateCheckSum($refVal);

            $sendData = json_encode([
                "paymentTxnReq" => $encrypted,
                "checksum" => $checkSum
            ]);

            // cURL Request
            $url = 'https://api.barodadiginext.com:4443/olive/publisher/paymentTxn';
            $curl = curl_init($url);

            $verboseLogStream = fopen('php://temp', 'w+');

            curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($curl, CURLOPT_POST, TRUE);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $sendData); // FIX: Passed $sendData instead of $data
            curl_setopt($curl, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'ClientCode: ' . $clientCode,
                'IP_Address: ' . $ipAddress,
                'port: ' . $port
            ));
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
            curl_setopt($curl, CURLOPT_VERBOSE, true);
            curl_setopt($curl, CURLOPT_STDERR, $verboseLogStream);

            $response = curl_exec($curl);
            $curl_error = curl_error($curl);

            rewind($verboseLogStream);
            $verboseLog = stream_get_contents($verboseLogStream);
            fclose($verboseLogStream);
            curl_close($curl);

            // Log Transaction (optional but highly recommended for debugging)
            $logEntry = "--- RECORD: $recordid ---\nPAYLOAD: $sendData\nRESPONSE: $response\nCURL_ERR: $curl_error\n\n";
            file_put_contents($logFile, $logEntry, FILE_APPEND);

            if ($response === false) {
                throw new Exception("cURL Error: " . $curl_error);
            }

            $respObj = json_decode($response);
            if (!$respObj || !isset($respObj->paymentTxnResp)) {
                throw new Exception("Invalid response or missing paymentTxnResp");
            }

            $resp = $respObj->paymentTxnResp;
            $decryptedData = decrypt($resp, $secretKey, $iv); // FIX: was $encResp
            if (!$decryptedData) {
                throw new Exception("Decryption of bank response failed");
            }

            $json = '{' . $decryptedData . '}';
            $final = json_decode($json, true);

            if (!$final) {
                throw new Exception("Decrypted data is not valid JSON");
            }

            // Classify Response
            if (isset($final['status']) && $final['status'] == "SUCCESS") {
                $success_records[] = [
                    "recordid"   => $recordid,
                    "custRef"    => $custTxnRef,
                    "cmsRef"     => $final["cmsRef"] ?? '',
                    "dateTime"   => $final["dateTime"] ?? date("Y-m-d H:i:s"),
                    "errorDesc"  => $final["errorDesc"] ?? '',
                    "errorCode"  => $final["errorCode"] ?? '',
                    "statusDesc" => $final["statusDesc"] ?? 'Transaction completed successfully',
                    "clientCode" => $clientCode,
                    "amount"     => $tranAmount
                ];
            } else {
                $failed_records[] = [
                    "recordid"   => $recordid,
                    "custRef"    => $custTxnRef,
                    "amount"     => $tranAmount,
                    "cmsRef"     => $final["cmsRef"] ?? '',
                    "errorDesc"  => $final["errorDesc"] ?? 'Bank returned failure',
                    "errorCode"  => $final["errorCode"] ?? 'UNKNOWN',
                    "statusDesc" => $final["statusDesc"] ?? 'Transaction failed',
                    "clientCode" => $clientCode
                ];
            }
        } catch (Exception $e) {
            // Safe fallback for this specific transaction if anything crashes
            $failed_records[] = [
                "recordid"   => $recordid ?? 'unknown',
                "custRef"    => $custTxnRef ?? 'unknown',
                "amount"     => $tranAmount ?? '0.00',
                "cmsRef"     => "",
                "errorDesc"  => $e->getMessage(),
                "errorCode"  => "SYS_ERR",
                "statusDesc" => "System/Network Error",
                "clientCode" => $clientCode
            ];
        }
    }
}

// --------- FINAL RESPONSE -----------
if (count($success_records) > 0) {
    echo json_encode([
        "status"          => "SUCCESS",
        "success_records" => $success_records,
        "failed_records"  => $failed_records,
        "message"         => "At least one transaction succeeded"
    ]);
} else {
    echo json_encode([
        "status"          => "FAILED",
        "success_records" => [],
        "failed_records"  => $failed_records,
        "message"         => "All transactions failed"
    ]);
}
exit;






// -------------------------------- OLD CODE BELOW -------------------------- //

// require_once('../../../../config.php');
// $iv = "cM5ApI1nitVect0r";
// global $con;
// function encrypt($data, $key, $iv)
// {
//     $plaintext = $data;
//     $key = substr($key, 0, 32);
//     $iv = substr($iv, 0, 16);
//     $ciphertext = openssl_encrypt(
//         $plaintext,
//         'AES-256-CBC',
//         $key,
//         OPENSSL_RAW_DATA,
//         $iv
//     );

//     $result = base64_encode($ciphertext);
//     return $result;
// }
// function decrypt($data, $key, $iv)
// {
//     $key = substr($key, 0, 32);
//     $iv  = substr($iv, 0, 16);
//     $decoded = base64_decode($data);
//     $decrypted = openssl_decrypt(
//         $decoded,
//         'AES-256-CBC',
//         $key,
//         OPENSSL_RAW_DATA,
//         $iv
//     );
//     return $decrypted;
// }
// function calculateCheckSum($content)
// {
//     $checkSumVal = "";
//     try {
//         $hashBytes = hash('sha256', $content, true); // true = raw binary output
//         $sb = "";

//         for ($i = 0; $i < strlen($hashBytes); $i++) {
//             $sb .= substr(strval(dechex((ord($hashBytes[$i]) & 0xff) + 0x100)), 1);
//         }
//         $checkSumVal = $sb;
//     } catch (Exception $e) {
//         echo "Exception in calculateCheckSum: " . $e->getMessage();
//     }
//     return $checkSumVal;
// }
// // To trim post value
// function clean($data)
// {
//     return trim(htmlspecialchars($data, ENT_QUOTES, 'UTF-8'));
// }

// //INPUT VALUE 
// $secretKey = "FFNDEMi8VJgYWk3zXm9hMsyp0Wh3yedG";

// if (!isset($_POST['pay_details'])) {
//     echo json_encode(['status' => 'error', 'message' => 'Missing pay_details data']);
//     exit;
// }

// $data = json_decode($_POST['pay_details'], true);
// if (!$data) {
//     echo json_encode(['status' => 'error', 'message' => 'Invalid JSON payload']);
//     exit;
// }

// // Extract top-level fields
// $orgId           = $data['orgId'] ?? '';
// $debit_banknameId = $data['corp_banknameId'] ?? '';
// $debit_bankNm    = $data['corp_bankNm'] ?? '';
// $debitAcNo       = $data['corpAccNum'] ?? '';
// $transfer_type   = $data['transfer_type'] ?? '';
// $beneID          = isset($data['beneID']) ? clean($data['beneID']) : '';
// $beneAddr1       = isset($data['beneAddr1']) ? clean($data['beneAddr1']) : '';
// $beneAddr2       = isset($data['beneAddr2']) ? clean($data['beneAddr2']) : '';
// $beneAddr3       = isset($data['beneAddr3']) ? clean($data['beneAddr3']) : '';
// $valueDate       = isset($data['valueDate']) ? clean($data['valueDate']) : '';
// $txnDate         = isset($data['txnDate']) ? clean($data['txnDate']) : '';
// $remitInfo1      = isset($data['remitInfo1']) ? clean($data['remitInfo1']) : '';
// $beneAccType     = $data['beneAccType'] ?? '';
// $remarks         = $data['remarks'] ?? '';
// $beneMail        = $data['beneMail'] ?? '';
// $beneMobile      = $data['beneMobile'] ?? '';
// $enrichment1     = $data['enrichment1'] ?? '';
// $enrichment2     = $data['enrichment2'] ?? '';
// $enrichment3     = $data['enrichment3'] ?? '';
// $enrichment4     = $data['enrichment4'] ?? '';
// $enrichment5     = $data['enrichment5'] ?? '';
// $reservedfield1  = $data['reservedfield1'] ?? '';
// $reservedfield2  = $data['reservedfield2'] ?? '';
// $reservedfield3  = $data['reservedfield3'] ?? '';
// $reservedfield4  = $data['reservedfield4'] ?? '';
// $reservedfield5  = $data['reservedfield5'] ?? '';

// $submbr_Rmtr_Name   = $data['submbr_Rmtr_Name'] ?? '';
// $submbr_Rmtr_Acctype = $data['submbr_Rmtr_Acctype'] ?? '';
// $submbr_Rmtr_Purpcd = $data['submbr_Rmtr_Purpcd'] ?? '';
// $submbr_Rmtr_Accno  = $data['submbr_Rmtr_Accno'] ?? '';
// $submbr_Rmtr_Addfld = $data['submbr_Rmtr_Addfld'] ?? '';

// $isSubmbr        = $data['isSubmbr'] ?? '';
// $invDtlReq       = $data['invDtlReq'] ?? '';
// $invAmount       = $data['invAmount'] ?? '';
// $invDate         = $data['invDate'] ?? '';
// $invDesc         = $data['invDesc'] ?? '';
// $invNumber       = $data['invNumber'] ?? '';
// $payAmount       = $data['payAmount'] ?? '';
// $additionalInvInfo = $data['additionalInvInfo'] ?? '';

// $digiSign        = $data['digiSign'] ?? '';
// $digiSign2       = $data['digiSign2'] ?? '';
// $digiSign3       = $data['digiSign3'] ?? '';

// $clientCode = 'SURYAINT';
// $ipAddress = '103.224.109.109';
// $port      = '4443';
// $date      = date('Y-m-d');

// $success_records = [];
// $failed_records  = [];
// //- Details array
// $details = $data['details'] ?? [];
// $all_results = [];
// if (!empty($details)) {
//     foreach ($details as $txn) {
//         $beneName     = $txn['tobeneficiary'];
//         //$tranAmount = $txn['request_amount'];
//         $tranAmount = number_format((float)($txn['request_amount'] ?? 0), 2, '.', '');
//         $beneAccNo    = $txn['to_account'];
//         $beneBankName = $txn['to_bank_name'];
//         $IFSC         = $txn['to_ifsc'];
//         $custTxnRef   = $txn['custUniqRef'];
//         $paymentType  = $txn['txnPaymode'];
//         $beneCode     = $txn['benecode'];
//         $lastid       = $txn['insert_id'];
//         $recordid     = $txn['recordid'];

//         //------------------------------------------------------------
//         $allpayupqr = mysqli_query($con, "UPDATE fin_online_payment_details SET IBLRefNo='', last_updated='$date', customer_refnum='$custTxnRef', beneLE='', transaction_date='$valueDate' WHERE id='$lastid' AND request_num='$recordid'");

//         // if ($allpayupqr) {
//         //     $final = [
//         //         "status"      => "SUCCESS",
//         //         "statusDesc"  => "Transaction completed successfully",
//         //         "errorCode"   => "",
//         //         "errorDesc"   => "",
//         //         "cmsRef"      => "LOCAL123",
//         //         "dateTime"    => date("Y-m-d H:i:s")
//         //     ];
//         //     $success_records[] = [
//         //         "recordid"  => $recordid,
//         //         "custRef"   => $custTxnRef,
//         //         "cmsRef"    => $final["cmsRef"],
//         //         "dateTime"  => $final["dateTime"],
//         //         "statusDesc" => $final["statusDesc"],
//         //         "errorDesc" => $final["errorDesc"],
//         //         "errorCode" => $final["errorCode"],
//         //         "clientCode" => $clientCode,
//         //         "amount"    => $tranAmount
//         //     ];
//         // } else {
//         //     $mysql_error = mysqli_error($con);

//         //     $final = [
//         //         "status"      => "FAILED",
//         //         "statusDesc"  => "Transaction failed",
//         //         "errorCode"   => "error_100",
//         //         "errorDesc"   => $mysql_error ?: "Unknown DB error",
//         //         "clientCode"  => $clientCode,
//         //         "cmsRef"      => ""
//         //     ];
//         //     $failed_records[] = [
//         //         "recordid"   => $recordid,
//         //         "custRef"    => $custTxnRef,
//         //         "amount"     => $tranAmount,
//         //         "errorDesc"  => $final["errorDesc"],
//         //         "errorCode"  => $final["errorCode"],
//         //         "statusDesc" => $final["statusDesc"],
//         //         "clientCode" => $clientCode,
//         //         "cmsRef"     => $final["cmsRef"]
//         //     ];
//         // }

//         // DATA USE 
//         $value = '{"custTxnRef":"' . $custTxnRef . '","beneAccNo":"' . $beneAccNo . '","beneID":"' . $beneID . '","beneName":"' . $beneName . '","beneAddr1":"' . $beneAddr1 . '","beneAddr2":"' . $beneAddr2 . '","beneAddr3":"' . $beneAddr3 . '","IFSC":"' . $IFSC . '","valueDate":"' . $valueDate . '","txnDate":"' . $txnDate . '","tranAmount":"' . $tranAmount . '","remitInfo1":"' . $remitInfo1 . '","paymentType":"' . $paymentType . '","beneAccType":"' . $beneAccType . '","remarks":"' . $remarks . '","beneMail":"' . $beneMail . '","beneMobile":"' . $beneMobile . '","enrichment1":"' . $enrichment1 . '","enrichment2":"' . $enrichment2 . '","enrichment3":"' . $enrichment3 . '","enrichment4":"' . $enrichment4 . '","enrichment5":"' . $enrichment5 . '","reservedfield1":"' . $reservedfield1 . '","reservedfield2":"' . $reservedfield2 . '","reservedfield3":"' . $reservedfield3 . '","reservedfield4":"' . $reservedfield4 . '","reservedfield5":"' . $reservedfield5 . '","debitAcNo":"' . $debitAcNo . '","isSubmbr":"' . $isSubmbr . '","submbr_Rmtr_Name":"' . $submbr_Rmtr_Name . '","submbr_Rmtr_Acctype":"' . $submbr_Rmtr_Acctype . '","submbr_Rmtr_Purpcd":"' . $submbr_Rmtr_Purpcd . '","submbr_Rmtr_Accno":"' . $submbr_Rmtr_Accno . '","submbr_Rmtr_Addfld":"' . $submbr_Rmtr_Addfld . '","invDtlReq":"N"}';

//         //$refVal = ltrim($value,"{");
//         //$refVal = rtrim($refVal,"}");
//         $refVal = trim($value, "{}");
//         $encrypted = encrypt($refVal, $secretKey, $iv); // ENCRYPT THE VALUE
//         //$decrypted = decrypt($encrypted, $secretKey, $iv);
//         $checkSum = calculateCheckSum($refVal); //CHECKSUM GENERATE

//         $sendData = '{"paymentTxnReq": "' . $encrypted . '","checksum":"' . $checkSum . '"}';

//         mysqli_query($con, "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '',`last_updated` = '" . $date . "', `customer_refnum` = '" . $custTxnRef . "', `beneLE` = '', `transaction_date` = '" . $valueDate . "' WHERE `id` = '" . $lastid . "' AND `request_num` = '" . $recordid . "'");

//         // CURL OPERATION 
//         $url = 'https://api.barodadiginext.com:4443/olive/publisher/paymentTxn';
//         $curl = curl_init($url);

//         $logFile = fopen('/var/www/html/curl_debug.log', 'a'); // your log file  //-- new --VERBOSE not required for security — only for debugging

//         curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
//         curl_setopt($curl, CURLOPT_POST, TRUE);
//         curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
//         curl_setopt($curl, CURLOPT_HTTPHEADER, array(
//             'Content-Type: application/json',
//             'ClientCode: ' . $clientCode,
//             'IP_Address: ' . $ipAddress,
//             'port: ' . $port
//         ));
//         curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
//         //---new code ----
//         curl_setopt($curl, CURLOPT_VERBOSE, true);  //-new
//         curl_setopt($curl, CURLOPT_STDERR, $logFile); //-new

//         $response = curl_exec($curl);
//         curl_close($curl);
//         fclose($logFile); //-new

//         $respObj  = json_decode($response);
//         $resp     = $respObj->paymentTxnResp ?? "";

//         $decryptedData = decrypt($encResp, $secretKey, $iv);
//         $json = '{' . $decryptedData . '}';
//         $final = json_decode($json, true);

//         // ----- CLASSIFY SUCCESS / FAIL -------
//         if ($final['status'] == "SUCCESS") {

//             $success_records[] = [
//                 "recordid"  => $recordid,
//                 "custRef"   => $custTxnRef,
//                 "cmsRef"    => $final["cmsRef"],
//                 "dateTime"  => $final["dateTime"],
//                 "errorDesc" => $final["errorDesc"],
//                 "errorCode" => $final["errorCode"],
//                 "statusDesc" => $final["statusDesc"],
//                 "clientCode" => $clientCode,
//                 "amount"    => $tranAmount
//             ];
//         } else {

//             $failed_records[] = [
//                 "recordid"   => $recordid,
//                 "custRef"    => $custTxnRef,
//                 "amount"     => $tranAmount,
//                 "cmsRef"     => $final["cmsRef"],
//                 "errorDesc"  => $final["errorDesc"],
//                 "errorCode"  => $final["errorCode"],
//                 "statusDesc" => $final["statusDesc"],
//                 "clientCode" => $clientCode

//             ];
//         }
//         //------------------------------------------------------------

//         //----old------
//         //curl_setopt($curl, CURLOPT_VERBOSE, true);
//         // Execute request
//         // $response = json_decode(curl_exec($curl));
//         // if ($response === false) {
//         //     echo 'Curl error: ' . curl_error($curl);
//         // } else {
//         //     //echo "Response: " . $response;
//         // }
//         // curl_close($curl);
//         // $resp = $response->paymentTxnResp;
//         // $decrypted1 = decrypt($resp, $secretKey, $iv);
//         // $json = '{' . $decrypted1 . '}'; 
//         // echo $json;

//     }
// }

// // --------- FINAL RESPONSE -----------

// if (count($success_records) > 0) {
//     echo json_encode([
//         "status" => "SUCCESS",
//         "success_records" => $success_records,
//         "failed_records"  => $failed_records,
//         "message" => "At least one transaction succeeded"
//     ]);
// } else {
//     echo json_encode([
//         "status" => "FAILED",
//         "success_records" => [],
//         "failed_records"  => $failed_records,
//         "message" => "All transactions failed"
//     ]);
// }
