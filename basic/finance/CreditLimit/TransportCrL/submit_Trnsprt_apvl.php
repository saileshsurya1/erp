<?php
ob_start();
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once "../../../erp_reports/all_activity/function.php";
include_once('../../../approvalmatrixfunction.php');

$module          = "Finance";
$sub_module      = "Credit Limit";
$sub_sub_module  = "Transport Credit Limit";
$sub_sub_module2 = " ";
$sessionid       = $_SESSION['ERP_SESS_ID'];
$lo_type         = isset($_POST['lo_type']) ? $_POST['lo_type'] : '';
$created_at      = date('Y-m-d H:i:s');
$ip_address      = $_SERVER['REMOTE_ADDR'];
$url             = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=pending";
$menuid          = getMenuById($con, $url);

$eqcr       = "SELECT fullname FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
$efqcr      = mysqli_query($con, $eqcr);
$egqcr      = mysqli_fetch_object($efqcr);
$session_nm = $egqcr->fullname;

// FIX: Read action from POST (lowercase unified key)
$action = isset($_POST['action']) ? strtolower(trim($_POST['action'])) : '';

if (isset($_POST['parent_id'])) {
    $id              = $_POST['parent_id'];
    $sql_fetch       = mysqli_query($con, "SELECT x.* FROM fin_transport_credit_lmt x WHERE x.id='$id'");
    $fetch           = mysqli_fetch_object($sql_fetch);
    $organization_id = $fetch->org_id;
    $created_by      = $fetch->created_by;   // FIX: always from DB, not POST
    $prj_id          = $fetch->prj_id;
    $subprj_id       = $fetch->sub_prj_id;
    $unique_id       = $fetch->unique_id;
    $amount          = $fetch->trnsprt_crdt_lmt_amnt;
    $apval_status    = $fetch->approve_status;
    $stage_num       = $fetch->stage_no;

    $main_table    = "fin_transport_credit_lmt";
    $details_table = "fin_transport_credit_lmt_histry";
    $approve_col   = "approve_status";
    $refidcol      = "trnsprt_crdt_lmt_id";
    $approvercol   = "approve_by";
    $stageNoCol    = "stage_no";

    // Common POST values
    $msg       = isset($_POST['msg']) ? $_POST['msg'] : '';
    $menuid    = isset($_POST['menu_id'])  ? $_POST['menu_id']  : $menuid;
    $stage_no  = isset($_POST['stageno']) ? $_POST['stageno']   : $stage_num;
    $rate      = isset($_POST['amount'])  ? $_POST['amount']    : $amount;
    $group_id  = isset($_POST['group_id']) ? $_POST['group_id'] : '';
    $hold_days = isset($_POST['hold_days']) ? intval($_POST['hold_days']) : 0;
    $dept_id   = getdeptid($con, $created_by);

    // ===================== APPROVE =====================
    // FIX: was checking 'Approve' (capital A) but JS sends 'approve' (lowercase)
    if ($action == 'approve') {
        $group_id_nm = "group_id";
        $where       = "$refidcol = '$id' ORDER BY `id` DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $details_table, $where);

        $resultdatas = getapprovaldetails(
            $con, $menuid, $stage_no, $rate, $id, $apval_status,
            $details_table, $refidcol, $approvercol, $approve_col,
            $prj_id, $subprj_id, $dept_id, $created_by,
            $organization_id, $stageNoCol, $group_id_nm, $group_id
        );

        $nstatus      = $resultdatas[0];
        $custage      = $resultdatas[1];
        $apstatus     = $resultdatas[2];
        $remark       = $resultdatas[3];
        $apprvstageno = $resultdatas[4];
        $apprvgroupid = $resultdatas[5];

        // FIX: removed "echo $result = ..." and "exit" that was dumping SQL and aborting
        $result = "UPDATE `$main_table` SET `$approve_col`='$nstatus', `$stageNoCol`='$custage' , `final_approved_by` = '$sessionid' WHERE id = " . $id . "";
        $sqldt  = mysqli_query($con, $result);

        if ($sqldt) {
            $sql = "INSERT INTO `$details_table`
                        (`trnsprt_crdt_lmt_id`, `message`, `remark`, `stage_no`, `aprv_status`, `group_id`, `ip_address`, `approve_by`, `hold_days`, `hold_end_date`, `created_on`)
                    VALUES
                        ('$id', '$msg', '$remark', '$apprvstageno', '$apstatus', '$apprvgroupid', '$ip_address', '$sessionid', '0', '0000-00-00', NOW())";
            $sql_query = mysqli_query($con, $sql);

            if ($sql_query) {
                if ($nstatus == 1) {
                    $notificationmsg = "Transport Credit Limit is Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
                    saveNotice($con, $id, "Transport Credit Limit", '', $url, '', $notificationmsg, $created_by, $sessionid, $created_at);
                    $sts_dtls    = "Final Approval";
                    $module_dtls = 'finance/CreditLimit/TransportCrL/transport_crdt_lmt_view.php?id=' . $id . '&pg_type=all';
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
                } else {
                    $action_button_show = getapprover(
                        $con, $menuid, $stage_no, $apval_status,
                        $prj_id, $subprj_id, $dept_id, $amount,
                        $created_by, $details_table, $refidcol, $id,
                        'aprv_status', 'stage_no', 'approve_by',
                        $organization_id, 'group_id', $group_id
                    );
                    $notificationmsg = "Transport Credit Limit is Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval on your side.";
                    saveNotice($con, $id, "Transport Credit Limit", '', $url, '', $notificationmsg, $action_button_show, $sessionid, $created_at);
                    $sts_dtls    = "Approved";
                    $module_dtls = 'finance/CreditLimit/TransportCrL/transport_crdt_lmt_view.php?id=' . $id . '&pg_type=' . $lo_type . '';
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
                }
                echo "APPROVED";
                exit();
            } else {
                echo "FAILED";
                exit();
            }
        } else {
            echo "FAILED";
            exit();
        }
    }

    // ===================== REJECT =====================
    // FIX: was gated behind undefined $appr_code loop — now handled directly
    if ($action == 'cancel') {
        $result = "UPDATE `$main_table` SET `$approve_col`='6', `$stageNoCol`='$stage_no', `final_approved_by` = '$sessionid' WHERE id = " . $id . "";
        $sqldt  = mysqli_query($con, $result);
        if ($sqldt) {
            $sql = "INSERT INTO `$details_table`
                        (`trnsprt_crdt_lmt_id`, `message`, `remark`, `stage_no`, `aprv_status`, `group_id`, `ip_address`, `approve_by`, `hold_days`, `hold_end_date`, `created_on`)
                    VALUES
                        ('$id', '$msg', 'Reject', '$stage_no', '6', '$group_id', '$ip_address', '$sessionid', '0', '0000-00-00', NOW())";
            $sql_query = mysqli_query($con, $sql);
            if ($sql_query) {
                $notificationmsg = "Transport Credit Limit is Rejected By " . $_SESSION['ERP_SESS_FULLNAME'];
                saveNotice($con, $id, "Transport Credit Limit", '', $url, '', $notificationmsg, $created_by, $sessionid, $created_at);
                $sts_dtls    = "Reject";
                $module_dtls = 'finance/CreditLimit/TransportCrL/transport_crdt_lmt_view.php?id=' . $id . '&pg_type=all';
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
                echo "CANCELLED";
                exit();
            } else {
                echo "FAILED";
                exit();
            }
        } else {
            echo "FAILED";
            exit();
        }
    }

    // ===================== RECHECK =====================
    if ($action == 'recheck') {
        $updatestage_no = 0;
        $result = "UPDATE `$main_table` SET `$approve_col`='3', `$stageNoCol`='$updatestage_no', `final_approved_by` = '$sessionid' WHERE id = " . $id . "";
        $sqldt  = mysqli_query($con, $result);
        if ($sqldt) {
            $sql = "INSERT INTO `$details_table`
                        (`trnsprt_crdt_lmt_id`, `message`, `remark`, `stage_no`, `aprv_status`, `group_id`, `ip_address`, `approve_by`, `hold_days`, `hold_end_date`, `created_on`)
                    VALUES
                        ('$id', '$msg', 'Recheck', '$updatestage_no', '3', '$group_id', '$ip_address', '$sessionid', '0', '0000-00-00', NOW())";
            $sql_query = mysqli_query($con, $sql);
            if ($sql_query) {
                $notificationmsg = "Transport Credit Limit is Recheck By " . $_SESSION['ERP_SESS_FULLNAME'];
                saveNotice($con, $id, "Transport Credit Limit", '', $url, '', $notificationmsg, $created_by, $sessionid, $created_at);
                $sts_dtls    = "Recheck";
                $module_dtls = 'finance/CreditLimit/TransportCrL/transport_crdt_lmt_view.php?id=' . $id . '&pg_type=all';
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
                echo "RECHECKED";
                exit();
            } else {
                echo "FAILED";
                exit();
            }
        } else {
            echo "FAILED";
            exit();
        }
    }

    // ===================== HOLD =====================
    if ($action == 'hold') {
        $result = "UPDATE `$main_table` SET `$approve_col`='4' , `final_approved_by` = '$sessionid' WHERE id = " . $id . "";
        $sqldt  = mysqli_query($con, $result);
        if ($sqldt) {
            $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
            $sql = "INSERT INTO `$details_table`
                        (`trnsprt_crdt_lmt_id`, `message`, `remark`, `stage_no`, `aprv_status`, `group_id`, `ip_address`, `approve_by`, `hold_days`, `hold_end_date`, `created_on`)
                    VALUES
                        ('$id', '$msg', 'Hold', '0', '4', '$group_id', '$ip_address', '$sessionid', '$hold_days', '$hold_end_date', NOW())";
            $sql_query = mysqli_query($con, $sql);
            if ($sql_query) {
                $notificationmsg = "Transport Credit Limit is Hold By " . $_SESSION['ERP_SESS_FULLNAME'];
                saveNotice($con, $id, "Transport Credit Limit", '', $url, '', $notificationmsg, $created_by, $sessionid, $created_at);
                $sts_dtls    = "Hold";
                $module_dtls = 'finance/CreditLimit/TransportCrL/transport_crdt_lmt_view.php?id=' . $id . '&pg_type=all';
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
                echo "HOLD";  // FIX: was "Hold", JS now checks "HOLD" (uppercase consistent)
                exit();
            } else {
                echo "FAILED";
                exit();
            }
        } else {
            echo "FAILED";
            exit();
        }
    }

    // ===================== RELEASE =====================
    if ($action == 'release') {
        if ($stage_no == 0) {
            $result = "UPDATE `$main_table` SET `$approve_col`='0', `$stageNoCol`='0' WHERE id = " . $id . "";
        } else {
            $result = "UPDATE `$main_table` SET `$approve_col`='2' WHERE id = " . $id . "";
        }
        $sqldt = mysqli_query($con, $result);
        if ($sqldt) {
            $sql = "INSERT INTO `$details_table`
                        (`trnsprt_crdt_lmt_id`, `message`, `remark`, `stage_no`, `aprv_status`, `group_id`, `ip_address`, `approve_by`, `hold_days`, `hold_end_date`, `created_on`)
                    VALUES
                        ('$id', '$msg', 'Release', '$stage_no', '95', '$group_id', '$ip_address', '$sessionid', '0', '0000-00-00', NOW())";
            $sql_query = mysqli_query($con, $sql);
            if ($sql_query) {
                $expnmsg_sql=  "UPDATE $details_table SET aprv_status ='96'  WHERE trnsprt_crdt_lmt_id = '".$id."' AND aprv_status= '4' ";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);
                $notificationmsg = "Transport Credit Limit is Released By " . $_SESSION['ERP_SESS_FULLNAME'];
                saveNotice($con, $id, "Transport Credit Limit", '', $url, '', $notificationmsg, $created_by, $sessionid, $created_at);
                $sts_dtls    = "Released";
                $module_dtls = 'finance/CreditLimit/TransportCrL/transport_crdt_lmt_view.php?id=' . $id . '&pg_type=all';
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
                echo "RELEASED";  // FIX: was "Release", JS now checks "RELEASED" (uppercase consistent)
                exit();
            } else {
                echo "FAILED";
                exit();
            }
        } else {
            echo "FAILED";
            exit();
        }
    }
}
?>