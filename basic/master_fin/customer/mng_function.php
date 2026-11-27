<?php 
function checkcustomercount($con,$sessionid,$status){
	$apprvdcount = mysqli_query($con, "SELECT x.`id`, x.`prmcontnm`, x.`companynm`, x.`workph`, x.`gsttreat`, x.`gstin`, x.`created_by`, x.`created_on`, x.`cust_status`, x.`stage_no`, x.`status`,y.`subtypenm`,z.`fullname` FROM `fin_customers` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`cust_status`='".$status."' AND x.`created_by`= '" .$sessionid. "' ORDER BY x.`id` ASC ");
    $apprvcount = mysqli_num_rows($apprvdcount);
    return $apprvcount;
}

function checkcustomerholdcount($con,$sessionid,$status){
	$holdcount = mysqli_query($con, "SELECT a.id, d.id, s.id, e.fullname as raiser, emp.fullname as approver 
    FROM fin_customers as a 
    LEFT JOIN fin_customers_history_details as d on a.id = d.fin_cust_id 
    LEFT JOIN fin_grouping_subtype as s on a.group_subtype = s.id 
    LEFT JOIN mstr_emp as e on e.id = a.created_by 
    LEFT JOIN mstr_emp as emp on emp.id = d.created_by 
    WHERE a.cust_status = '".$status."' AND d.created_by ='" . $sessionid . "' GROUP BY a.`id` ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}
function allcount($con){
	$detailscount = mysqli_query($con, "SELECT x.`id`, x.`prmcontnm`, x.`companynm`, x.`workph`, x.`gsttreat`, x.`gstin`, x.`created_by`, x.`created_on`, x.`cust_status`, x.`stage_no`, x.`status`,y.`subtypenm`,z.`fullname` FROM `fin_customers` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' ORDER BY x.`id` ASC ");
    $allcount = mysqli_num_rows($detailscount);
    return $allcount;
}
function getStateName($con, $stid)
{
    $splyqr = mysqli_query($con, "SELECT `id`,`sname` FROM `prj_state` WHERE `id`='$stid'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->sname;
}


//Add file upload & validation function by Alok-------------
/*function uploadCustomerAttachment($file, $uploadDir, $allowedExtensions)
{
    $result = array(
        'status'   => false,
        'filename' => '',
        'error'    => ''
    );

    if (!isset($file) || !is_array($file)) {
        $result['error'] = 'Please select a file.';
        return $result;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $result['error'] = 'File upload failed.';
        return $result;
    }

    // Check file size - Maximum 1024 KB
    $maxSize = 1024 * 1024;

    if ($file['size'] > $maxSize) {
        $result['error'] = 'File size must not exceed 1 MB.';
        return $result;
    }
    // Get extension
    $extension = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    // Check allowed extension
    if (!in_array($extension, $allowedExtensions)) {
        $result['error'] = 'Invalid file format.';
        return $result;
    }

    // 6. Check actual file MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowedMimeTypes = array(
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'pdf'  => 'application/pdf'
    );

    if (
        !isset($allowedMimeTypes[$extension]) ||
        $mimeType !== $allowedMimeTypes[$extension]
    ) {
        $result['error'] = 'Invalid file type.';
        return $result;
    }

    // 7. Check upload directory
    if (!is_dir($uploadDir) || !is_writable($uploadDir)) {
        $result['error'] = 'Upload directory is not available.';
        return $result;
    }

    // 8. Generate new  filename
    $newFileName = time() . rand(1000, 9999) . '.' . $extension;

    $destination = rtrim($uploadDir, '/\\') .
                   DIRECTORY_SEPARATOR .
                   $newFileName;

    // 9. Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        $result['error'] = 'Unable to save the uploaded file.';
        return $result;
    }

    // 10. Success
    $result['status']   = true;
    $result['filename'] = $newFileName;

    return $result;
}*/

function uploadCustomerAttachment($file, $uploadDir, $allowedExtensions)
{
    $result = array(
        'status'   => false,
        'filename' => '',
        'error'    => ''
    );

    if (!isset($file) || !is_array($file)) {
        $result['error'] = 'Please select a file.';
        return $result;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $result['error'] = 'File upload failed.';
        return $result;
    }

    // Get extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    // Check allowed extension
    if (!in_array($extension, $allowedExtensions)) {
        $result['error'] = 'Invalid file format.';
        return $result;
    }

    // Check actual file MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowedMimeTypes = array(
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'pdf'  => 'application/pdf'
    );

    if (!isset($allowedMimeTypes[$extension]) || $mimeType !== $allowedMimeTypes[$extension]) {
        $result['error'] = 'Invalid file type.';
        return $result;
    }

    // Check upload directory
    if (!is_dir($uploadDir) || !is_writable($uploadDir)) {
        $result['error'] = 'Upload directory is not available.';
        return $result;
    }

    // Maximum size - 3 MB
    $maxSize   = 3 * 1024 * 1024;
    $uploadFile = $file['tmp_name'];

    // Compress image/PDF if greater than 3 MB
    if ($file['size'] > $maxSize && in_array($extension, array('jpg', 'jpeg', 'png'))) {
        $uploadFile = compressCustomerFile($file);

        if ($uploadFile === false) {
            $result['error'] = 'File could not be compressed.';
            return $result;
        }
    }

    // Generate new filename
    $newFileName = time() . rand(1000, 9999) . '.' . $extension;
    $destination = rtrim($uploadDir, '/\\') . DIRECTORY_SEPARATOR . $newFileName;

    // Save compressed file
    if ($uploadFile !== $file['tmp_name']) {
        if (!copy($uploadFile, $destination)) {
            $result['error'] = 'Unable to save the uploaded file.';

            if (file_exists($uploadFile)) {
                unlink($uploadFile);
            }

            return $result;
        }

        if (file_exists($uploadFile)) {
            unlink($uploadFile);
        }
    } else {
        // Save original uploaded file
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $result['error'] = 'Unable to save the uploaded file.';
            return $result;
        }
    }

    // Success
    $result['status']   = true;
    $result['filename'] = $newFileName;

    return $result;
}


