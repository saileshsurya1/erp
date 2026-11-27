<?php
    require_once('../../config.php');    
//     function checkpaymentcount($con,$sessionid,$status){
//         $apprvdcount = mysqli_query($con, "SELECT x.*,  a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`='$sessionid' AND x.`is_approve_show`= '".$status."' order by x.`id` desc");
//         $apprvcount = mysqli_num_rows($apprvdcount);
//         return $apprvcount;        
//     }
//     function checkpaymentholdcount($con,$sessionid,$status){
//         $holdcount = mysqli_query($con, "SELECT x.*, a.`fullname`, b.`pname`
//                                         FROM `exp_payment_request` x
//                                         JOIN `mstr_emp` a ON x.`req_for` = a.`id`
//                                         JOIN `prj_project` b ON x.`project_id` = b.`id`
//                                         WHERE x.`is_approve_show` = '".$status."' AND x.`req_for`='$sessionid'
//                                         order by x.`id` desc");
//         $apprvcount = mysqli_num_rows($holdcount);
//         return $apprvcount;
//     }
//     function countAllRecords($con, $sessionid,$status) {
//         $countQuery = mysqli_query($con, "SELECT x.*, a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`='$sessionid' order by x.`id` desc");       
       
//         $count = mysqli_num_rows($countQuery);
//         return $count;
//     }
//     function countpendingRecords($con, $sessionid,$status) {
//         $countQuery = mysqli_query($con, "SELECT x.`id`,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`status`,x.`total_amount`,x.`created_on`,   a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`='$sessionid' AND x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6' AND x.`is_approve_show`!='3'");       
       
//         $count = mysqli_num_rows($countQuery);
//         return $count;
//     }

        function paymentfordatacount($con,$sessionid,$status){
            //echo "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.created_by,x.`prj_org_id`, a.`fullname`, b.`pname`,o.`organisation` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b,`prj_organisation` o WHERE x.`req_for`=a.`id`AND x.`project_id`=b.`id` AND x.`prj_org_id` = o.`id`  AND x.`is_approve_show`= '".$status."' AND x.`created_by`= '".$sessionid."' AND x.`req_for`= '".$sessionid."'  ORDER BY x.`id` ASC";
            $apprvdcount = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.created_by,x.`prj_org_id`, a.`fullname`, b.`pname`,o.`organisation` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b,`prj_organisation` o WHERE x.`req_for`=a.`id`AND x.`project_id`=b.`id` AND x.`prj_org_id` = o.`id`  AND x.`is_approve_show`= '".$status."' AND x.`created_by`= '".$sessionid."' AND x.`req_for`= '".$sessionid."' ORDER BY x.`id` ASC");
            $apprvcount = mysqli_num_rows($apprvdcount);
            return $apprvcount;
        }
    
        function paymentfordataholdcount($con,$sessionid,$status){
           
            $holdcount = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.created_by,x.`prj_org_id`, b.`pname`,o.`organisation`,d.id,e.fullname as raiser,emp.fullname as approver FROM exp_payment_request as x LEFT JOIN exp_pyrq_aprvl_rcrd as d on x.id = d.exp_pyrq_id LEFT JOIN mstr_emp as e on e.id = x.created_by LEFT JOIN mstr_emp as emp on emp.id = d.aprvr_id INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE x.is_approve_show = '".$status."' AND d.aprvr_id ='" . $sessionid . "'   GROUP BY x.id DESC ");
            $apprvholdcount = mysqli_num_rows($holdcount);
            return $apprvholdcount;
        }
    
        function paymentfordataAllcount($con,$sessionid){
            $allcount = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.`prj_org_id`, a.`fullname`, b.`pname`,o.`organisation` FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE x.`is_approve_show` IN (0, 1, 2, 3, 4,5, 6) AND x.`req_for`= '".$sessionid."'  ORDER BY x.`id` ASC");
            $apprvallcount = mysqli_num_rows($allcount);
            return $apprvallcount;
        }
    
    
        function paymentforpendingdatacount($con,$sessionid,$status){
            $apprvdcount = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.project_id,x.prj_org_id,x.sub_project_id,x.created_by,x.`purpose`, a.`fullname`, b.`pname`,o.`organisation`,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE (x.is_approve_show = '2' OR x.is_approve_show = '0')AND x.`req_for`= '" . $sessionid . "' ");
            $apprvcount = mysqli_num_rows($apprvdcount);
            return $apprvcount;
        }
?>