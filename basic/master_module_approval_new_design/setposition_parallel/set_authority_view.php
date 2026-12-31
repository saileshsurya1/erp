<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once(__DIR__ . '/../includes/mma_common.php');
mma_require_admin();

$deptId = mma_int_param('auth_dept', 0, 'GET');
if ($deptId <= 0) {
    mma_set_flash('error', 'Invalid department ID.');
    mma_redirect('set_position.php?cust_type=reprt_auth');
}

$deptName = (string)mma_db_scalar($con, "SELECT dept_name FROM hr_department WHERE id = ? LIMIT 1", 'i', array($deptId), '');
if ($deptName === '') {
    mma_set_flash('error', 'Department not found.');
    mma_redirect('set_position.php?cust_type=reprt_auth');
}

$rows = mma_db_all(
    $con,
    "SELECT ra.emp_id, ra.auth_emp_id, ra.created_on,
            COALESCE(e.fullname, 'N/A') AS emp_name,
            COALESCE(a.fullname, 'N/A') AS auth_name
     FROM module_set_reporting_auth ra
     LEFT JOIN mstr_emp e ON e.id = ra.emp_id
     LEFT JOIN mstr_emp a ON a.id = ra.auth_emp_id
     WHERE ra.abbreviation = 'RA' AND ra.auth_dept = ? AND ra.status = '1' AND ra.auth_emp_id > 0
     ORDER BY e.fullname ASC",
    'i',
    array($deptId)
);
if ($rows === false) {
    $rows = array();
}

require_once('../../new_header.php');
?>
<title>View Reporting Authority : Suryam Group</title>
<link rel="stylesheet" href="../css/mma_modern.css">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="mma-wrap">
            <?php echo mma_render_module_nav('position', '../'); ?>

            <div class="mma-card">
                <div class="mma-card-header">
                    <div class="mma-card-title-group">
                        <h1>Reporting Authority Details</h1>
                        <p class="mma-card-subtitle">Department: <?php echo mma_e($deptName); ?> (<?php echo count($rows); ?> mapped)</p>
                    </div>
                    <div class="mma-header-actions">
                        <a href="set_authority_edit.php?auth_dept=<?php echo (int)$deptId; ?>" class="mma-btn mma-btn-warning"><?php echo mma_icon('edit'); ?> Edit</a>
                        <a href="set_position.php?cust_type=reprt_auth" class="mma-btn mma-btn-light"><?php echo mma_icon('back'); ?> Back to List</a>
                    </div>
                </div>

                <div class="mma-card-body">
                    <h2 class="mma-section-title">Employee &rarr; Reporting Authority Mapping</h2>
                    <div class="mma-table-wrap">
                        <table class="mma-table">
                            <thead>
                                <tr>
                                    <th class="text-center">Sl. No.</th>
                                    <th>Employee Name</th>
                                    <th>Reporting Authority</th>
                                    <th>Assigned On</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($rows)): ?>
                                    <tr><td colspan="4" class="mma-empty-cell">No reporting authorities mapped for this department.</td></tr>
                                <?php else: $i = 1; foreach ($rows as $r): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i++; ?></td>
                                        <td><strong><?php echo mma_e($r['emp_name']); ?></strong></td>
                                        <td><?php echo mma_e($r['auth_name']); ?></td>
                                        <td><?php echo mma_e($r['created_on']); ?></td>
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
