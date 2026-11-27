<?php
require_once __DIR__ . '/../basic/config.php';

$cols = [];
$res = mysqli_query($con, "SHOW COLUMNS FROM `prj_optr_payrqst`");
while ($r = mysqli_fetch_assoc($res)) {
    $cols[] = $r['Field'];
}

$alters = [];
if (!in_array('payment_year', $cols)) {
    $alters[] = "ADD COLUMN `payment_year` INT(4) NULL AFTER `payment_type`";
}
if (!in_array('payment_month', $cols)) {
    $alters[] = "ADD COLUMN `payment_month` VARCHAR(20) NULL AFTER `payment_year`";
}
if (!in_array('advance_adjusted', $cols)) {
    $alters[] = "ADD COLUMN `advance_adjusted` DECIMAL(15,2) DEFAULT 0.00 AFTER `payment_month`";
}
if (!in_array('balance_amount', $cols)) {
    $alters[] = "ADD COLUMN `balance_amount` DECIMAL(15,2) DEFAULT 0.00 AFTER `advance_adjusted`";
}

if (!empty($alters)) {
    $sql = "ALTER TABLE `prj_optr_payrqst` " . implode(", ", $alters);
    echo "Running SQL: $sql\n";
    $result = mysqli_query($con, $sql);
    if ($result) {
        echo "ALTER TABLE succeeded!\n";
    } else {
        echo "ALTER TABLE failed: " . mysqli_error($con) . "\n";
    }
} else {
    echo "All columns already exist.\n";
}
