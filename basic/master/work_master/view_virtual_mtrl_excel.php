<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function esc($value)
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function employeeName($con, $employeeId)
{
    if (empty($employeeId)) {
        return '';
    }

    return trim(strip_tags(getAllemployeedetails($con, $employeeId)));
}

// Accept ID from the URL.
$id = isset($_GET['id'])
    ? (int)$_GET['id']
    : (int)($_GET['mtrl'] ?? 0);

if ($id <= 0) {
    exit('Invalid Work Master ID.');
}

try {

    // 1. Fetch Work Master Information.
    $stmt = $con->prepare("
        SELECT
            wm.*,
            p.pname AS project_name
        FROM prj_work_master wm
        LEFT JOIN prj_project p
            ON p.id = wm.project_id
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

    $unique_id = $master['unique_id'] ?? '';
    $project_name = $master['project_name'] ?? '';
    $project_id = $master['project_id'] ?? '';
    $created_by = $master['created_by'] ?? '';
    $created_on = $master['created_on'] ?? '';
    $status = (int)($master['status'] ?? 0);
    $origination = $master['origination'] ?? '';
    $remark = $master['remark'] ?? '';

    $created_by_name = employeeName($con, $created_by);

    $created_date = '';
    if ($created_on && strtotime($created_on) !== false) {
        $created_date = date('d-m-Y H:i:s', strtotime($created_on));
    }

    $status_names = [
        0 => 'Pending',
        1 => 'Approved',
        2 => 'Pending',
        3 => 'Recheck',
        4 => 'Hold',
        6 => 'Rejected'
    ];

    $status_text = $status_names[$status] ?? 'Unknown';


    // 2. Fetch Virtual Material Details.
    $materials = [];

    $stmt = $con->prepare("
        SELECT
            wm.id,
            wm.material_id,
            wm.alias,
            wm.hsn_code,
            wm.uom,
            pm.material_name
        FROM prj_work_material wm
        LEFT JOIN prj_material pm
            ON pm.id = wm.material_id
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


    // 3. Fetch Approval Trail.
    $history = [];

    $stmt = $con->prepare("
        SELECT
            id,
            work_master_id,
            `action`,
            status,
            remark,
            action_by,
            action_on
        FROM project_work_master_history
        WHERE work_master_id = ?
        ORDER BY action_on DESC, id DESC
    ");

    $stmt->bind_param('i', $id);
    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $history[] = $row;
    }

    $stmt->close();

} catch (Throwable $e) {
    error_log('Work Master Excel Error: ' . $e->getMessage());
    http_response_code(500);
    exit('Unable to export Excel. Please verify your database table and column names.');
}


// 4. Download Excel-compatible file.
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
    body {
        font-family: Arial, sans-serif;
        font-size: 11px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
    }

    th, td {
        border: 1px solid #333;
        padding: 6px;
        vertical-align: top;
    }

    th {
        background-color: #D9EAD3;
        font-weight: bold;
        text-align: center;
    }

    .main-title {
        background-color: #CFE2F3;
        font-size: 16px;
        text-align: center;
        font-weight: bold;
    }

    .section-title {
        background-color: #D9EAD3;
        font-weight: bold;
        font-size: 12px;
    }

    .label {
        font-weight: bold;
    }
</style>
</head>

<body>

<!-- WORK MASTER INFORMATION -->

<table>
    <tr>
        <th colspan="4" class="main-title">
            Project-Wise Work Master Details
        </th>
    </tr>

    <tr>
        <td class="label">Unique ID</td>
        <td><?= esc($unique_id) ?></td>

        <td class="label">Project Name</td>
        <td><?= esc($project_name) ?></td>
    </tr>

    <tr>
        <td class="label">Project ID</td>
        <td><?= esc($project_id) ?></td>

        <td class="label">Status</td>
        <td><?= esc($status_text) ?></td>
    </tr>

    <tr>
        <td class="label">Origination</td>
        <td><?= esc($origination) ?></td>
    </tr>

    <tr>
        <td class="label">Created By</td>
        <td><?= esc($created_by_name) ?></td>

        <td class="label">Created On</td>
        <td><?= esc($created_date) ?></td>
    </tr>

    <tr>
        <td class="label">Remark</td>
        <td colspan="3"><?= nl2br(esc($remark)) ?></td>
    </tr>
</table>


<!-- VIRTUAL MATERIAL DETAILS -->

<table>
    <tr>
        <th colspan="5" class="section-title">
            Virtual Material Details
        </th>
    </tr>

    <tr>
        <th>Sl. No.</th>
        <th>Material Name</th>
        <th>Alias</th>
        <th>HSN Code</th>
        <th>UOM</th>
    </tr>

    <?php if (!empty($materials)) { ?>

        <?php $sl = 1; ?>

        <?php foreach ($materials as $material) { ?>

            <tr>
                <td><?= $sl++ ?></td>

                <td>
                    <?= esc(
                        $material['material_name']
                        ?: ($material['alias'] ?? '')
                    ) ?>
                </td>

                <td><?= esc($material['alias'] ?? '') ?></td>

                <td><?= esc($material['hsn_code'] ?? '') ?></td>

                <td><?= esc($material['uom'] ?? '') ?></td>
            </tr>

        <?php } ?>

    <?php } else { ?>

        <tr>
            <td colspan="5">No material details found.</td>
        </tr>

    <?php } ?>
</table>


<!-- APPROVAL TRAIL -->

<table>
    <tr>
        <th colspan="7" class="section-title">
            Approval Trail
        </th>
    </tr>

    <tr>
        <th>Sl. No.</th>
        <th>Action</th>
        <th>Status</th>
        <th>Approved By</th>
        <th>Action Date &amp; Time</th>
        <th>Message</th>
    </tr>

    <?php if (!empty($history)) { ?>

        <?php $sl = 1; ?>

        <?php foreach ($history as $row) { ?>

            <?php
            $actionBy = $row['action_by'] ?? '';
            $actionOn = $row['action_on'] ?? '';

            $actionByName = employeeName($con, $actionBy);

            $actionDate = '';
            if ($actionOn && strtotime($actionOn) !== false) {
                $actionDate = date('d-m-Y H:i:s', strtotime($actionOn));
            }

            $historyStatus = (int)($row['status'] ?? 0);

            $historyStatusNames = [
                0 => 'Pending',
                1 => 'Approved',
                2 => 'Pending',
                3 => 'Recheck',
                4 => 'Hold',
                6 => 'Rejected'
            ];

            $historyStatusText =
                $historyStatusNames[$historyStatus]
                ?? ($row['status'] ?? '');
            ?>

            <tr>
                <td><?= $sl++ ?></td>

                <td><?= esc($row['action'] ?? '') ?></td>

                <td><?= esc($historyStatusText) ?></td>

                <td><?= esc($actionByName) ?></td>

                <td><?= esc($actionDate) ?></td>

                <td><?= esc($row['remark'] ?? '') ?></td>
            </tr>

        <?php } ?>

    <?php } else { ?>

        <tr>
            <td colspan="7">No approval history found.</td>
        </tr>

    <?php } ?>

</table>

</body>
</html>
