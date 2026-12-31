<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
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
$limit   = mma_per_page();
$page    = max(1, mma_int_param('page', 1, 'GET'));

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
$whereSql = implode(' AND ', $where);

$fromSql = "FROM module_prj_assignment a
            LEFT JOIN prj_project p ON p.id = a.prj_id
            LEFT JOIN prj_subproject sp ON sp.id = a.subprj_id
            LEFT JOIN module_bsns_unit u ON u.id = a.bsnsunit_id
            LEFT JOIN module_zone z ON z.id = a.zone_id
            LEFT JOIN module_segment sg ON sg.id = a.segment_id
            LEFT JOIN crmwtp_factory f ON f.id = a.factory_id
            LEFT JOIN mstr_emp e ON e.id = a.assign_by";

$totalRows = (int)mma_db_scalar($con, "SELECT COUNT(*) $fromSql WHERE $whereSql", $types, $params, 0);
$meta = mma_pagination_meta($totalRows, $page, $limit);

$rows = mma_db_all(
    $con,
    "SELECT a.id, a.created_on,
            COALESCE(p.pname, 'N/A') AS pname,
            COALESCE(sp.spname, 'N/A') AS spname,
            COALESCE(u.unit_name, 'N/A') AS unit_name,
            COALESCE(z.zone_name, 'N/A') AS zone_name,
            COALESCE(sg.segment_name, 'N/A') AS segment_name,
            COALESCE(f.factory_name, 'N/A') AS factory_name,
            COALESCE(e.fullname, 'N/A') AS assigner_name
     $fromSql
     WHERE $whereSql
     ORDER BY {$sort['sql']} {$sort['dir']}
     LIMIT ? OFFSET ?",
    $types . 'ii',
    array_merge($params, array($meta['limit'], $meta['offset']))
);
$dbError = ($rows === false);
if ($rows === false) {
    $rows = array();
}

// Distinct dropdown catalogs
$prjOpts  = mma_db_all($con, "SELECT id, pname FROM prj_project WHERE status = '1' ORDER BY pname ASC");
$subOpts  = ($pname > 0)
    ? mma_db_all($con, "SELECT id, spname FROM prj_subproject WHERE pid = ? AND status = '1' ORDER BY spname ASC", 'i', array($pname))
    : mma_db_all($con, "SELECT DISTINCT y.id, y.spname FROM module_prj_assignment x INNER JOIN prj_subproject y ON x.subprj_id = y.id WHERE x.status = '1' ORDER BY y.spname ASC");
$unitOpts = mma_db_all($con, "SELECT DISTINCT y.id, y.unit_name FROM module_prj_assignment x INNER JOIN module_bsns_unit y ON x.bsnsunit_id = y.id WHERE x.status = '1' ORDER BY y.unit_name ASC");
$zoneOpts = mma_db_all($con, "SELECT DISTINCT y.id, y.zone_name FROM module_prj_assignment x INNER JOIN module_zone y ON x.zone_id = y.id WHERE x.status = '1' ORDER BY y.zone_name ASC");
$segOpts  = mma_db_all($con, "SELECT DISTINCT y.id, y.segment_name FROM module_prj_assignment x INNER JOIN module_segment y ON x.segment_id = y.id WHERE x.status = '1' ORDER BY y.segment_name ASC");
$facOpts  = mma_db_all($con, "SELECT DISTINCT y.id, y.factory_name FROM module_prj_assignment x INNER JOIN crmwtp_factory y ON x.factory_id = y.id WHERE x.status = '1' ORDER BY y.factory_name ASC");
$empOpts  = mma_db_all($con, "SELECT DISTINCT y.id, y.fullname FROM module_prj_assignment x INNER JOIN mstr_emp y ON x.assign_by = y.id WHERE x.status = '1' ORDER BY y.fullname ASC");

$queryState = array(
    'date1'   => $date1,
    'date2'   => $date2,
    'pname'   => $pname > 0 ? $pname : '',
    'spname'  => $spname > 0 ? $spname : '',
    'uname'   => $uname > 0 ? $uname : '',
    'zname'   => $zname > 0 ? $zname : '',
    'segname' => $segname > 0 ? $segname : '',
    'facname' => $facname > 0 ? $facname : '',
    'assn_by' => $assnBy > 0 ? $assnBy : '',
    'q'       => $q,
    'limit'   => $meta['limit'],
    'sort'    => $sort['key'],
    'dir'     => $sort['dir'],
);
$excelUrl = mma_build_query_url('project_assign_excel.php', $queryState);
$pdfUrl   = mma_build_query_url('project_assign_pdf.php', $queryState);

