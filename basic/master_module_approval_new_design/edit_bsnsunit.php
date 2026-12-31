<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
mma_require_admin();

$id = mma_int_param('id', 0, 'REQUEST');
if ($id <= 0) {
    mma_set_flash('error', 'Invalid business unit ID.');
    mma_redirect('bsnsunit_creation.php');
}

$record = mma_db_one($con, "SELECT id, unit_name, purpose, created_on, created_by, updated_on, updated_by FROM module_bsns_unit WHERE id = ? AND status = '1' LIMIT 1", 'i', array($id));
if (!$record) {
    mma_set_flash('error', 'Business unit record not found.');
    mma_redirect('bsnsunit_creation.php');
}

$errors = array();
$prps = $record['purpose'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unitupdate'])) {
    if (!mma_verify_csrf()) {
        $errors[] = 'Security token mismatch. Please refresh the page and try again.';
    } else {
        $prps = mma_param('prps', '', 'POST');
        $errP = mma_validate_text($prps, 'Purpose', true, 2, 255);
        if ($errP !== '') {
            $errors[] = $errP;
        }
        if (empty($errors)) {
            $userId = mma_current_user_id();
            $now = date('Y-m-d H:i:s');
            mysqli_begin_transaction($con);
            $upd = mma_db_exec(
                $con,
                "UPDATE module_bsns_unit SET purpose = ?, updated_by = ?, updated_on = ? WHERE id = ?",
                'sisi',
                array($prps, $userId, $now, $id)
            );
            $hist = mma_db_exec(
                $con,
                "INSERT INTO module_bsnsunit_records (bu_id, updated_by, updated_on, status) VALUES (?, ?, ?, '1')",
                'iis',
                array($id, $userId, $now)
            );
            if ($upd['ok'] && $hist['ok']) {
                mysqli_commit($con);
                mma_log_activity($con, 'Business Unit Creation', 'master_module_approval/view_bsnsunit.php?id=' . $id, 'Update');
                mma_set_flash('success', 'Business Unit updated successfully.');
                mma_redirect('bsnsunit_creation.php');
            } else {
                mysqli_rollback($con);
                $errors[] = 'Failed to update business unit. Please try again.';
            }
        }
    }
}

require_once('../new_header.php');
?>
<title>Edit Business Unit : Suryam Group</title>
<link rel="stylesheet" href="css/mma_modern.css">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="mma-wrap">
            <?php echo mma_render_module_nav('unit'); ?>

            <div class="mma-card">
                <div class="mma-card-header">
                    <div class="mma-card-title-group">
                        <h1>Update Business Unit</h1>
                        <p class="mma-card-subtitle">Modify business unit details (Unit Name is locked for integrity)</p>
                    </div>
                    <div class="mma-header-actions">
                        <a href="view_bsnsunit.php?id=<?php echo (int)$record['id']; ?>" class="mma-btn mma-btn-light"><?php echo mma_icon('view'); ?> View</a>
                        <a href="bsnsunit_creation.php" class="mma-btn mma-btn-light"><?php echo mma_icon('back'); ?> Back to List</a>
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
                    <form method="POST" action="edit_bsnsunit.php?id=<?php echo (int)$record['id']; ?>" id="editUnitForm" novalidate>
                        <?php echo mma_csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$record['id']; ?>">
                        <h2 class="mma-section-title">Business Unit Information</h2>
                        <div class="mma-form-grid">
                            <div class="mma-field">
                                <label for="uname">Unit Name</label>
                                <input type="text" id="uname" class="mma-input" value="<?php echo mma_e($record['unit_name']); ?>" readonly disabled>
                                <span class="mma-help">Unit name cannot be changed after creation.</span>
                            </div>
                            <div class="mma-field">
                                <label for="prps">Purpose <span class="mma-req">*</span></label>
                                <input type="text" name="prps" id="prps" class="mma-input" maxlength="255" value="<?php echo mma_e($prps); ?>" required autocomplete="off">
                                <span class="mma-field-error" id="prps_error"></span>
                            </div>
                        </div>
                        <div class="mma-form-footer">
                            <button type="submit" name="unitupdate" class="mma-btn mma-btn-success"><?php echo mma_icon('edit'); ?> Update Business Unit</button>
                            <a href="bsnsunit_creation.php" class="mma-btn mma-btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="js/mma_common.js"></script>
<script>
document.getElementById('editUnitForm').addEventListener('submit', function (e) {
    var p = document.getElementById('prps');
    MMA.setError(p, '');
    if (p.value.trim().length < 2) {
        MMA.setError(p, 'Purpose is required (minimum 2 characters).');
        p.focus();
        e.preventDefault();
    }
});
</script>
<?php require_once('../new_footer.php'); ?>
