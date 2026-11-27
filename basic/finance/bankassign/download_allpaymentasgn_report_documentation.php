<?php

$file = "documents/Request_Wise_Report_User_Manual.docx";

if (file_exists($file)) {
    header("Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document");
    header("Content-Disposition: attachment; filename=\"Request_Wise_Report_User_Manual.docx\"");
    header("Content-Length: " . filesize($file));
    readfile($file);
    exit;
}

echo "File not found.";
?>