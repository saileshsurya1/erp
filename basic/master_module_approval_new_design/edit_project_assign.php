<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
mma_require_admin();

$id = mma_int_param('id', 0, 'REQUEST');
if ($id <= 0) {
    mma_set_flash('error', 'Invalid assignment ID.');
    mma_redirect('project_assignment.php');
}

$record = mma_db_one($con, "SELECT * FROM module_prj_assignment WHERE id = ? AND status = '1' LIMIT 1", 'i', array($id));
if (!$record) {
    mma_set_flash('error', 'Project assignment record not found.');
    mma_redirect('project_assignment.php');
}

$errors  = array();
$pname   = (int)$record['prj_id'];
$spname  = (int)$record['subprj_id'];
$uname   = (int)$record['bsnsunit_id'];
$zname   = (int)$record['zone_id'];
$segname = (int)$record['segment_id'];
$facname = (int)$record['factory_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['prjupdate'])) {
    if (!mma_verify_csrf()) {
        $errors[] = 'Security token mismatch. Please refresh the page and try again.';
    } else {
        $pname   = mma_int_param('pname', 0, 'POST');
        $spname  = mma_int_param('spname', 0, 'POST');
        $uname   = mma_int_param('uname', 0, 'POST');
        $zname   = mma_int_param('zname', 0, 'POST');
        $segname = mma_int_param('segname', 0, 'POST');
        $facname = mma_int_param('facname', 0, 'POST');

        if ($pname <= 0)   $errors[] = 'Please select a Project.';
        if ($spname <= 0)  $errors[] = 'Please select a Sub-Project.';
        if ($uname <= 0)   $errors[] = 'Please select a Business Unit.';
        if ($zname <= 0)   $errors[] = 'Please select a Zone.';
        if ($segname <= 0) $errors[] = 'Please select a Segment.';

        if (empty($errors)) {
            $dup = mma_db_one(
                $con,
                "SELECT id FROM module_prj_assignment WHERE prj_id = ? AND subprj_id = ? AND status = '1' AND id <> ? LIMIT 1",
                'iii',
                array($pname, $spname, $id)
            );
            if ($dup === false) {
                $errors[] = 'Unable to verify existing assignments.';
            } elseif ($dup !== null) {
                $errors[] = 'Another assignment already exists for this Project & Sub-Project.';
            }
        }

        if (empty($errors)) {
            $userId = mma_current_user_id();
            $now = date('Y-m-d H:i:s');
            $ip = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : '';
            mysqli_begin_transaction($con);
            $upd = mma_db_exec(
                $con,
                "UPDATE module_prj_assignment
                 SET prj_id = ?, subprj_id = ?, bsnsunit_id = ?, zone_id = ?, segment_id = ?, factory_id = ?, updated_by = ?, updated_on = ?
                 WHERE id = ?",
                'iiiiiiisi',
                array($pname, $spname, $uname, $zname, $segname, $facname, $userId, $now, $id)
            );
            $hist = mma_db_exec(
                $con,
                "INSERT INTO module_prj_assign_records (assign_id, updated_by, updated_on, status, ip_address)
                 VALUES (?, ?, ?, '1', ?)",
                'iiss',
                array($id, $userId, $now, $ip)
            );
            if ($upd['ok'] && $hist['ok']) {
                mysqli_commit($con);
                mma_log_activity($con, 'Project Assignment', 'master_module_approval/view_project_assign.php?id=' . $id, 'Update');
                mma_set_flash('success', 'Project assignment updated successfully.');
                mma_redirect('project_assignment.php');
            } else {
                mysqli_rollback($con);
                $errors[] = 'Failed to update assignment. Please try again.';
            }
        }
    }
}

