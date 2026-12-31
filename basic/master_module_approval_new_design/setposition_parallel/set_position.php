<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once(__DIR__ . '/../includes/mma_common.php');
mma_require_admin();

$tabs = mma_position_tabs();
$custType = mma_param('cust_type', 'bsns_head', 'GET');
if (!array_key_exists($custType, $tabs)) {
    $custType = 'bsns_head';
}
$tabMeta = $tabs[$custType];
$abbr = $tabMeta['abbr'];

// Tab counts (prepared / safe static queries)
$tabCounts = array();
foreach ($tabs as $key => $meta) {
    if ($meta['abbr'] === 'RA') {
        $tabCounts[$key] = (int)mma_db_scalar($con, "SELECT COUNT(DISTINCT auth_dept) FROM module_set_reporting_auth WHERE abbreviation = 'RA' AND status = '1'", '', array(), 0);
    } else {
        $tabCounts[$key] = (int)mma_db_scalar($con, "SELECT COUNT(*) FROM module_set_position WHERE abbreviation = ? AND status = '1'", 's', array($meta['abbr']), 0);
    }
}

$dr = mma_validate_date_range(mma_param('date1', '', 'GET'), mma_param('date2', '', 'GET'));
$date1    = $dr['date1'];
$date2    = $dr['date2'];
$entityId = mma_int_param('entity_id', 0, 'GET');
$subPrjId = mma_int_param('spname', 0, 'GET');
$empId    = mma_int_param('empnm', 0, 'GET');
$menuId   = mma_int_param('menu_id', 0, 'GET');
$q        = mma_param('q', '', 'GET');
$limit    = mma_per_page();
$page     = max(1, mma_int_param('page', 1, 'GET'));

// Build query depending on RA vs standard position tabs
$dbError = false;
$rows = array();
$totalRows = 0;

