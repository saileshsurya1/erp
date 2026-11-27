<?php
    require_once('../../config.php');
    function checkgroupcount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.*,z.`fullname` FROM `prj_group` x,`mstr_emp` z WHERE x.`created_by`=z.`id` AND x.`status`= '".$status."' AND x.`created_by`= '".$sessionid."' ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }

    function checkgroupholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT a.*,d.id as detailsid,s.name AS sub_name,e.fullname as fullname,d.message_by as mesg_emp FROM prj_group as a LEFT JOIN prj_group_message_history as d on a.id = d.parent_id LEFT JOIN prj_subcategory as s on s.id = a.subcategory_id LEFT JOIN mstr_emp as e on e.id = a.created_by WHERE a.status = '4' AND d.approve_status = '4' AND d.message_by ='" . $sessionid . "' GROUP BY a.id DESC");
        $apprvcount = mysqli_num_rows($holdcount);
        return $apprvcount;
    }

    function allgroupcount($con){
        $detailscount = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `prj_group` x INNER JOIN `mstr_emp` z ON x.`created_by` = z.`id` WHERE x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC");
        $allcount = mysqli_num_rows($detailscount);
        return $allcount;
    }

    // Manage Sub Group Count 
    function checksubgroupcount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.*,z.`fullname` FROM `prj_subgroup` x,`mstr_emp` z WHERE x.`created_by`=z.`id` AND x.`status`= '".$status."' AND x.`created_by`= '".$sessionid."' ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }

    function checksubgroupholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT a.*,d.id as detailsid,s.name AS sub_name,e.fullname as fullname,d.message_by as mesg_emp FROM prj_subgroup as a LEFT JOIN prj_subgroup_message_history as d on a.id = d.parent_id LEFT JOIN prj_group as s on s.id = a.group_id LEFT JOIN mstr_emp as e on e.id = a.created_by WHERE a.status = '4' AND d.approve_status = '4' AND d.message_by ='" . $sessionid . "' GROUP BY a.id DESC");
        $apprvcount = mysqli_num_rows($holdcount);
        return $apprvcount;
    }

    function allsubgroupcount($con){
        $detailscount = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `prj_subgroup` x INNER JOIN `mstr_emp` z ON x.`created_by` = z.`id` WHERE x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC");
        $allcount = mysqli_num_rows($detailscount);
        return $allcount;
    }
    // All Approval Function Part (Approve,Reject,Hold,Release,Recheck)
    function approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        $created_on = date('Y-m-d H:i:s');
        if($main_table!= "" && $approve != ""){
            if($status == 1 || $status == 2 ){
                $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }else if($status == 6){
                $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `created_on`, `message_by`, `remark`, `stage`,`approve_status`) VALUES('$parent_id','$msg','$created_on','$sessionid','$remark','$updatestage_no','$status')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date){
        $created_on = date('Y-m-d H:i:s');
        if($main_table != "" && $approve !=""){
            if($status == 4){
                $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `hold_days`, `created_on`, `message_by`, `remark`, `stage`, `hold_end_date`, `approve_status`) VALUES('$parent_id','$msg','$hold_days','$created_on','$sessionid','$remark','$updatestage_no','$hold_end_date','$status')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function release_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        $created_on = date('Y-m-d H:i:s');
        if($updatestage_no ==0){
            $result = "UPDATE `$main_table` SET `$approve`='0', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        }else{
            $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $parent_id . "";	
        }
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `created_on`, `message_by`, `remark`, `stage`, `approve_status`) VALUES('$parent_id','$msg','$created_on','$sessionid','$remark','$updatestage_no','$status')";
        $sql_query = mysqli_query($con, $sql);
        if($sql_query){
            return 1;
        }else{
            return 2;
        }
    }

    function recheck_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        $created_on = date('Y-m-d H:i:s');
        $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`(`parent_id`, `message`, `created_on`, `message_by`, `remark`, `stage`, `approve_status`) VALUES('$parent_id','$msg','$created_on','$sessionid','$remark','$updatestage_no','$status')";
        $sql_query = mysqli_query($con, $sql);
        if($sql_query){
            return 1;
        }else{
            return 2;
        }
    }

?>

