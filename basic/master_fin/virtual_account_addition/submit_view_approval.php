<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../erp_reports/all_activity/function.php");
date_default_timezone_set("Asia/Calcutta");
$sessionid = $_SESSION['ERP_SESS_ID'];
$datetime = date('Y-m-d H:i:s');

if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}

if ($_POST['old_sessionid'] == $sessionid) {
    $module          = "Master Data";
    $sub_module      = "Finance";
    $sub_sub_module  = "Virtual Account Addition";
    $sub_sub_module2 = "Virtual Account Addition View";
    $module_dtls     = "master_fin/virtual_account_addition/view_virtual_account.php?id=" . $_POST['parent_id'];
    if ($action == 'Approve') {
        try {
            mysqli_begin_transaction($con);
            // Inputs
            $msg          = mysqli_real_escape_string($con, $_POST['message']);
            $menuid       = mysqli_real_escape_string($con, $_POST['menu_id']);
            $apval_status = mysqli_real_escape_string($con, $_POST['status']);
            $created_by   = mysqli_real_escape_string($con, $_POST['created_by']);
            $parent_id    = mysqli_real_escape_string($con, $_POST['parent_id']);

            // Additional Inputs
            $dept_id      = getdeptid($con, $created_by);
            $stage_no     = mysqli_real_escape_string($con, $_POST['stage']);
            $req_amt      = '';
            $req_no       = mysqli_real_escape_string($con, $_POST['req_no']);
            $created_at   = date('Y-m-d H:i:s');
            $ip_address   = getUserIpAddr();

            // Table Configuration
            $main_table     = "fin_beneficiary_virtual_accuntdtls";
            $details_table  = "fin_beneficiary_virtual_accunt_apvl";

            $hstatus        = "act_status";
            $refidcol       = "benficary_acunt_id";
            $approvercol    = "aprvl_id";
            $approve        = "apvl_status";

            $project_id     = mysqli_real_escape_string($con, $_POST['prj_id']);
            $sub_project_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $org_id         = mysqli_real_escape_string($con, $_POST['org_id']);

            $stage_no_name  = "aprvl_stage";
            $group_id_name  = "group_id";

            // Fetch Group ID
            $where       = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
            $groupid     = getDbResult($con, $group_id_name, $details_table, $where);

            // echo $menuid, $stage_no, $req_amt, $parent_id, $apval_status, $details_table, $refidcol, $approvercol, $hstatus, $project_id, $sub_project_id, $dept_id, $created_by, $org_id, $stage_no_name, $group_id_name, $groupid;exit;
            $resultdatas    = getapprovaldetails($con, $menuid, $stage_no, $req_amt, $parent_id, $apval_status, $details_table, $refidcol, $approvercol, $hstatus, $project_id, $sub_project_id, $dept_id, $created_by, $org_id, $stage_no_name, $group_id_name, $groupid);
            // Validate resultdatas
            if (empty($resultdatas) || !is_array($resultdatas) || count($resultdatas) < 6) {
                throw new Exception('Invalid approval data returned');
            }

            // Extract values
            list($nstatus, $custage, $apstatus, $remark, $apprvstageno, $group_id) = $resultdatas;

            // Validate each field
            $fields = [
                'Next Status'        => $nstatus,
                'Current Stage'      => $custage,
                'Approval Status'    => $apstatus,
                'Remark'             => $remark,
                'Approval Stage No'  => $apprvstageno,
                'Group ID'           => $group_id
            ];

            $missing = [];

            foreach ($fields as $key => $value) {
                if ($value === null || $value === '') {
                    $missing[] = $key;
                }
            }

            if (!empty($missing)) {
                throw new Exception("Missing Approval Data: " . implode(', ', $missing));
            }

            // Fetch Approver Name
            $emp_dtls    = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = " . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm  = $emp_created->fullname;
            if ($nstatus == '1') {
                $notificationmsg = "Virtual Account Request No: " . $req_no . " has been approved successfully.";
                $url             = "master_fin/virtual_account_addition/my_virtual_account.php";
                $emp_id_dtls     = $created_by;

                // All Activity Details
                $sts_dtls        = "Final Approved"; // put action status details
            } else {
                $url             = "master_fin/virtual_account_addition/pending_virtual_account.php";
                // Notification
                $notificationmsg = "Virtual Account Request No: " . $req_no . " Approved By: " . $created_nm . " Now Pending For Approval In Your Side, Kindly Check it.";
                $statuscol      = 'act_status';
                $stage_nm       = "aprvl_stage";
                $org_id         = $org_id;
                $getfield_id    = 'approve_by';
                $tblid          = 'id';
                $stage_nm       = "stage";
                $group_id_name  = 'group_id';
                $where          = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
                $groupid        = getDbResult($con, 'group_id', $details_table, $where);
                // Get Next Approver
                $emp_id_dtls = getapprover($con, $menuid, $custage, $nstatus, $project_id, $sub_project_id, $dept_id, $req_amt, $created_by, $details_table, $refidcol, $parent_id, $statuscol, $stage_no_name, $approvercol, $org_id, $group_id_name, $groupid);

                // All Activity Details
                $sts_dtls        = "Approved"; // put action status details
            }

            // Update Main & History Tables
            $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $nstatus, $custage, $sessionid, $msg, $remark, $ip_address, $apstatus, $apprvstageno, $group_id);

            if ($sql != 1) {
                throw new Exception('MAIN_&_DETAILS_UPDATE_FAILED');
            }

            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);


            saveNotice($con, $parent_id, "Creditor " . $_POST['type_name'], '0', $url, $req_amt, $notificationmsg, $emp_id_dtls, $sessionid, $datetime);

            // 🔹 Commit Transaction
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

        $project_id     = mysqli_real_escape_string($con, $_POST['prj_id']);
        $sub_project_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
        $org_id         = mysqli_real_escape_string($con, $_POST['org_id']);

        $cashstatus       = Checkcashstatus($con, $menuid);
        $recordetails     = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid         = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;

        $remark        = $action;
        $hold_days     = mysqli_real_escape_string($con, $_POST['hold_days']);
        $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
        $req_amt       = '';
        $ip_address    = getUserIpAddr();
        $status        = getStatusForActionValue($con, $action, $stage_no);

        $main_table    = "fin_beneficiary_virtual_accuntdtls";
        $details_table = "fin_beneficiary_virtual_accunt_apvl";
        $approve       = "apvl_status";
        $where         = "benficary_acunt_id = $parent_id ORDER BY `id` DESC LIMIT 1";
        $group_id       = getDbResult($con, 'group_id', $details_table, $where);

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
            $updatestage_no = $stage_no;
            $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $status, $updatestage_no, $group_id);

            // All Activity Details
            $sts_dtls        = "Rejected";
        } elseif ($status == 2) { // Release
            $updatestage_no = $stage_no;
            $sql = release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel, $group_id);

            // All Activity Details
            $sts_dtls        = "Released";
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;
            $sql = recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $group_id);

            // All Activity Details
            $sts_dtls        = "Rechecked";
        } elseif ($status == 4) { // Hold
            $updatestage_no = $stage_no;
            $sql = hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address, $group_id);

            // All Activity Details
            $sts_dtls        = "Hold";
        }

        // All Activity Details
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);

        if ($sql == 1) {
            $emp_dtls        = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created     = mysqli_fetch_object($emp_dtls);
            $created_nm      = $emp_created->fullname;
            $emp_id_dtls     = getapprover($con, $menuid, $stage_no, $approve, $project_id, $sub_project_id, $dept_id, $req_amt, $created_by, $details_table, 'benficary_acunt_id', $parent_id, 'act_status', 'aprvl_stage', 'aprvl_id', $org_id, 'group_id', $groupid);
            $notificationmsg = "Virtual Account Request No: " . $req_no . " " . $status . " By Approver: " . $created_nm . " In " . $stage_name . " Stage";
            saveNotice($con, $parent_id, "Virtual Account", '0', $url, $req_amt, $notificationmsg, $created_by, $sessionid, $datetime);
            echo json_encode([
                'status'  => 1,
                'message' => 'success'
            ]);
        } else {
            echo json_encode([
                'status'  => 0,
                'message' => 'error'
            ]);
        }
    }
} else {
    echo json_encode([
        'status'  => 0,
        'message' => 'You are not the assigned approver for this request'
    ]);
}
// Functions for Approve actions
function approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $hstatus, $hstage, $group_id)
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
            $sql = "INSERT INTO `$details_table`( `benficary_acunt_id`,`msg`, `hold_days`, `updated_on`, `aprvl_id`, `remarks`, `aprvl_stage`,`hold_end_date`,`act_status`,`ip_address`,`group_id`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$hstage','0000-00-00','$hstatus','$ip_address','$group_id')";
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
function hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address, $group_id)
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
        $sql = "INSERT INTO `$details_table`( `benficary_acunt_id`,`msg`, `hold_days`, `updated_on`, `aprvl_id`, `remarks`, `aprvl_stage`,`hold_end_date`,`act_status`,`ip_address`,`group_id`) VALUES('$parent_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status','$ip_address','$group_id')";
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
function release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel, $group_id)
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
                $sql = "INSERT INTO `$details_table`( `benficary_acunt_id`,`msg`, `hold_days`, `updated_on`, `aprvl_id`, `remarks`, `aprvl_stage`,`hold_end_date`,`act_status`,`ip_address`,`group_id`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address' ,'$group_id')";
            } else {
                $sql = "INSERT INTO `$details_table`( `benficary_acunt_id`,`msg`, `hold_days`, `updated_on`, `aprvl_id`, `remarks`, `aprvl_stage`,`hold_end_date`,`act_status`,`ip_address`,`group_id`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address','$group_id')";
            }
        } else {
            if ($is_parallel == '1') {
                $sql = "INSERT INTO `$details_table`( `benficary_acunt_id`,`msg`, `hold_days`, `updated_on`, `aprvl_id`, `remarks`, `aprvl_stage`,`hold_end_date`,`act_status`,`ip_address`,`group_id`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address','$group_id')";
            } else {
                $sql = "INSERT INTO `$details_table`( `benficary_acunt_id`,`msg`, `hold_days`, `updated_on`, `aprvl_id`, `remarks`, `aprvl_stage`,`hold_end_date`,`act_status`,`ip_address`,`group_id`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address','$group_id')";
            }
        }
        if (!mysqli_query($con, $sql)) {
            throw new Exception("Details table insert failed: " . mysqli_error($con));
        }
        if (!mysqli_query($con, "UPDATE $details_table SET act_status ='96'  WHERE `benficary_acunt_id` = '" . $parent_id . "' AND act_status= '4'")) {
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
function recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $group_id)
{
    $created_at = date('Y-m-d H:i:s');
    mysqli_begin_transaction($con);
    try {
        $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        if (!mysqli_query($con, $result)) {
            throw new Exception("Main table update failed: " . mysqli_error($con));
        }
        $sql = "INSERT INTO `$details_table`(`benficary_acunt_id`,`msg`, `hold_days`, `updated_on`, `aprvl_id`, `remarks`, `aprvl_stage`,`hold_end_date`,`act_status`,`ip_address`,`group_id`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','$status','$ip_address','$group_id')";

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
function getStatusForActionValue($con, $actionValue, $stage_no)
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
