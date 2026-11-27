<?php
require_once('security_payrequest_export_v2.php');
require_once('../../../mpdf/mpdf/vendor/autoload.php');
$mpdf = new \Mpdf\Mpdf(['format' => 'A4-L', 'default_font' => 'Arial', 'default_font_size' => 9, 'margin_left' => 8, 'margin_right' => 8, 'margin_top' => 12, 'margin_bottom' => 12]);
$headers = ['Sl. No.', 'Request No', 'Organisation', 'Request By', 'Request Date', 'Request Amount', 'Head', 'Project Name', 'Sub-Project Name', 'Status', 'Status Details'];
$html = '<h3 style="text-align:center">Security Payment Request</h3><table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse:collapse"><tr bgcolor="#bce8f1">';
foreach ($headers as $header) $html .= '<th>' . htmlspecialchars($header, ENT_QUOTES, 'UTF-8') . '</th>';
$html .= '</tr>';
foreach (securityExportRowsV2($con) as $number => $row) {
    $html .= '<tr><td>' . ($number + 1) . '</td>';
    foreach ($row as $value) $html .= '<td>' . htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '</tr>';
}
$html .= '</table>';
$mpdf->SetHTMLFooter('{PAGENO}');
$mpdf->WriteHTML($html);
$mpdf->Output('Security Payrequest.pdf', 'D');
