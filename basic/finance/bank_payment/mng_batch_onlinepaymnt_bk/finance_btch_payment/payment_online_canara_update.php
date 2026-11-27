<?php
    require_once __DIR__ . '/../../../../auth.php';
    require_once __DIR__ . '/../../../../config.php';
    //require_once __DIR__ . '/../payfunction.php';
    date_default_timezone_set("Asia/Calcutta"); //- for time zone

    // error_reporting(E_ALL);
    // ini_set('display_errors', 1);
    
    $session_id = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s'); 
    $request_date= date('Y-m-d'); 
    $action     = $_REQUEST['action'];

    header('Content-Type: application/json');
    //////////////////////////////////// ---- It is comming from payment confirmation ---- ///////////////////////////////
    
    ///======For Update only fin_online_payment_details table BatchRequestID and ExternalReferenceNo =========
    if($action=="canara_update_BatchIdStatus_dtls"){
        $payload        = json_decode($_POST['updt_pay_details'], true);
        $orgId          = $payload['orgId'] ?? null;
        $debit_banknameId= $payload['debit_banknameId'] ?? null;
        $debit_bankNm   = $payload['debit_bankNm'] ?? null;
        $debitaccount   = $payload['debitaccount'] ?? null;
        $BatchRequestID = $payload['BatchRequestID'] ?? null;
        $ExternalReferenceNo = $payload['ExternalReferenceNo'] ?? null;
        
        $details         = $payload['details'] ?? [];

        if (empty($details)) {
            echo json_encode(['result' => '2', 'message' => 'No details provided']);
            exit;
        }

        // Selected IDs
        $ids = array_column($details, 'insert_id');
        $ids = array_map('intval', $ids);
        if (empty($ids)) {
            echo json_encode(['result'  => '2','message' => 'No valid IDs found']);
            exit;
        }
        $idList = implode(',', $ids);
        $expectedCount = count($ids);

        $req_type      = "2"; //--for 2- expense
        $insertDetails = []; // Array to collect all inserted IDs
        mysqli_begin_transaction($con);
        try {

            $updateStatus = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `batch_num`='$BatchRequestID', `external_ref_no`='$ExternalReferenceNo' WHERE `id` IN ($idList)" ); 
            // Query fail
            if (!$updateStatus) {
                throw new Exception(mysqli_error($con));
            }
            // all rows update or not 
            if (mysqli_affected_rows($con) != $expectedCount) {
                throw new Exception('Some records were not updated.');
            }

            mysqli_commit($con);

            echo json_encode(['result' => '1', 'message' => 'Status updated successfully']);

        } catch (Exception $e) {
            // Rollback
            mysqli_rollback($con);
            echo json_encode(['result' => '2', 'message' => 'Status update failed']);

            // for Debug
            // echo $e->getMessage();
        }

        exit;
        
    }

    //============= Final Confirmation response save and update in table (after batch Initial api)================
    if($action=="save_canara_bank_response"){
        
        $pay_details   = json_decode($_POST['pay_details'], true);
        $BatchRequestID     = $pay_details['BatchRequestID'] ?? null;
        $ExternalReferenceNo = $pay_details['ExternalReferenceNo'] ?? null;

        //---Bank details ---
        $bank_response = json_decode($_POST['bank_response'], true);
        //----------Bank Common Response 
        $result    = $bank_response['result'] ?? '';  //-- show 1, 2 or 0 
        $status    = $bank_response['status'] ?? '';   //-- show sucess or fail
        $message   = mysqli_real_escape_string($con, $bank_response['message'] ?? '' );
        $httpCode  = $bank_response['http_code'] ?? '';
        $apiResult = $bank_response['api_result'] ?? '';
        
        //----------Success Response 
        $referenceNumber  = $bank_response['referenceNumber'] ?? '';
        $BatchRequestID_initiation = $bank_response['BatchRequestID_initiation'] ?? '';
        $batchReferenceNo   = $bank_response['batchReferenceNo'] ?? '';
        $TRANSACTION_REF_NO = $bank_response['TRANSACTION_REF_NO'] ?? '';
        
        //----------Failure Response through Canara Bank
        $bankStatusCode = $bank_response['bank_status_code'] ?? '';
        
        $rawResponse = $bank_response['raw'] ?? []; //--bank raw response
        $bankStatus = $rawResponse['Status'] ?? '';  // Only for payment cancellation through Canara Bank.
        $bankDesc   = $rawResponse['Desc'] ?? '';
        
        $status_code = ($result == 2) ? $bankStatusCode : $status;
        // Complete Bank Response
        //$rawResponseJson    = mysqli_real_escape_string($con, json_encode($rawResponse, JSON_UNESCAPED_UNICODE));
        $all_api_response = mysqli_real_escape_string($con, json_encode($bank_response, JSON_UNESCAPED_UNICODE));
        
        $successCount = 0;
        mysqli_begin_transaction($con);

        try {
            foreach ($pay_details['details'] as $row) {
                $insert_id  = $row['insert_id'];
                $recordid   = $row['recordid'];
                $req_number = $row['req_number'];

                //---------------- UPDATE ----------------//
                //$updateSql = "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '".$TRANSACTION_REF_NO."', `pending_code` = '".$statuscode."', `pending_status` = '".$statusdesc."', `last_updated` = '".$date."', `customer_refnum` = '".$customerrefnum."', `transaction_date` = '".$transaction_date."', `makerid` = '".$MakerId."', `checkid` = '".$CheckerId."' WHERE `id` = '".$insert_id."' AND `request_num` = '".$recordid."' ";
                                
                $updateSql = "UPDATE `fin_online_payment_details` SET `pending_status`='$status', `pending_code`='$httpCode', `transaction_date`='$request_date', `IBLRefNo`='$TRANSACTION_REF_NO', `last_updated`='$created_on', `status_code`='$status_code', `status_description`='$message', `bankRef`='$batchReferenceNo', `type_of`='2' WHERE `id` = '$insert_id' AND `request_num` = '$recordid' ";

                if (!mysqli_query($con, $updateSql)) {
                    throw new Exception(mysqli_error($con));
                }
                
                //---------------- INSERT ----------------//
                $insertSql = "INSERT INTO `fin_online_payment_details_canara`(`onlinepay_id`, `BatchRequestID`, `ExternalReferenceNo`, `batchReferenceNo`, `referenceNumber`, `TRANSACTION_REF_NO`, `rdesc`, `Status`, `status_code`, `all_api_response`, `created_by`, `created_at`, `type`) VALUES ('$insert_id','$BatchRequestID','$ExternalReferenceNo','$batchReferenceNo','$referenceNumber','$TRANSACTION_REF_NO','$message','$status','$status_code','$all_api_response','$session_id','$created_on','1')";

                if (!mysqli_query($con, $insertSql)) {
                    throw new Exception(mysqli_error($con));
                }
            }

            mysqli_commit($con);
            echo json_encode([
                'result_data'  => 1,
                'message_data' => 'Bank response saved successfully.'
            ]);

        } catch (Exception $e) {
            mysqli_rollback($con);
            echo json_encode([
                'result_data'  => 0,
                'message_data' => $e->getMessage()
            ]);
        }
        exit;
    }


?>