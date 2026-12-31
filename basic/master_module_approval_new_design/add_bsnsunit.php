<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
mma_require_admin();

$errors = array();
$uname = '';
$prps  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unitsbmt'])) {
    if (!mma_verify_csrf()) {
        $errors[] = 'Security token mismatch. Please refresh the page and try again.';
    } else {
        $uname = mma_param('uname', '', 'POST');
        $prps  = mma_param('prps', '', 'POST');

        $errU = mma_validate_text($uname, 'Business Unit Name', true, 2, 100);
        if ($errU !== '') {
            $errors[] = $errU;
        } elseif (!preg_match('/^[A-Za-z0-9\s\-\.\(\)\/&]+$/', $uname)) {
            $errors[] = 'Business Unit Name contains invalid characters.';
        }

        $errP = mma_validate_text($prps, 'Purpose', true, 2, 255);
        if ($errP !== '') {
            $errors[] = $errP;
        }

        if (empty($errors)) {
            $dup = mma_db_one($con, "SELECT id FROM module_bsns_unit WHERE LOWER(TRIM(unit_name)) = LOWER(TRIM(?)) LIMIT 1", 's', array($uname));
            if ($dup === false) {
                $errors[] = 'Unable to verify existing business units. Please try again.';
            } elseif ($dup !== null) {
                $errors[] = 'A business unit with this name already exists.';
            }
        }

        if (empty($errors)) {
            $userId = mma_current_user_id();
            $now = date('Y-m-d H:i:s');
            mysqli_begin_transaction($con);
            $ins = mma_db_exec(
                $con,
                "INSERT INTO module_bsns_unit (unit_name, purpose, created_on, created_by, updated_by, updated_on, status) VALUES (?, ?, ?, ?, 0, ?, '1')",
                'sssis',
                array($uname, $prps, $now, $userId, $now)
            );
            $histOk = false;
            if ($ins['ok'] && $ins['insert_id'] > 0) {
                $hist = mma_db_exec(
                    $con,
                    "INSERT INTO module_bsnsunit_records (bu_id, updated_by, updated_on, status) VALUES (?, ?, ?, '1')",
                    'iis',
                    array($ins['insert_id'], $userId, $now)
                );
                $histOk = $hist['ok'];
            }
            if ($ins['ok'] && $histOk) {
                mysqli_commit($con);
                mma_log_activity($con, 'Business Unit Creation', 'master_module_approval/view_bsnsunit.php?id=' . $ins['insert_id'], 'Added');
                mma_set_flash('success', 'Business Unit "' . $uname . '" created successfully.');
                mma_redirect('bsnsunit_creation.php');
            } else {
                mysqli_rollback($con);
                $errors[] = 'Failed to save business unit. Please try again.';
            }
        }
    }
}

require_once('../new_header.php');
?>
<title>Add Business Unit : Suryam Group</title>
<link rel="stylesheet" href="css/mma_modern.css">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="mma-wrap">
            <?php echo mma_render_module_nav('unit'); ?>

            <div class="mma-card">
                <div class="mma-card-header">
                    <div class="mma-card-title-group">
                        <h1>Create New Business Unit</h1>
                        <p class="mma-card-subtitle">Add a business unit for approval workflow mapping</p>
                    </div>
                    <div class="mma-header-actions">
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
                    <form method="POST" action="add_bsnsunit.php" id="addUnitForm" novalidate>
                        <?php echo mma_csrf_field(); ?>
                        <h2 class="mma-section-title">Business Unit Information</h2>
                        <div class="mma-form-grid">
                            <div class="mma-field">
                                <label for="uname">Unit Name <span class="mma-req">*</span></label>
                                <input type="text" name="uname" id="uname" class="mma-input" maxlength="100" value="<?php echo mma_e($uname); ?>" placeholder="Enter business unit name" required autocomplete="off">
                                <span class="mma-field-error" id="uname_error"></span>
                            </div>
                            <div class="mma-field">
                                <label for="prps">Purpose <span class="mma-req">*</span></label>
                                <input type="text" name="prps" id="prps" class="mma-input" maxlength="255" value="<?php echo mma_e($prps); ?>" placeholder="Enter purpose" required autocomplete="off">
                                <span class="mma-field-error" id="prps_error"></span>
                            </div>
                        </div>
                        <div class="mma-form-footer">
                            <button type="submit" name="unitsbmt" class="mma-btn mma-btn-success"><?php echo mma_icon('plus'); ?> Create Business Unit</button>
                            <a href="add_bsnsunit.php" class="mma-btn mma-btn-secondary"><?php echo mma_icon('refresh'); ?> Reset</a>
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
document.getElementById('addUnitForm').addEventListener('submit', function (e) {
    var u = document.getElementById('uname');
    var p = document.getElementById('prps');
    var ok = true;
    MMA.setError(u, '');
    MMA.setError(p, '');
    if (u.value.trim().length < 2) {
        MMA.setError(u, 'Business Unit Name is required (minimum 2 characters).');
        u.focus();
        ok = false;
    } else if (!/^[A-Za-z0-9\s\-\.\(\)\/&]+$/.test(u.value.trim())) {
        MMA.setError(u, 'Business Unit Name contains invalid characters.');
        u.focus();
        ok = false;
    }
    if (p.value.trim().length < 2) {
        MMA.setError(p, 'Purpose is required (minimum 2 characters).');
        if (ok) p.focus();
        ok = false;
    }
    if (!ok) e.preventDefault();
});
</script>
<?php require_once('../new_footer.php'); ?>
