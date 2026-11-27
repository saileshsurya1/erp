<?php
header('Content-Type: application/json');
include('function.php');

if (!isset($_POST['pay_details'])) {
    echo json_encode(['STATUSCODE' => 'R005', 'result' => 0, 'message' => 'Missing pay_details data']);
    exit;
}

$data_records = json_decode($_POST['pay_details'], true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['STATUSCODE' => 'R005', 'result' => 0, 'message' => 'Invalid JSON payload: ' . json_last_error_msg()]);
    exit;
}

// --- Extract top-level info ---
$orgId            = $data_records['orgId'] ?? '';
$debit_banknameId = $data_records['debit_banknameId'] ?? '';
$debit_bankNm     = $data_records['debit_bankNm'] ?? '';
$debitac          = $data_records['debitaccount'] ?? '';
$transfer_type    = $data_records['transfer_type'] ?? '';
$customerid       = $data_records['customerid'] ?? '';  //-Customer ID shared by company
$currentdate      = $data_records['currentdate'] ?? date('Y-m-d');
$details          = $data_records['details'] ?? [];


//echo "<pre>"; print_r($data_records); echo "</pre>";exit;
if ($debitac == '259692205054' || $debitac == '650014140074') {
    $MakerId = 'ROHITAM';
} else if ($debitac == '650014137098') {
    $MakerId = 'UMESHCR';
}

$results = [];  // store all SOAP API responses

if (!empty($details)) {
    foreach ($details as $row) {
        try {
            $insert_id       = $row['insert_id']; //-id of this table fin_online_payment_details
            $recordid        = $row['recordid'];  //-id of this table hr_employee_salary_report
            $beneficiaryname = $row['tobeneficiary'];
            $request_amount  = $row['request_amount'];
            $benecode        = $row['benecode'];
            $toaccnumber     = $row['to_account'];
            $toifsc          = $row['to_ifsc'];
            $to_bank_name    = $row['to_bank_name'];
            $customerrefnum  = $row['customerrefnum'];
            $custUniqRef     = $row['custUniqRef'];

            // $data = [
            //     'recordid'        => $row['recordid'],
            //     'lastinsertid'    => $row['insert_id'],
            //     'customerrefnum'  => $row['customerrefnum'],
            //     'MakerId'         => 'rohitm',
            //     'CheckerId'       => 'SSINGH',
            //     'transaction_date' => date('Y-m-d'),

            //     'IBLREFNO'   => 'IBL123456',
            //     'STATUSCODE' => 'R000',
            //     'STATUSDESC' => 'Success'
            // ];

            // $results[] = $data;


            // --- XML payload for each transaction ---
            $XMLParam = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:tem="http://tempuri.org/">
                    <soapenv:Header/>
                    <soapenv:Body>
                        <tem:ProcessTxnInXml>
                            <tem:strCustId>' . $customerid . '</tem:strCustId>
                            <tem:strInputTxn><![CDATA[<PaymentRequest><Transaction><TranType>' . $transfer_type . '</TranType><CustomerRefNum>' . $customerrefnum . '</CustomerRefNum><DebitAccount>' . $debitac . '</DebitAccount><Amount>' . $request_amount . '</Amount><ValueDate>' . $currentdate . '</ValueDate><BenName>' . $beneficiaryname . '</BenName><BENE_ACNO>' . $toaccnumber . '</BENE_ACNO><BENE_IFSC_CODE>' . $toifsc . '</BENE_IFSC_CODE><BENE_BRANCH></BENE_BRANCH><BENE_BANK>' . $debit_bankNm . '</BENE_BANK><Bene_MobileNo></Bene_MobileNo><Bene_EmailId></Bene_EmailId><Bene_MMId>></Bene_MMId><MakerId>' . $MakerId . '</MakerId><CheckerId>SSINGH</CheckerId><Reserve1></Reserve1><Reserve2></Reserve2><Reserve3></Reserve3></Transaction></PaymentRequest>]]></tem:strInputTxn>
                        </tem:ProcessTxnInXml>
                    </soapenv:Body>
                    </soapenv:Envelope>';

            $headers = array(
                "IBL-Client-Id: 203fd432ff4c1cdd8645cecd5a21eac2",
                "IBL-Client-Secret: 0b864337a82fd74db73cf8d3516f287e",
                "SoapAction: http://tempuri.org/IDomesticPayService/ProcessTxnInXml",
                "Content-Type: text/xml",
            );

            $res = SoapCall($headers, $XMLParam);
            // Define a log file path (it will be created in the same folder as this script)
            $logFile = 'debug_soap_log.txt';

            // Create a clear separator for each transaction
            $logEntry = "--- TRANSACTION RECORD ID: " . $recordid . " at " . date('Y-m-d H:i:s') . " ---\n";

            // Log the XML we sent
            $logEntry .= "REQUEST XML:\n" . $XMLParam . "\n\n";

            // Log the exact array/string returned by your SoapCall function
            $logEntry .= "RAW API RESPONSE:\n" . print_r($res, true) . "\n\n";

            // Write to the file
            file_put_contents($logFile, $logEntry, FILE_APPEND);

            // Check if SoapCall returned a complete failure or network error
            if (!$res) {
                throw new Exception("SoapCall returned empty or failed completely.");
            }

            if (isset($res['sBody']['ProcessTxnInXmlResponse']['ProcessTxnInXmlResult'])) {
                $simple = $res['sBody']['ProcessTxnInXmlResponse']['ProcessTxnInXmlResult'];
                $p = xml_parser_create();
                $parse_success = xml_parse_into_struct($p, $simple, $vals, $index);
                $xml_error = xml_error_string(xml_get_error_code($p));
                xml_parser_free($p);

                if (!$parse_success) {
                    throw new Exception("XML Parse Error: " . $xml_error);
                }

                $data = [];
                $data[$vals[2]['tag']]  = $vals[2]['value'] ?? '';
                $data[$vals[6]['tag']]  = $vals[6]['value'] ?? '';
                $data[$vals[7]['tag']]  = $vals[7]['value'] ?? '';
                $data['recordid']       = $recordid;
                $data['lastinsertid']   = $insert_id;
                $data['customerrefnum'] = $customerrefnum;
                $data['MakerId']        = $MakerId;
                $data['CheckerId']      = 'SSINGH';
                $data['transaction_date'] = $currentdate;

                $results[] = $data;
            } elseif (isset($res['httpCode']) && isset($res['httpMessage'])) {
                throw new Exception("HTTP Error: " . $res['httpCode'] . " - " . $res['httpMessage']);
            } else {
                throw new Exception("Unknown SOAP API Error. Check debug_soap_log.txt for raw output.");
            }
        } catch (Exception $e) {
            // Catch any errors for this specific transaction and record it as FAILED
            $results[] = [
                'recordid'     => $recordid ?? 'unknown',
                'status'       => 'FAILED',
                'error'        => $e->getMessage(),
                'raw_response' => isset($res) ? $res : null // Include whatever we got back if it crashed
            ];
        }
    }
}
// --- After the foreach loop ends ---
if (!empty($results)) {
    echo json_encode([
        'STATUSCODE'   => 'R000',  // success
        'result'       => 1,
        'transactions' => $results,
    ]);
} else {
    echo json_encode([
        'STATUSCODE' => 'R005',
        'result'     => 0,
        'message'    => 'No transactions processed'
    ]);
}
exit;
