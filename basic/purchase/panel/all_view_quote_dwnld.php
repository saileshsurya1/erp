<?php
$filename = 'all_view_quote_dwnld.csv';
 header("Content-Description: File Transfer");
 header("Content-Disposition: attachment; filename=" . $filename);
 header("Content-Type: application/csv");
 header("Content-Type: text/html");
    require_once('../../auth.php');
    require_once('../../config.php');
    
    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No","RFQ No","RFQ Date", "Quotation No", "Project Type", "Project Name","Organisation", "Supplier Name","GST No","Mail ID","Contact No.","Total Amount","GST Amount","Final AMount","Warrranty", "Date Of Quotation");
    fputcsv($file, $column_headers);
    $query = "SELECT x.*,y.`pname`,a.`prj_type`,z.`created_on` as req_date, o.`organisation` as orgnm FROM `prj_cs_quotation_original` x, `prj_project` y,`prj_rfq` z,`mstr_rate_rqst_type` a, `prj_organisation` o WHERE x.`prj_id` = y.`id` AND z.`prj_type`= a.`id` AND x.`rfq_no`= z.`id` AND x.`status`='1'  AND y.`ptype_org`=o.`id` GROUP BY x.`id`";
    
    
               
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {

            
        $data = array(
            $i,
            $fetch->rfq_no,
            $fetch->req_date,
            $fetch->quote_no,
            $fetch->prj_type,
            $fetch->pname,
            $fetch->orgnm,
            $fetch->supl_name,
            $fetch->supl_gst, 
            $fetch->supl_mail,  
            $fetch->supl_contact, 
            $fetch->total_sum_amount,
            $fetch->total_sum_gst,
            $fetch->total_sum_all,  
            $fetch->warranty_days,         
            $fetch->created_on,
            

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
