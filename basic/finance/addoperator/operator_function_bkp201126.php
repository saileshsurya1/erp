<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include_once("../../erp_reports/all_activity/function.php");
$stat_msg_by = $_SESSION['ERP_SESS_ID'];

//For approve action

if ($_POST['old_sessionid'] == $stat_msg_by) {
    // used for all activity report | santosh 
    $module          = "Finance";
    $sub_module      = "Operator Payment";
    $sub_sub_module  = "Operator Details View";
    $sub_sub_module2 = "N/A";

    if ($_POST['action'] == 'approve') {
        ob_start();
        mysqli_begin_transaction($con);

        try {

            $oprtrid        = $_POST['operator_id'];
            $reqaprvlmsg    = mysqli_real_escape_string($con, $_POST['msg']);
            $request_amount = "";
            $created_on     = date('Y-m-d H:i:s');
            $created_time   = date('H:i:s');
            $ipaddress      = $_SERVER['REMOTE_ADDR'];

            $menuid         = $_POST['menu_id'];
            $stageno        = $_POST['stageno'];
            $status         = $_POST['status'];

            $main_table     = "prj_optr_master";
            $details_table  = "prj_optr_approval_details";
            $approve        = "approvalstatus";
            $refidcol       = "optrid";
            $approvercol    = "approvedby";
            $created_by     = mysqli_real_escape_string($con, $_POST['created_by']);
            $dept_id        = getdeptid($con, $created_by);
            $project_id     = mysqli_real_escape_string($con, $_POST['project_id']);
            $sub_project_id = mysqli_real_escape_string($con, $_POST['subproj_id']);
            $org_id         = mysqli_real_escape_string($con, $_POST['orgn_id']);
            $stage_no_name  = 'stage_no';
            $group_id_name  = "group_id";

            // Fetch Group ID
            $where       = "$refidcol = '$oprtrid' ORDER BY `id` DESC LIMIT 1";
            $groupid     = getDbResult($con, $group_id_name, $details_table, $where);

            $resultdatas = getapprovaldetails($con, $menuid, $stageno, $request_amount, $oprtrid, $status, $details_table, $refidcol, $approvercol, $approve, $project_id, $sub_project_id, $dept_id, $created_by, $org_id, $stage_no_name, $group_id_name, $groupid);

            $nstatus      = $resultdatas[0]; //status  for main table 
            $custage      = $resultdatas[1]; //stage no for main table 
            $apstatus     = $resultdatas[2]; //status for history table
            $remark       = $resultdatas[3]; //remark for history table
            $apprvstageno = $resultdatas[4]; //stage no for history table
            $apprvgroupid = $resultdatas[5]; //group id for history table
            // ------------- INSERT IN MAIN TABLE ------------
            $updstat = mysqli_query($con, "UPDATE `prj_optr_master` SET `stage_no` = '" . $custage . "',`approvalstatus`='" . $nstatus . "' WHERE `operatorid`='" . $oprtrid . "'");
            if (!$updstat) {
                throw new Exception("Master Update Failed : ".mysqli_error($con));
            }
            // ------------- FETCH OPERATOR DETAILS ------------
            $detailssql = mysqli_query($con, "SELECT x.id,x.enteredby,x.approvalstatus,x.operatormsg,y.*,z.prjid,z.subprjid FROM `prj_optr_master` x,`prj_optr_bankdetails` y,`prj_optr_prjdetails` z WHERE x.`id` = y.`optrmstrid` AND x.`id` = z.`optrmstrid` AND x.`operatorid` = '" . $oprtrid . "'");
            if (!$detailssql) {
                throw new Exception("Unable to Fetch Operator Details: " . mysqli_error($con));
            }
            $recordfetch = mysqli_fetch_object($detailssql);
            $final_req_amt = '';
            $requestid = $recordfetch->enteredby;
            $paystatus = $recordfetch->approvalstatus;
            $project_id = $recordfetch->prjid;
            $subproj_id = $recordfetch->subprjid;
            $subtype = $recordfetch->subtype;
            $benifnm = $recordfetch->id;
            $acctype = $recordfetch->accunt_type;
            $accno = base64_decode($recordfetch->bankaccntno);
            $banknm = $recordfetch->bankname;
            $branchnm = $recordfetch->branchnam;
            $bnkdtlatt = $recordfetch->bankdetails_attach;
            $bhimscrnatt = $recordfetch->bhimscrnshot_attch;
            $reqmsg = $recordfetch->operatormsg;
            $ifsc = '';
            $swift = '';
            if ($acctype == 'Domestic') {
                $ifsc = $recordfetch->bankifsc;
            } else if ($acctype == 'International') {
                $swift = $recordfetch->bankifsc;
            }
            // ------------ CHECK BENEFICIARY ACCOUNT NUMBER EXISTS ------------
            $benificiary_check = mysqli_query($con, "SELECT count(`account_no`) as cnt FROM `fin_beneficiary_accuntdtls` WHERE `account_no`='$accno' AND subtype = '$subtype' AND apvl_status !='6'");
            if (!$benificiary_check) {
                throw new Exception("Unable to Check Beneficiary Details: " . mysqli_error($con));
            }
            $row = mysqli_fetch_object($benificiary_check);
            if ($row->cnt > 0) {
                throw new Exception("BENEFICIARY_EXISTS"); // Account number already exists
            } else {
                $bank_source = $_SERVER['DOCUMENT_ROOT'] . "/basic/finance/images/operatorpayment/" . $bnkdtlatt;
                $bhim_source = $_SERVER['DOCUMENT_ROOT'] . "/basic/finance/images/operatorpayment/" . $bhimscrnatt;

                $bank_folder = $_SERVER['DOCUMENT_ROOT'] . "/basic/master_fin/beneficiary/images/bnkdtls_attch/";
                $bhim_folder = $_SERVER['DOCUMENT_ROOT'] . "/basic/master_fin/beneficiary/images/bhimscreenshot_attch/";

                $bank_dest = $bank_folder . $bnkdtlatt;
                $bhim_dest = $bhim_folder . $bhimscrnatt;

                if (!copy($bank_source, $bank_dest)) {
                    throw new Exception('BANK COPY FAILED');
                }

                if (!copy($bhim_source, $bhim_dest)) {
                    throw new Exception('BHIM COPY FAILED');
                }
            }

            if ($paystatus == '1') {
                // ------------ INSERT BENEFICIARY ACCOUNT DETAILS ------------
                $insertbenifaccunt = mysqli_query($con, "INSERT INTO `fin_beneficiary_accuntdtls`(`subtype`, `beneficiary_nm`, `accunt_type`, `account_no`, `banknm`, `branchnam`, `domtic_ifsc`, `swift_code`, `bnkdtls_attch`, `bhimscrnshot_attch`, `reqmsg`, `created_by`, `status`, `primry_ac_stus`, `creation_on`, `apvl_status`, `entry_stats`, `stage_no`,`from_where`) VALUES('$subtype','$benifnm','$acctype','$accno','$banknm','$branchnm','$ifsc','$swift','$bnkdtlatt','$bhimscrnatt','$reqmsg','$stat_msg_by','1','0','$created_on','0','1','0','1')");
                if (!$insertbenifaccunt) {
                    throw new Exception("Beneficiary Account Insert Failed: " .mysqli_error($con));
                }
                $last_id = mysqli_insert_id($con);

                // ------------ INSERT BENEFICIARY APPROVAL DETAILS ------------
                $insertbenifaccaprvl = mysqli_query($con, "INSERT INTO fin_beneficiary_accunt_apvl(benficary_acunt_id, aprvl_stage, remarks,aprvl_id, msg, ip_address, created_at, created_time, created_by) VALUES('$last_id','0','Request Raised','$requestid','$reqaprvlmsg','$ipaddress','$created_on','$created_time','$created_by')");
                if (!$insertbenifaccaprvl) {
                    throw new Exception("Beneficiary Approval History Insert Failed: " . mysqli_error($con));
                }

                // ------------ SEND NOTIFICATION ------------
                $notificationmsg = "New Operator with Reff No:" . $_POST['req_no'] . " is Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
                sendWfnotification($con, $notificationmsg, $oprtrid, "Operator", '', '', $requestid, "finance/addoperator/operator_all.php", $stat_msg_by, '');

                // ------------ STORE ACTIVITY LOG ------------
                $sts_dtls = "Final Approval"; // put action status details
                $module_dtls = "finance/addoperator/operator_view.php?opid=" . $oprtrid;
            } else {
                $url = 'finance/addoperator/operator_pending.php';
                $menuid = getMenuById($con, $url);
                $deptid = getdeptid($con, $requestid);

                $employeeid = getapprover($con, $menuid, $apprvstageno, $paystatus, $project_id, $subproj_id, $deptid, $final_req_amt, $requestid, $details_table, $refidcol, $oprtrid, $approve, $stage_no_name, $approvercol, $org_id, $group_id_name, $groupid);
                $notificationmsg = "New Operator with Reff No:" . $_POST['req_no'] . " is Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";

                // ------------ SEND NOTIFICATION ------------
                sendWfnotification($con, $notificationmsg, $oprtrid, "Operator", '', '', $employeeid, "finance/addoperator/operator_view.php?opid=" . base64_encode($oprtrid) . "&pgnm=pending", '');

                // ------------ STORE ACTIVITY LOG ------------
                $sts_dtls    = "Approved"; // put action status details
                $module_dtls = "finance/addoperator/operator_view.php?opid=" . $oprtrid;
            }
            // Activity
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $stat_msg_by, $sub_sub_module, $sub_sub_module2);
            
            // ------------- INSERT IN DETAILS TABLE ------------
            $detailssql = mysqli_query($con, "INSERT INTO `prj_optr_approval_details` (`optrid`, `approvaldate`, `approvalstatus`, `stage_no`, `message`, `ip_addrs`, `approvedby`, `remarks`, `group_id`) VALUES ('$oprtrid', '$created_on', '$apstatus', '$apprvstageno','$reqaprvlmsg','$ipaddress','$stat_msg_by','$remark','$apprvgroupid')");
            if (!$detailssql) {
                throw new Exception("Operator Approval History Insert Failed: " . mysqli_error($con));
            }
            // ------------- COMMIT TRANSACTION ------------
            mysqli_commit($con);
            ob_clean();
            echo 2;
        } catch (Exception $e) {
            mysqli_rollback($con);
            echo $e->getMessage();
            $errorMessage = $e->getMessage();
            if ($errorMessage === 'BENEFICIARY_EXISTS') {
                echo 3; // Account number already exists
            } else {
                echo 4;
            }
            exit;
        }
    } else if ($_POST['action'] == 'cancel') {

        $oprtrid     = $_POST['operator_id'];
        $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['msg']);

        $request_amount = "";
        $stat_msg_by    = $_SESSION['ERP_SESS_ID'];
        $created_on     = date('Y-m-d H:i:s');

        $ipaddress  = $_SERVER['REMOTE_ADDR'];
        $created_by = mysqli_real_escape_string($con, $_POST['created_by']);
        $menuid     = $_POST['menu_id'];

        $stageno   = $_POST['stageno']; // current stage
        $status    = $_POST['status'];
        $ipaddress = $_SERVER['REMOTE_ADDR'];

        $where         = "optrid = '$oprtrid' ORDER BY `id` DESC LIMIT 1";
        $groupid       = getDbResult($con, 'group_id', 'prj_optr_approval_details', $where);

        $fnlstat = mysqli_query($con, "UPDATE `prj_optr_master` SET `approvalstatus`='6',`status`='0' WHERE `operatorid`='$oprtrid'");
        if ($fnlstat) {
            $sql = mysqli_query($con, "INSERT INTO `prj_optr_approval_details` (`optrid`, `approvaldate`, `approvalstatus`, `stage_no`, `message`, `ip_addrs`, `approvedby`, `remarks`, `group_id`) VALUES ('$oprtrid', '$created_on', '6', '$stageno','$reqaprvlmsg','$ipaddress','$stat_msg_by', 'Reject', '$groupid')");

            $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
            $empdtls = mysqli_fetch_object($empdetails);
            $empname = $empdtls->fullname;
            $requestbydtls = mysqli_query($con, "SELECT enteredby FROM `prj_optr_master` WHERE `operatorid`='" . $oprtrid . "'");
            $requestby = mysqli_fetch_object($requestbydtls);
            $requestbyid = $requestby->enteredby; //created by this person
            /*notification */
            $notificationmsg = "New Operator with Reff No:" . $_POST['req_no'] . " is Rejectd By " . $empname;
            sendWfnotification($con, $notificationmsg, $oprtrid, "Operator", '', '', $requestbyid, "finance/addoperator/operator_all.php", '');
            $sts_dtls = "Rejected"; // put action status details
            $module_dtls = "finance/addoperator/operator_view.php?opid=" . $oprtrid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $stat_msg_by, $sub_sub_module, $sub_sub_module2);
            /*notification */
        }
        echo 1;
    } else if ($_POST['action'] == 'recheck') {

        $oprtrid        = $_POST['operator_id'];
        $reqaprvlmsg    = mysqli_real_escape_string($con, $_POST['msg']);
        $request_amount = "";

        $stat_msg_by    = $_SESSION['ERP_SESS_ID'];
        $created_on     = date('Y-m-d H:i:s');
        $ipaddress      = $_SERVER['REMOTE_ADDR'];

        $menuid    = $_POST['menu_id'];
        $stageno   = $_POST['stageno']; // current stage
        $status    = $_POST['status'];

        $ipaddress = $_SERVER['REMOTE_ADDR'];
        $where     = "optrid = '$oprtrid' ORDER BY `id` DESC LIMIT 1";
        $groupid   = getDbResult($con, 'group_id', 'prj_optr_approval_details', $where);

        $fnlstat = mysqli_query($con, "UPDATE `prj_optr_master` SET `approvalstatus`='3' WHERE `operatorid`='$oprtrid'");
        if ($fnlstat) {
            $sql = mysqli_query($con, "INSERT INTO `prj_optr_approval_details` (`optrid`, `approvaldate`, `approvalstatus`, `stage_no`, `message`, `ip_addrs`, `approvedby`, `remarks`, `group_id`) VALUES ('$oprtrid', '$created_on', '3', '$stageno','$reqaprvlmsg','$ipaddress','$stat_msg_by', 'Recheck', '$groupid')");
            $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
            $empdtls = mysqli_fetch_object($empdetails);
            $empname = $empdtls->fullname; //Action Done by this person
            $requestbydtls = mysqli_query($con, "SELECT enteredby FROM `prj_optr_master` WHERE `operatorid`='" . $oprtrid . "'");
            $requestby = mysqli_fetch_object($requestbydtls);
            $requestbyid = $requestby->enteredby;
            /*notification */
            $notificationmsg = "New Operator with Reff No:" . $_POST['req_no'] . " is Rechecked by " . $empname;
            sendWfnotification($con, $notificationmsg, $oprtrid, "Operator", '', '', $requestbyid, "finance/addoperator/operator_list.php?oprtr_type=recheck", '');
            /*notification */
            $sts_dtls = "Rechecked"; // put action status details
            $module_dtls = "finance/addoperator/operator_view.php?opid=" . $oprtrid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $stat_msg_by, $sub_sub_module, $sub_sub_module2);
        }
        echo 1;
    } else if ($_POST['action'] == 'hold') {

        $oprtrid        = $_POST['operator_id'];
        $reqaprvlmsg    = mysqli_real_escape_string($con, $_POST['msg']);
        $request_amount = "";

        $stat_msg_by = $_SESSION['ERP_SESS_ID'];
        $created_on  = date('Y-m-d H:i:s');
        $hold_days   = $_POST['holdDays'];

        $menuid  = $_POST['menu_id'];
        $stageno = $_POST['stageno']; // current stage
        $status  = $_POST['status'];

        $ipaddress = $_SERVER['REMOTE_ADDR'];
        $where     = "optrid = '$oprtrid' ORDER BY `id` DESC LIMIT 1";
        $groupid   = getDbResult($con, 'group_id', 'prj_optr_approval_details', $where);

        $fnlstat = mysqli_query($con, "UPDATE `prj_optr_master` SET `approvalstatus`='4' WHERE `operatorid`='$oprtrid'");
        if ($fnlstat) {
            $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
            $sql = mysqli_query($con, "INSERT INTO `prj_optr_approval_details` (`optrid`, `approvaldate`, `approvalstatus`, `stage_no`, `message`, `hold_days`, `hold_end_date`, `ip_addrs`, `approvedby`, `remarks`, `group_id`) VALUES ('$oprtrid', '$created_on', '4', '$stageno','$reqaprvlmsg','$hold_days','$hold_end_date','$ipaddress','$stat_msg_by', 'Hold', '$groupid')");

            $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
            $empdtls = mysqli_fetch_object($empdetails);
            $empname = $empdtls->fullname; //Action Done by this person
            $requestbydtls = mysqli_query($con, "SELECT enteredby FROM `prj_optr_master` WHERE `operatorid`='" . $oprtrid . "'");
            $requestby = mysqli_fetch_object($requestbydtls);
            $requestbyid = $requestby->enteredby;
            /*notification */
            $notificationmsg = "New Operator with Reff No:" . $_POST['req_no'] . " is Hold by " . $empname;
            sendWfnotification($con, $notificationmsg, $oprtrid, "Operator", '', '', $requestbyid, "finance/addoperator/operator_all.php", '');
            /*notification */
            $sts_dtls = "Hold"; // put action status details
            $module_dtls = "finance/addoperator/operator_view.php?opid=" . $oprtrid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $stat_msg_by, $sub_sub_module, $sub_sub_module2);
        }
        echo 1;
    } else if ($_POST['action'] == 'release') {

        $oprtrid        = $_POST['operator_id'];
        $reqaprvlmsg    = mysqli_real_escape_string($con, $_POST['msg']);
        $request_amount = "";

        $stat_msg_by = $_SESSION['ERP_SESS_ID'];
        $created_on  = date('Y-m-d H:i:s');
        $ipaddress   = $_SERVER['REMOTE_ADDR'];

        $menuid  = $_POST['menu_id'];
        $stageno = $_POST['stageno']; // current stage
        $status  = $_POST['status']; // current status

        $main_table    = "prj_optr_master";
        $details_table = "prj_optr_approval_details";
        $approve       = "approvalstatus";

        $refidcol    = "optrid"; // parent id coulmn name in approval details table
        $approvercol = "approvedby"; // approved by column name in approval details table
        $where       = "optrid = '$oprtrid' ORDER BY `id` DESC LIMIT 1";
        $groupid     = getDbResult($con, 'group_id', 'prj_optr_approval_details', $where);

        if ($stageno == 0) {
            $updstat = mysqli_query($con, "UPDATE `prj_optr_master` SET `stage_no` = '" . $stageno . "',`approvalstatus`='0' WHERE `operatorid`='" . $oprtrid . "'");
        } else {
            $updstat = mysqli_query($con, "UPDATE `prj_optr_master` SET `approvalstatus`='2' WHERE `operatorid`='" . $oprtrid . "'");
        }

        if ($updstat) {
            $requestdetails = mysqli_query($con, "SELECT x.enteredby,x.approvalstatus,y.prjid,y.subprjid FROM `prj_optr_master` x,`prj_optr_prjdetails` y WHERE x.`id` = y.`optrmstrid` AND x.`operatorid` = '" . $oprtrid . "'");
            $requestrecord = mysqli_fetch_object($requestdetails);
            $final_req_amt = '';
            $requestid = $requestrecord->enteredby;
            $paystatus = $requestrecord->approvalstatus;
            $project_id = $requestrecord->prjid;
            $subproj_id = $requestrecord->subprjid;
            if ($paystatus == '1') {
                $notificationmsg = "New Operator with Reff No:" . $_POST['req_no'] . " is Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
                sendWfnotification($con, $notificationmsg, $oprtrid, "Operator", '', '', $requestid, "finance/addoperator/operator_list.php", '');
            } elseif ($paystatus == '0' || $paystatus == '2') {
                // $url = 'finance/payapproval_collection.php';
                // $menuid = getMenuById($con, $url);
                // $deptid = getdeptid($con, $requestid);
                // $employeeid = getapprover($con, $menuid, $stageno, $paystatus, '', '', $deptid, $final_req_amt, $requestid);
                $notificationmsg = "New Operator with Reff No:" . $_POST['req_no'] . " is Release By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
                sendWfnotification($con, $notificationmsg, $oprtrid, "Operator", '', '', $requestid, "finance/addoperator/operator_view.php?opid=" . base64_encode($oprtrid) . "&pgnm=pending", '');
            }
            $detailssql = mysqli_query($con, "INSERT INTO `prj_optr_approval_details` (`optrid`, `approvaldate`, `approvalstatus`, `stage_no`, `message`, `ip_addrs`, `approvedby`, `remarks`, `group_id`) VALUES ('$oprtrid', '$created_on', '95', '$stageno','$reqaprvlmsg','$ipaddress','$stat_msg_by','Release', '$groupid')");

            if ($detailssql) {
                $expnmsg_sql =  "UPDATE $details_table SET approvalstatus ='96'  WHERE optrid = '" . $oprtrid . "' AND approvalstatus= '4' ";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);
                $sts_dtls = "Released"; // put action status details
                $module_dtls = "finance/addoperator/operator_view.php?opid=" . $oprtrid;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $stat_msg_by, $sub_sub_module, $sub_sub_module2);
                echo 1;
            }
        }
    }
}
