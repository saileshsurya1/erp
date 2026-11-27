<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    mysqli_begin_transaction($con);
    try {
        $request_id = mysqli_real_escape_string($con, $_POST['request_id']);
        if (empty($request_id)) {
            throw new Exception("Missing request ID for update.");
        }

        $empid = $_SESSION['ERP_SESS_ID'];
        $updated_on = date('Y-m-d H:i:s');
        $empcode = mysqli_real_escape_string($con, $_POST['empcode']);
        $ipaddress = $_SERVER['REMOTE_ADDR'];
        // FROM section
        $from_org = mysqli_real_escape_string($con, $_POST['from_org']);
        $acc_type_form                = mysqli_real_escape_string($con, $_POST['acc_type_form']);
        $acc_type_to                = mysqli_real_escape_string($con, $_POST['acc_type_to']);

        $from_project = mysqli_real_escape_string($con, $_POST['from_project']);
        $from_subproject = mysqli_real_escape_string($con, $_POST['from_subproject']);
        $from_bank = mysqli_real_escape_string($con, $_POST['from_bank']);
        $from_bank_name_details = mysqli_real_escape_string($con, $_POST['from_bank_name_details']);
        $from_account_name = mysqli_real_escape_string($con, $_POST['from_account_name']);
        $from_account_number = mysqli_real_escape_string($con, $_POST['from_account_number']);
        $from_available_balance = mysqli_real_escape_string($con, $_POST['from_available_balance']);

        // TO section
        $to_org = mysqli_real_escape_string($con, $_POST['to_org']);
        $to_project = mysqli_real_escape_string($con, $_POST['to_project']);
        $to_subproject = mysqli_real_escape_string($con, $_POST['to_subproject']);
        $to_bank = mysqli_real_escape_string($con, $_POST['to_bank']);
        $to_bank_name_details = mysqli_real_escape_string($con, $_POST['to_bank_name_details']);
        $to_account_name = mysqli_real_escape_string($con, $_POST['to_account_name']);
        $to_account_number = mysqli_real_escape_string($con, $_POST['to_account_number']);
        $to_available_balance = mysqli_real_escape_string($con, $_POST['to_available_balance']);

        // Transfer details
        $transfer_amount = mysqli_real_escape_string($con, $_POST['transfer_amount']);
        $res_prn = mysqli_real_escape_string($con, $_POST['res_prn']);
        $purpose_description = mysqli_real_escape_string($con, $_POST['purpose_description']);
        $remarks = mysqli_real_escape_string($con, $_POST['remarks']);
        $payment_type = mysqli_real_escape_string($con, $_POST['emergency']);

        // Validate balances
        $check_frm_bal = getBankBalance($con, $from_account_name);
        $check_to_bal = getBankBalance($con, $to_account_number);

        // if ($transfer_amount > 0 && $check_frm_bal < $transfer_amount && $check_frm_bal > 0) {
        //     throw new Exception("Insufficient balance for this transfer amount.");
        // }
        // if ($check_frm_bal < $check_to_bal) {
        //     throw new Exception("From balance must be greater or equal to To balance.");
        // }

        $attachment_names = [];

        // Keep existing attachments
        $existing_attachments = isset($_POST['old_attachments']) ? $_POST['old_attachments'] : '';
        if (!empty($existing_attachments)) {
            $attachment_names = explode('#', $existing_attachments);
        }

        // Handle new uploads
        if (!empty($_FILES['attachments']['name'][0])) {
            foreach ($_FILES['attachments']['name'] as $key => $name) {
                if (!empty($name)) {
                    $tmp_name = $_FILES['attachments']['tmp_name'][$key];
                    $target_dir = "uploads/";
                    $filename = time() . '_' . basename($name);
                    $target_file = $target_dir . $filename;

                    if (move_uploaded_file($tmp_name, $target_file)) {
                        $attachment_names[] = $filename;
                    }
                }
            }
        }

        // Final attachment string
        $final_attachments = implode('#', $attachment_names);

        // Update main table
        $update_main = "UPDATE internal_fund_transfer SET transfer_amt = '$transfer_amount',respose_person = '$res_prn'," . (!empty($final_attachments) ? "attachments = '$final_attachments'," : "") . " purpose_desc = '$purpose_description',remark = '$remarks',payment_type = '$payment_type',updated_at = '$updated_on',emp_code = '$empcode', approval_status = '0',current_aprvl_stage = '0' WHERE id = '$request_id'";

        if (!mysqli_query($con, $update_main)) {
            throw new Exception("Error updating main record: " . mysqli_error($con));
        }

        // Update FROM record
        $update_from = "UPDATE internal_fund_transfer_details SET prjId = '$from_project',subprjId = '$from_subproject',org_id = '$from_org', account_type='$acc_type_form',bank_name_id = '$from_bank_name_details',bank_id = '$from_bank',acc_name_id = '$from_account_name',acc_number = '$from_account_number',avail_bal = '$from_available_balance' WHERE parent_id = '$request_id' AND type = 'FROM'";

        if (!mysqli_query($con, $update_from)) {
            throw new Exception("Error updating FROM details: " . mysqli_error($con));
        }

        // Update TO record
        $update_to = "UPDATE internal_fund_transfer_details SET prjId = '$to_project',subprjId = '$to_subproject',org_id = '$to_org', account_type='$acc_type_to',bank_name_id = '$to_bank_name_details',bank_id = '$to_bank',acc_name_id = '$to_account_name',acc_number = '$to_account_number',avail_bal = '$to_available_balance' WHERE parent_id = '$request_id' AND type = 'TO'";

        if (!mysqli_query($con, $update_to)) {
            throw new Exception("Error updating TO details: " . mysqli_error($con));
        }
        $detailssql = mysqli_query($con, "INSERT INTO internal_fund_aprvl_msg( `request_id`, `reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`req_status`,`ipaddress`) VALUES('$request_id','$remarks','0','$updated_on','$empid','Updated','0','0000-00-00','0','$ipaddress')");
        if (!$detailssql) {
            throw new Exception("Error inserting INTO history : " . mysqli_error($con));
        }
        $expnmsg_sql =  mysqli_query($con, "UPDATE internal_fund_aprvl_msg SET req_status ='94'  WHERE request_id = '" . $request_id . "'");
        if (!$expnmsg_sql) {
            throw new Exception("Error updating INTO history : " . mysqli_error($con));
        }
        $deptid = getdeptid($con, $empid);
        $url = 'finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php';
        $menuid = getMenuById($con, $url);
        $stage_no = 0;
        $status = 0;
        $histry_dtls = 'internal_fund_aprvl_msg';
        $refcol_nm = 'request_id';
        $rec_id = $request_id;
        $stscolmn = 'req_status';
        $hstg_nm = 'reqaprvstg';
        $dtlsapprovercol = 'stat_msg_by';
        $orgn_id = $from_org;
        $employeeid = getapprover($con, $menuid, $stage_no, $status, $from_project, $from_subproject, $deptid, $transfer_amount, $empid, $histry_dtls, $refcol_nm, $rec_id, $stscolmn, $hstg_nm, $dtlsapprovercol, $orgn_id);
        $notificationmsg = "Internal fund transfer successfylly Updated by " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
        sendWfnotification($con, $notificationmsg, $request_id, "Internal Fund Transfer", $req_no, $transfer_amount, $employeeid, "finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php", '');
        mysqli_commit($con);
        echo json_encode([
            "status" => "success",
            "message" => "Internal Fund Transfer successfully updated"
        ]);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode([
            "status" => "error",
            "message" => $e->getMessage()
        ]);
    }
}

// Helper function to fetch bank balance
function getBankBalance($con, $account_id)
{
    $qry = mysqli_query($con, "SELECT update_amt FROM fin_bankaccount WHERE id='$account_id'");
    $rs = mysqli_fetch_object($qry);
    return $rs ? $rs->update_amt : 0;
}
