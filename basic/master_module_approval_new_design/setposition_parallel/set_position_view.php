<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once(__DIR__ . '/../includes/mma_common.php');
mma_require_admin();

$id = mma_int_param('id', 0, 'GET');
if ($id <= 0) {
    mma_set_flash('error', 'Invalid position ID.');
    mma_redirect('set_position.php');
}

$record = mma_db_one($con, "SELECT * FROM module_set_position WHERE id = ? LIMIT 1", 'i', array($id));
if (!$record) {
    mma_set_flash('error', 'Position record not found.');
    mma_redirect('set_position.php');
}

$abbr = (string)$record['abbreviation'];
$custType = mma_tab_key_by_abbr($abbr);
$tabs = mma_position_tabs();
$tabMeta = $tabs[$custType];
$entityName = mma_lookup_position_entity($con, $abbr, (int)$record['position']);
$subPrjName = ((int)$record['sub_prj'] > 0) ? (string)mma_db_scalar($con, "SELECT spname FROM prj_subproject WHERE id = ? LIMIT 1", 'i', array((int)$record['sub_prj']), 'N/A') : '';
$menuName = ((int)$record['menu_id'] > 0) ? mma_get_menu_name($con, (int)$record['menu_id']) : '';

$history = mma_db_all(
    $con,
    "SELECT r.updated_on, r.msg, r.ip_address, COALESCE(e.fullname, 'N/A') AS updater_name
     FROM module_set_position_records r
     LEFT JOIN mstr_emp e ON e.id = r.updated_by
     WHERE r.set_posn_id = ?
     ORDER BY r.id DESC",
    'i',
    array($id)
);
if ($history === false) {
    $history = array();
}

require_once('../../new_header.php');
?>
<title>View Position : Suryam Group</title>
<link rel="stylesheet" href="../css/mma_modern.css">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="mma-wrap">
            <?php echo mma_render_module_nav('position', '../'); ?>

            <div class="mma-card">
                <div class="mma-card-header">
                    <div class="mma-card-title-group">
                        <h1>Position Details &mdash; <?php echo mma_e($tabMeta['label']); ?></h1>
                        <p class="mma-card-subtitle">Viewing assignment #<?php echo (int)$record['id']; ?></p>
                    </div>
                    <div class="mma-header-actions">
                        <a href="set_position_edit.php?id=<?php echo (int)$record['id']; ?>" class="mma-btn mma-btn-warning"><?php echo mma_icon('edit'); ?> Edit</a>
                        <a href="set_position.php?cust_type=<?php echo mma_e($custType); ?>" class="mma-btn mma-btn-light"><?php echo mma_icon('back'); ?> Back to List</a>
                    </div>
                </div>

                <div class="mma-card-body">
                    <h2 class="mma-section-title">Position Information</h2>
                    <div class="mma-detail-grid">
                        <div class="mma-detail-item"><div class="mma-detail-label">Role</div><div class="mma-detail-value"><?php echo mma_e($tabMeta['label'] . ' (' . $abbr . ')'); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label"><?php echo mma_e($tabMeta['entity_label']); ?></div><div class="mma-detail-value"><?php echo mma_e($entityName); ?></div></div>
                        <?php if ($subPrjName !== ''): ?>
                            <div class="mma-detail-item"><div class="mma-detail-label">Sub-Project</div><div class="mma-detail-value"><?php echo mma_e($subPrjName); ?></div></div>
                        <?php endif; ?>
                        <?php if ($menuName !== ''): ?>
                            <div class="mma-detail-item"><div class="mma-detail-label">Form Menu</div><div class="mma-detail-value"><?php echo mma_e($menuName); ?></div></div>
                        <?php endif; ?>
                        <div class="mma-detail-item"><div class="mma-detail-label">Assigned Head</div><div class="mma-detail-value"><?php echo mma_e(mma_get_employee_detail($con, (int)$record['head_name'])); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Assigned By</div><div class="mma-detail-value"><?php echo mma_e(mma_get_employee_name($con, (int)$record['created_by'])); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Assigned On</div><div class="mma-detail-value"><?php echo mma_e($record['created_on']); ?></div></div>
                    </div>

                    <h2 class="mma-section-title mma-section-gap">Set Position Trail</h2>
                    <div class="mma-table-wrap">
                        <table class="mma-table">
                            <thead>
                                <tr>
                                    <th class="text-center">Sl. No.</th>
                                    <th>Updated By</th>
                                    <th>Updated On</th>
                                    <th>Message</th>
                                    <th>IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($history)): ?>
                                    <tr><td colspan="5" class="mma-empty-cell">No history entries recorded.</td></tr>
                                <?php else: $k = 1; foreach ($history as $h): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $k++; ?></td>
                                        <td><?php echo mma_e($h['updater_name']); ?></td>
                                        <td><?php echo mma_e($h['updated_on']); ?></td>
                                        <td><?php echo mma_e(!empty($h['msg']) ? $h['msg'] : '-'); ?></td>
                                        <td><?php echo mma_e(!empty($h['ip_address']) ? $h['ip_address'] : 'N/A'); ?></td>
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
<script src="../js/mma_common.js"></script>
<?php require_once('../../new_footer.php'); ?>
