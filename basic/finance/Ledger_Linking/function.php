<?php
require_once('../../config.php');

//dynamic appraval Functionality
function approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $hstatus, $hstage,$apprvgroupid)
{
    $created_at = date('Y-m-d H:i:s');
    if ($main_table != "" && $approve != "") {
        mysqli_begin_transaction($con);
        try {
            // Update main table
            $result = "UPDATE `$main_table` SET `$approve`='$status', `stage`='$updatestage_no' WHERE id = " . $parent_id . "";
            if (!mysqli_query($con, $result)) {
                throw new Exception("Main table update failed: " . mysqli_error($con));
            }
            $sql = "INSERT INTO `$details_table`( `parent_id`,`msg`, `hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`,`status`,`appv_ip`,`group_id`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$hstage','0000-00-00','$hstatus','$ip_address','$apprvgroupid')";
            if (!mysqli_query($con, $sql)) {
                throw new Exception("Details table insert failed: " . mysqli_error($con));
            }
            mysqli_commit($con);
            return 1;
        } catch (Exception $e) {
            mysqli_rollback($con);
            // error_log($e->getMessage());
            return 2;
        }
    }
}
function hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address)
{
    $created_at = date('Y-m-d H:i:s');
    mysqli_begin_transaction($con);
    try {
        if ($main_table != "" && $approve != "") {
            if ($status == 4) {
                $result = "UPDATE `$main_table` SET `$approve`='$status' WHERE id = " . $parent_id . "";
                if (!mysqli_query($con, $result)) {
                    throw new Exception("Main table update failed: " . mysqli_error($con));
                }
            }
        }
        $sql = "INSERT INTO `$details_table`( `parent_id`, `msg`, `hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`, `hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status','$ip_address')";
        if (!mysqli_query($con, $sql)) {
            throw new Exception("Details table insert failed: " . mysqli_error($con));
        }
        mysqli_commit($con);
        return 1;
    } catch (Exception $e) {
        mysqli_rollback($con);
        // error_log($e->getMessage());
        return 2;
    }
}

function release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel)
{
    $created_at = date('Y-m-d H:i:s');
    mysqli_begin_transaction($con);
    try {
        if ($updatestage_no == 0) {
            $result = "UPDATE `$main_table` SET `$approve`='0', stage='$updatestage_no' WHERE id = " . $parent_id . "";
        } else {
            $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $parent_id . "";
        }
        if (!mysqli_query($con, $result)) {
            throw new Exception("Main table update failed: " . mysqli_error($con));
        }
        if ($updatestage_no == 0) {
            if ($is_parallel == '1') {
                $sql = "INSERT INTO `$details_table`( `parent_id`, `msg`,`hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address')";
            } else {
                $sql = "INSERT INTO `$details_table`( `parent_id`, `msg`,`hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address')";
            }
        } else {
            if ($is_parallel == '1') {
                $sql = "INSERT INTO `$details_table`( `parent_id`, `msg`,`hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address')";
            } else {
                $sql = "INSERT INTO `$details_table`( `parent_id`, `msg`,`hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address')";
            }
        }
        if (!mysqli_query($con, $sql)) {
            throw new Exception("Details table insert failed: " . mysqli_error($con));
        }
        if (!mysqli_query($con, "UPDATE $details_table SET status ='96'  WHERE `parent_id` = '" . $parent_id . "' AND status= '4'")) {
            throw new Exception("Update history table failed: " . mysqli_error($con));
        }
        mysqli_commit($con);
        return 1;
    } catch (Exception $e) {
        mysqli_rollback($con);
        // error_log($e->getMessage());
        return 2;
    }
}
function recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address)
{
    $created_at = date('Y-m-d H:i:s');
    mysqli_begin_transaction($con);
    try {
        $result = "UPDATE `$main_table` SET `$approve`='$status',stage='$updatestage_no' WHERE id = " . $parent_id . "";
        if (!mysqli_query($con, $result)) {
            throw new Exception("Main table update failed: " . mysqli_error($con));
        }
        $sql = "INSERT INTO `$details_table`(`parent_id`, `msg`,`hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','$status','$ip_address')";

        if (!mysqli_query($con, $sql)) {
            throw new Exception("Details table insert failed: " . mysqli_error($con));
        }
        mysqli_commit($con);
        return 1;
    } catch (Exception $e) {
        mysqli_rollback($con);
        // error_log($e->getMessage());
        return 2;
    }
}
function getStatusForActionValue($con, $actionValue)
{
    switch ($actionValue) {
        case 'Reject':
            return 6;
            break;
        case 'Release':
            return 2;
            break;
        case 'Recheck':
            return 3;
            break;
        case 'Hold':
            return 4;
            break;
        default:
            return 0;
    }
}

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
function compressFile($source, $destination, $ext)
{
    $ext = strtolower($ext);

    if ($ext === 'pdf') {
        $gs = "/usr/bin/gs";
        $cmd = "$gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=/ebook " .
            "-dNOPAUSE -dQUIET -dBATCH -sOutputFile=" . escapeshellarg($destination) . " " . escapeshellarg($source);
        exec($cmd, $output, $return_var);
        return ($return_var === 0 && file_exists($destination)) ? $destination : $source;
    }

    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
        $info = getimagesize($source);
        if ($info['mime'] == 'image/jpeg') {
            $image = imagecreatefromjpeg($source);
            imagejpeg($image, $destination, 70);
            imagedestroy($image);
        } elseif ($info['mime'] == 'image/png') {
            $image = imagecreatefrompng($source);
            imagepng($image, $destination, 7);
            imagedestroy($image);
        }
        return $destination;
    }

    if (in_array($ext, ['doc', 'docx', 'xls', 'xlsx'])) {
        $zip = new ZipArchive();
        if ($zip->open($destination . ".zip", ZipArchive::CREATE) === TRUE) {
            $zip->addFile($source, basename($source));
            $zip->close();
            return $destination . ".zip";
        }
    }
    return $source;
}

