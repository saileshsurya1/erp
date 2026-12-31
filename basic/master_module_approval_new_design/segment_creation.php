<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
mma_require_admin();

$dr = mma_validate_date_range(mma_param('date1', '', 'GET'), mma_param('date2', '', 'GET'));
$date1 = $dr['date1'];
$date2 = $dr['date2'];
$segname = mma_param('segment_name', mma_param('zname', '', 'GET'), 'GET');
$prps    = mma_param('prps', '', 'GET');
$cby     = mma_int_param('cby', 0, 'GET');
$q       = mma_param('q', '', 'GET');
$limit   = mma_per_page();
$page    = max(1, mma_int_param('page', 1, 'GET'));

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
$whereSql = implode(' AND ', $where);

$totalRows = (int)mma_db_scalar($con, "SELECT COUNT(*) FROM module_segment s LEFT JOIN mstr_emp e ON e.id = s.created_by WHERE $whereSql", $types, $params, 0);
$meta = mma_pagination_meta($totalRows, $page, $limit);

$rows = mma_db_all(
    $con,
    "SELECT s.id, s.segment_name, s.purpose, s.created_on, s.created_by, COALESCE(e.fullname, 'N/A') AS creator_name
     FROM module_segment s
     LEFT JOIN mstr_emp e ON e.id = s.created_by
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

// Fixed: uses module_segment instead of legacy module_zone typo
$segOpts  = mma_db_all($con, "SELECT DISTINCT segment_name FROM module_segment WHERE status = '1' AND segment_name <> '' ORDER BY segment_name ASC");
$prpsOpts = mma_db_all($con, "SELECT DISTINCT purpose FROM module_segment WHERE status = '1' AND purpose <> '' ORDER BY purpose ASC");
$cbyOpts  = mma_db_all($con, "SELECT DISTINCT e.id, e.fullname FROM module_segment s INNER JOIN mstr_emp e ON e.id = s.created_by WHERE s.status = '1' ORDER BY e.fullname ASC");

$queryState = array(
    'date1'        => $date1,
    'date2'        => $date2,
    'segment_name' => $segname,
    'prps'         => $prps,
    'cby'          => $cby > 0 ? $cby : '',
    'q'            => $q,
    'limit'        => $meta['limit'],
    'sort'         => $sort['key'],
    'dir'          => $sort['dir'],
);
$excelUrl = mma_build_query_url('segment_excel.php', $queryState);
$pdfUrl   = mma_build_query_url('segment_pdf.php', $queryState);

require_once('../new_header.php');
?>
<title>Segment Creation : Suryam Group</title>
<link rel="stylesheet" href="css/mma_modern.css?v=4">

<div id="page-wrapper" class="mma-opr-page">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0 mma-opr-heading">
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 pull-left px-2">
                            <?php echo mma_render_module_nav('segment'); ?>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <h4 class="m-0 mt-1 pt-1 text-center mma-opr-title">Segment Creation List (<?php echo (int)$meta['total_rows']; ?>)</h4>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="mma-opr-tools">
                                <a href="<?php echo mma_e($pdfUrl); ?>" class="mma-export-icon" data-toggle="tooltip" title="Download PDF" data-log-action="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a href="<?php echo mma_e($excelUrl); ?>" class="mma-export-icon" data-toggle="tooltip" title="Download Excel" data-log-action="Download Excel"><i class="fa-sharp fa-solid fa-file-excel" style="color: #28c76f;"></i></a>
                                <a href="add_segment.php" class="btn btn-primary btn-xs"><i class="fa fa-plus"></i> Add Segment</a>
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
                                        <span class="mma-alert-text">Unable to load segments right now. Please try again later.</span>
                                        <button type="button" class="mma-alert-close" aria-label="Close">&times;</button>
                                    </div>
                                <?php endif; ?>

                                <div class="panel-heading mma-opr-filter">
                                    <form method="GET" action="segment_creation.php" onsubmit="return MMA.validateDateRange('date1','date2');">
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
                                                        <select name="segment_name" id="segment_name" class="form-control select2" data-auto-submit="1">
                                                            <option value="">Segment Name (All)</option>
                                                            <?php if ($segOpts): foreach ($segOpts as $opt): ?>
                                                                <option value="<?php echo mma_e($opt['segment_name']); ?>"<?php echo ($segname === $opt['segment_name']) ? ' selected' : ''; ?>><?php echo mma_e($opt['segment_name']); ?></option>
                                                            <?php endforeach; endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="prps" id="prps" class="form-control select2" data-auto-submit="1">
                                                            <option value="">Purpose (All)</option>
                                                            <?php if ($prpsOpts): foreach ($prpsOpts as $opt): ?>
                                                                <option value="<?php echo mma_e($opt['purpose']); ?>"<?php echo ($prps === $opt['purpose']) ? ' selected' : ''; ?>><?php echo mma_e($opt['purpose']); ?></option>
                                                            <?php endforeach; endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="cby" id="cby" class="form-control select2" data-auto-submit="1">
                                                            <option value="">Created By (All)</option>
                                                            <?php if ($cbyOpts): foreach ($cbyOpts as $opt): ?>
                                                                <option value="<?php echo (int)$opt['id']; ?>"<?php echo ($cby === (int)$opt['id']) ? ' selected' : ''; ?>><?php echo mma_e($opt['fullname']); ?></option>
                                                            <?php endforeach; endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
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
                                                    <a href="segment_creation.php" class="btn btn-bitbucket" title="Reset Filters"><i class="fa-duotone fa-arrows-rotate"></i></a>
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

                                <div class="table-responsive mystys" role="region" aria-label="Segment Creation Table" tabindex="0">
                                    <table class="table table-striped table-bordered table-hover w-100 mma-opr-table" id="segment_tbl" style="margin-bottom:0px">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center">Sl. No.</th>
                                                <?php echo mma_sort_th('Segment Name', 'segment_name', $sort['key'], $sort['dir'], 'segment_creation.php', $queryState); ?>
                                                <?php echo mma_sort_th('Purpose', 'purpose', $sort['key'], $sort['dir'], 'segment_creation.php', $queryState); ?>
                                                <?php echo mma_sort_th('Created On', 'created_on', $sort['key'], $sort['dir'], 'segment_creation.php', $queryState); ?>
                                                <?php echo mma_sort_th('Created By', 'created_by', $sort['key'], $sort['dir'], 'segment_creation.php', $queryState); ?>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($rows)): ?>
                                                <tr><td colspan="6" class="mma-empty-msg">"No Records Found"</td></tr>
                                            <?php else: $i = $meta['offset'] + 1; foreach ($rows as $row): ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i++; ?></td>
                                                    <td class="text-center"><strong><?php echo mma_e($row['segment_name'] !== '' ? $row['segment_name'] : 'N/A'); ?></strong></td>
                                                    <td class="text-center"><?php echo mma_e($row['purpose'] !== '' ? $row['purpose'] : 'N/A'); ?></td>
                                                    <td class="text-center"><?php echo mma_e($row['created_on']); ?></td>
                                                    <td class="text-center"><?php echo mma_e($row['creator_name']); ?></td>
                                                    <td class="text-center text-nowrap">
                                                        <a href="view_segment.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-success btn-xs"><i class="fa fa-eye"></i> View</a>
                                                        <a href="edit_segment.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> Edit</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <?php echo mma_render_pagination($meta, 'segment_creation.php', $queryState); ?>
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
    MMA.initColumnToggle('#segment_tbl');
    $('[data-toggle="tooltip"]').tooltip();
});
document.querySelectorAll('[data-log-action]').forEach(function (el) {
    el.addEventListener('click', function () {
        MMA.logActivity(<?php echo json_encode(SITE_URL . '/basic/erp_reports/all_activity/all_activity_ajax.php'); ?>, {
            module: 'Master Data',
            sub_module: 'Module Approval',
            sub_sub_module: 'Segment Creation',
            sub_sub_module2: '',
            sts_dtls: el.getAttribute('data-log-action'),
            module_dtls: 'master_module_approval/segment_creation.php',
            ip_address: <?php echo json_encode(isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : ''); ?>,
            sessionid: <?php echo json_encode((string)mma_current_user_id()); ?>
        });
    });
});
</script>
