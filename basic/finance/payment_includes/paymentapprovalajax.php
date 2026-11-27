<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

if ($_POST['action'] == 'approved') {
    $rowid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $payreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = $_POST['reqaprvlmsg'];
    $approvedstage = $_POST['approvedstage'];
    $ttlaprvstg = $_POST['totalstage'];
    $requestfor = $_POST['requestfor'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $currentstageno = $_POST['stageno']; // current stage
    $created_on = date('Y-m-d H:i:s');
    $parallel_stage =  $_POST['parallel_stage'];
    $parallel_approver_id = $_POST['parallel_approver_id'];
    $menuid = $_POST['menuid'];
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $maintablerecord = mysqli_query($con, "SELECT `id` FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $maintable = mysqli_fetch_object($maintablerecord);
    $parent_id = $maintable->id;
    if ($cashstatus == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT `stage_no` FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $currentstageno . "' ORDER BY stage_no ASC LIMIT 1");
        $num_rows = mysqli_num_rows($approval_sqrydtls);
        if ($num_rows > 0) {
            $getstage_details = mysqli_fetch_object($approval_sqrydtls);
            $appro_stage_no = $getstage_details->stage_no; // get approval stage number 
        } else {
            $appro_stage_no = '0';
        }
    } elseif ($cashstatus == '1') {
        //for cash range
    }
    if ($appro_stage_no == 0) {
        $payreq_status = 1;
        $updatestage = '11';
        $final_ap_date = mysqli_query($con, "UPDATE `fin_payment_request` SET `final_approved_date`='$created_on' WHERE `id`='$payreqid'");
    } else {
        $payreq_status = 2;
        $updatestage = $appro_stage_no;
    }
    $stage_remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no); // Get Dynamic Remark
    $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage` = '" . $updatestage . "',`payreq_status`='" . $payreq_status . "' WHERE `pay_request_id`='" . $payreqid . "'");
    if ($updstat) {
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $payreqid . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $final_req_amt = $requestrecord->payreq_amt;
        $requestid = $requestrecord->payreq_by_id;
        $paystatus = $requestrecord->payreq_status;
        if ($requestfor == 'Vendor') {
            //tds calculation 
            $tds_cent = mysqli_real_escape_string($con, $_POST['tds_cent']);
            $tds_val = mysqli_real_escape_string($con, $_POST['tds_val']);
            $payable_amt = mysqli_real_escape_string($con, $_POST['payable_amt']);
            $fnlamtqr = mysqli_query($con, "UPDATE `fin_payment_request_vendor_subprj` SET `tds_cent`='$tds_cent', `tds_val`='$tds_val', `payable_amt`='$payable_amt' WHERE `payreqid`='$payreqid'");
            //tds calculation 
        }

        if ($requestfor == 'Others') {
            if ($paystatus == '1') {
                /*$sql = mysqli_query($con, "SELECT `id`, `payreq_id`, `oreqnum`, `res_person`, `reqst_amt` FROM `fin_payment_request_others` WHERE payreq_id='" . $payreqid . "' LIMIT 1");
                while ($data = mysqli_fetch_object($sql)) {
                    $otherid = $data->id;
                    $payreq_id = $data->payreq_id;
                    $oreqnum = $data->oreqnum;
                    $res_person = $data->res_person;
                    $reqst_amt = $data->reqst_amt;
                    $sql39 = mysqli_query($con, "INSERT INTO `pfr`(`pr_num`,`res_person`, `fin_oth_req_id`, `amnt_asign`,`pfr_created_dt`,`status`) VALUES ('$oreqnum','$res_person','$otherid','$reqst_amt','$created_on','1')");
                }*/
                $_SESSION['query_OtherFetch'] = "SELECT id, payreq_id, oreqnum, res_person, reqst_amt FROM fin_payment_request_others WHERE payreq_id='" . $payreqid . "'"; 
                $sql = mysqli_query($con, "SELECT id, payreq_id, oreqnum, res_person, reqst_amt FROM fin_payment_request_others WHERE payreq_id='" . $payreqid . "'");
                while ($data = mysqli_fetch_object($sql)) {
                    $otherid = $data->id;
                    $payreq_id = $data->payreq_id;
                    $oreqnum = $data->oreqnum;
                    $res_person = $data->res_person;
                    $reqst_amt = $data->reqst_amt;

                    $sqlcheck = mysqli_query($con, "SELECT fin_oth_req_id FROM pfr WHERE fin_oth_req_id = '$otherid'");
                    $_SESSION['query_checking_Dulicacys'] = "SELECT fin_oth_req_id FROM pfr WHERE fin_oth_req_id = '$otherid'";
                    $row = mysqli_num_rows($sqlcheck);
                    if ($row == 0) {
                        $_SESSION['insert-query'] = "INSERT INTO pfr(pr_num, res_person, fin_oth_req_id, amnt_asign, pfr_created_dt, status) VALUES ('$oreqnum', '$res_person', '$otherid', '$reqst_amt', '$created_on', '1')";
                        $sql39 = mysqli_query($con, "INSERT INTO pfr(pr_num, res_person, fin_oth_req_id, amnt_asign, pfr_created_dt, status) VALUES ('$oreqnum', '$res_person', '$otherid', '$reqst_amt', '$created_on', '1')");
                    }
                }
            }
        }
        if ($paystatus == '1') {
            $notificationmsg = "Payment Request having Request Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $last_id, "Payment Request", '', '', $requestid, "finance/payment/mngmypayreq.php", '');
        } elseif ($paystatus == '2') {
            if ($requestfor == 'Vendor') {
                $url = 'finance/payapproval_vendor.php';
            } elseif ($requestfor == 'Supplier') {
                $url = 'finance/payapproval_supplier.php';
            } elseif ($requestfor == 'Test_supplier') {
                $url = 'finance/payapproval_supplier.php';
            } elseif ($requestfor == 'Transporter') {
                $url = 'finance/payapproval_transporter.php';
            } elseif ($requestfor == 'Rent') {
                $url = 'finance/payapproval_rent.php';
            } elseif ($requestfor == 'Others') {
                $url = 'finance/payapproval_others.php';
            } elseif ($requestfor == 'GST') {
                $url = 'finance/payapproval_gst.php';
            } elseif ($requestfor == 'Withdraw') {
                $url = 'finance/payapproval_withdraw.php';
            } elseif ($requestfor == 'Collection') {
                $url = 'finance/payapproval_collection.php';
            } elseif ($requestfor == 'Operator') {
                $url = 'finance/payapproval_operator.php';
            }
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $requestid);
            $employeeid = getapprover($con, $menuid, $appro_stage_no, $paystatus, '', '', $deptid, $final_req_amt, $requestid);
            $notificationmsg = "Payment Request having Request Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $employeeid, "$url", '');
        }
        $detailssql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`) VALUES ('$payreqid', '$rowid', '$reqaprvlmsg', '$currentstageno','$stage_remarks','$payreq_status','$stat_msg_by', '$created_on','$ipaddress')");
        if ($detailssql) {
            echo 1;
        }
    }
}

