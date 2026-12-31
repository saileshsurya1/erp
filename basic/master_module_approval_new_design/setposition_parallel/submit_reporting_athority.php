<?php
/**
 * Secure Transactional Reporting Authority Submit Handler
 */
require_once('../../auth.php');
require_once('../../config.php');
require_once(__DIR__ . '/../includes/mma_common.php');
mma_require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['rasbmt'])) {
    mma_set_flash('error', 'Invalid request.');
    mma_redirect('set_position.php?cust_type=reprt_auth');
}
if (!mma_verify_csrf()) {
    mma_set_flash('error', 'Security token mismatch. Please try again.');
    mma_redirect('set_position.php?cust_type=reprt_auth');
}

$authDept = mma_int_param('auth_dept', 0, 'POST');
$empIds   = (isset($_POST['emp_id']) && is_array($_POST['emp_id'])) ? $_POST['emp_id'] : array();
$auths    = (isset($_POST['authority']) && is_array($_POST['authority'])) ? $_POST['authority'] : array();

if ($authDept <= 0 || empty($empIds)) {
    mma_set_flash('error', 'Please select a valid department and employees.');
    mma_redirect('set_position.php?cust_type=reprt_auth');
}

$userId = mma_current_user_id();
$now = date('Y-m-d H:i:s');

mysqli_begin_transaction($con);
try {
    $count = count($empIds);
    for ($i = 0; $i < $count; $i++) {
        $empId = (int)$empIds[$i];
        $authEmpId = isset($auths[$i]) ? (int)$auths[$i] : 0;
        if ($empId <= 0) continue;

        $dup = mma_db_one(
            $con,
            "SELECT id FROM module_set_reporting_auth WHERE abbreviation = 'RA' AND emp_id = ? AND auth_dept = ? LIMIT 1",
            'ii',
            array($empId, $authDept)
        );
        if ($dup) {
            mma_db_exec(
                $con,
                "UPDATE module_set_reporting_auth SET auth_emp_id = ?, updated_by = ?, updated_on = ? WHERE id = ?",
                'iisi',
                array($authEmpId, $userId, $now, (int)$dup['id'])
            );
        } else {
            mma_db_exec(
                $con,
                "INSERT INTO module_set_reporting_auth (type, abbreviation, emp_id, auth_emp_id, auth_dept, status, created_on, created_by)
                 VALUES ('reporting_authority', 'RA', ?, ?, ?, '1', ?, ?)",
                'iiisi',
                array($empId, $authEmpId, $authDept, $now, $userId)
            );
        }

        // Sync HR service register & promotion archive safely
        $empRow = mma_db_one($con, "SELECT id, mstr_ref_id FROM mstr_emp WHERE id = ? LIMIT 1", 'i', array($empId));
        if ($empRow) {
            if ((int)$empRow['mstr_ref_id'] === 0) {
                $sr = mma_db_one($con, "SELECT id FROM hr_employee_service_register WHERE emp_name = ? LIMIT 1", 'i', array((int)$empRow['id']));
            } else {
                $sr = mma_db_one($con, "SELECT id FROM hr_employee_service_register WHERE ref_id = ? LIMIT 1", 'i', array((int)$empRow['mstr_ref_id']));
            }
            if ($sr) {
                mma_db_exec($con, "UPDATE hr_employee_service_register SET reporting_person = ? WHERE id = ?", 'ii', array($authEmpId, (int)$sr['id']));
                $maxRow = mma_db_one(
                    $con,
                    "SELECT MAX(id) AS max_id FROM hr_assignment_promotion_archive_new WHERE status = '1' AND status_action <> '6' AND status_action <> '' AND row_id = ?",
                    'i',
                    array((int)$sr['id'])
                );
                if ($maxRow && (int)$maxRow['max_id'] > 0) {
                    mma_db_exec(
                        $con,
                        "UPDATE hr_assignment_promotion_archive_new SET reporting_auth = ? WHERE id = ?",
                        'ii',
                        array($authEmpId, (int)$maxRow['max_id'])
                    );
                }
            }
        }
    }

    mysqli_commit($con);
    mma_log_activity($con, 'Set Position', 'master_module_approval/setposition_parallel/set_authority_view.php?auth_dept=' . $authDept, 'Reporting Authority Updated');
    mma_set_flash('success', 'Reporting authority updated successfully.');
    mma_redirect('set_position.php?cust_type=reprt_auth');
} catch (Exception $ex) {
    mysqli_rollback($con);
    mma_log_error('submit_reporting_athority', $ex->getMessage());
    mma_set_flash('error', 'Failed to save reporting authority. Please try again.');
    mma_redirect('set_position.php?cust_type=reprt_auth');
}
