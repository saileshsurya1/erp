<?php
ob_start();

require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
require_once('../../mpdf/mpdf/vendor/autoload.php');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function esc($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_GET['mtrl'] ?? 0);

if ($id <= 0) {
    exit('Invalid Work Master ID. Please pass a valid ID in the URL.');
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

    $createdByName = '';
    if (!empty($master['created_by'])) {
        $createdByName = trim(strip_tags(getAllemployeedetails($con, $master['created_by'])));
    }

    $createdDate = '';
    if (!empty($master['created_on']) && strtotime($master['created_on']) !== false) {
        $createdDate = date('d-m-Y H:i:s', strtotime($master['created_on']));
    }

    // Material details for this Work Master
    $materials = [];
    $stmt = $con->prepare("
        SELECT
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
    error_log('Work Master PDF Error: ' . $e->getMessage());
    http_response_code(500);
    exit('Unable to generate Work Master PDF. Please verify the database table and column names.');
}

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

$mpdf->SetHTMLHeader('<div style="text-align:center;"><h2 style="font-size:16px;">Project-Wise Work Master Details</h2></div>');
$mpdf->SetFooter('{PAGENO}');
?>
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; }
    table { width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; }
    th, td { border: 1px solid #333; padding: 6px; font-size: 10px; vertical-align: top; }
    th { background-color: #e8e8e8; font-weight: bold; }
    .section-title { background-color: #d9ead3; font-size: 12px; font-weight: bold; padding: 7px; margin-top: 12px; margin-bottom: 0; border: 1px solid #333; }
    .label { font-weight: bold; }
</style>

<h3>Work Master Information</h3>
<table>
    <tr>
        <td width="20%"><span class="label">Unique ID:</span></td>
        <td width="30%"><?= esc($master['unique_id'] ?? '') ?></td>
        <td width="20%"><span class="label">Project Name:</span></td>
        <td width="30%"><?= esc($master['project_name'] ?? '-') ?></td>
    </tr>
    <tr>
        <td><span class="label">Organisation:</span></td>
        <td><?= esc($master['organisation_name'] ?? '-') ?></td>
        <td><span class="label">Created By:</span></td>
        <td><?= esc($createdByName ?: '-') ?></td>
    </tr>
    <tr>
        <td><span class="label">Created On:</span></td>
        <td><?= esc($createdDate ?: '-') ?></td>
        <td><span class="label">Remark:</span></td>
        <td><?= nl2br(esc($master['remark'] ?? '-')) ?></td>
    </tr>
</table>

<div class="section-title">Work Master Material Details</div>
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
            <tr><td colspan="5" style="text-align:center;">No material details found.</td></tr>
        <?php } ?>
    </tbody>
</table>
<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Project_Work_Master_' . $id . '.pdf', 'D');
exit;
?>
