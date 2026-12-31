<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_export.php');
mma_require_admin();

$dr = mma_validate_date_range(mma_param('date1', '', 'GET'), mma_param('date2', '', 'GET'));
$date1 = $dr['date1'];
$date2 = $dr['date2'];
$zname = mma_param('zname', '', 'GET');
$prps  = mma_param('prps', '', 'GET');
$cby   = mma_int_param('cby', 0, 'GET');
$q     = mma_param('q', '', 'GET');

$sortMap = array(
    'zone_name'  => 'z.zone_name',
    'purpose'    => 'z.purpose',
    'created_on' => 'z.created_on',
    'created_by' => 'e.fullname',
    'id'         => 'z.id',
);
$sort = mma_safe_sort(mma_param('sort', 'id', 'GET'), mma_param('dir', 'DESC', 'GET'), $sortMap, 'id', 'DESC');

$where = array("z.status = '1'");
$types = '';
$params = array();
if ($date1 !== '' && $date2 !== '') {
    $where[] = 'DATE(z.created_on) BETWEEN ? AND ?'; $types .= 'ss'; $params[] = $date1; $params[] = $date2;
} elseif ($date1 !== '') {
    $where[] = 'DATE(z.created_on) >= ?'; $types .= 's'; $params[] = $date1;
} elseif ($date2 !== '') {
    $where[] = 'DATE(z.created_on) <= ?'; $types .= 's'; $params[] = $date2;
}
if ($zname !== '') { $where[] = 'z.zone_name = ?'; $types .= 's'; $params[] = $zname; }
if ($prps !== '')  { $where[] = 'z.purpose = ?'; $types .= 's'; $params[] = $prps; }
if ($cby > 0)      { $where[] = 'z.created_by = ?'; $types .= 'i'; $params[] = $cby; }
if ($q !== '') {
    $like = '%' . $q . '%';
    $where[] = '(z.zone_name LIKE ? OR z.purpose LIKE ? OR e.fullname LIKE ?)';
    $types .= 'sss'; $params[] = $like; $params[] = $like; $params[] = $like;
}

$sql = "SELECT z.zone_name, z.purpose, z.created_on, COALESCE(e.fullname, 'N/A') AS creator_name
        FROM module_zone z
        LEFT JOIN mstr_emp e ON e.id = z.created_by
        WHERE " . implode(' AND ', $where) . "
        ORDER BY {$sort['sql']} {$sort['dir']}";
$data = mma_db_all($con, $sql, $types, $params);
if ($data === false) {
    $data = array();
}

$headers = array('Sl. No.', 'Zone Name', 'Purpose', 'Created On', 'Created By');
$rows = array();
$i = 1;
foreach ($data as $r) {
    $rows[] = array($i++, $r['zone_name'], $r['purpose'], $r['created_on'], $r['creator_name']);
}
$subtitle = 'Total Records: ' . count($rows);
if ($date1 !== '' || $date2 !== '') {
    $subtitle .= '  |  Date Range: ' . ($date1 ?: 'Any') . ' to ' . ($date2 ?: 'Any');
}
mma_output_pdf_table('zone_creation_' . date('Y-m-d') . '.pdf', 'ZONE CREATION REPORT', $subtitle, $headers, $rows, array(8, 24, 30, 18, 20), 'A4', 'P');
