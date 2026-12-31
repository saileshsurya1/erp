<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
mma_require_admin();

$dr = mma_validate_date_range(mma_param('date1', '', 'GET'), mma_param('date2', '', 'GET'));
$date1  = $dr['date1'];
$date2  = $dr['date2'];
$mod    = mma_int_param('mod', 0, 'GET');
$sbmod  = mma_int_param('sbmod', 0, 'GET');
$assnBy = mma_int_param('assn_by', 0, 'GET');
$finSts = mma_param('fin_sts', '', 'GET');
$q      = mma_param('q', '', 'GET');
$limit  = mma_per_page();
$page   = max(1, mma_int_param('page', 1, 'GET'));

$sortMap = array(
    'module'     => 'mm.menu_nme',
    'submodule'  => 'pm.menu_nme',
    'menu'       => 'fm.menu_nme',
    'audit_req'  => 'm.audit_req',
    'priority'   => 'm.priority_req',
    'fin_status' => 'm.financial_status',
    'created_on' => 'm.created_on',
    'created_by' => 'e.fullname',
    'id'         => 'm.id',
);
$sort = mma_safe_sort(mma_param('sort', 'id', 'GET'), mma_param('dir', 'DESC', 'GET'), $sortMap, 'id', 'DESC');

$where = array('1=1');
$types = '';
$params = array();
if ($date1 !== '' && $date2 !== '') {
    $where[] = 'DATE(m.created_on) BETWEEN ? AND ?'; $types .= 'ss'; $params[] = $date1; $params[] = $date2;
} elseif ($date1 !== '') {
    $where[] = 'DATE(m.created_on) >= ?'; $types .= 's'; $params[] = $date1;
} elseif ($date2 !== '') {
    $where[] = 'DATE(m.created_on) <= ?'; $types .= 's'; $params[] = $date2;
}
if ($mod > 0)    { $where[] = 'm.main_menu_id = ?'; $types .= 'i'; $params[] = $mod; }
if ($sbmod > 0)  { $where[] = 'm.menu_id = ?';      $types .= 'i'; $params[] = $sbmod; }
if ($assnBy > 0) { $where[] = 'm.created_by = ?';   $types .= 'i'; $params[] = $assnBy; }
if ($finSts === '0' || $finSts === '1') {
    $where[] = 'm.financial_status = ?'; $types .= 's'; $params[] = $finSts;
}
if ($q !== '') {
    $like = '%' . $q . '%';
    $where[] = '(mm.menu_nme LIKE ? OR pm.menu_nme LIKE ? OR fm.menu_nme LIKE ? OR e.fullname LIKE ?)';
    $types .= 'ssss';
    array_push($params, $like, $like, $like, $like);
}
$whereSql = implode(' AND ', $where);

$fromSql = "FROM module_approval_matrix m
            LEFT JOIN master_menu mm ON mm.id = m.main_menu_id
            LEFT JOIN master_menu pm ON pm.id = m.parent_menu_id
            LEFT JOIN master_menu fm ON fm.id = m.menu_id
            LEFT JOIN mstr_emp e ON e.id = m.created_by";

$totalRows = (int)mma_db_scalar($con, "SELECT COUNT(*) $fromSql WHERE $whereSql", $types, $params, 0);
$meta = mma_pagination_meta($totalRows, $page, $limit);

