<?php
function getBeneficiaryBySubtype($con, $lnkwith, $name, $act_status = null, $apv_status = null)
{
    $where = [];

    // Add active condition if exists
    if (!empty($act_status)) {
        $where[] = "$act_status = '1'";
    }

    // Add approval condition if exists
    if (!empty($apv_status)) {
        $where[] = "$apv_status = '1'";
    }

    $whereSql = '';
    if (!empty($where)) {
        $whereSql = "WHERE " . implode(" AND ", $where);
    }

    $sql = "SELECT id, $name AS name FROM `$lnkwith` $whereSql ORDER BY $name";
    $result = mysqli_query($con, $sql);

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}
function bulkBeneficiaryBySubtype($con, $lnkwith, $beneColumn_name, $act_status = null, $apv_status = null, $id, $beneName)
{

    $where = [];

    // ================= STATUS CHECK FIRST =================
    if (!empty($act_status)) {

        $statusQry = mysqli_query(
            $con,
            "SELECT $act_status AS status
             FROM $lnkwith
             WHERE id = '$id'
             LIMIT 1"
        );

        $statusRow = mysqli_fetch_assoc($statusQry);

        if ($statusRow) {

            $status = $statusRow['status'];

            // Tables having block + blacklist
            $bothTables = [
                'prj_supplier',
                'prj_vendor',
                'prj_transport',
                'prj_creditor'
            ];

            if (in_array($lnkwith, $bothTables)) {

                if ($status == 0) {
                    return "Blocked";
                }

                if ($status == 2) {
                    return "Blacklisted";
                }
            }

            // Customer table
            if ($lnkwith == 'fin_customers') {

                if ($status == 2) {
                    return "Blocked";
                }
            }
        }

        // Active check
        $where[] = "$act_status = '1'";
    }

    // ================= APPROVAL CHECK =================
    if (!empty($apv_status)) {
        $where[] = "$apv_status = '1'";
    }

    // ================= WHERE CONDITION =================
    $whereSql = '';

    if (!empty($where)) {
        $whereSql = ' AND ' . implode(' AND ', $where);
    }

    // ================= MAIN QUERY =================
    $sql = "SELECT $beneColumn_name FROM $lnkwith WHERE id = '$id' AND TRIM($beneColumn_name) = TRIM('$beneName') $whereSql LIMIT 1";

    $result = mysqli_query($con, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        return true;
    }

    return false;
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
function compressFile($source, $destination, $ext)
{
    $ext = strtolower($ext);

    if (!file_exists($source)) {
        return false;
    }

    // ✅ Allow only image types
    $allowedTypes = ['jpg', 'jpeg', 'png'];

    if (!in_array($ext, $allowedTypes)) {
        return $source; // ❌ Skip non-image files
    }

    $info = getimagesize($source);
    if (!$info) {
        return $source;
    }

    $finalPath = $destination;

    switch ($info['mime']) {

        case 'image/jpeg':
            $image = imagecreatefromjpeg($source);
            imagejpeg($image, $destination, 70); // compress quality 70%
            imagedestroy($image);
            break;

        case 'image/png':
            $png = imagecreatefrompng($source);

            // Convert PNG → JPG (remove transparency)
            $bg = imagecreatetruecolor(imagesx($png), imagesy($png));
            $white = imagecolorallocate($bg, 255, 255, 255);
            imagefill($bg, 0, 0, $white);
            imagecopy($bg, $png, 0, 0, 0, 0, imagesx($png), imagesy($png));

            // Save as JPG
            $finalPath = preg_replace('/\.png$/i', '.jpg', $destination);
            imagejpeg($bg, $finalPath, 70);

            imagedestroy($png);
            imagedestroy($bg);

            //  DELETE original PNG
            if (file_exists($source)) {
                unlink($source);
            }
            break;

        default:
            return $source;
    }

    return file_exists($finalPath) ? $finalPath : $source;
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
function getBeneficiary($con, $subtype_id, $beneficiary_nm)
{
    // Step 1: Get mapping
    $subtype_sql = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '$subtype_id'");

    $subtype_row = mysqli_fetch_object($subtype_sql);

    if (!$subtype_row) {
        return null;
    }

    $table  = $subtype_row->lnkwith;
    $column = $subtype_row->col_nm;

    // Step 2: Beneficiary Name 
    $sql = mysqli_query($con, "SELECT id, `$column` AS beneficiary_name FROM `$table` WHERE id = '$beneficiary_nm'");

    return mysqli_fetch_assoc($sql);
}
function showImage($file)
{
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

    if (!empty($file) && in_array($ext, ['jpg', 'jpeg', 'png'])) {
        return '<a href="images/' . $file . '" target="_blank">
                    <img src="images/' . $file . '" style="max-width:100px;height:60px;object-fit:cover;">
                </a>';
    } else {
        return 'Not Available';
    }
}

//for word wraping
function customWrap($text, $limit = 12)
{
    // Preserve HTML elements and wrap only text before the HTML tag
    if (preg_match('/^(.*?)(\s*<[^>]+>.*)$/s', $text, $matches)) {

        $plainText = trim($matches[1]);
        $htmlPart  = $matches[2];

        $words = explode(' ', $plainText);
        $lines = [];
        $currentLine = '';

        foreach ($words as $word) {
            if (strlen(trim($currentLine . ' ' . $word)) > $limit) {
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

        return implode('<br>', $lines) . $htmlPart;
    }

    // Normal text wrapping
    $words = explode(' ', $text);
    $lines = [];
    $currentLine = '';

    foreach ($words as $word) {
        if (strlen(trim($currentLine . ' ' . $word)) > $limit) {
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

// for htmlspecialchars
function safe($value)
{
    return !empty($value) ? htmlspecialchars($value) : 'Not Available';
}

function getMainTblData($con, $id)
{
    $sql  = mysqli_query($con, "SELECT apvl_status,stage_no FROM fin_beneficiary_virtual_accuntdtls WHERE id = '$id'");
    $data = mysqli_fetch_assoc($sql);
    return [$data['apvl_status'], $data['stage_no']];
}

/**
 * its uesd in form page , validation purpose
 * 
 * @param [type] $con
 * @param [type] $account_name
 * @param [type] $account_no
 * @return void
 */
function checkBankAccountExists($con, $account_name_id, $account_no)
{
    $query = mysqli_query($con, "SELECT id FROM fin_bankaccount WHERE id = '$account_name_id' AND accntnum = '$account_no'");

    if (mysqli_num_rows($query) > 0) {
        return true;
    }

    return false;
}