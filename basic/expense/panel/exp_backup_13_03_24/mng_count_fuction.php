<?php
   require_once('../../config.php');    
    function checkpaymentcount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.*,  a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`='$sessionid' AND x.`is_approve_show`= '".$status."' order by x.`id` desc");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;        
    }
    function checkpaymentholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT x.*, a.`fullname`, b.`pname`
                                        FROM `exp_payment_request` x
                                        JOIN `mstr_emp` a ON x.`req_for` = a.`id`
                                        JOIN `prj_project` b ON x.`project_id` = b.`id`
                                        WHERE x.`is_approve_show` = '".$status."' AND x.`req_for`='$sessionid'
                                        order by x.`id` desc");
        $apprvcount = mysqli_num_rows($holdcount);
        return $apprvcount;
    }
    function countAllRecords($con, $sessionid,$status) {
        $countQuery = mysqli_query($con, "SELECT x.*, a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`='$sessionid' order by x.`id` desc");       
       
        $count = mysqli_num_rows($countQuery);
        return $count;
    }
    function countpendingRecords($con, $sessionid,$status) {
        $countQuery = mysqli_query($con, "SELECT x.`id`,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`status`,x.`total_amount`,x.`created_on`,   a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`='$sessionid' AND x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6' AND x.`is_approve_show`!='3'");       
       
        $count = mysqli_num_rows($countQuery);
        return $count;
    }
?>