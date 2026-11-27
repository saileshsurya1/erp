<?php
require_once('../../auth.php');
require_once('../../config.php');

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

function wmAjaxEsc($value)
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
            '<tr><td colspan="7">Invalid request method.</td></tr>'
        );
    }

    $sessionid = (int)($_SESSION['ERP_SESS_ID'] ?? 0);
if ($sessionid <= 0) {
        http_response_code(401);
        sendResponse(
            '<tr><td colspan="7">Session expired. Please log in again.</td></tr>'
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
    $search = trim((string)($_POST['searchall'] ?? ''));
    $fromDate = trim((string)($_POST['from_dt'] ?? ''));
    $toDate = trim((string)($_POST['to_dt'] ?? ''));

    $allowedSortColumns = [
        'x.id'          => 'wm.id',
        'x.project'     => 'project',
        'x.orgnisation' => 'org.organisation',
        'x.created_by'  => 'emp.fullname',
        'x.created_on'  => 'wm.created_on',
        'x.remark'      => 'wm.remark'
    ];

    $sortColumn = (string)($_POST['col'] ?? '');
    $sortOrder = strtolower((string)($_POST['ord'] ?? 'desc'));

    $orderBy = $allowedSortColumns[$sortColumn] ?? 'wm.created_on';
    $sortOrder = ($sortOrder === 'asc') ? 'ASC' : 'DESC';

    /*
     * Creator filtering:
     * - If Created By is selected, filter by that employee.
     * - If any other filter is selected (organisation, project, search or
     *   date range), apply that filter across all creators.
     * - Only when every filter is blank, show the logged-in employee's
     *   own records as the default list.
     */
    $where = [];
    $params = [];
    $types = '';

    $hasOtherFilter = (
        $orgIdFilter !== '' ||
        $project !== '' ||
        $material !== '' ||
        $uid !== '' ||
        $uom !== '' ||
        $hsn !== '' ||
        $search !== '' ||
        $fromDate !== '' ||
        $toDate !== ''
    );

    if ($createby !== '' && ctype_digit($createby) && (int)$createby > 0) {
        $where[] = 'wm.created_by = ?';
        $params[] = (int)$createby;
        $types .= 'i';
    } elseif (!$hasOtherFilter) {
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
            OR DATE_FORMAT(wm.created_on, '%d-%m-%Y') LIKE ?
            OR DATE_FORMAT(wm.created_on, '%Y-%m-%d') LIKE ?
        )";

        for ($i = 0; $i < 12; $i++) {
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
        sendResponse('<tr><td colspan="7" class="text-center text-danger">From Date cannot be later than To Date.</td></tr>');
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

    if (empty($where)) {
        $where[] = '1 = 1';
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
$tbl = '';
    $sl = $offset + 1;

    if ($result->num_rows === 0) {
        $tbl = '
            <tr>
                <td colspan="7" class="text-center">
                    No Project-Wise Work Master records found.
                </td>
            </tr>
        ';
    } else {
        while ($row = $result->fetch_assoc()) {
            $tbl .= '<tr>';

            $tbl .= '<td class="text-center">'
                . $sl++ . '</td>';

            $tbl .= '<td>'
                . wmAjaxEsc($row['project'] ?? '-') . '</td>';

            $tbl .= '<td>'
                . wmAjaxEsc($row['orgnisation'] ?? '-') . '</td>';

            $tbl .= '<td>'
                . wmAjaxEsc($row['created_by_name'] ?? '-') . '</td>'; 

            $tbl .= '<td>'
                . wmAjaxEsc($row['created_on']) . '</td>';

            $tbl .= '<td>'
                . wmAjaxEsc($row['remark'] ?? '-') . '</td>';

           
            $tbl .= '<td class="text-center">';

           $tbl .= '<a href="view_work_master_mtrl.php?id='
            . (int)$row['work_master_id']
            . '" class="btn btn-primary btn-sm" title="View">'
            . '<i class="fa fa-eye"></i> View'
            . '</a> ';
           
            if (true) {
            $tbl .= '<a href="add_work_master.php?id='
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
        'Project-Wise Work Master Dashboard Error: ' . $e->getMessage()
    );

    http_response_code(500);

    sendResponse(
        '<tr><td colspan="7" class="text-danger text-center">'
        . 'Unable to load dashboard records: ' . wmAjaxEsc($e->getMessage())
        . '</td></tr>'
    );
}
?>
