<?php
/**
 * Secure Set Position JSON Endpoint (replaces legacy raw $_POST['query'] endpoint).
 */
require_once('../../auth.php');
require_once('../../config.php');
require_once(__DIR__ . '/../includes/mma_common.php');
mma_require_admin();
mma_require_post_csrf_json();

$tabs = mma_position_tabs();
$custType = mma_param('cust_type', 'bsns_head', 'POST');
if (!array_key_exists($custType, $tabs)) {
    $custType = 'bsns_head';
}
$tabMeta = $tabs[$custType];
$abbr = $tabMeta['abbr'];

$dr = mma_validate_date_range(mma_param('date1', '', 'POST'), mma_param('date2', '', 'POST'));
$date1    = $dr['date1'];
$date2    = $dr['date2'];
$entityId = mma_int_param('entity_id', 0, 'POST');
$subPrjId = mma_int_param('spname', 0, 'POST');
$empId    = mma_int_param('empnm', 0, 'POST');
$q        = mma_param('q', '', 'POST');
$limit    = mma_per_page(mma_int_param('limit', 10, 'POST'));
$page     = max(1, mma_int_param('page', 1, 'POST'));

$html = '';
if ($abbr === 'RA') {
    $where = array("ra.abbreviation = 'RA'", "ra.status = '1'");
    $types = '';
    $params = array();
    if ($date1 !== '' && $date2 !== '') { $where[] = 'DATE(ra.created_on) BETWEEN ? AND ?'; $types .= 'ss'; $params[] = $date1; $params[] = $date2; }
    if ($entityId > 0) { $where[] = 'ra.auth_dept = ?'; $types .= 'i'; $params[] = $entityId; }
    if ($q !== '') {
        $like = '%' . $q . '%';
        $where[] = '(d.dept_name LIKE ? OR ce.fullname LIKE ?)';
        $types .= 'ss'; $params[] = $like; $params[] = $like;
    }
    $whereSql = implode(' AND ', $where);
    $totalRows = (int)mma_db_scalar($con, "SELECT COUNT(DISTINCT ra.auth_dept) FROM module_set_reporting_auth ra LEFT JOIN hr_department d ON d.id = ra.auth_dept LEFT JOIN mstr_emp ce ON ce.id = ra.created_by WHERE $whereSql", $types, $params, 0);
    $meta = mma_pagination_meta($totalRows, $page, $limit);
    $rows = mma_db_all($con, "SELECT ra.auth_dept, COUNT(DISTINCT ra.emp_id) AS emp_count, MAX(ra.created_on) AS created_on, COALESCE(d.dept_name, 'N/A') AS entity_name, COALESCE(ce.fullname, 'N/A') AS creator_name FROM module_set_reporting_auth ra LEFT JOIN hr_department d ON d.id = ra.auth_dept LEFT JOIN mstr_emp ce ON ce.id = ra.created_by WHERE $whereSql GROUP BY ra.auth_dept, d.dept_name, ce.fullname ORDER BY ra.auth_dept DESC LIMIT ? OFFSET ?", $types . 'ii', array_merge($params, array($meta['limit'], $meta['offset'])));
    if ($rows === false) { mma_json_response(array('ok' => false, 'error' => 'Database error.'), 500); }
    if (empty($rows)) {
        $html = '<tr><td colspan="6" class="mma-empty-cell">No records found.</td></tr>';
    } else {
        $i = $meta['offset'] + 1;
        foreach ($rows as $r) {
            $html .= '<tr><td class="text-center">' . $i++ . '</td><td><strong>' . mma_e($r['entity_name']) . '</strong></td><td class="text-center">' . (int)$r['emp_count'] . '</td><td>' . mma_e($r['creator_name']) . '</td><td>' . mma_e($r['created_on']) . '</td><td class="mma-actions-cell"><a href="set_authority_view.php?auth_dept=' . (int)$r['auth_dept'] . '" class="mma-btn mma-btn-success mma-btn-sm">View</a> <a href="set_authority_edit.php?auth_dept=' . (int)$r['auth_dept'] . '" class="mma-btn mma-btn-warning mma-btn-sm">Edit</a></td></tr>';
        }
    }
} else {
    $tbl = $tabMeta['table'];
    $nameCol = $tabMeta['name_col'];
    $where = array("p.abbreviation = ?", "p.status = '1'");
    $types = 's';
    $params = array($abbr);
    if ($date1 !== '' && $date2 !== '') { $where[] = 'DATE(p.created_on) BETWEEN ? AND ?'; $types .= 'ss'; $params[] = $date1; $params[] = $date2; }
    if ($entityId > 0) { $where[] = 'p.position = ?'; $types .= 'i'; $params[] = $entityId; }
    if ($subPrjId > 0 && in_array($abbr, array('PM', 'PI'), true)) { $where[] = 'p.sub_prj = ?'; $types .= 'i'; $params[] = $subPrjId; }
    if ($empId > 0) { $where[] = 'p.head_name = ?'; $types .= 'i'; $params[] = $empId; }
    if ($q !== '') {
        $like = '%' . $q . '%';
        $where[] = "(ent.$nameCol LIKE ? OR he.fullname LIKE ? OR ce.fullname LIKE ?)";
        $types .= 'sss'; array_push($params, $like, $like, $like);
    }
    $whereSql = implode(' AND ', $where);
    $fromSql = "FROM module_set_position p LEFT JOIN `$tbl` ent ON ent.id = p.position LEFT JOIN prj_subproject sp ON sp.id = p.sub_prj LEFT JOIN mstr_emp he ON he.id = p.head_name LEFT JOIN mstr_emp ce ON ce.id = p.created_by";
    $totalRows = (int)mma_db_scalar($con, "SELECT COUNT(*) $fromSql WHERE $whereSql", $types, $params, 0);
    $meta = mma_pagination_meta($totalRows, $page, $limit);
    $rows = mma_db_all($con, "SELECT p.id, p.head_name, p.created_on, COALESCE(ent.$nameCol, 'N/A') AS entity_name, COALESCE(sp.spname, 'N/A') AS subprj_name, COALESCE(ce.fullname, 'N/A') AS creator_name $fromSql WHERE $whereSql ORDER BY p.id DESC LIMIT ? OFFSET ?", $types . 'ii', array_merge($params, array($meta['limit'], $meta['offset'])));
    if ($rows === false) { mma_json_response(array('ok' => false, 'error' => 'Database error.'), 500); }
    if (empty($rows)) {
        $html = '<tr><td colspan="7" class="mma-empty-cell">No records found.</td></tr>';
    } else {
        $i = $meta['offset'] + 1;
        foreach ($rows as $r) {
            $html .= '<tr><td class="text-center">' . $i++ . '</td><td><strong>' . mma_e($r['entity_name']) . '</strong></td>'
                   . (in_array($abbr, array('PM', 'PI'), true) ? '<td>' . mma_e($r['subprj_name']) . '</td>' : '')
                   . '<td>' . mma_e(mma_get_employee_detail($con, (int)$r['head_name'])) . '</td><td>' . mma_e($r['creator_name']) . '</td><td>' . mma_e($r['created_on']) . '</td>'
                   . '<td class="mma-actions-cell"><a href="set_position_view.php?id=' . (int)$r['id'] . '" class="mma-btn mma-btn-success mma-btn-sm">View</a> <a href="set_position_edit.php?id=' . (int)$r['id'] . '" class="mma-btn mma-btn-warning mma-btn-sm">Edit</a></td></tr>';
        }
    }
}

mma_json_response(array(
    'ok'         => true,
    'tbl'        => $html,
    'pgHtml'     => mma_render_pagination($meta, '', array(), 'navPage'),
    'total_rows' => $meta['total_rows'],
));