if ($custType === 'reprt_auth') {
    $sortMap = array(
        'entity'     => 'd.dept_name',
        'created_by' => 'ce.fullname',
        'created_on' => 'ra.created_on',
        'id'         => 'ra.auth_dept',
    );
    $sort = mma_safe_sort(mma_param('sort', 'id', 'GET'), mma_param('dir', 'DESC', 'GET'), $sortMap, 'id', 'DESC');

    $where = array("ra.abbreviation = 'RA'", "ra.status = '1'");
    $types = '';
    $params = array();
    if ($date1 !== '' && $date2 !== '') { $where[] = 'DATE(ra.created_on) BETWEEN ? AND ?'; $types .= 'ss'; $params[] = $date1; $params[] = $date2; }
    elseif ($date1 !== '') { $where[] = 'DATE(ra.created_on) >= ?'; $types .= 's'; $params[] = $date1; }
    elseif ($date2 !== '') { $where[] = 'DATE(ra.created_on) <= ?'; $types .= 's'; $params[] = $date2; }
    if ($entityId > 0) { $where[] = 'ra.auth_dept = ?'; $types .= 'i'; $params[] = $entityId; }
    if ($q !== '') {
        $like = '%' . $q . '%';
        $where[] = '(d.dept_name LIKE ? OR ce.fullname LIKE ?)';
        $types .= 'ss'; $params[] = $like; $params[] = $like;
    }
    $whereSql = implode(' AND ', $where);
    $totalRows = (int)mma_db_scalar(
        $con,
        "SELECT COUNT(DISTINCT ra.auth_dept)
         FROM module_set_reporting_auth ra
         LEFT JOIN hr_department d ON d.id = ra.auth_dept
         LEFT JOIN mstr_emp ce ON ce.id = ra.created_by
         WHERE $whereSql",
        $types,
        $params,
        0
    );
    $meta = mma_pagination_meta($totalRows, $page, $limit);
    $sql = "SELECT ra.auth_dept,
                   COUNT(DISTINCT ra.emp_id) AS emp_count,
                   MAX(ra.created_on) AS created_on,
                   MAX(ra.created_by) AS created_by,
                   COALESCE(d.dept_name, 'N/A') AS entity_name,
                   COALESCE(ce.fullname, 'N/A') AS creator_name
            FROM module_set_reporting_auth ra
            LEFT JOIN hr_department d ON d.id = ra.auth_dept
            LEFT JOIN mstr_emp ce ON ce.id = ra.created_by
            WHERE $whereSql
            GROUP BY ra.auth_dept, d.dept_name, ce.fullname
            ORDER BY {$sort['sql']} {$sort['dir']}
            LIMIT ? OFFSET ?";
    $data = mma_db_all($con, $sql, $types . 'ii', array_merge($params, array($meta['limit'], $meta['offset'])));
    if ($data === false) { $dbError = true; } else { $rows = $data; }
} else {
    $tbl = $tabMeta['table'];
    $nameCol = $tabMeta['name_col'];

    $sortMap = array(
        'entity'     => "ent.$nameCol",
        'head_name'  => 'he.fullname',
        'sub_prj'    => 'sp.spname',
        'menu'       => 'fm.menu_nme',
        'created_by' => 'ce.fullname',
        'created_on' => 'p.created_on',
        'id'         => 'p.id',
    );
    $sort = mma_safe_sort(mma_param('sort', 'id', 'GET'), mma_param('dir', 'DESC', 'GET'), $sortMap, 'id', 'DESC');

    $where = array("p.abbreviation = ?", "p.status = '1'");
    $types = 's';
    $params = array($abbr);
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
        $types .= 'sssss';
        array_push($params, $like, $like, $like, $like, $like);
    }
    $whereSql = implode(' AND ', $where);

    $fromSql = "FROM module_set_position p
                LEFT JOIN `$tbl` ent ON ent.id = p.position
                LEFT JOIN prj_subproject sp ON sp.id = p.sub_prj
                LEFT JOIN master_menu mm ON mm.id = p.main_menu_id
                LEFT JOIN master_menu pm ON pm.id = p.parent_menu_id
                LEFT JOIN master_menu fm ON fm.id = p.menu_id
                LEFT JOIN mstr_emp he ON he.id = p.head_name
                LEFT JOIN mstr_emp ce ON ce.id = p.created_by";

    $totalRows = (int)mma_db_scalar($con, "SELECT COUNT(*) $fromSql WHERE $whereSql", $types, $params, 0);
    $meta = mma_pagination_meta($totalRows, $page, $limit);
    $sql = "SELECT p.id, p.position, p.sub_prj, p.head_name, p.created_on, p.created_by,
                   COALESCE(ent.$nameCol, 'N/A') AS entity_name,
                   COALESCE(sp.spname, 'N/A') AS subprj_name,
                   COALESCE(mm.menu_nme, 'N/A') AS main_menu_name,
                   COALESCE(pm.menu_nme, 'N/A') AS parent_menu_name,
                   COALESCE(fm.menu_nme, 'N/A') AS menu_name,
                   COALESCE(he.fullname, 'Other') AS head_fullname,
                   COALESCE(ce.fullname, 'N/A') AS creator_name
            $fromSql
            WHERE $whereSql
            ORDER BY {$sort['sql']} {$sort['dir']}
            LIMIT ? OFFSET ?";
    $data = mma_db_all($con, $sql, $types . 'ii', array_merge($params, array($meta['limit'], $meta['offset'])));
    if ($data === false) { $dbError = true; } else { $rows = $data; }
}

// Filter dropdown options for current tab
$tbl = $tabMeta['table'];
$nameCol = $tabMeta['name_col'];
$entityOpts = mma_db_all($con, "SELECT id, `$nameCol` AS label FROM `$tbl` ORDER BY `$nameCol` ASC");
$subOpts    = in_array($abbr, array('PM', 'PI'), true) ? mma_db_all($con, "SELECT id, spname AS label FROM prj_subproject WHERE status = '1' ORDER BY spname ASC") : array();
$empOpts    = ($abbr !== 'RA') ? mma_db_all($con, "SELECT DISTINCT e.id, e.fullname AS label FROM module_set_position p INNER JOIN mstr_emp e ON e.id = p.head_name WHERE p.abbreviation = ? AND p.status = '1' ORDER BY e.fullname ASC", 's', array($abbr)) : array();
$menuOpts   = ($abbr === 'OM') ? mma_db_all($con, "SELECT DISTINCT m.id, m.menu_nme AS label FROM module_set_position p INNER JOIN master_menu m ON m.id = p.menu_id WHERE p.abbreviation = 'OM' AND p.status = '1' ORDER BY m.menu_nme ASC") : array();

