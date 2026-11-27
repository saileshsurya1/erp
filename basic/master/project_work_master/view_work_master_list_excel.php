<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function esc($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function employeeName($con, $employeeId)
{
    if (empty($employeeId)) {
        return '';
    }
    return trim(strip_tags(getAllemployeedetails($con, $employeeId)));
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_GET['mtrl'] ?? 0);

if ($id <= 0) {
    exit('Invalid Work Master ID.');
}

try {
    // Work Master details shown on view_virtual_mtrl.php
    $stmt = $con->prepare("
        SELECT
            wm.id,
            wm.unique_id,
            wm.project_id,
            wm.org_id,
            wm.created_by,
            wm.created_on,
            wm.remark,
            p.pname AS project_name,
            o.organisation AS organisation_name
        FROM prj_work_master wm
        LEFT JOIN prj_project p ON p.id = wm.project_id
        LEFT JOIN prj_organisation o ON o.id = wm.org_id
        WHERE wm.id = ?
        LIMIT 1
    ");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $master = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$master) {
        exit('Work Master record not found.');
    }

    $createdByName = employeeName($con, $master['created_by'] ?? 0);
    $createdDate = '';
    if (!empty($master['created_on']) && strtotime($master['created_on']) !== false) {
        $createdDate = date('d-m-Y H:i:s', strtotime($master['created_on']));
    }

    // Material details for this Work Master
    $materials = [];
    $stmt = $con->prepare("
        SELECT
            wm.material_id,
            wm.alias,
            wm.hsn_code,
            wm.uom,
            pm.material_name
        FROM prj_work_material wm
        LEFT JOIN prj_material pm ON pm.id = wm.material_id
        WHERE wm.work_master_id = ?
        ORDER BY wm.id ASC
    ");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $materials[] = $row;
    }
    $stmt->close();

} catch (Throwable $e) {
    error_log('Work Master Excel Error: ' . $e->getMessage());
    http_response_code(500);
    exit('Unable to export Work Master. Please verify the database table and column names.');
}

$filename = 'Project_Work_Master_' . $id . '_' . date('Ymd_His') . '.xls';

header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

echo "\xEF\xBB\xBF";
?>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
    th, td { border: 1px solid #333; padding: 6px; vertical-align: top; }
    th { background-color: #D9EAD3; font-weight: bold; text-align: center; }
    .main-title { background-color: #CFE2F3; font-size: 16px; text-align: center; font-weight: bold; }
    .section-title { background-color: #D9EAD3; font-weight: bold; font-size: 12px; }
    .label { font-weight: bold; }
</style>
</head>
<body>
<table>
    <tr><th colspan="4" class="main-title">Project-Wise Work Master Details</th></tr>
    <tr>
        <td class="label">Unique ID</td>
        <td><?= esc($master['unique_id'] ?? '') ?></td>
        <td class="label">Project Name</td>
        <td><?= esc($master['project_name'] ?? '-') ?></td>
    </tr>
    <tr>
        <td class="label">Organisation</td>
        <td><?= esc($master['organisation_name'] ?? '-') ?></td>
        <td class="label">Created By</td>
        <td><?= esc($createdByName ?: '-') ?></td>
    </tr>
    <tr>
        <td class="label">Created On</td>
        <td><?= esc($createdDate ?: '-') ?></td>
        <td class="label">Remark</td>
        <td><?= esc($master['remark'] ?? '-') ?></td>
    </tr>
</table>

<table>
    <tr><th colspan="5" class="section-title">Work Master Material Details</th></tr>
    <tr>
        <th>Sl. No.</th>
        <th>Material Name</th>
        <th>Alias</th>
        <th>HSN Code</th>
        <th>UOM</th>
    </tr>
    <?php if (!empty($materials)) { ?>
        <?php $sl = 1; foreach ($materials as $material) { ?>
            <tr>
                <td><?= $sl++ ?></td>
                <td><?= esc(($material['material_name'] ?? '') ?: ($material['alias'] ?? '')) ?></td>
                <td><?= esc($material['alias'] ?? '') ?></td>
                <td><?= esc($material['hsn_code'] ?? '') ?></td>
                <td><?= esc($material['uom'] ?? '') ?></td>
            </tr>
        <?php } ?>
    <?php } else { ?>
        <tr><td colspan="5">No material details found.</td></tr>
    <?php } ?>
</table>
</body>
</html>
