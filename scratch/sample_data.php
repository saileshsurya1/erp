<?php
require_once __DIR__ . '/../basic/config.php';

echo "=== Sample prj_optr_payrqst ===\n";
$res = mysqli_query($con, "SELECT * FROM `prj_optr_payrqst` ORDER BY id DESC LIMIT 2");
while ($r = mysqli_fetch_assoc($res)) {
    print_r($r);
}

echo "=== Sample fin_payment_entry_operator ===\n";
$res = mysqli_query($con, "SELECT * FROM `fin_payment_entry_operator` ORDER BY id DESC LIMIT 2");
while ($r = mysqli_fetch_assoc($res)) {
    print_r($r);
}

echo "=== Sample fin_optr_emi_details ===\n";
$res = mysqli_query($con, "SELECT * FROM `fin_optr_emi_details` ORDER BY id DESC LIMIT 2");
while ($r = mysqli_fetch_assoc($res)) {
    print_r($r);
}
