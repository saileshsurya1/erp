<?php
require_once('../../auth.php');
require_once('../../config.php');


// allow only your session
if ($_SESSION['ERP_SESS_ID'] != 664) {
    die("Unauthorized access");
}

$basePath = __DIR__ . "/";  // JournalExpense folder
$filename = basename($_GET['file']); // secure filename
$filePath = $basePath . $filename;

if (!file_exists($filePath)) {
    die("File not found");
}



header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: must-revalidate');
header('Pragma: public');

readfile($filePath);
exit;
