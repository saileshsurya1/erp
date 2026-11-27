<?php
// Get Beneficiary by Account Number // fetch_beneficiary.php
function getBeneficiaryByAccountNumberId($con, $accountnm_id)
{
    $main_sql = mysqli_query($con, "SELECT subtype , beneficiary_nm FROM fin_beneficiary_accuntdtls WHERE id = '$accountnm_id'");
    if (!$main_sql || mysqli_num_rows($main_sql) == 0) {
        return null;
    }
    $sql_obj = mysqli_fetch_object($main_sql);

    $sub_sql = mysqli_query($con, "SELECT subtypenm, lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '$sql_obj->subtype'");
    if (!$sub_sql || mysqli_num_rows($sub_sql) == 0) {
        return null;
    }
    $sub_sql_obj  = mysqli_fetch_object($sub_sql);

    $sub_sub_sql = mysqli_query($con, "SELECT `$sub_sql_obj->col_nm` AS beneficiary_nm FROM `$sub_sql_obj->lnkwith` WHERE id = '$sql_obj->beneficiary_nm'");
    if (!$sub_sub_sql || mysqli_num_rows($sub_sub_sql) == 0) {
        return null;
    }
    $sub_sub_obj = mysqli_fetch_object($sub_sub_sql);

    return [
        "beneficiary_nm" => $sub_sub_obj->beneficiary_nm,
        "subtype" => $sub_sql_obj->subtypenm
    ];
}

// Get Beneficiary by Account Number //add_statement_mapping.php
function getBeneficiaryByAccountNumber($con, $accountnm)
{
    $accountnm = mysqli_real_escape_string($con, $accountnm ?? '');

    // Get beneficiary account details
    $main_sql = mysqli_query($con, "SELECT subtype, beneficiary_nm FROM fin_beneficiary_accuntdtls WHERE account_no = '$accountnm' LIMIT 1");

    if (!$main_sql || mysqli_num_rows($main_sql) == 0) {
        return null;
    }

    $sql_obj = mysqli_fetch_object($main_sql);

    // Get linked table and column
    $sub_sql = mysqli_query($con, "SELECT subtypenm, lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '$sql_obj->subtype' LIMIT 1");

    if (!$sub_sql || mysqli_num_rows($sub_sql) == 0) {
        return null;
    }

    $sub_sql_obj = mysqli_fetch_object($sub_sql);

    // Prevent SQL injection through table/column names
    $table  = preg_replace('/[^a-zA-Z0-9_]/', '', $sub_sql_obj->lnkwith);
    $column = preg_replace('/[^a-zA-Z0-9_]/', '', $sub_sql_obj->col_nm);

    // Get beneficiary name
    $sub_sub_sql = mysqli_query($con, "SELECT `$column` AS beneficiary_name FROM `$table` WHERE id = '$sql_obj->beneficiary_nm' LIMIT 1");

    if (!$sub_sub_sql || mysqli_num_rows($sub_sub_sql) == 0) {
        return null;
    }

    $sub_sub_obj = mysqli_fetch_object($sub_sub_sql);

    return [
        "bene_nm" => $sub_sub_obj->beneficiary_name,
        "subtype" => $sub_sql_obj->subtypenm
    ];
}

// Get Account Number by id From beneficiary
function checkAccountNum($con, $value1, $value2)
{
    $query  = mysqli_query($con, "SELECT id FROM fin_beneficiary_accuntdtls WHERE subtype = '$value1' AND account_no = '$value2'");
    $result = mysqli_fetch_object($query);
    return $result ? $result->id : null;
}

// for htmlspecialchars
function safe($value)
{
    return !empty($value) ? htmlspecialchars($value) : 'Not Available';
}

// Get User IP Address
function getUserIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

//Its Check the file type and extension and return the file name after upload and compression
function processFile($file, $prefix, $uploadPath, $allowedExt, $allowedMime)
{
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExt)) {
        throw new Exception("Invalid file extension");
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowedMime)) {
        throw new Exception("Invalid file type");
    }

    $fileName = uniqid($prefix, true) . '.' . $ext;
    $dest     = $uploadPath . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new Exception("File upload failed");
    }

    $compressed = compressFile($dest, $dest, $ext);
    if ($compressed === false) {
        unlink($dest);
        throw new Exception("File compression failed");
    }

    return basename($compressed);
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
// Get prject and subproject 
function getPrjSubprj($con, $empid)
{
    $sql = mysqli_query($con, "SELECT x.org_nm, x.prj_id, x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id WHERE x.ref_id = 0 AND y.status = '1' AND y.id = '$empid' UNION SELECT x.org_nm, x.prj_id, x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id WHERE x.ref_id <> 0 AND y.status = '1' AND y.id = '$empid'");
    if ($sql && mysqli_num_rows($sql) > 0) {
        $row = mysqli_fetch_assoc($sql);
        return [$row['org_nm'], $row['prj_id'], $row['subprj_id']];
    }
}

function stmtBeneAccunt($con, $val)
{
    $sql = mysqli_query($con, "SELECT stmt_benenm,stmt_accunt_num FROM `fin_coll_stmt_map_hstry` WHERE parent_id = '$val' ORDER BY id LIMIT 1");
    if ($sql && mysqli_num_rows($sql) > 0) {
        return mysqli_fetch_assoc($sql);
    }
    return null;
}

// For Wrapping The Values In List
function customWrap($text, $limit = 15)
{
    $text  = strip_tags($text);
    $words = explode(' ', $text);
    $lines       = [];
    $currentLine = '';
    foreach ($words as $word) {
        if (strlen($currentLine . ' ' . $word) > $limit) {
            if (!empty($currentLine)) {
                $lines[] = trim($currentLine);
            }
            $currentLine = $word;
        } else {
            $currentLine .= ' ' . $word;
        }
    }
    if (!empty($currentLine)) {
        $lines[] = trim($currentLine);
    }

    return implode('<br>', $lines);
}