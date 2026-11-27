<?php 

require_once('../../config.php');

$id = $_GET['id'];
$sql_fetch = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`=" . $id);
$fetch = mysqli_fetch_object($sql_fetch);

    $path = "images/";
    $fullPath = $path.$fetch->bg_attch;

    if ($fd = fopen ($fullPath, "r")) {
        $fsize = filesize($fullPath);
        $path_parts = pathinfo($fullPath);
        $ext = strtolower($path_parts["extension"]);
        switch ($ext) {
            case "pdf":
                header("Content-type: application/pdf"); // add here more headers for diff. extensions
                header("Content-Disposition: attachment; filename=\"".$path_parts["basename"]."\""); // use 'attachment' to force a download.
                break;

            case "xlsx":
                header("Content-type: application/xlsx"); // add here more headers for diff. extensions
                header("Content-Disposition: attachment; filename=\"".$path_parts["basename"]."\""); // use 'attachment' to force a download.
                break;

            case "docx":
                header("Content-type: application/docx"); // add here more headers for diff. extensions
                header("Content-Disposition: attachment; filename=\"".$path_parts["basename"]."\""); // use 'attachment' to force a download.
                break;

            default;
                header("Content-type: application/octet-stream");
                header("Content-Disposition: filename=\"".$path_parts["basename"]."\"");
        }
        header("Content-length: $fsize");
        header("Cache-control: private"); // use this to open files directly.
        while(!feof($fd)) {
            $buffer = fread($fd, 2048);
            echo $buffer;
        }
    }
    fclose ($fd);
    exit;

?>