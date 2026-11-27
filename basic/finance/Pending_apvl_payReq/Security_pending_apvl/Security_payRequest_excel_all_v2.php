<?php
require_once('security_payrequest_export_v2.php');
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="Security Payrequest All.csv"');
$file = fopen('php://output', 'w');
fputcsv($file, ['Sl. No.', 'Request No', 'Organisation', 'Request By', 'Request Date', 'Request Amount', 'Head', 'Project Name', 'Sub-Project Name', 'Status', 'Status Details']);
foreach (securityExportRowsV2($con) as $number => $row) fputcsv($file, array_merge([$number + 1], $row));
fclose($file);
