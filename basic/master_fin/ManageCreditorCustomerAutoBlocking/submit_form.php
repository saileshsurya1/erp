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
    $head        = mysqli_real_escape_string($con, $_POST['head']);
    $time        = mysqli_real_escape_string($con, $_POST['time']);
    $created_by  = mysqli_real_escape_string($con, $_POST['created_by']);
    $msg         = mysqli_real_escape_string($con, $_POST['msg']);
    $created_on  = date('Y-m-d H:i:s');
    list($org_id, $prj_id, $subprj_id) = getPrjSubprj($con, $created_by);
    // Form Submission
    mysqli_begin_transaction($con);
    try {
        $main_query = mysqli_query($con, "INSERT INTO `fin_creditor_customer_auto_blocking` (`head`,`no_of_days`,`org_id`,`prj_id`,`subprj_id`,`apv_status`,`stage_no`,`status`,`created_by`,`created_on`) VALUES ('$head','$time','$org_id','$prj_id','$subprj_id','0','0','1','$created_by','$created_on')");
        if (!$main_query) {
            throw new Exception("Main insert failed: " . mysqli_error($con));
        }
        $last_id = mysqli_insert_id($con);
        $req_no = 'AB_' . $last_id;
        if (!mysqli_query($con, "UPDATE `fin_creditor_customer_auto_blocking` SET `req_no` = '$req_no' WHERE `id`='$last_id'")) {
            throw new Exception("Update req_no failed: " . mysqli_error($con));
        }
        $remark        = "Request Raised";
        $status        = 0;
        $stage_no      = 0;
        $hold_days     = 0;
        $hold_end_date = "0000-00-00";
        $ip_address    = $_SERVER['REMOTE_ADDR'];

        $history_sql = mysqli_query($con, "INSERT INTO `fin_creditor_customer_auto_blocking_history`(`parent_id`,`msg`,`sts_remark`,`approve_by`,`status`,`stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`) VALUES ('$last_id','$msg','$remark','$created_by','$status','$stage_no','$hold_days','$hold_end_date','$created_on', '$ip_address')");
        if (!$history_sql) {
            throw new Exception("History insert failed: " . mysqli_error($con));
        }
        $menuurl = "master_fin/ManageCreditorCustomerAutoBlocking/pending_auto_blocking.php";
        $menuid = getMenuById($con, $menuurl);
        $dept_id = getdeptid($con, $created_by);
        $reqamount = '';
        $employeeid = getapprover($con, $menuid, $stage_no, $status, '', '', $dept_id, $reqamount, $created_by);
        $notmsg = "Auto-Blocking :" . $req_no . " Added By " . $_POST['created_by_name'] . " is Pending For First Stage Approval ";
        saveNotice($con, $last_id, "Auto-Blocking " . $blk_unblk, '0', $menuurl, $reqamount, $notmsg, $employeeid, $created_by, $created_on);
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
    $head        = mysqli_real_escape_string($con, $_POST['head']);
    $time        = mysqli_real_escape_string($con, $_POST['time']);
    $created_by  = mysqli_real_escape_string($con, $_POST['created_by']);
    $msg         = mysqli_real_escape_string($con, $_POST['msg']);
    $created_on  = date('Y-m-d H:i:s');
    $id          = $_POST['id'];

    mysqli_begin_transaction($con);
    try {
        $check_status = mysqli_query($con, "SELECT apv_status FROM `fin_creditor_customer_auto_blocking` WHERE `id`='$id'");
        $fetch_status = mysqli_fetch_object($check_status);
        if (in_array($fetch_status->apv_status, ['1', '2', '4', '6'])) {
            throw new Exception("Record cannot be updated: it is already approved, rejected, on hold, or pending.");
        }
        $main_query = mysqli_query($con, "UPDATE `fin_creditor_customer_auto_blocking` SET `head`='$head', `no_of_days`='$time', `apv_status`='0', `stage_no`='0',`created_by`='$created_by',`created_on`='$created_on' WHERE `id`='$id'");
        if (!$main_query) {
            throw new Exception("Main update failed: " . mysqli_error($con));
        }
        if (!mysqli_query($con, "UPDATE fin_creditor_customer_auto_blocking_history SET status ='94'  WHERE parent_id = '$id'")) {
            throw new Exception("Update History Status failed: " . mysqli_error($con));
        }
        $remark        = "Request Updated";
        $status        = 0;
        $stage_no      = 0;
        $hold_days     = 0;
        $hold_end_date = "0000-00-00";
        $ip_address    = $_SERVER['REMOTE_ADDR'];

        $history_sql = mysqli_query($con, "INSERT INTO `fin_creditor_customer_auto_blocking_history`(`parent_id`,`msg`,`sts_remark`,`approve_by`,`status`,`stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`) VALUES ('$id','$msg','$remark','$created_by','$status','$stage_no','$hold_days','$hold_end_date','$created_on', '$ip_address')");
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
} // For archive or remove the row  
else if (!empty($_POST['action2']) && $_POST['action2'] === 'archive') {

    $id = (int) $_POST['id'];
    mysqli_begin_transaction($con);

    try {
        $result = mysqli_query($con, "UPDATE fin_creditor_customer_auto_blocking SET status = 0 WHERE id = $id");

        if (!$result) {
            throw new Exception(mysqli_error($con));
        }

        mysqli_commit($con);

        $response = [
            "status" => "success",
            'message' => 'Record archived successfully'
        ];
    } catch (Exception $e) {

        mysqli_rollback($con);

        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to archive record',
            'error'   => $e->getMessage()
        ]);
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
    $sql = mysqli_query($con, "SELECT x.org_nm, x.prj_id, x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id WHERE x.ref_id = 0 AND y.status = '1' AND y.id = '$empid' UNION SELECT x.org_nm, x.prj_id, x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id WHERE x.ref_id <> 0 AND y.status = '1' AND y.id = '$empid'");
    if ($sql && mysqli_num_rows($sql) > 0) {
        $row = mysqli_fetch_assoc($sql);
        return [$row['org_nm'], $row['prj_id'], $row['subprj_id']];
    }
}
