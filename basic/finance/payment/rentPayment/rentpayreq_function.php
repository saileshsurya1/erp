<?php require_once('../../../auth.php');
      require_once('../../../config.php');
      include('../../../workflownotif.php');
      include('../../../approvalmatrixfunction.php');
 ?>
<?php
  //For approve action

if ($_POST['action'] == 'approved') {
    $rowid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $payreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = mysqli_real_escape_string($con,$_POST['reqaprvlmsg']);
    $requestfor = $_POST['requestfor'];

    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['request_amount'];

    $main_table = "fin_all_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $approve = "payreq_status";
    $refidcol = "payreqid"; // parent id coulmn name in approval details table
    $approvercol ="stat_msg_by";// approved by column name in approval details table

    $resultdatas = getapprovaldetails($con,$menuid,$stageno,$request_amount,$payreqid,$status,$details_table,$refidcol,$approvercol,$approve);

    $nstatus = $resultdatas[0];//status  for main table
    $custage = $resultdatas[1];// stage no for main table
    $apstatus = $resultdatas[2];//status for history table
    $remark = $resultdatas[3];//remark for history table
    $apprvstageno = $resultdatas[4];//stage no for history table

    $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage` = '" . $custage . "',`payreq_status`='" . $nstatus . "' WHERE `pay_request_id`='" . $payreqid . "'");

    if ($updstat) {
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $payreqid . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        // update query for emergencypay
        $emergency_pay = $requestrecord->emergency_pay;
        //Due to online payment it is commented on 20-09-2025
        // if($emergency_pay == 1){
        //     $banking_st_update = mysqli_query($con, "INSERT INTO fin_all_payment_finapprv(req_type,payreq_id,stg_no,bank_id,apprv_by,apprv_msg,reqstfor,created_on) VALUES ('1','$payreqid','$apprvstageno','','$stat_msg_by','Emergency payment','$requestfor','$created_on')");
        //     if($banking_st_update){
        //         $bank_sts_update = mysqli_query($con, "UPDATE fin_all_pay_request SET bank_payment_sts='1' WHERE pay_request_id='$payreqid'");
        //     }
        // }
        $final_req_amt = $requestrecord->payreq_amt;
        $requestid = $requestrecord->payreq_by_id;
        $paystatus = $requestrecord->payreq_status;
        $reqst_num = $requestrecord->pr_num;
        if ($paystatus == '1') {
            $updpayreq = mysqli_query($con, "UPDATE `fin_payment_request` SET `final_approved_date` = '" . $created_on . "' WHERE `id`='" . $payreqid . "'");
            $notificationmsg = "Payment Request for Rent having Request No. "  .$reqst_num . " Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $rowid, "Payment Request", '', '', $requestid, "finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php", '');
        } elseif ($paystatus == '2') {
            $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $requestid);

            $employeeid = getapprover($con, $menuid, $apprvstageno, $paystatus, '', '', $deptid, $final_req_amt, $requestid);
            $notificationmsg = "Payment Request for Rent having Request No. "  .$reqst_num . " Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $employeeid, "finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php", '');
        }
        $detailssql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`) VALUES ('$payreqid', '$rowid', '$reqaprvlmsg', '$apprvstageno','$remark','$apstatus','$stat_msg_by', '$created_on','$ipaddress')");

        if ($detailssql) {
            echo 1;
        }
    }
}

