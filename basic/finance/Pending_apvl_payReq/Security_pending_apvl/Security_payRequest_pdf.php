<?php
require_once('security_payrequest_export.php');
require_once('../../../mpdf/mpdf/vendor/autoload.php');

$mpdf = new \Mpdf\Mpdf([
    'format' => 'A4-L',
    'default_font' => 'Arial',
    'default_font_size' => 9,
    'margin_left' => 8,
    'margin_right' => 8,
    'margin_top' => 12,
    'margin_bottom' => 12
]);

$html = '<h3 style="text-align:center">Security Payment Request</h3><table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse:collapse;font-family:Arial"><thead><tr bgcolor="#bce8f1">';
foreach (['Sl. No.', 'Request No', 'Organisation', 'Request By', 'Request Date', 'Request Amount', 'Head', 'Project Name', 'Sub-Project Name', 'Status', 'Status Details'] as $header) {
    $html .= '<th>' . htmlspecialchars($header, ENT_QUOTES, 'UTF-8') . '</th>';
}
$html .= '</tr></thead><tbody>';
foreach (securityExportRows($con) as $index => $row) {
    $html .= '<tr><td>' . ($index + 1) . '</td>';
    foreach ($row as $value) {
        $html .= '<td>' . htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8') . '</td>';
    }
    $html .= '</tr>';
}
$html .= '</tbody></table>';

$mpdf->SetHTMLFooter('{PAGENO}');
$mpdf->WriteHTML($html);
$mpdf->Output('Security Payrequest.pdf', 'D');
exit;
