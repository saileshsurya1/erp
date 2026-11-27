<?php
require_once('../../config.php');

if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];

if (isset($_POST['request_number']) && isset($_POST['request_for']) && isset($_POST['request_id'])) {
    $req_num = mysqli_real_escape_string($con, $_POST['request_number']);
    $req_for = mysqli_real_escape_string($con, $_POST['request_for']);
    $req_id = mysqli_real_escape_string($con, $_POST['request_id']);
    $remark = mysqli_real_escape_string($con, $_POST['remark']);
    $IBLRefNo = mysqli_real_escape_string($con, $_POST['iblRefNo']);
    $id = mysqli_real_escape_string($con, $_POST['id']);
    $user_ip = $_SERVER['REMOTE_ADDR'];
    $_SESSION['user_ip'] = $user_ip;
    $date = date("Y-m-d H:i:s");

    if (in_array($req_for, ['Supplier', 'Vendor', 'Transporter', 'Others', 'Operator', 'Rent'])) {
        $req_type = '1';
    } else if ($req_for == 'Expense') {
        $req_type = '2';
    } else if ($req_for == 'Hr') {
        $req_type = '3';
    }
    mysqli_begin_transaction($con);
    try{
        $q_bank_id = mysqli_query($con,"SELECT * FROM fin_online_payment_details WHERE id ='$id'");
        // echo "SELECT * FROM fin_online_payment_details WHERE request_number ='$req_num'";
        $result_q_bank_id = mysqli_fetch_object($q_bank_id);
        // $updpeqr1 = mysqli_query($con, "UPDATE fin_payment_entry SET preqnum = CONCAT('$req_num', '_expired'), pay_approval_stat = '0', pay_assgn_stat = '0' WHERE preqnum = '$req_num'");
        // Update fin_payment_entry table
        $onlinetbupdate = mysqli_query($con, "UPDATE fin_online_payment_details SET expire_status = 1 WHERE id = '$id'");
        if ($req_for == 'Operator') {
            // $o_query = mysqli_query($con, "UPDATE fin_payment_entry_operator SET pay_req_num = CONCAT('$req_num', '_expired') WHERE pay_req_num = '$req_num'");
            // if (!$o_query) {
            //     throw new Exception("Failed to update fin_payment_entry_operator: " . mysqli_error($con));
            // }
        }
        if ($req_for == 'Hr') {
            // $h_query = mysqli_query($con, "UPDATE fin_payment_entry_sal_pro SET sp_req_id = CONCAT('$req_num', '_expired') WHERE sp_req_id = '$req_num'");
            // if (!$h_query) {
            //     throw new Exception("Failed to update fin_payment_entry_sal_pro: " . mysqli_error($con));
            // }
        }
        if($req_type == '1'){
            if($req_for == 'Rent'){
                $payment_status_update = mysqli_query($con, "UPDATE fin_payment_request_rent_details SET payment_status = '0' WHERE payreq_id = '$req_id'");
            }else{
                $payment_status_update = mysqli_query($con, "UPDATE fin_all_pay_request SET payment_status = '0' WHERE pay_request_id = '$req_id'");
            }
        }else if($req_type == '2'){
            $payment_status_update = mysqli_query($con, "UPDATE exp_payment_request SET payment_status = '0' WHERE id = '$req_id'");
        }if($req_type == '3'){
            $payment_status_update = mysqli_query($con, "UPDATE hr_employee_salary_report SET payment_status = '0' WHERE id = '$req_id'");
        }
        $q_bank_id = mysqli_query($con,"SELECT id FROM fin_bankaccount WHERE accntnum = '$result_q_bank_id->debit_account'");
        $reqult_q_bank_id = mysqli_fetch_object($q_bank_id);
        $historyEntry = mysqli_query($con, "INSERT INTO fin_online_payment_details_release_histry (req_type, payreq_id, stg_no, bank_id, apprv_by, apprv_msg, reqstfor, created_on) VALUES ('$req_type', '$req_id', '', '$reqult_q_bank_id->id', '$sessionid', '$remark', '$req_for', '$date')");

        if (!$historyEntry) {
            throw new Exception("Failed to insert into fin_online_payment_details_release_histry: " . mysqli_error($con));
        }
        // Update fin_banking_imports table
        $updpeqr2 = mysqli_query($con, "UPDATE fin_banking_imports SET pr_num = CONCAT('$req_num', '_expired'), is_pay_aprvd = '0', is_pay_asgnd = '0' WHERE pr_num = '$req_num'");

        if (!$updpeqr2) {
            throw new Exception("Failed to update fin_banking_imports: " . mysqli_error($con));
        }
        mysqli_commit($con);
        echo json_encode(["status" => "success", "message" => "Request released successfully"]);
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid parameters"]);
}
?>
