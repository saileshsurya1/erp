<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
mma_require_admin();

$errors = array();
$uname = '';
$prps  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['segsbmt'])) {
    if (!mma_verify_csrf()) {
        $errors[] = 'Security token mismatch. Please refresh the page and try again.';
    } else {
        $uname = mma_param('uname', '', 'POST');
        $prps  = mma_param('prps', '', 'POST');

        $errU = mma_validate_text($uname, 'Segment Name', true, 2, 100);
        if ($errU !== '') {
            $errors[] = $errU;
        } elseif (!preg_match('/^[A-Za-z0-9\s\-\.\(\)\/&]+$/', $uname)) {
            $errors[] = 'Segment Name contains invalid characters.';
        }

        $errP = mma_validate_text($prps, 'Purpose', true, 2, 255);
        if ($errP !== '') {
            $errors[] = $errP;
        }

        if (empty($errors)) {
            $dup = mma_db_one($con, "SELECT id FROM module_segment WHERE LOWER(TRIM(segment_name)) = LOWER(TRIM(?)) LIMIT 1", 's', array($uname));
            if ($dup === false) {
                $errors[] = 'Unable to verify existing segments. Please try again.';
            } elseif ($dup !== null) {
                $errors[] = 'A segment with this name already exists.';
            }
        }

        if (empty($errors)) {
            $userId = mma_current_user_id();
            $now = date('Y-m-d H:i:s');
            mysqli_begin_transaction($con);
            $ins = mma_db_exec(
                $con,
                "INSERT INTO module_segment (segment_name, purpose, created_on, created_by, updated_by, status) VALUES (?, ?, ?, ?, '', '1')",
                'sssi',
                array($uname, $prps, $now, $userId)
            );
            $histOk = false;
            if ($ins['ok'] && $ins['insert_id'] > 0) {
                $hist = mma_db_exec(
                    $con,
                    "INSERT INTO module_segment_records (segment_id, updated_by, updated_on, status) VALUES (?, ?, ?, '1')",
                    'iis',
                    array($ins['insert_id'], $userId, $now)
                );
                $histOk = $hist['ok'];
            }
            if ($ins['ok'] && $histOk) {
                mysqli_commit($con);
                mma_log_activity($con, 'Segment Creation', 'master_module_approval/view_segment.php?id=' . $ins['insert_id'], 'Added');
                mma_set_flash('success', 'Segment "' . $uname . '" created successfully.');
                mma_redirect('segment_creation.php');
            } else {
                mysqli_rollback($con);
                $errors[] = 'Failed to save segment. Please try again.';
            }
        }
    }
}

require_once('../new_header.php');
?>
<title>Add Segment : Suryam Group</title>
<link rel="stylesheet" href="css/mma_modern.css">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="mma-wrap">
            <?php echo mma_render_module_nav('segment'); ?>

            <div class="mma-card">
                <div class="mma-card-header">
                    <div class="mma-card-title-group">
                        <h1>Add Segment</h1>
                        <p class="mma-card-subtitle">Create a new segment for approval workflow mapping</p>
                    </div>
                    <div class="mma-header-actions">
                        <a href="segment_creation.php" class="mma-btn mma-btn-light"><?php echo mma_icon('back'); ?> Back to List</a>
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
                    <form method="POST" action="add_segment.php" id="addSegmentForm" novalidate>
                        <?php echo mma_csrf_field(); ?>
                        <h2 class="mma-section-title">Segment Information</h2>
                        <div class="mma-form-grid">
                            <div class="mma-field">
                                <label for="uname">Segment Name <span class="mma-req">*</span></label>
                                <input type="text" name="uname" id="uname" class="mma-input" maxlength="100" value="<?php echo mma_e($uname); ?>" placeholder="Enter segment name" required autocomplete="off">
                                <span class="mma-field-error" id="uname_error"></span>
                            </div>
                            <div class="mma-field">
                                <label for="prps">Purpose <span class="mma-req">*</span></label>
                                <input type="text" name="prps" id="prps" class="mma-input" maxlength="255" value="<?php echo mma_e($prps); ?>" placeholder="Enter purpose" required autocomplete="off">
                                <span class="mma-field-error" id="prps_error"></span>
                            </div>
                        </div>
                        <div class="mma-form-footer">
                            <button type="submit" name="segsbmt" class="mma-btn mma-btn-success"><?php echo mma_icon('plus'); ?> Create Segment</button>
                            <a href="add_segment.php" class="mma-btn mma-btn-secondary"><?php echo mma_icon('refresh'); ?> Reset</a>
                            <a href="segment_creation.php" class="mma-btn mma-btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="js/mma_common.js"></script>
<script>
document.getElementById('addSegmentForm').addEventListener('submit', function (e) {
    var u = document.getElementById('uname');
    var p = document.getElementById('prps');
    var ok = true;
    MMA.setError(u, '');
    MMA.setError(p, '');
    if (u.value.trim().length < 2) {
        MMA.setError(u, 'Segment Name is required (minimum 2 characters).');
        u.focus();
        ok = false;
    } else if (!/^[A-Za-z0-9\s\-\.\(\)\/&]+$/.test(u.value.trim())) {
        MMA.setError(u, 'Segment Name contains invalid characters.');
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
