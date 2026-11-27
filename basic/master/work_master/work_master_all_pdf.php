<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../mpdf/mpdf/vendor/autoload.php');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$orgId = (int)($_GET['organisation'] ?? 0);
$projectId = (int)($_GET['project'] ?? 0);
$tab = trim($_GET['tab_listdata'] ?? '');

$sql = "
    SELECT
        x.id,
        x.unique_id,
        p.pname AS project_name,
        o.organisation,
        emp.fullname AS created_by_name,
        x.status,
        x.created_on
    FROM prj_work_master x
    LEFT JOIN prj_project p ON p.id = x.project_id
    LEFT JOIN prj_organisation o ON o.id = x.org_id
    LEFT JOIN mstr_emp emp ON emp.id = x.created_by
    WHERE 1=1
";

$params = [];
$types = '';

if ($orgId > 0) {
    $sql .= " AND x.org_id = ?";
    $params[] = $orgId;
    $types .= 'i';
}

if ($projectId > 0) {
    $sql .= " AND x.project_id = ?";
    $params[] = $projectId;
    $types .= 'i';
}

switch ($tab) {
    case 'pending_tab':
        $sql .= " AND x.status IN (0,2)";
        break;
    case 'approval_tab':
        $sql .= " AND x.status = 1";
        break;
    case 'recheck_tab':
        $sql .= " AND x.status = 3";
        break;
    case 'hold_tab':
        $sql .= " AND x.status = 4";
        break;
    case 'reject_tab':
        $sql .= " AND x.status = 6";
        break;
}

$sql .= " ORDER BY x.id DESC";

$stmt = $con->prepare($sql);

if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

function pdfStatus($status)
{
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

function pdfEsc($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4-L',
    'margin_left' => 8,
    'margin_right' => 8,
    'margin_top' => 10,
    'margin_bottom' => 10
]);

$html = '
<h3 style="text-align:center;">Work Master All List</h3>
<table border="1" cellpadding="6" cellspacing="0" width="100%"
       style="border-collapse:collapse;font-size:10px;">
<thead>
<tr>
    <th>Sl.NO</th>
    <th>Unique ID</th>
    <th>Project</th>
    <th>Organisation</th>
    <th>Created By</th>
    <th>Status</th>
    <th>Created On</th>
</tr>
</thead>
<tbody>';

$sl = 1;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $createdOn = !empty($row['created_on'])
            ? date('d-m-Y', strtotime($row['created_on']))
            : '-';

        $html .= '<tr>';
        $html .= '<td>' . $sl++ . '</td>';
        $html .= '<td>' . pdfEsc($row['unique_id'] ?: '-') . '</td>';
        $html .= '<td>' . pdfEsc($row['project_name'] ?: '-') . '</td>';
        $html .= '<td>' . pdfEsc($row['organisation'] ?: '-') . '</td>';
        $html .= '<td>' . pdfEsc($row['created_by_name'] ?: '-') . '</td>';
        $html .= '<td>' . pdfEsc(pdfStatus($row['status'])) . '</td>';
        $html .= '<td>' . pdfEsc($createdOn) . '</td>';
        $html .= '</tr>';
    }
} else {
    $html .= '<tr><td colspan="7" align="center">No records found.</td></tr>';
}

$html .= '</tbody></table>';

$mpdf->WriteHTML($html);

$stmt->close();

$mpdf->Output(
    'Work_Master_' . date('Ymd_His') . '.pdf',
    'D'
);

exit;
?>