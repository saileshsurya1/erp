<?php
require_once __DIR__ . '/../basic/config.php';

function descTable($con, $table) {
    echo "=== Table: $table ===\n";
    $res = mysqli_query($con, "DESCRIBE `$table`");
    if (!$res) {
        echo "Error: " . mysqli_error($con) . "\n";
        return;
    }
    while ($r = mysqli_fetch_assoc($res)) {
        echo sprintf("%-25s %-20s %-10s\n", $r['Field'], $r['Type'], $r['Null']);
    }
    echo "\n";
}

descTable($con, 'prj_optr_payrqst');
descTable($con, 'fin_all_pay_request');
descTable($con, 'fin_payment_entry_operator');
descTable($con, 'fin_optr_emi_details');
