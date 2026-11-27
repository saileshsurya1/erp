<?php
require_once('../../../config.php');

//dynamic appraval Functionality
function approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $hstatus, $hstage, $apprvgroupid)
{
    $created_at = date('Y-m-d H:i:s');
    if ($main_table != "" && $approve != "") {
        $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $result);
        if ($sqldt) {
            $sql = "INSERT INTO `$details_table`( `prjm_id`,`dtlmsg`, `hold_days`, `approve_date`, `approve_by`, `remark`, `stage_no`,`hold_end_date`,`status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$hstage','0000-00-00','$hstatus','$apprvgroupid','$ip_address')";

            $sql_query = mysqli_query($con, $sql);
            if ($sql_query) {
                return 1;
            } else {
                return 2;
            }
        }
    }
}
function hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address, $group_id)
{
    $created_at = date('Y-m-d H:i:s');
    if ($main_table != "" && $approve != "") {
        if ($status == 4) {
            $result = "UPDATE `$main_table` SET `$approve`='$status' WHERE id = " . $parent_id . "";
            $sqldt = mysqli_query($con, $result);
        }
    }
    $sql = "INSERT INTO `$details_table`( `prjm_id`,`stage_name`, `dtlmsg`, `hold_days`, `approve_date`, `approve_by`, `remark`, `stage_no`, `hold_end_date`, `status`,`group_id`,`ip_address`) VALUES('$parent_id','0','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status','$group_id','$ip_address')";
    $sql_query = mysqli_query($con, $sql);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}

function release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel, $group_id)
{
    $created_at = date('Y-m-d H:i:s');
    if ($updatestage_no == 0) {
        $result = "UPDATE `$main_table` SET `$approve`='0', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
    } else {
        $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $parent_id . "";
    }
    $sqldt = mysqli_query($con, $result);
    if ($sqldt) {
        if ($updatestage_no == 0) {
            if ($is_parallel == '1') {
                $sql = "INSERT INTO `$details_table`( `prjm_id`, `dtlmsg`,`hold_days`, `approve_date`, `approve_by`, `remark`, `stage_no`,`hold_end_date`, `status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$group_id','$ip_address')";
            } else {
                $sql = "INSERT INTO `$details_table`( `prjm_id`, `dtlmsg`,`hold_days`, `approve_date`, `approve_by`, `remark`, `stage_no`,`hold_end_date`, `status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$group_id','$ip_address')";
            }
        } else {
            if ($is_parallel == '1') {
                $sql = "INSERT INTO `$details_table`( `prjm_id`, `dtlmsg`,`hold_days`, `approve_date`, `approve_by`, `remark`, `stage_no`,`hold_end_date`, `status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$group_id','$ip_address')";
            } else {
                $sql = "INSERT INTO `$details_table`( `prjm_id`, `dtlmsg`,`hold_days`, `approve_date`, `approve_by`, `remark`, `stage_no`,`hold_end_date`, `status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$group_id','$ip_address')";
            }
        }
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            $expnmsg_sql =  "UPDATE $details_table SET status ='96'  WHERE prjm_id = '" . $parent_id . "' AND status= 4";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            if ($sql_query5) {
                return 1;
            } else {
                return 2;
            }
        }
    }
}

function recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $group_id)
{
    $created_at = date('Y-m-d H:i:s');
    $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
    $sqldt = mysqli_query($con, $result);
    $sql = "INSERT INTO `$details_table`(`prjm_id`, `dtlmsg`,`hold_days`, `approve_date`, `approve_by`, `remark`, `stage_no`,`hold_end_date`, `status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','$status','$group_id','$ip_address')";
    $sql_query = mysqli_query($con, $sql);
    if ($sql_query) {
        return 1;
    } else {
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
