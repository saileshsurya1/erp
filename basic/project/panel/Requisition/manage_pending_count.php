<?php
    require_once('../../../config.php');
    //Manage pending count EPC Requisition
    
    //- For pending Hold
    function pend_holdcunt($con,$sessionid,$approve){
        $query1 = "SELECT x.`id` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'EPC' AND a.`approve` IN ('4')  AND a.`approved_by`='$sessionid' ORDER BY x.`id` DESC";
   
        $statement1 = mysqli_query($con, $query1);
        $holdcount = mysqli_num_rows($statement1);
        return $holdcount;

    }
    //- for all 
    function all_cunt($con){
        $query = mysqli_query($con, "SELECT x.`id`,x.`sp_id`,x.`placed_by`, y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve`,y.id as pid,a.`current_stage`,m.`fullname` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c, `mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.placed_by = m.id AND x.`project_type` = 'EPC' ORDER BY x.`id` DESC");
        $al_cunt = mysqli_num_rows($query);
        return $al_cunt;
    }
    //- for all recheck
    function all_reject_cunt($con){
        
        $query = "SELECT x.`id` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'EPC' AND a.`approve` IN ('6') ORDER BY x.`id` DESC";
   
        $statement = mysqli_query($con, $query);
        $recheckcount = mysqli_num_rows($statement);
        return $recheckcount;
        
    }
    //- For all Hold
    function all_holdcunt($con){
        $query1 = "SELECT x.`id` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'EPC' AND a.`approve` IN ('4') ORDER BY x.`id` DESC";
   
        $statement1 = mysqli_query($con, $query1);
        $holdcount = mysqli_num_rows($statement1);
        return $holdcount;

    }
    //Manage pending count EPC Requisition end 


    //Manage pending count Office Requisition start
    //- For pending Hold
    function office_pend_holdcunt($con,$sessionid,$approve){
        $query1 = "SELECT x.`id` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`sub_work` = c.`id` AND x.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND a.`approve` IN ('4')  AND a.`approved_by`='$sessionid' ORDER BY x.`created_on` DESC";
   
        $statement1 = mysqli_query($con, $query1);
        $holdcount = mysqli_num_rows($statement1);
        return $holdcount;

    }
    //- for all 
    function office_all_cunt($con){
        $query = mysqli_query($con, "SELECT x.`id` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`sub_work` = c.`id` AND x.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on` DESC");
        $al_cunt = mysqli_num_rows($query);
        return $al_cunt;
    }
    //- for all recheck
    function office_all_reject_cunt($con){
        
        $query = "SELECT x.`id` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`sub_work` = c.`id` AND x.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND a.`approve` IN ('6') ORDER BY x.`created_on` DESC ";
   
        $statement = mysqli_query($con, $query);
        $recheckcount = mysqli_num_rows($statement);
        return $recheckcount;
        
    }
    //- For all Hold
    function office_all_holdcunt($con){
        $query1 = "SELECT x.`id` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`sub_work` = c.`id` AND x.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND a.`approve` IN ('4') ORDER BY x.`created_on` DESC ";
   
        $statement1 = mysqli_query($con, $query1);
        $holdcount = mysqli_num_rows($statement1);
        return $holdcount;

    }

    //Manage pending count Office Requisition end

?>