<?php
   require_once('../../config.php'); 
    //manage state count function
    function checkstatecount($con,$sessionid,$status){
       
        $apprvdcount = mysqli_query($con, "SELECT x.*,z.`fullname` FROM `prj_state` x,`mstr_emp` z WHERE x.`created_by`=z.`id` AND x.`status`= '".$status."' AND x.`created_by`= '".$sessionid."' ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }

    function checkstateholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT a.id,d.id,e.fullname as raiser,emp.fullname as approver 
        FROM prj_state as a 
        LEFT JOIN prj_state_history_details as d on a.id = d.parent_id 
        LEFT JOIN mstr_emp as e on e.id = a.created_by 
        LEFT JOIN mstr_emp as emp on emp.id = d.created_by 
        WHERE a.status = '".$status."' AND d.created_by ='" . $sessionid . "'  GROUP BY a.`id` ");
        $apprvcount = mysqli_num_rows($holdcount);
        return $apprvcount;
    }

    function allstatecount($con){
        $detailscount = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `prj_state` x INNER JOIN `mstr_emp` z ON x.`created_by` = z.`id` WHERE x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC");
        $allcount = mysqli_num_rows($detailscount);
        return $allcount;
    }

    //manage district function
    function checkdistrictcount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.*,y.`sname`,z.`fullname` FROM `prj_district` x,`prj_state` y,`mstr_emp` z WHERE x.`sid`=y.`id` AND x.`created_by`=z.`id` AND x.`status`='".$status."' AND x.`created_by`= '" .$sessionid. "' ORDER BY x.`id` ASC ");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }

    function checkdistrictholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT a.id,d.id,s.id,e.fullname as raiser,emp.fullname as approver 
        FROM prj_district as a 
        LEFT JOIN prj_district_history_details as d on a.id = d.parent_id 
        LEFT JOIN prj_state  as s on a.sid = s.id 
        LEFT JOIN mstr_emp as e on e.id = a.created_by 
        LEFT JOIN mstr_emp as emp on emp.id = d.created_by 
        WHERE a.status = '".$status."' AND d.created_by ='" . $sessionid . "' GROUP BY a.`id` ");
        $apprvcount = mysqli_num_rows($holdcount);
        return $apprvcount;
    }

    function alldistrictcount($con){
        $detailscount = mysqli_query($con, "SELECT x.*,y.`sname`,z.`fullname` FROM `prj_district` x,`prj_state` y,`mstr_emp` z WHERE x.`sid`=y.`id` AND x.`created_by`=z.`id` AND x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC ");
        $allcount = mysqli_num_rows($detailscount);
        return $allcount;
    }


    //manage block function
    function checkblockcount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.*,y.`sname`,m.`fullname`,z.`distname` FROM `prj_block` x,`prj_state` y,`mstr_emp` m,`prj_district` z WHERE x.`sid`=y.`id` AND x.`created_by`=m.`id` AND x.`did`=z.`id`  AND x.`status`='".$status."' AND x.`created_by`= '" .$sessionid. "' ORDER BY x.`id` ASC ");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }

    function checkblockholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT a.id,d.id,s.id,m.fullname,e.id as raiser,emp.fullname as approver 
        FROM prj_block as a 
        LEFT JOIN prj_block_history_details as d on a.id = d.parent_id 
        LEFT JOIN prj_state as s on a.sid = s.id 
        LEFT JOIN prj_district as e on a.did = e.id 
        LEFT JOIN mstr_emp as m on m.id = a.created_by 
        LEFT JOIN mstr_emp as emp on emp.id = d.created_by 
        WHERE a.status = '".$status."' AND d.created_by ='" . $sessionid . "' GROUP BY a.`id` ");
        $apprvcount = mysqli_num_rows($holdcount);
        return $apprvcount;
    }

    function allblockcount($con){
        $detailscount = mysqli_query($con, "SELECT x.*,y.`sname`,m.`fullname`,z.`distname` FROM `prj_block` x,`prj_state` y,`mstr_emp` m,`prj_district` z WHERE x.`sid`=y.`id` AND x.`created_by`=m.`id` AND x.`did`=z.`id` AND x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC ");
        $allcount = mysqli_num_rows($detailscount);
        return $allcount;
    }

    //manage Grampanchayat
    function checkgnpycount($con,$sessionid,$status){
        
        $apprvdcount = mysqli_query($con, "SELECT x.*,y.`sname`,m.`fullname`,z.`distname`,a.`blockname` FROM `prj_gpanchayat` x,`prj_state` y,`mstr_emp` m,`prj_district` z,`prj_block` a WHERE x.`sid`=y.`id` AND x.`created_by`=m.`id` AND x.`did`=z.`id` AND x.`bid`=a.`id` AND x.`status`='".$status."' AND x.`created_by`= '" .$sessionid. "' ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }

    function checkgnpyholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT a.id,d.id,s.id,m.fullname,e.id,b.id as raiser,emp.fullname as approver FROM prj_gpanchayat as a LEFT JOIN prj_gpanchayat_history_details as d on a.id = d.parent_id LEFT JOIN prj_state as s on a.sid = s.id LEFT JOIN prj_district as e on a.did = e.id LEFT JOIN prj_block as b on a.bid = b.id LEFT JOIN mstr_emp as m on m.id = a.created_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.status = '".$status."' AND d.created_by ='" . $sessionid . "' GROUP BY a.`id`");
        $apprvcount = mysqli_num_rows($holdcount);
        return $apprvcount;
    }

    function allgnpycount($con){
        $detailscount = mysqli_query($con, "SELECT x.*,y.`sname`,m.`fullname`,z.`distname`,a.`blockname` FROM `prj_gpanchayat` x,`prj_state` y,`mstr_emp` m,`prj_district` z ,`prj_block` a WHERE x.`sid`=y.`id` AND x.`created_by`=m.`id` AND x.`did`=z.`id` AND x.`bid`=a.`id` AND x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC ");
        $allcount = mysqli_num_rows($detailscount);
        return $allcount;
    }

    // Manage Village
    function checkvillagecount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.*,y.`sname`,m.`fullname`,z.`distname`,a.`blockname`,g.`gpname` FROM `prj_village` x,`prj_state` y,`mstr_emp` m,`prj_district` z,`prj_block` a, `prj_gpanchayat` g WHERE x.`sid`=y.`id` AND x.`created_by`=m.`id` AND x.`did`=z.`id` AND x.`bid`=a.`id` AND x.`gid`=g.`id` AND x.`status`='".$status."' AND x.`created_by`= '" .$sessionid. "' ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }
    function checkvillageholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT a.id,d.id,s.id,m.fullname,g.id,b.id,e.id as raiser,emp.fullname as approver FROM prj_village as a LEFT JOIN prj_village_history_details as d on a.id = d.parent_id LEFT JOIN prj_state as s on a.sid = s.id LEFT JOIN prj_district as e on a.did = e.id LEFT JOIN prj_block as b on a.bid = b.id LEFT JOIN prj_gpanchayat as g on a.gid = g.id LEFT JOIN mstr_emp as m on m.id = a.created_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.status = '".$status."' AND d.created_by ='" . $sessionid . "' GROUP BY a.`id`");
        $apprvcount = mysqli_num_rows($holdcount);
        return $apprvcount;
    }
    function allvillagecount($con){
        $detailscount = mysqli_query($con, "SELECT x.*,y.`sname`,m.`fullname`,z.`distname`,a.`blockname`,g.`gpname` FROM `prj_village` x,`prj_state` y,`mstr_emp` m,`prj_district` z ,`prj_block` a,`prj_gpanchayat` g WHERE x.`sid`=y.`id` AND x.`created_by`=m.`id` AND x.`did`=z.`id` AND x.`bid`=a.`id` AND x.`gid`=g.`id` AND x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC");
        $allcount = mysqli_num_rows($detailscount);
        return $allcount;
    }

    //Manage Habitat
    function checkhabitatcount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.*,y.`sname`,m.`fullname`,z.`distname`,a.`blockname`,g.`gpname`,v.`villagename` FROM `prj_habitat` x,`prj_state` y,`mstr_emp` m,`prj_district` z,`prj_block` a, `prj_gpanchayat` g,`prj_village` v WHERE x.`sid`=y.`id` AND x.`created_by`=m.`id` AND x.`did`=z.`id` AND x.`bid`=a.`id` AND x.`gid`=g.`id`AND x.`vid`=v.`id` AND x.`status`='".$status."' AND x.`created_by`= '" .$sessionid. "' ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }
    function checkhabitatholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT a.id,d.id,s.id,m.fullname,g.id,b.id,v.id,e.id as raiser,emp.fullname as approver FROM prj_habitat as a LEFT JOIN prj_habitat_history_details as d on a.id = d.parent_id LEFT JOIN prj_state as s on a.sid = s.id LEFT JOIN prj_district as e on a.did = e.id LEFT JOIN prj_block as b on a.bid = b.id LEFT JOIN prj_gpanchayat as g on a.gid = g.id LEFT JOIN prj_village as v on a.vid = v.id LEFT JOIN mstr_emp as m on m.id = a.created_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.status = '".$status."' AND d.created_by ='" . $sessionid . "'GROUP BY a.`id`");
        $apprvcount = mysqli_num_rows($holdcount);
        return $apprvcount;
    }
    function allhabitatcount($con){
        $detailscount = mysqli_query($con, "SELECT x.*,y.`sname`,m.`fullname`,z.`distname`,a.`blockname`,g.`gpname`,v.`villagename` FROM `prj_habitat` x,`prj_state` y,`mstr_emp` m,`prj_district` z ,`prj_block` a,`prj_gpanchayat` g, `prj_village` v WHERE x.`sid`=y.`id` AND x.`created_by`=m.`id` AND x.`did`=z.`id` AND x.`bid`=a.`id` AND x.`gid`=g.`id` AND x.`vid`=v.`id` AND x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC");
        $allcount = mysqli_num_rows($detailscount);
        return $allcount;
    }


    // All Approval Function(State,district,block,Garmpanchayat,village,habitat)
    function approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        // echo $parent_id;echo $approve;echo $main_table;echo $details_table;echo $status;echo $updatestage_no;echo $sessionid;echo $msg;echo $remark;exit;
        $created_at = date('Y-m-d H:i:s');
        if($main_table!= "" && $approve != ""){
            if($status == 1 || $status == 2 ){
                $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }else if($status == 6){
                $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `created_at`, `created_by`, `remark`, `stage_no`,`approve_status`) VALUES('$parent_id','$msg','$created_at','$sessionid','$remark','$updatestage_no','$status')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date){
        $created_at = date('Y-m-d H:i:s');
        if($main_table != "" && $approve !=""){
            if($status == 4){
                $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`) VALUES('$parent_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function release_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        $created_at = date('Y-m-d H:i:s');
        if($stage_no ==0){
            $result = "UPDATE `$main_table` SET `$approve`='0', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        }else{
            $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $parent_id . "";	
        }
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `created_at`, `created_by`, `remark`, `stage_no`, `approve_status`) VALUES('$parent_id','$msg','$created_at','$sessionid','$remark','$updatestage_no','$status')";
        $sql_query = mysqli_query($con, $sql);
        if($sql_query){
            return 1;
        }else{
            return 2;
        }
    }

    function recheck_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        $created_at = date('Y-m-d H:i:s');
        $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`(`parent_id`, `message`, `created_at`, `created_by`, `remark`, `stage_no`, `approve_status`) VALUES('$parent_id','$msg','$created_at','$sessionid','$remark','$updatestage_no','$status')";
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