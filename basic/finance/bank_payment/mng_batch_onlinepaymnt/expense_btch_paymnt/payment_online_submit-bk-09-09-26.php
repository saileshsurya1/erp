<?php
    require_once __DIR__ . '/../../../../auth.php';
    require_once __DIR__ . '/../../../../config.php';
    require_once __DIR__ . '/../payfunction.php';
    date_default_timezone_set("Asia/Calcutta"); //- for time zone

    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    $session_id = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s'); 
    $request_date= date('Y-m-d'); 
    $action     = $_REQUEST['action'];

    header('Content-Type: application/json');
    ///======For Update only main table payment_status 2=========
    if($action=="update_status_details"){
        $payload       = json_decode($_POST['pay_details'], true);
        $orgId         = $payload['orgId'] ?? null;
        $debit_bankname= $payload['debit_bankname'] ?? null;
        $debitaccount  = $payload['debitaccount'] ?? null;
        $transfer_type = $payload['transfer_type'] ?? null;
        //---it come dynamic depend on modulename and tablename like(EXPENSE, main table-exp_payment_request)
        $tablename     = $payload['tablename'] ?? null;   
        $request_for   = $payload['modulename'] ?? null; //--request_for 
        $mode          = $payload['mode'] ?? null;  // online payment mode
        $total_toamount= $payload['total_toamount'] ?? null;  
        $total_num_recrd = $payload['total_number'] ?? null; 
        $remarks        = mysqli_real_escape_string($con, $payload['remarks'] ?? '');
        
        $details         = $payload['details'] ?? [];

        if (empty($details)) {
            echo json_encode(['result' => '2', 'message' => 'No details provided']);
            exit;
        }

        // Selected IDs
        $ids = array_column($details, 'main_reqId');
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

            $updateStatus = mysqli_query($con, "UPDATE `$tablename` SET `payment_status` = '2' WHERE `id` IN ($idList)" ); 
            // Query fail
            if (!$updateStatus) {
                throw new Exception(mysqli_error($con));
            }
            // all rows update or not 
            if (mysqli_affected_rows($con) != $expectedCount) {
                throw new Exception('Some records were not updated.');
            }

            foreach ($details as $row) {
                $payment_id     = $row['main_reqId'] ?? ''; //--id of this table exp_payment_request dynamic
                $req_number     = $row['req_number'] ?? ''; 
                $benecode       = $row['benecode']  ?? '';
                $reqamnt        = $row['requestamount']  ?? 0;
                $request_amount = number_format($reqamnt, 2, '.', ''); 
                $transfer_type  = $row['transfer_type']  ?? '';
                $subtype        = $row['subtype']  ?? '';
                $emp_id         = $row['emp_id']  ?? '';
                $min_amt        = $row['min_amt']  ?? '';
                $max_amt        = $row['max_amt']  ?? '';

                $bene_ficiary_account_number= $row['account_number'] ?? '';
                $bene_ficiary_IFSC_code     = $row['ifsc'] ?? '';
                $bene_ficiary_name          = $row['benifisryNm'] ?? '';
                $bene_bank_name             = $row['bank_name'] ?? '';
                $bene_branch_name           = $row['branch_name'] ?? '';

                $req_d        = mysqli_query($con, "SELECT `created_by`,`req_time` FROM `$tablename` WHERE `id`='$payment_id'");
                $ftch_req_d   = mysqli_fetch_object($req_d);
                $request_date = $ftch_req_d->req_time;
                $request_by   = $ftch_req_d->created_by;
                $type_of      = '2';
                
                $sql = mysqli_query($con, "INSERT INTO `fin_online_payment_details`(`request_num`, `request_number`, `request_for`, `request_date`, `request_amount`, `request_by`, `bene_ficiary_name`, `bene_ficiary_account_number`, `bene_ficiary_IFSC_code`, `debit_account`, `customer_id`, `customer_refnum`, `organisation_id`, `pending_status`, `pending_code`, `transaction_date`, `IBLRefNo`, `last_updated`, `makerid`, `checkid`, `payment_mode`, `mode_of_payment`, `status_code`, `status_description`, `benecode`, `payment_by`,`remark`,`type_of`) VALUES ('$payment_id','$req_number','$request_for','$request_date','$request_amount','$request_by','$bene_ficiary_name','$bene_ficiary_account_number','$bene_ficiary_IFSC_code','$debitaccount','','','$orgId','','','','','','','','$transfer_type','$mode','','','$benecode','$session_id','$remarks','$type_of')");
                
                if (!$sql) {
                    throw new Exception(mysqli_error($con));
                }

                $lastinsertid = mysqli_insert_id($con);

                // ---- Insert into approval trail ----
                $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('$req_type','$payment_id','','$debit_bankname','$session_id','Online payment for Demant Account ($debitaccount)','$request_for','$created_on')"); // insert into history table

                if (!$trail_entry) {
                    throw new Exception(mysqli_error($con));
                }

                $insertDetails[] = [
                    'insert_id'        => $lastinsertid,
                    'payment_id'       => $payment_id,
                    'req_number'       => $req_number,
                    'emp_id'           => $emp_id,
                    'bene_ficiary_name'=> $bene_ficiary_name, //--beneficiary name 
                    'requestamount'    => $request_amount,
                    'benecode'         => $benecode,
                    'to_account'       => $bene_ficiary_account_number, // which account credited 
                    'to_bank_name'     => $bene_bank_name,      // which bank credited 
                    'to_ifsc'          => $bene_ficiary_IFSC_code,           // which bank credited 
                    'to_branch_name'   => $bene_branch_name,    // which bank credited 
                    'to_subtype'       => $subtype,
                    'transfer_type'    => $transfer_type,
                    'min_amt'          => $min_amt,
                    'max_amt'          => $max_amt
                ];
            }

            /* $updateStatus = mysqli_query($con, "UPDATE `$tablename` SET `payment_status` = '2' WHERE `id` IN ($idList)" ); 
            // Query fail
            if (!$updateStatus) {
                throw new Exception(mysqli_error($con));
            }
            // all rows update or not 
            if (mysqli_affected_rows($con) != $expectedCount) {
                throw new Exception('Some records were not updated.');
            } */

            mysqli_commit($con);

            echo json_encode(['result' => '1', 'message' => 'Status updated successfully','insertDetails' => $insertDetails]);

        } catch (Exception $e) {
            // Rollback
            mysqli_rollback($con);
            echo json_encode(['result' => '2', 'message' => 'Status update failed']);

            // for Debug
            // echo $e->getMessage();
        }

        exit;
        
    }


?>