// check pan / tan exists or not
function checkPanTanExists($con, $panTan)
{
    $tables = [
        'prj_supplier'  => ['pan' => 'supplier_pan', 'tan' => 'supplier_tan', 'apv_status' => 'sup_status'],
        'prj_vendor'    => ['pan' => 'vendor_pan', 'tan' => 'vendor_tan', 'apv_status' => 'vendor_status'],
        'prj_transport' => ['pan' => 'pan', 'tan' => 'tsnprt_tan', 'apv_status' => 'tport_status'],
        'prj_creditor'  => ['pan' => 'pan', 'tan' => 'tan', 'apv_status' => 'cred_status'],
        'fin_customers' => ['pan' => 'pan', 'tan' => 'tan', 'apv_status' => 'cust_status'],
    ];

    foreach ($tables as $table => $col) {
        $sql = mysqli_query($con, "SELECT id FROM $table WHERE {$col['pan']} = '$panTan' OR {$col['tan']} = '$panTan' AND {$col['apv_status']} = '1'");

        if (mysqli_num_rows($sql) > 0) {
            return 1;
        }
    }
    return 0;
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

//for word wraping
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

function allExcelPanTan($con, $pantan)
{
    $tables = [
        'prj_supplier'  => ['company_name' => 'supplier_name', 'gst_no' => 'sup_tin_no', 'pan' => 'supplier_pan', 'tan' => 'supplier_tan', 'phone_num' => 'supplier_contact', 'apv_status' => 'sup_status'],
        'prj_vendor'    => ['company_name' => 'vendor_name', 'gst_no' => 'tin_no', 'pan' => 'vendor_pan', 'tan' => 'vendor_tan', 'phone_num' => 'vendor_contact', 'apv_status' => 'vendor_status'],
        'prj_transport' => ['company_name' => 'transport_name', 'gst_no' => 'gstin', 'pan' => 'pan', 'tan' => 'tsnprt_tan', 'phone_num' => 'transport_contact', 'apv_status' => 'tport_status'],
        'prj_creditor'  => ['company_name' => 'companynm', 'gst_no' => 'gstin', 'pan' => 'pan', 'tan' => 'tan', 'phone_num' => 'workph', 'apv_status' => 'cred_status'],
        'fin_customers' => ['company_name' => 'companynm', 'gst_no' => 'gstin', 'pan' => 'pan', 'tan' => 'tan', 'phone_num' => 'workph', 'apv_status' => 'cust_status'],
    ];
    $dataRows = [];
    $i = 1;
    $pantan = mysqli_real_escape_string($con, $pantan);
    foreach ($tables as $table => $cols) {
        $sql = "SELECT f.subtypenm, x.{$cols['company_name']} AS company, x.{$cols['gst_no']} AS gst_no, x.{$cols['phone_num']} AS phone, s.sname AS state FROM $table x INNER JOIN fin_grouping_subtype f ON f.id = x.group_subtype LEFT JOIN prj_state s ON s.id = x.bilstate WHERE (x.{$cols['pan']} = '$pantan' OR x.{$cols['tan']} = '$pantan') AND x.{$cols['apv_status']} = '1'";
        $query = mysqli_query($con, $sql);
        if (!$query) continue; 
        while ($res = mysqli_fetch_object($query)) {
            $dataRows[] = [
                'slno'    => $i++,
                'type'    => $res->subtypenm,
                'company' => $res->company,
                'phone'   => $res->phone,
                'gst_no'  => $res->gst_no,
                'state'   => $res->state,
            ];
        }
    }
    return $dataRows;
}
function renderAttachment($file) {
    if (empty($file)) return '<span>Not Available</span>';

    $safe = htmlspecialchars(basename($file));
    $ext  = strtolower(pathinfo($safe, PATHINFO_EXTENSION));
    $path = SITE_URL . "/basic/finance/Ledger_Linking/uploads/" . $safe;

    if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
        return "<a href='$path' target='_blank'>
                    <img src='$path' height='60'>
                </a>";
    } elseif ($ext === 'pdf') {
        return "<a href='$path'><span style='color:#c12f2f; font-weight:bold;'>PDF</span></a>";
    } elseif (in_array($ext, ['ppt','pptx'])) {
        return "<a href='$path'><span style='color:#d24726; font-weight:bold;'>PPT</span></a>";
    } elseif (in_array($ext, ['xls','xlsx','csv'])) {
        return "<a href='$path'><span style='color:#1D6F42; font-weight:bold;'>XLS</span></a>";
    } elseif (in_array($ext, ['doc','docx','rtf','txt'])) {
        return "<a href='$path'><span style='color:#2B579A; font-weight:bold;'>DOC</span></a>";
    } elseif (in_array($ext, ['zip','rar','7z'])) {
        return "<a href='$path'><span style='color:#555; font-weight:bold;'>ZIP</span></a>";
    }

    return "<a href='$path'><span style='font-weight:bold;'>FILE</span></a>";
}
// for htmlspecialchars
function safe($value) {
    return !empty($value) ? htmlspecialchars($value) : 'Not Available';
}