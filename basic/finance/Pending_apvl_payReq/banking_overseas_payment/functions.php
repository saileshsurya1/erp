<?php
function getPaymentApprovers($con)
{
    $sql = mysqli_query($con, "SELECT first_approver, sec_approver, third_approver, repayment_apprv FROM fin_payment_reqst_aprv WHERE id = '1'");

    if (!$sql) {
        return false;
    }

    $data = mysqli_fetch_assoc($sql);

    return [
        'first_approver'  => $data['first_approver'],
        'sec_approver'    => $data['sec_approver'],
        'third_approver'  => $data['third_approver'],
        'repayment_apprv' => $data['repayment_apprv']
    ];
}
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}
function formatDateTime($datetime, $format)
{
    if (empty($datetime) || $datetime === '0000-00-00 00:00:00' || $datetime === '0000-00-00') {
        return 'Not Available';
    }

    return date($format, strtotime($datetime));
}

// Compress image files (jpg, jpeg, png) and convert png to jpg
function compressFile(string $source, string $destination, string $ext): string
{
    $ext = strtolower($ext);

    if (!file_exists($source)) {
        throw new Exception("Source file does not exist.");
    }

    // Allow only supported image types
    $allowedTypes = ['jpg', 'jpeg', 'png'];

    if (!in_array($ext, $allowedTypes, true)) {
        return $source; // Skip non-image files
    }

    $info = @getimagesize($source);

    if ($info === false) {
        throw new Exception("Unable to read image information.");
    }

    if (!extension_loaded('gd')) {
        throw new Exception("GD extension is not enabled.");
    }

    if (!is_writable(dirname($destination))) {
        throw new Exception("Destination folder is not writable.");
    }

    $finalPath = $destination;

    switch ($info['mime']) {

        case 'image/jpeg':

            $image = @imagecreatefromjpeg($source);

            if ($image === false) {
                throw new Exception("Unable to create JPEG image.");
            }

            if (!imagejpeg($image, $destination, 70)) {
                imagedestroy($image);
                throw new Exception("Unable to save compressed JPEG image.");
            }

            imagedestroy($image);
            break;

        case 'image/png':

            $png = @imagecreatefrompng($source);

            if ($png === false) {
                throw new Exception("Unable to create PNG image.");
            }

            $width  = imagesx($png);
            $height = imagesy($png);

            $bg = imagecreatetruecolor($width, $height);

            if ($bg === false) {
                imagedestroy($png);
                throw new Exception("Unable to create image canvas.");
            }

            // White background
            $white = imagecolorallocate($bg, 255, 255, 255);
            imagefill($bg, 0, 0, $white);

            imagecopy($bg, $png, 0, 0, 0, 0, $width, $height);

            $finalPath = preg_replace('/\.png$/i', '.jpg', $destination);

            if (!imagejpeg($bg, $finalPath, 70)) {
                imagedestroy($png);
                imagedestroy($bg);
                throw new Exception("Unable to save converted JPG image.");
            }

            imagedestroy($png);
            imagedestroy($bg);

            if (file_exists($source)) {
                unlink($source);
            }

            break;

        default:
            throw new Exception("Unsupported image MIME type: " . $info['mime']);
    }

    if (!file_exists($finalPath)) {
        throw new Exception("Compressed file was not created.");
    }

    return $finalPath;
}