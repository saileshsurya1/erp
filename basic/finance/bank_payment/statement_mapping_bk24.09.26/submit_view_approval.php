<?php
require_once('../../../auth.php');
require_once('../../../config.php');

// Load config.php first, then set the error log so all errors from this page are saved in mapping_error.log.
// require_once __DIR__ . '/Erro_Log/error_config.php';
// setErrorLog('mapping_error.log');

include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../erp_reports/all_activity/function.php");
require_once('functions.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$datetime  = date('Y-m-d H:i:s');

if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}
if ($_POST['old_sessionid'] == $sessionid) {

    $data       = json_decode($_POST['form_data'], true);
    $parent_id  = mysqli_real_escape_string($con, $data['parent_id']);
    $sub_type   = mysqli_real_escape_string($con, $data['sub_type']);
    $menuid     = mysqli_real_escape_string($con, $data['menu_id']);

    $mstatus    = mysqli_real_escape_string($con, $data['status']);
    $mstage     = mysqli_real_escape_string($con, $data['stage']);
    $req_no     = mysqli_real_escape_string($con, $data['req_no']);

    $created_by = mysqli_real_escape_string($con, $data['created_by']);
    $org_id     = mysqli_real_escape_string($con, $data['org_id']);
    $prj_id     = mysqli_real_escape_string($con, $data['prj_id']);

    $subprj_id  = mysqli_real_escape_string($con, $data['subprj_id']);
    $msg        = mysqli_real_escape_string($con, $_POST['message']);
    $req_amt    = mysqli_real_escape_string($con, $data['amount']);

    $hstatus_nm = mysqli_real_escape_string($con, $data['hstatus_nm']);
    $hstage_nm  = mysqli_real_escape_string($con, $data['hstage_nm']);
    $groupid_nm = mysqli_real_escape_string($con, $data['groupid_nm']);

    $htable_nm     = mysqli_real_escape_string($con, $data['htable']);
    $approveby_nm  = mysqli_real_escape_string($con, $data['approveby_nm']);
    $hparentid_nm  = mysqli_real_escape_string($con, $data['hparentid_nm']);
    
    // $sub_type  = mysqli_real_escape_string($con, $data['sub_type']);
    $benificiary_name  = mysqli_real_escape_string($con, $data['benificiary_name']);
    $transaction_amount  = mysqli_real_escape_string($con, $data['transaction_amount']);

    $dept_id    = getdeptid($con, $created_by);
    $appv_ip    = getUserIpAddr();
    $main_table = "fin_coll_stmt_map";
    $mstatus_nm      = "apv_status";

    $module         = "Finance";
    $sub_module     = "Collection Statement";
    $sub_sub_module = "Mapping Statement";

    $sub_sub_module2 = "Collection Statement View";
    $module_dtls     = "finance/bank_payment/statement_mapping/view_collection_statement.php?id=" . $parent_id;

    $where      = "$hparentid_nm = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $groupid    = getDbResult($con, $groupid_nm, $htable_nm, $where);

    if ($action == 'Approve') {

        // print_r($_POST); die();
        try {
            mysqli_begin_transaction($con);

            $resultdatas    = getapprovaldetails($con, $menuid, $mstage, $req_amt, $parent_id, $mstatus, $htable_nm, $hparentid_nm, $approveby_nm, $hstatus_nm, $prj_id, $subprj_id, $dept_id, $created_by, $org_id, $hstage_nm, $groupid_nm, $groupid);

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
                'Approval Stage No'  => $apprvstageno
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

            if ($nstatus == '1') {
                $notificationmsg = "Collection Statement Request No: " . $req_no . " has been approved successfully.";
                $url             = "finance/bank_payment/statement_mapping/my_statement.php";
                $emp_id_dtls     = $created_by;

                // All Activity Details
                $sts_dtls        = "Final Approved"; // put action status details

                $dynamicData        = getDynamicBeneficiaryJoins($con);
                $beneficiaryCaseSql = $dynamicData['beneficiaryCaseSql'];
                $dynamicJoinSql     = $dynamicData['dynamicJoinSql'];

                //$stmt_details = mysqli_query($con, "SELECT x.id, x.sub_type, x.account_num, x.txn_amt, x.txn_id, x.txn_type, x.beneficiary_id, x.org_id, x.prj_id, x.subprj_id, a.id as bankacc_id, CASE WHEN x.`sub_type` = '1' THEN `bene_1`.`supplier_name` ELSE '' END AS beneficiary_name FROM fin_coll_stmt_map x INNER JOIN fin_bankaccount a ON a.accntnum = x.account_num LEFT JOIN `prj_supplier` `bene_1` ON `bene_1`.`id` = x.`beneficiary_id` WHERE x.id = '$parent_id'");
                $stmt_details = mysqli_query($con, "SELECT x.id, x.sub_type, x.account_num, x.txn_amt, x.txn_id, x.txn_type, x.beneficiary_id,x.txn_date ,x.txn_desc,x.org_id,x.msg, x.prj_id, x.subprj_id, a.id as bankacc_id FROM fin_coll_stmt_map x INNER JOIN fin_bankaccount a ON a.accntnum = x.account_num  WHERE x.id = '$parent_id'");

                if (!$stmt_details) {
                    throw new Exception("Statement Details Query Failed: " . mysqli_error($con));
                }

                if (mysqli_num_rows($stmt_details) == 0) {
                    throw new Exception("No statement details found for ID: " . $parent_id);
                }

                $stmt_result = mysqli_fetch_object($stmt_details);

                if (!$stmt_result) {
                    throw new Exception("Unable to fetch statement details for ID: " . $parent_id);
                }

                // =====================================================
                // Banking Import Entry
                // =====================================================
                $bnimprt_insqry = mysqli_query($con, "INSERT INTO fin_banking_imports (preview_id, transac_dt, account_num, transac_type, transac_amt, payee_name, dscrptn, reference, is_pay_asgnd, is_pay_aprvd) VALUES ('0', '$stmt_result->txn_date', '$stmt_result->account_num', '$stmt_result->txn_type', '$stmt_result->txn_amt', '$benificiary_name', '$stmt_result->txn_desc', '$stmt_result->txn_id', '0', '0')");

                if (!$bnimprt_insqry) {
                    throw new Exception("Bank Import Insert Failed: " . mysqli_error($con));
                }

                $bnimprt_id = mysqli_insert_id($con);

                // =====================================================
                // Payment Entry
                // =====================================================
                $insqry = mysqli_query($con, "INSERT INTO fin_payment_entry (bnkimprt_id, pmt_no, statement_id, bankacc_id, trnsc_type, payment_mode, orgnsn_name, trnscto, payee_nm, pay_assgn_stat, pay_approval_stat, status, frst_apprv, frst_apprv_date) VALUES ('$bnimprt_id','$stmt_result->txn_id','0','$stmt_result->bankacc_id', '$stmt_result->txn_type', 'online', '$stmt_result->org_id', 'Collection', '$benificiary_name', '1', '2', '1', '$sessionid', '$datetime')");

                if (!$insqry) {
                    throw new Exception("Payment Entry Insert Failed: " . mysqli_error($con));
                }

                $pentry_last_id = mysqli_insert_id($con);

                //  Details Table
                // =====================================================
                    $otherchrages = mysqli_query($con, "INSERT INTO `fin_payment_entry_collection` (`payent_id`, `pay_rqst_id`, `debtor_typ`, `clientnm`, `transaction_for`, `unit_nmid`, `prj_id`, `subprj_id`, `col_req_amt`, `paid_col_amt`, `remarks`, `status`, `created_date`) VALUES ('$pentry_last_id','','$sub_type', '$stmt_result->beneficiary_id', ' ', ' ', '$stmt_result->prj_id', '$stmt_result->subprj_id', '$stmt_result->txn_amt','0', '$stmt_result->msg','1', '$datetime')");

                    if (!$otherchrages) {
                        throw new Exception(" Entry Insert Failed: " . mysqli_error($con));
                    }
            } else {
                $url = "finance/bank_payment/statement_mapping/pending_statement.php";
                // Notification
                $notificationmsg = "Collection Statement Request No: " . $req_no . " Approved By: " . $_SESSION['ERP_SESS_FULLNAME'] . " Now Pending For Approval In Your Side, Kindly Check it.";

                $emp_id_dtls = getapprover($con, $menuid, $custage, $nstatus, $prj_id, $subprj_id, $dept_id, $req_amt, $created_by, $htable_nm, $hparentid_nm, $parent_id, $hstatus_nm, $hstage_nm, $approveby_nm, $org_id, $groupid_nm, $groupid);

                // All Activity Details
                $sts_dtls        = "Approved"; // put action status details
            }

            // Update Main & History Tables
            $sql = approval_details($con, $parent_id, $mstatus_nm, $main_table, $htable_nm, $nstatus, $custage, $sessionid, $msg, $remark, $appv_ip, $apstatus, $apprvstageno, $group_id, $datetime);

            if ($sql != 1) {
                throw new Exception('MAIN_&_DETAILS_UPDATE_FAILED');
            }

            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $appv_ip, $created_by, $sub_sub_module, $sub_sub_module2);


            saveNotice($con, $parent_id, "Collection Statement ", '0', $url, $req_amt, $notificationmsg, $emp_id_dtls, $sessionid, $datetime);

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
            $error   = [
                "message" => $e->getMessage(),
                "file"    => $e->getFile(),
                "line"    => $e->getLine(),
                "code"    => $e->getCode()
            ];
            error_log("Error while submitting record (submit_view_approval.php): " . json_encode($error));
            exit;
        }
    } else {
        try {
            $cashstatus       = Checkcashstatus($con, $menuid);

            $recordetails     = mysqli_query($con, "SELECT id FROM module_approval_matrix WHERE menu_id = '$menuid'");
            if (!$recordetails) {
                throw new Exception("Failed to fetch approval matrix: " . mysqli_error($con));
            }

            $getrecid         = mysqli_fetch_object($recordetails);
            if (!$getrecid) {
                throw new Exception("Approval matrix not found.");
            }

            $approveparent_id = $getrecid->id;

            $remark        = $action;
            $hold_days     = mysqli_real_escape_string($con, $_POST['hold_days']);
            $hold_end_dt   = date('Y-m-d', strtotime("+" . $hold_days . " days"));
            $status        = getStatusForActionValue($con, $action);

            $approve       = "apvl_status";
            $where         = "'parent_id' = '$parent_id' ORDER BY `id` DESC LIMIT 1";
            $groupid       = getDbResult($con, 'group_id', $htable_nm, $where);

            if ($cashstatus == '0') {
                $approval_dtls = mysqli_query($con, "SELECT id, stage_no, stage FROM module_approval_matrix_details WHERE parent_id = '$approveparent_id' AND stage_no > '$mstage' ORDER BY stage_no ASC LIMIT 1");
            } else {
                $approval_dtls = mysqli_query($con, "SELECT id, stage_no, stage FROM module_approval_matrix_details WHERE '$req_amt' BETWEEN min_amt AND max_amt AND parent_id = '$approveparent_id' AND stage_no > '$mstage' ORDER BY stage_no ASC LIMIT 1");
            }

            if (!$approval_dtls) {
                throw new Exception("Failed to fetch approval stage: " . mysqli_error($con));
            }

            $getstage_details = mysqli_fetch_object($approval_dtls);
            $stage_name = $getstage_details->stage ?? '';

            $parallel_dtls = mysqli_query($con, "SELECT `id`,`is_parallel` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $mstage . "' ORDER BY stage_no ASC LIMIT 1");
            if (!$parallel_dtls) {
                throw new Exception("Failed to fetch parallel approval details: " . mysqli_error($con));
            }

            $get_parallel_details = mysqli_fetch_object($parallel_dtls);
            $is_parallel = $get_parallel_details->is_parallel;

            // =====================================================
            // REJECT
            // =====================================================
            if ($status == 6) {

                $updatestage_no = $mstage;

                $sql = approval_details($con, $parent_id, $mstatus_nm, $main_table, $htable_nm, $status, $updatestage_no, $sessionid, $msg, $remark, $appv_ip, $status, $updatestage_no, $groupid, $datetime);

                $sts_dtls = "Rejected";
            }
            // =====================================================
            // RELEASE
            // =====================================================
            elseif ($status == 2) {

                $updatestage_no = $mstage;

                $sql = update_collection_statement_action($con, 'release', $parent_id, $mstatus_nm, $main_table, $htable_nm, $status, $updatestage_no, $sessionid, $msg, $remark, $appv_ip, $groupid, $datetime);

                $sts_dtls = "Released";
            }
            // =====================================================
            // RECHECK
            // =====================================================
            elseif ($status == 3) {

                $updatestage_no = 0;

                $sql = update_collection_statement_action($con, 'recheck', $parent_id, $mstatus_nm, $main_table, $htable_nm, $status, $updatestage_no, $sessionid, $msg, $remark, $appv_ip, $groupid, $datetime);

                $sts_dtls = "Rechecked";
            }
            // =====================================================
            // HOLD
            // =====================================================
            elseif ($status == 4) {

                $updatestage_no = $mstage;

                $sql = update_collection_statement_action($con, 'hold', $parent_id, $mstatus_nm, $main_table, $htable_nm, $status, $updatestage_no, $sessionid, $msg, $remark, $appv_ip, $groupid, $datetime, $hold_days, $hold_end_dt);

                $sts_dtls = "Hold";
            } else {
                throw new Exception("Invalid action selected.");
            }

            if ($sql != 1) {
                throw new Exception("Failed to update approval action.");
            }

            // All Activity Details
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $appv_ip, $created_by, $sub_sub_module, $sub_sub_module2);

            $notificationmsg = "Collection Statement Request No: " . $req_no . " " . $status . " By Approver: " . $_SESSION['ERP_SESS_FULLNAME'] . " In " . $stage_name . " Stage";
            saveNotice($con, $parent_id, "Collection Statement", '0', $url, $req_amt, $notificationmsg, $created_by, $sessionid, $datetime);

            echo json_encode([
                'status'  => 1,
                'message' => 'success'
            ]);
        } catch (Exception $e) {

            error_log("Collection Statement Approval Error: " . $e->getMessage());

            echo json_encode([
                'status' => 0,
                'message' => $e->getMessage()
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
function approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $appv_ip, $hstatus, $hstage, $group_id, $created_at)
{
    if ($main_table != "") {
        mysqli_begin_transaction($con);
        try {
            // Update main table
            $result = "UPDATE `$main_table` SET $approve='$status', `stage`='$updatestage_no' WHERE id = " . $parent_id . "";
            if (!mysqli_query($con, $result)) {
                throw new Exception("Main table update failed: " . mysqli_error($con));
            }
            $sql = "INSERT INTO `$details_table`( `parent_id`,`msg`, `hold_days`, `approve_date`, `approve_by`, `sts_remark`, `hstry_stage`,`hold_end_dt`,`hstry_status`,`appv_ip`,`group_id`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$hstage','0000-00-00','$hstatus','$appv_ip','$group_id')";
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

// =====================================================
// COMMON FUNCTION FOR HOLD, RELEASE AND RECHECK
// =====================================================
function update_collection_statement_action($con, $action, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $appv_ip, $group_id, $created_at, $hold_days = 0, $hold_end_dt = '0000-00-00')
{

    // =====================================================
    // Transaction Start
    // =====================================================
    mysqli_begin_transaction($con);

    try {

        if ($action == 'hold') {

            $update_query = "UPDATE `$main_table` SET `$approve` = '$status' WHERE id = '$parent_id'";
            if (!mysqli_query($con, $update_query)) {
                throw new Exception(
                    "Hold main table update failed: " . mysqli_error($con)
                );
            }
            $history_status = $status;
        }

        // =====================================================
        // RELEASE
        // =====================================================
        elseif ($action == 'release') {

            if ($updatestage_no == 0) {
                $update_query = "UPDATE `$main_table` SET `$approve` = '0', `stage` = '$updatestage_no' WHERE id = '$parent_id'";
            } else {
                $update_query = "UPDATE `$main_table` SET `$approve` = '2' WHERE id = '$parent_id'";
            }

            if (!mysqli_query($con, $update_query)) {
                throw new Exception(
                    "Release main table update failed: " . mysqli_error($con)
                );
            }

            // Release history status
            $history_status = '95';

            // Release previous hold record
            $release_hold_query = "UPDATE `$details_table` SET `hstry_status` = '96' WHERE `parent_id` = '$parent_id' AND `hstry_status` = '4'";

            if (!mysqli_query($con, $release_hold_query)) {
                throw new Exception(
                    "Previous hold history update failed: " . mysqli_error($con)
                );
            }
        }

        // =====================================================
        // RECHECK
        // =====================================================
        elseif ($action == 'recheck') {

            $update_query = "UPDATE `$main_table` SET `$approve` = '$status', `stage` = '$updatestage_no' WHERE id = '$parent_id'";
            if (!mysqli_query($con, $update_query)) {
                throw new Exception(
                    "Recheck main table update failed: " . mysqli_error($con)
                );
            }
            $history_status = $status;
        }

        // =====================================================
        // INVALID ACTION
        // =====================================================
        else {
            throw new Exception("Invalid action type");
        }

        // =====================================================
        // INSERT HISTORY
        // =====================================================
        $history_query = "INSERT INTO `$details_table`(`parent_id`, `msg`, `hold_days`, `approve_date`, `approve_by`, `sts_remark`, `hstry_stage`, `hold_end_dt`, `hstry_status`, `appv_ip`, `group_id`) VALUES ('$parent_id', '$msg', '$hold_days', '$created_at', '$sessionid', '$remark', '$updatestage_no', '$hold_end_dt','$history_status', '$appv_ip', '$group_id')";

        if (!mysqli_query($con, $history_query)) {
            throw new Exception(
                "History insert failed: " . mysqli_error($con)
            );
        }

        mysqli_commit($con);

        return 1;
    } catch (Exception $e) {

        mysqli_rollback($con);

        error_log(
            "Collection Statement Action Error: " . $e->getMessage()
        );

        return 2;
    }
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