require_once('../new_header.php');
?>
<title>Project Assignment : Suryam Group</title>
<link rel="stylesheet" href="css/mma_modern.css?v=4">

<div id="page-wrapper" class="mma-opr-page">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0 mma-opr-heading">
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 pull-left px-2">
                            <?php echo mma_render_module_nav('project'); ?>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <h4 class="m-0 mt-1 pt-1 text-center mma-opr-title">Project Assignment List (<?php echo (int)$meta['total_rows']; ?>)</h4>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="mma-opr-tools">
                                <a href="<?php echo mma_e($pdfUrl); ?>" class="mma-export-icon" data-toggle="tooltip" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a href="<?php echo mma_e($excelUrl); ?>" class="mma-export-icon" data-toggle="tooltip" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel" style="color: #28c76f;"></i></a>
                                <a href="add_project_assign.php" class="btn btn-primary btn-xs"><i class="fa fa-plus"></i> Assign Project</a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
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
                                        <span class="mma-alert-text">Unable to load project assignments right now. Please try again later.</span>
                                        <button type="button" class="mma-alert-close" aria-label="Close">&times;</button>
                                    </div>
                                <?php endif; ?>

                                <div class="panel-heading mma-opr-filter">
                                    <form method="GET" action="project_assignment.php" id="prjFilterForm" onsubmit="return MMA.validateDateRange('date1','date2');">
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
                                                        <select name="pname" id="pname" class="form-control select2">
                                                            <option value="">Project (All)</option>
                                                            <?php if ($prjOpts): foreach ($prjOpts as $o): ?>
                                                                <option value="<?php echo (int)$o['id']; ?>"<?php echo ($pname === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['pname']); ?></option>
                                                            <?php endforeach; endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="spname" id="spname" class="form-control select2" data-auto-submit="1">
                                                            <option value="">Sub-Project (All)</option>
                                                            <?php if ($subOpts): foreach ($subOpts as $o): ?>
                                                                <option value="<?php echo (int)$o['id']; ?>"<?php echo ($spname === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['spname']); ?></option>
                                                            <?php endforeach; endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="uname" id="uname" class="form-control select2" data-auto-submit="1">
                                                            <option value="">Business Unit (All)</option>
                                                            <?php if ($unitOpts): foreach ($unitOpts as $o): ?>
                                                                <option value="<?php echo (int)$o['id']; ?>"<?php echo ($uname === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['unit_name']); ?></option>
                                                            <?php endforeach; endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="zname" id="zname" class="form-control select2" data-auto-submit="1">
                                                            <option value="">Zone (All)</option>
                                                            <?php if ($zoneOpts): foreach ($zoneOpts as $o): ?>
                                                                <option value="<?php echo (int)$o['id']; ?>"<?php echo ($zname === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['zone_name']); ?></option>
                                                            <?php endforeach; endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="segname" id="segname" class="form-control select2" data-auto-submit="1">
                                                            <option value="">Segment (All)</option>
                                                            <?php if ($segOpts): foreach ($segOpts as $o): ?>
                                                                <option value="<?php echo (int)$o['id']; ?>"<?php echo ($segname === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['segment_name']); ?></option>
                                                            <?php endforeach; endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="facname" id="facname" class="form-control select2" data-auto-submit="1">
                                                            <option value="">Factory (All)</option>
                                                            <?php if ($facOpts): foreach ($facOpts as $o): ?>
                                                                <option value="<?php echo (int)$o['id']; ?>"<?php echo ($facname === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['factory_name']); ?></option>
                                                            <?php endforeach; endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="assn_by" id="assn_by" class="form-control select2" data-auto-submit="1">
                                                            <option value="">Assigned By (All)</option>
                                                            <?php if ($empOpts): foreach ($empOpts as $o): ?>
                                                                <option value="<?php echo (int)$o['id']; ?>"<?php echo ($assnBy === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['fullname']); ?></option>
                                                            <?php endforeach; endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="search" name="q" id="q" class="form-control" value="<?php echo mma_e($q); ?>" placeholder="Search">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary" type="submit" title="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-8">
                                                    <div class="form-group mb-1">
                                                        <select class="form-control select2" name="limit" id="maxRows" data-auto-submit="1">
                                                            <?php echo mma_limit_options_html($meta['limit']); ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4">
                                                    <div class="mma-opr-filter-actions">
                                                        <a href="project_assignment.php" class="btn btn-bitbucket" title="Reset Filters"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                                        </div>
                                    </form>
                                </div>

                                <div class="table-responsive mystys" role="region" aria-label="Project Assignment Table" tabindex="0">
                                    <table class="table table-striped table-bordered table-hover w-100 mma-opr-table" id="prj_assign_tbl" style="margin-bottom:0px">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center">Sl. No.</th>
                                                <?php echo mma_sort_th('Project', 'project', $sort['key'], $sort['dir'], 'project_assignment.php', $queryState); ?>
                                                <?php echo mma_sort_th('Sub-Project', 'subproject', $sort['key'], $sort['dir'], 'project_assignment.php', $queryState); ?>
                                                <?php echo mma_sort_th('Business Unit', 'unit', $sort['key'], $sort['dir'], 'project_assignment.php', $queryState); ?>
                                                <?php echo mma_sort_th('Zone', 'zone', $sort['key'], $sort['dir'], 'project_assignment.php', $queryState); ?>
                                                <?php echo mma_sort_th('Segment', 'segment', $sort['key'], $sort['dir'], 'project_assignment.php', $queryState); ?>
                                                <?php echo mma_sort_th('Factory', 'factory', $sort['key'], $sort['dir'], 'project_assignment.php', $queryState); ?>
                                                <?php echo mma_sort_th('Assigned By', 'assigned_by', $sort['key'], $sort['dir'], 'project_assignment.php', $queryState); ?>
                                                <?php echo mma_sort_th('Assigned On', 'created_on', $sort['key'], $sort['dir'], 'project_assignment.php', $queryState); ?>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($rows)): ?>
                                                <tr><td colspan="10" class="mma-empty-msg">"No Records Found"</td></tr>
                                            <?php else: $i = $meta['offset'] + 1; foreach ($rows as $r): ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i++; ?></td>
                                                    <td class="text-center"><strong><?php echo mma_e($r['pname']); ?></strong></td>
                                                    <td class="text-center"><?php echo mma_e($r['spname']); ?></td>
                                                    <td class="text-center"><?php echo mma_e($r['unit_name']); ?></td>
                                                    <td class="text-center"><?php echo mma_e($r['zone_name']); ?></td>
                                                    <td class="text-center"><?php echo mma_e($r['segment_name']); ?></td>
                                                    <td class="text-center"><?php echo mma_e($r['factory_name']); ?></td>
                                                    <td class="text-center"><?php echo mma_e($r['assigner_name']); ?></td>
                                                    <td class="text-center"><?php echo mma_e($r['created_on']); ?></td>
                                                    <td class="text-center text-nowrap">
                                                        <a href="view_project_assign.php?id=<?php echo (int)$r['id']; ?>" class="btn btn-success btn-xs"><i class="fa fa-eye"></i> View</a>
                                                        <a href="edit_project_assign.php?id=<?php echo (int)$r['id']; ?>" class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> Edit</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <?php echo mma_render_pagination($meta, 'project_assignment.php', $queryState); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../new_footer.php'); ?>
