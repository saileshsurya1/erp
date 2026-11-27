<?php
require_once('../../../config.php');

//dynamic appraval Functionality
function approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $hstatus, $hstage)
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
            $sql = "INSERT INTO `$details_table`( `prjm_id`,`dtlmsg`, `hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`,`status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$hstage','0000-00-00','$hstatus','$ip_address')";
            if (!mysqli_query($con, $sql)) {
                throw new Exception("Details table insert failed: " . mysqli_error($con));
            }
            mysqli_commit($con);
            return 1;
        } catch (Exception $e) {
            mysqli_rollback($con);
            error_log($e->getMessage());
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
        $sql = "INSERT INTO `$details_table`( `prjm_id`, `dtlmsg`, `hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`, `hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status','$ip_address')";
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
                $sql = "INSERT INTO `$details_table`( `prjm_id`, `dtlmsg`,`hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address')";
            } else {
                $sql = "INSERT INTO `$details_table`( `prjm_id`, `dtlmsg`,`hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address')";
            }
        } else {
            if ($is_parallel == '1') {
                $sql = "INSERT INTO `$details_table`( `prjm_id`, `dtlmsg`,`hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address')";
            } else {
                $sql = "INSERT INTO `$details_table`( `prjm_id`, `dtlmsg`,`hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address')";
            }
        }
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

function recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address)
{
    $created_at = date('Y-m-d H:i:s');
    mysqli_begin_transaction($con);
    try {
        $result = "UPDATE `$main_table` SET `$approve`='$status',stage='$updatestage_no' WHERE id = " . $parent_id . "";
        if (!mysqli_query($con, $result)) {
            throw new Exception("Main table update failed: " . mysqli_error($con));
        }
        $sql = "INSERT INTO `$details_table`(`prjm_id`, `dtlmsg`,`hold_days`, `approve_date`, `approve_by`, `sts_remark`, `stage`,`hold_end_dt`, `status`,`appv_ip`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','$status','$ip_address')";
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


function getStatusForActionValue($con, $actionValue, $stage_no)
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
// for vendor select option 
// vendor ids in array 
// selected_id for edit page vendor id
// type where you don't want option tag like excel , pdf , list page columns
function renderVendorOptions($con, $vndr_ids = [], $selected_id = null, $type = 'option')
{
    $html = "";
    if (!is_array($vndr_ids)) {
        $vndr_ids = explode(',', $vndr_ids);
    }
    $vndr_ids = array_map('intval', $vndr_ids);
    if (empty($vndr_ids)) {
        return "<option value=''>No vendors found</option>";
    }
    $ids = implode(',', $vndr_ids);

    $sql = "SELECT id, vendor_name, tin_no, vendor_pan, vendor_tan FROM prj_vendor WHERE id IN ($ids) ORDER BY vendor_name ASC";
    $result = mysqli_query($con, $sql);
    if (!$result) {
        return "<option value=''>No vendors found</option>";
    }
    while ($row = mysqli_fetch_object($result)) {

        if (!empty($row->vendor_pan)) {
            $pan_tan_name = 'PAN';
            $pan_tan_num  = $row->vendor_pan;
        } else {
            $pan_tan_name = 'TAN';
            $pan_tan_num  = $row->vendor_tan;
        }

        $display_text = $row->vendor_name .
            " (" . $pan_tan_name . ": " . $pan_tan_num .
            " , GSTIN / UIN: " . $row->tin_no . ")";

        if ($type == 'text') {
            return htmlspecialchars($display_text);
        }
        $selected = ($row->id == $selected_id) ? "selected" : "";

        $html .= "<option value='" . $row->id . "' $selected>" .
            htmlspecialchars($display_text) .
            "</option>";
    }
    return $html;
}
