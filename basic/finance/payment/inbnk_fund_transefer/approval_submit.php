<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
?>
<?php
//For approve action
if ($_POST['action'] == 'approved') {
    $parent_id = $_POST['rowid']; //id internal_fund_transfer
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $action = $_POST['action'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['transfer_amt'];
    $req_number = $_POST['req_number'];
    $main_table = "internal_fund_transfer";
    $details_table = "internal_fund_aprvl_msg";
    $approve = "req_status";
    $refidcol = "request_id"; // parent id coulmn name in approval details table
    $approvercol = "stat_msg_by"; // approved by column name in approval details table
    $project_id = $_POST['project_id'];
    $subproj_id = $_POST['sub_prid'];
    $inf_query = mysqli_query($con, "SELECT `created_by` FROM `internal_fund_transfer` WHERE `id` ='" . $parent_id . "'");
    $inf_get =  mysqli_fetch_object($inf_query);
    $created_by = $inf_get->created_by;
    $orgn_id = $_POST['org_id'];
    $deptid = getdeptid($con, $created_by);
    $resultdatas = getapprovaldetails($con, $menuid, $stageno, $request_amount, $parent_id, $status, $details_table, $refidcol, $approvercol, $approve, $project_id, $subproj_id, $deptid, $created_by, $orgn_id);
    $nstatus = $resultdatas[0]; //status  for main table
    $custage = $resultdatas[1]; // stage no for main table
    $apstatus = $resultdatas[2]; //status for history table
    $remark = $resultdatas[3]; //remark for history table
    $apprvstageno = $resultdatas[4]; //stage no for history table
    //$apprvgroupid = $resultdatas[5];//group id for history table
    mysqli_begin_transaction($con);
    try {
        $updstat = mysqli_query($con, "UPDATE `internal_fund_transfer` SET `current_aprvl_stage` = '" . $custage . "',`approval_status`='" . $nstatus . "' WHERE `id`='" . $parent_id . "'");
        if (!$updstat) throw new Exception("Main table update failed.");
        $detailssql = mysqli_query($con, "INSERT INTO internal_fund_aprvl_msg( `request_id`, `reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`req_status`,`ipaddress`) VALUES('$parent_id','$reqaprvlmsg','0','$created_on','$stat_msg_by','$remark','$apprvstageno','0000-00-00','$apstatus','$ipaddress')");
        if (!$detailssql) throw new Exception("Histrory table update failed.");
        if ($nstatus == '1') {
            $prvw_id = $parent_id;
            $updtqr = mysqli_query($con, "UPDATE `internal_fund_transfer` SET `approval_status`='1' WHERE `id`='" . $parent_id . "'");
            if (!$updtqr) throw new Exception("Update internal_fund_transfer failed.");
        }
        //if ($updstat) {
        $internalft = mysqli_query($con, "SELECT * FROM `internal_fund_transfer` WHERE `id` = '" . $parent_id . "'");
        $requestrecord = mysqli_fetch_object($internalft);
        $final_req_amt = $requestrecord->transfer_amt;
        $requestid = $requestrecord->created_by;
        $paystatus = $requestrecord->approval_status;
        // echo "$paystatus";
        // exit;
        if ($paystatus == '1') {
            $updpayreq = mysqli_query($con, "UPDATE `internal_fund_transfer` SET `updated_at` = '" . $created_on . "' WHERE `id`='" . $parent_id . "'");
            if (!$updpayreq) throw new Exception("Main table update failed.");
            $notificationmsg = "Internal Fund Transfer Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $parent_id, "Internal Fund Transfer", '', '', $requestid, "finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php", '');
        } elseif ($paystatus == '2') {
            $url = 'finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php';
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $requestid);
            $employeeid = getapprover($con, $menuid, $apprvstageno, $paystatus, $project_id, $subproj_id, $deptid, '', $requestid);
            $notificationmsg = "Internal Fund Transfer Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $parent_id, "Internal Fund Transfer", $req_number, $request_amount, $employeeid, "finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php", '');
        }else{
            $url = 'finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php';
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $requestid);
            $employeeid = getapprover($con, $menuid, $apprvstageno, $paystatus, $project_id, $subproj_id, $deptid, '', $requestid);
            $notificationmsg = "Internal Fund Transfer Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $parent_id, "Internal Fund Transfer", $req_number, $request_amount, $employeeid, "finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php", '');
        }
        mysqli_commit($con);
        echo 1;
    } catch (Exception $e) {
        mysqli_rollback($con);
        error_log("approval_details error: " . $e->getMessage());
        echo "Error: " . $e->getMessage(); // temp for debugging
    }
}
//For reject action
if ($_POST['action'] == 'reject') {
    $parent_id = $_POST['rowid']; //id internal_fund_transfer
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['transfer_amt'];
    $req_number = $_POST['req_number'];
    $req_status = 6;
    mysqli_begin_transaction($con);
    try {
        $fnlstat = mysqli_query($con, "UPDATE `internal_fund_transfer` SET `approval_status`='6' WHERE `id`='$parent_id'");
        if (!$fnlstat) {
            throw new Exception("Failed to update internal_fund_transfer");
        }
        $detailssql = mysqli_query($con, "INSERT INTO internal_fund_aprvl_msg( `request_id`, `reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`req_status`,`ipaddress`) VALUES('$parent_id','$reqaprvlmsg','0','$created_on','$stat_msg_by','Reject','$stageno','0000-00-00','$req_status','$ipaddress')");
        if (!$detailssql) {
            throw new Exception("Failed to insert into internal_fund_aprvl_msg");
        }

        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `internal_fund_transfer` WHERE `id`='" . $parent_id . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->created_by; //created by this person
        /*notification */
        $notificationmsg = "Internal Fund Transfer is Rejected by " . $empname;
        sendWfnotification($con, $notificationmsg, $parent_id, "Internal Fund Transfer", $req_number, $request_amount, $requestbyid, "finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php", '');
        /*notification */
        mysqli_commit($con);
        echo 1;
    } catch (Exception $e) {
        mysqli_rollback($con);
        error_log("Transaction failed: " . $e->getMessage()); // Optional: Log the error
        echo "Error: " . $e->getMessage();
    }
}
//For recheck action
if ($_POST['action'] == 'recheck') {
    $parent_id = $_POST['rowid']; //row id
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['transfer_amt'];
    $req_number = $_POST['req_number'];
    $req_status = 3;
    mysqli_begin_transaction($con);
    try {
        $fnlstat = mysqli_query($con, "UPDATE `internal_fund_transfer` SET `approval_status`='3' WHERE `id`='$parent_id'");
        if (!$fnlstat) {
            throw new Exception("Failed to update internal fund transfer table");
        }
        $detailssql = mysqli_query($con, "INSERT INTO internal_fund_aprvl_msg( `request_id`, `reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`req_status`,`ipaddress`) VALUES('$parent_id','$reqaprvlmsg','0','$created_on','$stat_msg_by','Recheck','$stageno','0000-00-00','$req_status','$ipaddress')");
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `internal_fund_transfer` WHERE `id`='" . $parent_id . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->created_by; //created by this person
        /*notification */
        $notificationmsg = "Internal Fund Transfer is Rechecked by " . $empname;
        sendWfnotification($con, $notificationmsg, $parent_id, "Internal Fund Transfer", $req_number, $request_amount, $requestbyid, "finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php", '');
        /*notification */
        mysqli_commit($con);
        echo 1;
    } catch (Exception $e) {
        mysqli_rollback($con);
        error_log("Transaction failed: " . $e->getMessage()); // Optional: Log the error
        echo "Error: " . $e->getMessage();
    }
}
//For Hold action
if ($_POST['action'] == 'hold') {
    $parent_id = $_POST['rowid']; //id internal_fund_transfer
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $hold_days = $_POST['holdDays'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['transfer_amt'];
    $req_number = $_POST['req_number'];
    $req_status = 4;
    mysqli_begin_transaction($con);
    try {
        $fnlstat = mysqli_query($con, "UPDATE `internal_fund_transfer` SET `approval_status`='4' WHERE `id`='" . $parent_id . "'");
        if (!$fnlstat) {
            throw new Exception("Failed to update internal fund transfer table");
        }
        $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
        $sql = mysqli_query($con, "INSERT INTO internal_fund_aprvl_msg( `request_id`, `reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`req_status`,`ipaddress`) VALUES('$parent_id','$reqaprvlmsg','$hold_days','$created_on','$stat_msg_by','Hold','$stageno','$hold_end_date','$req_status','$ipaddress')");
        $histrorydetails = mysqli_query($con, "SELECT * FROM `internal_fund_aprvl_msg` WHERE `request_id` = '" . $parent_id . "' AND `req_status` = '4'");
        $final_req = mysqli_fetch_object($histrorydetails);
        $last_id = $final_req->request_id;
        $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='" . $final_req->stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `internal_fund_transfer` WHERE `id`='" . $parent_id . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->created_by; //created by this person
        /*notification */
        $notificationmsg = "Internal Fund Transfer is Hold by " . $empname;
        sendWfnotification($con, $notificationmsg, $last_id, "Internal Fund Transfer", $req_number, $request_amount, $requestbyid, "finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php", '');
        /*notification */
        mysqli_commit($con);
        echo 1;
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo "Error: " . $e->getMessage();
    }
}
//for release action
if ($_POST['action'] == 'release') {
    $parent_id = $_POST['rowid']; //id internal_fund_transfer
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = $_POST['transfer_amt'];
    $req_number = $_POST['req_number'];
    $main_table = "internal_fund_transfer";
    $details_table = "internal_fund_aprvl_msg";
    $approve = "req_status";
    $refidcol = "request_id"; // parent id coulmn name in approval details table
    $approvercol = "stat_msg_by"; // approved by column name in approval details table
    mysqli_begin_transaction($con);
    try {
        if ($stageno == 0) {
            $updstat = mysqli_query($con, "UPDATE `internal_fund_transfer` SET `current_aprvl_stage` = '" . $stageno . "',`approval_status`='0' WHERE `id`='" . $parent_id . "'");
            if (!$updstat) {
                throw new Exception("Failed to update internal fund transfer");
            }
        } else {
            $updstat = mysqli_query($con, "UPDATE `internal_fund_transfer` SET `approval_status`='2' WHERE `id`='" . $parent_id . "'");
            if (!$updstat) {
                throw new Exception("Failed to update internal fund transfer");
            }
        }
        $requestdetails = mysqli_query($con, "SELECT * FROM `internal_fund_transfer` WHERE `id` = '" . $parent_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $requestbyid = $requestby->created_by;
        $paystatus = $requestrecord->approval_status;
        if ($paystatus == '1') {
            $notificationmsg = "Internal Fund Transfer is Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $parent_id, "Internal Fund Transfer", $req_number, $request_amount, $requestbyid, "finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php", '');
        } elseif ($paystatus == '2' || $paystatus == '0') {
            $notificationmsg = "Internal Fund Transfer is Released By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $parent_id, "Internal Fund Transfer", $req_number, $request_amount, $requestbyid, "finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php", '');
        }
        $sql = mysqli_query($con, "INSERT INTO internal_fund_aprvl_msg( `request_id`, `reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`req_status`,`ipaddress`) VALUES('$parent_id','$reqaprvlmsg','0','$created_on','$stat_msg_by','Release','$stageno','','95','$ipaddress')");
        if (!$sql) {
            throw new Exception("Failed to insert into history table");
        }
        $infmsg_sql =  mysqli_query($con, "UPDATE $details_table SET req_status ='96'  WHERE request_id = '" . $parent_id . "' AND req_status= '4' ");
        if (!$infmsg_sql) {
            throw new Exception("Failed to update history table");
        }
        mysqli_commit($con);
        echo 1;
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo "Error " . $e->getMessage();
    }
}
?>