<script src="js/mma_common.js?v=3"></script>
<script>
$(document).ready(function () {
    MMA.initColumnToggle('#prj_assign_tbl');
    $('[data-toggle="tooltip"]').tooltip();
});
(function () {
    var csrf = <?php echo json_encode(mma_csrf_token()); ?>;
    var pnameEl = document.getElementById('pname');
    var spnameEl = document.getElementById('spname');
    function refreshSelect2(el) {
        if (window.jQuery && window.jQuery.fn && typeof window.jQuery.fn.select2 === 'function') {
            window.jQuery(el).trigger('change.select2');
        }
    }
    function loadSubprojects() {
        var pid = pnameEl.value;
        spnameEl.innerHTML = '<option value="">-- Loading... --</option>';
        refreshSelect2(spnameEl);
        if (!pid) {
            spnameEl.innerHTML = '<option value="">Sub-Project (All)</option>';
            refreshSelect2(spnameEl);
            return;
        }
        MMA.postForm('ajax.php', { parameter: 'subprojects', pid: pid }, csrf)
            .then(function (r) { return r.json(); })
            .then(function (res) {
                var html = '<option value="">Sub-Project (All)</option>';
                if (res.ok && Array.isArray(res.options)) {
                    res.options.forEach(function (o) {
                        html += '<option value="' + MMA.esc(o.id) + '">' + MMA.esc(o.spname) + '</option>';
                    });
                }
                spnameEl.innerHTML = html;
                refreshSelect2(spnameEl);
            })
            .catch(function () {
                spnameEl.innerHTML = '<option value="">-- Failed to load --</option>';
                refreshSelect2(spnameEl);
            });
    }
    if (pnameEl && spnameEl) {
        if (window.jQuery) {
            window.jQuery(pnameEl).on('change', loadSubprojects);
        } else {
            pnameEl.addEventListener('change', loadSubprojects);
        }
    }
})();
</script>
