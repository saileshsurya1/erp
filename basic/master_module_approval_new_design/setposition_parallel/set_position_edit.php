<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once(__DIR__ . '/../includes/mma_common.php');
mma_require_admin();

$id = mma_int_param('id', 0, 'REQUEST');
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
$errors = array();
$selectedHead = (int)$record['head_name'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unitupdt'])) {
    if (!mma_verify_csrf()) {
        $errors[] = 'Security token mismatch. Please refresh the page and try again.';
    } else {
        $buhname = mma_int_param('buhname', -1, 'POST');
        if ($buhname < 0) {
            $errors[] = 'Please select an employee for this position.';
        } else {
            $selectedHead = $buhname;
            $userId = mma_current_user_id();
            $now = date('Y-m-d H:i:s');
            $ip = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : '';
            $posId = (int)$record['position'];
            $subPrjId = (int)$record['sub_prj'];

            mysqli_begin_transaction($con);
            try {
                if ($abbr === 'PM') {
                    $mp = mma_db_one(
                        $con,
                        "SELECT a.id, b.id AS order_id
                         FROM prj_manpower a
                         INNER JOIN prj_order b ON a.prj_id = b.id
                         INNER JOIN prj_order_details c ON b.unique_id = c.unique_id
                         WHERE b.project_name = ? AND c.sp_name = ? LIMIT 1",
                        'ii',
                        array($posId, $subPrjId)
                    );
                    if ($mp) {
                        mma_db_exec($con, "UPDATE prj_manpower SET project_manager = ?, position_sts = '1' WHERE id = ?", 'ii', array($buhname, (int)$mp['id']));
                        mma_db_exec($con, "INSERT INTO prj_manpwr_hist (p_id, created_on, created_by, project_manager, msg, ip_address) VALUES (?, ?, ?, ?, 'Update From Approval Matrix Set Position', ?)", 'isiis', array((int)$mp['order_id'], $now, $userId, $buhname, $ip));
                    } else {
                        $ord = mma_db_one($con, "SELECT b.id FROM prj_order b INNER JOIN prj_order_details c ON b.unique_id = c.unique_id WHERE b.project_name = ? AND c.sp_name = ? LIMIT 1", 'ii', array($posId, $subPrjId));
                        if ($ord) {
                            mma_db_exec($con, "INSERT INTO prj_manpower (prj_id, project_manager, created_on, status, position_sts) VALUES (?, ?, ?, '1', '1')", 'iis', array((int)$ord['id'], $buhname, $now));
                            mma_db_exec($con, "INSERT INTO prj_manpwr_hist (p_id, created_on, created_by, project_manager, msg, ip_address) VALUES (?, ?, ?, ?, 'Added From Approval Matrix Set Position', ?)", 'isiis', array((int)$ord['id'], $now, $userId, $buhname, $ip));
                        }
                    }
                } elseif ($abbr === 'VH') {
                    mma_db_exec($con, "UPDATE hr_department SET vertical_head = ? WHERE id = ?", 'ii', array($buhname, $posId));
                    mma_db_exec($con, "UPDATE hr_employee_service_register SET vertical_head = ? WHERE department_id = ?", 'ii', array($buhname, $posId));
                    mma_db_exec($con, "UPDATE hr_assignment_promotion_archive_new SET vertical_hd = ? WHERE department = ?", 'ii', array($buhname, $posId));
                } elseif ($abbr === 'DH') {
                    mma_db_exec($con, "UPDATE hr_employee_service_register SET dept_head = ? WHERE department_id = ?", 'ii', array($buhname, $posId));
                    mma_db_exec($con, "UPDATE hr_assignment_promotion_archive_new SET dept_head = ? WHERE department = ?", 'ii', array($buhname, $posId));
                }

                $upd = mma_db_exec($con, "UPDATE module_set_position SET head_name = ?, updated_by = ?, updated_on = ? WHERE id = ?", 'iisi', array($buhname, $userId, $now, $id));
                $hist = mma_db_exec($con, "INSERT INTO module_set_position_records (set_posn_id, updated_by, msg, updated_on, status, ip_address) VALUES (?, ?, 'Updated From Approval Matrix Set Position', ?, '1', ?)", 'iiss', array($id, $userId, $now, $ip));
                if (!$upd['ok'] || !$hist['ok']) {
                    throw new Exception('Failed to update position record.');
                }

                mysqli_commit($con);
                mma_log_activity($con, 'Set Position', 'master_module_approval/setposition_parallel/set_position_view.php?id=' . $id, $abbr . ' Position Updated');
                mma_set_flash('success', $tabMeta['label'] . ' updated successfully.');
                mma_redirect('set_position.php?cust_type=' . urlencode($custType));
            } catch (Exception $ex) {
                mysqli_rollback($con);
                mma_log_error('set_position_edit', $ex->getMessage());
                $errors[] = 'Failed to update position. Please try again.';
            }
        }
    }
}