//For reject action
if ($_POST['action'] == 'reject') {
    $payreqid = $_POST['rowid'];
    $allpayreqid = $_POST['payrequestid'];
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $requestfor = $_POST['requestfor'];

    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno'];
    $status = $_POST['status'];
    $request_amount = $_POST['request_amount'];

    $payreq_status = 6;

    $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `pay_request_id`='$allpayreqid'");

    if ($fnlstat) {
        mysqli_query($con, " INSERT INTO `fin_payreq_aprvl_msg`  (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`) VALUES  ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$stageno', 'Reject', '$payreq_status', '$stat_msg_by', '$created_on', '$ipaddress') ");

        $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$stat_msg_by'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname;

        $requestbydtls = mysqli_query($con, "SELECT payreq_by_id, pr_num, payreq_amt FROM `fin_all_pay_request` WHERE `pay_request_id`='$allpayreqid'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id;
        $reqst_num = $requestby->pr_num;

        // Reverse rent EMI adjustments
        $sqlFetch3 = mysqli_query($con, "SELECT rnt_code, rent_emi_code, rate FROM fin_payment_request_rent_details WHERE payreq_id = '$allpayreqid'");
        while ($row = mysqli_fetch_assoc($sqlFetch3)) {
            $rnt_code = $row['rnt_code'];
            $rent_emi_code = $row['rent_emi_code'];
            $rate = $row['rate'];

            $sqlForDetis = mysqli_query($con, "SELECT id, paid_Amount, tot_EMI_Value  FROM rent_emi_details  WHERE rent_emi_code = '$rent_emi_code' AND rent_code = '$rnt_code'");
            while ($row2 = mysqli_fetch_assoc($sqlForDetis)) {
                $EmiId = $row2['id'];
                $tot_EMI_Value = $row2['tot_EMI_Value'];
                $paid_Amount = $row2['paid_Amount'];

                $paidAmountLatest = $paid_Amount - $rate;
                $emi_Status = ($paidAmountLatest == 0) ? 0 : (($paidAmountLatest < $tot_EMI_Value) ? 2 : 3);
                $latestEmiBalance = $tot_EMI_Value - $paidAmountLatest;

                mysqli_query($con, "UPDATE rent_emi_details SET paid_Amount = '$paidAmountLatest', emi_blnce = '$latestEmiBalance', emi_Status = '$emi_Status' WHERE id = '$EmiId' ");
            }
        }

        // Update other related tables
        mysqli_query($con, "UPDATE `fin_payment_request_rent` SET `status`='6' WHERE `payreq_id`='$allpayreqid'");
        mysqli_query($con, "UPDATE `fin_payment_request_rent_details` SET `status`='6' WHERE `payreq_id`='$allpayreqid'");

        // Notification
        $notificationmsg = "Payment Request for Rent having Request No. $reqst_num Amount: Rs. {$requestby->payreq_amt} is Rejected by $empname";
        sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
    }

    echo 1;
}


//For recheck action
if ($_POST['action'] == 'recheck') {
    $payreqid = $_POST['rowid']; //row id
    $allpayreqid = $_POST['payrequestid']; //request id
    $reqaprvlmsg = mysqli_real_escape_string($con,$_POST['reqaprvlmsg']);
    $requestfor = $_POST['requestfor'];

    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['request_amount'];

    $payreq_status = 3;

    $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='3' WHERE `pay_request_id`='$allpayreqid'");
    if ($fnlstat) {
        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$stageno','Recheck','$payreq_status','$stat_msg_by', '$created_on','$ipaddress')");
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='" . $allpayreqid . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        $reqst_num = $requestby->pr_num;
        /*notification */
            $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_rent` SET `status`='3' WHERE `payreq_id`='" . $allpayreqid . "'");
            $notificationmsg = "Payment Request for Rent having Request No. "  .$reqst_num . " Amount: RS " . $requestby->payreq_amt . " is Rechecked by " . $empname;
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        /*notification */
    }
    echo 1;
}

//For Hold action
if ($_POST['action'] == 'hold') {
    $payreqid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $allpayreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = mysqli_real_escape_string($con,$_POST['reqaprvlmsg']);
    $requestfor = $_POST['requestfor'];
    $hold_days = $_POST['holdDays'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['request_amount'];
    
    $payreq_status = 4;
    
    $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='4' WHERE `pay_request_id`='" . $allpayreqid . "'");
    if ($fnlstat) {
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`,`hold_days`,`hold_end_date`, `created_on`,`ipaddress`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$stageno','Hold','$payreq_status','$stat_msg_by','$hold_days','$hold_end_date', '$created_on','$ipaddress')");
        $transporterdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '" . $allpayreqid . "' AND `payreq_status` = '4'");
        $final_req = mysqli_fetch_object($transporterdetails);
        $last_id = $final_req->payreqid;
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='" . $final_req->stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='" . $allpayreqid . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        $reqst_num = $requestby->pr_num;
        /*notification */
            $notificationmsg = "Payment Request for Rent having Request No. "  .$reqst_num . " Amount: RS " . $requestby->payreq_amt . " is Hold by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Payment Request", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        /*notification */
    }
    echo 1;
}

//for release action
if ($_POST['action'] == 'release') {
    $rowid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $payreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = mysqli_real_escape_string($con,$_POST['reqaprvlmsg']);
    $requestfor = $_POST['requestfor'];

    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['request_amount'];


    $main_table = "fin_all_pay_request";
    $details_table = "fin_payreq_aprvl_msg";
    $approve = "payreq_status";
    $refidcol = "payreqid"; // parent id coulmn name in approval details table
    $approvercol ="stat_msg_by";// approved by column name in approval details table

    if($stageno == 0){
        $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage` = '" . $stageno . "',`payreq_status`='0' WHERE `pay_request_id`='" . $payreqid . "'");
    }else{
        $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='2' WHERE `pay_request_id`='" . $payreqid . "'");
    }

    if ($updstat) {
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $payreqid . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $final_req_amt = $requestrecord->payreq_amt;
        $requestid = $requestrecord->payreq_by_id;
        $paystatus = $requestrecord->payreq_status;
        $reqst_num = $requestrecord->pr_num;
        if ($paystatus == '1') {
            $notificationmsg = "Payment Request for Rent having Request No. "  .$reqst_num . " Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestid, "finance/payment/mngmypayreq.php", '');
        } elseif ($paystatus == '2' || $paystatus == '0') {
            // $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
            // $menuid = getMenuById($con, $url);
            // $deptid = getdeptid($con, $requestid);
            // $employeeid = getapprover($con, $menuid, $stageno, $paystatus, '', '', $deptid, $final_req_amt, $requestid);
            $notificationmsg = "Payment Request for Rent having Request No. "  .$reqst_num . " Amount of: RS " . $final_req_amt . " Release By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $requestid, "finance/payment/mngmypayreq.php", '');
        }
        $detailssql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`) VALUES ('$payreqid', '$rowid', '$reqaprvlmsg', '$stageno','Release','95','$stat_msg_by', '$created_on','$ipaddress')");
        if ($detailssql) {
            $expnmsg_sql=  "UPDATE $details_table SET payreq_status ='96'  WHERE payreqid = '".$payreqid."' AND payreq_status= '4' ";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            echo 1;
        }
    }
}
?>