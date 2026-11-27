<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once('../../config.php');
require_once('../../auth.php');
include_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include_once("../../erp_reports/all_activity/function.php");
$response = [];

// For Insert Page
if ($_SESSION['ERP_SESS_ID'] == $_POST['created_by']) {
    $module         = "Master Data";
    $sub_module     = "Finance";
    $sub_sub_module = "Manage Creditor Blacklisting";

    if (!empty($_POST['action']) && $_POST['action'] == 'submit') {
        $type        = $_POST['type'];
        $subtype_id  = $_POST['subtype_id'];
        $creditor    = $_POST['creditor'];
        $msg         = mysqli_real_escape_string($con, $_POST['msg']);
        $created_by  = $_POST['created_by'];
        $created_on  = date('Y-m-d H:i:s');
        list($org_id, $prj_id, $subprj_id) = getPrjSubprj($con, $created_by);
        $request_key = md5($type . $subtype_id . $creditor);

        if (!empty($_FILES['attmt']['name'])) {
            $fileTmp  = $_FILES['attmt']['tmp_name'];
            $fileName = $_FILES['attmt']['name'];
            $ext         = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $uniqId      = uniqid("file_", true) . '.' . $ext;
            $uploadPath  = __DIR__ . '/uploads/';
            $destination = $uploadPath . $uniqId;
            if (move_uploaded_file($fileTmp, $destination)) {
                $compressedFile = compressFile($destination, $destination, $ext);
                $attachment     = basename($compressedFile);
            }
        }
        try {
            mysqli_begin_transaction($con);

            $current_time = time();
            $blocking_type = ($type == 1) ? '1' : '0';

            // =========================
            // 1. DUPLICATE DB CHECK
            // =========================
            $checkBlocking = mysqli_query($con, "SELECT 1 FROM fin_creditor_blocking WHERE blk_unblk_type = '$blocking_type' AND parent_id = '$creditor' AND type = '$subtype_id' AND apv_status NOT IN (1, 6)");

            if (mysqli_num_rows($checkBlocking) > 0) {
                throw new Exception("Record is already in blocking process.");
            }

            $oppositeType = ($type == 1) ? 2 : 1;

            $checkBlacklist = mysqli_query($con, "SELECT 1 FROM fin_creditor_blacklisting WHERE type = '$subtype_id' AND blk_unblk_type = '$type' AND parent_id = '$creditor' AND apv_status != '6' AND NOT EXISTS (SELECT 1 FROM fin_creditor_blacklisting WHERE type = '$subtype_id' AND blk_unblk_type = '$oppositeType' AND parent_id = '$creditor' AND apv_status = '1')");

            if (mysqli_num_rows($checkBlacklist) > 0) {
                throw new Exception("Duplicate Record Found.");
            }

            // =========================
            // 2. DOUBLE SUBMIT CHECK
            // =========================
            if (isset($_SESSION['last_request'], $_SESSION['last_request_time'])) {
                $time_diff = $current_time - $_SESSION['last_request_time'];

                if ($_SESSION['last_request'] === $request_key && $time_diff < 5) {
                    throw new Exception("Duplicate request blocked!");
                }
                if ($time_diff >= 5) {
                    unset($_SESSION['last_request']);
                    unset($_SESSION['last_request_time']);
                }
            }

            $_SESSION['last_request']      = $request_key;
            $_SESSION['last_request_time'] = $current_time;

            // =========================
            // 3. INSERT MAIN RECORD
            // =========================
            $insertMain = mysqli_query($con, "INSERT INTO fin_creditor_blacklisting (type, blk_unblk_type, parent_id, org_id, prj_id, subprj_id, attmt, apv_status, stage_no, created_by, created_on) VALUES ('$subtype_id', '$type', '$creditor', '$org_id', '$prj_id', '$subprj_id', '$attachment', '0', '0', '$created_by', '$created_on')");

            if (!$insertMain) {
                throw new Exception("Main insert failed: " . mysqli_error($con));
            }

            $last_id = mysqli_insert_id($con);

            // =========================
            // 4. REQUEST NO
            // =========================
            $req_no = 'CBL_' . $last_id;
            $blk_unblk = ($type == 1) ? 'Blacklisting' : 'Whitelisting';

            $updateReq = mysqli_query($con, "UPDATE fin_creditor_blacklisting SET req_no = '$req_no' WHERE id = '$last_id'");

            if (!$updateReq) {
                throw new Exception("Req No update failed: " . mysqli_error($con));
            }

            // =========================
            // 5. INSERT HISTORY
            // =========================
            $remark = "Request Raised";
            $ip_address = $_SERVER['REMOTE_ADDR'];

            $history = mysqli_query($con, "INSERT INTO fin_creditor_blacklisting_history (parent_id, msg, sts_remark, approve_by, status, stage, hold_days, hold_end_dt, approve_date, appv_ip, group_id) VALUES ('$last_id', '$msg', '$remark', '$created_by', '0', '0', '0', '0000-00-00', '$created_on', '$ip_address', '1')");

            if (!$history) {
                throw new Exception("History insert failed: " . mysqli_error($con));
            }

            // =========================
            // 6. NOTIFICATION
            // =========================
            $menuurl    = "master_fin/Manage_Creditor_Blacklisting/pending_creditor_blacklisting.php?type=" . $type;
            $menuid     = getMenuById($con, $menuurl);
            $dept_id    = getdeptid($con, $created_by);

            $employeeid = getapprover($con, $menuid, 0, 0, $prj_id, $subprj_id, $dept_id, '', $created_by, 'fin_creditor_blacklisting_history', 'parent_id', $last_id, 'status', 'stage', 'approve_by', $org_id, 'group_id', '1');

            $notmsg = "Creditor $blk_unblk : $req_no Added By {$_POST['created_by_name']} is Pending For First Stage Approval";

            saveNotice($con, $last_id, "Creditor $blk_unblk", '0', $menuurl, '', $notmsg, $employeeid, $created_by, $created_on);

            // =========================
            // 11. Activity
            // =========================
            $sub_sub_module2 = "Creditor $blk_unblk Request";
            $sts_dtls        = "Raised"; // put action status details
            $module_dtls     = "master_fin/Manage_Creditor_Blacklisting/view_creditor_blacklisting.php?id=" . $last_id;
            $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);

            // =========================
            // 7. COMMIT
            // =========================
            mysqli_commit($con);

            $response = ["status" => "success"];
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
        $msg         = mysqli_real_escape_string($con, $_POST['msg']);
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
            $blocking_type = ($type == 1) ? '1' : '0';

            // =========================
            // 1. DUPLICATE DB CHECK
            // =========================
            $checkBlocking = mysqli_query($con, "SELECT 1 FROM fin_creditor_blocking WHERE blk_unblk_type = '$blocking_type' AND parent_id = '$creditor' AND type = '$subtype_id' AND apv_status NOT IN (1, 6)");

            if (mysqli_num_rows($checkBlocking) > 0) {
                throw new Exception("Record is already in blocking process.");
            }

            $oppositeType = ($type == 1) ? 2 : 1; 

            $checkBlacklist = mysqli_query($con, "SELECT 1 FROM fin_creditor_blacklisting a WHERE a.type = '$subtype_id' AND a.blk_unblk_type = '$type' AND a.parent_id = '$creditor' AND a.apv_status != '6' AND a.id != '$id' AND NOT EXISTS (SELECT 1 FROM fin_creditor_blacklisting b WHERE b.type = '$subtype_id' AND b.blk_unblk_type ='$oppositeType' AND b.parent_id = '$creditor' AND b.apv_status = '1' ) LIMIT 1");

            if (mysqli_num_rows($checkBlacklist) > 0) {
                throw new Exception("Duplicate Record Found.");
            }


            $check_status = mysqli_query($con, "SELECT apv_status FROM `fin_creditor_blacklisting` WHERE `id`='$id'");
            $fetch_status = mysqli_fetch_object($check_status);
            if (in_array($fetch_status->apv_status, ['1', '2', '4', '6'])) {
                throw new Exception("Record cannot be updated: it is already approved, rejected, on hold, or pending.");
            }
            $main_query = mysqli_query($con, "UPDATE `fin_creditor_blacklisting` SET `type`='$subtype_id', `parent_id`='$creditor',`attmt`='$attachment', `apv_status`='0', `stage_no`='0' WHERE `id`='$id'");
            if (!$main_query) {
                throw new Exception("Main update failed: " . mysqli_error($con));
            }
            if (!mysqli_query($con, "UPDATE fin_creditor_blacklisting_history SET status ='94'  WHERE parent_id = '$id'")) {
                throw new Exception("Update History Status failed: " . mysqli_error($con));
            }
            $blk_unblk     = $type == 1 ? 'Blacklisting' : 'Whitelisting';
            $remark        = "Request Updated";
            $status        = 0;
            $stage_no      = 0;
            $hold_days     = 0;
            $hold_end_date = "0000-00-00";
            $ip_address    = $_SERVER['REMOTE_ADDR'];

            $history_sql = mysqli_query($con, "INSERT INTO `fin_creditor_blacklisting_history`(`parent_id`,`msg`,`sts_remark`,`approve_by`,`status`,`stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`,`group_id`) VALUES ('$id','$msg','$remark','$created_by','$status','$stage_no','$hold_days','$hold_end_date','$modified_on', '$ip_address','1')");
            if (!$history_sql) {
                throw new Exception("History insert failed: " . mysqli_error($con));
            }

            // =========================
            //  Activity
            // =========================
            $sub_sub_module2 = "Update Creditor $blk_unblk Request";
            $sts_dtls        = "Updated"; // put action status details
            $module_dtls     = "master_fin/Manage_Creditor_Blacklisting/view_creditor_blacklisting.php?id=" . $id;
            $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);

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
} else {
    $response = [
        "status"  => "error",
        "message" => "Invalid action"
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
