<?php
$filename = 'all_rate_rqst_dwld.csv';
header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");
    header("Content-Type: text/html");
    require_once('../../auth.php');
    require_once('../../config.php');
    
    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No.", "RR No.", "Date", "Material", "Total Amount", "GST Amount", "Final Amount", "Supplier", "Project Type", "Project", "Sub Project",  "Raised By", "Organisation","Transportation","Pay Terms","Delivery Schedule","Others", "Status");
    fputcsv($file, $column_headers);

    $query = "SELECT x.*,y.`pname`,z.`fullname`, a.`prj_type`, o.`id` as o_id, o.`organisation` FROM `pur_rate_request` x,`prj_project`y,`mstr_emp` z,`mstr_rate_rqst_type` a, `prj_organisation` o WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`prj_type`= a.`id` AND x.`status`='1' AND y.`ptype_org`=o.`id`";

       
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {

            if ($fetch->cncl_flag == 1) {
            $stus = "Canceled";
            
            } else {
            
                $stus = $fetch->current_stage;
            
            }
        
        $data = array(
            $i,
            $fetch->req_no_rr,
            $fetch->req_dte_rr,
            $fetch->mtrls,
            $fetch->sum_ttl_amnt,
            $fetch->ttl_gst_amnt,
            $fetch->final_amount,
            $fetch->supplier,
            $fetch->prj_type,  
            $fetch->pname,
            $fetch->sub_prjct,
            $fetch->fullname,
            $fetch->organisation,
            $fetch->transrport,
            $fetch->pay_terms,
            $fetch->dlvry_schdle,
            $fetch->others,
            $stus

        );
        fputcsv($file, $data);  
        $i++;
    }
}
    fclose($file);
    
    readfile($filename);
    unlink($filename);
    exit();
?>
