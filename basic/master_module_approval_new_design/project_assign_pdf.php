<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_export.php');
mma_require_admin();

$dr = mma_validate_date_range(mma_param('date1', '', 'GET'), mma_param('date2', '', 'GET'));
$date1   = $dr['date1'];
$date2   = $dr['date2'];
$pname   = mma_int_param('pname', 0, 'GET');
$spname  = mma_int_param('spname', 0, 'GET');
$uname   = mma_int_param('uname', 0, 'GET');
$zname   = mma_int_param('zname', 0, 'GET');
$segname = mma_int_param('segname', 0, 'GET');
$facname = mma_int_param('facname', 0, 'GET');
$assnBy  = mma_int_param('assn_by', 0, 'GET');
$q       = mma_param('q', '', 'GET');

$sortMap = array(
    'project'     => 'p.pname',
    'subproject'  => 'sp.spname',
    'unit'        => 'u.unit_name',
    'zone'        => 'z.zone_name',
    'segment'     => 'sg.segment_name',
    'factory'     => 'f.factory_name',
    'assigned_by' => 'e.fullname',
    'created_on'  => 'a.created_on',
    'id'          => 'a.id',
);
$sort = mma_safe_sort(mma_param('sort', 'id', 'GET'), mma_param('dir', 'DESC', 'GET'), $sortMap, 'id', 'DESC');

$where = array("a.status = '1'");
$types = '';
$params = array();
if ($date1 !== '' && $date2 !== '') {
    $where[] = 'DATE(a.created_on) BETWEEN ? AND ?'; $types .= 'ss'; $params[] = $date1; $params[] = $date2;
} elseif ($date1 !== '') {
    $where[] = 'DATE(a.created_on) >= ?'; $types .= 's'; $params[] = $date1;
} elseif ($date2 !== '') {
    $where[] = 'DATE(a.created_on) <= ?'; $types .= 's'; $params[] = $date2;
}
if ($pname > 0)   { $where[] = 'a.prj_id = ?';      $types .= 'i'; $params[] = $pname; }
if ($spname > 0)  { $where[] = 'a.subprj_id = ?';   $types .= 'i'; $params[] = $spname; }
if ($uname > 0)   { $where[] = 'a.bsnsunit_id = ?'; $types .= 'i'; $params[] = $uname; }
if ($zname > 0)   { $where[] = 'a.zone_id = ?';     $types .= 'i'; $params[] = $zname; }
if ($segname > 0) { $where[] = 'a.segment_id = ?';  $types .= 'i'; $params[] = $segname; }
if ($facname > 0) { $where[] = 'a.factory_id = ?';  $types .= 'i'; $params[] = $facname; }
if ($assnBy > 0)  { $where[] = 'a.assign_by = ?';   $types .= 'i'; $params[] = $assnBy; }
if ($q !== '') {
    $like = '%' . $q . '%';
    $where[] = '(p.pname LIKE ? OR sp.spname LIKE ? OR u.unit_name LIKE ? OR z.zone_name LIKE ? OR sg.segment_name LIKE ? OR f.factory_name LIKE ? OR e.fullname LIKE ?)';
    $types .= 'sssssss';
    array_push($params, $like, $like, $like, $like, $like, $like, $like);
}

$sql = "SELECT a.created_on,
               COALESCE(p.pname, 'N/A') AS pname,
               COALESCE(sp.spname, 'N/A') AS spname,
               COALESCE(u.unit_name, 'N/A') AS unit_name,
               COALESCE(z.zone_name, 'N/A') AS zone_name,
               COALESCE(sg.segment_name, 'N/A') AS segment_name,
               COALESCE(f.factory_name, 'N/A') AS factory_name,
               COALESCE(e.fullname, 'N/A') AS assigner_name
        FROM module_prj_assignment a
        LEFT JOIN prj_project p ON p.id = a.prj_id
        LEFT JOIN prj_subproject sp ON sp.id = a.subprj_id
        LEFT JOIN module_bsns_unit u ON u.id = a.bsnsunit_id
        LEFT JOIN module_zone z ON z.id = a.zone_id
        LEFT JOIN module_segment sg ON sg.id = a.segment_id
        LEFT JOIN crmwtp_factory f ON f.id = a.factory_id
        LEFT JOIN mstr_emp e ON e.id = a.assign_by
        WHERE " . implode(' AND ', $where) . "
        ORDER BY {$sort['sql']} {$sort['dir']}";
$data = mma_db_all($con, $sql, $types, $params);
if ($data === false) {
    $data = array();
}

$headers = array('Sl. No.', 'Project', 'Sub-Project', 'Business Unit', 'Zone', 'Segment', 'Factory', 'Assigned By', 'Assigned On');
$rows = array();
$i = 1;
foreach ($data as $r) {
    $rows[] = array($i++, $r['pname'], $r['spname'], $r['unit_name'], $r['zone_name'], $r['segment_name'], $r['factory_name'], $r['assigner_name'], $r['created_on']);
}
$subtitle = 'Total Records: ' . count($rows);
if ($date1 !== '' || $date2 !== '') {
    $subtitle .= '  |  Date Range: ' . ($date1 ?: 'Any') . ' to ' . ($date2 ?: 'Any');
}
mma_output_pdf_table('project_assignment_' . date('Y-m-d') . '.pdf', 'PROJECT ASSIGNMENT REPORT', $subtitle, $headers, $rows, array(5, 16, 15, 12, 11, 11, 10, 10, 10), 'A4', 'L');
