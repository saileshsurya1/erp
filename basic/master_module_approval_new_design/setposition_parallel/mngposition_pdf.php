<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once(__DIR__ . '/../includes/mma_export.php');
mma_require_admin();

$tabs = mma_position_tabs();
$custType = mma_param('cust_type', 'bsns_head', 'GET');
if (!array_key_exists($custType, $tabs)) {
    $custType = 'bsns_head';
}
$tabMeta = $tabs[$custType];
$abbr = $tabMeta['abbr'];

$dr = mma_validate_date_range(mma_param('date1', '', 'GET'), mma_param('date2', '', 'GET'));
$date1    = $dr['date1'];
$date2    = $dr['date2'];
$entityId = mma_int_param('entity_id', 0, 'GET');
$subPrjId = mma_int_param('spname', 0, 'GET');
$empId    = mma_int_param('empnm', 0, 'GET');
$menuId   = mma_int_param('menu_id', 0, 'GET');
$q        = mma_param('q', '', 'GET');

$rows = array();
$weights = array();

if ($abbr === 'RA') {
    $headers = array('Sl. No.', 'Department', 'Mapped Employees', 'Created By', 'Created On');
    $weights = array(8, 34, 16, 22, 20);
    $where = array("ra.abbreviation = 'RA'", "ra.status = '1'");
    $types = ''; $params = array();
    if ($date1 !== '' && $date2 !== '') { $where[] = 'DATE(ra.created_on) BETWEEN ? AND ?'; $types .= 'ss'; $params[] = $date1; $params[] = $date2; }
    elseif ($date1 !== '') { $where[] = 'DATE(ra.created_on) >= ?'; $types .= 's'; $params[] = $date1; }
    elseif ($date2 !== '') { $where[] = 'DATE(ra.created_on) <= ?'; $types .= 's'; $params[] = $date2; }
    if ($entityId > 0) { $where[] = 'ra.auth_dept = ?'; $types .= 'i'; $params[] = $entityId; }
    if ($q !== '') {
        $like = '%' . $q . '%';
        $where[] = '(d.dept_name LIKE ? OR ce.fullname LIKE ?)';
        $types .= 'ss'; $params[] = $like; $params[] = $like;
    }
    $data = mma_db_all($con, "SELECT COUNT(DISTINCT ra.emp_id) AS emp_count, MAX(ra.created_on) AS created_on, COALESCE(d.dept_name, 'N/A') AS entity_name, COALESCE(ce.fullname, 'N/A') AS creator_name FROM module_set_reporting_auth ra LEFT JOIN hr_department d ON d.id = ra.auth_dept LEFT JOIN mstr_emp ce ON ce.id = ra.created_by WHERE " . implode(' AND ', $where) . " GROUP BY ra.auth_dept, d.dept_name, ce.fullname ORDER BY d.dept_name ASC", $types, $params);
    if ($data) {
        $i = 1;
        foreach ($data as $r) {
            $rows[] = array($i++, $r['entity_name'], (string)$r['emp_count'], $r['creator_name'], $r['created_on']);
        }
    }
} else {
    $headers = array('Sl. No.');
    $weights = array(5);
    if ($abbr === 'OM') {
        array_push($headers, 'Main Module', 'Sub-Module', 'Form Menu');
        array_push($weights, 13, 13, 15);
    }
    $headers[] = $tabMeta['entity_label'];
    $weights[] = ($abbr === 'OM') ? 14 : 20;
    if (in_array($abbr, array('PM', 'PI'), true)) {
        $headers[] = 'Sub-Project';
        $weights[] = 18;
    }
    array_push($headers, $tabMeta['label'], 'Created By', 'Created On');
    array_push($weights, ($abbr === 'OM') ? 18 : 30, 12, 12);

    $tbl = $tabMeta['table'];
    $nameCol = $tabMeta['name_col'];
    $where = array("p.abbreviation = ?", "p.status = '1'");
    $types = 's'; $params = array($abbr);
    if ($date1 !== '' && $date2 !== '') { $where[] = 'DATE(p.created_on) BETWEEN ? AND ?'; $types .= 'ss'; $params[] = $date1; $params[] = $date2; }
    elseif ($date1 !== '') { $where[] = 'DATE(p.created_on) >= ?'; $types .= 's'; $params[] = $date1; }
    elseif ($date2 !== '') { $where[] = 'DATE(p.created_on) <= ?'; $types .= 's'; $params[] = $date2; }
    if ($entityId > 0) { $where[] = 'p.position = ?'; $types .= 'i'; $params[] = $entityId; }
    if ($subPrjId > 0 && in_array($abbr, array('PM', 'PI'), true)) { $where[] = 'p.sub_prj = ?'; $types .= 'i'; $params[] = $subPrjId; }
    if ($empId > 0) { $where[] = 'p.head_name = ?'; $types .= 'i'; $params[] = $empId; }
    if ($menuId > 0 && $abbr === 'OM') { $where[] = 'p.menu_id = ?'; $types .= 'i'; $params[] = $menuId; }
    if ($q !== '') {
        $like = '%' . $q . '%';
        $where[] = "(ent.$nameCol LIKE ? OR he.fullname LIKE ? OR ce.fullname LIKE ? OR sp.spname LIKE ? OR fm.menu_nme LIKE ?)";
        $types .= 'sssss'; array_push($params, $like, $like, $like, $like, $like);
    }

    $data = mma_db_all(
        $con,
        "SELECT p.head_name, p.created_on,
                COALESCE(ent.$nameCol, 'N/A') AS entity_name,
                COALESCE(sp.spname, 'N/A') AS subprj_name,
                COALESCE(mm.menu_nme, 'N/A') AS main_menu_name,
                COALESCE(pm.menu_nme, 'N/A') AS parent_menu_name,
                COALESCE(fm.menu_nme, 'N/A') AS menu_name,
                COALESCE(ce.fullname, 'N/A') AS creator_name
         FROM module_set_position p
         LEFT JOIN `$tbl` ent ON ent.id = p.position
         LEFT JOIN prj_subproject sp ON sp.id = p.sub_prj
         LEFT JOIN master_menu mm ON mm.id = p.main_menu_id
         LEFT JOIN master_menu pm ON pm.id = p.parent_menu_id
         LEFT JOIN master_menu fm ON fm.id = p.menu_id
         LEFT JOIN mstr_emp he ON he.id = p.head_name
         LEFT JOIN mstr_emp ce ON ce.id = p.created_by
         WHERE " . implode(' AND ', $where) . "
         ORDER BY p.id DESC",
        $types,
        $params
    );
    if ($data) {
        $i = 1;
        foreach ($data as $r) {
            $line = array($i++);
            if ($abbr === 'OM') {
                array_push($line, $r['main_menu_name'], $r['parent_menu_name'], $r['menu_name']);
            }
            $line[] = $r['entity_name'];
            if (in_array($abbr, array('PM', 'PI'), true)) {
                $line[] = $r['subprj_name'];
            }
            array_push($line, mma_get_employee_detail($con, (int)$r['head_name']), $r['creator_name'], $r['created_on']);
            $rows[] = $line;
        }
    }
}

$subtitle = 'Role: ' . $tabMeta['label'] . '  |  Total Records: ' . count($rows);
if ($date1 !== '' || $date2 !== '') {
    $subtitle .= '  |  Date Range: ' . ($date1 ?: 'Any') . ' to ' . ($date2 ?: 'Any');
}
mma_output_pdf_table('set_position_' . $custType . '_' . date('Y-m-d') . '.pdf', 'SET POSITION REPORT — ' . strtoupper($tabMeta['label']), $subtitle, $headers, $rows, $weights, 'A4', 'L');
