<?php
    require_once('../../../config.php'); 

    function paymentdataAllcount($con,$sessionid){
        $allcount = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.`prj_org_id`, a.`fullname`, b.`pname`,o.`organisation` FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE x.`is_approve_show` IN (0, 1, 2, 3, 4,5, 6) AND o.`organisation` != 'Surya Infrastructure Pvt Ltd' AND x.`req_by`= '".$sessionid."'  ORDER BY x.`id` ASC");
        $apprvallcount = mysqli_num_rows($allcount);
        return $apprvallcount;
    }

    function paymentdatacount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.created_by,x.`prj_org_id`, a.`fullname`, b.`pname`,o.`organisation` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b,`prj_organisation` o WHERE x.`req_for`=a.`id`AND x.`project_id`=b.`id` AND x.`prj_org_id` = o.`id`  AND o.`organisation` != 'Surya Infrastructure Pvt Ltd' AND x.`is_approve_show`= '".$status."' AND x.`created_by`= '".$sessionid."'  ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }

    function paymentdataholdcount($con,$sessionid,$status){
       
        $holdcount = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.created_by,x.`prj_org_id`, b.`pname`,o.`organisation`,d.id,e.fullname as raiser,emp.fullname as approver FROM exp_payment_request as x LEFT JOIN exp_pyrq_aprvl_rcrd as d on x.id = d.exp_pyrq_id LEFT JOIN mstr_emp as e on e.id = x.created_by LEFT JOIN mstr_emp as emp on emp.id = d.aprvr_id INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE x.is_approve_show = '".$status."' AND o.`organisation` != 'Surya Infrastructure Pvt Ltd' AND d.aprvr_id ='" . $sessionid . "'   GROUP BY x.id DESC ");
        $apprvholdcount = mysqli_num_rows($holdcount);
        return $apprvholdcount;
    }

    function paymentpendingdatacount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.project_id,x.prj_org_id,x.sub_project_id,x.created_by,x.`purpose`, a.`fullname`, b.`pname`,o.`organisation`,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE o.`organisation` != 'Surya Infrastructure Pvt Ltd' AND (x.is_approve_show = '2' OR x.is_approve_show = '0')AND x.`req_by`= '" . $sessionid . "' ");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }


    //Infra Payment request by me
    function infrpaymentdatacount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.created_by,x.`prj_org_id`, a.`fullname`, b.`pname`,o.`organisation` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b,`prj_organisation` o WHERE x.`req_for`=a.`id`AND x.`project_id`=b.`id` AND x.`prj_org_id` = o.`id`  AND o.`organisation` = 'Surya Infrastructure Pvt Ltd' AND x.`is_approve_show`= '".$status."' AND x.`created_by`= '".$sessionid."'  ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }

    function infrpaymentdataholdcount($con,$sessionid,$status){
       
        $holdcount = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.created_by,x.`prj_org_id`, b.`pname`,o.`organisation`,d.id,e.fullname as raiser,emp.fullname as approver FROM exp_payment_request as x LEFT JOIN exp_pyrq_aprvl_rcrd as d on x.id = d.exp_pyrq_id LEFT JOIN mstr_emp as e on e.id = x.created_by LEFT JOIN mstr_emp as emp on emp.id = d.aprvr_id INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE x.is_approve_show = '".$status."' AND o.`organisation` = 'Surya Infrastructure Pvt Ltd' AND d.aprvr_id ='" . $sessionid . "'   GROUP BY x.id DESC ");
        $apprvholdcount = mysqli_num_rows($holdcount);
        return $apprvholdcount;
    }

    function infrpaymentdataAllcount($con,$sessionid){
        $allcount = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.`prj_org_id`, a.`fullname`, b.`pname`,o.`organisation` FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE x.`is_approve_show` IN (0, 1, 2, 3, 4,5, 6) AND o.`organisation` = 'Surya Infrastructure Pvt Ltd' AND x.`req_by`= '".$sessionid."'  ORDER BY x.`id` ASC");
        $apprvallcount = mysqli_num_rows($allcount);
        return $apprvallcount;
    }

    function infrapaymentpendingdatacount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.project_id,x.prj_org_id,x.sub_project_id,x.created_by,x.`purpose`, a.`fullname`, b.`pname`,o.`organisation`,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE o.`organisation` = 'Surya Infrastructure Pvt Ltd' AND (x.is_approve_show = '2' OR x.is_approve_show = '0')AND x.`req_by`= '" . $sessionid . "' ");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }

    // All Approval Function
    function approval_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$apstatus,$apprvstageno,$group_id){
        // echo $parent_id;echo $approve;echo $main_table;echo $details_table;echo $status;echo $updatestage_no;echo $sessionid;echo $msg;echo $remark;exit;
        $created_at = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $hold_end_date = '0000-00-00';
        $hold_days ='0';
        // $approved_by = '0';
        if($main_table!= "" && $approve != ""){
            if($status == 1 || $status == 2 ){
                //echo "UPDATE '$main_table' SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $exp_pyrq_id . "";
                $result = "UPDATE $main_table SET `$approve`='$status', stg_count_progrs='$updatestage_no', approved_by='$sessionid' WHERE id = " . $exp_pyrq_id . "";
                $sqldt = mysqli_query($con, $result);
            }else if($status == 6){
                $result = "UPDATE $main_table SET `$approve`='$status', stg_count_progrs='$updatestage_no', approved_by='$sessionid' WHERE id = " . $exp_pyrq_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $sql="INSERT INTO `$details_table`( `exp_pyrq_id`, `aprvl_msg`, `hold_days`, `aprvr_id`, `created_on`, `action`, `aprvl_stg`, `hold_end_date`, `approve_status`, `ip_address`,`group_id`) VALUES('$exp_pyrq_id','$msg','$hold_days','$sessionid','$created_at','$remark','$apprvstageno','$hold_end_date','$apstatus','$ip_address','$group_id')";
        $sql_query = mysqli_query($con, $sql);
        // exit;
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function hold_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date,$group_id){
        $created_at = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        if($main_table != "" && $approve !=""){
            if($status == 4){
                $result = "UPDATE $main_table SET `$approve`='$status',stg_count_progrs='$updatestage_no' ,approved_by='$sessionid' WHERE id = " . $exp_pyrq_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        //echo "INSERT INTO `$details_table`( `exp_pyrq_id`, `aprvl_msg`, `hold_days`, `aprvr_id`, `created_on`, `action`, `aprvl_stg`, `hold_end_date`, `approve_status`, `ip_address`) VALUES('$exp_pyrq_id','$msg','$hold_days','$sessionid','$created_at','$remark','$updatestage_no','$hold_end_date','$status','$ip_address')";exit;
        $sql="INSERT INTO `$details_table`( `exp_pyrq_id`, `aprvl_msg`, `hold_days`, `aprvr_id`, `created_on`, `action`, `aprvl_stg`, `hold_end_date`, `approve_status`, `ip_address`,`group_id`) VALUES('$exp_pyrq_id','$msg','$hold_days','$sessionid','$created_at','$remark','$updatestage_no','$hold_end_date','$status','$ip_address','$group_id')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function release_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$group_id){
        //echo $exp_pyrq_id;echo $approve;echo $main_table;echo $details_table;echo $status;echo $updatestage_no;echo $sessionid;echo $msg;echo $remark;
        $created_at = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $hold_end_date = '0000-00-00';
        $hold_days ='0';
        if($stage_no ==0){
            $result = "UPDATE $main_table SET `$approve`='0', stg_count_progrs='$updatestage_no' ,approved_by='$sessionid' WHERE id = " . $exp_pyrq_id . "";
        }else{
            $result = "UPDATE $main_table SET `$approve`='2' WHERE id = " . $exp_pyrq_id . "";	
        }
        $sqldt = mysqli_query($con, $result);
        
        $sql="INSERT INTO `$details_table`( `exp_pyrq_id`, `aprvl_msg`, `hold_days`, `aprvr_id`, `created_on`, `action`, `aprvl_stg`, `hold_end_date`, `approve_status`, `ip_address`,`group_id`) VALUES('$exp_pyrq_id','$msg','$hold_days','$sessionid','$created_at','$remark','$updatestage_no','$hold_end_date','95','$ip_address','$group_id')";
        $sql_query = mysqli_query($con, $sql);
        if($sql_query){
            $expnmsg_sql=  "UPDATE $details_table SET `approve_status` ='96'  WHERE exp_pyrq_id = '".$exp_pyrq_id."' AND approve_status= 4";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            return 1;
        }else{
            return 2;
        }
    }

    function recheck_details($con,$exp_pyrq_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$group_id){
        $created_at = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $hold_end_date = '0000-00-00';
        $hold_days ='0';
        $result = "UPDATE $main_table SET `$approve`='$status',stg_count_progrs='$updatestage_no' ,approved_by='$sessionid' WHERE id = " . $exp_pyrq_id . "";
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`(`exp_pyrq_id`, `aprvl_msg`, `hold_days`, `aprvr_id`, `created_on`, `action`, `aprvl_stg`, `hold_end_date`, `approve_status`, `ip_address`,`group_id`) VALUES('$exp_pyrq_id','$msg','$hold_days','$sessionid','$created_at','$remark','$updatestage_no','$hold_end_date','$status','$ip_address','$group_id')";
        $sql_query = mysqli_query($con, $sql);
        if($sql_query){
            return 1;
        }else{
            return 2;
        }
    }


    function pendingcount($con,$stage_no,$stat,$createddate,$menuid,$created_by){
        $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
        $getapproval=mysqli_fetch_object($approval_sqry);
        $parent_id = $getapproval->id;
        $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
        $stage_number = mysqli_num_rows($approval_sqrydtls1);
        if($stage_number==0){
            $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
            $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
            $dtls_emp_type = $getapproval_final->emp_type;
        }else{
            $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
            $getapproval_emp=mysqli_fetch_object($approval_emp);
            $dtls_emp_type = $getapproval_emp->emp_type;
        }
        $dept_id=getdeptid($con,$created_by);
        $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
        $appr_arr=explode(",",$approvar);
        return $appr_arr;
    }
?>