if ($_POST['action'] == 'hold') {
    $payreqid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $allpayreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = $_POST['reqaprvlmsg'];
    $approvedstage = $_POST['approvedstage'];
    $ttlaprvstg = $_POST['totalstage'];
    $requestfor = $_POST['requestfor'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $payreq_status = 4;
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='4' WHERE `pay_request_id`='" . $allpayreqid . "'");
    if ($fnlstat) {
        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$currentstageno','Hold','$payreq_status','$stat_msg_by', '$created_on','$ipaddress')");
        $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '" . $allpayreqid . "' AND `payreq_status` = '4'");
        $final_req = mysqli_fetch_object($supplierdetails);
        $last_id = $final_req->payreqid;
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='" . $final_req->stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='" . $allpayreqid . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        /*notification */
        if ($requestfor == "Supplier") {
            $notificationmsg = "Payment Request for Supplier having Request Amount: RS " . $requestby->payreq_amt . " is Hold by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Supplier", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        } elseif ($requestfor == "Test_supplier") {
            $notificationmsg = "Payment Request for Supplier having Request Amount: RS " . $requestby->payreq_amt . " is Hold by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Supplier", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        } elseif ($requestfor == "Vendor") {
            $notificationmsg = "Payment Request for Vendor having Request Amount: RS " . $requestby->payreq_amt . " is Hold by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Vendor", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        } elseif ($requestfor == "Transporter") {
            $notificationmsg = "Payment Request for Transport having Request Amount: RS " . $requestby->payreq_amt . " is Hold by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Transporter", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        } elseif ($requestfor == "Collection") {
            $notificationmsg = "Payment Request for Collection having Request Amount: RS " . $requestby->payreq_amt . " is Hold by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Collection", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        } elseif ($reqfor == "Withdraw") {
            $notificationmsg = "Payment Request for Withdraw having Request Amount: RS " . $requestby->payreq_amt . " is Hold by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Withdraw", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        } elseif ($reqfor == "GST") {
            $notificationmsg = "Payment Request for GST having Request Amount: RS " . $requestby->payreq_amt . " is Hold by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "GST", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        } elseif ($reqfor == "Others") {
            $notificationmsg = "Payment Request for Others having Request Amount: RS " . $requestby->payreq_amt . " is Hold by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Others", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        } elseif ($reqfor == "Rent") {
            $notificationmsg = "Payment Request for Rent having Request Amount: RS " . $requestby->payreq_amt . " is Hold by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Rent", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        }
        /*notification */
    }
    echo 1;
}
if ($_POST['action'] == 'reject') {
    $payreqid = $_POST['rowid']; //row id
    $allpayreqid = $_POST['payrequestid']; //request id
    $reqaprvlmsg = $_POST['reqaprvlmsg'];
    $currentstageno = $_POST['approvedstage'];
    $ttlaprvstg = $_POST['totalstage'];
    $requestfor = $_POST['requestfor'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $payreq_status = 6;
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `pay_request_id`='$allpayreqid'");
    if ($fnlstat) {
        $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`) VALUES ('$allpayreqid', '$payreqid', '$reqaprvlmsg', '$currentstageno','Reject','$payreq_status','$stat_msg_by', '$created_on','$ipaddress')");
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='" . $allpayreqid . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->payreq_by_id; //created by this person
        /*notification */
        if ($requestfor == "Supplier") {
            $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_supplier` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $fnlstat2 = mysqli_query($con, "UPDATE `fin_payment_request_supplier_pr` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $fnlstat3 = mysqli_query($con, "UPDATE `fin_payment_request_supplier_transport` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $notificationmsg = "Payment Request for Supplier having Request Amount: RS " . $requestby->payreq_amt . " is Rejected by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Supplier", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        }elseif ($requestfor == "Test_supplier") {
            $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_supplier` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $fnlstat2 = mysqli_query($con, "UPDATE `fin_payment_request_supplier_pr` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $fnlstat3 = mysqli_query($con, "UPDATE `fin_payment_request_supplier_transport` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $notificationmsg = "Payment Request for Supplier having Request Amount: RS " . $requestby->payreq_amt . " is Rejected by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Supplier", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        }elseif ($requestfor == "Vendor") {
            $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='" . $payreq_status . "' WHERE `pay_request_id`='" . $allpayreqid . "'");
            $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_vendor` SET `status`='" . $payreq_status . "' WHERE `payreq_id`='" . $allpayreqid . "'");
            $fnlstat2 = mysqli_query($con, "UPDATE `fin_payment_request_vendor_subprj` SET `status`='" . $payreq_status . "' WHERE `payreqid`='" . $allpayreqid . "'");
            $notificationmsg = "Payment Request for Vendor having Request Amount: RS " . $requestby->payreq_amt . " is Rejected by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Vendor", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        } elseif ($requestfor == "Transporter") {
            $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_transporter` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $notificationmsg = "Payment Request for Transport having Request Amount: RS " . $requestby->payreq_amt . " is Rejected by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Transporter", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        } elseif ($requestfor == "Collection") {
            $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_collection` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $notificationmsg = "Payment Request for Collection having Request Amount: RS " . $requestby->payreq_amt . " is Rejected by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Collection", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        } elseif ($requestfor == "Withdraw") {
            $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_withdraw` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $notificationmsg = "Payment Request for Withdraw having Request Amount: RS " . $requestby->payreq_amt . " is Rejected by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Withdraw", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        } elseif ($requestfor == "GST") {
            $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_gst` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $notificationmsg = "Payment Request for GST having Request Amount: RS " . $requestby->payreq_amt . " is Rejected by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "GST", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        } elseif ($requestfor == "Others") {
            $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_others` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $notificationmsg = "Payment Request for Others having Request Amount: RS " . $requestby->payreq_amt . " is Rejected by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Others", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        } elseif ($requestfor == "Rent") {
            $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_rent` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $fnlstat2 = mysqli_query($con, "UPDATE `fin_payment_request_rent_details` SET `status`='6' WHERE `payreq_id`='" . $allpayreqid . "'");
            $notificationmsg = "Payment Request for Rent having Request Amount: RS " . $requestby->payreq_amt . " is Rejected by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Rent", '', '', $requestbyid, "finance/payment/mngmypayreq.php", '');
        }
        /*notification */
    }
    echo 1;
}
if ($_POST['action'] == 'release') {
    $rowid = $_POST['rowid']; //request id fin_all_pay_request (id)
    $payreqid = $_POST['payrequestid']; //payment request id fin_all_pay_request (pay_request_id) and fin_payment_request id
    $reqaprvlmsg = $_POST['reqaprvlmsg'];
    $approvedstage = $_POST['approvedstage'];
    $ttlaprvstg = $_POST['totalstage'];
    $requestfor = $_POST['requestfor'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $currentstageno = $_POST['stageno']; // current stage
    $created_on = date('Y-m-d H:i:s');
    $parallel_stage =  $_POST['parallel_stage'];
    $parallel_approver_id = $_POST['parallel_approver_id'];
    $menuid = $_POST['menuid'];
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $maintablerecord = mysqli_query($con, "SELECT `id` FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $maintable = mysqli_fetch_object($maintablerecord);
    $parent_id = $maintable->id;
    if ($cashstatus == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT `stage_no` FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $currentstageno . "' ORDER BY stage_no ASC LIMIT 1");
        $num_rows = mysqli_num_rows($approval_sqrydtls);
        if ($num_rows > 0) {
            $getstage_details = mysqli_fetch_object($approval_sqrydtls);
            $appro_stage_no = $getstage_details->stage_no; // get approval stage number 
        } else {
            $appro_stage_no = '0';
        }
    } elseif ($cashstatus == '1') {
        //for cash range
    }
    if ($appro_stage_no == 0) {
        $payreq_status = 1;
        $updatestage = '11';
        $final_ap_date = mysqli_query($con, "UPDATE `fin_payment_request` SET `final_approved_date`='$created_on' WHERE `id`='$payreqid'");
    } else {
        $payreq_status = 2;
        $updatestage = $appro_stage_no;
    }
    $stage_remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no); // Get Dynamic Remark
    $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage` = '" . $updatestage . "',`payreq_status`='" . $payreq_status . "' WHERE `pay_request_id`='" . $payreqid . "'");
    if ($updstat) {
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '" . $payreqid . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $final_req_amt = $requestrecord->payreq_amt;
        $requestid = $requestrecord->payreq_by_id;
        $paystatus = $requestrecord->payreq_status;
        if ($requestfor == 'Vendor') {
            //tds calculation 
            $tds_cent = mysqli_real_escape_string($con, $_POST['tds_cent']);
            $tds_val = mysqli_real_escape_string($con, $_POST['tds_val']);
            $payable_amt = mysqli_real_escape_string($con, $_POST['payable_amt']);
            $fnlamtqr = mysqli_query($con, "UPDATE `fin_payment_request_vendor_subprj` SET `tds_cent`='$tds_cent', `tds_val`='$tds_val', `payable_amt`='$payable_amt' WHERE `payreqid`='$payreqid'");
            //tds calculation 
        }
        if ($paystatus == '1') {
            $notificationmsg = "Payment Request having Request Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $last_id, "Payment Request", '', '', $requestid, "finance/payment/mngmypayreq.php", '');
        } elseif ($paystatus == '2') {
            if ($requestfor == 'Vendor') {
                $url = 'finance/payapproval_vendor.php';
            } elseif ($requestfor == 'Supplier') {
                $url = 'finance/payapproval_supplier.php';
            } elseif ($requestfor == 'Test_supplier') {
                $url = 'finance/payapproval_supplier.php';
            } elseif ($requestfor == 'Transporter') {
                $url = 'finance/payapproval_transporter.php';
            } elseif ($requestfor == 'Rent') {
                $url = 'finance/payapproval_rent.php';
            } elseif ($requestfor == 'Others') {
                $url = 'finance/payapproval_others.php';
            } elseif ($requestfor == 'GST') {
                $url = 'finance/payapproval_gst.php';
            } elseif ($requestfor == 'Withdraw') {
                $url = 'finance/payapproval_withdraw.php';
            } elseif ($requestfor == 'Collection') {
                $url = 'finance/payapproval_collection.php';
            } elseif ($requestfor == 'Operator') {
                $url = 'finance/payapproval_operator.php';
            }
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $requestid);
            $employeeid = getapprover($con, $menuid, $appro_stage_no, $paystatus, '', '', $deptid, $final_req_amt, $requestid);
            $notificationmsg = "Payment Request having Request Amount of: RS " . $final_req_amt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $payreqid, "Payment Request", '', '', $employeeid, "$url", '');
        }
        $detailssql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`) VALUES ('$payreqid', '$rowid', '$reqaprvlmsg', '$currentstageno','$stage_remarks','$payreq_status','$stat_msg_by', '$created_on','$ipaddress')");
        if ($detailssql) {
            echo 1;
        }
    }
}
