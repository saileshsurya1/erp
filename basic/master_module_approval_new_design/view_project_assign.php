<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
mma_require_admin();

$id = mma_int_param('id', 0, 'GET');
if ($id <= 0) {
    mma_set_flash('error', 'Invalid assignment ID.');
    mma_redirect('project_assignment.php');
}

$record = mma_db_one(
    $con,
    "SELECT a.id, a.created_on,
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
     WHERE a.id = ? LIMIT 1",
    'i',
    array($id)
);
if (!$record) {
    mma_set_flash('error', 'Project assignment record not found.');
    mma_redirect('project_assignment.php');
}

$history = mma_db_all(
    $con,
    "SELECT r.updated_on, r.ip_address, COALESCE(e.fullname, 'N/A') AS updater_name
     FROM module_prj_assign_records r
     LEFT JOIN mstr_emp e ON e.id = r.updated_by
     WHERE r.assign_id = ?
     ORDER BY r.updated_on DESC",
    'i',
    array($id)
);
if ($history === false) {
    $history = array();
}

require_once('../new_header.php');
?>
<title>View Project Assignment : Suryam Group</title>
<link rel="stylesheet" href="css/mma_modern.css">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="mma-wrap">
            <?php echo mma_render_module_nav('project'); ?>

            <div class="mma-card">
                <div class="mma-card-header">
                    <div class="mma-card-title-group">
                        <h1>Project Assignment Details</h1>
                        <p class="mma-card-subtitle">Viewing assignment #<?php echo (int)$record['id']; ?> &mdash; <?php echo mma_e($record['pname']); ?></p>
                    </div>
                    <div class="mma-header-actions">
                        <a href="edit_project_assign.php?id=<?php echo (int)$record['id']; ?>" class="mma-btn mma-btn-warning"><?php echo mma_icon('edit'); ?> Edit</a>
                        <a href="project_assignment.php" class="mma-btn mma-btn-light"><?php echo mma_icon('back'); ?> Back to List</a>
                    </div>
                </div>

                <div class="mma-card-body">
                    <h2 class="mma-section-title">Assignment Info</h2>
                    <div class="mma-detail-grid">
                        <div class="mma-detail-item"><div class="mma-detail-label">Project</div><div class="mma-detail-value"><?php echo mma_e($record['pname']); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Sub-Project</div><div class="mma-detail-value"><?php echo mma_e($record['spname']); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Business Unit</div><div class="mma-detail-value"><?php echo mma_e($record['unit_name']); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Zone</div><div class="mma-detail-value"><?php echo mma_e($record['zone_name']); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Segment</div><div class="mma-detail-value"><?php echo mma_e($record['segment_name']); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Factory</div><div class="mma-detail-value"><?php echo mma_e($record['factory_name']); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Assigned By</div><div class="mma-detail-value"><?php echo mma_e($record['assigner_name']); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Assigned On</div><div class="mma-detail-value"><?php echo mma_e($record['created_on']); ?></div></div>
                    </div>

                    <h2 class="mma-section-title mma-section-gap">Update History Trail</h2>
                    <div class="mma-table-wrap">
                        <table class="mma-table">
                            <thead>
                                <tr>
                                    <th class="text-center">Sl. No.</th>
                                    <th>Updated By</th>
                                    <th>Updated On</th>
                                    <th>IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($history)): ?>
                                    <tr><td colspan="4" class="mma-empty-cell">No history entries recorded.</td></tr>
                                <?php else: $k = 1; foreach ($history as $h): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $k++; ?></td>
                                        <td><?php echo mma_e($h['updater_name']); ?></td>
                                        <td><?php echo mma_e($h['updated_on']); ?></td>
                                        <td><?php echo mma_e($h['ip_address'] !== '' ? $h['ip_address'] : 'N/A'); ?></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script src="js/mma_common.js"></script>
<?php require_once('../new_footer.php'); ?>
