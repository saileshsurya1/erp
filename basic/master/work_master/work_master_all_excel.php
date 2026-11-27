<?php
require_once('../../auth.php');
require_once('../../config.php');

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

function excelStatus($status)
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

function excelEsc($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename="Work_Master_' . date('Ymd_His') . '.xls"');
header('Pragma: no-cache');
header('Expires: 0');

echo "\xEF\xBB\xBF";
?>
<table border="1">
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
    <tbody>
        <?php
        $sl = 1;

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
                <tr>
                    <td><?= $sl++ ?></td>
                    <td><?= excelEsc($row['unique_id'] ?: '-') ?></td>
                    <td><?= excelEsc($row['project_name'] ?: '-') ?></td>
                    <td><?= excelEsc($row['organisation'] ?: '-') ?></td>
                    <td><?= excelEsc($row['created_by_name'] ?: '-') ?></td>
                    <td><?= excelEsc(excelStatus($row['status'])) ?></td>
                    <td>
                        <?= !empty($row['created_on'])
                            ? date('d-m-Y', strtotime($row['created_on']))
                            : '-' ?>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo '<tr><td colspan="7">No records found.</td></tr>';
        }
        ?>
    </tbody>
</table>
<?php
$stmt->close();
exit;
?>