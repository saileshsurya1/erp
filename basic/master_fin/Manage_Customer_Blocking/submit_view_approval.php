<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Calcutta");
$sessionid = $_SESSION['ERP_SESS_ID'];
$datetime = date('Y-m-d H:i:s');

if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}

if (ucfirst($action) == 'Approve') {
    mysqli_begin_transaction($con);
    try {
        $msg          = mysqli_real_escape_string($con, $_POST['message']);
        $menuid       = mysqli_real_escape_string($con, $_POST['menu_id']);
        $apval_status = mysqli_real_escape_string($con, $_POST['status']);
        $created_by   = mysqli_real_escape_string($con, $_POST['created_by']);
        $parent_id    = mysqli_real_escape_string($con, $_POST['parent_id']);
        $dept_id      = getdeptid($con, $created_by);
        $stage_no     = mysqli_real_escape_string($con, $_POST['stage']);
        $req_amt      = '';
        $req_no       = mysqli_real_escape_string($con, $_POST['req_no']);
        $created_at   = date('Y-m-d H:i:s');
        $ip_address   = getUserIpAddr();

        $main_table     = "fin_customer_blocking";
        $details_table  = "fin_customer_blocking_history";
        $hstatus        = "status"; // history table status column name
        $refidcol       = "parent_id"; // parent id coulmn name in approval details table
        $approvercol    = "approve_by"; // approved by column name in approval details table
        $approve        = "apv_status"; // main table approve status column name
        $prj_id         = mysqli_real_escape_string($con, $_POST['prj_id']);
        $subprj_id      = mysqli_real_escape_string($con, $_POST['subprj_id']);
        $org_id         = mysqli_real_escape_string($con, $_POST['org_id']);
        $stage_no_name  = "stage"; // history table stage column name
        $resultdatas   = getapprovaldetails($con, $menuid, $stage_no, $req_amt, $parent_id, $apval_status, $details_table, $refidcol, $approvercol, $hstatus, $prj_id, $subprj_id, $dept_id, $created_by, $org_id, $stage_no_name);
        if (!$resultdatas) {
            throw new Exception('APPROVAL_DETAILS_FAILED');
        }
        // print_r($resultdatas);exit;
        list($nstatus, $custage, $apstatus, $remark, $apprvstageno, $apprvgroupid) = $resultdatas;
        // for notification
        $emp_dtls      = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created   = mysqli_fetch_object($emp_dtls);
        $created_nm    = $emp_created->fullname;
        $last_id       = $parent_id;
        if (!in_array($_POST['blk_unblk'], ['0', '1'], true)) {
            throw new Exception('BLOCK_UNBLOCK_VALUE_INVALID');
        }
        $blkunblk      = [1 => ['Blocking', '0'], 0 => ['Unblocking', '1']];
        if ($nstatus == '1') {
            $customer_id = intval($_POST['customer_id']);
            $blk_unblk   = $blkunblk[$_POST['blk_unblk']][1];
            $blockQuery  = mysqli_query($con, "UPDATE fin_customers SET status = '$blk_unblk' WHERE id = $customer_id");
            if (!$blockQuery) {
                throw new Exception('CREDITOR_STATUS_UPDATE_FAILED');
            }
            $emp_id_dtls     = $created_by;
            $url             = "master_fin/Manage_Customer_Blocking/my_customer_blocking.php?type={$_POST['blk_unblk']}";
            $notificationmsg = "Customer " . $blkunblk[$_POST['blk_unblk']][0] .  " Request No: " . $req_no . " has been approved successfully.";
        } else {
            $table           = 'fin_creditor_blocking_history';
            $fieldname       = 'parent_id';
            $refid           = $parent_id;
            $statuscol       = 'status';
            $stage_nm        = "stage";
            $getfield_id     = 'approve_by';
            $url             = "master_fin/Manage_Customer_Blocking/pending_customer_blocking.php?type={$_POST['blk_unblk']}";
            $emp_id_dtls     = getapprover($con, $menuid, $custage, $nstatus, $prj_id, $subprj_id, $dept_id, $req_amt, $created_by, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id);
            $notificationmsg = "Customer " . $blkunblk[$_POST['blk_unblk']][0] . " Request No: " . $req_no . "  Approved By :  " . $created_nm . " Now Pending For Approval In Your Side, Kindly Check it."; //notification msg
        }
        $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $nstatus, $custage, $sessionid, $msg, $remark, $ip_address, $apstatus, $apprvstageno);
        if ($sql != 1) {
            throw new Exception('MAIN_&_DETAILS_UPDATE_FAILED');
        }
        saveNotice($con, $last_id, "Customer " . $blkunblk[$_POST['blk_unblk']][0], '0', $url, $req_amt, $notificationmsg, $emp_id_dtls, $sessionid, $datetime);
        mysqli_commit($con);
        echo json_encode([
            'status'  => 1,
            'message' => 'success'
        ]);
        exit;
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode([
            'status'   => 0,
            'message'  => $e->getMessage()
        ]);
        exit;
    }
} else {
    $msg          = mysqli_real_escape_string($con, $_POST['message']);
    $menuid       = mysqli_real_escape_string($con, $_POST['menu_id']);
    $apval_status = mysqli_real_escape_string($con, $_POST['status']);
    $created_by   = mysqli_real_escape_string($con, $_POST['created_by']);
    $parent_id    = mysqli_real_escape_string($con, $_POST['parent_id']);
    $req_no       = mysqli_real_escape_string($con, $_POST['req_no']);
    $dept_id      = getdeptid($con, $created_by);
    $stage_no     = mysqli_real_escape_string($con, $_POST['stage']);
    $created_at   = date('Y-m-d H:i:s');

    $cashstatus       = Checkcashstatus($con, $menuid);
    $recordetails     = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid         = mysqli_fetch_object($recordetails);
    $approveparent_id = $getrecid->id;

    $remark        = ucfirst($_POST['action']);
    $hold_days     = mysqli_real_escape_string($con, $_POST['hold_days']);
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    $req_amt       = '';
    $ip_address    = getUserIpAddr();
    $status        = getStatusForActionValue($con, $remark);
    $main_table    = "fin_customer_blocking";
    $details_table = "fin_customer_blocking_history";
    $approve       = "apv_status";
    $prj_id        = mysqli_real_escape_string($con, $_POST['prj_id']);
    $subprj_id     = mysqli_real_escape_string($con, $_POST['subprj_id']);
    $org_id        = mysqli_real_escape_string($con, $_POST['org_id']);

    if ($cashstatus == '0') {
        $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $stage_name = $getstage_details->stage;
    } else {
        $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE '$req_amt' BETWEEN min_amt AND max_amt AND parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $stage_name = $getstage_details->stage;
    }
    $parallel_dtls = mysqli_query($con, "SELECT `id`,`is_parallel` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
    $get_parallel_details = mysqli_fetch_object($parallel_dtls);
    $is_parallel = $get_parallel_details->is_parallel;

    if ($status == 6) { // Reject
        $actionValue    = 'Reject';
        $updatestage_no = $stage_no;
        $sql            = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $status, $updatestage_no);
    } elseif ($status == 2) { // Release
        $actionValue    = 'Release';
        $updatestage_no = $stage_no;
        $sql            = release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel);
    } elseif ($status == 3) { // Recheck
        $actionValue    = 'Recheck';
        $updatestage_no = 0;
        $sql            = recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address);
    } elseif ($status == 4) { // Hold
        $actionValue    = 'Hold';
        $updatestage_no = $stage_no;
        $sql            = hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address);
    }

    if ($sql == 1) {
        $emp_dtls        = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created     = mysqli_fetch_object($emp_dtls);
        $created_nm      = $emp_created->fullname;
        $blkunblk_name   = $_POST['blk_unblk'] == 1 ? 'Blocking' : 'Unblocking';
        $table           = $details_table;
        $fieldname       = 'parent_id';
        $refid           = $parent_id;
        $statuscol       = 'status';
        $stage_nm        = "stage";
        $getfield_id     = 'approve_by';
        $emp_id_dtls     = getapprover($con, $menuid, $stage_no, $status, $prj_id, $subprj_id, $dept_id, $req_amt, $created_by, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id);
        $notificationmsg = "Customer " . $blkunblk_name . " Request No: " . $req_no . " " . $actionValue . " By Approver: " . $created_nm . " In " . $stage_name . " Stage";
        saveNotice($con, $parent_id, "Customer " . $blkunblk_name, '0', $url, $req_amt, $notificationmsg, $created_by, $sessionid, $datetime);
        echo json_encode([
            'status'  => 1,
            'message' => 'success'
        ]);
        exit;
    } else {
        echo json_encode([
            'status'  => 1,
            'message' => 'success'
        ]);
        exit;
    }
}
// Functions for Approve actions
function approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $hstatus, $hstage)
{
    $created_at = date('Y-m-d H:i:s');
    if ($main_table != "") {
        mysqli_begin_transaction($con);
        try {
            // Update main table
            $result = "UPDATE `$main_table` SET $approve='$status', `stage_no`='$updatestage_no' WHERE id = " . $parent_id . "";
            if (!mysqli_query($con, $result)) {
                throw new Exception("Main table update failed: " . mysqli_error($con));
            }
            $sql = "INSERT INTO `$details_table`( `parent_id`,`msg`, `hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`,`status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$hstage','0000-00-00','$hstatus','$ip_address')";
            if (!mysqli_query($con, $sql)) {
                throw new Exception("Details table insert failed: " . mysqli_error($con));
            }
            mysqli_commit($con);
            return 1;
        } catch (Exception $e) {
            mysqli_rollback($con);
            echo "Error: " . $e->getMessage();
            return 2;
        }
    }
}
// Functions for Hold actions
function hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address)
{
    $created_at = date('Y-m-d H:i:s');
    mysqli_begin_transaction($con);
    try {
        if ($main_table != "" && $approve != "") {
            if ($status == 4) {
                $result = "UPDATE `$main_table` SET `$approve`='$status' WHERE id = " . $parent_id . "";
                if (!mysqli_query($con, $result)) {
                    throw new Exception("Main table update failed: " . mysqli_error($con));
                }
            }
        }
        $sql = "INSERT INTO `$details_table`( `parent_id`, `msg`, `hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`, `hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status','$ip_address')";
        if (!mysqli_query($con, $sql)) {
            throw new Exception("Details table insert failed: " . mysqli_error($con));
        }
        mysqli_commit($con);
        return 1;
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo "Error: " . $e->getMessage();
        return 2;
    }
}
// Functions for Release actions
function release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel)
{
    $created_at = date('Y-m-d H:i:s');
    mysqli_begin_transaction($con);
    try {
        if ($updatestage_no == 0) {
            $result = "UPDATE `$main_table` SET `$approve`='0', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        } else {
            $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $parent_id . "";
        }
        if (!mysqli_query($con, $result)) {
            throw new Exception("Main table update failed: " . mysqli_error($con));
        }
        if ($updatestage_no == 0) {
            if ($is_parallel == '1') {
                $sql = "INSERT INTO `$details_table`( `parent_id`, `msg`,`hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address')";
            } else {
                $sql = "INSERT INTO `$details_table`( `parent_id`, `msg`,`hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address')";
            }
        } else {
            if ($is_parallel == '1') {
                $sql = "INSERT INTO `$details_table`( `parent_id`, `msg`,`hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address')";
            } else {
                $sql = "INSERT INTO `$details_table`( `parent_id`, `msg`,`hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address')";
            }
        }
        if (!mysqli_query($con, $sql)) {
            throw new Exception("Details table insert failed: " . mysqli_error($con));
        }
        if (!mysqli_query($con, "UPDATE $details_table SET status ='96'  WHERE `parent_id` = '" . $parent_id . "' AND status= '4'")) {
            throw new Exception("Update history table failed: " . mysqli_error($con));
        }
        mysqli_commit($con);
        return 1;
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo "Error: " . $e->getMessage();
        return 2;
    }
}
// Functions for Recheck actions
function recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address)
{
    $created_at = date('Y-m-d H:i:s');
    mysqli_begin_transaction($con);
    try {
        $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        if (!mysqli_query($con, $result)) {
            throw new Exception("Main table update failed: " . mysqli_error($con));
        }
        $sql = "INSERT INTO `$details_table`(`parent_id`, `msg`,`hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','$status','$ip_address')";

        if (!mysqli_query($con, $sql)) {
            throw new Exception("Details table insert failed: " . mysqli_error($con));
        }
        mysqli_commit($con);
        return 1;
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo "Error: " . $e->getMessage();
        return 2;
    }
}
// Get User IP Address
function getUserIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}
// Functions for Approve actions
function getStatusForActionValue($con, $actionValue)
{
    switch ($actionValue) {
        case 'Reject':
            return 6;
            break;
        case 'Release':
            return 2;
            break;
        case 'Recheck':
            return 3;
            break;
        case 'Hold':
            return 4;
            break;
        default:
            return 0;
    }
}
