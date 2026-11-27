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

    try {
        $query = mysqli_query($con, "SELECT * FROM fin_payment_entry WHERE preqnum = '$req_num' AND trnscto = '$req_for' AND LOWER(payment_mode) = 'online'");
        if (mysqli_num_rows($query) > 0) {
            $result = mysqli_fetch_object($query);

            // Update fin_payment_entry table
            $updpeqr1 = mysqli_query($con, "UPDATE fin_payment_entry SET preqnum = CONCAT('$result->preqnum', '_expired'), pay_approval_stat = '0', pay_assgn_stat = '0' WHERE id = '$result->id'");
            // Update fin_payment_entry table
            $onlinetbupdate = mysqli_query($con, "UPDATE fin_online_payment_details SET expire_status = 1 WHERE IBLRefNo = '$IBLRefNo'");

            if (!$updpeqr1) {
                throw new Exception("Failed to update fin_payment_entry: " . mysqli_error($con));
            }

            if ($req_for == 'Operator') {
                $o_query = mysqli_query($con, "UPDATE fin_payment_entry_operator SET pay_req_num = CONCAT('$result->preqnum', '_expired') WHERE fin_pay_entry_id = '$result->id'");
            }
            if ($req_for == 'Hr') {
                $o_query = mysqli_query($con, "UPDATE fin_payment_entry_sal_pro SET sp_req_id = CONCAT('$result->preqnum', '_expired') WHERE payent_id = '$result->id'");
            }
            $historyEntry = mysqli_query($con, "INSERT INTO fin_all_payment_finapprv (req_type, payreq_id, stg_no, bank_id, apprv_by, apprv_msg, reqstfor, created_on) VALUES ('$req_type', '$req_id', '', '$result->bankacc_id', '$sessionid', '$remark', '$req_for', '$date')");

            if (!$historyEntry) {
                throw new Exception("Failed to insert into fin_all_payment_finapprv: " . mysqli_error($con));
            }
            // Update fin_banking_imports table
            $updpeqr2 = mysqli_query($con, "UPDATE fin_banking_imports SET pr_num = CONCAT('$result->preqnum', '_expired'), is_pay_aprvd = '0', is_pay_asgnd = '0' WHERE pr_num = '$req_num'");

            if (!$updpeqr2) {
                throw new Exception("Failed to update fin_banking_imports: " . mysqli_error($con));
            }
            mysqli_commit($con);

            echo json_encode(["status" => "success", "message" => "Request released successfully"]);
        } else {
            throw new Exception("No matching request found or the payment status is not online.");
        }
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid parameters"]);
}
?>
