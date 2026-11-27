<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    mysqli_begin_transaction($con);
    try {
        // Generate request number
        $prefix = "INFT/";
        $res = mysqli_query($con, "SELECT MAX(CAST(SUBSTRING(request_num, 6) AS UNSIGNED)) AS max_no FROM internal_fund_transfer");
        $row = mysqli_fetch_assoc($res);
        $next_no = ($row['max_no'] !== null) ? $row['max_no'] + 1 : 1;
        $req_no = $prefix . $next_no;

        $empid = $_SESSION['ERP_SESS_ID'];

        // FROM section
        $from_org                = mysqli_real_escape_string($con, $_POST['from_org']);
        $acc_type_form                = mysqli_real_escape_string($con, $_POST['acc_type_form']);
        $acc_type_to                = mysqli_real_escape_string($con, $_POST['acc_type_to']);
        $from_project            = mysqli_real_escape_string($con, $_POST['from_project']);
        $from_subproject         = mysqli_real_escape_string($con, $_POST['from_subproject']);
        $from_bank               = mysqli_real_escape_string($con, $_POST['from_bank']);
        $from_bank_name_details  = mysqli_real_escape_string($con, $_POST['from_bank_name_details']);
        $from_account_name       = mysqli_real_escape_string($con, $_POST['from_account_name']);
        $from_account_number     = mysqli_real_escape_string($con, $_POST['from_account_number']);
        $from_available_balance  = mysqli_real_escape_string($con, $_POST['from_available_balance']);
        $from_type               = mysqli_real_escape_string($con, $_POST['from_type']);
        // TO section
        $to_org                  = mysqli_real_escape_string($con, $_POST['to_org']);
        $to_project              = mysqli_real_escape_string($con, $_POST['to_project']);
        $to_subproject           = mysqli_real_escape_string($con, $_POST['to_subproject']);
        $to_bank                 = mysqli_real_escape_string($con, $_POST['to_bank']);
        $to_bank_name_details    = mysqli_real_escape_string($con, $_POST['to_bank_name_details']);
        $to_account_name         = mysqli_real_escape_string($con, $_POST['to_account_name']);
        $to_account_number       = mysqli_real_escape_string($con, $_POST['to_account_number']);
        $to_available_balance    = mysqli_real_escape_string($con, $_POST['to_available_balance']);
        $to_type                 = mysqli_real_escape_string($con, $_POST['to_type']);
        // Transfer details
        $transfer_amount         = mysqli_real_escape_string($con, $_POST['transfer_amount']);
        $transfer_amount_words   = mysqli_real_escape_string($con, $_POST['transfer_amount_words']);
        $res_prn                 = mysqli_real_escape_string($con, $_POST['res_prn']);
        $purpose_description     = mysqli_real_escape_string($con, $_POST['purpose_description']);
        $remarks                 = mysqli_real_escape_string($con, $_POST['remarks']);
        $payment_type            = mysqli_real_escape_string($con, $_POST['emergency']);
        $created_on              = date('Y-m-d H:i:s');
        $empcode = mysqli_real_escape_string($con, $_POST['empcode']);
        // File upload
        $attachment_names = [];

        if (!empty($_FILES['attachment']['name'][0])) {
            $target_dir = "uploads/";

            foreach ($_FILES['attachment']['name'] as $key => $filename) {
                $tmp_name = $_FILES['attachment']['tmp_name'][$key];
                $basename = basename($filename);
                $target_file = $target_dir . $basename;

                if (move_uploaded_file($tmp_name, $target_file)) {
                    $attachment_names[] = $basename;
                }
            }
        }
        $attachment_string = implode('#', $attachment_names);
        $check_bal_frm_qry = mysqli_query($con, "SELECT update_amt FROM fin_bankaccount WHERE id='$from_account_name'");
        $check_bal_frm_rslt = mysqli_fetch_object($check_bal_frm_qry);
        $check_frm_bal = $check_bal_frm_rslt->update_amt;
        $check_bal_to_qry = mysqli_query($con, "SELECT update_amt FROM fin_bankaccount WHERE id='$to_account_number'");
        $check_bal_to_rslt = mysqli_fetch_object($check_bal_to_qry);
        $check_to_bal = $check_bal_to_rslt->update_amt;

        // 13-12-2025 #Sreehdar [ hear there is no chekcing of amount validationa and there is no updating amount in fin_bankaccount so i am not chaning any process for working captial also i am only doing what i have got insctucted if need to update the remaing balance amount then there is lots of work is need to do ]
        // Bleow code block is not used anywerehere 13-12-2025 #sreedhar
        $attachment_string = implode('#', $attachment_names);
        $check_bal_frm_qry = mysqli_query($con, "SELECT update_amt FROM fin_bankaccount WHERE id='$from_account_name'");
        $check_bal_frm_rslt = mysqli_fetch_object($check_bal_frm_qry);
        $check_frm_bal = $check_bal_frm_rslt->update_amt;
        $check_bal_to_qry = mysqli_query($con, "SELECT update_amt FROM fin_bankaccount WHERE id='$to_account_number'");
        $check_bal_to_rslt = mysqli_fetch_object($check_bal_to_qry);
        $check_to_bal = $check_bal_to_rslt->update_amt;
        // if ($transfer_amount > 0 && $check_frm_bal < $transfer_amount && $check_frm_bal > 0) {
        //     throw new Exception("Insufficient balance for this transfer amount.");
        // }
        // if ($check_frm_bal < $check_to_bal) {
        //     throw new Exception("From balance must be greater or equal to To balance.");
        // }
        // Above code block is not used anywerehere 13-12-2025 #sreedhar

        // Insert into main table
        $insert_main = "INSERT INTO internal_fund_transfer(request_num, transfer_amt, respose_person, attachments, purpose_desc, remark, `approval_status`, payment_type,created_by, emp_code,created_at, updated_at)VALUES('$req_no', '$transfer_amount', '$res_prn', '$attachment_string', '$purpose_description', '$remarks', '0','$payment_type', '$empid','$empcode','$created_on', '$created_on')";
        if (!mysqli_query($con, $insert_main)) {
            throw new Exception("Error inserting main record: " . mysqli_error($con));
        }
        $last_id = mysqli_insert_id($con);
        // FROM record
        $sql_from = "INSERT INTO internal_fund_transfer_details(parent_id, type, prjId, subprjId, org_id, account_type,bank_name_id, bank_id, acc_name_id, acc_number, avail_bal)VALUES('$last_id', 'FROM', '$from_project', '$from_subproject', '$from_org', $acc_type_form, '$from_bank_name_details', '$from_bank', '$from_account_name', '$from_account_number', '$from_available_balance')";
        if (!mysqli_query($con, $sql_from)) {
            throw new Exception("Error inserting FROM details: " . mysqli_error($con));
        }
        // TO record
        $sql_to = "INSERT INTO internal_fund_transfer_details(parent_id, type, prjId, subprjId, org_id, account_type,bank_name_id, bank_id, acc_name_id, acc_number, avail_bal)VALUES('$last_id', 'TO', '$to_project', '$to_subproject', '$to_org', $acc_type_to, '$to_bank_name_details', '$to_bank', '$to_account_name', '$to_account_number', '$to_available_balance')";
        if (!mysqli_query($con, $sql_to)) {
            throw new Exception("Error inserting TO details: " . mysqli_error($con));
        }
        $ipaddress = $_SERVER['REMOTE_ADDR'];
        $msg_trans = "Internal fund transfer created successfully.";
        $insertAprvlQry = "INSERT INTO `internal_fund_aprvl_msg`(`request_id`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `req_status`,`stat_msg_by`, `created_on`,`ipaddress`)
                VALUES('$last_id', '$remarks', '0', 'Raised', '0', '$empid','$created_on','$ipaddress')";
        if (!mysqli_query($con, $insertAprvlQry)) {
            throw new Exception("Failed to insert into history table.");
        }
        $deptid = getdeptid($con, $empid);
        $url = 'finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php';
        $menuid = getMenuById($con, $url);
        $stage_no = 0;
        $status = 0;
        $histry_dtls = 'internal_fund_aprvl_msg';
        $refcol_nm = 'request_id';
        $rec_id = $last_id;
        $stscolmn = 'req_status';
        $hstg_nm = 'reqaprvstg';
        $dtlsapprovercol = 'stat_msg_by';
        $orgn_id = $from_org;
        $employeeid = getapprover($con, $menuid, $stage_no, $status, $from_project, $from_subproject, $deptid, $transfer_amount, $empid, $histry_dtls, $refcol_nm, $rec_id, $stscolmn, $hstg_nm, $dtlsapprovercol, $orgn_id);
        $notificationmsg = "Internal fund transfer successfylly requested by " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
        sendWfnotification($con, $notificationmsg, $last_id, "Internal Fund Transfer", $req_no, $transfer_amount, $employeeid, "finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php", '');
        mysqli_commit($con);
        echo json_encode([
            "status" => "success",
            "message" => "Internal Fund Transfer successfully added",
            "req_no" => $req_no
        ]);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode([
            "status" => "error",
            "message" => $e->getMessage()
        ]);
    }
}
