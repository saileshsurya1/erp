<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

/*
 * Load existing Material action-status helper.
 */
$materialHelperPath = __DIR__ . '/../manage_material/material_dlts.php';

if (is_file($materialHelperPath)) {
    require_once $materialHelperPath;
} elseif (is_file(__DIR__ . '/material_dlts.php')) {
    require_once __DIR__ . '/material_dlts.php';
} else {
    error_log('Work Master: material_dlts.php not found.');
    http_response_code(500);
    exit('ERROR: Could not load material_dlts.php.');
}

if (!function_exists('getStatusForActionValue')) {
    http_response_code(500);
    exit('ERROR: getStatusForActionValue() not found.');
}

header('Content-Type: text/plain; charset=utf-8');

ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/work_master_approval_debug.log');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function wmRespond($value)
{
    echo (string)$value;
    exit;
}


/**
 * Resolve every employee configured in a Joint Parallel matrix detail.
 * Dynamic abbreviations (BH, DH, etc.) may resolve to comma-separated IDs
 * or arrays; normalize both forms into individual unique employee IDs.
 */
function wmResolveJpEmployeeIds($con, $detailId, $projectId, $departmentId, $createdBy, $orgId, $menuId)
{
    $stmt = $con->prepare("SELECT abbr_type, emp_id FROM module_approval_matrix_jp_details WHERE parent_id = ? ORDER BY id ASC");
    $stmt->bind_param('i', $detailId);
    $stmt->execute();
    $result = $stmt->get_result();
    $ids = [];

    while ($row = $result->fetch_assoc()) {
        $abbr = strtoupper(trim((string)$row['abbr_type']));
        $configuredId = (int)$row['emp_id'];

        if ($abbr === 'IN') {
            if ($configuredId > 0) {
                $ids[] = $configuredId;
            }
            continue;
        }

        $resolved = getEmpIdAprv(
            $con,
            $abbr,
            $projectId,
            0,
            $departmentId,
            $createdBy,
            $orgId,
            $menuId
        );

        if (is_array($resolved)) {
            $values = $resolved;
        } else {
            $values = preg_split('/[,;]+/', (string)$resolved);
        }

        foreach ($values as $value) {
            if (is_array($value)) {
                foreach ($value as $nested) {
                    $id = (int)trim((string)$nested);
                    if ($id > 0) $ids[] = $id;
                }
            } else {
                $id = (int)trim((string)$value);
                if ($id > 0) $ids[] = $id;
            }
        }
    }

    $stmt->close();
    return array_values(array_unique($ids));
}

/** Find the next configured JP detail for the current workflow stage. */
function wmGetCurrentJpDetail($con, $menuId, $currentStage)
{
    $stmt = $con->prepare("SELECT id FROM module_approval_matrix WHERE menu_id = ? LIMIT 1");
    $stmt->bind_param('i', $menuId);
    $stmt->execute();
    $matrix = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$matrix) return null;

    $matrixId = (int)$matrix['id'];
    $stmt = $con->prepare("SELECT id, stage_no, emp_type, is_parallel FROM module_approval_matrix_details WHERE parent_id = ? AND stage_no > ? ORDER BY stage_no ASC, id ASC LIMIT 1");
    $stmt->bind_param('ii', $matrixId, $currentStage);
    $stmt->execute();
    $detail = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$detail) return null;
    if (strtoupper((string)$detail['emp_type']) !== 'JP' || (int)$detail['is_parallel'] !== 2) return null;
    return $detail;
}



