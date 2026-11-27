<?php
    require_once __DIR__ . '/../../../../auth.php';
    require_once __DIR__ . '/../../../../config.php';
    require_once __DIR__ . '/../payfunction.php';
    date_default_timezone_set("Asia/Calcutta"); //- for time zone

    // error_reporting(E_ALL);
    // ini_set('display_errors', 1);
    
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
        $bene_ficiary_name  = $payload['beneficiaryName'] ?? ''; 
        $subtype        = $payload['subtype']  ?? ''; 
        // $finpay_ids        = $payload['finpay_ids']  ?? ''; 


// Response: Array
// (
//     [action] => update_status_details
//     [pay_details] => {"orgId":"4","debit_bankname":"47","debitaccount":"7413761290","customerid":"53036446","tablename":"fin_all_pay_request","modulename":"Supplier","total_toamount":"32.00","total_number":"2","mode":"online","details":[{"main_reqId":"211","emp_id":"1069","req_number":"S/PR16","emp_Name":"JANMJAYA BALASORE","request_for":"Supplier","beneficiaryName":"JANMJAYA BALASORE","requestamount":"2.00","account_type":"Domestic","benecode":"ERP00370531069","account_number":"9876543210123","bank_name":"hjfjk","ifsc":"SJHJFJKFY","branch_name":"jfjjhh","subtype":null,"finpay_ids":"388,209","transfer_type":"NEFT","min_amt":0,"max_amt":40000},{"main_reqId":"356","emp_id":"1069","req_number":"SPR/38846","emp_Name":"JANMJAYA BALASORE","request_for":"Supplier","beneficiaryName":"JANMJAYA BALASORE","requestamount":"30.00","account_type":"Domestic","benecode":"ERP00370531069","account_number":"9876543210123","bank_name":"hjfjk","ifsc":"SJHJFJKFY","branch_name":"jfjjhh","subtype":null,"finpay_ids":"388,209","transfer_type":"NEFT","min_amt":0,"max_amt":40000}],"remarks":"tetstststts"}


        // print_r($_POST); die();
        $remarks        = mysqli_real_escape_string($con, $payload['remarks'] ?? '');
        
        $details         = $payload['details'] ?? [];

        if (empty($details)) {
            echo json_encode(['result' => '2', 'message' => 'No details provided']);
            exit;
        }

        // Selected IDs
        $ids = array_column($details, 'main_reqId');
        $finpay_ids = array_column($details, 'finpay_ids');
        $ids = array_map('intval', $ids);
        if (empty($ids)) {
            echo json_encode(['result'  => '2','message' => 'No valid IDs found']);
            exit;
        }
        $idList = implode(',', $ids);
        $finpay_ids_List = implode(',', $finpay_ids);
        $expectedCount = count($ids);

        $req_type      = "2"; //--for 2- expense
        $insertDetails = []; // Array to collect all inserted IDs
        mysqli_begin_transaction($con);
        try {

            // $updateStatus = mysqli_query($con, "UPDATE `$tablename` SET `payment_status` = '2' WHERE `pay_request_id` IN ($idList)" ); 
             $updateStatus = mysqli_query($con, "UPDATE `$tablename` SET `payment_status`='2' WHERE `pay_request_id` IN ($idList) AND `id` IN ($finpay_ids_List) AND `request_for`='$request_for'" ); 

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
                
                $emp_id         = $row['emp_id']  ?? '';
                $min_amt        = $row['min_amt']  ?? '';
                $max_amt        = $row['max_amt']  ?? '';

                $bene_ficiary_account_number= $row['account_number'] ?? '';
                $bene_ficiary_IFSC_code     = $row['ifsc'] ?? '';
                
                $bene_bank_name             = $row['bank_name'] ?? '';
                $bene_branch_name           = $row['branch_name'] ?? '';
                $bene_ficiary_name          = $row['beneficiaryName'] ?? ''; 
                $subtype        = $row['subtype']  ?? ''; 

                $req_d        = mysqli_query($con, "SELECT `reqbyid`,`payreqdt` FROM `fin_payment_request` WHERE `id`='$payment_id'");
                $ftch_req_d   = mysqli_fetch_object($req_d);
                $request_date = $ftch_req_d->payreqdt;
                $request_by   = $ftch_req_d->reqbyid;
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