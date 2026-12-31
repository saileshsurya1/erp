<?php
/**
 * Secure Segment Listing JSON Endpoint (replaces legacy raw $_POST['query'] endpoint).
 */
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
mma_require_admin();
mma_require_post_csrf_json();

$dr = mma_validate_date_range(mma_param('date1', '', 'POST'), mma_param('date2', '', 'POST'));
$date1 = $dr['date1'];
$date2 = $dr['date2'];
$segname = mma_param('segment_name', '', 'POST');
$prps    = mma_param('prps', '', 'POST');
$cby     = mma_int_param('cby', 0, 'POST');
$q       = mma_param('q', '', 'POST');
$limit   = mma_per_page(mma_int_param('limit', 10, 'POST'));
$page    = max(1, mma_int_param('page', 1, 'POST'));

$sortMap = array(
    'segment_name' => 's.segment_name',
    'purpose'      => 's.purpose',
    'created_on'   => 's.created_on',
    'created_by'   => 'e.fullname',
    'id'           => 's.id',
);
$sort = mma_safe_sort(mma_param('sort', 'id', 'POST'), mma_param('dir', 'DESC', 'POST'), $sortMap, 'id', 'DESC');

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
$whereSql = implode(' AND ', $where);

$totalRows = (int)mma_db_scalar($con, "SELECT COUNT(*) FROM module_segment s LEFT JOIN mstr_emp e ON e.id = s.created_by WHERE $whereSql", $types, $params, 0);
$meta = mma_pagination_meta($totalRows, $page, $limit);

$rows = mma_db_all(
    $con,
    "SELECT s.id, s.segment_name, s.purpose, s.created_on, COALESCE(e.fullname, 'N/A') AS creator_name
     FROM module_segment s
     LEFT JOIN mstr_emp e ON e.id = s.created_by
     WHERE $whereSql
     ORDER BY {$sort['sql']} {$sort['dir']}
     LIMIT ? OFFSET ?",
    $types . 'ii',
    array_merge($params, array($meta['limit'], $meta['offset']))
);
if ($rows === false) {
    mma_json_response(array('ok' => false, 'error' => 'Failed to load segment data.'), 500);
}

$html = '';
if (empty($rows)) {
    $html .= '<tr><td colspan="6" class="mma-empty-cell">No segments found.</td></tr>';
} else {
    $i = $meta['offset'] + 1;
    foreach ($rows as $row) {
        $html .= '<tr>'
               . '<td class="text-center">' . $i++ . '</td>'
               . '<td><strong>' . mma_e($row['segment_name'] !== '' ? $row['segment_name'] : 'N/A') . '</strong></td>'
               . '<td>' . mma_e($row['purpose'] !== '' ? $row['purpose'] : 'N/A') . '</td>'
               . '<td>' . mma_e($row['created_on']) . '</td>'
               . '<td>' . mma_e($row['creator_name']) . '</td>'
               . '<td class="mma-actions-cell">'
               . '<a href="view_segment.php?id=' . (int)$row['id'] . '" class="mma-btn mma-btn-success mma-btn-sm">' . mma_icon('view') . ' View</a> '
               . '<a href="edit_segment.php?id=' . (int)$row['id'] . '" class="mma-btn mma-btn-warning mma-btn-sm">' . mma_icon('edit') . ' Edit</a>'
               . '</td></tr>';
    }
}

mma_json_response(array(
    'ok'         => true,
    'tbl'        => $html,
    'pgHtml'     => mma_render_pagination($meta, '', array(), 'navPage'),
    'total_rows' => $meta['total_rows'],
));
