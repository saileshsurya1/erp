<?php require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";
?>
<?php
// used for all activity report Santosh
$module = "Finance";
$sub_module = "Bill Discounting";
$sub_sub_module = "Bank Limit";
// End

function formatDate($date, $format)
{
    return date($format, strtotime($date));
}

function formatCurrencyInInput($amount)
{
    return '₹' . number_format($amount, 2);
}

if (isset($_POST['itemsbmt'])) {
    //echo "<pre>";print_r($_POST);exit;
    try {
        $organisation = $_POST['orgnz_id'];
        $bank_nm = $_POST['bank_id'];
        $text            = str_replace(['₹', ',', ' '], '', $_POST['limit_val']);
        $limit_value     = (float)$text;
        $from_date = isset($_POST['from_date']) ? formatDate($_POST['from_date'], 'Y-m-d') : null;
        $to_date = isset($_POST['to_date']) ? formatDate($_POST['to_date'], 'Y-m-d') : null;
        $message         = mysqli_escape_string($con, $_POST['description']);
        $created_by      = $_SESSION['ERP_SESS_ID'];
        $created_on      = date('Y-m-d H:i:s');
        $status          = 0;
        $stage           = 0;
        $ip_addrs        = $_SERVER['REMOTE_ADDR'];
        $check_qry = mysqli_query($con, "SELECT status FROM fin_rxil_bnk_limit WHERE orgnz_id = '$organisation' AND bank_id = '$bank_nm' ORDER BY id DESC LIMIT 1");
        if(mysqli_num_rows($check_qry) > 0){
            $check_status = mysqli_fetch_object($check_qry);
            if ($check_status->status == 0 || $check_status->status == 2) {
                echo "<script>alert('A request with the same organisation and bank is already pending. Please check.');window.location.replace('mng_bnk_limit.php');</script>";
                exit;
            }
        }
        $insert_query = mysqli_query($con, "INSERT INTO `fin_rxil_bnk_limit`(`orgnz_id`, `bank_id`, `limit_val`, `valid_dt`, `valid_upto`, `created_dt`, `created_by`, `status`, `stage_no`) VALUES('$organisation','$bank_nm','$limit_value','$from_date','$to_date','$created_on','$created_by','$status','$stage')");

        if (!$insert_query) {
            throw new Exception("Error inserting into fin_rxil_bnk_limit: " . mysqli_error($con));
        }

        $last_id = mysqli_insert_id($con);

        $histry_qry = mysqli_query($con, "INSERT INTO `fin_rxil_bnk_limit_histry`(`bnk_lmt_id`, `approved_by`, `status`, `app_status`, `stage_no`,`message`,`stage_remark`, `created_on`, `ip_addrs`) VALUES ('$last_id','$created_by','0','0','0','$message','Raised','$created_on','$ip_addrs')");
        if (!$histry_qry) {
            throw new Exception("Error inserting into fin_rxil_bnk_limit_histry: " . mysqli_error($con));
        }

        $menuurl = "finance/RXIL/bank_limit/mng_bnk_limit.php";
        $menuid = getMenuById($con, $menuurl);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $sessionid);
        $stage_no = '0';
        $status = '0';
        $reqamount = $_POST['limitval'];
        $table = 'fin_rxil_bnk_limit_histry';
        $fieldname = 'bnk_lmt_id';
        $refid = $last_id;
        $refcolmn = 'app_status';
        $stage_nm = 'stage_no';
        $prj_id = '';
        $subprj_id = '';
        $employeeid = getapprover($con, $menuid, $stage_no, $status, $prj_id, $subprj_id, $deptid, $reqamount, $sessionid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $organisation);

        $status_type = "Added";
        $notmsg = "Bank Limit No " . $last_id . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval In First Stage";
        saveNotice($con, $last_id, "Bank Limit", '0', "finance/RXIL/bank_limit/bnk_limit_view.php?id=" . $last_id, $reqamount, $notmsg, $employeeid, $_SESSION['ERP_SESS_ID'], $created_on);

        // All Activity Details Santosh
        $sts_dtls = "Raised"; // put action status details
        $sub_sub_module2 = "Add Bank Limit";
        $module_dtls = "finance/RXIL/bank_limit/bnk_limit_view.php?id=" . $last_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $created_by, $sub_sub_module, $sub_sub_module2);
        // End

        echo "<script>alert('Bank Limit No " . $last_id . " created successfully.');window.location.replace('mng_bnk_limit.php');</script>";
    } catch (Exception $e) {
        echo "<script>alert('An error occurred: " . addslashes($e->getMessage()) . "');</script>";
    }
}