$rows = mma_db_all(
    $con,
    "SELECT m.id, m.audit_req, m.priority_req, m.final_stage_req, m.financial_status, m.cash_range_req, m.created_on,
            COALESCE(mm.menu_nme, 'N/A') AS module_name,
            COALESCE(pm.menu_nme, 'N/A') AS submodule_name,
            COALESCE(fm.menu_nme, 'N/A') AS menu_name,
            COALESCE(e.fullname, 'N/A') AS creator_name,
            (SELECT COUNT(*) FROM module_approval_matrix_details d WHERE d.parent_id = m.id AND d.status = '1') AS stage_count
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

$modOpts = mma_db_all($con, "SELECT DISTINCT y.id, y.menu_nme FROM module_approval_matrix x INNER JOIN master_menu y ON x.main_menu_id = y.id ORDER BY y.menu_nme ASC");
$subOpts = mma_db_all($con, "SELECT DISTINCT y.id, y.menu_nme FROM module_approval_matrix x INNER JOIN master_menu y ON x.menu_id = y.id ORDER BY y.menu_nme ASC");
$empOpts = mma_db_all($con, "SELECT DISTINCT y.id, y.fullname FROM module_approval_matrix x INNER JOIN mstr_emp y ON x.created_by = y.id ORDER BY y.fullname ASC");

$queryState = array(
    'date1'   => $date1,
    'date2'   => $date2,
    'mod'     => $mod > 0 ? $mod : '',
    'sbmod'   => $sbmod > 0 ? $sbmod : '',
    'assn_by' => $assnBy > 0 ? $assnBy : '',
    'fin_sts' => $finSts,
    'q'       => $q,
    'limit'   => $meta['limit'],
    'sort'    => $sort['key'],
    'dir'     => $sort['dir'],
);
$excelUrl = mma_build_query_url('approval_matrix_excel.php', $queryState);
$pdfUrl   = mma_build_query_url('approval_view_pdf.php', $queryState);

function mma_flag_badge($val) {
    if ((string)$val === '1') return '<span class="mma-badge mma-badge-yes">Yes</span>';
    if ((string)$val === '0') return '<span class="mma-badge mma-badge-no">No</span>';
    return '<span class="mma-badge mma-badge-na">Not Required</span>';
}

require_once('../new_header.php');
?>
<title>Approval Matrix : Suryam Group</title>
<link rel="stylesheet" href="css/mma_modern.css?v=4">

<div id="page-wrapper" class="mma-opr-page">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0 mma-opr-heading">
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 pull-left px-2">
                            <?php echo mma_render_module_nav('matrix'); ?>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <h4 class="m-0 mt-1 pt-1 text-center mma-opr-title">Approval Matrix List (<?php echo (int)$meta['total_rows']; ?>)</h4>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="mma-opr-tools">
                                <a href="<?php echo mma_e($pdfUrl); ?>" class="mma-export-icon" data-toggle="tooltip" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a href="<?php echo mma_e($excelUrl); ?>" class="mma-export-icon" data-toggle="tooltip" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel" style="color: #28c76f;"></i></a>
                                <a href="approval_matrix_form.php" class="btn btn-primary btn-xs"><i class="fa fa-plus"></i> Set Approval</a>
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
                                        <span class="mma-alert-text">Unable to load approval matrix records right now.</span>
                                        <button type="button" class="mma-alert-close" aria-label="Close">&times;</button>
                                    </div>
                                <?php endif; ?>

                                <div class="panel-heading mma-opr-filter">
                                    <form method="GET" action="approval_matrix.php" onsubmit="return MMA.validateDateRange('date1','date2');">
                                        <input type="hidden" name="sort" value="<?php echo mma_e($sort['key']); ?>">
                                        <input type="hidden" name="dir" value="<?php echo mma_e($sort['dir']); ?>">
                                        <div class="row">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <div class="input-group date">
                                                            <input type="date" name="date1" id="date1" class="form-control" value="<?php echo mma_e($queryState['date1']); ?>" title="Created From">
                                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days"></i></span>
                                                        </div>
                                                        <span class="mma-field-error" id="date1_error"></span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <div class="input-group date">
                                                            <input type="date" name="date2" id="date2" class="form-control" value="<?php echo mma_e($queryState['date2']); ?>" title="Created To">
                                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days"></i></span>
                                                        </div>
                                                        <span class="mma-field-error" id="date2_error"></span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="mod" id="mod" class="form-control select2" data-auto-submit="1">
                                                            <option value="">Module (All)</option>
                                                            <?php if ($modOpts): foreach ($modOpts as $o): ?>
                                                                <option value="<?php echo (int)$o['id']; ?>"<?php echo ($mod === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['menu_nme']); ?></option>
                                                            <?php endforeach; endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="sbmod" id="sbmod" class="form-control select2" data-auto-submit="1">
                                                            <option value="">Form Menu (All)</option>
                                                            <?php if ($subOpts): foreach ($subOpts as $o): ?>
                                                                <option value="<?php echo (int)$o['id']; ?>"<?php echo ($sbmod === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['menu_nme']); ?></option>
                                                            <?php endforeach; endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="fin_sts" id="fin_sts" class="form-control select2" data-auto-submit="1">
                                                            <option value="">Financial Status (All)</option>
                                                            <option value="1"<?php echo ($finSts === '1') ? ' selected' : ''; ?>>Yes (Financial)</option>
                                                            <option value="0"<?php echo ($finSts === '0') ? ' selected' : ''; ?>>No (Non-Financial)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="assn_by" id="assn_by" class="form-control select2" data-auto-submit="1">
                                                            <option value="">Created By (All)</option>
                                                            <?php if ($empOpts): foreach ($empOpts as $o): ?>
                                                                <option value="<?php echo (int)$o['id']; ?>"<?php echo ($assnBy === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['fullname']); ?></option>
                                                            <?php endforeach; endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="margin-top:4px;">
                                            <div class="col-lg-3 col-md-5 col-sm-6 col-xs-12">
                                                <div class="form-group input-group mb-1">
                                                    <input type="search" name="q" id="q" class="form-control" value="<?php echo mma_e($q); ?>" placeholder="Search">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="submit" title="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-2 hidden-sm hidden-xs"></div>
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-8">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" name="limit" id="maxRows" data-auto-submit="1">
                                                        <?php echo mma_limit_options_html($meta['limit']); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4">
                                                <div class="mma-opr-filter-actions">
                                                    <a href="approval_matrix.php" class="btn btn-bitbucket" title="Reset Filters"><i class="fa-duotone fa-arrows-rotate"></i></a>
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

                                <div class="table-responsive mystys" role="region" aria-label="Approval Matrix Table" tabindex="0">
                                    <table class="table table-striped table-bordered table-hover w-100 mma-opr-table" id="matrix_tbl" style="margin-bottom:0px">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center">Sl. No.</th>
                                                <?php echo mma_sort_th('Module', 'module', $sort['key'], $sort['dir'], 'approval_matrix.php', $queryState); ?>
                                                <?php echo mma_sort_th('Sub-Module', 'submodule', $sort['key'], $sort['dir'], 'approval_matrix.php', $queryState); ?>
                                                <?php echo mma_sort_th('Form Menu', 'menu', $sort['key'], $sort['dir'], 'approval_matrix.php', $queryState); ?>
                                                <?php echo mma_sort_th('Auditor', 'audit_req', $sort['key'], $sort['dir'], 'approval_matrix.php', $queryState, 'text-center'); ?>
                                                <?php echo mma_sort_th('Priority', 'priority', $sort['key'], $sort['dir'], 'approval_matrix.php', $queryState, 'text-center'); ?>
                                                <th class="text-center">Cash Related</th>
                                                <?php echo mma_sort_th('Financial', 'fin_status', $sort['key'], $sort['dir'], 'approval_matrix.php', $queryState, 'text-center'); ?>
                                                <th class="text-center">Cash Range</th>
                                                <th class="text-center">Stages</th>
                                                <?php echo mma_sort_th('Created On', 'created_on', $sort['key'], $sort['dir'], 'approval_matrix.php', $queryState); ?>
                                                <?php echo mma_sort_th('Created By', 'created_by', $sort['key'], $sort['dir'], 'approval_matrix.php', $queryState); ?>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($rows)): ?>
                                                <tr><td colspan="13" class="mma-empty-msg">"No Records Found"</td></tr>
                                            <?php else: $i = $meta['offset'] + 1; foreach ($rows as $r): ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i++; ?></td>
                                                    <td class="text-center"><?php echo mma_e($r['module_name']); ?></td>
                                                    <td class="text-center"><?php echo mma_e($r['submodule_name']); ?></td>
                                                    <td class="text-center"><strong><?php echo mma_e($r['menu_name']); ?></strong></td>
                                                    <td class="text-center"><?php echo mma_flag_badge($r['audit_req']); ?></td>
                                                    <td class="text-center"><span class="mma-badge mma-badge-warn"><?php echo mma_e(mma_priority_label($r['priority_req'])); ?></span></td>
                                                    <td class="text-center"><?php echo mma_flag_badge($r['final_stage_req']); ?></td>
                                                    <td class="text-center"><?php echo mma_flag_badge($r['financial_status']); ?></td>
                                                    <td class="text-center"><?php echo mma_flag_badge($r['cash_range_req']); ?></td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-primary btn-xs" data-stage-id="<?php echo (int)$r['id']; ?>" data-menu-name="<?php echo mma_e($r['menu_name']); ?>">
                                                            <i class="fa fa-sitemap"></i> <?php echo (int)$r['stage_count']; ?> Stage(s)
                                                        </button>
                                                    </td>
                                                    <td class="text-center"><?php echo mma_e($r['created_on']); ?></td>
                                                    <td class="text-center"><?php echo mma_e($r['creator_name']); ?></td>
                                                    <td class="text-center text-nowrap">
                                                        <a href="approval_view.php?id=<?php echo (int)$r['id']; ?>" class="btn btn-success btn-xs"><i class="fa fa-eye"></i> View</a>
                                                        <a href="approval_matrix_editform.php?id=<?php echo (int)$r['id']; ?>" class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> Edit</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <?php echo mma_render_pagination($meta, 'approval_matrix.php', $queryState); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap Stage Modal matching All_individual_Operator_rate.php -->
    <div class="modal fade" id="stageModal" tabindex="-1" role="dialog" aria-labelledby="stageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" style="width: 85%;">
            <div class="modal-content">
                <div class="modal-header bg-primary" style="background-color: #337ab7; color: #fff; border-top-left-radius: 4px; border-top-right-radius: 4px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 0.9;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="stageModalLabel"><i class="fa fa-sitemap"></i> Approval Stages</h4>
                </div>
                <div class="modal-body" id="stageModalBody" style="max-height: 75vh; overflow-y: auto;">
                    <div class="text-center" style="padding: 30px;"><i class="fa fa-spinner fa-spin fa-2x"></i><p style="margin-top: 10px;">Loading stages...</p></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once('../new_footer.php'); ?>
