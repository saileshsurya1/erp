<?php

    require_once('../auth.php');
    require_once('../config.php');
    
    $query = "SELECT z.`po_no`, z.`ptrm_type`, z.`prj_id`, z.`unique_id` FROM   `prj_po_order` z WHERE z.`status` = '1' AND z.`ptrm_type` IN ('CORPORATE') ORDER BY z.`id` DESC";    
               
               
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        while ($fetch = mysqli_fetch_object($result)) {
            $result1 = mysqli_query($con,"SELECT x.`pr_no` FROM  `prj_quote_material_vitual_table` x WHERE  x.`unique_id` = '$fetch->unique_id' GROUP BY x.`unique_id`, x.`pr_no` ");  
        $sub_prjct_id_arr = array();
        while ($fetch1 = mysqli_fetch_object($result1)) {

        if($fetch->ptrm_type == 'EPC'){
            $sql_fetchs = mysqli_query($con,"SELECT y.`reqno`,y.`sp_id` FROM `prj_order` x, `prj_requisition` y,`prj_subproject` z, `prj_req_approval` a WHERE x.`project_name` = '$fetch->prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND y.`sp_id`=z.`id` AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'EPC' AND y.`reqno` = '$fetch1->pr_no'");
            $row = mysqli_fetch_object($sql_fetchs);
            $sub_prjct_id = $row->sp_id;
    }
    if($fetch->ptrm_type == 'CORPORATE'){
    
        $sql_fetchs = mysqli_query($con,"SELECT y.`sp_id` FROM `prj_order` x, `prj_requisition` y, `prj_req_approval` a WHERE y.`project_name` = '$fetch->prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'Office' AND y.`reqno` = '$fetch1->pr_no'");
        $row = mysqli_fetch_object($sql_fetchs);
        $sub_prjct_id = $row->sp_id;
        
    }
    if($fetch->ptrm_type == 'CMC'){
        $nw_qr = mysqli_query($con,"SELECT x.`subprj_id` FROM `main_pr_req` x WHERE x.`approval`= '2'   AND x.`project_id`=".$fetch->prj_id." AND x.`cmcpr_no` = '".$fetch1->pr_no."'");
        $nw_ft = mysqli_fetch_object($nw_qr);
        $sub_prjct_id = $nw_ft->subprj_id;
    }
    if($fetch->ptrm_type == 'RESCO CMC'){
    
      $rsc_qry = mysqli_query($con,"SELECT x.`subprj_id` FROM `resco_pr_req` x WHERE x.`approval`= '1' AND x.`project_id`=".$fetch->prj_id." AND x.`rescopr_no` = '".$fetch1->pr_no."'");
      $rsco_ft = mysqli_fetch_object($rsc_qry);
      $sub_prjct_id = $rsco_ft->subprj_id;
    }
    if($fetch->ptrm_type == 'ASSETS'){
        $aset_qry = mysqli_query($con,"SELECT x.* FROM `aset_pr` x WHERE x.`status`= '1' AND x.`project`=".$fetch->prj_id." AND x.`aset_pr_no` = '".$fetch1->pr_no."'");
        $aset_ft = mysqli_fetch_object($aset_qry);
         $sub_prjct_id = $aset_ft->sub_prj;
    }

    array_push($sub_prjct_id_arr, $sub_prjct_id);

          

   }
   $sub_prjct_id_arr = array_unique($sub_prjct_id_arr);
   $sub_prjct_id1 = implode(',', $sub_prjct_id_arr);
   $result1 = mysqli_query($con,"UPDATE `prj_po_order` SET `sp_id` = '$sub_prjct_id1' WHERE `po_no` = '$fetch->po_no'");
   } 
}    
?>