$prjOpts  = mma_db_all($con, "SELECT id, pname FROM prj_project WHERE status = '1' ORDER BY pname ASC");
$subOpts  = ($pname > 0) ? mma_db_all($con, "SELECT id, spname FROM prj_subproject WHERE pid = ? AND status = '1' ORDER BY spname ASC", 'i', array($pname)) : array();
$unitOpts = mma_db_all($con, "SELECT id, unit_name FROM module_bsns_unit WHERE status = '1' ORDER BY unit_name ASC");
$zoneOpts = mma_db_all($con, "SELECT id, zone_name FROM module_zone WHERE status = '1' ORDER BY zone_name ASC");
$segOpts  = mma_db_all($con, "SELECT id, segment_name FROM module_segment WHERE status = '1' ORDER BY segment_name ASC");
$facOpts  = mma_db_all($con, "SELECT id, factory_name FROM crmwtp_factory WHERE status = '1' ORDER BY factory_name ASC");

require_once('../new_header.php');
?>
<title>Edit Project Assignment : Suryam Group</title>
<link rel="stylesheet" href="css/mma_modern.css?v=2">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="mma-wrap">
            <?php echo mma_render_module_nav('project'); ?>

            <div class="mma-card">
                <div class="mma-card-header">
                    <div class="mma-card-title-group">
                        <h1>Update Project Assignment</h1>
                        <p class="mma-card-subtitle">Modify mapping for assignment #<?php echo (int)$record['id']; ?></p>
                    </div>
                    <div class="mma-header-actions">
                        <a href="view_project_assign.php?id=<?php echo (int)$record['id']; ?>" class="mma-btn mma-btn-light"><?php echo mma_icon('view'); ?> View</a>
                        <a href="project_assignment.php" class="mma-btn mma-btn-light"><?php echo mma_icon('back'); ?> Back to List</a>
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
                    <form method="POST" action="edit_project_assign.php?id=<?php echo (int)$record['id']; ?>" id="editProjectForm" novalidate>
                        <?php echo mma_csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo (int)$record['id']; ?>">
                        <h2 class="mma-section-title">Assignment Details</h2>
                        <div class="mma-form-grid">
                            <div class="mma-field">
                                <label for="pname">Project <span class="mma-req">*</span></label>
                                <select name="pname" id="pname" class="mma-select select2" required>
                                    <option value="">-- Select Project --</option>
                                    <?php if ($prjOpts): foreach ($prjOpts as $o): ?>
                                        <option value="<?php echo (int)$o['id']; ?>"<?php echo ($pname === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['pname']); ?></option>
                                    <?php endforeach; endif; ?>
                                </select>
                                <span class="mma-field-error" id="pname_error"></span>
                            </div>
                            <div class="mma-field">
                                <label for="spname">Sub-Project <span class="mma-req">*</span></label>
                                <select name="spname" id="spname" class="mma-select select2" required>
                                    <option value="">-- Select Sub-Project --</option>
                                    <?php if ($subOpts): foreach ($subOpts as $o): ?>
                                        <option value="<?php echo (int)$o['id']; ?>"<?php echo ($spname === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['spname']); ?></option>
                                    <?php endforeach; endif; ?>
                                </select>
                                <span class="mma-field-error" id="spname_error"></span>
                            </div>
                            <div class="mma-field">
                                <label for="uname">Business Unit <span class="mma-req">*</span></label>
                                <select name="uname" id="uname" class="mma-select select2" required>
                                    <option value="">-- Select Business Unit --</option>
                                    <?php if ($unitOpts): foreach ($unitOpts as $o): ?>
                                        <option value="<?php echo (int)$o['id']; ?>"<?php echo ($uname === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['unit_name']); ?></option>
                                    <?php endforeach; endif; ?>
                                </select>
                                <span class="mma-field-error" id="uname_error"></span>
                            </div>
                            <div class="mma-field">
                                <label for="zname">Zone <span class="mma-req">*</span></label>
                                <select name="zname" id="zname" class="mma-select select2" required>
                                    <option value="">-- Select Zone --</option>
                                    <?php if ($zoneOpts): foreach ($zoneOpts as $o): ?>
                                        <option value="<?php echo (int)$o['id']; ?>"<?php echo ($zname === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['zone_name']); ?></option>
                                    <?php endforeach; endif; ?>
                                </select>
                                <span class="mma-field-error" id="zname_error"></span>
                            </div>
                            <div class="mma-field">
                                <label for="segname">Segment <span class="mma-req">*</span></label>
                                <select name="segname" id="segname" class="mma-select select2" required>
                                    <option value="">-- Select Segment --</option>
                                    <?php if ($segOpts): foreach ($segOpts as $o): ?>
                                        <option value="<?php echo (int)$o['id']; ?>"<?php echo ($segname === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['segment_name']); ?></option>
                                    <?php endforeach; endif; ?>
                                </select>
                                <span class="mma-field-error" id="segname_error"></span>
                            </div>
                            <div class="mma-field">
                                <label for="facname">Factory (Optional)</label>
                                <select name="facname" id="facname" class="mma-select select2">
                                    <option value="0">-- Select Factory --</option>
                                    <?php if ($facOpts): foreach ($facOpts as $o): ?>
                                        <option value="<?php echo (int)$o['id']; ?>"<?php echo ($facname === (int)$o['id']) ? ' selected' : ''; ?>><?php echo mma_e($o['factory_name']); ?></option>
                                    <?php endforeach; endif; ?>
                                </select>
                                <span class="mma-field-error" id="facname_error"></span>
                            </div>
                        </div>

                        <div class="mma-form-footer">
                            <button type="submit" name="prjupdate" class="mma-btn mma-btn-success"><?php echo mma_icon('edit'); ?> Update Assignment</button>
                            <a href="project_assignment.php" class="mma-btn mma-btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="js/mma_common.js?v=2"></script>
