<?php
require_once __DIR__ . '/../basic/config.php';

echo "=== Distinct payreq_status and payment_status in fin_all_pay_request for Operator ===\n";
$q = mysqli_query($con, "SELECT payreq_status, payment_status, bank_payment_sts, COUNT(*) as cnt 
                         FROM fin_all_pay_request 
                         WHERE request_for = 'Operator' 
                         GROUP BY payreq_status, payment_status, bank_payment_sts");
while ($r = mysqli_fetch_assoc($q)) {
    echo json_encode($r) . "\n";
}

echo "\n=== Distinct is_paid, status, payment_status, opr_bank_payment_sts in prj_optr_payrqst ===\n";
$q2 = mysqli_query($con, "SELECT is_paid, status, payment_status, opr_bank_payment_sts, COUNT(*) as cnt 
                          FROM prj_optr_payrqst 
                          GROUP BY is_paid, status, payment_status, opr_bank_payment_sts");
while ($r = mysqli_fetch_assoc($q2)) {
    echo json_encode($r) . "\n";
}

echo "\n=== Total count in fin_payment_entry_operator ===\n";
$q3 = mysqli_query($con, "SELECT COUNT(*) as cnt FROM fin_payment_entry_operator");
$r3 = mysqli_fetch_assoc($q3);
echo "Count: " . $r3['cnt'] . "\n";
