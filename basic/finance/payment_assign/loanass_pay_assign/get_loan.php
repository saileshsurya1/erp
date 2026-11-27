<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
if (isset($_GET['trans_to']) && isset($_GET['organisation_id'])) {
    $trans_to = $_GET['trans_to'];
    $orga_id = $_GET['organisation_id'];
    $sql = "SELECT id AS pay_request_id,reffno AS pr_num FROM fin_loan_master WHERE `orgid`='$orga_id' AND `status`='1' AND `approvalstatus` = '2'";
    $result = mysqli_query($con, $sql);
    $response = [];
    // while ($row = mysqli_fetch_object($result)) {  
    //     $response[] = $row;
    // }
    while ($row = mysqli_fetch_object($result)) {  
        // $response[] = $row;
        $loanid = mysqli_real_escape_string($con, $row->pr_num);
        $assigned_query = mysqli_query($con, "
            SELECT COALESCE(SUM(cash_amt), 0) AS totalamount
            FROM fin_payment_entry_term_loan_oth
            WHERE loan_id = '$loanid'
        ");

        $assigned_result = mysqli_fetch_object($assigned_query);
        $totalCredit_loanPayAssign_amount =
            (float) ($assigned_result->totalamount ?? 0);

        $master_loan_query = mysqli_query($con, "SELECT loanamnt FROM fin_loan_master WHERE reffno = '$loanid'");
        $mstr_loanpay_result = mysqli_fetch_object($master_loan_query);
        $mstr_loan_amount = $mstr_loanpay_result->loanamnt;

        // Assigned amount exceeds loan amount: skip this record
        if ($totalCredit_loanPayAssign_amount >= $mstr_loan_amount) {
            continue;
        }
        $response[] = (object) [
            'pay_request_id' => $row->pay_request_id,
            'pr_num'         => $row->pr_num
        ];
    }
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>