<script src="js/mma_common.js?v=3"></script>
<script>
$(document).ready(function () {
    MMA.initColumnToggle('#matrix_tbl');
    $('[data-toggle="tooltip"]').tooltip();
});
(function () {
    var csrf = <?php echo json_encode(mma_csrf_token()); ?>;
    $(document).on('click', '[data-stage-id]', function () {
        var id = $(this).attr('data-stage-id');
        var name = $(this).attr('data-menu-name') || 'Approval Matrix';
        $('#stageModalLabel').html('<i class="fa fa-sitemap"></i> Approval Stages &mdash; ' + MMA.esc(name));
        $('#stageModalBody').html('<div class="text-center" style="padding: 30px;"><i class="fa fa-spinner fa-spin fa-2x"></i><p style="margin-top: 10px;">Loading stages...</p></div>');
        $('#stageModal').modal('show');
        MMA.postForm('ajax.php', { parameter: 'stage_modal', id: id }, csrf)
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.ok) {
                    $('#stageModalBody').html(res.html);
                } else {
                    $('#stageModalBody').html('<div class="alert alert-danger text-center">' + MMA.esc(res.error || 'Failed to load stages.') + '</div>');
                }
            })
            .catch(function () {
                $('#stageModalBody').html('<div class="alert alert-danger text-center">Network error while loading stages.</div>');
            });
    });
})();
</script>
