<?php
require_once('../../config.php');
date_default_timezone_set("Asia/Calcutta"); //- for time zone

$update_runningbalnc_dt = date("Y-m-d H:i:s");

$allAccounts = mysqli_query($con,"SELECT x.id, x.accamount FROM fin_bankaccount x JOIN prj_organisation y ON y.id = x.orgid JOIN mstr_emp z ON x.created_by = z.id WHERE x.status = '1'" );

$updatedCount = 0;

if ($allAccounts && mysqli_num_rows($allAccounts) > 0) {
    while ($acc = mysqli_fetch_object($allAccounts)) {

        // Base opening balance
        $running_balance = floatval($acc->accamount);

        // All transactions in ASC order 
        $asc_stmt = mysqli_query($con,"SELECT y.transac_type, y.transac_amt FROM fin_payment_entry x JOIN fin_banking_imports y ON x.bnkimprt_id = y.id WHERE x.pay_approval_stat = '2' AND x.status = '1' AND x.bankacc_id = '$acc->id' ORDER BY y.transac_dt ASC, y.id ASC" );

        if ($asc_stmt && mysqli_num_rows($asc_stmt) > 0) {
            while ($arow = mysqli_fetch_object($asc_stmt)) {
                if ($arow->transac_type == 'Credit') {
                    $running_balance += floatval($arow->transac_amt);
                } else {
                    $running_balance -= floatval($arow->transac_amt);
                }
            }
        }

        // update running_amount 
        $runningBal = number_format($running_balance, 2, '.', '');
        mysqli_query($con,"UPDATE fin_bankaccount SET running_balance ='$runningBal',`update_runningbalnc_dt`='$update_runningbalnc_dt' WHERE id = '$acc->id'");

        $updatedCount++;
    }
}

echo json_encode([
    'status'  => 'success',
    'updated' => $updatedCount,
    'message' => $updatedCount . ' accounts updated successfully'
]);

//------------single account wise update------------
/*$bankacc_id = isset($_POST['bankacc_id']) ? intval($_POST['bankacc_id']) : 0;

if ($bankacc_id == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid account id']);
    exit;
}

// Base opening balance
$accAmtQry = mysqli_query($con,
    "SELECT accamount FROM fin_bankaccount WHERE id = '$bankacc_id' LIMIT 1"
);
$accAmtRow = mysqli_fetch_object($accAmtQry);

if (!$accAmtRow) {
    echo json_encode(['status' => 'error', 'message' => 'Account not found']);
    exit;
}

$running_balance = floatval($accAmtRow->accamount);

// All transactions in ASC order 
$asc_stmt = mysqli_query($con, "SELECT y.transac_type, y.transac_amt FROM fin_payment_entry x JOIN fin_banking_imports y ON x.bnkimprt_id = y.id WHERE x.pay_approval_stat = '2' AND x.status = '1' AND x.bankacc_id = '$bankacc_id' ORDER BY y.transac_dt ASC, y.id ASC" );

if ($asc_stmt && mysqli_num_rows($asc_stmt) > 0) {
    while ($arow = mysqli_fetch_object($asc_stmt)) {
        if ($arow->transac_type == 'Credit') {
            $running_balance += floatval($arow->transac_amt);
        } else {
            $running_balance -= floatval($arow->transac_amt);
        }
    }
}

// update running_amount 
$runningBal = number_format($running_balance, 2, '.', '');

mysqli_query($con,"UPDATE fin_bankaccount SET running_balance ='$runningBal',`update_runningbalnc_dt`='$update_runningbalnc_dt' WHERE id = '$bankacc_id'");

echo json_encode([
    'status'         => 'success',
    'bankacc_id'     => $bankacc_id,
    'running_amount' => $runningBal
]);
*/
//------------------------------------------------------

?>