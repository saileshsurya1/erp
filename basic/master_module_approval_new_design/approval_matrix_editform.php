<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
mma_require_admin();

$id = mma_int_param('id', 0, 'GET');
if ($id <= 0) {
    mma_set_flash('error', 'Invalid approval matrix ID.');
    mma_redirect('approval_matrix.php');
}

$matrix = mma_db_one(
    $con,
    "SELECT m.*,
            COALESCE(mm.menu_nme, 'N/A') AS module_name,
            COALESCE(pm.menu_nme, 'N/A') AS submodule_name,
            COALESCE(fm.menu_nme, 'N/A') AS menu_name
     FROM module_approval_matrix m
     LEFT JOIN master_menu mm ON mm.id = m.main_menu_id
     LEFT JOIN master_menu pm ON pm.id = m.parent_menu_id
     LEFT JOIN master_menu fm ON fm.id = m.menu_id
     WHERE m.id = ? LIMIT 1",
    'i',
    array($id)
);
if (!$matrix) {
    mma_set_flash('error', 'Approval matrix record not found.');
    mma_redirect('approval_matrix.php');
}

// Reconstruct ranges + stages + approvers for the builder JS
$details = mma_db_all(
    $con,
    "SELECT id, stage_no, stage, emp_type, empid, remarks, tat, min_amt, max_amt, is_fixed, is_parallel
     FROM module_approval_matrix_details
     WHERE parent_id = ? AND status = '1'
     ORDER BY min_amt ASC, max_amt ASC, stage_no ASC, id ASC",
    'i',
    array($id)
);
if (!$details) {
    $details = array();
}

$groupedRanges = array();
$isRangeMode = ((string)$matrix['financial_status'] === '1' && (string)$matrix['cash_range_req'] === '1');

foreach ($details as $d) {
    $detailId = (int)$d['id'];
    $isParallel = (int)$d['is_parallel'];
    $key = $isRangeMode ? ($d['min_amt'] . '|' . $d['max_amt']) : 'flat';
    if (!isset($groupedRanges[$key])) {
        $groupedRanges[$key] = array(
            'min_amt' => $isRangeMode ? (string)$d['min_amt'] : '0',
            'max_amt' => $isRangeMode ? (string)$d['max_amt'] : '0',
            'stages'  => array(),
        );
    }

    $stageObj = array(
        'stage_no'    => (int)$d['stage_no'],
        'stage_name'  => (string)$d['stage'],
        'is_parallel' => $isParallel,
        'abbr'        => ($isParallel === 0 || $isParallel === 1) ? (string)$d['emp_type'] : '',
        'employees'   => array(),
        'jp_abbr'     => array(),
        'sp_groups'   => array(),
        'tat'         => (string)$d['tat'],
        'remarks'     => (string)$d['remarks'],
    );

    if ($isParallel === 0 || $isParallel === 1) {
        $eRows = mma_db_all($con, "SELECT emp_id FROM module_approval_employee_details WHERE parent_id = ? AND status = '1'", 'i', array($detailId));
        if ($eRows) {
            foreach ($eRows as $er) {
                $stageObj['employees'][] = (int)$er['emp_id'];
            }
        } elseif ((int)$d['empid'] > 0) {
            $stageObj['employees'][] = (int)$d['empid'];
        }
    } elseif ($isParallel === 2 || $isParallel === 4) {
        $jRows = mma_db_all($con, "SELECT abbr_type, emp_id FROM module_approval_matrix_jp_details WHERE parent_id = ? AND status = '1'", 'i', array($detailId));
        if ($jRows) {
            foreach ($jRows as $jr) {
                if ($jr['abbr_type'] !== '' && $jr['abbr_type'] !== 'IN') {
                    $stageObj['jp_abbr'][] = (string)$jr['abbr_type'];
                }
                if ((int)$jr['emp_id'] > 0) {
                    $stageObj['employees'][] = (int)$jr['emp_id'];
                }
            }
        }
    } elseif ($isParallel === 3) {
        $sRows = mma_db_all($con, "SELECT group_id, abbr_type, emp_id FROM module_approval_matrix_sp_details WHERE parent_id = ? AND status = '1' ORDER BY group_id ASC, id ASC", 'i', array($detailId));
        $gMap = array();
        if ($sRows) {
            foreach ($sRows as $sr) {
                $gid = (int)$sr['group_id'];
                if (!isset($gMap[$gid])) {
                    $gMap[$gid] = array(
                        'type'      => ((int)$sr['emp_id'] > 0) ? '2' : '1',
                        'abbr'      => array(),
                        'employees' => array(),
                    );
                }
                if ($sr['abbr_type'] !== '' && $sr['abbr_type'] !== 'IN') {
                    $gMap[$gid]['abbr'][] = (string)$sr['abbr_type'];
                }
                if ((int)$sr['emp_id'] > 0) {
                    $gMap[$gid]['type'] = '2';
                    $gMap[$gid]['employees'][] = (int)$sr['emp_id'];
                }
            }
        }
        $stageObj['sp_groups'] = array_values($gMap);
    }

    $groupedRanges[$key]['stages'][] = $stageObj;
}