//For approve action
if (isset($_POST['action'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/bank_limit/mng_bnk_limit.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $parent_id = $_POST['bank_limit_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $main_table = "fin_rxil_bnk_limit";
    $details_table = "fin_rxil_bnk_limit_histry";
    $approve = "app_status";
    $refidcol = "bnk_lmt_id";
    $approvercol = "approved_by";

    $resultdatas = getapprovaldetails($con, $menuid, $stage_no, $rate, $parent_id, $apval_status, $details_table, $refidcol, $approvercol, $approve);

    $nstatus = $resultdatas[0]; // Status for main table 
    $custage = $resultdatas[1]; // Stage no for main table 
    $apstatus = $resultdatas[2]; // Status for history table
    $remark = $resultdatas[3]; // Remark for history table
    $apprvstageno = $resultdatas[4]; // Stage no for history table
    // All Activity Details Santosh
    if ($nstatus == 1) {
        $sts_dtls = "Final Approval"; // put action status details
        $sub_sub_module2 = "Bank Limit View";
        $module_dtls = "finance/RXIL/bank_limit/bnk_limit_view.php?id=" . $parent_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
    } else {
        $sts_dtls = "Approved"; // put action status details
        $sub_sub_module2 = "Bank Limit View";
        $module_dtls = "finance/RXIL/bank_limit/bnk_limit_view.php?id=" . $parent_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid , $sub_sub_module, $sub_sub_module2);
    }
    // End
    // Update Main Table
    //if ($main_table != "" && $approve != "") {
    $update_query = "UPDATE `$main_table` SET `status`='$nstatus', `stage_no`='$custage', `limit_val`='$rate' WHERE id = $parent_id";

    $sqldt = mysqli_query($con, $update_query);

    if ($sqldt) {
        $created_at = date('Y-m-d H:i:s');
        $insert_query = "INSERT INTO `$details_table` (`bnk_lmt_id`, `approved_by`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '$apstatus', '$apprvstageno', '$msg', '$remark', '$created_at', '$ip_address')";
        $sql_query = mysqli_query($con, $insert_query);

        if ($sql_query) {
            $url = 'finance/RXIL/bank_limit/mng_bnk_limit.php';
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `stage_no`,`limit_val`,`orgnz_id` FROM `$main_table` WHERE `id` = '$parent_id'");
            $rqt_red = mysqli_fetch_object($rqt_dtls);
            $orgn_id = $rqt_red->orgnz_id;
            $status = $rqt_red->status;
            $created_by = $rqt_red->created_by;
            $amount = $rqt_red->limit_val;
            $stage_num = $rqt_red->stage_no;
            $project_id = '';
            $subproj_id = '';
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;

            $emp_id_dtls = getapprover($con, $menuid, $stage_num, $status, $project_id, $subproj_id, $deptid, $amount, $created_by, $orgn_id);
            $notificationmsg = "Bank Limit No " . $parent_id . " Approved By: $created_nm. Now Pending For Approval On Your Side. Kindly Check it.";

            saveNotice($con, $parent_id, "Bank Limit", '', "finance/RXIL/bank_limit/bnk_limit_view.php?id=$parent_id", $amount, $notificationmsg, $emp_id_dtls, $sessionid, $approval_date);

            echo 1;
        } else {
            echo 2;
        }
    } else {
        echo 2;
    }
    //}
}

//For recheck action
if (isset($_POST['actionrecheck'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/bank_limit/mng_bnk_limit.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $parent_id = $_POST['bank_limit_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_bnk_limit";
    $details_table = "fin_rxil_bnk_limit_histry";
    $approve = "app_status";
    $refidcol = "bnk_lmt_id";
    $approvercol = "approved_by";

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        $update_query = "UPDATE `$main_table` SET `status`='3',`stage_no`='$stage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $update_query);

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            $insert_query = "INSERT INTO `$details_table` (`bnk_lmt_id`, `approved_by`, `app_status`, `stage_no`, `message`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '3', '$stage_no', '$msg','Recheck Request', '$created_at', '$ip_address')";


            $sql_query = mysqli_query($con, $insert_query);
            // All Activity Details Santosh
            $sts_dtls = "Rechecked"; // put action status details
            $sub_sub_module2 = "Bank Limit View";
            $module_dtls = "finance/RXIL/bank_limit/bnk_limit_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
            if ($sql_query) {
                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `stage_no`,`limit_val` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='3'");

                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->limit_val;
                $stage_num = $rqt_red->stage_no;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_bnk_limit` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "Bank Limit Request " . $parent_id . " Rechecked By: $created_nm";

                saveNotice($con, $parent_id, "Bank Limit", '', "finance/RXIL/bank_limit/mng_bnk_limit.php?limit_type=recheck", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
                echo 1;
            } else {
                echo 2;
            }
        } else {
            echo 2;
        }
    }
}

//For reject action
if (isset($_POST['actioncancel'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/bank_limit/mng_bnk_limit.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $parent_id = $_POST['bank_limit_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_bnk_limit";
    $details_table = "fin_rxil_bnk_limit_histry";
    $approve = "app_status";
    $refidcol = "bnk_lmt_id";
    $approvercol = "approved_by";

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        $update_query = "UPDATE `$main_table` SET `status`='6',`stage_no`='$stage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $update_query);

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            $insert_query = "INSERT INTO `$details_table` (`bnk_lmt_id`, `approved_by`, `app_status`, `stage_no`, `message`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '6', '$stage_no', '$msg','Reject', '$created_at', '$ip_address')";

            $sql_query = mysqli_query($con, $insert_query);
            // All Activity Details Santosh
            $sts_dtls = "Rejected"; // put action status details
            $sub_sub_module2 = "Bank Limit View";
            $module_dtls = "finance/RXIL/bank_limit/bnk_limit_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid , $sub_sub_module, $sub_sub_module2);
            // End

            if ($sql_query) {
                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `stage_no`,`limit_val` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='6'");
                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->limit_val;
                $stage_num = $rqt_red->stage_no;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_bnk_limit` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "BankLimit Request " . $parent_id . " Cancelled By: $created_nm";

                saveNotice($con, $parent_id, "Bank Limit", '', "finance/RXIL/bank_limit/pending_bnk_limit.php", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
                echo 1;
            } else {
                echo 2;
            }
        } else {
            echo 2;
        }
    }
}

//For Hold action
if (isset($_POST['actionhold'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/bank_limit/mng_bnk_limit.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $hold_days = $_POST['holdDays'];
    $parent_id = $_POST['bank_limit_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_bnk_limit";
    $details_table = "fin_rxil_bnk_limit_histry";
    $approve = "app_status";
    $refidcol = "bnk_lmt_id";
    $approvercol = "approved_by";

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        $update_query = "UPDATE `$main_table` SET `status`='4',`stage_no`='$stage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $update_query);

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
            $insert_query = "INSERT INTO `$details_table` (`bnk_lmt_id`, `approved_by`, `app_status`, `stage_no`, `message`,`stage_remark`,`hold_days`,`hold_end_date`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '4', '$stage_no', '$msg','Hold','$hold_days','$hold_end_date', '$created_at', '$ip_address')";

            $sql_query = mysqli_query($con, $insert_query);
            // All Activity Details Santosh
            $sts_dtls = "Hold"; // put action status details
            $sub_sub_module2 = "Bank Limit View";
            $module_dtls = "finance/RXIL/bank_limit/bnk_limit_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End

            if ($sql_query) {
                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `stage_no`,`limit_val` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='4'");
                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->limit_val;
                $stage_num = $rqt_red->stage_no;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_bnk_limit` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "Bank Limit " . $parent_id . " Request Hold By: $created_nm";

                saveNotice($con, $parent_id, "Bank Limit", '', "finance/RXIL/bank_limit/bnk_limit_view.php?id=" . $parent_id . " ", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
                echo 1;
            } else {
                echo 2;
            }
        } else {
            echo 2;
        }
    }
}

//for release action
if (isset($_POST['actionrelease'])) {
    // echo "<pre>";print_r($_POST);exit;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/bank_limit/mng_bnk_limit.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $hold_days = $_POST['holdDays'];
    $parent_id = $_POST['bank_limit_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_bnk_limit";
    $details_table = "fin_rxil_bnk_limit_histry";
    $approve = "app_status";
    $refidcol = "bnk_lmt_id";
    $approvercol = "approved_by";

    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $approveparent_id = $getrecid->id;

    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $approveparent_id = $getrecid->id;

    if ($cashstatus == '0') {
        $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $stage_name = $getstage_details->stage;
    } else {
        $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE '$rate' BETWEEN min_amt AND max_amt AND parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $stage_name = $getstage_details->stage;
    }

    $parallel_dtls = mysqli_query($con, "SELECT `id`,`is_parallel` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
    $get_parallel_details = mysqli_fetch_object($parallel_dtls);
    $is_parallel = $get_parallel_details->is_parallel;

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        if ($stage_no == 0) {
            $update_query = "UPDATE `$main_table` SET `status`='0',`stage_no`='$stage_no' WHERE id = " . $parent_id . "";
        } else {
            $update_query = "UPDATE `$main_table` SET `status`='2' WHERE id = " . $parent_id . "";
        }
        $sqldt = mysqli_query($con, $update_query);

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            if ($stage_no == 0) {
                // $insert_query = "INSERT INTO `$details_table` (`bnk_lmt_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                //                 VALUES ('$parent_id', '$sessionid', '0', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                if ($is_parallel == '1') {
                    $insert_query = "INSERT INTO `$details_table` (`bnk_lmt_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                } else {
                    $insert_query = "INSERT INTO `$details_table` (`bnk_lmt_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                }
            } else {
                // $insert_query = "INSERT INTO `$details_table` (`bnk_lmt_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                //                 VALUES ('$parent_id', '$sessionid', '0', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                if ($is_parallel == '1') {
                    $insert_query = "INSERT INTO `$details_table` (`bnk_lmt_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                } else {
                    $insert_query = "INSERT INTO `$details_table` (`bnk_lmt_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                }
            }

            $sql_query = mysqli_query($con, $insert_query);
            // All Activity Details Santosh
            $sts_dtls = "Released"; // put action status details
            $sub_sub_module2 = "Bank Limit View";
            $module_dtls = "finance/RXIL/bank_limit/bnk_limit_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid , $sub_sub_module, $sub_sub_module2);
            // End
            if ($sql_query) {
                $expnmsg_sql =  "UPDATE $details_table SET app_status ='96'  WHERE bnk_lmt_id = '" . $parent_id . "' AND app_status= 4";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);

                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `stage_no`,`limit_val` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='4'");
                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->limit_val;
                $stage_num = $rqt_red->stage_no;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_bnk_limit` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "Bank Limit " . $parent_id . " Request Hold By: $created_nm";

                saveNotice($con, $parent_id, "Bank Limit", '', "finance/RXIL/bank_limit/bnk_limit_view.php?id=" . $parent_id . " ", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
                echo 1;
            } else {
                echo 2;
            }
        } else {
            echo 2;
        }
    }
}
?>