<?php
    require_once __DIR__ . '/../../../../auth.php';
    require_once __DIR__ . '/../../../../config.php';
    require_once __DIR__ . '/../payfunction.php';
    date_default_timezone_set("Asia/Calcutta"); //- for time zone

    // error_reporting(E_ALL);
    // ini_set('display_errors', 1);
    //--this line get any type of error in database it send it catch 
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    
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
        $modulename    = $payload['modulename'] ?? null; //--request_for 
        $request_for   = $payload['modulename'] ?? null; //--request_for 
        //$request_for   = $payload['modulename'] ?? null; //--request_for 
        $mode          = $payload['mode'] ?? null;  // online payment mode
        $total_toamount= $payload['total_toamount'] ?? null;  
        $total_num_recrd = $payload['total_number'] ?? null; 
        $remarks  = mysqli_real_escape_string($con, $payload['remarks'] ?? '');
        
        $details  = $payload['details'] ?? [];

        if (empty($details)) {
            echo json_encode(['result' => '2', 'message' => 'No details provided']);
            exit;
        }
        
        //-- for single / aur multiple check
        if (isset($details['main_reqId']) || !isset($details[0])) {
            $details = [$details];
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
        
        $type_of      = '2'; //--Batch Canara Bank 
        $insertDetails = []; // Array to collect all inserted IDs
        mysqli_begin_transaction($con);
        try {
            // Module or Request type wise column name define 
            $moduleConfig = [
                'HR'                 => ['id_col' => 'id',             'status_col' => 'payment_status'],
                'Arrear_Assignment'  => ['id_col' => 'id',             'status_col' => 'payment_status'],
                'finance'            => ['id_col' => 'pay_request_id', 'status_col' => 'payment_status'], 
                'expense'            => ['id_col' => 'id',             'status_col' => 'payment_status'],
                'Expense'            => ['id_col' => 'id',             'status_col' => 'payment_status'],
                'rent'               => ['id_col' => 'id',             'status_col' => 'payment_status'],   
                'operator'           => ['id_col' => 'id',             'status_col' => 'payment_status'],
                'salary_advance'     => ['id_col' => 'id',             'status_col' => 'payment_status'],  
            ];

            //---- Check Module Name valid OR not
            if (!array_key_exists($modulename, $moduleConfig)) {
                throw new Exception("Invalid module name: " . htmlspecialchars($modulename));
            }

            //  pick Respective columns
            $columnName    = $moduleConfig[$modulename]['id_col'];
            $status_column = $moduleConfig[$modulename]['status_col'];

            //-- Update query
            $updateStatus = mysqli_query($con, "UPDATE `$tablename` SET `$status_column` = '2' WHERE `$columnName` IN ($idList)");

            if (!$updateStatus) {
                throw new Exception(mysqli_error($con));
            }
            
            // all rows update or not 
            if (mysqli_affected_rows($con) != $expectedCount) {
                throw new Exception('Some records were not updated.');
            }
            // if (mysqli_affected_rows($con) < 0) {
            //     throw new Exception('Database error during update.');
            // }
            //-------- OLD CODE FOR update ONLY Expense ---------------
            /* $updateStatus = mysqli_query($con, "UPDATE `fin_online_payment_details` SET `batch_num`='$BatchRequestID', `external_ref_no`='$ExternalReferenceNo' WHERE `id` IN ($idList)" ); 
            // Query fail
            if (!$updateStatus) {
                throw new Exception(mysqli_error($con));
            }
            // all rows update or not 
            if (mysqli_affected_rows($con) != $expectedCount) {
                throw new Exception('Some records were not updated.');
            } */
            //-------- OLD CODE FOR update ONLY Expense  ---------------

            foreach ($details as $row) {
                $reqfor         = '';
                $req_type       = '';
                $payment_id     = $row['main_reqId'] ?? ''; //--id of this main table request (like exp_payment_request primary id dynamic)
                $req_number     = mysqli_real_escape_string($con, $row['req_number'] ?? '');
                $benecode       = mysqli_real_escape_string($con, $row['benecode'] ?? '');
                $reqamnt        = mysqli_real_escape_string($con,$row['requestamount']  ?? 0);
                $request_amount = number_format($reqamnt, 2, '.', ''); 
                $transfer_type  = mysqli_real_escape_string($con, $row['transfer_type'] ?? '');
                $subtype        = mysqli_real_escape_string($con, $row['subtype'] ?? '');//--Sub Type Id 
                $emp_id         = mysqli_real_escape_string($con, $row['emp_id'] ?? '');//-- Bene Id
                $min_amt        = mysqli_real_escape_string($con, $row['min_amt'] ?? '');
                $max_amt        = mysqli_real_escape_string($con, $row['max_amt'] ?? '');
                $bene_ficiary_account_number= mysqli_real_escape_string($con, $row['account_number'] ?? '');
                $bene_ficiary_IFSC_code     = mysqli_real_escape_string($con, $row['ifsc'] ?? '');
                $bene_ficiary_name          = mysqli_real_escape_string($con, $row['benifisryNm'] ?? '');
                $bene_bank_name             = mysqli_real_escape_string($con, $row['bank_name'] ?? '');
                $bene_branch_name           = mysqli_real_escape_string($con, $row['branch_name'] ?? '');
                
                if($modulename == 'expense' || $modulename == 'Expense'){
                    $recorddetails        = mysqli_query($con, "SELECT `created_by`,`req_time`,`created_on`,`req_no` FROM `$tablename` WHERE `id`='$payment_id'");
                    $recorddata    = $recorddetails ? mysqli_fetch_object($recorddetails) : null;
                    if (!$recorddata) { throw new Exception("Expense record not found: $payment_id"); }

                    $req_no       =  $recorddata->req_no;
                    //$request_date = $ftch_req_d->req_time;
                    $request_date = explode(' ', $recorddata->created_on)[0];
                    $request_by   = $recorddata->created_by;
                    $reqfor       = 'Expense';
                    $req_type     = "2"; //--for 2- expense
                } 
                //==========finance Related
                else if($modulename == 'finance'){
                    $recorddetails = mysqli_query($con, "SELECT request_for, payreq_by_id, payreq_dt, pr_num FROM `".$tablename."` WHERE `pay_request_id`='".$payment_id."'");
                    $recorddata    = $recorddetails ? mysqli_fetch_object($recorddetails) : null;
                    if (!$recorddata) { throw new Exception("Finance record not found: $payment_id"); }

                    $reqfor         = $recorddata->request_for;
                    $pay_request_id = $recorddata->pay_request_id;
                    $request_date   = $recorddata->payreq_dt;
                    $request_by     = $recorddata->payreq_by_id;
                    $req_no         = $recorddata->pr_num;
                    $req_type       = "1"; //--for 1- Finance
                }
                //========== Rent Related
                else if ($modulename == 'rent'){
                    $recorddetails = mysqli_query($con, "SELECT a.payreq_by_id,a.payreq_dt,a.pr_num,x.rnt_rqst_num FROM `".$tablename."` x LEFT JOIN fin_all_pay_request a ON (a.pay_request_id = x.payreq_id) WHERE x.`id`='".$payment_id."'");
                    $recorddata    = $recorddetails ? mysqli_fetch_object($recorddetails) : null;
                    if (!$recorddata) { throw new Exception("Rent record not found: $payment_id"); }

                    $reqfor         = 'Rent';
                    $pay_request_id = $payment_id;
                    $request_date   = $recorddata->payreq_dt;
                    $request_by     = $recorddata->payreq_by_id;
                    $req_no         = $recorddata->rnt_rqst_num;
                    $req_type       = "1"; //--for 2- Rent
                } 
                //========== HR Related
                else if ($modulename == 'HR'){
                    //$recorddetails = mysqli_query($con, "SELECT x.req_id,x.net_pay,x.id FROM `".$tablename."` x  WHERE x.`id`='".$payment_id."'");
                    $recorddetails = mysqli_query($con, "SELECT x.req_id,x.net_pay,x.id,p.created_on FROM `".$tablename."` x INNER JOIN hr_employee_salary_processing p ON p.id = x.unique_id WHERE x.`id`='".$payment_id."'");
                    $recorddata    = $recorddetails ? mysqli_fetch_object($recorddetails) : null;
                    if (!$recorddata) { throw new Exception("HR record not found: $payment_id"); }

                    $reqfor = 'HR';
                    $pay_request_id = $payment_id;
                    $request_date = $recorddata->created_on;
                    //$request_amount = $recorddata->net_pay;
                    $request_by = '';
                    $req_no = $recorddata->req_id;
                    $req_type       = "3"; //--for 2- HR
                }
                //========== Arrear Assignment Related
                else if ($modulename == 'Arrear_Assignment'){
                    //$recorddetails = mysqli_query($con, "SELECT x.req_id,x.net_pay,x.id FROM `".$tablename."` x  WHERE x.`id`='".$payment_id."'");
                    $recorddetails = mysqli_query($con, "SELECT x.req_id,x.net_pay,x.id,p.created_on,p.created_by FROM `".$tablename."` x INNER JOIN hr_employee_salary_arrear_processing p ON p.id = x.unique_id WHERE x.`id`='".$payment_id."'");
                    $recorddata    = $recorddetails ? mysqli_fetch_object($recorddetails) : null;
                    if (!$recorddata) { throw new Exception("Arrear record not found: $payment_id"); }

                    $reqfor = 'Arrear_Assignment';
                    $pay_request_id = $payment_id;
                    $request_date = $recorddata->created_on;
                    //$request_amount = $recorddata->net_pay;
                    $request_by     = $recorddata->created_by;
                    $req_no         = $recorddata->req_id;
                    $req_type       = "4"; //--for 2- Arrear_Assignment
                }
                //========== Operator Related
                else if ($modulename == 'operator'){
                    $recorddetails = mysqli_query($con, "SELECT a.payreq_by_id,a.payreq_dt,a.pr_num,x.rqstno FROM `".$tablename."` x LEFT JOIN fin_all_pay_request a ON (a.pay_request_id = x.pay_request_id) WHERE x.`id`='".$payment_id."'");
                    $recorddata    = $recorddetails ? mysqli_fetch_object($recorddetails) : null;
                    if (!$recorddata) { throw new Exception("Operator record not found: $payment_id"); }

                    $reqfor = 'Operator';
                    $pay_request_id = $payment_id;
                    $request_date = $recorddata->payreq_dt;
                    $request_by   = $recorddata->payreq_by_id;
                    $req_no       = $recorddata->rqstno;
                    $req_type       = "1"; //--for 1- operator
                }
                //========== salary_advance Related
                else if ($modulename == 'salary_advance'){
                
                    $recorddetails = mysqli_query($con, "SELECT a.created_on,a.fullname_id,a.early_sal_req_id,a.esal_amount,b.esadv_id FROM `" . $tablename . "`a ,hr_earlysalary_emi_details b WHERE a.`id`='" . $payment_id . "' and a.early_sal_req_id=b.early_sal_req_id");
                    $recorddata    = $recorddetails ? mysqli_fetch_object($recorddetails) : null;
                    if (!$recorddata) { throw new Exception("Operator record not found: $payment_id"); }

                    $reqfor = 'salary_advance';
                    $pay_request_id = $payment_id;
                    $request_date = $recorddata->created_on;
                    $request_by   = $recorddata->fullname_id;
                    $req_no       = $recorddata->esadv_id;
                    $req_type       = "7"; //--for 7- operator
                }
                
                if ($req_number === null || trim((string)$req_number) === '') {
                    throw new Exception("Request number missing for ID: " . $payment_id);
                }

                if (empty($reqfor) || empty($req_type)) {
                    throw new Exception("Required module values missing (reqfor or req_type is blank) for ID: " . $payment_id);
                }
                
                $sql = mysqli_query($con, "INSERT INTO `fin_online_payment_details`(`request_num`, `request_number`, `request_for`, `request_date`, `request_amount`, `request_by`, `bene_ficiary_name`, `bene_ficiary_account_number`, `bene_ficiary_IFSC_code`, `debit_account`, `customer_id`, `customer_refnum`, `organisation_id`, `pending_status`, `pending_code`, `transaction_date`, `IBLRefNo`, `last_updated`, `makerid`, `checkid`, `payment_mode`, `mode_of_payment`, `status_code`, `status_description`, `benecode`, `payment_by`,`remark`,`type_of`) VALUES ('$payment_id','$req_number','$reqfor','$request_date','$request_amount','$request_by','$bene_ficiary_name','$bene_ficiary_account_number','$bene_ficiary_IFSC_code','$debitaccount','','','$orgId','','','','','','','','$transfer_type','$mode','','','$benecode','$session_id','$remarks','$type_of')");
                
                if (!$sql) {
                    throw new Exception(mysqli_error($con));
                }

                $lastinsertid = mysqli_insert_id($con);

                // ---- Insert into approval trail ----
                $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('$req_type','$payment_id','','$debit_bankname','$session_id','Online payment for Demant Account ($debitaccount)','$reqfor','$created_on')"); // insert into history table

                if (!$trail_entry) {
                    throw new Exception(mysqli_error($con));
                }

                $insertDetails[] = [
                    'insert_id'        => $lastinsertid,
                    'payment_id'       => $payment_id,
                    'req_number'       => $req_number,
                    'emp_id'           => $emp_id, //--Bene Id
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