<?php
    require_once('../../../../config.php');
    function approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $hstatus, $hstage,$apprvgroupid)
    {
        $created_at = date('Y-m-d H:i:s');
        
        if ($main_table != "" && $approve != "") {
            mysqli_begin_transaction($con);
            try {
                // Update main table
                $result = "UPDATE `$main_table` SET `$approve`='$status', `stage`='$updatestage_no' , `approved_by`='$sessionid' WHERE id = " . $parent_id . "";
                // echo $result;
                // exit;
                if (!mysqli_query($con, $result)) {
                    throw new Exception("Main table update failed: " . mysqli_error($con));
                }
                $sql = "INSERT INTO `$details_table`(`par_id`,`dtl_msg`, `hold_days`, `created_on`, `created_by`, `remark`, `stage`,`hold_end_date`,`status`,`ip_address`,`group_id`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$hstage','0000-00-00','$hstatus','$ip_address','$apprvgroupid')";
                // echo $sql;
                // exit;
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

    function hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $hold_days, $hold_end_date, $ip_address,$group_id)
    {
        $created_at = date('Y-m-d H:i:s');
        //$req_id = time();
        mysqli_begin_transaction($con);
        try {
            if ($main_table != "" && $approve != "") {
                if ($status == 4) {
                    $result = "UPDATE `$main_table` SET `$approve`='$status', `approved_by`='$sessionid'  WHERE id = " . $parent_id . "";
                    if (!mysqli_query($con, $result)) {
                        throw new Exception("Main table update failed: " . mysqli_error($con));
                    }
                }
            }
            $sql = "INSERT INTO `$details_table`(`par_id`,`dtl_msg`, `hold_days`, `created_on`, `created_by`, `remark`, `stage`,`hold_end_date`,`status`,`ip_address`,`group_id`) VALUES('$parent_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status','$ip_address','$group_id')";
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

    function release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address, $is_parallel,$group_id)
    {
        $created_at = date('Y-m-d H:i:s');
       
        mysqli_begin_transaction($con);
        try {
            if ($updatestage_no == 0) {
                $result = "UPDATE `$main_table` SET `$approve`='0', stage='$updatestage_no' , `approved_by`='$sessionid' WHERE id = " . $parent_id . "";
            } else {
                $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $parent_id . "";
            }
            if (!mysqli_query($con, $result)) {
                throw new Exception("Main table update failed: " . mysqli_error($con));
            }
            if ($updatestage_no == 0) {
                if ($is_parallel == '1') {
                    $sql = "INSERT INTO `$details_table`(`par_id`,`dtl_msg`, `hold_days`, `created_on`, `created_by`, `remark`, `stage`,`hold_end_date`,`status`,`ip_address`,`group_id`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address',$group_id)";
                } else {
                    $sql = "INSERT INTO `$details_table`(`par_id`,`dtl_msg`, `hold_days`, `created_on`, `created_by`, `remark`, `stage`,`hold_end_date`,`status`,`ip_address`,`group_id`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address',$group_id)";
                }
            } else {
                if ($is_parallel == '1') {
                    $sql = "INSERT INTO `$details_table`(`par_id`,`dtl_msg`, `hold_days`, `created_on`, `created_by`, `remark`, `stage`,`hold_end_date`,`status`,`ip_address`,`group_id`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address',$group_id)";
                } else {
                    $sql = "INSERT INTO `$details_table`(`par_id`,`dtl_msg`, `hold_days`, `created_on`, `created_by`, `remark`, `stage`,`hold_end_date`,`status`,`ip_address`,`group_id`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$ip_address',$group_id)";
                }
            }
            if($sql){
                $expnmsg_sql = "UPDATE $details_table 
                        SET `status` ='96', `group_id` = '$group_id' 
                        WHERE par_id = '" . $parent_id . "' AND status= '4'";

                $sql_query5 = mysqli_query($con, $expnmsg_sql);
                    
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
    
    function recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark, $ip_address,$group_id)
    {
        $created_at = date('Y-m-d H:i:s');
        //$req_id = time();
        mysqli_begin_transaction($con);
        try {
            $result = "UPDATE `$main_table` SET `$approve`='$status',stage='$updatestage_no' , `approved_by`='$sessionid' WHERE id = " . $parent_id . "";
            if (!mysqli_query($con, $result)) {
                throw new Exception("Main table update failed: " . mysqli_error($con));
            }
            $sql = "INSERT INTO `$details_table`(`par_id`,`dtl_msg`, `hold_days`, `created_on`, `created_by`, `remark`, `stage`,`hold_end_date`,`status`,`ip_address`,`group_id`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','$status','$ip_address',$group_id)";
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
?>