$initialData = array(
    'audit_req'        => (string)$matrix['audit_req'],
    'priority_req'     => (string)$matrix['priority_req'],
    'final_stage_req'  => (string)$matrix['final_stage_req'],
    'financial_status' => (string)$matrix['financial_status'],
    'cash_range_req'   => (string)$matrix['cash_range_req'],
    'ranges'           => array_values($groupedRanges),
);

$empCatalog = mma_get_employees_catalog($con);
$empJsList = array();
foreach ($empCatalog as $row) {
    $empJsList[] = array(
        'id'    => (int)$row['id'],
        'label' => mma_format_employee_option($row),
    );
}
$posOptions = array();
foreach (array('BH', 'ZH', 'DH', 'VH', 'PM', 'PI', 'IN', 'RA', 'SM', 'FM', 'LM', 'OM') as $code) {
    $posOptions[] = array('code' => $code, 'label' => mma_position_label($code));
}

require_once('../new_header.php');
?>
<title>Edit Approval Matrix : Suryam Group</title>
<link rel="stylesheet" href="css/mma_modern.css">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="mma-wrap">
            <?php echo mma_render_module_nav('matrix'); ?>

            <div class="mma-card">
                <div class="mma-card-header">
                    <div class="mma-card-title-group">
                        <h1>Update Approval Matrix</h1>
                        <p class="mma-card-subtitle">Editing Matrix #<?php echo (int)$matrix['id']; ?> &mdash; <?php echo mma_e($matrix['menu_name']); ?></p>
                    </div>
                    <div class="mma-header-actions">
                        <a href="approval_view.php?id=<?php echo (int)$matrix['id']; ?>" class="mma-btn mma-btn-light"><?php echo mma_icon('view'); ?> View</a>
                        <a href="approval_matrix.php" class="mma-btn mma-btn-light"><?php echo mma_icon('back'); ?> Back to List</a>
                    </div>
                </div>

                <div id="formAlerts"></div>

                <div class="mma-card-body">
                    <form id="matrixForm" novalidate>
                        <h2 class="mma-section-title">1. Module Information (Locked)</h2>
                        <div class="mma-detail-grid" style="margin-bottom:14px;">
                            <div class="mma-detail-item"><div class="mma-detail-label">Module</div><div class="mma-detail-value"><?php echo mma_e($matrix['module_name']); ?></div></div>
                            <div class="mma-detail-item"><div class="mma-detail-label">Sub-Module</div><div class="mma-detail-value"><?php echo mma_e($matrix['submodule_name']); ?></div></div>
                            <div class="mma-detail-item"><div class="mma-detail-label">Form Menu</div><div class="mma-detail-value"><?php echo mma_e($matrix['menu_name']); ?></div></div>
                        </div>

                        <h2 class="mma-section-title">2. Workflow Settings</h2>
                        <div class="mma-form-grid">
                            <div class="mma-field">
                                <label>Auditor Required</label>
                                <div class="mma-radio-group">
                                    <label class="mma-radio-pill"><input type="radio" name="audit_req" value="1"<?php echo ((string)$matrix['audit_req'] === '1') ? ' checked' : ''; ?>> Yes</label>
                                    <label class="mma-radio-pill"><input type="radio" name="audit_req" value="0"<?php echo ((string)$matrix['audit_req'] !== '1') ? ' checked' : ''; ?>> No</label>
                                </div>
                            </div>
                            <div class="mma-field">
                                <label for="priority_req">Audit Priority</label>
                                <select id="priority_req" class="mma-select select2">
                                    <option value="0"<?php echo ((string)$matrix['priority_req'] === '0') ? ' selected' : ''; ?>>Not Required</option>
                                    <option value="1"<?php echo ((string)$matrix['priority_req'] === '1') ? ' selected' : ''; ?>>High</option>
                                    <option value="2"<?php echo ((string)$matrix['priority_req'] === '2') ? ' selected' : ''; ?>>Medium</option>
                                    <option value="3"<?php echo ((string)$matrix['priority_req'] === '3') ? ' selected' : ''; ?>>Low</option>
                                </select>
                            </div>
                            <div class="mma-field">
                                <label>One Stage After Final (Cash Related)</label>
                                <div class="mma-radio-group">
                                    <label class="mma-radio-pill"><input type="radio" name="final_stage_req" value="1"<?php echo ((string)$matrix['final_stage_req'] === '1') ? ' checked' : ''; ?>> Yes</label>
                                    <label class="mma-radio-pill"><input type="radio" name="final_stage_req" value="0"<?php echo ((string)$matrix['final_stage_req'] !== '1') ? ' checked' : ''; ?>> No</label>
                                </div>
                            </div>
                            <div class="mma-field">
                                <label>Financial Status</label>
                                <div class="mma-radio-group">
                                    <label class="mma-radio-pill"><input type="radio" name="financial_status" value="0"<?php echo ((string)$matrix['financial_status'] !== '1') ? ' checked' : ''; ?>> Non-Financial</label>
                                    <label class="mma-radio-pill"><input type="radio" name="financial_status" value="1"<?php echo ((string)$matrix['financial_status'] === '1') ? ' checked' : ''; ?>> Financial</label>
                                </div>
                            </div>
                            <div class="mma-field" id="cashRangeWrap" style="<?php echo ((string)$matrix['financial_status'] === '1') ? '' : 'display:none;'; ?>">
                                <label>Cash Range Required</label>
                                <div class="mma-radio-group">
                                    <label class="mma-radio-pill"><input type="radio" name="cash_range_req" value="1"<?php echo ((string)$matrix['cash_range_req'] === '1') ? ' checked' : ''; ?>> Yes</label>
                                    <label class="mma-radio-pill"><input type="radio" name="cash_range_req" value="0"<?php echo ((string)$matrix['cash_range_req'] !== '1') ? ' checked' : ''; ?>> No</label>
                                </div>
                            </div>
                            <div class="mma-field">
                                <label for="aprvl_message">Update Message / Reason</label>
                                <input type="text" id="aprvl_message" class="mma-input" maxlength="255" placeholder="Optional reason for audit trail">
                            </div>
                        </div>

                        <h2 class="mma-section-title mma-section-gap">3. Stages Builder</h2>
                        <div id="rangesContainer"></div>
                        <div style="margin-top:8px;">
                            <button type="button" class="mma-btn mma-btn-blue" id="addRangeBtn" style="display:none;"><?php echo mma_icon('plus'); ?> Add Cash Range</button>
                            <button type="button" class="mma-btn mma-btn-blue" id="addFlatStageBtn"><?php echo mma_icon('plus'); ?> Add Stage</button>
                        </div>

                        <div class="mma-form-footer">
                            <button type="submit" class="mma-btn mma-btn-success" id="submitBtn"><?php echo mma_icon('edit'); ?> Update Approval Matrix</button>
                            <a href="approval_matrix.php" class="mma-btn mma-btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="js/mma_common.js"></script>
<script>
window.MMA_MATRIX_BOOT = {
    csrf: <?php echo json_encode(mma_csrf_token()); ?>,
    submitUrl: 'approvaledit_submit.php',
    mode: 'edit',
    aprid: <?php echo (int)$matrix['id']; ?>,
    positions: <?php echo json_encode($posOptions); ?>,
    employees: <?php echo json_encode($empJsList); ?>,
    initial: <?php echo json_encode($initialData); ?>
};
</script>
<script src="js/mma_matrix_builder.js"></script>
<?php require_once('../new_footer.php'); ?>
