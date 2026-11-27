<?php
// ── Output buffering FIRST before anything else ──
ob_start();

// ── Log errors, don't display them (avoids corrupting PDF stream) ──
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// ── Safe session start (don't restart if auth.php already started it) ──
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

date_default_timezone_set("Asia/Kolkata");

$id      = isset($_GET['id'])      ? intval($_GET['id'])      : 0;
$pg_type = isset($_GET['pg_type']) ? $_GET['pg_type']         : '';

if ($id <= 0) {
    ob_end_clean();
    die('Invalid ID.');
}

// ── Fetch Transport Credit Limit record ──
$id_safe = mysqli_real_escape_string($con, $id);
$result  = mysqli_query($con,
    "SELECT x.*, e.transport_name, y.fullname
     FROM   fin_transport_credit_lmt x
     INNER JOIN prj_transport e ON e.id = x.transport_id
     INNER JOIN mstr_emp      y ON y.id = x.created_by
     WHERE  x.id = '$id_safe'"
);

if (!$result || mysqli_num_rows($result) == 0) {
    ob_end_clean();
    die('Record not found.');
}
$fetch = mysqli_fetch_object($result);

// ── Map fields (matches view page exactly) ──
$unique_id      = !empty($fetch->unique_id)             ? $fetch->unique_id             : '';
$transport_name = !empty($fetch->transport_name)        ? $fetch->transport_name        : '';

$from_Dt = ($fetch->fromdt && $fetch->fromdt != '0000-00-00')
           ? date('d-m-Y', strtotime($fetch->fromdt)) : '-';

$exp_dt  = ($fetch->exp_dt && $fetch->exp_dt != '0000-00-00')
           ? date('d-m-Y', strtotime($fetch->exp_dt)) : '-';

$req_amount       = !empty($fetch->trnsprt_crdt_lmt_amnt) ? $fetch->trnsprt_crdt_lmt_amnt : 0;
$req_amount_words = ($req_amount > 0) ? convertToIndianCurrency($req_amount) : '';

$msg        = !empty($fetch->msg)  ? $fetch->msg  : '';
$createdby  = !empty(getAllemployeedetails($con, $fetch->created_by))
              ? getAllemployeedetails($con, $fetch->created_by) : 'Not Available';
$created_on = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00')
              ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '-';

// ── Fetch approval history before closing output buffer ──
$history_rows = [];
$resqry       = mysqli_query($con,
    "SELECT * FROM fin_transport_credit_lmt_histry
     WHERE trnsprt_crdt_lmt_id = '$id_safe'
     ORDER BY id DESC"
);
if ($resqry) {
    while ($row = mysqli_fetch_object($resqry)) {
        $row->approver_name = !empty($row->approve_by)
                              ? getAllemployeedetails($con, $row->approve_by)
                              : 'Not Available';
        $history_rows[] = $row;
    }
}

// ── Discard any stray output before mPDF writes headers ──
ob_end_clean();

// ── Load mPDF: supports both v5/v6 (mpdf.php) and v8 (Composer) ──
$mpdf_old_path = '../../../mpdf/mpdf/mpdf.php';
$mpdf_v8_path  = '../../../vendor/autoload.php';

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
                Transport Credit Limit Request Details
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
$watermark_path = realpath('../../../123.jpg');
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
        <td class="info-label">Request No :</td>
        <td><?php echo htmlspecialchars($unique_id); ?></td>
        <td class="info-label">Transporter Name :</td>
        <td><?php echo htmlspecialchars($transport_name); ?></td>
    </tr>
    <tr>
        <td class="info-label">From Date :</td>
        <td><?php echo htmlspecialchars($from_Dt); ?></td>
        <td class="info-label">Expiry Date :</td>
        <td><?php echo htmlspecialchars($exp_dt); ?></td>
    </tr>
    <tr>
        <td class="info-label">Request Amount :</td>
        <td class="amount-value">Rs. <?php echo number_format($req_amount, 2); ?></td>
        <td class="info-label">Amount in Words :</td>
        <td class="amount-value"><?php echo htmlspecialchars($req_amount_words); ?></td>
    </tr>
    <tr>
        <td class="info-label">Created On :</td>
        <td><?php echo htmlspecialchars($created_on); ?></td>
        <td class="info-label">Created By :</td>
        <td><?php echo htmlspecialchars($createdby); ?></td>
    </tr>
    <tr>
        <td class="info-label">Message :</td>
        <td colspan="3"><?php echo htmlspecialchars($msg); ?></td>
    </tr>
</table>

<div class="category-header">Approval Trail</div>
<table class="data-table">
    <thead>
        <tr>
            <th style="width:35px;">Sl. No</th>
            <th style="width:80px;">Status</th>
            <th style="width:130px;">Action By</th>
            <th style="width:110px;">Date</th>
            <th>Message</th>
            <th style="width:100px;">IP Address</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($history_rows)): ?>
            <tr><td colspan="6" class="text-center">No record found</td></tr>
        <?php else: ?>
            <?php foreach ($history_rows as $i => $row): ?>
                <?php
                $act_date  = (!empty($row->created_on) && $row->created_on != '0000-00-00 00:00:00')
                             ? date('d-m-Y H:i:s', strtotime($row->created_on)) : 'NA';
                $row_class = ($i % 2 === 0) ? 'even-row' : 'odd-row';
                ?>
                <tr class="<?php echo $row_class; ?>">
                    <td class="text-center"><?php echo ($i + 1); ?></td>
                    <td><?php echo htmlspecialchars($row->remark); ?></td>
                    <td><?php echo htmlspecialchars($row->approver_name); ?></td>
                    <td><?php echo $act_date; ?></td>
                    <td><?php echo htmlspecialchars($row->message); ?></td>
                    <td><?php echo htmlspecialchars($row->ip_address); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Transport_Credit_Limit_' . $id . '.pdf', 'D');
exit;
?>