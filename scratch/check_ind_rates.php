<?php
require_once __DIR__ . '/../basic/config.php';

echo "=== Sample fin_individual_operator_rate ===\n";
$res = mysqli_query($con, "SELECT * FROM fin_individual_operator_rate ORDER BY id DESC LIMIT 5");
while ($r = mysqli_fetch_assoc($res)) {
    print_r($r);
}

echo "=== Sample prj_optr_rate ===\n";
$res2 = mysqli_query($con, "SELECT * FROM prj_optr_rate ORDER BY id DESC LIMIT 5");
while ($r2 = mysqli_fetch_assoc($res2)) {
    print_r($r2);
}
