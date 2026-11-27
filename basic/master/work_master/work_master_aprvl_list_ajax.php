<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function jsonResponse($tbl, $pgHtml = '', $success = true, $message = '')
{
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'success' => (bool)$success,
        'tbl' => $tbl,
        'pgHtml' => $pgHtml,
        'message' => (string)$message
    ], JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function esc($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/* Status badge colours matching the Virtual Material All List. */
function workMasterStatusBadge($status)
{
    $status = (string)$status;
    $labels = [
        '0' => 'Request Raised',
        '1' => 'Approved',
        '2' => 'Pending',
        '3' => 'Recheck',
        '4' => 'Hold',
        '6' => 'Rejected'
    ];
    $classes = [
        '0' => 'wm-status-pending',
        '1' => 'wm-status-approved',
        '2' => 'wm-status-pending',
        '3' => 'wm-status-recheck',
        '4' => 'wm-status-hold',
        '6' => 'wm-status-rejected'
    ];

    return '<span class="wm-status-badge ' .
        ($classes[$status] ?? '') . '">' .
        esc($labels[$status] ?? 'Unknown') . '</span>';
}

function bindDynamicParams($stmt, $types, &$params)
{
    if ($types === '' || empty($params)) {
        return;
    }

    $bindParams = [$types];

    foreach ($params as &$value) {
        $bindParams[] = &$value;
    }

    call_user_func_array(
        'mysqli_stmt_bind_param',
        array_merge([$stmt], $bindParams)
    );
}

/**
 * Resolve the initial/current SP group for a Work Master record.
 *
 * The shared getapprover() function selects the next matrix detail using
 * stage_no > the record stage, falling back to stage_no = 0. Its SP branch
 * then reads module_approval_matrix_sp_details by that detail ID and group_id.
 * When the history has no group_id yet, use the first configured group for
 * that same SP detail. Existing non-zero history group IDs are preserved.
 */
function wmResolveSpGroupId($con, $menuId, $stageNo, $historyGroupId)
{
    $historyGroupId = (int)$historyGroupId;
    if ($historyGroupId > 0) {
        return $historyGroupId;
    }

    $menuId = (int)$menuId;
    $stageNo = (int)$stageNo;
    if ($menuId <= 0) {
        return 0;
    }

    $matrixStmt = mysqli_prepare($con,
        "SELECT id FROM module_approval_matrix WHERE menu_id = ? LIMIT 1"
    );
    mysqli_stmt_bind_param($matrixStmt, 'i', $menuId);
    mysqli_stmt_execute($matrixStmt);
    $matrix = mysqli_stmt_get_result($matrixStmt)->fetch_assoc();
    mysqli_stmt_close($matrixStmt);

    if (!$matrix) {
        return 0;
    }

    $parentId = (int)$matrix['id'];
    $detailStmt = mysqli_prepare($con, "
        SELECT id, emp_type, is_parallel
        FROM module_approval_matrix_details
        WHERE parent_id = ? AND stage_no > ?
        ORDER BY stage_no ASC
        LIMIT 1
    ");
    mysqli_stmt_bind_param($detailStmt, 'ii', $parentId, $stageNo);
    mysqli_stmt_execute($detailStmt);
    $detail = mysqli_stmt_get_result($detailStmt)->fetch_assoc();
    mysqli_stmt_close($detailStmt);

    // Match getapprover(): if there is no later stage, use stage 0.
    if (!$detail) {
        $initialStmt = mysqli_prepare($con, "
            SELECT id, emp_type, is_parallel
            FROM module_approval_matrix_details
            WHERE parent_id = ? AND stage_no = 0
            ORDER BY id ASC
            LIMIT 1
        ");
        mysqli_stmt_bind_param($initialStmt, 'i', $parentId);
        mysqli_stmt_execute($initialStmt);
        $detail = mysqli_stmt_get_result($initialStmt)->fetch_assoc();
        mysqli_stmt_close($initialStmt);
    }

    if (
        !$detail ||
        strtoupper((string)$detail['emp_type']) !== 'SP' ||
        (int)$detail['is_parallel'] !== 3
    ) {
        return 0;
    }

    $detailId = (int)$detail['id'];
    $groupStmt = mysqli_prepare($con, "
        SELECT MIN(group_id) AS first_group_id
        FROM module_approval_matrix_sp_details
        WHERE parent_id = ?
    ");
    mysqli_stmt_bind_param($groupStmt, 'i', $detailId);
    mysqli_stmt_execute($groupStmt);
    $groupRow = mysqli_stmt_get_result($groupStmt)->fetch_assoc();
    mysqli_stmt_close($groupStmt);

    return (int)($groupRow['first_group_id'] ?? 0);
}

try {
    $action = trim($_POST['action'] ?? $_GET['action'] ?? '');

    /*
     * 1. LOAD PROJECT DROPDOWN
     */
    if ($action === 'load_projects') {
        header('Content-Type: text/html; charset=utf-8');

        $orgId = (int)($_POST['organisation'] ?? $_POST['org_id'] ?? 0);
        echo '<option value="">--Select Project--</option>';

        if ($orgId <= 0) {
            exit;
        }

        // Detect the organisation-link column used by this ERP database.
        // Different installations use ptype_org, org_id or organisation_id.
        $projectColumns = [];
        $columnResult = mysqli_query($con, "SHOW COLUMNS FROM prj_project");
        if ($columnResult) {
            while ($column = mysqli_fetch_assoc($columnResult)) {
                $projectColumns[] = $column['Field'];
            }
        }

        $orgColumn = null;
        foreach (['ptype_org', 'org_id', 'organisation_id', 'organisationid', 'orgid'] as $candidate) {
            if (in_array($candidate, $projectColumns, true)) {
                $orgColumn = $candidate;
                break;
            }
        }

        if ($orgColumn === null) {
            error_log('Work Master project dropdown: no organisation mapping column found in prj_project.');
            echo '<option value="">Project organisation mapping not configured</option>';
            exit;
        }

        // Column name comes only from the allow-listed schema candidates above.
        $sql = "SELECT id, pname FROM prj_project WHERE CAST(`{$orgColumn}` AS UNSIGNED) = ? ORDER BY pname ASC";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, 'i', $orgId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $found = false;
        while ($project = mysqli_fetch_assoc($result)) {
            $found = true;
            echo '<option value="' . (int)$project['id'] . '">' . esc($project['pname']) . '</option>';
        }

        if (!$found) {
            echo '<option value="">--No projects found for this organisation--</option>';
        }

        mysqli_stmt_close($stmt);
        exit;
    }

    /*
     * 2. VALIDATE AJAX ACTION
     */
    if (!in_array($action, ['mtrl_all', 'work_master'], true)) {
        error_log('Work Master AJAX invalid action: ' . $action);

        jsonResponse(
            '<tr><td colspan="10">Invalid AJAX action: ' .
            esc($action) . '</td></tr>',
            '',
            false,
            'Invalid AJAX action.'
        );
    }

    /*
     * 3. SESSION ID
     */
    $sessionid = (int)($_SESSION['ERP_SESS_ID'] ?? 0);

    if ($sessionid <= 0) {
        error_log('Work Master AJAX: ERP_SESS_ID is missing.');

        jsonResponse(
            '<tr><td colspan="10">Session expired. Please log in again.</td></tr>',
            '',
            false,
            'Session expired. Please log in again.'
        );
    }

    // DYNAMIC MENU ID
    
    
$menuid = (int)($_POST['menuid'] ?? $_GET['menuid'] ?? 0);

if ($menuid <= 0) {
    error_log('Work Master AJAX: Valid menuid was not received.');

    jsonResponse(
        '<tr><td colspan="10" style="text-align:center;">' .
        'Approval menu ID is missing. Please check the main page.' .
        '</td></tr>',
        '',
        false,
        'Approval menu ID is missing. Please check the main page.'
    );
}

    /*
     * 5. DO NOT PRE-FILTER EMPLOYEES USING module_approval_employee_details.
     *
     * Work Master supports group/parallel approval. A logged-in approver can
     * be resolved dynamically by getapprover() using the current stage,
     * project, organisation and latest history group_id. The old direct
     * employee-matrix query returned "No Records" before getapprover() ran
     * whenever the employee was not directly mapped in that table.
     */

    /*
     * 6. READ FILTERS
     */
    $limit = max(
        1,
        min(100, (int)($_POST['limit'] ?? 10))
    );

    $page = max(1, (int)($_POST['page'] ?? 1));

    $orgId = (int)(
        $_POST['organisation'] ??
        $_POST['org_id'] ??
        0
    );

    $projectId = (int)(
        $_POST['project'] ??
        $_POST['project_id'] ??
        0
    );

    $tab = trim($_POST['tab_listdata'] ?? '');
    if ($tab === '') {
        $tab = 'all';
    }

    $search = trim($_POST['searchall'] ?? '');
    $uid = trim($_POST['uid'] ?? '');
    $createby = trim($_POST['createby'] ?? '');
    $filterStatus = trim($_POST['sts'] ?? '');
    $fromDate = trim($_POST['from_dt'] ?? '');
    $toDate = trim($_POST['to_dt'] ?? '');

    $where = [];
    $params = [];
    $types = '';

    if ($orgId > 0) {
        $where[] = 'w.org_id = ?';
        $params[] = $orgId;
        $types .= 'i';
    }

    if ($projectId > 0) {
        $where[] = 'w.project_id = ?';
        $params[] = $projectId;
        $types .= 'i';
    }

    if ($uid !== '') {
        $where[] = 'w.unique_id LIKE ?';
        $params[] = '%' . $uid . '%';
        $types .= 's';
    }

    if ($createby !== '') {
        $where[] = 'CAST(w.created_by AS CHAR) = ?';
        $params[] = $createby;
        $types .= 's';
    }

    if ($filterStatus !== '') {
        $where[] = 'CAST(w.status AS CHAR) = ?';
        $params[] = $filterStatus;
        $types .= 's';
    }

    if ($fromDate !== '') {
        $where[] = 'DATE(w.created_on) >= ?';
        $params[] = $fromDate;
        $types .= 's';
    }

    if ($toDate !== '') {
        $where[] = 'DATE(w.created_on) <= ?';
        $params[] = $toDate;
        $types .= 's';
    }

    /*
     * STATUS TABS
     */
    switch ($tab) {
        case 'hold_tab':
            $where[] = "w.status = '4'";
            break;

        case 'recheck_tab':
            $where[] = "w.status = '3'";
            break;

        case 'reject_tab':
            $where[] = "w.status = '6'";
            break;

        case 'approval_tab':
            $where[] = "w.status = '1'";
            break;

        case 'all':
            // No status condition for all records.
            break;

        case 'pending_tab':
        default:
            $where[] = "w.status IN ('0','2')";
            break;
    }

    /*
     * GLOBAL SEARCH
     * Search text in normal text columns and in Created On using the same
     * formats shown in the table (d-m-Y H:i:s), plus common date formats.
     */
    if ($search !== '') {
        $where[] = "(
            w.unique_id LIKE ?
            OR p.pname LIKE ?
            OR o.organisation LIKE ?
            OR e.fullname LIKE ?
            OR w.remark LIKE ?
            OR DATE_FORMAT(w.created_on, '%d-%m-%Y') LIKE ?
            OR DATE_FORMAT(w.created_on, '%d/%m/%Y') LIKE ?
            OR DATE_FORMAT(w.created_on, '%Y-%m-%d') LIKE ?
            OR DATE_FORMAT(w.created_on, '%Y/%m/%d') LIKE ?
            OR DATE_FORMAT(w.created_on, '%d-%m-%Y %H:%i:%s') LIKE ?
            OR CAST(w.created_on AS CHAR) LIKE ?
        )";

        $like = '%' . $search . '%';

        // 5 text fields + 6 Created On representations.
        for ($i = 0; $i < 11; $i++) {
            $params[] = $like;
            $types .= 's';
        }
    }

    $whereSql = $where
        ? ' WHERE ' . implode(' AND ', $where)
        : '';

    /*
     * 7. MAIN QUERY
     * prj_work_master is the main table.
     * Organisation is joined using w.org_id.
     */
    $fromSql = "
        FROM prj_work_master w
        LEFT JOIN prj_project p
            ON p.id = w.project_id
        LEFT JOIN prj_organisation o
            ON o.id = w.org_id
        LEFT JOIN mstr_emp e
            ON e.id = w.created_by
    ";

    /*
     * 8. SAFE SORTING
     */
    $allowedColumns = [
        'id' => 'w.id',
        'wm.id' => 'w.id',
        'unique_id' => 'w.unique_id',
        'wm.unique_id' => 'w.unique_id',
        'project_id' => 'p.pname',
        'project_name' => 'p.pname',
        'p.project_name' => 'p.pname',
        'p.pname' => 'p.pname',
        'org_id' => 'o.organisation',
        'organisation' => 'o.organisation',
        'o.organisation' => 'o.organisation',
        'created_by' => 'e.fullname',
        'e.emp_name' => 'e.fullname',
        'e.fullname' => 'e.fullname',
        'stage' => 'w.stage',
        'wm.stage' => 'w.stage',
        'status' => 'w.status',
        'wm.status' => 'w.status',
        'created_on' => 'w.created_on',
        'wm.created_on' => 'w.created_on',
        'remark' => 'w.remark',
        'wm.remark' => 'w.remark'
    ];

    $requestedCol = $_POST['col'] ?? 'id';
    $orderColumn = $allowedColumns[$requestedCol] ?? 'w.id';

    $requestedOrder = strtolower($_POST['ord'] ?? 'desc');
    $orderDirection = ($requestedOrder === 'asc') ? 'ASC' : 'DESC';

    /*
     * 9. FETCH CANDIDATE RECORDS
     */
    $sql = "
        SELECT
            w.id,
            w.unique_id,
            w.project_id,
            w.org_id,
            w.stage,
            w.status,
            w.created_by,
            w.created_on,
            w.remark,
            COALESCE(NULLIF(p.pname, ''), 'N/A') AS project_name,
            COALESCE(NULLIF(o.organisation, ''), 'N/A') AS organisation_name,
            COALESCE(NULLIF(e.fullname, ''), 'N/A') AS creator_name
        $fromSql
        $whereSql
        ORDER BY $orderColumn $orderDirection
    ";

    $stmt = mysqli_prepare($con, $sql);
    bindDynamicParams($stmt, $types, $params);

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $assignedRecords = [];
    $candidateCount = 0;

    /*
     * 10. DYNAMIC APPROVAL CHECK
     *
     * These history columns must match your actual table:
     * project_work_master_history.
     */
    $historyTable = 'project_work_master_history';
    $historyForId = 'work_master_id';
    $historyActionStatus = 'status';
    $historyStageColumn = 'stage';
    $historyApproverId = 'action_by';

    while ($row = mysqli_fetch_assoc($result)) {
        $candidateCount++;
        $main_id = (int)$row['id'];
        $prj_id = (int)$row['project_id'];
        $org_id = (int)$row['org_id'];
        $created_by = (int)$row['created_by'];
        $approve_status = (string)$row['status'];

        // IMPORTANT: determine the stage separately for each record.
        // prj_work_master stores the current approval stage in `stage`.
        $stage_no = (int)$row['stage'];

        $sprj_id = 0;
        $request_amount = 0;

        $deptid = getdeptid($con, $created_by);

        // Match the Material approval list: use the latest history group.
        $group_id = 0;
        $groupStmt = mysqli_prepare($con, "
            SELECT group_id
            FROM project_work_master_history
            WHERE work_master_id = ?
            ORDER BY id DESC
            LIMIT 1
        ");
        mysqli_stmt_bind_param($groupStmt, 'i', $main_id);
        mysqli_stmt_execute($groupStmt);
        $groupResult = mysqli_stmt_get_result($groupStmt);
        $groupRow = mysqli_fetch_assoc($groupResult);
        if ($groupRow && $groupRow['group_id'] !== null) {
            $group_id = (int)$groupRow['group_id'];
        }
        mysqli_stmt_close($groupStmt);

        // SP records may not have a history group_id on their first approval.
        // Resolve the first configured group for the exact matrix detail that
        // getapprover() will select. Never overwrite a group already in history.
        $group_id = wmResolveSpGroupId(
            $con,
            $menuid,
            $stage_no,
            $group_id
        );

        $approver_dtls = getapprover(
            $con,
            $menuid,
            $stage_no,
            $approve_status,
            $prj_id,
            $sprj_id,
            $deptid,
            $request_amount,
            $created_by,
            $historyTable,
            $historyForId,
            $main_id,
            $historyActionStatus,
            $historyStageColumn,
            $historyApproverId,
            $org_id,
            'group_id',
            $group_id
        );
        

        // getapprover() may return an array or comma-separated employee IDs.
        $approverValues = is_array($approver_dtls)
            ? $approver_dtls
            : explode(',', (string)$approver_dtls);

        $approvers_array = array_values(array_filter(
            array_map('intval', $approverValues),
            static function ($employeeId) {
                return $employeeId > 0;
            }
        ));

        // Compare employee IDs as integers to avoid string/integer mismatches.
        $isAssigned = in_array(
            (int)$sessionid,
            array_map('intval', $approvers_array),
            true
        );

        error_log(
            'WM APPROVER MATCH: ID=' . $main_id .
            ' | SESSION=' . $sessionid .
            ' | APPROVERS=' . implode(',', $approvers_array) .
            ' | MATCH=' . ($isAssigned ? 'YES' : 'NO')
        );

        error_log(
            'WM APPROVAL DEBUG: ID=' . $main_id .
            ' | STAGE=' . $stage_no .
            ' | STATUS=' . $approve_status .
            ' | GROUP=' . $group_id .
            ' | MATRIX_APPROVERS=' . (is_array($approverValues) ? implode(',', $approverValues) : (string)$approver_dtls)
        );

        if ($isAssigned) {
            $assignedRecords[] = $row;
        }
    }

    mysqli_stmt_close($stmt);

    /*
     * 11. PAGINATION
     */
    $total = count($assignedRecords);
    error_log('WM FINAL COUNTS: CANDIDATES=' . $candidateCount . ' | ASSIGNED=' . $total);
    $totalPages = max(1, (int)ceil($total / $limit));

    if ($page > $totalPages) {
        $page = $totalPages;
    }

    $start = ($page - 1) * $limit;

    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;

    $pageRecords = array_slice(
        $assignedRecords,
        $start,
        $limit
    );

    /*
     * 12. BUILD TABLE ROWS
     */
    $output = '';
    $sl = $start + 1;

    foreach ($pageRecords as $row) {
        $status = (string)$row['status'];

        switch ($status) {
            case '0':
                $statusText = 'Request Raised';
                break;
            case '1':
                $statusText = 'Approved';
                break;
            case '2':
                $statusText = 'Pending';
                break;
            case '3':
                $statusText = 'Recheck';
                break;
            case '4':
                $statusText = 'Hold';
                break;
            case '6':
                $statusText = 'Rejected';
                break;
            default:
                $statusText = $status;
        }

        $createdOn = '';

        if (!empty($row['created_on'])) {
            $timestamp = strtotime($row['created_on']);

            if ($timestamp !== false) {
                $createdOn = date('d-m-Y H:i:s', $timestamp);
            }
        }

       $viewUrl = 'view_virtual_mtrl.php?id='
            . (int)$row['id']
            . '&type=work_master&page_name=approval';

        $output .= '<tr>';
        $output .= '<td>' . $sl++ . '</td>';
            $output .= '<td>' . esc($row['unique_id']) . '</td>';
        $output .= '<td>' . esc($row['project_name']) . '</td>';
        $output .= '<td>' . esc($row['organisation_name']) . '</td>';
    
        $output .= '<td>' . esc($row['creator_name']) . '</td>';
        $output .= '<td class="text-center">' . workMasterStatusBadge($status) . '</td>';
        $output .= '<td>' . esc($createdOn) . '</td>';

        /*
         * Pending With:
         * Use getapprover(), the same existing approval-matrix function
         * used to decide which employees can see this pending record.
         * getapprover() excludes JP employees who already approved this stage.
         */
        $pendingWith = '-';
        $recordId = (int)$row['id'];
        $recordProjectId = (int)$row['project_id'];
        $recordOrgId = (int)$row['org_id'];
        $recordCreatedBy = (int)$row['created_by'];
        $recordStage = (int)$row['stage'];
        $recordDepartmentId = (int)getdeptid($con, $recordCreatedBy);

        // Resolve the latest group for this specific record. JP mode 2
        // does not require a group, but SP mode 3 does.
        $recordGroupId = 0;
        $pendingGroupStmt = $con->prepare("
            SELECT group_id
            FROM project_work_master_history
            WHERE work_master_id = ?
            ORDER BY id DESC
            LIMIT 1
        ");
        $pendingGroupStmt->bind_param('i', $recordId);
        $pendingGroupStmt->execute();
        $pendingGroupRow = $pendingGroupStmt->get_result()->fetch_assoc();
        $pendingGroupStmt->close();
        if ($pendingGroupRow && $pendingGroupRow['group_id'] !== null) {
            $recordGroupId = (int)$pendingGroupRow['group_id'];
        }
        $recordGroupId = wmResolveSpGroupId(
            $con,
            $menuid,
            $recordStage,
            $recordGroupId
        );

        if (in_array((int)$status, [0, 2], true)) {
            /*
             * JP FIX:
             * Use getapprover() for Pending With, exactly as the candidate
             * visibility check above. In JP mode it removes employees who
             * already have history status 92/1/2 for this approval stage.
             * Avoid payliststatuswith() here because its JP branch can update
             * stage/status while merely rendering the list.
             */
            $pendingApproverIds = getapprover(
                $con,
                $menuid,
                $recordStage,
                (string)$status,
                $recordProjectId,
                0,
                $recordDepartmentId,
                '',
                $recordCreatedBy,
                'project_work_master_history',
                'work_master_id',
                $recordId,
                'status',
                'stage',
                'action_by',
                $recordOrgId,
                'group_id',
                $recordGroupId
            );

            $pendingApproverIds = is_array($pendingApproverIds)
                ? $pendingApproverIds
                : explode(',', (string)$pendingApproverIds);

            $pendingApproverIds = array_values(array_unique(array_filter(
                array_map('intval', $pendingApproverIds),
                static function ($employeeId) { return $employeeId > 0; }
            )));

            if ($pendingApproverIds) {
                $placeholders = implode(',', array_fill(0, count($pendingApproverIds), '?'));
                $nameSql = "SELECT fullname FROM mstr_emp WHERE id IN ($placeholders) ORDER BY fullname";
                $nameStmt = mysqli_prepare($con, $nameSql);
                $nameTypes = str_repeat('i', count($pendingApproverIds));
                $nameParams = [$nameTypes];
                foreach ($pendingApproverIds as $key => $employeeId) {
                    $nameParams[] = &$pendingApproverIds[$key];
                }
                call_user_func_array('mysqli_stmt_bind_param', array_merge([$nameStmt], $nameParams));
                mysqli_stmt_execute($nameStmt);
                $nameResult = mysqli_stmt_get_result($nameStmt);
                $pendingNames = [];
                while ($nameRow = mysqli_fetch_assoc($nameResult)) {
                    if (trim((string)$nameRow['fullname']) !== '') {
                        $pendingNames[] = $nameRow['fullname'];
                    }
                }
                mysqli_stmt_close($nameStmt);
                $pendingWith = $pendingNames ? implode(', ', array_unique($pendingNames)) : 'No One Assign To This';
            } else {
                $pendingWith = 'No One Assign To This';
            }
        } else {
            $statusResult = statuswithother(
                $con,
                'project_work_master_history',
                'work_master_id',
                $recordId,
                (int)$status,
                'action_by',
                'status'
            );

            if (is_string($statusResult) && trim($statusResult) !== '') {
                $pendingWith = trim($statusResult);
            }
        }

        $pendingWithColor = '#555';
        if (in_array((int)$status, [0, 2, 3], true)) {
            $pendingWithColor = '#d98200';
        } elseif ((int)$status === 1) {
            $pendingWithColor = '#159400';
        } elseif ((int)$status === 4) {
            $pendingWithColor = '#655cff';
        } elseif ((int)$status === 6) {
            $pendingWithColor = '#c62828';
        }

        $output .= '<td><span style="color:' . $pendingWithColor . ';font-weight:700;">' .
            esc($pendingWith) . '</span></td>';

        /*
         * Stage Remark: use the same approval-matrix function as the
         * Virtual Material reference export. This fetches the remark for
         * the applicable approval stage from module_approval_matrix_details,
         * rather than displaying prj_work_master.remark.
         */
        $requestAmount = '';
        $stageRemark = getapprovalremark(
            $con,
            $menuid,
            'project_work_master_history',
            $recordId,
            $recordStage,
            'work_master_id',
            'stage',
            'status',
            $requestAmount
        );

        $stageRemark = is_scalar($stageRemark)
            ? trim((string)$stageRemark)
            : '';

        // Stage Remark: blue italic text, matching the Virtual Material reference.
        // Keep the normal table background; do not render a status badge here.
        $remarkDisplay = $stageRemark !== '' ? $stageRemark : '-';

        $output .= '<td style="color:#4A9ED8; font-style:italic;">' .
            nl2br(esc($remarkDisplay)) .
            '</td>';

        $output .= '<td>
            <a href="' . esc($viewUrl) . '"
            class="btn btn-primary btn-xs">
            <i class="fa fa-eye"></i> View
            </a>
        </td>';

        $output .= '</tr>';
    }

    if ($total === 0) {
        $output = '<tr>
            <td colspan="10" style="text-align:center;">
                No Work Master records found for this tab.
            </td>
        </tr>';
    }

    /*
     * 13. PAGINATION HTML
     */
    $end = min($start + $limit, $total);
    $showingFrom = ($total > 0) ? $start + 1 : 0;

    // Pagination summary and controls.
    $pgHtml = '<div class="row" style="width:100%;margin:0;display:flex;align-items:center;">';
    $pgHtml .= '<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">';
    $pgHtml .= 'Showing ' . $showingFrom . ' to ' . $end . ' of ' . $total . ' entries';
    $pgHtml .= '</div>';

    if ($totalPages > 1) {
        $pgHtml .= '<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-right">';
        $pgHtml .= '<ul class="pagination" style="margin:8px 0;float:right;">';

        if ($page > 1) {
            $pgHtml .= '<li><a href="#" data-page="' . ($page - 1) . '">Previous</a></li>';
        } else {
            $pgHtml .= '<li class="disabled"><span>Previous</span></li>';
        }

        for ($p = 1; $p <= $totalPages; $p++) {
            if ($p === $page) {
                $pgHtml .= '<li class="active"><span>' . $p . '</span></li>';
            } else {
                $pgHtml .= '<li><a href="#" data-page="' . $p . '">' . $p . '</a></li>';
            }
        }

        if ($page < $totalPages) {
            $pgHtml .= '<li><a href="#" data-page="' . ($page + 1) . '">Next</a></li>';
        } else {
            $pgHtml .= '<li class="disabled"><span>Next</span></li>';
        }

        $pgHtml .= '</ul></div>';
    }
    $pgHtml .= '</div>';

    jsonResponse($output, $pgHtml, true, 'Work Master records loaded successfully.');

} catch (Throwable $e) {

    error_log(
        'Work Master AJAX error: ' .
        $e->getMessage() .
        ' in ' . $e->getFile() .
        ':' . $e->getLine()
    );

    http_response_code(500);

    jsonResponse(
        '<tr><td colspan="10" style="text-align:center;">' .
        'Error: ' . esc($e->getMessage()) .
        ' (Line: ' . (int)$e->getLine() . ')' .
        '</td></tr>',
        '',
        false,
        'Unable to load Work Master records.'
    );
}
?>