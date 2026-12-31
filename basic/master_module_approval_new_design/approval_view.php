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
            COALESCE(fm.menu_nme, 'N/A') AS menu_name,
            COALESCE(fm.menu_link, 'N/A') AS menu_link,
            COALESCE(e.fullname, 'N/A') AS creator_name
     FROM module_approval_matrix m
     LEFT JOIN master_menu mm ON mm.id = m.main_menu_id
     LEFT JOIN master_menu pm ON pm.id = m.parent_menu_id
     LEFT JOIN master_menu fm ON fm.id = m.menu_id
     LEFT JOIN mstr_emp e ON e.id = m.created_by
     WHERE m.id = ? LIMIT 1",
    'i',
    array($id)
);
if (!$matrix) {
    mma_set_flash('error', 'Approval matrix record not found.');
    mma_redirect('approval_matrix.php');
}

$stages = mma_db_all(
    $con,
    "SELECT id, stage_no, stage, emp_type, empid, remarks, tat, min_amt, max_amt, is_fixed, is_parallel
     FROM module_approval_matrix_details
     WHERE parent_id = ? AND status = '1'
     ORDER BY min_amt ASC, stage_no ASC, id ASC",
    'i',
    array($id)
);
if ($stages === false) {
    $stages = array();
}

$history = mma_db_all(
    $con,
    "SELECT h.aprvl_remark, h.total_stage, h.aprvl_message, h.created_on, h.ip_address, COALESCE(e.fullname, 'N/A') AS user_name
     FROM module_approval_matrix_history_details h
     LEFT JOIN mstr_emp e ON e.id = h.created_by
     WHERE h.parent_id = ?
     ORDER BY h.id DESC",
    'i',
    array($id)
);
if ($history === false) {
    $history = array();
}

require_once('../new_header.php');
?>
<title>View Approval Matrix : Suryam Group</title>
<link rel="stylesheet" href="css/mma_modern.css">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="mma-wrap">
            <?php echo mma_render_module_nav('matrix'); ?>

            <div class="mma-card">
                <div class="mma-card-header">
                    <div class="mma-card-title-group">
                        <h1>Approval Matrix Details</h1>
                        <p class="mma-card-subtitle">Matrix #<?php echo (int)$matrix['id']; ?> &mdash; <?php echo mma_e($matrix['menu_name']); ?></p>
                    </div>
                    <div class="mma-header-actions">
                        <a href="approval_view_pdf.php?id=<?php echo (int)$matrix['id']; ?>" class="mma-btn mma-btn-pdf"><?php echo mma_icon('pdf'); ?> Download PDF</a>
                        <a href="approval_matrix_editform.php?id=<?php echo (int)$matrix['id']; ?>" class="mma-btn mma-btn-warning"><?php echo mma_icon('edit'); ?> Edit</a>
                        <a href="approval_matrix.php" class="mma-btn mma-btn-light"><?php echo mma_icon('back'); ?> Back to List</a>
                    </div>
                </div>

                <div class="mma-card-body">
                    <h2 class="mma-section-title">Primary Details</h2>
                    <div class="mma-detail-grid">
                        <div class="mma-detail-item"><div class="mma-detail-label">Module</div><div class="mma-detail-value"><?php echo mma_e($matrix['module_name']); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Sub-Module</div><div class="mma-detail-value"><?php echo mma_e($matrix['submodule_name']); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Form Menu</div><div class="mma-detail-value"><?php echo mma_e($matrix['menu_name']); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Menu Link</div><div class="mma-detail-value"><?php echo mma_e($matrix['menu_link']); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Auditor Required</div><div class="mma-detail-value"><?php echo mma_e(mma_yes_no_label($matrix['audit_req'])); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Audit Priority</div><div class="mma-detail-value"><?php echo mma_e(mma_priority_label($matrix['priority_req'])); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Stage After Final</div><div class="mma-detail-value"><?php echo mma_e(mma_yes_no_label($matrix['final_stage_req'])); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Financial Status</div><div class="mma-detail-value"><?php echo mma_e(mma_yes_no_label($matrix['financial_status'])); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Cash Range</div><div class="mma-detail-value"><?php echo mma_e(mma_yes_no_label($matrix['cash_range_req'])); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Created By</div><div class="mma-detail-value"><?php echo mma_e($matrix['creator_name']); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Created On</div><div class="mma-detail-value"><?php echo mma_e($matrix['created_on']); ?></div></div>
                        <div class="mma-detail-item"><div class="mma-detail-label">Active Stages</div><div class="mma-detail-value"><?php echo count($stages); ?></div></div>
                    </div>

                    <h2 class="mma-section-title mma-section-gap">Approval Stages</h2>
                    <div class="mma-table-wrap">
                        <table class="mma-table">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Stage No.</th>
                                    <th>Stage Name</th>
                                    <th>Position</th>
                                    <th>Approver(s)</th>
                                    <th>Min - Max Amount</th>
                                    <th>Mode</th>
                                    <th class="text-center">TAT</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($stages)): ?>
                                    <tr><td colspan="9" class="mma-empty-cell">No active approval stages configured.</td></tr>
                                <?php else: $n = 1; foreach ($stages as $s):
                                    $range = ((float)$s['min_amt'] > 0 || (float)$s['max_amt'] > 0)
                                        ? number_format((float)$s['min_amt'], 2) . ' - ' . number_format((float)$s['max_amt'], 2)
                                        : 'N/A';
                                ?>
                                    <tr>
                                        <td class="text-center"><?php echo $n++; ?></td>
                                        <td><?php echo mma_e(mma_stage_ordinal($s['stage_no'])); ?></td>
                                        <td><strong><?php echo mma_e($s['stage']); ?></strong></td>
                                        <td><span class="mma-badge mma-badge-info"><?php echo mma_e(mma_position_label($s['emp_type'])); ?></span></td>
                                        <td><?php echo mma_e(mma_get_stage_approvers_text($con, $s)); ?></td>
                                        <td><?php echo mma_e($range); ?></td>
                                        <td><?php echo mma_e(mma_parallel_label($s['is_parallel'])); ?></td>
                                        <td class="text-center"><?php echo mma_e($s['tat'] !== '' ? $s['tat'] : '-'); ?></td>
                                        <td><?php echo mma_e($s['remarks'] !== '' ? $s['remarks'] : '-'); ?></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <h2 class="mma-section-title mma-section-gap">Audit &amp; History Trail</h2>
                    <div class="mma-table-wrap">
                        <table class="mma-table">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Remark</th>
                                    <th class="text-center">Total Stages</th>
                                    <th>Message</th>
                                    <th>Updated By</th>
                                    <th>Date &amp; Time</th>
                                    <th>IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($history)): ?>
                                    <tr><td colspan="7" class="mma-empty-cell">No history entries recorded.</td></tr>
                                <?php else: $k = 1; foreach ($history as $h): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $k++; ?></td>
                                        <td><?php echo mma_e($h['aprvl_remark']); ?></td>
                                        <td class="text-center"><?php echo mma_e($h['total_stage']); ?></td>
                                        <td><?php echo mma_e($h['aprvl_message'] !== '' ? $h['aprvl_message'] : '-'); ?></td>
                                        <td><?php echo mma_e($h['user_name']); ?></td>
                                        <td><?php echo mma_e($h['created_on']); ?></td>
                                        <td><?php echo mma_e($h['ip_address'] !== '' ? $h['ip_address'] : 'N/A'); ?></td>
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
