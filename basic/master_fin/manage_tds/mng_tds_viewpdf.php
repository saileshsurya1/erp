<?php
// ── Output buffering FIRST before anything else ──
ob_start();

// ── Log errors, don't display them (avoids corrupting PDF stream) ──
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once('../../auth.php');
require_once('../../config.php');

date_default_timezone_set("Asia/Kolkata");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    ob_end_clean();
    die('Invalid ID.');
}

// ── Fetch TDS record ──
$id_safe = mysqli_real_escape_string($con, $id);
$result = mysqli_query($con,
    "SELECT mt.*, fgs.subtypenm, me.fullname as created_by_name
     FROM   master_tds mt
     LEFT JOIN fin_grouping_subtype fgs ON mt.fin_grouping_subtype_id = fgs.id
     LEFT JOIN mstr_emp me ON mt.created_by = me.id
     WHERE  mt.id = '$id_safe'"
);


if (!$result || mysqli_num_rows($result) == 0) {
    ob_end_clean();
    die('Record not found.');
}
$row = mysqli_fetch_assoc($result);

// ── Map fields (matches view page exactly) ──
$subtypenm = !empty($row['subtypenm']) ? $row['subtypenm'] : 'N/A';
$status = $row['status'] == 1 ? 'Active' : 'Inactive';
$stage = !empty($row['stage']) ? $row['stage'] : 'N/A';
$created_by_name = !empty($row['created_by_name']) ? $row['created_by_name'] : 'Not Available';
$created_at = (!empty($row['created_at']) && $row['created_at'] != '0000-00-00 00:00:00')
             ? date('d-m-Y H:i:s', strtotime($row['created_at'])) : '-';
$attachment = !empty($row['attachment']) ? $row['attachment'] : 'No attachment';
$remarks = !empty($row['remarks']) ? $row['remarks'] : 'No remarks';

// ── Discard any stray output before mPDF writes headers ──
ob_end_clean();

// ── Load mPDF: supports both v5/v6 (mpdf.php) and v8 (Composer) ──
$mpdf_old_path = $_SERVER['DOCUMENT_ROOT'] . '/erp/mpdf/mpdf/mpdf.php';
$mpdf_v8_path = $_SERVER['DOCUMENT_ROOT'] . '/erp/vendor/autoload.php';

if (file_exists($mpdf_old_path)) {
    include_once($mpdf_old_path);
    $mpdf = new mPDF('c', 'A4-L', 10, 'Arial', 8, 8, 25, 12, 3, 3, 'L');
} elseif (file_exists($mpdf_v8_path)) {
    require_once($mpdf_v8_path);
    $mpdf = new \Mpdf\Mpdf([
        'mode'          => 'c',
        'format'        => 'A4-L',
        'font_size'     => 10,
        'default_font'  => 'dejavusans',
        'margin_left'   => 8,
        'margin_right'  => 8,
        'margin_top'    => 25,
        'margin_bottom' => 12,
        'margin_header' => 3,
        'margin_footer' => 3,
        'orientation'   => 'L',
    ]);
} else {
    die('mPDF library not found. Check the include path.');
}

// ── Header ──
$mpdf->SetHTMLHeader('
    <table width="100%">
        <tr>
            <td align="center" style="font-family:Arial; font-size:14px; font-weight:bold; color:green;">
                TDS Record Details
            </td>
        </tr>
    </table>
');

// ── Footer ──
$mpdf->SetHTMLFooter('
    <table width="100%">
        <tr>
            <td align="right" style="font-size:9px; color:#555;">
                Page {PAGENO} of {nbpg}
            </td>
        </tr>
    </table>
');

// ── Watermark (only if image exists) ──
$watermark_path = realpath('../../123.jpg');
if ($watermark_path && file_exists($watermark_path)) {
    $mpdf->SetWatermarkImage($watermark_path);
    $mpdf->showWatermarkImage   = true;
    $mpdf->watermarkImageAlpha  = 0.1;
    $mpdf->watermarkImgBehind   = true;
    $mpdf->watermarkImageSize   = 28;
}

// ── Build HTML ──
ob_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 10px; }
    table { border-collapse: collapse; width: 100%; margin-bottom: 10px; }
    th, td { padding: 5px 8px; text-align: left; vertical-align: middle; }

    .info-table { width: 100%; border: 1px solid #ccc; margin-bottom: 15px; }
    .info-table td { border: 1px solid #ddd; padding: 6px 10px; }
    .info-label { font-weight: bold; width: 160px; background-color: #f0f0f0; color: #333; }

    .category-header {
        background-color: #d3f3d6;
        color: #155724;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: bold;
        margin-top: 6px;
        margin-bottom: 4px;
        border-left: 4px solid #28a745;
    }

    .data-table { width: 100%; border: 1px solid #ccc; margin-bottom: 15px; }
    .data-table th {
        background-color: #28a745;
        color: #fff;
        border: 1px solid #1e7e34;
        padding: 6px 8px;
        font-size: 10px;
        text-align: center;
    }
    .data-table td { border: 1px solid #ddd; padding: 5px 8px; font-size: 10px; }
    .even-row { background-color: #f7f7f7; }
    .odd-row  { background-color: #ffffff; }
    .text-center { text-align: center; }
    .amount-value { color: #0000cc; font-weight: bold; }
</style>
</head>
<body>

<div class="category-header">Basic Details</div>
<table class="info-table">
    <tr>
        <td class="info-label">Sub Type Name :</td>
        <td><?php echo htmlspecialchars($subtypenm); ?></td>
        <td class="info-label">Status :</td>
        <td><?php echo htmlspecialchars($status); ?></td>
    </tr>
    <tr>
        <td class="info-label">Stage :</td>
        <td><?php echo htmlspecialchars($stage); ?></td>
        <td class="info-label">Created By :</td>
        <td><?php echo htmlspecialchars($created_by_name); ?></td>
    </tr>
    <tr>
        <td class="info-label">Created At :</td>
        <td><?php echo htmlspecialchars($created_at); ?></td>
        <td class="info-label">Attachment :</td>
        <td><?php echo htmlspecialchars($attachment); ?></td>
    </tr>
    <tr>
        <td class="info-label">Remarks :</td>
        <td colspan="3"><?php echo htmlspecialchars($remarks); ?></td>
    </tr>
</table>

</body>
</html>
<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('TDS_Record_' . $id . '.pdf', 'D');
exit;
?>
