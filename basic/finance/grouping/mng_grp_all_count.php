<?php
    require_once('../../config.php'); 
    // Manage Head 
    function headddatacount($con,$sessionid,$status){
        //echo "SELECT x.headnm,x.created_by,x.status,z.`fullname`,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_head` x,`mstr_emp` z ,`fin_grouping_head_hstry_dtls` h WHERE x.`created_by`=z.`id` AND x.`id` = h.`parent_id` AND x.`status`= '".$status."' AND y.`approve_status`= '".$status."'   ORDER BY x.`id` ASC";
        $apprvdcount = mysqli_query($con, "SELECT x.headnm,x.created_by,x.status,z.`fullname`,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_head` x,`mstr_emp` z ,`fin_grouping_head_hstry_dtls` h WHERE x.`created_by`=z.`id` AND x.`id` = h.`parent_id` AND x.`status`= '".$status."' AND h.`approve_status`= '".$status."'   ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }

    function headdataholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT a.id,d.id,e.fullname as raiser,emp.fullname as approver FROM fin_grouping_head as a LEFT JOIN fin_grouping_head_hstry_dtls as d on a.id = d.parent_id LEFT JOIN mstr_emp as e on e.id = a.created_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.status = '".$status."' AND d.created_by ='" . $sessionid . "' GROUP BY a.id ");
        $apprvholdcount = mysqli_num_rows($holdcount);
        return $apprvholdcount;
    }

    function headdataAllcount($con){
        $allcount = mysqli_query($con, "SELECT x.headnm,x.created_by,x.status,m.`fullname` FROM `fin_grouping_head` x INNER JOIN `mstr_emp` m ON x.created_by = m.id WHERE x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC");
        $apprvallcount = mysqli_num_rows($allcount);
        return $apprvallcount;
    }

    // Manage Group
    function groupddatacount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.id,x.groupnm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,m.fullname,y.headnm,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_group` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN fin_grouping_group_hstry_dtls h ON x.id = h.parent_id WHERE x.`status`= '".$status."' AND  h.`approve_status`= '".$status."' ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }
    function groupdataholdcount($con,$sessionid,$status){
        
        $holdcount = mysqli_query($con, "SELECT a.id,a.groupnm,a.status,a.created_on,a.stage_no,a.created_by,a.headid,y.headnm,d.id,e.fullname as raiser,emp.fullname as approver FROM fin_grouping_group  as a LEFT JOIN fin_grouping_group_hstry_dtls  as d on a.id = d.parent_id LEFT JOIN mstr_emp as e on e.id = a.created_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by INNER JOIN `fin_grouping_head` y ON a.`headid` = y.`id` WHERE a.status = '".$status."' AND d.created_by ='" . $sessionid . "' GROUP BY a.id DESC ");
        $apprvholdcount = mysqli_num_rows($holdcount);
        return $apprvholdcount;
    }
    function groupdataAllcount($con){
        $allcount = mysqli_query($con, "SELECT x.id,x.groupnm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,m.fullname,y.headnm FROM `fin_grouping_group` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` WHERE x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC");
        $apprvallcount = mysqli_num_rows($allcount);
        return $apprvallcount;
    }


    // Manage Sub Group
    function subgrpddatacount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.id,x.subgrpnm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,m.fullname,y.headnm,g.groupnm,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_subgroup` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN fin_grouping_subgroup_hstry_dtls h ON x.id = h.parent_id WHERE x.`status`= '".$status."' AND  h.`approve_status`= '".$status."' ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }
    function subgrpdataholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT a.id,a.subgrpnm,a.status,a.created_on,a.stage_no,a.created_by,a.headid,a.groupid,y.headnm,g.groupnm,d.id,e.fullname as raiser,emp.fullname as approver FROM fin_grouping_subgroup  as a LEFT JOIN fin_grouping_subgroup_hstry_dtls  as d on a.id = d.parent_id LEFT JOIN mstr_emp as e on e.id = a.created_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by INNER JOIN `fin_grouping_head` y ON a.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON a.`groupid` = g.`id` WHERE a.status = '".$status."' AND d.created_by ='" . $sessionid . "' GROUP BY a.id DESC ");
        $apprvholdcount = mysqli_num_rows($holdcount);
        return $apprvholdcount;
    }
    function subgrpdataAllcount($con){
        
        $allcount = mysqli_query($con, "SELECT x.id,x.subgrpnm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,m.fullname,y.headnm,g.groupnm FROM `fin_grouping_subgroup` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` WHERE x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC");
        $apprvallcount = mysqli_num_rows($allcount);
        return $apprvallcount;
    }

    //Manage Type Count
    function typeddatacount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm ,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_type` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` INNER JOIN fin_grouping_type_hstry_dtls h ON x.id = h.parent_id WHERE x.`status`= '".$status."' AND  h.`approve_status`= '".$status."' ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }
    function typedataholdcount($con,$sessionid,$status){
       
        $holdcount = mysqli_query($con, "SELECT a.id,a.typenm,a.status,a.created_on,a.stage_no,a.created_by,a.headid,a.groupid,a.subgrpid,y.headnm,g.groupnm,s.subgrpnm,d.id,e.fullname as raiser,emp.fullname as approver FROM fin_grouping_type  as a LEFT JOIN fin_grouping_type_hstry_dtls  as d on a.id = d.parent_id LEFT JOIN mstr_emp as e on e.id = a.created_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by INNER JOIN `fin_grouping_head` y ON a.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON a.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON a.`subgrpid` = s.`id` WHERE a.status = '".$status."' AND d.created_by ='" . $sessionid . "' GROUP BY a.id DESC ");
        $apprvholdcount = mysqli_num_rows($holdcount);
        return $apprvholdcount;
    }
    function typedataAllcount($con){
        
        $allcount = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm FROM `fin_grouping_type` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` WHERE x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC");
        $apprvallcount = mysqli_num_rows($allcount);
        return $apprvallcount;
    }

    function subtypeddatacount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.id, x.subtypenm, x.undergrp, x.grptypnm, x.mstr_tbl_id, x.lnkwith, x.col_nm, x.created_by, x.created_on, x.status, x.stage_no, m.fullname,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_subtype` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN fin_grouping_subtype_hstry_dtls h ON x.id = h.parent_id WHERE x.`status`= '".$status."' AND h.`approve_status`= '".$status."' ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }
    function subtypedataholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT x.id,x.subtypenm,x.undergrp,x.grptypnm,x.mstr_tbl_id,x.lnkwith,x.col_nm,x.created_by,x.created_on,x.status,x.stage_no,d.id AS detailsid,e.fullname AS fullname,emp.fullname AS fullname FROM fin_grouping_subtype AS x LEFT JOIN fin_grouping_subtype_hstry_dtls AS d ON x.id = d.parent_id LEFT JOIN mstr_emp AS e ON e.id = x.created_by LEFT JOIN mstr_emp AS emp ON emp.id = d.created_by WHERE x.status = '".$status."' AND d.created_by ='" . $sessionid . "' GROUP BY x.id DESC ");
        $apprvholdcount = mysqli_num_rows($holdcount);
        return $apprvholdcount;
    }
    function subtypedataAllcount($con){
        
        $allcount = mysqli_query($con, "SELECT x.id, x.subtypenm, x.undergrp, x.grptypnm, x.mstr_tbl_id, x.lnkwith, x.col_nm, x.created_by, x.created_on, x.status, x.stage_no, m.fullname FROM `fin_grouping_subtype` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC");
        $apprvallcount = mysqli_num_rows($allcount);
        return $apprvallcount;
    }

    // All Approval Function(State,district,block,Garmpanchayat,village,habitat)
    function approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        // echo $parent_id;echo $approve;echo $main_table;echo $details_table;echo $status;echo $updatestage_no;echo $sessionid;echo $msg;echo $remark;exit;
        $created_at = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $hold_end_date = '0000-00-00';
        $hold_days ='0';
        if($main_table!= "" && $approve != ""){
            if($status == 1 || $status == 2 ){
                //echo "UPDATE $main_table SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
                $result = "UPDATE $main_table SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }else if($status == 6){
                $result = "UPDATE $main_table SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $sql="INSERT INTO `$details_table`( `parent_id`, `message`,`hold_days`, `created_at`, `created_by`, `remark`, `stage_no`,`hold_end_date`,`approve_status`,`ip_address`) VALUES('$parent_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status','$ip_address')";
        $sql_query = mysqli_query($con, $sql);
        // exit;
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date){
        $created_at = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        if($main_table != "" && $approve !=""){
            if($status == 4){
                $result = "UPDATE $main_table SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`,`ip_address`) VALUES('$parent_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status','$ip_address')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function release_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        $created_at = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $hold_end_date = '0000-00-00';
        $hold_days ='0';
        if($updatestage_no ==0){
            $status='0';
            $result = "UPDATE $main_table SET `$approve`='0', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        }else{
            $status='2';
            $result = "UPDATE $main_table SET `$approve`='2' WHERE id = " . $parent_id . "";	
        }
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`( `parent_id`, `message`,`hold_days`, `created_at`, `created_by`, `remark`, `stage_no`,`hold_end_date`,`approve_status`,`ip_address`) VALUES('$parent_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status','$ip_address')";
        $sql_query = mysqli_query($con, $sql);
        if($sql_query){
            return 1;
        }else{
            return 2;
        }
    }

    function recheck_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        $created_at = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $hold_end_date = '0000-00-00';
        $hold_days ='0';
        $result = "UPDATE $main_table SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`(`parent_id`, `message`,`hold_days`, `created_at`, `created_by`, `remark`, `stage_no`,`hold_end_date`,`approve_status`,`ip_address`) VALUES('$parent_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status','$ip_address')";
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