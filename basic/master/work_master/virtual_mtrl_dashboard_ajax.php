<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');

header('Content-Type: application/json; charset=utf-8');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function sendResponse($tbl, $pgHtml = '')
{
    echo json_encode([
        'tbl' => $tbl,
        'pgHtml' => $pgHtml
    ]);
    exit;
}

function esc($value)
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        sendResponse(
            '<tr><td colspan="10">Invalid request method.</td></tr>'
        );
    }

    $sessionid = (int)($_SESSION['ERP_SESS_ID'] ?? 0);

    $menuid = (int)($_POST['menuid'] ?? 0);

if ($menuid <= 0) {
    $menuid = (int)getMenuById(
        $con,
        'master/work_master/work_master_aprvl_list.php'
    );
}
error_log("WORK MASTER MENU ID = " . $menuid);


    if ($sessionid <= 0) {
        http_response_code(401);
        sendResponse(
            '<tr><td colspan="10">Session expired. Please log in again.</td></tr>'
        );
    }

    $page = max(1, (int)($_POST['page'] ?? 1));
    $limit = (int)($_POST['limit'] ?? 10);

    if (!in_array($limit, [10, 25, 50, 100], true)) {
        $limit = 10;
    }

    $offset = ($page - 1) * $limit;

    // Accept both parameter names used by the listing page.
    $material = trim((string)(
        $_POST['material'] ?? $_POST['mtrl'] ?? ''
    ));
    $project = trim((string)($_POST['project'] ?? '')); 
    $orgIdFilter = trim((string)($_POST['org_id'] ?? ''));

    $uid = trim((string)($_POST['uid'] ?? ''));
    $uom = trim((string)($_POST['uom'] ?? ''));
    $hsn = trim((string)($_POST['hsn_filter'] ?? ''));
    $createby = trim((string)($_POST['createby'] ?? ''));
    $status = trim((string)($_POST['sts'] ?? ''));
    $search = trim((string)($_POST['searchall'] ?? ''));
    $fromDate = trim((string)($_POST['from_dt'] ?? ''));
    $toDate = trim((string)($_POST['to_dt'] ?? ''));
    $tab = trim((string)($_POST['tab_listdata'] ?? ''));

    $allowedSortColumns = [
        'x.id'          => 'wm.id',
        'x.project'     => 'project',
        'x.orgnisation' => 'org.organisation',
        'x.created_by'  => 'emp.fullname',
        'x.created_on'  => 'wm.created_on',
        'x.status'      => 'wm.status',
        'x.stage'       => 'wm.stage',
        'x.remark'      => 'wm.remark'
    ];

    $sortColumn = (string)($_POST['col'] ?? '');
    $sortOrder = strtolower((string)($_POST['ord'] ?? 'desc'));

    $orderBy = $allowedSortColumns[$sortColumn] ?? 'wm.created_on';
    $sortOrder = ($sortOrder === 'asc') ? 'ASC' : 'DESC';

    /*
     * Creator filtering:
     * - If Created By is selected, filter by that employee.
     * - If a date range is selected and Created By is blank, search across
     *   all employees (do not restrict the date search to the logged-in user).
     * - If no date and no Created By filter is selected, preserve the existing
     *   default behaviour and show the logged-in employee's records.
     */
    $where = [];
    $params = [];
    $types = '';

    if ($createby !== '' && ctype_digit($createby) && (int)$createby > 0) {
        $where[] = 'wm.created_by = ?';
        $params[] = (int)$createby;
        $types .= 'i';
    } elseif ($fromDate === '' && $toDate === '') {
        $where[] = 'wm.created_by = ?';
        $params[] = $sessionid;
        $types .= 'i';
    }

    if ($orgIdFilter !== '' && ctype_digit($orgIdFilter)) {
        $where[] = 'wm.org_id = ?';
        $params[] = (int)$orgIdFilter;
        $types .= 'i';
    }

    if ($project !== '') {
        $where[] = 'p.pname = ?';
        $params[] = $project;
        $types .= 's';
    }

    if ($material !== '') {
        $where[] = "COALESCE(
            NULLIF(vm.material_name, ''),
            NULLIF(wm_item.alias, '')
        ) LIKE ?";

        $params[] = '%' . $material . '%';
        $types .= 's';
    }

    if ($uid !== '') {
        $where[] = 'wm.unique_id LIKE ?';
        $params[] = '%' . $uid . '%';
        $types .= 's';
    }

    if ($uom !== '') {
        $where[] = 'wm_item.uom LIKE ?';
        $params[] = '%' . $uom . '%';
        $types .= 's';
    }

    if ($hsn !== '') {
        $where[] = 'wm_item.hsn_code LIKE ?';
        $params[] = '%' . $hsn . '%';
        $types .= 's';
    }

    if ($status !== '' && $status !== 'all' && ctype_digit($status)) {
        $where[] = 'wm.status = ?';
        $params[] = (int)$status;
        $types .= 'i';
    }

    if ($search !== '') {
        $where[] = "(
            wm.unique_id LIKE ?
            OR vm.material_name LIKE ?
            OR wm_item.alias LIKE ?
            OR wm_item.hsn_code LIKE ?
            OR wm_item.uom LIKE ?
            OR wm.remark LIKE ?
            OR CAST(wm.created_by AS CHAR) LIKE ?
            OR emp.fullname LIKE ?
            OR org.organisation LIKE ?
            OR p.pname LIKE ?
        )";

        for ($i = 0; $i < 10; $i++) {
            $params[] = '%' . $search . '%';
            $types .= 's';
        }
    }

    // Validate HTML date input (YYYY-MM-DD) before using it in the query.
    $validFromDate = '';
    $validToDate = '';

    if ($fromDate !== '') {
        $fromDateObj = DateTime::createFromFormat('!Y-m-d', $fromDate);
        $fromErrors = DateTime::getLastErrors();
        if ($fromDateObj && ($fromErrors === false || ($fromErrors['warning_count'] === 0 && $fromErrors['error_count'] === 0))
            && $fromDateObj->format('Y-m-d') === $fromDate) {
            $validFromDate = $fromDateObj->format('Y-m-d');
        }
    }

    if ($toDate !== '') {
        $toDateObj = DateTime::createFromFormat('!Y-m-d', $toDate);
        $toErrors = DateTime::getLastErrors();
        if ($toDateObj && ($toErrors === false || ($toErrors['warning_count'] === 0 && $toErrors['error_count'] === 0))
            && $toDateObj->format('Y-m-d') === $toDate) {
            $validToDate = $toDateObj->format('Y-m-d');
        }
    }

    if ($validFromDate !== '' && $validToDate !== '' && $validFromDate > $validToDate) {
        sendResponse('<tr><td colspan="10" class="text-center text-danger">From Date cannot be later than To Date.</td></tr>');
    }

    // DATE() includes every record on both boundary dates, regardless of time.
    if ($validFromDate !== '') {
        $where[] = 'DATE(wm.created_on) >= ?';
        $params[] = $validFromDate;
        $types .= 's';
    }

    if ($validToDate !== '') {
        $where[] = 'DATE(wm.created_on) <= ?';
        $params[] = $validToDate;
        $types .= 's';
    }

    switch ($tab) {
        case 'pending_tab':
            $where[] = 'wm.status IN (0, 2)';
            break;

        case 'approval_tab':
            $where[] = 'wm.status = 1';
            break;

        case 'recheck_tab':
            $where[] = 'wm.status = 3';
            break;

        case 'reject_tab':
            $where[] = 'wm.status = 6';
            break;

        case 'hold_tab':
            $where[] = 'wm.status = 4';
            break;
    }

    $whereSql = ' WHERE ' . implode(' AND ', $where);

    /*
     * Resolve the project using the employee-service mapping:
     * hr_employee_service_register -> mstr_emp -> prj_project.
     *
     * The request creator is used for the employee mapping.
     */
    $baseSql = "
        FROM prj_work_master wm

        LEFT JOIN prj_work_material wm_item
            ON wm_item.work_master_id = wm.id

        LEFT JOIN prj_material vm
            ON vm.id = wm_item.material_id

        LEFT JOIN mstr_emp emp
            ON emp.id = wm.created_by

        LEFT JOIN prj_organisation org
            ON org.id = wm.org_id

        LEFT JOIN prj_project p
            ON p.id = wm.project_id

        $whereSql
    ";

    // Count distinct requests, not material rows.
    $countSql = "
        SELECT COUNT(DISTINCT wm.id) AS total
        $baseSql
    ";

    $countStmt = $con->prepare($countSql);

    if ($types !== '') {
        $countStmt->bind_param($types, ...$params);
    }

    $countStmt->execute();

    $countResult = $countStmt->get_result();
    $countRow = $countResult->fetch_assoc();
    $totalRows = (int)($countRow['total'] ?? 0);

    $countStmt->close();

    $dataSql = "
        SELECT
            wm.id AS work_master_id,
            wm.unique_id,
            wm.project_id,
            wm.org_id AS org_id,
            wm.created_by,
            wm.created_on,
            wm.status,
            wm.stage,
            wm.remark,
            MAX(org.organisation) AS orgnisation,
            MAX(emp.fullname) AS created_by_name,

            COALESCE(
                MAX(p.pname),
                CAST(wm.project_id AS CHAR),
                '-'
            ) AS project,

            GROUP_CONCAT(
                DISTINCT COALESCE(
                    NULLIF(vm.material_name, ''),
                    NULLIF(wm_item.alias, '')
                )
                ORDER BY wm_item.id ASC
                SEPARATOR ', '
            ) AS material_name,

            GROUP_CONCAT(
                DISTINCT wm_item.uom
                ORDER BY wm_item.id ASC
                SEPARATOR ', '
            ) AS uom

        $baseSql

        GROUP BY wm.id
        ORDER BY $orderBy $sortOrder, wm.id DESC
        LIMIT ? OFFSET ?
    ";

    $dataStmt = $con->prepare($dataSql);

    $dataParams = $params;
    $dataTypes = $types . 'ii';

    $dataParams[] = $limit;
    $dataParams[] = $offset;

    $dataStmt->bind_param($dataTypes, ...$dataParams);
    $dataStmt->execute();

    $result = $dataStmt->get_result();

    $statusLabels = [
        0 => 'Request Raised',
        1 => 'Approved',
        2 => 'Request Raised',
        3 => 'Recheck',
        4 => 'Hold',
        6 => 'Rejected'
    ];

    $tbl = '';
    $sl = $offset + 1;

    if ($result->num_rows === 0) {
        $tbl = '
            <tr>
                <td colspan="10" class="text-center">
                    No virtual material requests found.
                </td>
            </tr>
        ';
    } else {
        while ($row = $result->fetch_assoc()) {
            $currentStatus = (int)$row['status'];

            $statusText = $statusLabels[$currentStatus] ?? 'Unknown';

            $tbl .= '<tr>';

            $tbl .= '<td class="text-center">'
                . $sl++ . '</td>';

            $tbl .= '<td>'
                . esc($row['project'] ?? '-') . '</td>';

            $tbl .= '<td>'
                . esc($row['orgnisation'] ?? '-') . '</td>';

            $tbl .= '<td>'
                . esc($row['created_by_name'] ?? '-') . '</td>'; 

            $tbl .= '<td>'
                . esc($row['created_on']) . '</td>';

            // Match status badge colors from mtrl_req_list_ajax.php reference.
            $statusStyles = [
                0 => 'background:#fbb10f3d;color:#cf8e09;border:1px solid #cf8e09;', // Request Raised / pending
                1 => 'background:#4ee1043d;color:#419f0f;border:1px solid #419f0f;', // Approved
                2 => 'background:#fbb10f3d;color:#cf8e09;border:1px solid #cf8e09;', // Request Raised
                3 => 'background:#ffbe93;color:#a74402;border:1px solid #a74402;', // Recheck
                4 => 'background:#e7e7ff;color:#696cff;border:1px solid #696cff;', // Hold
                6 => 'background:#f5c0cd;color:#ed063e;border:1px solid #ed063e;'  // Rejected
            ];
            $statusStyle = $statusStyles[$currentStatus] ?? 'background:#e7e7ff;color:#696cff;border:1px solid #696cff;';
            $tbl .= '<td><span style="display:inline-block;min-width:100px;padding:4px 10px;text-align:center;border-radius:4px;'
                . $statusStyle . '">' . esc($statusText) . '</span></td>';

           // Get Pending With using the approval matrix
$pendingWith = '-';

$workMasterId = (int)$row['work_master_id'];
$approveStatus = (string)$row['status'];
$createdBy = (int)$row['created_by'];
$projectId = (int)$row['project_id'];
$orgId = (int)($row['org_id'] ?? 0);
$stage = (int)$row['stage'];
$requestAmount = '';

if (in_array($approveStatus, ['0', '2'], true)) {

    $deptId = getdeptid($con, $createdBy);

    error_log("JP DEBUG - Project ID: " . $projectId);
error_log("JP DEBUG - Department ID: " . $deptId);
error_log("JP DEBUG - Creator ID: " . $createdBy);

    $historyTable = 'project_work_master_history';
    $historyForeignKey = 'work_master_id';
    $historyApproverColumn = 'action_by';
    $historyStatusColumn = 'status';
    $historyStageColumn = 'stage';

   $groupIdColumn = 'group_id';

$groupId = getDbResult(
    $con,
    'group_id',
    $historyTable,
    "$historyForeignKey = '$workMasterId' ORDER BY id DESC LIMIT 1"
);

$groupId = (int)$groupId;

if ($groupId <= 0) {
    $groupId = 1;
}

    $mainTable = 'prj_work_master';
    $mainStatusColumn = 'status';
    $mainStageColumn = 'stage';

    $pendingLookupStage = $stage;
    $pendingWith = payliststatuswith(
        $con,
        $menuid,
        $pendingLookupStage,
        $approveStatus,
        $projectId,
        0,
        $deptId,
        $requestAmount,
        $createdBy,
        $historyTable,
        $historyForeignKey,
        $historyApproverColumn,
        $historyStatusColumn,
        $mainIdColumn,
        $workMasterId,
        $historyStageColumn,
        $orgId,
        $groupIdColumn,
        $groupId,
        $mainTable,
        $mainStatusColumn,
        $mainStageColumn
    );

} else {

    $pendingWith = statuswithother(
        $con,
        'project_work_master_history',
        'work_master_id',
        $workMasterId,
        $approveStatus,
        'action_by',
        'status'
    );
}

// Match the existing mtrl_req_list_ajax.php Stage Remark logic exactly.
// This returns approval-matrix stage text such as "It is an Individual Approval."
// and "Approved by all approvers" based on the approval history.

error_log("Virtual Material menu ID: " . $menuid);
error_log("Virtual Material stage: " . $stage);
error_log("Virtual Material status: " . $approveStatus);
$stageRemark = getapprovalremark(
    $con,
    $menuid,
    'project_work_master_history',
    $workMasterId,
    $stage,
    'work_master_id',
    'stage',
    'status',
    $requestAmount
);

// Approval text color follows the same status palette as the reference file.
$approvalTextColor = '#696cff'; // Hold / other statuses use lavender-purple.
if (in_array($currentStatus, [0, 2], true)) {
    $approvalTextColor = '#cf8e09'; // Pending
} elseif ($currentStatus === 1) {
    $approvalTextColor = '#419f0f'; // Approved
} elseif ($currentStatus === 3) {
    $approvalTextColor = '#a74402'; // Recheck
} elseif ($currentStatus === 6) {
    $approvalTextColor = '#ed063e'; // Rejected
}
$tbl .= '<td><span style="color:' . $approvalTextColor . ';font-weight:bold;">'
    . esc($pendingWith) . '</span></td>';

            $tbl .= '<td><span style="color:#54b0d5;"><i>'
                . esc(($stageRemark !== '' && $stageRemark !== null) ? $stageRemark : '-')
                . '</i></span></td>';

            // View is always available.
            $tbl .= '<td class="text-center">';

           $tbl .= '<a href="view_virtual_mtrl.php?id='
            . (int)$row['work_master_id']
            . '&type=virtual_material'
            . '" class="btn btn-primary btn-sm" title="View">'
            . '<i class="fa fa-eye"></i> View'
            . '</a> ';

            // Edit is available only for status 0 (Pending).
            if (in_array($currentStatus, [0, 2, 3], true)) {
            $tbl .= '<a href="add_virtual_material.php?id='
            . (int)$row['work_master_id']
            . '" class="btn btn-warning btn-sm" title="Edit">'
            . '<i class="fa fa-edit"></i> Edit'
            . '</a>';
        }

            $tbl .= '</td>';
            $tbl .= '</tr>';
        }
    }

    $dataStmt->close();

    $totalPages = max(1, (int)ceil($totalRows / $limit));

    $startRecord = ($totalRows > 0) ? $offset + 1 : 0;
    $endRecord = ($totalRows > 0) ? min($offset + $limit, $totalRows) : 0;

    $pgHtml = '';

    if ($totalRows > 0) {
        $pgHtml .= '<div class="row" style="margin:10px 0;">';
        $pgHtml .= '<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">';
        $pgHtml .= 'Showing ' . $startRecord . ' to ' . $endRecord
            . ' of ' . $totalRows . ' entries';
        $pgHtml .= '</div>';

        $pgHtml .= '<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">';
        $pgHtml .= '<div class="pagination-container"><nav><ul class="pagination">';

        $pageArray = [];

        if ($totalPages > 4) {
            if ($page < 5) {
                for ($count = 1; $count <= 5; $count++) {
                    if ($count <= $totalPages) {
                        $pageArray[] = $count;
                    }
                }
                if ($totalPages > 5) {
                    $pageArray[] = '...';
                    $pageArray[] = $totalPages;
                }
            } else {
                $endLimit = $totalPages - 5;

                if ($page > $endLimit) {
                    $pageArray[] = 1;
                    $pageArray[] = '...';
                    for ($count = max(1, $endLimit); $count <= $totalPages; $count++) {
                        $pageArray[] = $count;
                    }
                } else {
                    $pageArray[] = 1;
                    $pageArray[] = '...';
                    for ($count = $page - 1; $count <= $page + 1; $count++) {
                        $pageArray[] = $count;
                    }
                    $pageArray[] = '...';
                    $pageArray[] = $totalPages;
                }
            }
        } else {
            for ($count = 1; $count <= $totalPages; $count++) {
                $pageArray[] = $count;
            }
        }

        // Previous
        if ($page > 1) {
            $previousPage = $page - 1;
            $pgHtml .= '<li class="page-item">'
                . '<a class="page-link" href="#" data-page="' . $previousPage . '">Previous</a>'
                . '</li>';
        } else {
            $pgHtml .= '<li class="page-item disabled"><span class="page-link">Previous</span></li>';
        }

        // Page numbers
        foreach ($pageArray as $pageNumber) {
            if ($pageNumber === '...') {
                $pgHtml .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
            } elseif ((int)$pageNumber === $page) {
                $pgHtml .= '<li class="page-item active">'
                    . '<a class="page-link" href="#" data-page="' . (int)$pageNumber . '">'
                    . (int)$pageNumber . ' <span class="sr-only">(current)</span></a></li>';
            } else {
                $pgHtml .= '<li class="page-item">'
                    . '<a class="page-link" href="#" data-page="' . (int)$pageNumber . '">'
                    . (int)$pageNumber . '</a></li>';
            }
        }

        // Next
        if ($page < $totalPages) {
            $nextPage = $page + 1;
            $pgHtml .= '<li class="page-item">'
                . '<a class="page-link" href="#" data-page="' . $nextPage . '">Next</a>'
                . '</li>';
        } else {
            $pgHtml .= '<li class="page-item disabled"><span class="page-link">Next</span></li>';
        }

        $pgHtml .= '</ul></nav></div></div></div>';
    }

    sendResponse($tbl, $pgHtml);

} catch (Throwable $e) {
    error_log(
        'Virtual Material Dashboard Error: ' . $e->getMessage()
    );

    http_response_code(500);

    sendResponse(
        '<tr><td colspan="10" class="text-danger text-center">'
        . 'Unable to load dashboard records: ' . esc($e->getMessage())
        . '</td></tr>'
    );
}
?>