if (!function_exists('wmGetSpGroupId')) {
    function wmGetSpGroupId($con, $menuId, $stageNo, $historyGroupId = 0) {
        if ((int)$historyGroupId > 0) {
            return (int)$historyGroupId;
        }

        $parentId = 0;
        $stmt = $con->prepare("SELECT id FROM module_approval_matrix WHERE menu_id = ? LIMIT 1");
        $stmt->bind_param('i', $menuId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$row) return 0;
        $parentId = (int)$row['id'];

        $stmt = $con->prepare("
            SELECT id, emp_type, is_parallel
            FROM module_approval_matrix_details
            WHERE parent_id = ? AND stage_no > ?
            ORDER BY stage_no ASC
            LIMIT 1
        ");
        $stmt->bind_param('ii', $parentId, $stageNo);
        $stmt->execute();
        $detail = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$detail) {
            $stmt = $con->prepare("
                SELECT id, emp_type, is_parallel
                FROM module_approval_matrix_details
                WHERE parent_id = ? AND stage_no = 0
                ORDER BY id ASC
                LIMIT 1
            ");
            $stmt->bind_param('i', $parentId);
            $stmt->execute();
            $detail = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        }

        if (!$detail || $detail['emp_type'] !== 'SP' || (int)$detail['is_parallel'] !== 3) {
            return 0;
        }

        $detailId = (int)$detail['id'];
        $stmt = $con->prepare("
            SELECT MIN(group_id) AS group_id
            FROM module_approval_matrix_sp_details
            WHERE parent_id = ?
        ");
        $stmt->bind_param('i', $detailId);
        $stmt->execute();
        $group = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return (int)($group['group_id'] ?? 0);
    }
}

$sessionid = (int)($_SESSION['ERP_SESS_ID'] ?? 0);

if (
    $sessionid <= 0 ||
    ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
) {
    wmRespond('2');
}

$action = trim((string)($_POST['action'] ?? ''));
$mainId = (int)($_POST['main_id'] ?? 0);
$postedMenuId = (int)($_POST['menuid'] ?? 0);

$allowedActions = [
    'Approve',
    'Reject',
    'Hold',
    'Release',
    'Recheck'
];

if (
    $mainId <= 0 ||
    !in_array($action, $allowedActions, true)
) {
    wmRespond('2');
}

$menuUrl = 'master/work_master/work_master_aprvl_list.php';

try {

    /*
     * 1. MENU VALIDATION
     */

    $menuId = (int)getMenuById($con, $menuUrl);

    if (
        $menuId <= 0 ||
        $postedMenuId !== $menuId
    ) {
        error_log('WM: Menu validation failed.');
        wmRespond('2');
    }

    /*
     * 2. GET WORK MASTER RECORD
     */

    $stmt = $con->prepare("
        SELECT
            id,
            project_id,
            org_id,
            stage,
            status,
            created_by
        FROM prj_work_master
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->bind_param('i', $mainId);
    $stmt->execute();

    $record = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    if (!$record) {
        error_log('WM: Record not found. ID=' . $mainId);
        wmRespond('2');
    }

    $projectId = (int)$record['project_id'];
    $orgId = (int)$record['org_id'];
    $currentStage = (int)$record['stage'];
    $currentStatus = (int)$record['status'];
    $createdBy = (int)$record['created_by'];

    $departmentId = (int)getdeptid($con, $createdBy);

    /*
     * 3. GET LAST GROUP ID
     */

    $historyGroupId = 0;

    $groupStmt = $con->prepare("
        SELECT group_id
        FROM project_work_master_history
        WHERE work_master_id = ?
        ORDER BY id DESC
        LIMIT 1
    ");

    $groupStmt->bind_param('i', $mainId);
    $groupStmt->execute();
    $groupRow = $groupStmt->get_result()->fetch_assoc();
    $groupStmt->close();

    if ($groupRow) {
        $historyGroupId = (int)($groupRow['group_id'] ?? 0);
    }

    $groupId = wmGetSpGroupId(
        $con,
        $menuId,
        $currentStage,
        $historyGroupId
    );

    // Preserve the existing default for non-SP approval configurations.
    if ($groupId <= 0) {
        $groupId = 1;
    }

    /*
     * 4. STATUS VALIDATION
     *
     * 0 = Initial/Pending
     * 2 = Pending
     * 4 = Hold
     */

    if (!in_array($currentStatus, [0, 2, 4], true)) {
        error_log(
            'WM: Invalid status=' . $currentStatus .
            ', ID=' . $mainId
        );

        wmRespond('2');
    }

    /*
     * 5. APPROVAL LAYOUT VALIDATION
     */

    $approvalCode = 'during';

    $layoutStmt = $con->prepare("
        SELECT name
        FROM approval_layout
        WHERE apprv_code = ?
          AND name = ?
        LIMIT 1
    ");

    $layoutStmt->bind_param(
        'ss',
        $approvalCode,
        $action
    );

    $layoutStmt->execute();

    $layoutAction = $layoutStmt->get_result()->fetch_assoc();

    $layoutStmt->close();

    if (!$layoutAction) {
        error_log(
            'WM: Action not configured. Action=' . $action
        );

        wmRespond('2');
    }

    /*
     * 6. REMARK VALIDATION
     */

    $remark = trim((string)($_POST[$action] ?? ''));

    if ($remark === '') {
        error_log('WM: Empty remark.');
        wmRespond('2');
    }

    /*
     * 7. HELD RECORD VALIDATION
     */

    if ($currentStatus === 4) {

        if ($action !== 'Release') {
            wmRespond('2');
        }

        $historyStmt = $con->prepare("
            SELECT action_by
            FROM project_work_master_history
            WHERE work_master_id = ?
            ORDER BY id DESC
            LIMIT 1
        ");

        $historyStmt->bind_param('i', $mainId);
        $historyStmt->execute();

        $lastHistory = $historyStmt->get_result()->fetch_assoc();

        $historyStmt->close();

        if (
            !$lastHistory ||
            (int)$lastHistory['action_by'] !== $sessionid
        ) {
            error_log('WM: Release permission denied.');
            wmRespond('2');
        }

    } else {

        /*
         * 8. APPROVER VALIDATION
         */

        $approverResult = checkbutton(
            $con,
            $menuId,
            $currentStage,
            $currentStatus,
            $projectId,
            0,
            $departmentId,
            '',
            'project_work_master_history',
            'work_master_id',
            $mainId,
            'action_by',
            'status',
            $createdBy,
            'stage',
            $orgId,
            'group_id',
            $groupId
        );

        if (is_array($approverResult)) {
            $approverIds = $approverResult;
        } else {
            $approverIds = explode(
                ',',
                (string)$approverResult
            );
        }

        $approverIds = array_values(array_filter(
            array_map('intval', $approverIds),
            static function ($id) {
                return $id > 0;
            }
        ));

        if (!in_array($sessionid, $approverIds, true)) {
            error_log(
                'WM: Unauthorized approver. User=' .
                $sessionid . ', ID=' . $mainId
            );

            wmRespond('2');
        }
    }

    /*
     * 9. INITIALIZE NEW STATUS AND HISTORY
     */

    $newStatus = $currentStatus;
    $newStage = $currentStage;

    $historyStatus = $currentStatus;
    $historyStage = $currentStage;
    $historyRemark = $remark;

    /*
     * 10. APPROVE ACTION
     */

    if ($action === 'Approve') {

        $jpDetail = null;

        /*
         * IMPORTANT:
         * Existing shared getapprovaldetails() remains unchanged.
         */

        $approvalDetails = getapprovaldetails(
            $con,
            $menuId,
            $currentStage,
            '',
            $mainId,
            $currentStatus,
            'project_work_master_history',
            'work_master_id',
            'action_by',
            'status',
            $projectId,
            0,
            $departmentId,
            $createdBy,
            $orgId,
            'stage',
            'group_id',
            $groupId
        );

        error_log(
            'WM APPROVAL DETAILS: ' .
            print_r($approvalDetails, true)
        );

        if (
            !is_array($approvalDetails) ||
            count($approvalDetails) < 6
        ) {
            error_log('WM: Invalid approval details.');
            wmRespond('2');
        }

        $newStatus = (int)$approvalDetails[0];
        $newStage = (int)$approvalDetails[1];

        $historyStatus = (int)$approvalDetails[2];
        $historyRemark = (string)$approvalDetails[3];
        $historyStage = (int)$approvalDetails[4];

        if ($approvalDetails[5] !== null) {
            $groupId = (int)$approvalDetails[5];
        }

        /*
         * WORK MASTER JOINT PARALLEL OVERRIDE.
         * The shared getstageno() function can count a dynamic abbreviation
         * such as BH/DH as one comma-separated value. Resolve and count each
         * employee locally for Work Master without changing the shared file.
         */
        $jpDetail = wmGetCurrentJpDetail($con, $menuId, $currentStage);
        if ($jpDetail) {
            $jpDetailId = (int)$jpDetail['id'];
            $jpStageNo = (int)$jpDetail['stage_no'];
            $jpEmployeeIds = wmResolveJpEmployeeIds(
                $con, $jpDetailId, $projectId, $departmentId,
                $createdBy, $orgId, $menuId
            );

            if (!$jpEmployeeIds) {
                throw new Exception('No employees resolved for Joint Parallel matrix detail ID ' . $jpDetailId);
            }
            if (!in_array($sessionid, $jpEmployeeIds, true)) {
                throw new Exception('Logged-in employee is not part of the current Joint Parallel approver list.');
            }

            $approvedBefore = [];
            $historyCheck = $con->prepare("SELECT DISTINCT action_by FROM project_work_master_history WHERE work_master_id = ? AND stage = ? AND status IN ('92','1','2')");
            $historyCheck->bind_param('ii', $mainId, $currentStage);
            $historyCheck->execute();
            $historyResult = $historyCheck->get_result();
            while ($historyRow = $historyResult->fetch_assoc()) {
                $approvedId = (int)$historyRow['action_by'];
                if ($approvedId > 0 && in_array($approvedId, $jpEmployeeIds, true)) {
                    $approvedBefore[] = $approvedId;
                }
            }
            $historyCheck->close();
            $approvedBefore = array_values(array_unique($approvedBefore));

            // The current approval will be inserted after this calculation.
            $approvedAfterThisAction = count($approvedBefore);
            if (!in_array($sessionid, $approvedBefore, true)) {
                $approvedAfterThisAction++;
            }

            error_log('WM JP COUNT: detail=' . $jpDetailId . ', stage=' . $currentStage . ', employees=' . implode(',', $jpEmployeeIds) . ', approved_before=' . implode(',', $approvedBefore) . ', after_this=' . $approvedAfterThisAction . ', total=' . count($jpEmployeeIds));

            if ($approvedAfterThisAction >= count($jpEmployeeIds)) {
                // All approvers in this JP stage have approved. Move to the
                // configured JP matrix stage (e.g. stage 1) so the next
                // approval level becomes eligible.
                $newStatus = 2;
                $newStage = $jpStageNo;
                $historyStatus = 93;
                $historyStage = $jpStageNo;
                $historyRemark = (string)$approvalDetails[3];
            } else {
                // At least one JP approver is still outstanding.
                $newStatus = 2;
                $newStage = $currentStage;
                $historyStatus = 92;
                $historyStage = $currentStage;
                $historyRemark = (string)$approvalDetails[3];
            }
        }

        /*
         * WORK MASTER SP SEQUENCE-PARALLEL HANDLING
         *
         * Incomplete parallel group:
         * history status 91.
         *
         * Next stage/group:
         * history status 93.
         *
         * Final approval:
         * history status 1.
         *
         * Do not change shared approval functions.
         */

        if (!$jpDetail && $historyStatus === 91) {

            // Current SP group is not completed.
            $newStatus = 2;

            // Keep current approval stage.
            $newStage = $currentStage;

        } elseif (!$jpDetail && $historyStatus === 93) {

            // Approval moves forward.
            $newStatus = 2;

        } elseif (!$jpDetail && $historyStatus === 1) {

            // Approval completed. Preserve the final stage returned by
            // the existing getapprovaldetails() function.
            $newStatus = 1;

        } elseif (!$jpDetail && (
            $historyStatus === 92 ||
            $historyStatus === 99
        )) {

            // Handle other incomplete parallel approval results.
            $newStatus = 2;
            $newStage = $currentStage;
        }

        /*
         * Never save an empty/zero stage for an incomplete approval
         * when a valid current stage already exists.
         */
        if (
            $newStatus !== 1 &&
            $newStage <= 0 &&
            $currentStage > 0
        ) {
            $newStage = $currentStage;
        }

    } else {

        /*
         * 11. NON-APPROVE ACTIONS
         */

        $actionStatus = getStatusForActionValue(
            $con,
            $action,
            $currentStage
        );

        if (
            $actionStatus === false ||
            $actionStatus === null ||
            !is_numeric($actionStatus)
        ) {
            wmRespond('2');
        }

        $actionStatus = (int)$actionStatus;

        if (!in_array($actionStatus, [2, 3, 4, 6], true)) {
            wmRespond('2');
        }

        $newStatus = $actionStatus;
        $historyStatus = $actionStatus;

        if (
            $action === 'Hold' ||
            $action === 'Recheck'
        ) {
            $newStage = 0;
            $historyStage = 0;
        } else {
            $newStage = $currentStage;
            $historyStage = $currentStage;
        }
    }

    /*
     * 12. FINAL VALIDATION
     */

    if ($action === 'Approve') {

        if ($newStatus === 0) {
            error_log(
                'WM: Preventing zero status after approval. ID=' .
                $mainId
            );

            $newStatus = 2;
        }

        if (
            $historyStatus !== 1 &&
            $newStage === 0 &&
            $currentStage > 0
        ) {
            $newStage = $currentStage;
        }
    }

    error_log(
        'WM FINAL VALUES: ' .
        'ID=' . $mainId .
        ', ACTION=' . $action .
        ', STATUS=' . $newStatus .
        ', STAGE=' . $newStage .
        ', HISTORY STATUS=' . $historyStatus .
        ', HISTORY STAGE=' . $historyStage .
        ', GROUP=' . $groupId
    );

    /*
     * 13. SAVE MAIN RECORD AND HISTORY
     */

    $con->begin_transaction();

    try {

        /*
         * Lock and verify the original record.
         */

        $lockStmt = $con->prepare("
            SELECT status, stage
            FROM prj_work_master
            WHERE id = ?
            FOR UPDATE
        ");

        $lockStmt->bind_param('i', $mainId);
        $lockStmt->execute();

        $lockedRecord = $lockStmt->get_result()->fetch_assoc();

        $lockStmt->close();

        if (
            !$lockedRecord ||
            (int)$lockedRecord['status'] !== $currentStatus ||
            (int)$lockedRecord['stage'] !== $currentStage
        ) {
            throw new Exception(
                'Record was changed by another user. Refresh and try again.'
            );
        }

        /*
         * Update main Work Master record.
         */

        $updateStmt = $con->prepare("
            UPDATE prj_work_master
            SET
                status = ?,
                stage = ?
            WHERE id = ?
        ");

        $updateStmt->bind_param(
            'iii',
            $newStatus,
            $newStage,
            $mainId
        );

        $updateStmt->execute();
        $updateStmt->close();

        /*
         * Insert approval history.
         */

        $historyStmt = $con->prepare("
            INSERT INTO project_work_master_history
            (
                work_master_id,
                action,
                stage,
                status,
                remark,
                action_by,
                action_on,
                group_id
            )
            VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)
        ");

        $historyStmt->bind_param(
            'isiisii',
            $mainId,
            $action,
            $historyStage,
            $historyStatus,
            $historyRemark,
            $sessionid,
            $groupId
        );

        $historyStmt->execute();
        $historyStmt->close();

        /*
         * Commit both changes.
         */

        $con->commit();

        error_log(
            'WM APPROVAL SUCCESS: ID=' .
            $mainId .
            ', STATUS=' . $newStatus .
            ', STAGE=' . $newStage .
            ', GROUP=' . $groupId
        );

        wmRespond('1');

    } catch (Throwable $e) {

        $con->rollback();

        error_log(
            'WM TRANSACTION ERROR: ' .
            $e->getMessage() .
            ' | LINE=' . $e->getLine()
        );

        wmRespond('2');
    }

} catch (Throwable $e) {

    error_log(
        'WM AJAX ERROR: ' .
        $e->getMessage() .
        ' | LINE=' . $e->getLine()
    );

    http_response_code(500);

    echo 'ERROR: ' . $e->getMessage();

    exit;
}