// Compress image/PDF
function compressCustomerFile($file)
{
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, array('jpg', 'jpeg', 'png'))) {
        return $file['tmp_name'];
    }

    // Check GD
    if (!function_exists('imagecreatefromjpeg') || !function_exists('imagecreatefrompng')) {
        return false;
    }

    // Create image
    if ($extension == 'jpg' || $extension == 'jpeg') {
        $image = imagecreatefromjpeg($file['tmp_name']);
    } else {
        $image = imagecreatefrompng($file['tmp_name']);
    }

    if (!$image) {
        return false;
    }

    $width  = imagesx($image);
    $height = imagesy($image);

    // Resize large images
    $maxDimension = 2000;

    if ($width > $maxDimension || $height > $maxDimension) {
        if ($width > $height) {
            $newWidth  = $maxDimension;
            $newHeight = intval(($height / $width) * $maxDimension);
        } else {
            $newHeight = $maxDimension;
            $newWidth  = intval(($width / $height) * $maxDimension);
        }
    } else {
        $newWidth  = $width;
        $newHeight = $height;
    }

    // Create new image
    $newImage = imagecreatetruecolor($newWidth, $newHeight);

    // Preserve PNG transparency
    if ($extension == 'png') {
        imagealphablending($newImage, false);
        imagesavealpha($newImage, true);
    }

    // Resize image
    imagecopyresampled($newImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    // Temporary compressed file
    $compressedFile = tempnam(sys_get_temp_dir(), 'customer_');

    // JPG / JPEG compression
    if ($extension == 'jpg' || $extension == 'jpeg') {
        imagejpeg($newImage, $compressedFile, 70);
    } else {
        // PNG compression
        imagepng($newImage, $compressedFile, 9);
    }

    imagedestroy($image);
    imagedestroy($newImage);

    // Return compressed image
    if (file_exists($compressedFile) && filesize($compressedFile) > 0) {
        return $compressedFile;
    }

    if (file_exists($compressedFile)) {
        unlink($compressedFile);
    }

    return false;
}
//Add file upload & validation by Alok-------------