$employees = mma_get_employees_catalog($con);
require_once('../../new_header.php');
?>
<title>Edit Set Position : Suryam Group</title>
<link rel="stylesheet" href="../css/mma_modern.css">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="mma-wrap">
            <?php echo mma_render_module_nav('position', '../'); ?>

            <div class="mma-card">
                <div class="mma-card-header">
                    <div class="mma-card-title-group">
                        <h1>Update Position &mdash; <?php echo mma_e($tabMeta['label']); ?></h1>
                        <p class="mma-card-subtitle">Editing assignment #<?php echo (int)$record['id']; ?> (<?php echo mma_e($entityName); ?>)</p>
                    </div>
                    <div class="mma-header-actions">
                        <a href="set_position_view.php?id=<?php echo (int)$record['id']; ?>" class="mma-btn mma-btn-light"><?php echo mma_icon('view'); ?> View</a>
                        <a href="set_position.php?cust_type=<?php echo mma_e($custType); ?>" class="mma-btn mma-btn-light"><?php echo mma_icon('back'); ?> Back to List</a>
                    </div>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="mma-alert mma-alert-error" role="alert">
                        <span class="mma-alert-badge">Error</span>
                        <div class="mma-alert-text">
                            <ul class="mma-error-list">
                                <?php foreach ($errors as $err): ?><li><?php echo mma_e($err); ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                        <button type="button" class="mma-alert-close" aria-label="Close">&times;</button>
                    </div>
                <?php endif; ?>

                <div class="mma-card-body">
                    <form method="POST" action="set_position_edit.php?id=<?php echo (int)$record['id']; ?>" id="editPosForm" novalidate>
                        <?php echo mma_csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$record['id']; ?>">
                        <h2 class="mma-section-title">Position Assignment</h2>
                        <div class="mma-form-grid">
                            <div class="mma-field">
                                <label>Abbreviation</label>
                                <input type="text" class="mma-input" value="<?php echo mma_e($abbr); ?>" readonly disabled>
                            </div>
                            <div class="mma-field">
                                <label><?php echo mma_e($tabMeta['entity_label']); ?></label>
                                <input type="text" class="mma-input" value="<?php echo mma_e($entityName); ?>" readonly disabled>
                            </div>
                            <?php if ($subPrjName !== ''): ?>
                                <div class="mma-field">
                                    <label>Sub-Project</label>
                                    <input type="text" class="mma-input" value="<?php echo mma_e($subPrjName); ?>" readonly disabled>
                                </div>
                            <?php endif; ?>
                            <?php if ($menuName !== ''): ?>
                                <div class="mma-field">
                                    <label>Form Menu</label>
                                    <input type="text" class="mma-input" value="<?php echo mma_e($menuName); ?>" readonly disabled>
                                </div>
                            <?php endif; ?>
                            <div class="mma-field">
                                <label for="buhname">Assigned Head / Employee <span class="mma-req">*</span></label>
                                <select name="buhname" id="buhname" class="mma-select select2" required>
                                    <option value="0"<?php echo ($selectedHead === 0) ? ' selected' : ''; ?>>Other</option>
                                    <?php foreach ($employees as $emp): ?>
                                        <option value="<?php echo (int)$emp['id']; ?>"<?php echo ($selectedHead === (int)$emp['id']) ? ' selected' : ''; ?>><?php echo mma_e(mma_format_employee_option($emp)); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="mma-field-error" id="buhname_error"></span>
                            </div>
                        </div>

                        <div class="mma-form-footer">
                            <button type="submit" name="unitupdt" class="mma-btn mma-btn-success"><?php echo mma_icon('edit'); ?> Update Position</button>
                            <a href="set_position.php?cust_type=<?php echo mma_e($custType); ?>" class="mma-btn mma-btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<script src="../js/mma_common.js"></script>
<?php require_once('../../new_footer.php'); ?>
