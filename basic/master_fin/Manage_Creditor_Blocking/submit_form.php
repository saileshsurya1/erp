<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once('../../config.php');
include_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
$response = [];

// For Insert Page
if (!empty($_POST['action']) && $_POST['action'] == 'submit') {
    $type    = $_POST['type'];
    $subtype_id  = $_POST['subtype_id'];
    $creditor    = $_POST['creditor'];
    $msg         = $_POST['msg'];
    $creayed_by  = $_POST['created_by'];
    $created_on  = date('Y-m-d H:i:s');
    list($org_id, $prj_id, $subprj_id) = getPrjSubprj($con, $creayed_by);

    if (!empty($_FILES['attmt']['name'])) {
        $fileTmp  = $_FILES['attmt']['tmp_name'];
        $fileName = $_FILES['attmt']['name'];

        $ext         = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $uniqId      = uniqid("file_", true) . '.' . $ext;
        $uploadPath  = __DIR__ . '/uploads/';
        $destination = $uploadPath . $uniqId;

        if (move_uploaded_file($fileTmp, $destination)) {
            $compressedFile = compressFile($destination, $destination, $ext);
            $attachment = basename($compressedFile);
        }
    }

    mysqli_begin_transaction($con);
    try {
        $main_query = mysqli_query($con, "INSERT INTO `fin_creditor_blocking` (`type`,`blk_unblk_type`,`parent_id`,`org_id`,`prj_id`,`subprj_id`,`attmt`,`apv_status`,`stage_no`,`created_by`,`created_on`) VALUES ('$subtype_id','$type','$creditor','$org_id','$prj_id','$subprj_id','$attachment','0','0','$creayed_by','$created_on')");
        if (!$main_query) {
            throw new Exception("Main insert failed: " . mysqli_error($con));
        }
        $last_id = mysqli_insert_id($con);
        $req_no = 'CB_' . $last_id;
        if (!mysqli_query($con, "UPDATE `fin_creditor_blocking` SET `req_no` = '$req_no' WHERE `id`='$last_id'")) {
            throw new Exception("Update req_no failed: " . mysqli_error($con));
        }
        $blk_unblk     = $type == 1 ? 'Blocking' : 'Unblocking';
        $remark        = "Request Raised";
        $status        = 0;
        $stage_no      = 0;
        $hold_days     = 0;
        $hold_end_date = "0000-00-00";
        $ip_address    = $_SERVER['REMOTE_ADDR'];

        $history_sql = mysqli_query($con, "INSERT INTO `fin_creditor_blocking_history`(`parent_id`,`msg`,`sts_remark`,`approve_by`,`status`,`stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`) VALUES ('$last_id','$msg','$remark','$creayed_by','$status','$stage_no','$hold_days','$hold_end_date','$created_on', '$ip_address')");
        if (!$history_sql) {
            throw new Exception("History insert failed: " . mysqli_error($con));
        }
        $menuurl    = "master_fin/Manage_Creditor_Blocking/pending_creditor_blocking.php?type=" . $type;
        $menuid     = getMenuById($con, $menuurl);
        $dept_id    = getdeptid($con, $created_by);
        $reqamount  = '';
        $employeeid = getapprover($con, $menuid, $stage_no, $status, $prj_id, $subprj_id, $dept_id, $reqamount, $created_by);
        $notmsg     = "Creditor " . $blk_unblk . " : " . $req_no . " Added By " . $_POST['created_by_name'] . " is Pending For First Stage Approval ";
        saveNotice($con, $last_id, "Creditor " . $blk_unblk, '0', $menuurl, $reqamount, $notmsg, $employeeid, $created_by, $created_on);
        mysqli_commit($con);
        $response = [
            "status" => "success",
        ];
    } catch (Exception $e) {
        mysqli_rollback($con);
        $response = [
            "status" => "error",
            "message" => "Failed To Raise Request",
            "error" => $e->getMessage()
        ];
    }
} // For Update Page
else if (!empty($_POST['action']) && $_POST['action'] == 'update') {
    $type        = $_POST['type'];
    $subtype_id  = $_POST['subtype_id'];
    $creditor    = $_POST['creditor'];
    $msg         = $_POST['msg'];
    $created_by  = $_POST['created_by'];
    $id          = $_POST['id'];
    $modified_on = date('Y-m-d H:i:s');

    if (isset($_POST['old_file']) && empty($_FILES['attmt']['name'])) {
        $attachment = mysqli_real_escape_string($con, $_POST['old_file']);
    } else {
        $fileTmp  = $_FILES['attmt']['tmp_name'];
        $fileName = $_FILES['attmt']['name'];

        $ext         = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $uniqId      = uniqid("file_", true) . '.' . $ext;
        $uploadPath  = __DIR__ . '/uploads/';
        $destination = $uploadPath . $uniqId;

        if (move_uploaded_file($fileTmp, $destination)) {
            $compressedFile = compressFile($destination, $destination, $ext);
            $attachment = basename($compressedFile);
        }
    }
    mysqli_begin_transaction($con);
    try {
        $main_query = mysqli_query($con, "UPDATE `fin_creditor_blocking` SET `type`='$subtype_id', `parent_id`='$creditor',`attmt`='$attachment', `apv_status`='0', `stage_no`='0' WHERE `id`='$id'");
        if (!$main_query) {
            throw new Exception("Main update failed: " . mysqli_error($con));
        }
        if (!mysqli_query($con, "UPDATE fin_creditor_blocking_history SET status ='94'  WHERE parent_id = '$id'")) {
            throw new Exception("Update History Status failed: " . mysqli_error($con));
        }
        $blk_unblk     = $type == 1 ? 'Blocking' : 'Unblocking';
        $remark        = "Request Updated";
        $status        = 0;
        $stage_no      = 0;
        $hold_days     = 0;
        $hold_end_date = "0000-00-00";
        $ip_address    = $_SERVER['REMOTE_ADDR'];

        $history_sql = mysqli_query($con, "INSERT INTO `fin_creditor_blocking_history`(`parent_id`,`msg`,`sts_remark`,`approve_by`,`status`,`stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`) VALUES ('$id','$msg','$remark','$created_by','$status','$stage_no','$hold_days','$hold_end_date','$modified_on', '$ip_address')");
        if (!$history_sql) {
            throw new Exception("History insert failed: " . mysqli_error($con));
        }
        mysqli_commit($con);
        $response = [
            "status" => "update",
        ];
    } catch (Exception $e) {
        mysqli_rollback($con);
        $response = [
            "status" => "error",
            "message" => "Failed To Update Request",
            "error" => $e->getMessage()
        ];
    }
} else {
    $response = [
        "status" => "error",
        "message" => "Invalid input data",
    ];
}
echo json_encode($response);

