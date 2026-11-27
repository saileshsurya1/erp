<?php
require_once('../../auth.php');
   require_once('../../config.php');    
    function checkpaymentcount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT * from `exp_journal_entry`  where `employee_name`='$sessionid' AND `status`='1' AND `finl_aprvl`= '".$status."'");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;        
    }
    
    function countAllRecords($con, $sessionid, $status) {
        $countQuery = mysqli_query($con, "SELECT COUNT(*) as total FROM `exp_journal_entry` WHERE `status` = '1' AND `employee_name` = '$sessionid'");
        $countData = mysqli_fetch_assoc($countQuery);
        $count = $countData['total'];
        return $count;
    }
    function countPendingRecords($con, $sessionid, $status) {
        $countQuery = mysqli_query($con, "SELECT COUNT(*) as total FROM `exp_journal_entry` WHERE `status`='1' AND `employee_name`='$sessionid' AND `finl_aprvl` IN ('0','9')");
        
        $countData = mysqli_fetch_assoc($countQuery);
        $count = $countData['total'];
        return $count;
    }
?>