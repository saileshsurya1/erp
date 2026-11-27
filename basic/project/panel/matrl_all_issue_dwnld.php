<?php 
    //require_once('../../auth.php'); 
    require_once('../../config.php');
    
    $filename="Material_Issue_Report.csv";
	$file = fopen($filename,"w");
    
    $sql = "SELECT x.`id`, x.`req_no`,x.`date_req`, y.`pname`,z.`spname`, c.`sub_bms`, d.`fullname`, e.`vendor_name`, f.`inventory_name`,
    x.`first_stage_aprrove`,x.`matrl_status` FROM `prj_material_rqst` x, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c, `mstr_emp` d,
    `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`bms` = c.`id` AND x.`sp_id` = z.`id` AND x.`req_by` = d.`id` AND 
    x.`vndr_id` = e.`id` AND x.`godown` = f.`id` AND x.`first_stage_aprrove`='1' ORDER BY x.`created_on` DESC";
    
    $result = mysqli_query($con,$sql);
    
    $i=1;
    
    $column_header = array("Sl.No.","Req No","Req Date","Project Name","Sub Project","Billing Milestone","Requested By",
    "Vendor","Godown","Material Name","Available in Godown","Requested Total","Received Total","Consumed Total","Reqd. Qty","Disp Qty","Pend Qty");
	fputcsv($file,$column_header);
	  
    while($fetchp=mysqli_fetch_object($result))
    {
        $sql_mat = "SELECT y.*, z.`material_name`,z.`id`,x.`req_no` FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y, `prj_material` z 
        WHERE x.`id` = $fetchp->id AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = z.`id` ";
        
        $mat_fetchs = mysqli_query($con,$sql_mat);
        
        while($fetchm=mysqli_fetch_object($mat_fetchs))
        {
            $sql_disp = mysqli_query($con,"SELECT SUM(y.issued_qty) as total_disp  FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y, `prj_material` z WHERE y.`reqno` = '$fetchm->req_no' AND x.`unique_id` = y.`unique_id` AND y.`matid` = z.`id` and y.`matid`='$fetchm->mat_id' AND x.`first_stage_aprrove`!='3'");
            $fetch_disp = mysqli_fetch_object($sql_disp);
            $disp_qty=$fetch_disp->total_disp;
            
            $Data = array($i,$fetchp->req_no,$fetchp->date_req,$fetchp->pname,$fetchp->spname,$fetchp->sub_bms,$fetchp->fullname,$fetchp->vendor_name,
            $fetchp->inventory_name,$fetchm->material_name,$fetchm->avl_qty,$fetchm->apv_qty,$fetchm->rcv_qty,$fetchm->cnsm_qty,$fetchm->reqd_qty,
            $disp_qty,$fetchm->reqd_qty-$disp_qty);
	        fputcsv($file,$Data);
	        
	        $i++;
        }
        
    }
    
     fclose($file);

	  header("Content-Description: File Transfer");
	  header("Content-Disposition: attachment; filename=" . $filename);
	  header("Content-Type: application/csv");
	  header("Content-Type: text/html");

	  readfile($filename);
	  unlink($filename);
?>