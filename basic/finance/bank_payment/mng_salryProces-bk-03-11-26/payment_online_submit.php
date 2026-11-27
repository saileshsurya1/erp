<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include('payfunction.php');
    date_default_timezone_set("Asia/Calcutta"); //- for time zone
    
    $session_id = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s'); 

    $payload    = json_decode($_POST['pay_details'], true);
    
    $action     = $payload['action'];
    $data = array();
    if($action=='payment_onlineSubmit' && $payload['mode'] == 'online'){
        $orgId         = $payload['orgId'] ?? null;
        $debit_bankname= $payload['debit_bankname'] ?? null;
        $debitaccount  = $payload['debitaccount'] ?? null;
        $transfer_type = $payload['transfer_type'] ?? null;
        $tablename     = $payload['tablename'] ?? null;   //---hr_employee_salary_report table
        $modulename    = $payload['modulename'] ?? null;
        $mode          = $payload['mode'] ?? null;  // online payment mode
        $remarks       = $payload['remarks'] ?? null;
        $min_amt       = $payload['min_amt'] ?? null;
        $max_amt       = $payload['max_amt'] ?? null;

        $details       = $payload['details'] ?? [];
        //print_r($details); exit;
        if($debitaccount == '259692205054' || $debitaccount == '650014140074' || $debitaccount == '650014137098'){
            //$customer_id = $payload['customerid'];
            $customer_id = '53036446';
        }else{
            $customer_id = '0';
        }

        $request_for   = 'HR';
        $req_type      = "3";
        $insertIds     = []; // Array to collect all inserted IDs

        foreach ($details as $payment) {
            $paymentid      = $payment['main_reqId']; //--id of this table hr_employee_salary_report
            $emp_id         = $payment['emp_id'];
            $emp_fullname   = $payment['emp_fullname'];
            $request_amount = $payment['net_pay'];
            $benecode       = $payment['benecode'];
            $account_number = $payment['account_number'];
            $bank_name      = $payment['bank_name'];
            $ifsc           = $payment['ifsc'];
            $branch_name    = $payment['branch_name'];
            $subtype        = $payment['subtype'];
            $recorddetails  = mysqli_query($con, "SELECT x.req_id,x.net_pay,x.id,x.unique_id FROM `".$tablename."` x  WHERE x.`id`='".$paymentid."'");
            $recorddata     = mysqli_fetch_object($recorddetails);

            $request_by   = $session_id;
            $req_no       = $recorddata->req_id;
            //--get request date
            $req_d        = mysqli_query($con, "SELECT `created_on` FROM `hr_employee_salary_processing` WHERE `id`='$recorddata->unique_id'");
            $ftch_req_d   = mysqli_fetch_object($req_d);
            $request_date = $ftch_req_d->created_on;

            $splrinqr = mysqli_query($con, "INSERT INTO `fin_online_payment_details`(`request_num`, `request_number`, `request_for`, `request_date`, `request_amount`, `request_by`, `bene_ficiary_name`, `bene_ficiary_account_number`, `bene_ficiary_IFSC_code`, `debit_account`, `customer_id`, `customer_refnum`, `organisation_id`, `pending_status`, `pending_code`, `transaction_date`, `IBLRefNo`, `last_updated`, `makerid`, `checkid`, `payment_mode`, `mode_of_payment`, `status_code`, `status_description`, `benecode`, `payment_by`,`remark`) VALUES ('$paymentid','$req_no','$request_for','$request_date','$request_amount','$request_by','$emp_fullname','$account_number','$ifsc','$debitaccount','$customer_id','','$orgId','','','','','','','','$transfer_type','$mode','','','$benecode','$session_id','$remarks')");

            if($splrinqr){
                $lastinsertid = mysqli_insert_id($con);
                $updateStatus = mysqli_query($con, "UPDATE `hr_employee_salary_report` SET `payment_status`='2' WHERE `id`='".$paymentid."'");
                
                // ---- Insert into approval trail ----
                $trail_entry = mysqli_query($con, "INSERT INTO `fin_all_payment_finapprv` (`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`,`reqstfor`,`created_on`) VALUES ('$req_type','$req_no','','$debit_bankname','$session_id','Online payment for Demant Account ($debitaccount)','$reqfor','$created_on')"); // insert into history table

                if ($updateStatus && $trail_entry) {
                    //$insertIds[] = $lastinsertid;
                    $insertDetails[] = [
                                'insert_id'        => $lastinsertid,
                                'payment_id'       => $paymentid,
                                'req_no'           => $req_no,
                                'emp_id'           => $emp_id,
                                'emp_fullname'     => $emp_fullname, //--beneficiary name 
                                'amount'           => $request_amount,
                                'benecode'         => $benecode,
                                'to_account'       => $account_number, // which account credited 
                                'to_bank_name'     => $bank_name,      // which bank credited 
                                'to_ifsc'          => $ifsc,           // which bank credited 
                                'to_branch_name'   => $branch_name,    // which bank credited 
                                'to_subtype'       => $subtype
                                //- Global Payload Info 
                                /* 'org_id'           => $orgId,
                                'debit_bankname'   => $debit_bankname,
                                'debitaccount'     => $debitaccount,
                                'transfer_type'    => $transfer_type,
                                'tablename'        => $tablename,
                                'modulename'       => $modulename,
                                'mode'             => $mode,
                                'remarks'          => $remarks,
                                'min_amt'          => $min_amt,
                                'max_amt'          => $max_amt,
                                'created_on'       => $created_on,
                                'session_id'       => $session_id */
                            ];
                } 
            }
        }
        if (!empty($insertDetails)) {
            $data['result'] = '1';
            //$data['insertids'] = $insertIds; // return all inserted ids
            $data['inserted_records'] = $insertDetails; // return all inserted details
        } else {
            $data['result'] = '2';
            $data['message'] = 'No payments were inserted.';
        }

        echo json_encode($data);
    }
   
    if($_POST['mode'] == 'offline'){
        $rowid = $_POST['id'];
        $tablename = $_POST['table'];
        $recorddetails = mysqli_query($con, "SELECT * FROM `".$tablename."` WHERE `id`='".$rowid."'");
        $recorddata = mysqli_fetch_object($recorddetails);
        $reqfor = $_POST['requestfor'];
        $request_date = $recorddata->created_on;
        $request_amount = $toamount;
        $request_by = $recorddata->created_by;
        $req_for = $recorddata->req_for;
        $beneficiarydetails = mysqli_query($con,"SELECT x.`subtype`,x.`beneficiary_nm`,x.`account_no`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`swift_code`,x.`primry_ac_stus`,x.`apvl_status` FROM `fin_beneficiary_accuntdtls` x WHERE x.`beneficiary_nm`='".$req_for."' AND x.`primry_ac_stus` = '1' AND x.`apvl_status`='4' ");
        $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
        $emp_fullname = getDtls($con,'fullname','mstr_emp','id',$beneficiarydtls->beneficiary_nm);
        $toaccnumber = $beneficiarydtls->account_no;
        $toifsc = $beneficiarydtls->toifsc;
        $toaccnumber = $beneficiarydtls->account_no;
        $mode = $_POST['mode'];
        $splrinqr = mysqli_query($con, "INSERT INTO `fin_online_payment_details` (`request_num`, `request_for`, `request_date`, `request_amount`, `request_by`, `bene_ficiary_name`, `bene_ficiary_account_number`,`bene_ficiary_IFSC_code`, `debit_account`, `customer_id`,`customer_refnum`,`organisation_id`, `pending_status`,`pending_code`,`IBLRefNo`,`last_updated`,`payment_mode`) VALUES ('$rowid','$reqfor','$request_date','$request_amount','$request_by','$emp_fullname', '$toaccnumber','$toifsc','', '','','', '', '','','','$mode')");
        if($splrinqr){
        $lastinsertid = mysqli_insert_id($con);
        $allpayupqr = mysqli_query($con, "UPDATE $tablename SET `payment_status`='1' WHERE `id`='".$rowid."'");
        if($allpayupqr){
            echo '1';
        }else{
            echo '2';
        } 
        }else{
        echo '2';
        }
    }
?>