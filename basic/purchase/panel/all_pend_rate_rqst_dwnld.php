<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    $filename = 'all_pend_rate_rqst_dwld.csv';
    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No.", "RR No.", "Date", "Material", "Total Amount", "GST Amount", "Final Amount", "Supplier", "Project Type", "Project", "Sub Project",  "Raised By", "Organisation","Transportation","Pay Terms","Delivery Schedule","Others", "Status");
    fputcsv($file, $column_headers);

    $prsn_id = $_SESSION['ERP_SESS_ID'];

    $query = "SELECT x.*,y.`pname`,z.`fullname`, a.`prj_type` FROM `pur_rate_request` x,`prj_project` y,`mstr_emp` z,`mstr_rate_rqst_type` a,`mstr_rate_rqst_stg_aaprvl` b WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`status`='1' AND a.`unique_id`=b.`unique_id` AND x.`prj_type`=a.`id` AND IF(x.`current_stage` = 'Revised', x.`req_rr_by_id`='$prsn_id', b.`stage_nm`=x.`next_stage` AND b.`apprvl_emp_id`='$prsn_id') AND x.`cncl_flag`= '0' GROUP BY x.`req_no_rr`";

       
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
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");
    header("Content-Type: text/html");
    readfile($filename);
    unlink($filename);
    exit();
?>
