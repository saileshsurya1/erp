<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
mma_require_admin();

$modules = mma_db_all($con, "SELECT id, menu_nme FROM master_menu WHERE parent_id = 0 AND active_status = '1' ORDER BY menu_nme ASC");
if (!$modules) {
    $modules = array();
}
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
<title>Set Approval Matrix : Suryam Group</title>
<link rel="stylesheet" href="css/mma_modern.css">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="mma-wrap">
            <?php echo mma_render_module_nav('matrix'); ?>

            <div class="mma-card">
                <div class="mma-card-header">
                    <div class="mma-card-title-group">
                        <h1>Set Approval Matrix</h1>
                        <p class="mma-card-subtitle">Define module workflow settings and sequential, parallel, joint, or sequence-parallel stages</p>
                    </div>
                    <div class="mma-header-actions">
                        <a href="approval_matrix.php" class="mma-btn mma-btn-light"><?php echo mma_icon('back'); ?> Back to List</a>
                    </div>
                </div>

                <div id="formAlerts"></div>

                <div class="mma-card-body">
                    <form id="matrixForm" novalidate>
                        <h2 class="mma-section-title">1. Module Selection</h2>
                        <div class="mma-form-grid">
                            <div class="mma-field">
                                <label for="module_id">Main Module <span class="mma-req">*</span></label>
                                <select id="module_id" class="mma-select select2" required>
                                    <option value="">-- Select Module --</option>
                                    <?php foreach ($modules as $m): ?>
                                        <option value="<?php echo (int)$m['id']; ?>"><?php echo mma_e($m['menu_nme']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="mma-field-error" id="module_id_error"></span>
                            </div>
                            <div class="mma-field" id="wrap_sub1" style="display:none;">
                                <label for="sub1">Sub-Module <span class="mma-req">*</span></label>
                                <select id="sub1" class="mma-select select2"><option value="">-- Select --</option></select>
                            </div>
                            <div class="mma-field" id="wrap_sub2" style="display:none;">
                                <label for="sub2">Sub-Sub Module</label>
                                <select id="sub2" class="mma-select select2"><option value="">-- Select --</option></select>
                            </div>
                            <div class="mma-field" id="wrap_sub3" style="display:none;">
                                <label for="sub3">Level 3 Menu</label>
                                <select id="sub3" class="mma-select select2"><option value="">-- Select --</option></select>
                            </div>
                            <div class="mma-field" id="wrap_sub4" style="display:none;">
                                <label for="sub4">Level 4 Menu</label>
                                <select id="sub4" class="mma-select select2"><option value="">-- Select --</option></select>
                            </div>
                        </div>

                        <h2 class="mma-section-title mma-section-gap">2. Workflow Settings</h2>
                        <div class="mma-form-grid">
                            <div class="mma-field">
                                <label>Auditor Required</label>
                                <div class="mma-radio-group">
                                    <label class="mma-radio-pill"><input type="radio" name="audit_req" value="1"> Yes</label>
                                    <label class="mma-radio-pill"><input type="radio" name="audit_req" value="0" checked> No</label>
                                </div>
                            </div>
                            <div class="mma-field">
                                <label for="priority_req">Audit Priority</label>
                                <select id="priority_req" class="mma-select select2">
                                    <option value="0">Not Required</option>
                                    <option value="1">High</option>
                                    <option value="2">Medium</option>
                                    <option value="3">Low</option>
                                </select>
                            </div>
                            <div class="mma-field">
                                <label>One Stage After Final (Cash Related)</label>
                                <div class="mma-radio-group">
                                    <label class="mma-radio-pill"><input type="radio" name="final_stage_req" value="1"> Yes</label>
                                    <label class="mma-radio-pill"><input type="radio" name="final_stage_req" value="0" checked> No</label>
                                </div>
                            </div>
                            <div class="mma-field">
                                <label>Financial Status</label>
                                <div class="mma-radio-group">
                                    <label class="mma-radio-pill"><input type="radio" name="financial_status" value="0" checked> Non-Financial</label>
                                    <label class="mma-radio-pill"><input type="radio" name="financial_status" value="1"> Financial</label>
                                </div>
                            </div>
                            <div class="mma-field" id="cashRangeWrap" style="display:none;">
                                <label>Cash Range Required</label>
                                <div class="mma-radio-group">
                                    <label class="mma-radio-pill"><input type="radio" name="cash_range_req" value="1"> Yes</label>
                                    <label class="mma-radio-pill"><input type="radio" name="cash_range_req" value="0" checked> No</label>
                                </div>
                            </div>
                            <div class="mma-field">
                                <label for="aprvl_message">Approval Matrix Message / Note</label>
                                <input type="text" id="aprvl_message" class="mma-input" maxlength="255" placeholder="Optional note for history trail">
                            </div>
                        </div>

                        <h2 class="mma-section-title mma-section-gap">3. Stages Builder</h2>
                        <div id="rangesContainer"></div>
                        <div style="margin-top:8px;">
                            <button type="button" class="mma-btn mma-btn-blue" id="addRangeBtn" style="display:none;"><?php echo mma_icon('plus'); ?> Add Cash Range</button>
                            <button type="button" class="mma-btn mma-btn-blue" id="addFlatStageBtn"><?php echo mma_icon('plus'); ?> Add Stage</button>
                        </div>

                        <div class="mma-form-footer">
                            <button type="submit" class="mma-btn mma-btn-success" id="submitBtn"><?php echo mma_icon('plus'); ?> Save Approval Matrix</button>
                            <a href="approval_matrix_form.php" class="mma-btn mma-btn-secondary"><?php echo mma_icon('refresh'); ?> Reset</a>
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
    submitUrl: 'approval_submit.php',
    mode: 'add',
    aprid: 0,
    positions: <?php echo json_encode($posOptions); ?>,
    employees: <?php echo json_encode($empJsList); ?>,
    initial: null
};
</script>
<script src="js/mma_matrix_builder.js"></script>
<?php require_once('../new_footer.php'); ?>
