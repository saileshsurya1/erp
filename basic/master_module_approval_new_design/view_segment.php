<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
mma_require_admin();

$id = mma_int_param('id', 0, 'GET');
if ($id <= 0) {
    mma_set_flash('error', 'Invalid segment ID.');
    mma_redirect('segment_creation.php');
}

$record = mma_db_one(
    $con,
    "SELECT s.id, s.segment_name, s.purpose, s.created_on, s.created_by, s.updated_on, s.updated_by, COALESCE(e.fullname, 'N/A') AS creator_name
     FROM module_segment s
     LEFT JOIN mstr_emp e ON e.id = s.created_by
     WHERE s.id = ? LIMIT 1",
    'i',
    array($id)
);
if (!$record) {
    mma_set_flash('error', 'Segment record not found.');
    mma_redirect('segment_creation.php');
}

$history = mma_db_all(
    $con,
    "SELECT r.updated_on, COALESCE(e.fullname, 'N/A') AS updater_name
     FROM module_segment_records r
     LEFT JOIN mstr_emp e ON e.id = r.updated_by
     WHERE r.segment_id = ?
     ORDER BY r.updated_on DESC",
    'i',
    array($id)
);
if ($history === false) {
    $history = array();
}

require_once('../new_header.php');
?>
<title>View Segment : Suryam Group</title>
<link rel="stylesheet" href="css/mma_modern.css">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="mma-wrap">
            <?php echo mma_render_module_nav('segment'); ?>

            <div class="mma-card">
                <div class="mma-card-header">
                    <div class="mma-card-title-group">
                        <h1>Segment Details</h1>
                        <p class="mma-card-subtitle">Viewing record #<?php echo (int)$record['id']; ?> &mdash; <?php echo mma_e($record['segment_name']); ?></p>
                    </div>
                    <div class="mma-header-actions">
                        <a href="edit_segment.php?id=<?php echo (int)$record['id']; ?>" class="mma-btn mma-btn-warning"><?php echo mma_icon('edit'); ?> Edit</a>
                        <a href="segment_creation.php" class="mma-btn mma-btn-light"><?php echo mma_icon('back'); ?> Back to List</a>
                    </div>
                </div>

                <div class="mma-card-body">
                    <h2 class="mma-section-title">Primary Information</h2>
                    <div class="mma-detail-grid">
                        <div class="mma-detail-item">
                            <div class="mma-detail-label">Segment Name</div>
                            <div class="mma-detail-value"><?php echo mma_e($record['segment_name'] !== '' ? $record['segment_name'] : 'N/A'); ?></div>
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
