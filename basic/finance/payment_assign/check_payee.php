<?php
require_once('../../auth.php');
require_once('../../config.php');

header('Content-Type: application/json');

$payee = isset($_GET['payee_name']) ? trim($_GET['payee_name']) : '';
$orga  = isset($_GET['org_id'])     ? trim($_GET['org_id'])     : '';

if ($payee === '') {
    echo json_encode(['found' => false, 'types' => [], 'matches' => []]);
    exit;
}


function findPayeeInTable($con, $table, $nameCol, $label, $payee)
{
    $payeeEsc = mysqli_real_escape_string($con, $payee);

    $sql = "SELECT id, `$nameCol` AS matched_name
            FROM `$table`
            WHERE LOWER(TRIM(`$nameCol`)) = LOWER(TRIM('$payeeEsc')) LIMIT 1";

    $q = mysqli_query($con, $sql);
    if ($q && mysqli_num_rows($q) > 0) {
        $row = mysqli_fetch_object($q);
        return [
            'type' => $label,
            'id'   => $row->id,
            'name' => $row->matched_name
        ];
    }
    return null;
}

// ---- ----
$lookupTables = [
    ['table' => 'prj_vendor',   'name_col' => 'vendor_name',   'label' => 'Vendor'],
    ['table' => 'prj_supplier', 'name_col' => 'supplier_name', 'label' => 'Supplier'],
    ['table' => 'prj_transport', 'name_col' => 'transport_name', 'label' => 'Transporter'],
    ['table' => 'mstr_emp',    'name_col' => 'fullname',    'label' => 'Employee'],
    ['table' => 'prj_optr_master', 'name_col' => 'operatorname',    'label' => 'Operator'],
    ['table' => 'fin_customers', 'name_col' => 'companynm',    'label' => 'Customer'],
];

// ---- Run the checks ----
$result = ['found' => false, 'types' => [], 'matches' => []];

foreach ($lookupTables as $cfg) {
    $match = findPayeeInTable($con, $cfg['table'], $cfg['name_col'], $cfg['label'], $payee);
    if ($match) {
        $result['found']   = true;
        $result['types'][] = $match['type'];
        $result['matches'][] = $match;
    }
}

echo json_encode($result);
exit;
?>