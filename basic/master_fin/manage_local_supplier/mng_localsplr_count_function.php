<?php
    function checksuppliercount($con,$sessionid,$status){
        
        $apprvdcount = mysqli_query($con, "SELECT x.*,y.`sname`,m.`fullname` FROM `fin_local_supplier` x,`prj_state` y,`mstr_emp` m WHERE x.`supplyplace`=y.`id` AND x.`created_by`=m.`id` AND x.`isapprove`='".$status."' AND x.`created_by`= '" .$sessionid. "' ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }
    
    function allsuppliercount($con){
        $detailscount = mysqli_query($con, "SELECT x.*,y.`sname`,m.`fullname` FROM `fin_local_supplier` x,`prj_state` y,`mstr_emp` m WHERE x.`supplyplace`=y.`id` AND x.`created_by`=m.`id` AND x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC");
        $allcount = mysqli_num_rows($detailscount);
        return $allcount;
    }
    
    function checksupplierholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT a.*, d.id as detailsid, s.sname, m.fullname as fullname, d.created_by as mesg_emp FROM fin_local_supplier as a LEFT JOIN fin_local_supplier_history_details as d on a.id = d.supplier_id LEFT JOIN prj_state as s on a.supplyplace = s.id LEFT JOIN mstr_emp as m on m.id = a.created_by WHERE a.isapprove = '4' AND d.status = '4' AND d.created_by ='" . $sessionid . "' GROUP BY a.id DESC");
        $apprvcount = mysqli_num_rows($holdcount);
        return $apprvcount;
    }


    

?>