$queryState = array(
    'cust_type' => $custType,
    'date1'     => $date1,
    'date2'     => $date2,
    'entity_id' => $entityId > 0 ? $entityId : '',
    'spname'    => $subPrjId > 0 ? $subPrjId : '',
    'empnm'     => $empId > 0 ? $empId : '',
    'menu_id'   => $menuId > 0 ? $menuId : '',
    'q'         => $q,
    'limit'     => $meta['limit'],
    'sort'      => $sort['key'],
    'dir'       => $sort['dir'],
);
$excelUrl = mma_build_query_url('mngposition_excel.php', $queryState);
$pdfUrl   = mma_build_query_url('mngposition_pdf.php', $queryState);

require_once('../../new_header.php');
?>
<title>Set Position Listing : Suryam Group</title>
<link rel="stylesheet" href="../css/mma_modern.css?v=4">

<div id="page-wrapper" class="mma-opr-page">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0 mma-opr-heading">
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 pull-left px-2">
                            <?php echo mma_render_module_nav('position', '../'); ?>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <h4 class="m-0 mt-1 pt-1 text-center mma-opr-title">Set Position &mdash; <?php echo mma_e($tabMeta['label']); ?> (<?php echo (int)$meta['total_rows']; ?>)</h4>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="mma-opr-tools">
                                <a href="<?php echo mma_e($pdfUrl); ?>" class="mma-export-icon" data-toggle="tooltip" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a href="<?php echo mma_e($excelUrl); ?>" class="mma-export-icon" data-toggle="tooltip" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel" style="color: #28c76f;"></i></a>
                                <a href="set_position_add.php?cust_type=<?php echo mma_e($custType); ?>" class="btn btn-primary btn-xs"><i class="fa fa-plus"></i> Add Set Position</a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <!-- 11 Role Tabs -->
                        <ul class="nav nav-tabs mma-opr-tabs" role="tablist">
                            <?php foreach ($tabs as $key => $tMeta): ?>
                                <li class="<?php echo ($key === $custType) ? 'active' : ''; ?>" role="presentation">
                                    <a href="set_position.php?cust_type=<?php echo mma_e($key); ?>" role="tab" aria-selected="<?php echo ($key === $custType) ? 'true' : 'false'; ?>">
                                        <?php echo mma_e($tMeta['label']); ?>
                                        <span class="badge"><?php echo (int)$tabCounts[$key]; ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <?php echo mma_render_flash(); ?>
                                <?php if (!empty($dr['errors'])): ?>
                                    <div class="mma-alert mma-alert-warning" role="alert" style="margin:10px 12px 0 12px;">
                                        <span class="mma-alert-badge">Validation</span>
                                        <span class="mma-alert-text"><?php echo mma_e(implode(' ', $dr['errors'])); ?></span>
                                        <button type="button" class="mma-alert-close" aria-label="Close">&times;</button>
                                    </div>
                                <?php endif; ?>
                                <?php if ($dbError): ?>
                                    <div class="mma-alert mma-alert-error" role="alert" style="margin:10px 12px 0 12px;">
                                        <span class="mma-alert-badge">Error</span>
                                        <span class="mma-alert-text">Unable to load position records right now.</span>
                                        <button type="button" class="mma-alert-close" aria-label="Close">&times;</button>
                                    </div>
                                <?php endif; ?>

                                <div class="panel-heading mma-opr-filter">
                                    <form method="GET" action="set_position.php" onsubmit="return MMA.validateDateRange('date1','date2');">
                                        <input type="hidden" name="cust_type" value="<?php echo mma_e($custType); ?>">
                                        <input type="hidden" name="sort" value="<?php echo mma_e($sort['key']); ?>">
                                        <input type="hidden" name="dir" value="<?php echo mma_e($sort['dir']); ?>">
                                        <div class="row">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <div class="input-group date">
                                                            <input type="date" name="date1" id="date1" class="form-control" value="<?php echo mma_e($queryState['date1']); ?>" title="From Date">
                                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days"></i></span>
                                                        </div>
                                                        <span class="mma-field-error" id="date1_error"></span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <div class="input-group date">
                                                            <input type="date" name="date2" id="date2" class="form-control" value="<?php echo mma_e($queryState['date2']); ?>" title="To Date">
                                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days"></i></span>
                                                        </div>
                                                        <span class="mma-field-error" id="date2_error"></span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="entity_id" id="entity_id" class="form-control select2" data-auto-submit="1">
                                                            <option value=""><?php echo mma_e($tabMeta['entity_label']); ?> (All)</option>
                                                            <?php if ($entityOpts): foreach ($entityOpts as $o): ?>
                                                                <option value="<?php echo (int)$o['id']; ?>"<?php echo ($entityId === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['label']); ?></option>
                                                            <?php endforeach; endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <?php if (in_array($abbr, array('PM', 'PI'), true)): ?>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group mb-1">
                                                            <select name="spname" id="spname" class="form-control select2" data-auto-submit="1">
                                                                <option value="">Sub-Project (All)</option>
                                                                <?php if ($subOpts): foreach ($subOpts as $o): ?>
                                                                    <option value="<?php echo (int)$o['id']; ?>"<?php echo ($subPrjId === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['label']); ?></option>
                                                                <?php endforeach; endif; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($abbr === 'OM'): ?>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group mb-1">
                                                            <select name="menu_id" id="menu_id" class="form-control select2" data-auto-submit="1">
                                                                <option value="">Form Menu (All)</option>
                                                                <?php if ($menuOpts): foreach ($menuOpts as $o): ?>
                                                                    <option value="<?php echo (int)$o['id']; ?>"<?php echo ($menuId === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['label']); ?></option>
                                                                <?php endforeach; endif; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($abbr !== 'RA'): ?>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group mb-1">
                                                            <select name="empnm" id="empnm" class="form-control select2" data-auto-submit="1">
                                                                <option value=""><?php echo mma_e($tabMeta['label']); ?> (All)</option>
                                                                <?php if ($empOpts): foreach ($empOpts as $o): ?>
                                                                    <option value="<?php echo (int)$o['id']; ?>"<?php echo ((string)$queryState['empnm'] === (string)(int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['label']); ?></option>
                                                                <?php endforeach; endif; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="search" name="q" id="q" class="form-control" value="<?php echo mma_e($q); ?>" placeholder="Search">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary" type="submit" title="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top:4px;">
                                            <div class="col-lg-9 col-md-7 col-sm-6 col-xs-12"></div>
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-8">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" name="limit" id="maxRows" data-auto-submit="1">
                                                        <?php echo mma_limit_options_html($meta['limit']); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4">
                                                <div class="mma-opr-filter-actions">
                                                    <a href="set_position.php?cust_type=<?php echo mma_e($custType); ?>" class="btn btn-bitbucket" title="Reset Filters"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                    <div class="mma-col-filter-wrap">
                                                        <span class="table_filtericon" title="Show/Hide Columns" style="cursor:pointer;">
                                                            <i class="fa fa-filter btn btn-success" aria-hidden="true"></i>
                                                        </span>
                                                        <div class="table_column_filter">
                                                            <div class="toggles">
                                                                <label>
                                                                    <input type="checkbox" value="all" checked>
                                                                    <span>All</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="table-responsive mystys" role="region" aria-label="Set Position Table" tabindex="0">
                                    <table class="table table-striped table-bordered table-hover w-100 mma-opr-table" id="set_pos_tbl" style="margin-bottom:0px">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center">Sl. No.</th>
                                                <?php if ($abbr === 'OM'): ?>
                                                    <th class="text-center">Main Module</th>
                                                    <th class="text-center">Sub-Module</th>
                                                    <?php echo mma_sort_th('Form Menu', 'menu', $sort['key'], $sort['dir'], 'set_position.php', $queryState); ?>
                                                <?php endif; ?>
                                                <?php echo mma_sort_th($tabMeta['entity_label'], 'entity', $sort['key'], $sort['dir'], 'set_position.php', $queryState); ?>
                                                <?php if (in_array($abbr, array('PM', 'PI'), true)): ?>
                                                    <?php echo mma_sort_th('Sub-Project', 'sub_prj', $sort['key'], $sort['dir'], 'set_position.php', $queryState); ?>
                                                <?php endif; ?>
                                                <?php if ($abbr === 'RA'): ?>
                                                    <th class="text-center">Mapped Employees</th>
                                                <?php else: ?>
                                                    <?php echo mma_sort_th($tabMeta['label'], 'head_name', $sort['key'], $sort['dir'], 'set_position.php', $queryState); ?>
                                                <?php endif; ?>
                                                <?php echo mma_sort_th('Created By', 'created_by', $sort['key'], $sort['dir'], 'set_position.php', $queryState); ?>
                                                <?php echo mma_sort_th('Created On', 'created_on', $sort['key'], $sort['dir'], 'set_position.php', $queryState); ?>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $colSpan = 5;
                                            if ($abbr === 'OM') $colSpan += 3;
                                            if (in_array($abbr, array('PM', 'PI'), true)) $colSpan += 1;
                                            if (empty($rows)):
                                            ?>
                                                <tr><td colspan="<?php echo $colSpan; ?>" class="mma-empty-msg">"No Records Found"</td></tr>
                                            <?php else: $i = $meta['offset'] + 1; foreach ($rows as $r): ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i++; ?></td>
                                                    <?php if ($abbr === 'OM'): ?>
                                                        <td class="text-center"><?php echo mma_e($r['main_menu_name']); ?></td>
                                                        <td class="text-center"><?php echo mma_e($r['parent_menu_name']); ?></td>
                                                        <td class="text-center"><?php echo mma_e($r['menu_name']); ?></td>
                                                    <?php endif; ?>
                                                    <td class="text-center"><strong><?php echo mma_e($r['entity_name']); ?></strong></td>
                                                    <?php if (in_array($abbr, array('PM', 'PI'), true)): ?>
                                                        <td class="text-center"><?php echo mma_e($r['subprj_name']); ?></td>
                                                    <?php endif; ?>
                                                    <?php if ($abbr === 'RA'): ?>
                                                        <td class="text-center"><span class="mma-badge mma-badge-info"><?php echo (int)$r['emp_count']; ?> Employee(s)</span></td>
                                                    <?php else: ?>
                                                        <td class="text-center"><?php echo mma_e(mma_get_employee_detail($con, (int)$r['head_name'])); ?></td>
                                                    <?php endif; ?>
                                                    <td class="text-center"><?php echo mma_e($r['creator_name']); ?></td>
                                                    <td class="text-center"><?php echo mma_e($r['created_on']); ?></td>
                                                    <td class="text-center text-nowrap">
                                                        <?php if ($abbr === 'RA'): ?>
                                                            <a href="set_authority_view.php?auth_dept=<?php echo (int)$r['auth_dept']; ?>" class="btn btn-success btn-xs"><i class="fa fa-eye"></i> View</a>
                                                            <a href="set_authority_edit.php?auth_dept=<?php echo (int)$r['auth_dept']; ?>" class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> Edit</a>
                                                        <?php else: ?>
                                                            <a href="set_position_view.php?id=<?php echo (int)$r['id']; ?>" class="btn btn-success btn-xs"><i class="fa fa-eye"></i> View</a>
                                                            <a href="set_position_edit.php?id=<?php echo (int)$r['id']; ?>" class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> Edit</a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <?php echo mma_render_pagination($meta, 'set_position.php', $queryState); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script src="../js/mma_common.js?v=3"></script>
<script>
$(document).ready(function () {
    MMA.initColumnToggle('#set_pos_tbl');
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
