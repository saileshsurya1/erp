<?php
require_once('../../auth.php');
require_once('../../config.php');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function wmExcelEsc($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function wmExcelStatus($status) {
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

$filename = "Work_Master_Approval_" . date('Ymd_His') . ".xls";

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

echo '<table border="1">';
echo '<tr>
        <th>Sl.NO</th>
        <th>Unique ID</th>
        <th>Project Name</th>
        <th>Organisation Name</th>
        <th>Created By</th>
        <th>Status</th>
        <th>Creation On</th>
        <th>Stage Remark</th>
      </tr>';

$sl = 1;

while ($row = $result->fetch_assoc()) {
    echo '<tr>';
    echo '<td>' . $sl++ . '</td>';
    echo '<td>' . wmExcelEsc($row['unique_id']) . '</td>';
    echo '<td>' . wmExcelEsc($row['project_name']) . '</td>';
    echo '<td>' . wmExcelEsc($row['organisation']) . '</td>';
    echo '<td>' . wmExcelEsc($row['emp_name']) . '</td>';
    echo '<td>' . wmExcelEsc(wmExcelStatus($row['status'])) . '</td>';
    echo '<td>' . wmExcelEsc($row['created_on']) . '</td>';
    echo '<td>' . wmExcelEsc($row['remark']) . '</td>';
    echo '</tr>';
}

echo '</table>';

$stmt->close();
exit;
