<?php
if (isset($_GET['action']) && $_GET['action'] == 'PanDownload') {
    $fileName = $_GET['file'] ?? ''; 
    $panName = $_GET['pan'] ?? 'Unknown';
    $locType = $_GET['loc'] ?? '';

    // FIX 1: Wrap the exit in braces so it only runs if the filename is empty
    if ($fileName == '') {
        die('Error: Attachment Not Present');
    }

    // NEW FIXED PATH
    if($locType =='1'){
        $filePath = $_SERVER['DOCUMENT_ROOT'] . '/basic/master/customer_attach/pan_attach/' . $fileName;
    }else if($locType =='2'){
        $filePath = $_SERVER['DOCUMENT_ROOT'] . '/basic/master/customer_attach/' . $fileName;
    }
     

    if (file_exists($filePath)) {
        // Clear buffers to prevent corrupted downloads
        if (ob_get_level()) {
            ob_end_clean();
        }

        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $newFileName = "PAN_" . $panName . "." . $extension;

        // Force Download Headers
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $newFileName . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));

        readfile($filePath);
        exit;
    } else {
        // This will now actually run if the file is missing
        die("Error: File not found on server. <br> PHP searched for: <b>" . $filePath . "</b>");
    }
} else {
    echo "Invalid Action";
}
?>