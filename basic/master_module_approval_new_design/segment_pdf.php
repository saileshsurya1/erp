<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_export.php');
mma_require_admin();

$dr = mma_validate_date_range(mma_param('date1', '', 'GET'), mma_param('date2', '', 'GET'));
$date1 = $dr['date1'];
$date2 = $dr['date2'];
$segname = mma_param('segment_name', mma_param('zname', '', 'GET'), 'GET');
$prps    = mma_param('prps', '', 'GET');
$cby     = mma_int_param('cby', 0, 'GET');
$q       = mma_param('q', '', 'GET');

$sortMap = array(
    'segment_name' => 's.segment_name',
    'purpose'      => 's.purpose',
    'created_on'   => 's.created_on',
    'created_by'   => 'e.fullname',
    'id'           => 's.id',
);
$sort = mma_safe_sort(mma_param('sort', 'id', 'GET'), mma_param('dir', 'DESC', 'GET'), $sortMap, 'id', 'DESC');

$where = array("s.status = '1'");
$types = '';
$params = array();
if ($date1 !== '' && $date2 !== '') {
    $where[] = 'DATE(s.created_on) BETWEEN ? AND ?'; $types .= 'ss'; $params[] = $date1; $params[] = $date2;
} elseif ($date1 !== '') {
    $where[] = 'DATE(s.created_on) >= ?'; $types .= 's'; $params[] = $date1;
} elseif ($date2 !== '') {
    $where[] = 'DATE(s.created_on) <= ?'; $types .= 's'; $params[] = $date2;
}
if ($segname !== '') { $where[] = 's.segment_name = ?'; $types .= 's'; $params[] = $segname; }
if ($prps !== '')    { $where[] = 's.purpose = ?'; $types .= 's'; $params[] = $prps; }
if ($cby > 0)        { $where[] = 's.created_by = ?'; $types .= 'i'; $params[] = $cby; }
if ($q !== '') {
    $like = '%' . $q . '%';
    $where[] = '(s.segment_name LIKE ? OR s.purpose LIKE ? OR e.fullname LIKE ?)';
    $types .= 'sss'; $params[] = $like; $params[] = $like; $params[] = $like;
}

$sql = "SELECT s.segment_name, s.purpose, s.created_on, COALESCE(e.fullname, 'N/A') AS creator_name
        FROM module_segment s
        LEFT JOIN mstr_emp e ON e.id = s.created_by
        WHERE " . implode(' AND ', $where) . "
        ORDER BY {$sort['sql']} {$sort['dir']}";
$data = mma_db_all($con, $sql, $types, $params);
if ($data === false) {
    $data = array();
}

$headers = array('Sl. No.', 'Segment Name', 'Purpose', 'Created On', 'Created By');
$rows = array();
$i = 1;
foreach ($data as $r) {
    $rows[] = array($i++, $r['segment_name'], $r['purpose'], $r['created_on'], $r['creator_name']);
}
$subtitle = 'Total Records: ' . count($rows);
if ($date1 !== '' || $date2 !== '') {
    $subtitle .= '  |  Date Range: ' . ($date1 ?: 'Any') . ' to ' . ($date2 ?: 'Any');
}
mma_output_pdf_table('segment_creation_' . date('Y-m-d') . '.pdf', 'SEGMENT CREATION REPORT', $subtitle, $headers, $rows, array(8, 25, 29, 18, 20), 'A4', 'P');
