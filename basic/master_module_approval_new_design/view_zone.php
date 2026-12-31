<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
mma_require_admin();

$id = mma_int_param('id', 0, 'GET');
if ($id <= 0) {
    mma_set_flash('error', 'Invalid zone ID.');
    mma_redirect('zone_creation.php');
}

$record = mma_db_one(
    $con,
    "SELECT z.id, z.zone_name, z.purpose, z.created_on, z.created_by, z.updated_on, z.updated_by, COALESCE(e.fullname, 'N/A') AS creator_name
     FROM module_zone z
     LEFT JOIN mstr_emp e ON e.id = z.created_by
     WHERE z.id = ? LIMIT 1",
    'i',
    array($id)
);
if (!$record) {
    mma_set_flash('error', 'Zone record not found.');
    mma_redirect('zone_creation.php');
}

$history = mma_db_all(
    $con,
    "SELECT r.updated_on, COALESCE(e.fullname, 'N/A') AS updater_name
     FROM module_zone_records r
     LEFT JOIN mstr_emp e ON e.id = r.updated_by
     WHERE r.zone_id = ?
     ORDER BY r.updated_on DESC",
    'i',
    array($id)
);
if ($history === false) {
    $history = array();
}

require_once('../new_header.php');
?>
<title>View Zone : Suryam Group</title>
<link rel="stylesheet" href="css/mma_modern.css">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="mma-wrap">
            <?php echo mma_render_module_nav('zone'); ?>

            <div class="mma-card">
                <div class="mma-card-header">
                    <div class="mma-card-title-group">
                        <h1>Zone Details</h1>
                        <p class="mma-card-subtitle">Viewing record #<?php echo (int)$record['id']; ?> &mdash; <?php echo mma_e($record['zone_name']); ?></p>
                    </div>
                    <div class="mma-header-actions">
                        <a href="edit_zone.php?id=<?php echo (int)$record['id']; ?>" class="mma-btn mma-btn-warning"><?php echo mma_icon('edit'); ?> Edit</a>
                        <a href="zone_creation.php" class="mma-btn mma-btn-light"><?php echo mma_icon('back'); ?> Back to List</a>
                    </div>
                </div>

                <div class="mma-card-body">
                    <h2 class="mma-section-title">Primary Information</h2>
                    <div class="mma-detail-grid">
                        <div class="mma-detail-item">
                            <div class="mma-detail-label">Zone Name</div>
                            <div class="mma-detail-value"><?php echo mma_e($record['zone_name'] !== '' ? $record['zone_name'] : 'N/A'); ?></div>
                        </div>
                        <div class="mma-detail-item">
                            <div class="mma-detail-label">Purpose</div>
                            <div class="mma-detail-value"><?php echo mma_e($record['purpose'] !== '' ? $record['purpose'] : 'N/A'); ?></div>
                        </div>
                        <div class="mma-detail-item">
                            <div class="mma-detail-label">Created By</div>
                            <div class="mma-detail-value"><?php echo mma_e($record['creator_name']); ?></div>
                        </div>
                        <div class="mma-detail-item">
                            <div class="mma-detail-label">Created On</div>
                            <div class="mma-detail-value"><?php echo mma_e($record['created_on']); ?></div>
                        </div>
                    </div>

                    <h2 class="mma-section-title mma-section-gap">Update History Trail</h2>
                    <div class="mma-table-wrap">
                        <table class="mma-table">
                            <thead>
                                <tr>
                                    <th class="text-center">Sl. No.</th>
                                    <th>Updated By</th>
                                    <th>Updated On</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($history)): ?>
                                    <tr><td colspan="3" class="mma-empty-cell">No history entries recorded.</td></tr>
                                <?php else: $k = 1; foreach ($history as $h): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $k++; ?></td>
                                        <td><?php echo mma_e($h['updater_name']); ?></td>
                                        <td><?php echo mma_e($h['updated_on']); ?></td>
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
