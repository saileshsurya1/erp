<?php
    require_once('../../config.php'); 

    function payapprldataholdcount($con,$sessionid,$status){
        
        $holdcount = mysqli_query($con, "SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for`, x.`req_for_emp_code`, x.`dr_cr_balnc`,x. `credit_limit`, x.`project_id`,x. `sub_project_id`,x. `bill_milestone`,x. `dept_id`,x. `purpose`,x. `total_amount`, x.`amt_range_id`, x.`ttl_stg`, x.`stg_count_progrs`, x.`nxt_aprvl_stage`, x.`is_approve_show`,x. `payment_status`,x. `created_by`,x. `created_on`, x.`status`,x. `bank_payment_sts`,x. `prj_org_id`,x. `pay_type`,x.approved_by , a.`fullname`, b.`pname`,o.`organisation`,sp.spname,his.id AS detailsid,e.fullname AS crfullname,emp.fullname AS empfullname ,d.`dept_name` FROM exp_payment_request AS x LEFT JOIN exp_pyrq_aprvl_rcrd AS his ON x.id = his.exp_pyrq_id LEFT JOIN mstr_emp AS e ON e.id = x.created_by LEFT JOIN mstr_emp AS emp ON emp.id = his.aprvr_id  INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id`  INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id`  INNER JOIN `hr_department` d ON x.`dept_id` = d.`id` WHERE o.`organisation` != 'Surya Infrastructure Pvt Ltd'  AND x.is_approve_show = '".$status."'  AND x.approved_by ='" . $sessionid . "' GROUP BY x.id DESC ");
        $apprvholdcount = mysqli_num_rows($holdcount);
        return $apprvholdcount;
    }
    
    function infpayapprldataholdcount($con,$sessionid,$status){
        
        $holdcount = mysqli_query($con, "SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for`, x.`req_for_emp_code`, x.`dr_cr_balnc`,x. `credit_limit`, x.`project_id`,x. `sub_project_id`,x. `bill_milestone`,x. `dept_id`,x. `purpose`,x. `total_amount`, x.`amt_range_id`, x.`ttl_stg`, x.`stg_count_progrs`, x.`nxt_aprvl_stage`, x.`is_approve_show`,x. `payment_status`,x. `created_by`,x. `created_on`, x.`status`,x. `bank_payment_sts`,x. `prj_org_id`,x. `pay_type`,x.approved_by , a.`fullname`, b.`pname`,o.`organisation`,sp.spname,his.id AS detailsid,e.fullname AS crfullname,emp.fullname AS empfullname ,d.`dept_name` FROM exp_payment_request AS x LEFT JOIN exp_pyrq_aprvl_rcrd AS his ON x.id = his.exp_pyrq_id LEFT JOIN mstr_emp AS e ON e.id = x.created_by LEFT JOIN mstr_emp AS emp ON emp.id = his.aprvr_id  INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id`  INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id`  INNER JOIN `hr_department` d ON x.`dept_id` = d.`id` WHERE o.`organisation` = 'Surya Infrastructure Pvt Ltd'  AND x.is_approve_show = '".$status."'  AND x.approved_by ='" . $sessionid . "' GROUP BY x.id DESC ");
        $apprvholdcount = mysqli_num_rows($holdcount);
        return $apprvholdcount;
    }
?>