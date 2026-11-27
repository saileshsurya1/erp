<?php
require_once('security_payrequest_export.php');

$filename = 'Security Payrequest.csv';
header('Content-Description: File Transfer');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Type: text/csv; charset=UTF-8');

$headers = ['Sl. No.', 'Request No', 'Organisation', 'Request By', 'Request Date', 'Request Amount', 'Head', 'Project Name', 'Sub-Project Name', 'Status', 'Status Details'];
$file = fopen('php://output', 'w');
fputcsv($file, $headers);
foreach (securityExportRows($con) as $index => $row) {
    fputcsv($file, array_merge([$index + 1], array_values($row)));
}
fclose($file);
exit;
