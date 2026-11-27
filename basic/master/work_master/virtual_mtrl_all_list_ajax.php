<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');

header('Content-Type: application/json; charset=utf-8');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/* Return JSON response */
function sendResponse($tbl = '', $pgHtml = '', $success = true, $message = '')
{
    echo json_encode([
        'success' => $success,
        'tbl'     => $tbl,
        'pgHtml'  => $pgHtml,
        'message' => $message
    ]);
    exit;
}

/* Escape displayed values */
function esc($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/* Bind dynamic parameters safely */
function bindDynamicParams($stmt, $types, &$params)
{
    if ($types === '' || empty($params)) {
        return;
    }

    $bindParams = [];
    $bindParams[] = &$types;

    foreach ($params as &$value) {
        $bindParams[] = &$value;
    }

    call_user_func_array([$stmt, 'bind_param'], $bindParams);
    unset($value);
}

/* Status label */
function getStatusName($status)
{
    switch ((string)$status) {
        case '0': return 'Request raised';
        case '1': return 'Approved';
        case '2': return 'Pending';
        case '3': return 'Recheck';
        case '4': return 'Hold';
        case '6': return 'Rejected';
        default:  return 'Unknown';
    }
}

/* Status badge: match the existing Work Master reference colours. */
function getStatusBadge($status)
{
    $styles = [
        '0' => 'background:#fff0d6;color:#d98200;border:1px solid #f0a000;',
        '1' => 'background:#dff5d8;color:#159400;border:1px solid #38b000;',
        '2' => 'background:#fff0d6;color:#d98200;border:1px solid #f0a000;',
        '3' => 'background:#fff0d6;color:#d98200;border:1px solid #f0a000;',
        '4' => 'background:#f0efff;color:#655cff;border:1px solid #756bff;',
        '6' => 'background:#ffe3e3;color:#c62828;border:1px solid #e53935;'
    ];

    $style = $styles[(string)$status] ?? 'background:#eeeeee;color:#555;border:1px solid #bbb;';

    return '<span style="' . $style .
        'display:inline-block;min-width:100px;padding:4px 10px;border-radius:4px;' .
        'text-align:center;font-weight:500;">' .
        esc(getStatusName($status)) .
        '</span>';
}

try {
    $sessionid = isset($_SESSION['ERP_SESS_ID'])
        ? (int)$_SESSION['ERP_SESS_ID']
        : 0;

    if ($sessionid <= 0) {
        sendResponse('', '', false, 'Session expired. Please log in again.');
    }

    /*
     * Load every project linked to the selected organisation.
     * Do not restrict this dropdown to the logged-in employee's assignments.
     */
   if (isset($_POST['action']) && $_POST['action'] === 'load_projects') {

    $projectSql = "
        SELECT DISTINCT
            p.id,
            p.pname AS project_name
        FROM prj_project p
        ORDER BY p.pname ASC
    ";

    $projectStmt = $con->prepare($projectSql);
    $projectStmt->execute();

    $projectResult = $projectStmt->get_result();
    $projects = [];

    while ($projectRow = $projectResult->fetch_assoc()) {
        $projects[] = [
            'id' => (int)$projectRow['id'],
            'project_name' => $projectRow['project_name']
        ];
    }

    $projectStmt->close();

    echo json_encode([
        'success' => true,
        'projects' => $projects,
        'tbl' => '',
        'pgHtml' => '',
        'message' => 'Projects loaded successfully.'
    ]);

    exit;
}

    /* Pagination */
    $page = isset($_POST['page'])
        ? max(1, (int)$_POST['page'])
        : 1;

    $limit = isset($_POST['limit'])
        ? (int)$_POST['limit']
        : 10;

    if ($limit <= 0) {
        $limit = 10;
    }

    if ($limit > 500) {
        $limit = 500;
    }

    $start = isset($_POST['start'])
        ? max(0, (int)$_POST['start'])
        : (($page - 1) * $limit);

    /* Filters */
    $orgId = isset($_POST['organisation'])
        ? (int)$_POST['organisation']
        : 0;

    $projectId = isset($_POST['project'])
        ? (int)$_POST['project']
        : 0;

    // Additional list filters sent by virtual_mtrl_all_list.php.
    $createdById = isset($_POST['createby'])
        ? (int)$_POST['createby']
        : 0;

    $statusFilter = isset($_POST['sts'])
        ? trim((string)$_POST['sts'])
        : '';

    $fromDate = isset($_POST['from_dt'])
        ? trim((string)$_POST['from_dt'])
        : '';

    $toDate = isset($_POST['to_dt'])
        ? trim((string)$_POST['to_dt'])
        : '';

    // Global search text from the Search field.
    $searchAll = isset($_POST['searchall'])
        ? trim((string)$_POST['searchall'])
        : '';

    // Accept only valid YYYY-MM-DD dates from HTML date inputs.
    $validDate = static function ($date) {
        if ($date === '') {
            return true;
        }
        $parsed = DateTime::createFromFormat('!Y-m-d', $date);
        return $parsed && $parsed->format('Y-m-d') === $date;
    };

    if (!$validDate($fromDate)) {
        $fromDate = '';
    }
    if (!$validDate($toDate)) {
        $toDate = '';
    }
    if ($fromDate !== '' && $toDate !== '' && $fromDate > $toDate) {
        // Do not silently return an inverted date range.
        sendResponse('', '', false, 'From Date cannot be later than To Date.');
    }

    // Only known Work Master statuses are accepted as a status filter.
    $allowedStatuses = ['0', '1', '2', '3', '4', '6'];
    if (!in_array($statusFilter, $allowedStatuses, true)) {
        $statusFilter = '';
    }

    $tab = isset($_POST['tab_listdata'])
        ? trim($_POST['tab_listdata'])
        : 'all';

    /* Sorting: only allow predefined columns */
    $allowedSortColumns = [
        'x.id'           => 'x.id',
         'x.unique_id'    => 'x.unique_id',
        'p.project_name' => 'p.pname',
        'emp.fullname'   => 'emp.fullname',
        'o.organisation' => 'o.organisation',
        'x.status'       => 'x.status',
        'x.created_on'   => 'x.created_on'
    ];

    $requestedColumn = isset($_POST['col'])
        ? trim($_POST['col'])
        : 'x.id';

    $sortColumn = isset($allowedSortColumns[$requestedColumn])
        ? $allowedSortColumns[$requestedColumn]
        : 'x.id';

    $sortOrder = isset($_POST['ord'])
        ? strtoupper(trim($_POST['ord']))
        : 'DESC';

    if (!in_array($sortOrder, ['ASC', 'DESC'], true)) {
        $sortOrder = 'DESC';
    }

    /* Status tab filter */
    $statusCondition = '';

    switch ($tab) {
        case 'pending_tab':
            $statusCondition = ' AND x.status IN (0, 2) ';
            break;

        case 'approval_tab':
            $statusCondition = ' AND x.status = 1 ';
            break;

        case 'recheck_tab':
            $statusCondition = ' AND x.status = 3 ';
            break;

        case 'hold_tab':
            $statusCondition = ' AND x.status = 4 ';
            break;

        case 'reject_tab':
            $statusCondition = ' AND x.status = 6 ';
            break;

        default:
            $statusCondition = '';
            break;
    }

    /*
     * Work Master main table.
     */
    $baseSql = "
        FROM prj_work_master x
        LEFT JOIN prj_project p
            ON p.id = x.project_id
        LEFT JOIN prj_organisation o
            ON o.id = x.org_id
        LEFT JOIN mstr_emp emp
            ON emp.id = x.created_by
        WHERE 1 = 1
    ";

    $params = [];
    $types = '';

    // Search across the main columns shown in the list.
    if ($searchAll !== '') {
        $searchLike = '%' . $searchAll . '%';
        $baseSql .= " AND (
            x.unique_id LIKE ?
            OR p.pname LIKE ?
            OR o.organisation LIKE ?
            OR emp.fullname LIKE ?
            OR x.remark LIKE ?
            OR CAST(x.created_on AS CHAR) LIKE ?
            OR CASE x.status
                WHEN 0 THEN 'Request raised'
                WHEN 1 THEN 'Approved'
                WHEN 2 THEN 'Pending'
                WHEN 3 THEN 'Recheck'
                WHEN 4 THEN 'Hold'
                WHEN 6 THEN 'Rejected'
                ELSE 'Unknown'
               END LIKE ?
        ) ";
        $types .= 'sssssss';
        for ($i = 0; $i < 7; $i++) {
            $params[] = $searchLike;
        }
    }

    if ($orgId > 0) {
        $baseSql .= ' AND x.org_id = ? ';
        $types .= 'i';
        $params[] = $orgId;
    }

    if ($projectId > 0) {
        $baseSql .= ' AND x.project_id = ? ';
        $types .= 'i';
        $params[] = $projectId;
    }

    // Created By filter (employee ID stored in prj_work_master.created_by).
    if ($createdById > 0) {
        $baseSql .= ' AND x.created_by = ? ';
        $types .= 'i';
        $params[] = $createdById;
    }

    // Inclusive date range, including every time on the selected To Date.
    if ($fromDate !== '') {
        $baseSql .= ' AND x.created_on >= ? ';
        $types .= 's';
        $params[] = $fromDate . ' 00:00:00';
    }

    if ($toDate !== '') {
        $baseSql .= ' AND x.created_on < DATE_ADD(?, INTERVAL 1 DAY) ';
        $types .= 's';
        $params[] = $toDate . ' 00:00:00';
    }

    // Apply the same status mapping used by the Work Master status tabs.
    // Pending includes both Request Raised (0) and Pending (2).
    switch ($statusFilter) {
        case '0': // Request Raised
            $baseSql .= ' AND x.status = 0 ';
            break;

        case '2': // Pending (same logic as Pending tab)
            $baseSql .= ' AND x.status IN (0, 2) ';
            break;

        case '1': // Approved
            $baseSql .= ' AND x.status = 1 ';
            break;

        case '3': // Recheck
            $baseSql .= ' AND x.status = 3 ';
            break;

        case '4': // Hold
            $baseSql .= ' AND x.status = 4 ';
            break;

        case '6': // Rejected
            $baseSql .= ' AND x.status = 6 ';
            break;
    }

    // Also retain the selected tab filter, if a specific tab is active.
    $baseSql .= $statusCondition;

    /* Count records for pagination */
    $countSql = 'SELECT COUNT(*) AS total ' . $baseSql;

    $countStmt = $con->prepare($countSql);
    bindDynamicParams($countStmt, $types, $params);
    $countStmt->execute();

    $countResult = $countStmt->get_result();
    $countRow = $countResult->fetch_assoc();
    $totalRecords = (int)($countRow['total'] ?? 0);

    $countStmt->close();

    $totalPages = max(1, (int)ceil($totalRecords / $limit));

    if ($page > $totalPages) {
        $page = $totalPages;
    }

    $start = ($page - 1) * $limit;

    /* Fetch records */
    $dataSql = "
        SELECT
            x.id,
            x.unique_id,
            x.project_id,
            x.org_id,
            x.stage,
            x.status,
            x.created_by,
            x.created_on,
            x.remark,
            p.pname AS project_name,
            o.organisation AS organisation,
            emp.fullname AS created_by_name
        " . $baseSql . "
        ORDER BY " . $sortColumn . " " . $sortOrder . "
        LIMIT ?, ?
    ";

    $dataTypes = $types . 'ii';

    $dataParams = $params;
    $dataParams[] = $start;
    $dataParams[] = $limit;

    $dataStmt = $con->prepare($dataSql);
    bindDynamicParams($dataStmt, $dataTypes, $dataParams);
    $dataStmt->execute();

    $result = $dataStmt->get_result();

    /*
     * Resolve the Work Master approval menu ID.
     * This URL comes from your Work Master approval handler.
     */
    $workMasterMenuId = (int)getMenuById(
        $con,
        'master/work_master/work_master_aprvl_list.php'
    );

    /* Build HTML table rows */
    $tbl = '';
    $sl = $start + 1;

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $id = (int)$row['id'];

            
            $uniqueId = !empty($row['unique_id'])
                ? $row['unique_id']
                : '-';

            $projectName = !empty($row['project_name'])
                ? $row['project_name']
                : '-';

            $organisation = !empty($row['organisation'])
                ? $row['organisation']
                : '-';


            $createdByName = !empty($row['created_by_name'])
                ? $row['created_by_name']
                : '-';

            $createdOn = !empty($row['created_on'])
                ? date('d-m-Y', strtotime($row['created_on']))
                : '-';

            $status = (int)$row['status'];

            $tbl .= '<tr>';
            $tbl .= '<td>' . $sl++ . '</td>';
             $tbl .= '<td>' . esc($uniqueId) . '</td>';
            $tbl .= '<td>' . esc($projectName) . '</td>';
            $tbl .= '<td>' . esc($organisation) . '</td>';
            $tbl .= '<td>' . esc($createdByName) . '</td>';
            $tbl .= '<td>' . getStatusBadge($status) . '</td>';
            $tbl .= '<td>' . esc($createdOn) . '</td>';

            /*
             * Pending With: approval-matrix integration.
             */
            $pendingWith = '-';

            if (in_array($status, [0, 2], true) && $workMasterMenuId > 0) {
                $createdById = (int)$row['created_by'];
                $recordProjectId = (int)$row['project_id'];
                $recordOrgId = (int)$row['org_id'];
                $stageNo = (int)$row['stage'];

                $departmentId = (int)getdeptid($con, $createdById);

                /*
                 * Use the current main-table stage as the lookup boundary.
                 * For WRM2, main stage = 1 and the SP history entry is already
                 * completed (status 93). Passing stage 0 would select the
                 * completed SP stage again. Passing stage 1 makes the existing
                 * approval function resolve the next configured stage; when
                 * there is no later numbered stage, it falls back to Stage 0
                 * (the configured Final Stage / Individual approver).
                 *
                 * Keep the latest history group available for cases where the
                 * next configured stage is itself Sequence Parallel.
                 */
                $historyTable = 'project_work_master_history';
                $historyGroupColumn = 'group_id';
                $latestGroupId = 1;

                $groupStmt = $con->prepare(
                    "SELECT group_id FROM `$historyTable`
                     WHERE work_master_id = ?
                     ORDER BY id DESC LIMIT 1"
                );
                $groupStmt->bind_param('i', $id);
                $groupStmt->execute();
                $groupResult = $groupStmt->get_result();
                if ($groupRow = $groupResult->fetch_assoc()) {
                    $latestGroupId = (int)$groupRow['group_id'];
                    if ($latestGroupId <= 0) {
                        $latestGroupId = 1;
                    }
                }
                $groupStmt->close();

               $pendingResult = payliststatuswith(
                    $con,
                    $workMasterMenuId,
                    (int)$row['stage'],
                    (string)$row['status'],
                    (int)$row['project_id'],
                    0,
                    (int)getdeptid($con, (int)$row['created_by']),
                    '',
                    (int)$row['created_by'],
                    'project_work_master_history',
                    'work_master_id',
                    'action_by',
                    'status',
                    'id',
                    (int)$row['id'],
                    'stage',
                    (int)$row['org_id'],
                    'group_id',
                    $latestGroupId,
                    'prj_work_master',
                    'status',
                    'stage'
                );

                if (is_string($pendingResult) && trim($pendingResult) !== '') {
                    $pendingWith = trim($pendingResult);
                }
            } elseif (!in_array($status, [0, 2], true)) {
                $statusResult = statuswithother(
                    $con,
                    'project_work_master_history',
                    'work_master_id',
                    $id,
                    $status,
                    'action_by',
                    'status'
                );

                if (is_string($statusResult) && trim($statusResult) !== '') {
                    $pendingWith = trim($statusResult);
                }
            }

            $pendingWithStyle = '';
            if (in_array($status, [0, 2, 3], true)) {
                $pendingWithStyle = 'color:#d98200;font-weight:700;';
            } elseif ($status === 1) {
                $pendingWithStyle = 'color:#159400;font-weight:700;';
            } elseif ($status === 4) {
                $pendingWithStyle = 'color:#655cff;font-weight:700;';
            } elseif ($status === 6) {
                $pendingWithStyle = 'color:#c62828;font-weight:700;';
            }

            $tbl .= '<td><span style="' . $pendingWithStyle . '">' .
                esc($pendingWith) . '</span></td>';

            /*
             * Stage remark: use the existing approval-matrix function.
             * This displays messages such as Joint Parallel approval
             * instead of the numeric stage code.
             */
            $requestAmount = '';
            $stageRemark = getapprovalremark(
                $con,
                $workMasterMenuId,
                'project_work_master_history',
                (int)$id,
                (int)$row['stage'],
                'work_master_id',
                'stage',
                'status',
                $requestAmount
            );

            $stageRemark = is_scalar($stageRemark)
                ? trim((string)$stageRemark)
                : '';

            $remarkDisplay = ($stageRemark !== '') ? $stageRemark : '-';
            $tbl .= '<td style="color:#4A9ED8;font-style:italic;">' .
                nl2br(esc($remarkDisplay)) .
                '</td>';

           /* View button */
            $viewUrl = 'view_virtual_mtrl.php?id=' . (int)$id . '&type=virtual_material';

            $tbl .= '<td class="text-center">';
            $tbl .= '<a href="' . esc($viewUrl) . '" ';
            $tbl .= 'class="btn btn-primary btn-xs" title="View">';
            $tbl .= '<i class="fa fa-eye"></i> View';
            $tbl .= '</a>';
            $tbl .= '</td>';

            $tbl .= '</tr>';
        }
    } else {
        $tbl .= '<tr>';
        $tbl .= '<td colspan="10" class="text-center">';
        $tbl .= 'No Work Master records found.';
        $tbl .= '</td>';
        $tbl .= '</tr>';
    }

    $dataStmt->close();

    /* Pagination HTML */
    $pgHtml = '';

    if ($totalRecords > 0) {
        $from = $start + 1;
        $to = min($start + $limit, $totalRecords);

        $pgHtml .= '<div class="d-flex justify-content-between ';
        $pgHtml .= 'align-items-center flex-wrap">';

        $pgHtml .= '<div class="mb-2">';
        $pgHtml .= 'Showing ' . $from . ' to ' . $to;
        $pgHtml .= ' of ' . $totalRecords . ' records';
        $pgHtml .= '</div>';

        $pgHtml .= '<ul class="pagination pagination-sm mb-2">';

        $prevDisabled = ($page <= 1) ? ' disabled' : '';

        $pgHtml .= '<li class="page-item' . $prevDisabled . '">';
        $pgHtml .= '<a class="page-link" href="javascript:void(0)" ';
        $pgHtml .= 'onclick="navPage(' . max(1, $page - 1) . ')">';
        $pgHtml .= 'Previous</a></li>';

        $windowStart = max(1, $page - 2);
        $windowEnd = min($totalPages, $page + 2);

        for ($i = $windowStart; $i <= $windowEnd; $i++) {
            $active = ($i === $page) ? ' active' : '';

            $pgHtml .= '<li class="page-item' . $active . '">';
            $pgHtml .= '<a class="page-link" href="javascript:void(0)" ';
            $pgHtml .= 'onclick="navPage(' . $i . ')">';
            $pgHtml .= $i;
            $pgHtml .= '</a></li>';
        }

        $nextDisabled = ($page >= $totalPages) ? ' disabled' : '';

        $pgHtml .= '<li class="page-item' . $nextDisabled . '">';
        $pgHtml .= '<a class="page-link" href="javascript:void(0)" ';
        $pgHtml .= 'onclick="navPage(' . min($totalPages, $page + 1) . ')">';
        $pgHtml .= 'Next</a></li>';

        $pgHtml .= '</ul>';
        $pgHtml .= '</div>';
    } else {
        // $pgHtml = '<div class="text-center">No records to display.</div>';
    }

    sendResponse(
        $tbl,
        $pgHtml,
        true,
        'Work Master records loaded successfully.'
    );

} catch (Throwable $e) {
    error_log('Work Master AJAX error: ' . $e->getMessage());

    sendResponse('', '', false, $e->getMessage());
}
?>
