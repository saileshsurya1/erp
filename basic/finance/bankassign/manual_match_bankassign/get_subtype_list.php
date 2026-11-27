<?php
require_once('../../../auth.php');
require_once('../../../config.php');

header('Content-Type: application/json');

$sql2 = "SELECT reference FROM fin_banking_imports WHERE is_pay_aprvd != '6'";
$result2 = $con->query($sql2);

$utrs = [];

if ($result2) {
    while ($row = $result2->fetch_assoc()) {
        $utrs[] = trim($row['reference']);
    }
}

echo json_encode([
    'utrs' => $utrs
]);
