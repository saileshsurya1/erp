<?php
ob_start();

require_once('../../auth.php');
require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');
require_once('../../mpdf/mpdf/vendor/autoload.php');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function esc($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$sessionid = (int)$_SESSION['ERP_SESS_ID'];

$id = 0;

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
} elseif (isset($_GET['mtrl'])) {
    // Support the old parameter name if an existing link uses it.
    $id = (int) $_GET['mtrl'];
}

if ($id <= 0) {
    exit('Invalid work master ID. Please pass a valid ID in the URL.');
}

// Initialize PDF
$mpdf = new \Mpdf\Mpdf([
    'mode' => 'c',
    'format' => 'A4',
    'default_font_size' => 11,
    'default_font' => 'Arial',
    'margin_left' => 10,
    'margin_right' => 10,
    'margin_top' => 20,
    'margin_bottom' => 15,
    'margin_header' => 5,
    'margin_footer' => 5,
    'orientation' => 'P'
]);

$mpdf->SetHTMLHeader('
    <div style="text-align:center;">
        <h2 style="font-size:16px;">Project-Wise Work Master Details</h2>
    </div>
');

$mpdf->SetFooter('{PAGENO}');

// Fetch work master
$stmt = mysqli_prepare(
    $con,
    "SELECT *
     FROM prj_work_master
     WHERE id = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$master = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$master) {
    exit('Work master record not found.');
}

$unique_id = $master['unique_id'] ?? '';
$project_id = $master['project_id'] ?? '';
$created_by = $master['created_by'] ?? '';
$created_on = $master['created_on'] ?? '';
$origination = $master['origination'] ?? '';
$remark = $master['remark'] ?? '';

$created_by_name = ($created_by !== '')
    ? getAllemployeedetails($con, $created_by)
    : '';

$status_names = [
    0 => 'Pending',
    1 => 'Approved',
    2 => 'Rejected',
    3 => 'Recheck',
    4 => 'Hold',
    6 => 'Rejected'
];

$status_text = $status_names[(int)$status] ?? 'Unknown';

$created_date = ($created_on !== '')
    ? date('d-m-Y H:i:s', strtotime($created_on))
    : '';

// Fetch work materials
$materials = [];

$stmt = mysqli_prepare(
    $con,
    "SELECT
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
     ORDER BY wm.id ASC"
);

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$material_result = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($material_result)) {
    $materials[] = $row;
}

mysqli_stmt_close($stmt);

// Fetch approval history
$history = [];

$stmt = mysqli_prepare(
    $con,
    "SELECT
        id,
        work_master_id,
        `action`,
        status,
        remark,
        action_by,
        action_on
     FROM project_work_master_history
     WHERE work_master_id = ?
     ORDER BY action_on DESC, id DESC"
);

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$history_result = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($history_result)) {
    $history[] = $row;
}

mysqli_stmt_close($stmt);
?>

<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 11px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-family: Arial, sans-serif;
    }

    th, td {
        border: 1px solid #333;
        padding: 6px;
        font-size: 10px;
        vertical-align: top;
    }

    th {
        background-color: #e8e8e8;
        font-weight: bold;
    }

    .section-title {
        background-color: #d9ead3;
        font-size: 12px;
        font-weight: bold;
        padding: 7px;
        margin-top: 12px;
        margin-bottom: 0;
        border: 1px solid #333;
    }

    .label {
        font-weight: bold;
    }
</style>

<h3>Work Master Information</h3>

<table>
    <tr>
        <td width="50%">
            <span class="label">Unique ID:</span>
            <?php echo esc($unique_id); ?>
        </td>
        <td width="50%">
            <span class="label">Project ID:</span>
            <?php echo esc($project_id); ?>
        </td>
    </tr>

    <tr>
        
    </tr>

    <tr>
        <td>
            <span class="label">Origination:</span>
            <?php echo esc($origination); ?>
        </td>
        <td>
            <span class="label">Created On:</span>
            <?php echo esc($created_date); ?>
        </td>
    </tr>

    <tr>
        <td colspan="2">
            <span class="label">Created By:</span>
            <?php
            // This helper returns the employee details HTML,
            // including the Active Employee label when applicable.
            echo $created_by_name;
            ?>
        </td>
    </tr>

    <tr>
        <td colspan="2">
            <span class="label">Remark:</span>
            <?php echo nl2br(esc($remark)); ?>
        </td>
    </tr>
</table>

<div class="section-title">Virtual Material Details</div>

<table>
    <thead>
        <tr>
            <th width="8%">Sl. No.</th>
            <th width="32%">Material Name</th>
            <th width="22%">Alias</th>
            <th width="20%">HSN Code</th>
            <th width="18%">UOM</th>
        </tr>
    </thead>

    <tbody>
        <?php if (count($materials) > 0) { ?>
            <?php $sl = 1; ?>

            <?php foreach ($materials as $material) { ?>
                <tr>
                    <td><?php echo $sl++; ?></td>
                    <td>
                        <?php
                        $material_name = !empty($material['material_name'])
                            ? $material['material_name']
                            : ($material['alias'] ?? '');

                        echo esc($material_name);
                        ?>
                    </td>
                    <td><?php echo esc($material['alias'] ?? ''); ?></td>
                    <td><?php echo esc($material['hsn_code'] ?? ''); ?></td>
                    <td><?php echo esc($material['uom'] ?? ''); ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="5" style="text-align:center;">
                    No material details found.
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<div class="section-title">Approval Trail</div>

<table>
    <thead>
        <tr>
            <th width="7%">Sl. No.</th>
            <th width="15%">Action</th>
            <th width="12%">Status</th>
            <th width="25%">Approved By</th>
            <th width="16%">Action Date &amp; Time</th>
            <th width="15%">Message</th>
        </tr>
    </thead>

    <tbody>
        <?php if (count($history) > 0) { ?>
            <?php $sl = 1; ?>

            <?php foreach ($history as $history_row) { ?>
                <?php
                $action_by = $history_row['action_by'] ?? '';
                $action_on = $history_row['action_on'] ?? '';

                $action_by_name = ($action_by !== '')
                    ? getAllemployeedetails($con, $action_by)
                    : '';

                $action_date = ($action_on !== '')
                    ? date('d-m-Y H:i:s', strtotime($action_on))
                    : '';
                ?>

                <tr>
                    <td><?php echo $sl++; ?></td>
                    <td><?php echo esc($history_row['action'] ?? ''); ?></td>
                    <td><?php echo esc($history_row['status'] ?? ''); ?></td>
                    <td><?php echo $action_by_name; ?></td>
                    <td><?php echo esc($action_date); ?></td>
                    <td><?php echo esc($history_row['remark'] ?? ''); ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="7" style="text-align:center;">
                    No approval history found.
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php
$html = ob_get_clean();

$mpdf->WriteHTML($html);
$mpdf->Output('Project_Work_Master_' . $id . '.pdf', 'D');
exit;
?>