function compressFile($source, $destination, $ext)
{
    $ext = strtolower($ext);
    if (!file_exists($source)) {
        return false;
    }
    // Compress PDF using Ghostscript
    // -----------------------------------------------
    if ($ext === 'pdf') {
        $gs = "/usr/bin/gs";
        $cmd = "$gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=/ebook " .
            "-dNOPAUSE -dQUIET -dBATCH -sOutputFile=" . escapeshellarg($destination) . " " . escapeshellarg($source);
        exec($cmd, $output, $return_var);
        return ($return_var === 0 && file_exists($destination)) ? $destination : $source;
    }
    // 2️⃣ Compress images (JPG, PNG, GIF)
    // -----------------------------------------------
    if ($ext === 'gif') {
        return $source;
    }
    $imageTypes = ['jpg', 'jpeg', 'png'];

    if (in_array($ext, $imageTypes)) {

        $info = getimagesize($source);
        if (!$info) return $source;

        $finalPath = $destination;  // default

        switch ($info['mime']) {

            case 'image/jpeg':
                $image = imagecreatefromjpeg($source);
                imagejpeg($image, $destination, 70); // compress to 70%
                imagedestroy($image);
                break;

            case 'image/png':
                $png = imagecreatefrompng($source);

                // Convert PNG to JPG (remove transparency)
                $bg = imagecreatetruecolor(imagesx($png), imagesy($png));
                $white = imagecolorallocate($bg, 255, 255, 255);
                imagefill($bg, 0, 0, $white);
                imagecopy($bg, $png, 0, 0, 0, 0, imagesx($png), imagesy($png));

                // New JPG file
                $finalPath = preg_replace('/\.png$/i', '.jpg', $destination);
                imagejpeg($bg, $finalPath, 70);

                imagedestroy($png);
                imagedestroy($bg); //this case coverts png to jpg
                break;
        }

        return file_exists($finalPath) ? $finalPath : $source;
    }

    $officeTypes = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
    if (in_array($ext, $officeTypes)) {
        $zipPath = $destination . ".zip";
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
            $zip->addFile($source, basename($source));
            $zip->close();
            return $zipPath;
        }
        return $source;
    }

    // -----------------------------------------------
    // For ALL OTHER FILE TYPES – ZIP as fallback
    // -----------------------------------------------
    $zipPath = $destination . ".zip";
    $zip = new ZipArchive();
    if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
        $zip->addFile($source, basename($source));
        $zip->close();
        return $zipPath;
    }

    return $source;
}
// Get prject and subproject 
function getPrjSubprj($con, $empid)
{
    $sql = mysqli_query($con, "SELECT x.org_nm, x.prj_id, x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id WHERE x.ref_id = 0 AND y.status = '1' AND y.id = '$empid' UNION SELECT x.org_nm, x.prj_id, x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id WHERE x.ref_id <> 0
  AND y.status = '1' AND y.id = '$empid'");
    if ($sql && mysqli_num_rows($sql) > 0) {
        $row = mysqli_fetch_assoc($sql);
        return [$row['org_nm'], $row['prj_id'], $row['subprj_id']];
    }
}