<script>
(function () {
    var csrf = <?php echo json_encode(mma_csrf_token()); ?>;
    var pnameEl = document.getElementById('pname');
    var spnameEl = document.getElementById('spname');
    function refreshSelect2(el) {
        if (window.jQuery && window.jQuery.fn && typeof window.jQuery.fn.select2 === 'function') {
            window.jQuery(el).trigger('change.select2');
        }
    }
    function loadSubprojects() {
        var pid = pnameEl.value;
        spnameEl.innerHTML = '<option value="">-- Loading... --</option>';
        refreshSelect2(spnameEl);
        if (!pid) {
            spnameEl.innerHTML = '<option value="">-- Select Sub-Project --</option>';
            refreshSelect2(spnameEl);
            return;
        }
        MMA.postForm('ajax.php', { parameter: 'subprojects', pid: pid }, csrf)
            .then(function (r) { return r.json(); })
            .then(function (res) {
                var html = '<option value="">-- Select Sub-Project --</option>';
                if (res.ok && Array.isArray(res.options)) {
                    res.options.forEach(function (o) {
                        html += '<option value="' + MMA.esc(o.id) + '">' + MMA.esc(o.spname) + '</option>';
                    });
                }
                spnameEl.innerHTML = html;
                refreshSelect2(spnameEl);
            })
            .catch(function () {
                spnameEl.innerHTML = '<option value="">-- Failed to load sub-projects --</option>';
                refreshSelect2(spnameEl);
            });
    }
    if (window.jQuery) {
        window.jQuery(pnameEl).on('change', loadSubprojects);
    } else {
        pnameEl.addEventListener('change', loadSubprojects);
    }

    document.getElementById('editProjectForm').addEventListener('submit', function (e) {
        var checks = [
            ['pname', 'Please select a Project.'],
            ['spname', 'Please select a Sub-Project.'],
            ['uname', 'Please select a Business Unit.'],
            ['zname', 'Please select a Zone.'],
            ['segname', 'Please select a Segment.']
        ];
        var ok = true;
        var first = null;
        checks.forEach(function (pair) {
            var el = document.getElementById(pair[0]);
            MMA.setError(el, '');
            if (!el.value || el.value === '0') {
                MMA.setError(el, pair[1]);
                if (!first) first = el;
                ok = false;
            }
        });
        if (!ok) {
            if (first) first.focus();
            e.preventDefault();
        }
    });
})();
</script>
<?php require_once('../new_footer.php'); ?>
