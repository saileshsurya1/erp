<?php
require_once('../../auth.php');
require_once('../../config.php');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function wmPdfEsc($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function wmPdfStatus($status) {
    $statuses = [
        0 => 'Request Raised',
        1 => 'Approved',
        2 => 'Pending',
        3 => 'Recheck',
        4 => 'Hold',
        6 => 'Rejected'
    ];
    return $statuses[(int)$status] ?? 'Unknown';
}

$organisation = trim($_GET['organisation'] ?? '');
$project      = trim($_GET['project'] ?? '');
$uid          = trim($_GET['uid'] ?? '');
$createby     = trim($_GET['createby'] ?? '');
$sts          = trim($_GET['sts'] ?? '');
$search       = trim($_GET['searchall'] ?? '');
$fromDate     = trim($_GET['from_dt'] ?? '');
$toDate       = trim($_GET['to_dt'] ?? '');
$tab          = trim($_GET['tab_listdata'] ?? '');

$where = [];
$params = [];
$types = '';

if ($organisation !== '') {
    $where[] = "wm.org_id = ?";
    $params[] = $organisation;
    $types .= 'i';
}

if ($project !== '') {
    $where[] = "wm.project_id = ?";
    $params[] = $project;
    $types .= 'i';
}

if ($uid !== '') {
    $where[] = "wm.unique_id = ?";
    $params[] = $uid;
    $types .= 's';
}

if ($createby !== '') {
    $where[] = "wm.created_by = ?";
    $params[] = $createby;
    $types .= 'i';
}

if ($sts !== '') {
    $where[] = "wm.status = ?";
    $params[] = $sts;
    $types .= 'i';
}

if ($fromDate !== '') {
    $where[] = "DATE(wm.created_on) >= ?";
    $params[] = $fromDate;
    $types .= 's';
}

if ($toDate !== '') {
    $where[] = "DATE(wm.created_on) <= ?";
    $params[] = $toDate;
    $types .= 's';
}

if ($search !== '') {
    $where[] = "(
        wm.unique_id LIKE ?
        OR p.pname LIKE ?
        OR o.organisation LIKE ?
        OR emp.emp_name LIKE ?
        OR wm.remark LIKE ?
    )";

    $searchValue = "%{$search}%";

    for ($i = 0; $i < 5; $i++) {
        $params[] = $searchValue;
        $types .= 's';
    }
}

if ($tab === 'pending_tab') {
    $where[] = "wm.status IN (0,2)";
} elseif ($tab === 'approval_tab') {
    $where[] = "wm.status = 1";
} elseif ($tab === 'recheck_tab') {
    $where[] = "wm.status = 3";
} elseif ($tab === 'hold_tab') {
    $where[] = "wm.status = 4";
} elseif ($tab === 'reject_tab') {
    $where[] = "wm.status = 6";
}

$sql = "
    SELECT
        wm.id,
        wm.unique_id,
        p.pname AS project_name,
        o.organisation,
        emp.emp_name,
        wm.status,
        wm.created_on,
        wm.remark
    FROM prj_work_master wm
    LEFT JOIN prj_project p ON p.id = wm.project_id
    LEFT JOIN prj_organisation o ON o.id = wm.org_id
    LEFT JOIN mstr_emp emp ON emp.id = wm.created_by
";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY wm.id DESC";

$stmt = $con->prepare($sql);

if ($types !== '') {
    $bindParams = [];
    $bindParams[] = $types;

    foreach ($params as $key => $value) {
        $bindParams[] = &$params[$key];
    }

    call_user_func_array([$stmt, 'bind_param'], $bindParams);
}

$stmt->execute();
$result = $stmt->get_result();

$rows = [];

while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}

$stmt->close();

require_once('../../mpdf/mpdf/vendor/autoload.php');

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4-L',
    'margin_left' => 8,
    'margin_right' => 8,
    'margin_top' => 10,
    'margin_bottom' => 10
]);

$html = '
<style>
    body {
        font-family: sans-serif;
        font-size: 10px;
    }
    h3 {
        text-align: center;
        margin-bottom: 15px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        border: 1px solid #333;
        padding: 6px;
        text-align: left;
    }
    th {
        font-weight: bold;
        background: #eeeeee;
    }
</style>

<h3>Work Master Approval List</h3>

<table>
    <thead>
        <tr>
            <th>Sl.NO</th>
            <th>Unique ID</th>
            <th>Project Name</th>
            <th>Organisation Name</th>
            <th>Created By</th>
            <th>Status</th>
            <th>Creation On</th>
            <th>Stage Remark</th>
        </tr>
    </thead>
    <tbody>';

$sl = 1;

foreach ($rows as $row) {
    $html .= '<tr>
        <td>' . $sl++ . '</td>
        <td>' . wmPdfEsc($row['unique_id']) . '</td>
        <td>' . wmPdfEsc($row['project_name']) . '</td>
        <td>' . wmPdfEsc($row['organisation']) . '</td>
        <td>' . wmPdfEsc($row['emp_name']) . '</td>
        <td>' . wmPdfEsc(wmPdfStatus($row['status'])) . '</td>
        <td>' . wmPdfEsc($row['created_on']) . '</td>
        <td>' . wmPdfEsc($row['remark']) . '</td>
    </tr>';
}

if (count($rows) === 0) {
    $html .= '<tr><td colspan="8" style="text-align:center;">No records found</td></tr>';
}

$html .= '
    </tbody>
</table>';

$mpdf->WriteHTML($html);

$mpdf->Output(
    'Work_Master_Approval_' . date('Ymd_His') . '.pdf',
    'D'
);

exit;
