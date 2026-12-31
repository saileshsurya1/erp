<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_export.php');
mma_require_admin();

$dr = mma_validate_date_range(mma_param('date1', '', 'GET'), mma_param('date2', '', 'GET'));
$date1 = $dr['date1'];
$date2 = $dr['date2'];
$uname = mma_param('uname', '', 'GET');
$prps  = mma_param('prps', '', 'GET');
$cby   = mma_int_param('cby', 0, 'GET');
$q     = mma_param('q', '', 'GET');

$sortMap = array(
    'unit_name'  => 'u.unit_name',
    'purpose'    => 'u.purpose',
    'created_on' => 'u.created_on',
    'created_by' => 'e.fullname',
    'id'         => 'u.id',
);
$sort = mma_safe_sort(mma_param('sort', 'id', 'GET'), mma_param('dir', 'DESC', 'GET'), $sortMap, 'id', 'DESC');

$where = array("u.status = '1'");
$types = '';
$params = array();
if ($date1 !== '' && $date2 !== '') {
    $where[] = 'DATE(u.created_on) BETWEEN ? AND ?'; $types .= 'ss'; $params[] = $date1; $params[] = $date2;
} elseif ($date1 !== '') {
    $where[] = 'DATE(u.created_on) >= ?'; $types .= 's'; $params[] = $date1;
} elseif ($date2 !== '') {
    $where[] = 'DATE(u.created_on) <= ?'; $types .= 's'; $params[] = $date2;
}
if ($uname !== '') { $where[] = 'u.unit_name = ?'; $types .= 's'; $params[] = $uname; }
if ($prps !== '')  { $where[] = 'u.purpose = ?'; $types .= 's'; $params[] = $prps; }
if ($cby > 0)      { $where[] = 'u.created_by = ?'; $types .= 'i'; $params[] = $cby; }
if ($q !== '') {
    $like = '%' . $q . '%';
    $where[] = '(u.unit_name LIKE ? OR u.purpose LIKE ? OR e.fullname LIKE ?)';
    $types .= 'sss'; $params[] = $like; $params[] = $like; $params[] = $like;
}

$sql = "SELECT u.unit_name, u.purpose, u.created_on, COALESCE(e.fullname, 'N/A') AS creator_name
        FROM module_bsns_unit u
        LEFT JOIN mstr_emp e ON e.id = u.created_by
        WHERE " . implode(' AND ', $where) . "
        ORDER BY {$sort['sql']} {$sort['dir']}";
$data = mma_db_all($con, $sql, $types, $params);
if ($data === false) {
    $data = array();
}

$headers = array('Sl. No.', 'Unit Name', 'Purpose', 'Created On', 'Created By');
$rows = array();
$i = 1;
foreach ($data as $r) {
    $rows[] = array($i++, $r['unit_name'], $r['purpose'], $r['created_on'], $r['creator_name']);
}
$subtitle = 'Total Records: ' . count($rows);
if ($date1 !== '' || $date2 !== '') {
    $subtitle .= '  |  Date Range: ' . ($date1 ?: 'Any') . ' to ' . ($date2 ?: 'Any');
}
mma_output_pdf_table('business_unit_creation_' . date('Y-m-d') . '.pdf', 'BUSINESS UNIT CREATION REPORT', $subtitle, $headers, $rows, array(8, 26, 28, 18, 20), 'A4', 'P');
